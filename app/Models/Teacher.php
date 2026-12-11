<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'employee_id', 'qualification', 'specialization',
        'research_area', 'office_hours',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function offerings()
{
    return $this->hasMany(SubjectOffering::class);
}
}
