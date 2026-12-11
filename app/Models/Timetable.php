<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = ['subject_offering_id', 'day_of_week', 'start_time', 'end_time', 'room'];

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }
}
