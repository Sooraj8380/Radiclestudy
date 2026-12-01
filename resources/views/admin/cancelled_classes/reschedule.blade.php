@extends('admin.layout')

@section('styles')
<style>
    .cursor-pointer { cursor: pointer; }
    .transition-all { transition: all 0.15s ease-in-out; }

    /* Schedule Timetable Matching Tuition Setup */
    .schedule-edit-table th {
        font-size: 12px;
        vertical-align: middle;
        background-color: #f8fafc !important;
        border-color: #e2e8f0;
    }
    .schedule-edit-table td {
        border-color: #e2e8f0;
        padding: 2px !important;
        vertical-align: middle;
    }

    .slot-box {
        min-height: 32px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 500;
        user-select: none;
        transition: all 0.15s ease-in-out;
        padding: 4px;
        text-align: center;
    }

    /* 1. Faculty Available */
    .slot-faculty-available {
        background-color: #16a34a !important;
        border: 1px solid #15803d !important;
        color: #ffffff !important;
        cursor: pointer;
    }
    .slot-faculty-available:hover {
        background-color: #15803d !important;
        border-color: #166534 !important;
        transform: scale(1.02);
        box-shadow: 0 1px 4px rgba(22, 163, 74, 0.3);
    }
    .slot-faculty-available .slot-text,
    .slot-faculty-available span,
    .slot-faculty-available i {
        color: #ffffff !important;
        font-weight: 600;
    }

    /* 2. Selected for this Makeup */
    .slot-selected {
        background-color: #10b981 !important;
        border: 1px solid #059669 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.4) !important;
        transform: scale(1.03);
    }
    .slot-selected .slot-text,
    .slot-selected span,
    .slot-selected i {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    /* 3. Busy (Batch Class) */
    .slot-occupied-batch {
        background-color: #eff6ff !important;
        border: 1px solid #93c5fd !important;
        color: #1d4ed8 !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 700;
    }

    /* 4. Busy (1-on-1 Student) */
    .slot-occupied-tuition {
        background-color: #fef3c7 !important;
        border: 1px solid #fde047 !important;
        color: #b45309 !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 600;
    }

    /* 5. Student Clash */
    .slot-student-busy {
        background-color: #fff7ed !important;
        border: 1px solid #fdba74 !important;
        color: #c2410c !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 600;
    }

    /* 6. Both Busy */
    .slot-both-busy {
        background-color: #fef2f2 !important;
        border: 1px solid #f87171 !important;
        color: #b91c1c !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 700;
    }

    /* 7. Overlap Conflict (with existing scheduled classes) */
    .slot-occupied-overlap {
        background-color: #fff5f5 !important;
        border: 1px dashed #fca5a5 !important;
        color: #dc2626 !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 600;
    }

    /* 6. Overlap Conflict with currently selected makeup slot */
    .slot-selected-overlap {
        background-color: #fff1f2 !important;
        border: 1px dashed #fda4af !important;
        color: #e11d48 !important;
        cursor: pointer !important;
        font-size: 10px;
        font-weight: 600;
    }

    /* 7. Faculty Unavailable / Off */
    .slot-faculty-unavailable {
        background-color: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
        cursor: not-allowed !important;
        opacity: 0.85;
    }

    /* 8. Already Rescheduled Makeup Booked */
    .slot-already-rescheduled {
        background-color: #f5f3ff !important;
        border: 1px solid #c4b5fd !important;
        color: #6d28d9 !important;
        cursor: not-allowed !important;
        font-size: 10px;
        font-weight: 700;
    }

    /* Selected Slot Chip */
    .slot-badge-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 50px;
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
</style>
@endsection

@section('content')
<div class="content">
    <!-- Breadcrumb & Back Button -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 fs-12">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.cancelled_classes.index') }}">Cancelled Classes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reschedule Class Session</li>
                </ol>
            </nav>
            <h4 class="page-title mb-0 d-flex align-items-center gap-2">
                <i class="ti ti-calendar-share text-primary fs-22"></i>
                <span>Reschedule Class Session</span>
            </h4>
        </div>
        <div>
            <a href="{{ route('admin.cancelled_classes.index') }}" class="btn btn-outline-secondary btn-sm shadow-none">
                <i class="ti ti-arrow-left me-1"></i> Back to Cancelled Classes
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-alert-triangle fs-18 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Cancelled Class Summary Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Left Details -->
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <h5 class="fw-bold text-dark mb-0 fs-17">{{ $session->title }}</h5>
                        @if($session->class_type === 'batch')
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-11">
                                <i class="ti ti-stack-2 me-1"></i> Batch Class
                            </span>
                        @elseif($session->class_type === 'one_to_one')
                            <span class="badge bg-purple-subtle text-purple border px-2 py-1 fs-11" style="background-color: #f4f3ff; color: #5925dc;">
                                <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border px-2 py-1 fs-11">
                                <i class="ti ti-presentation me-1"></i> Demo Class
                            </span>
                        @endif

                        @if($session->subject)
                            <span class="badge bg-light text-dark border fs-11">{{ $session->subject }}</span>
                        @endif

                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11">
                            <i class="ti ti-calendar-off me-1"></i> Cancelled Session
                        </span>
                    </div>

                    <div class="row g-2 fs-13 text-muted">
                        <div class="col-sm-6">
                            <i class="ti ti-school text-primary me-1"></i> Faculty: 
                            <strong class="text-dark">{{ $session->faculty?->user?->name ?? 'Unassigned' }}</strong>
                            <small class="text-muted">({{ $session->faculty?->faculty_code ?? '-' }})</small>
                        </div>
                        <div class="col-sm-6">
                            @if($session->class_type === 'batch')
                                @php
                                    $bStudents = $session->batch ? $session->batch->tuitionSubjects->map(fn($ts) => $ts->studentDetail)->filter()->unique('id') : collect();
                                @endphp
                                <i class="ti ti-users text-primary me-1"></i> Batch Students: 
                                <strong class="text-dark">{{ $bStudents->count() }} enrolled</strong>
                            @elseif($session->tuitionSubject && $session->tuitionSubject->studentDetail)
                                <i class="ti ti-user text-primary me-1"></i> Student: 
                                <strong class="text-dark">{{ $session->tuitionSubject->studentDetail->student_name }}</strong>
                            @else
                                <i class="ti ti-user text-primary me-1"></i> Student: <strong class="text-dark">-</strong>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <i class="ti ti-calendar text-danger me-1"></i> Original Date: 
                            <strong class="text-dark">{{ \Carbon\Carbon::parse($session->session_date)->format('d M Y') }}</strong> ({{ $session->time_slot }})
                        </div>
                        <div class="col-sm-6">
                            <i class="ti ti-note text-secondary me-1"></i> Cancellation Reason: 
                            <span class="text-danger fst-italic">{{ $session->reason ?? 'No reason recorded' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Preserved Meet Link Box -->
                <div class="col-lg-5">
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-semibold">
                                <i class="ti ti-video me-1"></i> Retaining Same Google Meet Link
                            </span>
                            @if(!empty($meetLink))
                                <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-xs d-inline-flex align-items-center gap-1">
                                    <i class="ti ti-external-link"></i> Test Room
                                </a>
                            @endif
                        </div>
                        @if(!empty($meetLink))
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="ti ti-link text-primary"></i></span>
                                <input type="text" class="form-control bg-white font-monospace fs-11" value="{{ $meetLink }}" readonly id="meet_link_display_input">
                                <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('{{ $meetLink }}'); this.innerHTML='<i class=\'ti ti-check text-success\'></i> Copied'; setTimeout(() => this.innerHTML='<i class=\'ti ti-copy\'></i>', 2000);">
                                    <i class="ti ti-copy"></i>
                                </button>
                            </div>
                            <small class="text-muted fs-11 mt-1 d-block">
                                <i class="ti ti-info-circle me-1"></i> The makeup class inherits this exact meeting URL automatically.
                            </small>
                        @else
                            <div class="text-muted fs-12 fst-italic">
                                <i class="ti ti-video-off me-1"></i> No meet link currently configured for this class.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable Card Matching Tuition Setup -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="ti ti-calendar-time me-2 text-primary fs-18"></i> Makeup Class Schedule Timetable
                </h6>
                <small class="text-muted fs-11">Exact 15-minute staggered 1-hour slots matching tuition schedule setup</small>
            </div>

            <!-- Week Navigation Controls -->
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none" id="btn_prev_week" onclick="navigateWeek('{{ $initialMatrix['prev_week'] }}')">
                    <i class="ti ti-chevron-left me-1"></i> Prev Week
                </button>
                <button type="button" class="btn btn-outline-primary btn-sm shadow-none" onclick="navigateWeek('{{ \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d') }}')">
                    <i class="ti ti-calendar-event me-1"></i> This Week
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm shadow-none" id="btn_next_week" onclick="navigateWeek('{{ $initialMatrix['next_week'] }}')">
                    Next Week <i class="ti ti-chevron-right ms-1"></i>
                </button>
                <span class="fw-bold fs-12 text-dark px-2" id="week_display_title">Week of {{ $initialMatrix['week_display'] }}</span>
                <span id="week_loading_spinner" class="spinner-border spinner-border-sm text-primary d-none" role="status"></span>
            </div>
        </div>

        <div class="card-body p-4">
            <!-- Quick Add Slot Controls (Matching Tuition Setup) -->
            <div class="p-3 bg-light rounded-3 border mb-3">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <span class="fw-bold fs-12 text-dark"><i class="ti ti-bolt me-1 text-warning"></i> Quick Add Slot:</span>
                    </div>
                    <div class="col-md-3">
                        <select id="quick_day" class="form-select form-select-sm">
                            @foreach($initialMatrix['days'] as $dayInfo)
                                <option value="{{ $dayInfo['date'] }}" data-day="{{ $dayInfo['day_name'] }}" {{ $dayInfo['is_today'] ? 'selected' : '' }}>
                                    {{ $dayInfo['day_name'] }} ({{ $dayInfo['formatted'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select id="quick_slot" class="form-select form-select-sm">
                            @foreach($initialMatrix['slots'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm btn-primary fw-semibold" id="btn_quick_add" onclick="handleQuickAdd()">
                            <i class="ti ti-plus me-1"></i> Add Hour Slot
                        </button>
                    </div>
                </div>
            </div>

            <!-- Assigned Makeup Time Slot Chip (Matching Tuition Setup) -->
            <div class="mb-3">
                <label class="form-label fs-12 fw-bold text-dark mb-1">Assigned Makeup Time Slot:</label>
                <div id="selected_slots_chips" class="d-flex align-items-center gap-1.5 flex-wrap">
                    <span class="text-muted fs-12 fst-italic">No makeup slot selected yet. Click any green "Available" cell below or use Quick Add.</span>
                </div>
            </div>

            <!-- Legend (Matching Tuition Setup) -->
            <div class="d-flex align-items-center gap-3 fs-11 flex-wrap mb-2 p-2 bg-white rounded border">
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                    <span class="text-success fw-bold">Selected for this Makeup</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-primary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                    <span class="text-primary fw-semibold">Faculty Busy (Batch Class)</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                    <span class="text-warning-emphasis fw-semibold">Faculty Busy (1-on-1 Student)</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; background-color: #f97316;"></span>
                    <span class="fw-semibold" style="color: #c2410c;">Student Clash (Student Busy)</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; background-color: #ef4444;"></span>
                    <span class="text-danger fw-semibold">Both Busy</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                    <span class="text-danger fw-semibold">Overlap Conflict</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-success text-white px-1.5 py-0.5 me-1.5 rounded-pill fs-10 fw-bold">Available</span>
                    <span class="text-success fw-semibold">Faculty Available</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; background-color: #8b5cf6;"></span>
                    <span class="fw-bold" style="color: #6d28d9;">⚡ Rescheduled Class</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-secondary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; opacity: 0.6;"></span>
                    <span class="text-muted">Faculty Unavailable</span>
                </span>
            </div>

            <!-- Weekly Calendar Grid Table (Matching Tuition Setup) -->
            <div class="table-responsive border rounded-3" style="max-height: 540px; overflow-y: auto;">
                <table class="table table-bordered table-sm align-middle text-center mb-0 fs-12 schedule-edit-table" id="calendar_table">
                    <thead class="table-light sticky-top z-1" id="calendar_thead">
                        <tr>
                            <th style="width: 110px;" class="py-2 text-secondary">Hour Slot</th>
                            @foreach($initialMatrix['days'] as $dayInfo)
                                <th class="py-2 text-dark fw-bold {{ $dayInfo['is_today'] ? 'border-primary bg-primary-subtle' : '' }}" style="min-width: 105px;">
                                    <div>{{ $dayInfo['day_name'] }}</div>
                                    <small class="text-muted fs-11 fw-normal">{{ $dayInfo['formatted'] }}</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody id="calendar_tbody">
                        @foreach($initialMatrix['slots'] as $slot)
                            <tr>
                                <td class="table-light fw-bold fs-11 text-secondary py-1 text-nowrap">
                                    {{ $slot }}
                                </td>
                                @foreach($initialMatrix['days'] as $dayInfo)
                                    @php
                                        $cellKey = "{$dayInfo['date']}_{$slot}";
                                        $cell = $initialMatrix['matrix'][$cellKey] ?? [
                                            'status'     => 'available',
                                            'badge_text' => '✓ Available',
                                            'tooltip'    => 'Available',
                                        ];
                                        $status = $cell['status'];
                                    @endphp
                                    <td class="calendar-cell p-1" 
                                        data-date="{{ $dayInfo['date'] }}" 
                                        data-day="{{ $dayInfo['day_name'] }}" 
                                        data-slot="{{ $slot }}">
                                        @if($status === 'already_rescheduled')
                                            <div class="slot-box rounded p-1 text-center slot-already-rescheduled cursor-pointer" title="{{ $cell['tooltip'] ?? 'Rescheduled Class. Click to view details.' }}">
                                                <span class="slot-text">⚡ Rescheduled Class</span>
                                            </div>
                                        @elseif($status === 'occupied_batch')
                                            <div class="slot-box rounded p-1 text-center slot-occupied-batch" title="{{ $cell['tooltip'] ?? 'Faculty Batch Class' }}">
                                                <span class="slot-text">Faculty (Batch)</span>
                                            </div>
                                        @elseif($status === 'occupied_tuition')
                                            <div class="slot-box rounded p-1 text-center slot-occupied-tuition" title="{{ $cell['tooltip'] ?? 'Faculty 1-on-1 Student' }}">
                                                <span class="slot-text">Faculty (1-on-1)</span>
                                            </div>
                                        @elseif($status === 'student_busy')
                                            <div class="slot-box rounded p-1 text-center slot-student-busy" title="{{ $cell['tooltip'] ?? 'Student occupied' }}">
                                                <span class="slot-text">Student Clash</span>
                                            </div>
                                        @elseif($status === 'both_busy')
                                            <div class="slot-box rounded p-1 text-center slot-both-busy" title="{{ $cell['tooltip'] ?? 'Both Faculty & Student Busy' }}">
                                                <span class="slot-text">Both Busy</span>
                                            </div>
                                        @elseif($status === 'occupied_overlap')
                                            <div class="slot-box rounded p-1 text-center slot-occupied-overlap" title="{{ $cell['tooltip'] ?? 'Overlap Conflict' }}">
                                                <span class="slot-text">Overlap Conflict</span>
                                            </div>
                                        @elseif($status === 'faculty_unavailable' || $status === 'past')
                                            <div class="slot-box rounded p-1 text-center slot-faculty-unavailable" title="{{ $cell['tooltip'] ?? 'Unavailable' }}">
                                                <span class="slot-text"><i class="ti ti-ban me-0.5"></i> Unavailable</span>
                                            </div>
                                        @else
                                            <div class="slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-available" title="Click to select this makeup slot">
                                                <span class="slot-text"><i class="ti ti-check me-0.5 text-white"></i> <span class="text-white">Available</span></span>
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Booking Confirmation Form Card -->
    <div class="card border-0 shadow-sm mb-4" id="booking_confirmation_card">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-calendar-check me-2 text-success fs-18"></i> Makeup Class Booking & Confirmation
            </h6>
            <div id="selection_alert_badge">
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1.5 fs-12 fw-semibold">
                    <i class="ti ti-hand-click me-1"></i> Please click any green "Available" cell above or use Quick Add Slot
                </span>
            </div>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.cancelled_classes.reschedule', $session->id) }}" method="POST" id="reschedule_booking_form">
                @csrf

                <div class="row g-3 mb-3">
                    <!-- Makeup Date Input -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 fw-bold text-dark mb-1">
                            Makeup Date <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="date" name="target_date" id="input_target_date" class="form-control" 
                                   min="{{ date('Y-m-d') }}" 
                                   onchange="handleDateInputChange(this.value)" 
                                   required>
                            <span class="input-group-text bg-white" id="date_ready_icon"><i class="ti ti-calendar text-muted"></i></span>
                        </div>
                        <small class="text-muted fs-11 d-block mt-1">Automatically set when you click a cell</small>
                    </div>

                    <!-- Makeup Time Slot Input -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 fw-bold text-dark mb-1">
                            Time Slot <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="time_slot" id="input_time_slot" class="form-control bg-white font-monospace fw-bold" 
                               placeholder="Click any green Available cell above" readonly required>
                        <small class="text-muted fs-11 d-block mt-1">Staggered 15-min slot (e.g. 07:15 - 08:15)</small>
                    </div>

                    <!-- Retained Meet Link -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 fw-bold text-dark mb-1">Google Meet Classroom</label>
                        <div class="form-control bg-light d-flex align-items-center text-truncate" style="min-height: 38px;">
                            @if(!empty($meetLink))
                                <span class="text-success fw-semibold fs-12 text-truncate">
                                    <i class="ti ti-video me-1"></i> Retaining Same Google Meet Link
                                </span>
                            @else
                                <span class="text-muted fs-12 fst-italic">No Meet Link Configured</span>
                            @endif
                        </div>
                        <small class="text-success fs-11 text-truncate d-block mt-1">Room: {{ $meetLink }}</small>
                    </div>
                </div>

                <!-- Reschedule Reason / Note -->
                <div class="mb-3">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">Reschedule Reason / Note <span class="text-muted fw-normal fs-11">(Optional)</span></label>
                    <textarea name="reason" rows="2" class="form-control" placeholder="Specify makeup class note...">Makeup class for cancelled session of {{ \Carbon\Carbon::parse($session->session_date)->format('d M Y') }}.</textarea>
                </div>

                <!-- Send WhatsApp Checkbox -->
                <div class="form-check p-3 bg-light rounded border mb-4">
                    <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="send_wa_check" checked>
                    <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer" for="send_wa_check">
                        <i class="ti ti-brand-whatsapp text-success me-1"></i> Send automated WhatsApp notification to student(s) with the new Makeup Date, Time, and Google Meet Link
                    </label>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('admin.cancelled_classes.index') }}" class="btn btn-secondary btn-sm px-4 shadow-none">
                        Cancel
                    </a>
                    <button type="submit" id="btn_submit_reschedule" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" disabled>
                        <i class="ti ti-check fs-16"></i> Confirm & Book Makeup Class
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rescheduled Class Details Modal -->
    <div class="modal fade" id="rescheduled_class_details_modal" tabindex="-1" aria-labelledby="rescheduledClassModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light py-3 border-bottom">
                    <h6 class="modal-title fw-bold text-dark d-flex align-items-center" id="rescheduledClassModalLabel">
                        <span class="badge p-1.5 me-2 rounded-circle" style="background-color: #8b5cf6;">
                            <i class="ti ti-bolt text-white fs-14"></i>
                        </span>
                        Rescheduled Class Details
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h5 class="fw-bold text-dark mb-0 fs-16" id="m_resched_title">-</h5>
                        <span class="badge bg-purple-subtle text-purple border px-2 py-1 fs-11" id="m_resched_badge" style="background-color: #f5f3ff; color: #6d28d9; border-color: #c4b5fd;">
                            ⚡ Rescheduled Class
                        </span>
                    </div>

                    <div class="bg-light p-3 rounded-3 border mb-3">
                        <div class="row g-2 fs-12 text-muted">
                            <div class="col-6">
                                <span class="d-block text-secondary fs-11 fw-semibold">SUBJECT</span>
                                <strong class="text-dark fs-13" id="m_resched_subject">-</strong>
                            </div>
                            <div class="col-6">
                                <span class="d-block text-secondary fs-11 fw-semibold">FACULTY</span>
                                <strong class="text-dark fs-13" id="m_resched_faculty">-</strong>
                            </div>
                            <div class="col-12 mt-2">
                                <span class="d-block text-secondary fs-11 fw-semibold">STUDENT(S) / BATCH</span>
                                <strong class="text-dark fs-13" id="m_resched_student">-</strong>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3 fs-12">
                        <div class="col-6">
                            <div class="p-2.5 rounded border border-success-subtle" style="background-color: #ecfdf5;">
                                <span class="text-success fw-bold d-block fs-11"><i class="ti ti-calendar-check me-1"></i> RESCHEDULED TO</span>
                                <span class="fw-bold text-dark fs-12 d-block" id="m_resched_new_date">-</span>
                                <small class="text-muted font-monospace" id="m_resched_new_slot">-</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2.5 rounded border border-danger-subtle" style="background-color: #fef2f2;">
                                <span class="text-danger fw-bold d-block fs-11"><i class="ti ti-calendar-x me-1"></i> MOVED FROM</span>
                                <span class="fw-bold text-dark fs-12 d-block" id="m_resched_old_date">-</span>
                                <small class="text-muted">Original Cancelled Session</small>
                            </div>
                        </div>
                    </div>

                    <!-- Google Meet Link -->
                    <div class="mb-3">
                        <label class="form-label fs-11 fw-bold text-secondary text-uppercase mb-1">Google Meet Classroom</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="ti ti-video text-primary"></i></span>
                            <input type="text" class="form-control font-monospace fs-11 bg-white" readonly id="m_resched_meet_link">
                            <button class="btn btn-outline-secondary" type="button" id="m_resched_copy_btn" title="Copy Meet Link">
                                <i class="ti ti-copy"></i>
                            </button>
                            <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary d-inline-flex align-items-center gap-1" id="m_resched_join_btn">
                                <i class="ti ti-external-link"></i> Open Room
                            </a>
                        </div>
                    </div>

                    <!-- Reason / Note -->
                    <div class="fs-12 text-muted">
                        <span class="d-block text-secondary fs-11 fw-semibold">REASON / NOTE</span>
                        <span id="m_resched_reason" class="fst-italic text-dark">-</span>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-3 border-top">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentMatrixData = @json($initialMatrix);
    let currentWeekStart  = '{{ $initialMatrix['week_start'] }}';
    let selectedDate      = null;
    let selectedSlot      = null;

    // Time interval math helper for 15-min staggered overlap detection (from tuition setup)
    function parseSlotMinutes(slot) {
        if (!slot) return null;
        const parts = slot.split('-');
        if (parts.length < 2) return null;
        const clean = str => str.replace(/\s*\(.*\)/, '').trim();
        const startParts = clean(parts[0]).split(':');
        const endParts = clean(parts[1]).split(':');
        if (startParts.length < 2 || endParts.length < 2) return null;
        let startMin = parseInt(startParts[0], 10) * 60 + parseInt(startParts[1], 10);
        let endMin = parseInt(endParts[0], 10) * 60 + parseInt(endParts[1], 10);
        if (endMin <= startMin) {
            endMin += 1440;
        }
        return { start: startMin, end: endMin };
    }

    function checkSlotsOverlap(slotA, slotB) {
        const a = parseSlotMinutes(slotA);
        const b = parseSlotMinutes(slotB);
        if (!a || !b) return slotA === slotB;
        return (a.start < b.end) && (a.end > b.start);
    }

    // Helper: Safe integer Date formatting (DD Mon YYYY)
    function formatDisplayDate(dateStr) {
        if (!dateStr || typeof dateStr !== 'string') return '';
        const parts = dateStr.split('-');
        if (parts.length < 3) return dateStr;
        const year = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const day = parseInt(parts[2], 10);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return `${day < 10 ? '0' + day : day} ${months[month]} ${year}`;
    }

    // Re-render and decorate timetable cells (matching Tuition Setup)
    function renderCalendarGrid() {
        const table = document.getElementById('calendar_table');
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const date = cell.getAttribute('data-date');
            const slot = cell.getAttribute('data-slot');
            const box = cell.querySelector('.slot-box');
            const text = cell.querySelector('.slot-text');

            if (!box || !text) return;

            const cellKey = `${date}_${slot}`;
            const serverCell = (currentMatrixData && currentMatrixData.matrix) ? currentMatrixData.matrix[cellKey] : null;
            const serverStatus = serverCell ? serverCell.status : 'available';

            // Check if this slot is selected
            const isSelected = (selectedDate === date && selectedSlot === slot);

            // Reset base classes
            box.className = 'slot-box rounded p-1 text-center transition-all';
            text.className = 'slot-text';

            if (isSelected) {
                box.classList.add('slot-selected');
                text.className = 'slot-text text-white fw-bold';
                text.innerHTML = '<span class="text-white">✓ Selected</span>';
            } else if (serverStatus === 'already_rescheduled') {
                box.classList.add('slot-already-rescheduled', 'cursor-pointer');
                text.textContent = '⚡ Rescheduled Class';
                box.title = serverCell ? serverCell.tooltip : 'Rescheduled Class. Click to view details.';
            } else if (serverStatus === 'occupied_batch') {
                box.classList.add('slot-occupied-batch');
                text.textContent = 'Faculty (Batch)';
                box.title = serverCell ? serverCell.tooltip : 'Faculty Batch Class';
            } else if (serverStatus === 'occupied_tuition') {
                box.classList.add('slot-occupied-tuition');
                text.textContent = 'Faculty (1-on-1)';
                box.title = serverCell ? serverCell.tooltip : 'Faculty 1-on-1 Student';
            } else if (serverStatus === 'student_busy') {
                box.classList.add('slot-student-busy');
                text.textContent = 'Student Clash';
                box.title = serverCell ? serverCell.tooltip : 'Student occupied';
            } else if (serverStatus === 'both_busy') {
                box.classList.add('slot-both-busy');
                text.textContent = 'Both Busy';
                box.title = serverCell ? serverCell.tooltip : 'Both Faculty & Student Busy';
            } else if (serverStatus === 'occupied_overlap') {
                box.classList.add('slot-occupied-overlap');
                text.textContent = 'Overlap Conflict';
                box.title = serverCell ? serverCell.tooltip : 'Time Overlap Conflict with existing class';
            } else if (serverStatus === 'faculty_unavailable' || serverStatus === 'past') {
                box.classList.add('slot-faculty-unavailable');
                text.innerHTML = '<i class="ti ti-ban me-0.5"></i> Unavailable';
                box.title = serverCell ? serverCell.tooltip : 'Unavailable';
            } else {
                // If on the SAME day as current selection and OVERLAPS with selected slot
                if (selectedDate === date && selectedSlot && checkSlotsOverlap(selectedSlot, slot)) {
                    box.classList.add('slot-selected-overlap');
                    text.textContent = 'Overlap Conflict';
                    box.title = `Overlap Conflict: Collides with selected makeup slot (${selectedSlot})`;
                } else {
                    box.classList.add('slot-faculty-available', 'cursor-pointer');
                    text.innerHTML = '<i class="ti ti-check me-0.5 text-white"></i> <span class="text-white">Available</span>';
                    box.title = 'Click to select this makeup slot';
                }
            }
        });

        renderSelectedChip();
    }

    // Render assigned slot chip (matching Tuition Setup)
    function renderSelectedChip() {
        const container = document.getElementById('selected_slots_chips');
        const alertBadge = document.getElementById('selection_alert_badge');
        const dateInput = document.getElementById('input_target_date');
        const slotInput = document.getElementById('input_time_slot');
        const submitBtn = document.getElementById('btn_submit_reschedule');
        const dateReadyIcon = document.getElementById('date_ready_icon');

        if (!selectedDate || !selectedSlot) {
            if (container) {
                container.innerHTML = '<span class="text-muted fs-12 fst-italic">No makeup slot selected yet. Click any green "Available" cell below or use Quick Add.</span>';
            }
            if (alertBadge) {
                alertBadge.innerHTML = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1.5 fs-12 fw-semibold"><i class="ti ti-hand-click me-1"></i> Please click any green "Available" cell above or use Quick Add Slot</span>';
            }
            if (dateInput) dateInput.value = '';
            if (slotInput) slotInput.value = '';
            if (submitBtn) submitBtn.disabled = true;
            if (dateReadyIcon) dateReadyIcon.innerHTML = '<i class="ti ti-calendar text-muted"></i>';
            return;
        }

        const dayName = getDayNameFromDate(selectedDate);
        const formattedDate = formatDisplayDate(selectedDate);

        if (container) {
            container.innerHTML = `
                <span class="slot-badge-chip">
                    <i class="ti ti-calendar-check me-1.5 fs-14"></i>
                    <span>${dayName} ${formattedDate}: ${selectedSlot}</span>
                    <button type="button" class="btn-close ms-2" style="font-size: 0.65rem;" onclick="clearSelectedSlot()" title="Remove selection"></button>
                </span>
            `;
        }

        if (alertBadge) {
            alertBadge.innerHTML = `
                <span class="badge bg-success text-white px-3 py-1.5 fs-12 fw-bold">
                    <i class="ti ti-check me-1"></i> Selected: ${dayName}, ${formattedDate} at ${selectedSlot}
                </span>
            `;
        }

        if (dateInput) dateInput.value = selectedDate;
        if (slotInput) slotInput.value = selectedSlot;
        if (submitBtn) submitBtn.disabled = false;
        if (dateReadyIcon) dateReadyIcon.innerHTML = '<i class="ti ti-check text-success"></i>';
    }

    function clearSelectedSlot() {
        selectedDate = null;
        selectedSlot = null;
        renderCalendarGrid();
    }

    function getDayNameFromDate(dateStr) {
        if (!dateStr) return '';
        const parts = dateStr.split('-');
        const dateObj = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        return days[dateObj.getDay()];
    }

    // Main Selection Trigger
    function selectSlot(date, slot, dayName) {
        if (!date || !slot) return;

        // Check if clicked slot is overlap conflict with currently selected slot
        if (selectedDate === date && selectedSlot && checkSlotsOverlap(selectedSlot, slot)) {
            const replace = confirm(`⚠️ Overlap Conflict:\n\n${slot} overlaps with already selected slot (${selectedSlot}).\n\nWould you like to select ${slot} instead?`);
            if (!replace) return;
        }

        selectedDate = date;
        selectedSlot = slot;

        renderCalendarGrid();

        // Scroll to confirmation card smoothly
        const confirmCard = document.getElementById('booking_confirmation_card');
        if (confirmCard) {
            confirmCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    // Quick Add Button Handler (Matching Tuition Setup)
    function handleQuickAdd() {
        const daySelect = document.getElementById('quick_day');
        const slotSelect = document.getElementById('quick_slot');
        if (!daySelect || !slotSelect) return;

        const date = daySelect.value;
        const slot = slotSelect.value;
        const selectedOpt = daySelect.options[daySelect.selectedIndex];
        const dayName = selectedOpt ? selectedOpt.getAttribute('data-day') : '';

        // Check if server marked this cell as busy / unavailable
        const cellKey = `${date}_${slot}`;
        const serverCell = (currentMatrixData && currentMatrixData.matrix) ? currentMatrixData.matrix[cellKey] : null;
        if (serverCell && !serverCell.is_available) {
            alert(`⚠️ Cannot select this slot: ${serverCell.badge_text || 'Unavailable'} (${serverCell.tooltip || ''})`);
            return;
        }

        selectSlot(date, slot, dayName);
    }

    // Manual Date input change in form
    function handleDateInputChange(dateValue) {
        if (!dateValue) return;

        // Check if date belongs to currently displayed week
        const isCurrentWeek = currentMatrixData && currentMatrixData.days && currentMatrixData.days.some(d => d.date === dateValue);
        if (!isCurrentWeek) {
            navigateWeek(dateValue, function() {
                const daySelect = document.getElementById('quick_day');
                if (daySelect) daySelect.value = dateValue;
            });
        } else {
            const daySelect = document.getElementById('quick_day');
            if (daySelect) daySelect.value = dateValue;
        }
    }

    // AJAX Week Navigation
    function navigateWeek(targetDateOrWeekStart, callback) {
        if (!targetDateOrWeekStart) return;

        const spinner = document.getElementById('week_loading_spinner');
        if (spinner) spinner.classList.remove('d-none');

        const baseUrl = '{{ route("admin.cancelled_classes.weekly_availability", $session->id) }}';
        const url = baseUrl + '?week_start=' + encodeURIComponent(targetDateOrWeekStart);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (spinner) spinner.classList.add('d-none');
            if (!data.success) {
                alert('Could not load timetable for selected week.');
                return;
            }

            currentMatrixData = data;
            currentWeekStart = data.week_start;

            // Update Week Title and Nav Buttons
            document.getElementById('week_display_title').textContent = 'Week of ' + data.week_display;
            document.getElementById('btn_prev_week').setAttribute('onclick', `navigateWeek('${data.prev_week}')`);
            document.getElementById('btn_next_week').setAttribute('onclick', `navigateWeek('${data.next_week}')`);

            // Update Quick Day select dropdown options
            const quickDay = document.getElementById('quick_day');
            if (quickDay) {
                let opts = '';
                data.days.forEach(d => {
                    opts += `<option value="${d.date}" data-day="${d.day_name}" ${d.is_today ? 'selected' : ''}>${d.day_name} (${d.formatted})</option>`;
                });
                quickDay.innerHTML = opts;
            }

            // Re-render table DOM
            renderFullTableFromData(data);

            if (typeof callback === 'function') {
                callback();
            }
        })
        .catch(err => {
            if (spinner) spinner.classList.add('d-none');
            console.error('Error navigating week:', err);
        });
    }

    // Render full table when navigating weeks
    function renderFullTableFromData(data) {
        const thead = document.getElementById('calendar_thead');
        const tbody = document.getElementById('calendar_tbody');

        let theadHtml = `
            <tr>
                <th style="width: 110px;" class="py-2 text-secondary">Hour Slot</th>
        `;
        data.days.forEach(day => {
            theadHtml += `
                <th class="py-2 text-dark fw-bold ${day.is_today ? 'border-primary bg-primary-subtle' : ''}" style="min-width: 105px;">
                    <div>${day.day_name}</div>
                    <small class="text-muted fs-11 fw-normal">${day.formatted}</small>
                </th>
            `;
        });
        theadHtml += `</tr>`;
        thead.innerHTML = theadHtml;

        let tbodyHtml = '';
        data.slots.forEach(slot => {
            tbodyHtml += `
                <tr>
                    <td class="table-light fw-bold fs-11 text-secondary py-1 text-nowrap">${slot}</td>
            `;
            data.days.forEach(day => {
                const cellKey = `${day.date}_${slot}`;
                const cell = data.matrix[cellKey] || { status: 'available', badge_text: '✓ Available' };
                tbodyHtml += `
                    <td class="calendar-cell p-1" data-date="${day.date}" data-day="${day.day_name}" data-slot="${slot}">
                        <div class="slot-box rounded p-1 text-center transition-all">
                            <span class="slot-text">${cell.badge_text}</span>
                        </div>
                    </td>
                `;
            });
            tbodyHtml += `</tr>`;
        });
        tbody.innerHTML = tbodyHtml;

        renderCalendarGrid();
    }

    // Open Rescheduled Class Details Modal
    function openRescheduledClassModal(sessionData) {
        if (!sessionData) return;

        document.getElementById('m_resched_title').textContent = sessionData.title || 'Rescheduled Class';
        document.getElementById('m_resched_subject').textContent = sessionData.subject || '-';
        document.getElementById('m_resched_faculty').textContent = sessionData.faculty_name || '-';
        document.getElementById('m_resched_student').textContent = sessionData.student_name || '-';
        document.getElementById('m_resched_new_date').textContent = sessionData.session_date || '-';
        document.getElementById('m_resched_new_slot').textContent = sessionData.time_slot || '-';
        document.getElementById('m_resched_old_date').textContent = sessionData.from_date || 'Original Date';
        document.getElementById('m_resched_reason').textContent = sessionData.reason || 'No note recorded';

        const meetInput = document.getElementById('m_resched_meet_link');
        const joinBtn   = document.getElementById('m_resched_join_btn');
        const copyBtn   = document.getElementById('m_resched_copy_btn');

        if (sessionData.meet_link && sessionData.meet_link !== '-') {
            meetInput.value = sessionData.meet_link;
            joinBtn.href = sessionData.meet_link;
            joinBtn.classList.remove('disabled');
            copyBtn.onclick = function() {
                navigator.clipboard.writeText(sessionData.meet_link);
                copyBtn.innerHTML = '<i class="ti ti-check text-success"></i>';
                setTimeout(() => { copyBtn.innerHTML = '<i class="ti ti-copy"></i>'; }, 2000);
            };
        } else {
            meetInput.value = 'No Meet Link Assigned';
            joinBtn.href = '#';
            joinBtn.classList.add('disabled');
        }

        const modalEl = document.getElementById('rescheduled_class_details_modal');
        if (modalEl) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    }

    // Delegated click listener on calendar table cells
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('calendar_table');
        if (table) {
            table.addEventListener('click', function (e) {
                const cell = e.target.closest('.calendar-cell');
                if (!cell) return;

                const date = cell.getAttribute('data-date');
                const slot = cell.getAttribute('data-slot');
                const dayName = cell.getAttribute('data-day');
                const box = cell.querySelector('.slot-box');

                if (!box) return;

                // Check cell classes
                if (box.classList.contains('slot-faculty-available') || box.classList.contains('slot-selected')) {
                    selectSlot(date, slot, dayName);
                } else if (box.classList.contains('slot-selected-overlap')) {
                    selectSlot(date, slot, dayName);
                } else if (box.classList.contains('slot-occupied-batch')) {
                    alert(`⚠️ Faculty Busy (Batch Class):\n\n${box.title || 'Staff has a Batch Class scheduled on ' + dayName + ' (' + slot + ').'}`);
                } else if (box.classList.contains('slot-occupied-tuition')) {
                    alert(`⚠️ Faculty Busy (1-on-1 Student):\n\n${box.title || 'Staff has a 1-on-1 Tuition scheduled on ' + dayName + ' (' + slot + ').'}`);
                } else if (box.classList.contains('slot-student-busy')) {
                    alert(`⚠️ Student Clash:\n\n${box.title || 'Student is occupied with another class on ' + dayName + ' (' + slot + ').'}`);
                } else if (box.classList.contains('slot-both-busy')) {
                    alert(`⚠️ Both Busy:\n\n${box.title || 'Both Faculty and Student have classes scheduled on ' + dayName + ' (' + slot + ').'}`);
                } else if (box.classList.contains('slot-occupied-overlap')) {
                    alert(`⚠️ Overlap Conflict:\n\n${box.title || 'This slot overlaps with an existing scheduled class on ' + dayName + '.'}`);
                } else if (box.classList.contains('slot-already-rescheduled')) {
                    const cellKey = `${date}_${slot}`;
                    const serverCell = (currentMatrixData && currentMatrixData.matrix) ? currentMatrixData.matrix[cellKey] : null;
                    if (serverCell && serverCell.rescheduled_session) {
                        openRescheduledClassModal(serverCell.rescheduled_session);
                    } else {
                        alert(`⚡ Rescheduled Class:\n\nA rescheduled class is already booked on ${dayName} (${slot}).`);
                    }
                } else {
                    alert(`⚠️ Unavailable:\n\n${box.title || 'This slot is marked unavailable or in the past.'}`);
                }
            });
        }

        renderCalendarGrid();
    });
</script>
@endsection
