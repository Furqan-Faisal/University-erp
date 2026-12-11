@extends('layouts.app')
@section('title', 'Pending Approvals')
@section('content')

            <h3>Pending Result Approvals</h3>
            <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead><tr><th>Subject</th><th>Section</th><th>Teacher</th><th>Submitted</th><th>Action</th></tr></thead>
                <tbody>
                    @forelse ($submissions as $s)
                        <tr>
                            <td>{{ $s->subjectOffering->subject->name }}</td>
                            <td>{{ $s->subjectOffering->section->name }}</td>
                            <td>{{ $s->subjectOffering->teacher->employee->first_name }} {{ $s->subjectOffering->teacher->employee->last_name }}</td>
                            <td>{{ $s->submitted_at->format('d M Y, h:i A') }}</td>
                            <td><a href="{{ route('exam-office.review', $s) }}" class="btn btn-sm btn-primary">Review</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">Nothing pending.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $submissions->links() }}

@endsection
