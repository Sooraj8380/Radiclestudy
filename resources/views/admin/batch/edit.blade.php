@extends('admin.layout')

@section('content')
<div class="content">
@php
    $commonHours = $commonHours ?? \App\Models\Batch::getCommonHours();
    $calendarDays = $calendarDays ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $existingSchedules = $existingSchedules ?? [];
@endphp

    <!-- Page Header & Breadcrumbs -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.batches.index') }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back to Batch List">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="ti ti-edit me-1 text-primary"></i> Edit Batch: <span class="text-primary">{{ $batch->batch_name }}</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold font-monospace">
                        {{ $batch->batch_code }}
                    </span>
                </h4>
                <p class="text-muted fs-12 mb-0 mt-0.5">Modify batch info, assigned tutor, and update weekly class schedule slots based on staff availability.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.batches.show', $batch->id) }}" class="btn btn-outline-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-users me-1 fs-18"></i> View Batch & Students
            </a>
            <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Batch List
            </a>
            <button type="submit" form="editBatchForm" class="btn btn-primary btn-md fw-bold d-inline-flex align-items-center shadow-sm">
                <i class="ti ti-check me-1.5 fs-18"></i> Update Batch
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="fw-bold mb-1"><i class="ti ti-alert-circle me-1"></i> Please resolve the following errors:</div>
            <ul class="mb-0 ps-3 fs-13">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST" id="editBatchForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- TOP SECTION: Batch & Academic Details (Full Width Row) -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0 text-dark fs-15 d-flex align-items-center gap-2">
                            <i class="ti ti-info-circle text-primary fs-18"></i> 1. Batch & Academic Info
                        </h5>
                        <span class="badge bg-light text-muted border fs-11 font-monospace">
                            ID: {{ $batch->batch_code }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Batch Name -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Batch Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="batch_name" 
                                       id="edit_batch_name"
                                       class="form-control" 
                                       placeholder="e.g. CBSE 10th Maths - Morning Batch A" 
                                       value="{{ old('batch_name', $batch->batch_name) }}" 
                                       required>
                            </div>

                            <!-- Curriculum -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Curriculum <span class="text-danger">*</span></label>
                                <select name="curriculum" id="edit_curriculum" class="form-select" required>
                                    <option value="">Select Curriculum</option>
                                    @foreach ($curriculums as $c)
                                        <option value="{{ $c->name }}" {{ old('curriculum', $batch->curriculum) == $c->name ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Grade / Class -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Grade / Class <span class="text-danger">*</span></label>
                                <select name="grade" id="edit_grade" class="form-select" required>
                                    <option value="">Select Grade</option>
                                    @foreach ($grades as $g)
                                        <option value="{{ $g->name }}" {{ old('grade', $batch->grade) == $g->name ? 'selected' : '' }}>
                                            {{ $g->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Subject -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Subject <span class="text-danger">*</span></label>
                                <select name="subject" id="edit_subject" class="form-select" required>
                                    <option value="">Select Subject</option>
                                    @foreach ($subjects as $s)
                                        <option value="{{ $s->subject_name }}" {{ old('subject', $batch->subject) == $s->subject_name ? 'selected' : '' }}>
                                            {{ $s->subject_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Assigned Faculty / Tutor -->
                            <div class="col-xl-3 col-lg-3 col-md-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Assigned Faculty <span class="text-danger">*</span></label>
                                <select name="faculty_id" id="edit_faculty" class="form-select border-primary" required>
                                    <option value="">Select Faculty</option>
                                    @foreach ($faculties as $f)
                                        <option value="{{ $f->id }}" {{ old('faculty_id', $batch->faculty_id) == $f->id ? 'selected' : '' }}>
                                            {{ $f->name ?? ($f->user->name ?? $f->faculty_code) }} ({{ $f->faculty_code }})
                                            {{ $f->qualification ? ' - ' . $f->qualification : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted fs-11 mt-1 d-block">Filtered automatically by Subject</small>
                            </div>

                            <!-- Start Date -->
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Start Date <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="start_date" 
                                       class="form-control" 
                                       value="{{ old('start_date', $batch->start_date ? \Carbon\Carbon::parse($batch->start_date)->format('Y-m-d') : '') }}" 
                                       required>
                            </div>

                            <!-- End Date -->
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">End Date</label>
                                <input type="date" 
                                       name="end_date" 
                                       class="form-control" 
                                       value="{{ old('end_date', $batch->end_date ? \Carbon\Carbon::parse($batch->end_date)->format('Y-m-d') : '') }}">
                                <small class="text-muted fs-11 mt-1 d-block">Leave blank if ongoing</small>
                            </div>

                            <!-- Batch Status -->
                            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Batch Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="open" {{ old('status', $batch->status) == 'open' ? 'selected' : '' }}>Open (Accepting)</option>
                                    <option value="closed" {{ old('status', $batch->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                    <option value="completed" {{ old('status', $batch->status) == 'completed' ? 'selected' : '' }}>Completed (Concluded)</option>
                                </select>
                            </div>

                            <!-- Max Capacity -->
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Capacity (Max 12) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" 
                                           name="max_students" 
                                           id="edit_batch_max_students"
                                           class="form-control" 
                                           value="{{ old('max_students', $batch->max_students) }}" 
                                           min="1" 
                                           max="12" 
                                           oninput="if(parseInt(this.value, 10) > 12) this.value = 12; if(this.value !== '' && parseInt(this.value, 10) < 1) this.value = 1;"
                                           required>
                                    <span class="input-group-text bg-light text-muted fs-12">Max 12</span>
                                </div>
                                <small class="text-muted fs-11 mt-1 d-block">Max 12 students per batch</small>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label fw-semibold fs-13 mb-1 text-dark">Batch Description / Notes</label>
                                <textarea name="description" 
                                          class="form-control" 
                                          rows="2" 
                                          placeholder="Optional batch notes or guidelines...">{{ old('description', $batch->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM SECTION: Staff Weekly Availability & Batch Schedule Picker (Full Width Row) -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark fs-15 d-flex align-items-center gap-2">
                                <i class="ti ti-calendar-time text-primary fs-18"></i> 2. Weekly Class Schedule & Staff Availability
                            </h5>
                            <small class="text-muted fs-11">Click green Available slots to schedule. Grey and busy slots cannot be booked.</small>
                        </div>
                        <div>
                            <span class="badge bg-light text-muted border fs-11" id="edit_staff_badge">
                                <i class="ti ti-user-x me-1"></i>Select Tutor first
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <!-- Helper Notice when tutor is not selected -->
                        <div id="edit_no_staff_notice" class="alert alert-info py-2 px-3 fs-12 mb-3 d-flex align-items-center {{ $batch->faculty_id ? 'd-none' : '' }}">
                            <i class="ti ti-info-circle fs-16 me-2"></i>
                            <span>Please select an <strong>Assigned Faculty</strong> in Section 1 above to view their live weekly availability.</span>
                        </div>

                        <!-- Quick Add Bar -->
                        <div class="p-2.5 bg-light rounded-3 border mb-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-auto">
                                    <span class="fs-12 fw-semibold text-secondary d-flex align-items-center">
                                        <i class="ti ti-bolt text-warning me-1"></i> Quick Add:
                                    </span>
                                </div>
                                <div class="col-sm-3 col-6">
                                    <select class="form-select form-select-sm" id="edit_quick_day">
                                        @foreach($calendarDays as $day)
                                            <option value="{{ $day }}">{{ $day }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-4 col-6">
                                    <select class="form-select form-select-sm" id="edit_quick_slot">
                                        @foreach($commonHours as $slot)
                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-sm btn-primary fw-semibold" id="edit_quick_add_btn">
                                        <i class="ti ti-plus me-1"></i>Add Slot
                                    </button>
                                </div>
                                <div class="col-auto ms-auto">
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="edit_clear_slots_btn" title="Clear all selected slots">
                                        <i class="ti ti-trash me-1"></i>Clear All
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Legend -->
                        <div class="d-flex align-items-center gap-3 fs-11 flex-wrap mb-3 p-2 bg-light rounded-3 border">
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-danger p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-secondary">Batch Occupied</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-secondary">1-on-1 Occupied</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-danger fw-semibold">Overlap Conflict</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-success fw-semibold">Tutor Available</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-secondary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; opacity: 0.6;"></span>
                                <span class="text-muted">Unavailable</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-primary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-primary fw-bold">Selected Batch</span>
                            </span>
                        </div>

                        <!-- Selected Slots Summary Bar -->
                        <div class="p-2.5 bg-light rounded-3 border mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-bold text-dark fs-12">
                                    <i class="ti ti-checks text-success me-1"></i>Allocated Batch Schedule:
                                </span>
                                <div id="edit_selected_chips_container" class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="text-muted fs-11 fst-italic no-slot-hint">No slots selected yet. Click green Available slots below or use quick picker.</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-white text-dark border fs-11 px-2.5 py-1 fw-bold">
                                    Total: <span id="edit_selected_hours_count" class="text-primary">0</span> hrs/wk
                                </span>
                            </div>
                        </div>

                        <!-- Weekly Schedule Table Wrapper (Full Width) -->
                        <div class="calendar-wrapper border rounded-3 overflow-hidden position-relative bg-white shadow-xs">
                            <!-- Loading Overlay -->
                            <div class="calendar-loading-overlay position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center d-none" 
                                 id="edit_loading_overlay" style="z-index: 5;">
                                <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                                <span class="fs-12 fw-semibold text-dark">Checking staff occupied slots...</span>
                            </div>

                            <div class="table-responsive" style="max-height: 560px; overflow-y: auto;">
                                <table class="table table-bordered table-sm mb-0 align-middle calendar-table text-center w-100" 
                                       id="edit_calendar_table">
                                    <thead class="table-light sticky-top" style="z-index: 2;">
                                        <tr class="fs-11 text-uppercase text-secondary">
                                            <th class="py-2 px-2" style="width: 120px; min-width: 110px;">
                                                <i class="ti ti-clock me-1"></i>Time (1 Hr)
                                            </th>
                                            @foreach($calendarDays as $dayName)
                                                <th class="py-2 px-1" style="min-width: 105px;">{{ $dayName }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($commonHours as $slot)
                                            <tr>
                                                <td class="table-light fw-bold fs-11 text-secondary py-1 text-nowrap">
                                                    {{ $slot }}
                                                </td>
                                                @foreach($calendarDays as $dayName)
                                                    <td class="calendar-cell p-1" 
                                                        data-day="{{ $dayName }}" 
                                                        data-slot="{{ $slot }}">
                                                        <div class="slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable" 
                                                             title="Select a tutor first to see available slots">
                                                            <span class="slot-text text-muted">Select Staff</span>
                                                        </div>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Hidden inputs for schedules -->
                        <div id="edit_batch_schedules_hidden"></div>

                        <!-- Bottom Info Hint & Action Bar -->
                        <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-1.5 text-muted fs-11">
                                <i class="ti ti-info-circle text-primary fs-15 flex-shrink-0"></i>
                                <span>Changes to batch timing will apply immediately upon update. Slots are verified against tutor availability.</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-secondary px-4 py-2.5 fw-medium">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary px-4 py-2.5 fw-bold fs-14 shadow-sm" id="edit_batch_submit_btn">
                                    <i class="ti ti-check me-1.5 fs-18"></i> Update Batch
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Meet Classroom Card (Full Width Row) -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0 text-dark fs-15 d-flex align-items-center gap-2">
                            <i class="ti ti-video text-danger fs-18"></i> Google Meet Classroom
                        </h5>
                        @if($batch->googleMeetLink && $batch->googleMeetLink->isReal())
                            @if($batch->googleMeetLink->isValid())
                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-11">
                                    <i class="ti ti-check me-1"></i>Active Real Link ({{ $batch->googleMeetLink->daysRemaining() }} days left)
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11">
                                    <i class="ti ti-alert-triangle me-1"></i>Expired
                                </span>
                            @endif
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11">Link Not Generated</span>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        @if($batch->googleMeetLink && $batch->googleMeetLink->isReal())
                            <div class="p-3 rounded-3 bg-light border mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="text-muted fs-12 fw-medium">Persistent Meet URL:</span>
                                    <span class="badge bg-dark-subtle text-dark font-monospace fs-11">{{ $batch->googleMeetLink->meet_code }}</span>
                                </div>
                                <div class="input-group">
                                    <input type="text" class="form-control font-monospace fs-13 bg-white" value="{{ $batch->googleMeetLink->meet_link }}" readonly id="batch_meet_url_input">
                                    <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('{{ $batch->googleMeetLink->meet_link }}'); this.innerHTML='<i class=\'ti ti-check text-success\'></i> Copied!'; setTimeout(() => this.innerHTML='<i class=\'ti ti-copy\'></i>', 2000);">
                                        <i class="ti ti-copy"></i>
                                    </button>
                                    <a href="{{ route('meet.join', $batch->googleMeetLink->id) }}" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-1">
                                        <i class="ti ti-external-link"></i> Test
                                    </a>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between fs-12 text-muted mb-3 flex-wrap gap-1">
                                <span><i class="ti ti-calendar me-1"></i>Valid From: <strong>{{ optional($batch->googleMeetLink->valid_from)->format('d M Y') ?? 'N/A' }}</strong></span>
                                <span><i class="ti ti-calendar-event me-1"></i>Valid Until: <strong>{{ optional($batch->googleMeetLink->valid_until)->format('d M Y') ?? 'N/A' }}</strong></span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <span class="text-muted fs-11"><i class="ti ti-shield-check text-success me-1"></i>Shared with assigned tutor & enrolled batch students.</span>
                                <a href="{{ route('admin.meetings.index', ['search' => $batch->batch_code]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-settings me-1"></i>Manage / Renew
                                </a>
                            </div>
                        @else
                            <div class="p-3 rounded-3 bg-light border mb-3 text-center">
                                <i class="ti ti-clock-pause fs-24 text-warning d-block mb-1"></i>
                                <h6 class="fw-bold mb-1 fs-14">Google Meet Link Not Generated</h6>
                                <p class="text-muted fs-12 mb-3">No real Google Meet room exists for this batch yet.</p>
                                <a href="{{ route('admin.meetings.index', ['search' => $batch->batch_code]) }}" class="btn btn-sm btn-primary">
                                    <i class="ti ti-settings me-1"></i> Manage / Generate Link
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Inline Styles for Calendar and Slots -->
<style>
.calendar-cell {
    min-width: 105px;
    height: 46px;
    vertical-align: middle;
    user-select: none;
}
.slot-box {
    min-height: 38px;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 1px dashed #dee2e6;
    background-color: #fafbfc;
    border-radius: 6px;
    padding: 3px 6px;
    font-size: 11px;
    line-height: 1.2;
    transition: all 0.15s ease-in-out;
}
.slot-box:hover {
    box-shadow: 0 2px 4px rgba(0,0,0,0.06);
}
.slot-faculty-available {
    background-color: #f0fdf4 !important;
    border: 1px solid #86efac !important;
    color: #15803d !important;
    cursor: pointer !important;
}
.slot-faculty-available:hover {
    background-color: #dcfce7 !important;
    border-color: #22c55e !important;
    box-shadow: 0 2px 5px rgba(34, 197, 94, 0.25);
}
.slot-faculty-available .slot-text {
    color: #15803d !important;
    font-weight: 600;
}
.slot-demo-notice {
    background-color: #f0fdf4 !important;
    border: 1.5px dashed #f59e0b !important;
    box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.15);
}
.slot-selected {
    background-color: #0d6efd !important;
    border: 1px solid #0b5ed7 !important;
    color: #ffffff !important;
    cursor: pointer !important;
    box-shadow: 0 2px 6px rgba(13, 110, 253, 0.35);
}
.slot-selected .slot-text,
.slot-selected .slot-text *,
.slot-selected span,
.slot-selected i {
    color: #ffffff !important;
    font-weight: 700 !important;
}
.slot-faculty-unavailable {
    background-color: #f8fafc !important;
    border: 1px dashed #cbd5e1 !important;
    color: #94a3b8 !important;
    cursor: not-allowed !important;
    opacity: 0.85;
}
.slot-faculty-unavailable:hover {
    background-color: #f1f5f9 !important;
}
.slot-faculty-unavailable .slot-text {
    color: #94a3b8 !important;
}
.slot-occupied-batch {
    background-color: #fee2e2 !important;
    border: 1px solid #fca5a5 !important;
    color: #dc2626 !important;
    cursor: not-allowed !important;
    opacity: 0.95;
}
.slot-occupied-batch .slot-text {
    color: #dc2626 !important;
    font-weight: 600;
}
.slot-occupied-tuition {
    background-color: #fff8e1 !important;
    border: 1px solid #ffe082 !important;
    color: #b45309 !important;
    cursor: not-allowed !important;
    opacity: 0.95;
}
.slot-occupied-tuition .slot-text {
    color: #b45309 !important;
    font-weight: 600;
}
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
.slot-selected-overlap {
    background-color: #fff1f2 !important;
    border: 1px dashed #fda4af !important;
    color: #e11d48 !important;
    cursor: not-allowed !important;
    opacity: 0.95;
}
.slot-selected-overlap .slot-text {
    color: #e11d48 !important;
    font-weight: 600;
}
.cursor-pointer {
    cursor: pointer;
}
.cursor-not-allowed {
    cursor: not-allowed;
}
</style>

<!-- Timetable & Cascading Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editCurrSelect = document.getElementById('edit_curriculum');
    const editGradeSelect = document.getElementById('edit_grade');
    const editSubjSelect = document.getElementById('edit_subject');
    const editFacultySelect = document.getElementById('edit_faculty');

    // 1. Cascading Helpers for Edit Form
    function loadEditGrades(currValue, selectedGrade, onDone) {
        editGradeSelect.innerHTML = '<option value="">Loading grades...</option>';
        if (!currValue) {
            editGradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
            editSubjSelect.innerHTML = '<option value="">Select Grade first</option>';
            if (editFacultySelect) editFacultySelect.innerHTML = '<option value="">Select Subject first</option>';
            if (onDone) onDone();
            return;
        }

        fetch(`{{ route('api.cascading.grades') }}?curriculum=${encodeURIComponent(currValue)}`)
            .then(r => r.json())
            .then(grades => {
                editGradeSelect.innerHTML = '<option value="">Select Grade</option>';
                grades.forEach(g => {
                    const opt = document.createElement('option');
                    opt.value = g.name;
                    opt.textContent = g.name;
                    if (selectedGrade && (opt.value == selectedGrade || g.name == selectedGrade)) {
                        opt.selected = true;
                    }
                    editGradeSelect.appendChild(opt);
                });
                if (onDone) onDone();
            })
            .catch(() => {
                editGradeSelect.innerHTML = '<option value="">Error loading grades</option>';
                if (onDone) onDone();
            });
    }

    function loadEditSubjects(currValue, gradeValue, selectedSubject, onDone) {
        editSubjSelect.innerHTML = '<option value="">Loading subjects...</option>';
        if (!currValue || !gradeValue) {
            editSubjSelect.innerHTML = '<option value="">Select Grade first</option>';
            if (editFacultySelect) editFacultySelect.innerHTML = '<option value="">Select Subject first</option>';
            if (onDone) onDone();
            return;
        }

        fetch(`{{ route('api.cascading.subjects') }}?curriculum=${encodeURIComponent(currValue)}&grade=${encodeURIComponent(gradeValue)}`)
            .then(r => r.json())
            .then(subjects => {
                editSubjSelect.innerHTML = '<option value="">Select Subject</option>';
                subjects.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.subject_name;
                    opt.textContent = s.subject_name;
                    if (selectedSubject && (opt.value == selectedSubject || s.subject_name == selectedSubject)) {
                        opt.selected = true;
                    }
                    editSubjSelect.appendChild(opt);
                });
                if (onDone) onDone();
            })
            .catch(() => {
                editSubjSelect.innerHTML = '<option value="">Error loading subjects</option>';
                if (onDone) onDone();
            });
    }

    function loadEditFaculties(currValue, gradeValue, subjValue, selectedFaculty, onDone) {
        if (!editFacultySelect) {
            if (onDone) onDone();
            return;
        }
        editFacultySelect.innerHTML = '<option value="">Loading faculties...</option>';
        if (!currValue || !gradeValue || !subjValue) {
            editFacultySelect.innerHTML = '<option value="">Select Subject first</option>';
            if (onDone) onDone();
            return;
        }

        fetch(`{{ route('api.cascading.faculties') }}?curriculum=${encodeURIComponent(currValue)}&grade=${encodeURIComponent(gradeValue)}&subject=${encodeURIComponent(subjValue)}`)
            .then(r => r.json())
            .then(faculties => {
                editFacultySelect.innerHTML = '';
                if (faculties && faculties.length > 0) {
                    editFacultySelect.innerHTML = '<option value="">Select Faculty</option>';
                    faculties.forEach(f => {
                        const opt = document.createElement('option');
                        opt.value = f.id;
                        const qual = f.qualification ? ` - ${f.qualification}` : '';
                        opt.textContent = `${f.name} (${f.faculty_code})${qual}`;
                        if (selectedFaculty && (opt.value == selectedFaculty || f.id == selectedFaculty)) {
                            opt.selected = true;
                        }
                        editFacultySelect.appendChild(opt);
                    });
                } else {
                    editFacultySelect.innerHTML = '<option value="">No active faculty found for this Subject</option>';
                }
                if (onDone) onDone();
            })
            .catch(() => {
                editFacultySelect.innerHTML = '<option value="">Error loading faculties</option>';
                if (onDone) onDone();
            });
    }

    if (editCurrSelect && editGradeSelect && editSubjSelect) {
        editCurrSelect.addEventListener('change', function () {
            loadFacultySchedule('', null);
            loadEditGrades(this.value, null, function () {
                editSubjSelect.innerHTML = '<option value="">Select Grade first</option>';
                if (editFacultySelect) editFacultySelect.innerHTML = '<option value="">Select Subject first</option>';
            });
        });

        editGradeSelect.addEventListener('change', function () {
            loadFacultySchedule('', null);
            loadEditSubjects(editCurrSelect.value, this.value, null, function () {
                if (editFacultySelect) editFacultySelect.innerHTML = '<option value="">Select Subject first</option>';
            });
        });

        if (editFacultySelect) {
            editSubjSelect.addEventListener('change', function () {
                loadFacultySchedule('', null);
                loadEditFaculties(editCurrSelect.value, editGradeSelect.value, this.value, null, null);
            });
        }
    }

    // 2. Schedule State Management
    const facultyScheduleCache = {};
    const batchId = {{ $batch->id }};

    const batchScheduleState = {
        facultyId: '{{ old('faculty_id', $batch->faculty_id) }}',
        selectedSlots: @json(old('schedules', $existingSchedules)),
        occupiedMap: {},
        overlapMap: {},
        demoOverlapMap: {},
        availableSlots: []
    };

    function confirmOneTimeDemoNotice(day, slot) {
        const isAlreadySelected = batchScheduleState.selectedSlots.some(s => s.day === day && s.time_slot === slot);
        if (isAlreadySelected) return true;
        const demoOv = (batchScheduleState.demoOverlapMap || {})[`${day}_${slot}`];
        if (!demoOv) return true;
        const demoSummary = (demoOv.demos || [demoOv.conflicting_with]).filter(Boolean).map(d => {
            const dt = d.demo_date ? ` on ${d.demo_date}` : '';
            return `• ${d.title || 'Demo'}${dt} (${d.time_slot || ''})`;
        }).join('\n');
        return confirm(`ℹ️ One-Time Demo Class Notice:\n\nThis tutor has an upcoming 30-min demo class on ${day}:\n${demoSummary}\n\nBecause a demo is only for that specific date, you can still assign this permanent weekly batch slot (and handle or reschedule only that single date if needed).\n\nDo you want to select this permanent weekly slot?`);
    }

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
        if (!a || !b) return slotA.trim() === slotB.trim();
        return (a.start < b.end) && (a.end > b.start);
    }

    function loadFacultySchedule(facultyId, onDone) {
        const loadingOverlay = document.getElementById('edit_loading_overlay');
        const noStaffNotice = document.getElementById('edit_no_staff_notice');
        const staffBadge = document.getElementById('edit_staff_badge');
        const table = document.getElementById('edit_calendar_table');

        if (!facultyId) {
            batchScheduleState.facultyId = '';
            batchScheduleState.occupiedMap = {};
            batchScheduleState.overlapMap = {};
            batchScheduleState.demoOverlapMap = {};
            batchScheduleState.availableSlots = [];
            batchScheduleState.selectedSlots = [];

            if (noStaffNotice) noStaffNotice.classList.remove('d-none');
            if (staffBadge) {
                staffBadge.className = 'badge bg-light text-muted border fs-11';
                staffBadge.innerHTML = '<i class="ti ti-user-x me-1"></i>Select Tutor first';
            }

            if (table) {
                const cells = table.querySelectorAll('.calendar-cell');
                cells.forEach(cell => {
                    const box = cell.querySelector('.slot-box');
                    if (box) {
                        box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable';
                        box.title = 'Select a tutor first to see available slots';
                        box.innerHTML = '<span class="slot-text text-muted">Select Staff</span>';
                    }
                });
            }

            renderSelectedChips();
            if (onDone) onDone();
            return;
        }

        if (noStaffNotice) noStaffNotice.classList.add('d-none');
        if (loadingOverlay) loadingOverlay.classList.remove('d-none');

        batchScheduleState.facultyId = String(facultyId);
        const cacheKey = `${facultyId}_${batchId}`;

        function applyData(data) {
            batchScheduleState.occupiedMap = data.occupied_map || {};
            batchScheduleState.overlapMap = data.overlap_map || {};
            batchScheduleState.demoOverlapMap = data.demo_overlap_map || {};
            batchScheduleState.availableSlots = Array.isArray(data.available_slots) ? data.available_slots : [];

            if (staffBadge) {
                const fName = (data.faculty && data.faculty.name) ? data.faculty.name : 'Tutor';
                const fCode = (data.faculty && data.faculty.faculty_code) ? ` (${data.faculty.faculty_code})` : '';
                staffBadge.className = 'badge bg-primary-subtle text-primary border border-primary-subtle fs-11 fw-semibold';
                staffBadge.innerHTML = `<i class="ti ti-user-check me-1"></i>Tutor: ${fName}${fCode}`;
            }

            // In edit mode, retain existing slots that were already selected for this batch unless conflicting with another class
            batchScheduleState.selectedSlots = batchScheduleState.selectedSlots.filter(s => {
                const k = `${s.day}_${s.time_slot}`;
                const isOccupied = batchScheduleState.occupiedMap[k];
                const isOverlap = batchScheduleState.overlapMap[k];
                const isAvail = batchScheduleState.availableSlots.length === 0 || batchScheduleState.availableSlots.includes(k);
                return !isOccupied && !isOverlap && (isAvail || String(facultyId) === String('{{ $batch->faculty_id }}'));
            });

            syncCalendarCells();
            renderSelectedChips();
            if (loadingOverlay) loadingOverlay.classList.add('d-none');
            if (onDone) onDone();
        }

        if (facultyScheduleCache[cacheKey]) {
            applyData(facultyScheduleCache[cacheKey]);
            return;
        }

        fetch(`{{ url('api/faculty') }}/${facultyId}/schedule?exclude_batch_id=${encodeURIComponent(batchId)}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    facultyScheduleCache[cacheKey] = data;
                    applyData(data);
                } else {
                    console.error('Failed to load faculty schedule:', data.message);
                    if (loadingOverlay) loadingOverlay.classList.add('d-none');
                    if (onDone) onDone();
                }
            })
            .catch(err => {
                console.error('Error fetching faculty schedule:', err);
                if (loadingOverlay) loadingOverlay.classList.add('d-none');
                if (onDone) onDone();
            });
    }

    function syncCalendarCells() {
        const table = document.getElementById('edit_calendar_table');
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const key = `${day}_${slot}`;
            const box = cell.querySelector('.slot-box');
            if (!box) return;

            box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all';

            const isSelected = batchScheduleState.selectedSlots.some(s => s.day === day && s.time_slot === slot);
            const occupied = batchScheduleState.occupiedMap[key];
            const overlap = batchScheduleState.overlapMap[key];

            if (isSelected) {
                box.classList.add('slot-selected');
                box.title = `Selected for Batch: ${day} (${slot}) - Click to remove`;
                box.innerHTML = `<span class="slot-text"><i class="ti ti-check me-0.5"></i> Selected</span>`;
            } else if (occupied) {
                if (occupied.type === 'batch') {
                    box.classList.add('slot-occupied-batch');
                    box.title = `Occupied: ${occupied.title} (${occupied.code || ''})`;
                    box.innerHTML = `<span class="slot-text"><i class="ti ti-users me-0.5"></i>Batch</span><span class="fs-9 d-block text-truncate" style="max-width: 85px;">${occupied.subject || occupied.title}</span>`;
                } else {
                    box.classList.add('slot-occupied-tuition');
                    box.title = `Occupied: ${occupied.title} (${occupied.student_name || '1-on-1'})`;
                    box.innerHTML = `<span class="slot-text"><i class="ti ti-user me-0.5"></i>1-on-1</span><span class="fs-9 d-block text-truncate" style="max-width: 85px;">${occupied.student_name || 'Tuition'}</span>`;
                }
            } else if (overlap) {
                box.classList.add('slot-occupied-overlap');
                box.title = `Cannot Allocate: ${overlap.message || 'Overlaps with tutor class'}`;
                box.innerHTML = `<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span><span class="fs-9 d-block text-truncate text-danger-emphasis" style="max-width: 85px;">Conflict</span>`;
            } else {
                const isAvail = batchScheduleState.availableSlots.length === 0 || batchScheduleState.availableSlots.includes(key);
                const demoOverlap = (batchScheduleState.demoOverlapMap || {})[key];
                if (isAvail && demoOverlap) {
                    const demoRef = demoOverlap.conflicting_with || {};
                    const demoDateTag = demoRef.demo_date ? ` (${demoRef.demo_date})` : '';
                    box.classList.add('slot-faculty-available', 'slot-demo-notice');
                    box.title = `Available for weekly batch • 1-Time ${demoRef.title || 'Demo'}${demoDateTag} (${demoRef.time_slot || ''})`;
                    box.innerHTML = `<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span><span class="fs-9 d-block text-truncate text-warning-emphasis fw-semibold" style="max-width: 85px;">1-Time ${demoRef.title || 'Demo'}${demoDateTag}</span>`;
                } else if (isAvail) {
                    box.classList.add('slot-faculty-available');
                    box.title = `Tutor Available: Click to schedule ${day} (${slot})`;
                    box.innerHTML = `<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>`;
                } else {
                    box.classList.add('slot-faculty-unavailable');
                    box.title = `Tutor Unavailable: ${day} (${slot}) - Cannot be scheduled`;
                    box.innerHTML = `<span class="slot-text text-muted"><i class="ti ti-ban me-0.5"></i> Unavailable</span>`;
                }
            }
        });
    }

    function renderSelectedChips() {
        const chipsContainer = document.getElementById('edit_selected_chips_container');
        const countSpan = document.getElementById('edit_selected_hours_count');
        const hiddenContainer = document.getElementById('edit_batch_schedules_hidden');

        if (countSpan) {
            countSpan.textContent = batchScheduleState.selectedSlots.length;
        }

        if (chipsContainer) {
            chipsContainer.innerHTML = '';
            if (batchScheduleState.selectedSlots.length === 0) {
                chipsContainer.innerHTML = '<span class="text-muted fs-11 fst-italic no-slot-hint">No slots selected yet. Click green Available slots below or use quick picker.</span>';
            } else {
                batchScheduleState.selectedSlots.forEach((s) => {
                    const chip = document.createElement('span');
                    chip.className = 'badge bg-primary text-white py-1 px-2 fs-11 d-inline-flex align-items-center gap-1 shadow-2xs';
                    chip.innerHTML = `${s.day} ${s.time_slot} <i class="ti ti-x ms-1 cursor-pointer remove-chip-btn" data-day="${s.day}" data-slot="${s.time_slot}" title="Remove slot" style="font-size: 11px;"></i>`;
                    chipsContainer.appendChild(chip);
                });
            }
        }

        if (hiddenContainer) {
            hiddenContainer.innerHTML = '';
            batchScheduleState.selectedSlots.forEach((s, idx) => {
                const inputDay = document.createElement('input');
                inputDay.type = 'hidden';
                inputDay.name = `schedules[${idx}][day]`;
                inputDay.value = s.day;

                const inputSlot = document.createElement('input');
                inputSlot.type = 'hidden';
                inputSlot.name = `schedules[${idx}][time_slot]`;
                inputSlot.value = s.time_slot;

                hiddenContainer.appendChild(inputDay);
                hiddenContainer.appendChild(inputSlot);
            });
        }
    }

    function toggleSlot(day, slot) {
        const existingIdx = batchScheduleState.selectedSlots.findIndex(s => s.day === day && s.time_slot === slot);

        if (existingIdx >= 0) {
            batchScheduleState.selectedSlots.splice(existingIdx, 1);
        } else {
            const conflict = batchScheduleState.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert(`⚠️ Cannot select ${day} (${slot}): It overlaps with already selected slot on ${day} (${conflict.time_slot}). Two batch sessions cannot overlap on the same day.`);
                return false;
            }
            batchScheduleState.selectedSlots.push({ day: day, time_slot: slot });
        }

        syncCalendarCells();
        renderSelectedChips();
        return true;
    }

    function addSlot(day, slot) {
        const existing = batchScheduleState.selectedSlots.find(s => s.day === day && s.time_slot === slot);
        if (!existing) {
            const conflict = batchScheduleState.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert(`⚠️ Cannot add ${day} (${slot}): It overlaps with already selected slot on ${day} (${conflict.time_slot}). Two batch sessions cannot overlap on the same day.`);
                return false;
            }
            batchScheduleState.selectedSlots.push({ day: day, time_slot: slot });
            syncCalendarCells();
            renderSelectedChips();
            return true;
        }
        return false;
    }

    // 3. Timetable Click Interactivity
    const table = document.getElementById('edit_calendar_table');
    if (table) {
        table.addEventListener('click', function(e) {
            const cell = e.target.closest('.calendar-cell');
            if (!cell) return;

            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const box = cell.querySelector('.slot-box');

            if (!batchScheduleState.facultyId) {
                alert('⚠️ Please select an Assigned Faculty in Section 1 above first to view live availability.');
                return;
            }

            if (!box) return;

            if (box.classList.contains('slot-occupied-batch')) {
                alert(`⚠️ Cannot schedule this slot: This staff already teaches a Batch at ${day} (${slot}). Please pick a green Available slot.`);
                return;
            }
            if (box.classList.contains('slot-occupied-tuition')) {
                alert(`⚠️ Cannot schedule this slot: This staff already has an Individual 1-on-1 student at ${day} (${slot}). Please pick a green Available slot.`);
                return;
            }
            if (box.classList.contains('slot-occupied-overlap')) {
                const ov = batchScheduleState.overlapMap[`${day}_${slot}`];
                alert(`⚠️ Cannot schedule this slot: ${ov ? ov.message : 'This time overlaps with tutor\'s existing scheduled class.'}`);
                return;
            }
            if (box.classList.contains('slot-faculty-unavailable') && !box.classList.contains('slot-selected')) {
                alert(`⚠️ Cannot schedule this slot: This tutor has marked ${day} (${slot}) as Unavailable. Only green Available slots can be scheduled.`);
                return;
            }

            if (!confirmOneTimeDemoNotice(day, slot)) {
                return;
            }

            toggleSlot(day, slot);
        });
    }

    // 4. Quick Add & Clear
    const quickAddBtn = document.getElementById('edit_quick_add_btn');
    if (quickAddBtn) {
        quickAddBtn.addEventListener('click', function() {
            if (!batchScheduleState.facultyId) {
                alert('⚠️ Please select an Assigned Faculty first before adding schedule slots.');
                return;
            }

            const daySelect = document.getElementById('edit_quick_day');
            const slotSelect = document.getElementById('edit_quick_slot');
            if (!daySelect || !slotSelect) return;

            const day = daySelect.value;
            const slot = slotSelect.value;
            const key = `${day}_${slot}`;

            const occ = batchScheduleState.occupiedMap[key];
            if (occ) {
                alert(`⚠️ Cannot add slot: Staff is already occupied on ${day} (${slot}) by ${occ.title || 'another class'}.`);
                return;
            }

            const ov = batchScheduleState.overlapMap[key];
            if (ov) {
                alert(`⚠️ Cannot add slot: ${ov.message || 'Staff has an overlapping class at this time.'}`);
                return;
            }

            if (batchScheduleState.availableSlots.length > 0 && !batchScheduleState.availableSlots.includes(key)) {
                alert(`⚠️ Cannot add slot: This tutor has marked ${day} (${slot}) as Unavailable. Only green Available slots can be scheduled.`);
                return;
            }

            const conflict = batchScheduleState.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert(`⚠️ Cannot add slot: ${day} (${slot}) overlaps with already selected slot ${day} (${conflict.time_slot}). Two batch sessions cannot overlap on the same day.`);
                return;
            }

            if (!confirmOneTimeDemoNotice(day, slot)) {
                return;
            }

            addSlot(day, slot);
        });
    }

    const clearBtn = document.getElementById('edit_clear_slots_btn');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            batchScheduleState.selectedSlots = [];
            syncCalendarCells();
            renderSelectedChips();
        });
    }

    const chipsContainer = document.getElementById('edit_selected_chips_container');
    if (chipsContainer) {
        chipsContainer.addEventListener('click', function(e) {
            const btn = e.target.closest('.remove-chip-btn');
            if (!btn) return;
            const day = btn.getAttribute('data-day');
            const slot = btn.getAttribute('data-slot');
            toggleSlot(day, slot);
        });
    }

    // 5. Faculty Dropdown Change Handler
    if (editFacultySelect) {
        editFacultySelect.addEventListener('change', function() {
            loadFacultySchedule(this.value, null);
        });
    }

    // 6. Max Students Capacity Restriction (Strict limit of 12)
    const editMaxStudentsInput = document.getElementById('edit_batch_max_students');
    if (editMaxStudentsInput) {
        editMaxStudentsInput.addEventListener('keydown', function(e) {
            // Allow control and navigation keys
            if ([
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'Home', 'End'
            ].includes(e.key) || e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }

            if (e.key === 'ArrowUp') {
                const cur = parseInt(this.value, 10) || 0;
                if (cur >= 12) {
                    e.preventDefault();
                    this.value = 12;
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                const cur = parseInt(this.value, 10) || 0;
                if (cur <= 1) {
                    e.preventDefault();
                    this.value = 1;
                }
                return;
            }

            // Only allow digit keys 0-9
            if (/^[0-9]$/.test(e.key)) {
                const start = this.selectionStart ?? 0;
                const end = this.selectionEnd ?? 0;
                const currentVal = this.value;
                const nextValStr = currentVal.slice(0, start) + e.key + currentVal.slice(end);
                const nextVal = parseInt(nextValStr, 10);

                if (!isNaN(nextVal)) {
                    if (nextVal > 12) {
                        e.preventDefault();
                        this.value = 12;
                    } else if (nextVal === 0 && start === 0) {
                        e.preventDefault();
                    }
                }
            } else {
                // Disallow letters, exponential 'e', symbols '+', '-', '.', etc.
                e.preventDefault();
            }
        });

        editMaxStudentsInput.addEventListener('input', function() {
            if (this.value === '') return;
            let val = parseInt(this.value, 10);
            if (isNaN(val)) {
                this.value = '';
            } else if (val > 12) {
                this.value = 12;
            } else if (val < 1) {
                this.value = 1;
            }
        });

        editMaxStudentsInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const cleaned = text.replace(/[^0-9]/g, '');
            let num = parseInt(cleaned, 10);
            if (!isNaN(num)) {
                if (num > 12) num = 12;
                if (num < 1) num = 1;
                this.value = num;
            }
        });

        editMaxStudentsInput.addEventListener('blur', function() {
            if (this.value === '' || parseInt(this.value, 10) < 1) {
                this.value = 12;
            } else if (parseInt(this.value, 10) > 12) {
                this.value = 12;
            }
        });
    }

    // 7. Form Submission Validation
    const editBatchForm = document.getElementById('editBatchForm');
    if (editBatchForm) {
        editBatchForm.addEventListener('submit', function(e) {
            if (!batchScheduleState.facultyId) {
                e.preventDefault();
                alert('⚠️ Please select an Assigned Faculty for this batch.');
                if (editFacultySelect) editFacultySelect.focus();
                return;
            }

            if (editMaxStudentsInput) {
                const maxVal = parseInt(editMaxStudentsInput.value, 10);
                if (isNaN(maxVal) || maxVal < 1 || maxVal > 12) {
                    e.preventDefault();
                    alert('⚠️ Maximum batch capacity must be between 1 and 12 students.');
                    editMaxStudentsInput.focus();
                    return;
                }
            }

            if (batchScheduleState.selectedSlots.length === 0) {
                e.preventDefault();
                alert('⚠️ Please select at least one weekly schedule slot from the tutor\'s green Available hours.');
                return;
            }
        });
    }

    // 8. Initial Load
    renderSelectedChips();
    if (batchScheduleState.facultyId) {
        loadFacultySchedule(batchScheduleState.facultyId, null);
    }
});
</script>
@endsection
