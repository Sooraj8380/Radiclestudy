@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="auth-card">
    <div style="text-align: center;">
        <span class="school-badge-header">
            🔑 Password Recovery
        </span>
    </div>

    <div class="auth-header">
        <h2>Reset Password</h2>
        <p>Enter your school email to receive a password reset link</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            <span>✅</span> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <span>⚠️</span> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-wrapper">
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="user@school.edu">
                <span class="input-icon">✉️</span>
            </div>
            @error('email')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">
            <span>Send Reset Link</span> ➔
        </button>
    </form>

    <div class="auth-footer-text">
        Remembered your password? <a href="{{ route('login') }}">Back to Login</a>
    </div>
</div>
@endsection
