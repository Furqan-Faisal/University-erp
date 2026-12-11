@extends('layouts.app')
@section('title', 'Record Payment')
@section('content')
    <div style="max-width: 500px;">
        <h3>Record Payment</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="fee_challan_id">Fee Challan</label>
                <select name="fee_challan_id" id="fee_challan_id" class="form-select @error('fee_challan_id') is-invalid @enderror">
                    <option value="">-- Select Challan --</option>
                    @foreach ($challans as $c)
                        <option value="{{ $c->id }}" {{ old('fee_challan_id', $selectedChallanId) == $c->id ? 'selected' : '' }}>
                            {{ $c->student->first_name }} {{ $c->student->last_name }} — {{ $c->feeStructure->title }} (Balance: {{ number_format($c->balanceRemaining(), 2) }})
                        </option>
                    @endforeach
                </select>
                @error('fee_challan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="payment_method_id">Payment Method</label>
                <select name="payment_method_id" id="payment_method_id" class="form-select @error('payment_method_id') is-invalid @enderror">
                    <option value="">-- Select Method --</option>
                    @foreach ($paymentMethods as $pm)
                        <option value="{{ $pm->id }}" {{ old('payment_method_id') == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
                    @endforeach
                </select>
                @error('payment_method_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Amount Paid</label>
                <input type="number" step="0.01" name="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror" value="{{ old('amount_paid') }}" min="0.01">
                @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Date</label>
                <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror" value="{{ old('payment_date', now()->format('Y-m-d')) }}">
                @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Reference No (optional)</label>
                <input type="text" name="reference_no" class="form-control @error('reference_no') is-invalid @enderror" value="{{ old('reference_no') }}" placeholder="e.g. bank transaction ID">
                @error('reference_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Save Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection