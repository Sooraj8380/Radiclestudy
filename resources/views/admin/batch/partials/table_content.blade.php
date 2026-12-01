<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-3 fw-bold text-dark fs-13" style="width: 40px;">#</th>
                <th class="fw-bold text-dark fs-13">Batch ID</th>
                <th class="fw-bold text-dark fs-13">Batch Name</th>
                <th class="fw-bold text-dark fs-13">Curriculum / Grade</th>
                <th class="fw-bold text-dark fs-13">Subject</th>
                <th class="fw-bold text-dark fs-13">Faculty</th>
                <th class="fw-bold text-dark fs-13">Dates</th>
                <th class="fw-bold text-dark fs-13 text-center">Students</th>
                <th class="fw-bold text-dark fs-13 text-center">Status</th>
                <th class="text-end pe-3 fw-bold text-dark fs-13" style="width: 140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($batches as $index => $batch)
                @php
                    $enrolled = $batch->tuition_subjects_count ?? $batch->tuitionSubjects()->count();
                    $max = $batch->max_students ?? 12;
                    $percent = $max > 0 ? min(100, round(($enrolled / $max) * 100)) : 0;
                    $isFull = $enrolled >= $max;
                @endphp
                <tr>
                    <td class="ps-3 fw-medium text-secondary fs-13">
                        {{ $batches->firstItem() + $index }}
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2.5 py-1">
                            <i class="ti ti-stack-2 me-1"></i>{{ $batch->batch_code }}
                        </span>
                    </td>
                    <td class="fs-13">
                        <div class="fw-bold text-dark fs-14">{{ $batch->batch_name }}</div>
                        @if($batch->description)
                            <small class="text-muted d-block text-truncate" style="max-width: 200px;">{{ $batch->description }}</small>
                        @endif
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-light text-dark border me-1">{{ $batch->curriculum }}</span>
                        <span class="badge bg-light text-primary border">{{ $batch->grade }}</span>
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-2.5 py-1 fw-bold">
                            <i class="ti ti-book me-1"></i>{{ $batch->subject }}
                        </span>
                    </td>
                    <td class="fs-13">
                        @if($batch->faculty && $batch->faculty->user)
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-xs rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 11px;">
                                    {{ strtoupper(substr($batch->faculty->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark fs-13">{{ $batch->faculty->user->name }}</div>
                                    <small class="text-muted fs-11">{{ $batch->faculty->faculty_code }}</small>
                                </div>
                            </div>
                        @else
                            <span class="badge bg-light text-muted border">Unassigned</span>
                        @endif
                    </td>
                    <td class="fs-13">
                        <div class="d-flex flex-column gap-0.5">
                            <span class="text-dark fw-medium">
                                <i class="ti ti-calendar me-1 text-muted"></i>{{ \Carbon\Carbon::parse($batch->start_date)->format('d M Y') }}
                            </span>
                            @if($batch->end_date)
                                <small class="text-muted">
                                    to {{ \Carbon\Carbon::parse($batch->end_date)->format('d M Y') }}
                                </small>
                            @else
                                <small class="text-success">Ongoing</small>
                            @endif
                        </div>
                    </td>
                    <td class="fs-13 text-center">
                        <div class="d-inline-flex flex-column align-items-center">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <span class="badge {{ $isFull ? 'bg-danger-subtle text-danger border border-danger-subtle' : ($enrolled > 0 ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-secondary border') }} fw-bold fs-12 px-2 py-0.5">
                                    {{ $enrolled }} / {{ $max }}
                                </span>
                                @if($isFull)
                                    <span class="badge bg-danger text-white fs-10 px-1 py-0">FULL</span>
                                @endif
                            </div>
                            <div class="progress" style="width: 70px; height: 5px;" title="{{ $enrolled }}/{{ $max }} Enrolled">
                                <div class="progress-bar {{ $isFull ? 'bg-danger' : ($enrolled > 0 ? 'bg-info' : 'bg-secondary') }}" 
                                     role="progressbar" 
                                     style="width: {{ $percent }}%">
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="fs-13 text-center">
                        <div class="dropdown d-inline-block">
                            @if($batch->status === 'open')
                                <button type="button" 
                                        class="btn btn-sm btn-subtle-success border-0 px-2.5 py-1 rounded-pill fw-semibold fs-12 dropdown-toggle d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Status: Open. Click to change.">
                                    <span class="badge-dot bg-success me-1"></span> Open
                                </button>
                            @elseif($batch->status === 'closed')
                                <button type="button" 
                                        class="btn btn-sm btn-subtle-warning border-0 px-2.5 py-1 rounded-pill fw-semibold fs-12 dropdown-toggle d-inline-flex align-items-center gap-1 text-warning-emphasis"
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Status: Closed. Click to change.">
                                    <span class="badge-dot bg-warning me-1"></span> Closed
                                </button>
                            @else
                                <button type="button" 
                                        class="btn btn-sm btn-subtle-secondary border-0 px-2.5 py-1 rounded-pill fw-semibold fs-12 dropdown-toggle d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Status: Completed. Click to change.">
                                    <i class="ti ti-circle-check fs-13 me-1 text-secondary"></i> Completed
                                </button>
                            @endif
                            <ul class="dropdown-menu shadow-sm border-0 fs-12">
                                @if($batch->status !== 'open')
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-success" onclick="updateBatchStatus({{ $batch->id }}, 'open', '{{ $batch->batch_code }}')">
                                            <span class="badge-dot bg-success me-1"></span> Mark as Open
                                        </button>
                                    </li>
                                @endif
                                @if($batch->status !== 'closed')
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-warning-emphasis" onclick="updateBatchStatus({{ $batch->id }}, 'closed', '{{ $batch->batch_code }}')">
                                            <span class="badge-dot bg-warning me-1"></span> Mark as Closed
                                        </button>
                                    </li>
                                @endif
                                @if($batch->status !== 'completed')
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-secondary" onclick="updateBatchStatus({{ $batch->id }}, 'completed', '{{ $batch->batch_code }}')">
                                            <i class="ti ti-circle-check me-1 text-secondary"></i> Mark as Completed
                                            <span class="d-block text-muted fs-11 mt-0.5">Stops daily calendar notifications</span>
                                        </button>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </td>
                    <td class="text-end pe-3 fs-13">
                        <div class="d-inline-flex align-items-center gap-1">
                            <!-- View Batch & Students -->
                            <a href="{{ route('admin.batches.show', $batch->id) }}" 
                                class="btn btn-icon btn-sm btn-light text-primary border" 
                                title="View Batch & Manage Students">
                                <i class="ti ti-users fs-15"></i>
                            </a>

                            <!-- Edit Batch Button -->
                            <a href="{{ route('admin.batches.edit', $batch->id) }}" 
                               class="btn btn-icon btn-sm btn-light text-warning border" 
                               title="Edit Batch">
                                <i class="ti ti-edit fs-15"></i>
                            </a>

                            <!-- Delete Batch Triggering Common Delete Modal -->
                            <button type="button" 
                                    class="btn btn-icon btn-sm btn-light text-danger border" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.batches.destroy', $batch->id) }}" 
                                    data-item-name="Batch {{ $batch->batch_code }} ({{ $batch->batch_name }})"
                                    data-title="Delete Batch"
                                    data-confirm-text="<i class='ti ti-trash me-1'></i> Yes, Delete"
                                    title="Delete Batch">
                                <i class="ti ti-trash fs-15"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <i class="ti ti-stack-2 fs-40 text-secondary mb-2 opacity-50"></i>
                            <p class="mb-0 fw-medium fs-14">No batches found matching your criteria.</p>
                            <small class="text-muted">Create a new batch or try adjusting your search filters.</small>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($batches->hasPages() || $batches->total() > 0)
    <div class="px-3 py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fs-13 text-muted">
            Showing <span class="fw-semibold text-dark">{{ $batches->firstItem() ?? 0 }}</span> to 
            <span class="fw-semibold text-dark">{{ $batches->lastItem() ?? 0 }}</span> of 
            <span class="fw-semibold text-dark">{{ $batches->total() }}</span> batches
        </div>
        <div>
            {{ $batches->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
