@extends('layouts.app')
@section('title', 'My Fee Challans')
@section('content')
    <h3>My Fee Challans</h3>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Fee Title</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Due Date</th><th>Status</th><th>download</th></tr></thead>
        <tbody>
            @forelse ($challans as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $c->feeStructure->title }}</td>
                    <td>{{ number_format($c->amount, 2) }}</td>
                    <td>{{ number_format($c->payments->sum('amount_paid'), 2) }}</td>
                    <td>{{ number_format($c->amount - $c->payments->sum('amount_paid'), 2) }}</td>
                    <td>{{ $c->due_date ?? '-' }}</td>
                    
                    <td>
                        <span class="badge bg-{{ $c->status === 'paid' ? 'success' : ($c->status === 'overdue' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($c->status) }}
                        </span>
                    </td>

                    <td><a href="{{ route('student.fee-challans.download', $c) }}" class="btn btn-sm btn-outline-secondary">
                        <span class="material-symbols-outlined align-middle" style="font-size:16px;">download</span> PDF</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No fee challans found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection