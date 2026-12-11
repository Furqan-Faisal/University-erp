@extends('layouts.app')
@section('title', 'Resolve Application')
@section('content')
    <div style="max-width: 700px;">
        <h3>Application #{{ $application->id }}</h3>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <tr><th style="width:180px;">Student</th><td>{{ $application->student->first_name }} {{ $application->student->last_name }}</td></tr>
            <tr><th>Subject</th><td>{{ $application->subject }}</td></tr>
            <tr><th>Description</th><td>{{ $application->description }}</td></tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $application->status === 'resolved' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'warning') }}">
                        {{ ucfirst($application->status) }}
                    </span>
                </td>
            </tr>
        </table>
        </div>

        @if ($application->status === 'in_progress')
            <div class="card bg-white mb-3">
                <div class="card-body">
                    <h5>Resolve or Reject</h5>
                    <form method="POST" action="{{ route('applications.assigned.resolve', $application) }}" class="mb-2">
                        @csrf
                        <textarea name="resolution_remarks" class="form-control mb-2" rows="3" placeholder="Resolution notes" required></textarea>
                        <button class="btn btn-success">Mark Resolved</button>
                    </form>

                    <form method="POST" action="{{ route('applications.assigned.reject', $application) }}">
                        @csrf
                        <textarea name="resolution_remarks" class="form-control mb-2" rows="3" placeholder="Reason for rejection" required></textarea>
                        <button class="btn btn-danger">Reject</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-secondary">This application is already closed. Remarks: {{ $application->resolution_remarks }}</div>
        @endif

        <a href="{{ route('applications.assigned.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
