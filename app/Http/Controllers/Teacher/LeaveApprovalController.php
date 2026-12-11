<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use App\Models\Attendance;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class LeaveApprovalController extends Controller
{
    /**
     * Every leave application submitted for classes this teacher teaches.
     */
    public function index(Request $request)
{
    $teacher = $this->currentTeacher();
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $applications = LeaveApplication::whereHas('enrollment.subjectOffering', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })
        ->with(['enrollment.student', 'enrollment.subjectOffering.subject'])
        ->when($search, fn($q) => $q->whereHas('enrollment.student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%");
        }))
        ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('teacher.leave-approval.index', compact('applications', 'perPage', 'search'));
}

    /**
     * Approve: mark this enrollment's attendance for that date as "leave".
     */
    public function approve(LeaveApplication $leaveApplication)
    {
        $this->authorizeApplication($leaveApplication);

        Attendance::updateOrCreate(
            [
                'enrollment_id' => $leaveApplication->enrollment_id,
                'date' => $leaveApplication->date,
            ],
            [
                'status' => 'leave',
                'marked_by' => Auth::id(),
            ]
        );

        $leaveApplication->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Notify the student that their leave application was approved

        NotificationService::send(
    recipient: $leaveApplication->enrollment->student->user,
    type: 'leave_approved',
    title: 'Leave Application Approved',
    message: 'Your leave application for ' . $leaveApplication->date . ' has been approved.',
    actor: auth()->user(),
    data: ['link' => route('student.attendance', ['role' => 'student'])],
);

        return back()->with('success', 'Leave approved and attendance updated.');
    }

    /**
     * Reject: leave the attendance record untouched — the teacher will
     * mark it normally (likely as absent) through the regular attendance screen.
     */
    public function reject(LeaveApplication $leaveApplication)
    {
        $this->authorizeApplication($leaveApplication);

        $leaveApplication->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        // Notify the student that their leave application was rejected

        NotificationService::send(
    recipient: $leaveApplication->enrollment->student->user,
    type: 'leave_rejected',
    title: 'Leave Application Rejected',
    message: 'Your leave application for ' . $leaveApplication->date . ' has been rejected.',
    actor: auth()->user(),
    data: ['link' => route('student.leave-applications.index', ['role' => 'student'])],
);

        return back()->with('success', 'Leave application rejected.');
    }

    private function authorizeApplication(LeaveApplication $leaveApplication): void
    {
        $teacher = $this->currentTeacher();

        $belongsToTeacher = $leaveApplication->enrollment->subjectOffering->teacher_id === $teacher->id;

        abort_unless($belongsToTeacher, 403, 'You do not have access to this leave application.');

        if ($leaveApplication->status !== 'pending') {
            abort(409, 'This application has already been reviewed.');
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
