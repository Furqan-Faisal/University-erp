@extends('layouts.public')

@section('title', 'Contact Us — University ERP')

@section('content')

    <section class="pub-page-header">
        <div class="pub-page-header__bg" aria-hidden="true">
            <img src="{{ asset('images/hero/hero-3.webp') }}" alt="" fetchpriority="high">
            <div class="pub-page-header__overlay"></div>
        </div>
        <div class="pub-page-header__texture" aria-hidden="true"></div>

        <div class="pub-container pub-page-header__inner">
            <p class="pub-page-header__breadcrumb">
                <a href="{{ route('home') }}">Home</a> / Contact
            </p>
            <p class="pub-eyebrow pub-eyebrow--center">Get In Touch</p>
            <h1>Contact Us</h1>
        </div>
    </section>

    <section class="pub-contact">
        <div class="pub-container pub-contact__grid">

            {{-- LEFT: FORM CARD --}}
            <div class="pub-contact__form-card">
                <h2>Send a Message</h2>

                @if (session('success'))
                    <div class="pub-alert pub-alert--success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('public.contact.submit') }}" class="pub-form">
                    @csrf

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Jane"
                                value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <span class="pub-form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Doe"
                                value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <span class="pub-form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="pub-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="jane.doe@example.com"
                            value="{{ old('email') }}" required>
                        @error('email')
                            <span class="pub-form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="pub-form-group">
                        <label for="subject">Department to Contact</label>
                        <select id="subject" name="subject">
                            <option value="Admissions" {{ old('subject') == 'Admissions' ? 'selected' : '' }}>Admissions
                            </option>
                            <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>
                                General Inquiry</option>
                            <option value="Technical Support"
                                {{ old('subject') == 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                            <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="pub-form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required>{{ old('message') }}</textarea>
                        @error('message')
                            <span class="pub-form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="pub-btn pub-btn--navy">Send Message</button>
                </form>
            </div>

            {{-- RIGHT: CAMPUS INFO --}}
            <div class="pub-contact__info">
                <h2>Our Campus</h2>
                <p class="pub-contact__info-lead">
                    Located in the heart of the academic district, Aethelgard offers a serene environment dedicated to
                    scholarly pursuit.
                </p>

                <ul class="pub-info-list">
                    <li class="pub-info-item">
                        <span class="pub-info-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 0118 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <div class="pub-info-item__body">
                            <h4>Admissions Office</h4>
                            <p>100 University Ave, Hall of Excellence</p>
                            <p>+1 (800) 555-0199</p>
                            <p>admissions@aethelgard.edu</p>
                        </div>
                    </li>

                    <li class="pub-info-item">
                        <span class="pub-info-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18M4 21V10l8-6 8 6v11M9 21v-6h6v6" />
                            </svg>
                        </span>
                        <div class="pub-info-item__body">
                            <h4>Financial Aid</h4>
                            <p>Student Services Building, Room 204</p>
                            <p>+1 (800) 555-0198</p>
                            <p>finaid@aethelgard.edu</p>
                        </div>
                    </li>

                    <li class="pub-info-item">
                        <span class="pub-info-item__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                            </svg>
                        </span>
                        <div class="pub-info-item__body">
                            <h4>Campus Safety</h4>
                            <p>Available 24/7 for emergencies.</p>
                            <p>+1 (800) 555-9111</p>
                        </div>
                    </li>
                </ul>

                <div class="pub-map-placeholder">
                    <div class="pub-map-placeholder__pin">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M12 2C7.86 2 4.5 5.36 4.5 9.5c0 5.63 6.5 12 7.11 12.6a.55.55 0 00.78 0C13 21.5 19.5 15.13 19.5 9.5 19.5 5.36 16.14 2 12 2zm0 10.25a2.75 2.75 0 110-5.5 2.75 2.75 0 010 5.5z" />
                        </svg>
                    </div>
                    <span class="pub-map-placeholder__label">Main Campus</span>
                </div>
            </div>

        </div>
    </section>

@endsection
