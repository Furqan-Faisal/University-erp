<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Enrollment;

class PortalController extends Controller
{
    public function enrollments()
    {
        $student = $this->currentStudent();

        $enrollments = $student->enrollments()
            ->with(['subjectOffering.subject', 'subjectOffering.section', 'subjectOffering.teacher.employee'])
            ->get();

        return view('student.portal.enrollments', compact('enrollments'));
    }

    public function attendance()
{
    $student = $this->currentStudent();

    $enrollments = $student->enrollments()
        ->with(['subjectOffering.subject', 'attendance'])
        ->get();

    $summary = $enrollments->map(function ($enrollment) {
        $total = $enrollment->attendance->count();
        $present = $enrollment->attendance->where('status', 'present')->count();

        return [
            'enrollment_id' => $enrollment->id,
            'subject' => $enrollment->subjectOffering->subject->name,
            'records' => $enrollment->attendance->sortByDesc('date'),
            'present' => $present,
            'total' => $total,
            'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : null,
        ];
    });

    return view('student.portal.attendance', compact('summary'));
}

    /**
     * Only approved course results are meaningful to a student —
     * draft/submitted results are still subject to change, so we hide them.
     */
public function results()
{
    $student = $this->currentStudent();

    $allEnrollments = $student->enrollments()
        ->with([
            'subjectOffering.subject',
            'subjectOffering.semester.academicSession',
            'subjectOffering.courseResultSubmission',
            'subjectOffering.examWeightages.examType',
            'subjectOffering.exams.examType',
            'courseResult.grade',
            'results.exam.examType',
        ])
        ->get();

    // Not yet approved (draft or submitted), but has some marks entered —
    // shown as an unofficial breakdown so the student can flag errors to
    // their teacher before the result is finalized.
    $pendingCourses = $allEnrollments
        ->filter(function ($en) {
            $status = $en->subjectOffering->courseResultSubmission?->status;
            return $status !== 'approved' && $en->results->isNotEmpty();
        })
        ->map(fn ($en) => $this->attachBreakdown($en));

    // Officially approved courses, grouped by semester for the final result-card view.
    // Breakdown is NOT attached here anymore — clicking a subject now opens the
    // dedicated subject-detail page (subjectDetail()), which computes its own
    // breakdown only for that one subject instead of for every row up front.
    $approvedEnrollments = $allEnrollments
        ->filter(fn ($en) => $en->subjectOffering->courseResultSubmission?->status === 'approved');

    $bySemester = $approvedEnrollments->groupBy(fn ($en) => $en->subjectOffering->semester_id)
        ->map(function ($group) use ($student) {
            $semester = $group->first()->subjectOffering->semester;
            $percentage = $group->count() > 0
                ? round($group->sum(fn ($en) => $en->courseResult->final_percentage ?? 0) / $group->count(), 2)
                : 0;

            $summary = $student->academicSummaries()->where('semester_id', $semester->id)->first();

            return [
                'semester' => $semester,
                'rows' => $group,
                'percentage' => $percentage,
                'sgpa' => $summary?->sgpa,
                'cgpa' => $summary?->cgpa,
            ];
        })
        ->sortBy(fn ($s) => $s['semester']->semester_number);

    $gpaSummaries = $student->academicSummaries()->with('semester.academicSession')->get()
        ->sortBy(fn ($s) => $s->semester->semester_number);

    return view('student.portal.results', compact('pendingCourses', 'bySemester', 'gpaSummaries'));
}

private function attachBreakdown($enrollment)
{
    $weightages = $enrollment->subjectOffering->examWeightages;
    $resultsByExam = $enrollment->results->keyBy('exam_id');

    $enrollment->breakdown = $weightages->map(function ($weightage) use ($enrollment, $resultsByExam) {
        $examsOfType = $enrollment->subjectOffering->exams->where('exam_type_id', $weightage->exam_type_id);

        return [
            'type_name' => $weightage->examType->name,
            'weightage' => $weightage->weightage,
            'obtained' => $examsOfType->sum(fn ($exam) => $resultsByExam->get($exam->id)?->marks_obtained ?? 0),
            'possible' => $examsOfType->sum('total_marks'),
        ];
    });

    return $enrollment;
}

public function downloadSemesterResult(\App\Models\Semester $semester)
{
    $student = $this->currentStudent();

    $enrollments = $student->enrollments()
        ->with(['subjectOffering.subject', 'subjectOffering.courseResultSubmission', 'courseResult.grade'])
        ->get()
        ->filter(fn ($en) => $en->subjectOffering->semester_id === $semester->id
            && $en->subjectOffering->courseResultSubmission?->status === 'approved');

    abort_if($enrollments->isEmpty(), 404, 'No approved result found for this semester.');

    $summary = $student->academicSummaries()->where('semester_id', $semester->id)->first();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student.portal.semester-result-pdf', compact('student', 'semester', 'enrollments', 'summary'));

    return $pdf->download('result-' . $semester->name . '-' . $student->student_reg_no . '.pdf');
}

    public function feeChallans()
    {
        $student = $this->currentStudent();

        $challans = $student->feeChallans()
            ->with(['feeStructure', 'payments'])
            ->orderByDesc('id')
            ->get();

        return view('student.portal.fee-challans', compact('challans'));
    }

    public function timetable()
    {
        $student = $this->currentStudent();

        $offeringIds = $student->enrollments()->pluck('subject_offering_id');

        $timetables = \App\Models\Timetable::with(['subjectOffering.subject', 'subjectOffering.section'])
            ->whereIn('subject_offering_id', $offeringIds)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('student.portal.timetable', compact('timetables'));
    }

    private function currentStudent(): Student
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'No student record found for your account.');
        }

        return $student;
    }

    public function downloadChallan(\App\Models\FeeChallan $feeChallan)
{
    $student = $this->currentStudent();

    // Make sure this challan actually belongs to the logged-in student
    abort_unless($feeChallan->student_id === $student->id, 403);

    $feeChallan->load('feeStructure.program', 'feeStructure.semester', 'payments', 'student.program');

    $pdf = Pdf::loadView('student.portal.challan-pdf', compact('feeChallan'));

    return $pdf->download('fee-challan-' . $feeChallan->id . '.pdf');
}

public function subjectDetail(Enrollment $enrollment)
{
    $student = $this->currentStudent();

    // Make sure this enrollment actually belongs to the logged-in student
    abort_unless($enrollment->student_id === $student->id, 403);

    $enrollment->load([
        'subjectOffering.subject',
        'subjectOffering.section',
        'subjectOffering.teacher.employee',
        'subjectOffering.timetables',
        'subjectOffering.courseResultSubmission',
        'subjectOffering.examWeightages.examType',
        'subjectOffering.exams.examType',
        'attendance',
        'results.exam.examType',
        'courseResult.grade',
    ]);

    $attendanceTotal = $enrollment->attendance->count();
    $attendancePresent = $enrollment->attendance->where('status', 'present')->count();
    $attendancePercentage = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 1) : null;

    $isApproved = $enrollment->subjectOffering->courseResultSubmission?->status === 'approved';

    // Exam-type-wise breakdown, same logic as the results page
    $weightages = $enrollment->subjectOffering->examWeightages;
    $resultsByExam = $enrollment->results->keyBy('exam_id');

    $breakdown = $weightages->map(function ($weightage) use ($enrollment, $resultsByExam) {
        $examsOfType = $enrollment->subjectOffering->exams->where('exam_type_id', $weightage->exam_type_id);

        return [
            'type_name' => $weightage->examType->name,
            'weightage' => $weightage->weightage,
            'obtained' => $examsOfType->sum(fn ($exam) => $resultsByExam->get($exam->id)?->marks_obtained ?? 0),
            'possible' => $examsOfType->sum('total_marks'),
        ];
    });

    return view('student.portal.subject-detail', compact(
        'enrollment', 'attendanceTotal', 'attendancePresent', 'attendancePercentage', 'isApproved', 'breakdown'
    ));
}

}
