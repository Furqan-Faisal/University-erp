@extends('layouts.app')
@section('title', 'Exam Schedules')
@section('content')
    <h3>Final Exam Schedules</h3>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('schedules.index') }}" class="d-flex align-items-center gap-2">
        <label class="mb-0">Show</label>
        <select name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span>entries</span>
        @if($search)<input type="hidden" name="search" value="{{ $search }}">@endif
    </form>

    <form method="GET" action="{{ route('schedules.index') }}" class="d-flex gap-2">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by subject name...">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
        @if($search)<a href="{{ route('schedules.index', ['per_page' => $perPage]) }}" class="btn btn-sm btn-outline-danger">Clear</a>@endif
    </form>
</div>

    <div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead><tr><th>#</th><th>Subject</th><th>Section</th><th>Date</th><th>Time</th><th>Room</th><th>Invigilator(s)</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($offerings as $o)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $o->subject->name }}</td>
                    <td>{{ $o->section->name }}</td>
                    <td>{{ $o->examSchedule->exam_date ?? '-' }}</td>
                    <td>{{ $o->examSchedule ? $o->examSchedule->start_time . ' - ' . $o->examSchedule->end_time : '-' }}</td>
                    <td>{{ $o->examSchedule->room ?? '-' }}</td>

                    <td>
    @forelse ($o->examSchedule?->invigilators ?? [] as $inv)
        {{ $inv->first_name }} {{ $inv->last_name }}@if(!$loop->last), @endif
    @empty
        -
    @endforelse
</td>
                    <td>
                        <a href="{{ route('exam-office.schedules.edit', $o) }}" class="btn btn-sm btn-primary">
                            {{ $o->examSchedule ? 'Edit' : 'Set Schedule' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No subject offerings found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    {{ $offerings->links() }}
@endsection
