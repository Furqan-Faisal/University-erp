<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SubjectOffering;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * List the subject offerings assigned to the logged-in teacher,
     * so they can pick which class to mark attendance for.
     */
    public function myClasses()
    {
        $teacher = $this->currentTeacher();

        $offerings = SubjectOffering::with(['subject', 'section', 'semester'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.attendance.my-classes', compact('offerings'));
    }

    /**
     * Show the attendance-marking form for one specific class (subject offering),
     * for a given date. Defaults to today.
     */
    public function create(SubjectOffering $subjectOffering, Request $request)
    {
        $this->authorizeOffering($subjectOffering);

        $date = $request->query('date', now()->format('Y-m-d'));

        $enrollments = $subjectOffering->enrollments()->with('student')->get();

        // Pre-load any attendance already marked for this date, keyed by enrollment_id
        $existing = Attendance::whereIn('enrollment_id', $enrollments->pluck('id'))
            ->where('date', $date)
            ->get()
            ->keyBy('enrollment_id');

        return view('teacher.attendance.create', compact('subjectOffering', 'enrollments', 'existing', 'date'));
    }

    /**
     * Save attendance for all students in the class for the given date.
     * Uses updateOrCreate so re-submitting the same date just updates it,
     * matching the ERD's UNIQUE(enrollment_id, date) rule.
     */
    public function store(Request $request, SubjectOffering $subjectOffering)
    {
        $this->authorizeOffering($subjectOffering);

        $validated = $request->validate([
            'date' => 'required|date',
            'status' => 'required|array',
            'status.*' => 'in:present,absent,late,leave',
        ]);

        foreach ($validated['status'] as $enrollmentId => $status) {
            Attendance::updateOrCreate(
                [
                    'enrollment_id' => $enrollmentId,
                    'date' => $validated['date'],
                ],
                [
                    'status' => $status,
                    'marked_by' => Auth::id(),
                ]
            );
        }

        return redirect()
            ->route('teacher.attendance.create', ['subjectOffering' => $subjectOffering->id, 'date' => $validated['date']])
            ->with('success', 'Attendance saved successfully.');
    }

    /**
     * Make sure the logged-in teacher actually owns this subject offering.
     * Prevents a teacher from marking attendance for someone else's class
     * just by guessing a URL.
     */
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