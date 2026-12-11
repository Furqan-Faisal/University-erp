<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University ERP Login</title>
    <meta name="description"
        content="Sign in to the University ERP staff and admin portal to manage academics, examinations, attendance, and records.">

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
                            <span class="material-symbols-outlined text-primary fs-1">school</span>
                        </div>
                        <h1 class="brand-title">Employee Portal</h1>
                        <p class="brand-subtitle">University ERP - Staff & Admin Access</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-4" style="font-size: 13px;">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf
                        <!-- Email Field -->
                        <div class="mb-3">
                            <label class="form-label-custom" for="email">Email Address</label>
                            <input class="glass-input" name="email" id="email" value="{{ old('email') }}"
                                placeholder="admin@university.edu" required autofocus type="email" />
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
                            <button class="btn-custom btn-primary-custom btn-bloom" type="submit">
                                Sign in as Employee
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('student.login') }}" class="forgot-link" style="font-size: 14px;">Are you
                                a student? Login here</a>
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
