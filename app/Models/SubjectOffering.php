<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectOffering extends Model
{
    protected $fillable = ['subject_id', 'semester_id', 'section_id', 'teacher_id', 'max_seats'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function timetables()
{
    return $this->hasMany(Timetable::class);
}

public function exams()
{
    return $this->hasMany(Exam::class);
}
public function examWeightages()
{
    return $this->hasMany(SubjectOfferingExamWeightage::class);
}

public function courseResultSubmission()
{
    return $this->hasOne(CourseResultSubmission::class);
}

public function customExamTypes()
{
    return $this->hasMany(ExamType::class);
}
public function examSchedule()
{
    return $this->hasOne(ExamSchedule::class);
}

}
