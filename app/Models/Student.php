<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'student_reg_no', 'first_name', 'last_name',
        'program_id', 'current_semester_id',
        'guardian_name', 'guardian_phone', 'guardian_relation', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
{
    return $this->belongsTo(Program::class);
}

public function currentSemester()
{
    return $this->belongsTo(Semester::class, 'current_semester_id');
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function academicSummaries()
{
    return $this->hasMany(StudentAcademicSummary::class);
}
public function feeChallans()
{
    return $this->hasMany(FeeChallan::class);
}

/**
 * Generate the next registration number in the format:
 * {UniversityCode}-{ProgramCode}-{Season}{YY}-{4-digit sequence}
 * e.g. SU-BSCS-F26-0001. The sequence restarts per program+batch combination.
 */
public static function generateRegNo(int $programId, string $season): string
{
    $program = Program::findOrFail($programId);
    $uniCode = config('app.university_code', 'SU');
    $seasonCode = strtoupper(substr($season, 0, 1));
    $yearShort = now()->format('y');

    $prefix = $uniCode . '-' . strtoupper($program->code ?? 'STD') . '-' . $seasonCode . $yearShort . '-';

    // Pull every existing reg_no under this prefix (including soft-deleted,
    // so we never reissue a number that was ever used) and find the true
    // numeric maximum — not a string comparison, which breaks on inconsistent
    // zero-padding (e.g. "-001" vs "-0001").
    $existing = static::where('student_reg_no', 'like', $prefix . '%')
        ->withTrashed()
        ->pluck('student_reg_no');

    $maxSequence = 0;

    foreach ($existing as $regNo) {
        $suffix = substr($regNo, strlen($prefix));

        if (ctype_digit($suffix)) {
            $maxSequence = max($maxSequence, (int) $suffix);
        }
    }

    return $prefix . str_pad($maxSequence + 1, 4, '0', STR_PAD_LEFT);
}
}

