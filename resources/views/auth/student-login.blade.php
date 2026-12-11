<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University ERP - Student Login</title>
    <meta name="description"
        content="Sign in to the University ERP student portal to view attendance, results, fee challans, and your timetable.">

    <!-- Preload the hero background image so it doesn't compete for bandwidth (helps LCP) -->
    <link rel="preload" as="image" href="{{ asset('images/bg.webp') }}" fetchpriority="high">

    <!-- Fonts (Inter + Material Symbols in one request, with preconnect) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="login-page">
    <div class="layout-container">
        <!-- Full-bleed background image -->
        <div class="bg-image"></div>
        <!-- Subtle dark overlay for readability -->
        <div class="bg-overlay"></div>

        <!-- Centered Login Container -->
        <div class="content-container">
            <!-- Premium Login Card -->
            <div class="glass-card animate-fade-in" style="animation-delay: 0.1s;">
                <div class="animate-float" style="animation-duration: 10s;">
                    <!-- Brand Header -->
                    <div class="d-flex flex-column align-items-center mb-4">
                        <div class="logo-box">
                            <span class="material-symbols-outlined text-success fs-1">local_library</span>
                        </div>
                        <h1 class="brand-title">Student Portal</h1>
                        <p class="brand-subtitle">University ERP - Student Access</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-4" style="font-size: 13px;">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="{{ route('student.login.submit') }}">
                        @csrf
                        <!-- Email Field -->
                        <div class="mb-3">
                            <label class="form-label">Registration Number</label>
                            <input type="text" name="registration_no"
                                class="form-control @error('registration_no') is-invalid @enderror"
                                value="{{ old('registration_no') }}" placeholder="e.g. SU-BSCS-F26-0001" required
                                autofocus>
                            @error('registration_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label class="form-label-custom" for="password">Password</label>
                            <div class="password-wrapper">
                                <input class="glass-input" name="password" id="password" placeholder="••••••••"
                                    required type="password" />
                                <button aria-label="Toggle password visibility" class="toggle-password"
                                    onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'; this.querySelector('span').innerText=p.type==='password'?'visibility':'visibility_off';"
                                    type="button">
                                    <span class="material-symbols-outlined">visibility</span>
                                </button>
                            </div>
                        </div>

                        <!-- Options Row -->
                        <div class="d-flex align-items-center justify-content-between mb-3 pt-1">
                            <div class="d-flex align-items-center">
                                <input class="checkbox-custom" name="remember" id="remember-me" type="checkbox" />
                                <label class="remember-text" for="remember-me">
                                    Remember me
                                </label>
                            </div>
                            <div class="text-center mt-3">
                                <a href="{{ route('password.request') }}" class="small">Reset your password?</a>
                            </div>
                        </div>

                        <!-- Primary Action -->
                        <div class="pt-2">
                            <button class="btn-custom btn-primary-custom btn-bloom" style="background: #10b981;"
                                type="submit">
                                Sign in as Student
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('login') }}" class="forgot-link text-success" style="font-size: 14px;">Are
                                you an employee? Login here</a>
                        </div>
                    </form>

                    <!-- Footer -->
                    <div class="footer-text">
                        © 2026 University ERP System
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
