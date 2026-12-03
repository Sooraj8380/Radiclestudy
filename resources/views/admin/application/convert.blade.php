@extends('admin.layout')

@section('content')
<div class="content">
@php
    $rawSubjectsList = $application->subjects_list ?? [];
    if (empty($rawSubjectsList) && !empty($application->subjects)) {
        if (is_array($application->subjects)) {
            $rawSubjectsList = $application->subjects;
        } elseif (is_string($application->subjects)) {
            $decoded = json_decode($application->subjects, true);
            $rawSubjectsList = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $application->subjects)));
        }
    }

    $subjectCatalogMap = isset($subjectCatalog) ? $subjectCatalog : collect();
    $facultiesList = isset($faculties) ? $faculties : collect();

    $tuitionSubjectsMap = ($application->relationLoaded('tuitionSubjects') && $application->tuitionSubjects)
        ? $application->tuitionSubjects->keyBy(function($item) { return strtolower(trim($item->subjects)); })
        : collect();

    $storedStatuses = is_array($application->subject_statuses) 
        ? $application->subject_statuses 
        : (is_string($application->subject_statuses) ? (json_decode($application->subject_statuses, true) ?? []) : []);

    $seenNames = [];
    $allDisplaySubjects = [];

    // Process subjects from application's subjects field
    foreach ($rawSubjectsList as $sName) {
        $trimmed = trim($sName);
        $key = strtolower($trimmed);
        if ($trimmed !== '' && !isset($seenNames[$key])) {
            $seenNames[$key] = true;
            $catalogEntry = $subjectCatalogMap->get($key);
            $tuitionEntry = $tuitionSubjectsMap->get($key);
            $assignedBatch = ($tuitionEntry && $tuitionEntry->relationLoaded('batches')) ? $tuitionEntry->batches->first() : ($tuitionEntry ? $tuitionEntry->batches()->first() : null);

            if ($tuitionEntry) {
                $subjStatus = $tuitionEntry->status ?? 'active';
                $isConverted = true;
            } else {
                $subjStatus = $storedStatuses[$trimmed] ?? ($storedStatuses[$key] ?? 'new');
                $isConverted = false;
            }

            $allDisplaySubjects[] = [
                'name'           => $trimmed,
                'code'           => $catalogEntry->subject_code ?? null,
                'description'    => $catalogEntry->description ?? null,
                'curriculum'     => $tuitionEntry->curriculum ?? $application->curriculum,
                'grade'          => $tuitionEntry->grade ?? $application->grade,
                'course_type'    => $tuitionEntry->course_type ?? ($application->course_type ?? 'Standard'),
                'status'         => $subjStatus,
                'is_converted'   => $isConverted,
                'tuition_record' => $tuitionEntry,
                'assigned_batch' => $assignedBatch,
            ];
        }
    }

    // Single-subject conversion only: filter to requested focus subject
    if (!empty($focusSubject)) {
        $filtered = array_filter($allDisplaySubjects, function($s) use ($focusSubject) {
            return strcasecmp($s['name'], trim($focusSubject)) === 0;
        });
        if (!empty($filtered)) {
            $allDisplaySubjects = array_values($filtered);
        }
    }

    $commonHours = \App\Models\Batch::getCommonHours();
@endphp

    <!-- Page Header & Breadcrumbs -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.application.show', $application->id) }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back to Application">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="ti ti-school me-1 text-success"></i> Convert to Tuition: <span class="text-primary">{{ $focusSubject ?? ($allDisplaySubjects[0]['name'] ?? '') }}</span>
                    <span class="badge bg-white text-primary border border-primary-subtle fs-12 fw-bold">
                        {{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}
                    </span>
                </h4>
                <p class="text-muted fs-12 mb-0 mt-0.5">Allocate tutor and weekly class schedule for <strong>{{ $focusSubject ?? ($allDisplaySubjects[0]['name'] ?? 'this subject') }}</strong> (Student: {{ $application->student_name }}).</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.application.show', $application->id) }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Application Details
            </a>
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

    @if (isset($errors) && $errors->any())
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

    <!-- Student Context Header Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-3 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Student Name & ID</small>
                    <div class="fw-bold text-dark fs-16">{{ $application->student_name }}</div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 fw-bold mt-1">
                        {{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}
                    </span>
                    @if(!empty($application->enrollment_number))
                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-bold mt-1">
                            #{{ $application->enrollment_number }}
                        </span>
                    @endif
                </div>

                <div class="col-lg-3 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Academic Target</small>
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="badge bg-light text-dark border fs-12 fw-semibold">{{ $application->curriculum }}</span>
                        <span class="badge bg-light text-primary border fs-12 fw-semibold">{{ $application->grade }}</span>
                    </div>
                    <div class="text-muted fs-12 mt-1">
                        Course: <strong>{{ $application->course_type ?? 'Standard Tuition' }}</strong>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Contact & Parent</small>
                    <div class="fs-13 text-dark fw-semibold">
                        <i class="ti ti-user me-1 text-secondary"></i> {{ $application->parent_name ?? 'N/A' }} 
                        @if($application->relationship) <span class="text-muted fs-11">({{ $application->relationship }})</span> @endif
                    </div>
                    <div class="fs-12 text-muted mt-0.5">
                        <i class="ti ti-phone me-1 text-primary"></i> {{ $application->phone_number ?? 'N/A' }}
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Location & Timezone</small>
                    <div class="fs-13 text-dark fw-semibold">
                        <i class="ti ti-map-pin me-1 text-danger"></i> {{ $application->location ?? 'N/A' }}, {{ $application->country ?? '' }}
                    </div>
                    <div class="fs-12 text-primary mt-0.5 fw-semibold">
                        <i class="ti ti-world me-1"></i> Timezone: {{ $application->timezone ?? 'IST (GMT+5:30)' }}
                    </div>
                    @if(!empty($application->preferred_time))
                        <div class="fs-12 text-dark mt-1 fw-semibold">
                            <i class="ti ti-clock-hour-4 me-1 text-success"></i> Pref. Time: <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-bold">{{ $application->preferred_time }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-12 text-secondary fw-semibold">
                    <i class="ti ti-info-circle text-primary me-1"></i> Check student's existing commitments across other subjects & batches before scheduling to avoid overlapping classes.
                </span>
            </div>
            <div>
                <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 py-1.5 d-inline-flex align-items-center gap-1.5 shadow-sm open-student-schedule-modal" data-bs-toggle="modal" data-bs-target="#studentScheduleModal" id="btn_open_student_schedule_header">
                    <i class="ti ti-calendar-user fs-16"></i> View Student Availability & Committed Schedule
                </button>
            </div>
        </div>
    </div>

    <!-- Individual Conversion Forms for Each Subject -->
    <div class="d-flex flex-column gap-4 mb-4">
        @foreach ($allDisplaySubjects as $sIdx => $subjItem)
            @php
                $sTrimmed = trim($subjItem['name']);
                $sCurr = $subjItem['curriculum'] ?? $application->curriculum;
                $sGrd  = $subjItem['grade'] ?? $application->grade;

                // Matching batches strictly for this curriculum, grade, and subject
                $matchingBatches = \App\Models\Batch::getMatchingBatches($sCurr, $sGrd, $sTrimmed);

                // Matching faculties strictly filtered by applied Curriculum, Grade, and Subject
                $matchingFaculties = \App\Models\Faculty::getMatchingFaculties($sCurr, $sGrd, $sTrimmed);

                $isConverted = $subjItem['is_converted'];
                $tuitionRecord = $subjItem['tuition_record'];
                $currentBatch = $subjItem['assigned_batch'];
                $existingFacultyId = $tuitionRecord ? $tuitionRecord->faculty_id : ($currentBatch ? $currentBatch->faculty_id : null);
                $existingHourlyFee = $tuitionRecord ? $tuitionRecord->hourly_fee : 0.00;
                $existingSchedules = $tuitionRecord && is_array($tuitionRecord->schedules) ? $tuitionRecord->schedules : [];
            @endphp

            <form action="{{ route('admin.application.subject_convert_tuition', $application->id) }}" 
                  method="POST" 
                  id="convert_subject_form_{{ $sIdx }}" 
                  class="convert-subject-form">
                @csrf
                <input type="hidden" name="subject" value="{{ $sTrimmed }}">

                <div class="card border shadow-sm rounded-3 overflow-hidden subject-card {{ $isConverted ? 'border-success-subtle bg-light-subtle' : '' }}" 
                     id="subject_card_{{ $sIdx }}" 
                     data-subject-index="{{ $sIdx }}" 
                     data-subject-name="{{ $sTrimmed }}">
                    
                    <!-- Subject Card Header -->
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge {{ $isConverted ? 'bg-success' : 'bg-primary' }} rounded-circle p-1 d-inline-flex align-items-center justify-content-center fs-12 fw-bold" style="width: 28px; height: 28px;">
                                {{ $loop->iteration }}
                            </span>
                            <div>
                                <h5 class="fw-bold text-dark mb-0 fs-16 d-inline-block">{{ $sTrimmed }}</h5>
                                @if($subjItem['code'])
                                    <span class="badge bg-light text-secondary border ms-1 fs-11">{{ $subjItem['code'] }}</span>
                                @endif
                                @if($isConverted)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 ms-2">
                                        <i class="ti ti-circle-check me-1"></i> Already Converted to Tuition
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11 ms-2">
                                        <i class="ti ti-clock me-1"></i> Not Converted Yet
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark border fs-12 px-2.5 py-1">
                                <i class="ti ti-bookmark me-1 text-primary"></i>{{ $sCurr }} &bull; {{ $sGrd }}
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fs-12 px-2.5 py-1">
                                {{ $subjItem['course_type'] }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- 1. Mode / Batch Selection -->
                            <div class="col-lg-5 col-md-12">
                                <label class="form-label fs-13 fw-bold text-dark mb-1">
                                    Tuition Mode / Batch <span class="text-danger">*</span>
                                </label>
                                <select name="batch_id" 
                                        id="mode_select_{{ $sIdx }}" 
                                        class="form-select fw-semibold fs-13 mode-select-trigger" 
                                        data-idx="{{ $sIdx }}" 
                                        required>
                                    <option value="individual" {{ (!$currentBatch) ? 'selected' : '' }}>
                                        👤 Individual (1-on-1 Tuition)
                                    </option>
                                    @if($matchingBatches->isNotEmpty())
                                        <optgroup label="✓ Matching Batches for {{ $sTrimmed }} ({{ $sCurr }} • {{ $sGrd }})">
                                            @foreach($matchingBatches as $mb)
                                                @php
                                                    $isFull = $mb->isFull();
                                                    $count = $mb->tuition_subjects_count ?? $mb->tuitionSubjects()->count();
                                                    $bFacId = $mb->faculty_id;
                                                    $bFacName = $mb->faculty && $mb->faculty->user ? $mb->faculty->user->name : '';
                                                    $bFacCode = $mb->faculty ? $mb->faculty->faculty_code : '';
                                                    $bFacQual = $mb->faculty && $mb->faculty->qualification ? ' - ' . $mb->faculty->qualification : '';
                                                    $bScheduleStr = !empty($mb->formatted_schedule) && $mb->formatted_schedule !== 'Schedule not set' ? $mb->formatted_schedule : 'No fixed schedule';
                                                    $isSelectedBatch = $currentBatch && $currentBatch->id == $mb->id;
                                                @endphp
                                                <option value="{{ $mb->id }}" 
                                                        data-faculty-id="{{ $bFacId }}" 
                                                        data-faculty-name="{{ $bFacName }}" 
                                                        data-faculty-code="{{ $bFacCode }}" 
                                                        data-faculty-qual="{{ $bFacQual }}"
                                                        data-schedule="{{ $bScheduleStr }}"
                                                        data-schedules-json="{{ json_encode($mb->batchSchedules ?? $mb->schedules ?? []) }}"
                                                        {{ $isSelectedBatch ? 'selected' : '' }}
                                                        {{ ($isFull && !$isSelectedBatch) ? 'disabled' : '' }}>
                                                    👥 [{{ $mb->batch_code }}] {{ $mb->batch_name }} ({{ $count }}/{{ $mb->max_students }} Enrolled){{ $bFacName ? ' • Staff: ' . $bFacName : ' • Unassigned Staff' }}{{ $bScheduleStr ? ' • Time: ' . $bScheduleStr : '' }}{{ $isFull ? ' - FULL' : '' }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>

                                @if($matchingBatches->isNotEmpty())
                                    <small class="text-success fs-11 d-block mt-1">
                                        <i class="ti ti-check me-0.5"></i><strong>{{ $matchingBatches->count() }}</strong> batch(es) available for {{ $sCurr }} &bull; {{ $sGrd }} &bull; {{ $sTrimmed }}
                                    </small>
                                @else
                                    <small class="text-muted fs-11 d-block mt-1">
                                        <i class="ti ti-info-circle me-0.5"></i>No open batch found for this subject. Individual (1-on-1) mode is active.
                                    </small>
                                @endif

                                <!-- Batch Schedule Info Badge (Shown only when batch is selected) -->
                                <div id="batch_schedule_box_{{ $sIdx }}" class="mt-2 p-2.5 bg-light rounded border {{ $currentBatch ? '' : 'd-none' }}">
                                    <div class="d-flex align-items-center text-primary fs-12 fw-bold mb-1">
                                        <i class="ti ti-clock me-1.5"></i> Fixed Batch Timing:
                                    </div>
                                    <div class="text-dark fs-12 fw-semibold" id="batch_schedule_text_{{ $sIdx }}">
                                        {{ $currentBatch ? $currentBatch->formatted_schedule : 'Schedule not set' }}
                                    </div>
                                    <small class="text-muted fs-11 d-block mt-1">
                                        * In Batch mode, schedule and tutor are determined by the batch configuration.
                                    </small>
                                </div>
                            </div>

                            <!-- 2. Faculty / Tutor Selection (STRICTLY filtered by student's applied course, grade, and subject) -->
                            <div class="col-lg-4 col-md-7">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label class="form-label fs-13 fw-bold text-dark mb-0">
                                        Assign Faculty / Tutor <span class="text-danger">*</span>
                                    </label>
                                    <span class="badge bg-light text-muted border fs-10" id="faculty_mode_badge_{{ $sIdx }}">
                                        Individual
                                    </span>
                                </div>

                                <select name="faculty_id" 
                                        id="faculty_select_{{ $sIdx }}" 
                                        class="form-select fw-semibold fs-13 faculty-select-trigger" 
                                        data-idx="{{ $sIdx }}" 
                                        required>
                                    <option value="">-- Select Matching Faculty / Tutor --</option>
                                    @if($matchingFaculties->isNotEmpty())
                                        @foreach($matchingFaculties as $mf)
                                            <option value="{{ $mf->id }}" {{ $existingFacultyId == $mf->id ? 'selected' : '' }}>
                                                ✓ {{ $mf->user->name ?? $mf->faculty_code }} ({{ $mf->faculty_code }}){{ !empty($mf->qualification) ? ' - ' . $mf->qualification : '' }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled selected>-- No matching staff available for {{ $sCurr }} • {{ $sGrd }} • {{ $sTrimmed }} --</option>
                                    @endif
                                </select>

                                <div id="faculty_note_{{ $sIdx }}" class="mt-1">
                                    @if($matchingFaculties->isNotEmpty())
                                        <small class="text-success fs-11 d-block">
                                            <i class="ti ti-check me-1"></i>{{ $matchingFaculties->count() }} staff qualified for {{ $sCurr }} &bull; {{ $sGrd }} &bull; {{ $sTrimmed }}
                                        </small>
                                    @else
                                        <small class="text-danger fs-11 d-block">
                                            <i class="ti ti-alert-circle me-1"></i>No staff currently registered with {{ $sCurr }} &bull; {{ $sGrd }} &bull; {{ $sTrimmed }}.
                                        </small>
                                    @endif
                                </div>

                                <div id="faculty_view_schedule_link_wrap_{{ $sIdx }}" class="mt-2 {{ $existingFacultyId ? '' : 'd-none' }}">
                                    <a href="{{ $existingFacultyId ? route('admin.faculty.schedule', $existingFacultyId) : '#' }}" 
                                       target="_blank" 
                                       id="faculty_view_schedule_link_{{ $sIdx }}" 
                                       class="btn btn-sm btn-outline-info py-0.5 px-2 fs-11 d-inline-flex align-items-center">
                                        <i class="ti ti-external-link me-1"></i> Open Staff's Master Schedule Page
                                    </a>
                                </div>
                            </div>

                            <!-- 3. Hourly Rate -->
                            <div class="col-lg-3 col-md-5">
                                <label class="form-label fs-13 fw-bold text-dark mb-1">
                                    Hourly Rate (₹/hr) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white fw-bold text-dark">₹</span>
                                    <input type="number" step="0.01" min="0.01" 
                                           name="hourly_fee" 
                                           id="hourly_fee_{{ $sIdx }}"
                                           class="form-control fw-bold text-success fs-14 @error('hourly_fee') is-invalid @enderror" 
                                           value="{{ old('hourly_fee', ($existingHourlyFee > 0 ? number_format($existingHourlyFee, 2, '.', '') : '')) }}" 
                                           placeholder="e.g. 500.00" 
                                           required>
                                    <span class="input-group-text text-muted fs-12">/ hr</span>
                                </div>
                                <div class="invalid-feedback d-none" id="hourly_fee_err_{{ $sIdx }}">
                                    Hourly rate is required and must be greater than 0.
                                </div>
                                @error('hourly_fee')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted fs-11 d-block mt-1">Per hour tuition rate (must be greater than 0).</small>
                            </div>
                        </div>

                        <!-- 4. Interactive Staff Schedule & Weekly Calendar (For Individual 1-on-1 Mode) -->
                        <div class="schedule-section mt-4 pt-3 border-top" id="schedule_section_{{ $sIdx }}">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1 d-flex align-items-center">
                                        <i class="ti ti-calendar-time me-2 text-primary fs-18"></i> Staff Weekly Availability & 1-Hour Free Shift Picker
                                    </h6>
                                    <p class="text-muted fs-12 mb-0">
                                        Select the class timing for this student. Click any green <strong>Available slot</strong> to allocate. Unavailable and occupied slots cannot be allocated.
                                    </p>
                                    @if(!empty($application->preferred_time))
                                        <div class="mt-1 d-inline-flex align-items-center bg-light border border-success-subtle px-2 py-1 rounded fs-12 text-dark">
                                            <i class="ti ti-clock-check text-success me-1 fs-14"></i>
                                            <strong class="text-success me-1">Student Available Time:</strong> {{ $application->preferred_time }}
                                        </div>
                                    @endif
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1.5 py-1 px-2.5 fs-12 open-student-schedule-modal" data-bs-toggle="modal" data-bs-target="#studentScheduleModal">
                                        <i class="ti ti-calendar-user fs-15"></i> View Student Availability
                                    </button>
                                </div>
                            </div>

                            <!-- Schedule Legend -->
                            <div class="d-flex align-items-center gap-3 fs-12 flex-wrap mb-3 p-2 bg-light-subtle rounded border">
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
                                    <span class="text-danger fw-semibold">Overlap Conflict</span>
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
                                    <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                                    <span class="text-success fw-bold">Selected ({{ $application->student_name }})</span>
                                </span>
                            </div>

                            <!-- Selected Slots Summary Bar -->
                            <div class="p-3 bg-light rounded-3 border mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold text-dark fs-13">
                                        <i class="ti ti-checks me-1 text-success"></i> Allocated Classes:
                                    </span>
                                    <div id="selected_chips_container_{{ $sIdx }}" class="d-flex align-items-center gap-1.5 flex-wrap">
                                        <span class="text-muted fs-12 fst-italic no-slot-hint">No slot selected yet. Click free slots on the calendar below or use quick picker.</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-white text-dark border fs-12 px-2.5 py-1 fw-bold">
                                        Total: <span id="selected_hours_count_{{ $sIdx }}">0</span> hr(s)/week
                                    </span>
                                    <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2 fs-11 clear-slots-btn" data-idx="{{ $sIdx }}">
                                        <i class="ti ti-trash me-0.5"></i> Clear
                                    </button>
                                </div>
                            </div>

                            <!-- Quick Day & Hour Slot Dropdown Adder -->
                            <div class="row g-2 align-items-center mb-3 p-2 bg-light-subtle rounded border">
                                <div class="col-auto">
                                    <span class="fs-12 fw-semibold text-secondary"><i class="ti ti-plus me-1"></i>Quick Add Slot:</span>
                                </div>
                                <div class="col-md-3 col-6">
                                    <select class="form-select form-select-sm fs-12 quick-day-select" id="quick_day_{{ $sIdx }}">
                                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $d)
                                            <option value="{{ $d }}">{{ $d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <select class="form-select form-select-sm fs-12 quick-slot-select" id="quick_slot_{{ $sIdx }}">
                                        @foreach($commonHours as $slot)
                                            <option value="{{ $slot }}">{{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-sm btn-primary py-1 px-2 fs-12 fw-semibold quick-add-btn" data-idx="{{ $sIdx }}">
                                        <i class="ti ti-plus me-1"></i> Add Slot
                                    </button>
                                </div>
                                <div class="col-auto text-muted fs-11">
                                    (e.g., Select 2 days a week with 1 hour each)
                                </div>
                            </div>

                            <!-- Interactive Weekly Schedule Table (Monday - Sunday) -->
                            <div class="calendar-wrapper border rounded-3 overflow-hidden position-relative bg-white shadow-xs">
                                <div class="calendar-loading-overlay position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center d-none" 
                                     id="loading_overlay_{{ $sIdx }}" style="z-index: 5;">
                                    <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                                    <span class="fs-12 fw-semibold text-dark">Checking staff occupied slots...</span>
                                </div>

                                <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                                    <table class="table table-bordered table-sm mb-0 align-middle calendar-table text-center" 
                                           id="calendar_table_{{ $sIdx }}" 
                                           data-idx="{{ $sIdx }}">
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
                                                            $cellKey = "{$dayName}_{$slot}";
                                                            $isSelected = false;
                                                            if (!empty($existingSchedules)) {
                                                                foreach ($existingSchedules as $ex) {
                                                                    if (($ex['day'] ?? '') === $dayName && ($ex['time_slot'] ?? '') === $slot) {
                                                                        $isSelected = true;
                                                                        break;
                                                                    }
                                                                }
                                                            }
                                                        @endphp
                                                        <td class="calendar-cell p-1 {{ $isSelected ? 'slot-selected-cell' : '' }}" 
                                                            data-day="{{ $dayName }}" 
                                                            data-slot="{{ $slot }}"
                                                            data-idx="{{ $sIdx }}">
                                                            <div class="slot-box rounded p-1 text-center cursor-pointer transition-all {{ $isSelected ? 'slot-selected' : 'slot-free' }}">
                                                                <span class="slot-text text-muted">Free</span>
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Hidden Inputs for Form Submission -->
                            <div id="hidden_schedules_inputs_{{ $sIdx }}">
                                <!-- Dynamic hidden inputs will be inserted here by JavaScript -->
                            </div>
                        </div>

                    </div>

                    <!-- Dedicated Card Footer per Subject with Independent Convert / Update Button -->
                    <div class="card-footer bg-white py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            @if($isConverted)
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fs-12 fw-semibold">
                                    <i class="ti ti-check me-1"></i> Subject is enrolled in Tuition (Status: {{ ucfirst($subjItem['status']) }})
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1.5 fs-12 fw-semibold">
                                    <i class="ti ti-clock me-1"></i> Ready to convert this subject separately
                                </span>
                            @endif
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            @if($isConverted)
                                <a href="{{ route('admin.tuition.index', ['search' => $sTrimmed]) }}" target="_blank" class="btn btn-outline-secondary btn-sm fw-semibold">
                                    <i class="ti ti-external-link me-1"></i> View in Tuition List
                                </a>
                                <button type="submit" class="btn btn-primary btn-md fw-bold px-4 shadow-sm" id="convert_btn_{{ $sIdx }}">
                                    <i class="ti ti-device-floppy me-1.5 fs-18"></i> Update Tuition & Schedule for {{ $sTrimmed }}
                                </button>
                            @else
                                <button type="submit" class="btn btn-success btn-md fw-bold px-4 shadow-sm" id="convert_btn_{{ $sIdx }}">
                                    <i class="ti ti-school me-1.5 fs-18"></i> Convert {{ $sTrimmed }} to Tuition
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        @endforeach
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
                            Weekly breakdown of classes already committed by <strong>{{ $application->student_name }}</strong> to prevent overlapping.
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold">
                        {{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}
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
                                        {{ strtoupper(substr($application->student_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-14" id="modal_student_name">{{ $application->student_name }}</div>
                                        <small class="text-muted fs-11" id="modal_student_id_text">
                                            {{ $application->enrollment_number ? ('Enrollment #' . $application->enrollment_number) : ($application->application_code ?? 'Student') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 border-end-md">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Target Curriculum & Grade</small>
                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                    <span class="badge bg-white text-dark border fs-11 fw-semibold">{{ $application->curriculum }}</span>
                                    <span class="badge bg-white text-primary border fs-11 fw-semibold">{{ $application->grade }}</span>
                                    <span class="badge bg-white text-secondary border fs-11">{{ $application->course_type ?? 'Standard' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted fs-10 text-uppercase fw-semibold d-block mb-1">Timezone & Preferred Hours</small>
                                <div class="fs-12 text-dark fw-semibold text-truncate">
                                    <i class="ti ti-world text-primary me-1"></i> <span id="modal_student_timezone">{{ $application->timezone ?? 'IST (GMT+5:30)' }}</span>
                                </div>
                                @if(!empty($application->preferred_time))
                                    <div class="fs-12 text-success fw-bold text-truncate mt-0.5">
                                        <i class="ti ti-clock-check me-1"></i> Pref: {{ $application->preferred_time }}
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
                            <i class="ti ti-school me-1.5 text-primary"></i> Active Committed Subjects & Batches for {{ $application->student_name }}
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

<!-- Inline Styles for Calendar and Slots -->
<style>
.calendar-cell {
    min-width: 110px;
    height: 48px;
    vertical-align: middle;
    user-select: none;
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
}
.slot-free:hover {
    background-color: #e8f5e9;
    border-color: #28a745;
    color: #28a745;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(40, 167, 69, 0.15);
}
.slot-selected {
    background-color: #198754 !important;
    border: 1px solid #146c43 !important;
    color: #ffffff !important;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(25, 135, 84, 0.35);
}
.slot-selected .slot-text {
    color: #ffffff !important;
    font-weight: 700;
}
.slot-occupied-batch {
    background-color: #eff6ff !important;
    border: 1px solid #93c5fd !important;
    color: #1d4ed8 !important;
    cursor: not-allowed;
    opacity: 0.95;
}
.slot-occupied-batch .slot-text {
    color: #1e40af !important;
    font-weight: 700;
}
.slot-occupied-batch span {
    color: #1d4ed8;
}
.slot-occupied-tuition {
    background-color: #fff8e1 !important;
    border: 1px solid #ffe082 !important;
    color: #f57f17 !important;
    cursor: not-allowed;
    opacity: 0.9;
}
.slot-occupied-tuition .slot-text {
    color: #f57f17 !important;
    font-weight: 600;
}
.slot-occupied-overlap {
    background-color: #fff5f5 !important;
    border: 1px dashed #fca5a5 !important;
    color: #dc2626 !important;
    cursor: not-allowed !important;
    opacity: 0.9;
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
    opacity: 0.9;
}
.slot-selected-overlap .slot-text {
    color: #e11d48 !important;
    font-weight: 600;
}
.slot-faculty-available {
    background-color: #f0fdf4 !important;
    border: 1px solid #86efac !important;
    color: #15803d !important;
}
.slot-faculty-available:hover {
    background-color: #dcfce7 !important;
    border-color: #22c55e !important;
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
.cursor-pointer {
    cursor: pointer;
}
.cursor-not-allowed {
    cursor: not-allowed;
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

<!-- Calendar and Conversion Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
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

    // Cache for faculty schedules: { facultyId: { occupied: [], occupied_map: {} } }
    const facultyScheduleCache = {};

    // State per subject: { subjectIdx: { selectedSlots: [ { day: 'Monday', time_slot: '14:00 - 15:00' } ], occupiedMap: {} } }
    const subjectState = {};
    let studentScheduleData = null;
    let isStudentScheduleLoading = false;

    const subjectsCount = {{ count($allDisplaySubjects) }};

    // Pre-populate existing schedules if already converted
    @foreach($allDisplaySubjects as $sIdx => $subjItem)
        subjectState[{{ $sIdx }}] = {
            selectedSlots: {!! json_encode($subjItem['tuition_record'] && is_array($subjItem['tuition_record']->schedules) ? $subjItem['tuition_record']->schedules : []) !!},
            occupiedMap: {}
        };
    @endforeach

    // 1. Initialize for all subjects
    for (let idx = 0; idx < subjectsCount; idx++) {
        initSubjectInteractions(idx);
    }

    function initSubjectInteractions(idx) {
        const form = document.getElementById('convert_subject_form_' + idx);
        const modeSelect = document.getElementById('mode_select_' + idx);
        const facultySelect = document.getElementById('faculty_select_' + idx);
        const scheduleSection = document.getElementById('schedule_section_' + idx);
        const batchScheduleBox = document.getElementById('batch_schedule_box_' + idx);
        const batchScheduleText = document.getElementById('batch_schedule_text_' + idx);
        const facultyModeBadge = document.getElementById('faculty_mode_badge_' + idx);
        const facultyNote = document.getElementById('faculty_note_' + idx);
        const quickAddBtn = document.querySelector('.quick-add-btn[data-idx="' + idx + '"]');
        const clearSlotsBtn = document.querySelector('.clear-slots-btn[data-idx="' + idx + '"]');

        if (!modeSelect || !facultySelect) return;

        // Mode Change Handler (Individual 1-on-1 vs Batch)
        modeSelect.addEventListener('change', function () {
            const isBatch = this.value !== 'individual' && this.value !== '';

            if (isBatch) {
                // Batch selected
                const opt = this.options[this.selectedIndex];
                const bFacId = opt.getAttribute('data-faculty-id');
                const bFacName = opt.getAttribute('data-faculty-name');
                const bFacCode = opt.getAttribute('data-faculty-code');
                const bSchedule = opt.getAttribute('data-schedule');

                if (batchScheduleBox) batchScheduleBox.classList.remove('d-none');
                if (batchScheduleText) batchScheduleText.textContent = bSchedule || 'Schedule not set';

                if (facultyModeBadge) {
                    facultyModeBadge.className = 'badge bg-success-subtle text-success border border-success-subtle fs-10';
                    facultyModeBadge.textContent = 'Batch Staff';
                }

                if (bFacId) {
                    let facOpt = facultySelect.querySelector('option[value="' + bFacId + '"]');
                    if (!facOpt) {
                        facOpt = document.createElement('option');
                        facOpt.value = bFacId;
                        facOpt.textContent = '✓ ' + (bFacName || 'Staff') + (bFacCode ? ' (' + bFacCode + ')' : '') + ' - Batch Assigned';
                        facultySelect.appendChild(facOpt);
                    }
                    facultySelect.value = bFacId;
                    facultySelect.disabled = true; // Auto-locked by batch
                    
                    // Create hidden input so disabled select still submits
                    ensureHiddenFacultyInput(idx, bFacId);

                    if (facultyNote) {
                        facultyNote.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2 fs-11 mt-1">' +
                            '<i class="ti ti-lock me-1"></i> Staff locked to batch: <strong>' + (bFacName || 'Tutor') + '</strong></span>';
                    }
                }

                // In Batch mode, hide 1-on-1 schedule picker and rely on fixed batch timing
                if (scheduleSection) {
                    scheduleSection.classList.add('d-none');
                }
            } else {
                // Individual 1-on-1 Mode
                if (batchScheduleBox) batchScheduleBox.classList.add('d-none');

                if (facultyModeBadge) {
                    facultyModeBadge.className = 'badge bg-light text-muted border fs-10';
                    facultyModeBadge.textContent = 'Individual';
                }

                facultySelect.disabled = false;
                removeHiddenFacultyInput(idx);

                if (facultyNote) {
                    facultyNote.innerHTML = '<small class="text-muted fs-11 d-block"><i class="ti ti-filter me-1 text-primary"></i>Qualified staff for this course, grade & subject.</small>';
                }

                if (scheduleSection) {
                    scheduleSection.classList.remove('d-none');
                }

                // If faculty is selected, load calendar for 1-on-1
                if (facultySelect.value) {
                    loadFacultySchedule(idx, facultySelect.value);
                }
            }
        });

        // Faculty Change Handler
        facultySelect.addEventListener('change', function () {
            const facId = this.value;
            const viewLinkWrap = document.getElementById('faculty_view_schedule_link_wrap_' + idx);
            const viewLink = document.getElementById('faculty_view_schedule_link_' + idx);

            if (facId) {
                if (viewLinkWrap && viewLink) {
                    viewLinkWrap.classList.remove('d-none');
                    const scheduleRouteTpl = "{{ route('admin.faculty.schedule', ':id') }}";
                    viewLink.href = scheduleRouteTpl.replace(':id', facId);
                }
                loadFacultySchedule(idx, facId);
            } else {
                if (viewLinkWrap) viewLinkWrap.classList.add('d-none');
                resetCalendarToEmpty(idx);
            }
        });

        // Calendar Cell Click Handler
        const table = document.getElementById('calendar_table_' + idx);
        if (table) {
            table.addEventListener('click', function (e) {
                const cell = e.target.closest('.calendar-cell');
                if (!cell) return;

                const day = cell.getAttribute('data-day');
                const slot = cell.getAttribute('data-slot');
                const box = cell.querySelector('.slot-box');

                if (!box) return;

                // Check if slot is occupied
                if (box.classList.contains('slot-occupied-batch')) {
                    alert('⚠️ Cannot select this slot: This staff already teaches a Batch at ' + day + ' (' + slot + '). Please pick a free slot.');
                    return;
                }
                if (box.classList.contains('slot-occupied-tuition')) {
                    alert('⚠️ Cannot select this slot: This staff already has an Individual 1-on-1 student at ' + day + ' (' + slot + '). Please pick a free slot.');
                    return;
                }
                if (box.classList.contains('slot-occupied-overlap')) {
                    const ov = (subjectState[idx].overlapMap || {})[day + '_' + slot];
                    alert('⚠️ Cannot select this slot: ' + (ov ? ov.message : 'This time overlaps with tutor\'s existing scheduled class.'));
                    return;
                }
                // Check if slot overlaps with an already selected slot
                if (box.classList.contains('slot-selected-overlap')) {
                    const selConflict = (subjectState[idx].selectedSlots || []).find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
                    alert('⚠️ Cannot select ' + day + ' (' + slot + '): It overlaps with your already selected slot on ' + day + ' (' + (selConflict ? selConflict.time_slot : '') + '). Each class session must be non-overlapping.');
                    return;
                }
                // Check if tutor marked as unavailable
                if (box.classList.contains('slot-faculty-unavailable') && !box.classList.contains('slot-selected')) {
                    alert('⚠️ Cannot select this slot: This tutor has marked ' + day + ' (' + slot + ') as Unavailable. Only Available (green) slots can be allocated.');
                    return;
                }

                if (!confirmOneTimeDemoNotice(idx, day, slot)) {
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

                toggleSlot(idx, day, slot);
            });
        }

        // Quick Add Button Handler
        if (quickAddBtn) {
            quickAddBtn.addEventListener('click', function () {
                const daySelect = document.getElementById('quick_day_' + idx);
                const slotSelect = document.getElementById('quick_slot_' + idx);
                if (!daySelect || !slotSelect) return;

                const day = daySelect.value;
                const slot = slotSelect.value;

                if (!facultySelect.value) {
                    alert('⚠️ Please select a tutor first before adding a schedule slot.');
                    return;
                }

                // Check conflict against occupied
                const occMap = subjectState[idx].occupiedMap || {};
                const occ = occMap[day + '_' + slot];
                if (occ) {
                    alert('⚠️ Cannot add slot: Staff is already occupied on ' + day + ' (' + slot + ') by ' + (occ.title || 'another class') + '.');
                    return;
                }

                // Check conflict against overlapping slots
                const ovMap = subjectState[idx].overlapMap || {};
                const ov = ovMap[day + '_' + slot];
                if (ov) {
                    alert('⚠️ Cannot add slot: ' + (ov.message || 'Staff has an overlapping class on ' + day + ' (' + slot + ').'));
                    return;
                }

                // Check tutor availability
                const availList = subjectState[idx].availableSlots || [];
                if (!availList.includes(day + '_' + slot)) {
                    alert('⚠️ Cannot add slot: This tutor has marked ' + day + ' (' + slot + ') as Unavailable. Only Available (green) slots can be allocated.');
                    return;
                }

                // Check mutual conflict against already selected slots
                const selectedConflict = (subjectState[idx].selectedSlots || []).find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
                if (selectedConflict) {
                    alert('⚠️ Cannot add slot: ' + day + ' (' + slot + ') overlaps with already selected slot ' + day + ' (' + selectedConflict.time_slot + '). Each class session must be non-overlapping.');
                    return;
                }

                if (!confirmOneTimeDemoNotice(idx, day, slot)) {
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
                            'Do you want to proceed and add this slot anyway?');
                        if (!proceed) {
                            return;
                        }
                    }
                }

                addSlot(idx, day, slot);
            });
        }

        // Clear Slots Button
        if (clearSlotsBtn) {
            clearSlotsBtn.addEventListener('click', function () {
                subjectState[idx].selectedSlots = [];
                renderSelectedSlots(idx);
                syncCalendarSelectionState(idx);
            });
        }

        // Form Submit Validation for this single subject form
        if (form) {
            const hourlyFeeInput = form.querySelector('input[name="hourly_fee"]');
            const hourlyFeeErr = document.getElementById('hourly_fee_err_' + idx);

            if (hourlyFeeInput) {
                hourlyFeeInput.addEventListener('input', function () {
                    const val = parseFloat(this.value);
                    if (!isNaN(val) && val > 0) {
                        this.classList.remove('is-invalid');
                        if (hourlyFeeErr) {
                            hourlyFeeErr.classList.add('d-none');
                            hourlyFeeErr.classList.remove('d-block');
                        }
                    }
                });
            }

            form.addEventListener('submit', function (e) {
                const card = document.getElementById('subject_card_' + idx);
                const subjName = card ? card.getAttribute('data-subject-name') : ('Subject #' + (idx + 1));
                const hourlyVal = hourlyFeeInput ? parseFloat(hourlyFeeInput.value) : 0;

                // Validate Hourly Rate (required and must be > 0)
                if (!hourlyFeeInput || !hourlyFeeInput.value.trim() || isNaN(hourlyVal) || hourlyVal <= 0) {
                    e.preventDefault();
                    if (hourlyFeeInput) {
                        hourlyFeeInput.classList.add('is-invalid');
                        hourlyFeeInput.focus();
                    }
                    if (hourlyFeeErr) {
                        hourlyFeeErr.classList.remove('d-none');
                        hourlyFeeErr.classList.add('d-block');
                    }
                    alert('⚠️ Hourly rate is required and must be greater than 0 for ' + subjName + '.');
                    return;
                } else {
                    if (hourlyFeeInput) hourlyFeeInput.classList.remove('is-invalid');
                    if (hourlyFeeErr) {
                        hourlyFeeErr.classList.add('d-none');
                        hourlyFeeErr.classList.remove('d-block');
                    }
                }

                const isIndiv = modeSelect.value === 'individual' || modeSelect.value === '';
                if (isIndiv) {
                    if (!facultySelect.value) {
                        e.preventDefault();
                        alert('⚠️ Please select a matching Faculty / Tutor for subject: ' + subjName);
                        facultySelect.focus();
                        return;
                    }

                    const slots = subjectState[idx].selectedSlots;
                    if (slots.length === 0) {
                        e.preventDefault();
                        window.commonConfirm({
                            title: 'Proceed Without Schedule?',
                            message: 'No weekly hours were selected for ' + subjName + ' (Individual 1-on-1). Are you sure you want to proceed without an assigned weekly schedule?',
                            confirmText: '<i class="ti ti-check me-1"></i> Proceed Anyway',
                            confirmBtnClass: 'btn-warning text-dark',
                            iconClass: 'ti ti-alert-triangle text-warning',
                            iconWrapBg: '#fef3c7',
                            onConfirm: function () {
                                form.submit();
                            }
                        });
                        return;
                    }
                }
            });
        }

        // Trigger initial mode state
        modeSelect.dispatchEvent(new Event('change'));

        // If faculty is already selected, load schedule
        if (facultySelect.value && modeSelect.value === 'individual') {
            loadFacultySchedule(idx, facultySelect.value);
        }
    }

    function ensureHiddenFacultyInput(idx, val) {
        let hidden = document.getElementById('hidden_fac_input_' + idx);
        const form = document.getElementById('convert_subject_form_' + idx);
        if (!hidden && form) {
            hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.id = 'hidden_fac_input_' + idx;
            hidden.name = 'faculty_id';
            form.appendChild(hidden);
        }
        if (hidden) hidden.value = val;
    }

    function removeHiddenFacultyInput(idx) {
        const hidden = document.getElementById('hidden_fac_input_' + idx);
        if (hidden) hidden.remove();
    }

    // 2. Fetch and render faculty schedule
    function loadFacultySchedule(idx, facultyId) {
        const overlay = document.getElementById('loading_overlay_' + idx);
        if (overlay) overlay.classList.remove('d-none');

        if (facultyScheduleCache[facultyId]) {
            applyFacultySchedule(idx, facultyScheduleCache[facultyId]);
            if (overlay) overlay.classList.add('d-none');
            return;
        }

        fetch('{{ url('api/faculty') }}/' + facultyId + '/schedule')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    facultyScheduleCache[facultyId] = data;
                    applyFacultySchedule(idx, data);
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

    function confirmOneTimeDemoNotice(idx, day, slot) {
        const isAlreadySelected = (subjectState[idx].selectedSlots || []).some(s => s.day === day && s.time_slot === slot);
        if (isAlreadySelected) {
            return true;
        }
        const demoOv = (subjectState[idx].demoOverlapMap || {})[day + '_' + slot];
        if (!demoOv) {
            return true;
        }
        const demoSummary = (demoOv.demos || [demoOv.conflicting_with]).filter(Boolean).map(d => {
            const dt = d.demo_date ? ' on ' + d.demo_date : '';
            return '• ' + (d.title || 'Demo') + dt + ' (' + (d.time_slot || '') + ')';
        }).join('\n');
        return confirm('ℹ️ One-Time Demo Class Notice:\n\n' +
            'This tutor has an upcoming 30-min demo class on ' + day + ':\n' + demoSummary + '\n\n' +
            'Because a demo is only for that specific date, you can still assign this permanent weekly slot (and handle or reschedule only that single date if needed).\n\n' +
            'Do you want to select this permanent weekly slot?');
    }

    function applyFacultySchedule(idx, data) {
        const occMap = data.occupied_map || {};
        const overlapMap = data.overlap_map || {};
        const demoOverlapMap = data.demo_overlap_map || {};
        const availableSlots = Array.isArray(data.available_slots) ? data.available_slots : [];
        subjectState[idx].occupiedMap = occMap;
        subjectState[idx].overlapMap = overlapMap;
        subjectState[idx].demoOverlapMap = demoOverlapMap;
        subjectState[idx].availableSlots = availableSlots;

        const table = document.getElementById('calendar_table_' + idx);
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const key = day + '_' + slot;
            const box = cell.querySelector('.slot-box');
            if (!box) return;

            // Reset box classes
            box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all';
            
            const occupied = occMap[key];
            const overlap = overlapMap[key];
            const demoOverlap = demoOverlapMap[key];
            if (occupied) {
                if (occupied.type === 'batch') {
                    box.classList.add('slot-occupied-batch');
                    box.title = 'Occupied: ' + occupied.title + ' (' + occupied.code + ')';
                    box.innerHTML = '<span class="slot-text text-primary"><i class="ti ti-users me-1"></i>Batch</span>' +
                        '<span class="fs-9 d-block text-truncate fw-semibold" style="max-width: 95px; color: #1d4ed8;">' + (occupied.subject || occupied.title) + '</span>';
                } else {
                    box.classList.add('slot-occupied-tuition');
                    box.title = 'Occupied: ' + occupied.title + ' (' + occupied.subject + ')';
                    box.innerHTML = '<span class="slot-text"><i class="ti ti-user me-1"></i>1-on-1</span>' +
                        '<span class="fs-9 d-block text-truncate" style="max-width: 95px;">' + (occupied.student_name || 'Tuition') + '</span>';
                }
            } else if (overlap) {
                box.classList.add('slot-occupied-overlap');
                box.title = 'Cannot Allocate: ' + (overlap.message || 'Overlaps with tutor class');
                box.innerHTML = '<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span>' +
                    '<span class="fs-9 d-block text-truncate text-danger-emphasis" style="max-width: 95px;">' + (overlap.conflicting_with ? overlap.conflicting_with.title : 'Conflict') + '</span>';
            } else {
                const isAvail = availableSlots.includes(key);
                if (isAvail && demoOverlap) {
                    const demoRef = demoOverlap.conflicting_with || {};
                    const demoDateTag = demoRef.demo_date ? ' (' + demoRef.demo_date + ')' : '';
                    box.classList.add('slot-faculty-available', 'slot-demo-notice');
                    box.title = 'Available for weekly class • 1-Time ' + (demoRef.title || 'Demo') + demoDateTag + ' (' + (demoRef.time_slot || '') + ')';
                    box.innerHTML = '<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>' +
                        '<span class="fs-9 d-block text-truncate text-warning-emphasis fw-semibold" style="max-width: 95px;">1-Time ' + (demoRef.title || 'Demo') + demoDateTag + '</span>';
                } else if (isAvail) {
                    box.classList.add('slot-faculty-available');
                    box.title = 'Tutor Available: Click to allocate ' + day + ' (' + slot + ')';
                    box.innerHTML = '<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>';
                } else {
                    box.classList.add('slot-faculty-unavailable');
                    box.title = 'Tutor Unavailable: ' + day + ' (' + slot + ') - Cannot be allocated';
                    box.innerHTML = '<span class="slot-text text-muted"><i class="ti ti-ban me-0.5"></i> Unavailable</span>';
                }
            }
        });

        // Re-apply selected slots on top of fresh schedule
        syncCalendarSelectionState(idx);
        renderSelectedSlots(idx);
    }

    function resetCalendarToEmpty(idx) {
        subjectState[idx].occupiedMap = {};
        subjectState[idx].overlapMap = {};
        subjectState[idx].demoOverlapMap = {};
        subjectState[idx].availableSlots = [];
        const table = document.getElementById('calendar_table_' + idx);
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const box = cell.querySelector('.slot-box');
            if (box) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable';
                box.title = 'Select a tutor first to see live availability';
                box.innerHTML = '<span class="slot-text text-muted">Select Tutor</span>';
            }
        });

        syncCalendarSelectionState(idx);
        renderSelectedSlots(idx);
    }

    // 3. Slot Selection & Toggle Logic
    function toggleSlot(idx, day, slot) {
        const state = subjectState[idx];
        const existingIdx = state.selectedSlots.findIndex(s => s.day === day && s.time_slot === slot);

        if (existingIdx >= 0) {
            state.selectedSlots.splice(existingIdx, 1);
        } else {
            // Check if slot overlaps with any already selected slot on the same day
            const conflict = state.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert('⚠️ Cannot select ' + day + ' (' + slot + '): It overlaps with already selected slot ' + day + ' (' + conflict.time_slot + '). Two class sessions cannot overlap on the same day.');
                return false;
            }
            state.selectedSlots.push({ day: day, time_slot: slot });
        }

        syncCalendarSelectionState(idx);
        renderSelectedSlots(idx);
        return true;
    }

    function addSlot(idx, day, slot) {
        const state = subjectState[idx];
        const existing = state.selectedSlots.find(s => s.day === day && s.time_slot === slot);
        if (!existing) {
            const conflict = state.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
            if (conflict) {
                alert('⚠️ Cannot add ' + day + ' (' + slot + '): It overlaps with already selected slot ' + day + ' (' + conflict.time_slot + '). Two class sessions cannot overlap on the same day.');
                return false;
            }
            state.selectedSlots.push({ day: day, time_slot: slot });
            syncCalendarSelectionState(idx);
            renderSelectedSlots(idx);
            return true;
        }
        return false;
    }

    function removeSlot(idx, day, slot) {
        const state = subjectState[idx];
        state.selectedSlots = state.selectedSlots.filter(s => !(s.day === day && s.time_slot === slot));
        syncCalendarSelectionState(idx);
        renderSelectedSlots(idx);
    }

    function syncCalendarSelectionState(idx) {
        const state = subjectState[idx];
        const table = document.getElementById('calendar_table_' + idx);
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const box = cell.querySelector('.slot-box');
            if (!box) return;

            // If it's already occupied or overlaps with existing tutor class, do not alter it
            if (box.classList.contains('slot-occupied-batch') || box.classList.contains('slot-occupied-tuition') || box.classList.contains('slot-occupied-overlap')) {
                return;
            }

            const isSelected = state.selectedSlots.some(s => s.day === day && s.time_slot === slot);
            if (isSelected) {
                box.classList.remove('slot-faculty-available', 'slot-faculty-unavailable', 'slot-free', 'slot-selected-overlap', 'slot-demo-notice');
                box.classList.add('slot-selected');
                box.title = 'Selected: Click to remove ' + day + ' (' + slot + ')';
                box.innerHTML = '<span class="slot-text"><i class="ti ti-check me-0.5"></i> Selected</span>' +
                    '<span class="fs-9 text-white opacity-75">Click to remove</span>';
            } else {
                box.classList.remove('slot-selected');

                // Check if this unselected slot overlaps with ANY currently selected slot on this day
                const conflictWithSelected = state.selectedSlots.find(s => s.day === day && checkSlotsOverlap(s.time_slot, slot));
                if (conflictWithSelected) {
                    box.classList.remove('slot-faculty-available', 'slot-faculty-unavailable', 'slot-free', 'slot-demo-notice');
                    box.classList.add('slot-selected-overlap');
                    box.title = 'Overlap Conflict: Collides with selected ' + day + ' (' + conflictWithSelected.time_slot + ')';
                    box.innerHTML = '<span class="slot-text text-danger fw-bold"><i class="ti ti-alert-triangle me-0.5"></i> Overlap</span>' +
                        '<span class="fs-9 d-block text-danger-emphasis text-truncate" style="max-width: 95px;">Conflicts (' + conflictWithSelected.time_slot + ')</span>';
                } else {
                    box.classList.remove('slot-selected-overlap');
                    const isAvail = (state.availableSlots || []).includes(day + '_' + slot);
                    const demoOverlap = (state.demoOverlapMap || {})[day + '_' + slot];
                    if (isAvail && demoOverlap) {
                        const demoRef = demoOverlap.conflicting_with || {};
                        const demoDateTag = demoRef.demo_date ? ' (' + demoRef.demo_date + ')' : '';
                        box.classList.remove('slot-faculty-unavailable', 'slot-free');
                        box.classList.add('slot-faculty-available', 'slot-demo-notice');
                        box.title = 'Available for weekly class • 1-Time ' + (demoRef.title || 'Demo') + demoDateTag + ' (' + (demoRef.time_slot || '') + ')';
                        box.innerHTML = '<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>' +
                            '<span class="fs-9 d-block text-truncate text-warning-emphasis fw-semibold" style="max-width: 95px;">1-Time ' + (demoRef.title || 'Demo') + demoDateTag + '</span>';
                    } else if (isAvail) {
                        box.classList.remove('slot-faculty-unavailable', 'slot-free', 'slot-demo-notice');
                        box.classList.add('slot-faculty-available');
                        box.title = 'Tutor Available: Click to allocate ' + day + ' (' + slot + ')';
                        box.innerHTML = '<span class="slot-text text-success fw-bold"><i class="ti ti-check me-0.5"></i> Available</span>';
                    } else {
                        box.classList.remove('slot-faculty-available', 'slot-free', 'slot-demo-notice');
                        box.classList.add('slot-faculty-unavailable');
                        box.title = 'Tutor Unavailable: ' + day + ' (' + slot + ') - Cannot be allocated';
                        box.innerHTML = '<span class="slot-text text-muted"><i class="ti ti-ban me-0.5"></i> Unavailable</span>';
                    }
                }
            }
        });

        if (studentScheduleData) {
            decorateSubjectCalendar(idx, studentScheduleData);
        }
    }

    function renderSelectedSlots(idx) {
        const state = subjectState[idx];
        const chipsContainer = document.getElementById('selected_chips_container_' + idx);
        const hoursCountSpan = document.getElementById('selected_hours_count_' + idx);
        const hiddenInputsWrap = document.getElementById('hidden_schedules_inputs_' + idx);

        if (!chipsContainer || !hoursCountSpan || !hiddenInputsWrap) return;

        // Clear existing chips and hidden inputs
        chipsContainer.innerHTML = '';
        hiddenInputsWrap.innerHTML = '';

        const slots = state.selectedSlots;
        hoursCountSpan.textContent = slots.length;

        if (slots.length === 0) {
            chipsContainer.innerHTML = '<span class="text-muted fs-12 fst-italic no-slot-hint">No slot selected yet. Click free slots on the calendar below or use quick picker.</span>';
            return;
        }

        // Render Chip Badges
        slots.forEach((s, sIdx) => {
            const chip = document.createElement('span');
            chip.className = 'badge bg-success text-white py-1.5 px-2.5 fs-12 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm';
            chip.innerHTML = '<i class="ti ti-calendar me-0.5"></i> ' + s.day + ' (' + s.time_slot + ') ' +
                '<button type="button" class="btn-close btn-close-white ms-1" style="font-size: 8px;" aria-label="Remove"></button>';

            chip.querySelector('.btn-close').addEventListener('click', function (e) {
                e.stopPropagation();
                removeSlot(idx, s.day, s.time_slot);
            });

            chipsContainer.appendChild(chip);

            // Create Hidden Inputs for this schedule slot
            const dayInput = document.createElement('input');
            dayInput.type = 'hidden';
            dayInput.name = 'schedules[' + sIdx + '][day]';
            dayInput.value = s.day;

            const slotInput = document.createElement('input');
            slotInput.type = 'hidden';
            slotInput.name = 'schedules[' + sIdx + '][time_slot]';
            slotInput.value = s.time_slot;

            hiddenInputsWrap.appendChild(dayInput);
            hiddenInputsWrap.appendChild(slotInput);
        });
    }

    // ==========================================
    // Student Availability & Committed Schedule
    // ==========================================
    function loadStudentSchedule(forceRefresh = false, callback = null) {
        if (studentScheduleData && !forceRefresh) {
            renderStudentScheduleModal(studentScheduleData);
            decorateAllSubjectCalendars(studentScheduleData);
            if (callback) callback(studentScheduleData);
            return;
        }

        const loadingOverlay = document.getElementById('student_modal_loading');
        if (loadingOverlay) loadingOverlay.classList.remove('d-none');
        isStudentScheduleLoading = true;

        fetch('{{ route("api.application.student.schedule", $application->id) }}')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    studentScheduleData = data;
                    renderStudentScheduleModal(data);
                    decorateAllSubjectCalendars(data);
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

    function decorateAllSubjectCalendars(data) {
        for (let i = 0; i < subjectsCount; i++) {
            decorateSubjectCalendar(i, data);
        }
    }

    function decorateSubjectCalendar(idx, data) {
        if (!data) return;
        const table = document.getElementById('calendar_table_' + idx);
        if (!table) return;

        const cells = table.querySelectorAll('.calendar-cell');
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

    // Auto-fetch student schedule on page load to decorate tutor calendars
    loadStudentSchedule();
});
</script>
@endsection
