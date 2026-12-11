<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\FeeChallan;
use App\Models\Student;
use App\Models\FeeStructure;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Services\PdfExportService;

class FeeChallanController extends Controller
{
   public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $challans = FeeChallan::with('student', 'feeStructure')
        ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('accountant.fee-challans.index', compact('challans', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $challans = FeeChallan::with('student', 'feeStructure')
            ->when($search, fn($q) => $q->whereHas('student', function ($q2) use ($search) {
                $q2->where('first_name', 'like', "%{$search}%")
                   ->orWhere('last_name', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Student', 'Reg No', 'Fee Title', 'Amount', 'Due Date', 'Status'];

        $rows = collect($challans->items())->map(fn ($c) => [
            $c->student->first_name . ' ' . $c->student->last_name,
            $c->student->student_reg_no,
            $c->feeStructure->title,
            number_format($c->amount, 2),
            $c->due_date ?? '-',
            ucfirst($c->status),
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Fee Challans',
            headers: $headers,
            rows: $rows,
            filename: 'fee-challans-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('accountant.fee-challans.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        $validated['status'] = 'unpaid';

        $challan = FeeChallan::create($validated);

         // Notify the student that a new fee challan has been generated.

NotificationService::send(
    recipient: $challan->student->user,
    type: 'fee_challan_generated',
    title: 'New Fee Challan Generated',
    message: 'A new fee challan of amount ' . number_format($challan->amount, 2) . ' has been generated for you.',
    actor: auth()->user(),
    data: ['link' => route('student.fee-challans', ['role' => 'student'])],
);

        return redirect()->route('fee-challans.index')->with('success', 'Fee challan generated successfully.');
    }

    public function edit(FeeChallan $feeChallan)
    {
        if ($feeChallan->status !== 'unpaid') {
            return back()->with('error', 'Cannot edit: this challan already has payments recorded against it.');
        }

        return view('accountant.fee-challans.edit', array_merge(['feeChallan' => $feeChallan], $this->formData()));
    }

    public function update(Request $request, FeeChallan $feeChallan)
    {
        if ($feeChallan->status !== 'unpaid') {
            return back()->with('error', 'Cannot edit: this challan already has payments recorded against it.');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        $feeChallan->update($validated);

        return redirect()->route('fee-challans.index')->with('success', 'Fee challan updated successfully.');
    }

    public function destroy(FeeChallan $feeChallan)
    {
        if ($feeChallan->payments()->exists()) {
            return back()->with('error', 'Cannot delete: payments already exist against this challan.');
        }

        $feeChallan->delete();

        return redirect()->route('fee-challans.index')->with('success', 'Fee challan deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'students' => Student::orderBy('first_name')->get(),
            'feeStructures' => FeeStructure::with('program')->orderByDesc('id')->get(),
        ];
    }
}
