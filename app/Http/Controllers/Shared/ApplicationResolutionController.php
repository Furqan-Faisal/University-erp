<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class ApplicationResolutionController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $applications = Application::where('assigned_to', Auth::id())
        ->with('student')
        ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%");
        }))
        ->orderByRaw("FIELD(status, 'in_progress', 'resolved', 'rejected')")
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('shared.applications.index', compact('applications', 'perPage', 'search'));
}

    public function show(Application $application)
    {
        $this->authorizeApplication($application);

        return view('shared.applications.show', compact('application'));
    }

    public function resolve(Request $request, Application $application)
    {
        $this->authorizeApplication($application);
        abort_unless($application->status === 'in_progress', 409, 'This application has already been closed.');

        $validated = $request->validate([
            'resolution_remarks' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'resolved',
            'resolution_remarks' => $validated['resolution_remarks'],
            'resolved_at' => now(),
        ]);

        // Notify the student that their application has been resolved

        NotificationService::send(
    recipient: $application->student->user,
    type: 'application_resolved',
    title: 'Application Resolved',
    message: 'Your application "' . $application->subject . '" has been resolved.',
    actor: auth()->user(),
    data: ['link' => route('student.applications.index', ['role' => 'student'])],
);

        return redirect()->route('applications.assigned.index')->with('success', 'Application marked as resolved.');
    }

    public function reject(Request $request, Application $application)
    {
        $this->authorizeApplication($application);
        abort_unless($application->status === 'in_progress', 409, 'This application has already been closed.');

        $validated = $request->validate([
            'resolution_remarks' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'rejected',
            'resolution_remarks' => $validated['resolution_remarks'],
            'resolved_at' => now(),
        ]);

        // Notify the student that their application has been rejected

        NotificationService::send(
    recipient: $application->student->user,
    type: 'application_rejected',
    title: 'Application Rejected',
    message: 'Your application "' . $application->subject . '" has been rejected.',
    actor: auth()->user(),
    data: ['link' => route('student.applications.index', ['role' => 'student'])],
);

        return redirect()->route('applications.assigned.index')->with('success', 'Application rejected.');
    }

    private function authorizeApplication(Application $application): void
    {
        abort_unless($application->assigned_to === Auth::id(), 403, 'This application is not assigned to you.');
    }
}
