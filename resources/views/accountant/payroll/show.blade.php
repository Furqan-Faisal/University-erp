@extends('layouts.app')
@section('title', 'Payroll Details')
@section('content')
    <h3>Payroll — {{ $payrollRun->monthName() }}</h3>

    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Employee</th><th>Amount</th></tr></thead>
        <tbody>
            @foreach ($payrollRun->expenses as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $e->employee->first_name ?? '-' }} {{ $e->employee->last_name ?? '' }}</td>
                    <td>{{ number_format($e->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td>{{ number_format($payrollRun->total_amount, 2) }}</td></tr>
        </tfoot>
    </table>

    <a href="{{ route('payroll.index') }}" class="btn btn-secondary">Back</a>
@endsection
