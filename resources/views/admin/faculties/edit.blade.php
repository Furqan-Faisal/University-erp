@extends('layouts.app')
@section('title', 'Edit Faculty')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Edit Faculty</h3>

        <form method="POST" action="{{ route('faculties.update', $faculty) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Faculty Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $faculty->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection