<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
    'user_id', 'employee_code', 'first_name', 'last_name',
    'cnic', 'phone', 'designation', 'salary', 'department_id',
    'status', 'joining_date',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    // Dean/HOD scope ke liye — department se faculty nikalne ka shortcut
    public function faculty()
    {
        return $this->department?->faculty;
    }



/**
 * Generate the next employee code in the format EMP-0001, sequential
 * across the whole university. Includes soft-deleted records so a
 * code is never reissued.
 */
public static function generateEmployeeCode(): string
{
    $prefix = 'EMP-';

    $existing = static::where('employee_code', 'like', $prefix . '%')
        ->withTrashed()
        ->pluck('employee_code');

    $maxSequence = 0;

    foreach ($existing as $code) {
        $suffix = substr($code, strlen($prefix));

        if (ctype_digit($suffix)) {
            $maxSequence = max($maxSequence, (int) $suffix);
        }
    }

    return $prefix . str_pad($maxSequence + 1, 4, '0', STR_PAD_LEFT);
}
}
