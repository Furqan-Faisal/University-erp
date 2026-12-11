@extends('layouts.app')
@section('title', 'New Application')
@section('content')
    <div style="max-width: 600px;">
        <h3>Submit New Application</h3>
        <p class="text-muted small">If your complaint is against a specific teacher, HOD, or staff member, please mention their name clearly in the description below.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('student.applications.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="category">Category</label>
                <select name="category" id="category" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    @foreach (\App\Models\Application::categoryLabels() as $key => $label)
                        <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required maxlength="150" placeholder="e.g. Attendance not marked correctly">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="6" required maxlength="2000" placeholder="Describe your issue in detail. If this is against a specific person, mention their name here.">{{ old('description') }}</textarea>
            </div>

            <button class="btn btn-primary">Submit Application</button>
            <a href="{{ route('student.applications.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
