<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = ['subject_offering_id', 'exam_date', 'start_time', 'end_time', 'room'];

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }
    public function invigilators()
{
    return $this->belongsToMany(Employee::class, 'exam_schedule_invigilators');
}
}
