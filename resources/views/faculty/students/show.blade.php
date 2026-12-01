@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-check me-2 text-primary"></i>Student Profile Details
            </h4>
            <p class="text-muted fs-13 mb-0">Enrollment #<strong>{{ $student->enrollment_number }}</strong> — {{ $student->student_name }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('faculty.attendance.student_sheet', ['student_id' => $student->id]) }}" class="btn btn-outline-success btn-md fw-semibold shadow-sm">
                <i class="ti ti-clipboard-check me-1"></i> View Attendance Sheet
            </a>
            <a href="{{ route('faculty.students.index') }}" class="btn btn-outline-secondary btn-md fw-semibold shadow-sm">
                <i class="ti ti-arrow-left me-1"></i> Back to Student List
            </a>
            <a href="{{ route('faculty.batches.index') }}" class="btn btn-outline-primary btn-md fw-semibold shadow-sm">
                <i class="ti ti-stack-2 me-1"></i> My Allotted Batches
            </a>
        </div>
    </div>

    <!-- Student Profile Card -->
    <div class="card border shadow-none mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <!-- Student Avatar & Basic Identity -->
                <div class="col-lg-3 text-center border-end-lg pe-lg-4">
                    <div class="avatar avatar-xxl bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-36 shadow-sm" style="width: 85px; height: 85px;">
                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $student->student_name }}</h5>
                    <div class="mb-2">
                        <span class="badge bg-primary text-white fw-bold px-3 py-1 fs-13 me-1">
                            <i class="ti ti-id me-1"></i>{{ $student->enrollment_number }}
                        </span>
                    </div>
                    <div class="mb-2">
                        @if($student->student_type === 'Previous Student')
                            <span class="badge bg-info-subtle text-info fw-semibold px-2.5 py-1 fs-12">Previous Student</span>
                        @else
                            <span class="badge bg-success-subtle text-success fw-semibold px-2.5 py-1 fs-12">New Joinee</span>
                        @endif
                    </div>
                    <div>
                        <span class="badge {{ $student->status === 'active' ? 'bg-success' : 'bg-secondary' }} px-3 py-1 fs-12 uppercase">
                            Status: {{ ucfirst($student->status) }}
                        </span>
                    </div>
                </div>

                <!-- Personal & Contact Info Grid -->
                <div class="col-lg-9 ps-lg-4">
                    <h6 class="fw-bold text-muted fs-12 uppercase mb-3">
                        <i class="ti ti-info-circle me-1 text-primary"></i> Personal & Guardian Information
                    </h6>
                    <div class="row g-3 fs-13">
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-users me-1 text-primary"></i> Parent / Guardian</div>
                                <div class="fw-bold text-dark">{{ $student->parent_name ?? 'N/A' }} <span class="text-muted font-normal">({{ $student->relationship ?? 'Parent' }})</span></div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-phone me-1 text-primary"></i> Phone Number</div>
                                <div class="fw-bold text-dark">{{ $student->phone_number ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-mail me-1 text-primary"></i> Email Address</div>
                                <div class="fw-bold text-dark text-truncate" title="{{ $student->email }}">{{ $student->email ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-calendar me-1 text-primary"></i> Date of Birth / Age</div>
                                <div class="fw-bold text-dark">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : ($student->age ? $student->age . ' yrs' : 'N/A') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-user-check me-1 text-primary"></i> Gender</div>
                                <div class="fw-bold text-dark">{{ ucfirst($student->gender ?? 'N/A') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="text-muted fs-11 uppercase mb-1"><i class="ti ti-map-pin me-1 text-primary"></i> Location / Timezone</div>
                                <div class="fw-bold text-dark">{{ $student->location ?? 'N/A' }} @if($student->country)({{ $student->country }})@endif — <span class="text-muted font-normal">{{ $student->timezone ?? 'N/A' }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled Courses / Tuition Subjects Under This Faculty -->
    <div class="card border shadow-none mb-0">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h6 class="fw-bold mb-0 text-dark fs-15 d-flex align-items-center">
                <i class="ti ti-book me-2 text-primary"></i> Academic Courses Under Your Instruction
            </h6>
            <!-- Filter Pills for Current vs Completed -->
            <div class="btn-group btn-group-sm" role="group" id="facultyStudentTuitionPills">
                <button type="button" class="btn btn-outline-primary active fw-semibold" onclick="filterFacultyStudentTuitions('all', this)">
                    All ({{ $student->tuitionSubjects->count() }})
                </button>
                <button type="button" class="btn btn-outline-success fw-semibold" onclick="filterFacultyStudentTuitions('active', this)">
                    Current ({{ $student->tuitionSubjects->where('status', 'active')->count() }})
                </button>
                <button type="button" class="btn btn-outline-secondary fw-semibold" onclick="filterFacultyStudentTuitions('completed', this)">
                    Completed ({{ $student->tuitionSubjects->where('status', 'completed')->count() }})
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr class="text-secondary fs-12 uppercase">
                        <th class="ps-3">Curriculum & Grade</th>
                        <th>Enrolled Subject</th>
                        <th>Course Type</th>
                        <th>Allotted Batch</th>
                        <th>Joined Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="facultyStudentTuitionTbody">
                    @forelse ($student->tuitionSubjects as $subject)
                        @php
                            $isCompleted = ($subject->status === 'completed');
                        @endphp
                        <tr data-tuition-status="{{ $subject->status ?? 'active' }}">
                            <td class="ps-3">
                                <div class="fw-bold text-dark">{{ $subject->curriculum }}</div>
                                <div class="text-muted fs-12">{{ $subject->grade }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary fs-14">{{ $subject->subjects }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-semibold">
                                    {{ $subject->course_type ?? 'Regular' }}
                                </span>
                            </td>
                            <td>
                                @if($subject->batches && $subject->batches->count() > 0)
                                    @foreach($subject->batches as $batch)
                                        <a href="{{ route('faculty.batches.show', $batch->id) }}" class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 fs-12 text-decoration-none me-1">
                                            <i class="ti ti-school me-1"></i>{{ $batch->batch_code }}
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-muted fs-12">Pending Batch Assignment</span>
                                @endif
                            </td>
                            <td>
                                <span>{{ $subject->joined_date ? \Carbon\Carbon::parse($subject->joined_date)->format('d M Y') : 'N/A' }}</span>
                            </td>
                            <td>
                                @if($isCompleted)
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fs-11 uppercase fw-bold">
                                        <i class="ti ti-check me-1"></i>Completed
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-11 uppercase fw-bold">
                                        <i class="ti ti-activity me-1"></i>Active (Current)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="facultyStudentTuitionInitialEmpty">
                            <td colspan="6" class="text-center py-4 text-muted">
                                No course registrations found for this student under your profile.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="facultyStudentTuitionEmptyRow" style="display: none;">
                        <td colspan="6" class="text-center py-4 text-muted">
                            No tuition courses found for this status.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterFacultyStudentTuitions(status, btn) {
    const pills = document.querySelectorAll('#facultyStudentTuitionPills button');
    pills.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const rows = document.querySelectorAll('#facultyStudentTuitionTbody tr[data-tuition-status]');
    let visibleCount = 0;
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-tuition-status') || 'active';
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const emptyNotice = document.getElementById('facultyStudentTuitionEmptyRow');
    if (emptyNotice) {
        emptyNotice.style.display = visibleCount === 0 ? '' : 'none';
    }
}
</script>
@endsection
