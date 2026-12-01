@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-file-text me-2 text-primary"></i>Notes & Study Materials</h4>
            <p class="text-muted fs-13 mb-0">Organize and upload PDFs, videos, documents, and links for each subject across grades and curriculums.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-primary d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                <i class="ti ti-circle-plus fs-18 me-1.5"></i><span>Add New Note</span>
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please fix the errors below:</strong>
            </div>
            <ul class="mb-0 ps-4 fs-13">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Metric Counters -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-primary-subtle text-primary me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-files fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Total Materials</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalNotesCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-info-subtle text-info me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-file-type-pdf fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Documents / PDFs</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $docCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-danger-subtle text-danger me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-video fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Video Tutorials</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $videoCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-warning-subtle text-warning me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-link fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">External Links</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $linkCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-2.5 px-3 d-flex align-items-center justify-content-between">
            <span class="fw-semibold text-dark fs-13 d-flex align-items-center">
                <i class="ti ti-filter me-1.5 text-primary"></i>Filter Notes by Curriculum, Grade & Subject
            </span>
            <button type="button" id="reset-filters-btn" class="btn btn-sm btn-link text-decoration-none text-muted py-0 px-1 fs-12">
                <i class="ti ti-refresh me-1"></i>Reset Filters
            </button>
        </div>
        <div class="card-body p-3">
            <div class="row g-2">
                <!-- Curriculum Filter -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Curriculum</label>
                    <select id="filter-curriculum" class="form-select form-select-sm">
                        <option value="">All Curriculums</option>
                        @foreach ($curriculums as $c)
                            <option value="{{ $c->id }}" {{ request('curriculum_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Grade Filter (Dependent) -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Grade / Class</label>
                    <select id="filter-grade" class="form-select form-select-sm" {{ request('curriculum_id') ? '' : 'disabled' }}>
                        <option value="">{{ request('curriculum_id') ? 'All Grades' : 'Select Curriculum first' }}</option>
                        @if(request('curriculum_id'))
                            @foreach ($grades->where('curriculum_id', request('curriculum_id')) as $g)
                                <option value="{{ $g->id }}" {{ request('grade_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Subject Filter (Dependent) -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Subject</label>
                    <select id="filter-subject" class="form-select form-select-sm" {{ request('grade_id') ? '' : 'disabled' }}>
                        <option value="">{{ request('grade_id') ? 'All Subjects' : 'Select Grade first' }}</option>
                        @if(request('grade_id'))
                            @foreach ($subjects->where('grade_id', request('grade_id')) as $s)
                                <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->subject_name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Type Filter -->
                <div class="col-md-2 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Material Type</label>
                    <select id="filter-type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="document" {{ request('type') == 'document' ? 'selected' : '' }}>📄 Document / PDF</option>
                        <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>🎥 Video</option>
                        <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>🖼️ Image / Diagram</option>
                        <option value="link" {{ request('type') == 'link' ? 'selected' : '' }}>🔗 Link / URL</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-md-1 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Status</label>
                    <select id="filter-status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Search Input -->
                <div class="col-md-3 col-sm-12">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Search</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" id="filter-search" class="form-control" placeholder="Search title, chapter, description..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary {{ request('search') ? '' : 'd-none' }}" type="button" id="clear-search-btn">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between border-bottom">
            <h5 class="card-title mb-0 fs-15 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-list me-2 text-primary"></i>All Notes & Materials List
            </h5>
            <div id="loading-spinner" class="spinner-border spinner-border-sm text-primary d-none" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div class="card-body p-0" id="notes-table-container">
            @include('admin.notes.partials.table_content', ['notes' => $notes])
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- ADD NEW NOTE MODAL                         -->
<!-- ========================================== -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-16 text-white d-flex align-items-center" id="addNoteModalLabel">
                    <i class="ti ti-square-plus me-2 fs-18"></i>Add New Note / Study Material
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.notes.store') }}" method="POST" enctype="multipart/form-data" id="addNoteForm">
                @csrf
                <div class="modal-body p-4">
                    <!-- Academic Cascading Hierarchy -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold fs-13">Curriculum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-certificate"></i></span>
                                <select name="curriculum_id" id="modal_curriculum" class="form-select @error('curriculum_id') is-invalid @enderror" required>
                                    <option value="">Select Curriculum</option>
                                    @foreach ($curriculums as $c)
                                        <option value="{{ $c->id }}" {{ old('curriculum_id') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold fs-13">Grade / Class <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-school"></i></span>
                                <select name="grade_id" id="modal_grade" class="form-select @error('grade_id') is-invalid @enderror" disabled required>
                                    <option value="">Select Curriculum first</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold fs-13">Subject <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-book-2"></i></span>
                                <select name="subject_id" id="modal_subject" class="form-select @error('subject_id') is-invalid @enderror" disabled required>
                                    <option value="">Select Grade first</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Title & Chapter -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold fs-13">Content Name / Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Chapter 3: Chemical Bonding & Molecular Structure" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold fs-13">Chapter / Topic <small class="text-muted fw-normal">(Optional)</small></label>
                            <input type="text" name="chapter" class="form-control" placeholder="e.g. Unit 3 or Module 1" value="{{ old('chapter') }}">
                        </div>
                    </div>

                    <!-- Material Type Selector -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-13">Material Type <span class="text-danger">*</span></label>
                        <div class="d-flex flex-wrap gap-2">
                            <input type="radio" class="btn-check type-radio" name="type" id="type_doc" value="document" checked>
                            <label class="btn btn-outline-primary btn-sm px-3" for="type_doc">
                                <i class="ti ti-file-text me-1"></i>Document / PDF
                            </label>

                            <input type="radio" class="btn-check type-radio" name="type" id="type_video" value="video">
                            <label class="btn btn-outline-danger btn-sm px-3" for="type_video">
                                <i class="ti ti-video me-1"></i>Video / Lesson
                            </label>

                            <input type="radio" class="btn-check type-radio" name="type" id="type_image" value="image">
                            <label class="btn btn-outline-info btn-sm px-3" for="type_image">
                                <i class="ti ti-photo me-1"></i>Image / Diagram
                            </label>

                            <input type="radio" class="btn-check type-radio" name="type" id="type_link" value="link">
                            <label class="btn btn-outline-warning btn-sm px-3" for="type_link">
                                <i class="ti ti-link me-1"></i>External Link
                            </label>
                        </div>
                    </div>

                    <!-- Dynamic File Upload or Link Section -->
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <!-- File Upload Container -->
                        <div id="file-upload-section">
                            <label class="form-label fw-semibold fs-13" id="file-upload-label">
                                Upload File <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="file" id="modal_file_input" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp,.mp4">
                            <small class="text-muted fs-11 d-block mt-1" id="file-hint">
                                Supported formats: PDF, DOC, DOCX, PPT, XLS, Images (Max: 100MB)
                            </small>
                        </div>

                        <!-- URL / Link Container -->
                        <div id="link-url-section" class="mt-2 d-none">
                            <label class="form-label fw-semibold fs-13" id="link-url-label">
                                Resource URL / Link <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-link"></i></span>
                                <input type="url" name="link_url" id="modal_link_input" class="form-control" placeholder="https://youtube.com/watch?v=... or https://drive.google.com/..." value="{{ old('link_url') }}">
                            </div>
                            <small class="text-muted fs-11 d-block mt-1" id="link-hint">
                                Paste YouTube, Google Drive, Vimeo, or web link.
                            </small>
                        </div>
                    </div>

                    <!-- Description & Status -->
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label fw-semibold fs-13">Short Description / Instructions <small class="text-muted fw-normal">(Optional)</small></label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Brief notes for students, key takeaways, homework instructions...">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold fs-13">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                <option value="active" selected>Active (Published)</option>
                                <option value="inactive">Inactive (Draft)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2.5">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="ti ti-check me-1"></i>Save & Upload Note
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- DELETE CONFIRMATION MODAL                  -->
<!-- ========================================== -->
<div class="modal fade" id="deleteNoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="avatar avatar-xl bg-danger-subtle text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <i class="ti ti-trash fs-28"></i>
                </div>
                <h5 class="fw-bold mb-1">Delete Note?</h5>
                <p class="text-muted fs-13 mb-3">Are you sure you want to delete <strong id="delete-note-title" class="text-dark"></strong>? This will permanently remove the uploaded file.</p>
                <form id="deleteNoteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger btn-sm px-3">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tableContainer = document.getElementById('notes-table-container');
    const loadingSpinner = document.getElementById('loading-spinner');
    const filterCurriculum = document.getElementById('filter-curriculum');
    const filterGrade = document.getElementById('filter-grade');
    const filterSubject = document.getElementById('filter-subject');
    const filterType = document.getElementById('filter-type');
    const filterStatus = document.getElementById('filter-status');
    const filterSearch = document.getElementById('filter-search');
    const clearSearchBtn = document.getElementById('clear-search-btn');
    const resetFiltersBtn = document.getElementById('reset-filters-btn');

    let searchTimer = null;

    // Build URL from current filters
    function buildFilterUrl() {
        const params = new URLSearchParams();
        if (filterCurriculum.value) params.set('curriculum_id', filterCurriculum.value);
        if (filterGrade.value) params.set('grade_id', filterGrade.value);
        if (filterSubject.value) params.set('subject_id', filterSubject.value);
        if (filterType.value) params.set('type', filterType.value);
        if (filterStatus.value) params.set('status', filterStatus.value);
        if (filterSearch.value.trim()) params.set('search', filterSearch.value.trim());

        return `{{ route('admin.notes.index') }}?` + params.toString();
    }

    // Fetch notes via AJAX
    function fetchNotes(url) {
        if (loadingSpinner) loadingSpinner.classList.remove('d-none');
        tableContainer.style.opacity = '0.5';

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            tableContainer.innerHTML = html;
            tableContainer.style.opacity = '1';
            if (loadingSpinner) loadingSpinner.classList.add('d-none');
        })
        .catch(err => {
            console.error('Error fetching notes:', err);
            tableContainer.style.opacity = '1';
            if (loadingSpinner) loadingSpinner.classList.add('d-none');
        });
    }

    // Filter Curriculum Cascading -> Grades
    if (filterCurriculum) {
        filterCurriculum.addEventListener('change', function () {
            const currId = this.value;
            filterGrade.innerHTML = '<option value="">Loading grades...</option>';
            filterGrade.disabled = true;
            filterSubject.innerHTML = '<option value="">Select Grade first</option>';
            filterSubject.disabled = true;

            if (!currId) {
                filterGrade.innerHTML = '<option value="">Select Curriculum first</option>';
                fetchNotes(buildFilterUrl());
                return;
            }

            fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(currId)}`)
                .then(r => r.json())
                .then(grades => {
                    filterGrade.innerHTML = '<option value="">All Grades</option>';
                    grades.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.id;
                        opt.textContent = g.name;
                        filterGrade.appendChild(opt);
                    });
                    filterGrade.disabled = false;
                    fetchNotes(buildFilterUrl());
                })
                .catch(() => {
                    filterGrade.innerHTML = '<option value="">Error loading grades</option>';
                });
        });
    }

    // Filter Grade Cascading -> Subjects
    if (filterGrade) {
        filterGrade.addEventListener('change', function () {
            const grdId = this.value;
            const currId = filterCurriculum.value;
            filterSubject.innerHTML = '<option value="">Loading subjects...</option>';
            filterSubject.disabled = true;

            if (!grdId) {
                filterSubject.innerHTML = '<option value="">Select Grade first</option>';
                fetchNotes(buildFilterUrl());
                return;
            }

            fetch(`{{ route('api.cascading.subjects') }}?curriculum_id=${encodeURIComponent(currId)}&grade_id=${encodeURIComponent(grdId)}`)
                .then(r => r.json())
                .then(subjects => {
                    filterSubject.innerHTML = '<option value="">All Subjects</option>';
                    subjects.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = s.subject_name;
                        filterSubject.appendChild(opt);
                    });
                    filterSubject.disabled = false;
                    fetchNotes(buildFilterUrl());
                })
                .catch(() => {
                    filterSubject.innerHTML = '<option value="">Error loading subjects</option>';
                });
        });
    }

    if (filterSubject) filterSubject.addEventListener('change', () => fetchNotes(buildFilterUrl()));
    if (filterType) filterType.addEventListener('change', () => fetchNotes(buildFilterUrl()));
    if (filterStatus) filterStatus.addEventListener('change', () => fetchNotes(buildFilterUrl()));

    if (filterSearch) {
        filterSearch.addEventListener('input', function () {
            if (this.value.trim()) {
                clearSearchBtn.classList.remove('d-none');
            } else {
                clearSearchBtn.classList.add('d-none');
            }
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => fetchNotes(buildFilterUrl()), 300);
        });
    }

    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function () {
            filterSearch.value = '';
            clearSearchBtn.classList.add('d-none');
            fetchNotes(buildFilterUrl());
        });
    }

    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', function () {
            filterCurriculum.value = '';
            filterGrade.innerHTML = '<option value="">Select Curriculum first</option>';
            filterGrade.disabled = true;
            filterSubject.innerHTML = '<option value="">Select Grade first</option>';
            filterSubject.disabled = true;
            filterType.value = '';
            filterStatus.value = '';
            filterSearch.value = '';
            clearSearchBtn.classList.add('d-none');
            fetchNotes(`{{ route('admin.notes.index') }}`);
        });
    }

    // Pagination Click Handler
    tableContainer.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination a');
        if (link) {
            e.preventDefault();
            const url = link.getAttribute('href');
            if (url) fetchNotes(url);
        }
    });

    // ==========================================
    // MODAL CASCADING: CURRICULUM -> GRADE -> SUBJECT
    // ==========================================
    const modalCurr = document.getElementById('modal_curriculum');
    const modalGrd = document.getElementById('modal_grade');
    const modalSubj = document.getElementById('modal_subject');

    if (modalCurr) {
        modalCurr.addEventListener('change', function () {
            const currId = this.value;
            modalGrd.innerHTML = '<option value="">Loading grades...</option>';
            modalGrd.disabled = true;
            modalSubj.innerHTML = '<option value="">Select Grade first</option>';
            modalSubj.disabled = true;

            if (!currId) {
                modalGrd.innerHTML = '<option value="">Select Curriculum first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(currId)}`)
                .then(r => r.json())
                .then(grades => {
                    modalGrd.innerHTML = '<option value="">Select Grade</option>';
                    grades.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.id;
                        opt.textContent = g.name;
                        modalGrd.appendChild(opt);
                    });
                    modalGrd.disabled = false;
                });
        });
    }

    if (modalGrd) {
        modalGrd.addEventListener('change', function () {
            const grdId = this.value;
            const currId = modalCurr.value;
            modalSubj.innerHTML = '<option value="">Loading subjects...</option>';
            modalSubj.disabled = true;

            if (!grdId) {
                modalSubj.innerHTML = '<option value="">Select Grade first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.subjects') }}?curriculum_id=${encodeURIComponent(currId)}&grade_id=${encodeURIComponent(grdId)}`)
                .then(r => r.json())
                .then(subjects => {
                    modalSubj.innerHTML = '<option value="">Select Subject</option>';
                    subjects.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = s.subject_name;
                        modalSubj.appendChild(opt);
                    });
                    modalSubj.disabled = false;
                });
        });
    }

    // ==========================================
    // TYPE RADIO SWITCHER IN MODAL
    // ==========================================
    const typeRadios = document.querySelectorAll('.type-radio');
    const fileUploadSection = document.getElementById('file-upload-section');
    const linkUrlSection = document.getElementById('link-url-section');
    const fileUploadLabel = document.getElementById('file-upload-label');
    const modalFileInput = document.getElementById('modal_file_input');
    const modalLinkInput = document.getElementById('modal_link_input');
    const fileHint = document.getElementById('file-hint');

    typeRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            const type = this.value;
            if (type === 'link') {
                fileUploadSection.classList.add('d-none');
                linkUrlSection.classList.remove('d-none');
                modalFileInput.removeAttribute('required');
                modalLinkInput.setAttribute('required', 'required');
            } else if (type === 'video') {
                // Video can accept file or URL (like YouTube/Vimeo)
                fileUploadSection.classList.remove('d-none');
                linkUrlSection.classList.remove('d-none');
                fileUploadLabel.innerHTML = 'Upload Video File <small class="text-muted fw-normal">(Optional if link provided)</small>';
                modalFileInput.accept = '.mp4,.webm,.mkv';
                fileHint.textContent = 'Supported formats: MP4, WebM (Max: 100MB)';
                modalFileInput.removeAttribute('required');
                modalLinkInput.removeAttribute('required');
            } else if (type === 'image') {
                fileUploadSection.classList.remove('d-none');
                linkUrlSection.classList.add('d-none');
                fileUploadLabel.innerHTML = 'Upload Image / Diagram <span class="text-danger">*</span>';
                modalFileInput.accept = '.jpg,.jpeg,.png,.webp';
                fileHint.textContent = 'Supported formats: JPG, PNG, WEBP (Max: 20MB)';
                modalFileInput.setAttribute('required', 'required');
                modalLinkInput.removeAttribute('required');
            } else { // document
                fileUploadSection.classList.remove('d-none');
                linkUrlSection.classList.add('d-none');
                fileUploadLabel.innerHTML = 'Upload Document / PDF <span class="text-danger">*</span>';
                modalFileInput.accept = '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt';
                fileHint.textContent = 'Supported formats: PDF, DOC, DOCX, PPT, XLS (Max: 100MB)';
                modalFileInput.setAttribute('required', 'required');
                modalLinkInput.removeAttribute('required');
            }
        });
    });

    // ==========================================
    // STATUS TOGGLE HANDLER (AJAX)
    // ==========================================
    tableContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-status-toggle');
        if (!btn) return;

        const noteId = btn.dataset.id;
        const currentStatus = btn.dataset.status;

        btn.disabled = true;
        fetch(`{{ url('admin/notes') }}/${noteId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                btn.dataset.status = data.status;
                const badge = btn.querySelector('.badge');
                if (data.status === 'active') {
                    badge.className = 'badge bg-success-subtle text-success border fs-11';
                    badge.innerHTML = '<i class="ti ti-circle-filled fs-8 me-1"></i>Active';
                    btn.className = 'btn btn-sm btn-status-toggle border-0 py-0 px-2 text-success';
                } else {
                    badge.className = 'badge bg-secondary-subtle text-secondary border fs-11';
                    badge.innerHTML = '<i class="ti ti-circle-filled fs-8 me-1"></i>Inactive';
                    btn.className = 'btn btn-sm btn-status-toggle border-0 py-0 px-2 text-secondary';
                }
            }
            btn.disabled = false;
        })
        .catch(err => {
            console.error('Error toggling status:', err);
            btn.disabled = false;
        });
    });

    // ==========================================
    // DELETE NOTE MODAL HANDLER
    // ==========================================
    tableContainer.addEventListener('click', function (e) {
        const btn = e.target.closest('.delete-note-btn');
        if (!btn) return;

        const noteId = btn.dataset.id;
        const noteTitle = btn.dataset.title;
        const deleteForm = document.getElementById('deleteNoteForm');
        const titleEl = document.getElementById('delete-note-title');

        deleteForm.action = `{{ url('admin/notes') }}/${noteId}`;
        titleEl.textContent = `"${noteTitle}"`;

        const modal = new bootstrap.Modal(document.getElementById('deleteNoteModal'));
        modal.show();
    });
});
</script>
@endpush
