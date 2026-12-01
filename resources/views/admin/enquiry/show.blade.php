@extends('admin.layout')
@section('content')

<div class="content">
    
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <div class="d-flex align-items-center gap-2 mb-1">
                <h4 class="fw-bold mb-0">
                    <i class="ti ti-mail-opened me-2 text-primary"></i>Enquiry Details
                </h4>
                <span class="badge bg-white text-primary border border-primary-subtle fs-14 px-3 py-1 fw-bold">
                    {{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }}
                </span>
            </div>
            <p class="text-muted fs-13 mb-0">Detailed view of demo class enquiry submitted by {{ $enquiry->student_name }}.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.enquiry.edit', $enquiry->id) }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-edit me-1 fs-18"></i> Edit Enquiry
            </a>
            <a href="{{ route('admin.enquiry.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Enquiries
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('warning') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-circle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
@php
    $subjectNames = $subjectNames ?? array_values(array_filter(array_map('trim', explode(',', $enquiry->subjects_needed ?? ''))));
    $subjectCatalog = $subjectCatalog ?? collect();
@endphp

        <!-- Left Column: Student & Academic Details -->
        <div class="col-lg-8">
            <!-- Student & Parent Information (with common Curriculum, Grade & Timezone) -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-user-check me-2 text-primary"></i> Student & Parent Information
                    </h5>
                    <span class="fs-12 text-muted">
                        Submitted: {{ $enquiry->created_at->format('d M Y, h:i A') }} ({{ $enquiry->created_at->diffForHumans() }})
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Enquiry Code -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Enquiry Reference ID</label>
                            <span class="fs-14 fw-bold text-primary bg-light px-2.5 py-1 rounded border d-inline-block">
                                {{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }}
                            </span>
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Student Name</label>
                            <p class="fs-15 fw-bold text-dark mb-0">{{ $enquiry->student_name }}</p>
                        </div>

                        <!-- Parent Name -->
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Parent Name</label>
                            <p class="fs-15 fw-bold text-dark mb-0">{{ $enquiry->parent_name }}</p>
                        </div>

                        <!-- WhatsApp Number -->
                        <div class="col-md-4 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">WhatsApp Number</label>
                            <p class="fs-15 fw-bold mb-0">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $enquiry->whatsapp_number) }}" target="_blank" class="text-success text-decoration-none d-inline-flex align-items-center">
                                    <i class="ti ti-brand-whatsapp fs-18 me-1"></i> {{ $enquiry->whatsapp_number }}
                                </a>
                            </p>
                        </div>

                        <!-- Country -->
                        <div class="col-md-4 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Country</label>
                            <p class="fs-15 fw-bold text-dark mb-0">
                                <i class="ti ti-map-pin text-danger me-1"></i>{{ $enquiry->country }}
                            </p>
                        </div>

                        <!-- Preferred Timezone -->
                        <div class="col-md-4 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Preferred Timezone</label>
                            <p class="fs-14 fw-bold text-dark mb-0 d-inline-flex align-items-center">
                                <i class="ti ti-world text-primary me-1 fs-16"></i>{{ $enquiry->timezone }}
                            </p>
                        </div>

                        <!-- Curriculum -->
                        <div class="col-md-6 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Curriculum</label>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-13 px-3 py-2 fw-semibold">
                                {{ $enquiry->curriculum }}
                            </span>
                        </div>

                        <!-- Grade -->
                        <div class="col-md-6 mt-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Grade / Class</label>
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-13 px-3 py-2 fw-semibold">
                                {{ $enquiry->grade }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation: Class & Course Preferences & Follow-up History -->
            <ul class="nav nav-tabs custom-underline-tabs mb-3" id="enquiryDetailsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-blue active d-inline-flex align-items-center" 
                            id="course-tab" 
                            data-bs-toggle="tab" 
                            data-bs-target="#course-pane" 
                            type="button" 
                            role="tab" 
                            aria-controls="course-pane" 
                            aria-selected="true">
                        <i class="ti ti-books fs-18 me-1"></i>
                        <span>Class & Course Preferences</span>
                        <span class="tab-pill-badge badge-blue">{{ count($subjectNames) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link tab-orange d-inline-flex align-items-center" 
                            id="followup-tab" 
                            data-bs-toggle="tab" 
                            data-bs-target="#followup-pane" 
                            type="button" 
                            role="tab" 
                            aria-controls="followup-pane" 
                            aria-selected="false">
                        <i class="ti ti-history fs-18 me-1"></i>
                        <span>Follow-up Recorded History & Details</span>
                        <span class="tab-pill-badge badge-orange">{{ $enquiry->followups->count() }}</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="enquiryDetailsTabsContent">
                <!-- Tab 1: Class & Course Preferences (Individual Subjects) -->
                <div class="tab-pane fade show active" id="course-pane" role="tabpanel" aria-labelledby="course-tab">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                                    <i class="ti ti-books me-2 text-primary"></i> Class & Course Preferences
                                </h5>
                                <small class="text-muted fs-12">Subjects requested for {{ $enquiry->curriculum }} (Grade {{ $enquiry->grade }})</small>
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12 px-3 py-1 fw-bold">
                                {{ count($subjectNames) }} {{ Str::plural('Subject', count($subjectNames)) }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            @if(count($subjectNames) === 0)
                                <div class="text-center py-4 text-muted">
                                    <i class="ti ti-book-off fs-36 text-muted mb-2 d-block"></i>
                                    <p class="mb-0 fw-semibold fs-14 text-dark">No subjects recorded for this enquiry.</p>
                                </div>
                            @else
                                <div class="row g-2" id="enquiry_subjects_list">
                                    @foreach($subjectNames as $sIdx => $sName)
                                        @php
                                            $catEntry = $subjectCatalog->get(strtolower(trim($sName)));
                                            $sTrimmed = trim($sName);
                                            $demoClass = $enquiry->demoClasses->first(function($d) use ($sTrimmed) {
                                                return strcasecmp(trim($d->subject), $sTrimmed) === 0;
                                            });
                                            $subKey = md5(strtolower($sTrimmed));
                                        @endphp
                                        <div class="col-12" id="subject_item_row_{{ $subKey }}" data-subject="{{ $sTrimmed }}">
                                            <div class="border rounded-2 py-2 px-3 bg-light-subtle d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="fw-bold text-dark fs-14">{{ $sTrimmed }}</span>
                                                    @if(!empty($catEntry->subject_code))
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11 fw-semibold">
                                                            {{ $catEntry->subject_code }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div id="subject_demo_action_box_{{ $subKey }}" class="demo-action-container flex-grow-1" data-subject="{{ $sTrimmed }}">
                                                    @if($demoClass)
                                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 w-100">
                                                            <div class="bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded d-flex align-items-center gap-1.5 fs-12 fw-semibold">
                                                                <i class="ti ti-calendar-event fs-15 text-success"></i>
                                                                <span><strong>{{ \Carbon\Carbon::parse($demoClass->demo_date)->format('d M Y') }}</strong> ({{ $demoClass->time_slot }})</span>
                                                                <span class="text-secondary ms-1">| Tutor: <strong class="text-dark">{{ $demoClass->faculty?->user?->name ?? $demoClass->faculty?->faculty_code ?? 'Tutor' }}</strong></span>
                                                            </div>

                                                            <div class="d-flex align-items-center justify-content-end gap-2 ms-auto flex-wrap">
                                                                <a href="{{ route('admin.enquiry.demo_class.join', ['id' => $enquiry->id, 'demoId' => $demoClass->id]) }}" target="_blank" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 fw-bold px-2.5 py-1 fs-12 shadow-xs" title="Join Demo Room (switches to authorized Google account): {{ $demoClass->meet_link }}">
                                                                    <i class="ti ti-video fs-15"></i> Join
                                                                </a>

                                                                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 copy-meet-link-btn" data-link="{{ $demoClass->meet_link }}" title="Copy Google Meet Link">
                                                                    <i class="ti ti-copy fs-14"></i> Link
                                                                </button>

                                                                <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 send-demo-whatsapp-btn"
                                                                        data-demo-id="{{ $demoClass->id }}"
                                                                        data-subject="{{ $sTrimmed }}"
                                                                        title="Send/Resend Demo Link to Student via WhatsApp ({{ $enquiry->whatsapp_number ?? '-' }})">
                                                                    <i class="ti ti-brand-whatsapp fs-14"></i> WhatsApp
                                                                </button>

                                                                @if($enquiry->status === 'followup')
                                                                    <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 open-generate-demo-modal"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#generateDemoClassModal"
                                                                            data-subject="{{ $sTrimmed }}"
                                                                            data-faculty-id="{{ $demoClass->faculty_id }}"
                                                                            data-date="{{ $demoClass->demo_date ? \Carbon\Carbon::parse($demoClass->demo_date)->format('Y-m-d') : '' }}"
                                                                            data-slot="{{ $demoClass->time_slot }}"
                                                                            data-link="{{ $demoClass->meet_link }}"
                                                                            title="Reschedule Demo Class">
                                                                        <i class="ti ti-calendar-time fs-14"></i> Reschedule
                                                                    </button>
                                                                @endif

                                                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger cancel-demo-link-btn"
                                                                        data-demo-id="{{ $demoClass->id }}"
                                                                        data-subject="{{ $sTrimmed }}"
                                                                        title="Cancel Demo Class">
                                                                    <i class="ti ti-trash fs-14"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @else
                                                        @if($enquiry->status === 'followup')
                                                            @php
                                                                $studentBookingUrl = route('demo.time_selection', ['token' => $enquiry->token]) . '?subject=' . urlencode($sTrimmed);
                                                            @endphp
                                                            <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
                                                                <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 send-student-booking-whatsapp-btn"
                                                                        data-url="{{ $studentBookingUrl }}"
                                                                        data-subject="{{ $sTrimmed }}"
                                                                        title="Send Demo Time Picker Link to Student WhatsApp ({{ $enquiry->whatsapp_number ?? '-' }})">
                                                                    <i class="ti ti-brand-whatsapp fs-14"></i> Student Booking Page
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 copy-booking-url-btn"
                                                                        data-url="{{ $studentBookingUrl }}"
                                                                        title="Copy Student Demo Booking Link">
                                                                    <i class="ti ti-copy fs-14"></i> Copy Link
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 open-generate-demo-modal"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#generateDemoClassModal"
                                                                        data-subject="{{ $sTrimmed }}">
                                                                    <i class="ti ti-link fs-14"></i> Generate Demo Link
                                                                </button>
                                                            </div>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Follow-up Recorded History & Details -->
                <div class="tab-pane fade" id="followup-pane" role="tabpanel" aria-labelledby="followup-tab">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div>
                                <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                                    <i class="ti ti-history me-2 text-warning"></i> Follow-up Recorded History & Details
                                </h5>
                                <small class="text-muted fs-12">Log of communication, notes, and scheduled next follow-up dates.</small>
                            </div>
                            @if ($enquiry->status !== 'completed')
                            <button type="button" class="btn text-white btn-sm fw-semibold d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#showAddFollowupModal" style="background-color: #8c6239; border-color: #8c6239;">
                                <i class="ti ti-circle-plus me-1"></i> Add Follow-up Record
                            </button>
                            @endif
                        </div>
                        <div class="card-body p-4">
                            @forelse ($enquiry->followups as $followup)
                                <div class="border rounded-3 p-3 mb-3 bg-light-subtle position-relative shadow-sm">
                                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 {{ !empty(trim($followup->followup_note ?? '')) ? 'border-bottom pb-2 mb-2' : '' }}">
                                        <div>
                                            <span class="badge px-3 py-1 fs-12 text-white fw-semibold mb-1" style="background-color: #8c6239; border-radius: 6px;">
                                                <i class="ti ti-calendar me-1"></i> Next Follow-up Date: {{ $followup->next_followup_date ? $followup->next_followup_date->format('d-m-Y') : 'N/A' }}
                                            </span>
                                            <small class="text-muted d-block fs-12 mt-1">
                                                <i class="ti ti-clock me-1"></i> <strong>Followup Added Date (Auto Stored):</strong> {{ $followup->created_at->format('d M Y, h:i A') }} ({{ $followup->created_at->diffForHumans() }})
                                            </small>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <!-- Edit Follow-up Button -->
                                            <button type="button" 
                                                    class="btn btn-icon btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editFollowupModal_{{ $followup->id }}" 
                                                    title="Edit Follow-up Details">
                                                <i class="ti ti-edit fs-15"></i>
                                            </button>
                                            
                                            <!-- Delete Follow-up Button -->
                                            <button type="button" 
                                                    class="btn btn-icon btn-sm btn-outline-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#commonDeleteModal" 
                                                    data-route="{{ route('admin.enquiry.followup.destroy', $followup->id) }}" 
                                                    data-item-name="Follow-up record (Date: {{ $followup->next_followup_date ? $followup->next_followup_date->format('d-m-Y') : 'N/A' }})" 
                                                    title="Delete Follow-up Record">
                                                <i class="ti ti-trash fs-15"></i>
                                            </button>
                                        </div>
                                    </div>

                                    @if(!empty(trim($followup->followup_note ?? '')))
                                        <div class="mt-2">
                                            <label class="fs-12 fw-bold text-muted d-block mb-1">Followup Note / Remarks:</label>
                                            <div class="fs-14 text-dark bg-white p-3 rounded-2 border">
                                                {{ $followup->followup_note }}
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Modal for Editing this specific Follow-up -->
                                <div class="modal fade" id="editFollowupModal_{{ $followup->id }}" tabindex="-1" aria-labelledby="editFollowupLabel_{{ $followup->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg p-2" style="border-radius: 20px;">
                                            <div class="modal-header border-0 pb-0">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="d-flex align-items-center justify-content-center text-white rounded-3 fs-20 flex-shrink-0" style="width: 44px; height: 44px; background-color: #8c6239;">
                                                        <i class="ti ti-edit"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16">Edit Follow-up Details</h5>
                                                        <small class="text-muted fs-12">Added: {{ $followup->created_at->format('d M Y, h:i A') }}</small>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.enquiry.followup.update', $followup->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body pt-3 pb-2 px-3">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold fs-13 text-dark">Followup Note (Optional)</label>
                                                        <textarea name="followup_note" class="form-control fs-14" rows="3" placeholder="Enter follow-up note..." style="border-radius: 10px; border: 1px solid #d0c0b0;">{{ old('followup_note', $followup->followup_note) }}</textarea>
                                                    </div>

                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold fs-13 text-dark">Next Followup Date</label>
                                                        <input type="date" name="next_followup_date" class="form-control fs-14" style="border-radius: 10px; border: 1px solid #d0c0b0;" value="{{ old('next_followup_date', $followup->next_followup_date ? $followup->next_followup_date->format('Y-m-d') : '') }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-2 pb-3 px-3 d-flex justify-content-end gap-2">
                                                    <button type="button" class="btn px-4 fw-semibold border" data-bs-dismiss="modal" style="border-radius: 10px; color: #4a3828; border-color: #d0c0b0 !important;">Cancel</button>
                                                    <button type="submit" class="btn text-white px-4 fw-semibold" style="background-color: #8c6239; border-color: #8c6239; border-radius: 10px;">Update Followup</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted">
                                    <i class="ti ti-phone-off fs-36 text-muted mb-2 d-block"></i>
                                    <p class="mb-1 fw-semibold fs-14 text-dark">No follow-ups recorded yet for this enquiry.</p>
                                    @if ($enquiry->status !== 'completed')
                                    <button type="button" class="btn btn-sm text-white fw-semibold mt-2" data-bs-toggle="modal" data-bs-target="#showAddFollowupModal" style="background-color: #8c6239; border-color: #8c6239;">
                                        <i class="ti ti-plus me-1"></i> Add Follow-up Details
                                    </button>
                                    @endif
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Status & Actions -->
        <div class="col-lg-4">
            @if ($enquiry->status === 'completed')
                <!-- Application Status & Registration Link Box -->
                <div class="card shadow-sm border-0 mb-4 border border-2 border-success">
                    <div class="card-header bg-success text-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0 fw-bold text-white d-flex align-items-center">
                            <i class="ti ti-file-text me-2 fs-18"></i> Application Status & Link
                        </h5>
                        <span class="badge bg-white text-success fw-bold fs-11 px-2 py-1">Enquiry Completed</span>
                    </div>
                    <div class="card-body p-4">
                        @if ($enquiry->application)
                            @php
                                $appStatusClasses = [
                                    'new'        => 'bg-info-subtle text-info border border-info-subtle',
                                    'joined'     => 'bg-success-subtle text-success border border-success-subtle',
                                    'cancelled'  => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    'not_joined' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                ];
                                $appStatusLabels = [
                                    'new'        => 'Received Application Submitted',
                                    'joined'     => 'Joined (Converted to Tuition)',
                                    'cancelled'  => 'Cancelled',
                                    'not_joined' => 'Cancelled',
                                ];
                            @endphp
                            <div class="p-3 bg-light rounded border mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-12 fw-bold text-muted">Application Code</span>
                                    <span class="badge bg-white text-primary border border-primary-subtle fw-bold fs-12 px-2 py-1">
                                        {{ $enquiry->application->application_code ?? ('RSAPP-' . str_pad($enquiry->application->id, 7, '0', STR_PAD_LEFT)) }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="fs-12 fw-bold text-muted">Application Status</span>
                                    <span class="badge rounded-pill px-2 py-1 fs-12 {{ $appStatusClasses[$enquiry->application->status] ?? 'bg-light text-dark' }}">
                                        {{ $appStatusLabels[$enquiry->application->status] ?? ucfirst($enquiry->application->status) }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-12 fw-bold text-muted">Submitted Date</span>
                                    <span class="fs-12 fw-semibold text-dark">{{ $enquiry->application->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('admin.application.show', $enquiry->application->id) }}" class="btn btn-outline-primary w-100 fw-semibold mb-3">
                                <i class="ti ti-eye me-1"></i> View Submitted Application
                            </a>
                        @else
                            <div class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis fs-13 mb-3 p-3 rounded">
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-info-circle me-1 fs-16"></i> <strong>Application Pending:</strong> Student has not submitted the form yet.
                                </div>
                                <div class="mt-2 pt-2 border-top border-warning-subtle fs-12">
                                    @if ($enquiry->admission_reminder_sent_at)
                                        <span class="text-success fw-semibold d-inline-flex align-items-center">
                                            <i class="ti ti-circle-check me-1 text-success fs-15"></i> 5-Day WhatsApp Reminder Sent: {{ $enquiry->admission_reminder_sent_at->format('d M Y, h:i A') }}
                                        </span>
                                    @elseif ($enquiry->completed_at)
                                        <span class="text-dark d-inline-flex align-items-center">
                                            <i class="ti ti-bell-ringing me-1 text-warning fs-15"></i> 5-Day Reminder Scheduled: <strong class="ms-1">{{ $enquiry->completed_at->copy()->addDays(5)->format('d M Y, h:i A') }}</strong>
                                            <span class="text-muted ms-1">({{ $enquiry->completed_at->copy()->addDays(5)->diffForHumans() }})</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @php
                            $demoTimeSelectionUrl = route('demo.time_selection', ['token' => $enquiry->token]);
                            $waMessage = rawurlencode("Hello {$enquiry->student_name}, please select your convenient date & time slot for your free demo class at Radicle Study: {$demoTimeSelectionUrl}");
                            $cleanPhone = preg_replace('/[^0-9]/', '', (string)$enquiry->whatsapp_number);
                            $waDirectLink = !empty($cleanPhone) ? "https://wa.me/{$cleanPhone}?text={$waMessage}" : null;
                        @endphp

                        <!-- Student Demo Self-Booking Link Box -->
                        <div class="p-3 bg-light rounded-3 border border-primary-subtle mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-bold fs-12 text-dark mb-0 d-flex align-items-center">
                                    <i class="ti ti-calendar-time text-primary me-1.5 fs-15"></i> Student Demo Booking Link
                                </label>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-10 fw-semibold">
                                    Dynamic Calendar
                                </span>
                            </div>
                            <small class="text-muted fs-11 d-block mb-2">Send this link to the student to select their preferred demo date &amp; available time slot.</small>
                            <div class="input-group input-group-sm mb-2.5">
                                <input type="text" id="demoSelectionUrlInput" class="form-control form-control-sm fs-12 bg-white" value="{{ $demoTimeSelectionUrl }}" readonly>
                                <button type="button" class="btn btn-sm btn-outline-secondary px-2.5" id="copyDemoSelectionUrlBtn" title="Copy Demo Booking Link">
                                    <i class="ti ti-copy fs-14"></i> Copy
                                </button>
                            </div>
                            @if(!empty($enquiry->whatsapp_number))
                                <button type="button" class="btn btn-sm btn-success w-100 fw-semibold d-inline-flex align-items-center justify-content-center gap-1.5 shadow-xs send-student-booking-whatsapp-btn mb-2"
                                        id="sendStudentBookingUrlBtn"
                                        data-url="{{ $demoTimeSelectionUrl }}"
                                        title="Send Student Booking Link via WhatsApp to {{ $enquiry->whatsapp_number }}">
                                    <i class="ti ti-brand-whatsapp fs-15"></i> Send to Student WhatsApp
                                </button>
                            @endif
                            @if($waDirectLink)
                                <a href="{{ $waDirectLink }}" target="_blank" class="btn btn-xs btn-outline-secondary w-100 fw-semibold d-inline-flex align-items-center justify-content-center gap-1" title="Open direct WhatsApp Web chat">
                                    <i class="ti ti-brand-whatsapp fs-13"></i> Open WhatsApp Web Chat
                                </a>
                            @endif
                        </div>

                        @php
                            $appFormUrl = route('application', ['token' => $enquiry->token]);
                        @endphp

                        <label class="form-label fw-bold fs-12 text-muted mb-1 d-block">Application Registration Link</label>
                        <div class="input-group mb-2">
                            <input type="text" id="applicationUrlInput" class="form-control form-control-sm fs-12 bg-white" value="{{ $appFormUrl }}" readonly>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="copyAppUrlBtn" title="Copy Application Link">
                                <i class="ti ti-copy fs-14"></i> Copy
                            </button>
                        </div>

                        <div class="d-flex align-items-center justify-content-between px-1 mb-3">
                            <span class="text-muted fs-11 d-inline-flex align-items-center">
                                <i class="ti ti-brand-whatsapp text-success me-1 fs-14"></i> Sent automatically on completion
                            </span>
                            @if(!empty($enquiry->whatsapp_number))
                                <span class="badge bg-light text-muted border fs-11">
                                    <i class="ti ti-phone me-1"></i>{{ $enquiry->whatsapp_number }}
                                </span>
                            @endif
                        </div>

                        @if (!$enquiry->application)
                            <a href="{{ route('admin.application.create', ['enquiry_id' => $enquiry->id]) }}" class="btn btn-sm btn-outline-primary w-100 fw-semibold">
                                <i class="ti ti-plus me-1"></i> Create Application (Admin)
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-settings-2 me-2 text-primary"></i> Enquiry Status
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.enquiry.status', $enquiry->id) }}" method="POST" id="statusChangeForm">
                        @csrf
                        @method('PATCH')

                        @php
                            $isStatusLocked = ($enquiry->status === 'completed');
                        @endphp

                        <div class="mb-3">
                            <label for="statusSelect" class="form-label fw-semibold fs-13">Current Status</label>
                            <select name="status" id="statusSelect" class="form-select fw-semibold" {{ $isStatusLocked ? 'disabled' : '' }} required>
                                <option value="new" {{ $enquiry->status == 'new' ? 'selected' : '' }}>New</option>
                                <option value="followup" {{ $enquiry->status == 'followup' ? 'selected' : '' }}>Followup</option>
                                <option value="completed" {{ $enquiry->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $enquiry->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <!-- Conditional Followup fields when changing status directly to followup -->
                        <div id="statusFollowupWrap" style="display: none;">
                            <div class="mb-3">
                                <label for="statusFollowupNote" class="form-label fw-semibold fs-13">Followup Note (Optional)</label>
                                <textarea name="followup_note" id="statusFollowupNote" class="form-control fs-14" rows="2" placeholder="Enter follow-up note..." disabled></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="statusNextDate" class="form-label fw-semibold fs-13">Next Followup Date</label>
                                <input type="date" name="next_followup_date" id="statusNextDate" class="form-control fs-14" value="{{ date('Y-m-d') }}" disabled>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-semibold" {{ $isStatusLocked ? 'disabled' : '' }}>
                            <i class="ti ti-device-floppy me-1"></i> Update Status
                        </button>

                        @if ($isStatusLocked)
                            <div class="alert alert-secondary border-0 fs-12 p-2 mt-2 mb-0 rounded d-flex align-items-center justify-content-center text-center">
                                <i class="ti ti-lock me-1 fs-15 text-danger"></i>
                                <span class="fw-semibold text-dark">Status locked: Enquiry is completed and cannot be changed.</span>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

          
        </div>
    </div>
</div>

<!-- Modal for Adding New Follow-up from View Page -->
<div class="modal fade" id="showAddFollowupModal" tabindex="-1" aria-labelledby="showAddFollowupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg p-2" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center text-white rounded-3 fs-20 flex-shrink-0" style="width: 44px; height: 44px; background-color: #8c6239;">
                        <i class="ti ti-phone-call"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16">
                            Are you sure you want to change status to "Followup"?
                        </h5>
                        <small class="text-muted fs-12 d-block mt-1">
                            {{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }} - {{ $enquiry->student_name }}
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.enquiry.followup.store', $enquiry->id) }}" method="POST">
                @csrf
                <div class="modal-body pt-3 pb-2 px-3">
                    <div class="mb-3">
                        <label for="showModalNote" class="form-label fw-bold fs-13 text-dark">
                            Followup Note <span class="text-muted fw-normal">(Optional)</span>
                        </label>
                        <textarea name="followup_note" 
                                  id="showModalNote" 
                                  class="form-control fs-14" 
                                  rows="3" 
                                  placeholder="Enter follow-up note..." 
                                  style="border-radius: 10px; border: 1px solid #d0c0b0;"></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="showModalNextDate" class="form-label fw-bold fs-13 text-dark">
                            Next Followup Date <span class="text-muted fw-normal fs-12">(Allowed: {{ date('Y-m-d') }} onwards)</span>
                        </label>
                        <input type="date" 
                               name="next_followup_date" 
                               id="showModalNextDate" 
                               class="form-control fs-14" 
                               style="border-radius: 10px; border: 1px solid #d0c0b0;" 
                               value="{{ date('Y-m-d') }}" 
                               required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2 pb-3 px-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn px-4 fw-semibold border" data-bs-dismiss="modal" style="border-radius: 10px; color: #4a3828; border-color: #d0c0b0 !important;">Cancel</button>
                    <button type="submit" class="btn text-white px-4 fw-semibold" style="background-color: #8c6239; border-color: #8c6239; border-radius: 10px;">Yes, Change</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Confirming Status Change to Completed -->
<div class="modal fade" id="confirmCompleteModal" tabindex="-1" aria-labelledby="confirmCompleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg p-2" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center text-white rounded-3 fs-20 flex-shrink-0" style="width: 44px; height: 44px; background-color: #198754;">
                        <i class="ti ti-circle-check"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16" id="confirmCompleteModalLabel">
                            Confirm Status Change to "Completed"
                        </h5>
                        <small class="text-muted fs-12 d-block mt-1">
                            {{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }} - {{ $enquiry->student_name }}
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3 pb-2 px-3">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3 bg-light border">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-12 text-muted fw-semibold">Current Status:</span>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12 fw-bold text-uppercase">
                            {{ $enquiry->status }}
                        </span>
                    </div>
                    <i class="ti ti-arrow-right text-muted fs-18"></i>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-12 text-muted fw-semibold">New Status:</span>
                        <span class="badge bg-success text-white px-2 py-1 fs-12 fw-bold text-uppercase">
                            <i class="ti ti-check me-1"></i>Completed
                        </span>
                    </div>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-start gap-2">
                        <i class="ti ti-brand-whatsapp text-success fs-22 flex-shrink-0 mt-1"></i>
                        <div>
                            <h6 class="fw-bold text-success mb-1 fs-13">Automatic WhatsApp Dispatch</h6>
                            <p class="fs-12 text-dark mb-2">
                                Marking this enquiry as <strong>Completed</strong> will automatically send the student registration application link via WhatsApp to:
                            </p>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-white text-dark border fs-12 fw-semibold">
                                    <i class="ti ti-user me-1 text-muted"></i>{{ $enquiry->student_name }}
                                </span>
                                @if(!empty($enquiry->whatsapp_number))
                                    <span class="badge bg-white text-success border border-success-subtle fs-12 fw-semibold">
                                        <i class="ti ti-phone me-1"></i>{{ $enquiry->whatsapp_number }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <p class="fs-12 text-muted mb-0 px-1">
                    <i class="ti ti-info-circle me-1 text-primary"></i> Are you sure you want to mark this enquiry as completed?
                </p>
            </div>
            <div class="modal-footer border-0 pt-2 pb-3 px-3 d-flex justify-content-end gap-2">
                <button type="button" class="btn px-4 fw-semibold border" data-bs-dismiss="modal" style="border-radius: 10px; color: #4a3828;">Cancel</button>
                <button type="button" id="confirmCompleteModalBtn" class="btn btn-success text-white px-4 fw-semibold d-inline-flex align-items-center" style="border-radius: 10px;">
                    <i class="ti ti-check me-1"></i> Yes, Mark as Completed
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Large Modal for Generating 30-Min Demo Class Google Meet Link -->
<div class="modal fade" id="generateDemoClassModal" tabindex="-1" aria-labelledby="generateDemoClassModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-bottom bg-light-subtle py-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center text-white rounded-3 fs-20 flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #0d6efd, #0b5ed7);">
                        <i class="ti ti-video-plus"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0 fs-16" id="generateDemoClassModalLabel">
                            Schedule 30-Min Demo Class & Generate Google Meet Link
                        </h5>
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-1 fs-12 text-muted">
                            <span>Student: <strong class="text-dark">{{ $enquiry->student_name }}</strong></span>
                            <span>&bull;</span>
                            <span>Curriculum: <span class="badge bg-light text-dark border">{{ $enquiry->curriculum }}</span></span>
                            <span>&bull;</span>
                            <span>Grade: <span class="badge bg-light text-primary border">{{ $enquiry->grade }}</span></span>
                            <span>&bull;</span>
                            <span>Subject: <span class="badge bg-primary text-white" id="modalSubjectBadge"></span></span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <input type="hidden" id="demoTargetSubject" value="">
                <input type="hidden" id="demoSelectedFacultyId" value="">

                <div class="row g-4">
                    <!-- Left Column: Faculty Selection & Date/Time Picker -->
                    <div class="col-lg-5 col-md-12">
                        <!-- 1. Faculty Selection -->
                        <div class="card border rounded-3 mb-3 shadow-xs">
                            <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between">
                                <span class="fw-bold fs-13 text-dark d-flex align-items-center">
                                    <i class="ti ti-user-search me-1.5 text-primary"></i> 1. Select Qualified Faculty / Staff
                                </span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-11" id="facultyCountBadge">
                                    Loading...
                                </span>
                            </div>
                            <div class="card-body p-3">
                                <small class="text-muted fs-11 d-block mb-2">
                                    <i class="ti ti-filter me-1 text-primary"></i> Qualified for <strong>{{ $enquiry->curriculum }}</strong> &bull; <strong>{{ $enquiry->grade }}</strong> &bull; <strong id="modalSubjectHint"></strong>
                                </small>

                                <!-- Loading spinner for faculties -->
                                <div id="facultyLoadingSpinner" class="text-center py-2">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                    <span class="fs-12 text-muted ms-1">Finding matching staff...</span>
                                </div>

                                <!-- Faculty Select Dropdown -->
                                <div id="facultyDropdownSection" class="d-none">
                                    <label class="form-label fs-12 fw-bold text-dark mb-1">
                                        Choose Staff / Faculty <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-sm mb-2">
                                        <span class="input-group-text bg-light text-primary"><i class="ti ti-user-check"></i></span>
                                        <select class="form-select fs-13 fw-semibold" id="demoFacultySelect">
                                            <option value="">-- Select Matching Faculty / Tutor --</option>
                                        </select>
                                    </div>

                                    <!-- Active Staff Details Box -->
                                    <div id="activeFacultyInfoCard" class="p-2.5 bg-light-subtle rounded-2 border d-none">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-12 flex-shrink-0" id="activeFacultyAvatar" style="width: 32px; height: 32px;">
                                                    F
                                                </div>
                                                <div class="text-truncate" style="max-width: 170px;">
                                                    <div class="fw-bold fs-13 text-dark text-truncate" id="activeFacultyName">-</div>
                                                    <small class="text-muted fs-11 d-block text-truncate" id="activeFacultyMeta">-</small>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 fw-semibold" id="activeFacultySlotsBadge">
                                                    0 free slots
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="noFacultyWarning" class="alert alert-warning py-2 px-3 fs-12 mb-0 d-none mt-2">
                                    <i class="ti ti-alert-triangle me-1"></i> No staff found registered for this curriculum, grade, and subject.
                                </div>
                            </div>
                        </div>

                        <!-- 2. Demo Class Date & 30-Min Slot Picker -->
                        <div class="card border rounded-3 shadow-xs">
                            <div class="card-header bg-white py-2.5 px-3 border-bottom">
                                <span class="fw-bold fs-13 text-dark d-flex align-items-center">
                                    <i class="ti ti-calendar-time me-1.5 text-success"></i> 2. 30-Min Demo Timing
                                </span>
                            </div>
                            <div class="card-body p-3">
                                <div class="mb-3">
                                    <label class="form-label fs-12 fw-bold text-dark mb-1">
                                        Demo Date <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="ti ti-calendar"></i></span>
                                        <input type="date" class="form-control fs-13 fw-semibold" id="demoDateInput" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-1">
                                        <small class="text-primary fw-semibold fs-11" id="demoWeekdayBadge">
                                            <i class="ti ti-clock me-0.5"></i> Day: {{ date('l') }}
                                        </small>
                                        <small class="text-muted fs-11" id="demoAvailabilityIndicator">
                                            Select faculty to check availability
                                        </small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fs-12 fw-bold text-dark mb-1">
                                        Class Time Slot <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="ti ti-clock-hour-4"></i></span>
                                        <select class="form-select fs-13 fw-semibold" id="demoSlotSelect">
                                            @foreach($demo30MinSlots ?? \App\Models\Batch::getDemo30MinSlots() as $ds)
                                                <option value="{{ $ds }}" {{ $ds === '10:00 - 10:30' ? 'selected' : '' }}>
                                                    {{ $ds }} (30 Mins)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <small class="text-muted fs-11 d-block mt-1">
                                        <i class="ti ti-info-circle me-1"></i> Standard 30-min demo class slot (staggered in 15-min intervals).
                                    </small>
                                    <!-- Conflict / Occupied Warning Box -->
                                    <div id="demoConflictAlertBox" class="alert alert-danger py-2 px-3 fs-12 mb-0 mt-2 d-none">
                                        <div class="d-flex align-items-start gap-2">
                                            <i class="ti ti-ban fs-18 text-danger flex-shrink-0 mt-0.5"></i>
                                            <div>
                                                <strong class="d-block text-danger mb-0.5">⚠️ Time Slot Already Occupied!</strong>
                                                <span id="demoConflictAlertMsg">Staff has a scheduled class at this time. Please pick another date or time slot.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Optional Google Meet Link / Real API Status -->
                                <div class="mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label fs-12 fw-bold text-dark mb-0">
                                            Google Meet Link (Optional / Auto-generate)
                                        </label>
                                        @if(\App\Services\GoogleMeetService::hasConnectedGoogleAccount())
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-10 fw-semibold">
                                                <i class="ti ti-circle-check fs-10 me-1"></i> Google API Active
                                            </span>
                                        @else
                                            <a href="{{ route('admin.settings.google') }}" target="_blank" class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-10 fw-semibold text-decoration-none" title="Configure Google API to enable automated Meet room generation">
                                                <i class="ti ti-alert-triangle fs-10 me-1"></i> Connect Google Account
                                            </a>
                                        @endif
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-primary"><i class="ti ti-video"></i></span>
                                        <input type="text" class="form-control fs-12" id="demoMeetLinkInput" placeholder="{{ \App\Services\GoogleMeetService::hasConnectedGoogleAccount() ? 'Leave blank to auto-create room or enter custom link...' : 'Enter Google Meet link (e.g. https://meet.google.com/xxx-yyyy-zzz)' }}">
                                    </div>
                                    <small class="text-muted fs-11 d-block mt-1">
                                        @if(\App\Services\GoogleMeetService::hasConnectedGoogleAccount())
                                            <i class="ti ti-sparkles text-primary me-0.5"></i> Leave empty to auto-generate a real room via Google Calendar API with faculty attendee.
                                        @else
                                            <i class="ti ti-info-circle text-warning me-0.5"></i> Google Calendar not connected. Paste a valid Google Meet URL or <a href="{{ route('admin.settings.google') }}" target="_blank" class="text-primary text-decoration-underline">connect Google API</a>.
                                        @endif
                                    </small>
                                </div>

                                <div>
                                    <label class="form-label fs-12 fw-bold text-dark mb-1">
                                        Demo Notes / Special Topics (Optional)
                                    </label>
                                    <textarea class="form-control form-control-sm fs-12" id="demoNotesInput" rows="2" placeholder="e.g. Focus on Chapter 3, Student wants 1-on-1 demo..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Interactive Faculty Calendar -->
                    <div class="col-lg-7 col-md-12">
                        <div class="card border rounded-3 shadow-xs h-100">
                            <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold fs-13 text-dark d-flex align-items-center">
                                        <i class="ti ti-calendar me-1.5 text-primary"></i> 3. Faculty Weekly Availability Calendar
                                    </span>
                                    <small class="text-muted fs-11 d-block">
                                        Active Tutor: <strong class="text-dark" id="calendarActiveTutorName">Select tutor to view schedule</strong>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-light text-secondary border fs-10" id="calendarTutorCodeBadge"></span>
                                </div>
                            </div>

                            <div class="card-body p-3 d-flex flex-column">
                                <!-- Legend -->
                                <div class="d-flex align-items-center gap-2 fs-11 flex-wrap mb-2 p-1.5 bg-light rounded border">
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge bg-success p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                        <span class="text-success fw-semibold">Available</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge p-1 me-1 rounded-circle" style="width: 8px; height: 8px; background-color: #9333ea;"></span>
                                        <span class="fw-semibold" style="color: #9333ea;">Demo Scheduled</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge p-1 me-1 rounded-circle" style="width: 8px; height: 8px; background-color: #0284c7;"></span>
                                        <span class="fw-semibold" style="color: #0284c7;">30-Min Balance Free</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge bg-danger p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                        <span class="text-danger fw-semibold">Overlap Conflict</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge bg-primary p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                        <span class="text-primary fw-semibold">Batch</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge bg-warning p-1 me-1 rounded-circle" style="width: 8px; height: 8px;"></span>
                                        <span class="text-warning-emphasis fw-semibold">1-on-1</span>
                                    </span>
                                    <span class="d-inline-flex align-items-center">
                                        <span class="badge bg-secondary p-1 me-1 rounded-circle" style="width: 8px; height: 8px; opacity: 0.6;"></span>
                                        <span class="text-muted">Unavailable</span>
                                    </span>
                                </div>

                                <div class="calendar-wrapper border rounded-2 overflow-hidden position-relative bg-white flex-grow-1" style="min-height: 380px;">
                                    <div class="calendar-loading-overlay position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex align-items-center justify-content-center d-none" 
                                         id="calendarLoadingOverlay" style="z-index: 5;">
                                        <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                                        <span class="fs-12 fw-semibold text-dark">Loading faculty schedule...</span>
                                    </div>

                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-bordered table-sm mb-0 align-middle calendar-table text-center" id="demoCalendarTable">
                                            <thead class="table-light sticky-top" style="z-index: 2;">
                                                <tr class="fs-11 text-uppercase text-secondary">
                                                    <th class="py-1.5 px-1" style="width: 95px; min-width: 95px;">
                                                        <i class="ti ti-clock me-0.5"></i>Time
                                                    </th>
                                                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                                        <th class="py-1.5 px-1" style="min-width: 82px;">{{ substr($dayName, 0, 3) }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $commonHours = $commonHours ?? \App\Models\Batch::getCommonHours();
                                                    $demo30MinSlots = $demo30MinSlots ?? \App\Models\Batch::getDemo30MinSlots();
                                                @endphp
                                                @foreach($commonHours as $slot)
                                                    <tr>
                                                        <td class="table-light fw-bold fs-10 text-secondary py-1 text-nowrap">
                                                            {{ $slot }}
                                                        </td>
                                                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                                            <td class="calendar-cell p-0.5" 
                                                                data-day="{{ $dayName }}" 
                                                                data-slot="{{ $slot }}">
                                                                <div class="slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable" style="min-height: 34px;">
                                                                    <span class="slot-text text-muted fs-10">Select Tutor</span>
                                                                </div>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light-subtle py-2.5 px-4 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap fs-12">
                    <span class="text-muted">Summary:</span>
                    <span class="badge bg-white text-dark border fw-bold" id="footerSummarySubject">Subject</span>
                    <span class="badge bg-white text-primary border fw-semibold" id="footerSummaryTutor">Tutor: None</span>
                    <span class="badge bg-white text-success border fw-semibold" id="footerSummaryTiming">Date & Time: Not Selected</span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3 fw-semibold" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm d-inline-flex align-items-center" id="btnSubmitGenerateDemo">
                        <i class="ti ti-video-plus me-1.5 fs-16"></i> Generate Google Meet Link
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Demo Class Scheduled Success Modal (Modern In-Page Popup) -->
<div class="modal fade" id="demoClassSuccessModal" tabindex="-1" aria-labelledby="demoClassSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 490px;">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="modal-header border-0 bg-success-subtle py-3 px-3.5 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-circle bg-success text-white d-flex align-items-center justify-content-center shadow-xs" style="width: 32px; height: 32px;">
                        <i class="ti ti-video fs-16"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0 fs-15" id="demoClassSuccessModalLabel">
                            Demo Class Scheduled Successfully!
                        </h6>
                        <small class="text-success fw-semibold fs-11">Google Meet link generated and ready to use</small>
                    </div>
                </div>
                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <div class="modal-body p-3.5">
                <!-- Success icon & message -->
                <div class="text-center py-2 mb-3">
                    <div class="avatar avatar-xl rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center shadow-xs" style="width: 58px; height: 58px; background-color: #dcfce7;">
                        <i class="ti ti-circle-check fs-32 text-success"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" id="successModalSubjectTitle">Demo Class Scheduled</h5>
                    <p class="text-muted fs-13 mb-0" id="successModalDescription">30-min demo class has been scheduled successfully.</p>
                </div>

                <!-- Session summary card -->
                <div class="card border rounded-3 bg-light-subtle mb-3 p-3 shadow-none">
                    <div class="row g-2.5 fs-12">
                        <div class="col-6">
                            <span class="text-muted d-block fs-11 text-uppercase fw-semibold mb-0.5">Student</span>
                            <span class="fw-bold text-dark d-block text-truncate">{{ $enquiry->student_name }}</span>
                            <div class="text-muted fs-11">{{ $enquiry->curriculum }} (Grade {{ $enquiry->grade }})</div>
                        </div>
                        <div class="col-6">
                            <span class="text-muted d-block fs-11 text-uppercase fw-semibold mb-0.5">Assigned Tutor</span>
                            <span class="fw-bold text-dark d-block text-truncate" id="successModalTutor">-</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-10 fw-semibold" id="successModalTutorCode">Tutor</span>
                        </div>
                        <div class="col-12 pt-2 border-top">
                            <span class="text-muted d-block fs-11 text-uppercase fw-semibold mb-0.5">Scheduled Date & Time</span>
                            <div class="d-flex align-items-center gap-1.5 text-success fw-bold fs-13" id="successModalTiming">
                                <i class="ti ti-calendar-event fs-16"></i>
                                <span>-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Notification Status Alert -->
                <div id="successModalWhatsAppCard" class="card border border-success-subtle bg-success-subtle mb-3 p-2.5 shadow-none rounded-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-xs rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                <i class="ti ti-brand-whatsapp fs-16"></i>
                            </span>
                            <div>
                                <span class="fw-bold text-dark d-block fs-12" id="successModalWhatsAppTitle">WhatsApp Notification Sent</span>
                                <small class="text-success fw-medium fs-11" id="successModalWhatsAppSubtitle">Demo link sent to student WhatsApp: {{ $enquiry->whatsapp_number ?? '-' }}</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-xs btn-outline-success fw-bold d-inline-flex align-items-center gap-1 send-demo-whatsapp-btn" id="successModalWhatsAppResendBtn" data-demo-id="" data-subject="">
                            <i class="ti ti-refresh fs-12"></i> Resend
                        </button>
                    </div>
                </div>

                <!-- Google Meet Link Box -->
                <div class="border rounded-3 p-3 bg-white shadow-xs">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                        <label class="form-label fs-12 fw-bold text-dark mb-0 d-flex align-items-center gap-1">
                            <i class="ti ti-brand-google fs-15 text-primary"></i> Google Meet Link
                        </label>
                    </div>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control form-control-sm fs-12 font-monospace fw-semibold bg-light text-dark" id="successModalMeetLinkInput" readonly value="" onclick="this.select()">
                        <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3 fw-semibold" type="button" id="successModalCopyBtn">
                            <i class="ti ti-copy fs-14" id="successModalCopyIcon"></i>
                            <span id="successModalCopyText">Copy Link</span>
                        </button>
                    </div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-1">
                        <small class="text-muted fs-11"><i class="ti ti-info-circle me-0.5"></i> Share link with student and tutor.</small>
                        <a href="#" target="_blank" id="successModalJoinBtn" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 fw-bold px-3 py-1 fs-12 shadow-xs">
                            <i class="ti ti-video fs-14"></i> Join Meeting
                        </a>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light-subtle py-2.5 px-3.5 border-top d-flex align-items-center justify-content-end">
                <button type="button" class="btn btn-secondary btn-sm px-4 fw-semibold" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Demo Class Alert / Notification Modal (No Browser Popups) -->
<div class="modal fade" id="demoClassAlertModal" tabindex="-1" aria-labelledby="demoClassAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg text-center p-3 rounded-3">
            <div class="modal-header border-0 pb-0 justify-content-end p-0 mb-1">
                <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <div class="modal-body pt-0 pb-3">
                <div id="demoAlertIconWrap" class="avatar avatar-xl rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background-color: #fee2e2;">
                    <i id="demoAlertIcon" class="ti ti-alert-triangle fs-28 text-danger"></i>
                </div>
                <h5 class="fw-bold mb-2 text-dark fs-16" id="demoAlertTitle">Notice</h5>
                <p class="text-muted fs-13 mb-0" id="demoAlertMessage"></p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center">
                <button type="button" class="btn btn-primary btn-sm px-4 fw-semibold" data-bs-dismiss="modal" style="min-width: 100px;">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Calendar & Demo Slot Styling */
.calendar-table th, .calendar-table td {
    vertical-align: middle;
}
.slot-box {
    min-height: 34px;
    font-size: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease-in-out;
}
.slot-faculty-available {
    background-color: #f0fdf4 !important;
    border: 1px solid #86efac !important;
    color: #15803d !important;
    cursor: pointer;
}
.slot-faculty-available:hover {
    background-color: #dcfce7 !important;
    border-color: #22c55e !important;
    transform: scale(1.02);
}
.slot-faculty-available .slot-text {
    color: #15803d !important;
    font-weight: 700;
}
.slot-faculty-unavailable {
    background-color: #f8fafc !important;
    border: 1px dashed #cbd5e1 !important;
    color: #94a3b8 !important;
    cursor: not-allowed;
    opacity: 0.85;
}
.slot-faculty-unavailable .slot-text {
    color: #94a3b8 !important;
}
.slot-occupied-batch {
    background-color: #eff6ff !important;
    border: 1px solid #93c5fd !important;
    color: #1d4ed8 !important;
    cursor: not-allowed;
}
.slot-occupied-batch .slot-text {
    color: #1e40af !important;
    font-weight: 700;
}
.slot-occupied-tuition {
    background-color: #fff8e1 !important;
    border: 1px solid #ffe082 !important;
    color: #f57f17 !important;
    cursor: not-allowed;
}
.slot-occupied-tuition .slot-text {
    color: #f57f17 !important;
    font-weight: 600;
}
.slot-selected-demo {
    background-color: #198754 !important;
    border: 1px solid #146c43 !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(25, 135, 84, 0.4);
}
.slot-selected-demo .slot-text {
    color: #ffffff !important;
    font-weight: 700;
}
.slot-occupied-overlap {
    background-color: #fef2f2 !important;
    border: 1px solid #fca5a5 !important;
    color: #b91c1c !important;
    cursor: not-allowed;
}
.slot-occupied-overlap .slot-text {
    color: #b91c1c !important;
    font-weight: 700;
}
.slot-stagger-overlapped {
    background-color: #fff7ed !important;
    border: 1.5px dashed #fb923c !important;
    color: #c2410c !important;
    cursor: pointer;
    transition: all 0.15s ease-in-out;
}
.slot-stagger-overlapped:hover {
    background-color: #ffedd5 !important;
    border-color: #ea580c !important;
    transform: scale(1.02);
}
.slot-stagger-overlapped .slot-text {
    color: #c2410c !important;
    font-weight: 700;
}
.slot-split-wrap {
    min-height: 38px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding: 1px;
    width: 100%;
}
.slot-sub-item {
    border-radius: 4px;
    padding: 2px 4px;
    font-size: 8.5px;
    line-height: 1.15;
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-decoration: none;
    transition: all 0.15s ease-in-out;
}
.slot-sub-demo {
    background-color: #f3e8ff !important;
    border: 1px solid #d8b4fe !important;
    color: #6b21a8 !important;
    cursor: default;
}
.slot-sub-demo strong {
    color: #581c87;
}
.slot-sub-balance {
    background-color: #e0f2fe !important;
    border: 1px dashed #38bdf8 !important;
    color: #0369a1 !important;
    cursor: pointer;
}
.slot-sub-balance:hover {
    background-color: #bae6fd !important;
    border-color: #0284c7 !important;
    transform: scale(1.02);
}
.slot-sub-balance.selected,
.slot-sub-item.selected {
    background-color: #198754 !important;
    border: 1px solid #146c43 !important;
    color: #ffffff !important;
    font-weight: 700;
}
.slot-sub-available {
    background-color: #f0fdf4 !important;
    border: 1px solid #bbf7d0 !important;
    color: #166534 !important;
    cursor: pointer;
}
.slot-sub-available:hover {
    background-color: #dcfce7 !important;
    border-color: #22c55e !important;
    transform: scale(1.02);
}
.faculty-pick-card {
    cursor: pointer;
    transition: all 0.15s ease-in-out;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 10px;
    background-color: #ffffff;
}
.faculty-pick-card:hover {
    border-color: #93c5fd;
    background-color: #f8fafc;
}
.faculty-pick-card.active {
    border-color: #0d6efd !important;
    background-color: #eff6ff !important;
    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const followupWrap = document.getElementById('statusFollowupWrap');
    const followupNote = document.getElementById('statusFollowupNote');
    const followupDate = document.getElementById('statusNextDate');
    const statusChangeForm = document.getElementById('statusChangeForm');
    const confirmCompleteModalEl = document.getElementById('confirmCompleteModal');
    const confirmCompleteModalBtn = document.getElementById('confirmCompleteModalBtn');
    
    let confirmModalInstance = null;
    if (confirmCompleteModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        confirmModalInstance = new bootstrap.Modal(confirmCompleteModalEl);
    }

    let isCompletedConfirmed = false;

    if (statusChangeForm && statusSelect) {
        statusChangeForm.addEventListener('submit', function(e) {
            const currentStatus = "{{ $enquiry->status }}";
            const newStatus = statusSelect.value;

            // If changing to 'completed' and not already confirmed
            if (newStatus === 'completed' && currentStatus !== 'completed' && !isCompletedConfirmed) {
                e.preventDefault();
                if (confirmModalInstance) {
                    confirmModalInstance.show();
                } else if (confirmCompleteModalEl && typeof $ !== 'undefined') {
                    $(confirmCompleteModalEl).modal('show');
                } else if (confirm('Are you sure you want to mark this enquiry as Completed? An application link will be sent to the student via WhatsApp.')) {
                    isCompletedConfirmed = true;
                    statusChangeForm.submit();
                }
                return false;
            }
        });

        if (confirmCompleteModalBtn) {
            confirmCompleteModalBtn.addEventListener('click', function() {
                isCompletedConfirmed = true;
                confirmCompleteModalBtn.disabled = true;
                confirmCompleteModalBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Updating & Sending...';
                if (confirmModalInstance) {
                    confirmModalInstance.hide();
                } else if (confirmCompleteModalEl && typeof $ !== 'undefined') {
                    $(confirmCompleteModalEl).modal('hide');
                }
                statusChangeForm.submit();
            });
        }
    }

    function toggleStatusFollowup() {
        if (!statusSelect || !followupWrap) return;
        const currentEnquiryStatus = "{{ $enquiry->status }}";
        if (statusSelect.value === 'followup' && currentEnquiryStatus !== 'followup') {
            followupWrap.style.display = 'block';
            if (followupNote) followupNote.disabled = false;
            if (followupDate) followupDate.disabled = false;
        } else {
            followupWrap.style.display = 'none';
            if (followupNote) {
                followupNote.disabled = true;
                followupNote.value = '';
            }
            if (followupDate) {
                followupDate.disabled = true;
            }
        }
    }

    if (statusSelect && followupWrap) {
        statusSelect.addEventListener('change', toggleStatusFollowup);
        toggleStatusFollowup();
    }

    const copyBtn = document.getElementById('copyAppUrlBtn');
    const urlInput = document.getElementById('applicationUrlInput');
    if (copyBtn && urlInput) {
        copyBtn.addEventListener('click', function() {
            urlInput.select();
            urlInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(urlInput.value).then(function() {
                const originalHtml = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="ti ti-check fs-14"></i> Copied!';
                copyBtn.classList.remove('btn-outline-secondary');
                copyBtn.classList.add('btn-success', 'text-white');
                setTimeout(function() {
                    copyBtn.innerHTML = originalHtml;
                    copyBtn.classList.remove('btn-success', 'text-white');
                    copyBtn.classList.add('btn-outline-secondary');
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
            });
        });
    }

    const copyDemoBtn = document.getElementById('copyDemoSelectionUrlBtn');
    const demoUrlInput = document.getElementById('demoSelectionUrlInput');
    if (copyDemoBtn && demoUrlInput) {
        copyDemoBtn.addEventListener('click', function() {
            demoUrlInput.select();
            demoUrlInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(demoUrlInput.value).then(function() {
                const originalHtml = copyDemoBtn.innerHTML;
                copyDemoBtn.innerHTML = '<i class="ti ti-check fs-14"></i> Copied!';
                copyDemoBtn.classList.remove('btn-outline-secondary');
                copyDemoBtn.classList.add('btn-success', 'text-white');
                setTimeout(function() {
                    copyDemoBtn.innerHTML = originalHtml;
                    copyDemoBtn.classList.remove('btn-success', 'text-white');
                    copyDemoBtn.classList.add('btn-outline-secondary');
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy demo url: ', err);
            });
        });
    }

    // Event Delegation: Copy Student Demo Booking Page URL
    document.addEventListener('click', function(e) {
        const copyBtn = e.target.closest('.copy-booking-url-btn');
        if (!copyBtn) return;
        const url = copyBtn.getAttribute('data-url') || '';
        if (!url) return;
        navigator.clipboard.writeText(url).then(function() {
            const originalHtml = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="ti ti-check fs-14"></i> Copied!';
            copyBtn.classList.remove('btn-outline-secondary');
            copyBtn.classList.add('btn-success', 'text-white');
            setTimeout(function() {
                copyBtn.innerHTML = originalHtml;
                copyBtn.classList.remove('btn-success', 'text-white');
                copyBtn.classList.add('btn-outline-secondary');
            }, 2000);
        }).catch(function(err) {
            console.error('Failed to copy booking url: ', err);
        });
    });

    // Event Delegation: Send Student Demo Booking Link to Student WhatsApp via MSG91 (demo_time_picker_link_for_student)
    document.addEventListener('click', function(e) {
        const waBtn = e.target.closest('.send-student-booking-whatsapp-btn');
        if (!waBtn) return;

        const url = waBtn.getAttribute('data-url') || '';
        const subject = waBtn.getAttribute('data-subject') || '';
        const originalHtml = waBtn.innerHTML;

        waBtn.disabled = true;
        waBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Sending...';

        fetch(`${appBasePath}/admin/enquiry/${enquiryId}/send-demo-booking-whatsapp`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                url: url,
                subject: subject
            })
        })
        .then(res => res.json())
        .then(data => {
            waBtn.disabled = false;
            if (data.success) {
                waBtn.innerHTML = '<i class="ti ti-check me-1"></i>Sent!';
                waBtn.classList.remove('btn-outline-success');
                waBtn.classList.add('btn-success', 'text-white');
                setTimeout(() => {
                    waBtn.innerHTML = originalHtml;
                    waBtn.classList.remove('text-white');
                }, 3000);
                showDemoAlert(data.message || 'Demo booking link sent successfully via WhatsApp!', 'WhatsApp Sent', 'success');
            } else {
                waBtn.innerHTML = originalHtml;
                showDemoAlert(data.error || 'Failed to send WhatsApp message.', 'Dispatch Failed', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            waBtn.disabled = false;
            waBtn.innerHTML = originalHtml;
            showDemoAlert('Network error occurred while sending WhatsApp message.', 'Network Error', 'danger');
        });
    });

    // ==========================================
    // DEMO CLASS & GOOGLE MEET LINK POPUP LOGIC
    // ==========================================
    const demoModalEl = document.getElementById('generateDemoClassModal');
    let demoModal = null;
    if (demoModalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        demoModal = new bootstrap.Modal(demoModalEl);
    }

    const modalSubjectBadge = document.getElementById('modalSubjectBadge');
    const modalSubjectHint = document.getElementById('modalSubjectHint');
    const demoTargetSubject = document.getElementById('demoTargetSubject');
    const demoSelectedFacultyId = document.getElementById('demoSelectedFacultyId');
    const facultyCountBadge = document.getElementById('facultyCountBadge');
    const facultyLoadingSpinner = document.getElementById('facultyLoadingSpinner');
    const facultyDropdownSection = document.getElementById('facultyDropdownSection');
    const demoFacultySelect = document.getElementById('demoFacultySelect');
    const activeFacultyInfoCard = document.getElementById('activeFacultyInfoCard');
    const activeFacultyAvatar = document.getElementById('activeFacultyAvatar');
    const activeFacultyName = document.getElementById('activeFacultyName');
    const activeFacultyMeta = document.getElementById('activeFacultyMeta');
    const activeFacultySlotsBadge = document.getElementById('activeFacultySlotsBadge');
    const noFacultyWarning = document.getElementById('noFacultyWarning');
    const demoDateInput = document.getElementById('demoDateInput');
    const demoWeekdayBadge = document.getElementById('demoWeekdayBadge');
    const demoSlotSelect = document.getElementById('demoSlotSelect');
    const demoMeetLinkInput = document.getElementById('demoMeetLinkInput');
    const demoNotesInput = document.getElementById('demoNotesInput');
    const calendarActiveTutorName = document.getElementById('calendarActiveTutorName');
    const calendarTutorCodeBadge = document.getElementById('calendarTutorCodeBadge');
    const calendarLoadingOverlay = document.getElementById('calendarLoadingOverlay');
    const demoCalendarTable = document.getElementById('demoCalendarTable');
    const demoAvailabilityIndicator = document.getElementById('demoAvailabilityIndicator');
    const demoConflictAlertBox = document.getElementById('demoConflictAlertBox');
    const demoConflictAlertMsg = document.getElementById('demoConflictAlertMsg');
    const footerSummarySubject = document.getElementById('footerSummarySubject');
    const footerSummaryTutor = document.getElementById('footerSummaryTutor');
    const footerSummaryTiming = document.getElementById('footerSummaryTiming');
    const btnSubmitGenerateDemo = document.getElementById('btnSubmitGenerateDemo');

    let currentFacultySchedule = null;
    let facultyCache = {};
    let scheduleCache = {};
    const enquiryId = "{{ $enquiry->id }}";
    const csrfToken = "{{ csrf_token() }}";

    // Dynamically detect base application path (supports live subdirectories like /Radiclestudy/ as well as root domains)
    const appBasePath = (function() {
        const path = window.location.pathname;
        const idx = path.indexOf('/admin/');
        if (idx !== -1) {
            return path.substring(0, idx);
        }
        try {
            const u = new URL("{{ url('/') }}");
            return u.pathname.replace(/\/+$/, '');
        } catch(e) {
            return '';
        }
    })();

    // Day names mapping
    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    // Event Delegation: Open Demo Modal
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.open-generate-demo-modal');
        if (!btn) return;

        if ("{{ $enquiry->status }}" !== 'followup') {
            e.preventDefault();
            e.stopImmediatePropagation();
            return false;
        }

        const subject = btn.getAttribute('data-subject') || '';
        const prefFacultyId = btn.getAttribute('data-faculty-id') || '';
        const prefDate = btn.getAttribute('data-date') || '';
        const prefSlot = btn.getAttribute('data-slot') || '';
        const prefLink = btn.getAttribute('data-link') || '';

        // Immediately prepare modal data and initiate matching faculty fetch
        if (subject) {
            setupDemoModalData(subject, prefFacultyId, prefDate, prefSlot, prefLink);
        }

        // If the button does not have data-bs-toggle, trigger modal open via JS
        if (!btn.hasAttribute('data-bs-toggle')) {
            openDemoModal(subject, prefFacultyId, prefDate, prefSlot, prefLink);
        }
    });

    if (demoModalEl) {
        demoModalEl.addEventListener('show.bs.modal', function(event) {
            if ("{{ $enquiry->status }}" !== 'followup') {
                event.preventDefault();
                return;
            }
            const relTarget = event.relatedTarget;
            const btn = relTarget ? (relTarget.closest ? relTarget.closest('.open-generate-demo-modal') : relTarget) : null;
            if (btn && btn.getAttribute) {
                const subject = btn.getAttribute('data-subject') || '';
                const prefFacultyId = btn.getAttribute('data-faculty-id') || '';
                const prefDate = btn.getAttribute('data-date') || '';
                const prefSlot = btn.getAttribute('data-slot') || '';
                const prefLink = btn.getAttribute('data-link') || '';
                if (subject) {
                    setupDemoModalData(subject, prefFacultyId, prefDate, prefSlot, prefLink);
                }
            }
        });
    }



    // Event Delegation: Copy Meet Link
    document.addEventListener('click', function(e) {
        const copyMeetBtn = e.target.closest('.copy-meet-link-btn');
        if (!copyMeetBtn) return;

        const link = copyMeetBtn.getAttribute('data-link');
        if (!link) return;

        navigator.clipboard.writeText(link).then(function() {
            const origHtml = copyMeetBtn.innerHTML;
            copyMeetBtn.innerHTML = '<i class="ti ti-check fs-14"></i> Copied!';
            copyMeetBtn.classList.remove('btn-outline-secondary');
            copyMeetBtn.classList.add('btn-success', 'text-white');
            setTimeout(function() {
                copyMeetBtn.innerHTML = origHtml;
                copyMeetBtn.classList.remove('btn-success', 'text-white');
                copyMeetBtn.classList.add('btn-outline-secondary');
            }, 2000);
        }).catch(function(err) {
            console.error('Failed copying: ', err);
        });
    }

);

    // Event Delegation: Send / Resend Demo Meeting Link via WhatsApp
    document.addEventListener('click', function(e) {
        const waBtn = e.target.closest('.send-demo-whatsapp-btn');
        if (!waBtn) return;

        const demoId = waBtn.getAttribute('data-demo-id');
        const subject = waBtn.getAttribute('data-subject') || '';

        if (!demoId) {
            showDemoAlert('Demo class ID is missing. Please refresh the page.', 'Error', 'danger');
            return;
        }

        const originalHtml = waBtn.innerHTML;
        waBtn.disabled = true;
        waBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Sending...';

        fetch(`${appBasePath}/admin/enquiry/${enquiryId}/demo-class/${demoId}/send-whatsapp`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            waBtn.disabled = false;
            if (data.success) {
                waBtn.innerHTML = '<i class="ti ti-check fs-14 text-white"></i> Sent!';
                waBtn.classList.remove('btn-outline-success');
                waBtn.classList.add('btn-success', 'text-white');
                showDemoAlert(data.message, 'WhatsApp Sent Successfully', 'success');
                setTimeout(() => {
                    waBtn.innerHTML = originalHtml;
                    waBtn.classList.remove('btn-success', 'text-white');
                    waBtn.classList.add('btn-outline-success');
                }, 3000);
            } else {
                waBtn.innerHTML = originalHtml;
                showDemoAlert(data.error || 'Failed to send WhatsApp message.', 'WhatsApp Delivery Failed', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            waBtn.disabled = false;
            waBtn.innerHTML = originalHtml;
            showDemoAlert('A network error occurred while communicating with WhatsApp gateway.', 'Network Error', 'danger');
        });
    }

);

    // Event Delegation: Cancel Demo Class Link
    document.addEventListener('click', function(e) {
        const cancelBtn = e.target.closest('.cancel-demo-link-btn');
        if (!cancelBtn) return;

        const demoId = cancelBtn.getAttribute('data-demo-id');
        const subject = cancelBtn.getAttribute('data-subject');

        const executeCancel = function() {
            cancelBtn.disabled = true;
            cancelBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

            fetch(`${appBasePath}/admin/enquiry/${enquiryId}/demo-class/${demoId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Revert container back to "Generate Demo Link" button if status is followup
                    const actionBox = document.querySelector(`.demo-action-container[data-subject="${subject}"]`) ||
                                      document.querySelector(`[data-subject="${subject}"] .demo-action-container`);
                    if (actionBox) {
                        const canGenerateDemo = "{{ $enquiry->status }}" === 'followup';
                        actionBox.innerHTML = canGenerateDemo ? `
                            <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 send-student-booking-whatsapp-btn"
                                        data-url="${appBasePath}/demo/timeselection/{{ $enquiry->token }}?subject=${encodeURIComponent(subject)}"
                                        data-subject="${subject}"
                                        title="Send Demo Time Picker Link to Student WhatsApp">
                                    <i class="ti ti-brand-whatsapp fs-14"></i> Student Booking Page
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 copy-booking-url-btn"
                                        data-url="${appBasePath}/demo/timeselection/{{ $enquiry->token }}?subject=${encodeURIComponent(subject)}"
                                        title="Copy Student Demo Booking Link">
                                    <i class="ti ti-copy fs-14"></i> Copy Link
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 fw-semibold px-2.5 py-1 fs-12 open-generate-demo-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#generateDemoClassModal"
                                        data-subject="${subject}">
                                    <i class="ti ti-link fs-14"></i> Generate Demo Link
                                </button>
                            </div>
                        ` : '';
                    }
                    showDemoAlert(data.message || `30-min demo class for ${subject} has been cancelled. Cancellation notifications sent to student and tutor via WhatsApp.`, 'Demo Class Cancelled', 'success');
                } else {
                    showDemoAlert(data.message || 'Failed to cancel demo class.', 'Cancellation Failed', 'danger');
                    cancelBtn.disabled = false;
                    cancelBtn.innerHTML = '<i class="ti ti-trash fs-14"></i>';
                }
            })
            .catch(err => {
                console.error(err);
                showDemoAlert('Network error while cancelling demo class.', 'Network Error', 'danger');
                cancelBtn.disabled = false;
                cancelBtn.innerHTML = '<i class="ti ti-trash fs-14"></i>';
            });
        };

        if (typeof window.commonConfirm === 'function') {
            window.commonConfirm({
                title: 'Cancel Demo Class',
                message: `Are you sure you want to cancel the scheduled 30-min demo class for "${subject}"? This action cannot be undone.`,
                confirmText: '<i class="ti ti-trash me-1"></i> Yes, Cancel Demo',
                confirmBtnClass: 'btn-danger',
                iconClass: 'ti ti-trash text-danger',
                onConfirm: executeCancel
            });
        } else if (confirm(`Are you sure you want to cancel the scheduled 30-min demo class for ${subject}?`)) {
            executeCancel();
        }
    });

    function setupDemoModalData(subject, prefFacultyId, prefDate, prefSlot, prefLink) {
        if (!subject) return;

        if (demoTargetSubject) demoTargetSubject.value = subject;
        if (modalSubjectBadge) modalSubjectBadge.textContent = subject;
        if (modalSubjectHint) modalSubjectHint.textContent = subject;
        if (footerSummarySubject) footerSummarySubject.textContent = subject;

        // Set Date
        const todayStr = new Date().toISOString().split('T')[0];
        const selectedDate = prefDate || todayStr;
        if (demoDateInput) {
            demoDateInput.value = selectedDate;
            updateWeekdayDisplay(selectedDate);
        }

        // Set Slot
        if (prefSlot && demoSlotSelect) {
            if (demoSlotSelect.querySelector(`option[value="${prefSlot}"]`)) {
                demoSlotSelect.value = prefSlot;
            } else {
                const halves = getHalfSlots(prefSlot);
                if (halves && demoSlotSelect.querySelector(`option[value="${halves.half1}"]`)) {
                    demoSlotSelect.value = halves.half1;
                }
            }
        }

        // Set Custom / Existing Meet Link
        if (demoMeetLinkInput) {
            demoMeetLinkInput.value = prefLink || '';
        }
        updateFooterSummary();

        // Clear active tutor
        if (demoSelectedFacultyId) demoSelectedFacultyId.value = '';
        currentFacultySchedule = null;
        if (activeFacultyInfoCard) activeFacultyInfoCard.classList.add('d-none');
        if (calendarActiveTutorName) calendarActiveTutorName.textContent = 'Please select a tutor from the dropdown';
        if (calendarTutorCodeBadge) calendarTutorCodeBadge.textContent = '';
        if (footerSummaryTutor) footerSummaryTutor.textContent = 'Tutor: None';
        if (demoConflictAlertBox) demoConflictAlertBox.classList.add('d-none');
        if (demoSlotSelect) demoSlotSelect.classList.remove('is-invalid');
        if (demoDateInput) demoDateInput.classList.remove('is-invalid');
        btnSubmitGenerateDemo.disabled = false;
        btnSubmitGenerateDemo.classList.remove('disabled', 'btn-secondary', 'btn-danger');
        btnSubmitGenerateDemo.classList.add('btn-primary');
        btnSubmitGenerateDemo.innerHTML = '<i class="ti ti-video-plus me-1.5 fs-16"></i> Generate Google Meet Link';
        resetCalendarTable();

        // Fetch matching faculties for this subject
        loadMatchingFaculties(subject, prefFacultyId);
    }

    function openDemoModal(subject, prefFacultyId, prefDate, prefSlot, prefLink) {
        if (!demoModalEl) return;
        setupDemoModalData(subject, prefFacultyId, prefDate, prefSlot, prefLink);

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const inst = bootstrap.Modal.getOrCreateInstance(demoModalEl);
            inst.show();
        } else if (typeof $ !== 'undefined' && typeof $(demoModalEl).modal === 'function') {
            $(demoModalEl).modal('show');
        }
    }

    let currentFacultyFetchSeq = 0;

    function loadMatchingFaculties(subject, prefFacultyId) {
        const fetchSeq = ++currentFacultyFetchSeq;

        facultyLoadingSpinner.classList.remove('d-none');
        if (facultyDropdownSection) facultyDropdownSection.classList.add('d-none');
        if (activeFacultyInfoCard) activeFacultyInfoCard.classList.add('d-none');
        noFacultyWarning.classList.add('d-none');
        facultyCountBadge.textContent = 'Loading...';
        demoFacultySelect.innerHTML = '<option value="">-- Select Matching Faculty / Tutor --</option>';

        const url = `${appBasePath}/admin/enquiry/${enquiryId}/matching-faculties?subject=` + encodeURIComponent(subject);

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
            .then(res => {
                if (!res.ok) {
                    throw new Error(`Server returned status ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (fetchSeq !== currentFacultyFetchSeq) {
                    return; // Outdated response, discard
                }

                facultyLoadingSpinner.classList.add('d-none');
                demoFacultySelect.innerHTML = '<option value="">-- Select Matching Faculty / Tutor --</option>';

                if (data.success && Array.isArray(data.faculties) && data.faculties.length > 0) {
                    // Client-side deduplication by normalized name or code or id
                    const seenKeys = new Set();
                    const uniqueFaculties = data.faculties.filter(fac => {
                        const nameKey = (fac.name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                        const codeKey = (fac.faculty_code || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                        const key = nameKey || codeKey || String(fac.id);
                        if (seenKeys.has(key)) {
                            return false;
                        }
                        seenKeys.add(key);
                        return true;
                    });

                    facultyCountBadge.textContent = `${uniqueFaculties.length} available`;
                    if (facultyDropdownSection) facultyDropdownSection.classList.remove('d-none');

                    uniqueFaculties.forEach(fac => {
                        const opt = document.createElement('option');
                        opt.value = fac.id;
                        const matchPrefix = fac.match_level === 'all' ? '• ' : '✓ ';
                        const badgeSuffix = fac.match_level === 'all' ? ' (All Staff)' : (fac.match_level === 'curriculum' ? ' (Grade Staff)' : '');
                        opt.textContent = `${matchPrefix}${fac.name} (${fac.faculty_code})${badgeSuffix}${fac.qualification ? ' - ' + fac.qualification : ''}`;
                        opt.setAttribute('data-name', fac.name || fac.faculty_code);
                        opt.setAttribute('data-code', fac.faculty_code || '');
                        opt.setAttribute('data-qual', fac.qualification || 'Tutor');
                        opt.setAttribute('data-slots', fac.available_count || 0);
                        demoFacultySelect.appendChild(opt);
                    });

                    // Select preferred faculty or first
                    if (prefFacultyId && demoFacultySelect.querySelector(`option[value="${prefFacultyId}"]`)) {
                        demoFacultySelect.value = prefFacultyId;
                    } else if (uniqueFaculties.length > 0) {
                        demoFacultySelect.selectedIndex = 1;
                    }

                    demoFacultySelect.dispatchEvent(new Event('change'));
                } else {
                    facultyCountBadge.textContent = '0 available';
                    noFacultyWarning.classList.remove('d-none');
                    noFacultyWarning.innerHTML = '<i class="ti ti-alert-triangle me-1"></i> No staff found registered for this curriculum, grade, and subject.';
                }
            })
            .catch(err => {
                if (fetchSeq !== currentFacultyFetchSeq) return;
                console.error('Error loading faculties:', err);
                facultyLoadingSpinner.classList.add('d-none');
                facultyCountBadge.textContent = 'Error';
                noFacultyWarning.classList.remove('d-none');
                noFacultyWarning.textContent = 'Error loading faculty list. Please refresh or try again.';
            });
    }



    demoFacultySelect.addEventListener('change', function() {
        const facId = this.value;
        if (!facId) {
            demoSelectedFacultyId.value = '';
            if (activeFacultyInfoCard) activeFacultyInfoCard.classList.add('d-none');
            calendarActiveTutorName.textContent = 'Please select a tutor from dropdown';
            calendarTutorCodeBadge.textContent = '';
            footerSummaryTutor.textContent = 'Tutor: None';
            resetCalendarTable();
            checkSelectedSlotAvailability();
            return;
        }

        const selectedOpt = this.options[this.selectedIndex];
        const facName = selectedOpt ? (selectedOpt.getAttribute('data-name') || '') : '';
        const facCode = selectedOpt ? (selectedOpt.getAttribute('data-code') || '') : '';
        const facQual = selectedOpt ? (selectedOpt.getAttribute('data-qual') || '') : '';
        const facSlots = selectedOpt ? (selectedOpt.getAttribute('data-slots') || '0') : '0';

        demoSelectedFacultyId.value = facId;
        if (activeFacultyInfoCard) {
            activeFacultyInfoCard.classList.remove('d-none');
            if (activeFacultyAvatar) activeFacultyAvatar.textContent = (facName.charAt(0) || 'F').toUpperCase();
            if (activeFacultyName) activeFacultyName.textContent = facName;
            if (activeFacultyMeta) activeFacultyMeta.textContent = `${facCode} • ${facQual}`;
            if (activeFacultySlotsBadge) activeFacultySlotsBadge.textContent = `${facSlots} free slots`;
        }

        calendarActiveTutorName.textContent = `${facName} (${facCode})`;
        calendarTutorCodeBadge.textContent = facCode;
        footerSummaryTutor.textContent = `Tutor: ${facName}`;

        loadFacultyCalendarSchedule(facId);
    });

    function loadFacultyCalendarSchedule(facultyId) {
        if (!facultyId) return;
        calendarLoadingOverlay.classList.remove('d-none');

        if (scheduleCache[facultyId]) {
            currentFacultySchedule = scheduleCache[facultyId];
            applyCalendarSchedule(currentFacultySchedule);
            syncCalendarHighlight();
            calendarLoadingOverlay.classList.add('d-none');
            updateSlotSelectOptions();
            checkSelectedSlotAvailability();
            return;
        }

        const schedUrl = `${appBasePath}/api/faculty/${facultyId}/schedule`;

        fetch(schedUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
            .then(res => {
                if (!res.ok) throw new Error(`Status ${res.status}`);
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    scheduleCache[facultyId] = data;
                    currentFacultySchedule = data;
                    applyCalendarSchedule(data);
                    syncCalendarHighlight();
                } else {
                    console.error('Failed to load schedule: ', data.message);
                }
            })
            .catch(err => {
                console.error('Failed to fetch faculty schedule:', err);
            })
            .finally(() => {
                calendarLoadingOverlay.classList.add('d-none');
                updateSlotSelectOptions();
                checkSelectedSlotAvailability();
            });
    }



    function getHalfSlots(hourSlot) {
        const parts = (hourSlot || '').split('-');
        if (parts.length < 2) return null;
        const startStr = parts[0].trim();
        const endStr = parts[1].trim();

        const [sH, sM] = startStr.split(':').map(Number);
        const startMinutes = sH * 60 + sM;
        const midMinutes = startMinutes + 30;

        const midH = String(Math.floor(midMinutes / 60)).padStart(2, '0');
        const midM = String(midMinutes % 60).padStart(2, '0');
        const midStr = `${midH}:${midM}`;

        return {
            half1: `${startStr} - ${midStr}`,
            half2: `${midStr} - ${endStr}`,
            start: startStr,
            mid: midStr,
            end: endStr
        };
    }

    function isIntervalOverlap(slotA, slotB) {
        const pA = (slotA || '').split('-');
        const pB = (slotB || '').split('-');
        if (pA.length < 2 || pB.length < 2) return false;
        const [aStart, aEnd] = [pA[0].trim(), pA[1].trim()];
        const [bStart, bEnd] = [pB[0].trim(), pB[1].trim()];
        return (aStart < bEnd) && (aEnd > bStart);
    }

    function applyCalendarSchedule(data) {
        if (!data) return;
        const occMap = data.occupied_map || {};
        const overlapMap = data.overlap_map || {};
        const availableSlots = Array.isArray(data.available_slots) ? data.available_slots : [];
        const demoClasses = Array.isArray(data.demo_classes) ? data.demo_classes : [];

        const dateVal = demoDateInput ? demoDateInput.value : '';
        let activeDayName = '';
        if (dateVal) {
            const d = new Date(dateVal + 'T00:00:00');
            activeDayName = dayNames[d.getDay()];
        }

        const cells = demoCalendarTable.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const day = cell.getAttribute('data-day');
            const slot = cell.getAttribute('data-slot');
            const key = day + '_' + slot;
            const box = cell.querySelector('.slot-box, .slot-split-wrap');
            if (!box) return;

            const occupied = occMap[key];
            if (occupied) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all';
                box.removeAttribute('data-default-slot');
                if (occupied.type === 'batch') {
                    box.classList.add('slot-occupied-batch');
                    box.title = `Occupied: ${occupied.title || 'Batch'} (${occupied.code || ''})`;
                    box.innerHTML = `<span class="slot-text text-primary fw-bold fs-9"><i class="ti ti-users"></i> Batch</span>`;
                } else {
                    box.classList.add('slot-occupied-tuition');
                    box.title = `Occupied: 1-on-1 Tuition (${occupied.student_name || ''})`;
                    box.innerHTML = `<span class="slot-text text-warning-emphasis fw-bold fs-9"><i class="ti ti-user"></i> 1-on-1</span>`;
                }
                return;
            }

            const overlap = overlapMap[key];
            if (overlap) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-occupied-overlap';
                box.removeAttribute('data-default-slot');
                const confTitle = (overlap.conflicting_with && overlap.conflicting_with.title) ? overlap.conflicting_with.title : 'Class';
                const confSlot = (overlap.conflicting_with && overlap.conflicting_with.time_slot) ? overlap.conflicting_with.time_slot : '';
                box.title = `Overlap Conflict: ${confTitle} (${confSlot})`;
                box.innerHTML = `<span class="slot-text text-danger fw-bold fs-9"><i class="ti ti-alert-triangle"></i> Overlap</span><span class="d-block text-muted text-truncate" style="font-size: 7.5px;">${confSlot}</span>`;
                return;
            }

            if (!availableSlots.includes(key)) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable';
                box.removeAttribute('data-default-slot');
                box.title = `Tutor Unavailable: ${day} (${slot})`;
                box.innerHTML = `<span class="slot-text text-muted fs-9">Unavailable</span>`;
                return;
            }

            // Tutor IS available in this 1-hour window
            const halves = getHalfSlots(slot);
            if (!halves) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-available';
                box.title = `Available: ${day} (${slot})`;
                box.innerHTML = `<span class="slot-text text-success fw-bold fs-9"><i class="ti ti-check"></i> Available</span>`;
                return;
            }

            // Check if there are scheduled Demos on the active date for this day
            let demoOnHalf1 = null;
            let demoOnHalf2 = null;

            if (dateVal && activeDayName.toLowerCase() === day.toLowerCase()) {
                demoClasses.forEach(dc => {
                    if (dc.demo_date === dateVal && dc.time_slot) {
                        if (isIntervalOverlap(dc.time_slot, halves.half1)) {
                            demoOnHalf1 = dc;
                        }
                        if (isIntervalOverlap(dc.time_slot, halves.half2)) {
                            demoOnHalf2 = dc;
                        }
                    }
                });
            }

            // Case A: Both 30-min halves free (No demo on this date)
            if (!demoOnHalf1 && !demoOnHalf2) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-available';
                box.setAttribute('data-default-slot', halves.half1);
                box.title = `Tutor Available (1 Hr): Click to select 30-min demo (${halves.half1})`;
                box.innerHTML = `<span class="slot-text text-success fw-bold fs-9"><i class="ti ti-check"></i> Available</span><span class="d-block text-muted" style="font-size: 8px;">2 Demos Free</span>`;
                return;
            }

            // Case B: Half 1 is booked with Demo, Half 2 is FREE BALANCE!
            if (demoOnHalf1 && !demoOnHalf2) {
                box.className = 'slot-split-wrap';
                box.removeAttribute('data-default-slot');
                box.title = `Demo scheduled on ${halves.half1}. 30-Min Balance Free on ${halves.half2}!`;
                box.innerHTML = `
                    <div class="slot-sub-item slot-sub-demo text-truncate" title="Scheduled Demo: ${demoOnHalf1.student_name} (${halves.half1})">
                        <span class="text-truncate"><i class="ti ti-calendar-event me-0.5"></i>Demo: <strong>${demoOnHalf1.student_name}</strong></span>
                        <span class="fs-8 text-muted ms-1">${halves.start}</span>
                    </div>
                    <div class="slot-sub-item slot-sub-balance text-truncate" data-pick-slot="${halves.half2}" title="30-Min Balance Free! Click to pick ${halves.half2}">
                        <span class="text-truncate fw-bold"><i class="ti ti-sparkles me-0.5 text-info"></i>Balance: <strong>${halves.half2}</strong></span>
                        <span class="badge bg-info text-white p-0.5" style="font-size: 7.5px;">Pick</span>
                    </div>
                `;
                return;
            }

            // Case C: Half 2 is booked with Demo, Half 1 is FREE BALANCE!
            if (!demoOnHalf1 && demoOnHalf2) {
                box.className = 'slot-split-wrap';
                box.removeAttribute('data-default-slot');
                box.title = `Demo scheduled on ${halves.half2}. 30-Min Balance Free on ${halves.half1}!`;
                box.innerHTML = `
                    <div class="slot-sub-item slot-sub-balance text-truncate" data-pick-slot="${halves.half1}" title="30-Min Balance Free! Click to pick ${halves.half1}">
                        <span class="text-truncate fw-bold"><i class="ti ti-sparkles me-0.5 text-info"></i>Balance: <strong>${halves.half1}</strong></span>
                        <span class="badge bg-info text-white p-0.5" style="font-size: 7.5px;">Pick</span>
                    </div>
                    <div class="slot-sub-item slot-sub-demo text-truncate" title="Scheduled Demo: ${demoOnHalf2.student_name} (${halves.half2})">
                        <span class="text-truncate"><i class="ti ti-calendar-event me-0.5"></i>Demo: <strong>${demoOnHalf2.student_name}</strong></span>
                        <span class="fs-8 text-muted ms-1">${halves.mid}</span>
                    </div>
                `;
                return;
            }

            // Case D: Both 30-min halves booked with Demos (Full!)
            if (demoOnHalf1 && demoOnHalf2) {
                box.className = 'slot-split-wrap';
                box.removeAttribute('data-default-slot');
                box.title = `Both 30-min demo slots are booked on ${day} (${slot}).`;
                box.innerHTML = `
                    <div class="slot-sub-item slot-sub-demo text-truncate" title="Demo: ${demoOnHalf1.student_name} (${halves.half1})">
                        <span class="text-truncate"><i class="ti ti-calendar-event me-0.5"></i>Demo: <strong>${demoOnHalf1.student_name}</strong></span>
                    </div>
                    <div class="slot-sub-item slot-sub-demo text-truncate" title="Demo: ${demoOnHalf2.student_name} (${halves.half2})">
                        <span class="text-truncate"><i class="ti ti-calendar-event me-0.5"></i>Demo: <strong>${demoOnHalf2.student_name}</strong></span>
                    </div>
                `;
                return;
            }
        });
    }

    function resetCalendarTable() {
        const cells = demoCalendarTable.querySelectorAll('.calendar-cell');
        cells.forEach(cell => {
            const box = cell.querySelector('.slot-box, .slot-split-wrap');
            if (box) {
                box.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-faculty-unavailable';
                box.removeAttribute('data-default-slot');
                box.title = 'Select tutor first';
                box.innerHTML = '<span class="slot-text text-muted fs-9">Select Tutor</span>';
            }
        });
    }

    function clearCalendarSelection() {
        demoCalendarTable.querySelectorAll('.slot-box, .slot-sub-item').forEach(el => {
            el.classList.remove('slot-selected-demo', 'selected');
        });
    }

    function syncCalendarHighlight() {
        if (!currentFacultySchedule) return;

        // Reset all cells to clean base schedule first
        applyCalendarSchedule(currentFacultySchedule);

        const dateVal = demoDateInput.value;
        const slotVal = demoSlotSelect.value;
        if (!dateVal || !slotVal) return;

        const d = new Date(dateVal + 'T00:00:00');
        const dayName = dayNames[d.getDay()];

        const selParts = slotVal.split('-');
        const selStart = (selParts[0] || '').trim();
        const selEnd = (selParts[1] || '').trim();

        const cells = demoCalendarTable.querySelectorAll(`.calendar-cell[data-day="${dayName}"]`);
        cells.forEach(cell => {
            const parentSlot = cell.getAttribute('data-slot');
            const halves = getHalfSlots(parentSlot);
            const pStart = parentSlot.split('-')[0].trim();

            // Skip cells that are occupied by Batch, 1-on-1, or Overlap Conflict
            if (cell.querySelector('.slot-occupied-batch') || cell.querySelector('.slot-occupied-tuition') || cell.querySelector('.slot-occupied-overlap')) {
                return;
            }

            // Skip cells marked unavailable by tutor
            if (cell.querySelector('.slot-faculty-unavailable')) {
                return;
            }

            // If this cell does not overlap with slotVal, leave it as is (Available/Demo)
            if (!isIntervalOverlap(slotVal, parentSlot)) {
                return;
            }

            // Check if this cell contains the exact 30-min pickable sub-item
            const subItem = cell.querySelector(`[data-pick-slot="${slotVal}"]`);
            if (subItem) {
                subItem.classList.add('selected');
                subItem.innerHTML = `<span class="text-truncate fw-bold"><i class="ti ti-check-double text-white me-0.5"></i>Selected: <strong>${slotVal}</strong></span><span class="badge bg-white text-success p-0.5" style="font-size: 7.5px;">Active</span>`;
                return;
            }

            // Check if this cell is the PRIMARY ANCHOR match (exact start hour)
            const isPrimaryStart = (pStart === selStart);
            const matchesHalf1 = halves && halves.half1 === slotVal;

            if (isPrimaryStart || matchesHalf1) {
                const matchedBox = cell.querySelector('.slot-box');
                if (matchedBox) {
                    matchedBox.className = 'slot-box rounded p-1 text-center cursor-pointer transition-all slot-selected-demo';
                    matchedBox.innerHTML = `<span class="slot-text text-white fw-bold fs-9"><i class="ti ti-check-double"></i> Selected</span><span class="d-block text-white-50" style="font-size: 7.5px;">${slotVal}</span>`;
                }
                return;
            }
        });
    }

    // Interactive Calendar Click: Select Available Slot or 30-min Balance
    demoCalendarTable.addEventListener('click', function(e) {
        const cell = e.target.closest('.calendar-cell');
        if (!cell) return;

        const day = cell.getAttribute('data-day');
        const hourSlot = cell.getAttribute('data-slot');

        if (cell.querySelector('.slot-occupied-batch') || cell.querySelector('.slot-occupied-tuition') || cell.querySelector('.slot-occupied-overlap')) {
            showDemoAlert('Cannot select this time: Staff already has an occupied or overlapping class scheduled at this hour.', 'Slot Occupied / Conflict', 'warning');
            return;
        }

        if (cell.querySelector('.slot-faculty-unavailable')) {
            showDemoAlert('Staff has marked this hour as unavailable.', 'Tutor Unavailable', 'info');
            return;
        }

        // Check if user clicked a specific sub-slot (e.g. 30-min free balance)
        const subPick = e.target.closest('[data-pick-slot]');
        let chosenSlot = '';

        if (subPick) {
            chosenSlot = subPick.getAttribute('data-pick-slot');
        } else {
            const box = cell.querySelector('.slot-box, .slot-split-wrap');
            if (box && box.getAttribute('data-default-slot')) {
                chosenSlot = box.getAttribute('data-default-slot');
            } else {
                const halves = getHalfSlots(hourSlot);
                chosenSlot = halves ? halves.half1 : hourSlot;
            }
        }

        // Calculate upcoming date for this weekday
        const targetDate = getNextDateForDay(day);
        demoDateInput.value = targetDate;
        updateWeekdayDisplay(targetDate);

        // Update dropdown if slot exists
        if (demoSlotSelect && chosenSlot) {
            demoSlotSelect.value = chosenSlot;
        }

        // Re-render schedule on this newly picked date
        if (currentFacultySchedule) {
            applyCalendarSchedule(currentFacultySchedule);
        }

        syncCalendarHighlight();
        updateSlotSelectOptions();
        checkSelectedSlotAvailability();
        updateFooterSummary();
    });

    // Date change handler
    demoDateInput.addEventListener('change', function() {
        updateWeekdayDisplay(this.value);
        if (currentFacultySchedule) {
            applyCalendarSchedule(currentFacultySchedule);
        }
        syncCalendarHighlight();
        updateSlotSelectOptions();
        checkSelectedSlotAvailability();
        updateFooterSummary();
    });

    // Slot change handler
    demoSlotSelect.addEventListener('change', function() {
        syncCalendarHighlight();
        checkSelectedSlotAvailability();
        updateFooterSummary();
    });

    function updateSlotSelectOptions() {
        if (!demoSlotSelect || !currentFacultySchedule) return;
        const dateVal = demoDateInput ? demoDateInput.value : '';
        if (!dateVal) return;
        const d = new Date(dateVal + 'T00:00:00');
        const dayName = dayNames[d.getDay()];

        const occList = currentFacultySchedule.occupied || [];
        const availableSlots = Array.isArray(currentFacultySchedule.available_slots) ? currentFacultySchedule.available_slots : [];
        const demoClasses = Array.isArray(currentFacultySchedule.demo_classes) ? currentFacultySchedule.demo_classes : [];

        for (let i = 0; i < demoSlotSelect.options.length; i++) {
            const opt = demoSlotSelect.options[i];
            const rawSlot = opt.getAttribute('data-raw-slot') || opt.value;
            if (!opt.getAttribute('data-raw-slot')) {
                opt.setAttribute('data-raw-slot', opt.value);
            }
            const parts = rawSlot.split('-');
            if (parts.length < 2) continue;
            const sStart = parts[0].trim();
            const sEnd = parts[1].trim();

            let isOcc = false;
            // Check recurring classes
            for (let j = 0; j < occList.length; j++) {
                const occ = occList[j];
                if ((occ.day || '').toLowerCase() === dayName.toLowerCase()) {
                    const op = (occ.time_slot || '').split('-');
                    if (op.length === 2 && sStart < op[1].trim() && sEnd > op[0].trim()) {
                        isOcc = true;
                        break;
                    }
                }
            }
            // Check scheduled demos on date
            if (!isOcc) {
                for (let j = 0; j < demoClasses.length; j++) {
                    const dc = demoClasses[j];
                    if (dc.demo_date === dateVal) {
                        const dp = (dc.time_slot || '').split('-');
                        if (dp.length === 2 && sStart < dp[1].trim() && sEnd > dp[0].trim()) {
                            isOcc = true;
                            break;
                        }
                    }
                }
            }

            let isAvail = false;
            if (availableSlots.length > 0) {
                for (let a = 0; a < availableSlots.length; a++) {
                    const avParts = availableSlots[a].split('_');
                    if (avParts.length === 2 && avParts[0].toLowerCase() === dayName.toLowerCase()) {
                        if (isIntervalOverlap(rawSlot, avParts[1])) {
                            isAvail = true;
                            break;
                        }
                    }
                }
            } else {
                isAvail = true;
            }

            if (isOcc) {
                opt.text = `${rawSlot} (Occupied / Conflict)`;
                opt.style.color = '#dc3545';
            } else if (isAvail) {
                opt.text = `${rawSlot} (Available)`;
                opt.style.color = '#198754';
                opt.style.fontWeight = 'bold';
            } else {
                opt.text = `${rawSlot} (Unavailable)`;
                opt.style.color = '#94a3b8';
                opt.style.fontWeight = 'normal';
            }
        }
    }

    function updateWeekdayDisplay(dateVal) {
        if (!dateVal) return;
        const d = new Date(dateVal + 'T00:00:00');
        const dayName = dayNames[d.getDay()];
        demoWeekdayBadge.innerHTML = `<i class="ti ti-clock me-0.5"></i> Day: <strong>${dayName}</strong>`;
    }

    function checkSelectedSlotAvailability() {
        if (!currentFacultySchedule) {
            demoAvailabilityIndicator.innerHTML = '<span class="text-muted fs-11">Select faculty to check</span>';
            if (demoConflictAlertBox) demoConflictAlertBox.classList.add('d-none');
            return;
        }

        const dateVal = demoDateInput.value;
        if (!dateVal) return;

        const d = new Date(dateVal + 'T00:00:00');
        const dayName = dayNames[d.getDay()];
        const chosenSlot = demoSlotSelect.value; // e.g. "14:00 - 14:30"
        if (!chosenSlot) return;

        const slotParts = chosenSlot.split('-');
        const selStart = (slotParts[0] || '10:00').trim();
        const selEnd = (slotParts[1] || '10:30').trim();

        const key = `${dayName}_${chosenSlot}`;

        const occList = currentFacultySchedule.occupied || [];
        const occMap = currentFacultySchedule.occupied_map || {};
        const availableSlots = Array.isArray(currentFacultySchedule.available_slots) ? currentFacultySchedule.available_slots : [];
        const demoClasses = Array.isArray(currentFacultySchedule.demo_classes) ? currentFacultySchedule.demo_classes : [];

        let isOccupied = false;
        let conflictDetails = '';

        // 1. Check weekly recurring occupied batch or 1-on-1 tuition schedule
        for (let i = 0; i < occList.length; i++) {
            const occ = occList[i];
            if ((occ.day || '').toLowerCase() === dayName.toLowerCase()) {
                const parts = (occ.time_slot || '').split('-');
                if (parts.length === 2) {
                    const occStart = parts[0].trim();
                    const occEnd = parts[1].trim();
                    if (selStart < occEnd && selEnd > occStart) {
                        isOccupied = true;
                        conflictDetails = `${occ.title || 'Scheduled Class'} (${occ.time_slot})`;
                        break;
                    }
                }
            }
        }

        // 2. Check scheduled demo classes on this exact date
        if (!isOccupied) {
            for (let i = 0; i < demoClasses.length; i++) {
                const dc = demoClasses[i];
                if (dc.demo_date === dateVal) {
                    const parts = (dc.time_slot || '').split('-');
                    if (parts.length === 2) {
                        const dcStart = parts[0].trim();
                        const dcEnd = parts[1].trim();
                        if (selStart < dcEnd && selEnd > dcStart) {
                            isOccupied = true;
                            conflictDetails = `Existing Demo: ${dc.subject || 'Demo'} (${dc.time_slot})`;
                            break;
                        }
                    }
                }
            }
        }

        // 3. Fallback map check
        if (!isOccupied && occMap[key]) {
            isOccupied = true;
            conflictDetails = `${occMap[key].title || 'Occupied Class'} (${occMap[key].time_slot || parentHourSlot})`;
        }

        if (isOccupied) {
            // SHOW CONFLICT ALERT & RESTRICT
            if (demoConflictAlertBox) {
                demoConflictAlertBox.classList.remove('d-none');
                if (demoConflictAlertMsg) {
                    demoConflictAlertMsg.innerHTML = `Staff is <strong>already occupied</strong> on <strong>${dayName}</strong> with <em>${conflictDetails}</em>. Booking a demo at this time is restricted.`;
                }
            }
            demoAvailabilityIndicator.innerHTML = `<span class="badge bg-danger text-white border border-danger fs-11"><i class="ti ti-ban me-1"></i> Conflict: Time Slot Occupied</span>`;
            demoSlotSelect.classList.add('is-invalid');
            demoDateInput.classList.add('is-invalid');

            // Restrict submit button
            btnSubmitGenerateDemo.disabled = true;
            btnSubmitGenerateDemo.classList.add('disabled', 'btn-secondary');
            btnSubmitGenerateDemo.classList.remove('btn-primary');
            btnSubmitGenerateDemo.innerHTML = '<i class="ti ti-ban me-1.5 fs-16"></i> Time Slot Occupied - Restricted';
            btnSubmitGenerateDemo.title = 'Cannot generate: Staff is already occupied on this date and time.';
        } else {
            // UNRESTRICT & DISPLAY GENERAL STATUS
            if (demoConflictAlertBox) {
                demoConflictAlertBox.classList.add('d-none');
            }
            demoSlotSelect.classList.remove('is-invalid');
            demoDateInput.classList.remove('is-invalid');

            btnSubmitGenerateDemo.disabled = false;
            btnSubmitGenerateDemo.classList.remove('disabled', 'btn-secondary');
            btnSubmitGenerateDemo.classList.add('btn-primary');
            btnSubmitGenerateDemo.innerHTML = '<i class="ti ti-video-plus me-1.5 fs-16"></i> Generate Google Meet Link';
            btnSubmitGenerateDemo.title = '';

            let fitsAvailableSlot = availableSlots.includes(key);
            if (!fitsAvailableSlot) {
                for (let a = 0; a < availableSlots.length; a++) {
                    const avParts = availableSlots[a].split('_');
                    if (avParts.length === 2 && avParts[0].toLowerCase() === dayName.toLowerCase()) {
                        if (isIntervalOverlap(chosenSlot, avParts[1])) {
                            fitsAvailableSlot = true;
                            break;
                        }
                    }
                }
            }

            if (fitsAvailableSlot) {
                demoAvailabilityIndicator.innerHTML = `<span class="badge bg-success-subtle text-success border border-success-subtle fs-11"><i class="ti ti-circle-check me-1"></i> Staff is Available</span>`;
            } else {
                demoAvailabilityIndicator.innerHTML = `<span class="badge bg-secondary-subtle text-danger border border-danger-subtle fs-11"><i class="ti ti-clock-off me-1"></i> Staff is Unavailable</span>`;
            }
        }
    }

    function updateFooterSummary() {
        const dateVal = demoDateInput.value;
        const slotVal = demoSlotSelect.value;
        if (dateVal && slotVal) {
            const d = new Date(dateVal + 'T00:00:00');
            const dayName = dayNames[d.getDay()];
            footerSummaryTiming.textContent = `${dayName}, ${formatDateDisplay(dateVal)} (${slotVal})`;
        } else {
            footerSummaryTiming.textContent = 'Date & Time: Not Selected';
        }
    }

    function getNextDateForDay(targetDayName) {
        const today = new Date();
        const currentDayIndex = today.getDay();
        const targetDayIndex = dayNames.indexOf(targetDayName);
        if (targetDayIndex === -1) return today.toISOString().split('T')[0];

        let diff = targetDayIndex - currentDayIndex;
        if (diff < 0) {
            diff += 7;
        }

        const resultDate = new Date();
        resultDate.setDate(today.getDate() + diff);
        return resultDate.toISOString().split('T')[0];
    }

    function formatDateDisplay(yyyyMmDd) {
        if (!yyyyMmDd) return '';
        const parts = yyyyMmDd.split('-');
        if (parts.length !== 3) return yyyyMmDd;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const mIdx = parseInt(parts[1], 10) - 1;
        return `${parts[2]} ${months[mIdx] || parts[1]} ${parts[0]}`;
    }

    function md5String(str) {
        // Quick deterministic hash for container IDs matching php md5
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash |= 0;
        }
        return 'sub_' + Math.abs(hash).toString(16);
    }

    // Custom In-Page Alert Modal Helper (Replaces Browser alert())
    function showDemoAlert(message, title = 'Notice', type = 'warning') {
        const alertModalEl = document.getElementById('demoClassAlertModal');
        if (!alertModalEl) {
            alert(message);
            return;
        }

        const titleEl = document.getElementById('demoAlertTitle');
        const msgEl = document.getElementById('demoAlertMessage');
        const iconEl = document.getElementById('demoAlertIcon');
        const iconWrap = document.getElementById('demoAlertIconWrap');

        if (titleEl) titleEl.textContent = title;
        if (msgEl) msgEl.innerHTML = message;

        if (type === 'danger' || type === 'error') {
            if (iconWrap) iconWrap.style.backgroundColor = '#fee2e2';
            if (iconEl) iconEl.className = 'ti ti-alert-circle fs-28 text-danger';
        } else if (type === 'success') {
            if (iconWrap) iconWrap.style.backgroundColor = '#dcfce7';
            if (iconEl) iconEl.className = 'ti ti-circle-check fs-28 text-success';
        } else {
            if (iconWrap) iconWrap.style.backgroundColor = '#fef3c7';
            if (iconEl) iconEl.className = 'ti ti-alert-triangle fs-28 text-warning';
        }

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(alertModalEl).show();
        } else if (typeof $ !== 'undefined') {
            $(alertModalEl).modal('show');
        }
    }

    // Custom In-Page Success Modal for Scheduled Demo Class (Replaces Browser popup)
    function showDemoSuccessModal(dc, customMsg) {
        const successModalEl = document.getElementById('demoClassSuccessModal');
        if (!successModalEl) return;

        const subjectTitle = document.getElementById('successModalSubjectTitle');
        const descEl = document.getElementById('successModalDescription');
        const tutorEl = document.getElementById('successModalTutor');
        const tutorCodeEl = document.getElementById('successModalTutorCode');
        const timingEl = document.getElementById('successModalTiming');
        const linkInput = document.getElementById('successModalMeetLinkInput');
        const joinBtn = document.getElementById('successModalJoinBtn');
        const copyBtn = document.getElementById('successModalCopyBtn');
        const copyText = document.getElementById('successModalCopyText');
        const copyIcon = document.getElementById('successModalCopyIcon');

        if (subjectTitle) subjectTitle.textContent = `${dc.subject} Demo Class Scheduled`;
        if (descEl) descEl.textContent = customMsg || `30-min Demo Class for ${dc.subject} scheduled successfully!`;
        if (tutorEl) tutorEl.textContent = dc.faculty_name || 'Assigned Tutor';
        if (tutorCodeEl) tutorCodeEl.textContent = dc.faculty_code || 'Tutor';
        if (timingEl) {
            timingEl.innerHTML = `<i class="ti ti-calendar-event fs-16 text-success me-1"></i> <span><strong>${dc.demo_date_formatted || dc.demo_date}</strong> (${dc.time_slot})</span>`;
        }
        if (linkInput) linkInput.value = dc.meet_link || '';

        // Update WhatsApp status card in modal
        const waCard = document.getElementById('successModalWhatsAppCard');
        const waTitle = document.getElementById('successModalWhatsAppTitle');
        const waSubtitle = document.getElementById('successModalWhatsAppSubtitle');
        const waResendBtn = document.getElementById('successModalWhatsAppResendBtn');

        if (waResendBtn) {
            waResendBtn.setAttribute('data-demo-id', dc.id || '');
            waResendBtn.setAttribute('data-subject', dc.subject || '');
        }

        if (waCard && waTitle && waSubtitle) {
            if (dc.whatsapp_sent) {
                waCard.className = 'card border border-success-subtle bg-success-subtle mb-3 p-2.5 shadow-none rounded-3';
                waTitle.textContent = 'WhatsApp Confirmation Sent';
                waSubtitle.className = 'text-success fw-medium fs-11';
                waSubtitle.textContent = `Demo booking confirmation sent to student WhatsApp. Meeting link will be sent automatically 3 hours before class.`;
            } else {
                waCard.className = 'card border border-warning-subtle bg-warning-subtle mb-3 p-2.5 shadow-none rounded-3';
                waTitle.textContent = 'WhatsApp Not Sent';
                waSubtitle.className = 'text-warning-emphasis fw-medium fs-11';
                waSubtitle.textContent = `Could not send WhatsApp automatically. Click Resend to try again.`;
            }
        }

        if (joinBtn) {
            if (dc.meet_link) {
                joinBtn.href = dc.meet_link;
                joinBtn.classList.remove('d-none');
            } else {
                joinBtn.classList.add('d-none');
            }
        }

        if (copyBtn) {
            // Reset button appearance
            if (copyText) copyText.textContent = 'Copy Link';
            if (copyIcon) copyIcon.className = 'ti ti-copy fs-14';
            copyBtn.className = 'btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3 fw-semibold';

            copyBtn.onclick = function() {
                if (dc.meet_link) {
                    navigator.clipboard.writeText(dc.meet_link).then(() => {
                        if (copyText) copyText.textContent = 'Copied!';
                        if (copyIcon) copyIcon.className = 'ti ti-check fs-14 text-white';
                        copyBtn.classList.remove('btn-primary');
                        copyBtn.classList.add('btn-success');
                        setTimeout(() => {
                            if (copyText) copyText.textContent = 'Copy Link';
                            if (copyIcon) copyIcon.className = 'ti ti-copy fs-14';
                            copyBtn.classList.remove('btn-success');
                            copyBtn.classList.add('btn-primary');
                        }, 2500);
                    }).catch(err => {
                        console.error('Could not copy link: ', err);
                    });
                }
            };
        }

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(successModalEl).show();
        } else if (typeof $ !== 'undefined') {
            $(successModalEl).modal('show');
        }
    }

    // Submit Demo Class Generation
    btnSubmitGenerateDemo.addEventListener('click', function() {
        if (btnSubmitGenerateDemo.disabled) {
            showDemoAlert('Cannot generate demo link: The selected date and time is already occupied by the staff. Please choose an available slot.', 'Time Slot Conflict', 'warning');
            return;
        }
        const subject = demoTargetSubject.value;
        const facultyId = demoSelectedFacultyId.value;
        const demoDate = demoDateInput.value;
        const timeSlot = demoSlotSelect.value;
        const notes = demoNotesInput.value;

        if (!subject) {
            showDemoAlert('Subject is missing. Please close and re-select a subject.', 'Missing Subject', 'warning');
            return;
        }
        if (!facultyId) {
            showDemoAlert('Please select a matching Faculty / Tutor from the list.', 'Tutor Required', 'warning');
            return;
        }
        if (!demoDate) {
            showDemoAlert('Please select a date for the 30-min demo class.', 'Date Required', 'warning');
            demoDateInput.focus();
            return;
        }
        if (!timeSlot) {
            showDemoAlert('Please choose a 30-min time slot.', 'Time Slot Required', 'warning');
            demoSlotSelect.focus();
            return;
        }

        btnSubmitGenerateDemo.disabled = true;
        btnSubmitGenerateDemo.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Generating Google Meet Link...';

        fetch(`${appBasePath}/admin/enquiry/${enquiryId}/generate-demo-link`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                subject: subject,
                faculty_id: facultyId,
                demo_date: demoDate,
                time_slot: timeSlot,
                meet_link: demoMeetLinkInput ? demoMeetLinkInput.value.trim() : '',
                notes: notes
            })
        })
        .then(res => res.json())
        .then(data => {
            btnSubmitGenerateDemo.disabled = false;
            btnSubmitGenerateDemo.innerHTML = '<i class="ti ti-video-plus me-1.5 fs-16"></i> Generate Google Meet Link';

            if (data.success && data.demo_class) {
                const dc = data.demo_class;

                // Update row in list
                const row = document.querySelector(`.demo-action-container[data-subject="${subject}"]`) ||
                            document.querySelector(`[data-subject="${subject}"] .demo-action-container`);
                if (row) {
                    const canRescheduleDemo = "{{ $enquiry->status }}" === 'followup';
                    row.innerHTML = `
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 w-100">
                            <div class="bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded d-flex align-items-center gap-1.5 fs-12 fw-semibold">
                                <i class="ti ti-calendar-event fs-15 text-success"></i>
                                <span><strong>${dc.demo_date_formatted}</strong> (${dc.time_slot})</span>
                                <span class="text-secondary ms-1">| Tutor: <strong class="text-dark">${dc.faculty_name}</strong></span>
                            </div>

                            <div class="d-flex align-items-center justify-content-end gap-2 ms-auto flex-wrap">
                                <a href="${appBasePath}/admin/enquiry/${enquiryId}/demo-class/${dc.id}/join" target="_blank" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 fw-bold px-2.5 py-1 fs-12 shadow-xs" title="Join Demo Room: ${dc.meet_link}">
                                    <i class="ti ti-video fs-15"></i> Join
                                </a>

                                <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 copy-meet-link-btn" data-link="${dc.meet_link}" title="Copy Google Meet Link">
                                    <i class="ti ti-copy fs-14"></i> Link
                                </button>

                                <button type="button" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 send-demo-whatsapp-btn"
                                        data-demo-id="${dc.id}"
                                        data-subject="${subject}"
                                        title="Send/Resend Demo Link via WhatsApp to Student">
                                    <i class="ti ti-brand-whatsapp fs-14"></i> WhatsApp
                                </button>

                                ${canRescheduleDemo ? `
                                <button type="button" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1 fs-12 open-generate-demo-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#generateDemoClassModal"
                                        data-subject="${subject}"
                                        data-faculty-id="${dc.faculty_id}"
                                        data-date="${dc.demo_date}"
                                        data-slot="${dc.time_slot}"
                                        data-link="${dc.meet_link || ''}"
                                        title="Reschedule Demo Class">
                                    <i class="ti ti-calendar-time fs-14"></i> Reschedule
                                </button>
                                ` : ''}

                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger cancel-demo-link-btn"
                                        data-demo-id="${dc.id}"
                                        data-subject="${subject}"
                                        title="Cancel Demo Class">
                                    <i class="ti ti-trash fs-14"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }

                // Close schedule modal cleanly, then display the in-page success modal popup
                const scheduleModalInstance = (typeof bootstrap !== 'undefined' && bootstrap.Modal)
                    ? bootstrap.Modal.getInstance(demoModalEl)
                    : null;

                if (scheduleModalInstance && demoModalEl.classList.contains('show')) {
                    const onModalHidden = function() {
                        demoModalEl.removeEventListener('hidden.bs.modal', onModalHidden);
                        showDemoSuccessModal(dc, data.message);
                    };
                    demoModalEl.addEventListener('hidden.bs.modal', onModalHidden);
                    scheduleModalInstance.hide();
                } else {
                    if (typeof $ !== 'undefined' && typeof $(demoModalEl).modal === 'function') {
                        $(demoModalEl).modal('hide');
                    }
                    showDemoSuccessModal(dc, data.message);
                }
            } else {
                showDemoAlert(data.message || 'Could not generate demo class link. Please check fields.', 'Booking Failed', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            btnSubmitGenerateDemo.disabled = false;
            btnSubmitGenerateDemo.innerHTML = '<i class="ti ti-video-plus me-1.5 fs-16"></i> Generate Google Meet Link';
            showDemoAlert('A network error occurred while generating the Google Meet link. Please try again.', 'Network Error', 'danger');
        });
    }

);
});
</script>
@endpush
