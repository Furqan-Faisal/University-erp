<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $category = $request->input('category');

        $expenses = Expense::with('recordedBy')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('expense_date')
            ->paginate($perPage)
            ->appends($request->query());

        return view('accountant.expenses.index', compact('expenses', 'perPage', 'category'));
    }

    public function create()
    {
        return view('accountant.expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:utilities,maintenance,supplies,other',
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['recorded_by'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->category === 'salaries') {
            return back()->with('error', 'Salary expenses cannot be deleted directly. They are managed through Payroll.');
        }

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
