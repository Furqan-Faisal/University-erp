@extends('layouts.app')
@section('title', 'Add Grade')
@section('content')
    
        <h3>Add Grade</h3>
            <form method="POST" action="{{ route('grades.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Letter Grade</label>
                    <input type="text" name="letter" class="form-control @error('letter') is-invalid @enderror" value="{{ old('letter') }}" placeholder="e.g. A, B+, F">
                    @error('letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Min Marks</label>
                        <input type="number" name="min_marks" class="form-control @error('min_marks') is-invalid @enderror" value="{{ old('min_marks') }}" min="0" max="100">
                        @error('min_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Max Marks</label>
                        <input type="number" name="max_marks" class="form-control @error('max_marks') is-invalid @enderror" value="{{ old('max_marks') }}" min="0" max="100">
                        @error('max_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">GPA Point</label>
                    <input type="number" step="0.01" name="gpa_point" class="form-control @error('gpa_point') is-invalid @enderror" value="{{ old('gpa_point') }}" min="0" max="4" placeholder="e.g. 4.00">
                    @error('gpa_point')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        
    
@endsection