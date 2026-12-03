@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-books me-2 text-primary"></i>Study Materials & Notes
            </h4>
            <p class="text-muted fs-13 mb-0">Browse, preview, and download course notes filtered strictly for your assigned curriculums, grades, and subjects.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fs-12 fw-semibold">
                <i class="ti ti-user-check me-1"></i>{{ $faculty->faculty_code ?? 'Faculty' }} Scope
            </span>
        </div>
    </div>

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

    @if (!$hasAssignments)
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-info-circle fs-24 me-3 text-warning"></i>
            <div>
                <h6 class="fw-bold mb-1 text-dark">No Curriculum or Subjects Assigned Yet</h6>
                <p class="mb-0 fs-13 text-muted">Your faculty profile doesn't have curriculums or subjects assigned. Please contact your administrator to assign your curriculum and subjects.</p>
            </div>
        </div>
    @endif

    <!-- Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-primary-subtle text-primary me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-files fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Your Materials</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $typeCounts['all'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-info-subtle text-info me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-file-type-pdf fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Documents / PDFs</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $typeCounts['document'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-danger-subtle text-danger me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-video fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Video Lessons</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $typeCounts['video'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-warning-subtle text-warning me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-link fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">External Links</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $typeCounts['link'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Type Tabs & Search Row -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <!-- Underline Tabs -->
        <ul class="nav custom-underline-tabs mb-0" id="notesTypeTabs">
            <li class="nav-item">
                <a href="{{ route('faculty.notes.index', request()->except(['type', 'page'])) }}"
                   class="nav-link tab-green {{ !request('type') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16"></i> All Notes
                    <span class="tab-pill-badge badge-green">{{ $typeCounts['all'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.notes.index', array_merge(request()->except(['page']), ['type' => 'document'])) }}"
                   class="nav-link tab-blue {{ request('type') === 'document' ? 'active' : '' }}">
                    <i class="ti ti-file-text fs-16"></i> Documents
                    <span class="tab-pill-badge badge-blue">{{ $typeCounts['document'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.notes.index', array_merge(request()->except(['page']), ['type' => 'video'])) }}"
                   class="nav-link tab-red {{ request('type') === 'video' ? 'active' : '' }}">
                    <i class="ti ti-video fs-16"></i> Videos
                    <span class="tab-pill-badge badge-red">{{ $typeCounts['video'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.notes.index', array_merge(request()->except(['page']), ['type' => 'link'])) }}"
                   class="nav-link tab-orange {{ request('type') === 'link' ? 'active' : '' }}">
                    <i class="ti ti-link fs-16"></i> Links
                    <span class="tab-pill-badge badge-orange">{{ $typeCounts['link'] }}</span>
                </a>
            </li>
        </ul>

        <!-- Fast Search Box -->
        <form action="{{ route('faculty.notes.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif
            @if(request('curriculum_id'))
                <input type="hidden" name="curriculum_id" value="{{ request('curriculum_id') }}">
            @endif
            @if(request('grade_id'))
                <input type="hidden" name="grade_id" value="{{ request('grade_id') }}">
            @endif
            @if(request('subject_id'))
                <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            @endif
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search title, chapter..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ route('faculty.notes.index', request()->except('search')) }}" class="btn btn-outline-secondary border-start-0">
                        <i class="ti ti-x fs-12"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm">Search</button>
        </form>
    </div>

    <!-- Filters Section (Curriculum, Grade, Subject) -->
    <div class="card border shadow-sm mb-4">
        <div class="card-header bg-light py-2 px-3 d-flex align-items-center justify-content-between">
            <span class="fw-semibold text-dark fs-13 d-flex align-items-center">
                <i class="ti ti-filter me-1.5 text-primary"></i>Refine by Curriculum, Grade & Subject
            </span>
            @if(request('curriculum_id') || request('grade_id') || request('subject_id') || request('search') || request('type'))
                <a href="{{ route('faculty.notes.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted py-0 px-1 fs-12">
                    <i class="ti ti-refresh me-1"></i>Reset All Filters
                </a>
            @endif
        </div>
        <div class="card-body p-3">
            <form action="{{ route('faculty.notes.index') }}" method="GET" class="row g-2 align-items-end">
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <!-- Curriculum Filter -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Curriculum</label>
                    <select name="curriculum_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All My Curriculums</option>
                        @foreach ($curriculums as $c)
                            <option value="{{ $c->id }}" {{ request('curriculum_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Grade Filter -->
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Grade / Class</label>
                    <select name="grade_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All My Grades</option>
                        @foreach ($grades as $g)
                            <option value="{{ $g->id }}" {{ request('grade_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subject Filter -->
                <div class="col-md-4 col-sm-6">
                    <label class="form-label fs-11 text-muted mb-1 fw-semibold text-uppercase">Subject</label>
                    <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All My Subjects</option>
                        @foreach ($subjects as $s)
                            <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->subject_name }} ({{ $s->class ?? ($s->grade->name ?? 'Grade') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Clear Button -->
                <div class="col-md-2 col-sm-6 d-flex gap-2">
                    <a href="{{ route('faculty.notes.index', request()->only(['type'])) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="ti ti-rotate-clockwise me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Notes Card Grid -->
    <div class="row g-3">
        @forelse ($notes as $note)
            <div class="col-xl-4 col-md-6">
                <div class="card h-100 border shadow-none hover-shadow transition-all bg-white">
                    <div class="card-body p-3 d-flex flex-column">
                        <!-- Top Header with Type Icon & Badges -->
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <div class="avatar avatar-md rounded-3 bg-light border d-flex align-items-center justify-content-center flex-shrink-0">
                                    <i class="{{ $note->type_icon }} fs-22"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <span class="badge {{ $note->type_badge_class }} border fs-10 text-uppercase px-2 py-0.5">
                                        {{ ucfirst($note->type) }}
                                    </span>
                                    <h6 class="fw-bold mb-0 text-dark fs-14 mt-1 text-truncate" title="{{ $note->title }}">
                                        {{ $note->title }}
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Hierarchy Badges -->
                        <div class="d-flex flex-wrap gap-1.5 my-2">
                            <span class="badge bg-light text-dark border fs-11 fw-medium" title="Curriculum">
                                <i class="ti ti-certificate me-1 text-primary"></i>{{ $note->curriculum->name ?? 'Curriculum' }}
                            </span>
                            <span class="badge bg-light text-dark border fs-11 fw-medium" title="Grade">
                                <i class="ti ti-school me-1 text-info"></i>{{ $note->grade->name ?? 'Grade' }}
                            </span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 fw-semibold" title="Subject">
                                <i class="ti ti-book-2 me-1"></i>{{ $note->subject->subject_name ?? 'Subject' }}
                            </span>
                        </div>

                        <!-- Chapter & Description -->
                        @if($note->chapter)
                            <div class="text-dark fs-12 mb-1.5 fw-semibold d-flex align-items-center">
                                <i class="ti ti-bookmark me-1.5 text-warning"></i>
                                <span>{{ $note->chapter }}</span>
                            </div>
                        @endif

                        @if($note->description)
                            <p class="text-muted fs-12 mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ $note->description }}">
                                {{ $note->description }}
                            </p>
                        @else
                            <div class="flex-grow-1 mb-2"></div>
                        @endif

                        <!-- File Details Meta -->
                        <div class="d-flex align-items-center justify-content-between text-muted fs-11 mb-2.5 pt-2 border-top">
                            @if($note->file_path)
                                <span>
                                    <i class="ti ti-paperclip me-1 text-secondary"></i>
                                    {{ $note->file_extension ? strtoupper($note->file_extension) : 'FILE' }}
                                    @if($note->file_size) ({{ $note->file_size }}) @endif
                                </span>
                            @elseif($note->link_url)
                                <span class="text-truncate" style="max-width: 200px;">
                                    <i class="ti ti-link me-1 text-warning"></i> External Resource
                                </span>
                            @else
                                <span><i class="ti ti-calendar me-1"></i> {{ $note->created_at->format('d M, Y') }}</span>
                            @endif
                            <span>{{ $note->created_at->format('d M, Y') }}</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex align-items-center gap-2 mt-auto">
                            @if($note->hasStoredFile())
                                @php
                                    $fileUrl = route('faculty.notes.preview', $note->id);
                                    $ext = strtolower($note->file_extension ?? pathinfo($note->file_path, PATHINFO_EXTENSION));
                                    $isEmbeddable = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'mp4', 'webm']);
                                @endphp
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary flex-fill preview-btn shadow-none"
                                        data-url="{{ $fileUrl }}"
                                        data-title="{{ $note->title }}"
                                        data-type="{{ $note->type }}"
                                        data-ext="{{ $ext }}"
                                        data-download="{{ route('faculty.notes.download', $note->id) }}">
                                    <i class="ti ti-eye me-1"></i> Preview
                                </button>
                                <a href="{{ route('faculty.notes.download', $note->id) }}" class="btn btn-sm btn-primary flex-fill shadow-none">
                                    <i class="ti ti-download me-1"></i> Download
                                </a>
                            @elseif($note->link_url)
                                <a href="{{ $note->link_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-warning w-100 shadow-none">
                                    <i class="ti ti-external-link me-1"></i> Open Web Resource
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded border">
                    <div class="avatar avatar-xxl bg-light-subtle rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                        <i class="ti ti-file-search fs-36 text-muted"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">No Notes or Study Materials Found</h5>
                    <p class="text-muted fs-13 mb-3">No study materials match your current filter selections.</p>
                    <a href="{{ route('faculty.notes.index') }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-rotate-clockwise me-1"></i> View All Available Materials
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notes->hasPages())
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 pt-3 border-top">
            <span class="text-muted fs-13">
                Showing {{ $notes->firstItem() }} to {{ $notes->lastItem() }} of {{ $notes->total() }} notes
            </span>
            <div>
                {{ $notes->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<!-- In-App Interactive Preview Modal -->
<div class="modal fade" id="facultyNotePreviewModal" tabindex="-1" aria-labelledby="facultyNotePreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light py-2.5 px-3 border-bottom">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <span class="avatar avatar-xs rounded bg-primary text-white d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">
                        <i class="ti ti-file-text fs-14"></i>
                    </span>
                    <h6 class="modal-title fw-bold text-dark fs-14 text-truncate" id="facultyNotePreviewTitle">Preview Note</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" id="modalDirectOpenBtn" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2.5 fs-12">
                        <i class="ti ti-external-link me-1"></i>Open Full Page
                    </a>
                    <a href="#" id="modalDownloadBtn" class="btn btn-sm btn-primary py-1 px-2.5 fs-12">
                        <i class="ti ti-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0 d-flex align-items-center justify-content-center bg-dark" style="min-height: 600px;">
                <div id="modalLoadingSpinner" class="text-center py-5 text-white">
                    <div class="spinner-border text-primary mb-2" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="fs-13 text-light">Loading preview...</div>
                </div>
                <div id="modalPreviewContainer" class="w-100 h-100" style="display: none; min-height: 600px;">
                    <!-- Injected dynamically: iframe, video, or img -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const previewModalEl = document.getElementById('facultyNotePreviewModal');
    if (!previewModalEl) return;

    const previewModal = new bootstrap.Modal(previewModalEl);
    const modalTitle = document.getElementById('facultyNotePreviewTitle');
    const modalDirectOpenBtn = document.getElementById('modalDirectOpenBtn');
    const modalDownloadBtn = document.getElementById('modalDownloadBtn');
    const spinner = document.getElementById('modalLoadingSpinner');
    const container = document.getElementById('modalPreviewContainer');

    document.querySelectorAll('.preview-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            const title = this.getAttribute('data-title');
            const type = this.getAttribute('data-type');
            const ext = (this.getAttribute('data-ext') || '').toLowerCase();
            const downloadUrl = this.getAttribute('data-download');

            modalTitle.textContent = title;
            modalDirectOpenBtn.href = url;
            modalDownloadBtn.href = downloadUrl;

            // Show spinner, clear container
            spinner.style.display = 'block';
            container.style.display = 'none';
            container.innerHTML = '';

            previewModal.show();

            setTimeout(() => {
                spinner.style.display = 'none';
                container.style.display = 'block';

                if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext) || type === 'image') {
                    container.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center h-100 p-3" style="min-height: 600px;">
                            <img src="${url}" alt="${title}" class="img-fluid rounded shadow-sm" style="max-height: 560px; object-fit: contain;">
                        </div>
                    `;
                } else if (['mp4', 'webm', 'ogg'].includes(ext) || type === 'video') {
                    container.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center h-100 p-2" style="min-height: 600px;">
                            <video controls autoplay class="w-100 rounded" style="max-height: 580px; background: #000;">
                                <source src="${url}" type="video/${ext}">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    `;
                } else {
                    // Default PDF or document iframe
                    container.innerHTML = `
                        <iframe src="${url}#toolbar=1" class="w-100 border-0" style="height: 650px; display: block;" allowfullscreen></iframe>
                    `;
                }
            }, 250);
        });
    });

    // Cleanup iframe when modal is closed
    previewModalEl.addEventListener('hidden.bs.modal', function () {
        container.innerHTML = '';
        spinner.style.display = 'block';
    });
});
</script>
@endsection
