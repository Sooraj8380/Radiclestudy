@extends('user.layout')

@section('content')

<style>
/* Demo Booking Styles (Light Mode) */
.demo-booking-section {
    padding: 60px 0 100px;
    background: #f8fafc;
    min-height: 80vh;
}
.demo-booking-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 20px;
}
.demo-booking-card {
    background: #ffffff;
    color: #1e293b;
    border-radius: 24px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    box-shadow: 0 12px 36px rgba(15, 23, 42, 0.08);
    display: grid;
    grid-template-columns: 380px 1fr;
    min-height: 560px;
}
@media (max-width: 900px) {
    .demo-booking-card {
        grid-template-columns: 1fr;
    }
}

/* Left Column: Info */
.demo-info-pane {
    padding: 40px 32px;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.demo-info-header h2 {
    font-size: 26px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 8px;
    font-family: var(--font-title, 'Plus Jakarta Sans', sans-serif);
}
.demo-badge-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.demo-curriculum-badge {
    background: #eef8f2;
    color: #0B5D36;
    border: 1px solid #bbf7d0;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.demo-subject-badge {
    background: #0B5D36;
    color: #ffffff;
    border: 1px solid #0B5D36;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.demo-duration-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #ffffff;
    color: #334155;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 24px;
}
.demo-duration-pill svg {
    width: 16px;
    height: 16px;
    stroke: #0B5D36;
}
.demo-desc-text {
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 24px;
}
.demo-desc-text p {
    margin-bottom: 12px;
}
.demo-subject-selector {
    margin-top: 10px;
    margin-bottom: 24px;
}
.demo-subject-selector label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.demo-subject-pill-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.demo-subject-pill {
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    border: 1.5px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}
.demo-subject-pill:hover,
.demo-subject-pill.active {
    background: #0B5D36;
    border-color: #0B5D36;
    color: #ffffff;
}

.demo-student-meta-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px;
    font-size: 12px;
    color: #64748b;
}
.demo-student-meta-box div {
    margin-bottom: 4px;
}
.demo-student-meta-box strong {
    color: #0f172a;
}

/* Right Column: Calendar & Slots Pane */
.demo-selection-pane {
    padding: 36px 40px;
    display: flex;
    flex-direction: column;
    background: #ffffff;
}
@media (max-width: 600px) {
    .demo-selection-pane {
        padding: 24px 18px;
    }
    .demo-info-pane {
        padding: 28px 20px;
    }
}

/* Calendar Header */
.cal-nav-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
}
.cal-today-btn {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    padding: 7px 18px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.cal-today-btn:hover {
    background: #f1f5f9;
    border-color: #0B5D36;
    color: #0B5D36;
}
.cal-month-title {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    font-family: var(--font-title, sans-serif);
    letter-spacing: -0.3px;
}
.cal-nav-arrows {
    display: flex;
    gap: 8px;
}
.cal-arrow-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    color: #334155;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    transition: all 0.15s ease;
}
.cal-arrow-btn:hover:not(:disabled) {
    background: #f1f5f9;
    border-color: #0B5D36;
    color: #0B5D36;
}
.cal-arrow-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

/* Calendar Grid */
.cal-grid-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-size: 13px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.cal-grid-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 12px 6px;
}
.cal-day-cell {
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 600;
    color: #94a3b8;
    border-radius: 50%;
    cursor: default;
    user-select: none;
    position: relative;
    max-width: 52px;
    max-height: 52px;
    width: 100%;
    margin: 0 auto;
    transition: all 0.2s ease;
}
/* Selectable Days within dynamic horizon */
.cal-day-cell.active-horizon {
    color: #0f172a;
    font-weight: 700;
    font-size: 17px;
    cursor: pointer;
    border: 2px solid #e2e8f0;
    background: #ffffff;
}
.cal-day-cell.active-horizon:hover {
    background: #f0fdf4;
    border-color: #0B5D36;
    color: #0B5D36;
    transform: scale(1.08);
}
.cal-day-cell.selected {
    background: #0B5D36 !important;
    color: #ffffff !important;
    border-color: #0B5D36 !important;
    box-shadow: 0 4px 14px rgba(11, 93, 54, 0.35);
    transform: scale(1.1);
}
.cal-day-cell.is-today::after {
    content: '';
    position: absolute;
    bottom: 6px;
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #0B5D36;
}
.cal-day-cell.selected.is-today::after {
    background: #ffffff;
}
.cal-day-cell.disabled {
    opacity: 0.35;
    cursor: not-allowed;
    color: #cbd5e1;
}

/* Time Slot Selection View (Image 2) */
.demo-slots-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e2e8f0;
}
.demo-slots-date-title {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}
.demo-back-to-cal-btn {
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    color: #475569;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.15s ease;
}
.demo-back-to-cal-btn:hover {
    color: #0B5D36;
    background: #f0fdf4;
    border-color: #0B5D36;
}

.slots-pill-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    max-height: 440px;
    overflow-y: auto;
    padding: 4px 6px 12px 2px;
}
@media (min-width: 1200px) {
    .slots-pill-container {
        grid-template-columns: repeat(4, 1fr);
    }
}
@media (max-width: 820px) {
    .slots-pill-container {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 440px) {
    .slots-pill-container {
        grid-template-columns: 1fr;
    }
}
.slots-pill-container::-webkit-scrollbar {
    width: 6px;
}
.slots-pill-container::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

/* Pill Button (Grid layout - 3 or 4 in a row) */
.slot-pill-btn {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 20px;
    padding: 12px 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    color: #0f172a;
    width: 100%;
    min-height: 62px;
    text-align: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.slot-pill-btn:hover {
    background: #f0fdf4;
    border-color: #0B5D36;
    color: #0B5D36;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(11, 93, 54, 0.15);
}
.slot-pill-btn:hover .slot-pill-time {
    color: #0B5D36;
}
.slot-pill-btn:hover .slot-pill-avail {
    color: #15803d;
}
.slot-pill-btn.active {
    background: #0B5D36;
    border-color: #0B5D36;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(11, 93, 54, 0.35);
}
.slot-pill-btn.active .slot-pill-time,
.slot-pill-btn.active .slot-pill-avail {
    color: #ffffff;
}
.slot-pill-time {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 3px;
    color: #0f172a;
    white-space: nowrap;
}
.slot-pill-avail {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    white-space: nowrap;
}

/* Loading & Empty States */
.slot-loading-state,
.slot-empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px 20px;
    color: #64748b;
}
.slot-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid #e2e8f0;
    border-top-color: #0B5D36;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 16px;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Confirmation Modal */
.demo-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    padding: 20px;
}
.demo-modal-overlay.show {
    display: flex;
}
.demo-modal-card {
    background: #ffffff;
    color: #1e293b;
    border-radius: 20px;
    max-width: 480px;
    width: 100%;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalPop 0.25s ease-out;
}
@keyframes modalPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.demo-modal-header {
    background: #f8fafc;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.demo-modal-header h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
}
.demo-modal-close-btn {
    background: none;
    border: none;
    font-size: 20px;
    color: #94a3b8;
    cursor: pointer;
    line-height: 1;
}
.demo-modal-body {
    padding: 24px;
}
.demo-summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px dashed #e2e8f0;
    font-size: 13px;
}
.demo-summary-row:last-child {
    border-bottom: none;
}
.demo-summary-row .label {
    color: #64748b;
    font-weight: 500;
}
.demo-summary-row .val {
    font-weight: 700;
    color: #0f172a;
    text-align: right;
}
.demo-modal-footer {
    padding: 16px 24px 24px;
    display: flex;
    gap: 12px;
}
.btn-confirm-booking {
    background: #0B5D36;
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 700;
    flex: 1;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-confirm-booking:hover {
    background: #08492a;
}
.btn-cancel-modal {
    background: #f1f5f9;
    color: #475569;
    border: none;
    border-radius: 12px;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}
.demo-btn-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: #ffffff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    display: inline-block;
    vertical-align: middle;
    margin-right: 8px;
}

/* Success View */
.demo-success-card {
    background: #ffffff;
    color: #0f172a;
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    max-width: 540px;
    margin: 0 auto;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}
.demo-success-icon {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: #dcfce7;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 20px;
}
.demo-success-card h3 {
    font-size: 24px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 8px;
}
</style>

<!-- HERO BANNER SECTION (Matching http://127.0.0.1:8000/contact Reference Image 3) -->
<section class="contact-hero-banner">
    <div class="contact-banner-container">
        <div class="contact-hero-main-row">

            <!-- Left Column: Content -->
            <div class="contact-hero-content">

                <!-- Badge Pill -->
                <div class="contact-hero-badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-9l6 4.5-6 4.5z" fill="#0B5D36"/>
                    </svg>
                    <span>{{ $existingDemo ? 'DEMO CLASS ALREADY REGISTERED' : 'SCHEDULE FREE DEMO CLASS' }}</span>
                </div>

                <!-- Main Title -->
                <h1 class="contact-hero-title">
                    @if($existingDemo)
                        Demo Class<br>
                        <span class="highlight-green">Already Registered</span><br>
                        for {{ $enquiry->student_name }}
                    @else
                        Let’s Build Your Child’s<br>
                        <span class="highlight-green">Academic Success</span><br>
                        Together
                    @endif
                </h1>

                <!-- Subheading Description -->
                <p class="contact-hero-desc">
                    @if($existingDemo)
                        A free one-on-one demo class has already been registered for <strong>{{ \Carbon\Carbon::parse($existingDemo->demo_date)->format('l, d F Y') }}</strong> at <strong>{{ $existingDemo->time_slot }}</strong>. This booking link is now closed.
                    @else
                        Welcome, <strong>{{ $enquiry->student_name }}</strong>! Choose your preferred date and time slot for your free one-on-one demo class with our verified tutors.
                    @endif
                </p>

                <!-- Action Buttons Row -->
                <div class="contact-hero-actions">
                    @if($existingDemo)
                        <a href="#demoBookingContainer" class="btn-contact-demo">VIEW REGISTERED DETAILS</a>
                    @else
                        <a href="#demoBookingContainer" class="btn-contact-demo">SELECT TIME SLOT</a>
                    @endif
                    <a href="tel:+919946212346" class="btn-contact-call">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 16.92V19.92C22.0011 20.1986 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2137 21.3521 21.4019C21.1468 21.5902 20.9046 21.7336 20.6407 21.8228C20.3769 21.912 20.0974 21.9452 19.82 21.92C16.7428 21.5857 13.787 20.5342 11.19 18.85C8.77382 17.3148 6.72533 15.2663 5.19 12.85C3.49997 10.2412 2.44824 7.27103 2.12 4.18C2.0945 3.90356 2.12741 3.6248 2.21649 3.36171C2.30558 3.09862 2.4489 2.85686 2.63683 2.65217C2.82476 2.44748 3.05322 2.28424 3.30727 2.17262C3.56132 2.061 3.8354 2.00346 4.11 2H7.11C7.5953 1.99524 8.06579 2.1671 8.43376 2.48363C8.80173 2.80016 9.04207 3.23954 9.11 3.72C9.23662 4.68007 9.47144 5.62273 9.81 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.6509C9.81415 8.02488 9.62886 8.36812 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9586 21.2094 15.2032 21.5265 15.5764C21.8437 15.9496 22.0122 16.4233 22 16.92Z" stroke="#0B5D36" stroke-width="1.5"/>
                        </svg>
                        <span>NEED HELP? CALL US</span>
                    </a>
                </div>

            </div>

            <!-- Right Column: Visual Image -->
            <div class="contact-hero-visual">
                <div class="igcse-img-wrapper">
                    <img src="{{asset('user_assets/img/contact-banner.png')}}" alt="Contact Radicle Study" class="igcse-banner-img">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- MAIN TIME SELECTION & CALENDAR SECTION (Matching Reference Images 1 & 2) -->
<section class="demo-booking-section" id="demoBookingContainer">
    <div class="demo-booking-container">

        @if($existingDemo)
            @php
                $demoCarbon = \Carbon\Carbon::parse($existingDemo->demo_date);
                $regDay = $demoCarbon->format('l');
                $regDate = $demoCarbon->format('d F Y');
            @endphp

            <div class="demo-already-registered-card" style="background: #ffffff; border-radius: 24px; border: 1.5px solid #86efac; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); padding: 48px 36px; max-width: 680px; margin: 0 auto; text-align: center;">
                
                <!-- Green Checkmark Icon -->
                <div style="width: 76px; height: 76px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 24px rgba(22, 163, 74, 0.18);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>

                <!-- Pill Status -->
                <span style="background: #f0fdf4; color: #15803d; font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.8px; border: 1.5px solid #bbf7d0; display: inline-block; margin-bottom: 14px;">
                    Booking Confirmed &bull; Link No Longer Valid
                </span>

                <!-- Main Title -->
                <h2 style="font-size: 26px; font-weight: 800; color: #0f172a; margin: 0 0 10px; font-family: var(--font-title, 'Plus Jakarta Sans', sans-serif);">
                    Already Registered for this Date & Day
                </h2>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6; max-width: 520px; margin: 0 auto 28px;">
                    This demo booking link has already been used and is no longer valid. Your 30-min demo class has already been successfully registered for the date and day below:
                </p>

                <!-- Summary Details Box -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 24px; text-align: left; margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Student Name:</span>
                        <span style="font-size: 14px; color: #0f172a; font-weight: 800;">{{ $enquiry->student_name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Subject:</span>
                        <span style="font-size: 14px; color: #0B5D36; font-weight: 800;">{{ $existingDemo->subject }} ({{ $existingDemo->grade ?? $enquiry->grade }})</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Registered Day:</span>
                        <span style="font-size: 14px; font-weight: 800; color: #0284c7; background: #e0f2fe; padding: 3px 12px; border-radius: 8px;">
                            {{ $regDay }}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Registered Date:</span>
                        <span style="font-size: 14px; color: #0f172a; font-weight: 800;">{{ $regDate }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Confirmed Time Slot:</span>
                        <span style="font-size: 14px; color: #0B5D36; font-weight: 800;">{{ $existingDemo->time_slot }}</span>
                    </div>
                    @if($existingDemo->faculty?->user?->name)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Assigned Tutor:</span>
                        <span style="font-size: 14px; color: #0f172a; font-weight: 700;">{{ $existingDemo->faculty->user->name }}</span>
                    </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600;">Booking Status:</span>
                        <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 800; padding: 3px 12px; border-radius: 12px; border: 1px solid #bbf7d0;">
                            Confirmed &bull; Scheduled
                        </span>
                    </div>
                </div>

                <!-- WhatsApp Alert Message -->
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 14px 18px; text-align: left; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 26px; height: 26px; border-radius: 50%; background: #16a34a; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </div>
                    <div style="font-size: 13px; color: #166534; line-height: 1.5;">
                        <strong>Confirmation already sent!</strong> The booking confirmation was sent to your registered WhatsApp number ({{ $enquiry->whatsapp_number ?? '' }}). Your class meeting link will be shared 3 hours before the scheduled time automatically.
                    </div>
                </div>

                <!-- Footer / Contact Information -->
                <div style="font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                    Need to reschedule or have any questions? Please contact our academic coordinator via WhatsApp or call 
                    <a href="tel:+919946212346" style="color: #0B5D36; font-weight: 700; text-decoration: underline;">+91 99462 12346</a>.
                </div>

            </div>
        @else
        <!-- Booking Interface Card -->
        <div class="demo-booking-card" id="demoBookingCard">

            <!-- LEFT PANE: Information & Subject Selection -->
            <div class="demo-info-pane">
                <div class="demo-info-header">
                    <h2>{{ $enquiry->student_name }}</h2>
                    <div class="demo-badge-row">
                        <span class="demo-curriculum-badge">{{ $enquiry->curriculum }}</span>
                        <span class="demo-curriculum-badge">{{ $enquiry->grade }}</span>
                        <span class="demo-subject-badge">{{ $selectedSubject }}</span>
                    </div>

                    <div class="demo-duration-pill">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>{{ $slotDuration }} minutes</span>
                    </div>

                    <div class="demo-desc-text">
                        <p>Thank you for registering your child for our demo class in <strong>{{ $selectedSubject }}</strong>!</p>
                        <p>Regular Class Time: Choose a demo time that works best for your preferred regular class schedule (helps with teacher availability).</p>
                        <p>Demo duration is {{ $slotDuration }} minutes.</p>
                    </div>
                </div>

                <div class="demo-student-meta-box">
                    <div><strong>Subject:</strong> {{ $selectedSubject }}</div>
                    <div><strong>Curriculum:</strong> {{ $enquiry->curriculum }} ({{ $enquiry->grade }})</div>
                    <div><strong>WhatsApp:</strong> {{ $enquiry->whatsapp_number ?? '-' }}</div>
                    <div><strong>Active Horizon:</strong> Today + {{ $daysAhead }} Days</div>
                </div>
            </div>

            <!-- RIGHT PANE: Calendar & Available Slots -->
            <div class="demo-selection-pane" id="demoSelectionPane">
                
                <!-- VIEW A: CALENDAR (Reference Image 1) -->
                <div id="calendarView">
                    <div class="cal-nav-header">
                        <button type="button" class="cal-today-btn" id="calTodayBtn">Today</button>
                        <div class="cal-month-title" id="calMonthTitle">November 2026</div>
                        <div class="cal-nav-arrows">
                            <button type="button" class="cal-arrow-btn" id="calPrevBtn" title="Previous Month">&lt;</button>
                            <button type="button" class="cal-arrow-btn" id="calNextBtn" title="Next Month">&gt;</button>
                        </div>
                    </div>

                    <!-- Weekdays Row -->
                    <div class="cal-grid-weekdays">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>

                    <!-- Days Grid -->
                    <div class="cal-grid-days" id="calGridDays">
                        <!-- Populated dynamically by JavaScript -->
                    </div>

                    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #64748b; flex-wrap: wrap; gap: 8px;">
                        <span style="display: inline-flex; align-items: center; gap: 6px;">
                            <span style="display:inline-block; width:10px; height:10px; background:#0B5D36; border-radius:50%;"></span>
                            <span>Bookable Dates</span>
                        </span>
                        <span>Availability: <strong style="color: #0f172a;">Next {{ $daysAhead }} Days</strong></span>
                    </div>
                </div>

                <!-- VIEW B: AVAILABLE TIME SLOTS (Reference Image 2) -->
                <div id="slotsView" style="display: none;">
                    <div class="demo-slots-header">
                        <h3 class="demo-slots-date-title" id="selectedDateTitle">Thursday, November 12th</h3>
                        <button type="button" class="demo-back-to-cal-btn" id="backToCalBtn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>Back to Calendar</span>
                        </button>
                    </div>

                    <!-- Slot list container -->
                    <div class="slots-pill-container" id="slotsContainer">
                        <!-- Populated dynamically via AJAX -->
                    </div>
                </div>

            </div>

        </div>
        @endif

    </div>
</section>

@if(!$existingDemo)
<!-- CONFIRMATION MODAL POPUP -->
<div class="demo-modal-overlay" id="confirmBookingModal">
    <div class="demo-modal-card">
        <div class="demo-modal-header">
            <h4>Confirm Demo Class Booking</h4>
            <button type="button" class="demo-modal-close-btn" id="closeModalBtn">&times;</button>
        </div>
        <div class="demo-modal-body">
            <div class="demo-summary-row">
                <span class="label">Student Name:</span>
                <span class="val">{{ $enquiry->student_name }}</span>
            </div>
            <div class="demo-summary-row">
                <span class="label">Subject:</span>
                <span class="val" id="modalSubjectVal">{{ $selectedSubject }}</span>
            </div>
            <div class="demo-summary-row">
                <span class="label">Curriculum &amp; Grade:</span>
                <span class="val">{{ $enquiry->curriculum }} ({{ $enquiry->grade }})</span>
            </div>
            <div class="demo-summary-row">
                <span class="label">Date:</span>
                <span class="val" id="modalDateVal">-</span>
            </div>
            <div class="demo-summary-row">
                <span class="label">Class Time Slot:</span>
                <span class="val" id="modalTimeVal" style="color: #0B5D36;">-</span>
            </div>
            <div class="demo-summary-row">
                <span class="label">Session Duration:</span>
                <span class="val">{{ $slotDuration }} Minutes</span>
            </div>
        </div>
        <div class="demo-modal-footer">
            <button type="button" class="btn-cancel-modal" id="cancelModalBtn">Cancel</button>
            <button type="button" class="btn-confirm-booking" id="submitConfirmBookingBtn" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Confirm Demo Class Booking</span>
            </button>
        </div>
    </div>
</div>

<!-- CLIENT JAVASCRIPT ENGINE -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const token = @json($token);
    const selectedSubject = @json($selectedSubject);
    const daysAhead = parseInt("{{ $daysAhead }}", 10) || 5;

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
    
    // Server-side base dates
    const todayStr = "{{ $today->format('Y-m-d') }}";
    const todayYear = parseInt("{{ $today->year }}", 10);
    const todayMonth = parseInt("{{ $today->month }}", 10) - 1; // 0-indexed
    const todayDay = parseInt("{{ $today->day }}", 10);
    
    const maxDateStr = "{{ $horizonEndDate->format('Y-m-d') }}";

    // Calendar state
    let currentViewingYear = todayYear;
    let currentViewingMonth = todayMonth;
    let selectedDateStr = null;
    let selectedSlotString = null;
    let selectedSlotDisplay = null;
    let selectedDisplayDate = null;

    // Elements
    const calMonthTitle = document.getElementById('calMonthTitle');
    const calGridDays = document.getElementById('calGridDays');
    const calTodayBtn = document.getElementById('calTodayBtn');
    const calPrevBtn = document.getElementById('calPrevBtn');
    const calNextBtn = document.getElementById('calNextBtn');
    
    const calendarView = document.getElementById('calendarView');
    const slotsView = document.getElementById('slotsView');
    const backToCalBtn = document.getElementById('backToCalBtn');
    const selectedDateTitle = document.getElementById('selectedDateTitle');
    const slotsContainer = document.getElementById('slotsContainer');

    // Modal elements
    const confirmModal = document.getElementById('confirmBookingModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');
    const submitConfirmBtn = document.getElementById('submitConfirmBookingBtn');
    const modalDateVal = document.getElementById('modalDateVal');
    const modalTimeVal = document.getElementById('modalTimeVal');

    const monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    function renderCalendar(year, month) {
        calMonthTitle.textContent = `${monthNames[month]} ${year}`;
        calGridDays.innerHTML = '';

        const firstDayIndex = new Date(year, month, 1).getDay(); // 0 is Sunday
        const totalDaysInMonth = new Date(year, month + 1, 0).getDate();

        // 1. Blank padding for previous month days
        for (let i = 0; i < firstDayIndex; i++) {
            const blank = document.createElement('div');
            blank.className = 'cal-day-cell disabled';
            calGridDays.appendChild(blank);
        }

        // 2. Days of the current month
        for (let d = 1; d <= totalDaysInMonth; d++) {
            const cell = document.createElement('div');
            cell.className = 'cal-day-cell';
            cell.textContent = d;

            const dFormatted = String(d).padStart(2, '0');
            const mFormatted = String(month + 1).padStart(2, '0');
            const cellDateStr = `${year}-${mFormatted}-${dFormatted}`;

            // Check if this cell is today
            if (cellDateStr === todayStr) {
                cell.classList.add('is-today');
            }

            // Check if within dynamic allowed horizon (today to today + daysAhead)
            if (cellDateStr >= todayStr && cellDateStr <= maxDateStr) {
                cell.classList.add('active-horizon');
                cell.title = `Click to view available demo times for ${monthNames[month]} ${d}`;

                // If currently selected
                if (selectedDateStr === cellDateStr) {
                    cell.classList.add('selected');
                }

                cell.addEventListener('click', function() {
                    document.querySelectorAll('.cal-day-cell.selected').forEach(c => c.classList.remove('selected'));
                    cell.classList.add('selected');
                    selectedDateStr = cellDateStr;
                    openSlotsView(cellDateStr);
                });
            } else {
                cell.classList.add('disabled');
            }

            calGridDays.appendChild(cell);
        }
    }

    // Navigation handlers
    calTodayBtn.addEventListener('click', function() {
        currentViewingYear = todayYear;
        currentViewingMonth = todayMonth;
        renderCalendar(currentViewingYear, currentViewingMonth);
    });

    calPrevBtn.addEventListener('click', function() {
        currentViewingMonth--;
        if (currentViewingMonth < 0) {
            currentViewingMonth = 11;
            currentViewingYear--;
        }
        renderCalendar(currentViewingYear, currentViewingMonth);
    });

    calNextBtn.addEventListener('click', function() {
        currentViewingMonth++;
        if (currentViewingMonth > 11) {
            currentViewingMonth = 0;
            currentViewingYear++;
        }
        renderCalendar(currentViewingYear, currentViewingMonth);
    });

    backToCalBtn.addEventListener('click', function() {
        slotsView.style.display = 'none';
        calendarView.style.display = 'block';
    });

    // Open slots view & fetch from API
    function openSlotsView(dateStr) {
        calendarView.style.display = 'none';
        slotsView.style.display = 'block';
        selectedDateTitle.textContent = 'Loading available times...';
        
        slotsContainer.innerHTML = `
            <div class="slot-loading-state">
                <div class="slot-spinner"></div>
                <div>Checking tutor availability &amp; schedules for ${escapeHtml(dateStr)}...</div>
            </div>
        `;

        fetch(`{{ route('api.demo.available_slots') }}?token=${encodeURIComponent(token)}&date=${encodeURIComponent(dateStr)}&subject=${encodeURIComponent(selectedSubject)}`)
            .then(res => res.json())
            .then(data => {
                if (!data.success) {
                    slotsContainer.innerHTML = `
                        <div class="slot-empty-state">
                            <p style="color: #f87171;">${escapeHtml(data.message || 'Could not load slots.')}</p>
                            <button type="button" class="cal-today-btn mt-2" onclick="document.getElementById('backToCalBtn').click()">Pick Another Date</button>
                        </div>
                    `;
                    return;
                }

                selectedDisplayDate = data.display_date;
                selectedDateTitle.textContent = data.display_date;

                if (!data.slots || data.slots.length === 0) {
                    slotsContainer.innerHTML = `
                        <div class="slot-empty-state">
                            <p>All tutor slots on this day are currently booked or committed to classes.</p>
                            <p class="fs-12 text-muted">Please select another date within the next ${escapeHtml(daysAhead)} days.</p>
                            <button type="button" class="cal-today-btn mt-2" onclick="document.getElementById('backToCalBtn').click()">Pick Another Date</button>
                        </div>
                    `;
                    return;
                }

                let html = '';
                data.slots.forEach(slot => {
                    html += `
                        <button type="button" class="slot-pill-btn" data-slot="${escapeHtml(slot.time_slot)}" data-display="${escapeHtml(slot.display_full)}">
                            <div class="slot-pill-time">${escapeHtml(slot.display_time)}</div>
                            <div class="slot-pill-avail">${escapeHtml(slot.available_badge)}</div>
                        </button>
                    `;
                });
                slotsContainer.innerHTML = html;

                // Bind click events on slots
                slotsContainer.querySelectorAll('.slot-pill-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        selectedSlotString = this.getAttribute('data-slot');
                        selectedSlotDisplay = this.getAttribute('data-display');
                        
                        // Open confirmation modal
                        modalDateVal.textContent = selectedDisplayDate;
                        modalTimeVal.textContent = selectedSlotDisplay;
                        confirmModal.classList.add('show');
                    });
                });
            })
            .catch(err => {
                slotsContainer.innerHTML = `
                    <div class="slot-empty-state">
                        <p style="color: #f87171;">Connection error. Please try again.</p>
                    </div>
                `;
            });
    }

    // Modal close handlers
    function closeModal() {
        confirmModal.classList.remove('show');
    }
    closeModalBtn.addEventListener('click', closeModal);
    cancelModalBtn.addEventListener('click', closeModal);
    confirmModal.addEventListener('click', function(e) {
        if (e.target === confirmModal) closeModal();
    });

    // Submit booking confirmation
    submitConfirmBtn.addEventListener('click', function() {
        if (!selectedDateStr || !selectedSlotString) {
            alert('Please select a date and time slot first.');
            return;
        }

        submitConfirmBtn.disabled = true;
        submitConfirmBtn.innerHTML = '<span class="demo-btn-spinner"></span><span>Confirming Booking...</span>';

        const payload = {
            token: token,
            subject: selectedSubject,
            demo_date: selectedDateStr,
            time_slot: selectedSlotString,
            notes: '',
            _token: "{{ csrf_token() }}"
        };

        fetch("{{ route('api.demo.confirm_booking') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            submitConfirmBtn.disabled = false;
            submitConfirmBtn.innerHTML = `
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Confirm Demo Class Booking</span>
            `;
            closeModal();

            if (!data.success) {
                alert(data.message || 'Could not complete booking. Please choose another slot.');
                return;
            }

            // Hide the active demo banner at the top if present to prevent duplicate/conflicting banners
            const topBanner = document.querySelector('.demo-active-booking-banner');
            if (topBanner) {
                topBanner.style.display = 'none';
            }

            // Render Already Registered / Success View
            const card = document.getElementById('demoBookingCard');
            card.style.display = 'block';
            card.style.background = 'transparent';
            card.style.border = 'none';
            card.style.boxShadow = 'none';
            card.innerHTML = `
                <div class="demo-already-registered-card" style="background: #ffffff; border-radius: 24px; border: 1.5px solid #86efac; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); padding: 48px 36px; max-width: 680px; margin: 0 auto; text-align: center;">
                    <!-- Green Checkmark Icon -->
                    <div style="width: 76px; height: 76px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 24px rgba(22, 163, 74, 0.18);">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>

                    <!-- Pill Status -->
                    <span style="background: #f0fdf4; color: #15803d; font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.8px; border: 1.5px solid #bbf7d0; display: inline-block; margin-bottom: 14px;">
                        Booking Confirmed &bull; Link No Longer Valid
                    </span>

                    <h2 style="font-size: 26px; font-weight: 800; color: #0f172a; margin: 0 0 10px; font-family: var(--font-title, 'Plus Jakarta Sans', sans-serif);">
                        Already Registered for this Date & Day
                    </h2>
                    <p style="color: #64748b; font-size: 14px; line-height: 1.6; max-width: 520px; margin: 0 auto 28px;">
                        Your demo class booking is confirmed! This registration link has now been used and is no longer valid for selecting another date.
                    </p>

                    <!-- Summary Details Box -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 24px; text-align: left; margin-bottom: 24px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Student Name:</span>
                            <span style="font-size: 14px; color: #0f172a; font-weight: 800;">${escapeHtml(data.demo.student_name)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Subject:</span>
                            <span style="font-size: 14px; color: #0B5D36; font-weight: 800;">${escapeHtml(data.demo.subject)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Registered Day:</span>
                            <span style="font-size: 14px; font-weight: 800; color: #0284c7; background: #e0f2fe; padding: 3px 12px; border-radius: 8px;">
                                ${escapeHtml(data.demo.day)}
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Registered Date:</span>
                            <span style="font-size: 14px; color: #0f172a; font-weight: 800;">${escapeHtml(data.demo.date)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Confirmed Time Slot:</span>
                            <span style="font-size: 14px; color: #0B5D36; font-weight: 800;">${escapeHtml(data.demo.time_slot)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Assigned Tutor:</span>
                            <span style="font-size: 14px; color: #0f172a; font-weight: 700;">${escapeHtml(data.demo.tutor_name)}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 11px 0;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Booking Status:</span>
                            <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 800; padding: 3px 12px; border-radius: 12px; border: 1px solid #bbf7d0;">
                                Confirmed &bull; Scheduled
                            </span>
                        </div>
                    </div>

                    <!-- WhatsApp alert message -->
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; padding: 14px 18px; text-align: left; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
                        <div style="width: 26px; height: 26px; border-radius: 50%; background: #16a34a; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <div style="font-size: 13px; color: #166534; line-height: 1.5;">
                            <strong>Confirmation sent!</strong> Confirmation details have been sent to your WhatsApp. The class meeting link will be shared 3 hours before the scheduled time automatically.
                        </div>
                    </div>

                    <div style="font-size: 13px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 20px;">
                        Need to reschedule or have questions? Contact our academic coordinator via WhatsApp or call 
                        <a href="tel:+919946212346" style="color: #0B5D36; font-weight: 700; text-decoration: underline;">+91 99462 12346</a>.
                    </div>
                </div>
            `;
            card.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => {
            submitConfirmBtn.disabled = false;
            submitConfirmBtn.innerHTML = `
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Confirm Demo Class Booking</span>
            `;
            alert('A network error occurred. Please try again.');
        });
    });

    // Initialize initial calendar view
    renderCalendar(currentViewingYear, currentViewingMonth);
});
</script>
@endif
@endsection

