<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Radicle Study') }} - @yield('title', 'School Portal')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient-start: #e0f2fe;
            --bg-gradient-mid: #f0f9ff;
            --bg-gradient-end: #f3e8ff;
            
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-light: #eff6ff;
            
            --glass-bg: rgba(255, 255, 255, 0.82);
            --glass-border: rgba(255, 255, 255, 0.95);
            --glass-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.12), 0 10px 15px -3px rgba(37, 99, 235, 0.08);
            
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: #cbd5e1;
            --input-focus: #2563eb;

            --role-admin: #ef4444;
            --role-faculty: #0284c7;
            --role-student: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            color: var(--text-body);
            background: linear-gradient(-45deg, #e0f2fe, #f0f9ff, #f3e8ff, #ecfdf5);
            background-size: 400% 400%;
            animation: animatedBg 15s ease infinite;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes animatedBg {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Educational Elements Background Animation */
        .bg-floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            opacity: 0.18;
            font-size: 2.5rem;
            user-select: none;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) { top: 10%; left: 8%; animation-delay: 0s; font-size: 3.5rem; }
        .shape:nth-child(2) { top: 70%; left: 12%; animation-delay: 4s; font-size: 4rem; }
        .shape:nth-child(3) { top: 20%; right: 10%; animation-delay: 2s; font-size: 3rem; }
        .shape:nth-child(4) { top: 75%; right: 15%; animation-delay: 6s; font-size: 3.8rem; }
        .shape:nth-child(5) { top: 45%; left: 3%; animation-delay: 8s; font-size: 2.8rem; }
        .shape:nth-child(6) { top: 40%; right: 4%; animation-delay: 5s; font-size: 3.2rem; }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.45;
            animation: orbFloat 14s infinite ease-in-out alternate;
        }

        .orb-1 { width: 320px; height: 320px; background: #60a5fa; top: -50px; left: -50px; }
        .orb-2 { width: 380px; height: 380px; background: #c084fc; bottom: -80px; right: -80px; animation-delay: -5s; }
        .orb-3 { width: 280px; height: 280px; background: #34d399; top: 40%; right: 30%; animation-delay: -9s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(12deg); }
        }

        @keyframes orbFloat {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.1); }
        }

        /* Top Navbar */
        nav {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.8);
            padding: 0.9rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        .brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--text-heading);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
        }

        .brand span {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }

        .nav-links a, .nav-links button {
            color: var(--text-body);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s;
            background: none;
            border: none;
            cursor: pointer;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .btn-nav-primary {
            background: var(--primary) !important;
            color: #ffffff !important;
            padding: 0.5rem 1.1rem;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .btn-nav-primary:hover {
            background: var(--primary-hover) !important;
            transform: translateY(-1px);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #dc2626 !important;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            border: 1px solid rgba(239, 68, 68, 0.2) !important;
        }

        .btn-logout:hover {
            background: #dc2626 !important;
            color: #ffffff !important;
        }

        /* Main Container */
        main {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
        }

        /* Glassmorphism Form Card */
        .auth-card {
            background: var(--glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2.75rem 2.5rem;
            width: 100%;
            max-width: 460px;
            box-shadow: var(--glass-shadow);
            animation: cardEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            position: relative;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .school-badge-header {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(37, 99, 235, 0.08);
            color: #1d4ed8;
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.8rem;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-header h2 {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 0.4rem;
            letter-spacing: -0.02em;
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.93rem;
            font-weight: 500;
        }

        .alert {
            padding: 0.9rem 1.1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.88rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #047857;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #b91c1c;
        }

        .form-group {
            margin-bottom: 1.35rem;
        }

        .form-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.45rem;
            color: var(--text-heading);
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.75rem;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-heading);
            font-size: 0.95rem;
            font-family: inherit;
            font-weight: 500;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--input-focus);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        }

        .form-control:focus + .input-icon,
        .form-select:focus + .input-icon {
            color: var(--primary);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%6b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            cursor: pointer;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-body);
            cursor: pointer;
            user-select: none;
        }

        .form-check input[type="checkbox"] {
            width: 1.1rem;
            height: 1.1rem;
            accent-color: var(--primary);
            border-radius: 4px;
            cursor: pointer;
        }

        .form-row-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            width: 100%;
            padding: 0.85rem 1.2rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 20px -4px rgba(37, 99, 235, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -4px rgba(37, 99, 235, 0.5);
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .error-message {
            color: #dc2626;
            font-size: 0.82rem;
            font-weight: 600;
            margin-top: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .auth-footer-text {
            text-align: center;
            margin-top: 1.75rem;
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .auth-footer-text a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
        }

        .auth-footer-text a:hover {
            text-decoration: underline;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .badge-admin {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }

        .badge-faculty {
            background: #f0f9ff;
            color: #0284c7;
            border: 1px solid #7dd3fc;
        }

        .badge-student {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #6ee7b7;
        }

        /* Responsive design */
        @media (max-width: 576px) {
            nav { padding: 0.8rem 1rem; }
            .auth-card { padding: 2rem 1.5rem; }
            .auth-header h2 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <!-- Animated Educational Shapes & Soft Orbs Background -->
    <div class="bg-floating-shapes">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <div class="shape">🎓</div>
        <div class="shape">📚</div>
        <div class="shape">✏️</div>
        <div class="shape">🏫</div>
        <div class="shape">🌟</div>
        <div class="shape">📖</div>
    </div>

    <!-- Main Section -->
    <main>
        @yield('content')
    </main>

    <!-- Prevent Back History Script -->
    <script type="text/javascript">
        // Force reload if restored from cache/history navigation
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

        @guest
        // Prevent back navigation to protected inner pages once logged out
        if (window.history && window.history.pushState) {
            window.history.pushState(null, null, window.location.href);
            window.onpopstate = function () {
                window.history.pushState(null, null, window.location.href);
            };
        }
        @endguest
    </script>
</body>
</html>
