<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_number',
        'applicant_id',
        'program_id',
        'first_name',
        'last_name',
        'cnic',
        'date_of_birth',
        'gender',
        'email',
        'phone',
        'address',
        'guardian_name',
        'guardian_phone',
        'guardian_relation',
        'previous_qualification',
        'previous_institute',
        'previous_percentage',
        'previous_cgpa',
        'status',
        'fee_paid',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'converted_student_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'reviewed_at'   => 'datetime',
        'fee_paid'      => 'boolean',
        'previous_percentage' => 'decimal:2',
        'previous_cgpa'       => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (AdmissionApplication $application) {
            if (empty($application->reference_number)) {
                $application->reference_number = static::generateReferenceNumber();
            }
        });
    }

    public static function generateReferenceNumber(): string
    {
        $year = now()->format('Y');

        do {
            $sequence  = str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
            $candidate = "APP-{$year}-{$sequence}";
        } while (static::withTrashed()->where('reference_number', $candidate)->exists());

        return $candidate;
    }

    public function applicant()
{
    return $this->belongsTo(Applicant::class);
}

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function documents()
    {
        return $this->hasMany(AdmissionDocument::class);
    }

    public function feeChallans()
{
    return $this->hasMany(AdmissionFeeChallan::class);
}

public function processingFeeChallan()
{
    return $this->hasOne(AdmissionFeeChallan::class)->where('type', 'processing');
}

public function confirmationFeeChallan()
{
    return $this->hasOne(AdmissionFeeChallan::class)->where('type', 'confirmation');
}
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function convertedStudent()
    {
        return $this->belongsTo(Student::class, 'converted_student_id');
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'submitted'      => 'bg-secondary',
            'under_review'   => 'bg-info',
            'shortlisted'    => 'bg-warning text-dark',
            'test_scheduled' => 'bg-warning text-dark',
            'approved'       => 'bg-success',
            'rejected'       => 'bg-danger',
            'enrolled'       => 'bg-dark',
            default          => 'bg-secondary',
        };
    }
}
