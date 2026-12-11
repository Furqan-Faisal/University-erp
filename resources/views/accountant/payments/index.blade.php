@extends('layouts.app')
@section('title', 'Payments')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Payments</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('payments.export', request()->query()) }}" class="btn btn-outline-danger btn-sm" target="_blank">
                <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                Download PDF
            </a>
            <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm">+ Record Payment</a>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('payments.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('payments.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by student name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('payments.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Student</th><th>Amount Paid</th><th>Method</th><th>Date</th><th>Reference No</th></tr></thead>
        <tbody>
            @forelse ($payments as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->feeChallan->student->first_name }} {{ $p->feeChallan->student->last_name }}</td>
                    <td>{{ number_format($p->amount_paid, 2) }}</td>
                    <td>{{ $p->paymentMethod->name }}</td>
                    <td>{{ $p->payment_date }}</td>
                    <td>{{ $p->reference_no ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $payments->links() }}
@endsection
