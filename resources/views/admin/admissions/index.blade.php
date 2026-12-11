@extends('layouts.app')
@section('title', 'Admission Applications')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Admission Applications</h3>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <form method="GET" action="{{ route('admissions.applications.index') }}" class="d-flex align-items-center gap-2">
                <label class="mb-0">Show</label>
                <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                    <option value="30" {{ $perPage == 30 ? 'selected' : '' }}>30</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                </select>
                <span>entries</span>
                @if ($search)
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                @if ($programId)
                    <input type="hidden" name="program_id" value="{{ $programId }}">
                @endif
            </form>

            <form method="GET" action="{{ route('admissions.applications.index') }}" class="d-flex gap-2 flex-wrap">
                <input type="hidden" name="per_page" value="{{ $perPage }}">

                <select name="status" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['submitted', 'under_review', 'shortlisted', 'test_scheduled', 'approved', 'rejected', 'enrolled'] as $s)
                        <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>

                <select name="program_id" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                    <option value="">All Programs</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" {{ $programId == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                    @endforeach
                </select>

                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                    placeholder="Search name, email, reference...">
                <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
                @if ($search || $status || $programId)
                    <a href="{{ route('admissions.applications.index', ['per_page' => $perPage]) }}"
                        class="btn btn-sm btn-outline-danger">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reference</th>
                    <th>Applicant</th>
                    <th>Program</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $app)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $app->reference_number }}</td>
                        <td>{{ $app->fullName() }}</td>
                        <td>{{ $app->program?->name ?? '-' }}</td>
                        <td>{{ $app->created_at->format('d M Y') }}</td>
                        <td><span class="badge {{ $app->statusBadgeClass() }}">{{ ucfirst(str_replace('_', ' ', $app->status)) }}</span></td>
                        <td>
                            <a href="{{ route('admissions.applications.show', $app) }}" class="btn btn-sm btn-outline-primary">Review</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No applications found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $applications->links() }}
    </div>
@endsection
