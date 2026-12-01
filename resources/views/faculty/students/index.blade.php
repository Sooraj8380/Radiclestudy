@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-users me-2 text-primary"></i>My Students Directory
            </h4>
            <p class="text-muted fs-13 mb-0">Directory of students enrolled in your allotted batches and tuition subjects.</p>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Tabs & Search Row -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <!-- Modern Underline Tabs (Admin Style) -->
        <ul class="nav custom-underline-tabs mb-0" id="studentStatusTabs">
            <li class="nav-item">
                <a href="{{ route('faculty.students.index', request()->except(['status', 'page'])) }}"
                   class="nav-link tab-green {{ !request('status') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16"></i> All Students
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.students.index', array_merge(request()->except(['page']), ['status' => 'active'])) }}"
                   class="nav-link tab-blue {{ request('status') === 'active' ? 'active' : '' }}">
                    <i class="ti ti-circle-check fs-16"></i> Active
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['active'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.students.index', array_merge(request()->except(['page']), ['status' => 'inactive'])) }}"
                   class="nav-link tab-orange {{ request('status') === 'inactive' ? 'active' : '' }}">
                    <i class="ti ti-lock fs-16"></i> Inactive
                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['inactive'] }}</span>
                </a>
            </li>
        </ul>

        <!-- Search Form -->
        <form action="{{ route('faculty.students.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search name, enrollment #..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ route('faculty.students.index', request()->except('search')) }}" class="btn btn-outline-secondary border-start-0">
                        <i class="ti ti-x fs-12"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm">Search</button>
        </form>
    </div>

    <!-- Students Card Table -->
    <div class="card border shadow-none mb-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Enrollment #</th>
                            <th>Student Name</th>
                            <th>Parent / Guardian</th>
                            <th>Phone & Email</th>
                            <th>Courses / Subjects</th>
                            <th>Allotted Batches</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12">
                                        {{ $student->enrollment_number }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13 me-2" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('faculty.students.show', $student->id) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                                {{ $student->student_name }}
                                            </a>
                                            <div class="text-muted fs-11">{{ $student->student_type ?? 'Regular Student' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $student->parent_name ?? 'N/A' }}</div>
                                    <small class="text-muted fs-11">({{ $student->relationship ?? 'Parent' }})</small>
                                </td>
                                <td>
                                    <div class="text-dark">{{ $student->phone_number ?? 'N/A' }}</div>
                                    <small class="text-muted text-truncate d-block" style="max-width: 140px;">{{ $student->email ?? '' }}</small>
                                </td>
                                <td>
                                    @if($student->tuitionSubjects && $student->tuitionSubjects->count() > 0)
                                        @foreach($student->tuitionSubjects->take(2) as $ts)
                                            <span class="badge bg-light text-dark border px-2 py-0.5 fs-11 d-inline-block mb-1">
                                                {{ $ts->subjects }} ({{ $ts->grade }})
                                            </span>
                                        @endforeach
                                        @if($student->tuitionSubjects->count() > 2)
                                            <span class="text-muted fs-11">+{{ $student->tuitionSubjects->count() - 2 }} more</span>
                                        @endif
                                    @else
                                        <span class="text-muted fs-11">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $allBatches = collect();
                                        foreach($student->tuitionSubjects as $ts) {
                                            if($ts->batches) {
                                                $allBatches = $allBatches->merge($ts->batches);
                                            }
                                        }
                                        $allBatches = $allBatches->unique('id');
                                    @endphp
                                    @if($allBatches->count() > 0)
                                        @foreach($allBatches->take(2) as $b)
                                            <a href="{{ route('faculty.batches.show', $b->id) }}" class="badge bg-primary-subtle text-primary px-2 py-0.5 fs-11 text-decoration-none d-inline-block mb-1">
                                                {{ $b->batch_code }}
                                            </a>
                                        @endforeach
                                        @if($allBatches->count() > 2)
                                            <span class="text-muted fs-11">+{{ $allBatches->count() - 2 }} more</span>
                                        @endif
                                    @else
                                        <span class="text-muted fs-11">No Batch</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->status === 'active')
                                        <span class="badge bg-success-subtle text-success px-2 py-1 fs-11 fw-bold uppercase">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 fs-11 fw-bold uppercase">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('faculty.attendance.student_sheet', ['student_id' => $student->id]) }}" class="btn btn-sm btn-outline-success py-1 px-2.5 fs-12 fw-semibold shadow-none" title="View Attendance Sheet">
                                            <i class="ti ti-clipboard-check me-1"></i> Attendance
                                        </a>
                                        <a href="{{ route('faculty.students.show', $student->id) }}" class="btn btn-sm btn-primary py-1 px-3 fs-12 fw-semibold shadow-sm">
                                            <i class="ti ti-user me-1"></i> View Profile
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="ti ti-users-minus fs-40 d-block mb-2 text-muted"></i>
                                    <h6 class="fw-bold text-dark">No Students Found</h6>
                                    <p class="fs-13 text-muted mb-0">No students are currently enrolled in batches allotted to you.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($students->hasPages())
                <div class="card-footer bg-white py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="fs-12 text-muted">
                        Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
                    </div>
                    <div>
                        {{ $students->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
