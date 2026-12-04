<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode" data-sidebar="light">


<!-- Mirrored from dreamspos.dreamstechnologies.com/html/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 11 Jul 2025 05:01:08 GMT -->
<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
	<meta name="keywords" content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
	<meta name="author" content="Dreams Technologies">
	<meta name="robots" content="index, follow">
	<title>Radicle Study - Student Portal</title>

	<script src="{{asset('admin_assets/js/theme-script.js')}}"></script>	

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{asset('admin_assets/img/favicon.png')}}">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{asset('admin_assets/img/apple-touch-icon.png')}}">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/css/bootstrap.min.css')}}">

	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/css/bootstrap-datetimepicker.min.css')}}">

	<!-- animation CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/css/animate.css')}}">

	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/select2/css/select2.min.css')}}">

	<!-- Daterangepikcer CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/daterangepicker/daterangepicker.css')}}">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/tabler-icons/tabler-icons.min.css')}}">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/fontawesome/css/fontawesome.min.css')}}">
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/fontawesome/css/all.min.css')}}">

	<!-- Color Picker Css -->
	<link rel="stylesheet" href="{{asset('admin_assets/plugins/%40simonwep/pickr/themes/nano.min.css')}}">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{asset('admin_assets/css/style.css')}}">

	<!-- Sticky Action Columns & Fixed Action Buttons -->
	<style>
		.table-responsive {
			position: relative;
			overflow-x: auto;
		}
		.table-responsive table th:last-child,
		.table-responsive table td:last-child,
		.table th.text-end:last-child,
		.table td.text-end:last-child,
		.sticky-action-col {
			position: sticky !important;
			right: 0 !important;
			background-color: #ffffff !important;
			z-index: 5 !important;
			box-shadow: -4px 0 8px -2px rgba(0, 0, 0, 0.08) !important;
		}
		.table-responsive table thead th:last-child,
		.table thead th.text-end:last-child,
		.table thead th.sticky-action-col {
			background-color: #f8f9fa !important;
			z-index: 6 !important;
		}
		/* Elevate sticky cell stacking context while its dropdown menu is open */
		.table-responsive table td:last-child:has(.dropdown-menu.show),
		.table td.text-end:last-child:has(.dropdown-menu.show),
		.sticky-action-col:has(.dropdown-menu.show),
		.table-responsive table td.dropdown-open,
		.table td.dropdown-open {
			z-index: 990 !important;
		}
		.table-responsive .dropdown-menu.show,
		.table .dropdown-menu.show {
			z-index: 995 !important;
		}
		.table-hover tbody tr:hover > td:last-child,
		.table-hover tbody tr:hover > td.text-end:last-child,
		.table-hover tbody tr:hover > td.sticky-action-col {
			background-color: #f1f5f9 !important;
		}
		.form-action-buttons,
		.sticky-action-footer {
			position: sticky !important;
			bottom: 0 !important;
			background-color: #ffffff !important;
			padding: 0.85rem 1.25rem !important;
			border-top: 1px solid #e9ecef !important;
			z-index: 20 !important;
			box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05) !important;
			margin-top: 1rem;
		}

		/* Modern Line Tabs with Pill Badges (Reference Image Style) */
		.custom-underline-tabs,
		.nav-tabs.custom-tabs,
		.nav-tabs.modern-tabs {
			border-bottom: 1px solid #eaecf0 !important;
			display: flex !important;
			align-items: center !important;
			gap: 1.75rem !important;
			margin-bottom: 1.5rem !important;
			padding-bottom: 0 !important;
			background: transparent !important;
		}
		.custom-underline-tabs .nav-item,
		.nav-tabs.custom-tabs .nav-item,
		.nav-tabs.modern-tabs .nav-item {
			margin-bottom: -1px !important;
		}
		.custom-underline-tabs .nav-link,
		.nav-tabs.custom-tabs .nav-link,
		.nav-tabs.modern-tabs .nav-link {
			border: none !important;
			border-bottom: 3px solid transparent !important;
			background: transparent !important;
			color: #475467 !important;
			font-weight: 600 !important;
			font-size: 0.95rem !important;
			padding: 0.6rem 0.25rem 0.75rem 0.25rem !important;
			display: inline-flex !important;
			align-items: center !important;
			gap: 0.5rem !important;
			transition: all 0.2s ease-in-out !important;
			border-radius: 0 !important;
			cursor: pointer !important;
		}
		.custom-underline-tabs .nav-link:hover,
		.nav-tabs.custom-tabs .nav-link:hover,
		.nav-tabs.modern-tabs .nav-link:hover {
			color: #101828 !important;
		}
		/* Green Theme Tab */
		.custom-underline-tabs .nav-link.active,
		.custom-underline-tabs .nav-link.tab-green.active,
		.nav-tabs.custom-tabs .nav-link.active {
			color: #12b76a !important;
			border-bottom: 3px solid #12b76a !important;
		}
		.custom-underline-tabs .nav-link.tab-green i,
		.custom-underline-tabs .nav-link.active i {
			color: #12b76a !important;
		}
		/* Blue Theme Tab */
		.custom-underline-tabs .nav-link.tab-blue.active {
			color: #2563eb !important;
			border-bottom: 3px solid #2563eb !important;
		}
		.custom-underline-tabs .nav-link.tab-blue i,
		.custom-underline-tabs .nav-link.tab-blue.active i {
			color: #2563eb !important;
		}
		/* Orange Theme Tab */
		.custom-underline-tabs .nav-link.tab-orange.active {
			color: #d97706 !important;
			border-bottom: 3px solid #d97706 !important;
		}
		.custom-underline-tabs .nav-link.tab-orange i,
		.custom-underline-tabs .nav-link.tab-orange.active i {
			color: #d97706 !important;
		}
		/* Red Theme Tab */
		.custom-underline-tabs .nav-link.tab-red.active {
			color: #f04438 !important;
			border-bottom: 3px solid #f04438 !important;
		}
		.custom-underline-tabs .nav-link.tab-red i,
		.custom-underline-tabs .nav-link.tab-red.active i {
			color: #f04438 !important;
		}
		/* Count Badges (Soft Pills) */
		.tab-pill-badge {
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			padding: 0.15rem 0.65rem !important;
			font-size: 0.8rem !important;
			font-weight: 700 !important;
			border-radius: 50px !important;
			margin-left: 0.35rem !important;
			line-height: 1.2 !important;
			transition: all 0.2s ease !important;
		}
		.tab-pill-badge.badge-green,
		.custom-underline-tabs .nav-link.active .badge-green {
			background-color: #d1fadf !important;
			color: #027a48 !important;
		}
		.tab-pill-badge.badge-blue,
		.custom-underline-tabs .nav-link.active .badge-blue {
			background-color: #d1e9ff !important;
			color: #175cd3 !important;
		}
		.tab-pill-badge.badge-orange,
		.custom-underline-tabs .nav-link.active .badge-orange {
			background-color: #fef0c7 !important;
			color: #b54708 !important;
		}
		.tab-pill-badge.badge-red,
		.custom-underline-tabs .nav-link.active .badge-red {
			background-color: #fee4e2 !important;
			color: #b42318 !important;
		}
		.custom-underline-tabs .nav-link:not(.active) .tab-pill-badge {
			background-color: #f2f4f7 !important;
			color: #344054 !important;
		}
		.custom-underline-tabs .nav-link:not(.active):hover .tab-pill-badge {
			background-color: #eaecf0 !important;
			color: #101828 !important;
		}

		/* Sidebar Width Expansion & Breathing Room */
		@media (min-width: 992px) {
			body:not(.mini-sidebar) .sidebar,
			body:not(.mini-sidebar) .sidebar .sidebar-logo,
			body:not(.mini-sidebar) .header .header-left {
				width: 285px !important;
			}
			body:not(.mini-sidebar) .page-wrapper {
				margin-left: 285px !important;
			}
			body:not(.mini-sidebar) .header {
				left: 285px !important;
			}
			body.mini-sidebar .header {
				left: 86px !important;
			}
			body.mini-sidebar.expand-menu .header {
				left: 285px !important;
			}
		}

		/* Synchronized Header & Page Wrapper Clearance */
		.header {
			height: 75px !important;
		}
		.page-wrapper {
			padding-top: 75px !important;
		}
		.header .header-left {
			height: 75px !important;
		}
		.header .header-left .logo img {
			width: auto !important;
			max-width: 215px !important;
			height: 52px !important;
			max-height: 56px !important;
			object-fit: contain !important;
			object-position: left center !important;
		}

		/* Sidebar Menu Spacing & Comfort Adjustments */
		.sidebar .sidebar-menu ul li {
			margin-bottom: 4px;
		}
		.sidebar .sidebar-menu > ul > li > ul > li > a,
		.sidebar .sidebar-menu ul li.submenu > a {
			padding: 10px 42px 10px 16px !important;
			display: flex !important;
			align-items: center !important;
		}
		.sidebar .sidebar-menu .menu-arrow {
			right: 14px !important;
		}
		.sidebar .sidebar-menu ul li.submenu ul li {
			margin-bottom: 3px !important;
		}

		/* Sidebar Scrollability & Layout Fix */
		.sidebar {
			display: flex !important;
			flex-direction: column !important;
			height: 100vh !important;
			max-height: 100vh !important;
			overflow: visible !important;
			position: fixed !important;
			top: 0 !important;
			bottom: 0 !important;
			left: 0 !important;
			z-index: 1001 !important;
		}

		/* Sidebar Logo Container & Prominent Stretched Logo Sizing */
		.sidebar .sidebar-logo {
			display: flex !important;
			align-items: center !important;
			justify-content: flex-start !important;
			flex-shrink: 0 !important;
			height: 75px !important;
			padding: 0 16px 0 18px !important;
			overflow: visible !important;
			position: relative !important;
			z-index: 1002 !important;
			border-bottom: 1px solid #e9ecef !important;
			background-color: #ffffff !important;
		}

		.sidebar .sidebar-logo .logo-normal {
			display: flex !important;
			align-items: center !important;
			height: 100% !important;
			width: calc(100% - 24px) !important;
			max-width: 230px !important;
			text-decoration: none !important;
		}
		.sidebar .sidebar-logo .logo-white {
			display: none !important;
			align-items: center !important;
			height: 100% !important;
			width: calc(100% - 24px) !important;
			max-width: 230px !important;
			text-decoration: none !important;
		}
		[data-theme=dark] .sidebar .sidebar-logo .logo-normal {
			display: none !important;
		}
		[data-theme=dark] .sidebar .sidebar-logo .logo-white {
			display: flex !important;
		}

		/* Stretched, Taller & Crisp Sidebar Logo Image */
		.sidebar .sidebar-logo .logo img {
			width: 100% !important;
			max-width: 225px !important;
			height: 56px !important;
			max-height: 58px !important;
			object-fit: contain !important;
			object-position: left center !important;
			transition: all 0.25s ease-in-out !important;
		}

		/* Centered Collapse Toggle Button */
		.sidebar .sidebar-logo #toggle_btn {
			position: absolute !important;
			right: -13px !important;
			top: 50% !important;
			transform: translateY(-50%) !important;
			z-index: 1050 !important;
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
		}

		.sidebar .sidebar-logo #toggle_btn.active svg {
			transform: rotate(180deg) !important;
		}

		/* Mini Sidebar (Collapsed) Mode Optimization */
		body.mini-sidebar:not(.expand-menu) .sidebar .sidebar-logo {
			width: 86px !important;
			padding: 0 !important;
			justify-content: center !important;
		}
		body.mini-sidebar:not(.expand-menu) .sidebar .sidebar-logo .logo {
			display: none !important;
		}
		body.mini-sidebar:not(.expand-menu) .sidebar .sidebar-logo .logo-small {
			display: flex !important;
			align-items: center !important;
			justify-content: center !important;
			width: 100% !important;
			height: 100% !important;
		}
		body.mini-sidebar:not(.expand-menu) .sidebar .sidebar-logo .logo-small img {
			width: 40px !important;
			height: 40px !important;
			max-width: 40px !important;
			max-height: 40px !important;
			object-fit: contain !important;
		}
		body.mini-sidebar:not(.expand-menu) .sidebar .sidebar-header {
			display: none !important;
		}

		/* Expand on Hover when in Mini Sidebar */
		body.mini-sidebar.expand-menu .sidebar .sidebar-logo {
			width: 285px !important;
			padding: 0 16px 0 18px !important;
			justify-content: flex-start !important;
		}
		body.mini-sidebar.expand-menu .sidebar .sidebar-logo .logo-normal {
			display: flex !important;
		}
		[data-theme=dark] body.mini-sidebar.expand-menu .sidebar .sidebar-logo .logo-normal {
			display: none !important;
		}
		[data-theme=dark] body.mini-sidebar.expand-menu .sidebar .sidebar-logo .logo-white {
			display: flex !important;
		}
		body.mini-sidebar.expand-menu .sidebar .sidebar-logo .logo-small {
			display: none !important;
		}

		/* Sidebar Inner Scroll Area */
		.sidebar .sidebar-inner {
			flex: 1 1 auto !important;
			overflow-y: auto !important;
			overflow-x: hidden !important;
			-webkit-overflow-scrolling: touch !important;
		}

		.sidebar .sidebar-header {
			flex-shrink: 0 !important;
		}

		/* Prevent slimScroll wrapper from generating a second scrollbar */
		.sidebar .slimScrollDiv {
			flex: 1 1 auto !important;
			height: auto !important;
			max-height: 100% !important;
			overflow: visible !important;
		}

		/* Hide redundant jQuery slimScroll simulated bar */
		.sidebar .slimScrollBar,
		.sidebar .slimScrollRail {
			display: none !important;
		}

		/* Always visible, sleek modern scrollbar on sidebar-inner only */
		.sidebar .sidebar-inner::-webkit-scrollbar {
			width: 6px !important;
		}

		.sidebar .sidebar-inner::-webkit-scrollbar-track {
			background: #f8fafc !important;
		}

		.sidebar .sidebar-inner::-webkit-scrollbar-thumb {
			background-color: #cbd5e1 !important;
			border-radius: 10px !important;
		}

		.sidebar .sidebar-inner::-webkit-scrollbar-thumb:hover {
			background-color: #94a3b8 !important;
		}

		/* Firefox scrollbar support */
		.sidebar .sidebar-inner {
			scrollbar-width: thin !important;
			scrollbar-color: #cbd5e1 transparent !important;
		}
	</style>

    @yield('styles')
</head>

@php
	$currentStudent = $studentDetail ?? (\App\Models\StudentDetail::whereHas('studentAuth', function($q) {
		$q->where('user_id', Auth::id());
	})->orWhere('email', Auth::user()->email ?? '')->first());
	$currentUser = Auth::user();
@endphp

<body>
	
	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<div class="header">
			<div class="main-header d-flex align-items-center justify-content-between h-100">
				<!-- Logo -->
				<div class="header-left active">
					<a href="{{ route('student.dashboard') }}" class="logo logo-normal">
						<img src="{{asset('admin_assets/img/logo.png')}}" alt="Radicle Study">
					</a>
					<a href="{{ route('student.dashboard') }}" class="logo logo-white">
						<img src="{{asset('admin_assets/img/logo-white.svg')}}" alt="Radicle Study">
					</a>
					<a href="{{ route('student.dashboard') }}" class="logo-small">
						<img src="{{asset('admin_assets/img/logo-small.png')}}" alt="Radicle Study">
					</a>
				</div>
				<!-- /Logo -->
				<a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>

				<!-- Center Portal Badge -->
				<div class="d-none d-md-flex align-items-center ms-3">
					<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill fs-12 fw-bold d-inline-flex align-items-center">
						<i class="ti ti-school me-1.5 fs-14"></i> Student Portal
					</span>
					@if($currentStudent && $currentStudent->enrollment_number)
						<span class="badge bg-light text-dark border ms-2 px-2.5 py-1.5 rounded-pill fs-12 font-monospace">
							<i class="ti ti-id me-1 text-primary"></i> {{ $currentStudent->enrollment_number }}
						</span>
					@endif
				</div>

				<!-- Header Menu -->
				<ul class="nav user-menu ms-auto float-end align-items-center">
					<li class="nav-item nav-item-box d-none d-sm-block">
						<a href="javascript:void(0);" id="btnFullscreen" title="Toggle Fullscreen">
							<i class="ti ti-maximize"></i>
						</a>
					</li>

					<li class="nav-item dropdown has-arrow main-drop profile-nav">
						<a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
							<span class="user-info p-0 d-flex align-items-center gap-2">
								<span class="user-letter rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 15px;">
									{{ strtoupper(substr($currentUser->name ?? 'S', 0, 1)) }}
								</span>
								<span class="d-none d-lg-block text-start">
									<span class="fw-semibold text-dark fs-13 d-block lh-1 mb-1">{{ $currentUser->name ?? 'Student' }}</span>
									<small class="text-muted fs-11 lh-1">Student</small>
								</span>
								<i class="ti ti-chevron-down fs-14 text-muted d-none d-lg-inline"></i>
							</span>
						</a>
						<div class="dropdown-menu menu-drop-user dropdown-menu-end shadow-sm border-0">
							<div class="profileset d-flex align-items-center p-3 bg-light rounded-top">
								<span class="user-img me-2">
									<div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 16px;">
										{{ strtoupper(substr($currentUser->name ?? 'S', 0, 1)) }}
									</div>
								</span>
								<div class="overflow-hidden">
									<h6 class="fw-bold mb-0 text-dark text-truncate">{{ $currentUser->name ?? 'Student' }}</h6>
									<p class="text-muted fs-12 mb-0 text-truncate font-monospace">{{ $currentStudent->enrollment_number ?? $currentUser->email }}</p>
								</div>
							</div>
							<div class="p-2">
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.profile') ? 'active' : '' }}" href="{{ route('student.profile') }}">
									<i class="ti ti-user-circle me-2 fs-16 text-primary"></i>My Profile
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.subjects') ? 'active' : '' }}" href="{{ route('student.subjects') }}">
									<i class="ti ti-book-2 me-2 fs-16 text-info"></i>My Subjects
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.notes*') || request()->routeIs('student.study-materials*') ? 'active' : '' }}" href="{{ route('student.notes.index') }}">
									<i class="ti ti-books me-2 fs-16 text-primary"></i>Study Materials
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.class-notes*') ? 'active' : '' }}" href="{{ route('student.class-notes.index') }}">
									<i class="ti ti-notebook me-2 fs-16 text-warning"></i>Faculty Notes
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ (request()->routeIs('student.calendar') || request()->routeIs('student.schedule')) ? 'active' : '' }}" href="{{ route('student.calendar') }}">
									<i class="ti ti-calendar me-2 fs-16 text-primary"></i>Calendar
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.daily_classes*') ? 'active' : '' }}" href="{{ route('student.daily_classes.index') }}">
									<i class="ti ti-calendar-check me-2 fs-16 text-info"></i>Today's Classes
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.cancelled_classes*') ? 'active' : '' }}" href="{{ route('student.cancelled_classes.index') }}">
									<i class="ti ti-calendar-off me-2 fs-16 text-danger"></i>Cancelled Classes
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.attendance*') ? 'active' : '' }}" href="{{ route('student.attendance.index') }}">
									<i class="ti ti-clipboard-check me-2 fs-16 text-success"></i>My Attendance
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.tuitions') ? 'active' : '' }}" href="{{ route('student.tuitions') }}">
									<i class="ti ti-school me-2 fs-16 text-success"></i>My Tuitions
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.meetings*') ? 'active' : '' }}" href="{{ route('student.meetings.index') }}">
									<i class="ti ti-video me-2 fs-16 text-success"></i>Live Classrooms (Meet)
								</a>
								<a class="dropdown-item py-2 rounded d-flex align-items-center {{ request()->routeIs('student.fees') ? 'active' : '' }}" href="{{ route('student.fees') }}">
									<i class="ti ti-receipt-2 me-2 fs-16 text-warning"></i>Fee History
								</a>
								<hr class="my-2">
								<a class="dropdown-item py-2 rounded text-danger d-flex align-items-center" href="{{ route('student.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
									<i class="ti ti-logout me-2 fs-16"></i>Logout
								</a>
							</div>
						</div>
					</li>
				</ul>
				<!-- /Header Menu -->

				<!-- Mobile Menu -->
				<div class="dropdown mobile-user-menu">
					<a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
					<div class="dropdown-menu dropdown-menu-right">
						<a class="dropdown-item" href="{{ route('student.profile') }}"><i class="ti ti-user-circle me-1"></i> My Profile</a>
						<a class="dropdown-item" href="{{ route('student.calendar') }}"><i class="ti ti-calendar me-1"></i> Calendar</a>
						<a class="dropdown-item" href="{{ route('student.daily_classes.index') }}"><i class="ti ti-calendar-check me-1 text-info"></i> Today's Classes</a>
						<a class="dropdown-item" href="{{ route('student.subjects') }}"><i class="ti ti-book-2 me-1"></i> My Subjects</a>
						<a class="dropdown-item" href="{{ route('student.notes.index') }}"><i class="ti ti-books me-1"></i> Study Notes</a>
						<a class="dropdown-item" href="{{ route('student.tuitions') }}"><i class="ti ti-school me-1"></i> My Tuitions</a>
						<a class="dropdown-item" href="{{ route('student.meetings.index') }}"><i class="ti ti-video me-1"></i> Live Classrooms (Meet)</a>
						<a class="dropdown-item" href="{{ route('student.fees') }}"><i class="ti ti-receipt-2 me-1"></i> Fee History</a>
						<a class="dropdown-item text-danger" href="{{ route('student.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="ti ti-logout me-1"></i> Logout</a>
					</div>
				</div>
				<!-- /Mobile Menu -->
			</div>
		</div>
		<!-- /Header -->

		<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			<div class="sidebar-logo active">
				<a href="{{ route('student.dashboard') }}" class="logo logo-normal">
					<img src="{{asset('admin_assets/img/logo.png')}}" alt="Radicle Study">
				</a>
				<a href="{{ route('student.dashboard') }}" class="logo logo-white">
					<img src="{{asset('admin_assets/img/logo-white.svg')}}" alt="Radicle Study">
				</a>
				<a href="{{ route('student.dashboard') }}" class="logo-small">
					<img src="{{asset('admin_assets/img/logo-small.png')}}" alt="Radicle Study">
				</a>
				<a id="toggle_btn" href="javascript:void(0);">
					<i data-feather="chevrons-left" class="feather-16"></i>
				</a>
			</div>
			<!-- /Logo -->

			<!-- Student Mini Profile Widget in Sidebar -->
			<div class="sidebar-header p-3 pb-0 pt-3">
				<div class="text-center rounded-3 bg-light p-3 mb-3 border sidebar-profile">
					<div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center mx-auto mb-2 shadow-sm" style="width: 52px; height: 52px; font-size: 20px;">
						{{ strtoupper(substr($currentUser->name ?? 'S', 0, 1)) }}
					</div>
					<h6 class="fs-14 fw-bold mb-0 text-dark text-truncate">{{ $currentUser->name ?? 'Student' }}</h6>
					@if($currentStudent && $currentStudent->enrollment_number)
						<p class="fs-12 text-primary fw-semibold mb-1 font-monospace">{{ $currentStudent->enrollment_number }}</p>
					@endif
					<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 fs-11 rounded-pill">
						<i class="ti ti-circle-filled me-1 fs-8"></i> Active Student
					</span>
				</div>
			</div>

			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="submenu-open">
							<h6 class="submenu-hdr">Main</h6>
							<ul>
								<li class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
									<a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
										<i class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.profile*') ? 'active' : '' }}">
									<a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile*') ? 'active' : '' }}">
										<i class="ti ti-user-circle fs-16 me-2"></i><span>My Profile</span>
									</a>
								</li>
							</ul>
						</li>

						<li class="submenu-open">
							<h6 class="submenu-hdr">Academics</h6>
							<ul>
								<li class="{{ (request()->routeIs('student.calendar*') || request()->routeIs('student.schedule*')) ? 'active' : '' }}">
									<a href="{{ route('student.calendar') }}" class="{{ (request()->routeIs('student.calendar*') || request()->routeIs('student.schedule*')) ? 'active' : '' }}">
										<i class="ti ti-calendar fs-16 me-2"></i><span>Calendar</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.daily_classes*') ? 'active' : '' }}">
									<a href="{{ route('student.daily_classes.index') }}" class="{{ request()->routeIs('student.daily_classes*') ? 'active' : '' }}">
										<i class="ti ti-calendar-check fs-16 me-2 text-info"></i><span>Today's Classes</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.cancelled_classes*') ? 'active' : '' }}">
									<a href="{{ route('student.cancelled_classes.index') }}" class="{{ request()->routeIs('student.cancelled_classes*') ? 'active' : '' }}">
										<i class="ti ti-calendar-off fs-16 me-2 text-danger"></i><span>Cancelled Classes</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.attendance*') ? 'active' : '' }}">
									<a href="{{ route('student.attendance.index') }}" class="{{ request()->routeIs('student.attendance*') ? 'active' : '' }}">
										<i class="ti ti-clipboard-check fs-16 me-2 text-success"></i><span>My Attendance</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.subjects*') ? 'active' : '' }}">
									<a href="{{ route('student.subjects') }}" class="{{ request()->routeIs('student.subjects*') ? 'active' : '' }}">
										<i class="ti ti-book-2 fs-16 me-2"></i><span>My Subjects</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.notes*') || request()->routeIs('student.study-materials*') ? 'active' : '' }}">
									<a href="{{ route('student.notes.index') }}" class="{{ request()->routeIs('student.notes*') || request()->routeIs('student.study-materials*') ? 'active' : '' }}">
										<i class="ti ti-books fs-16 me-2"></i><span>Study Materials</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.class-notes*') ? 'active' : '' }}">
									<a href="{{ route('student.class-notes.index') }}" class="{{ request()->routeIs('student.class-notes*') ? 'active' : '' }}">
										<i class="ti ti-notebook fs-16 me-2 text-warning"></i><span>Faculty Notes</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.tuitions*') ? 'active' : '' }}">
									<a href="{{ route('student.tuitions') }}" class="{{ request()->routeIs('student.tuitions*') ? 'active' : '' }}">
										<i class="ti ti-school fs-16 me-2"></i><span>My Tuitions</span>
									</a>
								</li>
								<li class="{{ request()->routeIs('student.meetings*') ? 'active' : '' }}">
									<a href="{{ route('student.meetings.index') }}" class="{{ request()->routeIs('student.meetings*') ? 'active' : '' }}">
										<i class="ti ti-video fs-16 me-2 text-success"></i><span>Live Classrooms (Meet)</span>
									</a>
								</li>
							</ul>
						</li>

						<li class="submenu-open">
							<h6 class="submenu-hdr">Finance</h6>
							<ul>
								<li class="{{ request()->routeIs('student.fees*') ? 'active' : '' }}">
									<a href="{{ route('student.fees') }}" class="{{ request()->routeIs('student.fees*') ? 'active' : '' }}">
										<i class="ti ti-receipt-2 fs-16 me-2"></i><span>Fee History & Details</span>
									</a>
								</li>
							</ul>
						</li>

						<li class="submenu-open">
							<h6 class="submenu-hdr">Account</h6>
							<ul>
								<li>
									<a href="{{ route('student.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
										<i class="ti ti-logout fs-16 me-2 text-danger"></i><span>Logout</span>
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- /Sidebar -->


		
		<div class="page-wrapper">
			<div class="card mx-2 my-2">
				@yield('content')
			</div>
			<div class="copyright-footer d-flex align-items-center justify-content-between border-top bg-white gap-3 flex-wrap">
				<p class="fs-13 text-gray-9 mb-0">{{ date('Y') }} &copy;. All Right Reserved BY RADICLE STUDY</p>
				<p>Designed & Developed By <a href="https://relaxplzz.com/" target="_blank" rel="noopener noreferrer" class="link-primary">RELAXPLZZ TECHNOLOGY</a></p>
			</div>
			<form id="logout-form" action="{{ route('student.logout') }}" method="POST" class="d-none">
				@csrf
			</form>
		</div>

	</div>

	

	<!-- jQuery -->
	<script src="{{asset('admin_assets/js/jquery-3.7.1.min.js')}}"></script>

	<!-- Feather Icon JS -->
	<script src="{{asset('admin_assets/js/feather.min.js')}}"></script>

	<!-- Slimscroll JS -->
	<script src="{{asset('admin_assets/js/jquery.slimscroll.min.js')}}"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{asset('admin_assets/js/bootstrap.bundle.min.js')}}"></script>

	<!-- ApexChart JS -->
	<script src="{{asset('admin_assets/plugins/apexchart/apexcharts.min.js')}}"></script>
	<script src="{{asset('admin_assets/plugins/apexchart/chart-data.js')}}"></script>

	<!-- Chart JS -->
	<script src="{{asset('admin_assets/plugins/chartjs/chart.min.js')}}"></script>
	<script src="{{asset('admin_assets/plugins/chartjs/chart-data.js')}}"></script>

	<!-- Daterangepikcer JS -->
	<script src="{{asset('admin_assets/js/moment.min.js')}}"></script>
	<script src="{{asset('admin_assets/plugins/daterangepicker/daterangepicker.js')}}"></script>

	<!-- Select2 JS -->
	<script src="{{asset('admin_assets/plugins/select2/js/select2.min.js')}}"></script>

	<!-- Color Picker JS -->
	<script src="{{asset('admin_assets/plugins/%40simonwep/pickr/pickr.es5.min.js')}}"></script>

	<!-- Custom JS -->
	<script src="{{asset('admin_assets/js/theme-colorpicker.js')}}"></script>
	<script src="{{asset('admin_assets/js/script.js')}}"></script>

	<!-- Prevent Back History Script -->
	<script type="text/javascript">
		window.addEventListener('pageshow', function (event) {
			var isBackNavigation = event.persisted || 
				(typeof window.performance !== "undefined" && window.performance.navigation && window.performance.navigation.type === 2);
			
			if (!isBackNavigation && window.performance && window.performance.getEntriesByType) {
				var navEntries = window.performance.getEntriesByType('navigation');
				if (navEntries.length > 0 && navEntries[0].type === 'back_forward') {
					isBackNavigation = true;
				}
			}
			
			if (isBackNavigation) {
				window.location.reload(true);
			}
		});

		@guest
		if (window.history && window.history.pushState) {
			window.history.pushState(null, null, window.location.href);
			window.onpopstate = function () {
				window.history.pushState(null, null, window.location.href);
			};
		}
		@endguest

		document.addEventListener('show.bs.dropdown', function (event) {
			var cell = event.target && event.target.closest('td, th');
			if (cell) {
				cell.classList.add('dropdown-open');
			}
		});
		document.addEventListener('hide.bs.dropdown', function (event) {
			var cell = event.target && event.target.closest('td, th');
			if (cell) {
				cell.classList.remove('dropdown-open');
			}
		});
	</script>
    @yield('scripts')
</body>
</html>