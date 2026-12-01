@php
    $enrolled = $session->getEnrolledStudents();
@endphp

<div class="modal fade" id="modalAttendance{{ $session->id }}" tabindex="-1" aria-labelledby="modalAttendanceLabel{{ $session->id }}" aria-hidden="true">
    <style>
        /* Scoped Attendance Pill Styles (Overrides all theme styles, prevents orange override) */
        .att-pill-present {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 13px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 5px !important;
            cursor: pointer;
            background-color: #f0fdf4 !important;
            border: 1.5px solid #16a34a !important;
            color: #16a34a !important;
            user-select: none;
            transition: all 0.15s ease-in-out;
        }
        .att-pill-present:hover {
            background-color: #dcfce7 !important;
            color: #15803d !important;
        }

        /* Present Checked: Solid Green (#16a34a) */
        input.att-radio-input-present:checked + .att-pill-present,
        div.modal input[type="radio"].att-radio-input-present:checked + .att-pill-present {
            background-color: #16a34a !important;
            border-color: #16a34a !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.35) !important;
        }
        input.att-radio-input-present:checked + .att-pill-present i,
        div.modal input[type="radio"].att-radio-input-present:checked + .att-pill-present i {
            color: #ffffff !important;
        }

        /* Absent Option - Unchecked */
        .att-pill-absent {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 13px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 5px !important;
            cursor: pointer;
            background-color: #fef2f2 !important;
            border: 1.5px solid #dc2626 !important;
            color: #dc2626 !important;
            user-select: none;
            transition: all 0.15s ease-in-out;
        }
        .att-pill-absent:hover {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
        }

        /* Absent Checked: Solid Red (#dc2626) */
        input.att-radio-input-absent:checked + .att-pill-absent,
        div.modal input[type="radio"].att-radio-input-absent:checked + .att-pill-absent {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.35) !important;
        }
        input.att-radio-input-absent:checked + .att-pill-absent i,
        div.modal input[type="radio"].att-radio-input-absent:checked + .att-pill-absent i {
            color: #ffffff !important;
        }
    </style>
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1100px; width: 95%;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <!-- Modal Header -->
            <div class="modal-header bg-white py-3 px-4 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: #eff6ff; color: #2563eb;">
                        <i class="ti ti-clipboard-check fs-22"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-17" id="modalAttendanceLabel{{ $session->id }}">
                            {{ $session->attendance_taken ? 'Edit Attendance' : 'Take Attendance' }}: {{ $session->title }}
                        </h5>
                        <div class="text-muted fs-12 mt-0.5">
                            <span class="fw-semibold text-dark">{{ $session->session_date->format('d M Y') }}</span> • 
                            <span class="font-monospace text-primary fw-semibold">{{ $session->time_slot ?: ($session->start_time . ' - ' . $session->end_time) }}</span> • 
                            <span>{{ $session->subject ?? 'Tuition Subject' }}</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-light rounded-circle p-2 text-muted shadow-none d-flex align-items-center justify-content-center" data-bs-dismiss="modal" aria-label="Close" style="width: 32px; height: 32px;">
                    <i class="ti ti-x fs-16"></i>
                </button>
            </div>

            <!-- Attendance Form -->
            <form action="{{ route('faculty.attendance.session.store', $session->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Quick Actions Bar / Enrolled Students Section -->
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 bg-light rounded-3 border" style="padding: 12px 18px !important; margin-bottom: 18px !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ti ti-users text-primary fs-18"></i>
                            <span class="fw-bold text-dark fs-14">Enrolled Students ({{ count($enrolled) }})</span>
                        </div>
                        @if($session->class_type !== 'one_to_one' && count($enrolled) > 1)
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-success fw-semibold shadow-none py-1 px-2.5 fs-11 me-1" onclick="bulkMarkModalStatus('{{ $session->id }}', 'present')">
                                    <i class="ti ti-check me-1"></i> Mark All Present
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger fw-semibold shadow-none py-1 px-2.5 fs-11" onclick="bulkMarkModalStatus('{{ $session->id }}', 'absent')">
                                    <i class="ti ti-x me-1"></i> Mark All Absent
                                </button>
                            </div>
                        @endif
                    </div>

                    @if(count($enrolled) === 0)
                        <div class="p-5 text-center text-muted">
                            <i class="ti ti-users-minus fs-36 d-block mb-2 text-secondary"></i>
                            <h6 class="fw-bold mb-1 fs-15">No enrolled students found</h6>
                            <p class="fs-13 mb-0">No active students are assigned to this session yet.</p>
                        </div>
                    @else
                        <!-- Student Roster Table -->
                        <div class="table-responsive border rounded-3 mb-4">
                            <table class="table table-hover align-middle mb-0 fs-13">
                                <thead class="table-light">
                                    <tr class="text-secondary fs-12 uppercase">
                                        <th class="ps-3 py-2.5" style="width: 50px;">#</th>
                                        <th style="min-width: 280px; padding-left: 36px !important;">Student Details</th>
                                        <th style="min-width: 120px;">Pre-Check</th>
                                        <th style="min-width: 230px;">Attendance Status</th>
                                        <th style="min-width: 240px;" class="pe-3">Remarks (Optional)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($enrolled as $idx => $st)
                                        @php
                                            $att = $session->getStudentAttendance($st->id);
                                            $stStatus = $att?->attendance_status ?: 'present';
                                            $stRemarks = $att?->attendance_remarks ?: '';
                                            $preAvail = $att?->status ?: 'pending';
                                        @endphp
                                        <tr>
                                            <td class="ps-3 text-muted fw-bold py-2.5">{{ $idx + 1 }}</td>
                                            <td style="padding-left: 36px !important; padding-top: 10px !important; padding-bottom: 10px !important;">
                                                <div class="d-flex align-items-center" style="gap: 14px;">
                                                    <div class="avatar avatar-sm rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; font-size: 14px;">
                                                        {{ strtoupper(substr($st->student_name, 0, 1)) }}
                                                    </div>
                                                    <div style="padding-left: 4px;">
                                                        <span class="fw-bold text-dark d-block fs-13 lh-sm mb-0.5">{{ $st->student_name }}</span>
                                                        <span class="badge bg-light text-secondary border fs-10 font-monospace px-1.5 py-0.5">#{{ $st->enrollment_number }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($preAvail === 'available')
                                                    <span class="badge bg-success-subtle text-success fs-11 px-2 py-0.5">Available</span>
                                                @elseif($preAvail === 'unavailable')
                                                    <span class="badge bg-danger-subtle text-danger fs-11 px-2 py-0.5">Unavailable</span>
                                                @else
                                                    <span class="badge bg-light text-muted border fs-11 px-2 py-0.5">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center flex-wrap">
                                                    <!-- Present (Solid Green when checked) -->
                                                    <label class="mb-0 cursor-pointer" style="margin-right: 10px !important;">
                                                        <input type="radio" 
                                                               name="attendance[{{ $st->id }}]" 
                                                               value="present" 
                                                               class="d-none att-radio-input-present modal-att-radio-{{ $session->id }}-present" 
                                                               id="m_att_{{ $session->id }}_{{ $st->id }}_present" 
                                                               autocomplete="off" 
                                                               {{ $stStatus === 'present' ? 'checked' : '' }}>
                                                        <span class="att-pill-present">
                                                            <i class="ti ti-check fs-13"></i> Present
                                                        </span>
                                                    </label>

                                                    <!-- Absent (Solid Red when checked) -->
                                                    <label class="mb-0 cursor-pointer">
                                                        <input type="radio" 
                                                               name="attendance[{{ $st->id }}]" 
                                                               value="absent" 
                                                               class="d-none att-radio-input-absent modal-att-radio-{{ $session->id }}-absent" 
                                                               id="m_att_{{ $session->id }}_{{ $st->id }}_absent" 
                                                               autocomplete="off" 
                                                               {{ $stStatus === 'absent' ? 'checked' : '' }}>
                                                        <span class="att-pill-absent">
                                                            <i class="ti ti-x fs-13"></i> Absent
                                                        </span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td class="pe-3">
                                                <input type="text" 
                                                       name="remarks[{{ $st->id }}]" 
                                                       value="{{ $stRemarks }}" 
                                                       placeholder="Optional remarks (e.g. sick leave, uninformed)" 
                                                       class="form-control form-control-sm fs-12 py-1">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- Single Note Field: Class Record & Notes (Optional) -->
                    <div class="p-3 bg-light rounded-3 border">
                        <label class="form-label fs-13 text-dark fw-bold mb-1.5">
                            <i class="ti ti-notebook me-1 text-primary"></i> Class Record & Notes (Optional)
                        </label>
                        <textarea name="topics_covered" rows="3" class="form-control fs-13" style="padding: 0.75rem 1rem; border-radius: 8px; line-height: 1.55;" placeholder="e.g. Topics discussed, chapter exercises completed, homework given...">{{ old('topics_covered', $session->topics_covered) }}</textarea>
                        <small class="text-muted fs-11 d-block mt-1">
                            Recorded notes will be visible on the student attendance portal and class history log.
                        </small>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-white border-top py-2.5 px-4 d-flex align-items-center justify-content-between">
                    <button type="button" class="btn btn-light border btn-sm fw-semibold px-3 py-1.5" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    @if(count($enrolled) > 0)
                        <button type="submit" class="btn btn-primary btn-sm fw-bold px-3.5 py-1.5">
                            <i class="ti ti-check me-1"></i> Save & Record Attendance
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                            No Students to Record
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<script>
if (typeof bulkMarkModalStatus === 'undefined') {
    function bulkMarkModalStatus(sessionId, status) {
        const selector = '.modal-att-radio-' + sessionId + '-' + status;
        document.querySelectorAll(selector).forEach(radio => {
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        });
    }
}
</script>
