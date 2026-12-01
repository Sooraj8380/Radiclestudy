@extends('students.layout')

@section('styles')
<style>
    .student-daily-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
        background: #ffffff;
    }
    .student-daily-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }
    .class-session-item {
        border-radius: 14px;
        border: 1px solid #e9ecef;
        background: #ffffff;
        transition: all 0.2s ease;
    }
    .class-session-item:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(0,0,0,0.04);
    }
    .class-session-item.faculty-available {
        border-left: 5px solid #12b76a;
    }
    .class-session-item.faculty-unavailable {
        border-left: 5px solid #f04438;
        background: #fffdfd;
    }
    .class-session-item.faculty-cancelled {
        border-left: 5px solid #64748b;
        background: #f8fafc;
        opacity: 0.88;
    }
    .class-session-item.faculty-pending {
        border-left: 5px solid #f59e0b;
    }
    .time-slot-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13.5px;
        font-weight: 700;
        padding: 0.4rem 0.75rem;
        border-radius: 8px;
        background: #f1f5f9;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
</style>
@endsection

@section('content')
<div class="content container-fluid p-4">

    <!-- Page Header & Date Navigator -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold text-dark mb-0">Today's Classes</h4>
                @if($isToday)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                        <i class="ti ti-point-filled"></i> Today's Schedule
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 fs-12 fw-semibold">
                        {{ $carbonDate->format('d M Y') }}
                    </span>
                @endif
            </div>
            <p class="text-muted fs-13 mb-0">
                View your scheduled sessions, check faculty availability in real-time, and mark your availability.
            </p>
        </div>

        <!-- Date Controls -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.daily_classes.index', ['date' => $carbonDate->copy()->subDay()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-sm shadow-none" title="Previous Day">
                <i class="ti ti-chevron-left me-1"></i> Prev
            </a>

            @if(!$isToday)
                <a href="{{ route('student.daily_classes.index') }}" class="btn btn-primary btn-sm shadow-none">
                    <i class="ti ti-calendar-event me-1"></i> Jump to Today
                </a>
            @else
                <span class="btn btn-light btn-sm fw-bold border text-primary disabled shadow-none">
                    <i class="ti ti-calendar me-1"></i> {{ $dayName }}, {{ $carbonDate->format('d M') }}
                </span>
            @endif

            <a href="{{ route('student.daily_classes.index', ['date' => $carbonDate->copy()->addDay()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-sm shadow-none" title="Next Day">
                Next <i class="ti ti-chevron-right ms-1"></i>
            </a>

            <!-- Date Picker Form -->
            <form action="{{ route('student.daily_classes.index') }}" method="GET" class="d-inline-flex align-items-center ms-1">
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" style="width: 145px;" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-circle-check fs-18"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-18"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Summary Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="student-daily-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Total Classes</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $counts['total'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-event fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-muted">{{ $dayName }}, {{ $carbonDate->format('d M Y') }}</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="student-daily-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Faculty Available</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ $counts['faculty_available'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-user-check fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-success fw-semibold">Staff ready to conduct class</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="student-daily-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Your Status: Available</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ $counts['student_available'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-success fw-semibold">Confirmed attending</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="student-daily-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Pending Response</span>
                        <h3 class="fw-bold text-warning mt-1 mb-0">{{ $counts['student_pending'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-clock-pause fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-warning fw-semibold">Needs your confirmation</div>
            </div>
        </div>
    </div>

    <!-- Scheduled Classes List -->
    @if($sessions->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <div class="avatar avatar-xl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="ti ti-calendar-off fs-32"></i>
                </div>
                <h5 class="fw-bold text-dark">No Classes Scheduled</h5>
                <p class="text-muted fs-13 mb-3">
                    You have no batch or 1-on-1 tuition classes scheduled for {{ $dayName }}, {{ $carbonDate->format('d M Y') }}.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('student.daily_classes.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-calendar me-1"></i> Today's Schedule
                    </a>
                    <a href="{{ route('student.calendar') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-eye me-1"></i> View Full Calendar
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($sessions as $session)
                @php
                    $attendance = $session->studentAttendances->firstWhere('student_detail_id', $studentDetail->id);
                    $myStatus = $attendance ? $attendance->status : 'pending';
                    $facultyStatus = $session->status;
                    $meetLink = $session->meet_link;
                    $facultyName = $session->faculty?->user?->name ?? 'Faculty Staff';
                @endphp
                <div class="col-12">
                    <div class="class-session-item faculty-{{ $facultyStatus }} p-3 shadow-sm">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                            
                            <!-- Left: Timing & Class Details -->
                            <div class="d-flex align-items-start gap-3 flex-wrap">
                                <div>
                                    <div class="time-slot-badge mb-2">
                                        <i class="ti ti-clock text-primary"></i>
                                        {{ $session->time_slot ?: 'Time TBD' }}
                                    </div>
                                    <div class="text-center">
                                        @if($session->class_type === 'batch')
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-school me-1"></i> Batch Class
                                            </span>
                                        @elseif($session->class_type === 'one_to_one')
                                            <span class="badge bg-purple-subtle text-purple border border-purple-subtle px-2 py-1 fs-11 fw-semibold" style="background:#f4f3ff; color:#5925dc; border-color:#d9d6fe;">
                                                <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                            </span>
                                        @endif
                                        @if($session->is_extra_hour)
                                            <div class="mt-1">
                                                <span class="badge text-white px-2 py-0.5 fs-10 fw-bold" style="background:#7c3aed !important;" title="Extra Hour Session">
                                                    <i class="ti ti-clock-plus me-0.5"></i> Extra Class
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="border-start ps-3">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold text-dark mb-0">{{ $session->title }}</h5>

                                        <!-- Extra Class Small Reference Badge -->
                                        @if($session->is_extra_hour)
                                            <span class="badge text-white px-2.5 py-1 fs-12 fw-semibold" style="background:#7c3aed !important;">
                                                <i class="ti ti-clock-plus me-1"></i> Extra Class
                                            </span>
                                        @endif

                                        <!-- Makeup Class Badge -->
                                        @if($session->is_rescheduled)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-bolt me-1"></i> Makeup Class @if($session->rescheduledFrom) (From {{ \Carbon\Carbon::parse($session->rescheduledFrom->session_date)->format('d M') }}) @endif
                                            </span>
                                        @endif

                                        <!-- Faculty Status Pill (Real-time from Faculty) -->
                                        @if($facultyStatus === 'available')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-circle-check me-1"></i> Faculty: Available
                                            </span>
                                        @elseif($facultyStatus === 'unavailable')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-user-x me-1"></i> Faculty: Unavailable
                                            </span>
                                        @elseif($facultyStatus === 'cancelled')
                                            @php $rStage = $session->reschedule_stage; @endphp
                                            @if($rStage === 'pending_reschedule')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-clock-pause me-1"></i> Cancelled &bull; Pending Reschedule
                                                </span>
                                            @elseif($rStage === 'rescheduled_upcoming')
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-calendar-share me-1"></i> Rescheduled to: {{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }} ({{ $session->rescheduledTo?->time_slot }})
                                                </span>
                                            @elseif($rStage === 'completed_after_reschedule')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }})
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-ban me-1"></i> Faculty: Cancelled
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-clock-pause me-1"></i> Faculty: Pending Confirmation
                                            </span>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center gap-3 text-muted fs-13 flex-wrap mb-2">
                                        <span><i class="ti ti-book text-muted me-1"></i> <strong>Subject:</strong> {{ preg_replace('/\s*\(Extra Hour\)/i', '', $session->subject ?? '-') }}</span>
                                        @if($session->grade)
                                            <span><i class="ti ti-certificate text-muted me-1"></i> <strong>Grade:</strong> {{ $session->grade }}</span>
                                        @endif
                                        @if($session->curriculum)
                                            <span><i class="ti ti-school text-muted me-1"></i> <strong>Curriculum:</strong> {{ $session->curriculum }}</span>
                                        @endif
                                        <span><i class="ti ti-user text-muted me-1"></i> <strong>Tutor:</strong> {{ $facultyName }}</span>
                                    </div>

                                    <!-- Faculty Note or Extra Session Purpose -->
                                    @if(!empty($session->reason) && in_array($facultyStatus, ['unavailable', 'cancelled']))
                                        <div class="p-2 rounded bg-light border-start border-3 border-danger fs-12 text-dark mt-2">
                                            <strong><i class="ti ti-info-circle me-1 text-danger"></i> Faculty Notice:</strong> {{ $session->reason }}
                                        </div>
                                    @elseif(!empty($session->reason) && $session->is_extra_hour && !in_array($session->reason, ['Extra Hour Session', 'Extra Hour']))
                                        <div class="p-2 rounded bg-light border-start border-3 fs-12 text-dark mt-2" style="border-color: #7c3aed !important;">
                                            <strong><i class="ti ti-notes me-1" style="color: #7c3aed;"></i> Extra Session Purpose:</strong> {{ $session->reason }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Right: Student Availability Status & Direct Action Buttons -->
                            <div class="d-flex flex-column align-items-end justify-content-between gap-2 ms-auto">
                                
                                <!-- Student's Own Availability Display -->
                                <div class="text-end">
                                    <div class="fs-11 text-muted text-uppercase fw-semibold mb-1">Your Availability</div>
                                    @if($myStatus === 'available')
                                        <span class="badge bg-success text-white px-2.5 py-1.5 fs-12 fw-semibold">
                                            <i class="ti ti-check me-1"></i> Available
                                        </span>
                                    @elseif($myStatus === 'unavailable')
                                        <span class="badge bg-danger text-white px-2.5 py-1.5 fs-12 fw-semibold">
                                            <i class="ti ti-x me-1"></i> Unavailable
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2.5 py-1.5 fs-12 fw-semibold">
                                            <i class="ti ti-clock me-1"></i> Not Marked
                                        </span>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end mt-2">
                                    
                                    <!-- Mark Available Button -->
                                    <form action="{{ route('student.daily_classes.status', $session->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="available">
                                        <button type="submit" class="btn btn-sm {{ $myStatus === 'available' ? 'btn-success text-white' : 'btn-outline-success' }} shadow-none d-inline-flex align-items-center gap-1" title="Mark yourself available for this session">
                                            <i class="ti ti-check"></i> Mark Available
                                        </button>
                                    </form>

                                    <!-- Mark Unavailable Button -->
                                    <form action="{{ route('student.daily_classes.status', $session->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="unavailable">
                                        <button type="submit" class="btn btn-sm {{ $myStatus === 'unavailable' ? 'btn-danger text-white' : 'btn-outline-danger' }} shadow-none d-inline-flex align-items-center gap-1" title="Mark yourself unavailable for this session">
                                            <i class="ti ti-x"></i> Mark Unavailable
                                        </button>
                                    </form>

                                    <!-- Google Meet Classroom Link -->
                                    @if(!empty($meetLink))
                                        <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary shadow-none d-inline-flex align-items-center gap-1 {{ in_array($facultyStatus, ['unavailable', 'cancelled']) ? 'disabled opacity-50' : '' }}" title="Join Google Meet Classroom">
                                            <i class="ti ti-video"></i> Join Meet
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Cancelled & Rescheduled Classes Lifecycle Registry -->
    <div class="mt-5 pt-3 border-top">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">
                    <i class="ti ti-calendar-time text-primary me-1"></i> Cancelled & Rescheduled Classes Registry
                </h5>
                <p class="text-muted fs-13 mb-0">
                    Track classes that were cancelled, view their rescheduled makeup dates, and check completed makeup sessions.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12">
                    {{ $pendingRescheduleClasses->count() }} Pending
                </span>
                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fs-12">
                    {{ $upcomingRescheduledClasses->count() }} Rescheduled
                </span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12">
                    {{ $completedRescheduledClasses->count() }} Completed
                </span>
            </div>
        </div>

        <!-- Registry Tabs -->
        <ul class="nav nav-pills mb-3 gap-2" id="rescheduleRegistryTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active btn-sm py-1.5 px-3" id="tab-pending-reschedule" data-bs-toggle="pill" data-bs-target="#content-pending-reschedule" type="button" role="tab">
                    <i class="ti ti-clock-pause me-1"></i> Pending Reschedule ({{ $pendingRescheduleClasses->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link btn-sm py-1.5 px-3" id="tab-upcoming-rescheduled" data-bs-toggle="pill" data-bs-target="#content-upcoming-rescheduled" type="button" role="tab">
                    <i class="ti ti-calendar-share me-1"></i> Upcoming Rescheduled ({{ $upcomingRescheduledClasses->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link btn-sm py-1.5 px-3" id="tab-completed-rescheduled" data-bs-toggle="pill" data-bs-target="#content-completed-rescheduled" type="button" role="tab">
                    <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ $completedRescheduledClasses->count() }})
                </button>
            </li>
        </ul>

        <div class="tab-content" id="rescheduleRegistryContent">
            <!-- 1. Pending Reschedule Pane -->
            <div class="tab-pane fade show active" id="content-pending-reschedule" role="tabpanel">
                @if($pendingRescheduleClasses->isEmpty())
                    <div class="card border-0 bg-light p-4 text-center">
                        <i class="ti ti-circle-check text-success fs-32 mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">No Classes Pending Reschedule</h6>
                        <p class="text-muted fs-13 mb-0">All your classes are currently on schedule.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($pendingRescheduleClasses as $ps)
                            <div class="col-12">
                                <div class="card border-start border-3 border-warning p-3 shadow-sm bg-white">
                                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                <h6 class="fw-bold text-dark mb-0">{{ $ps->title }}</h6>
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5 fs-11">
                                                    <i class="ti ti-clock-pause me-1"></i> Awaiting Makeup Slot
                                                </span>
                                            </div>
                                            <div class="text-muted fs-12 mb-2">
                                                <span><i class="ti ti-book me-1"></i> Subject: <strong>{{ $ps->subject ?? '-' }}</strong></span> &bull; 
                                                <span><i class="ti ti-calendar-off me-1"></i> Cancelled Date: <strong>{{ \Carbon\Carbon::parse($ps->session_date)->format('D, d M Y') }}</strong> ({{ $ps->time_slot }})</span> &bull; 
                                                <span><i class="ti ti-user me-1"></i> Faculty: <strong>{{ $ps->faculty?->user?->name ?? 'Tutor' }}</strong></span>
                                            </div>
                                            @if(!empty($ps->reason))
                                                <div class="p-2 bg-light rounded text-dark fs-12 mb-2 border">
                                                    <strong>Notice:</strong> {{ $ps->reason }}
                                                </div>
                                            @endif
                                            <div class="fs-12 text-muted">
                                                <i class="ti ti-info-circle text-primary me-1"></i>
                                                Your faculty / administration will reschedule a makeup date and time. You will receive an automated WhatsApp confirmation once scheduled.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 2. Upcoming Rescheduled Makeup Classes Pane -->
            <div class="tab-pane fade" id="content-upcoming-rescheduled" role="tabpanel">
                @if($upcomingRescheduledClasses->isEmpty())
                    <div class="card border-0 bg-light p-4 text-center">
                        <i class="ti ti-calendar-off text-muted fs-32 mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">No Upcoming Rescheduled Classes</h6>
                        <p class="text-muted fs-13 mb-0">You currently have no makeup classes scheduled.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($upcomingRescheduledClasses as $us)
                            @php
                                $makeupSession = $us->is_rescheduled ? $us : $us->rescheduledTo;
                                $originalSession = $us->is_rescheduled ? $us->rescheduledFrom : $us;
                                $meetLink = $makeupSession?->meet_link;
                            @endphp
                            @if($makeupSession)
                                <div class="col-12">
                                    <div class="card border-start border-3 border-info p-3 shadow-sm bg-white">
                                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                    <h6 class="fw-bold text-dark mb-0">{{ $makeupSession->title }}</h6>
                                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 fs-11 fw-semibold">
                                                        <i class="ti ti-bolt me-1"></i> Rescheduled Makeup Class
                                                    </span>
                                                </div>
                                                <div class="text-muted fs-12 mb-2">
                                                    <span><i class="ti ti-book me-1"></i> Subject: <strong>{{ $makeupSession->subject ?? '-' }}</strong></span> &bull; 
                                                    <span><i class="ti ti-user me-1"></i> Tutor: <strong>{{ $makeupSession->faculty?->user?->name ?? 'Faculty Staff' }}</strong></span>
                                                    @if($originalSession)
                                                        &bull; <span><i class="ti ti-calendar-off me-1"></i> Originally: {{ \Carbon\Carbon::parse($originalSession->session_date)->format('d M') }} ({{ $originalSession->time_slot }})</span>
                                                    @endif
                                                </div>

                                                <!-- New Makeup Timing -->
                                                <div class="p-2.5 rounded bg-info-subtle text-dark border border-info-subtle d-inline-flex align-items-center gap-2 mb-2">
                                                    <i class="ti ti-calendar-event fs-18 text-info"></i>
                                                    <div>
                                                        <strong>New Scheduled Time:</strong> 
                                                        {{ \Carbon\Carbon::parse($makeupSession->session_date)->format('D, d M Y') }} at <strong>{{ $makeupSession->time_slot }}</strong>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Google Meet Button & Jump Link -->
                                            <div class="text-end d-flex flex-column align-items-end gap-2">
                                                @if(!empty($meetLink))
                                                    <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm shadow-none d-inline-flex align-items-center gap-1">
                                                        <i class="ti ti-video"></i> Join Google Meet
                                                    </a>
                                                    <span class="fs-11 text-muted"><i class="ti ti-check text-success"></i> Same class link</span>
                                                @endif
                                                <a href="{{ route('student.daily_classes.index', ['date' => \Carbon\Carbon::parse($makeupSession->session_date)->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-sm shadow-none">
                                                    <i class="ti ti-arrow-right me-1"></i> Open in Daily View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Completed After Reschedule Pane -->
            <div class="tab-pane fade" id="content-completed-rescheduled" role="tabpanel">
                @if($completedRescheduledClasses->isEmpty())
                    <div class="card border-0 bg-light p-4 text-center">
                        <i class="ti ti-notes-off text-muted fs-32 mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">No Completed Makeup Classes Yet</h6>
                        <p class="text-muted fs-13 mb-0">Past completed makeup sessions will appear here.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($completedRescheduledClasses as $cs)
                            @php
                                $makeupSession = $cs->is_rescheduled ? $cs : $cs->rescheduledTo;
                                $originalSession = $cs->is_rescheduled ? $cs->rescheduledFrom : $cs;
                            @endphp
                            @if($makeupSession)
                                <div class="col-12">
                                    <div class="card border-start border-3 border-success p-3 shadow-sm bg-white">
                                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                    <h6 class="fw-bold text-dark mb-0">{{ $makeupSession->title }}</h6>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 fs-11 fw-semibold">
                                                        <i class="ti ti-check-double me-1"></i> Completed After Reschedule
                                                    </span>
                                                </div>
                                                <div class="text-muted fs-12">
                                                    <span><i class="ti ti-book me-1"></i> Subject: <strong>{{ $makeupSession->subject ?? '-' }}</strong></span> &bull; 
                                                    <span><i class="ti ti-calendar me-1"></i> Conducted on: <strong>{{ \Carbon\Carbon::parse($makeupSession->session_date)->format('D, d M Y') }}</strong> ({{ $makeupSession->time_slot }})</span> &bull; 
                                                    <span><i class="ti ti-user me-1"></i> Faculty: <strong>{{ $makeupSession->faculty?->user?->name ?? 'Tutor' }}</strong></span>
                                                    @if($originalSession)
                                                        &bull; <span class="text-muted fs-11">(Replaced cancelled session of {{ \Carbon\Carbon::parse($originalSession->session_date)->format('d M Y') }})</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div>
                                                <span class="badge bg-light text-success border border-success px-2.5 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-circle-check me-1"></i> Attended / Completed
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

