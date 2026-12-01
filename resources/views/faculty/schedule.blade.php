@extends('faculty.layout')

@section('content')
<div class="content p-4">
@php
    $commonHours = $commonHours ?? \App\Models\Batch::getCommonHours();
    $slotsMap = $schedulesData['map'] ?? [];
    $overlapMap = $overlapMap ?? ($schedulesData['overlap_map'] ?? []);

    // Also include any hour slot that exists in the scheduled items but isn't in commonHours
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

    $activeView = request()->query('view', (request()->has('batches_page') || request()->has('tuitions_page')) ? 'list' : 'calendar');
@endphp

   

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Staff Summary & Workload Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-4 col-md-6 border-end-lg">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-xl bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center fw-bold fs-22" style="width: 58px; height: 58px; min-width: 58px; background-color: #d1fae5;">
                            {{ strtoupper(substr($faculty->user->name ?? 'F', 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $faculty->user->name ?? 'Faculty' }}</h5>
                            <span class="text-success fw-semibold fs-12">{{ $faculty->faculty_code }}</span>
                            <span class="text-muted fs-12 ms-1">&bull; {{ $faculty->qualification ?? 'Tutor' }}</span>
                            <div class="text-muted fs-11 mt-1">
                                <i class="ti ti-mail me-1"></i>{{ $faculty->user->email ?? 'N/A' }} &bull; <i class="ti ti-phone ms-1 me-1"></i>{{ $faculty->phone ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Teaching Subjects & Academics</small>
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
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Weekly Teaching Workload</small>
                    <div class="row g-2 text-center">
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <div class="fs-16 fw-bold text-dark">{{ $totalTeachingHours }}</div>
                                <small class="text-muted fs-10 text-uppercase fw-semibold">Teaching</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-danger-subtle">
                                <div class="fs-16 fw-bold text-danger">{{ $batchTeachingHours }}</div>
                                <small class="text-danger fs-10 text-uppercase fw-semibold">Batch</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-warning-subtle">
                                <div class="fs-16 fw-bold text-warning">{{ $oneToOneTeachingHours }}</div>
                                <small class="text-warning fs-10 text-uppercase fw-semibold">1-on-1</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-primary-subtle">
                                <div class="fs-16 fw-bold text-primary">{{ $totalOngoingClasses }}</div>
                                <small class="text-primary fs-10 text-uppercase fw-semibold">Classes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRIMARY VIEW TABS: CALENDAR & LIST -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <ul class="nav nav-pills custom-view-switcher p-1 bg-white rounded-3 shadow-sm border" id="scheduleViewModeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeView !== 'list' ? 'active' : '' }} d-inline-flex align-items-center gap-2 px-3.5 py-2 fw-semibold fs-13" id="calendar-tab-btn" data-bs-toggle="pill" data-bs-target="#calendar-view-pane" type="button" role="tab" aria-controls="calendar-view-pane" aria-selected="{{ $activeView !== 'list' ? 'true' : 'false' }}">
                    <i class="ti ti-calendar fs-17"></i> Calendar View
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $activeView === 'list' ? 'active' : '' }} d-inline-flex align-items-center gap-2 px-3.5 py-2 fw-semibold fs-13" id="list-tab-btn" data-bs-toggle="pill" data-bs-target="#list-view-pane" type="button" role="tab" aria-controls="list-view-pane" aria-selected="{{ $activeView === 'list' ? 'true' : 'false' }}">
                    <i class="ti ti-list-details fs-17"></i> List View
                    <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ $totalOngoingClasses }}</span>
                </button>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2 text-muted fs-12">
            <i class="ti ti-info-circle text-primary fs-16"></i>
            <span>Hover on any class in the calendar to view full student and classroom details.</span>
        </div>
    </div>

    <!-- TAB PANES CONTAINER -->
    <div class="tab-content" id="scheduleMainTabContent">
        <!-- ========================================== -->
        <!-- TAB 1: CALENDAR VIEW                       -->
        <!-- ========================================== -->
        <div class="tab-pane fade {{ $activeView !== 'list' ? 'show active' : '' }}" id="calendar-view-pane" role="tabpanel" aria-labelledby="calendar-tab-btn">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-calendar me-2 text-success fs-18"></i> Master Weekly Schedule (Monday &ndash; Sunday)
                        </h5>
                        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                            <small class="text-muted fs-12">Compact view of active classes. Hover over any class block to view comprehensive details.</small>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-11">
                                <i class="ti ti-world me-1"></i> Timezone: <strong>{{ $faculty->timezone ?? 'IST (GMT+5:30)' }}</strong>
                            </span>
                        </div>
                    </div>

                    <!-- Legend -->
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
                            <span class="badge bg-danger-subtle text-danger border border-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-danger fw-semibold">Overlap Conflict</span>
                        </span>
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-light border p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-muted">Free Time</span>
                        </span>
                    </div>
                </div>

                <div class="card-body p-3">

                    <div class="table-responsive schedule-calendar-scroll border rounded-3" style="max-height: 760px; overflow-y: auto; overflow-x: auto;">
                        <table class="table table-bordered align-middle mb-0 text-center fs-12 schedule-master-table" id="scheduleMasterTable">
                            <thead class="table-light sticky-top z-1">
                                <tr>
                                    <th style="width: 130px;" class="py-2.5 text-secondary">Hour Slot</th>
                                    @foreach($days as $dayName)
                                        <th class="py-2.5 fw-bold text-dark" style="min-width: 145px;">{{ $dayName }}</th>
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
                                            @endphp
                                            <td class="p-1.5 position-relative">
                                                @if($item)
                                                    @if($item['type'] === 'batch')
                                                        {{-- BASIC DETAILS ON CALENDAR --}}
                                                        <div class="schedule-block batch-card has-schedule-popover rounded-3 p-2 text-start shadow-none position-relative"
                                                             data-popover-id="popover_{{ md5($cellKey) }}"
                                                             tabindex="0">
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <span class="badge bg-danger text-white fs-10 px-1.5 py-0.5">
                                                                    <i class="ti ti-users me-0.5"></i> Batch
                                                                </span>
                                                                <span class="fs-10 text-muted fw-semibold">{{ $slot }}</span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['title'] }}">
                                                                {{ $item['code'] ?? $item['batch_name'] }}
                                                            </div>
                                                            <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                                {{ $item['subject'] }} ({{ $item['grade'] }})
                                                            </div>
                                                        </div>

                                                        {{-- HIDDEN RICH POPOVER CONTENT ("BALANCE DETAILS") --}}
                                                        <div id="popover_{{ md5($cellKey) }}" class="d-none">
                                                            <div class="popover-rich-body p-1" style="min-width: 270px; max-width: 320px;">
                                                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                                                    <span class="badge bg-danger text-white fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center">
                                                                        <i class="ti ti-users me-1"></i> Batch Class
                                                                    </span>
                                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 px-2 py-0.5">
                                                                        Ongoing
                                                                    </span>
                                                                </div>
                                                                <div class="fw-bold text-dark fs-14 mb-0.5">{{ $item['batch_name'] ?? $item['title'] }}</div>
                                                                <span class="badge bg-light text-primary border font-monospace fs-11 mb-2">{{ $item['code'] }}</span>

                                                                <div class="p-2 bg-light rounded-2 border mb-2 fs-12">
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted"><i class="ti ti-book me-1 text-primary"></i>Subject:</span>
                                                                        <span class="fw-semibold text-dark text-end">{{ $item['subject'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted"><i class="ti ti-certificate me-1 text-primary"></i>Curriculum:</span>
                                                                        <span class="fw-semibold text-dark">{{ $item['curriculum'] }} &bull; {{ $item['grade'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted"><i class="ti ti-clock me-1 text-primary"></i>Timing:</span>
                                                                        <span class="fw-bold text-dark">{{ $dayName }}, {{ $slot }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between">
                                                                        <span class="text-muted"><i class="ti ti-user-check me-1 text-primary"></i>Enrolled:</span>
                                                                        <span class="fw-bold text-danger">{{ $item['students'] ?? 'Active' }} Students</span>
                                                                    </div>
                                                                </div>

                                                                @if(!empty($item['student_names']) && count($item['student_names']) > 0)
                                                                    <div class="mb-2">
                                                                        <small class="text-muted fs-11 d-block fw-semibold mb-1 text-uppercase">Enrolled Students:</small>
                                                                        <div class="d-flex flex-wrap gap-1">
                                                                            @foreach(array_slice($item['student_names'], 0, 5) as $sName)
                                                                                <span class="badge bg-white text-dark border fs-10">{{ $sName }}</span>
                                                                            @endforeach
                                                                            @if(count($item['student_names']) > 5)
                                                                                <span class="badge bg-light text-secondary border fs-10">+{{ count($item['student_names']) - 5 }} more</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endif

                                                                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                    @if(!empty($item['meet_link']))
                                                                        <a href="{{ $item['meet_link'] }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                                        </a>
                                                                    @endif
                                                                    @if(!empty($item['batch_id']))
                                                                        <a href="{{ route('faculty.batches.show', $item['batch_id']) }}" class="btn btn-xs btn-primary d-inline-flex align-items-center py-1 px-2.5 fs-11 fw-semibold ms-auto">
                                                                            View Batch &rarr;
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                    @else
                                                        {{-- BASIC DETAILS ON CALENDAR FOR 1-ON-1 --}}
                                                        <div class="schedule-block tuition-card has-schedule-popover rounded-3 p-2 text-start shadow-none position-relative"
                                                             data-popover-id="popover_{{ md5($cellKey) }}"
                                                             tabindex="0">
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <span class="badge bg-warning text-dark fs-10 px-1.5 py-0.5">
                                                                    <i class="ti ti-user me-0.5"></i> 1-on-1
                                                                </span>
                                                                <span class="fs-10 text-muted fw-semibold">{{ $slot }}</span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['student_name'] }}">
                                                                {{ $item['student_name'] }}
                                                            </div>
                                                            <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                                {{ $item['subject'] }} ({{ $item['grade'] }})
                                                            </div>
                                                        </div>

                                                        {{-- HIDDEN RICH POPOVER CONTENT ("BALANCE DETAILS") --}}
                                                        <div id="popover_{{ md5($cellKey) }}" class="d-none">
                                                            <div class="popover-rich-body p-1" style="min-width: 270px; max-width: 320px;">
                                                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                                                    <span class="badge bg-warning text-dark fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center">
                                                                        <i class="ti ti-user me-1"></i> 1-on-1 Mentorship
                                                                    </span>
                                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 px-2 py-0.5">
                                                                        Ongoing
                                                                    </span>
                                                                </div>
                                                                <div class="fw-bold text-dark fs-14 mb-0.5">{{ $item['student_name'] }}</div>
                                                                @if(!empty($item['enrollment_number']))
                                                                    <span class="badge bg-light text-primary border font-monospace fs-11 mb-2">#{{ $item['enrollment_number'] }}</span>
                                                                @endif

                                                                <div class="p-2 bg-light rounded-2 border mb-2 fs-12">
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted"><i class="ti ti-book me-1 text-warning-emphasis"></i>Subject:</span>
                                                                        <span class="fw-semibold text-dark text-end">{{ $item['subject'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <span class="text-muted"><i class="ti ti-certificate me-1 text-warning-emphasis"></i>Academics:</span>
                                                                        <span class="fw-semibold text-dark">{{ $item['curriculum'] }} &bull; {{ $item['grade'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between">
                                                                        <span class="text-muted"><i class="ti ti-clock me-1 text-warning-emphasis"></i>Timing:</span>
                                                                        <span class="fw-bold text-dark">{{ $dayName }}, {{ $slot }}</span>
                                                                    </div>
                                                                </div>

                                                                @if(!empty($item['student_phone']) || !empty($item['student_email']))
                                                                    <div class="text-muted fs-11 mb-2">
                                                                        @if(!empty($item['student_phone']))
                                                                            <div><i class="ti ti-phone me-1"></i>{{ $item['student_phone'] }}</div>
                                                                        @endif
                                                                        @if(!empty($item['student_email']))
                                                                            <div><i class="ti ti-mail me-1"></i>{{ $item['student_email'] }}</div>
                                                                        @endif
                                                                    </div>
                                                                @endif

                                                                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                    @if(!empty($item['meet_link']))
                                                                        <a href="{{ $item['meet_link'] }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                                        </a>
                                                                    @endif
                                                                    @if(!empty($item['student_detail_id']))
                                                                        <a href="{{ route('faculty.students.show', $item['student_detail_id']) }}" class="btn btn-xs btn-primary d-inline-flex align-items-center py-1 px-2.5 fs-11 fw-semibold ms-auto">
                                                                            View Student &rarr;
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                @elseif($overlapInfo)
                                                    <div class="schedule-slot-status schedule-overlap-block rounded-2 py-2 px-1 text-center" 
                                                         title="{{ $overlapInfo['message'] ?? 'Time Overlap Conflict' }}">
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold fs-10 px-2 py-0.5 d-inline-flex align-items-center mb-1">
                                                            <i class="ti ti-alert-triangle me-1 fs-11"></i> Overlap
                                                        </span>
                                                        <div class="fs-10 text-danger-emphasis text-truncate fw-semibold" style="max-width: 130px; margin: 0 auto;">
                                                            {{ $overlapInfo['conflicting_with']['title'] ?? 'Class' }}
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="schedule-free-block rounded-2 py-2 text-muted fs-11">
                                                        <span class="text-secondary opacity-50">&mdash; Free &mdash;</span>
                                                    </div>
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
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: LIST VIEW                           -->
        <!-- ========================================== -->
        <div class="tab-pane fade {{ $activeView === 'list' ? 'show active' : '' }}" id="list-view-pane" role="tabpanel" aria-labelledby="list-tab-btn">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-list-details me-2 text-primary fs-18"></i> Ongoing & Active Classes Directory
                        </h5>
                        <small class="text-muted fs-12">Comprehensive list of all ongoing batch classes and 1-on-1 tuition students.</small>
                    </div>

                    <!-- Search Input -->
                    <div class="d-flex align-items-center gap-2" style="min-width: 260px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="ti ti-search"></i></span>
                            <input type="text" id="classListSearchInput" class="form-control bg-light border-start-0" placeholder="Filter classes, subjects, students...">
                        </div>
                    </div>
                </div>

                <!-- Sub-filters inside List View -->
                <div class="bg-light-subtle px-3 py-2 border-bottom">
                    <ul class="nav nav-tabs border-0" id="facultyListFilterTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-dark" id="filter-all-tab" data-bs-toggle="tab" data-bs-target="#tab-pane-all" type="button" role="tab">
                                <i class="ti ti-layout-grid me-1 text-primary"></i> All Active Classes ({{ $totalOngoingClasses }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-secondary" id="filter-batches-tab" data-bs-toggle="tab" data-bs-target="#tab-pane-batches" type="button" role="tab">
                                <i class="ti ti-school me-1 text-danger"></i> Batches ({{ $batchesList->total() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-secondary" id="filter-tuitions-tab" data-bs-toggle="tab" data-bs-target="#tab-pane-tuitions" type="button" role="tab">
                                <i class="ti ti-user me-1 text-warning"></i> 1-on-1 Students ({{ $individualTuitions->total() }})
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-0">
                    <div class="tab-content" id="facultyListFilterContent">
                        <!-- Sub-Pane: ALL ONGOING CLASSES -->
                        <div class="tab-pane fade show active" id="tab-pane-all" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13" id="tableAllOngoing">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3" style="width: 110px;">Type</th>
                                            <th>Class / Student Name</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Subject</th>
                                            <th>Weekly Timetable</th>
                                            <th>Classroom / Details</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Batches Rows --}}
                                        @foreach($allBatches as $b)
                                            @php
                                                $enrolled = $b->tuitionSubjects->count();
                                                $meetLink = $b->googleMeetLink?->meet_link;
                                            @endphp
                                            <tr class="class-search-row" data-search-text="{{ strtolower($b->batch_name . ' ' . $b->batch_code . ' ' . $b->subject . ' ' . $b->curriculum . ' ' . $b->grade) }}">
                                                <td class="ps-3">
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11 px-2 py-1">
                                                        <i class="ti ti-users me-1"></i> Batch
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border font-monospace fs-11 mb-1">{{ $b->batch_code }}</span>
                                                    <div class="fw-bold text-dark fs-14">{{ $b->batch_name }}</div>
                                                    <small class="text-muted fs-11">{{ $enrolled }} / {{ $b->max_students }} Students Enrolled</small>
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
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11">No Meet Link</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    <a href="{{ route('faculty.batches.show', $b->id) }}" class="btn btn-sm btn-outline-danger fw-semibold py-1 px-2.5 fs-12">
                                                        <i class="ti ti-eye me-1"></i> View Batch
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach

                                        {{-- 1-on-1 Tuition Rows --}}
                                        @foreach($allTuitions as $t)
                                            @php
                                                $effMeet = $t->effective_meet_link;
                                                $meetLink = $effMeet?->meet_link;
                                            @endphp
                                            <tr class="class-search-row" data-search-text="{{ strtolower(($t->studentDetail->student_name ?? '') . ' ' . ($t->studentDetail->enrollment_number ?? '') . ' ' . $t->subjects . ' ' . $t->curriculum . ' ' . $t->grade) }}">
                                                <td class="ps-3">
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle fs-11 px-2 py-1">
                                                        <i class="ti ti-user me-1"></i> 1-on-1
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark fs-14">{{ $t->studentDetail->student_name ?? 'Student' }}</div>
                                                    <span class="badge bg-light text-primary border font-monospace fs-11">
                                                        #{{ $t->studentDetail->enrollment_number ?? 'N/A' }}
                                                    </span>
                                                    @if(!empty($t->studentDetail->phone_number))
                                                        <small class="text-muted fs-11 d-block mt-0.5"><i class="ti ti-phone me-1"></i>{{ $t->studentDetail->phone_number }}</small>
                                                    @endif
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
                                                <td>
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11">No Meet Link</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if($t->studentDetail)
                                                        <a href="{{ route('faculty.students.show', $t->studentDetail->id) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2.5 fs-12">
                                                            <i class="ti ti-eye me-1"></i> View Student
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        @if(count($allBatches) === 0 && count($allTuitions) === 0)
                                            <tr>
                                                <td colspan="7" class="text-center py-5 text-muted">
                                                    <i class="ti ti-calendar-off fs-36 d-block mb-2 text-secondary opacity-50"></i>
                                                    <h6 class="fw-semibold text-dark">No Active or Ongoing Classes</h6>
                                                    <p class="fs-12 text-muted mb-0">You currently have no active batch classes or 1-on-1 tuition students assigned.</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Sub-Pane: BATCHES ONLY (WITH PAGINATION) -->
                        <div class="tab-pane fade" id="tab-pane-batches" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Batch Code & Name</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Subject</th>
                                            <th>Schedule / Timings</th>
                                            <th>Enrolled Students</th>
                                            <th>Classroom Link</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($batchesList as $b)
                                            @php
                                                $enrolled = $b->tuitionSubjects->count();
                                                $meetLink = $b->googleMeetLink?->meet_link;
                                            @endphp
                                            <tr>
                                                <td class="ps-3">
                                                    <span class="badge bg-light text-primary border font-monospace fs-12 mb-1">{{ $b->batch_code }}</span>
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
                                                <td>
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11">No Link</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    <a href="{{ route('faculty.batches.show', $b->id) }}" class="btn btn-sm btn-outline-danger fw-semibold py-1 px-2.5 fs-12">
                                                        <i class="ti ti-eye me-1"></i> View Batch
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="ti ti-users-off fs-24 d-block mb-1 text-secondary"></i>
                                                    No active batches assigned.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($batchesList->hasPages())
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

                        <!-- Sub-Pane: 1-ON-1 TUITION STUDENTS (WITH PAGINATION) -->
                        <div class="tab-pane fade" id="tab-pane-tuitions" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Student Name</th>
                                            <th>Enrollment #</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Subject</th>
                                            <th>Class Schedule</th>
                                            <th>Classroom Link</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($individualTuitions as $t)
                                            @php
                                                $effMeet = $t->effective_meet_link;
                                                $meetLink = $effMeet?->meet_link;
                                            @endphp
                                            <tr>
                                                <td class="ps-3">
                                                    <div class="fw-bold text-dark fs-14">{{ $t->studentDetail->student_name ?? 'Student' }}</div>
                                                    <small class="text-muted fs-11">{{ $t->studentDetail->phone_number ?? '' }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border font-monospace fs-12">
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
                                                <td>
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-xs btn-outline-danger d-inline-flex align-items-center py-1 px-2 fs-11 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Meet
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11">No Link</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if($t->studentDetail)
                                                        <a href="{{ route('faculty.students.show', $t->studentDetail->id) }}" class="btn btn-sm btn-outline-primary fw-semibold py-1 px-2.5 fs-12">
                                                            <i class="ti ti-eye me-1"></i> View Student
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="ti ti-user-off fs-24 d-block mb-1 text-secondary"></i>
                                                    No active 1-on-1 tuition students assigned.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($individualTuitions->hasPages())
                                <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
                                    <div class="text-muted fs-13">
                                        Showing <span class="fw-semibold text-dark">{{ $individualTuitions->firstItem() ?? 0 }}</span> to 
                                        <span class="fw-semibold text-dark">{{ $individualTuitions->lastItem() ?? 0 }}</span> of 
                                        <span class="fw-semibold text-dark">{{ $individualTuitions->total() }}</span> students
                                    </div>
                                    <div>
                                        {{ $individualTuitions->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ----------------------------------------------------
    // Tab switching URL synchronization
    // ----------------------------------------------------
    const calendarTabBtn = document.getElementById('calendar-tab-btn');
    const listTabBtn = document.getElementById('list-tab-btn');

    if (calendarTabBtn && listTabBtn) {
        calendarTabBtn.addEventListener('shown.bs.tab', function () {
            const url = new URL(window.location);
            url.searchParams.set('view', 'calendar');
            window.history.replaceState({}, '', url);
        });

        listTabBtn.addEventListener('shown.bs.tab', function () {
            const url = new URL(window.location);
            url.searchParams.set('view', 'list');
            window.history.replaceState({}, '', url);
        });
    }

    // ----------------------------------------------------
    // Instant Search for List View
    // ----------------------------------------------------
    const searchInput = document.getElementById('classListSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#tableAllOngoing tbody tr.class-search-row');
            rows.forEach(r => {
                const text = r.getAttribute('data-search-text') || '';
                r.style.display = (q === '' || text.includes(q)) ? '' : 'none';
            });
        });
    }

    // ----------------------------------------------------
    // Rich Popovers for Calendar View (Hover for Balance Details)
    // ----------------------------------------------------
    const popoverElements = document.querySelectorAll('.has-schedule-popover');
    popoverElements.forEach(function (card) {
        const popoverId = card.getAttribute('data-popover-id');
        const popoverTemplate = document.getElementById(popoverId);
        if (!popoverTemplate) return;

        const contentHtml = popoverTemplate.innerHTML;

        const popover = new bootstrap.Popover(card, {
            content: contentHtml,
            html: true,
            trigger: 'manual',
            container: 'body',
            placement: 'auto',
            customClass: 'modern-schedule-popover shadow-lg'
        });

        let hoverTimer;

        function showPopover() {
            clearTimeout(hoverTimer);
            // Hide other active popovers
            popoverElements.forEach(other => {
                if (other !== card) {
                    const inst = bootstrap.Popover.getInstance(other);
                    if (inst) inst.hide();
                }
            });
            popover.show();

            const tip = popover.tip;
            if (tip) {
                tip.addEventListener('mouseenter', () => clearTimeout(hoverTimer));
                tip.addEventListener('mouseleave', hidePopover);
            }
        }

        function hidePopover() {
            hoverTimer = setTimeout(() => {
                popover.hide();
            }, 180);
        }

        card.addEventListener('mouseenter', showPopover);
        card.addEventListener('mouseleave', hidePopover);
        card.addEventListener('focus', showPopover);
        card.addEventListener('blur', hidePopover);
    });
});
</script>

<style>
/* Modern Segmented View Switcher Tabs */
.custom-view-switcher {
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.custom-view-switcher .nav-link {
    color: #475569;
    border-radius: 6px;
    transition: all 0.2s ease-in-out;
}
.custom-view-switcher .nav-link:hover {
    color: #0f172a;
    background-color: #f8fafc;
}
.custom-view-switcher .nav-link.active {
    background-color: #10b981 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25);
}
.custom-view-switcher .nav-link.active i {
    color: #ffffff !important;
}

/* Calendar styling & Sticky Hour Slot Column */
.table-responsive.schedule-calendar-scroll {
    position: relative;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Reset layout's global sticky rule for the last column (Sunday) */
.table-responsive.schedule-calendar-scroll .schedule-master-table th:last-child,
.table-responsive.schedule-calendar-scroll .schedule-master-table td:last-child,
.schedule-master-table th:last-child,
.schedule-master-table td:last-child {
    position: static !important;
    right: auto !important;
    box-shadow: none !important;
    z-index: 1 !important;
}
.table-responsive.schedule-calendar-scroll .schedule-master-table thead th:last-child,
.schedule-master-table thead th:last-child {
    background-color: #f8f9fa !important;
}
.table-responsive.schedule-calendar-scroll .schedule-master-table tbody td:last-child,
.schedule-master-table tbody td:last-child {
    background-color: #ffffff !important;
}

/* Fix Hour Slot (first column) to the left */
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
    position: sticky !important;
    left: 0 !important;
    top: 0 !important;
    z-index: 10 !important;
    background-color: #eef2f6 !important;
    color: #334155 !important;
}

.schedule-master-table td {
    vertical-align: middle;
}
.schedule-block {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    border-radius: 8px;
}
.schedule-block.batch-card {
    background-color: #fff1f2;
    border: 1px solid #fecdd3;
    color: #9f1239;
}
.schedule-block.batch-card:hover {
    background-color: #ffe4e6;
    border-color: #f43f5e;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(244, 63, 94, 0.15);
}
.schedule-block.tuition-card {
    background-color: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}
.schedule-block.tuition-card:hover {
    background-color: #fef3c7;
    border-color: #f59e0b;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(245, 158, 11, 0.15);
}
.schedule-free-block {
    background-color: #fafbfc;
    border: 1px dashed #e2e8f0;
}
.schedule-overlap-block {
    background-color: #fff5f5;
    border: 1px dashed #fca5a5;
}

/* Popover styling */
.modern-schedule-popover {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
    z-index: 9999;
}
.modern-schedule-popover .popover-body {
    padding: 0.85rem;
}
</style>
@endsection
