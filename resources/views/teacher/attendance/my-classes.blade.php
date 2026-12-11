@extends('layouts.app')
@section('title', 'My Classes')
@section('content')
    <div class="container mt-4">
        <h3>My Classes</h3>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>#</th><th>Subject</th><th>Section</th><th>Semester</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse ($offerings as $o)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $o->subject->name }}</td>
                        <td>{{ $o->section->name }}</td>
                        <td>{{ $o->semester->name }}</td>
                        <td>
                            <a href="{{ route('teacher.attendance.create', $o) }}" class="btn btn-sm btn-primary">Mark Attendance</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No classes assigned to you yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection