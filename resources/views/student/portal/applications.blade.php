@extends('layouts.app')
@section('title', 'My Applications')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>My Applications</h3>
        <a href="{{ route('student.applications.create') }}" class="btn btn-primary btn-sm">+ New Application</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>#</th><th>Category</th><th>Subject</th><th>Status</th><th>Assigned To</th><th>Remarks</th></tr>
        </thead>
        <tbody>
            @forelse ($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \App\Models\Application::categoryLabels()[$app->category] }}</td>
                    <td>{{ $app->subject }}</td>
                    <td>
                        <span class="badge bg-{{ $app->status === 'resolved' ? 'success' : ($app->status === 'rejected' ? 'danger' : ($app->status === 'in_progress' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </td>
                    <td>{{ $app->assignedTo->name ?? '-' }}</td>
                    <td>{{ $app->resolution_remarks ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No applications submitted yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $applications->links() }}
@endsection
