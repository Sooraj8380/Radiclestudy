@extends('students.layout')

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
.meet-tab-filter {
    background: transparent;
    border: none;
    cursor: pointer;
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
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-11">
                    {{ $studentDetail->enrollment_number }}
                </span>
            </div>
            <h4 class="fw-bold mb-1">
                <i class="ti ti-video me-2 text-success fs-24"></i>My Live Google Meet Classrooms
            </h4>
            <p class="text-muted fs-13 mb-0">Direct access to your scheduled online video tuition sessions and batches</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.schedule') }}" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="ti ti-calendar me-1"></i> View Time Sheet
            </a>
            <a href="{{ route('student.tuitions') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-school me-1"></i> My Tuitions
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
                        <h3 class="fw-bold mb-0 text-dark mt-1">{{ $allLinks->count() }}</h3>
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
                        <span class="fs-12 text-muted fw-bold text-uppercase">1-on-1 Mentorship</span>
                        <h3 class="fw-bold mb-0 mt-1" style="color: #7c3aed;">{{ $oneToOneLinks->count() }}</h3>
                    </div>
                    <div class="avatar avatar-md rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #f3e8ff; color: #7c3aed;">
                        <i class="ti ti-user-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Batch Groups</span>
                        <h3 class="fw-bold mb-0 text-info mt-1">{{ $batchLinks->count() }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-info-subtle text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-school fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Active Validity</span>
                        <h3 class="fw-bold mb-0 text-success mt-1">{{ $allLinks->where('status', 'active')->count() }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-22"></i>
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
                    <i class="ti ti-info-circle fs-20"></i>
                </div>
                <div class="fs-13">
                    <h6 class="fw-bold text-dark mb-1">Reusable Class Links Policy</h6>
                    <p class="text-muted mb-0">
                        Each subject and batch has its own designated, unique Google Meet link. These meeting links are persistent and stay the same for every class session throughout your 6 or 12-month course validity period. Bookmark or join directly from this portal anytime!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card Container with Tabs & Instant Search -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white pt-3 pb-0 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Modern Tabs with Pill Badges -->
            <ul class="nav custom-underline-tabs mb-0" id="classroomTabs" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link meet-tab-filter active" data-filter="all">
                        <i class="ti ti-list"></i>
                        <span>All Classrooms</span>
                        <span class="tab-pill-badge badge-blue">{{ $allLinks->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link meet-tab-filter tab-green" data-filter="one_to_one">
                        <i class="ti ti-user-check"></i>
                        <span>1-on-1 Mentorship</span>
                        <span class="tab-pill-badge badge-green">{{ $oneToOneLinks->count() }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link meet-tab-filter tab-blue" data-filter="batch">
                        <i class="ti ti-school"></i>
                        <span>Batch Groups</span>
                        <span class="tab-pill-badge badge-blue">{{ $batchLinks->count() }}</span>
                    </button>
                </li>
            </ul>

            <!-- Instant Search Input -->
            <div class="pb-2">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" id="classroomSearchInput" class="form-control border-start-0 ps-0" placeholder="Search subject or tutor...">
                    <button type="button" id="clearSearchBtn" class="btn btn-outline-secondary border-start-0 d-none">
                        <i class="ti ti-x fs-12"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            @if($allLinks->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="ti ti-video-off fs-40 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">No Active Classrooms Assigned</h6>
                    <p class="fs-12 mb-0">You currently have no active Google Meet classroom links allotted to your profile.</p>
                </div>
            @else
                <div class="row g-4" id="classroomsContainer">
                    @foreach($allLinks as $link)
                        @php
                            $isBatch = ($link->meeting_type === 'batch');
                            $faculty = $link->faculty;
                            $facultyName = $faculty?->user?->name ?? 'Assigned Faculty';
                            $isExpired = $link->isExpired();
                            $daysLeft = $link->daysRemaining();

                            // Clean room code
                            $cleanCode = $link->meet_code;
                            if (!$cleanCode && $link->meet_link) {
                                $parts = explode('/', rtrim($link->meet_link, '/'));
                                $cleanCode = end($parts);
                            }

                            // Schedules display
                            $scheduleDisplay = null;
                            if ($isBatch && $link->batch) {
                                if (!empty($link->batch->formatted_schedule) && $link->batch->formatted_schedule !== 'Schedule not set') {
                                    $scheduleDisplay = $link->batch->formatted_schedule;
                                } elseif (!empty($link->batch->days) && !empty($link->batch->time_slots)) {
                                    $scheduleDisplay = implode(', ', (array) $link->batch->days) . ' (' . implode(', ', (array) $link->batch->time_slots) . ')';
                                }
                            } elseif (!$isBatch && $link->tuitionSubject) {
                                if (!empty($link->tuitionSubject->formatted_schedule) && $link->tuitionSubject->formatted_schedule !== 'Schedule not set') {
                                    $scheduleDisplay = $link->tuitionSubject->formatted_schedule;
                                } elseif (!empty($link->tuitionSubject->days) && !empty($link->tuitionSubject->time_slots)) {
                                    $scheduleDisplay = implode(', ', (array) $link->tuitionSubject->days) . ' (' . implode(', ', (array) $link->tuitionSubject->time_slots) . ')';
                                }
                            }
                        @endphp

                        <div class="col-lg-6 classroom-card-wrapper"
                             data-type="{{ $link->meeting_type }}"
                             data-subject="{{ strtolower($link->subject ?? '') }}"
                             data-faculty="{{ strtolower($facultyName) }}"
                             data-curriculum="{{ strtolower($link->curriculum ?? '') }}">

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
                                                        <i class="ti ti-clock-pause me-1"></i> Pending Generation
                                                    </span>
                                                @elseif($isExpired)
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        Expired
                                                    </span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fs-11 fw-semibold">
                                                        <i class="ti ti-circle-filled fs-7 me-1 text-success"></i> Active
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <hr class="my-3 text-muted opacity-25">

                                        <!-- Faculty / Batch Information Box -->
                                        <div class="p-3 bg-light rounded-3 border mb-3 fs-12">
                                            @if($isBatch && $link->batch)
                                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                    <span class="text-muted text-uppercase fw-bold fs-11">
                                                        <i class="ti ti-users-group me-1 text-primary"></i> Batch Group
                                                    </span>
                                                    <span class="badge bg-primary text-white font-monospace fs-10 px-2 py-0.5">
                                                        {{ $link->batch->batch_code }}
                                                    </span>
                                                </div>
                                                <div class="fw-bold text-dark fs-13 mb-2">{{ $link->batch->batch_name }}</div>
                                            @endif

                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar avatar-xs rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 11px;">
                                                        {{ strtoupper(substr($facultyName, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <span class="text-muted fs-11 d-block lh-1 mb-0.5">Tutor / Faculty:</span>
                                                        <strong class="text-dark">{{ $facultyName }}</strong>
                                                    </div>
                                                </div>
                                                @if($faculty?->faculty_code)
                                                    <span class="badge bg-white text-muted border font-monospace fs-10 px-2 py-0.5 rounded">
                                                        {{ $faculty->faculty_code }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Weekly Schedule (if set) -->
                                        @if($scheduleDisplay)
                                            <div class="p-2.5 rounded-3 border mb-3 fs-12 d-flex align-items-center gap-2" style="background: #f8fafc;">
                                                <i class="ti ti-clock text-primary fs-15 flex-shrink-0"></i>
                                                <span class="text-muted">Schedule:</span>
                                                <strong class="text-dark text-truncate">{{ $scheduleDisplay }}</strong>
                                            </div>
                                        @endif

                                        @if($link->isReal())
                                            <!-- Secure Google Meet Classroom Access -->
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
                                                    <input type="text" class="form-control meet-input-link border-start-0 border-end-0 text-muted" value="{{ route('meet.join', $link->id) }}" readonly>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm px-2.5" onclick="copyMeetLink('{{ route('meet.join', $link->id) }}', this)" title="Copy authorized classroom join link">
                                                        <i class="ti ti-copy me-1"></i> Copy
                                                    </button>
                                                </div>
                                                <div class="d-flex align-items-center gap-1.5 text-muted fs-11">
                                                    <i class="ti ti-shield-check text-success fs-14"></i>
                                                    <span>Registered Email: <strong class="text-dark">{{ $studentDetail->email }}</strong></span>
                                                </div>
                                            </div>

                                            <!-- Course Validity -->
                                            <div class="d-flex align-items-center justify-content-between text-muted fs-11 pt-2 pb-3 border-top">
                                                <span>
                                                    <i class="ti ti-calendar me-1"></i> Course Validity
                                                </span>
                                                <span class="fw-semibold text-dark">
                                                    {{ $link->valid_until ? $link->valid_until->format('d M Y') : 'Active' }} ({{ $daysLeft }} days left)
                                                </span>
                                            </div>
                                        @else
                                            <!-- Pending generation notice -->
                                            <div class="p-3 rounded-3 border bg-light text-muted fs-12 mb-3 text-center">
                                                <i class="ti ti-calendar-event fs-22 text-primary d-block mb-1"></i>
                                                <span class="fw-semibold text-dark d-block mb-0.5">Meeting Link Pending</span>
                                                <span class="fs-11">Your instructor will generate the real Google Meet room link prior to your scheduled class session.</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Action Button -->
                                    <div>
                                        @if($link->isReal())
                                            <a href="{{ route('meet.join', $link->id) }}" target="_blank" class="btn btn-success w-100 fw-semibold d-flex align-items-center justify-content-center gap-1.5 py-2">
                                                <i class="ti ti-video fs-16"></i> Join Class Session
                                            </a>
                                        @else
                                            <button class="btn btn-light border text-muted w-100 fw-semibold d-flex align-items-center justify-content-center gap-1.5 py-2" disabled title="Meeting link will appear once generated by your instructor">
                                                <i class="ti ti-clock fs-16"></i> Live Link Not Yet Generated
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- No Results Alert -->
                <div id="noResultsAlert" class="text-center py-5 text-muted d-none">
                    <i class="ti ti-search-off fs-40 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">No Matching Classrooms</h6>
                    <p class="fs-12 mb-0">No meeting rooms match your search query or tab filter.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.meet-tab-filter');
    const searchInput = document.getElementById('classroomSearchInput');
    const clearBtn = document.getElementById('clearSearchBtn');
    const cards = document.querySelectorAll('.classroom-card-wrapper');
    const noResults = document.getElementById('noResultsAlert');

    let currentFilter = 'all';
    let searchQuery = '';

    function filterCards() {
        let visibleCount = 0;

        cards.forEach(card => {
            const type = card.getAttribute('data-type');
            const subject = card.getAttribute('data-subject') || '';
            const faculty = card.getAttribute('data-faculty') || '';
            const curriculum = card.getAttribute('data-curriculum') || '';

            const matchesType = (currentFilter === 'all' || type === currentFilter);
            const matchesSearch = !searchQuery || 
                subject.includes(searchQuery) || 
                faculty.includes(searchQuery) || 
                curriculum.includes(searchQuery);

            if (matchesType && matchesSearch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            if (visibleCount === 0 && cards.length > 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            filterCards();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchQuery = this.value.trim().toLowerCase();
            if (clearBtn) {
                if (searchQuery.length > 0) {
                    clearBtn.classList.remove('d-none');
                } else {
                    clearBtn.classList.add('d-none');
                }
            }
            filterCards();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchQuery = '';
            clearBtn.classList.add('d-none');
            filterCards();
            searchInput.focus();
        });
    }
});

function copyMeetLink(text, btnElement) {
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
