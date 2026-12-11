@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Notifications</h3>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">Mark All as Read</button>
        </form>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="list-group">
        @forelse ($notifications as $n)
            <div class="list-group-item {{ $n->isUnread() ? 'bg-light' : '' }}">
                <div class="d-flex justify-content-between">
                    <strong>{{ $n->title }}</strong>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </div>
                <p class="mb-1">{{ $n->message }}</p>
                @if ($n->actor)
                    <small class="text-muted">From: {{ $n->actor->name }}</small>
                @endif

                @if ($n->isUnread())
                    <form method="POST" action="{{ route('notifications.read', $n) }}" class="mt-2">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary">Mark as Read</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted text-center">No notifications yet.</p>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>
@endsection
