@extends('layouts.app')
@section('title', 'Manage Curriculum')
@section('content')
    <div class="container mt-4" style="max-width: 600px;">
        <h3>Manage Curriculum — {{ $program->name }}</h3>

        <form method="POST" action="{{ route('program-subjects.update', $program) }}">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-body">
                    @forelse ($allSubjects as $subject)
                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                name="subject_ids[]"
                                value="{{ $subject->id }}"
                                class="form-check-input"
                                id="subject_{{ $subject->id }}"
                                {{ in_array($subject->id, $assignedSubjectIds) ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="subject_{{ $subject->id }}">
                                {{ $subject->name }} ({{ $subject->code }})
                            </label>
                        </div>
                    @empty
                        <p class="text-muted">No subjects available. Add subjects first.</p>
                    @endforelse
                </div>
            </div>

            <button class="btn btn-primary mt-3">Save Curriculum</button>
            <a href="{{ route('program-subjects.index') }}" class="btn btn-secondary mt-3">Cancel</a>
        </form>
    </div>
@endsection