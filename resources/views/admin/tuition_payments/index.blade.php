@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header & Action Bar -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-users-group text-primary fs-24"></i> Student Payment Management
            </h4>
            <p class="text-muted fs-13 mb-0">Overview of student fee structures, enrolled 1-on-1 & batch courses, and monthly payment dues for <strong>{{ $selectedMonth }}</strong>.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.payments.transactions') }}" class="btn btn-outline-secondary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-receipt-2 me-1 fs-18"></i> View All Transactions
            </a>
            <button type="button" class="btn btn-success btn-md fw-semibold d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#quickRecordPaymentModal">
                <i class="ti ti-plus me-1 fs-18"></i> Record New Payment
            </button>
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

    <!-- Payment Stats Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white-50 uppercase fw-bold">Expected Revenue ({{ $selectedMonth }})</div>
                        <h4 class="fw-bold text-white mb-0">₹{{ number_format($stats['total_expected'], 2) }}</h4>
                        <small class="text-white-50 fs-11 mt-1 d-block">From {{ $stats['active_students'] }} active students</small>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-calendar-stats fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white-50 uppercase fw-bold">Collected ({{ $selectedMonth }})</div>
                        <h4 class="fw-bold text-white mb-0">₹{{ number_format($stats['total_collected'], 2) }}</h4>
                        <small class="text-white-50 fs-11 mt-1 d-block">{{ $stats['paid_students'] }} student(s) fully paid</small>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-dark-50 uppercase fw-bold">Pending / Unpaid Balance</div>
                        <h4 class="fw-bold text-dark mb-0">₹{{ number_format(max(0, $stats['total_expected'] - $stats['total_collected']), 2) }}</h4>
                        <small class="text-dark-50 fs-11 mt-1 d-block">{{ $stats['unpaid_students'] }} student(s) with dues</small>
                    </div>
                    <div class="avatar avatar-md bg-black-10 text-dark rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-clock-hour-4 fs-24"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-dark text-white h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white-50 uppercase fw-bold">Total Enrolled Students</div>
                        <h4 class="fw-bold text-white mb-0">{{ $stats['total_students'] }}</h4>
                        <small class="text-white-50 fs-11 mt-1 d-block">{{ $stats['active_students'] }} active in courses</small>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-users fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Month Selector Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="ti ti-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" 
                               placeholder="Search Student Name, Enrollment #, Contact..." 
                               value="{{ $search }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="ti ti-calendar text-primary"></i>
                        </span>
                        <select name="payment_month" class="form-select fw-semibold" onchange="this.form.submit()">
                            @foreach($monthOptions as $mKey => $mLabel)
                                <option value="{{ $mKey }}" {{ $selectedMonth === $mKey ? 'selected' : '' }}>
                                    📅 {{ $mLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="payment_status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses (for {{ $selectedMonth }})</option>
                        <option value="paid" {{ $statusFilter === 'paid' ? 'selected' : '' }}>✓ Fully Paid</option>
                        <option value="partial" {{ $statusFilter === 'partial' ? 'selected' : '' }}>⚡ Partially Paid</option>
                        <option value="unpaid" {{ $statusFilter === 'unpaid' ? 'selected' : '' }}>⚠️ Unpaid</option>
                        <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>⏳ Pending Review</option>
                        <option value="no_courses" {{ $statusFilter === 'no_courses' ? 'selected' : '' }}>⚪ No Active Courses</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="ti ti-filter me-1"></i> Apply
                    </button>
                    @if(!empty($search) || !empty($statusFilter) || $selectedMonth !== date('F Y'))
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-light text-muted" title="Reset to Current Month">
                            <i class="ti ti-rotate-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Students Listing Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                    <i class="ti ti-list-check text-primary fs-18"></i> Students & Tuition Fee Obligations 
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold">
                        {{ $students->total() }} Students
                    </span>
                </h6>
            </div>
            <div class="text-muted fs-12">
                Active Billing Month: <span class="badge bg-light text-dark border fs-12 fw-bold">{{ $selectedMonth }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr class="text-secondary fs-12 text-uppercase">
                        <th class="ps-3" style="width: 140px;">Enrollment #</th>
                        <th>Student Name & Target</th>
                        <th>Enrolled Courses</th>
                        <th class="text-end">Expected Fee</th>
                        <th class="text-end">Paid ({{ $selectedMonth }})</th>
                        <th class="text-end">Balance Due</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-3" style="width: 220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <!-- Enrollment # -->
                            <td class="ps-3">
                                <a href="{{ route('admin.payments.student', ['id' => $student->id, 'month' => $selectedMonth]) }}" 
                                   class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-2 py-1 fs-12 text-decoration-none">
                                    <i class="ti ti-id me-1"></i>{{ $student->enrollment_number }}
                                </a>
                            </td>

                            <!-- Student Info -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-12" style="width: 32px; height: 32px;">
                                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.payments.student', ['id' => $student->id, 'month' => $selectedMonth]) }}" class="fw-bold text-dark text-decoration-none hover-primary">
                                            {{ $student->student_name }}
                                        </a>
                                        <div class="text-muted fs-11 mt-0.5">
                                            <span class="badge bg-light text-dark border px-1.5 py-0.5 fs-10">{{ $student->curriculum ?? 'N/A' }}</span>
                                            <span class="badge bg-light text-primary border px-1.5 py-0.5 fs-10">{{ $student->grade ?? 'N/A' }}</span>
                                            @if($student->phone_number)
                                                <span class="ms-1 text-secondary"><i class="ti ti-phone fs-11"></i> {{ $student->phone_number }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Enrolled Courses -->
                            <td>
                                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                    @if($student->individual_count > 0)
                                        <span class="badge bg-purple-subtle text-purple border border-purple-subtle px-2 py-1 fs-11 fw-semibold">
                                            👤 {{ $student->individual_count }} 1-on-1
                                        </span>
                                    @endif
                                    @if($student->batch_count > 0)
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fs-11 fw-semibold">
                                            👥 {{ $student->batch_count }} Batch
                                        </span>
                                    @endif
                                    @if($student->active_courses_count == 0)
                                        <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                                            No Active Course
                                        </span>
                                    @endif
                                    @if($student->completed_courses_count > 0)
                                        <span class="badge bg-light text-secondary border px-1.5 py-0.5 fs-10" title="Completed Courses">
                                            {{ $student->completed_courses_count }} completed
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Expected Fee -->
                            <td class="text-end">
                                <span class="fw-bold text-dark fs-13">
                                    ₹{{ number_format($student->expected_monthly_fee, 2) }}
                                </span>
                            </td>

                            <!-- Paid This Month -->
                            <td class="text-end">
                                <span class="fw-bold text-success fs-13">
                                    ₹{{ number_format($student->paid_this_month, 2) }}
                                </span>
                            </td>

                            <!-- Balance Due -->
                            <td class="text-end">
                                @if($student->balance_this_month > 0)
                                    <span class="fw-bold text-danger fs-13">
                                        ₹{{ number_format($student->balance_this_month, 2) }}
                                    </span>
                                @else
                                    <span class="text-muted fs-12">₹0.00</span>
                                @endif
                            </td>

                            <!-- Month Payment Status -->
                            <td class="text-center">
                                @if($student->month_status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-11 fw-bold">
                                        <i class="ti ti-check me-0.5"></i> Paid
                                    </span>
                                @elseif($student->month_status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning px-2 py-1 fs-11 fw-bold">
                                        <i class="ti ti-hourglass-low me-0.5"></i> Partial
                                    </span>
                                @elseif($student->month_status === 'pending')
                                    <span class="badge bg-warning text-dark px-2 py-1 fs-11 fw-bold">
                                        <i class="ti ti-clock me-0.5"></i> Pending
                                    </span>
                                @elseif($student->month_status === 'unpaid')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fs-11 fw-bold">
                                        <i class="ti ti-alert-circle me-0.5"></i> Unpaid
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1 fs-11">
                                        No Courses
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-3">
                                <div class="d-inline-flex align-items-center gap-1 justify-content-end">
                                    <a href="{{ route('admin.payments.student', ['id' => $student->id, 'month' => $selectedMonth]) }}" 
                                       class="btn btn-sm btn-primary fw-semibold px-2.5 py-1 d-inline-flex align-items-center gap-1 shadow-sm"
                                       title="View Fee Details & Actions">
                                        <i class="ti ti-school fs-15"></i> Details
                                    </a>
                                    @if($student->month_status === 'paid' || $student->paid_this_month > 0)
                                        <a href="{{ route('admin.payments.invoice.view', ['id' => $student->id, 'month' => $selectedMonth]) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-success px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1"
                                           title="View Paid Invoice">
                                            <i class="ti ti-eye fs-14"></i>
                                        </a>
                                        <a href="{{ route('admin.payments.invoice.download', ['id' => $student->id, 'month' => $selectedMonth]) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-success px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1"
                                           title="Download Paid Invoice PDF">
                                            <i class="ti ti-download fs-14"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="ti ti-users-off fs-40 text-secondary mb-2 d-block"></i>
                                <h6 class="fw-bold mb-1">No student records found</h6>
                                <p class="text-muted fs-12 mb-0">Try clearing or adjusting your search filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<!-- Modal: Quick Record Payment -->
<div class="modal fade" id="quickRecordPaymentModal" tabindex="-1" aria-labelledby="quickRecordPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="quickRecordPaymentModalLabel">
                    <i class="ti ti-receipt-2 me-2 fs-20"></i> Quick Record Tuition Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.payments.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-13 text-dark">Select Student <span class="text-danger">*</span></label>
                        <select name="student_detail_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            @foreach($students as $stu)
                                <option value="{{ $stu->id }}">{{ $stu->enrollment_number }} — {{ $stu->student_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-13 text-dark">Payment Month <span class="text-danger">*</span></label>
                            <input type="text" name="payment_month" class="form-control" value="{{ $selectedMonth }}" required>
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
                            <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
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
@endsection
