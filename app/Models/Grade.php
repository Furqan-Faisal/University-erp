<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['letter', 'min_marks', 'max_marks', 'gpa_point'];

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Find the matching grade row for a given marks value.
     * Used when a teacher submits a result, so the letter grade
     * is derived automatically instead of picked manually.
     */
    public static function forMarks(float $marks): ?self
    {
        return static::where('min_marks', '<=', $marks)
            ->where('max_marks', '>=', $marks)
            ->first();
    }
}