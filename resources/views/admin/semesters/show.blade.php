@extends('layouts.app')
@section('title', 'Semester Detail')
@section('content')
    <div class="container-fluid px-0">

        {{-- ===================== HEADER ===================== --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3 d-flex align-items-center justify-content-center"
                    style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined fs-3">calendar_month</span>
                </div>
                <div>
                    <h4 class="fw-bold mb-1 text-dark">{{ $semester->name }}</h4>
                    <span class="text-secondary fw-medium small">{{ $semester->program->name }} &middot;
                        {{ $semester->academicSession->name }}</span>
                </div>
            </div>
            <a href="{{ route('semesters.index') }}"
                class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm"
                style="font-size: 0.85rem;">
                <span class="material-symbols-outlined fs-6 me-1">arrow_back</span> Back to Semesters
            </a>
        </div>

        {{-- ===================== STAT CARDS ===================== --}}
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">tag</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Semester #</h6>
                            <h5 class="fw-bold text-dark mb-0">{{ $semester->semester_number ?? '-' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">menu_book</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Subject Offerings</h6>
                            <h5 class="fw-bold text-dark mb-0">{{ $offerings->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">groups</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Students (current)</h6>
                            <h5 class="fw-bold text-dark mb-0">{{ $students->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">how_to_reg</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Total Enrollments</h6>
                            <h5 class="fw-bold text-dark mb-0">{{ $totalEnrolled }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-xl-4 d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3"><span
                                class="material-symbols-outlined fs-4">payments</span></div>
                        <div>
                            <h6 class="text-secondary fw-semibold mb-0" style="font-size: 0.8rem;">Total Revenue</h6>
                            <h5 class="fw-bold text-dark mb-0">PKR {{ number_format($totalRevenue, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================== TABS ===================== --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <ul class="nav nav-pills gap-2 flex-wrap" id="semesterDetailTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-3 py-2 fw-semibold" id="offerings-tab"
                            data-bs-toggle="tab" data-bs-target="#offerings-pane" type="button" role="tab"
                            aria-controls="offerings-pane" aria-selected="true" style="font-size: 0.875rem;">
                            <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">menu_book</span>Subject
                            Offerings
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="students-tab" data-bs-toggle="tab"
                            data-bs-target="#students-pane" type="button" role="tab" aria-controls="students-pane"
                            aria-selected="false" style="font-size: 0.875rem;">
                            <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">groups</span>Students
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="timetable-tab" data-bs-toggle="tab"
                            data-bs-target="#timetable-pane" type="button" role="tab" aria-controls="timetable-pane"
                            aria-selected="false" style="font-size: 0.875rem;">
                            <span
                                class="material-symbols-outlined fs-6 me-1 align-text-bottom">calendar_month</span>Timetable
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-3 py-2 fw-semibold" id="results-tab" data-bs-toggle="tab"
                            data-bs-target="#results-pane" type="button" role="tab" aria-controls="results-pane"
                            aria-selected="false" style="font-size: 0.875rem;">
                            <span class="material-symbols-outlined fs-6 me-1 align-text-bottom">leaderboard</span>Results
                            Summary
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="semesterDetailTabContent">

                    {{-- ---------- Subject Offerings ---------- --}}
                    <div class="tab-pane fade show active" id="offerings-pane" role="tabpanel"
                        aria-labelledby="offerings-tab">
                        @if ($offerings->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Subject</th>
                                            <th>Section</th>
                                            <th>Teacher</th>
                                            <th>Enrolled</th>
                                            <th>Max Seats</th>
                                            <th>Result Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($offerings as $off)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-dark">{{ $off->subject->name }} <span
                                                        class="text-secondary fw-normal">({{ $off->subject->code }})</span>
                                                </td>
                                                <td>{{ $off->section->name }}</td>
                                                <td>{{ $off->teacher->employee->first_name }}
                                                    {{ $off->teacher->employee->last_name }}</td>
                                                <td>{{ $off->enrollments->count() }}</td>
                                                <td>{{ $off->max_seats ?? '-' }}</td>
                                                <td>
                                                    @php $status = $off->courseResultSubmission?->status; @endphp
                                                    <span
                                                        class="badge rounded-pill bg-{{ $status === 'approved' ? 'success' : ($status ? 'warning text-dark' : 'secondary') }} bg-opacity-{{ $status ? '100' : '75' }} px-3 py-2 fw-semibold"
                                                        style="font-size: 0.72rem;">
                                                        {{ $status ? ucfirst($status) : 'Not submitted' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('subject-offerings.edit', $off) }}"
                                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary fw-medium mb-0 text-center py-4">No subjects have been offered for
                                this semester yet.</p>
                        @endif
                    </div>

                    {{-- ---------- Students ---------- --}}
                    <div class="tab-pane fade" id="students-pane" role="tabpanel" aria-labelledby="students-tab">
                        @if ($students->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Reg No</th>
                                            <th>Name</th>
                                            <th>Program</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $s)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-dark">{{ $s->student_reg_no }}</td>
                                                <td>{{ $s->first_name }} {{ $s->last_name }}</td>
                                                <td>{{ $s->program?->name ?? '-' }}</td>
                                                <td><span
                                                        class="badge rounded-pill bg-{{ $s->status === 'active' ? 'success' : 'secondary' }} px-3 py-2 fw-semibold"
                                                        style="font-size: 0.72rem;">{{ ucfirst($s->status) }}</span></td>
                                                <td>
                                                    <a href="{{ route('students.edit', $s) }}"
                                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary fw-medium mb-0 text-center py-4">No students are currently placed in
                                this semester.</p>
                        @endif
                    </div>

                    {{-- ---------- Timetable ---------- --}}
                    <div class="tab-pane fade" id="timetable-pane" role="tabpanel" aria-labelledby="timetable-tab">
                        @if ($timetableRows->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Day</th>
                                            <th>Time</th>
                                            <th>Subject</th>
                                            <th>Section</th>
                                            <th>Teacher</th>
                                            <th>Room</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($timetableRows as $t)
                                            <tr>
                                                <td class="fw-semibold text-dark">{{ $t->day_of_week }}</td>
                                                <td>{{ $t->start_time }} - {{ $t->end_time }}</td>
                                                <td>{{ $t->subject }}</td>
                                                <td>{{ $t->section }}</td>
                                                <td>{{ $t->teacher }}</td>
                                                <td>{{ $t->room ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary fw-medium mb-0 text-center py-4">No timetable entries for this
                                semester yet.</p>
                        @endif
                    </div>

                    {{-- ---------- Results Summary ---------- --}}
                    <div class="tab-pane fade" id="results-pane" role="tabpanel" aria-labelledby="results-tab">
                        @if ($academicSummaries->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Reg No</th>
                                            <th>Student</th>
                                            <th>SGPA</th>
                                            <th>CGPA</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($academicSummaries as $summary)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-dark">
                                                    {{ $summary->student?->student_reg_no ?? '-' }}</td>
                                                <td>{{ $summary->student?->first_name }}
                                                    {{ $summary->student?->last_name }}</td>
                                                <td>{{ $summary->sgpa ?? '-' }}</td>
                                                <td>{{ $summary->cgpa ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-secondary fw-medium mb-0 text-center py-4">No GPA summaries recorded for this
                                semester yet.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
