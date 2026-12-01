@extends('user.layout')
@section('content')


    <!-- GALLERY HERO BANNER SECTION START -->
    <section class="gallery-hero-banner">
        <div class="gallery-banner-container">
            <div class="gallery-hero-content">

                <!-- Badge Pill -->
                <div class="gallery-hero-badge">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19 3H5C3.89543 3 3 3.89543 3 5V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3Z"
                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M8.5 10C9.32843 10 10 9.32843 10 8.5C10 7.67157 9.32843 7 8.5 7C7.67157 7 7 7.67157 7 8.5C7 9.32843 7.67157 10 8.5 10Z"
                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M21 15L16 10L5 21" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span>GALLERY</span>
                </div>

                <!-- Main Title -->
                <h1 class="gallery-hero-title">
                    Moments that<br>
                    Inspire <span class="highlight-green">Success</span>
                </h1>

                <!-- Subheading Description -->
                <p class="gallery-hero-desc">
                    Explore moments that capture curiosity, collaboration and achievement in every step of the Radicle
                    Journey
                </p>

                <!-- Action Buttons Row -->
                <div class="gallery-hero-actions">
                    <a href="{{ route('contact') }}#contact" class="btn-gallery-demo">BOOK FREE DEMO</a>
                    <a href="tel:+919946212346" class="btn-gallery-call">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22 16.92V19.92C22.0011 20.1986 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2137 21.3521 21.4019C21.1468 21.5902 20.9046 21.7336 20.6407 21.8228C20.3769 21.912 20.0974 21.9452 19.82 21.92C16.7428 21.5857 13.787 20.5342 11.19 18.85C8.77382 17.3148 6.72533 15.2663 5.19 12.85C3.49997 10.2412 2.44824 7.27103 2.12 4.18C2.0945 3.90356 2.12741 3.6248 2.21649 3.36171C2.30558 3.09862 2.4489 2.85686 2.63683 2.65217C2.82476 2.44748 3.05322 2.28424 3.30727 2.17262C3.56132 2.061 3.8354 2.00346 4.11 2H7.11C7.5953 1.99524 8.06579 2.1671 8.43376 2.48363C8.80173 2.80016 9.04207 3.23954 9.11 3.72C9.23662 4.68007 9.47144 5.62273 9.81 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.6509C9.81415 8.02488 9.62886 8.36812 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9586 21.2094 15.2032 21.5265 15.5764C21.8437 15.9496 22.0122 16.4233 22 16.92Z"
                                stroke="#0B5D36" stroke-width="1.5" />
                        </svg>
                        <span>Call Now</span>
                    </a>
                </div>

            </div>
        </div>
    </section>
    <!-- GALLERY MEDIA TABBED SECTION START -->
    <section class="gallery-media-section">
        <div class="gallery-media-container">

            <!-- Pill Tab Switcher -->
            <div class="gallery-tab-wrapper">
                <div class="gallery-tab-switch">
                    <button class="gallery-tab-btn active" data-tab="photos">Photos</button>
                    <button class="gallery-tab-btn" data-tab="videos">Videos</button>
                </div>
            </div>

            <!-- PHOTOS PANEL (Active by Default) -->
            <div class="gallery-panel active" id="gallery-photos">
                <div class="photos-grid">
                    @forelse ($photos as $photo)
                        <!-- Photo Card -->
                        <div class="photo-card">
                            <div class="photo-img-wrap">
                                <img src="{{ asset($photo->file_path) }}" alt="{{ $photo->content }}" class="photo-img"
                                    onerror="this.src='{{ asset('user_assets/img/teacher-board.jpg') }}'">
                            </div>
                            <p class="photo-caption">{{ $photo->content }}</p>
                        </div>
                    @empty
                        <div class="no-gallery-data" style="grid-column: 1 / -1; text-align: center; padding: 50px 20px;">
                            <p style="color: #666666; font-size: 16px; margin: 0;">No photos available at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- VIDEOS PANEL (Hidden by Default) -->
            <div class="gallery-panel" id="gallery-videos">
                <div class="videos-grid">
                    @forelse ($videos as $video)
                        <!-- Video Card -->
                        <div class="video-card">
                            <div class="video-thumbnail-wrap">
                                <video controls class="video-thumb" preload="metadata">
                                    <source src="{{ asset($video->file_path) }}">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="video-card-footer">
                                <p class="video-caption">{{ $video->content }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="no-gallery-data" style="grid-column: 1 / -1; text-align: center; padding: 50px 20px;">
                            <p style="color: #ffffff; font-size: 16px; margin: 0;">No videos available at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
    <!-- GALLERY MEDIA TABBED SECTION END -->

    <!-- IGCSE CTA BANNER SECTION START -->
    <section class="igcse-cta-banner-section">
        <div class="igcse-cta-banner-container">
            <div class="igcse-cta-card contact-cta-card">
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

        // Tab switching logic for Gallery Photos / Videos
        const galleryTabBtns = document.querySelectorAll('.gallery-tab-btn');
        galleryTabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetTab = btn.getAttribute('data-tab');
                galleryTabBtns.forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.gallery-panel').forEach(panel => panel.classList.remove('active'));

                btn.classList.add('active');
                const targetPanel = document.getElementById(`gallery-${targetTab}`);
                if (targetPanel) {
                    targetPanel.classList.add('active');
                }
            });
        });
    </script>
   
@endsection