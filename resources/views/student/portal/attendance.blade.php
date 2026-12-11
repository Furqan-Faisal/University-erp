@extends('layouts.app')
@section('title', 'My Attendance')
@section('content')
    <h3>My Attendance</h3>

    @forelse ($summary as $row)
        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center"
                 style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#att-{{ $row['enrollment_id'] }}">
                <span class="fw-bold">{{ $row['subject'] }}</span>
                @if ($row['percentage'] !== null)
                    <span class="badge bg-{{ $row['percentage'] >= 75 ? 'success' : 'danger' }}">
                        {{ $row['present'] }}/{{ $row['total'] }} present ({{ $row['percentage'] }}%)
                    </span>
                @else
                    <span class="badge bg-secondary">No records yet</span>
                @endif
            </div>

            <div id="att-{{ $row['enrollment_id'] }}" class="collapse">
                <div class="card-body p-0">
                    @if ($row['records']->isNotEmpty())
                        <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr class="text-uppercase text-muted small" style="background-color: #f8f9fa;">
                                    <th class="ps-4">#</th>
                                    <th>Date</th>
                                    <th class="pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($row['records'] as $rec)
                                    <tr>
                                        <td class="ps-4">{{ $loop->iteration }}</td>
                                        <td>{{ $rec->date }}</td>
                                        <td class="pe-4">
                                            <span class="badge bg-{{ $rec->status === 'present' ? 'success' : ($rec->status === 'absent' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($rec->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
                    @else
                        <p class="text-muted text-center py-3 mb-0">No attendance records for this subject yet.</p>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">You are not enrolled in any subjects yet.</p>
    @endforelse
@endsection
