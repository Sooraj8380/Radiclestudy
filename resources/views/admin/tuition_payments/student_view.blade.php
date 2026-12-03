@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header & Navigation -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back to All Students">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="ti ti-receipt-2 text-primary"></i> Monthly Tuition Billing & Invoicing
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 fw-bold">
                        #{{ $student->enrollment_number }}
                    </span>
                </h4>
                <p class="text-muted fs-13 mb-0 mt-0.5">
                    Hourly rate prorated calculation from enrolled date to month-end for <strong>{{ $student->student_name }}</strong>.
                </p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-outline-secondary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-user me-1 fs-18"></i> Student Profile
            </a>
            <a href="{{ route('admin.payments.index', ['payment_month' => $selectedMonth]) }}" class="btn btn-outline-primary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-users-group me-1 fs-18"></i> All Students List
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4 shadow-sm" role="alert">
            <i class="ti ti-circle-check fs-20 me-2 text-success"></i>
            <div class="fw-semibold">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4 shadow-sm" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2 text-danger"></i>
            <div class="fw-semibold">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Top Executive Metric Card & Month Switcher -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <!-- Col 1: Student Identity -->
                <div class="col-lg-3 col-md-6 border-end-lg">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-20" style="width: 50px; height: 50px;">
                            {{ strtoupper(substr($student->student_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fs-11 text-muted text-uppercase fw-semibold">Student Name</div>
                            <h5 class="fw-bold text-dark mb-0 fs-16">{{ $student->student_name }}</h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 fw-bold mt-1">
                                #{{ $student->enrollment_number }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Academic & Contact -->
                <div class="col-lg-3 col-md-6 border-end-lg">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Target & Contact</small>
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                        <span class="badge bg-light text-dark border fs-12 fw-semibold">{{ $student->curriculum ?? 'N/A' }}</span>
                        <span class="badge bg-light text-primary border fs-12 fw-semibold">{{ $student->grade ?? 'N/A' }}</span>
                    </div>
                    <div class="fs-12 text-muted mt-1">
                        <i class="ti ti-phone me-1 text-primary"></i>{{ $student->phone_number ?? 'N/A' }}
                    </div>
                </div>

                <!-- Col 3: Selected Month Billing Metric -->
                <div class="col-lg-3 col-md-6 border-end-lg">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <small class="text-muted fs-11 text-uppercase fw-semibold">Billing ({{ $selectedMonth }})</small>
                        @if($billingData['payment_status'] === 'paid')
                            <span class="badge bg-success text-white fs-10">Fully Paid</span>
                        @elseif($billingData['payment_status'] === 'partial')
                            <span class="badge bg-warning text-dark fs-10">Partially Paid</span>
                        @elseif($billingData['total_payable'] > 0)
                            <span class="badge bg-danger text-white fs-10">Unpaid</span>
                        @else
                            <span class="badge bg-secondary text-white fs-10">No Active Fees</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fs-18 fw-bold text-dark">₹{{ number_format($billingData['total_paid'], 2) }}</span>
                        <span class="text-muted fs-12">/ ₹{{ number_format($billingData['total_payable'], 2) }}</span>
                    </div>
                    <div class="fs-11 fw-bold mt-0.5 {{ $billingData['remaining_due'] > 0 ? 'text-danger' : 'text-success' }}">
                        @if($billingData['remaining_due'] > 0)
                            <i class="ti ti-alert-circle me-0.5"></i>Due: ₹{{ number_format($billingData['remaining_due'], 2) }} by {{ $billingData['due_date_formatted'] }}
                        @else
                            <i class="ti ti-check me-0.5"></i>All Dues Cleared for {{ $selectedMonth }}
                        @endif
                    </div>
                </div>

                <!-- Col 4: Total Assigned Classes & Hours -->
                <div class="col-lg-3 col-md-6">
                    <small class="text-muted d-block fs-11 text-uppercase fw-semibold mb-1">Assigned Classes (From Joined Date)</small>
                    <h4 class="fw-bold text-dark mb-0 fs-18">
                        {{ $billingData['total_classes'] }} <span class="fs-13 text-muted fw-normal">classes</span>
                        <span class="fs-15 text-primary fw-bold ms-1">({{ $billingData['total_hours'] }} hrs)</span>
                    </h4>
                    <div class="text-muted fs-11 mt-1">
                        <i class="ti ti-calendar-event me-1 text-primary"></i>Window: {{ $billingData['courses'][0]['effective_start'] ?? date('01 M Y') }} – {{ $billingData['due_date_formatted'] }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Month Switcher Bar -->
        <div class="card-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark fs-13 d-flex align-items-center gap-1">
                    <i class="ti ti-calendar-event text-primary fs-18"></i> Select Billing Month:
                </span>
                <form action="{{ route('admin.payments.student', $student->id) }}" method="GET" class="d-inline-flex align-items-center">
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
                    <i class="ti ti-info-circle me-1"></i>Regular fees prorated from joined date; previous month's extra hours billed separately. Due: {{ $billingData['due_date_formatted'] }}.
                </span>
            </div>
        </div>
    </div>

    <!-- CONSOLIDATED MONTHLY INVOICE & RAZORPAY PAYMENT GATEWAY PANEL -->
    <div class="card border border-2 border-primary-subtle shadow-sm mb-4 rounded-3 overflow-hidden bg-white">
        <div class="card-header bg-primary-subtle py-3 px-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-white p-2 rounded-circle">
                    <i class="ti ti-file-invoice fs-18"></i>
                </span>
                <div>
                    <h5 class="fw-bold text-dark mb-0">
                        Consolidated Monthly Invoice & Payment Link
                    </h5>
                    <small class="text-muted fs-12">
                        Aggregates all 1-on-1 and Batch classes for <strong>{{ $student->student_name }}</strong> for <strong>{{ $selectedMonth }}</strong>.
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($invoice && $invoice->status === 'paid')
                    <span class="badge bg-success px-3 py-1.5 fs-12 fw-bold text-white shadow-sm">
                        <i class="ti ti-check me-1"></i> INVOICE PAID ({{ $invoice->invoice_number }})
                    </span>
                @elseif($invoice)
                    <span class="badge bg-danger px-3 py-1.5 fs-12 fw-bold text-white shadow-sm">
                        <i class="ti ti-clock me-1"></i> INVOICE UNPAID ({{ $invoice->invoice_number }})
                    </span>
                @else
                    <span class="badge bg-secondary px-3 py-1.5 fs-12 fw-bold text-white">
                        <i class="ti ti-file-plus me-1"></i> Invoice Ready to Generate
                    </span>
                @endif
            </div>
        </div>

        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <!-- Col 1: Invoice Financial Metrics -->
                <div class="col-lg-5 border-end-lg">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted fs-12 uppercase fw-semibold">Consolidated Due Amount:</span>
                        <span class="fs-22 fw-bold text-primary">₹{{ number_format($billingData['remaining_due'] > 0 ? $billingData['remaining_due'] : $billingData['total_payable'], 2) }}</span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between fs-13 mb-1.5 text-muted">
                        <span>Assigned Classes Count:</span>
                        <strong class="text-dark">{{ $billingData['total_classes'] }} sessions ({{ $billingData['total_hours'] }} billable hours)</strong>
                    </div>

                    <div class="d-flex align-items-center justify-content-between fs-13 mb-1.5 text-muted">
                        <span>Payment Due Date:</span>
                        <strong class="text-danger fw-bold"><i class="ti ti-calendar me-1"></i>{{ $billingData['due_date_formatted'] }}</strong>
                    </div>

                    <div class="d-flex align-items-center justify-content-between fs-13 mb-1.5 text-muted">
                        <span>Invoice Reference Number:</span>
                        <strong class="text-dark">{{ $invoice->invoice_number ?? ('INV-' . date('Ym', strtotime($selectedMonth)) . '-' . str_pad($student->id, 4, '0', STR_PAD_LEFT)) }}</strong>
                    </div>

                    @if($invoice)
                        <div class="mt-2 pt-2 border-top d-flex flex-wrap gap-1.5 fs-11">
                            <span class="badge {{ $invoice->first_reminder_sent_at ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-muted border' }}">
                                1st (Last Day): {{ $invoice->first_reminder_sent_at ? $invoice->first_reminder_sent_at->format('d M') : 'Pending' }}
                            </span>
                            <span class="badge {{ $invoice->second_reminder_sent_at ? 'bg-warning-subtle text-warning border border-warning-subtle' : 'bg-light text-muted border' }}">
                                2nd (5th): {{ $invoice->second_reminder_sent_at ? $invoice->second_reminder_sent_at->format('d M') : 'Pending' }}
                            </span>
                            <span class="badge {{ $invoice->final_reminder_sent_at ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-muted border' }}">
                                Final (7th): {{ $invoice->final_reminder_sent_at ? $invoice->final_reminder_sent_at->format('d M') : 'Pending' }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Col 2: Branded Invoice Link & Razorpay Gateway -->
                <div class="col-lg-7">
                    @if($invoice && !empty($invoice->payment_url))
                        <!-- 1. Dedicated Branded Invoice Webpage Link -->
                        <div class="p-3 bg-white rounded-3 border border-success-subtle shadow-sm mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <span class="fs-13 fw-bold text-dark d-flex align-items-center gap-1.5">
                                    <i class="ti ti-shield-lock text-success fs-18"></i> Masked Secure Invoice Link (Send to Student / Parent):
                                </span>
                            </div>

                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control font-monospace text-dark fw-bold bg-light fs-13" id="invoice_page_link_input" value="{{ $invoice->public_url }}" readonly>
                                <button class="btn btn-success fw-semibold" type="button" onclick="copyInvoiceLink()" id="btn_copy_invoice_link">
                                    <i class="ti ti-copy me-1"></i> Copy Secure Link
                                </button>
                                <a href="{{ $invoice->public_url }}" target="_blank" class="btn btn-outline-success fw-semibold">
                                    <i class="ti ti-external-link me-1"></i> View Page
                                </a>
                            </div>
                            <small class="text-muted fs-11 d-flex align-items-center gap-1">
                                <i class="ti ti-shield-check text-success"></i> Stripe-style masked link (`/invoice/inv_sec_...`). Hides internal IDs and student counters.
                            </small>
                        </div>

                        <!-- 2. Underlying Razorpay Direct Link -->
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fs-12 fw-semibold text-muted d-flex align-items-center gap-1">
                                    <i class="ti ti-brand-stripe text-primary fs-16"></i> Razorpay Direct Gateway Link:
                                </span>
                            </div>

                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control font-monospace text-primary bg-white fs-12" id="razorpay_link_input" value="{{ $invoice->payment_url }}" readonly>
                                <button class="btn btn-outline-primary btn-sm" type="button" onclick="copyPaymentLink()" id="btn_copy_link">
                                    <i class="ti ti-copy me-1"></i> Copy RZP Link
                                </button>
                                <a href="{{ $invoice->payment_url }}" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="ti ti-external-link me-1"></i> Test RZP
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning d-flex align-items-center p-3 mb-3" role="alert">
                            <i class="ti ti-alert-circle fs-24 me-2.5 text-warning"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">No invoice or payment link generated yet for {{ $selectedMonth }}</h6>
                                <small class="text-muted">Click the button below to generate a consolidated invoice, branded page link, and Razorpay gateway link.</small>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons: Generate Link, Send Reminders, Send Confirmation, Mark Paid -->
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- Generate / Refresh Invoice Form -->
                        <form action="{{ route('admin.payments.generate_invoice', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="month" value="{{ $selectedMonth }}">
                            <button type="submit" class="btn btn-primary btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5">
                                <i class="ti ti-receipt-2 fs-18"></i>
                                {{ $invoice ? 'Refresh Invoice & Link' : 'Generate Invoice & Payment Link' }}
                            </button>
                        </form>

                        @if($invoice && $invoice->status === 'paid')
                            <!-- View Official Invoice -->
                            <a href="{{ route('admin.payments.invoice.view', ['id' => $student->id, 'month' => $selectedMonth]) }}" target="_blank" class="btn btn-outline-success btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="View official paid invoice">
                                <i class="ti ti-eye fs-18"></i> View Paid Invoice
                            </a>
                            <!-- Download / Print PDF -->
                            <a href="{{ route('admin.payments.invoice.download', ['id' => $student->id, 'month' => $selectedMonth]) }}" target="_blank" class="btn btn-success btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="Download official paid invoice PDF">
                                <i class="ti ti-download fs-18"></i> Download PDF
                            </a>
                            <!-- Send WhatsApp Payment Confirmation -->
                            <form action="{{ route('admin.payments.send_confirmation', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                <button type="submit" class="btn btn-outline-dark btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="Send official payment confirmation via MSG91 WhatsApp">
                                    <i class="ti ti-brand-whatsapp fs-18 text-success"></i> WhatsApp Confirmation
                                </button>
                            </form>
                        @elseif($invoice && !empty($invoice->payment_url))
                            <!-- View Invoice Link -->
                            <a href="{{ route('admin.payments.invoice.view', ['id' => $student->id, 'month' => $selectedMonth]) }}" target="_blank" class="btn btn-outline-secondary btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5">
                                <i class="ti ti-file-text fs-18"></i> View Invoice
                            </a>
                            <!-- Send 1st Reminder (Scheduled last day of previous month) -->
                            <form action="{{ route('admin.payments.send_first_reminder', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                <button type="submit" class="btn btn-info text-white btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="Dispatch 1st monthly payment reminder via MSG91 WhatsApp (Auto-scheduled on last day of previous month)">
                                    <i class="ti ti-bell-ringing fs-18"></i> Send 1st Reminder
                                </button>
                            </form>

                            <!-- Send 2nd Reminder (Scheduled 5th of month) -->
                            <form action="{{ route('admin.payments.send_second_reminder', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                <button type="submit" class="btn btn-warning text-dark btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="Dispatch 2nd monthly payment reminder via MSG91 WhatsApp (Auto-scheduled on 5th)">
                                    <i class="ti ti-alert-triangle fs-18"></i> Send 2nd Reminder
                                </button>
                            </form>

                            <!-- Send Final Reminder (Scheduled 7th of month) -->
                            <form action="{{ route('admin.payments.send_final_reminder', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                <button type="submit" class="btn btn-danger btn-md fw-bold shadow-sm d-inline-flex align-items-center gap-1.5" title="Dispatch Final monthly payment reminder via MSG91 WhatsApp (Auto-scheduled on 7th)">
                                    <i class="ti ti-urgent fs-18"></i> Send Final Reminder
                                </button>
                            </form>

                            <!-- Manual Mark as Paid (if offline) -->
                            <button type="button" class="btn btn-outline-dark btn-md fw-semibold d-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#markPaidModal">
                                <i class="ti ti-check fs-18"></i> Mark Paid (Offline)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STREAMLINED COURSE & HOURLY CALCULATION TABLE (LESS DATA FOR REFERENCE) -->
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
                            <th>Schedule & Hours</th>
                            <th class="text-center">Assigned Classes</th>
                            <th class="text-center">Billed Hours</th>
                            <th>Hourly Rate</th>
                            <th class="text-end pe-4">Subtotal Due (₹)</th>
                            <th class="text-center">Action</th>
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
                                        <span class="badge bg-purple-subtle text-purple border border-purple-subtle fs-11 fw-semibold">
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
                                <td>
                                    <div class="fw-semibold text-dark fs-12">
                                        <i class="ti ti-clock me-1 text-success"></i>
                                        {{ $c->formatted_schedule }}
                                    </div>
                                </td>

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

                                <!-- Action: Edit Rate & Joined Date -->
                                <td class="text-center">
                                    @if($c->is_rate_locked)
                                        <button type="button"
                                                class="btn btn-sm btn-light text-muted border"
                                                disabled
                                                title="Payment is already done for {{ $selectedMonth }}. Rate cannot be changed.">
                                            <i class="ti ti-lock me-1"></i> Rate Locked
                                        </button>
                                    @else
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-secondary btn-edit-rate"
                                                data-id="{{ $c->id }}"
                                                data-name="{{ $c->subjects }}"
                                                data-rate="{{ $c->hourly_fee }}"
                                                data-joined="{{ $c->joined_date ? $c->joined_date->format('Y-m-d') : '' }}"
                                                title="Edit Hourly Rate & Joined Date">
                                            <i class="ti ti-edit me-1"></i> Edit Rate
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    No tuition courses found for this student.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light border-top">
                        @if(!empty($billingData['previous_extra_hours']))
                            <tr class="bg-warning-subtle">
                                <td colspan="9" class="ps-4 py-2 fw-bold text-dark fs-13">
                                    <i class="ti ti-clock-plus text-warning me-1"></i> Previous Month Extra Hours (Carried Forward Separately)
                                </td>
                            </tr>
                            @foreach($billingData['previous_extra_hours'] as $ex)
                                <tr class="table-warning">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $ex['reference_month'] }} Extra Hours</div>
                                        <small class="text-muted">{{ $ex['subject_name'] }} ({{ $ex['course_type'] }})</small>
                                    </td>
                                    <td colspan="3">
                                        <span class="badge bg-warning text-dark">{{ $ex['reference_month'] }}</span>
                                        <small class="text-muted ms-1">Separate extra-hour charges from previous month</small>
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
                                    <td></td>
                                </tr>
                            @endforeach
                        @endif
                        <tr class="fw-bold">
                            <td colspan="4" class="ps-4 fs-14 text-dark">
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
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- TRANSACTION HISTORY LEDGER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="ti ti-history text-secondary"></i> Student Payment History
            </h5>
            <span class="badge bg-light text-muted border">
                {{ $student->tuitionPayments->count() }} Transaction(s)
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="fs-12 text-secondary uppercase">
                            <th class="ps-4">Date</th>
                            <th>Transaction ID</th>
                            <th>Month</th>
                            <th>Method</th>
                            <th>Amount (₹)</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th class="text-end pe-4" style="width: 170px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->tuitionPayments as $p)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $p->paid_date ? $p->paid_date->format('d M Y') : 'N/A' }}</td>
                                <td class="font-monospace text-primary fw-bold">{{ $p->transaction_id ?? '-' }}</td>
                                <td>{{ $p->payment_month }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $p->payment_method ?? 'Online' }}</span></td>
                                <td class="fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
                                <td>
                                    @if($p->payment_status === 'paid')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                    @elseif($p->payment_status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">{{ ucfirst($p->payment_status) }}</span>
                                    @endif
                                </td>
                                <td class="text-muted fs-12">{{ $p->notes ?? '-' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="{{ route('admin.payments.invoice.by_payment', $p->id) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary px-2 py-1 fs-11 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" 
                                           title="View Official Digital Invoice">
                                            <i class="ti ti-eye fs-13"></i> View
                                        </a>
                                        <a href="{{ route('admin.payments.invoice.by_payment.download', $p->id) }}" 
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
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No payment transactions recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Mark Invoice Paid Offline -->
@if($invoice)
<div class="modal fade" id="markPaidModal" tabindex="-1" aria-labelledby="markPaidModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="markPaidModalLabel">
                    <i class="ti ti-check me-2 fs-20 text-success"></i> Mark Invoice as Paid
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.payments.mark_invoice_paid', $invoice->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <p class="text-muted fs-13 mb-3">
                        Mark invoice <strong>#{{ $invoice->invoice_number }}</strong> of <strong>₹{{ number_format($invoice->total_amount, 2) }}</strong> as received via offline channels:
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-13 text-dark">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash" selected>Cash</option>
                            <option value="Direct Bank Transfer">Direct Bank Transfer</option>
                            <option value="UPI Direct">UPI Direct (GPay/PhonePe)</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-13 text-dark">Notes / Reference</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Received cash payment at office counter"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">
                        <i class="ti ti-check me-1"></i> Confirm Paid
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Modal: Edit Course Rate & Joined Date -->
<div class="modal fade" id="editRateModal" tabindex="-1" aria-labelledby="editRateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold text-white d-flex align-items-center" id="editRateModalLabel">
                    <i class="ti ti-adjustments me-2 fs-20 text-warning"></i> Set Course Hourly Rate & Joined Date
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="editRateForm">
                @csrf
                @method('PATCH')
                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-13 text-dark">Course / Subject</label>
                        <input type="text" class="form-control bg-light" id="rate_subject_name" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-13 text-dark">Hourly Tuition Rate (₹ / hr) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="hourly_fee" id="rate_hourly_fee" class="form-control fw-bold text-primary fs-16" placeholder="e.g. 1000.00" required>
                        <small class="text-muted fs-11">Classes assigned on or after joined date will be multiplied by this hourly rate.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-13 text-dark">Joined / Enrolled Date <span class="text-danger">*</span></label>
                        <input type="date" name="joined_date" id="rate_joined_date" class="form-control" required>
                        <small class="text-muted fs-11">Classes before this date are excluded from billing.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="ti ti-check me-1"></i> Save & Recalculate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Edit Rate & Joined Date click
    document.querySelectorAll('.btn-edit-rate').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.dataset.id;
            document.getElementById('editRateForm').action = '/admin/payments/subject/' + id + '/update-rate';
            document.getElementById('rate_subject_name').value = this.dataset.name;
            document.getElementById('rate_hourly_fee').value = parseFloat(this.dataset.rate || 0).toFixed(2);
            document.getElementById('rate_joined_date').value = this.dataset.joined || '';

            var modal = new bootstrap.Modal(document.getElementById('editRateModal'));
            modal.show();
        });
    });
});

function copyInvoiceLink() {
    var copyText = document.getElementById("invoice_page_link_input");
    if (!copyText) return;
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function() {
        var btn = document.getElementById("btn_copy_invoice_link");
        btn.innerHTML = '<i class="ti ti-check me-1"></i> Copied!';
        setTimeout(function() {
            btn.innerHTML = '<i class="ti ti-copy me-1"></i> Copy Invoice Link';
        }, 2000);
    });
}

function copyPaymentLink() {
    var copyText = document.getElementById("razorpay_link_input");
    if (!copyText) return;
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function() {
        var btn = document.getElementById("btn_copy_link");
        btn.innerHTML = '<i class="ti ti-check me-1"></i> Copied!';
        setTimeout(function() {
            btn.innerHTML = '<i class="ti ti-copy me-1"></i> Copy RZP Link';
        }, 2000);
    });
}
</script>
@endsection
