@extends('layouts.app')
@section('title', 'Edit Timetable Slot')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Edit Timetable Slot</h3>

        <form method="POST" action="{{ route('timetables.update', $timetable) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="subject_offering_id">Subject Offering</label>
                <select name="subject_offering_id" id="subject_offering_id" class="form-select @error('subject_offering_id') is-invalid @enderror">
                    @foreach ($offerings as $o)
                        <option value="{{ $o->id }}" {{ old('subject_offering_id', $timetable->subject_offering_id) == $o->id ? 'selected' : '' }}>{{ $o->subject->name }} — {{ $o->section->name }}</option>
                    @endforeach
                </select>
                @error('subject_offering_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="day_of_week">Day of Week</label>
                <select name="day_of_week" id="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror">
                    @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                        <option value="{{ $day }}" {{ old('day_of_week', $timetable->day_of_week) == $day ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
                @error('day_of_week')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', $timetable->start_time) }}">
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $timetable->end_time) }}">
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Room</label>
                <input type="text" name="room" class="form-control @error('room') is-invalid @enderror" value="{{ old('room', $timetable->room) }}">
                @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('timetables.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection