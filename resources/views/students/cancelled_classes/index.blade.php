@extends('students.layout')

@section('styles')
<style>
    .student-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
        background: #ffffff;
    }
    .student-stat-card:hover {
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
    .class-session-item.status-pending-reschedule {
        border-left: 5px solid #f59e0b;
        background: #fffdfa;
    }
    .class-session-item.status-rescheduled-upcoming {
        border-left: 5px solid #0ea5e9;
        background: #ffffff;
    }
    .class-session-item.status-rescheduled-completed {
        border-left: 5px solid #10b981;
        background: #fcfdfd;
    }
    .class-session-item.status-cancelled-original {
        border-left: 5px solid #94a3b8;
        background: #f8fafc;
        opacity: 0.9;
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
    .badge-soft-info {
        background-color: #f0f9ff !important;
        color: #0284c7 !important;
        border: 1px solid #bae6fd !important;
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
                <h4 class="fw-bold text-dark mb-0">Cancelled Classes & Makeup Sessions</h4>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-12 fw-semibold">
                    <i class="ti ti-calendar-off me-1"></i> Rescheduling Tracker
                </span>
            </div>
            <p class="text-muted fs-13 mb-0">
                Track classes that were cancelled, view rescheduled makeup class timings, and join your live Google Meet classrooms.
            </p>
        </div>

        <div>
            <a href="{{ route('student.daily_classes.index') }}" class="btn btn-outline-primary btn-sm shadow-none">
                <i class="ti ti-calendar-check me-1"></i> View Today's Schedule
            </a>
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

    <!-- Metric Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Records -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}" class="text-decoration-none">
                <div class="student-stat-card p-3 {{ $statusFilter === 'all' ? 'border-primary shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Classes</span>
                        <span class="avatar avatar-sm bg-light text-dark rounded-circle">
                            <i class="ti ti-calendar-stats fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark">{{ $counts['total'] }}</h3>
                    <div class="fs-12 text-muted">All affected sessions</div>
                </div>
            </a>
        </div>

        <!-- Pending Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}" class="text-decoration-none">
                <div class="student-stat-card p-3 {{ $statusFilter === 'pending' ? 'border-warning shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-warning fw-bold text-uppercase">Pending Reschedule</span>
                        <span class="avatar avatar-sm bg-warning-subtle text-warning rounded-circle">
                            <i class="ti ti-clock-pause fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-warning">{{ $counts['pending'] }}</h3>
                    <div class="fs-12 text-muted">Makeup slot pending booking</div>
                </div>
            </a>
        </div>

        <!-- Rescheduled Upcoming -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}" class="text-decoration-none">
                <div class="student-stat-card p-3 {{ $statusFilter === 'rescheduled' ? 'border-info shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-info fw-bold text-uppercase">Upcoming Makeups</span>
                        <span class="avatar avatar-sm bg-info-subtle text-info rounded-circle">
                            <i class="ti ti-calendar-share fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-info">{{ $counts['rescheduled'] }}</h3>
                    <div class="fs-12 text-muted">Ready to attend via Meet</div>
                </div>
            </a>
        </div>

        <!-- Completed After Reschedule -->
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}" class="text-decoration-none">
                <div class="student-stat-card p-3 {{ $statusFilter === 'completed' ? 'border-success shadow-sm' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fs-12 text-success fw-bold text-uppercase">Completed Makeups</span>
                        <span class="avatar avatar-sm bg-success-subtle text-success rounded-circle">
                            <i class="ti ti-check-double fs-16"></i>
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-success">{{ $counts['completed'] }}</h3>
                    <div class="fs-12 text-muted">Makeup classes attended</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('student.cancelled_classes.index') }}" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'all'])) }}"
                       class="btn {{ $statusFilter === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}">
                        All ({{ $counts['total'] }})
                    </a>
                    <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'pending'])) }}"
                       class="btn {{ $statusFilter === 'pending' ? 'btn-warning text-dark fw-bold' : 'btn-outline-warning text-dark' }}">
                        <i class="ti ti-clock-pause me-1"></i> Pending Reschedule ({{ $counts['pending'] }})
                    </a>
                    <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'rescheduled'])) }}"
                       class="btn {{ $statusFilter === 'rescheduled' ? 'btn-info text-white fw-bold' : 'btn-outline-info' }}">
                        <i class="ti ti-calendar-share me-1"></i> Upcoming Makeups ({{ $counts['rescheduled'] }})
                    </a>
                    <a href="{{ route('student.cancelled_classes.index', array_merge(request()->query(), ['reschedule_status' => 'completed'])) }}"
                       class="btn {{ $statusFilter === 'completed' ? 'btn-success fw-bold' : 'btn-outline-success' }}">
                        <i class="ti ti-check-double me-1"></i> Completed Makeups ({{ $counts['completed'] }})
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <input type="hidden" name="reschedule_status" value="{{ $statusFilter }}">
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <input type="text" name="search" class="form-control" placeholder="Search subject or teacher..." value="{{ $search }}">
                        <button type="submit" class="btn btn-primary"><i class="ti ti-search"></i></button>
                    </div>
                    @if($search || $statusFilter !== 'all')
                        <a href="{{ route('student.cancelled_classes.index') }}" class="btn btn-outline-secondary btn-sm" title="Clear Filters">
                            <i class="ti ti-refresh"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Sessions List -->
    @if($sessions->count() > 0)
        <div class="row g-3">
            @foreach($sessions as $session)
                @php
                    $sessionDate = \Carbon\Carbon::parse($session->session_date);
                    $meetLink = null;
                    if ($session->class_type === 'batch' && $session->batch) {
                        $meetLink = $session->batch->googleMeetLink->meet_link ?? null;
                    } elseif ($session->tuitionSubject) {
                        $meetLink = $session->tuitionSubject->effective_meet_link->meet_link ?? null;
                    }

                    $isRescheduledMakeup = (bool) $session->is_rescheduled;
                    $isOriginalCancelled = ($session->status === 'cancelled');
                    $isPendingReschedule = ($isOriginalCancelled && !$session->rescheduled_to_session_id);
                    $targetSession = $session->rescheduledTo;
                    $fromSession = $session->rescheduledFrom;

                    $cardClass = 'status-cancelled-original';
                    if ($isPendingReschedule) {
                        $cardClass = 'status-pending-reschedule';
                    } elseif ($isRescheduledMakeup) {
                        if ($session->status === 'completed' || $session->attendance_taken) {
                            $cardClass = 'status-rescheduled-completed';
                        } else {
                            $cardClass = 'status-rescheduled-upcoming';
                        }
                    }
                @endphp

                <div class="col-12">
                    <div class="class-session-item {{ $cardClass }} p-3 p-md-4 shadow-sm">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                            <!-- Left: Date, Time & Subject Details -->
                            <div class="d-flex align-items-start gap-3">
                                <div>
                                    <span class="time-slot-badge mb-2">
                                        <i class="ti ti-clock fs-13 text-muted"></i>
                                        {{ $session->time_slot }}
                                    </span>
                                    <div class="fs-12 fw-bold text-dark">
                                        {{ $sessionDate->format('d M Y') }}
                                    </div>
                                    <div class="fs-11 text-muted">{{ $sessionDate->format('l') }}</div>
                                </div>

                                <div class="border-start ps-3">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold text-dark mb-0 fs-16">{{ $session->title }}</h5>

                                        @if($session->class_type === 'batch')
                                            <span class="badge badge-soft-purple fs-11">
                                                <i class="ti ti-stack-2 me-1"></i> Batch
                                            </span>
                                        @elseif($session->class_type === 'one_to_one')
                                            <span class="badge badge-soft-info fs-11">
                                                <i class="ti ti-user me-1"></i> 1-on-1 Tuition
                                            </span>
                                        @endif

                                        @if($session->subject)
                                            <span class="badge bg-light text-dark border fs-11">{{ $session->subject }}</span>
                                        @endif
                                    </div>

                                    <!-- Teacher Info -->
                                    <div class="fs-13 text-muted mb-2">
                                        <i class="ti ti-school text-primary me-1"></i> Faculty: 
                                        <strong class="text-dark">{{ $session->faculty?->user?->name ?? 'Assigned Faculty' }}</strong>
                                    </div>

                                    <!-- Context Banner depending on Lifecycle -->
                                    @if($isPendingReschedule)
                                        <div class="alert alert-warning py-2 px-3 mb-0 fs-12 d-flex align-items-center gap-2 rounded">
                                            <i class="ti ti-clock-pause fs-18 text-warning flex-shrink-0"></i>
                                            <div>
                                                <strong>Class Cancelled:</strong> Rescheduling is pending. Your teacher / admin will assign a suitable makeup date and time soon.
                                                @if($session->reason)
                                                    <div class="text-muted mt-1 fst-italic">"{{ $session->reason }}"</div>
                                                @endif
                                            </div>
                                        </div>
                                    @elseif($isRescheduledMakeup)
                                        <div class="alert alert-info py-2 px-3 mb-0 fs-12 d-flex align-items-center gap-2 rounded">
                                            <i class="ti ti-calendar-share fs-18 text-info flex-shrink-0"></i>
                                            <div>
                                                <strong>Rescheduled Makeup Session:</strong> 
                                                @if($fromSession)
                                                    Makeup class for the session originally scheduled on <strong>{{ \Carbon\Carbon::parse($fromSession->session_date)->format('d M Y') }}</strong> ({{ $fromSession->time_slot }}).
                                                @else
                                                    Rescheduled makeup session.
                                                @endif
                                                @if($session->reschedule_reason)
                                                    <div class="text-muted mt-1 fst-italic">Note: "{{ $session->reschedule_reason }}"</div>
                                                @endif
                                            </div>
                                        </div>
                                    @elseif($targetSession)
                                        <div class="alert alert-secondary py-2 px-3 mb-0 fs-12 d-flex align-items-center gap-2 rounded">
                                            <i class="ti ti-check fs-18 text-success flex-shrink-0"></i>
                                            <div>
                                                This cancelled session was rescheduled to <strong>{{ \Carbon\Carbon::parse($targetSession->session_date)->format('d M Y') }}</strong> at <strong>{{ $targetSession->time_slot }}</strong>.
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Right: Status Badge & Google Meet Action -->
                            <div class="text-end d-flex flex-column align-items-end justify-content-between">
                                <div class="mb-2">
                                    @if($isPendingReschedule)
                                        <span class="badge badge-soft-warning px-3 py-2 fs-12 fw-semibold">
                                            <i class="ti ti-clock-pause me-1"></i> Reschedule Pending
                                        </span>
                                    @elseif($isRescheduledMakeup)
                                        @if($session->status === 'completed' || $session->attendance_taken)
                                            <span class="badge badge-soft-success px-3 py-2 fs-12 fw-semibold">
                                                <i class="ti ti-check-double me-1"></i> Completed Makeup
                                            </span>
                                        @else
                                            <span class="badge badge-soft-info px-3 py-2 fs-12 fw-semibold">
                                                <i class="ti ti-calendar-event me-1"></i> Scheduled Makeup Class
                                            </span>
                                        @endif
                                    @elseif($targetSession)
                                        <span class="badge bg-light text-secondary border px-3 py-2 fs-12">
                                            <i class="ti ti-arrow-forward me-1"></i> Rescheduled
                                        </span>
                                    @else
                                        <span class="badge badge-soft-danger px-3 py-2 fs-12">Cancelled</span>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div>
                                    @if($isRescheduledMakeup && !($session->status === 'completed' || $session->attendance_taken))
                                        @if(!empty($meetLink))
                                            <a href="{{ $meetLink }}" target="_blank" rel="noopener noreferrer" 
                                               class="btn btn-success btn-sm px-3 shadow-sm d-inline-flex align-items-center gap-1">
                                                <i class="ti ti-video fs-16"></i> Join Google Meet
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-secondary btn-sm px-3" disabled title="Meeting link will be shared by faculty">
                                                <i class="ti ti-video-off me-1"></i> Link Pending
                                            </button>
                                        @endif
                                    @elseif($targetSession)
                                        <a href="{{ route('student.daily_classes.index', ['date' => $targetSession->session_date->format('Y-m-d')]) }}" 
                                           class="btn btn-outline-primary btn-sm px-3 shadow-none d-inline-flex align-items-center gap-1">
                                            <i class="ti ti-calendar me-1"></i> View Scheduled Date
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($sessions->hasPages())
            <div class="mt-4 d-flex justify-content-between align-items-center">
                <div class="fs-12 text-muted">
                    Showing {{ $sessions->firstItem() }} to {{ $sessions->lastItem() }} of {{ $sessions->total() }} records
                </div>
                <div>
                    {{ $sessions->links() }}
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="card border-0 shadow-sm py-5 text-center">
            <div class="card-body">
                <div class="avatar avatar-xl bg-light rounded-circle mx-auto mb-3 text-muted d-flex align-items-center justify-content-center">
                    <i class="ti ti-calendar-smile fs-32 text-success"></i>
                </div>
                <h5 class="fw-bold text-dark">No Cancelled Classes</h5>
                <p class="text-muted fs-13 mb-0" style="max-width: 480px; margin: 0 auto;">
                    @if($statusFilter !== 'all' || $search)
                        No records match your selected filter criteria. Try viewing all classes or resetting your search.
                    @else
                        Great news! None of your scheduled tuition classes or batch sessions are currently cancelled.
                    @endif
                </p>
                @if($statusFilter !== 'all' || $search)
                    <div class="mt-3">
                        <a href="{{ route('student.cancelled_classes.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-refresh me-1"></i> Show All
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection

