@extends('admin.layout')

@section('content')
<div class="content">
@php
    $commonHours = $commonHours ?? \App\Models\Batch::getCommonHours();
    $slotsMap = $schedulesData['map'] ?? [];
    $overlapMap = $overlapMap ?? ($schedulesData['overlap_map'] ?? []);

    // Also include any extra slots that exist in the scheduled items but aren't in commonHours
    $scheduledSlots = collect($schedulesData['list'] ?? [])->pluck('time_slot')->unique()->toArray();
    foreach ($scheduledSlots as $sSlot) {
        if (!empty($sSlot) && !in_array($sSlot, $commonHours)) {
            $commonHours[] = $sSlot;
        }
    }
    // Sort slots chronologically
    usort($commonHours, function($a, $b) {
        $pA = \App\Models\Batch::parseSlotTimes($a);
        $pB = \App\Models\Batch::parseSlotTimes($b);
        return ($pA['start_minutes'] ?? 0) <=> ($pB['start_minutes'] ?? 0);
    });
@endphp

    <!-- Page Header & Breadcrumbs -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.show', $faculty->id) }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back to Staff Profile">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="ti ti-calendar-time me-1 text-primary"></i> Staff Timing & Weekly Class Schedule: 
                    <span class="text-primary">{{ $faculty->user->name ?? 'Staff' }}</span>
                    <span class="badge bg-soft-primary text-primary fs-12 border border-primary border-opacity-25">{{ $faculty->faculty_code }}</span>
                </h4>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.show', $faculty->id) }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-id me-1 fs-18"></i> Staff Profile
            </a>
            <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-outline-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-users me-1 fs-18"></i> View Students
            </a>
            <a href="{{ route('admin.faculty.edit', $faculty->id) }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-edit me-1 fs-18"></i> Edit Staff
            </a>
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

    <!-- Staff Summary Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-4 col-md-6 border-end-lg">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-xl bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-22" style="width: 58px; height: 58px; min-width: 58px;">
                            {{ strtoupper(substr($faculty->user->name ?? 'F', 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $faculty->user->name ?? 'N/A' }}</h5>
                            <span class="text-primary fw-semibold fs-12">{{ $faculty->faculty_code }}</span>
                            <span class="text-muted fs-12 ms-1">&bull; {{ $faculty->qualification ?? 'Tutor' }}</span>
                            <div class="text-muted fs-11 mt-1">
                                <i class="ti ti-mail me-1"></i>{{ $faculty->user->email ?? 'N/A' }} &bull; <i class="ti ti-phone ms-1 me-1"></i>{{ $faculty->phone ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Assigned Academics</small>
                    <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                        @php
                            $cList = is_array($faculty->curriculums) ? $faculty->curriculums : ($faculty->curriculum ? explode(',', $faculty->curriculum) : []);
                        @endphp
                        @foreach($cList as $c)
                            <span class="badge bg-light text-dark border fs-11">{{ trim($c) }}</span>
                        @endforeach
                    </div>
                    <div class="text-muted fs-12">
                        <strong>Subjects:</strong> {{ is_array($faculty->subjects) ? implode(', ', $faculty->subjects) : ($faculty->subjects ?? 'All') }}
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Weekly Workload Overview</small>
                    <div class="row g-2 text-center">
                        <div class="col">
                            <div class="p-2 bg-light rounded border">
                                <div class="fs-16 fw-bold text-dark">{{ $totalTeachingHours }}</div>
                                <small class="text-muted fs-10 text-uppercase fw-semibold">Teaching</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 bg-light-subtle rounded border border-danger-subtle">
                                <div class="fs-16 fw-bold text-danger">{{ $batchTeachingHours }}</div>
                                <small class="text-danger fs-10 text-uppercase fw-semibold">Batch</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 bg-light-subtle rounded border border-warning-subtle">
                                <div class="fs-16 fw-bold text-warning">{{ $oneToOneTeachingHours }}</div>
                                <small class="text-warning fs-10 text-uppercase fw-semibold">1-on-1</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 bg-light-subtle rounded border border-info-subtle">
                                <div class="fs-16 fw-bold text-info">{{ $demoTeachingHours ?? 0 }}</div>
                                <small class="text-info fs-10 text-uppercase fw-semibold">Demo</small>
                            </div>
                        </div>
                        <div class="col">
                            <div class="p-2 bg-light-subtle rounded border border-success-subtle">
                                <div class="fs-16 fw-bold text-success" id="stat_available_hours">{{ $totalAvailableHours ?? count($availableSlots ?? []) }}</div>
                                <small class="text-success fs-10 text-uppercase fw-semibold">Available</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar View Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center">
                    <i class="ti ti-calendar me-2 text-primary fs-18"></i> Master Weekly Schedule (Monday &ndash; Sunday)
                </h5>
                <small class="text-muted fs-12">Weekly breakdown of all allotted classes and tutor availability for tuition matching.</small>
            </div>

            <!-- Legend & Single Edit Button -->
            <div class="d-flex align-items-center gap-3 fs-12 flex-wrap">
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-secondary fw-semibold">Batch Class</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-secondary fw-semibold">1-on-1 Tuition</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-info p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-info-emphasis fw-semibold">Demo Class</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-danger fw-semibold">Overlap Conflict</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                    <span class="text-success fw-semibold">Available</span>
                </span>
                <span class="d-inline-flex align-items-center">
                    <span class="badge bg-secondary p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px; opacity: 0.6;"></span>
                    <span class="text-muted">Unavailable</span>
                </span>

                <!-- Single Edit Action Group -->
                <div class="d-flex align-items-center ms-md-2" id="availabilityActionsWrap">
                    <button type="button" class="btn btn-sm btn-primary fw-semibold d-inline-flex align-items-center px-3 py-1.5" id="btnEditAvailability" style="gap: 6px;">
                        <i class="ti ti-edit fs-15"></i> Edit Availability
                    </button>
                    <div id="editModeButtonGroup" class="d-none align-items-center" style="gap: 8px;">
                        <button type="button" class="btn btn-sm btn-success fw-semibold d-inline-flex align-items-center px-3 py-1.5 me-2" id="btnSaveAvailability" style="gap: 6px;">
                            <i class="ti ti-check fs-15"></i> Save Changes
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold d-inline-flex align-items-center px-2.5 py-1.5" id="btnCancelEditMode" style="gap: 5px;">
                            <i class="ti ti-x fs-14"></i> Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-3">
            <!-- Edit Mode Banner Notice (visible only when editing) -->
            <div id="editModeBanner" class="alert alert-info py-2.5 px-3 mb-3 border border-info-subtle d-none d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-xs">
                <div class="d-flex align-items-center gap-2 fs-13">
                    <i class="ti ti-info-circle fs-20 text-info"></i>
                    <span><strong>Edit Mode Active:</strong> Click any cell to toggle between <span class="badge bg-light text-secondary border">Unavailable</span> and <span class="badge bg-success text-white">Available</span>. Overlapping and occupied slots are locked. When done, click <strong>Save Changes</strong> above.</span>
                </div>
                <div class="d-flex align-items-center gap-2" style="gap: 8px;">
                    <button type="button" class="btn btn-xs btn-outline-success py-1 px-2.5 fs-11 me-2" id="btnSelectAllFree">
                        <i class="ti ti-check-all me-1"></i> Mark All Available
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2.5 fs-11" id="btnClearAllSlots">
                        <i class="ti ti-trash me-1"></i> Reset All to Unavailable
                    </button>
                </div>
            </div>

            <div class="table-responsive schedule-calendar-scroll border rounded-3" style="max-height: 760px; overflow-y: auto; overflow-x: auto;">
                <table class="table table-bordered align-middle mb-0 text-center fs-12 schedule-master-table" id="scheduleMasterTable">
                    <thead class="table-light sticky-top z-3">
                        <tr>
                            <th style="width: 130px;" class="py-2.5 text-secondary">Hour Slot</th>
                            @foreach($days as $dayName)
                                <th class="py-2.5 fw-bold text-dark" style="min-width: 140px;">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commonHours as $slot)
                            <tr>
                                <td class="fw-bold text-secondary bg-light py-2 text-nowrap">
                                    <i class="ti ti-clock me-1 text-muted fs-11"></i>{{ $slot }}
                                </td>
                                @foreach($days as $dayName)
                                    @php
                                        $cellKey = "{$dayName}_{$slot}";
                                        $item = $slotsMap[$cellKey] ?? null;
                                        $overlapInfo = $overlapMap[$cellKey] ?? null;
                                        $isAvailable = in_array($cellKey, $availableSlots ?? []);
                                    @endphp
                                    <td class="p-1.5">
                                        @if($item)
                                            @if($item['type'] === 'batch')
                                                <div class="schedule-block bg-danger-subtle border border-danger-subtle text-danger rounded-3 p-2 text-start shadow-none">
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span class="badge bg-danger text-white fs-10 px-1.5 py-0.5">
                                                             <i class="ti ti-users me-0.5"></i> Batch
                                                        </span>
                                                        <span class="fs-10 fw-bold text-danger">{{ $item['students'] ?? '' }}</span>
                                                    </div>
                                                    <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['title'] }}">
                                                        {{ $item['code'] }}
                                                    </div>
                                                    <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                        {{ $item['subject'] }} ({{ $item['grade'] }})
                                                    </div>
                                                    <a href="{{ route('admin.batches.show', $item['batch_id']) }}" class="fs-10 text-primary fw-semibold text-decoration-none mt-1 d-inline-block">
                                                        View Batch &rarr;
                                                    </a>
                                                </div>
                                            @elseif($item['type'] === 'one_to_one')
                                                <div class="schedule-block bg-warning-subtle border border-warning-subtle text-warning-emphasis rounded-3 p-2 text-start shadow-none">
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span class="badge bg-warning text-dark fs-10 px-1.5 py-0.5">
                                                            <i class="ti ti-user me-0.5"></i> 1-on-1
                                                        </span>
                                                    </div>
                                                    <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['student_name'] }}">
                                                        {{ $item['student_name'] }}
                                                    </div>
                                                    <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                        {{ $item['subject'] }} ({{ $item['grade'] }})
                                                    </div>
                                                    @if(!empty($item['enrollment_number']))
                                                        <span class="fs-10 text-muted d-block mt-0.5">ID: #{{ $item['enrollment_number'] }}</span>
                                                    @endif
                                                </div>
                                            @elseif($item['type'] === 'demo_class')
                                                <div class="schedule-block bg-info-subtle border border-info-subtle text-info-emphasis rounded-3 p-2 text-start shadow-none" style="border-left: 3px solid #0284c7 !important;">
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span class="badge bg-info text-white fs-10 px-1.5 py-0.5">
                                                            <i class="ti ti-presentation me-0.5"></i> Demo
                                                        </span>
                                                        @if(!empty($item['demo_date']))
                                                            <span class="fs-10 fw-semibold text-muted">{{ $item['demo_date'] }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['student_name'] }}">
                                                        {{ $item['student_name'] }}
                                                    </div>
                                                    <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                        {{ $item['subject'] }} ({{ $item['grade'] ?? 'Demo' }})
                                                    </div>
                                                    @if(!empty($item['enquiry_id']))
                                                        <a href="{{ route('admin.enquiry.show', $item['enquiry_id']) }}" class="fs-10 text-primary fw-semibold text-decoration-none mt-1 d-inline-block">
                                                            Enquiry &rarr;
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        @elseif($overlapInfo)
                                            <div class="schedule-slot-status schedule-overlap-block rounded-2 py-2 px-1 text-center" 
                                                 id="slot_card_{{ md5($cellKey) }}"
                                                 data-slot-key="{{ $cellKey }}" 
                                                 data-day="{{ $dayName }}" 
                                                 data-slot="{{ $slot }}" 
                                                 data-status="overlap"
                                                 title="{{ $overlapInfo['message'] ?? 'Time Overlap Conflict' }}">
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold fs-10 px-2 py-0.5 d-inline-flex align-items-center mb-1">
                                                    <i class="ti ti-alert-triangle me-1 fs-11"></i> Overlap Conflict
                                                </span>
                                                <div class="fs-10 text-danger-emphasis text-truncate fw-semibold" style="max-width: 130px; margin: 0 auto;" title="{{ $overlapInfo['conflicting_with']['title'] ?? '' }} ({{ $overlapInfo['conflicting_with']['time_slot'] ?? '' }})">
                                                    {{ $overlapInfo['conflicting_with']['title'] ?? 'Class' }}
                                                </div>
                                                <span class="fs-9 text-muted d-block mt-0.5">({{ $overlapInfo['conflicting_with']['time_slot'] ?? '' }})</span>
                                            </div>
                                        @else
                                            @if($isAvailable)
                                                <div class="schedule-slot-status schedule-available-block rounded-2 py-2 px-1 text-center" 
                                                     id="slot_card_{{ md5($cellKey) }}"
                                                     data-slot-key="{{ $cellKey }}" 
                                                     data-day="{{ $dayName }}" 
                                                     data-slot="{{ $slot }}" 
                                                     data-status="available">
                                                    <span class="badge bg-success text-white fw-semibold fs-11 px-2.5 py-1 slot-status-badge d-inline-flex align-items-center">
                                                        <i class="ti ti-check me-1 fs-12"></i> Available
                                                    </span>
                                                </div>
                                            @else
                                                <div class="schedule-slot-status schedule-unavailable-block rounded-2 py-2 px-1 text-center" 
                                                     id="slot_card_{{ md5($cellKey) }}"
                                                     data-slot-key="{{ $cellKey }}" 
                                                     data-day="{{ $dayName }}" 
                                                     data-slot="{{ $slot }}" 
                                                     data-status="unavailable">
                                                    <span class="text-secondary opacity-75 fs-11 fw-normal slot-status-badge d-inline-flex align-items-center">
                                                        <i class="ti ti-ban me-1 opacity-50"></i> Unavailable
                                                    </span>
                                                </div>
                                            @endif
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @php
        $activeTab = request()->has('demos_page') ? 'demos' : (request()->has('tuitions_page') ? 'tuitions' : 'batches');
    @endphp

    <!-- Detailed Listings Section (Tabs) -->
    <div class="card border-0 shadow-sm" id="detailedListingsCard">
        <div class="card-header bg-white py-3 border-bottom">
            <ul class="nav nav-tabs card-header-tabs" id="scheduleDetailTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'batches' ? 'active' : '' }} fw-bold d-flex align-items-center gap-1.5" id="batches-tab" data-bs-toggle="tab" data-bs-target="#batches-pane" type="button" role="tab">
                        <i class="ti ti-users text-danger fs-16"></i> Assigned Batches ({{ $batchesList->total() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'tuitions' ? 'active' : '' }} fw-bold d-flex align-items-center gap-1.5" id="tuitions-tab" data-bs-toggle="tab" data-bs-target="#tuitions-pane" type="button" role="tab">
                        <i class="ti ti-user text-warning fs-16"></i> 1-on-1 Tuition Students ({{ $individualTuitions->total() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'demos' ? 'active' : '' }} fw-bold d-flex align-items-center gap-1.5" id="demos-tab" data-bs-toggle="tab" data-bs-target="#demos-pane" type="button" role="tab">
                        <i class="ti ti-presentation text-info fs-16"></i> Demo Classes ({{ $demoClassesList->total() }})
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="scheduleDetailTabContent">
                <!-- Batches Pane -->
                <div class="tab-pane fade {{ $activeTab === 'batches' ? 'show active' : '' }}" id="batches-pane" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Batch Code & Name</th>
                                    <th>Curriculum & Grade</th>
                                    <th>Subject</th>
                                    <th>Schedule / Timings</th>
                                    <th>Enrolled Students</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batchesList as $b)
                                    @php
                                        $enrolled = $b->tuitionSubjects->count();
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <span class="badge bg-light text-primary border fw-bold fs-12 mb-1">{{ $b->batch_code }}</span>
                                            <div class="fw-bold text-dark fs-14">{{ $b->batch_name }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border me-1">{{ $b->curriculum }}</span>
                                            <span class="badge bg-light text-primary border">{{ $b->grade }}</span>
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $b->subject }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border fs-12 py-1 px-2">
                                                <i class="ti ti-clock me-1 text-primary"></i>{{ $b->formatted_schedule }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $enrolled >= $b->max_students ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} border fs-12">
                                                {{ $enrolled }} / {{ $b->max_students }} Enrolled
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('admin.batches.show', $b->id) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2.5 fs-12">
                                                <i class="ti ti-eye me-1"></i> View Batch
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="ti ti-users-off fs-24 d-block mb-1 text-secondary"></i>
                                            No active batches assigned to this staff.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Batches Pagination Footer -->
                    @if ($batchesList->hasPages() || $batchesList->total() > 0)
                        <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
                            <div class="text-muted fs-13">
                                Showing <span class="fw-semibold text-dark">{{ $batchesList->firstItem() ?? 0 }}</span> to 
                                <span class="fw-semibold text-dark">{{ $batchesList->lastItem() ?? 0 }}</span> of 
                                <span class="fw-semibold text-dark">{{ $batchesList->total() }}</span> batches
                            </div>
                            <div>
                                {{ $batchesList->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 1-on-1 Tuitions Pane -->
                <div class="tab-pane fade {{ $activeTab === 'tuitions' ? 'show active' : '' }}" id="tuitions-pane" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Student Name</th>
                                    <th>Enrollment #</th>
                                    <th>Curriculum & Grade</th>
                                    <th>Subject</th>
                                    <th>Class Schedule</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($individualTuitions as $t)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-dark fs-14">{{ $t->studentDetail->student_name ?? 'Student' }}</div>
                                            <small class="text-muted fs-11">{{ $t->studentDetail->phone_number ?? '' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-primary border fw-bold fs-12">
                                                {{ $t->studentDetail->enrollment_number ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border me-1">{{ $t->curriculum }}</span>
                                            <span class="badge bg-light text-primary border">{{ $t->grade }}</span>
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $t->subjects }}</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-12 py-1 px-2">
                                                <i class="ti ti-clock me-1"></i>{{ $t->formatted_schedule }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            @if($t->studentDetail)
                                                <a href="{{ route('admin.students.show', $t->studentDetail->id) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2.5 fs-12">
                                                    <i class="ti ti-eye me-1"></i> Student Details
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="ti ti-user-off fs-24 d-block mb-1 text-secondary"></i>
                                            No active 1-on-1 tuition students assigned to this staff.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- 1-on-1 Tuitions Pagination Footer -->
                    @if ($individualTuitions->hasPages() || $individualTuitions->total() > 0)
                        <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
                            <div class="text-muted fs-13">
                                Showing <span class="fw-semibold text-dark">{{ $individualTuitions->firstItem() ?? 0 }}</span> to 
                                <span class="fw-semibold text-dark">{{ $individualTuitions->lastItem() ?? 0 }}</span> of 
                                <span class="fw-semibold text-dark">{{ $individualTuitions->total() }}</span> tuition students
                            </div>
                            <div>
                                {{ $individualTuitions->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Scheduled Demo Classes Pane -->
                <div class="tab-pane fade {{ $activeTab === 'demos' ? 'show active' : '' }}" id="demos-pane" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Student Name</th>
                                    <th>Enquiry Code</th>
                                    <th>Curriculum & Grade</th>
                                    <th>Subject</th>
                                    <th>Scheduled Date & Time</th>
                                    <th>Google Meet Link</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($demoClassesList as $d)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-dark fs-14">
                                                {{ $d->enquiry?->student_name ?: ($d->enquiry?->parent_name ?: 'Demo Student') }}
                                            </div>
                                            <small class="text-muted fs-11">{{ $d->enquiry?->whatsapp_number ?? ($d->enquiry?->phone ?? '') }}</small>
                                        </td>
                                        <td>
                                            @if($d->enquiry?->enquiry_code)
                                                <span class="badge bg-light text-primary border fw-bold fs-12">
                                                    {{ $d->enquiry->enquiry_code }}
                                                </span>
                                            @else
                                                <span class="text-muted fs-12">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border me-1">{{ $d->curriculum ?: ($d->enquiry?->curriculum ?? '-') }}</span>
                                            <span class="badge bg-light text-primary border">{{ $d->grade ?: ($d->enquiry?->grade ?? '-') }}</span>
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $d->subject }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                <i class="ti ti-calendar me-1 text-info"></i>{{ $d->formatted_date }}
                                            </div>
                                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle fs-12 py-0.5 px-2 mt-1">
                                                <i class="ti ti-clock me-1"></i>{{ $d->time_slot }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(!empty($d->meet_link) && $d->meet_link !== 'https://meet.google.com')
                                                <div class="d-flex align-items-center gap-1.5">
                                                    <a href="{{ $d->meet_link }}" target="_blank" class="btn btn-xs btn-outline-success d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                        <i class="ti ti-video me-1"></i> Join Meet
                                                    </a>
                                                    <button type="button" class="btn btn-xs btn-light border py-1 px-1.5" onclick="navigator.clipboard.writeText('{{ $d->meet_link }}'); alert('Google Meet link copied to clipboard!');" title="Copy Link">
                                                        <i class="ti ti-copy fs-11"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted fs-10 text-truncate d-block mt-0.5" style="max-width: 150px;">{{ $d->meet_code ?? $d->meet_link }}</small>
                                            @else
                                                <span class="text-muted fs-12">No Meet link</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($d->status === 'scheduled')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 px-2 py-1">Scheduled</span>
                                            @elseif($d->status === 'completed')
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 px-2 py-1">Completed</span>
                                            @elseif($d->status === 'cancelled')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11 px-2 py-1">Cancelled</span>
                                            @else
                                                <span class="badge bg-light text-dark border fs-11 px-2 py-1">{{ ucfirst($d->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            @if($d->enquiry)
                                                <a href="{{ route('admin.enquiry.show', $d->enquiry->id) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2.5 fs-12">
                                                    <i class="ti ti-eye me-1"></i> View Enquiry
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="ti ti-presentation-off fs-24 d-block mb-1 text-secondary"></i>
                                            No demo classes scheduled for this staff.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Demo Classes Pagination Footer -->
                    @if ($demoClassesList->hasPages() || $demoClassesList->total() > 0)
                        <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
                            <div class="text-muted fs-13">
                                Showing <span class="fw-semibold text-dark">{{ $demoClassesList->firstItem() ?? 0 }}</span> to 
                                <span class="fw-semibold text-dark">{{ $demoClassesList->lastItem() ?? 0 }}</span> of 
                                <span class="fw-semibold text-dark">{{ $demoClassesList->total() }}</span> demo classes
                            </div>
                            <div>
                                {{ $demoClassesList->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // If user navigated with pagination, smoothly scroll down to the listings table
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('batches_page') || urlParams.has('tuitions_page') || urlParams.has('demos_page')) {
        const target = document.getElementById('detailedListingsCard');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '{{ csrf_token() }}';
    const bulkUrl   = '{{ route("admin.faculty.availability.bulk", $faculty->id) }}';
    const statAvailableHours = document.getElementById('stat_available_hours');
    const table = document.getElementById('scheduleMasterTable');

    const btnEditAvailability   = document.getElementById('btnEditAvailability');
    const editModeButtonGroup  = document.getElementById('editModeButtonGroup');
    const btnSaveAvailability   = document.getElementById('btnSaveAvailability');
    const btnCancelEditMode     = document.getElementById('btnCancelEditMode');
    const editModeBanner        = document.getElementById('editModeBanner');
    const btnSelectAllFree      = document.getElementById('btnSelectAllFree');
    const btnClearAllSlots      = document.getElementById('btnClearAllSlots');

    let isEditMode = false;
    let initialAvailableSlots = new Set();

    // Toast Notification helper
    function showToast(message, type = 'success') {
        let container = document.getElementById('scheduleToastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'scheduleToastContainer';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '99999';
            document.body.appendChild(container);
        }

        const toastId = 'toast_' + Date.now();
        const icon = type === 'success' ? 'ti-circle-check text-success' : (type === 'info' ? 'ti-info-circle text-primary' : 'ti-alert-circle text-danger');
        const bgBorder = type === 'success' ? 'border-success-subtle' : (type === 'info' ? 'border-primary-subtle' : 'border-danger-subtle');

        const toastEl = document.createElement('div');
        toastEl.id = toastId;
        toastEl.className = `toast align-items-center bg-white border ${bgBorder} shadow-lg show mb-2`;
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');
        toastEl.innerHTML = `
            <div class="d-flex align-items-center p-2.5">
                <i class="ti ${icon} fs-20 me-2"></i>
                <div class="toast-body p-0 fs-13 text-dark fw-medium flex-grow-1">${message}</div>
                <button type="button" class="btn-close ms-2 me-1" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        container.appendChild(toastEl);
        const bsToast = new bootstrap.Toast(toastEl, { delay: 3500 });
        bsToast.show();

        toastEl.addEventListener('hidden.bs.toast', () => {
            toastEl.remove();
        });
    }

    function renderCellAvailable(card) {
        card.setAttribute('data-status', 'available');
        card.className = 'schedule-slot-status schedule-available-block rounded-2 py-2 px-1 text-center';
        card.innerHTML = `
            <span class="badge bg-success text-white fw-semibold fs-11 px-2.5 py-1 slot-status-badge d-inline-flex align-items-center">
                <i class="ti ti-check me-1 fs-12"></i> Available
            </span>
        `;
    }

    function renderCellUnavailable(card) {
        card.setAttribute('data-status', 'unavailable');
        card.className = 'schedule-slot-status schedule-unavailable-block rounded-2 py-2 px-1 text-center';
        card.innerHTML = `
            <span class="text-secondary opacity-75 fs-11 fw-normal slot-status-badge d-inline-flex align-items-center">
                <i class="ti ti-ban me-1 opacity-50"></i> Unavailable
            </span>
        `;
    }

    function updateLiveCount() {
        const count = document.querySelectorAll('.schedule-slot-status[data-status="available"]').length;
        if (statAvailableHours) {
            statAvailableHours.textContent = count;
        }
    }

    function setEditMode(enable) {
        isEditMode = enable;

        if (enable) {
            // Snapshot current state
            initialAvailableSlots.clear();
            document.querySelectorAll('.schedule-slot-status[data-status="available"]').forEach(c => {
                initialAvailableSlots.add(c.getAttribute('data-slot-key'));
            });

            btnEditAvailability.classList.add('d-none');
            editModeButtonGroup.classList.remove('d-none');
            editModeButtonGroup.classList.add('d-flex');
            editModeBanner.classList.remove('d-none');
            table.classList.add('table-in-edit-mode');

            showToast('<strong>Edit Mode is now active.</strong> Click any slot to toggle between Available and Unavailable.', 'info');
        } else {
            btnEditAvailability.classList.remove('d-none');
            editModeButtonGroup.classList.add('d-none');
            editModeButtonGroup.classList.remove('d-flex');
            editModeBanner.classList.add('d-none');
            table.classList.remove('table-in-edit-mode');
        }
    }

    // Enter Edit Mode
    if (btnEditAvailability) {
        btnEditAvailability.addEventListener('click', function () {
            setEditMode(true);
        });
    }

    // Cancel Edit Mode
    if (btnCancelEditMode) {
        btnCancelEditMode.addEventListener('click', function () {
            // Revert to snapshot
            document.querySelectorAll('.schedule-slot-status').forEach(card => {
                const key = card.getAttribute('data-slot-key');
                if (initialAvailableSlots.has(key)) {
                    renderCellAvailable(card);
                } else {
                    renderCellUnavailable(card);
                }
            });
            updateLiveCount();
            setEditMode(false);
            showToast('Edit cancelled. Reverted all changes.', 'info');
        });
    }

    // Save Changes via Bulk API
    if (btnSaveAvailability) {
        btnSaveAvailability.addEventListener('click', function () {
            const selectedSlotKeys = [];
            document.querySelectorAll('.schedule-slot-status[data-status="available"]').forEach(c => {
                selectedSlotKeys.push(c.getAttribute('data-slot-key'));
            });

            const originalBtnHtml = btnSaveAvailability.innerHTML;
            btnSaveAvailability.disabled = true;
            btnCancelEditMode.disabled = true;
            btnSaveAvailability.innerHTML = '<i class="ti ti-loader-2 ti-spin fs-14 me-1"></i> Saving...';

            fetch(bulkUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    action: 'set_slots',
                    slots: selectedSlotKeys
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (statAvailableHours && data.total_available !== undefined) {
                        statAvailableHours.textContent = data.total_available;
                    }
                    setEditMode(false);
                    showToast('Faculty weekly availability schedule saved successfully!');
                } else {
                    showToast(data.message || 'Failed to save changes.', 'danger');
                }
            })
            .catch(err => {
                console.error('Error saving availability:', err);
                showToast('Network error while saving schedule availability.', 'danger');
            })
            .finally(() => {
                btnSaveAvailability.disabled = false;
                btnCancelEditMode.disabled = false;
                btnSaveAvailability.innerHTML = originalBtnHtml;
            });
        });
    }

    // Click handler on table cells (only active during edit mode)
    if (table) {
        table.addEventListener('click', function (e) {
            if (!isEditMode) return;

            const card = e.target.closest('.schedule-slot-status');
            if (!card) return;

            const currentStatus = card.getAttribute('data-status');
            if (currentStatus === 'overlap') {
                showToast('This slot overlaps with an existing class schedule and cannot be modified.', 'warning');
                return;
            }

            if (currentStatus === 'available') {
                renderCellUnavailable(card);
            } else {
                renderCellAvailable(card);
            }

            updateLiveCount();
        });
    }

    // Helper buttons inside the edit mode banner
    if (btnSelectAllFree) {
        btnSelectAllFree.addEventListener('click', function () {
            document.querySelectorAll('.schedule-slot-status').forEach(card => {
                if (card.getAttribute('data-status') !== 'overlap') {
                    renderCellAvailable(card);
                }
            });
            updateLiveCount();
        });
    }

    if (btnClearAllSlots) {
        btnClearAllSlots.addEventListener('click', function () {
            document.querySelectorAll('.schedule-slot-status').forEach(card => {
                if (card.getAttribute('data-status') !== 'overlap') {
                    renderCellUnavailable(card);
                }
            });
            updateLiveCount();
        });
    }
});
</script>
<style>
/* Calendar styling & Sticky Hour Slot Column */
.table-responsive.schedule-calendar-scroll {
    position: relative;
    -webkit-overflow-scrolling: touch;
}
.table-responsive.schedule-calendar-scroll .schedule-master-table thead th {
    position: sticky;
    top: 0;
    z-index: 7;
    background-color: #f8f9fa !important;
}
.schedule-master-table th:first-child,
.schedule-master-table td:first-child {
    position: sticky !important;
    left: 0 !important;
    width: 130px !important;
    min-width: 130px !important;
    max-width: 130px !important;
    background-color: #f8fafc !important;
    z-index: 6 !important;
    box-shadow: 4px 0 8px -2px rgba(0, 0, 0, 0.08) !important;
    border-right: 2px solid #e2e8f0 !important;
}
.schedule-master-table thead th:first-child {
    z-index: 12 !important;
    top: 0 !important;
}

.schedule-master-table td {
    vertical-align: middle;
}
.schedule-block {
    transition: transform 0.15s ease-in-out;
}
.schedule-block:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.06);
}
.schedule-slot-status {
    transition: all 0.18s ease-in-out;
    user-select: none;
}
.schedule-available-block {
    background-color: #f0fdf4;
    border: 1px solid #86efac;
}
.schedule-unavailable-block {
    background-color: #f8fafc;
    border: 1px dashed #cbd5e1;
}
.schedule-overlap-block {
    background-color: #fff5f5;
    border: 1px dashed #fca5a5;
    cursor: not-allowed !important;
}
.table-in-edit-mode .schedule-overlap-block {
    cursor: not-allowed !important;
    opacity: 0.9;
}
.table-in-edit-mode .schedule-overlap-block:hover {
    transform: none !important;
    box-shadow: none !important;
}

/* Edit Mode styling: interactive tap-to-change */
.table-in-edit-mode .schedule-slot-status {
    cursor: pointer !important;
    position: relative;
    transition: transform 0.12s ease, box-shadow 0.12s ease, background-color 0.12s ease;
}
.table-in-edit-mode .schedule-slot-status:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}
.table-in-edit-mode .schedule-available-block:hover {
    border-color: #22c55e !important;
    box-shadow: 0 4px 10px rgba(34, 197, 94, 0.15);
}
.table-in-edit-mode .schedule-unavailable-block:hover {
    border-color: #94a3b8 !important;
    background-color: #f1f5f9 !important;
}

@keyframes tiSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.ti-spin {
    animation: tiSpin 1s linear infinite;
    display: inline-block;
}
</style>
@endsection
