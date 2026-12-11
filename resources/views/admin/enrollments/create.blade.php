@extends('layouts.app')
@section('title', 'Add Enrollment')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Add Enrollment</h3>

        <form method="POST" action="{{ route('enrollments.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="student_id">Student</label>
                <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror">
                    <option value="">-- Select Student --</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>{{ $s->first_name }} {{ $s->last_name }} ({{ $s->student_reg_no }})</option>
                    @endforeach
                </select>
                @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="subject_offering_id">Subject Offering</label>
                <select name="subject_offering_id" id="subject_offering_id" class="form-select @error('subject_offering_id') is-invalid @enderror">
                    <option value="">-- Select Subject Offering --</option>
                    @foreach ($offerings as $o)
                        <option value="{{ $o->id }}" {{ old('subject_offering_id') == $o->id ? 'selected' : '' }}>{{ $o->subject->name }} — {{ $o->semester->name }}</option>
                    @endforeach
                </select>
                @error('subject_offering_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection