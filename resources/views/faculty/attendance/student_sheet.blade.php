@extends('faculty.layout')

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
    #studentSheetCalendar {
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
</style>
@endsection

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-check me-2 text-primary"></i>Student-Wise Attendance Sheet
            </h4>
            <p class="text-muted fs-13 mb-0">
                Detailed attendance report, attendance percentages, and session breakdown per student.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('faculty.attendance.records') }}" class="btn btn-outline-secondary btn-md fw-semibold shadow-sm">
                <i class="ti ti-arrow-left me-1"></i> Class Records Log
            </a>
            @if($selectedStudent)
                <a href="{{ route('faculty.attendance.student_sheet', ['student_id' => $selectedStudent->id, 'month' => $month, 'export' => 'csv']) }}" class="btn btn-outline-success btn-md fw-semibold shadow-sm">
                    <i class="ti ti-file-spreadsheet me-1"></i> Export CSV
                </a>
                <button type="button" class="btn btn-outline-dark btn-md fw-semibold shadow-sm" onclick="window.print()">
                    <i class="ti ti-printer me-1"></i> Print Sheet
                </button>
            @endif
        </div>
    </div>

    <!-- Student & Month Filter Card -->
    <div class="card border shadow-none mb-4" style="border-radius: 12px; background: #ffffff;">
        <div class="card-body p-3">
            <form action="{{ route('faculty.attendance.student_sheet') }}" method="GET" class="row g-2 align-items-end" id="studentSheetFilterForm">
                <input type="hidden" name="view" id="filterViewMode" value="{{ $activeView ?? 'sheet' }}">

                <!-- Select Student -->
                <div class="col-md-5 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">
                        <i class="ti ti-user me-1 text-primary"></i> Select Student
                    </label>
                    <select name="student_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        @forelse($allStudents as $st)
                            <option value="{{ $st->id }}" {{ ($selectedStudent && $selectedStudent->id == $st->id) ? 'selected' : '' }}>
                                {{ $st->student_name }} ({{ $st->enrollment_number }})
                            </option>
                        @empty
                            <option value="">No students enrolled under your profile</option>
                        @endforelse
                    </select>
                </div>

                <!-- Select Month -->
                <div class="col-md-4 col-sm-6">
                    <label class="form-label fs-12 text-muted fw-semibold mb-1">
                        <i class="ti ti-calendar me-1 text-primary"></i> Month & Year
                    </label>
                    <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" onchange="this.form.submit()">
                </div>

                <!-- Submit / Refresh -->
                <div class="col-md-3 col-sm-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                        <i class="ti ti-refresh me-1"></i> View Attendance Sheet
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(!$selectedStudent)
        <div class="card border shadow-none p-5 text-center" style="border-radius: 12px;">
            <div class="text-muted">
                <i class="ti ti-user-x fs-36 d-block mb-2 text-secondary"></i>
                <h6 class="fw-bold mb-1">No student selected</h6>
                <p class="fs-12 mb-0">Please choose a student from the dropdown above to view their attendance sheet.</p>
            </div>
        </div>
    @else
        <!-- Student Identity & Overall Attendance Metric Cards -->
        <div class="row g-3 mb-4">
            <!-- Student Profile Summary -->
            <div class="col-lg-4 col-md-12">
                <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-20 shadow-sm" style="width: 54px; height: 54px;">
                            {{ strtoupper(substr($selectedStudent->student_name, 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 fs-16">{{ $selectedStudent->student_name }}</h5>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 font-monospace mt-1">
                                #{{ $selectedStudent->enrollment_number }}
                            </span>
                        </div>
                    </div>
                    <div class="fs-12 text-muted">
                        <div class="mb-1"><i class="ti ti-mail me-1 text-secondary"></i> {{ $selectedStudent->email ?: 'N/A' }}</div>
                        <div class="mb-1"><i class="ti ti-phone me-1 text-secondary"></i> {{ $selectedStudent->phone_number ?: 'N/A' }}</div>
                        <div><i class="ti ti-flag me-1 text-secondary"></i> {{ $selectedStudent->country ?: 'International' }}</div>
                    </div>
                </div>
            </div>

            <!-- Attendance Stats Grid -->
            <div class="col-lg-8 col-md-12">
                <div class="row g-3 h-100">
                    <!-- Attendance Percentage -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                            <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Attendance Rate</span>
                            <h3 class="fw-bold mb-1 {{ $stats['percentage'] >= 75 ? 'text-success' : ($stats['percentage'] >= 60 ? 'text-warning' : 'text-danger') }}">
                                {{ $stats['percentage'] }}%
                            </h3>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar {{ $stats['percentage'] >= 75 ? 'bg-success' : ($stats['percentage'] >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                                     role="progressbar" 
                                     style="width: {{ $stats['percentage'] }}%;"></div>
                            </div>
                            <span class="fs-11 text-muted mt-1 d-block">{{ $stats['percentage'] >= 75 ? 'Good Standing' : 'Needs Improvement' }}</span>
                        </div>
                    </div>

                    <!-- Total Conducted -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                            <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Classes Conducted</span>
                            <h3 class="fw-bold mb-1 text-dark">{{ $stats['total_conducted'] }}</h3>
                            <span class="fs-11 text-muted">of {{ $stats['total_scheduled'] }} scheduled</span>
                        </div>
                    </div>

                    <!-- Present Classes -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                            <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Attended (Present)</span>
                            <h3 class="fw-bold mb-1 text-success">{{ $stats['present_count'] }}</h3>
                            @if($stats['late_count'] > 0)
                                <span class="fs-11 text-warning">+ {{ $stats['late_count'] }} late</span>
                            @else
                                <span class="fs-11 text-muted">On time</span>
                            @endif
                        </div>
                    </div>

                    <!-- Absent Classes -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="card border shadow-none p-3 h-100" style="border-radius: 12px; background: #ffffff;">
                            <span class="fs-11 text-muted fw-bold text-uppercase d-block mb-1">Missed (Absent)</span>
                            <h3 class="fw-bold mb-1 text-danger">{{ $stats['absent_count'] }}</h3>
                            <span class="fs-11 text-muted">Absences recorded</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRIMARY VIEW TABS: SHEET TABLE & CALENDAR VIEW -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <ul class="nav nav-pills custom-view-switcher p-1 bg-white rounded-3 shadow-sm border" id="studentSheetTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ ($activeView ?? 'sheet') !== 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2" 
                            id="tab-sheet-btn" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pane-sheet" 
                            type="button" 
                            role="tab" 
                            aria-controls="pane-sheet" 
                            aria-selected="{{ ($activeView ?? 'sheet') !== 'calendar' ? 'true' : 'false' }}">
                        <i class="ti ti-table fs-16"></i> Sheet Table Log
                        <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ $sessionLogs->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ ($activeView ?? 'sheet') === 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2" 
                            id="tab-calendar-btn" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pane-calendar" 
                            type="button" 
                            role="tab" 
                            aria-controls="pane-calendar" 
                            aria-selected="{{ ($activeView ?? 'sheet') === 'calendar' ? 'true' : 'false' }}">
                        <i class="ti ti-calendar-event fs-16"></i> Attendance Calendar View
                        <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ count($calendarEvents ?? []) }}</span>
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
        <div class="tab-content" id="studentSheetTabContent">

            <!-- ======================================================== -->
            <!-- TAB 1: DETAILED ATTENDANCE SHEET TABLE                   -->
            <!-- ======================================================== -->
            <div class="tab-pane fade {{ ($activeView ?? 'sheet') !== 'calendar' ? 'show active' : '' }}" id="pane-sheet" role="tabpanel" aria-labelledby="tab-sheet-btn">
                <div class="card border shadow-none" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                            <i class="ti ti-table me-1.5 text-primary"></i> 
                            Attendance Sheet Log: {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}
                        </h5>
                        <span class="badge bg-light text-muted border fs-12 fw-semibold">
                            {{ $sessionLogs->count() }} Class Sessions
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 fs-13">
                                <thead class="table-light">
                                    <tr class="text-secondary fs-12 uppercase">
                                        <th class="ps-3 py-3">Date & Day</th>
                                        <th>Time Slot</th>
                                        <th>Class / Course</th>
                                        <th>Subject</th>
                                        <th>Attendance Status</th>
                                        <th>Student Pre-Check</th>
                                        <th>Topics Covered</th>
                                        <th class="pe-3">Staff Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sessionLogs as $s)
                                        @php
                                            $att = $s->studentAttendances->first();
                                            $attStatus = $att ? $att->attendance_status : ($s->attendance_taken ? 'absent' : 'pending');
                                            $preAvail = $att ? $att->status : 'pending';
                                        @endphp
                                        <tr>
                                            <!-- Date & Day -->
                                            <td class="ps-3 py-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-2 p-1 text-center border" style="min-width: 40px; background: #f8fafc;">
                                                        <span class="fs-10 text-muted fw-bold text-uppercase d-block">{{ $s->session_date->format('M') }}</span>
                                                        <span class="fs-14 fw-bold text-dark d-block lh-1">{{ $s->session_date->format('d') }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="fw-bold text-dark d-block">{{ $s->session_date->format('d M Y') }}</span>
                                                        <span class="text-muted fs-11">{{ $s->day ?: $s->session_date->format('l') }}</span>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Time Slot -->
                                            <td>
                                                <span class="font-monospace fs-12 text-dark">
                                                    <i class="ti ti-clock me-1 text-muted"></i>{{ $s->time_slot ?: "{$s->start_time} - {$s->end_time}" }}
                                                </span>
                                            </td>

                                            <!-- Class / Course -->
                                            <td>
                                                <span class="badge {{ $s->class_type === 'batch' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-info-subtle text-info border-info-subtle' }} border fs-10 uppercase mb-0.5">
                                                    {{ $s->class_type === 'batch' ? 'Batch' : '1-on-1' }}
                                                </span>
                                                <span class="fw-semibold text-dark d-block fs-12">{{ $s->title }}</span>
                                            </td>

                                            <!-- Subject -->
                                            <td>
                                                <span class="fw-semibold text-dark">{{ $s->subject ?? 'N/A' }}</span>
                                            </td>

                                            <!-- Attendance Status -->
                                            <td>
                                                @if($attStatus === 'present')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                        <i class="ti ti-check"></i> Present
                                                    </span>
                                                @elseif($attStatus === 'absent')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                        <i class="ti ti-x"></i> Absent
                                                    </span>
                                                @elseif($attStatus === 'late')
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1">
                                                        <i class="ti ti-clock"></i> Late
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                                                        Pending Marking
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Student Pre-check -->
                                            <td>
                                                @if($preAvail === 'available')
                                                    <span class="text-success fs-11 fw-semibold"><i class="ti ti-circle-check"></i> Available</span>
                                                @elseif($preAvail === 'unavailable')
                                                    <span class="text-danger fs-11 fw-semibold"><i class="ti ti-circle-x"></i> Unavailable</span>
                                                @else
                                                    <span class="text-muted fs-11">—</span>
                                                @endif
                                            </td>

                                            <!-- Topics Covered -->
                                            <td style="max-width: 200px;">
                                                @if(!empty($s->topics_covered))
                                                    <span class="d-inline-block text-truncate fs-12" style="max-width: 190px;" title="{{ $s->topics_covered }}">
                                                        {{ $s->topics_covered }}
                                                    </span>
                                                @else
                                                    <span class="text-muted fs-11">—</span>
                                                @endif
                                            </td>

                                            <!-- Remarks -->
                                            <td class="pe-3" style="max-width: 180px;">
                                                @if($att && !empty($att->attendance_remarks))
                                                    <span class="fs-12 text-dark">{{ $att->attendance_remarks }}</span>
                                                @else
                                                    <span class="text-muted fs-11">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i class="ti ti-calendar-off fs-36 d-block mb-2 text-secondary"></i>
                                                <h6 class="fw-bold mb-1">No class sessions found in this month</h6>
                                                <p class="fs-12 mb-0">No classes were scheduled or conducted for {{ $selectedStudent->student_name }} during {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- TAB 2: ATTENDANCE CALENDAR VIEW                          -->
            <!-- ======================================================== -->
            <div class="tab-pane fade {{ ($activeView ?? 'sheet') === 'calendar' ? 'show active' : '' }}" id="pane-calendar" role="tabpanel" aria-labelledby="tab-calendar-btn">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                                <i class="ti ti-calendar-stats me-2 text-primary fs-18"></i> Attendance Calendar for {{ $selectedStudent->student_name }}
                            </h5>
                            <p class="text-muted fs-12 mb-0 mt-0.5">
                                Monthly calendar log. Click on any class to view full presence notes, topics covered, and remarks.
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" id="btnStudentSheetTodayShortcut">
                                <i class="ti ti-calendar-event me-1"></i> Jump to Today
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div id="studentSheetCalendar"></div>
                    </div>

                    <div class="card-footer bg-light-subtle py-2.5 px-3 border-top fs-12 text-muted d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <span class="d-flex align-items-center">
                            <i class="ti ti-info-circle me-1 text-primary"></i> Tip: Click on any session block to inspect presence status, topics covered, and remarks.
                        </span>
                        <span class="badge bg-white text-secondary border px-2 py-1">
                            Total Sessions: <strong>{{ count($calendarEvents ?? []) }}</strong>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    @endif
</div>

<!-- Session Details Modal -->
<div class="modal fade" id="studentSessionDetailModal" tabindex="-1" aria-labelledby="studentSessionDetailModalLabel" aria-hidden="true">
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
                    <div class="col-sm-12">
                        <span class="text-muted d-block fs-11 text-uppercase fw-semibold">Attendance Marking</span>
                        <span id="modalAttendanceSummary" class="fw-semibold text-success">Marked Present</span>
                    </div>
                </div>

                <!-- Topics Covered (with padded session-content-box) -->
                <div class="mb-3">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-2 d-flex align-items-center">
                        <i class="ti ti-book me-1.5 text-primary fs-14"></i> Topics Covered
                    </label>
                    <div class="session-content-box" id="modalTopicsCovered">
                        No topics entered for this session.
                    </div>
                </div>

                <!-- Remarks (with padded session-content-box) -->
                <div class="mb-2">
                    <label class="form-label fs-12 text-muted fw-bold text-uppercase mb-2 d-flex align-items-center">
                        <i class="ti ti-message-dots me-1.5 text-primary fs-14"></i> Staff / Attendance Remarks
                    </label>
                    <div class="session-content-box" id="modalRemarks">
                        No remarks recorded.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2.5 border-top">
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
    const tabSheetBtn = document.getElementById('tab-sheet-btn');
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

    if (tabSheetBtn) {
        tabSheetBtn.addEventListener('shown.bs.tab', function () {
            updateActiveViewParam('sheet');
        });
    }

    const calendarEl = document.getElementById('studentSheetCalendar');
    const calendarEventsData = @json($calendarEvents ?? []);
    const initialCalendarDate = "{{ $initialDate ?? '' }}";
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
            eventClick: function (info) {
                const props = info.event.extendedProps || {};

                document.getElementById('modalSubjectName').innerText = props.subjectName || info.event.title;
                document.getElementById('modalClassTitle').innerText = props.classTitle || info.event.title;
                document.getElementById('modalCourseInfo').innerText = props.classType || 'Class Session';

                document.getElementById('modalDate').innerText = props.dateFormatted || info.event.startStr;
                document.getElementById('modalTimeSlot').innerText = props.timeSlot || '—';

                const badgeEl = document.getElementById('modalStatusBadge');
                badgeEl.className = 'badge ' + (props.badgeClass || 'bg-secondary');
                badgeEl.innerText = props.statusLabel || 'Pending';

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
                    summaryEl.innerHTML = '<span class="text-secondary"><i class="ti ti-hourglass me-1"></i> Pending Attendance Submission</span>';
                }

                document.getElementById('modalTopicsCovered').innerText = props.topicsCovered && props.topicsCovered.trim() !== '' 
                    ? props.topicsCovered 
                    : 'No specific topic recorded for this session.';
                
                document.getElementById('modalRemarks').innerText = props.remarks && props.remarks.trim() !== '' 
                    ? props.remarks 
                    : 'No additional remarks recorded.';

                const modal = new bootstrap.Modal(document.getElementById('studentSessionDetailModal'));
                modal.show();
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

        const btnTodayShortcut = document.getElementById('btnStudentSheetTodayShortcut');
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
