<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\FeeStructure;
use App\Models\Program;
use App\Models\Semester;
use Illuminate\Http\Request;
use App\Services\PdfExportService;

class FeeStructureController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $feeStructures = FeeStructure::with('program', 'semester')
        ->when($search, fn($q) => $q->whereHas('program', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('accountant.fee-structures.index', compact('feeStructures', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $feeStructures = FeeStructure::with('program', 'semester')
            ->when($search, fn($q) => $q->whereHas('program', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Title', 'Program', 'Semester', 'Amount'];

        $rows = collect($feeStructures->items())->map(fn ($fs) => [
            $fs->title,
            $fs->program->name,
            $fs->semester->name ?? '-',
            number_format($fs->amount, 2),
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Fee Structures',
            headers: $headers,
            rows: $rows,
            filename: 'fee-structures-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('accountant.fee-structures.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'title' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
        ]);

        FeeStructure::create($validated);

        return redirect()->route('fee-structures.index')->with('success', 'Fee structure added successfully.');
    }

    public function edit(FeeStructure $feeStructure)
    {
        return view('accountant.fee-structures.edit', array_merge(['feeStructure' => $feeStructure], $this->formData()));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'title' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
        ]);

        $feeStructure->update($validated);

        return redirect()->route('fee-structures.index')->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        if ($feeStructure->challans()->exists()) {
            return back()->with('error', 'Cannot delete: this fee structure has challans linked to it.');
        }

        $feeStructure->delete();

        return redirect()->route('fee-structures.index')->with('success', 'Fee structure deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'programs' => Program::orderBy('name')->get(),
            'semesters' => Semester::with('program')->orderBy('semester_number')->get(),
        ];
    }
}
