@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-school me-2 text-primary"></i>Grade Management</h4>
            <p class="text-muted fs-13 mb-0">Manage grades/classes catalog for academic management.</p>
        </div>
        <div>
            <!-- Add Popup Form Modal Trigger Button -->
            <button type="button" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                <i class="ti ti-circle-plus me-1 fs-18"></i> Add Grade
            </button>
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

    <!-- Grade List Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-list-check me-2 text-primary"></i> Grade List
            </h5>
            <!-- Filters & Search -->
            <div class="d-flex align-items-center gap-2">
                <select id="curriculum-filter" class="form-select form-select-sm" style="max-width: 180px;">
                    <option value="">All Curriculums</option>
                    @foreach ($curriculums as $c)
                        <option value="{{ $c->id }}" {{ request('curriculum_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
                <div class="input-group input-group-sm" style="max-width: 250px;">
                    <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" 
                           id="live-search-input" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Live search grades..." 
                           value="{{ request('search') }}" 
                           autocomplete="off">
                    <button class="btn btn-outline-secondary border-start-0" type="button" id="clear-search-btn" title="Clear Search" style="display: none;">
                        <i class="ti ti-x fs-12"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0" id="grade-table-container">
            @include('admin.grade.partials.table_content')
        </div>
    </div>
</div>

<!-- Add Grade Popup Form Modal -->
<div class="modal fade text-start" id="addGradeModal" tabindex="-1" aria-labelledby="addGradeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white fs-16" id="addGradeModalLabel">
                    <i class="ti ti-square-plus me-1"></i> Add New Grade
                </h5>
                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
            </div>
            <form action="{{ route('admin.grade.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Curriculum Select Field -->
                    <div class="mb-3">
                        <label for="add_curriculum_id" class="form-label fw-semibold">
                            Curriculum <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="ti ti-notebook"></i></span>
                            <select name="curriculum_id" 
                                    id="add_curriculum_id" 
                                    class="form-select @error('curriculum_id') is-invalid @enderror" 
                                    required>
                                <option value="">Select Curriculum</option>
                                @foreach ($curriculums as $c)
                                    <option value="{{ $c->id }}" {{ old('curriculum_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <small class="text-muted fs-11">Assign this grade to a curriculum</small>
                        @error('curriculum_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Grade Name Field -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Grade Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="ti ti-school"></i></span>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   maxlength="30"
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="e.g. Grade 1 / Class 10" 
                                   value="{{ old('name') }}" 
                                   required>
                        </div>
                        <small class="text-muted fs-11">Max 30 characters allowed</small>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer d-flex align-items-center justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="ti ti-check me-1"></i> Save Grade
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX Live Search & Pagination Script -->
<script class="dynamic-script">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('live-search-input');
        const clearBtn = document.getElementById('clear-search-btn');
        const tableContainer = document.getElementById('grade-table-container');
        let searchTimer = null;

        const curriculumFilter = document.getElementById('curriculum-filter');

        function toggleClearBtn() {
            if (searchInput.value.trim() !== '') {
                clearBtn.style.display = 'block';
            } else {
                clearBtn.style.display = 'none';
            }
        }

        function buildFilterUrl() {
            const query = encodeURIComponent(searchInput.value.trim());
            const currId = curriculumFilter ? encodeURIComponent(curriculumFilter.value) : '';
            return `{{ route('admin.grade.index') }}?search=${query}&curriculum_id=${currId}`;
        }

        function fetchGrades(url) {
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
                console.error('Error fetching grades:', error);
                tableContainer.style.opacity = '1';
            });
        }

        // Live Search Input Listener with Debounce
        searchInput.addEventListener('input', function () {
            toggleClearBtn();
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                fetchGrades(buildFilterUrl());
            }, 300);
        });

        // Curriculum Filter Change Listener
        if (curriculumFilter) {
            curriculumFilter.addEventListener('change', function () {
                fetchGrades(buildFilterUrl());
            });
        }

        // Clear Search Button Click
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            toggleClearBtn();
            fetchGrades(buildFilterUrl());
        });

        // Pagination Links AJAX Click Handler
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                const url = link.getAttribute('href');
                if (url) {
                    fetchGrades(url);
                }
            }
        });

        toggleClearBtn();
    });
</script>
@endsection
