@extends('layouts.app')
@section('title', 'My Enrollments')
@section('content')
    <h3>My Enrollments</h3>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Subject</th><th>Section</th><th>Teacher</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($enrollments as $en)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $en->subjectOffering->subject->name }}</td>
                    <td>{{ $en->subjectOffering->section->name }}</td>
                    <td>{{ $en->subjectOffering->teacher->employee->first_name }} {{ $en->subjectOffering->teacher->employee->last_name }}</td>
                    <td>
    <a href="{{ route('student.enrollments.show', $en) }}" class="btn btn-sm btn-outline-primary">
        <span class="material-symbols-outlined align-middle" style="font-size:16px;">visibility</span> View
    </a>
</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">You are not enrolled in any subjects yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
