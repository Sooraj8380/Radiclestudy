@extends('students.layout')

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
   STUDENT DASHBOARD - LIGHT PALE & SYSTEMATIC DESIGN SYSTEM
   ======================================================== */
.student-dashboard-area {
    font-family: inherit;
    color: #334155;
}

/* 1. Welcome Hero Banner */
.student-hero-banner {
    background: linear-gradient(135deg, #f0f7ff 0%, #f5f3ff 50%, #fdf4ff 100%);
    border: 1px solid #e0e7ff;
    border-radius: 18px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(99, 102, 241, 0.04);
    padding: 1.5rem 1.75rem;
    margin-bottom: 1.5rem;
}
.student-hero-banner::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.06) 0%, transparent 70%);
    pointer-events: none;
}
.student-hero-avatar {
    width: 64px;
    height: 64px;
    background: #ffffff;
    color: #2563eb;
    border: 3px solid #dbeafe;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 800;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.1);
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
.hero-action-sky {
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.hero-action-sky:hover {
    background: #eff6ff;
    color: #1e40af;
    border-color: #93c5fd;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.08);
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
.hero-action-amber {
    color: #b45309;
    border: 1px solid #fde68a;
}
.hero-action-amber:hover {
    background: #fffbeb;
    color: #92400e;
    border-color: #fcd34d;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(217, 119, 6, 0.08);
}

/* Hero Bottom Ribbon */
.hero-summary-ribbon {
    border-top: 1px solid rgba(226, 232, 240, 0.85);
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
.pale-stat-sky {
    background: #f8fbff;
    border: 1px solid #e0f2fe;
}
.pale-stat-sky:hover {
    border-color: #bae6fd;
}
.pale-stat-mint {
    background: #f7fdf9;
    border: 1px solid #dcfce7;
}
.pale-stat-mint:hover {
    border-color: #bbf7d0;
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
.stat-icon-sky {
    background: #e0f2fe;
    color: #0284c7;
}
.stat-icon-mint {
    background: #dcfce7;
    color: #16a34a;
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
.pale-badge-sky {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
}
.pale-badge-mint {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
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
.student-profile-cover {
    background: linear-gradient(135deg, #f0f7ff 0%, #ede9fe 100%);
    padding: 24px 16px 16px;
    text-align: center;
    border-bottom: 1px solid #edf2f7;
    border-radius: 16px 16px 0 0;
}
.profile-avatar-large {
    width: 76px;
    height: 76px;
    background: #ffffff;
    color: #2563eb;
    border: 3px solid #dbeafe;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 800;
    margin: 0 auto 10px;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.12);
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

<div class="content student-dashboard-area p-3 p-md-4">

    <!-- 1. Welcome Header Banner (Light Pale Modern Pastel) -->
    <div class="student-hero-banner">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="student-hero-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <span class="pale-badge pale-badge-sky">
                            <i class="ti ti-school fs-13"></i> Student Portal
                        </span>
                        @if($studentDetail && $studentDetail->enrollment_number)
                            <span class="pale-badge pale-badge-indigo font-monospace">
                                <i class="ti ti-id fs-13"></i> {{ $studentDetail->enrollment_number }}
                            </span>
                        @endif
                        <span class="pale-badge pale-badge-mint">
                            <i class="ti ti-circle-filled fs-8"></i> Active Student
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark" style="font-size: 1.45rem; letter-spacing: -0.02em;">
                        Welcome back, {{ $user->name }}! 🎓
                    </h3>
                    <p class="text-muted mb-0 fs-13">
                        Track your enrolled subjects, faculty batches, tuition timings, and fee transactions seamlessly.
                    </p>
                </div>
            </div>

            <!-- Quick Systematic Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('student.schedule') }}" class="hero-action-btn hero-action-sky">
                    <i class="ti ti-calendar-time fs-15"></i> Class Schedule
                </a>
                <a href="{{ route('student.profile') }}" class="hero-action-btn hero-action-slate">
                    <i class="ti ti-user-circle fs-15"></i> My Profile
                </a>
                <a href="{{ route('student.fees') }}" class="hero-action-btn hero-action-amber">
                    <i class="ti ti-receipt-2 fs-15"></i> Fee History
                </a>
            </div>
        </div>

        <!-- Pale Quick Information Strip -->
        <div class="hero-summary-ribbon">
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-amber">
                    <i class="ti ti-cash fs-12"></i> ₹{{ number_format($stats['monthly_commitment'], 2) }}
                </span>
                <span>Monthly Commitment</span>
            </div>
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-mint">
                    <i class="ti ti-check fs-12"></i> {{ $stats['active_tuitions'] }} Active
                </span>
                <span>Ongoing Tuitions</span>
            </div>
            <div class="hero-ribbon-item">
                <span class="pale-badge pale-badge-lavender">
                    <i class="ti ti-certificate fs-12"></i> {{ $stats['completed_tuitions'] }} Finished
                </span>
                <span>Completed Courses</span>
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
    <div class="row  mb-2">
        <!-- Metric 1: Enrolled Subjects (Pale Sky) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-sky">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Enrolled Subjects</span>
                        <div class="stat-icon-box stat-icon-sky">
                            <i class="ti ti-book-2"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['total_subjects'] }}</h2>
                        <span class="pale-badge pale-badge-mint py-0.5 px-2">
                            <i class="ti ti-circle-check fs-11"></i> {{ $stats['active_subjects'] }} Active
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">Total curricular subjects registered</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('student.subjects') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #0284c7;">
                        View Subjects <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 2: Active Tuitions (Pale Mint) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-mint">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Active Tuitions</span>
                        <div class="stat-icon-box stat-icon-mint">
                            <i class="ti ti-school"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['active_tuitions'] }}</h2>
                        <span class="pale-badge pale-badge-mint py-0.5 px-2">
                            Ongoing
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">Live batches & 1-on-1 sessions</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('student.tuitions') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #16a34a;">
                        View Tuitions <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 3: Completed Courses (Pale Lavender) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-lavender">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Completed Courses</span>
                        <div class="stat-icon-box stat-icon-lavender">
                            <i class="ti ti-certificate"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h2 class="fw-bold mb-0 text-dark" style="font-size: 1.55rem; line-height: 1.1;">{{ $stats['completed_tuitions'] }}</h2>
                        <span class="pale-badge pale-badge-lavender py-0.5 px-2">
                            Completed
                        </span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 11.5px; line-height: 1.3;">Modules finished successfully</p>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('student.tuitions', ['status' => 'completed']) }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #7c3aed;">
                        View History <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Metric 4: Fees Summary (Pale Amber) -->
        <div class="col-sm-6 col-xl-3">
            <div class="pale-stat-card pale-stat-amber">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 fw-bold text-uppercase" style="color: #64748b; letter-spacing: 0.04em;">Fees Paid</span>
                        <div class="stat-icon-box stat-icon-amber">
                            <i class="ti ti-receipt-2"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.45rem; line-height: 1.1;">₹{{ number_format($stats['total_paid_fees'], 2) }}</h3>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if($stats['pending_fees'] > 0)
                            <span class="pale-badge pale-badge-rose py-0.5 px-2">
                                <i class="ti ti-clock fs-11"></i> ₹{{ number_format($stats['pending_fees'], 2) }} Pending
                            </span>
                        @else
                            <span class="pale-badge pale-badge-mint py-0.5 px-2">
                                <i class="ti ti-check fs-11"></i> All Cleared
                            </span>
                        @endif
                    </div>
                </div>
                <div class="pt-2 mt-2 border-top border-light">
                    <a href="{{ route('student.fees') }}" class="fw-semibold text-decoration-none d-inline-flex align-items-center" style="font-size: 11.5px; color: #d97706;">
                        View Receipts <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Main Systematic Layout Grid (8 Columns Left | 4 Columns Right) -->
    <div class="row g-2">
        <!-- LEFT COLUMN (Col-lg-8): Tuitions & Payments -->
        <div class="col-lg-8">

            <!-- Card 1: My Active Tuitions & Batches -->
            <div class="pale-card">
                <div class="pale-card-header">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="pale-header-pill" style="background: #e0f2fe; color: #0284c7;">
                            <i class="ti ti-school"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">My Active Tuitions & Batches</h6>
                            <small class="text-muted fs-12">Assigned schedules, tutors, and learning modules</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="pale-badge pale-badge-mint">
                            {{ $stats['active_tuitions'] }} Active
                        </span>
                        <a href="{{ route('student.tuitions') }}" class="btn btn-sm hero-action-btn hero-action-sky py-1 px-2.5 fs-12">
                            View All <i class="ti ti-arrow-right ms-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="pale-table align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-3">Subject / Course</th>
                                    <th>Curriculum & Grade</th>
                                    <th>Assigned Batch</th>
                                    <th>Assigned Faculty</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTuitions as $tuition)
                                    @php
                                        $batch = $tuition->batches->first();
                                        $facultyName = $tuition->faculty->user->name ?? ($batch->faculty->user->name ?? 'Faculty Assigned');
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2.5">
                                                <div class="avatar avatar-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: #e0f2fe; color: #0284c7; flex-shrink: 0;">
                                                    <i class="ti ti-book-2 fs-15"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13 d-flex align-items-center gap-1.5 flex-wrap">
                                                        {{ $tuition->subjects }}
                                                        @if($tuition->extraHourAssignments()->where('status', 'active')->exists())
                                                            <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Active Extra Hours Assigned">
                                                                <i class="ti ti-clock-plus me-0.5"></i>Extra Hours
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <span class="pale-badge pale-badge-slate" style="font-size: 10.5px; padding: 1px 7px;">
                                                        {{ $tuition->course_type ?? 'Regular Tuition' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="pale-badge pale-badge-indigo mb-1 d-inline-block">
                                                {{ $tuition->curriculum }}
                                            </span>
                                            <div class="text-muted fs-12">{{ $tuition->grade }}</div>
                                        </td>
                                        <td>
                                            @if($batch)
                                                <div class="fw-semibold" style="color: #2563eb;">{{ $batch->batch_name }}</div>
                                                <span class="pale-badge pale-badge-slate font-monospace" style="font-size: 10.5px;">
                                                    {{ $batch->batch_code }}
                                                </span>
                                            @else
                                                <span class="pale-badge pale-badge-teal">
                                                    <i class="ti ti-user fs-10"></i> 1-on-1 Mentorship
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar avatar-xs rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 11px; background: #ede9fe; color: #7c3aed;">
                                                    {{ strtoupper(substr($facultyName, 0, 1)) }}
                                                </div>
                                                <span class="fw-medium text-dark fs-13">{{ $facultyName }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($tuition->status === 'completed')
                                                <span class="pale-badge pale-badge-slate">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="pale-badge pale-badge-mint">
                                                    <i class="ti ti-circle-filled fs-7"></i> Active
                                                </span>
                                            @endif
                                        </td>
                                        <td class="pe-3 text-end">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="{{ route('student.schedule') }}" class="btn btn-sm hero-action-btn hero-action-slate py-1 px-2 fs-12" title="View Time Sheet">
                                                    <i class="ti ti-calendar-time me-1 text-primary"></i> Schedule
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 50px; height: 50px; background: #f0f7ff; color: #0284c7;">
                                                <i class="ti ti-book-off fs-24"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">No Active Tuitions Found</h6>
                                            <p class="text-muted fs-12 mb-0">You are currently not enrolled in any ongoing tuition courses.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card 2: Recent Fee Payments & Invoices -->
            <div class="pale-card">
                <div class="pale-card-header" style="background: #fffdf9;">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="pale-header-pill" style="background: #fef3c7; color: #d97706;">
                            <i class="ti ti-receipt-2"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Recent Fee Payments & Invoices</h6>
                            <small class="text-muted fs-12">Transparent record of tuition fee transactions & status</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="pale-badge pale-badge-amber">
                            Total: ₹{{ number_format($stats['total_paid_fees'], 2) }}
                        </span>
                        <a href="{{ route('student.fees') }}" class="btn btn-sm hero-action-btn hero-action-amber py-1 px-2.5 fs-12">
                            All Receipts <i class="ti ti-arrow-right ms-0.5"></i>
                        </a>
                    </div>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="pale-table align-middle">
                            <thead>
                                <tr>
                                    <th class="ps-3">Payment Month</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Transaction ID</th>
                                    <th>Status</th>
                                    <th class="pe-3 text-end">Paid Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPayments as $payment)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar avatar-xs rounded-circle d-flex align-items-center justify-content-center" style="width: 26px; height: 26px; background: #fef3c7; color: #d97706;">
                                                    <i class="ti ti-calendar fs-13"></i>
                                                </div>
                                                <span class="fw-semibold text-dark fs-13">{{ $payment->payment_month }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold fs-13" style="color: #15803d;">₹{{ number_format($payment->amount, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="pale-badge pale-badge-slate">
                                                {{ $payment->payment_method ?? 'Bank Transfer' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="pale-badge pale-badge-slate font-monospace" style="font-size: 11px;">
                                                {{ $payment->transaction_id ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($payment->payment_status === 'paid')
                                                <span class="pale-badge pale-badge-mint">
                                                    <i class="ti ti-check fs-10"></i> Paid
                                                </span>
                                            @elseif($payment->payment_status === 'pending')
                                                <span class="pale-badge pale-badge-amber">
                                                    <i class="ti ti-clock fs-10"></i> Pending
                                                </span>
                                            @else
                                                <span class="pale-badge pale-badge-rose">
                                                    {{ ucfirst($payment->payment_status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="pe-3 text-end text-muted fs-12">
                                            {{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') : 'N/A' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 50px; height: 50px; background: #fffdf7; color: #d97706;">
                                                <i class="ti ti-receipt-off fs-24"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">No Transactions Recorded</h6>
                                            <p class="text-muted fs-12 mb-0">Fee payment receipts will show up here once generated.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (Col-lg-4): Student Profile, Navigation & Support -->
        <div class="col-lg-4">

            <!-- Card 1: Student Profile Summary Card (Pale Pastel Theme) -->
            <div class="pale-card">
                <div class="student-profile-cover">
                    <div class="profile-avatar-large">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.15rem;">
                        {{ $studentDetail->student_name ?? $user->name }}
                    </h5>
                    @if($studentDetail && $studentDetail->enrollment_number)
                        <span class="pale-badge pale-badge-indigo font-monospace mb-1.5">
                            <i class="ti ti-id fs-12"></i> {{ $studentDetail->enrollment_number }}
                        </span>
                    @endif
                    <div>
                        <span class="pale-badge pale-badge-mint">
                            <i class="ti ti-circle-filled fs-7"></i> Active Student Profile
                        </span>
                    </div>
                </div>

                <div class="p-3">
                    <!-- Systematic Aligned Contact & Academic Information -->
                    <div class="mb-3">
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #e0f2fe; color: #0284c7;"><i class="ti ti-mail"></i></span>
                                Email
                            </span>
                            <span class="fw-semibold text-dark text-truncate ps-2" style="max-width: 170px;" title="{{ $studentDetail->email ?? $user->email }}">
                                {{ $studentDetail->email ?? $user->email }}
                            </span>
                        </div>
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #dcfce7; color: #16a34a;"><i class="ti ti-phone"></i></span>
                                Phone
                            </span>
                            <span class="fw-semibold text-dark">{{ $studentDetail->phone_number ?? 'N/A' }}</span>
                        </div>
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #fff1f2; color: #e11d48;"><i class="ti ti-map-pin"></i></span>
                                Location
                            </span>
                            <span class="fw-semibold text-dark text-truncate ps-2" style="max-width: 160px;" title="{{ $studentDetail->location ?? 'N/A' }}, {{ $studentDetail->country ?? 'India' }}">
                                {{ $studentDetail->location ?? 'N/A' }}, {{ $studentDetail->country ?? 'India' }}
                            </span>
                        </div>
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #ede9fe; color: #7c3aed;"><i class="ti ti-user-check"></i></span>
                                Guardian
                            </span>
                            <span class="fw-semibold text-dark">{{ $studentDetail->parent_name ?? 'N/A' }}</span>
                        </div>
                        <div class="profile-info-row">
                            <span class="text-muted d-flex align-items-center">
                                <span class="info-icon-pill" style="background: #fef3c7; color: #d97706;"><i class="ti ti-world"></i></span>
                                Timezone
                            </span>
                            <span class="fw-semibold text-dark">{{ $studentDetail->timezone ?? 'IST' }}</span>
                        </div>
                    </div>

                    <a href="{{ route('student.profile') }}" class="btn w-100 hero-action-btn hero-action-sky justify-content-center py-2">
                        <i class="ti ti-user-circle me-1"></i> View Complete Profile
                    </a>
                </div>
            </div>

            <!-- Card 2: Student Quick Pages Navigation Hub -->
            <div class="pale-card">
                <div class="pale-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="pale-header-pill" style="background: #f1f5f9; color: #475467;">
                            <i class="ti ti-apps"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 14.5px;">Student Portal Hub</h6>
                    </div>
                    <span class="pale-badge pale-badge-slate" style="font-size: 10.5px;">Quick Links</span>
                </div>
                <div class="p-3">
                    <!-- Attendance Tile -->
                    <a href="{{ route('student.attendance.index') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #dcfce7; color: #16a34a;">
                                <i class="ti ti-clipboard-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">My Attendance</div>
                                <small class="text-muted fs-11">Subject-wise presence records</small>
                            </div>
                        </div>
                        <span class="pale-badge {{ ($attSummary['percentage'] ?? 0) >= 75 ? 'pale-badge-mint' : 'pale-badge-amber' }} fs-11">
                            {{ $attSummary['percentage'] ?? 0 }}%
                        </span>
                    </a>

                    <!-- Schedule Tile -->
                    <a href="{{ route('student.schedule') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #e0f2fe; color: #0284c7;">
                                <i class="ti ti-calendar-time"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Time Sheet & Schedule</div>
                                <small class="text-muted fs-11">Weekly live class calendar</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-sky fs-10">Calendar</span>
                    </a>

                    <!-- Subjects Tile -->
                    <a href="{{ route('student.subjects') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #ccfbf1; color: #0f766e;">
                                <i class="ti ti-book-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">My Subjects</div>
                                <small class="text-muted fs-11">Curriculum & grade subjects</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-teal fs-11">{{ $stats['total_subjects'] }}</span>
                    </a>

                    <!-- Tuitions Tile -->
                    <a href="{{ route('student.tuitions') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #ede9fe; color: #7c3aed;">
                                <i class="ti ti-school"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">My Tuitions</div>
                                <small class="text-muted fs-11">Assigned batches & tutors</small>
                            </div>
                        </div>
                        <span class="pale-badge pale-badge-lavender fs-11">{{ $stats['active_tuitions'] }}</span>
                    </a>


                    <!-- Fees Tile -->
                    <a href="{{ route('student.fees') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #fef3c7; color: #d97706;">
                                <i class="ti ti-receipt-2"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">Fee History & Receipts</div>
                                <small class="text-muted fs-11">Payment status & monthly invoices</small>
                            </div>
                        </div>
                        <i class="ti ti-chevron-right text-muted fs-14"></i>
                    </a>

                    <!-- Profile Tile -->
                    <a href="{{ route('student.profile') }}" class="pale-nav-tile">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="nav-tile-icon" style="background: #e0e7ff; color: #4338ca;">
                                <i class="ti ti-user-circle"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-13 text-dark">My Profile</div>
                                <small class="text-muted fs-11">Contact & Guardian Details</small>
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
