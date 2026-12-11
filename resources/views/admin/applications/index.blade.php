@extends('layouts.app')
@section('title', 'Applications')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Student Applications</h3>
        <a href="{{ route('applications.export', request()->query()) }}" class="btn btn-outline-danger btn-sm" target="_blank">
            <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
            Download PDF
        </a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('applications.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('applications.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by student name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('applications.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Student</th><th>Category</th><th>Subject</th><th>Status</th><th>Assigned To</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->student->first_name }} {{ $app->student->last_name }}</td>
                    <td>{{ \App\Models\Application::categoryLabels()[$app->category] }}</td>
                    <td>{{ $app->subject }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'resolved' ? 'success' : ($app->status === 'rejected' ? 'danger' : ($app->status === 'in_progress' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </td>
                    <td>{{ $app->assignedTo->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('applications.show', $app) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No applications found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $applications->links() }}
@endsection
