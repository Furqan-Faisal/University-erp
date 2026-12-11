@extends('layouts.app')
@section('title', 'Subject Detail')
@section('content')

    {{-- ===================== HEADER ===================== --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined fs-3">menu_book</span>
            </div>
            <div>
                <h4 class="fw-bold mb-1 text-dark">{{ $enrollment->subjectOffering->subject->name }}</h4>
                <span class="text-secondary fw-medium small">{{ $enrollment->subjectOffering->subject->code }} &middot; Section {{ $enrollment->subjectOffering->section->name }}</span>
            </div>
        </div>
        <a href="{{ route('student.enrollments') }}" class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm" style="font-size: 0.85rem;">
            <span class="material-symbols-outlined fs-6 me-1">arrow_back</span> Back to Enrollments
        </a>
    </div>

    {{-- ===================== STAT CARDS ===================== --}}
    @php
        $attColor = 'secondary';
        if ($attendancePercentage !== null) {
            $attColor = $attendancePercentage >= 75 ? 'success' : ($attendancePercentage >= 50 ? 'warning' : 'danger');
        }
    @endphp
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
        <div class="col">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3"><span class="material-symbols-outlined fs-4">person</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Teacher</h6>
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">{{ $enrollment->subjectOffering->teacher->employee->first_name }} {{ $enrollment->subjectOffering->teacher->employee->last_name }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-{{ $attColor }} bg-opacity-10 text-{{ $attColor }} rounded-3 p-2 me-3"><span class="material-symbols-outlined fs-4">event_available</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Attendance</h6>
                        <h5 class="fw-bold text-dark mb-0" style="font-size: 1rem;">
                            @if ($attendancePercentage !== null)
                                {{ $attendancePresent }}/{{ $attendanceTotal }} <span class="text-secondary fw-normal">({{ $attendancePercentage }}%)</span>
                            @else
                                No records yet
                            @endif
                        </h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                    <div class="bg-{{ $isApproved ? 'success' : 'warning' }} bg-opacity-10 text-{{ $isApproved ? 'success' : 'warning' }} rounded-3 p-2 me-3"><span class="material-symbols-outlined fs-4">grading</span></div>
                    <div>
                        <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Result Status</h6>
                        <div>
                            @if ($isApproved)
                                <span class="badge rounded-pill bg-success px-3 py-2 fw-semibold" style="font-size: 0.72rem;">Official — {{ $enrollment->courseResult->grade->letter ?? '-' }}</span>
                            @else
                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2 fw-semibold" style="font-size: 0.72rem;">Unofficial / Pending</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== TABS ===================== --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <ul class="nav nav-pills gap-2 flex-wrap" id="subjectDetailTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-2 fw-semibold" id="timetable-tab" data-bs-toggle="tab"
                            data-bs-target="#timetable-pane" type="button" role="tab"
                            aria-controls="timetable-pane" aria-selected="true" style="font-size: 0.875rem;">
                        <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">calendar_month</span>Timetable
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="result-tab" data-bs-toggle="tab"
                            data-bs-target="#result-pane" type="button" role="tab"
                            aria-controls="result-pane" aria-selected="false" style="font-size: 0.875rem;">
                        <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">bar_chart</span>Result Breakdown
                        @if (!$isApproved)
                            <span class="badge rounded-pill bg-warning text-dark ms-1" style="font-size: 0.65rem;">Unofficial</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="attendance-tab" data-bs-toggle="tab"
                            data-bs-target="#attendance-pane" type="button" role="tab"
                            aria-controls="attendance-pane" aria-selected="false" style="font-size: 0.875rem;">
                        <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">history</span>Attendance History
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="subjectDetailTabContent">

                {{-- ---------- Timetable ---------- --}}
                <div class="tab-pane fade show active" id="timetable-pane" role="tabpanel" aria-labelledby="timetable-tab">
                    @if ($enrollment->subjectOffering->timetables->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Day</th><th>Time</th><th>Room</th></tr></thead>
                                <tbody>
                                    @foreach ($enrollment->subjectOffering->timetables as $t)
                                        <tr>
                                            <td class="fw-semibold text-dark">{{ $t->day_of_week }}</td>
                                            <td>{{ $t->start_time }} - {{ $t->end_time }}</td>
                                            <td>{{ $t->room ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-secondary fw-medium mb-0 text-center py-4">No timetable set for this subject yet.</p>
                    @endif
                </div>

                {{-- ---------- Result Breakdown ---------- --}}
                <div class="tab-pane fade" id="result-pane" role="tabpanel" aria-labelledby="result-tab">
                    @if ($breakdown->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr><th>Assessment Type</th><th>Weightage</th><th>Marks Obtained</th><th>Total Marks</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($breakdown as $b)
                                        <tr>
                                            <td class="fw-semibold text-dark">{{ $b['type_name'] }}</td>
                                            <td>{{ $b['weightage'] }}%</td>
                                            <td>{{ $b['obtained'] }}</td>
                                            <td>{{ $b['possible'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($isApproved)
                            <div class="d-flex gap-3 flex-wrap mt-4">
                                <div class="bg-primary bg-opacity-10 rounded-3 px-3 py-2">
                                    <span class="text-secondary fw-semibold" style="font-size: 0.75rem;">Final Percentage</span>
                                    <div class="fw-bold text-dark">{{ $enrollment->courseResult->final_percentage }}%</div>
                                </div>
                                <div class="bg-success bg-opacity-10 rounded-3 px-3 py-2">
                                    <span class="text-secondary fw-semibold" style="font-size: 0.75rem;">Grade</span>
                                    <div class="fw-bold text-dark">{{ $enrollment->courseResult->grade->letter ?? '-' }}</div>
                                </div>
                            </div>
                        @endif
                    @else
                        <p class="text-secondary fw-medium mb-0 text-center py-4">No grading policy or marks entered yet.</p>
                    @endif
                </div>

                {{-- ---------- Attendance History ---------- --}}
                <div class="tab-pane fade" id="attendance-pane" role="tabpanel" aria-labelledby="attendance-tab">
                    @if ($enrollment->attendance->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>#</th><th>Date</th><th>Status</th></tr></thead>
                                <tbody>
                                    @foreach ($enrollment->attendance->sortByDesc('date') as $rec)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="fw-semibold text-dark">{{ $rec->date }}</td>
                                            <td>
                                                <span class="badge rounded-pill bg-{{ $rec->status === 'present' ? 'success' : ($rec->status === 'absent' ? 'danger' : 'warning') }} px-3 py-2 fw-semibold" style="font-size: 0.72rem;">
                                                    {{ ucfirst($rec->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-secondary fw-medium mb-0 text-center py-4">No attendance records yet.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Agar page ?tab=result (ya ?tab=attendance / ?tab=timetable) ke sath
        // open hui hai (e.g. results page se link click karke aaye hain),
        // to us specific tab ko automatically active kar do.
        document.addEventListener('DOMContentLoaded', function () {
            const requestedTab = new URLSearchParams(window.location.search).get('tab');
            if (!requestedTab) return;

            const triggerEl = document.getElementById(requestedTab + '-tab');
            if (triggerEl) {
                new bootstrap.Tab(triggerEl).show();
            }
        });
    </script>
@endsection
