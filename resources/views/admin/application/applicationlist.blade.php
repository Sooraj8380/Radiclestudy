@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-file-text me-2 text-primary"></i>Application Management</h4>
            <p class="text-muted fs-13 mb-0">View, search, filter and manage student admission and course applications.</p>
        </div>
        <div>
            <a href="{{ route('admin.application.create') }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-circle-plus me-1 fs-18"></i> Create Application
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
        <ul class="nav custom-underline-tabs" id="applicationStatusTabs">
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ !request('status') || request('status') === '' ? 'active' : '' }}" 
                        data-status="">
                    <i class="ti ti-layout-grid fs-16"></i> All Applications
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-blue {{ request('status') === 'new' ? 'active' : '' }}" 
                        data-status="new">
                    <i class="ti ti-sparkles fs-16"></i> Received
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['new'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ request('status') === 'joined' ? 'active' : '' }}" 
                        data-status="joined">
                    <i class="ti ti-user-check fs-16"></i> Joined
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['joined'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-red {{ request('status') === 'cancelled' ? 'active' : '' }}" 
                        data-status="cancelled">
                    <i class="ti ti-user-x fs-16"></i> Cancelled
                    <span class="tab-pill-badge badge-red">{{ $statusCounts['cancelled'] ?? 0 }}</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Filter Toolbar & Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form id="filter-form" class="row g-3 align-items-center">
                <!-- Hidden Status Field controlled by Status Tabs -->
                <input type="hidden" id="filter-status" name="status" value="{{ request('status') }}">

                <!-- Text Search Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Search Application / Batch</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" 
                               id="filter-search" 
                               name="search" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="Code, Student, Batch ID/Name..." 
                               value="{{ request('search') }}" 
                               autocomplete="off">
                    </div>
                </div>

                <!-- Batch Filter -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Filter by Batch</label>
                    <select name="batch_id" id="filter-batch" class="form-select form-select-sm">
                        <option value="">All Batches / Tuition Types</option>
                        <option value="has_batch" {{ request('batch_id') === 'has_batch' ? 'selected' : '' }}>👥 Any Assigned Batch</option>
                        <option value="individual" {{ request('batch_id') === 'individual' ? 'selected' : '' }}>👤 Individual (1-on-1)</option>
                        @if(isset($batches) && $batches->isNotEmpty())
                            <optgroup label="Specific Batches">
                                @foreach($batches as $b)
                                    <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>
                                        [{{ $b->batch_code }}] {{ $b->batch_name }} ({{ $b->subject }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>

                <!-- Start Date Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">From Date</label>
                    <input type="date" 
                           id="filter-start-date" 
                           name="start_date" 
                           class="form-control form-select-sm" 
                           value="{{ request('start_date') }}">
                </div>

                <!-- End Date Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">To Date</label>
                    <input type="date" 
                           id="filter-end-date" 
                           name="end_date" 
                           class="form-control form-select-sm" 
                           value="{{ request('end_date') }}">
                </div>

                <!-- Filter Actions -->
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="reset-filters-btn" class="btn btn-sm btn-outline-secondary w-100 d-inline-flex align-items-center justify-content-center">
                        <i class="ti ti-rotate-clockwise me-1"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Application List Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-list-check me-2 text-primary"></i> Application Submissions List
            </h5>
        </div>
        <div class="card-body p-0" id="application-table-container">
            @include('admin.application.partials.table_content')
        </div>
    </div>
</div>

<!-- AJAX Live Filter & Tab Switching Script -->
<script class="dynamic-script">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('filter-search');
        const statusHiddenInput = document.getElementById('filter-status');
        const batchSelect = document.getElementById('filter-batch');
        const startDateInput = document.getElementById('filter-start-date');
        const endDateInput = document.getElementById('filter-end-date');
        const resetBtn = document.getElementById('reset-filters-btn');
        const tableContainer = document.getElementById('application-table-container');
        const tabButtons = document.querySelectorAll('#applicationStatusTabs .nav-link');
        let filterTimer = null;

        function fetchApplications(url) {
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
                console.error('Error fetching applications:', error);
                tableContainer.style.opacity = '1';
            });
        }

        function triggerFilter() {
            const params = new URLSearchParams();
            if (searchInput.value.trim() !== '') params.append('search', searchInput.value.trim());
            if (statusHiddenInput.value !== '') params.append('status', statusHiddenInput.value);
            if (batchSelect && batchSelect.value !== '') params.append('batch_id', batchSelect.value);
            if (startDateInput.value !== '') params.append('start_date', startDateInput.value);
            if (endDateInput.value !== '') params.append('end_date', endDateInput.value);

            const fetchUrl = `{{ route('admin.application.index') }}?${params.toString()}`;
            fetchApplications(fetchUrl);
        }

        // Tab click listener
        tabButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                tabButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const statusVal = this.getAttribute('data-status');
                statusHiddenInput.value = statusVal;
                triggerFilter();
            });
        });

        // Search Input Debounce
        searchInput.addEventListener('input', function () {
            clearTimeout(filterTimer);
            filterTimer = setTimeout(triggerFilter, 300);
        });

        // Batch Select Trigger
        if (batchSelect) {
            batchSelect.addEventListener('change', triggerFilter);
        }

        // Date Inputs Instant Trigger
        startDateInput.addEventListener('change', triggerFilter);
        endDateInput.addEventListener('change', triggerFilter);

        // Reset Filters Button
        resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            statusHiddenInput.value = '';
            if (batchSelect) batchSelect.value = '';
            startDateInput.value = '';
            endDateInput.value = '';

            tabButtons.forEach(b => b.classList.remove('active'));
            if (tabButtons[0]) tabButtons[0].classList.add('active');

            fetchApplications(`{{ route('admin.application.index') }}`);
        });

        // Pagination Links AJAX Click Handler
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                const url = link.getAttribute('href');
                if (url) {
                    fetchApplications(url);
                }
            }
        });
    });
</script>
@endsection
