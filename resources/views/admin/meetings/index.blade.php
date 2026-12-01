@extends('admin.layout')

@section('content')
<div class="content p-3 p-md-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-video text-success fs-24"></i>
                <span>Google Meet Classrooms Management</span>
            </h4>
            <p class="text-muted fs-13 mb-0">Centralized control of persistent Google Meet classroom links for Batches and 1-on-1 Tuitions</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($connectedGoogleAccount)
                <form action="{{ route('admin.meetings.sync_all') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 shadow-sm" onclick="this.disabled=true; this.form.submit(); this.innerHTML='<span class=\'spinner-border spinner-border-sm me-1\'></span> Syncing...';">
                        <i class="ti ti-bell-ringing fs-16"></i> Sync All Calendars & Notify
                    </button>
                </form>
            @endif
            <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#newBatchMeetModal">
                <i class="ti ti-plus"></i> Configure Batch Link
            </button>
        </div>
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

    <!-- Google Calendar Integration Compact Status Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 {{ $connectedGoogleAccount ? 'border-start border-4 border-success' : 'border-start border-4 border-warning' }}">
        <div class="card-body py-2.5 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="ti {{ $connectedGoogleAccount ? 'ti-circle-check text-success fs-18' : 'ti-alert-circle text-warning fs-18' }}"></i>
                <span class="fs-13 fw-semibold text-dark">
                    Google Calendar API:
                </span>
                @if($connectedGoogleAccount)
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-11">
                        Connected: {{ $connectedGoogleAccount->email }}
                    </span>
                    <span class="text-muted fs-12 d-none d-md-inline">&bull; 100% genuine Google Meet classroom links enabled</span>
                @else
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill fs-11">
                        Not Connected
                    </span>
                    <span class="text-muted fs-12 d-none d-md-inline">&bull; Connect your Google account to auto-generate authentic Meet rooms</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.settings.google') }}" class="btn btn-xs btn-outline-secondary d-inline-flex align-items-center gap-1 fs-12 py-1 px-2.5 rounded">
                    <i class="ti ti-settings fs-14"></i> Manage in Web Settings
                </a>
            </div>
        </div>
    </div>

    <!-- Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-11 text-uppercase fw-bold d-block">Total Meeting Rooms</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #e0f2fe; color: #0284c7;">
                        <i class="ti ti-video fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-11 text-uppercase fw-bold d-block">Generated Links</span>
                        <h3 class="fw-bold text-success mb-0">{{ $stats['real'] ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #dcfce7; color: #16a34a;">
                        <i class="ti ti-circle-check fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-11 text-uppercase fw-bold d-block">Pending Links</span>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending'] ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #fef3c7; color: #d97706;">
                        <i class="ti ti-clock-pause fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fs-11 text-uppercase fw-bold d-block">Batches & 1-on-1</span>
                        <h3 class="fw-bold text-dark mb-0 fs-16">{{ $stats['batch'] }} <span class="fs-12 fw-normal text-muted">Batch</span> / {{ $stats['one_to_one'] }} <span class="fs-12 fw-normal text-muted">1-on-1</span></h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #ede9fe; color: #7c3aed;">
                        <i class="ti ti-school fs-22"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.meetings.index') }}" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="tab" id="filterTabInput" value="{{ $activeTab ?? 'generated' }}">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search subject, link, student, batch..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="batch" {{ request('type') === 'batch' ? 'selected' : '' }}>Batch Classroom</option>
                        <option value="one_to_one" {{ request('type') === 'one_to_one' ? 'selected' : '' }}>1-on-1 Mentorship</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expiring_soon" {{ request('status') === 'expiring_soon' ? 'selected' : '' }}>Expiring (≤30d)</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="faculty_id" class="form-select form-select-sm">
                        <option value="">All Faculties</option>
                        @foreach($faculties as $fac)
                            <option value="{{ $fac->id }}" {{ request('faculty_id') == $fac->id ? 'selected' : '' }}>
                                {{ $fac->user->name ?? 'Faculty' }} ({{ $fac->faculty_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filter</button>
                    <a href="{{ route('admin.meetings.index', ['tab' => $activeTab ?? 'generated']) }}" class="btn btn-sm btn-light border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabs Navigation: Generated Links vs Non-Generated Links -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <ul class="nav nav-pills p-1.5 bg-white rounded-3 shadow-sm border d-inline-flex" id="meetTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link py-2 px-3.5 fw-bold fs-13 d-flex align-items-center gap-2 {{ $activeTab === 'generated' ? 'active shadow-xs' : 'text-secondary' }}" 
                        id="generated-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#generated-tab-pane" 
                        type="button" 
                        role="tab" 
                        aria-controls="generated-tab-pane" 
                        aria-selected="{{ $activeTab === 'generated' ? 'true' : 'false' }}"
                        onclick="setTabParam('generated')">
                    <i class="ti ti-circle-check fs-16 text-success"></i>
                    <span>Generated Links</span>
                    <span class="badge {{ $activeTab === 'generated' ? 'bg-success text-white' : 'bg-success-subtle text-success border border-success-subtle' }} rounded-pill fs-11 px-2 py-0.5">
                        {{ $stats['real'] ?? $generatedLinks->total() }}
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-2 px-3.5 fw-bold fs-13 d-flex align-items-center gap-2 {{ $activeTab === 'non_generated' ? 'active shadow-xs' : 'text-secondary' }}" 
                        id="non-generated-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#non-generated-tab-pane" 
                        type="button" 
                        role="tab" 
                        aria-controls="non-generated-tab-pane" 
                        aria-selected="{{ $activeTab === 'non_generated' ? 'true' : 'false' }}"
                        onclick="setTabParam('non_generated')">
                    <i class="ti ti-clock-pause fs-16 text-warning"></i>
                    <span>Pending Links</span>
                    <span class="badge {{ $activeTab === 'non_generated' ? 'bg-warning text-dark' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }} rounded-pill fs-11 px-2 py-0.5">
                        {{ $stats['pending'] ?? $nonGeneratedLinks->total() }}
                    </span>
                </button>
            </li>
        </ul>
    </div>

    <!-- Tab Content Area -->
    <div class="tab-content" id="meetTabsContent">
        <!-- TAB 1: GENERATED LINKS TABLE -->
        <div class="tab-pane fade {{ $activeTab === 'generated' ? 'show active' : '' }}" id="generated-tab-pane" role="tabpanel" aria-labelledby="generated-tab" tabindex="0">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-12 px-2.5 py-1 fw-bold">
                            <i class="ti ti-circle-check me-1"></i> Active Generated Google Meet Links
                        </span>
                        <span class="text-muted fs-12">
                            Total: <strong>{{ $generatedLinks->total() }}</strong> authentic rooms ready for students and tutors
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr class="text-secondary fs-12 uppercase">
                                    <th class="ps-3">Type & Subject</th>
                                    <th>Target Entity (Batch / Student)</th>
                                    <th>Assigned Faculty</th>
                                    <th>Google Meet Link</th>
                                    <th>Validity Period</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($generatedLinks as $link)
                                    @php
                                        $isBatch = ($link->meeting_type === 'batch');
                                        $isExpired = $link->isExpired();
                                        $daysLeft = $link->daysRemaining();
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge {{ $isBatch ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-purple-subtle text-purple border' }} px-2 py-0.5 rounded-pill fs-10 fw-semibold" style="{{ !$isBatch ? 'background: #f3e8ff; color: #7c3aed; border-color: #e9d5ff;' : '' }}">
                                                    {{ $isBatch ? 'Batch' : '1-on-1' }}
                                                </span>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13">{{ $link->subject }}</div>
                                                    <small class="text-muted">{{ $link->curriculum }} {{ $link->grade }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($isBatch && $link->batch)
                                                <a href="{{ route('admin.batches.show', $link->batch->id) }}" class="fw-semibold text-primary text-decoration-none">
                                                    {{ $link->batch->batch_name }}
                                                </a>
                                                <div>
                                                    <span class="badge bg-light text-muted border font-monospace fs-10">{{ $link->batch->batch_code }}</span>
                                                </div>
                                            @elseif(!$isBatch && $link->studentDetail)
                                                <a href="{{ route('admin.students.show', $link->studentDetail->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                    {{ $link->studentDetail->student_name }}
                                                </a>
                                                <div>
                                                    <span class="badge bg-light text-muted border font-monospace fs-10">{{ $link->studentDetail->enrollment_number }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($link->faculty && $link->faculty->user)
                                                <div class="fw-semibold text-dark">{{ $link->faculty->user->name }}</div>
                                                <small class="text-muted font-monospace">{{ $link->faculty->faculty_code }}</small>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis">Unassigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1.5">
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-10 px-1.5 py-0.5" title="Authentic Google Meet Room">
                                                    <i class="ti ti-circle-check fs-10 me-0.5"></i> Real
                                                </span>
                                                <span class="font-monospace text-dark text-truncate" style="max-width: 170px;" title="{{ $link->meet_link }}">
                                                    {{ $link->meet_link }}
                                                </span>
                                                <button type="button" class="btn btn-sm btn-light border py-0 px-1 fs-11" onclick="copyText('{{ $link->meet_link }}', this)" title="Copy Link">
                                                    <i class="ti ti-copy"></i>
                                                </button>
                                                <a href="{{ route('meet.join', $link->id) }}" target="_blank" class="btn btn-sm btn-outline-success py-0 px-1 fs-11" title="Test Join">
                                                    <i class="ti ti-external-link"></i>
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-semibold text-dark fs-12">{{ $link->validity_months }} Months</span>
                                            </div>
                                            <small class="text-muted">Until {{ $link->valid_until ? $link->valid_until->format('d M Y') : 'N/A' }}</small>
                                        </td>
                                        <td>
                                            @if($isExpired)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 rounded-pill fs-11">
                                                    Expired
                                                </span>
                                            @elseif($daysLeft <= 30)
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5 rounded-pill fs-11">
                                                    {{ $daysLeft }}d left
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill fs-11">
                                                    Active
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-13">
                                                    <li>
                                                        <a href="{{ route('meet.join', $link->id) }}" target="_blank" class="dropdown-item py-1.5 text-success">
                                                            <i class="ti ti-external-link me-1.5"></i> Test Join Meeting
                                                        </a>
                                                    </li>
                                                    @if($link->google_event_id && $connectedGoogleAccount)
                                                    <li>
                                                        <form action="{{ route('admin.meetings.sync_attendees', $link->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                                                <i class="ti ti-bell-ringing me-1.5 text-success"></i> Sync Calendar & Send Reminders
                                                            </button>
                                                        </form>
                                                    </li>
                                                    @endif
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item py-1.5" type="button" data-bs-toggle="modal" data-bs-target="#adminRenewModal{{ $link->id }}">
                                                            <i class="ti ti-calendar-plus text-success me-1.5"></i> Renew (6/12 Mo)
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button class="dropdown-item py-1.5" type="button" data-bs-toggle="modal" data-bs-target="#adminRegenModal{{ $link->id }}">
                                                            <i class="ti ti-refresh text-primary me-1.5"></i> Regenerate Unique Code
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.meetings.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Google Meet link?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item py-1.5 text-danger">
                                                                <i class="ti ti-trash me-1.5"></i> Delete Link
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Admin Renew Modal -->
                                    <div class="modal fade" id="adminRenewModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content border-0 shadow">
                                                <form action="{{ route('admin.meetings.renew', $link->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header py-3">
                                                        <h6 class="modal-title fw-bold text-dark">
                                                            <i class="ti ti-calendar-plus text-success me-1"></i> Renew Validity
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-3 fs-13">
                                                        <p class="text-muted mb-2">Select extended duration for <strong>{{ $link->subject }}</strong>:</p>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Validity Duration</label>
                                                            <select name="validity_months" class="form-select form-select-sm">
                                                                <option value="12" selected>12 Months (1 Year)</option>
                                                                <option value="6">6 Months</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer py-2">
                                                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-success">Confirm Renewal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Admin Regenerate Modal -->
                                    <div class="modal fade" id="adminRegenModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content border-0 shadow">
                                                <form action="{{ route('admin.meetings.regenerate', $link->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header py-3">
                                                        <h6 class="modal-title fw-bold text-dark">
                                                            <i class="ti ti-refresh text-primary me-1"></i> Regenerate Code
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-3 fs-13">
                                                        <p class="text-muted mb-2">Generate new unique Google Meet code for <strong>{{ $link->subject }}</strong>:</p>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Validity Duration</label>
                                                            <select name="validity_months" class="form-select form-select-sm">
                                                                <option value="12" selected>12 Months</option>
                                                                <option value="6">6 Months</option>
                                                            </select>
                                                        </div>
                                                        <small class="text-muted">The old meeting link will be replaced across student and faculty dashboards.</small>
                                                    </div>
                                                    <div class="modal-footer py-2">
                                                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-primary">Regenerate Now</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="ti ti-video-off fs-40 d-block mb-2 text-muted"></i>
                                            <h6 class="fw-bold text-dark mb-1">No Generated Links Found</h6>
                                            <p class="fs-13 text-muted mb-3">No classrooms currently have active, generated links matching your filter.</p>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="switchToTab('non_generated')">
                                                <i class="ti ti-clock-pause me-1"></i> View Non-Generated Links to Generate
                                            </button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($generatedLinks->hasPages())
                        <div class="card-footer bg-white py-3 border-top d-flex justify-content-center">
                            {{ $generatedLinks->appends(request()->except('generated_page'))->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- TAB 2: NON-GENERATED LINKS TABLE -->
        <div class="tab-pane fade {{ $activeTab === 'non_generated' ? 'show active' : '' }}" id="non-generated-tab-pane" role="tabpanel" aria-labelledby="non-generated-tab" tabindex="0">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill fs-12 px-2.5 py-1 fw-bold">
                            <i class="ti ti-clock-pause me-1"></i> Awaiting Link Generation
                        </span>
                        <span class="text-muted fs-12">
                            Total: <strong>{{ $nonGeneratedLinks->total() }}</strong> classrooms pending link creation
                        </span>
                    </div>

                    @if($connectedGoogleAccount && $nonGeneratedLinks->total() > 0)
                        <form action="{{ route('admin.meetings.generate_all_real') }}" method="POST" onsubmit="return confirm('Generate Google Meet links for all {{ $nonGeneratedLinks->total() }} pending classrooms?');" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success fw-bold d-inline-flex align-items-center gap-1.5 shadow-sm">
                                <i class="ti ti-video fs-14"></i> Generate All ({{ $nonGeneratedLinks->total() }}) Pending Links
                            </button>
                        </form>
                    @endif
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-13">
                            <thead class="table-light">
                                <tr class="text-secondary fs-12 uppercase">
                                    <th class="ps-3">Type & Subject</th>
                                    <th>Target Entity (Batch / Student)</th>
                                    <th>Assigned Faculty</th>
                                    <th>Link Status</th>
                                    <th>Action</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nonGeneratedLinks as $link)
                                    @php
                                        $isBatch = ($link->meeting_type === 'batch');
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge {{ $isBatch ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-purple-subtle text-purple border' }} px-2 py-0.5 rounded-pill fs-10 fw-semibold" style="{{ !$isBatch ? 'background: #f3e8ff; color: #7c3aed; border-color: #e9d5ff;' : '' }}">
                                                    {{ $isBatch ? 'Batch' : '1-on-1' }}
                                                </span>
                                                <div>
                                                    <div class="fw-bold text-dark fs-13">{{ $link->subject }}</div>
                                                    <small class="text-muted">{{ $link->curriculum }} {{ $link->grade }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($isBatch && $link->batch)
                                                <a href="{{ route('admin.batches.show', $link->batch->id) }}" class="fw-semibold text-primary text-decoration-none">
                                                    {{ $link->batch->batch_name }}
                                                </a>
                                                <div>
                                                    <span class="badge bg-light text-muted border font-monospace fs-10">{{ $link->batch->batch_code }}</span>
                                                </div>
                                            @elseif(!$isBatch && $link->studentDetail)
                                                <a href="{{ route('admin.students.show', $link->studentDetail->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                    {{ $link->studentDetail->student_name }}
                                                </a>
                                                <div>
                                                    <span class="badge bg-light text-muted border font-monospace fs-10">{{ $link->studentDetail->enrollment_number }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($link->faculty && $link->faculty->user)
                                                <div class="fw-semibold text-dark">{{ $link->faculty->user->name }}</div>
                                                <small class="text-muted font-monospace">{{ $link->faculty->faculty_code }}</small>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis">Unassigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill fs-11 px-2.5 py-1 d-inline-flex align-items-center gap-1">
                                                <i class="ti ti-clock fs-11"></i> Not Generated
                                            </span>
                                        </td>
                                        <td>
                                            @if($connectedGoogleAccount)
                                                <form action="{{ route('admin.meetings.generate_real', $link->id) }}" method="POST" class="d-inline" title="Generate Google Meet link via Google Calendar API">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success py-1 px-3 fs-12 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-sm">
                                                        <i class="ti ti-video fs-13"></i> Generate Meet Link
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('google.connect') }}" class="btn btn-sm btn-outline-warning py-1 px-2.5 fs-12 d-inline-flex align-items-center gap-1">
                                                    <i class="ti ti-brand-google"></i> Connect Google to Generate
                                                </a>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-13">
                                                    @if($connectedGoogleAccount)
                                                        <li>
                                                             <form action="{{ route('admin.meetings.generate_real', $link->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item py-1.5 text-success fw-semibold">
                                                                    <i class="ti ti-video text-success me-1.5"></i> Generate Meet Link
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <button class="dropdown-item py-1.5" type="button" data-bs-toggle="modal" data-bs-target="#adminCustomLinkModal{{ $link->id }}">
                                                            <i class="ti ti-link text-primary me-1.5"></i> Set Custom Meet URL
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('admin.meetings.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this pending Google Meet record?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item py-1.5 text-danger">
                                                                <i class="ti ti-trash me-1.5"></i> Delete Record
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Admin Custom Link Modal -->
                                    <div class="modal fade" id="adminCustomLinkModal{{ $link->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <form action="{{ $link->batch_id ? route('admin.meetings.batch.save', $link->batch_id) : ($link->tuition_subject_id ? route('admin.meetings.tuition.save', $link->tuition_subject_id) : '#') }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header py-3">
                                                        <h6 class="modal-title fw-bold text-dark">
                                                            <i class="ti ti-link text-primary me-1"></i> Custom Link: {{ $link->subject }}
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-3 fs-13">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Custom Google Meet URL</label>
                                                            <input type="text" name="custom_link" class="form-control form-control-sm" placeholder="https://meet.google.com/xxx-yyyy-zzz" value="{{ $link->meet_link }}">
                                                            <small class="text-muted">Paste your existing Google Meet URL or leave blank to auto-generate.</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Validity Duration</label>
                                                            <select name="validity_months" class="form-select form-select-sm">
                                                                <option value="12" {{ ($link->validity_months == 12) ? 'selected' : '' }}>12 Months (1 Year)</option>
                                                                <option value="6" {{ ($link->validity_months == 6) ? 'selected' : '' }}>6 Months</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer py-2">
                                                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-primary">Save Classroom Link</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="ti ti-circle-check fs-40 text-success d-block mb-2"></i>
                                            <h6 class="fw-bold text-dark mb-1">All Classrooms Have Real Links!</h6>
                                            <p class="fs-13 text-muted mb-0">Every batch and tuition classroom already has an authentic Google Meet link.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($nonGeneratedLinks->hasPages())
                        <div class="card-footer bg-white py-3 border-top d-flex justify-content-center">
                            {{ $nonGeneratedLinks->appends(request()->except('non_generated_page'))->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Configure Batch Meet Link -->
<div class="modal fade" id="newBatchMeetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="configureBatchForm" method="POST">
                @csrf
                <div class="modal-header py-3">
                    <h6 class="modal-title fw-bold text-dark">
                        <i class="ti ti-video text-primary me-1"></i> Configure Batch Google Meet Link
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3 fs-13">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Batch <span class="text-danger">*</span></label>
                        <select id="modalBatchSelect" class="form-select form-select-sm" required onchange="updateBatchFormAction(this.value)">
                            <option value="">-- Choose Batch --</option>
                            @foreach($batches as $b)
                                <option value="{{ $b->id }}">{{ $b->batch_name }} ({{ $b->batch_code }} - {{ $b->subject }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Custom Google Meet URL (Optional)</label>
                        <input type="text" name="custom_link" class="form-control form-control-sm" placeholder="https://meet.google.com/xxx-yyyy-zzz (Leave blank to auto-generate)">
                        <small class="text-muted">Leave blank to automatically generate a unique, non-colliding Google Meet link.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Validity Duration</label>
                        <select name="validity_months" class="form-select form-select-sm">
                            <option value="12" selected>12 Months (1 Year)</option>
                            <option value="6">6 Months</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Save Classroom Link</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
function setTabParam(tabName) {
    const tabInput = document.getElementById('filterTabInput');
    if (tabInput) {
        tabInput.value = tabName;
    }
    // Update URL query string without reloading page
    const url = new URL(window.location.href);
    url.searchParams.set('tab', tabName);
    window.history.replaceState({}, '', url.toString());

    // Update active class on tab buttons
    const genTab = document.getElementById('generated-tab');
    const nonGenTab = document.getElementById('non-generated-tab');
    if (genTab && nonGenTab) {
        if (tabName === 'generated') {
            genTab.classList.add('active', 'shadow-xs');
            genTab.classList.remove('text-secondary');
            nonGenTab.classList.remove('active', 'shadow-xs');
            nonGenTab.classList.add('text-secondary');
        } else {
            nonGenTab.classList.add('active', 'shadow-xs');
            nonGenTab.classList.remove('text-secondary');
            genTab.classList.remove('active', 'shadow-xs');
            genTab.classList.add('text-secondary');
        }
    }
}

function switchToTab(tabName) {
    const tabBtnId = (tabName === 'non_generated' || tabName === 'non-generated') ? 'non-generated-tab' : 'generated-tab';
    const tabBtn = document.getElementById(tabBtnId);
    if (tabBtn) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
            bootstrap.Tab.getOrCreateInstance(tabBtn).show();
        } else {
            tabBtn.click();
        }
    }
    setTabParam(tabName === 'non_generated' ? 'non_generated' : 'generated');
}

function updateBatchFormAction(batchId) {
    if (batchId) {
        document.getElementById('configureBatchForm').action = "{{ url('/admin/meetings/batch') }}/" + batchId;
    }
}

function copyText(text, btnElement) {
    navigator.clipboard.writeText(text).then(function() {
        var original = btnElement.innerHTML;
        btnElement.innerHTML = '<i class="ti ti-check text-success"></i>';
        setTimeout(function() { btnElement.innerHTML = original; }, 1500);
    });
}
</script>
@endsection
