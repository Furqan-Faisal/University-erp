@extends('layouts.app')
@section('title', 'Mark Attendance')
@section('content')
    <div class="container mt-4" style="max-width: 700px;">
        <h3>Mark Attendance — {{ $subjectOffering->subject->name }} ({{ $subjectOffering->section->name }})</h3>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <form method="GET" action="{{ route('teacher.attendance.create', $subjectOffering) }}" class="mb-3">
            <div class="row">
                <div class="col-auto">
                    <input type="date" name="date" value="{{ $date }}" class="form-control">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-secondary">Load Date</button>
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route('teacher.attendance.store', $subjectOffering) }}">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead>
                    <tr><th>#</th><th>Student</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $en)
                        @php
                            $currentStatus = $existing->get($en->id)?->status ?? 'present';
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $en->student->first_name }} {{ $en->student->last_name }} ({{ $en->student->student_reg_no }})</td>
                            <td>
                               <select name="status[{{ $en->id }}]" class="form-select form-select-sm" aria-label="Attendance status for {{ $en->student->first_name }} {{ $en->student->last_name }}">
                                    <option value="present" {{ $currentStatus == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ $currentStatus == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="late" {{ $currentStatus == 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="leave" {{ $currentStatus == 'leave' ? 'selected' : '' }}>Leave</option>
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No students enrolled in this class.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            @if ($enrollments->isNotEmpty())
                <button class="btn btn-primary">Save Attendance</button>
            @endif
        </form>
    </div>
@endsection
