<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Staff & Faculty Academic Portal | {{ config('app.name', 'Radicle Study') }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('user_assets/img/favicon.png') }}" type="image/png">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Institutional Brand Colors */
            --inst-primary-dark: #074326;
            --inst-primary: #0B5D36;
            --inst-primary-light: #127947;
            --inst-accent-gold: #D97706;
            --inst-accent-amber: #F59E0B;
            --inst-cream-bg: #F7FAF6;
            --inst-surface: #FFFFFF;
            --inst-surface-muted: #F0F4EF;
            
            /* Text & Neutral Hierarchy */
            --text-heading: #0F291E;
            --text-body: #334E43;
            --text-muted: #64748B;
            --text-light: #F8FAFC;
            
            /* Borders & Elevation */
            --border-subtle: #E2E8F0;
            --border-focus: #0B5D36;
            --shadow-subtle: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-card: 0 20px 40px -15px rgba(11, 93, 54, 0.12), 0 0 1px 1px rgba(11, 93, 54, 0.05);
            --shadow-btn: 0 10px 20px -5px rgba(11, 93, 54, 0.35);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--inst-cream-bg);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Institutional Mini-Bar */
        .portal-topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.65rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 40;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #E8F5EC;
            color: var(--inst-primary);
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.3rem 0.7rem;
            border-radius: 9999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .topbar-badge .status-dot {
            width: 7px;
            height: 7px;
            background-color: #10B981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.15); }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .topbar-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .topbar-link:hover {
            color: var(--inst-primary);
        }

        /* Split-Layout Wrapper */
        .portal-wrapper {
            flex: 1;
            display: flex;
            min-height: calc(100vh - 54px);
        }

        /* LEFT: Institutional Brand Side */
        .portal-showcase {
            flex: 1;
            background: linear-gradient(145deg, #074326 0%, #0B5D36 45%, #05331C 100%);
            color: #FFFFFF;
            padding: 3.5rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        /* Background Watermark & Academy Pattern */
        .showcase-bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(245, 158, 11, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 90% 85%, rgba(18, 121, 71, 0.35) 0%, transparent 45%);
            pointer-events: none;
            z-index: 1;
        }

        .showcase-grid-overlay {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 1;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            max-width: 480px;
        }

        .institution-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1.5rem;
        }

        .institution-logo-wrap {
            background: #FFFFFF;
            padding: 0.4rem 1rem;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 220px;
            height: 82px;
            overflow: hidden;
            transition: transform 0.25s ease;
        }

        .institution-logo-wrap:hover {
            transform: translateY(-2px);
        }

        .institution-logo-wrap img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            transform: scale(2.4);
            transform-origin: center center;
            display: block;
            object-fit: contain;
        }

        .institution-text-wrap h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            line-height: 1.2;
            margin: 0;
        }

        .institution-text-wrap p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.82);
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 0.45rem;
        }

        /* Security Notice on Left Showcase */
        .showcase-security-notice {
            margin-top: 2.25rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 0.9rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-align: left;
            max-width: 440px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .security-notice-icon {
            font-size: 1.25rem;
            flex-shrink: 0;
            line-height: 1;
        }

        .security-notice-text {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.45;
            margin: 0;
            font-weight: 500;
        }

        /* RIGHT: Authentication Side */
        .portal-auth-side {
            flex: 1;
            background: var(--inst-cream-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            position: relative;
        }

        .auth-container {
            width: 100%;
            max-width: 480px;
            animation: fadeIn 0.45s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Institutional Form Card */
        .auth-form-card {
            background: #FFFFFF;
            border: 1px solid rgba(11, 93, 54, 0.08);
            border-radius: 20px;
            padding: 2.75rem 2.5rem;
            box-shadow: var(--shadow-card);
            position: relative;
        }

        /* Top Crest Accent Line */
        .auth-form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 4px;
            background: linear-gradient(90deg, #0B5D36, #2E8B57, #F59E0B);
            border-radius: 4px 4px 0 0;
        }

        .auth-header {
            margin-bottom: 1.75rem;
            text-align: left;
        }

        .auth-header-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #E8F5EC;
            color: var(--inst-primary);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
            border: 1px solid rgba(11, 93, 54, 0.15);
        }

        .auth-header h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.02em;
            margin-bottom: 0.4rem;
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.45;
        }

        /* Role Scope Selector Badges */
        .role-badges-row {
            display: flex;
            gap: 0.6rem;
            margin-bottom: 1.4rem;
        }

        .role-badge-item {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.55rem 0.6rem;
            background: #F8FAF8;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-body);
            transition: all 0.2s ease;
        }

        .role-badge-item.active {
            background: #E8F5EC;
            border-color: rgba(11, 93, 54, 0.3);
            color: var(--inst-primary-dark);
        }

        /* Institutional Help Notice */
        .instruction-notice {
            background: #F4FBF7;
            border-left: 3px solid var(--inst-primary);
            border-radius: 0 8px 8px 0;
            padding: 0.75rem 0.9rem;
            margin-bottom: 1.5rem;
            font-size: 0.82rem;
            color: #1F382B;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
        }

        .instruction-notice .notice-icon {
            font-size: 1.05rem;
            flex-shrink: 0;
            margin-top: -1px;
        }

        .instruction-notice strong {
            color: var(--inst-primary-dark);
        }

        /* Alerts */
        .alert {
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.87rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            line-height: 1.4;
        }

        .alert-success {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }

        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.35rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0.45rem;
            letter-spacing: -0.01em;
        }

        .form-label .required-mark {
            color: #DC2626;
            margin-left: 2px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 1rem;
            color: #94A3B8;
            font-size: 1rem;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .form-control {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.85rem;
            border: 1.5px solid #CBD5E1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.93rem;
            color: var(--text-heading);
            background: #FFFFFF;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--inst-primary);
            box-shadow: 0 0 0 3.5px rgba(11, 93, 54, 0.12);
        }

        .form-control::placeholder {
            color: #94A3B8;
            font-size: 0.88rem;
        }

        .input-wrapper:focus-within .input-icon-left {
            color: var(--inst-primary);
        }

        /* Password Eye Toggle */
        .toggle-password-btn {
            position: absolute;
            right: 0.85rem;
            background: none;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 0.35rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            border-radius: 6px;
            transition: color 0.2s;
        }

        .toggle-password-btn:hover {
            color: var(--inst-primary);
        }

        .error-hint {
            color: #DC2626;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* Checkbox & Forgot Password Row */
        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.6rem;
            font-size: 0.86rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
            color: var(--text-body);
        }

        .checkbox-container input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: var(--inst-primary);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--inst-primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: var(--inst-primary-dark);
            text-decoration: underline;
        }

        /* Primary Institutional Button */
        .btn-submit {
            width: 100%;
            padding: 0.95rem 1.5rem;
            background: linear-gradient(135deg, #0B5D36 0%, #074326 100%);
            border: none;
            border-radius: 10px;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.96rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            cursor: pointer;
            box-shadow: var(--shadow-btn);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.18), transparent);
            transform: skewX(-20deg);
            transition: left 0.75s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -5px rgba(11, 93, 54, 0.45);
            background: linear-gradient(135deg, #107545 0%, #0B5D36 100%);
        }

        .btn-submit:hover::after {
            left: 140%;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Divider & Portal Switch */
        .portal-switch-box {
            margin-top: 1.6rem;
            padding-top: 1.35rem;
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .switch-link {
            color: var(--inst-primary);
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-left: 0.3rem;
            transition: all 0.2s;
        }

        .switch-link:hover {
            color: var(--inst-primary-dark);
            transform: translateX(2px);
        }

        /* Institutional Footer Note */
        .portal-auth-footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.78rem;
            color: #94A3B8;
            line-height: 1.5;
        }

        .portal-auth-footer .security-shield {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            color: var(--inst-primary);
            font-weight: 600;
        }

        /* Mobile & Tablet Responsiveness */
        @media (max-width: 1024px) {
            .portal-wrapper {
                flex-direction: column;
            }

            .portal-showcase {
                padding: 2.75rem 1.5rem;
                flex: none;
            }

            .portal-auth-side {
                padding: 2.5rem 1.25rem;
            }
        }

        @media (max-width: 640px) {
            .portal-topbar {
                padding: 0.6rem 1rem;
            }

            .topbar-badge {
                font-size: 0.7rem;
            }

            .portal-showcase {
                padding: 2rem 1.25rem;
            }

            .institution-logo-wrap {
                width: 195px;
                height: 74px;
                padding: 0.35rem 0.75rem;
            }

            .institution-logo-wrap img {
                transform: scale(2.2);
            }

            .institution-text-wrap h1 {
                font-size: 1.75rem;
            }

            .auth-form-card {
                padding: 2rem 1.35rem;
                border-radius: 16px;
            }

            .auth-header h2 {
                font-size: 1.45rem;
            }

            .form-meta-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
        }
    </style>
</head>
<body>

  

    <!-- MAIN TWO-COLUMN SPLIT PORTAL -->
    <main class="portal-wrapper">
        
        <!-- LEFT: INSTITUTION BRAND & SECURITY NOTICE -->
        <section class="portal-showcase" aria-label="Institution Information">
            <div class="showcase-bg-pattern"></div>
            <div class="showcase-grid-overlay"></div>

            <div class="showcase-content">
                <!-- Admin Panel Logo & Brand Identity -->
                <div class="institution-brand">
                    <div class="institution-logo-wrap">
                        <img src="{{ asset('admin_assets/img/logo.backup.png') }}" alt="Radicle Study Admin Panel">
                    </div>
                    <div class="institution-text-wrap">
                        <h1>Radicle Study</h1>
                        <p>Admin & Faculty Portal</p>
                    </div>
                </div>

                <!-- Security & Compliance Notice -->
                <div class="showcase-security-notice">
                    <span class="security-notice-icon">🛡️</span>
                    <p class="security-notice-text">
                        Authorized institutional staff only. All administrative access events are monitored and logged.
                    </p>
                </div>
            </div>
        </section>

        <!-- RIGHT: ADMIN & FACULTY AUTHENTICATION TERMINAL -->
        <section class="portal-auth-side" aria-label="Staff Sign In Form">
            <div class="auth-container">
                <div class="auth-form-card">
                    
                    <!-- Header -->
                    <div class="auth-header">
                        <div class="auth-header-pill">
                            <span>🛡️</span> Admin & Faculty Portal
                        </div>
                        <p>Authenticate with your institutional credentials to access your console.</p>
                    </div>

                    <!-- Role Guidance Indicators -->
                    <div class="role-badges-row">
                        <div class="role-badge-item active" title="Administrator Access">
                            <span>🛡️</span> Administrator
                        </div>
                        <div class="role-badge-item active" title="Faculty & Teaching Staff Access">
                            <span>👨‍🏫</span> Faculty Staff
                        </div>
                    </div>

                   
                    <!-- Status Notification (Success) -->
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            <span>✅</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <span>⚠️</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login.store') }}" novalidate>
                        @csrf

                        <!-- Field: Institutional Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">
                                Institutional Email Address <span class="required-mark">*</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon-left">✉️</span>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="email"
                                       placeholder="admin@radicle.edu or faculty@radicle.edu">
                            </div>
                            @error('email')
                                <div class="error-hint">
                                    <span>⚠️</span> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Field: Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                Account Password <span class="required-mark">*</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon-left">🔒</span>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       required 
                                       autocomplete="current-password"
                                       placeholder="••••••••">
                                <button type="button" 
                                        class="toggle-password-btn" 
                                        id="togglePasswordBtn" 
                                        aria-label="Toggle password visibility"
                                        title="Show / Hide Password">
                                    <span id="eyeIcon">👁️</span>
                                </button>
                            </div>
                            @error('password')
                                <div class="error-hint">
                                    <span>⚠️</span> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Options: Remember Me & Forgot Password -->
                        <div class="form-meta-row" style="justify-content: flex-end;">
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot Password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span>Sign In to Staff Terminal</span>
                            <span style="font-size: 1.1rem; line-height: 1;">➔</span>
                        </button>
                    </form>

                   

                </div>

                <!-- Footer Security & Compliance -->
                <div class="portal-auth-footer">
                    <span class="security-shield">
                        <span>🛡️</span> Protected by Institutional Multi-Tier Security
                    </span>
                </div>
            </div>
        </section>
    </main>

    <!-- INTERACTIVE JAVASCRIPT & BACK NAVIGATION PROTECTION -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Show / Hide Password Toggle
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (toggleBtn && passwordInput && eyeIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeIcon.textContent = isPassword ? '🙈' : '👁️';
                });
            }

            // Button Feedback on submit
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function () {
                    submitBtn.style.opacity = '0.85';
                    submitBtn.querySelector('span').textContent = 'Authenticating Staff...';
                });
            }
        });

        // Force reload if restored from cache or back-navigation
        window.addEventListener('pageshow', function (event) {
            var isBackNavigation = event.persisted || 
                (typeof window.performance !== "undefined" && window.performance.navigation && window.performance.navigation.type === 2);
            
            if (!isBackNavigation && window.performance && window.performance.getEntriesByType) {
                var navEntries = window.performance.getEntriesByType('navigation');
                if (navEntries.length > 0 && navEntries[0].type === 'back_forward') {
                    isBackNavigation = true;
                }
            }
            
            if (isBackNavigation) {
                window.location.reload(true);
            }
        });

        // Prevent back navigation to protected inner pages once logged out
        if (window.history && window.history.pushState) {
            window.history.pushState(null, null, window.location.href);
            window.onpopstate = function () {
                window.history.pushState(null, null, window.location.href);
            };
        }
    </script>
</body>
</html>
