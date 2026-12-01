@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-photo-heart me-2 text-primary"></i>Gallery Management</h4>
            <p class="text-muted fs-13 mb-0">Upload and manage photo and video media galleries with descriptions.</p>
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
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

    <!-- Main Navigation Tabs (Photos & Videos) -->
    <ul class="nav nav-tabs custom-underline-tabs mb-4" id="galleryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link tab-green {{ $activeTab === 'photos' ? 'active' : '' }}" 
                    id="photos-tab" 
                    data-bs-toggle="tab" 
                    data-bs-target="#photos-pane" 
                    type="button" 
                    role="tab" 
                    aria-controls="photos-pane" 
                    aria-selected="{{ $activeTab === 'photos' ? 'true' : 'false' }}">
                <i class="ti ti-photo fs-18 me-1"></i>
                <span>Photos</span>
                <span class="tab-pill-badge badge-green">{{ $photos->total() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link tab-blue {{ $activeTab === 'videos' ? 'active' : '' }}" 
                    id="videos-tab" 
                    data-bs-toggle="tab" 
                    data-bs-target="#videos-pane" 
                    type="button" 
                    role="tab" 
                    aria-controls="videos-pane" 
                    aria-selected="{{ $activeTab === 'videos' ? 'true' : 'false' }}">
                <i class="ti ti-video fs-18 me-1"></i>
                <span>Videos</span>
                <span class="tab-pill-badge badge-blue">{{ $videos->total() }}</span>
            </button>
        </li>
    </ul>

    <!-- Tab Content Container -->
    <div class="tab-content" id="galleryTabsContent">
        
        <!-- ================= PHOTOS TAB PANE ================= -->
        <div class="tab-pane fade {{ $activeTab === 'photos' ? 'show active' : '' }}" id="photos-pane" role="tabpanel" aria-labelledby="photos-tab">
            <div class="row">
                <!-- Add Photo Form Column -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-white d-flex align-items-center py-3">
                            <i class="ti ti-camera-plus me-2 fs-18"></i>
                            <h5 class="card-title text-white mb-0 fs-16">Upload Photo</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="type" value="photo">

                                <!-- Photo Upload Input -->
                                <div class="mb-3">
                                    <label for="photo_file" class="form-label fw-semibold">
                                        Select Image <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" 
                                           name="file" 
                                           id="photo_file" 
                                           accept="image/*" 
                                           class="form-control @error('file') is-invalid @enderror" 
                                           required 
                                           onchange="previewImage(this, 'photo-preview-img', 'photo-preview-container')">
                                    <small class="text-muted fs-11">Allowed: JPG, JPEG, PNG, WEBP, GIF, SVG (Max 10MB)</small>
                                    @error('file')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Photo Preview Box -->
                                <div class="mb-3 d-none text-center" id="photo-preview-container">
                                    <div class="p-2 border rounded bg-light">
                                        <img id="photo-preview-img" src="#" alt="Photo Preview" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                    </div>
                                </div>

                                <!-- Photo Content (Maxlength 100) -->
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="photo_content" class="form-label fw-semibold mb-0">
                                            Content / Description <span class="text-danger">*</span>
                                        </label>
                                        <span class="badge bg-light text-dark border fs-11" id="photo_char_count">0 / 100</span>
                                    </div>
                                    <textarea name="content" 
                                              id="photo_content" 
                                              rows="3" 
                                              maxlength="100" 
                                              class="form-control @error('content') is-invalid @enderror" 
                                              placeholder="Enter photo description or title..." 
                                              oninput="updateCharCount(this, 'photo_char_count', 100)" 
                                              required>{{ old('type') === 'photo' ? old('content') : '' }}</textarea>
                                    <small class="text-muted fs-11">Maximum 100 characters allowed.</small>
                                    @error('content')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-action-buttons d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-md fw-semibold d-flex align-items-center justify-content-center">
                                        <i class="ti ti-upload me-2 fs-16"></i> Upload Photo
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary btn-md" onclick="resetImagePreview('photo-preview-container', 'photo_char_count', 100)">
                                        Clear Form
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Photo Gallery List Column -->
                <div class="col-lg-8 col-md-12 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
                            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="ti ti-photo me-2 text-primary"></i> Photo Gallery List
                            </h5>
                            <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2">
                                Total Photos: {{ $photos->total() }}
                            </span>
                        </div>
                        <div class="card-body p-0">
                            @if ($photos->isEmpty())
                                <div class="text-center py-5">
                                    <div class="avatar avatar-xxl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="ti ti-photo-off fs-36"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark">No Photos Found</h6>
                                    <p class="text-muted fs-13 mb-0">Use the form on the left to upload your first image.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light fs-13">
                                            <tr>
                                                <th class="ps-3" style="width: 50px;">#</th>
                                                <th style="width: 80px;">Photo</th>
                                                <th>Content / Description</th>
                                                <th class="text-end pe-3" style="width: 100px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs-13">
                                            @foreach ($photos as $index => $photo)
                                                <tr>
                                                    <td class="ps-3 fw-semibold text-muted">{{ $index + 1 }}</td>
                                                    <td>
                                                        <a href="{{ asset($photo->file_path) }}" target="_blank">
                                                            <img src="{{ asset($photo->file_path) }}" 
                                                                 alt="Gallery Photo" 
                                                                 class="rounded border" 
                                                                 style="width: 60px; height: 50px; object-fit: cover;">
                                                        </a>
                                                    </td>
                                                    <td class="text-dark fw-medium text-break">
                                                        {{ $photo->content }}
                                                    </td>
                                                    <td class="text-end pe-3">
                                                        <div class="btn-group btn-group-sm">
                                                            <button type="button" 
                                                                    class="btn btn-outline-primary" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editPhotoModal{{ $photo->id }}" 
                                                                    title="Edit Photo">
                                                                <i class="ti ti-edit"></i>
                                                            </button>
                                                            <button type="button" 
                                                                    class="btn btn-outline-danger" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#commonDeleteModal" 
                                                                    data-route="{{ route('admin.gallery.destroy', $photo->id) }}" 
                                                                    data-item-name="Photo item" 
                                                                    title="Delete Photo">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Edit Photo Modal -->
                                                <div class="modal fade" id="editPhotoModal{{ $photo->id }}" tabindex="-1" aria-labelledby="editPhotoModalLabel{{ $photo->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow">
                                                            <div class="modal-header bg-light">
                                                                <h5 class="modal-title fw-bold text-dark" id="editPhotoModalLabel{{ $photo->id }}">
                                                                    <i class="ti ti-edit text-primary me-2"></i>Edit Photo Item
                                                                </h5>
                                                                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="ti ti-x"></i>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('admin.gallery.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body p-4">
                                                                    <!-- Current Image Preview -->
                                                                    <div class="mb-3 text-center">
                                                                        <label class="form-label fw-semibold d-block text-start">Current Image</label>
                                                                        <img id="edit-photo-preview-{{ $photo->id }}" src="{{ asset($photo->file_path) }}" alt="Current Photo" class="img-fluid rounded border p-1" style="max-height: 160px; object-fit: cover;">
                                                                    </div>

                                                                    <!-- Change Image File -->
                                                                    <div class="mb-3">
                                                                        <label for="edit_photo_file_{{ $photo->id }}" class="form-label fw-semibold">Replace Image (Optional)</label>
                                                                        <input type="file" 
                                                                               name="file" 
                                                                               id="edit_photo_file_{{ $photo->id }}" 
                                                                               accept="image/*" 
                                                                               class="form-control" 
                                                                               onchange="previewImage(this, 'edit-photo-preview-{{ $photo->id }}')">
                                                                        <small class="text-muted fs-11">Leave blank to keep current photo.</small>
                                                                    </div>

                                                                    <!-- Content Field (Max 100) -->
                                                                    <div class="mb-3">
                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                            <label for="edit_photo_content_{{ $photo->id }}" class="form-label fw-semibold mb-0">Content / Description <span class="text-danger">*</span></label>
                                                                            <span class="badge bg-light text-dark border fs-11" id="edit_photo_char_count_{{ $photo->id }}">{{ strlen($photo->content) }} / 100</span>
                                                                        </div>
                                                                        <textarea name="content" 
                                                                                  id="edit_photo_content_{{ $photo->id }}" 
                                                                                  rows="3" 
                                                                                  maxlength="100" 
                                                                                  class="form-control" 
                                                                                  oninput="updateCharCount(this, 'edit_photo_char_count_{{ $photo->id }}', 100)" 
                                                                                  required>{{ $photo->content }}</textarea>
                                                                        <small class="text-muted fs-11">Maximum 100 characters.</small>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer bg-light">
                                                                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                                                        <i class="ti ti-check me-1"></i> Update Photo
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        @if ($photos->hasPages())
                            <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="text-muted fs-13">
                                    Showing {{ $photos->firstItem() ?? 0 }} to {{ $photos->lastItem() ?? 0 }} of {{ $photos->total() }} entries
                                </div>
                                <div>
                                    {{ $photos->withQueryString()->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <!-- ================= VIDEOS TAB PANE ================= -->
        <div class="tab-pane fade {{ $activeTab === 'videos' ? 'show active' : '' }}" id="videos-pane" role="tabpanel" aria-labelledby="videos-tab">
            <div class="row">
                <!-- Add Video Form Column -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-success text-white d-flex align-items-center py-3">
                            <i class="ti ti-video-plus me-2 fs-18"></i>
                            <h5 class="card-title text-white mb-0 fs-16">Upload Video</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="type" value="video">

                                <!-- Video Upload Input -->
                                <div class="mb-3">
                                    <label for="video_file" class="form-label fw-semibold">
                                        Select Video File <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" 
                                           name="file" 
                                           id="video_file" 
                                           accept="video/*" 
                                           class="form-control @error('file') is-invalid @enderror" 
                                           required 
                                           onchange="previewVideo(this, 'video-preview-player', 'video-preview-container')">
                                    <small class="text-muted fs-11">Allowed: MP4, MOV, WEBM, OGG, AVI, MKV (Max 50MB)</small>
                                    @error('file')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Video Preview Box -->
                                <div class="mb-3 d-none text-center" id="video-preview-container">
                                    <div class="p-2 border rounded bg-dark">
                                        <video id="video-preview-player" controls class="w-100 rounded" style="max-height: 180px;">
                                            Your browser does not support HTML5 video.
                                        </video>
                                    </div>
                                </div>

                                <!-- Video Content (Maxlength 100) -->
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="video_content" class="form-label fw-semibold mb-0">
                                            Content / Description <span class="text-danger">*</span>
                                        </label>
                                        <span class="badge bg-light text-dark border fs-11" id="video_char_count">0 / 100</span>
                                    </div>
                                    <textarea name="content" 
                                              id="video_content" 
                                              rows="3" 
                                              maxlength="100" 
                                              class="form-control @error('content') is-invalid @enderror" 
                                              placeholder="Enter video description or title..." 
                                              oninput="updateCharCount(this, 'video_char_count', 100)" 
                                              required>{{ old('type') === 'video' ? old('content') : '' }}</textarea>
                                    <small class="text-muted fs-11">Maximum 100 characters allowed.</small>
                                    @error('content')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-action-buttons d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-md fw-semibold d-flex align-items-center justify-content-center">
                                        <i class="ti ti-upload me-2 fs-16"></i> Upload Video
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary btn-md" onclick="resetVideoPreview('video-preview-container', 'video_char_count', 100)">
                                        Clear Form
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Video Gallery List Column -->
                <div class="col-lg-8 col-md-12 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
                            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                                <i class="ti ti-video me-2 text-success"></i> Video Gallery List
                            </h5>
                            <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2">
                                Total Videos: {{ $videos->total() }}
                            </span>
                        </div>
                        <div class="card-body p-0">
                            @if ($videos->isEmpty())
                                <div class="text-center py-5">
                                    <div class="avatar avatar-xxl bg-light text-muted rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="ti ti-video-off fs-36"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark">No Videos Found</h6>
                                    <p class="text-muted fs-13 mb-0">Use the form on the left to upload your first video.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light fs-13">
                                            <tr>
                                                <th class="ps-3" style="width: 50px;">#</th>
                                                <th style="width: 100px;">Video</th>
                                                <th>Content / Description</th>
                                                <th class="text-end pe-3" style="width: 100px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs-13">
                                            @foreach ($videos as $index => $video)
                                                <tr>
                                                    <td class="ps-3 fw-semibold text-muted">{{ $index + 1 }}</td>
                                                    <td>
                                                        <div class="bg-dark rounded overflow-hidden position-relative" 
                                                             style="width: 80px; height: 50px; cursor: pointer;" 
                                                             data-bs-toggle="modal" 
                                                             data-bs-target="#playVideoModal{{ $video->id }}" 
                                                             title="Click to Play Video">
                                                            <video class="w-100 h-100" style="object-fit: cover; pointer-events: none;">
                                                                <source src="{{ asset($video->file_path) }}">
                                                            </video>
                                                            <div class="position-absolute top-50 start-50 translate-middle text-white bg-dark bg-opacity-75 rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                                                <i class="ti ti-player-play-filled fs-12"></i>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-dark fw-medium text-break">
                                                        {{ $video->content }}
                                                    </td>
                                                    <td class="text-end pe-3">
                                                        <div class="btn-group btn-group-sm">
                                                            <button type="button" 
                                                                    class="btn btn-outline-primary" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editVideoModal{{ $video->id }}" 
                                                                    title="Edit Video">
                                                                <i class="ti ti-edit"></i>
                                                            </button>
                                                            <button type="button" 
                                                                    class="btn btn-outline-danger" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#commonDeleteModal" 
                                                                    data-route="{{ route('admin.gallery.destroy', $video->id) }}" 
                                                                    data-item-name="Video item" 
                                                                    title="Delete Video">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Play Video Modal -->
                                                <div class="modal fade" id="playVideoModal{{ $video->id }}" tabindex="-1" aria-labelledby="playVideoModalLabel{{ $video->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                                        <div class="modal-content border-0 shadow bg-dark">
                                                            <div class="modal-header border-secondary text-white py-2">
                                                                <h6 class="modal-title text-white fw-semibold mb-0" id="playVideoModalLabel{{ $video->id }}">
                                                                    <i class="ti ti-video me-2 text-success"></i>{{ $video->content }}
                                                                </h6>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body p-0 bg-black text-center">
                                                                <video id="player_video_{{ $video->id }}" controls class="w-100 rounded-bottom" style="max-height: 480px; object-fit: contain;">
                                                                    <source src="{{ asset($video->file_path) }}">
                                                                    Your browser does not support HTML5 video.
                                                                </video>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Edit Video Modal -->
                                                <div class="modal fade" id="editVideoModal{{ $video->id }}" tabindex="-1" aria-labelledby="editVideoModalLabel{{ $video->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow">
                                                            <div class="modal-header bg-light">
                                                                <h5 class="modal-title fw-bold text-dark" id="editVideoModalLabel{{ $video->id }}">
                                                                    <i class="ti ti-edit text-success me-2"></i>Edit Video Item
                                                                </h5>
                                                                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="ti ti-x"></i>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('admin.gallery.update', $video->id) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body p-4">
                                                                    <!-- Current Video Preview -->
                                                                    <div class="mb-3 text-center">
                                                                        <label class="form-label fw-semibold d-block text-start">Current Video</label>
                                                                        <video id="edit-video-preview-{{ $video->id }}" controls class="w-100 rounded border bg-dark" style="max-height: 160px;">
                                                                            <source src="{{ asset($video->file_path) }}">
                                                                        </video>
                                                                    </div>

                                                                    <!-- Change Video File -->
                                                                    <div class="mb-3">
                                                                        <label for="edit_video_file_{{ $video->id }}" class="form-label fw-semibold">Replace Video (Optional)</label>
                                                                        <input type="file" 
                                                                               name="file" 
                                                                               id="edit_video_file_{{ $video->id }}" 
                                                                               accept="video/*" 
                                                                               class="form-control" 
                                                                               onchange="previewVideo(this, 'edit-video-preview-{{ $video->id }}')">
                                                                        <small class="text-muted fs-11">Leave blank to keep current video.</small>
                                                                    </div>

                                                                    <!-- Content Field (Max 100) -->
                                                                    <div class="mb-3">
                                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                                            <label for="edit_video_content_{{ $video->id }}" class="form-label fw-semibold mb-0">Content / Description <span class="text-danger">*</span></label>
                                                                            <span class="badge bg-light text-dark border fs-11" id="edit_video_char_count_{{ $video->id }}">{{ strlen($video->content) }} / 100</span>
                                                                        </div>
                                                                        <textarea name="content" 
                                                                                  id="edit_video_content_{{ $video->id }}" 
                                                                                  rows="3" 
                                                                                  maxlength="100" 
                                                                                  class="form-control" 
                                                                                  oninput="updateCharCount(this, 'edit_video_char_count_{{ $video->id }}', 100)" 
                                                                                  required>{{ $video->content }}</textarea>
                                                                        <small class="text-muted fs-11">Maximum 100 characters.</small>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer bg-light">
                                                                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-success px-4 fw-semibold">
                                                                        <i class="ti ti-check me-1"></i> Update Video
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        @if ($videos->hasPages())
                            <div class="card-footer bg-white border-top py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="text-muted fs-13">
                                    Showing {{ $videos->firstItem() ?? 0 }} to {{ $videos->lastItem() ?? 0 }} of {{ $videos->total() }} entries
                                </div>
                                <div>
                                    {{ $videos->withQueryString()->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Helper Javascript for Character Counting and Previews -->
<script type="text/javascript">
    function updateCharCount(textarea, countBadgeId, maxLen) {
        const currentLen = textarea.value.length;
        const badge = document.getElementById(countBadgeId);
        if (badge) {
            badge.textContent = currentLen + ' / ' + maxLen;
            if (currentLen >= maxLen) {
                badge.className = 'badge bg-danger text-white fs-11';
            } else if (currentLen > maxLen * 0.8) {
                badge.className = 'badge bg-warning text-dark fs-11';
            } else {
                badge.className = 'badge bg-light text-dark border fs-11';
            }
        }
    }

    function previewImage(input, previewImgId, containerId = null) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById(previewImgId);
                if (img) {
                    img.src = e.target.result;
                }
                if (containerId) {
                    const container = document.getElementById(containerId);
                    if (container) {
                        container.classList.remove('d-none');
                    }
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetImagePreview(containerId, badgeId, maxLen) {
        if (containerId) {
            const container = document.getElementById(containerId);
            if (container) {
                container.classList.add('d-none');
            }
        }
        const badge = document.getElementById(badgeId);
        if (badge) {
            badge.textContent = '0 / ' + maxLen;
            badge.className = 'badge bg-light text-dark border fs-11';
        }
    }

    function previewVideo(input, previewVideoId, containerId = null) {
        if (input.files && input.files[0]) {
            const videoPlayer = document.getElementById(previewVideoId);
            if (videoPlayer) {
                const fileURL = URL.createObjectURL(input.files[0]);
                videoPlayer.src = fileURL;
            }
            if (containerId) {
                const container = document.getElementById(containerId);
                if (container) {
                    container.classList.remove('d-none');
                }
            }
        }
    }

    function resetVideoPreview(containerId, badgeId, maxLen) {
        if (containerId) {
            const container = document.getElementById(containerId);
            if (container) {
                container.classList.add('d-none');
            }
        }
        const badge = document.getElementById(badgeId);
        if (badge) {
            badge.textContent = '0 / ' + maxLen;
            badge.className = 'badge bg-light text-dark border fs-11';
        }
    }

    // Initialize character counters and video modal auto-play/pause
    document.addEventListener('DOMContentLoaded', function () {
        const photoContent = document.getElementById('photo_content');
        if (photoContent && photoContent.value) {
            updateCharCount(photoContent, 'photo_char_count', 100);
        }
        const videoContent = document.getElementById('video_content');
        if (videoContent && videoContent.value) {
            updateCharCount(videoContent, 'video_char_count', 100);
        }

        // Handle video modal play/pause events
        document.querySelectorAll('.modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                if (modal.id && modal.id.startsWith('playVideoModal')) {
                    const video = modal.querySelector('video');
                    if (video) {
                        video.currentTime = 0;
                        video.play().catch(function() {});
                    }
                }
            });
            modal.addEventListener('hidden.bs.modal', function () {
                if (modal.id && modal.id.startsWith('playVideoModal')) {
                    const video = modal.querySelector('video');
                    if (video) {
                        video.pause();
                    }
                }
            });
        });
    });
</script>
@endsection
