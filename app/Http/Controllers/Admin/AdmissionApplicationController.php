<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdmissionStatusUpdatedMail;
use App\Models\AdmissionApplication;
use App\Models\AdmissionFeeChallan;
use App\Models\FeeChallan;
use App\Models\FeeStructure;
use App\Models\Program;
use App\Models\Semester;
use App\Services\StudentEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdmissionApplicationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');
        $status  = $request->input('status');
        $programId = $request->input('program_id');

        $applications = AdmissionApplication::with('program')
            ->when($search, function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($programId, fn ($q) => $q->where('program_id', $programId))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->appends($request->query());

        $programs = Program::orderBy('name')->get();

        return view('admin.admissions.index', compact('applications', 'perPage', 'search', 'status', 'programId', 'programs'));
    }

    public function show(AdmissionApplication $application)
    {
        $application->load('program.department.faculty', 'documents', 'reviewer', 'feeChallans.semester');

        $semesters = Semester::where('program_id', $application->program_id)
            ->orderBy('semester_number')
            ->get();

        return view('admin.admissions.show', compact('application', 'semesters'));
    }

    public function updateStatus(Request $request, AdmissionApplication $application)
    {
        $validated = $request->validate([
            'status'            => 'required|in:under_review,shortlisted,test_scheduled,approved,rejected',
            'rejection_reason'  => 'required_if:status,rejected|nullable|string|max:1000',
            'semester_id'       => 'required_if:status,approved|nullable|exists:semesters,id',
        ]);

        $application->update([
            'status'           => $validated['status'],
            'rejection_reason' => $validated['status'] === 'rejected' ? $validated['rejection_reason'] : null,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        $challan = null;

        if ($validated['status'] === 'approved') {
            $challan = $application->confirmationFeeChallan;

            if (! $challan) {
                $semester = Semester::findOrFail($validated['semester_id']);

                $feeStructure = FeeStructure::where('program_id', $application->program_id)
                    ->where('semester_id', $semester->id)
                    ->first();

                $admissionFee = (float) config('app.admission_confirmation_fee', 5000);
                $semesterFee  = (float) ($feeStructure->amount ?? 0);

                $challan = $application->feeChallans()->create([
                    'type'                 => 'confirmation',
                    'semester_id'          => $semester->id,
                    'admission_fee_amount' => $admissionFee,
                    'semester_fee_amount'  => $semesterFee,
                    'amount'               => $admissionFee + $semesterFee,
                    'due_date'             => now()->addDays(14),
                ]);
            }
        }

        Mail::to($application->email)->queue(new AdmissionStatusUpdatedMail($application, $challan));

        return redirect()
            ->route('admissions.applications.show', $application)
            ->with('success', 'Application status updated to "' . str_replace('_', ' ', $validated['status']) . '".');
    }

    public function markFeePaid(AdmissionApplication $application, AdmissionFeeChallan $challan, StudentEnrollmentService $enrollmentService)
    {
        if ($challan->admission_application_id !== $application->id) {
            abort(404);
        }

        if ($challan->status === 'paid') {
            return back()->with('error', 'This challan is already marked as paid.');
        }

        $challan->update(['status' => 'paid', 'paid_at' => now()]);

        if ($challan->type === 'processing') {
            $application->update(['fee_paid' => true]);

            return redirect()
                ->route('admissions.applications.show', $application)
                ->with('success', 'Processing fee marked as paid.');
        }

        // Confirmation fee just got paid — auto-enroll the applicant as a Student
        $student = $enrollmentService->createFromAdmissionApplication($application, $challan->semester_id);

        $application->update([
            'status'               => 'enrolled',
            'converted_student_id' => $student->id,
        ]);

        $feeStructure = FeeStructure::where('program_id', $application->program_id)
            ->where('semester_id', $challan->semester_id)
            ->first();

        if ($feeStructure) {
            FeeChallan::create([
                'student_id'       => $student->id,
                'fee_structure_id' => $feeStructure->id,
                'amount'           => $feeStructure->amount,
                'due_date'         => now(),
                'status'           => 'paid',
            ]);
        }

        return redirect()
            ->route('admissions.applications.show', $application)
            ->with('success', 'Confirmation fee paid — applicant enrolled as student (' . $student->student_reg_no . ').');
    }
}
