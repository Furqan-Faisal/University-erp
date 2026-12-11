@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm" style="width: 380px;">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">Forgot Password</h4>
            <p class="text-muted small text-center">Enter your Registration Number or Email — we'll send a reset link to the email on file.</p>

            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Registration Number or Email</label>
                    <input type="text" name="identifier" class="form-control" value="{{ old('identifier') }}" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
            </form>
        </div>
    </div>
</div>
@endsection
