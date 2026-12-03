@extends('admin.layout')

@section('styles')
<style>
    .cursor-pointer { cursor: pointer; }
    .cursor-not-allowed { cursor: not-allowed !important; }
    .transition-all { transition: all 0.15s ease-in-out; }

    /* Interactive Timetable Styles matching Application Convert */
    .calendar-cell {
        min-width: 110px;
        height: 48px;
        vertical-align: middle;
        user-select: none;
        padding: 2px !important;
    }
    .slot-box {
        min-height: 38px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px dashed #dee2e6;
        background-color: #fafbfc;
        border-radius: 6px;
        padding: 3px 5px;
        font-size: 11px;
        line-height: 1.2;
        transition: all 0.15s ease-in-out;
        text-align: center;
        user-select: none;
    }

    /* 1. Tutor Available (Clean soft mint matching convert page) */
    .slot-faculty-available {
        background-color: #f0fdf4 !important;
        border: 1px solid #86efac !important;
        color: #15803d !important;
        cursor: pointer;
    }
    .slot-faculty-available:hover {
        background-color: #dcfce7 !important;
        border-color: #22c55e !important;
        transform: scale(1.02);
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.15);
    }
    .slot-faculty-available .slot-text {
        color: #15803d !important;
        font-weight: 600;
    }

    /* 2. Selected for Extra Hour */
    .slot-selected {
        background-color: #198754 !important;
        border: 1px solid #146c43 !important;
        color: #ffffff !important;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(25, 135, 84, 0.35);
        transform: scale(1.02);
    }
    .slot-selected .slot-text {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    /* 3. Occupied (Batch Class) */
    .slot-occupied-batch {
        background-color: #eff6ff !important;
        border: 1px solid #93c5fd !important;
        color: #1d4ed8 !important;
        cursor: not-allowed !important;
        opacity: 0.95;
    }
    .slot-occupied-batch .slot-text {
        color: #1e40af !important;
        font-weight: 700;
    }

    /* 4. Occupied (1-on-1 Tuition) */
    .slot-occupied-tuition {
        background-color: #fff8e1 !important;
        border: 1px solid #ffe082 !important;
        color: #f57f17 !important;
        cursor: not-allowed !important;
        opacity: 0.9;
    }
    .slot-occupied-tuition .slot-text {
        color: #f57f17 !important;
        font-weight: 600;
    }

    /* 5. Overlap / Demo Clash (Teacher Occupied Clash) */
    .slot-occupied-overlap {
        background-color: #fff5f5 !important;
        border: 1px dashed #fca5a5 !important;
        color: #dc2626 !important;
        cursor: not-allowed !important;
        opacity: 0.95;
    }
    .slot-occupied-overlap .slot-text {
        color: #dc2626 !important;
        font-weight: 600;
    }

    /* 6. Selected Slot Overlap Conflict & Student Clash (Soft Pink with Red Dashed Border - Matching Reference) */
    .slot-selected-overlap,
    .slot-student-clash {
        background-color: #fff1f2 !important;
        border: 1.5px dashed #fda4af !important;
        color: #e11d48 !important;
        cursor: not-allowed !important;
        opacity: 0.95;
    }
    .slot-selected-overlap:hover,
    .slot-student-clash:hover {
        background-color: #ffe4e6 !important;
        border-color: #f43f5e !important;
        cursor: not-allowed !important;
    }
    .slot-selected-overlap .slot-text,
    .slot-student-clash .slot-text {
        color: #e11d48 !important;
        font-weight: 600;
    }

    /* 7. Existing Regular Class for this Tuition (Clean Soft Blue) */
    .slot-regular-tuition {
        background-color: #e0f2fe !important;
        border: 1px solid #7dd3fc !important;
        color: #0369a1 !important;
        cursor: not-allowed !important;
    }
    .slot-regular-tuition .slot-text {
        color: #0369a1 !important;
        font-weight: 700;
    }

    /* 8. Tutor Unavailable / Off */
    .slot-faculty-unavailable {
        background-color: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
        color: #94a3b8 !important;
        cursor: not-allowed !important;
        opacity: 0.85;
    }
    .slot-faculty-unavailable .slot-text {
        color: #94a3b8 !important;
    }

    /* 9. Already Extra Hour Assigned */
    .slot-already-extra-hour {
        background-color: #f5f3ff !important;
        border: 1px solid #c4b5fd !important;
        color: #6d28d9 !important;
        cursor: not-allowed !important;
    }
    .slot-already-extra-hour .slot-text {
        color: #6d28d9 !important;
        font-weight: 700;
    }

    /* Student Commitment Badges inside Slot Box */
    .student-busy-badge {
        animation: fadeIn 0.2s ease-in-out;
        white-space: nowrap;
    }

    /* Modal Slot Box */
    .modal-slot-box {
        min-height: 44px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        padding: 3px 4px;
        font-size: 11px;
        line-height: 1.2;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-2px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')
<div class="content">
    <!-- Breadcrumb & Back Button -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            
            <h4 class="page-title mb-0 d-flex align-items-center gap-2">
                <i class="ti ti-clock-plus text-primary fs-22"></i>
                <span class="fw-bold">Assign Extra Hours</span>
            </h4>
        </div>
        <div>
            @if(!empty($backToBatchId))
                <a href="{{ route('admin.batches.show', $backToBatchId) }}" class="btn btn-outline-secondary btn-sm shadow-none">
                    <i class="ti ti-arrow-left me-1"></i> Back to Batch
                </a>
            @else
                <a href="{{ route('admin.extra_hours.index') }}" class="btn btn-outline-secondary btn-sm shadow-none">
                    <i class="ti ti-arrow-left me-1"></i> Back to Extra Hours
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <div class="fw-bold mb-1"><i class="ti ti-alert-circle me-1"></i> Please correct the following errors:</div>
            <ul class="mb-0 ps-3 fs-12">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Context Card: Student, Subject & Assigned Teacher (Strict Read-Only) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <!-- Student Info -->
                <div class="col-lg-4 border-end-lg pe-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 fs-11 fw-semibold">
                            Student Profile
                        </span>
                        <span class="badge bg-white text-dark border font-monospace fs-11">
                            {{ $student->enrollment_number }}
                        </span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $student->student_name }}</h5>
                    <div class="text-muted fs-12 mb-2">
                        <span><i class="ti ti-book me-1 text-primary"></i>{{ $tuitionSubject->curriculum }}</span> • 
                        <span>{{ $tuitionSubject->grade }}</span>
                    </div>
                    <div class="fs-12 text-muted">
                        <i class="ti ti-world me-1 text-secondary"></i>Timezone: <strong class="text-dark">{{ $student->timezone ?? 'Asia/Kolkata' }}</strong>
                    </div>
                </div>

                <!-- Subject & Mode -->
                <div class="col-lg-4 border-end-lg pe-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 fs-11 fw-semibold">
                            Enrolled Subject
                        </span>
                        @if($assignedBatch)
                            <span class="badge bg-primary-subtle text-primary border px-2 py-0.5 fs-11">
                                <i class="ti ti-stack-2 me-1"></i>{{ $assignedBatch->batch_name }}
                            </span>
                        @else
                            <span class="badge bg-purple-subtle text-purple border px-2 py-0.5 fs-11" style="background-color: #f4f3ff; color: #5925dc;">
                                <i class="ti ti-user me-1"></i>1-on-1 Tuition
                            </span>
                        @endif
                    </div>
                    <h5 class="fw-bold text-primary mb-1">{{ $tuitionSubject->subjects }}</h5>
                    <div class="fs-12 text-muted mb-1">
                        <i class="ti ti-calendar-event me-1 text-primary"></i> Joined / Start Date:
                        <strong class="text-dark">{{ $tuitionSubject->joined_date ? $tuitionSubject->joined_date->format('d M Y') : ($tuitionSubject->created_at ? $tuitionSubject->created_at->format('d M Y') : 'N/A') }}</strong>
                    </div>
                    <div class="fs-12 text-muted mb-1">
                        <i class="ti ti-clock me-1 text-primary"></i> Regular Schedule:
                    </div>
                    @if(!empty($regularSchedules) && is_array($regularSchedules))
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            @foreach($regularSchedules as $sch)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11">
                                    <i class="ti ti-calendar me-0.5"></i>{{ $sch['day'] ?? '' }} ({{ $sch['time_slot'] ?? '' }})
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="badge bg-light text-dark border fs-11 fw-normal text-wrap">
                            {{ $assignedBatch ? $assignedBatch->formatted_schedule : $tuitionSubject->formatted_schedule }}
                        </div>
                    @endif
                </div>

                <!-- Assigned Teacher (Strict Read-Only) -->
                <div class="col-lg-4 ps-lg-4">
                    
                    @if($faculty)
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-md bg-light text-primary rounded-circle border d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; font-size: 16px;">
                                {{ strtoupper(substr($faculty->user->name ?? 'T', 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0 fs-14">{{ $faculty->user->name }}</h6>
                                <div class="text-muted fs-11 font-monospace mb-1">Code: {{ $faculty->faculty_code ?? '-' }}</div>
                                <div class="text-muted fs-11"><i class="ti ti-certificate me-1 text-primary"></i>{{ $faculty->qualification ?? 'Qualified Faculty' }}</div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning py-2 px-3 fs-12 mb-0">
                            <i class="ti ti-alert-triangle me-1"></i> No teacher is assigned to this course.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
    </div>

    <!-- Live Weekly Schedule & Time Selection Section (Identical to Convert to Tuition) -->
    <div class="card border-0 shadow-sm mb-4" id="schedule_section">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h6 class="fw-bold text-dark mb-1 d-flex align-items-center">
                    <i class="ti ti-calendar-time me-2 text-primary fs-18"></i> Staff Weekly Availability & 1-Hour Extra Session Picker
                </h6>
                <p class="text-muted fs-12 mb-0">
                    Select the class timing for this student. Click any green <strong>Available slot</strong> to allocate. Unavailable and occupied slots cannot be allocated.
                </p>
                @if(!empty($student->preferred_time))
                    <div class="mt-1 d-inline-flex align-items-center bg-light border border-success-subtle px-2 py-1 rounded fs-12 text-dark">
                        <i class="ti ti-clock-check text-success me-1 fs-14"></i>
                        <strong class="text-success me-1">Student Available Time:</strong> {{ $student->preferred_time }}
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1.5 py-1 px-2.5 fs-12 open-student-schedule-modal" data-bs-toggle="modal" data-bs-target="#studentScheduleModal">
                    <i class="ti ti-calendar-user fs-15"></i> View Student Availability
                </button>
            </div>
        </div>

        <div class="card-body p-4">
            <!-- Schedule Legend Matching Convert Page -->
            <div class="d-flex align-items-center gap-3 fs-12 flex-wrap mb-3 p-2 bg-light-subtle rounded border">
                <span class="d-inline-flex align-items-center">
                    <span class="badge p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px; background-color: #0284c7;"></span>
                    <span class="fw-semibold" style="color: #0369a1;">Existing Regular Class</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-primary p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-primary fw-semibold">Batch Occupied</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-warning-emphasis fw-semibold">1-on-1 Occupied</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-danger fw-semibold">Overlap / Student Clash (Blocked)</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-success-subtle border border-success p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-success fw-semibold">Tutor Available</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-secondary p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px; opacity: 0.6;"></span>
                    <span class="text-muted">Tutor Unavailable</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px; background-color: #8b5cf6;"></span>
                    <span class="fw-bold" style="color: #6d28d9;">⚡ Extra Hour Booked</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-success fw-bold">Selected Extra Hour</span>
                </span>
            </div>

            <!-- Selected Slots Summary Bar -->
            <div class="p-3 bg-light rounded-3 border mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="fw-bold text-dark fs-13">
                        <i class="ti ti-checks me-1 text-success"></i> Allocated Extra Hour Slots:
                    </span>
                    <div id="selected_chips_container" class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="text-muted fs-12 fst-italic no-slot-hint">No slot selected yet. Click green Available cells on the calendar below or use Quick Add.</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-white text-dark border fs-12 px-2.5 py-1 fw-bold">
                        Total: <span id="selected_hours_count">0</span> hr(s)
                    </span>
                    <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2 fs-11" onclick="clearAllSelectedSlots()">
                        <i class="ti ti-trash me-0.5"></i> Clear All
                    </button>
                </div>
            </div>

            <!-- Quick Day & Hour Slot Toolbar -->
            <div class="row g-2 align-items-center mb-3 p-2 bg-light-subtle rounded border">
                <div class="col-auto">
                    <span class="fs-12 fw-semibold text-secondary"><i class="ti ti-plus me-1"></i>Quick Add Slot:</span>
                </div>
                <div class="col-md-3 col-6">
                    <select class="form-select form-select-sm fs-12" id="quick_day">
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $d)
                            <option value="{{ $d }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-6">
                    <select class="form-select form-select-sm fs-12" id="quick_slot">
                        @foreach($commonHours as $slot)
                            <option value="{{ $slot }}">{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-primary py-1 px-2 fs-12 fw-semibold" onclick="handleQuickSelect()">
                        <i class="ti ti-plus me-1"></i> Add Slot
                    </button>
                </div>
                <div class="col-auto text-muted fs-11">
                    (Clicking green Available cells on the timetable also selects them directly)
                </div>
            </div>

            <!-- Interactive Weekly Schedule Table (Monday - Sunday) -->
            <div class="calendar-wrapper border rounded-3 overflow-hidden position-relative bg-white shadow-xs">
                <!-- Loading Overlay -->
                <div class="calendar-loading-overlay position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center d-none" 
                     id="loading_overlay" style="z-index: 5;">
                    <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                    <span class="fs-12 fw-semibold text-dark">Checking staff occupied slots & student commitments...</span>
                </div>

                <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                    <table class="table table-bordered table-sm mb-0 align-middle calendar-table text-center" id="calendar_table">
                        <thead class="table-light sticky-top" style="z-index: 2;">
                            <tr class="fs-11 text-uppercase text-secondary">
                                <th class="py-2 px-2" style="width: 120px; min-width: 120px;">
                                    <i class="ti ti-clock me-1"></i>Time (1 Hr)
                                </th>
                                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                    <th class="py-2 px-2" style="min-width: 110px;">{{ $dayName }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($commonHours as $slot)
                                <tr>
                                    <td class="table-light fw-bold fs-11 text-secondary py-1 text-nowrap">
                                        {{ $slot }}
                                    </td>
                                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                        @php
                                            $isRegularClass = false;
                                            if (!empty($regularSchedules) && is_array($regularSchedules)) {
                                                foreach ($regularSchedules as $rs) {
                                                    if (($rs['day'] ?? '') === $dayName && \App\Models\Batch::slotsOverlap($slot, $rs['time_slot'] ?? '')) {
                                                        $isRegularClass = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        @endphp
                                        <td class="calendar-cell p-1 {{ $isRegularClass ? 'cell-regular-tuition' : '' }}" 
                                            data-day="{{ $dayName }}" 
                                            data-slot="{{ $slot }}">
                                            @if($isRegularClass)
                                                <div class="slot-box rounded p-1 text-center slot-regular-tuition cursor-not-allowed"
                                                     title="Existing Regular Class for {{ $tuitionSubject->subjects }} ({{ $dayName }} {{ $slot }})">
                                                    <span class="slot-text text-primary fw-bold"><i class="ti ti-school me-0.5"></i> Regular</span>
                                                    <span class="fs-9 d-block text-truncate fw-semibold text-primary" style="max-width: 95px;">{{ $tuitionSubject->subjects }}</span>
                                                </div>
                                            @else
                                                <div class="slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-available"
                                                     onclick="toggleSlot('{{ $dayName }}', '{{ $slot }}')">
                                                    <span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>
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
    </div>

    <!-- Scheduling Options & Assignment Form Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="ti ti-settings-2 text-primary fs-18"></i>
                <span>Extra Hours Scheduling Frequency</span>
            </h5>
            <small class="text-muted">Choose whether to schedule selected extra hours for once (single/one-off) or repeat weekly until tuition is completed.</small>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.extra_hours.store', $tuitionSubject->id) }}" method="POST" id="extraHoursForm">
                @csrf
                @if(!empty($backToBatchId))
                    <input type="hidden" name="batch_id" value="{{ $backToBatchId }}">
                @endif

                <!-- Dynamic hidden inputs for all selected slots populated by JS -->
                <div id="hidden_schedules_inputs"></div>

                <!-- Option Selection Cards (For Once vs Repeat in Each Week) -->
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark fs-13 mb-2">Assignment Mode:</label>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border p-3 h-100 cursor-pointer option-card border-primary bg-primary-subtle bg-opacity-10" id="card_option_once" onclick="setAssignmentMode('once')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="assignment_type" id="type_once" value="once" checked onchange="handleModeChange()">
                                    <label class="form-check-label fw-bold text-dark fs-14 cursor-pointer" for="type_once">
                                        <i class="ti ti-calendar-event text-primary me-1"></i> For Once (Single Session / One-Off)
                                    </label>
                                </div>
                                <p class="text-muted fs-12 mb-0 mt-2 ps-4">
                                    Schedules selected 1-hour slot(s) for their upcoming date(s). Perfect for extra doubt sessions or make-up work. Supports multiple 1-hour sessions on the same day (e.g. morning & evening).
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border p-3 h-100 cursor-pointer option-card" id="card_option_recurring" onclick="setAssignmentMode('recurring')">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="assignment_type" id="type_recurring" value="recurring" onchange="handleModeChange()">
                                    <label class="form-check-label fw-bold text-dark fs-14 cursor-pointer" for="type_recurring">
                                        <i class="ti ti-repeat text-success me-1"></i> Repeat in Each Week (Recurring Extra Hours)
                                    </label>
                                </div>
                                <p class="text-muted fs-12 mb-0 mt-2 ps-4">
                                    Adds the selected slot(s) as recurring weekly classes that continue every week until this tuition is completed (e.g. adding 2 extra days to an existing 2-day schedule to total 4 days/week).
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Optional Notes -->
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">
                        Reason / Topic Notes <small class="text-muted fw-normal">(Optional)</small>
                    </label>
                    <input type="text" name="notes" id="input_notes" class="form-control form-control-sm" placeholder="e.g. Extra revision for board exam, solving numerical questions..." value="{{ old('notes') }}">
                </div>

                <!-- Live Summary Banner -->
                <div class="alert alert-info py-2.5 px-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ti ti-info-circle fs-20 text-info"></i>
                        <div>
                            <span class="fw-bold text-dark fs-13">Assignment Summary:</span>
                            <span class="fs-13 text-dark ms-1" id="live_summary_text">Please select one or more available green slots on the timetable above.</span>
                        </div>
                    </div>
                    <span class="badge bg-primary px-2.5 py-1 fs-12 fw-bold" id="live_total_badge">Total: 0 Extra Hours</span>
                </div>

                <!-- Submit Button -->
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ !empty($backToBatchId) ? route('admin.batches.show', $backToBatchId) : route('admin.extra_hours.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3 py-1.5 shadow-sm" id="btn_submit_extra_hours">
                        <i class="ti ti-check me-1"></i> Confirm & Assign Extra Hours
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Student Availability & Committed Schedule Modal -->
<div class="modal fade" id="studentScheduleModal" tabindex="-1" aria-labelledby="studentScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="modal-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="ti ti-calendar-user fs-22"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16" id="studentScheduleModalLabel">
                            Student Availability & Committed Class Schedule
                        </h5>
                        <p class="text-muted fs-12 mb-0 mt-0.5">
                            Weekly breakdown of classes already committed by <strong>{{ $student->student_name }}</strong> to prevent overlapping.
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold">
                        {{ $student->enrollment_number ?? 'Student' }}
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-4 position-relative">
                <!-- Loading Overlay for Modal -->
                <div id="student_modal_loading" class="position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center d-none" style="z-index: 10;">
                    <div class="text-center">
                        <div class="spinner-border text-primary spinner-border-sm mb-2" role="status"></div>
                        <div class="fs-12 fw-semibold text-dark">Checking student's committed schedule...</div>
                    </div>
                </div>

                <!-- Student Academic & Timezone Bar -->
                <div class="card bg-light border-0 mb-3">
                    <div class="card-body p-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4 border-end-md">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="avatar avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-14" style="width: 36px; height: 36px;">
                                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-14" id="modal_student_name">{{ $student->student_name }}</div>
                                        <small class="text-muted fs-11" id="modal_student_id_text">
                                            Enrollment #{{ $student->enrollment_number }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 border-end-md">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Target Curriculum & Grade</small>
                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                    <span class="badge bg-white text-dark border fs-11 fw-semibold">{{ $tuitionSubject->curriculum }}</span>
                                    <span class="badge bg-white text-primary border fs-11 fw-semibold">{{ $tuitionSubject->grade }}</span>
                                    <span class="badge bg-white text-secondary border fs-11">{{ $assignedBatch ? 'Batch Class' : '1-on-1 Tuition' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Timezone & Preferred Hours</small>
                                <div class="fs-12 text-dark fw-semibold text-truncate">
                                    <i class="ti ti-world text-primary me-1"></i> <span id="modal_student_timezone">{{ $student->timezone ?? 'IST (GMT+5:30)' }}</span>
                                </div>
                                @if(!empty($student->preferred_time))
                                    <div class="fs-12 text-success fw-bold text-truncate mt-0.5">
                                        <i class="ti ti-clock-check me-1"></i> Pref: {{ $student->preferred_time }}
                                    </div>
                                @else
                                    <div class="fs-11 text-muted mt-0.5 fst-italic">
                                        No specific study time window specified
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metrics Summary Row -->
                <div class="row g-2 mb-3 text-center">
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 bg-light rounded-3 border">
                            <div class="fs-18 fw-bold text-dark" id="modal_stat_total_hours">0</div>
                            <small class="text-muted fs-11 text-uppercase fw-semibold">Committed Hrs/Wk</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 bg-primary-subtle rounded-3 border border-primary-subtle">
                            <div class="fs-18 fw-bold text-primary" id="modal_stat_batch_hours">0</div>
                            <small class="text-primary fs-11 text-uppercase fw-semibold">Batch Class Hrs</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 bg-warning-subtle rounded-3 border border-warning-subtle">
                            <div class="fs-18 fw-bold text-warning-emphasis" id="modal_stat_one_hours">0</div>
                            <small class="text-warning-emphasis fs-11 text-uppercase fw-semibold">1-on-1 Tuition Hrs</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 bg-success-subtle rounded-3 border border-success-subtle">
                            <div class="fs-18 fw-bold text-success" id="modal_stat_free_hours">{{ count($commonHours) * 7 }}</div>
                            <small class="text-success fs-11 text-uppercase fw-semibold">Open / Free Hrs</small>
                        </div>
                    </div>
                </div>

                <!-- Weekly Timetable Card -->
                <div class="card border rounded-3 overflow-hidden shadow-xs mb-3">
                    <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <span class="fw-bold text-dark fs-13 d-flex align-items-center">
                            <i class="ti ti-calendar me-1.5 text-primary"></i> Master Weekly Commitment Matrix (Monday &ndash; Sunday)
                        </span>
                        <!-- Modal Legend -->
                        <div class="d-flex align-items-center gap-2.5 fs-11 flex-wrap">
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-primary p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-primary fw-semibold">Batch Class</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-warning p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-secondary fw-semibold">1-on-1 Class</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-success-subtle border border-success p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-success fw-semibold">Available / Free</span>
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-bordered table-sm mb-0 align-middle text-center fs-11" id="modal_student_schedule_table">
                            <thead class="table-light sticky-top z-1">
                                <tr class="text-uppercase text-secondary">
                                    <th class="py-2 px-2" style="width: 120px; min-width: 120px;">
                                        <i class="ti ti-clock me-1"></i>Hour Slot
                                    </th>
                                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                        <th class="py-2 px-2" style="min-width: 110px;">{{ $dayName }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commonHours as $slot)
                                    <tr>
                                        <td class="table-light fw-bold text-secondary py-1 text-nowrap fs-11">
                                            {{ $slot }}
                                        </td>
                                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                            <td class="p-1 modal-student-cell" data-day="{{ $dayName }}" data-slot="{{ $slot }}">
                                                <div class="modal-slot-box rounded p-1 text-center bg-light text-muted border border-dashed">
                                                    <span class="text-success fw-semibold"><i class="ti ti-check fs-10"></i> Free</span>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Active Enrolled Courses / Batches List -->
                <div class="card border rounded-3 overflow-hidden shadow-xs">
                    <div class="card-header bg-white py-2 px-3 border-bottom d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark fs-12 d-flex align-items-center">
                            <i class="ti ti-school me-1.5 text-primary"></i> Active Committed Subjects & Batches for {{ $student->student_name }}
                        </span>
                        <span class="badge bg-light text-secondary border fs-11" id="modal_courses_count_badge">0 Active</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0 align-middle fs-12">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Subject</th>
                                        <th>Mode</th>
                                        <th>Batch / Tutor</th>
                                        <th>Weekly Schedule</th>
                                        <th>Hourly Fee</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="modal_student_courses_tbody">
                                    <tr>
                                        <td colspan="6" class="text-center py-3 text-muted">
                                            <div class="spinner-border text-primary spinner-border-sm me-1" role="status"></div> Loading courses...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between">
                <div class="text-muted fs-11">
                    <i class="ti ti-bulb text-warning me-1"></i> <strong>Pro-Tip:</strong> Slots marked in blue (Batch) or yellow (1-on-1) cannot be allocated to prevent student overlap.
                </div>
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-semibold" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const facultyId = {{ $faculty ? $faculty->id : 'null' }};
const tuitionSubjectId = {{ $tuitionSubject->id }};
const regularSchedules = {!! json_encode($regularSchedules ?? []) !!};

// Multi-Slot Selection State
const state = {
    selectedSlots: [], // [ { day: 'Monday', time_slot: '09:00 - 10:00' }, ... ]
    availableSlots: [],
    occupiedMap: {},
    overlapMap: {}
};

let facultyScheduleCache = null;
let studentScheduleData = null;

// Time helpers for overlap calculation matching convert.blade.php
function parseSlotMinutes(slot) {
    if (!slot) return null;
    const parts = slot.split('-');
    if (parts.length < 2) return null;
    const clean = s => s.replace(/[^0-9:]/g, '').trim();
    const startParts = clean(parts[0]).split(':');
    const endParts = clean(parts[1]).split(':');
    if (startParts.length < 2 || endParts.length < 2) return null;
    let startMin = parseInt(startParts[0], 10) * 60 + parseInt(startParts[1], 10);
    let endMin = parseInt(endParts[0], 10) * 60 + parseInt(endParts[1], 10);
    if (endMin <= startMin) endMin += 1440;
    return { start: startMin, end: endMin };
}

function checkSlotsOverlap(slotA, slotB) {
    const a = parseSlotMinutes(slotA);
    const b = parseSlotMinutes(slotB);
    if (!a || !b) return slotA.trim() === slotB.trim();
    return (a.start < b.end) && (a.end > b.start);
}

function isRegularClassSlot(day, slot) {
    if (!Array.isArray(regularSchedules)) return false;
    return regularSchedules.some(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
}

function getStudentClash(day, slot) {
    if (!studentScheduleData) return null;
    const key = day + '_' + slot;
    if (studentScheduleData.committed_map && studentScheduleData.committed_map[key]) {
        return studentScheduleData.committed_map[key];
    }
    if (studentScheduleData.overlap_map && studentScheduleData.overlap_map[key]) {
        return studentScheduleData.overlap_map[key];
    }
    if (Array.isArray(studentScheduleData.committed_list)) {
        const match = studentScheduleData.committed_list.find(c => c.day === day && checkSlotsOverlap(c.time_slot, slot));
        if (match) return match;
    }
    return null;
}

function getStudentClashDetails(studentClash) {
    if (!studentClash) return { title: 'Class', slot: '' };
    const conf = studentClash.conflicting_with || studentClash;
    const title = conf.subject || conf.title || conf.batch_name || 'Class';
    const slot = conf.time_slot || studentClash.time_slot || '';
    return { title, slot };
}

// 1. Assignment Frequency & Mode Handling
function setAssignmentMode(mode) {
    const radio = document.getElementById('type_' + mode);
    if (radio) radio.checked = true;
    handleModeChange();
}

function handleModeChange() {
    const isOnce = document.getElementById('type_once') ? document.getElementById('type_once').checked : true;
    const onceCard = document.getElementById('card_option_once');
    const recurCard = document.getElementById('card_option_recurring');

    if (onceCard && recurCard) {
        if (isOnce) {
            onceCard.classList.add('border-primary', 'bg-primary-subtle', 'bg-opacity-10');
            recurCard.classList.remove('border-primary', 'bg-primary-subtle', 'bg-opacity-10');
        } else {
            recurCard.classList.add('border-primary', 'bg-primary-subtle', 'bg-opacity-10');
            onceCard.classList.remove('border-primary', 'bg-primary-subtle', 'bg-opacity-10');
        }
    }
    updateLiveSummary();
}

// 2. Multi-Slot Selection Logic (supports multiple 1-hr sessions on same day & across days)
function toggleSlot(day, slot) {
    // 1. Regular tuition slot check
    if (isRegularClassSlot(day, slot)) {
        alert(`⚠️ Cannot select ${day} (${slot}): This slot is an existing regular class for this tuition subject.`);
        return;
    }

    // 2. Strict Student Clash check (strictly blocked from assignment)
    const studentClash = getStudentClash(day, slot);
    if (studentClash) {
        const details = getStudentClashDetails(studentClash);
        const stName = (studentScheduleData && studentScheduleData.student && studentScheduleData.student.name) ? studentScheduleData.student.name : 'The student';
        alert(`⚠️ Cannot select ${day} (${slot}): Student Clash!\n\n${stName} already has a committed class ('${details.title}' at ${details.slot || slot}). Extra hours cannot be assigned to conflicting student slots.`);
        return;
    }

    const cell = document.querySelector(`.calendar-cell[data-day="${day}"][data-slot="${slot}"]`);
    const box = cell ? cell.querySelector('.slot-box') : null;

    // 3. Check if occupied or unavailable for teacher
    if (box) {
        if (box.classList.contains('slot-occupied-batch')) {
            alert(`⚠️ Cannot select ${day} (${slot}): Teacher already teaches a Batch at this time.`);
            return;
        }
        if (box.classList.contains('slot-occupied-tuition')) {
            alert(`⚠️ Cannot select ${day} (${slot}): Teacher already has a 1-on-1 class at this time.`);
            return;
        }
        if (box.classList.contains('slot-occupied-overlap')) {
            alert(`⚠️ Cannot select ${day} (${slot}): This slot overlaps with teacher's scheduled class.`);
            return;
        }
        if (box.classList.contains('slot-faculty-unavailable') && !box.classList.contains('slot-selected')) {
            alert(`⚠️ Cannot select ${day} (${slot}): Teacher has marked this slot as Unavailable in their working hours.`);
            return;
        }
    }

    const isAlreadySelected = state.selectedSlots.some(s => s.day === day && s.time_slot === slot);

    if (!isAlreadySelected) {
        // Check mutual overlap conflict against currently selected slots on this day
        const conflictWithSelected = state.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
        if (conflictWithSelected) {
            alert(`⚠️ Cannot select ${day} (${slot}): It overlaps with your already selected slot on ${day} (${conflictWithSelected.time_slot}). Each extra session must be non-overlapping.`);
            return;
        }

        state.selectedSlots.push({ day: day, time_slot: slot });
    } else {
        // Toggle Off
        state.selectedSlots = state.selectedSlots.filter(s => !(s.day === day && s.time_slot === slot));
    }

    syncCalendarSelectionState();
    renderSelectedSlots();
}

function removeSlot(day, slot) {
    state.selectedSlots = state.selectedSlots.filter(s => !(s.day === day && s.time_slot === slot));
    syncCalendarSelectionState();
    renderSelectedSlots();
}

function clearAllSelectedSlots() {
    state.selectedSlots = [];
    syncCalendarSelectionState();
    renderSelectedSlots();
}

function handleQuickSelect() {
    const day = document.getElementById('quick_day').value;
    const slot = document.getElementById('quick_slot').value;
    toggleSlot(day, slot);
}

// 3. Sync Calendar Selection State (Selected, Overlap Conflict, Available)
function syncCalendarSelectionState() {
    const table = document.getElementById('calendar_table');
    if (!table) return;

    // Purge any selected slots that might clash with loaded student schedule
    if (studentScheduleData && state.selectedSlots.length > 0) {
        const initialLen = state.selectedSlots.length;
        state.selectedSlots = state.selectedSlots.filter(s => !getStudentClash(s.day, s.time_slot));
        if (state.selectedSlots.length !== initialLen) {
            renderSelectedSlots();
        }
    }

    const cells = table.querySelectorAll('.calendar-cell');
    cells.forEach(cell => {
        const day = cell.getAttribute('data-day');
        const slot = cell.getAttribute('data-slot');
        const key = day + '_' + slot;
        const box = cell.querySelector('.slot-box');
        if (!box) return;

        // Skip existing regular tuition classes
        if (isRegularClassSlot(day, slot)) {
            box.className = 'slot-box rounded p-1 text-center slot-regular-tuition cursor-not-allowed';
            box.title = `Existing Regular Class: ${day} (${slot})`;
            box.innerHTML = `<span class="slot-text text-primary fw-bold"><i class="ti ti-school me-0.5"></i> Regular</span>` +
                `<span class="fs-9 d-block text-truncate fw-semibold text-primary" style="max-width: 95px;">{{ $tuitionSubject->subjects }}</span>`;
            return;
        }

        // If occupied by teacher class or demo clash, preserve occupied style
        const occupied = (state.occupiedMap || {})[key];
        const overlap = (state.overlapMap || {})[key];
        if (occupied || overlap) {
            return;
        }

        // Student Clash / Overlap Check (Strictly blocked from selection - matching reference)
        const studentClash = getStudentClash(day, slot);
        if (studentClash) {
            const details = getStudentClashDetails(studentClash);
            const clashTime = details.slot || slot;
            const clashTitle = details.title || 'Student Class';
            box.className = 'slot-box rounded p-1 text-center cursor-not-allowed transition-all slot-student-clash';
            box.title = `Student Clash: Collides with student's ${clashTitle} (${clashTime})`;
            box.innerHTML = `<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span>` +
                `<span class="fs-9 d-block text-danger-emphasis text-truncate" style="max-width: 95px;">Conflicts (${clashTime})</span>`;
            return;
        }

        const isSelected = state.selectedSlots.some(s => s.day === day && s.time_slot === slot);
        if (isSelected) {
            box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-selected';
            box.title = `Selected: Click to remove ${day} (${slot})`;
            box.innerHTML = `<span class="slot-text text-white fw-bold"><i class="ti ti-check me-0.5"></i> Selected</span>` +
                `<span class="fs-9 text-white opacity-75">Click to remove</span>`;
        } else {
            // Check if this unselected slot overlaps with ANY currently selected slot on this day
            const conflictWithSelected = state.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflictWithSelected) {
                box.className = 'slot-box rounded p-1 text-center cursor-not-allowed transition-all slot-selected-overlap';
                box.title = `Overlap Conflict: Collides with selected ${day} (${conflictWithSelected.time_slot})`;
                box.innerHTML = `<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span>` +
                    `<span class="fs-9 d-block text-danger-emphasis text-truncate" style="max-width: 95px;">Conflicts (${conflictWithSelected.time_slot})</span>`;
            } else {
                const isAvail = (state.availableSlots || []).includes(key);
                if (isAvail) {
                    box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-available';
                    box.title = `Tutor Available: Click to allocate ${day} (${slot})`;
                    box.innerHTML = `<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>`;
                } else {
                    box.className = 'slot-box rounded p-1 text-center cursor-not-allowed transition-all slot-faculty-unavailable';
                    box.title = `Tutor Unavailable: ${day} (${slot}) - Cannot be allocated`;
                    box.innerHTML = `<span class="slot-text text-muted"><i class="ti ti-ban me-0.5"></i> Unavailable</span>`;
                }
            }
        }
    });
}

// 4. Render Selected Slots Chips & Hidden Form Inputs
function renderSelectedSlots() {
    const chipsContainer = document.getElementById('selected_chips_container');
    const hoursCountSpan = document.getElementById('selected_hours_count');
    const hiddenInputsContainer = document.getElementById('hidden_schedules_inputs');

    if (!chipsContainer || !hoursCountSpan || !hiddenInputsContainer) return;

    hoursCountSpan.textContent = state.selectedSlots.length;
    hiddenInputsContainer.innerHTML = '';

    if (state.selectedSlots.length === 0) {
        chipsContainer.innerHTML = '<span class="text-muted fs-12 fst-italic no-slot-hint">No slot selected yet. Click green Available cells on the calendar below or use Quick Add.</span>';
    } else {
        let chipsHtml = '';
        state.selectedSlots.forEach((s, idx) => {
            chipsHtml += `
                <div class="badge bg-success text-white px-2.5 py-1.5 fs-12 d-inline-flex align-items-center gap-1.5 shadow-xs rounded-pill">
                    <i class="ti ti-calendar-time fs-14"></i>
                    <span><strong>${s.day}</strong> (${s.time_slot})</span>
                    <button type="button" class="btn-close btn-close-white p-0 ms-1" style="font-size: 8px;" onclick="removeSlot('${s.day}', '${s.time_slot}')" title="Remove"></button>
                </div>
            `;

            // Hidden inputs for form submission
            const dayInput = document.createElement('input');
            dayInput.type = 'hidden';
            dayInput.name = `schedules[${idx}][day]`;
            dayInput.value = s.day;

            const slotInput = document.createElement('input');
            slotInput.type = 'hidden';
            slotInput.name = `schedules[${idx}][time_slot]`;
            slotInput.value = s.time_slot;

            hiddenInputsContainer.appendChild(dayInput);
            hiddenInputsContainer.appendChild(slotInput);
        });
        chipsContainer.innerHTML = chipsHtml;
    }

    updateLiveSummary();
}

// 5. Update Live Summary Banner
function updateLiveSummary() {
    const isOnce = document.getElementById('type_once') ? document.getElementById('type_once').checked : true;
    const summaryTextEl = document.getElementById('live_summary_text');
    const badgeEl = document.getElementById('live_total_badge');
    if (!summaryTextEl || !badgeEl) return;

    const count = state.selectedSlots.length;

    if (count === 0) {
        summaryTextEl.textContent = 'Please select one or more available green slots on the timetable above.';
        badgeEl.textContent = 'Total: 0 Extra Hours';
        return;
    }

    const slotNames = state.selectedSlots.map(s => `${s.day} (${s.time_slot})`).join(', ');

    if (isOnce) {
        summaryTextEl.innerHTML = `<strong>${count} one-off extra session(s)</strong> will be scheduled on their next upcoming date(s): <span class="text-primary fw-semibold">${slotNames}</span>.`;
        badgeEl.textContent = `Total: ${count} Extra Hour(s)`;
    } else {
        summaryTextEl.innerHTML = `<strong>Recurring weekly extra hours:</strong> Every <span class="text-success fw-semibold">${slotNames}</span> will repeat each week continuously until this tuition is completed.`;
        badgeEl.textContent = `Total: ${count} Extra Hr(s)/Week`;
    }
}

// 6. Fetch and apply Faculty Schedule
function loadFacultySchedule() {
    if (!facultyId) return;
    const overlay = document.getElementById('loading_overlay');
    if (overlay) overlay.classList.remove('d-none');

    fetch('{{ url('api/faculty') }}/' + facultyId + '/schedule?exclude_tuition_id=' + tuitionSubjectId)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                facultyScheduleCache = data;
                state.occupiedMap = data.occupied_map || {};
                state.overlapMap = data.overlap_map || {};
                state.availableSlots = Array.isArray(data.available_slots) ? data.available_slots : [];
                applyFacultySchedule(data);
                if (studentScheduleData) {
                    decorateScheduleCalendar(studentScheduleData);
                }
            } else {
                console.error('Failed to load faculty schedule:', data.message);
            }
        })
        .catch(err => {
            console.error('Network error loading faculty schedule:', err);
        })
        .finally(() => {
            if (overlay) overlay.classList.add('d-none');
        });
}

function applyFacultySchedule(data) {
    const occMap = data.occupied_map || {};
    const overlapMap = data.overlap_map || {};

    const table = document.getElementById('calendar_table');
    if (!table) return;

    const cells = table.querySelectorAll('.calendar-cell');
    cells.forEach(cell => {
        const day = cell.getAttribute('data-day');
        const slot = cell.getAttribute('data-slot');
        const key = day + '_' + slot;
        const box = cell.querySelector('.slot-box');
        if (!box) return;

        // Skip regular tuition classes
        if (isRegularClassSlot(day, slot)) {
            box.className = 'slot-box rounded p-1 text-center slot-regular-tuition cursor-not-allowed';
            box.title = `Existing Regular Class: ${day} (${slot})`;
            box.innerHTML = `<span class="slot-text text-primary fw-bold"><i class="ti ti-school me-0.5"></i> Regular</span>` +
                `<span class="fs-9 d-block text-truncate fw-semibold text-primary" style="max-width: 95px;">{{ $tuitionSubject->subjects }}</span>`;
            return;
        }

        const occupied = occMap[key];
        const overlap = overlapMap[key];

        if (occupied) {
            box.className = 'slot-box rounded p-1 text-center cursor-not-allowed transition-all';
            if (occupied.type === 'batch') {
                box.classList.add('slot-occupied-batch');
                box.title = 'Occupied: ' + occupied.title + ' (' + (occupied.code || 'Batch') + ')';
                box.innerHTML = '<span class="slot-text text-primary"><i class="ti ti-users me-1"></i>Batch</span>' +
                    '<span class="fs-9 d-block text-truncate fw-semibold" style="max-width: 95px; color: #1d4ed8;">' + (occupied.subject || occupied.title) + '</span>';
            } else {
                box.classList.add('slot-occupied-tuition');
                box.title = 'Occupied: ' + occupied.title + ' (' + occupied.subject + ')';
                box.innerHTML = '<span class="slot-text"><i class="ti ti-user me-1"></i>1-on-1</span>' +
                    '<span class="fs-9 d-block text-truncate" style="max-width: 95px;">' + (occupied.student_name || 'Tuition') + '</span>';
            }
        } else if (overlap) {
            box.className = 'slot-box rounded p-1 text-center cursor-not-allowed transition-all slot-occupied-overlap';
            box.title = 'Cannot Allocate: ' + (overlap.message || 'Overlaps with tutor class');
            box.innerHTML = '<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span>' +
                '<span class="fs-9 d-block text-truncate text-danger-emphasis" style="max-width: 95px;">' + (overlap.conflicting_with ? (overlap.conflicting_with.title || overlap.conflicting_with.subject || 'Conflict') : 'Conflict') + '</span>';
        }
    });

    syncCalendarSelectionState();
    renderSelectedSlots();
}

// 7. Fetch and render Student Schedule Modal & clash indicators
function loadStudentSchedule(silent = true) {
    const loadingOverlay = document.getElementById('student_modal_loading');
    if (!silent && loadingOverlay) loadingOverlay.classList.remove('d-none');

    fetch('{{ route("api.tuition.student.schedule", $tuitionSubject->id) }}')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                studentScheduleData = data;
                renderStudentScheduleModal(data);
                decorateScheduleCalendar(data);
            } else {
                console.error('Failed to load student schedule:', data.message);
            }
        })
        .catch(err => {
            console.error('Network error loading student schedule:', err);
        })
        .finally(() => {
            if (loadingOverlay) loadingOverlay.classList.add('d-none');
        });
}

function decorateScheduleCalendar(data) {
    if (!data) return;
    syncCalendarSelectionState();
}

function escapeHtml(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderStudentScheduleModal(data) {
    if (!data || !data.student) return;

    const statTotal = document.getElementById('modal_stat_total_hours');
    const statBatch = document.getElementById('modal_stat_batch_hours');
    const statOne = document.getElementById('modal_stat_one_hours');
    const statFree = document.getElementById('modal_stat_free_hours');

    const totalCommonSlots = {{ count($commonHours) * 7 }};
    const committedCount = data.student.total_hours || 0;

    if (statTotal) statTotal.textContent = committedCount;
    if (statBatch) statBatch.textContent = data.student.batch_hours || 0;
    if (statOne) statOne.textContent = data.student.one_to_one_hours || 0;
    if (statFree) statFree.textContent = Math.max(0, totalCommonSlots - committedCount);

    const table = document.getElementById('modal_student_schedule_table');
    if (table) {
        const cells = table.querySelectorAll('.modal-student-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const key = day + '_' + slot;
            const committed = (data.committed_map || {})[key];
            const overlap = (data.overlap_map || {})[key];

            if (committed) {
                const isBatch = committed.type === 'batch';
                const titleVal = escapeHtml(committed.subject || committed.title);
                const facVal = escapeHtml(committed.faculty_name || 'Tutor');
                cell.innerHTML = '<div class="modal-slot-box rounded p-1 text-center ' + 
                    (isBatch ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle') + '">' +
                    '<span class="badge ' + (isBatch ? 'bg-primary text-white' : 'bg-warning text-dark') + ' fs-9 py-0.5 px-1 d-inline-block mb-0.5">' + 
                    (isBatch ? 'BATCH' : '1-ON-1') + '</span>' +
                    '<strong class="fs-10 d-block text-truncate fw-bold" style="max-width: 105px;" title="' + titleVal + '">' + 
                    titleVal + '</strong>' +
                    '<span class="fs-9 text-muted d-block text-truncate" style="max-width: 105px;">' + facVal + '</span>' +
                    '</div>';
            } else if (overlap) {
                const msgVal = escapeHtml(overlap.message || 'Overlap');
                const confVal = escapeHtml(overlap.conflicting_with ? (overlap.conflicting_with.subject || 'Class') : 'Clash');
                cell.innerHTML = '<div class="modal-slot-box rounded p-1 text-center bg-danger-subtle text-danger border border-danger-subtle" title="' + msgVal + '">' +
                    '<span class="badge bg-danger text-white fs-9 py-0.5 px-1 d-inline-block mb-0.5">OVERLAP</span>' +
                    '<span class="fs-9 d-block text-truncate text-danger-emphasis" style="max-width: 105px;">' + confVal + '</span>' +
                    '</div>';
            } else {
                cell.innerHTML = '<div class="modal-slot-box rounded p-1 text-center bg-light text-muted border border-dashed">' +
                    '<span class="text-success fw-semibold fs-11"><i class="ti ti-check fs-10"></i> Free</span>' +
                    '</div>';
            }
        });
    }

    const coursesTbody = document.getElementById('modal_student_courses_tbody');
    const countBadge = document.getElementById('modal_courses_count_badge');
    if (coursesTbody) {
        coursesTbody.innerHTML = '';
        const courses = data.courses || [];
        if (countBadge) countBadge.textContent = courses.length + ' Active';

        if (courses.length === 0) {
            coursesTbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">' +
                '<i class="ti ti-calendar-check text-success fs-32 d-block mb-1"></i>' +
                '<strong>No active classes committed yet.</strong><br>' +
                '<small class="text-muted">All weekly time slots are completely open and available for this student.</small>' +
                '</td></tr>';
        } else {
            courses.forEach(c => {
                const tr = document.createElement('tr');
                const isBatch = c.type === 'Batch';
                tr.innerHTML = '<td class="ps-3 fw-bold text-dark fs-12">' + escapeHtml(c.subject) + ' <small class="text-muted fw-normal">(' + escapeHtml(c.curriculum || '') + ' • ' + escapeHtml(c.grade || '') + ')</small></td>' +
                    '<td><span class="badge ' + (isBatch ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle') + ' fs-11">' + escapeHtml(c.type) + '</span></td>' +
                    '<td><div class="fw-semibold text-dark fs-12">' + escapeHtml(c.batch_name || c.faculty_name || 'N/A') + '</div>' + (isBatch && c.faculty_name ? '<small class="text-muted fs-11">Tutor: ' + escapeHtml(c.faculty_name) + '</small>' : '') + '</td>' +
                    '<td><span class="badge bg-light text-dark border fs-11">' + escapeHtml(c.schedule_text || 'Schedule not set') + '</span></td>' +
                    '<td class="fw-semibold text-success fs-12">₹' + (parseFloat(c.hourly_fee || 0).toFixed(2)) + '/hr</td>' +
                    '<td><span class="badge bg-success-subtle text-success border border-success-subtle fs-10 text-uppercase fw-bold">' + escapeHtml(c.status || 'Active') + '</span></td>';
                coursesTbody.appendChild(tr);
            });
        }
    }
}

// Initial Setup
document.addEventListener('DOMContentLoaded', function () {
    handleModeChange();
    loadFacultySchedule();
    loadStudentSchedule();

    // Form submit guard to ensure slots are chosen
    const form = document.getElementById('extraHoursForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (state.selectedSlots.length === 0) {
                e.preventDefault();
                alert('⚠️ Please select at least one available time slot from the calendar grid above before confirming.');
                const scheduleSec = document.getElementById('schedule_section');
                if (scheduleSec) scheduleSec.scrollIntoView({ behavior: 'smooth' });
                return false;
            }
        });
    }

    // Modal Trigger Listeners
    document.querySelectorAll('.open-student-schedule-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            loadStudentSchedule(false);
        });
    });
});
</script>
@endsection
