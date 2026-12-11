@extends('layouts.public')

@section('title', 'About Us — University ERP')

@section('content')

<section class="pub-page-header">
    <div class="pub-page-header__bg" aria-hidden="true">
        <img src="{{ asset('images/hero/hero-1.webp') }}" alt="" fetchpriority="high">
        <div class="pub-page-header__overlay"></div>
    </div>
    <div class="pub-page-header__texture" aria-hidden="true"></div>

    <div class="pub-container pub-page-header__inner">
        <p class="pub-eyebrow pub-eyebrow--center">Who We Are</p>
        <h1>About University ERP</h1>
    </div>
</section>

<section class="pub-mission-vision">
    <div class="pub-container">
        <div class="pub-mv-grid">
            <div class="pub-mv-card">
                <span class="pub-mv-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <circle cx="12" cy="12" r="5"/>
                        <circle cx="12" cy="12" r="1" fill="currentColor"/>
                    </svg>
                </span>
                <h3>Our Mission</h3>
                <p>To provide accessible, high-quality education that equips students with the knowledge, skills, and character to lead in their fields and communities.</p>
            </div>

            <div class="pub-mv-card">
                <span class="pub-mv-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </span>
                <h3>Our Vision</h3>
                <p>To be recognized as a center of academic excellence, research, and innovation — shaping graduates who set the standard in their professions.</p>
            </div>
        </div>
    </div>
</section>

<section class="pub-story">
    <div class="pub-container pub-story__grid">
        <div class="pub-story__image">
            <img src="{{ asset('images/hero/hero-3.webp') }}" alt="Students walking across campus" loading="lazy">
        </div>
        <div class="pub-story__content">
            <p class="pub-eyebrow">Our Story</p>
            <h2>Built for Students Who Want More</h2>
            <p>University ERP began with a simple idea: education should be structured, transparent, and centered on every student's progress — from the day they apply to the day they graduate.</p>
            <p>Today, our faculties bring together experienced educators and modern facilities, supported by a digital system that keeps every academic record accurate, accessible, and up to date.</p>
            <a href="/faculties" class="pub-btn pub-btn--outline-navy">Explore Our Faculties</a>
        </div>
    </div>
</section>

<section class="pub-values">
    <div class="pub-container">
        <div class="pub-section-head">
            <p class="pub-eyebrow">What Drives Us</p>
            <h2>Our Core Values</h2>
        </div>

        <div class="pub-why__grid">
            <div class="pub-why__card">
                <span class="pub-why__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18"/>
                        <path d="M5 7l-3 6a3 3 0 006 0l-3-6z"/>
                        <path d="M19 7l-3 6a3 3 0 006 0l-3-6z"/>
                        <path d="M5 7h14"/>
                        <path d="M8 21h8"/>
                    </svg>
                </span>
                <h3>Integrity</h3>
                <p>We hold every process — academic and administrative — to a standard of honesty and fairness.</p>
            </div>

            <div class="pub-why__card">
                <span class="pub-why__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2l2.9 6.3 6.9.6-5.2 4.6 1.6 6.8L12 16.9 5.8 20.3l1.6-6.8L2.2 8.9l6.9-.6L12 2z"/>
                    </svg>
                </span>
                <h3>Excellence</h3>
                <p>From teaching to research, we hold ourselves to standards that prepare students for real careers.</p>
            </div>

            <div class="pub-why__card">
                <span class="pub-why__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18h6"/>
                        <path d="M10 22h4"/>
                        <path d="M12 2a7 7 0 00-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0012 2z"/>
                    </svg>
                </span>
                <h3>Innovation</h3>
                <p>We adapt our programs and systems to keep pace with how industries and technology evolve.</p>
            </div>

            <div class="pub-why__card">
                <span class="pub-why__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M2 20c0-3.3 3-6 7-6s7 2.7 7 6"/>
                        <circle cx="17" cy="9" r="2.4"/>
                        <path d="M22 20c0-2.6-2-4.8-5-5.4"/>
                    </svg>
                </span>
                <h3>Community</h3>
                <p>We build a campus where students, faculty, and staff support one another beyond the classroom.</p>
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
            <a href="/admissions" class="pub-btn pub-btn--navy">Apply Online Now</a>
            <a href="/admissions" class="pub-btn pub-btn--outline-navy">Admission Requirements</a>
        </div>
    </div>
</section>

@endsection
