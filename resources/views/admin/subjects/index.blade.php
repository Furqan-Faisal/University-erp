@extends('layouts.app')
@section('title', 'Subjects')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Subjects</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('subjects.export', request()->query()) }}" class="btn btn-outline-danger btn-sm"
                    target="_blank">
                    <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                    Download PDF
                </a>
                <a href="{{ route('subjects.create') }}" class="btn btn-primary btn-sm">+ Add Subject</a>
            </div>
        </div>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('subjects.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('subjects.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by name or code...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('subjects.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>#</th><th>Code</th><th>Name</th><th>Credit Hours</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($subjects as $subj)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subj->code }}</td>
                        <td>{{ $subj->name }}</td>
                        <td>{{ $subj->credit_hours ?? '-' }}</td>
                        <td>
                            <a href="{{ route('subjects.edit', $subj) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('subjects.destroy', $subj) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $subjects->links() }}
    </div>
@endsection
