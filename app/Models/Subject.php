<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'credit_hours'];

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_subjects');
    }

    public function offerings()
    {
        return $this->hasMany(SubjectOffering::class);
    }
}