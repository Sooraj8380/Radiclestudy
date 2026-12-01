<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode" data-sidebar="light">


<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
	<meta name="keywords" content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
	<meta name="author" content="Dreams Technologies">
	<meta name="robots" content="index, follow">
	<title>Radicle Study - Admin Panel</title>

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

	<!-- Custom Modal & Popup Helper Styles -->
	<style>
		.btn-close-grey {
			background-color: #f1f3f5 !important;
			border: none !important;
			color: #6c757d !important;
			font-size: 16px !important;
			width: 32px !important;
			height: 32px !important;
			border-radius: 50% !important;
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			padding: 0 !important;
			opacity: 0.9;
			transition: all 0.2s ease-in-out;
			cursor: pointer;
			box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
		}
		.btn-close-grey:hover {
			color: #343a40 !important;
			background-color: #e9ecef !important;
			opacity: 1;
		}
		.btn-close-grey i {
			color: #6c757d !important;
		}
		.modal-footer {
			gap: 0.75rem !important;
		}

		/* Modal Backdrop and Stacking Fix */
		.modal-backdrop {
			z-index: 1050 !important;
		}
		.modal {
			z-index: 1055 !important;
		}

		/* Sticky Action Columns & Fixed Action Buttons */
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

		/* Modern UI Dashboard & Navigation Enhancements */
		.sidebar-menu li.active > a {
			background: rgba(37, 99, 235, 0.08) !important;
			color: #2563eb !important;
			font-weight: 600 !important;
			border-radius: 8px !important;
		}
		.sidebar-menu li.active > a i {
			color: #2563eb !important;
		}
		.sidebar-menu li a:hover {
			border-radius: 8px !important;
		}
		.hover-shadow {
			transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
		}

		/* Sidebar Notification Badges - Crisp High-Contrast White Bold Text on Proper Red View Color */
		.sidebar .sidebar-menu a .sidebar-notification-badge,
		.sidebar .sidebar-menu a.subdrop .sidebar-notification-badge,
		.sidebar .sidebar-menu a.active .sidebar-notification-badge,
		.sidebar .sidebar-menu li a .sidebar-notification-badge,
		.sidebar .sidebar-menu .badge.bg-danger,
		.sidebar-notification-badge {
			color: #ffffff !important;
			background-color: #dc3545 !important;
			font-weight: 700 !important;
			font-size: 11px !important;
			line-height: 1 !important;
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			min-width: 20px !important;
			height: 20px !important;
			padding: 0 6px !important;
			border-radius: 50rem !important;
			box-shadow: 0 2px 4px rgba(220, 53, 69, 0.45) !important;
			letter-spacing: 0.2px !important;
			text-align: center !important;
			border: 1px solid rgba(255, 255, 255, 0.25) !important;
		}

		/* Notification Header Dot */
		.notification-status-dot {
			position: absolute;
			top: 6px;
			right: 6px;
			width: 8px;
			height: 8px;
			border-radius: 50%;
			border: 2px solid #ffffff;
			background-color: #dc3545 !important;
		}
		.hover-shadow:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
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

		/* Sidebar Scrollability & Visible Scrollbar Fix */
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

		/* Sidebar Inner Scroll Area Sized to 75px Header */
		.sidebar .sidebar-inner {
			flex: 1 1 auto !important;
			height: calc(100vh - 75px) !important;
			max-height: calc(100vh - 75px) !important;
			overflow-y: auto !important;
			overflow-x: hidden !important;
			-webkit-overflow-scrolling: touch !important;
		}

		/* Prevent slimScroll wrapper from generating a second scrollbar */
		.sidebar .slimScrollDiv {
			height: calc(100vh - 75px) !important;
			max-height: calc(100vh - 75px) !important;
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

<body>
	
	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<div class="header">
			<div class="main-header d-flex align-items-center justify-content-between h-100">
				<!-- Logo -->
				<div class="header-left active">
					<a href="{{ route('admin.dashboard') }}" class="logo logo-normal">
						<img src="{{ asset('admin_assets/img/logo.png') }}" alt="Img">
					</a>
					<a href="{{ route('admin.dashboard') }}" class="logo logo-white">
						<img src="{{ asset('admin_assets/img/logo-white.svg') }}" alt="Img">
					</a>
					<a href="{{ route('admin.dashboard') }}" class="logo-small">
						<img src="{{ asset('admin_assets/img/logo-small.png') }}" alt="Img">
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

				<!-- Header Menu -->
				<ul class="nav user-menu ms-auto float-end">


					<li class="nav-item dropdown link-nav">
						<a href="javascript:void(0);" class="btn btn-primary btn-md d-inline-flex align-items-center" data-bs-toggle="dropdown">
							<i class="ti ti-circle-plus me-1"></i>Quick Create
						</a>
						<div class="dropdown-menu dropdown-xl dropdown-menu-end dropdown-menu-right shadow-lg border-0 p-3" style="min-width: 360px; border-radius: 12px;">
							<div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
								<span class="fs-13 fw-bold text-dark"><i class="ti ti-bolt text-primary me-1"></i> Quick Actions</span>
								<span class="badge bg-primary text-white fs-11 fw-semibold">Admin Tools</span>
							</div>
							<div class="row g-2">
								<div class="col-4">
									<a href="{{ route('admin.application.create') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white mb-1" style="width: 36px; height: 36px;">
											<i class="ti ti-file-plus fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Application</p>
									</a>
								</div>
								<div class="col-4">
									<a href="{{ route('admin.enquiry.create') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-warning text-white mb-1" style="width: 36px; height: 36px;">
											<i class="ti ti-mail-plus fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Enquiry</p>
									</a>
								</div>
								<div class="col-4">
									<a href="{{ route('admin.faculty.create') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white mb-1" style="width: 36px; height: 36px;">
											<i class="ti ti-user-plus fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Faculty</p>
									</a>
								</div>
								<div class="col-4">
									<a href="{{ route('admin.students.index') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-info text-white mb-1" style="width: 36px; height: 36px;">
											<i class="ti ti-users fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Students</p>
									</a>
								</div>
								<div class="col-4">
									<a href="{{ route('admin.batches.index') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle text-white mb-1" style="width: 36px; height: 36px; background-color: #8b5cf6;">
											<i class="ti ti-stack-2 fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Batches</p>
									</a>
								</div>
								<div class="col-4">
									<a href="{{ route('admin.tuition.index') }}" class="link-item text-center p-2 rounded d-block text-decoration-none border hover-shadow bg-light">
										<span class="link-icon d-inline-flex align-items-center justify-content-center rounded-circle bg-dark text-white mb-1" style="width: 36px; height: 36px;">
											<i class="ti ti-school fs-18"></i>
										</span>
										<p class="mb-0 fs-12 fw-semibold text-dark">Tuitions</p>
									</a>
								</div>
							</div>
						</div>
					</li>
					

					<li class="nav-item nav-item-box">
						<a href="{{ route('index') }}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View Main Home Page">
							<i class="ti ti-world"></i>
						</a>
					</li>

					<li class="nav-item nav-item-box">
						<a href="javascript:void(0);" id="btnFullscreen">
							<i class="ti ti-maximize"></i>
						</a>
					</li>
					
					<li class="nav-item nav-item-box">
						<a href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#theme-setting" title="Layout Settings">
							<i class="ti ti-settings"></i>
						</a>
					</li>
					<li class="nav-item dropdown has-arrow main-drop profile-nav">
						<a href="javascript:void(0);" class="nav-link userset d-flex align-items-center p-1" data-bs-toggle="dropdown">
							<span class="user-info p-0 d-flex align-items-center">
								<span class="avatar avatar-sm rounded-circle text-white fw-bold d-flex align-items-center justify-content-center shadow-xs" style="width: 38px; height: 38px; background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
									{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
								</span>
							</span>
						</a>
						<div class="dropdown-menu menu-drop-user shadow-lg border-0" style="border-radius: 12px; min-width: 240px;">
							<div class="profileset d-flex align-items-center p-3 bg-light rounded-top">
								<div class="avatar avatar-md rounded-circle text-white fw-bold d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 42px; height: 42px; background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
									{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
								</div>
								<div class="overflow-hidden">
									<h6 class="fw-bold text-dark mb-0 text-truncate fs-14">{{ Auth::user()->name ?? 'Administrator' }}</h6>
									<span class="badge bg-primary text-white fs-10 px-2 py-0.5 rounded-pill">SUPER ADMIN</span>
									<p class="text-muted fs-11 mb-0 text-truncate">{{ Auth::user()->email ?? 'admin@radiclestudy.com' }}</p>
								</div>
							</div>
							<div class="p-2">
								<a class="dropdown-item rounded py-2 d-flex align-items-center" href="{{ url('/') }}" target="_blank">
									<i class="ti ti-world me-2 text-primary fs-16"></i> Main Home Page
								</a>
								<a class="dropdown-item rounded py-2 d-flex align-items-center" href="{{ route('admin.dashboard') }}">
									<i class="ti ti-layout-grid me-2 text-primary fs-16"></i> Admin Dashboard
								</a>
								<a class="dropdown-item rounded py-2 d-flex align-items-center" href="{{ route('admin.faculty.index') }}">
									<i class="ti ti-user-check me-2 text-info fs-16"></i> Faculty Management
								</a>
								<a class="dropdown-item rounded py-2 d-flex align-items-center" href="{{ route('admin.students.index') }}">
									<i class="ti ti-users me-2 text-success fs-16"></i> Student Directory
								</a>
								<hr class="my-1">
								<a class="dropdown-item logout py-2 text-danger rounded d-flex align-items-center" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
									<i class="ti ti-logout me-2 fs-16"></i> Logout
								</a>
							</div>
						</div>
					</li>
				</ul>
				<!-- /Header Menu -->

				<!-- Mobile Menu -->
				<div class="dropdown mobile-user-menu">
					<a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
						aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
					<div class="dropdown-menu dropdown-menu-right">
						<a class="dropdown-item" href="{{ url('/') }}" target="_blank"><i class="ti ti-world me-2"></i> Main Home Page</a>
						<a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#theme-setting">Settings</a>
						<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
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
				<a href="{{ route('admin.dashboard') }}" class="logo logo-normal">
					<img src="{{ asset('admin_assets/img/logo.png') }}" alt="Img">
				</a>
				<a href="{{ route('admin.dashboard') }}" class="logo logo-white">
					<img src="{{ asset('admin_assets/img/logo-white.svg') }}" alt="Img">
				</a>
				<a href="{{ route('admin.dashboard') }}" class="logo-small">
					<img src="{{ asset('admin_assets/img/logo-small.png') }}" alt="Img">
				</a>
				<a id="toggle_btn" href="javascript:void(0);">
					<i data-feather="chevrons-left" class="feather-16"></i>
				</a>
			</div>
			<!-- /Logo -->
			<div class="modern-profile p-3 pb-0">
				<div class="text-center rounded bg-light p-3 mb-4 user-profile">
					<div class="avatar avatar-lg online mb-3">
						<img src="{{asset('admin_assets/img/customer/customer15.jpg')}}" alt="Img" class="img-fluid rounded-circle">
					</div>
					<h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
					<p class="fs-12 mb-0">System Admin</p>
				</div>
				<div class="sidebar-nav mb-3">
					<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent" role="tablist">
						<li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
					</ul>
				</div>
			</div>
			<div class="sidebar-header p-3 pb-0 pt-2">
				<div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
					<div class="avatar avatar-md onlin">
						<img src="{{asset('admin_assets/img/customer/customer15.jpg')}}" alt="Img" class="img-fluid rounded-circle">
					</div>
					<div class="text-start sidebar-profile-info ms-2">
						<h6 class="fs-14 fw-bold mb-1">Adrian Herman</h6>
						<p class="fs-12">System Admin</p>
					</div>
				</div>
				<div class="d-flex align-items-center justify-content-between menu-item mb-3">
					<div>
						<a href="index.html" class="btn btn-sm btn-icon bg-light">
							<i class="ti ti-layout-grid-remove"></i>
						</a>
					</div>
					<div>
						<a href="chat.html" class="btn btn-sm btn-icon bg-light">
							<i class="ti ti-brand-hipchat"></i>
						</a>
					</div>
					<div>
						<a href="email.html" class="btn btn-sm btn-icon bg-light position-relative">
							<i class="ti ti-message"></i>
						</a>
					</div>
					<div class="notification-item">
						<a href="{{ route('admin.notifications.followup') }}" class="btn btn-sm btn-icon bg-light position-relative" title="Notifications">
							<i class="ti ti-bell"></i>
							@if(isset($adminNotificationCounts) && ($adminNotificationCounts['followup_tomorrow'] + $adminNotificationCounts['payment_defaulters']) > 0)
								<span class="notification-status-dot bg-danger"></span>
							@endif
						</a>
					</div>
					<div class="me-0">
						<a href="general-settings.html" class="btn btn-sm btn-icon bg-light">
							<i class="ti ti-settings"></i>
						</a>
					</div>
				</div>
			</div>
			<div class="sidebar-inner slimscroll">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						
						<li class="submenu-open">
							<h6 class="submenu-hdr">Main</h6>
							<ul>
								<li class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
									<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="ti ti-layout-grid fs-16 me-2"></i><span>Admin Dashboard</span></a>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.subject.*') || request()->routeIs('admin.curriculum.*') || request()->routeIs('admin.grade.*') || request()->routeIs('admin.faculty.*') || request()->routeIs('admin.notes.*') || request()->routeIs('admin.study-materials.*') ? 'active subdrop' : '' }}"><i class="ti ti-school fs-16 me-2"></i><span>Academic</span><span class="menu-arrow"></span></a>
									<ul style="{{ request()->routeIs('admin.subject.*') || request()->routeIs('admin.curriculum.*') || request()->routeIs('admin.grade.*') || request()->routeIs('admin.faculty.*') || request()->routeIs('admin.notes.*') || request()->routeIs('admin.study-materials.*') ? 'display: block;' : '' }}">
										<li><a href="{{ route('admin.faculty.index') }}" class="{{ request()->routeIs('admin.faculty.*') ? 'active' : '' }}">Faculty Management</a></li>
										<li><a href="{{ route('admin.curriculum.index') }}" class="{{ request()->routeIs('admin.curriculum.*') ? 'active' : '' }}">Curriculum</a></li>
										<li><a href="{{ route('admin.grade.index') }}" class="{{ request()->routeIs('admin.grade.*') ? 'active' : '' }}">Grades</a></li>
										<li><a href="{{ route('admin.subject.index') }}" class="{{ request()->routeIs('admin.subject.*') ? 'active' : '' }}">Subjects</a></li>
										<li><a href="{{ route('admin.notes.index') }}" class="{{ request()->routeIs('admin.notes.*') || request()->routeIs('admin.study-materials.*') ? 'active' : '' }}">Study Materials</a></li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.application.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-file-text fs-16 me-2"></i><span>Application Management</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.application.*') ? 'display: block;' : '' }}">
										<li><a href="{{ route('admin.application.create') }}" class="{{ request()->routeIs('admin.application.create') ? 'active' : '' }}">Create Application</a></li>
										<li><a href="{{ route('admin.application.index') }}" class="{{ request()->routeIs('admin.application.index') ? 'active' : '' }}">Application Lists</a></li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.students.*') || request()->routeIs('admin.tuition.*') || request()->routeIs('admin.weekly_tuition.*') || request()->routeIs('admin.cancelled_classes.*') || request()->routeIs('admin.extra_hours.*') || request()->routeIs('admin.batches.*') || request()->routeIs('admin.attendance.*') || request()->routeIs('admin.meetings.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-chalkboard fs-16 me-2"></i><span>Tuition Management</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.students.*') || request()->routeIs('admin.tuition.*') || request()->routeIs('admin.weekly_tuition.*') || request()->routeIs('admin.cancelled_classes.*') || request()->routeIs('admin.extra_hours.*') || request()->routeIs('admin.batches.*') || request()->routeIs('admin.attendance.*') || request()->routeIs('admin.meetings.*') ? 'display: block;' : '' }}">
										<li><a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">Student Details</a></li>
										<li><a href="{{ route('admin.tuition.index') }}" class="{{ request()->routeIs('admin.tuition.*') ? 'active' : '' }}">Tuition List</a></li>
										<li><a href="{{ route('admin.weekly_tuition.index') }}" class="{{ request()->routeIs('admin.weekly_tuition.*') ? 'active' : '' }}">Weekly Tuition List</a></li>
										<li><a href="{{ route('admin.cancelled_classes.index') }}" class="{{ request()->routeIs('admin.cancelled_classes.*') ? 'active' : '' }}">Cancelled Classes</a></li>
										<li><a href="{{ route('admin.extra_hours.index') }}" class="{{ request()->routeIs('admin.extra_hours.*') ? 'active' : '' }}">Extra Hours</a></li>
										<li><a href="{{ route('admin.batches.index') }}" class="{{ request()->routeIs('admin.batches.*') ? 'active' : '' }}">Batch List</a></li>
										<li><a href="{{ route('admin.attendance.index') }}" class="{{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">Attendance Sheet</a></li>
										<li><a href="{{ route('admin.meetings.index') }}" class="{{ request()->routeIs('admin.meetings.*') ? 'active' : '' }}">Google Meet Links</a></li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.payments.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-receipt-2 fs-16 me-2"></i><span>Payment Management</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.payments.*') ? 'display: block;' : '' }}">
										<li><a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.index') || request()->routeIs('admin.payments.student') ? 'active' : '' }}">Student Payments</a></li>
										<li><a href="{{ route('admin.payments.transactions') }}" class="{{ request()->routeIs('admin.payments.transactions') ? 'active' : '' }}">All Transactions</a></li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.enquiry.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-mail-opened fs-16 me-2"></i><span>Enquiry Management</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.enquiry.*') ? 'display: block;' : '' }}">
										<li><a href="{{ route('admin.enquiry.create') }}" class="{{ request()->routeIs('admin.enquiry.create') ? 'active' : '' }}">Create Enquiry</a></li>
										<li><a href="{{ route('admin.enquiry.index') }}" class="{{ request()->routeIs('admin.enquiry.index') || request()->routeIs('admin.enquiry.show') ? 'active' : '' }}">Enquiry Lists</a></li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.gallery.*') || request()->routeIs('admin.reviews.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-home fs-16 me-2"></i><span>Home Management</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.gallery.*') || request()->routeIs('admin.reviews.*') ? 'display: block;' : '' }}">
										<li>
											<a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">Gallery Management</a>
										</li>
										<li>
											<a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">Review Management</a>
										</li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.notifications.*') ? 'active subdrop' : '' }}">
										<i class="ti ti-bell fs-16 me-2"></i>
										<span>Notifications</span>
										@if(isset($adminNotificationCounts) && ($adminNotificationCounts['followup_tomorrow'] + $adminNotificationCounts['payment_defaulters']) > 0)
											<span class="badge rounded-pill bg-danger ms-auto sidebar-notification-badge" style="color: #ffffff !important; font-weight: 700 !important; background-color: #dc3545 !important;">{{ $adminNotificationCounts['followup_tomorrow'] + $adminNotificationCounts['payment_defaulters'] }}</span>
										@endif
										<span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.notifications.*') ? 'display: block;' : '' }}">
										<li>
											<a href="{{ route('admin.notifications.followup') }}" class="{{ request()->routeIs('admin.notifications.followup') ? 'active' : '' }} d-flex align-items-center justify-content-between">
												<span>Follow-up</span>
												@if(isset($adminNotificationCounts) && $adminNotificationCounts['followup_tomorrow'] > 0)
													<span class="badge rounded-pill bg-danger sidebar-notification-badge" style="color: #ffffff !important; font-weight: 700 !important; background-color: #dc3545 !important;">{{ $adminNotificationCounts['followup_tomorrow'] }}</span>
												@endif
											</a>
										</li>
										<li>
											<a href="{{ route('admin.notifications.payment') }}" class="{{ request()->routeIs('admin.notifications.payment') ? 'active' : '' }} d-flex align-items-center justify-content-between">
												<span>Payment</span>
												@if(isset($adminNotificationCounts) && $adminNotificationCounts['payment_defaulters'] > 0)
													<span class="badge rounded-pill bg-danger sidebar-notification-badge" style="color: #ffffff !important; font-weight: 700 !important; background-color: #dc3545 !important;">{{ $adminNotificationCounts['payment_defaulters'] }}</span>
												@endif
											</a>
										</li>
									</ul>
								</li>
								<li class="submenu">
									<a href="javascript:void(0);" class="{{ request()->routeIs('admin.settings.*') ? 'active subdrop' : '' }}"><i class="ti ti-world fs-16 me-2"></i>
										<span>Web Settings</span><span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->routeIs('admin.settings.*') ? 'display: block;' : '' }}">
										<li>
											<a href="{{ route('admin.settings.google') }}" class="{{ request()->routeIs('admin.settings.google*') ? 'active' : '' }}">
												Google Calendar API
											</a>
										</li>
										<li>
											<a href="{{ route('admin.settings.demo') }}" class="{{ request()->routeIs('admin.settings.demo*') ? 'active' : '' }}">
												Demo Booking Settings
											</a>
										</li>
									</ul>
								</li>
								<li>
									<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="ti ti-logout fs-16 me-2"></i><span>Logout</span> </a>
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
			<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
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
	<!-- Cascading Dropdown Helper Routes & Script -->
	<script>
		window.RadicleRoutes = {
			cascadingGrades: "{{ route('api.cascading.grades') }}",
			cascadingSubjects: "{{ route('api.cascading.subjects') }}",
			cascadingFaculties: "{{ route('api.cascading.faculties') }}",
			studentByEnrollment: "{{ route('api.student.by-enrollment') }}"
		};
	</script>
	<script src="{{asset('js/cascading.js')}}"></script>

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
	</script>

	<!-- Common Confirmation & Delete Modal -->
	<div class="modal fade" id="commonDeleteModal" tabindex="-1" aria-labelledby="commonDeleteModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
			<div class="modal-content text-center p-3 border-0 shadow">
				<div class="modal-header border-0 pb-0 justify-content-end p-0 mb-1">
					<button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close">
						<i class="ti ti-x"></i>
					</button>
				</div>
				<div class="modal-body pt-0 pb-3">
					<div id="commonDeleteModalIconWrap" class="avatar avatar-xl rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; margin: 0 auto; background-color: #fee2e2;">
						<i id="commonDeleteModalIcon" class="ti ti-trash fs-26 text-danger"></i>
					</div>
					<h5 class="fw-bold mb-2 text-dark" id="commonDeleteModalLabel">Confirm Delete</h5>
					<p class="text-muted fs-13 mb-0" id="commonDeleteModalMessage">Are you sure you want to delete this item? This action cannot be undone.</p>
				</div>
				<form id="commonDeleteForm" method="POST" action="">
					@csrf
					<input type="hidden" name="_method" id="commonDeleteModalMethod" value="DELETE">
					<div class="d-flex align-items-center justify-content-center flex-nowrap gap-2 pb-2">
						<button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal" style="min-width: 100px;">Cancel</button>
						<button type="submit" class="btn btn-danger px-3 fw-semibold" id="commonDeleteModalConfirmBtn" style="min-width: 110px;">
							<i class="ti ti-trash me-1"></i> Yes, Delete
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Common Confirmation & Delete Modal Script -->
	<script type="text/javascript">
		(function () {
			let customConfirmCallback = null;

			// Global Javascript Helper for Custom Confirmations
			window.commonConfirm = function (options) {
				const deleteModal = document.getElementById('commonDeleteModal');
				if (!deleteModal) return;

				const bsModal = bootstrap.Modal.getOrCreateInstance(deleteModal);
				const titleEl = document.getElementById('commonDeleteModalLabel');
				const messageEl = document.getElementById('commonDeleteModalMessage');
				const confirmBtn = document.getElementById('commonDeleteModalConfirmBtn');
				const iconEl = document.getElementById('commonDeleteModalIcon');
				const iconWrap = document.getElementById('commonDeleteModalIconWrap');
				const form = document.getElementById('commonDeleteForm');

				if (titleEl) titleEl.textContent = options.title || 'Confirm Action';
				if (messageEl) messageEl.textContent = options.message || 'Are you sure you want to proceed?';
				if (confirmBtn) {
					confirmBtn.innerHTML = options.confirmText || '<i class="ti ti-check me-1"></i> Confirm';
					confirmBtn.className = options.confirmBtnClass ? `btn ${options.confirmBtnClass} px-3 fw-semibold` : 'btn btn-danger px-3 fw-semibold';
					confirmBtn.style.minWidth = '110px';
				}
				if (iconEl) {
					iconEl.className = (options.iconClass || 'ti ti-alert-triangle text-danger') + ' fs-26';
				}
				if (iconWrap) {
					iconWrap.style.backgroundColor = options.iconWrapBg || '#fee2e2';
				}

				customConfirmCallback = typeof options.onConfirm === 'function' ? options.onConfirm : null;

				if (form) {
					form.removeAttribute('action');
				}

				bsModal.show();
			};

			document.addEventListener('DOMContentLoaded', function () {
				const deleteModal = document.getElementById('commonDeleteModal');
				const form = document.getElementById('commonDeleteForm');

				if (form) {
					form.addEventListener('submit', function (event) {
						if (customConfirmCallback) {
							event.preventDefault();
							const cb = customConfirmCallback;
							customConfirmCallback = null;
							const bsModal = bootstrap.Modal.getInstance(deleteModal);
							if (bsModal) bsModal.hide();
							cb();
						}
					});
				}

				if (deleteModal) {
					deleteModal.addEventListener('show.bs.modal', function (event) {
						const button = event.relatedTarget;
						if (button) {
							customConfirmCallback = null;

							// Route name passed via data-route (recommended) with backward-compatibility for data-url
							const actionUrl = button.getAttribute('data-route') || button.getAttribute('data-url');
							const itemName = button.getAttribute('data-item-name');
							const message = button.getAttribute('data-message');
							const title = button.getAttribute('data-title');
							const confirmText = button.getAttribute('data-confirm-text');
							const btnClass = button.getAttribute('data-btn-class');
							const method = button.getAttribute('data-method') || 'DELETE';
							const iconClass = button.getAttribute('data-icon');

							const titleEl = document.getElementById('commonDeleteModalLabel');
							const messageEl = document.getElementById('commonDeleteModalMessage');
							const confirmBtn = document.getElementById('commonDeleteModalConfirmBtn');
							const methodInput = document.getElementById('commonDeleteModalMethod');
							const iconEl = document.getElementById('commonDeleteModalIcon');
							const iconWrap = document.getElementById('commonDeleteModalIconWrap');

							if (form && actionUrl) {
								form.setAttribute('action', actionUrl);
							}

							if (methodInput) {
								methodInput.value = method;
							}

							if (titleEl) {
								titleEl.textContent = title || 'Confirm Delete';
							}

							if (iconWrap) {
								iconWrap.style.backgroundColor = '#fee2e2';
							}

							if (iconEl) {
								iconEl.className = (iconClass || 'ti ti-trash text-danger') + ' fs-26';
							}

							if (confirmBtn) {
								confirmBtn.innerHTML = confirmText || '<i class="ti ti-trash me-1"></i> Yes, Delete';
								confirmBtn.className = btnClass ? `btn ${btnClass} px-3 fw-semibold` : 'btn btn-danger px-3 fw-semibold';
								confirmBtn.style.minWidth = '110px';
							}

							if (messageEl) {
								if (message) {
									messageEl.textContent = message;
								} else if (itemName) {
									messageEl.textContent = `Are you sure you want to delete "${itemName}"? This action cannot be undone.`;
								} else {
									messageEl.textContent = 'Are you sure you want to delete this item? This action cannot be undone.';
								}
							}
						}
					});
				}

				// Global listener to replace inline confirm attributes on forms
				document.addEventListener('submit', function (e) {
					const targetForm = e.target;
					if (targetForm && targetForm.matches('form[data-confirm]')) {
						e.preventDefault();
						const confirmMessage = targetForm.getAttribute('data-confirm');
						const confirmTitle = targetForm.getAttribute('data-confirm-title') || 'Confirm Action';
						const confirmBtnText = targetForm.getAttribute('data-confirm-btn') || '<i class="ti ti-trash me-1"></i> Yes, Proceed';
						const confirmBtnClass = targetForm.getAttribute('data-confirm-btn-class') || 'btn-danger';

						window.commonConfirm({
							title: confirmTitle,
							message: confirmMessage,
							confirmText: confirmBtnText,
							confirmBtnClass: confirmBtnClass,
							onConfirm: function () {
								targetForm.removeAttribute('data-confirm');
								targetForm.submit();
							}
						});
					}
				});
			});
		})();

		// Global Modal Stacking Context Fix:
		// Any modal triggered from within a table, sticky column, or card is moved to document.body
		// so that Bootstrap's .modal-backdrop never renders over the modal.
		document.addEventListener('show.bs.modal', function (event) {
			const modal = event.target;
			if (modal && modal.classList.contains('modal') && modal.parentElement !== document.body) {
				if (modal.id) {
					const stale = document.body.querySelector(':scope > #' + modal.id);
					if (stale && stale !== modal) {
						stale.remove();
					}
				}
				document.body.appendChild(modal);
			}
		});
	</script>
	@yield('scripts')
	@stack('scripts')
</body>
</html>