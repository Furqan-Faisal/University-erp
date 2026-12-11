@extends('layouts.app')
@section('title', 'Edit Section')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Edit Section</h3>
        <form method="POST" action="{{ route('sections.update', $section) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="program_id">Program</label>
                <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                    @foreach ($programs as $p)
                        <option value="{{ $p->id }}" {{ old('program_id', $section->program_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
                @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Section Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $section->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('sections.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection