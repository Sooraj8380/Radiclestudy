<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form - Radicle Study</title>
    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('user_assets/styles.css') }}">
    <link rel="icon" href="{{ asset('user_assets/img/favicon.png') }}">
    <script>
        window.RadicleRoutes = {
            cascadingGrades: "{{ route('api.cascading.grades') }}",
            cascadingSubjects: "{{ route('api.cascading.subjects') }}",
            cascadingFaculties: "{{ route('api.cascading.faculties') }}",
            studentByEnrollment: "{{ route('api.student.by-enrollment') }}"
        };
    </script>
    <script src="{{ asset('js/cascading.js') }}"></script>

    <style>
        /* Custom Multi-Select Dropdown Styles for Application Form */
        .custom-multiselect-wrapper {
            position: relative;
            width: 100%;
        }
        .custom-multiselect-toggle {
            display: flex !important;
            align-items: center !important;
            height: 52px !important;
            padding: 0 42px 0 18px !important;
            box-sizing: border-box !important;
            cursor: pointer !important;
            user-select: none !important;
        }
        .multiselect-placeholder-text {
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            line-height: 1.2 !important;
            margin: 0 !important;
            padding: 0 !important;
            color: #718096;
            font-family: 'Inter', var(--font-main, sans-serif);
            font-size: 14px;
            font-weight: 400;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .multiselect-placeholder-text.has-value {
            color: #111827;
            font-weight: 500;
        }
        .custom-multiselect-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            width: 100%;
            max-height: 220px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #eaecf0;
            border-radius: 12px;
            box-shadow: 0px 12px 32px rgba(0, 0, 0, 0.12);
            z-index: 9999;
            padding: 8px;
        }
        .custom-multiselect-wrapper.open .custom-multiselect-menu {
            display: block;
        }
        .multiselect-checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            color: #344054;
            transition: background-color 0.15s ease;
            user-select: none;
            margin-bottom: 2px;
        }
        .multiselect-checkbox-item:hover {
            background-color: #F2F8F3;
            color: #0B5D36;
        }
        .multiselect-checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #0B5D36;
            cursor: pointer;
            border-radius: 4px;
        }
        .custom-multiselect-menu::-webkit-scrollbar {
            width: 6px;
        }
        .custom-multiselect-menu::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .subject-hours-block {
            background: #F6FBF7;
            border: 1px solid #C8E2D0;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }
        .subject-hours-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }
        .subject-hours-heading {
            font-family: 'Plus Jakarta Sans', var(--font-main, sans-serif);
            font-size: 15px;
            font-weight: 700;
            color: #0B5D36;
        }
        .subject-hours-total-pill {
            background: #0B5D36;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
        }
        .subject-hours-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .subject-hours-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .subject-hours-label {
            font-family: 'Inter', var(--font-main, sans-serif);
            font-size: 13px;
            font-weight: 600;
            color: #1D2939;
        }
        @media (max-width: 992px) {
            .subject-hours-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 14px;
            }
        }
        @media (max-width: 640px) {
            .subject-hours-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>


    <!-- APPLICATION FORM HERO BANNER START -->
    <section class="app-form-hero-banner">

        <!-- Banner Top-Left Logo (White Logo for dark background) -->
        <a href="{{ route('index') }}" class="app-banner-logo">
            <img src="{{asset('user_assets/img/footer-logo.png')}}" alt="Radicle Study Logo" class="app-logo-img"
                onerror="this.src='{{asset('user_assets/img/logo.png')}}'">
        </a>

        <div class="app-form-hero-container">
            <div class="app-form-hero-content">

                <h1 class="app-form-title">
                    Take the First Step Towards<br>
                    <span class="highlight-green">Excellence</span>
                </h1>

                <span class="app-form-title-line"></span>

                <p class="app-form-desc">
                    Join Radicle Study and experience personalized learning that brings out the best in you.
                </p>

            </div>
        </div>
    </section>
    <!-- OUR LEARNING PHILOSOPHY SECTION START -->
    <section class="learning-philosophy-section">
        <div class="learning-philosophy-container">
            <div class="philosophy-card">

                <!-- Left Info Group (Icon & Title) -->
                <div class="philosophy-header">
                    <div class="philosophy-icon-circle">
                        <svg width="54" height="54" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="#0B5D36" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M2 12H22" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M12 2C14.5013 4.73835 15.9228 8.29203 16 12C15.9228 15.708 14.5013 19.2617 12 22C9.49872 19.2617 8.07725 15.708 8 12C8.07725 8.29203 9.49872 4.73835 12 2V2Z"
                                stroke="#0B5D36" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h2 class="philosophy-title">Our Learning <br>Philosophy</h2>
                </div>

                <!-- Divider Line -->
                <div class="philosophy-divider"></div>

                <!-- Right Quote Group -->
                <div class="philosophy-quote-wrap">
                    <img src="{{asset('user_assets/img/quotes.svg')}}">
                    <p class="philosophy-text">
                        Most of our pedagogy and curriculum is based on the <strong class="highlight-bold-green">Common
                            European Framework (CEF) for Languages of the Council of Europe.</strong> This framework
                        structures nowadays the teaching of learning of foreign languages in all the professional and
                        serious institutions.
                    </p>
                </div>

            </div>
        </div>
    </section>
    <!-- OUR LEARNING PHILOSOPHY SECTION END -->

    <!-- APPLICATION FORM SECTION START -->
    <section class="app-form-section">
        <div class="app-form-container">

            @if (session('success'))
                <div class="alert alert-success" style="padding: 14px 18px; margin-bottom: 24px; border-radius: 10px; background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; font-size: 15px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="padding: 14px 18px; margin-bottom: 24px; border-radius: 10px; background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; font-size: 14px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="app-main-form" action="{{ route('application.store') }}" method="POST">
                @csrf
                @if (isset($enquiry) && $enquiry)
                    <input type="hidden" name="enquiry_token" value="{{ $enquiry->token }}">
                    <input type="hidden" name="enquiry_id" value="{{ old('enquiry_id', $enquiry->id) }}">
                    <div class="alert alert-info d-flex align-items-center mb-3" style="padding: 12px 18px; border-radius: 10px; background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 14px;">
                        <span style="font-weight: 600;">Form pre-filled from Enquiry ({{ $enquiry->enquiry_code ?? ('RSENQ-' . $enquiry->id) }}). Please complete any remaining details.</span>
                    </div>
                @endif

                <!-- FIRST LIGHT FORM CARD (Frame 2297) -->
                <div class="app-form-card">

                    <!-- Form Title -->
                    <div class="app-form-header">
                        <h2 class="app-form-card-title">Application Form</h2>
                        <span class="app-form-title-line"></span>
                    </div>

                    <!-- SECTION 1: STUDENT INFORMATION -->
                    <div class="form-group-block">
                        <div class="form-group-bar">
                            <h3 class="form-group-title">Student Information</h3>
                        </div>

                        <!-- Row 1: Student Status & Enrollment Number -->
                        <div class="form-row form-row-2">
                            <div class="input-wrap select-wrap">
                                <select name="student_type" id="studentTypeSelect" class="app-select" required>
                                    <option value="New Joinee" {{ old('student_type', 'New Joinee') == 'New Joinee' ? 'selected' : '' }}>New Joinee</option>
                                    <option value="Existing Student" {{ old('student_type') == 'Existing Student' ? 'selected' : '' }}>Existing Student (Already Enrolled)</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="input-wrap" id="enrollmentWrap" style="{{ old('student_type') == 'Existing Student' ? '' : 'display: none;' }}">
                                <input type="text" name="enrollment_number" id="enrollmentInput" class="app-input" placeholder="Enrollment Number / Student ID" maxlength="50" value="{{ old('enrollment_number') }}" autocomplete="off">
                                <div id="userEnrollmentFeedback" style="font-size: 13px; margin-top: 6px;"></div>
                            </div>
                        </div>

                        <!-- Row 2: Full Name & Primary Email ID -->
                        <div class="form-row form-row-2">
                            <div class="input-wrap">
                                <input type="text" name="student_name" class="app-input" placeholder="Full Name" maxlength="80" value="{{ old('student_name', $enquiry->student_name ?? '') }}" required>
                            </div>
                            <div class="input-wrap">
                                <input type="email" name="email" class="app-input" placeholder="Primary Email ID" maxlength="60" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <!-- Row 3: Date of Birth, Age, Gender -->
                        <div class="form-row form-row-dob-age-gender">
                            <div class="input-wrap">
                                <input type="{{ old('dob') ? 'date' : 'text' }}" name="dob" id="dobInput" class="app-input" placeholder="Date of Birth" max="{{ date('Y-m-d') }}"
                                    onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" value="{{ old('dob') }}">
                            </div>
                            <div class="input-wrap">
                                <input type="number" name="age" id="ageInput" class="app-input" placeholder="Age" min="1" max="99" oninput="if(this.value.length > 2) this.value = this.value.slice(0, 2)" value="{{ old('age') }}">
                            </div>
                            <div class="input-wrap select-wrap">
                                <select name="gender" class="app-select">
                                    <option value="" disabled {{ old('gender') ? '' : 'selected' }} hidden>Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <!-- Row 4: Curriculum, Grade, Subjects -->
                        <div class="form-row form-row-3">
                            <div class="input-wrap select-wrap">
                                <select name="curriculum" id="applicationCurriculum" class="app-select" required>
                                    <option value="" disabled {{ old('curriculum', $enquiry->curriculum ?? '') ? '' : 'selected' }} hidden>Curriculum</option>
                                    @foreach ($curriculums as $curriculum)
                                        <option value="{{ $curriculum->name }}" {{ old('curriculum', $enquiry->curriculum ?? '') == $curriculum->name ? 'selected' : '' }}>{{ $curriculum->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="input-wrap select-wrap">
                                <select name="grade" id="applicationGrade" class="app-select" required>
                                    <option value="" disabled {{ old('grade', $enquiry->grade ?? '') ? '' : 'selected' }} hidden>Grade</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->name }}" {{ old('grade', $enquiry->grade ?? '') == $grade->name ? 'selected' : '' }}>{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="input-wrap select-wrap custom-multiselect-wrapper" id="subjectsMultiselectWrapper">
                                <div class="app-select custom-multiselect-toggle d-flex align-items-center justify-content-between" id="subjectsDropdownToggle">
                                    <span class="multiselect-placeholder-text" id="subjectsPlaceholder">Subjects</span>
                                </div>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" style="pointer-events: none;">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <div class="custom-multiselect-menu" id="subjectsDropdownMenu">
                                    @foreach ($subjects as $subject)
                                        @php
                                            $isSubjectChecked = false;
                                            if (old('subjects')) {
                                                $isSubjectChecked = is_array(old('subjects')) ? in_array($subject->subject_name, old('subjects')) : (old('subjects') == $subject->subject_name);
                                            } elseif (isset($enquiry) && $enquiry->subjects_needed) {
                                                $enquirySubs = array_map('trim', explode(',', $enquiry->subjects_needed));
                                                $isSubjectChecked = in_array($subject->subject_name, $enquirySubs);
                                            }
                                        @endphp
                                        <label class="multiselect-checkbox-item">
                                            <input type="checkbox" name="subjects[]" class="subject-checkbox-opt" value="{{ $subject->subject_name }}" {{ $isSubjectChecked ? 'checked' : '' }}>
                                            <span>{{ $subject->subject_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Per-Subject Monthly Hours Selection -->
                        <div id="userSubjectHoursSection" class="subject-hours-block" style="display: none;">
                            <div class="subject-hours-header">
                                <span class="subject-hours-heading">Monthly Hours per Selected Subject <span style="color: #d92d20;">*</span></span>
                                <span id="userSubjectHoursTotal" class="subject-hours-total-pill">Total: 0 Hrs / Month</span>
                            </div>
                            <div id="userSubjectHoursGrid" class="subject-hours-grid"></div>
                        </div>

                        <!-- Row 5: Location, Country & Time Zone -->
                        <div class="form-row form-row-3">
                            <div class="input-wrap">
                                <input type="text" name="location" class="app-input" placeholder="Location" maxlength="150" value="{{ old('location') }}" required>
                            </div>
                            <div class="input-wrap select-wrap">
                                <select name="country" id="countrySelect" class="app-select">
                                    <option value="" disabled {{ old('country', $enquiry->country ?? '') ? '' : 'selected' }} hidden>Country</option>
                                    <option value="India" {{ old('country', $enquiry->country ?? '') == 'India' ? 'selected' : '' }}>India (+91)</option>
                                    <option value="UAE" {{ old('country', $enquiry->country ?? '') == 'UAE' ? 'selected' : '' }}>UAE (+971)</option>
                                    <option value="Saudi Arabia" {{ old('country', $enquiry->country ?? '') == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia (+966)</option>
                                    <option value="Maldives" {{ old('country', $enquiry->country ?? '') == 'Maldives' ? 'selected' : '' }}>Maldives (+960)</option>
                                    <option value="Qatar" {{ old('country', $enquiry->country ?? '') == 'Qatar' ? 'selected' : '' }}>Qatar (+974)</option>
                                    <option value="Oman" {{ old('country', $enquiry->country ?? '') == 'Oman' ? 'selected' : '' }}>Oman (+968)</option>
                                    <option value="Kuwait" {{ old('country', $enquiry->country ?? '') == 'Kuwait' ? 'selected' : '' }}>Kuwait (+965)</option>
                                    <option value="Bahrain" {{ old('country', $enquiry->country ?? '') == 'Bahrain' ? 'selected' : '' }}>Bahrain (+973)</option>
                                    <option value="Other" {{ old('country', $enquiry->country ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="input-wrap select-wrap">
                                <select name="timezone" id="timezoneSelect" class="app-select">
                                    <option value="" disabled {{ old('timezone', $enquiry->timezone ?? '') ? '' : 'selected' }} hidden>Time Zone</option>
                                    <option value="IST (GMT+5:30)" {{ old('timezone', $enquiry->timezone ?? '') == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                    <option value="GST (GMT+4:00)" {{ old('timezone', $enquiry->timezone ?? '') == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                    <option value="AST (GMT+3:00)" {{ old('timezone', $enquiry->timezone ?? '') == 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00)</option>
                                    <option value="MMT (GMT+5:00)" {{ old('timezone', $enquiry->timezone ?? '') == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                    <option value="Other" {{ old('timezone', $enquiry->timezone ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <!-- Row 6: Preferred Time for Class -->
                        <div class="form-row form-row-1">
                            <div class="input-wrap">
                                <input type="text" name="preferred_time" class="app-input" placeholder="Preferred Time for Class (Available timing by student, e.g. Weekdays 5:00 PM - 7:00 PM, Weekends)" maxlength="120" value="{{ old('preferred_time') }}">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: PARENTS / GUARDIAN INFORMATION -->
                    <div class="form-group-block">
                        <div class="form-group-bar">
                            <h3 class="form-group-title">Parents/ Guardian Information</h3>
                        </div>

                        <!-- Row 1: Parent/ Guardian Full Name -->
                        <div class="form-row form-row-1">
                            <div class="input-wrap">
                                <input type="text" name="parent_name" class="app-input" placeholder="Parent/ Guardian Full Name" maxlength="80" value="{{ old('parent_name', $enquiry->parent_name ?? '') }}" required>
                            </div>
                        </div>

                        <!-- Row 2: Relationship & Primary Phone Number -->
                        <div class="form-row form-row-2">
                            <div class="input-wrap select-wrap">
                                <select name="relationship" class="app-select">
                                    <option value="" disabled {{ old('relationship') ? '' : 'selected' }} hidden>Relationship with Student</option>
                                    <option value="Father" {{ old('relationship') == 'Father' ? 'selected' : '' }}>Father</option>
                                    <option value="Mother" {{ old('relationship') == 'Mother' ? 'selected' : '' }}>Mother</option>
                                    <option value="Guardian" {{ old('relationship') == 'Guardian' ? 'selected' : '' }}>Guardian</option>
                                    <option value="Other" {{ old('relationship') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="input-wrap">
                                <input type="tel" name="phone_number" id="phoneNumber" class="app-input" placeholder="Primary Phone Number ( Whatsapp/Call)"
                                    maxlength="20" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '')" value="{{ old('phone_number', $enquiry->whatsapp_number ?? '') }}" required>
                            </div>
                        </div>

                    </div>

                </div>
                <!-- FIRST LIGHT FORM CARD END (Frame 2297) -->

                <!-- SECOND GREEN GRADIENT FORM CARD START (Frame 2370) -->
                <div class="app-green-form-card">

                    <!-- 1. Academic & Learning Preferences -->
                    <div class="green-form-section">
                        <h3 class="green-section-title">Academic &amp; Learning Preferences</h3>

                        <!-- Row 1: Prior Subject Experience -->
                        <div class="form-row form-row-1">
                            <div class="input-wrap select-wrap">
                                <select name="prior_experience" class="app-select">
                                    <option value="" disabled {{ old('prior_experience') ? '' : 'selected' }} hidden>Prior Subject Experience</option>
                                    <option value="Beginner" {{ old('prior_experience') == 'Beginner' ? 'selected' : '' }}>Beginner (First Time)</option>
                                    <option value="Intermediate" {{ old('prior_experience') == 'Intermediate' ? 'selected' : '' }}>Intermediate (Needs revision)</option>
                                    <option value="Advanced" {{ old('prior_experience') == 'Advanced' ? 'selected' : '' }}>Advanced (Exam Preparation)</option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <!-- Row 2: Learning Goals / Special needs -->
                        <div class="form-row form-row-1">
                            <div class="input-wrap select-wrap">
                                <select name="learning_goals" class="app-select">
                                    <option value="" disabled {{ old('learning_goals') ? '' : 'selected' }} hidden>Learning Goals / Special needs</option>
                                    <option value="Exam Prep" {{ old('learning_goals') == 'Exam Prep' ? 'selected' : '' }}>Exam Preparation &amp; Past Papers</option>
                                    <option value="Concept Clarity" {{ old('learning_goals') == 'Concept Clarity' ? 'selected' : '' }}>Concept Clarity &amp; Foundation</option>
                                    <option value="Homework Help" {{ old('learning_goals') == 'Homework Help' ? 'selected' : '' }}>Homework &amp; Assignment Support</option>
                                    <option value="Special Accommodations" {{ old('learning_goals') == 'Special Accommodations' ? 'selected' : '' }}>Special Accommodations (ADHD, Visual/Hearing)
                                    </option>
                                </select>
                                <svg class="select-arrow" width="18" height="12" viewBox="0 0 18 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 2L9 9L16 2" stroke="#0B5D36" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="learning-italic-hint">Preferred Learning style, difficulties or accomodation.( eg
                                : ADHD, Visual/ Hearing preferences).</p>
                        </div>
                    </div>

                    <!-- 2. Additional Details -->
                    <div class="green-form-section">
                        <h3 class="green-section-title">Additional Details</h3>
                        <h4 class="green-subgroup-title">Emergency Contact Person</h4>

                        <div class="form-row form-row-2">
                            <div class="input-wrap">
                                <input type="text" name="secondary_name" class="app-input" placeholder="Secondary Name" maxlength="80" value="{{ old('secondary_name') }}">
                            </div>
                            <div class="input-wrap">
                                <input type="tel" name="secondary_phone" id="secondaryPhoneNumber" class="app-input" placeholder="Phone Number" maxlength="20" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '')" value="{{ old('secondary_phone') }}">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Technical/Online Setup Details -->
                    <div class="green-form-section">
                        <h3 class="green-section-title">Technical/Online Setup Details</h3>
                        <ul class="technical-bullets-list">
                            <li>
                                <span class="star-bullet">&#9733;</span>
                                <span>Primary Device Used - Laptop , Desktop, Smart Phone, Tablet- helps tailor
                                    interactive class tools.</span>
                            </li>
                            <li>
                                <span class="star-bullet">&#9733;</span>
                                <span>Internet Connection Quality</span>
                            </li>
                            <li>
                                <span class="star-bullet">&#9733;</span>
                                <span>Class Platform Handle / Email</span>
                            </li>
                        </ul>
                    </div>

                    <!-- 4. Terms & Privacy Agreement -->
                    <div class="green-form-section">
                        <h3 class="green-section-title">Terms &amp; Privacy Agreement</h3>

                        <label class="terms-checkbox-wrap">
                            <input type="checkbox" name="terms" value="1" class="terms-checkbox-input" required {{ old('terms') ? 'checked' : '' }}>
                            <span class="custom-checkbox-box"></span>
                            <span class="terms-checkbox-text">I hereby agree to the terms and conditions, attendance
                                rule, fee policies and code of conduct</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-submit-wrap">
                        <button type="submit" class="btn-green-card-submit">SUBMIT</button>
                    </div>

                </div>
                <!-- SECOND GREEN GRADIENT FORM CARD END -->

            </form>
        </div>
    </section>
    <!-- APPLICATION FORM FOOTER BANNER START -->
    <footer class="app-footer-banner">
        <div class="app-footer-container">

            <!-- Left Logo -->
            <a href="{{ route('index') }}" class="app-footer-logo-wrap">
                <img src="{{asset('user_assets/img/footer-logo.png')}}" alt="Radicle Study Logo" class="app-footer-logo">
            </a>

            <!-- Right Content -->
            <div class="app-footer-content">
                <p class="app-footer-text">
                    At Radicle Study, we are committed to making quality education accessible to every student. Learn
                    from subject specialists with 10+ years of teaching experience and a proven record of academic
                    excellence.
                </p>
                <ul class="app-footer-links">
                    <li><a href="{{ route('igcse') }}"><span class="dot-bullet">&bull;</span> Online IGCSE Tution</a>
                    </li>
                    <li><a href="{{ route('cbse') }}"><span class="dot-bullet">&bull;</span> Online CBSE Tution</a></li>
                    <li><a href="{{ route('keralastate') }}"><span class="dot-bullet">&bull;</span> Online KERALA
                            STATE BOARD Tution</a></li>
                    <li><a href="{{ route('languages') }}"><span class="dot-bullet">&bull;</span> Online LANGUAGE
                            Tution</a></li>
                </ul>
            </div>

        </div>
    </footer>
    <!-- APPLICATION FORM FOOTER BANNER END -->

    <script>
        // Toggle Enrollment Number Field based on Student Status (New Joinee vs Existing Student)
        const studentTypeSelect = document.getElementById('studentTypeSelect');
        const enrollmentWrap = document.getElementById('enrollmentWrap');
        const enrollmentInput = document.getElementById('enrollmentInput');

        if (studentTypeSelect && enrollmentWrap) {
            function toggleEnrollmentField() {
                if (studentTypeSelect.value === 'Existing Student') {
                    enrollmentWrap.style.display = 'block';
                    if (enrollmentInput) enrollmentInput.setAttribute('required', 'required');
                } else {
                    enrollmentWrap.style.display = 'none';
                    if (enrollmentInput) {
                        enrollmentInput.removeAttribute('required');
                        enrollmentInput.value = '';
                    }
                }
            }
            studentTypeSelect.addEventListener('change', function () {
                toggleEnrollmentField();
                const feedbackEl = document.getElementById('userEnrollmentFeedback');
                if (this.value !== 'Existing Student' && feedbackEl) {
                    feedbackEl.innerHTML = '';
                }
            });
            toggleEnrollmentField();
        }

        // Autofill Student Basic Details when Enrollment Number is entered
        if (enrollmentInput) {
            const feedbackEl = document.getElementById('userEnrollmentFeedback');
            let debounceTimer = null;
            let lastSearchedVal = '';

            function highlightField(el) {
                if (!el) return;
                const originalBg = el.style.backgroundColor;
                el.style.transition = 'background-color 0.4s ease';
                el.style.backgroundColor = '#e8f5e9';
                setTimeout(() => {
                    el.style.backgroundColor = originalBg;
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
                    feedbackEl.innerHTML = '<span style="color: #0369a1;"><svg style="animation: spin 1s linear infinite; display: inline-block; vertical-align: middle; margin-right: 4px;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-dasharray="32" stroke-dashoffset="12"/></svg> Searching student record...</span>';
                }

                fetch(`{{ route('api.student.by-enrollment') }}?enrollment_number=${encodeURIComponent(enrollmentNo)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.student) {
                            const s = data.student;
                            if (feedbackEl) {
                                feedbackEl.textContent = '';
                                const span = document.createElement('span');
                                span.style.color = '#0f5132';
                                span.style.fontWeight = '600';
                                span.textContent = '\u2714 Student found: ' + (s.student_name || '') + ' (Details autofilled)';
                                feedbackEl.appendChild(span);
                            }

                            // Fill ONLY Student Basic Details (not subjects, curriculum, or grade)
                            const fields = [
                                { selector: 'input[name="student_name"]', val: s.student_name },
                                { selector: 'input[name="dob"]', val: s.dob, isDob: true },
                                { selector: 'input[name="age"]', val: s.age },
                                { selector: 'select[name="gender"]', val: s.gender },
                                { selector: 'input[name="location"]', val: s.location },
                                { selector: 'select[name="country"]', val: s.country, isSelect: true },
                                { selector: 'select[name="timezone"]', val: s.timezone, isSelect: true },
                                { selector: 'input[name="parent_name"]', val: s.parent_name },
                                { selector: 'select[name="relationship"]', val: s.relationship, isSelect: true },
                                { selector: 'input[name="phone_number"]', val: s.phone_number },
                                { selector: 'input[name="email"]', val: s.email },
                                { selector: 'input[name="secondary_name"]', val: s.secondary_name },
                                { selector: 'input[name="secondary_phone"]', val: s.secondary_phone }
                            ];

                            fields.forEach(f => {
                                const input = document.querySelector(f.selector);
                                if (input && f.val !== undefined && f.val !== null && f.val !== '') {
                                    if (f.isDob && input.type !== 'date') {
                                        input.type = 'date';
                                    }
                                    input.value = f.val;
                                    highlightField(input);
                                    if (f.isSelect) {
                                        input.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }
                            });

                            const dobEl = document.getElementById('dobInput');
                            const ageEl = document.getElementById('ageInput');
                            if (dobEl && dobEl.value && (!ageEl || !ageEl.value)) {
                                calculateAgeFromDob(dobEl.value);
                            }
                        } else if (data.success && data.verified) {
                            if (feedbackEl) {
                                feedbackEl.textContent = '';
                                const span = document.createElement('span');
                                span.style.color = '#0f5132';
                                span.style.fontWeight = '600';
                                span.textContent = '\u2714 ' + (data.message || 'Enrollment number verified. Please complete your details below.');
                                feedbackEl.appendChild(span);
                            }
                        } else {
                            if (feedbackEl) {
                                feedbackEl.textContent = '';
                                const span = document.createElement('span');
                                span.style.color = '#856404';
                                span.textContent = data.message || 'No existing student record found.';
                                feedbackEl.appendChild(span);
                            }
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching student details:', err);
                        if (feedbackEl) {
                            feedbackEl.innerHTML = '<span style="color: #721c24;">Unable to verify enrollment number.</span>';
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
        const dobInput = document.getElementById('dobInput');
        const ageInput = document.getElementById('ageInput');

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
                if (age >= 0 && age <= 120 && ageInput) {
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

        // Country to Timezone & Phone Dial Code Auto-Selection Logic
        const countrySelect = document.getElementById('countrySelect');
        const timezoneSelect = document.getElementById('timezoneSelect');
        const phoneInput = document.getElementById('phoneNumber') || document.querySelector('input[name="phone_number"]');
        const secondaryPhoneInput = document.getElementById('secondaryPhoneNumber') || document.querySelector('input[name="secondary_phone"]');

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
                    if (secondaryPhoneInput) {
                        const secVal = secondaryPhoneInput.value.trim();
                        const dialCode = countryMetadata[selected].dialCode;
                        if (!secVal || secVal.match(/^\+\d{1,4}$/)) {
                            secondaryPhoneInput.value = dialCode;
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

        // Custom Multiselect Checkbox Logic for Application Form Subjects
        const subjectsWrapper = document.getElementById('subjectsMultiselectWrapper');
        const subjectsToggle = document.getElementById('subjectsDropdownToggle');

        if (subjectsWrapper && subjectsToggle) {
            subjectsToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                subjectsWrapper.classList.toggle('open');
            });

            document.addEventListener('click', function (e) {
                if (!subjectsWrapper.contains(e.target)) {
                    subjectsWrapper.classList.remove('open');
                }
            });
        }

        @php
            $initialAppSubjects = [];
            if (old('subjects')) {
                $initialAppSubjects = is_array(old('subjects')) ? old('subjects') : [old('subjects')];
            } elseif (isset($enquiry) && $enquiry->subjects_needed) {
                $initialAppSubjects = array_values(array_filter(array_map('trim', explode(',', $enquiry->subjects_needed))));
            }
        @endphp

        if (window.RadicleCascading) {
            const syncUserSubjectHours = RadicleCascading.initSubjectHoursSync({
                sectionSelector: '#userSubjectHoursSection',
                gridSelector: '#userSubjectHoursGrid',
                totalBadgeSelector: '#userSubjectHoursTotal',
                hourOptions: @json(\App\Models\Application::MONTHLY_HOUR_OPTIONS),
                initialHours: @json(old('subject_hours', [])),
                variant: 'user'
            });

            RadicleCascading.initMultiselectChain({
                curriculumSelect: '#applicationCurriculum',
                gradeSelect: '#applicationGrade',
                subjectsContainer: '#subjectsDropdownMenu',
                placeholder: '#subjectsPlaceholder',
                checkboxName: 'subjects[]',
                checkboxClass: 'subject-checkbox-opt',
                itemClass: 'multiselect-checkbox-item',
                defaultPlaceholder: 'Subjects',
                gradesUrl: "{{ route('api.cascading.grades') }}",
                subjectsUrl: "{{ route('api.cascading.subjects') }}",
                initialGrade: @json(old('grade', $enquiry->grade ?? '')),
                initialSubjects: @json($initialAppSubjects),
                onSelectionChanged: syncUserSubjectHours
            });
        }
    </script>

    <!-- User Success Popup Modal -->
    @include('user.partials.success_popup')
</body>

</html>