@extends('layouts.app')

@section('title', 'Admin Registration')

@section('content')
<div class="auth-card" style="max-width: 500px;">
    <div style="text-align: center;">
        <span class="school-badge-header">
            🛡️ Admin Portal Registration
        </span>
    </div>

    <div class="auth-header">
        <h2>RADICLE STUDY</h2>
        <p>Create a secure administrator account for Radicle Academy</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            <span>✅</span> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <span>⚠️</span> Please fix the validation errors below.
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Full Name</label>
            <div class="input-wrapper">
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Admin Full Name">
                <span class="input-icon">👤</span>
            </div>
            @error('name')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-wrapper">
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@school.edu">
                <span class="input-icon">✉️</span>
            </div>
            @error('email')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <div class="input-wrapper">
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                <span class="input-icon">🔒</span>
            </div>
            @error('password')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-wrapper">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="Re-enter password">
                <span class="input-icon">🔑</span>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">
            <span>Create Admin Account</span> ➔
        </button>
    </form>

    <div class="auth-footer-text">
        Already registered? <a href="{{ route('login') }}">Sign In</a>
    </div>
</div>
@endsection
