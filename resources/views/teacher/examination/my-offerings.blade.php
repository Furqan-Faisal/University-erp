@extends('layouts.app')
@section('title', 'My Courses')
@section('content')

            <h3>My Courses — Exams &amp; Results</h3>

            <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead>
                    <tr><th>#</th><th>Subject</th><th>Section</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse ($offerings as $off)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $off->subject->name }}</td>
                            <td>{{ $off->section->name }}</td>
                            <td>
                                @php $status = $off->courseResultSubmission->status ?? 'draft'; @endphp
                                <span class="badge bg-{{ $status === 'approved' ? 'success' : ($status === 'submitted' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('teacher.course.show', $off) }}" class="btn btn-sm btn-primary">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No classes assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
       
    
@endsection