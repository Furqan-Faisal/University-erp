@extends('layouts.app')
@section('title', 'Manage Course')
@section('content')

            <h3>{{ $subjectOffering->subject->name }} — {{ $subjectOffering->section->name }}</h3>

            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            @php $locked = $submission && $submission->status !== 'draft'; @endphp

            @if ($submission)
                <div class="alert alert-{{ $submission->status === 'approved' ? 'success' : 'warning' }}">
                    Status: <strong>{{ ucfirst($submission->status) }}</strong>
                    @if ($submission->status === 'approved')
                        — locked permanently, approved {{ $submission->approved_at->format('d M Y') }}.
                    @elseif ($submission->status === 'submitted')
                        — waiting for Exam Controller's approval.
                    @endif
                    @if ($submission->remarks)
                        <div class="mt-1"><em>Remarks: {{ $submission->remarks }}</em></div>
                    @endif
                </div>
            @endif

            {{-- Custom Exam Type Creation --}}
            @unless ($locked)
                <h5 class="mt-4">Add a Custom Exam Type</h5>
                <p class="text-muted small">Only visible to you, for this course. Skip this if the global types (Quiz, Assignment, etc.) are enough.</p>
                <form method="POST" action="{{ route('teacher.course.exam-types.store', $subjectOffering) }}" class="row g-2 mb-4">
                    @csrf
                    <div class="col-auto">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Lab Work" required maxlength="50">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-sm btn-outline-primary">Add Type</button>
                    </div>
                </form>
            @endunless

            {{-- Grading Policy --}}
            <h5 class="mt-4">Grading Policy</h5>
            <form method="POST" action="{{ route('teacher.course.weightage', $subjectOffering) }}">
                @csrf @method('PUT')
                <div class="table-responsive">
                <table class="table table-bordered bg-white" style="max-width:500px;">
                    <thead><tr><th>Exam Type</th><th>Weightage %</th></tr></thead>
                    <tbody>
                        @foreach ($examTypes as $type)
                            <tr>
                                <td>
                                    {{ $type->name }}
                                    @unless ($type->is_global)
                                        <span class="badge bg-info text-dark">Custom</span>
                                    @endunless
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="100" style="width:100px"
                                        name="weightages[{{ $type->id }}]" class="form-control form-control-sm"
                                        value="{{ old('weightages.' . $type->id, $weightages[$type->id] ?? '') }}"
                                        @disabled($locked)>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                @unless ($locked)
                    <button class="btn btn-primary btn-sm">Save Policy</button>
                @endunless
            </form>

            {{-- Exams per type --}}
            <h5 class="mt-4">Exams</h5>
            @unless ($locked)
                <form method="POST" action="{{ route('teacher.course.exams.store', $subjectOffering) }}" class="row g-2 mb-3">
                    @csrf
                    <div class="col-auto">
                        <select name="exam_type_id" class="form-select form-select-sm" required aria-label="Select exam type">
                            <option value="">Exam Type</option>
                            @foreach ($examTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}{{ $type->is_global ? '' : ' (Custom)' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <input type="date" name="exam_date" class="form-control form-control-sm">
                    </div>
                    <div class="col-auto">
                        <input type="number" name="total_marks" class="form-control form-control-sm" placeholder="Total Marks" required min="1">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-sm btn-success">Add Exam</button>
                    </div>
                </form>
            @endunless

            @foreach ($examTypes as $type)
                @if (($exams[$type->id] ?? collect())->isNotEmpty())
                    <h6>{{ $type->name }}</h6>
                    <div class="table-responsive">
                    <table class="table table-sm table-bordered bg-white mb-3">
                        <thead><tr><th>Date</th><th>Total Marks</th><th>Action</th></tr></thead>
                        <tbody>
                            @foreach ($exams[$type->id] as $exam)
                                <tr>
                                    <td>{{ $exam->exam_date ?? '-' }}</td>
                                    <td>{{ $exam->total_marks }}</td>
                                    <td>
                                        <a href="{{ route('teacher.course.exams.results', [$subjectOffering, $exam]) }}" class="btn btn-sm btn-primary">Enter Marks</a>
                                        @unless ($locked)
                                            <form action="{{ route('teacher.course.exams.destroy', [$subjectOffering, $exam]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this exam?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                @endif
            @endforeach

            @unless ($locked)
            <a href="{{ route('teacher.course.preview', $subjectOffering) }}" class="btn btn-danger mt-4">
                Preview &amp; Submit Results
            </a>
        @endunless


@endsection
