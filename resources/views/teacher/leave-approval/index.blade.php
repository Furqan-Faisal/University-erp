@extends('layouts.app')
@section('title', 'Leave Approvals')
@section('content')
    <h3>Leave Applications — My Classes</h3>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('teacher.leave-approvals.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('teacher.leave-approvals.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by student name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('teacher.leave-approvals.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>#</th><th>Student</th><th>Subject</th><th>Date</th><th>Reason</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->enrollment->student->first_name }} {{ $app->enrollment->student->last_name }}</td>
                    <td>{{ $app->enrollment->subjectOffering->subject->name }}</td>
                    <td>{{ $app->date }}</td>
                    <td>{{ $app->reason }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'approved' ? 'success' : ($app->status === 'rejected' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                    <td>
                        @if ($app->status === 'pending')
                            <form method="POST" action="{{ route('teacher.leave-approvals.approve', $app) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('teacher.leave-approvals.reject', $app) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        @else
                            <span class="text-muted small">Reviewed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No leave applications found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $applications->links() }}
@endsection
