<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'category', 'title', 'amount', 'expense_date', 'notes',
        'employee_id', 'payroll_run_id', 'recorded_by',
    ];

    public static function categoryLabels(): array
    {
        return [
            'salaries' => 'Salaries',
            'utilities' => 'Utilities',
            'maintenance' => 'Maintenance',
            'supplies' => 'Supplies',
            'other' => 'Other',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
