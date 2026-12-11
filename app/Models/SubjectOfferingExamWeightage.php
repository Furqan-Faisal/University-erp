<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectOfferingExamWeightage extends Model
{
    protected $fillable = ['subject_offering_id', 'exam_type_id', 'weightage'];

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }

    public function examType()
    {
        return $this->belongsTo(ExamType::class);
    }
}