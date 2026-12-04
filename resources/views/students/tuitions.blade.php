@extends('students.layout')

@section('content')
<style>
/* ========================================================
   STUDENT TUITIONS - CLEAN LIST VIEW & PASTEL DESIGN SYSTEM
   ======================================================== */
.tuitions-page-area {
    color: #334155;
}

/* Pastel KPI Stat Cards */
.tuition-stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 0.95rem 1.15rem;
    height: 100%;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
}
.tuition-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
}
.tuition-stat-sky { background: #f8fbff; border: 1px solid #e0f2fe; }
.tuition-stat-mint { background: #f7fdf9; border: 1px solid #dcfce7; }
.tuition-stat-amber { background: #fffdf5; border: 1px solid #fef3c7; }
.tuition-stat-lavender { background: #faf8ff; border: 1px solid #ede9fe; }

.tuition-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

/* Main List Card */
.tuition-list-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 16px;
    overflow: visible;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
}
.tuition-list-toolbar {
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7;
    border-radius: 15px 15px 0 0;
    padding: 0.85rem 1.25rem 0;
}

/* List Table */
.tuition-list-table {
    width: 100%;
    margin-bottom: 0;
}
.tuition-list-table thead tr {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}
.tuition-list-table thead th {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    padding: 0.85rem 1rem;
    border: none;
    white-space: nowrap;
}
.tuition-list-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: #334155;
}
.tuition-list-table tbody tr:last-child td {
    border-bottom: none;
}
.tuition-list-table tbody tr:last-child td:first-child {
    border-bottom-left-radius: 15px;
}
.tuition-list-table tbody tr:last-child td:last-child {
    border-bottom-right-radius: 15px;
}
.tuition-list-table tbody tr {
    transition: background-color 0.15s ease;
}
.tuition-list-table tbody tr:hover {
    background-color: #f8fbff;
}

/* Soft Badges & Chips */
.tuition-badge {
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
.tuition-badge-sky { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
.tuition-badge-lavender { background: #ede9fe; color: #6d28d9; border: 1px solid #ddd6fe; }
.tuition-badge-mint { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.tuition-badge-amber { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
.tuition-badge-rose { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
.tuition-badge-slate { background: #f1f5f9; color: #475467; border: 1px solid #e2e8f0; }

.tuition-subject-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.tuition-code-chip {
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
.tuition-join-btn {
    background: #16a34a;
    border-color: #16a34a;
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 0.42rem 0.85rem;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
    transition: all 0.2s ease;
}
.tuition-join-btn:hover {
    background: #15803d;
    border-color: #15803d;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(22, 163, 74, 0.2);
}
</style>

<div class="content tuitions-page-area p-3 p-md-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('student.dashboard') }}" class="btn btn-sm btn-light border text-muted py-0.5 px-2">
                    <i class="ti ti-arrow-left me-1"></i> Dashboard
                </a>
                @if($studentDetail && $studentDetail->enrollment_number)
                    <span class="tuition-badge tuition-badge-sky font-monospace">
                        {{ $studentDetail->enrollment_number }}
                    </span>
                @endif
            </div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="ti ti-school me-2 text-primary fs-24"></i>My Tuitions & Google Meet Classrooms
            </h4>
            <p class="text-muted fs-13 mb-0">Complete list of your enrolled batches, 1-on-1 mentorships, assigned tutors, and live classroom links</p>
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
            <div class="tuition-stat-card tuition-stat-sky d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Total Classrooms</span>
                    <h3 class="fw-bold mb-0 text-dark mt-1">{{ $counts['total'] }}</h3>
                </div>
                <div class="tuition-stat-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="ti ti-video"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tuition-stat-card tuition-stat-mint d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Real Active Links</span>
                    <h3 class="fw-bold mb-0 text-success mt-1">{{ $counts['real'] ?? 0 }}</h3>
                </div>
                <div class="tuition-stat-icon" style="background: #dcfce7; color: #16a34a;">
                    <i class="ti ti-circle-check"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tuition-stat-card tuition-stat-amber d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Pending Generation</span>
                    <h3 class="fw-bold mb-0 text-warning mt-1">{{ $counts['pending'] ?? 0 }}</h3>
                </div>
                <div class="tuition-stat-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="ti ti-clock-pause"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tuition-stat-card tuition-stat-lavender d-flex align-items-center justify-content-between">
                <div>
                    <span class="fs-11 text-muted fw-bold text-uppercase" style="letter-spacing: 0.04em;">Batches & 1-on-1</span>
                    <h4 class="fw-bold mb-0 text-dark mt-1 fs-16">
                        {{ $counts['batch'] }} <span class="fs-12 fw-normal text-muted">Batch</span> / {{ $counts['one_to_one'] }} <span class="fs-12 fw-normal text-muted">1-on-1</span>
                    </h4>
                </div>
                <div class="tuition-stat-icon" style="background: #ede9fe; color: #7c3aed;">
                    <i class="ti ti-school"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main List View Card -->
    <div class="tuition-list-card">
        <div class="tuition-list-toolbar d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Tabs -->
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
            <div class="pb-2 d-flex align-items-center gap-2">
                <span class="tuition-badge tuition-badge-slate d-none d-sm-inline-flex">
                    {{ $tuitions->count() }} Listed
                </span>
                <form action="{{ route('student.tuitions') }}" method="GET" class="d-flex align-items-center">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="input-group input-group-sm" style="width: 260px;">
                        <span class="input-group-text bg-white border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search subject, batch, or tutor..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('student.tuitions', ['type' => $type]) }}" class="btn btn-outline-secondary border-start-0" title="Clear search">
                                <i class="ti ti-x fs-12"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="p-0">
            @if($tuitions->isEmpty())
                <div class="text-center py-5 text-muted px-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 54px; height: 54px; background: #f1f5f9; color: #64748b;">
                        <i class="ti ti-video-off fs-26"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">No Tuitions Found</h6>
                    <p class="fs-12 mb-0">No enrolled tuitions or meeting classrooms match the selected filters.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle tuition-list-table" id="tuitionsTable">
                        <thead>
                            <tr>
                                <th class="ps-4">Subject & Course</th>
                                <th>Mode / Batch</th>
                                <th>Assigned Faculty</th>
                                <th>Course Status</th>
                                <th>Classroom Link & Validity</th>
                                <th>Meet Status</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tuitions as $tuition)
                                @php
                                    $isBatch = !$tuition->is_individual;
                                    $batch = $tuition->assigned_batch;
                                    $faculty = $tuition->faculty ?? ($batch ? $batch->faculty : null);
                                    $facultyName = $faculty?->user?->name ?? 'Faculty Assigned';
                                    $tuitionStatus = strtolower($tuition->status ?? 'active');

                                    $effMeet = $tuition->effective_meet_link;
                                    $isReal = $effMeet && $effMeet->isReal();
                                    $isExpired = $effMeet ? $effMeet->isExpired() : false;
                                    $daysLeft = $effMeet ? $effMeet->daysRemaining() : 0;

                                    $cleanCode = null;
                                    if ($effMeet) {
                                        $cleanCode = $effMeet->meet_code;
                                        if (!$cleanCode && $effMeet->meet_link) {
                                            $parts = explode('/', rtrim($effMeet->meet_link, '/'));
                                            $cleanCode = end($parts);
                                        }
                                    }
                                @endphp

                                <tr>
                                    <!-- 1. Subject & Course -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="tuition-subject-icon" style="background: {{ $isBatch ? '#e0f2fe' : '#ede9fe' }}; color: {{ $isBatch ? '#0284c7' : '#7c3aed' }};">
                                                <i class="ti {{ $isBatch ? 'ti-school' : 'ti-user-check' }}"></i>
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                    <span class="fw-bold text-dark fs-135">{{ $tuition->subjects }}</span>
                                                    @if($tuition->extraHourAssignments()->where('status', 'active')->exists())
                                                        <span class="tuition-badge tuition-badge-lavender" style="font-size: 10px; padding: 1px 6px;" title="Active Extra Hours Assigned">
                                                            <i class="ti ti-clock-plus fs-10"></i> Extra Hours
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                    @if($tuition->curriculum)
                                                        <span class="tuition-badge tuition-badge-slate font-monospace" style="font-size: 10px; padding: 1px 6px;">
                                                            {{ $tuition->curriculum }}
                                                        </span>
                                                    @endif
                                                    @if($tuition->grade)
                                                        <span class="tuition-badge tuition-badge-slate" style="font-size: 10px; padding: 1px 6px;">
                                                            {{ $tuition->grade }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- 2. Mode / Batch -->
                                    <td>
                                        @if($isBatch && $batch)
                                            <span class="tuition-badge tuition-badge-sky mb-1">
                                                <i class="ti ti-users-group fs-11"></i> Batch Classroom
                                            </span>
                                            <div class="fw-semibold text-dark fs-12">{{ $batch->batch_name }}</div>
                                            <div class="text-muted fs-11">
                                                <span class="font-monospace">{{ $batch->batch_code }}</span>
                                                • {{ $batch->tuitionSubjects->count() }} student(s)
                                            </div>
                                        @else
                                            <span class="tuition-badge tuition-badge-lavender mb-1">
                                                <i class="ti ti-user fs-11"></i> 1-on-1 Mentorship
                                            </span>
                                            <div class="fw-semibold text-dark fs-12">{{ $studentDetail?->student_name ?? $user->name }}</div>
                                            <div class="text-muted font-monospace fs-11">
                                                {{ $studentDetail?->enrollment_number ?? 'Private Session' }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- 3. Assigned Faculty -->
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

                                    <!-- 4. Course Status -->
                                    <td>
                                        @if($tuitionStatus === 'completed')
                                            <span class="tuition-badge tuition-badge-slate">
                                                <i class="ti ti-certificate fs-11"></i> Completed
                                            </span>
                                        @elseif($tuitionStatus === 'dropped')
                                            <span class="tuition-badge tuition-badge-rose">
                                                <i class="ti ti-ban fs-11"></i> Dropped
                                            </span>
                                        @else
                                            <span class="tuition-badge tuition-badge-mint">
                                                <i class="ti ti-circle-filled fs-7"></i> Active
                                            </span>
                                        @endif
                                        @if($tuition->joined_date)
                                            <div class="text-muted fs-11 mt-1">
                                                Joined {{ \Carbon\Carbon::parse($tuition->joined_date)->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- 5. Classroom Link & Validity -->
                                    <td>
                                        @if($isReal)
                                            <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                                <span class="tuition-code-chip" title="Restricted Join Access">
                                                    <i class="ti ti-lock text-success fs-13"></i>
                                                    <span>{{ $cleanCode ?: 'Google Meet' }}</span>
                                                </span>
                                                <button type="button"
                                                        class="btn btn-sm btn-light border py-0.5 px-2 fs-11 fw-semibold text-secondary"
                                                        onclick="copyToClipboard('{{ route('meet.join', $effMeet->id) }}', this)"
                                                        title="Copy secure join link">
                                                    <i class="ti ti-copy me-1"></i>Copy
                                                </button>
                                            </div>
                                            <div class="text-muted fs-11">
                                                <i class="ti ti-calendar me-1"></i>
                                                {{ $effMeet->valid_from ? $effMeet->valid_from->format('d M Y') : 'Start' }} –
                                                <strong class="text-dark">{{ $effMeet->valid_until ? $effMeet->valid_until->format('d M Y') : 'Active' }}</strong>
                                                @if($effMeet->valid_until)
                                                    <span>({{ $daysLeft }}d left)</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">
                                                <i class="ti ti-clock-pause text-warning me-1"></i>Pending link setup by tutor
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 6. Meet Status -->
                                    <td>
                                        @if(!$isReal)
                                            <span class="tuition-badge tuition-badge-amber">
                                                <i class="ti ti-clock-pause fs-11"></i> Pending Link
                                            </span>
                                        @elseif($isExpired)
                                            <span class="tuition-badge tuition-badge-rose">
                                                <i class="ti ti-alert-circle fs-11"></i> Expired
                                            </span>
                                        @elseif($daysLeft <= 30)
                                            <span class="tuition-badge tuition-badge-amber">
                                                <i class="ti ti-clock fs-11"></i> {{ $daysLeft }}d left
                                            </span>
                                        @else
                                            <span class="tuition-badge tuition-badge-mint">
                                                <i class="ti ti-circle-filled fs-7"></i> Active Meet
                                            </span>
                                        @endif
                                    </td>

                                    <!-- 7. Action -->
                                    <td class="pe-4 text-end">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            @if($isReal)
                                                <a href="{{ route('meet.join', $effMeet->id) }}" target="_blank" rel="noopener noreferrer" class="btn tuition-join-btn">
                                                    <i class="ti ti-video fs-15"></i> Join Class
                                                </a>
                                            @else
                                                <a href="{{ route('student.schedule') }}" class="btn btn-sm btn-outline-primary fw-semibold py-1.5 px-2.5">
                                                    <i class="ti ti-calendar me-1"></i> Schedule
                                                </a>
                                            @endif

                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border py-1.5 px-2"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        data-bs-popper-config='{"strategy":"fixed","modifiers":[{"name":"preventOverflow","options":{"boundary":"viewport"}},{"name":"flip","options":{"boundary":"viewport"}},{"name":"offset","options":{"offset":[0,4]}}]}'
                                                        aria-expanded="false"
                                                        title="Class Options">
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
                                                    @if($isReal)
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item py-1.5" type="button" onclick="copyToClipboard('{{ $effMeet->meet_link }}', this)">
                                                                <i class="ti ti-copy me-1.5 text-secondary"></i> Copy Classroom Link
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
    btnElement.innerHTML = '<i class="ti ti-check text-success me-1"></i>Copied!';
    btnElement.classList.add('border-success', 'text-success');
    setTimeout(function() {
        btnElement.innerHTML = original;
        btnElement.classList.remove('border-success', 'text-success');
    }, 1800);
}
</script>
@endsection
