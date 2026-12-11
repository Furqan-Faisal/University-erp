@extends('layouts.app')
@section('title', 'Payroll')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Payroll Runs</h3>
        <a href="{{ route('payroll.create') }}" class="btn btn-primary btn-sm">+ Process New Payroll</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Month</th><th>Employees Paid</th><th>Total Amount</th><th>Processed By</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($runs as $run)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $run->monthName() }}</td>
                    <td>{{ $run->employees_count }}</td>
                    <td>{{ number_format($run->total_amount, 2) }}</td>
                    <td>{{ $run->processor->name ?? '-' }}</td>
                    <td>{{ $run->created_at->format('d M Y') }}</td>
                    <td><a href="{{ route('payroll.show', $run) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No payroll runs yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
