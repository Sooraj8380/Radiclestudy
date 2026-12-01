@extends('admin.layout')

@section('styles')
<style>
    /* Session Content Box for Topics Covered & Remarks */
    .session-content-box {
        padding: 0.85rem 1.1rem !important;
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        color: #334155 !important;
        font-size: 13px !important;
        line-height: 1.55 !important;
        min-height: 46px;
        word-break: break-word;
    }

    /* Modern Segmented View Switcher Tabs */
    .custom-view-switcher {
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }
    .custom-view-switcher .nav-link {
        color: #475569;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
        font-size: 13px;
        font-weight: 600;
        padding: 0.5rem 1.1rem;
    }
    .custom-view-switcher .nav-link:hover {
        color: #0f172a;
        background-color: #f8fafc;
    }
    .custom-view-switcher .nav-link.active {
        background-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 4px rgba(37, 99, 235, 0.25);
    }
    .custom-view-switcher .nav-link.active i {
        color: #ffffff !important;
    }

    /* Legend Dot */
    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    /* FullCalendar Modern Theme Customizations */
    #adminAttendanceCalendar {
        font-family: inherit;
    }
    .fc-theme-standard th {
        background: #f8fafc;
        padding: 10px 0;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        border-color: #e2e8f0;
    }
    .fc-theme-standard td, 
    .fc-theme-standard .fc-scrollgrid {
        border-color: #e2e8f0;
    }
    .fc .fc-day-today {
        background-color: #f0fdf4 !important;
    }
    .fc .fc-toolbar-title {
        font-size: 1.25rem !important;
        font-weight: 700 !important;
        color: #1e293b;
    }
    .fc .fc-button-primary {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
        padding: 0.4rem 0.85rem !important;
        text-transform: capitalize !important;
        border-radius: 6px !important;
    }
    .fc .fc-button-primary:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active, 
    .fc .fc-button-primary:not(:disabled):active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }
    .fc-daygrid-event {
        background: transparent !important;
        border: none !important;
        margin: 2px 2px !important;
    }

    /* Custom Event Pill in Calendar */
    .fc-custom-event {
        border-radius: 6px;
        padding: 3px 6px;
        font-size: 11.5px;
        line-height: 1.35;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
        gap: 4px;
        width: 100%;
    }
    .fc-custom-event:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.09);
    }
    .fc-custom-event.event-taken {
        background-color: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #065f46 !important;
    }
    .fc-custom-event.event-pending {
        background-color: #fffbeb !important;
        border-color: #fde68a !important;
        color: #92400e !important;
    }
    .fc-custom-event.event-upcoming {
        background-color: #eff6ff !important;
        border-color: #bfdbfe !important;
        color: #1e40af !important;
    }
    .fc-custom-event.event-cancelled {
        background-color: #f3f4f6 !important;
        border-color: #e5e7eb !important;
        color: #374151 !important;
    }
</style>
@endsection

@section('content')
@php $preset = $preset ?? 'this_month'; @endphp
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-clipboard-check me-2 text-primary"></i>Attendance Sheet
            </h4>
            <p class="text-muted fs-13 mb-0">
                Institutional attendance overview across all faculties, batches, and class sessions.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.weekly_tuition.index') }}" class="btn btn-outline-secondary btn-md fw-semibold shadow-sm">
                <i class="ti ti-calendar-time me-1"></i> Weekly Tuition List
            </a>
            <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-primary btn-md fw-semibold shadow-sm">
                <i class="ti ti-stack-2 me-1"></i> Batch List
            </a>
        </div>
    </div>

    <!-- Metric Counter Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Total Classes</span>
                        <h3 class="fw-bold mb-0 text-dark">{{ $metrics['total_classes'] }}</h3>
                        <span class="fs-12 text-muted">In selected period</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #eff6ff; color: #2563eb;">
                        <i class="ti ti-book fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Attendance Marked</span>
                        <h3 class="fw-bold mb-0 text-success">{{ $metrics['attendance_taken'] }}</h3>
                        <span class="fs-12 text-muted">{{ $metrics['attendance_pending'] }} pending marking</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #f0fdf4; color: #16a34a;">
                        <i class="ti ti-checkbox fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Total Present</span>
                        <h3 class="fw-bold mb-0 text-primary">{{ $metrics['students_present'] }}</h3>
                        <span class="fs-12 text-muted">{{ $metrics['students_late'] > 0 ? '+ ' . $metrics['students_late'] . ' late arrivals' : 'Student attendees' }}</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #f5f3ff; color: #7c3aed;">
                        <i class="ti ti-user-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Total Absent</span>
                        <h3 class="fw-bold mb-0 text-danger">{{ $metrics['students_absent'] }}</h3>
                        <span class="fs-12 text-muted">Absences recorded</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #fff1f2; color: #e11d48;">
                        <i class="ti ti-user-x fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="card border shadow-none mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('admin.attendance.index') }}" method="GET" class="row g-2 align-items-end" id="adminAttendanceFilterForm">
                <input type="hidden" name="view" id="filterViewMode" value="{{ $activeView }}">

                <!-- Preset Pills -->
                <div class="col-12 mb-2">
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="fs-12 text-muted fw-semibold me-1"><i class="ti ti-filter me-1"></i> Quick Presets:</span>
                        <a href="{{ route('admin.attendance.index', ['preset' => 'today', 'view' => $activeView]) }}" class="btn btn-sm {{ $preset === 'today' ? 'btn-primary' : 'btn-light border' }} py-1 px-2.5 fs-12">Today</a>
                        <a href="{{ route('admin.attendance.index', ['preset' => 'this_week', 'view' => $activeView]) }}" class="btn btn-sm {{ $preset === 'this_week' ? 'btn-primary' : 'btn-light border' }} py-1 px-2.5 fs-12">This Week</a>
                        <a href="{{ route('admin.attendance.index', ['preset' => 'this_month', 'view' => $activeView]) }}" class="btn btn-sm {{ $preset === 'this_month' ? 'btn-primary' : 'btn-light border' }} py-1 px-2.5 fs-12">This Month</a>
                        <a href="{{ route('admin.attendance.index', ['preset' => 'last_month', 'view' => $activeView]) }}" class="btn btn-sm {{ $preset === 'last_month' ? 'btn-primary' : 'btn-light border' }} py-1 px-2.5 fs-12">Last Month</a>
                        <a href="{{ route('admin.attendance.index', ['preset' => 'all_time', 'view' => $activeView]) }}" class="btn btn-sm {{ $preset === 'all_time' ? 'btn-primary' : 'btn-light border' }} py-1 px-2.5 fs-12">All Records</a>
                    </div>
                </div>

                <!-- Date Range Inputs -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">From Date</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">To Date</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                </div>

                <!-- Faculty Filter -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">Faculty / Tutor</label>
                    <select name="faculty_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all">All Faculty Tutors</option>
                        @foreach($allFaculties as $fac)
                            <option value="{{ $fac->id }}" {{ request('faculty_id') == $fac->id ? 'selected' : '' }}>
                                {{ $fac->user?->name ?? 'Faculty #' . $fac->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class Type Filter -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">Class Type</label>
                    <select name="class_type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all">All Class Types</option>
                        <option value="batch" {{ request('class_type') === 'batch' ? 'selected' : '' }}>Batches</option>
                        <option value="one_to_one" {{ request('class_type') === 'one_to_one' ? 'selected' : '' }}>1-on-1 Tuitions</option>
                    </select>
                </div>

                <!-- Attendance Status Filter -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">Attendance Status</label>
                    <select name="attendance_status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all">All Statuses</option>
                        <option value="taken" {{ request('attendance_status') === 'taken' ? 'selected' : '' }}>Marked / Taken</option>
                        <option value="pending" {{ request('attendance_status') === 'pending' ? 'selected' : '' }}>Pending Marking</option>
                    </select>
                </div>

                <!-- Submit & Reset Buttons -->
                <div class="col-md-1 col-sm-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold" title="Search">
                        <i class="ti ti-search"></i>
                    </button>
                    <a href="{{ route('admin.attendance.index', ['view' => $activeView]) }}" class="btn btn-light border btn-sm" title="Reset Filters">
                        <i class="ti ti-rotate-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- PRIMARY VIEW TABS: LIST VIEW & ATTENDANCE CALENDAR -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <ul class="nav nav-pills custom-view-switcher p-1 bg-white rounded-3 shadow-sm border" id="adminAttendanceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeView !== 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2" 
                        id="tab-list-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#pane-list" 
                        type="button" 
                        role="tab" 
                        aria-controls="pane-list" 
                        aria-selected="{{ $activeView !== 'calendar' ? 'true' : 'false' }}">
                    <i class="ti ti-list-details fs-16"></i> List View
                    <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ $sessions->total() }}</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeView === 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2" 
                        id="tab-calendar-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#pane-calendar" 
                        type="button" 
                        role="tab" 
                        aria-controls="pane-calendar" 
                        aria-selected="{{ $activeView === 'calendar' ? 'true' : 'false' }}">
                    <i class="ti ti-calendar-event fs-16"></i> Calendar View
                    <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ count($calendarEvents) }}</span>
                </button>
            </li>
        </ul>

        <!-- Attendance Legend -->
        <div class="d-flex align-items-center gap-3 fs-12 flex-wrap bg-white px-3 py-2 rounded-3 border shadow-sm">
            <span class="text-muted fw-bold me-1 text-uppercase fs-11">Legend:</span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-success me-1.5"></span>
                <span class="text-dark fw-semibold">Attendance Taken</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-warning me-1.5"></span>
                <span class="text-dark fw-semibold">Pending Marking</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-primary me-1.5"></span>
                <span class="text-dark fw-semibold">Upcoming Class</span>
            </span>
        </div>
    </div>

    <!-- TAB CONTENT WRAPPER -->
    <div class="tab-content" id="adminAttendanceTabContent">

        <!-- ======================================================== -->
        <!-- TAB 1: LIST / TABLE VIEW (READ-ONLY)                     -->
        <!-- ======================================================== -->
        <div class="tab-pane fade {{ $activeView !== 'calendar' ? 'show active' : '' }}" id="pane-list" role="tabpanel" aria-labelledby="tab-list-btn">
            <div class="card border shadow-none" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                        <i class="ti ti-list-details me-1.5 text-primary"></i> Attendance Sheet Records
                        <span class="badge bg-light text-dark border ms-2 fs-12 fw-semibold">{{ $sessions->total() }} Total</span>
                    </h5>
                    <span class="fs-12 text-muted">
                        Showing {{ $sessions->firstItem() ?? 0 }} - {{ $sessions->lastItem() ?? 0 }} of {{ $sessions->total() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr class="text-secondary fs-12 uppercase">
                                    <th class="ps-3 py-3">Date & Time</th>
                                    <th>Class / Batch</th>
                                    <th>Subject & Grade</th>
                                    <th>Faculty / Tutor</th>
                                    <th>Enrolled Students</th>
                                    <th>Attendance Summary</th>
                                    <th>Class Status</th>
                                    <th class="text-end pe-3">View Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sessions as $session)
                                    @php
                                        $summary = $session->attendance_summary;
                                        $enrolled = $session->getEnrolledStudents();
                                        $facultyName = $session->faculty?->user?->name ?? 'Staff Tutor';
                                    @endphp
                                    <tr>
                                        <!-- Date & Time -->
                                        <td class="ps-3 py-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-2 p-1 text-center border" style="min-width: 42px; background: #f8fafc;">
                                                    <span class="fs-10 text-muted fw-bold text-uppercase d-block">{{ $session->session_date->format('M') }}</span>
                                                    <span class="fs-15 fw-bold text-dark d-block lh-1">{{ $session->session_date->format('d') }}</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold text-dark d-block">{{ $session->session_date->format('D, d M Y') }}</span>
                                                    <span class="text-muted fs-11 font-monospace">
                                                        <i class="ti ti-clock me-0.5"></i>{{ $session->time_slot ?: ($session->start_time . ' - ' . $session->end_time) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Class / Batch -->
                                        <td>
                                            <div class="d-flex align-items-center gap-1.5">
                                                @if($session->class_type === 'batch')
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11">
                                                        <i class="ti ti-school me-1"></i>Batch
                                                    </span>
                                                @elseif($session->class_type === 'one_to_one')
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle fs-11">
                                                        <i class="ti ti-user me-1"></i>1-on-1
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11">
                                                        <i class="ti ti-device-tv me-1"></i>Demo
                                                    </span>
                                                @endif
                                            </div>
                                            <h6 class="fw-bold text-dark mb-0 fs-13 mt-1">{{ $session->title }}</h6>
                                        </td>

                                        <!-- Subject & Grade -->
                                        <td>
                                            <span class="fw-semibold text-dark d-block">{{ $session->subject ?? 'N/A' }}</span>
                                            <div class="d-flex align-items-center gap-1 text-muted fs-11 mt-0.5">
                                                @if($session->curriculum)
                                                    <span>{{ $session->curriculum }}</span>
                                                @endif
                                                @if($session->curriculum && $session->grade)
                                                    <span>•</span>
                                                @endif
                                                @if($session->grade)
                                                    <span>Grade {{ $session->grade }}</span>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Faculty / Tutor -->
                                        <td>
                                            <span class="fw-semibold text-dark d-block fs-13">{{ $facultyName }}</span>
                                            <span class="text-muted fs-11">Faculty Tutor</span>
                                        </td>

                                        <!-- Enrolled Students Count -->
                                        <td>
                                            <div class="d-flex align-items-center gap-1.5">
                                                <i class="ti ti-users text-muted fs-15"></i>
                                                <span class="fw-bold text-dark">{{ count($enrolled) }}</span>
                                                <span class="text-muted fs-11">Student(s)</span>
                                            </div>
                                            @if(count($enrolled) > 0)
                                                <span class="d-block text-muted fs-11 text-truncate" style="max-width: 170px;" title="{{ $enrolled->pluck('student_name')->implode(', ') }}">
                                                    {{ $enrolled->pluck('student_name')->take(2)->implode(', ') }}{{ count($enrolled) > 2 ? ' + ' . (count($enrolled) - 2) . ' more' : '' }}
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Attendance Summary -->
                                        <td>
                                            @if($session->attendance_taken)
                                                <div>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                        <i class="ti ti-check"></i> {{ $summary['present'] }} Present
                                                        @if($summary['late'] > 0)
                                                            <span class="text-warning">({{ $summary['late'] }} Late)</span>
                                                        @endif
                                                    </span>
                                                    @if($summary['absent'] > 0)
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11 fw-semibold ms-1">
                                                            {{ $summary['absent'] }} Absent
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-muted fs-11 mt-1">
                                                    Marked {{ $session->attendance_taken_at ? $session->attendance_taken_at->format('d M, H:i') : '' }}
                                                </div>
                                            @else
                                                <span class="badge bg-light text-secondary border px-2.5 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                    <i class="ti ti-clock-pause"></i> Attendance Pending
                                                </span>
                                                <span class="d-block text-muted fs-11 mt-0.5">Not marked by faculty</span>
                                            @endif
                                        </td>

                                        <!-- Class Status -->
                                        <td>
                                            @if($session->status === 'completed')
                                                <span class="badge bg-success-subtle text-success px-2 py-1 fs-11 fw-semibold">Completed</span>
                                            @elseif($session->status === 'cancelled')
                                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1 fs-11 fw-semibold">Cancelled</span>
                                            @elseif($session->status === 'unavailable')
                                                <span class="badge bg-danger-subtle text-danger px-2 py-1 fs-11 fw-semibold">Staff Unavailable</span>
                                            @else
                                                <span class="badge bg-primary-subtle text-primary px-2 py-1 fs-11 fw-semibold">Available</span>
                                            @endif
                                        </td>

                                        <!-- Read-Only View Details Action -->
                                        <td class="text-end pe-3">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-secondary fw-semibold shadow-none d-inline-flex align-items-center gap-1 btn-open-session-detail"
                                                    data-title="{{ $session->title }}"
                                                    data-subject="{{ $session->subject ?? 'N/A' }}"
                                                    data-class-info="{{ ($session->class_type === 'batch' ? 'Batch' : '1-on-1') . ' • ' . trim(($session->curriculum ?: '') . ' ' . ($session->grade ? 'Grade ' . $session->grade : '')) }}"
                                                    data-faculty="{{ $facultyName }}"
                                                    data-date="{{ $session->session_date->format('l, d M Y') }}"
                                                    data-time="{{ $session->time_slot ?: ($session->start_time . ' - ' . $session->end_time) }}"
                                                    data-enrolled-count="{{ count($enrolled) }}"
                                                    data-enrolled-names="{{ $enrolled->pluck('student_name')->implode(', ') }}"
                                                    data-status="{{ $session->attendance_taken ? 'taken' : 'pending' }}"
                                                    data-status-label="{{ $session->attendance_taken ? 'Attendance Marked (' . $summary['present'] . ' Present)' : 'Pending Attendance Marking' }}"
                                                    data-badge-class="{{ $session->attendance_taken ? 'bg-success text-white' : 'bg-warning text-dark' }}"
                                                    data-present-count="{{ $summary['present'] }}"
                                                    data-absent-count="{{ $summary['absent'] }}"
                                                    data-late-count="{{ $summary['late'] }}"
                                                    data-topics="{{ $session->topics_covered ?: '' }}"
                                                    data-notes="{{ $session->faculty_notes ?: '' }}">
                                                <i class="ti ti-eye"></i> Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="ti ti-folder-off fs-36 d-block mb-2 text-secondary"></i>
                                                <h6 class="fw-bold mb-1">No class session records found</h6>
                                                <p class="fs-12 mb-3">No classes match the selected date range or filter criteria.</p>
                                                <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-primary btn-sm">Reset Filters</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($sessions->hasPages())
                        <div class="p-3 border-top d-flex justify-content-end">
                            {{ $sessions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: CALENDAR VIEW (READ-ONLY)                         -->
        <!-- ======================================================== -->
        <div class="tab-pane fade {{ $activeView === 'calendar' ? 'show active' : '' }}" id="pane-calendar" role="tabpanel" aria-labelledby="tab-calendar-btn">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-calendar-stats me-2 text-primary fs-18"></i> Institutional Attendance Calendar
                        </h5>
                        <p class="text-muted fs-12 mb-0 mt-0.5">
                            Visual calendar of all class sessions and attendance logs. Click any class block to inspect session details, student roster, and notes.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" id="btnAdminTodayShortcut">
                            <i class="ti ti-calendar-event me-1"></i> Jump to Today
                        </button>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div id="adminAttendanceCalendar"></div>
                </div>

                <div class="card-footer bg-light-subtle py-2.5 px-3 border-top fs-12 text-muted d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <span class="d-flex align-items-center">
                        <i class="ti ti-info-circle me-1 text-primary"></i> Read-Only View: Click on any class to view attendance summary, topics covered, and student presence.
                    </span>
                    <span class="badge bg-white text-secondary border px-2 py-1">
                        Total Calendar Sessions: <strong>{{ count($calendarEvents) }}</strong>
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Admin Session Details Modal (Read-Only) -->
<div class="modal fade" id="adminSessionDetailModal" tabindex="-1" aria-labelledby="adminSessionDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 720px; width: 95%;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="modal-title fw-bold text-dark fs-16" id="adminModalTitle">Class Session</h5>
                    <span id="adminModalStatusBadge" class="badge bg-success">Attendance Taken</span>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 pb-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold text-dark mb-1 fs-15" id="adminModalSubject">Subject Name</h6>
                        <span class="badge bg-light text-primary border font-monospace fs-11" id="adminModalClassInfo">Batch Class</span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Assigned Faculty</span>
                        <strong class="text-dark fs-13" id="adminModalFaculty">Staff Tutor</strong>
                    </div>
                </div>

                <div class="row g-3 fs-13 mb-3">
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Date & Day</span>
                        <strong class="text-dark" id="adminModalDate">Monday, 01 Jan 2026</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Time Slot</span>
                        <strong class="text-dark font-monospace" id="adminModalTimeSlot">10:00 - 11:00</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Enrolled Students</span>
                        <strong class="text-dark" id="adminModalEnrolled">0 Student(s)</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Attendance Status</span>
                        <span id="adminModalAttendanceSummary" class="fw-semibold text-success">Marked</span>
                    </div>
                </div>

                <!-- Enrolled Students Names Pill Box -->
                <div class="mb-3.5" id="adminModalStudentsBox">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-2 d-flex align-items-center">
                        <i class="ti ti-users me-1.5 text-primary fs-14"></i> Enrolled Student Roster
                    </label>
                    <div class="session-content-box d-flex flex-wrap align-items-center gap-1.5" id="adminModalStudentNames">
                        No students enrolled.
                    </div>
                </div>

                <!-- Topics Covered -->
                <div class="mb-3">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-2 d-flex align-items-center">
                        <i class="ti ti-book me-1.5 text-primary fs-14"></i> Topics Covered
                    </label>
                    <div class="session-content-box" id="adminModalTopics">
                        No specific topics entered for this session.
                    </div>
                </div>

                <!-- Class Notes / Remarks -->
                <div class="mb-2">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-2 d-flex align-items-center">
                        <i class="ti ti-notebook me-1.5 text-primary fs-14"></i> Class Record & Notes
                    </label>
                    <div class="session-content-box" id="adminModalNotes">
                        No class notes recorded yet.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2.5 border-top d-flex align-items-center justify-content-end">
                <button type="button" class="btn btn-secondary btn-sm fw-semibold px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- FullCalendar Global Bundle -->
<script src="{{ asset('admin_assets/plugins/fullcalendar/index.global.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. Tab Navigation & URL View Parameter Persistence
    // -------------------------------------------------------------
    const tabListBtn = document.getElementById('tab-list-btn');
    const tabCalendarBtn = document.getElementById('tab-calendar-btn');
    const filterViewMode = document.getElementById('filterViewMode');

    function updateActiveViewParam(viewName) {
        if (filterViewMode) {
            filterViewMode.value = viewName;
        }
        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.set('view', viewName);
            window.history.replaceState(null, '', url.toString());
        }
    }

    if (tabListBtn) {
        tabListBtn.addEventListener('shown.bs.tab', function () {
            updateActiveViewParam('list');
        });
    }

    // Populate Modal helper function
    function populateAndShowModal(data) {
        document.getElementById('adminModalTitle').innerText = data.title || 'Class Session';
        document.getElementById('adminModalSubject').innerText = data.subject || 'Class Subject';
        document.getElementById('adminModalClassInfo').innerText = data.classInfo || 'Academic Session';
        document.getElementById('adminModalFaculty').innerText = data.faculty || 'Staff Tutor';

        document.getElementById('adminModalDate').innerText = data.date || '—';
        document.getElementById('adminModalTimeSlot').innerText = data.time || '—';
        document.getElementById('adminModalEnrolled').innerText = (data.enrolledCount || 0) + ' Student(s)';

        // Enrolled Student Names (Pills with generous padding)
        const studentNamesEl = document.getElementById('adminModalStudentNames');
        if (data.enrolledStudents && data.enrolledStudents.trim() !== '') {
            const studentList = data.enrolledStudents.split(',').map(s => s.trim()).filter(Boolean);
            let pillsHtml = '';
            studentList.forEach(name => {
                pillsHtml += `<span class="badge bg-white text-dark border px-2.5 py-1.5 fs-12 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-2xs me-1 mb-1">
                    <i class="ti ti-user fs-13 text-primary"></i> ${name}
                </span>`;
            });
            studentNamesEl.innerHTML = pillsHtml;
        } else {
            studentNamesEl.innerHTML = '<span class="text-muted fs-12">No enrolled students found.</span>';
        }

        // Status Badge
        const badgeEl = document.getElementById('adminModalStatusBadge');
        badgeEl.className = 'badge ' + (data.badgeClass || 'bg-secondary');
        badgeEl.innerText = data.statusLabel || 'Pending';

        // Attendance Summary
        const summaryEl = document.getElementById('adminModalAttendanceSummary');
        if (data.status === 'taken') {
            summaryEl.innerHTML = `<span class="text-success"><i class="ti ti-check me-1"></i> ${data.presentCount || 0} Present ${data.lateCount > 0 ? `(${data.lateCount} Late)` : ''}, ${data.absentCount || 0} Absent</span>`;
        } else if (data.status === 'upcoming') {
            summaryEl.innerHTML = '<span class="text-primary"><i class="ti ti-calendar me-1"></i> Upcoming Session</span>';
        } else {
            summaryEl.innerHTML = '<span class="text-warning"><i class="ti ti-clock-pause me-1"></i> Attendance Pending Faculty Submission</span>';
        }

        // Topics Covered & Notes
        document.getElementById('adminModalTopics').innerText = data.topics && data.topics.trim() !== '' 
            ? data.topics 
            : 'No specific topics entered for this session.';
        
        document.getElementById('adminModalNotes').innerText = data.notes && data.notes.trim() !== '' 
            ? data.notes 
            : 'No additional notes recorded.';

        const modal = new bootstrap.Modal(document.getElementById('adminSessionDetailModal'));
        modal.show();
    }

    // -------------------------------------------------------------
    // 2. Table Row "Details" Click Handler
    // -------------------------------------------------------------
    document.querySelectorAll('.btn-open-session-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            populateAndShowModal({
                title: this.getAttribute('data-title'),
                subject: this.getAttribute('data-subject'),
                classInfo: this.getAttribute('data-class-info'),
                faculty: this.getAttribute('data-faculty'),
                date: this.getAttribute('data-date'),
                time: this.getAttribute('data-time'),
                enrolledCount: this.getAttribute('data-enrolled-count'),
                enrolledStudents: this.getAttribute('data-enrolled-names'),
                status: this.getAttribute('data-status'),
                statusLabel: this.getAttribute('data-status-label'),
                badgeClass: this.getAttribute('data-badge-class'),
                presentCount: this.getAttribute('data-present-count'),
                absentCount: this.getAttribute('data-absent-count'),
                lateCount: this.getAttribute('data-late-count'),
                topics: this.getAttribute('data-topics'),
                notes: this.getAttribute('data-notes'),
            });
        });
    });

    // -------------------------------------------------------------
    // 3. FullCalendar Initialization
    // -------------------------------------------------------------
    const calendarEl = document.getElementById('adminAttendanceCalendar');
    const calendarEventsData = @json($calendarEvents);
    const initialCalendarDate = "{{ $initialDate }}";
    let calendar = null;

    if (calendarEl && typeof FullCalendar !== 'undefined') {
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialDate: initialCalendarDate || new Date(),
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            buttonText: {
                today: 'Today',
                month: 'Month View',
                week: 'Week View',
                list: 'List View'
            },
            events: calendarEventsData,
            dayMaxEvents: 3,
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                meridiem: 'short'
            },
            // Custom Event Pill Content
            eventContent: function (arg) {
                const props = arg.event.extendedProps || {};
                const status = props.status || 'pending';
                let statusIcon = '<i class="ti ti-clock-pause fs-12 me-1"></i>';
                let eventClass = 'event-pending';

                if (status === 'taken') {
                    statusIcon = '<i class="ti ti-check fs-12 text-success me-1"></i>';
                    eventClass = 'event-taken';
                } else if (status === 'upcoming') {
                    statusIcon = '<i class="ti ti-calendar fs-12 text-primary me-1"></i>';
                    eventClass = 'event-upcoming';
                } else if (status === 'cancelled') {
                    statusIcon = '<i class="ti ti-ban fs-12 text-muted me-1"></i>';
                    eventClass = 'event-cancelled';
                }

                const timeStr = props.timeSlot ? props.timeSlot.split('-')[0].trim() : '';

                const customHtml = document.createElement('div');
                customHtml.className = 'fc-custom-event ' + eventClass;
                customHtml.innerHTML = `
                    <span class="d-inline-flex align-items-center">${statusIcon}</span>
                    <span class="fw-semibold text-truncate flex-grow-1">${arg.event.title}</span>
                    ${timeStr ? `<small class="font-monospace text-muted fs-10 d-none d-lg-inline">${timeStr}</small>` : ''}
                `;

                return { domNodes: [customHtml] };
            },
            // Event Click Handler -> Open Modal
            eventClick: function (info) {
                const props = info.event.extendedProps || {};
                const classInfo = [props.classType, props.curriculumGrade].filter(Boolean).join(' • ');

                populateAndShowModal({
                    title: props.title || info.event.title,
                    subject: props.subject || 'Class Subject',
                    classInfo: classInfo || 'Academic Session',
                    faculty: props.facultyName || 'Staff Tutor',
                    date: props.dateFormatted || info.event.startStr,
                    time: props.timeSlot || '—',
                    enrolledCount: props.enrolledCount,
                    enrolledStudents: props.enrolledStudents,
                    status: props.status,
                    statusLabel: props.statusLabel,
                    badgeClass: props.badgeClass,
                    presentCount: props.presentCount,
                    absentCount: props.absentCount,
                    lateCount: props.lateCount,
                    topics: props.topicsCovered,
                    notes: props.facultyNotes,
                });
            }
        });

        calendar.render();

        if (tabCalendarBtn) {
            tabCalendarBtn.addEventListener('shown.bs.tab', function () {
                updateActiveViewParam('calendar');
                if (calendar) {
                    calendar.updateSize();
                }
            });
        }

        const btnTodayShortcut = document.getElementById('btnAdminTodayShortcut');
        if (btnTodayShortcut) {
            btnTodayShortcut.addEventListener('click', function () {
                if (calendar) {
                    calendar.today();
                }
            });
        }
    }
});
</script>
@endsection

