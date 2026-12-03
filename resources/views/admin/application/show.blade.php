@extends('admin.layout')

@section('content')
<div class="content">
@php
    $rawSubjectsList = $application->subjects_list ?? [];
    if (empty($rawSubjectsList) && !empty($application->subjects)) {
        if (is_array($application->subjects)) {
            $rawSubjectsList = $application->subjects;
        } else {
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
        : (json_decode($application->subject_statuses, true) ?? []);

    $seenNames = [];
    $allDisplaySubjects = [];

    $allBatchesList = isset($allBatches) ? $allBatches : collect();

    // 1. Process subjects from application's subjects field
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
                'monthly_hours'  => $application->getSubjectHours($trimmed),
                'status'         => $subjStatus,
                'is_converted'   => $isConverted,
                'tuition_record' => $tuitionEntry,
                'assigned_batch' => $assignedBatch,
                'faculty_name'   => ($tuitionEntry && $tuitionEntry->faculty && $tuitionEntry->faculty->user) ? $tuitionEntry->faculty->user->name : null,
            ];
        }
    }

    // 2. Include any tuition subjects not explicitly in $rawSubjectsList
    if ($application->relationLoaded('tuitionSubjects') && $application->tuitionSubjects) {
        foreach ($application->tuitionSubjects as $ts) {
            $trimmed = trim($ts->subjects);
            $key = strtolower($trimmed);
            if ($trimmed !== '' && !isset($seenNames[$key])) {
                $seenNames[$key] = true;
                $catalogEntry = $subjectCatalogMap->get($key);
                $assignedBatch = $ts->relationLoaded('batches') ? $ts->batches->first() : $ts->batches()->first();

                $allDisplaySubjects[] = [
                    'name'           => $trimmed,
                    'code'           => $catalogEntry->subject_code ?? null,
                    'description'    => $catalogEntry->description ?? null,
                    'curriculum'     => $ts->curriculum ?? $application->curriculum,
                    'grade'          => $ts->grade ?? $application->grade,
                    'course_type'    => $ts->course_type ?? ($application->course_type ?? 'Standard'),
                    'monthly_hours'  => $application->getSubjectHours($trimmed),
                    'status'         => $ts->status ?? 'active',
                    'is_converted'   => true,
                    'tuition_record' => $ts,
                    'assigned_batch' => $assignedBatch,
                    'faculty_name'   => ($ts->faculty && $ts->faculty->user) ? $ts->faculty->user->name : null,
                ];
            }
        }
    }
@endphp

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0">
                    <i class="ti ti-file-text me-2 text-primary"></i>Application Details
                </h4>
                <span class="badge bg-white text-primary border border-primary-subtle fs-14 px-3 py-1 fw-bold">
                    {{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}
                </span>
                @if($application->status === 'joined')
                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-13 px-3 py-1 fw-bold">
                        <i class="ti ti-circle-check me-1"></i>Joined
                    </span>
                @elseif($application->status === 'cancelled' || $application->status === 'not_joined')
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-13 px-3 py-1 fw-bold">
                        <i class="ti ti-x me-1"></i>Cancelled
                    </span>
                @else
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-13 px-3 py-1 fw-bold">
                        <i class="ti ti-clock me-1"></i>Received
                    </span>
                @endif
            </div>
            <p class="text-muted fs-13 mb-0">Detailed view of admission application submitted for student {{ $application->student_name }}.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.application.edit', $application->id) }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-edit me-1 fs-18"></i> Edit Application
            </a>
            <a href="{{ route('admin.application.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Applications
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Top Section: Main Details (Left col-lg-8) and Class, Course & Location Preferences (Right col-lg-4) -->
    <div class="row g-4 mb-4">
        <!-- Left Side: Student, Parent & Learning Preferences -->
        <div class="col-lg-8">
            <!-- Student Information Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-user-check me-2 text-primary"></i> Student Information
                    </h5>
                    <span class="fs-12 text-muted">
                        Submitted: {{ $application->created_at->format('d M Y, h:i A') }} ({{ $application->created_at->diffForHumans() }})
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Application Code -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Application Reference Code</label>
                            <span class="fs-14 fw-bold text-primary bg-light px-2 py-1 rounded border d-inline-block">
                                {{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}
                            </span>
                        </div>

                        <!-- Student Status / Type -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Student Status</label>
                            @if ($application->student_type === 'Existing Student')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-13 px-3 py-1 fw-bold">
                                    Existing Student
                                </span>
                            @else
                                <span class="badge bg-info-subtle text-info border border-info-subtle fs-13 px-3 py-1 fw-bold">
                                    New Joinee
                                </span>
                            @endif
                        </div>

                        <!-- Enrollment Number -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Enrollment Number / Student ID</label>
                            @if (!empty($application->enrollment_number))
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fs-14 fw-bold text-dark">{{ $application->enrollment_number }}</span>
                                    @php
                                        $linkedStudentId = $application->student_detail_id ?? ($application->studentDetail->id ?? null);
                                    @endphp
                                    @if ($linkedStudentId)
                                        <a href="{{ route('admin.students.show', $linkedStudentId) }}" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none" title="View Student Profile">
                                            <i class="ti ti-external-link me-1"></i>Student Profile
                                        </a>
                                    @endif
                                </div>
                            @else
                                <p class="fs-14 fw-bold text-dark mb-0">N/A</p>
                            @endif
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-4 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Student Full Name</label>
                            <p class="fs-15 fw-bold text-dark mb-0">{{ $application->student_name }}</p>
                        </div>

                        <!-- Primary Email ID -->
                        <div class="col-md-4 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Primary Email ID</label>
                            <p class="fs-14 fw-bold mb-0">
                                @if(!empty($application->email))
                                    <a href="mailto:{{ $application->email }}" class="text-primary text-decoration-none">
                                        <i class="ti ti-mail fs-16 me-1"></i> {{ $application->email }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>

                        <!-- DOB -->
                        <div class="col-md-2 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Date of Birth</label>
                            <p class="fs-14 fw-bold text-dark mb-0">{{ $application->dob ? \Carbon\Carbon::parse($application->dob)->format('d M Y') : 'N/A' }}</p>
                        </div>

                        <!-- Age & Gender -->
                        <div class="col-md-2 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Age / Gender</label>
                            <p class="fs-14 fw-bold text-dark mb-0">
                                {{ $application->age ? $application->age . ' yrs' : 'N/A' }} 
                                @if(!empty($application->gender))
                                    ({{ $application->gender }})
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parent / Guardian Information Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-users me-2 text-primary"></i> Parent / Guardian Contact Details
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Parent Name -->
                        <div class="col-md-5">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Parent / Guardian Name</label>
                            <p class="fs-15 fw-bold text-dark mb-0">{{ $application->parent_name }}</p>
                        </div>

                        <!-- Relationship -->
                        <div class="col-md-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Relationship</label>
                            <span class="badge bg-light text-dark border fs-13 px-2 py-1">{{ $application->relationship ?? 'N/A' }}</span>
                        </div>

                        <!-- Primary Phone Number -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Primary Phone Number</label>
                            <p class="fs-14 fw-bold mb-0">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->phone_number) }}" target="_blank" class="text-success text-decoration-none d-inline-flex align-items-center">
                                    <i class="ti ti-brand-whatsapp fs-16 me-1"></i> {{ $application->phone_number }}
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Details & Learning Preferences Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-sparkles me-2 text-primary"></i> Learning Preferences & Emergency Contact
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Prior Experience -->
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Prior Subject Experience</label>
                            <p class="fs-14 fw-bold text-dark mb-0">{{ $application->prior_experience ?? 'Not Specified' }}</p>
                        </div>

                        <!-- Learning Goals -->
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Learning Goals / Special Needs</label>
                            <p class="fs-14 fw-bold text-dark mb-0">{{ $application->learning_goals ?? 'Not Specified' }}</p>
                        </div>

                        <!-- Secondary Contact Name & Phone -->
                        <div class="col-md-12 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Emergency Contact Person</label>
                            <div class="bg-light p-3 rounded border d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold text-dark fs-14 me-2">{{ $application->secondary_name ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    @if (!empty($application->secondary_phone))
                                        <a href="tel:{{ $application->secondary_phone }}" class="btn btn-sm btn-outline-secondary fw-semibold">
                                            <i class="ti ti-phone me-1"></i>{{ $application->secondary_phone }}
                                        </a>
                                    @else
                                        <span class="text-muted fs-13">No Secondary Phone Provided</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Class, Course & Location Preferences (col-lg-4) -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center fs-15">
                        <i class="ti ti-book me-2 text-primary"></i> Class, Course & Location Preferences
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Curriculum -->
                        <div class="col-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Curriculum</label>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-13 px-3 py-2 fw-semibold d-block text-center text-truncate">
                                {{ $application->curriculum }}
                            </span>
                        </div>

                        <!-- Grade -->
                        <div class="col-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Grade / Class</label>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-13 px-3 py-2 fw-semibold d-block text-center text-truncate">
                                {{ $application->grade }}
                            </span>
                        </div>

                        <!-- Subjects Needed Summary -->
                        <div class="col-12">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Subjects Selected</label>
                            @if(count($allDisplaySubjects) > 0)
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 bg-light p-2 rounded border">
                                    <div class="d-flex align-items-center flex-wrap gap-1">
                                        <span class="badge bg-primary text-white fw-bold px-2 py-1 fs-12">
                                            <i class="ti ti-books me-1"></i>{{ count($allDisplaySubjects) }} {{ Str::plural('Subject', count($allDisplaySubjects)) }}
                                        </span>
                                        @if($application->total_monthly_hours > 0)
                                            <span class="badge bg-info-subtle text-info border border-info-subtle fw-bold px-2 py-1 fs-12">
                                                <i class="ti ti-clock-hour-4 me-1"></i>{{ $application->total_monthly_hours }} Hrs / Month
                                            </span>
                                        @endif
                                    </div>
                                    <a href="#applied-subjects-table" class="btn btn-sm btn-link text-primary text-decoration-none fw-semibold fs-12 p-0">
                                        View Table <i class="ti ti-arrow-down fs-12"></i>
                                    </a>
                                </div>
                            @else
                                <p class="fs-14 fw-bold text-dark mb-0">N/A</p>
                            @endif
                        </div>

                        <!-- Location -->
                        <div class="col-12">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Location / Address</label>
                            <p class="fs-14 fw-bold text-dark mb-0">{{ $application->location }}</p>
                        </div>

                        <!-- Country -->
                        <div class="col-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Country</label>
                            <p class="fs-14 fw-bold text-dark mb-0">
                                <i class="ti ti-flag text-danger me-1"></i>{{ $application->country ?? 'N/A' }}
                            </p>
                        </div>

                        <!-- Timezone -->
                        <div class="col-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Preferred Timezone</label>
                            <p class="fs-14 fw-bold text-dark mb-0">
                                <i class="ti ti-clock text-primary me-1"></i>{{ $application->timezone ?? 'N/A' }}
                            </p>
                        </div>

                        <!-- Preferred Time for Class -->
                        <div class="col-12">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Preferred Time for Class (Student Availability)</label>
                            @if(!empty($application->preferred_time))
                                <p class="fs-14 fw-bold text-dark mb-0">
                                    <i class="ti ti-clock-hour-4 text-success me-1"></i>{{ $application->preferred_time }}
                                </p>
                            @else
                                <span class="text-muted fs-13">Not Specified</span>
                            @endif
                        </div>

                        <!-- Selected Course Program Option -->
                        <div class="col-12 pt-2 border-top">
                            <label class="text-muted fs-12 fw-semibold d-block mb-2">Selected Course Program Option</label>
                            @if(!empty($application->course_type))
                                @php
                                    $coursePillStyle = 'background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc;';
                                    if ($application->course_type === 'Foundation & Mastery Course') {
                                        $coursePillStyle = 'background-color: #e9ecef; color: #212529; border: 1px solid #ced4da;';
                                    } elseif ($application->course_type === 'Intensive Crash Course') {
                                        $coursePillStyle = 'background-color: #e9ecef; color: #212529; border: 1px solid #ced4da;';
                                    } elseif ($application->course_type === 'Excellence Course') {
                                        $coursePillStyle = 'background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc;';
                                    }
                                @endphp
                                <span class="badge rounded-pill px-3 py-2 fs-13 fw-semibold d-inline-block mw-100 text-wrap" style="{{ $coursePillStyle }}">
                                    <i class="ti ti-bookmarks me-1"></i> {{ $application->course_type }}
                                </span>
                            @else
                                <span class="text-muted fs-14">Not Specified</span>
                            @endif
                        </div>

                        <!-- Enrolled Batches / Tuition Type (if joined) -->
                        @if($application->status === 'joined')
                            <div class="col-12 pt-2 border-top">
                                <label class="text-muted fs-12 fw-semibold d-block mb-2">Enrolled Batches / Tuition Type</label>
                                @php
                                    $assignedBatches = $application->assigned_batches ?? collect();
                                @endphp
                                @if($assignedBatches->isNotEmpty())
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($assignedBatches as $b)
                                            <a href="{{ route('admin.batches.show', $b->id) }}" 
                                               class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none text-start p-2 fs-12 d-flex align-items-center justify-content-between">
                                                <div>
                                                    <i class="ti ti-stack-2 me-1"></i>
                                                    <strong>{{ $b->batch_code }}</strong> - {{ $b->batch_name }}
                                                </div>
                                                <span class="badge bg-white text-secondary border fs-11">{{ $b->subject }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="badge bg-light text-secondary border fs-12 px-3 py-1.5 d-inline-flex align-items-center">
                                        <i class="ti ti-user me-1"></i>Individual (1-on-1 Tuition)
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Applied Subjects & Enrolment Details (col-12 Full Width) -->
    <div class="row g-4">
        <div class="col-12">
            <!-- Applied Subjects List & Enrollment Details Card (Table Structure) -->
            <div class="card shadow-sm border-0 mb-4" id="applied-subjects-table">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="ti ti-books me-2 text-primary fs-20"></i> Applied Subjects & Enrolment Details
                        </h5>
                        <p class="text-muted fs-12 mb-0 mt-1">Table breakdown of all subjects requested in this admission application.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-3 py-1 fw-bold">
                            {{ count($allDisplaySubjects) }} {{ Str::plural('Subject', count($allDisplaySubjects)) }}
                        </span>
                        @if($application->total_monthly_hours > 0)
                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-12 px-3 py-1 fw-bold">
                                <i class="ti ti-clock-hour-4 me-1"></i>{{ $application->total_monthly_hours }} Hrs / Month Total
                            </span>
                        @endif
                        @php
                            $convertedCount = 0;
                            foreach($allDisplaySubjects as $s) {
                                if (!empty($s['is_converted'])) $convertedCount++;
                            }
                            $totalSubjCount = count($allDisplaySubjects);
                        @endphp
                        @if($totalSubjCount > 0 && $convertedCount === $totalSubjCount)
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-12 px-2 py-1 fw-semibold">
                                <i class="ti ti-circle-check me-1"></i> All Converted to Tuition
                            </span>
                        @elseif($convertedCount > 0)
                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-12 px-2 py-1 fw-semibold">
                                <i class="ti ti-clock me-1"></i> {{ $convertedCount }}/{{ $totalSubjCount }} Converted
                            </span>
                        @endif
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr class="text-secondary fs-12 text-uppercase">
                                <th class="ps-3" style="width: 45px;">#</th>
                                <th>Subject Details</th>
                                <th>Course Option</th>
                                <th style="min-width: 135px;">Monthly Hours</th>
                                <th style="min-width: 175px;">Subject Status</th>
                                <th class="text-end" style="min-width: 110px;">Hourly Fee</th>
                                <th class="text-end pe-3" style="min-width: 165px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allDisplaySubjects as $index => $item)
                                <tr>
                                    <td class="ps-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; min-width: 34px;">
                                                <i class="ti ti-book-2 fs-18"></i>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark fs-14 d-block">{{ $item['name'] }}</span>
                                                <div class="d-flex align-items-center flex-wrap gap-2 mt-1.5" style="gap: 8px; row-gap: 8px; margin-top: 6px;">
                                                    @if(!empty($item['code']))
                                                        <span class="badge bg-light text-secondary border fs-11 px-2 py-1 d-inline-flex align-items-center" style="line-height: 1.2;">
                                                            <i class="ti ti-tag me-1 text-primary"></i>{{ $item['code'] }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($item['faculty_name']))
                                                        <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 px-2 py-1 d-inline-flex align-items-center" style="line-height: 1.2;">
                                                            <i class="ti ti-user me-1"></i>Tutor: {{ $item['faculty_name'] }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($item['assigned_batch']))
                                                        <a href="{{ route('admin.batches.show', $item['assigned_batch']->id) }}" 
                                                           class="badge bg-light text-secondary border fs-11 px-2 py-1 text-decoration-none d-inline-flex align-items-center"
                                                           style="line-height: 1.2;"
                                                           title="Batch ID: {{ $item['assigned_batch']->batch_code }}">
                                                            <i class="ti ti-users me-1 text-secondary"></i>Batch ({{ $item['assigned_batch']->batch_name }})
                                                        </a>
                                                    @elseif($item['is_converted'])
                                                        <span class="badge bg-light text-secondary border fs-11 px-2 py-1 d-inline-flex align-items-center" style="line-height: 1.2;">
                                                            <i class="ti ti-user me-1 text-secondary"></i>Individual (1-on-1)
                                                        </span>
                                                    @endif

                                                    @if($item['is_converted'] && !empty($item['tuition_record']) && !empty($item['tuition_record']->formatted_schedule) && $item['tuition_record']->formatted_schedule !== 'Schedule not set')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 px-2 py-1 d-inline-flex align-items-center" style="line-height: 1.2;" title="Class Schedule">
                                                            <i class="ti ti-clock me-1"></i>{{ $item['tuition_record']->formatted_schedule }}
                                                        </span>
                                                    @elseif(!empty($item['assigned_batch']) && !empty($item['assigned_batch']->formatted_schedule) && $item['assigned_batch']->formatted_schedule !== 'Schedule not set')
                                                        <span class="badge bg-light text-primary border fs-11 px-2 py-1 d-inline-flex align-items-center" style="line-height: 1.2;" title="Batch Schedule">
                                                            <i class="ti ti-clock me-1"></i>{{ $item['assigned_batch']->formatted_schedule }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border fs-12 px-2 py-1 fw-semibold">
                                            <i class="ti ti-bookmarks me-1 text-secondary"></i>{{ $item['course_type'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(!empty($item['monthly_hours']))
                                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-12 px-2 py-1 fw-semibold">
                                                <i class="ti ti-clock-hour-4 me-1"></i>{{ $item['monthly_hours'] }} hrs / month
                                            </span>
                                        @else
                                            <span class="text-muted fs-12 fst-italic">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.application.subject_status', $application->id) }}" method="POST" class="d-flex align-items-center gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="subject" value="{{ $item['name'] }}">
                                            
                                            <select name="status" class="form-select form-select-sm fw-semibold fs-12 py-1" onchange="this.form.submit()" style="max-width: 165px;">
                                                @if($item['is_converted'])
                                                    <option value="active" {{ in_array($item['status'], ['active', 'joined']) ? 'selected' : '' }}>Enrolled (Active)</option>
                                                    <option value="dropped" {{ $item['status'] === 'dropped' ? 'selected' : '' }}>Dropped</option>
                                                    <option value="completed" {{ $item['status'] === 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ $item['status'] === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                @else
                                                    <option value="new" {{ $item['status'] === 'new' ? 'selected' : '' }}>Received</option>
                                                    <option value="cancelled" {{ $item['status'] === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                @endif
                                            </select>
                                        </form>
                                        @if($item['is_converted'] && $item['tuition_record'] && $item['tuition_record']->joined_date)
                                            <span class="text-muted fs-11 d-block mt-1">
                                                <i class="ti ti-calendar me-1"></i>Joined: {{ $item['tuition_record']->joined_date->format('d M Y') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($item['is_converted'] && $item['tuition_record'])
                                            <span class="fw-bold text-success fs-14">
                                                ₹{{ number_format($item['tuition_record']->hourly_fee ?? 0, 2) }}
                                            </span>
                                            <span class="text-muted fs-11 d-block">/ hr</span>
                                        @else
                                            <span class="text-muted fs-12 fst-italic">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        @if($item['is_converted'])
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-12 px-2 py-1 fw-bold">
                                                <i class="ti ti-school me-1"></i>Enrolled
                                            </span>
                                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 fs-11 ms-1" 
                                                    data-bs-toggle="modal" data-bs-target="#changeBatchModal{{ $index }}" 
                                                    title="Assign or Change Batch">
                                                <i class="ti ti-stack-2 me-1"></i>Batch
                                            </button>
                                            <a href="{{ route('admin.tuition.index', ['search' => $item['name']]) }}" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-11 ms-1" title="View in Tuition List">
                                                <i class="ti ti-external-link"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('admin.application.convert', ['id' => $application->id, 'subject' => $item['name']]) }}" class="btn btn-sm btn-success fw-semibold py-1 px-2 fs-12 d-inline-flex align-items-center">
                                                <i class="ti ti-school me-1"></i> Convert to Tuition
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="ti ti-book-off fs-24 d-block mb-1 text-secondary"></i>
                                        No subjects specified in this application.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($allDisplaySubjects) > 0)
                            <tfoot class="table-light border-top">
                                <tr>
                                    <td colspan="5" class="ps-3 text-muted fs-12 fw-semibold">
                                        Total Subjects: <strong>{{ count($allDisplaySubjects) }}</strong>
                                        @if($application->total_monthly_hours > 0)
                                            <span class="ms-2">
                                                &bull; Total Monthly Hours: <strong class="text-info">{{ $application->total_monthly_hours }} hrs / month</strong>
                                            </span>
                                        @endif
                                        @if($application->status === 'joined' && $application->studentDetail)
                                            <span class="ms-2">
                                                &bull; Student Enrollment #:
                                                <a href="{{ route('admin.students.show', $application->studentDetail->id) }}" class="fw-bold text-primary text-decoration-none">
                                                    {{ $application->studentDetail->enrollment_number }} <i class="ti ti-external-link fs-11"></i>
                                                </a>
                                            </span>
                                        @endif
                                    </td>
                                    <td colspan="2" class="text-end pe-3">
                                        @if($application->status === 'joined')
                                            @php
                                                $totalHourly = 0;
                                                foreach($allDisplaySubjects as $s) {
                                                    if (!empty($s['tuition_record'])) {
                                                        $totalHourly += (float)($s['tuition_record']->hourly_fee ?? 0);
                                                    }
                                                }
                                            @endphp
                                            <span class="text-muted fs-12 me-1">Total Hourly Rate:</span>
                                            <span class="fs-14 fw-bold text-success">
                                                ₹{{ number_format($totalHourly, 2) }} / hr
                                            </span>
                                        @else
                                            <span class="text-muted fs-12 fst-italic">Tuition fees apply once converted</span>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>





            <!-- Modals for Changing / Assigning Batch on Converted Subjects (LG Size) -->
            @foreach($allDisplaySubjects as $index => $item)
                @if($item['is_converted'] && $item['tuition_record'])
                    @php
                        // Strictly match batches for this curriculum, grade, and subject
                        $matchingBatches = \App\Models\Batch::getMatchingBatches(
                            $item['curriculum'] ?? $application->curriculum,
                            $item['grade'] ?? $application->grade,
                            $item['name']
                        );

                        $currentBatchId = $item['assigned_batch'] ? $item['assigned_batch']->id : null;
                    @endphp

                    <div class="modal fade" id="changeBatchModal{{ $index }}" tabindex="-1" aria-labelledby="changeBatchModalLabel{{ $index }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-primary text-white py-3">
                                    <h6 class="modal-title fw-bold text-white mb-0 d-flex align-items-center" id="changeBatchModalLabel{{ $index }}">
                                        <i class="ti ti-stack-2 me-2 fs-18"></i> Assign / Change Batch: {{ $item['name'] }}
                                    </h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('admin.application.assign_subject_batch', $application->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="tuition_subject_id" value="{{ $item['tuition_record']->id }}">
                                    <div class="modal-body p-4">
                                        <div class="alert alert-light border mb-3 fs-13">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <span class="text-muted fs-11 d-block">Student</span>
                                                    <strong class="text-dark">{{ $application->student_name }}</strong>
                                                </div>
                                                <div class="col-6">
                                                    <span class="text-muted fs-11 d-block">Subject</span>
                                                    <strong class="text-primary">{{ $item['name'] }}</strong>
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <span class="text-muted fs-11 d-block">Currently Assigned</span>
                                                    @if($item['assigned_batch'])
                                                        <span class="badge bg-light text-secondary border fs-12 px-2 py-1">
                                                            <i class="ti ti-users me-1"></i>Batch ({{ $item['assigned_batch']->batch_name }})
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light text-secondary border fs-12 px-2 py-1">
                                                            <i class="ti ti-user me-1"></i>Individual (1-on-1 Tuition)
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <label for="reassign_batch_{{ $index }}" class="form-label fw-semibold fs-13 mb-0">
                                                    Select New Tuition Mode / Batch <span class="text-danger">*</span>
                                                </label>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 px-2 py-0">
                                                    {{ $item['curriculum'] }} &bull; {{ $item['grade'] }} &bull; {{ $item['name'] }}
                                                </span>
                                            </div>
                                            <select name="batch_id" id="reassign_batch_{{ $index }}" class="form-select fw-semibold fs-13" required>
                                                <option value="individual" {{ empty($currentBatchId) ? 'selected' : '' }}>👤 Individual (1-on-1 Tuition)</option>
                                                @if($matchingBatches->isNotEmpty())
                                                    <optgroup label="✓ Matching Batches for {{ $item['name'] }} ({{ $item['curriculum'] }} • {{ $item['grade'] }})">
                                                        @foreach($matchingBatches as $mb)
                                                            @php
                                                                $isCurrent = ($currentBatchId == $mb->id);
                                                                $isFull = !$isCurrent && $mb->isFull();
                                                                $bCount = $mb->tuition_subjects_count ?? $mb->tuitionSubjects()->count();
                                                            @endphp
                                                            <option value="{{ $mb->id }}" {{ $isCurrent ? 'selected' : '' }} {{ $isFull ? 'disabled' : '' }}>
                                                                👥 [{{ $mb->batch_code }}] {{ $mb->batch_name }} ({{ $bCount }}/{{ $mb->max_students }} Enrolled){{ !empty($mb->formatted_schedule) && $mb->formatted_schedule !== 'Schedule not set' ? ' • Time: ' . $mb->formatted_schedule : '' }}{{ $isCurrent ? ' (CURRENT)' : '' }}{{ $isFull ? ' - FULL' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @else
                                                    <option value="" disabled>-- No Batches for {{ $item['curriculum'] }} • {{ $item['grade'] }} • {{ $item['name'] }} --</option>
                                                @endif
                                            </select>
                                            @if($matchingBatches->isNotEmpty())
                                                <small class="text-success fs-11 mt-1 d-block">
                                                    <i class="ti ti-check me-1"></i><strong>{{ $matchingBatches->count() }}</strong> matching batch(es) available for {{ $item['curriculum'] }} &bull; {{ $item['grade'] }} &bull; {{ $item['name'] }}.
                                                </small>
                                            @else
                                                <small class="text-muted fs-11 mt-1 d-block">
                                                    <i class="ti ti-info-circle me-1"></i>No open batch found for {{ $item['curriculum'] }} &bull; {{ $item['grade'] }} &bull; {{ $item['name'] }}.
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary btn-sm fw-bold">
                                            <i class="ti ti-check me-1"></i> Update Batch Assignment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupBatchFacultySync() {
        document.querySelectorAll('.batch-select-trigger').forEach(function (batchSelect) {
            const targetSelector = batchSelect.getAttribute('data-target');
            const noteSelector   = batchSelect.getAttribute('data-note');
            const badgeSelector  = batchSelect.getAttribute('data-badge');

            const facultySelect = targetSelector ? document.querySelector(targetSelector) : null;
            const noteDiv       = noteSelector ? document.querySelector(noteSelector) : null;
            const badgeEl       = badgeSelector ? document.querySelector(badgeSelector) : null;

            if (!facultySelect) return;

            // Preserve initial/normal state for "Individual" mode
            if (!facultySelect.dataset.normalOptions) {
                facultySelect.dataset.normalOptions = facultySelect.innerHTML;
                facultySelect.dataset.normalValue = facultySelect.value;
            }
            if (noteDiv && !noteDiv.dataset.normalNote) {
                noteDiv.dataset.normalNote = noteDiv.innerHTML;
            }

            function syncFacultyWithBatch() {
                const selectedOption = batchSelect.options[batchSelect.selectedIndex];
                const batchVal = batchSelect.value;

                if (batchVal && batchVal !== 'individual') {
                    // Batch mode selected
                    const facultyId   = selectedOption ? selectedOption.getAttribute('data-faculty-id') : null;
                    const facultyName = selectedOption ? selectedOption.getAttribute('data-faculty-name') : '';
                    const facultyCode = selectedOption ? selectedOption.getAttribute('data-faculty-code') : '';
                    const facultyQual = selectedOption ? selectedOption.getAttribute('data-faculty-qual') : '';

                    if (badgeEl) {
                        badgeEl.className = 'badge bg-success-subtle text-success border border-success-subtle fs-11 px-2 py-0';
                        badgeEl.innerHTML = '<i class="ti ti-users me-1"></i>Batch Staff';
                    }

                    if (facultyId) {
                        // Check if this faculty exists in the select options
                        let opt = facultySelect.querySelector('option[value="' + facultyId + '"]');
                        if (!opt) {
                            opt = document.createElement('option');
                            opt.value = facultyId;
                            opt.textContent = '✓ ' + (facultyName || 'Staff') + (facultyCode ? ' (' + facultyCode + ')' : '') + (facultyQual || '') + ' - Batch Assigned';
                            facultySelect.appendChild(opt);
                        }
                        facultySelect.value = facultyId;

                        if (noteDiv) {
                            noteDiv.innerHTML = '<span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2 fs-11 d-inline-flex align-items-center mt-1">' +
                                '<i class="ti ti-check me-1"></i> Assigned Batch Staff: <strong>' + (facultyName || 'Faculty') + '</strong>' + 
                                (facultyCode ? ' (' + facultyCode + ')' : '') + '</span>';
                        }
                    } else {
                        // Batch has no assigned faculty yet
                        if (noteDiv) {
                            noteDiv.innerHTML = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle py-1 px-2 fs-11 d-inline-flex align-items-center mt-1">' +
                                '<i class="ti ti-alert-triangle me-1"></i> This batch does not have an assigned faculty yet. Please select from matching staff.</span>';
                        }
                    }
                } else {
                    // Individual (1-on-1 Tuition) mode
                    if (badgeEl) {
                        badgeEl.className = 'badge bg-light text-muted border fs-11 px-2 py-0';
                        badgeEl.innerHTML = '<i class="ti ti-user me-1"></i>Individual (Curriculum/Grade/Subject)';
                    }

                    // Restore normal matching options
                    if (facultySelect.dataset.normalOptions) {
                        facultySelect.innerHTML = facultySelect.dataset.normalOptions;
                        if (facultySelect.dataset.normalValue) {
                            facultySelect.value = facultySelect.dataset.normalValue;
                        }
                    }

                    if (noteDiv) {
                        noteDiv.innerHTML = noteDiv.dataset.normalNote || 
                            '<small class="text-muted fs-11 d-block"><i class="ti ti-filter me-1 text-primary"></i>Filtered by student\'s Curriculum, Grade & Subject.</small>';
                    }
                }
            }

            batchSelect.removeEventListener('change', syncFacultyWithBatch);
            batchSelect.addEventListener('change', syncFacultyWithBatch);
        });
    }

    setupBatchFacultySync();

    // Re-sync when any modal is opened
    document.addEventListener('show.bs.modal', function () {
        setupBatchFacultySync();
    });
});
</script>
@endsection
