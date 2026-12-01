<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 60px;">#</th>
                <th>Grade Name</th>
                <th>Curriculum</th>
                <th>Subjects</th>
                <th>Created At</th>
                <th class="text-end" style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($grades as $index => $grade)
                <tr>
                    <td>{{ $grades->firstItem() + $index }}</td>
                    <td>
                        <span class="fw-bold text-dark fs-14">{{ $grade->name }}</span>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">
                            <i class="ti ti-notebook me-1"></i>{{ $grade->curriculum->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1">
                            <i class="ti ti-book me-1 text-muted"></i>{{ $grade->subjects_count ?? $grade->subjects->count() }} subjects
                        </span>
                    </td>
                    <td>
                        <span class="text-muted fs-13">{{ $grade->created_at ? $grade->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <!-- Edit Button (Modal trigger) -->
                            <button class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editGradeModal{{ $grade->id }}"
                                    title="Edit Grade">
                                <i class="ti ti-edit"></i>
                            </button>

                            <!-- Delete Button Triggering Common Delete Modal -->
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.grade.destroy', $grade->id) }}" 
                                    data-item-name="{{ $grade->name }} ({{ $grade->curriculum->name ?? '' }})"
                                    title="Delete Grade">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>

                        <!-- Edit Grade Modal -->
                        <div class="modal fade text-start" id="editGradeModal{{ $grade->id }}" tabindex="-1" aria-labelledby="editGradeModalLabel{{ $grade->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                     <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title text-white fs-16" id="editGradeModalLabel{{ $grade->id }}">
                                            <i class="ti ti-edit me-1"></i> Edit Grade
                                        </h5>
                                        <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                                     </div>
                                    <form action="{{ route('admin.grade.update', $grade->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4">
                                            <!-- Curriculum Selection -->
                                            <div class="mb-3">
                                                <label for="edit_curriculum_{{ $grade->id }}" class="form-label fw-semibold">
                                                    Curriculum <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="ti ti-notebook"></i></span>
                                                    <select name="curriculum_id" id="edit_curriculum_{{ $grade->id }}" class="form-select" required>
                                                        <option value="">Select Curriculum</option>
                                                        @foreach ($curriculums as $c)
                                                            <option value="{{ $c->id }}" {{ old('curriculum_id', $grade->curriculum_id) == $c->id ? 'selected' : '' }}>
                                                                {{ $c->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Grade Name Field -->
                                            <div class="mb-3">
                                                <label for="edit_name_{{ $grade->id }}" class="form-label fw-semibold">
                                                    Grade Name <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="ti ti-school"></i></span>
                                                    <input type="text" 
                                                           name="name" 
                                                           id="edit_name_{{ $grade->id }}" 
                                                           maxlength="30" 
                                                           class="form-control" 
                                                           value="{{ old('name', $grade->name) }}" 
                                                           required>
                                                </div>
                                                <small class="text-muted fs-11">Max 30 characters</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex align-items-center justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary fw-semibold">Update Grade</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Edit Grade Modal -->
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                            <i class="ti ti-school fs-36 mb-2 text-secondary d-block"></i>
                            <h6 class="fw-semibold">No grade found</h6>
                            <p class="fs-13 text-muted mb-0">Try adjusting your search filter or add a new grade.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Footer -->
@if ($grades->hasPages() || $grades->total() > 0)
    <div class="d-flex align-items-center justify-content-between flex-wrap p-3 border-top bg-light">
        <div class="text-muted fs-13 mb-2 mb-md-0">
            Showing {{ $grades->firstItem() ?? 0 }} to {{ $grades->lastItem() ?? 0 }} of {{ $grades->total() }} grades
        </div>
        <div class="pagination-container">
            {{ $grades->links() }}
        </div>
    </div>
@endif
