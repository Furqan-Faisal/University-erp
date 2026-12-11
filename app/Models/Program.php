<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = ['department_id', 'name', 'code', 'duration_years'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function subjects()
{
    return $this->belongsToMany(Subject::class, 'program_subjects');
}

public function sections()
{
    return $this->hasMany(Section::class);
}
public function feeStructures()
{
    return $this->hasMany(FeeStructure::class);
}

}
