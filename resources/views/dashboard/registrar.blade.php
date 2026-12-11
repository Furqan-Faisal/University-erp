@extends('layouts.app')
@section('title', 'Registrar Dashboard')

@section('content')
    <!-- Add Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Registrar Dashboard</h4>
            <span class="text-secondary fw-medium small">{{ now()->format('l, M d, Y') }}</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('students.index') }}"
                class="btn btn-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">people</span> Manage Students
            </a>
            <a href="{{ route('programs.index') }}"
                class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">menu_book</span> Manage Programs
            </a>
        </div>
    </div>

    <!-- Greeting + System Status -->
    <div class="mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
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
                        <span class="material-symbols-outlined fs-4">badge</span>
                    </div>
                    <h3 class="fw-bolder mb-0 text-dark" style="letter-spacing: -0.025em;">
                        {{ $greeting }}, {{ auth()->user()->name }}
                    </h3>
                </div>
                <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem;">
                    Manage academic operations, enrollments, and student records.
                </p>
            </div>
            <div class="d-none d-md-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm border"
                style="font-size: 0.85rem;">
                <span class="position-relative d-flex me-2" style="width: 10px; height: 10px;">
                    @if ($systemStatus['operational'])
                        <span class="position-absolute h-100 w-100 rounded-circle bg-success opacity-75"
                            style="animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                        <span class="position-relative d-inline-flex rounded-circle h-100 w-100 bg-success"></span>
                    @else
                        <span class="position-relative d-inline-flex rounded-circle h-100 w-100 bg-danger"></span>
                    @endif
                </span>
                <span class="fw-semibold {{ $systemStatus['operational'] ? 'text-success' : 'text-danger' }}">
                    {{ $systemStatus['operational'] ? 'All Systems Operational' : 'System Degraded' }}
                </span>
                <span class="text-secondary ms-3 pe-0 border-start ps-3">
                    Last Activity: <strong class="text-dark">{{ $systemStatus['last_activity_at'] ? \Carbon\Carbon::parse($systemStatus['last_activity_at'])->diffForHumans() : 'No activity yet' }}</strong>
                </span>
            </div>
        </div>
    </div>

    <!-- Primary KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#4f46e5;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Students</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['total_students'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Total enrolled</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#4f46e5; --g2:#818cf8;">
                            <span class="material-symbols-outlined fs-5">school</span>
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
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Teachers</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['total_faculty'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Active faculty</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#0ea5e9; --g2:#38bdf8;">
                            <span class="material-symbols-outlined fs-5">person_check</span>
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
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Programs</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['total_programs'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Offered</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#f59e0b; --g2:#fbbf24;">
                            <span class="material-symbols-outlined fs-5">book</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden" style="--accent:#10b981;">
                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Enrollments</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ number_format($stats['active_enrollments'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Active</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#10b981; --g2:#34d399;">
                            <span class="material-symbols-outlined fs-5">how_to_reg</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Academic Snapshot -->
    <div class="mb-2">
        <span class="section-heading">Academic Snapshot</span>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="snapshot-chip">
                <div class="snapshot-icon bg-danger bg-opacity-10 text-danger"><span class="material-symbols-outlined fs-5">event_busy</span></div>
                <div>
                    <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['pending_leaves'] ?? 0) }}</div>
                    <div class="text-secondary small fw-medium">Pending Leaves</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="snapshot-chip">
                <div class="snapshot-icon bg-primary bg-opacity-10 text-primary"><span class="material-symbols-outlined fs-5">subject</span></div>
                <div>
                    <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['total_subjects'] ?? 0) }}</div>
                    <div class="text-secondary small fw-medium">Subjects</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="snapshot-chip">
                <div class="snapshot-icon bg-info bg-opacity-10 text-info"><span class="material-symbols-outlined fs-5">public</span></div>
                <div>
                    <div class="fw-bold text-dark fs-5 lh-1">{{ $systemStatus['active_students'] }}</div>
                    <div class="text-secondary small fw-medium">Students Online</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="snapshot-chip">
                <div class="snapshot-icon bg-success bg-opacity-10 text-success"><span class="material-symbols-outlined fs-5">dns</span></div>
                <div>
                    <div class="fw-bold text-dark fs-5 lh-1">{{ $systemStatus['db_response_ms'] }} ms</div>
                    <div class="text-secondary small fw-medium">DB Response Time</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Breakdown + Recent Enrollments -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Program Breakdown</h6>
                    <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Total students by program level</span>
                </div>
                <div class="d-flex flex-column justify-content-center align-items-center mt-4 position-relative"
                    style="height: 180px;">
                    <canvas id="enrollmentChart"></canvas>
                    <div class="position-absolute text-center"
                        style="top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <h4 class="fw-bold text-dark mb-0" style="font-size: 1.5rem;">
                            {{ number_format($stats['total_students'] ?? 0) }}</h4>
                        <span class="text-secondary fw-bold" style="font-size: 0.75rem;">Total</span>
                    </div>
                </div>
                <div class="mt-4">
                    <ul class="list-unstyled mb-0" style="font-size: 0.85rem;">
                        @php $colors = ['bg-primary', 'bg-danger', 'bg-success', 'bg-warning', 'bg-info', 'bg-secondary']; @endphp
                        @if (isset($chartData['programLabels']))
                            @foreach ($chartData['programLabels'] as $index => $label)
                                @if ($index < 4)
                                    <li class="d-flex justify-content-between mb-2">
                                        <span class="d-flex align-items-center text-secondary fw-semibold">
                                            <span class="rounded-circle {{ $colors[$index % count($colors)] }} me-2"
                                                style="width:10px; height:10px;"></span>
                                            {{ Str::limit($label, 15) }}
                                        </span>
                                        <span class="fw-bold text-dark">{{ $chartData['programData'][$index] }}</span>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">Recent Enrollments</h5>
                </div>
                <div class="overflow-auto pe-2" style="height: 300px;">
                    @forelse($recentActivities->take(5) as $activity)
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
                        <div class="text-center text-secondary fw-medium py-4">No recent enrollments.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const chartData = @json($chartData ?? null);

                // Program Breakdown Chart
                const ctxEnr = document.getElementById('enrollmentChart');
                if (ctxEnr && chartData && chartData.programLabels) {
                    new Chart(ctxEnr, {
                        type: 'doughnut',
                        data: {
                            labels: chartData.programLabels.slice(0, 4),
                            datasets: [{
                                data: chartData.programData.slice(0, 4),
                                backgroundColor: ['#4f46e5', '#ef4444', '#10b981', '#f59e0b', '#0ea5e9'],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%',
                            plugins: { legend: { display: false } },
                            animation: { animateScale: true, animateRotate: true }
                        }
                    });
                }
            });
        </script>
    @endsection
@endsection
