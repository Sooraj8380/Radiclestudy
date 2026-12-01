<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-3 fw-bold text-dark fs-13" style="width: 40px;">#</th>
                <th class="fw-bold text-dark fs-13">Tuition ID</th>
                <th class="fw-bold text-dark fs-13">Student Details</th>
                <th class="fw-bold text-dark fs-13">Curriculum / Grade</th>
                <th class="fw-bold text-dark fs-13">Subject</th>
                <th class="fw-bold text-dark fs-13">Joined Date</th>
                <th class="fw-bold text-dark fs-13">Status</th>
                <th class="text-end pe-3 fw-bold text-dark fs-13 sticky-action-col" style="width: 140px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tuitions as $index => $item)
                @php
                    $studentName = $item->studentDetail->student_name ?? $item->application->student_name ?? 'N/A';
                    $studentType = $item->studentDetail->student_type ?? $item->application->student_type ?? 'New Joinee';
                    $enrollmentNo = $item->studentDetail->enrollment_number ?? $item->application->enrollment_number ?? '';
                    $appCode = $item->application->application_code ?? ($item->application_id ? 'RSAPP-' . str_pad($item->application_id, 7, '0', STR_PAD_LEFT) : null);
                    $paymentStatus = $item->application->payment_status ?? 'paid';
                    $isCompleted = ($item->status === 'completed');
                    $isDropped = ($item->status === 'dropped');
                @endphp
                <tr>
                    <td class="ps-3 fw-medium text-secondary fs-13">
                        {{ $tuitions->firstItem() + $index }}
                    </td>
                    <td class="fs-13">
                        <a href="{{ route('admin.tuition.show', $item->id) }}" class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1 text-decoration-none" title="View Tuition Details">
                            {{ 'RSTU-' . str_pad($item->id, 7, '0', STR_PAD_LEFT) }}
                        </a>
                        @if($appCode)
                            <small class="text-muted d-block fs-11 mt-1">App: {{ $appCode }}</small>
                        @endif
                    </td>
                    <td class="fs-13">
                        <div class="fw-semibold text-dark fs-14">{{ $studentName }}</div>
                        <div class="mt-1 d-flex align-items-center gap-1 flex-wrap">
                            @if ($studentType === 'Existing Student')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11 px-2 py-0">Existing Student</span>
                            @else
                                <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 px-2 py-0">New Joinee</span>
                            @endif
                            @if (!empty($enrollmentNo))
                                <small class="text-muted fs-11 fw-medium">(ID: {{ $enrollmentNo }})</small>
                            @endif
                        </div>
                    </td>
                    
                    <td class="fs-13">
                        <span class="badge bg-light text-dark border me-1">{{ $item->curriculum ?? 'N/A' }}</span>
                        <span class="badge bg-light text-primary border">{{ $item->grade ?? 'N/A' }}</span>
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-2.5 py-1 fw-bold">
                            <i class="ti ti-book me-1"></i>{{ $item->subjects }}
                        </span>
                        @php
                            $tBatch = $item->assigned_batch;
                        @endphp
                        @if($tBatch)
                            <a href="{{ route('admin.batches.show', $tBatch->id) }}" 
                               class="badge bg-white text-primary border border-primary-subtle d-block text-start mt-1 fs-11 text-decoration-none"
                               title="Batch: {{ $tBatch->batch_name }}">
                                <i class="ti ti-stack-2 me-1"></i>{{ $tBatch->batch_code }} ({{ $tBatch->batch_name }})
                            </a>
                        @else
                            <span class="badge bg-light text-secondary border d-block text-start mt-1 fs-11">
                                <i class="ti ti-user me-1"></i>Individual (1-on-1)
                            </span>
                        @endif
                    </td>
                  
                    <td class="fs-13">
                        <span class="fw-semibold text-dark">{{ $item->joined_date ? \Carbon\Carbon::parse($item->joined_date)->format('d M Y') : $item->created_at->format('d M Y') }}</span>
                    </td>

                    <!-- Status Column -->
                    <td class="fs-13">
                        <div class="dropdown d-inline-block">
                            @if($isDropped)
                                <button type="button" 
                                        class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-12 fw-bold dropdown-toggle border-0" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Status: Dropped. Click to reactivate">
                                    <i class="ti ti-ban fs-13 me-1 text-secondary"></i>Dropped
                                </button>
                                <ul class="dropdown-menu shadow-sm border-0 fs-12">
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-success" onclick="changeTuitionStatus({{ $item->id }}, 'active')">
                                            <i class="ti ti-activity me-1 text-success"></i> Reactivate (Mark Active)
                                        </button>
                                    </li>
                                </ul>
                                @if($item->dropped_date)
                                    <small class="d-block text-muted fs-11 mt-0.5">Dropped: {{ \Carbon\Carbon::parse($item->dropped_date)->format('d M Y') }}</small>
                                @endif
                            @elseif($isCompleted)
                                <button type="button" 
                                        class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-12 fw-bold dropdown-toggle border-0" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Click to change status">
                                    <i class="ti ti-circle-check fs-13 me-1 text-secondary"></i>Completed
                                </button>
                                <ul class="dropdown-menu shadow-sm border-0 fs-12">
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-success" onclick="changeTuitionStatus({{ $item->id }}, 'active')">
                                            <i class="ti ti-activity me-1 text-success"></i> Mark as Active
                                        </button>
                                    </li>
                                </ul>
                                @if($item->completed_date)
                                    <small class="d-block text-muted fs-11 mt-0.5">Completed: {{ \Carbon\Carbon::parse($item->completed_date)->format('d M Y') }}</small>
                                @endif
                            @else
                                <button type="button" 
                                        class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-12 fw-bold dropdown-toggle border-0" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false" 
                                        title="Click to change status">
                                    <i class="ti ti-activity fs-13 me-1 text-success"></i>Current (Active)
                                </button>
                                <ul class="dropdown-menu shadow-sm border-0 fs-12">
                                    <li>
                                        <button type="button" class="dropdown-item py-1.5 text-secondary" onclick="changeTuitionStatus({{ $item->id }}, 'completed')">
                                            <i class="ti ti-circle-check me-1 text-secondary"></i> Mark as Completed
                                            <span class="d-block text-muted fs-11 mt-0.5">Stops daily calendar notifications</span>
                                        </button>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </td>

                    <!-- Actions Column -->
                    <td class="text-end pe-3 sticky-action-col">
                        <div class="d-inline-flex align-items-center gap-1">
                            <a href="{{ route('admin.tuition.show', $item->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-info" 
                               title="View Tuition Details">
                                <i class="ti ti-eye fs-15"></i>
                            </a>
                            <a href="{{ route('admin.tuition.edit', $item->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-primary" 
                               title="Edit Tuition & Status">
                                <i class="ti ti-edit fs-15"></i>
                            </a>
                            @if($item->student_detail_id)
                                <a href="{{ route('admin.students.show', $item->student_detail_id) }}" 
                                   class="btn btn-icon btn-sm btn-light border text-primary" 
                                   title="View Student Profile">
                                    <i class="ti ti-user fs-15"></i>
                                </a>
                            @endif
                            @if($item->application_id)
                                <a href="{{ route('admin.application.show', $item->application_id) }}" 
                                   class="btn btn-icon btn-sm btn-light border text-secondary" 
                                   title="View Application">
                                    <i class="ti ti-file-text fs-15"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">
                        <i class="ti ti-school-off fs-36 text-muted mb-2 d-block"></i>
                        <p class="mb-0 fw-medium fs-14">No tuition enrolments found matching your filter criteria.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Invisible Element for Updating Tab Counts via AJAX -->
<div id="updated-counts" 
     class="d-none"
     data-all="{{ $statusCounts['all'] ?? 0 }}"
     data-active="{{ $statusCounts['active'] ?? 0 }}"
     data-completed="{{ $statusCounts['completed'] ?? 0 }}"
     data-dropped="{{ $statusCounts['dropped'] ?? 0 }}"
     data-paid="{{ $statusCounts['paid'] ?? 0 }}"
     data-unpaid="{{ $statusCounts['unpaid'] ?? 0 }}">
</div>

<!-- Pagination Footer -->
@if ($tuitions->hasPages() || $tuitions->total() > 0)
    <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
        <div class="text-muted fs-13">
            Showing <span class="fw-semibold text-dark">{{ $tuitions->firstItem() ?? 0 }}</span> to 
            <span class="fw-semibold text-dark">{{ $tuitions->lastItem() ?? 0 }}</span> of 
            <span class="fw-semibold text-dark">{{ $tuitions->total() }}</span> tuition students
        </div>
        <div>
            {{ $tuitions->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
