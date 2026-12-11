<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamType;
use Illuminate\Http\Request;

class ExamTypeController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $examTypes = ExamType::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.exam-types.index', compact('examTypes', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $examTypes = ExamType::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name'];

        $rows = collect($examTypes->items())->map(fn ($e, $index) => [
            $index + 1,
            $e->name,
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Exam Types List',
            headers: $headers,
            rows: $rows,
            filename: 'exam-types-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.exam-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:exam_types,name',
        ]);

        ExamType::create($validated);

        return redirect()->route('exam-types.index')->with('success', 'Exam type added successfully.');
    }

    public function edit(ExamType $examType)
    {
        return view('admin.exam-types.edit', compact('examType'));
    }

    public function update(Request $request, ExamType $examType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:exam_types,name,' . $examType->id,
        ]);

        $examType->update($validated);

        return redirect()->route('exam-types.index')->with('success', 'Exam type updated successfully.');


    }

    public function destroy(ExamType $examType)
    {
        if ($examType->exams()->exists()) {
            return back()->with('error', 'Cannot delete: this exam type is linked to existing exams.');
        }

        $examType->delete();

        return redirect()->route('exam-types.index')->with('success', 'Exam type deleted successfully.');
    }
}
