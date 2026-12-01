@extends('students.layout')

@section('content')
<div class="content p-4">
@php
    $slotsMap = $schedulesData['map'] ?? [];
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

    <!-- Student Summary & Academic Workload Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-5 col-md-6 border-end-lg">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-xl bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-22" style="width: 58px; height: 58px; min-width: 58px; background-color: #e0f2fe;">
                            {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $studentDetail->student_name ?? $user->name }}</h5>
                            <span class="text-primary fw-semibold fs-12 font-monospace">{{ $studentDetail->enrollment_number ?? 'Student' }}</span>
                            <span class="text-muted fs-12 ms-1">&bull; {{ $studentDetail->student_type ?? 'Regular Student' }}</span>
                            <div class="text-muted fs-11 mt-1">
                                <i class="ti ti-mail me-1"></i>{{ $studentDetail->email ?? $user->email }} &bull; <i class="ti ti-phone ms-1 me-1"></i>{{ $studentDetail->phone_number ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 col-md-12">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Ongoing Weekly Academic Breakdown</small>
                    <div class="row g-2 text-center">
                        <div class="col-3">
                            <div class="p-2 bg-light rounded border">
                                <div class="fs-16 fw-bold text-dark">{{ $totalClassHours }}</div>
                                <small class="text-muted fs-10 text-uppercase fw-semibold">Class Hrs</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-danger-subtle">
                                <div class="fs-16 fw-bold text-danger">{{ $batchClassHours }}</div>
                                <small class="text-danger fs-10 text-uppercase fw-semibold">Batch Hrs</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-warning-subtle">
                                <div class="fs-16 fw-bold text-warning">{{ $oneToOneClassHours }}</div>
                                <small class="text-warning fs-10 text-uppercase fw-semibold">1-on-1 Hrs</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light-subtle rounded border border-primary-subtle">
                                <div class="fs-16 fw-bold text-primary">{{ $totalOngoingClasses }}</div>
                                <small class="text-primary fs-10 text-uppercase fw-semibold">Active Classes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRIMARY VIEW TABS: CALENDAR & LIST -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <ul class="nav nav-pills custom-view-switcher p-1 bg-white rounded-3 shadow-sm border" id="studentScheduleViewModeTabs" role="tablist">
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
            <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2 fs-11">
                <i class="ti ti-circle-check me-1"></i> Showing Active & Ongoing Classes Only
            </span>
            <span class="text-muted d-none d-md-inline">&bull; Shown in your timezone: <strong>{{ $studentDetail->timezone ?? 'Local Time' }}</strong></span>
        </div>
    </div>

    <!-- TAB PANES CONTAINER -->
    <div class="tab-content" id="studentScheduleTabContent">
        <!-- ========================================== -->
        <!-- TAB 1: CALENDAR VIEW                       -->
        <!-- ========================================== -->
        <div class="tab-pane fade {{ $activeView !== 'list' ? 'show active' : '' }}" id="calendar-view-pane" role="tabpanel" aria-labelledby="calendar-tab-btn">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-calendar me-2 text-primary fs-18"></i> Ongoing Class Timetable (Monday &ndash; Sunday)
                        </h5>
                        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                            <small class="text-muted fs-12">Timetable of your current active classes. Hover over any class block for balance details & meeting links.</small>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11">
                                <i class="ti ti-world me-1"></i> Timezone: <strong>{{ $studentDetail->timezone ?? 'Local Time' }}</strong> ({{ \App\Services\TimezoneService::getTimezoneAbbreviation($studentDetail->timezone ?? '') }})
                            </span>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="d-flex align-items-center gap-3 fs-12 flex-wrap">
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-secondary fw-semibold">Active Batch Class</span>
                        </span>
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-warning p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-secondary fw-semibold">1-on-1 Mentorship</span>
                        </span>
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-light border p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-muted">Free Time</span>
                        </span>
                    </div>
                </div>

                <div class="card-body p-3">
                    <div class="table-responsive schedule-calendar-scroll border rounded-3" style="max-height: 760px; overflow-y: auto; overflow-x: auto;">
                        <table class="table table-bordered align-middle mb-0 text-center fs-12 schedule-master-table">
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
                                            @endphp
                                            <td class="p-1.5 position-relative">
                                                @if($item)
                                                    @if($item['type'] === 'batch')
                                                        @php
                                                            $bFaculty = trim($item['faculty_name'] ?? '');
                                                            $bBatch = trim($item['batch_name'] ?? ($item['code'] ?? ''));
                                                            $bSubject = trim($item['subject'] ?? '');
                                                            $maxLenBatch = max(mb_strlen($bFaculty), mb_strlen($bBatch), mb_strlen($bSubject));

                                                            if ($maxLenBatch >= 24) {
                                                                $popoverSizeClass = 'popover-size-xl';
                                                                $bodyMinWidth = '430px';
                                                                $bodyMaxWidth = '495px';
                                                            } elseif ($maxLenBatch >= 16) {
                                                                $popoverSizeClass = 'popover-size-lg';
                                                                $bodyMinWidth = '375px';
                                                                $bodyMaxWidth = '430px';
                                                            } elseif ($maxLenBatch >= 10) {
                                                                $popoverSizeClass = 'popover-size-md';
                                                                $bodyMinWidth = '330px';
                                                                $bodyMaxWidth = '375px';
                                                            } else {
                                                                $popoverSizeClass = 'popover-size-sm';
                                                                $bodyMinWidth = '295px';
                                                                $bodyMaxWidth = '330px';
                                                            }
                                                        @endphp

                                                        {{-- BASIC DETAILS ON CALENDAR --}}
                                                        <div class="schedule-block batch-card has-schedule-popover rounded-3 p-2 text-start shadow-none position-relative"
                                                             data-popover-id="popover_{{ md5($cellKey) }}"
                                                             data-popover-size-class="{{ $popoverSizeClass }}"
                                                             tabindex="0">
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <div class="d-flex align-items-center gap-1">
                                                                    <span class="badge bg-danger text-white fs-10 px-1.5 py-0.5">
                                                                        <i class="ti ti-users me-0.5"></i> Batch
                                                                    </span>
                                                                    @if(!empty($item['is_extra_hour']) || !empty($item['has_extra_hour']))
                                                                        <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Extra Hour Class">
                                                                            <i class="ti ti-clock-plus me-0.5"></i>Extra
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                <span class="fs-10 text-muted fw-semibold">{{ $slot }}</span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['title'] }}">
                                                                {{ $item['code'] ?? $item['batch_name'] }}
                                                            </div>
                                                            <div class="text-secondary fs-11 text-truncate" title="{{ $item['subject'] }}">
                                                                {{ $item['subject'] }} ({{ $item['grade'] }})
                                                            </div>
                                                            <div class="text-dark fs-10 mt-1 text-truncate" title="{{ $item['faculty_name'] }}">
                                                                <i class="ti ti-user-check me-0.5 text-danger"></i> {{ $item['faculty_name'] }}
                                                            </div>

                                                            {{-- HOURLY FEE ON CALENDAR CARD --}}
                                                            @if(!empty($item['hourly_fee']) && floatval($item['hourly_fee']) > 0)
                                                                <div class="mt-1.5 pt-1 border-top border-danger-subtle d-flex align-items-center justify-content-between">
                                                                    <span class="text-muted fs-10 fw-medium">Hourly Fee:</span>
                                                                    <span class="badge bg-white text-danger border border-danger-subtle fs-10 fw-bold px-1.5 py-0.5">
                                                                        ₹{{ number_format(floatval($item['hourly_fee']), 0) }}/hr
                                                                    </span>
                                                                </div>
                                                            @elseif(!empty($item['monthly_fee']) && floatval($item['monthly_fee']) > 0)
                                                                <div class="mt-1.5 pt-1 border-top border-danger-subtle d-flex align-items-center justify-content-between">
                                                                    <span class="text-muted fs-10 fw-medium">Fee:</span>
                                                                    <span class="badge bg-white text-danger border border-danger-subtle fs-10 fw-bold px-1.5 py-0.5">
                                                                        ₹{{ number_format(floatval($item['monthly_fee']), 0) }}/mo
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        {{-- HIDDEN RICH POPOVER CONTENT ("BALANCE DETAILS") --}}
                                                        <div id="popover_{{ md5($cellKey) }}" class="d-none">
                                                            <div class="popover-rich-body p-1 {{ $popoverSizeClass }}" style="min-width: {{ $bodyMinWidth }}; max-width: {{ $bodyMaxWidth }}; width: 100%;">
                                                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                                                    <div class="d-flex align-items-center gap-1">
                                                                        <span class="badge bg-danger text-white fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center">
                                                                            <i class="ti ti-users me-1"></i> Active Batch
                                                                        </span>
                                                                        @if(!empty($item['is_extra_hour']) || !empty($item['has_extra_hour']))
                                                                            <span class="badge text-white fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center" style="background:#7c3aed !important;">
                                                                                <i class="ti ti-clock-plus me-1"></i> Extra Class
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 px-2 py-0.5">
                                                                        Ongoing
                                                                    </span>
                                                                </div>
                                                                <div class="fw-bold text-dark fs-14 mb-0.5" style="line-height: 1.35; word-break: break-word;">{{ $item['batch_name'] ?? $item['title'] }}</div>
                                                                <span class="badge bg-light text-primary border font-monospace fs-11 mb-2">{{ $item['code'] }}</span>

                                                                <div class="p-3 ps-3.5 bg-light rounded-3 border mb-3 fs-12">
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-book me-2 text-primary fs-14"></i>Subject:</span>
                                                                        <span class="fw-semibold text-dark text-end ms-3" style="word-break: break-word;">{{ $item['subject'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-certificate me-2 text-primary fs-14"></i>Curriculum:</span>
                                                                        <span class="fw-semibold text-dark text-end ms-3">{{ $item['curriculum'] }} &bull; {{ $item['grade'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-user-check me-2 text-primary fs-14"></i>Tutor:</span>
                                                                        <span class="fw-bold text-dark text-end ms-3" style="word-break: break-word;">{{ $item['faculty_name'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-coin me-2 text-success fs-14"></i>Hourly Fee:</span>
                                                                        <span class="fw-bold text-success text-end ms-3">
                                                                            @if(!empty($item['hourly_fee']) && floatval($item['hourly_fee']) > 0)
                                                                                ₹{{ number_format(floatval($item['hourly_fee']), 2) }} <small class="text-muted fw-normal">/ hr</small>
                                                                            @elseif(!empty($item['monthly_fee']) && floatval($item['monthly_fee']) > 0)
                                                                                ₹{{ number_format(floatval($item['monthly_fee']), 2) }} <small class="text-muted fw-normal">/ month</small>
                                                                            @else
                                                                                <span class="text-muted fw-normal">Standard Rate</span>
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center gap-3 pt-0.5">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-clock me-2 text-primary fs-14"></i>Your Time:</span>
                                                                        <span class="fw-bold text-primary text-end ms-3">{{ $dayName }}, {{ $slot }}</span>
                                                                    </div>
                                                                </div>

                                                                @if(!empty($item['is_converted']))
                                                                    <div class="text-muted fs-11 mb-2">
                                                                        <i class="ti ti-world me-1 text-secondary"></i> Tutor Time: <strong>{{ $item['original_slot'] }}</strong> ({{ $item['from_abbr'] ?? 'Tutor Time' }})
                                                                    </div>
                                                                @endif

                                                                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                    @if(!empty($item['meet_link']))
                                                                        <a href="{{ $item['meet_link'] }}" target="_blank" class="btn btn-xs btn-danger d-inline-flex align-items-center py-1 px-2.5 fs-11 fw-semibold w-100 justify-content-center">
                                                                            <i class="ti ti-video me-1"></i> Join Live Classroom
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted fs-11 fst-italic">Classroom link will be active before class.</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                    @elseif($item['type'] === 'extra_hour')
                                                        @php
                                                            $ehFaculty = trim($item['faculty_name'] ?? '');
                                                            $ehSubject = trim($item['subject'] ?? '');
                                                            $maxLenEH = max(mb_strlen($ehFaculty), mb_strlen($ehSubject));

                                                            if ($maxLenEH >= 24) {
                                                                $popoverSizeClass = 'popover-size-xl';
                                                                $bodyMinWidth = '430px';
                                                                $bodyMaxWidth = '495px';
                                                            } elseif ($maxLenEH >= 16) {
                                                                $popoverSizeClass = 'popover-size-lg';
                                                                $bodyMinWidth = '375px';
                                                                $bodyMaxWidth = '430px';
                                                            } elseif ($maxLenEH >= 10) {
                                                                $popoverSizeClass = 'popover-size-md';
                                                                $bodyMinWidth = '330px';
                                                                $bodyMaxWidth = '375px';
                                                            } else {
                                                                $popoverSizeClass = 'popover-size-sm';
                                                                $bodyMinWidth = '295px';
                                                                $bodyMaxWidth = '330px';
                                                            }
                                                        @endphp

                                                        {{-- BASIC DETAILS ON CALENDAR FOR EXTRA HOUR --}}
                                                        <div class="schedule-block extra-hour-card has-schedule-popover rounded-3 p-2 text-start shadow-none position-relative"
                                                             data-popover-id="popover_{{ md5($cellKey) }}"
                                                             data-popover-size-class="{{ $popoverSizeClass }}"
                                                             tabindex="0"
                                                             style="background: #faf5ff; border: 1px solid #d8b4fe;">
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;">
                                                                    <i class="ti ti-clock-plus me-0.5"></i> Extra Class
                                                                </span>
                                                                <span class="fs-10 text-muted fw-semibold">{{ $slot }}</span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['subject'] }}">
                                                                {{ $item['subject'] }}
                                                            </div>
                                                            <div class="text-secondary fs-11 text-truncate">
                                                                {{ $item['curriculum'] }} &bull; {{ $item['grade'] }}
                                                            </div>
                                                            <div class="text-dark fs-10 mt-1 text-truncate" title="{{ $item['faculty_name'] }}">
                                                                <i class="ti ti-user-check me-0.5" style="color: #7c3aed;"></i> {{ $item['faculty_name'] }}
                                                            </div>
                                                            @if(!empty($item['assignment_type']) && $item['assignment_type'] === 'once' && !empty($item['date']))
                                                                <div class="mt-1">
                                                                    <span class="badge bg-white text-secondary border fs-9 px-1 py-0.5">Single: {{ $item['date'] }}</span>
                                                                </div>
                                                            @elseif(!empty($item['assignment_type']) && $item['assignment_type'] === 'recurring')
                                                                <div class="mt-1">
                                                                    <span class="badge bg-white text-purple border fs-9 px-1 py-0.5" style="color:#6941c6;">Weekly Recurring</span>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        {{-- HIDDEN RICH POPOVER CONTENT FOR EXTRA HOUR --}}
                                                        <div id="popover_{{ md5($cellKey) }}" class="d-none">
                                                            <div class="popover-rich-body p-1 {{ $popoverSizeClass }}" style="min-width: {{ $bodyMinWidth }}; max-width: {{ $bodyMaxWidth }}; width: 100%;">
                                                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                                                    <span class="badge text-white fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center" style="background:#7c3aed !important;">
                                                                        <i class="ti ti-clock-plus me-1"></i> Extra Hour Session
                                                                    </span>
                                                                    <span class="badge bg-purple-subtle text-purple border border-purple-subtle fs-10 px-2 py-0.5">
                                                                        {{ (!empty($item['assignment_type']) && $item['assignment_type'] === 'recurring') ? 'Weekly Recurring' : 'Single Session' }}
                                                                    </span>
                                                                </div>
                                                                <div class="fw-bold text-dark fs-14 mb-0.5" style="line-height: 1.35; word-break: break-word;">{{ $item['subject'] }}</div>
                                                                <div class="text-muted fs-11 mb-2">{{ $item['curriculum'] }} &bull; {{ $item['grade'] }}</div>

                                                                <div class="p-3 ps-3.5 bg-light rounded-3 border mb-3 fs-12">
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-user-check me-2 text-primary fs-14"></i>Tutor:</span>
                                                                        <span class="fw-bold text-dark text-end ms-3" style="word-break: break-word;">{{ $item['faculty_name'] }}</span>
                                                                    </div>
                                                                    @if(!empty($item['date']))
                                                                        <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                            <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-calendar-event me-2 text-info fs-14"></i>Session Date:</span>
                                                                            <span class="fw-bold text-dark text-end ms-3">{{ $item['date'] }}</span>
                                                                        </div>
                                                                    @endif
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-clock me-2 text-primary fs-14"></i>Your Time:</span>
                                                                        <span class="fw-bold text-primary text-end ms-3">{{ $dayName }}, {{ $slot }}</span>
                                                                    </div>
                                                                    @if(!empty($item['notes']))
                                                                        <div class="d-flex justify-content-between align-items-center gap-3 pt-0.5">
                                                                            <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-notes me-2 text-secondary fs-14"></i>Notes:</span>
                                                                            <span class="text-dark text-end ms-3">{{ $item['notes'] }}</span>
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                @if(!empty($item['is_converted']))
                                                                    <div class="text-muted fs-11 mb-2">
                                                                        <i class="ti ti-world me-1 text-secondary"></i> Tutor Local Time: <strong>{{ $item['original_slot'] }}</strong> ({{ $item['from_abbr'] ?? 'Tutor Time' }})
                                                                    </div>
                                                                @endif

                                                                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                    @if(!empty($item['meet_link']))
                                                                        <a href="{{ $item['meet_link'] }}" target="_blank" class="btn btn-xs btn-danger d-inline-flex align-items-center py-1 px-2.5 fs-11 fw-semibold w-100 justify-content-center">
                                                                            <i class="ti ti-video me-1"></i> Join Classroom
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted fs-11 fst-italic">Classroom link will be active before class.</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                    @else
                                                        @php
                                                            $tFaculty = trim($item['faculty_name'] ?? '');
                                                            $tSubject = trim($item['subject'] ?? '');
                                                            $maxLen1to1 = max(mb_strlen($tFaculty), mb_strlen($tSubject));

                                                            if ($maxLen1to1 >= 24) {
                                                                $popoverSizeClass = 'popover-size-xl';
                                                                $bodyMinWidth = '430px';
                                                                $bodyMaxWidth = '495px';
                                                            } elseif ($maxLen1to1 >= 16) {
                                                                $popoverSizeClass = 'popover-size-lg';
                                                                $bodyMinWidth = '375px';
                                                                $bodyMaxWidth = '430px';
                                                            } elseif ($maxLen1to1 >= 10) {
                                                                $popoverSizeClass = 'popover-size-md';
                                                                $bodyMinWidth = '330px';
                                                                $bodyMaxWidth = '375px';
                                                            } else {
                                                                $popoverSizeClass = 'popover-size-sm';
                                                                $bodyMinWidth = '295px';
                                                                $bodyMaxWidth = '330px';
                                                            }
                                                        @endphp

                                                        {{-- BASIC DETAILS ON CALENDAR FOR 1-ON-1 --}}
                                                        <div class="schedule-block tuition-card has-schedule-popover rounded-3 p-2 text-start shadow-none position-relative"
                                                             data-popover-id="popover_{{ md5($cellKey) }}"
                                                             data-popover-size-class="{{ $popoverSizeClass }}"
                                                             tabindex="0">
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <div class="d-flex align-items-center gap-1">
                                                                    <span class="badge bg-warning text-dark fs-10 px-1.5 py-0.5">
                                                                        <i class="ti ti-user me-0.5"></i> 1-on-1
                                                                    </span>
                                                                    @if(!empty($item['is_extra_hour']) || !empty($item['has_extra_hour']))
                                                                        <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Extra Hour Class">
                                                                            <i class="ti ti-clock-plus me-0.5"></i>Extra
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                <span class="fs-10 text-muted fw-semibold">{{ $slot }}</span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-12 text-truncate" title="{{ $item['subject'] }}">
                                                                {{ $item['subject'] }}
                                                            </div>
                                                            <div class="text-secondary fs-11 text-truncate">
                                                                {{ $item['curriculum'] }} &bull; {{ $item['grade'] }}
                                                            </div>
                                                            <div class="text-dark fs-10 mt-1 text-truncate" title="{{ $item['faculty_name'] }}">
                                                                <i class="ti ti-user-check me-0.5 text-warning-emphasis"></i> {{ $item['faculty_name'] }}
                                                            </div>

                                                            {{-- HOURLY FEE ON CALENDAR CARD --}}
                                                            @if(!empty($item['hourly_fee']) && floatval($item['hourly_fee']) > 0)
                                                                <div class="mt-1.5 pt-1 border-top border-warning-subtle d-flex align-items-center justify-content-between">
                                                                    <span class="text-muted fs-10 fw-medium">Hourly Fee:</span>
                                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle fs-10 fw-bold px-1.5 py-0.5">
                                                                        ₹{{ number_format(floatval($item['hourly_fee']), 0) }}/hr
                                                                    </span>
                                                                </div>
                                                            @elseif(!empty($item['monthly_fee']) && floatval($item['monthly_fee']) > 0)
                                                                <div class="mt-1.5 pt-1 border-top border-warning-subtle d-flex align-items-center justify-content-between">
                                                                    <span class="text-muted fs-10 fw-medium">Fee:</span>
                                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle fs-10 fw-bold px-1.5 py-0.5">
                                                                        ₹{{ number_format(floatval($item['monthly_fee']), 0) }}/mo
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        {{-- HIDDEN RICH POPOVER CONTENT ("BALANCE DETAILS") --}}
                                                        <div id="popover_{{ md5($cellKey) }}" class="d-none">
                                                            <div class="popover-rich-body p-1 {{ $popoverSizeClass }}" style="min-width: {{ $bodyMinWidth }}; max-width: {{ $bodyMaxWidth }}; width: 100%;">
                                                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                                                    <div class="d-flex align-items-center gap-1">
                                                                        <span class="badge bg-warning text-dark fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center">
                                                                            <i class="ti ti-user me-1"></i> 1-on-1 Mentorship
                                                                        </span>
                                                                        @if(!empty($item['is_extra_hour']) || !empty($item['has_extra_hour']))
                                                                            <span class="badge text-white fs-11 px-2 py-0.5 fw-semibold d-inline-flex align-items-center" style="background:#7c3aed !important;">
                                                                                <i class="ti ti-clock-plus me-1"></i> Extra Class
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 px-2 py-0.5">
                                                                        Ongoing
                                                                    </span>
                                                                </div>
                                                                <div class="fw-bold text-dark fs-14 mb-0.5" style="line-height: 1.35; word-break: break-word;">{{ $item['subject'] }}</div>
                                                                <div class="text-muted fs-11 mb-2">{{ $item['curriculum'] }} &bull; {{ $item['grade'] }}</div>

                                                                <div class="p-3 ps-3.5 bg-light rounded-3 border mb-3 fs-12">
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-user-check me-2 text-warning-emphasis fs-14"></i>Personal Tutor:</span>
                                                                        <span class="fw-bold text-dark text-end ms-3" style="word-break: break-word;">{{ $item['faculty_name'] }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-coin me-2 text-success fs-14"></i>Hourly Fee:</span>
                                                                        <span class="fw-bold text-success text-end ms-3">
                                                                            @if(!empty($item['hourly_fee']) && floatval($item['hourly_fee']) > 0)
                                                                                ₹{{ number_format(floatval($item['hourly_fee']), 2) }} <small class="text-muted fw-normal">/ hr</small>
                                                                            @elseif(!empty($item['monthly_fee']) && floatval($item['monthly_fee']) > 0)
                                                                                ₹{{ number_format(floatval($item['monthly_fee']), 2) }} <small class="text-muted fw-normal">/ month</small>
                                                                            @else
                                                                                <span class="text-muted fw-normal">Standard Rate</span>
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center pb-2.5 mb-2 border-bottom border-light-subtle gap-3">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-clock me-2 text-warning-emphasis fs-14"></i>Your Time:</span>
                                                                        <span class="fw-bold text-primary text-end ms-3">{{ $dayName }}, {{ $slot }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center gap-3 pt-0.5">
                                                                        <span class="text-muted text-nowrap d-inline-flex align-items-center"><i class="ti ti-check me-2 text-success fs-14"></i>Status:</span>
                                                                        <span class="fw-semibold text-success text-end ms-3">Active Ongoing</span>
                                                                    </div>
                                                                </div>

                                                                @if(!empty($item['is_converted']))
                                                                    <div class="text-muted fs-11 mb-2">
                                                                        <i class="ti ti-world me-1 text-secondary"></i> Tutor Local Time: <strong>{{ $item['original_slot'] }}</strong> ({{ $item['from_abbr'] ?? 'Tutor Time' }})
                                                                    </div>
                                                                @endif

                                                                <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2">
                                                                    @if(!empty($item['meet_link']))
                                                                        <a href="{{ $item['meet_link'] }}" target="_blank" class="btn btn-xs btn-danger d-inline-flex align-items-center py-1 px-2.5 fs-11 fw-semibold w-100 justify-content-center">
                                                                            <i class="ti ti-video me-1"></i> Join 1-on-1 Classroom
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted fs-11 fst-italic">Classroom link will be active before class.</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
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
                            <i class="ti ti-list-details me-2 text-primary fs-18"></i> My Ongoing & Active Classes
                        </h5>
                        <small class="text-muted fs-12">Only ongoing active batches and 1-on-1 tuition classes are displayed below (completed classes are excluded).</small>
                    </div>

                    <!-- Search Input -->
                    <div class="d-flex align-items-center gap-2" style="min-width: 260px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="ti ti-search"></i></span>
                            <input type="text" id="studentClassListSearchInput" class="form-control bg-light border-start-0" placeholder="Filter classes, subjects, tutors...">
                        </div>
                    </div>
                </div>

                <!-- Sub-filters inside List View -->
                <div class="bg-light-subtle px-3 py-2 border-bottom">
                    <ul class="nav nav-tabs border-0" id="studentListFilterTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-dark" id="sfilter-all-tab" data-bs-toggle="tab" data-bs-target="#stab-pane-all" type="button" role="tab">
                                <i class="ti ti-layout-grid me-1 text-primary"></i> All Active Classes ({{ $totalOngoingClasses }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-secondary" id="sfilter-batches-tab" data-bs-toggle="tab" data-bs-target="#stab-pane-batches" type="button" role="tab">
                                <i class="ti ti-school me-1 text-danger"></i> Batches ({{ $batchesList->total() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-secondary" id="sfilter-tuitions-tab" data-bs-toggle="tab" data-bs-target="#stab-pane-tuitions" type="button" role="tab">
                                <i class="ti ti-user me-1 text-warning"></i> 1-on-1 Sessions ({{ $individualTuitions->total() }})
                            </button>
                        </li>
                        @if(isset($extraHourAssignments) && $extraHourAssignments->isNotEmpty())
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-2 px-3 fw-semibold fs-13 border-0 bg-transparent text-secondary" id="sfilter-extra-tab" data-bs-toggle="tab" data-bs-target="#stab-pane-extra" type="button" role="tab">
                                    <i class="ti ti-clock-plus me-1" style="color: #7c3aed;"></i> Extra Hours ({{ $extraHourAssignments->count() }})
                                </button>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="card-body p-0">
                    <div class="tab-content" id="studentListFilterContent">
                        <!-- Sub-Pane: ALL ONGOING CLASSES -->
                        <div class="tab-pane fade show active" id="stab-pane-all" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13" id="tableStudentAllOngoing">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3" style="width: 110px;">Type</th>
                                            <th>Class / Batch Name</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Subject</th>
                                            <th>Assigned Tutor</th>
                                            <th>Hourly Fee / Rate</th>
                                            <th>Schedule (Your Timezone)</th>
                                            <th class="text-end pe-3">Classroom / Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Batches Rows --}}
                                        @foreach($allOngoingBatches as $b)
                                            @php
                                                $studentSched = $b->getFormattedScheduleForTimezone($studentDetail->timezone, $studentDetail->country);
                                                $meetLink = $b->googleMeetLink?->meet_link;
                                                $bHasExtra = isset($extraHourAssignments) && $extraHourAssignments->contains(function($ea) use ($b) {
                                                    return $ea->tuitionSubject && $ea->tuitionSubject->batches && $ea->tuitionSubject->batches->contains('id', $b->id);
                                                });
                                            @endphp
                                            <tr class="student-search-row" data-search-text="{{ strtolower($b->batch_name . ' ' . $b->batch_code . ' ' . $b->subject . ' ' . $b->curriculum . ' ' . $b->grade . ' ' . ($b->faculty?->user?->name ?? '')) }}">
                                                <td class="ps-3">
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11 px-2 py-1">
                                                        <i class="ti ti-users me-1"></i> Batch
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-primary border font-monospace fs-11 mb-1">{{ $b->batch_code }}</span>
                                                    <div class="fw-bold text-dark fs-14">{{ $b->batch_name }}</div>
                                                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-10">Active Batch</span>
                                                        @if($bHasExtra)
                                                            <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Extra Hours Assigned">
                                                                <i class="ti ti-clock-plus me-0.5"></i>Extra Hours
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border me-1">{{ $b->curriculum }}</span>
                                                    <span class="badge bg-light text-primary border">{{ $b->grade }}</span>
                                                </td>
                                                <td class="fw-semibold text-dark">{{ $b->subject }}</td>
                                                <td>
                                                    <div class="fw-semibold text-dark fs-13">{{ $b->faculty->user->name ?? ($b->faculty->faculty_code ?? 'Assigned Tutor') }}</div>
                                                    @if($b->faculty)
                                                        <small class="text-muted fs-11">{{ $b->faculty->qualification ?? 'Tutor' }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $bTuition = $studentDetail->tuitionSubjects->first(function($ts) use ($b) {
                                                            if ($ts->batches && $ts->batches->contains('id', $b->id)) return true;
                                                            return strcasecmp(trim($ts->subjects ?? ''), trim($b->subject ?? '')) === 0;
                                                        });
                                                    @endphp
                                                    @if(!empty($bTuition->hourly_fee) && floatval($bTuition->hourly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($bTuition->hourly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ hr</small>
                                                    @elseif(!empty($bTuition->monthly_fee) && floatval($bTuition->monthly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($bTuition->monthly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ month</small>
                                                    @else
                                                        <span class="text-muted fs-12">Standard</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border fs-12 py-1 px-2">
                                                        <i class="ti ti-clock me-1 text-primary"></i>{{ $studentSched }}
                                                    </span>
                                                    @if($studentSched !== $b->formatted_schedule)
                                                        <div class="text-muted fs-11 mt-1">
                                                            <i class="ti ti-world me-0.5 text-secondary"></i> Tutor: {{ $b->formatted_schedule }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center py-1 px-2.5 fs-12 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Class
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11 py-1 px-2">Link Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        {{-- 1-on-1 Tuition Rows --}}
                                        @foreach($allOngoingTuitions as $t)
                                            @php
                                                $studentSched = $t->getFormattedScheduleForTimezone($studentDetail->timezone, $studentDetail->country);
                                                $effMeet = $t->effective_meet_link;
                                                $meetLink = $effMeet?->meet_link;
                                                $tHasExtra = isset($extraHourAssignments) && $extraHourAssignments->contains('tuition_subject_id', $t->id);
                                            @endphp
                                            <tr class="student-search-row" data-search-text="{{ strtolower($t->subjects . ' ' . $t->curriculum . ' ' . $t->grade . ' ' . ($t->faculty?->user?->name ?? '')) }}">
                                                <td class="ps-3">
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle fs-11 px-2 py-1">
                                                        <i class="ti ti-user me-1"></i> 1-on-1
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark fs-14">{{ $t->subjects }}</div>
                                                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-10">Ongoing Tuition</span>
                                                        @if($tHasExtra)
                                                            <span class="badge text-white fs-10 px-1.5 py-0.5" style="background:#7c3aed !important;" title="Extra Hours Assigned">
                                                                <i class="ti ti-clock-plus me-0.5"></i>Extra Hours
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border me-1">{{ $t->curriculum }}</span>
                                                    <span class="badge bg-light text-primary border">{{ $t->grade }}</span>
                                                </td>
                                                <td class="fw-semibold text-dark">{{ $t->subjects }}</td>
                                                <td>
                                                    <div class="fw-semibold text-dark fs-13">{{ $t->faculty->user->name ?? ($t->faculty->faculty_code ?? 'Personal Tutor') }}</div>
                                                    @if($t->faculty)
                                                        <small class="text-muted fs-11">{{ $t->faculty->qualification ?? '' }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($t->hourly_fee) && floatval($t->hourly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($t->hourly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ hr</small>
                                                    @elseif(!empty($t->monthly_fee) && floatval($t->monthly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($t->monthly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ month</small>
                                                    @else
                                                        <span class="text-muted fs-12">Standard</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-12 py-1 px-2">
                                                        <i class="ti ti-clock me-1"></i>{{ $studentSched }}
                                                    </span>
                                                    @if($studentSched !== $t->formatted_schedule)
                                                        <div class="text-muted fs-11 mt-1">
                                                            <i class="ti ti-world me-0.5 text-secondary"></i> Tutor: {{ $t->formatted_schedule }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center py-1 px-2.5 fs-12 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Class
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11 py-1 px-2">Link Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        @if(count($allOngoingBatches) === 0 && count($allOngoingTuitions) === 0)
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    <i class="ti ti-calendar-off fs-36 d-block mb-2 text-secondary opacity-50"></i>
                                                    <h6 class="fw-semibold text-dark">No Ongoing Classes Found</h6>
                                                    <p class="fs-12 text-muted mb-0">You are not currently enrolled in any ongoing or active batch or 1-on-1 classes.</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Sub-Pane: BATCHES ONLY (WITH PAGINATION) -->
                        <div class="tab-pane fade" id="stab-pane-batches" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Batch Code & Name</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Subject</th>
                                            <th>Assigned Tutor</th>
                                            <th>Hourly Fee / Rate</th>
                                            <th>Schedule / Timings</th>
                                            <th class="text-end pe-3">Classroom / Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($batchesList as $b)
                                            @php
                                                $studentSched = $b->getFormattedScheduleForTimezone($studentDetail->timezone, $studentDetail->country);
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
                                                    <div class="fw-semibold text-dark fs-13">{{ $b->faculty->user->name ?? ($b->faculty->faculty_code ?? 'Assigned Tutor') }}</div>
                                                    @if($b->faculty)
                                                        <small class="text-muted fs-11">{{ $b->faculty->qualification ?? 'Tutor' }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @php
                                                        $bTuition = $studentDetail->tuitionSubjects->first(function($ts) use ($b) {
                                                            if ($ts->batches && $ts->batches->contains('id', $b->id)) return true;
                                                            return strcasecmp(trim($ts->subjects ?? ''), trim($b->subject ?? '')) === 0;
                                                        });
                                                    @endphp
                                                    @if(!empty($bTuition->hourly_fee) && floatval($bTuition->hourly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($bTuition->hourly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ hr</small>
                                                    @elseif(!empty($bTuition->monthly_fee) && floatval($bTuition->monthly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($bTuition->monthly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ month</small>
                                                    @else
                                                        <span class="text-muted fs-12">Standard</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border fs-12 py-1 px-2">
                                                        <i class="ti ti-clock me-1 text-primary"></i>{{ $studentSched }}
                                                    </span>
                                                    @if($studentSched !== $b->formatted_schedule)
                                                        <div class="text-muted fs-11 mt-1">
                                                            <i class="ti ti-world me-0.5 text-secondary"></i> Tutor: {{ $b->formatted_schedule }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center py-1 px-2.5 fs-12 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Class
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11 py-1 px-2">Link Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="ti ti-users-off fs-24 d-block mb-1 text-secondary"></i>
                                                    You are not currently enrolled in any active batch classes.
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

                        <!-- Sub-Pane: 1-ON-1 TUITION SESSIONS (WITH PAGINATION) -->
                        <div class="tab-pane fade" id="stab-pane-tuitions" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 fs-13">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Subject</th>
                                            <th>Curriculum & Grade</th>
                                            <th>Personal Tutor</th>
                                            <th>Hourly Fee / Rate</th>
                                            <th>Class Schedule</th>
                                            <th class="text-end pe-3">Classroom / Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($individualTuitions as $t)
                                            @php
                                                $studentSched = $t->getFormattedScheduleForTimezone($studentDetail->timezone, $studentDetail->country);
                                                $effMeet = $t->effective_meet_link;
                                                $meetLink = $effMeet?->meet_link;
                                            @endphp
                                            <tr>
                                                <td class="ps-3">
                                                    <div class="fw-bold text-dark fs-14">{{ $t->subjects }}</div>
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle fs-10 mt-1">1-on-1 Tuition</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border me-1">{{ $t->curriculum }}</span>
                                                    <span class="badge bg-light text-primary border">{{ $t->grade }}</span>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark fs-13">{{ $t->faculty->user->name ?? ($t->faculty->faculty_code ?? 'Tutor Assigned') }}</div>
                                                    @if($t->faculty)
                                                        <small class="text-muted fs-11">{{ $t->faculty->qualification ?? '' }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!empty($t->hourly_fee) && floatval($t->hourly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($t->hourly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ hr</small>
                                                    @elseif(!empty($t->monthly_fee) && floatval($t->monthly_fee) > 0)
                                                        <span class="fw-bold text-success fs-13">₹{{ number_format(floatval($t->monthly_fee), 2) }}</span>
                                                        <small class="text-muted d-block fs-11">/ month</small>
                                                    @else
                                                        <span class="text-muted fs-12">Standard</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-12 py-1 px-2">
                                                        <i class="ti ti-clock me-1"></i>{{ $studentSched }}
                                                    </span>
                                                    @if($studentSched !== $t->formatted_schedule)
                                                        <div class="text-muted fs-11 mt-1">
                                                            <i class="ti ti-world me-0.5 text-secondary"></i> Tutor: {{ $t->formatted_schedule }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    @if(!empty($meetLink))
                                                        <a href="{{ $meetLink }}" target="_blank" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center py-1 px-2.5 fs-12 fw-semibold">
                                                            <i class="ti ti-video me-1"></i> Join Class
                                                        </a>
                                                    @else
                                                        <span class="badge bg-light text-muted border fs-11 py-1 px-2">Link Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    <i class="ti ti-user-off fs-24 d-block mb-1 text-secondary"></i>
                                                    You are not enrolled in any individual 1-on-1 tuition classes.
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
                                        <span class="fw-semibold text-dark">{{ $individualTuitions->total() }}</span> sessions
                                    </div>
                                    <div>
                                        {{ $individualTuitions->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if(isset($extraHourAssignments) && $extraHourAssignments->isNotEmpty())
                            <!-- Sub-Pane: EXTRA HOURS ONLY -->
                            <div class="tab-pane fade" id="stab-pane-extra" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 fs-13">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3">Type</th>
                                                <th>Subject / Tuition</th>
                                                <th>Day & Time Slot</th>
                                                <th>Assigned Tutor</th>
                                                <th>Frequency</th>
                                                <th>Purpose / Notes</th>
                                                <th class="text-end pe-3">Classroom / Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($extraHourAssignments as $ea)
                                                @php
                                                    $ts = $ea->tuitionSubject;
                                                    $meetLink = $ts?->effective_meet_link?->meet_link;
                                                @endphp
                                                <tr>
                                                    <td class="ps-3">
                                                        <span class="badge text-white fs-11 px-2 py-1" style="background:#7c3aed !important;">
                                                            <i class="ti ti-clock-plus me-1"></i> Extra Hour
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-dark fs-14">{{ $ts ? $ts->subjects : 'Extra Session' }}</div>
                                                        <small class="text-muted">{{ $ts?->curriculum }} &bull; {{ $ts?->grade }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border fs-12 py-1 px-2">
                                                            <i class="ti ti-clock me-1 text-primary"></i>{{ $ea->day }} ({{ $ea->time_slot }})
                                                        </span>
                                                        @if($ea->date)
                                                            <small class="text-muted d-block mt-0.5 fs-11">Date: {{ $ea->date->format('d M Y') }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold text-dark fs-13">{{ $ea->faculty?->user?->name ?? 'Assigned Tutor' }}</div>
                                                        <small class="text-muted fs-11">{{ $ea->faculty?->qualification ?? '' }}</small>
                                                    </td>
                                                    <td>
                                                        @if($ea->assignment_type === 'recurring')
                                                            <span class="badge bg-purple-subtle text-purple border border-purple-subtle fs-11 px-2 py-0.5" style="background:#f4f3ff; color:#6941c6; border-color:#e9d7fe;">
                                                                <i class="ti ti-repeat me-1"></i> Weekly Recurring
                                                            </span>
                                                        @else
                                                            <span class="badge bg-light text-secondary border fs-11 px-2 py-0.5">
                                                                <i class="ti ti-calendar me-1"></i> Single Session
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="text-muted fs-12">{{ $ea->notes ?: 'Extra Class' }}</span>
                                                    </td>
                                                    <td class="text-end pe-3">
                                                        @if(!empty($meetLink))
                                                            <a href="{{ $meetLink }}" target="_blank" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center py-1 px-2.5 fs-12 fw-semibold">
                                                                <i class="ti ti-video me-1"></i> Join Class
                                                            </a>
                                                        @else
                                                            <span class="badge bg-light text-muted border fs-11 py-1 px-2">Link Pending</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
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
    // Instant Search for Student List View
    // ----------------------------------------------------
    const searchInput = document.getElementById('studentClassListSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#tableStudentAllOngoing tbody tr.student-search-row');
            rows.forEach(r => {
                const text = r.getAttribute('data-search-text') || '';
                r.style.display = (q === '' || text.includes(q)) ? '' : 'none';
            });
        });
    }

    // ----------------------------------------------------
    // Rich Popovers for Student Calendar View (Dynamic sizing based on faculty/batch name)
    // ----------------------------------------------------
    const popoverElements = document.querySelectorAll('.has-schedule-popover');
    popoverElements.forEach(function (card) {
        const popoverId = card.getAttribute('data-popover-id');
        const popoverTemplate = document.getElementById(popoverId);
        if (!popoverTemplate) return;

        const contentHtml = popoverTemplate.innerHTML;
        const sizeClass = card.getAttribute('data-popover-size-class') || 'popover-size-md';

        const popover = new bootstrap.Popover(card, {
            content: contentHtml,
            html: true,
            trigger: 'manual',
            container: 'body',
            placement: 'auto',
            customClass: `modern-schedule-popover ${sizeClass} shadow-lg`
        });

        let hoverTimer;

        function showPopover() {
            clearTimeout(hoverTimer);
            popoverElements.forEach(other => {
                if (other !== card) {
                    const inst = bootstrap.Popover.getInstance(other);
                    if (inst) inst.hide();
                }
            });
            popover.show();

            const tip = popover.tip || (popover.getTipElement ? popover.getTipElement() : null);
            if (tip) {
                if (sizeClass && !tip.classList.contains(sizeClass)) {
                    tip.classList.add(sizeClass);
                }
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
        card.addEventListener('click', function (e) {
            e.stopPropagation();
            const tip = popover.tip || (popover.getTipElement ? popover.getTipElement() : null);
            if (tip && tip.classList.contains('show')) {
                hidePopover();
            } else {
                showPopover();
            }
        });
    });

    // Dismiss popovers when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.has-schedule-popover') && !e.target.closest('.modern-schedule-popover')) {
            popoverElements.forEach(other => {
                const inst = bootstrap.Popover.getInstance(other);
                if (inst) inst.hide();
            });
        }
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
    background-color: #2563eb !important;
    color: #ffffff !important;
    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.25);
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

/* Popover dynamic sizing based on faculty name / batch name */
.modern-schedule-popover {
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 16px 36px -6px rgba(15, 23, 42, 0.18), 0 8px 12px -6px rgba(15, 23, 42, 0.08) !important;
    z-index: 9999;
}

.modern-schedule-popover.popover-size-sm {
    --bs-popover-max-width: 330px !important;
    max-width: min(92vw, 330px) !important;
    min-width: 295px !important;
}

.modern-schedule-popover.popover-size-md {
    --bs-popover-max-width: 375px !important;
    max-width: min(92vw, 375px) !important;
    min-width: 330px !important;
}

.modern-schedule-popover.popover-size-lg {
    --bs-popover-max-width: 430px !important;
    max-width: min(92vw, 430px) !important;
    min-width: 375px !important;
}

.modern-schedule-popover.popover-size-xl {
    --bs-popover-max-width: 495px !important;
    max-width: min(92vw, 495px) !important;
    min-width: 430px !important;
}

.modern-schedule-popover .popover-body {
    padding: 1.05rem 1.25rem 1.15rem 1.3rem;
    max-width: 100% !important;
}
</style>
@endsection
