document.addEventListener('DOMContentLoaded', function () {
    var navbar = document.getElementById('pubNavbar');
    var burger = document.getElementById('pubBurger');
    var nav = document.getElementById('pubNav');
    var portalToggle = document.getElementById('pubPortalToggle');
    var portalMenu = document.getElementById('pubPortalMenu');

    function handleScroll() {
        if (window.scrollY > 40) {
            navbar.classList.add('is-scrolled');
        } else if (!nav.classList.contains('is-open')) {
            navbar.classList.remove('is-scrolled');
        }
    }
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });

    if (burger && nav) {
        burger.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navbar.classList.toggle('is-scrolled', isOpen || window.scrollY > 40);
        });
    }

    if (portalToggle && portalMenu) {
        portalToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            var isOpen = portalMenu.classList.toggle('is-open');
            portalToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!portalMenu.contains(e.target) && e.target !== portalToggle) {
                portalMenu.classList.remove('is-open');
                portalToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Hero background crossfade slider
    var heroBg = document.getElementById('pubHeroBg');
    if (heroBg) {
        var heroImgs = heroBg.querySelectorAll('.pub-hero__bg-img');
        var heroPrefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (heroImgs.length > 1 && !heroPrefersReducedMotion) {
            var heroIndex = 0;
            setInterval(function () {
                heroImgs[heroIndex].classList.remove('is-active');
                heroIndex = (heroIndex + 1) % heroImgs.length;
                heroImgs[heroIndex].classList.add('is-active');
            }, 5000);
        }
    }

    // Stats count-up
    var statEls = document.querySelectorAll('.pub-stats__number');
    if (statEls.length) {
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var animateCount = function (el) {
            var target = parseInt(el.getAttribute('data-count-target'), 10) || 0;
            if (prefersReducedMotion || target === 0) {
                el.textContent = target + '+';
                return;
            }
            var duration = 1200;
            var startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / duration, 1);
                el.textContent = Math.floor(progress * target) + '+';
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = target + '+';
                }
            }
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCount(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 });

            statEls.forEach(function (el) { observer.observe(el); });
        } else {
            statEls.forEach(function (el) { animateCount(el); });
        }
    }

    // Gallery lightbox
    var lightbox = document.getElementById('pubLightbox');
    var lightboxImg = document.getElementById('pubLightboxImg');
    var lightboxCaption = document.getElementById('pubLightboxCaption');
    var lightboxClose = document.getElementById('pubLightboxClose');
    var galleryTriggers = document.querySelectorAll('[data-lightbox-src]');

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        lightboxImg.src = '';
        document.body.style.overflow = '';
    }

    galleryTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            lightboxImg.src = trigger.getAttribute('data-lightbox-src');
            lightboxImg.alt = trigger.getAttribute('data-lightbox-caption') || '';
            lightboxCaption.textContent = trigger.getAttribute('data-lightbox-caption') || '';
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        });
    });

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }
    if (lightbox) {
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLightbox();
        });
    }

    // Faculties page — tab switching
    var facultyTabs = document.querySelectorAll('.pub-tab[data-tab-target]');
    var facultyPanels = document.querySelectorAll('.pub-faculty-panel');
    facultyTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            facultyTabs.forEach(function (t) { t.classList.remove('is-active'); });
            facultyPanels.forEach(function (p) { p.classList.remove('is-active'); });
            tab.classList.add('is-active');
            var target = document.getElementById(tab.getAttribute('data-tab-target'));
            if (target) target.classList.add('is-active');
        });
    });

    // Faculties page — department accordion
    var deptToggles = document.querySelectorAll('.pub-dept-item__toggle');
    deptToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            var item = toggle.closest('.pub-dept-item');
            var body = item.querySelector('.pub-dept-item__body');
            var isOpen = item.classList.contains('is-open');

            if (isOpen) {
                body.style.maxHeight = '0px';
                item.classList.remove('is-open');
            } else {
                item.classList.add('is-open');
                body.style.maxHeight = body.scrollHeight + 'px';
            }
        });
    });

    // Apply Online — multi-step form
    var applyForm = document.getElementById('pubApplyForm');
    if (applyForm) {
        var formSteps = applyForm.querySelectorAll('.pub-form-step');
        var stepperItems = document.querySelectorAll('.pub-apply__step');
        var backBtn = document.getElementById('pubFormBack');
        var nextBtn = document.getElementById('pubFormNext');
        var submitBtn = document.getElementById('pubFormSubmit');
        var currentStep = 1;
        var totalSteps = formSteps.length;

        function showStep(step) {
            formSteps.forEach(function (s) {
                s.classList.toggle('is-active', parseInt(s.getAttribute('data-form-step'), 10) === step);
            });
            stepperItems.forEach(function (s) {
                var n = parseInt(s.getAttribute('data-step'), 10);
                s.classList.toggle('is-active', n === step);
                s.classList.toggle('is-complete', n < step);
            });

            backBtn.style.visibility = step === 1 ? 'hidden' : 'visible';
            nextBtn.style.display = step === totalSteps ? 'none' : 'inline-flex';
            submitBtn.style.display = step === totalSteps ? 'inline-flex' : 'none';

            if (step === totalSteps) {
                populateReview();
            }
        }

        function validateStep(step) {
            var stepEl = applyForm.querySelector('[data-form-step="' + step + '"]');
            var requiredFields = stepEl.querySelectorAll('[required]');
            for (var i = 0; i < requiredFields.length; i++) {
                if (!requiredFields[i].checkValidity()) {
                    requiredFields[i].reportValidity();
                    return false;
                }
            }
            return true;
        }

        function populateReview() {
            var firstName = document.getElementById('first_name').value;
            var lastName = document.getElementById('last_name').value;
            var email = document.getElementById('email').value;
            var phone = document.getElementById('phone').value;
            var qualification = document.getElementById('previous_qualification').value;
            var programSelect = document.getElementById('program_id');
            var programText = programSelect.selectedIndex >= 0 ? programSelect.options[programSelect.selectedIndex].text : '—';

            document.getElementById('reviewName').textContent = (firstName + ' ' + lastName).trim() || '—';
            document.getElementById('reviewEmail').textContent = email || '—';
            document.getElementById('reviewPhone').textContent = phone || '—';
            document.getElementById('reviewProgram').textContent = programSelect.value ? programText : '—';
            document.getElementById('reviewQualification').textContent = qualification || '—';
        }

        nextBtn.addEventListener('click', function () {
            if (!validateStep(currentStep)) return;
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
                window.scrollTo({ top: applyForm.offsetTop - 120, behavior: 'smooth' });
            }
        });

        backBtn.addEventListener('click', function () {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
                window.scrollTo({ top: applyForm.offsetTop - 120, behavior: 'smooth' });
            }
        });

        // File upload filename display
        applyForm.querySelectorAll('input[type="file"]').forEach(function (input) {
            input.addEventListener('change', function () {
                var targetId = input.getAttribute('data-filename-target');
                var targetEl = document.getElementById(targetId);
                if (targetEl) {
                    targetEl.textContent = input.files.length ? input.files[0].name : 'No file chosen';
                }
            });
        });

        showStep(currentStep);
    }



});
