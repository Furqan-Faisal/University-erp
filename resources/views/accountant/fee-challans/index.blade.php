@extends('layouts.app')
@section('title', 'Fee Challans')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Fee Challans</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('fee-challans.export', request()->query()) }}" class="btn btn-outline-danger btn-sm" target="_blank">
                <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                Download PDF
            </a>
            <a href="{{ route('fee-challans.create') }}" class="btn btn-primary btn-sm">+ Generate Challan</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form method="GET" action="{{ route('fee-challans.index') }}" class="d-flex align-items-center gap-2">
            <label class="mb-0">Show</label>
            <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
            </select>
            <span>entries</span>
            @if ($search)
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
        </form>

        <form method="GET" action="{{ route('fee-challans.index') }}" class="d-flex gap-2">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                placeholder="Search by student name...">
            <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
            @if ($search)
                <a href="{{ route('fee-challans.index', ['per_page' => $perPage]) }}"
                    class="btn btn-sm btn-outline-danger">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Fee Title</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($challans as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $c->student->first_name }} {{ $c->student->last_name }} ({{ $c->student->student_reg_no }})
                    </td>
                    <td>{{ $c->feeStructure->title }}</td>
                    <td>{{ number_format($c->amount, 2) }}</td>
                    <td>{{ $c->due_date ?? '-' }}</td>
                    <td>
                        <span
                            class="badge bg-{{ $c->status === 'paid' ? 'success' : ($c->status === 'overdue' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($c->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($c->status !== 'paid')
                            <a href="{{ route('payments.create', ['challan' => $c->id]) }}"
                                class="btn btn-sm btn-success">Record Payment</a>
                        @else
                            <button class="btn btn-sm btn-secondary" disabled>
                                <span class="material-symbols-outlined align-middle"
                                    style="font-size:14px;">check_circle</span> Paid
                            </button>
                        @endif
                        <a href="{{ route('fee-challans.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('fee-challans.destroy', $c) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $challans->links() }}
@endsection
