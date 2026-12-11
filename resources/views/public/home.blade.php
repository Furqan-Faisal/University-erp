@extends('layouts.public')

@section('title', 'University ERP — Excellence in Education')

@section('content')

    <section class="pub-hero">
        <div class="pub-hero__bg" id="pubHeroBg" aria-hidden="true">
            <img src="{{ asset('images/hero/hero-1.webp') }}" class="pub-hero__bg-img is-active" alt=""
                fetchpriority="high">
            <img src="{{ asset('images/hero/hero-2.webp') }}" class="pub-hero__bg-img" alt="" loading="lazy">
            <img src="{{ asset('images/hero/hero-3.webp') }}" class="pub-hero__bg-img" alt="" loading="lazy">
            <img src="{{ asset('images/hero/hero-4.webp') }}" class="pub-hero__bg-img" alt="" loading="lazy">
            <div class="pub-hero__overlay"></div>
        </div>
        <div class="pub-hero__texture" aria-hidden="true"></div>

        <div class="pub-container pub-hero__inner">
            <div class="pub-hero__seal" aria-hidden="true">UE</div>
            <p class="pub-eyebrow pub-eyebrow--center">Admissions Open — Fall 2026 Session</p>
            <h1 class="pub-hero__title">Admission Is Just<br>the Beginning</h1>
            <p class="pub-hero__subtitle">
                Explore accredited programs across our faculties, guided by dedicated
                faculty and a campus built for ambition — then apply online in minutes.
            </p>
            <div class="pub-hero__actions">
                <a href="/admissions" class="pub-btn pub-btn--gold">Apply Online</a>
                <a href="/faculties" class="pub-btn pub-btn--outline">Explore Programs</a>
            </div>
        </div>
    </section>

    <section class="pub-stats">
        <div class="pub-container">
            <div class="pub-stats__card">
                <div class="pub-stats__item">
                    <span class="pub-stats__number" data-count-target="{{ $stats['faculties'] }}">0</span>
                    <span class="pub-stats__label">Faculties</span>
                </div>
                <div class="pub-stats__divider" aria-hidden="true"></div>
                <div class="pub-stats__item">
                    <span class="pub-stats__number" data-count-target="{{ $stats['departments'] }}">0</span>
                    <span class="pub-stats__label">Departments</span>
                </div>
                <div class="pub-stats__divider" aria-hidden="true"></div>
                <div class="pub-stats__item">
                    <span class="pub-stats__number" data-count-target="{{ $stats['programs'] }}">0</span>
                    <span class="pub-stats__label">Programs Offered</span>
                </div>
            </div>
        </div>
    </section>

    <section class="pub-why">
        <div class="pub-container">
            <div class="pub-section-head">
                <p class="pub-eyebrow">Why University ERP</p>
                <h2>Built Around Every Step of Your Journey</h2>
            </div>

            <div class="pub-why__grid">
                <div class="pub-why__card">
                    <span class="pub-why__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3l7 3v6c0 5-3.5 8-7 9-3.5-1-7-4-7-9V6l7-3z" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>
                    </span>
                    <h3>Accredited Programs</h3>
                    <p>Every degree is designed around recognized accreditation standards and current industry practice.</p>
                </div>

                <div class="pub-why__card">
                    <span class="pub-why__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3L2 8l10 5 10-5-10-5z" />
                            <path d="M6 10.5V15c0 1.5 2.5 3 6 3s6-1.5 6-3v-4.5" />
                            <line x1="22" y1="9" x2="22" y2="15" />
                        </svg>
                    </span>
                    <h3>Experienced Faculty</h3>
                    <p>Learn from faculty who bring years of teaching and field experience into every classroom.</p>
                </div>

                <div class="pub-why__card">
                    <span class="pub-why__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 21h16" />
                            <path d="M6 21V9l6-4 6 4v12" />
                            <line x1="9" y1="12" x2="9" y2="21" />
                            <line x1="12" y1="12" x2="12" y2="21" />
                            <line x1="15" y1="12" x2="15" y2="21" />
                        </svg>
                    </span>
                    <h3>Modern Campus</h3>
                    <p>Study across facilities built for focused learning, research, and collaboration.</p>
                </div>

                <div class="pub-why__card">
                    <span class="pub-why__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="8" width="18" height="12" rx="2" />
                            <path d="M8 8V6a2 2 0 012-2h4a2 2 0 012 2v2" />
                            <line x1="3" y1="13" x2="21" y2="13" />
                        </svg>
                    </span>
                    <h3>Admission &amp; Career Support</h3>
                    <p>Get guidance from application to graduation, with support connecting to employers after.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="pub-faculties-preview">
        <div class="pub-container">
            <div class="pub-section-head">
                <p class="pub-eyebrow">Our Faculties</p>
                <h2>Explore Faculties &amp; Programs</h2>
                <p class="pub-section-head__subtitle">Browse departments and programs across the university, updated
                    directly from our academic records.</p>
            </div>

            @if (count($facultiesPreview))
                <div class="pub-faculties__grid">
                    @foreach ($facultiesPreview as $faculty)
                        <a href="/faculties/{{ $faculty['id'] }}" class="pub-faculty-card">
                            <span class="pub-faculty-card__bar" aria-hidden="true"></span>
                            <h3>{{ $faculty['name'] }}</h3>
                            <p class="pub-faculty-card__meta">
                                {{ $faculty['departments_count'] }}
                                Department{{ $faculty['departments_count'] == 1 ? '' : 's' }}
                                &middot;
                                {{ $faculty['programs_count'] }} Program{{ $faculty['programs_count'] == 1 ? '' : 's' }}
                            </p>
                            <span class="pub-faculty-card__link">View Programs &rarr;</span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="pub-faculties__empty">Faculty details are being added — check back soon.</p>
            @endif

            <div class="pub-section-foot">
                <a href="/faculties" class="pub-btn pub-btn--outline-navy">View All Faculties &amp; Programs</a>
            </div>
        </div>
    </section>

    <section class="pub-gallery">
        <div class="pub-container">
            <div class="pub-section-head">
                <p class="pub-eyebrow">Campus Life</p>
                <h2>A Glimpse Into University ERP</h2>
                <p class="pub-section-head__subtitle">Moments from our classrooms, labs, and convocations.</p>
            </div>

            <div class="pub-gallery__grid">
                <button type="button" class="pub-gallery__item pub-gallery__item--library"
                    data-lightbox-src="{{ asset('images/gallery/library.jpg') }}"
                    data-lightbox-caption="Central Library">
                    <img src="{{ asset('images/gallery/library.jpg') }}" alt="University library reading hall"
                        loading="lazy">
                </button>



                <button type="button" class="pub-gallery__item pub-gallery__item--lecture"
                    data-lightbox-src="{{ asset('images/gallery/lecture-hall.jpg') }}"
                    data-lightbox-caption="Lecture Hall">
                    <img src="{{ asset('images/gallery/lecture-hall.jpg') }}" alt="Students in a lecture hall"
                        loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--convo"
                    data-lightbox-src="{{ asset('images/gallery/convocation.jpg') }}"
                    data-lightbox-caption="Convocation Day">
                    <img src="{{ asset('images/gallery/convocation.jpg') }}" alt="Graduates celebrating at convocation"
                        loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--convo--uni"
                    data-lightbox-src="{{ asset('images/gallery/uni.jpg') }}" data-lightbox-caption="Convocation Day">
                    <img src="{{ asset('images/gallery/uni.jpg') }}" alt="University interior view" loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--student-life"
                    data-lightbox-src="{{ asset('images/gallery/student-life.jpg') }}"
                    data-lightbox-caption="Student Life">
                    <img src="{{ asset('images/gallery/student-life.jpg') }}" alt="Students relaxing in campus courtyard"
                        loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--student-uni"
                    data-lightbox-src="{{ asset('images/gallery/student.jpg') }}" data-lightbox-caption="Student Life">
                    <img src="{{ asset('images/gallery/student.jpg') }}" alt="Students relaxing in campus courtyard"
                        loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--campus"
                    data-lightbox-src="{{ asset('images/gallery/campus-exterior.jpg') }}"
                    data-lightbox-caption="Campus Building">
                    <img src="{{ asset('images/gallery/campus-exterior.jpg') }}"
                        alt="University campus building exterior" loading="lazy">
                </button>

                <button type="button" class="pub-gallery__item pub-gallery__item--lab"
                    data-lightbox-src="{{ asset('images/gallery/computer-lab.jpg') }}"
                    data-lightbox-caption="Computer Lab">
                    <img src="{{ asset('images/gallery/computer-lab.jpg') }}" alt="Students working in a computer lab"
                        loading="lazy">
                </button>



                <button type="button" class="pub-gallery__item pub-gallery__item--campus-interior"
                    data-lightbox-src="{{ asset('images/gallery/campus-interior.jpg') }}"
                    data-lightbox-caption="Campus Interior">
                    <img src="{{ asset('images/gallery/campus-interior.jpg') }}" alt="University campus interior"
                        loading="lazy">
                </button>
            </div>
        </div>
    </section>

    <div class="pub-lightbox" id="pubLightbox" aria-hidden="true">
        <button type="button" class="pub-lightbox__close" id="pubLightboxClose" aria-label="Close">&times;</button>
        <img src="" alt="" class="pub-lightbox__img" id="pubLightboxImg">
        <p class="pub-lightbox__caption" id="pubLightboxCaption"></p>
    </div>

    <section class="pub-testimonials">
        <div class="pub-container">
            <div class="pub-section-head">
                <p class="pub-eyebrow">Student Voices</p>
                <h2>What Our Students Say</h2>
            </div>

            <div id="testimonialCarousel" class="carousel slide pub-testimonial-carousel" data-bs-ride="carousel"
                data-bs-interval="6000">
                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <div class="pub-testimonial">
                            <span class="pub-testimonial__avatar">SA</span>
                            <p class="pub-testimonial__quote">"The faculty here pushed me to think beyond the textbook. The
                                support from admission to graduation made all the difference."</p>
                            <p class="pub-testimonial__name">Sara Ahmed</p>
                            <p class="pub-testimonial__program">BS Computer Science</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="pub-testimonial">
                            <span class="pub-testimonial__avatar">HR</span>
                            <p class="pub-testimonial__quote">"Modern labs, approachable teachers, and a campus that
                                actually feels built for learning. I'd choose this program again."</p>
                            <p class="pub-testimonial__name">Hamza Raza</p>
                            <p class="pub-testimonial__program">BBA</p>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="pub-testimonial">
                            <span class="pub-testimonial__avatar">ZK</span>
                            <p class="pub-testimonial__quote">"Applying online was simple, and I always knew where my
                                application stood. Years later, I still feel that same clarity in my coursework."</p>
                            <p class="pub-testimonial__name">Zainab Khan</p>
                            <p class="pub-testimonial__program">BS Software Engineering</p>
                        </div>
                    </div>

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="prev">
                    <span class="pub-carousel__arrow" aria-hidden="true">&larr;</span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="next">
                    <span class="pub-carousel__arrow" aria-hidden="true">&rarr;</span>
                    <span class="visually-hidden">Next</span>
                </button>

                <div class="carousel-indicators pub-carousel__indicators">
                    <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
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
