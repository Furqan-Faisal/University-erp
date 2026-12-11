<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseResultSubmission extends Model
{
    protected $fillable = [
        'subject_offering_id', 'status', 'submitted_by', 'submitted_at',
        'approved_by', 'approved_at', 'remarks',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function subjectOffering()
    {
        return $this->belongsTo(SubjectOffering::class);
    }

    public function submitter()
    {
        return $this->belongsTo(Employee::class, 'submitted_by');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approved_by');
    }
}