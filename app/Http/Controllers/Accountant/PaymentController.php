<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\FeeChallan;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Services\PdfExportService;

class PaymentController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $payments = Payment::with('feeChallan.student', 'paymentMethod')
        ->when($search, fn($q) => $q->whereHas('feeChallan.student', function ($q2) use ($search) {
            $q2->where('first_name', 'like', "%{$search}%")
               ->orWhere('last_name', 'like', "%{$search}%");
        }))
        ->orderByDesc('id')
        ->paginate($perPage)
        ->appends($request->query());

    return view('accountant.payments.index', compact('payments', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $payments = Payment::with('feeChallan.student', 'paymentMethod')
            ->when($search, fn($q) => $q->whereHas('feeChallan.student', function ($q2) use ($search) {
                $q2->where('first_name', 'like', "%{$search}%")
                   ->orWhere('last_name', 'like', "%{$search}%");
            }))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Student', 'Amount Paid', 'Method', 'Date', 'Reference No'];

        $rows = collect($payments->items())->map(fn ($p) => [
            $p->feeChallan->student->first_name . ' ' . $p->feeChallan->student->last_name,
            number_format($p->amount_paid, 2),
            $p->paymentMethod->name,
            $p->payment_date,
            $p->reference_no ?? '-',
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Payments',
            headers: $headers,
            rows: $rows,
            filename: 'payments-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create(Request $request)
    {
        $challans = FeeChallan::with('student', 'feeStructure')
            ->where('status', '!=', 'paid')
            ->get();

        $paymentMethods = PaymentMethod::orderBy('name')->get();

        // If we arrived here via "Record Payment" from a specific challan, pre-select it
        $selectedChallanId = $request->query('challan');

        return view('accountant.payments.create', compact('challans', 'paymentMethods', 'selectedChallanId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fee_challan_id' => 'required|exists:fee_challans,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'reference_no' => 'nullable|string|max:50',
        ]);

        $challan = FeeChallan::findOrFail($validated['fee_challan_id']);

        // Don't allow overpaying beyond what's actually still owed
        if ($validated['amount_paid'] > $challan->balanceRemaining()) {
            return back()
                ->withErrors(['amount_paid' => 'Amount exceeds the remaining balance of ' . number_format($challan->balanceRemaining(), 2) . '.'])
                ->withInput();
        }

        Payment::create($validated);

        // Notify the student that a payment has been recorded for their challan

NotificationService::send(
    recipient: $challan->student->user,
    type: 'payment_recorded',
    title: 'Payment Received',
    message: 'Your payment of ' . number_format($validated['amount_paid'], 2) . ' has been recorded.',
    actor: auth()->user(),
    data: ['link' => route('student.fee-challans', ['role' => 'student'])],
);

        // Update challan status based on the new total paid
        $challan->status = $challan->balanceRemaining() <= 0 ? 'paid' : 'unpaid';
        $challan->save();

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
