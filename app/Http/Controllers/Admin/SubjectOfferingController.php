<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubjectOffering;
use App\Models\Subject;
use App\Models\Semester;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SubjectOfferingController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $offerings = SubjectOffering::with(['subject', 'semester.program', 'section', 'teacher.employee'])
        ->when($search, fn($q) => $q->whereHas('subject', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%")
               ->orWhere('code', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.subject-offerings.index', compact('offerings', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $offerings = SubjectOffering::with(['subject', 'semester.program', 'section', 'teacher.employee'])
            ->when($search, fn($q) => $q->whereHas('subject', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Subject', 'Teacher', 'Section', 'Semester', 'Capacity'];

        $rows = collect($offerings->items())->map(fn ($o, $index) => [
            $index + 1,
            $o->subject?->name ?? '-',
            $o->teacher?->employee ? $o->teacher->employee->first_name . ' ' . $o->teacher->employee->last_name : '-',
            $o->section?->name ?? '-',
            $o->semester?->name ?? '-',
            $o->max_seats ?? '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Subject Offerings List',
            headers: $headers,
            rows: $rows,
            filename: 'subject-offerings-list-' . now()->format('Y-m-d_H-i-s'),
            orientation: 'landscape'
        );
    }

    public function create()
    {
        return view('admin.subject-offerings.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'section_id' => 'required|exists:sections,id',
            'teacher_id' => 'required|exists:teachers,id',
            'max_seats' => 'nullable|integer|min:1|max:500',
        ]);

        $this->ensureNoDuplicate($validated);

        SubjectOffering::create($validated);

        return redirect()->route('subject-offerings.index')->with('success', 'Subject offering added successfully.');
    }

    public function edit(SubjectOffering $subjectOffering)
    {
        return view('admin.subject-offerings.edit', array_merge(
            ['offering' => $subjectOffering],
            $this->formData()
        ));
    }

    public function update(Request $request, SubjectOffering $subjectOffering)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'semester_id' => 'required|exists:semesters,id',
            'section_id' => 'required|exists:sections,id',
            'teacher_id' => 'required|exists:teachers,id',
            'max_seats' => 'nullable|integer|min:1|max:500',
        ]);

        $this->ensureNoDuplicate($validated, $subjectOffering->id);

        $subjectOffering->update($validated);

        return redirect()->route('subject-offerings.index')->with('success', 'Subject offering updated successfully.');
    }

    public function destroy(SubjectOffering $subjectOffering)
    {
        $subjectOffering->delete();
        return redirect()->route('subject-offerings.index')->with('success', 'Subject offering deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'subjects' => Subject::orderBy('name')->get(),
            'semesters' => Semester::with('program')->orderBy('semester_number')->get(),
            'sections' => Section::with('program')->orderBy('name')->get(),
            'teachers' => Teacher::with('employee')->get(),
        ];
    }

    private function ensureNoDuplicate(array $data, ?int $ignoreId = null): void
    {
        $query = SubjectOffering::where('subject_id', $data['subject_id'])
            ->where('semester_id', $data['semester_id'])
            ->where('section_id', $data['section_id']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'subject_id' => 'This subject is already offered for the selected semester and section.',
            ]);
        }
    }
}
