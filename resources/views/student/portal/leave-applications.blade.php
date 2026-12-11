@extends('layouts.app')
@section('title', 'My Leave Applications')
@section('content')
    <h3>My Leave Applications</h3>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div class="card bg-white mb-4" style="max-width: 600px;">
        <div class="card-body">
            <h5>Apply for Leave</h5>
            <form method="POST" action="{{ route('student.leave-applications.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="enrollment_id">Subject</label>
                    <select name="enrollment_id" id="enrollment_id" class="form-select" required>
                        <option value="">-- Select Subject --</option>
                        @foreach ($enrollments as $en)
                            <option value="{{ $en->id }}">{{ $en->subjectOffering->subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Reason</label>
                    <textarea name="reason" class="form-control" rows="3" required maxlength="500"></textarea>
                </div>
                <button class="btn btn-primary">Submit Application</button>
            </form>
        </div>
    </div>

    <h5>My Applications</h5>

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('student.leave-applications.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('student.leave-applications.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by subject name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('student.leave-applications.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>
    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Subject</th><th>Date</th><th>Reason</th><th>Status</th></tr></thead>
        <tbody>
            @forelse ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->enrollment->subjectOffering->subject->name }}</td>
                    <td>{{ $app->date }}</td>
                    <td>{{ $app->reason }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'approved' ? 'success' : ($app->status === 'rejected' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($app->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No leave applications submitted yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $applications->links() }}
@endsection
