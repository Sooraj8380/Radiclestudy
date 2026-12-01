@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-book me-2 text-primary"></i>Subject Management</h4>
            <p class="text-muted fs-13 mb-0">Create new subjects, specify name, code, class, and curriculum, and manage subject catalog.</p>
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

    <div class="row">
        <!-- Add Subject Form Column -->
        <div class="col-lg-4 col-md-12 mb-4" id="add-subject-card">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white d-flex align-items-center py-3">
                    <i class="ti ti-square-plus me-2 fs-18"></i>
                    <h5 class="card-title text-white mb-0 fs-16">Add New Subject</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.subject.store') }}" method="POST">
                        @csrf

                        <!-- Curriculum Select Box -->
                        <div class="mb-3">
                            <label for="subject_curriculum" class="form-label fw-semibold">
                                Curriculum <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-notebook"></i></span>
                                <select name="curriculum_id" 
                                        id="subject_curriculum" 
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
                            @error('curriculum_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Class / Grade Dependent Select Box -->
                        <div class="mb-3">
                            <label for="subject_grade" class="form-label fw-semibold">
                                Class / Grade <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-school"></i></span>
                                <select name="grade_id" 
                                        id="subject_grade" 
                                        class="form-select @error('grade_id') is-invalid @enderror" 
                                        {{ old('curriculum_id') ? '' : 'disabled' }}
                                        required>
                                    <option value="">{{ old('curriculum_id') ? 'Select Grade' : 'Select Curriculum first' }}</option>
                                    @if(old('curriculum_id'))
                                        @foreach ($grades->where('curriculum_id', old('curriculum_id')) as $g)
                                            <option value="{{ $g->id }}" {{ old('grade_id') == $g->id ? 'selected' : '' }}>
                                                {{ $g->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <small class="text-muted fs-11" id="subject_grade_hint">Only grades under selected curriculum will appear</small>
                            @error('grade_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subject Name -->
                        <div class="mb-3">
                            <label for="subject_name" class="form-label fw-semibold">
                                Subject Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-book-2"></i></span>
                                <input type="text" 
                                       name="subject_name" 
                                       id="subject_name" 
                                       maxlength="30"
                                       class="form-control @error('subject_name') is-invalid @enderror" 
                                       placeholder="e.g. Mathematics" 
                                       value="{{ old('subject_name') }}" 
                                       required>
                            </div>
                            <small class="text-muted fs-11">Max 30 characters</small>
                            @error('subject_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subject Code -->
                        <div class="mb-3">
                            <label for="subject_code" class="form-label fw-semibold">
                                Subject Code <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-barcode"></i></span>
                                <input type="text" 
                                       name="subject_code" 
                                       id="subject_code" 
                                       maxlength="10"
                                       class="form-control @error('subject_code') is-invalid @enderror" 
                                       placeholder="e.g. MATH101" 
                                       value="{{ old('subject_code') }}" 
                                       required>
                            </div>
                            <small class="text-muted fs-11">Max 10 characters</small>
                            @error('subject_code')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description
                            </label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3" 
                                      maxlength="100"
                                      class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Brief subject description...">{{ old('description') }}</textarea>
                            <small class="text-muted fs-11">Max 100 characters</small>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-md fw-semibold d-flex align-items-center justify-content-center">
                                <i class="ti ti-check me-2 fs-16"></i> Save Subject
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-md">
                                Clear Form
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Subject List Table Column -->
        <div class="col-lg-8 col-md-12 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-list-check me-2 text-primary"></i> Subject List
                    </h5>
                    <!-- Filter & Live Search Input -->
                    <div class="d-flex align-items-center gap-2">
                        <select id="filter-curriculum" class="form-select form-select-sm" style="max-width: 170px;">
                            <option value="">All Curriculums</option>
                            @foreach ($curriculums as $c)
                                <option value="{{ $c->id }}" {{ request('curriculum_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="input-group input-group-sm" style="max-width: 240px;">
                            <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                            <input type="text" 
                                   id="live-search-input" 
                                   class="form-control border-start-0 ps-0" 
                                   placeholder="Live search subjects..." 
                                   value="{{ request('search') }}" 
                                   autocomplete="off">
                            <button class="btn btn-outline-secondary border-start-0" type="button" id="clear-search-btn" title="Clear Search" style="display: none;">
                                <i class="ti ti-x fs-12"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0" id="subject-table-container">
                    @include('admin.subject.partials.table_content')
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Live Search, Cascading Dropdowns & Pagination Script -->
<script class="dynamic-script">
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('live-search-input');
        const clearBtn = document.getElementById('clear-search-btn');
        const filterCurriculum = document.getElementById('filter-curriculum');
        const tableContainer = document.getElementById('subject-table-container');
        let searchTimer = null;

        // Cascading Dropdown for Add Subject Form
        const addCurrSelect = document.getElementById('subject_curriculum');
        const addGradeSelect = document.getElementById('subject_grade');

        if (addCurrSelect && addGradeSelect) {
            addCurrSelect.addEventListener('change', function () {
                const curriculumId = this.value;
                addGradeSelect.innerHTML = '<option value="">Loading grades...</option>';
                addGradeSelect.disabled = true;

                if (!curriculumId) {
                    addGradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
                    addGradeSelect.disabled = true;
                    return;
                }

                fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(curriculumId)}`)
                    .then(response => response.json())
                    .then(grades => {
                        addGradeSelect.innerHTML = '';
                        if (grades && grades.length > 0) {
                            addGradeSelect.innerHTML = '<option value="">Select Grade</option>';
                            grades.forEach(grade => {
                                const opt = document.createElement('option');
                                opt.value = grade.id;
                                opt.textContent = grade.name;
                                addGradeSelect.appendChild(opt);
                            });
                            addGradeSelect.disabled = false;
                        } else {
                            addGradeSelect.innerHTML = '<option value="">No grades found for this curriculum</option>';
                            addGradeSelect.disabled = true;
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching grades:', err);
                        addGradeSelect.innerHTML = '<option value="">Error loading grades</option>';
                    });
            });
        }

        function toggleClearBtn() {
            if (searchInput.value.trim() !== '') {
                clearBtn.style.display = 'block';
            } else {
                clearBtn.style.display = 'none';
            }
        }

        function buildFilterUrl() {
            const query = encodeURIComponent(searchInput.value.trim());
            const currId = filterCurriculum ? encodeURIComponent(filterCurriculum.value) : '';
            return `{{ route('admin.subject.index') }}?search=${query}&curriculum_id=${currId}`;
        }

        function fetchSubjects(url) {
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
                initEditModalCascading();
            })
            .catch(error => {
                console.error('Error fetching subjects:', error);
                tableContainer.style.opacity = '1';
            });
        }

        // Live Search Input Listener with Debounce
        searchInput.addEventListener('input', function () {
            toggleClearBtn();
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                fetchSubjects(buildFilterUrl());
            }, 300);
        });

        // Filter Curriculum Change Listener
        if (filterCurriculum) {
            filterCurriculum.addEventListener('change', function () {
                fetchSubjects(buildFilterUrl());
            });
        }

        // Clear Search Button Click
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            toggleClearBtn();
            fetchSubjects(buildFilterUrl());
        });

        // Pagination Links AJAX Click Handler
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link) {
                e.preventDefault();
                const url = link.getAttribute('href');
                if (url) {
                    fetchSubjects(url);
                }
            }
        });

        // Handle cascading inside Edit Modals
        function initEditModalCascading() {
            document.querySelectorAll('.edit-curriculum-select').forEach(currSelect => {
                const subjectId = currSelect.dataset.subjectId;
                const gradeSelect = document.getElementById(`edit_grade_${subjectId}`);
                if (!gradeSelect) return;

                currSelect.addEventListener('change', function () {
                    const currId = this.value;
                    gradeSelect.innerHTML = '<option value="">Loading grades...</option>';
                    gradeSelect.disabled = true;

                    if (!currId) {
                        gradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
                        return;
                    }

                    fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(currId)}`)
                        .then(res => res.json())
                        .then(grades => {
                            gradeSelect.innerHTML = '';
                            if (grades && grades.length > 0) {
                                gradeSelect.innerHTML = '<option value="">Select Grade</option>';
                                grades.forEach(g => {
                                    const opt = document.createElement('option');
                                    opt.value = g.id;
                                    opt.textContent = g.name;
                                    gradeSelect.appendChild(opt);
                                });
                                gradeSelect.disabled = false;
                            } else {
                                gradeSelect.innerHTML = '<option value="">No grades found for this curriculum</option>';
                                gradeSelect.disabled = true;
                            }
                        })
                        .catch(err => {
                            console.error('Error fetching grades for edit modal:', err);
                            gradeSelect.innerHTML = '<option value="">Error loading grades</option>';
                        });
                });
            });
        }

        initEditModalCascading();
        toggleClearBtn();
    });
</script>
@endsection
