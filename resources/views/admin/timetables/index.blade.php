@extends('layouts.app')
@section('title', 'Timetables')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Timetables</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('timetables.export', request()->query()) }}" class="btn btn-outline-danger btn-sm"
                    target="_blank">
                    <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                    Download PDF
                </a>
                <a href="{{ route('timetables.create') }}" class="btn btn-primary btn-sm">+ Add Slot</a>
            </div>
        </div>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('timetables.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('timetables.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by subject name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('timetables.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>#</th><th>Subject</th><th>Section</th><th>Day</th><th>Time</th><th>Room</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($timetables as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->subjectOffering->subject->name }}</td>
                        <td>{{ $t->subjectOffering->section->name }}</td>
                        <td>{{ $t->day_of_week }}</td>
                        <td>{{ $t->start_time }} - {{ $t->end_time }}</td>
                        <td>{{ $t->room ?? '-' }}</td>
                        <td>
                            <a href="{{ route('timetables.edit', $t) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('timetables.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $timetables->links() }}
    </div>
@endsection
