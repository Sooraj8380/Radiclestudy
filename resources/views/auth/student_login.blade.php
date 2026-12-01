<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Academic Portal | {{ config('app.name', 'Radicle Study') }}</title>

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
            gap: 0.4rem;
            background: #E8F5EC;
            color: var(--inst-primary);
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.28rem 0.65rem;
            border-radius: 9999px;
            letter-spacing: 0.03em;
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

        
      

        /* Split-Layout Wrapper */
        .portal-wrapper {
            flex: 1;
            display: flex;
            min-height: calc(100vh - 54px);
        }

        /* LEFT: Institutional Showcase Side */
        .portal-showcase {
            flex: 1.1;
            background: linear-gradient(145deg, #074326 0%, #0B5D36 45%, #05331C 100%);
            color: #FFFFFF;
            padding: 3.5rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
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
            max-width: 580px;
        }

        .institution-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2.75rem;
        }

        .institution-logo-wrap {
            background: #FFFFFF;
            padding: 0.5rem 0.85rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .institution-logo-wrap img {
            height: 38px;
            width: auto;
            display: block;
        }

        .institution-text-wrap h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #FFFFFF;
            line-height: 1.2;
        }

        .institution-text-wrap p {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        /* Hero Text & Features */
        .showcase-hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(245, 158, 11, 0.16);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #FDE68A;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.35rem 0.8rem;
            border-radius: 9999px;
            margin-bottom: 1.25rem;
        }

        .showcase-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.45rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            color: #FFFFFF;
        }

        .showcase-title span {
            color: #FBBF24;
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 0.98rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Institutional Academic Pillars */
        .pillars-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2.5rem;
        }

        .pillar-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 1rem 1.15rem;
            transition: all 0.25s ease;
        }

        .pillar-card:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(245, 158, 11, 0.35);
            transform: translateY(-2px);
        }

        .pillar-icon-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.25rem;
            margin-bottom: 0.35rem;
        }

        .pillar-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: #FFFFFF;
        }

        .pillar-sub {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.72);
            line-height: 1.35;
        }

        /* Accreditation Strip */
        .showcase-accreditation {
            position: relative;
            z-index: 2;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .accreditation-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 600;
        }

        .accreditation-badges {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .accreditation-badge {
            background: rgba(255, 255, 255, 0.92);
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .accreditation-badge img {
            height: 22px;
            width: auto;
            display: block;
        }

        .showcase-support {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .showcase-support a {
            color: #FDE68A;
            text-decoration: none;
            font-weight: 600;
        }

        .showcase-support a:hover {
            text-decoration: underline;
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

        .instruction-notice code {
            background: #E1EFE6;
            color: var(--inst-primary-dark);
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: monospace;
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
                padding: 2.5rem 2rem;
                flex: none;
            }

            .showcase-content {
                max-width: 100%;
            }

            .showcase-title {
                font-size: 2rem;
            }

            .pillars-grid {
                grid-template-columns: 1fr 1fr;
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

            .showcase-title {
                font-size: 1.6rem;
            }

            .pillars-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .showcase-accreditation {
                flex-direction: column;
                align-items: flex-start;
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
        
        <!-- LEFT: INSTITUTION SHOWCASE & ACCREDITATION -->
        <section class="portal-showcase" aria-label="Institution Information">
            <div class="showcase-bg-pattern"></div>
            <div class="showcase-grid-overlay"></div>

            <div class="showcase-content">
                <!-- Institution Brand Identity -->
                <div class="institution-brand">
                    <div class="institution-logo-wrap">
                        <img src="{{ asset('user_assets/img/logo.png') }}" alt="Radicle Study">
                    </div>
                    <div class="institution-text-wrap">
                        <h1>Radicle Study</h1>
                        <p>Academic Information System</p>
                    </div>
                </div>

                <!-- Showcase Intro -->
                <div class="showcase-hero-tag">
                    <span>✨</span> Official Student Learning Gateway
                </div>

                <h2 class="showcase-title">
                    Cultivating Scholars.<br>
                    <span>Achieving Global Excellence.</span>
                </h2>

                <p class="showcase-desc">
                    Welcome to the Radicle Study student terminal. Sign in to access your individualized curriculum modules, scheduled interactive sessions, subject syllabi, and official academic records.
                </p>

                <!-- Academic Pillars / Features -->
                <div class="pillars-grid">
                    <div class="pillar-card">
                        <div class="pillar-icon-row">
                            <span>📚</span>
                            <span class="pillar-title">Curriculum Materials</span>
                        </div>
                        <p class="pillar-sub">Access Cambridge IGCSE, Edexcel & CBSE verified course units.</p>
                    </div>

                    <div class="pillar-card">
                        <div class="pillar-icon-row">
                            <span>📅</span>
                            <span class="pillar-title">Live Schedules</span>
                        </div>
                        <p class="pillar-sub">Real-time timetable, batch updates, and tuition sessions.</p>
                    </div>
                </div>
            </div>

            <!-- Footer Accreditation & Helpline -->
            <div class="showcase-accreditation">
                <div>
                    <div class="showcase-support"> 
                        <a href="{{ route('index') }}" class="text-black" title="Radicle Study Home">
                            <span>🏛️</span> Institution Main Campus
                        </a>
                    </div>
                </div>

                <div class="showcase-support">
                    <p style="margin-top: 6px; color: #CBD5E1;">
                        &copy; {{ date('Y') }} Radicle Study Academic Institute. All Rights Reserved.
                    </p>
                </div>
            </div>
        </section>

        <!-- RIGHT: STUDENT AUTHENTICATION TERMINAL -->
        <section class="portal-auth-side" aria-label="Student Sign In Form">
            <div class="auth-container">
                <div class="auth-form-card">
                    
                    <!-- Header -->
                    <div class="auth-header">
                        <div class="auth-header-pill">
                            <span>🎓</span> Student Information Portal
                        </div>
                        <h2>Student Portal Sign In</h2>
                        <p>Enter your institutional student credentials to access your academic dashboard.</p>
                    </div>

                    <!-- Instructions / Guidance Notice -->
                    <div class="instruction-notice">
                        <span class="notice-icon">ℹ️</span>
                        <div>
                            <strong>Student ID Guidance:</strong> Your Login ID is your unique Enrollment Number (e.g., <code>RSENR-0000001</code>) issued during admission.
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
                    <form method="POST" action="{{ route('student.login.store') }}" novalidate>
                        @csrf

                        <!-- Field: Student ID or Email -->
                        <div class="form-group">
                            <label for="login" class="form-label">
                                Student Enrollment ID <span class="required-mark">*</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon-left">🎓</span>
                                <input type="text" 
                                       id="login" 
                                       name="login" 
                                       class="form-control @error('login') is-invalid @enderror" 
                                       value="{{ old('login') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="username"
                                       placeholder="e.g. RSENR-0000001 or student@example.com">
                            </div>
                            @error('login')
                                <div class="error-hint">
                                    <span>⚠️</span> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Field: Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                Password <span class="required-mark">*</span>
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
                            <span>Access Student Portal</span>
                            <span style="font-size: 1.1rem; line-height: 1;">➔</span>
                        </button>
                    </form>

                </div>

                <!-- Footer Security & Compliance -->
                <div class="portal-auth-footer">
                    <p class="security-shield">
                        <span>🛡️</span> Protected by Radicle Study Identity System
                    </p>
                  
                    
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
                    submitBtn.querySelector('span').textContent = 'Authenticating...';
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
