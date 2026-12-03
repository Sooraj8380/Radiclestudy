@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-alert-triangle text-danger fs-24"></i> Tuition Payment Notifications
            </h4>
            <p class="text-muted fs-13 mb-0">
                Listing enrolled students who have <strong>not paid tuition fees after the 7th Final Reminder</strong> was sent.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          
            <a href="{{ route('admin.payments.index') }}" class="btn btn-primary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-users-group me-1 fs-18"></i> Student Payments Desk
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Summary KPI Cards (Soft Light Pastel Palette with Dark Readable Text) -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Soft Pastel Rose -->
        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 rounded-3 border-0" style="background-color: #FEF2F2; border: 1px solid #FECACA !important;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-uppercase fw-bold d-block" style="color: #991B1B; letter-spacing: 0.5px;">
                            Overdue Defaulters
                        </span>
                        <h3 class="fw-bold mb-0 mt-1" style="color: #1F2937; font-size: 1.85rem;">{{ $defaulterCount }}</h3>
                        <small class="fw-semibold fs-11 mt-1 d-inline-flex align-items-center gap-1" style="color: #DC2626;">
                            <i class="ti ti-clock-exclamation fs-13"></i> Past 7th Final Reminder
                        </small>
                    </div>
                    <div class="avatar avatar-lg rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background-color: #FEE2E2; color: #DC2626;">
                        <i class="ti ti-user-x fs-26"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Soft Pastel Ice Blue -->
        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 rounded-3 border-0" style="background-color: #EFF6FF; border: 1px solid #BFDBFE !important;">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="fs-12 text-uppercase fw-bold d-block" style="color: #1E40AF; letter-spacing: 0.5px;">
                            Total Overdue Fee Balance
                        </span>
                        <h3 class="fw-bold mb-0 mt-1" style="color: #1F2937; font-size: 1.85rem;">₹{{ number_format($totalOverdueAmount, 2) }}</h3>
                        <small class="fw-semibold fs-11 mt-1 d-block" style="color: #2563EB;">Outstanding across listed students</small>
                    </div>
                    <div class="avatar avatar-lg rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background-color: #DBEAFE; color: #2563EB;">
                        <i class="ti ti-cash-banknote-off fs-26"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Soft Pastel Lavender -->
        <div class="col-xl-4 col-md-12">
            <div class="card shadow-sm h-100 rounded-3 border-0" style="background-color: #FAF5FF; border: 1px solid #E9D5FF !important; border-left: 4px solid #9333EA !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fs-12 text-uppercase fw-bold" style="color: #6B21A8; letter-spacing: 0.5px;">Billing Cycle & Reminder Rule</span>
                        <span class="badge fs-11 fw-semibold" style="background-color: #F3E8FF; color: #7E22CE; border: 1px solid #D8B4FE;">Enforced</span>
                    </div>
                    <p class="fs-12 mb-0 mt-1" style="color: #475569; line-height: 1.5;">
                        Advance invoices generate and send <strong>1st reminder on the last day of the month</strong> (due <strong>1st</strong>). Follow-ups run on the <strong>5th</strong> (2nd) and <strong>7th</strong> (Final). Unpaid accounts after the 7th appear here.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.notifications.payment') }}" method="GET" class="row g-2 align-items-center justify-content-between">
                <div class="col-md-5 d-flex align-items-center gap-2">
                    <label class="form-label mb-0 fs-13 fw-semibold text-nowrap"><i class="ti ti-calendar me-1"></i>Billing Month:</label>
                    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>All Overdue Months</option>
                        @foreach ($availableMonths as $m)
                            <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5 d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm w-100">
                        <input type="text" name="search" class="form-control" placeholder="Search student name, code, phone, invoice..." value="{{ $search ?? '' }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="ti ti-search"></i></button>
                        @if (!empty($search))
                            <a href="{{ route('admin.notifications.payment', ['month' => $selectedMonth]) }}" class="btn btn-outline-danger" title="Clear Search"><i class="ti ti-x"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">#</th>
                            <th style="min-width: 220px;">Student & Code</th>
                            <th style="min-width: 180px;">Contact Info</th>
                            <th style="min-width: 170px;">Billing Month & Invoice</th>
                            <th style="min-width: 210px;">Fee & Balance Due</th>
                            <th style="min-width: 200px;">Final Reminder Status</th>
                            <th class="text-end pe-3" style="min-width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $index => $invoice)
                            @php
                                $student = $invoice->studentDetail;
                                $reminderDate = $invoice->final_reminder_sent_at ? \Carbon\Carbon::parse($invoice->final_reminder_sent_at) : null;
                                $now = \Carbon\Carbon::now('Asia/Kolkata');

                                // Calculate days elapsed since Final reminder
                                $daysSinceReminder = $reminderDate ? (int) $reminderDate->diffInDays($now) : null;

                                $cleanPhone = preg_replace('/[^0-9]/', '', $student?->phone_number ?? '');
                                $waUrl = !empty($cleanPhone) ? 'https://wa.me/' . $cleanPhone . '?text=' . urlencode("Dear Parent/Student, this is an urgent reminder regarding {$student?->student_name}'s pending tuition fee of ₹" . number_format($invoice->balance_amount, 2) . " for " . $invoice->billing_month . ". Kindly complete payment using link: " . ($invoice->public_url ?: $invoice->payment_url)) : '#';
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fs-13">
                                    {{ $invoices->firstItem() + $index }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($student?->student_name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            @if ($student)
                                                <a href="{{ route('admin.payments.student', $student->id) }}" class="fw-bold text-dark text-decoration-none d-block hover-danger">
                                                    {{ $student->student_name }}
                                                </a>
                                                <span class="badge bg-light text-secondary border fs-11">
                                                    {{ $student->student_code ?? 'STU-' . str_pad($student->id, 4, '0', STR_PAD_LEFT) }}
                                                </span>
                                            @else
                                                <span class="fw-bold text-muted">Unknown Student</span>
                                            @endif
                                            <span class="badge bg-danger-subtle text-danger border border-danger ms-1 fs-11">
                                                {{ ucfirst($invoice->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-13">
                                        @if ($student?->phone_number)
                                            <div class="d-flex align-items-center gap-1 text-dark fw-semibold">
                                                <i class="ti ti-brand-whatsapp text-success fs-14"></i>
                                                <span>{{ $student->phone_number }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">No phone registered</span>
                                        @endif
                                        @if ($student?->email)
                                            <div class="text-muted fs-11 text-truncate" style="max-width: 170px;" title="{{ $student->email }}">
                                                <i class="ti ti-mail fs-11 me-1"></i>{{ $student->email }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-13">
                                        <div class="fw-bold text-dark">{{ $invoice->billing_month }}</div>
                                        <span class="text-muted fs-11 font-monospace">{{ $invoice->invoice_number }}</span>
                                        @if ($invoice->due_date)
                                            <small class="d-block text-muted fs-10 mt-0">
                                                Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-13">
                                        <div class="d-flex align-items-center justify-content-between mb-1" style="max-width: 180px;">
                                            <span class="text-muted fs-11">Total:</span>
                                            <span class="fw-semibold">₹{{ number_format($invoice->total_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-1" style="max-width: 180px;">
                                            <span class="text-muted fs-11">Paid:</span>
                                            <span class="text-success fw-semibold">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-1 border-top" style="max-width: 180px;">
                                            <span class="text-danger fw-bold fs-12">Balance Due:</span>
                                            <span class="badge bg-danger fs-12 fw-bold px-2 py-1">
                                                ₹{{ number_format($invoice->balance_amount, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($reminderDate)
                                        <div class="fs-12">
                                            <span class="badge bg-danger text-white py-1 px-2 d-inline-flex align-items-center gap-1">
                                                <i class="ti ti-bell-ringing fs-12"></i> Final Reminder Sent
                                            </span>
                                            <div class="fw-semibold text-dark mt-1 fs-11">
                                                {{ $reminderDate->format('d M Y, h:i A') }}
                                            </div>
                                            <span class="badge bg-warning-subtle text-dark border border-warning fs-10 mt-1">
                                                {{ $daysSinceReminder }} day(s) past final notice
                                            </span>
                                        </div>
                                    @else
                                        <div class="fs-12">
                                            <span class="badge bg-danger-subtle text-danger border border-danger py-1 px-2">
                                                <i class="ti ti-clock-exclamation me-1"></i> Auto-flagged (Past Day 12)
                                            </span>
                                            <small class="text-muted d-block fs-10 mt-1">Final reminder deadline exceeded with unpaid balance</small>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-flex align-items-center justify-content-end gap-1 flex-wrap">
                                        @if (!empty($cleanPhone))
                                            <a href="{{ $waUrl }}" target="_blank" class="btn btn-sm btn-icon btn-outline-success" title="WhatsApp Final Reminder Notice">
                                                <i class="ti ti-brand-whatsapp fs-16"></i>
                                            </a>
                                        @endif

                                        @if (!empty($invoice->payment_url) || !empty($invoice->public_url))
                                            <button type="button" 
                                                    class="btn btn-sm btn-icon btn-outline-secondary" 
                                                    title="Copy Payment Link"
                                                    onclick="navigator.clipboard.writeText('{{ $invoice->public_url ?: $invoice->payment_url }}'); alert('Payment link copied to clipboard!');">
                                                <i class="ti ti-copy fs-15"></i>
                                            </button>
                                        @endif

                                        <!-- Resend WhatsApp button with confirm modal -->
                                        <form action="{{ route('admin.notifications.payment.resend_reminder', $invoice->id) }}" method="POST" class="d-inline" data-confirm="Dispatch final WhatsApp reminder notice to {{ $student?->student_name }}?" data-confirm-title="Resend Payment Reminder" data-confirm-btn='<i class="ti ti-send me-1"></i> Resend' data-confirm-btn-class="btn-danger">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" title="Trigger WhatsApp Notice">
                                                <i class="ti ti-send fs-13"></i>
                                                <span>Resend</span>
                                            </button>
                                        </form>

                                        @if ($student)
                                            <a href="{{ route('admin.payments.student', $student->id) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center" title="Open Student Billing Profile">
                                                <i class="ti ti-external-link fs-14"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="ti ti-circle-check fs-48 text-success d-block mb-2"></i>
                                        <h6 class="fw-bold text-dark">No Payment Defaulters Found</h6>
                                        <p class="text-muted fs-13 mb-3">
                                            All students are either up to date with their tuition fees, or have not passed the 7th Final Reminder deadline.
                                        </p>
                                        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-primary">
                                            Go to Student Payments Desk
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($invoices->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="fs-13 text-muted">
                        Showing {{ $invoices->firstItem() }} to {{ $invoices->lastItem() }} of {{ $invoices->total() }} entries
                    </div>
                    <div>
                        {{ $invoices->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

