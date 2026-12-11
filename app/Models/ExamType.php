<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamType extends Model
{
    protected $fillable = ['name', 'subject_offering_id', 'is_global'];

    protected $casts = [
        'is_global' => 'boolean',
    ];

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }

    /**
     * Every exam type a teacher can use for one specific course:
     * the university-wide global types, plus any custom type this
     * teacher created just for this subject offering.
     */
    public static function availableFor(int $subjectOfferingId)
    {
        return static::where('is_global', true)
            ->orWhere('subject_offering_id', $subjectOfferingId)
            ->orderBy('name')
            ->get();
    }
}