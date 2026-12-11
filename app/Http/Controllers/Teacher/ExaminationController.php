<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SubjectOffering;
use App\Models\ExamType;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Grade;
use App\Models\CourseResult;
use App\Models\CourseResultSubmission;
use App\Models\SubjectOfferingExamWeightage;
use App\Models\Teacher;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExaminationController extends Controller
{
    /**
     * All classes the logged-in teacher teaches.
     */
    public function myOfferings()
    {
        $teacher = $this->currentTeacher();

        $offerings = SubjectOffering::with(['subject', 'section', 'courseResultSubmission'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.examination.my-offerings', compact('offerings'));
    }

    /**
     * Main workspace for one course: custom exam types, grading policy,
     * exam list, marks entry links, and the submit-for-approval button.
     */
    public function show(SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);

        // Global types (Admin-managed) + this teacher's own custom types for this course
        $examTypes = ExamType::availableFor($subjectOffering->id);
        $weightages = $subjectOffering->examWeightages()->pluck('weightage', 'exam_type_id');
        $exams = $subjectOffering->exams()->with('examType')->orderBy('exam_date')->get()->groupBy('exam_type_id');
        $submission = $subjectOffering->courseResultSubmission;

        return view('teacher.examination.show', compact('subjectOffering', 'examTypes', 'weightages', 'exams', 'submission'));
    }

    /**
     * Let the teacher create a new exam type just for this course
     * (e.g. "Lab Work"), separate from the university-wide global list.
     */
    public function storeExamType(Request $request, SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);

        $validated = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        // Avoid the same teacher creating "Quiz" again when a global "Quiz" already exists
        $alreadyExists = ExamType::availableFor($subjectOffering->id)
            ->contains(fn ($type) => strtolower($type->name) === strtolower($validated['name']));

        if ($alreadyExists) {
            return back()->with('error', 'An exam type with this name already exists for this course.');
        }

        ExamType::create([
            'name' => $validated['name'],
            'subject_offering_id' => $subjectOffering->id,
            'is_global' => false,
        ]);

        return back()->with('success', 'Custom exam type added.');
    }

    /**
     * Save weightage % per exam type. Must total exactly 100%.
     */
    public function updateWeightage(Request $request, SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);

        $validated = $request->validate([
            'weightages' => 'required|array',
            'weightages.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $total = collect($validated['weightages'])->filter(fn ($w) => $w !== null && $w !== '')->sum();

        if (round($total, 2) != 100) {
            throw ValidationException::withMessages([
                'weightages' => 'Total weightage must equal 100%. Current total: ' . $total . '%.',
            ]);
        }

        foreach ($validated['weightages'] as $examTypeId => $weightage) {
            if ($weightage === null || $weightage === '') {
                SubjectOfferingExamWeightage::where('subject_offering_id', $subjectOffering->id)
                    ->where('exam_type_id', $examTypeId)->delete();
                continue;
            }

            SubjectOfferingExamWeightage::updateOrCreate(
                ['subject_offering_id' => $subjectOffering->id, 'exam_type_id' => $examTypeId],
                ['weightage' => $weightage]
            );
        }

        return back()->with('success', 'Grading policy saved.');
    }

    /**
     * Add one exam instance under a type — e.g. "Quiz 1" worth 10 marks.
     */
    public function storeExam(Request $request, SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);

        $validated = $request->validate([
            'exam_type_id' => 'required|exists:exam_types,id',
            'exam_date' => 'nullable|date',
            'total_marks' => 'required|integer|min:1|max:1000',
        ]);

        $subjectOffering->exams()->create($validated);

        return back()->with('success', 'Exam added.');
    }

    public function destroyExam(SubjectOffering $subjectOffering, Exam $exam)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);
        abort_unless($exam->subject_offering_id === $subjectOffering->id, 404);

        if ($exam->results()->exists()) {
            return back()->with('error', 'Cannot delete: marks are already entered for this exam.');
        }

        $exam->delete();

        return back()->with('success', 'Exam deleted.');
    }

    /**
     * Marks-entry form for one specific exam.
     */
    public function editResults(SubjectOffering $subjectOffering, Exam $exam)
    {
        $this->authorizeOffering($subjectOffering);
        abort_unless($exam->subject_offering_id === $subjectOffering->id, 404);

        $enrollments = $subjectOffering->enrollments()->with('student')->get();
        $existing = Result::where('exam_id', $exam->id)->get()->keyBy('enrollment_id');

        $submission = $subjectOffering->courseResultSubmission;
        $locked = $submission && $submission->status !== 'draft';

        return view('teacher.examination.results', compact('subjectOffering', 'exam', 'enrollments', 'existing', 'locked'));
    }

    /**
     * Save marks. Grades are no longer stored per exam — only the final
     * weighted course grade (computed at submission) is meaningful.
     */
    public function storeResults(Request $request, SubjectOffering $subjectOffering, Exam $exam)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);
        abort_unless($exam->subject_offering_id === $subjectOffering->id, 404);

        $validated = $request->validate([
            'marks' => 'required|array',
            'marks.*' => 'nullable|numeric|min:0|max:' . $exam->total_marks,
        ]);

        DB::transaction(function () use ($validated, $exam) {
            foreach ($validated['marks'] as $enrollmentId => $marks) {
                if ($marks === null || $marks === '') {
                    continue;
                }

                Result::updateOrCreate(
                    ['enrollment_id' => $enrollmentId, 'exam_id' => $exam->id],
                    ['marks_obtained' => $marks]
                );
            }
        });

        return redirect()
            ->route('teacher.course.exams.results', [$subjectOffering, $exam])
            ->with('success', 'Results saved.');
    }

    /**
 * Preview the compiled result for every enrolled student, before
 * actually locking anything in. Uses the same calculation the real
 * submit() will use, but doesn't save anything to the database.
 */
public function preview(SubjectOffering $subjectOffering)
{
    $this->authorizeOffering($subjectOffering);
    $this->guardAgainstLock($subjectOffering);

    $weightages = $subjectOffering->examWeightages()->with('examType')->get();

    if ($weightages->isEmpty() || round($weightages->sum('weightage'), 2) != 100) {
        return back()->with('error', 'Grading policy must total exactly 100% before you can preview results.');
    }

    $enrollments = $subjectOffering->enrollments()->with('student')->get();

    $preview = $enrollments->map(function ($enrollment) use ($subjectOffering, $weightages) {
        $percentage = $this->computeWeightedPercentage($subjectOffering, $weightages, $enrollment);
        $grade = Grade::forMarks($percentage);

        return [
            'student' => $enrollment->student,
            'percentage' => $percentage,
            'grade' => $grade,
        ];
    });

    return view('teacher.examination.preview', compact('subjectOffering', 'preview'));
}

    /**
     * Freeze every student's compiled result and send for approval.
     */
    public function submit(SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);
        $this->guardAgainstLock($subjectOffering);

        $weightages = $subjectOffering->examWeightages;

        if ($weightages->isEmpty() || round($weightages->sum('weightage'), 2) != 100) {
            return back()->with('error', 'Grading policy must total exactly 100% before submitting.');
        }

        $enrollments = $subjectOffering->enrollments;

        if ($enrollments->isEmpty()) {
            return back()->with('error', 'No students enrolled in this class.');
        }

        DB::transaction(function () use ($subjectOffering, $weightages, $enrollments) {
            foreach ($enrollments as $enrollment) {
                $percentage = $this->computeWeightedPercentage($subjectOffering, $weightages, $enrollment);
                $grade = Grade::forMarks($percentage);

                CourseResult::updateOrCreate(
                    ['enrollment_id' => $enrollment->id],
                    ['final_percentage' => $percentage, 'grade_id' => $grade?->id]
                );
            }

            CourseResultSubmission::updateOrCreate(
                ['subject_offering_id' => $subjectOffering->id],
                [
                    'status' => 'submitted',
                    'submitted_by' => $this->currentTeacher()->employee_id,
                    'submitted_at' => now(),
                    'approved_by' => null,
                    'approved_at' => null,
                    'remarks' => null,
                ]
            );
        });

        return redirect()
            ->route('teacher.course.show', $subjectOffering)
            ->with('success', "Submitted for approval — you can't edit this course anymore.");
    }

    /**
     * Per exam type: sum(obtained) / sum(possible) across all exams of
     * that type, times the type's weightage. Summed across all types.
     */
    private function computeWeightedPercentage(SubjectOffering $subjectOffering, $weightages, Enrollment $enrollment): float
    {
        $examsByType = $subjectOffering->exams()->get()->groupBy('exam_type_id');
        $results = Result::whereIn('exam_id', $subjectOffering->exams()->pluck('id'))
            ->where('enrollment_id', $enrollment->id)
            ->get()
            ->keyBy('exam_id');

        $total = 0;

        foreach ($weightages as $weightage) {
            $examsOfType = $examsByType->get($weightage->exam_type_id, collect());
            $possible = $examsOfType->sum('total_marks');

            if ($possible == 0) {
                continue;
            }

            $obtained = $examsOfType->sum(fn ($exam) => $results->get($exam->id)?->marks_obtained ?? 0);
            $total += ($obtained / $possible) * $weightage->weightage;
        }

        return round($total, 2);
    }

    private function guardAgainstLock(SubjectOffering $subjectOffering): void
    {
        $submission = $subjectOffering->courseResultSubmission;

        if ($submission && $submission->status !== 'draft') {
            abort(403, "This course's results have been submitted and can no longer be edited.");
        }
    }

    private function authorizeOffering(SubjectOffering $subjectOffering): void
    {
        $teacher = $this->currentTeacher();

        if ($subjectOffering->teacher_id !== $teacher->id) {
            abort(403, 'You do not have access to this class.');
        }
    }

    private function currentTeacher(): Teacher
    {
        $employee = Auth::user()->employee;
        $teacher = $employee?->teacher;

        if (! $teacher) {
            abort(403, 'No teacher record found for your account.');
        }

        return $teacher;
    }
}