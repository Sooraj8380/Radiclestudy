@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-school me-2 text-primary"></i>Tuition Management</h4>
            <p class="text-muted fs-13 mb-0">View and manage enrolled tuition courses, current active students, and completed tuitions.</p>
        </div>
        <div>
            <!-- Navigation Switcher: Tuition List, Weekly Tuition List and Batch List -->
            <ul class="nav nav-pills custom-pills-nav p-1 bg-white rounded-3 shadow-sm border d-inline-flex">
                <li class="nav-item">
                    <a href="{{ route('admin.tuition.index') }}" class="nav-link active fw-bold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-school me-2 fs-18"></i> Tuition List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.weekly_tuition.index') }}" class="nav-link text-secondary fw-semibold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-calendar-time me-2 fs-18 text-warning"></i> Weekly Tuition List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.batches.index') }}" class="nav-link text-secondary fw-semibold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-stack-2 me-2 fs-18"></i> Batch List
                    </a>
                </li>
            </ul>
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

    <div id="tuition-ajax-alert" class="alert alert-success alert-dismissible fade show d-none align-items-center" role="alert">
        <i class="ti ti-circle-check fs-20 me-2"></i>
        <span id="tuition-ajax-alert-message"></span>
        <button type="button" class="btn-close" onclick="this.parentElement.classList.add('d-none')"></button>
    </div>

    <!-- Status & Payment Tabs -->
    <div class="mb-3">
        <ul class="nav custom-underline-tabs" id="tuitionStatusTabs">
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ (!request('status') && !request('payment_status')) || (request('status') === '' && request('payment_status') === '') ? 'active' : '' }}" 
                        data-status=""
                        data-payment-status="">
                    <i class="ti ti-layout-grid fs-16"></i> All Tuitions
                    <span class="tab-pill-badge badge-green" id="count-badge-all">{{ $statusCounts['all'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-blue {{ request('status') === 'active' ? 'active' : '' }}" 
                        data-status="active"
                        data-payment-status="">
                    <i class="ti ti-activity fs-16"></i> Current Tuitions
                    <span class="tab-pill-badge badge-blue" id="count-badge-active">{{ $statusCounts['active'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-orange {{ request('status') === 'completed' ? 'active' : '' }}" 
                        data-status="completed"
                        data-payment-status="">
                    <i class="ti ti-circle-check fs-16"></i> Completed Tuitions
                    <span class="tab-pill-badge badge-orange" id="count-badge-completed">{{ $statusCounts['completed'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-red {{ request('status') === 'dropped' ? 'active' : '' }}" 
                        data-status="dropped"
                        data-payment-status="">
                    <i class="ti ti-ban fs-16"></i> Dropped Tuitions
                    <span class="tab-pill-badge badge-red" id="count-badge-dropped">{{ $statusCounts['dropped'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-blue {{ request('payment_status') === 'paid' ? 'active' : '' }}" 
                        data-status=""
                        data-payment-status="paid">
                    <i class="ti ti-cash fs-16"></i> Paid
                    <span class="tab-pill-badge badge-blue" id="count-badge-paid">{{ $statusCounts['paid'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-red {{ request('payment_status') === 'unpaid' ? 'active' : '' }}" 
                        data-status=""
                        data-payment-status="unpaid">
                    <i class="ti ti-clock-hour-4 fs-16"></i> Unpaid
                    <span class="tab-pill-badge badge-red" id="count-badge-unpaid">{{ $statusCounts['unpaid'] ?? 0 }}</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Filter Toolbar Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form id="filter-form" class="row g-3 align-items-center">
                <!-- Hidden Filter Values controlled by Tabs -->
                <input type="hidden" id="filter-status" name="status" value="{{ request('status') }}">
                <input type="hidden" id="filter-payment-status" name="payment_status" value="{{ request('payment_status') }}">

                <!-- Text Search Filter -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Search Tuition Student</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" 
                               id="filter-search" 
                               name="search" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="Search Code, Student Name, Email, Phone..." 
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

                <!-- Reset Filter Button -->
                <div class="col-md-2 d-flex align-items-end mt-4">
                    <button type="button" id="reset-filters-btn" class="btn btn-sm btn-outline-secondary w-100 d-inline-flex align-items-center justify-content-center">
                        <i class="ti ti-rotate-clockwise me-1"></i> Reset Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tuition List Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-school me-2 text-primary"></i> Tuition Enrolments
            </h5>
        </div>
        <div class="card-body p-0" id="tuition-table-container">
            @include('admin.tuition.partials.table_content')
        </div>
    </div>
</div>

<!-- AJAX Live Filter, Status Toggle & Tab Switching Script -->
<script class="dynamic-script">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('filter-search');
        const statusInput = document.getElementById('filter-status');
        const paymentStatusInput = document.getElementById('filter-payment-status');
        const startDateInput = document.getElementById('filter-start-date');
        const endDateInput = document.getElementById('filter-end-date');
        const resetBtn = document.getElementById('reset-filters-btn');
        const tableContainer = document.getElementById('tuition-table-container');
        const tabButtons = document.querySelectorAll('#tuitionStatusTabs .nav-link');
        let filterTimer = null;

        function updateBadgeCounts() {
            const countsEl = document.getElementById('updated-counts');
            if (countsEl) {
                const all = countsEl.getAttribute('data-all');
                const active = countsEl.getAttribute('data-active');
                const completed = countsEl.getAttribute('data-completed');
                const dropped = countsEl.getAttribute('data-dropped');
                const paid = countsEl.getAttribute('data-paid');
                const unpaid = countsEl.getAttribute('data-unpaid');

                const badgeAll = document.getElementById('count-badge-all');
                const badgeActive = document.getElementById('count-badge-active');
                const badgeCompleted = document.getElementById('count-badge-completed');
                const badgeDropped = document.getElementById('count-badge-dropped');
                const badgePaid = document.getElementById('count-badge-paid');
                const badgeUnpaid = document.getElementById('count-badge-unpaid');

                if (badgeAll && all !== null) badgeAll.textContent = all;
                if (badgeActive && active !== null) badgeActive.textContent = active;
                if (badgeCompleted && completed !== null) badgeCompleted.textContent = completed;
                if (badgeDropped && dropped !== null) badgeDropped.textContent = dropped;
                if (badgePaid && paid !== null) badgePaid.textContent = paid;
                if (badgeUnpaid && unpaid !== null) badgeUnpaid.textContent = unpaid;
            }
        }

        function fetchTuitions(url) {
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
                updateBadgeCounts();
            })
            .catch(error => {
                console.error('Error fetching tuition list:', error);
                tableContainer.style.opacity = '1';
            });
        }

        function triggerFilter() {
            const params = new URLSearchParams();
            if (searchInput.value.trim() !== '') params.append('search', searchInput.value.trim());
            if (statusInput.value !== '') params.append('status', statusInput.value);
            if (paymentStatusInput.value !== '') params.append('payment_status', paymentStatusInput.value);
            if (startDateInput.value !== '') params.append('start_date', startDateInput.value);
            if (endDateInput.value !== '') params.append('end_date', endDateInput.value);

            const fetchUrl = `{{ route('admin.tuition.index') }}?${params.toString()}`;
            fetchTuitions(fetchUrl);
        }

        // Tab click listener (handles status and payment_status)
        tabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                tabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                statusInput.value = this.getAttribute('data-status') || '';
                paymentStatusInput.value = this.getAttribute('data-payment-status') || '';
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
            statusInput.value = '';
            paymentStatusInput.value = '';
            startDateInput.value = '';
            endDateInput.value = '';

            tabButtons.forEach(b => b.classList.remove('active'));
            if (tabButtons[0]) tabButtons[0].classList.add('active');

            fetchTuitions(`{{ route('admin.tuition.index') }}`);
        });

        // Pagination Links AJAX Click Handler
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                const url = link.getAttribute('href');
                if (url) {
                    fetchTuitions(url);
                }
            }
        });

        // Global status toggle handler
        window.changeTuitionStatus = function (id, newStatus) {
            const label = newStatus === 'completed' ? 'Completed' : 'Active (Current)';
            const statusRouteTemplate = "{{ route('admin.tuition.status', ':id') }}";
            const url = statusRouteTemplate.replace(':id', id);

            window.commonConfirm({
                title: 'Change Tuition Status',
                message: newStatus === 'completed'
                    ? `Are you sure you want to mark this tuition subject as Completed? This will conclude the course, remove upcoming scheduled classes from calendars, stop daily notifications, and calculate tuition fees up to today. Course notes will remain accessible to the student for revision.`
                    : `Are you sure you want to mark this tuition subject as Active (Current)?`,
                confirmText: newStatus === 'completed' ? '<i class="ti ti-check me-1"></i> Mark Completed & Remove Calendar' : '<i class="ti ti-check me-1"></i> Mark Active',
                confirmBtnClass: newStatus === 'completed' ? 'btn-success' : 'btn-primary',
                iconClass: newStatus === 'completed' ? 'ti ti-circle-check text-success' : 'ti ti-refresh text-primary',
                iconWrapBg: newStatus === 'completed' ? '#dcfce7' : '#dbeafe',
                onConfirm: function () {
                    fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ status: newStatus })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const alertBox = document.getElementById('tuition-ajax-alert');
                            const msgEl = document.getElementById('tuition-ajax-alert-message');
                            if (alertBox && msgEl) {
                                msgEl.textContent = data.message || `Status updated to ${label}.`;
                                alertBox.classList.remove('d-none');
                                setTimeout(() => alertBox.classList.add('d-none'), 4000);
                            }
                            triggerFilter();
                        } else {
                            if (window.toastr) {
                                toastr.error(data.message || 'Failed to update tuition status.');
                            } else {
                                alert(data.message || 'Failed to update tuition status.');
                            }
                        }
                    })
                    .catch(err => {
                        console.error('Error changing status:', err);
                        if (window.toastr) {
                            toastr.error('An error occurred while updating tuition status.');
                        } else {
                            alert('An error occurred while updating tuition status.');
                        }
                    });
                }
            });
        };
    });
</script>
@endsection
