@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-users me-2 text-primary"></i>Student Details Management</h4>
            <p class="text-muted fs-13 mb-0">Track all enrolled tuition students, enrollment numbers, subjects, and payment records.</p>
        </div>
        <div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-primary btn-md me-2 fw-semibold">
                <i class="ti ti-receipt-2 me-1 fs-16"></i> Monthly Payments
            </a>
            <a href="{{ route('admin.application.index') }}" class="btn btn-primary btn-md fw-semibold">
                <i class="ti ti-file-text me-1 fs-16"></i>  Applications List
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter & Search Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.students.index') }}" method="GET">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-flat">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="ti ti-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                   placeholder="Search by Enrollment #, Name, Phone, Email, Parent..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="student_type" class="form-select">
                            <option value="">All Student Types</option>
                            <option value="New Joinee" {{ request('student_type') == 'New Joinee' ? 'selected' : '' }}>New Joinee</option>
                            <option value="Previous Student" {{ request('student_type') == 'Previous Student' ? 'selected' : '' }}>Previous Student</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="ti ti-filter me-1"></i> Filter
                        </button>
                        @if(request()->anyFilled(['search', 'student_type', 'status']))
                            <a href="{{ route('admin.students.index') }}" class="btn btn-light text-muted" title="Reset Filters">
                                <i class="ti ti-rotate-clockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Cards / Table List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="ti ti-list me-1 text-primary"></i> Total Registered Students ({{ $students->total() }})
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-secondary fs-12 uppercase">
                        <th class="ps-3">Enrollment #</th>
                        <th>Student Details</th>
                        <th>Type</th>
                        <th>Parent Info</th>
                        <th>Contact</th>
                        <th>Tuition Subjects</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="fs-13">
                    @forelse ($students as $student)
                        <tr>
                            <td class="ps-3">
                                <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12 border border-primary-subtle">
                                    <i class="ti ti-id me-1"></i>{{ $student->enrollment_number }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-14">{{ $student->student_name }}</div>
                                <div class="text-muted fs-12">
                                    @if($student->gender)<span class="me-2">{{ $student->gender }}</span>@endif
                                    @if($student->location)<span><i class="ti ti-map-pin fs-12 me-1"></i>{{ $student->location }}</span>@endif
                                </div>
                            </td>
                            <td>
                                @if($student->student_type === 'Previous Student')
                                    <span class="badge bg-info-subtle text-info fw-semibold px-2 py-1">Previous Student</span>
                                @else
                                    <span class="badge bg-success-subtle text-success fw-semibold px-2 py-1">New Joinee</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $student->parent_name ?? 'N/A' }}</div>
                                <div class="text-muted fs-12">{{ $student->relationship ?? 'Parent' }}</div>
                            </td>
                            <td>
                                <div><i class="ti ti-phone text-muted me-1 fs-12"></i>{{ $student->phone_number ?? 'N/A' }}</div>
                                <div class="text-muted fs-12"><i class="ti ti-mail text-muted me-1 fs-12"></i>{{ $student->email ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-semibold">
                                    <i class="ti ti-book me-1 text-primary"></i>{{ $student->tuitionSubjects->count() }} Course(s)
                                </span>
                            </td>
                            <td>
                                @if($student->status === 'active')
                                    <span class="badge bg-success text-white px-2 py-1 fs-11">Active</span>
                                @elseif($student->status === 'completed')
                                    <span class="badge bg-info text-white px-2 py-1 fs-11">Completed</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 fs-11">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.payments.student', $student->id) }}" 
                                   class="btn btn-sm btn-outline-success fw-semibold me-1"
                                   title="View Fee & Payment Details">
                                    <i class="ti ti-receipt me-1"></i> Fees
                                </a>
                                <a href="{{ route('admin.students.show', $student->id) }}" 
                                   class="btn btn-sm btn-outline-primary fw-semibold me-1"
                                   title="View Full Student Details">
                                    <i class="ti ti-eye me-1"></i> Profile
                                </a>
                                <a href="{{ route('admin.students.edit', $student->id) }}" 
                                   class="btn btn-sm btn-outline-secondary fw-semibold"
                                   title="Edit Student Profile & Login Credentials">
                                    <i class="ti ti-edit me-1"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="ti ti-users-minus fs-40 text-secondary mb-2 d-block"></i>
                                    <p class="fw-medium mb-0">No student records found matching your filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($students->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
