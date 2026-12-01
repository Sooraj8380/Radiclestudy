@extends('user.layout')
@section('content')

<style>
/* Custom Multi-Select Dropdown Styles for Contact Form */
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
.btn-submit-contact:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}
.btn-submit-contact:disabled:hover {
    background: #0B5D36;
    transform: none;
    box-shadow: none;
}
.btn-submit-contact:disabled:hover svg {
    transform: none;
}
.contact-field-error {
    display: none;
    font-size: 12px;
    color: #b42318;
    margin-top: 5px;
    padding-left: 4px;
    font-weight: 500;
}
.contact-field-error.visible {
    display: block;
}
</style>

    <!-- CONTACT HERO BANNER SECTION START -->
    <section class="contact-hero-banner">
        <div class="contact-banner-container">
            <div class="contact-hero-main-row">

                <!-- Left Column: Content -->
                <div class="contact-hero-content">

                    <!-- Badge Pill -->
                    <div class="contact-hero-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22 16.92V19.92C22.0011 20.1986 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2137 21.3521 21.4019C21.1468 21.5902 20.9046 21.7336 20.6407 21.8228C20.3769 21.912 20.0974 21.9452 19.82 21.92C16.7428 21.5857 13.787 20.5342 11.19 18.85C8.77382 17.3148 6.72533 15.2663 5.19 12.85C3.49997 10.2412 2.44824 7.27103 2.12 4.18C2.0945 3.90356 2.12741 3.6248 2.21649 3.36171C2.30558 3.09862 2.4489 2.85686 2.63683 2.65217C2.82476 2.44748 3.05322 2.28424 3.30727 2.17262C3.56132 2.061 3.8354 2.00346 4.11 2H7.11C7.5953 1.99524 8.06579 2.1671 8.43376 2.48363C8.80173 2.80016 9.04207 3.23954 9.11 3.72C9.23662 4.68007 9.47144 5.62273 9.81 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.6509C9.81415 8.02488 9.62886 8.36812 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9586 21.2094 15.2032 21.5265 15.5764C21.8437 15.9496 22.0122 16.4233 22 16.92Z"
                                fill="#0B5D36" />
                        </svg>
                        <span>CONTACT US</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="contact-hero-title">
                        Let’s Build Your Child’s<br>
                        <span class="highlight-green">Academic Success</span><br>
                        Together
                    </h1>

                    <!-- Subheading Description -->
                    <p class="contact-hero-desc">
                        Have questions about IGCSE, CBSE, Kerala State Board or French classes?<br>
                        Our academic advisors are here to help you choose the right learning path.
                    </p>

                    <!-- Action Buttons Row -->
                    <div class="contact-hero-actions">
                        <a href="{{ route('contact') }}#contact" class="btn-contact-demo">BOOK FREE DEMO</a>
                        <a href="tel:+919946212346" class="btn-contact-call">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22 16.92V19.92C22.0011 20.1986 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2137 21.3521 21.4019C21.1468 21.5902 20.9046 21.7336 20.6407 21.8228C20.3769 21.912 20.0974 21.9452 19.82 21.92C16.7428 21.5857 13.787 20.5342 11.19 18.85C8.77382 17.3148 6.72533 15.2663 5.19 12.85C3.49997 10.2412 2.44824 7.27103 2.12 4.18C2.0945 3.90356 2.12741 3.6248 2.21649 3.36171C2.30558 3.09862 2.4489 2.85686 2.63683 2.65217C2.82476 2.44748 3.05322 2.28424 3.30727 2.17262C3.56132 2.061 3.8354 2.00346 4.11 2H7.11C7.5953 1.99524 8.06579 2.1671 8.43376 2.48363C8.80173 2.80016 9.04207 3.23954 9.11 3.72C9.23662 4.68007 9.47144 5.62273 9.81 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.6509C9.81415 8.02488 9.62886 8.36812 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9586 21.2094 15.2032 21.5265 15.5764C21.8437 15.9496 22.0122 16.4233 22 16.92Z"
                                    stroke="#0B5D36" stroke-width="1.5" />
                            </svg>
                            <span>CALL NOW</span>
                        </a>
                    </div>

                </div>

                <!-- Right Column: Visual Image -->
                <div class="contact-hero-visual">
                    <div class="igcse-img-wrapper">
                        <img src="{{asset('user_assets/img/contact-banner.png')}}" alt="Contact Radicle Study" class="igcse-banner-img">
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- CONTACT INFO & FORM SECTION START -->
    <section class="contact-info-section" id="contact">
        <div class="contact-info-container">
            <div class="contact-info-grid">

                <!-- Left Card: Get In Touch -->
                <div class="contact-get-touch-card">
                    <div class="touch-card-header">
                        <h2 class="touch-card-title">Get In Touch</h2>
                        <span class="touch-title-line"></span>
                    </div>

                    <div class="touch-items-list">
                        <!-- Item 1: Visit Us -->
                        <div class="touch-item">
                            <div class="touch-item-header">
                                <div class="touch-icon-box">
                                    <img src="{{asset('user_assets/img/location.svg')}}" alt="Location Icon">
                                </div>
                                <h3 class="touch-item-title">Visit Us</h3>
                            </div>
                            <div class="touch-item-body">
                                <span class="touch-brand-title">RADICLE STUDY</span>
                                <p class="touch-item-text">
                                    4263, Anjikathu Road, CSEZ, Chittethukara, Ernakulam, Kochi, Kerala Pin Code: 682037
                                </p>
                            </div>
                        </div>

                        <div class="touch-divider"></div>

                        <!-- Item 2: Email Us -->
                        <div class="touch-item">
                            <div class="touch-item-header">
                                <div class="touch-icon-box">
                                    <img src="{{asset('user_assets/img/email.svg')}}" alt="Email Icon">
                                </div>
                                <h3 class="touch-item-title">Email Us</h3>
                            </div>
                            <div class="touch-item-body">
                                <a href="mailto:info@radiclestudy.com" class="touch-item-link">info@radiclestudy.com</a>
                            </div>
                        </div>

                        <div class="touch-divider"></div>

                        <!-- Item 3: Call Us -->
                        <div class="touch-item">
                            <div class="touch-item-header">
                                <div class="touch-icon-box">
                                    <img src="{{asset('user_assets/img/call-us.svg')}}" alt="Call Icon">
                                </div>
                                <h3 class="touch-item-title">Call Us</h3>
                            </div>
                            <div class="touch-item-body">
                                <a href="tel:+919946212346" class="touch-item-link">+91 9946212346</a>
                                <span class="touch-item-subtext">(Available for Call &amp; Whatsapp)</span>
                            </div>
                        </div>

                        <div class="touch-divider"></div>

                        <!-- Item 4: Working Hours -->
                        <div class="touch-item">
                            <div class="touch-item-header">
                                <div class="touch-icon-box">
                                    <img src="{{asset('user_assets/img/working-hours.svg')}}" alt="Working Hours Icon">
                                </div>
                                <h3 class="touch-item-title">Working Hours</h3>
                            </div>
                            <div class="touch-item-body">
                                <p class="touch-item-text">
                                    Monday - Saturday<br>
                                    09:00 AM - 08:00 PM
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Card: Send Us a Message -->
                <div class="contact-form-card">
                    <div class="form-card-header">
                        <h2 class="form-card-title">Send Us a Message</h2>
                        <span class="form-title-line"></span>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success" style="padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; font-size: 14px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" style="padding: 12px 16px; margin-bottom: 20px; border-radius: 8px; background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; font-size: 14px;">
                            <ul style="margin: 0; padding-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="contactForm" class="contact-form" action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <!-- Row 1: Students Name -->
                        <div class="form-row full-width">
                            <div class="form-group">
                                <input type="text" id="studentName" name="studentName" class="contact-input" placeholder="Students Name"
                                    maxlength="60" value="{{ old('studentName') }}" required>
                            </div>
                        </div>

                        <!-- Row 2: Curriculum -->
                        <div class="form-row full-width">
                            <div class="form-group select-wrapper">
                                <select id="curriculum" name="curriculum" class="contact-select" required>
                                    <option value="" disabled {{ old('curriculum') ? '' : 'selected' }} hidden>Curriculum</option>
                                    @foreach ($curriculums as $curriculum)
                                        <option value="{{ $curriculum->name }}" {{ old('curriculum') == $curriculum->name ? 'selected' : '' }}>{{ $curriculum->name }}</option>
                                    @endforeach
                                </select>
                                <div class="select-arrow-icon">
                                    <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.5L0.669873 0.5L9.33013 0.5L5 6.5Z" fill="#0B5D36"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Row 3: Grade & Subjects Needed -->
                        <div class="form-row two-col">
                            <div class="form-group select-wrapper">
                                <select id="grade" name="grade" class="contact-select" required>
                                    <option value="" disabled {{ old('grade') ? '' : 'selected' }} hidden>Grade</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->name }}" {{ old('grade') == $grade->name ? 'selected' : '' }}>{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                                <div class="select-arrow-icon">
                                    <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.5L0.669873 0.5L9.33013 0.5L5 6.5Z" fill="#0B5D36"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="form-group select-wrapper custom-multiselect-wrapper" id="subjectsMultiselectWrapper">
                                <div class="contact-select custom-multiselect-toggle d-flex align-items-center justify-content-between" id="subjectsDropdownToggle">
                                    <span class="multiselect-placeholder-text" id="subjectsPlaceholder">Subjects Needed</span>
                                </div>
                                <div class="select-arrow-icon" style="pointer-events: none;">
                                    <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.5L0.669873 0.5L9.33013 0.5L5 6.5Z" fill="#0B5D36"/>
                                    </svg>
                                </div>
                                <div class="custom-multiselect-menu" id="subjectsDropdownMenu">
                                    @foreach ($subjects as $subject)
                                        <label class="multiselect-checkbox-item">
                                            <input type="checkbox" name="subjectsNeeded[]" class="subject-checkbox-opt" value="{{ $subject->subject_name }}" {{ is_array(old('subjectsNeeded')) && in_array($subject->subject_name, old('subjectsNeeded')) ? 'checked' : (old('subjectsNeeded') == $subject->subject_name ? 'checked' : '') }}>
                                            <span>{{ $subject->subject_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Row 4: Country & Preferred Timezone -->
                        <div class="form-row two-col">
                            <div class="form-group select-wrapper">
                                <select id="country" name="country" class="contact-select" required>
                                    <option value="" disabled {{ old('country') ? '' : 'selected' }} hidden>Country</option>
                                    <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India (+91)</option>
                                    <option value="UAE" {{ old('country') == 'UAE' ? 'selected' : '' }}>UAE (+971)</option>
                                    <option value="Saudi Arabia" {{ old('country') == 'Saudi Arabia' ? 'selected' : '' }}>Saudi Arabia (+966)</option>
                                    <option value="Maldives" {{ old('country') == 'Maldives' ? 'selected' : '' }}>Maldives (+960)</option>
                                    <option value="Qatar" {{ old('country') == 'Qatar' ? 'selected' : '' }}>Qatar (+974)</option>
                                    <option value="Oman" {{ old('country') == 'Oman' ? 'selected' : '' }}>Oman (+968)</option>
                                    <option value="Kuwait" {{ old('country') == 'Kuwait' ? 'selected' : '' }}>Kuwait (+965)</option>
                                    <option value="Bahrain" {{ old('country') == 'Bahrain' ? 'selected' : '' }}>Bahrain (+973)</option>
                                </select>
                                <div class="select-arrow-icon">
                                    <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.5L0.669873 0.5L9.33013 0.5L5 6.5Z" fill="#0B5D36"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="form-group select-wrapper">
                                <select id="timezone" name="timezone" class="contact-select" required>
                                    <option value="" disabled {{ old('timezone') ? '' : 'selected' }} hidden>Preferred Timezone</option>
                                    <option value="IST (GMT+5:30)" {{ old('timezone') == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                    <option value="GST (GMT+4:00)" {{ old('timezone') == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                    <option value="AST (GMT+3:00)" {{ old('timezone') == 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00)</option>
                                    <option value="MMT (GMT+5:00)" {{ old('timezone') == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                </select>
                                <div class="select-arrow-icon">
                                    <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.5L0.669873 0.5L9.33013 0.5L5 6.5Z" fill="#0B5D36"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Row 5: Whatsapp Number & Parents Name -->
                        <div class="form-row two-col">
                            <div class="form-group">
                                <input type="tel" id="whatsappNumber" name="whatsappNumber" class="contact-input" placeholder="Whatsapp Number (e.g. +91 8276352436)"
                                    minlength="10" maxlength="20" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '')" value="{{ old('whatsappNumber') }}" required>
                                <span id="whatsappErrorMsg" class="contact-field-error" aria-live="polite">Phone number must contain at least 10 digits.</span>
                            </div>
                            <div class="form-group">
                                <input type="text" id="parentName" name="parentName" class="contact-input" placeholder="Parents Name"
                                    maxlength="60" value="{{ old('parentName') }}" required>
                            </div>
                        </div>

                        <!-- Row 6: Submit Action Button -->
                        <div class="form-row full-width form-submit-row">
                            <button type="submit" id="contactSubmitBtn" class="btn-submit-contact" disabled>
                                <span>BOOK FREE DEMO CLASS</span>
                                <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>
    <!-- CONTACT INFO & FORM SECTION END -->
    <!-- CBSE LEARNING JOURNEY TIMELINE SECTION END -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card contact-cta-card">
                <!-- Left Books Image: 117189 1 -->
                <div class="cta-img-wrap">
                    <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="Study Materials" class="cta-books-img"
                        onerror="this.src='img/faq-book.png'">
                </div>

                <!-- Middle Text Content: Frame 2157 -->
                <div class="cta-content">
                    <h3 class="cta-title">
                        Ready to Start Your Learning Journey Today?
                    </h3>
                    <p class="cta-subtitle">
                        Book a free demo class today and experience the Radicle Study difference
                    </p>
                </div>

                <!-- Right Action Button: Frame 5 -->
                <div class="cta-action-wrap">
                    <a href="#demo" class="btn-cta-demo">BOOK FREE DEMO</a>
                </div>
            </div>
        </div>
    </section>
   
    <!-- SITE FOOTER END -->

    <script>
        // JS for Mobile Menu Toggle, Offcanvas Backdrop & Dropdown Accordion
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const headerNav = document.getElementById('headerNav');
        const navOverlay = document.getElementById('navOverlay');

        function toggleMobileMenu() {
            if (headerNav && mobileMenuBtn) {
                const isOpen = headerNav.classList.toggle('open');
                mobileMenuBtn.classList.toggle('active', isOpen);
                if (navOverlay) {
                    navOverlay.classList.toggle('active', isOpen);
                }
                document.body.style.overflow = isOpen ? 'hidden' : '';
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }

        if (navOverlay) {
            navOverlay.addEventListener('click', toggleMobileMenu);
        }

        // Mobile Dropdown Accordion Logic
        const dropdownToggles = document.querySelectorAll('.nav-item.dropdown > .dropdown-toggle');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    const parent = toggle.closest('.nav-item.dropdown');
                    if (parent) {
                        parent.classList.toggle('open');
                    }
                }
            });
        });

        // FAQ Accordion Toggle Logic
        const faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(item => {
            const header = item.querySelector('.faq-item-header');
            header.addEventListener('click', () => {
                const isOpen = item.classList.contains('active');
                faqItems.forEach(i => i.classList.remove('active'));
                if (!isOpen) {
                    item.classList.add('active');
                }
            });
        });

        // Tab switching logic for Courses Offered
        const courseTabs = document.querySelectorAll('.course-tab');
        const coursePanels = document.querySelectorAll('.course-panel');

        courseTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetTab = tab.getAttribute('data-tab');

                courseTabs.forEach(t => t.classList.remove('active'));
                coursePanels.forEach(p => p.classList.remove('active'));

                tab.classList.add('active');
                const activePanel = document.getElementById(`panel-${targetTab}`);
                if (activePanel) {
                    activePanel.classList.add('active');
                }
            });
        });

        // Subject Pill Dropdown Toggle Logic
        const subjectPills = document.querySelectorAll('.subject-pill');
        subjectPills.forEach(pill => {
            pill.addEventListener('click', () => {
                const col = pill.closest('.subject-col');
                col.classList.toggle('active');
            });
        });

        // Tab switching logic for Our Special Approach (Personalised vs Small Group)
        const approachTabs = document.querySelectorAll('.approach-tab');
        const approachPanels = document.querySelectorAll('.approach-panel');
        const approachActiveBar = document.getElementById('approachActiveBar');

        function updateApproachBar(activeTab) {
            if (activeTab && approachActiveBar) {
                approachActiveBar.style.left = activeTab.offsetLeft + 'px';
                approachActiveBar.style.width = activeTab.offsetWidth + 'px';
            }
        }

        approachTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');
                approachTabs.forEach(t => t.classList.remove('active'));
                approachPanels.forEach(p => p.classList.remove('active'));

                tab.classList.add('active');
                const activePanel = document.getElementById(`approach-${target}`);
                if (activePanel) {
                    activePanel.classList.add('active');
                }
                updateApproachBar(tab);
            });
        });

        window.addEventListener('load', () => {
            const activeTab = document.querySelector('.approach-tab.active');
            updateApproachBar(activeTab);
        });

        window.addEventListener('resize', () => {
            const activeTab = document.querySelector('.approach-tab.active');
            updateApproachBar(activeTab);
        });

        // Country, Timezone & WhatsApp Dial Code Smart Auto-Sync Logic & Form Validation
        const contactForm = document.getElementById('contactForm');
        const studentNameInput = document.getElementById('studentName');
        const curriculumSelect = document.getElementById('curriculum');
        const gradeSelect = document.getElementById('grade');
        const subjectsMenu = document.getElementById('subjectsDropdownMenu');
        const countrySelect = document.getElementById('country');
        const timezoneSelect = document.getElementById('timezone');
        const whatsappInput = document.getElementById('whatsappNumber');
        const whatsappErrorMsg = document.getElementById('whatsappErrorMsg');
        const parentNameInput = document.getElementById('parentName');
        const contactSubmitBtn = document.getElementById('contactSubmitBtn');

        let whatsappTouched = false;

        function getWhatsappDigits(value) {
            return (value || '').replace(/\D/g, '');
        }

        function validateContactForm() {
            const hasStudentName = studentNameInput && studentNameInput.value.trim().length > 0;
            const hasCurriculum = curriculumSelect && curriculumSelect.value.trim().length > 0;
            const hasGrade = gradeSelect && !gradeSelect.disabled && gradeSelect.value.trim().length > 0;
            const hasSubjects = subjectsMenu && subjectsMenu.querySelectorAll('input[name="subjectsNeeded[]"]:checked').length > 0;
            const hasCountry = countrySelect && countrySelect.value.trim().length > 0;
            const hasTimezone = timezoneSelect && timezoneSelect.value.trim().length > 0;
            const hasParentName = parentNameInput && parentNameInput.value.trim().length > 0;

            const whatsappDigits = whatsappInput ? getWhatsappDigits(whatsappInput.value) : '';
            const hasValidWhatsapp = whatsappDigits.length >= 10;

            if (whatsappInput) {
                if (whatsappInput.value.trim().length > 0 && !hasValidWhatsapp) {
                    whatsappInput.setCustomValidity('Phone number must contain at least 10 digits.');
                } else {
                    whatsappInput.setCustomValidity('');
                }
            }

            if (whatsappErrorMsg) {
                const showWhatsappError = whatsappTouched && whatsappDigits.length > 0 && !hasValidWhatsapp;
                whatsappErrorMsg.classList.toggle('visible', showWhatsappError);
            }

            const isFormValid = Boolean(
                hasStudentName &&
                hasCurriculum &&
                hasGrade &&
                hasSubjects &&
                hasCountry &&
                hasTimezone &&
                hasValidWhatsapp &&
                hasParentName
            );

            if (contactSubmitBtn) {
                contactSubmitBtn.disabled = !isFormValid;
            }

            return isFormValid;
        }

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
                validateContactForm();
            });
        }

        if (whatsappInput && countrySelect) {
            whatsappInput.addEventListener('input', function () {
                whatsappTouched = true;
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
                validateContactForm();
            });

            whatsappInput.addEventListener('blur', function () {
                if (this.value.trim().length > 0) {
                    whatsappTouched = true;
                }
                validateContactForm();
            });
        }

        // Custom Multiselect Checkbox Logic for Subjects Needed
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

        if (window.RadicleCascading) {
            RadicleCascading.initMultiselectChain({
                curriculumSelect: '#curriculum',
                gradeSelect: '#grade',
                subjectsContainer: '#subjectsDropdownMenu',
                placeholder: '#subjectsPlaceholder',
                checkboxName: 'subjectsNeeded[]',
                checkboxClass: 'subject-checkbox-opt',
                itemClass: 'multiselect-checkbox-item',
                defaultPlaceholder: 'Subjects Needed',
                gradesUrl: "{{ route('api.cascading.grades') }}",
                subjectsUrl: "{{ route('api.cascading.subjects') }}",
                initialGrade: @json(old('grade', '')),
                initialSubjects: @json(is_array(old('subjectsNeeded')) ? old('subjectsNeeded') : (old('subjectsNeeded') ? [old('subjectsNeeded')] : [])),
                onSelectionChanged: function () {
                    validateContactForm();
                }
            });
        }

        if (studentNameInput) {
            studentNameInput.addEventListener('input', validateContactForm);
        }
        if (parentNameInput) {
            parentNameInput.addEventListener('input', validateContactForm);
        }
        if (curriculumSelect) {
            curriculumSelect.addEventListener('change', validateContactForm);
        }
        if (gradeSelect) {
            gradeSelect.addEventListener('change', validateContactForm);
        }
        if (timezoneSelect) {
            timezoneSelect.addEventListener('change', validateContactForm);
        }
        if (subjectsMenu) {
            subjectsMenu.addEventListener('change', validateContactForm);
        }

        if (contactForm) {
            contactForm.addEventListener('submit', function (e) {
                whatsappTouched = true;
                if (!validateContactForm()) {
                    e.preventDefault();
                    if (whatsappInput && getWhatsappDigits(whatsappInput.value).length < 10) {
                        whatsappInput.reportValidity();
                    }
                }
            });
        }

        validateContactForm();
    </script>
@endsection