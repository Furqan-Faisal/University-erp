<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use App\Models\Role;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Mail\WelcomeEmployeeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $employees = Employee::with('department.faculty')
        ->when($search, function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('employee_code', 'like', "%{$search}%")
              ->orWhereHas('department', function ($q2) use ($search) {
                  $q2->where('name', 'like', "%{$search}%");
              });


        })
        ->orderBy('first_name')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.employees.index', compact('employees', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $employees = Employee::with('department.faculty')
            ->when($search, function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhereHas('department', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            })
            ->orderBy('first_name')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['Emp Code', 'Name', 'Department', 'Designation', 'Status'];

        $rows = collect($employees->items())->map(fn ($e) => [
            $e->employee_code,
            $e->first_name . ' ' . $e->last_name,
            $e->department?->name ?? '-',
            $e->designation ?? '-',
            ucfirst(str_replace('_', ' ', $e->status)),
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Employees List',
            headers: $headers,
            rows: $rows,
            filename: 'employees-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        $departments = Department::with('faculty')->orderBy('name')->get();
        return view('admin.employees.create', compact('departments'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:users,email',
        'first_name' => 'required|string|max:50',
        'last_name' => 'required|string|max:50',
        'cnic' => 'required|string|max:20|unique:employees,cnic',
        'phone' => 'nullable|string|max:20',
        'designation' => 'nullable|string|max:50',
        'salary' => 'nullable|numeric|min:0',
        'department_id' => 'required|exists:departments,id',
        'status' => 'required|in:active,on_leave,resigned',
        'joining_date' => 'nullable|date',
        'is_teacher' => 'nullable|boolean',
    ]);

    $generatedPassword = Str::random(10);
    $newEmployee = null;
    $assignedRoles = [];

    DB::transaction(function () use ($validated, $generatedPassword, $request, &$newEmployee, &$assignedRoles) {
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($generatedPassword),
        ]);

        $newEmployee = Employee::create([
            'user_id' => $user->id,
            'employee_code' => Employee::generateEmployeeCode(),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'cnic' => $validated['cnic'],
            'phone' => $validated['phone'] ?? null,
            'designation' => $validated['designation'] ?? null,
            'salary' => $validated['salary'] ?? null,
            'department_id' => $validated['department_id'],
            'status' => $validated['status'],
            'joining_date' => $validated['joining_date'] ?? null,
        ]);

        if ($request->boolean('is_teacher')) {
            $teacherRole = Role::where('name', 'Teacher')->first();
            $user->roles()->attach($teacherRole);
            Teacher::create(['employee_id' => $newEmployee->id]);
            $assignedRoles[] = 'Teacher';
        }
    });

    Mail::to($validated['email'])->queue(
        new WelcomeEmployeeMail(
            $validated['first_name'] . ' ' . $validated['last_name'],
            $newEmployee->employee_code,
            $validated['email'],
            $generatedPassword,
            $assignedRoles ?: ['No role assigned yet']
        )
    );

    return redirect()->route('employees.index')->with('success', 'Employee added successfully. Login details have been emailed.');
}

    public function edit(Employee $employee)
{
    $employee->load('user'); // ensure the email is available
    $departments = Department::with('faculty')->orderBy('name')->get();
    return view('admin.employees.edit', compact('employee', 'departments'));
}

    public function update(Request $request, Employee $employee)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:users,email,' . $employee->user_id,
        'employee_code' => 'required|string|max:20|unique:employees,employee_code,' . $employee->id,
        'first_name' => 'required|string|max:50',
        'last_name' => 'required|string|max:50',
        'cnic' => 'required|string|max:20|unique:employees,cnic,' . $employee->id,
        'phone' => 'nullable|string|max:20',
        'designation' => 'nullable|string|max:50',
        'salary' => 'nullable|numeric|min:0',
        'department_id' => 'required|exists:departments,id',
        'status' => 'required|in:active,on_leave,resigned',
        'joining_date' => 'nullable|date',
        'password' => 'nullable|min:6', // optional — only update if the admin actually types something
    ]);

    $userUpdate = ['email' => $validated['email']];

    if (!empty($validated['password'])) {
        $userUpdate['password'] = Hash::make($validated['password']);
    }

    $employee->user->update($userUpdate);

    $employee->update([
        'employee_code' => $validated['employee_code'],
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],
        'cnic' => $validated['cnic'],
        'phone' => $validated['phone'] ?? null,
        'designation' => $validated['designation'] ?? null,
        'salary' => $validated['salary'] ?? null,
        'department_id' => $validated['department_id'],
        'status' => $validated['status'],
        'joining_date' => $validated['joining_date'] ?? null,
    ]);

    return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
}

    public function destroy(Employee $employee)
    {
        if ($employee->teacher()->exists()) {
            return back()->with('error', 'Cannot delete: this employee is linked to a teacher record. Remove that first.');
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
