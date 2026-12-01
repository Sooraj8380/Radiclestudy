@extends('faculty.layout')

@section('content')
<style>
/* Classic DreamsPOS Meeting Cards */
.meet-card-item {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.meet-card-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}
.meet-input-link {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 12.5px;
    background-color: #f8fafc !important;
}
</style>

<div class="content p-3 p-md-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-video me-2 text-success fs-24"></i>Google Meet Classrooms
                <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace fs-11">
                    {{ $faculty->faculty_code }}
                </span>
            </h4>
            <p class="text-muted fs-13 mb-0">Persistent, reusable Google Meet links assigned for every batch and 1-on-1 tuition</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 12px;">
            <i class="ti ti-circle-check fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 12px;">
            <i class="ti ti-alert-triangle fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Google Calendar Integration Status (Wise-Style Auto Generation) -->
    @if($connectedGoogleAccount)
        <div class="alert d-flex align-items-center justify-content-between py-2.5 px-3 mb-4 rounded-3 border-0 shadow-sm" style="background: #f0fdf4; color: #166534;">
            <div class="d-flex align-items-center gap-2 fs-12">
                <i class="ti ti-circle-check fs-18 text-success"></i>
                <span>Google Calendar API is <strong>Active</strong> ({{ $connectedGoogleAccount->email }}). You can click <strong>"1-Click Generate Real Google Meet"</strong> on any classroom to provision an authentic Google Meet room instantly.</span>
            </div>
        </div>
    @else
        <div class="alert d-flex align-items-center justify-content-between py-2.5 px-3 mb-4 rounded-3 border-0 shadow-sm flex-wrap gap-2" style="background: #fefce8; color: #854d0e;">
            <div class="d-flex align-items-center gap-2 fs-12">
                <i class="ti ti-brand-google fs-18 text-warning"></i>
                <span>Connect your Google Account once to enable <strong>1-click automatic Google Meet creation</strong> (Wise-style), or paste your own meeting link.</span>
            </div>
            <a href="{{ route('google.connect') }}" class="btn btn-sm btn-dark py-1 px-2.5 fs-11 fw-semibold shadow-sm">
                <i class="ti ti-brand-google me-1"></i> Connect Google Account
            </a>
        </div>
    @endif

    <!-- Metric Counter Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Classrooms</span>
                        <h3 class="fw-bold mb-0 text-dark mt-1">{{ $counts['total'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-video fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Real Active Links</span>
                        <h3 class="fw-bold mb-0 text-success mt-1">{{ $counts['real'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Pending Generation</span>
                        <h3 class="fw-bold mb-0 text-warning mt-1">{{ $counts['pending'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-clock-pause fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Batches & 1-on-1</span>
                        <h3 class="fw-bold mb-0 text-dark mt-1 fs-16">{{ $counts['batch'] }} <span class="fs-12 fw-normal text-muted">Batch</span> / {{ $counts['one_to_one'] }} <span class="fs-12 fw-normal text-muted">1-on-1</span></h3>
                    </div>
                    <div class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #ede9fe; color: #7c3aed;">
                        <i class="ti ti-school fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Links Policy Banner -->
    <div class="card border-0 shadow-sm rounded-3 mb-4" style="background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%); border-left: 4px solid #10b981 !important;">
        <div class="card-body p-3">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: #ffffff; color: #10b981; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.15);">
                    <i class="ti ti-shield-check fs-20"></i>
                </div>
                <div class="fs-13">
                    <h6 class="fw-bold text-dark mb-1">Persistent Classroom Links & Access Security Policy</h6>
                    <p class="text-muted mb-1">
                        Each assigned batch and 1-on-1 tuition has a dedicated, unique Google Meet link that remains persistent for the course validity period (6 or 12 months).
                    </p>
                    <div class="d-flex align-items-center gap-2 mt-1.5 flex-wrap">
                        <span class="badge bg-success text-white rounded-pill px-2 py-1 fs-11">
                            <i class="ti ti-lock me-1"></i> Access Restricted
                        </span>
                        <span class="text-muted fs-12">
                            Only the registered student(s) on the class roster can access or knock. External users are blocked at the door.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card Container with Tabs & Search -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white pt-3 pb-0 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Modern Tabs with Pill Badges -->
            <ul class="nav custom-underline-tabs mb-0" id="facultyClassroomTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $type === 'all' ? 'active' : '' }}" href="{{ route('faculty.meetings.index', ['type' => 'all', 'search' => request('search')]) }}">
                        <i class="ti ti-list"></i>
                        <span>All Classrooms</span>
                        <span class="tab-pill-badge badge-blue">{{ $counts['total'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-blue {{ $type === 'batch' ? 'active' : '' }}" href="{{ route('faculty.meetings.index', ['type' => 'batch', 'search' => request('search')]) }}">
                        <i class="ti ti-school"></i>
                        <span>Batches</span>
                        <span class="tab-pill-badge badge-blue">{{ $counts['batch'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-green {{ $type === 'one_to_one' ? 'active' : '' }}" href="{{ route('faculty.meetings.index', ['type' => 'one_to_one', 'search' => request('search')]) }}">
                        <i class="ti ti-user-check"></i>
                        <span>1-on-1 Mentorships</span>
                        <span class="tab-pill-badge badge-green">{{ $counts['one_to_one'] }}</span>
                    </a>
                </li>
            </ul>

            <!-- Search Form -->
            <div class="pb-2">
                <form action="{{ route('faculty.meetings.index') }}" method="GET" class="d-flex align-items-center">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search subject, batch, student..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('faculty.meetings.index', ['type' => $type]) }}" class="btn btn-outline-secondary border-start-0">
                                <i class="ti ti-x fs-12"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body p-4">
            @if($links->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="ti ti-video-off fs-40 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">No Google Meet Classrooms Found</h6>
                    <p class="fs-12 mb-0">No active meeting classrooms match the selected filters.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($links as $link)
                        @php
                            $isBatch = ($link->meeting_type === 'batch');
                            $isExpired = $link->isExpired();
                            $daysLeft = $link->daysRemaining();

                            // Clean room code
                            $cleanCode = $link->meet_code;
                            if (!$cleanCode && $link->meet_link) {
                                $parts = explode('/', rtrim($link->meet_link, '/'));
                                $cleanCode = end($parts);
                            }
                        @endphp

                        <div class="col-lg-6">
                            <div class="card border shadow-sm h-100 rounded-3 overflow-hidden meet-card-item" 
                                 style="border-left: 4px solid {{ $isBatch ? '#0284c7' : '#7c3aed' }} !important;">
                                <div class="card-body p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <!-- Header Row: Badges + Subject Name -->
                                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                            <div>
                                                <div class="d-flex align-items-center gap-1.5 mb-1.5 flex-wrap">
                                                    <span class="badge {{ $isBatch ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-purple-subtle text-purple border' }} px-2.5 py-1 rounded-pill fw-semibold fs-11" style="{{ !$isBatch ? 'background: #f3e8ff; color: #7c3aed; border-color: #e9d5ff;' : '' }}">
                                                        <i class="ti {{ $isBatch ? 'ti-school' : 'ti-user-check' }} me-1"></i>
                                                        {{ $isBatch ? 'Batch Classroom' : '1-on-1 Mentorship' }}
                                                    </span>

                                                    @if($link->curriculum)
                                                        <span class="badge bg-light text-dark border px-2 py-0.5 rounded-pill fs-11 font-monospace">
                                                            {{ $link->curriculum }}
                                                        </span>
                                                    @endif

                                                    @if($link->grade)
                                                        <span class="badge bg-light text-dark border px-2 py-0.5 rounded-pill fs-11">
                                                            {{ $link->grade }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <h5 class="fw-bold text-dark mb-0 fs-16">{{ $link->subject }}</h5>
                                            </div>

                                            <div>
                                                @if(!$link->isReal())
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        <i class="ti ti-clock-pause me-1"></i> Pending Real Link
                                                    </span>
                                                @elseif($isExpired)
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        Expired
                                                    </span>
                                                @elseif($daysLeft <= 30)
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        <i class="ti ti-clock me-1"></i> {{ $daysLeft }}d left
                                                    </span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        <i class="ti ti-circle-filled fs-7 me-1 text-success"></i> Active Real Meet
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <hr class="my-3 text-muted opacity-25">

                                        <!-- Target Entity Box (Batch Details or Student Details) -->
                                        <div class="p-3 bg-light rounded-3 border mb-3 fs-12">
                                            @if($isBatch && $link->batch)
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <span class="text-muted text-uppercase fw-bold fs-11">
                                                        <i class="ti ti-users-group me-1 text-primary"></i> Assigned Batch
                                                    </span>
                                                    <span class="badge bg-primary text-white font-monospace fs-10 px-2 py-0.5">
                                                        {{ $link->batch->batch_code }}
                                                    </span>
                                                </div>
                                                <div class="fw-bold text-dark fs-13 mb-1.5">{{ $link->batch->batch_name }}</div>
                                                <div class="text-muted fs-11 d-flex align-items-center justify-content-between flex-wrap gap-1">
                                                    <span><i class="ti ti-users me-1 text-primary"></i> {{ $link->batch->tuitionSubjects->count() }} enrolled student(s)</span>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10"><i class="ti ti-shield-check me-1"></i>Enrolled Emails Authorized</span>
                                                </div>
                                            @elseif(!$isBatch && $link->studentDetail)
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <span class="text-muted text-uppercase fw-bold fs-11">
                                                        <i class="ti ti-user-check me-1" style="color: #7c3aed;"></i> 1-on-1 Student
                                                    </span>
                                                    <span class="badge bg-primary-subtle text-primary font-monospace fs-10 px-2 py-0.5">
                                                        {{ $link->studentDetail->enrollment_number }}
                                                    </span>
                                                </div>
                                                <div class="fw-bold text-dark fs-13 mb-1.5">{{ $link->studentDetail->student_name }}</div>
                                                <div class="text-muted fs-11 d-flex align-items-center justify-content-between flex-wrap gap-1">
                                                    <span><i class="ti ti-mail me-1 text-primary"></i> {{ $link->studentDetail->email ?? 'No email' }}</span>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10"><i class="ti ti-shield-check me-1"></i>Authorized Access</span>
                                                </div>
                                            @else
                                                <span class="text-muted">Direct Classroom Link</span>
                                            @endif
                                        </div>

                                        @if($link->isReal())
                                            <!-- Google Meet Link Input Group -->
                                            <div class="mb-3">
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <div class="d-flex align-items-center gap-1.5">
                                                        <label class="text-muted fs-11 fw-bold text-uppercase mb-0">Class Google Meet Link</label>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace fs-10 px-1.5">Real Link</span>
                                                    </div>
                                                    @if($cleanCode)
                                                        <span class="font-monospace fs-11 text-muted">{{ $cleanCode }}</span>
                                                    @endif
                                                </div>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-muted border-end-0">
                                                        <i class="ti ti-video text-success"></i>
                                                    </span>
                                                    <input type="text" class="form-control meet-input-link border-start-0 border-end-0 text-dark" value="{{ $link->meet_link }}" readonly>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm px-2.5" onclick="copyToClipboard('{{ $link->meet_link }}', this)">
                                                        <i class="ti ti-copy me-1"></i> Copy
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Validity Info -->
                                            <div class="d-flex align-items-center justify-content-between text-muted fs-11 pt-2 pb-3 border-top">
                                                <span>
                                                    <i class="ti ti-calendar me-1"></i> Valid from: {{ $link->valid_from ? $link->valid_from->format('d M Y') : 'Start' }}
                                                </span>
                                                <span class="fw-semibold text-dark">
                                                    Until: {{ $link->valid_until ? $link->valid_until->format('d M Y') : 'Active' }}
                                                    <span class="text-muted fw-normal">({{ $daysLeft }}d left)</span>
                                                </span>
                                            </div>

                                            <!-- Action Buttons for Real Link -->
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('meet.join', $link->id) }}" target="_blank" class="btn btn-success flex-grow-1 fw-semibold d-flex align-items-center justify-content-center gap-1.5 py-2">
                                                    <i class="ti ti-video fs-16"></i> Join Class Session
                                                </a>

                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary py-2 px-2.5" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Management Options">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-13">
                                                        @if($link->google_event_id)
                                                        <li>
                                                            <form action="{{ route('faculty.meetings.sync_attendees', $link->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                                                    <i class="ti ti-users-check me-1.5 text-success"></i> Sync Student Access List
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        @endif
                                                        <li>
                                                            <button class="dropdown-item py-1.5" type="button" data-bs-toggle="modal" data-bs-target="#updateLinkModal{{ $link->id }}">
                                                                <i class="ti ti-edit me-1.5 text-secondary"></i> Paste / Edit Custom Link
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('faculty.meetings.generate_real', $link->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item py-1.5 text-primary fw-semibold">
                                                                    <i class="ti ti-refresh me-1.5 text-primary"></i> Regenerate Real Meet Room
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item py-1.5" type="button" data-bs-toggle="modal" data-bs-target="#renewModal{{ $link->id }}">
                                                                <i class="ti ti-calendar-plus me-1.5 text-success"></i> Renew Validity (6/12 Mo)
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Pending Real Link State -->
                                            <div class="p-3 rounded-3 border bg-warning-subtle text-warning-emphasis mb-3 fs-12">
                                                <div class="d-flex align-items-center gap-1.5 mb-1">
                                                    <i class="ti ti-alert-circle fs-16 text-warning"></i>
                                                    <strong class="fs-13">Real Meeting Link Not Generated</strong>
                                                </div>
                                                <p class="mb-0 text-muted fs-11">
                                                    No Google Meet room has been created for this classroom yet. Click below to generate an authentic room via Google Calendar API, or paste an existing link.
                                                </p>
                                            </div>

                                            <form action="{{ route('faculty.meetings.generate_real', $link->id) }}" method="POST" class="mb-2">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-100 fw-semibold d-flex align-items-center justify-content-center gap-1.5 py-2">
                                                    <i class="ti ti-sparkles fs-16"></i> 1-Click Generate Real Google Meet
                                                </button>
                                            </form>

                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-outline-secondary btn-sm w-100 py-1.5" data-bs-toggle="modal" data-bs-target="#updateLinkModal{{ $link->id }}">
                                                    <i class="ti ti-link me-1"></i> Paste Real Meeting URL
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Renew Validity Modal -->
                        <div class="modal fade" id="renewModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('faculty.meetings.renew', $link->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header py-3">
                                            <h6 class="modal-title fw-bold text-dark">
                                                <i class="ti ti-calendar-plus text-success me-1"></i> Renew Validity
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-3 fs-13">
                                            <p class="text-muted mb-2">Extend the duration of this meeting link:</p>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Select Validity Duration</label>
                                                <select name="validity_months" class="form-select form-select-sm">
                                                    <option value="12" selected>12 Months (1 Year)</option>
                                                    <option value="6">6 Months</option>
                                                </select>
                                            </div>
                                            <small class="text-muted">The same Google Meet URL is preserved and its expiry date is extended.</small>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-success">Confirm Renewal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Regenerate Modal -->
                        <div class="modal fade" id="regenModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('faculty.meetings.regenerate', $link->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header py-3">
                                            <h6 class="modal-title fw-bold text-dark">
                                                <i class="ti ti-refresh text-primary me-1"></i> Regenerate Link
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-3 fs-13">
                                            <p class="text-muted mb-2">Issue a brand new Google Meet room code for <strong>{{ $link->subject }}</strong>:</p>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Validity Duration</label>
                                                <select name="validity_months" class="form-select form-select-sm">
                                                    <option value="12" selected>12 Months (Recommended)</option>
                                                    <option value="6">6 Months</option>
                                                </select>
                                            </div>
                                            <small class="text-danger">Note: The previous link code will be replaced. All enrolled students will immediately see the updated link.</small>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-primary">Regenerate Now</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Paste / Edit Custom Meet Link Modal -->
                        <div class="modal fade" id="updateLinkModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('faculty.meetings.update_link', $link->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header py-3">
                                            <h6 class="modal-title fw-bold text-dark">
                                                <i class="ti ti-edit text-primary me-1"></i> Paste Google Meet Link
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-3 fs-13">
                                            <p class="text-muted mb-2">Set your custom Google Meet URL for <strong>{{ $link->subject }}</strong>:</p>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Google Meet URL</label>
                                                <input type="text" name="meet_link" class="form-control form-control-sm font-monospace" placeholder="https://meet.google.com/xxx-yyyy-zzz" value="{{ $link->meet_link }}" required>
                                                <small class="text-muted">You can create a room at <a href="https://meet.google.com" target="_blank" class="text-primary">meet.google.com</a> and paste the link here.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2">
                                            <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-primary">Save Link</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($links->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $links->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
function copyToClipboard(text, btnElement) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(showCopied).catch(fallbackCopy);
    } else {
        fallbackCopy();
    }

    function fallbackCopy() {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showCopied();
        } catch (err) {
            alert('Failed to copy: ' + text);
        }
        document.body.removeChild(textArea);
    }

    function showCopied() {
        var originalHtml = btnElement.innerHTML;
        btnElement.innerHTML = '<i class="ti ti-check me-1 text-success"></i> Copied';
        btnElement.classList.add('border-success');
        setTimeout(function() {
            btnElement.innerHTML = originalHtml;
            btnElement.classList.remove('border-success');
        }, 2000);
    }
}
</script>
@endsection
