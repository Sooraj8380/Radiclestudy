@extends('admin.layout')

@section('content')
<div class="content">
@php
    $commonHours = \App\Models\Batch::getCommonHours();

    // Gather existing schedules from tuition
    $existingSchedules = [];
    if (!empty($tuition->schedules) && is_array($tuition->schedules)) {
        $existingSchedules = $tuition->schedules;
    } elseif ($tuition->tuitionSchedules && $tuition->tuitionSchedules->isNotEmpty()) {
        foreach ($tuition->tuitionSchedules as $ts) {
            $existingSchedules[] = [
                'day'        => $ts->day,
                'time_slot'  => $ts->time_slot,
                'start_time' => $ts->start_time,
                'end_time'   => $ts->end_time,
            ];
        }
    } elseif ($tuition->batches->isNotEmpty() && !empty($tuition->batches->first()->schedules)) {
        $existingSchedules = $tuition->batches->first()->schedules;
    }

    // Merge any extra hours from existing schedules
    foreach ($existingSchedules as $ex) {
        $sSlot = $ex['time_slot'] ?? '';
        if (!empty($sSlot) && !in_array($sSlot, $commonHours)) {
            $commonHours[] = $sSlot;
        }
    }
    usort($commonHours, function($a, $b) {
        $pA = \App\Models\Batch::parseSlotTimes($a);
        $pB = \App\Models\Batch::parseSlotTimes($b);
        return ($pA['start_minutes'] ?? 0) <=> ($pB['start_minutes'] ?? 0);
    });

    $currentBatch = $tuition->batches->first();
    $currentBatchId = $currentBatch ? $currentBatch->id : null;
@endphp

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-edit me-2 text-primary"></i>Edit Tuition Enrolment & Schedule
            </h4>
            <p class="text-muted fs-13 mb-0">
                Update course details, subject, assigned staff, and weekly class timings for 
                <strong class="text-dark">{{ $tuition->studentDetail->student_name ?? $tuition->application->student_name ?? 'Student' }}</strong>
                @if($tuition->studentDetail && $tuition->studentDetail->enrollment_number)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1 fw-bold font-monospace">
                        {{ $tuition->studentDetail->enrollment_number }}
                    </span>
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.tuition.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Tuition List
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.tuition.update', $tuition->id) }}" method="POST" id="edit_tuition_form">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Form Details -->
            <div class="col-lg-8">
                <!-- Section 1: Tuition Status (Prominent & Clear) -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-flag-3 me-2 text-primary fs-18"></i> 1. Tuition Status
                        </h6>
                        <span class="fs-12 text-muted">Change current or completed state</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-dark fs-14 mb-2">
                                    Current Status <span class="text-danger">*</span>
                                </label>
                                <div class="row g-3">
                                    <!-- Option: Active (Current) -->
                                    <div class="col-md-4">
                                        <label class="w-100 p-3 rounded-3 border cursor-pointer status-card {{ old('status', $tuition->status) === 'active' ? 'border-success bg-success-subtle shadow-sm' : 'border-light bg-light' }}" style="cursor: pointer;">
                                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                                <input class="form-check-input mt-1" type="radio" name="status" id="status_active" value="active" {{ old('status', $tuition->status) === 'active' ? 'checked' : '' }} required>
                                                <div>
                                                    <span class="fw-bold text-success fs-14 d-block">
                                                        <i class="ti ti-activity me-1"></i> Active (Current)
                                                    </span>
                                                    <small class="text-muted fs-11">Currently attending regular classes</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Option: Completed -->
                                    <div class="col-md-4">
                                        <label class="w-100 p-3 rounded-3 border cursor-pointer status-card {{ old('status', $tuition->status) === 'completed' ? 'border-primary bg-primary-subtle shadow-sm' : 'border-light bg-light' }}" style="cursor: pointer;">
                                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                                <input class="form-check-input mt-1" type="radio" name="status" id="status_completed" value="completed" {{ old('status', $tuition->status) === 'completed' ? 'checked' : '' }} required>
                                                <div>
                                                    <span class="fw-bold text-primary fs-14 d-block">
                                                        <i class="ti ti-circle-check me-1"></i> Completed
                                                    </span>
                                                    <small class="text-muted fs-11">Tuition / syllabus completed</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Option: Dropped / Discontinued -->
                                    <div class="col-md-4">
                                        <label class="w-100 p-3 rounded-3 border cursor-pointer status-card {{ old('status', $tuition->status) === 'dropped' ? 'border-secondary bg-secondary-subtle shadow-sm' : 'border-light bg-light' }}" style="cursor: pointer;">
                                            <div class="form-check d-flex align-items-start gap-2 mb-0">
                                                <input class="form-check-input mt-1" type="radio" name="status" id="status_dropped" value="dropped" {{ old('status', $tuition->status) === 'dropped' ? 'checked' : '' }} required>
                                                <div>
                                                    <span class="fw-bold text-secondary fs-14 d-block">
                                                        <i class="ti ti-ban me-1"></i> Dropped
                                                    </span>
                                                    <small class="text-muted fs-11">Discontinued or inactive</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Completed Details Sub-Panel (Visible only when Completed is selected) -->
                                    <div id="completed_details_container" class="col-md-12 mt-2 {{ old('status', $tuition->status) === 'completed' ? '' : 'd-none' }}">
                                        <div class="p-3 rounded-3 border border-primary border-opacity-25 bg-primary-subtle bg-opacity-25">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="ti ti-circle-check text-primary fs-18"></i>
                                                <span class="fw-bold text-dark fs-14">Course Completion Settings</span>
                                            </div>
                                            <p class="text-muted fs-12 mb-3">
                                                Marking this tuition as <strong>Completed</strong> will automatically remove all upcoming scheduled classes from both Student & Faculty calendars from this date onwards, cancel Google Meet links & daily reminders, and calculate fees strictly up to this completion date. <strong>Faculty study materials and class notes remain accessible to the student for revision.</strong>
                                            </p>

                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label for="completed_date" class="form-label fw-semibold text-dark fs-13 mb-1">
                                                        Completion Date <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-white border-end-0"><i class="ti ti-calendar text-muted"></i></span>
                                                        <input type="date" class="form-control border-start-0 fs-13" id="completed_date" name="completed_date"
                                                               value="{{ old('completed_date', $tuition->completed_date ? $tuition->completed_date->format('Y-m-d') : date('Y-m-d')) }}">
                                                    </div>
                                                    <small class="text-muted fs-11">Classes on or after this date will be removed.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dropped Details Sub-Panel (Visible only when Dropped is selected) -->
                                    <div id="dropped_details_container" class="col-md-12 mt-2 {{ old('status', $tuition->status) === 'dropped' ? '' : 'd-none' }}">
                                        <div class="p-3 rounded-3 border border-secondary border-opacity-25 bg-secondary-subtle bg-opacity-25">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="ti ti-alert-circle text-secondary fs-18"></i>
                                                <span class="fw-bold text-dark fs-14">Dropped / Discontinuation Settings</span>
                                            </div>
                                            <p class="text-muted fs-12 mb-3">
                                                Marking this tuition as <strong>Dropped</strong> will automatically remove all upcoming scheduled classes from both Student & Faculty calendars from this date onwards, cancel Google Meet links & daily reminders, and calculate fees strictly up to this dropped date.
                                            </p>

                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label for="dropped_date" class="form-label fw-semibold text-dark fs-13 mb-1">
                                                        Dropped Effective Date <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-white border-end-0"><i class="ti ti-calendar text-muted"></i></span>
                                                        <input type="date" class="form-control border-start-0 fs-13" id="dropped_date" name="dropped_date"
                                                               value="{{ old('dropped_date', $tuition->dropped_date ? $tuition->dropped_date->format('Y-m-d') : date('Y-m-d')) }}">
                                                    </div>
                                                    <small class="text-muted fs-11">Classes on or after this date will be removed.</small>
                                                </div>
                                                <div class="col-md-8">
                                                    <label for="drop_reason" class="form-label fw-semibold text-dark fs-13 mb-1">
                                                        Reason for Dropping (Optional)
                                                    </label>
                                                    <input type="text" class="form-control fs-13" id="drop_reason" name="drop_reason"
                                                           placeholder="e.g. Student relocated, completed syllabus early, discontinued by parent"
                                                           value="{{ old('drop_reason', $tuition->drop_reason) }}">
                                                    <small class="text-muted fs-11">Internal record note for why this subject was dropped.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Academic & Subject Details -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-school me-2 text-primary fs-18"></i> 2. Academic & Course Information
                        </h6>
                        <span class="badge bg-light text-muted border fs-11">Cascades Curriculum &rarr; Grade &rarr; Subject &rarr; Staff</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Curriculum -->
                            <div class="col-md-4">
                                <label for="curriculum" class="form-label fw-semibold fs-13">Curriculum <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-shield"></i></span>
                                    <select name="curriculum" id="curriculum" class="form-select @error('curriculum') is-invalid @enderror" required>
                                        <option value="">Select Curriculum</option>
                                        @foreach($curriculums as $c)
                                            <option value="{{ $c->name }}" {{ old('curriculum', $tuition->curriculum) == $c->name ? 'selected' : '' }}>
                                                {{ $c->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('curriculum')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Grade -->
                            <div class="col-md-4">
                                <label for="grade" class="form-label fw-semibold fs-13">Grade / Standard <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-device-floppy"></i></span>
                                    <select name="grade" id="grade" class="form-select @error('grade') is-invalid @enderror" required>
                                        <option value="">Select Grade</option>
                                        @foreach($grades as $g)
                                            <option value="{{ $g->name }}" {{ old('grade', $tuition->grade) == $g->name ? 'selected' : '' }}>
                                                {{ $g->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('grade')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Course Type -->
                            <div class="col-md-4">
                                <label for="course_type" class="form-label fw-semibold fs-13">Course Type</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-bookmarks"></i></span>
                                    <input type="text" name="course_type" id="course_type" class="form-control @error('course_type') is-invalid @enderror" value="{{ old('course_type', $tuition->course_type ?? 'Regular') }}" placeholder="e.g. Regular, Crash Course">
                                </div>
                                @error('course_type')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Subject Name (Select existing OR type custom) -->
                            <div class="col-md-12">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label for="subjects" class="form-label fw-semibold fs-13 mb-0">
                                        Subject Name <span class="text-danger">*</span>
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted fs-11">Choose configured subject or type custom:</small>
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 fs-11" id="btn_toggle_subject_mode">
                                            <i class="ti ti-pencil me-1"></i> Edit Custom Name
                                        </button>
                                    </div>
                                </div>

                                <div class="row g-2 align-items-center">
                                    <!-- Dropdown for configured subjects -->
                                    <div class="col-md-6" id="subject_dropdown_wrapper">
                                        <select id="subject_dropdown" class="form-select">
                                            <option value="">-- Select from Configured Subjects --</option>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub->subject_name }}" {{ old('subjects', $tuition->subjects) == $sub->subject_name ? 'selected' : '' }}>
                                                    {{ $sub->subject_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Exact Subject input field -->
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="ti ti-book text-primary"></i></span>
                                            <input type="text" name="subjects" id="subjects" class="form-control fw-bold fs-14 @error('subjects') is-invalid @enderror" value="{{ old('subjects', $tuition->subjects) }}" placeholder="e.g. Mathematics, Physics" required>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted fs-11 mt-1 d-block">
                                    <i class="ti ti-info-circle me-1 text-primary"></i>Changing subject dynamically reloads qualified teaching staff matching this curriculum, grade, and subject.
                                </small>
                                @error('subjects')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Student Summary Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-user-check me-2 text-primary fs-18"></i> Student Information
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        @if($tuition->studentDetail)
                            <div class="text-center pb-3 border-bottom mb-3">
                                <div class="avatar avatar-xl bg-primary-subtle text-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="ti ti-user fs-28"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ $tuition->studentDetail->student_name }}</h6>
                                <span class="badge bg-primary text-white fw-bold px-2 py-1 fs-12 font-monospace">
                                    <i class="ti ti-id me-1"></i>{{ $tuition->studentDetail->enrollment_number }}
                                </span>
                            </div>

                            <div class="fs-13">
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted"><i class="ti ti-phone me-1"></i> Phone:</span>
                                    <span class="fw-semibold text-dark">{{ $tuition->studentDetail->phone_number ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted"><i class="ti ti-mail me-1"></i> Email:</span>
                                    <span class="fw-semibold text-dark text-truncate" style="max-width: 170px;" title="{{ $tuition->studentDetail->email }}">{{ $tuition->studentDetail->email ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted"><i class="ti ti-users me-1"></i> Parent:</span>
                                    <span class="fw-semibold text-dark">{{ $tuition->studentDetail->parent_name ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-bottom">
                                    <span class="text-muted"><i class="ti ti-map-pin me-1"></i> Location:</span>
                                    <span class="fw-semibold text-dark">{{ $tuition->studentDetail->location ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-2 d-grid gap-2">
                                <a href="{{ route('admin.students.show', $tuition->studentDetail->id) }}" class="btn btn-outline-primary btn-sm fw-semibold" target="_blank">
                                    <i class="ti ti-external-link me-1"></i> View Full Student Profile
                                </a>
                                @if($tuition->application_id)
                                    <a href="{{ route('admin.application.show', $tuition->application_id) }}" class="btn btn-light btn-sm fw-semibold text-secondary border" target="_blank">
                                        <i class="ti ti-file-text me-1"></i> View Application
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="ti ti-user-x fs-36 text-secondary mb-2 d-block"></i>
                                <p class="mb-0">No student profile linked directly to this record.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Section 3: Staff & Batch Assignment (FULL COL-12) -->
            <div class="col-12">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-users me-2 text-primary fs-18"></i> 3. Faculty & Batch Allotment
                        </h6>
                        <span id="faculty_count_badge" class="badge bg-success-subtle text-success fs-11 border border-success-subtle">
                            <i class="ti ti-check me-1"></i>{{ $faculties->count() }} Staff Qualified for {{ $tuition->subjects }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Assigned Batch / Mode -->
                            <div class="col-md-4">
                                <label for="batch_id" class="form-label fw-semibold fs-13">Tuition Delivery Mode / Batch</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-stack-2"></i></span>
                                    <select name="batch_id" id="batch_id" class="form-select @error('batch_id') is-invalid @enderror">
                                        <option value="" {{ empty($currentBatchId) ? 'selected' : '' }}>
                                            👤 Individual (1-on-1 Tuition / Custom Schedule)
                                        </option>
                                        @foreach($batches as $b)
                                            @php
                                                $bCount = $b->tuitionSubjects ? $b->tuitionSubjects->count() : 0;
                                                $bFacName = $b->faculty->user->name ?? $b->faculty->faculty_code ?? '';
                                                $bSched = $b->formatted_schedule;
                                            @endphp
                                            <option value="{{ $b->id }}" 
                                                data-faculty-id="{{ $b->faculty_id ?? '' }}"
                                                data-faculty-name="{{ $bFacName }}"
                                                data-schedule="{{ $bSched }}"
                                                {{ old('batch_id', $currentBatchId) == $b->id ? 'selected' : '' }}>
                                                👥 [{{ $b->batch_code }}] {{ $b->batch_name }} ({{ $bCount }}/{{ $b->max_students }} Enrolled){{ $bFacName ? ' • ' . $bFacName : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <small class="text-muted fs-11 mt-1 d-block" id="batch_help_text">
                                    Selecting a batch locks the student to the batch timetable. Choose <strong>Individual</strong> for custom weekly 1-on-1 schedules.
                                </small>
                                @error('batch_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Assigned Faculty / Tutor -->
                            <div class="col-md-5">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label for="faculty_id" class="form-label fw-semibold fs-13 mb-0">Assigned Faculty / Tutor</label>
                                    <span id="faculty_view_schedule_link_wrap" class="{{ $tuition->faculty_id ? '' : 'd-none' }}">
                                        <a href="{{ $tuition->faculty_id ? route('admin.faculty.schedule', $tuition->faculty_id) : 'javascript:void(0);' }}" id="faculty_view_schedule_link" class="fs-11 text-primary text-decoration-none fw-semibold" target="_blank">
                                            <i class="ti ti-calendar-time me-0.5"></i> View Staff Time Sheet &rarr;
                                        </a>
                                    </span>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-user-star"></i></span>
                                    <select name="faculty_id" id="faculty_id" class="form-select @error('faculty_id') is-invalid @enderror">
                                        <option value="">-- Select Qualified Tutor / Faculty --</option>
                                        @foreach($faculties as $fac)
                                            <option value="{{ $fac->id }}" {{ old('faculty_id', $tuition->faculty_id) == $fac->id ? 'selected' : '' }}>
                                                {{ $fac->user->name ?? $fac->faculty_code }} ({{ $fac->faculty_code }}) &bull; {{ $fac->qualification ?? 'Tutor' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="faculty_note" class="mt-1">
                                    <small class="text-muted fs-11 d-block">
                                        <i class="ti ti-filter me-1 text-primary"></i>Qualified staff teaching <strong>{{ $tuition->subjects }}</strong>.
                                    </small>
                                </div>
                                @error('faculty_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Joined Date -->
                            <div class="col-md-3">
                                <label for="joined_date" class="form-label fw-semibold fs-13">Enrolment / Joined Date</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-calendar"></i></span>
                                    <input type="date" name="joined_date" id="joined_date" class="form-control @error('joined_date') is-invalid @enderror" value="{{ old('joined_date', $tuition->joined_date ? \Carbon\Carbon::parse($tuition->joined_date)->format('Y-m-d') : '') }}">
                                </div>
                                @error('joined_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Batch Schedule Banner (shown when a batch is chosen) -->
                            <div class="col-md-12 d-none" id="batch_schedule_box">
                                <div class="p-3 bg-light-primary rounded-3 border border-primary-subtle d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="ti ti-clock-check fs-22 text-primary"></i>
                                        <div>
                                            <span class="fw-bold text-dark fs-13 d-block">Fixed Batch Timings Applied</span>
                                            <span class="text-primary fs-12 fw-semibold" id="batch_schedule_text">Schedule</span>
                                        </div>
                                    </div>
                                    <span class="badge bg-primary text-white fs-11 px-2.5 py-1">Batch Enrolment Mode</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Weekly Class Schedule (Calendar Time Slot Picker) (FULL COL-12) -->
            <div class="col-12">
                <div class="card shadow-sm border-0 mb-4" id="schedule_section">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="ti ti-calendar-time me-2 text-primary fs-18"></i> 4. Weekly Class Schedule & Time Sheet
                            </h6>
                            <p class="text-muted fs-12 mb-0">
                                Click cells in the timetable or use Quick Add to assign weekly days and class hours.
                            </p>
                            @php
                                $studentPrefTime = $tuition->studentDetail->preferred_time ?? $tuition->application->preferred_time ?? null;
                            @endphp
                            @if(!empty($studentPrefTime))
                                <div class="mt-1 d-inline-flex align-items-center bg-light border border-success-subtle px-2 py-1 rounded fs-12 text-dark">
                                    <i class="ti ti-clock-check text-success me-1 fs-14"></i>
                                    <strong class="text-success me-1">Student Available Time:</strong> {{ $studentPrefTime }}
                                </div>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1.5 py-1 px-2.5 fs-12 open-student-schedule-modal" data-bs-toggle="modal" data-bs-target="#studentScheduleModal">
                                <i class="ti ti-calendar-user fs-15"></i> View Student Availability
                            </button>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-11 px-2 py-1 d-none" id="timing_required_badge">
                                <i class="ti ti-alert-circle me-1"></i>Timing Selection Required
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 px-2 py-1" id="total_slots_badge">
                                <i class="ti ti-clock me-1"></i>0 hrs / week
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="btn_clear_slots">
                                <i class="ti ti-trash me-1"></i> Clear Timetable
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <!-- Quick Add Slot Controls -->
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="row g-2 align-items-center">
                                <div class="col-auto">
                                    <span class="fw-bold fs-12 text-dark"><i class="ti ti-bolt me-1 text-warning"></i> Quick Add Slot:</span>
                                </div>
                                <div class="col-md-3">
                                    <select id="quick_day" class="form-select form-select-sm">
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                        <option value="Sunday">Sunday</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select id="quick_slot" class="form-select form-select-sm">
                                        @foreach($commonHours as $s)
                                            <option value="{{ $s }}">{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-sm btn-primary fw-semibold" id="btn_quick_add">
                                        <i class="ti ti-plus me-1"></i> Add Hour Slot
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Selected Slots Chips Display -->
                        <div class="mb-3">
                            <label class="form-label fs-12 fw-bold text-dark mb-1">Assigned Weekly Time Slots:</label>
                            <div id="selected_slots_chips" class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="text-muted fs-12 fst-italic">No weekly slots selected yet. Click cells below to select.</span>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="d-flex align-items-center gap-3 fs-11 flex-wrap mb-2 p-2 bg-white rounded border">
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-success fw-bold">Selected for this Tuition</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-primary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-primary fw-semibold">Busy (Faculty Batch Class)</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-danger fw-semibold">Overlap Conflict</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px;"></span>
                                <span class="text-warning-emphasis fw-semibold">Busy (Faculty 1-on-1 Student)</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-success text-white px-1.5 py-0.5 me-1.5 rounded-pill fs-10 fw-bold">Available</span>
                                <span class="text-success fw-semibold">Faculty Available</span>
                            </span>
                            <span class="d-inline-flex align-items-center">
                                <span class="badge bg-secondary p-1 me-1.5 rounded-circle" style="width: 8px; height: 8px; opacity: 0.6;"></span>
                                <span class="text-muted">Faculty Unavailable</span>
                            </span>
                        </div>

                        <!-- Weekly Calendar Grid Table -->
                        <div class="table-responsive border rounded-3" style="max-height: 520px; overflow-y: auto;">
                            <table class="table table-bordered table-sm align-middle text-center mb-0 fs-12 schedule-edit-table" id="calendar_table">
                                <thead class="table-light sticky-top z-1">
                                    <tr>
                                        <th style="width: 110px;" class="py-2 text-secondary">Hour Slot</th>
                                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                            <th class="py-2 text-dark fw-bold" style="min-width: 105px;">{{ $dayName }}</th>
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
                                                <td class="calendar-cell p-1" 
                                                    data-day="{{ $dayName }}" 
                                                    data-slot="{{ $slot }}">
                                                    <div class="slot-box rounded p-1 text-center cursor-pointer transition-all slot-free">
                                                        <span class="slot-text text-muted">Free</span>
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Hidden Inputs for Form Submission -->
                        <div id="hidden_schedules_inputs">
                            <!-- Dynamic hidden inputs injected by JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Meet Classroom Card -->
            <div class="col-lg-4">
                @php
                    $meet = $tuition->effective_meet_link;
                    $isBatchMeet = $tuition->batches->isNotEmpty() && $tuition->batches->first()->googleMeetLink;
                @endphp
                <div class="card shadow-sm border-0 mb-4 h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-video me-2 text-danger fs-18"></i> Google Meet Classroom
                        </h6>
                        @if($meet && $meet->isReal())
                            @if($meet->isValid())
                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-11">
                                    <i class="ti ti-check me-1"></i>Active Real Link ({{ $meet->daysRemaining() }}d)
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
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        @if($meet && $meet->isReal())
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-{{ $isBatchMeet ? 'primary' : 'info' }}-subtle text-{{ $isBatchMeet ? 'primary' : 'info' }} border border-{{ $isBatchMeet ? 'primary' : 'info' }}-subtle fs-11">
                                        <i class="ti ti-{{ $isBatchMeet ? 'users' : 'user' }} me-1"></i>{{ $isBatchMeet ? 'Batch Classroom' : '1-on-1 Tuition' }}
                                    </span>
                                    <span class="badge bg-light text-dark font-monospace fs-11 border">{{ $meet->meet_code }}</span>
                                </div>

                                <div class="p-2.5 rounded-3 bg-light border mb-3">
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace fs-12 bg-white" value="{{ $meet->meet_link }}" readonly id="tuition_meet_url_input">
                                        <button class="btn btn-outline-secondary btn-sm" type="button" onclick="navigator.clipboard.writeText('{{ $meet->meet_link }}'); this.innerHTML='<i class=\'ti ti-check text-success\'></i> Copied!'; setTimeout(() => this.innerHTML='<i class=\'ti ti-copy\'></i>', 2000);">
                                            <i class="ti ti-copy"></i>
                                        </button>
                                        <a href="{{ route('meet.join', $meet->id) }}" target="_blank" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                            <i class="ti ti-external-link"></i> Test
                                        </a>
                                    </div>
                                </div>

                                <div class="fs-12 text-muted mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span><i class="ti ti-calendar me-1"></i>Valid From:</span>
                                        <strong>{{ optional($meet->valid_from)->format('d M Y') ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span><i class="ti ti-calendar-event me-1"></i>Valid Until:</span>
                                        <strong>{{ optional($meet->valid_until)->format('d M Y') ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span><i class="ti ti-clock-hour-4 me-1"></i>Validity Period:</span>
                                        <span>{{ $meet->validity_months }} Months</span>
                                    </div>
                                </div>

                                <div class="alert alert-light border py-2 px-3 fs-11 text-muted mb-3">
                                    <i class="ti ti-shield-check text-success me-1"></i>
                                    Only assigned faculty & this enrolled student can access this classroom link.
                                </div>
                            </div>

                            <a href="{{ route('admin.meetings.index', ['search' => $tuition->studentDetail->student_name ?? $tuition->subjects]) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="ti ti-settings me-1"></i>Manage / Renew Link in Hub
                            </a>
                        @elseif($meet)
                            <div class="text-center py-3">
                                <i class="ti ti-clock-pause fs-32 text-warning mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1 fs-14">Google Meet Not Generated Yet</h6>
                                <p class="text-muted fs-12 mb-3">No live Google Meet room has been created for this tuition subject yet. Click below to generate an authentic room via Google Calendar API.</p>
                                <form action="{{ route('admin.meetings.generate_real', $meet->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="ti ti-sparkles me-1"></i> Generate Real Meet Link Now
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="ti ti-video-off fs-32 text-muted mb-2 d-block"></i>
                                <p class="text-muted fs-12 mb-3">No persistent meeting link created yet. Links are automatically generated when a faculty is assigned, or you can provision one from the Meetings Hub.</p>
                                <a href="{{ route('admin.meetings.index') }}" class="btn btn-sm btn-primary">
                                    <i class="ti ti-plus me-1"></i>Provision in Meetings Hub
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Student Summary Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-user me-2 text-primary fs-18"></i> Student Summary
                        </h6>
                    </div>
                    <div class="card-body p-4 fs-13 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">
                                    {{ strtoupper(substr($tuition->studentDetail->student_name ?? 'S', 0, 2)) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $tuition->studentDetail->student_name ?? 'N/A' }}</h6>
                                    <span class="text-muted fs-11 font-monospace">{{ $tuition->studentDetail->enrollment_number ?? '' }}</span>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-0 fs-12 text-muted">
                                <li class="py-2 d-flex justify-content-between border-bottom">
                                    <span>Curriculum:</span>
                                    <strong class="text-dark">{{ $tuition->curriculum ?? 'N/A' }}</strong>
                                </li>
                                <li class="py-2 d-flex justify-content-between border-bottom">
                                    <span>Grade / Class:</span>
                                    <strong class="text-dark">{{ $tuition->grade ?? 'N/A' }}</strong>
                                </li>
                                <li class="py-2 d-flex justify-content-between border-bottom">
                                    <span>Subject:</span>
                                    <strong class="text-primary">{{ $tuition->subjects }}</strong>
                                </li>
                                <li class="py-2 d-flex justify-content-between">
                                    <span>Joined Date:</span>
                                    <strong class="text-dark">{{ optional($tuition->joined_date)->format('d M Y') ?? 'N/A' }}</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Tuition Fee Details Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-currency-rupee me-2 text-primary fs-18"></i> 5. Tuition Fee Details
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Monthly Fee (Row 1) -->
                            <div class="col-12">
                                <label for="monthly_fee" class="form-label fw-semibold fs-13">Monthly Fee (₹)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white fw-bold">₹</span>
                                    <input type="number" step="0.01" min="0" name="monthly_fee" id="monthly_fee" class="form-control @error('monthly_fee') is-invalid @enderror" value="{{ old('monthly_fee', $tuition->monthly_fee) }}" placeholder="0.00">
                                </div>
                                @error('monthly_fee')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Hourly Fee (Row 2) -->
                            <div class="col-12">
                                <label for="hourly_fee" class="form-label fw-semibold fs-13">Hourly Fee (₹)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white fw-bold">₹</span>
                                    <input type="number" step="0.01" min="0" name="hourly_fee" id="hourly_fee" class="form-control @error('hourly_fee') is-invalid @enderror" value="{{ old('hourly_fee', $tuition->hourly_fee) }}" placeholder="0.00">
                                </div>
                                @error('hourly_fee')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Action Buttons (FULL COL-12) -->
            <div class="col-12">
                <div class="d-flex flex-column gap-2 mb-5">
                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary btn-md fw-bold px-4" id="btn_save_tuition">
                            <i class="ti ti-device-floppy me-1"></i> Save Changes & Update Tuition
                        </button>
                        <a href="{{ route('admin.tuition.index') }}" class="btn btn-outline-secondary btn-md px-4">
                            Cancel
                        </a>
                    </div>
                    <div id="save_timing_warning" class="text-danger fs-12 fw-semibold d-none">
                        <i class="ti ti-alert-circle me-1"></i> Staff is selected. Please select at least one weekly class timing slot to enable saving.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@php
    $modalStudentName = $tuition->studentDetail->student_name ?? $tuition->application->student_name ?? 'Student';
    $modalEnrollment = $tuition->studentDetail->enrollment_number ?? $tuition->application->enrollment_number ?? null;
    $modalAppCode = $tuition->application->application_code ?? ('TS-' . $tuition->id);
    $modalCurriculum = $tuition->curriculum ?? $tuition->studentDetail->curriculum ?? $tuition->application->curriculum ?? 'Standard';
    $modalGrade = $tuition->grade ?? $tuition->studentDetail->grade ?? $tuition->application->grade ?? 'N/A';
    $modalTimezone = $tuition->studentDetail->timezone ?? $tuition->application->timezone ?? 'IST (GMT+5:30)';
    $modalPrefTime = $tuition->studentDetail->preferred_time ?? $tuition->application->preferred_time ?? null;
    $modalInitial = strtoupper(substr($modalStudentName, 0, 1));
@endphp

<!-- Student Availability & Committed Class Schedule Modal -->
<div class="modal fade" id="studentScheduleModal" tabindex="-1" aria-labelledby="studentScheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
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
                            Weekly breakdown of classes already committed by <strong>{{ $modalStudentName }}</strong> to prevent overlapping.
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold">
                        {{ $modalEnrollment ? ('Enrollment #' . $modalEnrollment) : $modalAppCode }}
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
                                        {{ $modalInitial }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-14" id="modal_student_name">{{ $modalStudentName }}</div>
                                        <small class="text-muted fs-11" id="modal_student_id_text">
                                            {{ $modalEnrollment ? ('Enrollment #' . $modalEnrollment) : $modalAppCode }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 border-end-md">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Target Curriculum & Grade</small>
                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                    <span class="badge bg-white text-dark border fs-11 fw-semibold">{{ $modalCurriculum }}</span>
                                    <span class="badge bg-white text-primary border fs-11 fw-semibold">{{ $modalGrade }}</span>
                                    <span class="badge bg-white text-secondary border fs-11">{{ $tuition->course_type ?? 'Standard' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Timezone & Preferred Hours</small>
                                <div class="fs-12 text-dark fw-semibold text-truncate">
                                    <i class="ti ti-world text-primary me-1"></i> <span id="modal_student_timezone">{{ $modalTimezone }}</span>
                                </div>
                                @if(!empty($modalPrefTime))
                                    <div class="fs-12 text-success fw-bold text-truncate mt-0.5">
                                        <i class="ti ti-clock-check me-1"></i> Pref: {{ $modalPrefTime }}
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
                            <i class="ti ti-school me-1.5 text-primary"></i> Active Committed Subjects & Batches for {{ $modalStudentName }}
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
                    <i class="ti ti-bulb text-warning me-1"></i> <strong>Pro-Tip:</strong> Slots marked in blue (Batch) or yellow (1-on-1) cannot be allocated for new subjects to prevent student overlap.
                </div>
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-semibold" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.cursor-pointer { cursor: pointer; }
.transition-all { transition: all 0.15s ease-in-out; }
.slot-box {
    min-height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 500;
}
.slot-free {
    background-color: #f8fafc;
    border: 1px dashed #cbd5e1;
    color: #64748b;
}
.slot-free:hover {
    background-color: #e2e8f0;
    border-color: #94a3b8;
    color: #1e293b;
}
.slot-selected {
    background-color: #10b981 !important;
    border: 1px solid #059669 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.slot-selected .slot-text,
.slot-selected .slot-text *,
.slot-selected span,
.slot-selected i {
    color: #ffffff !important;
    font-weight: 700 !important;
    opacity: 1 !important;
}
.slot-occupied-batch {
    background-color: #eff6ff !important;
    border: 1px solid #93c5fd !important;
    color: #1d4ed8 !important;
    cursor: not-allowed !important;
    font-size: 10px;
    font-weight: 700;
}
.slot-occupied-tuition {
    background-color: #fef3c7 !important;
    border: 1px solid #fde047 !important;
    color: #b45309 !important;
    cursor: not-allowed !important;
    font-size: 10px;
    font-weight: 600;
}
.slot-occupied-overlap {
    background-color: #fff5f5 !important;
    border: 1px dashed #fca5a5 !important;
    color: #dc2626 !important;
    cursor: not-allowed !important;
    font-size: 10px;
    weight: 600;
}
.slot-selected-overlap {
    background-color: #fff1f2 !important;
    border: 1px dashed #fda4af !important;
    color: #e11d48 !important;
    cursor: not-allowed !important;
    font-size: 10px;
    font-weight: 600;
}
.slot-faculty-available {
    background-color: #16a34a !important;
    border: 1px solid #15803d !important;
    color: #ffffff !important;
    cursor: pointer;
}
.slot-faculty-available:hover {
    background-color: #15803d !important;
    border-color: #166534 !important;
    color: #ffffff !important;
}
.slot-faculty-available .slot-text,
.slot-faculty-available .slot-text *,
.slot-faculty-available span,
.slot-faculty-available i {
    color: #ffffff !important;
    font-weight: 600;
}
.slot-demo-notice {
    border: 1.5px dashed #fbbf24 !important;
}
.slot-demo-notice .demo-notice-sub {
    color: #fef3c7 !important;
    font-size: 9px;
    display: block;
    line-height: 1.1;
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
.slot-badge-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.6rem;
    font-size: 0.8rem;
    font-weight: 600;
    border-radius: 50px;
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.slot-badge-chip .remove-chip {
    margin-left: 0.35rem;
    cursor: pointer;
    color: #047857;
    font-size: 13px;
}
.slot-badge-chip .remove-chip:hover {
    color: #dc2626;
}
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
.student-busy-badge {
    animation: fadeIn 0.2s ease-in-out;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Initial State Tracking & Per-Faculty Schedule Store
    const initialSchedules = {!! json_encode($existingSchedules) !!};
    let selectedSlots = JSON.parse(JSON.stringify(initialSchedules));
    const initialSlots = {!! json_encode(array_map(fn($s) => ($s['day'] ?? '') . '_' . ($s['time_slot'] ?? ''), $existingSchedules)) !!};
    const initialFacultyId = {{ $tuition->faculty_id ? (int)$tuition->faculty_id : 'null' }};
    const initialFacultyIdStr = initialFacultyId !== null ? String(initialFacultyId) : '';

    // Store per-faculty schedules selected in this session
    const facultySchedulesStore = {};
    if (initialFacultyIdStr) {
        facultySchedulesStore[initialFacultyIdStr] = JSON.parse(JSON.stringify(initialSchedules));
    }

    let facultyOccupiedMap = {};
    const tuitionId = {{ $tuition->id }};

    // DOM Elements
    const curriculumSelect = document.getElementById('curriculum');
    const gradeSelect = document.getElementById('grade');
    const subjectDropdown = document.getElementById('subject_dropdown');
    const subjectInput = document.getElementById('subjects');
    const btnToggleCustom = document.getElementById('btn_toggle_subject_mode');
    const facultySelect = document.getElementById('faculty_id');
    let currentFacultyId = facultySelect ? facultySelect.value.trim() : initialFacultyIdStr;
    const batchSelect = document.getElementById('batch_id');
    const scheduleSection = document.getElementById('schedule_section');
    const batchScheduleBox = document.getElementById('batch_schedule_box');
    const batchScheduleText = document.getElementById('batch_schedule_text');
    const facultyViewLinkWrap = document.getElementById('faculty_view_schedule_link_wrap');
    const facultyViewLink = document.getElementById('faculty_view_schedule_link');
    const facultyCountBadge = document.getElementById('faculty_count_badge');
    const calendarTable = document.getElementById('calendar_table');
    const hiddenInputsWrap = document.getElementById('hidden_schedules_inputs');
    const chipsContainer = document.getElementById('selected_slots_chips');
    const totalSlotsBadge = document.getElementById('total_slots_badge');
    const timingRequiredBadge = document.getElementById('timing_required_badge');
    const btnQuickAdd = document.getElementById('btn_quick_add');
    const btnClearSlots = document.getElementById('btn_clear_slots');
    const quickDaySelect = document.getElementById('quick_day');
    const quickSlotSelect = document.getElementById('quick_slot');
    const saveBtn = document.getElementById('btn_save_tuition');
    const saveTimingWarning = document.getElementById('save_timing_warning');
    const editTuitionForm = document.getElementById('edit_tuition_form');

    // Dynamic Save Button Validation
    function updateSaveButtonState() {
        if (!saveBtn) return;

        const isIndividualMode = !batchSelect.value;
        const hasFaculty = Boolean(facultySelect && facultySelect.value);
        const hasTiming = selectedSlots && selectedSlots.length > 0;

        // If in Individual 1-on-1 mode, a staff is selected, but timing is NOT selected
        const isTimingRequired = isIndividualMode && hasFaculty && !hasTiming;

        if (isTimingRequired) {
            saveBtn.disabled = true;
            saveBtn.classList.add('disabled');
            saveBtn.setAttribute('title', 'Please select at least one weekly class timing slot for the assigned staff before saving.');
            if (saveTimingWarning) {
                saveTimingWarning.classList.remove('d-none');
            }
            if (timingRequiredBadge) {
                timingRequiredBadge.classList.remove('d-none');
            }
        } else {
            saveBtn.disabled = false;
            saveBtn.classList.remove('disabled');
            saveBtn.removeAttribute('title');
            if (saveTimingWarning) {
                saveTimingWarning.classList.add('d-none');
            }
            if (timingRequiredBadge) {
                timingRequiredBadge.classList.add('d-none');
            }
        }
    }

    // 2. Status Radio Buttons UI Update
    document.querySelectorAll('input[name="status"]').forEach(input => {
        input.addEventListener('change', function () {
            document.querySelectorAll('.status-card').forEach(card => {
                card.classList.remove('border-success', 'bg-success-subtle', 'border-primary', 'bg-primary-subtle', 'border-secondary', 'bg-secondary-subtle', 'shadow-sm');
                card.classList.add('border-light', 'bg-light');
            });
            const parentCard = this.closest('.status-card');
            if (this.value === 'active') {
                parentCard.classList.remove('border-light', 'bg-light');
                parentCard.classList.add('border-success', 'bg-success-subtle', 'shadow-sm');
            } else if (this.value === 'completed') {
                parentCard.classList.remove('border-light', 'bg-light');
                parentCard.classList.add('border-primary', 'bg-primary-subtle', 'shadow-sm');
            } else if (this.value === 'dropped') {
                parentCard.classList.remove('border-light', 'bg-light');
                parentCard.classList.add('border-secondary', 'bg-secondary-subtle', 'shadow-sm');
            }

            const droppedContainer = document.getElementById('dropped_details_container');
            if (droppedContainer) {
                if (this.value === 'dropped') {
                    droppedContainer.classList.remove('d-none');
                } else {
                    droppedContainer.classList.add('d-none');
                }
            }

            const completedContainer = document.getElementById('completed_details_container');
            if (completedContainer) {
                if (this.value === 'completed') {
                    completedContainer.classList.remove('d-none');
                } else {
                    completedContainer.classList.add('d-none');
                }
            }
        });
    });

    // 3. Cascading Curriculum -> Grades
    curriculumSelect.addEventListener('change', function () {
        const curr = this.value;
        if (!curr) return;

        fetch(`{{ route('api.cascading.grades') }}?curriculum=${encodeURIComponent(curr)}`)
            .then(res => res.json())
            .then(data => {
                const currentGrade = gradeSelect.value;
                gradeSelect.innerHTML = '<option value="">Select Grade</option>';
                data.forEach(g => {
                    const opt = document.createElement('option');
                    opt.value = g.name;
                    opt.textContent = g.name;
                    if (g.name === currentGrade) opt.selected = true;
                    gradeSelect.appendChild(opt);
                });
                // Reload subjects & faculties
                reloadSubjects();
            })
            .catch(err => console.error('Error fetching grades:', err));
    });

    // 4. Cascading Grade -> Subjects
    gradeSelect.addEventListener('change', function () {
        reloadSubjects();
    });

    function reloadSubjects() {
        const curr = curriculumSelect.value;
        const grd = gradeSelect.value;
        if (!curr || !grd) return;

        fetch(`{{ route('api.cascading.subjects') }}?curriculum=${encodeURIComponent(curr)}&grade=${encodeURIComponent(grd)}`)
            .then(res => res.json())
            .then(data => {
                const currentSubj = subjectInput.value;
                subjectDropdown.innerHTML = '<option value="">-- Select from Configured Subjects --</option>';
                let matched = false;
                data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.subject_name;
                    opt.textContent = s.subject_name;
                    if (s.subject_name.toLowerCase() === currentSubj.toLowerCase()) {
                        opt.selected = true;
                        matched = true;
                    }
                    subjectDropdown.appendChild(opt);
                });
                // Reload faculties for current subject
                reloadFaculties();
            })
            .catch(err => console.error('Error fetching subjects:', err));
    }

    // 5. Subject Selection & Custom Name Editing
    subjectDropdown.addEventListener('change', function () {
        if (this.value) {
            subjectInput.value = this.value;
            reloadFaculties();
        }
    });

    let subjectInputTimeout = null;
    subjectInput.addEventListener('input', function () {
        clearTimeout(subjectInputTimeout);
        subjectInputTimeout = setTimeout(() => {
            // Check if matches an option in dropdown
            let matched = false;
            Array.from(subjectDropdown.options).forEach(opt => {
                if (opt.value.toLowerCase() === subjectInput.value.trim().toLowerCase()) {
                    opt.selected = true;
                    matched = true;
                }
            });
            if (!matched) {
                subjectDropdown.value = '';
            }
            reloadFaculties();
        }, 400);
    });

    btnToggleCustom.addEventListener('click', function () {
        subjectInput.focus();
        subjectInput.select();
    });

    // 6. Cascading Staff / Faculty strictly based on Subject
    function reloadFaculties() {
        const curr = curriculumSelect.value;
        const grd = gradeSelect.value;
        const subj = subjectInput.value.trim();

        if (!subj) {
            facultyCountBadge.textContent = 'Enter a subject';
            facultyCountBadge.className = 'badge bg-light text-muted border fs-11';
            return;
        }

        facultyCountBadge.innerHTML = '<i class="ti ti-loader me-1 spin"></i> Loading staff...';

        fetch(`{{ route('api.cascading.faculties') }}?curriculum=${encodeURIComponent(curr || '')}&grade=${encodeURIComponent(grd || '')}&subject=${encodeURIComponent(subj)}`)
            .then(res => res.json())
            .then(data => {
                const currentFacId = facultySelect.value;
                facultySelect.innerHTML = '<option value="">-- Select Qualified Tutor / Faculty --</option>';

                if (Array.isArray(data) && data.length > 0) {
                    facultyCountBadge.innerHTML = `<i class="ti ti-check me-1"></i>${data.length} Staff Qualified for ${subj}`;
                    facultyCountBadge.className = 'badge bg-success-subtle text-success border border-success-subtle fs-11';

                    data.forEach(f => {
                        const opt = document.createElement('option');
                        opt.value = f.id;
                        opt.textContent = `${f.name} (${f.faculty_code}) • ${f.qualification || 'Tutor'}`;
                        if (String(f.id) === String(currentFacId)) {
                            opt.selected = true;
                        }
                        facultySelect.appendChild(opt);
                    });
                } else {
                    facultyCountBadge.innerHTML = `<i class="ti ti-alert-circle me-1"></i>0 Staff Found for ${subj}`;
                    facultyCountBadge.className = 'badge bg-warning-subtle text-warning border border-warning-subtle fs-11';
                    
                    // Fallback option for current faculty if not in matching list
                    if (currentFacId) {
                        const opt = document.createElement('option');
                        opt.value = currentFacId;
                        opt.textContent = `Currently Assigned Faculty (#${currentFacId})`;
                        opt.selected = true;
                        facultySelect.appendChild(opt);
                    }
                }

                const facultyNote = document.getElementById('faculty_note');
                if (facultyNote) {
                    facultyNote.innerHTML = `<small class="text-muted fs-11 d-block"><i class="ti ti-filter me-1 text-primary"></i>Qualified staff teaching <strong>${subj}</strong>.</small>`;
                }

                // If faculty is selected, reload their schedule or trigger change
                if (facultySelect.value !== currentFacultyId) {
                    handleFacultyChange(facultySelect.value);
                } else if (facultySelect.value) {
                    loadFacultySchedule(facultySelect.value);
                } else {
                    facultyOccupiedMap = {};
                    renderCalendarGrid();
                    updateSaveButtonState();
                }
            })
            .catch(err => {
                console.error('Error fetching faculties:', err);
                facultyCountBadge.textContent = 'Staff list ready';
            });
    }

    // 7. Mode / Batch Change Handler
    batchSelect.addEventListener('change', function () {
        const isBatch = this.value !== '';
        if (isBatch) {
            const opt = this.options[this.selectedIndex];
            const bFacId = opt.getAttribute('data-faculty-id');
            const bFacName = opt.getAttribute('data-faculty-name');
            const bSchedule = opt.getAttribute('data-schedule');

            if (batchScheduleBox) batchScheduleBox.classList.remove('d-none');
            if (batchScheduleText) batchScheduleText.textContent = bSchedule || 'Schedule not set';

            // Auto-lock or assign faculty to batch faculty
            if (bFacId) {
                let facOpt = facultySelect.querySelector(`option[value="${bFacId}"]`);
                if (!facOpt) {
                    facOpt = document.createElement('option');
                    facOpt.value = bFacId;
                    facOpt.textContent = `✓ ${bFacName || 'Staff'} (Batch Faculty)`;
                    facultySelect.appendChild(facOpt);
                }
                facultySelect.value = bFacId;
                currentFacultyId = bFacId;
            }

            // In batch mode, hide the 1-on-1 schedule picker
            if (scheduleSection) scheduleSection.classList.add('d-none');
        } else {
            // Individual 1-on-1 Mode
            if (batchScheduleBox) batchScheduleBox.classList.add('d-none');
            if (scheduleSection) scheduleSection.classList.remove('d-none');

            // If faculty is selected, ensure timetable is loaded
            if (facultySelect.value) {
                loadFacultySchedule(facultySelect.value);
            }
        }
        updateSaveButtonState();
    });

    // 8. Faculty Change Handler -> Fetch Schedule and update timetable
    function handleFacultyChange(newFacId) {
        newFacId = (newFacId || '').toString().trim();
        const prevFacId = currentFacultyId;

        // Save current selectedSlots for previous faculty in session store if previous faculty existed
        if (prevFacId) {
            facultySchedulesStore[prevFacId] = JSON.parse(JSON.stringify(selectedSlots));
        }

        currentFacultyId = newFacId;

        if (newFacId) {
            if (facultyViewLinkWrap && facultyViewLink) {
                facultyViewLinkWrap.classList.remove('d-none');
                facultyViewLink.href = `/admin/faculty/${newFacId}/schedule`;
            }

            // If switching back to the old/initial staff without saving, restore initial saved schedule
            if (initialFacultyIdStr && newFacId === initialFacultyIdStr) {
                selectedSlots = JSON.parse(JSON.stringify(initialSchedules));
            } else if (facultySchedulesStore[newFacId]) {
                // If user previously selected slots for this new staff in this session, restore them
                selectedSlots = JSON.parse(JSON.stringify(facultySchedulesStore[newFacId]));
            } else {
                // When new staff is selected, clear timings so user selects new timings for this staff
                selectedSlots = [];
            }

            loadFacultySchedule(newFacId);
        } else {
            if (facultyViewLinkWrap) facultyViewLinkWrap.classList.add('d-none');
            facultyOccupiedMap = {};
            facultyOverlapMap = {};
            facultyDemoOverlapMap = {};
            facultyAvailableSlots = [];
            selectedSlots = [];
            renderCalendarGrid();
        }

        renderSelectedChips();
        syncHiddenInputs();
        updateSaveButtonState();
    }

    facultySelect.addEventListener('change', function () {
        handleFacultyChange(this.value);
    });

    let facultyAvailableSlots = [];
    let facultyOverlapMap = {};
    let facultyDemoOverlapMap = {};

    function confirmOneTimeDemoNotice(day, slot) {
        if (isSlotSelected(day, slot)) return true;
        const demoOv = facultyDemoOverlapMap[`${day}_${slot}`];
        if (!demoOv) return true;
        const demoSummary = (demoOv.demos || [demoOv.conflicting_with]).filter(Boolean).map(d => {
            const dt = d.demo_date ? ' on ' + d.demo_date : '';
            return '• ' + (d.title || 'Demo') + dt + ' (' + (d.time_slot || '') + ')';
        }).join('\n');
        return confirm('ℹ️ One-Time Demo Class Notice:\n\n' +
            'This tutor has an upcoming 30-min demo class on ' + day + ':\n' + demoSummary + '\n\n' +
            'Because a demo is only for that specific date, you can still assign this permanent weekly slot (and handle or reschedule only that single date if needed).\n\n' +
            'Do you want to select this permanent weekly slot?');
    }

    function loadFacultySchedule(facId) {
        if (!facId) return;
        fetch(`{{ url('api/faculty') }}/${facId}/schedule?exclude_tuition_id=${tuitionId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    facultyOccupiedMap = data.occupied_map || {};
                    facultyOverlapMap = data.overlap_map || {};
                    facultyDemoOverlapMap = data.demo_overlap_map || {};
                    facultyAvailableSlots = Array.isArray(data.available_slots) ? data.available_slots : [];
                } else {
                    facultyOccupiedMap = {};
                    facultyOverlapMap = {};
                    facultyDemoOverlapMap = {};
                    facultyAvailableSlots = [];
                }
                renderCalendarGrid();
                updateSaveButtonState();
            })
            .catch(err => {
                console.error('Error fetching faculty schedule:', err);
                facultyOccupiedMap = {};
                facultyOverlapMap = {};
                facultyDemoOverlapMap = {};
                facultyAvailableSlots = [];
                renderCalendarGrid();
                updateSaveButtonState();
            });
    }

    // 9. Calendar Rendering & Interactions
    function isSlotSelected(day, slot) {
        return selectedSlots.some(s => s.day === day && s.time_slot === slot);
    }

    // Time interval math helper for 30-min staggered overlap detection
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

    function toggleSlot(day, slot) {
        const index = selectedSlots.findIndex(s => s.day === day && s.time_slot === slot);
        if (index > -1) {
            selectedSlots.splice(index, 1);
        } else {
            // Check if slot overlaps with any already selected slot on the same day
            const conflict = selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert(`⚠️ Cannot select ${day} (${slot}): It overlaps with already selected slot ${day} (${conflict.time_slot}). Two class sessions cannot overlap on the same day.`);
                return false;
            }

            const parts = slot.split('-');
            selectedSlots.push({
                day: day,
                time_slot: slot,
                start_time: parts[0] ? parts[0].trim() : '',
                end_time: parts[1] ? parts[1].trim() : ''
            });
        }
        renderCalendarGrid();
        renderSelectedChips();
        syncHiddenInputs();
        updateSaveButtonState();
        return true;
    }

    function renderCalendarGrid() {
        const cells = calendarTable.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const box = cell.querySelector('.slot-box');
            const text = cell.querySelector('.slot-text');

            if (!box || !text) return;

            // Reset box & text classes
            box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all';
            text.className = 'slot-text';

            const key = `${day}_${slot}`;
            const occupied = facultyOccupiedMap[key];
            const overlap = facultyOverlapMap[key];
            const isSelected = isSlotSelected(day, slot);

            // Note: If slot is occupied by THIS same tuition, don't mark as occupied conflict
            const isOwnOccupied = occupied && occupied.tuition_subject_id && String(occupied.tuition_subject_id) === String(tuitionId);
            const isOwnOverlap = overlap && overlap.conflicting_with && String(overlap.conflicting_with.tuition_subject_id) === String(tuitionId);

            if (isSelected) {
                box.classList.add('slot-selected');
                text.className = 'slot-text text-white fw-bold';
                text.innerHTML = '<span class="text-white">✓ Selected</span>';
            } else if (occupied && !isOwnOccupied) {
                if (occupied.type === 'batch') {
                    box.classList.add('slot-occupied-batch');
                    text.textContent = 'Busy (Batch)';
                } else {
                    box.classList.add('slot-occupied-tuition');
                    text.textContent = 'Busy (1-on-1)';
                }
            } else if (overlap && !isOwnOccupied && !isOwnOverlap) {
                box.classList.add('slot-occupied-overlap');
                text.textContent = 'Overlap Conflict';
                box.title = overlap.message || 'Time Overlap Conflict with existing class';
            } else {
                // Check if this unselected cell collides with ANY currently selected slot on this day
                const conflictWithSelected = selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
                if (conflictWithSelected) {
                    box.classList.add('slot-selected-overlap');
                    text.textContent = 'Overlap Conflict';
                    box.title = `Overlap Conflict: Collides with selected ${day} (${conflictWithSelected.time_slot})`;
                } else {
                    const isAvail = facultyAvailableSlots.includes(key) || (String(facultySelect.value) === String(initialFacultyId) && initialSlots.includes(key));
                    const demoOverlap = facultyDemoOverlapMap[key];
                    if (isAvail && demoOverlap) {
                        const demoRef = demoOverlap.conflicting_with || {};
                        const demoDateTag = demoRef.demo_date ? ` (${demoRef.demo_date})` : '';
                        box.classList.add('slot-faculty-available', 'slot-demo-notice');
                        box.title = `Available for weekly class • 1-Time ${demoRef.title || 'Demo'}${demoDateTag} (${demoRef.time_slot || ''})`;
                        text.innerHTML = `<i class="ti ti-check me-0.5 text-white"></i> <span class="text-white">Available</span><span class="demo-notice-sub text-truncate" style="max-width: 95px;">1-Time ${demoRef.title || 'Demo'}${demoDateTag}</span>`;
                    } else if (isAvail) {
                        box.classList.add('slot-faculty-available');
                        text.innerHTML = '<i class="ti ti-check me-0.5 text-white"></i> <span class="text-white">Available</span>';
                    } else {
                        box.classList.add('slot-faculty-unavailable');
                        text.innerHTML = '<i class="ti ti-ban me-0.5"></i> Unavailable';
                    }
                }
            }
        });

        // Decorate timetable with student busy badges if schedule loaded
        decorateCalendarWithStudentSchedule(studentScheduleData);
    }

    // Calendar Cell Click
    calendarTable.addEventListener('click', function (e) {
        const cell = e.target.closest('.calendar-cell');
        if (!cell) return;

        const day = cell.getAttribute('data-day');
        const slot = cell.getAttribute('data-slot');
        const box = cell.querySelector('.slot-box');

        if (!box) return;

        if (box.classList.contains('slot-occupied-batch')) {
            alert(`⚠️ Cannot select: Faculty is busy teaching a Batch at ${day} (${slot}).`);
            return;
        }
        if (box.classList.contains('slot-occupied-tuition')) {
            alert(`⚠️ Cannot select: Faculty already has an individual 1-on-1 student at ${day} (${slot}).`);
            return;
        }
        if (box.classList.contains('slot-occupied-overlap')) {
            const ov = facultyOverlapMap[`${day}_${slot}`];
            alert(`⚠️ Cannot select: ${ov ? ov.message : 'This slot overlaps with faculty\'s existing scheduled class.'}`);
            return;
        }
        if (box.classList.contains('slot-selected-overlap')) {
            const conflictWithSelected = selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            const conflictSlot = conflictWithSelected ? conflictWithSelected.time_slot : '';
            
            const changeSlot = confirm(`⚠️ Overlap Conflict with current selection:\n\n${day} (${slot}) overlaps with already selected slot ${day} (${conflictSlot}).\n\nWould you like to remove ${conflictSlot} and select ${slot} instead?`);
            if (changeSlot && conflictWithSelected) {
                const cIdx = selectedSlots.findIndex(s => s.day === day && s.time_slot === conflictSlot);
                if (cIdx > -1) {
                    selectedSlots.splice(cIdx, 1);
                }
                if (studentScheduleData && studentScheduleData.committed_map) {
                    const studentCommitment = studentScheduleData.committed_map[day + '_' + slot];
                    if (studentCommitment) {
                        const stName = (studentScheduleData.student && studentScheduleData.student.name) ? studentScheduleData.student.name : 'The student';
                        const proceed = confirm('⚠️ Student Class Overlap Warning:\n\n' +
                            stName + ' is already committed to another class on ' + day + ' (' + slot + '):\n\n' +
                            '• Class: ' + (studentCommitment.subject || studentCommitment.title) + '\n' +
                            '• Mode: ' + (studentCommitment.type === 'batch' ? 'Batch Class' : '1-on-1 Tuition') + '\n' +
                            '• Staff: ' + (studentCommitment.faculty_name || 'Assigned Tutor') + '\n\n' +
                            'Scheduling this subject at the same time will cause an overlapping schedule for the student.\n\n' +
                            'Do you want to proceed and allocate this slot anyway?');
                        if (!proceed) {
                            renderCalendarGrid();
                            renderSelectedChips();
                            syncHiddenInputs();
                            return;
                        }
                    }
                }
                const parts = slot.split('-');
                selectedSlots.push({
                    day: day,
                    time_slot: slot,
                    start_time: parts[0] ? parts[0].trim() : '',
                    end_time: parts[1] ? parts[1].trim() : ''
                });
                renderCalendarGrid();
                renderSelectedChips();
                syncHiddenInputs();
                updateSaveButtonState();
                return;
            }
            return;
        }
        const isAllowedAvailCell = facultyAvailableSlots.includes(`${day}_${slot}`) || (String(facultySelect.value) === String(initialFacultyId) && initialSlots.includes(`${day}_${slot}`));
        if (box.classList.contains('slot-faculty-unavailable') && !box.classList.contains('slot-selected') && !isAllowedAvailCell) {
            alert(`⚠️ Cannot select this slot: Faculty has marked ${day} (${slot}) as Unavailable. Only Available (green) slots can be allocated.`);
            return;
        }

        // Check one-time upcoming demo notice (non-blocking warning)
        if (!confirmOneTimeDemoNotice(day, slot)) {
            return;
        }

        // Check student commitment conflict only when SELECTING a new slot
        if (!isSlotSelected(day, slot) && studentScheduleData && studentScheduleData.committed_map) {
            const studentCommitment = studentScheduleData.committed_map[day + '_' + slot];
            if (studentCommitment) {
                const stName = (studentScheduleData.student && studentScheduleData.student.name) ? studentScheduleData.student.name : 'The student';
                const proceed = confirm('⚠️ Student Class Overlap Warning:\n\n' +
                    stName + ' is already committed to another class on ' + day + ' (' + slot + '):\n\n' +
                    '• Class: ' + (studentCommitment.subject || studentCommitment.title) + '\n' +
                    '• Mode: ' + (studentCommitment.type === 'batch' ? 'Batch Class' : '1-on-1 Tuition') + '\n' +
                    '• Staff: ' + (studentCommitment.faculty_name || 'Assigned Tutor') + '\n\n' +
                    'Scheduling this subject at the same time will cause an overlapping schedule for the student.\n\n' +
                    'Do you want to proceed and allocate this slot anyway?');
                if (!proceed) {
                    return;
                }
            }
        }

        toggleSlot(day, slot);
    });

    // Quick Add Button
    btnQuickAdd.addEventListener('click', function () {
        const day = quickDaySelect.value;
        const slot = quickSlotSelect.value;

        const key = `${day}_${slot}`;
        const occ = facultyOccupiedMap[key];
        const ov = facultyOverlapMap[key];
        const isOwn = occ && occ.tuition_subject_id && String(occ.tuition_subject_id) === String(tuitionId);
        const isOwnOv = ov && ov.conflicting_with && String(ov.conflicting_with.tuition_subject_id) === String(tuitionId);

        if (occ && !isOwn) {
            alert(`⚠️ Conflict: Staff is already occupied on ${day} (${slot}) by ${occ.title || 'another session'}.`);
            return;
        }

        if (ov && !isOwn && !isOwnOv) {
            alert(`⚠️ Overlap Conflict: ${ov.message || 'Staff has an overlapping class schedule on ' + day + ' (' + slot + ').'}`);
            return;
        }

        if (!confirmOneTimeDemoNotice(day, slot)) {
            return;
        }

        // Check mutual conflict against already selected slots
        const selectedConflict = selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
        if (selectedConflict) {
            const replace = confirm(`⚠️ Overlap Conflict:\n\n${day} (${slot}) overlaps with already selected slot ${day} (${selectedConflict.time_slot}).\n\nWould you like to replace ${selectedConflict.time_slot} with ${slot}?`);
            if (replace) {
                const cIdx = selectedSlots.findIndex(s => s.day === day && s.time_slot === selectedConflict.time_slot);
                if (cIdx > -1) {
                    selectedSlots.splice(cIdx, 1);
                }
            } else {
                return;
            }
        }

        const isAllowedQuickAvail = facultyAvailableSlots.includes(key) || (String(facultySelect.value) === String(initialFacultyId) && initialSlots.includes(key));
        if (!isAllowedQuickAvail) {
            alert(`⚠️ Cannot add slot: Faculty has marked ${day} (${slot}) as Unavailable. Only Available (green) slots can be allocated.`);
            return;
        }

        // Check student commitment conflict
        if (studentScheduleData && studentScheduleData.committed_map) {
            const studentCommitment = studentScheduleData.committed_map[day + '_' + slot];
            if (studentCommitment) {
                const stName = (studentScheduleData.student && studentScheduleData.student.name) ? studentScheduleData.student.name : 'The student';
                const proceed = confirm('⚠️ Student Class Overlap Warning:\n\n' +
                    stName + ' is already committed to another class on ' + day + ' (' + slot + '):\n\n' +
                    '• Class: ' + (studentCommitment.subject || studentCommitment.title) + '\n' +
                    '• Mode: ' + (studentCommitment.type === 'batch' ? 'Batch Class' : '1-on-1 Tuition') + '\n' +
                    '• Staff: ' + (studentCommitment.faculty_name || 'Assigned Tutor') + '\n\n' +
                    'Scheduling this subject at the same time will cause an overlapping schedule for the student.\n\n' +
                    'Do you want to proceed and allocate this slot anyway?');
                if (!proceed) {
                    return;
                }
            }
        }

        if (!isSlotSelected(day, slot)) {
            toggleSlot(day, slot);
        }
    });

    // Clear Slots Button
    btnClearSlots.addEventListener('click', function () {
        if (selectedSlots.length === 0) return;
        window.commonConfirm({
            title: 'Clear Timings',
            message: 'Clear all selected weekly class timings?',
            confirmText: '<i class="ti ti-trash me-1"></i> Yes, Clear',
            confirmBtnClass: 'btn-danger',
            iconClass: 'ti ti-trash text-danger',
            onConfirm: function () {
                selectedSlots = [];
                renderCalendarGrid();
                renderSelectedChips();
                syncHiddenInputs();
                updateSaveButtonState();
            }
        });
    });

    // Render Selected Chips
    function renderSelectedChips() {
        chipsContainer.innerHTML = '';
        if (selectedSlots.length === 0) {
            chipsContainer.innerHTML = '<span class="text-muted fs-12 fst-italic">No weekly slots selected yet. Click cells below to select.</span>';
            totalSlotsBadge.innerHTML = '<i class="ti ti-clock me-1"></i>0 hrs / week';
            return;
        }

        totalSlotsBadge.innerHTML = `<i class="ti ti-clock me-1"></i>${selectedSlots.length} hrs / week`;

        selectedSlots.forEach((s, idx) => {
            const chip = document.createElement('span');
            chip.className = 'slot-badge-chip';
            chip.innerHTML = `
                <span><strong>${s.day}</strong>: ${s.time_slot}</span>
                <span class="remove-chip" title="Remove slot" data-day="${s.day}" data-slot="${s.time_slot}">&times;</span>
            `;
            chip.querySelector('.remove-chip').addEventListener('click', function () {
                toggleSlot(s.day, s.time_slot);
            });
            chipsContainer.appendChild(chip);
        });
    }

    // Sync Hidden Inputs
    function syncHiddenInputs() {
        hiddenInputsWrap.innerHTML = '';
        selectedSlots.forEach((s, idx) => {
            const dayInput = document.createElement('input');
            dayInput.type = 'hidden';
            dayInput.name = `schedules[${idx}][day]`;
            dayInput.value = s.day;

            const slotInput = document.createElement('input');
            slotInput.type = 'hidden';
            slotInput.name = `schedules[${idx}][time_slot]`;
            slotInput.value = s.time_slot;

            const startInput = document.createElement('input');
            startInput.type = 'hidden';
            startInput.name = `schedules[${idx}][start_time]`;
            startInput.value = s.start_time || '';

            const endInput = document.createElement('input');
            endInput.type = 'hidden';
            endInput.name = `schedules[${idx}][end_time]`;
            endInput.value = s.end_time || '';

            hiddenInputsWrap.appendChild(dayInput);
            hiddenInputsWrap.appendChild(slotInput);
            hiddenInputsWrap.appendChild(startInput);
            hiddenInputsWrap.appendChild(endInput);
        });
    }

    // ==========================================
    // Student Availability & Committed Schedule
    // ==========================================
    let studentScheduleData = null;
    let isStudentScheduleLoading = false;

    function loadStudentSchedule(forceRefresh = false, callback = null) {
        if (studentScheduleData && !forceRefresh) {
            renderStudentScheduleModal(studentScheduleData);
            decorateCalendarWithStudentSchedule(studentScheduleData);
            if (callback) callback(studentScheduleData);
            return;
        }

        const loadingOverlay = document.getElementById('student_modal_loading');
        if (loadingOverlay) loadingOverlay.classList.remove('d-none');
        isStudentScheduleLoading = true;

        fetch('{{ route("api.tuition.student.schedule", $tuition->id) }}')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    studentScheduleData = data;
                    renderStudentScheduleModal(data);
                    decorateCalendarWithStudentSchedule(data);
                    if (callback) callback(data);
                } else {
                    console.error('Failed to load student schedule:', data.message);
                }
            })
            .catch(err => {
                console.error('Error loading student schedule:', err);
            })
            .finally(() => {
                isStudentScheduleLoading = false;
                if (loadingOverlay) loadingOverlay.classList.add('d-none');
            });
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

        // Student identity & timezone
        const nameEl = document.getElementById('modal_student_name');
        if (nameEl) nameEl.textContent = data.student.name;
        const idEl = document.getElementById('modal_student_id_text');
        if (idEl) idEl.textContent = data.student.enrollment_number ? ('Enrollment #' + data.student.enrollment_number) : data.student.application_code;
        const tzEl = document.getElementById('modal_student_timezone');
        if (tzEl) tzEl.textContent = data.student.timezone;

        // Stat counters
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

        // Render modal weekly timetable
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

        // Render active courses table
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

    function decorateCalendarWithStudentSchedule(data) {
        if (!data || !calendarTable) return;
        const cells = calendarTable.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const key = day + '_' + slot;
            const box = cell.querySelector('.slot-box');
            if (!box) return;

            // Clean up previous student indicators
            const oldBadge = box.querySelector('.student-busy-badge');
            if (oldBadge) oldBadge.remove();

            // Check student commitment
            const committed = (data.committed_map || {})[key];
            const overlap = (data.overlap_map || {})[key];

            if (committed) {
                const isBatch = committed.type === 'batch';
                const badge = document.createElement('span');
                badge.className = 'badge ' + (isBatch ? 'bg-primary text-white border border-primary-subtle' : 'bg-warning text-dark border border-warning-subtle') + ' fs-9 py-0.5 px-1 d-block mt-0.5 student-busy-badge text-truncate';
                badge.style.maxWidth = '100px';
                badge.title = 'Student Committed: ' + (committed.subject || committed.title) + ' with ' + (committed.faculty_name || 'Tutor');
                badge.innerHTML = isBatch 
                    ? '<i class="ti ti-users me-0.5"></i>Student Batch'
                    : '<i class="ti ti-user me-0.5"></i>Student 1-on-1';
                box.appendChild(badge);
            } else if (overlap) {
                const badge = document.createElement('span');
                badge.className = 'badge bg-danger-subtle text-danger border border-danger-subtle fs-9 py-0.5 px-1 d-block mt-0.5 student-busy-badge text-truncate';
                badge.style.maxWidth = '100px';
                badge.title = 'Student Overlap: ' + (overlap.message || 'Clashes with student class');
                badge.innerHTML = '<i class="ti ti-alert-triangle me-0.5"></i>Student Clash';
                box.appendChild(badge);
            }
        });
    }

    // Modal Trigger Listeners
    document.querySelectorAll('.open-student-schedule-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            loadStudentSchedule(false);
        });
    });

    // Initialize Everything
    renderSelectedChips();
    syncHiddenInputs();
    batchSelect.dispatchEvent(new Event('change'));

    // If initial faculty exists, load schedule
    if (facultySelect.value) {
        loadFacultySchedule(facultySelect.value);
    } else {
        renderCalendarGrid();
    }

    // Intercept form submission if staff is selected but timing is missing
    if (editTuitionForm) {
        editTuitionForm.addEventListener('submit', function (e) {
            const isIndividualMode = !batchSelect.value;
            const hasFaculty = Boolean(facultySelect && facultySelect.value);
            const hasTiming = selectedSlots && selectedSlots.length > 0;

            if (isIndividualMode && hasFaculty && !hasTiming) {
                e.preventDefault();
                alert('⚠️ Staff is selected. Please select at least one weekly class timing slot before saving changes.');
                if (scheduleSection) {
                    scheduleSection.scrollIntoView({ behavior: 'smooth' });
                }
                return false;
            }
        });
    }

    // Auto-fetch student schedule on page load
    loadStudentSchedule();

    // Initial Save Button State
    updateSaveButtonState();
});
</script>
@endsection
