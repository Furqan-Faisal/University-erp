<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Teacher;
use App\Models\Student;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ek dummy Faculty + Department banate hain testing ke liye
        $faculty = Faculty::firstOrCreate(['name' => 'Faculty of Computer Science']);
        $department = Department::firstOrCreate([
            'faculty_id' => $faculty->id,
            'name' => 'Software Engineering',
        ]);

        // --- Admin ---
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@erp.test'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );
        $adminUser->roles()->syncWithoutDetaching(Role::where('name', 'Admin')->first());

        // --- Registrar ---
        $registrarUser = User::firstOrCreate(
            ['email' => 'registrar@erp.test'],
            ['name' => 'Registrar User', 'password' => Hash::make('password')]
        );
        $registrarUser->roles()->syncWithoutDetaching(Role::where('name', 'Registrar')->first());

        // --- Accountant ---
        $accountantUser = User::firstOrCreate(
            ['email' => 'accountant@erp.test'],
            ['name' => 'Accountant User', 'password' => Hash::make('password')]
        );
        $accountantUser->roles()->syncWithoutDetaching(Role::where('name', 'Accountant')->first());

        // --- Teacher (plain, no HOD/Dean) ---
        $teacherUser = User::firstOrCreate(
            ['email' => 'teacher@erp.test'],
            ['name' => 'Teacher User', 'password' => Hash::make('password')]
        );
        $teacherUser->roles()->syncWithoutDetaching(Role::where('name', 'Teacher')->first());
        $teacherEmployee = Employee::firstOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'employee_code' => 'EMP-001',
                'first_name' => 'Ali',
                'last_name' => 'Raza',
                'cnic' => '11111-1111111-1',
                'department_id' => $department->id,
                'designation' => 'Lecturer',
                'status' => 'active',
            ]
        );
        Teacher::firstOrCreate(['employee_id' => $teacherEmployee->id]);

        // --- HOD (Teacher + HOD dono roles — multi-role test) ---
        $hodUser = User::firstOrCreate(
            ['email' => 'hod@erp.test'],
            ['name' => 'HOD User', 'password' => Hash::make('password')]
        );
        $hodUser->roles()->syncWithoutDetaching([
            Role::where('name', 'Teacher')->first()->id,
            Role::where('name', 'HOD')->first()->id,
        ]);
        $hodEmployee = Employee::firstOrCreate(
            ['user_id' => $hodUser->id],
            [
                'employee_code' => 'EMP-002',
                'first_name' => 'Sara',
                'last_name' => 'Khan',
                'cnic' => '22222-2222222-2',
                'department_id' => $department->id,
                'designation' => 'Associate Professor',
                'status' => 'active',
            ]
        );
        Teacher::firstOrCreate(['employee_id' => $hodEmployee->id]);

        // --- Dean (Teacher + Dean dono roles) ---
        $deanUser = User::firstOrCreate(
            ['email' => 'dean@erp.test'],
            ['name' => 'Dean User', 'password' => Hash::make('password')]
        );
        $deanUser->roles()->syncWithoutDetaching([
            Role::where('name', 'Teacher')->first()->id,
            Role::where('name', 'Dean')->first()->id,
        ]);
        $deanEmployee = Employee::firstOrCreate(
            ['user_id' => $deanUser->id],
            [
                'employee_code' => 'EMP-003',
                'first_name' => 'Usman',
                'last_name' => 'Tariq',
                'cnic' => '33333-3333333-3',
                'department_id' => $department->id,
                'designation' => 'Professor',
                'status' => 'active',
            ]
        );
        Teacher::firstOrCreate(['employee_id' => $deanEmployee->id]);

        // --- Student ---
        $studentUser = User::firstOrCreate(
            ['email' => 'student@erp.test'],
            ['name' => 'Student User', 'password' => Hash::make('password')]
        );
        $studentUser->roles()->syncWithoutDetaching(Role::where('name', 'Student')->first());
        Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_reg_no' => 'SU-2024-001',
                'first_name' => 'Bilal',
                'last_name' => 'Ahmed',
                'status' => 'active',
            ]
        );


        // --- Exam Controller (COE) ---
$examControllerUser = User::firstOrCreate(
    ['email' => 'examcontroller@erp.test'],
    ['name' => 'Exam Controller', 'password' => Hash::make('password')]
);
$examControllerUser->roles()->syncWithoutDetaching(Role::where('name', 'ExamController')->first());
Employee::firstOrCreate(
    ['user_id' => $examControllerUser->id],
    [
        'employee_code' => 'EMP-004',
        'first_name' => 'Nadia',
        'last_name' => 'Chaudhry',
        'cnic' => '44444-4444444-4',
        'department_id' => $department->id,
        'designation' => 'Controller of Examinations',
        'status' => 'active',
    ]
);

    }
}