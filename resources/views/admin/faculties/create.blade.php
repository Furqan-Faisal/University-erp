@extends('layouts.app')
@section('title', 'Add Faculty')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Add Faculty</h3>

        <form method="POST" action="{{ route('faculties.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Faculty Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection