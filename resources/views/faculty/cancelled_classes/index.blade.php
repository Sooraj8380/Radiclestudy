@extends('faculty.layout')

@section('styles')
<style>
    .cancelled-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
        background: #ffffff;
    }
    .cancelled-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }
    .badge-soft-success {
        background-color: #ecfdf5 !important;
        color: #027a48 !important;
        border: 1px solid #a7f3d0 !important;
    }
    .badge-soft-warning {
        background-color: #fffbeb !important;
        color: #b54708 !important;
        border: 1px solid #fde68a !important;
    }
    .badge-soft-danger {
        background-color: #fef2f2 !important;
        color: #b42318 !important;
        border: 1px solid #fecdca !important;
    }
    .badge-soft-primary {
        background-color: #eff6ff !important;
        color: #175cd3 !important;
        border: 1px solid #bfdbfe !important;
    }
    .badge-soft-secondary {
        background-color: #f8fafc !important;
        color: #475467 !important;
        border: 1px solid #e2e8f0 !important;
    }
    .badge-soft-purple {
        background-color: #f4f3ff !important;
        color: #5925dc !important;
        border: 1px solid #d9d6fe !important;
    }
    .time-slot-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        font-weight: 700;
        padding: 0.35rem 0.65rem;
        border-radius: 8px;
        background: #f1f5f9;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .btn-view-details {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 6px;
        color: #475467;
        border: 1px solid #d0d5dd;
        background-color: #ffffff;
        transition: all 0.15s ease-in-out;
        flex-shrink: 0;
    }
    .btn-view-details:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    .btn-close-grey {
        background-color: #f1f3f5 !important;
        border: none !important;
        color: #6c757d !important;
        font-size: 15px !important;
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        opacity: 0.85;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        box-shadow: none !important;
    }
    .btn-close-grey:hover {
        color: #1e293b !important;
        background-color: #e2e8f0 !important;
        opacity: 1;
    }
    .btn-close-grey i {
        color: #64748b !important;
    }
    .modal-detail-card {
        border: 1px solid #eaecf0;
        background-color: #ffffff;
        border-radius: 10px;
        padding: 1.15rem 1.25rem;
    }
    .modal-header-close-btn {
        background: transparent;
        border: none;
        color: #ffffff;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
    }
    .modal-header-close-btn:hover {
        background: rgba(255, 255, 255, 0.15);
    }
</style>
@endsection

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-sm-8">
                <h4 class="page-title mb-1 d-flex align-items-center gap-2">
                    <i class="ti ti-calendar-off text-danger fs-24"></i>
                    <span>Cancelled Classes & Rescheduling</span>
                </h4>
                <p class="text-muted fs-13 mb-0">
                    Review your cancelled sessions, check mutual availability with students, and schedule makeup classes with preserved Google Meet links.
                </p>
            </div>
            <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                <a href="{{ route('faculty.daily_classes.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="ti ti-calendar-check me-1"></i> Today's Classes
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Metric KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Cancelled -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}" class="text-decoration-none">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'all' ? 'border-primary shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Cancelled</span>
                        <span class="avatar avatar-sm bg-danger-subtle text-danger rounded-circle">
                            <i class="ti ti-calendar-off fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark">{{ $counts['total'] }}</h3>
                    <div class="fs-12 text-muted">Your cancelled classes</div>
                </div>
            </a>
        </div>

        <!-- Pending Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}" class="text-decoration-none">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'pending' ? 'border-warning shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-warning fw-bold text-uppercase">Pending Reschedule</span>
                        <span class="avatar avatar-sm bg-warning-subtle text-warning rounded-circle">
                            <i class="ti ti-clock-pause fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-warning">{{ $counts['pending'] }}</h3>
                    <div class="fs-12 text-muted">Awaiting makeup slot booking</div>
                </div>
            </a>
        </div>

        <!-- Rescheduled Makeup Sessions -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}" class="text-decoration-none">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'rescheduled' ? 'border-info shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-info fw-bold text-uppercase">Rescheduled Upcoming</span>
                        <span class="avatar avatar-sm bg-info-subtle text-info rounded-circle">
                            <i class="ti ti-calendar-share fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-info">{{ $counts['rescheduled'] }}</h3>
                    <div class="fs-12 text-muted">Upcoming makeup sessions</div>
                </div>
            </a>
        </div>

        <!-- Completed After Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}" class="text-decoration-none">
                <div class="cancelled-stat-card p-3 {{ $statusFilter === 'completed' ? 'border-success shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-success fw-bold text-uppercase">Completed After Reschedule</span>
                        <span class="avatar avatar-sm bg-success-subtle text-success rounded-circle">
                            <i class="ti ti-check-double fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-success">{{ $counts['completed'] }}</h3>
                    <div class="fs-12 text-muted">Successfully conducted</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('faculty.cancelled_classes.index') }}" method="GET" id="facultyCancelledFilterForm">
                <!-- Lifecycle Tab Bar -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom pb-3 mb-3">
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}"
                           class="btn {{ $statusFilter === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">
                            All Cancelled ({{ $counts['total'] }})
                        </a>
                        <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}"
                           class="btn {{ $statusFilter === 'pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
                            <i class="ti ti-clock-pause me-1"></i> Pending Reschedule ({{ $counts['pending'] }})
                        </a>
                        <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}"
                           class="btn {{ $statusFilter === 'rescheduled' ? 'btn-info text-white fw-bold' : 'btn-outline-info' }}">
                            <i class="ti ti-calendar-share me-1"></i> Rescheduled Upcoming ({{ $counts['rescheduled'] }})
                        </a>
                        <a href="{{ route('faculty.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}"
                           class="btn {{ $statusFilter === 'completed' ? 'btn-success fw-bold' : 'btn-outline-success' }}">
                            <i class="ti ti-check-double me-1"></i> Completed ({{ $counts['completed'] }})
                        </a>
                    </div>

                    <input type="hidden" name="reschedule_status" value="{{ $statusFilter }}">
                </div>

                <!-- Secondary Filters Row -->
                <div class="row g-2 align-items-end">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">From Date</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">To Date</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">Class Type</label>
                        <select name="class_type" class="form-select form-select-sm">
                            <option value="">All Class Types</option>
                            <option value="one_to_one" {{ $classType === 'one_to_one' ? 'selected' : '' }}>1-on-1 Tuition</option>
                            <option value="batch" {{ $classType === 'batch' ? 'selected' : '' }}>Batch Class</option>
                            <option value="demo_class" {{ $classType === 'demo_class' ? 'selected' : '' }}>Demo Class</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-8">
                        <label class="form-label fs-12 fw-semibold text-muted mb-1">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Subject, student, batch..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary"><i class="ti ti-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-4">
                        <a href="{{ route('faculty.cancelled_classes.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="Reset Filters">
                            <i class="ti ti-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($sessions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light fs-12 text-uppercase text-muted">
                            <tr>
                                <th style="width: 160px;">Original Date & Time</th>
                                <th>Class Details</th>
                                <th>Student(s)</th>
                                <th>Reschedule Status</th>
                                <th class="text-end" style="width: 240px; min-width: 240px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                                @php
                                    $sessionDate = \Carbon\Carbon::parse($session->session_date);
                                    $meetLink = null;
                                    if ($session->class_type === 'batch' && $session->batch) {
                                        $meetLink = $session->batch->googleMeetLink->meet_link ?? null;
                                    } elseif ($session->tuitionSubject) {
                                        $meetLink = $session->tuitionSubject->effective_meet_link->meet_link ?? null;
                                    } elseif ($session->demoClass) {
                                        $meetLink = $session->demoClass->meet_link ?? null;
                                    }
                                    $rStage = $session->reschedule_stage;
                                    $targetSession = $session->rescheduledTo;

                                    // Prepare student data for modal
                                    $studentsList = [];
                                    $batchName = null;
                                    if ($session->class_type === 'batch') {
                                        $batchName = $session->batch->batch_name ?? 'Batch Class';
                                        $bStudents = $session->batch ? $session->batch->tuitionSubjects->map(fn($ts) => $ts->studentDetail)->filter()->unique('id') : collect();
                                        foreach ($bStudents as $st) {
                                            $studentsList[] = [
                                                'name' => $st->student_name,
                                                'contact' => $st->contact_number ?? $st->whatsapp_number ?? null,
                                                'code' => $st->student_code ?? null,
                                            ];
                                        }
                                    } elseif ($session->tuitionSubject && $session->tuitionSubject->studentDetail) {
                                        $sd = $session->tuitionSubject->studentDetail;
                                        $studentsList[] = [
                                            'name' => $sd->student_name,
                                            'contact' => $sd->contact_number ?? $sd->whatsapp_number ?? null,
                                            'code' => $sd->student_code ?? null,
                                        ];
                                    } elseif ($session->demoClass && $session->demoClass->enquiry) {
                                        $enq = $session->demoClass->enquiry;
                                        $studentsList[] = [
                                            'name' => $enq->student_name,
                                            'contact' => $enq->whatsapp_number ?? $enq->phone ?? null,
                                            'code' => $enq->enquiry_code ?? null,
                                        ];
                                    }

                                    $sessionPayload = [
                                        'id' => $session->id,
                                        'title' => $session->title,
                                        'class_type' => $session->class_type,
                                        'class_type_label' => $session->class_type === 'batch' ? 'Batch Class' : ($session->class_type === 'one_to_one' ? '1-on-1 Tuition' : 'Demo Class'),
                                        'class_type_badge_class' => $session->class_type === 'batch' ? 'badge-soft-primary' : ($session->class_type === 'one_to_one' ? 'badge-soft-purple' : 'badge-soft-warning'),
                                        'class_type_icon' => $session->class_type === 'batch' ? 'ti-stack-2' : ($session->class_type === 'one_to_one' ? 'ti-user' : 'ti-presentation'),
                                        'subject' => $session->subject ?? null,
                                        'batch_name' => $batchName,
                                        'date' => $sessionDate->format('d M Y'),
                                        'day' => $sessionDate->format('l'),
                                        'time_slot' => $session->time_slot,
                                        'reason' => $session->reason ?: 'No specific cancellation reason recorded.',
                                        'cancelled_by' => $session->updater->name ?? null,
                                        'cancelled_at' => $session->updated_at ? $session->updated_at->format('d M Y, h:i A') : null,
                                        'meet_link' => $meetLink,
                                        'reschedule_stage' => $rStage,
                                        'reschedule_stage_label' => $rStage === 'pending_reschedule' ? 'Pending Reschedule' : ($rStage === 'rescheduled_upcoming' ? 'Rescheduled Class' : ($rStage === 'completed_after_reschedule' ? 'Completed (Rescheduled)' : 'Cancelled')),
                                        'reschedule_stage_badge_class' => $rStage === 'pending_reschedule' ? 'bg-warning-subtle text-warning border border-warning-subtle' : ($rStage === 'rescheduled_upcoming' ? 'bg-purple-subtle text-purple border' : ($rStage === 'completed_after_reschedule' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary')),
                                        'reschedule_stage_icon' => $rStage === 'pending_reschedule' ? 'ti-clock-pause' : ($rStage === 'rescheduled_upcoming' ? 'ti-calendar-share' : ($rStage === 'completed_after_reschedule' ? 'ti-check-double' : 'ti-x')),
                                        'students' => $studentsList,
                                        'reschedule_url' => route('faculty.cancelled_classes.reschedule_page', $session->id),
                                        'restore_url' => route('faculty.cancelled_classes.restore', $session->id),
                                        'target_session' => $targetSession ? [
                                            'date' => \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y'),
                                            'day' => \Carbon\Carbon::parse($targetSession->session_date)->format('l'),
                                            'time_slot' => $targetSession->time_slot,
                                            'status' => $targetSession->status,
                                            'view_url' => route('faculty.daily_classes.index', ['date' => \Carbon\Carbon::parse($targetSession->session_date)->format('Y-m-d')]),
                                        ] : null,
                                    ];
                                @endphp
                                <tr>
                                    <!-- Original Date & Time -->
                                    <td>
                                        <div class="fw-bold text-dark">{{ $sessionDate->format('d M Y') }}</div>
                                        <div class="fs-12 text-muted mb-1">{{ $sessionDate->format('l') }}</div>
                                        <span class="time-slot-badge">
                                            <i class="ti ti-clock fs-12 text-muted"></i>
                                            {{ $session->time_slot }}
                                        </span>
                                    </td>

                                    <!-- Class Details -->
                                    <td>
                                        <div class="fw-bold text-dark mb-1">
                                            {{ $session->title }}
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            @if($session->class_type === 'batch')
                                                <span class="badge badge-soft-primary fs-11">
                                                    <i class="ti ti-stack-2 me-1"></i> Batch
                                                </span>
                                            @elseif($session->class_type === 'one_to_one')
                                                <span class="badge badge-soft-purple fs-11">
                                                    <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                                </span>
                                            @else
                                                <span class="badge badge-soft-warning fs-11">
                                                    <i class="ti ti-presentation me-1"></i> Demo Class
                                                </span>
                                            @endif

                                            @if($session->subject)
                                                <span class="badge badge-soft-secondary fs-11">{{ $session->subject }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Student(s) -->
                                    <td>
                                        @if($session->class_type === 'batch')
                                            @php
                                                $bStudents = $session->batch ? $session->batch->tuitionSubjects->map(fn($ts) => $ts->studentDetail)->filter()->unique('id') : collect();
                                            @endphp
                                            <div class="fs-13 fw-semibold text-dark">
                                                <i class="ti ti-users text-primary me-1"></i> Batch ({{ $bStudents->count() }} students)
                                            </div>
                                            @if($bStudents->count() > 0)
                                                <div class="fs-11 text-muted text-truncate" style="max-width: 180px;" title="{{ $bStudents->pluck('student_name')->join(', ') }}">
                                                    {{ $bStudents->pluck('student_name')->take(2)->join(', ') }}
                                                    @if($bStudents->count() > 2) +{{ $bStudents->count() - 2 }} more @endif
                                                </div>
                                            @endif
                                        @elseif($session->tuitionSubject && $session->tuitionSubject->studentDetail)
                                            <div class="fw-semibold text-dark fs-13">
                                                <i class="ti ti-user text-secondary me-1"></i> {{ $session->tuitionSubject->studentDetail->student_name }}
                                            </div>
                                            <div class="fs-11 text-muted">
                                                {{ $session->tuitionSubject->studentDetail->contact_number ?? $session->tuitionSubject->studentDetail->whatsapp_number ?? '-' }}
                                            </div>
                                        @elseif($session->demoClass && $session->demoClass->enquiry)
                                            <div class="fw-semibold text-dark fs-13">
                                                {{ $session->demoClass->enquiry->student_name }}
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">-</span>
                                        @endif
                                    </td>

                                    <!-- Reschedule Lifecycle Status -->
                                    <td>
                                        @if($rStage === 'pending_reschedule')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-clock-pause me-1"></i> Pending Reschedule
                                            </span>
                                            <div class="fs-11 text-muted mt-1">Awaiting reschedule</div>
                                        @elseif($rStage === 'rescheduled_upcoming')
                                            <span class="badge bg-purple-subtle text-purple border px-2 py-1 fs-12 fw-semibold" style="background-color: #f5f3ff; color: #6d28d9; border-color: #c4b5fd;">
                                                <i class="ti ti-calendar-share me-1"></i> Rescheduled Class
                                            </span>
                                            @if($targetSession)
                                                <div class="fs-12 fw-bold text-dark mt-1">
                                                    {{ \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y') }}
                                                </div>
                                                <div class="fs-11 text-muted">{{ $targetSession->time_slot }}</div>
                                            @endif
                                        @elseif($rStage === 'completed_after_reschedule')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-check-double me-1"></i> Completed (Rescheduled)
                                            </span>
                                            @if($targetSession)
                                                <div class="fs-11 text-muted mt-1">
                                                    Conducted on {{ \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 fs-12">Cancelled</span>
                                        @endif
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center justify-content-end gap-2 flex-nowrap">
                                            <!-- View Details Eye Button -->
                                            <button type="button" 
                                                    class="btn btn-view-details me-1" 
                                                    data-id="{{ $session->id }}" 
                                                    title="View Details">
                                                <i class="ti ti-eye fs-15"></i>
                                            </button>

                                            @if($rStage === 'pending_reschedule')
                                                <a href="{{ route('faculty.cancelled_classes.reschedule_page', $session->id) }}" 
                                                   class="btn btn-primary btn-sm px-2.5 shadow-none d-inline-flex align-items-center gap-1"
                                                   title="Open weekly timetable chart to reschedule this class">
                                                    <i class="ti ti-calendar-share"></i> Reschedule
                                                </a>

                                                <!-- Restore Button -->
                                                <form action="{{ route('faculty.cancelled_classes.restore', $session->id) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Restore this class back to Available?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm px-2 shadow-none" title="Restore back to Available">
                                                        <i class="ti ti-arrow-back-up"></i>
                                                    </button>
                                                </form>
                                            @elseif($targetSession)
                                                <a href="{{ route('faculty.daily_classes.index', ['date' => $targetSession->session_date->format('Y-m-d')]) }}" 
                                                   class="btn btn-outline-purple btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1"
                                                   style="border-color: #c4b5fd; color: #6d28d9;"
                                                   title="View rescheduled class on {{ $targetSession->session_date->format('d M Y') }}">
                                                    <i class="ti ti-external-link"></i> View Rescheduled Class
                                                </a>
                                            @else
                                                <span class="text-muted fs-12">-</span>
                                            @endif
                                        </div>

                                        <!-- Hidden JSON Payload for Details Modal -->
                                        <script type="application/json" id="session-json-{{ $session->id }}">
                                            {!! json_encode($sessionPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}
                                        </script>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($sessions->hasPages())
                    <div class="p-3 border-top d-flex justify-content-between align-items-center">
                        <div class="fs-12 text-muted">
                            Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }} cancelled sessions
                        </div>
                        <div>
                            {{ $sessions->links() }}
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="avatar avatar-xl bg-light rounded-circle mx-auto mb-3 text-muted d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-off fs-32"></i>
                    </div>
                    <h5 class="fw-bold text-dark">No Cancelled Classes Found</h5>
                    <p class="text-muted fs-13 mb-0">
                        @if($statusFilter !== 'all' || $search || $dateFrom || $dateTo || $classType)
                            No cancelled sessions match your current filter parameters. Try clearing your filters.
                        @else
                            You have no cancelled class sessions.
                        @endif
                    </p>
                    @if($statusFilter !== 'all' || $search || $dateFrom || $dateTo || $classType)
                        <div class="mt-3">
                            <a href="{{ route('faculty.cancelled_classes.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-refresh me-1"></i> Reset All Filters
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Cancelled Class Detail Modal -->
<div class="modal fade" id="cancelledClassDetailModal" tabindex="-1" aria-labelledby="cancelledClassDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 650px;">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="modal-title fw-bold text-dark fs-16 mb-0" id="cancelledClassDetailModalLabel">Cancelled Class Details</h5>
                    <span class="text-muted fs-12" id="modalSessionSubtitle">Session Details</span>
                </div>
                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 bg-light bg-opacity-25">
                <!-- Section 1: Session Schedule & Academic Information -->
                <div class="modal-detail-card mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2.5 mb-2.5 border-bottom">
                        <div>
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Original Scheduled Time</span>
                            <div class="fw-bold text-dark fs-14 mt-1 d-flex align-items-center gap-2">
                                <i class="ti ti-calendar text-muted"></i>
                                <span id="modalSessionDate">06 Nov 2026 (Friday)</span>
                                <span class="time-slot-badge py-0.5 px-2 fs-12 ms-1">
                                    <i class="ti ti-clock fs-12 text-muted"></i>
                                    <span id="modalSessionTime">14:30 - 15:30</span>
                                </span>
                            </div>
                        </div>
                        <div id="modalStatusBadgeContainer">
                            <!-- Dynamic Status Badge -->
                        </div>
                    </div>

                    <div class="row g-3 pt-1">
                        <div class="col-sm-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Class / Subject</span>
                            <div class="fw-bold text-dark fs-13" id="modalSessionTitle">Class Title</div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap mt-1" id="modalClassBadges">
                                <!-- Dynamic Badges -->
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Student(s) Enrolled</span>
                            <div id="modalStudentInfo" class="fs-13 text-dark">
                                <!-- Dynamic Student Info -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Cancellation Reason -->
                <div class="modal-detail-card mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-11 text-uppercase fw-semibold">Cancellation Reason</span>
                        <span class="fs-12 text-muted" id="modalCancelledBy">By: -</span>
                    </div>
                    <div class="text-dark fs-13" id="modalCancellationReason" style="line-height: 1.55;">
                        -
                    </div>
                </div>

                <!-- Section 3: Google Meet Classroom Link -->
                <div class="modal-detail-card mb-3" id="modalMeetSection">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-11 text-uppercase fw-semibold">Google Meet Classroom</span>
                        <span class="text-muted fs-11">
                            <i class="ti ti-check text-success me-1"></i> Preserved on Reschedule
                        </span>
                    </div>
                    <div id="modalMeetContent">
                        <div class="input-group input-group-sm mb-2.5">
                            <input type="text" id="modalMeetInput" class="form-control bg-light font-monospace fs-12 border" readonly value="">
                            <button type="button" class="btn btn-outline-secondary fw-semibold px-3 shadow-none" id="modalMeetCopyBtn" onclick="copyModalMeetLink()">
                                <i class="ti ti-copy me-1"></i> Copy Link
                            </button>
                        </div>
                        <div class="d-flex justify-content-end">
                            <a href="#" target="_blank" rel="noopener noreferrer" id="modalMeetJoinBtn" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1.5 shadow-none">
                                <i class="ti ti-video"></i> Open Google Meet Classroom
                            </a>
                        </div>
                    </div>
                    <div id="modalNoMeetContent" class="text-muted fs-12 py-1" style="display: none;">
                        No Google Meet link is configured for this session.
                    </div>
                </div>

                <!-- Section 4: Rescheduled Makeup Session Details (When Rescheduled) -->
                <div class="modal-detail-card mb-0" id="modalRescheduledInfoSection" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-11 text-uppercase fw-semibold">Rescheduled Makeup Details</span>
                        <span class="badge bg-light text-primary border fs-11">Upcoming Makeup</span>
                    </div>
                    <div class="row g-2 fs-13 mb-2.5">
                        <div class="col-sm-6">
                            <span class="text-muted fs-11 d-block mb-0.5">Makeup Date</span>
                            <strong class="text-dark" id="modalTargetDate">-</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted fs-11 d-block mb-0.5">Makeup Time Slot</span>
                            <span class="time-slot-badge py-0.5 px-2 fs-12" id="modalTargetTime">-</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end pt-2 border-top">
                        <a href="#" id="modalTargetSessionLink" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1.5 shadow-none">
                            <i class="ti ti-external-link"></i> Go to Makeup Session in Daily Classes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-white py-2.5 px-4 border-top d-flex justify-content-between">
                <button type="button" class="btn btn-light border btn-sm px-3 shadow-none" data-bs-dismiss="modal">Close</button>
                <div class="d-flex gap-2" id="modalFooterActions">
                    <!-- Dynamic Actions -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyModalMeetLink() {
        const input = document.getElementById('modalMeetInput');
        if (!input || !input.value) return;

        navigator.clipboard.writeText(input.value).then(function() {
            const btn = document.getElementById('modalMeetCopyBtn');
            const origHtml = btn.innerHTML;
            btn.innerHTML = '<i class="ti ti-check me-1"></i> Copied!';
            setTimeout(function() {
                btn.innerHTML = origHtml;
            }, 2000);
        }).catch(function() {
            input.select();
            document.execCommand('copy');
        });
    }

    function openCancelledClassModal(data) {
        if (!data) return;

        // Subtitle
        document.getElementById('modalSessionSubtitle').textContent = (data.title || 'Session') + ' • ' + (data.class_type_label || '');

        // Original Date & Time
        document.getElementById('modalSessionDate').textContent = data.date + ' (' + data.day + ')';
        document.getElementById('modalSessionTime').textContent = data.time_slot;

        // Status Badge
        document.getElementById('modalStatusBadgeContainer').innerHTML = 
            '<span class="badge ' + data.reschedule_stage_badge_class + ' px-2.5 py-1.5 fs-12 fw-semibold"><i class="ti ' + data.reschedule_stage_icon + ' me-1"></i>' + data.reschedule_stage_label + '</span>';

        // Class details
        document.getElementById('modalSessionTitle').textContent = data.title;
        let badgesHtml = '<span class="badge ' + data.class_type_badge_class + ' fs-11"><i class="ti ' + data.class_type_icon + ' me-1"></i>' + data.class_type_label + '</span>';
        if (data.subject) {
            badgesHtml += ' <span class="badge badge-soft-secondary fs-11">' + data.subject + '</span>';
        }
        if (data.batch_name) {
            badgesHtml += ' <span class="badge badge-soft-primary fs-11"><i class="ti ti-stack-2 me-1"></i>' + data.batch_name + '</span>';
        }
        document.getElementById('modalClassBadges').innerHTML = badgesHtml;

        // Student(s)
        let studentsHtml = '';
        if (data.students && data.students.length > 0) {
            if (data.class_type === 'batch') {
                studentsHtml += '<div class="fw-semibold text-dark fs-13 mb-1.5"><i class="ti ti-users text-primary me-1"></i> Batch (' + data.students.length + ' students)</div>';
                studentsHtml += '<div class="d-flex flex-wrap gap-1">';
                data.students.forEach(function(st) {
                    studentsHtml += '<span class="badge bg-light text-dark border fs-11 py-1 px-2">' + st.name + '</span>';
                });
                studentsHtml += '</div>';
            } else {
                const st = data.students[0];
                studentsHtml += '<div class="fw-semibold text-dark fs-13 mb-1"><i class="ti ti-user text-secondary me-1"></i> ' + st.name + '</div>';
                if (st.contact) {
                    studentsHtml += '<div class="fs-12 text-muted d-flex align-items-center gap-1"><i class="ti ti-phone fs-13"></i> ' + st.contact + '</div>';
                }
            }
        } else {
            studentsHtml = '<span class="text-muted fs-12 fst-italic">No student records attached</span>';
        }
        document.getElementById('modalStudentInfo').innerHTML = studentsHtml;

        // Cancellation Reason & Updater
        document.getElementById('modalCancellationReason').textContent = data.reason;
        let byHtml = '';
        if (data.cancelled_by) {
            byHtml += 'By: <strong class="text-dark">' + data.cancelled_by + '</strong>';
        }
        if (data.cancelled_at) {
            byHtml += (byHtml ? ' &bull; ' : '') + '<span class="text-muted">' + data.cancelled_at + '</span>';
        }
        document.getElementById('modalCancelledBy').innerHTML = byHtml || 'By: System';

        // Google Meet Link
        const meetContent = document.getElementById('modalMeetContent');
        const noMeetContent = document.getElementById('modalNoMeetContent');
        const meetInput = document.getElementById('modalMeetInput');
        const meetJoinBtn = document.getElementById('modalMeetJoinBtn');

        if (data.meet_link && data.meet_link.trim() !== '') {
            meetContent.style.display = 'block';
            noMeetContent.style.display = 'none';
            meetInput.value = data.meet_link;
            meetJoinBtn.href = data.meet_link;
        } else {
            meetContent.style.display = 'none';
            noMeetContent.style.display = 'block';
            meetInput.value = '';
            meetJoinBtn.href = '#';
        }

        // Rescheduled Target Session Details
        const reschedSection = document.getElementById('modalRescheduledInfoSection');
        if (data.target_session) {
            reschedSection.style.display = 'block';
            document.getElementById('modalTargetDate').textContent = data.target_session.date + ' (' + data.target_session.day + ')';
            document.getElementById('modalTargetTime').textContent = data.target_session.time_slot;
            document.getElementById('modalTargetSessionLink').href = data.target_session.view_url;
        } else {
            reschedSection.style.display = 'none';
        }

        // Modal Footer Actions
        let footerHtml = '';
        if (data.reschedule_stage === 'pending_reschedule') {
            footerHtml += '<a href="' + data.reschedule_url + '" class="btn btn-primary btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1"><i class="ti ti-calendar-share"></i> Reschedule Now</a>';
            footerHtml += '<form action="' + data.restore_url + '" method="POST" class="d-inline" onsubmit="return confirm(\'Restore this class back to Available?\');"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="btn btn-outline-secondary btn-sm px-2.5 shadow-none" title="Restore back to Available"><i class="ti ti-arrow-back-up me-1"></i> Restore</button></form>';
        } else if (data.target_session) {
            footerHtml += '<a href="' + data.target_session.view_url + '" class="btn btn-outline-purple btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1" style="border-color: #c4b5fd; color: #6d28d9;"><i class="ti ti-external-link"></i> View Rescheduled Class</a>';
        }
        document.getElementById('modalFooterActions').innerHTML = footerHtml;

        // Show Modal
        const modalEl = document.getElementById('cancelledClassDetailModal');
        const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modalInstance.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Move modal to body to ensure no backdrop / stacking context conflict
        const modalEl = document.getElementById('cancelledClassDetailModal');
        if (modalEl && modalEl.parentNode !== document.body) {
            document.body.appendChild(modalEl);
        }

        // Attach click listener to all view buttons
        document.querySelectorAll('.btn-view-details').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const jsonEl = document.getElementById('session-json-' + id);
                if (jsonEl) {
                    try {
                        const data = JSON.parse(jsonEl.textContent);
                        openCancelledClassModal(data);
                    } catch (err) {
                        console.error('Failed to parse session json:', err);
                    }
                }
            });
        });
    });
</script>
@endsection

