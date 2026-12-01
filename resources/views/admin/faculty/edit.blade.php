@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-user-edit me-2 text-primary"></i>Edit Faculty Profile</h4>
            <p class="text-muted fs-13 mb-0">Update profile information and assigned academic details for {{ $faculty->faculty_code }}.</p>
        </div>
        <div>
            <a href="{{ route('admin.faculty.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Faculty Directory
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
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

    <!-- Edit Faculty Card Form -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-edit me-2 text-primary"></i> Edit Faculty - {{ $faculty->faculty_code }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.faculty.update', $faculty->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Section 1: Basic & Contact Info -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-id me-2 fs-18"></i> 1. Profile & Contact Information
                    </h6>

                    <div class="row g-3 mb-3">
                        <!-- Faculty Code (Readonly) -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Faculty Code</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-barcode text-primary"></i></span>
                                <input type="text" class="form-control bg-white fw-bold text-primary" value="{{ $faculty->faculty_code }}" readonly>
                            </div>
                        </div>

                        <!-- Faculty Name -->
                        <div class="col-md-4">
                            <label for="name" class="form-label fw-semibold">Faculty Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-user"></i></span>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $faculty->user->name ?? '') }}" maxlength="60" required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-4">
                            <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-phone"></i></span>
                                <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $faculty->phone) }}" maxlength="15" pattern="[0-9]{1,15}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            </div>
                            <small class="text-muted fs-11">Max 15 digits, only numbers accepted</small>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Address, Country & Timezone -->
                    <div class="row g-3 mb-3">
                        <!-- Address -->
                        <div class="col-md-6">
                            <label for="address" class="form-label fw-semibold">Address / Location <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-map-pin"></i></span>
                                <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $faculty->address) }}" maxlength="120" required>
                            </div>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="col-md-3">
                            <label for="country" class="form-label fw-semibold">Country</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-flag"></i></span>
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
                            </div>
                            @error('country')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preferred Timezone -->
                        <div class="col-md-3">
                            <label for="timezone" class="form-label fw-semibold">Preferred Timezone</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-clock"></i></span>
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
                            </div>
                            @error('timezone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 3: Qualification, Experience & Status -->
                    <div class="row g-3">
                        <!-- Qualification -->
                        <div class="col-md-4">
                            <label for="qualification" class="form-label fw-semibold">Qualification <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-certificate"></i></span>
                                <input type="text" name="qualification" id="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification', $faculty->qualification) }}" required>
                            </div>
                            @error('qualification')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Experience -->
                        <div class="col-md-4">
                            <label for="experience" class="form-label fw-semibold">Experience <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-briefcase"></i></span>
                                <input type="text" name="experience" id="experience" class="form-control @error('experience') is-invalid @enderror" value="{{ old('experience', $faculty->experience) }}" maxlength="100" required>
                            </div>
                            @error('experience')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Account Status -->
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold">Account Status <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-toggle-right"></i></span>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $faculty->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $faculty->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Academic Assignments -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-school me-2 fs-18"></i> 2. Academic Assignments
                    </h6>

                    <div class="row g-3">
                        <!-- Curriculums Multiple Select Box with Scrollbar -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Curriculums Assigned <span class="text-danger">*</span>
                            </label>
                            @php
                                $selectedCurriculums = old('curriculums', is_array($faculty->curriculums) && count($faculty->curriculums) > 0 ? $faculty->curriculums : ($faculty->curriculum ? array_map('trim', explode(',', $faculty->curriculum)) : []));
                                if (is_string($selectedCurriculums)) {
                                    $selectedCurriculums = array_filter(array_map('trim', explode(',', $selectedCurriculums)));
                                }
                            @endphp
                            <div class="dropdown custom-multiselect-dropdown" id="curriculumsMultiselect">
                                <button class="form-select text-start d-flex align-items-center justify-content-between bg-white @error('curriculums') is-invalid @enderror" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    <span class="multiselect-label text-truncate text-muted">-- Select Curriculums --</span>
                                </button>
                                <div class="dropdown-menu w-100 p-2 shadow border" style="max-height: 200px; overflow-y: auto;">
                                    @foreach ($curriculums as $curr)
                                        <div class="form-check multiselect-item rounded hover-bg-light">
                                            <input class="form-check-input multiselect-opt" type="checkbox" name="curriculums[]" id="curr_edit_{{ $loop->index }}" value="{{ $curr->name }}" {{ is_array($selectedCurriculums) && in_array($curr->name, $selectedCurriculums) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-1 text-dark fw-medium w-100" style="cursor: pointer;" for="curr_edit_{{ $loop->index }}">
                                                {{ $curr->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <small class="text-muted fs-11 mt-1 d-block"><i class="ti ti-info-circle me-1"></i>Click select box to check curriculums</small>
                            @error('curriculums')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Grades Multiple Select Box with Scrollbar -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Grades Assigned <span class="text-danger">*</span>
                            </label>
                            <div class="dropdown custom-multiselect-dropdown" id="gradesMultiselect">
                                <button class="form-select text-start d-flex align-items-center justify-content-between bg-white @error('grades') is-invalid @enderror" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    <span class="multiselect-label text-truncate text-muted">-- Select Grades --</span>
                                </button>
                                <div class="dropdown-menu w-100 p-2 shadow border" style="max-height: 200px; overflow-y: auto;">
                                    @forelse ($grades as $grade)
                                        <div class="form-check multiselect-item rounded hover-bg-light">
                                            <input class="form-check-input multiselect-opt" type="checkbox" name="grades[]" id="grade_edit_{{ $loop->index }}" value="{{ $grade->name }}" {{ is_array(old('grades', $faculty->grades)) && in_array($grade->name, old('grades', $faculty->grades)) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-1 text-dark fw-medium w-100" style="cursor: pointer;" for="grade_edit_{{ $loop->index }}">
                                                {{ $grade->name }}
                                            </label>
                                        </div>
                                    @empty
                                        <div class="p-2 text-muted text-center fs-12">Select Curriculum first</div>
                                    @endforelse
                                </div>
                            </div>
                            <small class="text-muted fs-11 mt-1 d-block"><i class="ti ti-info-circle me-1"></i>Click select box to check grades</small>
                            @error('grades')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subjects Multiple Select Box with Scrollbar -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Subjects Assigned <span class="text-danger">*</span>
                            </label>
                            <div class="dropdown custom-multiselect-dropdown" id="subjectsMultiselect">
                                <button class="form-select text-start d-flex align-items-center justify-content-between bg-white @error('subjects') is-invalid @enderror" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    <span class="multiselect-label text-truncate text-muted">-- Select Subjects --</span>
                                </button>
                                <div class="dropdown-menu w-100 p-2 shadow border" style="max-height: 200px; overflow-y: auto;">
                                    @forelse ($subjects as $subject)
                                        <div class="form-check multiselect-item rounded hover-bg-light">
                                            <input class="form-check-input multiselect-opt" type="checkbox" name="subjects[]" id="subject_edit_{{ $loop->index }}" value="{{ $subject->subject_name }}" {{ is_array(old('subjects', $faculty->subjects)) && in_array($subject->subject_name, old('subjects', $faculty->subjects)) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-1 text-dark fw-medium w-100" style="cursor: pointer;" for="subject_edit_{{ $loop->index }}">
                                                {{ $subject->subject_name }} @if(!empty($subject->subject_code)) <span class="text-muted fs-11">({{ $subject->subject_code }})</span> @endif
                                            </label>
                                        </div>
                                    @empty
                                        <div class="p-2 text-muted text-center fs-12">Select Grade(s) first</div>
                                    @endforelse
                                </div>
                            </div>
                            <small class="text-muted fs-11 mt-1 d-block"><i class="ti ti-info-circle me-1"></i>Select grades above to view available subjects</small>
                            @error('subjects')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: User Authentication -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-lock me-2 fs-18"></i> 3. User Authentication
                    </h6>

                    <div class="row g-3 mb-3">
                        <!-- Authentication Email -->
                        <div class="col-md-12">
                            <label for="email" class="form-label fw-semibold">Authentication Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-mail"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $faculty->user->email ?? '') }}" maxlength="60" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- New Password -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">New Password <span class="text-muted fw-normal">(Leave blank to keep existing password)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-key"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" maxlength="60">
                            </div>
                            <small class="text-muted fs-11 d-block mt-1">Leave blank to keep existing password, or enter 6 to 60 characters to update.</small>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-shield-check"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" maxlength="60">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="form-action-buttons d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('admin.faculty.index') }}" class="btn btn-secondary px-4 me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="ti ti-check me-1"></i> Update Faculty Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.custom-multiselect-dropdown .dropdown-menu .multiselect-item {
    padding-left: 2.25rem !important;
    padding-right: 0.85rem !important;
    padding-top: 0.4rem !important;
    padding-bottom: 0.4rem !important;
    margin-bottom: 2px;
}
.custom-multiselect-dropdown .dropdown-menu .multiselect-opt {
    margin-left: -1.65rem !important;
    margin-top: 0.15rem !important;
    cursor: pointer;
}
.hover-bg-light:hover {
    background-color: #f1f5f9;
}
.custom-multiselect-dropdown .dropdown-menu::-webkit-scrollbar {
    width: 6px;
}
.custom-multiselect-dropdown .dropdown-menu::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 4px;
}
</style>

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
document.addEventListener('DOMContentLoaded', function() {
    // Country to Timezone Auto-Selection Logic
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

    // Phone number only digits restriction
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);
        });
        phoneInput.addEventListener('paste', function() {
            setTimeout(() => {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);
            }, 10);
        });
    }

    const curriculumsDropdown = document.getElementById('curriculumsMultiselect');
    const gradesDropdown = document.getElementById('gradesMultiselect');
    const subjectsDropdown = document.getElementById('subjectsMultiselect');

    function updateMultiselectLabel(container) {
        if (!container) return;
        const checkedOptions = container.querySelectorAll('.multiselect-opt:checked');
        const labelEl = container.querySelector('.multiselect-label');
        if (!labelEl) return;
        
        if (checkedOptions.length === 0) {
            let defaultText = '-- Select Options --';
            if (container.id === 'curriculumsMultiselect') defaultText = '-- Select Curriculums --';
            else if (container.id === 'gradesMultiselect') defaultText = '-- Select Grades --';
            else if (container.id === 'subjectsMultiselect') defaultText = '-- Select Subjects --';

            labelEl.textContent = defaultText;
            labelEl.classList.add('text-muted');
            labelEl.classList.remove('text-dark', 'fw-semibold');
        } else if (checkedOptions.length <= 2) {
            const names = Array.from(checkedOptions).map(cb => cb.value);
            labelEl.textContent = names.join(', ');
            labelEl.classList.remove('text-muted');
            labelEl.classList.add('text-dark', 'fw-semibold');
        } else {
            labelEl.textContent = checkedOptions.length + ' Selected';
            labelEl.classList.remove('text-muted');
            labelEl.classList.add('text-dark', 'fw-semibold');
        }
    }

    function bindCheckboxEvents(container, onChangeCallback) {
        if (!container) return;
        updateMultiselectLabel(container);
        container.querySelectorAll('.multiselect-opt').forEach(function(cb) {
            cb.addEventListener('change', function() {
                updateMultiselectLabel(container);
                if (typeof onChangeCallback === 'function') {
                    onChangeCallback();
                }
            });
        });
    }

    @php
        $facultyCurrs = is_array($faculty->curriculums) && count($faculty->curriculums) > 0
            ? $faculty->curriculums
            : ($faculty->curriculum ? array_map('trim', explode(',', $faculty->curriculum)) : []);
        if (is_string($facultyCurrs)) {
            $facultyCurrs = array_filter(array_map('trim', explode(',', $facultyCurrs)));
        }
    @endphp

    const initialCurriculums = @json(is_array(old('curriculums', $facultyCurrs)) ? old('curriculums', $facultyCurrs) : []);
    const initialGrades = @json(is_array(old('grades', $faculty->grades)) ? old('grades', $faculty->grades) : []);
    const initialSubjects = @json(is_array(old('subjects', $faculty->subjects)) ? old('subjects', $faculty->subjects) : []);

    function getSelectedCurriculums() {
        return curriculumsDropdown 
            ? Array.from(curriculumsDropdown.querySelectorAll('.multiselect-opt:checked')).map(c => c.value) 
            : [];
    }

    function getSelectedGrades() {
        return gradesDropdown 
            ? Array.from(gradesDropdown.querySelectorAll('.multiselect-opt:checked')).map(g => g.value) 
            : [];
    }

    function filterSubjects(currs, grds, preselectedSubjects) {
        const subjectsMenu = subjectsDropdown ? subjectsDropdown.querySelector('.dropdown-menu') : null;
        if (!subjectsMenu) return;

        const currentCurrs = currs !== undefined ? currs : getSelectedCurriculums();
        const currentGrds = grds !== undefined ? grds : getSelectedGrades();

        if (!currentCurrs || currentCurrs.length === 0) {
            subjectsMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12">Select Curriculum first</div>';
            if (subjectsDropdown) updateMultiselectLabel(subjectsDropdown);
            return;
        }

        if (!currentGrds || currentGrds.length === 0) {
            subjectsMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12">Select Grade(s) first</div>';
            if (subjectsDropdown) updateMultiselectLabel(subjectsDropdown);
            return;
        }

        subjectsMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12"><i class="ti ti-loader ti-spin me-1"></i>Loading subjects...</div>';

        const currentCheckedSubjects = preselectedSubjects !== undefined 
            ? preselectedSubjects 
            : (subjectsDropdown ? Array.from(subjectsDropdown.querySelectorAll('.multiselect-opt:checked')).map(cb => cb.value) : []);

        const params = new URLSearchParams();
        currentCurrs.forEach(c => params.append('curriculums[]', c));
        currentGrds.forEach(g => params.append('grades[]', g));

        fetch(`{{ route('api.cascading.subjects') }}?${params.toString()}`)
            .then(r => r.json())
            .then(subjects => {
                subjectsMenu.innerHTML = '';
                if (subjects && subjects.length > 0) {
                    const uniqueSubjects = [];
                    const seenSubjects = new Set();
                    subjects.forEach(s => {
                        const sName = s.subject_name;
                        if (!seenSubjects.has(sName)) {
                            seenSubjects.add(sName);
                            uniqueSubjects.push({
                                id: s.id,
                                subject_name: sName,
                                subject_code: s.subject_code,
                                curriculums: [s.curriculum || s.curriculum_name].filter(Boolean),
                                grades: [s.class || s.grade_name].filter(Boolean)
                            });
                        } else {
                            const existing = uniqueSubjects.find(item => item.subject_name === sName);
                            const curr = s.curriculum || s.curriculum_name;
                            if (existing && curr && !existing.curriculums.includes(curr)) {
                                existing.curriculums.push(curr);
                            }
                            const grd = s.class || s.grade_name;
                            if (existing && grd && !existing.grades.includes(grd)) {
                                existing.grades.push(grd);
                            }
                        }
                    });

                    uniqueSubjects.forEach((s, idx) => {
                        const isChecked = currentCheckedSubjects && currentCheckedSubjects.includes(s.subject_name);
                        const codeSpan = s.subject_code ? `<span class="text-muted fs-11 ms-1">(${s.subject_code})</span>` : '';
                        const currBadge = (currentCurrs.length > 1 && s.curriculums.length > 0)
                            ? `<span class="badge bg-light text-secondary border fs-11 ms-1">${s.curriculums.join(', ')}</span>`
                            : '';
                        const div = document.createElement('div');
                        div.className = 'form-check multiselect-item rounded hover-bg-light';
                        div.innerHTML = `
                            <input class="form-check-input multiselect-opt" type="checkbox" name="subjects[]" id="subject_edit_${idx}" value="${s.subject_name}" ${isChecked ? 'checked' : ''}>
                            <label class="form-check-label ms-1 text-dark fw-medium w-100 d-flex align-items-center justify-content-between" style="cursor: pointer;" for="subject_edit_${idx}">
                                <span>${s.subject_name} ${codeSpan}</span>
                                ${currBadge}
                            </label>
                        `;
                        subjectsMenu.appendChild(div);
                    });
                } else {
                    subjectsMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12">No subjects found for selected grades</div>';
                }
                bindCheckboxEvents(subjectsDropdown);
            })
            .catch(err => {
                console.error(err);
                subjectsMenu.innerHTML = '<div class="p-2 text-danger text-center fs-12">Error loading subjects</div>';
            });
    }

    function filterGrades(currs, preselectedGrades, preselectedSubjects) {
        const gradesMenu = gradesDropdown ? gradesDropdown.querySelector('.dropdown-menu') : null;
        if (!gradesMenu) return;

        if (!currs || currs.length === 0) {
            gradesMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12">Select Curriculum first</div>';
            if (gradesDropdown) updateMultiselectLabel(gradesDropdown);
            filterSubjects([], [], []);
            return;
        }

        gradesMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12"><i class="ti ti-loader ti-spin me-1"></i>Loading grades...</div>';

        const currentCheckedGrades = preselectedGrades !== undefined 
            ? preselectedGrades 
            : (gradesDropdown ? Array.from(gradesDropdown.querySelectorAll('.multiselect-opt:checked')).map(cb => cb.value) : []);

        const params = new URLSearchParams();
        currs.forEach(c => params.append('curriculums[]', c));

        fetch(`{{ route('api.cascading.grades') }}?${params.toString()}`)
            .then(r => r.json())
            .then(grades => {
                gradesMenu.innerHTML = '';
                if (grades && grades.length > 0) {
                    const uniqueGrades = [];
                    const seenGrades = new Set();
                    grades.forEach(g => {
                        if (!seenGrades.has(g.name)) {
                            seenGrades.add(g.name);
                            uniqueGrades.push({
                                id: g.id,
                                name: g.name,
                                curriculums: [g.curriculum_name].filter(Boolean)
                            });
                        } else {
                            const existing = uniqueGrades.find(item => item.name === g.name);
                            if (existing && g.curriculum_name && !existing.curriculums.includes(g.curriculum_name)) {
                                existing.curriculums.push(g.curriculum_name);
                            }
                        }
                    });

                    uniqueGrades.forEach((g, idx) => {
                        const isChecked = currentCheckedGrades && currentCheckedGrades.includes(g.name);
                        const currBadge = (currs.length > 1 && g.curriculums.length > 0)
                            ? `<span class="badge bg-light text-secondary border fs-11 ms-1">${g.curriculums.join(', ')}</span>`
                            : '';
                        const div = document.createElement('div');
                        div.className = 'form-check multiselect-item rounded hover-bg-light';
                        div.innerHTML = `
                            <input class="form-check-input multiselect-opt" type="checkbox" name="grades[]" id="grade_edit_${idx}" value="${g.name}" ${isChecked ? 'checked' : ''}>
                            <label class="form-check-label ms-1 text-dark fw-medium w-100 d-flex align-items-center justify-content-between" style="cursor: pointer;" for="grade_edit_${idx}">
                                <span>${g.name}</span>
                                ${currBadge}
                            </label>
                        `;
                        gradesMenu.appendChild(div);
                    });
                } else {
                    gradesMenu.innerHTML = '<div class="p-2 text-muted text-center fs-12">No grades found for selected curriculum(s)</div>';
                }

                bindCheckboxEvents(gradesDropdown, function() {
                    filterSubjects();
                });

                // Update subjects after grades are loaded
                const activeGrades = getSelectedGrades();
                filterSubjects(currs, activeGrades, preselectedSubjects);
            })
            .catch(err => {
                console.error(err);
                gradesMenu.innerHTML = '<div class="p-2 text-danger text-center fs-12">Error loading grades</div>';
            });
    }

    if (curriculumsDropdown) {
        bindCheckboxEvents(curriculumsDropdown, function() {
            const checkedCurrs = getSelectedCurriculums();
            filterGrades(checkedCurrs);
        });

        const initialCheckedCurrs = getSelectedCurriculums();
        if (initialCheckedCurrs.length > 0) {
            filterGrades(initialCheckedCurrs, initialGrades, initialSubjects);
        } else {
            filterGrades([], [], []);
        }

        // Client-side validation on form submit
        const form = curriculumsDropdown.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const checkedCurrs = curriculumsDropdown.querySelectorAll('.multiselect-opt:checked');
                const checkedGrades = gradesDropdown ? gradesDropdown.querySelectorAll('.multiselect-opt:checked') : [];
                const checkedSubjects = subjectsDropdown ? subjectsDropdown.querySelectorAll('.multiselect-opt:checked') : [];

                let hasError = false;
                if (checkedCurrs.length === 0) {
                    curriculumsDropdown.querySelector('button').classList.add('is-invalid');
                    hasError = true;
                } else {
                    curriculumsDropdown.querySelector('button').classList.remove('is-invalid');
                }

                if (checkedGrades.length === 0) {
                    if (gradesDropdown) gradesDropdown.querySelector('button').classList.add('is-invalid');
                    hasError = true;
                } else {
                    if (gradesDropdown) gradesDropdown.querySelector('button').classList.remove('is-invalid');
                }

                if (checkedSubjects.length === 0) {
                    if (subjectsDropdown) subjectsDropdown.querySelector('button').classList.add('is-invalid');
                    hasError = true;
                } else {
                    if (subjectsDropdown) subjectsDropdown.querySelector('button').classList.remove('is-invalid');
                }

                if (hasError) {
                    e.preventDefault();
                    curriculumsDropdown.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    }
});
</script>
@endsection
