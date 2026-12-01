@extends('admin.layout')

@section('styles')
<style>
    .cancelled-page-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
    }
    .cancelled-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cancelled-stat-card {
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        height: 100%;
    }
    .cancelled-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
    }
    .cancelled-stat-card.is-active {
        border-width: 1.5px;
        box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.08);
    }
    .stat-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .lifecycle-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .lifecycle-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.9rem;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all 0.15s ease;
    }
    .lifecycle-tab:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }
    .lifecycle-tab.active-all {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .lifecycle-tab.active-pending {
        background: #fef3c7;
        color: #92400e;
        border-color: #f59e0b;
    }
    .lifecycle-tab.active-rescheduled {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #3b82f6;
    }
    .lifecycle-tab.active-completed {
        background: #ecfdf5;
        color: #047857;
        border-color: #10b981;
    }
    .lifecycle-tab .tab-count {
        font-size: 11px;
        font-weight: 700;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.08);
    }
    .lifecycle-tab.active-all .tab-count {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
    .badge-soft-success {
        background-color: #ecfdf5 !important;
        color: #027a48 !important;
        border: 1px solid #a7f3d0 !important;
    }
    .badge-soft-warning {
        background-color: #fffbeb !important;
        color: #b54708 !important;
        border: 1px solid #fde68a !important;
    }
    .badge-soft-danger {
        background-color: #fef2f2 !important;
        color: #b42318 !important;
        border: 1px solid #fecdca !important;
    }
    .badge-soft-primary {
        background-color: #eff6ff !important;
        color: #175cd3 !important;
        border: 1px solid #bfdbfe !important;
    }
    .badge-soft-secondary {
        background-color: #f8fafc !important;
        color: #475467 !important;
        border: 1px solid #e2e8f0 !important;
    }
    .badge-soft-purple {
        background-color: #f5f3ff !important;
        color: #6d28d9 !important;
        border: 1px solid #ddd6fe !important;
    }
    .time-slot-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
        font-weight: 600;
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
        background: #f1f5f9;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }
    /* Prevent layout.blade.php sticky last-child from overlapping adjacent columns */
    .cancelled-table-wrap .table th:last-child,
    .cancelled-table-wrap .table td:last-child {
        position: static !important;
        box-shadow: none !important;
        background-color: transparent !important;
    }
    .cancelled-table-wrap .table thead th {
        background-color: #f8fafc !important;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .cancelled-table-wrap .table tbody td {
        padding: 1rem;
        vertical-align: top;
        white-space: normal !important;
        word-break: break-word;
        border-bottom: 1px solid #f1f5f9;
    }
    .cancelled-table-wrap .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .cancelled-reason-box {
        font-size: 12.5px;
        line-height: 1.45;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fee2e2;
        border-radius: 8px;
        padding: 0.45rem 0.65rem;
        display: inline-block;
        max-width: 100%;
    }
    .participant-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 12px;
    }
    .btn-view-rescheduled {
        background: #f5f3ff;
        color: #6d28d9;
        border: 1px solid #ddd6fe;
        font-weight: 600;
        white-space: nowrap;
    }
    .btn-view-rescheduled:hover {
        background: #ede9fe;
        color: #5b21b6;
        border-color: #c4b5fd;
    }
</style>
@endsection

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="cancelled-page-header mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-start align-items-sm-center gap-3">
                    <div class="cancelled-header-icon">
                        <i class="ti ti-calendar-off fs-22"></i>
                    </div>
                    <div>
                        <h4 class="page-title mb-1 fw-bold text-dark">Cancelled Classes & Rescheduling</h4>
                        <p class="text-muted fs-13 mb-0">
                            Track all cancelled class sessions across batches and 1-on-1 tuitions, check mutual availability, and reschedule makeup sessions while retaining Google Meet links.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('admin.weekly_tuition.index') }}" class="btn btn-outline-primary btn-sm px-3">
                    <i class="ti ti-calendar-time me-1"></i> Weekly Tuition Schedule
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Metric KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Cancelled -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}" class="text-decoration-none d-block h-100">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'all' ? 'is-active border-primary' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Cancelled</span>
                        <span class="stat-icon-box bg-danger-subtle text-danger">
                            <i class="ti ti-calendar-off fs-18"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark">{{ $counts['total'] }}</h3>
                    <div class="fs-12 text-muted">All cancelled sessions</div>
                </div>
            </a>
        </div>

        <!-- Pending Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}" class="text-decoration-none d-block h-100">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'pending' ? 'is-active border-warning' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-warning fw-bold text-uppercase">Pending Reschedule</span>
                        <span class="stat-icon-box bg-warning-subtle text-warning">
                            <i class="ti ti-clock-pause fs-18"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-warning">{{ $counts['pending'] }}</h3>
                    <div class="fs-12 text-muted">Needs makeup slot booking</div>
                </div>
            </a>
        </div>

        <!-- Rescheduled Makeup Sessions -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}" class="text-decoration-none d-block h-100">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'rescheduled' ? 'is-active border-info' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-info fw-bold text-uppercase">Rescheduled Upcoming</span>
                        <span class="stat-icon-box bg-info-subtle text-info">
                            <i class="ti ti-calendar-share fs-18"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-info">{{ $counts['rescheduled'] }}</h3>
                    <div class="fs-12 text-muted">Upcoming makeup classes</div>
                </div>
            </a>
        </div>

        <!-- Completed After Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}" class="text-decoration-none d-block h-100">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'completed' ? 'is-active border-success' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-success fw-bold text-uppercase">Completed After Reschedule</span>
                        <span class="stat-icon-box bg-success-subtle text-success">
                            <i class="ti ti-check-double fs-18"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-success">{{ $counts['completed'] }}</h3>
                    <div class="fs-12 text-muted">Successfully conducted</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('admin.cancelled_classes.index') }}" method="GET" id="cancelledFilterForm">
                <!-- Lifecycle Tab Bar -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
                    <div class="lifecycle-tabs" role="tablist">
                        <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}"
                           class="lifecycle-tab {{ $statusFilter === 'all' ? 'active-all' : '' }}">
                            <span>All Cancelled</span>
                            <span class="tab-count">{{ $counts['total'] }}</span>
                        </a>
                        <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}"
                           class="lifecycle-tab {{ $statusFilter === 'pending' ? 'active-pending' : '' }}">
                            <i class="ti ti-clock-pause"></i>
                            <span>Pending Reschedule</span>
                            <span class="tab-count">{{ $counts['pending'] }}</span>
                        </a>
                        <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}"
                           class="lifecycle-tab {{ $statusFilter === 'rescheduled' ? 'active-rescheduled' : '' }}">
                            <i class="ti ti-calendar-share"></i>
                            <span>Rescheduled Upcoming</span>
                            <span class="tab-count">{{ $counts['rescheduled'] }}</span>
                        </a>
                        <a href="{{ route('admin.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}"
                           class="lifecycle-tab {{ $statusFilter === 'completed' ? 'active-completed' : '' }}">
                            <i class="ti ti-check-double"></i>
                            <span>Completed</span>
                            <span class="tab-count">{{ $counts['completed'] }}</span>
                        </a>
                    </div>

                    <input type="hidden" name="reschedule_status" value="{{ $statusFilter }}">
                </div>

                <!-- Secondary Filters Row -->
                <div class="row g-2 align-items-end">
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">From Date</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">To Date</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">Assigned Faculty</label>
                        <select name="faculty_id" class="form-select form-select-sm">
                            <option value="">All Faculties</option>
                            @foreach($faculties as $fac)
                                <option value="{{ $fac->id }}" {{ (string) $facultyId === (string) $fac->id ? 'selected' : '' }}>
                                    {{ $fac->user->name ?? $fac->faculty_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">Class Type</label>
                        <select name="class_type" class="form-select form-select-sm">
                            <option value="">All Class Types</option>
                            <option value="one_to_one" {{ $classType === 'one_to_one' ? 'selected' : '' }}>1-on-1 Tuition</option>
                            <option value="batch" {{ $classType === 'batch' ? 'selected' : '' }}>Batch Class</option>
                            <option value="demo_class" {{ $classType === 'demo_class' ? 'selected' : '' }}>Demo Class</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-8">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Subject, student, faculty..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary"><i class="ti ti-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-4">
                        <a href="{{ route('admin.cancelled_classes.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Reset Filters">
                            <i class="ti ti-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Cancelled Classes Table Card -->
    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 14px;">
        <div class="card-body p-0">
            @if($sessions->count() > 0)
                <div class="table-responsive cancelled-table-wrap">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 145px;">Original Session</th>
                                <th style="width: 195px;">Class Details</th>
                                <th style="width: 210px;">Faculty &amp; Student(s)</th>
                                <th style="width: 225px;">Cancellation Reason</th>
                                <th style="width: 195px;">Reschedule &amp; Meet</th>
                                <th class="text-end" style="width: 175px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                                @php
                                    $sessionDate = \Carbon\Carbon::parse($session->session_date);
                                    $meetLink = null;
                                    if ($session->class_type === 'batch' && $session->batch) {
                                        $meetLink = $session->batch->googleMeetLink->meet_link ?? null;
                                    } elseif ($session->tuitionSubject) {
                                        $meetLink = $session->tuitionSubject->effective_meet_link->meet_link ?? null;
                                    }
                                    $rStage = $session->reschedule_stage;
                                    $targetSession = $session->rescheduledTo;
                                @endphp
                                <tr>
                                    <!-- Original Date & Time -->
                                    <td>
                                        <div class="fw-bold text-dark fs-13">{{ $sessionDate->format('d M Y') }}</div>
                                        <div class="fs-12 text-muted mb-2">{{ $sessionDate->format('l') }}</div>
                                        <span class="time-slot-badge">
                                            <i class="ti ti-clock fs-12 text-muted"></i>
                                            {{ $session->time_slot }}
                                        </span>
                                    </td>

                                    <!-- Class Details -->
                                    <td>
                                        <div class="fw-bold text-dark fs-13 mb-2">
                                            {{ $session->title }}
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            @if($session->class_type === 'batch')
                                                <span class="badge badge-soft-primary fs-11">
                                                    <i class="ti ti-stack-2 me-1"></i> Batch
                                                </span>
                                            @elseif($session->class_type === 'one_to_one')
                                                <span class="badge badge-soft-purple fs-11">
                                                    <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                                </span>
                                            @else
                                                <span class="badge badge-soft-warning fs-11">
                                                    <i class="ti ti-presentation me-1"></i> Demo Class
                                                </span>
                                            @endif

                                            @if($session->subject)
                                                <span class="badge badge-soft-secondary fs-11">{{ $session->subject }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Faculty & Student(s) -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <div class="participant-avatar bg-primary-subtle text-primary">
                                                <i class="ti ti-chalkboard"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-semibold text-dark fs-13">
                                                    {{ $session->faculty?->user?->name ?? 'Unassigned' }}
                                                </div>
                                                @if($session->faculty?->faculty_code)
                                                    <div class="fs-11 text-muted">{{ $session->faculty->faculty_code }}</div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center gap-2 pt-1 border-top border-light">
                                            <div class="participant-avatar bg-secondary-subtle text-secondary">
                                                <i class="ti ti-user"></i>
                                            </div>
                                            <div class="min-w-0">
                                                @if($session->class_type === 'batch')
                                                    @php
                                                        $bStudents = $session->batch ? $session->batch->tuitionSubjects->map(fn($ts) => $ts->studentDetail)->filter()->unique('id') : collect();
                                                    @endphp
                                                    <div class="fs-12 fw-semibold text-dark">
                                                        Batch ({{ $bStudents->count() }} students)
                                                    </div>
                                                    @if($bStudents->count() > 0)
                                                        <div class="fs-11 text-muted" title="{{ $bStudents->pluck('student_name')->join(', ') }}">
                                                            {{ $bStudents->pluck('student_name')->take(2)->join(', ') }}
                                                            @if($bStudents->count() > 2) +{{ $bStudents->count() - 2 }} more @endif
                                                        </div>
                                                    @endif
                                                @elseif($session->tuitionSubject && $session->tuitionSubject->studentDetail)
                                                    <div class="fw-semibold text-dark fs-12">
                                                        {{ $session->tuitionSubject->studentDetail->student_name }}
                                                    </div>
                                                    @php
                                                        $studentPhone = $session->tuitionSubject->studentDetail->contact_number ?? $session->tuitionSubject->studentDetail->whatsapp_number ?? null;
                                                    @endphp
                                                    @if($studentPhone)
                                                        <div class="fs-11 text-muted">{{ $studentPhone }}</div>
                                                    @endif
                                                @elseif($session->demoClass && $session->demoClass->enquiry)
                                                    <div class="fw-semibold text-dark fs-12">
                                                        {{ $session->demoClass->enquiry->student_name }}
                                                    </div>
                                                @else
                                                    <span class="text-muted fs-12">-</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Cancellation Reason -->
                                    <td>
                                        @if($session->reason)
                                            <div class="cancelled-reason-box">
                                                <i class="ti ti-note me-1"></i>{{ $session->reason }}
                                            </div>
                                        @else
                                            <span class="text-muted fs-12 fst-italic">No reason recorded</span>
                                        @endif
                                        @if($session->updater)
                                            <div class="fs-11 text-muted mt-2">
                                                <i class="ti ti-user-edit me-1"></i>By: {{ $session->updater->name }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Reschedule Lifecycle Status & Google Meet -->
                                    <td>
                                        @if($rStage === 'pending_reschedule')
                                            <span class="badge badge-soft-warning px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-clock-pause me-1"></i> Pending Reschedule
                                            </span>
                                            <div class="fs-11 text-muted mt-1">Awaiting makeup slot</div>
                                        @elseif($rStage === 'rescheduled_upcoming')
                                            <span class="badge badge-soft-purple px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-calendar-share me-1"></i> Rescheduled
                                            </span>
                                            @if($targetSession)
                                                <div class="fs-12 fw-bold text-dark mt-1">
                                                    {{ \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y') }}
                                                </div>
                                                <div class="fs-11 text-muted">{{ $targetSession->time_slot }}</div>
                                            @endif
                                        @elseif($rStage === 'completed_after_reschedule')
                                            <span class="badge badge-soft-success px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-check-double me-1"></i> Completed
                                            </span>
                                            @if($targetSession)
                                                <div class="fs-11 text-muted mt-1">
                                                    Conducted {{ \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge badge-soft-secondary px-2 py-1 fs-12">Cancelled</span>
                                        @endif

                                        <div class="mt-2">
                                            @if(!empty($meetLink))
                                                <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer"
                                                   class="badge badge-soft-success text-decoration-none d-inline-flex align-items-center gap-1 fs-11"
                                                   title="Open Google Meet (Preserved on Reschedule): {{ $meetLink }}">
                                                    <i class="ti ti-video"></i> Meet Link
                                                </a>
                                            @else
                                                <span class="badge badge-soft-secondary fs-11">
                                                    <i class="ti ti-video-off me-1"></i> No Meet Link
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="text-end">
                                        @if($rStage === 'pending_reschedule')
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="{{ route('admin.cancelled_classes.reschedule_page', $session->id) }}"
                                                   class="btn btn-primary btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1 text-nowrap"
                                                   title="Open weekly timetable chart to reschedule this class">
                                                    <i class="ti ti-calendar-share"></i> Reschedule
                                                </a>

                                                <!-- Restore Button -->
                                                <form action="{{ route('admin.cancelled_classes.restore', $session->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Restore this class back to Available?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm px-2 shadow-none" title="Restore back to Available">
                                                        <i class="ti ti-arrow-back-up"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif($targetSession)
                                            <a href="{{ route('admin.weekly_tuition.index', ['date' => $targetSession->session_date->format('Y-m-d')]) }}"
                                               class="btn btn-view-rescheduled btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1"
                                               title="View rescheduled class on {{ $targetSession->session_date->format('d M Y') }}">
                                                <i class="ti ti-external-link"></i> View Rescheduled
                                            </a>
                                        @else
                                            <span class="text-muted fs-12">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($sessions->hasPages())
                    <div class="p-3 border-top d-flex justify-content-between align-items-center">
                        <div class="fs-12 text-muted">
                            Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }} cancelled sessions
                        </div>
                        <div>
                            {{ $sessions->links() }}
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="avatar avatar-xl bg-light rounded-circle mx-auto mb-3 text-muted d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-off fs-32"></i>
                    </div>
                    <h5 class="fw-bold text-dark">No Cancelled Classes Found</h5>
                    <p class="text-muted fs-13 mb-0">
                        @if($statusFilter !== 'all' || $search || $dateFrom || $dateTo || $facultyId || $classType)
                            No cancelled sessions match your current filter parameters. Try clearing your filters.
                        @else
                            There are currently no cancelled class sessions in the system.
                        @endif
                    </p>
                    @if($statusFilter !== 'all' || $search || $dateFrom || $dateTo || $facultyId || $classType)
                        <div class="mt-3">
                            <a href="{{ route('admin.cancelled_classes.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-refresh me-1"></i> Reset All Filters
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

