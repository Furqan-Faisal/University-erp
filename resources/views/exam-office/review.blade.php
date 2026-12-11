@extends('layouts.app')
@section('title', 'Review Results')
@section('content')

            <h3>{{ $subjectOffering->subject->name }} — {{ $subjectOffering->section->name }}</h3>

            <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead><tr><th>#</th><th>Student</th><th>Final %</th><th>Grade</th></tr></thead>
                <tbody>
                    @foreach ($subjectOffering->enrollments as $en)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $en->student->first_name }} {{ $en->student->last_name }}</td>
                            <td>{{ $en->courseResult->final_percentage ?? '-' }}%</td>
                            <td>{{ $en->courseResult->grade->letter ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>

            <div class="d-flex gap-2 mt-4">
                <form method="POST" action="{{ route('exam-office.approve', $courseResultSubmission) }}"
                      onsubmit="return confirm('Approve? This locks the results permanently.');">
                    @csrf
                    <button class="btn btn-success">Approve &amp; Lock</button>
                </form>

                <form method="POST" action="{{ route('exam-office.reject', $courseResultSubmission) }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="remarks" class="form-control" placeholder="Reason for rejection" required>
                    <button class="btn btn-warning">Send Back</button>
                </form>
            </div>

@endsection