<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionFeeChallan extends Model
{
    protected $fillable = [
        'admission_application_id',
        'type',
        'challan_no',
        'semester_id',
        'admission_fee_amount',
        'semester_fee_amount',
        'amount',
        'due_date',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'due_date'             => 'date',
        'paid_at'               => 'datetime',
        'admission_fee_amount'  => 'decimal:2',
        'semester_fee_amount'   => 'decimal:2',
        'amount'                => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (AdmissionFeeChallan $challan) {
            if (empty($challan->challan_no)) {
                $challan->challan_no = static::generateChallanNo();
            }
        });
    }

    public static function generateChallanNo(): string
    {
        $year = now()->format('Y');

        do {
            $sequence  = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
            $candidate = "ADM-CH-{$year}-{$sequence}";
        } while (static::where('challan_no', $candidate)->exists());

        return $candidate;
    }

    public function application()
    {
        return $this->belongsTo(AdmissionApplication::class, 'admission_application_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
