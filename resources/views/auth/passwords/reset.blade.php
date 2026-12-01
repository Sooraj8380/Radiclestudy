@extends('layouts.app')

@section('title', 'Set New Password')

@section('content')
<div class="auth-card">
    <div style="text-align: center;">
        <span class="school-badge-header">
            🔒 Account Security
        </span>
    </div>

    <div class="auth-header">
        <h2>Set New Password</h2>
        <p>Please enter your new security password below</p>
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

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-wrapper">
                <input type="email" id="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required placeholder="user@school.edu">
                <span class="input-icon">✉️</span>
            </div>
            @error('email')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">New Password</label>
            <div class="input-wrapper">
                <input type="password" id="password" name="password" class="form-control" required placeholder="Minimum 8 characters">
                <span class="input-icon">🔒</span>
            </div>
            @error('password')
                <div class="error-message">⚠️ {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <div class="input-wrapper">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="Re-enter new password">
                <span class="input-icon">🔑</span>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">
            <span>Update Password</span> ➔
        </button>
    </form>
</div>
@endsection
