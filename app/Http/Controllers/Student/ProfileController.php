<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $student = $this->currentStudent();
        return view('student.portal.profile', compact('student'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // max 2MB
        ]);

        $user = Auth::user();

        // Delete the old photo first, so we don't pile up unused files
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update(['profile_photo_path' => $path]);

        return back()->with('success', 'Profile photo updated successfully.');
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