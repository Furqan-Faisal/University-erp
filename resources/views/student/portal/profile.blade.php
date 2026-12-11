@extends('layouts.app')
@section('title', 'My Profile')
@section('content')

    {{-- ===================== HEADER ===================== --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <span class="material-symbols-outlined fs-3">badge</span>
            </div>
            <div>
                <h4 class="fw-bold mb-1 text-dark">My Profile</h4>
                <span class="text-secondary fw-medium small">View and manage your profile information</span>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary bg-white text-primary border-primary rounded-pill px-3 py-2 d-flex align-items-center shadow-sm" style="font-size: 0.85rem;">
            <span class="material-symbols-outlined fs-6 me-1">arrow_back</span> Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center mb-4" role="alert">
            <span class="material-symbols-outlined me-2">check_circle</span> {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center mb-1"><span class="material-symbols-outlined me-2">error</span><strong>Please fix the following:</strong></div>
            @foreach ($errors->all() as $error)<div class="small ps-4">{{ $error }}</div>@endforeach
        </div>
    @endif

    {{-- ===================== HERO BANNER ===================== --}}
    <div class="card border-0 mb-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: white;">
        <div class="card-body p-4 position-relative overflow-hidden">
            <div class="row align-items-center position-relative z-index-1">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center mb-4">
                        @if (auth()->user()->profile_photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                 alt="Profile Photo"
                                 width="72" height="72"
                                 class="rounded-circle me-3 border border-2 border-white"
                                 style="width: 72px; height: 72px; object-fit: cover;">
                        @else
                            <div class="bg-white bg-opacity-10 rounded-circle me-3 d-flex align-items-center justify-content-center border border-2 border-white" style="width: 72px; height: 72px;">
                                <span class="material-symbols-outlined fs-2">person</span>
                            </div>
                        @endif
                        <div>
                            <h4 class="fw-bold mb-1">{{ $student->first_name }} {{ $student->last_name }}</h4>
                            <p class="mb-0 text-white-50 fw-medium" style="font-size: 0.9rem;">{{ $student->student_reg_no }} &middot; {{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <!-- Mini Stats inside Banner -->
                    <div class="d-flex gap-3 flex-wrap">
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1" style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center"><span class="material-symbols-outlined fs-6">school</span></div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Program</div>
                                <div class="fw-bold fs-6">{{ $student->program?->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1" style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center"><span class="material-symbols-outlined fs-6">date_range</span></div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Current Semester</div>
                                <div class="fw-bold fs-6">{{ $student->currentSemester?->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 p-2 d-flex align-items-center flex-grow-1" style="min-width: 160px; border: 1px solid rgba(255,255,255,0.15);">
                            <div class="bg-primary bg-opacity-25 rounded p-2 me-2 d-flex align-items-center justify-content-center"><span class="material-symbols-outlined fs-6">{{ $student->status === 'active' ? 'task_alt' : 'pause_circle' }}</span></div>
                            <div>
                                <div class="text-white-50 fw-semibold" style="font-size: 0.75rem;">Status</div>
                                <div class="fw-bold fs-6">{{ ucfirst($student->status) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abstract background elements -->
            <div class="position-absolute rounded-circle border border-white border-opacity-10" style="width: 300px; height: 300px; right: -50px; top: -100px;"></div>
            <div class="position-absolute rounded-circle border border-white border-opacity-10" style="width: 200px; height: 200px; right: 0px; top: -50px;"></div>
        </div>
    </div>

    {{-- ===================== DETAILS ===================== --}}
    <div class="row g-4">
        {{-- Photo upload card --}}
        <div class="col-12 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="fw-bold text-dark mb-3 text-start">Profile Photo</h6>

                @if (auth()->user()->profile_photo_path)
                    <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                         alt="{{ auth()->user()->name }} Profile Photo"
                         width="140" height="140"
                         class="rounded-circle mb-3 mx-auto"
                         style="width: 140px; height: 140px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 140px; height: 140px;">
                        <span class="material-symbols-outlined" style="font-size: 60px;">person</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('student.profile.photo') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" class="form-control form-control-sm mb-2" accept="image/png, image/jpeg" required>
                    <button class="btn btn-primary rounded-pill w-100 shadow-sm d-flex align-items-center justify-content-center" style="font-size: 0.85rem;">
                        <span class="material-symbols-outlined fs-6 me-1">upload</span> Upload Photo
                    </button>
                </form>
            </div>
        </div>

        {{-- Personal information card --}}
        <div class="col-12 col-lg-8">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold text-dark mb-4">Personal Information</h6>

                <div class="d-flex align-items-center border-bottom border-light pb-3 mb-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <span class="material-symbols-outlined fs-5">mail</span>
                    </div>
                    <div>
                        <div class="text-secondary fw-semibold" style="font-size: 0.75rem;">Email</div>
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ auth()->user()->email }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center border-bottom border-light pb-3 mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <span class="material-symbols-outlined fs-5">family_restroom</span>
                    </div>
                    <div>
                        <div class="text-secondary fw-semibold" style="font-size: 0.75rem;">Guardian</div>
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $student->guardian_name ?? '-' }} <span class="text-secondary fw-normal">({{ $student->guardian_relation ?? '-' }})</span></div>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <span class="material-symbols-outlined fs-5">call</span>
                    </div>
                    <div>
                        <div class="text-secondary fw-semibold" style="font-size: 0.75rem;">Guardian Phone</div>
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $student->guardian_phone ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
