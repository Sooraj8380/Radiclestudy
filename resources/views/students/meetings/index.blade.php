@extends('students.layout')

@section('content')
<style>
/* ========================================================
   STUDENT MEETINGS - CLEAN LIST VIEW & PASTEL DESIGN SYSTEM
   ======================================================== */
.meetings-page-area {
    color: #334155;
}

/* Pastel KPI Stat Cards */
.meet-stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 0.95rem 1.15rem;
    height: 100%;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
}
.meet-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
}
.meet-stat-sky { background: #f8fbff; border: 1px solid #e0f2fe; }
.meet-stat-lavender { background: #faf8ff; border: 1px solid #ede9fe; }
.meet-stat-indigo { background: #f8faff; border: 1px solid #e0e7ff; }
.meet-stat-mint { background: #f7fdf9; border: 1px solid #dcfce7; }

.meet-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

/* Policy Banner */
.meet-policy-banner {
    background: linear-gradient(135deg, #f0fdf4 0%, #f8fbff 100%);
    border: 1px solid #bbf7d0;
    border-left: 4px solid #16a34a;
    border-radius: 14px;
    padding: 0.9rem 1.15rem;
}

/* Main List Container */
.meet-list-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
}
.meet-list-toolbar {
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7;
    padding: 0.85rem 1.25rem 0;
}
.meet-tab-filter {
    background: transparent;
    border: none;
    cursor: pointer;
}

/* List Table */
.meet-list-table {
    width: 100%;
    margin-bottom: 0;
}
.meet-list-table thead tr {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.meet-list-table thead th {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    padding: 0.85rem 1rem;
    border: none;
    white-space: nowrap;
}
.meet-list-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: #334155;
}
.meet-list-table tbody tr:last-child td {
    border-bottom: none;
}
.meet-list-table tbody tr {
    transition: background-color 0.15s ease;
}
.meet-list-table tbody tr:hover {
    background-color: #f8fbff;
}

/* Soft Badges & Chips */
.meet-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 50px;
    line-height: 1.3;
    white-space: nowrap;
}
.meet-badge-sky { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
.meet-badge-lavender { background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe; }
.meet-badge-mint { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.meet-badge-amber { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
.meet-badge-rose { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
.meet-badge-slate { background: #f1f5f9; color: #475467; border: 1px solid #e2e8f0; }

.meet-subject-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.meet-code-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 4px 8px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11.5px;
    color: #334155;
}
.meet-join-btn {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 0.45rem 0.9rem;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.2s ease;
}
.meet-join-btn:hover {
    background: #15803d;
    border-color: #15803d;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(22, 163, 74, 0.2);
}
</style>

<div class="content meetings-page-area p-3 p-md-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('student.dashboard') }}" class="btn btn-sm btn-light border text-muted py-0.5 px-2">
                    <i class="ti ti-arrow-left me-1"></i> Dashboard
                </a>
                @if($studentDetail && $studentDetail->enrollment_number)
                    <span class="meet-badge meet-badge-sky font-monospace">
                        {{ $studentDetail->enrollment_number }}
                    </span>
                @endif
            </div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="ti ti-video me-2 text-success fs-24"></i>My Live Google Meet Classrooms
            </h4>
            <p class="text-muted fs-13 mb-0">Clean list of your assigned online classrooms, weekly schedules, and direct join links</p>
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
            <div class="meet-stat-card meet-stat-sky d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Total Classrooms</span>
                    <h3 class="fw-bold mb-0 text-dark mt-1">{{ $allLinks->count() }}</h3>
                </div>
                <div class="meet-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="ti ti-video"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="meet-stat-card meet-stat-lavender d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">1-on-1 Mentorship</span>
                    <h3 class="fw-bold mb-0 mt-1" style="color: #7c3aed;">{{ $oneToOneLinks->count() }}</h3>
                </div>
                <div class="meet-stat-icon" style="background: #ede9fe; color: #7c3aed;">
                    <i class="ti ti-user-check"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="meet-stat-card meet-stat-indigo d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Batch Groups</span>
                    <h3 class="fw-bold mb-0 mt-1" style="color: #4338ca;">{{ $batchLinks->count() }}</h3>
                </div>
                <div class="meet-stat-icon" style="background: #e0e7ff; color: #4338ca;">
                    <i class="ti ti-school"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="meet-stat-card meet-stat-mint d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Active Links</span>
                    <h3 class="fw-bold mb-0 text-success mt-1">{{ $allLinks->filter(fn($l) => $l->isReal() && !$l->isExpired())->count() }}</h3>
                </div>
                <div class="meet-stat-icon" style="background: #dcfce7; color: #16a34a;">
                    <i class="ti ti-circle-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Reusable Links Policy Banner -->
    <div class="meet-policy-banner mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-start gap-2.5">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; background: #ffffff; color: #16a34a; border: 1px solid #bbf7d0;">
                <i class="ti ti-shield-check fs-18"></i>
            </div>
            <div class="fs-125">
                <div class="fw-bold text-dark mb-0.5">Reusable Class Links Policy</div>
                <p class="text-muted mb-0 fs-12">
                    Each subject and batch uses a persistent Google Meet link valid throughout your course. Join access is restricted to your registered email: <strong class="text-dark">{{ $studentDetail->email }}</strong>.
                </p>
            </div>
        </div>
    </div>

    <!-- Main List View Card -->
    <div class="meet-list-card">
        <div class="meet-list-toolbar d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Tabs -->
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

            <!-- Search Input -->
            <div class="pb-2 d-flex align-items-center gap-2">
                <span class="meet-badge meet-badge-slate d-none d-sm-inline-flex" id="visibleClassroomCount">
                    Showing {{ $allLinks->count() }} of {{ $allLinks->count() }}
                </span>
                <div class="input-group input-group-sm" style="width: 260px;">
                    <span class="input-group-text bg-white border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" id="classroomSearchInput" class="form-control border-start-0 ps-0" placeholder="Search subject, batch, or tutor...">
                    <button type="button" id="clearSearchBtn" class="btn btn-outline-secondary border-start-0 d-none" title="Clear search">
                        <i class="ti ti-x fs-12"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="p-0">
            @if($allLinks->isEmpty())
                <div class="text-center py-5 text-muted px-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 54px; height: 54px; background: #f1f5f9; color: #64748b;">
                        <i class="ti ti-video-off fs-26"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">No Active Classrooms Assigned</h6>
                    <p class="fs-12 mb-0">You currently have no active Google Meet classroom links allotted to your profile.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle meet-list-table" id="classroomsTable">
                        <thead>
                            <tr>
                                <th class="ps-4">Subject & Classroom</th>
                                <th>Mode / Batch</th>
                                <th>Faculty / Tutor</th>
                                <th>Schedule</th>
                                <th>Meet Access & Validity</th>
                                <th>Status</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody id="classroomsContainer">
                            @foreach($allLinks as $link)
                                @php
                                    $isBatch = ($link->meeting_type === 'batch');
                                    $faculty = $link->faculty;
                                    $facultyName = $faculty?->user?->name ?? 'Assigned Faculty';
                                    $isReal = $link->isReal();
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

                                    $batchName = $isBatch ? ($link->batch?->batch_name ?? '') : '';
                                    $batchCode = $isBatch ? ($link->batch?->batch_code ?? '') : '';
                                @endphp

                                <tr class="classroom-row-item"
                                    data-type="{{ $link->meeting_type }}"
                                    data-subject="{{ strtolower($link->subject ?? '') }}"
                                    data-faculty="{{ strtolower($facultyName) }}"
                                    data-curriculum="{{ strtolower($link->curriculum ?? '') }}"
                                    data-batch="{{ strtolower(trim($batchName . ' ' . $batchCode)) }}">

                                    <!-- 1. Subject & Curriculum -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="meet-subject-icon" style="background: {{ $isBatch ? '#e0f2fe' : '#ede9fe' }}; color: {{ $isBatch ? '#0284c7' : '#7c3aed' }};">
                                                <i class="ti {{ $isBatch ? 'ti-school' : 'ti-user-check' }}"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark fs-135">{{ $link->subject }}</div>
                                                <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                    @if($link->curriculum)
                                                        <span class="meet-badge meet-badge-slate font-monospace" style="font-size: 10px; padding: 1px 6px;">
                                                            {{ $link->curriculum }}
                                                        </span>
                                                    @endif
                                                    @if($link->grade)
                                                        <span class="meet-badge meet-badge-slate" style="font-size: 10px; padding: 1px 6px;">
                                                            {{ $link->grade }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- 2. Mode / Batch -->
                                    <td>
                                        @if($isBatch)
                                            <span class="meet-badge meet-badge-sky mb-1">
                                                <i class="ti ti-users-group fs-11"></i> Batch Classroom
                                            </span>
                                            @if($link->batch)
                                                <div class="fw-semibold text-dark fs-12">{{ $link->batch->batch_name }}</div>
                                                <span class="text-muted font-monospace fs-11">{{ $link->batch->batch_code }}</span>
                                            @endif
                                        @else
                                            <span class="meet-badge meet-badge-lavender">
                                                <i class="ti ti-user fs-11"></i> 1-on-1 Mentorship
                                            </span>
                                            <div class="text-muted fs-11 mt-1">Private Classroom</div>
                                        @endif
                                    </td>

                                    <!-- 3. Faculty / Tutor -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-xs rounded-circle fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; font-size: 11px; background: #dcfce7; color: #15803d;">
                                                {{ strtoupper(substr($facultyName, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark fs-13">{{ $facultyName }}</div>
                                                @if($faculty?->faculty_code)
                                                    <span class="text-muted font-monospace fs-10">{{ $faculty->faculty_code }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- 4. Schedule -->
                                    <td style="max-width: 220px;">
                                        @if($scheduleDisplay)
                                            <div class="d-flex align-items-start gap-1.5 fs-12 text-dark fw-medium">
                                                <i class="ti ti-clock text-primary fs-14 mt-0.5 flex-shrink-0"></i>
                                                <span>{{ $scheduleDisplay }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">As scheduled</span>
                                        @endif
                                    </td>

                                    <!-- 5. Meet Access & Validity -->
                                    <td>
                                        @if($isReal)
                                            <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                                <span class="meet-code-chip" title="Authorized Classroom Link">
                                                    <i class="ti ti-lock text-success fs-13"></i>
                                                    <span>{{ $cleanCode ?: 'Google Meet' }}</span>
                                                </span>
                                                <button type="button"
                                                        class="btn btn-sm btn-light border py-0.5 px-2 fs-11 fw-semibold text-secondary"
                                                        onclick="copyMeetLink('{{ route('meet.join', $link->id) }}', this)"
                                                        title="Copy authorized classroom join link">
                                                    <i class="ti ti-copy me-1"></i>Copy
                                                </button>
                                            </div>
                                            <div class="text-muted fs-11">
                                                <i class="ti ti-calendar me-1"></i>
                                                Valid till <strong class="text-dark">{{ $link->valid_until ? $link->valid_until->format('d M Y') : 'Active' }}</strong>
                                                @if($link->valid_until)
                                                    <span>({{ $daysLeft }}d left)</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">
                                                <i class="ti ti-clock-pause text-warning me-1"></i>Link will appear before class
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 6. Status -->
                                    <td>
                                        @if(!$isReal)
                                            <span class="meet-badge meet-badge-amber">
                                                <i class="ti ti-clock-pause fs-11"></i> Pending
                                            </span>
                                        @elseif($isExpired)
                                            <span class="meet-badge meet-badge-rose">
                                                <i class="ti ti-alert-circle fs-11"></i> Expired
                                            </span>
                                        @else
                                            <span class="meet-badge meet-badge-mint">
                                                <i class="ti ti-circle-filled fs-7"></i> Active
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 7. Action -->
                                    <td class="pe-4 text-end">
                                        @if($isReal)
                                            <a href="{{ route('meet.join', $link->id) }}" target="_blank" rel="noopener noreferrer" class="btn meet-join-btn">
                                                <i class="ti ti-video fs-15"></i> Join Class
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light border text-muted fw-semibold py-1.5 px-2.5" disabled title="Meeting link will appear once generated by your instructor">
                                                <i class="ti ti-clock fs-14 me-1"></i> Pending
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- No Results Alert -->
                <div id="noResultsAlert" class="text-center py-5 text-muted d-none px-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 48px; height: 48px; background: #f1f5f9; color: #64748b;">
                        <i class="ti ti-search-off fs-22"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">No Matching Classrooms</h6>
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
    const rows = document.querySelectorAll('.classroom-row-item');
    const noResults = document.getElementById('noResultsAlert');
    const tableEl = document.getElementById('classroomsTable');
    const countBadge = document.getElementById('visibleClassroomCount');

    let currentFilter = 'all';
    let searchQuery = '';

    function filterRows() {
        let visibleCount = 0;

        rows.forEach(row => {
            const type = row.getAttribute('data-type');
            const subject = row.getAttribute('data-subject') || '';
            const faculty = row.getAttribute('data-faculty') || '';
            const curriculum = row.getAttribute('data-curriculum') || '';
            const batch = row.getAttribute('data-batch') || '';

            const matchesType = (currentFilter === 'all' || type === currentFilter);
            const matchesSearch = !searchQuery ||
                subject.includes(searchQuery) ||
                faculty.includes(searchQuery) ||
                curriculum.includes(searchQuery) ||
                batch.includes(searchQuery);

            if (matchesType && matchesSearch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countBadge) {
            countBadge.textContent = 'Showing ' + visibleCount + ' of ' + rows.length;
        }

        if (noResults && tableEl) {
            if (visibleCount === 0 && rows.length > 0) {
                tableEl.classList.add('d-none');
                noResults.classList.remove('d-none');
            } else {
                tableEl.classList.remove('d-none');
                noResults.classList.add('d-none');
            }
        }
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            filterRows();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchQuery = this.value.trim().toLowerCase();
            if (clearBtn) {
                clearBtn.classList.toggle('d-none', searchQuery.length === 0);
            }
            filterRows();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchQuery = '';
            clearBtn.classList.add('d-none');
            filterRows();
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
        var textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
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
        btnElement.innerHTML = '<i class="ti ti-check me-1 text-success"></i>Copied';
        btnElement.classList.add('border-success', 'text-success');
        setTimeout(function() {
            btnElement.innerHTML = originalHtml;
            btnElement.classList.remove('border-success', 'text-success');
        }, 2000);
    }
}
</script>
@endsection
