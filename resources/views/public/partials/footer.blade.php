<footer class="pub-footer">
    <div class="pub-container pub-footer__grid">

        <div class="pub-footer__brand">
            <span class="pub-brand__text pub-brand__text--light">University <em>ERP</em></span>
            <p class="pub-footer__tagline">Shaping tomorrow's leaders through accredited programs, dedicated faculty, and
                a campus built for ambition.</p>
        </div>

        <div class="pub-footer__col">
            <h6 class="pub-footer__heading">Explore</h6>
            <a href="/about">About University</a>
            <a href="{{ route('public.faculties.index') }}">Faculties &amp; Programs</a>
            <a href="{{ route('public.admissions') }}">Admissions</a>
            <a href="{{ route('public.contact') }}">Contact Us</a>
        </div>

        <div class="pub-footer__col">
            <h6 class="pub-footer__heading">Admissions</h6>
            <a href="/admissions">How to Apply</a>
            <a href="/admissions">Apply Online</a>
            <a href="/admissions">Track Application</a>
        </div>

        <div class="pub-footer__col">
            <h6 class="pub-footer__heading">Portals</h6>
            <a href="{{ route('login') }}">Staff / Admin Login</a>
            <a href="{{ route('student.login') }}">Student Login</a>
        </div>

        <div class="pub-footer__col">
            <h6 class="pub-footer__heading">Contact</h6>
            <p class="pub-footer__contact-line">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 0118 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                University Road, City, Pakistan
            </p>
            <p class="pub-footer__contact-line">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path
                        d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z" />
                </svg>
                +92 300 0000000
            </p>
            <p class="pub-footer__contact-line">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="4" width="20" height="16" rx="2" />
                    <path d="M22 6l-10 7L2 6" />
                </svg>
                admissions@universityerp.edu.pk
            </p>
        </div>

    </div>

    <div class="pub-container pub-footer__bottom">
        <span>&copy; {{ date('Y') }} University ERP. All rights reserved.</span>
        <span class="pub-footer__divider" aria-hidden="true">&#9670;</span>
        <span>Built with care for tomorrow's scholars.</span>
    </div>
</footer>
