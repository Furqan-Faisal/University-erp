<?php

namespace App\Services;

use App\Mail\WelcomeStudentMail;
use App\Models\AdmissionApplication;
use App\Models\Role;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class StudentEnrollmentService
{
    /**
     * Create a User + Student record and email login credentials.
     * Used by BOTH the manual "Add Student" form and the admission
     * approval → enrollment flow — one place, one behavior.
     */
    public function createFromData(array $data): Student
    {
        $generatedPassword = Str::random(10);
        $student = null;

        DB::transaction(function () use ($data, $generatedPassword, &$student) {
            $user = User::create([
                'name'     => $data['first_name'] . ' ' . $data['last_name'],
                'email'    => $data['email'],
                'password' => $generatedPassword, // User model already has 'password' => 'hashed' cast — plain value passed here will be hashed automatically
            ]);

            $student = Student::create([
                'user_id'             => $user->id,
                'student_reg_no'      => Student::generateRegNo($data['program_id'], $data['season']),
                'first_name'          => $data['first_name'],
                'last_name'           => $data['last_name'],
                'program_id'          => $data['program_id'],
                'current_semester_id' => $data['current_semester_id'] ?? null,
                'guardian_name'       => $data['guardian_name'] ?? null,
                'guardian_phone'      => $data['guardian_phone'] ?? null,
                'guardian_relation'   => $data['guardian_relation'] ?? null,
                'status'              => $data['status'] ?? 'active',
            ]);

            $studentRole = Role::where('name', 'Student')->first();
            $user->roles()->attach($studentRole);
        });

        Mail::to($data['email'])->queue(
            new WelcomeStudentMail(
                $data['first_name'] . ' ' . $data['last_name'],
                $student->student_reg_no,
                $generatedPassword
            )
        );

        return $student;
    }

    /**
     * Converts an approved AdmissionApplication into a Student, once its
     * confirmation fee has been paid. Season (Fall/Spring) is derived
     * automatically from the chosen semester's academic session.
     */
    public function createFromAdmissionApplication(AdmissionApplication $application, int $semesterId): Student
    {
        $semester = Semester::with('academicSession')->findOrFail($semesterId);
        $season   = $this->deriveSeason($semester);

        return $this->createFromData([
            'first_name'          => $application->first_name,
            'last_name'           => $application->last_name,
            'email'                => $application->email,
            'program_id'           => $application->program_id,
            'current_semester_id'  => $semesterId,
            'season'                => $season,
            'guardian_name'        => $application->guardian_name,
            'guardian_phone'       => $application->guardian_phone,
            'guardian_relation'    => $application->guardian_relation,
            'status'                => 'active',
        ]);
    }

    private function deriveSeason(Semester $semester): string
    {
        $sessionName = $semester->academicSession->name ?? '';

        if (stripos($sessionName, 'spring') !== false) {
            return 'Spring';
        }
        if (stripos($sessionName, 'fall') !== false) {
            return 'Fall';
        }

        $month = optional($semester->academicSession)->start_date?->month ?? now()->month;

        return ($month >= 1 && $month <= 6) ? 'Spring' : 'Fall';
    }
}
