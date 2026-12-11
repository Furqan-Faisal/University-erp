@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Students</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('students.export', request()->query()) }}" class="btn btn-outline-danger btn-sm"
                    target="_blank">
                    <span class="material-symbols-outlined align-middle" style="font-size:16px;">picture_as_pdf</span>
                    Download PDF
                </a>
                <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">+ Add Student</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <form method="GET" action="{{ route('students.index') }}" class="d-flex align-items-center gap-2">
                <label class="mb-0">Show</label>
                <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                    <option value="30" {{ $perPage == 30 ? 'selected' : '' }}>30</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span>entries</span>
                @if ($search)
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
            </form>

            <form method="GET" action="{{ route('students.index') }}" class="d-flex gap-2">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                    placeholder="Search by name or reg no...">
                <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
                @if ($search)
                    <a href="{{ route('students.index', ['per_page' => $perPage]) }}"
                        class="btn btn-sm btn-outline-danger">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Program</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->student_reg_no }}</td>
                        <td>{{ $s->first_name }} {{ $s->last_name }}</td>
                        <td>{{ $s->program?->name ?? '-' }}</td>
                        <td>{{ $s->currentSemester?->name ?? '-' }}</td>
                        <td><span
                                class="badge bg-{{ $s->status === 'active' ? 'success' : 'secondary' }}">{{ $s->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('students.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('students.destroy', $s) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $students->links() }}
    </div>
@endsection
