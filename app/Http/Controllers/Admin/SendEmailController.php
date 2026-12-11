<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Mail\AdminNoticeMail;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class SendEmailController extends Controller
{
    public function create()
    {
        $users = User::orderBy('name')->get();
        $programs = Program::orderBy('name')->get();

        return view('admin.send-email.create', compact('users', 'programs'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'recipient_type' => 'required|in:individual,program,all_students,all_teachers',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
            'program_id' => 'nullable|exists:programs,id',
            'subject' => 'required|string|max:150',
            'body' => 'required|string|max:5000',
        ]);

        $recipients = $this->resolveRecipients($validated);

        if ($recipients->isEmpty()) {
            return back()->with('error', 'No matching recipients found.');
        }

        $sender = Auth::user();

        foreach ($recipients as $recipient) {
            // Queued email
            Mail::to($recipient->email)->queue(
                new AdminNoticeMail($validated['subject'], $validated['body'], $sender->name)
            );

            // Database-only notification record (no real-time broadcast, per our design)
            Notification::create([
                'notifiable_type' => User::class,
                'notifiable_id' => $recipient->id,
                'actor_id' => $sender->id,
                'type' => 'email_sent',
                'title' => $validated['subject'],
                'message' => $validated['body'],
            ]);
        }

        return redirect()->route('send-email.create')->with('success', 'Email queued for ' . $recipients->count() . ' recipient(s).');
    }

    private function resolveRecipients(array $validated)
    {
        return match ($validated['recipient_type']) {
            'individual' => User::whereIn('id', $validated['user_ids'] ?? [])->get(),
            'program' => User::whereHas('student', fn ($q) => $q->where('program_id', $validated['program_id']))->get(),
            'all_students' => User::whereHas('roles', fn ($q) => $q->where('name', 'Student'))->get(),
            'all_teachers' => User::whereHas('roles', fn ($q) => $q->where('name', 'Teacher'))->get(),
            default => collect(),
        };
    }
}
