@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-star-half-filled me-2 text-warning"></i>Review Management</h4>
            <p class="text-muted fs-13 mb-0">Upload and manage video reviews and testimonials.</p>
        </div>
        <div>
            <!-- Video Upload Modal Trigger Button -->
            <button type="button" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadVideoModal">
                <i class="ti ti-video-plus me-1 fs-18"></i> Upload Video
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
            <i class="ti ti-circle-check fs-20 me-2 text-success"></i>
            <div class="fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2 text-danger"></i>
            <div class="fw-medium">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong class="fs-14">Upload Error:</strong>
            </div>
            <ul class="mb-0 ps-4 fs-13">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Metric Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase tracking-wider">Total Video Reviews</span>
                        <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalVideos }}</h3>
                    </div>
                    <div class="avatar avatar-md rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                        <i class="ti ti-video fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase tracking-wider">Active Videos</span>
                        <h3 class="fw-bold text-success mt-1 mb-0">{{ $activeVideos }}</h3>
                    </div>
                    <div class="avatar avatar-md rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase tracking-wider">Inactive Videos</span>
                        <h3 class="fw-bold text-secondary mt-1 mb-0">{{ $inactiveVideos }}</h3>
                    </div>
                    <div class="avatar avatar-md rounded-circle bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center">
                        <i class="ti ti-eye-off fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Reviews List Card -->
    <div class="card shadow-sm border-0">
        <!-- Toolbar -->
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-video me-2 text-primary"></i> Video Reviews List
            </h5>
            
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 260px;">
                    <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0" 
                           placeholder="Search video name..." 
                           value="{{ request('search') }}">
                </div>
                <select name="status" class="form-select form-select-sm" style="width: 120px;" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters">
                        <i class="ti ti-refresh"></i>
                    </a>
                @endif
            </form>
        </div>

        <!-- Table Content -->
        <div class="card-body p-0">
            @if ($reviews->isEmpty())
                <div class="text-center py-5">
                    <div class="avatar avatar-xxl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="ti ti-video-off fs-36 text-muted"></i>
                    </div>
                    <h5 class="fw-bold text-dark">No Video Reviews Uploaded</h5>
                    <p class="text-muted fs-13 mb-3">
                        @if (request()->hasAny(['search', 'status']))
                            No video reviews match your search.
                        @else
                            You haven't uploaded any video reviews yet.
                        @endif
                    </p>
                    <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#uploadVideoModal">
                        <i class="ti ti-video-plus me-1"></i> Upload Video
                    </button>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light fs-13 text-secondary">
                            <tr>
                                <th class="ps-3" style="width: 60px;">#</th>
                                <th style="width: 150px;">Video Preview</th>
                                <th>File Name</th>
                                <th style="width: 120px;">File Size</th>
                                <th style="width: 110px;">Status</th>
                                <th style="width: 160px;">Uploaded Date</th>
                                <th class="text-end pe-3" style="width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="fs-13">
                            @foreach ($reviews as $index => $review)
                                <tr>
                                    <!-- Index -->
                                    <td class="ps-3 fw-semibold text-muted">
                                        {{ $reviews->firstItem() + $index }}
                                    </td>

                                    <!-- Video Preview Thumbnail (Click to Play) -->
                                    <td>
                                        <div class="position-relative rounded overflow-hidden shadow-xs border bg-dark" 
                                             style="width: 120px; height: 70px; cursor: pointer;" 
                                             data-bs-toggle="modal" 
                                             data-bs-target="#playVideoModal{{ $review->id }}" 
                                             title="Click to Play Video">
                                            <video class="w-100 h-100" style="object-fit: cover; pointer-events: none;" preload="metadata" muted playsinline src="{{ asset($review->video_path) }}#t=0.001">
                                                <source src="{{ asset($review->video_path) }}" type="video/mp4">
                                            </video>
                                            <div class="position-absolute top-50 start-50 translate-middle bg-dark bg-opacity-75 text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 32px; height: 32px;">
                                                <i class="ti ti-player-play-filled fs-14 text-white"></i>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Video Original Name -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm rounded bg-primary-subtle text-primary me-2 d-flex align-items-center justify-content-center">
                                                <i class="ti ti-movie fs-18"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold text-dark fs-14 text-break">
                                                    {{ $review->original_name ?: basename($review->video_path) }}
                                                </h6>
                                                <span class="text-muted fs-11">Path: {{ $review->video_path }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- File Size -->
                                    <td>
                                        <span class="badge bg-light text-dark border fw-medium px-2 py-1">
                                            {{ $review->file_size ?: 'N/A' }}
                                        </span>
                                    </td>

                                    <!-- Status Toggle -->
                                    <td>
                                        <form action="{{ route('admin.reviews.status', $review->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            @if ($review->status === 'active')
                                                <button type="submit" class="badge bg-success-subtle text-success border border-success border-opacity-25 px-2 py-1 text-decoration-none" title="Click to mark Inactive">
                                                    <i class="ti ti-check me-1"></i>Active
                                                </button>
                                            @else
                                                <button type="submit" class="badge bg-secondary-subtle text-secondary border border-secondary border-opacity-25 px-2 py-1 text-decoration-none" title="Click to mark Active">
                                                    <i class="ti ti-eye-off me-1"></i>Inactive
                                                </button>
                                            @endif
                                        </form>
                                    </td>

                                    <!-- Uploaded Date -->
                                    <td class="text-muted fs-12">
                                        <div>{{ $review->created_at ? $review->created_at->format('d M Y, h:i A') : 'N/A' }}</div>
                                        <small class="text-muted">{{ $review->created_at ? $review->created_at->diffForHumans() : '' }}</small>
                                    </td>

                                    <!-- Actions (Admin Only) -->
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <!-- Play Video Button -->
                                            <button type="button" 
                                                    class="btn btn-outline-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#playVideoModal{{ $review->id }}" 
                                                    title="Play Video">
                                                <i class="ti ti-player-play"></i>
                                            </button>

                                            <!-- Edit / Replace Video Button -->
                                            <button type="button" 
                                                    class="btn btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editVideoModal{{ $review->id }}" 
                                                    title="Replace Video">
                                                <i class="ti ti-edit"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#commonDeleteModal" 
                                                    data-route="{{ route('admin.reviews.destroy', $review->id) }}" 
                                                    data-item-name="{{ $review->original_name ?: 'Video Review' }}" 
                                                    title="Delete Video">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($reviews->hasPages())
                    <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="text-muted fs-13">
                            Showing {{ $reviews->firstItem() }} to {{ $reviews->lastItem() }} of {{ $reviews->total() }} entries
                        </div>
                        <div>
                            {{ $reviews->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

<!-- ================= INDIVIDUAL VIDEO REVIEW MODALS ================= -->
@foreach ($reviews as $review)
    <!-- PLAY VIDEO MODAL -->
    <div class="modal fade" id="playVideoModal{{ $review->id }}" tabindex="-1" aria-labelledby="playVideoModalLabel{{ $review->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow bg-dark text-white">
                <div class="modal-header border-secondary py-2 px-3">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-video me-2 text-warning fs-18"></i>
                        <h6 class="modal-title text-white fw-bold mb-0" id="playVideoModalLabel{{ $review->id }}">
                            {{ $review->original_name ?: basename($review->video_path) }}
                        </h6>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-black text-center">
                    <video id="player_review_video_{{ $review->id }}" 
                           src="{{ asset($review->video_path) }}" 
                           controls 
                           playsinline
                           preload="auto" 
                           class="w-100" 
                           style="max-height: 520px; object-fit: contain; background: #000; display: block;">
                        <source src="{{ asset($review->video_path) }}" type="video/mp4">
                        Your browser does not support HTML5 video playback.
                    </video>
                </div>
                <div class="modal-footer border-secondary py-2 px-3 justify-content-between bg-dark">
                    <span class="text-white-50 fs-12">Size: {{ $review->file_size }}</span>
                    <span class="text-white-50 fs-12">Uploaded: {{ $review->created_at ? $review->created_at->format('d M Y, h:i A') : '' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT / REPLACE VIDEO MODAL (VIDEO ONLY) -->
    <div class="modal fade text-start" id="editVideoModal{{ $review->id }}" tabindex="-1" aria-labelledby="editVideoModalLabel{{ $review->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light py-3 border-bottom">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="editVideoModalLabel{{ $review->id }}">
                        <i class="ti ti-edit text-primary me-2 fs-20"></i> Replace Video
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <!-- Current Video Display -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted fs-13">Current Video</label>
                            <div class="p-2 border rounded bg-dark text-center">
                                <video controls playsinline class="w-100 rounded" style="max-height: 160px;" src="{{ asset($review->video_path) }}">
                                    <source src="{{ asset($review->video_path) }}" type="video/mp4">
                                </video>
                            </div>
                            <div class="mt-1 fs-12 text-muted text-truncate">
                                {{ $review->original_name ?: basename($review->video_path) }} ({{ $review->file_size }})
                            </div>
                        </div>

                        <!-- Video-Only Upload Input -->
                        <div class="mb-3">
                            <label for="edit_video_file_{{ $review->id }}" class="form-label fw-bold">
                                Select New Video <span class="text-danger">*</span>
                            </label>
                            <input type="file" 
                                   name="video" 
                                   id="edit_video_file_{{ $review->id }}" 
                                   class="form-control" 
                                   accept="video/mp4,video/quicktime,video/webm,video/ogg,video/x-matroska,video/avi,video/*"
                                   required
                                   onchange="previewEditVideo(this, 'edit_player_{{ $review->id }}', 'edit_preview_box_{{ $review->id }}')">
                            <small class="text-muted fs-11 d-block mt-1">
                                Video files only: MP4, MOV, WEBM, OGG, AVI, MKV (Max 100MB).
                            </small>
                        </div>

                        <!-- New Video Preview -->
                        <div class="mb-2 d-none text-center" id="edit_preview_box_{{ $review->id }}">
                            <span class="badge bg-primary mb-1">New Video Preview</span>
                            <div class="p-2 border rounded bg-dark">
                                <video id="edit_player_{{ $review->id }}" controls playsinline class="w-100 rounded" style="max-height: 140px;"></video>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="ti ti-check me-1"></i> Replace Video
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- ================= POPUP FORM: VIDEO ONLY UPLOADING MODAL ================= -->
<div class="modal fade text-start" id="uploadVideoModal" tabindex="-1" aria-labelledby="uploadVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center" id="uploadVideoModalLabel">
                    <i class="ti ti-video-plus me-2 fs-22"></i> Upload Video Review
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Video-Only Upload Form -->
            <form action="{{ route('admin.reviews.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  id="videoOnlyUploadForm"
                  onsubmit="return handleVideoFormSubmit(event)">
                @csrf
                <div class="modal-body p-4">
                    <!-- Prominent Video Upload Box -->
                    <div class="video-upload-box p-4 border border-2 border-dashed rounded text-center position-relative bg-light" 
                         id="single-video-drop-zone"
                         style="border-color: #0d6efd !important; cursor: pointer;">
                        
                        <input type="file" 
                               name="video" 
                               id="video_only_input" 
                               class="position-absolute top-0 start-0 w-100 h-100 opacity-0" 
                               style="cursor: pointer;"
                               accept="video/mp4,video/quicktime,video/webm,video/ogg,video/x-matroska,video/avi,video/*"
                               required
                               onchange="onVideoSelected(this)">
                        
                        <!-- Prompt UI -->
                        <div id="video_upload_prompt">
                            <div class="avatar avatar-xl rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                <i class="ti ti-cloud-upload fs-32"></i>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark fs-16">Click or Drag & Drop Video File</h6>
                            <p class="text-muted fs-12 mb-3">Supported formats: <strong>MP4, MOV, WEBM, OGG, AVI, MKV</strong> (Max 100MB)</p>
                            <span class="btn btn-sm btn-outline-primary fw-semibold px-4 pointer-events-none">
                                Browse Video
                            </span>
                        </div>

                        <!-- Selected File Info Display -->
                        <div id="video_file_info" class="d-none">
                            <div class="alert alert-info py-2 px-3 mb-0 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center text-truncate">
                                    <i class="ti ti-movie fs-22 text-primary me-2"></i>
                                    <span id="selected_video_name" class="fw-semibold text-truncate fs-13" style="max-width: 220px;"></span>
                                </div>
                                <span id="selected_video_size" class="badge bg-primary ms-2"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Instant Video Preview Player -->
                    <div class="mt-3 d-none text-center" id="video_preview_wrapper">
                        <div class="p-2 border rounded bg-dark position-relative">
                            <span class="badge bg-success position-absolute top-0 start-0 m-2 z-3">
                                <i class="ti ti-eye me-1"></i> Video Preview
                            </span>
                            <video id="video_preview_player" controls class="w-100 rounded" style="max-height: 220px;">
                                Your browser does not support HTML5 video preview.
                            </video>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-light py-2 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4" id="uploadSubmitBtn">
                        <span id="uploadBtnText">
                            <i class="ti ti-upload me-1"></i> Upload Video
                        </span>
                        <span id="uploadBtnLoading" class="d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Uploading Video...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts for Video Selection, Preview, and Modal Control -->
<script type="text/javascript">
    // Handle video selection on popup form
    function onVideoSelected(input) {
        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];
        const validExtensions = ['mp4', 'mov', 'webm', 'ogg', 'avi', 'mkv', 'qt'];
        const fileExt = file.name.split('.').pop().toLowerCase();
        const isVideoMime = file.type.startsWith('video/');

        // Video only validation
        if (!isVideoMime && !validExtensions.includes(fileExt)) {
            alert('Invalid file format! Please upload video files only (MP4, MOV, WEBM, OGG, AVI, MKV).');
            input.value = '';
            resetUploadBox();
            return;
        }

        // 100MB Max check
        if (file.size > 100 * 1024 * 1024) {
            alert('Video file exceeds maximum limit of 100MB.');
            input.value = '';
            resetUploadBox();
            return;
        }

        // Show File Info
        const nameEl = document.getElementById('selected_video_name');
        const sizeEl = document.getElementById('selected_video_size');
        const infoEl = document.getElementById('video_file_info');
        const promptEl = document.getElementById('video_upload_prompt');

        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        if (infoEl) infoEl.classList.remove('d-none');
        if (promptEl) promptEl.classList.add('d-none');

        // Show Video Preview
        const previewWrap = document.getElementById('video_preview_wrapper');
        const previewPlayer = document.getElementById('video_preview_player');
        if (previewWrap && previewPlayer) {
            previewPlayer.src = URL.createObjectURL(file);
            previewWrap.classList.remove('d-none');
        }
    }

    function resetUploadBox() {
        const infoEl = document.getElementById('video_file_info');
        const promptEl = document.getElementById('video_upload_prompt');
        const previewWrap = document.getElementById('video_preview_wrapper');
        const previewPlayer = document.getElementById('video_preview_player');

        if (infoEl) infoEl.classList.add('d-none');
        if (promptEl) promptEl.classList.remove('d-none');
        if (previewWrap) previewWrap.classList.add('d-none');
        if (previewPlayer) previewPlayer.src = '';
    }

    // Handle Edit Video Preview
    function previewEditVideo(input, playerId, boxId) {
        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];
        const validExtensions = ['mp4', 'mov', 'webm', 'ogg', 'avi', 'mkv', 'qt'];
        const fileExt = file.name.split('.').pop().toLowerCase();
        const isVideoMime = file.type.startsWith('video/');

        if (!isVideoMime && !validExtensions.includes(fileExt)) {
            alert('Invalid file format! Please upload video files only (MP4, MOV, WEBM, OGG, AVI, MKV).');
            input.value = '';
            const box = document.getElementById(boxId);
            if (box) box.classList.add('d-none');
            return;
        }

        const player = document.getElementById(playerId);
        const box = document.getElementById(boxId);
        if (player && box) {
            player.src = URL.createObjectURL(file);
            box.classList.remove('d-none');
        }
    }

    // Form submit validation & spinner
    function handleVideoFormSubmit(e) {
        const input = document.getElementById('video_only_input');
        if (!input || !input.files || !input.files[0]) {
            alert('Please select a video file to upload.');
            e.preventDefault();
            return false;
        }

        const submitBtn = document.getElementById('uploadSubmitBtn');
        const btnText = document.getElementById('uploadBtnText');
        const btnLoading = document.getElementById('uploadBtnLoading');

        if (submitBtn) submitBtn.disabled = true;
        if (btnText) btnText.classList.add('d-none');
        if (btnLoading) btnLoading.classList.remove('d-none');

        return true;
    }

    // Modal and Drag & Drop listeners
    document.addEventListener('DOMContentLoaded', function () {
        const dropZone = document.getElementById('single-video-drop-zone');
        const fileInput = document.getElementById('video_only_input');

        if (dropZone && fileInput) {
            ['dragenter', 'dragover'].forEach(name => {
                dropZone.addEventListener(name, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.style.backgroundColor = '#e7f1ff';
                });
            });

            ['dragleave', 'drop'].forEach(name => {
                dropZone.addEventListener(name, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.style.backgroundColor = '#f8f9fa';
                });
            });

            dropZone.addEventListener('drop', function (e) {
                if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files;
                    onVideoSelected(fileInput);
                }
            });
        }

        // Auto pause / play video when modal opens or closes
        document.querySelectorAll('.modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                if (modal.id && modal.id.startsWith('playVideoModal')) {
                    const video = modal.querySelector('video');
                    if (video) {
                        try {
                            video.currentTime = 0;
                            video.load();
                            const playPromise = video.play();
                            if (playPromise !== undefined) {
                                playPromise.catch(function(err) {
                                    console.log('Video autoplay blocked by browser policy:', err);
                                });
                            }
                        } catch (e) {
                            console.error('Error playing video:', e);
                        }
                    }
                }
            });

            modal.addEventListener('hidden.bs.modal', function () {
                const videos = modal.querySelectorAll('video');
                videos.forEach(function (v) {
                    try {
                        v.pause();
                        v.currentTime = 0;
                    } catch (e) {}
                });
            });
        });
    });
</script>
@endsection
