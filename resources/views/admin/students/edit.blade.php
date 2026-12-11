@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <div class="container mt-4" style="max-width: 600px;">
        <h3>Edit Student</h3>

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="mb-3">
                    <label class="form-label">Login Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $student->user->email) }}">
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
                
                <div class="col mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name', $student->first_name) }}">
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name', $student->last_name) }}">
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Student Registration No</label>
                <input type="text" name="student_reg_no"
                    class="form-control @error('student_reg_no') is-invalid @enderror"
                    value="{{ old('student_reg_no', $student->student_reg_no) }}">
                @error('student_reg_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="program_id">Program</label>
                <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                    @foreach ($programs as $p)
                        <option value="{{ $p->id }}"
                            {{ old('program_id', $student->program_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}
                        </option>
                    @endforeach
                </select>
                @error('program_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="current_semester_id">Current Semester</label>
                <select name="current_semester_id" id="current_semester_id"
                    class="form-select @error('current_semester_id') is-invalid @enderror">
                    <option value="">-- Select Semester --</option>
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}"
                            {{ old('current_semester_id', $student->current_semester_id) == $sem->id ? 'selected' : '' }}>
                            {{ $sem->name }} ({{ $sem->program->name }})</option>
                    @endforeach
                </select>
                @error('current_semester_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Guardian Name</label>
                    <input type="text" name="guardian_name" class="form-control"
                        value="{{ old('guardian_name', $student->guardian_name) }}">
                </div>
                <div class="col mb-3">
                    <label class="form-label">Guardian Phone</label>
                    <input type="text" name="guardian_phone" class="form-control"
                        value="{{ old('guardian_phone', $student->guardian_phone) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Guardian Relation</label>
                <input type="text" name="guardian_relation" class="form-control"
                    value="{{ old('guardian_relation', $student->guardian_relation) }}">
            </div>

            <div class="mb-3">
                <label class="form-label" for="status">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active
                    </option>
                    <option value="suspended" {{ old('status', $student->status) == 'suspended' ? 'selected' : '' }}>
                        Suspended</option>
                    <option value="graduated" {{ old('status', $student->status) == 'graduated' ? 'selected' : '' }}>
                        Graduated</option>
                    <option value="dropped" {{ old('status', $student->status) == 'dropped' ? 'selected' : '' }}>Dropped
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
