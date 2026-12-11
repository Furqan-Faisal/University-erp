<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $allRoles = $user->roles()->pluck('roles.name')->toArray();

        // Filter out 'Student' to ensure this portal is for employees
        $employeeRoles = array_filter($allRoles, function($role) {
            return strtolower($role) !== 'student';
        });

        if (empty($employeeRoles)) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'This login portal is for employees only.',
            ]);
        }

        session(['user_roles' => array_values($employeeRoles)]);

        $priority = ['Admin', 'Dean', 'Registrar', 'Accountant', 'HOD', 'ExamController', 'Teacher', 'Student'];
        foreach ($priority as $role) {
            if (in_array($role, $employeeRoles)) {
                session(['active_role' => $role]);
                break;
            }
        }

        $activeRole = strtolower(session('active_role'));
        return redirect()->route('dashboard', ['role' => $activeRole]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}