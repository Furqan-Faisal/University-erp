<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ExamSlipController extends Controller
{
    public function show()
    {
        $student = $this->currentStudent();

        $hasUnpaidFees = $student->feeChallans()->where('status', '!=', 'paid')->exists();

        $schedules = $student->enrollments()
            ->with(['subjectOffering.subject', 'subjectOffering.section', 'subjectOffering.examSchedule.invigilators'])
            ->get()
            ->filter(fn ($en) => $en->subjectOffering->examSchedule !== null)
            ->pluck('subjectOffering');

        return view('student.portal.exam-slip', compact('student', 'hasUnpaidFees', 'schedules'));
    }

    public function download()
    {
        $student = $this->currentStudent();

        $hasUnpaidFees = $student->feeChallans()->where('status', '!=', 'paid')->exists();

        abort_if($hasUnpaidFees, 403, 'Your exam slip cannot be generated due to unpaid fees. Please clear your dues first.');

        $schedules = $student->enrollments()
            ->with(['subjectOffering.subject', 'subjectOffering.section', 'subjectOffering.examSchedule.invigilators'])
            ->get()
            ->filter(fn ($en) => $en->subjectOffering->examSchedule !== null)
            ->pluck('subjectOffering')
            ->sortBy(fn ($off) => $off->examSchedule->exam_date . ' ' . $off->examSchedule->start_time)
            ->values();

        abort_if($schedules->isEmpty(), 404, 'No exam schedule has been published for your courses yet.');

        // DomPDF renders images most reliably as embedded base64 data, rather than
        // trusting it to fetch a public URL — so read the file straight off disk.
        $photoDataUri = null;
        $photoPath = $student->user->profile_photo_path;

        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            $photoDataUri = 'data:' . Storage::disk('public')->mimeType($photoPath) . ';base64,'
                . base64_encode(Storage::disk('public')->get($photoPath));
        }

        $pdf = Pdf::loadView('student.portal.exam-slip-pdf', compact('student', 'schedules', 'photoDataUri'));

        return $pdf->download('exam-slip-' . $student->student_reg_no . '.pdf');
    }

    private function currentStudent(): Student
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'No student record found for your account.');
        }

        return $student;
    }
}
