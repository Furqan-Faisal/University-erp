<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['faculty_id', 'campus_id', 'name'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function programs()
{
    return $this->hasMany(Program::class);
}
}
