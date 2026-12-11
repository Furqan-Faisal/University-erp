@extends('layouts.app')
@section('title', 'Accountant Dashboard')

@section('content')
    <!-- Add Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Header area matching the image -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Accountant Dashboard</h4>
            <span class="text-secondary fw-medium small">{{ now()->format('l, M d, Y') }}</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('fee-challans.index') }}"
                class="btn btn-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">receipt_long</span> View Challans
            </a>
            <a href="{{ route('payments.index') }}"
                class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">payments</span> View Payments
            </a>
        </div>
    </div>

    <!-- Hero Banner (Dark Blue) -->
    <div class="card border-0 mb-4 rounded-4 shadow-sm"
        style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white;">
        <div class="card-body p-4 position-relative overflow-hidden">
            <div class="row align-items-center position-relative z-index-1">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-white bg-opacity-10 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <span class="material-symbols-outlined fs-3">payments</span>
                        </div>
                        <div>
                            @php
                                $hour = now()->hour;
                                $greeting =
                                    $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
                            @endphp
                            <h4 class="fw-bold mb-1 d-flex align-items-center">
                                {{ $greeting }}, {{ auth()->user()->name }}
                            </h4>
                            <p class="mb-0 text-white-50 fw-medium" style="font-size: 0.95rem;">Track revenue, fee challans,
                                and payment records.</p>
                        </div>
                    </div>

                    <!-- Mini Stats inside Banner -->
                    <div class="d-flex gap-3 flex-wrap">
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1"
                            style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div
                                class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center">
                                <span class="material-symbols-outlined fs-6">account_balance</span>
                            </div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Total Revenue</div>
                                <div class="fw-bold fs-6">PKR {{ number_format($stats['revenue'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1"
                            style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div
                                class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center">
                                <span class="material-symbols-outlined fs-6">today</span>
                            </div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Today's Fees</div>
                                <div class="fw-bold fs-6">PKR {{ number_format($stats['today_fees'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1"
                            style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div
                                class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center">
                                <span class="material-symbols-outlined fs-6">receipt_long</span>
                            </div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Unpaid Challans</div>
                                <div class="fw-bold fs-6">{{ number_format($stats['unpaid_challans'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1"
                            style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div
                                class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center">
                                <span class="material-symbols-outlined fs-6">warning</span>
                            </div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Overdue</div>
                                <div class="fw-bold fs-6">{{ number_format($stats['overdue_challans'] ?? 0) }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Status (Right side of banner) -->
                <div
                    class="col-12 col-lg-4 d-none d-lg-block border-start border-white border-opacity-10 ps-4 mt-4 mt-lg-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0 fw-semibold d-flex align-items-center">
                            <span class="material-symbols-outlined fs-5 me-2"
                                style="color: {{ $systemStatus['operational'] ? '#4ade80' : '#f87171' }};">{{ $systemStatus['operational'] ? 'check_circle' : 'error' }}</span>
                            System Status
                        </h5>
                        @if ($systemStatus['operational'])
                            <span class="badge rounded-pill px-2 py-1 border fw-bold"
                                style="background-color: rgba(74, 222, 128, 0.15); color: #4ade80; border-color: rgba(74, 222, 128, 0.3) !important; font-size: 0.65rem;">All
                                Systems Operational</span>
                        @else
                            <span class="badge rounded-pill px-2 py-1 border fw-bold"
                                style="background-color: rgba(248, 113, 113, 0.15); color: #f87171; border-color: rgba(248, 113, 113, 0.3) !important; font-size: 0.65rem;">Degraded
                                Performance</span>
                        @endif
                    </div>
                    <ul class="list-unstyled mb-0" style="font-size: 0.85rem;">
                        <li class="d-flex justify-content-between mb-3">
                            <span class="text-white-50 fw-medium d-flex align-items-center"><span
                                    class="material-symbols-outlined fs-6 me-2" style="font-size:16px;">sync</span> Last
                                Activity</span>
                            <span
                                class="fw-bold">{{ $systemStatus['last_activity_at'] ? \Carbon\Carbon::parse($systemStatus['last_activity_at'])->diffForHumans() : 'No activity yet' }}</span>
                        </li>
                        <li class="d-flex justify-content-between mb-3">
                            <span class="text-white-50 fw-medium d-flex align-items-center"><span
                                    class="material-symbols-outlined fs-6 me-2" style="font-size:16px;">public</span>
                                Students Online</span>
                            <span class="fw-bold">{{ $systemStatus['active_students'] }}</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span class="text-white-50 fw-medium d-flex align-items-center"><span
                                    class="material-symbols-outlined fs-6 me-2" style="font-size:16px;">dns</span> DB
                                Response Time</span>
                            <span class="fw-bold">{{ $systemStatus['db_response_ms'] }} ms</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Abstract background elements -->
            <div class="position-absolute rounded-circle border border-white border-opacity-10"
                style="width: 300px; height: 300px; right: -50px; top: -100px;"></div>
            <div class="position-absolute rounded-circle border border-white border-opacity-10"
                style="width: 200px; height: 200px; right: 0px; top: -50px;"></div>
        </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Card 1 -->
        <div class="col-12 col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">account_balance</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Total Revenue</h6>
                        <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($stats['revenue'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-12 col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">today</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Today's Fees</h6>
                        <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($stats['today_fees'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-12 col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">receipt_long</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Unpaid Challans</h6>
                        <h5 class="fw-bold text-dark mb-0">{{ number_format($stats['unpaid_challans'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="col-12 col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">warning</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Overdue</h6>
                        <h5 class="fw-bold text-dark mb-0">{{ number_format($stats['overdue_challans'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 5 -->
        <div class="col-12 col-6 col-md-4 col-xl-4">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">school</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Students</h6>
                        <h5 class="fw-bold text-dark mb-0">{{ number_format($stats['total_students'] ?? 0) }}</h5>
                    </div>
                </div>
            </div>
        </div>
              <!-- Card 6 -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-2 me-3"><span
                            class="material-symbols-outlined fs-4">trending_down</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size:0.8rem;">This Month Expenses</h6>
                        <h5 class="fw-bold mb-0">PKR {{ number_format($stats['monthly_expenses']) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 7 -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 d-flex align-items-center">
                    <div
                        class="bg-{{ $stats['net_profit'] >= 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $stats['net_profit'] >= 0 ? 'success' : 'danger' }} rounded-3 p-2 me-3">
                        <span class="material-symbols-outlined fs-4">account_balance_wallet</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size:0.8rem;">Net Profit (Month)</h6>
                        <h5 class="fw-bold mb-0">PKR {{ number_format($stats['net_profit']) }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Charts & Events Row -->
    <div class="row g-4">
        <!-- Revenue Trend Chart -->
        <div class="col-12 col-lg-7">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Revenue Trend</h6>
                        <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Collection overview for the
                            selected period</span>
                    </div>
                </div>
                <div class="mt-auto" style="height: 250px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Upcoming Events (Reusing recentActivities for layout matching) -->
        <div class="col-12 col-lg-5">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">Recent Payments</h5>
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
                        <div class="text-center text-secondary fw-medium py-4">No recent payments.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const chartData = @json($chartData ?? null);

                // Revenue Trend Chart
                const ctxRev = document.getElementById('revenueChart');
                if (ctxRev && chartData && chartData.revenueLabels) {
                    new Chart(ctxRev, {
                        type: 'line',
                        data: {
                            labels: chartData.revenueLabels,
                            datasets: [{
                                label: 'Revenue (PKR)',
                                data: chartData.monthlyRevenue,
                                borderColor: '#4f46e5', // Indigo
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: '#4f46e5',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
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
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        borderDash: [5, 5],
                                        color: '#e5e7eb'
                                    },
                                    ticks: {
                                        callback: function(value) {
                                            return value >= 1000 ? (value / 1000) + 'k' : value;
                                        },
                                        font: {
                                            size: 11,
                                            family: 'Inter, sans-serif',
                                            weight: '500'
                                        },
                                        color: '#6b7280'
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
                                        color: '#6b7280'
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endsection
@endsection
