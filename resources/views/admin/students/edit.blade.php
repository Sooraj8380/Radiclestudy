@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-edit me-2 text-primary"></i>Edit Student Profile & Login Credentials
            </h4>
            <p class="text-muted fs-13 mb-0">
                Enrollment #<strong>{{ $student->enrollment_number }}</strong> — {{ $student->student_name }}
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-outline-secondary btn-md fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Back to Profile
            </a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary btn-md fw-semibold">
                <i class="ti ti-users me-1"></i> All Students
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

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="fw-bold mb-1"><i class="ti ti-alert-triangle me-1"></i> Please check the following errors:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.students.update', $student->id) }}" method="POST" id="editStudentForm">
        @csrf
        @method('PUT')

        <!-- SECTION 1: STUDENT LOGIN & AUTHENTICATION CREDENTIALS -->
        <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #0d6efd !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="ti ti-shield-lock fs-18"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Student Portal Login Credentials</h6>
                        <small class="text-muted">Generated upon student creation & stored in <code>student_auth</code> table</small>
                    </div>
                </div>
                <div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fs-12 fw-bold">
                        <i class="ti ti-check me-1"></i> Active Auth Account
                    </span>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Read-Only Username / Login ID based on Enrollment Number -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold fs-13 text-dark mb-0 d-flex align-items-center">
                                    <i class="ti ti-id me-1.5 text-primary fs-16"></i> Student Login ID (Username)
                                </label>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5 fs-11 fw-semibold">
                                    <i class="ti ti-lock me-1"></i> Read-Only (Enr. Based)
                                </span>
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted">
                                    <i class="ti ti-user-circle"></i>
                                </span>
                                <input type="text" 
                                       id="studentLoginId" 
                                       class="form-control bg-white fw-bold text-primary font-monospace fs-14" 
                                       value="{{ $student->studentAuth->username ?? $student->enrollment_number }}" 
                                       readonly 
                                       title="Student Login ID is based on enrollment number and cannot be modified.">
                                <button type="button" class="btn btn-outline-primary" onclick="copyToClipboard('studentLoginId', 'Login ID')" title="Copy Login ID">
                                    <i class="ti ti-copy me-1"></i> Copy
                                </button>
                            </div>
                            <small class="text-muted fs-12 mt-1.5 d-block">
                                <i class="ti ti-info-circle me-1 text-primary"></i> Students can use this Login ID or their email to sign into the portal.
                            </small>
                        </div>
                    </div>

                    <!-- Password Reset & Regenerate -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold fs-13 text-dark mb-0 d-flex align-items-center">
                                    <i class="ti ti-key me-1.5 text-primary fs-16"></i> Reset Student Password
                                </label>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 fs-11 fw-semibold">
                                    <i class="ti ti-lock me-1"></i> Hashed at Rest
                                </span>
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted">
                                    <i class="ti ti-lock"></i>
                                </span>
                                <input type="password" 
                                       id="studentPasswordInput" 
                                       name="password" 
                                       class="form-control bg-white fw-bold text-dark font-monospace fs-14" 
                                       value="" 
                                       placeholder="Leave blank to keep current password..."
                                       autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary" id="togglePasswordVisibilityBtn" onclick="togglePasswordView()" title="Show/Hide Password">
                                    <i class="ti ti-eye" id="togglePasswordIcon"></i>
                                </button>
                                <button type="button" class="btn btn-outline-primary" onclick="copyToClipboard('studentPasswordInput', 'Password')" title="Copy Password">
                                    <i class="ti ti-copy me-1"></i> Copy
                                </button>
                                <button type="button" class="btn btn-primary" onclick="generateNewPassword()" title="Generate Random Password">
                                    <i class="ti ti-refresh me-1"></i> Roll New
                                </button>
                            </div>
                            <small class="text-muted fs-12 mt-1.5 d-block">
                                <i class="ti ti-sparkles me-1 text-warning"></i> Leave blank to keep existing password, or click <strong>Roll New</strong> (min 8 chars, mixed case, number &amp; symbol).
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Credential Status Notification Bar -->
                <div class="mt-3 p-2.5 bg-primary-subtle text-primary-emphasis rounded border border-primary-subtle fs-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-shield-check fs-18 text-primary me-2"></i>
                        <span>Credentials are synchronized with the <strong>student_auth</strong> table & system login records.</span>
                    </div>
                    <span id="copyToast" class="badge bg-primary text-white px-2 py-1" style="display: none;">Copied to clipboard!</span>
                </div>
            </div>
        </div>

        <!-- SECTION 2: EDITABLE STUDENT DETAILS -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                        <i class="ti ti-user fs-18"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Editable Student Profile Details</h6>
                        <small class="text-muted">Update student basic info, phone number, age, parent details & status</small>
                    </div>
                </div>
                <span class="badge bg-light text-dark border px-2.5 py-1 fs-12">
                    Type: {{ $student->student_type ?? 'New Joinee' }}
                </span>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">
                    <!-- Student Name -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Student Full Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-user"></i></span>
                            <input type="text" 
                                   name="student_name" 
                                   class="form-control @error('student_name') is-invalid @enderror" 
                                   value="{{ old('student_name', $student->student_name) }}" 
                                   required 
                                   placeholder="Full student name">
                        </div>
                        @error('student_name')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Phone Number
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-phone"></i></span>
                            <input type="text" 
                                   name="phone_number" 
                                   class="form-control @error('phone_number') is-invalid @enderror" 
                                   value="{{ old('phone_number', $student->phone_number) }}" 
                                   placeholder="e.g. +91 9876543210">
                        </div>
                        @error('phone_number')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Age (Years)
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-number"></i></span>
                            <input type="number" 
                                   id="studentAgeInput" 
                                   name="age" 
                                   min="1" 
                                   max="120" 
                                   class="form-control @error('age') is-invalid @enderror" 
                                   value="{{ old('age', $student->age) }}" 
                                   placeholder="e.g. 15">
                        </div>
                        @error('age')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Date of Birth
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-calendar"></i></span>
                            <input type="date" 
                                   id="studentDobInput" 
                                   name="dob" 
                                   class="form-control @error('dob') is-invalid @enderror" 
                                   value="{{ old('dob', $student->dob ? \Carbon\Carbon::parse($student->dob)->format('Y-m-d') : '') }}"
                                   onchange="calculateAgeFromDob(this.value)">
                        </div>
                        @error('dob')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Gender
                        </label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                            <option value="">-- Select Gender --</option>
                            <option value="Male" {{ old('gender', $student->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $student->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', $student->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-mail"></i></span>
                            <input type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $student->email) }}" 
                                   placeholder="student@example.com">
                        </div>
                        @error('email')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Parent / Guardian Name -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Parent / Guardian Name
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-users"></i></span>
                            <input type="text" 
                                   name="parent_name" 
                                   class="form-control @error('parent_name') is-invalid @enderror" 
                                   value="{{ old('parent_name', $student->parent_name) }}" 
                                   placeholder="Parent or guardian name">
                        </div>
                        @error('parent_name')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Relationship -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Relationship
                        </label>
                        <select name="relationship" class="form-select @error('relationship') is-invalid @enderror">
                            <option value="">-- Select Relationship --</option>
                            <option value="Father" {{ old('relationship', $student->relationship) === 'Father' ? 'selected' : '' }}>Father</option>
                            <option value="Mother" {{ old('relationship', $student->relationship) === 'Mother' ? 'selected' : '' }}>Mother</option>
                            <option value="Guardian" {{ old('relationship', $student->relationship) === 'Guardian' ? 'selected' : '' }}>Guardian</option>
                            <option value="Parent" {{ old('relationship', $student->relationship) === 'Parent' ? 'selected' : '' }}>Parent</option>
                            <option value="Other" {{ old('relationship', $student->relationship) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('relationship')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Account Status <span class="text-danger">*</span>
                        </label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="completed" {{ old('status', $student->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Location / City -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Location / City
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-map-pin"></i></span>
                            <input type="text" 
                                   name="location" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   value="{{ old('location', $student->location) }}" 
                                   placeholder="City, State">
                        </div>
                        @error('location')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Country -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Country
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-world"></i></span>
                            <select name="country" id="studentCountrySelect" class="form-select @error('country') is-invalid @enderror" onchange="autoSelectStudentTimezone(this.value)">
                                <option value="" disabled {{ old('country', $student->country) ? '' : 'selected' }}>-- Select Country --</option>
                                <option value="India" {{ old('country', $student->country) === 'India' ? 'selected' : '' }}>India</option>
                                <option value="Maldives" {{ old('country', $student->country) === 'Maldives' ? 'selected' : '' }}>Maldives</option>
                                <option value="UAE" {{ old('country', $student->country) === 'UAE' ? 'selected' : '' }}>UAE</option>
                                <option value="Singapore" {{ old('country', $student->country) === 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                <option value="Qatar" {{ old('country', $student->country) === 'Qatar' ? 'selected' : '' }}>Qatar</option>
                                <option value="Saudi Arabia" {{ old('country', $student->country) === 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia</option>
                                <option value="Kuwait" {{ old('country', $student->country) === 'Kuwait' ? 'selected' : '' }}>Kuwait</option>
                                <option value="Oman" {{ old('country', $student->country) === 'Oman' ? 'selected' : '' }}>Oman</option>
                                <option value="Bahrain" {{ old('country', $student->country) === 'Bahrain' ? 'selected' : '' }}>Bahrain</option>
                                <option value="UK" {{ old('country', $student->country) === 'UK' ? 'selected' : '' }}>UK</option>
                                <option value="USA" {{ old('country', $student->country) === 'USA' ? 'selected' : '' }}>USA</option>
                                <option value="Malaysia" {{ old('country', $student->country) === 'Malaysia' ? 'selected' : '' }}>Malaysia</option>
                                <option value="Sri Lanka" {{ old('country', $student->country) === 'Sri Lanka' ? 'selected' : '' }}>Sri Lanka</option>
                                <option value="Bangladesh" {{ old('country', $student->country) === 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                                <option value="Pakistan" {{ old('country', $student->country) === 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                                <option value="Australia" {{ old('country', $student->country) === 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="Canada" {{ old('country', $student->country) === 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Other" {{ old('country', $student->country) === 'Other' ? 'selected' : '' }}>Other</option>
                                @if(!empty($student->country) && !in_array($student->country, ['India', 'Maldives', 'UAE', 'Singapore', 'Qatar', 'Saudi Arabia', 'Kuwait', 'Oman', 'Bahrain', 'UK', 'USA', 'Malaysia', 'Sri Lanka', 'Bangladesh', 'Pakistan', 'Australia', 'Canada', 'Other']))
                                    <option value="{{ $student->country }}" selected>{{ $student->country }}</option>
                                @endif
                            </select>
                        </div>
                        @error('country')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Timezone -->
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label fw-bold fs-13 text-dark">
                            Preferred Timezone
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="ti ti-clock"></i></span>
                            <select name="timezone" id="studentTimezoneSelect" class="form-select @error('timezone') is-invalid @enderror">
                                <option value="" disabled {{ old('timezone', $student->timezone) ? '' : 'selected' }}>-- Select Timezone --</option>
                                <option value="IST (GMT+5:30)" {{ old('timezone', $student->timezone) === 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30) - India</option>
                                <option value="MMT (GMT+5:00)" {{ old('timezone', $student->timezone) === 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00) - Maldives</option>
                                <option value="GST (GMT+4:00)" {{ old('timezone', $student->timezone) === 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00) - UAE / Dubai</option>
                                <option value="AST (GMT+3:00)" {{ old('timezone', $student->timezone) === 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00) - Saudi / Qatar</option>
                                <option value="SGT (GMT+8:00)" {{ old('timezone', $student->timezone) === 'SGT (GMT+8:00)' ? 'selected' : '' }}>SGT (GMT+8:00) - Singapore / Malaysia</option>
                                <option value="BST (GMT+6:00)" {{ old('timezone', $student->timezone) === 'BST (GMT+6:00)' ? 'selected' : '' }}>BST (GMT+6:00) - Bangladesh</option>
                                <option value="PKT (GMT+5:00)" {{ old('timezone', $student->timezone) === 'PKT (GMT+5:00)' ? 'selected' : '' }}>PKT (GMT+5:00) - Pakistan</option>
                                <option value="GMT (GMT+0:00)" {{ old('timezone', $student->timezone) === 'GMT (GMT+0:00)' ? 'selected' : '' }}>GMT (GMT+0:00) - UK / London</option>
                                <option value="EST (GMT-5:00)" {{ old('timezone', $student->timezone) === 'EST (GMT-5:00)' ? 'selected' : '' }}>EST (GMT-5:00) - USA / Canada</option>
                                <option value="AEST (GMT+10:00)" {{ old('timezone', $student->timezone) === 'AEST (GMT+10:00)' ? 'selected' : '' }}>AEST (GMT+10:00) - Australia</option>
                                <option value="Other" {{ old('timezone', $student->timezone) === 'Other' ? 'selected' : '' }}>Other</option>
                                @if(!empty($student->timezone) && !in_array($student->timezone, ['IST (GMT+5:30)', 'MMT (GMT+5:00)', 'GST (GMT+4:00)', 'AST (GMT+3:00)', 'SGT (GMT+8:00)', 'BST (GMT+6:00)', 'PKT (GMT+5:00)', 'GMT (GMT+0:00)', 'EST (GMT-5:00)', 'AEST (GMT+10:00)', 'Other']))
                                    <option value="{{ $student->timezone }}" selected>{{ $student->timezone }}</option>
                                @endif
                            </select>
                        </div>
                        @error('timezone')
                            <div class="text-danger fs-12 mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Footer -->
            <div class="card-footer bg-light px-4 py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-outline-secondary fw-semibold px-4">
                    <i class="ti ti-x me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary fw-bold px-4 py-2">
                    <i class="ti ti-device-floppy me-1 fs-16"></i> Save & Update Student Details
                </button>
            </div>
        </div>
    </form>
</div>

<script>
/**
 * Copy text from input element to clipboard with friendly feedback
 */
function copyToClipboard(elementId, label) {
    const input = document.getElementById(elementId);
    if (!input) return;

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(() => {
            showToast(`${label} copied to clipboard!`);
        }).catch(() => {
            fallbackCopy(input, label);
        });
    } else {
        fallbackCopy(input, label);
    }
}

function fallbackCopy(input, label) {
    input.select();
    input.setSelectionRange(0, 99999);
    document.execCommand('copy');
    showToast(`${label} copied to clipboard!`);
}

function showToast(message) {
    const toast = document.getElementById('copyToast');
    if (toast) {
        toast.textContent = message;
        toast.style.display = 'inline-block';
        setTimeout(() => {
            toast.style.display = 'none';
        }, 2500);
    }
}

/**
 * Toggle password field visibility between text and password
 */
function togglePasswordView() {
    const pwdInput = document.getElementById('studentPasswordInput');
    const icon = document.getElementById('togglePasswordIcon');
    if (!pwdInput || !icon) return;

    if (pwdInput.type === 'text') {
        pwdInput.type = 'password';
        icon.className = 'ti ti-eye text-primary';
    } else {
        pwdInput.type = 'text';
        icon.className = 'ti ti-eye-off text-muted';
    }
}

/**
 * Generate a random readable password and fill password field
 */
function generateNewPassword() {
    const lower = 'abcdefghjkmnpqrstuvwxyz';
    const upper = 'ABCDEFGHJKMNPQRSTUVWXYZ';
    const all = lower + upper;
    let randomLetters = lower.charAt(Math.floor(Math.random() * lower.length))
        + upper.charAt(Math.floor(Math.random() * upper.length));
    for (let i = 0; i < 3; i++) {
        randomLetters += all.charAt(Math.floor(Math.random() * all.length));
    }
    const randomDigits = Math.floor(100 + Math.random() * 900);
    const newPass = 'RS@' + randomLetters + randomDigits;

    const pwdInput = document.getElementById('studentPasswordInput');
    if (pwdInput) {
        pwdInput.type = 'text';
        pwdInput.value = newPass;
        const icon = document.getElementById('togglePasswordIcon');
        if (icon) icon.className = 'ti ti-eye';
        showToast('Generated: ' + newPass + ' (Click Save to update)');
    }
}

/**
 * Calculate age dynamically when Date of Birth is selected
 */
function calculateAgeFromDob(dobString) {
    if (!dobString) return;
    const dob = new Date(dobString);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }
    if (age >= 0) {
        const ageInput = document.getElementById('studentAgeInput');
        if (ageInput) {
            ageInput.value = age;
        }
    }
}

/**
 * Auto-select timezone when Country is changed
 */
function autoSelectStudentTimezone(countryVal) {
    const tzSelect = document.getElementById('studentTimezoneSelect');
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
