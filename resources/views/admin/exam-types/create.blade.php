@extends('layouts.app')
@section('title', 'Add Exam Type')
@section('content')
    
        <h3>Add Exam Type</h3>
            <form method="POST" action="{{ route('exam-types.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Midterm, Final, Quiz">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('exam-types.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        
    
@endsection