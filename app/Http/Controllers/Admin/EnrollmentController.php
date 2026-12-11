<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\SubjectOffering;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 10);
    $search  = $request->input('search');

    $enrollments = Enrollment::with(['student', 'subjectOffering.subject', 'subjectOffering.semester'])
        ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%")
               ->orWhere('student_reg_no', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.enrollments.index', compact('enrollments', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');

        $enrollments = Enrollment::with(['student', 'subjectOffering.subject', 'subjectOffering.semester'])
            ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
                $q2->where('first_name', 'like', "%{$search}%")
                   ->orWhere('last_name', 'like', "%{$search}%")
                   ->orWhere('student_reg_no', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Student', 'Subject', 'Semester', 'Enrolled On'];

        $rows = collect($enrollments->items())->map(fn ($e, $index) => [
            $index + 1,
            $e->student ? $e->student->first_name . ' ' . $e->student->last_name . ' (' . $e->student->student_reg_no . ')' : '-',
            $e->subjectOffering?->subject?->name ?? '-',
            $e->subjectOffering?->semester?->name ?? '-',
            $e->created_at ? $e->created_at->format('Y-m-d') : '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Enrollments List',
            headers: $headers,
            rows: $rows,
            filename: 'enrollments-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.enrollments.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_offering_id' => 'required|exists:subject_offerings,id',
        ]);

        $this->ensureNoDuplicate($validated);

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')->with('success', 'Student enrolled successfully.');
    }

    public function edit(Enrollment $enrollment)
    {
        return view('admin.enrollments.edit', array_merge(
            ['enrollment' => $enrollment],
            $this->formData()
        ));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_offering_id' => 'required|exists:subject_offerings,id',
        ]);

        $this->ensureNoDuplicate($validated, $enrollment->id);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        if ($enrollment->attendance()->exists()) {
            return back()->with('error', 'Cannot delete: attendance records exist for this enrollment.');
        }

        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'students' => Student::orderBy('first_name')->get(),
            'offerings' => SubjectOffering::with(['subject', 'semester'])->get(),
        ];
    }

    private function ensureNoDuplicate(array $data, ?int $ignoreId = null): void
    {
        $query = Enrollment::where('student_id', $data['student_id'])
            ->where('subject_offering_id', $data['subject_offering_id']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'subject_offering_id' => 'This student is already enrolled in this subject offering.',
            ]);
        }
    }
}
