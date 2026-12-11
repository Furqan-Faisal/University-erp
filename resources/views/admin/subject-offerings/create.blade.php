@extends('layouts.app')
@section('title', 'Add Subject Offering')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Add Subject Offering</h3>

        <form method="POST" action="{{ route('subject-offerings.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="subject_id">Subject</label>
                <select name="subject_id" id="subject_id" class="form-select @error('subject_id') is-invalid @enderror">
                    <option value="">-- Select Subject --</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ $s->code }})</option>
                    @endforeach
                </select>
                @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="semester_id">Semester</label>
                <select name="semester_id" id="semester_id" class="form-select @error('semester_id') is-invalid @enderror">
                    <option value="">-- Select Semester --</option>
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}" {{ old('semester_id') == $sem->id ? 'selected' : '' }}>{{ $sem->name }} — {{ $sem->program->name }}</option>
                    @endforeach
                </select>
                @error('semester_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="section_id">Section</label>
                <select name="section_id" id="section_id" class="form-select @error('section_id') is-invalid @enderror">
                    <option value="">-- Select Section --</option>
                    @foreach ($sections as $sec)
                        <option value="{{ $sec->id }}" {{ old('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }} — {{ $sec->program->name }}</option>
                    @endforeach
                </select>
                @error('section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="teacher_id">Teacher</label>
                <select name="teacher_id" id="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                    <option value="">-- Select Teacher --</option>
                    @foreach ($teachers as $t)
                        <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->employee->first_name }} {{ $t->employee->last_name }}</option>
                    @endforeach
                </select>
                @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Max Seats (optional)</label>
                <input type="number" name="max_seats" class="form-control @error('max_seats') is-invalid @enderror" value="{{ old('max_seats') }}" min="1" max="500">
                @error('max_seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('subject-offerings.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection