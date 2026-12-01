@php
    $currentStatusFilter = request('status');
    $showAppStatusCol = (empty($currentStatusFilter) || $currentStatusFilter === 'all' || $currentStatusFilter === 'completed');
    $showEnquiryStatusCol = ($currentStatusFilter !== 'completed');

    $totalCols = 9;
    if ($showEnquiryStatusCol) $totalCols++;
    if ($showAppStatusCol) $totalCols++;
@endphp
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-3 fw-bold text-dark fs-13" style="width: 40px;">#</th>
                <th class="fw-bold text-dark fs-13">Enquiry ID</th>
                <th class="fw-bold text-dark fs-13">Student Name</th>
                <th class="fw-bold text-dark fs-13">WhatsApp</th>
                <th class="fw-bold text-dark fs-13">Curriculum / Grade</th>
                <th class="fw-bold text-dark fs-13">Subject</th>
                <th class="fw-bold text-dark fs-13">Country</th>
                @if ($showEnquiryStatusCol)
                    <th class="fw-bold text-dark fs-13">Enquiry Status</th>
                @endif
                @if ($showAppStatusCol)
                    <th class="fw-bold text-dark fs-13">Application Status</th>
                @endif
                <th class="fw-bold text-dark fs-13">Date & Time</th>
                <th class="text-end pe-3 fw-bold text-dark fs-13 sticky-action-col" style="width: 110px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enquiries as $index => $enquiry)
                <tr>
                    <td class="ps-3 fw-medium text-secondary fs-13">
                        {{ $enquiries->firstItem() + $index }}
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1">
                            {{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }}
                        </span>
                    </td>
                    <td class="fw-semibold text-dark fs-13">
                        {{ $enquiry->student_name }}
                    </td>
                    <td class="fs-13">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $enquiry->whatsapp_number) }}" target="_blank" class="text-success fw-semibold text-decoration-none">
                            <i class="ti ti-brand-whatsapp me-1"></i>{{ $enquiry->whatsapp_number }}
                        </a>
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-light text-dark border me-1">{{ $enquiry->curriculum }}</span>
                        <span class="badge bg-light text-primary border">{{ $enquiry->grade }}</span>
                    </td>
                    <td class="fs-13 text-dark fw-medium">
                        {{ $enquiry->subjects_needed }}
                    </td>
                    <td class="fs-13 text-secondary">
                        {{ $enquiry->country }}
                    </td>
                    @if ($showEnquiryStatusCol)
                        <td>
                            @php
                                $statusClasses = [
                                    'new'       => 'bg-info-subtle text-info border border-info-subtle',
                                    'followup'  => 'bg-warning-subtle text-warning border border-warning-subtle',
                                    'completed' => 'bg-success-subtle text-success border border-success-subtle',
                                    'cancelled' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    'pending'   => 'bg-info-subtle text-info border border-info-subtle',
                                    'contacted' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                    'in_progress' => 'bg-warning-subtle text-warning border border-warning-subtle',
                                    'enrolled'  => 'bg-success-subtle text-success border border-success-subtle',
                                    'closed'    => 'bg-danger-subtle text-danger border border-danger-subtle',
                                ];
                                $statusLabels = [
                                    'new'       => 'New',
                                    'followup'  => 'Followup',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled',
                                    'pending'   => 'New',
                                    'contacted' => 'Followup',
                                    'in_progress' => 'Followup',
                                    'enrolled'  => 'Completed',
                                    'closed'    => 'Cancelled',
                                ];
                            @endphp
                            <span class="badge rounded-pill px-2 py-1 fs-12 {{ $statusClasses[$enquiry->status] ?? 'bg-light text-dark' }}">
                                {{ $statusLabels[$enquiry->status] ?? ucfirst($enquiry->status) }}
                            </span>
                            @if ($enquiry->latestFollowup)
                                <div class="mt-1">
                                    <small class="d-block text-warning-emphasis fw-semibold fs-11" title="Next Followup Date">
                                        <i class="ti ti-calendar me-1"></i>Next: {{ $enquiry->latestFollowup->next_followup_date ? $enquiry->latestFollowup->next_followup_date->format('d-m-Y') : 'N/A' }}
                                    </small>
                                </div>
                            @endif
                        </td>
                    @endif
                    @if ($showAppStatusCol)
                        <td>
                            @if ($enquiry->application)
                                @php
                                    $appStatusClasses = [
                                        'new'        => 'bg-info-subtle text-info border border-info-subtle',
                                        'joined'     => 'bg-success-subtle text-success border border-success-subtle',
                                        'cancelled'  => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        'not_joined' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    ];
                                    $appStatusLabels = [
                                        'new'        => 'Received App',
                                        'joined'     => 'Joined',
                                        'cancelled'  => 'Cancelled',
                                        'not_joined' => 'Cancelled',
                                    ];
                                @endphp
                                <a href="{{ route('admin.application.show', $enquiry->application->id) }}" class="text-decoration-none" title="View Application Details">
                                    <span class="badge rounded-pill px-2 py-1 fs-12 {{ $appStatusClasses[$enquiry->application->status] ?? 'bg-light text-dark' }}">
                                        <i class="ti ti-file-text me-1"></i>{{ $appStatusLabels[$enquiry->application->status] ?? ucfirst($enquiry->application->status) }}
                                    </span>
                                </a>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11 px-2 py-1">
                                    <i class="ti ti-clock me-1"></i>Pending App
                                </span>
                            @endif
                        </td>
                    @endif
                    <td class="fs-13">
                        <span class="fw-semibold text-dark">{{ $enquiry->created_at->format('d M Y') }}</span>
                        <small class="text-muted d-block fs-11">{{ $enquiry->created_at->format('h:i A') }}</small>
                    </td>
                    <td class="text-end pe-3 sticky-action-col">
                        <div class="d-inline-flex align-items-center gap-1">
                            @if ($enquiry->status !== 'completed')
                            <button type="button" 
                                    class="btn btn-icon btn-sm btn-light border text-warning open-followup-modal" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#followupModal" 
                                    data-action-url="{{ route('admin.enquiry.followup.store', $enquiry->id) }}" 
                                    data-enquiry-code="{{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }}" 
                                    data-student-name="{{ $enquiry->student_name }}" 
                                    data-latest-note="{{ $enquiry->latestFollowup?->followup_note ?? '' }}" 
                                    data-latest-date="{{ $enquiry->latestFollowup?->next_followup_date ? $enquiry->latestFollowup->next_followup_date->format('Y-m-d') : date('Y-m-d') }}" 
                                    title="Add / Update Followup Details">
                                <i class="ti ti-phone-call fs-15"></i>
                            </button>
                            @endif
                            <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-primary" 
                               title="View Enquiry Details">
                                <i class="ti ti-eye fs-15"></i>
                            </a>
                            <a href="{{ route('admin.enquiry.edit', $enquiry->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-secondary" 
                               title="Edit Enquiry">
                                <i class="ti ti-edit fs-15"></i>
                            </a>
                            <button type="button"  style="display:none;"
                                    class="btn btn-icon btn-sm btn-light border text-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.enquiry.destroy', $enquiry->id) }}" 
                                    data-item-name="Enquiry {{ $enquiry->enquiry_code ?? $enquiry->student_name }}" 
                                    title="Delete Enquiry">
                                <i class="ti ti-trash fs-15"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $totalCols }}" class="text-center py-5 text-muted">
                        <i class="ti ti-mail-off fs-36 text-muted mb-2 d-block"></i>
                        <p class="mb-0 fw-medium fs-14">No enquiries found matching your search, tab, or date criteria.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Footer -->
@if ($enquiries->hasPages() || $enquiries->total() > 0)
    <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
        <div class="text-muted fs-13">
            Showing <span class="fw-semibold text-dark">{{ $enquiries->firstItem() ?? 0 }}</span> to 
            <span class="fw-semibold text-dark">{{ $enquiries->lastItem() ?? 0 }}</span> of 
            <span class="fw-semibold text-dark">{{ $enquiries->total() }}</span> enquiries
        </div>
        <div>
            {{ $enquiries->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
