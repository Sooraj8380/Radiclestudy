@extends('user.layout')
@section('content')
    <!-- LANGUAGE HERO BANNER SECTION START -->
    <section class="igcse-hero-banner language-hero-banner">
        <div class="igcse-hero-container">
            <div class="igcse-hero-main-row">

                <!-- Left Column: Content -->
                <div class="igcse-hero-content">

                    <!-- Badge Pill: Frame 6 -->
                    <div class="igcse-hero-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                            style="margin-right: 6px;">
                            <path
                                d="M16 11C17.66 11 18.99 9.66 18.99 8C18.99 6.34 17.66 5 16 5C14.34 5 13 6.34 13 8C13 9.66 14.34 11 16 11ZM8 11C9.66 11 10.99 9.66 10.99 8C10.99 6.34 9.66 5 8 5C6.34 5 5 6.34 5 8C5 9.66 6.34 11 8 11ZM8 13C5.67 13 1 14.17 1 16.5V19H15V16.5C15 14.17 10.33 13 8 13ZM16 13C15.71 13 15.38 13.02 15.03 13.05C16.19 13.89 17 15.02 17 16.5V19H23V16.5C23 14.17 18.33 13 16 13Z"
                                fill="#0B5D36" />
                        </svg>
                        <span>LANGUAGE ONLINE TUTORING</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="igcse-hero-title">
                        Learn <span class="highlight-green">Language.</span><br>
                        Speak the World.
                    </h1>

                    <!-- Subtitle Description -->
                    <p class="igcse-hero-desc">
                        Expert tutors, engaging lessons and personalised learning to help you speak, understand &amp;
                        love French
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
                            <span>Native Language Tutor</span>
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
                            <span>Interactive Learning</span>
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
                            <span>Language Exam Preperation</span>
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

                <!-- Right Column: Visual Image -->
                <div class="igcse-hero-visual">
                    <div class="igcse-img-wrapper">
                        <img src="{{asset('user_assets/img/language-banner.png')}}" alt="Language Online Tutoring" class="igcse-banner-img">
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- IGCSE HERO BANNER SECTION END -->
    <!-- Bottom Floating Stats Card: Frame 2143 (Language Version) -->
    <section class="card-sec">
        <div class="container">
            <div class="igcse-stats-card language-stats-card">

                <!-- Col 1: CEFR Standards -->
                <div class="lang-stat-col">
                    <img src="{{asset('user_assets/img/cefr.png')}}" alt="CEFR Logo" class="lang-stat-img">
                    <div class="lang-stat-text-box">
                        <span class="lang-stat-label">Aligned with</span>
                        <span class="lang-stat-title">CEFR Standards</span>
                    </div>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 2: Structured Curriculum A1 to C2 Level -->
                <div class="lang-stat-col">
                    <div class="lang-fr-badge">FR</div>
                    <div class="lang-stat-text-box">
                        <span class="lang-stat-label">Structured Curriculum</span>
                        <span class="lang-stat-title">A1 to C2 Level</span>
                    </div>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 3: Experienced & Certified French Tutors -->
                <div class="lang-stat-col">
                    <div class="stat-avatars-wrap">
                        <img src="{{asset('user_assets/img/review-avatar.svg')}}" alt="French Tutors" class="lang-avatar-img">
                    </div>
                    <div class="lang-stat-text-box">
                        <span class="lang-stat-label">Experienced &amp; Certified</span>
                        <span class="lang-stat-title">French Tutors</span>
                    </div>
                </div>

                <div class="stat-divider"></div>

                <!-- Col 4: Flexible Classes 1-on-1 or Group Learning -->
                <div class="lang-stat-col">
                    <img src="{{asset('user_assets/img/progress.svg')}}" alt="Flexible Classes" class="lang-stat-icon-img">
                    <div class="lang-stat-text-box">
                        <span class="lang-stat-label">Flexible Classes</span>
                        <span class="lang-stat-title">1-on-1 or Group Learning</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ONLINE TUITION COURSES FOR LANGUAGE STUDENTS SECTION START -->
    <section class="language-courses-section">
        <div class="language-courses-container">

            <!-- Section Header -->
            <div class="language-courses-header">
                <h2 class="language-courses-title">
                    Online Tuition Courses for <span class="highlight-green">Language</span> students
                </h2>
                <p class="language-courses-subtitle">
                    Whether your child needs year-long support, focused exam revision, or is aiming for top grades,
                    Radicle Study has a course built for that goal. All courses are delivered online, one-to-one, by
                    subject specialists.
                </p>
            </div>

            <!-- 5 Language Tabs -->
            <div class="language-tabs-wrap">
                <button class="lang-tab-btn active" data-lang="french">French</button>
                <button class="lang-tab-btn" data-lang="sanskrit">Sanskrit</button>
                <button class="lang-tab-btn" data-lang="malayalam">Malayalam</button>
                <button class="lang-tab-btn" data-lang="hindi">Hindi</button>
                <button class="lang-tab-btn" data-lang="dhivehi">Dhivehi</button>
            </div>

            <!-- TAB PANELS CONTAINER -->
            <div class="language-panels-wrap">

                <!-- PANEL 1: FRENCH -->
                <div class="lang-panel active" id="panel-french">
                    <div class="lang-panel-inner">
                        <!-- Left Image -->
                        <div class="lang-panel-img-wrap">
                            <img src="{{asset('user_assets/img/french.png')}}" alt="French Tutoring" class="lang-panel-img">
                        </div>

                        <!-- Right Content -->
                        <div class="lang-panel-content">
                            <div class="lang-badge-pill">From IGCSE Success to International French Proficiency</div>
                            <h3 class="lang-panel-title">Master French with Confidence</h3>
                            <p class="lang-panel-desc">
                                At Radicle Study, we offer structured, expert-led French language programmes designed to
                                help learners build strong communication skills, achieve outstanding examination
                                results, and progress confidently from beginner to advanced levels. Our IGCSE O Level
                                French programme is designed to develop the essential skills required for examination
                                success, while our internationally recognised DELF and DALF preparation programmes
                                support learners throughout their French-language journey.
                            </p>

                            <!-- Green Box Program Box -->
                            <div class="lang-program-box">
                                <span class="lang-program-box-title">Our French Programes</span>
                                <div class="lang-program-list">
                                    <div class="lang-program-item">
                                        <div class="lang-program-header">
                                            <img src="{{asset('user_assets/img/ca.png')}}">
                                            <span class="program-name">IGCSE O Level French</span>
                                        </div>
                                        <p class="program-desc">Comprehensive examination-focused preparation covering
                                            listening, speaking, reading and writing skills, with targeted practice to
                                            help students achieve their best results.</p>
                                    </div>

                                    <div class="lang-program-item">
                                        <div class="lang-program-header">
                                            <img src="{{asset('user_assets/img/ca.png')}}">
                                            <span class="program-name">DELF A1 – B2</span>
                                        </div>
                                        <p class="program-desc">Progressive French language training from A1 Beginner to
                                            B2 Upper-Intermediate, preparing learners for the DELF examinations while
                                            developing practical communication skills for real-world situations.</p>
                                    </div>

                                    <div class="lang-program-item">
                                        <div class="lang-program-header">
                                            <img src="{{asset('user_assets/img/ca.png')}}">
                                            <span class="program-name">DALF C1 – C2</span>
                                        </div>
                                        <p class="program-desc">Advanced French training for learners aiming for C1 and
                                            C2 proficiency, with focused preparation for the DALF examinations and the
                                            development of academic, professional and communication skills.</p>
                                    </div>
                                </div>
                            </div>

                            <p class="lang-panel-footer-desc">
                                Whether you are preparing for your IGCSE examination, starting French as a beginner, or
                                working towards advanced international certification, Radicle Study provides a
                                structured pathway for every stage of your French-learning journey.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PANEL 2: SANSKRIT -->
                <div class="lang-panel" id="panel-sanskrit">
                    <div class="lang-panel-inner">
                        <!-- Left Image -->
                        <div class="lang-panel-img-wrap">
                            <img src="{{asset('user_assets/img/sanskrit.png')}}" alt="Sanskrit Classes" class="lang-panel-img">
                        </div>

                        <!-- Right Content -->
                        <div class="lang-panel-content">
                            <div class="lang-badge-pill">Explore the Beauty of Sanskrit</div>
                            <h3 class="lang-panel-title">Sanskrit Classes For All</h3>
                            <div class="lang-subtitle-row">Build your foundation • Improve grammar • Master the language
                            </div>

                            <!-- Green Box Program Box -->
                            <div class="lang-program-box">
                                <span class="lang-program-box-title">Our Sanskrit Programes</span>
                                <ul class="lang-bullet-list">
                                    <li>
                                        <strong class="bullet-tag">BEGINNER LEVEL</strong>
                                        <span class="bullet-text">For beginners starting Sanskrit. Alphabet,
                                            Pronunciation, Simple sentences, Basic grammar and simple
                                            conversations</span>
                                    </li>
                                    <li>
                                        <strong class="bullet-tag">ADVANCED LEVEL</strong>
                                        <span class="bullet-text">For deeper learning. Grammar, Sandhi &amp; Samasa,
                                            Vibhakti &amp; verbs Translation, Text reading &amp; interpretation..</span>
                                    </li>
                                </ul>
                            </div>

                            <p class="lang-panel-footer-desc">
                                Our Sanskrit classes combine clear explanations, regular practice, and progressive
                                learning to make the language easier to understand and apply. From mastering the basics
                                to exploring advanced texts, every lesson is designed to help learners progress at their
                                own pace and develop a lasting connection with the language. Discover the beauty and
                                depth of Sanskrit through structured classes designed for learners of every age and
                                ability. Whether you are completely new to the language or looking to strengthen your
                                existing knowledge, our lessons focus on building a strong foundation in reading,
                                writing, pronunciation, grammar, and communication.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PANEL 3: MALAYALAM -->
                <div class="lang-panel" id="panel-malayalam">
                    <div class="lang-panel-inner">
                        <!-- Left Image -->
                        <div class="lang-panel-img-wrap">
                            <img src="{{asset('user_assets/img/malayalam.png')}}" alt="Malayalam Classes" class="lang-panel-img">
                        </div>

                        <!-- Right Content -->
                        <div class="lang-panel-content">
                            <div class="lang-badge-pill">Build Your Foundation in Malayalam</div>
                            <h3 class="lang-panel-title">Malayalam Classes For All</h3>
                            <div class="lang-subtitle-row">Build strong foundations • Improve grammar • Master Malayalam
                            </div>

                            <!-- Green Box Program Box -->
                            <div class="lang-program-box">
                                <span class="lang-program-box-title">For students aiming for academic excellence</span>
                                <ul class="lang-green-dots-list">
                                    <li><span class="green-dot"></span> IGCSE / CBSE / Kerala State Board syllabus
                                        coverage</li>
                                    <li><span class="green-dot"></span> Advanced grammar &amp; writing skills</li>
                                    <li><span class="green-dot"></span> Literature &amp; text interpretation</li>
                                    <li><span class="green-dot"></span> Question paper &amp; exam pattern practice</li>
                                    <li><span class="green-dot"></span> Revision, assessments &amp; exam preparation
                                    </li>
                                </ul>
                            </div>

                            <p class="lang-panel-footer-desc">
                                Our online Malayalam classes are designed for students following the IGCSE, CBSE, and
                                Kerala State Board syllabi, helping students develop strong reading, writing, grammar,
                                vocabulary, and communication skills through structured and personalised learning.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PANEL 4: HINDI -->
                <div class="lang-panel" id="panel-hindi">
                    <div class="lang-panel-inner">
                        <!-- Left Image -->
                        <div class="lang-panel-img-wrap">
                            <img src="{{asset('user_assets/img/hindi.png')}}" alt="Hindi Classes" class="lang-panel-img">
                        </div>

                        <!-- Right Content -->
                        <div class="lang-panel-content">
                            <div class="lang-badge-pill">Learn Hindi with Confidence</div>
                            <h3 class="lang-panel-title">Hindi Classes For All</h3>
                            <div class="lang-subtitle-row">Build strong foundations • Improve grammar • Develop
                                confident communication</div>

                            <!-- Green Box Program Box -->
                            <div class="lang-program-box">
                                <span class="lang-program-box-title">For students aiming for academic excellence</span>
                                <ul class="lang-green-dots-list">
                                    <li><span class="green-dot"></span> IGCSE / CBSE / Kerala State Board syllabus
                                        coverage</li>
                                    <li><span class="green-dot"></span> Advanced grammar &amp; writing skills</li>
                                    <li><span class="green-dot"></span> Literature &amp; text interpretation</li>
                                    <li><span class="green-dot"></span> Question paper &amp; exam pattern practice</li>
                                    <li><span class="green-dot"></span> Revision, assessments &amp; exam preparation
                                    </li>
                                </ul>
                            </div>

                            <p class="lang-panel-footer-desc">
                                Our online Hindi classes are designed for students following the IGCSE, CBSE, and Kerala
                                State Board syllabi, with structured lessons that strengthen reading, writing, grammar,
                                vocabulary, and communication skills. Learn at your level with personalised guidance and
                                exam-focused preparation.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PANEL 5: DHIVEHI -->
                <div class="lang-panel" id="panel-dhivehi">
                    <div class="lang-panel-inner">
                        <!-- Left Image -->
                        <div class="lang-panel-img-wrap">
                            <img src="{{asset('user_assets/img/divehi.png')}}" alt="Dhivehi Classes" class="lang-panel-img">
                        </div>

                        <!-- Right Content -->
                        <div class="lang-panel-content">
                            <div class="lang-badge-pill">Discover the Beauty of the Dhivehi Language</div>
                            <h3 class="lang-panel-title">Dhivehi Classes For All</h3>
                            <div class="lang-subtitle-row">Build strong foundations • Improve language skills • Excel in
                                IGCSE</div>

                            <!-- Green Box Program Box -->
                            <div class="lang-program-box">
                                <span class="lang-program-box-title">For students aiming for academic excellence</span>
                                <ul class="lang-green-dots-list">
                                    <li><span class="green-dot"></span> Complete IGCSE syllabus coverage</li>
                                    <li><span class="green-dot"></span> Advanced grammar &amp; writing skills</li>
                                    <li><span class="green-dot"></span> Text analysis &amp; interpretation</li>
                                    <li><span class="green-dot"></span> IGCSE question paper &amp; exam pattern practice
                                    </li>
                                    <li><span class="green-dot"></span> Revision, assessments &amp; exam preparation
                                    </li>
                                </ul>
                            </div>

                            <p class="lang-panel-footer-desc">
                                Our online Dhivehi classes are designed for students following the IGCSE syllabus, with
                                structured lessons that develop reading, writing, grammar, vocabulary, and communication
                                skills. Personalised guidance helps students strengthen their language abilities and
                                prepare confidently for IGCSE assessments.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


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
                                <img src="{{asset('user_assets/img/interactive-classes.svg')}}" alt="Interactive Classes"
                                    class="approach-feature-icon ">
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
                    </div>
                </div>

                <!-- Right Action Button: Frame 5 -->
                <div class="approach-action-wrap">
                    <a href="#" class="btn-schedule-demo">
                        Schedule Free Demo
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="#0B5D36" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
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
                    <h2 class="approach-title">Personalised Learning - <em>1-on-1 Focus</em></h2>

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
                    </div>
                </div>

                <!-- Right Action Button: Frame 5 -->
                <div class="approach-action-wrap">
                    <a href="#" class="btn-schedule-demo">
                        Schedule Free Demo
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 1L21 7M21 7L15 13M21 7H1" stroke="#0B5D36" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- WHY CHOOSE RADICLE STUDY SECTION START -->
    <section class="igcse-why-choose-section">
        <div class="igcse-why-choose-container">

            <!-- Left Content Area -->
            <div class="why-choose-left">
                <!-- Section Header with Underline under 'Radicle Study?' -->
                <div class="why-choose-header-wrap">
                    <h2 class="why-choose-title">
                        Why Learn Language with<br>
                        <span class="why-choose-title-underline">Radicle Study?</span>
                    </h2>
                </div>

                <!-- 5 Feature Badges Row -->
                <div class="why-choose-features-row">
                    <!-- Item 1 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/only-4-5-students.svg')}}" alt="Native & Certified French Tutors"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Native &amp; Certified<br>French Tutors</span>
                    </div>

                    <!-- Item 2 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/personalized-attention.svg')}}" alt="Conversation Focused"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Conversation<br>Focused</span>
                    </div>

                    <!-- Item 3 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/certified-teacher.svg')}}" alt="Cultural Immersion" class="why-feature-icon">
                        </div>
                        <span class="why-feature-text">Cultural<br>Immersion</span>
                    </div>

                    <!-- Item 4 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/assessment.svg')}}" alt="Flexible Scheduling" class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Flexible<br>Scheduling</span>
                    </div>

                    <!-- Item 5 -->
                    <div class="why-feature-item">
                        <div class="why-icon-circle">
                            <img src="{{asset('user_assets/img/progress.svg')}}" alt="Regular Progress Tracking"
                                class="why-feature-icon icon-full">
                        </div>
                        <span class="why-feature-text">Regular Progress<br>Tracking</span>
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
                            <img src="{{asset('user_assets/img/regular.svg')}}" alt="French Learners" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">800+</div>
                            <div class="why-stat-label">French Learners</div>
                        </div>
                    </div>

                    <!-- Stat 2: Top-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/weekly-test.svg')}}" alt="Success rate" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">95%</div>
                            <div class="why-stat-label">Success rate</div>
                        </div>
                    </div>

                    <!-- Stat 3: Bottom-Left -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/expert-teacher.svg')}}" alt="All Levels Covered" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">A1–C2</div>
                            <div class="why-stat-label">All Levels Covered</div>
                        </div>
                    </div>

                    <!-- Stat 4: Bottom-Right -->
                    <div class="why-stat-box">
                        <div class="why-stat-icon-circle">
                            <img src="{{asset('user_assets/img/years-experience.svg')}}" alt="Years of Excellence" class="why-stat-icon">
                        </div>
                        <div class="why-stat-info">
                            <div class="why-stat-number">5 +</div>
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
                <h2 class="board-success-title">Helping students achieve<br>in Language Exams</h2>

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
                <img src="{{asset('user_assets/img/graduate-boy.png')}}" alt="Language Graduate Student" class="graduate-img">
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
                            <img src="{{asset('user_assets/img/progress.svg')}}" alt="Exam Success Rate" class="board-stat-icon">
                        </div>
                        <div class="board-stat-content">
                            <div class="board-stat-num">98%</div>
                            <div class="board-stat-desc">Exam Success Rate</div>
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


    <!-- LANGUAGE SUCCESS JOURNEY CTA BANNER SECTION START -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card">
                <!-- Left Books Image: 117189 1 -->
                <div class="cta-img-wrap">
                    <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="Language Study Materials" class="cta-books-img"
                        onerror="this.src='{{asset('user_assets/img/faq-book.png')}}'">
                </div>

                <!-- Middle Text Content: Frame 2157 -->
                <div class="cta-content">
                    <h3 class="cta-title">
                        Ready to Start Your <span class="highlight-green">Language</span> Success Journey?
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

        // Tab switching logic for Language Courses
        const langTabs = document.querySelectorAll('.lang-tab-btn');
        const langPanels = document.querySelectorAll('.lang-panel');

        langTabs.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetLang = btn.getAttribute('data-lang');
                langTabs.forEach(t => t.classList.remove('active'));
                langPanels.forEach(p => p.classList.remove('active'));

                btn.classList.add('active');
                const targetPanel = document.getElementById(`panel-${targetLang}`);
                if (targetPanel) {
                    targetPanel.classList.add('active');
                }
            });
        });
    </script>

@endsection