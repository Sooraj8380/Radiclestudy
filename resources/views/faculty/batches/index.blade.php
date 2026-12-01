@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-stack-2 me-2 text-primary"></i>My Allotted Batches
            </h4>
            <p class="text-muted fs-13 mb-0">View all academic batches assigned to you, along with capacity and enrolled students.</p>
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Tabs & Search Filter Row -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
        <!-- Modern Underline Tabs (Admin Style) -->
        <ul class="nav custom-underline-tabs mb-0" id="batchStatusTabs">
            <li class="nav-item">
                <a href="{{ route('faculty.batches.index', request()->except(['status', 'page'])) }}"
                   class="nav-link tab-green {{ !request('status') ? 'active' : '' }}">
                    <i class="ti ti-layout-grid fs-16"></i> All Batches
                    <span class="tab-pill-badge badge-green">{{ $statusCounts['all'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.batches.index', array_merge(request()->except(['page']), ['status' => 'open'])) }}"
                   class="nav-link tab-blue {{ request('status') === 'open' ? 'active' : '' }}">
                    <i class="ti ti-circle-check fs-16"></i> Open / Active
                    <span class="tab-pill-badge badge-blue">{{ $statusCounts['open'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('faculty.batches.index', array_merge(request()->except(['page']), ['status' => 'closed'])) }}"
                   class="nav-link tab-orange {{ request('status') === 'closed' ? 'active' : '' }}">
                    <i class="ti ti-lock fs-16"></i> Closed
                    <span class="tab-pill-badge badge-orange">{{ $statusCounts['closed'] }}</span>
                </a>
            </li>
        </ul>

        <!-- Search Form -->
        <form action="{{ route('faculty.batches.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search batch, subject..." value="{{ request('search') }}">
                @if(request('search'))
                    <a href="{{ route('faculty.batches.index', request()->except('search')) }}" class="btn btn-outline-secondary border-start-0">
                        <i class="ti ti-x fs-12"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm">Search</button>
        </form>
    </div>

    <!-- Batches Card Table -->
    <div class="card border shadow-none mb-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fs-13">
                    <thead class="table-light">
                        <tr class="text-secondary fs-12 uppercase">
                            <th class="ps-3">Batch Code & Name</th>
                            <th>Curriculum & Grade</th>
                            <th>Subject</th>
                            <th>Schedule Dates</th>
                            <th>Enrolled / Capacity</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($batches as $batch)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold text-primary fs-14">{{ $batch->batch_code }}</div>
                                    <div class="fw-semibold text-dark">{{ $batch->batch_name }}</div>
                                    @if($batch->description)
                                        <small class="text-muted text-truncate d-block" style="max-width: 220px;">{{ $batch->description }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info fw-semibold px-2 py-1 fs-12 d-inline-block mb-1">
                                        {{ $batch->curriculum }}
                                    </span>
                                    <div class="text-dark fw-medium fs-12">{{ $batch->grade }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark fs-13">{{ $batch->subject }}</div>
                                </td>
                                <td>
                                    <div class="text-dark">
                                        <i class="ti ti-calendar me-1 text-muted"></i>
                                        {{ $batch->start_date ? $batch->start_date->format('d M Y') : 'N/A' }}
                                    </div>
                                    @if($batch->end_date)
                                        <small class="text-muted d-block">to {{ $batch->end_date->format('d M Y') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $batch->tuition_subjects_count >= $batch->max_students ? 'bg-danger text-white' : 'bg-light text-dark border' }} px-2.5 py-1.5 fw-bold fs-12">
                                            <i class="ti ti-users me-1 {{ $batch->tuition_subjects_count >= $batch->max_students ? 'text-white' : 'text-primary' }}"></i>
                                            {{ $batch->tuition_subjects_count }} / {{ $batch->max_students }}
                                        </span>
                                        @if($batch->tuition_subjects_count >= $batch->max_students)
                                            <span class="badge bg-danger-subtle text-danger fs-11">Full</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($batch->status === 'open')
                                        <span class="badge bg-success-subtle text-success px-2.5 py-1.5 fs-12 fw-bold uppercase">
                                            <i class="ti ti-circle-check me-1"></i> Open
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5 fs-12 fw-bold uppercase">
                                            <i class="ti ti-circle-x me-1"></i> Closed
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('faculty.batches.show', $batch->id) }}" class="btn btn-sm btn-primary fw-semibold px-3 shadow-sm">
                                        <i class="ti ti-eye me-1"></i> View Students ({{ $batch->tuition_subjects_count }})
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="ti ti-school-off fs-40 d-block mb-2 text-muted"></i>
                                    <h6 class="fw-bold text-dark">No Batches Found</h6>
                                    <p class="fs-13 text-muted mb-0">No batches match your search criteria or none have been allotted to your profile yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($batches->hasPages())
                <div class="card-footer bg-white py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="fs-12 text-muted">
                        Showing {{ $batches->firstItem() }} to {{ $batches->lastItem() }} of {{ $batches->total() }} batches
                    </div>
                    <div>
                        {{ $batches->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
