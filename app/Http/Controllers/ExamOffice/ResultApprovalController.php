<?php

namespace App\Http\Controllers\ExamOffice;

use App\Http\Controllers\Controller;
use App\Models\CourseResultSubmission;
use App\Models\Employee;
use App\Services\GpaCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class ResultApprovalController extends Controller
{
    public function pending()
    {
        $submissions = CourseResultSubmission::with([
                'subjectOffering.subject', 'subjectOffering.section', 'subjectOffering.teacher.employee',
            ])
            ->where('status', 'submitted')
            ->orderBy('submitted_at')
            ->paginate(10);

        return view('exam-office.pending', compact('submissions'));
    }

    public function review(CourseResultSubmission $courseResultSubmission)
    {
        $subjectOffering = $courseResultSubmission->subjectOffering()
            ->with(['subject', 'section', 'enrollments.student', 'enrollments.courseResult.grade'])
            ->firstOrFail();

        return view('exam-office.review', compact('courseResultSubmission', 'subjectOffering'));
    }

    public function approve(CourseResultSubmission $courseResultSubmission)
{
    abort_unless($courseResultSubmission->status === 'submitted', 409, 'Not pending approval.');

    $courseResultSubmission->update([
        'status' => 'approved',
        'approved_by' => $this->currentEmployee()->id,
        'approved_at' => now(),
    ]);

    // Notify every student enrolled in this course that their result is now official
    $subjectOffering = $courseResultSubmission->subjectOffering()->with('subject', 'enrollments.student.user')->first();

    $recipients = $subjectOffering->enrollments
        ->map(fn ($enrollment) => $enrollment->student->user)
        ->filter();

    NotificationService::sendToMany(
        recipients: $recipients,
        type: 'result_approved',
        title: 'Result Approved',
        message: 'Your result for ' . $subjectOffering->subject->name . ' has been approved and is now available.',
        actor: auth()->user(),
        data: ['link' => route('student.results')],
    );

    return redirect()->route('exam-office.pending')->with('success', 'Results approved and locked.');
}

    public function reject(Request $request, CourseResultSubmission $courseResultSubmission)
    {
        abort_unless($courseResultSubmission->status === 'submitted', 409, 'Not pending approval.');

        $validated = $request->validate([
            'remarks' => 'required|string|max:1000',
        ]);

        $subjectOffering = $courseResultSubmission->subjectOffering()
            ->with('semester', 'enrollments.student')
            ->first();

        $subjectOffering->enrollments->each(
            fn ($enrollment) => $enrollment->courseResult()->delete()
        );

        $courseResultSubmission->update([
            'status' => 'draft',
            'remarks' => $validated['remarks'],
            'submitted_by' => null,
            'submitted_at' => null,
        ]);

        // This subject no longer counts as approved, so re-run the GPA
        // for every affected student without it.
        foreach ($subjectOffering->enrollments as $enrollment) {
            GpaCalculator::recalculateForStudentSemester($enrollment->student, $subjectOffering->semester);
        }

        return redirect()->route('exam-office.pending')->with('success', 'Sent back to the teacher for revision.');
    }

    private function currentEmployee(): Employee
    {
        $employee = Auth::user()->employee;

        if (! $employee) {
            abort(403, 'No employee record found for your account.');
        }

        return $employee;
    }
}
