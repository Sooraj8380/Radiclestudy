@extends('faculty.layout')

@section('styles')
<style>
    .daily-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
        background: #ffffff;
    }
    .daily-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }
    .class-card {
        border-radius: 14px;
        border: 1px solid #e9ecef;
        background: #ffffff;
        transition: all 0.2s ease;
    }
    .class-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    }
    .class-card.status-available {
        border-left: 5px solid #12b76a;
    }
    .class-card.status-pending {
        border-left: 5px solid #f59e0b;
    }
    .class-card.status-unavailable {
        border-left: 5px solid #f04438;
        background: #fffafa;
    }
    .class-card.status-cancelled {
        border-left: 5px solid #64748b;
        background: #f8fafc;
        opacity: 0.85;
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
</style>
@endsection

@section('content')
<div class="content container-fluid p-4">

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold text-dark mb-0">Daily Classes & Faculty Availability</h4>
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
                Confirm your availability for scheduled classes or mark unavailability. WhatsApp reminders are automated 3 hours prior to class.
            </p>
        </div>

        <!-- Date Navigator Controls -->
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('faculty.daily_classes.index', ['date' => $carbonDate->copy()->subDay()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-sm shadow-none" title="Previous Day">
                <i class="ti ti-chevron-left me-1"></i> Prev
            </a>

            @if(!$isToday)
                <a href="{{ route('faculty.daily_classes.index') }}" class="btn btn-primary btn-sm shadow-none">
                    <i class="ti ti-calendar-event me-1"></i> Jump to Today
                </a>
            @else
                <span class="btn btn-light btn-sm fw-bold border text-primary disabled shadow-none">
                    <i class="ti ti-calendar me-1"></i> {{ $dayName }}, {{ $carbonDate->format('d M') }}
                </span>
            @endif

            <a href="{{ route('faculty.daily_classes.index', ['date' => $carbonDate->copy()->addDay()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-sm shadow-none" title="Next Day">
                Next <i class="ti ti-chevron-right ms-1"></i>
            </a>

            <!-- Date Picker Form -->
            <form action="{{ route('faculty.daily_classes.index') }}" method="GET" class="d-inline-flex align-items-center ms-1">
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" style="width: 145px;" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <!-- Alerts / Flash Messages -->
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

    <!-- WhatsApp Automated 3-Hour Notice Banner -->
    <div class="card border-0 bg-light shadow-sm mb-4" style="border-left: 4px solid #25d366 !important;">
        <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar avatar-md bg-success text-white rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-brand-whatsapp fs-22"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1 text-dark">Automated 3-Hour WhatsApp Availability Reminders Active</h6>
                    <p class="fs-12 text-muted mb-0">
                        Our system automatically sends a WhatsApp verification <strong>3 hours prior</strong> to each class session.
                        You can confirm your attendance or notify students if you are unavailable or if the class is cancelled.
                    </p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-12 fw-semibold">
                    <i class="ti ti-check me-1"></i> WhatsApp Service Active
                </span>
            </div>
        </div>
    </div>

    <!-- Summary Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Total Classes</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $counts['total'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-event fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-muted">Scheduled for {{ $dayName }}, {{ $carbonDate->format('d M') }}</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Staff Available</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ $counts['available'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-success fw-semibold">Ready to conduct (Active by default)</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Staff Unavailable</span>
                        <h3 class="fw-bold text-danger mt-1 mb-0">{{ $counts['unavailable'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-user-x fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-danger fw-semibold">Marked unavailable</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="daily-stat-card p-3 shadow-sm">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 fw-semibold text-muted text-uppercase">Cancelled Classes</span>
                        <h3 class="fw-bold text-secondary mt-1 mb-0">{{ $counts['cancelled'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-ban fs-20"></i>
                    </div>
                </div>
                <div class="mt-2 fs-11 text-muted fw-semibold">Sessions cancelled</div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav custom-underline-tabs mb-4">
        <li class="nav-item">
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'all']) }}" class="nav-link {{ $statusFilter === 'all' ? 'active' : '' }}">
                <i class="ti ti-list"></i> All Classes <span class="tab-pill-badge badge-blue">{{ $counts['total'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'available']) }}" class="nav-link {{ $statusFilter === 'available' ? 'active tab-green' : '' }}">
                <i class="ti ti-check text-success"></i> Staff Available <span class="tab-pill-badge badge-green">{{ $counts['available'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'unavailable']) }}" class="nav-link {{ $statusFilter === 'unavailable' ? 'active tab-red' : '' }}">
                <i class="ti ti-user-x text-danger"></i> Faculty Unavailable <span class="tab-pill-badge badge-red">{{ $counts['unavailable'] ?? 0 }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'cancelled', 'reschedule_filter' => 'all']) }}" class="nav-link {{ $statusFilter === 'cancelled' ? 'active tab-red' : '' }}">
                <i class="ti ti-ban text-secondary"></i> Cancelled <span class="tab-pill-badge">{{ $counts['cancelled'] ?? 0 }}</span>
            </a>
        </li>
    </ul>

    @if($statusFilter === 'cancelled')
        <!-- Cancelled Lifecycle Breakdown Sub-Filters -->
        <div class="d-flex align-items-center gap-2 flex-wrap mb-4 p-2 bg-light rounded border">
            <span class="fs-12 fw-bold text-muted text-uppercase ms-1 me-1"><i class="ti ti-filter me-1"></i> Reschedule Status:</span>
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'cancelled', 'reschedule_filter' => 'all']) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">
                All Cancelled ({{ $counts['cancelled'] }})
            </a>
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'cancelled', 'reschedule_filter' => 'pending']) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
                <i class="ti ti-clock-pause me-1"></i> Pending Reschedule ({{ $counts['cancelled_pending'] ?? 0 }})
            </a>
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'cancelled', 'reschedule_filter' => 'rescheduled']) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'rescheduled' ? 'btn-info text-white fw-bold' : 'btn-outline-info' }}">
                <i class="ti ti-calendar-share me-1"></i> Rescheduled Upcoming ({{ $counts['cancelled_rescheduled'] ?? 0 }})
            </a>
            <a href="{{ route('faculty.daily_classes.index', ['date' => $selectedDate, 'status' => 'cancelled', 'reschedule_filter' => 'completed']) }}"
               class="btn btn-sm {{ ($rescheduleFilter ?? 'all') === 'completed' ? 'btn-success fw-bold' : 'btn-outline-success' }}">
                <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ $counts['cancelled_completed'] ?? 0 }})
            </a>
        </div>
    @endif

    <!-- Class List -->
    @if($sessions->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <div class="avatar avatar-xl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="ti ti-calendar-off fs-32"></i>
                </div>
                <h5 class="fw-bold text-dark">No Classes Found</h5>
                <p class="text-muted fs-13 mb-3">
                    @if($statusFilter !== 'all')
                        No classes match the filter <strong>"{{ ucfirst($statusFilter) }}"</strong> for {{ $dayName }}, {{ $carbonDate->format('d M Y') }}.
                    @else
                        You have no batch, 1-on-1 tuition, or demo classes scheduled on {{ $dayName }}, {{ $carbonDate->format('d M Y') }}.
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('faculty.daily_classes.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-calendar me-1"></i> Today's Schedule
                    </a>
                    <a href="{{ route('faculty.calendar') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-eye me-1"></i> View Full Calendar
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($sessions as $session)
                @php
                    $recipients = $session->getRecipients();
                    $meetLink = $session->meet_link;
                @endphp
                <div class="col-12">
                    <div class="class-card status-{{ $session->status }} p-3 shadow-sm">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                            
                            <!-- Left: Time & Main Info -->
                            <div class="d-flex align-items-start gap-3">
                                <div>
                                    <div class="time-slot-badge mb-2">
                                        <i class="ti ti-clock text-primary"></i>
                                        {{ $session->time_slot ?: 'Time TBD' }}
                                    </div>
                                    <div class="text-center">
                                        @if($session->class_type === 'batch')
                                            <span class="badge badge-soft-primary px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-school me-1"></i> Batch Session
                                            </span>
                                        @elseif($session->class_type === 'one_to_one')
                                            <span class="badge badge-soft-purple px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                            </span>
                                        @elseif($session->class_type === 'demo_class')
                                            <span class="badge badge-soft-warning px-2 py-1 fs-11 fw-semibold">
                                                <i class="ti ti-device-laptop me-1"></i> Demo Class
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="border-start ps-3">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold text-dark mb-0">{{ $session->title }}</h5>
                                        
                                        <!-- Makeup Class Badge -->
                                        @if($session->is_rescheduled)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-bolt me-1"></i> Makeup Class @if($session->rescheduledFrom) (From {{ \Carbon\Carbon::parse($session->rescheduledFrom->session_date)->format('d M') }}) @endif
                                            </span>
                                        @endif

                                        <!-- Availability & Reschedule Status Pill -->
                                        @if($session->status === 'available')
                                            <span class="badge badge-soft-success px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-circle-check me-1"></i> Staff Available
                                            </span>
                                        @elseif($session->status === 'unavailable')
                                            <span class="badge badge-soft-danger px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-user-x me-1"></i> Staff Unavailable
                                            </span>
                                        @elseif($session->status === 'cancelled')
                                            @php $rStage = $session->reschedule_stage; @endphp
                                            @if($rStage === 'pending_reschedule')
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-clock-pause me-1"></i> Cancelled &bull; Pending Reschedule
                                                </span>
                                            @elseif($rStage === 'rescheduled_upcoming')
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-calendar-share me-1"></i> Rescheduled to: {{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }} ({{ $session->rescheduledTo?->time_slot }})
                                                </span>
                                            @elseif($rStage === 'completed_after_reschedule')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-check-double me-1"></i> Completed After Reschedule ({{ \Carbon\Carbon::parse($session->rescheduledTo?->session_date)->format('d M Y') }})
                                                </span>
                                            @else
                                                <span class="badge badge-soft-secondary px-2 py-1 fs-12 fw-semibold">
                                                    <i class="ti ti-ban me-1"></i> Class Cancelled
                                                </span>
                                            @endif
                                        @elseif($session->status === 'completed')
                                            <span class="badge badge-soft-success px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-check-double me-1"></i> Completed
                                            </span>
                                        @else
                                            <span class="badge badge-soft-warning px-2 py-1 fs-12 fw-semibold">
                                                <i class="ti ti-clock-pause me-1"></i> Pending Availability Check
                                            </span>
                                        @endif
                                    </div>

                                    <div class="d-flex align-items-center gap-3 text-muted fs-13 flex-wrap mb-2">
                                        <span><i class="ti ti-book text-muted me-1"></i> <strong>Subject:</strong> {{ $session->subject ?? '-' }}</span>
                                        @if($session->grade)
                                            <span><i class="ti ti-certificate text-muted me-1"></i> <strong>Grade:</strong> {{ $session->grade }}</span>
                                        @endif
                                        @if($session->curriculum)
                                            <span><i class="ti ti-school text-muted me-1"></i> <strong>Curriculum:</strong> {{ $session->curriculum }}</span>
                                        @endif
                                    </div>

                                    <!-- Student(s) info -->
                                    <div class="d-flex align-items-center gap-2 text-muted fs-12 flex-wrap">
                                        <i class="ti ti-users text-primary"></i>
                                        <strong>Students ({{ count($recipients) }}):</strong>
                                        @forelse($recipients as $rec)
                                            @php
                                                $studentAtt = !empty($rec['student_id']) && $session->studentAttendances ? $session->studentAttendances->firstWhere('student_detail_id', $rec['student_id']) : null;
                                                $studentStatus = $studentAtt ? $studentAtt->status : 'pending';
                                            @endphp
                                            <span class="badge bg-light text-dark border px-2 py-1 d-inline-flex align-items-center gap-1">
                                                {{ $rec['name'] }}
                                                @if(!empty($rec['phone']))
                                                    <span class="text-muted ms-1">({{ $rec['phone'] }})</span>
                                                @endif
                                                @if($studentStatus === 'available')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        <i class="ti ti-check"></i> Available
                                                    </span>
                                                @elseif($studentStatus === 'unavailable')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        <i class="ti ti-x"></i> Unavailable
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle ms-1 px-1.5 py-0 fs-10 fw-semibold">
                                                        Pending
                                                    </span>
                                                @endif
                                            </span>
                                        @empty
                                            <span class="text-muted">No registered students yet</span>
                                        @endforelse
                                    </div>

                                    <!-- Reason / Note if any -->
                                    @if(!empty($session->reason))
                                        <div class="mt-2 p-2 rounded bg-light border-start border-3 border-danger fs-12 text-dark">
                                            <strong><i class="ti ti-note me-1"></i> Reason / Note:</strong> {{ $session->reason }}
                                        </div>
                                    @endif

                                    <!-- WhatsApp Tracking info -->
                                    <div class="d-flex align-items-center gap-3 mt-2 fs-11 text-muted flex-wrap">
                                        @if($session->faculty_reminder_sent_at)
                                            <span class="text-success" title="Automated WhatsApp check sent to faculty">
                                                <i class="ti ti-brand-whatsapp text-success"></i> 3-Hour Faculty Reminder Sent ({{ $session->faculty_reminder_sent_at->format('H:i') }})
                                            </span>
                                        @else
                                            <span class="text-muted">
                                                <i class="ti ti-brand-whatsapp text-muted"></i> 3-Hour Faculty Reminder: Pending
                                            </span>
                                        @endif

                                        @if($session->student_reminder_sent_at)
                                            <span class="text-success" title="WhatsApp reminder sent to students">
                                                <i class="ti ti-check text-success"></i> Student WhatsApp Reminder Sent ({{ $session->student_reminder_sent_at->format('H:i') }})
                                            </span>
                                        @endif

                                        @if($session->status_notification_sent_at)
                                            <span class="text-info" title="WhatsApp update sent to students">
                                                <i class="ti ti-bell-ringing text-info"></i> Status Notification Dispatched ({{ $session->status_notification_sent_at->format('H:i') }})
                                            </span>
                                        @endif

                                        @if($session->status_updated_at)
                                            <span class="text-muted">
                                                <i class="ti ti-history me-1"></i> Updated {{ $session->status_updated_at->diffForHumans() }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Actions & Links -->
                            <div class="d-flex flex-column align-items-end justify-content-between gap-3 ms-auto">
                                
                                <!-- Google Meet Join Button -->
                                @if(!empty($meetLink))
                                    <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1 shadow-none">
                                        <i class="ti ti-video fs-15"></i> Join Google Meet
                                    </a>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1 fs-12">
                                        <i class="ti ti-video-off me-1"></i> No Meet Link
                                    </span>
                                @endif

                                <!-- Status Control Buttons -->
                                <div class="d-flex align-items-center gap-1 flex-wrap justify-content-end">
                                    
                                    <!-- Cancelled State Controls -->
                                    @if($session->status === 'cancelled')
                                        <!-- Reschedule Button -->
                                        <button type="button" class="btn btn-primary btn-sm shadow-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalReschedule{{ $session->id }}" title="Reschedule this class for another date and time">
                                            <i class="ti ti-calendar-share"></i> Reschedule Class
                                        </button>

                                        <!-- View Makeup Session if already rescheduled -->
                                        @if($session->rescheduledTo)
                                            <a href="{{ route('faculty.daily_classes.index', ['date' => $session->rescheduledTo->session_date->format('Y-m-d')]) }}" 
                                               class="btn btn-outline-info btn-sm shadow-none d-inline-flex align-items-center gap-1" 
                                               title="View rescheduled makeup session on {{ $session->rescheduledTo->session_date->format('d M Y') }}">
                                                <i class="ti ti-eye"></i> View Makeup
                                            </a>
                                        @endif

                                        <!-- Restore Available Button -->
                                        <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="available">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm shadow-none d-inline-flex align-items-center gap-1" title="Restore status to Staff Available">
                                                <i class="ti ti-rotate-clockwise-2"></i> Restore Available
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Mark Available Button (Visible when Unavailable or Pending, but not Cancelled) -->
                                    @if(!in_array($session->status, ['available', 'cancelled']))
                                        <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="available">
                                            <input type="hidden" name="send_whatsapp" value="1">
                                            <button type="submit" class="btn btn-success btn-sm shadow-none d-inline-flex align-items-center gap-1" title="Confirm staff is available to conduct this class">
                                                <i class="ti ti-check"></i> Mark Available
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Mark Unavailable (Triggers Modal) -->
                                    @if($session->status !== 'unavailable')
                                        <button type="button" class="btn btn-outline-danger btn-sm shadow-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalUnavailable{{ $session->id }}" title="Staff is unavailable for this session">
                                            <i class="ti ti-user-x"></i> Unavailable
                                        </button>
                                    @endif

                                    <!-- Cancel Class (Triggers Modal) -->
                                    @if($session->status !== 'cancelled')
                                        <button type="button" class="btn btn-outline-secondary btn-sm shadow-none d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalCancel{{ $session->id }}" title="Cancel today's class session">
                                            <i class="ti ti-ban"></i> Cancel Class
                                        </button>
                                    @endif

                                    <!-- More Options Dropdown -->
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm border shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li>
                                                <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="pending">
                                                    <button type="submit" class="dropdown-item py-2 text-warning">
                                                        <i class="ti ti-clock-pause me-2"></i> Reset to Pending
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="dropdown-item py-2 text-success">
                                                        <i class="ti ti-check-double me-2"></i> Mark Completed
                                                    </button>
                                                </form>
                                            </li>
                                            <li><hr class="dropdown-divider my-1"></li>
                                            <li class="dropdown-header fs-11 text-uppercase text-muted">WhatsApp Notifications</li>
                                            <li>
                                                <form action="{{ route('faculty.daily_classes.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="faculty">
                                                    <button type="submit" class="dropdown-item py-2 text-primary">
                                                        <i class="ti ti-brand-whatsapp me-2 text-success"></i> Send Faculty 3-Hour Reminder
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('faculty.daily_classes.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="student">
                                                    <button type="submit" class="dropdown-item py-2 text-info">
                                                        <i class="ti ti-brand-whatsapp me-2 text-success"></i> Send Student 3-Hour Reminder
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('faculty.daily_classes.send_reminder', $session->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="target" value="both">
                                                    <button type="submit" class="dropdown-item py-2 text-dark fw-semibold">
                                                        <i class="ti ti-send me-2 text-success"></i> Send Both Reminders
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal: Mark Unavailable -->
                <div class="modal fade" id="modalUnavailable{{ $session->id }}" tabindex="-1" aria-labelledby="modalUnavailableLabel{{ $session->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="unavailable">

                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title fs-15 fw-bold" id="modalUnavailableLabel{{ $session->id }}">
                                        <i class="ti ti-user-x me-1"></i> Mark Staff Unavailable for Session
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body p-4">
                                    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3 fs-13">
                                        <i class="ti ti-info-circle fs-18"></i>
                                        <div>
                                            Marking yourself unavailable for <strong>{{ $session->title }}</strong> on <strong>{{ $dayName }}, {{ $carbonDate->format('d M Y') }}</strong> ({{ $session->time_slot }}).
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold fs-13">Reason / Explanation <span class="text-danger">*</span></label>
                                        <select class="form-select mb-2" onchange="const t = this.parentElement.querySelector('textarea'); if(this.value !== 'Other') { t.value = this.value; } else { t.value = ''; t.focus(); }">
                                            <option value="">-- Choose Quick Reason --</option>
                                            <option value="Health issue / Medical emergency">Health issue / Medical emergency</option>
                                            <option value="Urgent personal commitment">Urgent personal commitment</option>
                                            <option value="Power outage / Internet connectivity issue">Power outage / Internet connectivity issue</option>
                                            <option value="Family emergency">Family emergency</option>
                                            <option value="Other">Other reason...</option>
                                        </select>
                                        <textarea name="reason" rows="3" class="form-control" placeholder="Provide details regarding your unavailability..." required>{{ $session->reason }}</textarea>
                                    </div>

                                    <div class="form-check p-3 bg-light rounded border">
                                        <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="waUnavail{{ $session->id }}" checked>
                                        <label class="form-check-label fs-13 fw-semibold text-dark" for="waUnavail{{ $session->id }}">
                                            <i class="ti ti-brand-whatsapp text-success me-1"></i> Automatically dispatch WhatsApp update to enrolled students
                                            <span class="d-block fs-11 text-muted fw-normal mt-1">
                                                Uses template <code>faculty_unavailable_session_update</code> to notify students immediately.
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light p-3">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="ti ti-check me-1"></i> Confirm & Update Status
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal: Cancel Class -->
                <div class="modal fade" id="modalCancel{{ $session->id }}" tabindex="-1" aria-labelledby="modalCancelLabel{{ $session->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('faculty.daily_classes.status', $session->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">

                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title fs-15 fw-bold" id="modalCancelLabel{{ $session->id }}">
                                        <i class="ti ti-ban me-1"></i> Cancel Class Session
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body p-4">
                                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 fs-13">
                                        <i class="ti ti-alert-triangle fs-18"></i>
                                        <div>
                                            Are you sure you want to cancel today's class session for <strong>{{ $session->title }}</strong>?
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold fs-13">Cancellation Reason <span class="text-danger">*</span></label>
                                        <textarea name="reason" rows="3" class="form-control" placeholder="Specify reason for cancelling this session..." required>Class session cancelled for {{ $dayName }}, {{ $carbonDate->format('d M') }}.</textarea>
                                    </div>

                                    <div class="form-check p-3 bg-light rounded border">
                                        <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="waCancel{{ $session->id }}" checked>
                                        <label class="form-check-label fs-13 fw-semibold text-dark" for="waCancel{{ $session->id }}">
                                            <i class="ti ti-brand-whatsapp text-success me-1"></i> Send WhatsApp cancellation notification to students
                                            <span class="d-block fs-11 text-muted fw-normal mt-1">
                                                Uses template <code>meeting_cancelled_automatic_notification</code> to inform enrolled students.
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light p-3 d-flex align-items-center justify-content-between">
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalReschedule{{ $session->id }}" title="Cancel and choose a new makeup date now">
                                        <i class="ti ti-calendar-share me-1"></i> Reschedule Directly
                                    </button>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Go Back</button>
                                        <button type="submit" class="btn btn-dark btn-sm">
                                            <i class="ti ti-ban me-1"></i> Confirm Cancellation
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal: Reschedule Class Session -->
                <div class="modal fade" id="modalReschedule{{ $session->id }}" tabindex="-1" aria-labelledby="modalRescheduleLabel{{ $session->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow">
                            <form action="{{ route('faculty.daily_classes.reschedule', $session->id) }}" method="POST" id="formReschedule{{ $session->id }}">
                                @csrf
                                <div class="modal-header bg-dark text-white py-3 px-4 d-flex align-items-center justify-content-between">
                                    <h5 class="modal-title fs-16 fw-bold text-white mb-0 d-inline-flex align-items-center gap-2" id="modalRescheduleLabel{{ $session->id }}">
                                        <i class="ti ti-calendar-share fs-18 text-white"></i>
                                        <span class="text-white">Reschedule Class Session</span>
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" title="Close"></button>
                                </div>

                                <div class="modal-body p-4">
                                    <!-- Context Card with Preserved Meeting Link -->
                                    <div class="card bg-light border p-3 mb-3">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <div>
                                                <h6 class="fw-bold mb-1 text-dark">{{ $session->title }}</h6>
                                                <div class="fs-12 text-muted">
                                                    <span>Subject: <strong>{{ $session->subject ?? '-' }}</strong></span>
                                                </div>
                                            </div>
                                            <div>
                                                @if(!empty($meetLink))
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-12 fw-semibold">
                                                        <i class="ti ti-video me-1"></i> Retaining Same Google Meet Link
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 fs-12">
                                                        <i class="ti ti-video-off me-1"></i> No Link Configured
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        @if(!empty($meetLink))
                                            <div class="mt-2 fs-12 text-muted text-break">
                                                <i class="ti ti-link text-primary me-1"></i> <strong>Google Meet URL:</strong> 
                                                <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-underline">{{ $meetLink }}</a>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Date & Selected Slot Input -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold fs-13 text-dark">
                                                New Makeup Date <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" name="target_date" id="rescheduleDate{{ $session->id }}" 
                                                   class="form-control" 
                                                   value="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                                                   min="{{ date('Y-m-d') }}"
                                                   onchange="loadFacultyAvailabilitySlots('{{ $session->id }}', '{{ route('faculty.daily_classes.check_availability', $session->id) }}')" 
                                                   required>
                                            <small class="text-muted fs-11">Selecting a date checks mutual availability for both you and your student(s).</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold fs-13 text-dark">Selected Time Slot <span class="text-danger">*</span></label>
                                            <input type="hidden" name="time_slot" id="selectedTimeSlotInput{{ $session->id }}" required>
                                            <div id="selectedSlotBadge{{ $session->id }}" class="form-control bg-white d-flex align-items-center justify-content-between" style="min-height: 38px;">
                                                <span class="text-muted fs-13">Choose an available slot below</span>
                                                <span class="badge bg-secondary-subtle text-secondary">None</span>
                                            </div>
                                            <small class="text-muted fs-11">Click on any green button below to select.</small>
                                        </div>
                                    </div>

                                    <!-- Mutual Availability Grid Container -->
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="form-label fw-semibold fs-13 text-dark mb-0">
                                                <i class="ti ti-clock-check text-success me-1"></i> Available Hours Check
                                            </label>
                                            <span id="slotStatusSpinner{{ $session->id }}" class="spinner-border spinner-border-sm text-primary d-none" role="status"></span>
                                        </div>
                                        <div id="slotsContainer{{ $session->id }}" class="border rounded p-3 bg-white" style="max-height: 200px; overflow-y: auto;">
                                            <div class="text-center py-3 text-muted fs-13">
                                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadFacultyAvailabilitySlots('{{ $session->id }}', '{{ route('faculty.daily_classes.check_availability', $session->id) }}')">
                                                    <i class="ti ti-calendar-search me-1"></i> Check Available Slots
                                                </button>
                                            </div>
                                        </div>
                                        <div id="slotConflictSummary{{ $session->id }}" class="mt-2 fs-12 text-muted"></div>
                                    </div>

                                    <!-- Reschedule Reason -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold fs-13 text-dark">Reschedule Reason / Note <span class="text-muted fw-normal fs-12">(Optional)</span></label>
                                        <textarea name="reason" rows="2" class="form-control" placeholder="Specify reason for rescheduling this session...">Makeup class for cancelled session of {{ $carbonDate->format('d M Y') }}.</textarea>
                                    </div>

                                    <!-- Send WhatsApp Checkbox -->
                                    <div class="form-check p-3 bg-light rounded border">
                                        <input class="form-check-input" type="checkbox" name="send_whatsapp" value="1" id="waReschedule{{ $session->id }}" checked>
                                        <label class="form-check-label fs-13 fw-semibold text-dark cursor-pointer" for="waReschedule{{ $session->id }}">
                                            <i class="ti ti-brand-whatsapp text-success me-1"></i> Dispatch WhatsApp notification to student(s) with new Date, Time, and Meet Link
                                        </label>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light p-3 d-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm px-3 shadow-none" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" id="submitRescheduleBtn{{ $session->id }}" class="btn btn-primary btn-sm px-4 shadow-none d-inline-flex align-items-center gap-1" disabled>
                                        <i class="ti ti-check me-1"></i> Confirm & Book Makeup Class
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    @endif

</div>
@endsection

@section('scripts')
<script>
    // Load and render mutual availability slots via AJAX for faculty portal
    function loadFacultyAvailabilitySlots(sessionId, endpoint) {
        const dateInput = document.getElementById('rescheduleDate' + sessionId);
        const container = document.getElementById('slotsContainer' + sessionId);
        const spinner = document.getElementById('slotStatusSpinner' + sessionId);
        const submitBtn = document.getElementById('submitRescheduleBtn' + sessionId);
        const selectedSlotInput = document.getElementById('selectedTimeSlotInput' + sessionId);
        const selectedBadge = document.getElementById('selectedSlotBadge' + sessionId);
        const summary = document.getElementById('slotConflictSummary' + sessionId);

        if (!dateInput || !container) return;

        // Reset previous selection
        if (selectedSlotInput) selectedSlotInput.value = '';
        if (selectedBadge) {
            selectedBadge.innerHTML = '<span class="text-muted fs-13">Choose an available slot below</span><span class="badge bg-secondary-subtle text-secondary">None</span>';
        }
        if (submitBtn) submitBtn.disabled = true;
        if (spinner) spinner.classList.remove('d-none');

        container.innerHTML = '';
        const loadingWrap = document.createElement('div');
        loadingWrap.className = 'text-center py-3 text-muted fs-13';
        loadingWrap.innerHTML = '<div class="spinner-border spinner-border-sm text-primary me-2"></div>';
        loadingWrap.appendChild(document.createTextNode('Checking availability for ' + (dateInput.value || 'selected date') + '...'));
        container.appendChild(loadingWrap);

        fetch(endpoint + '?date=' + encodeURIComponent(dateInput.value), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (spinner) spinner.classList.add('d-none');
            if (!data.success) {
                container.innerHTML = '';
                const errDiv = document.createElement('div');
                errDiv.className = 'alert alert-danger py-2 fs-12 mb-0';
                errDiv.textContent = data.message || 'Failed to load availability.';
                container.appendChild(errDiv);
                return;
            }

            if (!data.slots || data.slots.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-3 fs-13">No standard slots found for this date.</div>';
                return;
            }

            let html = '<div class="d-flex flex-wrap gap-2">';
            let availCount = 0;

            data.slots.forEach(slot => {
                if (slot.is_available) {
                    availCount++;
                    html += `
                        <button type="button" 
                                class="btn btn-outline-success btn-sm slot-btn slot-btn-${sessionId} d-inline-flex align-items-center gap-1" 
                                onclick="selectFacultyRescheduleSlot('${sessionId}', '${slot.time_slot}', this)"
                                title="Available for both you and your student(s)">
                            <i class="ti ti-check fs-12"></i> ${slot.time_slot}
                        </button>
                    `;
                } else {
                    let badgeClass = slot.conflict_type === 'both_busy' ? 'btn-danger-subtle' : 'btn-light';
                    html += `
                        <button type="button" 
                                class="btn ${badgeClass} btn-sm text-muted opacity-75 border" 
                                disabled 
                                title="${slot.conflict_reason}">
                            <i class="ti ti-ban fs-12 text-danger"></i> ${slot.time_slot}
                        </button>
                    `;
                }
            });
            html += '</div>';

            container.innerHTML = html;

            if (summary) {
                summary.innerHTML = `<span class="text-success fw-semibold"><i class="ti ti-circle-check me-1"></i> ${availCount} slots available</span> out of ${data.slots.length} total hours checked for <strong>${data.display_date}</strong>.`;
            }
        })
        .catch(err => {
            if (spinner) spinner.classList.add('d-none');
            container.innerHTML = '<div class="alert alert-danger py-2 fs-12 mb-0">Error checking availability. Please try again.</div>';
        });
    }

    // Select slot handler
    function selectFacultyRescheduleSlot(sessionId, slotString, btnElem) {
        const selectedSlotInput = document.getElementById('selectedTimeSlotInput' + sessionId);
        const selectedBadge = document.getElementById('selectedSlotBadge' + sessionId);
        const submitBtn = document.getElementById('submitRescheduleBtn' + sessionId);

        if (selectedSlotInput) selectedSlotInput.value = slotString;

        // Highlight selected button
        document.querySelectorAll('.slot-btn-' + sessionId).forEach(btn => {
            btn.classList.remove('btn-success', 'text-white');
            btn.classList.add('btn-outline-success');
        });
        if (btnElem) {
            btnElem.classList.remove('btn-outline-success');
            btnElem.classList.add('btn-success', 'text-white');
        }

        if (selectedBadge) {
            selectedBadge.innerHTML = `<span class="fw-bold text-success"><i class="ti ti-clock-check me-1"></i> ${slotString}</span><span class="badge bg-success-subtle text-success">Selected ✓</span>`;
        }

        if (submitBtn) submitBtn.disabled = false;
    }

    // Automatically trigger slot check when a Reschedule modal is opened
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[id^="modalReschedule"]').forEach(modalEl => {
            modalEl.addEventListener('shown.bs.modal', function () {
                const sessionId = this.id.replace('modalReschedule', '');
                const dateInput = document.getElementById('rescheduleDate' + sessionId);
                if (dateInput && dateInput.value) {
                    loadFacultyAvailabilitySlots(sessionId, '/faculty/daily-classes/' + sessionId + '/check-availability');
                }
            });
        });
    });
</script>
@endsection
