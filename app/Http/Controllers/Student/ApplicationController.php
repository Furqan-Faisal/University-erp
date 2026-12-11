<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class ApplicationController extends Controller
{
    public function index()
    {
        $student = $this->currentStudent();

        $applications = Application::where('student_id', $student->id)
            ->with('assignedTo', 'againstUser')
            ->orderByDesc('id')
            ->paginate(10);

        return view('student.portal.applications', compact('applications'));
    }

   public function create()
{
    return view('student.portal.applications-create');
}

public function store(Request $request)
{
    $student = $this->currentStudent();

    $validated = $request->validate([
        'category' => 'required|in:fee_issue,academic_issue,complaint_teacher,complaint_hod,complaint_dean,complaint_staff,general',
        'subject' => 'required|string|max:150',
        'description' => 'required|string|max:2000',
    ]);

    $application = Application::create([
    'student_id' => $student->id,
    'category' => $validated['category'],
    'subject' => $validated['subject'],
    'description' => $validated['description'],
    'status' => 'pending',
]);

// Notify every Admin that a new application needs review
$admins = User::whereHas('roles', fn ($q) => $q->where('name', 'Admin'))->get();

NotificationService::sendToMany(
    recipients: $admins,
    type: 'application_submitted',
    title: 'New Student Application',
    message: $student->first_name . ' ' . $student->last_name . ' submitted a new application: ' . $application->subject,
    actor: auth()->user(),
    data: ['link' => route('applications.index', ['role' => 'admin'])],
);

return redirect()->route('student.applications.index')->with('success', 'Application submitted successfully.');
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
