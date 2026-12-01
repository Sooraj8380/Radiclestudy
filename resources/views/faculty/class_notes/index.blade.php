@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-notebook me-2 text-warning"></i>Faculty Class Notes
            </h4>
            <p class="text-muted fs-13 mb-0">Upload and manage lecture notes, documents, video lessons, and links for your Batches and 1-on-1 Tuition students.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('faculty.class-notes.create') }}" class="btn btn-primary fw-semibold shadow-sm d-flex align-items-center">
                <i class="ti ti-plus me-1 fs-18"></i> Upload Class Note
            </a>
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

    <!-- Metrics Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-primary-subtle text-primary me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-notebook fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Total Uploads</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $stats['total'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.class-notes.index', ['target_type' => 'batch']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 mb-0 {{ $targetType === 'batch' ? 'border-primary border-2' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="avatar avatar-lg rounded-3 bg-info-subtle text-info me-3 d-flex align-items-center justify-content-center">
                            <i class="ti ti-users fs-24"></i>
                        </div>
                        <div>
                            <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Batch Notes</span>
                            <h4 class="fw-bold mb-0 text-dark">{{ $stats['batches'] }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <a href="{{ route('faculty.class-notes.index', ['target_type' => 'tuition']) }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 mb-0 {{ $targetType === 'tuition' ? 'border-success border-2' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="avatar avatar-lg rounded-3 bg-success-subtle text-success me-3 d-flex align-items-center justify-content-center">
                            <i class="ti ti-user fs-24"></i>
                        </div>
                        <div>
                            <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">1-on-1 Notes</span>
                            <h4 class="fw-bold mb-0 text-dark">{{ $stats['tuitions'] }}</h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 mb-0">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="avatar avatar-lg rounded-3 bg-warning-subtle text-warning me-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-folders fs-24"></i>
                    </div>
                    <div>
                        <span class="text-muted fs-12 fw-medium text-uppercase d-block mb-1">Docs & Links</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $stats['documents'] + $stats['links'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABS ROW: BATCH NOTES VS ONE-TO-ONE NOTES -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3 border-bottom pb-2">
        <ul class="nav custom-underline-tabs mb-0" id="classNotesAudienceTabs">
            <li class="nav-item">
                <a href="{{ route('faculty.class-notes.index', array_merge(request()->except(['page', 'batch_id', 'tuition_subject_id']), ['target_type' => 'batch'])) }}"
                   class="nav-link tab-blue {{ $targetType === 'batch' ? 'active' : '' }}">
                    <i class="ti ti-users fs-16 me-1"></i> Batch Notes
                    <span class="tab-pill-badge badge-blue">{{ $stats['batches'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.class-notes.index', array_merge(request()->except(['page', 'batch_id', 'tuition_subject_id']), ['target_type' => 'tuition'])) }}"
                   class="nav-link tab-green {{ $targetType === 'tuition' ? 'active' : '' }}">
                    <i class="ti ti-user fs-16 me-1"></i> One-to-One Notes
                    <span class="tab-pill-badge badge-green">{{ $stats['tuitions'] }}</span>
                </a>
            </li>
        </ul>

        <div class="text-muted fs-13">
            @if($targetType === 'batch')
                <i class="ti ti-info-circle me-1 text-primary"></i>Showing notes distributed to enrolled batches
            @else
                <i class="ti ti-info-circle me-1 text-success"></i>Showing notes distributed to individual 1-on-1 students
            @endif
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('faculty.class-notes.index') }}" class="row g-2 align-items-center">
                <!-- Keep Active Tab in Query -->
                <input type="hidden" name="target_type" value="{{ $targetType }}">

                <!-- Search Input -->
                <div class="col-lg-4 col-md-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="ti ti-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" 
                               placeholder="{{ $targetType === 'batch' ? 'Search title, chapter, batch...' : 'Search title, chapter, student name...' }}" 
                               value="{{ request('search') }}">
                    </div>
                </div>

                @if($targetType === 'batch')
                    <!-- Filter by Batch -->
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <select name="batch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Batches</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->batch_code }} - {{ $b->batch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <!-- Filter by 1-on-1 Student -->
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <select name="tuition_subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All 1-on-1 Students</option>
                            @foreach($tuitions as $t)
                                <option value="{{ $t->id }}" {{ request('tuition_subject_id') == $t->id ? 'selected' : '' }}>
                                    {{ $t->studentDetail?->student_name ?? 'Student' }} ({{ $t->subjects }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <!-- Material Type Filter -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="document" {{ request('type') === 'document' ? 'selected' : '' }}>Document / PDF</option>
                        <option value="video" {{ request('type') === 'video' ? 'selected' : '' }}>Video Lesson</option>
                        <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Image / Diagram</option>
                        <option value="link" {{ request('type') === 'link' ? 'selected' : '' }}>External Link</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-lg-1 col-md-4 col-sm-6 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100" title="Apply Filters">
                        <i class="ti ti-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'batch_id', 'tuition_subject_id', 'type', 'status']))
                        <a href="{{ route('faculty.class-notes.index', ['target_type' => $targetType]) }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                            <i class="ti ti-x"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Notes Table Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            @if ($notes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr class="text-secondary fs-12 text-uppercase">
                                <th class="ps-3 py-3" style="width: 25%;">Note Title & Topic</th>
                                @if($targetType === 'batch')
                                    <th style="width: 20%;">Batch Code & Details</th>
                                @else
                                    <th style="width: 20%;">Student & Enrollment</th>
                                @endif
                                <th style="width: 15%;">Subject & Grade</th>
                                <th style="width: 12%;">Type</th>
                                <th style="width: 13%;">Attachment / Link</th>
                                <th style="width: 8%;">Status</th>
                                <th class="text-end pe-3" style="width: 7%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notes as $note)
                                <tr>
                                    <!-- Title & Chapter -->
                                    <td class="ps-3 py-3">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar avatar-sm rounded-2 me-2 d-flex align-items-center justify-content-center flex-shrink-0 {{ $note->type === 'video' ? 'bg-danger-subtle text-danger' : ($note->type === 'image' ? 'bg-info-subtle text-info' : ($note->type === 'link' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary')) }}">
                                                <i class="{{ $note->type_icon }} fs-16"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark fs-14 text-truncate" title="{{ $note->title }}">
                                                    {{ $note->title }}
                                                </div>
                                                @if ($note->chapter)
                                                    <div class="text-muted fs-12 d-flex align-items-center mt-1">
                                                        <i class="ti ti-bookmark me-1 text-secondary fs-13"></i>
                                                        <span class="text-truncate">{{ $note->chapter }}</span>
                                                    </div>
                                                @endif
                                                @if ($note->description)
                                                    <small class="text-muted text-truncate d-block mt-1" style="max-width: 260px;" title="{{ $note->description }}">
                                                        {{ Str::limit($note->description, 75) }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Audience / Target Details -->
                                    <td>
                                        @if ($note->target_type === 'batch')
                                            <div class="fw-bold text-primary fs-13 mb-1">
                                                <i class="ti ti-users me-1"></i>{{ $note->batch?->batch_code ?? 'Batch' }}
                                            </div>
                                            <div class="fw-semibold text-dark fs-12 text-truncate" style="max-width: 220px;" title="{{ $note->batch?->batch_name }}">
                                                {{ $note->batch?->batch_name ?? 'Classroom' }}
                                            </div>
                                        @else
                                            <div class="fw-bold text-success fs-13 mb-1">
                                                <i class="ti ti-user me-1"></i>{{ $note->studentDetail?->student_name ?? 'Student' }}
                                            </div>
                                            @if($note->studentDetail?->enrollment_number)
                                                <span class="badge bg-light text-secondary border fs-11">
                                                    {{ $note->studentDetail->enrollment_number }}
                                                </span>
                                            @endif
                                        @endif
                                    </td>

                                    <!-- Subject & Grade -->
                                    <td>
                                        <div class="fw-bold text-dark fs-13">
                                            {{ $note->subject ?? ($note->batch?->subject ?? 'N/A') }}
                                        </div>
                                        @if($note->curriculum || $note->grade)
                                            <span class="badge bg-light text-secondary border fs-11 mt-1">
                                                {{ $note->curriculum }} &bull; {{ $note->grade }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Type -->
                                    <td>
                                        <span class="badge {{ $note->type_badge_class }} border fs-11 fw-medium text-capitalize d-inline-flex align-items-center">
                                            <i class="{{ $note->type_icon }} me-1"></i>{{ $note->type }}
                                        </span>
                                    </td>

                                    <!-- Attachment / Link -->
                                    <td>
                                        @if ($note->file_path && file_exists(public_path($note->file_path)))
                                            <a href="{{ route('faculty.class-notes.download', $note->id) }}" class="text-decoration-none d-flex align-items-center text-primary" title="Download {{ $note->file_name }}">
                                                <i class="ti ti-download me-1 fs-16"></i>
                                                <div class="text-truncate" style="max-width: 140px;">
                                                    <span class="fw-semibold text-truncate d-block fs-12">{{ $note->file_name ?: 'Download' }}</span>
                                                    <small class="text-muted fs-11">{{ $note->file_size ?? 'File' }}</small>
                                                </div>
                                            </a>
                                        @elseif ($note->link_url)
                                            <a href="{{ $note->link_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-warning py-1 px-2 fs-11 d-inline-flex align-items-center" title="{{ $note->link_url }}">
                                                <i class="ti ti-external-link me-1"></i> Open Link
                                            </a>
                                        @else
                                            <span class="text-muted fs-12">None</span>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        @if($note->status === 'active')
                                            <span class="badge bg-success-subtle text-success fs-11">
                                                <i class="ti ti-check me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary fs-11">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="text-end pe-3">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            @if ($note->file_path && file_exists(public_path($note->file_path)))
                                                <a href="{{ route('faculty.class-notes.download', $note->id) }}" class="btn btn-sm btn-light text-primary border py-1 px-2 fs-12" title="Download File">
                                                    <i class="ti ti-download"></i>
                                                </a>
                                            @elseif ($note->link_url)
                                                <a href="{{ $note->link_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light text-warning border py-1 px-2 fs-12" title="Open Link">
                                                    <i class="ti ti-external-link"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('faculty.class-notes.edit', $note->id) }}" class="btn btn-sm btn-light text-primary border py-1 px-2 fs-12" title="Edit Note">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light text-danger border py-1 px-2 fs-12" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $note->id }}" title="Delete Note">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $note->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-sm text-start">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-body text-center p-4">
                                                        <div class="avatar avatar-xl bg-danger-subtle text-danger rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center">
                                                            <i class="ti ti-trash fs-28"></i>
                                                        </div>
                                                        <h5 class="fw-bold mb-1">Delete Note?</h5>
                                                        <p class="text-muted fs-13 mb-3">Are you sure you want to delete <strong>{{ $note->title }}</strong>? This action cannot be undone.</p>
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                                                            <form method="POST" action="{{ route('faculty.class-notes.destroy', $note->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger px-3">Delete</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap p-3 border-top">
                    <div class="text-muted fs-13 mb-2 mb-md-0">
                        Showing {{ $notes->firstItem() ?? 0 }} to {{ $notes->lastItem() ?? 0 }} of {{ $notes->total() }} {{ $targetType === 'batch' ? 'batch' : '1-on-1' }} notes
                    </div>
                    <div>
                        {{ $notes->links() }}
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="py-5 text-center">
                    <div class="avatar avatar-xl bg-warning-subtle text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                        <i class="ti ti-notebook-off fs-32"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">
                        No {{ $targetType === 'batch' ? 'Batch Notes' : '1-on-1 Notes' }} Found
                    </h5>
                    <p class="text-muted fs-13 mb-3 max-w-400 mx-auto">
                        @if(request()->hasAny(['search', 'batch_id', 'tuition_subject_id', 'type', 'status']))
                            No notes matched your selected filters. Try clearing your filters or search terms.
                        @else
                            You haven't uploaded any notes for {{ $targetType === 'batch' ? 'your batches' : 'your 1-on-1 tuition students' }} yet.
                        @endif
                    </p>
                    <a href="{{ route('faculty.class-notes.create') }}" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                        <i class="ti ti-plus me-1"></i> Upload Class Note
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
