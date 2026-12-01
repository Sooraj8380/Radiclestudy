@extends('students.layout')

@section('content')
<style>
/* Classic DreamsPOS Meeting & Tuition Cards */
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
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('student.dashboard') }}" class="btn btn-sm btn-light border text-muted py-0.5 px-2">
                    <i class="ti ti-arrow-left me-1"></i> Dashboard
                </a>
                @if($studentDetail)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-11">
                        {{ $studentDetail->enrollment_number }}
                    </span>
                @endif
            </div>
            <h4 class="fw-bold mb-1">
                <i class="ti ti-video me-2 text-success fs-24"></i>Google Meet Classrooms
            </h4>
            <p class="text-muted fs-13 mb-0">Persistent, reusable Google Meet links assigned for every batch and 1-on-1 tuition</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.schedule') }}" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="ti ti-calendar me-1"></i> Time Sheet
            </a>
            <a href="{{ route('student.subjects') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-book-2 me-1"></i> Enrolled Subjects
            </a>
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

    <!-- Main Card Container with Tabs & Search -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white pt-3 pb-0 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Modern Tabs with Pill Badges -->
            <ul class="nav custom-underline-tabs mb-0" id="studentClassroomTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $type === 'all' ? 'active' : '' }}" href="{{ route('student.tuitions', ['type' => 'all', 'search' => request('search')]) }}">
                        <i class="ti ti-list"></i>
                        <span>All Classrooms</span>
                        <span class="tab-pill-badge badge-blue">{{ $counts['total'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-blue {{ $type === 'batch' ? 'active' : '' }}" href="{{ route('student.tuitions', ['type' => 'batch', 'search' => request('search')]) }}">
                        <i class="ti ti-school"></i>
                        <span>Batches</span>
                        <span class="tab-pill-badge badge-blue">{{ $counts['batch'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-green {{ $type === 'one_to_one' ? 'active' : '' }}" href="{{ route('student.tuitions', ['type' => 'one_to_one', 'search' => request('search')]) }}">
                        <i class="ti ti-user-check"></i>
                        <span>1-on-1 Mentorships</span>
                        <span class="tab-pill-badge badge-green">{{ $counts['one_to_one'] }}</span>
                    </a>
                </li>
            </ul>

            <!-- Search Form -->
            <div class="pb-2">
                <form action="{{ route('student.tuitions') }}" method="GET" class="d-flex align-items-center">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="input-group input-group-sm" style="width: 260px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search subject, batch, student..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('student.tuitions', ['type' => $type]) }}" class="btn btn-outline-secondary border-start-0">
                                <i class="ti ti-x fs-12"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body p-4">
            @if($tuitions->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="ti ti-video-off fs-40 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">No Google Meet Classrooms Found</h6>
                    <p class="fs-12 mb-0">No active meeting classrooms match the selected filters.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($tuitions as $tuition)
                        @php
                            $isBatch = !$tuition->is_individual;
                            $batch = $tuition->assigned_batch;
                            $faculty = $tuition->faculty ?? ($batch ? $batch->faculty : null);
                            $facultyName = $faculty->user->name ?? ($batch->faculty->user->name ?? 'Faculty Assigned');
                            $tuitionStatus = strtolower($tuition->status ?? 'active');

                            $effMeet = $tuition->effective_meet_link;
                            $isReal = $effMeet && $effMeet->isReal();
                            $isExpired = $effMeet ? $effMeet->isExpired() : false;
                            $daysLeft = $effMeet ? $effMeet->daysRemaining() : 0;

                            // Clean room code
                            $cleanCode = null;
                            if ($effMeet) {
                                $cleanCode = $effMeet->meet_code;
                                if (!$cleanCode && $effMeet->meet_link) {
                                    $parts = explode('/', rtrim($effMeet->meet_link, '/'));
                                    $cleanCode = end($parts);
                                }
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
                                                        {{ $isBatch ? 'Batch Classroom' : '1-On-1 Mentorship' }}
                                                    </span>

                                                    @if($tuition->curriculum)
                                                        <span class="badge bg-light text-dark border px-2 py-0.5 rounded-pill fs-11 font-monospace">
                                                            {{ $tuition->curriculum }}
                                                        </span>
                                                    @endif

                                                    @if($tuition->grade)
                                                        <span class="badge bg-light text-dark border px-2 py-0.5 rounded-pill fs-11">
                                                            {{ $tuition->grade }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <h5 class="fw-bold text-dark mb-0 fs-16">{{ $tuition->subjects }}</h5>
                                                    @if($tuition->extraHourAssignments()->where('status', 'active')->exists())
                                                        <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Active Extra Hours Assigned">
                                                            <i class="ti ti-clock-plus me-0.5"></i>Extra Hours
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div>
                                                @if(!$isReal)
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
                                            @if($isBatch && $batch)
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <span class="text-muted text-uppercase fw-bold fs-11">
                                                        <i class="ti ti-users-group me-1 text-primary"></i> Assigned Batch
                                                    </span>
                                                    <span class="badge bg-primary text-white font-monospace fs-10 px-2 py-0.5">
                                                        {{ $batch->batch_code }}
                                                    </span>
                                                </div>
                                                <div class="fw-bold text-dark fs-13 mb-1.5">{{ $batch->batch_name }}</div>
                                                <div class="text-muted fs-11 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <span><i class="ti ti-user me-1 text-primary"></i> Tutor: <strong>{{ $facultyName }}</strong></span>
                                                    <span><i class="ti ti-users me-1 text-primary"></i> {{ $batch->tuitionSubjects->count() }} enrolled student(s)</span>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <span class="text-muted text-uppercase fw-bold fs-11">
                                                        <i class="ti ti-user-check me-1" style="color: #7c3aed;"></i> 1-ON-1 STUDENT
                                                    </span>
                                                    <span class="badge bg-primary-subtle text-primary font-monospace fs-10 px-2 py-0.5">
                                                        {{ $studentDetail ? $studentDetail->enrollment_number : 'STUDENT' }}
                                                    </span>
                                                </div>
                                                <div class="fw-bold text-dark fs-13 mb-1.5">
                                                    {{ $studentDetail ? $studentDetail->student_name : $user->name }}
                                                </div>
                                                <div class="text-muted fs-11 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <span><i class="ti ti-phone me-1"></i> {{ $studentDetail?->phone_number ?? ($faculty?->phone_number ?? 'N/A') }}</span>
                                                    <span><i class="ti ti-user me-1 text-primary"></i> Tutor: <strong>{{ $facultyName }}</strong></span>
                                                </div>
                                            @endif
                                        </div>

                                        @if($isReal)
                                            <!-- Google Meet Link Input Group -->
                                            <div class="mb-3">
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <div class="d-flex align-items-center gap-1.5">
                                                        <label class="text-muted fs-11 fw-bold text-uppercase mb-0">Classroom Access</label>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace fs-10 px-1.5">Restricted</span>
                                                    </div>
                                                    @if($cleanCode)
                                                        <span class="font-monospace fs-11 text-muted">{{ $cleanCode }}</span>
                                                    @endif
                                                </div>
                                                <div class="input-group input-group-sm mb-1.5">
                                                    <span class="input-group-text bg-light text-muted border-end-0">
                                                        <i class="ti ti-lock text-success"></i>
                                                    </span>
                                                    <input type="text" class="form-control meet-input-link border-start-0 border-end-0 text-muted" value="{{ route('meet.join', $effMeet->id) }}" readonly>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm px-2.5" onclick="copyToClipboard('{{ route('meet.join', $effMeet->id) }}', this)" title="Copy secure join link">
                                                        <i class="ti ti-copy me-1"></i> Copy
                                                    </button>
                                                </div>
                                                <div class="d-flex align-items-center gap-1.5 text-muted fs-11">
                                                    <i class="ti ti-shield-check text-success fs-14"></i>
                                                    <span>Registered Email: <strong class="text-dark">{{ $student->email ?? auth()->user()->email }}</strong></span>
                                                </div>
                                            </div>

                                            <!-- Validity Info -->
                                            <div class="d-flex align-items-center justify-content-between text-muted fs-11 pt-2 pb-3 border-top">
                                                <span>
                                                    <i class="ti ti-calendar me-1"></i> Valid from: {{ $effMeet->valid_from ? $effMeet->valid_from->format('d M Y') : 'Start' }}
                                                </span>
                                                <span class="fw-semibold text-dark">
                                                    Until: {{ $effMeet->valid_until ? $effMeet->valid_until->format('d M Y') : 'Active' }}
                                                    <span class="text-muted fw-normal">({{ $daysLeft }}d left)</span>
                                                </span>
                                            </div>

                                            <!-- Action Buttons for Real Link -->
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('meet.join', $effMeet->id) }}" target="_blank" class="btn btn-success flex-grow-1 fw-semibold d-flex align-items-center justify-content-center gap-1.5 py-2">
                                                    <i class="ti ti-video fs-16"></i> Join Class Session
                                                </a>

                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary py-2 px-2.5" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Class Options">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-13">
                                                        <li>
                                                            <a class="dropdown-item py-1.5" href="{{ route('student.schedule') }}">
                                                                <i class="ti ti-calendar me-1.5 text-primary"></i> View Class Schedule
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item py-1.5" href="{{ route('student.fees') }}">
                                                                <i class="ti ti-receipt me-1.5 text-success"></i> Tuition Fee Details
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item py-1.5" type="button" onclick="copyToClipboard('{{ $effMeet->meet_link }}', this)">
                                                                <i class="ti ti-copy me-1.5 text-secondary"></i> Copy Classroom Link
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Pending Real Link State -->
                                            <div class="p-3 rounded-3 border bg-warning-subtle text-warning-emphasis mb-3 fs-12">
                                                <div class="d-flex align-items-center gap-1.5 mb-1">
                                                    <i class="ti ti-clock-pause fs-16 text-warning"></i>
                                                    <strong class="fs-13">Google Meet Classroom Pending Setup</strong>
                                                </div>
                                                <p class="mb-0 text-muted fs-11">
                                                    The faculty tutor has not yet generated the live Google Meet room code. The link will appear here once provisioned.
                                                </p>
                                            </div>

                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('student.schedule') }}" class="btn btn-outline-primary flex-grow-1 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1.5">
                                                    <i class="ti ti-calendar fs-16"></i> View Class Schedule
                                                </a>
                                                <div class="dropdown">
                                                    <button class="btn btn-outline-secondary py-2 px-2.5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-13">
                                                        <li>
                                                            <a class="dropdown-item py-1.5" href="{{ route('student.fees') }}">
                                                                <i class="ti ti-receipt me-1.5 text-success"></i> Tuition Fees Details
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function copyToClipboard(text, btnElement) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            showCopied(btnElement);
        }).catch(function() {
            fallbackCopy(text, btnElement);
        });
    } else {
        fallbackCopy(text, btnElement);
    }
}

function fallbackCopy(text, btnElement) {
    var textArea = document.createElement("textarea");
    textArea.value = text;
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    try {
        document.execCommand('copy');
        showCopied(btnElement);
    } catch (e) {
        alert('Copied link: ' + text);
    }
    document.body.removeChild(textArea);
}

function showCopied(btnElement) {
    var original = btnElement.innerHTML;
    btnElement.innerHTML = '<i class="ti ti-check text-success me-1"></i> Copied!';
    setTimeout(function() {
        btnElement.innerHTML = original;
    }, 1800);
}
</script>
@endsection
