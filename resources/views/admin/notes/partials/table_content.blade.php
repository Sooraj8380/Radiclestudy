@if ($notes->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 50px;">#</th>
                    <th>Content Name / Title</th>
                    <th>Academic Hierarchy</th>
                    <th>Subject</th>
                    <th>Type & File</th>
                    <th>Status</th>
                    <th>Added On</th>
                    <th class="text-end pe-3" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notes as $index => $note)
                    <tr>
                        <td class="ps-3 text-muted fs-12">{{ $notes->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md rounded-circle me-3 d-flex align-items-center justify-content-center bg-light border">
                                    <i class="{{ $note->type_icon }} fs-20"></i>
                                </div>
                                <div>
                                    <h6 class="fs-14 fw-semibold mb-0 text-dark">{{ $note->title }}</h6>
                                    @if($note->chapter)
                                        <small class="text-muted d-block fs-12"><i class="ti ti-bookmark me-1"></i>{{ $note->chapter }}</small>
                                    @endif
                                    @if($note->description)
                                        <small class="text-muted text-truncate d-inline-block" style="max-width: 260px;" title="{{ $note->description }}">
                                            {{ Str::limit($note->description, 50) }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge bg-light text-dark border fs-11 fw-medium align-self-start">
                                    <i class="ti ti-certificate me-1 text-primary"></i>{{ $note->curriculum->name ?? 'N/A' }}
                                </span>
                                <span class="badge bg-light text-dark border fs-11 fw-medium align-self-start">
                                    <i class="ti ti-school me-1 text-info"></i>{{ $note->grade->name ?? 'N/A' }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-semibold px-2.5 py-1">
                                <i class="ti ti-book-2 me-1"></i>{{ $note->subject->subject_name ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge {{ $note->type_badge_class }} border fs-11 fw-semibold align-self-start text-uppercase">
                                    <i class="{{ $note->type_icon }} me-1"></i>{{ ucfirst($note->type) }}
                                </span>
                                @if($note->file_path)
                                    <small class="text-muted fs-11 d-flex align-items-center">
                                        <i class="ti ti-paperclip me-1"></i>
                                        {{ $note->file_extension ? strtoupper($note->file_extension) : 'FILE' }}
                                        @if($note->file_size)
                                            ({{ $note->file_size }})
                                        @endif
                                    </small>
                                @elseif($note->link_url)
                                    <small class="text-muted fs-11 d-flex align-items-center text-truncate" style="max-width: 180px;">
                                        <i class="ti ti-external-link me-1"></i>
                                        <a href="{{ $note->link_url }}" target="_blank" class="text-decoration-underline text-muted">
                                            {{ Str::limit(str_replace(['https://', 'http://', 'www.'], '', $note->link_url), 24) }}
                                        </a>
                                    </small>
                                @endif
                            </div>
                        </td>
                        <td>
                            <button type="button" 
                                    class="btn btn-sm btn-status-toggle border-0 py-0 px-2 {{ $note->status === 'active' ? 'text-success' : 'text-secondary' }}"
                                    data-id="{{ $note->id }}"
                                    data-status="{{ $note->status }}"
                                    title="Click to toggle status">
                                <span class="badge {{ $note->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} border fs-11">
                                    <i class="ti ti-circle-filled fs-8 me-1"></i>{{ ucfirst($note->status) }}
                                </span>
                            </button>
                        </td>
                        <td>
                            <small class="text-muted fs-12">{{ $note->created_at->format('d M, Y') }}</small>
                        </td>
                        <td class="text-end pe-3">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-dots-vertical fs-16"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    @if($note->hasStoredFile())
                                        <li>
                                            <a class="dropdown-item py-1.5" href="{{ route('admin.notes.preview', $note->id) }}" target="_blank" rel="noopener noreferrer">
                                                <i class="ti ti-eye text-primary me-2"></i>Preview / Open
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1.5" href="{{ route('admin.notes.download', $note->id) }}">
                                                <i class="ti ti-download text-success me-2"></i>Download File
                                            </a>
                                        </li>
                                    @elseif($note->link_url)
                                        <li>
                                            <a class="dropdown-item py-1.5" href="{{ $note->link_url }}" target="_blank">
                                                <i class="ti ti-external-link text-warning me-2"></i>Open Link
                                            </a>
                                        </li>
                                    @endif
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item py-1.5" href="{{ route('admin.notes.edit', $note->id) }}">
                                            <i class="ti ti-edit text-info me-2"></i>Edit Note
                                        </a>
                                    </li>
                                    <li>
                                        <button type="button" 
                                                class="dropdown-item py-1.5 text-danger delete-note-btn"
                                                data-id="{{ $note->id }}"
                                                data-title="{{ $note->title }}">
                                            <i class="ti ti-trash text-danger me-2"></i>Delete Note
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top">
        <div class="text-muted fs-13">
            Showing {{ $notes->firstItem() }} to {{ $notes->lastItem() }} of {{ $notes->total() }} notes
        </div>
        <div>
            {{ $notes->links('pagination::bootstrap-5') }}
        </div>
    </div>
@else
    <div class="text-center py-5">
        <div class="avatar avatar-xxl bg-light-subtle rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
            <i class="ti ti-file-search fs-36 text-muted"></i>
        </div>
        <h5 class="fw-bold text-dark mb-1">No Notes / Materials Found</h5>
        <p class="text-muted fs-13 mb-3">Try adjusting your filters or click "Add New Note" to upload study materials.</p>
        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addNoteModal">
            <i class="ti ti-plus me-1"></i>Add First Note
        </button>
    </div>
@endif
