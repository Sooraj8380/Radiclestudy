@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-square-plus me-2 text-primary"></i>Upload New Note / Material</h4>
            <p class="text-muted fs-13 mb-0">Select Curriculum, Grade, and Subject to attach study documents, video links, or reference files.</p>
        </div>
        <div>
            <a href="{{ route('admin.notes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="ti ti-arrow-left me-1"></i>Back to Notes List
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-4 fs-13">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fs-15 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-file-upload me-2 text-primary"></i>Study Material Details
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.notes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Academic Hierarchy Section -->
                        <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3 d-flex align-items-center">
                            <i class="ti ti-school me-1.5 text-primary"></i>1. Academic Placement
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Curriculum <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="ti ti-certificate"></i></span>
                                    <select name="curriculum_id" id="page_curriculum" class="form-select @error('curriculum_id') is-invalid @enderror" required>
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
                                    <select name="grade_id" id="page_grade" class="form-select @error('grade_id') is-invalid @enderror" {{ old('curriculum_id') ? '' : 'disabled' }} required>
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
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Subject <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="ti ti-book-2"></i></span>
                                    <select name="subject_id" id="page_subject" class="form-select @error('subject_id') is-invalid @enderror" {{ old('grade_id') ? '' : 'disabled' }} required>
                                        <option value="">{{ old('grade_id') ? 'Select Subject' : 'Select Grade first' }}</option>
                                        @if(old('grade_id'))
                                            @foreach ($subjects->where('grade_id', old('grade_id')) as $s)
                                                <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>
                                                    {{ $s->subject_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <!-- Content Details Section -->
                        <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3 d-flex align-items-center">
                            <i class="ti ti-file-text me-1.5 text-primary"></i>2. Content & Topic Information
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label fw-semibold fs-13">Content Name / Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Chapter 1: Newton's Laws of Motion Comprehensive Notes" value="{{ old('title') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Chapter / Topic <small class="text-muted fw-normal">(Optional)</small></label>
                                <input type="text" name="chapter" class="form-control" placeholder="e.g. Chapter 1 or Mechanics" value="{{ old('chapter') }}">
                            </div>
                        </div>

                        <!-- Material Type Selection -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-13">Material Type <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-2">
                                <input type="radio" class="btn-check page-type-radio" name="type" id="p_type_doc" value="document" {{ old('type', 'document') == 'document' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm px-3" for="p_type_doc">
                                    <i class="ti ti-file-text me-1"></i>Document / PDF
                                </label>

                                <input type="radio" class="btn-check page-type-radio" name="type" id="p_type_video" value="video" {{ old('type') == 'video' ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger btn-sm px-3" for="p_type_video">
                                    <i class="ti ti-video me-1"></i>Video / Lesson
                                </label>

                                <input type="radio" class="btn-check page-type-radio" name="type" id="p_type_image" value="image" {{ old('type') == 'image' ? 'checked' : '' }}>
                                <label class="btn btn-outline-info btn-sm px-3" for="p_type_image">
                                    <i class="ti ti-photo me-1"></i>Image / Diagram
                                </label>

                                <input type="radio" class="btn-check page-type-radio" name="type" id="p_type_link" value="link" {{ old('type') == 'link' ? 'checked' : '' }}>
                                <label class="btn btn-outline-warning btn-sm px-3" for="p_type_link">
                                    <i class="ti ti-link me-1"></i>External Link
                                </label>
                            </div>
                        </div>

                        <!-- Dynamic File / Link Container -->
                        <div class="p-3 bg-light rounded-3 border mb-4">
                            <!-- File Upload Field -->
                            <div id="p-file-section">
                                <label class="form-label fw-semibold fs-13" id="p-file-label">
                                    Upload File <span class="text-danger">*</span>
                                </label>
                                <input type="file" name="file" id="p_file_input" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp,.mp4">
                                <small class="text-muted fs-11 d-block mt-1" id="p-file-hint">
                                    Supported: PDF, DOC, DOCX, PPT, XLS, Images (Max: 100MB)
                                </small>
                            </div>

                            <!-- Link / URL Field -->
                            <div id="p-link-section" class="mt-2 {{ old('type') == 'link' ? '' : 'd-none' }}">
                                <label class="form-label fw-semibold fs-13">Resource URL / Link <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-link"></i></span>
                                    <input type="url" name="link_url" id="p_link_input" class="form-control" placeholder="https://youtube.com/... or https://drive.google.com/..." value="{{ old('link_url') }}">
                                </div>
                                <small class="text-muted fs-11 d-block mt-1">Paste external URL, YouTube video, Google Drive, or Loom link.</small>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <!-- Description & Status -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-9">
                                <label class="form-label fw-semibold fs-13">Description / Instructions for Students <small class="text-muted fw-normal">(Optional)</small></label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Provide notes outline, reading requirements, or test tips...">{{ old('description') }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold fs-13">Publication Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Published)</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive (Draft)</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <a href="{{ route('admin.notes.index') }}" class="btn btn-light px-3">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="ti ti-check me-1"></i>Save & Upload Note
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pageCurr = document.getElementById('page_curriculum');
    const pageGrd = document.getElementById('page_grade');
    const pageSubj = document.getElementById('page_subject');

    // Cascading Curriculum -> Grades
    if (pageCurr) {
        pageCurr.addEventListener('change', function () {
            const currId = this.value;
            pageGrd.innerHTML = '<option value="">Loading grades...</option>';
            pageGrd.disabled = true;
            pageSubj.innerHTML = '<option value="">Select Grade first</option>';
            pageSubj.disabled = true;

            if (!currId) {
                pageGrd.innerHTML = '<option value="">Select Curriculum first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(currId)}`)
                .then(r => r.json())
                .then(grades => {
                    pageGrd.innerHTML = '<option value="">Select Grade</option>';
                    grades.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.id;
                        opt.textContent = g.name;
                        pageGrd.appendChild(opt);
                    });
                    pageGrd.disabled = false;
                });
        });
    }

    // Cascading Grades -> Subjects
    if (pageGrd) {
        pageGrd.addEventListener('change', function () {
            const grdId = this.value;
            const currId = pageCurr.value;
            pageSubj.innerHTML = '<option value="">Loading subjects...</option>';
            pageSubj.disabled = true;

            if (!grdId) {
                pageSubj.innerHTML = '<option value="">Select Grade first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.subjects') }}?curriculum_id=${encodeURIComponent(currId)}&grade_id=${encodeURIComponent(grdId)}`)
                .then(r => r.json())
                .then(subjects => {
                    pageSubj.innerHTML = '<option value="">Select Subject</option>';
                    subjects.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = s.subject_name;
                        pageSubj.appendChild(opt);
                    });
                    pageSubj.disabled = false;
                });
        });
    }

    // Type radio toggling
    const typeRadios = document.querySelectorAll('.page-type-radio');
    const fileSection = document.getElementById('p-file-section');
    const linkSection = document.getElementById('p-link-section');
    const fileLabel = document.getElementById('p-file-label');
    const fileInput = document.getElementById('p_file_input');
    const linkInput = document.getElementById('p_link_input');
    const fileHint = document.getElementById('p-file-hint');

    typeRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            const val = this.value;
            if (val === 'link') {
                fileSection.classList.add('d-none');
                linkSection.classList.remove('d-none');
                fileInput.removeAttribute('required');
                linkInput.setAttribute('required', 'required');
            } else if (val === 'video') {
                fileSection.classList.remove('d-none');
                linkSection.classList.remove('d-none');
                fileLabel.innerHTML = 'Upload Video File <small class="text-muted fw-normal">(Optional if link provided)</small>';
                fileInput.accept = '.mp4,.webm,.mkv';
                fileHint.textContent = 'Supported: MP4, WebM (Max: 100MB)';
                fileInput.removeAttribute('required');
                linkInput.removeAttribute('required');
            } else if (val === 'image') {
                fileSection.classList.remove('d-none');
                linkSection.classList.add('d-none');
                fileLabel.innerHTML = 'Upload Image / Diagram <span class="text-danger">*</span>';
                fileInput.accept = '.jpg,.jpeg,.png,.webp';
                fileHint.textContent = 'Supported: JPG, PNG, WEBP (Max: 20MB)';
                fileInput.setAttribute('required', 'required');
                linkInput.removeAttribute('required');
            } else {
                fileSection.classList.remove('d-none');
                linkSection.classList.add('d-none');
                fileLabel.innerHTML = 'Upload Document / PDF <span class="text-danger">*</span>';
                fileInput.accept = '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt';
                fileHint.textContent = 'Supported: PDF, DOC, DOCX, PPT, XLS (Max: 100MB)';
                fileInput.setAttribute('required', 'required');
                linkInput.removeAttribute('required');
            }
        });
    });
});
</script>
@endpush
