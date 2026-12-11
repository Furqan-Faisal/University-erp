<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
   protected $fillable = ['academic_session_id', 'program_id', 'name', 'semester_number'];




    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function offerings()
{
    return $this->hasMany(SubjectOffering::class);
}
}
