<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $departments = Department::with('faculty')
        ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.departments.index', compact('departments', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $departments = Department::with('faculty')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name', 'Faculty'];

        $rows = collect($departments->items())->map(fn ($d, $index) => [
            $index + 1,
            $d->name,
            $d->faculty?->name ?? '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Departments List',
            headers: $headers,
            rows: $rows,
            filename: 'departments-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        $faculties = Faculty::orderBy('name')->get();
        return view('admin.departments.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'name' => 'required|string|max:100',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')->with('success', 'Department added successfully.');
    }

    public function edit(Department $department)
    {
        $faculties = Faculty::orderBy('name')->get();
        return view('admin.departments.edit', compact('department', 'faculties'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'name' => 'required|string|max:100',
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->programs()->exists() || $department->employees()->exists()) {
            return back()->with('error', 'Cannot delete: this department has programs or employees linked to it.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}
