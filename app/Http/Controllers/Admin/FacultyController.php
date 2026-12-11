<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $faculties = Faculty::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.faculties.index', compact('faculties', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $faculties = Faculty::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name'];
        
        $rows = collect($faculties->items())->map(fn ($f, $index) => [
            $index + 1,
            $f->name,
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Faculties List',
            headers: $headers,
            rows: $rows,
            filename: 'faculties-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:faculties,name',
        ]);

        Faculty::create($validated);

        return redirect()->route('faculties.index')->with('success', 'Faculty added successfully.');
    }

    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:faculties,name,' . $faculty->id,
        ]);

        $faculty->update($validated);

        return redirect()->route('faculties.index')->with('success', 'Faculty updated successfully.');
    }

    public function destroy(Faculty $faculty)
    {
        if ($faculty->departments()->exists()) {
            return back()->with('error', 'Cannot delete: this faculty has departments linked to it.');
        }

        $faculty->delete();

        return redirect()->route('faculties.index')->with('success', 'Faculty deleted successfully.');
    }
}
