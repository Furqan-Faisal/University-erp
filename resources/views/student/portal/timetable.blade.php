@extends('layouts.app')
@section('title', 'My Timetable')
@section('content')
    <h3>My Timetable</h3>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>Day</th><th>Time</th><th>Subject</th><th>Section</th><th>Room</th></tr></thead>
        <tbody>
            @forelse ($timetables as $t)
                <tr>
                    <td>{{ $t->day_of_week }}</td>
                    <td>{{ $t->start_time }} - {{ $t->end_time }}</td>
                    <td>{{ $t->subjectOffering->subject->name }}</td>
                    <td>{{ $t->subjectOffering->section->name }}</td>
                    <td>{{ $t->room ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No timetable entries found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection