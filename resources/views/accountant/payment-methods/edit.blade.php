@extends('layouts.app')
@section('title', 'Edit Payment Method')
@section('content')
    <div style="max-width: 500px;">
        <h3>Edit Payment Method</h3>
        <form method="POST" action="{{ route('payment-methods.update', $paymentMethod) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $paymentMethod->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection