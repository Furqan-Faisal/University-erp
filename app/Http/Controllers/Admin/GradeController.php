<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use App\Services\PdfExportService;

class GradeController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $grades = Grade::when($search, fn($q) => $q->where('letter', 'like', "%{$search}%"))
        ->orderByDesc('min_marks')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.grades.index', compact('grades', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $grades = Grade::when($search, fn($q) => $q->where('letter', 'like', "%{$search}%"))
            ->orderByDesc('min_marks')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Letter', 'Min Marks', 'Max Marks', 'GPA Point'];

        $rows = collect($grades->items())->map(fn ($g) => [
            $g->letter,
            $g->min_marks,
            $g->max_marks,
            $g->gpa_point,
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Grades',
            headers: $headers,
            rows: $rows,
            filename: 'grades-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.grades.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter' => 'required|string|max:5',
            'min_marks' => 'required|integer|min:0|max:100',
            'max_marks' => 'required|integer|min:0|max:100|gte:min_marks',
            'gpa_point' => 'required|numeric|min:0|max:4',
        ]);

        Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Grade added successfully.');
    }

    public function edit(Grade $grade)
    {
        return view('admin.grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'letter' => 'required|string|max:5',
            'min_marks' => 'required|integer|min:0|max:100',
            'max_marks' => 'required|integer|min:0|max:100|gte:min_marks',
            'gpa_point' => 'required|numeric|min:0|max:4',
        ]);

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Grade updated successfully.');
    }

    public function destroy(Grade $grade)
    {
        if ($grade->results()->exists()) {
            return back()->with('error', 'Cannot delete: this grade is already used in results.');
        }

        $grade->delete();

        return redirect()->route('grades.index')->with('success', 'Grade deleted successfully.');
    }
}
