@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('admin.batches.index') }}" class="btn btn-icon btn-sm btn-light border text-muted">
                    <i class="ti ti-arrow-left fs-16"></i>
                </a>
                <h4 class="fw-bold mb-0">
                    <i class="ti ti-stack-2 me-2 text-primary"></i>Batch: {{ $batch->batch_code }} - {{ $batch->batch_name }}
                </h4>
            </div>
            <p class="text-muted fs-13 mb-0 ps-4">View batch schedule, subject details, and enrolled tuition students.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.batches.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-list me-1 fs-18"></i> All Batches
            </a>
            <a href="{{ route('admin.tuition.index') }}" class="btn btn-outline-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-school me-1 fs-18"></i> Tuition List
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Batch Overview Card -->
        <div class="col-lg-4 col-md-12 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-16">
                        <i class="ti ti-info-circle me-1 text-primary"></i> Batch Information
                    </h5>
                    @if($batch->status === 'open')
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1">Open</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1">Closed</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4 pb-3 border-bottom">
                        <span class="badge bg-primary text-white fs-14 px-3 py-1.5 mb-2">
                            {{ $batch->batch_code }}
                        </span>
                        <h5 class="fw-bold text-dark mb-1">{{ $batch->batch_name }}</h5>
                        <div class="d-flex align-items-center justify-content-center gap-1 mt-2">
                            <span class="badge bg-light text-dark border">{{ $batch->curriculum }}</span>
                            <span class="badge bg-light text-primary border">{{ $batch->grade }}</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold">{{ $batch->subject }}</span>
                        </div>
                    </div>

                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3 fs-13">
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="ti ti-chalkboard-user me-1"></i>Assigned Faculty:</span>
                            @if($batch->faculty && $batch->faculty->user)
                                <div class="text-end">
                                    <a href="{{ route('admin.faculty.show', $batch->faculty->id) }}" class="fw-bold text-primary text-decoration-none">
                                        {{ $batch->faculty->user->name }}
                                    </a>
                                    <small class="text-muted fs-11 d-block">
                                        {{ $batch->faculty->faculty_code }}
                                        @if($batch->faculty->phone)
                                            &bull; {{ $batch->faculty->phone }}
                                        @endif
                                    </small>
                                </div>
                            @else
                                <span class="badge bg-light text-muted border">Unassigned</span>
                            @endif
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="ti ti-calendar me-1"></i>Start Date:</span>
                            <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($batch->start_date)->format('d M Y') }}</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="ti ti-calendar-event me-1"></i>End Date:</span>
                            <span class="fw-semibold text-dark">
                                {{ $batch->end_date ? \Carbon\Carbon::parse($batch->end_date)->format('d M Y') : 'Ongoing' }}
                            </span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="ti ti-users me-1"></i>Student Capacity:</span>
                            <span class="fw-bold {{ $batch->tuitionSubjects->count() >= $batch->max_students ? 'text-danger' : 'text-primary' }}">
                                {{ $batch->tuitionSubjects->count() }} / {{ $batch->max_students }} Students
                            </span>
                        </li>
                        <li class="d-flex justify-content-between align-items-start">
                            <span class="text-muted"><i class="ti ti-calendar-time me-1"></i>Class Schedule:</span>
                            <div class="text-end">
                                @if(!empty($batch->schedules) && is_array($batch->schedules))
                                    @foreach($batch->schedules as $sched)
                                        <div class="mb-1">
                                            <span class="badge bg-light text-dark border fw-semibold fs-11">
                                                <i class="ti ti-calendar text-primary me-1"></i>{{ $sched['day'] ?? '' }}
                                            </span>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11">
                                                <i class="ti ti-clock me-1"></i>{{ $sched['time_slot'] ?? '' }}
                                            </span>
                                        </div>
                                    @endforeach
                                @elseif(!empty($batch->days) && !empty($batch->time_slots))
                                    <span class="fw-semibold text-dark">{{ $batch->formatted_schedule }}</span>
                                @else
                                    <span class="badge bg-light text-muted border">Schedule not set</span>
                                @endif
                            </div>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="text-muted"><i class="ti ti-clock me-1"></i>Created:</span>
                            <span class="text-secondary">{{ $batch->created_at->format('d M Y, h:i A') }}</span>
                        </li>
                    </ul>

                    @if($batch->description)
                        <div class="mt-4 pt-3 border-top">
                            <small class="text-muted fw-semibold text-uppercase fs-11 d-block mb-1">Notes / Description:</small>
                            <p class="text-secondary fs-13 mb-0">{{ $batch->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enrolled Students & Assignment Column -->
        <div class="col-lg-8 col-md-12 mb-4">
            @php
                $isFull = $batch->tuitionSubjects->count() >= $batch->max_students;
            @endphp

            <!-- Enrolled Students Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-16 d-flex align-items-center">
                        <i class="ti ti-users me-2 text-primary"></i> Enrolled Students ({{ $batch->tuitionSubjects->count() }} / {{ $batch->max_students }})
                    </h5>
                    <span class="badge {{ $isFull ? 'bg-danger text-white' : 'bg-primary-subtle text-primary border border-primary-subtle' }} px-2.5 py-1">
                        {{ $batch->max_students - $batch->tuitionSubjects->count() }} seat(s) remaining
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3 fw-bold text-dark fs-13" style="width: 40px;">#</th>
                                    <th class="fw-bold text-dark fs-13">Tuition ID</th>
                                    <th class="fw-bold text-dark fs-13">Student Details</th>
                                    <th class="fw-bold text-dark fs-13">Assigned Date</th>
                                    <th class="text-end pe-3 fw-bold text-dark fs-13" style="min-width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($batch->tuitionSubjects as $idx => $ts)
                                    @php
                                        $studentDetail = $ts->studentDetail ?? $ts->application?->studentDetail;
                                        $sName = $studentDetail->student_name ?? $ts->application->student_name ?? 'N/A';
                                        $sEnroll = $studentDetail->enrollment_number ?? $ts->application->enrollment_number ?? '';
                                        $tId = 'RSTU-' . str_pad($ts->id, 7, '0', STR_PAD_LEFT);
                                        $studentProfileId = $ts->student_detail_id ?? $studentDetail?->id;
                                        $applicationId = $ts->application_id ?? $ts->application?->id;
                                        $activeExtraHrs = $ts->extraHourAssignments->where('status', 'active')->sum('total_hours');
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-medium text-secondary fs-13">{{ $idx + 1 }}</td>
                                        <td class="fs-13">
                                            <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1">
                                                {{ $tId }}
                                            </span>
                                        </td>
                                        <td class="fs-13">
                                            @if($studentProfileId)
                                                <a href="{{ route('admin.students.show', $studentProfileId) }}" 
                                                   class="fw-semibold text-primary fs-14 text-decoration-none hover-underline" 
                                                   title="View Student Profile">
                                                    {{ $sName }}
                                                </a>
                                            @else
                                                <div class="fw-semibold text-dark fs-14">{{ $sName }}</div>
                                            @endif
                                            @if($sEnroll)
                                                <small class="text-muted fs-11 d-block">Enrollment #: {{ $sEnroll }}</small>
                                            @endif
                                            @if($activeExtraHrs > 0)
                                                <span class="badge border px-1.5 py-0.5 fs-10 mt-1" style="background-color: #f4f3ff; color: #5925dc;">
                                                    <i class="ti ti-clock-plus me-0.5"></i>{{ $activeExtraHrs }} Extra Hr(s)
                                                </span>
                                            @endif
                                        </td>
                                        <td class="fs-13">
                                            <span class="text-secondary">
                                                {{ $ts->pivot->assigned_date ? \Carbon\Carbon::parse($ts->pivot->assigned_date)->format('d M Y') : 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-3 fs-13">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="{{ route('admin.extra_hours.assign', ['tuitionSubjectId' => $ts->id, 'batch_id' => $batch->id]) }}" 
                                                   class="btn btn-icon btn-sm btn-light border text-success" 
                                                   title="Assign Extra Hours for {{ $sName }}">
                                                    <i class="ti ti-clock-plus fs-15"></i>
                                                </a>
                                                @if($studentProfileId)
                                                    <a href="{{ route('admin.students.show', $studentProfileId) }}" 
                                                       class="btn btn-icon btn-sm btn-light border text-primary" 
                                                       title="View Student Profile">
                                                        <i class="ti ti-user fs-15"></i>
                                                    </a>
                                                @endif
                                                @if($applicationId)
                                                    <a href="{{ route('admin.application.show', $applicationId) }}" 
                                                       class="btn btn-icon btn-sm btn-light border text-secondary" 
                                                       title="View Application">
                                                        <i class="ti ti-file-text fs-15"></i>
                                                    </a>
                                                @endif
                                                <button type="button" 
                                                        class="btn btn-icon btn-sm btn-light text-danger border" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#commonDeleteModal" 
                                                        data-route="{{ route('admin.batches.remove_student', [$batch->id, $ts->id]) }}" 
                                                        data-item-name="{{ $sName }}"
                                                        data-title="Remove Student"
                                                        data-message="Are you sure you want to remove {{ $sName }} from this batch?"
                                                        data-confirm-text="<i class='ti ti-user-x me-1'></i> Yes, Remove"
                                                        data-icon="ti ti-user-x text-danger"
                                                        title="Remove student from batch">
                                                    <i class="ti ti-x fs-15"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-users-minus fs-40 text-secondary mb-2 opacity-50"></i>
                                                <p class="mb-0 fw-medium fs-14">No students enrolled in this batch yet.</p>
                                                <small class="text-muted">Use the select box above to assign eligible tuition students.</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
