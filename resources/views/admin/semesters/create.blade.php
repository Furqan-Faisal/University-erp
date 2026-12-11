@extends('layouts.app')
@section('title', 'Add Semester')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Add Semester</h3>
        <form method="POST" action="{{ route('semesters.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="program_id">Program</label>
                <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                    <option value="">-- Select Program --</option>
                    @foreach ($programs as $p)
                        <option value="{{ $p->id }}" {{ old('program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
                @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="academic_session_id">Academic Session</label>
                <select name="academic_session_id" id="academic_session_id" class="form-select @error('academic_session_id') is-invalid @enderror">
                    <option value="">-- Select Session --</option>
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" {{ old('academic_session_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
                @error('academic_session_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Semester Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Semester 1">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Semester Number</label>
                <input type="number" name="semester_number" class="form-control @error('semester_number') is-invalid @enderror" value="{{ old('semester_number') }}" min="1" max="20">
                @error('semester_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('semesters.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection