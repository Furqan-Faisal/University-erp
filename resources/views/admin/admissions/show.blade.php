@extends('layouts.app')
@section('title', 'Application — ' . $application->reference_number)
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Application {{ $application->reference_number }}</h3>
            <a href="{{ route('admissions.applications.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to
                List</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>Personal Information</strong>
                        <span
                            class="badge {{ $application->statusBadgeClass() }}">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-2"><strong>Name:</strong> {{ $application->fullName() }}</div>
                            <div class="col-md-6 mb-2"><strong>CNIC / B-Form:</strong> {{ $application->cnic ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Date of Birth:</strong>
                                {{ $application->date_of_birth?->format('d M Y') ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Gender:</strong>
                                {{ $application->gender ? ucfirst($application->gender) : '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Email:</strong> {{ $application->email }}</div>
                            <div class="col-md-6 mb-2"><strong>Phone:</strong> {{ $application->phone }}</div>
                            <div class="col-12 mb-2"><strong>Address:</strong> {{ $application->address ?? '-' }}</div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 mb-2"><strong>Guardian:</strong> {{ $application->guardian_name ?? '-' }}
                            </div>
                            <div class="col-md-4 mb-2"><strong>Guardian Phone:</strong>
                                {{ $application->guardian_phone ?? '-' }}</div>
                            <div class="col-md-4 mb-2"><strong>Relation:</strong>
                                {{ $application->guardian_relation ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                @foreach ($application->feeChallans as $challan)
                    <div class="card mb-4">
                        <div class="card-header">
                            <strong>{{ $challan->type === 'confirmation' ? 'Admission Confirmation + Semester Fee' : 'Application Processing Fee' }}</strong>
                        </div>
                        <div class="card-body">
                            <p><strong>Challan No:</strong> {{ $challan->challan_no }}</p>
                            @if ($challan->type === 'confirmation')
                                <p><strong>Semester:</strong> {{ $challan->semester?->name }}</p>
                                <p><strong>Admission Fee:</strong> Rs.
                                    {{ number_format($challan->admission_fee_amount, 2) }}</p>
                                <p><strong>Semester Fee:</strong> Rs. {{ number_format($challan->semester_fee_amount, 2) }}
                                </p>
                            @endif
                            <p><strong>Total Amount:</strong> Rs. {{ number_format($challan->amount, 2) }}</p>
                            <p><strong>Status:</strong> <span
                                    class="badge {{ $challan->status === 'paid' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($challan->status) }}</span>
                            </p>

                            @if ($challan->status !== 'paid')
                                <form method="POST"
                                    action="{{ route('admissions.applications.mark-fee-paid', [$application, $challan]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Mark as Paid</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="card mb-4">
                    <div class="card-header"><strong>Academic History &amp; Program</strong></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-2"><strong>Applied Program:</strong>
                                {{ $application->program?->name ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Department:</strong>
                                {{ $application->program?->department?->name ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Faculty:</strong>
                                {{ $application->program?->department?->faculty?->name ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Previous Qualification:</strong>
                                {{ $application->previous_qualification ?? '-' }}</div>
                            <div class="col-md-6 mb-2"><strong>Previous Institute:</strong>
                                {{ $application->previous_institute ?? '-' }}</div>
                            <div class="col-md-6 mb-2">
                                <strong>Result:</strong>
                                @if ($application->previous_percentage)
                                    {{ $application->previous_percentage }}%
                                @elseif($application->previous_cgpa)
                                    {{ $application->previous_cgpa }} CGPA
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header"><strong>Uploaded Documents</strong></div>
                    <div class="card-body">
                        @if ($application->documents->isEmpty())
                            <p class="text-muted mb-0">No documents were uploaded with this application.</p>
                        @else
                            <ul class="list-group">
                                @foreach ($application->documents as $doc)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ ucfirst($doc->document_type) }} — {{ $doc->original_filename }}</span>
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($doc->file_path) }}"
                                            target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                @if ($application->status === 'rejected' && $application->rejection_reason)
                    <div class="alert alert-danger">
                        <strong>Rejection Reason:</strong> {{ $application->rejection_reason }}
                    </div>
                @endif

                @if ($application->reviewer)
                    <p class="text-muted small">Last reviewed by {{ $application->reviewer->name }} on
                        {{ $application->reviewed_at?->format('d M Y, h:i A') }}</p>
                @endif

            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><strong>Update Status</strong></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admissions.applications.update-status', $application) }}"
                            id="statusForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">New Status</label>
                                <select name="status" id="statusSelect" class="form-select" required>
                                    <option value="under_review"
                                        {{ $application->status == 'under_review' ? 'selected' : '' }}>Under Review
                                    </option>
                                    <option value="shortlisted"
                                        {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                    <option value="test_scheduled"
                                        {{ $application->status == 'test_scheduled' ? 'selected' : '' }}>Test Scheduled
                                    </option>
                                    <option value="approved" {{ $application->status == 'approved' ? 'selected' : '' }}>
                                        Approved</option>
                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>
                                        Rejected</option>
                                </select>
                            </div>

                            <div class="mb-3" id="semesterGroup" style="display:none;">
                                <label class="form-label">Enrollment Semester</label>
                                <select name="semester_id" class="form-select">
                                    <option value="">Select semester</option>
                                    @foreach ($semesters as $semester)
                                        <option value="{{ $semester->id }}">{{ $semester->name }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Confirmation fee challan will be generated for this semester.</div>
                                @error('semester_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3" id="rejectionReasonGroup" style="display:none;">
                                <label class="form-label">Rejection Reason</label>
                                <textarea name="rejection_reason" class="form-control" rows="3">{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Update Status</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var statusSelect = document.getElementById('statusSelect');
            var rejectionGroup = document.getElementById('rejectionReasonGroup');
            var semesterGroup = document.getElementById('semesterGroup');

            function toggleFields() {
                rejectionGroup.style.display = statusSelect.value === 'rejected' ? 'block' : 'none';
                semesterGroup.style.display = statusSelect.value === 'approved' ? 'block' : 'none';
            }

            statusSelect.addEventListener('change', toggleFields);
            toggleFields();
        });
    </script>
@endsection
