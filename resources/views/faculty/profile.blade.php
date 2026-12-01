@extends('faculty.layout')

@section('content')
<div class="content p-4">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-user-circle me-2 text-success"></i>Faculty Profile & Account
            </h4>
            <p class="text-muted fs-13 mb-0">View your academic assignment details and update your contact information or password.</p>
        </div>
        <div>
            <a href="{{ route('faculty.dashboard') }}" class="btn btn-outline-secondary btn-md fw-semibold">
                <i class="ti ti-arrow-left me-1"></i> Back to Dashboard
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following errors:</strong>
            </div>
            <ul class="mb-0 ps-4 fs-13">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Profile Card & Academic Details -->
        <div class="col-lg-4">
            <!-- Profile Identity Card -->
            <div class="card shadow-sm border-0 mb-4 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="avatar bg-success text-white rounded-circle mx-auto d-flex align-items-center justify-content-center fw-bold fs-32 shadow-sm" style="width: 90px; height: 90px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                    @if($faculty)
                        <span class="badge bg-success text-white fs-12 px-3 py-1.5 fw-bold mb-2">
                            <i class="ti ti-barcode me-1"></i> {{ $faculty->faculty_code }}
                        </span>
                        <div class="mb-3">
                            <span class="badge {{ $faculty->status === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} fs-12 px-2.5 py-1 fw-bold uppercase">
                                {{ ucfirst($faculty->status) }} Faculty
                            </span>
                        </div>
                    @endif

                    <hr class="my-3 text-muted">

                    <div class="text-start fs-13">
                        <div class="d-flex align-items-center mb-2.5 text-muted">
                            <i class="ti ti-mail me-2 text-success fs-16"></i>
                            <span class="text-truncate text-dark fw-medium" title="{{ $user->email }}">{{ $user->email }}</span>
                        </div>
                        @if($faculty)
                            <div class="d-flex align-items-center mb-2.5 text-muted">
                                <i class="ti ti-phone me-2 text-success fs-16"></i>
                                <span class="text-dark fw-medium">{{ $faculty->phone }}</span>
                            </div>
                            <div class="d-flex align-items-center mb-2.5 text-muted">
                                <i class="ti ti-map-pin me-2 text-success fs-16"></i>
                                <span class="text-dark fw-medium">{{ $faculty->address }}</span>
                            </div>
                            @if($faculty->country)
                                <div class="d-flex align-items-center mb-2.5 text-muted">
                                    <i class="ti ti-flag me-2 text-success fs-16"></i>
                                    <span class="text-dark fw-medium">{{ $faculty->country }}</span>
                                </div>
                            @endif
                            @if($faculty->timezone)
                                <div class="d-flex align-items-center mb-2.5 text-muted">
                                    <i class="ti ti-clock me-2 text-success fs-16"></i>
                                    <span class="text-dark fw-medium">{{ $faculty->timezone }}</span>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Profile Statistics Grid -->
                <div class="card-footer bg-light p-3 border-top">
                    <div class="row text-center g-2">
                        <div class="col-4 border-end">
                            <span class="text-muted fs-11 uppercase d-block">Batches</span>
                            <span class="fw-bold text-dark fs-16">{{ $stats['total_batches'] ?? 0 }}</span>
                        </div>
                        <div class="col-4 border-end">
                            <span class="text-muted fs-11 uppercase d-block">Students</span>
                            <span class="fw-bold text-dark fs-16">{{ $stats['total_students'] ?? 0 }}</span>
                        </div>
                        <div class="col-4">
                            <span class="text-muted fs-11 uppercase d-block">Tuitions</span>
                            <span class="fw-bold text-dark fs-16">{{ $stats['total_tuitions'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Specializations Card -->
            @if($faculty)
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 fs-14">
                            <i class="ti ti-books me-2 text-success"></i> Academic Specializations
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <!-- Curriculums -->
                        <div class="mb-3">
                            <label class="text-muted fs-11 fw-bold uppercase d-block mb-1.5">Assigned Curricula</label>
                            @if(is_array($faculty->curriculums) && count($faculty->curriculums) > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($faculty->curriculums as $curr)
                                        <span class="badge bg-info-subtle text-info px-2.5 py-1 fs-11 fw-semibold">{{ $curr }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-12">No curricula listed</span>
                            @endif
                        </div>

                        <!-- Grades -->
                        <div class="mb-3">
                            <label class="text-muted fs-11 fw-bold uppercase d-block mb-1.5">Assigned Grades</label>
                            @if(is_array($faculty->grades) && count($faculty->grades) > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($faculty->grades as $grd)
                                        <span class="badge bg-success-subtle text-success px-2.5 py-1 fs-11 fw-semibold">{{ $grd }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-12">No grades listed</span>
                            @endif
                        </div>

                        <!-- Subjects -->
                        <div>
                            <label class="text-muted fs-11 fw-bold uppercase d-block mb-1.5">Assigned Subjects</label>
                            @if(is_array($faculty->subjects) && count($faculty->subjects) > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($faculty->subjects as $subj)
                                        <span class="badge bg-light text-dark border px-2.5 py-1 fs-11 fw-semibold">{{ $subj }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted fs-12">No subjects listed</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Edit Profile Form -->
        <div class="col-lg-8">
            <!-- Edit Profile & Credentials Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="card-title mb-0 fw-bold text-dark fs-15">
                        <i class="ti ti-edit me-2 text-primary"></i> Edit Profile & Login Credentials
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('faculty.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Section 1: Contact & Profile Info -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark fs-13 uppercase mb-3 d-flex align-items-center">
                                <i class="ti ti-id me-2 text-success"></i> 1. Contact & Professional Details
                            </h6>

                            <div class="row g-3">
                                <!-- Faculty Name (Readonly) -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-13">Full Name</label>
                                    <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly>
                                    <small class="text-muted fs-11">Name cannot be changed by staff</small>
                                </div>

                                <!-- Authentication Email (Readonly) -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold fs-13">Authentication Email (Login ID)</label>
                                    <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                                    <small class="text-muted fs-11">Authentication email is managed by Administrator</small>
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold fs-13">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $faculty->phone ?? '') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Qualification -->
                                <div class="col-md-6">
                                    <label for="qualification" class="form-label fw-semibold fs-13">Qualification <span class="text-danger">*</span></label>
                                    <input type="text" name="qualification" id="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification', $faculty->qualification ?? '') }}" required>
                                    @error('qualification')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Experience -->
                                <div class="col-md-6">
                                    <label for="experience" class="form-label fw-semibold fs-13">Experience <span class="text-danger">*</span></label>
                                    <input type="text" name="experience" id="experience" class="form-control @error('experience') is-invalid @enderror" value="{{ old('experience', $faculty->experience ?? '') }}" required>
                                    @error('experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div class="col-md-6">
                                    <label for="address" class="form-label fw-semibold fs-13">Address <span class="text-danger">*</span></label>
                                    <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $faculty->address ?? '') }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Country -->
                                <div class="col-md-6">
                                    <label for="country" class="form-label fw-semibold fs-13">Country</label>
                                    <select name="country" id="country" class="form-select @error('country') is-invalid @enderror" onchange="updateFacultyTimezone(this.value)">
                                        <option value="" disabled {{ old('country', $faculty->country ?? '') ? '' : 'selected' }}>Select Country</option>
                                        <option value="India" {{ old('country', $faculty->country ?? '') == 'India' ? 'selected' : '' }}>India</option>
                                        <option value="Maldives" {{ old('country', $faculty->country ?? '') == 'Maldives' ? 'selected' : '' }}>Maldives</option>
                                        <option value="UAE" {{ old('country', $faculty->country ?? '') == 'UAE' ? 'selected' : '' }}>UAE</option>
                                        <option value="Other" {{ (old('country', $faculty->country ?? '') == 'Other' || (!in_array(old('country', $faculty->country ?? ''), ['', 'India', 'Maldives', 'UAE']) && !empty(old('country', $faculty->country ?? '')))) ? 'selected' : '' }}>Other</option>
                                        @if(!empty($faculty->country) && !in_array($faculty->country, ['India', 'Maldives', 'UAE', 'Other']))
                                            <option value="{{ $faculty->country }}" selected>{{ $faculty->country }}</option>
                                        @endif
                                    </select>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Preferred Timezone -->
                                <div class="col-md-6">
                                    <label for="timezone" class="form-label fw-semibold fs-13">Preferred Timezone</label>
                                    <select name="timezone" id="timezone" class="form-select @error('timezone') is-invalid @enderror">
                                        <option value="" disabled {{ old('timezone', $faculty->timezone ?? '') ? '' : 'selected' }}>Select Timezone</option>
                                        <option value="IST (GMT+5:30)" {{ old('timezone', $faculty->timezone ?? '') == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                        <option value="MMT (GMT+5:00)" {{ old('timezone', $faculty->timezone ?? '') == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                        <option value="GST (GMT+4:00)" {{ old('timezone', $faculty->timezone ?? '') == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                        <option value="Other" {{ (old('timezone', $faculty->timezone ?? '') == 'Other' || (!in_array(old('timezone', $faculty->timezone ?? ''), ['', 'IST (GMT+5:30)', 'MMT (GMT+5:00)', 'GST (GMT+4:00)']) && !empty(old('timezone', $faculty->timezone ?? '')))) ? 'selected' : '' }}>Other</option>
                                        @if(!empty($faculty->timezone) && !in_array($faculty->timezone, ['IST (GMT+5:30)', 'MMT (GMT+5:00)', 'GST (GMT+4:00)', 'Other']))
                                            <option value="{{ $faculty->timezone }}" selected>{{ $faculty->timezone }}</option>
                                        @endif
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <!-- Section 2: Change Password -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark fs-13 uppercase mb-3 d-flex align-items-center">
                                <i class="ti ti-lock me-2 text-success"></i> 2. Change Login Password (Optional)
                            </h6>
                            <p class="text-muted fs-12 mb-3">Leave blank if you do not wish to update your login password.</p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold fs-13">New Password</label>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                                    <small class="text-muted fs-11">Minimum 6 characters</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold fs-13">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
                            <a href="{{ route('faculty.dashboard') }}" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-success fw-semibold px-4">
                                <i class="ti ti-device-floppy me-1"></i> Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function updateFacultyTimezone(countryVal) {
    const tzSelect = document.getElementById('timezone');
    if (!tzSelect || !countryVal) return;
    const timezoneMap = {
        'India': 'IST (GMT+5:30)',
        'Maldives': 'MMT (GMT+5:00)',
        'UAE': 'GST (GMT+4:00)'
    };
    if (timezoneMap[countryVal]) {
        tzSelect.value = timezoneMap[countryVal];
        if (typeof window.jQuery !== 'undefined') {
            window.jQuery(tzSelect).val(timezoneMap[countryVal]).trigger('change');
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById('country');
    if (countrySelect) {
        countrySelect.addEventListener('change', function () {
            updateFacultyTimezone(this.value);
        });
        if (typeof window.jQuery !== 'undefined') {
            window.jQuery(countrySelect).on('change select2:select', function () {
                updateFacultyTimezone(this.value);
            });
        }
    }
});

</script>
@endsection
