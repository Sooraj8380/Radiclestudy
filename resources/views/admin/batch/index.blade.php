@extends('admin.layout')

@section('content')
<div class="content">
@php
    $commonHours = $commonHours ?? \App\Models\Batch::getCommonHours();
    $calendarDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
@endphp
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-stack-2 me-2 text-primary"></i>Batch Management</h4>
            <p class="text-muted fs-13 mb-0">Create, track, and manage student batches, capacity limits, subjects, and schedules.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Navigation Switcher: Tuition List, Weekly Tuition List and Batch List -->
            <ul class="nav nav-pills custom-pills-nav p-1 bg-white rounded-3 shadow-sm border d-inline-flex me-2">
                <li class="nav-item">
                    <a href="{{ route('admin.tuition.index') }}" class="nav-link text-secondary fw-semibold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-school me-2 fs-18"></i> Tuition List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.weekly_tuition.index') }}" class="nav-link text-secondary fw-semibold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-calendar-time me-2 fs-18 text-warning"></i> Weekly Tuition List
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.batches.index') }}" class="nav-link active fw-bold px-3 py-2 d-flex align-items-center">
                        <i class="ti ti-stack-2 me-2 fs-18"></i> Batch List
                    </a>
                </li>
            </ul>

            <a href="{{ route('admin.batches.create') }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold shadow-sm">
                <i class="ti ti-circle-plus me-1 fs-18"></i> Create Batch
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Tabs -->
    <div class="mb-3">
        <ul class="nav custom-underline-tabs" id="batchStatusTabs">
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-green {{ !request('status') || request('status') === '' ? 'active' : '' }}" 
                        data-status="">
                    <i class="ti ti-layout-grid fs-16"></i> All Batches
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-blue {{ request('status') === 'open' ? 'active' : '' }}" 
                        data-status="open">
                    <i class="ti ti-circle-check fs-16"></i> Open Batches
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['open'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-orange {{ request('status') === 'closed' ? 'active' : '' }}" 
                        data-status="closed">
                    <i class="ti ti-lock fs-16"></i> Closed Batches
                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['closed'] ?? 0 }}</span>
                </button>
            </li>
            <li class="nav-item">
                <button type="button" 
                        class="nav-link tab-secondary {{ request('status') === 'completed' ? 'active' : '' }}" 
                        data-status="completed">
                    <i class="ti ti-circle-check fs-16"></i> Completed Batches
                    <span class="tab-pill-badge badge-secondary">{{ $statusCounts['completed'] ?? 0 }}</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Filter Toolbar Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form id="batch-filter-form" class="row g-3 align-items-end">
                <input type="hidden" id="filter-status" name="status" value="{{ request('status') }}">

                <!-- Search Input -->
                <div class="col-md-3">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Search Batch</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" 
                               id="filter-search" 
                               name="search" 
                               class="form-control border-start-0 ps-0" 
                               placeholder="Batch ID, Name, Subject..." 
                               value="{{ request('search') }}" 
                               autocomplete="off">
                    </div>
                </div>

                <!-- Curriculum Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Curriculum</label>
                    <select name="curriculum" id="filter-curriculum" class="form-select form-select-sm">
                        <option value="">All Curriculums</option>
                        @foreach ($curriculums as $c)
                            <option value="{{ $c->name }}" {{ request('curriculum') == $c->name ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Grade Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Grade</label>
                    <select name="grade" id="filter-grade" class="form-select form-select-sm">
                        <option value="">All Grades</option>
                        @foreach ($grades as $g)
                            <option value="{{ $g->name }}" {{ request('grade') == $g->name ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subject Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Subject</label>
                    <select name="subject" id="filter-subject" class="form-select form-select-sm">
                        <option value="">All Subjects</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->subject_name }}" {{ request('subject') == $s->subject_name ? 'selected' : '' }}>
                                {{ $s->subject_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- From Date Filter -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold fs-12 mb-1 text-muted">Start Date</label>
                    <input type="date" 
                           id="filter-start-date" 
                           name="start_date" 
                           class="form-control form-select-sm" 
                           value="{{ request('start_date') }}">
                </div>

                <!-- Reset Button -->
                <div class="col-md-1">
                    <button type="button" id="reset-batch-filters-btn" class="btn btn-sm btn-outline-secondary w-100 d-inline-flex align-items-center justify-content-center" title="Reset Filters">
                        <i class="ti ti-rotate-clockwise"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Batch List Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-stack-2 me-2 text-primary"></i> Active Batches
            </h5>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-2.5 py-1">
                Max 12 Students Per Batch
            </span>
        </div>
        <div class="card-body p-0" id="batch-table-container">
            @include('admin.batch.partials.table_content')
        </div>
    </div>
</div>

<!-- Live Filter, Tab Switching & Dynamic Pagination Script -->
<script class="dynamic-script">
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('filter-search');
    const statusInput = document.getElementById('filter-status');
    const curriculumSelect = document.getElementById('filter-curriculum');
    const gradeSelect = document.getElementById('filter-grade');
    const subjectSelect = document.getElementById('filter-subject');
    const startDateInput = document.getElementById('filter-start-date');
    const resetBtn = document.getElementById('reset-batch-filters-btn');
    const tableContainer = document.getElementById('batch-table-container');
    const tabButtons = document.querySelectorAll('#batchStatusTabs .nav-link');

    let debounceTimer;

    function fetchBatches(url) {
        tableContainer.style.opacity = '0.5';
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response error');
            return response.text();
        })
        .then(html => {
            tableContainer.innerHTML = html;
            tableContainer.style.opacity = '1';
            bindBatchEvents();
        })
        .catch(error => {
            console.error('Error fetching batch list:', error);
            tableContainer.style.opacity = '1';
        });
    }

    function applyFilters() {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.append('search', searchInput.value.trim());
        if (statusInput.value) params.append('status', statusInput.value);
        if (curriculumSelect.value) params.append('curriculum', curriculumSelect.value);
        if (gradeSelect.value) params.append('grade', gradeSelect.value);
        if (subjectSelect.value) params.append('subject', subjectSelect.value);
        if (startDateInput.value) params.append('start_date', startDateInput.value);

        const fetchUrl = `{{ route('admin.batches.index') }}?${params.toString()}`;
        fetchBatches(fetchUrl);
    }

    // Live search debouncing
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(applyFilters, 300);
    });

    // Cascading for Filter Bar: Curriculum -> Grade -> Subject
    curriculumSelect.addEventListener('change', function () {
        const curr = this.value;
        gradeSelect.innerHTML = '<option value="">All Grades</option>';
        subjectSelect.innerHTML = '<option value="">All Subjects</option>';

        if (curr) {
            fetch(`{{ route('api.cascading.grades') }}?curriculum=${encodeURIComponent(curr)}`)
                .then(r => r.json())
                .then(grades => {
                    grades.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.name;
                        opt.textContent = g.name;
                        gradeSelect.appendChild(opt);
                    });
                });
        }
        applyFilters();
    });

    gradeSelect.addEventListener('change', function () {
        const curr = curriculumSelect.value;
        const grd = this.value;
        subjectSelect.innerHTML = '<option value="">All Subjects</option>';

        if (curr && grd) {
            fetch(`{{ route('api.cascading.subjects') }}?curriculum=${encodeURIComponent(curr)}&grade=${encodeURIComponent(grd)}`)
                .then(r => r.json())
                .then(subjects => {
                    subjects.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.subject_name;
                        opt.textContent = s.subject_name;
                        subjectSelect.appendChild(opt);
                    });
                });
        }
        applyFilters();
    });

    subjectSelect.addEventListener('change', applyFilters);
    startDateInput.addEventListener('change', applyFilters);

    // Tab buttons
    tabButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            statusInput.value = this.getAttribute('data-status') || '';
            applyFilters();
        });
    });

    // Reset filters
    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        statusInput.value = '';
        curriculumSelect.value = '';
        gradeSelect.innerHTML = '<option value="">All Grades</option>';
        subjectSelect.innerHTML = '<option value="">All Subjects</option>';
        startDateInput.value = '';

        tabButtons.forEach(b => b.classList.remove('active'));
        if (tabButtons[0]) tabButtons[0].classList.add('active');

        fetchBatches(`{{ route('admin.batches.index') }}`);
    });

    // AJAX pagination links
    function bindBatchEvents() {
        tableContainer.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                if (url) {
                    fetchBatches(url);
                }
            });
        });
    }

    bindBatchEvents();

    // Global Batch Status Change Handler
    window.updateBatchStatus = function (id, newStatus, code) {
        const label = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        const statusRouteTemplate = "{{ route('admin.batches.status', ':id') }}";
        const url = statusRouteTemplate.replace(':id', id);

        const isCompleted = newStatus === 'completed';
        const msg = isCompleted 
            ? `Are you sure you want to mark Batch ${code} as Completed? This will conclude the batch and automatically cancel/remove the Google Calendar event and stop daily notifications for faculty and all enrolled students.`
            : `Are you sure you want to set the status of Batch ${code} to ${label}?`;

        const doUpdate = function () {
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
                    if (window.toastr) {
                        toastr.success(data.message || `Batch status updated to ${label}.`);
                    }
                    applyFilters();
                } else {
                    if (window.toastr) {
                        toastr.error(data.message || 'Failed to update batch status.');
                    } else {
                        alert(data.message || 'Failed to update batch status.');
                    }
                }
            })
            .catch(err => {
                console.error('Error updating batch status:', err);
                if (window.toastr) {
                    toastr.error('An error occurred while updating batch status.');
                } else {
                    alert('An error occurred while updating batch status.');
                }
            });
        };

        if (window.commonConfirm) {
            window.commonConfirm({
                title: 'Change Batch Status',
                message: msg,
                confirmText: isCompleted ? '<i class="ti ti-check me-1"></i> Mark Completed & Remove Calendar' : '<i class="ti ti-check me-1"></i> Update Status',
                confirmBtnClass: isCompleted ? 'btn-secondary' : (newStatus === 'open' ? 'btn-success' : 'btn-warning'),
                iconClass: isCompleted ? 'ti ti-circle-check text-secondary' : 'ti ti-refresh text-primary',
                iconWrapBg: isCompleted ? '#f1f5f9' : '#dbeafe',
                onConfirm: doUpdate
            });
        } else if (confirm(msg)) {
            doUpdate();
        }
    };
});
</script>
@endsection
