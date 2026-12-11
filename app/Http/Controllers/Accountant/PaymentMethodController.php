<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use App\Services\PdfExportService;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $paymentMethods = PaymentMethod::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
        ->orderBy('name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('accountant.payment-methods.index', compact('paymentMethods', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $paymentMethods = PaymentMethod::when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Name'];

        $rows = collect($paymentMethods->items())->map(fn ($pm) => [
            $pm->name,
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Payment Methods',
            headers: $headers,
            rows: $rows,
            filename: 'payment-methods-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('accountant.payment-methods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:payment_methods,name',
        ]);

        PaymentMethod::create($validated);

        return redirect()->route('payment-methods.index')->with('success', 'Payment method added successfully.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('accountant.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:payment_methods,name,' . $paymentMethod->id,
        ]);

        $paymentMethod->update($validated);

        return redirect()->route('payment-methods.index')->with('success', 'Payment method updated successfully.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->payments()->exists()) {
            return back()->with('error', 'Cannot delete: this payment method is used in existing payments.');
        }

        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')->with('success', 'Payment method deleted successfully.');
    }
}
