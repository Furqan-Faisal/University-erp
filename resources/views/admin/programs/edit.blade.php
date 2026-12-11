@extends('layouts.app')
@section('title', 'Edit Program')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Edit Program</h3>

        <form method="POST" action="{{ route('programs.update', $program) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="department_id">Department</label>
                <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id', $program->department_id) == $department->id ? 'selected' : '' }}>
                            {{ $department->name }} ({{ $department->faculty->name }})
                        </option>
                    @endforeach
                </select>
                @error('department_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Program Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $program->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Code (optional)</label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $program->code) }}">
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Duration (Years)</label>
                <input type="number" name="duration_years" class="form-control @error('duration_years') is-invalid @enderror" value="{{ old('duration_years', $program->duration_years) }}" min="1" max="10">
                @error('duration_years')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('programs.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection