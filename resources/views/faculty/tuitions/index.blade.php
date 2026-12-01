@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-book me-2 text-primary"></i>Staff Tuition Courses List
            </h4>
            <p class="text-muted fs-13 mb-0">Detailed list of all tuition course enrollments assigned to you.</p>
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

    <!-- Status Tabs & Search Row -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <!-- Modern Underline Tabs (Admin Style) -->
        <ul class="nav custom-underline-tabs mb-0" id="tuitionStatusTabs">
            <li class="nav-item">
                <a href="{{ route('faculty.tuitions.index', request()->except(['status', 'page'])) }}"
                   class="nav-link tab-green {{ !request('status') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16"></i> All Tuitions
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.tuitions.index', array_merge(request()->except(['page']), ['status' => 'active'])) }}"
                   class="nav-link tab-blue {{ request('status') === 'active' ? 'active' : '' }}">
                    <i class="ti ti-activity fs-16"></i> Current Tuitions
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['active'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.tuitions.index', array_merge(request()->except(['page']), ['status' => 'completed'])) }}"
                   class="nav-link tab-orange {{ request('status') === 'completed' ? 'active' : '' }}">
                    <i class="ti ti-circle-check fs-16"></i> Completed Tuitions
                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['completed'] }}</span>
                </a>
            </li>
        </ul>

        <!-- Search Form -->
        <form action="{{ route('faculty.tuitions.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search student, subject..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ route('faculty.tuitions.index', request()->except('search')) }}" class="btn btn-outline-secondary border-start-0">
                        <i class="ti ti-x fs-12"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm">Search</button>
        </form>
    </div>

    <!-- Tuition Table Card -->
    <div class="card border shadow-none mb-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Student Name & Enrollment #</th>
                            <th>Curriculum & Grade</th>
                            <th>Subject</th>
                            <th>Course Type</th>
                            <th>Allotted Batch</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tuitions as $tuition)
                            @php
                                $student = $tuition->studentDetail ?? ($tuition->application ? $tuition->application->studentDetail : null);
                                $isCompleted = ($tuition->status === 'completed');
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13 me-2" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            @if($student)
                                                <a href="{{ route('faculty.students.show', $student->id) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                                    {{ $student->student_name }}
                                                </a>
                                                <div>
                                                    <span class="badge bg-primary-subtle text-primary fw-semibold px-1.5 py-0.5 fs-11">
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
                                    <div class="fw-semibold text-dark">{{ $tuition->curriculum }}</div>
                                    <div class="text-muted fs-12">{{ $tuition->grade }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary fs-14">{{ $tuition->subjects }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-semibold">
                                        {{ $tuition->course_type ?? 'Regular' }}
                                    </span>
                                </td>
                                <td>
                                    @if($tuition->batches && $tuition->batches->count() > 0)
                                        @foreach($tuition->batches as $batch)
                                            <a href="{{ route('faculty.batches.show', $batch->id) }}" class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12 text-decoration-none me-1">
                                                <i class="ti ti-school me-1"></i>{{ $batch->batch_code }}
                                            </a>
                                        @endforeach
                                    @else
                                        <span class="text-muted fs-12">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <span>{{ $tuition->joined_date ? \Carbon\Carbon::parse($tuition->joined_date)->format('d M Y') : 'N/A' }}</span>
                                </td>
                                <td>
                                    @if($isCompleted)
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-12 fw-bold">
                                            <i class="ti ti-circle-check fs-13 me-1 text-secondary"></i>Completed
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-12 fw-bold">
                                            <i class="ti ti-activity fs-13 me-1 text-success"></i>Current (Active)
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        @php $effMeet = $tuition->effective_meet_link; @endphp
                                        @if($effMeet && $effMeet->isReal())
                                            <a href="{{ route('meet.join', $effMeet->id) }}" target="_blank" class="btn btn-sm btn-success py-1 px-2.5 fs-12 fw-semibold" title="Join Google Meet Class ({{ $effMeet->meet_link }})">
                                                <i class="ti ti-video me-1"></i> Meet
                                            </a>
                                        @elseif($effMeet)
                                            <form action="{{ route('faculty.meetings.generate_real', $effMeet->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning py-1 px-2 fs-11 fw-semibold" title="Generate authentic Google Meet room via Google API">
                                                    <i class="ti ti-sparkles me-1"></i> Gen Meet
                                                </button>
                                            </form>
                                        @endif
                                        @if($student)
                                            <a href="{{ route('faculty.students.show', $student->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 fs-12 fw-semibold" title="View Student Profile">
                                                <i class="ti ti-user me-1"></i> Profile
                                            </a>
                                        @else
                                            <span class="text-muted fs-12">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="ti ti-book-off fs-40 d-block mb-2 text-muted"></i>
                                    <h6 class="fw-bold text-dark">No Tuition Courses Found</h6>
                                    <p class="fs-13 text-muted mb-0">No tuition courses are currently assigned to you.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($tuitions->hasPages())
                <div class="card-footer bg-white py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="fs-12 text-muted">
                        Showing {{ $tuitions->firstItem() }} to {{ $tuitions->lastItem() }} of {{ $tuitions->total() }} tuition courses
                    </div>
                    <div>
                        {{ $tuitions->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
