@extends('layouts.app')
@section('title', 'My Assigned Applications')
@section('content')
    <h3>Applications Assigned To Me</h3>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('applications.assigned.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('applications.assigned.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by student name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('applications.assigned.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Student</th><th>Subject</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->student->first_name }} {{ $app->student->last_name }}</td>
                    <td>{{ $app->subject }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'resolved' ? 'success' : ($app->status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('applications.assigned.show', $app) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No applications assigned to you.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $applications->links() }}
@endsection
