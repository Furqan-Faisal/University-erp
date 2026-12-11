@extends('layouts.app')
@section('title', 'Preview Results')
@section('content')
    <h3>Preview — {{ $subjectOffering->subject->name }} ({{ $subjectOffering->section->name }})</h3>
    <p class="text-muted">Review every student's calculated result carefully before submitting. Once submitted, you will not be able to make changes.</p>

    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>#</th><th>Student</th><th>Reg No</th><th>Final Percentage</th><th>Grade</th></tr>
        </thead>
        <tbody>
            @forelse ($preview as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row['student']->first_name }} {{ $row['student']->last_name }}</td>
                    <td>{{ $row['student']->student_reg_no }}</td>
                    <td>{{ $row['percentage'] }}%</td>
                    <td>
                        @if ($row['grade'])
                            <span class="badge bg-primary">{{ $row['grade']->letter }}</span>
                        @else
                            <span class="badge bg-secondary">No matching grade</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No enrolled students found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div class="d-flex gap-2 mt-4">
        <form method="POST" action="{{ route('teacher.course.submit', $subjectOffering) }}"
              onsubmit="return confirm('This is final. Submit for approval now?');">
            @csrf
            <button class="btn btn-danger">Confirm &amp; Submit for Approval</button>
        </form>

        <a href="{{ route('teacher.course.show', $subjectOffering) }}" class="btn btn-secondary">
            Go Back &amp; Make Changes
        </a>
    </div>
@endsection