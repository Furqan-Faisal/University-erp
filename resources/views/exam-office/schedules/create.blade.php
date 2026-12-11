@extends('layouts.app')
@section('title', 'Create Exam Schedule')
@section('content')

    <h3>{{ $subjectOffering->subject->name }} — {{ $subjectOffering->section->name }}</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('exam-office.exam-schedules.store', $subjectOffering) }}" class="bg-white p-4 border rounded">
        @csrf

        <div class="mb-3">
            <label class="form-label">Exam Date</label>
            <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date') }}" required>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
            </div>
            <div class="col-12 col-md-6 mb-3">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Room</label>
            <input type="text" name="room" class="form-control" value="{{ old('room') }}" placeholder="e.g. Room 204">
        </div>

        <div class="mb-3">
            <label class="form-label">Invigilators</label>
            <div class="border rounded p-2" style="max-height:200px; overflow-y:auto;">
                @foreach ($employees as $employee)
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="invigilators[]" value="{{ $employee->id }}"
                               id="inv-{{ $employee->id }}" {{ in_array($employee->id, old('invigilators', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="inv-{{ $employee->id }}">
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <button class="btn btn-primary">Save as Draft</button>
        <a href="{{ route('exam-office.exam-schedules.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

@endsection
