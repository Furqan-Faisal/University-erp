<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class LeaveApplicationController extends Controller
{
   public function index(Request $request)
{
    $student = $this->currentStudent();
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $applications = LeaveApplication::whereIn('enrollment_id', $student->enrollments()->pluck('id'))
        ->with('enrollment.subjectOffering.subject')
        ->when($search, fn($q) => $q->whereHas('enrollment.subjectOffering.subject', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    $enrollments = $student->enrollments()->with('subjectOffering.subject')->get();

    return view('student.portal.leave-applications', compact('applications', 'enrollments', 'perPage', 'search'));
}

    public function store(Request $request)
    {
        $student = $this->currentStudent();

        $validated = $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'date' => 'required|date',
            'reason' => 'required|string|max:500',
        ]);

        // Make sure the chosen enrollment actually belongs to this student
        $ownsEnrollment = $student->enrollments()->where('id', $validated['enrollment_id'])->exists();
        abort_unless($ownsEnrollment, 403);

       $leaveApplication = LeaveApplication::create([
    'enrollment_id' => $validated['enrollment_id'],
    'date' => $validated['date'],
    'reason' => $validated['reason'],
    'status' => 'pending',
]);

// Notify the teacher of this subject that a new leave request needs review
$leaveApplication->load('enrollment.subjectOffering.teacher.employee.user', 'enrollment.subjectOffering.subject');

$teacherUser = $leaveApplication->enrollment->subjectOffering->teacher->employee->user;

NotificationService::send(
    recipient: $teacherUser,
    type: 'leave_application_submitted',
    title: 'New Leave Application',
    message: $student->first_name . ' ' . $student->last_name . ' has requested leave for ' . $leaveApplication->enrollment->subjectOffering->subject->name . ' on ' . $leaveApplication->date . '.',
    actor: auth()->user(),
    data: ['link' => route('teacher.leave-approvals.index', ['role' => 'teacher'])],
);

return back()->with('success', 'Leave application submitted.');
    }

    private function currentStudent(): Student
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'No student record found for your account.');
        }

        return $student;
    }
}
