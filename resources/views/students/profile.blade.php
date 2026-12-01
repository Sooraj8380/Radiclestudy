@extends('students.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-circle me-2 text-primary"></i>My Student Profile
            </h4>
            <p class="text-muted fs-13 mb-0">Detailed view of your enrolled student credentials, personal information, guardian details, and portal account.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Back to Dashboard
            </a>
            <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="ti ti-edit me-1"></i> Edit Contact Info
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
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Profile Banner & Identity Card -->
    <div class="card border-0 shadow-sm mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #f8f9fa 0%, #eef2f6 100%); border-left: 5px solid #0d6efd !important;">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <div class="col-md-auto text-center">
                    <div class="avatar avatar-xxl bg-primary text-white rounded-circle shadow-sm d-flex align-items-center justify-content-center fw-bold fs-32 mx-auto" style="width: 90px; height: 90px;">
                        {{ strtoupper(substr($studentDetail->student_name ?? $user->name, 0, 1)) }}
                    </div>
                </div>
                <div class="col-md">
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h3 class="fw-bold text-dark mb-0">{{ $studentDetail->student_name ?? $user->name }}</h3>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-11 px-2.5 py-1 rounded-pill">
                            <i class="ti ti-circle-filled me-1 fs-8"></i> Active Student
                        </span>
                        @if($studentDetail && $studentDetail->student_type)
                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-11 px-2.5 py-1 rounded-pill">
                                {{ $studentDetail->student_type }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap text-muted fs-13 mb-2">
                        @if($studentDetail && $studentDetail->enrollment_number)
                            <span class="text-dark fw-bold font-monospace">
                                <i class="ti ti-id me-1 text-primary"></i> {{ $studentDetail->enrollment_number }}
                            </span>
                            <span class="text-secondary">•</span>
                        @endif
                        <span><i class="ti ti-mail me-1 text-primary"></i> {{ $studentDetail->email ?? $user->email }}</span>
                        @if($studentDetail && $studentDetail->phone_number)
                            <span class="text-secondary">•</span>
                            <span><i class="ti ti-phone me-1 text-primary"></i> {{ $studentDetail->phone_number }}</span>
                        @endif
                        @if($studentDetail && $studentDetail->location)
                            <span class="text-secondary">•</span>
                            <span><i class="ti ti-map-pin me-1 text-primary"></i> {{ $studentDetail->location }}, {{ $studentDetail->country ?? 'India' }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-auto border-start-md ps-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-center">
                            <div class="fs-18 fw-bold text-primary">{{ $stats['active_tuitions'] }}</div>
                            <small class="text-muted fs-11 text-uppercase fw-semibold">Active Tuitions</small>
                        </div>
                        <div class="vr my-2"></div>
                        <div class="text-center">
                            <div class="fs-18 fw-bold text-info">{{ $stats['completed_tuitions'] }}</div>
                            <small class="text-muted fs-11 text-uppercase fw-semibold">Completed</small>
                        </div>
                        <div class="vr my-2"></div>
                        <div class="text-center">
                            <div class="fs-18 fw-bold text-success">₹{{ number_format($stats['total_paid'], 0) }}</div>
                            <small class="text-muted fs-11 text-uppercase fw-semibold">Fees Paid</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Portal Login Credentials Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #0d6efd !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="ti ti-shield-lock fs-16"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Portal Authentication Credentials</h6>
                    <small class="text-muted">Use these credentials to sign in directly at the Student Portal login page</small>
                </div>
            </div>
            <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 fs-11 rounded-pill">
                <i class="ti ti-lock me-1"></i> Secured
            </span>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="row g-3 fs-13">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="text-muted fs-12"><i class="ti ti-id me-1 text-primary"></i> Student Login ID (Username)</div>
                        </div>
                        <div class="input-group">
                            <input type="text" id="studentLoginIdInput" class="form-control bg-white fw-bold text-primary font-monospace fs-14" value="{{ $studentDetail->studentAuth->username ?? ($studentDetail->enrollment_number ?? $user->name) }}" readonly>
                            <button type="button" class="btn btn-outline-primary" onclick="copyInput('studentLoginIdInput', 'Login ID')" title="Copy Login ID">
                                <i class="ti ti-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="text-muted fs-12"><i class="ti ti-key me-1 text-primary"></i> Account Password</div>
                            <span class="badge bg-light text-muted border px-1.5 py-0.5 fs-10">Secret</span>
                        </div>
                        <div class="input-group">
                            <input type="password" id="studentPasswordInput" class="form-control bg-white fw-bold text-dark font-monospace fs-14" value="{{ $studentDetail->studentAuth->plain_password ?? 'Protected' }}" readonly>
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePasswordVisibility()" title="Show/Hide">
                                <i class="ti ti-eye" id="passwordEyeIcon"></i>
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="copyInput('studentPasswordInput', 'Password')" title="Copy Password">
                                <i class="ti ti-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="text-muted fs-12 mb-1"><i class="ti ti-mail me-1 text-primary"></i> Linked Primary Email</div>
                        <input type="text" class="form-control bg-white text-dark fs-13" value="{{ $user->email }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Column Details: Personal & Guardian Info -->
    <div class="row g-4">
        <!-- Personal Information Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="ti ti-user fs-16"></i>
                        </span>
                        <h6 class="fw-bold mb-0 text-dark">Personal Information</h6>
                    </div>
                    <span class="badge bg-light text-dark border px-2 py-1 fs-11">Admin Verified</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 fs-13">
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Full Student Name</label>
                            <div class="fw-bold text-dark fs-14">{{ $studentDetail->student_name ?? $user->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Enrollment Number</label>
                            <div class="fw-bold text-primary font-monospace fs-14">{{ $studentDetail->enrollment_number ?? 'N/A' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Date of Birth</label>
                            <div class="fw-semibold text-dark">
                                {{ $studentDetail && $studentDetail->dob ? \Carbon\Carbon::parse($studentDetail->dob)->format('d M Y') : 'N/A' }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Age & Gender</label>
                            <div class="fw-semibold text-dark">
                                {{ $studentDetail->age ?? 'N/A' }} years old / {{ $studentDetail->gender ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Location / City</label>
                            <div class="fw-semibold text-dark">{{ $studentDetail->location ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Country</label>
                            <div class="fw-semibold text-dark">{{ $studentDetail->country ?? 'India' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Preferred Timezone</label>
                            <div class="fw-semibold text-dark">{{ $studentDetail->timezone ?? 'IST (GMT+5:30)' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Student Category</label>
                            <span class="badge bg-light text-dark border px-2 py-1 fs-12">
                                {{ $studentDetail->student_type ?? 'New Joinee' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guardian & Contact Information Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="ti ti-users fs-16"></i>
                        </span>
                        <h6 class="fw-bold mb-0 text-dark">Parent & Guardian Information</h6>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2.5 fs-12" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="ti ti-edit me-1"></i> Edit
                    </button>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 fs-13">
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Parent / Guardian Name</label>
                            <div class="fw-bold text-dark fs-14">{{ $studentDetail->parent_name ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Relationship</label>
                            <div class="fw-semibold text-dark">{{ $studentDetail->relationship ?? 'Parent' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Contact Phone Number</label>
                            <div class="fw-semibold text-dark">
                                <i class="ti ti-phone me-1 text-primary"></i> {{ $studentDetail->phone_number ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-muted fs-12 d-block mb-1">Contact Email Address</label>
                            <div class="fw-semibold text-dark text-truncate" title="{{ $studentDetail->email ?? $user->email }}">
                                <i class="ti ti-mail me-1 text-primary"></i> {{ $studentDetail->email ?? $user->email }}
                            </div>
                        </div>
                        <div class="col-12">
                            <hr class="my-2 text-muted opacity-25">
                            <div class="p-3 bg-light rounded-3 border mt-2">
                                <div class="d-flex align-items-center gap-2 text-muted fs-12">
                                    <i class="ti ti-info-circle text-primary fs-16"></i>
                                    <span>Important notices, fee payment invoices, and academic reports from faculty members are routed via these verified contact channels.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Profile Contact Details -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('student.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark" id="editProfileModalLabel">
                        <i class="ti ti-user-edit me-1 text-primary"></i> Update Contact Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $studentDetail->phone_number ?? '') }}" placeholder="Enter phone number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Location / Address</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $studentDetail->location ?? '') }}" placeholder="Enter city or location">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Country</label>
                        <select name="country" id="studentProfileCountry" class="form-select" onchange="autoSelectProfileTimezone(this.value)">
                            <option value="" disabled {{ old('country', $studentDetail->country ?? '') ? '' : 'selected' }}>-- Select Country --</option>
                            <option value="India" {{ old('country', $studentDetail->country ?? 'India') === 'India' ? 'selected' : '' }}>India</option>
                            <option value="Maldives" {{ old('country', $studentDetail->country ?? '') === 'Maldives' ? 'selected' : '' }}>Maldives</option>
                            <option value="UAE" {{ old('country', $studentDetail->country ?? '') === 'UAE' ? 'selected' : '' }}>UAE</option>
                            <option value="Singapore" {{ old('country', $studentDetail->country ?? '') === 'Singapore' ? 'selected' : '' }}>Singapore</option>
                            <option value="Qatar" {{ old('country', $studentDetail->country ?? '') === 'Qatar' ? 'selected' : '' }}>Qatar</option>
                            <option value="Saudi Arabia" {{ old('country', $studentDetail->country ?? '') === 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                            <option value="Kuwait" {{ old('country', $studentDetail->country ?? '') === 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                            <option value="Oman" {{ old('country', $studentDetail->country ?? '') === 'Oman' ? 'selected' : '' }}>Oman</option>
                            <option value="Bahrain" {{ old('country', $studentDetail->country ?? '') === 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                            <option value="UK" {{ old('country', $studentDetail->country ?? '') === 'UK' ? 'selected' : '' }}>UK</option>
                            <option value="USA" {{ old('country', $studentDetail->country ?? '') === 'USA' ? 'selected' : '' }}>USA</option>
                            <option value="Malaysia" {{ old('country', $studentDetail->country ?? '') === 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                            <option value="Sri Lanka" {{ old('country', $studentDetail->country ?? '') === 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                            <option value="Bangladesh" {{ old('country', $studentDetail->country ?? '') === 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                            <option value="Pakistan" {{ old('country', $studentDetail->country ?? '') === 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                            <option value="Australia" {{ old('country', $studentDetail->country ?? '') === 'Australia' ? 'selected' : '' }}>Australia</option>
                            <option value="Canada" {{ old('country', $studentDetail->country ?? '') === 'Canada' ? 'selected' : '' }}>Canada</option>
                            <option value="Other" {{ old('country', $studentDetail->country ?? '') === 'Other' ? 'selected' : '' }}>Other</option>
                            @if(!empty($studentDetail->country) && !in_array($studentDetail->country, ['India', 'Maldives', 'UAE', 'Singapore', 'Qatar', 'Saudi Arabia', 'Kuwait', 'Oman', 'Bahrain', 'UK', 'USA', 'Malaysia', 'Sri Lanka', 'Bangladesh', 'Pakistan', 'Australia', 'Canada', 'Other']))
                                <option value="{{ $studentDetail->country }}" selected>{{ $studentDetail->country }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 fw-semibold">Preferred Timezone</label>
                        <select name="timezone" id="studentProfileTimezone" class="form-select">
                            <option value="" disabled {{ old('timezone', $studentDetail->timezone ?? '') ? '' : 'selected' }}>-- Select Timezone --</option>
                            <option value="IST (GMT+5:30)" {{ old('timezone', $studentDetail->timezone ?? 'IST (GMT+5:30)') === 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30) - India</option>
                            <option value="MMT (GMT+5:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00) - Maldives</option>
                            <option value="GST (GMT+4:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00) - UAE / Dubai</option>
                            <option value="AST (GMT+3:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00) - Saudi / Qatar</option>
                            <option value="SGT (GMT+8:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'SGT (GMT+8:00)' ? 'selected' : '' }}>SGT (GMT+8:00) - Singapore / Malaysia</option>
                            <option value="BST (GMT+6:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'BST (GMT+6:00)' ? 'selected' : '' }}>BST (GMT+6:00) - Bangladesh</option>
                            <option value="PKT (GMT+5:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'PKT (GMT+5:00)' ? 'selected' : '' }}>PKT (GMT+5:00) - Pakistan</option>
                            <option value="GMT (GMT+0:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'GMT (GMT+0:00)' ? 'selected' : '' }}>GMT (GMT+0:00) - UK / London</option>
                            <option value="EST (GMT-5:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'EST (GMT-5:00)' ? 'selected' : '' }}>EST (GMT-5:00) - USA / Canada</option>
                            <option value="AEST (GMT+10:00)" {{ old('timezone', $studentDetail->timezone ?? '') === 'AEST (GMT+10:00)' ? 'selected' : '' }}>AEST (GMT+10:00) - Australia</option>
                            <option value="Other" {{ old('timezone', $studentDetail->timezone ?? '') === 'Other' ? 'selected' : '' }}>Other</option>
                            @if(!empty($studentDetail->timezone) && !in_array($studentDetail->timezone, ['IST (GMT+5:30)', 'MMT (GMT+5:00)', 'GST (GMT+4:00)', 'AST (GMT+3:00)', 'SGT (GMT+8:00)', 'BST (GMT+6:00)', 'PKT (GMT+5:00)', 'GMT (GMT+0:00)', 'EST (GMT-5:00)', 'AEST (GMT+10:00)', 'Other']))
                                <option value="{{ $studentDetail->timezone }}" selected>{{ $studentDetail->timezone }}</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                        <i class="ti ti-check me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copyInput(elementId, label) {
    var input = document.getElementById(elementId);
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(function() {
        alert(label + ' copied to clipboard: ' + input.value);
    }).catch(function() {
        document.execCommand('copy');
        alert(label + ' copied to clipboard: ' + input.value);
    });
}

function togglePasswordVisibility() {
    var input = document.getElementById('studentPasswordInput');
    var icon = document.getElementById('passwordEyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ti ti-eye-off';
    } else {
        input.type = 'password';
        icon.className = 'ti ti-eye';
    }
}

function autoSelectProfileTimezone(countryVal) {
    const tzSelect = document.getElementById('studentProfileTimezone');
    if (!tzSelect || !countryVal) return;
    const timezoneMap = {
        'India': 'IST (GMT+5:30)',
        'Maldives': 'MMT (GMT+5:00)',
        'UAE': 'GST (GMT+4:00)',
        'Singapore': 'SGT (GMT+8:00)',
        'Malaysia': 'SGT (GMT+8:00)',
        'Qatar': 'AST (GMT+3:00)',
        'Saudi Arabia': 'AST (GMT+3:00)',
        'Kuwait': 'AST (GMT+3:00)',
        'Bahrain': 'AST (GMT+3:00)',
        'Oman': 'GST (GMT+4:00)',
        'Bangladesh': 'BST (GMT+6:00)',
        'Pakistan': 'PKT (GMT+5:00)',
        'Sri Lanka': 'IST (GMT+5:30)',
        'UK': 'GMT (GMT+0:00)',
        'USA': 'EST (GMT-5:00)',
        'Canada': 'EST (GMT-5:00)',
        'Australia': 'AEST (GMT+10:00)'
    };
    if (timezoneMap[countryVal]) {
        tzSelect.value = timezoneMap[countryVal];
    }
}

</script>
@endsection
