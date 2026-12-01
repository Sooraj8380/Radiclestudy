@extends('user.layout')
@section('content')

    <!-- ABOUT HERO BANNER SECTION START -->
    <section class="about-hero-banner">
        <div class="about-banner-container">
            <div class="about-hero-content">

                <!-- Badge Pill -->
                <div class="about-hero-badge">
                    <span class="badge-dot"></span>
                    <span>ABOUT US</span>
                </div>

                <!-- Main Title -->
                <h1 class="about-hero-title">
                    About<br>
                    <span class="highlight-green">Radicle Study</span>
                </h1>

                <!-- Subheading Description -->
                <p class="about-hero-desc">
                    At Radicle Study, we are committed to making quality education accessible to every student. Learn
                    from subject specialists with 10+ years of teaching experience and a proven record of academic
                    excellence.
                </p>

            </div>
        </div>
    </section>
    <!-- ABOUT STORY SECTION START -->
    <section class="about-story-section">
        <div class="about-story-container">
            <div class="about-story-grid">

                <!-- Left Column: Story Image -->
                <div class="story-img-wrap">
                    <img src="{{asset('user_assets/img/our-story.jpg')}}" alt="Empowering Learners Worldwide" class="story-img"
                        onerror="this.src='{{asset('user_assets/img/teacher-board.jpg')}}'">
                </div>

                <!-- Right Column: Story Content -->
                <div class="story-content-wrap">
                    <span class="story-subtitle">OUR STORY</span>

                    <div class="story-title-wrap">
                        <h2 class="story-title">Empowering Learners World Wide</h2>
                        <span class="story-title-line"></span>
                    </div>

                    <p class="story-text">
                        Our experienced tutors provide personalized guidance, engaging online lessons, and learning
                        plans tailored to each student's needs. With flexible scheduling and continuous support, we help
                        students strengthen their understanding, improve their performance, and reach their academic
                        goals with confidence.
                    </p>

                    <p class="story-text">
                        Finding experienced IGCSE and CBSE tutors locally can be difficult due to lack of international
                        curriculum expertise or quality concerns. Radicle Study removes these geographical boundaries,
                        connecting your child with qualified subject specialists directly from home.
                    </p>

                    <!-- Syllabus Tags Section -->
                    <div class="story-syllabus-wrap">
                        <span class="syllabus-subtitle">SYLLABUS WE FOLLOW</span>
                        <div class="syllabus-grid">
                            <a href="{{route('igcse')}}" class="syllabus-pill">IGCSE TUITION</a>
                            <a href="{{route('cbse')}}" class="syllabus-pill">CBSE TUITION</a>
                            <a href="{{route('gcse')}}" class="syllabus-pill">GCSE TUITION</a>
                            <a href="{{route('keralastate')}}" class="syllabus-pill">KERALA STATE SYLLABUS TUITION</a>
                            <a href="{{route('languages')}}" class="syllabus-pill">LANGUAGE TUITION</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ABOUT WHY CHOOSE SECTION START -->
    <section class="about-why-choose-section">
        <div class="about-why-choose-container">

            <!-- Section Header -->
            <div class="why-choose-header">
                <span class="why-choose-badge">WHY CHOOSE RADICLE STUDY</span>
                <div class="why-choose-title-wrap">
                    <h2 class="why-choose-title">Why Radicle Study Is The Better Choice</h2>
                    <span class="why-choose-title-line"></span>
                </div>
                <p class="why-choose-desc">
                    We go beyond traditional learning to provide a complete educational experience that helps students
                    excel
                </p>
            </div>

            <!-- Cards Grid (3 Columns) -->
            <div class="about-why-choose-grid">

                <!-- Card 01: Personalised Learning -->
                <div class="why-choose-card">
                    <span class="card-num-tag">01</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/personalized-learning-white.svg')}}" alt="Personalised Learning Icon"
                            onerror="this.src='{{asset('user_assets/img/interactive-classes.svg')}}'">
                    </div>
                    <h3 class="card-title">Personalised Learning</h3>
                    <p class="card-text">
                        Dedicated individual sessions ensure maximum attention, active participation, and a learning
                        pace tailored perfectly to each student’s needs.
                    </p>
                </div>

                <!-- Card 02: Expert Academic Guidance -->
                <div class="why-choose-card">
                    <span class="card-num-tag">02</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/academic-guidence.svg')}}" alt="Expert Academic Guidance Icon"
                            onerror="this.src='{{asset('user_assets/img/expert-teacher.svg')}}'">
                    </div>
                    <h3 class="card-title">Expert Academic Guidance</h3>
                    <p class="card-text">
                        Learn from experienced educators with structured support and exam-focused strategies aligned
                        with the latest curriculum requirments.
                    </p>
                </div>

                <!-- Card 03: Curriculum-Aligned Teaching -->
                <div class="why-choose-card">
                    <span class="card-num-tag">03</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/curriculam-aligned-teachers.svg')}}" alt="Curriculum-Aligned Teaching Icon"
                            onerror="this.src='{{asset('user_assets/img/curriculm-aligned-teaching.svg')}}'">
                    </div>
                    <h3 class="card-title">Curriculum-Aligned Teaching</h3>
                    <p class="card-text">
                        Lessons are regularly updated to match the latest syllabus changes , examination patterns, and
                        specific learning objectives.
                    </p>
                </div>

                <!-- Card 04: Continuous Assesment & Review -->
                <div class="why-choose-card">
                    <span class="card-num-tag">04</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/aplus-white.svg')}}" alt="Continuous Assesment Icon"
                            onerror="this.src='{{asset('user_assets/img/assessment.svg')}}'">
                    </div>
                    <h3 class="card-title">Continuous Assesment &amp; Review</h3>
                    <p class="card-text">
                        Dedicated individual sessions ensure maximum attention, active participation, and a learning
                        pace tailored perfectly to each student’s needs.
                    </p>
                </div>

                <!-- Card 05: Regular Parent Feedback Session -->
                <div class="why-choose-card">
                    <span class="card-num-tag">05</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/regular-parent-feedback.svg')}}" alt="Parent Feedback Icon"
                            onerror="this.src='{{asset('user_assets/img/regular.svg')}}'">
                    </div>
                    <h3 class="card-title">Regular Parent Feedback Session</h3>
                    <p class="card-text">
                        Scheduled feedback meetings keep parents informed about their child’s academic progress, area
                        for improvement and attendance logs
                    </p>
                </div>

                <!-- Card 06: A Global Network of Tutors -->
                <div class="why-choose-card">
                    <span class="card-num-tag">06</span>
                    <div class="card-icon-circle">
                        <img src="{{asset('user_assets/img/global-network-tutors.svg')}}" alt="Global Network Icon"
                            onerror="this.src='{{asset('user_assets/img/globally.svg')}}'">
                    </div>
                    <h3 class="card-title">A Global Network of Tutors</h3>
                    <p class="card-text">
                        Lessons are regularly updated to match the latest syllabus changes , examination patterns, and
                        specific learning objectives.
                    </p>
                </div>

            </div>

        </div>
    </section>
    <!-- ABOUT WHY CHOOSE SECTION END -->

    <!-- ABOUT TEAM SECTION START -->
    <section class="about-team-section">
        <div class="about-team-container">

            <!-- Section Header -->
            <div class="team-header">
                <span class="team-badge">OUR TEAM</span>
                <div class="team-title-wrap">
                    <h2 class="team-title">Meet The People Behind Radicle Study</h2>
                    <span class="team-title-line"></span>
                </div>
                <p class="team-desc">
                    Specializing in subjects like Math, Physics, Chemistry, Biology, English, Economics, Business,
                    Accounting, History, Geography, Computer Science, French, Malayalam, Sanskrit, Hindi, and more.
                </p>
            </div>

            <!-- Team Grid -->
            <div class="team-grid">

                <!-- Member Card 1: Rugma -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/rugma.jfif')}}" alt="Ms. Rugma Rajan" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-2.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Rugma Rajan</h3>
                        <span class="team-role">CEO & Founder, Radicle Study</span>
                        <span class="team-degree">B.Sc., B.Ed. in Mathematics, Master of Education (M.Ed.)</span>
                        <span class="team-exp">Accomplished Mathematics educator with over 18 years of international
                            IGCSE teaching experience and 2 years of CBSE teaching experience.</span>
                    </div>
                </div>

                <!-- Member Card 2: Saleem -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/saleem.jfif')}}" alt="Mr. Saleem K. M." class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Mr. Saleem K. M.</h3>
                        <span class="team-degree">M.Sc. Physics and Master in Education.</span>
                        <span class="team-exp">7+ year experience in teaching CBSE physics.</span>
                    </div>
                </div>

                <!-- Member Card 3: Deepa -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/deepa.jfif')}}" alt="Ms. Deepa K." class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Deepa K.</h3>
                        <span class="team-degree">M.Sc., B.Ed. in Mathematics</span>
                        <span class="team-exp">20+ years CBSE experience</span>
                    </div>
                </div>

                <!-- Member Card 4: Vivekanand -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/vivekandan.png')}}" alt="Mr. Vivekanand P. R." class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-2.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Mr. Vivekanand P. R.</h3>
                        <span class="team-degree">MSc Bio, Master in Edu.</span>
                        <span class="team-exp">18 yrs of International Experience</span>
                    </div>
                </div>

                <!-- Member Card 5: Sanoop -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/sanoopkumar.jfif')}}" alt="Mr. Sanoopkumar T. S." class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Mr. Sanoopkumar T. S.</h3>
                        <span class="team-degree">B.Sc. Chemistry, MBA</span>
                        <span class="team-exp">(10 + years international experience) IGCSE Chemistry teacher</span>
                    </div>
                </div>

                <!-- Member Card 6: Ramaswami devika -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/ramasami-devika.jfif')}}" alt="Ms. Ramasami Devika Disna Kumari" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Ramasami Devika Disna Kumari 🇱🇰</h3>
                        <span class="team-degree">B.A., M.A. in and B.Ed. in English</span>
                        <span class="team-exp">20+ years experience in teaching IGCSE English and English
                            Literature</span>
                    </div>
                </div>

                <!-- Member Card 7: Hiroshi -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/hiroshi.jfif')}}" alt="Ms. Hiroshi Fernandez" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-2.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Hiroshi Fernandez 🇱🇰</h3>
                        <span class="team-degree">M. A. in Linguistics, PG Diploma in Applied Sociology (University of
                            Colombo), B. A.(University of Peradeniya), EDEXCEL Diploma in Teaching French asa Second
                            Language, DELF (Alliance Francaise), Diploma in Spanish B2 (BCIS Sri Lanka)</span>
                        <span class="team-exp">10+ year experience in teaching French</span>
                    </div>
                </div>

                <!-- Member Card 8: Unniamma -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/unniamma.jfif')}}" alt="Ms. Unniamma" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Unniamma</h3>
                        <span class="team-degree">MA BEd in Malayalam language and Literature</span>
                        <span class="team-exp">27+ years CBSE experience</span>
                    </div>
                </div>

                <!-- Member Card 9: Vijitha -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/vijilatha.jfif')}}" alt="Ms. Vijilatha P.V." class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-2.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Ms. Vijilatha P.V.</h3>
                        <span class="team-degree">MSc computer science</span>
                        <span class="team-exp">10+ years experience in IT and AI teacher</span>
                    </div>
                </div>

                <!-- Member Card 10: balakrishnan -->
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/bala.jpeg')}}" alt="Mr. Bala K. P" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Mr. Bala K. P</h3>
                        <span class="team-degree">M.A. BEd. History</span>
                        <span class="team-exp">( 20+ years international experienced) IGCSE History, Geography and
                            Business teacher</span>
                    </div>
                </div>


                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/armel.jpeg')}}" alt="Mr. Armel" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Armel</h3>
                        <span class="team-degree">Holding a Master 1 in Teachibg French as a Foreign Language from
                            University of Artois ( France) and B.A in Communication (French)<br> Official
                            Examiner/Assessor for Delf/Dalf and TEF Canada.</span>
                        <span class="team-exp">Armel Is a passionate native French Language educator with over 8 years
                            of experience.</span>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/vishnu.jpeg')}}" alt="Mr. Vishnu Prasad" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Vishnu Prasad P.V. </h3>
                        <span class="team-degree">M.A. B.Ed. in Sanskrit Literature</span>
                        <span class="team-exp">10 years of teaching experience in India and abroad.</span>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/shaz.jpeg')}}" alt="Mr. Vishnu Prasad" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Mohammed shaz </h3>
                        <span class="team-degree">BA Economics, BEd and MBA</span>
                        <span class="team-exp">6 years of international experience</span>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-photo-wrap">
                        <img src="{{asset('user_assets/img/ma.jpeg')}}" alt="Supriya" class="team-photo"
                            onerror="this.src='{{asset('user_assets/img/trusted-1.jpg')}}'">
                    </div>
                    <div class="team-info">
                        <h3 class="team-name">Supriya</h3>
                        <span class="team-degree">MA BEd. </span>
                        <span class="team-exp">Teaching since 2000 .<br>Have an experience of teaching over 20 years</span>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- ABOUT UNIQUE CLASSES SECTION START -->
    <section class="about-unique-section">
        <div class="about-unique-container">
            <div class="about-unique-grid">

                <!-- Left Column: Content & Checklist -->
                <div class="unique-content-wrap">
                    <span class="unique-subtitle">WHAT MAKES OUR CLASSES UNIQUE?</span>

                    <div class="unique-title-wrap">
                        <h2 class="unique-title">Designed Differently .Delivering Excellence</h2>
                        <span class="unique-title-line"></span>
                    </div>

                    <div class="unique-checklist">
                        <!-- Item 1 -->
                        <div class="unique-check-item">
                            <div class="check-icon-circle">
                                <svg width="15" height="11" viewBox="0 0 15 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.5 5.5L5.5 9.5L13.5 1.5" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="check-item-text">
                                Careful student diagnosis and suitability plan prior to admission modules.
                            </p>
                        </div>

                        <!-- Item 2 -->
                        <div class="unique-check-item">
                            <div class="check-icon-circle">
                                <svg width="15" height="11" viewBox="0 0 15 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.5 5.5L5.5 9.5L13.5 1.5" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="check-item-text">
                                Customization freedom to choose only the specific chapters you need help with.
                            </p>
                        </div>

                        <!-- Item 3 -->
                        <div class="unique-check-item">
                            <div class="check-icon-circle">
                                <svg width="15" height="11" viewBox="0 0 15 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.5 5.5L5.5 9.5L13.5 1.5" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="check-item-text">
                                Flexible options to request teacher modifications if expectations benchmarks diverge.
                            </p>
                        </div>

                        <!-- Item 4 -->
                        <div class="unique-check-item">
                            <div class="check-icon-circle">
                                <svg width="15" height="11" viewBox="0 0 15 11" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.5 5.5L5.5 9.5L13.5 1.5" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="check-item-text">
                                Dedicated chapter revisions using frequently asked past paper questions matrices.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Image -->
                <div class="unique-img-wrap">
                    <img src="{{asset('user_assets/img/howradiclestudyhelps.png')}}" alt="What Makes Our Classes Unique" class="unique-img"
                        onerror="this.src='{{asset('user_assets/img/teacher-board.jpg')}}'">
                </div>

            </div>
        </div>
    </section>
    <!-- ABOUT UNIQUE CLASSES SECTION END -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card">
                <!-- Left Books Image: 117189 1 -->
                <div class="cta-img-wrap">
                    <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="Study Materials" class="cta-books-img"
                        onerror="this.src='{{asset('user_assets/img/faq-book.png')}}'">
                </div>

                <!-- Middle Text Content: Frame 2157 -->
                <div class="cta-content">
                    <h3 class="cta-title">
                        Ready to Start Your <span class="highlight-green">Learning Journey Today?</span>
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

    <!-- Team Cards Truncation & Expand Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const teamCards = document.querySelectorAll('.team-card');
            teamCards.forEach(card => {
                const info = card.querySelector('.team-info');
                if (!info) return;

                const degree = card.querySelector('.team-degree');
                const exp = card.querySelector('.team-exp');

                const degreeOverflows = degree && (degree.scrollHeight > 36);
                const expOverflows = exp && (exp.scrollHeight > 34);

                if (degreeOverflows || expOverflows) {
                    const btn = document.createElement('span');
                    btn.className = 'read-more-btn';
                    btn.textContent = '...';
                    btn.setAttribute('aria-label', 'Toggle full details');
                    info.appendChild(btn);

                    card.addEventListener('click', function () {
                        card.classList.toggle('expanded');
                        if (card.classList.contains('expanded')) {
                            btn.textContent = ' Show less';
                        } else {
                            btn.textContent = '...';
                        }
                    });
                }
            });
        });
    </script>

   
@endsection