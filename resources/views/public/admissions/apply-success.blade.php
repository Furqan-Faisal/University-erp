@extends('layouts.public')

@section('title', 'Application Submitted — University ERP')

@section('content')

<section class="pub-page-header" style="padding-bottom: 60px;">
    <div class="pub-page-header__bg" aria-hidden="true">
        <img src="{{ asset('images/hero/hero-1.webp') }}" alt="" fetchpriority="high">
        <div class="pub-page-header__overlay"></div>
    </div>
    <div class="pub-page-header__texture" aria-hidden="true"></div>

    <div class="pub-container pub-page-header__inner">
        <p class="pub-eyebrow pub-eyebrow--center">Application Received</p>
        <h1>Thank You, {{ $application->first_name }}!</h1>
    </div>
</section>

<section class="pub-apply-success">
    <div class="pub-container">
        <div class="pub-success-card">
            <span class="pub-success-card__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
            </span>

            <p class="pub-success-card__label">Your Application Reference Number</p>
            <p class="pub-success-card__reference">{{ $application->reference_number }}</p>
            <p class="pub-success-card__note">Save this number — you'll need it to track your application status.</p>
            <a href="{{ route('public.admissions.apply.challan', $application->processingFeeChallan) }}" class="pub-btn pub-btn--outline-navy" style="margin-bottom: 24px;">Download Fee Challan (PDF)</a>

            <div class="pub-success-card__next">
                <h3>What Happens Next?</h3>
                <ul>
                    <li>Our admissions team will review your application within 5 to 7 working days.</li>
                    <li>An admission processing fee challan will be generated for your application — details will follow by email.</li>
                    <li>You'll be notified by email once a decision has been made.</li>
                </ul>
            </div>

            <div class="pub-success-card__actions">
                <a href="{{ route('home') }}" class="pub-btn pub-btn--outline-navy">Back to Home</a>
                <a href="{{ route('public.admissions') }}" class="pub-btn pub-btn--gold">View Admissions Info</a>
            </div>
        </div>
    </div>
</section>

@endsection
