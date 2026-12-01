@extends('faculty.layout')

@section('content')
<div class="content">

    {{-- Page Header --}}
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-clock-hour-4 me-2" style="color:#7c3aed;"></i>My Timesheet
            </h4>
            <p class="text-muted fs-13 mb-0">
                {{ Auth::user()->name }}
                <span class="badge bg-soft-success text-success ms-1 fw-bold">{{ $faculty->faculty_code }}</span>
                &bull; Your personal working hours &amp; attendance summary
            </p>
        </div>
       
    </div>

    {{-- Date Preset Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('faculty.timesheet') }}" class="d-flex align-items-center flex-wrap gap-3">
                <input type="hidden" name="tab" id="filterTabInput" value="{{ $activeTab ?? 'batch' }}">
                <div class="d-flex gap-2 flex-wrap">
                    @foreach([
                        'this_week'  => 'This Week',
                        'this_month' => 'This Month',
                        'last_month' => 'Last Month',
                        'all_time'   => 'All Time',
                    ] as $key => $label)
                        <a href="{{ route('faculty.timesheet') }}?preset={{ $key }}"
                           class="btn btn-sm {{ $preset === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm" style="width:150px;">
                    <span class="text-muted">to</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm" style="width:150px;">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="ti ti-filter me-1"></i>Apply</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== SUMMARY STAT CARDS ===== --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">

        {{-- Total Hours Worked --}}
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #7c3aed !important;">
                <div class="card-body p-3 text-center">
                    <div class="fs-28 fw-bold" style="color:#7c3aed;">{{ number_format($totalHours, 1) }}</div>
                    <div class="fs-11 text-muted mt-1">Total Hours Worked</div>
                    <div class="fs-10 text-muted">(classes conducted)</div>
                </div>
            </div>
        </div>

        {{-- Committed Hrs/Week --}}
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #3b82f6 !important;">
                <div class="card-body p-3 text-center">
                    <div class="fs-28 fw-bold text-primary">{{ number_format($committedHours, 1) }}</div>
                    <div class="fs-11 text-muted mt-1">Committed Hrs/Week</div>
                    <div class="fs-10 text-muted">(active schedule)</div>
                </div>
            </div>
        </div>

        {{-- Classes Conducted --}}
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #10b981 !important;">
                <div class="card-body p-3 text-center">
                    <div class="fs-28 fw-bold text-success">{{ $totalConducted }}</div>
                    <div class="fs-11 text-muted mt-1">Classes Conducted</div>
                    <div class="fs-10 text-muted">of {{ $totalSessions }} total</div>
                </div>
            </div>
        </div>

        {{-- Extra Hours --}}
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #f59e0b !important;">
                <div class="card-body p-3 text-center">
                    <div class="fs-28 fw-bold text-warning">{{ number_format($extraHours, 1) }}</div>
                    <div class="fs-11 text-muted mt-1">Extra Hours Worked</div>
                    <div class="fs-10 text-muted">{{ $extraConducted }} sessions</div>
                </div>
            </div>
        </div>

        {{-- Cancelled Classes --}}
        <div class="col">
            <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #ef4444 !important;">
                <div class="card-body p-3 text-center">
                    <div class="fs-28 fw-bold text-danger">{{ $cancelledCount }}</div>
                    <div class="fs-11 text-muted mt-1">Cancelled Classes</div>
                    <div class="fs-10 text-muted">{{ $rescheduledCount }} rescheduled</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== HOURS BREAKDOWN + EXTRA HOURS ===== --}}
    <div class="row g-3 mb-4">

        {{-- Hours by Type --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0"><i class="ti ti-chart-bar me-2 text-primary"></i>Hours by Class Type</h6>
                </div>
                <div class="card-body">
                    @php $totalForBar = max($totalHours, 0.01); @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span><i class="ti ti-users me-1 text-primary"></i>Batch Classes</span>
                            <span class="fw-semibold">{{ number_format($batchHours, 1) }} hrs <span class="text-muted">({{ $batchConducted }} sessions)</span></span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-primary" style="width:{{ $totalForBar > 0 ? round($batchHours/$totalForBar*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span><i class="ti ti-user me-1 text-success"></i>1-on-1 Tuitions</span>
                            <span class="fw-semibold">{{ number_format($oneToOneHours, 1) }} hrs <span class="text-muted">({{ $oneToOneConducted }} sessions)</span></span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-success" style="width:{{ $totalForBar > 0 ? round($oneToOneHours/$totalForBar*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span><i class="ti ti-presentation me-1 text-info"></i>Demo Classes</span>
                            <span class="fw-semibold">{{ number_format($demoHours, 1) }} hrs <span class="text-muted">({{ $demoConducted }} sessions)</span></span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-info" style="width:{{ $totalForBar > 0 ? round($demoHours/$totalForBar*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <div class="d-flex justify-content-between fs-13 mb-1">
                            <span><i class="ti ti-bolt me-1 text-warning"></i>Extra Hours</span>
                            <span class="fw-semibold">{{ number_format($extraHours, 1) }} hrs <span class="text-muted">({{ $extraConducted }} sessions)</span></span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-warning" style="width:{{ $totalForBar > 0 ? round($extraHours/$totalForBar*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <hr class="my-3">
                    <div class="d-flex justify-content-between fs-14">
                        <span class="text-muted">Regular Hours</span>
                        <span class="fw-bold">{{ number_format($regularHours, 1) }} hrs</span>
                    </div>
                    <div class="d-flex justify-content-between fs-14 mt-1">
                        <span class="text-muted">Total Hours Worked</span>
                        <span class="fw-bold" style="color:#7c3aed;">{{ number_format($totalHours, 1) }} hrs</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Extra Hour Assignments --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="ti ti-bolt me-2 text-warning"></i>Extra Hour Assignments</h6>
                    @if($extraAssignments->count() > 0)
                        <span class="badge bg-warning text-dark fs-11">{{ $extraAssignments->count() }} assignment{{ $extraAssignments->count() != 1 ? 's' : '' }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div class="bg-warning-subtle rounded p-3 text-center">
                                <div class="fs-22 fw-bold text-warning">{{ $totalExtraAssigned }}</div>
                                <div class="fs-12 text-muted">Total Extra Hrs Assigned</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-success-subtle rounded p-3 text-center">
                                <div class="fs-22 fw-bold text-success">{{ number_format($extraHours, 1) }}</div>
                                <div class="fs-12 text-muted">Extra Hrs Completed</div>
                            </div>
                        </div>
                    </div>

                    @if($extraAssignments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fs-12">Student</th>
                                        <th class="fs-12">Subject</th>
                                        <th class="fs-12">Type</th>
                                        <th class="fs-12">Hrs</th>
                                        <th class="fs-12">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($extraAssignments as $ea)
                                        <tr>
                                            <td class="fs-12">{{ $ea->studentDetail->student_name ?? 'N/A' }}</td>
                                            <td class="fs-12 text-muted">{{ $ea->tuitionSubject->subjects ?? '—' }}</td>
                                            <td class="fs-12">{{ ucfirst($ea->assignment_type) }}</td>
                                            <td class="fs-12 fw-semibold">{{ $ea->total_hours }}</td>
                                            <td>
                                                <span class="badge fs-10 {{ $ea->status === 'active' ? 'bg-success-light text-success' : ($ea->status === 'completed' ? 'bg-primary text-white' : 'bg-danger-light text-danger') }}">
                                                    {{ ucfirst($ea->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-3 fs-13">
                            <i class="ti ti-bolt-off d-block fs-28 mb-2 text-secondary"></i>
                            No extra hour assignments yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MONTH-WISE SUMMARY TABLE ===== --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
            <h6 class="fw-bold mb-0"><i class="ti ti-calendar me-2 text-primary"></i>Month-wise Summary</h6>
            <span class="badge bg-soft-secondary text-muted fs-12">{{ $monthlyData->count() }} month{{ $monthlyData->count() != 1 ? 's' : '' }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 fs-13">Month</th>
                            <th class="fs-13">Total Sessions</th>
                            <th class="fs-13 text-success">Conducted</th>
                            <th class="fs-13 text-danger">Cancelled</th>
                            <th class="fs-13 text-warning">Extra Sessions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthlyData as $row)
                            @php
                                $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $row->month)->format('F Y');
                            @endphp
                            <tr>
                                <td class="ps-3 fw-semibold fs-13">{{ $monthLabel }}</td>
                                <td class="fs-13">{{ $row->total_sessions }}</td>
                                <td class="fs-13"><span class="text-success fw-semibold">{{ $row->conducted }}</span></td>
                                <td class="fs-13">
                                    @if($row->cancelled > 0)
                                        <span class="text-danger fw-semibold">{{ $row->cancelled }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="fs-13">
                                    @if($row->extra_conducted > 0)
                                        <span class="badge bg-warning text-dark fs-11">{{ $row->extra_conducted }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="ti ti-calendar-off fs-28 d-block mb-2 text-secondary"></i>
                                    No session data found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== BATCH & 1-ON-1 BREAKDOWN TABS ===== --}}
    @php $isTuitionTab = ($activeTab ?? 'batch') === 'tuition'; @endphp
    <style>
        .breakdown-tabs {
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            display: inline-flex;
            flex-wrap: wrap;
            gap: 4px;
            border: 1px solid #e2e8f0;
        }
        .breakdown-tabs .nav-link {
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            background: transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .breakdown-tabs .nav-link:hover {
            color: #0f172a;
            background: rgba(255, 255, 255, 0.65);
        }
        .breakdown-tabs .nav-link.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .breakdown-tabs .nav-link .tab-count {
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
        }
    </style>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width:34px;height:34px;background:#f3e8ff;color:#7c3aed;">
                    <i class="ti ti-books fs-18"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0">Class &amp; Tuition Breakdown</h6>
                    <div class="text-muted fs-11">Select a tab to view batch classes or 1-on-1 tuitions</div>
                </div>
            </div>
            <ul class="nav breakdown-tabs mb-0" id="breakdownTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ !$isTuitionTab ? 'active' : '' }}"
                            id="batch-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#batch-pane"
                            data-tab-name="batch"
                            type="button"
                            role="tab"
                            aria-controls="batch-pane"
                            aria-selected="{{ !$isTuitionTab ? 'true' : 'false' }}">
                        <i class="ti ti-users text-primary"></i>
                        <span>Batch Class Breakdown</span>
                        <span class="tab-count bg-soft-primary text-primary">{{ $batchBreakdown->total() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $isTuitionTab ? 'active' : '' }}"
                            id="tuition-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#tuition-pane"
                            data-tab-name="tuition"
                            type="button"
                            role="tab"
                            aria-controls="tuition-pane"
                            aria-selected="{{ $isTuitionTab ? 'true' : 'false' }}">
                        <i class="ti ti-user text-success"></i>
                        <span>1-on-1 Tuition Breakdown</span>
                        <span class="tab-count bg-soft-success text-success">{{ $tuitionBreakdown->total() }}</span>
                    </button>
                </li>
            </ul>
        </div>
        <div class="tab-content" id="breakdownTabsContent">
            {{-- Batch Class Breakdown Tab --}}
            <div class="tab-pane fade {{ !$isTuitionTab ? 'show active' : '' }}" id="batch-pane" role="tabpanel" aria-labelledby="batch-tab">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 fs-12">Batch</th>
                                    <th class="fs-12">Subject</th>
                                    <th class="fs-12">Curriculum / Grade</th>
                                    <th class="fs-12">Status</th>
                                    <th class="fs-12">Sessions Conducted</th>
                                    <th class="fs-12">Schedule Days</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batchBreakdown as $batch)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold fs-13">{{ $batch->batch_name }}</div>
                                            <div class="text-muted fs-11">{{ $batch->batch_code }}</div>
                                        </td>
                                        <td class="fs-13">{{ $batch->subject ?? '—' }}</td>
                                        <td class="fs-13">
                                            {{ $batch->curriculum ?? '' }}
                                            @if($batch->grade) <span class="text-muted">/ Gr. {{ $batch->grade }}</span> @endif
                                        </td>
                                        <td>
                                            <span class="badge fs-11 {{ $batch->status === 'active' ? 'bg-success-light text-success' : ($batch->status === 'completed' ? 'bg-info text-white' : 'bg-danger-light text-danger') }}">
                                                {{ ucfirst($batch->status) }}
                                            </span>
                                        </td>
                                        <td class="fs-13 fw-semibold text-success">{{ $batch->conducted_count }}</td>
                                        <td class="fs-12 text-muted">
                                            {{ $batch->batchSchedules->pluck('day')->unique()->implode(', ') ?: '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="ti ti-users-off fs-28 d-block mb-2 text-secondary"></i>
                                            No batches assigned.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($batchBreakdown->hasPages())
                    <div class="card-footer bg-white border-top py-3">
                        {{ $batchBreakdown->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>

            {{-- 1-on-1 Tuition Breakdown Tab --}}
            <div class="tab-pane fade {{ $isTuitionTab ? 'show active' : '' }}" id="tuition-pane" role="tabpanel" aria-labelledby="tuition-tab">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 fs-12">Student</th>
                                    <th class="fs-12">Subject</th>
                                    <th class="fs-12">Curriculum / Grade</th>
                                    <th class="fs-12">Status</th>
                                    <th class="fs-12">Sessions Conducted</th>
                                    <th class="fs-12">Hourly Fee</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tuitionBreakdown as $tuition)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold fs-13">{{ $tuition->studentDetail->student_name ?? 'N/A' }}</div>
                                            <div class="text-muted fs-11">{{ $tuition->studentDetail->enrollment_number ?? '' }}</div>
                                        </td>
                                        <td class="fs-13">{{ $tuition->subjects ?? '—' }}</td>
                                        <td class="fs-13">
                                            {{ $tuition->curriculum ?? '' }}
                                            @if($tuition->grade) <span class="text-muted">/ Gr. {{ $tuition->grade }}</span> @endif
                                        </td>
                                        <td>
                                            <span class="badge fs-11 {{ $tuition->status === 'active' ? 'bg-success-light text-success' : ($tuition->status === 'completed' ? 'bg-info text-white' : 'bg-danger-light text-danger') }}">
                                                {{ ucfirst($tuition->status) }}
                                            </span>
                                        </td>
                                        <td class="fs-13 fw-semibold text-success">{{ $tuition->conducted_count }}</td>
                                        <td class="fs-13">
                                            @if($tuition->hourly_fee)
                                                <span class="text-primary fw-semibold">₹{{ number_format($tuition->hourly_fee, 0) }}/hr</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="ti ti-user-off fs-28 d-block mb-2 text-secondary"></i>
                                            No 1-on-1 tuitions assigned.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($tuitionBreakdown->hasPages())
                    <div class="card-footer bg-white border-top py-3">
                        {{ $tuitionBreakdown->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('#breakdownTabs [data-tab-name]');
    const filterTabInput = document.getElementById('filterTabInput');
    tabButtons.forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            const tabName = btn.getAttribute('data-tab-name');
            if (filterTabInput) {
                filterTabInput.value = tabName;
            }
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tabName);
            window.history.replaceState({}, '', url.toString());
        });
    });
});
</script>
@endsection
