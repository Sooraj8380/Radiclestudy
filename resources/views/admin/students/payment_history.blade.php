@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-receipt-2 me-2 text-primary"></i>Student Payment History
            </h4>
            <p class="text-muted fs-13 mb-0">Enrollment #<strong>{{ $student->enrollment_number }}</strong> — {{ $student->student_name }}</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-outline-secondary btn-md fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Back to Student Profile
            </a>
            <button type="button" class="btn btn-success btn-md fw-semibold" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
                <i class="ti ti-plus me-1"></i> Record New Payment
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

    <!-- Payment Stats Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white uppercase fw-bold">Total Amount Paid</div>
                        <h4 class="fw-bold text-white mb-0">₹{{ number_format($stats['total_amount'] ?? 0, 2) }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-currency-rupee fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white uppercase fw-bold">Paid Transactions</div>
                        <h4 class="fw-bold text-white mb-0">{{ $stats['paid_count'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle-check fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white uppercase fw-bold">Pending Payments</div>
                        <h4 class="fw-bold text-white mb-0">{{ $stats['pending_count'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-clock-hour-4 fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fs-12 text-white uppercase fw-bold">Overdue Payments</div>
                        <h4 class="fw-bold text-white mb-0">{{ $stats['overdue_count'] ?? 0 }}</h4>
                    </div>
                    <div class="avatar avatar-md bg-white-10 text-white rounded-circle d-flex align-items-center justify-content-center">
                        <i class="ti ti-alert-triangle fs-24"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="ti ti-receipt me-2 text-success"></i>Monthly Payment History Log ({{ $payments->count() }})
            </h6>
            <button type="button" class="btn btn-sm btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
                <i class="ti ti-plus me-1"></i> Record New Payment
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-13">
                <thead class="table-light">
                    <tr class="text-secondary fs-12 uppercase">
                        <th class="ps-3">Payment Month</th>
                        <th>Amount (₹)</th>
                        <th>Paid Date</th>
                        <th>Payment Method</th>
                        <th>Transaction / Ref ID</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold text-dark">{{ $payment->payment_month }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</span>
                            </td>
                            <td>
                                <span>{{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') : 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1">{{ $payment->payment_method ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="font-monospace text-muted fs-12">{{ $payment->transaction_id ?? 'N/A' }}</span>
                            </td>
                            <td>
                                @if($payment->payment_status === 'paid')
                                    <span class="badge bg-success text-white px-2 py-1 fs-11">Paid</span>
                                @elseif($payment->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark px-2 py-1 fs-11">Pending</span>
                                @else
                                    <span class="badge bg-danger text-white px-2 py-1 fs-11">Overdue</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <button type="button" class="btn btn-sm btn-outline-secondary me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editPaymentModal{{ $payment->id }}"
                                        title="Edit Payment Record">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#commonDeleteModal" 
                                        data-route="{{ route('admin.payments.destroy', $payment->id) }}" 
                                        data-item-name="Payment Record"
                                        data-title="Delete Payment"
                                        data-message="Are you sure you want to delete this payment record? This action cannot be undone."
                                        data-confirm-text="<i class='ti ti-trash me-1'></i> Yes, Delete"
                                        title="Delete Record">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal: Edit Payment -->
                        <div class="modal fade" id="editPaymentModal{{ $payment->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-primary text-white py-3">
                                        <h5 class="modal-title fw-bold text-white d-flex align-items-center">
                                            <i class="ti ti-edit me-2 fs-20"></i> Edit Payment Record #{{ $payment->id }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body p-4 text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold fs-13 text-dark">Student</label>
                                                <input type="text" class="form-control bg-light" value="{{ $student->enrollment_number }} — {{ $student->student_name }}" readonly>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Payment Month</label>
                                                    <input type="text" name="payment_month" class="form-control" value="{{ $payment->payment_month }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Amount (₹)</label>
                                                    <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ $payment->amount }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Paid Date</label>
                                                    <input type="date" name="paid_date" class="form-control" value="{{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('Y-m-d') : '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Payment Method</label>
                                                    <select name="payment_method" class="form-select" required>
                                                        <option value="Bank Transfer" {{ $payment->payment_method === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                                        <option value="UPI / GPay" {{ $payment->payment_method === 'UPI / GPay' ? 'selected' : '' }}>UPI / GPay / PhonePe</option>
                                                        <option value="Cash" {{ $payment->payment_method === 'Cash' ? 'selected' : '' }}>Cash</option>
                                                        <option value="Credit/Debit Card" {{ $payment->payment_method === 'Credit/Debit Card' ? 'selected' : '' }}>Credit/Debit Card</option>
                                                        <option value="Online Portal" {{ $payment->payment_method === 'Online Portal' ? 'selected' : '' }}>Online Portal</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Transaction / Reference ID</label>
                                                    <input type="text" name="transaction_id" class="form-control" value="{{ $payment->transaction_id }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Payment Status</label>
                                                    <select name="payment_status" class="form-select" required>
                                                        <option value="paid" {{ $payment->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                        <option value="pending" {{ $payment->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="overdue" {{ $payment->payment_status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-semibold fs-13 text-dark">Notes / Remarks</label>
                                                    <textarea name="notes" class="form-control" rows="2">{{ $payment->notes }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light px-4 py-3 border-top">
                                            <button type="button" class="btn btn-outline-secondary fw-semibold px-4" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary fw-bold px-4">Update Payment Record</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="ti ti-receipt-off fs-40 text-secondary mb-2 d-block"></i>
                                <p class="fw-medium mb-0">No monthly payment records logged for {{ $student->student_name }} yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
@endsection
