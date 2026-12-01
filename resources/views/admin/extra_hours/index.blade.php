@extends('admin.layout')

@section('styles')
<style>
    .cursor-pointer { cursor: pointer; }
    .transition-all { transition: all 0.2s ease-in-out; }
    .hover-shadow:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .subject-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Extra Large Modal Styling for Enrolled Subjects View */
    #studentSubjectsModal .modal-dialog {
        max-width: 1320px !important;
        width: 95% !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }
    @media (min-width: 1400px) {
        #studentSubjectsModal .modal-dialog {
            max-width: 1450px !important;
            width: 94% !important;
        }
    }
    #studentSubjectsModal .modal-content {
        border-radius: 14px !important;
        border: none !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2) !important;
        overflow: hidden;
    }
    #studentSubjectsModal .table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endsection

@section('content')
<div class="content">
    <!-- Breadcrumb & Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            
            <h4 class="page-title mb-0 d-flex align-items-center gap-2">
                <i class="ti ti-clock-plus text-primary fs-24"></i>
                <span class="fw-bold">Extra Hours Management</span>
            </h4>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase">Total Active Students</span>
                        <h4 class="fw-bold mb-0 text-dark mt-1">{{ number_format($stats['total_students']) }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-users fs-20"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase">Total Extra Assignments</span>
                        <h4 class="fw-bold mb-0 text-primary mt-1">{{ number_format($stats['total_assignments']) }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-calendar-event fs-20"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase">Scheduled Sessions</span>
                        <h4 class="fw-bold mb-0 text-warning mt-1">{{ number_format($stats['active_extra_hours']) }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-clock-play fs-20"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-12 fw-semibold text-uppercase">Completed Extra Hours</span>
                        <h4 class="fw-bold mb-0 text-success mt-1">{{ number_format($stats['completed_extra_hours']) }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-20"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Students Listing Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="row align-items-center g-3">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <i class="ti ti-user-check text-primary fs-18"></i>
                        <span>Enrolled Students</span>
                    </h5>
                    <small class="text-muted">Click the <strong class="text-dark">View</strong> icon to view enrolled subjects and assign extra hours</small>
                </div>
                <div class="col-md-7">
                    <form method="GET" action="{{ route('admin.extra_hours.index') }}" class="d-flex align-items-center justify-content-md-end gap-2">
                        <div class="input-group input-group-sm" style="max-width: 300px;">
                            <span class="input-group-text bg-white border-end-0"><i class="ti ti-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search student, enrollment..." value="{{ request('search') }}">
                        </div>
                        <select name="status" class="form-select form-select-sm" style="max-width: 130px;" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.extra_hours.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                                <i class="ti ti-x"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 text-uppercase">
                            <th class="ps-3 py-3" style="width: 50px;">#</th>
                            <th class="py-3">Student Name</th>
                            <th class="py-3">Enrollment Number</th>
                            <th class="py-3">Enrolled Subjects</th>
                            <th class="py-3">Contact Details</th>
                            <th class="py-3 text-center">Extra Hours</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="text-end pe-3 py-3" style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            @php
                                $enrolledSubjects = $student->tuitionSubjects;
                                $tuitionCount = $enrolledSubjects->count();
                                $extraHoursCount = $student->extraHourAssignments->sum('total_hours');
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fw-semibold">{{ $students->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 13px;">
                                            {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $student->student_name }}</div>
                                            <small class="text-muted">{{ $student->location ?? 'Location N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-white text-primary border border-primary-subtle font-monospace px-2 py-1 fs-12">
                                        <i class="ti ti-id me-1"></i>{{ $student->enrollment_number }}
                                    </span>
                                </td>
                                <td>
                                    @if($tuitionCount > 0)
                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                            @foreach($enrolledSubjects->take(2) as $subj)
                                                <span class="badge bg-light text-dark border px-2 py-0.5 fs-11">
                                                    {{ $subj->subjects }}
                                                </span>
                                            @endforeach
                                            @if($tuitionCount > 2)
                                                <span class="badge bg-secondary-subtle text-secondary px-1.5 py-0.5 fs-10">+{{ $tuitionCount - 2 }} more</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted fst-italic fs-12">No enrolled tuitions</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark fs-12"><i class="ti ti-user me-1 text-primary"></i>{{ $student->parent_name ?? 'N/A' }}</div>
                                    <small class="text-muted"><i class="ti ti-phone me-1"></i>{{ $student->phone_number ?? '-' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($extraHoursCount > 0)
                                        <span class="badge bg-purple-subtle text-purple border px-2 py-1 fs-11 fw-bold" style="background-color: #f4f3ff; color: #5925dc;">
                                            <i class="ti ti-clock me-1"></i>{{ $extraHoursCount }} hrs assigned
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-0.5 fs-11">0 hrs</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $student->status === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }} px-2 py-1 fs-11 fw-semibold text-uppercase">
                                        {{ $student->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary fw-semibold px-2.5 py-1.5 d-inline-flex align-items-center gap-1 shadow-none"
                                            onclick="openStudentSubjectsModal({{ $student->id }})"
                                            title="View Enrolled Subjects & Assign Extra Hours">
                                        <i class="ti ti-eye fs-15"></i>
                                        <span>View</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="ti ti-users-minus fs-36 d-block mb-2 text-secondary opacity-50"></i>
                                    <h6>No students found matching the criteria.</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($students->hasPages())
                <div class="p-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <small class="text-muted">Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students</small>
                    <div>{{ $students->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal: Student Enrolled Subjects View (Extra Large Modal) -->
<div class="modal fade" id="studentSubjectsModal" tabindex="-1" aria-labelledby="studentSubjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-md bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" id="modalStudentAvatar" style="width: 44px; height: 44px; font-size: 16px;">
                        S
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16" id="modalStudentName">Student Subjects</h5>
                        <small class="text-muted fs-12" id="modalStudentEnrollment">Enrollment Number</small>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-4">
                <!-- Loading State -->
                <div id="modalLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 2.5rem; height: 2.5rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted fs-13 mt-3 mb-0">Loading student's enrolled subjects...</p>
                </div>

                <!-- Empty State -->
                <div id="modalEmpty" class="text-center py-5 d-none">
                    <i class="ti ti-notebook fs-44 text-muted mb-2 d-block"></i>
                    <h5 class="text-dark fw-bold mb-1">No Enrolled Tuitions Found</h5>
                    <p class="text-muted fs-13 mb-0">This student is not currently enrolled in any tuitions.</p>
                </div>

                <!-- Subjects Table -->
                <div id="modalContent" class="d-none">
                    <div class="alert alert-light border py-2.5 px-3 mb-3 d-flex align-items-center gap-2">
                        <i class="ti ti-info-circle text-primary fs-18"></i>
                        <span class="text-muted fs-13">
                            Click the <strong class="text-primary"><i class="ti ti-clock-plus"></i>  Extra Hours</strong> button next to any tuition below to view the teacher's availability chart and assign extra hours.
                        </span>
                    </div>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr class="text-secondary fs-12 text-uppercase">
                                    <th class="ps-4 py-3" style="width: 18%;">Subject & Grade</th>
                                    <th class="py-3" style="width: 14%;">Tuition Type</th>
                                    <th class="py-3" style="width: 20%;">Assigned Teacher</th>
                                    <th class="py-3" style="width: 34%;">Regular Weekly Schedule</th>
                                    <th class="text-end pe-4 py-3" style="width: 14%;">Extra Hours Action</th>
                                </tr>
                            </thead>
                            <tbody id="modalSubjectsTbody">
                                <!-- Dynamic Rows Injected by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2.5 px-4 border-top d-flex align-items-center justify-content-end">
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openStudentSubjectsModal(studentId) {
    const modalEl = document.getElementById('studentSubjectsModal');
    const bsModal = new bootstrap.Modal(modalEl);
    bsModal.show();

    const loadingEl = document.getElementById('modalLoading');
    const emptyEl = document.getElementById('modalEmpty');
    const contentEl = document.getElementById('modalContent');
    const tbody = document.getElementById('modalSubjectsTbody');

    loadingEl.classList.remove('d-none');
    emptyEl.classList.add('d-none');
    contentEl.classList.add('d-none');
    tbody.innerHTML = '';

    fetch(`{{ url('/admin/extra-hours/student') }}/${studentId}/subjects`)
        .then(response => response.json())
        .then(data => {
            loadingEl.classList.add('d-none');
            if (!data.success || !data.subjects || data.subjects.length === 0) {
                emptyEl.classList.remove('d-none');
                return;
            }

            document.getElementById('modalStudentName').textContent = data.student_name;
            document.getElementById('modalStudentEnrollment').textContent = 'Enrollment #' + data.enrollment;
            document.getElementById('modalStudentAvatar').textContent = data.student_name.charAt(0).toUpperCase();

            let rowsHtml = '';
            data.subjects.forEach(subj => {
                const hasFaculty = !!subj.faculty_id;
                const isBatch = subj.course_type === 'Batch Class' || !!subj.batch_name;

                // Format schedule items with full horizontal breathing room
                let scheduleBadgesHtml = '';
                if (!subj.schedule_text || subj.schedule_text === 'Schedule not set') {
                    scheduleBadgesHtml = `<span class="badge bg-light text-muted border fs-12 fw-normal px-2.5 py-1.5"><i class="ti ti-calendar-off me-1"></i>Schedule not set</span>`;
                } else {
                    const parts = subj.schedule_text.split(' • ');
                    scheduleBadgesHtml = `<div class="d-flex align-items-center gap-1.5 flex-wrap">`;
                    parts.forEach(p => {
                        scheduleBadgesHtml += `<span class="badge bg-light text-dark border fs-12 fw-semibold px-2.5 py-1.5"><i class="ti ti-calendar-time me-1 text-primary"></i>${p.trim()}</span>`;
                    });
                    scheduleBadgesHtml += `</div>`;
                }

                rowsHtml += `
                    <tr>
                        <td class="ps-4 py-3.5">
                            <div class="fw-bold text-dark fs-14 mb-0.5">${subj.subject_name}</div>
                            <div class="text-muted fs-12">${subj.curriculum || ''} • ${subj.grade || ''}</div>
                        </td>
                        <td class="py-3.5">
                            ${isBatch ? `
                                <span class="badge bg-info-subtle text-info border px-2.5 py-1 fs-12">
                                    <i class="ti ti-users me-1"></i>
                                    Batch${subj.batch_name ? ': ' + subj.batch_name : ''}
                                </span>
                            ` : `
                                <span class="badge bg-purple-subtle text-purple border px-2.5 py-1 fs-12" style="background-color: #f4f3ff; color: #5925dc;">
                                    <i class="ti ti-user me-1"></i>
                                    1-on-1 Tuition
                                </span>
                            `}
                        </td>
                        <td class="py-3.5">
                            ${hasFaculty ? `
                                <div class="d-flex align-items-center gap-2.5">
                                    <div>
                                        <div class="fw-bold text-dark fs-13">${subj.faculty_name}</div>
                                        <div class="text-muted font-monospace fs-11">${subj.faculty_code} ${subj.qualification ? '• ' + subj.qualification : ''}</div>
                                    </div>
                                </div>
                            ` : `
                                <span class="badge bg-warning-subtle text-warning border px-2 py-1 fs-11">Unassigned</span>
                            `}
                        </td>
                        <td class="py-3.5">
                            ${scheduleBadgesHtml}
                        </td>
                        <td class="text-end pe-4 py-3.5">
                            ${hasFaculty ? `
                                <a href="${subj.assign_url}" class="btn btn-primary fw-semibold px-3 py-1.5 d-inline-flex align-items-center gap-1.5 shadow-sm text-nowrap">
                                    <i class="ti ti-clock-plus fs-16 me-1"></i>
                                    <span>Extra Hours</span>
                                </a>
                            ` : `
                                <button type="button" class="btn btn-sm btn-secondary disabled text-nowrap" title="Please assign a teacher before booking extra hours">
                                    <i class="ti ti-clock-off me-1"></i> No Teacher
                                </button>
                            `}
                        </td>
                    </tr>
                `;
            });

            if (rowsHtml === '') {
                emptyEl.classList.remove('d-none');
                return;
            }

            tbody.innerHTML = rowsHtml;
            contentEl.classList.remove('d-none');
        })
        .catch(err => {
            loadingEl.classList.add('d-none');
            emptyEl.classList.remove('d-none');
            console.error('Error fetching student subjects:', err);
        });
}
</script>
@endsection
