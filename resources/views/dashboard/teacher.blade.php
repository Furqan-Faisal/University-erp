@extends('layouts.app')
@section('title', 'Teacher Dashboard')

@section('content')

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
                @php
                    $hour = now()->hour;
                    if ($hour >= 5 && $hour < 12) { $greeting = 'Good Morning'; }
                    elseif ($hour >= 12 && $hour < 17) { $greeting = 'Good Afternoon'; }
                    elseif ($hour >= 17 && $hour < 21) { $greeting = 'Good Evening'; }
                    else { $greeting = 'Good Night'; }
                @endphp
                <div class="d-flex align-items-center mb-1">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <span class="material-symbols-outlined fs-4">school</span>
                    </div>
                    <h3 class="fw-bolder mb-0 text-dark" style="letter-spacing: -0.025em;">
                        {{ $greeting }}, {{ auth()->user()->name }}
                    </h3>
                </div>
                <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem;">
                    Manage your classes, attendance, exams, and results.
                </p>
            </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('teacher.attendance.my-classes') }}"
                class="btn btn-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">fact_check</span> Mark Attendance
            </a>
        </div>
    </div>

    @if (isset($stats))
  

    <!-- Primary KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#4f46e5;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">My Classes</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['my_classes'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Active this term</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#4f46e5; --g2:#818cf8;">
                            <span class="material-symbols-outlined fs-5">class</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#0ea5e9;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">My Students</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['my_students'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Enrolled</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#0ea5e9; --g2:#38bdf8;">
                            <span class="material-symbols-outlined fs-5">groups</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#ef4444;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Pending Leaves</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['pending_leaves'] ?? 0) }}</h4>
                            <span class="trend-badge {{ ($stats['pending_leaves'] ?? 0) > 0 ? 'trend-down' : 'trend-flat' }}">
                                {{ ($stats['pending_leaves'] ?? 0) > 0 ? 'Needs review' : 'All clear' }}
                            </span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#ef4444; --g2:#f87171;">
                            <span class="material-symbols-outlined fs-5">event_busy</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#f59e0b;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Applications</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['pending_applications'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Pending review</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#f59e0b; --g2:#fbbf24;">
                            <span class="material-symbols-outlined fs-5">inbox</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Recent Leave Requests -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">Recent Leave Requests</h5>
                </div>
                <div class="overflow-auto pe-2" style="height: 300px;">
                    @forelse($recentActivities as $activity)
                        <div class="d-flex mb-3 border-bottom border-light pb-3">
                            <div class="text-center me-3 d-flex flex-column justify-content-center"
                                style="min-width: 45px;">
                                <span class="text-secondary d-block text-uppercase fw-bold"
                                    style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($activity->created_at)->format('M') }}</span>
                                <span
                                    class="fw-bold text-dark fs-5 lh-1">{{ \Carbon\Carbon::parse($activity->created_at)->format('d') }}</span>
                            </div>
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">{{ $activity->name }}
                                    </h6>
                                    <span class="badge bg-light text-secondary border fw-bold"
                                        style="font-size: 0.65rem;">{{ $activity->status ?? 'Completed' }}</span>
                                </div>
                                <p class="text-secondary fw-medium mb-2" style="font-size: 0.8rem; line-height: 1.3;">
                                    {{ $activity->action }}</p>
                                <span class="text-secondary d-flex align-items-center fw-bold"
                                    style="font-size: 0.75rem;">
                                    <span class="material-symbols-outlined me-1 text-primary"
                                        style="font-size: 16px;">schedule</span>
                                    {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary fw-medium py-4">No recent leave requests.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <p class="text-muted mb-0">No teacher record found for your account.</p>
        </div>
    @endif
@endsection
