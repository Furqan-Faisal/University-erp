@extends('layouts.app')
@section('title', 'Review Application')
@section('content')
    <div style="max-width: 700px;">
        <h3>Application #{{ $application->id }}</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <tr><th style="width:180px;">Student</th><td>{{ $application->student->first_name }} {{ $application->student->last_name }} ({{ $application->student->student_reg_no }})</td></tr>
            <tr><th>Category</th><td>{{ \App\Models\Application::categoryLabels()[$application->category] }}</td></tr>
            <tr><th>Subject</th><td>{{ $application->subject }}</td></tr>
            <tr><th>Description</th><td>{{ $application->description }}</td></tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $application->status === 'resolved' ? 'success' : ($application->status === 'rejected' ? 'danger' : ($application->status === 'in_progress' ? 'warning' : 'secondary')) }}">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </span>
                </td>
            </tr>
            @if ($application->assignedTo)
                <tr><th>Assigned To</th><td>{{ $application->assignedTo->name }}</td></tr>
            @endif
            @if ($application->resolution_remarks)
                <tr><th>Remarks</th><td>{{ $application->resolution_remarks }}</td></tr>
            @endif
        </table>
        </div>

        @if ($application->status === 'pending')
            <div class="card bg-white mb-3">
                <div class="card-body">
                    <h5>Approve & Forward</h5>
                    <form method="POST" action="{{ route('applications.approve', $application) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="assigned_to">Forward To</label>
                            <select name="assigned_to" id="assigned_to" class="form-select" required>
                                <option value="">-- Select Person --</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">
                                        {{ $u->name }} ({{ $u->roles->pluck('name')->join(', ') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-success">Approve & Send</button>
                    </form>
                </div>
            </div>

            <div class="card bg-white">
                <div class="card-body">
                    <h5>Or Reject</h5>
                    <form method="POST" action="{{ route('applications.reject', $application) }}">
                        @csrf
                        <div class="mb-3">
                            <textarea name="resolution_remarks" class="form-control" rows="2" placeholder="Reason for rejection" required></textarea>
                        </div>
                        <button class="btn btn-danger">Reject</button>
                    </form>
                </div>
            </div>
        @endif

        <a href="{{ route('applications.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
@endsection
