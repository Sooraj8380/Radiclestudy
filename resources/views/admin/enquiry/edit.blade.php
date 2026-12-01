@extends('admin.layout')

@section('content')
<style>
/* Custom Multi-Select Dropdown Styles for Admin Enquiry Form */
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
            <h4 class="fw-bold mb-1"><i class="ti ti-edit me-2 text-primary"></i>Edit Enquiry</h4>
            <p class="text-muted fs-13 mb-0">Update the details for enquiry <strong>{{ $enquiry->enquiry_code ?? ('RSENQ-' . str_pad($enquiry->id, 7, '0', STR_PAD_LEFT)) }}</strong>.</p>
        </div>
        <div>
            <a href="{{ route('admin.enquiry.index') }}" class="btn btn-outline-secondary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-arrow-left me-1 fs-18"></i> Back to Enquiry List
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

    <!-- Edit Enquiry Form Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-forms me-2 text-primary"></i> Edit Enquiry Information
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.enquiry.update', $enquiry->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section 1: Academic & Student Information -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-school me-2 fs-18"></i> 1. Student & Academic Requirements
                    </h6>

                    <div class="row g-3">
                        <!-- Student Name -->
                        <div class="col-md-3">
                            <label for="student_name" class="form-label fw-semibold">Student Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-user-check"></i></span>
                                <input type="text" name="student_name" id="student_name" class="form-control @error('student_name') is-invalid @enderror" placeholder="Enter student name" value="{{ old('student_name', $enquiry->student_name) }}" maxlength="60" required>
                            </div>
                            @error('student_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Curriculum -->
                        <div class="col-md-3">
                            <label for="curriculum" class="form-label fw-semibold">Curriculum <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-book-2"></i></span>
                                <select name="curriculum" id="curriculum" class="form-select @error('curriculum') is-invalid @enderror" required>
                                    <option value="" disabled>Select Curriculum</option>
                                    @foreach ($curriculums as $curr)
                                        <option value="{{ $curr->name }}" {{ old('curriculum', $enquiry->curriculum) == $curr->name ? 'selected' : '' }}>{{ $curr->name }}</option>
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
                                        <option value="{{ $g->name }}" {{ old('grade', $enquiry->grade) == $g->name ? 'selected' : '' }}>{{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('grade')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Subjects Needed Custom Multi-Select Dropdown -->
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
                                            <input type="checkbox" name="subjects_needed[]" class="admin-subject-checkbox" value="{{ $sub->subject_name }}"
                                                {{ (is_array(old('subjects_needed')) && in_array($sub->subject_name, old('subjects_needed'))) || in_array($sub->subject_name, $currentSubjects) ? 'checked' : '' }}>
                                            <span>{{ $sub->subject_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('subjects_needed')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Location, Contact & Status -->
                <div class="bg-light p-3 rounded mb-4 border">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center">
                        <i class="ti ti-world me-2 fs-18"></i> 2. Location, Contact & Status
                    </h6>

                    <div class="row g-3">
                        <!-- Country -->
                        <div class="col-md-3">
                            <label for="country" class="form-label fw-semibold">Country <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-flag"></i></span>
                                <select name="country" id="country" class="form-select @error('country') is-invalid @enderror" required>
                                    <option value="" disabled>Select Country</option>
                                    <option value="India" {{ old('country', $enquiry->country) == 'India' ? 'selected' : '' }}>India (+91)</option>
                                    <option value="UAE" {{ old('country', $enquiry->country) == 'UAE' ? 'selected' : '' }}>UAE (+971)</option>
                                    <option value="Saudi Arabia" {{ old('country', $enquiry->country) == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia (+966)</option>
                                    <option value="Maldives" {{ old('country', $enquiry->country) == 'Maldives' ? 'selected' : '' }}>Maldives (+960)</option>
                                    <option value="Qatar" {{ old('country', $enquiry->country) == 'Qatar' ? 'selected' : '' }}>Qatar (+974)</option>
                                    <option value="Oman" {{ old('country', $enquiry->country) == 'Oman' ? 'selected' : '' }}>Oman (+968)</option>
                                    <option value="Kuwait" {{ old('country', $enquiry->country) == 'Kuwait' ? 'selected' : '' }}>Kuwait (+965)</option>
                                    <option value="Bahrain" {{ old('country', $enquiry->country) == 'Bahrain' ? 'selected' : '' }}>Bahrain (+973)</option>
                                </select>
                            </div>
                            @error('country')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Timezone -->
                        <div class="col-md-3">
                            <label for="timezone" class="form-label fw-semibold">Preferred Timezone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-clock"></i></span>
                                <select name="timezone" id="timezone" class="form-select @error('timezone') is-invalid @enderror" required>
                                    <option value="" disabled>Select Timezone</option>
                                    <option value="IST (GMT+5:30)" {{ old('timezone', $enquiry->timezone) == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                    <option value="GST (GMT+4:00)" {{ old('timezone', $enquiry->timezone) == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                    <option value="AST (GMT+3:00)" {{ old('timezone', $enquiry->timezone) == 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00)</option>
                                    <option value="MMT (GMT+5:00)" {{ old('timezone', $enquiry->timezone) == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                </select>
                            </div>
                            @error('timezone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- WhatsApp Number -->
                        <div class="col-md-3">
                            <label for="whatsapp_number" class="form-label fw-semibold">WhatsApp Number <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-brand-whatsapp text-success"></i></span>
                                <input type="tel" name="whatsapp_number" id="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" placeholder="e.g. +91 8276352436" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '').slice(0, 20)" value="{{ old('whatsapp_number', $enquiry->whatsapp_number) }}" maxlength="20" required>
                            </div>
                            @error('whatsapp_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Parent Name -->
                        <div class="col-md-3">
                            <label for="parent_name" class="form-label fw-semibold">Parent Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="ti ti-users"></i></span>
                                <input type="text" name="parent_name" id="parent_name" class="form-control @error('parent_name') is-invalid @enderror" placeholder="Enter parent name" value="{{ old('parent_name', $enquiry->parent_name) }}" maxlength="60" required>
                            </div>
                            @error('parent_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Enquiry Status (Readonly) -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            @php
                                $statusLabels = [
                                    'new'       => 'New',
                                    'followup'  => 'Followup',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled',
                                ];
                                $statusLabel = $statusLabels[$enquiry->status] ?? ucfirst($enquiry->status);
                            @endphp
                            <input type="hidden" name="status" value="{{ $enquiry->status }}">
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="ti ti-lock fs-15"></i></span>
                                <input type="text" class="form-control bg-light text-dark fw-semibold" value="{{ $statusLabel }} (Readonly)" readonly>
                            </div>
                            <small class="text-muted fs-11 mt-1 d-block">
                                <i class="ti ti-info-circle me-1"></i>Status can only be updated from the <a href="{{ route('admin.enquiry.show', $enquiry->id) }}" class="text-primary text-decoration-none fw-semibold">Enquiry Details</a> page.
                            </small>
                        </div>
                    </div>
                </div>
                <!-- Form Action Buttons -->
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('admin.enquiry.index') }}" class="btn btn-light px-4">Cancel</a>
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
            $initialCurriculum = old('curriculum', $enquiry->curriculum ?? '');
            $initialGrade = old('grade', $enquiry->grade ?? '');
            $initialSubjects = [];
            if (old('subjects_needed')) {
                $initialSubjects = is_array(old('subjects_needed')) ? old('subjects_needed') : [old('subjects_needed')];
            } elseif (!empty($enquiry->subjects_needed)) {
                $initialSubjects = is_array($enquiry->subjects_needed)
                    ? $enquiry->subjects_needed
                    : array_values(array_filter(array_map('trim', explode(',', $enquiry->subjects_needed))));
            }
        @endphp

        // Initialize Cascading: Curriculum -> Grade -> Subjects
        RadicleCascading.initMultiselectChain({
            curriculumSelect: '#curriculum',
            gradeSelect: '#grade',
            subjectsContainer: '#adminSubjectsMenu',
            placeholder: '#adminSubjectsPlaceholder',
            checkboxName: 'subjects_needed[]',
            checkboxClass: 'admin-subject-checkbox',
            itemClass: 'admin-multiselect-item',
            defaultPlaceholder: 'Select Subjects',
            gradesUrl: "{{ route('api.cascading.grades') }}",
            subjectsUrl: "{{ route('api.cascading.subjects') }}",
            initialCurriculum: @json($initialCurriculum),
            initialGrade: @json($initialGrade),
            initialSubjects: @json($initialSubjects)
        });
    }

    // Country, Timezone & WhatsApp Dial Code Smart Auto-Sync Logic
    const countrySelect = document.getElementById('country');
    const timezoneSelect = document.getElementById('timezone');
    const whatsappInput = document.getElementById('whatsapp_number');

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
                if (whatsappInput) {
                    const currentVal = whatsappInput.value.trim();
                    const dialCode = countryMetadata[selected].dialCode;
                    if (!currentVal || currentVal.match(/^\+\d{1,4}$/)) {
                        whatsappInput.value = dialCode;
                    } else if (!currentVal.startsWith('+')) {
                        const clean = currentVal.replace(/^0+/, '');
                        whatsappInput.value = dialCode + clean;
                    }
                }
            }
        });
    }

    if (whatsappInput && countrySelect) {
        whatsappInput.addEventListener('input', function () {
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
