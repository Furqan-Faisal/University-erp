<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseResult extends Model
{
    protected $fillable = ['enrollment_id', 'final_percentage', 'grade_id'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
}