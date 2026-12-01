@extends('faculty.layout')

@section('content')
<style>
/* Outer white container card matching other pages */
.page-wrapper > .card {
    background: #ffffff !important;
    border: 1px solid #E6EAED !important;
    border-radius: 12px !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02) !important;
    margin: 0.5rem 0.5rem 1.5rem 0.5rem !important;
    padding: 0 !important;
}

/* ========================================================
   FACULTY DASHBOARD - LIGHT PALE & SYSTEMATIC DESIGN SYSTEM
   ======================================================== */
.faculty-dashboard-area {
    font-family: inherit;
    color: #334155;
}

/* 1. Welcome Hero Banner */
.faculty-hero-banner {
    background: linear-gradient(135deg, #f0fdf4 0%, #f0f9ff 50%, #faf5ff 100%);
    border: 1px solid #dcfce7;
    border-radius: 18px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(22, 163, 74, 0.04);
    padding: 1.5rem 1.75rem;
    margin-bottom: 1.5rem;
}
.faculty-hero-banner::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(22, 163, 74, 0.06) 0%, transparent 70%);
    pointer-events: none;
}
.faculty-hero-avatar {
    width: 64px;
    height: 64px;
    background: #ffffff;
    color: #16a34a;
    border: 3px solid #bbf7d0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 800;
    box-shadow: 0 4px 14px rgba(22, 163, 74, 0.1);
    flex-shrink: 0;
}

/* Hero Action Buttons */
.hero-action-btn {
    background: #ffffff;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 16px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    text-decoration: none;
}
.hero-action-mint {
    color: #15803d;
    border: 1px solid #bbf7d0;
}
.hero-action-mint:hover {
    background: #f0fdf4;
    color: #166534;
    border-color: #86efac;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(22, 163, 74, 0.08);
}
.hero-action-sky {
    color: #0284c7;
    border: 1px solid #bae6fd;
}
.hero-action-sky:hover {
    background: #f0f9ff;
    color: #0369a1;
    border-color: #7dd3fc;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(2, 132, 199, 0.08);
}
.hero-action-slate {
    color: #475467;
    border: 1px solid #e2e8f0;
}
.hero-action-slate:hover {
    background: #f8fafc;
    color: #0f172a;
    border-color: #cbd5e1;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* Hero Bottom Ribbon */
.hero-summary-ribbon {
    border-top: 1px solid rgba(220, 252, 231, 0.9);
    margin-top: 1.15rem;
    padding-top: 1rem;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.25rem;
}
.hero-ribbon-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12.5px;
    color: #475467;
}

/* 2. Pale Stat Cards */
.pale-stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 0.85rem 1.15rem;
    height: 100%;
    position: relative;
    overflow: hidden;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.pale-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
}
.pale-stat-mint {
    background: #f7fdf9;
    border: 1px solid #dcfce7;
}
.pale-stat-mint:hover {
    border-color: #bbf7d0;
}
.pale-stat-sky {
    background: #f8fbff;
    border: 1px solid #e0f2fe;
}
.pale-stat-sky:hover {
    border-color: #bae6fd;
}
.pale-stat-lavender {
    background: #faf8ff;
    border: 1px solid #ede9fe;
}
.pale-stat-lavender:hover {
    border-color: #ddd6fe;
}
.pale-stat-amber {
    background: #fffdf5;
    border: 1px solid #fef3c7;
}
.pale-stat-amber:hover {
    border-color: #fde68a;
}

.stat-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.stat-icon-mint {
    background: #dcfce7;
    color: #16a34a;
}
.stat-icon-sky {
    background: #e0f2fe;
    color: #0284c7;
}
.stat-icon-lavender {
    background: #ede9fe;
    color: #7c3aed;
}
.stat-icon-amber {
    background: #fef3c7;
    color: #d97706;
}

/* 3. Section Cards & Tables */
.pale-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    margin-bottom: 1.5rem;
}
.pale-card-header {
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7;
    padding: 0.95rem 1.35rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.pale-header-pill {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.pale-table {
    margin-bottom: 0;
    width: 100%;
}
.pale-table thead tr {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.pale-table thead th {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    padding: 0.85rem 1rem;
    border: none;
    white-space: nowrap;
}
.pale-table tbody td {
    padding: 0.95rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: #334155;
}
.pale-table tbody tr:last-child td {
    border-bottom: none;
}
.pale-table tbody tr:hover {
    background-color: #f8fbff;
}

/* 4. Soft Pale Badges */
.pale-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 50px;
    line-height: 1.3;
}
.pale-badge-mint {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}
.pale-badge-sky {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
}
.pale-badge-lavender {
    background: #ede9fe;
    color: #6d28d9;
    border: 1px solid #ddd6fe;
}
.pale-badge-amber {
    background: #fef3c7;
    color: #b45309;
    border: 1px solid #fde68a;
}
.pale-badge-rose {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
}
.pale-badge-slate {
    background: #f1f5f9;
    color: #475467;
    border: 1px solid #e2e8f0;
}
.pale-badge-indigo {
    background: #e0e7ff;
    color: #4338ca;
    border: 1px solid #c7d2fe;
}
.pale-badge-teal {
    background: #ccfbf1;
    color: #0f766e;
    border: 1px solid #99f6e4;
}

/* 5. Profile Card */
.faculty-profile-cover {
    background: linear-gradient(135deg, #f0fdf4 0%, #ede9fe 100%);
    padding: 24px 16px 16px;
    text-align: center;
    border-bottom: 1px solid #edf2f7;
    border-radius: 16px 16px 0 0;
}
.profile-avatar-large {
    width: 76px;
    height: 76px;
    background: #ffffff;
    color: #16a34a;
    border: 3px solid #bbf7d0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 800;
    margin: 0 auto 10px;
    box-shadow: 0 4px 14px rgba(22, 163, 74, 0.12);
}
.profile-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: 12.5px;
}
.profile-info-row:last-child {
    border-bottom: none;
}
.info-icon-pill {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    margin-right: 8px;
    flex-shrink: 0;
}

/* 6. Quick Nav Tiles */
.pale-nav-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border-radius: 12px;
    background: #fafbfc;
    border: 1px solid #edf2f7;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    margin-bottom: 8px;
}
.pale-nav-tile:hover {
    background: #f8fbff;
    border-color: #bfdbfe;
    transform: translateX(3px);
}
.nav-tile-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}
</style>

<div class="content faculty-dashboard-area p-3 p-md-4">

    <!-- 1. Welcome Header Banner (Light Pale Modern Pastel) -->
    <div class="faculty-hero-banner">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="faculty-hero-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <span class="pale-badge pale-badge-mint">
                            <i class="ti ti-school fs-13"></i> Faculty Portal
                        </span>
                        @if($faculty && $faculty->faculty_code)
                            <span class="pale-badge pale-badge-indigo font-monospace">
                                <i class="ti ti-barcode fs-13"></i> {{ $faculty->faculty_code }}
                            </span>
                        @endif
                        <span class="pale-badge {{ ($faculty->status ?? 'active') === 'active' ? 'pale-badge-mint' : 'pale-badge-rose' }}">
                            <i class="ti ti-circle-filled fs-8"></i> {{ ucfirst($faculty->status ?? 'Active') }} Faculty
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark" style="font-size: 1.45rem; letter-spacing: -0.02em;">
                        Welcome back, {{ $user->name }}! 👩‍🏫
                    </h3>
                    <p class="text-muted mb-0 fs-13">
                        Monitor your allotted batches, enrolled students, curriculum schedules, and tuition courses.
                    </p>
                </div>
            </div>

            <!-- Quick Systematic Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('faculty.daily_classes.index') }}" class="hero-action-btn hero-action-mint">
                    <i class="ti ti-calendar-check fs-15 text-success"></i> Today's Classes & Availability
                </a>
                <a href="{{ route('faculty.schedule') }}" class="hero-action-btn hero-action-sky">
                    <i class="ti ti-calendar-time fs-15"></i> Time Sheet Calendar
                </a>
                <a href="{{ route('faculty.batches.index') }}" class="hero-action-btn hero-action-slate">
                    <i class="ti ti-school fs-15"></i> Allotted Batches
                </a>
            </div>
        </div>

        <!-- Pale Quick Information Strip -->
        <div class="hero-summary-ribbon">
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-sky">
                    <i class="ti ti-school fs-12"></i> {{ $stats['total_batches'] ?? 0 }} Batches
                </span>
                <span>Allotted Batches ({{ $stats['open_batches'] ?? 0 }} Open)</span>
            </div>
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-mint">
                    <i class="ti ti-users fs-12"></i> {{ $stats['total_students'] ?? 0 }} Students
                </span>
                <span>Active Learners</span>
            </div>
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-lavender">
                    <i class="ti ti-book-2 fs-12"></i> {{ $stats['total_tuitions'] ?? 0 }} Courses
                </span>
                <span>Tuition Modules</span>
            </div>
            <div class="hero-ribbon-item ms-auto d-none d-lg-inline-flex">
                <span class="text-muted fs-12">
                    <i class="ti ti-calendar me-1"></i> Academic Session {{ date('Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Alert Notifications (Soft Pale Styling) -->
    @if (session('status'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 14px;">
            <i class="ti ti-circle-check fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('status') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 11px;"></button>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 14px;">
            <i class="ti ti-circle-check fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 11px;"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 14px;">
            <i class="ti ti-alert-triangle fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="font-size: 11px;"></button>
        </div>
    @endif

    <!-- 2. Four Systematic Metric Cards with Light Pale Colors -->
    <div class="row g-2 mb-2">
        <!-- Metric 1: Allotted Batches (Pale Sky) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-sky">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Allotted Batches</span>
                        <div class="stat-icon-box stat-icon-sky">
                            <i class="ti ti-school"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['total_batches'] ?? 0 }}</h2>
                        <span class="pale-badge pale-badge-mint py-0.5 px-2">
                            <i class="ti ti-circle-check fs-11"></i> {{ $stats['open_batches'] ?? 0 }} Active Open
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">Total assigned batch classrooms</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('faculty.batches.index') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #0284c7;">
                        View Batches <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 2: Enrolled Students (Pale Mint) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-mint">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">My Students</span>
                        <div class="stat-icon-box stat-icon-mint">
                            <i class="ti ti-users"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['total_students'] ?? 0 }}</h2>
                        <span class="pale-badge pale-badge-mint py-0.5 px-2">
                            Enrolled
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">Under your batches & tuitions</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('faculty.students.index') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #16a34a;">
                        View Students <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 3: Tuition Courses (Pale Lavender) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-lavender">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Tuition Courses</span>
                        <div class="stat-icon-box stat-icon-lavender">
                            <i class="ti ti-book-2"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['total_tuitions'] ?? 0 }}</h2>
                        <span class="pale-badge pale-badge-lavender py-0.5 px-2">
                            {{ $stats['active_tuitions'] ?? 0 }} Active
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">{{ $stats['completed_tuitions'] ?? 0 }} modules completed</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('faculty.tuitions.index') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #7c3aed;">
                        View Tuitions <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 4: Account Status (Pale Amber) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-amber">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Faculty Status</span>
                        <div class="stat-icon-box stat-icon-amber">
                            <i class="ti ti-badge-check"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.45rem; line-height: 1.1;">
                            {{ ucfirst($faculty->status ?? 'Active') }}
                        </h3>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="pale-badge pale-badge-amber py-0.5 px-2">
                            <i class="ti ti-school fs-11"></i> {{ $faculty->qualification ?? 'Faculty Member' }}
                        </span>
                    </div>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('faculty.profile') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #d97706;">
                        Profile Details <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Main Systematic Layout Grid (8 Columns Left | 4 Columns Right) -->
    <div class="row g-2">
        <!-- LEFT COLUMN (Col-lg-8): Allotted Batches & My Students -->
        <div class="col-lg-8">

            <!-- Panel 1: My Allotted Batches -->
            <div class="pale-card">
                <div class="pale-card-header">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="pale-header-pill" style="background: #e0f2fe; color: #0284c7;">
                            <i class="ti ti-school"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">My Allotted Batches</h6>
                            <small class="text-muted fs-12">Classrooms assigned to your teaching schedule</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="pale-badge pale-badge-sky">
                            {{ $stats['total_batches'] ?? 0 }} Batches
                        </span>
                        <a href="{{ route('faculty.batches.index') }}" class="btn btn-sm hero-action-btn hero-action-sky py-1 px-2.5 fs-12">
                            View All <i class="ti ti-arrow-right ms-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="pale-table align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-3">Batch Code & Name</th>
                                    <th>Subject & Grade</th>
                                    <th>Curriculum</th>
                                    <th>Enrolled</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentBatches as $batch)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2.5">
                                                <div class="avatar avatar-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #e0f2fe; color: #0284c7; flex-shrink: 0;">
                                                    <i class="ti ti-chalkboard fs-15"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold fs-13" style="color: #0284c7;">{{ $batch->batch_code }}</div>
                                                    <div class="text-dark fw-semibold fs-13">{{ $batch->batch_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark fs-13">{{ $batch->subject }}</div>
                                            <span class="text-muted fs-12">{{ $batch->grade }}</span>
                                        </td>
                                        <td>
                                            <span class="pale-badge pale-badge-indigo">
                                                {{ $batch->curriculum }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pale-badge pale-badge-slate">
                                                <i class="ti ti-user fs-10 text-primary"></i> {{ $batch->tuition_subjects_count }} / {{ $batch->max_students }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($batch->status === 'open')
                                                <span class="pale-badge pale-badge-mint">
                                                    <i class="ti ti-circle-filled fs-7"></i> Open
                                                </span>
                                            @else
                                                <span class="pale-badge pale-badge-slate">
                                                    Closed
                                                </span>
                                            @endif
                                        </td>
                                        <td class="pe-3 text-end">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="{{ route('faculty.batches.show', $batch->id) }}" class="btn btn-sm hero-action-btn hero-action-sky py-1 px-2.5 fs-12">
                                                    <i class="ti ti-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 50px; height: 50px; background: #f0f7ff; color: #0284c7;">
                                                <i class="ti ti-inbox fs-24"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">No Batches Allotted</h6>
                                            <p class="text-muted fs-12 mb-0">You currently have no batches assigned to your faculty profile.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Panel 2: My Students Under Batches -->
            <div class="pale-card">
                <div class="pale-card-header" style="background: #f7fdf9;">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="pale-header-pill" style="background: #dcfce7; color: #16a34a;">
                            <i class="ti ti-users"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">My Students Under Batches</h6>
                            <small class="text-muted fs-12">Students actively enrolled in your batches and tuitions</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="pale-badge pale-badge-mint">
                            Total: {{ $stats['total_students'] ?? 0 }}
                        </span>
                        <a href="{{ route('faculty.students.index') }}" class="btn btn-sm hero-action-btn hero-action-mint py-1 px-2.5 fs-12">
                            All Students <i class="ti ti-arrow-right ms-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="pale-table align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-3">Enrollment #</th>
                                    <th>Student Name</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentStudents as $student)
                                    <tr>
                                        <td class="ps-3">
                                            <span class="pale-badge pale-badge-indigo font-monospace fs-11">
                                                {{ $student->enrollment_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar avatar-xs rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px; background: #e0f2fe; color: #0284c7;">
                                                    {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13">{{ $student->student_name }}</div>
                                                    <span class="text-muted fs-11">{{ $student->student_type ?? 'Regular Student' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-dark fs-12 fw-medium">{{ $student->phone_number ?? 'N/A' }}</div>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">{{ $student->email ?? '' }}</small>
                                        </td>
                                        <td>
                                            <span class="pale-badge {{ $student->status === 'active' ? 'pale-badge-mint' : 'pale-badge-slate' }}">
                                                <i class="ti ti-circle-filled fs-7"></i> {{ ucfirst($student->status ?? 'active') }}
                                            </span>
                                        </td>
                                        <td class="pe-3 text-end">
                                            <a href="{{ route('faculty.students.show', $student->id) }}" class="btn btn-sm hero-action-btn hero-action-slate py-1 px-2.5 fs-12">
                                                <i class="ti ti-user me-1"></i> Profile
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 50px; height: 50px; background: #f0fdf4; color: #16a34a;">
                                                <i class="ti ti-users-minus fs-24"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">No Students Enrolled</h6>
                                            <p class="text-muted fs-12 mb-0">No students are currently allotted to your batches.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (Col-lg-4): Faculty Profile, Navigation & Coordinator -->
        <div class="col-lg-4">

            <!-- Card 1: Faculty Profile Summary Card (Pale Mint/Emerald Theme) -->
            <div class="pale-card">
                <div class="faculty-profile-cover">
                    <div class="profile-avatar-large">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.15rem;">
                        {{ $user->name }}
                    </h5>
                    @if($faculty && $faculty->faculty_code)
                        <span class="pale-badge pale-badge-indigo font-monospace mb-1.5">
                            <i class="ti ti-barcode fs-12"></i> {{ $faculty->faculty_code }}
                        </span>
                    @endif
                    <div>
                        <span class="pale-badge {{ ($faculty->status ?? 'active') === 'active' ? 'pale-badge-mint' : 'pale-badge-rose' }}">
                            <i class="ti ti-circle-filled fs-7"></i> {{ ucfirst($faculty->status ?? 'Active') }} Faculty Staff
                        </span>
                    </div>
                </div>

                <div class="p-3">
                    <!-- Systematic Aligned Contact & Faculty Credentials -->
                    <div class="mb-3">
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #e0f2fe; color: #0284c7;"><i class="ti ti-mail"></i></span>
                                Email
                            </span>
                            <span class="fw-semibold text-dark text-truncate ps-2" style="max-width: 170px;" title="{{ $user->email }}">
                                {{ $user->email }}
                            </span>
                        </div>
                        @if($faculty)
                            <div class="profile-info-row">
                                <span class="text-muted d-flex align-items-center">
                                    <span class="info-icon-pill" style="background: #dcfce7; color: #16a34a;"><i class="ti ti-phone"></i></span>
                                    Phone
                                </span>
                                <span class="fw-semibold text-dark">{{ $faculty->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="profile-info-row">
                                <span class="text-muted d-flex align-items-center">
                                    <span class="info-icon-pill" style="background: #ede9fe; color: #7c3aed;"><i class="ti ti-school"></i></span>
                                    Qualification
                                </span>
                                <span class="fw-semibold text-dark text-truncate ps-2" style="max-width: 150px;" title="{{ $faculty->qualification ?? 'N/A' }}">
                                    {{ $faculty->qualification ?? 'N/A' }}
                                </span>
                            </div>
                            <div class="profile-info-row">
                                <span class="text-muted d-flex align-items-center">
                                    <span class="info-icon-pill" style="background: #fef3c7; color: #d97706;"><i class="ti ti-briefcase"></i></span>
                                    Experience
                                </span>
                                <span class="fw-semibold text-dark">{{ $faculty->experience ?? 'N/A' }}</span>
                            </div>
                            <div class="profile-info-row">
                                <span class="text-muted d-flex align-items-center">
                                    <span class="info-icon-pill" style="background: #fff1f2; color: #e11d48;"><i class="ti ti-map-pin"></i></span>
                                    Address
                                </span>
                                <span class="fw-semibold text-dark text-truncate ps-2" style="max-width: 150px;" title="{{ $faculty->address ?? 'N/A' }}">
                                    {{ $faculty->address ?? 'N/A' }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Teaching Subjects List -->
                    @if($faculty && !empty($faculty->subjects))
                        <div class="p-2.5 rounded-3 mb-3" style="background: #fafbfc; border: 1px solid #edf2f7;">
                            <label class="text-muted fs-11 fw-bold uppercase d-block mb-1.5" style="letter-spacing: 0.05em;">Teaching Subjects</label>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach((array) $faculty->subjects as $subj)
                                    <span class="pale-badge pale-badge-teal fs-11">{{ $subj }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('faculty.profile') }}" class="btn w-100 hero-action-btn hero-action-mint justify-content-center py-2">
                        <i class="ti ti-edit me-1"></i> Edit Profile & Settings
                    </a>
                </div>
            </div>

            <!-- Card 2: Faculty Quick Pages Navigation Hub -->
            <div class="pale-card">
                <div class="pale-card-header">
                    <div class="d-flex align-items-center gap-">
                        <div class="pale-header-pill" style="background: #f1f5f9; color: #475467;">
                            <i class="ti ti-apps"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;">Faculty Portal Hub</h6>
                    </div>
                    <span class="pale-badge pale-badge-slate" style="font-size: 10.5px;">Quick Links</span>
                </div>
                <div class="p-3">
                    <!-- Schedule Tile -->
                    <a href="{{ route('faculty.schedule') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #dcfce7; color: #16a34a;">
                                <i class="ti ti-calendar-time"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Time Sheet & Schedule</div>
                                <small class="text-muted fs-11">Weekly teaching timetable</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-mint fs-10">Live</span>
                    </a>

                    <!-- Batches Tile -->
                    <a href="{{ route('faculty.batches.index') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #e0f2fe; color: #0284c7;">
                                <i class="ti ti-school"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Allotted Batches</div>
                                <small class="text-muted fs-11">Manage assigned batches</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-sky fs-11">{{ $stats['total_batches'] ?? 0 }}</span>
                    </a>

                    <!-- Students Tile -->
                    <a href="{{ route('faculty.students.index') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #ccfbf1; color: #0f766e;">
                                <i class="ti ti-users"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">My Students</div>
                                <small class="text-muted fs-11">Student roster & profiles</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-teal fs-11">{{ $stats['total_students'] ?? 0 }}</span>
                    </a>

                    <!-- Tuitions Tile -->
                    <!-- Tuition Courses Tile -->
                    <a href="{{ route('faculty.tuitions.index') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #ede9fe; color: #7c3aed;">
                                <i class="ti ti-book-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Tuition Courses</div>
                                <small class="text-muted fs-11">Course syllabi & tuitions</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-lavender fs-11">{{ $stats['total_tuitions'] ?? 0 }}</span>
                    </a>


                    <!-- Profile Tile -->
                    <a href="{{ route('faculty.profile') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #fef3c7; color: #d97706;">
                                <i class="ti ti-user-circle"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Faculty Profile</div>
                                <small class="text-muted fs-11">Credentials & password</small>
                            </div>
                        </div>
                        <i class="ti ti-chevron-right text-muted fs-14"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
