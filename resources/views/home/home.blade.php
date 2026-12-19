@extends('layouts.app')

@section('title', 'Hire Top Talent & Find Your Next Job — AI CV Shortlisting & Recruitment in ' . country_name())

@section('meta_description', country_name() . '\'s leading AI-powered job portal. Employers get AI CV shortlisting, a full applicant tracking system, and verified talent. Job seekers get AI-matched roles, CV review, cover letters and WhatsApp job alerts.')

@section('keywords', 'jobs in ' . strtolower(country_name()) . ', recruitment ' . strtolower(country_name()) . ', AI CV shortlisting, bulk CV screening, CV shortlisting software, ATS ' . strtolower(country_name()) . ', applicant tracking system, CV review, job posting, talent matching, blue-collar jobs, casual jobs, ' . strtolower(country_name()) . ' careers')

@section('og_title', 'AI CV Shortlisting & Recruitment Platform in ' . country_name())

@section('og_description', 'Screen hundreds of CVs in minutes with AI. Rank, score, and shortlist candidates against any job description — plus a full ATS and CV database for employers in ' . country_name() . '.')

@section('twitter_title', 'AI CV Shortlisting & Recruitment in ' . country_name())

@section('twitter_description', 'Screen hundreds of CVs in minutes with AI. Rank, score, and shortlist candidates against any job description — plus a full ATS for employers in ' . country_name() . '.')

@push('styles')
<style>
	:root{
		--jp-navy: #0B1C2E;
		--jp-navy-2: #13273D;
		--jp-green: #20AA3E;
		--jp-teal: #03A588;
		--jp-gradient: linear-gradient(135deg, #20AA3E 0%, #03A588 100%);
		--jp-ink: #0F1B2D;
		--jp-muted: #64748B;
		--jp-bg-soft: #F4F8F7;
		--jp-line: rgba(15,27,45,0.08);
	}

	/* Page guard: nothing inside may cause sideways scroll */
	/* clip (not hidden) so vertical overhang, like the CTA banner, is never cut off */
	.jp-page{ overflow-x:clip; width:100%; max-width:100%; }
	.jp-page *, .jp-page *::before, .jp-page *::after{ box-sizing:border-box; }
	.jp-page img{ max-width:100%; }
	.jp-page h1, .jp-page h2, .jp-page h3, .jp-page h5, .jp-page p, .jp-page li{ overflow-wrap:anywhere; }

	/* Hero */
	.jp-hero{ background: radial-gradient(120% 140% at 15% 0%, #16304A 0%, var(--jp-navy) 55%, #081420 100%); position:relative; overflow:hidden; }
	.jp-hero::after{ content:""; position:absolute; inset:0; background-image:
		linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
		linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
		background-size: 42px 42px; mask-image: linear-gradient(to bottom, black, transparent 75%); -webkit-mask-image: linear-gradient(to bottom, black, transparent 75%); pointer-events:none; }
	.jp-eyebrow{ display:inline-flex; align-items:center; gap:8px; padding:6px 16px; border-radius:50px; max-width:100%; font-size:12.5px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; line-height:1.4; color:#BFF7D2; background:rgba(32,170,62,0.14); border:1px solid rgba(32,170,62,0.35); }
	.jp-hero h1{ font-size:clamp(1.9rem, 6.2vw, 2.55rem); line-height:1.15; font-weight:800; color:#fff; letter-spacing:-0.01em; }
	.jp-hero h1 span{ background:var(--jp-gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
	.jp-hero p.lead{ color:#B9C6D6; font-size:1.08rem; max-width:520px; }
	.jp-btn-primary{ background:var(--jp-gradient); border:none; color:#fff; font-weight:700; padding:13px 26px; border-radius:10px; box-shadow:0 10px 24px rgba(3,165,136,0.28); }
	.jp-btn-primary:hover{ color:#fff; filter:brightness(1.06); transform:translateY(-1px); }
	.jp-btn-ghost{ background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.18); color:#fff; font-weight:700; padding:13px 26px; border-radius:10px; }
	.jp-btn-ghost:hover{ background:rgba(255,255,255,0.12); color:#fff; }

	/* Signature: WhatsApp alert mockup */
	.jp-phone{ background:#fff; border-radius:22px; box-shadow:0 30px 60px rgba(0,0,0,0.35); border:1px solid rgba(255,255,255,0.08); overflow:hidden; max-width:340px; margin-left:auto; }
	.jp-phone-head{ background:var(--jp-gradient); padding:14px 16px; display:flex; align-items:center; gap:10px; color:#fff; }
	.jp-phone-head .dot{ width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; font-weight:800; }
	.jp-phone-body{ background:#E9EEF1; padding:16px; min-height:290px; }
	.jp-bubble{ background:#fff; border-radius:12px; padding:12px 14px; font-size:13.5px; color:#1c2b3a; box-shadow:0 1px 2px rgba(0,0,0,0.06); margin-bottom:10px; max-width:88%; }
	.jp-bubble.me{ background:#DCF8C6; margin-left:auto; }
	.jp-bubble .tag{ display:inline-block; font-size:10.5px; font-weight:700; color:var(--jp-teal); background:rgba(3,165,136,0.1); padding:2px 8px; border-radius:20px; margin-bottom:6px; }
	.jp-bubble .job-title{ font-weight:700; }
	.jp-bubble .meta{ color:var(--jp-muted); font-size:12px; }

	/* Stat strip */
	.jp-stat-strip-wrap{ margin-top: 24px; position: relative; z-index: 3; }
	@media (min-width: 992px){ .jp-stat-strip-wrap{ margin-top: -40px; } }
	.jp-stat-strip{ background:#fff; border-radius:18px; box-shadow:0 20px 50px rgba(11,28,46,0.10); border:1px solid var(--jp-line); }
	.jp-stat-strip .stat-num{ font-weight:800; font-size:1.7rem; color:var(--jp-ink); }
	.jp-stat-strip .stat-num span{ color:var(--jp-teal); }
	.jp-stat-strip .stat-label{ color:var(--jp-muted); font-size:.85rem; font-weight:600; }

	/* Section heading */
	.jp-kicker{ color:var(--jp-teal); font-weight:800; letter-spacing:.08em; text-transform:uppercase; font-size:12.5px; }
	.jp-h2{ font-size:clamp(1.5rem, 5vw, 2rem); font-weight:800; color:var(--jp-ink); letter-spacing:-0.01em; line-height:1.2; }
	.jp-sub{ color:var(--jp-muted); font-size:1.02rem; }

	/* Audience cards */
	.jp-audience{ border-radius:20px; padding:36px; height:100%; border:1px solid var(--jp-line); }
	.jp-audience.seekers{ background:linear-gradient(180deg, #F1FAF8 0%, #FFFFFF 60%); }
	.jp-audience.employers{ background:linear-gradient(180deg, var(--jp-navy) 0%, var(--jp-navy-2) 100%); color:#fff; }
	.jp-audience .icon-badge{ width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:18px; }
	.jp-audience.seekers .icon-badge{ background:var(--jp-gradient); color:#fff; }
	.jp-audience.employers .icon-badge{ background:rgba(255,255,255,0.1); color:#5EE29B; border:1px solid rgba(255,255,255,0.14); }
	.jp-check-list{ list-style:none; padding:0; margin:22px 0 26px; }
	.jp-check-list li{ display:flex; align-items:flex-start; gap:10px; padding:7px 0; font-weight:600; font-size:.96rem; line-height:1.45; }
	.jp-check-list li > span{ min-width:0; flex:1 1 auto; }
	.jp-check-list li i{ flex:0 0 auto; color:var(--jp-teal); margin-top:2px; }
	.jp-audience.seekers .jp-check-list li{ color:#243244; }
	.jp-audience.employers .jp-check-list li{ color:#DCE6EF; }
	.jp-audience.employers .jp-check-list li i{ color:#5EE29B; }
	.jp-check-list li small{ display:block; font-weight:500; opacity:.8; margin-top:2px; font-size:.86rem; }

	/* Service tiles */
	.jp-service{ border:1px solid var(--jp-line); border-radius:16px; padding:26px 22px; height:100%; background:#fff; transition:.25s; }
	.jp-service:hover{ transform:translateY(-4px); box-shadow:0 16px 34px rgba(11,28,46,0.08); border-color:transparent; }
	.jp-service .icon-sq{ width:44px; height:44px; border-radius:12px; background:var(--jp-bg-soft); color:var(--jp-teal); display:flex; align-items:center; justify-content:center; margin-bottom:14px; font-size:19px; }

	/* Featured jobs */
	.jp-job-card{ border:1px solid var(--jp-line); border-radius:16px; padding:22px; background:#fff; height:100%; transition:.25s; min-width:0; }
	.jp-job-card:hover{ transform:translateY(-3px); box-shadow:0 14px 30px rgba(11,28,46,0.08); }
	.jp-job-card.featured{ border-left:4px solid var(--jp-green); }
	.jp-logo-sq{ width:56px; height:56px; border-radius:12px; background:#fff; border:1px solid var(--jp-line); display:flex; align-items:center; justify-content:center; font-weight:800; color:var(--jp-teal); overflow:hidden; flex:0 0 auto; padding:5px; }
	/* contain = the whole logo is always visible, scaled down to fit (never cropped) */
	.jp-logo-sq img{ width:100%; height:100%; object-fit:contain; object-position:center; display:block; }
	.jp-pill{ background:var(--jp-bg-soft); color:#3B5166; font-size:11.5px; font-weight:700; padding:4px 10px; border-radius:20px; }
	.jp-pill-featured{ background:#E7F1FB; color:#1D6FCC; border:1px solid rgba(29,111,204,0.15); font-size:11px; font-weight:700; padding:4px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:4px; }

	/* CTA banner */
	.jp-cta-wrap{ position:relative; z-index:2; margin-top:2.5rem; margin-bottom:-5rem; }
	.jp-cta-banner{ background:linear-gradient(90deg, #20AA3E 0%, #03A588 100%); border-radius:22px; padding:2rem; display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap; box-shadow:0 20px 50px rgba(11,28,46,0.15); }
	.jp-cta-banner .cta-text{ flex:1 1 320px; min-width:0; }
	.jp-cta-banner .cta-actions{ display:flex; gap:12px; flex-wrap:wrap; flex:0 0 auto; }
	@media (min-width: 992px){
		.jp-cta-banner{ padding:3rem; }
	}

	/* ===== Mobile ===== */
	@media (max-width: 767.98px){
		.jp-eyebrow{ font-size:11px; padding:6px 12px; letter-spacing:.03em; }
		.jp-hero p.lead{ font-size:1rem; }
		.jp-hero .jp-btn-primary, .jp-hero .jp-btn-ghost{ width:100%; justify-content:center; text-align:center; }
		.jp-audience{ padding:24px 20px; border-radius:16px; }
		.jp-audience .btn{ width:100%; }
		.jp-service{ padding:20px 16px; }
		.jp-stat-strip .stat-num{ font-size:1.4rem; }
		.jp-cta-banner{ padding:1.5rem 1.25rem; border-radius:18px; }
		.jp-cta-banner .cta-actions{ width:100%; flex-direction:column; }
		.jp-cta-banner .cta-actions .btn{ width:100%; }
		.jp-job-card{ padding:18px; }
	}


	/* Shortlisting mock */
	.jp-shortlist-mock{
		background:#fff; border-radius:18px;
		box-shadow:0 20px 50px rgba(11,28,46,0.10);
		border:1px solid var(--jp-line);
		overflow:hidden; max-width:520px; margin-left:auto;
	}
	.mock-head{
		background:linear-gradient(180deg,#F1FAF8 0%, #FFFFFF 100%);
		border-bottom:1px solid var(--jp-line);
		padding:16px 20px;
	}
	.mock-avatar{
		width:40px; height:40px; border-radius:10px;
		background:var(--jp-gradient); color:#fff;
		display:flex; align-items:center; justify-content:center;
		font-weight:800; font-size:0.9rem;
	}
	.mock-body{ padding:8px 12px 16px; }
	.mock-row{
		display:flex; align-items:center; gap:12px;
		padding:12px 10px;
		border-radius:10px;
		transition:background .15s;
	}
	.mock-row + .mock-row{ margin-top:2px; }
	.mock-row.top{ background:#F1FAF8; }
	.mock-rank{
		width:24px; height:24px; border-radius:50%;
		background:var(--jp-bg-soft); color:var(--jp-muted);
		display:flex; align-items:center; justify-content:center;
		font-weight:700; font-size:0.78rem; flex-shrink:0;
	}
	.mock-row.top .mock-rank{ background:var(--jp-gradient); color:#fff; }
	.mock-score{
		width:44px; height:32px; border-radius:8px;
		display:flex; align-items:center; justify-content:center;
		font-weight:800; font-size:0.9rem;
		flex-shrink:0;
	}
	.mock-score.success{ background:#E9F9EF; color:#1E9E4C; }
	.mock-score.primary{ background:#E7F1FB; color:#1D6FCC; }
	.mock-score.warning{ background:#FFF6E0; color:#B8860B; }
	.mock-score.danger{ background:#FEECEC; color:#C0392B; }
	.min-w-0{ min-width:0; }

	@media (max-width: 991.98px){
		.jp-shortlist-mock{ margin-left:0; margin-top:8px; }
	}
</style>

<style>
	/* Service tile: icon and title on one line */
	.jp-service{ padding:24px 20px; }
	.jp-service-head{ display:flex; align-items:center; gap:12px; margin-bottom:12px; }
	.jp-service .icon-sq{ margin-bottom:0; flex:0 0 auto; width:42px; height:42px; }
	.jp-service-title{ font-weight:700; margin:0; font-size:1rem; line-height:1.3; min-width:0; overflow-wrap:anywhere; }

	@media (min-width: 992px){
		.jp-service{ padding:22px 16px; }
		.jp-service-head{ gap:10px; }
		.jp-service .icon-sq{ width:40px; height:40px; }
		.jp-service-title{ font-size:.95rem; }
	}

	@media (max-width: 575.98px){
		.jp-service{ padding:16px 14px; }
		.jp-service-head{ gap:10px; margin-bottom:8px; }
		.jp-service .icon-sq{ width:36px; height:36px; }
		.jp-service-title{ font-size:.92rem; }
	}
</style>
@endpush

@section('content')
<div class="jp-page">

<!-- ====================== HERO ====================== -->
<div class="jp-hero pt-10 pt-lg-15 pb-20 pb-lg-25">
	<div class="container position-relative">
		<div class="row align-items-center gy-8 gx-lg-12">
			<div class="col-lg-6">
				<span class="jp-eyebrow mb-5"><i class="ki-duotone ki-abstract-14 fs-6"><span class="path1"></span><span class="path2"></span></i> <span>AI-powered job search &amp; hiring, built for {{ country_name() }}</span></span>
				<h1 class="mt-5 mb-5">Every great hire starts with the right <span>match</span></h1>
				<p class="lead mb-8">One platform for job seekers and employers: AI matching, expert CV review, auto-generated cover letters, a full applicant tracking system, and job alerts delivered straight to WhatsApp.</p>
				<div class="d-flex flex-column flex-sm-row flex-wrap gap-3">
					<a href="{{ route('jobs.index') }}" class="btn jp-btn-primary"><i class="ki-duotone ki-magnifier fs-4 me-1"></i> Find a Job</a>
					<a href="{{ route('register') }}?as=employer" class="btn jp-btn-ghost"><i class="ki-duotone ki-briefcase fs-4 me-1"><span class="path1"></span><span class="path2"></span></i> Post a Job</a>
				</div>
				<div class="d-flex align-items-center gap-6 mt-10 flex-wrap opacity-75">
					<img src="{{ asset('assets/media/svg/brand-logos/fujifilm.svg') }}" class="mh-20px" alt="" />
					<img src="{{ asset('assets/media/svg/brand-logos/vodafone.svg') }}" class="mh-20px" alt="" />
					<img src="{{ asset('assets/media/svg/brand-logos/kpmg.svg') }}" class="mh-20px" alt="" />
					<img src="{{ asset('assets/media/svg/brand-logos/aon.svg') }}" class="mh-20px" alt="" />
				</div>
			</div>

			<div class="col-lg-6 d-none d-lg-block">
				<div class="jp-phone">
					<div class="jp-phone-head">
						<div class="dot"><i class="ki-duotone ki-abstract-14 fs-3"><span class="path1"></span><span class="path2"></span></i></div>
						<div>
							<div class="fw-bold fs-6">{{ app_name() }} Alerts</div>
							<div class="fs-8 opacity-75">via WhatsApp</div>
						</div>
					</div>
					<div class="jp-phone-body">
						<div class="jp-bubble">
							<span class="tag">New Match · 96%</span>
							<div class="job-title">Warehouse Supervisor</div>
							<div class="meta">Coles Group · Western Sydney · $34/hr</div>
						</div>
						<div class="jp-bubble me">Yes please, send the application link 🙌</div>
						<div class="jp-bubble">
							<span class="tag">Easy Apply</span>
							<div class="job-title">Registered Nurse — Casual</div>
							<div class="meta">St Vincent's Health · Melbourne</div>
						</div>
						<div class="jp-bubble">Your CV was reviewed — 3 quick edits will boost your match score. Reply "review" to see them.</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ====================== STAT STRIP ====================== -->
<div class="container jp-stat-strip-wrap">
	<div class="jp-stat-strip py-8 px-4 px-lg-10">
		<div class="row text-center gy-4">
			<div class="col-6 col-lg-3">
				<div class="stat-num">50K<span>+</span></div>
				<div class="stat-label">Active Candidates</div>
			</div>
			<div class="col-6 col-lg-3">
				<div class="stat-num">15K<span>+</span></div>
				<div class="stat-label">Jobs Posted</div>
			</div>
			<div class="col-6 col-lg-3">
				<div class="stat-num">8K<span>+</span></div>
				<div class="stat-label">Successful Hires</div>
			</div>
			<div class="col-6 col-lg-3">
				<div class="stat-num">98<span>%</span></div>
				<div class="stat-label">Satisfaction Rate</div>
			</div>
		</div>
	</div>
</div>

<!-- ====================== DUAL AUDIENCE ====================== -->
<div class="container py-15 py-lg-20">
	<div class="text-center mb-10 mb-lg-14">
		<div class="jp-kicker mb-2">Built for both sides of hiring</div>
		<h2 class="jp-h2 mb-3">Whichever side of the desk you're on</h2>
		<p class="jp-sub">One platform, two purpose-built experiences.</p>
	</div>

	<div class="row gy-6 gx-lg-8">
		<div class="col-lg-6">
			<div class="jp-audience seekers">
				<div class="icon-badge"><i class="ki-duotone ki-profile-circle fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></div>
				<h3 class="fw-bold fs-2 mb-2">For Job Seekers</h3>
				<p class="text-muted mb-0">Find, apply, and track every opportunity, while AI does the heavy lifting on your applications.</p>
				<ul class="jp-check-list">
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Save jobs and apply when you're ready</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Track every application, from submission and interview to offer or rejection, all in one place</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Get an expert CV review and a professional revamp</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Auto-generate tailored cover and application letters</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Upload your CV so employers can find you, or use Easy Apply to apply in one tap</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Get matching job alerts delivered straight to WhatsApp</span></li>
					<li><i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i> <span>Subscribe to our AI Auto-Apply Agent
						<small>It applies to jobs matching your preferences around the clock, with a custom-tailored CV plus cover and application letters for each one. You simply wait for recruiters' interview calls. The more roles you apply for, the better your chances of getting hired.</small></span></li>
				</ul>
				<a href="{{ route('register') }}?as=seeker" class="btn jp-btn-primary">Create Your Profile</a>
			</div>
		</div>

		<div class="col-lg-6">
			<div class="jp-audience employers">
				<div class="icon-badge">
					<i class="ki-duotone ki-briefcase fs-1"><span class="path1"></span><span class="path2"></span></i>
				</div>
				<h3 class="fw-bold fs-2 mb-2" style="color:white;">For Employers</h3>
				<p class="mb-0" style="color:#B9C6D6;">
					Run your entire hiring process on one platform, with AI-ranked candidates and a verified talent pool.
				</p>
				<ul class="jp-check-list">
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>
							<strong>AI CV Shortlisting Engine.</strong>
							Upload hundreds of CVs and your job description. Get a ranked shortlist with scores,
							matched skills, gaps, and red flags in minutes — before you read a single CV.
						</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>
							<strong>Complete ATS in one place.</strong>
							Post the job, collect CVs, run AI scans to filter qualified candidates,
							invite them to interview, shortlist, and select the best hire.
						</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>No need to run adverts. Tap into thousands of ready CVs, filter by any category, and hire the best talent.</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>Post a job and let thousands of job seekers come to you.</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>Browse trending and top-rated CVs.</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>Access verified blue-collar and casual workers.</span>
					</li>
					<li>
						<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
						<span>Message candidates directly on WhatsApp.</span>
					</li>
				</ul>
				<a href="{{ route('register') }}?as=employer" class="btn btn-light fw-bold">Post Your First Job</a>
			</div>
		</div>
	</div>
</div>

<!-- ====================== SERVICES ====================== -->
<div style="background:var(--jp-bg-soft);">
    <div class="container pt-15 pt-lg-20 pb-10 pb-lg-12">
        <div class="text-center mb-10 mb-lg-12">
            <div class="jp-kicker mb-2">Candidate Services</div>
            <h2 class="jp-h2 mb-3">Everything your application needs, done for you</h2>
            <p class="jp-sub">Professional writing services powered by AI and reviewed for quality.</p>
        </div>

        <div class="row gy-4 gx-4 gx-lg-3">
            <div class="col-6 col-lg">
                <div class="jp-service">
                    <div class="jp-service-head">
                        <div class="icon-sq"><i class="ki-duotone ki-search-list fs-2"><span class="path1"></span><span class="path2"></span></i></div>
                        <h5 class="jp-service-title">CV Review</h5>
                    </div>
                    <p class="text-muted fs-7 mb-0">An honest, detailed assessment of your CV's strengths and gaps from our experts.</p>
                </div>
            </div>
            <div class="col-6 col-lg">
                <div class="jp-service">
                    <div class="jp-service-head">
                        <div class="icon-sq"><i class="ki-duotone ki-pencil fs-2"><span class="path1"></span><span class="path2"></span></i></div>
                        <h5 class="jp-service-title">CV Revamp</h5>
                    </div>
                    <p class="text-muted fs-7 mb-0">A professionally rewritten CV, formatted to get past employer screening.</p>
                </div>
            </div>
            <div class="col-6 col-lg">
                <div class="jp-service">
                    <div class="jp-service-head">
                        <div class="icon-sq"><i class="ki-duotone ki-document fs-2"><span class="path1"></span><span class="path2"></span></i></div>
                        <h5 class="jp-service-title">Cover Letters</h5>
                    </div>
                    <p class="text-muted fs-7 mb-0">Cover and application letters generated and tailored to each role you apply for.</p>
                </div>
            </div>
            <div class="col-6 col-lg">
                <div class="jp-service">
                    <div class="jp-service-head">
                        <div class="icon-sq"><i class="ki-duotone ki-rocket fs-2"><span class="path1"></span><span class="path2"></span></i></div>
                        <h5 class="jp-service-title">Easy Apply</h5>
                    </div>
                    <p class="text-muted fs-7 mb-0">Apply to any listing in one tap using your saved profile and CV.</p>
                </div>
            </div>
            <div class="col-6 col-lg">
                <div class="jp-service">
                    <div class="jp-service-head">
                        <div class="icon-sq"><i class="ki-duotone ki-filter fs-2"><span class="path1"></span><span class="path2"></span></i></div>
                        <h5 class="jp-service-title">AI CV Shortlisting</h5>
                    </div>
                    <p class="text-muted fs-7 mb-0">Upload hundreds of CVs and get a ranked shortlist in minutes, for employers on any paid plan.</p>
                </div>
            </div>
        </div>

		<div class="row gx-4 gy-4 mt-6">
			<div class="col-12 col-lg-6">
				@include('jobs.partials.promo-banner', [
					'href'    => route('cv-review.my'),
					'image'   => 'assets/media/banners/cv-banner.svg',
					'alt'     => 'Job seeker holding a professional CV',
					'eyebrow' => 'CV Tailor & Maker',
					'title'   => 'Your CV, rewritten to get shortlisted.',
					'text'    => 'ATS-friendly. Tailored to this job. Ready in about 60 seconds.',
					'cta'     => 'Build my CV',
				])
			</div>

			<div class="col-12 col-lg-6">
				@include('jobs.partials.promo-banner', [
					'href'    => route('letters.index'),
					'image'   => 'assets/media/banners/cover-letter-banner.svg',
					'alt'     => 'Applicant writing a cover letter',
					'eyebrow' => 'Cover Letter Generator',
					'title'   => 'Stop starting from a blank page.',
					'text'    => 'A cover letter written for this role, in one minute.',
					'cta'     => 'Write my cover letter',
				])
			</div>
		</div>

		@push('scripts')
		<script>
		(function () {
			'use strict';

			// Only the promo banners are gated. The "Find a Job" / "Post a Job" buttons
			// already point to route('register') — those are handled separately and
			// don't need gating here.
			const CV_ROUTE       = @json(route('cv-review.my'));
			const LETTER_ROUTE   = @json(route('letters.index'));

			// Intercept clicks on the promo-banner anchors
			document.querySelectorAll('a[href]').forEach(function (a) {
				const href = a.getAttribute('href') || '';
				if (href !== CV_ROUTE && href !== LETTER_ROUTE) return;

				// Prevent duplicate binding if this script runs more than once
				if (a.dataset.jpGated === '1') return;
				a.dataset.jpGated = '1';

				a.addEventListener('click', function (e) {
					// Already logged in? Let the browser navigate as normal.
					if (typeof window.jpIsLoggedIn === 'function' && window.jpIsLoggedIn()) {
						return;
					}

					e.preventDefault();

					// Save the intent so it survives if the user reloads the page
					// during the OTP flow. The helper will redirect here after login.
					const target = this.href;

					window.jpRequireLogin(
						function () {
							// After OTP login success — go straight to the target
							window.location.href = target;
						},
						{ type: 'navigate', url: target }
					);
				});
			});
		})();
		</script>
		@endpush

    </div>
</div>

<!-- ====================== HOW IT WORKS ====================== -->
<div class="container py-15 py-lg-20">
	<div class="text-center mb-10 mb-lg-14">
		<div class="jp-kicker mb-2">The Process</div>
		<h2 class="jp-h2 mb-3">How {{ app_name() }} works</h2>
		<p class="jp-sub">Three simple steps, whichever side you're on.</p>
	</div>
	<div class="row gy-8 gx-lg-8">
		<div class="col-md-4 text-center">
			<div class="mx-auto mb-5" style="width:64px;height:64px;border-radius:16px;background:var(--jp-gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:22px;">1</div>
			<h5 class="fw-bold mb-2">Create your profile</h5>
			<p class="text-muted fs-7 px-lg-4">Job seekers upload a CV. Employers set up a company profile in minutes.</p>
		</div>
		<div class="col-md-4 text-center">
			<div class="mx-auto mb-5" style="width:64px;height:64px;border-radius:16px;background:var(--jp-gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:22px;">2</div>
			<h5 class="fw-bold mb-2">Let AI do the matching</h5>
			<p class="text-muted fs-7 px-lg-4">Our engine scores the fit on skills, experience and location for both sides.</p>
		</div>
		<div class="col-md-4 text-center">
			<div class="mx-auto mb-5" style="width:64px;height:64px;border-radius:16px;background:var(--jp-gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:22px;">3</div>
			<h5 class="fw-bold mb-2">Connect and hire</h5>
			<p class="text-muted fs-7 px-lg-4">Apply, interview, shortlist and hire, with updates pushed to WhatsApp.</p>
		</div>
	</div>
</div>



<!-- ====================== CV SHORTLISTING (SEO) ====================== -->
<div class="container py-15 py-lg-20">
    <div class="row g-8 g-lg-12 align-items-center">
        <div class="col-lg-6">
            <div class="jp-kicker mb-2">For Employers</div>
            <h2 class="jp-h2 mb-4">
                AI CV Shortlisting — screen hundreds of CVs in minutes, not days
            </h2>
            <p class="jp-sub mb-5">
                Upload a folder of CVs, paste in the job description, and get a ranked shortlist of
                the best-fit candidates for the role. Each CV is scored, summarised, and annotated with
                matched skills, missing skills, strengths, and red flags — so you can call the right
                people for interview without reading a single document first.
            </p>

            <div class="row g-4 mb-6">
                <div class="col-sm-6">
                    <div class="d-flex align-items-start gap-3">
                        <i class="ki-duotone ki-rocket fs-2x" style="color:var(--jp-teal);">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                        <div>
                            <div class="fw-bold mb-1">Minutes, not days</div>
                            <div class="text-muted fs-7">A 200-CV folder is screened in the time it takes to make coffee.</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start gap-3">
                        <i class="ki-duotone ki-check-circle fs-2x" style="color:var(--jp-teal);">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                        <div>
                            <div class="fw-bold mb-1">Ranked by fit</div>
                            <div class="text-muted fs-7">Score 0–100 with a clear verdict: strong yes, maybe, or no.</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start gap-3">
                        <i class="ki-duotone ki-information-5 fs-2x" style="color:var(--jp-teal);">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                        <div>
                            <div class="fw-bold mb-1">Reasons, not just numbers</div>
                            <div class="text-muted fs-7">Strengths, gaps, missing skills, and red flags on every candidate.</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-start gap-3">
                        <i class="ki-duotone ki-file-down fs-2x" style="color:var(--jp-teal);">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                        <div>
                            <div class="fw-bold mb-1">Export and share</div>
                            <div class="text-muted fs-7">Download the shortlist as CSV for your hiring manager.</div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('register') }}?as=employer" class="btn jp-btn-primary">
                Start Shortlisting
                <i class="ki-duotone ki-arrow-right fs-4 ms-1"><span class="path1"></span><span class="path2"></span></i>
            </a>
        </div>

        <div class="col-lg-6">
            <div class="jp-shortlist-mock">
                <div class="mock-head">
                    <div class="d-flex align-items-center gap-3">
                        <div class="mock-avatar">JD</div>
                        <div>
                            <div class="fw-bold">Senior Accountant — October 2026</div>
                            <div class="text-muted fs-8">42 CVs uploaded · screened in 3m 12s</div>
                        </div>
                    </div>
                </div>
                <div class="mock-body">
                    <div class="mock-row top">
                        <div class="mock-rank">1</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold">Grace Nakato</div>
                            <div class="text-muted fs-8">8 years · CPA(U) · Kampala</div>
                        </div>
                        <div class="mock-score success">94</div>
                    </div>
                    <div class="mock-row">
                        <div class="mock-rank">2</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold">Peter Ochieng</div>
                            <div class="text-muted fs-8">6 years · ACCA · Entebbe</div>
                        </div>
                        <div class="mock-score success">88</div>
                    </div>
                    <div class="mock-row">
                        <div class="mock-rank">3</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold">Sarah Auma</div>
                            <div class="text-muted fs-8">5 years · BBA Accounting · Gulu</div>
                        </div>
                        <div class="mock-score primary">76</div>
                    </div>
                    <div class="mock-row">
                        <div class="mock-rank">4</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold">Daniel Mwangi</div>
                            <div class="text-muted fs-8">3 years · BCom · Nairobi</div>
                        </div>
                        <div class="mock-score warning">58</div>
                    </div>
                    <div class="mock-row">
                        <div class="mock-rank">5</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-bold">Rose Kirabo</div>
                            <div class="text-muted fs-8">1 year · Diploma · Mbarara</div>
                        </div>
                        <div class="mock-score danger">34</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ====================== FEATURED JOBS ====================== -->
<div style="background:var(--jp-bg-soft);">
    <div class="container py-15 py-lg-20">
        <div class="d-flex align-items-end justify-content-between mb-8 mb-lg-10 flex-wrap gap-3">
            <div>
                <div class="jp-kicker mb-2">Live Right Now</div>
                <h2 class="jp-h2 mb-0">Featured jobs</h2>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline btn-outline-primary">View All Jobs <i class="ki-duotone ki-arrow-right fs-4 ms-1"><span class="path1"></span><span class="path2"></span></i></a>
        </div>

        @php
            $featuredJobsList = $featuredJobs['data'] ?? [];
            $hasFeaturedJobs = count($featuredJobsList) > 0;
        @endphp

        @if($hasFeaturedJobs)
        <div class="row gy-5 gx-4 gx-lg-5">
            @foreach($featuredJobsList as $job)
                @php
                    $jobCompanyName = $job['company']['name'] ?? 'Company';
                    $jobTitle = $job['job_title'] ?? 'Job Title';
                    $jobSlug = $job['slug'] ?? ($job['id'] ?? 1);
                    $jobLocation = $job['job_location']['name'] ?? $job['duty_station'] ?? 'Location';
                    $jobTypeName = $job['job_type']['name'] ?? ucfirst(str_replace('-', ' ', $job['employment_type'] ?? 'Full-time'));
                    $jobCategory = $job['job_category']['name'] ?? 'General';
                    $jobSalary = $job['formatted_salary'] ?? 'Competitive';
                    $companyLogo = $job['company']['logo'] ?? null;
                    $initials = $jobCompanyName !== '' ? strtoupper(substr($jobCompanyName, 0, 2)) : 'JM';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="jp-job-card featured">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="jp-logo-sq">
                                @if($companyLogo)
                                    <img src="{{ $companyLogo }}" alt="{{ $jobCompanyName }} logo" loading="lazy">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                            <span class="jp-pill jp-pill-featured">
                                <i class="ki-duotone ki-star fs-7 me-1">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Featured
                            </span>
                        </div>
                        <h5 class="fw-bold mb-1">
                            <a href="{{ route('jobs.show', $jobSlug) }}" class="text-gray-900 text-decoration-none">{{ $jobTitle }}</a>
                        </h5>
                        <div class="text-muted fs-7 mb-3">{{ $jobCompanyName }} · {{ $jobLocation }}</div>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="jp-pill">{{ $jobTypeName }}</span>
                            <span class="jp-pill">{{ $jobCategory }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                            <span class="fw-bold" style="color:var(--jp-teal);">{{ $jobSalary }}</span>
                            <a href="{{ route('jobs.show', $jobSlug) }}" class="btn btn-sm jp-btn-primary">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- CTA Banner -->
    <div class="jp-cta-wrap">
        <div class="container">
            <div class="jp-cta-banner">
                <div class="cta-text">
                    <div class="fs-1 fs-lg-2qx fw-bold text-white mb-2">Ready to make your next move?</div>
                    <div class="fs-6 fs-lg-5 text-white fw-semibold opacity-75">Join thousands of {{ country_citizens() }} hiring and getting hired faster with AI-powered matching.</div>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('register') }}?as=seeker" class="btn btn-lg btn-outline border-2 btn-outline-white fw-bold">Find a Job</a>
                    <a href="{{ route('register') }}?as=employer" class="btn btn-lg btn-light fw-bold">Post a Job</a>
                </div>
            </div>
        </div>
    </div>
</div>


</div>{{-- /.jp-page --}}
@endsection