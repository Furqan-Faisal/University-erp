@extends('layouts.app')
@section('title', 'Program Curriculum')
@section('content')
    <div class="container mt-4">
        <h3>Program Curriculum (Subjects per Program)</h3>

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr><th>#</th><th>Program</th><th>Subjects Assigned</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $program->name }}</td>
                        <td>{{ $program->subjects->count() }}</td>
                        <td>
                            <a href="{{ route('program-subjects.edit', $program) }}" class="btn btn-sm btn-outline-primary">Manage Curriculum</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">No programs found.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $programs->links() }}
    </div>
@endsection
