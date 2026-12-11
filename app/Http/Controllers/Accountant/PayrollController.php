<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Models\PayrollRun;
use App\Models\Employee;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index()
    {
        $runs = PayrollRun::with('processor')->orderByDesc('year')->orderByDesc('month')->get();
        return view('accountant.payroll.index', compact('runs'));
    }

    public function create()
    {
        $employeesWithSalary = Employee::whereNotNull('salary')
            ->where('status', 'active')
            ->count();

        return view('accountant.payroll.create', compact('employeesWithSalary'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
        ]);

        // Cast explicitly — Carbon 3.x setters (month(), etc.) reject strings
        $validated['month'] = (int) $validated['month'];
        $validated['year'] = (int) $validated['year'];

        $alreadyProcessed = PayrollRun::where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($alreadyProcessed) {
            return back()->with('error', 'Payroll for this month has already been processed.');
        }

        $employees = Employee::whereNotNull('salary')
            ->where('status', 'active')
            ->get();

        if ($employees->isEmpty()) {
            return back()->with('error', 'No active employees with a salary set. Please set salaries first.');
        }

        $monthName = Carbon::create()->month($validated['month'])->format('F');
        $expenseDate = Carbon::create($validated['year'], $validated['month'])->endOfMonth();

        DB::transaction(function () use ($employees, $validated, $monthName, $expenseDate) {
            $payrollRun = PayrollRun::create([
                'month' => $validated['month'],
                'year' => $validated['year'],
                'total_amount' => $employees->sum('salary'),
                'employees_count' => $employees->count(),
                'processed_by' => Auth::id(),
            ]);

            foreach ($employees as $employee) {
                Expense::create([
                    'category' => 'salaries',
                    'title' => 'Salary - ' . $employee->first_name . ' ' . $employee->last_name . ' - ' . $monthName . ' ' . $validated['year'],
                    'amount' => $employee->salary,
                    'expense_date' => $expenseDate,
                    'employee_id' => $employee->id,
                    'payroll_run_id' => $payrollRun->id,
                    'recorded_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('payroll.index')->with('success', 'Payroll processed successfully for ' . $monthName . ' ' . $validated['year'] . '.');
    }

    public function show(PayrollRun $payrollRun)
    {
        $payrollRun->load('expenses.employee');
        return view('accountant.payroll.show', compact('payrollRun'));
    }
}
