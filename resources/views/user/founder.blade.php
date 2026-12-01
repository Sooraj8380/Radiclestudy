@extends('user.layout')
@section('content')


    <main class="founder-main">
        <!-- FOUNDER BANNER SECTION START -->
        <section class="founder-banner-section">
            <div class="founder-banner-wrap">
                <img src="{{asset('user_assets/img/founder-banner.png')}}" alt="Education builds a better tomorrow - Radicle Study" class="founder-banner-img">
            </div>
        </section>
        <!-- FOUNDER BANNER SECTION END -->

        <!-- FOUNDER PROFILE & PHILOSOPHY SECTION START -->
        <section class="founder-profile-section">
            <div class="founder-profile-container">

                <!-- Row 1: Meet the Founder & Founder Photo -->
                <div class="founder-intro-row">
                    <!-- Left Column: Story Content -->
                    <div class="founder-intro-content">
                        <!-- Badge Pill -->
                        <div class="founder-badge-pill">
                            <span>MEET THE FOUNDER</span>
                        </div>

                        <!-- Main Title -->
                        <h1 class="founder-intro-title">
                            Helping Students <span class="founder-highlight-green">Understand</span> Grow &amp;<br>
                            <span class="founder-highlight-green">Succeed</span>
                        </h1>
                        <span class="founder-title-line"></span>

                        <!-- Lead & Story Paragraphs -->
                        <div class="founder-intro-texts">
                            <p class="founder-lead-text">
                                In my 18+ years as an educationalist, I have seen the same story unfold time and again.
                            </p>
                            <p class="founder-body-text">
                                Students often fall behind <strong>not because they are unable to learn</strong>, but because an important concept was never fully understood, a learning gap went unnoticed, or they simply did not have enough space to ask questions and learn at their own pace.
                            </p>
                            <p class="founder-tagline-text">
                                <em><strong>I built Radicle Study to change that.</strong></em>
                            </p>
                        </div>
                    </div>

                    <!-- Right Column: Founder Photo Card -->
                    <div class="founder-intro-img-col">
                        <img src="{{asset('user_assets/img/founder.png')}}" alt="Rugma R - Founder of Radicle Study" class="founder-photo-card">
                    </div>
                </div>

                <!-- Block 2: Learning Begins with Understanding -->
                <div class="founder-block">
                    <div class="founder-block-header">
                        <h2 class="founder-block-title">
                            Learning Begins with <span class="founder-highlight-green">Understanding</span>
                        </h2>
                        <span class="founder-title-line"></span>
                    </div>

                    <div class="founder-block-body">
                        <p>
                            I believe every student can succeed when they receive the <strong>right kind of attention and support</strong>.
                        </p>
                        <p>
                            That is why every Radicle Study session is <strong>one-to-one</strong>. Our focus is not on memorising facts simply to pass an examination, but on developing <strong>genuine conceptual understanding</strong> that stays with the student beyond the classroom and the exam.
                        </p>
                        <p>
                            Every tutor on our team is held to the same standard. They are not only highly experienced subject specialists, but also seasoned educators with an in-depth understanding of the <strong>specific curriculum and syllabus</strong> they teach.
                        </p>
                    </div>
                </div>

                <!-- Block 3: Building Confidence Through Understanding -->
                <div class="founder-block">
                    <div class="founder-block-header">
                        <h2 class="founder-block-title">
                            Building Confidence Through <span class="founder-highlight-green">Understanding</span>
                        </h2>
                        <span class="founder-title-line"></span>
                    </div>

                    <div class="founder-block-body">
                        <p>
                            When a student truly understands a concept, something more than academic knowledge develops — <strong>confidence</strong>. That confidence helps students approach their subjects with greater clarity and face examinations with greater assurance. To date, more than <strong>1,500 students</strong> across <strong>20+ countries</strong> have experienced this approach to learning.
                        </p>
                    </div>
                </div>

                <!-- Block 4: Our Purpose & Signature -->
                <div class="founder-block founder-purpose-block">
                    <div class="founder-block-header">
                        <h2 class="founder-block-title">Our Purpose</h2>
                        <span class="founder-title-line"></span>
                    </div>

                    <div class="founder-purpose-content">
                        <p class="founder-purpose-intro">My goal has always remained the same:</p>

                        <p class="founder-purpose-quote">
                            To help every learner truly understand their subject, build lasting confidence, and achieve the grades they are fully capable of achieving.
                        </p>

                        <!-- Signature Block -->
                        <div class="founder-signature-wrap">
                            <p class="founder-signature-greeting">With warm Regards :</p>
                            <h3 class="founder-signature-name">Rugma. R</h3>
                            <p class="founder-signature-title">Founder, Radicle Study.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- FOUNDER PROFILE & PHILOSOPHY SECTION END -->

        <!-- READY TO START CTA SECTION START -->
        <section class="founder-cta-section">
            <div class="founder-cta-container">
                <div class="founder-cta-card">
                    <!-- Left Books Image: 117189 1 -->
                    <div class="founder-cta-img-wrap">
                        <img src="{{asset('user_assets/img/ready-to-start-igsce.png')}}" alt="Ready to Start Learning Journey" class="founder-cta-books-img"
                            >
                    </div>

                    <!-- Middle Text Content: Frame 2157 -->
                    <div class="founder-cta-content">
                        <h3 class="founder-cta-title">
                            Ready to Start Your <span class="founder-cta-highlight">Learning Journey Today?</span>
                        </h3>
                        <p class="founder-cta-subtitle">
                            Book a free demo class today and experience the Radicle Study difference
                        </p>
                    </div>

                    <!-- Right Action Button: Frame 5 -->
                    <div class="founder-cta-action-wrap">
                        <a href="{{ route('contact') }}#contact" class="founder-btn-cta-demo">BOOK FREE DEMO</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- READY TO START CTA SECTION END -->

    </main>

  
    <!-- SITE FOOTER END -->

    <script>
        // Mobile Menu Toggle Logic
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
    </script>

    

@endsection