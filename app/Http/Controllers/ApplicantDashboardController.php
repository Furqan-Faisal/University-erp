<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicantDashboardController extends Controller
{
    public function index(Request $request)
    {
        $applicant = auth('applicant')->user();

        $applications = $applicant->applications()
            ->with('program.department.faculty')
            ->orderByDesc('created_at')
            ->get();

        return view('public.applicant.dashboard', compact('applicant', 'applications'));
    }
}
