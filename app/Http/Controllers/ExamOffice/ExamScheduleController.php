<?php

namespace App\Http\Controllers\ExamOffice;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\SubjectOffering;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $offerings = SubjectOffering::with(['subject', 'section', 'examSchedule'])
        ->when($search, fn($q) => $q->whereHas('subject', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%");
        }))
        ->paginate($perPage)
        ->appends($request->query());

    return view('exam-office.schedules.index', compact('offerings', 'perPage', 'search'));
}

    public function edit(SubjectOffering $subjectOffering)
    {
        $schedule = $subjectOffering->examSchedule;
        $employees = \App\Models\Employee::orderBy('first_name')->get();
        $selectedInvigilators = $schedule?->invigilators()->pluck('employees.id')->toArray() ?? [];

        return view('exam-office.schedules.edit', compact('subjectOffering', 'schedule', 'employees', 'selectedInvigilators'));
    }

    public function update(Request $request, SubjectOffering $subjectOffering)
    {
        $validated = $request->validate([
            'exam_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:30',
            'invigilator_ids' => 'nullable|array',
            'invigilator_ids.*' => 'exists:employees,id',
        ]);

        $schedule = ExamSchedule::updateOrCreate(
            ['subject_offering_id' => $subjectOffering->id],
            [
                'exam_date' => $validated['exam_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'room' => $validated['room'] ?? null,
            ]
        );

        $schedule->invigilators()->sync($validated['invigilator_ids'] ?? []);

        // Notify every student enrolled in this course that their exam schedule is out
        $subjectOffering->load('subject');

        $enrolledStudents = $subjectOffering->enrollments()->with('student.user')->get()
            ->map(fn ($en) => $en->student->user)
            ->filter();

        NotificationService::sendToMany(
            recipients: $enrolledStudents,
            type: 'exam_schedule_published',
            title: 'Exam Schedule Published',
            message: 'Your exam schedule for ' . $subjectOffering->subject->name . ' has been published.',
            actor: auth()->user(),
            data: ['link' => route('student.exam-slip', ['role' => 'student'])],
        );

        return redirect()->route('exam-office.schedules.index')->with('success', 'Exam schedule saved.');
    }

    public function destroy(SubjectOffering $subjectOffering)
    {
        $subjectOffering->examSchedule?->delete();
        return back()->with('success', 'Exam schedule removed.');
    }
}
