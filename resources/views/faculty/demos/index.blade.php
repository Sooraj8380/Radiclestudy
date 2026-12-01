@extends('faculty.layout')

@section('styles')
<!-- FullCalendar CSS -->
<link rel="stylesheet" href="{{ asset('admin_assets/plugins/fullcalendar/fullcalendar.min.css') }}">
<style>
    /* Custom Styling for Demo Classes */
    .demo-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #eaecf0;
    }
    .demo-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    }
    .demo-meet-link-box {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12.5px;
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
    }
    .badge-soft-success {
        background-color: #ecfdf5 !important;
        color: #047857 !important;
        border: 1px solid #a7f3d0 !important;
    }
    .badge-soft-primary {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe !important;
    }
    .badge-soft-warning {
        background-color: #fffbeb !important;
        color: #b45309 !important;
        border: 1px solid #fde68a !important;
    }
    .badge-soft-danger {
        background-color: #fef2f2 !important;
        color: #b91c1c !important;
        border: 1px solid #fecaca !important;
    }
    .badge-soft-secondary {
        background-color: #f1f5f9 !important;
        color: #475467 !important;
        border: 1px solid #e2e8f0 !important;
    }
    /* FullCalendar customizations */
    #calendar {
        min-height: 650px;
    }
    .fc .fc-toolbar.fc-header-toolbar {
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .fc .fc-button-primary {
        background-color: #ffffff;
        border-color: #e2e8f0;
        color: #334155;
        font-weight: 600;
        font-size: 13px;
        padding: 0.4rem 0.85rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }
    .fc .fc-button-primary:hover,
    .fc .fc-button-primary:focus {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #ffffff;
    }
    .fc-event {
        cursor: pointer;
        border-radius: 6px !important;
        padding: 2px 6px;
        font-size: 11.5px;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        transition: transform 0.15s ease;
    }
    .fc-event:hover {
        transform: scale(1.02);
    }
    .fc-col-header-cell-cushion {
        font-weight: 700;
        color: #475467;
        font-size: 13px;
        padding: 8px 4px !important;
    }
    .fc-daygrid-day-number {
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        padding: 6px 8px !important;
    }
</style>
@endsection

@section('content')
<div class="content p-3 p-md-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
           
            <h4 class="fw-bold mb-1">
                <i class="ti ti-device-laptop me-2 text-warning fs-24"></i>Demo Classes & Links
            </h4>
            <p class="text-muted fs-13 mb-0">View student demo sessions, copy meeting links, and manage upcoming schedules.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('faculty.calendar') }}" class="btn btn-outline-primary btn-sm fw-semibold">
                <i class="ti ti-calendar me-1"></i> Master Calendar
            </a>
            <a href="{{ route('faculty.meetings.index') }}" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="ti ti-video me-1"></i> Classrooms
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
            <div class="card border-0 shadow-sm p-3 demo-stat-card bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Demo Classes</span>
                        <h3 class="fw-bold mb-0 text-dark mt-1">{{ $statusCounts['all'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="ti ti-device-laptop fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 demo-stat-card bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Today's Demos</span>
                        <h3 class="fw-bold mb-0 text-success mt-1">{{ $statusCounts['today'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="ti ti-calendar-event fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 demo-stat-card bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Upcoming Demos</span>
                        <h3 class="fw-bold mb-0 text-primary mt-1">{{ $statusCounts['upcoming'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="ti ti-clock-play fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 demo-stat-card bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Completed Demos</span>
                        <h3 class="fw-bold mb-0 text-info mt-1">{{ $statusCounts['completed'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-info-subtle text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                        <i class="ti ti-circle-check fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRIMARY TABS: LIST & CALENDAR WISE -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <ul class="nav nav-pills custom-view-switcher p-1 bg-light rounded-3 border" id="demoViewTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeView !== 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2 px-3.5 py-2 fw-semibold fs-13"
                                id="list-tab-btn"
                                data-bs-toggle="pill"
                                data-bs-target="#list-view-pane"
                                type="button"
                                role="tab"
                                aria-controls="list-view-pane"
                                aria-selected="{{ $activeView !== 'calendar' ? 'true' : 'false' }}">
                            <i class="ti ti-list-details fs-17"></i>
                            <span>List View</span>
                            <span class="badge bg-primary text-white rounded-pill fs-11 px-2 ms-1">{{ $demos->total() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeView === 'calendar' ? 'active' : '' }} d-inline-flex align-items-center gap-2 px-3.5 py-2 fw-semibold fs-13"
                                id="calendar-tab-btn"
                                data-bs-toggle="pill"
                                data-bs-target="#calendar-view-pane"
                                type="button"
                                role="tab"
                                aria-controls="calendar-view-pane"
                                aria-selected="{{ $activeView === 'calendar' ? 'true' : 'false' }}">
                            <i class="ti ti-calendar-event fs-17"></i>
                            <span>Calendar Wise</span>
                            <span class="badge bg-secondary text-white rounded-pill fs-11 px-2 ms-1">{{ $calendarEvents->count() }}</span>
                        </button>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 text-muted fs-12">
                    <i class="ti ti-info-circle text-primary fs-16"></i>
                    <span>Click <strong>View Details</strong> to view full student information and meeting room link.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB PANES -->
    <div class="tab-content" id="demoMainTabContent">

        <!-- ========================================== -->
        <!-- TAB 1: LIST VIEW                          -->
        <!-- ========================================== -->
        <div class="tab-pane fade {{ $activeView !== 'calendar' ? 'show active' : '' }}" id="list-view-pane" role="tabpanel" aria-labelledby="list-tab-btn">

            <!-- Sub Filter Bar & Search -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <!-- Status Pills Filter -->
                        <ul class="nav custom-underline-tabs mb-0" id="demoStatusTabs">
                            <li class="nav-item">
                                <a href="{{ route('faculty.demos.index', array_merge(request()->except(['status', 'page']), ['view' => 'list'])) }}"
                                   class="nav-link tab-green {{ !request('status') || request('status') === 'all' ? 'active' : '' }}">
                                    <i class="ti ti-layout-grid fs-15"></i> All Demos
                                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('faculty.demos.index', array_merge(request()->except(['page']), ['status' => 'today', 'view' => 'list'])) }}"
                                   class="nav-link tab-orange {{ request('status') === 'today' ? 'active' : '' }}">
                                    <i class="ti ti-calendar fs-15"></i> Today's
                                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['today'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('faculty.demos.index', array_merge(request()->except(['page']), ['status' => 'upcoming', 'view' => 'list'])) }}"
                                   class="nav-link tab-blue {{ request('status') === 'upcoming' ? 'active' : '' }}">
                                    <i class="ti ti-clock-play fs-15"></i> Upcoming
                                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['upcoming'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('faculty.demos.index', array_merge(request()->except(['page']), ['status' => 'completed', 'view' => 'list'])) }}"
                                   class="nav-link tab-green {{ request('status') === 'completed' ? 'active' : '' }}">
                                    <i class="ti ti-circle-check fs-15"></i> Completed
                                    <span class="tab-pill-badge badge-green">{{ $statusCounts['completed'] }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('faculty.demos.index', array_merge(request()->except(['page']), ['status' => 'cancelled', 'view' => 'list'])) }}"
                                   class="nav-link tab-red {{ request('status') === 'cancelled' ? 'active' : '' }}">
                                    <i class="ti ti-circle-x fs-15"></i> Cancelled
                                    <span class="tab-pill-badge badge-red">{{ $statusCounts['cancelled'] }}</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Search & Date Filter Form -->
                        <form action="{{ route('faculty.demos.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                            <input type="hidden" name="view" value="list">
                            @if(request('status'))
                                <input type="hidden" name="status" value="{{ request('status') }}">
                            @endif

                            <div class="input-group input-group-sm" style="width: 170px;">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-calendar text-muted"></i></span>
                                <input type="date" name="date" class="form-control border-start-0 ps-1" value="{{ request('date') }}" title="Filter by specific date">
                            </div>

                            <div class="input-group input-group-sm" style="max-width: 260px;">
                                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search student, subject..." value="{{ request('search') }}">
                                @if(request('search') || request('date'))
                                    <a href="{{ route('faculty.demos.index', array_merge(request()->except(['search', 'date']), ['view' => 'list'])) }}" class="btn btn-outline-secondary border-start-0" title="Clear Filters">
                                        <i class="ti ti-x fs-12"></i>
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-sm btn-primary fw-semibold px-2.5">
                                Filter
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Demo Classes Table Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light fs-12 text-uppercase text-secondary">
                                <tr>
                                    <th class="ps-3 py-3" style="min-width: 170px;">Date & Timing</th>
                                    <th style="min-width: 200px;">Student & Enquiry</th>
                                    <th style="min-width: 220px;">Subject & Academics</th>
                                    <th style="min-width: 260px;">Google Meet Demo Link</th>
                                    <th style="min-width: 120px;">Status</th>
                                    <th class="text-end pe-3 sticky-action-col" style="min-width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody class="fs-13">
                                @forelse($demos as $demo)
                                    @php
                                        $demoDate = $demo->demo_date ? \Carbon\Carbon::parse($demo->demo_date) : null;
                                        $isToday = $demoDate && $demoDate->isToday();
                                        $isPast = $demoDate && $demoDate->isPast() && !$isToday;
                                        $enquiry = $demo->enquiry;
                                    @endphp
                                    <tr>
                                        <!-- Date & Time -->
                                        <td class="ps-3 py-3">
                                            <div class="d-flex align-items-start gap-2">
                                                <div class="rounded-3 p-2 text-center {{ $isToday ? 'bg-success-subtle text-success border border-success-subtle' : ($isPast ? 'bg-light text-muted border' : 'bg-primary-subtle text-primary border border-primary-subtle') }}" style="min-width: 52px;">
                                                    <span class="fs-11 fw-bold text-uppercase d-block">{{ $demoDate ? $demoDate->format('M') : 'N/A' }}</span>
                                                    <span class="fs-16 fw-bolder lh-1 d-block">{{ $demoDate ? $demoDate->format('d') : '--' }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13 d-flex align-items-center gap-1.5">
                                                        <span class="me-2">{{ $demoDate ? $demoDate->format('D, d M Y') : 'Date not set' }}</span>
                                                        @if($isToday)
                                                            <span class="badge bg-success text-white fs-10 px-1.5 py-0.5">TODAY</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-secondary fs-12 mt-0.5 d-flex align-items-center gap-1">
                                                        <i class="ti ti-clock fs-14 text-muted"></i>
                                                        <span class="fw-semibold text-dark me-2">{{ $demo->time_slot ?: 'Slot not specified' }}</span>
                                                        @if($demo->duration_minutes)
                                                            <span class="text-muted">({{ $demo->duration_minutes }}m)</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Student & Enquiry -->
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar avatar-sm bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13" style="width: 34px; height: 34px; min-width: 34px; background-color: #e0f2fe; color: #0369a1;">
                                                    {{ strtoupper(substr($enquiry->student_name ?? 'S', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13">
                                                        {{ $enquiry->student_name ?? 'Unknown Student' }}
                                                    </div>
                                                    <div class="text-muted fs-11 mt-0.5 d-flex align-items-center gap-1.5 flex-wrap">
                                                        @if(!empty($enquiry->enquiry_code))
                                                            <span class="badge bg-light text-secondary border font-monospace fs-10">
                                                                {{ $enquiry->enquiry_code }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Subject & Academics -->
                                        <td>
                                            <div class="d-flex flex-column gap-1.5 py-1">
                                                <span class="fw-bold text-dark fs-13 d-flex align-items-center gap-1.5">
                                                    <i class="ti ti-book-2 text-warning fs-16"></i>
                                                    {{ $demo->subject ?: 'General Subject' }}
                                                </span>
                                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                    @if(!empty($demo->grade ?: $enquiry?->grade))
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 fs-11 fw-bold">
                                                            {{ $demo->grade ?: $enquiry?->grade }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($demo->curriculum ?: $enquiry?->curriculum))
                                                        <span class="badge bg-light text-secondary border px-2 py-0.5 fs-11">
                                                            {{ $demo->curriculum ?: $enquiry?->curriculum }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Meeting Link -->
                                        <td>
                                            @if(!empty($demo->meet_link))
                                                <div class="d-flex align-items-center gap-1.5">
                                                    <a href="{{ route('faculty.demos.join', $demo->id) }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="text-primary font-monospace fs-12 text-decoration-none text-truncate d-inline-flex align-items-center gap-1"
                                                       style="max-width: 250px;"
                                                       title="Join Demo Room (Auto-switches to registered faculty Google profile): {{ $demo->meet_link }}">
                                                        <i class="ti ti-video text-success fs-15"></i>
                                                        <span>{{ $demo->meet_link }}</span>
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-danger fs-12 d-flex align-items-center gap-1">
                                                    <i class="ti ti-alert-circle"></i> No meeting link generated yet.
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Status Badge -->
                                        <td>
                                            @if($demo->status === 'completed')
                                                <span class="badge badge-soft-success d-inline-flex align-items-center gap-1 px-2.5 py-1 fs-11 fw-bold">
                                                    <i class="ti ti-circle-check fs-13"></i> Completed
                                                </span>
                                            @elseif($demo->status === 'cancelled')
                                                <span class="badge badge-soft-danger d-inline-flex align-items-center gap-1 px-2.5 py-1 fs-11 fw-bold">
                                                    <i class="ti ti-circle-x fs-13"></i> Cancelled
                                                </span>
                                            @else
                                                <span class="badge badge-soft-primary d-inline-flex align-items-center gap-1 px-2.5 py-1 fs-11 fw-bold">
                                                    <i class="ti ti-clock fs-13"></i> Scheduled
                                                </span>
                                            @endif

                                            @if(!empty($demo->notes))
                                                <div class="mt-1 text-truncate fs-11 text-muted" style="max-width: 140px;" title="{{ $demo->notes }}">
                                                    <i class="ti ti-notes text-secondary"></i> {{ $demo->notes }}
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Action -->
                                        <td class="text-end pe-3 sticky-action-col">
                                            <button type="button"
                                                    class="btn btn-sm btn-icon btn-light text-primary border view-demo-detail-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#demoDetailModal"
                                                    data-id="{{ $demo->id }}"
                                                    data-subject="{{ $demo->subject }}"
                                                    data-curriculum="{{ $demo->curriculum ?: ($enquiry?->curriculum ?? 'N/A') }}"
                                                    data-grade="{{ $demo->grade ?: ($enquiry?->grade ?? 'N/A') }}"
                                                    data-student="{{ $enquiry?->student_name ?? 'Student' }}"
                                                    data-parent="{{ $enquiry?->parent_name ?? '' }}"
                                                    data-whatsapp="{{ $enquiry?->whatsapp_number ?? '' }}"
                                                    data-code="{{ $enquiry?->enquiry_code ?? '' }}"
                                                    data-date="{{ $demoDate ? $demoDate->format('D, d M Y') : 'N/A' }}"
                                                    data-slot="{{ $demo->time_slot ?? 'N/A' }}"
                                                    data-link="{{ $demo->meet_link }}"
                                                    data-status="{{ $demo->status }}"
                                                    data-notes="{{ $demo->notes ?? '' }}"
                                                    title="View Full Demo Details">
                                                <i class="ti ti-eye fs-14"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="py-4">
                                                <div class="avatar avatar-xl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                                    <i class="ti ti-device-laptop-off fs-30 text-secondary"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark mb-1">No Demo Classes Found</h5>
                                                <p class="text-muted fs-13 mb-3">
                                                    @if(request('search') || request('status') || request('date'))
                                                        No demo sessions match your search/filter criteria.
                                                    @else
                                                        There are no demo classes assigned to your faculty profile currently.
                                                    @endif
                                                </p>
                                                @if(request('search') || request('status') || request('date'))
                                                    <a href="{{ route('faculty.demos.index', ['view' => 'list']) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                                        <i class="ti ti-refresh me-1"></i> Reset Filters
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($demos->hasPages())
                        <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span class="fs-12 text-muted">
                                Showing <strong>{{ $demos->firstItem() }}</strong> to <strong>{{ $demos->lastItem() }}</strong> of <strong>{{ $demos->total() }}</strong> demo classes
                            </span>
                            <div>
                                {{ $demos->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: CALENDAR WISE                      -->
        <!-- ========================================== -->
        <div class="tab-pane fade {{ $activeView === 'calendar' ? 'show active' : '' }}" id="calendar-view-pane" role="tabpanel" aria-labelledby="calendar-tab-btn">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="card-title fw-bold text-dark mb-0 d-flex align-items-center">
                            <i class="ti ti-calendar me-2 text-warning fs-20"></i> Interactive Demo Schedule Calendar
                        </h5>
                        <small class="text-muted fs-12">Click on any demo class event in the calendar to view student details and meeting link.</small>
                    </div>

                    <!-- Legend -->
                    <div class="d-flex align-items-center gap-3 fs-12 flex-wrap">
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-primary p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-secondary fw-semibold">Scheduled</span>
                        </span>
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-success p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-secondary fw-semibold">Completed</span>
                        </span>
                        <span class="d-inline-flex align-items-center">
                            <span class="badge bg-danger p-1 me-1.5 rounded-circle" style="width: 10px; height: 10px;"></span>
                            <span class="text-secondary fw-semibold">Cancelled</span>
                        </span>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL 1: VIEW DEMO CLASS DETAILS           -->
<!-- ========================================== -->
<div class="modal fade" id="demoDetailModal" tabindex="-1" aria-labelledby="demoDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar avatar-sm bg-warning-subtle text-warning rounded-2 d-flex align-items-center justify-content-center">
                        <i class="ti ti-device-laptop fs-18"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0" id="demoDetailModalLabel">Demo Class Details</h6>
                        <span class="text-muted fs-11" id="modalEnquiryCode">#ENQ-0000</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Status & Date Banner -->
                <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between bg-light border">
                    <div>
                        <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Date & Time Slot</span>
                        <h6 class="fw-bold text-dark mb-0 mt-0.5" id="modalDateTime">Date & Time</h6>
                    </div>
                    <span id="modalStatusBadge" class="badge bg-primary text-white fs-11 px-2.5 py-1.5 rounded-pill">Scheduled</span>
                </div>

                <!-- Academic Info (Spacious & Clean Layout) -->
                <div class="card border mb-3 shadow-none bg-light-subtle rounded-3">
                    <div class="card-body p-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-5 border-end-sm">
                                <span class="text-muted fs-11 text-uppercase fw-bold d-block mb-1.5">Subject</span>
                                <div class="fw-bold text-dark fs-15 d-flex align-items-center text-truncate" id="modalSubject">Subject</div>
                            </div>
                            <div class="col-sm-7 ps-sm-3">
                                <span class="text-muted fs-11 text-uppercase fw-bold d-block mb-1.5">Curriculum & Grade</span>
                                <div id="modalCurriculumGrade">Grade &bull; Curriculum</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student & Parent Information -->
                <div class="card border mb-3">
                    <div class="card-body p-3">
                        <h6 class="fs-12 fw-bold text-secondary text-uppercase mb-2">Student & Contact Details</h6>
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <span class="text-muted fs-12">Student Name:</span>
                            <span class="fw-bold text-dark fs-12" id="modalStudentName">-</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <span class="text-muted fs-12">Parent Name:</span>
                            <span class="fw-semibold text-dark fs-12" id="modalParentName">-</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted fs-12">WhatsApp Contact:</span>
                            <span id="modalWhatsAppBox" class="fs-12">-</span>
                        </div>
                    </div>
                </div>

                <!-- Meeting Link Box -->
                <div class="card border border-success-subtle bg-success-subtle mb-3">
                    <div class="card-body p-3">
                        <span class="fs-11 fw-bold text-success text-uppercase d-block mb-1">
                            <i class="ti ti-video me-1"></i> Google Meet Classroom Link
                        </span>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" id="modalMeetLinkInput" class="form-control bg-white font-monospace fs-12" readonly>
                            <button type="button" class="btn btn-outline-success fw-semibold copy-meet-link-btn" id="modalCopyBtn" data-link="">
                                <i class="ti ti-copy me-1"></i> Copy
                            </button>
                        </div>
                        <a href="#" target="_blank" rel="noopener noreferrer" id="modalJoinBtn" class="btn btn-success btn-sm w-100 fw-bold shadow-xs">
                            <i class="ti ti-video me-1"></i> Join Demo Class Now
                        </a>
                    </div>
                </div>

                <!-- Notes / Tutor Feedback (Shown only if notes exist) -->
                <div class="p-2.5 rounded bg-light border mt-2" id="modalNotesBox" style="display: none;">
                    <span class="text-muted fs-11 text-uppercase fw-semibold d-block mb-1">Tutor Remark / Notes:</span>
                    <p class="fs-12 text-secondary mb-0 fst-italic" id="modalNotesText"></p>
                </div>
            </div>
            <div class="modal-footer bg-light py-2.5 border-top">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- FullCalendar JS -->
<script src="{{ asset('admin_assets/plugins/fullcalendar/index.global.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Clean up any stray backdrop
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('padding-right');
    document.body.style.removeProperty('overflow');

    const calendarEventsData = @json($calendarEvents);
    let calendar = null;

    // 1. Initialize FullCalendar
    const calendarEl = document.getElementById('calendar');
    if (calendarEl) {
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            navLinks: true,
            editable: false,
            dayMaxEvents: true,
            events: calendarEventsData,
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                meridiem: 'short',
                hour12: true
            },
            eventClick: function (info) {
                const props = info.event.extendedProps;
                openDetailModalFromProps(props);
            }
        });

        // If calendar tab is initially active, render immediately
        if (document.getElementById('calendar-view-pane').classList.contains('show')) {
            calendar.render();
        }
    }

    // Move modal to <body> to prevent any CSS stacking context issues with table card
    const modalEl = document.getElementById('demoDetailModal');
    if (modalEl && modalEl.parentNode !== document.body) {
        document.body.appendChild(modalEl);
    }

    // Modal Populate Function (Safe with null-checks)
    function populateModalFields(props) {
        if (!props) return;

        const elCode = document.getElementById('modalEnquiryCode');
        if (elCode) elCode.innerText = props.enquiry_code ? `#${props.enquiry_code}` : '#ENQ-DEMO';

        const elDate = document.getElementById('modalDateTime');
        if (elDate) elDate.innerText = `${props.formatted_date || 'N/A'} (${props.time_slot || 'N/A'})`;

        const elSubject = document.getElementById('modalSubject');
        if (elSubject) elSubject.innerHTML = `<i class="ti ti-book-2 text-warning fs-18 me-1.5"></i><span>${props.subject || 'General Demo'}</span>`;

        const elCurr = document.getElementById('modalCurriculumGrade');
        if (elCurr) {
            const gradeHtml = props.grade && props.grade !== 'N/A' 
                ? `<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fs-12 fw-bold">${props.grade}</span>` 
                : '';
            const currHtml = props.curriculum && props.curriculum !== 'N/A' 
                ? `<span class="badge bg-white text-dark border px-2.5 py-1 fs-12 fw-semibold">${props.curriculum}</span>` 
                : '';
            elCurr.innerHTML = `<div class="d-flex align-items-center gap-1.5 flex-wrap">${gradeHtml} ${currHtml}</div>` || '<span class="text-muted">N/A</span>';
        }

        const elStudent = document.getElementById('modalStudentName');
        if (elStudent) elStudent.innerText = props.student_name || '-';

        const elParent = document.getElementById('modalParentName');
        if (elParent) elParent.innerText = props.parent_name || 'Not provided';

        const waBox = document.getElementById('modalWhatsAppBox');
        if (waBox) {
            if (props.whatsapp) {
                const cleanPhone = props.whatsapp.replace(/[^0-9]/g, '');
                waBox.innerHTML = `<a href="https://wa.me/${cleanPhone}" target="_blank" class="text-success fw-bold text-decoration-none"><i class="ti ti-brand-whatsapp"></i> ${props.whatsapp}</a>`;
            } else {
                waBox.innerText = 'Not provided';
            }
        }

        const statusBadge = document.getElementById('modalStatusBadge');
        if (statusBadge) {
            if (props.status === 'completed') {
                statusBadge.className = 'badge bg-success text-white fs-11 px-2.5 py-1.5 rounded-pill';
                statusBadge.innerText = 'Completed';
            } else if (props.status === 'cancelled') {
                statusBadge.className = 'badge bg-danger text-white fs-11 px-2.5 py-1.5 rounded-pill';
                statusBadge.innerText = 'Cancelled';
            } else {
                statusBadge.className = 'badge bg-primary text-white fs-11 px-2.5 py-1.5 rounded-pill';
                statusBadge.innerText = 'Scheduled';
            }
        }

        const linkInput = document.getElementById('modalMeetLinkInput');
        const copyBtn = document.getElementById('modalCopyBtn');
        const joinBtn = document.getElementById('modalJoinBtn');

        if (linkInput) linkInput.value = props.meet_link || 'No meeting link';
        if (copyBtn) copyBtn.setAttribute('data-link', props.meet_link || '');
        if (joinBtn) {
            joinBtn.setAttribute('href', props.id ? `/faculty/demos/${props.id}/join` : (props.meet_link || '#'));
            if (!props.meet_link) {
                joinBtn.classList.add('disabled');
            } else {
                joinBtn.classList.remove('disabled');
            }
        }

        const notesBox = document.getElementById('modalNotesBox');
        const notesText = document.getElementById('modalNotesText');
        if (notesBox && notesText) {
            if (props.notes && props.notes.trim()) {
                notesText.innerText = props.notes;
                notesBox.style.display = 'block';
            } else {
                notesBox.style.display = 'none';
            }
        }
    }

    // Native Bootstrap show.bs.modal listener for table buttons
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return; // Opened programmatically e.g. from calendar

            const props = {
                id: btn.getAttribute('data-id') || '',
                subject: btn.getAttribute('data-subject') || '',
                curriculum: btn.getAttribute('data-curriculum') || 'N/A',
                grade: btn.getAttribute('data-grade') || 'N/A',
                student_name: btn.getAttribute('data-student') || 'Student',
                parent_name: btn.getAttribute('data-parent') || '',
                whatsapp: btn.getAttribute('data-whatsapp') || '',
                enquiry_code: btn.getAttribute('data-code') || '',
                time_slot: btn.getAttribute('data-slot') || 'N/A',
                formatted_date: btn.getAttribute('data-date') || 'N/A',
                meet_link: btn.getAttribute('data-link') || '',
                status: btn.getAttribute('data-status') || 'scheduled',
                notes: btn.getAttribute('data-notes') || ''
            };
            populateModalFields(props);
        });

        // Safe Modal Cleanup on Close
        modalEl.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('padding-right');
            document.body.style.removeProperty('overflow');
        });
    }

    // Tab Switch Handlers - re-render calendar when switched to calendar tab
    const calendarTabBtn = document.getElementById('calendar-tab-btn');
    if (calendarTabBtn) {
        calendarTabBtn.addEventListener('shown.bs.tab', function () {
            if (calendar) {
                calendar.render();
                calendar.updateSize();
            }
            const url = new URL(window.location);
            url.searchParams.set('view', 'calendar');
            window.history.replaceState({}, '', url);
        });
    }

    const listTabBtn = document.getElementById('list-tab-btn');
    if (listTabBtn) {
        listTabBtn.addEventListener('shown.bs.tab', function () {
            const url = new URL(window.location);
            url.searchParams.set('view', 'list');
            window.history.replaceState({}, '', url);
        });
    }

    // Copy Meet Link to Clipboard Handler
    document.addEventListener('click', function (e) {
        const copyBtn = e.target.closest('.copy-meet-link-btn');
        if (!copyBtn) return;

        const link = copyBtn.getAttribute('data-link');
        if (!link) return;

        navigator.clipboard.writeText(link).then(function () {
            const originalHtml = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="ti ti-check fs-14"></i> Copied!';
            copyBtn.classList.remove('btn-outline-secondary', 'btn-outline-success');
            copyBtn.classList.add('btn-success', 'text-white');

            setTimeout(function () {
                copyBtn.innerHTML = originalHtml;
                copyBtn.classList.remove('btn-success', 'text-white');
                copyBtn.classList.add('btn-outline-secondary');
            }, 2000);
        }).catch(function (err) {
            prompt('Copy Meeting Link:', link);
        });
    });
});
</script>
@endsection
