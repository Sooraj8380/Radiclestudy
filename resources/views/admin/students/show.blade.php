@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-check me-2 text-primary"></i>Student Profile Details
            </h4>
            <p class="text-muted fs-13 mb-0">Enrollment #<strong>{{ $student->enrollment_number }}</strong> — {{ $student->student_name }}</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-md fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Back to Student List
            </a>
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-primary btn-md fw-semibold">
                <i class="ti ti-edit me-1"></i> Edit Student
            </a>
            <button type="button" class="btn btn-success btn-md fw-semibold" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
                <i class="ti ti-plus me-1"></i> Record Payment
            </button>
            <a href="{{ route('admin.payments.student', $student->id) }}" class="btn btn-warning btn-md fw-semibold text-dark">
                <i class="ti ti-receipt me-1"></i> Fee & Payment Details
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

    <!-- Student Portal Login & Credentials Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="ti ti-shield-lock fs-18"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Student Portal Login Credentials</h6>
                                <small class="text-muted">Auto-generated login ID & random password from <code>student_auth</code> table</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if(!empty($student->email))
                            <form action="{{ route('admin.students.resend_credentials', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Send login credentials to {{ $student->email }} via MSG91 email?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary fw-semibold" title="Send credentials email to {{ $student->email }}">
                                    <i class="ti ti-mail-forward me-1"></i> Send Credentials Email
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                <i class="ti ti-edit me-1"></i> Edit Credentials
                            </a>
                        </div>
                    </div>
                    <div class="row g-3 fs-13">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="text-muted fs-12"><i class="ti ti-id me-1 text-primary"></i> Student Login ID (Username)</div>
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-0.5 fs-11">Read-Only</span>
                                </div>
                                <div class="input-group">
                                    <input type="text" 
                                           id="showLoginIdInput" 
                                           class="form-control bg-white fw-bold text-primary font-monospace fs-14" 
                                           value="{{ $student->studentAuth->username ?? $student->enrollment_number }}" 
                                           readonly>
                                    <button type="button" class="btn btn-outline-primary" onclick="copyInputText('showLoginIdInput', 'Login ID')" title="Copy Login ID">
                                        <i class="ti ti-copy me-1"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="text-muted fs-12"><i class="ti ti-key me-1 text-primary"></i> Generated Student Password</div>
                                    <span class="badge bg-primary-subtle text-primary px-2 py-0.5 fs-11">Visible to Admin</span>
                                </div>
                                <div class="input-group">
                                    <input type="text" 
                                           id="showPasswordInput" 
                                           class="form-control bg-white fw-bold text-dark font-monospace fs-14" 
                                           value="{{ $student->studentAuth->plain_password ?? 'Not generated' }}" 
                                           readonly>
                                    <button type="button" class="btn btn-outline-secondary" id="showToggleBtn" onclick="toggleShowPasswordView()" title="Show/Hide Password">
                                        <i class="ti ti-eye-off" id="showEyeIcon"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" onclick="copyInputText('showPasswordInput', 'Password')" title="Copy Password">
                                        <i class="ti ti-copy me-1"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 1: Student Profile Details -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center g-4">
                        <!-- Avatar & Basic Identity -->
                        <div class="col-lg-3 text-center border-end-lg pe-lg-4">
                            <div class="avatar avatar-xxl bg-primary-subtle text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="ti ti-user fs-40"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $student->student_name }}</h5>
                            <div class="mb-2">
                                <span class="badge bg-primary text-white fw-bold px-3 py-1 fs-13 me-1">
                                    <i class="ti ti-id me-1"></i>{{ $student->enrollment_number }}
                                </span>
                                @if($student->student_type === 'Previous Student')
                                    <span class="badge bg-info-subtle text-info fw-semibold px-2 py-1 fs-12">Previous Student</span>
                                @else
                                    <span class="badge bg-success-subtle text-success fw-semibold px-2 py-1 fs-12">New Joinee</span>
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
                            <h6 class="fw-bold text-muted fs-12 uppercase mb-3"><i class="ti ti-info-circle me-1 text-primary"></i> Personal & Contact Information</h6>
                            <div class="row g-3 fs-13">
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-users me-1 text-primary"></i> Parent Name</div>
                                        <div class="fw-bold text-dark">{{ $student->parent_name ?? 'N/A' }} <span class="text-muted font-normal">({{ $student->relationship ?? 'Parent' }})</span></div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-phone me-1 text-primary"></i> Phone Number</div>
                                        <div class="fw-bold text-dark">{{ $student->phone_number ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-mail me-1 text-primary"></i> Email Address</div>
                                        <div class="fw-bold text-dark text-truncate" title="{{ $student->email }}">{{ $student->email ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-calendar me-1 text-primary"></i> DOB / Age</div>
                                        <div class="fw-bold text-dark">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : ($student->age ? $student->age . ' yrs' : 'N/A') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-user-check me-1 text-primary"></i> Gender</div>
                                        <div class="fw-bold text-dark">{{ $student->gender ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-4">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <div class="text-muted fs-12 mb-1"><i class="ti ti-map-pin me-1 text-primary"></i> Location / Timezone</div>
                                        <div class="fw-bold text-dark">{{ $student->location ?? 'N/A' }} @if($student->country)({{ $student->country }})@endif — <span class="text-muted font-normal">{{ $student->timezone ?? 'N/A' }}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Enrolled Tuition Subjects / Courses -->
    <div class="row mb-4">
    <!-- Row 2: Enrolled Tuition Subjects / Courses -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h6 class="fw-bold mb-0 text-dark d-flex align-items-center">
                        <i class="ti ti-book me-2 text-primary"></i>Enrolled Tuition Subjects / Courses
                    </h6>
                    <!-- Filter Pills for Current vs Completed -->
                    <div class="btn-group btn-group-sm" role="group" id="studentTuitionPills">
                        <button type="button" class="btn btn-outline-primary active fw-semibold" onclick="filterStudentTuitions('all', this)">
                            All ({{ $student->tuitionSubjects->count() }})
                        </button>
                        <button type="button" class="btn btn-outline-success fw-semibold" onclick="filterStudentTuitions('active', this)">
                            Current ({{ $student->tuitionSubjects->where('status', 'active')->count() }})
                        </button>
                        <button type="button" class="btn btn-outline-secondary fw-semibold" onclick="filterStudentTuitions('completed', this)">
                            Completed ({{ $student->tuitionSubjects->where('status', 'completed')->count() }})
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr class="text-secondary fs-12 uppercase">
                                <th class="ps-3">Curriculum & Grade</th>
                                <th>Course Type</th>
                                <th>Enrolled Subjects</th>
                                <th>Monthly Fee</th>
                                <th>Joined Date</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="studentTuitionTbody">
                            @forelse ($student->tuitionSubjects as $subject)
                                <tr data-tuition-status="{{ $subject->status ?? 'active' }}">
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark">{{ $subject->curriculum }}</div>
                                        <div class="text-muted fs-12">{{ $subject->grade }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-semibold">
                                            {{ $subject->course_type ?? 'Regular' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary fs-13">{{ $subject->subjects }}</div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success">₹{{ number_format($subject->monthly_fee ?? 0, 2) }}</span>
                                    </td>
                                    <td>
                                        <span>{{ $subject->joined_date ? \Carbon\Carbon::parse($subject->joined_date)->format('d M Y') : 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($subject->status === 'completed')
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 fs-11 uppercase fw-bold">
                                                <i class="ti ti-check me-1"></i>Completed
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 uppercase fw-bold">
                                                <i class="ti ti-activity me-1"></i>Active (Current)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.tuition.edit', $subject->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2 fs-12 fw-semibold" title="Edit Tuition Course">
                                            <i class="ti ti-edit me-1"></i>Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr id="studentTuitionInitialEmpty">
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No tuition subjects registered for this student yet.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="studentTuitionEmptyRow" style="display: none;">
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No tuition subjects found for this status.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Applications Submitted by this Student -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="ti ti-file-certificate me-2 text-primary"></i>Applications History ({{ $student->applications->count() }})
                    </h6>
                    <a href="{{ route('admin.application.create') }}" class="btn btn-outline-primary btn-sm fw-semibold">
                        <i class="ti ti-plus me-1"></i> New Application
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-13">
                        <thead class="table-light">
                            <tr class="text-secondary fs-12 uppercase">
                                <th class="ps-3">Application ID</th>
                                <th>Curriculum & Grade</th>
                                <th>Subjects</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($student->applications as $app)
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1">
                                            {{ $app->application_code ?? ('RSAPP-' . str_pad($app->id, 7, '0', STR_PAD_LEFT)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $app->curriculum }}</div>
                                        <div class="text-muted fs-12">{{ $app->grade }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary fs-13">{{ $app->subjects }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $appStatusClasses = [
                                                'new'        => 'bg-info-subtle text-info border border-info-subtle',
                                                'joined'     => 'bg-success-subtle text-success border border-success-subtle',
                                                'completed'  => 'bg-success-subtle text-success border border-success-subtle',
                                                'cancelled'  => 'bg-danger-subtle text-danger border border-danger-subtle',
                                            ];
                                            $appClass = $appStatusClasses[$app->status] ?? 'bg-secondary-subtle text-secondary';
                                        @endphp
                                        <span class="badge {{ $appClass }} px-2 py-1 fs-11 uppercase fw-bold">
                                            {{ $app->status === 'new' ? 'Received' : ucfirst($app->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span>{{ $app->created_at ? $app->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.application.show', $app->id) }}" class="btn btn-sm btn-outline-primary fw-semibold" title="View Application">
                                            <i class="ti ti-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No applications recorded for this student yet.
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

<!-- Modal: Record Monthly Payment -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-labelledby="recordPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="recordPaymentModalLabel">
                    <i class="ti ti-receipt-2 me-2 fs-20"></i> Record Monthly Payment for {{ $student->student_name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.payments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="student_detail_id" value="{{ $student->id }}">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Payment Month <span class="text-danger">*</span></label>
                            <input type="text" name="payment_month" class="form-control" value="{{ date('F Y') }}" placeholder="e.g. September 2026" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Paid Date</label>
                            <input type="date" name="paid_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="Bank Transfer" selected>Bank Transfer</option>
                                <option value="UPI / GPay">UPI / GPay / PhonePe</option>
                                <option value="Cash">Cash</option>
                                <option value="Credit/Debit Card">Credit/Debit Card</option>
                                <option value="Online Portal">Online Portal</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Transaction / Reference ID</label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="e.g. TXN987654321">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Payment Status <span class="text-danger">*</span></label>
                            <select name="payment_status" class="form-select" required>
                                <option value="paid" selected>Paid</option>
                                <option value="pending">Pending</option>
                                <option value="overdue">Overdue</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold fs-13 text-dark">Notes / Remarks</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Optional payment notes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function filterStudentTuitions(status, btn) {
    const pills = document.querySelectorAll('#studentTuitionPills button');
    pills.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const rows = document.querySelectorAll('#studentTuitionTbody tr[data-tuition-status]');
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

    const emptyNotice = document.getElementById('studentTuitionEmptyRow');
    if (emptyNotice) {
        emptyNotice.style.display = visibleCount === 0 ? '' : 'none';
    }
}

function toggleShowPasswordView() {
    const input = document.getElementById('showPasswordInput');
    const icon = document.getElementById('showEyeIcon');
    if (!input) return;

    if (input.type === 'text') {
        input.type = 'password';
        if (icon) icon.className = 'ti ti-eye text-primary';
    } else {
        input.type = 'text';
        if (icon) icon.className = 'ti ti-eye-off text-muted';
    }
}

function copyInputText(elementId, label) {
    const input = document.getElementById(elementId);
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(() => {
            alert(`${label} copied to clipboard!`);
        }).catch(() => {
            document.execCommand('copy');
            alert(`${label} copied to clipboard!`);
        });
    } else {
        document.execCommand('copy');
        alert(`${label} copied to clipboard!`);
    }
}
</script>
@endsection
