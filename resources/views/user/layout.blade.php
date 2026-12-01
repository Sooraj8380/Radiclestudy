<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radicle Study - Online Tutoring</title>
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
</head>

<body>

    <!-- HEADER START -->
    <header class="site-header">
        <div class="header-container">
            <!-- Logo Section -->
            <a href="{{route('index')}}" class="header-logo">
                <img src="{{ asset('user_assets/img/logo.png') }}" alt="Radicle Study Logo" class="logo-img">
            </a>

            <!-- Mobile Menu Toggle Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu">
                <svg class="hamburger-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 12H21M3 6H21M3 18H21" stroke="#344054" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
                <svg class="close-icon" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 6L6 18M6 6L18 18" stroke="#344054" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Backdrop Overlay -->
            <div class="nav-overlay" id="navOverlay"></div>

            <!-- Navigation Links -->
            <nav class="header-nav" id="headerNav">
                <ul class="nav-list">
                    <li class="nav-item active">
                        <a href="{{route('index')}}" class="nav-link">
                            HOME
                            <span class="active-line"></span>
                        </a>
                    </li>
                   <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            ABOUT 
                            <svg class="dropdown-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="#344054" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{route('about')}}">About Company</a></li>
                            <li><a href="{{route('founder')}}">About Founder</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            COURSES
                            <svg class="dropdown-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1.5L6 6.5L11 1.5" stroke="#344054" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{route('igcse')}}">Cambridge IGCSE</a></li>
                            <li><a href="{{route('gcse')}}">Edexcel GCSE</a></li>
                            <li><a href="{{route('cbse')}}">CBSE </a></li>
                            <li><a href="{{route('keralastate')}}">Kerala State Board</a></li>
                            <li><a href="{{route('languages')}}">Languages</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('gallery')}}" class="nav-link">GALLERY</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('contact')}}" class="nav-link">CONTACT US</a>
                    </li>
                </ul>

                <!-- Mobile Action Button -->
                <div class="mobile-action-btn-wrap">
                    <a href="{{ route('contact') }}#contact" class="btn-book-demo">BOOK FREE DEMO</a>
                </div>
            </nav>

            <!-- Desktop Action Button -->
            <div class="header-action">
                <a href="{{ route('contact') }}#contact" class="btn-book-demo">BOOK FREE DEMO</a>
            </div>
        </div>
    </header>
    <!-- HEADER END -->

    @yield('content')

    <!-- SITE FOOTER START -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">

                <!-- Col 1: Logo & Branding -->
                <div class="footer-col footer-col-logo">
                    <a href="#home" class="footer-logo-link">
                        <img src="{{asset('user_assets/img/footer-logo.png')}}" alt="Radicle Study Logo"
                            class="footer-logo-img">
                    </a>
                    <h6 style="text-align: center; color: #E4E4E4;">(A unit of RVGLOBAL ACADEMY PRIVATE LIMITED)<br>
CIN – U85499KL2026PTC103926</h6>
                </div>
                <!-- Col 2: Curriculum Tracks -->
                <div class="footer-col">
                    <h3 class="footer-col-title">Curriculum Tracks</h3>
                    <ul class="footer-links-list">
                        <li><a href="{{route('igcse')}}">Cambridge IGCSE</a></li>
                        <li><a href="{{route('cbse')}}">CBSE Excellence</a></li>
                        <li><a href="{{route('keralastate')}}">Kerala State Board</a></li>
                        <li><a href="{{route('languages')}}">Languages</a></li>
                        <li><a href="{{route('gcse')}}">GCSE</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact Us -->
                <div class="footer-col footer-col-contact">
                    <h3 class="footer-col-title">Contact Us</h3>
                    <ul class="footer-contact-list">
                        <li class="contact-item">
                            <svg class="contact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22 16.92V19.92C22.0011 20.1986 21.9441 20.4742 21.8325 20.7294C21.7209 20.9846 21.5573 21.2137 21.3521 21.4019C21.1468 21.5902 20.9046 21.7336 20.6407 21.8228C20.3769 21.912 20.0974 21.9452 19.82 21.92C16.7428 21.5857 13.787 20.5342 11.19 18.85C8.77382 17.3148 6.72533 15.2663 5.19 12.85C3.49997 10.2412 2.44824 7.27103 2.12 4.18C2.0945 3.90356 2.12741 3.6248 2.21649 3.36171C2.30558 3.09862 2.4489 2.85686 2.63683 2.65217C2.82476 2.44748 3.05322 2.28424 3.30727 2.17262C3.56132 2.061 3.8354 2.00346 4.11 2H7.11C7.5953 1.99524 8.06579 2.1671 8.43376 2.48363C8.80173 2.80016 9.04207 3.23954 9.11 3.72C9.23662 4.68007 9.47144 5.62273 9.81 6.53C9.94454 6.88792 9.97366 7.27691 9.8939 7.6509C9.81415 8.02488 9.62886 8.36812 9.36 8.64L8.09 9.91C9.51355 12.4135 11.5865 14.4865 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9586 21.2094 15.2032 21.5265 15.5764C21.8437 15.9496 22.0122 16.4233 22 16.92Z"
                                    fill="white" />
                            </svg>
                            <a href="tel:+919946212346">+91 9946212346</a>
                        </li>
                        <li class="contact-item">
                            <svg class="contact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M22 6L12 13L2 6" stroke="white" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <a href="mailto:info@radiclestudy.com">info@radiclestudy.com</a>
                        </li>
                        <li class="contact-item address-item">
                            <svg class="contact-icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z"
                                    fill="white" />
                            </svg>
                            <span>4263, Anjikathu Road,<br>CSEZ, Chittethukara,<br>Ernakulam, Kochi, Kerala<br>Pin Code:
                                682037</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Copyright Bar -->
            <div class="footer-copyright">
                <div class="footer-copyright-container">
                    <div class="footer-copyright-left">
                        <p class="footer-copyright-text"> Radicle Study © 2025 Reserved.</p>
                    </div>
                    <div class="footer-copyright-right">
                        <p class="footer-branding">
                            Technology Partner
                            <a href="https://relaxplzz.in/" target="_blank" rel="noopener noreferrer"><img
                                    src="{{asset('user_assets/img/rp-logo.png')}}" alt="Relaxplzz Technologies Logo">
                                Relaxplzz Technologies</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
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

        // How Radicle Study Helps Slide Controls (1 Card per Step)
        const helpsCardsRow = document.getElementById('helpsCardsRow');
        const helpsPrevBtn = document.getElementById('helpsPrevBtn');
        const helpsNextBtn = document.getElementById('helpsNextBtn');

        if (helpsCardsRow && helpsPrevBtn && helpsNextBtn) {
            let currentHelpsSlide = 0;

            function getCardsPerPage() {
                if (window.innerWidth <= 768) return 1;
                if (window.innerWidth <= 992) return 2;
                return 3;
            }

            function updateHelpsSlider() {
                const cards = helpsCardsRow.querySelectorAll('.helps-card');
                if (cards.length === 0) return;
                const cardsPerPage = getCardsPerPage();
                const maxIndex = Math.max(0, cards.length - cardsPerPage);

                if (currentHelpsSlide > maxIndex) currentHelpsSlide = maxIndex;
                if (currentHelpsSlide < 0) currentHelpsSlide = 0;

                const cardWidth = cards[0].offsetWidth;
                const gap = parseInt(window.getComputedStyle(helpsCardsRow).gap) || 40;
                const moveDistance = cardWidth + gap;

                helpsCardsRow.style.transform = `translateX(-${currentHelpsSlide * moveDistance}px)`;
            }

            helpsNextBtn.addEventListener('click', () => {
                const cards = helpsCardsRow.querySelectorAll('.helps-card');
                const cardsPerPage = getCardsPerPage();
                const maxIndex = Math.max(0, cards.length - cardsPerPage);

                if (currentHelpsSlide < maxIndex) {
                    currentHelpsSlide++;
                } else {
                    currentHelpsSlide = 0;
                }
                updateHelpsSlider();
            });

            helpsPrevBtn.addEventListener('click', () => {
                const cards = helpsCardsRow.querySelectorAll('.helps-card');
                const cardsPerPage = getCardsPerPage();
                const maxIndex = Math.max(0, cards.length - cardsPerPage);

                if (currentHelpsSlide > 0) {
                    currentHelpsSlide--;
                } else {
                    currentHelpsSlide = maxIndex;
                }
                updateHelpsSlider();
            });

            window.addEventListener('resize', updateHelpsSlider);
        }

        // Success Stories Video Carousel Controls
        const successWrapper = document.querySelector('.success-carousel-wrapper');
        const successPrevBtn = document.getElementById('successPrevBtn');
        const successNextBtn = document.getElementById('successNextBtn');

        if (successWrapper && successPrevBtn && successNextBtn) {
            successNextBtn.addEventListener('click', () => {
                const card = successWrapper.querySelector('.success-card');
                const row = successWrapper.querySelector('.success-cards-row');
                const gap = row ? parseInt(window.getComputedStyle(row).gap) || 30 : 30;
                const scrollAmount = card ? card.offsetWidth + gap : 410;
                successWrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            });

            successPrevBtn.addEventListener('click', () => {
                const card = successWrapper.querySelector('.success-card');
                const row = successWrapper.querySelector('.success-cards-row');
                const gap = row ? parseInt(window.getComputedStyle(row).gap) || 30 : 30;
                const scrollAmount = card ? card.offsetWidth + gap : 410;
                successWrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            });
        }
    </script>

    <!-- User Success Popup Modal -->
    @include('user.partials.success_popup')
</body>

</html>