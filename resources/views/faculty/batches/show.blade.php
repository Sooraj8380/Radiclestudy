@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-stack-2 me-2 text-primary"></i>Batch: {{ $batch->batch_code }}
            </h4>
            <p class="text-muted fs-13 mb-0">{{ $batch->batch_name }} — Allotted to {{ $faculty->user->name ?? 'You' }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('faculty.batches.index') }}" class="btn btn-outline-secondary btn-md fw-semibold shadow-sm">
                <i class="ti ti-arrow-left me-1"></i> Back to Allotted Batches
            </a>
            <a href="{{ route('faculty.students.index') }}" class="btn btn-outline-primary btn-md fw-semibold shadow-sm">
                <i class="ti ti-users me-1"></i> All Students
            </a>
        </div>
    </div>

    <!-- Batch Information Card -->
    <div class="card border shadow-none mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                <i class="ti ti-info-circle me-2 text-primary"></i> Batch Information & Schedule
            </h5>
            <div>
                @if($batch->status === 'open')
                    <span class="badge bg-success-subtle text-success px-3 py-1.5 fs-12 fw-bold uppercase">
                        <i class="ti ti-circle-check me-1"></i> Active / Open Batch
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary px-3 py-1.5 fs-12 fw-bold uppercase">
                        <i class="ti ti-circle-x me-1"></i> Closed Batch
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-4">
            <!-- Google Meet Classroom Section -->
            @php $meetLink = $batch->googleMeetLink; @endphp
            @if($meetLink && $meetLink->isReal())
                <div class="p-3 rounded-3 mb-4" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #ffffff; color: #16a34a; box-shadow: 0 2px 6px rgba(22, 163, 74, 0.15);">
                                <i class="ti ti-video fs-22"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="fw-bold text-dark mb-0 fs-14">Persistent Batch Google Meet Classroom</h6>
                                    @if($meetLink->isExpired())
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-10">Expired</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-10">
                                            <i class="ti ti-circle-filled fs-7 me-0.5 text-success"></i> Active Real Meet ({{ $meetLink->daysRemaining() }}d remaining)
                                        </span>
                                    @endif
                                </div>
                                <div class="text-muted fs-12 mt-1 font-monospace d-flex align-items-center gap-2">
                                    <span>{{ $meetLink->meet_link }}</span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-2 fs-11" onclick="copyBatchMeet('{{ $meetLink->meet_link }}', this)" title="Copy Link">
                                        <i class="ti ti-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('meet.join', $meetLink->id) }}" target="_blank" class="btn btn-success d-inline-flex align-items-center gap-1.5 shadow-sm fw-semibold">
                                <i class="ti ti-video"></i> Start / Join Batch Class
                            </a>
                        </div>
                    </div>
                </div>
            @elseif($meetLink)
                <div class="p-3 rounded-3 mb-4" style="background: #fefce8; border: 1px solid #fef08a;">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #ffffff; color: #ca8a04; box-shadow: 0 2px 6px rgba(202, 138, 4, 0.15);">
                            <i class="ti ti-clock-pause fs-22"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-14">Google Meet Classroom (Not Generated Yet)</h6>
                            <p class="text-muted fs-12 mb-0">No live meeting room has been generated for this batch yet.</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-3">
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted fs-11 uppercase d-block mb-1">Batch Code</span>
                        <h6 class="fw-bold text-primary mb-0 fs-15">{{ $batch->batch_code }}</h6>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted fs-11 uppercase d-block mb-1">Subject & Grade</span>
                        <h6 class="fw-bold text-dark mb-0 fs-14">{{ $batch->subject }} — {{ $batch->grade }}</h6>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted fs-11 uppercase d-block mb-1">Curriculum</span>
                        <span class="badge bg-info-subtle text-info fw-bold px-2 py-1 fs-12">{{ $batch->curriculum }}</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted fs-11 uppercase d-block mb-1">Enrolled Capacity</span>
                        <h6 class="fw-bold text-dark mb-0 fs-14">
                            {{ $batch->tuitionSubjects->count() }} / {{ $batch->max_students }} Students
                            @if($batch->tuitionSubjects->count() >= $batch->max_students)
                                <span class="badge bg-danger text-white fs-10 ms-1">Full</span>
                            @endif
                        </h6>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-3">
                    <div class="text-muted fs-13">
                        <i class="ti ti-calendar me-1 text-primary"></i>
                        <strong>Start Date:</strong> {{ $batch->start_date ? $batch->start_date->format('d M Y') : 'Not specified' }}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted fs-13">
                        <i class="ti ti-calendar-event me-1 text-primary"></i>
                        <strong>End Date:</strong> {{ $batch->end_date ? $batch->end_date->format('d M Y') : 'Open ongoing' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted fs-13">
                        <i class="ti ti-calendar-time me-1 text-primary"></i>
                        <strong>Class Schedule:</strong>
                        @if(!empty($batch->schedules) && is_array($batch->schedules))
                            <span class="d-inline-flex flex-wrap gap-1 ms-1">
                                @foreach($batch->schedules as $sched)
                                    <span class="badge bg-light text-dark border fs-11">
                                        <strong class="text-primary">{{ $sched['day'] ?? '' }}:</strong> {{ $sched['time_slot'] ?? '' }}
                                    </span>
                                @endforeach
                            </span>
                        @elseif(!empty($batch->days) && !empty($batch->time_slots))
                            <span class="fw-semibold text-dark ms-1">{{ $batch->formatted_schedule }}</span>
                        @else
                            <span class="badge bg-light text-muted border ms-1">Schedule not set</span>
                        @endif
                    </div>
                </div>
                @if($batch->description)
                    <div class="col-md-12 mt-2">
                        <div class="alert alert-light border mb-0 p-2.5 fs-13">
                            <i class="ti ti-note me-1 text-muted"></i>
                            <strong>Description / Notes:</strong> {{ $batch->description }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Enrolled Students Table Card -->
    <div class="card border shadow-none mb-0">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                <i class="ti ti-users me-2 text-success"></i> Enrolled Students in this Batch ({{ $batch->tuitionSubjects->count() }})
            </h5>
            <span class="text-muted fs-12">Students under your instruction</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Enrollment #</th>
                            <th>Student Details</th>
                            <th>Parent / Guardian</th>
                            <th>Contact</th>
                            <th>Enrolled Subject</th>
                            <th>Course Type</th>
                            <th class="text-end pe-3">Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($batch->tuitionSubjects as $tuition)
                            @php
                                $student = $tuition->studentDetail ?? ($tuition->application ? $tuition->application->studentDetail : null);
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12">
                                        {{ $student->enrollment_number ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13 me-2" style="width: 34px; height: 34px;">
                                            {{ strtoupper(substr($student->student_name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $student->student_name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $student->student_type ?? 'Student' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-dark">{{ $student->parent_name ?? 'N/A' }}</div>
                                    <small class="text-muted">({{ $student->relationship ?? 'Parent' }})</small>
                                </td>
                                <td>
                                    <div class="text-dark">{{ $student->phone_number ?? 'N/A' }}</div>
                                    <small class="text-muted text-truncate d-block" style="max-width: 140px;">{{ $student->email ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-primary">{{ $tuition->subjects }}</div>
                                    <small class="text-muted">{{ $tuition->grade }} ({{ $tuition->curriculum }})</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ $tuition->course_type ?? 'Regular' }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    @if($student)
                                        <a href="{{ route('faculty.students.show', $student->id) }}" class="btn btn-sm btn-outline-primary py-1 px-3 fs-12 fw-semibold">
                                            <i class="ti ti-user me-1"></i> View Profile
                                        </a>
                                    @else
                                        <span class="text-muted fs-12">No profile</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="ti ti-users-minus fs-40 d-block mb-2 text-muted"></i>
                                    <h6 class="fw-bold text-dark">No Students Enrolled Yet</h6>
                                    <p class="fs-13 text-muted mb-0">No students have been assigned to this batch yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>

<script>
function copyBatchMeet(text, btnElement) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(showCopied).catch(fallback);
    } else {
        fallback();
    }
    function fallback() {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.position = "fixed";
        textArea.style.left = "-999999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            showCopied();
        } catch (e) {
            alert('Copied link: ' + text);
        }
        document.body.removeChild(textArea);
    }
    function showCopied() {
        var original = btnElement.innerHTML;
        btnElement.innerHTML = '<i class="ti ti-check text-success"></i> Copied!';
        setTimeout(function() { btnElement.innerHTML = original; }, 1800);
    }
}
</script>
@endsection
