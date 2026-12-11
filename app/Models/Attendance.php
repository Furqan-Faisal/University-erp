<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance'; // Laravel default "attendances" would be created, but in the ERD it is singular: "attendance"

    protected $fillable = ['enrollment_id', 'marked_by', 'date', 'status'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
