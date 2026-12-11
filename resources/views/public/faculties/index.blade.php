@extends('layouts.public')

@section('title', 'Faculties & Programs — University ERP')

@section('content')

    <section class="pub-page-header">
        <div class="pub-page-header__bg" aria-hidden="true">
            <img src="{{ asset('images/hero/hero-2.webp') }}" alt="" fetchpriority="high">
            <div class="pub-page-header__overlay"></div>
        </div>
        <div class="pub-page-header__texture" aria-hidden="true"></div>

        <div class="pub-container pub-page-header__inner">
            <p class="pub-page-header__breadcrumb">
                <a href="{{ route('home') }}">Home</a> / Faculties &amp; Programs
            </p>
            <p class="pub-eyebrow pub-eyebrow--center">Academics</p>
            <h1>Faculties &amp; Programs</h1>
        </div>
    </section>

    <section class="pub-faculties-directory">
        <div class="pub-container">

            @if ($faculties->isEmpty())
                <p class="pub-faculties__empty">Faculty details are being added — check back soon.</p>
            @else
                <div class="pub-faculties-tabs" id="pubFacultyTabs" role="tablist">
                    @foreach ($faculties as $faculty)
                        <button type="button" class="pub-tab {{ $faculty->id === $activeFacultyId ? 'is-active' : '' }}"
                            data-tab-target="faculty-panel-{{ $faculty->id }}" role="tab">
                            {{ $faculty->name }}
                        </button>
                    @endforeach
                </div>

                <div class="pub-faculties-panels">
                    @foreach ($faculties as $faculty)
                        <div class="pub-faculty-panel {{ $faculty->id === $activeFacultyId ? 'is-active' : '' }}"
                            id="faculty-panel-{{ $faculty->id }}">

                            @if ($faculty->departments->isEmpty())
                                <p class="pub-faculties__empty">Departments for this faculty are being added — check back
                                    soon.</p>
                            @else
                                <div class="pub-dept-accordion">
                                    @foreach ($faculty->departments as $department)
                                        <div class="pub-dept-item">
                                            <button type="button" class="pub-dept-item__toggle">
                                                <span>{{ $department->name }}</span>
                                                <span class="pub-dept-item__meta">
                                                    <span class="pub-dept-item__count">{{ $department->programs->count() }}
                                                        Program{{ $department->programs->count() == 1 ? '' : 's' }}</span>
                                                    <span class="pub-dept-item__icon">+</span>
                                                </span>
                                            </button>
                                            <div class="pub-dept-item__body">
                                                @if ($department->programs->isEmpty())
                                                    <p class="pub-faculties__empty pub-faculties__empty--inline">Programs
                                                        for this department are being added.</p>
                                                @else
                                                    @foreach ($department->programs as $program)
                                                        <div class="pub-program-row">
                                                            <span class="pub-program-row__name">{{ $program->name }}</span>
                                                            <span class="pub-program-row__meta">
                                                                @if ($program->code)
                                                                    Code: {{ $program->code }} &middot;
                                                                @endif
                                                                {{ $program->duration_years }}
                                                                Year{{ $program->duration_years == 1 ? '' : 's' }}
                                                            </span>
                                                            <a href="/programs/{{ $program->id }}"
                                                                class="pub-program-row__link">View Details &rarr;</a>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <section class="pub-admissions-banner">
        <div class="pub-admissions-banner__texture" aria-hidden="true"></div>
        <div class="pub-container pub-admissions-banner__inner">
            <p class="pub-eyebrow pub-eyebrow--center pub-eyebrow--navy">Admissions Open — Fall 2026</p>
            <h2 class="pub-admissions-banner__title">Ready to Begin Your Journey?</h2>
            <p class="pub-admissions-banner__subtitle">
                Applications are reviewed on a rolling basis. Submit yours online today
                and track every step until you're welcomed on campus.
            </p>
            <div class="pub-admissions-banner__actions">
                <a href="/admissions" class="pub-btn pub-btn--navy">Apply Online Now</a>
                <a href="/admissions" class="pub-btn pub-btn--outline-navy">Admission Requirements</a>
            </div>
        </div>
    </section>

@endsection
