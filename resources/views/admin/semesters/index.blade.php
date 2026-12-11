@extends('layouts.app')
@section('title', 'Semesters')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Semesters</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('semesters.export', request()->query()) }}" class="btn btn-outline-danger btn-sm"
                    target="_blank">
                    <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                    Download PDF
                </a>
                <a href="{{ route('semesters.create') }}" class="btn btn-primary btn-sm">+ Add Semester</a>
            </div>
        </div>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('semesters.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('semesters.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by program name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('semesters.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
          <thead>
    <tr><th>#</th><th>Name</th><th>Semester #</th><th>Program</th><th>Academic Session</th><th>Actions</th></tr>
</thead>
            <tbody>
                @forelse ($semesters as $sem)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $sem->name }}</td>
                        <td>{{ $sem->semester_number ?? '-' }}</td>
                        <td>{{ $sem->program->name }}</td>
                        <td>{{ $sem->academicSession->name }}</td>
                        <td>
                            <a href="{{ route('semesters.show', $sem) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('semesters.edit', $sem) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('semesters.destroy', $sem) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure want to delete this?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No semester found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $semesters->links() }}
    </div>
@endsection
