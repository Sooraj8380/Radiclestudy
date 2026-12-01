@extends('admin.layout')

@section('content')
<style>
/* Outer white container card reset to allow full design flexibility */
.page-wrapper > .card {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* ========================================================
   RADICLE STUDY - EXECUTIVE ADMIN DASHBOARD DESIGN SYSTEM
   ======================================================== */
.admin-dashboard-root {
    font-family: inherit;
    color: #1e293b;
    padding-bottom: 2rem;
}

/* 1. Executive Hero Banner */
.admin-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #1e1b4b 100%);
    border-radius: 18px;
    position: relative;
    overflow: hidden;
    color: #ffffff;
    box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.25);
    padding: 1.85rem 2rem;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(255, 255, 255, 0.08);
}
.admin-hero-banner::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -80px;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(59, 130, 246, 0.05) 50%, transparent 70%);
    pointer-events: none;
}
.admin-hero-banner::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: 20%;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.15) 0%, transparent 70%);
    pointer-events: none;
}
.admin-hero-avatar {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 26px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
    border: 2px solid rgba(255, 255, 255, 0.2);
    flex-shrink: 0;
}
.hero-action-pill {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    text-decoration: none;
    backdrop-filter: blur(8px);
}
.hero-action-pill:hover {
    background: #ffffff;
    color: #0f172a;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    border-color: #ffffff;
}
.hero-action-pill.primary-glow {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
}
.hero-action-pill.primary-glow:hover {
    background: #ffffff;
    color: #1d4ed8;
}

/* Hero Bottom Stats Strip */
.hero-bottom-strip {
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    margin-top: 1.4rem;
    padding-top: 1rem;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
}
.hero-strip-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.85);
}

/* 2. Executive KPI Cards */
.kpi-metric-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.25rem 1.4rem;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.kpi-metric-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px -4px rgba(15, 23, 42, 0.09);
}

.kpi-card-blue {
    background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    border: 1px solid #dbeafe;
}
.kpi-card-blue:hover { border-color: #93c5fd; }

.kpi-card-green {
    background: linear-gradient(180deg, #f6fdf9 0%, #ffffff 100%);
    border: 1px solid #dcfce7;
}
.kpi-card-green:hover { border-color: #86efac; }

.kpi-card-amber {
    background: linear-gradient(180deg, #fffdf7 0%, #ffffff 100%);
    border: 1px solid #fef3c7;
}
.kpi-card-amber:hover { border-color: #fde68a; }

.kpi-card-purple {
    background: linear-gradient(180deg, #faf8ff 0%, #ffffff 100%);
    border: 1px solid #ede9fe;
}
.kpi-card-purple:hover { border-color: #ddd6fe; }

.kpi-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
}

/* 3. Secondary Metric Pills Bar */
.secondary-kpi-bar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1rem 1.5rem;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
    margin-bottom: 1.5rem;
}
.secondary-kpi-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.25rem 0.75rem;
}
.secondary-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

/* 4. Chart & Section Cards */
.admin-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    height: 100%;
}
.admin-card-header {
    padding: 1.15rem 1.5rem;
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.admin-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.admin-card-body {
    padding: 1.4rem;
}

/* 5. Quick Launch Control Grid */
.launchpad-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1.1rem;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}
.launchpad-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
}
.launchpad-card .launchpad-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 0.85rem;
    transition: transform 0.2s ease;
}
.launchpad-card:hover .launchpad-icon {
    transform: scale(1.08);
}

/* 6. Tabs & Data Tables */
.admin-nav-tabs {
    border-bottom: 2px solid #f1f5f9;
    gap: 0.5rem;
}
.admin-nav-tabs .nav-link {
    border: none;
    border-bottom: 2px solid transparent;
    color: #64748b;
    font-weight: 600;
    font-size: 13.5px;
    padding: 0.65rem 1rem;
    border-radius: 0;
    margin-bottom: -2px;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.admin-nav-tabs .nav-link:hover {
    color: #1e293b;
}
.admin-nav-tabs .nav-link.active {
    color: #2563eb;
    border-bottom-color: #2563eb;
    background: transparent;
}
.admin-table {
    margin-bottom: 0;
}
.admin-table th {
    background: #f8fafc;
    color: #475467;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #e2e8f0;
}
.admin-table td {
    padding: 0.9rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: #1e293b;
}
.admin-table tbody tr:hover {
    background-color: #f8fafc;
}
.admin-table tbody tr:last-child td {
    border-bottom: none;
}

/* Status Badges */
.badge-soft-pending {
    background-color: #fef3c7;
    color: #b45309;
    font-weight: 600;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11.5px;
}
.badge-soft-approved,
.badge-soft-active,
.badge-soft-paid {
    background-color: #dcfce7;
    color: #15803d;
    font-weight: 600;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11.5px;
}
.badge-soft-danger,
.badge-soft-rejected {
    background-color: #fee2e2;
    color: #b91c1c;
    font-weight: 600;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11.5px;
}
.badge-soft-info {
    background-color: #e0f2fe;
    color: #0369a1;
    font-weight: 600;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 11.5px;
}

/* Compact Batch List Item */
.batch-mini-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.85rem 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.2s ease;
}
.batch-mini-item:hover {
    background: #ffffff;
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
}
</style>

<div class="content admin-dashboard-root">
    
    <!-- Flash Status Notification -->
    @if (session('status') || session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4 rounded-3 shadow-xs" role="alert">
            <i class="ti ti-circle-check fs-20 me-2 text-success"></i>
            <div>{{ session('status') ?? session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 1. EXECUTIVE WELCOME BANNER -->
    <div class="admin-hero-banner">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="admin-hero-avatar">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <span class="badge bg-white text-dark px-2.5 py-1 rounded-pill fw-bold fs-11">
                            <i class="ti ti-shield-check text-primary me-1"></i> SUPER ADMINISTRATOR
                        </span>
                        <span class="badge bg-success-subtle text-white px-2.5 py-1 rounded-pill fw-semibold fs-11" style="background-color: rgba(34, 197, 94, 0.25) !important;">
                            <span class="badge-dot bg-success rounded-circle d-inline-block me-1" style="width: 7px; height: 7px;"></span> Live Academic System
                        </span>
                    </div>
                    <h3 class="text-white fw-bold mb-1 fs-22">Welcome back, {{ $user->name ?? 'Administrator' }}! 👋</h3>
                    <p class="text-white-50 mb-0 fs-13">Radicle Study Central Operations Dashboard • Multi-Curriculum & Tuition Management Portal</p>
                </div>
            </div>
            
            <!-- Quick Hero Action Hub -->
            <div class="d-flex align-items-center flex-wrap gap-2">
                <a href="{{ route('admin.application.create') }}" class="hero-action-pill primary-glow">
                    <i class="ti ti-user-plus fs-16"></i> New Application
                </a>
                <a href="{{ route('admin.batches.index') }}" class="hero-action-pill">
                    <i class="ti ti-stack-2 fs-16"></i> Manage Batches
                </a>
                <a href="{{ route('admin.faculty.create') }}" class="hero-action-pill">
                    <i class="ti ti-school fs-16"></i> Add Faculty
                </a>
            </div>
        </div>

        <!-- Hero Bottom Status Ribbon -->
        <div class="hero-bottom-strip">
            <div class="hero-strip-item">
                <i class="ti ti-calendar-event text-info fs-16"></i>
                <span>{{ date('l, F d, Y') }}</span>
            </div>
            <div class="hero-strip-item">
                <i class="ti ti-server-2 text-success fs-16"></i>
                <span>System Status: <strong>Operational</strong></span>
            </div>
            <div class="hero-strip-item">
                <i class="ti ti-database-check text-warning fs-16"></i>
                <span>Active Database: <strong>Synchronized</strong></span>
            </div>
            <div class="hero-strip-item ms-auto d-none d-md-inline-flex">
                <i class="ti ti-clock text-primary fs-16"></i>
                <span>Portal Timezone: <strong>{{ config('app.timezone', 'UTC') }}</strong></span>
            </div>
        </div>
    </div>

    <!-- 2. PRIMARY EXECUTIVE KPI METRIC CARDS ROW -->
    <div class="row g-3 mb-4">
        <!-- Stat 1: Total Enrolled Students -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-metric-card kpi-card-blue">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-12 fw-bold text-uppercase">Enrolled Students</span>
                        <div class="kpi-icon-wrapper" style="background-color: #dbeafe; color: #1d4ed8;">
                            <i class="ti ti-users"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold text-dark mb-0 fs-26">{{ number_format($stats['student_count'] ?? 0) }}</h2>
                        <span class="badge bg-primary-subtle text-primary fs-11 fw-semibold rounded-pill px-2">Active</span>
                    </div>
                    <p class="text-muted fs-12 mb-0">Total registered student profiles</p>
                </div>
                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Directory list</span>
                    <a href="{{ route('admin.students.index') }}" class="text-primary fw-bold text-decoration-none d-inline-flex align-items-center">
                        View Directory <i class="ti ti-chevron-right fs-12 ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stat 2: Active Faculty Members -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-metric-card kpi-card-green">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-12 fw-bold text-uppercase">Academic Faculty</span>
                        <div class="kpi-icon-wrapper" style="background-color: #dcfce7; color: #15803d;">
                            <i class="ti ti-user-check"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold text-dark mb-0 fs-26">{{ number_format($stats['faculty_count'] ?? 0) }}</h2>
                        <span class="badge bg-success-subtle text-success fs-11 fw-semibold rounded-pill px-2">
                            {{ $stats['active_faculty_count'] ?? $stats['faculty_count'] }} Active
                        </span>
                    </div>
                    <p class="text-muted fs-12 mb-0">Qualified tutors & educators</p>
                </div>
                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Staff schedules</span>
                    <a href="{{ route('admin.faculty.index') }}" class="text-success fw-bold text-decoration-none d-inline-flex align-items-center">
                        Manage Staff <i class="ti ti-chevron-right fs-12 ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stat 3: Admissions Pipeline -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-metric-card kpi-card-amber">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-12 fw-bold text-uppercase">Applications</span>
                        <div class="kpi-icon-wrapper" style="background-color: #fef3c7; color: #b45309;">
                            <i class="ti ti-file-text"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold text-dark mb-0 fs-26">{{ number_format($stats['application_count'] ?? 0) }}</h2>
                        @if(($stats['pending_application_count'] ?? 0) > 0)
                            <span class="badge bg-warning-subtle text-warning-emphasis fs-11 fw-semibold rounded-pill px-2">
                                {{ $stats['pending_application_count'] }} Pending
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success fs-11 fw-semibold rounded-pill px-2">Up to date</span>
                        @endif
                    </div>
                    <p class="text-muted fs-12 mb-0">Admissions & onboarding queue</p>
                </div>
                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Review entries</span>
                    <a href="{{ route('admin.application.index') }}" class="text-warning-emphasis fw-bold text-decoration-none d-inline-flex align-items-center">
                        Review List <i class="ti ti-chevron-right fs-12 ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stat 4: Fee Collections & Revenue -->
        <div class="col-xl-3 col-sm-6">
            <div class="kpi-metric-card kpi-card-purple">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-12 fw-bold text-uppercase">Tuition Revenue</span>
                        <div class="kpi-icon-wrapper" style="background-color: #ede9fe; color: #6d28d9;">
                            <i class="ti ti-cash-banknote"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold text-dark mb-0 fs-26">₹{{ number_format($stats['total_revenue'] ?? 0, 0) }}</h2>
                        <span class="badge bg-purple-subtle text-purple fs-11 fw-semibold rounded-pill px-2" style="background-color: #f3e8ff; color: #7e22ce;">
                            Verified
                        </span>
                    </div>
                    <p class="text-muted fs-12 mb-0">₹{{ number_format($stats['month_revenue'] ?? 0, 0) }} collected this month</p>
                </div>
                <div class="pt-3 mt-3 border-top d-flex align-items-center justify-content-between fs-12">
                    <span class="text-muted">Payment entries</span>
                    <a href="{{ route('admin.payments.index') }}" class="text-purple fw-bold text-decoration-none d-inline-flex align-items-center" style="color: #6d28d9;">
                        View Ledger <i class="ti ti-chevron-right fs-12 ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. SECONDARY STATS RIBBON (Pill Counters) -->
    <div class="secondary-kpi-bar mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-3 col-6">
                <div class="secondary-kpi-item">
                    <div class="secondary-kpi-icon bg-info-subtle text-info">
                        <i class="ti ti-stack-2"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-16">{{ $stats['active_batch_count'] ?? 0 }} / {{ $stats['batch_count'] ?? 0 }}</h6>
                        <span class="text-muted fs-12">Active Batches</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 border-start-md">
                <div class="secondary-kpi-item">
                    <div class="secondary-kpi-icon bg-warning-subtle text-warning-emphasis">
                        <i class="ti ti-mail-opened"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-16">{{ $stats['open_enquiry_count'] ?? 0 }} / {{ $stats['enquiry_count'] ?? 0 }}</h6>
                        <span class="text-muted fs-12">Open Leads & Enquiries</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 border-start-md">
                <div class="secondary-kpi-item">
                    <div class="secondary-kpi-icon bg-success-subtle text-success">
                        <i class="ti ti-notebook"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-16">{{ $stats['curriculum_count'] ?? 0 }} Boards • {{ $stats['grade_count'] ?? 0 }} Grades</h6>
                        <span class="text-muted fs-12">Academic Frameworks</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 border-start-md">
                <div class="secondary-kpi-item">
                    <div class="secondary-kpi-icon bg-primary-subtle text-primary">
                        <i class="ti ti-books"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 fs-16">{{ $stats['subject_count'] ?? 0 }} Subjects</h6>
                        <span class="text-muted fs-12">Curriculum Catalog</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. VISUAL ANALYTICS & CHARTS ROW (ApexCharts) -->
    <div class="row g-4 mb-4">
        <!-- Chart 1: Admissions & Application Growth -->
        <div class="col-xl-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <h5 class="admin-card-title">
                            <i class="ti ti-chart-area-line text-primary"></i> Admissions & Applications Trend
                        </h5>
                        <p class="text-muted fs-12 mb-0">6-Month volume analysis of incoming applications vs enrollments</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark border px-2 py-1 fs-11">Past 6 Months</span>
                        <a href="{{ route('admin.application.index') }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 fs-12">
                            View All Data
                        </a>
                    </div>
                </div>
                <div class="admin-card-body">
                    <div id="admissionsTrendChart" style="min-height: 290px;"></div>
                </div>
            </div>
        </div>

        <!-- Chart 2: Curriculum Distribution -->
        <div class="col-xl-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <h5 class="admin-card-title">
                            <i class="ti ti-chart-donut text-info"></i> Curriculum Share
                        </h5>
                        <p class="text-muted fs-12 mb-0">Applications distribution by academic board</p>
                    </div>
                    <a href="{{ route('admin.curriculum.index') }}" class="btn btn-sm btn-link text-primary p-0 fs-12 text-decoration-none">
                        Manage
                    </a>
                </div>
                <div class="admin-card-body d-flex flex-column justify-content-center align-items-center">
                    <div id="curriculumDonutChart" style="min-height: 250px; width: 100%;"></div>
                    <div class="mt-2 w-100 pt-3 border-top text-center fs-12 text-muted">
                        Total active boards tracked: <strong>{{ count($curriculumDistribution ?? []) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. CENTRAL COMMAND LAUNCHPAD (Quick Access Hubs) -->
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1 fs-16"><i class="ti ti-layout-grid-add text-primary me-2"></i>Academic Management Launchpad</h5>
                <p class="text-muted fs-13 mb-0">Direct shortcuts to manage the core entities of Radicle Study platform</p>
            </div>
            <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1">8 Core Modules</span>
        </div>

        <div class="row g-3">
            <!-- Launchpad Item 1: Student Details -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.students.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #dbeafe; color: #1d4ed8;">
                            <i class="ti ti-users"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Student Directory</h6>
                        <p class="text-muted fs-12 mb-2">Student profiles, parent contact info & assigned tuition subjects.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-primary fw-bold">
                        <span>Open Directory</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 2: Create Application -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.application.create') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #dcfce7; color: #15803d;">
                            <i class="ti ti-file-plus"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">New Application</h6>
                        <p class="text-muted fs-12 mb-2">Initiate new student onboarding, assign curriculum & subjects.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-success fw-bold">
                        <span>Create Application</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 3: Application Lists -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.application.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #fef3c7; color: #b45309;">
                            <i class="ti ti-clipboard-list"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Application Lists</h6>
                        <p class="text-muted fs-12 mb-2">Track applicant statuses, verify details, and convert to tuition.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-warning-emphasis fw-bold">
                        <span>View Applications</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 4: Faculty Management -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.faculty.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #ede9fe; color: #6d28d9;">
                            <i class="ti ti-school"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Faculty Management</h6>
                        <p class="text-muted fs-12 mb-2">Create educators, assign classes, and inspect weekly schedules.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-purple fw-bold" style="color: #6d28d9;">
                        <span>Manage Staff</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 5: Batch Management -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.batches.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #e0f2fe; color: #0369a1;">
                            <i class="ti ti-stack-2"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Batch Cohorts</h6>
                        <p class="text-muted fs-12 mb-2">Configure timings, day slots, faculty allocation & student caps.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-info fw-bold">
                        <span>Manage Batches</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 6: Tuition Records -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.tuition.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #ffedd5; color: #c2410c;">
                            <i class="ti ti-building-bank"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Tuition Management</h6>
                        <p class="text-muted fs-12 mb-2">Active tuition contracts, hourly rates, and subject statuses.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-orange fw-bold" style="color: #c2410c;">
                        <span>View Tuition List</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 7: Enquiry / CRM Leads -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.enquiry.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #fce7f3; color: #be185d;">
                            <i class="ti ti-mail-opened"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Enquiries & CRM</h6>
                        <p class="text-muted fs-12 mb-2">Lead pipeline, WhatsApp follow-ups, and student conversions.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-pink fw-bold" style="color: #be185d;">
                        <span>Review Enquiries</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>

            <!-- Launchpad Item 8: Academic Masters -->
            <div class="col-xl-3 col-md-4 col-sm-6">
                <a href="{{ route('admin.curriculum.index') }}" class="launchpad-card">
                    <div>
                        <div class="launchpad-icon" style="background-color: #f1f5f9; color: #334155;">
                            <i class="ti ti-settings-cog"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 fs-14">Academic Masters</h6>
                        <p class="text-muted fs-12 mb-2">Curriculum boards, grade levels, and subject syllabus catalog.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top fs-12 text-dark fw-bold">
                        <span>Setup Masters</span>
                        <i class="ti ti-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- 6. OPERATIONS CENTER (Unified Activity Matrix) -->
    <div class="row g-4 mb-4">
        <!-- Operations Activity Hub Tabs (Full Width) -->
        <div class="col-12">
            <div class="admin-card">
                <div class="admin-card-header pb-2">
                    <div>
                        <h5 class="admin-card-title mb-1">
                            <i class="ti ti-activity text-primary"></i> Live Operations Matrix
                        </h5>
                        <p class="text-muted fs-12 mb-0">Inspect real-time incoming applications, students, enquiries, fee logs & active cohorts</p>
                    </div>
                </div>

                <!-- Custom Modern Tabs -->
                <div class="px-3 pt-2 bg-light border-bottom">
                    <ul class="nav admin-nav-tabs" id="operationsMatrixTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-applications" data-bs-toggle="tab" data-bs-target="#content-applications" type="button" role="tab" aria-selected="true">
                                <i class="ti ti-file-text fs-15"></i> Recent Applications
                                <span class="badge bg-primary-subtle text-primary rounded-pill fs-10 px-2 ms-1">{{ count($recentApplications ?? []) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-students" data-bs-toggle="tab" data-bs-target="#content-students" type="button" role="tab" aria-selected="false">
                                <i class="ti ti-users fs-15"></i> Enrolled Students
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill fs-10 px-2 ms-1">{{ count($recentStudents ?? []) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-enquiries" data-bs-toggle="tab" data-bs-target="#content-enquiries" type="button" role="tab" aria-selected="false">
                                <i class="ti ti-mail fs-15"></i> Enquiries
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill fs-10 px-2 ms-1">{{ count($recentEnquiries ?? []) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-payments" data-bs-toggle="tab" data-bs-target="#content-payments" type="button" role="tab" aria-selected="false">
                                <i class="ti ti-receipt-2 fs-15"></i> Recent Payments
                                <span class="badge bg-success-subtle text-success rounded-pill fs-10 px-2 ms-1">{{ count($recentPayments ?? []) }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-batches" data-bs-toggle="tab" data-bs-target="#content-batches" type="button" role="tab" aria-selected="false">
                                <i class="ti ti-stack-2 fs-15"></i> Active Batches
                                <span class="badge bg-info-subtle text-info rounded-pill fs-10 px-2 ms-1">{{ count($activeBatches ?? []) }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="operationsMatrixTabsContent">
                    
                    <!-- TAB 1: RECENT APPLICATIONS -->
                    <div class="tab-pane fade show active" id="content-applications" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table admin-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Student / Code</th>
                                        <th>Curriculum & Grade</th>
                                        <th>Parent Contact</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentApplications as $app)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-sm rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                        {{ strtoupper(substr($app->student_name ?? 'S', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-0 fs-13 text-dark">{{ $app->student_name }}</h6>
                                                        <span class="text-muted fs-11">{{ $app->application_code ?? 'APP-' . $app->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark fs-12">{{ $app->curriculum ?? 'General' }}</div>
                                                <span class="text-muted fs-11">{{ $app->grade ?? 'Class N/A' }}</span>
                                            </td>
                                            <td>
                                                <div class="fs-12 text-dark">{{ $app->parent_name ?? 'Parent N/A' }}</div>
                                                <span class="text-muted fs-11">{{ $app->phone_number ?? '-' }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $statusLower = strtolower($app->status ?? 'pending');
                                                    $statusClass = 'badge-soft-pending';
                                                    if (in_array($statusLower, ['approved', 'admitted', 'joined', 'converted'])) {
                                                        $statusClass = 'badge-soft-approved';
                                                    } elseif (in_array($statusLower, ['rejected', 'cancelled'])) {
                                                        $statusClass = 'badge-soft-danger';
                                                    }
                                                @endphp
                                                <span class="{{ $statusClass }} text-capitalize">{{ $app->status ?? 'Pending' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.application.show', $app->id) }}" class="btn btn-sm btn-light border py-1 px-2 fs-12 text-primary" title="View Application Details">
                                                    <i class="ti ti-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="ti ti-inbox fs-28 d-block mb-1 text-muted"></i>
                                                No recent applications found. <a href="{{ route('admin.application.create') }}" class="text-primary fw-semibold">Create First Application</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('admin.application.index') }}" class="btn btn-sm btn-outline-primary fw-semibold px-3">
                                View All Applications in Table <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TAB 2: ENROLLED STUDENTS -->
                    <div class="tab-pane fade" id="content-students" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table admin-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Student / Enrollment ID</th>
                                        <th>Parent & Contact</th>
                                        <th>Location / Country</th>
                                        <th>Enrolled Date</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentStudents as $student)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-sm rounded-circle bg-info-subtle text-info fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                        {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-0 fs-13 text-dark">{{ $student->student_name }}</h6>
                                                        <span class="badge bg-light border text-muted fs-11">{{ $student->enrollment_number ?? 'RSENR-' . $student->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fs-12 text-dark fw-semibold">{{ $student->parent_name ?? 'Parent' }}</div>
                                                <span class="text-muted fs-11">{{ $student->phone_number ?? $student->email ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <div class="fs-12 text-dark">{{ $student->location ?? 'Global' }}</div>
                                                <span class="text-muted fs-11">{{ $student->country ?? 'India' }}</span>
                                            </td>
                                            <td>
                                                <span class="text-muted fs-12">{{ $student->created_at ? $student->created_at->format('M d, Y') : '-' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-light border py-1 px-2 fs-12 text-info" title="View Student Profile">
                                                    <i class="ti ti-user"></i> Profile
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="ti ti-users fs-28 d-block mb-1 text-muted"></i>
                                                No enrolled students found yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-info fw-semibold px-3">
                                View Complete Student Directory <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TAB 3: ENQUIRIES -->
                    <div class="tab-pane fade" id="content-enquiries" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table admin-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Enquiry / Student</th>
                                        <th>Board / Grade</th>
                                        <th>WhatsApp / Phone</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentEnquiries as $enq)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-sm rounded-circle bg-warning-subtle text-warning-emphasis fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                        {{ strtoupper(substr($enq->student_name ?? 'E', 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold mb-0 fs-13 text-dark">{{ $enq->student_name }}</h6>
                                                        <span class="text-muted fs-11">{{ $enq->enquiry_code ?? 'ENQ-' . $enq->id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark fs-12">{{ $enq->curriculum ?? 'Curriculum' }}</div>
                                                <span class="text-muted fs-11">{{ $enq->grade ?? 'Class' }}</span>
                                            </td>
                                            <td>
                                                <div class="fs-12 text-dark">{{ $enq->whatsapp_number ?? '-' }}</div>
                                                <span class="text-muted fs-11">{{ $enq->country ?? 'WhatsApp Lead' }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $enqStatus = strtolower($enq->status ?? 'new');
                                                    $enqClass = 'badge-soft-info';
                                                    if ($enqStatus === 'converted') {
                                                        $enqClass = 'badge-soft-approved';
                                                    } elseif (in_array($enqStatus, ['lost', 'closed'])) {
                                                        $enqClass = 'badge-soft-danger';
                                                    }
                                                @endphp
                                                <span class="{{ $enqClass }} text-capitalize">{{ $enq->status ?? 'New' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.enquiry.show', $enq->id) }}" class="btn btn-sm btn-light border py-1 px-2 fs-12 text-warning-emphasis">
                                                    <i class="ti ti-eye"></i> Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="ti ti-mail fs-28 d-block mb-1 text-muted"></i>
                                                No recent enquiries recorded. <a href="{{ route('admin.enquiry.create') }}" class="text-primary fw-semibold">Add New Lead</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('admin.enquiry.index') }}" class="btn btn-sm btn-outline-warning fw-semibold px-3">
                                View All Enquiry Leads <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TAB 4: RECENT PAYMENTS -->
                    <div class="tab-pane fade" id="content-payments" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table admin-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Student / Month</th>
                                        <th>Amount</th>
                                        <th>Payment Mode</th>
                                        <th>Status</th>
                                        <th class="text-end">Txn Ref</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPayments as $payment)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark fs-13">{{ $payment->studentDetail->student_name ?? 'Student' }}</div>
                                                <span class="text-muted fs-11">{{ $payment->payment_month ?? 'General' }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-success fs-14">₹{{ number_format($payment->amount ?? 0, 2) }}</div>
                                                <span class="text-muted fs-11">{{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : ($payment->created_at ? $payment->created_at->format('M d, Y') : '-') }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border fs-11">{{ $payment->payment_method ?? 'Online / Bank' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge-soft-paid text-capitalize">{{ $payment->payment_status ?? 'Paid' }}</span>
                                            </td>
                                            <td class="text-end font-monospace text-muted fs-11">
                                                {{ $payment->transaction_id ?? 'TXN-' . $payment->id }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="ti ti-receipt-2 fs-28 d-block mb-1 text-muted"></i>
                                                No recent tuition payments found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-success fw-semibold px-3">
                                View Complete Tuition Payment Ledger <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- TAB 5: ACTIVE BATCHES -->
                    <div class="tab-pane fade" id="content-batches" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table admin-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Batch Name & Code</th>
                                        <th>Curriculum & Grade / Subject</th>
                                        <th>Assigned Faculty</th>
                                        <th>Schedule / Timing</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($activeBatches as $batch)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark fs-13">{{ $batch->batch_name ?? 'Batch' }}</div>
                                                <span class="badge bg-light border text-muted fs-11">{{ $batch->batch_code ?? 'BATCH-' . $batch->id }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark fs-12">{{ $batch->curriculum ?? 'Curriculum' }}</div>
                                                <span class="text-muted fs-11">{{ $batch->grade ?? '' }} {{ !empty($batch->subject) ? '• ' . $batch->subject : '' }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-sm rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 11px;">
                                                        {{ strtoupper(substr($batch->faculty->user->name ?? 'F', 0, 1)) }}
                                                    </div>
                                                    <span class="fs-12 text-dark fw-medium">{{ $batch->faculty->user->name ?? 'Unassigned' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-dark fs-12"><i class="ti ti-calendar-time me-1 text-primary"></i> {{ $batch->formatted_schedule ?? 'Standard Schedule' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge-soft-active text-capitalize">{{ $batch->status ?? 'Active' }}</span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.batches.show', $batch->id) }}" class="btn btn-sm btn-light border py-1 px-2 fs-12 text-primary" title="Inspect Batch">
                                                    <i class="ti ti-eye"></i> View Batch
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="ti ti-stack-2 fs-28 d-block mb-1 text-muted"></i>
                                                No active batches found. <a href="{{ route('admin.batches.index') }}" class="text-primary fw-semibold">Create First Batch</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-outline-primary fw-semibold px-3">
                                View & Manage All Batches <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Admissions & Applications Trend Area Chart
    const trendMonths = {!! json_encode(!empty($chartData['months']) ? $chartData['months'] : ['May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct']) !!};
    const trendApplications = {!! json_encode(!empty($chartData['applications']) ? $chartData['applications'] : [0, 0, 0, 0, 0, 0]) !!};
    const trendStudents = {!! json_encode(!empty($chartData['students']) ? $chartData['students'] : [0, 0, 0, 0, 0, 0]) !!};

    const trendChartEl = document.querySelector("#admissionsTrendChart");
    if (trendChartEl && typeof ApexCharts !== 'undefined') {
        const trendOptions = {
            series: [
                {
                    name: 'Applications Received',
                    data: trendApplications
                },
                {
                    name: 'Enrolled Students',
                    data: trendStudents
                }
            ],
            chart: {
                type: 'area',
                height: 290,
                toolbar: { show: false },
                zoom: { enabled: false },
                fontFamily: 'inherit'
            },
            colors: ['#3b82f6', '#10b981'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            markers: {
                size: 4,
                strokeWidth: 2,
                hover: { size: 6 }
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                yaxis: { lines: { show: true } }
            },
            xaxis: {
                categories: trendMonths,
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: {
                    style: { colors: '#64748b', fontSize: '12px' }
                }
            },
            yaxis: {
                min: 0,
                forceNiceScale: true,
                labels: {
                    style: { colors: '#64748b', fontSize: '12px' },
                    formatter: function(val) { return Math.round(val); }
                }
            },
            tooltip: {
                shared: true,
                theme: 'light',
                y: {
                    formatter: function(val) {
                        return val + ' candidates';
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                markers: { radius: 12 },
                itemMargin: { horizontal: 10, vertical: 0 }
            }
        };

        const trendChart = new ApexCharts(trendChartEl, trendOptions);
        trendChart.render();
    }

    // 2. Curriculum Distribution Donut Chart
    const curriculumData = {!! json_encode($curriculumDistribution ?? []) !!};
    let curLabels = [];
    let curSeries = [];

    if (curriculumData && curriculumData.length > 0) {
        curLabels = curriculumData.map(c => c.name);
        curSeries = curriculumData.map(c => parseInt(c.count) || 1);
    } else {
        curLabels = ['CBSE', 'ICSE', 'Cambridge', 'State Board'];
        curSeries = [40, 25, 20, 15];
    }

    const donutChartEl = document.querySelector("#curriculumDonutChart");
    if (donutChartEl && typeof ApexCharts !== 'undefined') {
        const donutOptions = {
            series: curSeries,
            labels: curLabels,
            chart: {
                type: 'donut',
                height: 250,
                fontFamily: 'inherit'
            },
            colors: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4'],
            stroke: { width: 2, colors: ['#ffffff'] },
            dataLabels: { enabled: false },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '12px',
                itemMargin: { horizontal: 8, vertical: 4 }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '13px', color: '#64748b' },
                            value: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: 700,
                                color: '#0f172a',
                                formatter: function(val) { return val; }
                            },
                            total: {
                                show: true,
                                label: 'Total Enquiries',
                                fontSize: '11px',
                                color: '#94a3b8',
                                formatter: function(w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            tooltip: {
                theme: 'light',
                y: {
                    formatter: function(val) { return val + ' inquiries/students'; }
                }
            }
        };

        const donutChart = new ApexCharts(donutChartEl, donutOptions);
        donutChart.render();
    }
});
</script>
@endsection
