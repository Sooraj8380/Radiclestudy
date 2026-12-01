@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-edit me-2 text-primary"></i>Edit Class Note
            </h4>
            <p class="text-muted fs-13 mb-0">Modify note details, target audience, or replace attached files and links.</p>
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
                    <form method="POST" action="{{ route('faculty.class-notes.update', $note->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- SECTION 1: TARGET SELECTION -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">1</span>
                                Audience / Target
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark fs-13 mb-2">Target Audience <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check form-check-inline p-3 border rounded-3 bg-light-subtle flex-fill cursor-pointer">
                                            <input class="form-check-input" type="radio" name="target_type" id="targetBatch" value="batch" {{ old('target_type', $note->target_type) === 'batch' ? 'checked' : '' }} onchange="toggleTargetFields()">
                                            <label class="form-check-label fw-semibold text-dark fs-14 cursor-pointer" for="targetBatch">
                                                <i class="ti ti-users text-primary me-1 fs-18"></i> Entire Batch
                                            </label>
                                        </div>

                                        <div class="form-check form-check-inline p-3 border rounded-3 bg-light-subtle flex-fill cursor-pointer">
                                            <input class="form-check-input" type="radio" name="target_type" id="targetTuition" value="tuition" {{ old('target_type', $note->target_type) === 'tuition' ? 'checked' : '' }} onchange="toggleTargetFields()">
                                            <label class="form-check-label fw-semibold text-dark fs-14 cursor-pointer" for="targetTuition">
                                                <i class="ti ti-user text-success me-1 fs-18"></i> 1-on-1 Tuition Student
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Batch Select Box -->
                                <div class="col-md-12" id="batchSelectContainer">
                                    <label for="batch_id" class="form-label fw-semibold text-dark fs-13">Choose Batch <span class="text-danger">*</span></label>
                                    <select name="batch_id" id="batch_id" class="form-select @error('batch_id') is-invalid @enderror">
                                        <option value="">-- Select Batch --</option>
                                        @foreach($batches as $b)
                                            <option value="{{ $b->id }}" {{ old('batch_id', $note->batch_id) == $b->id ? 'selected' : '' }}>
                                                {{ $b->batch_code }} &bull; {{ $b->batch_name }} ({{ $b->curriculum }} &rarr; {{ $b->grade }} &rarr; {{ $b->subject }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- 1-on-1 Tuition Select Box -->
                                <div class="col-md-12 d-none" id="tuitionSelectContainer">
                                    <label for="tuition_subject_id" class="form-label fw-semibold text-dark fs-13">Choose 1-on-1 Student <span class="text-danger">*</span></label>
                                    <select name="tuition_subject_id" id="tuition_subject_id" class="form-select @error('tuition_subject_id') is-invalid @enderror">
                                        <option value="">-- Select 1-on-1 Student --</option>
                                        @foreach($tuitions as $t)
                                            <option value="{{ $t->id }}" {{ old('tuition_subject_id', $note->tuition_subject_id) == $t->id ? 'selected' : '' }}>
                                                {{ $t->studentDetail?->student_name ?? 'Student' }} ({{ $t->studentDetail?->enrollment_number ?? '' }}) &bull; {{ $t->subjects }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tuition_subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: NOTE DETAILS -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">2</span>
                                Note Details
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="title" class="form-label fw-semibold text-dark fs-13">Title / Topic Name <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $note->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="chapter" class="form-label fw-semibold text-dark fs-13">Chapter / Unit</label>
                                    <input type="text" name="chapter" id="chapter" class="form-control @error('chapter') is-invalid @enderror" value="{{ old('chapter', $note->chapter) }}">
                                </div>

                                <div class="col-md-12">
                                    <label for="description" class="form-label fw-semibold text-dark fs-13">Description / Instructions</label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $note->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: MATERIAL TYPE & ATTACHMENT -->
                        <div class="border-bottom pb-4 mb-4">
                            <h5 class="fw-bold text-dark fs-15 mb-3 d-flex align-items-center">
                                <span class="badge bg-primary rounded-circle me-2 p-1 text-white fs-10" style="width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center;">3</span>
                                Material Type & Attachment
                            </h5>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark fs-13 mb-2">Material Type <span class="text-danger">*</span></label>
                                    <div class="row g-2">
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeDocument" value="document" {{ old('type', $note->type) === 'document' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-primary w-100 py-2 d-flex flex-column align-items-center" for="typeDocument">
                                                <i class="ti ti-file-text fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Document / PDF</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeVideo" value="video" {{ old('type', $note->type) === 'video' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-danger w-100 py-2 d-flex flex-column align-items-center" for="typeVideo">
                                                <i class="ti ti-video fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Video Lesson</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeImage" value="image" {{ old('type', $note->type) === 'image' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-info w-100 py-2 d-flex flex-column align-items-center" for="typeImage">
                                                <i class="ti ti-photo fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Image / Diagram</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-3 col-6">
                                            <input type="radio" class="btn-check" name="type" id="typeLink" value="link" {{ old('type', $note->type) === 'link' ? 'checked' : '' }} onchange="toggleTypeFields()">
                                            <label class="btn btn-outline-warning w-100 py-2 d-flex flex-column align-items-center" for="typeLink">
                                                <i class="ti ti-link fs-22 mb-1"></i>
                                                <span class="fs-13 fw-semibold">Web Link</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Current File Info -->
                                @if($note->file_path)
                                    <div class="col-md-12">
                                        <div class="p-2 border rounded-2 bg-light d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <i class="{{ $note->type_icon }} fs-24 me-2"></i>
                                                <div>
                                                    <span class="fw-semibold text-dark fs-13 d-block">{{ $note->file_name ?? basename($note->file_path) }}</span>
                                                    <span class="text-muted fs-11">{{ $note->file_size ?? 'File attached' }}</span>
                                                </div>
                                            </div>
                                            <a href="{{ route('faculty.class-notes.download', $note->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2 fs-12">
                                                <i class="ti ti-download me-1"></i> Current File
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                <!-- File Upload (Replacement) -->
                                <div class="col-md-12" id="fileUploadContainer">
                                    <label for="file" class="form-label fw-semibold text-dark fs-13">
                                        {{ $note->file_path ? 'Replace Attached File (Leave blank to keep current)' : 'Attach File' }}
                                    </label>
                                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                                    <small class="text-muted d-block mt-1 fs-12" id="fileHelpText">
                                        Max file size: 100MB
                                    </small>
                                </div>

                                <!-- Link URL Field -->
                                <div class="col-md-12" id="linkUrlContainer">
                                    <label for="link_url" class="form-label fw-semibold text-dark fs-13">External URL / Link</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="ti ti-link"></i>
                                        </span>
                                        <input type="url" name="link_url" id="link_url" class="form-control @error('link_url') is-invalid @enderror" value="{{ old('link_url', $note->link_url) }}" placeholder="https://...">
                                    </div>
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
                                    <option value="active" {{ old('status', $note->status) === 'active' ? 'selected' : '' }}>Active (Visible to Students)</option>
                                    <option value="inactive" {{ old('status', $note->status) === 'inactive' ? 'selected' : '' }}>Draft / Inactive</option>
                                </select>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('faculty.class-notes.index') }}" class="btn btn-light border px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                                    <i class="ti ti-device-floppy me-1"></i> Update Note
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
    } else {
        batchContainer.classList.add('d-none');
        tuitionContainer.classList.remove('d-none');
    }
}

function toggleTypeFields() {
    const isLink = document.getElementById('typeLink').checked;
    const fileContainer = document.getElementById('fileUploadContainer');
    const linkContainer = document.getElementById('linkUrlContainer');

    if (isLink) {
        fileContainer.classList.add('d-none');
        linkContainer.classList.remove('d-none');
    } else {
        fileContainer.classList.remove('d-none');
        linkContainer.classList.remove('d-none');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleTargetFields();
    toggleTypeFields();
});
</script>
@endsection
