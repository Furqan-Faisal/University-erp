@extends('layouts.app')
@section('title', 'Process Payroll')
@section('content')
    <div style="max-width: 500px;">
        <h3>Process New Payroll</h3>

        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <p class="text-muted">This will generate salary expenses for all <strong>{{ $employeesWithSalary }}</strong> active employees with a salary set.</p>

        <form method="POST" action="{{ route('payroll.store') }}" onsubmit="return confirm('Process payroll for the selected month? This cannot be undone.')">
            @csrf
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-select" required>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $m == now()->month ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="{{ now()->year }}" min="2020" max="2100" required>
                </div>
            </div>
            <button class="btn btn-primary">Process Payroll</button>
            <a href="{{ route('payroll.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
