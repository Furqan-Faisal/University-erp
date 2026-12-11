<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\Request;
use App\Mail\AdmissionApplicationSubmittedMail;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        $stats = [
            'faculties'   => Faculty::count(),
            'departments' => Department::count(),
            'programs'    => Program::count(),
        ];

        $facultiesPreview = Faculty::with('departments.programs')
            ->orderBy('name')
            ->take(4)
            ->get()
            ->map(function ($faculty) {
                return [
                    'id'                => $faculty->id,
                    'name'              => $faculty->name,
                    'departments_count' => $faculty->departments->count(),
                    'programs_count'    => $faculty->departments->sum(fn ($d) => $d->programs->count()),
                ];
            });

        return view('public.home', compact('stats', 'facultiesPreview'));
    }

    public function about(Request $request)
    {
        return view('public.about');
    }

    public function faculties(Request $request, ?Faculty $faculty = null)
    {
        $faculties = Faculty::with('departments.programs')
            ->orderBy('name')
            ->get();

        $activeFacultyId = $faculty->id ?? optional($faculties->first())->id;

        return view('public.faculties.index', compact('faculties', 'activeFacultyId'));
    }

    public function admissions(Request $request)
    {
        return view('public.admissions');
    }

    public function contact(Request $request)
    {
        return view('public.contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        // Mailer isn't wired yet. When ready, send a notification here, e.g.:
        // Mail::to('admissions@universityerp.edu.pk')->send(new ContactMessageMail($validated));

        return redirect()
            ->route('public.contact')
            ->with('success', 'Thanks for reaching out — we will get back to you within 1-2 business days.');
    }

    public function applyForm(Request $request)
    {
        $applicant = auth('applicant')->user();

        $programs = Program::with('department.faculty')
            ->orderBy('name')
            ->get();

        return view('public.admissions.apply', compact('programs', 'applicant'));
    }

    public function applyStore(Request $request)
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
            'applicant_id'  => auth('applicant')->id(),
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

        \Illuminate\Support\Facades\Mail::to($application->email)
            ->queue(new \App\Mail\AdmissionApplicationSubmittedMail($application));

        return redirect()->route('public.admissions.apply.success', $application->reference_number);
    }

    public function applySuccess(Request $request, string $reference)
    {
        $application = AdmissionApplication::where('reference_number', $reference)->firstOrFail();

        return view('public.admissions.apply-success', compact('application'));
    }

    public function downloadFeeChallan(Request $request, \App\Models\AdmissionFeeChallan $challan)
    {
        if ($challan->application->applicant_id !== auth('applicant')->id()) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.admission-fee-challan', [
            'application' => $challan->application,
            'challan'     => $challan,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Fee-Challan-' . $challan->challan_no . '.pdf');
    }

    
}
