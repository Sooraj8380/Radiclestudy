@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-edit me-2 text-primary"></i>Edit Note / Study Material</h4>
            <p class="text-muted fs-13 mb-0">Modify material details, replace file attachment, or update link references.</p>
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

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fs-15 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-file-text me-2 text-primary"></i>Edit: {{ $note->title }}
                    </h5>
                    <span class="badge {{ $note->type_badge_class }} border fs-11 text-uppercase">
                        <i class="{{ $note->type_icon }} me-1"></i>{{ ucfirst($note->type) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.notes.update', $note->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Academic Hierarchy Section -->
                        <h6 class="fw-bold text-uppercase fs-12 text-muted mb-3 d-flex align-items-center">
                            <i class="ti ti-school me-1.5 text-primary"></i>1. Academic Placement
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Curriculum <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="ti ti-certificate"></i></span>
                                    <select name="curriculum_id" id="edit_curriculum" class="form-select @error('curriculum_id') is-invalid @enderror" required>
                                        <option value="">Select Curriculum</option>
                                        @foreach ($curriculums as $c)
                                            <option value="{{ $c->id }}" {{ old('curriculum_id', $note->curriculum_id) == $c->id ? 'selected' : '' }}>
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
                                    <select name="grade_id" id="edit_grade" class="form-select @error('grade_id') is-invalid @enderror" required>
                                        @foreach ($grades as $g)
                                            <option value="{{ $g->id }}" {{ old('grade_id', $note->grade_id) == $g->id ? 'selected' : '' }}>
                                                {{ $g->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Subject <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="ti ti-book-2"></i></span>
                                    <select name="subject_id" id="edit_subject" class="form-select @error('subject_id') is-invalid @enderror" required>
                                        @foreach ($subjects as $s)
                                            <option value="{{ $s->id }}" {{ old('subject_id', $note->subject_id) == $s->id ? 'selected' : '' }}>
                                                {{ $s->subject_name }}
                                            </option>
                                        @endforeach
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
                                <input type="text" name="title" class="form-control" value="{{ old('title', $note->title) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-13">Chapter / Topic <small class="text-muted fw-normal">(Optional)</small></label>
                                <input type="text" name="chapter" class="form-control" value="{{ old('chapter', $note->chapter) }}">
                            </div>
                        </div>

                        <!-- Material Type Selection -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold fs-13">Material Type <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-2">
                                <input type="radio" class="btn-check edit-type-radio" name="type" id="e_type_doc" value="document" {{ old('type', $note->type) == 'document' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm px-3" for="e_type_doc">
                                    <i class="ti ti-file-text me-1"></i>Document / PDF
                                </label>

                                <input type="radio" class="btn-check edit-type-radio" name="type" id="e_type_video" value="video" {{ old('type', $note->type) == 'video' ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger btn-sm px-3" for="e_type_video">
                                    <i class="ti ti-video me-1"></i>Video / Lesson
                                </label>

                                <input type="radio" class="btn-check edit-type-radio" name="type" id="e_type_image" value="image" {{ old('type', $note->type) == 'image' ? 'checked' : '' }}>
                                <label class="btn btn-outline-info btn-sm px-3" for="e_type_image">
                                    <i class="ti ti-photo me-1"></i>Image / Diagram
                                </label>

                                <input type="radio" class="btn-check edit-type-radio" name="type" id="e_type_link" value="link" {{ old('type', $note->type) == 'link' ? 'checked' : '' }}>
                                <label class="btn btn-outline-warning btn-sm px-3" for="e_type_link">
                                    <i class="ti ti-link me-1"></i>External Link
                                </label>
                            </div>
                        </div>

                        <!-- Existing File Card if present -->
                        @if ($note->hasStoredFile())
                            <div class="p-3 bg-white rounded-3 border mb-3 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md bg-light rounded me-3 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-file-check fs-22 text-success"></i>
                                    </div>
                                    <div>
                                        <span class="fs-13 fw-semibold text-dark d-block">{{ $note->file_name ?: 'Uploaded File' }}</span>
                                        <small class="text-muted fs-11">
                                            Format: {{ strtoupper($note->file_extension ?: 'FILE') }} &bull; Size: {{ $note->file_size ?: 'N/A' }}
                                        </small>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.notes.preview', $note->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-eye me-1"></i>Preview
                                    </a>
                                    <a href="{{ route('admin.notes.download', $note->id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="ti ti-download me-1"></i>Download
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Dynamic File / Link Container -->
                        <div class="p-3 bg-light rounded-3 border mb-4">
                            <!-- File Upload Field -->
                            <div id="e-file-section" class="{{ old('type', $note->type) == 'link' ? 'd-none' : '' }}">
                                <label class="form-label fw-semibold fs-13" id="e-file-label">
                                    {{ $note->file_path ? 'Replace Current File (Optional)' : 'Upload File' }}
                                </label>
                                <input type="file" name="file" id="e_file_input" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.webp,.mp4">
                                <small class="text-muted fs-11 d-block mt-1">Leave blank to keep existing file.</small>
                            </div>

                            <!-- Link / URL Field -->
                            <div id="e-link-section" class="mt-2 {{ in_array(old('type', $note->type), ['link', 'video']) ? '' : 'd-none' }}">
                                <label class="form-label fw-semibold fs-13">Resource URL / Link</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-link"></i></span>
                                    <input type="url" name="link_url" id="e_link_input" class="form-control" placeholder="https://..." value="{{ old('link_url', $note->link_url) }}">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <!-- Description & Status -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-9">
                                <label class="form-label fw-semibold fs-13">Description / Instructions for Students <small class="text-muted fw-normal">(Optional)</small></label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $note->description) }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold fs-13">Publication Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select">
                                    <option value="active" {{ old('status', $note->status) == 'active' ? 'selected' : '' }}>Active (Published)</option>
                                    <option value="inactive" {{ old('status', $note->status) == 'inactive' ? 'selected' : '' }}>Inactive (Draft)</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <a href="{{ route('admin.notes.index') }}" class="btn btn-light px-3">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="ti ti-check me-1"></i>Update Note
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
    const editCurr = document.getElementById('edit_curriculum');
    const editGrd = document.getElementById('edit_grade');
    const editSubj = document.getElementById('edit_subject');

    // Cascading Curriculum -> Grades
    if (editCurr) {
        editCurr.addEventListener('change', function () {
            const currId = this.value;
            editGrd.innerHTML = '<option value="">Loading grades...</option>';
            editGrd.disabled = true;
            editSubj.innerHTML = '<option value="">Select Grade first</option>';
            editSubj.disabled = true;

            if (!currId) {
                editGrd.innerHTML = '<option value="">Select Curriculum first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.grades') }}?curriculum_id=${encodeURIComponent(currId)}`)
                .then(r => r.json())
                .then(grades => {
                    editGrd.innerHTML = '<option value="">Select Grade</option>';
                    grades.forEach(g => {
                        const opt = document.createElement('option');
                        opt.value = g.id;
                        opt.textContent = g.name;
                        editGrd.appendChild(opt);
                    });
                    editGrd.disabled = false;
                });
        });
    }

    // Cascading Grades -> Subjects
    if (editGrd) {
        editGrd.addEventListener('change', function () {
            const grdId = this.value;
            const currId = editCurr.value;
            editSubj.innerHTML = '<option value="">Loading subjects...</option>';
            editSubj.disabled = true;

            if (!grdId) {
                editSubj.innerHTML = '<option value="">Select Grade first</option>';
                return;
            }

            fetch(`{{ route('api.cascading.subjects') }}?curriculum_id=${encodeURIComponent(currId)}&grade_id=${encodeURIComponent(grdId)}`)
                .then(r => r.json())
                .then(subjects => {
                    editSubj.innerHTML = '<option value="">Select Subject</option>';
                    subjects.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = s.subject_name;
                        editSubj.appendChild(opt);
                    });
                    editSubj.disabled = false;
                });
        });
    }

    // Type radio toggling
    const typeRadios = document.querySelectorAll('.edit-type-radio');
    const fileSection = document.getElementById('e-file-section');
    const linkSection = document.getElementById('e-link-section');

    typeRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            const val = this.value;
            if (val === 'link') {
                fileSection.classList.add('d-none');
                linkSection.classList.remove('d-none');
            } else if (val === 'video') {
                fileSection.classList.remove('d-none');
                linkSection.classList.remove('d-none');
            } else {
                fileSection.classList.remove('d-none');
                linkSection.classList.add('d-none');
            }
        });
    });
});
</script>
@endpush
