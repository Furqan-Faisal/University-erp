<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Program;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $sections = Section::with('program')
        ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.sections.index', compact('sections', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $sections = Section::with('program')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name', 'Program'];

        $rows = collect($sections->items())->map(fn ($s, $index) => [
            $index + 1,
            $s->name,
            $s->program?->name ?? '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Sections List',
            headers: $headers,
            rows: $rows,
            filename: 'sections-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        $programs = Program::orderBy('name')->get();
        return view('admin.sections.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'name' => 'required|string|max:30',
        ]);

        Section::create($validated);

        return redirect()->route('sections.index')->with('success', 'Section added successfully.');
    }

    public function edit(Section $section)
    {
        $programs = Program::orderBy('name')->get();
        return view('admin.sections.edit', compact('section', 'programs'));
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'name' => 'required|string|max:30',
        ]);

        $section->update($validated);

        return redirect()->route('sections.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(Section $section)
    {
        if ($section->offerings()->exists()) {
            return back()->with('error', 'Cannot delete: this section has subject offerings linked to it.');
        }

        $section->delete();

        return redirect()->route('sections.index')->with('success', 'Section deleted successfully.');
    }
}
