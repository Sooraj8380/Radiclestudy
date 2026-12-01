<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-3 fw-bold text-dark fs-13" style="width: 40px;">#</th>
                <th class="fw-bold text-dark fs-13">Application ID</th>
                <th class="fw-bold text-dark fs-13">Student Details</th>
                <th class="fw-bold text-dark fs-13">Contact Info</th>
                <th class="fw-bold text-dark fs-13">Curriculum / Grade</th>
                <th class="fw-bold text-dark fs-13">Status</th>
                <th class="fw-bold text-dark fs-13">Date & Time</th>
                <th class="text-end pe-3 fw-bold text-dark fs-13 sticky-action-col" style="width: 110px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $index => $app)
                <tr>
                    <td class="ps-3 fw-medium text-secondary fs-13">
                        {{ $applications->firstItem() + $index }}
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1">
                            {{ $app->application_code ?? ('RSAPP-' . str_pad($app->id, 7, '0', STR_PAD_LEFT)) }}
                        </span>
                    </td>
                    <td class="fs-13">
                        <div class="fw-semibold text-dark fs-14">{{ $app->student_name }}</div>
                        <div class="mt-1 d-flex align-items-center gap-1 flex-wrap">
                            @if ($app->student_type === 'Existing Student')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-11 px-2 py-0">Existing Student</span>
                                @if (!empty($app->enrollment_number))
                                    <small class="text-muted fs-11 fw-medium">(ID: {{ $app->enrollment_number }})</small>
                                @endif
                            @else
                                <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 px-2 py-0">New Joinee</span>
                            @endif
                        </div>
                    </td>
                    <td class="fs-13">
                        <div class="mb-1">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $app->phone_number) }}" target="_blank" class="text-success fw-semibold text-decoration-none">
                                <i class="ti ti-brand-whatsapp me-1"></i>{{ $app->phone_number }}
                            </a>
                        </div>
                        <div class="text-muted fs-12">
                            <i class="ti ti-mail me-1"></i>{{ $app->email }}
                        </div>
                    </td>
                    <td class="fs-13">
                        <span class="badge bg-light text-dark border me-1">{{ $app->curriculum }}</span>
                        <span class="badge bg-light text-primary border">{{ $app->grade }}</span>
                    </td>
                    <td>
                        @php
                            $statusClasses = [
                                'new'        => 'bg-info-subtle text-info border border-info-subtle',
                                'joined'     => 'bg-success-subtle text-success border border-success-subtle',
                                'completed'  => 'bg-success-subtle text-success border border-success-subtle',
                                'cancelled'  => 'bg-danger-subtle text-danger border border-danger-subtle',
                                'not_joined' => 'bg-danger-subtle text-danger border border-danger-subtle',
                            ];
                            $statusLabels = [
                                'new'        => 'Received',
                                'joined'     => 'Joined',
                                'completed'  => 'Joined',
                                'cancelled'  => 'Cancelled',
                                'not_joined' => 'Cancelled',
                            ];
                        @endphp
                        <span class="badge rounded-pill px-2 py-1 fs-12 {{ $statusClasses[$app->status] ?? 'bg-light text-dark' }}">
                            {{ $statusLabels[$app->status] ?? ucfirst($app->status) }}
                        </span>
                    </td>
                    <td class="fs-13">
                        <span class="fw-semibold text-dark">{{ $app->created_at->format('d M Y') }}</span>
                        <small class="text-muted d-block fs-11">{{ $app->created_at->format('h:i A') }}</small>
                    </td>
                    <td class="text-end pe-3 sticky-action-col">
                        <div class="d-inline-flex align-items-center gap-1">
                            <a href="{{ route('admin.application.show', $app->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-primary" 
                               title="View Application Details">
                                <i class="ti ti-eye fs-15"></i>
                            </a>
                            <a href="{{ route('admin.application.edit', $app->id) }}" 
                               class="btn btn-icon btn-sm btn-light border text-secondary" 
                               title="Edit Application">
                                <i class="ti ti-edit fs-15"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-icon btn-sm btn-light border text-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.application.destroy', $app->id) }}" 
                                    data-item-name="Application {{ $app->application_code ?? $app->student_name }}" 
                                    title="Delete Application">
                                <i class="ti ti-trash fs-15"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="ti ti-file-off fs-36 text-muted mb-2 d-block"></i>
                        <p class="mb-0 fw-medium fs-14">No applications found matching your search, tab, or date criteria.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Footer -->
@if ($applications->hasPages() || $applications->total() > 0)
    <div class="card-footer bg-white d-flex align-items-center justify-content-between py-3 border-top flex-wrap gap-2">
        <div class="text-muted fs-13">
            Showing <span class="fw-semibold text-dark">{{ $applications->firstItem() ?? 0 }}</span> to 
            <span class="fw-semibold text-dark">{{ $applications->lastItem() ?? 0 }}</span> of 
            <span class="fw-semibold text-dark">{{ $applications->total() }}</span> applications
        </div>
        <div>
            {{ $applications->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
