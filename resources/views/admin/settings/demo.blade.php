@extends('admin.layout')

@section('content')
<div class="content p-3 p-md-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            
            <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-calendar-time text-primary fs-24"></i>
                <span>Demo Class Booking & Time Picker Settings</span>
            </h4>
            <p class="text-muted fs-13 mb-0">Control the dynamic date horizon, slot durations, and operating hours uniformly for all student self-booking links.</p>
        </div>
       <!--  -->
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 12px;">
            <i class="ti ti-circle-check fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 12px;">
            <i class="ti ti-alert-triangle fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 12px;">
            <div class="fw-bold mb-1 fs-13"><i class="ti ti-alert-circle me-1"></i> Please fix the following errors:</div>
            <ul class="mb-0 fs-12 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Settings Form Column -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-15 d-flex align-items-center gap-2">
                        <i class="ti ti-adjustments-horizontal text-primary"></i>
                        <span>Dynamic Date & Time Picker Configuration</span>
                    </h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 fs-11 fw-semibold">
                        Global Setting (All Students)
                    </span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.settings.demo.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- 1. Dynamic Date Picker Days Horizon -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark fs-13 mb-1" for="demo_booking_days_ahead">
                                Demo Date Picker Horizon (Number of Days) <span class="text-danger">*</span>
                            </label>
                            <p class="text-muted fs-12 mb-2">
                                Controls how many upcoming days from today are active on the student's booking calendar. For example, if you set <strong>10</strong>, the calendar will activate today and the coming 10 days uniformly for every student who opens the self-booking link.
                            </p>
                            <div class="input-group" style="max-width: 280px;">
                                <span class="input-group-text bg-light text-primary"><i class="ti ti-calendar-event fs-16"></i></span>
                                <input type="number" 
                                       name="demo_booking_days_ahead" 
                                       id="demo_booking_days_ahead" 
                                       class="form-control fw-bold fs-15" 
                                       value="{{ old('demo_booking_days_ahead', $daysAhead) }}" 
                                       min="1" 
                                       max="60" 
                                       required>
                                <span class="input-group-text bg-light fw-medium">Days</span>
                            </div>
                            <small class="text-muted fs-11 mt-2 d-block">
                                <i class="ti ti-info-circle me-1"></i> Today is <strong>{{ \Carbon\Carbon::today()->format('d M Y') }}</strong>. With <strong><span id="previewDaysCount">{{ $daysAhead }}</span> days</strong>, students will see dates from <strong>{{ \Carbon\Carbon::today()->format('d M') }}</strong> to <strong>{{ \Carbon\Carbon::today()->addDays($daysAhead)->format('d M Y') }}</strong>.
                            </small>
                        </div>

                        <!-- 2. Daily Booking Operating Hours -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label fw-bold text-dark fs-13 mb-1" for="demo_booking_start_time">
                                    Operating Window Start Time <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i class="ti ti-clock fs-16"></i></span>
                                    <input type="time" 
                                           name="demo_booking_start_time" 
                                           id="demo_booking_start_time" 
                                           class="form-control fw-bold fs-14" 
                                           value="{{ old('demo_booking_start_time', $startTime) }}" 
                                           required>
                                </div>
                                <small class="text-muted fs-11 mt-1 d-block">
                                    Earliest time slots available for self-booking (e.g. 07:00).
                                </small>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold text-dark fs-13 mb-1" for="demo_booking_end_time">
                                    Operating Window End Time <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i class="ti ti-clock-check fs-16"></i></span>
                                    <input type="time" 
                                           name="demo_booking_end_time" 
                                           id="demo_booking_end_time" 
                                           class="form-control fw-bold fs-14" 
                                           value="{{ old('demo_booking_end_time', $endTime) }}" 
                                           required>
                                </div>
                                <small class="text-muted fs-11 mt-1 d-block">
                                    Latest time slots available for self-booking (e.g. 22:30).
                                </small>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1.5 fw-semibold px-4 py-2">
                                <i class="ti ti-device-floppy fs-18"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column: Information & Preview Card -->
        <div class="col-lg-5">
            <!-- How It Works Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="fw-bold text-dark mb-0 fs-14 d-flex align-items-center gap-2">
                        <i class="ti ti-info-circle text-primary fs-18"></i>
                        <span>How Uniform Dynamic Slots Work</span>
                    </h6>
                </div>
                <div class="card-body p-4 fs-13 text-secondary">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-12" style="width: 28px; height: 28px;">1</div>
                        <div>
                            <strong class="text-dark d-block">Admin Sets Horizon</strong>
                            Whenever you change the day count here (e.g., from 5 to 10), all self-booking links automatically adapt immediately.
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-12" style="width: 28px; height: 28px;">2</div>
                        <div>
                            <strong class="text-dark d-block">Student Opens Calendar</strong>
                            Student sees only the active coming days starting today. Past dates and dates beyond the horizon are disabled.
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-12" style="width: 28px; height: 28px;">3</div>
                        <div>
                            <strong class="text-dark d-block">Non-Committed Staff Slots</strong>
                            When the student clicks a date, the system checks all tutors for the student's curriculum, grade, and subject, and shows only time slots where at least one tutor is free (e.g., <em>2:00 PM (4 available)</em>).
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0 fw-bold fs-12" style="width: 28px; height: 28px;">4</div>
                        <div>
                            <strong class="text-dark d-block">One-Click Booking Confirmation</strong>
                            Student clicks a slot, reviews details in a confirmation popup, and confirms. The demo class is booked in the database and linked to the enquiry.
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const daysInput = document.getElementById('demo_booking_days_ahead');
    const previewDays = document.getElementById('previewDaysCount');
    if (daysInput && previewDays) {
        daysInput.addEventListener('input', function() {
            previewDays.textContent = this.value || '0';
        });
    }
});
</script>
@endsection

