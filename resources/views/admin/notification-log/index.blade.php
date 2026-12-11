@extends('layouts.app')
@section('title', 'Notification Log')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Notification Log — All System Notifications</h3>
        <a href="{{ route('notification-log.export', request()->query()) }}" class="btn btn-outline-danger btn-sm" target="_blank">
            <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
            Download PDF
        </a>
    </div>

    <form method="GET" class="mb-3 row g-2">
        <div class="col-auto">
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter by notification type">
                <option value="">-- All Types --</option>
                @foreach ($types as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $t)) }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>#</th><th>Type</th><th>Title</th><th>Sent By</th><th>Sent To</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
            @forelse ($notifications as $n)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ str_replace('_', ' ', $n->type) }}</span></td>
                    <td>{{ $n->title }}</td>
                    <td>{{ $n->actor->name ?? 'System' }}</td>
                    <td>{{ $n->notifiable->name ?? '-' }}</td>
                    <td>
                        @if ($n->read_at)
                            <span class="badge bg-success">Read</span>
                        @else
                            <span class="badge bg-secondary">Unread</span>
                        @endif
                    </td>
                    <td>{{ $n->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No notifications sent yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    {{ $notifications->links() }}
@endsection
