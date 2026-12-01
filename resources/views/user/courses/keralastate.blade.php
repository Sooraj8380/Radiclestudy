@extends('user.layout')
@section('content')


    <!-- STATE BOARD HERO BANNER SECTION START -->
    <section class="igcse-hero-banner state-hero-banner">
        <div class="igcse-hero-vector-bg"></div>

        <div class="igcse-hero-container">
            <div class="igcse-hero-main-row">

                <!-- Left Column: Content -->
                <div class="igcse-hero-content">

                    <!-- Badge Pill: Frame 6 -->
                    <div class="igcse-hero-badge">
                        <span class="pulse-indicator" style="margin-right: 6px;">
                            <span class="pulse-core"></span>
                        </span>
                        <span>KERALA STATE BOARD ONLINE TUTORING</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="igcse-hero-title"> Excel in <span class="highlight-green">Kerala State Board</span> with
                        Expert Online Teachers
                    </h1>

                    <!-- Subtitle Description -->
                    <p class="igcse-hero-desc">Master the SCERT Kerala syllabus with experienced subject experts,
                        personalized online learning, and structured preparation for outstanding academic performance.
                    </p>

                    <!-- Feature Checklist Row: Frame 2142 -->
                    <div class="igcse-hero-features">
                        <div class="igcse-feature-item">
                            <span class="igcse-tick-circle">
                                <svg width="12" height="9" viewBox="0 0 12 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4L4.5 7.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>SCERT Kerala Aligned</span>
                        </div>
                        <span class="igcse-feature-divider"></span>

                        <div class="igcse-feature-item">
                            <span class="igcse-tick-circle">
                                <svg width="12" height="9" viewBox="0 0 12 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4L4.5 7.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Board Exam Focused</span>
                        </div>
                        <span class="igcse-feature-divider"></span>

                        <div class="igcse-feature-item">
                            <span class="igcse-tick-circle">
                                <svg width="12" height="9" viewBox="0 0 12 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4L4.5 7.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Personalised Learning</span>
                        </div>
                        <span class="igcse-feature-divider"></span>

                        <div class="igcse-feature-item">
                            <span class="igcse-tick-circle">
                                <svg width="12" height="9" viewBox="0 0 12 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4L4.5 7.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Proven Result</span>
                        </div>
                    </div>

                    <!-- Action Buttons Row: Frame 18 -->
                    <div class="igcse-hero-actions">
                        <a href="{{ route('contact') }}#contact" class="btn-igcse-demo">BOOK FREE DEMO</a>
                        <a href="{{route('founder')}}" class="btn-igcse-explore">
                            EXPLORE PROGRAMS
                            <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="#2E8B57" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                </div>

                <!-- Right Column: Visual Image & Floating Badges -->
                <div class="igcse-hero-visual">

                    <!-- Main Teacher Image -->
                    <div class="igcse-img-wrapper">
                        <img src="{{asset('user_assets/img/state-banner.png')}}" alt="Kerala State Board Online Tutoring"
                            class="igcse-banner-img">
                    </div>

                    <!-- Floating Card 1: Live Interactive Classes (Top Left) -->
                    <div class="igcse-floating-card card-live-classes">
                        <span class="pulse-indicator">
                            <span class="pulse-ring"></span>
                            <span class="pulse-core"></span>
                        </span>
                        <span class="card-text">Live Interactive Classes</span>
                    </div>

                    <!-- Floating Card 2: Progress Tracking (Middle Left) -->
                    <div class="igcse-floating-card card-progress-tracking">
                        <img src="{{asset('user_assets/img/progress-tracking.svg')}}" alt="Progress Tracking">
                        <span class="card-text">Progress Tracking</span>
                    </div>

                    <!-- Floating Card 3: Personalized Learning (Middle Right) -->
                    <div class="igcse-floating-card card-personalized-learning">
                        <img src="{{asset('user_assets/img/personalised-learning.svg')}}" alt="Personalized Learning">
                        <span class="card-text">Personalised Learning</span>
                    </div>

                    <!-- Floating Card 4: Ratings & Reviews (Top Right) -->
                    <div class="igcse-floating-card card-reviews-rating">
                        <div class="review-avatar-group">
                            <img src="{{asset('user_assets/img/review-avatar.svg')}}" alt="Students" class="review-avatars">
                        </div>
                        <div class="review-meta">
                            <span class="review-score">4.3 (500+ Reviews)</span>
                            <div class="star-rating">
                                <img src="{{asset('user_assets/img/review-star.svg')}}" alt="5 stars" class="stars-img">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- IGCSE HERO BANNER SECTION END -->
    <section class="state-card-sec">
        <div class="container">
            <!-- Bottom Floating Stats Card: Frame 2143 (State Board Version) -->
            <div class="igcse-stats-card">

                <!-- Col 1: SCERT Kerala Curriculum -->
                <div class="igcse-stat-col stat-logo-col" style="max-width: 250px; justify-content: center;">
                    <span class="stat-text bold-text"
                        style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size:16px; color: #101828; text-align: center;">SCERT
                        Kerala Curriculum</span>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 2: Trusted Kerala State Board Curriculum -->
                <div class="igcse-stat-col stat-globally-col">
                    <div class="stat-icon-wrap">
                        <img src="{{asset('user_assets/img/globe.svg')}}" alt="Global icon" class="stat-svg-icon">
                    </div>
                    <span class="stat-text">Trusted <strong>Kerala State Board curriculum</strong> with concept-based
                        learning</span>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 3: Students Guided -->
                <div class="igcse-stat-col stat-students-col">
                    <div class="stat-avatars-wrap">
                        <img src="{{asset('user_assets/img/review-avatar.svg')}}" alt="Students" class="stat-avatars-img">
                    </div>
                    <span class="stat-text bold-text"><strong>10,000+</strong> students guided online</span>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 4: Success Rate -->
                <div class="igcse-stat-col stat-success-col">
                    <div class="stat-icon-wrap gradient-bg">
                        <img src="{{asset('user_assets/img/successrate.svg')}}" alt="Success rate" class="">
                    </div>
                    <div class="stat-success-text">
                        <div class="success-rate-row">
                            <span class="rate-number">98%</span>
                            <span class="rate-label">Success rate</span>
                        </div>
                        <span class="rate-sub">In board exams</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- IGCSE COURSES OFFERED SECTION START -->
    <section class="igcse-courses-section">
        <div class="igcse-courses-container">

            <!-- Section Header: Frame 2179 -->
            <div class="igcse-courses-header">
                <span class="igcse-courses-subtitle">CURRICULUM TRACKS</span>
                <div class="igcse-courses-title-wrap">
                    <h2 class="igcse-courses-title">Courses Offered at Radicle Study</h2>
                    <div class="igcse-title-underline"></div>
                </div>
            </div>

            <!-- Courses Grid (3 Cards): Frame 2182 -->
            <div class="igcse-courses-grid">

                <!-- Card 1: Foundation & Mastery Course -->
                <div class="igcse-course-card">
                    <div class="igcse-card-badge-wrap">
                        <span class="igcse-card-badge">Excel in Kerala State Board with Expert Online Teachers</span>
                    </div>

                    <div class="igcse-card-header-row">
                        <div class="igcse-icon-box">
                            <img src="{{asset('user_assets/img/foundation-mastry-course.svg')}}" alt="Foundation & Mastery Course"
                                class="igcse-course-svg">
                        </div>
                        <h3 class="igcse-card-title">Foundation & Mastery Course</h3>
                    </div>

                    <p class="igcse-card-desc">For students who want to build a strong conceptual foundation, master
                        every subject as per the Kerala State Board curriculum, and complete the syllabus with
                        confidence well before the examination period.</p>

                    <ul class="igcse-card-checklist">
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Complete coverage of the Kerala State Board syllabus based on the SCERT
                                curriculum.</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Personalized learning plan tailored to the student's pace and academic goals</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Regular chapter-wise assessments, revision sessions, and Board pattern question
                                practice</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Monthly progress reports with performance insights for parents</span>
                        </li>
                    </ul>

                    <div class="igcse-card-ideal-wrap">
                        <span class="igcse-ideal-title">Ideal For</span>
                        <ul class="igcse-ideal-list">
                            <li><span class="igcse-ideal-dot"></span> Beginners</li>
                            <li><span class="igcse-ideal-dot"></span> Intermediate learners</li>
                        </ul>
                    </div>

                    <div class="igcse-card-action">
                        <a href="#" class="btn-igcse-card-demo">
                            Book Free Demo
                            <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Intensive Crash Course -->
                <div class="igcse-course-card">
                    <div class="igcse-card-badge-wrap">
                        <span class="igcse-card-badge">Focused Kerala State Board Exam Revision</span>
                    </div>

                    <div class="igcse-card-header-row">
                        <div class="igcse-icon-box">
                            <img src="{{asset('user_assets/img/intensive-crash-course.svg')}}" alt="Intensive Crash Course"
                                class="igcse-course-svg">
                        </div>
                        <h3 class="igcse-card-title">Intensive Crash Course</h3>
                    </div>

                    <p class="igcse-card-desc">Designed for students with upcoming SSLC and Higher Secondary
                        examinations who need structured, high-impact revision across important syllabus areas.</p>

                    <ul class="igcse-card-checklist">
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Priority revision of high-weightage chapters and frequently asked Kerala Board
                                topics</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Targeted coaching based on individual learning gaps</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Intensive model examination, previous year question paper, and exam strategy
                                practice</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Flexible scheduling to fit around school and board examination preparation</span>
                        </li>
                    </ul>

                    <div class="igcse-card-ideal-wrap">
                        <span class="igcse-ideal-title">Ideal For</span>
                        <ul class="igcse-ideal-list">
                            <li><span class="igcse-ideal-dot"></span> Exam preparation</li>
                        </ul>
                    </div>

                    <div class="igcse-card-action">
                        <a href="#" class="btn-igcse-card-demo">
                            Book Free Demo
                            <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 3: Excellence Course -->
                <div class="igcse-course-card">
                    <div class="igcse-card-badge-wrap">
                        <span class="igcse-card-badge">Advanced Kerala State Board Exam Preparation</span>
                    </div>

                    <div class="igcse-card-header-row">
                        <div class="igcse-icon-box">
                            <img src="{{asset('user_assets/img/excellence-course.svg')}}" alt="Excellence Course" class="igcse-course-svg">
                        </div>
                        <h3 class="igcse-card-title">Excellence Course</h3>
                    </div>

                    <p class="igcse-card-desc">Designed for students who already have a strong understanding of the
                        syllabus and are aiming for top scores in the SSLC and Higher Secondary examinations.</p>

                    <ul class="igcse-card-checklist">
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Advanced application-based and higher-order thinking question practice</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Expert guidance on Kerala Board marking scheme, answer presentation.</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Timed full-length mock examinations with detailed performance feedback</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Focused preparation on the strategies and skills required to secure top marks in State
                                Board</span>
                        </li>
                    </ul>

                    <div class="igcse-card-ideal-wrap">
                        <span class="igcse-ideal-title">Ideal For</span>
                        <ul class="igcse-ideal-list">
                            <li><span class="igcse-ideal-dot"></span> High achievers</li>
                        </ul>
                    </div>

                    <div class="igcse-card-action">
                        <a href="#" class="btn-igcse-card-demo">
                            Book Free Demo
                            <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- EXPLORE ALL KERALA STATE SYLLABUS SUBJECTS SECTION START -->
    <section class="igcse-subjects-section">
        <div class="igcse-subjects-container">

            <!-- Section Header -->
            <div class="igcse-subjects-header">
                <div class="igcse-subjects-title-wrap">
                    <h2 class="igcse-subjects-title">Explore all KERALA STATE SYLLABUS Subjects</h2>
                    <div class="igcse-title-underline"></div>
                </div>
            </div>

            <!-- Subjects 3-Column Grid -->
            <div class="igcse-subjects-grid grid-3-col">

                <!-- Card 1: Sciences & Maths -->
                <div class="igcse-subject-card state-card">
                    <div class="subject-card-header">
                        <div class="subject-icon-box box-pink">
                            <img src="{{asset('user_assets/img/science-maths.svg')}}" alt="Sciences & Maths" class="subject-header-icon">
                        </div>
                        <h3 class="subject-card-title">Sciences & Maths</h3>
                    </div>

                    <ul class="subject-item-list">
                        <li>
                            <img src="{{asset('user_assets/img/mathematics.svg')}}" alt="Mathematics" class="subject-item-icon">
                            <span>Mathematics</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/physics.svg')}}" alt="Physics" class="subject-item-icon">
                            <span>Physics</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/chemistry.svg')}}" alt="Chemistry" class="subject-item-icon">
                            <span>Chemistry</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/biology.svg')}}" alt="Biology" class="subject-item-icon">
                            <span>Biology</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/computer-science.svg')}}" alt="Computer Science" class="subject-item-icon">
                            <span>Computer Science</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 2: Commerce & Humanities -->
                <div class="igcse-subject-card state-card">
                    <div class="subject-card-header">
                        <div class="subject-icon-box box-cyan">
                            <img src="{{asset('user_assets/img/commercehumanities.svg')}}" alt="Commerce & Humanities"
                                class="subject-header-icon">
                        </div>
                        <h3 class="subject-card-title">Commerce &amp; Humanities</h3>
                    </div>

                    <ul class="subject-item-list">
                        <li>
                            <img src="{{asset('user_assets/img/economics.svg')}}" alt="Economics" class="subject-item-icon">
                            <span>Economics</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/business-studies.svg')}}" alt="Business Studies" class="subject-item-icon">
                            <span>Business Studies</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/accounting.svg')}}" alt="Accounting" class="subject-item-icon">
                            <span>Accounting</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/history.svg')}}" alt="History" class="subject-item-icon">
                            <span>History</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/geography.svg')}}" alt="Geography" class="subject-item-icon">
                            <span>Geography</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 3: Languages & Literature -->
                <div class="igcse-subject-card state-card">
                    <div class="subject-card-header">
                        <div class="subject-icon-box box-purple">
                            <img src="{{asset('user_assets/img/language-literature.svg')}}" alt="Languages & Literature"
                                class="subject-header-icon">
                        </div>
                        <h3 class="subject-card-title">Languages &amp; Literature</h3>
                    </div>

                    <ul class="subject-item-list">
                        <li>
                            <img src="{{asset('user_assets/img/english.svg')}}" alt="English Language" class="subject-item-icon">
                            <span>English Language</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/english-literture.svg')}}" alt="English Literature" class="subject-item-icon">
                            <span>English Literature</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/hindi.svg')}}" alt="Hindi" class="subject-item-icon">
                            <span>Hindi</span>
                        </li>
                        <li>
                            <img src="{{asset('user_assets/img/malayalam.svg')}}" alt="Malayalam" class="subject-item-icon">
                            <span>Malayalam</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>
    <!-- EXPLORE ALL IGCSE SUBJECTS SECTION END -->

    <!-- SPECIAL APPROACH / SMALL GROUP LEARNING SECTION START -->
    <section class="igcse-approach-section">
        <div class="igcse-approach-container">

            <!-- Tabs Header: Frame 2325 -->
            <div class="igcse-approach-tabs">
                <div class="approach-tab active" data-tab="smallgroup">Small Group Learning</div>
                <div class="approach-tab" data-tab="personalised">Personalised Learning</div>
                <div class="approach-tabs-line"></div>
                <div class="approach-tab-active-bar" id="approachActiveBar"></div>
            </div>

            <!-- Panel 1: Small Group Learning -->
            <div class="igcse-approach-banner approach-panel active" id="approach-smallgroup">
                <!-- Left Image: image 19 -->
                <div class="approach-img-wrap">
                    <img src="{{asset('user_assets/img/small-group-learning.jpg')}}" alt="Small Group Learning" class="approach-img">
                </div>

                <!-- Center Content -->
                <div class="approach-content">
                    <span class="approach-subtitle">OUR SPECIAL APPROACH</span>
                    <h2 class="approach-title">Small Group Learning - <em>Big Impact</em></h2>

                    <!-- 4 Features Row -->
                    <div class="approach-features-row">
                        <!-- Feature 1 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/only-4-5-students.svg')}}" alt="Only 4-5 students per batch"
                                    class="approach-feature-icon icon-full">
                            </div>
                            <span class="approach-feature-text">Only 4-5 students<br>per batch</span>
                        </div>

                        <!-- Feature 2 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/interactive-class.svg')}}" alt="Interactive Classes"
                                    class="approach-feature-icon icon-full">
                            </div>
                            <span class="approach-feature-text">Interactive<br>Classes</span>
                        </div>

                        <!-- Feature 3 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/personalized-attention.svg')}}" alt="Personalized Attention"
                                    class="approach-feature-icon icon-full">
                            </div>
                            <span class="approach-feature-text">Personalized<br>Attention</span>
                        </div>

                        <!-- Feature 4 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/assessment.svg')}}" alt="Assesment" class="approach-feature-icon icon-full">
                            </div>
                            <span class="approach-feature-text">Assesment</span>
                        </div>

                        <!-- Right Action Button: Frame 5 -->
                        <div class="approach-action-wrap">
                            <a href="#" class="btn-schedule-demo">
                                Schedule Free Demo
                                <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="#0B5D36" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel 2: Personalised Learning -->
            <div class="igcse-approach-banner approach-panel" id="approach-personalised">
                <!-- Left Image: image 19 -->
                <div class="approach-img-wrap">
                    <img src="{{asset('user_assets/img/personalised-learning.png')}}" alt="Personalised Learning" class="approach-img">
                </div>

                <!-- Center Content -->
                <div class="approach-content">
                    <span class="approach-subtitle">OUR SPECIAL APPROACH</span>
                    <h2 class="approach-title">Personalised Learning <em>1-on-1 Focus</em></h2>

                    <!-- 4 Features Row -->
                    <div class="approach-features-row">
                        <!-- Feature 1 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/personlized-one-to-one-learning.svg')}}" alt="1-on-1 Dedicated Tutoring"
                                    class="approach-feature-icon">
                            </div>
                            <span class="approach-feature-text">1-on-1 Dedicated<br>Tutoring</span>
                        </div>

                        <!-- Feature 2 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/customized-learning-planing.svg')}}" alt="Customized Learning Plan"
                                    class="approach-feature-icon">
                            </div>
                            <span class="approach-feature-text">Customized<br>Learning Plan</span>
                        </div>

                        <!-- Feature 3 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/learn-form-anywhere-anytime.svg')}}" alt="Flexible Scheduling"
                                    class="approach-feature-icon">
                            </div>
                            <span class="approach-feature-text">Flexible<br>Scheduling</span>
                        </div>

                        <!-- Feature 4 -->
                        <div class="approach-feature-item">
                            <div class="approach-icon-circle">
                                <img src="{{asset('user_assets/img/continous-assesment-exam-radiness.svg')}}" alt="Continuous Assessment"
                                    class="approach-feature-icon">
                            </div>
                            <span class="approach-feature-text">Continuous<br>Assessment</span>
                        </div>

                        <!-- Right Action Button: Frame 5 -->
                        <div class="approach-action-wrap">
                            <a href="#" class="btn-schedule-demo">
                                Schedule Free Demo
                                <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="#0B5D36" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- WHY CHOOSE RADICLE STUDY SECTION START -->
    <section class="igcse-why-choose-section">
        <div class="igcse-why-choose-container">

            <!-- Left Content Area -->
            <div class="why-choose-left">
                <!-- Section Header with Underline under 'Choose' -->
                <div class="why-choose-header-wrap">
                    <h2 class="why-choose-title">
                        Why Students &amp; Parents<br>
                        <span class="why-choose-title-underline">Choose</span> Radicle Study for <span
                            class="highlight-green">Kerala State Board.</span>
                    </h2>
                </div>

                <!-- 5 Feature Badges Row -->
                <div class="why-choose-features-row">
                    <!-- Item 1 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/only-4-5-students.svg')}}" alt="Experienced & Certified Tutors"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Experienced &amp;<br>Certified Tutors</span>
                    </div>

                    <!-- Item 2 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/personalized-attention.svg')}}" alt="Personalized Attention"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Personalized<br>Attention</span>
                    </div>

                    <!-- Item 3 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/live-class.svg')}}" alt="Interactive Live Class"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Interactive<br>Live Class</span>
                    </div>

                    <!-- Item 4 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/assessment.svg')}}" alt="Regular Assessment & Feedback"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Regular Assessment<br>&amp; Feedback</span>
                    </div>

                    <!-- Item 5 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/progress.svg')}}" alt="Progress Tracking" class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Progress<br>Tracking</span>
                    </div>
                </div>
            </div>

            <!-- Vertical Section Divider Line -->
            <div class="why-choose-vertical-divider"></div>

            <!-- Right Green Stats Card: Frame 2155 -->
            <div class="why-choose-stats-card">
                <!-- 2x2 Grid Layout -->
                <div class="why-stats-grid">
                    <!-- Stat 1: Top-Left -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/regular.svg')}}" alt="Students Enrolled" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">1500+</div>
                            <div class="why-stat-label">Students Enrolled</div>
                        </div>
                    </div>

                    <!-- Stat 2: Top-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/weekly-test.svg')}}" alt="Success rate" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">98%</div>
                            <div class="why-stat-label">Success rate</div>
                        </div>
                    </div>

                    <!-- Stat 3: Bottom-Left -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/personal-mentor.svg')}}" alt="Expert Teachers" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">50 +</div>
                            <div class="why-stat-label">Expert Teachers</div>
                        </div>
                    </div>

                    <!-- Stat 4: Bottom-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/mission.svg')}}" alt="Years of Excellence" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">10 +</div>
                            <div class="why-stat-label">Years of Excellence</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- WHY CHOOSE RADICLE STUDY SECTION END -->

    <!-- STATE BOARD EXAM SUCCESS SECTION START -->
    <section class="igcse-board-success-section">
        <div class="igcse-board-success-container">

            <!-- Left Content: Subtitle, Title & 5 Checklist Items -->
            <div class="board-success-left">
                <span class="board-success-subtitle">Board Exam Success</span>
                <h2 class="board-success-title">Helping students achieve 90%+ in STATE Board Exams</h2>

                <ul class="board-success-checklist">
                    <li class="checklist-item">
                        <span class="checklist-icon-circle">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 5.5L5 9L12.5 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="checklist-text">Structured revision &amp; concept clarity</span>
                    </li>

                    <li class="checklist-item">
                        <span class="checklist-icon-circle">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 5.5L5 9L12.5 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="checklist-text">Chapter-wise tests &amp; assignments</span>
                    </li>

                    <li class="checklist-item">
                        <span class="checklist-icon-circle">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 5.5L5 9L12.5 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="checklist-text">Sample papers &amp; previous year questions</span>
                    </li>

                    <li class="checklist-item">
                        <span class="checklist-icon-circle">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 5.5L5 9L12.5 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="checklist-text">Time management strategies</span>
                    </li>

                    <li class="checklist-item">
                        <span class="checklist-icon-circle">
                            <svg width="14" height="11" viewBox="0 0 14 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 5.5L5 9L12.5 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="checklist-text">One-to-one doubt clearing</span>
                    </li>
                </ul>
            </div>

            <!-- Center Content: Circle Background & Graduate Student Image -->
            <div class="board-success-center">
                <div class="graduate-circle-bg"></div>
                <img src="{{asset('user_assets/img/graduate-boy.png')}}" alt="State Board Graduate Student" class="graduate-img">
            </div>

            <!-- Right Content: White Card with 3 Stat Blocks (Frame 2165) -->
            <div class="board-success-right">
                <div class="board-stats-card">
                    <!-- Stat Row 1: 90%+ -->
                    <div class="board-stat-row">
                        <div class="board-stat-icon-wrap">
                            <img src="{{asset('user_assets/img/personalized-attention.svg')}}" alt="Scoring 90% & above" class="board-stat-icon">
                        </div>
                        <div class="board-stat-content">
                            <div class="board-stat-num">90% +</div>
                            <div class="board-stat-desc">Scoring 90% &amp; above</div>
                        </div>
                    </div>

                    <!-- Stat Row 2: 98% -->
                    <div class="board-stat-row">
                        <div class="board-stat-icon-wrap">
                            <img src="{{asset('user_assets/img/progress.svg')}}" alt="Board Exam Success Rate" class="board-stat-icon">
                        </div>
                        <div class="board-stat-content">
                            <div class="board-stat-num">98%</div>
                            <div class="board-stat-desc">Board Exam Success Rate</div>
                        </div>
                    </div>

                    <!-- Stat Row 3: 1500+ -->
                    <div class="board-stat-row">
                        <div class="board-stat-icon-wrap">
                            <img src="{{asset('user_assets/img/only-4-5-students.svg')}}" alt="Happy Students" class="board-stat-icon">
                        </div>
                        <div class="board-stat-content">
                            <div class="board-stat-num">1500+</div>
                            <div class="board-stat-desc">Happy Students</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- STATE BOARD EXAM SUCCESS SECTION END -->

    <!-- CBSE LEARNING JOURNEY TIMELINE SECTION END -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card">
                <!-- Left Books Image: 117189 1 -->
                <div class="cta-img-wrap">
                    <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="IGCSE Study Materials" class="cta-books-img"
                        onerror="this.src='{{asset('user_assets/img/faq-book.png')}}'">
                </div>

                <!-- Middle Text Content: Frame 2157 -->
                <div class="cta-content">
                    <h3 class="cta-title">
                        Ready to Start Your <span class="highlight-green">STATE BOARD</span> Success Journey?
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
    </script>

@endsection