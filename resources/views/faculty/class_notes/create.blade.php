@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-plus me-2 text-primary"></i>Upload New Class Note
            </h4>
            <p class="text-muted fs-13 mb-0">Share lecture notes, reference PDFs, worksheets, video lessons, or links with your students.</p>
        </div>
        <div>
            <a href="{{ route('faculty.class-notes.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm">
                <i class="ti ti-arrow-left me-1"></i> Back to Notes
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-triangle fs-18 me-2"></i>
                <strong class="fs-14">Please fix the following issues:</strong>
            </div>
            <ul class="mb-0 fs-13 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('faculty.class-notes.store') }}" enctype="multipart/form-data" id="classNoteForm">
                        @csrf

                        <!-- SECTION 1: TARGET SELECTION -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">1</span>
                                Select Audience / Target
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark fs-13 mb-2">Who is this note for? <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check form-check-inline p-3 border rounded-3 bg-light-subtle flex-fill cursor-pointer target-card" id="cardBatch">
                                            <input class="form-check-input" type="radio" name="target_type" id="targetBatch" value="batch" {{ old('target_type', 'batch') === 'batch' ? 'checked' : '' }} onchange="toggleTargetFields()">
                                            <label class="form-check-label fw-semibold text-dark fs-14 cursor-pointer" for="targetBatch">
                                                <i class="ti ti-users text-primary me-1 fs-18"></i> For an Entire Batch
                                                <span class="d-block text-muted fs-12 fw-normal mt-1">Available to all students enrolled in the selected batch</span>
                                            </label>
                                        </div>

                                        <div class="form-check form-check-inline p-3 border rounded-3 bg-light-subtle flex-fill cursor-pointer target-card" id="cardTuition">
                                            <input class="form-check-input" type="radio" name="target_type" id="targetTuition" value="tuition" {{ old('target_type') === 'tuition' ? 'checked' : '' }} onchange="toggleTargetFields()">
                                            <label class="form-check-label fw-semibold text-dark fs-14 cursor-pointer" for="targetTuition">
                                                <i class="ti ti-user text-success me-1 fs-18"></i> For a 1-on-1 Tuition Student
                                                <span class="d-block text-muted fs-12 fw-normal mt-1">Shared privately with this specific student</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Batch Select Box -->
                                <div class="col-md-12" id="batchSelectContainer">
                                    <label for="batch_id" class="form-label fw-semibold text-dark fs-13">Choose Batch <span class="text-danger">*</span></label>
                                    <select name="batch_id" id="batch_id" class="form-select @error('batch_id') is-invalid @enderror">
                                        <option value="">-- Select one of your assigned Batches --</option>
                                        @foreach($batches as $b)
                                            <option value="{{ $b->id }}" {{ old('batch_id') == $b->id ? 'selected' : '' }} data-curriculum="{{ $b->curriculum }}" data-grade="{{ $b->grade }}" data-subject="{{ $b->subject }}">
                                                {{ $b->batch_code }} &bull; {{ $b->batch_name }} ({{ $b->curriculum }} &rarr; {{ $b->grade }} &rarr; {{ $b->subject }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($batches->isEmpty())
                                        <small class="text-danger mt-1 d-block"><i class="ti ti-info-circle me-1"></i>You currently do not have any active batches assigned.</small>
                                    @endif
                                </div>

                                <!-- 1-on-1 Tuition Select Box -->
                                <div class="col-md-12 d-none" id="tuitionSelectContainer">
                                    <label for="tuition_subject_id" class="form-label fw-semibold text-dark fs-13">Choose 1-on-1 Student / Tuition <span class="text-danger">*</span></label>
                                    <select name="tuition_subject_id" id="tuition_subject_id" class="form-select @error('tuition_subject_id') is-invalid @enderror">
                                        <option value="">-- Select one of your 1-on-1 Students --</option>
                                        @foreach($tuitions as $t)
                                            <option value="{{ $t->id }}" {{ old('tuition_subject_id') == $t->id ? 'selected' : '' }} data-curriculum="{{ $t->curriculum }}" data-grade="{{ $t->grade }}" data-subject="{{ $t->subjects }}">
                                                {{ $t->studentDetail?->student_name ?? 'Student' }} ({{ $t->studentDetail?->enrollment_number ?? 'No Enroll #' }}) &bull; {{ $t->subjects }} ({{ $t->curriculum }} {{ $t->grade }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tuition_subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($tuitions->isEmpty())
                                        <small class="text-danger mt-1 d-block"><i class="ti ti-info-circle me-1"></i>You currently do not have any 1-on-1 tuition students assigned.</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: NOTE CONTENT & DETAILS -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">2</span>
                                Note Details & Topic
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="title" class="form-label fw-semibold text-dark fs-13">Title / Topic Name <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="e.g. Chapter 4 - Thermodynamics Practice Problems" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="chapter" class="form-label fw-semibold text-dark fs-13">Chapter / Unit <span class="text-muted fw-normal">(Optional)</span></label>
                                    <input type="text" name="chapter" id="chapter" class="form-control @error('chapter') is-invalid @enderror" placeholder="e.g. Chapter 4" value="{{ old('chapter') }}">
                                </div>

                                <div class="col-md-12">
                                    <label for="description" class="form-label fw-semibold text-dark fs-13">Description / Instructions for Students <span class="text-muted fw-normal">(Optional)</span></label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Add any notes, homework instructions, or references...">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: MATERIAL TYPE & UPLOAD -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">3</span>
                                Material Type & Attachment
                            </h5>

                            <div class="row g-3">
                                <!-- Type Selector -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark fs-13 mb-2">Material Type <span class="text-danger">*</span></label>
                                    <div class="row g-2">
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeDocument" value="document" {{ old('type', 'document') === 'document' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-primary w-100 py-2 d-flex flex-column align-items-center" for="typeDocument">
                                                <i class="ti ti-file-text fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Document / PDF</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeVideo" value="video" {{ old('type') === 'video' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-danger w-100 py-2 d-flex flex-column align-items-center" for="typeVideo">
                                                <i class="ti ti-video fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Video Lesson</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeImage" value="image" {{ old('type') === 'image' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-info w-100 py-2 d-flex flex-column align-items-center" for="typeImage">
                                                <i class="ti ti-photo fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Image / Diagram</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeLink" value="link" {{ old('type') === 'link' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-warning w-100 py-2 d-flex flex-column align-items-center" for="typeLink">
                                                <i class="ti ti-link fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Web Link</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- File Upload Field -->
                                <div class="col-md-12" id="fileUploadContainer">
                                    <label for="file" class="form-label fw-semibold text-dark fs-13">
                                        Attach File <span class="text-danger" id="fileRequiredIndicator">*</span>
                                    </label>
                                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                                    <small class="text-muted d-block mt-1 fs-12" id="fileHelpText">
                                        Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, TXT (Max 100MB)
                                    </small>
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Link URL Field -->
                                <div class="col-md-12" id="linkUrlContainer">
                                    <label for="link_url" class="form-label fw-semibold text-dark fs-13">
                                        External URL / Link <span class="text-danger" id="linkRequiredIndicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="ti ti-link"></i>
                                        </span>
                                        <input type="url" name="link_url" id="link_url" class="form-control @error('link_url') is-invalid @enderror" placeholder="https://youtube.com/watch?v=... or https://drive.google.com/..." value="{{ old('link_url') }}">
                                    </div>
                                    <small class="text-muted d-block mt-1 fs-12">
                                        Enter a complete web URL starting with https:// or http://
                                    </small>
                                    @error('link_url')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 4: STATUS & SUBMIT -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <label for="status" class="form-label fw-semibold text-dark fs-13 mb-0">Publish Status:</label>
                                <select name="status" id="status" class="form-select form-select-sm w-auto">
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Visible to Students)</option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Draft / Inactive</option>
                                </select>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('faculty.class-notes.index') }}" class="btn btn-light border px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                                    <i class="ti ti-upload me-1"></i> Upload & Share Note
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTargetFields() {
    const isBatch = document.getElementById('targetBatch').checked;
    const batchContainer = document.getElementById('batchSelectContainer');
    const tuitionContainer = document.getElementById('tuitionSelectContainer');

    if (isBatch) {
        batchContainer.classList.remove('d-none');
        tuitionContainer.classList.add('d-none');
        document.getElementById('tuition_subject_id').value = '';
    } else {
        batchContainer.classList.add('d-none');
        tuitionContainer.classList.remove('d-none');
        document.getElementById('batch_id').value = '';
    }
}

function toggleTypeFields() {
    const isDocument = document.getElementById('typeDocument').checked;
    const isVideo = document.getElementById('typeVideo').checked;
    const isImage = document.getElementById('typeImage').checked;
    const isLink = document.getElementById('typeLink').checked;

    const fileContainer = document.getElementById('fileUploadContainer');
    const linkContainer = document.getElementById('linkUrlContainer');
    const fileHelpText = document.getElementById('fileHelpText');
    const fileReq = document.getElementById('fileRequiredIndicator');
    const linkReq = document.getElementById('linkRequiredIndicator');

    if (isLink) {
        fileContainer.classList.add('d-none');
        linkContainer.classList.remove('d-none');
        linkReq.classList.remove('d-none');
    } else if (isVideo) {
        fileContainer.classList.remove('d-none');
        linkContainer.classList.remove('d-none');
        fileHelpText.textContent = 'Upload MP4 video file (Max 100MB) OR provide a video link below (YouTube, Drive, Vimeo).';
        fileReq.classList.add('d-none');
        linkReq.classList.add('d-none');
    } else if (isImage) {
        fileContainer.classList.remove('d-none');
        linkContainer.classList.remove('d-none');
        fileHelpText.textContent = 'Supported formats: JPG, JPEG, PNG, WEBP (Max 20MB) or provide an image URL.';
        fileReq.classList.remove('d-none');
        linkReq.classList.add('d-none');
    } else {
        // Document
        fileContainer.classList.remove('d-none');
        linkContainer.classList.remove('d-none');
        fileHelpText.textContent = 'Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, TXT (Max 100MB).';
        fileReq.classList.remove('d-none');
        linkReq.classList.add('d-none');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleTargetFields();
    toggleTypeFields();
});
</script>
@endsection
