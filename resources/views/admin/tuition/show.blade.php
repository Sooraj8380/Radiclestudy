@extends('admin.layout')

@section('content')
<div class="content">
@php
    $student = $tuition->studentDetail;
    $app = $tuition->application;

    // Student Information Fallbacks
    $studentName   = $student->student_name ?? $app->student_name ?? 'N/A';
    $enrollmentNo  = $student->enrollment_number ?? $app->enrollment_number ?? null;
    $studentType   = $student->student_type ?? $app->student_type ?? 'New Joinee';
    $studentStatus = $student->status ?? 'active';
    $parentName    = $student->parent_name ?? $app->parent_name ?? 'N/A';
    $relationship  = $student->relationship ?? $app->relationship ?? 'Parent';
    $phone         = $student->phone_number ?? $app->phone_number ?? 'N/A';
    $email         = $student->email ?? $app->email ?? 'N/A';
    $dob           = $student->dob ?? $app->dob ?? null;
    $age           = $student->age ?? $app->age ?? null;
    $gender        = $student->gender ?? $app->gender ?? 'N/A';
    $location      = $student->location ?? $app->location ?? 'N/A';
    $country       = $student->country ?? $app->country ?? null;
    $timezone      = $student->timezone ?? $app->timezone ?? 'IST (GMT+5:30)';
    $preferredTime = $student->preferred_time ?? $app->preferred_time ?? null;
    $schoolName    = $app->school_name ?? null;
    $studentAuth   = $student?->studentAuth;
    $studentInitial = strtoupper(substr($studentName, 0, 1));

    // Tuition Information
    $tuitionCode   = 'RSTU-' . str_pad($tuition->id, 7, '0', STR_PAD_LEFT);
    $appCode       = $app->application_code ?? ($tuition->application_id ? 'RSAPP-' . str_pad($tuition->application_id, 7, '0', STR_PAD_LEFT) : null);
    $curriculum    = $tuition->curriculum ?? $student->curriculum ?? $app->curriculum ?? 'N/A';
    $grade         = $tuition->grade ?? $student->grade ?? $app->grade ?? 'N/A';
    $courseType    = $tuition->course_type ?? $app->course_type ?? 'Standard';
    $subjectName   = $tuition->subjects ?? 'N/A';
    $isCompleted   = ($tuition->status === 'completed');
    $isDropped     = ($tuition->status === 'dropped');
    $joinedDate    = $tuition->joined_date ? \Carbon\Carbon::parse($tuition->joined_date)->format('d M Y') : ($tuition->created_at ? $tuition->created_at->format('d M Y') : 'N/A');

    // Batch & Faculty
    $assignedBatch = $tuition->batches->first();
    $isBatch       = !empty($assignedBatch);
    $faculty       = $tuition->faculty ?? ($assignedBatch ? $assignedBatch->faculty : null);
    $facultyUser   = $faculty?->user;
    $facultyName   = $facultyUser?->name ?? 'Not Assigned';
    $facultyEmail  = $facultyUser?->email ?? null;
    $facultyPhone  = $faculty?->phone ?? null;
    $facultyTz     = $faculty?->timezone ?? 'IST (GMT+5:30)';

    // Meet link
    $meetLink = $tuition->effective_meet_link;

    // Schedules
    $schedulesList = [];
    if (!empty($tuition->schedules) && is_array($tuition->schedules)) {
        $schedulesList = $tuition->schedules;
    } elseif ($tuition->tuitionSchedules && $tuition->tuitionSchedules->isNotEmpty()) {
        $schedulesList = $tuition->tuitionSchedules->map(function($ts) {
            return [
                'day'        => $ts->day,
                'time_slot'  => $ts->time_slot,
                'start_time' => $ts->start_time,
                'end_time'   => $ts->end_time,
            ];
        })->toArray();
    } elseif (!empty($tuition->days) && !empty($tuition->time_slots)) {
        foreach ((array) $tuition->days as $d) {
            foreach ((array) $tuition->time_slots as $ts) {
                $schedulesList[] = [
                    'day'       => $d,
                    'time_slot' => $ts,
                ];
            }
        }
    }
    $totalWeeklyHours = count($schedulesList);
@endphp

    <!-- Page Header & Action Controls -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                <a href="{{ route('admin.tuition.index') }}" class="btn btn-outline-secondary btn-sm p-1.5" title="Back to Tuition List">
                    <i class="ti ti-arrow-left fs-16"></i>
                </a>
                <h4 class="fw-bold mb-0 text-dark d-flex align-items-center">
                    <i class="ti ti-school me-2 text-primary"></i>Tuition Record: {{ $tuitionCode }}
                </h4>
                <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2.5 py-1">
                    {{ $tuitionCode }}
                </span>
                @if($isDropped)
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-12 fw-bold">
                        <i class="ti ti-ban fs-13 me-1"></i>Dropped
                    </span>
                    @if($tuition->dropped_date)
                        <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                            Dropped Date: {{ \Carbon\Carbon::parse($tuition->dropped_date)->format('d M Y') }}
                        </span>
                    @endif
                @elseif($isCompleted)
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-12 fw-bold">
                        <i class="ti ti-circle-check fs-13 me-1"></i>Completed
                    </span>
                    @if($tuition->completed_date)
                        <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                            Completed Date: {{ \Carbon\Carbon::parse($tuition->completed_date)->format('d M Y') }}
                        </span>
                    @endif
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-12 fw-bold">
                        <i class="ti ti-activity fs-13 me-1"></i>Current (Active)
                    </span>
                @endif
            </div>
            <p class="text-muted fs-13 mb-0">
                Viewing enrolled student profile and weekly tuition schedule details for <strong>{{ $studentName }}</strong>.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.tuition.index') }}" class="btn btn-outline-secondary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-list me-1 fs-16"></i> Tuition List
            </a>
            <a href="{{ route('admin.tuition.edit', $tuition->id) }}" class="btn btn-primary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-edit me-1 fs-16"></i> Edit Tuition & Schedule
            </a>
            @if($tuition->student_detail_id)
                <a href="{{ route('admin.students.show', $tuition->student_detail_id) }}" class="btn btn-outline-primary btn-md fw-semibold d-inline-flex align-items-center" target="_blank">
                    <i class="ti ti-user me-1 fs-16"></i> View Full Student Profile
                </a>
            @endif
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

    <div class="row g-4">
        <!-- ========================================== -->
        <!-- 1. STUDENT DETAILS SECTION                 -->
        <!-- ========================================== -->
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                            <i class="ti ti-user fs-18"></i>
                        </span>
                        <div>
                            <h6 class="card-title mb-0 fw-bold text-dark">1. Student Details</h6>
                            <small class="text-muted fs-12">Enrolled student's identity, contact information, academic level & study timezone.</small>
                        </div>
                    </div>
                    <div>
                        @if ($studentType === 'Existing Student')
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-12 px-2.5 py-1 fw-bold">Existing Student</span>
                        @else
                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-12 px-2.5 py-1 fw-bold">New Joinee</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4 align-items-center">
                        <!-- Student Identity Column -->
                        <div class="col-lg-3 text-center border-end-lg pe-lg-4">
                            <div class="avatar avatar-xl bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 72px; height: 72px; font-size: 26px; font-weight: 700;">
                                {{ $studentInitial }}
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $studentName }}</h5>
                            <div class="mb-2">
                                @if(!empty($enrollmentNo))
                                    <span class="badge bg-white text-primary border border-primary-subtle fw-bold px-2.5 py-1 fs-12" id="student_enr_badge">
                                        <i class="ti ti-id me-1"></i>{{ $enrollmentNo }}
                                    </span>
                                @elseif($appCode)
                                    <span class="badge bg-light text-secondary border px-2.5 py-1 fs-12">
                                        <i class="ti ti-file-text me-1"></i>{{ $appCode }}
                                    </span>
                                @endif
                            </div>
                            <div>
                                <span class="badge {{ $studentStatus === 'active' ? 'bg-success' : 'bg-secondary' }} px-3 py-1 fs-11 text-uppercase fw-bold">
                                    {{ ucfirst($studentStatus) }}
                                </span>
                            </div>
                            @if(!empty($schoolName))
                                <div class="mt-2 text-muted fs-12">
                                    <i class="ti ti-building me-1"></i>{{ $schoolName }}
                                </div>
                            @endif
                        </div>

                        <!-- Personal, Contact & Location Grid -->
                        <div class="col-lg-9 ps-lg-4">
                            <div class="row g-3 fs-13">
                                <!-- Parent Name -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-users me-1 text-primary"></i> Parent / Guardian
                                        </div>
                                        <div class="fw-bold text-dark fs-14">{{ $parentName }}</div>
                                        <small class="text-muted">Relationship: {{ $relationship }}</small>
                                    </div>
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-phone me-1 text-primary"></i> Phone Number
                                        </div>
                                        <div class="fw-bold text-dark fs-14">{{ $phone }}</div>
                                        @if($phone !== 'N/A')
                                            <a href="tel:{{ $phone }}" class="fs-11 text-primary text-decoration-none mt-0.5 d-inline-block">
                                                <i class="ti ti-phone-call me-0.5"></i> Call Student
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Email Address -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-mail me-1 text-primary"></i> Email Address
                                        </div>
                                        <div class="fw-bold text-dark fs-13 text-truncate" title="{{ $email }}">{{ $email }}</div>
                                        @if($email !== 'N/A')
                                            <a href="mailto:{{ $email }}" class="fs-11 text-primary text-decoration-none mt-0.5 d-inline-block">
                                                <i class="ti ti-send me-0.5"></i> Send Email
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- DOB & Age -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-calendar me-1 text-primary"></i> DOB & Age
                                        </div>
                                        <div class="fw-bold text-dark fs-14">
                                            {{ $dob ? \Carbon\Carbon::parse($dob)->format('d M Y') : 'N/A' }}
                                        </div>
                                        <small class="text-muted">Age: {{ $age ? $age . ' years' : 'N/A' }} • Gender: {{ ucfirst($gender) }}</small>
                                    </div>
                                </div>

                                <!-- Location & Country -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-map-pin me-1 text-primary"></i> Location & Country
                                        </div>
                                        <div class="fw-bold text-dark fs-14 text-truncate" title="{{ $location }}">{{ $location }}</div>
                                        <small class="text-muted">Country: {{ $country ?? 'India' }}</small>
                                    </div>
                                </div>

                                <!-- Student Timezone & Available Window -->
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border h-100">
                                        <div class="text-muted fs-11 text-uppercase fw-semibold mb-1">
                                            <i class="ti ti-clock me-1 text-primary"></i> Student Timezone & Window
                                        </div>
                                        <div class="fw-bold text-dark fs-14">
                                            <i class="ti ti-world text-primary me-1"></i>{{ $timezone }}
                                        </div>
                                        @if(!empty($preferredTime))
                                            <small class="text-success fw-semibold d-block text-truncate mt-0.5" title="{{ $preferredTime }}">
                                                <i class="ti ti-clock-check me-0.5"></i>Pref: {{ $preferredTime }}
                                            </small>
                                        @else
                                            <small class="text-muted">No specific preferred window</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Student Portal Login Information (if available) -->
                            @if($studentAuth)
                                <div class="mt-3 p-3 bg-primary-subtle rounded-3 border border-primary-subtle d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-xs bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                            <i class="ti ti-key fs-14"></i>
                                        </span>
                                        <div>
                                            <span class="fs-12 fw-bold text-primary">Student Portal Login Credentials:</span>
                                            <span class="fs-12 text-dark font-monospace ms-1">Username: <strong>{{ $studentAuth->username }}</strong></span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge bg-white text-primary border border-primary-subtle fs-11 fw-semibold">
                                            Active Student Portal Account
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- 2. TUITION DETAILS SECTION                 -->
        <!-- ========================================== -->
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                            <i class="ti ti-book-2 fs-18"></i>
                        </span>
                        <div>
                            <h6 class="card-title mb-0 fw-bold text-dark">2. Tuition Details</h6>
                            <small class="text-muted fs-12">Subject curriculum, enrolled batch / 1-on-1 mode, faculty tutor, weekly timetable & classroom link.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @if($isBatch)
                            <span class="badge bg-primary text-white px-2.5 py-1 fs-12 fw-bold">
                                <i class="ti ti-users me-1"></i>Batch Mode Class
                            </span>
                        @else
                            <span class="badge bg-warning text-dark px-2.5 py-1 fs-12 fw-bold">
                                <i class="ti ti-user me-1"></i>Individual (1-on-1) Mode
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Academic & Class Mode Top Row -->
                    <div class="row g-3 mb-4">
                        <!-- Subject Title & Scope -->
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <small class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Enrolled Subject</small>
                                <div class="fs-16 fw-bold text-dark d-flex align-items-center mb-1">
                                    <i class="ti ti-book me-1.5 text-primary"></i>{{ $subjectName }}
                                </div>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="badge bg-white text-dark border fs-11 fw-semibold">{{ $curriculum }}</span>
                                    <span class="badge bg-white text-primary border fs-11 fw-semibold">{{ $grade }}</span>
                                    <span class="badge bg-white text-secondary border fs-11">{{ $courseType }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Class Delivery Mode / Batch -->
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <small class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Class Mode & Batch</small>
                                @if($isBatch && $assignedBatch)
                                    <div class="fs-14 fw-bold text-primary mb-1 d-flex align-items-center">
                                        <i class="ti ti-stack-2 me-1"></i>{{ $assignedBatch->batch_code }}
                                    </div>
                                    <div class="fs-12 text-dark fw-semibold mb-1">{{ $assignedBatch->batch_name }}</div>
                                    <a href="{{ route('admin.batches.show', $assignedBatch->id) }}" class="fs-11 text-primary text-decoration-none fw-semibold">
                                        <i class="ti ti-external-link me-0.5"></i> View Batch Workspace
                                    </a>
                                @else
                                    <div class="fs-14 fw-bold text-warning-emphasis mb-1 d-flex align-items-center">
                                        <i class="ti ti-user-check me-1 text-warning"></i> 1-on-1 Personalized
                                    </div>
                                    <div class="fs-12 text-muted">Dedicated custom weekly schedule tailored for this student.</div>
                                @endif
                            </div>
                        </div>

                        <!-- Assigned Tutor / Faculty -->
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <small class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Assigned Tutor / Faculty</small>
                                <div class="fs-14 fw-bold text-dark mb-1 d-flex align-items-center">
                                    <i class="ti ti-chalkboard me-1.5 text-primary"></i>{{ $facultyName }}
                                </div>
                                @if($faculty)
                                    <div class="fs-11 text-muted text-truncate" title="{{ $facultyEmail }}">{{ $facultyEmail ?? 'No email' }}</div>
                                    <div class="fs-11 text-muted">Tz: {{ $facultyTz }}</div>
                                    <a href="{{ route('admin.faculty.schedule', $faculty->id) }}" class="fs-11 text-primary text-decoration-none mt-1 d-inline-block">
                                        <i class="ti ti-calendar me-0.5"></i> View Tutor Calendar
                                    </a>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary fs-11">No faculty assigned</span>
                                @endif
                            </div>
                        </div>

                        <!-- Tuition Financials & Application -->
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <small class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Fee & Payment Status</small>
                                <div class="d-flex align-items-baseline gap-2 mb-1">
                                    <span class="fs-18 fw-bold text-success">
                                        ₹{{ number_format((float) ($monthlyFee ?? 0), 2) }}
                                    </span>
                                    <small class="text-muted fs-11">/ month</small>
                                </div>
                                <div class="fs-12 text-secondary mb-1">
                                    Hourly Rate: <strong>₹{{ number_format((float) ($hourlyFee ?? 0), 2) }}/hr</strong>
                                </div>
                                @if($app)
                                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                        @if(($app->payment_status ?? '') === 'paid')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-bold">
                                                <i class="ti ti-check me-0.5"></i> Paid
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11 fw-bold">
                                                <i class="ti ti-clock me-0.5"></i> Unpaid
                                            </span>
                                        @endif
                                        <a href="{{ route('admin.application.show', $app->id) }}" class="badge bg-white text-dark border fs-11 text-decoration-none">
                                            App: {{ $appCode }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Class Schedule & Timetable Card -->
                    <div class="card border rounded-3 overflow-hidden shadow-xs mb-4">
                        <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ti ti-calendar-time text-primary fs-18"></i>
                                <span class="fw-bold text-dark fs-13">Weekly Class Schedule & Time Slots</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-2.5 py-1 fw-bold">
                                    <i class="ti ti-clock me-1"></i>Total: {{ $totalWeeklyHours }} hr(s) / week
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-3">
                            @if(count($schedulesList) > 0)
                                <div class="row g-2 mb-3">
                                    @foreach($schedulesList as $s)
                                        @php
                                            $dayName = $s['day'] ?? 'Day';
                                            $slotTime = $s['time_slot'] ?? (($s['start_time'] ?? '') . ' - ' . ($s['end_time'] ?? ''));
                                        @endphp
                                        <div class="col-md-4 col-sm-6">
                                            <div class="p-2.5 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 11px;">
                                                        {{ substr($dayName, 0, 2) }}
                                                    </span>
                                                    <div>
                                                        <div class="fw-bold text-dark fs-13">{{ $dayName }}</div>
                                                        <div class="text-muted fs-11">{{ $slotTime }}</div>
                                                    </div>
                                                </div>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 fw-bold">
                                                    1 hr class
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Schedule formatted text overview & timezone conversion -->
                                <div class="p-3 bg-light-subtle rounded-3 border">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-6">
                                            <small class="text-muted fs-11 text-uppercase fw-semibold d-block">Tutor Timezone Schedule ({{ $facultyTz }}):</small>
                                            <div class="fs-13 fw-bold text-dark mt-0.5">
                                                {{ $tuition->formatted_schedule }}
                                            </div>
                                        </div>
                                        <div class="col-md-6 border-start-md ps-md-3">
                                            <small class="text-muted fs-11 text-uppercase fw-semibold d-block">Student Timezone Schedule ({{ $timezone }}):</small>
                                            <div class="fs-13 fw-bold text-success mt-0.5">
                                                {{ $tuition->getFormattedScheduleForTimezone($timezone, $country) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4 text-muted">
                                    <i class="ti ti-calendar-off fs-32 text-muted mb-1 d-block"></i>
                                    <div class="fw-semibold fs-13">No weekly class schedule set yet.</div>
                                    <small class="text-muted">Click "Edit Tuition & Schedule" above to pick weekly days and hours for this tuition.</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Online Classroom Meeting & Timeline Row -->
                    <div class="row g-3">
                        <!-- Live Classroom (Google Meet Link) -->
                        <div class="col-md-7">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="avatar avatar-xs bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">
                                            <i class="ti ti-video fs-14"></i>
                                        </span>
                                        <span class="fw-bold text-dark fs-13">Live Online Classroom (Google Meet)</span>
                                    </div>
                                    @if($meetLink && $meetLink->meet_link)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-semibold">
                                            <i class="ti ti-circle-check me-0.5"></i> Connected
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary fs-11">
                                            Not configured
                                        </span>
                                    @endif
                                </div>

                                @if($meetLink && $meetLink->meet_link)
                                    <p class="text-muted fs-12 mb-2">
                                        Use this dedicated meeting room for class sessions with student <strong>{{ $studentName }}</strong>.
                                    </p>
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" id="meet_link_input" class="form-control bg-white font-monospace fs-12" value="{{ $meetLink->meet_link }}" readonly>
                                        <button type="button" class="btn btn-outline-primary" onclick="copyMeetLink()" title="Copy Meeting URL">
                                            <i class="ti ti-copy me-1"></i> Copy
                                        </button>
                                        <a href="{{ $meetLink->meet_link }}" target="_blank" class="btn btn-success fw-semibold">
                                            <i class="ti ti-video me-1"></i> Join Class
                                        </a>
                                    </div>
                                    @if($meetLink->meet_code)
                                        <small class="text-muted fs-11">
                                            Meeting Code: <code>{{ $meetLink->meet_code }}</code>
                                        </small>
                                    @endif
                                @else
                                    <p class="text-muted fs-12 mb-2">
                                        A Google Meet classroom link has not been generated for this tuition yet. You can generate or attach one in the tuition editor.
                                    </p>
                                    <a href="{{ route('admin.tuition.edit', $tuition->id) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                        <i class="ti ti-link me-1"></i> Configure Classroom Link
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Tuition Enrolment Timeline -->
                        <div class="col-md-5">
                            <div class="p-3 bg-light rounded-3 border h-100">
                                <span class="fw-bold text-dark fs-13 d-flex align-items-center mb-2">
                                    <i class="ti ti-history me-1.5 text-primary"></i> Enrolment Timeline
                                </span>
                                <ul class="list-unstyled mb-0 fs-12">
                                    <li class="d-flex justify-content-between py-1 border-bottom">
                                        <span class="text-muted">Joined / Start Date:</span>
                                        <span class="fw-semibold text-dark">{{ $joinedDate }}</span>
                                    </li>
                                    <li class="d-flex justify-content-between py-1 border-bottom">
                                        <span class="text-muted">Record Created:</span>
                                        <span class="fw-semibold text-dark">{{ $tuition->created_at ? $tuition->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                                    </li>
                                    <li class="d-flex justify-content-between py-1">
                                        <span class="text-muted">Last Updated:</span>
                                        <span class="fw-semibold text-dark">{{ $tuition->updated_at ? $tuition->updated_at->format('d M Y, h:i A') : 'N/A' }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyMeetLink() {
    const input = document.getElementById('meet_link_input');
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        alert('Google Meet link copied to clipboard!');
    }).catch(() => {
        document.execCommand('copy');
        alert('Google Meet link copied to clipboard!');
    });
}
</script>
@endsection
