<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<!--begin::Head-->
	<head>

		<!-- Google tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-B2WHJWRJ8H"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-B2WHJWRJ8H');
		</script>

		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1724034659765109"
     		crossorigin="anonymous"></script>


		<!-- Country Meta -->
		<meta name="country-code" content="{{ country_code() }}" />
		<meta name="country-name" content="{{ country_name() }}" />
		
		<title>{{ config('app.name', 'JobMatch') }} - @yield('title', country_name() . ' - Find Your Best Talent')</title>
		<meta charset="utf-8" />

		<meta name="description" content="@yield('meta_description', country_name() . '\'s leading job posting platform with AI-powered CV screening, professional rewriting services, and WhatsApp integration for seamless hiring in ' . country_name() . '.')" />
		<meta name="keywords" content="@yield('keywords', 'jobs ' . strtolower(country_name()) . ', recruitment, AI hiring, CV review, job posting, talent matching, ' . strtolower(country_name()) . ' jobs, career opportunities')" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		
		<!-- Open Graph -->
		@php
			// Absolute URL helper for share images (WhatsApp/Facebook ignore relative URLs)
			$__abs = function ($u) {
				if (empty($u)) return null;
				if (\Illuminate\Support\Str::startsWith($u, ['http://', 'https://'])) return $u;
				if (\Illuminate\Support\Str::startsWith($u, '//')) return 'https:' . $u;
				return url(ltrim($u, '/'));
			};

			$__ogTitle = trim($__env->yieldContent('og_title'))       ?: (config('app.name', 'JobMatch') . ' - ' . country_name());
			$__ogDesc  = trim($__env->yieldContent('og_description')) ?: ('Find the best jobs and talent in ' . country_name() . '. Post jobs, hire candidates, and grow your career with AI-powered matching.');
			$__ogUrl   = trim($__env->yieldContent('og_url'))         ?: trim($__env->yieldContent('canonical')) ?: url('/');
			$__ogImage = trim($__env->yieldContent('og_image'))       ?: ($__abs(country_logo()) ?: $__abs(country_favicon()));
			$__ogAlt   = trim($__env->yieldContent('og_image_alt'))   ?: config('app.name', 'JobMatch');
			$__twCard  = trim($__env->yieldContent('twitter_card'))   ?: 'summary_large_image';
			$__canon   = trim($__env->yieldContent('canonical'))      ?: trim($__env->yieldContent('canonical_url')) ?: url('/');
		@endphp

		<!-- Open Graph -->
		<meta property="og:locale" content="en_{{ country_code() }}" />
		<meta property="og:type" content="@yield('og_type', 'website')" />
		<meta property="og:site_name" content="{{ config('app.name', 'JobMatch') }}" />
		<meta property="og:title" content="{{ $__ogTitle }}" />
		<meta property="og:description" content="{{ $__ogDesc }}" />
		<meta property="og:url" content="{{ $__ogUrl }}" />
		<meta property="og:image" content="{{ $__ogImage }}" />
		<meta property="og:image:secure_url" content="{{ $__ogImage }}" />
		<meta property="og:image:alt" content="{{ $__ogAlt }}" />

		<!-- Twitter Cards -->
		<meta name="twitter:card" content="{{ $__twCard }}" />
		<meta name="twitter:title" content="{{ trim($__env->yieldContent('twitter_title')) ?: $__ogTitle }}" />
		<meta name="twitter:description" content="{{ trim($__env->yieldContent('twitter_description')) ?: $__ogDesc }}" />
		<meta name="twitter:image" content="{{ trim($__env->yieldContent('twitter_image')) ?: $__ogImage }}" />
		<meta name="twitter:image:alt" content="{{ trim($__env->yieldContent('twitter_image_alt')) ?: $__ogAlt }}" />

		<!-- Canonical -->
		<link rel="canonical" href="{{ $__canon }}" />
		
		<!-- Twitter Cards -->
		<meta name="twitter:card" content="summary_large_image" />
		<meta name="twitter:title" content="{{ config('app.name', 'JobMatch') }} - {{ country_name() }}" />
		<meta name="twitter:description" content="@yield('twitter_description', 'Find jobs and talent in ' . country_name() . '. Post jobs, hire candidates, and grow your career with AI-powered matching.')" />
		<meta name="twitter:image" content="{{ country_logo() }}" />
		
		<!-- Canonical -->
		<link rel="canonical" href="@yield('canonical_url', url('/'))" />
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta name="user-logged-in" content="{{ session()->has('user') && session()->has('access_token') ? 'true' : 'false' }}">
		
		<meta name="user-name" content="{{ session('user.full_name') ?? '' }}">
		<meta name="user-email" content="{{ session('user.email') ?? '' }}">

		<!-- Favicon -->
		<link rel="shortcut icon" href="{{ country_favicon() }}" />
		<link rel="apple-touch-icon" href="{{ country_favicon() }}" />

		<!-- Hreflang Tags -->
		@if(count(all_countries()) > 0)
			@foreach(all_countries() as $country)
				@if(isset($country['code']) && isset($country['domain']))
					<link rel="alternate" hreflang="en-{{ strtoupper($country['code']) }}" 
						  href="{{ str_replace(config('app.country_domain'), $country['domain'], url('/')) }}" />
				@endif
			@endforeach
			<link rel="alternate" hreflang="x-default" href="{{ url('/') }}" />
		@endif

		<!--begin::Fonts(mandatory for all pages)-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<!--end::Fonts-->

		<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
		<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
		<!--end::Global Stylesheets Bundle-->

		@stack('styles')

        <!-- DataTables CSS -->
        <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/plugins/custom/select2/select2.bundle.css') }}" rel="stylesheet" />

		<script>
			// Frame-busting to prevent site from being loaded within a frame without permission
			if (window.top != window.self) { 
				window.top.location.replace(window.self.location.href); 
			}
		</script>

		<style>
			.jp-inline-filter-bar{ padding:0; }

			.jp-search-input{ display:flex; align-items:center; gap:8px; height:36px; padding:0 10px; background:var(--jp-bg-soft); border:1px solid var(--jp-line); border-radius:8px; transition:.15s; }
			.jp-search-input i{ color:var(--jp-muted); flex-shrink:0; }
			.jp-search-input input{ border:none; background:transparent; outline:none; width:100%; height:100%; font-size:.82rem; color:var(--jp-ink); }
			.jp-search-input:focus-within{ border-color:var(--jp-teal); background:#fff; }

			.jp-select{ width:100%; height:36px; padding:0 10px; border:1px solid var(--jp-line); border-radius:8px; background:var(--jp-bg-soft); color:var(--jp-ink); font-size:.8rem; font-weight:600; transition:.15s; }
			.jp-select:focus{ outline:none; border-color:var(--jp-teal); background:#fff; }

			.jp-filter-submit{ width:36px; height:36px; flex-shrink:0; border:none; border-radius:8px; background:var(--jp-teal); color:#fff; display:flex; align-items:center; justify-content:center; transition:.15s; }
			.jp-filter-submit:hover{ background:#028f76; }

			.select2-container .select2-selection--single{ height:36px !important; border:1px solid var(--jp-line) !important; border-radius:8px !important; background:var(--jp-bg-soft) !important; display:flex; align-items:center; }
			.select2-container .select2-selection--single .select2-selection__rendered{ color:var(--jp-ink); font-size:.8rem; font-weight:600; padding-left:10px; line-height:34px !important; }
			.select2-container .select2-selection--single .select2-selection__arrow{ height:34px; }
			.select2-container--default.select2-container--open .select2-selection--single{ border-color:var(--jp-teal) !important; }
			.select2-dropdown{ border-color:var(--jp-line) !important; border-radius:8px !important; overflow:hidden; }
			.select2-results__option--highlighted[aria-selected]{ background:var(--jp-teal) !important; color:#fff !important; }
			.select2-container--default .select2-selection--single .select2-selection__arrow b{ border-color:var(--jp-muted) transparent transparent transparent !important; }
		</style>
		
		<style>
			/* ============================================================
			NAVIGATION DROPDOWNS - Categories & Locations (Shared Styles)
			============================================================ */

			/* ----- Shared Base Styles ----- */
			.jp-nav-categories summary,
			.jp-nav-locations summary {
				cursor: pointer;
				list-style: none;
			}
			.jp-nav-categories summary::-webkit-details-marker,
			.jp-nav-locations summary::-webkit-details-marker {
				display: none;
			}
			.jp-nav-categories summary svg,
			.jp-nav-locations summary svg {
				transition: .15s;
			}
			.jp-nav-categories[open] summary svg,
			.jp-nav-locations[open] summary svg {
				transform: rotate(180deg);
			}

			.jp-nav-categories-panel,
			.jp-nav-locations-panel {
				display: flex;
				flex-direction: column;
				border-radius: 4px;
				overflow: hidden;
			}

			/* ----- Desktop: hover-based dropdown (shared) ----- */
			@media (min-width: 992px) {
				.jp-nav-categories-mobile,
				.jp-nav-locations-mobile {
					display: none !important;
				}

				.jp-nav-categories-desktop,
				.jp-nav-locations-desktop {
					position: relative;
					display: block;
				}

				.jp-nav-categories-desktop .jp-nav-categories-panel,
				.jp-nav-locations-desktop .jp-nav-locations-panel {
					position: absolute;
					top: 100%;
					left: 0;
					min-width: 240px;
					max-height: 360px;
					overflow-y: auto;
					background: #fff;
					border: 1px solid rgba(15, 27, 45, 0.08);
					border-radius: 4px !important;
					box-shadow: 0 16px 34px rgba(11, 28, 46, 0.12);
					padding: 8px;
					z-index: 110;
					margin-top: 6px;
					opacity: 0;
					visibility: hidden;
					transform: translateY(-6px);
					transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
				}

				/* Show dropdown on hover */
				.jp-nav-categories-desktop:hover .jp-nav-categories-panel,
				.jp-nav-locations-desktop:hover .jp-nav-locations-panel {
					opacity: 1;
					visibility: visible;
					transform: translateY(0);
				}

				/* Keep dropdown open when hovering over it */
				.jp-nav-categories-panel:hover,
				.jp-nav-locations-panel:hover {
					opacity: 1 !important;
					visibility: visible !important;
					transform: translateY(0) !important;
				}

				/* Hover effect on the trigger text */
				.jp-nav-categories-desktop > span:hover,
				.jp-nav-locations-desktop > span:hover {
					color: var(--jp-teal, #03A588);
				}

				.jp-nav-categories-desktop > span,
				.jp-nav-locations-desktop > span {
					display: inline-flex;
					align-items: center;
					gap: 4px;
					cursor: pointer;
				}
			}

			/* ----- Mobile: details-based native dropdown (shared) ----- */
			@media (max-width: 991.98px) {
				.jp-nav-categories-desktop,
				.jp-nav-locations-desktop {
					display: none !important;
				}

				.jp-nav-categories-mobile,
				.jp-nav-locations-mobile {
					display: block !important;
				}

				.jp-nav-categories-panel,
				.jp-nav-locations-panel {
					padding: 4px 0 4px 16px;
					border-radius: 4px;
				}
			}

			/* ----- Link styling (shared) ----- */
			.jp-nav-categories-panel a,
			.jp-nav-locations-panel a {
				padding: 9px 14px;
				border-radius: 4px;
				color: #33475B;
				font-size: .88rem;
				font-weight: 600;
				text-decoration: none;
				cursor: pointer;
				transition: background 0.15s ease, color 0.15s ease;
				display: flex;
				align-items: center;
				justify-content: space-between;
			}

			.jp-nav-categories-panel a:hover,
			.jp-nav-locations-panel a:hover {
				background: #F4F8F7;
				color: #03A588;
			}

			/* ----- Icon styling ----- */
			.jp-nav-categories-panel a .ki-duotone,
			.jp-nav-locations-panel a .ki-duotone {
				font-size: 1.1rem;
				flex-shrink: 0;
			}
			.jp-nav-categories-panel a .text-warning {
				color: #f1c40f !important;
			}
			.jp-nav-locations-panel a .text-teal {
				color: var(--jp-teal, #03A588) !important;
			}

			/* ----- Badge styling (shared) ----- */
			.jp-nav-categories-panel a .badge,
			.jp-nav-locations-panel a .badge {
				font-size: 10px;
				padding: 2px 8px;
				font-weight: 600;
				flex-shrink: 0;
				margin-left: 8px;
				min-width: 20px;
				text-align: center;
			}

			/* ----- Scrollbar styling (shared) ----- */
			.jp-nav-categories-panel::-webkit-scrollbar,
			.jp-nav-locations-panel::-webkit-scrollbar {
				width: 4px;
			}
			.jp-nav-categories-panel::-webkit-scrollbar-track,
			.jp-nav-locations-panel::-webkit-scrollbar-track {
				background: transparent;
			}
			.jp-nav-categories-panel::-webkit-scrollbar-thumb,
			.jp-nav-locations-panel::-webkit-scrollbar-thumb {
				background: rgba(15, 27, 45, 0.15);
				border-radius: 4px;
			}
			.jp-nav-categories-panel::-webkit-scrollbar-thumb:hover,
			.jp-nav-locations-panel::-webkit-scrollbar-thumb:hover {
				background: rgba(15, 27, 45, 0.25);
			}

			/* ----- Empty state (shared) ----- */
			.jp-nav-categories-empty,
			.jp-nav-locations-empty {
				padding: 9px 14px;
				color: #94A3B8;
				font-size: .85rem;
			}

			/* ----- Active state for the nav link ----- */
			.jp-nav-categories .menu-link.active,
			.jp-nav-locations .menu-link.active {
				color: var(--jp-teal, #03A588) !important;
			}
		</style>

		<style>
			/* ─── WhatsApp Float ──────────────────────────────────── */
			.jp-wa-float {
				position: fixed;
				bottom: 24px;
				right: 24px;
				z-index: 1040;
				width: 48px;
				height: 48px;
				border-radius: 50%;
				background: #25D366;
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				box-shadow: 0 2px 4px rgba(0, 0, 0, 0.12);
				transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
				text-decoration: none;
			}
			.jp-wa-float--left {
				left: 24px;
				right: auto;
			}
			.jp-wa-float svg {
				width: 24px;
				height: 24px;
				display: block;
			}
			.jp-wa-float:hover {
				color: #fff;
				background: #1ebe5b;
				transform: translateY(-3px) scale(1.04);
				box-shadow: 0 12px 26px rgba(37, 211, 102, 0.45), 0 4px 10px rgba(0, 0, 0, 0.18);
			}
			.jp-wa-float:active {
				transform: translateY(-1px) scale(0.98);
			}
		</style>


	</head>
	<!--end::Head-->

	<!--begin::Body-->
	<body id="kt_body" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" class="bg-body position-relative app-blank">
		<!--begin::Theme mode setup on page load-->
		<script>
			var defaultThemeMode = "light";
			var themeMode;
			if (document.documentElement) {
				if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
					themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
				} else {
					if (localStorage.getItem("data-bs-theme") !== null) {
						themeMode = localStorage.getItem("data-bs-theme");
					} else {
						themeMode = defaultThemeMode;
					}
				}
				if (themeMode === "system") {
					themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
				}
				document.documentElement.setAttribute("data-bs-theme", themeMode);
			}
		</script>
		<!--end::Theme mode setup on page load-->

		<!--begin::Root-->
		<div class="d-flex flex-column flex-root" id="kt_app_root">
			<!--begin::Header-->
			@include('layouts.header')
			<!--end::Header-->


			<!--begin::Main Content-->
			@yield('content')
			<!--end::Main Content-->

			@include('jobs.partials.otp-modal')

			<!--begin::Footer-->
			@include('layouts.footer')
			<!--end::Footer-->

			<!--begin::Scrolltop-->
			<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
				<i class="ki-duotone ki-arrow-up">
					<span class="path1"></span>
					<span class="path2"></span>
				</i>
			</div>
			<!--end::Scrolltop-->

			<!--begin::WhatsApp Float-->
			<a href="{{ route('social-media.featured') }}"
			class="jp-wa-float jp-wa-float--left"
			title="Connect with us on social media"
			aria-label="Open our social media page">
				<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
					<path d="M17.6 6.32A8.86 8.86 0 0 0 12.02 3.5c-4.87 0-8.83 3.94-8.83 8.79 0 1.55.41 3.06 1.19 4.39L3.2 21l4.44-1.16a8.9 8.9 0 0 0 4.37 1.12h.01c4.87 0 8.83-3.94 8.83-8.79a8.7 8.7 0 0 0-2.25-5.85Zm-5.58 13.5h-.01c-1.36 0-2.7-.36-3.86-1.05l-.28-.16-2.87.75.77-2.79-.18-.29a7.3 7.3 0 0 1-1.13-3.9c0-4.03 3.3-7.32 7.36-7.32a7.3 7.3 0 0 1 5.2 2.15 7.24 7.24 0 0 1 2.16 5.17c0 4.03-3.3 7.32-7.36 7.32Zm4.03-5.48c-.22-.11-1.3-.64-1.5-.71-.2-.07-.35-.11-.5.11s-.58.71-.71.86-.26.16-.48.05a6.03 6.03 0 0 1-1.77-1.09 6.6 6.6 0 0 1-1.22-1.52c-.13-.22 0-.34.1-.45.1-.1.22-.26.33-.39.11-.13.15-.22.22-.37.07-.15.04-.28-.02-.39-.06-.11-.5-1.2-.68-1.65-.18-.43-.36-.37-.5-.38h-.43c-.15 0-.39.06-.6.28-.2.22-.79.77-.79 1.87 0 1.1.81 2.17.92 2.32.11.15 1.6 2.44 3.87 3.42.54.23.96.37 1.29.48.54.17 1.03.15 1.42.09.43-.06 1.3-.53 1.49-1.04.18-.51.18-.94.13-1.03-.05-.09-.2-.15-.42-.26Z"/>
				</svg>
			</a>
			<!--end::WhatsApp Float-->
		</div>
		<!--end::Root-->

		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
		<!--end::Global Javascript Bundle-->

		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="{{ asset('assets/plugins/custom/fslightbox/fslightbox.bundle.js') }}"></script>
		<script src="{{ asset('assets/plugins/custom/typedjs/typedjs.bundle.js') }}"></script>
		<!--end::Vendors Javascript-->

		<!--begin::Custom Javascript(used for this page only)-->
		<script src="{{ asset('assets/js/custom/landing.js') }}"></script>
		<script src="{{ asset('assets/js/custom/pages/pricing/general.js') }}"></script>
		<!--end::Custom Javascript-->

		<!-- Select2 JS -->
		<script src="{{ asset('assets/plugins/custom/select2/select2.bundle.js') }}"></script>

		<!-- SweetAlert2 (for better alerts) -->
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

		
		@include('jobs.partials.otp-modal-script')
		@stack('scripts')
	</body>
	<!--end::Body-->
</html>