<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AdmissionApplicationSubmittedMail;
use App\Models\AdmissionApplication;
use App\Models\AdmissionFeeChallan;
use App\Models\User;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * Protected (auth:sanctum + guard:applicant) admission-application flow.
 * Mirrors PublicController@applyForm/@applyStore/@applySuccess/@downloadFeeChallan.
 */
class AdmissionApplicationApiController extends Controller
{
    // POST /api/admissions/apply  (protected)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',

            'first_name'    => 'required|string|max:50',
            'last_name'     => 'required|string|max:50',
            'cnic'          => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender'        => 'nullable|in:male,female,other',
            'email'         => 'required|email|max:150',
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:1000',

            'guardian_name'     => 'nullable|string|max:100',
            'guardian_phone'    => 'nullable|string|max:20',
            'guardian_relation' => 'nullable|string|max:50',

            'previous_qualification' => 'nullable|string|max:100',
            'previous_institute'     => 'nullable|string|max:150',
            'previous_percentage'    => 'nullable|numeric|min:0|max:100',
            'previous_cgpa'          => 'nullable|numeric|min:0|max:4',

            'documents.cnic'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'documents.photo'      => 'nullable|file|mimes:jpg,jpeg,png|max:1024',
            'documents.transcript' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'documents.domicile'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $application = AdmissionApplication::create([
            'applicant_id'  => Auth::guard('applicant')->id(),
            'program_id'    => $validated['program_id'],
            'first_name'    => $validated['first_name'],
            'last_name'     => $validated['last_name'],
            'cnic'          => $validated['cnic'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender'        => $validated['gender'] ?? null,
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'address'       => $validated['address'] ?? null,

            'guardian_name'     => $validated['guardian_name'] ?? null,
            'guardian_phone'    => $validated['guardian_phone'] ?? null,
            'guardian_relation' => $validated['guardian_relation'] ?? null,

            'previous_qualification' => $validated['previous_qualification'] ?? null,
            'previous_institute'     => $validated['previous_institute'] ?? null,
            'previous_percentage'    => $validated['previous_percentage'] ?? null,
            'previous_cgpa'          => $validated['previous_cgpa'] ?? null,
        ]);

        foreach (['cnic', 'photo', 'transcript', 'domicile'] as $type) {
            if ($request->hasFile("documents.$type")) {
                $file = $request->file("documents.$type");
                $path = $file->store("admission-documents/{$application->reference_number}", 'public');

                $application->documents()->create([
                    'document_type'     => $type,
                    'file_path'         => $path,
                    'original_filename' => $file->getClientOriginalName(),
                ]);
            }
        }

        $application->feeChallans()->create([
            'type'                 => 'processing',
            'admission_fee_amount' => config('app.admission_processing_fee', 2000),
            'semester_fee_amount'  => 0,
            'amount'               => config('app.admission_processing_fee', 2000),
            'due_date'             => now()->addDays(7),
        ]);

        Mail::to($application->email)->queue(new AdmissionApplicationSubmittedMail($application));

        $staff = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['Admin', 'Registrar']))->get();

        NotificationService::sendToMany(
            recipients: $staff,
            type: 'new_application',
            title: 'New Admission Application',
            message: "{$application->first_name} {$application->last_name} applied for {$application->program->name} ({$application->reference_number}).",
            data: ['application_id' => $application->id],
        );

        return response()->json([
            'reference_number' => $application->reference_number,
        ], 201);
    }

    // GET /api/admissions/apply/success/{reference}  (public — reference number is the lookup key)
    public function success(Request $request, string $reference)
    {
        $application = AdmissionApplication::with(['program.department.faculty', 'processingFeeChallan'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return response()->json([
            'application' => $application,
        ]);
    }

    // GET /api/applicant/applications  (protected) — every application the logged-in applicant has submitted
    public function myApplications(Request $request)
    {
        $applications = AdmissionApplication::with(['program.department.faculty', 'processingFeeChallan', 'confirmationFeeChallan'])
            ->where('applicant_id', Auth::guard('applicant')->id())
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'applications' => $applications,
        ]);
    }

    // GET /api/admissions/apply/challan/{challan}/download  (protected)
    public function downloadChallan(Request $request, AdmissionFeeChallan $challan)
    {
        if ($challan->application->applicant_id !== Auth::guard('applicant')->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('pdf.admission-fee-challan', [
            'application' => $challan->application,
            'challan'     => $challan,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Fee-Challan-' . $challan->challan_no . '.pdf');
    }
}
