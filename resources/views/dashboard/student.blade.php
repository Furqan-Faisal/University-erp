@extends('layouts.app')
@section('title', 'Student Dashboard')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    @if (!$student)
        <div class="alert alert-warning">No student record found for your account.</div>
    @else
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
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
                    <div class="d-flex align-items-center mb-1">
                        @if (auth()->user()->profile_photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                alt="{{ auth()->user()->name }} Profile Photo" width="44" height="44"
                                class="rounded-circle me-3 border" style="width: 44px; height: 44px; object-fit: cover;">
                        @else
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle me-3 d-flex align-items-center justify-content-center"
                                style="width: 44px; height: 44px;">
                                <span class="material-symbols-outlined fs-4">person</span>
                            </div>
                        @endif
                        <h3 class="fw-bolder mb-0 text-dark" style="letter-spacing: -0.025em;">
                            {{ $greeting }}, {{ $student->first_name }}
                        </h3>
                    </div>
                    <p class="text-secondary fw-medium mb-0" style="font-size: 0.95rem;">
                        Check your latest grades, upcoming classes, and pending fees.
                    </p>
                </div>

            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('student.results') }}"
                    class="btn btn-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                    style="font-size: 0.85rem;">
                    <span class="material-symbols-outlined fs-6 me-1">grading</span> Results
                </a>
                <a href="{{ route('student.fee-challans') }}"
                    class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                    style="font-size: 0.85rem;">
                    <span class="material-symbols-outlined fs-6 me-1">receipt_long</span> Invoices
                </a>
            </div>
        </div>

        <!-- Greeting + System Status -->
        <div class="mb-4">

        </div>

        <!-- Primary KPI Cards -->
        <div class="row g-3 mb-3">
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                    style="--accent:#4f46e5;">
                    <div class="card-body p-3 p-xl-4">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">CGPA</h6>
                                <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">
                                    {{ $currentCgpa ?? '-' }}</h4>
                                <span class="trend-badge trend-flat">Cumulative</span>
                            </div>
                            <div class="stat-icon-gradient" style="--g1:#4f46e5; --g2:#818cf8;">
                                <span class="material-symbols-outlined fs-5">school</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                    style="--accent:#0ea5e9;">
                    <div class="card-body p-3 p-xl-4">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">SGPA</h6>
                                <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">
                                    {{ $currentSgpa ?? '-' }}</h4>
                                <span class="trend-badge trend-flat">Current semester</span>
                            </div>
                            <div class="stat-icon-gradient" style="--g1:#0ea5e9; --g2:#38bdf8;">
                                <span class="material-symbols-outlined fs-5">history_edu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                    style="--accent:#10b981;">
                    <div class="card-body p-3 p-xl-4">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">Pass Credits</h6>
                                <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ $passCredits }}
                                </h4>
                                <span class="trend-badge trend-up">
                                    <span class="material-symbols-outlined" style="font-size:13px;">task_alt</span>
                                    Completed
                                </span>
                            </div>
                            <div class="stat-icon-gradient" style="--g1:#10b981; --g2:#34d399;">
                                <span class="material-symbols-outlined fs-5">task_alt</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 card-hover stat-card-premium overflow-hidden"
                    style="--accent:#ef4444;">
                    <div class="card-body p-3 p-xl-4">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <h6 class="text-secondary fw-semibold mb-1" style="font-size: 0.8rem;">F Grades</h6>
                                <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.025em;">{{ $fGrades }}
                                </h4>
                                <span class="trend-badge {{ $fGrades > 0 ? 'trend-down' : 'trend-flat' }}">
                                    {{ $fGrades > 0 ? 'Needs attention' : 'None' }}
                                </span>
                            </div>
                            <div class="stat-icon-gradient" style="--g1:#ef4444; --g2:#f87171;">
                                <span class="material-symbols-outlined fs-5">cancel</span>
                            </div>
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
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">badge</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Roll Number</h6>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">{{ $student->student_reg_no }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">date_range</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Current Semester</h6>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">
                                {{ $student->currentSemester?->name ?? '-' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">local_library</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Program</h6>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">
                                {{ Str::limit($student->program?->name ?? '-', 10) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">schedule</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Today's Classes</h6>
                            <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">{{ $todayClasses->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Snapshot -->
        <div class="mb-2">
            <span class="section-heading">Student Snapshot</span>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <a href="{{ route('student.fee-challans') }}" class="text-decoration-none">
                    <div class="snapshot-chip">
                        <div class="snapshot-icon bg-danger bg-opacity-10 text-danger"><span
                                class="material-symbols-outlined fs-5">account_balance_wallet</span></div>
                        <div>
                            <div class="fw-bold text-dark fs-5 lh-1">
                                @if ($upcomingFee)
                                    PKR
                                    {{ number_format($upcomingFee->amount - $upcomingFee->payments->sum('amount_paid'), 0) }}
                                @else
                                    None
                                @endif
                            </div>
                            <div class="text-secondary small fw-medium">Upcoming Fee</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-xl-3">
                <a href="{{ route('student.attendance') }}" class="text-decoration-none">
                    <div class="snapshot-chip">
                        <div class="snapshot-icon bg-success bg-opacity-10 text-success"><span
                                class="material-symbols-outlined fs-5">fact_check</span></div>
                        <div>
                            <div class="fw-bold text-dark fs-5 lh-1"  style="font-size: 0.8rem;">
                                {{ $totalAttendance > 0 ? $attendancePercent . '%' : '-' }}</div>
                            <div class="text-secondary small fw-medium">Attendance</div>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <!-- CGPA Trend + Attendance Breakdown -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-lg-8">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Term-wise CGPA</h6>
                            <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Your academic
                                progression</span>
                        </div>
                    </div>
                    <div class="mt-auto" style="height: 250px;">
                        @if ($gpaSummaries->isNotEmpty())
                            <canvas id="cgpaChart"></canvas>
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center text-muted">No GPA data
                                available yet.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-hover">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Attendance</h6>
                        <span class="text-secondary fw-medium" style="font-size: 0.8rem;">Overall attendance record</span>
                    </div>
                    @if ($totalAttendance > 0)
                        <div class="d-flex flex-column justify-content-center align-items-center mt-4 position-relative"
                            style="height: 180px;">
                            <canvas id="attendanceChart"></canvas>
                            <div class="position-absolute text-center"
                                style="top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                <h4 class="fw-bold text-dark mb-0" style="font-size: 1.5rem;">{{ $attendancePercent }}%
                                </h4>
                                <span class="text-secondary fw-bold" style="font-size: 0.75rem;">Total</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <ul class="list-unstyled mb-0" style="font-size: 0.85rem;">
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="d-flex align-items-center text-secondary fw-semibold"><span
                                            class="rounded-circle bg-success me-2"
                                            style="width:10px; height:10px;"></span> Present</span>
                                    <span class="fw-bold text-dark">{{ $attendancePercent }}%</span>
                                </li>
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="d-flex align-items-center text-secondary fw-semibold"><span
                                            class="rounded-circle bg-danger me-2" style="width:10px; height:10px;"></span>
                                        Absent</span>
                                    <span class="fw-bold text-dark">{{ $absentPercent }}%</span>
                                </li>
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="d-flex align-items-center text-secondary fw-semibold"><span
                                            class="rounded-circle bg-warning me-2"
                                            style="width:10px; height:10px;"></span> Leaves</span>
                                    <span class="fw-bold text-dark">{{ $leavePercent }}%</span>
                                </li>
                            </ul>
                        @else
                            <div class="d-flex align-items-center justify-content-center text-muted"
                                style="height: 180px;">No attendance records yet.</div>
                            <div class="mt-4">
                    @endif
                    <div class="text-center mt-3">
                        <a href="{{ route('student.attendance') }}"
                            class="text-primary text-decoration-none fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded"
                            style="font-size: 0.75rem;">View Full Report →</a>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- Today's Classes -->


    @endif

@section('scripts')
    @if ($student && $gpaSummaries->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // CGPA Chart
                const ctxCgpa = document.getElementById('cgpaChart');
                if (ctxCgpa) {
                    let gradientCgpa = ctxCgpa.getContext('2d').createLinearGradient(0, 0, 0, 250);
                    gradientCgpa.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
                    gradientCgpa.addColorStop(1, 'rgba(79, 70, 229, 0)');

                    new Chart(ctxCgpa, {
                        type: 'line',
                        data: {
                            labels: {!! json_encode($gpaSummaries->map(fn($s) => $s->semester->name)->values()) !!},
                            datasets: [{
                                label: 'CGPA',
                                data: {!! json_encode($gpaSummaries->map(fn($s) => $s->cgpa)->values()) !!},
                                borderColor: '#4f46e5',
                                backgroundColor: gradientCgpa,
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
                                    min: 0,
                                    max: 4,
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        borderDash: [5, 5],
                                        color: '#f1f5f9'
                                    },
                                    ticks: {
                                        stepSize: 0.5,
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

                // Attendance Chart
                const ctxAtt = document.getElementById('attendanceChart');
                if (ctxAtt && {{ $totalAttendance }} > 0) {
                    new Chart(ctxAtt, {
                        type: 'doughnut',
                        data: {
                            labels: ['Present', 'Absent', 'Leaves'],
                            datasets: [{
                                data: [{{ $attendancePercent }}, {{ $absentPercent }},
                                    {{ $leavePercent }}
                                ],
                                backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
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
            });
        </script>
    @endif
@endsection
@endsection
