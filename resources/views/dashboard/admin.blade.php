@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 gap-3">

        <div>
            @php
                $hour = now()->hour;
                if ($hour >= 5 && $hour < 12) {
                    $greeting = 'Good Morning';
                } elseif ($hour >= 12 && $hour < 17) {
                    $greeting = 'Good Afternoon';
                } elseif ($hour >= 17 && $hour < 21) {
                    $greeting = 'Good Evening';
                } else {
                    $greeting = 'Good Night';
                }
            @endphp
            <h3 class="fw-bolder mb-1 text-dark" style="letter-spacing: -0.025em;">
                {{ $greeting }}, {{ auth()->user()->name }}
            </h3>
            <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem;">
                Here's what's happening across your institution today.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('students.create') }}"
                class="btn btn-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">add</span> Add Student
            </a>
            <a href="{{ route('fee-challans.create') }}"
                class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">receipt_long</span> Create Invoice
            </a>

            <div class="dropdown">
                <button class="btn btn-light border rounded-pill px-3 py-2 shadow-sm d-flex align-items-center"
                    style="font-size: 0.85rem;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="material-symbols-outlined fs-6 me-1">more_horiz</span> More Actions
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('employees.create') }}">
                            <span class="material-symbols-outlined fs-6">badge</span> Add Employee</a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('payroll.create') }}">
                            <span class="material-symbols-outlined fs-6">payments</span> Run Payroll</a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('send-email.create') }}">
                            <span class="material-symbols-outlined fs-6">mail</span> Send Email</a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2"
                            href="{{ route('notification-log.index') }}">
                            <span class="material-symbols-outlined fs-6">history</span> Notification Log</a></li>
                </ul>
            </div>
        </div>
    </div>



    @php
        // Trend badge helper: returns [direction, absoluteValue] or null
        $trend = function ($val) {
            if (is_null($val)) {
                return null;
            }
            return $val >= 0 ? ['up', $val] : ['down', abs($val)];
        };
    @endphp

    <!-- Primary KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                style="--accent:#4f46e5;">
                <div class="card-body p-3 p-xl-4 pb-2">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Students</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">
                                {{ number_format($stats['total_students'] ?? 0) }}</h4>
                            @php $t = $trend($stats['students_growth'] ?? null); @endphp
                            @if ($t)
                                <span class="trend-badge trend-{{ $t[0] }}">
                                    <span class="material-symbols-outlined"
                                        style="font-size:13px;">{{ $t[0] === 'up' ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $t[1] }}% this month
                                </span>
                            @endif
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#4f46e5; --g2:#818cf8;">
                            <span class="material-symbols-outlined fs-5">school</span>
                        </div>
                    </div>
                    <div class="mini-progress-track mt-2">
                        <div class="mini-progress-fill" style="--bar-color: #4f46e5; width: 0%;" data-target="78"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                style="--accent:#0ea5e9;">
                <div class="card-body p-3 p-xl-4 pb-2">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Teachers</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">
                                {{ number_format($stats['total_faculty'] ?? 0) }}</h4>
                            <span class="trend-badge trend-flat">Active faculty</span>
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#0ea5e9; --g2:#38bdf8;">
                            <span class="material-symbols-outlined fs-5">person_check</span>
                        </div>
                    </div>
                    <div class="mini-progress-track mt-2">
                        <div class="mini-progress-fill" style="--bar-color: #0ea5e9; width: 0%;" data-target="65"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                style="--accent:#f59e0b;">
                <div class="card-body p-3 p-xl-4 pb-2">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Total Users</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">
                                {{ number_format($stats['total_users'] ?? 0) }}</h4>
                            @php $t = $trend($stats['users_growth'] ?? null); @endphp
                            @if ($t)
                                <span class="trend-badge trend-{{ $t[0] }}">
                                    <span class="material-symbols-outlined"
                                        style="font-size:13px;">{{ $t[0] === 'up' ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $t[1] }}% this month
                                </span>
                            @endif
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#f59e0b; --g2:#fbbf24;">
                            <span class="material-symbols-outlined fs-5">group</span>
                        </div>
                    </div>
                    <div class="mini-progress-track mt-2">
                        <div class="mini-progress-fill" style="--bar-color: #f59e0b; width: 0%;" data-target="82"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                style="--accent:#10b981;">
                <div class="card-body p-3 p-xl-4 pb-2">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Term Revenue</h6>
                            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;"
                                title="PKR {{ number_format($stats['revenue'] ?? 0) }}">
                                {{ number_format(($stats['revenue'] ?? 0) / 1000000, 2) }}M</h4>
                            @php $t = $trend($stats['revenue_growth'] ?? null); @endphp
                            @if ($t)
                                <span class="trend-badge trend-{{ $t[0] }}">
                                    <span class="material-symbols-outlined"
                                        style="font-size:13px;">{{ $t[0] === 'up' ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $t[1] }}% this month
                                </span>
                            @endif
                        </div>
                        <div class="stat-icon-gradient" style="--g1:#10b981; --g2:#34d399;">
                            <span class="material-symbols-outlined fs-5">account_balance</span>
                        </div>
                    </div>
                    <div class="mini-progress-track mt-2">
                        <div class="mini-progress-fill" style="--bar-color: #10b981; width: 0%;" data-target="45"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">payments</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Today's Fees</h6>
                        <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($stats['today_fees'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">trending_down</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">This Month Expenses</h6>
                        <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($stats['monthly_expenses'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div
                        class="bg-{{ ($stats['net_profit'] ?? 0) >= 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ ($stats['net_profit'] ?? 0) >= 0 ? 'success' : 'danger' }} rounded-3 p-2 me-3">
                        <span class="material-symbols-outlined fs-4">account_balance_wallet</span>
                    </div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Net Profit (Month)</h6>
                        <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($stats['net_profit'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">fact_check</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Pending Leaves</h6>
                        <h5 class="fw-bold text-dark mb-0">{{ number_format($stats['pending_approvals'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Institution Snapshot -->
    <div class="mb-2">
        <span class="section-heading">Institution Snapshot</span>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <a href="{{ route('faculties.index') }}" class="text-decoration-none">
                <div class="snapshot-chip">
                    <div class="snapshot-icon bg-primary bg-opacity-10 text-primary"><span
                            class="material-symbols-outlined fs-5">school</span></div>
                    <div>
                        <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['total_faculties'] ?? 0) }}</div>
                        <div class="text-secondary small fw-medium">Faculties</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('departments.index') }}" class="text-decoration-none">
                <div class="snapshot-chip">
                    <div class="snapshot-icon bg-info bg-opacity-10 text-info"><span
                            class="material-symbols-outlined fs-5">apartment</span></div>
                    <div>
                        <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['total_departments'] ?? 0) }}
                        </div>
                        <div class="text-secondary small fw-medium">Departments</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('programs.index') }}" class="text-decoration-none">
                <div class="snapshot-chip">
                    <div class="snapshot-icon bg-success bg-opacity-10 text-success"><span
                            class="material-symbols-outlined fs-5">book</span></div>
                    <div>
                        <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['total_programs'] ?? 0) }}</div>
                        <div class="text-secondary small fw-medium">Programs</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('applications.index') }}" class="text-decoration-none">
                <div class="snapshot-chip">
                    <div class="snapshot-icon bg-danger bg-opacity-10 text-danger"><span
                            class="material-symbols-outlined fs-5">inbox</span></div>
                    <div>
                        <div class="fw-bold text-dark fs-5 lh-1">{{ number_format($stats['pending_applications'] ?? 0) }}
                        </div>
                        <div class="text-secondary small fw-medium">Pending Applications</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Financial Overview + Program Breakdown -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-8">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Financial Overview</h6>
                        <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Revenue vs Expenses — last 6
                            months</span>
                    </div>
                    <select class="form-select form-select-sm border bg-light text-dark fw-semibold shadow-none rounded-3"
                        style="width: 100px; font-size: 0.8rem;" aria-label="Select time period for revenue trend chart">
                        <option>Monthly</option>
                        <option>Weekly</option>
                    </select>
                </div>
                <div class="mt-auto" style="height: 250px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Program Breakdown</h6>
                    <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Total students by program</span>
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
                    <div class="text-center mt-3">
                        <a href="{{ route('students.index') }}"
                            class="text-primary text-decoration-none fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded"
                            style="font-size: 0.75rem;">View All Students →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admissions Trend + Attendance Trend + Application Status -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <h6 class="fw-bold text-dark mb-1">Admissions Trend</h6>
                <span class="text-secondary fw-medium d-block mb-3" style="font-size: 0.8rem;">New students — last 6
                    months</span>
                <div style="height: 200px;"><canvas id="admissionsChart"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <h6 class="fw-bold text-dark mb-1">Attendance Trend</h6>
                <span class="text-secondary fw-medium d-block mb-3" style="font-size: 0.8rem;">% present — last 7
                    days</span>
                <div style="height: 200px;"><canvas id="attendanceTrendChart"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <h6 class="fw-bold text-dark mb-1">Application Status</h6>
                <span class="text-secondary fw-medium d-block mb-3" style="font-size: 0.8rem;">All student
                    applications</span>
                <div style="height: 200px;"><canvas id="applicationStatusChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Expense Breakdown + Top Programs by Revenue + Recent Activity -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Expense Breakdown</h6>
                    <span class="text-secondary fw-medium" style="font-size: 0.8rem;">This month's expenses by
                        category</span>
                </div>
                <div class="d-flex flex-column justify-content-center align-items-center mt-4 position-relative"
                    style="height: 180px;">
                    <canvas id="expenseChart"></canvas>
                </div>
                <div class="mt-4">
                    <ul class="list-unstyled mb-0" style="font-size: 0.85rem;">
                        @php $expenseColors = ['bg-primary', 'bg-danger', 'bg-success', 'bg-warning', 'bg-info']; @endphp
                        @if (isset($chartData['expenseLabels']) && count($chartData['expenseLabels']) > 0)
                            @foreach ($chartData['expenseLabels'] as $index => $label)
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="d-flex align-items-center text-secondary fw-semibold">
                                        <span
                                            class="rounded-circle {{ $expenseColors[$index % count($expenseColors)] }} me-2"
                                            style="width:10px; height:10px;"></span>
                                        {{ $label }}
                                    </span>
                                    <span class="fw-bold text-dark">PKR
                                        {{ number_format($chartData['expenseData'][$index]) }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="text-center text-secondary">No expenses recorded yet.</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Top Programs by Revenue</h6>
                        <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Highest fee collection,
                            all-time</span>
                    </div>
                </div>
                @forelse($topPrograms ?? [] as $program)
                    <div class="top-program-row">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $program->name }}</span>
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;">PKR
                                {{ number_format($program->revenue) }}</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $program->percent }}%;"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary fw-medium py-4">No revenue data yet.</div>
                @endforelse
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">Recent Activity</h5>
                </div>
                <div class="overflow-auto pe-2" style="height: 300px;">
                    @forelse($recentActivities->take(8) as $activity)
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
                        <div class="text-center text-secondary fw-medium py-4">No recent activity.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>




    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const chartData = @json($chartData ?? null);
                const statsData = @json($stats ?? null);


                document.querySelectorAll('.mini-progress-fill').forEach(bar => {
                    const target = bar.getAttribute('data-target') || 0;
                    requestAnimationFrame(() => {
                        bar.style.width = target + '%';
                    });
                });



                // Financial Overview
                const ctxRev = document.getElementById('revenueChart');
                if (ctxRev && chartData && chartData.revenueLabels) {
                    let gradientRev = ctxRev.getContext('2d').createLinearGradient(0, 0, 0, 300);
                    gradientRev.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
                    gradientRev.addColorStop(1, 'rgba(79, 70, 229, 0)');
                    let gradientExp = ctxRev.getContext('2d').createLinearGradient(0, 0, 0, 300);
                    gradientExp.addColorStop(0, 'rgba(239, 68, 68, 0.2)');
                    gradientExp.addColorStop(1, 'rgba(239, 68, 68, 0)');

                    new Chart(ctxRev, {
                        type: 'line',
                        data: {
                            labels: chartData.revenueLabels,
                            datasets: [{
                                    label: 'Revenue (PKR)',
                                    data: chartData.monthlyRevenue,
                                    borderColor: '#4f46e5',
                                    backgroundColor: gradientRev,
                                    borderWidth: 3,
                                    fill: true,
                                    tension: 0.4,
                                    pointBackgroundColor: '#fff',
                                    pointBorderColor: '#4f46e5',
                                    pointBorderWidth: 2,
                                    pointRadius: 4,
                                    pointHoverRadius: 6
                                },
                                {
                                    label: 'Expenses (PKR)',
                                    data: chartData.monthlyExpenses,
                                    borderColor: '#ef4444',
                                    backgroundColor: gradientExp,
                                    borderWidth: 3,
                                    fill: true,
                                    tension: 0.4,
                                    pointBackgroundColor: '#fff',
                                    pointBorderColor: '#ef4444',
                                    pointBorderWidth: 2,
                                    pointRadius: 4,
                                    pointHoverRadius: 6
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        font: {
                                            family: 'Inter, sans-serif',
                                            size: 11,
                                            weight: '500'
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        borderDash: [5, 5],
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        callback: v => v >= 1000 ? (v / 1000) + 'k' : v,
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif',
                                            weight: '500'
                                        },
                                        color: '#94a3b8'
                                    }
                                },
                                x: {
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif',
                                            weight: '500'
                                        },
                                        color: '#94a3b8'
                                    }
                                }
                            }
                        }
                    });
                }

                // Program Breakdown
                const ctxEnr = document.getElementById('enrollmentChart');
                if (ctxEnr && chartData && chartData.programLabels) {
                    new Chart(ctxEnr, {
                        type: 'doughnut',
                        data: {
                            labels: chartData.programLabels.slice(0, 4),
                            datasets: [{
                                data: chartData.programData.slice(0, 4),
                                backgroundColor: ['#4f46e5', '#ef4444', '#10b981', '#f59e0b',
                                    '#0ea5e9'
                                ],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%',
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            animation: {
                                animateScale: true,
                                animateRotate: true
                            }
                        }
                    });
                }

                // Expense Breakdown
                const ctxExp = document.getElementById('expenseChart');
                if (ctxExp && chartData && chartData.expenseLabels) {
                    new Chart(ctxExp, {
                        type: 'doughnut',
                        data: {
                            labels: chartData.expenseLabels,
                            datasets: [{
                                data: chartData.expenseData,
                                backgroundColor: ['#4f46e5', '#ef4444', '#10b981', '#f59e0b',
                                    '#0ea5e9'
                                ],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%',
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            animation: {
                                animateScale: true,
                                animateRotate: true
                            }
                        }
                    });
                }

                // Admissions Trend (NEW)
                const ctxAdm = document.getElementById('admissionsChart');
                if (ctxAdm && chartData && chartData.admissionLabels) {
                    new Chart(ctxAdm, {
                        type: 'bar',
                        data: {
                            labels: chartData.admissionLabels,
                            datasets: [{
                                label: 'New Students',
                                data: chartData.admissionData,
                                backgroundColor: '#4f46e5',
                                borderRadius: 6,
                                maxBarThickness: 28
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        borderDash: [5, 5],
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        precision: 0,
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif'
                                        },
                                        color: '#94a3b8'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif'
                                        },
                                        color: '#94a3b8'
                                    }
                                }
                            }
                        }
                    });
                }

                // Attendance Trend (NEW)
                const ctxAtt = document.getElementById('attendanceTrendChart');
                if (ctxAtt && chartData && chartData.attendanceTrendLabels) {
                    let gradAtt = ctxAtt.getContext('2d').createLinearGradient(0, 0, 0, 200);
                    gradAtt.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
                    gradAtt.addColorStop(1, 'rgba(16, 185, 129, 0)');
                    new Chart(ctxAtt, {
                        type: 'line',
                        data: {
                            labels: chartData.attendanceTrendLabels,
                            datasets: [{
                                label: '% Present',
                                data: chartData.attendanceTrendData,
                                borderColor: '#10b981',
                                backgroundColor: gradAtt,
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointRadius: 3,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#10b981',
                                pointBorderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    max: 100,
                                    grid: {
                                        borderDash: [5, 5],
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        callback: v => v + '%',
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif'
                                        },
                                        color: '#94a3b8'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif'
                                        },
                                        color: '#94a3b8'
                                    }
                                }
                            }
                        }
                    });
                }

                // Application Status (NEW)
                const ctxApp = document.getElementById('applicationStatusChart');
                if (ctxApp && chartData && chartData.applicationLabels) {
                    new Chart(ctxApp, {
                        type: 'doughnut',
                        data: {
                            labels: chartData.applicationLabels,
                            datasets: [{
                                data: chartData.applicationData,
                                backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981', '#ef4444'],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        font: {
                                            size: 10,
                                            family: 'Inter, sans-serif'
                                        }
                                    }
                                }
                            },
                            animation: {
                                animateScale: true,
                                animateRotate: true
                            }
                        }
                    });
                }
            });
        </script>
    @endsection
@endsection
