@extends('layouts.public')

@section('title', 'Applicant Login — University ERP')

@section('content')
<section class="pub-auth">
    <div class="pub-container">
        <div class="pub-auth-card">
            <div class="pub-auth-card__brand">
                <div class="pub-auth-card__seal">UE</div>
                <h2>University ERP</h2>
                <p>Log in to continue your application, upload documents, or check your admission status.</p>
                <ul class="pub-auth-card__benefits">
                    <li>Apply to multiple programs</li>
                    <li>Track your status anytime</li>
                    <li>Get notified by email at every step</li>
                </ul>
            </div>

            <div class="pub-auth-card__form">
                <h3>Welcome Back</h3>
                <p class="pub-auth-card__subtitle">New applicant? <a href="{{ route('applicant.register') }}">Create an account</a></p>

                @if(session('info'))
                    <div class="pub-alert pub-alert--info">{{ session('info') }}</div>
                @endif
                @if ($errors->any())
                    <div class="pub-alert pub-alert--error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('applicant.login.submit') }}">
                    @csrf

                    <div class="pub-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="pub-form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <label class="pub-checkbox" style="margin-bottom: 20px;">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>

                    <button type="submit" class="pub-btn pub-btn--gold pub-btn--block">Log In</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
