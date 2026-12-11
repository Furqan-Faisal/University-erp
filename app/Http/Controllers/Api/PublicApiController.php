<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AdminNoticeMail;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Program;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * All routes on this controller are PUBLIC / GUEST — no auth required.
 * Mirrors the read-only parts of App\Http\Controllers\PublicController,
 * just returning JSON instead of a Blade view.
 */
class PublicApiController extends Controller
{
    public function home(Request $request)
    {
        $stats = [
            'faculties'   => Faculty::count(),
            'departments' => Department::count(),
            'programs'    => Program::count(),
        ];

        $facultiesPreview = Faculty::with('departments.programs')
            ->orderBy('name')
            ->take(4)
            ->get()
            ->map(function ($faculty) {
                return [
                    'id'                => $faculty->id,
                    'name'              => $faculty->name,
                    'departments_count' => $faculty->departments->count(),
                    'programs_count'    => $faculty->departments->sum(fn ($d) => $d->programs->count()),
                ];
            });

        return response()->json([
            'stats'             => $stats,
            'faculties_preview' => $facultiesPreview,
        ]);
    }

    public function about(Request $request)
    {
        // Static content lives in the React page itself; endpoint kept
        // for parity / in case About becomes CMS-driven later.
        return response()->json([
            'ok' => true,
        ]);
    }

    public function faculties(Request $request, ?Faculty $faculty = null)
    {
        $faculties = Faculty::with('departments.programs')
            ->orderBy('name')
            ->get();

        $activeFacultyId = $faculty->id ?? optional($faculties->first())->id;

        return response()->json([
            'faculties'          => $faculties,
            'active_faculty_id'  => $activeFacultyId,
        ]);
    }

    public function admissions(Request $request)
    {
        return response()->json([
            'admission_processing_fee' => config('app.admission_processing_fee', 2000),
        ]);
    }

    public function programs(Request $request)
    {
        $programs = Program::with('department.faculty')
            ->orderBy('name')
            ->get();

        return response()->json([
            'programs' => $programs,
        ]);
    }

    public function contactSubmit(Request $request)
    {
       $validated = $request->validate([
    'first_name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\' -]+$/'],
    'last_name'  => ['required', 'string', 'max:100', 'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ\' -]+$/'],
    'email'      => 'required|email|max:150',
    'subject'    => 'required|string|max:50',
    'message'    => 'required|string|max:2000',
]);

        $fullName = trim($validated['first_name'] . ' ' . $validated['last_name']);

        $emailBody = "New contact form submission\n\n"
            . "From: {$fullName} ({$validated['email']})\n"
            . "Department: {$validated['subject']}\n\n"
            . "Message:\n{$validated['message']}";

        // Email straight to the university admin inbox
        Mail::to(config('mail.from.address'))->queue(
            new AdminNoticeMail(
                emailSubject: "Contact Form: {$validated['subject']} — {$fullName}",
                emailBody: $emailBody,
                senderName: $fullName,
            )
        );

        // In-app notification bell for every Admin user
        $admins = User::whereHas('roles', fn ($q) => $q->where('name', 'Admin'))->get();

        NotificationService::sendToMany(
            recipients: $admins,
            type: 'contact_message',
            title: 'New Contact Form Message',
            message: "{$fullName} sent a message about \"{$validated['subject']}\".",
            data: ['email' => $validated['email']],
        );

        return response()->json([
            'message' => 'Thanks for reaching out — we will get back to you within 1-2 business days.',
        ]);
    }
}
