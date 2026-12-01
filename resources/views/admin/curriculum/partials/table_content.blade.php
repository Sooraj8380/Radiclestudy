<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 60px;">#</th>
                <th>Curriculum Name</th>
                <th>Created At</th>
                <th class="text-end" style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($curriculums as $index => $curriculum)
                <tr>
                    <td>{{ $curriculums->firstItem() + $index }}</td>
                    <td>
                        <span class="fw-bold text-dark fs-14">{{ $curriculum->name }}</span>
                    </td>
                    <td>
                        <span class="text-muted fs-13">{{ $curriculum->created_at ? $curriculum->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <!-- Edit Button (Modal trigger) -->
                            <button class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editCurriculumModal{{ $curriculum->id }}"
                                    title="Edit Curriculum">
                                <i class="ti ti-edit"></i>
                            </button>

                            <!-- Delete Button Triggering Common Delete Modal -->
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.curriculum.destroy', $curriculum->id) }}" 
                                    data-item-name="{{ $curriculum->name }}"
                                    title="Delete Curriculum">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>

                        <!-- Edit Curriculum Modal -->
                        <div class="modal fade text-start" id="editCurriculumModal{{ $curriculum->id }}" tabindex="-1" aria-labelledby="editCurriculumModalLabel{{ $curriculum->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                     <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title text-white fs-16" id="editCurriculumModalLabel{{ $curriculum->id }}">
                                            <i class="ti ti-edit me-1"></i> Edit Curriculum
                                        </h5>
                                        <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                                    </div>
                                    <form action="{{ route('admin.curriculum.update', $curriculum->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <!-- Curriculum Name Single Field -->
                                            <div class="mb-3">
                                                <label for="edit_name_{{ $curriculum->id }}" class="form-label fw-semibold">
                                                    Curriculum Name <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="ti ti-notebook"></i></span>
                                                    <input type="text" 
                                                           name="name" 
                                                           id="edit_name_{{ $curriculum->id }}" 
                                                           maxlength="30" 
                                                           class="form-control" 
                                                           value="{{ old('name', $curriculum->name) }}" 
                                                           required>
                                                </div>
                                                <small class="text-muted fs-11">Max 30 characters</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex align-items-center justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update Curriculum</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Edit Curriculum Modal -->
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted">
                            <i class="ti ti-notebook fs-36 mb-2 text-secondary d-block"></i>
                            <h6 class="fw-semibold">No curriculum found</h6>
                            <p class="fs-13 text-muted mb-0">Try adjusting your search filter or add a new curriculum.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Footer -->
@if ($curriculums->hasPages() || $curriculums->total() > 0)
    <div class="d-flex align-items-center justify-content-between flex-wrap p-3 border-top bg-light">
        <div class="text-muted fs-13 mb-2 mb-md-0">
            Showing {{ $curriculums->firstItem() ?? 0 }} to {{ $curriculums->lastItem() ?? 0 }} of {{ $curriculums->total() }} curriculums
        </div>
        <div class="pagination-container">
            {{ $curriculums->links() }}
        </div>
    </div>
@endif
