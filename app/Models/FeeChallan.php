<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeChallan extends Model
{
    protected $fillable = ['student_id', 'fee_structure_id', 'amount', 'due_date', 'status'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Total amount actually paid so far against this challan.
     */
    public function totalPaid(): float
    {
        return $this->payments()->sum('amount_paid');
    }

    public function balanceRemaining(): float
    {
        return $this->amount - $this->totalPaid();
    }
}