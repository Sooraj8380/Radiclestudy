<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->invoice_number }} - Radicle Study</title>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('user_assets/img/favicon.png') }}">

    <style>
        :root {
            --primary-green: #0B5D36;
            --primary-hover: #08482a;
            --accent-green: #107C41;
            --light-green: #F2F8F3;
            --hero-bg: #F5FFF0;
            --title-dark: #101828;
            --text-dark: #344054;
            --text-muted: #667085;
            --border-color: #E4E7EC;
            --card-border: #D0D5DD;
            --card-shadow: 0 16px 36px -6px rgba(11, 93, 54, 0.12), 0 4px 12px -2px rgba(16, 24, 40, 0.06);
            --danger-bg: #FEF3F2;
            --danger-text: #B42318;
            --danger-border: #FECDCA;
            --success-bg: #ECFDF3;
            --success-text: #027A48;
            --success-border: #A6F4C5;
            --font-main: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-title: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            color: var(--text-dark);
            background-color: #e4ece5;
            background-image: 
                radial-gradient(ellipse at 6% 18%, rgba(11, 93, 54, 0.12) 0%, transparent 45%),
                radial-gradient(ellipse at 94% 22%, rgba(16, 124, 65, 0.10) 0%, transparent 45%),
                linear-gradient(180deg, #e1eae2 0%, #ebf1ec 100%);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Web Header Showing Logo */
        .site-web-header {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #dbe3dc;
            box-shadow: 0 2px 6px rgba(11, 93, 54, 0.04);
            padding: 14px 24px;
        }

        .site-header-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .site-header-logo {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .site-header-logo img {
            height: 42px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
            display: block;
        }

        .site-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--font-title);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--primary-green);
            background: var(--light-green);
            border: 1px solid #d1e7dd;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .site-header-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent-green);
        }

        /* Page Main Container with Shaded Sides */
        .page-main-content {
            flex: 1;
            width: 100%;
            padding: 34px 16px 52px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow-x: hidden;
        }

        .invoice-wrapper {
            width: 100%;
            max-width: 860px;
            margin: 0 auto;
            position: relative;
        }

        /* Top status alert banner if paid */
        .status-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            position: relative;
            z-index: 10;
        }
        .status-alert.paid {
            background-color: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }
        .status-alert.unpaid {
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        /* Main Invoice Card */
        .invoice-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        /* Top Header Brand Accent Line */
        .invoice-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #0B5D36 0%, #2E8B57 50%, #48bb78 100%);
        }

        .invoice-header {
            padding: 36px 40px 24px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 24px;
            border-bottom: 1px dashed var(--border-color);
        }

        .brand-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .brand-logo {
            height: 48px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
        }

        .brand-tagline {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .invoice-meta-col {
            text-align: right;
        }

        .invoice-title {
            font-family: var(--font-title);
            font-size: 26px;
            font-weight: 800;
            color: var(--title-dark);
            letter-spacing: -0.5px;
            text-transform: uppercase;
        }

        .invoice-number-badge {
            display: inline-block;
            font-family: var(--font-title);
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-green);
            background: var(--light-green);
            border: 1px solid #d1e7dd;
            padding: 4px 12px;
            border-radius: 8px;
            margin-top: 6px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 5px 12px;
            border-radius: 20px;
            margin-top: 8px;
        }

        .status-badge.paid {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .status-badge.unpaid {
            background-color: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
        }

        /* Official PAID & VERIFIED Seal Stamp */
        .official-paid-seal {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            border: 2px dashed #027A48;
            background-color: #ECFDF3;
            border-radius: 8px;
            text-align: left;
        }

        .official-paid-seal .seal-header {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 800;
            color: #027A48;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            font-family: var(--font-title);
        }

        .official-paid-seal .seal-meta {
            margin-top: 4px;
            font-size: 11px;
            color: #344054;
            display: flex;
            flex-direction: column;
            gap: 2px;
            line-height: 1.35;
        }

        .official-paid-seal .seal-ref {
            font-family: monospace;
            color: #107C41;
            font-weight: 600;
        }

        /* Billing Details Section */
        .invoice-details-grid {
            padding: 24px 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            background: #FAFCF9;
            border-bottom: 1px solid var(--border-color);
        }

        .detail-box-title {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--primary-green);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .student-name {
            font-family: var(--font-title);
            font-size: 18px;
            font-weight: 700;
            color: var(--title-dark);
            margin-bottom: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: minmax(130px, max-content) 16px 1fr;
            row-gap: 6px;
            align-items: baseline;
            font-size: 13px;
        }

        .info-label {
            color: var(--text-muted);
            white-space: nowrap;
        }

        .info-colon {
            color: var(--text-muted);
            font-weight: 600;
            text-align: center;
        }

        .info-value {
            font-weight: 600;
            color: var(--title-dark);
            word-break: break-word;
        }

        /* Table Section */
        .invoice-body {
            padding: 30px 40px 10px;
        }

        .section-heading {
            font-family: var(--font-title);
            font-size: 15px;
            font-weight: 700;
            color: var(--title-dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .invoice-table th {
            background: var(--light-green);
            color: var(--primary-green);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.6px;
            padding: 12px 14px;
            text-align: left;
            border-top: 1px solid #d1e7dd;
            border-bottom: 1px solid #d1e7dd;
        }

        .invoice-table th:last-child,
        .invoice-table td:last-child {
            text-align: right;
        }

        .invoice-table th.text-center,
        .invoice-table td.text-center {
            text-align: center;
        }

        .invoice-table td {
            padding: 16px 14px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: var(--text-dark);
        }

        .invoice-table tr:hover {
            background: #fafdfa;
        }

        .course-title {
            font-weight: 600;
            color: var(--title-dark);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .course-type-pill {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .course-type-pill.individual {
            background-color: #E0F2FE;
            color: #0369A1;
        }

        .course-type-pill.batch {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .class-dates-window {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* Summary Calculations Section */
        .invoice-summary-container {
            padding: 10px 40px 30px;
            display: flex;
            justify-content: flex-end;
        }

        .summary-box {
            width: 100%;
            max-width: 360px;
            background: #FAFCF9;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px 22px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            padding: 7px 0;
            color: var(--text-muted);
        }

        .summary-line.strong {
            font-weight: 600;
            color: var(--title-dark);
        }

        .summary-line.total-line {
            border-top: 2px dashed #cbd5e1;
            margin-top: 8px;
            padding-top: 14px;
            font-family: var(--font-title);
            font-size: 17px;
            font-weight: 800;
            color: var(--primary-green);
        }

        .summary-line.total-line .amount-highlight {
            font-size: 22px;
            color: var(--primary-green);
        }

        /* Call To Action Buttons Section */
        .invoice-actions {
            padding: 24px 40px 36px;
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .security-badge svg {
            color: var(--accent-green);
            flex-shrink: 0;
        }

        .action-buttons-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            font-family: var(--font-title);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14.5px;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            border: none;
        }

        .btn-pay-now {
            background: linear-gradient(135deg, #0B5D36 0%, #15803D 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(11, 93, 54, 0.25);
        }

        .btn-pay-now:hover {
            background: linear-gradient(135deg, #08482a 0%, #166534 100%);
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(11, 93, 54, 0.35);
        }

        .btn-paid-stamp {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
            cursor: default;
            padding: 10px 18px;
            font-size: 14px;
        }

        .btn-print {
            background: #f8fafc;
            color: var(--text-dark);
            border: 1px solid #cbd5e1;
        }

        .btn-print:hover {
            background: #e2e8f0;
            color: var(--title-dark);
        }

        /* Invoice Footer Note */
        .invoice-footer {
            padding: 20px 40px;
            background: #f8fafc;
            border-top: 1px solid var(--border-color);
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .powered-by {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        /* ============================================================
           SIDE DECORATIVE GRAPHICS (Science Atom & Dot Patterns)
           ============================================================ */
        .invoice-side-decor {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 260px;
            pointer-events: none;
            z-index: 1;
            user-select: none;
        }

        .invoice-side-decor-left {
            right: calc(100% + 28px);
        }

        .invoice-side-decor-right {
            left: calc(100% + 28px);
        }

        .invoice-side-decor .decor-item {
            position: absolute;
            pointer-events: none;
            will-change: transform;
        }

        .invoice-side-decor .decor-graphic {
            display: block;
            width: 100%;
            height: auto;
            pointer-events: none;
        }

        /* Left Side Elements */
        .decor-item-atom-left-top {
            top: 50px;
            right: 20px;
            width: 180px;
            filter: drop-shadow(0 8px 18px rgba(11, 93, 54, 0.08));
            opacity: 0.88;
        }

        .decor-item-dots-left {
            top: 480px;
            right: 35px;
            width: 135px;
            opacity: 0.40;
        }

        .decor-item-atom-left-bottom {
            top: 820px;
            right: 35px;
            width: 155px;
            filter: drop-shadow(0 6px 14px rgba(11, 93, 54, 0.07));
            opacity: 0.80;
        }

        /* Right Side Elements */
        .decor-item-atom-right-top {
            top: 60px;
            left: 25px;
            width: 180px;
            filter: drop-shadow(0 8px 18px rgba(11, 93, 54, 0.08));
            opacity: 0.88;
        }

        .decor-item-dots-right {
            top: 480px;
            left: 35px;
            width: 135px;
            opacity: 0.40;
        }

        .decor-item-atom-right-bottom {
            top: 820px;
            left: 30px;
            width: 160px;
            filter: drop-shadow(0 6px 14px rgba(11, 93, 54, 0.07));
            opacity: 0.80;
        }

        /* Smooth Floating Animations */
        @keyframes decorFloatAtomLeft {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(13px) rotate(-3.5deg);
            }
        }

        @keyframes decorFloatAtomRight {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-14px) rotate(3deg);
            }
        }

        .anim-float-atom-left {
            animation: decorFloatAtomLeft 8s ease-in-out infinite;
        }

        .anim-float-atom-right {
            animation: decorFloatAtomRight 8.5s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .anim-float-atom-left,
            .anim-float-atom-right {
                animation: none !important;
            }
        }

        /* Large Laptops / Desktops under 1500px */
        @media (max-width: 1500px) {
            .invoice-side-decor {
                width: 200px;
            }
            .invoice-side-decor-left {
                right: calc(100% + 18px);
            }
            .invoice-side-decor-right {
                left: calc(100% + 18px);
            }
            .decor-item-atom-left-top,
            .decor-item-atom-right-top {
                width: 145px;
            }
            .decor-item-atom-left-bottom,
            .decor-item-atom-right-bottom {
                width: 130px;
            }
            .decor-item-dots-left,
            .decor-item-dots-right {
                width: 110px;
            }
        }

        /* Medium Laptops under 1280px */
        @media (max-width: 1280px) {
            .invoice-side-decor {
                width: 150px;
                opacity: 0.8;
            }
            .invoice-side-decor-left {
                right: calc(100% + 10px);
            }
            .invoice-side-decor-right {
                left: calc(100% + 10px);
            }
            .decor-item-atom-left-top,
            .decor-item-atom-right-top {
                width: 120px;
                right: 15px;
                left: 15px;
            }
            .decor-item-atom-left-bottom,
            .decor-item-atom-right-bottom {
                width: 110px;
                right: 15px;
                left: 15px;
            }
            .decor-item-dots-left,
            .decor-item-dots-right {
                display: none;
            }
        }

        /* Screen widths <= 1120px: Hide side decor so central invoice has 100% focus and zero horizontal scroll */
        @media (max-width: 1120px) {
            .invoice-side-decor {
                display: none !important;
            }
        }

        /* Responsive Breakpoints */
        @media (max-width: 680px) {
            .site-web-header {
                padding: 10px 16px;
            }
            .page-main-content {
                padding: 16px 10px 32px;
            }
            .invoice-header,
            .invoice-details-grid,
            .invoice-body,
            .invoice-summary-container,
            .invoice-actions,
            .invoice-footer {
                padding-left: 20px;
                padding-right: 20px;
            }
            .invoice-meta-col {
                text-align: left;
            }
            .invoice-details-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .summary-box {
                max-width: 100%;
            }
            .invoice-actions {
                flex-direction: column;
                align-items: stretch;
            }
            .action-buttons-group {
                flex-direction: column;
                width: 100%;
            }
            .btn {
                width: 100%;
            }
        }

        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        /* Print Media Styles */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .site-web-header {
                display: none !important;
            }
            .page-main-content {
                padding: 0 !important;
            }
            .invoice-wrapper {
                max-width: 100% !important;
                margin: 0 !important;
            }
            .invoice-card {
                border: 1px solid #d0d5dd !important;
                box-shadow: none !important;
                border-radius: 8px !important;
            }
            .invoice-actions,
            .status-alert,
            .invoice-side-decor,
            .btn-print,
            .btn-pay-now,
            .powered-by {
                display: none !important;
            }
            .official-paid-seal {
                display: block !important;
            }
        }
    </style>
</head>
<body>

<!-- Top Web Header Showing Logo -->
<header class="site-web-header">
    <div class="site-header-inner">
        <a href="{{ route('index') }}" class="site-header-logo" title="Radicle Study Home">
            <img src="{{ asset('user_assets/img/logo.png') }}" alt="Radicle Study Logo" onerror="this.src='{{ asset('admin_assets/img/logo.png') }}'">
        </a>
        <div class="site-header-badge">
            <span class="dot"></span>
            Student Invoice
        </div>
    </div>
</header>

<main class="page-main-content">
    <div class="invoice-wrapper">

    <!-- Left Side Brand Decor (Science Atom & Study Motifs) -->
    <div class="invoice-side-decor invoice-side-decor-left" aria-hidden="true">
        <div class="decor-item decor-item-atom-left-top anim-float-atom-left">
            <img src="{{ asset('user_assets/img/atom-doodle.svg') }}" onerror="this.src='{{ asset('user_assets/img/atom-doodle.png') }}'" alt="" class="decor-graphic">
        </div>
        <div class="decor-item decor-item-dots-left">
            <img src="{{ asset('user_assets/img/dot.svg') }}" alt="" class="decor-graphic">
        </div>
        <div class="decor-item decor-item-atom-left-bottom anim-float-atom-right">
            <img src="{{ asset('user_assets/img/atom-doodle.svg') }}" onerror="this.src='{{ asset('user_assets/img/atom-doodle.png') }}'" alt="" class="decor-graphic">
        </div>
    </div>

    <!-- Right Side Brand Decor (Science Atom & Study Motifs) -->
    <div class="invoice-side-decor invoice-side-decor-right" aria-hidden="true">
        <div class="decor-item decor-item-atom-right-top anim-float-atom-right">
            <img src="{{ asset('user_assets/img/atom-doodle.svg') }}" onerror="this.src='{{ asset('user_assets/img/atom-doodle.png') }}'" alt="" class="decor-graphic">
        </div>
        <div class="decor-item decor-item-dots-right">
            <img src="{{ asset('user_assets/img/dot.svg') }}" alt="" class="decor-graphic">
        </div>
        <div class="decor-item decor-item-atom-right-bottom anim-float-atom-left">
            <img src="{{ asset('user_assets/img/atom-doodle.svg') }}" onerror="this.src='{{ asset('user_assets/img/atom-doodle.png') }}'" alt="" class="decor-graphic">
        </div>
    </div>

    <!-- Top Status Banner -->
    @if($isPaid)
        <div class="status-alert paid">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <div>
                <strong>Payment Cleared!</strong> This invoice was fully paid on {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y, h:i A') : 'Record verified' }}.
                @if($invoice->razorpay_payment_id)
                    (Ref: <code>{{ $invoice->razorpay_payment_id }}</code>)
                @endif
            </div>
        </div>
    @else
        <div class="status-alert unpaid">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong>Tuition Fee Due:</strong> Payment of <strong>₹{{ number_format($dueAmount, 2) }}</strong> is due by <strong>{{ $dueDateFormatted }}</strong>.
            </div>
        </div>
    @endif

    <!-- Invoice Card -->
    <div class="invoice-card">

        <!-- Header -->
        <div class="invoice-header">
            <div class="brand-col">
                <a href="{{ route('index') }}">
                    <img src="{{ asset('user_assets/img/logo.png') }}" alt="Radicle Study Logo" class="brand-logo" onerror="this.src='{{ asset('admin_assets/img/logo.png') }}'">
                </a>
                <div class="brand-tagline">
                    <strong>Radicle Study</strong> — Premium 1-on-1 & Batch Tutoring<br>
                    Email: support@radiclestudy.com | Web: www.radiclestudy.com
                </div>
            </div>

            <div class="invoice-meta-col">
                <h1 class="invoice-title">Tuition Invoice</h1>
                <div class="invoice-number-badge">
                    #{{ $invoice->invoice_number }}
                </div>
                <div>
                    @if($isPaid)
                        <span class="status-badge paid">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            PAID
                        </span>
                    @else
                        <span class="status-badge unpaid">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 14 14"></polyline>
                            </svg>
                            PAYMENT DUE
                        </span>
                    @endif
                </div>

                @if($isPaid)
                    <div class="official-paid-seal">
                        <div class="seal-header">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            PAID &amp; VERIFIED
                        </div>
                        <div class="seal-meta">
                            <span><strong>Settled:</strong> ₹{{ number_format($invoice->paid_amount > 0 ? $invoice->paid_amount : $invoice->total_amount, 2) }}</span>
                            <span><strong>Date:</strong> {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y') : (!empty($paymentRecord) && $paymentRecord->paid_date ? $paymentRecord->paid_date->format('d M Y') : date('d M Y')) }}</span>
                            @if(!empty($invoice->razorpay_payment_id) || (!empty($paymentRecord) && !empty($paymentRecord->transaction_id)))
                                <span class="seal-ref"><strong>Ref:</strong> {{ $invoice->razorpay_payment_id ?: $paymentRecord->transaction_id }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Billing Info Grid -->
        <div class="invoice-details-grid">
            <!-- Student / Billed To -->
            <div>
                <div class="detail-box-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Billed To (Student / Guardian)
                </div>
                <div class="student-name">{{ $student->student_name ?? 'N/A' }}</div>
                
                <div class="info-grid">
                    <span class="info-label">Enrollment</span>
                    <span class="info-colon">:</span>
                    <span class="info-value font-monospace">#{{ $student->enrollment_number ?? 'N/A' }}</span>

                    @if(!empty($student->parent_name))
                    <span class="info-label">Parent / Guardian</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $student->parent_name }}</span>
                    @endif

                    @if(!empty($student->phone_number))
                    <span class="info-label">Phone</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $student->phone_number }}</span>
                    @endif

                    @if(!empty($student->email))
                    <span class="info-label">Email</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $student->email }}</span>
                    @endif

                    @if(!empty($curriculum) || !empty($grade))
                    <span class="info-label">Grade / Board</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">
                        {{ $grade ? "Grade {$grade}" : '' }} {{ $curriculum ? "({$curriculum})" : '' }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Invoice Specifics -->
            <div>
                <div class="detail-box-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Invoice Details
                </div>

                <div class="info-grid">
                    <span class="info-label">Billing Month</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $billingMonth }}</span>

                    <span class="info-label">Issue Date</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $issueDateFormatted }}</span>

                    <span class="info-label">Due Date</span>
                    <span class="info-colon">:</span>
                    <span class="info-value" style="color: {{ $isPaid ? 'inherit' : '#b42318' }};">
                        {{ $dueDateFormatted }}
                    </span>

                    <span class="info-label">Payment Terms</span>
                    <span class="info-colon">:</span>
                    <span class="info-value">{{ $paymentTermsLabel ?? 'Monthly Advance (Due 1st of Month)' }}</span>

                    @if($isPaid && $invoice->paid_at)
                    <span class="info-label">Paid Date</span>
                    <span class="info-colon">:</span>
                    <span class="info-value text-success" style="color: #027A48;">
                        {{ $invoice->paid_at->format('d M Y') }}
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Table of Regular Class Fees & Separate Previous-Month Extra Hours -->
        <div class="invoice-body">
            <div class="section-heading">
                <span>{{ $billingMonth }} Regular Class Fees</span>
                <span style="font-size: 13px; font-weight: normal; color: var(--text-muted);">
                    {{ count($regularItems ?? $items) }} regular course(s)
                </span>
            </div>

            <div class="table-responsive">
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 35%;">Subject / Course Name</th>
                            <th class="text-center" style="width: 15%;">Format</th>
                            <th class="text-center" style="width: 15%;">Sessions & Hours</th>
                            <th class="text-center" style="width: 15%;">Hourly Rate</th>
                            <th style="width: 15%;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($regularItems ?? $items) as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="course-title">
                                        {{ $item->course_name }}
                                    </div>
                                    <div class="class-dates-window">
                                        {{ $item->description ?? ($billingMonth . ' Regular Class Fees') }} &bull;
                                        Joined: {{ $item->joined_date ? $item->joined_date->format('d M Y') : 'Start of term' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($item->course_type === 'batch')
                                        <span class="course-type-pill batch">Batch</span>
                                    @else
                                        <span class="course-type-pill individual">1-on-1</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <strong>{{ $item->billed_classes }}</strong> <span style="color: var(--text-muted); font-size: 12px;">sessions</span><br>
                                    <span style="color: var(--primary-green); font-weight: 600; font-size: 12.5px;">({{ number_format($item->billed_hours, 1) }} hrs)</span>
                                </td>
                                <td class="text-center">
                                    ₹{{ number_format($item->hourly_rate, 2) }} <span style="color: var(--text-muted); font-size: 11px;">/hr</span>
                                </td>
                                <td>
                                    <strong style="color: var(--title-dark); font-size: 14.5px;">
                                        ₹{{ number_format($item->subtotal, 2) }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 24px;">
                                    No regular class fees billed for {{ $billingMonth }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(!empty($extraHourItems) && $extraHourItems->isNotEmpty())
                <div class="section-heading" style="margin-top: 28px; border-top: 1px dashed var(--border-color); padding-top: 20px;">
                    <span>Previous Month Extra Hours (Billed Separately)</span>
                    <span style="font-size: 13px; font-weight: normal; color: #b45309;">
                        {{ $extraHourItems->count() }} extra-hour item(s)
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 35%;">Extra Hours Description</th>
                                <th class="text-center" style="width: 15%;">Month</th>
                                <th class="text-center" style="width: 15%;">Sessions & Hours</th>
                                <th class="text-center" style="width: 15%;">Hourly Rate</th>
                                <th style="width: 15%;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($extraHourItems as $exIndex => $exItem)
                                <tr>
                                    <td>{{ $exIndex + 1 }}</td>
                                    <td>
                                        <div class="course-title">
                                            {{ $exItem->reference_month ?? 'Previous Month' }} Extra Hours &mdash; {{ $exItem->course_name }}
                                        </div>
                                        <div class="class-dates-window">
                                            Additional classes attended beyond regular scheduled hours
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="course-type-pill" style="background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">
                                            {{ $exItem->reference_month ?? 'Previous Month' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <strong>{{ $exItem->billed_classes }}</strong> <span style="color: var(--text-muted); font-size: 12px;">sessions</span><br>
                                        <span style="color: #b45309; font-weight: 600; font-size: 12.5px;">({{ number_format($exItem->billed_hours, 1) }} hrs)</span>
                                    </td>
                                    <td class="text-center">
                                        ₹{{ number_format($exItem->hourly_rate, 2) }} <span style="color: var(--text-muted); font-size: 11px;">/hr</span>
                                    </td>
                                    <td>
                                        <strong style="color: var(--title-dark); font-size: 14.5px;">
                                            ₹{{ number_format($exItem->subtotal, 2) }}
                                        </strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Calculations & Totals Box -->
        <div class="invoice-summary-container">
            <div class="summary-box">
                <div class="summary-line">
                    <span>{{ $billingMonth }} Regular Fees ({{ number_format($regularHours ?? $invoice->total_hours, 1) }} hrs):</span>
                    <span class="summary-value">₹{{ number_format($regularTotal ?? $invoice->total_amount, 2) }}</span>
                </div>
                @if(($extraTotal ?? 0) > 0 || ($extraHours ?? 0) > 0)
                <div class="summary-line">
                    <span>Previous Month Extra Hours ({{ number_format($extraHours, 1) }} hrs):</span>
                    <span class="summary-value" style="color: #b45309; font-weight: 600;">+ ₹{{ number_format($extraTotal, 2) }}</span>
                </div>
                @endif
                <div class="summary-line">
                    <span>Total Billable Hours:</span>
                    <span class="summary-value"><strong>{{ number_format($invoice->total_hours, 1) }} hrs</strong></span>
                </div>
                <div class="summary-line">
                    <span>Gross Fee Total:</span>
                    <span class="summary-value">₹{{ number_format($invoice->total_amount, 2) }}</span>
                </div>

                @if($invoice->paid_amount > 0)
                <div class="summary-line">
                    <span>Paid So Far:</span>
                    <span class="summary-value text-success" style="color: #027A48;">- ₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                @endif

                <div class="summary-line total-line">
                    <span>{{ $isPaid ? 'Total Amount Paid' : 'Total Payable Due' }}:</span>
                    <span class="amount-highlight">
                        ₹{{ number_format($isPaid ? $invoice->total_amount : $dueAmount, 2) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action / Pay Now Button -->
        <div class="invoice-actions">
            <div class="security-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Encrypted 256-bit SSL Payment Gateway via Razorpay.</span>
            </div>

            <div class="action-buttons-group">
                <button type="button" class="btn btn-print" onclick="window.print()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Print / Save PDF
                </button>

                @if($isPaid)
                    <div class="btn btn-paid-stamp">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Invoice Paid & Verified
                    </div>
                @elseif(!empty($paymentUrl))
                    <a href="{{ $paymentUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-pay-now" id="btn_pay_now">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                        Pay Now (₹{{ number_format($dueAmount, 2) }})
                    </a>
                @else
                    <div class="text-muted" style="font-size: 13px;">
                        Payment link is being refreshed. Please contact support.
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            Thank you for learning with <strong>Radicle Study</strong>. For questions or tuition support, contact us at <strong>support@radiclestudy.com</strong> or call our academic desk.
        </div>
    </div>

    <div class="powered-by">
        Radicle Study Tuition Management System &bull; Official Digital Invoice
    </div>

    </div>
</main>

@if(!empty($autoDownload) || request('download') == 1 || request('print') == 1)
<script>
    window.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            window.print();
        }, 500);
    });
</script>
@endif

</body>
</html>
