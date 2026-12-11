@extends('layouts.app')
@section('title', 'Edit Employee')
@section('content')
    <div class="container mt-4" style="max-width: 600px;">
        <h3>Edit Employee</h3>

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf

            <hr><strong>Login Account</strong>
            <div class="mb-3">
                <label class="form-label">Login Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $employee->user->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">New Password (optional)</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Leave blank to keep current password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @method('PUT')
            @csrf
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name', $employee->first_name) }}">
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name', $employee->last_name) }}">
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Employee Code</label>
                <input type="text" name="employee_code" class="form-control @error('employee_code') is-invalid @enderror"
                    value="{{ old('employee_code', $employee->employee_code) }}">
                @error('employee_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">CNIC</label>
                <input type="text" name="cnic" class="form-control @error('cnic') is-invalid @enderror"
                    value="{{ old('cnic', $employee->cnic) }}">
                @error('cnic')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $employee->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control @error('designation') is-invalid @enderror"
                    value="{{ old('designation', $employee->designation) }}">
                @error('designation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Monthly Salary (PKR)</label>
                <input type="number" step="0.01" name="salary"
                    class="form-control @error('salary') is-invalid @enderror"
                    value="{{ old('salary', $employee->salary ?? '') }}" min="0">
                @error('salary')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="department_id">Department</label>
                <select name="department_id" id="department_id"
                    class="form-select @error('department_id') is-invalid @enderror">
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}"
                            {{ old('department_id', $employee->department_id) == $d->id ? 'selected' : '' }}>
                            {{ $d->name }} ({{ $d->faculty->name }})</option>
                    @endforeach
                </select>
                @error('department_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="status">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active
                    </option>
                    <option value="on_leave" {{ old('status', $employee->status) == 'on_leave' ? 'selected' : '' }}>On
                        Leave</option>
                    <option value="resigned" {{ old('status', $employee->status) == 'resigned' ? 'selected' : '' }}>
                        Resigned</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Joining Date</label>
                <input type="date" name="joining_date" class="form-control @error('joining_date') is-invalid @enderror"
                    value="{{ old('joining_date', $employee->joining_date) }}">
                @error('joining_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
