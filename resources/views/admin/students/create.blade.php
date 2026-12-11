@extends('layouts.app')
@section('title', 'Add Student')
@section('content')


    <div class="container mt-4" style="max-width: 600px;">
        <h3 style="text-align: center;">Add Student</h3>


        @if ($errors->any())
            @foreach ($errors->all() as $item)
                {{ $item }}
            @endforeach
        @endif
        <form method="POST" action="{{ route('students.store') }}">
            @csrf

            <strong>Login Account</strong>
            <div class="mb-3 mt-2">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <strong>Student Details</strong>
            <div class="row mt-2">
                <div class="col mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name') }}">
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name') }}">
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Admission Season</label>
                <select name="season" class="form-select @error('season') is-invalid @enderror">
                    <option value="">-- Select Season --</option>
                    <option value="Fall" {{ old('season') == 'Fall' ? 'selected' : '' }}>Fall</option>
                    <option value="Spring" {{ old('season') == 'Spring' ? 'selected' : '' }}>Spring</option>
                </select>
                @error('season')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="program_id">Program</label>
                <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                    <option value="">-- Select Program --</option>
                    @foreach ($programs as $p)
                        <option value="{{ $p->id }}" {{ old('program_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}</option>
                    @endforeach
                </select>
                @error('program_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="current_semester_id">Current Semester (optional)</label>
                <select name="current_semester_id" id="current_semester_id"
                    class="form-select @error('current_semester_id') is-invalid @enderror">
                    <option value="">-- Select Semester --</option>
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}"
                            {{ old('current_semester_id') == $sem->id ? 'selected' : '' }}>{{ $sem->name }}
                            ({{ $sem->program->name }})
                        </option>
                    @endforeach
                </select>
                @error('current_semester_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Guardian Name</label>
                    <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}">
                </div>
                <div class="col mb-3">
                    <label class="form-label">Guardian Phone</label>
                    <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Guardian Relation</label>
                <input type="text" name="guardian_relation" class="form-control" value="{{ old('guardian_relation') }}"
                    placeholder="e.g. Father, Mother">
            </div>

            <div class="mb-3">
                <label class="form-label" for="status">Status</label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="graduated" {{ old('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
                    <option value="dropped" {{ old('status') == 'dropped' ? 'selected' : '' }}>Dropped</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
