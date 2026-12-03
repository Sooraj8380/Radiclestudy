@extends('students.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-receipt-2 me-2 text-primary"></i>Fee History & Details
            </h4>
            <p class="text-muted fs-13 mb-0">Record of monthly tuition payments, transaction reference IDs, receipts, and current ongoing fee schedules maintained by the administration.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Dashboard
            </a>
            <a href="{{ route('student.tuitions') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="ti ti-school me-1"></i> View Tuitions
            </a>
        </div>
    </div>

    <!-- 4 Top Financial Summary Metric Cards -->
    <div class="row g-3 mb-4">
        <!-- Metric 1: Total Paid -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 text-muted fw-bold text-uppercase">Total Fees Paid</span>
                    <div class="avatar avatar-md bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-circle-check fs-22"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 text-success">₹{{ number_format($stats['total_paid'], 2) }}</h3>
                <small class="text-muted fs-11">Verified by accounts desk</small>
            </div>
        </div>

        <!-- Metric 2: Pending / Due Amount -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 text-muted fw-bold text-uppercase">Pending / Due</span>
                    <div class="avatar avatar-md bg-danger-subtle text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-clock-pause fs-22"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 {{ $stats['total_pending'] > 0 ? 'text-danger' : 'text-dark' }}">
                    ₹{{ number_format($stats['total_pending'], 2) }}
                </h3>
                <small class="text-muted fs-11">
                    @if($billingData['remaining_due'] > 0)
                        Due by {{ $billingData['due_date_formatted'] }} ({{ $selectedMonth }})
                    @elseif($stats['total_pending'] > 0)
                        Awaiting payment confirmation
                    @else
                        No outstanding balances
                    @endif
                </small>
            </div>
        </div>

        <!-- Metric 3: Monthly Fee Calculation -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 text-muted fw-bold text-uppercase">Active Monthly Fee</span>
                    <div class="avatar avatar-md bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-calendar-stats fs-22"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 text-primary">₹{{ number_format($billingData['total_payable'] > 0 ? $billingData['total_payable'] : $stats['monthly_commitment'], 2) }}</h3>
                <small class="text-muted fs-11">{{ $selectedMonth }} ({{ $billingData['total_hours'] }} hrs • {{ $billingData['total_classes'] }} classes)</small>
            </div>
        </div>

        <!-- Metric 4: Recorded Transactions -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-12 text-muted fw-bold text-uppercase">Total Invoices</span>
                    <div class="avatar avatar-md bg-info-subtle text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="ti ti-receipt fs-22"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1 text-dark">{{ $stats['total_records'] }}</h3>
                <small class="text-muted fs-11">Recorded receipts</small>
            </div>
        </div>
    </div>

    @if($invoice && !empty($invoice->payment_url) && $invoice->status !== 'paid')
        <!-- Invoice & Online Payment Gateway Banner -->
        <div class="card border border-primary-subtle shadow-sm mb-4 rounded-3 overflow-hidden bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-md bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="ti ti-receipt-2 fs-22"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold text-dark mb-0">Consolidated Invoice #{{ $invoice->invoice_number }}</h6>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11 fw-bold">Payment Due ({{ $selectedMonth }})</span>
                            </div>
                            <small class="text-muted fs-12">
                                Amount Due: <strong class="text-danger fs-13">₹{{ number_format($billingData['remaining_due'] > 0 ? $billingData['remaining_due'] : $invoice->total_amount, 2) }}</strong> • Due Date: <strong>{{ $billingData['due_date_formatted'] }}</strong> • Sessions: <strong>{{ $billingData['total_classes'] }} classes ({{ $billingData['total_hours'] }} hrs)</strong>
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="{{ route('student.invoice.view', ['month' => $selectedMonth]) }}" target="_blank" class="btn btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1.5 shadow-sm">
                            <i class="ti ti-file-text fs-18"></i> View Invoice
                        </a>
                        <a href="{{ $invoice->payment_url }}" target="_blank" class="btn btn-primary fw-bold d-inline-flex align-items-center gap-1.5 shadow-sm">
                            <i class="ti ti-credit-card fs-18"></i> Pay Online via Razorpay
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @elseif(($invoice && $invoice->status === 'paid') || (!empty($billingData['total_paid']) && $billingData['total_paid'] > 0 && $billingData['remaining_due'] <= 0))
        <div class="card border border-success-subtle shadow-sm mb-4 rounded-3 overflow-hidden bg-white">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2.5">
                        <i class="ti ti-circle-check fs-24 text-success"></i>
                        <div>
                            <span class="fw-bold text-dark fs-14">Invoice for {{ $selectedMonth }} is Fully Paid</span>
                            <small class="text-muted d-block fs-12">Settled amount: ₹{{ number_format(!empty($billingData['total_paid']) && $billingData['total_paid'] > 0 ? $billingData['total_paid'] : ($invoice ? $invoice->total_amount : 0), 2) }} • Official digital invoice verified.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fs-12 fw-bold d-inline-flex align-items-center">
                            <i class="ti ti-check me-1"></i> Paid in Full
                        </span>
                        <a href="{{ route('student.invoice.view', ['month' => $selectedMonth]) }}" target="_blank" class="btn btn-sm btn-outline-success fw-bold d-inline-flex align-items-center gap-1 shadow-sm">
                            <i class="ti ti-eye fs-16"></i> View Invoice
                        </a>
                        <a href="{{ route('student.invoice.download', ['month' => $selectedMonth]) }}" target="_blank" class="btn btn-sm btn-success fw-bold d-inline-flex align-items-center gap-1 shadow-sm">
                            <i class="ti ti-download fs-16"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- COURSE & HOURLY CALCULATION TABLE (SAME AS ADMIN SIDE) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="ti ti-list-details text-primary"></i> Course Hourly Calculations ({{ $selectedMonth }})
                </h5>
                <small class="text-muted fs-12">
                    Class hours strictly assigned and counted from the student's joined date onwards.
                </small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border fs-12">
                    {{ count($billingData['courses']) }} Enrolled Subject(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="fs-12 text-secondary uppercase fw-semibold">
                            <th class="ps-4">Course / Subject</th>
                            <th>Faculty</th>
                            <th>Joined Date</th>
                            <!-- <th>Schedule & Hours</th> -->
                            <th class="text-center">Assigned Classes</th>
                            <th class="text-center">Billed Hours</th>
                            <th>Hourly Rate</th>
                            <th class="text-end pe-4">Subtotal Due (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allCourses as $c)
                            @php
                                $calc = collect($billingData['courses'])->firstWhere('subject_id', $c->id);
                                $facName = $c->faculty && $c->faculty->user ? $c->faculty->user->name : ($c->faculty ? $c->faculty->faculty_code : 'Unassigned Tutor');
                                $isPaid = $c->status_for_month === 'paid';
                            @endphp
                            <tr>
                                <!-- Course Name -->
                                <td class="ps-4">
                                    <div class="fw-bold text-dark fs-14">{{ $c->subjects }}</div>
                                    @if($c->is_individual)
                                        <span class="badge bg-purple-subtle text-purple border border-purple-subtle fs-11 fw-semibold" style="background: #f3e8ff; color: #7c3aed; border-color: #e9d5ff;">
                                            👤 1-on-1 Individual
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 fw-semibold">
                                            👥 Batch: {{ $c->assigned_batch_model?->batch_code ?? 'Class' }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Faculty -->
                                <td>
                                    <div class="fw-semibold text-dark">{{ $facName }}</div>
                                    <small class="text-muted fs-11">{{ $c->curriculum }} • {{ $c->grade }}</small>
                                </td>

                                <!-- Joined Date -->
                                <td>
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        <i class="ti ti-calendar me-1 text-primary"></i>
                                        {{ $c->joined_date ? $c->joined_date->format('d M Y') : 'N/A' }}
                                    </span>
                                    @if($c->effective_start)
                                        <small class="d-block text-muted fs-11 mt-0.5">Billed from: {{ $c->effective_start }}</small>
                                    @endif
                                </td>

                                <!-- Schedule -->
                                <!-- <td>
                                    <div class="fw-semibold text-dark fs-12">
                                        <i class="ti ti-clock me-1 text-success"></i>
                                        {{ $c->formatted_schedule }}
                                    </div>
                                </td> -->

                                <!-- Assigned Classes in Month -->
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold px-2.5 py-1">
                                        {{ $c->billed_classes_count }} classes
                                    </span>
                                </td>

                                <!-- Billed Hours -->
                                <td class="text-center">
                                    <strong class="text-dark fs-14">{{ number_format($c->calculated_monthly_hours, 1) }}</strong>
                                    <small class="text-muted fs-11">hrs</small>
                                </td>

                                <!-- Hourly Rate -->
                                <td>
                                    <span class="fw-bold text-dark">₹{{ number_format($c->hourly_fee, 2) }}</span>
                                    <small class="text-muted fs-11">/ hr</small>
                                </td>

                                <!-- Subtotal Due -->
                                <td class="text-end pe-4">
                                    <span class="fs-15 fw-bold text-primary">
                                        ₹{{ number_format($c->calculated_monthly_fee, 2) }}
                                    </span>
                                    @if($c->status_for_month === 'paid')
                                        <span class="badge bg-success-subtle text-success fs-10 d-block text-end mt-0.5"><i class="ti ti-check me-0.5"></i>Paid</span>
                                    @elseif($c->status_for_month === 'partial')
                                        <span class="badge bg-warning-subtle text-warning fs-10 d-block text-end mt-0.5"><i class="ti ti-hourglass-low me-0.5"></i>Partial (₹{{ number_format($c->paid_for_month, 2) }})</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger fs-10 d-block text-end mt-0.5"><i class="ti ti-alert-circle me-0.5"></i>Unpaid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No tuition courses found for this student.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light border-top">
                        @if(!empty($billingData['previous_extra_hours']))
                            <tr class="bg-warning-subtle">
                                <td colspan="7" class="ps-4 py-2 fw-bold text-dark fs-13">
                                    <i class="ti ti-clock-plus text-warning me-1"></i> Previous Month Extra Hours (Billed Separately)
                                </td>
                            </tr>
                            @foreach($billingData['previous_extra_hours'] as $ex)
                                <tr class="table-warning">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $ex['reference_month'] }} Extra Hours</div>
                                        <small class="text-muted">{{ $ex['subject_name'] }}</small>
                                    </td>
                                    <td colspan="2">
                                        <span class="badge bg-warning text-dark">{{ $ex['reference_month'] }}</span>
                                        <small class="text-muted ms-1">Additional classes from previous month</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning-subtle text-dark border border-warning fs-12 fw-bold px-2.5 py-1">
                                            {{ $ex['billed_classes'] }} session(s)
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-dark fs-14">{{ number_format($ex['billed_hours'], 1) }}</strong>
                                        <small class="text-muted fs-11">hrs</small>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">₹{{ number_format($ex['hourly_rate'], 2) }}</span>
                                        <small class="text-muted fs-11">/ hr</small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="fs-15 fw-bold text-dark">₹{{ number_format($ex['amount'], 2) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        <tr class="fw-bold">
                            <td colspan="3" class="ps-4 fs-14 text-dark">
                                Total Consolidated Monthly Calculation ({{ $selectedMonth }}):
                            </td>
                            <td class="text-center text-primary fs-14">
                                {{ $billingData['total_classes'] }} classes
                            </td>
                            <td class="text-center text-primary fs-14">
                                {{ $billingData['total_hours'] }} hrs
                            </td>
                            <td></td>
                            <td class="text-end pe-4 text-primary fs-16">
                                ₹{{ number_format($billingData['total_payable'], 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Month Switcher Bar in Footer -->
        <div class="card-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark fs-13 d-flex align-items-center gap-1">
                    <i class="ti ti-calendar-event text-primary fs-18"></i> Select Billing Month:
                </span>
                <form action="{{ route('student.fees') }}" method="GET" class="d-inline-flex align-items-center">
                    @if($currentStatus && $currentStatus !== 'all')
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                    @endif
                    <select name="month" class="form-select form-select-sm fw-bold text-primary border-primary-subtle fs-13" onchange="this.form.submit()" style="min-width: 180px;">
                        @foreach($monthOptions as $mKey => $mLabel)
                            <option value="{{ $mKey }}" {{ $selectedMonth === $mKey ? 'selected' : '' }}>
                                {{ $mLabel }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-muted fs-12">
                    <i class="ti ti-info-circle me-1"></i>Regular class fees prorated from joined date; previous month's extra hours billed separately. Due: {{ $billingData['due_date_formatted'] }}.
                </span>
            </div>
        </div>
    </div>

    <!-- Main Payment Records History Card with Filter Tabs -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white pt-3 pb-0 border-bottom">
            <!-- Modern Tabs with Pill Badges -->
            <ul class="nav custom-underline-tabs mb-0" id="feeFilterTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $currentStatus === 'all' ? 'active' : '' }}" href="{{ route('student.fees', ['status' => 'all', 'month' => $selectedMonth]) }}">
                        <i class="ti ti-list"></i>
                        <span>All Payments</span>
                        <span class="tab-pill-badge badge-blue">{{ $statusCounts['all'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-green {{ $currentStatus === 'paid' ? 'active' : '' }}" href="{{ route('student.fees', ['status' => 'paid', 'month' => $selectedMonth]) }}">
                        <i class="ti ti-circle-check"></i>
                        <span>Paid & Completed</span>
                        <span class="tab-pill-badge badge-green">{{ $statusCounts['paid'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link tab-orange {{ $currentStatus === 'pending' ? 'active' : '' }}" href="{{ route('student.fees', ['status' => 'pending', 'month' => $selectedMonth]) }}">
                        <i class="ti ti-clock-pause"></i>
                        <span>Pending / Due</span>
                        <span class="tab-pill-badge badge-orange">{{ $statusCounts['pending'] }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Receipt / ID</th>
                            <th>Payment Month</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Transaction / Reference ID</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th class="pe-3 text-end" style="width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            @php
                                $pStatus = strtolower($payment->payment_status ?? 'paid');
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-light text-primary border border-primary-subtle font-monospace px-2 py-1 fs-12">
                                        RCP-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark fs-13">{{ $payment->payment_month }}</div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success fs-14">₹{{ number_format($payment->amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="ti ti-credit-card me-1 text-primary"></i>
                                        {{ $payment->payment_method ?? 'Bank Transfer' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="font-monospace text-muted fs-12">
                                        {{ $payment->transaction_id ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') : 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @if($pStatus === 'paid')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fs-11 fw-bold rounded-pill">
                                            <i class="ti ti-check me-1"></i> Paid
                                        </span>
                                    @elseif($pStatus === 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1 fs-11 fw-bold rounded-pill">
                                            <i class="ti ti-clock me-1"></i> Pending
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fs-11 fw-bold rounded-pill">
                                            {{ ucfirst($pStatus) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-muted fs-12">
                                    {{ $payment->notes ?? '-' }}
                                </td>
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('student.invoice.by_payment', $payment->id) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" 
                                           title="View Official Digital Invoice">
                                            <i class="ti ti-eye fs-13"></i> View
                                        </a>
                                        <a href="{{ route('student.invoice.by_payment.download', $payment->id) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-success px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" 
                                           title="Download / Print PDF Invoice">
                                            <i class="ti ti-download fs-13"></i> PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="ti ti-receipt-off fs-40 text-muted d-block mb-2"></i>
                                    <h6 class="fw-bold mb-1">No payment transactions found</h6>
                                    <p class="fs-12 mb-0">No payment receipts or invoices match this filter criteria.</p>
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
