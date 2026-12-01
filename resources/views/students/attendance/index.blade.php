@extends('students.layout')

@section('styles')
<style>
    /* Subject Card Styling */
    .subject-att-card {
        border-radius: 14px;
        border: 1px solid #eaecf0;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .subject-att-card:hover {
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }
    .subject-header-banner {
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }
    .att-percentage-pill {
        font-size: 13px;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        border-radius: 30px;
    }
    .session-toggle-icon {
        transition: transform 0.25s ease-in-out;
        display: inline-block;
    }
    .subject-toggle-btn[aria-expanded="true"] .session-toggle-icon {
        transform: rotate(180deg);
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
    #attendanceCalendar {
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
    .fc-custom-event.event-present {
        background-color: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #065f46 !important;
    }
    .fc-custom-event.event-absent {
        background-color: #fff1f2 !important;
        border-color: #fda4af !important;
        color: #9f1239 !important;
    }
    .fc-custom-event.event-late {
        background-color: #fffbeb !important;
        border-color: #fde68a !important;
        color: #92400e !important;
    }
    .fc-custom-event.event-upcoming {
        background-color: #eff6ff !important;
        border-color: #bfdbfe !important;
        color: #1e40af !important;
    }
    .fc-custom-event.event-pending {
        background-color: #f3f4f6 !important;
        border-color: #e5e7eb !important;
        color: #374151 !important;
    }
    /* Session Modal Content Box */
    .session-content-box {
        padding: 0.85rem 1rem !important;
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        color: #334155 !important;
        font-size: 13px !important;
        line-height: 1.55 !important;
        min-height: 46px;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
<div class="content container-fluid p-4">

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-clipboard-check me-2 text-primary"></i>My Attendance Record
            </h4>
            <p class="text-muted fs-13 mb-0">
                Track your attendance percentage and class presence logs across all your enrolled subjects.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.subjects') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-book-2 me-1"></i> My Subjects
            </a>
            <a href="{{ route('student.daily_classes.index') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="ti ti-calendar-check me-1"></i> Today's Classes
            </a>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('student.attendance.index') }}" method="GET" class="row g-2 align-items-center" id="attendanceFilterForm">
                <!-- Keep active view persisted across filter changes -->
                <input type="hidden" name="view" id="filterViewMode" value="{{ $activeView }}">

                <!-- Month Filter -->
                <div class="col-md-4 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">
                        <i class="ti ti-calendar me-1 text-primary"></i> Select Month / Period
                    </label>
                    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" {{ $month === 'all' ? 'selected' : '' }}>All Time (Overall History)</option>
                        @for($i = 0; $i < 6; $i++)
                            @php
                                $mVal = \Carbon\Carbon::now()->subMonths($i)->format('Y-m');
                                $mLabel = \Carbon\Carbon::now()->subMonths($i)->format('F Y');
                            @endphp
                            <option value="{{ $mVal }}" {{ $month === $mVal ? 'selected' : '' }}>{{ $mLabel }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Subject Filter -->
                <div class="col-md-4 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">
                        <i class="ti ti-book me-1 text-primary"></i> Filter by Subject
                    </label>
                    <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" {{ $selectedSubjectId === 'all' ? 'selected' : '' }}>All Enrolled Subjects</option>
                        @foreach($allTuitionSubjects as $ts)
                            <option value="{{ $ts->id }}" {{ (string)$selectedSubjectId === (string)$ts->id ? 'selected' : '' }}>
                                {{ $ts->subjects }} ({{ $ts->grade }} {{ $ts->curriculum }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Button -->
                <div class="col-md-4 col-sm-12 d-flex align-items-end gap-2 mt-sm-auto pt-sm-3">
                    <a href="{{ route('student.attendance.index', ['view' => $activeView]) }}" class="btn btn-light border btn-sm fw-semibold">
                        <i class="ti ti-rotate-clockwise me-1"></i> Reset Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Overall Attendance Metric Cards -->
    <div class="row g-3 mb-4">
        <!-- Metric 1: Overall Percentage -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Overall Attendance Rate</span>
                <div class="d-flex align-items-baseline gap-2 mb-2">
                    <h2 class="fw-bold mb-0 {{ $overallStats['percentage'] >= 75 ? 'text-success' : ($overallStats['percentage'] >= 60 ? 'text-warning' : 'text-danger') }}">
                        {{ $overallStats['percentage'] }}%
                    </h2>
                    @if($overallStats['percentage'] >= 75)
                        <span class="badge bg-success-subtle text-success fs-11 fw-semibold">Excellent</span>
                    @elseif($overallStats['percentage'] >= 60)
                        <span class="badge bg-warning-subtle text-warning fs-11 fw-semibold">Average</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger fs-11 fw-semibold">Low Attention</span>
                    @endif
                </div>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar {{ $overallStats['percentage'] >= 75 ? 'bg-success' : ($overallStats['percentage'] >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                         role="progressbar" 
                         style="width: {{ $overallStats['percentage'] }}%;"></div>
                </div>
            </div>
        </div>

        <!-- Metric 2: Conducted Classes -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Classes Conducted</span>
                        <h2 class="fw-bold mb-0 text-dark">{{ $overallStats['total_conducted'] }}</h2>
                        <span class="fs-12 text-muted">Sessions held</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #eff6ff; color: #2563eb;">
                        <i class="ti ti-calendar-stats fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 3: Present Count -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Attended (Present)</span>
                        <h2 class="fw-bold mb-0 text-success">{{ $overallStats['present_count'] }}</h2>
                        <span class="fs-12 text-muted">{{ $overallStats['late_count'] > 0 ? '+ ' . $overallStats['late_count'] . ' Late arrivals' : 'On-time sessions' }}</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #f0fdf4; color: #16a34a;">
                        <i class="ti ti-user-check fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 4: Absent Count -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Missed (Absent)</span>
                        <h2 class="fw-bold mb-0 text-danger">{{ $overallStats['absent_count'] }}</h2>
                        <span class="fs-12 text-muted">Sessions missed</span>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background: #fff1f2; color: #e11d48;">
                        <i class="ti ti-user-x fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRIMARY VIEW TABS: SUBJECT BREAKDOWN & CALENDAR VIEW -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <ul class="nav nav-pills custom-view-switcher p-1 bg-white rounded-3 shadow-sm border" id="studentAttendanceTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeView !== 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2" 
                        id="tab-breakdown-btn" 
                        data-bs-toggle="pill" 
                        data-bs-target="#pane-breakdown" 
                        type="button" 
                        role="tab" 
                        aria-controls="pane-breakdown" 
                        aria-selected="{{ $activeView !== 'calendar' ? 'true' : 'false' }}">
                    <i class="ti ti-layout-list fs-16"></i> Subject Breakdown View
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
                    <i class="ti ti-calendar-event fs-16"></i> Attendance Calendar View
                    <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ count($calendarEvents) }}</span>
                </button>
            </li>
        </ul>

        <!-- Attendance Legend -->
        <div class="d-flex align-items-center gap-3 fs-12 flex-wrap bg-white px-3 py-2 rounded-3 border shadow-sm">
            <span class="text-muted fw-bold me-1 text-uppercase fs-11">Legend:</span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-success me-1.5"></span>
                <span class="text-dark fw-semibold">Present</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-danger me-1.5"></span>
                <span class="text-dark fw-semibold">Absent</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-warning me-1.5"></span>
                <span class="text-dark fw-semibold">Late</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-primary me-1.5"></span>
                <span class="text-dark fw-semibold">Upcoming</span>
            </span>
            <span class="d-inline-flex align-items-center">
                <span class="legend-dot bg-secondary me-1.5"></span>
                <span class="text-muted fw-semibold">Pending</span>
            </span>
        </div>
    </div>

    <!-- TAB CONTENT WRAPPER -->
    <div class="tab-content" id="studentAttendanceTabContent">

        <!-- ======================================================== -->
        <!-- TAB 1: SUBJECT-WISE BREAKDOWN VIEW (CLOSED BY DEFAULT)   -->
        <!-- ======================================================== -->
        <div class="tab-pane fade {{ $activeView !== 'calendar' ? 'show active' : '' }}" id="pane-breakdown" role="tabpanel" aria-labelledby="tab-breakdown-btn">
            
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ti ti-books me-2 text-primary"></i> Attendance by Enrolled Subject
                    <span class="badge bg-light text-secondary border ms-2 fs-12 fw-normal">{{ count($subjectBreakdowns) }} Subjects</span>
                </h5>
                @if(count($subjectBreakdowns) > 0)
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-light border fw-semibold px-2.5 py-1" id="btnExpandAllSubjects">
                            <i class="ti ti-arrows-maximize me-1 text-primary"></i> Expand All
                        </button>
                        <button type="button" class="btn btn-sm btn-light border fw-semibold px-2.5 py-1" id="btnCollapseAllSubjects">
                            <i class="ti ti-arrows-minimize me-1 text-secondary"></i> Collapse All
                        </button>
                    </div>
                @endif
            </div>

            @if(count($subjectBreakdowns) === 0)
                <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 14px;">
                    <div class="text-muted">
                        <i class="ti ti-book-off fs-40 d-block mb-2 text-secondary"></i>
                        <h6 class="fw-bold mb-1">No enrolled subjects found</h6>
                        <p class="fs-13 mb-0">You do not have any enrolled subjects matching the active filter.</p>
                    </div>
                </div>
            @else
                @foreach($subjectBreakdowns as $subject)
                    <div class="subject-att-card mb-4 shadow-sm">
                        <!-- Subject Card Header -->
                        <div class="subject-header-banner">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #ffffff; color: #2563eb; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                                        <i class="ti ti-book-2 fs-24"></i>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <h5 class="fw-bold text-dark mb-0 fs-16">{{ $subject['subject_name'] }}</h5>
                                            <span class="badge bg-white text-dark border px-2 py-0.5 fs-11">
                                                {{ $subject['grade'] ? 'Grade ' . $subject['grade'] : '' }} {{ $subject['curriculum'] ? '• ' . $subject['curriculum'] : '' }}
                                            </span>
                                            <span class="badge {{ $subject['course_type'] === 'batch' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-info-subtle text-info border-info-subtle' }} border fs-11">
                                                {{ ucfirst($subject['course_type'] ?? 'Course') }}
                                            </span>
                                        </div>
                                        <div class="text-muted fs-12 mt-1 d-flex align-items-center gap-2">
                                            <span><i class="ti ti-user me-1 text-primary"></i> Faculty: <strong>{{ $subject['faculty_name'] }}</strong></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subject Attendance Summary Pill & Toggle Button (COLLAPSED BY DEFAULT) -->
                                <div class="d-flex align-items-center gap-2">
                                    <div class="text-end me-2">
                                        <span class="fs-11 text-muted d-block">Subject Attendance</span>
                                        <span class="fs-18 fw-bold {{ $subject['percentage'] >= 75 ? 'text-success' : ($subject['percentage'] >= 60 ? 'text-warning' : 'text-danger') }}">
                                            {{ $subject['percentage'] }}%
                                        </span>
                                    </div>
                                    <button class="btn btn-sm btn-light border px-3 fw-semibold shadow-none collapsed subject-toggle-btn" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapseSubject{{ $subject['subject_id'] }}" 
                                            aria-expanded="false"
                                            aria-controls="collapseSubject{{ $subject['subject_id'] }}">
                                        <i class="ti ti-list-details me-1"></i> View Sessions ({{ count($subject['sessions']) }})
                                        <i class="ti ti-chevron-down ms-1 session-toggle-icon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Progress Bar & Quick Stats -->
                            <div class="row g-2 align-items-center mt-3 pt-2 border-top">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between fs-12 text-muted mb-1">
                                        <span>Attendance Rate</span>
                                        <span class="fw-bold text-dark">{{ $subject['present_count'] + $subject['late_count'] }} of {{ $subject['total_conducted'] }} classes attended</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar {{ $subject['percentage'] >= 75 ? 'bg-success' : ($subject['percentage'] >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ $subject['percentage'] }}%;"></div>
                                    </div>
                                </div>
                                <div class="col-md-7 d-flex align-items-center justify-content-md-end gap-3 fs-12 flex-wrap">
                                    <span class="d-inline-flex align-items-center gap-1 text-dark">
                                        <i class="ti ti-calendar text-muted"></i> <strong>{{ $subject['total_conducted'] }}</strong> Conducted
                                    </span>
                                    <span class="d-inline-flex align-items-center gap-1 text-success">
                                        <i class="ti ti-circle-check"></i> <strong>{{ $subject['present_count'] }}</strong> Present
                                    </span>
                                    @if($subject['late_count'] > 0)
                                        <span class="d-inline-flex align-items-center gap-1 text-warning">
                                            <i class="ti ti-clock"></i> <strong>{{ $subject['late_count'] }}</strong> Late
                                        </span>
                                    @endif
                                    <span class="d-inline-flex align-items-center gap-1 text-danger">
                                        <i class="ti ti-circle-x"></i> <strong>{{ $subject['absent_count'] }}</strong> Absent
                                    </span>
                                    @if($subject['upcoming_count'] > 0)
                                        <span class="d-inline-flex align-items-center gap-1 text-muted">
                                            <i class="ti ti-calendar-plus"></i> <strong>{{ $subject['upcoming_count'] }}</strong> Upcoming
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Collapsible Subject Sessions Log Table (CLOSED BY DEFAULT: NO 'show' CLASS) -->
                        <div class="collapse" id="collapseSubject{{ $subject['subject_id'] }}">
                            <div class="p-0">
                                @if(count($subject['sessions']) === 0)
                                    <div class="p-4 text-center text-muted fs-13">
                                        <i class="ti ti-calendar-off fs-24 d-block mb-1 text-secondary"></i>
                                        No class sessions recorded yet for {{ $subject['subject_name'] }}.
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0 fs-13">
                                            <thead class="table-light">
                                                <tr class="text-secondary fs-12 uppercase">
                                                    <th class="ps-3 py-2.5">Date & Day</th>
                                                    <th>Time Slot</th>
                                                    <th>Class / Batch</th>
                                                    <th>Tutor / Faculty</th>
                                                    <th>Attendance Status</th>
                                                    <th>Topics Covered</th>
                                                    <th class="pe-3">Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($subject['sessions'] as $s)
                                                    <tr>
                                                        <!-- Date & Day -->
                                                        <td class="ps-3 py-2.5">
                                                            <span class="fw-bold text-dark d-block">{{ $s['date']->format('d M Y') }}</span>
                                                            <span class="text-muted fs-11">{{ $s['day'] }}</span>
                                                        </td>

                                                        <!-- Time Slot -->
                                                        <td>
                                                            <span class="font-monospace fs-12 text-dark">
                                                                <i class="ti ti-clock me-1 text-muted"></i>{{ $s['time_slot'] }}
                                                            </span>
                                                        </td>

                                                        <!-- Class / Batch -->
                                                        <td>
                                                            <span class="fw-semibold text-dark">{{ $s['title'] }}</span>
                                                        </td>

                                                        <!-- Faculty -->
                                                        <td>
                                                            <span class="text-muted fs-12">{{ $s['faculty_name'] }}</span>
                                                        </td>

                                                        <!-- Attendance Status -->
                                                        <td>
                                                            @if($s['status'] === 'present')
                                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                                    <i class="ti ti-check"></i> Present
                                                                </span>
                                                            @elseif($s['status'] === 'absent')
                                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                                    <i class="ti ti-x"></i> Absent
                                                                </span>
                                                            @elseif($s['status'] === 'late')
                                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                                    <i class="ti ti-clock"></i> Late
                                                                </span>
                                                            @elseif($s['status'] === 'upcoming')
                                                                <span class="badge bg-light text-muted border px-2 py-1 fs-11 d-inline-flex align-items-center gap-1">
                                                                    <i class="ti ti-calendar-event"></i> Upcoming
                                                                </span>
                                                            @else
                                                                <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                                                                    Pending Marking
                                                                </span>
                                                            @endif
                                                        </td>

                                                        <!-- Topics Covered -->
                                                        <td style="max-width: 200px;">
                                                            @if(!empty($s['topics_covered']))
                                                                <span class="d-inline-block text-truncate fs-12" style="max-width: 190px;" title="{{ $s['topics_covered'] }}">
                                                                    {{ $s['topics_covered'] }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted fs-11">—</span>
                                                            @endif
                                                        </td>

                                                        <!-- Remarks -->
                                                        <td class="pe-3" style="max-width: 180px;">
                                                            @if(!empty($s['remarks']))
                                                                <span class="fs-12 text-dark">{{ $s['remarks'] }}</span>
                                                            @else
                                                                <span class="text-muted fs-11">—</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: ATTENDANCE CALENDAR VIEW                          -->
        <!-- ======================================================== -->
        <div class="tab-pane fade {{ $activeView === 'calendar' ? 'show active' : '' }}" id="pane-calendar" role="tabpanel" aria-labelledby="tab-calendar-btn">
            
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-calendar-stats me-2 text-primary fs-18"></i> Attendance Calendar
                        </h5>
                        <p class="text-muted fs-12 mb-0 mt-0.5">
                            Interactive visual calendar of your classes. Click any class event to view session notes, topic covered, and remarks.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" id="btnTodayShortcut">
                            <i class="ti ti-calendar-event me-1"></i> Jump to Today
                        </button>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <!-- Calendar Container -->
                    <div id="attendanceCalendar"></div>
                </div>

                <div class="card-footer bg-light-subtle py-2.5 px-3 border-top fs-12 text-muted d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <span class="d-flex align-items-center">
                        <i class="ti ti-info-circle me-1 text-primary"></i> Tip: Use the navigation buttons in the top calendar header to view past and future attendance logs.
                    </span>
                    <span class="badge bg-white text-secondary border px-2 py-1">
                        Total Sessions: <strong>{{ count($calendarEvents) }}</strong>
                    </span>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Session Details Modal -->
<div class="modal fade" id="sessionDetailModal" tabindex="-1" aria-labelledby="sessionDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 720px; width: 95%;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="modal-title fw-bold text-dark fs-16" id="modalSubjectName">Session Attendance</h5>
                    <span id="modalStatusBadge" class="badge bg-success">Present</span>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 pb-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-1" id="modalClassTitle">Class Title</h6>
                    <span class="badge bg-light text-primary border font-monospace fs-11" id="modalCourseInfo">Regular Course</span>
                </div>

                <div class="row g-3 fs-13 mb-3">
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Date & Day</span>
                        <strong class="text-dark" id="modalDate">Monday, 01 Jan 2026</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Time Slot</span>
                        <strong class="text-dark font-monospace" id="modalTimeSlot">10:00 - 11:00</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Faculty / Tutor</span>
                        <strong class="text-dark" id="modalFacultyName">Staff Faculty</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Attendance Marking</span>
                        <span id="modalAttendanceSummary" class="fw-semibold">Marked Present</span>
                    </div>
                </div>

                <!-- Topics Covered -->
                <div class="mb-3">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-1">
                        <i class="ti ti-book me-1 text-primary"></i> Topics Covered
                    </label>
                    <div class="session-content-box" id="modalTopicsCovered">
                        No topics entered for this session.
                    </div>
                </div>

                <!-- Faculty Remarks -->
                <div>
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-1">
                        <i class="ti ti-message-dots me-1 text-primary"></i> Faculty / Attendance Remarks
                    </label>
                    <div class="session-content-box" id="modalRemarks">
                        No remarks recorded.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm fw-semibold" data-bs-dismiss="modal">Close</button>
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
    // 1. Expand All / Collapse All Subject Accordions
    // -------------------------------------------------------------
    const btnExpandAll = document.getElementById('btnExpandAllSubjects');
    const btnCollapseAll = document.getElementById('btnCollapseAllSubjects');

    if (btnExpandAll) {
        btnExpandAll.addEventListener('click', function () {
            document.querySelectorAll('.subject-att-card .collapse').forEach(function (el) {
                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
                bsCollapse.show();
            });
            document.querySelectorAll('.subject-toggle-btn').forEach(function (btn) {
                btn.classList.remove('collapsed');
                btn.setAttribute('aria-expanded', 'true');
            });
        });
    }

    if (btnCollapseAll) {
        btnCollapseAll.addEventListener('click', function () {
            document.querySelectorAll('.subject-att-card .collapse').forEach(function (el) {
                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
                bsCollapse.hide();
            });
            document.querySelectorAll('.subject-toggle-btn').forEach(function (btn) {
                btn.classList.add('collapsed');
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // -------------------------------------------------------------
    // 2. Tab Navigation & URL View Parameter Persistence
    // -------------------------------------------------------------
    const tabBreakdownBtn = document.getElementById('tab-breakdown-btn');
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

    if (tabBreakdownBtn) {
        tabBreakdownBtn.addEventListener('shown.bs.tab', function () {
            updateActiveViewParam('breakdown');
        });
    }

    // -------------------------------------------------------------
    // 3. FullCalendar Initialization
    // -------------------------------------------------------------
    const calendarEl = document.getElementById('attendanceCalendar');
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
                let statusIcon = '<i class="ti ti-hourglass fs-12 me-1"></i>';
                let eventClass = 'event-pending';

                if (status === 'present') {
                    statusIcon = '<i class="ti ti-check fs-12 text-success me-1"></i>';
                    eventClass = 'event-present';
                } else if (status === 'absent') {
                    statusIcon = '<i class="ti ti-x fs-12 text-danger me-1"></i>';
                    eventClass = 'event-absent';
                } else if (status === 'late') {
                    statusIcon = '<i class="ti ti-clock fs-12 text-warning me-1"></i>';
                    eventClass = 'event-late';
                } else if (status === 'upcoming') {
                    statusIcon = '<i class="ti ti-calendar fs-12 text-primary me-1"></i>';
                    eventClass = 'event-upcoming';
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

                document.getElementById('modalSubjectName').innerText = props.subjectName || info.event.title;
                document.getElementById('modalClassTitle').innerText = props.classTitle || info.event.title;
                
                const courseInfo = [props.grade, props.curriculum, props.courseType].filter(Boolean).join(' • ');
                document.getElementById('modalCourseInfo').innerText = courseInfo || 'Tuition Course';

                document.getElementById('modalDate').innerText = props.dateFormatted || info.event.startStr;
                document.getElementById('modalTimeSlot').innerText = props.timeSlot || '—';
                document.getElementById('modalFacultyName').innerText = props.facultyName || 'Staff Faculty';

                // Status Badge
                const badgeEl = document.getElementById('modalStatusBadge');
                badgeEl.className = 'badge ' + (props.badgeClass || 'bg-secondary');
                badgeEl.innerText = props.statusLabel || 'Pending';

                // Attendance Summary
                const summaryEl = document.getElementById('modalAttendanceSummary');
                if (props.status === 'present') {
                    summaryEl.innerHTML = '<span class="text-success"><i class="ti ti-check me-1"></i> Attended On-Time</span>';
                } else if (props.status === 'absent') {
                    summaryEl.innerHTML = '<span class="text-danger"><i class="ti ti-x me-1"></i> Absence Logged</span>';
                } else if (props.status === 'late') {
                    summaryEl.innerHTML = '<span class="text-warning"><i class="ti ti-clock me-1"></i> Late Arrival</span>';
                } else if (props.status === 'upcoming') {
                    summaryEl.innerHTML = '<span class="text-primary"><i class="ti ti-calendar me-1"></i> Upcoming Session</span>';
                } else {
                    summaryEl.innerHTML = '<span class="text-secondary"><i class="ti ti-hourglass me-1"></i> Pending Faculty Marking</span>';
                }

                // Topics & Remarks
                document.getElementById('modalTopicsCovered').innerText = props.topicsCovered && props.topicsCovered.trim() !== '' 
                    ? props.topicsCovered 
                    : 'No specific topic recorded for this session.';
                
                document.getElementById('modalRemarks').innerText = props.remarks && props.remarks.trim() !== '' 
                    ? props.remarks 
                    : 'No additional remarks recorded.';

                const modal = new bootstrap.Modal(document.getElementById('sessionDetailModal'));
                modal.show();
            }
        });

        calendar.render();

        // When switching to the Calendar tab, recalculate calendar layout/dimensions
        if (tabCalendarBtn) {
            tabCalendarBtn.addEventListener('shown.bs.tab', function () {
                updateActiveViewParam('calendar');
                if (calendar) {
                    calendar.updateSize();
                }
            });
        }

        // Jump to Today button
        const btnTodayShortcut = document.getElementById('btnTodayShortcut');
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
