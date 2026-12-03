@extends('admin.layout')

@section('content')
<style>
/* Custom Multi-Select Dropdown Styles for Admin Application Form */
.admin-multiselect-wrapper {
    position: relative;
    width: 100%;
}
.admin-multiselect-toggle {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    cursor: pointer !important;
    user-select: none !important;
    background-color: #ffffff !important;
    height: 42px;
}
.admin-multiselect-placeholder {
    color: #6c757d;
    font-size: 14px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.admin-multiselect-placeholder.has-value {
    color: #212529;
    font-weight: 500;
}
.admin-multiselect-menu {
    display: none;
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    width: 100%;
    max-height: 220px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid #dce7f2;
    border-radius: 6px;
    box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.12);
    z-index: 9999;
    padding: 8px;
}
.admin-multiselect-wrapper.open .admin-multiselect-menu {
    display: block;
}
.admin-multiselect-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    color: #333;
    transition: background-color 0.15s ease;
    user-select: none;
    margin-bottom: 2px;
}
.admin-multiselect-item:hover {
    background-color: #f0f7ff;
    color: #0d6efd;
}
.admin-multiselect-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #0d6efd;
    cursor: pointer;
}
</style>

<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-edit me-2 text-primary"></i>Edit Application</h4>
            <p class="text-muted fs-13 mb-0">Update admission application for <strong>{{ $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)) }}</strong>.</p>
        </div>
        <div>
            <a href="{{ route('admin.application.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Application List
            </a>
        </div>
    </div>

    <!-- Alert Notifications for Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Edit Application Form Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-forms me-2 text-primary"></i> Edit Application Information
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.application.update', $application->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section 1: Student Information -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-user me-2 fs-18"></i> 1. Student Information
                    </h6>

                    <div class="row g-3">
                        <!-- Student Type -->
                        <div class="col-md-4">
                            <label for="studentTypeSelect" class="form-label fw-semibold">Student Status <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-id"></i></span>
                                <select name="student_type" id="studentTypeSelect" class="form-select @error('student_type') is-invalid @enderror" required>
                                    <option value="New Joinee" {{ old('student_type', $application->student_type) == 'New Joinee' ? 'selected' : '' }}>New Joinee</option>
                                    <option value="Existing Student" {{ old('student_type', $application->student_type) == 'Existing Student' ? 'selected' : '' }}>Existing Student (Already Enrolled)</option>
                                </select>
                            </div>
                            @error('student_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Enrollment Number (Conditionally displayed) -->
                        <div class="col-md-4" id="enrollmentWrap" style="{{ old('student_type', $application->student_type) == 'Existing Student' ? '' : 'display: none;' }}">
                            <label for="enrollment_number" class="form-label fw-semibold">Enrollment Number / Student ID <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-hash"></i></span>
                                <input type="text" name="enrollment_number" id="enrollment_number" class="form-control @error('enrollment_number') is-invalid @enderror" placeholder="Enter Enrollment ID" value="{{ old('enrollment_number', $application->enrollment_number) }}" autocomplete="off">
                            </div>
                            <div id="enrollmentFeedback" class="mt-1"></div>
                            @error('enrollment_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-4">
                            <label for="student_name" class="form-label fw-semibold">Student Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-user-check"></i></span>
                                <input type="text" name="student_name" id="student_name" class="form-control @error('student_name') is-invalid @enderror" placeholder="Enter student full name" value="{{ old('student_name', $application->student_name) }}" maxlength="60" required>
                            </div>
                            @error('student_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Primary Email ID -->
                        <div class="col-md-3">
                            <label for="email" class="form-label fw-semibold">Primary Email ID <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-mail"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="e.g. student@example.com" value="{{ old('email', $application->email) }}" maxlength="60" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- DOB -->
                        <div class="col-md-3">
                            <label for="dob" class="form-label fw-semibold">Date of Birth</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-calendar"></i></span>
                                <input type="date" name="dob" id="dob" class="form-control @error('dob') is-invalid @enderror" max="{{ date('Y-m-d') }}" value="{{ old('dob', $application->dob) }}">
                            </div>
                            @error('dob')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Age -->
                        <div class="col-md-3">
                            <label for="age" class="form-label fw-semibold">Age</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-number"></i></span>
                                <input type="number" name="age" id="age" class="form-control @error('age') is-invalid @enderror" placeholder="e.g. 14" min="1" max="99" maxlength="2" oninput="if(this.value.length > 2) this.value = this.value.slice(0, 2)" value="{{ old('age', $application->age) }}">
                            </div>
                            @error('age')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div class="col-md-3">
                            <label for="gender" class="form-label fw-semibold">Gender</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-gender-male-female"></i></span>
                                <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="" disabled>Select Gender</option>
                                    <option value="Male" {{ old('gender', $application->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $application->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $application->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            @error('gender')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Academic Requirements -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-school me-2 fs-18"></i> 2. Academic Requirements
                    </h6>

                    <div class="row g-3">
                        <!-- Curriculum -->
                        <div class="col-md-3">
                            <label for="curriculum" class="form-label fw-semibold">Curriculum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-book-2"></i></span>
                                <select name="curriculum" id="curriculum" class="form-select @error('curriculum') is-invalid @enderror" required>
                                    <option value="" disabled>Select Curriculum</option>
                                    @foreach ($curriculums as $curr)
                                        <option value="{{ $curr->name }}" {{ old('curriculum', $application->curriculum) == $curr->name ? 'selected' : '' }}>{{ $curr->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('curriculum')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Grade -->
                        <div class="col-md-3">
                            <label for="grade" class="form-label fw-semibold">Grade / Class <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-certificate"></i></span>
                                <select name="grade" id="grade" class="form-select @error('grade') is-invalid @enderror" required>
                                    <option value="" disabled>Select Grade</option>
                                    @foreach ($grades as $g)
                                        <option value="{{ $g->name }}" {{ old('grade', $application->grade) == $g->name ? 'selected' : '' }}>{{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('grade')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Course Option / Program -->
                        <div class="col-md-3">
                            <label for="course_type" class="form-label fw-semibold">Course Program Option</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-bookmarks"></i></span>
                                <select name="course_type" id="course_type" class="form-select @error('course_type') is-invalid @enderror">
                                    <option value="" disabled {{ old('course_type', $application->course_type) ? '' : 'selected' }}>Select Course Option</option>
                                    <option value="Foundation & Mastery Course" {{ old('course_type', $application->course_type) == 'Foundation & Mastery Course' ? 'selected' : '' }}>Foundation & Mastery Course</option>
                                    <option value="Intensive Crash Course" {{ old('course_type', $application->course_type) == 'Intensive Crash Course' ? 'selected' : '' }}>Intensive Crash Course</option>
                                    <option value="Excellence Course" {{ old('course_type', $application->course_type) == 'Excellence Course' ? 'selected' : '' }}>Excellence Course</option>
                                </select>
                            </div>
                            @error('course_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subjects Multi-Select Dropdown -->
                        @php
                            $existingAppSubjects = is_array($application->subjects)
                                ? $application->subjects
                                : array_map('trim', explode(',', $application->subjects ?? ''));
                        @endphp
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Subjects Needed <span class="text-danger">*</span></label>
                            <div class="admin-multiselect-wrapper" id="adminSubjectsWrapper">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-books"></i></span>
                                    <div class="form-control admin-multiselect-toggle" id="adminSubjectsToggle">
                                        <span class="admin-multiselect-placeholder" id="adminSubjectsPlaceholder">Select Subjects</span>
                                        <i class="ti ti-chevron-down text-muted"></i>
                                    </div>
                                </div>
                                <div class="admin-multiselect-menu" id="adminSubjectsMenu">
                                    @foreach ($subjects as $sub)
                                        <label class="admin-multiselect-item">
                                            <input type="checkbox" name="subjects[]" class="admin-subject-checkbox" value="{{ $sub->subject_name }}"
                                                {{ (is_array(old('subjects')) && in_array($sub->subject_name, old('subjects'))) || in_array($sub->subject_name, $existingAppSubjects) ? 'checked' : '' }}>
                                            <span>{{ $sub->subject_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('subjects')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        @include('admin.application.partials.subject_hours_section')
                    </div>
                </div>

                <!-- Section 3: Location, Timezone & Status -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-world me-2 fs-18"></i> 3. Location, Timezone & Status
                    </h6>

                    <div class="row g-3">
                        <!-- Location -->
                        <div class="col-md-4">
                            <label for="location" class="form-label fw-semibold">Location / Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-map-pin"></i></span>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" placeholder="City / Region" value="{{ old('location', $application->location) }}" maxlength="100" required>
                            </div>
                            @error('location')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="col-md-3">
                            <label for="country" class="form-label fw-semibold">Country</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-flag"></i></span>
                                <select name="country" id="country" class="form-select @error('country') is-invalid @enderror">
                                    <option value="" disabled>Select Country</option>
                                    <option value="India" {{ old('country', $application->country) == 'India' ? 'selected' : '' }}>India (+91)</option>
                                    <option value="UAE" {{ old('country', $application->country) == 'UAE' ? 'selected' : '' }}>UAE (+971)</option>
                                    <option value="Saudi Arabia" {{ old('country', $application->country) == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia (+966)</option>
                                    <option value="Maldives" {{ old('country', $application->country) == 'Maldives' ? 'selected' : '' }}>Maldives (+960)</option>
                                    <option value="Qatar" {{ old('country', $application->country) == 'Qatar' ? 'selected' : '' }}>Qatar (+974)</option>
                                    <option value="Oman" {{ old('country', $application->country) == 'Oman' ? 'selected' : '' }}>Oman (+968)</option>
                                    <option value="Kuwait" {{ old('country', $application->country) == 'Kuwait' ? 'selected' : '' }}>Kuwait (+965)</option>
                                    <option value="Bahrain" {{ old('country', $application->country) == 'Bahrain' ? 'selected' : '' }}>Bahrain (+973)</option>
                                    <option value="Other" {{ old('country', $application->country) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            @error('country')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Timezone -->
                        <div class="col-md-3">
                            <label for="timezone" class="form-label fw-semibold">Preferred Timezone</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-clock"></i></span>
                                <select name="timezone" id="timezone" class="form-select @error('timezone') is-invalid @enderror">
                                    <option value="" disabled>Select Timezone</option>
                                    <option value="IST (GMT+5:30)" {{ old('timezone', $application->timezone) == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                    <option value="GST (GMT+4:00)" {{ old('timezone', $application->timezone) == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                    <option value="AST (GMT+3:00)" {{ old('timezone', $application->timezone) == 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00)</option>
                                    <option value="MMT (GMT+5:00)" {{ old('timezone', $application->timezone) == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                    <option value="Other" {{ old('timezone', $application->timezone) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            @error('timezone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-2">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            @if ($application->status === 'joined')
                                <input type="hidden" name="status" value="joined">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-lock text-success"></i></span>
                                    <select class="form-select bg-light text-success fw-bold" disabled>
                                        <option value="joined" selected>Joined</option>
                                    </select>
                                </div>
                                <small class="text-success fw-semibold fs-11 mt-1 d-block"><i class="ti ti-school me-1"></i>Converted to Tuition</small>
                            @else
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="ti ti-adjustments"></i></span>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                        <option value="new" {{ old('status', $application->status) == 'new' ? 'selected' : '' }}>Received</option>
                                        <option value="joined" {{ old('status', $application->status) == 'joined' ? 'selected' : '' }}>Joined</option>
                                        <option value="cancelled" {{ in_array(old('status', $application->status), ['cancelled', 'not_joined']) ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            @endif
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preferred Time for Class -->
                        <div class="col-md-12">
                            <label for="preferred_time" class="form-label fw-semibold">Preferred Time for Class <span class="text-muted fw-normal fs-12">(Available by student, max 120 characters)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-clock-hour-4"></i></span>
                                <input type="text" name="preferred_time" id="preferred_time" class="form-control @error('preferred_time') is-invalid @enderror" placeholder="e.g. Weekdays 5:00 PM - 7:00 PM, Saturday mornings" value="{{ old('preferred_time', $application->preferred_time) }}" maxlength="120">
                            </div>
                            @error('preferred_time')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 4: Parent / Guardian Information -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-users me-2 fs-18"></i> 4. Parent / Guardian Information
                    </h6>

                    <div class="row g-3">
                        <!-- Parent Name -->
                        <div class="col-md-5">
                            <label for="parent_name" class="form-label fw-semibold">Parent / Guardian Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-user"></i></span>
                                <input type="text" name="parent_name" id="parent_name" class="form-control @error('parent_name') is-invalid @enderror" placeholder="Enter parent name" value="{{ old('parent_name', $application->parent_name) }}" maxlength="60" required>
                            </div>
                            @error('parent_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Relationship -->
                        <div class="col-md-3">
                            <label for="relationship" class="form-label fw-semibold">Relationship</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-heart"></i></span>
                                <select name="relationship" id="relationship" class="form-select @error('relationship') is-invalid @enderror">
                                    <option value="" disabled>Select</option>
                                    <option value="Father" {{ old('relationship', $application->relationship) == 'Father' ? 'selected' : '' }}>Father</option>
                                    <option value="Mother" {{ old('relationship', $application->relationship) == 'Mother' ? 'selected' : '' }}>Mother</option>
                                    <option value="Guardian" {{ old('relationship', $application->relationship) == 'Guardian' ? 'selected' : '' }}>Guardian</option>
                                    <option value="Other" {{ old('relationship', $application->relationship) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            @error('relationship')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Primary Phone Number -->
                        <div class="col-md-4">
                            <label for="phone_number" class="form-label fw-semibold">Primary Phone Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-brand-whatsapp text-success"></i></span>
                                <input type="tel" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" placeholder="e.g. +91 9876543210" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '')" value="{{ old('phone_number', $application->phone_number) }}" maxlength="20" required>
                            </div>
                            @error('phone_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 5: Academic Preferences & Additional Details -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-sparkles me-2 fs-18"></i> 5. Academic Preferences & Emergency Contact
                    </h6>

                    <div class="row g-3">
                        <!-- Prior Experience -->
                        <div class="col-md-3">
                            <label for="prior_experience" class="form-label fw-semibold">Prior Subject Experience</label>
                            <select name="prior_experience" id="prior_experience" class="form-select @error('prior_experience') is-invalid @enderror">
                                <option value="" disabled>Select Experience</option>
                                <option value="Beginner" {{ old('prior_experience', $application->prior_experience) == 'Beginner' ? 'selected' : '' }}>Beginner (First Time)</option>
                                <option value="Intermediate" {{ old('prior_experience', $application->prior_experience) == 'Intermediate' ? 'selected' : '' }}>Intermediate (Needs revision)</option>
                                <option value="Advanced" {{ old('prior_experience', $application->prior_experience) == 'Advanced' ? 'selected' : '' }}>Advanced (Exam Preparation)</option>
                            </select>
                            @error('prior_experience')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Learning Goals -->
                        <div class="col-md-3">
                            <label for="learning_goals" class="form-label fw-semibold">Learning Goals / Special Needs</label>
                            <select name="learning_goals" id="learning_goals" class="form-select @error('learning_goals') is-invalid @enderror">
                                <option value="" disabled>Select Goal</option>
                                <option value="Exam Prep" {{ old('learning_goals', $application->learning_goals) == 'Exam Prep' ? 'selected' : '' }}>Exam Preparation & Past Papers</option>
                                <option value="Concept Clarity" {{ old('learning_goals', $application->learning_goals) == 'Concept Clarity' ? 'selected' : '' }}>Concept Clarity & Foundation</option>
                                <option value="Homework Help" {{ old('learning_goals', $application->learning_goals) == 'Homework Help' ? 'selected' : '' }}>Homework & Assignment Support</option>
                                <option value="Special Accommodations" {{ old('learning_goals', $application->learning_goals) == 'Special Accommodations' ? 'selected' : '' }}>Special Accommodations</option>
                            </select>
                            @error('learning_goals')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Secondary Name -->
                        <div class="col-md-3">
                            <label for="secondary_name" class="form-label fw-semibold">Emergency Contact Name</label>
                            <input type="text" name="secondary_name" id="secondary_name" class="form-control @error('secondary_name') is-invalid @enderror" placeholder="Secondary Contact Name" value="{{ old('secondary_name', $application->secondary_name) }}" maxlength="60">
                            @error('secondary_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Secondary Phone -->
                        <div class="col-md-3">
                            <label for="secondary_phone" class="form-label fw-semibold">Emergency Phone Number</label>
                            <input type="tel" name="secondary_phone" id="secondary_phone" class="form-control @error('secondary_phone') is-invalid @enderror" placeholder="Secondary Phone" oninput="this.value = this.value.replace(/[^0-9+ ]/g, '')" value="{{ old('secondary_phone', $application->secondary_phone) }}" maxlength="15">
                            @error('secondary_phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('admin.application.index') }}" class="btn btn-light px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 d-inline-flex align-items-center">
                        <i class="ti ti-device-floppy me-1 fs-18"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle Enrollment Number Field based on Student Status (New Joinee vs Existing Student)
    const studentTypeSelect = document.getElementById('studentTypeSelect');
    const enrollmentWrap = document.getElementById('enrollmentWrap');
    const enrollmentInput = document.getElementById('enrollment_number');

    if (studentTypeSelect && enrollmentWrap) {
        function toggleEnrollmentField() {
            if (studentTypeSelect.value === 'Existing Student') {
                enrollmentWrap.style.display = 'block';
                if (enrollmentInput) enrollmentInput.setAttribute('required', 'required');
            } else {
                enrollmentWrap.style.display = 'none';
                if (enrollmentInput) {
                    enrollmentInput.removeAttribute('required');
                }
            }
        }
        studentTypeSelect.addEventListener('change', function () {
            toggleEnrollmentField();
            const feedbackEl = document.getElementById('enrollmentFeedback');
            if (this.value !== 'Existing Student' && feedbackEl) {
                feedbackEl.innerHTML = '';
            }
        });
        toggleEnrollmentField();
    }

    // Autofill Student Basic Details when Enrollment Number is entered
    if (enrollmentInput) {
        const feedbackEl = document.getElementById('enrollmentFeedback');
        let debounceTimer = null;
        let lastSearchedVal = '';

        function highlightField(el) {
            if (!el) return;
            el.classList.add('bg-success-subtle');
            setTimeout(() => {
                el.classList.remove('bg-success-subtle');
            }, 1800);
        }

        function fetchStudentDetails(enrollmentNo) {
            enrollmentNo = (enrollmentNo || '').trim();
            if (!enrollmentNo) {
                if (feedbackEl) feedbackEl.innerHTML = '';
                lastSearchedVal = '';
                return;
            }
            if (enrollmentNo === lastSearchedVal) return;
            lastSearchedVal = enrollmentNo;

            if (feedbackEl) {
                feedbackEl.innerHTML = '<span class="text-primary fs-12"><i class="ti ti-loader ti-spin me-1"></i> Searching student details...</span>';
            }

            fetch(`{{ route('api.student.by-enrollment') }}?enrollment_number=${encodeURIComponent(enrollmentNo)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.student) {
                        const s = data.student;
                        if (feedbackEl) {
                            feedbackEl.innerHTML = `<span class="text-success fw-semibold fs-12"><i class="ti ti-circle-check me-1"></i> Found: <strong>${s.student_name}</strong> (Details autofilled)</span>`;
                        }

                        // Fill ONLY Student Basic Details (not subjects, curriculum, or grade)
                        const fields = [
                            { id: 'student_name', val: s.student_name },
                            { id: 'dob', val: s.dob },
                            { id: 'age', val: s.age },
                            { id: 'gender', val: s.gender, isSelect: true },
                            { id: 'location', val: s.location },
                            { id: 'country', val: s.country, isSelect: true },
                            { id: 'timezone', val: s.timezone, isSelect: true },
                            { id: 'parent_name', val: s.parent_name },
                            { id: 'relationship', val: s.relationship, isSelect: true },
                            { id: 'phone_number', val: s.phone_number },
                            { id: 'email', val: s.email },
                            { id: 'secondary_name', val: s.secondary_name },
                            { id: 'secondary_phone', val: s.secondary_phone }
                        ];

                        fields.forEach(f => {
                            const input = document.getElementById(f.id);
                            if (input && f.val !== undefined && f.val !== null && f.val !== '') {
                                input.value = f.val;
                                highlightField(input);
                                if (f.isSelect) {
                                    input.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            }
                        });

                        const dobEl = document.getElementById('dob');
                        const ageEl = document.getElementById('age');
                        if (dobEl && dobEl.value && (!ageEl || !ageEl.value)) {
                            calculateAgeFromDob(dobEl.value);
                        }
                    } else {
                        if (feedbackEl) {
                            feedbackEl.innerHTML = `<span class="text-warning fs-12"><i class="ti ti-info-circle me-1"></i> ${data.message || 'No existing student record found.'}</span>`;
                        }
                    }
                })
                .catch(err => {
                    console.error('Error fetching student details:', err);
                    if (feedbackEl) {
                        feedbackEl.innerHTML = '<span class="text-danger fs-12"><i class="ti ti-alert-triangle me-1"></i> Unable to search student details.</span>';
                    }
                });
        }

        enrollmentInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const val = this.value.trim();
            if (val.length >= 2) {
                debounceTimer = setTimeout(() => {
                    fetchStudentDetails(val);
                }, 400);
            } else {
                if (feedbackEl) feedbackEl.innerHTML = '';
                lastSearchedVal = '';
            }
        });

        enrollmentInput.addEventListener('change', function () {
            clearTimeout(debounceTimer);
            fetchStudentDetails(this.value.trim());
        });
    }

    // Dynamic Age Calculation from Date of Birth
    const dobInput = document.getElementById('dob');
    const ageInput = document.getElementById('age');

    function calculateAgeFromDob(dobString) {
        if (!dobString) {
            if (ageInput) ageInput.value = '';
            return;
        }
        const parts = dobString.split('-');
        if (parts.length === 3) {
            const birthYear = parseInt(parts[0], 10);
            const birthMonth = parseInt(parts[1], 10) - 1;
            const birthDay = parseInt(parts[2], 10);
            const today = new Date();
            let age = today.getFullYear() - birthYear;
            const m = today.getMonth() - birthMonth;
            if (m < 0 || (m === 0 && today.getDate() < birthDay)) {
                age--;
            }
            if (age >= 1 && age <= 99 && ageInput) {
                ageInput.value = age;
            }
        }
    }

    if (dobInput && ageInput) {
        dobInput.addEventListener('change', function () {
            calculateAgeFromDob(this.value);
        });
        dobInput.addEventListener('input', function () {
            calculateAgeFromDob(this.value);
        });
        if (dobInput.value && !ageInput.value) {
            calculateAgeFromDob(dobInput.value);
        }
    }

    // Custom Multiselect Checkbox Dropdown for Subjects Needed
    const wrapper = document.getElementById('adminSubjectsWrapper');
    const toggle = document.getElementById('adminSubjectsToggle');
    const menu = document.getElementById('adminSubjectsMenu');
    const placeholder = document.getElementById('adminSubjectsPlaceholder');

    if (wrapper && toggle && menu && placeholder) {
        function updateSubjectsLabel() {
            const checkedBoxes = menu.querySelectorAll('.admin-subject-checkbox:checked');
            if (checkedBoxes.length === 0) {
                placeholder.textContent = 'Select Subjects';
                placeholder.classList.remove('has-value');
            } else if (checkedBoxes.length <= 2) {
                const names = Array.from(checkedBoxes).map(cb => cb.value);
                placeholder.textContent = names.join(', ');
                placeholder.classList.add('has-value');
            } else {
                placeholder.textContent = checkedBoxes.length + ' Subjects Selected';
                placeholder.classList.add('has-value');
            }
        }

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            wrapper.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                wrapper.classList.remove('open');
            }
        });

        @php
            $initialCurriculum = old('curriculum', $application->curriculum ?? '');
            $initialGrade = old('grade', $application->grade ?? '');
            $initialSubjects = [];
            if (old('subjects')) {
                $initialSubjects = is_array(old('subjects')) ? old('subjects') : [old('subjects')];
            } elseif (!empty($application->subjects)) {
                $initialSubjects = is_array($application->subjects)
                    ? $application->subjects
                    : array_values(array_filter(array_map('trim', explode(',', $application->subjects))));
            }
        @endphp

        const syncAdminSubjectHours = RadicleCascading.initSubjectHoursSync({
            sectionSelector: '#adminSubjectHoursSection',
            gridSelector: '#adminSubjectHoursGrid',
            totalBadgeSelector: '#adminSubjectHoursTotal',
            hourOptions: @json(\App\Models\Application::MONTHLY_HOUR_OPTIONS),
            initialHours: @json(old('subject_hours', $application->subject_hours ?? [])),
            variant: 'admin'
        });

        // Initialize Cascading: Curriculum -> Grade -> Subjects
        RadicleCascading.initMultiselectChain({
            curriculumSelect: '#curriculum',
            gradeSelect: '#grade',
            subjectsContainer: '#adminSubjectsMenu',
            placeholder: '#adminSubjectsPlaceholder',
            checkboxName: 'subjects[]',
            checkboxClass: 'admin-subject-checkbox',
            itemClass: 'admin-multiselect-item',
            defaultPlaceholder: 'Select Subjects',
            gradesUrl: "{{ route('api.cascading.grades') }}",
            subjectsUrl: "{{ route('api.cascading.subjects') }}",
            initialCurriculum: @json($initialCurriculum),
            initialGrade: @json($initialGrade),
            initialSubjects: @json($initialSubjects),
            onSelectionChanged: syncAdminSubjectHours
        });
    }

    // Country to Timezone & WhatsApp/Phone Dial Code Auto-Sync Logic
    const countrySelect = document.getElementById('country');
    const timezoneSelect = document.getElementById('timezone');
    const phoneInput = document.getElementById('phone_number');
    const secPhoneInput = document.getElementById('secondary_phone');

    const countryMetadata = {
        'India': { timezone: 'IST (GMT+5:30)', dialCode: '+91' },
        'UAE': { timezone: 'GST (GMT+4:00)', dialCode: '+971' },
        'Saudi Arabia': { timezone: 'AST (GMT+3:00)', dialCode: '+966' },
        'Maldives': { timezone: 'MMT (GMT+5:00)', dialCode: '+960' },
        'Qatar': { timezone: 'AST (GMT+3:00)', dialCode: '+974' },
        'Oman': { timezone: 'GST (GMT+4:00)', dialCode: '+968' },
        'Kuwait': { timezone: 'AST (GMT+3:00)', dialCode: '+965' },
        'Bahrain': { timezone: 'AST (GMT+3:00)', dialCode: '+973' }
    };

    if (countrySelect) {
        countrySelect.addEventListener('change', function () {
            const selected = this.value;
            if (countryMetadata[selected]) {
                if (timezoneSelect) {
                    timezoneSelect.value = countryMetadata[selected].timezone;
                }
                if (phoneInput) {
                    const currentVal = phoneInput.value.trim();
                    const dialCode = countryMetadata[selected].dialCode;
                    if (!currentVal || currentVal.match(/^\+\d{1,4}$/)) {
                        phoneInput.value = dialCode;
                    } else if (!currentVal.startsWith('+')) {
                        const clean = currentVal.replace(/^0+/, '');
                        phoneInput.value = dialCode + clean;
                    }
                }
                if (secPhoneInput) {
                    const secVal = secPhoneInput.value.trim();
                    const dialCode = countryMetadata[selected].dialCode;
                    if (!secVal || secVal.match(/^\+\d{1,4}$/)) {
                        secPhoneInput.value = dialCode;
                    }
                }
            }
        });
    }

    if (phoneInput && countrySelect) {
        phoneInput.addEventListener('input', function () {
            const val = this.value.trim();
            for (const [country, info] of Object.entries(countryMetadata)) {
                if (val.startsWith(info.dialCode) && countrySelect.value !== country) {
                    countrySelect.value = country;
                    if (timezoneSelect && countryMetadata[country]) {
                        timezoneSelect.value = countryMetadata[country].timezone;
                    }
                    break;
                }
            }
        });
    }
});
</script>
@endsection
