@extends('layouts.app')
@section('title', 'Edit Fee Challan')
@section('content')
    <div style="max-width: 500px;">
        <h3>Edit Fee Challan</h3>
        <form method="POST" action="{{ route('fee-challans.update', $feeChallan) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="student_id">Student</label>
                <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror">
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}" {{ old('student_id', $feeChallan->student_id) == $s->id ? 'selected' : '' }}>{{ $s->first_name }} {{ $s->last_name }} ({{ $s->student_reg_no }})</option>
                    @endforeach
                </select>
                @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="fee_structure_id">Fee Structure</label>
                <select name="fee_structure_id" id="fee_structure_id" class="form-select @error('fee_structure_id') is-invalid @enderror">
                    @foreach ($feeStructures as $fs)
                        <option value="{{ $fs->id }}" {{ old('fee_structure_id', $feeChallan->fee_structure_id) == $fs->id ? 'selected' : '' }}>{{ $fs->title }} ({{ $fs->program->name }})</option>
                    @endforeach
                </select>
                @error('fee_structure_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $feeChallan->amount) }}" min="0">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $feeChallan->due_date) }}">
                @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('fee-challans.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection