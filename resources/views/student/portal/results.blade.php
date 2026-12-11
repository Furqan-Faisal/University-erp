@extends('layouts.app')
@section('title', 'My Results')
@section('content')
    <h3>My Results</h3>



    {{-- Unofficial / Pending Results --}}
    @if ($pendingCourses->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Unofficial Results</strong> — these marks have not been officially approved yet. If you notice an error, please contact your teacher before the result is finalized.
        </div>

        @foreach ($pendingCourses as $en)
            <div class="card bg-white mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">{{ $en->subjectOffering->subject->name }} <span class="badge bg-secondary">Unofficial</span></h6>
                    <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead>
                            <tr><th>Assessment Type</th><th>Weightage</th><th>Marks Obtained</th><th>Total Marks</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($en->breakdown as $b)
                                <tr>
                                    <td>{{ $b['type_name'] }}</td>
                                    <td>{{ $b['weightage'] }}%</td>
                                    <td>{{ $b['obtained'] }}</td>
                                    <td>{{ $b['possible'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No grading policy set yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- Official, Approved Semester Results --}}
    <h5 class="mt-4 mb-3">Official Results</h5>
    <p class="text-muted small mb-3">Click on a subject to see its quiz, mid, final and assignment/project marks.</p>

    @forelse ($bySemester as $sem)
        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
                 style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#sem-{{ $sem['semester']->id }}">
                <span class="fw-bold">Term: {{ $sem['semester']->name }}</span>
                <span>
                    SGPA: {{ $sem['sgpa'] ?? '-' }} &nbsp;|&nbsp; CGPA: {{ $sem['cgpa'] ?? '-' }} &nbsp;|&nbsp; {{ $sem['percentage'] }}%
                </span>
            </div>

     <div id="sem-{{ $sem['semester']->id }}" class="collapse">
                <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0">
                <thead>
                <tr class="text-uppercase text-muted small" style="background-color: #f8f9fa;">
                    <th class="ps-4">SR#</th>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Credit Hrs</th>
                    <th>Total Marks</th>
                    <th>Obtained Marks</th>
                    <th class="pe-4">Grade</th>
                </tr>
                </thead>
                 <tbody>
                @foreach ($sem['rows'] as $en)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>{{ $en->subjectOffering->subject->code }}</td>
                        <td>
                            <a href="{{ route('student.enrollments.show', $en) }}?tab=result" class="fw-semibold text-decoration-none">
                                {{ $en->subjectOffering->subject->name }}
                            </a>
                        </td>
                        <td>{{ number_format($en->subjectOffering->subject->credit_hours ?? 0, 2) }}</td>
                        <td>100</td>
                        <td>{{ number_format($en->courseResult->final_percentage, 2) }}</td>
                        <td class="pe-4">
                            @if ($en->courseResult->grade)
                                <span class="badge bg-primary">{{ $en->courseResult->grade->letter }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold border-top">
                    <td colspan="3" class="text-end ps-4">Total</td>
                    <td>{{ number_format($sem['rows']->sum(fn($en) => $en->subjectOffering->subject->credit_hours ?? 0), 2) }}</td>
                    <td>{{ $sem['rows']->count() * 100 }}</td>
                    <td>{{ number_format($sem['rows']->sum(fn($en) => $en->courseResult->final_percentage ?? 0), 2) }}</td>
                    <td class="pe-4"></td>
                </tr>
            </tfoot>
        </table>
        </div>

        <div class="p-3">
            <a href="{{ route('student.results.semester.download', $sem['semester']) }}" class="btn btn-sm btn-outline-primary">
                <span class="material-symbols-outlined align-middle" style="font-size:16px;">download</span> Download Result (PDF)
            </a>
        </div>
    </div>
</div>
        </div>
    @empty
        <p class="text-muted">No approved results available yet.</p>
    @endforelse
@endsection

@section('scripts')
    @if ($gpaSummaries->isNotEmpty())
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
        <script>
            new Chart(document.getElementById('gpaChart'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($gpaSummaries->map(fn($s) => $s->semester->name)->values()) !!},
                    datasets: [
                        { label: 'SGPA', data: {!! json_encode($gpaSummaries->map(fn($s) => $s->sgpa)->values()) !!}, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,0.1)', tension: 0.3, fill: true },
                        { label: 'CGPA', data: {!! json_encode($gpaSummaries->map(fn($s) => $s->cgpa)->values()) !!}, borderColor: '#198754', backgroundColor: 'rgba(25,135,84,0.1)', tension: 0.3, fill: true },
                    ],
                },
                options: { scales: { y: { min: 0, max: 4, ticks: { stepSize: 0.5 } } } },
            });
        </script>
    @endif
@endsection
