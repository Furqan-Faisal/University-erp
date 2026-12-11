<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'student_id', 'category', 'against_user_id', 'subject', 'description',
        'status', 'assigned_to', 'resolution_remarks', 'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function againstUser()
    {
        return $this->belongsTo(User::class, 'against_user_id');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public static function categoryLabels(): array
    {
        return [
            'fee_issue' => 'Fee Issue',
            'academic_issue' => 'Academic / Registration Issue',
            'complaint_teacher' => 'Complaint Against Teacher',
            'complaint_hod' => 'Complaint Against HOD',
            'complaint_dean' => 'Complaint Against Dean',
            'complaint_staff' => 'Complaint Against Accountant/Registrar',
            'general' => 'General / Other',
        ];
    }
}
