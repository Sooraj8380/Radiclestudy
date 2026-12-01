@if($courses->isEmpty())
    <div class="card border-0 shadow-sm py-5 text-center text-muted">
        <i class="ti ti-book-off fs-40 text-secondary mb-2 d-block"></i>
        <h6 class="fw-bold mb-1">No {{ ucfirst($tabName) }} courses found</h6>
        <p class="text-muted fs-12 mb-0">There are no courses matching this status for this student.</p>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($courses as $course)
            @php
                $isIndiv = $course->is_individual;
                $batch = $course->assigned_batch_model;
                $fac = $course->faculty;
                $facName = $fac && $fac->user ? $fac->user->name : ($fac ? $fac->faculty_code : 'Unassigned Tutor');
                $schedStr = !empty($course->formatted_schedule) && $course->formatted_schedule !== 'Schedule not set' 
                    ? $course->formatted_schedule 
                    : ($batch && !empty($batch->formatted_schedule) ? $batch->formatted_schedule : 'Schedule not set');
                $isPaidForMonth = $course->status_for_month === 'paid';
                $isPartial = $course->status_for_month === 'partial';
                $isUnpaid = $course->status_for_month === 'unpaid';
            @endphp

            <div class="card border shadow-sm rounded-3 overflow-hidden {{ $isPaidForMonth ? 'border-success-subtle bg-white' : ($isPartial ? 'border-warning-subtle bg-white' : 'border-danger-subtle bg-white') }}">
                <!-- Card Header -->
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <!-- Multi-select Checkbox -->
                        <div class="form-check m-0">
                            <input class="form-check-input course-checkbox" 
                                   type="checkbox" 
                                   id="chk_course_{{ $course->id }}"
                                   data-id="{{ $course->id }}"
                                   data-name="{{ $course->subjects }}"
                                   data-mode="{{ $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')) }}"
                                   data-rate="₹{{ number_format($course->hourly_fee, 2) }}/hr"
                                   data-due="{{ $course->balance_for_month }}"
                                   data-batch-id="{{ $batch?->id ?? '' }}"
                                   {{ $course->balance_for_month > 0 ? '' : '' }}>
                        </div>

                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="fw-bold text-dark mb-0 fs-16">{{ $course->subjects }}</h5>
                                
                                @if($isIndiv)
                                    <span class="badge bg-purple-subtle text-purple border border-purple-subtle fs-11 fw-bold">
                                        👤 1-on-1 Individual Tuition
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 fw-bold">
                                        👥 Batch Class: [{{ $batch?->batch_code }}] {{ $batch?->batch_name }}
                                    </span>
                                @endif

                                @if($course->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fs-11">
                                        Active
                                    </span>
                                @elseif($course->status === 'completed')
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fs-11">
                                        Completed
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-11">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Month Payment Status Badge on Header -->
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted fs-11">{{ $selectedMonth }}:</small>
                        @if($isPaidForMonth)
                            <span class="badge bg-success text-white px-2.5 py-1 fs-12 fw-bold">
                                <i class="ti ti-check me-1"></i> Paid in Full
                            </span>
                        @elseif($isPartial)
                            <span class="badge bg-warning text-dark px-2.5 py-1 fs-12 fw-bold">
                                <i class="ti ti-hourglass-low me-1"></i> Partial (Due: ₹{{ number_format($course->balance_for_month, 2) }})
                            </span>
                        @elseif($isUnpaid)
                            <span class="badge bg-danger text-white px-2.5 py-1 fs-12 fw-bold">
                                <i class="ti ti-alert-circle me-1"></i> Unpaid (Due: ₹{{ number_format($course->balance_for_month, 2) }})
                            </span>
                        @else
                            <span class="badge bg-secondary text-white px-2.5 py-1 fs-12">
                                No Dues
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Card Body: Basic Details & Payment Structure -->
                <div class="card-body p-4">
                    <div class="row g-4 align-items-center">
                        <!-- Col 1: Tutor, Academic Target, Mode -->
                        <div class="col-lg-4 col-md-6 border-end-lg">
                            <div class="fs-12 text-muted uppercase fw-semibold mb-1">Faculty & Target</div>
                            <div class="fw-bold text-dark fs-14">
                                <i class="ti ti-user-check me-1.5 text-primary"></i>{{ $facName }}
                            </div>
                            <div class="text-muted fs-12 mt-1">
                                <span class="badge bg-light text-dark border me-1">{{ $course->curriculum }}</span>
                                <span class="badge bg-light text-primary border">{{ $course->grade }}</span>
                            </div>
                            <div class="text-secondary fs-12 mt-1.5">
                                Joined Date: <strong>{{ $course->joined_date ? $course->joined_date->format('d M Y') : 'N/A' }}</strong>
                            </div>
                        </div>

                        <!-- Col 2: Schedule & Class Timings -->
                        <div class="col-lg-4 col-md-6 border-end-lg">
                            <div class="fs-12 text-muted uppercase fw-semibold mb-1">Schedule & Hours</div>
                            <div class="text-dark fs-13 fw-semibold">
                                <i class="ti ti-calendar-time me-1.5 text-success fs-16"></i>{{ $schedStr }}
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <span class="badge bg-light text-dark border fs-11">
                                    <i class="ti ti-clock me-1 text-primary"></i>{{ $course->calculated_weekly_hours }} hr(s) / week
                                </span>
                                <span class="badge bg-light text-dark border fs-11">
                                    ~{{ $course->calculated_monthly_hours }} hrs / month
                                </span>
                            </div>
                        </div>

                        <!-- Col 3: Payment Structure & Breakdown -->
                        <div class="col-lg-4 col-md-12">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-12 text-muted uppercase fw-semibold">Payment Structure</span>
                                    <span class="badge bg-white text-dark border fs-11 fw-bold">
                                        ₹{{ number_format($course->hourly_fee, 2) }} / hr
                                    </span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between fs-12 text-muted mb-1">
                                    <span>Expected Monthly Fee:</span>
                                    <span class="fw-bold text-dark fs-13">₹{{ number_format($course->calculated_monthly_fee, 2) }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between fs-12 text-muted mb-1">
                                    <span>Paid for {{ $selectedMonth }}:</span>
                                    <span class="fw-bold text-success fs-13">₹{{ number_format($course->paid_for_month, 2) }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between fs-12 pt-1 border-top mt-1">
                                    <span class="fw-bold text-dark">Remaining Due:</span>
                                    <span class="fw-bold {{ $course->balance_for_month > 0 ? 'text-danger' : 'text-muted' }} fs-14">
                                        ₹{{ number_format($course->balance_for_month, 2) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Footer with History and Separate Payment Actions -->
                <div class="card-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 text-muted fs-12">
                        <i class="ti ti-history text-secondary"></i>
                        <span>Lifetime Records: <strong>{{ $course->history_payments->count() }}</strong> payments (₹{{ number_format($course->history_payments->where('payment_status', 'paid')->sum('amount'), 2) }} paid)</span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <!-- View Payment History Button -->
                        <button type="button" 
                                class="btn btn-sm btn-outline-secondary fw-semibold d-inline-flex align-items-center gap-1 btn-view-course-history"
                                data-id="{{ $course->id }}"
                                data-name="{{ $course->subjects }}"
                                data-mode="{{ $isIndiv ? '1-on-1 Individual Tuition' : ('Batch: ' . ($batch?->batch_code ?? 'Class')) }}"
                                data-rate="₹{{ number_format($course->hourly_fee, 2) }}/hr">
                            <i class="ti ti-history fs-15 text-primary"></i> View Payment History
                        </button>

                        <!-- Pay Separately Button -->
                        <button type="button" 
                                class="btn btn-sm btn-success fw-bold d-inline-flex align-items-center gap-1 shadow-sm btn-pay-single-course"
                                data-id="{{ $course->id }}"
                                data-name="{{ $course->subjects }}"
                                data-mode="{{ $isIndiv ? '1-on-1 Individual Tuition' : ('Batch: ' . ($batch?->batch_code ?? 'Class')) }}"
                                data-rate="₹{{ number_format($course->hourly_fee, 2) }}/hr"
                                data-due="{{ $course->balance_for_month > 0 ? $course->balance_for_month : $course->calculated_monthly_fee }}"
                                data-batch-id="{{ $batch?->id ?? '' }}">
                            <i class="ti ti-credit-card fs-15"></i> Pay Separately
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
