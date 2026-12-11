<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Services\PdfExportService;

class ApplicationController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $applications = Application::with('student', 'assignedTo')
        ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%");
        }))
        ->orderByRaw("FIELD(status, 'pending', 'in_progress', 'resolved', 'rejected')")
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.applications.index', compact('applications', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $applications = Application::with('student', 'assignedTo')
            ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
                $q2->where('first_name', 'like', "%{$search}%")
                   ->orWhere('last_name', 'like', "%{$search}%");
            }))
            ->orderByRaw("FIELD(status, 'pending', 'in_progress', 'resolved', 'rejected')")
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Student', 'Category', 'Subject', 'Status', 'Assigned To'];

        $rows = collect($applications->items())->map(fn ($app) => [
            $app->student->first_name . ' ' . $app->student->last_name,
            \App\Models\Application::categoryLabels()[$app->category] ?? $app->category,
            $app->subject,
            ucfirst(str_replace('_', ' ', $app->status)),
            $app->assignedTo->name ?? '-',
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Student Applications',
            headers: $headers,
            rows: $rows,
            filename: 'applications-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function show(Application $application)
    {
        $application->load('student', 'assignedTo');

        // Any staff member Admin might forward this to — kept broad since
        // Admin is the one making the judgment call here, not the system.
        $users = User::whereHas('roles', function ($q) {
                $q->whereIn('name', ['Teacher', 'HOD', 'Dean', 'Accountant', 'Registrar', 'Admin']);
            })
            ->with('employee')
            ->get();

        return view('admin.applications.show', compact('application', 'users'));
    }

    /**
     * Admin reviews the application and, in one action, both approves it
     * and forwards it to whoever should actually resolve it.
     */
    public function approveAndAssign(Request $request, Application $application)
{
    abort_unless($application->status === 'pending', 409, 'This application has already been reviewed.');

    $validated = $request->validate([
        'assigned_to' => 'required|exists:users,id',
    ]);

    $application->update([
        'status' => 'in_progress',
        'assigned_to' => $validated['assigned_to'],
    ]);

    $assignedUser = User::with('roles')->find($validated['assigned_to']);

    // Use whichever role this user has that matches our priority order,
    // so the notification link opens correctly regardless of who they are
    $priority = ['Admin', 'Dean', 'Registrar', 'Accountant', 'HOD', 'ExamController', 'Teacher', 'Student'];
    $userRoleNames = $assignedUser->roles->pluck('name')->toArray();
    $primaryRole = collect($priority)->first(fn ($role) => in_array($role, $userRoleNames)) ?? 'admin';

    NotificationService::send(
        recipient: $assignedUser,
        type: 'application_assigned',
        title: 'New Application Assigned',
        message: 'An application "' . $application->subject . '" has been assigned to you for review.',
        actor: auth()->user(),
        data: ['link' => route('applications.assigned.index', ['role' => strtolower($primaryRole)])],
    );

    return redirect()->route('applications.index')->with('success', 'Application approved and forwarded.');
}

    /**
     * Admin decides the application isn't valid — it's closed here,
     * nobody else gets involved.
     */
    public function reject(Request $request, Application $application)
    {
        abort_unless($application->status === 'pending', 409, 'This application has already been reviewed.');

        $validated = $request->validate([
            'resolution_remarks' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'rejected',
            'resolution_remarks' => $validated['resolution_remarks'],
            'resolved_at' => now(),
        ]);

        return redirect()->route('applications.index')->with('success', 'Application rejected.');
    }
}
