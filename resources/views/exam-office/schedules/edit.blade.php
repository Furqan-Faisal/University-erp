@extends('layouts.app')
@section('title', 'Set Exam Schedule')
@section('content')
    <div style="max-width: 500px;">
        <h3>Exam Schedule — {{ $subjectOffering->subject->name }} ({{ $subjectOffering->section->name }})</h3>

        <form method="POST" action="{{ route('exam-office.schedules.update', $subjectOffering) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Exam Date</label>
                <input type="date" name="exam_date" class="form-control @error('exam_date') is-invalid @enderror" value="{{ old('exam_date', $schedule->exam_date ?? '') }}">
                @error('exam_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', $schedule->start_time ?? '') }}">
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" value="{{ old('end_time', $schedule->end_time ?? '') }}">
                    @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Room</label>
                <input type="text" name="room" class="form-control @error('room') is-invalid @enderror" value="{{ old('room', $schedule->room ?? '') }}">
                @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
    <label class="form-label" for="invigilator_ids">Invigilator(s)</label>
    <select name="invigilator_ids[]" id="invigilator_ids" class="form-select" multiple size="5">
        @foreach ($employees as $emp)
            <option value="{{ $emp->id }}" {{ in_array($emp->id, old('invigilator_ids', $selectedInvigilators)) ? 'selected' : '' }}>
                {{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->designation ?? 'Staff' }})
            </option>
        @endforeach
    </select>
    <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</small>
</div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('exam-office.schedules.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
