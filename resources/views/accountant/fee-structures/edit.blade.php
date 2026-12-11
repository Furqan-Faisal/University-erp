@extends('layouts.app')
@section('title', 'Edit Fee Structure')
@section('content')
    <div style="max-width: 500px;">
        <h3>Edit Fee Structure</h3>
        <form method="POST" action="{{ route('fee-structures.update', $feeStructure) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="program_id">Program</label>
                <select name="program_id" id="program_id" class="form-select @error('program_id') is-invalid @enderror">
                    @foreach ($programs as $p)
                        <option value="{{ $p->id }}" {{ old('program_id', $feeStructure->program_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
                @error('program_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="semester_id">Semester (optional)</label>
                <select name="semester_id" id="semester_id" class="form-select @error('semester_id') is-invalid @enderror">
                    <option value="">-- Not Semester-Specific --</option>
                    @foreach ($semesters as $s)
                        <option value="{{ $s->id }}" {{ old('semester_id', $feeStructure->semester_id) == $s->id ? 'selected' : '' }}>{{ $s->name }} — {{ $s->program->name }}</option>
                    @endforeach
                </select>
                @error('semester_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $feeStructure->title) }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $feeStructure->amount) }}" min="0">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('fee-structures.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection