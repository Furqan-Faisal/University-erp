@extends('layouts.app')
@section('title', 'Enter Results')
@section('content')
   
            <h3>Enter Results — {{ $exam->subjectOffering->subject->name }} ({{ $exam->examType->name }})</h3>
            <p class="text-muted">Total Marks: {{ $exam->total_marks }}</p>

            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if ($locked)
                <div class="alert alert-warning">
                    This course's results have been submitted — marks can no longer be edited here.
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.course.exams.results.store', [$subjectOffering, $exam]) }}">
                @csrf

                <div class="table-responsive">
                <table class="table table-bordered bg-white">
                    <thead>
                        <tr><th>#</th><th>Student</th><th>Marks Obtained</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $en)
                            @php $currentResult = $existing->get($en->id); @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $en->student->first_name }} {{ $en->student->last_name }} ({{ $en->student->student_reg_no }})</td>
                                <td>
                                    <input
                                        type="number"
                                        step="0.01"
                                        name="marks[{{ $en->id }}]"
                                        class="form-control form-control-sm"
                                        style="width: 100px;"
                                        min="0"
                                        max="{{ $exam->total_marks }}"
                                        value="{{ old('marks.' . $en->id, $currentResult->marks_obtained ?? '') }}"
                                        @disabled($locked)
                                    >
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">No students enrolled in this class.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>

                @if ($enrollments->isNotEmpty() && !$locked)
                    <button class="btn btn-primary">Save Results</button>
                @endif
            </form>

            <a href="{{ route('teacher.course.show', $subjectOffering) }}" class="btn btn-sm btn-secondary mt-3">
                Back to Course
            </a>
       
   
@endsection