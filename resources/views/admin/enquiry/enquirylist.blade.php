@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-mail-opened me-2 text-primary"></i>Enquiry Management</h4>
            <p class="text-muted fs-13 mb-0">View, search, filter and manage student demo class and course enquiries.</p>
        </div>
        <div>
            <a href="{{ route('admin.enquiry.create') }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-circle-plus me-1 fs-18"></i> Create Enquiry
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Tabs (Reference Underline Tabs with Soft Pill Badges) -->
    <div class="mb-3">
        <ul class="nav custom-underline-tabs" id="enquiryStatusTabs">
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ !request('status') || request('status') === '' ? 'active' : '' }}" 
                        data-status="">
                    <i class="ti ti-layout-grid fs-16"></i> All Enquiries
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-blue {{ request('status') === 'new' ? 'active' : '' }}" 
                        data-status="new">
                    <i class="ti ti-sparkles fs-16"></i> New
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['new'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-orange {{ request('status') === 'followup' ? 'active' : '' }}" 
                        data-status="followup">
                    <i class="ti ti-phone-call fs-16"></i> Followup
                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['followup'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ request('status') === 'completed' ? 'active' : '' }}" 
                        data-status="completed">
                    <i class="ti ti-circle-check fs-16"></i> Completed
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['completed'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-red {{ request('status') === 'cancelled' ? 'active' : '' }}" 
                        data-status="cancelled">
                    <i class="ti ti-circle-x fs-16"></i> Cancelled
                    <span class="tab-pill-badge badge-red">{{ $statusCounts['cancelled'] ?? 0 }}</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Completed Sub-Tabs (Application Status: ALL, PENDING, RECEIVED, JOINED, CANCELLED) -->
    <style>
        .custom-sub-pills .btn-sub-tab {
            border: 1px solid #dee2e6;
            background-color: #f8f9fa;
            color: #495057;
            border-radius: 20px;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .custom-sub-pills .btn-sub-tab:hover {
            background-color: #e9ecef;
            color: #212529;
        }
        .custom-sub-pills .btn-sub-tab.active {
            background-color: #0d6efd !important;
            color: #ffffff !important;
            border-color: #0d6efd !important;
        }
        .custom-sub-pills .btn-sub-tab.active .badge {
            background-color: #ffffff !important;
            color: #0d6efd !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-pending.active {
            background-color: #ffc107 !important;
            color: #212529 !important;
            border-color: #ffc107 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-pending.active .badge {
            background-color: #212529 !important;
            color: #ffffff !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-received.active {
            background-color: #0dcaf0 !important;
            color: #ffffff !important;
            border-color: #0dcaf0 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-received.active .badge {
            background-color: #ffffff !important;
            color: #0dcaf0 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-joined.active {
            background-color: #198754 !important;
            color: #ffffff !important;
            border-color: #198754 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-joined.active .badge {
            background-color: #ffffff !important;
            color: #198754 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-cancelled.active {
            background-color: #dc3545 !important;
            color: #ffffff !important;
            border-color: #dc3545 !important;
        }
        .custom-sub-pills .btn-sub-tab.tab-sub-cancelled.active .badge {
            background-color: #ffffff !important;
            color: #dc3545 !important;
        }
    </style>
    <div id="completedSubTabsWrap" class="p-3 bg-white rounded shadow-sm border mb-3" style="{{ request('status') === 'completed' ? 'display: block;' : 'display: none;' }}">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="ti ti-git-fork fs-18 text-primary"></i>
                <span class="fw-bold text-dark fs-13">Completed Application Status:</span>
            </div>
            <div class="nav nav-pills custom-sub-pills gap-2" id="completedSubTabs">
                <button type="button" 
                        class="nav-link btn-sub-tab py-1 px-3 fs-12 fw-semibold {{ !request('app_status') || request('app_status') === '' || request('app_status') === 'all' ? 'active' : '' }}" 
                        data-app-status="">
                    <i class="ti ti-layout-grid me-1"></i> All
                    <span class="badge rounded-pill bg-secondary ms-1">{{ $statusCounts['completed_all'] ?? 0 }}</span>
                </button>
                <button type="button" 
                        class="nav-link btn-sub-tab py-1 px-3 fs-12 fw-semibold tab-sub-pending {{ request('app_status') === 'pending' ? 'active' : '' }}" 
                        data-app-status="pending">
                    <i class="ti ti-clock me-1"></i> Pending
                    <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle ms-1">{{ $statusCounts['completed_pending'] ?? 0 }}</span>
                </button>
                <button type="button" 
                        class="nav-link btn-sub-tab py-1 px-3 fs-12 fw-semibold tab-sub-received {{ request('app_status') === 'received' || request('app_status') === 'new' ? 'active' : '' }}" 
                        data-app-status="received">
                    <i class="ti ti-sparkles me-1"></i> Received
                    <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle ms-1">{{ $statusCounts['completed_received'] ?? 0 }}</span>
                </button>
                <button type="button" 
                        class="nav-link btn-sub-tab py-1 px-3 fs-12 fw-semibold tab-sub-joined {{ request('app_status') === 'joined' ? 'active' : '' }}" 
                        data-app-status="joined">
                    <i class="ti ti-circle-check me-1"></i> Joined
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle ms-1">{{ $statusCounts['completed_joined'] ?? 0 }}</span>
                </button>
                <button type="button" 
                        class="nav-link btn-sub-tab py-1 px-3 fs-12 fw-semibold tab-sub-cancelled {{ request('app_status') === 'cancelled' || request('app_status') === 'not_joined' ? 'active' : '' }}" 
                        data-app-status="cancelled">
                    <i class="ti ti-circle-x me-1"></i> Cancelled
                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle ms-1">{{ $statusCounts['completed_cancelled'] ?? 0 }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Toolbar & Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form id="filter-form" class="row g-3 align-items-center">
                <!-- Hidden Status Field controlled by Status Tabs -->
                <input type="hidden" id="filter-status" name="status" value="{{ request('status') }}">
                <input type="hidden" id="filter-app-status" name="app_status" value="{{ request('app_status') }}">

                <!-- Text Search Filter -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Search Enquiry</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" 
                               id="filter-search" 
                               name="search" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="Search ID (RSENQ-0000001), Student, Phone..." 
                               value="{{ request('search') }}" 
                               autocomplete="off">
                    </div>
                </div>

                <!-- Start Date Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">From Date</label>
                    <input type="date" 
                           id="filter-start-date" 
                           name="start_date" 
                           class="form-control form-select-sm" 
                           value="{{ request('start_date') }}">
                </div>

                <!-- End Date Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">To Date</label>
                    <input type="date" 
                           id="filter-end-date" 
                           name="end_date" 
                           class="form-control form-select-sm" 
                           value="{{ request('end_date') }}">
                </div>

                <!-- Filter Actions -->
                <div class="col-md-2 d-flex align-items-end mt-4">
                    <button type="button" id="reset-filters-btn" class="btn btn-sm btn-outline-secondary w-100 d-inline-flex align-items-center justify-content-center">
                        <i class="ti ti-rotate-clockwise me-1"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Enquiry List Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-list-check me-2 text-primary"></i> Enquiry Submissions List
            </h5>
        </div>
        <div class="card-body p-0" id="enquiry-table-container">
            @include('admin.enquiry.partials.table_content')
        </div>
    </div>
</div>

<!-- Followup Modal (Matching User Design) -->
<div class="modal fade" id="followupModal" tabindex="-1" aria-labelledby="followupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg p-2" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center text-white rounded-3 fs-20 flex-shrink-0" style="width: 44px; height: 44px; background-color: #8c6239;">
                        <i class="ti ti-phone-call"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16" id="followupModalTitle">
                            Are you sure you want to change status to "Followup"?
                        </h5>
                        <small class="text-muted fs-12 d-block mt-1" id="followupModalSubTitle">
                            Enquiry Details
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="followupModalForm" method="POST" action="">
                @csrf
                <div class="modal-body pt-3 pb-2 px-3">
                    <div class="mb-3">
                        <label for="modalFollowupNote" class="form-label fw-bold fs-13 text-dark">
                            Followup Note <span class="text-muted fw-normal">(Optional)</span>
                        </label>
                        <textarea name="followup_note" 
                                  id="modalFollowupNote" 
                                  class="form-control fs-14" 
                                  rows="3" 
                                  placeholder="Enter follow-up note..." 
                                  style="border-radius: 10px; border: 1px solid #d0c0b0;"></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="modalNextFollowupDate" class="form-label fw-bold fs-13 text-dark">
                            Next Followup Date <span class="text-muted fw-normal fs-12" id="allowedDateRange">(Allowed: {{ date('Y-m-d') }} onwards)</span>
                        </label>
                        <input type="date" 
                               name="next_followup_date" 
                               id="modalNextFollowupDate" 
                               class="form-control fs-14" 
                               style="border-radius: 10px; border: 1px solid #d0c0b0;" 
                               value="{{ date('Y-m-d') }}" 
                               required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2 pb-3 px-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn px-4 fw-semibold border" data-bs-dismiss="modal" style="border-radius: 10px; color: #4a3828; border-color: #d0c0b0 !important;">Cancel</button>
                    <button type="submit" class="btn text-white px-4 fw-semibold" style="background-color: #8c6239; border-color: #8c6239; border-radius: 10px;">Yes, Change</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX Live Filter & Tab Switching Script -->
<script class="dynamic-script">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('filter-search');
        const statusHiddenInput = document.getElementById('filter-status');
        const appStatusHiddenInput = document.getElementById('filter-app-status');
        const startDateInput = document.getElementById('filter-start-date');
        const endDateInput = document.getElementById('filter-end-date');
        const resetBtn = document.getElementById('reset-filters-btn');
        const tableContainer = document.getElementById('enquiry-table-container');
        const tabButtons = document.querySelectorAll('#enquiryStatusTabs .nav-link');
        const completedSubTabsWrap = document.getElementById('completedSubTabsWrap');
        const subTabButtons = document.querySelectorAll('#completedSubTabs .btn-sub-tab');
        let filterTimer = null;

        function fetchEnquiries(url) {
            tableContainer.style.opacity = '0.5';

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                tableContainer.innerHTML = html;
                tableContainer.style.opacity = '1';
            })
            .catch(error => {
                console.error('Error fetching enquiries:', error);
                tableContainer.style.opacity = '1';
            });
        }

        function triggerFilter() {
            const params = new URLSearchParams();
            if (searchInput.value.trim() !== '') params.append('search', searchInput.value.trim());
            if (statusHiddenInput.value !== '') params.append('status', statusHiddenInput.value);
            if (statusHiddenInput.value === 'completed' && appStatusHiddenInput.value !== '') {
                params.append('app_status', appStatusHiddenInput.value);
            }
            if (startDateInput.value !== '') params.append('start_date', startDateInput.value);
            if (endDateInput.value !== '') params.append('end_date', endDateInput.value);

            const fetchUrl = `{{ route('admin.enquiry.index') }}?${params.toString()}`;
            fetchEnquiries(fetchUrl);
        }

        // Main Tab click listener
        tabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                tabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const statusVal = this.getAttribute('data-status');
                statusHiddenInput.value = statusVal;

                if (statusVal === 'completed') {
                    if (completedSubTabsWrap) completedSubTabsWrap.style.display = 'block';
                } else {
                    if (completedSubTabsWrap) completedSubTabsWrap.style.display = 'none';
                    if (appStatusHiddenInput) appStatusHiddenInput.value = '';
                    subTabButtons.forEach(sb => sb.classList.remove('active'));
                    if (subTabButtons[0]) subTabButtons[0].classList.add('active');
                }

                triggerFilter();
            });
        });

        // Completed Sub-Tab click listener
        subTabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                subTabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const appStatusVal = this.getAttribute('data-app-status');
                if (appStatusHiddenInput) appStatusHiddenInput.value = appStatusVal;

                triggerFilter();
            });
        });

        // Search Input Debounce
        searchInput.addEventListener('input', function () {
            clearTimeout(filterTimer);
            filterTimer = setTimeout(triggerFilter, 300);
        });

        // Date Inputs Instant Trigger
        startDateInput.addEventListener('change', triggerFilter);
        endDateInput.addEventListener('change', triggerFilter);

        // Reset Filters Button
        resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            statusHiddenInput.value = '';
            if (appStatusHiddenInput) appStatusHiddenInput.value = '';
            startDateInput.value = '';
            endDateInput.value = '';

            tabButtons.forEach(b => b.classList.remove('active'));
            if (tabButtons[0]) tabButtons[0].classList.add('active');

            if (completedSubTabsWrap) completedSubTabsWrap.style.display = 'none';
            subTabButtons.forEach(sb => sb.classList.remove('active'));
            if (subTabButtons[0]) subTabButtons[0].classList.add('active');

            fetchEnquiries(`{{ route('admin.enquiry.index') }}`);
        });

        // Pagination Links AJAX Click Handler
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                const url = link.getAttribute('href');
                if (url) {
                    fetchEnquiries(url);
                }
            }
        });

        // Event listener for opening Followup Modal from table button
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.open-followup-modal');
            if (btn) {
                const actionUrl = btn.getAttribute('data-action-url');
                const enquiryCode = btn.getAttribute('data-enquiry-code');
                const studentName = btn.getAttribute('data-student-name');
                const latestNote = btn.getAttribute('data-latest-note');
                const latestDate = btn.getAttribute('data-latest-date');

                const form = document.getElementById('followupModalForm');
                const subTitle = document.getElementById('followupModalSubTitle');
                const noteInput = document.getElementById('modalFollowupNote');
                const dateInput = document.getElementById('modalNextFollowupDate');

                if (form) form.action = actionUrl;
                if (subTitle) subTitle.textContent = `${enquiryCode} - ${studentName}`;
                if (noteInput) noteInput.value = latestNote || '';
                if (dateInput) dateInput.value = latestDate || '{{ date("Y-m-d") }}';
            }
        });
    });
</script>
@endsection
