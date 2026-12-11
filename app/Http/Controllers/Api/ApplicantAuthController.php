<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

/**
 * Applicant-facing auth, used by the React SPA via Sanctum's SPA
 * (cookie/session) authentication. The React app must first hit
 * GET /sanctum/csrf-cookie before calling register/login.
 *
 * Uses the existing 'applicant' guard (session driver) — same guard
 * the Blade admissions flow already uses, so both can coexist.
 */
class ApplicantAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|max:150|unique:applicants,email',
            'phone'      => 'nullable|string|max:20',
            'password'   => ['required', 'confirmed', Password::min(8)],
        ]);

        $applicant = Applicant::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'password'   => $validated['password'], // auto-hashed via model cast
        ]);

        Auth::guard('applicant')->login($applicant);
        $request->session()->regenerate();

        return response()->json([
            'applicant' => $applicant,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::guard('applicant')->attempt($credentials, $request->boolean('remember'))) {
            return response()->json([
                'message' => 'These credentials do not match our records.',
            ], 422);
        }

        $request->session()->regenerate();

        return response()->json([
            'applicant' => Auth::guard('applicant')->user(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('applicant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request)
    {
        return response()->json([
            'applicant' => Auth::guard('applicant')->user(),
        ]);
    }
}
