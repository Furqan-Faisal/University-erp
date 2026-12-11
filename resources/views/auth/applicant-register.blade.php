@extends('layouts.public')

@section('title', 'Create Account — University ERP')

@section('content')
<section class="pub-auth">
    <div class="pub-container">
        <div class="pub-auth-card">
            <div class="pub-auth-card__brand">
                <div class="pub-auth-card__seal">UE</div>
                <h2>University ERP</h2>
                <p>Create your applicant account to apply online, upload documents, and track your application status — all in one place.</p>
                <ul class="pub-auth-card__benefits">
                    <li>Apply to multiple programs</li>
                    <li>Track your status anytime</li>
                    <li>Get notified by email at every step</li>
                </ul>
            </div>

            <div class="pub-auth-card__form">
                <h3>Create Your Account</h3>
                <p class="pub-auth-card__subtitle">Already have an account? <a href="{{ route('applicant.login') }}">Log in</a></p>

                @if ($errors->any())
                    <div class="pub-alert pub-alert--error">Please fix the errors below and try again.</div>
                @endif

                <form method="POST" action="{{ route('applicant.register.submit') }}">
                    @csrf

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            @error('last_name') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pub-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <span class="pub-form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="pub-form-group">
                        <label for="phone">Phone Number (optional)</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                    </div>

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                            @error('password') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>

                    <button type="submit" class="pub-btn pub-btn--gold pub-btn--block">Create Account &amp; Continue</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
