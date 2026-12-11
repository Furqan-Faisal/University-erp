<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    protected $fillable = ['month', 'year', 'total_amount', 'employees_count', 'processed_by'];

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function monthName(): string
    {
        return \Carbon\Carbon::create()->month($this->month)->format('F') . ' ' . $this->year;
    }
}
