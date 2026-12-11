<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Program;
use App\Models\Semester;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Mail\WelcomeStudentMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Services\PdfExportService;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');

        $students = Student::with('program', 'currentSemester')
            ->when($search, function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_reg_no', 'like', "%{$search}%")
                    ->orWhereHas('program', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });


            })
            ->orderBy('first_name')
            ->paginate($perPage)
            ->appends($request->query());

        return view('admin.students.index', compact('students', 'perPage', 'search'));
    }

    public function exportPdf(Request $request)
{
    $perPage = $request->input('per_page', 10);
    $search  = $request->input('search');

    $students = Student::with('program', 'currentSemester')
        ->when($search, function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('student_reg_no', 'like', "%{$search}%")
              ->orWhereHas('program', function ($q2) use ($search) {
                  $q2->where('name', 'like', "%{$search}%");
              });
        })
        ->orderBy('first_name')
        ->paginate($perPage)
        ->appends($request->query());

    $headers = ['Reg No', 'Name', 'Program', 'Semester', 'Status'];

    $rows = collect($students->items())->map(fn ($s) => [
        $s->student_reg_no,
        $s->first_name . ' ' . $s->last_name,
        $s->program?->name ?? '-',
        $s->currentSemester?->name ?? '-',
        ucfirst($s->status),
    ])->toArray();

    return app(PdfExportService::class)->export(
    title: 'Students List',
    headers: $headers,
    rows: $rows,
    filename: 'students-list-' . now()->format('Y-m-d_H-i-s'),
);
}

    public function create()
    {
        $programs = Program::orderBy('name')->get();
        $semesters = Semester::with('program')->orderBy('semester_number')->get();
        return view('admin.students.create', compact('programs', 'semesters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'program_id' => 'required|exists:programs,id',
            'season' => 'required|in:Fall,Spring',
            'current_semester_id' => 'nullable|exists:semesters,id',
            'guardian_name' => 'nullable|string|max:100',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_relation' => 'nullable|string|max:50',
            'status' => 'required|in:active,suspended,graduated,dropped',
        ]);

        app(\App\Services\StudentEnrollmentService::class)->createFromData($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully. Login details have been emailed.');
    }

    public function edit(Student $student)
    {
        $programs = Program::orderBy('name')->get();
        $semesters = Semester::with('program')->orderBy('semester_number')->get();
        return view('admin.students.edit', compact('student', 'programs', 'semesters'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_reg_no' => 'required|string|max:30|unique:students,student_reg_no,' . $student->id,
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'program_id' => 'required|exists:programs,id',
            'current_semester_id' => 'nullable|exists:semesters,id',
            'guardian_name' => 'nullable|string|max:100',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_relation' => 'nullable|string|max:50',
            'status' => 'required|in:active,suspended,graduated,dropped',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
