    @extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.index') }}" class="btn btn-sm btn-icon btn-light text-secondary me-2" title="Back">
                <i class="ti ti-arrow-left fs-18"></i>
            </a>
            <div>
                <h4 class="fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="ti ti-id me-1 text-primary"></i> Staff Profile Details
                    <span class="badge bg-soft-primary text-primary fs-12 border border-primary border-opacity-25">{{ $faculty->faculty_code }}</span>
                </h4>
                <p class="text-muted fs-13 mb-0">Viewing complete staff details and assigned academic information.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.faculty.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-list me-1 fs-18"></i> Staff Directory
            </a>
            <a href="{{ route('admin.faculty.schedule', $faculty->id) }}" class="btn btn-outline-info btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-calendar-time me-1 fs-18"></i> View Timings & Schedule
            </a>
            <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-outline-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-users me-1 fs-18"></i> View Students
                <span class="badge bg-primary text-white ms-1.5 fs-11">{{ $totalStudentsCount ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.faculty.edit', $faculty->id) }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-edit me-1 fs-18"></i> Edit Staff
            </a>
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

    <div class="row g-4">
        <!-- Left Sidebar: Profile Summary Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 text-center p-4">
                <div class="card-body p-0">
                    <div class="avatar avatar-xxl bg-light-primary text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold fs-28" style="width: 80px; height: 80px;">
                        {{ strtoupper(substr($faculty->user->name ?? 'F', 0, 1)) }}
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $faculty->user->name ?? 'N/A' }}</h5>
                    <p class="text-primary fw-semibold fs-13 mb-2">{{ $faculty->faculty_code }}</p>

                    <div class="mb-3">
                        @if (($faculty->status ?? 'active') === 'active')
                            <span class="badge bg-success-light text-success fs-12 px-3 py-1.5 fw-bold d-inline-flex align-items-center">
                                <i class="ti ti-circle-check me-1 fs-14"></i> Active Staff
                            </span>
                        @else
                            <span class="badge bg-danger-light text-danger fs-12 px-3 py-1.5 fw-bold d-inline-flex align-items-center">
                                <i class="ti ti-circle-x me-1 fs-14"></i> Inactive Staff
                            </span>
                        @endif
                    </div>

                    <hr class="my-3 text-muted">

                    <div class="text-start fs-13">
                        <div class="d-flex align-items-center mb-2 text-muted">
                            <i class="ti ti-mail me-2 text-primary fs-16"></i>
                            <span class="text-truncate" title="{{ $faculty->user->email ?? 'N/A' }}">{{ $faculty->user->email ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2 text-muted">
                            <i class="ti ti-phone me-2 text-primary fs-16"></i>
                            <span>{{ $faculty->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-2 text-muted">
                            <i class="ti ti-map-pin me-2 text-primary fs-16"></i>
                            <span>{{ $faculty->address ?? 'N/A' }}</span>
                        </div>
                        @if($faculty->country)
                            <div class="d-flex align-items-center mb-2 text-muted">
                                <i class="ti ti-flag me-2 text-primary fs-16"></i>
                                <span>{{ $faculty->country }}</span>
                            </div>
                        @endif
                        @if($faculty->timezone)
                            <div class="d-flex align-items-center text-muted">
                                <i class="ti ti-clock me-2 text-primary fs-16"></i>
                                <span>{{ $faculty->timezone }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Assigned Students Quick Card -->
                    <div class="p-3 bg-light rounded-3 text-start mt-4 border">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fs-12 text-muted fw-semibold text-uppercase"><i class="ti ti-users me-1 text-primary"></i> Students</span>
                            <span class="badge bg-primary text-white fs-12 fw-bold">{{ $totalStudentsCount ?? 0 }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between text-muted fs-12 mb-3">
                            <span><i class="ti ti-activity text-success me-1"></i> Active: <strong class="text-dark">{{ $activeStudentsCount ?? 0 }}</strong></span>
                            <span><i class="ti ti-check text-secondary me-1"></i> Completed: <strong class="text-dark">{{ $completedStudentsCount ?? 0 }}</strong></span>
                        </div>
                        <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-sm btn-primary w-100 d-inline-flex align-items-center justify-content-center fw-semibold">
                            <i class="ti ti-users me-1"></i> View Students List &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Left Sidebar Card 2: Account Details -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-lock me-2 text-primary"></i> Account Details
                    </h5>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                            <span class="text-muted fs-13 fw-semibold">User Role</span>
                            <span class="badge bg-secondary-light text-secondary fs-12 px-2.5 py-1 fw-bold text-uppercase">{{ $faculty->user->usertype ?? 'faculty' }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                            <span class="text-muted fs-13 fw-semibold">Status</span>
                            @if (($faculty->status ?? 'active') === 'active')
                                <span class="badge bg-success-light text-success fs-12 px-2.5 py-1 fw-bold">Active</span>
                            @else
                                <span class="badge bg-danger-light text-danger fs-12 px-2.5 py-1 fw-bold">Inactive</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                            <span class="text-muted fs-13 fw-semibold">Account Created</span>
                            <span class="text-dark fs-13 fw-medium"><i class="ti ti-calendar text-muted me-1"></i>{{ $faculty->created_at ? $faculty->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-muted fs-13 fw-semibold">Last Updated</span>
                            <span class="text-dark fs-13 fw-medium"><i class="ti ti-clock text-muted me-1"></i>{{ $faculty->updated_at ? $faculty->updated_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Content: Detailed Info Cards -->
        <div class="col-lg-8">
            
            <!-- Card 1: Personal & Contact Information -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-user me-2 text-primary"></i> Personal & Contact Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Faculty Code</label>
                            <span class="fw-bold text-primary fs-14">{{ $faculty->faculty_code }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Full Name</label>
                            <span class="fw-semibold text-dark fs-14">{{ $faculty->user->name ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Authentication Email</label>
                            <span class="text-dark fs-14"><i class="ti ti-mail text-muted me-1"></i>{{ $faculty->user->email ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Phone Number</label>
                            <span class="text-dark fs-14"><i class="ti ti-phone text-muted me-1"></i>{{ $faculty->phone }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Address</label>
                            <span class="text-dark fs-14"><i class="ti ti-map-pin text-muted me-1"></i>{{ $faculty->address ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Country</label>
                            <span class="text-dark fs-14"><i class="ti ti-flag text-muted me-1"></i>{{ $faculty->country ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Preferred Timezone</label>
                            <span class="text-dark fs-14"><i class="ti ti-clock text-muted me-1"></i>{{ $faculty->timezone ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Qualification & Experience -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-certificate me-2 text-primary"></i> Qualification & Experience
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Qualification</label>
                            <span class="fw-semibold text-dark fs-14"><i class="ti ti-school text-muted me-1"></i>{{ $faculty->qualification }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted fs-12 fw-semibold d-block mb-1">Experience</label>
                            <span class="badge bg-light text-secondary fs-13 fw-semibold border px-3 py-1.5"><i class="ti ti-briefcase me-1"></i>{{ $faculty->experience }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Academic Assignments -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-books me-2 text-primary"></i> Academic Assignments
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-2">Curriculums Assigned</label>
                            @php
                                $facultyCurriculums = is_array($faculty->curriculums) && count($faculty->curriculums) > 0
                                    ? $faculty->curriculums
                                    : ($faculty->curriculum ? array_map('trim', explode(',', $faculty->curriculum)) : []);
                            @endphp
                            @if (!empty($facultyCurriculums))
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($facultyCurriculums as $curr)
                                        <span class="badge bg-info-light text-info fs-13 px-3 py-1.5 border border-info border-opacity-25 fw-bold">
                                             <i class="ti ti-notebook me-1"></i>{{ $curr }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-13">No curriculum assigned</span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-2">Grades Assigned</label>
                            @if (is_array($faculty->grades) && count($faculty->grades) > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($faculty->grades as $grd)
                                        <span class="badge bg-success-light text-success fs-12 px-3 py-1.5 border border-success border-opacity-25">
                                            <i class="ti ti-award me-1"></i>{{ $grd }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-13">No grades assigned</span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="text-muted fs-12 fw-semibold d-block mb-2">Subjects Assigned</label>
                            @if (is_array($faculty->subjects) && count($faculty->subjects) > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($faculty->subjects as $sbj)
                                        <span class="badge bg-warning-light text-warning fs-12 px-3 py-1.5 border border-warning border-opacity-25">
                                            <i class="ti ti-book me-1"></i>{{ $sbj }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-13">No subjects assigned</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Assigned Students & Classes Overview -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                        <i class="ti ti-users me-2 text-primary"></i> Assigned Students & Classes
                    </h5>
                    <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center fw-semibold">
                        <i class="ti ti-arrow-right me-1"></i> View Students List ({{ $totalStudentsCount ?? 0 }})
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-4">
                            <div class="border rounded-3 p-3 bg-light-subtle text-center">
                                <span class="text-muted fs-12 fw-semibold d-block mb-1">Total Assigned</span>
                                <span class="fs-22 fw-bold text-dark">{{ $totalStudentsCount ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded-3 p-3 bg-light-subtle text-center">
                                <span class="text-muted fs-12 fw-semibold d-block mb-1">Active / Current</span>
                                <span class="fs-22 fw-bold text-success">{{ $activeStudentsCount ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded-3 p-3 bg-light-subtle text-center">
                                <span class="text-muted fs-12 fw-semibold d-block mb-1">Completed</span>
                                <span class="fs-22 fw-bold text-secondary">{{ $completedStudentsCount ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top flex-wrap gap-2">
                        <span class="text-muted fs-13">
                            <i class="ti ti-info-circle me-1 text-primary"></i>
                            Students and tuition courses under this staff are organized on their own dedicated page.
                        </span>
                        <a href="{{ route('admin.faculty.students', $faculty->id) }}" class="btn btn-outline-primary btn-sm fw-semibold">
                            Open Students under {{ $faculty->user->name ?? 'Staff' }} &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
