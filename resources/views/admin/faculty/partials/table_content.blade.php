<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th class="ps-3" style="width: 140px;">Faculty Code</th>
                <th>Staff Name</th>
                <th>Auth Email</th>
                <th>Phone Number</th>
                <th>Status</th>
                <th class="text-end pe-3" style="width: 130px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($faculties as $faculty)
                <tr>
                    <td class="ps-3">
                        <span class="badge bg-soft-primary text-primary fw-bold fs-12 px-2 py-1 border border-primary border-opacity-25">
                            {{ $faculty->faculty_code }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm bg-light-primary text-primary rounded-circle me-2 d-flex align-items-center justify-content-center fw-bold fs-14">
                                {{ strtoupper(substr($faculty->user->name ?? 'F', 0, 1)) }}
                            </div>
                            <div>
                                <span class="fw-semibold text-dark">{{ $faculty->user->name ?? 'N/A' }}</span>
                                @if($faculty->country || $faculty->timezone)
                                    <div class="text-muted fs-11 mt-0.5">
                                        @if($faculty->country)<i class="ti ti-map-pin me-0.5 text-primary"></i>{{ $faculty->country }}@endif
                                        @if($faculty->country && $faculty->timezone) &bull; @endif
                                        @if($faculty->timezone)<i class="ti ti-clock me-0.5 text-muted"></i>{{ $faculty->timezone }}@endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-body fs-13"><i class="ti ti-mail text-muted me-1"></i>{{ $faculty->user->email ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <span class="text-body fs-13"><i class="ti ti-phone text-muted me-1"></i>{{ $faculty->phone }}</span>
                    </td>
                    <td>
                        <form action="{{ route('admin.faculty.status', $faculty->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 p-0" title="Click to toggle status">
                                @if (($faculty->status ?? 'active') === 'active')
                                    <span class="badge bg-success-light text-success fs-12 px-2 py-1 fw-bold d-inline-flex align-items-center">
                                        <i class="ti ti-circle-check me-1 fs-12"></i> Active
                                    </span>
                                @else
                                    <span class="badge bg-danger-light text-danger fs-12 px-2 py-1 fw-bold d-inline-flex align-items-center">
                                        <i class="ti ti-circle-x me-1 fs-12"></i> Inactive
                                    </span>
                                @endif
                            </button>
                        </form>
                    </td>
                    <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1">
                            <!-- View Faculty Details Button -->
                            <a href="{{ route('admin.faculty.show', $faculty->id) }}" 
                               class="btn btn-sm btn-icon btn-light text-info hover-shadow" 
                               title="View Staff Details">
                                <i class="ti ti-eye fs-16"></i>
                            </a>

                            <!-- View Staff Timing & Schedule Button -->
                            <a href="{{ route('admin.faculty.schedule', $faculty->id) }}" 
                               class="btn btn-sm btn-icon btn-light text-warning hover-shadow" 
                               title="View Timings & Class Schedule">
                                <i class="ti ti-calendar-time fs-16"></i>
                            </a>

                            <!-- View Attendance & Working Hours Button -->
                            <a href="{{ route('admin.faculty.attendance_hours', $faculty->id) }}" 
                               class="btn btn-sm btn-icon btn-light hover-shadow" 
                               style="color: #7c3aed;" 
                               title="View Attendance & Working Hours">
                                <i class="ti ti-clock-hour-4 fs-16"></i>
                            </a>

                            <!-- View Assigned Students Button -->
                            <a href="{{ route('admin.faculty.students', $faculty->id) }}" 
                               class="btn btn-sm btn-icon btn-light text-success hover-shadow" 
                               title="View Assigned Students">
                                <i class="ti ti-users fs-16"></i>
                            </a>

                            <!-- Edit Faculty Button -->
                            <a href="{{ route('admin.faculty.edit', $faculty->id) }}" 
                               class="btn btn-sm btn-icon btn-light text-primary hover-shadow" 
                               title="Edit Faculty">
                                <i class="ti ti-edit fs-16"></i>
                            </a>

                            <!-- Delete Faculty Button -->
                            <button type="button" 
                                    class="btn btn-sm btn-icon btn-light text-danger hover-shadow d-none" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteFacultyModal{{ $faculty->id }}" 
                                    title="Delete Faculty">
                                <i class="ti ti-trash fs-16"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="ti ti-user-x fs-32 d-block mb-2 text-secondary"></i>
                        No staff records found matching your criteria.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Links -->
@if ($faculties->hasPages())
    <div class="d-flex align-items-center justify-content-between p-3 border-top flex-wrap gap-2">
        <div class="text-muted fs-13">
            Showing {{ $faculties->firstItem() }} to {{ $faculties->lastItem() }} of {{ $faculties->total() }} entries
        </div>
        <div>
            {{ $faculties->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
