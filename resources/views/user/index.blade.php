@extends('user.layout')
@section('content')

<style>
/* Custom Multi-Select Dropdown Styles for Home Demo Form */
.custom-multiselect-wrapper {
    position: relative;
    width: 100%;
}
.custom-multiselect-toggle {
    display: flex !important;
    align-items: center !important;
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
</style>

    <!-- HERO / BANNER SECTION START -->
    <section class="hero-banner">
        <div class="hero-container">

            <!-- Left Hero Content -->
            <div class="hero-content">

                <!-- Badge -->
                <div class="hero-badge">
                    <svg class="badge-icon" width="13" height="13" viewBox="0 0 13 13" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <circle cx="6.5" cy="6.5" r="3.5" fill="#0B5D36" />
                    </svg>
                    <span>Trusted by 5000+ Parents</span>
                </div>

                <!-- Main Heading -->
                <h1 class="hero-title">
                    Unlock Your Child’s <span class="highlight-green">Academic Excellence</span> with Expert Online
                    Tutors
                </h1>

                <!-- Board Tags -->
                <div class="board-tags">
                    <div class="board-item">
                        <span class="bullet-dot"></span>
                        <span>IGCSE</span>
                    </div>
                    <div class="board-item">
                        <span class="bullet-dot"></span>
                        <span>CBSE</span>
                    </div>
                    <div class="board-item">
                        <span class="bullet-dot"></span>
                        <span>KERALA STATE BOARD</span>
                    </div>
                </div>

                <!-- Subtitle Description -->
                <p class="hero-description">
                    Live interactive classes, <strong>Cambridge</strong> Expert tutors, and personalized learning plans
                    designed to help your child excel.
                </p>

                <!-- Features Row -->
                <div class="hero-features">
                    <div class="feature-item">
                        <img src="{{asset('user_assets/img/certified-teacher.svg')}}" alt="Certified Teacher" class="feature-icon">
                        <span>Certified Teacher</span>
                    </div>
                    <div class="feature-item">
                        <img src="{{asset('user_assets/img/small-batch-class.svg')}}" alt="Small Batch Classes" class="feature-icon">
                        <span>Small Batch Classes</span>
                    </div>
                    <div class="feature-item">
                        <img src="{{asset('user_assets/img/personalisedlearning.svg')}}" alt="Personalized Learning" class="feature-icon">
                        <span>Personalized Learning</span>
                    </div>
                </div>

                <!-- Action Buttons Row -->
                <div class="hero-actions">
                    <a href="{{ route('contact') }}#contact" class="btn-primary-demo">BOOK FREE DEMO</a>
                    <a href="{{route('about')}}" class="btn-outline-explore">
                        EXPLORE PROGRAMS
                        <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 1L19 7M19 7L13 13M19 7H1" stroke="#2E8B57" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

            </div>

            <!-- Right Hero Visual & Segment Cards -->
            <div class="hero-visual">

                <!-- Main Girl Student Image -->
                <div class="main-img-wrapper">
                    <img src="{{asset('user_assets/img/banner.png')}}" alt="Student learning online" class="hero-main-img">
                </div>

                <!-- Floating Card 1: Live Interactive Classes -->
                <div class="floating-card card-live">
                    <img src="{{asset('user_assets/img/live-interactive.svg')}}" alt="Live dot" class="card-icon">
                    <span class="card-text">Live Interactive Classes</span>
                </div>

                <!-- Floating Card 2: Personalized Learning -->
                <div class="floating-card card-personalized">
                    <img src="{{asset('user_assets/img/personalised-learning.svg')}}" alt="Book icon" class="card-icon">
                    <span class="card-text">Personalized Learning</span>
                </div>

                <!-- Floating Card 3: Progress Tracking -->
                <div class="floating-card card-progress">
                    <img src="{{asset('user_assets/img/progress-tracking.svg')}}" alt="Graph icon" class="card-icon">
                    <span class="card-text">Progress Tracking</span>
                </div>

                <!-- Static Card 4: Reviews & Rating -->
                <div class="floating-card card-reviews">
                    <div class="review-left">
                        <img src="{{asset('user_assets/img/review-avatar.svg')}}" alt="User avatars" class="avatars-img">
                    </div>
                    <div class="review-right">
                        <span class="review-score">4.3 (500+ Reviews)</span>
                        <img src="{{asset('user_assets/img/review-star.svg')}}" alt="Star ratings" class="stars-img">
                    </div>
                </div>

                <!-- Static Card 5: Secondary Board / Classroom Thumbnail (Top Right) -->
                <div class="floating-card card-board-thumb">
                    <img src="{{asset('user_assets/img/teacher-board.jpg')}}" alt="Classroom teaching" class="board-thumb-img">
                </div>

            </div>

        </div>
    </section>
    <!-- HERO / BANNER SECTION END -->

    <!-- STATS / COUNTER SECTION START -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stats-bar">

                <!-- Stat Item 1: Students Enrolled -->
                <div class="stat-item">
                    <div class="stat-icon-circle">
                        <img src="{{asset('user_assets/img/students-enrolled.svg')}}" alt="Students Enrolled Icon" class="stat-icon">
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">1500 <span class="plus-sign">+</span></div>
                        <div class="stat-label">Students Enrolled</div>
                    </div>
                </div>

                <!-- Stat Item 2: Expert Teachers -->
                <div class="stat-item">
                    <div class="stat-icon-circle">
                        <img src="{{asset('user_assets/img/expert-teacher.svg')}}" alt="Expert Teachers Icon" class="stat-icon">
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">50 <span class="plus-sign">+</span></div>
                        <div class="stat-label">Expert Teachers</div>
                    </div>
                </div>

                <!-- Stat Item 3: Countries -->
                <div class="stat-item">
                    <div class="stat-icon-circle">
                        <img src="{{asset('user_assets/img/countries.svg')}}" alt="Countries Icon" class="stat-icon">
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">20 <span class="plus-sign">+</span></div>
                        <div class="stat-label">Countries</div>
                    </div>
                </div>

                <!-- Stat Item 4: Success rate -->
                <div class="stat-item">
                    <div class="stat-icon-circle">
                        <img src="{{asset('user_assets/img/success-rate.svg')}}" alt="Success Rate Icon" class="stat-icon">
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Success rate</div>
                    </div>
                </div>

                <!-- Stat Item 5: Years of Excellence -->
                <div class="stat-item">
                    <div class="stat-icon-circle">
                        <img src="{{asset('user_assets/img/years-experience.svg')}}" alt="Years of Excellence Icon" class="stat-icon">
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">10 <span class="plus-sign">+</span></div>
                        <div class="stat-label">Years of Excellence</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- STATS / COUNTER SECTION END -->

    <!-- COURSES OFFERED SECTION START -->
    <section class="courses-section">
        <div class="courses-container">

            <!-- Section Header -->
            <div class="courses-header">
                <span class="courses-subtitle">COURSES OFFERED</span>
                <h2 class="courses-title">Online Tuition Courses for IGCSE &amp; CBSE students</h2>
                <p class="courses-description">
                    Whether your child needs year-long support, focused exam revision, or is aiming for top grades,
                    Radicle Study has a course built for that goal. All courses are delivered online, one-to-one, by
                    subject specialists.
                </p>
            </div>

            <!-- Course Filter Tabs -->
            <div class="courses-tabs">
                <button class="course-tab active" data-tab="foundation">Foundation &amp; Mastery Course</button>
                <button class="course-tab" data-tab="crash">Intensive Crash Course</button>
                <button class="course-tab" data-tab="excellence">Excellence Course</button>
            </div>

            <!-- Course Card Content Box -->
            <div class="course-content-wrap">

                <!-- Tab Panel 1: Foundation & Mastery (Active by default) -->
                <div class="course-panel active" id="panel-foundation">
                    <div class="course-image-col">
                        <img src="{{asset('user_assets/img/foundation-mastery-course.png')}}" alt="Foundation & Mastery Course"
                            class="course-main-img">
                    </div>
                    <div class="course-info-col">
                        <div class="course-badge">Complete IGCSE / CBSE syllabus coverage</div>
                        <h3 class="course-card-title">Foundation &amp; Mastery Course</h3>
                        <p class="course-card-desc">
                            Whether your child needs year-long support, focused exam revision, or is aiming for top
                            grades, Radicle Study has a course built for that goal. All courses are delivered online,
                            one-to-one, by subject specialists.
                        </p>
                        <ul class="course-checklist">
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Full syllabus covered — fundamentals to advanced</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Personalized study plan from day one</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Regular assessments, revision, and past paper practice</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Monthly progress reports for parents</span>
                            </li>
                        </ul>

                        <div class="syllabi-ideal-wrap">
                            <span class="ideal-title">Ideal For</span>
                            <ul class="ideal-list">
                                <li><span class="ideal-dot"></span> Beginners</li>
                                <li><span class="ideal-dot"></span> Intermediate learners</li>
                            </ul>
                        </div>
                        <div class="course-action">
                            <a href="{{ route('contact') }}#contact" class="btn-card-demo">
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

                <!-- Tab Panel 2: Intensive Crash Course -->
                <div class="course-panel" id="panel-crash">
                    <div class="course-image-col">
                        <img src="{{asset('user_assets/img/intensive-crashcourse.png')}}" alt="Intensive Crash Course" class="course-main-img">
                    </div>
                    <div class="course-info-col">
                        <div class="course-badge">Focused Cambridge IGCSE Exam Revision</div>
                        <h3 class="course-card-title">Intensive Crash Course</h3>
                        <p class="course-card-desc">
                            Designed for students with upcoming Cambridge IGCSE examinations who need structured,
                            high-impact revision across key syllabus areas. Sessions are strategically planned to
                            strengthen weak areas and maximize examination performance
                        </p>
                        <ul class="course-checklist">
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Priority revision of high-weightage and frequently tested IGCSE topics</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Targeted coaching based on individual learning gaps</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Intensive past paper practice with Cambridge-style questions and exam
                                    techniques</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Flexible scheduling to fit around school and examination preparation</span>
                            </li>
                        </ul>
                        <div class="course-action">
                            <a href="{{ route('contact') }}#contact" class="btn-card-demo">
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

                <!-- Tab Panel 3: Excellence Course -->
                <div class="course-panel" id="panel-excellence">
                    <div class="course-image-col">
                        <img src="{{asset('user_assets/img/ex.png')}}" alt="Excellence Course" class="course-main-img">
                    </div>
                    <div class="course-info-col">
                        <div class="course-badge">Advanced Cambridge IGCSE Exam Preparation</div>
                        <h3 class="course-card-title">Excellence Course</h3>
                        <p class="course-card-desc">Designed for students who already have a strong understanding of the
                            syllabus and are aiming for A and A* grades. This course focuses on advanced application,
                            examiner expectations, and high-level problem-solving to maximize marks. </p>
                        <ul class="course-checklist">
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Advanced application, analytical, and higher-order thinking questions</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Cambridge examiner marking techniques and grade improvement strategies</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Timed full-length mock examinations with detailed performance feedback</span>
                            </li>
                            <li>
                                <img src="{{asset('user_assets/img/tick.svg')}}" alt="Tick icon" class="tick-icon">
                                <span>Focused preparation on the skills and techniques that distinguish A and A*
                                    achievers</span>
                            </li>
                        </ul>
                        <div class="course-action">
                            <a href="{{ route('contact') }}#contact" class="btn-card-demo">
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

            <!-- Background Decorative Arrow Shape -->
            <div class="course-bg-arrow">
                <img src="{{asset('user_assets/img/arrow-shape.svg')}}" alt="Decorative arrow" class="arrow-shape-img">
            </div>

        </div>
    </section>
    <!-- COURSES OFFERED SECTION END -->

    <!-- SYLLABI & SUBJECTS COVERED SECTION START -->
    <section class="syllabi-section">
        <div class="syllabi-overlay"></div>
        <div class="syllabi-container">

            <!-- Section Header -->
            <div class="syllabi-header">
                <span class="syllabi-subtitle">SYLLABI AND SUBJECTS COVERED</span>
                <h2 class="syllabi-title">IGCSE/CBSE/GCSE / Kerala State Board Online Tuitions</h2>
            </div>

            <!-- Syllabi Cards Grid (3 Cards) -->
            <div class="syllabi-cards-grid">

                <!-- Card 1: IGCSE -->
                <div class="syllabi-card">
                    <h3 class="syllabi-card-title">IGCSE</h3>
                    <h4 class="syllabi-card-sub">Cambridge International General Certificate of Secondary Education –
                        Grades 7 to 12</h4>
                    <p class="syllabi-card-desc">
                        Expert online tuition for all Cambridge IGCSE subjects, from core sciences and mathematics to
                        humanities, languages, and business. Lessons are fully aligned to the latest Cambridge syllabus,
                        exam format, and mark scheme.
                    </p>

                    <a href="{{route('igcse')}}" class="btn-syllabi-details">
                        View Details
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                <!-- Card 2: CBSE -->
                <div class="syllabi-card">
                    <h3 class="syllabi-card-title">CBSE</h3>
                    <h4 class="syllabi-card-sub">Central Board of Secondary Education Grades 6 to 12</h4>
                    <p class="syllabi-card-desc">
                        One-to-one online tuition for all CBSE classes and subjects, including board exam preparation
                        for Class 10 and Class 12. Our tutors follow the NCERT curriculum and are experienced in CBSE
                        exam patterns and question styles.
                    </p>

                    <a href="{{route('cbse')}}" class="btn-syllabi-details">
                        View Details
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                <!-- Card 3: GCSE -->
                <div class="syllabi-card">
                    <h3 class="syllabi-card-title">GCSE</h3>
                    <h4 class="syllabi-card-sub">Edexcel International GCSE Education Grades 6 to 12</h4>
                    <p class="syllabi-card-desc">One-to-one online tuition for all GCSE classes and subjects, including
                        exam preparation for GCSE/Year 10-13. Our tutors follow the Globally recognised GCSE
                        curriculum and are experienced in GCSE exam patterns and question styles </p>

                    <a href="{{route('gcse')}}" class="btn-syllabi-details">
                        View Details
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                <!-- Card 4: KERALA STATE BOARD -->
                <div class="syllabi-card">
                    <h3 class="syllabi-card-title">KERALA STATE BOARD</h3>
                    <h4 class="syllabi-card-sub">Kerala Board of Public Examinations (KBPE) – Grades 1 to 12</h4>
                    <p class="syllabi-card-desc">
                        Personalized online coaching for Kerala State Board SCERT curriculum. Expert Malayalam &amp;
                        English medium tuition with focus on SSLC &amp; Higher Secondary board exams.
                    </p>

                    <a href="{{route('keralastate')}}" class="btn-syllabi-details">
                        View Details
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

            </div>

            <!-- Subjects Header -->
            <div class="subjects-header">
                <h3 class="subjects-title">Subjects</h3>
            </div>

            <!-- Subjects Bar (4 Subject Columns with Pill Header + Dropdown Card) -->
            <div class="subjects-bar">

                <!-- Column 1: Sciences & Mathematics -->
                <div class="subject-col">
                    <div class="subject-pill pill-pink">
                        <div class="subject-icon-box">
                            <img src="{{asset('user_assets/img/sciences-mathematics.svg')}}" alt="Sciences & Mathematics" class="subject-icon">
                        </div>
                        <span class="subject-text">Sciences &amp; Mathematics</span>
                        <img src="{{asset('user_assets/img/arrow-down.svg')}}" alt="Dropdown arrow" class="subject-arrow">
                    </div>
                    <div class="subject-dropdown">
                        <div class="dropdown-item">Mathematics</div>
                        <div class="dropdown-item">Physics</div>
                        <div class="dropdown-item">Chemistry</div>
                        <div class="dropdown-item">Biology</div>
                        <div class="dropdown-item">Computer Science</div>
                    </div>
                </div>

                <!-- Column 2: Commerce & Humanities -->
                <div class="subject-col">
                    <div class="subject-pill pill-cyan">
                        <div class="subject-icon-box">
                            <img src="{{asset('user_assets/img/commerce-humanities.svg')}}" alt="Commerce & Humanities" class="subject-icon">
                        </div>
                        <span class="subject-text">Commerce &amp; Humanities</span>
                        <img src="{{asset('user_assets/img/arrow-down.svg')}}" alt="Dropdown arrow" class="subject-arrow">
                    </div>
                    <div class="subject-dropdown">
                        <div class="dropdown-item">Economics</div>
                        <div class="dropdown-item">Business Studies</div>
                        <div class="dropdown-item">Accounting</div>
                        <div class="dropdown-item">History</div>
                        <div class="dropdown-item">Geography</div>
                    </div>
                </div>

                <!-- Column 3: Languages & Literature -->
                <div class="subject-col">
                    <div class="subject-pill pill-purple">
                        <div class="subject-icon-box">
                            <img src="{{asset('user_assets/img/languages-literature.svg')}}" alt="Languages & Literature" class="subject-icon">
                        </div>
                        <span class="subject-text">Languages &amp; Literature</span>
                        <img src="{{asset('user_assets/img/arrow-down.svg')}}" alt="Dropdown arrow" class="subject-arrow">
                    </div>
                    <div class="subject-dropdown">
                        <div class="dropdown-item">English Language</div>
                        <div class="dropdown-item">English Literature</div>
                        <div class="dropdown-item">French</div>
                        <div class="dropdown-item">Hindi</div>
                        <div class="dropdown-item">Malayalam</div>
                        <div class="dropdown-item">Sanskrit</div>
                        <div class="dropdown-item">Dhivehi</div>
                    </div>
                </div>

                <!-- Column 4: Other -->
                <div class="subject-col">
                    <div class="subject-pill pill-peach">
                        <div class="subject-icon-box">
                            <img src="{{asset('user_assets/img/other.svg')}}" alt="Other" class="subject-icon">
                        </div>
                        <span class="subject-text">Other</span>
                        <img src="{{asset('user_assets/img/arrow-down.svg')}}" alt="Dropdown arrow" class="subject-arrow">
                    </div>
                    <div class="subject-dropdown">
                        <div class="dropdown-item">Islamic Studies</div>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- OUR APPROACH / LEARNING PLAN SECTION START -->
    <section class="approach-section">
        <div class="approach-rocket-graphic">
            <img src="{{asset('user_assets/img/arrow-rocket.svg')}}" alt="Rocket path illustration" class="rocket-svg">
        </div>
        <div class="approach-container">

            <!-- Section Header -->
            <div class="approach-header">
                <span class="approach-subtitle">OUR APPROACH</span>
                <h2 class="approach-title">Find the Right Learning Plan</h2>
                <p class="approach-description">
                    Whether your child needs year-long support, focused exam revision, or is aiming for top grades,
                    Radicle Study has a course built for that goal. All courses are delivered online, one-to-one, by
                    subject specialists.
                </p>
            </div>

            <!-- Learning Plan Cards Row (2 Cards) -->
            <div class="approach-cards-row">

                <!-- Card 1: Personalised Learning -->
                <div class="approach-card card-green">
                    <div class="approach-card-img-wrap">
                        <img src="{{asset('user_assets/img/personalized-learning.png')}}" alt="Personalised Learning" class="approach-card-img">
                    </div>
                    <div class="approach-card-info">
                        <h3 class="approach-card-title">Personalised Learning</h3>
                        <p class="approach-card-desc">
                            Our dedicated one-to-one online classes provide the individual attention needed to identify
                            learning gaps, strengthen understanding, and progress at a pace that suits the student.
                        </p>
                    </div>
                </div>

                <!-- Card 2: Small Group Learning -->
                <div class="approach-card card-lavender">
                    <div class="approach-card-img-wrap">
                        <img src="{{asset('user_assets/img/small-group-learning.jpg')}}" alt="Small Group Learning" class="approach-card-img">
                    </div>
                    <div class="approach-card-info">
                        <h3 class="approach-card-title">Small Group Learning</h3>
                        <p class="approach-card-desc">
                            With limited students in each batch, every learner receives collaborative discussions, peer
                            learning, and personalized guidance and focused attention while developing confidence.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Background Rocket Path Graphic -->


        </div>
    </section>
    <!-- OUR APPROACH / LEARNING PLAN SECTION END -->

    <!-- ABOUT US SECTION START -->
    <section class="about-section" id="about-us">
        <!-- Decorative background graphics -->
        <img src="{{asset('user_assets/img/dot.svg')}}" alt="" class="about-bg-dots about-dots-top-left" aria-hidden="true">
        <img src="{{asset('user_assets/img/dot.svg')}}" alt="" class="about-bg-dots about-dots-bottom-right" aria-hidden="true">
        <img src="{{asset('user_assets/img/pambaram.svg')}}" alt="" class="about-bg-pambaram" aria-hidden="true">

        <div class="about-container">
            <!-- Left Column: Feature Image -->
            <div class="about-image-col">
                <div class="about-image-card">
                    <img src="{{asset('user_assets/img/whoweare.png')}}" alt="Student studying online with Radicle Study tutor"
                        class="about-main-img">
                </div>
            </div>

            <!-- Right Column: Text & Features -->
            <div class="about-content-col">
                <span class="about-subtitle">WHO WE ARE</span>
                <h2 class="about-title">Premium Online Tutoring<br>Designed for Future Achievers</h2>
                <p class="about-description">
                    At Radicle Study, we believe every student has the potential to achieve excellence with the right
                    guidance. Our experienced tutors, personalized learning approach and interactive classes ensure
                    concept clarity, confidence and consistent academic progress.
                </p>

                <ul class="about-feature-list">
                    <li class="about-feature-item">
                        <img src="{{asset('user_assets/img/tick.svg')}}" alt="" class="about-tick-icon" aria-hidden="true">
                        <span>Personalized learning plans tailored to each student</span>
                    </li>
                    <li class="about-feature-item">
                        <img src="{{asset('user_assets/img/tick.svg')}}" alt="" class="about-tick-icon" aria-hidden="true">
                        <span>Experienced &amp; certified tutors with subject expertise.</span>
                    </li>
                    <li class="about-feature-item">
                        <img src="{{asset('user_assets/img/tick.svg')}}" alt="" class="about-tick-icon" aria-hidden="true">
                        <span>Interactive live classes with real-time doubt solving.</span>
                    </li>
                    <li class="about-feature-item">
                        <img src="{{asset('user_assets/img/tick.svg')}}" alt="" class="about-tick-icon" aria-hidden="true">
                        <span>Regular assessments &amp; progress tracking</span>
                    </li>
                </ul>

                <a href="#contact" class="btn-about-learn">
                    <span>Learn More About Us</span>
                    <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
    <!-- ABOUT US SECTION END -->

    <!-- WHY CHOOSE US SECTION START -->
    <section class="why-choose-section" id="why-choose-us">
        <div class="why-choose-container">
            <!-- Section Header -->
            <div class="why-choose-header">
                <span class="why-choose-subtitle">WHY CHOOSE US</span>
                <h2 class="why-choose-title">Premium Online Tutoring</h2>
            </div>

            <!-- Main 3-Column Layout -->
            <div class="why-choose-grid">

                <!-- Left Column (3 Cards) -->
                <div class="why-choose-col left-col">

                    <!-- Card 1: Personalized One-to-One Learning -->
                    <div class="why-card card-light-green">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/personalized-learning-white.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Personalized One-to-One Learning</h3>
                        </div>
                        <p class="why-card-desc">
                            Every student has unique strengths, challenges, and learning styles. Our dedicated
                            one-to-one online classes provide the individual attention needed to identify learning gaps,
                            strengthen understanding.
                        </p>
                    </div>

                    <!-- Card 2: Curriculum-Aligned Teaching -->
                    <div class="why-card card-light-lavender">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/curriculm-aligned-teaching.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Curriculum-Aligned Teaching</h3>
                        </div>
                        <p class="why-card-desc">
                            Our teaching methodologies are carefully aligned with the latest IGCSE and CBSE syllabuses,
                            examination patterns, and learning objectives. Lessons are regularly updated to ensure
                            students receive relevant.
                        </p>
                    </div>

                    <!-- Card 3: Regular Parent Feedback Sessions -->
                    <div class="why-card card-light-green">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/regular-parent-feedback.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Regular Parent Feedback Sessions</h3>
                        </div>
                        <p class="why-card-desc">
                            We believe that parents play a vital role in a child's academic journey. Through scheduled
                            feedback sessions and progress updates, we keep parents informed about attendance,
                            performance, strengths.
                        </p>
                    </div>

                </div>

                <!-- Center Column (Student Cutout Image + Floating Graphics) -->
                <div class="why-choose-col center-col">
                    <div class="student-img-wrapper">
                        <img src="{{asset('user_assets/img/premium-arrow.png')}}" alt="" class="premium-arrow-graphic" aria-hidden="true">
                        <img src="{{asset('user_assets/img/premium-online-tutoring.png')}}" alt="Student smiling with thumbs up"
                            class="student-img">
                    </div>
                </div>

                <!-- Right Column (3 Cards) -->
                <div class="why-choose-col right-col">

                    <!-- Card 4: Expert Academic Guidance -->
                    <div class="why-card card-light-green">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/expert-academic-guidence.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Expert Academic Guidance</h3>
                        </div>
                        <p class="why-card-desc">
                            Learn from experienced educators who bring years of curriculum expertise and a deep
                            understanding of examination requirements. Our tutors use proven teaching methods and
                            strategic exam-focused.
                        </p>
                    </div>

                    <!-- Card 5: Continuous Assessment & Exam Readiness -->
                    <div class="why-card card-light-lavender">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/aplus-white.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Continuous Assessment &amp; Exam Readiness</h3>
                        </div>
                        <p class="why-card-desc">
                            Regular quizzes, topic assessments, revision sessions, and mock examinations help students
                            track their progress and identify areas for improvement. Through consistent practice with
                            past paper.
                        </p>
                    </div>

                    <!-- Card 6: Learn from Anywhere, Anytime -->
                    <div class="why-card card-light-green">
                        <div class="why-card-header">
                            <div class="why-card-icon-box">
                                <img src="{{asset('user_assets/img/global-network-tutors.svg')}}" alt="" class="why-card-icon">
                            </div>
                            <h3 class="why-card-title">Learn from Anywhere, Anytime</h3>
                        </div>
                        <p class="why-card-desc">
                            Quality education should never be limited by location. Our flexible online learning platform
                            enables students to connect with expert tutors from the comfort of their homes, regardless
                            of where they live.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- WHY CHOOSE US SECTION END -->

    <!-- HOW Radicle STUDY HELPS SECTION START -->
    <section class="helps-section" id="how-we-help">
        <div class="helps-container">
            <!-- Top Header & Navigation Slider Buttons -->
            <div class="helps-top-bar">
                <div class="helps-header">
                    <span class="helps-subtitle">HOW DO WE HELP YOUR CHILD SUCCEED?</span>
                    <h2 class="helps-title">How Radicle Study Helps Your Child Get Better Results</h2>
                </div>

                <div class="helps-slider-controls">
                    <button class="slider-btn btn-prev" aria-label="Previous slide" id="helpsPrevBtn">
                        <img src="{{asset('user_assets/img/left-arrow.svg')}}">
                    </button>
                    <button class="slider-btn btn-next" aria-label="Next slide" id="helpsNextBtn">
                        <img src="{{asset('user_assets/img/right-arrow.svg')}}">
                    </button>
                </div>
            </div>

            <!-- Cards Track Wrapper (with horizontal connecting line) -->
            <div class="helps-track-wrapper">
                <div class="helps-connecting-line"></div>

                <div class="helps-cards-row" id="helpsCardsRow">

                    <!-- Card 1 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/customized-learning-planing.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Customized learning plans for every student</h3>
                        <p class="helps-card-desc">
                            Before lessons begin, our tutors assess each student's strengths, learning gaps, and
                            academic goals. The result is a personalized IGCSE or CBSE study plan built around your
                            child (not a generic template) so every session moves them closer to the grade they are
                            aiming for.
                        </p>
                    </div>

                    <!-- Card 2 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/interactive-one-to-one-support.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Interactive one-to-one support in every class</h3>
                        <p class="helps-card-desc">
                            In a private online session, there is no such thing as a silly question. Students ask,
                            clarify, and revisit concepts at their own pace, without the pressure of a crowded
                            classroom. Our tutors actively engage each student, turning passive listening into real
                            understanding.
                        </p>
                    </div>

                    <!-- Card 3 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/aplus.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Concept application and exam question practice</h3>
                        <p class="helps-card-desc">
                            Understanding a concept is only half the battle. We train students to apply what they know
                            to the types of questions that appear in IGCSE and CBSE exams — structured questions,
                            data-response tasks, and real-world problem scenarios. This means there are no surprises on
                            exam day.
                        </p>
                    </div>


                    <!-- Card 4 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/weekly-test.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Topic assessment tests after every chapter</h3>
                        <p class="helps-card-desc">After completing each topic, students take a short assessment to
                            consolidate their learning and identify any gaps before moving on. These regular online
                            tests build retention, reduce last-minute cramming, and give parents a clear picture of
                            where their child stands.</p>
                    </div>

                    <!-- Card 5 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/interactive-classes.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Dedicated chapter revision sessions</h3>
                        <p class="helps-card-desc">Every chapter ends with a focused revision class that revisits key
                            concepts, clears persistent doubts, and works through frequently asked past paper questions.
                            This structured recap ensures nothing slips through the cracks before students progress to
                            the next topic. </p>
                    </div>

                    <!-- Card 6 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/continous-assesment-exam-radiness.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Past paper practice with marking scheme guidance</h3>
                        <p class="helps-card-desc">Regular IGCSE and CBSE past paper practice is built into every
                            learning plan. Students learn how to interpret question demands, structure their answers to
                            match examiner expectations, and earn maximum marks — not just correct answers, but answers
                            written the way examiners reward. </p>
                    </div>

                    <!-- Card 7 -->
                    <div class="helps-card">
                        <div class="helps-icon-box">
                            <img src="{{asset('user_assets/img/success-rate.svg')}}" alt="" class="helps-icon">
                        </div>
                        <h3 class="helps-card-title">Final exam simulation tests</h3>
                        <p class="helps-card-desc">Our timed mock exams replicate the real exam environment as closely
                            as possible — same format, same time pressure, same marking criteria. Students sit the full
                            paper, receive detailed feedback, and go into their actual IGCSE or CBSE exam having already
                            done it once before.</p>
                    </div>


                </div>
            </div>

        </div>
    </section>
    <!-- HOW Radicle STUDY HELPS SECTION END -->

    <!-- SUCCESS STORIES SECTION START -->
    <section class="success-section" id="success-stories">
        <div class="success-container">

            <!-- Section Header & Slider Controls -->
            <div class="success-top-bar">
                <div class="success-header">
                    <span class="success-subtitle">SUCCESS STORIES</span>
                    <h2 class="success-title">Trusted by Students Worldwide</h2>
                    <p class="success-description">
                        Whether your child needs year-long support, focused exam revision, or is aiming for top grades,
                        Radicle Study has a course built for that goal. All courses are delivered online, one-to-one, by
                        subject specialists.
                    </p>
                </div>

                <div class="success-slider-controls">
                    <button class="slider-btn btn-prev" aria-label="Previous slide" id="successPrevBtn">
                        <img src="{{asset('user_assets/img/left-arrow.svg')}}">
                    </button>
                    <button class="slider-btn btn-next" aria-label="Next slide" id="successNextBtn">
                        <img src="{{asset('user_assets/img/right-arrow.svg')}}">
                    </button>
                </div>
            </div>

            <!-- Video Cards Carousel Row -->
            <div class="success-carousel-wrapper">
                <div class="success-cards-row">

                    @if(isset($reviews) && $reviews->isNotEmpty())
                        @foreach ($reviews as $review)
                            <!-- Dynamic Active Video Review Card -->
                            <div class="success-card review-video-card" 
                                 id="card-review-{{ $review->id }}"
                                 data-video-src="{{ asset($review->video_path) }}" 
                                 data-video-title="{{ $review->original_name ?: 'Student Testimonial' }}"
                                 style="cursor: pointer; background: #000;">
                                
                                <video class="success-card-img review-card-video" 
                                       preload="metadata" 
                                       playsinline 
                                       controlslist="nodownload"
                                       src="{{ asset($review->video_path) }}#t=0.001" 
                                       style="object-fit: cover; width: 100%; height: 100%; background: #000; border-radius: inherit; display: block;">
                                    <source src="{{ asset($review->video_path) }}" type="video/mp4">
                                    Your browser does not support HTML5 video playback.
                                </video>

                                <!-- Gradient Overlay -->
                                <div class="video-overlay" style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,0.06) 0%, rgba(0,0,0,0.6) 100%); pointer-events: none; transition: opacity 0.3s ease;"></div>

                                <!-- Centered Circular Play Button -->
                                <button class="play-video-btn" type="button" aria-label="Play testimonial video">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 5V19L19 12L8 5Z" fill="#0B5D36" />
                                    </svg>
                                </button>

                                <!-- Fullscreen / Modal Lightbox Button (Top Right) -->
                                <button class="expand-modal-btn" type="button" aria-label="Expand video" title="Watch full screen modal" style="position: absolute; top: 18px; right: 18px; width: 38px; height: 38px; border-radius: 50%; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.25); color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 6; transition: background 0.2s, transform 0.2s;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <polyline points="9 21 3 21 3 15"></polyline>
                                        <line x1="21" y1="3" x2="14" y2="10"></line>
                                        <line x1="3" y1="21" x2="10" y2="14"></line>
                                    </svg>
                                </button>

                                
                            </div>
                        @endforeach
                    @else
                        @php
                            $defaultCards = [
                                ['img' => 'user_assets/img/trusted-1.jpg', 'title' => 'Student Testimonial 1'],
                                ['img' => 'user_assets/img/trusted-2.jpg', 'title' => 'Student Testimonial 2'],
                                ['img' => 'user_assets/img/trusted-3.jpg', 'title' => 'Student Testimonial 3'],
                                ['img' => 'user_assets/img/trusted-4.jpg', 'title' => 'Student Testimonial 4'],
                                ['img' => 'user_assets/img/trusted-5.jpg', 'title' => 'Student Testimonial 5'],
                            ];
                        @endphp
                        @foreach ($defaultCards as $card)
                            <div class="success-card">
                                <img src="{{ asset($card['img']) }}" alt="{{ $card['title'] }}" class="success-card-img">
                                <button class="play-video-btn" type="button" aria-label="Play testimonial video">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 5V19L19 12L8 5Z" fill="#0B5D36" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>

        </div>
    </section>
    <!-- SUCCESS STORIES SECTION END -->

    <!-- SUCCESS STORIES VIDEO MODAL -->
    <div id="reviewVideoModal" style="display: none; position: fixed; inset: 0; z-index: 999999; background: rgba(0, 0, 0, 0.88); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px; opacity: 0; transition: opacity 0.25s ease;">
        <div class="review-modal-content" style="position: relative; width: 100%; max-width: 880px; background: #121212; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.6); border: 1px solid rgba(255,255,255,0.15); transform: scale(0.92); transition: transform 0.25s ease;">
            <!-- Modal Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #181818; border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #0B5D36;"></span>
                    <h5 id="reviewModalTitle" style="margin: 0; color: #ffffff; font-size: 15px; font-weight: 600; text-transform: capitalize;">Student Success Story</h5>
                </div>
                <button type="button" id="closeReviewModalBtn" aria-label="Close" style="background: rgba(255,255,255,0.12); border: none; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #fff; font-size: 22px; line-height: 1; transition: background 0.2s;">
                    &times;
                </button>
            </div>
            <!-- Video Player Box -->
            <div style="position: relative; width: 100%; background: #000; display: flex; align-items: center; justify-content: center; max-height: 72vh;">
                <video id="reviewModalVideoPlayer" controls playsinline preload="auto" style="width: 100%; max-height: 72vh; background: #000; display: block; outline: none;">
                    <source src="" type="video/mp4">
                    Your browser does not support HTML5 video playback.
                </video>
            </div>
        </div>
    </div>

    <!-- BOOK FREE DEMO CLASS SECTION START -->
    <section class="demo-section" id="contact">
        <div class="demo-top-bg">
            <div class="demo-container">

                <!-- Section Header -->
                <div class="demo-header">
                    <span class="demo-subtitle">YOUR KIDS SUCCESS</span>
                    <h2 class="demo-title">Start Your Child's Success Story — Book a Free Demo Class Now</h2>
                    <p class="demo-description">
                        No commitment. No cost. Just a personalized one-to-one session that shows you exactly how
                        Radicle Study works
                    </p>
                </div>

            </div>
        </div>

        <!-- Overlapping White Demo Form Card -->
        <div class="demo-card-wrapper">
            <div class="demo-card">

                <!-- Left Column Image -->
                <div class="demo-card-img-col">
                    <img src="{{asset('user_assets/img/start-yours-childs.jpg')}}" alt="Student studying online with headphones"
                        class="demo-card-img">
                </div>

                <!-- Right Column Form -->
                <div class="demo-card-form-col">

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

                    <form class="demo-form" action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <!-- Row 1: Student Name -->
                        <div class="form-row full-width">
                            <div class="form-group">
                                <input type="text" id="studentName" name="studentName" class="form-input" placeholder="Student Name"
                                    maxlength="60" value="{{ old('studentName') }}" required>
                            </div>
                        </div>

                        <!-- Row 2: Curriculum & Grade -->
                        <div class="form-row two-col">
                            <div class="form-group select-wrapper">
                                <select id="curriculum" name="curriculum" class="form-input form-select" required>
                                    <option value="" disabled {{ old('curriculum') ? '' : 'selected' }} hidden>Curriculum</option>
                                    @foreach ($curriculums as $curriculum)
                                        <option value="{{ $curriculum->name }}" {{ old('curriculum') == $curriculum->name ? 'selected' : '' }}>{{ $curriculum->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group select-wrapper">
                                <select id="grade" name="grade" class="form-input form-select" required>
                                    <option value="" disabled {{ old('grade') ? '' : 'selected' }} hidden>Grade</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->name }}" {{ old('grade') == $grade->name ? 'selected' : '' }}>{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Row 3: Subjects Needed -->
                        <div class="form-row full-width">
                            <div class="form-group select-wrapper custom-multiselect-wrapper" id="homeSubjectsMultiselectWrapper">
                                <div class="form-input form-select custom-multiselect-toggle d-flex align-items-center justify-content-between" id="homeSubjectsDropdownToggle">
                                    <span class="multiselect-placeholder-text" id="homeSubjectsPlaceholder">Subjects Needed</span>
                                </div>
                                <div class="custom-multiselect-menu" id="homeSubjectsDropdownMenu">
                                    @foreach ($subjects as $subject)
                                        <label class="multiselect-checkbox-item">
                                            <input type="checkbox" name="subjectsNeeded[]" class="home-subject-checkbox-opt" value="{{ $subject->subject_name }}" {{ is_array(old('subjectsNeeded')) && in_array($subject->subject_name, old('subjectsNeeded')) ? 'checked' : (old('subjectsNeeded') == $subject->subject_name ? 'checked' : '') }}>
                                            <span>{{ $subject->subject_name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Row 4: Country & Preferred Timezone -->
                        <div class="form-row two-col">
                            <div class="form-group select-wrapper">
                                <select id="country" name="country" class="form-input form-select" required>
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
                            </div>
                            <div class="form-group select-wrapper">
                                <select id="timezone" name="timezone" class="form-input form-select" required>
                                    <option value="" disabled {{ old('timezone') ? '' : 'selected' }} hidden>Preferred Timezone</option>
                                    <option value="IST (GMT+5:30)" {{ old('timezone') == 'IST (GMT+5:30)' ? 'selected' : '' }}>IST (GMT+5:30)</option>
                                    <option value="GST (GMT+4:00)" {{ old('timezone') == 'GST (GMT+4:00)' ? 'selected' : '' }}>GST (GMT+4:00)</option>
                                    <option value="AST (GMT+3:00)" {{ old('timezone') == 'AST (GMT+3:00)' ? 'selected' : '' }}>AST (GMT+3:00)</option>
                                    <option value="MMT (GMT+5:00)" {{ old('timezone') == 'MMT (GMT+5:00)' ? 'selected' : '' }}>MMT (GMT+5:00)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 5: Whatsapp Number & Parent's Name -->
                        <div class="form-row two-col">
                            <div class="form-group">
                                <input type="tel" id="whatsappNumber" name="whatsappNumber" class="form-input" placeholder="Whatsapp Number (e.g. +91 8276352436)"
                                    maxlength="20" oninput="this.value = this.value.replace(/[^\d+]/g, '').replace(/(?!^)\+/g, '')" value="{{ old('whatsappNumber') }}" required>
                            </div>
                            <div class="form-group">
                                <input type="text" id="parentName" name="parentName" class="form-input" placeholder="Parent's Name"
                                    maxlength="60" value="{{ old('parentName') }}" required>
                            </div>
                        </div>

                        <!-- Submit Action Button -->
                        <div class="form-submit-wrap">
                            <button type="submit" class="btn-submit-demo">
                                <span>Book Free Demo Class</span>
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
    <!-- BOOK FREE DEMO CLASS SECTION END -->

    <!-- FAQ SECTION START -->
    <section class="faq-section" id="faq">
        <!-- Floating Graphic Illustrations -->
        <img src="{{asset('user_assets/img/book.png')}}" alt="" class="faq-decor-book">
        <img src="{{asset('user_assets/img/faq-arrow.png')}}" alt="" class="faq-decor-rocket">

        <div class="faq-container">
            <!-- Section Header -->
            <div class="faq-header">
                <span class="faq-subtitle">FAQ</span>
                <h2 class="faq-title">Frequently Asked Questions</h2>
            </div>

            <!-- Accordion Box -->
            <div class="faq-accordion-box">

                <!-- Item 1 (Active by default) -->
                <div class="faq-item active">
                    <div class="faq-item-header">
                        <h3 class="faq-question">Is Online Tuition Effective For IGCSE And CBSE Students?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Yes. Online Tuition Can Be Highly Effective When It Offers Personalized Attention And
                            Structured Academic Support. At Radicle Study, Students Benefit From One-To-One Learning,
                            Curriculum-Aligned Teaching, Regular Assessments, And Exam-Focused Preparation.
                        </p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">What Syllabi And Subjects Do You Teach?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            We specialize in IGCSE and CBSE curricula across Sciences, Mathematics, Commerce,
                            Humanities, Languages, and Literature. Each course is customized to match the student's
                            specific exam board and learning level.
                        </p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">Are The Classes Conducted One-To-One?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Yes, most of our regular classes are 1-on-1 private live sessions to ensure maximum individual attention, but we provide small group sessions with a maximum of 4 -5 students.
                        </p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">How Are Classes Conducted Online?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Classes are conducted via our high-definition interactive online platform featuring live
                            video, interactive digital whiteboards, screen sharing, and real-time exam practice tools.
                        </p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">How Do I Choose The Right Tutor For My Child?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Our academic team assesses your child's learning goals, strengths, and schedule during the
                            free demo session to pair them with the perfect expert subject specialist.
                        </p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">Can I Change My Tutor If I'm Not Satisfied?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Absolutely. We prioritize your child's learning comfort and satisfaction. If you ever feel
                            the match isn't optimal, we will reassign a new subject specialist right away.
                        </p>
                    </div>
                </div>

                <!-- Item 7 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">How Often Are Assessments Conducted?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            We conduct continuous assessments after each topic, along with monthly performance reviews
                            and structured mock exam sessions to guarantee full exam readiness.
                        </p>
                    </div>
                </div>

                <!-- Item 8 -->
                <div class="faq-item">
                    <div class="faq-item-header">
                        <h3 class="faq-question">Is my payment information secure?</h3>
                        <div class="faq-icon-box">
                            <svg class="faq-chevron" width="14" height="8" viewBox="0 0 14 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1L7 7L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>
                    <div class="faq-item-body">
                        <p class="faq-answer">
                            Yes, all payments are encrypted and processed through standard secure payment gateways,
                            guaranteeing maximum protection and privacy for your transactions.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Country, Timezone & WhatsApp Dial Code Smart Auto-Sync Logic
        const countrySelect = document.getElementById('country');
        const timezoneSelect = document.getElementById('timezone');
        const whatsappInput = document.getElementById('whatsappNumber');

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

        // Custom Multiselect Checkbox Logic for Home Demo Form
        const subjectsWrapper = document.getElementById('homeSubjectsMultiselectWrapper');
        const subjectsToggle = document.getElementById('homeSubjectsDropdownToggle');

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
                subjectsContainer: '#homeSubjectsDropdownMenu',
                placeholder: '#homeSubjectsPlaceholder',
                checkboxName: 'subjectsNeeded[]',
                checkboxClass: 'home-subject-checkbox-opt',
                itemClass: 'multiselect-checkbox-item',
                defaultPlaceholder: 'Subjects Needed',
                gradesUrl: "{{ route('api.cascading.grades') }}",
                subjectsUrl: "{{ route('api.cascading.subjects') }}",
                initialGrade: @json(old('grade', '')),
                initialSubjects: @json(is_array(old('subjectsNeeded')) ? old('subjectsNeeded') : (old('subjectsNeeded') ? [old('subjectsNeeded')] : []))
            });
        }

        // Success Stories Review Video Player Logic (Inline & Modal)
        const reviewModal = document.getElementById('reviewVideoModal');
        const reviewVideoPlayer = document.getElementById('reviewModalVideoPlayer');
        const reviewTitle = document.getElementById('reviewModalTitle');
        const closeReviewBtn = document.getElementById('closeReviewModalBtn');

        function openReviewVideoModal(src, title) {
            if (!reviewModal || !reviewVideoPlayer) return;
            pauseAllInlineVideos();

            if (reviewTitle) {
                reviewTitle.textContent = title || 'Student Success Story';
            }
            reviewVideoPlayer.src = src;
            reviewVideoPlayer.load();
            reviewModal.style.display = 'flex';
            requestAnimationFrame(() => {
                reviewModal.style.opacity = '1';
                const content = reviewModal.querySelector('.review-modal-content');
                if (content) content.style.transform = 'scale(1)';
            });
            const playPromise = reviewVideoPlayer.play();
            if (playPromise !== undefined) {
                playPromise.catch(function (e) {
                    console.log('Video autoplay blocked, user can click play control:', e);
                });
            }
        }

        function closeReviewVideoModal() {
            if (!reviewModal || !reviewVideoPlayer) return;
            reviewModal.style.opacity = '0';
            const content = reviewModal.querySelector('.review-modal-content');
            if (content) content.style.transform = 'scale(0.92)';
            try {
                reviewVideoPlayer.pause();
            } catch (e) {}
            setTimeout(() => {
                reviewModal.style.display = 'none';
                reviewVideoPlayer.src = '';
            }, 250);
        }

        function pauseAllInlineVideos(exceptVideo) {
            document.querySelectorAll('.review-video-card').forEach(function (card) {
                const video = card.querySelector('.review-card-video');
                const playBtn = card.querySelector('.play-video-btn');
                const overlay = card.querySelector('.video-overlay');
                const badge = card.querySelector('.video-badge-info');
                if (video && video !== exceptVideo && !video.paused) {
                    video.pause();
                    video.controls = false;
                    if (playBtn) playBtn.style.opacity = '1';
                    if (overlay) overlay.style.opacity = '1';
                    if (badge) badge.style.opacity = '1';
                }
            });
        }

        document.querySelectorAll('.review-video-card').forEach(function (card) {
            const video = card.querySelector('.review-card-video');
            const playBtn = card.querySelector('.play-video-btn');
            const expandBtn = card.querySelector('.expand-modal-btn');
            const overlay = card.querySelector('.video-overlay');
            const badge = card.querySelector('.video-badge-info');
            const videoSrc = card.getAttribute('data-video-src');
            const videoTitle = card.getAttribute('data-video-title');

            if (!video) return;

            function playInline() {
                pauseAllInlineVideos(video);
                video.controls = true;
                if (playBtn) playBtn.style.opacity = '0';
                if (overlay) overlay.style.opacity = '0';
                if (badge) badge.style.opacity = '0';
                video.play().catch(function (err) {
                    console.log('Inline video play error:', err);
                });
            }

            if (playBtn) {
                playBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    playInline();
                });
            }

            card.addEventListener('click', function (e) {
                if (e.target.closest('.expand-modal-btn')) return;
                if (video.paused) {
                    playInline();
                }
            });

            if (expandBtn) {
                expandBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (videoSrc) {
                        openReviewVideoModal(videoSrc, videoTitle);
                    }
                });
            }

            video.addEventListener('pause', function () {
                if (!video.seeking) {
                    if (playBtn) playBtn.style.opacity = '1';
                    if (overlay) overlay.style.opacity = '1';
                    if (badge) badge.style.opacity = '1';
                }
            });

            video.addEventListener('play', function () {
                video.controls = true;
                if (playBtn) playBtn.style.opacity = '0';
                if (overlay) overlay.style.opacity = '0';
                if (badge) badge.style.opacity = '0';
            });

            video.addEventListener('ended', function () {
                video.controls = false;
                if (playBtn) playBtn.style.opacity = '1';
                if (overlay) overlay.style.opacity = '1';
                if (badge) badge.style.opacity = '1';
            });
        });

        if (closeReviewBtn) {
            closeReviewBtn.addEventListener('click', function (e) {
                e.preventDefault();
                closeReviewVideoModal();
            });
        }

        if (reviewModal) {
            reviewModal.addEventListener('click', function (e) {
                if (e.target === reviewModal) {
                    closeReviewVideoModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && reviewModal && reviewModal.style.display === 'flex') {
                closeReviewVideoModal();
            }
        });
    });
    </script>

@endsection 