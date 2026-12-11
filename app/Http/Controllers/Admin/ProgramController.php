<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Department;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $programs = Program::with('department.faculty')
        ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->when($search, fn($q) => $q->orWhere('code', 'like', "%{$search}%"))
        ->when($search, fn($q) => $q->orWhereHas('department', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%")
               ->orWhereHas('faculty', function ($q3) use ($search) {
                   $q3->where('name', 'like', "%{$search}%");
               });
        }))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.programs.index', compact('programs', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $programs = Program::with('department.faculty')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($search, fn($q) => $q->orWhere('code', 'like', "%{$search}%"))
            ->when($search, fn($q) => $q->orWhereHas('department', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%")
                   ->orWhereHas('faculty', function ($q3) use ($search) {
                       $q3->where('name', 'like', "%{$search}%");
                   });
            }))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Code', 'Name', 'Department', 'Duration'];

        $rows = collect($programs->items())->map(fn ($p, $index) => [
            $index + 1,
            $p->code ?? '-',
            $p->name,
            $p->department?->name ?? '-',
            $p->duration_years ? $p->duration_years . ' Years' : '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Programs List',
            headers: $headers,
            rows: $rows,
            filename: 'programs-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        $departments = Department::with('faculty')->orderBy('name')->get();
        return view('admin.programs.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:20',
            'duration_years' => 'nullable|integer|min:1|max:10',
        ]);

        Program::create($validated);

        return redirect()->route('programs.index')->with('success', 'Program added successfully.');
    }

    public function edit(Program $program)
    {
        $departments = Department::with('faculty')->orderBy('name')->get();
        return view('admin.programs.edit', compact('program', 'departments'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:20',
            'duration_years' => 'nullable|integer|min:1|max:10',
        ]);

        $program->update($validated);

        return redirect()->route('programs.index')->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program)
    {
        if ($program->semesters()->exists() || $program->students()->exists()) {
            return back()->with('error', 'Cannot delete: this program has semesters or students linked to it.');
        }

        $program->delete();

        return redirect()->route('programs.index')->with('success', 'Program deleted successfully.');
    }
}
