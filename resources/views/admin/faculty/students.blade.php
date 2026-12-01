@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.show', $faculty->id) }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back to Faculty Profile">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-1 d-flex align-items-center gap-2 flex-wrap">
                    <i class="ti ti-users me-1 text-primary"></i> Students under {{ $faculty->user->name ?? 'Staff' }}
                    <span class="badge bg-soft-primary text-primary fs-12 border border-primary border-opacity-25">{{ $faculty->faculty_code }}</span>
                </h4>
                <p class="text-muted fs-13 mb-0">List of students and tuition classes under this staff only.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.show', $faculty->id) }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-id me-1 fs-18"></i> Staff Profile
            </a>
            <a href="{{ route('admin.faculty.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-list me-1 fs-18"></i> Staff Directory
            </a>
        </div>
    </div>

    <!-- Faculty Summary Mini Banner -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl bg-light-primary text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold fs-22 flex-shrink-0" style="width: 58px; height: 58px;">
                            {{ strtoupper(substr($faculty->user->name ?? 'F', 0, 1)) }}
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h5 class="fw-bold text-dark mb-0">{{ $faculty->user->name ?? 'N/A' }}</h5>
                                <span class="badge bg-soft-primary text-primary fs-11 border border-primary border-opacity-25">{{ $faculty->faculty_code }}</span>
                                @if (($faculty->status ?? 'active') === 'active')
                                    <span class="badge bg-success-light text-success fs-11 fw-bold">Active Staff</span>
                                @else
                                    <span class="badge bg-danger-light text-danger fs-11 fw-bold">Inactive Staff</span>
                                @endif
                            </div>
                            <div class="text-muted fs-13 d-flex flex-wrap gap-3">
                                <span><i class="ti ti-mail text-muted me-1"></i>{{ $faculty->user->email ?? 'N/A' }}</span>
                                <span><i class="ti ti-phone text-muted me-1"></i>{{ $faculty->phone ?? 'N/A' }}</span>
                                @if($faculty->qualification)
                                    <span><i class="ti ti-school text-muted me-1"></i>{{ $faculty->qualification }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-light-subtle">
                                <span class="text-muted fs-11 fw-semibold d-block">Total Students</span>
                                <span class="fs-18 fw-bold text-dark">{{ $totalCount }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-success-subtle">
                                <span class="text-success fs-11 fw-semibold d-block">Active / Current</span>
                                <span class="fs-18 fw-bold text-success">{{ $activeCount }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded-3 bg-secondary-subtle">
                                <span class="text-secondary fs-11 fw-semibold d-block">Completed</span>
                                <span class="fs-18 fw-bold text-secondary">{{ $completedCount }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter and Search Row -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.faculty.students', $faculty->id) }}" method="GET" class="row g-3 align-items-center">
                <!-- Status Filter Pills -->
                <div class="col-md-6 col-lg-7">
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('admin.faculty.students', array_merge(['id' => $faculty->id], request()->except('status', 'page'))) }}" 
                           class="btn {{ !request()->filled('status') ? 'btn-primary' : 'btn-outline-primary' }} fw-semibold">
                            All Students ({{ $totalCount }})
                        </a>
                        <a href="{{ route('admin.faculty.students', array_merge(['id' => $faculty->id, 'status' => 'active'], request()->except('status', 'page'))) }}" 
                           class="btn {{ request('status') === 'active' ? 'btn-success' : 'btn-outline-success' }} fw-semibold">
                            Current / Active ({{ $activeCount }})
                        </a>
                        <a href="{{ route('admin.faculty.students', array_merge(['id' => $faculty->id, 'status' => 'completed'], request()->except('status', 'page'))) }}" 
                           class="btn {{ request('status') === 'completed' ? 'btn-secondary' : 'btn-outline-secondary' }} fw-semibold">
                            Completed ({{ $completedCount }})
                        </a>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="col-md-6 col-lg-5">
                    @if(request()->filled('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <div class="input-group">
                        <input type="text" 
                               name="search" 
                               class="form-control form-control-sm" 
                               placeholder="Search by student name, enrollment #, subject, batch..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-sm btn-primary" type="submit">
                            <i class="ti ti-search me-1"></i> Search
                        </button>
                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters">
                                <i class="ti ti-x"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-school me-2 text-primary"></i> Assigned Students List
            </h5>
            <span class="text-muted fs-13">
                Showing {{ $tuitions->total() }} student record{{ $tuitions->total() == 1 ? '' : 's' }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr class="text-secondary fs-12 uppercase">
                        <th class="ps-3">Student Name & Enrollment #</th>
                        <th>Contact Details</th>
                        <th>Curriculum & Grade</th>
                        <th>Course Type</th>
                        <th>Enrolled Subjects</th>
                        <th>Allotted Batch</th>
                        <th>Joined Date</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tuitions as $subject)
                        @php
                            $student = $subject->studentDetail ?? ($subject->application ? $subject->application->studentDetail : null);
                            $isCompleted = ($subject->status === 'completed');
                        @endphp
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13 me-2" style="width: 36px; height: 36px;">
                                        {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        @if($student)
                                            <a href="{{ route('admin.students.show', $student->id) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                                {{ $student->student_name }}
                                            </a>
                                            <div>
                                                <span class="badge bg-light text-muted border px-1.5 py-0.5 fs-11">
                                                    {{ $student->enrollment_number }}
                                                </span>
                                            </div>
                                        @else
                                            <span class="fw-bold text-dark">N/A</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($student)
                                    <div><i class="ti ti-phone text-muted me-1"></i>{{ $student->phone_number ?? 'N/A' }}</div>
                                    @if($student->email)
                                        <div class="text-muted fs-12"><i class="ti ti-mail text-muted me-1"></i>{{ $student->email }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $subject->curriculum }}</div>
                                <div class="text-muted fs-12">{{ $subject->grade }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-semibold">
                                    {{ $subject->course_type ?? 'Regular' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-primary fs-13">{{ $subject->subjects }}</div>
                            </td>
                            <td>
                                @if($subject->batches && $subject->batches->count() > 0)
                                    @foreach($subject->batches as $batch)
                                        <a href="{{ route('admin.batches.show', $batch->id) }}" class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12 text-decoration-none me-1">
                                            <i class="ti ti-school me-1"></i>{{ $batch->batch_code }}
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-muted fs-12">Unassigned (1-on-1)</span>
                                @endif
                            </td>
                            <td>
                                <span>{{ $subject->joined_date ? \Carbon\Carbon::parse($subject->joined_date)->format('d M Y') : 'N/A' }}</span>
                            </td>
                            <td>
                                @if($isCompleted)
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 fs-11 uppercase fw-bold">
                                        <i class="ti ti-check me-1"></i>Completed
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 uppercase fw-bold">
                                        <i class="ti ti-activity me-1"></i>Active (Current)
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex align-items-center gap-1">
                                    @if($student)
                                        <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-icon btn-light text-primary hover-shadow" title="View Student Profile">
                                            <i class="ti ti-user fs-15"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.tuition.edit', $subject->id) }}" class="btn btn-sm btn-icon btn-light text-secondary hover-shadow" title="Edit Tuition Course">
                                        <i class="ti ti-edit fs-15"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <div class="py-3">
                                    <i class="ti ti-school-off fs-40 text-secondary mb-2 d-block"></i>
                                    <h6 class="fw-bold text-dark">No Students Found Under This Staff</h6>
                                    @if(request()->filled('search') || request()->filled('status'))
                                        <p class="fs-13 text-muted mb-3">No students match your active filter criteria.</p>
                                        <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-sm btn-outline-primary">
                                            Reset Filters
                                        </a>
                                    @else
                                        <p class="fs-13 text-muted mb-0">No tuition courses or students have been assigned to {{ $faculty->user->name ?? 'this staff' }} yet.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if ($tuitions->hasPages())
            <div class="d-flex align-items-center justify-content-between p-3 border-top flex-wrap gap-2">
                <div class="text-muted fs-13">
                    Showing {{ $tuitions->firstItem() }} to {{ $tuitions->lastItem() }} of {{ $tuitions->total() }} entries
                </div>
                <div>
                    {{ $tuitions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
