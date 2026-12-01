@extends('user.layout')
@section('content')



    <!-- GCSE HERO BANNER SECTION START -->
    <section class="igcse-hero-banner gcse-hero-banner">
        <div class="igcse-hero-vector-bg"></div>

        <div class="igcse-hero-container">

            <!-- Main Row: Content Left & Visual Right -->
            <div class="igcse-hero-main-row">

                <!-- Left Column: Copy Content -->
                <div class="igcse-hero-content">

                    <!-- Badge: Edexcel International GCSE Online Tuition -->
                    <div class="igcse-hero-badge">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.5 7L5.5 10L11.5 4" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <span>Edexcel International GCSE Online Tuition</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="igcse-hero-title">
                        Expert Online Tuition for <span class="highlight-green">Edexcel International GCSE
                            Students</span> Worldwide.
                    </h1>

                    <!-- Subtitle Description -->
                    <p class="igcse-hero-desc">
                        Preparing for Pearson Edexcel International GCSE requires more than completing the syllabus. At
                        Radicle Study, we provide structured, personalised online tuition designed for students studying
                        Edexcel International GCSE in international schools across Dubai.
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
                            <span>Expert Tutors</span>
                        </div>

                        <div class="igcse-feature-divider"></div>

                        <div class="igcse-feature-item">
                            <span class="igcse-tick-circle">
                                <svg width="12" height="9" viewBox="0 0 12 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4L4.5 7.5L11 1" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Exam Focused</span>
                        </div>

                        <div class="igcse-feature-divider"></div>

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

                        <div class="igcse-feature-divider"></div>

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

                    <!-- Main Student Image -->
                    <div class="igcse-img-wrapper">
                        <img src="{{asset('user_assets/img/gcsebanner.png')}}" alt="Edexcel GCSE Online Tuition Student"
                            class="igcse-banner-img">
                    </div>

                    <!-- Floating Card 1: Exam Focused (Top Left) -->
                    <div class="igcse-floating-card gcse-card-exam-focused">
                        <div class="gcse-icon-box">
                            <img src="{{asset('user_assets/img/exam-focused.svg')}}" alt="Exam Focused" class="gcse-card-svg">
                        </div>
                        <span class="card-text">Exam<br>Focused</span>
                    </div>

                    <!-- Floating Card 2: Goals Driven (Middle Left) -->
                    <div class="igcse-floating-card gcse-card-goals-driven">
                        <div class="gcse-icon-box">
                            <img src="{{asset('user_assets/img/goals-driven.svg')}}" alt="Goals Driven" class="gcse-card-svg">
                        </div>
                        <span class="card-text">Goals<br>Driven</span>
                    </div>

                    <!-- Floating Card 3: Subject Wise Learning (Bottom Right) -->
                    <div class="igcse-floating-card gcse-card-subject-wise">
                        <div class="gcse-icon-box">
                            <img src="{{asset('user_assets/img/subject-wise-learning.svg')}}" alt="Subject Wise Learning" class="gcse-card-svg">
                        </div>
                        <span class="card-text">Subject Wise<br>Learning</span>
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
    <!-- GCSE HERO BANNER SECTION END -->

    <!-- BOTTOM FLOATING STATS CARD SECTION START -->
    <section class="igsce-card-sec">
        <div class="container">
            <!-- Floating White Stats Card: Frame 2143 -->
            <div class="igcse-stats-card gcse-stats-card">

                <!-- Col 1: Globally Recognised -->
                <div class="igcse-stat-col stat-globally-col">
                    <div class="stat-icon-wrap">
                        <img src="{{asset('user_assets/img/globe.svg')}}" alt="Globe icon" class="stat-svg-icon">
                    </div>
                    <span class="stat-text">Globally recognised GCSE curriculum</span>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 2: 10,000+ Students -->
                <div class="igcse-stat-col stat-students-col">
                    <div class="stat-avatars-wrap">
                        <img src="{{asset('user_assets/img/review-avatar.svg')}}" alt="Students" class="stat-avatars-img">
                    </div>
                    <span class="stat-text bold-text">10,000+ students empowered online</span>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 3: 98% Success Rate -->
                <div class="igcse-stat-col stat-success-col">
                    <div class="stat-icon-wrap">
                        <img src="{{asset('user_assets/img/progress.svg')}}" alt="Progress icon" class="stat-svg-icon">
                    </div>
                    <div class="stat-stacked-text">
                        <span class="stat-num-bold">98% <span class="stat-sub-label">Success rate</span></span>
                        <span class="stat-sub-text">In GCSE exams</span>
                    </div>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 4: Personalized Attention -->
                <div class="igcse-stat-col stat-attention-col">
                    <div class="stat-icon-wrap">
                        <img src="{{asset('user_assets/img/mission.svg')}}" alt="Bullseye icon" class="stat-svg-icon">
                    </div>
                    <span class="stat-text bold-text">Personalized Attention</span>
                </div>

            </div>
        </div>
    </section>
    <!-- BOTTOM FLOATING STATS CARD SECTION END -->

    <!-- GCSE CURRICULUM TRACKS SECTION START -->
    <section class="igcse-courses-section">
        <div class="igcse-courses-container">

            <!-- Section Header -->
            <div class="igcse-courses-header">
                <span class="igcse-courses-subtitle">CURRICULUM TRACKS</span>
                <div class="igcse-courses-title-wrap">
                    <h2 class="igcse-courses-title">Courses Offered at Radicle Study</h2>
                    <div class="igcse-title-underline"></div>
                </div>
            </div>

            <!-- Curriculum Tracks Grid (2 Cards: Foundation Tier & Higher Tier) -->
            <div class="gcse-tracks-grid">

                <!-- Card 1: Foundation Tier – Grades 1–5 -->
                <div class="gcse-track-card">
                    <div class="igcse-card-header-row">
                        <div class="igcse-icon-box">
                            <img src="{{asset('user_assets/img/foundation-mastry-course.svg')}}" alt="Foundation Tier" class="gcse-card-svg">
                        </div>
                        <h3 class="igcse-card-title">Foundation Tier – Grades 1–5</h3>
                    </div>

                    <p class="igcse-card-desc">
                        Our Foundation programme is designed for students targeting Grades 1–5.
                    </p>

                    <ul class="igcse-card-checklist">
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Build strong foundations in key concepts</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Strengthen areas of weakness</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Develop confidence in answering examination questions.</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Learn how to apply knowledge rather than simply memorise content</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Practise structured and exam-style questions</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Improve accuracy and time management</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Progress towards their target grade through regular assessment</span>
                        </li>
                    </ul>

                    <div class="gcse-track-goal-block">
                        <span class="gcse-track-goal-label">Our Goal</span>
                        <p class="gcse-track-goal-desc">
                            Help students achieve their best possible result at Foundation level while building the
                            confidence needed for further academic progression.
                        </p>
                    </div>

                    <div class="igcse-card-action">
                        <a href="{{ route('contact') }}#contact" class="btn-igcse-card-demo">
                            Book Free Demo
                            <svg width="22" height="14" viewBox="0 0 22 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Higher Tier – Grades 4–9 -->
                <div class="gcse-track-card">
                    <div class="igcse-card-header-row">
                        <div class="igcse-icon-box">
                            <img src="{{asset('user_assets/img/excellence-course.svg')}}" alt="Higher Tier" class="gcse-card-svg">
                        </div>
                        <h3 class="igcse-card-title">Higher Tier – Grades 4–9</h3>
                    </div>

                    <p class="igcse-card-desc">
                        Our Higher Tier programme is designed for students targeting Grades 4–9, including students
                        aiming for the highest grades.<br>
                        <span style="display:block; margin-top:8px; font-weight:600; color:#344054;">Students receive
                            focused support to:</span>
                    </p>

                    <ul class="igcse-card-checklist">
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Master challenging concepts</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Develop higher-order thinking and application skills</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Improve analytical and problem-solving ability</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Practise demanding exam-style questions</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Develop effective examination techniques</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Analyse mark schemes and examiner expectations</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Identify and eliminate recurring mistakes</span>
                        </li>
                        <li>
                            <span class="igcse-card-tick">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 4.5L3.5 7L8 1.5" stroke="white" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span>Work progressively towards Grades 7, 8 and 9</span>
                        </li>
                    </ul>

                    <div class="gcse-track-goal-block">
                        <span class="gcse-track-goal-label">Our Goal</span>
                        <p class="gcse-track-goal-desc">
                            Move students beyond basic understanding and develop the depth, precision and examination
                            skills required for higher grades.
                        </p>
                    </div>

                    <div class="igcse-card-action">
                        <a href="{{ route('contact') }}#contact" class="btn-igcse-card-demo">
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
    <!-- GCSE CURRICULUM TRACKS SECTION END -->



    <!-- EXPLORE ALL GCSE SUBJECTS SECTION START -->
    <section class="igcse-subjects-section">
        <div class="igcse-subjects-container">

            <!-- Section Header -->
            <div class="igcse-subjects-header">
                <div class="igcse-subjects-title-wrap">
                    <h2 class="igcse-subjects-title">Explore all GCSE Subjects</h2>
                    <div class="igcse-title-underline"></div>
                </div>
            </div>

            <!-- Subjects 4-Column Grid -->
            <div class="igcse-subjects-grid">

                <!-- Card 1: Sciences & Maths -->
                <div class="igcse-subject-card gcse-ca">
                    <div class="subject-card-header">
                        <div class="subject-icon-box box-pink">
                            <img src="{{asset('user_assets/img/science-maths.svg')}}" alt="Sciences & Maths" class="subject-header-icon">
                        </div>
                        <h3 class="subject-card-title">Sciences &amp; Maths</h3>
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
                <div class="igcse-subject-card gcse-ca">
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
                <div class="igcse-subject-card gcse-ca">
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
                            <img src="{{asset('user_assets/img/french.svg')}}" alt="French" class="subject-item-icon"
                                onerror="this.src='img/french.png'">
                            <span>French</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 4: Other -->
                <div class="igcse-subject-card  gcse-ca">
                    <div class="subject-card-header">
                        <div class="subject-icon-box box-orange">
                            <img src="{{asset('user_assets/img/others.svg')}}" alt="Other" class="subject-header-icon">
                        </div>
                        <h3 class="subject-card-title">Other</h3>
                    </div>

                    <p
                        style="font-family: var(--font-main, 'Inter', sans-serif); font-style: italic; font-size: 13px; line-height: 20px; color: #667085; text-align: center; margin-top: 16px; padding: 0 12px;">
                        Other International GCSE subjects based on tutor availability
                    </p>
                </div>

            </div>

        </div>
    </section>
    <!-- EXPLORE ALL GCSE SUBJECTS SECTION END -->
    <!-- GCSE PERSONALIZED PATHWAY SECTION START -->
    <section class="gcse-pathway-section">
        <div class="gcse-pathway-container">

            <!-- Section Header -->
            <div class="gcse-pathway-header">
                <h2 class="gcse-pathway-title">A Personalized Pathway for every Student</h2>
                <p class="gcse-pathway-subtitle">
                    At Radicle Study, we do not believe that every student should follow the same learning pathway.
                </p>
            </div>

            <!-- Pathway Lead In -->
            <h3 class="gcse-pathway-lead">We begin by identifying the student's:</h3>

            <!-- 6 Steps Horizontal Chain -->
            <div class="gcse-pathway-chain">

                <!-- Step 1: Current Level -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/progress-tracking.svg')}}" alt="Current Level" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Current Level</span>
                </div>

                <!-- Connecting Arrow 1 -->
                <div class="gcse-pathway-arrow">
                    <svg width="32" height="16" viewBox="0 0 32 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24 2L30 8M30 8L24 14M30 8H2" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <!-- Step 2: Learning Gaps -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/academic-guidence.svg')}}" alt="Learning Gaps" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Learning Gaps</span>
                </div>

                <!-- Connecting Arrow 2 -->
                <div class="gcse-pathway-arrow">
                    <svg width="32" height="16" viewBox="0 0 32 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24 2L30 8M30 8L24 14M30 8H2" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <!-- Step 3: Target Grade -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/goals-driven.svg')}}" alt="Target Grade" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Target Grade</span>
                </div>

                <!-- Connecting Arrow 3 -->
                <div class="gcse-pathway-arrow">
                    <svg width="32" height="16" viewBox="0 0 32 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24 2L30 8M30 8L24 14M30 8H2" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <!-- Step 4: Personalised Learning Plan -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/customized-learning-planing.svg')}}" alt="Personalised Learning Plan" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Personalised Learning Plan</span>
                </div>

                <!-- Connecting Arrow 4 -->
                <div class="gcse-pathway-arrow">
                    <svg width="32" height="16" viewBox="0 0 32 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24 2L30 8M30 8L24 14M30 8H2" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <!-- Step 5: Regular Assessment -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/continous-assesment-exam-radiness.svg')}}" alt="Regular Assessment" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Regular Assessment</span>
                </div>

                <!-- Connecting Arrow 5 -->
                <div class="gcse-pathway-arrow">
                    <svg width="32" height="16" viewBox="0 0 32 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24 2L30 8M30 8L24 14M30 8H2" stroke="#0B5D36" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <!-- Step 6: Exam Readiness -->
                <div class="gcse-pathway-step">
                    <div class="gcse-pathway-icon-box">
                        <img src="{{asset('user_assets/img/exam-focused.svg')}}" alt="Exam Readiness" class="gcse-pathway-svg">
                    </div>
                    <span class="gcse-pathway-step-title">Exam Readiness</span>
                </div>

            </div>

            <!-- Bottom Footer Text -->
            <p class="gcse-pathway-footer-text">
                Students are continuously monitored so that teaching can be adjusted according to their progress
            </p>

        </div>
    </section>
    <!-- GCSE PERSONALIZED PATHWAY SECTION END -->

    <!-- GCSE WHAT OUR PROGRAMME INCLUDES SECTION START -->
    <section class="gcse-includes-section">
        <div class="gcse-includes-container">

            <!-- Section Header -->
            <div class="gcse-includes-header">
                <h2 class="gcse-includes-title">What Our GCSE Programme Includes</h2>
            </div>

            <!-- 10-Card Grid (5 Cols x 2 Rows) -->
            <div class="gcse-includes-grid">

                <!-- Card 01 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">01</span>
                    <h3 class="gcse-card-heading">Initial Academic Assessment</h3>
                    <p class="gcse-card-body">We identify the student's current level, strengths, weaknesses and areas
                        requiring immediate attention</p>
                </div>

                <!-- Card 02 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">02</span>
                    <h3 class="gcse-card-heading">Personalised Learning Plan</h3>
                    <p class="gcse-card-body">A structured programme is created according to the student's target grade,
                        school progress and examination requirements.</p>
                </div>

                <!-- Card 03 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">03</span>
                    <h3 class="gcse-card-heading">Concept-Based Teaching</h3>
                    <p class="gcse-card-body">Our tutors focus on understanding the underlying concepts before moving to
                        examination application.</p>
                </div>

                <!-- Card 04 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">04</span>
                    <h3 class="gcse-card-heading">Topic-by-Topic Progression</h3>
                    <p class="gcse-card-body">Students progress systematically through the specification rather than
                        rushing through the syllabus.</p>
                </div>

                <!-- Card 05 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">05</span>
                    <h3 class="gcse-card-heading">Exam-Style Practice</h3>
                    <p class="gcse-card-body">Students regularly work with questions that develop the skills required
                        for Edexcel examinations.</p>
                </div>

                <!-- Card 06 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">06</span>
                    <h3 class="gcse-card-heading">Mark Scheme &amp; Examiner Technique</h3>
                    <p class="gcse-card-body">Students learn how marks are awarded and how to construct answers that
                        address the requirements of the question.</p>
                </div>

                <!-- Card 07 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">07</span>
                    <h3 class="gcse-card-heading">Regular Progress Assessments</h3>
                    <p class="gcse-card-body">Frequent assessments help us measure improvement and identify remaining
                        learning gaps.</p>
                </div>

                <!-- Card 08 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">08</span>
                    <h3 class="gcse-card-heading">Individual Feedback</h3>
                    <p class="gcse-card-body">Students receive clear feedback on their mistakes, misconceptions and
                        areas for improvement</p>
                </div>

                <!-- Card 09 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">09</span>
                    <h3 class="gcse-card-heading">Mock Examination Preparation</h3>
                    <p class="gcse-card-body">Full and partial mock examinations help students develop confidence,
                        accuracy and time-management skills.</p>
                </div>

                <!-- Card 10 -->
                <div class="gcse-include-card">
                    <span class="gcse-card-num">10</span>
                    <h3 class="gcse-card-heading">Final Exam Readiness</h3>
                    <p class="gcse-card-body">Before the examination, students receive targeted revision based on their
                        individual areas of weakness.</p>
                </div>

            </div>

        </div>
    </section>
    <!-- GCSE WHAT OUR PROGRAMME INCLUDES SECTION END -->

    <!-- SPECIAL APPROACH / SMALL GROUP & PERSONALISED LEARNING SECTION START -->
    <section class="igcse-approach-section">
        <div class="igcse-approach-container">

            <!-- Tabs Header -->
            <div class="igcse-approach-tabs">
                <div class="approach-tab active" data-tab="smallgroup">Small Group Learning</div>
                <div class="approach-tab" data-tab="personalised">Personalised Learning</div>
                <div class="approach-tabs-line"></div>
                <div class="approach-tab-active-bar" id="approachActiveBar"></div>
            </div>

            <!-- Panel 1: Small Group Learning -->
            <div class="igcse-approach-banner approach-panel active" id="approach-smallgroup">
                <!-- Left Image -->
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

                        <!-- Right Action Button -->
                        <div class="approach-action-wrap">
                            <a href="{{ route('contact') }}#contact" class="btn-schedule-demo">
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
                <!-- Left Image -->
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

                        <!-- Right Action Button -->
                        <div class="approach-action-wrap">
                            <a href="{{ route('contact') }}#contact" class="btn-schedule-demo">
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
    <!-- SPECIAL APPROACH SECTION END -->



    <!-- WHY STUDENTS & PARENTS CHOOSE RADICLE STUDY FOR GCSE SECTION START -->
    <section class="igcse-why-choose-section">
        <div class="igcse-why-choose-container">

            <!-- Left Content Area -->
            <div class="why-choose-left">
                <!-- Section Header with Underline under 'Choose' -->
                <div class="why-choose-header-wrap">
                    <h2 class="why-choose-title">
                        Why Students &amp; Parents<br>
                        <span class="why-choose-title-underline">Choose</span> Radicle Study for <span
                            class="highlight-green">GCSE</span>
                    </h2>
                </div>

                <!-- 5 Feature Badges Row -->
                <div class="why-choose-features-row">
                    <!-- Item 1: International School Focus -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/globally.svg')}}" alt="International School Focus"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">International School<br>Focus</span>
                    </div>

                    <!-- Item 2: Individual Attention -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/personalized-attention.svg')}}" alt="Individual Attention"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Individual<br>Attention</span>
                    </div>

                    <!-- Item 3: Foundation to Higher Progression -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/ex.svg')}}" alt="Foundation to Higher Progression" class="why-feature-icon">
                        </div>
                        <span class="why-feature-text">Foundation to<br>Higher Progression</span>
                    </div>

                    <!-- Item 4: Experienced Subject Specialists -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/certified-teacher.svg')}}" alt="Experienced Subject Specialists"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Experienced Subject<br>Specialists</span>
                    </div>

                    <!-- Item 5: Continuous Monitoring -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/progress.svg')}}" alt="Continuous Monitoring" class="why-feature-icon">
                        </div>
                        <span class="why-feature-text">Continuous<br>Monitoring</span>
                    </div>
                </div>
            </div>

            <!-- Vertical Section Divider Line -->
            <div class="why-choose-vertical-divider"></div>

            <!-- Right Green Stats Card -->
            <div class="why-choose-stats-card">
                <!-- 2x2 Grid Layout -->
                <div class="why-stats-grid">
                    <!-- Stat 1: Top-Left -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/students-enrolled.svg')}}" alt="Students Enrolled" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">1500<span class="plus">+</span></div>
                            <div class="why-stat-label">Students Enrolled</div>
                        </div>
                    </div>

                    <!-- Stat 2: Top-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/success.svg')}}" alt="Success rate" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">98%</div>
                            <div class="why-stat-label">Success rate</div>
                        </div>
                    </div>

                    <!-- Stat 3: Bottom-Left -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/expert-teacher.svg')}}" alt="Expert Teachers" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">50<span class="plus">+</span></div>
                            <div class="why-stat-label">Expert Teachers</div>
                        </div>
                    </div>

                    <!-- Stat 4: Bottom-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/years-experience.svg')}}" alt="Years of Excellence" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">10<span class="plus">+</span></div>
                            <div class="why-stat-label">Years of Excellence</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- WHY STUDENTS & PARENTS CHOOSE RADICLE STUDY FOR GCSE SECTION END -->
    <!-- IGCSE BOARD EXAM SUCCESS SECTION START -->
    <section class="igcse-board-success-section">
        <div class="igcse-board-success-container">

            <!-- Left Content: Subtitle, Title & 5 Checklist Items -->
            <div class="board-success-left">
                <span class="board-success-subtitle">Board Exam Success</span>
                <h2 class="board-success-title">Helping students achieve 90%+ in GCSE Board Exams</h2>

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
                <img src="{{asset('user_assets/img/graduate-boy.png')}}" alt="Edexcel GCSE Graduate Student" class="graduate-img">
            </div>

            <!-- Right Content: White Card with 3 Stat Blocks (Frame 2165) -->
            <div class="board-success-right">
                <div class="board-stats-card">
                    <!-- Stat Row 1: 90%+ -->
                    <div class="board-stat-row">
                        <div class="board-stat-icon-wrap">
                            <img src="{{asset('user_assets/img/mission.svg')}}" alt="Scoring 90% & above" class="board-stat-icon">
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
                            <img src="{{asset('user_assets/img/ex.svg')}}" alt="Happy Students" class="board-stat-icon">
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
    <!-- IGCSE BOARD EXAM SUCCESS SECTION END -->

    <!-- GCSE SUCCESS JOURNEY CTA BANNER SECTION START -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card">
                <!-- Left Books Image: 117189 1 -->
                <div class="cta-img-wrap">
                    <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="GCSE Study Materials" class="cta-books-img"
                        onerror="this.src='{{asset('user_assets/img/faq-book.png')}}'">
                </div>

                <!-- Middle Text Content: Frame 2157 -->
                <div class="cta-content">
                    <h3 class="cta-title">
                        Ready to Start Your <span class="highlight-green">GCSE Success</span> Journey?
                    </h3>
                    <p class="cta-subtitle">
                        Book a free demo class today and experience the Radicle Study difference
                    </p>
                </div>

                <!-- Right Action Button: Frame 5 -->
                <div class="cta-action-wrap">
                    <a href="{{ route('contact') }}#contact" class="btn-cta-demo">BOOK FREE DEMO</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SITE FOOTER END -->

    <!-- JavaScript for Mobile Menu & FAQ Accordion & Header Dropdown -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Navigation Toggle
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

            // Mobile Accordion Dropdown for Navigation
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        const parent = toggle.closest('.dropdown');
                        if (parent) parent.classList.toggle('open');
                    }
                });
            });

            // FAQ Accordion Toggle
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const btn = item.querySelector('.faq-question-btn');
                if (btn) {
                    btn.addEventListener('click', () => {
                        faqItems.forEach(other => {
                            if (other !== item) other.classList.remove('active');
                        });
                        item.classList.toggle('active');
                    });
                }
            });

            // Special Approach Tabs Toggle Logic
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

            const initialActiveTab = document.querySelector('.approach-tab.active');
            if (initialActiveTab) {
                updateApproachBar(initialActiveTab);
            }

            window.addEventListener('resize', () => {
                const currentActiveTab = document.querySelector('.approach-tab.active');
                if (currentActiveTab) {
                    updateApproachBar(currentActiveTab);
                }
            });
        });
    </script>

@endsection