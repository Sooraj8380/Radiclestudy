@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-bell-ringing text-warning fs-24"></i> Enquiry Follow-up Notifications
            </h4>
            <p class="text-muted fs-13 mb-0">
                Track upcoming, today's, and overdue student enquiry follow-ups. Follow-ups scheduled for <strong>tomorrow</strong> are listed in advance today.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            
            <a href="{{ route('admin.enquiry.index') }}" class="btn btn-primary btn-md fw-semibold d-inline-flex align-items-center">
                <i class="ti ti-mail-opened me-1 fs-18"></i> All Enquiries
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

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-alert-circle fs-20 me-2"></i>
            <div>{{ session('warning') }}</div>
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

    <!-- Clean Status Tabs (Tomorrow's Follow-ups, Today's Follow-ups, Missed Follow-ups) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-2">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <ul class="nav nav-pills custom-notification-pills flex-wrap gap-2" id="followupNotificationTabs">
                    <li class="nav-item">
                        <a href="{{ route('admin.notifications.followup', ['filter' => 'tomorrow']) }}" 
                           class="nav-link py-2 px-3 fw-semibold {{ $filter === 'tomorrow' ? 'active bg-success text-white shadow-sm' : 'text-dark bg-light' }}">
                            <i class="ti ti-calendar-event me-1"></i> Tomorrow's Follow-ups
                            <span class="badge rounded-pill {{ $filter === 'tomorrow' ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">
                                {{ $counts['tomorrow'] ?? 0 }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.notifications.followup', ['filter' => 'today']) }}" 
                           class="nav-link py-2 px-3 fw-semibold {{ $filter === 'today' ? 'active bg-warning text-dark shadow-sm' : 'text-dark bg-light' }}">
                            <i class="ti ti-clock-hour-4 me-1"></i> Today's Follow-ups
                            <span class="badge rounded-pill {{ $filter === 'today' ? 'bg-dark text-white' : 'bg-warning text-dark' }} ms-1">
                                {{ $counts['today'] ?? 0 }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.notifications.followup', ['filter' => 'missed']) }}" 
                           class="nav-link py-2 px-3 fw-semibold {{ $filter === 'missed' ? 'active bg-danger text-white shadow-sm' : 'text-dark bg-light' }}">
                            <i class="ti ti-phone-off me-1"></i> Missed Follow-ups
                            <span class="badge rounded-pill {{ $filter === 'missed' ? 'bg-white text-danger' : 'bg-danger text-white' }} ms-1">
                                {{ $counts['missed'] ?? 0 }}
                            </span>
                        </a>
                    </li>
                </ul>

                <!-- Search form -->
                <form action="{{ route('admin.notifications.followup') }}" method="GET" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <div class="input-group input-group-sm" style="min-width: 260px;">
                        <input type="text" name="search" class="form-control" placeholder="Search student, code, phone..." value="{{ $search ?? '' }}">
                        <button class="btn btn-outline-secondary" type="submit"><i class="ti ti-search"></i></button>
                        @if (!empty($search))
                            <a href="{{ route('admin.notifications.followup', ['filter' => $filter]) }}" class="btn btn-outline-danger" title="Clear Search"><i class="ti ti-x"></i></a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Active Filter Info Banner -->
    <div class="alert alert-light border d-flex align-items-center justify-content-between py-2 px-3 mb-3">
        <div class="d-flex align-items-center gap-2">
            @if ($filter === 'tomorrow')
                <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fs-12 fw-semibold">
                    <i class="ti ti-info-circle me-1"></i> Tomorrow's Advance Alert
                </span>
                <span class="fs-13 text-muted">
                    Displaying enquiries scheduled for follow-up on <strong>Tomorrow ({{ \Carbon\Carbon::tomorrow()->format('D, d M Y') }})</strong> so you can prepare and reach out today.
                </span>
            @elseif ($filter === 'today')
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning px-2 py-1 fs-12 fw-semibold">
                    <i class="ti ti-clock me-1"></i> Today's Schedule
                </span>
                <span class="fs-13 text-muted">
                    Displaying enquiries with follow-ups scheduled for <strong>Today ({{ \Carbon\Carbon::today()->format('D, d M Y') }})</strong>.
                </span>
            @elseif ($filter === 'missed')
                <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 fs-12 fw-semibold">
                    <i class="ti ti-phone-off me-1"></i> Missed Follow-ups
                </span>
                <span class="fs-13 text-muted">
                    Displaying enquiries whose scheduled follow-up date has passed and call was not completed.
                </span>
            @endif
        </div>
        <div class="fs-13 fw-semibold text-secondary">
            Total Listed: <span class="text-dark">{{ $enquiries->total() }}</span>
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
                            <th style="min-width: 220px;">Student & Enquiry ID</th>
                            <th style="min-width: 180px;">Parent & Contact</th>
                            <th style="min-width: 170px;">Academic Info</th>
                            <th style="min-width: 180px;">Next Follow-up Date</th>
                            <th style="min-width: 240px;">Latest Remark / Note</th>
                            <th class="text-end pe-3" style="min-width: 110px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enquiries as $index => $enquiry)
                            @php
                                $followup = $enquiry->latestFollowup;
                                $dueDate = $followup?->next_followup_date ? \Carbon\Carbon::parse($followup->next_followup_date)->startOfDay() : null;
                                $todayDate = \Carbon\Carbon::today()->startOfDay();
                                $tomorrowDate = \Carbon\Carbon::tomorrow()->startOfDay();

                                $isTomorrow = $dueDate && $dueDate->equalTo($tomorrowDate);
                                $isToday = $dueDate && $dueDate->equalTo($todayDate);
                                $isOverdue = $dueDate && $dueDate->lessThan($todayDate);
                                $diffDays = $dueDate ? abs((int) $todayDate->diffInDays($dueDate, false)) : null;
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted fs-13">
                                    {{ $enquiries->firstItem() + $index }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold fs-13" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($enquiry->student_name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" class="fw-bold text-dark text-decoration-none d-block hover-primary">
                                                {{ $enquiry->student_name }}
                                            </a>
                                            <span class="badge bg-light text-secondary border fs-11">
                                                {{ $enquiry->enquiry_code ?? 'ENQ-' . str_pad($enquiry->id, 5, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="badge bg-info-subtle text-info border border-info ms-1 fs-11">
                                                {{ ucfirst($enquiry->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-13">
                                        @if ($enquiry->parent_name)
                                            <div class="fw-semibold text-dark"><i class="ti ti-user fs-13 me-1 text-muted"></i>{{ $enquiry->parent_name }}</div>
                                        @endif
                                        @if ($enquiry->whatsapp_number)
                                            <div class="text-muted d-flex align-items-center gap-1 mt-1">
                                                <i class="ti ti-brand-whatsapp text-success fs-14"></i>
                                                <span>{{ $enquiry->whatsapp_number }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-12">No contact phone</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-13">
                                        <div class="fw-semibold text-dark">
                                            {{ $enquiry->grade ?? 'N/A' }}
                                            @if ($enquiry->curriculum)
                                                <span class="text-muted">({{ $enquiry->curriculum }})</span>
                                            @endif
                                        </div>
                                        @if ($enquiry->subjects_needed)
                                            <small class="text-muted text-truncate d-block" style="max-width: 160px;" title="{{ $enquiry->subjects_needed }}">
                                                {{ $enquiry->subjects_needed }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if ($dueDate)
                                        @if ($isTomorrow)
                                            <span class="badge bg-success text-white py-1 px-2 d-inline-flex align-items-center gap-1 fs-12">
                                                <i class="ti ti-calendar-event fs-13"></i> Tomorrow
                                            </span>
                                            <small class="d-block text-success fw-semibold mt-1 fs-11">
                                                {{ $dueDate->format('d M Y') }}
                                            </small>
                                        @elseif ($isToday)
                                            <span class="badge bg-warning text-dark py-1 px-2 d-inline-flex align-items-center gap-1 fs-12">
                                                <i class="ti ti-clock fs-13"></i> Today
                                            </span>
                                            <small class="d-block text-warning-emphasis fw-semibold mt-1 fs-11">
                                                {{ $dueDate->format('d M Y') }}
                                            </small>
                                        @elseif ($isOverdue)
                                            <span class="badge bg-danger text-white py-1 px-2 d-inline-flex align-items-center gap-1 fs-12">
                                                <i class="ti ti-phone-off fs-13"></i> Missed ({{ $diffDays }}d ago)
                                            </span>
                                            <small class="d-block text-danger fw-semibold mt-1 fs-11">
                                                {{ $dueDate->format('d M Y') }}
                                            </small>
                                        @else
                                            <span class="badge bg-primary text-white py-1 px-2 d-inline-flex align-items-center gap-1 fs-12">
                                                <i class="ti ti-calendar fs-13"></i> Scheduled ({{ $diffDays }}d)
                                            </span>
                                            <small class="d-block text-muted mt-1 fs-11">
                                                {{ $dueDate->format('d M Y') }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-muted fs-12">Not set</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($followup && !empty($followup->followup_note))
                                        <div class="p-2 rounded bg-light border text-dark fs-12" style="max-width: 280px; white-space: normal;">
                                            {{ Str::limit($followup->followup_note, 120) }}
                                        </div>
                                        <small class="text-muted fs-10 d-block mt-1">
                                            Logged {{ $followup->created_at->diffForHumans() }}
                                        </small>
                                    @else
                                        <span class="text-muted fs-12 fst-italic">No remarks recorded yet</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" 
                                       class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1 fw-semibold" 
                                       title="View Enquiry ({{ $enquiry->enquiry_code }})">
                                        <i class="ti ti-eye fs-15"></i>
                                        <span>View</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="ti ti-bell-off fs-48 text-muted d-block mb-2"></i>
                                        <h6 class="fw-bold text-dark">No Follow-up Notifications Found</h6>
                                        <p class="text-muted fs-13 mb-0">
                                            @if ($filter === 'tomorrow')
                                                There are currently no enquiries scheduled for follow-up tomorrow.
                                            @elseif ($filter === 'today')
                                                No enquiries scheduled for follow-up today.
                                            @elseif ($filter === 'missed')
                                                Great job! No missed follow-ups pending.
                                            @else
                                                No enquiry follow-ups match your criteria.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($enquiries->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="fs-13 text-muted">
                        Showing {{ $enquiries->firstItem() }} to {{ $enquiries->lastItem() }} of {{ $enquiries->total() }} entries
                    </div>
                    <div>
                        {{ $enquiries->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

