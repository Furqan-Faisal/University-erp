<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class AcademicSessionController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $sessions = AcademicSession::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderByDesc('start_date')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.academic-sessions.index', compact('sessions', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $sessions = AcademicSession::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('start_date')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Name', 'Start Date', 'End Date'];

        $rows = collect($sessions->items())->map(fn ($s, $index) => [
            $index + 1,
            $s->name,
            $s->start_date ? \Carbon\Carbon::parse($s->start_date)->format('M d, Y') : '-',
            $s->end_date ? \Carbon\Carbon::parse($s->end_date)->format('M d, Y') : '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Academic Sessions List',
            headers: $headers,
            rows: $rows,
            filename: 'academic-sessions-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.academic-sessions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        AcademicSession::create($validated);

        return redirect()->route('academic-sessions.index')->with('success', 'Academic Session added successfully.');
    }

    public function edit(AcademicSession $academicSession)
    {
        return view('admin.academic-sessions.edit', ['session' => $academicSession]);
    }

    public function update(Request $request, AcademicSession $academicSession)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $academicSession->update($validated);

        return redirect()->route('academic-sessions.index')->with('success', 'Academic Session updated successfully.');
    }

    public function destroy(AcademicSession $academicSession)
    {
        if ($academicSession->semesters()->exists()) {
            return back()->with('error', 'This session contains semesters. Please delete them first.');
        }

        $academicSession->delete();

        return redirect()->route('academic-sessions.index')->with('success', 'Academic Session deleted successfully.');
    }
}
