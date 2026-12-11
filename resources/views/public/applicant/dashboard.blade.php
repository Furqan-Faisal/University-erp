@extends('layouts.public')

@section('title', 'My Applications — University ERP')

@section('content')

    <section class="pub-page-header" style="padding-bottom:70px;">
        <div class="pub-page-header__bg" aria-hidden="true">
            <img src="{{ asset('images/hero/hero-2.webp') }}" alt="" fetchpriority="high">
            <div class="pub-page-header__overlay"></div>
        </div>
        <div class="pub-page-header__texture" aria-hidden="true"></div>
        <div class="pub-container pub-page-header__inner">
            <p class="pub-eyebrow pub-eyebrow--center">Welcome, {{ $applicant->first_name }}</p>
            <h1>My Applications</h1>
        </div>
    </section>

    <section class="pub-apply">
        <div class="pub-container">

            <div class="pub-dashboard-actions">
                <a href="{{ route('public.admissions.apply') }}" class="pub-btn pub-btn--gold">Apply for Another Program</a>
                <form method="POST" action="{{ route('applicant.logout') }}">
                    @csrf
                    <button type="submit" class="pub-btn pub-btn--outline-navy">Log Out</button>
                </form>
            </div>

            @if ($applications->isEmpty())
                <p class="pub-faculties__empty">You haven't submitted any applications yet.</p>
            @else
                @foreach ($applications as $application)
                    <div class="pub-dashboard-app-card">
                        <div class="pub-dashboard-app-card__top">
                            <div>
                                <p class="pub-dashboard-app-card__ref">{{ $application->reference_number }}</p>
                                <h3>{{ $application->program?->name ?? '—' }}</h3>
                            </div>
                            <span
                                class="badge-status badge-status--{{ $application->status }}">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                        </div>
                        <p class="pub-dashboard-app-card__meta">Submitted {{ $application->created_at->format('d M Y') }}
                        </p>
                        @if ($application->status === 'rejected' && $application->rejection_reason)
                            <p class="pub-dashboard-app-card__reason"><strong>Reason:</strong>
                                {{ $application->rejection_reason }}</p>
                        @endif
                        @if ($application->processingFeeChallan)
                            <a href="{{ route('public.admissions.apply.challan', $application->processingFeeChallan) }}"
                                class="pub-dashboard-app-card__challan-link">
                                Processing Fee: {{ ucfirst($application->processingFeeChallan->status) }}
                            </a>
                        @endif
                        @if ($application->confirmationFeeChallan)
                            <a href="{{ route('public.admissions.apply.challan', $application->confirmationFeeChallan) }}"
                                class="pub-dashboard-app-card__challan-link" style="margin-left: 16px;">
                                Confirmation Fee: {{ ucfirst($application->confirmationFeeChallan->status) }}
                            </a>
                        @endif


                    </div>
                @endforeach
            @endif

        </div>
    </section>

@endsection
