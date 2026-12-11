@extends('layouts.app')
@section('title', 'Expenses')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Expenses</h3>
        <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">+ Add Expense</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <form method="GET" class="mb-3">
        <select name="category" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="">-- All Categories --</option>
            @foreach (\App\Models\Expense::categoryLabels() as $key => $label)
                <option value="{{ $key }}" {{ $category == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Category</th><th>Title</th><th>Amount</th><th>Date</th><th>Recorded By</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse ($expenses as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ \App\Models\Expense::categoryLabels()[$e->category] }}</span></td>
                    <td>{{ $e->title }}</td>
                    <td>{{ number_format($e->amount, 2) }}</td>
                    <td>{{ $e->expense_date }}</td>
                    <td>{{ $e->recordedBy->name ?? '-' }}</td>
                    <td>
                        @if ($e->category !== 'salaries')
                            <form action="{{ route('expenses.destroy', $e) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @else
                            <span class="text-muted small">Via Payroll</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $expenses->links() }}
@endsection
