@extends('layouts.app')
@section('title', 'Edit Exam Type')
@section('content')
    
        <h3>Edit Exam Type</h3>
            <form method="POST" action="{{ route('exam-types.update', $examType) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $examType->name) }}">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('exam-types.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        
    
@endsection