<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    protected $fillable = ['student_id', 'subject_offering_id'];

    public function student()
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function results()
{
    return $this->hasMany(Result::class);
}
public function courseResult()
{
    return $this->hasOne(CourseResult::class);
}
public function leaveApplications()
{
    return $this->hasMany(LeaveApplication::class);
}

}
