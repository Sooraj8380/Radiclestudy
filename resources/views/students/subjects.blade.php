@extends('students.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-book-2 me-2 text-primary"></i>My Enrolled Subjects
            </h4>
            <p class="text-muted fs-13 mb-0">Overview of subjects assigned to you across curricula, along with assigned faculty tutors and allotted batches.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Dashboard
            </a>
            <a href="{{ route('student.tuitions') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="ti ti-school me-1"></i> View All Tuitions
            </a>
        </div>
    </div>

    <!-- Metric Counter Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Total Subjects</span>
                        <h3 class="fw-bold mb-0 text-dark mt-1">{{ $statusCounts['all'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-books fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Active (In Progress)</span>
                        <h3 class="fw-bold mb-0 text-success mt-1">{{ $statusCounts['active'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-activity fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-muted fw-bold text-uppercase">Completed Subjects</span>
                        <h3 class="fw-bold mb-0 text-info mt-1">{{ $statusCounts['completed'] }}</h3>
                    </div>
                    <div class="avatar avatar-md bg-info-subtle text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card with Filter Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white pt-3 pb-0 border-bottom">
            <!-- Modern Tabs with Pill Badges -->
            <ul class="nav custom-underline-tabs mb-0" id="subjectFilterTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $currentStatus === 'all' ? 'active' : '' }}" href="{{ route('student.subjects', ['status' => 'all']) }}" data-filter="all">
                        <i class="ti ti-list"></i>
                        <span>All Subjects</span>
                        <span class="tab-pill-badge badge-blue">{{ $statusCounts['all'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-green {{ $currentStatus === 'active' ? 'active' : '' }}" href="{{ route('student.subjects', ['status' => 'active']) }}" data-filter="active">
                        <i class="ti ti-player-play"></i>
                        <span>Active</span>
                        <span class="tab-pill-badge badge-green">{{ $statusCounts['active'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-blue {{ $currentStatus === 'completed' ? 'active' : '' }}" href="{{ route('student.subjects', ['status' => 'completed']) }}" data-filter="completed">
                        <i class="ti ti-circle-check"></i>
                        <span>Completed</span>
                        <span class="tab-pill-badge badge-blue">{{ $statusCounts['completed'] }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Subject Name</th>
                            <th>Curriculum & Grade</th>
                            <th>Course Type</th>
                            <th>Assigned Faculty / Tutor</th>
                            <th>Assigned Batch</th>
                            <th>Monthly Fee</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                            <th class="pe-3 text-end">Live Classroom</th>
                        </tr>
                    </thead>
                    <tbody id="studentSubjectsTbody">
                        @forelse($subjects as $item)
                            @php
                                $batch = $item->batches->first();
                                $faculty = $item->faculty ?? ($batch ? $batch->faculty : null);
                                $facultyName = $faculty->user->name ?? 'Faculty Assigned';
                                $itemStatus = strtolower($item->status ?? 'active');
                            @endphp
                            <tr data-subject-status="{{ $itemStatus }}">
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px;">
                                            <i class="ti ti-book fs-16"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark fs-14">{{ $item->subjects }}</div>
                                            <small class="text-muted">Code: SUB-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->curriculum }}</div>
                                    <span class="text-muted fs-12">{{ $item->grade }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $item->course_type ?? 'Regular Tuition' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-xs rounded-circle bg-info-subtle text-info fw-bold d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 11px;">
                                            {{ strtoupper(substr($facultyName, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $facultyName }}</div>
                                            @if($faculty && $faculty->faculty_code)
                                                <small class="text-muted fs-11 font-monospace">{{ $faculty->faculty_code }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($batch)
                                        <div class="fw-semibold text-primary">{{ $batch->batch_name }}</div>
                                        <span class="badge bg-light text-muted border fs-11 font-monospace">{{ $batch->batch_code }}</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 fs-11">
                                            <i class="ti ti-user me-1"></i> 1-on-1 Individual
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if(($item->monthly_fee ?? 0) > 0)
                                        <span class="fw-bold text-success">₹{{ number_format($item->monthly_fee, 2) }}</span>
                                        <small class="text-muted d-block fs-11">/ month</small>
                                    @elseif(($item->hourly_fee ?? 0) > 0)
                                        <span class="fw-bold text-success">₹{{ number_format($item->hourly_fee, 2) }}</span>
                                        <small class="text-muted d-block fs-11">/ hour</small>
                                    @else
                                        <span class="text-muted">Standard</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">{{ $item->joined_date ? \Carbon\Carbon::parse($item->joined_date)->format('d M Y') : 'N/A' }}</span>
                                </td>
                                <td>
                                    @if($itemStatus === 'completed')
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-11 fw-bold rounded-pill">
                                            <i class="ti ti-circle-check me-1"></i> Completed
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-11 fw-bold rounded-pill">
                                            <i class="ti ti-circle-filled me-1 fs-8"></i> Active
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('student.attendance.index', ['subject_id' => $item->id]) }}" class="btn btn-sm btn-outline-primary py-1 px-2 fs-12 fw-semibold d-inline-flex align-items-center gap-1 shadow-none" title="View Subject Attendance">
                                            <i class="ti ti-clipboard-check"></i> Attendance
                                        </a>
                                        @php $effMeet = $item->effective_meet_link; @endphp
                                        @if($effMeet && $effMeet->isReal())
                                            <a href="{{ route('meet.join', $effMeet->id) }}" target="_blank" class="btn btn-sm btn-success py-1 px-2.5 fs-12 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm">
                                                <i class="ti ti-video"></i> Join Class
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="ti ti-book-off fs-40 text-muted d-block mb-2"></i>
                                    <h6 class="fw-bold mb-1">No subjects found</h6>
                                    <p class="fs-12 mb-0">No subjects are currently listed under this tab.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
