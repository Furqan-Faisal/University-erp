@extends('layouts.public')

@section('title', 'Admissions — University ERP')

@section('content')

<section class="pub-page-header">
    <div class="pub-page-header__bg" aria-hidden="true">
        <img src="{{ asset('images/hero/hero-4.webp') }}" alt="" fetchpriority="high">
        <div class="pub-page-header__overlay"></div>
    </div>
    <div class="pub-page-header__texture" aria-hidden="true"></div>

    <div class="pub-container pub-page-header__inner">
        <p class="pub-page-header__breadcrumb">
            <a href="{{ route('home') }}">Home</a> / Admissions
        </p>
        <p class="pub-eyebrow pub-eyebrow--center">Fall 2026 Session</p>
        <h1>Admissions</h1>
    </div>
</section>

<section class="pub-admissions-intro">
    <div class="pub-container pub-admissions-intro__inner">
        <p>
            Admissions at University ERP are reviewed on a rolling basis across our
            faculties. Follow the steps below, check the eligibility criteria for
            your program level, and apply online whenever you're ready.
        </p>
        <a href="{{ route('public.admissions.apply') }}" class="pub-btn pub-btn--gold">Apply Online</a>
    </div>
</section>

<section class="pub-how-to-apply">
    <div class="pub-container">
        <div class="pub-section-head">
            <p class="pub-eyebrow">Process</p>
            <h2>How to Apply</h2>
        </div>

        <div class="pub-steps">
            <div class="pub-steps__line" aria-hidden="true"></div>

            <div class="pub-step">
                <span class="pub-step__number">1</span>
                <h3>Choose Your Program</h3>
                <p>Browse faculties and departments to find the program that fits your goals.</p>
            </div>

            <div class="pub-step">
                <span class="pub-step__number">2</span>
                <h3>Submit Application</h3>
                <p>Fill out the online application with your personal and academic details.</p>
            </div>

            <div class="pub-step">
                <span class="pub-step__number">3</span>
                <h3>Pay Processing Fee</h3>
                <p>Generate and pay your admission processing fee challan to confirm submission.</p>
            </div>

            <div class="pub-step">
                <span class="pub-step__number">4</span>
                <h3>Track &amp; Get Admitted</h3>
                <p>Track your status online and receive your admission decision by email.</p>
            </div>
        </div>
    </div>
</section>

<section class="pub-eligibility">
    <div class="pub-container">
        <div class="pub-section-head">
            <p class="pub-eyebrow">Requirements</p>
            <h2>Eligibility Criteria</h2>
        </div>

        <div class="pub-eligibility-grid">
            <div class="pub-eligibility-card">
                <h3>Undergraduate Programs</h3>
                <ul>
                    <li>Minimum 50% marks in Intermediate (FSc/FA) or equivalent</li>
                    <li>Relevant subject combination for the chosen program</li>
                    <li>Valid CNIC / B-Form and a recent passport-size photograph</li>
                    <li>Entry test or interview, where applicable</li>
                </ul>
            </div>

            <div class="pub-eligibility-card">
                <h3>Graduate Programs</h3>
                <ul>
                    <li>Minimum 16 years of education (BS/BA) with required CGPA</li>
                    <li>Relevant undergraduate major for the chosen specialization</li>
                    <li>Statement of purpose, where required by the department</li>
                    <li>Entry test or interview, where applicable</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pub-documents">
    <div class="pub-container">
        <div class="pub-section-head">
            <p class="pub-eyebrow">Checklist</p>
            <h2>Documents You'll Need</h2>
        </div>

        <div class="pub-docs-list">
            <div class="pub-doc-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                Copy of CNIC / B-Form
            </div>
            <div class="pub-doc-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                Two recent passport-size photographs
            </div>
            <div class="pub-doc-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                Attested academic transcripts &amp; certificates
            </div>
            <div class="pub-doc-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                Domicile certificate (if applicable)
            </div>
        </div>
    </div>
</section>

<section class="pub-faqs">
    <div class="pub-container">
        <div class="pub-section-head">
            <p class="pub-eyebrow">Questions</p>
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="pub-dept-accordion">
            <div class="pub-dept-item">
                <button type="button" class="pub-dept-item__toggle">
                    <span>How long does application review take?</span>
                    <span class="pub-dept-item__icon">+</span>
                </button>
                <div class="pub-dept-item__body">
                    <p>Most applications are reviewed within 5–7 working days of submission and fee confirmation. You can track your status anytime using your application reference number.</p>
                </div>
            </div>

            <div class="pub-dept-item">
                <button type="button" class="pub-dept-item__toggle">
                    <span>Can I apply for more than one program?</span>
                    <span class="pub-dept-item__icon">+</span>
                </button>
                <div class="pub-dept-item__body">
                    <p>Yes, you can submit separate applications for different programs. Each application is reviewed independently and requires its own processing fee.</p>
                </div>
            </div>

            <div class="pub-dept-item">
                <button type="button" class="pub-dept-item__toggle">
                    <span>Is the admission processing fee refundable?</span>
                    <span class="pub-dept-item__icon">+</span>
                </button>
                <div class="pub-dept-item__body">
                    <p>The processing fee covers application review and is non-refundable, regardless of the final admission decision.</p>
                </div>
            </div>

            <div class="pub-dept-item">
                <button type="button" class="pub-dept-item__toggle">
                    <span>How will I know if I'm admitted?</span>
                    <span class="pub-dept-item__icon">+</span>
                </button>
                <div class="pub-dept-item__body">
                    <p>You'll receive your decision by email, and it will also appear on your application tracking page as soon as it's finalized.</p>
                </div>
            </div>
        </div>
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
            <a href="{{ route('public.admissions.apply') }}" class="pub-btn pub-btn--navy">Apply Online Now</a>
            <a href="/contact" class="pub-btn pub-btn--outline-navy">Have Questions? Contact Us</a>
        </div>
    </div>
</section>

@endsection
