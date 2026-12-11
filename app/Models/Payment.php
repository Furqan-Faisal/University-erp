<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    protected $fillable = ['fee_challan_id', 'payment_method_id', 'amount_paid', 'payment_date', 'reference_no'];

    public function feeChallan()
    {
        return $this->belongsTo(FeeChallan::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
