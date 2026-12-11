@extends('layouts.app')
@section('title', 'Edit Academic Session')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h3>Edit Academic Session</h3>
        <form method="POST" action="{{ route('academic-sessions.update', $session) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $session->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" id="start_date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $session->start_date) }}">
                @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" id="end_date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $session->end_date) }}">
                @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('academic-sessions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');

        if (startInput && startInput._flatpickr && endInput && endInput._flatpickr) {
            startInput._flatpickr.config.onChange.push(function (selectedDates) {
                if (selectedDates[0]) {
                    endInput._flatpickr.set('minDate', selectedDates[0]);
                }
            });
        }
    });
</script>
@endsection
