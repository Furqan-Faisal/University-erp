<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\AcademicSession;
use App\Models\Program;
use App\Models\Student;
use App\Models\StudentAcademicSummary;
use App\Models\Payment;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
    $search  = $request->input('search');

    $semesters = Semester::with(['program', 'academicSession'])
        ->when($search, fn($q) => $q->whereHas('program', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%");
        }))
        ->orderBy('semester_number')
        ->paginate($perPage)
        ->appends($request->query());
        return view('admin.semesters.index', compact('semesters', 'perPage', 'search'));
    }

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');

        $semesters = Semester::with(['program', 'academicSession'])
            ->when($search, fn($q) => $q->whereHas('program', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            }))
            ->orderBy('semester_number')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name', 'Program', 'Session', 'Sem Number'];

        $rows = collect($semesters->items())->map(fn ($s, $index) => [
            $index + 1,
            $s->name,
            $s->program?->name ?? '-',
            $s->academicSession?->name ?? '-',
            $s->semester_number ?? '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Semesters List',
            headers: $headers,
            rows: $rows,
            filename: 'semesters-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function show(Semester $semester)
    {
        $semester->load(['program', 'academicSession']);

        // All subjects offered in this semester, with everything needed
        // to show enrolled-count and result-approval status per offering.
        $offerings = $semester->offerings()
            ->with(['subject', 'section', 'teacher.employee', 'enrollments', 'timetables', 'courseResultSubmission'])
            ->get();

        // Students currently sitting in this semester
        $students = Student::where('current_semester_id', $semester->id)
            ->with('program')
            ->orderBy('first_name')
            ->get();

        // Combined timetable across every offering in this semester
        $timetableRows = $offerings
            ->flatMap(function ($offering) {
                return $offering->timetables->map(function ($t) use ($offering) {
                    return (object) [
                        'day_of_week' => $t->day_of_week,
                        'start_time' => $t->start_time,
                        'end_time' => $t->end_time,
                        'room' => $t->room,
                        'subject' => $offering->subject->name,
                        'section' => $offering->section->name,
                        'teacher' => $offering->teacher->employee->first_name . ' ' . $offering->teacher->employee->last_name,
                    ];
                });
            })
            ->sortBy('day_of_week')
            ->values();

        // SGPA/CGPA summary per student for this semester
        $academicSummaries = StudentAcademicSummary::where('semester_id', $semester->id)
    ->with(['student' => fn ($q) => $q->withTrashed()])
    ->get()
    ->filter(fn ($summary) => $summary->student !== null) // safety net for genuinely orphaned rows
    ->values();

        $totalEnrolled = $offerings->sum(fn ($o) => $o->enrollments->count());

        // Total revenue collected for this semester: sum of all payments
        // made against fee challans whose fee structure belongs to this semester.
        $totalRevenue = Payment::whereHas('feeChallan.feeStructure', function ($query) use ($semester) {
            $query->where('semester_id', $semester->id);
        })->sum('amount_paid');

        return view('admin.semesters.show', compact(
            'semester', 'offerings', 'students', 'timetableRows', 'academicSummaries', 'totalEnrolled', 'totalRevenue'
        ));
    }

    public function create()
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        $programs = Program::orderBy('name')->get();
        return view('admin.semesters.create', compact('sessions', 'programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'program_id' => 'required|exists:programs,id',
            'name' => 'required|string|max:30',
            'semester_number' => 'nullable|integer|min:1|max:20',
        ]);

        Semester::create($validated);

        return redirect()->route('semesters.index')->with('success', 'Semester added successfully.');
    }

    public function edit(Semester $semester)
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        $programs = Program::orderBy('name')->get();
        return view('admin.semesters.edit', compact('semester', 'sessions', 'programs'));
    }

    public function update(Request $request, Semester $semester)
    {
        $validated = $request->validate([
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'program_id' => 'required|exists:programs,id',
            'name' => 'required|string|max:30',
            'semester_number' => 'nullable|integer|min:1|max:20',
        ]);

        $semester->update($validated);

        return redirect()->route('semesters.index')->with('success', 'Semester updated successfully.');
    }

    public function destroy(Semester $semester)
    {
        $semester->delete();
        return redirect()->route('semesters.index')->with('success', 'Semester deleted successfully.');
    }


}
