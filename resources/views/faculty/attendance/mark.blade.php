@extends('faculty.layout')

@section('styles')
<style>
    .att-option-btn {
        cursor: pointer;
        border-radius: 8px;
        padding: 0.38rem 0.85rem;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #4b5563;
        transition: all 0.15s ease-in-out;
        user-select: none;
    }
    .att-option-btn:hover {
        background: #f9fafb;
    }
    .att-radio:checked + .att-btn-present {
        background: #16a34a !important;
        border-color: #16a34a !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
    }
    .att-radio:checked + .att-btn-absent {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
    }
</style>
@endsection

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('faculty.attendance.records') }}" class="btn btn-outline-secondary btn-sm p-1.5" title="Back to Records">
                    <i class="ti ti-arrow-left fs-16"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-1">
                        <i class="ti ti-clipboard-check me-1.5 text-primary"></i>
                        {{ $session->attendance_taken ? 'Edit Attendance' : 'Mark Class Attendance' }}
                    </h4>
                    <p class="text-muted fs-13 mb-0">Record student presence / absence for this class session.</p>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('faculty.attendance.records') }}" class="btn btn-light border btn-md fw-semibold">
                <i class="ti ti-list me-1"></i> Class Records Log
            </a>
            @if($session->meet_link)
                <a href="{{ $session->meet_link }}" target="_blank" class="btn btn-outline-success btn-md fw-semibold">
                    <i class="ti ti-video me-1"></i> Open Google Meet
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-circle-check fs-18"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-18"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Class Details Card -->
    <div class="card border shadow-none mb-4" style="border-radius: 12px; background: #ffffff;">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #eff6ff; color: #2563eb;">
                            @if($session->class_type === 'batch')
                                <i class="ti ti-school fs-24"></i>
                            @else
                                <i class="ti ti-user fs-24"></i>
                            @endif
                        </div>
                        <div>
                            <span class="badge bg-light text-primary border px-2 py-0.5 fs-11 uppercase fw-bold mb-1">
                                {{ strtoupper(str_replace('_', ' ', $session->class_type)) }}
                            </span>
                            <h5 class="fw-bold text-dark mb-0 fs-16">{{ $session->title }}</h5>
                            <span class="text-muted fs-12">{{ $session->subject ?? 'Tuition Subject' }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 border-start-md ps-md-4">
                    <div class="text-muted fs-12 uppercase fw-semibold mb-1"><i class="ti ti-calendar me-1 text-primary"></i> Scheduled Timing</div>
                    <div class="fw-bold text-dark fs-14">
                        {{ $session->session_date->format('l, d F Y') }}
                    </div>
                    <div class="text-muted fs-12 font-monospace">
                        <i class="ti ti-clock me-1 text-muted"></i>{{ $session->time_slot ?: ($session->start_time . ' - ' . $session->end_time) }}
                    </div>
                </div>

                <div class="col-md-4 border-start-md ps-md-4">
                    <div class="text-muted fs-12 uppercase fw-semibold mb-1"><i class="ti ti-info-circle me-1 text-primary"></i> Attendance Status</div>
                    <div>
                        @if($session->attendance_taken)
                            <span class="badge bg-success text-white px-2.5 py-1 fs-12 fw-semibold">
                                <i class="ti ti-check me-1"></i> Recorded on {{ $session->attendance_taken_at ? $session->attendance_taken_at->format('d M Y, H:i') : '' }}
                            </span>
                        @else
                            <span class="badge bg-warning text-dark px-2.5 py-1 fs-12 fw-semibold">
                                <i class="ti ti-clock-pause me-1"></i> Pending Submission
                            </span>
                        @endif
                    </div>
                    <div class="text-muted fs-12 mt-1">
                        {{ count($enrolledStudents) }} Student(s) Enrolled
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Form -->
    <form action="{{ route('faculty.attendance.session.store', $session->id) }}" method="POST" id="attendanceForm">
        @csrf

        <!-- Roster & Marking Card -->
        <div class="card border shadow-none mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                        <i class="ti ti-users me-1.5 text-primary"></i> Student Roster ({{ count($enrolledStudents) }})
                    </h5>
                    <span class="badge bg-light text-muted border fs-11">Mark Present or Absent</span>
                </div>

                @if($session->class_type !== 'one_to_one' && count($enrolledStudents) > 1)
                    <!-- Quick Action Buttons (Batches only) -->
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm fw-semibold shadow-none" onclick="markAllStatus('present')">
                            <i class="ti ti-check me-1"></i> Mark All Present
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm fw-semibold shadow-none" onclick="markAllStatus('absent')">
                            <i class="ti ti-x me-1"></i> Mark All Absent
                        </button>
                    </div>
                @endif
            </div>

            <div class="card-body p-0">
                @if(count($enrolledStudents) === 0)
                    <div class="p-5 text-center text-muted">
                        <i class="ti ti-users-minus fs-36 d-block mb-2 text-secondary"></i>
                        <h6 class="fw-bold mb-1">No enrolled students found for this class session</h6>
                        <p class="fs-12 mb-0">Students will appear here once assigned to this batch or 1-on-1 tuition course.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr class="text-secondary fs-12 uppercase">
                                    <th class="ps-3 py-3" style="width: 50px;">#</th>
                                    <th style="min-width: 280px; padding-left: 36px !important;">Student Details</th>
                                    <th>Pre-Class Check</th>
                                    <th style="min-width: 240px;">Attendance Status</th>
                                    <th style="min-width: 220px;" class="pe-3">Remarks / Notes (Optional)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrolledStudents as $index => $student)
                                    @php
                                        $attRecord = $session->getStudentAttendance($student->id);
                                        // Default status: existing recorded status, or 'present'
                                        $currentStatus = $attRecord?->attendance_status ?: 'present';
                                        $currentRemarks = $attRecord?->attendance_remarks ?: '';
                                        $preAvailability = $attRecord?->status ?: 'pending';
                                    @endphp
                                    <tr id="rowStudent{{ $student->id }}">
                                        <!-- Row # -->
                                        <td class="ps-3 text-muted fw-bold">{{ $index + 1 }}</td>

                                        <!-- Student Identity -->
                                        <td style="padding-left: 36px !important; padding-top: 14px !important; padding-bottom: 14px !important;">
                                            <div class="d-flex align-items-center" style="gap: 16px;">
                                                <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13 flex-shrink-0" style="width: 38px; height: 38px;">
                                                    {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <span class="fw-bold text-dark d-block fs-14 lh-sm mb-0.5">{{ $student->student_name }}</span>
                                                    <div class="d-flex align-items-center gap-1.5 text-muted fs-11">
                                                        <span class="badge bg-light text-dark border px-1.5 py-0 fs-10 font-monospace">
                                                            {{ $student->enrollment_number }}
                                                        </span>
                                                        @if(!empty($student->phone_number))
                                                            <span>• {{ $student->phone_number }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Pre-Class Student Availability -->
                                        <td>
                                            @if($preAvailability === 'available')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-11" title="Student self-reported available">
                                                    <i class="ti ti-check me-0.5"></i> Available
                                                </span>
                                            @elseif($preAvailability === 'unavailable')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11" title="Student marked unavailable beforehand">
                                                    <i class="ti ti-x me-0.5"></i> Unavailable
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border fs-11" title="Student did not pre-confirm">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Attendance Options (Present / Absent) -->
                                        <td>
                                            <div class="d-flex align-items-center flex-wrap">
                                                <!-- Present Option (Green) -->
                                                <label class="d-inline-flex align-items-center mb-0" style="margin-right: 14px !important;">
                                                    <input type="radio" 
                                                           name="attendance[{{ $student->id }}]" 
                                                           value="present" 
                                                           class="d-none att-radio att-radio-present"
                                                           id="att_{{ $student->id }}_present"
                                                           {{ $currentStatus === 'present' ? 'checked' : '' }}>
                                                    <span class="att-option-btn att-btn-present d-flex align-items-center gap-1">
                                                        <i class="ti ti-check"></i> Present
                                                    </span>
                                                </label>

                                                <!-- Absent Option (Red) -->
                                                <label class="d-inline-flex align-items-center mb-0">
                                                    <input type="radio" 
                                                           name="attendance[{{ $student->id }}]" 
                                                           value="absent" 
                                                           class="d-none att-radio att-radio-absent"
                                                           id="att_{{ $student->id }}_absent"
                                                           {{ $currentStatus === 'absent' ? 'checked' : '' }}>
                                                    <span class="att-option-btn att-btn-absent d-flex align-items-center gap-1">
                                                        <i class="ti ti-x"></i> Absent
                                                    </span>
                                                </label>
                                            </div>
                                        </td>

                                        <!-- Remarks Input -->
                                        <td class="pe-3">
                                            <input type="text" 
                                                   name="remarks[{{ $student->id }}]" 
                                                   value="{{ $currentRemarks }}" 
                                                   placeholder="e.g. Informed sick, joined 10m late" 
                                                   class="form-control form-control-sm fs-12">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Class Record & Notes (Optional) -->
        <div class="card border shadow-none mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                    <i class="ti ti-notebook me-1.5 text-primary"></i> Class Record & Notes (Optional)
                </h5>
            </div>
            <div class="card-body p-3">
                <textarea name="topics_covered" rows="3" class="form-control fs-13" style="padding: 0.75rem 1rem; border-radius: 8px; line-height: 1.55;" placeholder="e.g. Topics discussed, chapter exercises completed, homework given...">{{ old('topics_covered', $session->topics_covered) }}</textarea>
                <span class="fs-11 text-muted d-block mt-1">This will be visible on the student attendance portal and class records log.</span>
            </div>
        </div>

        <!-- Action Submit Bar -->
        <div class="d-flex align-items-center justify-content-between p-3 bg-white border rounded-3 shadow-sm mb-4">
            <a href="{{ route('faculty.attendance.records') }}" class="btn btn-outline-secondary btn-md fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Cancel & Return
            </a>
            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-primary btn-md fw-bold shadow-sm px-4">
                    <i class="ti ti-check me-1.5"></i> Save & Record Attendance
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function markAllStatus(status) {
    if (status === 'present') {
        document.querySelectorAll('.att-radio-present').forEach(radio => {
            radio.checked = true;
        });
    } else if (status === 'absent') {
        document.querySelectorAll('.att-radio-absent').forEach(radio => {
            radio.checked = true;
        });
    } else if (status === 'late') {
        document.querySelectorAll('.att-radio-late').forEach(radio => {
            radio.checked = true;
        });
    }
}
</script>
@endsection

