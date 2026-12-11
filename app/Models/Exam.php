<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['subject_offering_id', 'exam_type_id', 'exam_date', 'total_marks'];

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }

    public function examType()
    {
        return $this->belongsTo(ExamType::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}