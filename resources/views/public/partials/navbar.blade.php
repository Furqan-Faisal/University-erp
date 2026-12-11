<header class="pub-navbar" id="pubNavbar">
    <div class="pub-container pub-navbar__inner">

        <a href="{{ route('home') }}" class="pub-brand">
            <span class="pub-brand__seal">UE</span>
            <span class="pub-brand__text">University <em>ERP</em></span>
        </a>

        <nav class="pub-nav" id="pubNav">
            <a href="{{ route('home') }}"
                class="pub-nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('public.about') }}"
                class="pub-nav__link {{ request()->routeIs('public.about') ? 'is-active' : '' }}">About</a>
            <a href="{{ route('public.faculties.index') }}"
                class="pub-nav__link {{ request()->routeIs('public.faculties.index') ? 'is-active' : '' }}">Faculties
                &amp; Programs</a>
            <a href="{{ route('public.admissions') }}"
                class="pub-nav__link {{ request()->routeIs('public.admissions') ? 'is-active' : '' }}">Admissions</a>
            <a href="{{ route('public.contact') }}"
                class="pub-nav__link {{ request()->routeIs('public.contact') ? 'is-active' : '' }}">Contact</a>

            <div class="pub-nav__portal-mobile">
                <a href="{{ route('login') }}" class="pub-nav__link">Staff / Admin Login</a>
                <a href="{{ route('student.login') }}" class="pub-nav__link">Student Login</a>
            </div>
        </nav>

        <div class="pub-navbar__actions">
            @auth('applicant')
                <a href="{{ route('applicant.dashboard') }}" class="pub-nav__link">My Applications</a>
            @endauth
            <div class="pub-portal" id="pubPortal">

                <button type="button" class="pub-portal__toggle" id="pubPortalToggle" aria-expanded="false"
                    aria-controls="pubPortalMenu">
                    Portal Login <span class="pub-portal__caret" aria-hidden="true">&#9662;</span>
                </button>
                <div class="pub-portal__menu" id="pubPortalMenu">
                    <a href="{{ route('login') }}">Staff / Admin Login</a>
                    <a href="{{ route('student.login') }}">Student Login</a>
                </div>
            </div>
            <a href="{{ route('public.admissions') }}" class="pub-btn pub-btn--gold">Apply Now</a>
        </div>

        <button type="button" class="pub-navbar__burger" id="pubBurger" aria-label="Toggle menu" aria-expanded="false"
            aria-controls="pubNav">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
