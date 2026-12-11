@extends('layouts.app')
@section('title', 'Add Payment Method')
@section('content')
    <div style="max-width: 500px;">
        <h3>Add Payment Method</h3>
        <form method="POST" action="{{ route('payment-methods.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Cash, Bank Transfer, Card">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection