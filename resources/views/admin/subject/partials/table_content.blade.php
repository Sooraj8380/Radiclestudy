<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 50px;">#</th>
                <th>Subject Name</th>
                <th>Subject Code</th>
                <th>Curriculum</th>
                <th>Grade</th>
                <th>Description</th>
                <th class="text-end" style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subjects as $index => $subject)
                <tr>
                    <td>{{ $subjects->firstItem() + $index }}</td>
                    <td>
                        <span class="fw-bold text-dark fs-14">{{ $subject->subject_name }}</span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark font-monospace border fs-13 px-2 py-1">
                            <i class="ti ti-tag me-1 text-primary"></i>{{ $subject->subject_code }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">
                            <i class="ti ti-notebook me-1"></i>{{ $subject->curriculum->name ?? ($subject->curriculum ?: 'N/A') }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border fw-semibold px-2 py-1">
                            <i class="ti ti-school me-1 text-primary"></i>{{ $subject->grade->name ?? ($subject->class ?: 'N/A') }}
                        </span>
                    </td>
                    <td>
                        <span class="text-muted fs-13">
                            {{ Str::limit($subject->description ?? 'N/A', 35) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <!-- Edit Button (Modal trigger) -->
                            <button class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editSubjectModal{{ $subject->id }}"
                                    title="Edit Subject">
                                <i class="ti ti-edit"></i>
                            </button>

                            <!-- Delete Button Triggering Common Delete Modal -->
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#commonDeleteModal" 
                                    data-route="{{ route('admin.subject.destroy', $subject->id) }}" 
                                    data-item-name="{{ $subject->subject_name }}"
                                    title="Delete Subject">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>

                        <!-- Edit Subject Modal -->
                        <div class="modal fade text-start" id="editSubjectModal{{ $subject->id }}" tabindex="-1" aria-labelledby="editSubjectModalLabel{{ $subject->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                     <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title text-white fs-16" id="editSubjectModalLabel{{ $subject->id }}">
                                            <i class="ti ti-edit me-1"></i> Edit Subject - {{ $subject->subject_name }} ({{ $subject->subject_code }})
                                        </h5>
                                        <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                                    </div>
                                    <form action="{{ route('admin.subject.update', $subject->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4">
                                             <!-- Curriculum (Dynamic Select Box) -->
                                            <div class="mb-3">
                                                <label for="edit_curriculum_{{ $subject->id }}" class="form-label fw-semibold">Curriculum <span class="text-danger">*</span></label>
                                                <select name="curriculum_id" 
                                                        id="edit_curriculum_{{ $subject->id }}" 
                                                        class="form-select edit-curriculum-select" 
                                                        data-subject-id="{{ $subject->id }}" 
                                                        required>
                                                    <option value="">Select Curriculum</option>
                                                    @foreach ($curriculums as $c)
                                                        <option value="{{ $c->id }}" {{ old('curriculum_id', $subject->curriculum_id) == $c->id ? 'selected' : '' }}>
                                                            {{ $c->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Class / Grade (Dynamic Cascading Select Box) -->
                                            <div class="mb-3">
                                                <label for="edit_grade_{{ $subject->id }}" class="form-label fw-semibold">Grade <span class="text-danger">*</span></label>
                                                <select name="grade_id" id="edit_grade_{{ $subject->id }}" class="form-select" required>
                                                    <option value="">Select Grade</option>
                                                    @foreach ($grades->where('curriculum_id', $subject->curriculum_id) as $g)
                                                        <option value="{{ $g->id }}" {{ old('grade_id', $subject->grade_id) == $g->id ? 'selected' : '' }}>
                                                            {{ $g->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted fs-11">Changing curriculum will update the available grades</small>
                                            </div>

                                            <!-- Subject Name -->
                                            <div class="mb-3">
                                                <label for="edit_subject_name_{{ $subject->id }}" class="form-label fw-semibold">Subject Name <span class="text-danger">*</span></label>
                                                <input type="text" name="subject_name" id="edit_subject_name_{{ $subject->id }}" maxlength="30" class="form-control" value="{{ old('subject_name', $subject->subject_name) }}" required>
                                                <small class="text-muted fs-11">Max 30 characters</small>
                                            </div>

                                            <!-- Subject Code -->
                                            <div class="mb-3">
                                                <label for="edit_subject_code_{{ $subject->id }}" class="form-label fw-semibold">Subject Code <span class="text-danger">*</span></label>
                                                <input type="text" name="subject_code" id="edit_subject_code_{{ $subject->id }}" maxlength="10" class="form-control" value="{{ old('subject_code', $subject->subject_code) }}" required>
                                                <small class="text-muted fs-11">Max 10 characters</small>
                                            </div>

                                            <!-- Description -->
                                            <div class="mb-3">
                                                <label for="edit_description_{{ $subject->id }}" class="form-label fw-semibold">Description</label>
                                                <textarea name="description" id="edit_description_{{ $subject->id }}" rows="3" maxlength="100" class="form-control">{{ old('description', $subject->description) }}</textarea>
                                                <small class="text-muted fs-11">Max 100 characters</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex align-items-center justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Update Subject</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- /Edit Subject Modal -->
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="text-muted">
                            <i class="ti ti-book-off fs-36 mb-2 text-secondary d-block"></i>
                            <h6 class="fw-semibold">No subjects found</h6>
                            <p class="fs-13 text-muted mb-0">Try adjusting your search filter or add a new subject.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Footer -->
@if ($subjects->hasPages() || $subjects->total() > 0)
    <div class="d-flex align-items-center justify-content-between flex-wrap p-3 border-top bg-light">
        <div class="text-muted fs-13 mb-2 mb-md-0">
            Showing {{ $subjects->firstItem() ?? 0 }} to {{ $subjects->lastItem() ?? 0 }} of {{ $subjects->total() }} subjects
        </div>
        <div class="pagination-container">
            {{ $subjects->links() }}
        </div>
    </div>
@endif
