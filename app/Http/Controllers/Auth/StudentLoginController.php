<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'registration_no' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $student = Student::where('student_reg_no', $credentials['registration_no'])->first();

        if (! $student || ! $student->user || ! Hash::check($credentials['password'], $student->user->password)) {
            return back()->withErrors([
                'registration_no' => 'Invalid registration number or password.',
            ])->onlyInput('registration_no');
        }

        Auth::login($student->user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user = Auth::user();
        $allRoles = $user->roles()->pluck('roles.name')->toArray();

        $hasStudentRole = false;
        foreach ($allRoles as $role) {
            if (strtolower($role) === 'student') {
                $hasStudentRole = true;
                break;
            }
        }

        if (! $hasStudentRole) {
            Auth::logout();
            return back()->withErrors([
                'registration_no' => 'This login portal is for students only.',
            ]);
        }

        session(['user_roles' => ['Student']]);
        session(['active_role' => 'Student']);

        return redirect()->route('dashboard', ['role' => 'student']);
    }
}
