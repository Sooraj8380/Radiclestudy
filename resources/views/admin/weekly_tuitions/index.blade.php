@extends('admin.layout')

@section('styles')
<style>
    .daily-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
        background: #ffffff;
    }
    .daily-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }
    .class-card {
        border-radius: 14px;
        border: 1px solid #e9ecef;
        background: #ffffff;
        transition: all 0.2s ease;
        position: relative;
    }
    .class-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    }
    .class-card.selected {
        border-color: #2563eb !important;
        background-color: #f8faff !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2) !important;
    }
    .class-card.status-available {
        border-left: 5px solid #12b76a;
    }
    .class-card.status-pending {
        border-left: 5px solid #f59e0b;
    }
    .class-card.status-unavailable {
        border-left: 5px solid #f04438;
        background: #fffafa;
    }
    .class-card.status-cancelled {
        border-left: 5px solid #64748b;
        background: #f8fafc;
        opacity: 0.88;
    }
    .time-slot-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        font-weight: 700;
        padding: 0.35rem 0.7rem;
        border-radius: 8px;
        background: #f1f5f9;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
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
        background-color: #f4f3ff !important;
        color: #5925dc !important;
        border: 1px solid #d9d6fe !important;
    }

    /* Day of week pill navigation */
    .day-selector-wrap {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.35rem;
    }
    .day-pill-btn {
        flex: 1 0 auto;
        min-width: 110px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 0.6rem 0.85rem;
        text-align: center;
        text-decoration: none;
        color: #334155;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.2rem;
    }
    .day-pill-btn:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
    }
    .day-pill-btn.active {
        background: #12b76a;
        color: #ffffff;
        border-color: #12b76a;
        box-shadow: 0 4px 12px rgba(18, 183, 106, 0.25);
    }
    .day-pill-btn.active .day-name {
        color: #ffffff;
    }
    .day-pill-btn.active .day-date {
        color: rgba(255, 255, 255, 0.9);
    }
    .day-pill-btn.active .badge-count {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .day-pill-btn .day-name {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
    }
    .day-pill-btn .day-date {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }
    .day-pill-btn .badge-count {
        font-size: 11px;
        font-weight: 700;
        padding: 0.15rem 0.45rem;
        border-radius: 20px;
        background: #f1f5f9;
        color: #334155;
    }

    /* Premium Bulk Action Toolbar */
    .bulk-toolbar {
        position: sticky;
        top: 70px;
        z-index: 100;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 5px solid #dc2626;
        color: #1e293b;
        padding: 0.85rem 1.25rem;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
        animation: slideDown 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .bulk-toolbar.visible {
        display: flex;
    }

    .modal-header-close-btn {
        background: transparent !important;
        border: none !important;
        color: #ffffff !important;
        opacity: 0.9;
        font-size: 18px;
        line-height: 1;
        padding: 5px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: opacity 0.15s ease, background-color 0.15s ease;
    }
    .modal-header-close-btn:hover {
        opacity: 1;
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<div class="content">

    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-calendar-time me-2 text-primary"></i>Weekly Tuition Schedule & Sessions
            </h4>
            <p class="text-muted fs-13 mb-0">
                Monitor and manage all weekly tuition and batch classes across faculties, filter by date/time, and conduct individual or bulk cancellations with automated WhatsApp notifications.
            </p>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-circle-check fs-20"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Week Navigator Bar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            
            <!-- Left: Week Range Badge -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-13 fw-bold d-inline-flex align-items-center gap-2">
                    <i class="ti ti-calendar-event fs-16"></i>
                    Week: {{ $startOfWeek->format('d M Y') }} – {{ $endOfWeek->format('d M Y') }}
                </span>
                @if($startOfWeek->isCurrentWeek())
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                        <i class="ti ti-point-filled"></i> Current Week
                    </span>
                @endif
            </div>

            <!-- Right: Prev / Next Week & Date Selector -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['week_start' => $startOfWeek->copy()->subWeek()->format('Y-m-d'), 'date' => 'all'])) }}" 
                   class="btn btn-outline-secondary btn-sm shadow-none" title="Previous Week">
                    <i class="ti ti-chevron-left me-1"></i> Prev Week
                </a>

                @if(!$startOfWeek->isCurrentWeek())
                    <a href="{{ route('admin.weekly_tuition.index') }}" class="btn btn-primary btn-sm shadow-none">
                        <i class="ti ti-calendar me-1"></i> Current Week
                    </a>
                @endif

                <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['week_start' => $startOfWeek->copy()->addWeek()->format('Y-m-d'), 'date' => 'all'])) }}" 
                   class="btn btn-outline-secondary btn-sm shadow-none" title="Next Week">
                    Next Week <i class="ti ti-chevron-right ms-1"></i>
                </a>

                <!-- Jump to Specific Date Form -->
                <form action="{{ route('admin.weekly_tuition.index') }}" method="GET" class="d-inline-flex align-items-center ms-2">
                    @foreach(request()->except(['date', 'week_start']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <input type="date" name="date" value="{{ $effectiveDate !== 'all' ? $effectiveDate : $startOfWeek->format('Y-m-d') }}" 
                           class="form-control form-control-sm" style="width: 145px;" onchange="this.form.submit()" title="Jump to Date">
                </form>
            </div>
        </div>
    </div>

    <!-- Day of Week Selector Bar (7 Days + Whole Week) -->
    <div class="mb-4">
        <div class="day-selector-wrap">
            <!-- Whole Week Option -->
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->except(['date']), ['week_start' => $startOfWeek->format('Y-m-d'), 'date' => 'all'])) }}" 
               class="day-pill-btn {{ $effectiveDate === 'all' ? 'active' : '' }}" style="min-width: 140px;">
                <span class="day-name">Full Week</span>
                <span class="day-date">All Days</span>
                <span class="badge-count">{{ $counts['total'] }}</span>
            </a>

            <!-- 7 Individual Days -->
            @foreach($weekDays as $day)
                <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->except(['date']), ['week_start' => $startOfWeek->format('Y-m-d'), 'date' => $day['date']])) }}" 
                   class="day-pill-btn {{ $effectiveDate === $day['date'] ? 'active' : '' }}">
                    <span class="day-name">
                        {{ $day['day_name'] }}
                        @if($day['is_today'])
                            <i class="ti ti-point-filled text-danger" title="Today"></i>
                        @endif
                    </span>
                    <span class="day-date">{{ $day['formatted'] }}</span>
                    <span class="badge-count">{{ $day['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Summary Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Total Classes</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $counts['total'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-event fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-muted">
                    {{ $effectiveDate === 'all' ? 'Whole week schedule' : \Carbon\Carbon::parse($effectiveDate)->format('l, d M Y') }}
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Staff Available</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ $counts['available'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-success fw-semibold">Ready to conduct (Active by default)</div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Cancelled Classes</span>
                        <h3 class="fw-bold text-secondary mt-1 mb-0">{{ $counts['cancelled'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-ban fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-secondary fw-semibold">Sessions cancelled</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.weekly_tuition.index') }}" method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="week_start" value="{{ $startOfWeek->format('Y-m-d') }}">
                <input type="hidden" name="date" value="{{ $effectiveDate }}">
                <input type="hidden" name="status" value="{{ $statusFilter }}">

                <!-- Time Slot Filter -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-12 fw-semibold text-muted mb-1">
                        <i class="ti ti-clock me-1 text-primary"></i>Time Slot Filter
                    </label>
                    <select name="time" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- All Time Slots --</option>
                        @foreach($distinctTimeSlots as $ts)
                            <option value="{{ $ts }}" {{ $selectedTime === $ts ? 'selected' : '' }}>
                                {{ $ts }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Faculty Filter -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-12 fw-semibold text-muted mb-1">
                        <i class="ti ti-user me-1 text-primary"></i>Assigned Faculty
                    </label>
                    <select name="faculty_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- All Faculties --</option>
                        @foreach($faculties as $fac)
                            <option value="{{ $fac->id }}" {{ $selectedFaculty == $fac->id ? 'selected' : '' }}>
                                {{ $fac->user ? $fac->user->name : 'Faculty #' . $fac->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class Type Filter -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-12 fw-semibold text-muted mb-1">
                        <i class="ti ti-category me-1 text-primary"></i>Class Type
                    </label>
                    <select name="class_type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- All Types --</option>
                        <option value="one_to_one" {{ $selectedType === 'one_to_one' ? 'selected' : '' }}>1-on-1 Tuition</option>
                        <option value="batch" {{ $selectedType === 'batch' ? 'selected' : '' }}>Batch Session</option>
                        <option value="demo_class" {{ $selectedType === 'demo_class' ? 'selected' : '' }}>Demo Class</option>
                    </select>
                </div>

                <!-- Search Input -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-12 fw-semibold text-muted mb-1">
                        <i class="ti ti-search me-1 text-primary"></i>Search
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search student, faculty, subject...">
                        <button class="btn btn-primary" type="submit"><i class="ti ti-search"></i></button>
                    </div>
                </div>

                <!-- Reset Filters -->
                <div class="col-md-1 col-sm-12 text-end">
                    <a href="{{ route('admin.weekly_tuition.index', ['week_start' => $startOfWeek->format('Y-m-d'), 'date' => $effectiveDate]) }}" 
                       class="btn btn-outline-secondary btn-sm w-100" title="Reset all filters">
                        <i class="ti ti-refresh"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <ul class="nav custom-underline-tabs mb-4">
        <li class="nav-item">
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'all'])) }}" 
               class="nav-link {{ $statusFilter === 'all' ? 'active' : '' }}">
                <i class="ti ti-list"></i> All Classes <span class="tab-pill-badge badge-blue">{{ $counts['total'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'available'])) }}" 
               class="nav-link {{ $statusFilter === 'available' ? 'active tab-green' : '' }}">
                <i class="ti ti-check text-success"></i> Staff Available <span class="tab-pill-badge badge-green">{{ $counts['available'] }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'cancelled', 'reschedule_filter' => 'all'])) }}" 
               class="nav-link {{ $statusFilter === 'cancelled' ? 'active tab-red' : '' }}">
                <i class="ti ti-ban text-secondary"></i> Cancelled <span class="tab-pill-badge">{{ $counts['cancelled'] }}</span>
            </a>
        </li>
    </ul>

    @if($statusFilter === 'cancelled')
        <!-- Cancelled Lifecycle Breakdown Sub-Filters -->
        <div class="d-flex align-items-center gap-2 flex-wrap mb-3 p-2 bg-light rounded border">
            <span class="fs-12 fw-bold text-muted text-uppercase ms-1 me-1"><i class="ti ti-filter me-1"></i> Cancelled Status:</span>
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'cancelled', 'reschedule_filter' => 'all'])) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">
                All Cancelled ({{ $counts['cancelled'] }})
            </a>
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'cancelled', 'reschedule_filter' => 'pending'])) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
                <i class="ti ti-clock-pause me-1"></i> Pending Reschedule ({{ $counts['cancelled_pending'] ?? 0 }})
            </a>
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'cancelled', 'reschedule_filter' => 'rescheduled'])) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'rescheduled' ? 'btn-info text-white fw-bold' : 'btn-outline-info' }}">
                <i class="ti ti-calendar-share me-1"></i> Rescheduled Upcoming ({{ $counts['cancelled_rescheduled'] ?? 0 }})
            </a>
            <a href="{{ route('admin.weekly_tuition.index', array_merge(request()->query(), ['status' => 'cancelled', 'reschedule_filter' => 'completed'])) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'completed' ? 'btn-success fw-bold' : 'btn-outline-success' }}">
                <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ $counts['cancelled_completed'] ?? 0 }})
            </a>
        </div>
    @endif

    <!-- Master Selection Header & Floating Bulk Toolbar -->
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
        <div class="form-check d-flex align-items-center gap-2">
            <input class="form-check-input fs-16" type="checkbox" id="selectAllSessions">
            <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer user-select-none" for="selectAllSessions">
                Select All Tuitions on this Page
            </label>
        </div>
        <div class="fs-12 text-muted">
            Showing <strong>{{ $sessions->count() }}</strong> tuition sessions
        </div>
    </div>

    <!-- Floating / Sticky Bulk Action Toolbar -->
    <div id="bulkToolbar" class="bulk-toolbar shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fs-13 fw-bold rounded-pill d-inline-flex align-items-center gap-1.5">
                <i class="ti ti-checkbox fs-16"></i>
                <span id="selectedCount" class="ms-1">0 </span> Sessions Selected
            </span>
            <span class="fs-13 text-muted fw-medium d-none d-md-inline">Cancel selected tuitions for this day / schedule:</span>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Bulk Cancel Button (Only Option as requested) -->
            <button type="button" class="btn btn-danger btn-sm shadow-sm d-inline-flex align-items-center gap-1.5 px-3 py-1.5 fw-semibold rounded-pill" data-bs-toggle="modal" data-bs-target="#modalBulkCancel">
                <i class="ti ti-ban fs-16 me-2"></i> Cancel Selected Tuitions
            </button>

            <!-- Deselect All Button -->
            <button type="button" class="btn btn-outline-secondary btn-sm px-2.5 shadow-none rounded-circle" onclick="deselectAllSessions()" title="Clear Selection">
                <i class="ti ti-x"></i>
            </button>
        </div>
    </div>

    <!-- Form for Bulk Operations -->
    <form id="bulkActionForm" method="POST" action="{{ route('admin.weekly_tuition.bulk_status') }}">
        @csrf
        <input type="hidden" name="status" id="bulkStatusValue" value="cancelled">
        <input type="hidden" name="reason" id="bulkReasonValue" value="">
        <input type="hidden" name="send_whatsapp" id="bulkSendWaValue" value="1">
        <div id="bulkSelectedInputsContainer"></div>
    </form>

    <!-- Tuition Sessions List -->
    @if($sessions->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <div class="avatar avatar-xl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="ti ti-calendar-off fs-32"></i>
                </div>
                <h5 class="fw-bold text-dark">No Tuition Sessions Found</h5>
                <p class="text-muted fs-13 mb-3">
                    @if($statusFilter !== 'all')
                        No sessions match the filter <strong>"{{ ucfirst($statusFilter) }}"</strong> for this selection.
                    @else
                        There are no tuition or batch sessions scheduled for this period.
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.weekly_tuition.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-calendar me-1"></i> Current Week
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($sessions as $session)
                @php
                    $recipients = $session->getRecipients();
                    $meetLink = $session->meet_link;
                    $sessionDateCarbon = \Carbon\Carbon::parse($session->session_date);
                @endphp
                <div class="col-12">
                    <div class="class-card status-{{ $session->status }} p-3 shadow-sm" id="sessionCard{{ $session->id }}">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                            
                            <!-- Left: Checkbox + Time & Main Info -->
                            <div class="d-flex align-items-start gap-3">
                                
                                <!-- Bulk Selection Checkbox -->
                                <div class="pt-1">
                                    <input type="checkbox" 
                                           class="form-check-input session-checkbox fs-16 cursor-pointer" 
                                           value="{{ $session->id }}" 
                                           id="chkSession{{ $session->id }}"
                                           onchange="handleSessionCheck(this)">
                                </div>

                                <!-- Time Slot & Type Badges -->
                                <div>
                                    <div class="time-slot-badge mb-2">
                                        <i class="ti ti-clock text-primary"></i>
                                        {{ $session->time_slot ?: 'Time TBD' }}
                                    </div>
                                    <div class="text-center">
                                        @if($session->class_type === 'batch')
                                            <span class="badge badge-soft-primary px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-school me-1"></i> Batch Session
                                            </span>
                                        @elseif($session->class_type === 'one_to_one')
                                            <span class="badge badge-soft-purple px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                            </span>
                                        @elseif($session->class_type === 'demo_class')
                                            <span class="badge badge-soft-warning px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-device-laptop me-1"></i> Demo Class
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Class Details -->
                                <div class="border-start ps-3">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold text-dark mb-0">{{ $session->title }}</h5>

                                        <!-- Date Badge -->
                                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 fs-11 fw-semibold">
                                            <i class="ti ti-calendar me-1"></i> {{ $sessionDateCarbon->format('D, d M Y') }}
                                        </span>

                                        <!-- Assigned Faculty Badge -->
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-11 fw-semibold">
                                            <i class="ti ti-user-check me-1 text-primary"></i>
                                            Faculty: <strong>{{ $session->faculty?->user?->name ?? 'Unassigned' }}</strong>
                                        </span>
                                        
                                        <!-- Makeup Class Badge -->
                                        @if($session->is_rescheduled)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-bolt me-1"></i> Makeup Class @if($session->rescheduledFrom) (From {{ \Carbon\Carbon::parse($session->rescheduledFrom->session_date)->format('d M') }}) @endif
                                            </span>
                                        @endif

                                        <!-- Availability & Reschedule Status Pill -->
                                        @if($session->status === 'cancelled')
                                            @php $rStage = $session->reschedule_stage; @endphp
                                            @if($rStage === 'pending_reschedule')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-clock-pause me-1"></i> Cancelled &bull; Pending Reschedule
                                                </span>
                                            @elseif($rStage === 'rescheduled_upcoming')
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-calendar-share me-1"></i> Rescheduled to: {{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }} ({{ $session->rescheduledTo?->time_slot }})
                                                </span>
                                            @elseif($rStage === 'completed_after_reschedule')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }})
                                                </span>
                                            @else
                                                <span class="badge badge-soft-secondary px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-ban me-1"></i> Class Cancelled
                                                </span>
                                            @endif
                                        @elseif($session->status === 'completed')
                                            <span class="badge badge-soft-success px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-check-double me-1"></i> Completed
                                            </span>
                                        @else
                                            <span class="badge badge-soft-success px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-circle-check me-1"></i> Staff Available
                                            </span>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center gap-3 text-muted fs-13 flex-wrap mb-2">
                                        <span><i class="ti ti-book text-muted me-1"></i> <strong>Subject:</strong> {{ $session->subject ?? '-' }}</span>
                                        @if($session->grade)
                                            <span><i class="ti ti-certificate text-muted me-1"></i> <strong>Grade:</strong> {{ $session->grade }}</span>
                                        @endif
                                        @if($session->curriculum)
                                            <span><i class="ti ti-school text-muted me-1"></i> <strong>Curriculum:</strong> {{ $session->curriculum }}</span>
                                        @endif
                                    </div>

                                    <!-- Student(s) info -->
                                    <div class="d-flex align-items-center gap-2 text-muted fs-12 flex-wrap">
                                        <i class="ti ti-users text-primary"></i>
                                        <strong>Students ({{ count($recipients) }}):</strong>
                                        @forelse($recipients as $rec)
                                            @php
                                                $studentAtt = !empty($rec['student_id']) && $session->studentAttendances ? $session->studentAttendances->firstWhere('student_detail_id', $rec['student_id']) : null;
                                                $studentStatus = $studentAtt ? $studentAtt->status : 'pending';
                                            @endphp
                                            <span class="badge bg-light text-dark border px-2 py-1 d-inline-flex align-items-center gap-1">
                                                {{ $rec['name'] }}
                                                @if(!empty($rec['phone']))
                                                    <span class="text-muted ms-1">({{ $rec['phone'] }})</span>
                                                @endif
                                                @if($studentStatus === 'available')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        <i class="ti ti-check"></i> Available
                                                    </span>
                                                @elseif($studentStatus === 'unavailable')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        <i class="ti ti-x"></i> Unavailable
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        Pending
                                                    </span>
                                                @endif
                                            </span>
                                        @empty
                                            <span class="text-muted">No registered students yet</span>
                                        @endforelse
                                    </div>

                                    <!-- Reason / Note if any -->
                                    @if(!empty($session->reason))
                                        <div class="mt-2 p-2 rounded bg-light border-start border-3 border-danger fs-12 text-dark">
                                            <strong><i class="ti ti-note me-1"></i> Reason / Note:</strong> {{ $session->reason }}
                                        </div>
                                    @endif

                                    <!-- WhatsApp Tracking info -->
                                    <div class="d-flex align-items-center gap-3 mt-2 fs-11 text-muted flex-wrap">
                                        @if($session->faculty_reminder_sent_at)
                                            <span class="text-success" title="Automated WhatsApp check sent to faculty">
                                                <i class="ti ti-brand-whatsapp text-success"></i> 3-Hour Faculty Reminder Sent ({{ $session->faculty_reminder_sent_at->format('H:i') }})
                                            </span>
                                        @else
                                            <span class="text-muted" title="Automated 3 hours prior to class">
                                                <i class="ti ti-brand-whatsapp text-muted"></i> 3-Hour Faculty Reminder: Automated (3h before class)
                                            </span>
                                        @endif

                                        @if($session->student_reminder_sent_at)
                                            <span class="text-success" title="WhatsApp reminder & Google Meet link sent to students">
                                                <i class="ti ti-check text-success"></i> Student Meet Link Sent ({{ $session->student_reminder_sent_at->format('H:i') }})
                                            </span>
                                        @else
                                            <span class="text-muted" title="Google Meet link dispatched 3 hours before class">
                                                <i class="ti ti-clock text-muted"></i> Student 3-Hour Meet Link: Automated (3h before class)
                                            </span>
                                        @endif

                                        @if($session->status_notification_sent_at)
                                            <span class="text-info" title="WhatsApp status notice sent to students">
                                                <i class="ti ti-bell-ringing text-info"></i> Status Notification Dispatched ({{ $session->status_notification_sent_at->format('H:i') }})
                                            </span>
                                        @endif

                                        @if($session->status_updated_at)
                                            <span class="text-muted">
                                                <i class="ti ti-history me-1"></i> Updated {{ $session->status_updated_at->diffForHumans() }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Actions & Links -->
                            <div class="d-flex flex-column align-items-end justify-content-between gap-3 ms-auto">
                                
                                <!-- Google Meet Join Button -->
                                @if(!empty($meetLink))
                                    <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1 shadow-none">
                                        <i class="ti ti-video fs-15"></i> Join Google Meet
                                    </a>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1 fs-12">
                                        <i class="ti ti-video-off me-1"></i> No Meet Link
                                    </span>
                                @endif

                                <!-- Status Control Buttons -->
                                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                    
                                    <!-- Cancelled State Controls -->
                                    @if($session->status === 'cancelled')
                                        <!-- Reschedule Class Button -->
                                        <button type="button" class="btn btn-primary btn-sm shadow-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalReschedule{{ $session->id }}" title="Reschedule this class for another date and time">
                                            <i class="ti ti-calendar-share"></i> Reschedule Class
                                        </button>

                                        <!-- View Makeup Session if already rescheduled -->
                                        @if($session->rescheduledTo)
                                            <a href="{{ route('admin.weekly_tuition.index', ['date' => $session->rescheduledTo->session_date->format('Y-m-d')]) }}" 
                                               class="btn btn-outline-info btn-sm shadow-none d-inline-flex align-items-center gap-1" 
                                               title="View rescheduled makeup session on {{ $session->rescheduledTo->session_date->format('d M Y') }}">
                                                <i class="ti ti-eye"></i> View Makeup
                                            </a>
                                        @endif

                                        <!-- Restore Available Button -->
                                        <form action="{{ route('admin.weekly_tuition.status', $session->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="available">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm shadow-none d-inline-flex align-items-center gap-1" title="Restore status to Available">
                                                <i class="ti ti-rotate-clockwise-2"></i> Restore Available
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Cancel Class (Triggers Modal) -->
                                    @if($session->status !== 'cancelled')
                                        <button type="button" class="btn btn-outline-danger btn-sm shadow-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalCancel{{ $session->id }}" title="Cancel this class session">
                                            <i class="ti ti-ban"></i> Cancel Class
                                        </button>
                                    @endif

                                    <!-- More Options Dropdown -->
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm border shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            @if($session->status === 'cancelled')
                                                <li>
                                                    <form action="{{ route('admin.weekly_tuition.status', $session->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="available">
                                                        <button type="submit" class="dropdown-item py-2 text-success">
                                                            <i class="ti ti-rotate-clockwise-2 me-2"></i> Restore to Available
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            <li>
                                                <form action="{{ route('admin.weekly_tuition.status', $session->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="dropdown-item py-2 text-success">
                                                        <i class="ti ti-check-double me-2"></i> Mark Completed
                                                    </button>
                                                </form>
                                            </li>
                                            <li><hr class="dropdown-divider my-1"></li>
                                            <li class="dropdown-header fs-11 text-uppercase text-muted">WhatsApp Reminders</li>
                                            <li>
                                                <form action="{{ route('admin.weekly_tuition.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="faculty">
                                                    <button type="submit" class="dropdown-item py-2 text-primary">
                                                        <i class="ti ti-brand-whatsapp me-2 text-success"></i> Send Faculty 3-Hour Reminder
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.weekly_tuition.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="student">
                                                    <button type="submit" class="dropdown-item py-2 text-info">
                                                        <i class="ti ti-brand-whatsapp me-2 text-success"></i> Send Student 3-Hour Reminder
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.weekly_tuition.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="both">
                                                    <button type="submit" class="dropdown-item py-2 text-dark fw-semibold">
                                                        <i class="ti ti-send me-2 text-success"></i> Send Both Reminders
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal: Cancel Class -->
                <div class="modal fade" id="modalCancel{{ $session->id }}" tabindex="-1" aria-labelledby="modalCancelLabel{{ $session->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('admin.weekly_tuition.status', $session->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">

                                <div class="modal-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between" style="background-color: #212529 !important;">
                                    <h5 class="modal-title fs-16 fw-bold text-white mb-0 d-inline-flex align-items-center gap-2" id="modalCancelLabel{{ $session->id }}" style="color: #ffffff !important;">
                                        <i class="ti ti-ban fs-18 text-white"></i>
                                        <span class="text-white">Cancel Class Session</span>
                                    </h5>
                                    <button type="button" class="modal-header-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>

                                <div class="modal-body p-4">
                                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 fs-13">
                                        <i class="ti ti-alert-triangle fs-18"></i>
                                        <div>
                                            Are you sure you want to cancel the class session for <strong>{{ $session->title }}</strong> on <strong>{{ $sessionDateCarbon->format('d M Y') }}</strong> ({{ $session->time_slot }})?
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold fs-13 text-dark">Cancellation Reason <span class="text-muted fw-normal fs-12">(Optional)</span></label>
                                        <select class="form-select mb-2" onchange="const t = this.parentElement.querySelector('textarea'); if(this.value !== 'Other') { t.value = this.value; } else { t.value = ''; t.focus(); }">
                                            <option value="">-- Choose Quick Reason (Optional) --</option>
                                            <option value="Cancelled by Administration">Cancelled by Administration</option>
                                            <option value="Holiday / Center Closure">Holiday / Center Closure</option>
                                            <option value="Faculty Emergency / Unavailability">Faculty Emergency / Unavailability</option>
                                            <option value="Technical Maintenance / Connectivity issue">Technical Maintenance / Connectivity issue</option>
                                            <option value="Other">Other reason...</option>
                                        </select>
                                        <textarea name="reason" rows="3" class="form-control" placeholder="Specify reason for cancelling this session...">Session cancelled for {{ $sessionDateCarbon->format('d M Y') }}.</textarea>
                                    </div>

                                    <div class="form-check p-3 bg-light rounded border">
                                        <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="waCancel{{ $session->id }}" checked>
                                        <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer" for="waCancel{{ $session->id }}">
                                            <i class="ti ti-brand-whatsapp text-success me-1"></i> Send WhatsApp cancellation notification to students
                                            <span class="d-block fs-11 text-muted fw-normal mt-1">
                                                Uses template <code>meeting_cancelled_automatic_notification</code> to notify enrolled students immediately.
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light p-3 d-flex align-items-center justify-content-between gap-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalReschedule{{ $session->id }}" title="Cancel and choose a new makeup date now">
                                        <i class="ti ti-calendar-share me-1"></i> Reschedule Directly
                                    </button>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-secondary btn-sm px-3 shadow-none" data-bs-dismiss="modal">Go Back</button>
                                        <button type="submit" class="btn btn-dark btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1">
                                            <i class="ti ti-ban me-1"></i> Confirm Cancellation
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal: Reschedule Class Session -->
                <div class="modal fade" id="modalReschedule{{ $session->id }}" tabindex="-1" aria-labelledby="modalRescheduleLabel{{ $session->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('admin.weekly_tuition.reschedule', $session->id) }}" method="POST" id="formReschedule{{ $session->id }}">
                                @csrf
                                <div class="modal-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between" style="background-color: #212529 !important;">
                                    <h5 class="modal-title fs-16 fw-bold text-white mb-0 d-inline-flex align-items-center gap-2" id="modalRescheduleLabel{{ $session->id }}" style="color: #ffffff !important;">
                                        <i class="ti ti-calendar-share fs-18 text-white"></i>
                                        <span class="text-white">Reschedule Class Session</span>
                                    </h5>
                                    <button type="button" class="modal-header-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>

                                <div class="modal-body p-4">
                                    <!-- Context Card with Preserved Meeting Link -->
                                    <div class="card bg-light border p-3 mb-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <div>
                                                <h6 class="fw-bold mb-1 text-dark">{{ $session->title }}</h6>
                                                <div class="fs-12 text-muted">
                                                    <span>Subject: <strong>{{ $session->subject ?? '-' }}</strong></span> &bull; 
                                                    <span>Faculty: <strong>{{ $session->faculty?->user?->name ?? 'Unassigned' }}</strong></span>
                                                </div>
                                            </div>
                                            <div>
                                                @if(!empty($meetLink))
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                                                        <i class="ti ti-video me-1"></i> Retaining Same Google Meet Link
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 fs-12">
                                                        <i class="ti ti-video-off me-1"></i> No Link Configured
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if(!empty($meetLink))
                                            <div class="mt-2 fs-12 text-muted text-break">
                                                <i class="ti ti-link text-primary me-1"></i> <strong>Google Meet URL:</strong> 
                                                <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-underline">{{ $meetLink }}</a>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Date & Selected Slot Input -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold fs-13 text-dark">
                                                New Makeup Date <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" name="target_date" id="rescheduleDate{{ $session->id }}" 
                                                   class="form-control" 
                                                   value="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                                                   min="{{ date('Y-m-d') }}"
                                                   onchange="loadAvailabilitySlots('{{ $session->id }}', '{{ route('admin.weekly_tuition.check_availability', $session->id) }}')" 
                                                   required>
                                            <small class="text-muted fs-11">Selecting a date will check mutual availability for both Faculty and Student(s).</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold fs-13 text-dark">Selected Time Slot <span class="text-danger">*</span></label>
                                            <input type="hidden" name="time_slot" id="selectedTimeSlotInput{{ $session->id }}" required>
                                            <div id="selectedSlotBadge{{ $session->id }}" class="form-control bg-white d-flex align-items-center justify-content-between" style="min-height: 38px;">
                                                <span class="text-muted fs-13">Choose an available slot below</span>
                                                <span class="badge bg-secondary-subtle text-secondary">None</span>
                                            </div>
                                            <small class="text-muted fs-11">Click on any green button below to select.</small>
                                        </div>
                                    </div>

                                    <!-- Mutual Availability Grid Container -->
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-semibold fs-13 text-dark mb-0">
                                                <i class="ti ti-clock-check text-success me-1"></i> Mutual Availability Matrix
                                            </label>
                                            <span id="slotStatusSpinner{{ $session->id }}" class="spinner-border spinner-border-sm text-primary d-none" role="status"></span>
                                        </div>
                                        <div id="slotsContainer{{ $session->id }}" class="border rounded p-3 bg-white" style="max-height: 200px; overflow-y: auto;">
                                            <div class="text-center py-3 text-muted fs-13">
                                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadAvailabilitySlots('{{ $session->id }}', '{{ route('admin.weekly_tuition.check_availability', $session->id) }}')">
                                                    <i class="ti ti-calendar-search me-1"></i> Check Available Slots
                                                </button>
                                            </div>
                                        </div>
                                        <div id="slotConflictSummary{{ $session->id }}" class="mt-2 fs-12 text-muted"></div>
                                    </div>

                                    <!-- Reschedule Reason -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold fs-13 text-dark">Reschedule Reason / Note <span class="text-muted fw-normal fs-12">(Optional)</span></label>
                                        <textarea name="reason" rows="2" class="form-control" placeholder="Specify reason for rescheduling this session...">Makeup class for cancelled session of {{ $sessionDateCarbon->format('d M Y') }}.</textarea>
                                    </div>

                                    <!-- Send WhatsApp Checkbox -->
                                    <div class="form-check p-3 bg-light rounded border">
                                        <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="waReschedule{{ $session->id }}" checked>
                                        <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer" for="waReschedule{{ $session->id }}">
                                            <i class="ti ti-brand-whatsapp text-success me-1"></i> Send WhatsApp notification to student(s) with new Date, Time, and Meet Link
                                        </label>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light p-3 d-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" id="submitRescheduleBtn{{ $session->id }}" class="btn btn-primary btn-sm px-4 shadow-none d-inline-flex align-items-center gap-1" disabled>
                                        <i class="ti ti-check me-1"></i> Confirm & Book Makeup Class
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    @endif

</div>

<!-- Modal: Bulk Cancel Selected Sessions -->
<div class="modal fade" id="modalBulkCancel" tabindex="-1" aria-labelledby="modalBulkCancelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between" style="background-color: #212529 !important;">
                <h5 class="modal-title fs-16 fw-bold text-white mb-0 d-inline-flex align-items-center gap-2" id="modalBulkCancelLabel" style="color: #ffffff !important;">
                    <i class="ti ti-ban fs-18 text-white"></i>
                    <span class="text-white">Bulk Cancel Selected Tuitions</span>
                </h5>
                <button type="button" class="modal-header-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <div class="modal-body p-4">
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 fs-13">
                    <i class="ti ti-alert-triangle fs-22 flex-shrink-0"></i>
                    <div>
                        You are about to cancel <strong id="bulkCancelCountText">0</strong> selected tuition session(s). This will update their status to <strong>Cancelled</strong>.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold fs-13 text-dark">Cancellation Reason</label>
                    <select class="form-select mb-2" onchange="const t = document.getElementById('bulkModalReasonText'); if(this.value !== 'Other') { t.value = this.value; } else { t.value = ''; t.focus(); }">
                        <option value="">-- Choose Quick Preset Reason (Optional) --</option>
                        <option value="Administrative Closure / Public Holiday">Administrative Closure / Public Holiday</option>
                        <option value="Unforeseen Facility Emergency">Unforeseen Facility Emergency</option>
                        <option value="Scheduled Maintenance / Server Outage">Scheduled Maintenance / Server Outage</option>
                        <option value="Weather / Regional Emergency">Weather / Regional Emergency</option>
                        <option value="Other">Other custom reason...</option>
                    </select>
                    <textarea id="bulkModalReasonText" rows="3" class="form-control" placeholder="Specify cancellation explanation for students and records...">Tuition sessions cancelled by Administration.</textarea>
                </div>

                <div class="form-check p-3 bg-light rounded border">
                    <input class="form-check-input" type="checkbox" id="bulkModalSendWa" checked>
                    <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer" for="bulkModalSendWa">
                        <i class="ti ti-brand-whatsapp text-success me-1"></i> Send WhatsApp cancellation notification to all enrolled students
                        <span class="d-block fs-11 text-muted fw-normal mt-1">
                            Dispatches template <code>meeting_cancelled_automatic_notification</code> to all students across the selected sessions.
                        </span>
                    </label>
                </div>
            </div>

            <div class="modal-footer bg-light p-3 d-flex align-items-center justify-content-end gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3 shadow-none" data-bs-dismiss="modal">Go Back</button>
                <button type="button" class="btn btn-danger btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1" onclick="confirmBulkCancel()">
                    <i class="ti ti-ban me-1"></i> Yes, Cancel All Selected
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Selected session IDs set
    const selectedSessionIds = new Set();

    // Checkbox changed
    function handleSessionCheck(checkbox) {
        const id = checkbox.value;
        const card = document.getElementById('sessionCard' + id);

        if (checkbox.checked) {
            selectedSessionIds.add(id);
            if (card) card.classList.add('selected');
        } else {
            selectedSessionIds.delete(id);
            if (card) card.classList.remove('selected');
        }

        updateBulkToolbar();
    }

    // Master Select All checkbox
    document.getElementById('selectAllSessions').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.session-checkbox');
        const isChecked = this.checked;

        checkboxes.forEach(cb => {
            cb.checked = isChecked;
            const card = document.getElementById('sessionCard' + cb.value);
            if (isChecked) {
                selectedSessionIds.add(cb.value);
                if (card) card.classList.add('selected');
            } else {
                selectedSessionIds.delete(cb.value);
                if (card) card.classList.remove('selected');
            }
        });

        updateBulkToolbar();
    });

    // Deselect all
    function deselectAllSessions() {
        document.getElementById('selectAllSessions').checked = false;
        document.querySelectorAll('.session-checkbox').forEach(cb => {
            cb.checked = false;
            const card = document.getElementById('sessionCard' + cb.value);
            if (card) card.classList.remove('selected');
        });
        selectedSessionIds.clear();
        updateBulkToolbar();
    }

    // Update Toolbar visibility and numbers
    function updateBulkToolbar() {
        const count = selectedSessionIds.size;
        const toolbar = document.getElementById('bulkToolbar');
        const countBadge = document.getElementById('selectedCount');
        const cancelCountText = document.getElementById('bulkCancelCountText');

        countBadge.innerText = count;
        if (cancelCountText) cancelCountText.innerText = count;

        if (count > 0) {
            toolbar.classList.add('visible');
        } else {
            toolbar.classList.remove('visible');
        }
    }

    // Confirm Bulk Cancel
    function confirmBulkCancel() {
        if (selectedSessionIds.size === 0) {
            alert('Please select at least one tuition session to cancel.');
            return;
        }

        const reason = document.getElementById('bulkModalReasonText').value;
        const sendWa = document.getElementById('bulkModalSendWa').checked ? '1' : '0';

        const form = document.getElementById('bulkActionForm');
        document.getElementById('bulkStatusValue').value = 'cancelled';
        document.getElementById('bulkReasonValue').value = reason;
        document.getElementById('bulkSendWaValue').value = sendWa;

        populateSelectedInputs('bulkSelectedInputsContainer');
        form.submit();
    }

    // Populate hidden input elements for selected IDs
    function populateSelectedInputs(containerId) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        selectedSessionIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'session_ids[]';
            input.value = id;
            container.appendChild(input);
        });
    }

    // Load and render mutual availability slots via AJAX
    function loadAvailabilitySlots(sessionId, endpoint) {
        const dateInput = document.getElementById('rescheduleDate' + sessionId);
        const container = document.getElementById('slotsContainer' + sessionId);
        const spinner = document.getElementById('slotStatusSpinner' + sessionId);
        const submitBtn = document.getElementById('submitRescheduleBtn' + sessionId);
        const selectedSlotInput = document.getElementById('selectedTimeSlotInput' + sessionId);
        const selectedBadge = document.getElementById('selectedSlotBadge' + sessionId);
        const summary = document.getElementById('slotConflictSummary' + sessionId);

        if (!dateInput || !container) return;

        // Reset previous selection
        if (selectedSlotInput) selectedSlotInput.value = '';
        if (selectedBadge) {
            selectedBadge.innerHTML = '<span class="text-muted fs-13">Choose an available slot below</span><span class="badge bg-secondary-subtle text-secondary">None</span>';
        }
        if (submitBtn) submitBtn.disabled = true;
        if (spinner) spinner.classList.remove('d-none');

        container.innerHTML = '';
        const loadingWrap = document.createElement('div');
        loadingWrap.className = 'text-center py-3 text-muted fs-13';
        loadingWrap.innerHTML = '<div class="spinner-border spinner-border-sm text-primary me-2"></div>';
        loadingWrap.appendChild(document.createTextNode('Checking availability for ' + (dateInput.value || 'selected date') + '...'));
        container.appendChild(loadingWrap);

        fetch(endpoint + '?date=' + encodeURIComponent(dateInput.value), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (spinner) spinner.classList.add('d-none');
            if (!data.success) {
                container.innerHTML = '';
                const errDiv = document.createElement('div');
                errDiv.className = 'alert alert-danger py-2 fs-12 mb-0';
                errDiv.textContent = data.message || 'Failed to load availability.';
                container.appendChild(errDiv);
                return;
            }

            if (!data.slots || data.slots.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-3 fs-13">No standard slots found for this date.</div>';
                return;
            }

            let html = '<div class="d-flex flex-wrap gap-2">';
            let availCount = 0;

            data.slots.forEach(slot => {
                if (slot.is_available) {
                    availCount++;
                    html += `
                        <button type="button" 
                                class="btn btn-outline-success btn-sm slot-btn slot-btn-${sessionId} d-inline-flex align-items-center gap-1" 
                                onclick="selectRescheduleSlot('${sessionId}', '${slot.time_slot}', this)"
                                title="Available for both Faculty and Student">
                            <i class="ti ti-check fs-12"></i> ${slot.time_slot}
                        </button>
                    `;
                } else {
                    let badgeClass = slot.conflict_type === 'both_busy' ? 'btn-danger-subtle' : 'btn-light';
                    html += `
                        <button type="button" 
                                class="btn ${badgeClass} btn-sm text-muted opacity-75 border" 
                                disabled 
                                title="${slot.conflict_reason}">
                            <i class="ti ti-ban fs-12 text-danger"></i> ${slot.time_slot}
                        </button>
                    `;
                }
            });
            html += '</div>';

            container.innerHTML = html;

            if (summary) {
                summary.innerHTML = `<span class="text-success fw-semibold"><i class="ti ti-circle-check me-1"></i> ${availCount} slots available</span> out of ${data.slots.length} total hours checked for <strong>${data.display_date}</strong>.`;
            }
        })
        .catch(err => {
            if (spinner) spinner.classList.add('d-none');
            container.innerHTML = '<div class="alert alert-danger py-2 fs-12 mb-0">Error checking availability. Please try again.</div>';
        });
    }

    // Select slot handler
    function selectRescheduleSlot(sessionId, slotString, btnElem) {
        const selectedSlotInput = document.getElementById('selectedTimeSlotInput' + sessionId);
        const selectedBadge = document.getElementById('selectedSlotBadge' + sessionId);
        const submitBtn = document.getElementById('submitRescheduleBtn' + sessionId);

        if (selectedSlotInput) selectedSlotInput.value = slotString;

        // Highlight selected button
        document.querySelectorAll('.slot-btn-' + sessionId).forEach(btn => {
            btn.classList.remove('btn-success', 'text-white');
            btn.classList.add('btn-outline-success');
        });
        if (btnElem) {
            btnElem.classList.remove('btn-outline-success');
            btnElem.classList.add('btn-success', 'text-white');
        }

        if (selectedBadge) {
            selectedBadge.innerHTML = `<span class="fw-bold text-success"><i class="ti ti-clock-check me-1"></i> ${slotString}</span><span class="badge bg-success-subtle text-success">Selected ✓</span>`;
        }

        if (submitBtn) submitBtn.disabled = false;
    }

    // Automatically trigger slot check when a Reschedule modal is opened
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[id^="modalReschedule"]').forEach(modalEl => {
            modalEl.addEventListener('shown.bs.modal', function () {
                const sessionId = this.id.replace('modalReschedule', '');
                const dateInput = document.getElementById('rescheduleDate' + sessionId);
                if (dateInput && dateInput.value) {
                    loadAvailabilitySlots(sessionId, '/admin/weekly-tuitions/' + sessionId + '/check-availability');
                }
            });
        });
    });
</script>
@endsection

