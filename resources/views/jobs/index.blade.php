@extends('layouts.app')

@section('title', 'Browse Jobs — Search '.country_name().'\'s Latest Openings + Free AI CV Tailor')
@section('meta_description', 'Search thousands of live jobs across '.country_name().'. Filter by location, category, job type and salary. Plus a free AI CV Tailor and cover letter generator to match your CV to any job. Apply in one tap.')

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
		--jp-bg-page: #E7EFEF;
		--jp-line: rgba(15,27,45,0.08);
	}

	/* Page guard: no sideways scroll (clip keeps the CTA overhang visible) */
	.jp-page{ overflow-x:clip; width:100%; max-width:100%; }
	.jp-page *, .jp-page *::before, .jp-page *::after{ box-sizing:border-box; }
	.jp-page img{ max-width:100%; }

	/* Search band */
	.jp-search-band{ background: linear-gradient(120deg, #EAF7F5 0%, #E7F1FB 100%); border-bottom:1px solid var(--jp-line); }
	.jp-search-band h1{ color:var(--jp-ink); font-weight:800; font-size:clamp(1.4rem, 5vw, 1.7rem); margin-bottom:.35rem; }
	.jp-search-band p{ color:var(--jp-muted); margin-bottom:1.5rem; }
	.jp-search-box{ background:#fff; border-radius:14px; padding:8px; box-shadow:0 12px 30px rgba(11,28,46,0.08); border:1px solid var(--jp-line); }
	.jp-search-box .form-control, .jp-search-box .form-select{ border:none; box-shadow:none; min-width:0; }
	.jp-search-box > div{ min-width:0; }
	.jp-search-box .divider{ width:1px; background:var(--jp-line); }
	.jp-btn-primary{ background:var(--jp-gradient); border:none; color:#fff; font-weight:700; border-radius:10px; }
	.jp-btn-primary:hover{ color:#fff; filter:brightness(1.06); }

	/* Page backdrop */
	.jp-listing-bg{
		background:var(--jp-bg-page);
		background-image:
			radial-gradient(65% 55% at 100% 0%, rgba(3,165,136,0.14) 0%, transparent 60%),
			radial-gradient(55% 45% at 0% 15%, rgba(11,28,46,0.10) 0%, transparent 60%);
		border-top:3px solid var(--jp-teal);
	}

	.jp-filter-card{ background:#fff; border:1px solid var(--jp-line); border-top:3px solid var(--jp-teal); border-radius:16px; padding:22px; box-shadow:0 10px 26px rgba(11,28,46,0.06); }
	.jp-filter-card h6{ font-weight:800; color:var(--jp-ink); font-size:.8rem; letter-spacing:.05em; text-transform:uppercase; margin-bottom:14px; }
	.jp-filter-card .form-check{ margin-bottom:9px; }
	.jp-filter-card .form-check-label{ font-size:.9rem; color:#33475B; font-weight:500; }
	.jp-filter-divider{ border-top:1px solid var(--jp-line); margin:18px 0; }
	.jp-chip{ display:inline-flex; align-items:center; gap:6px; background:#fff; color:#33475B; font-weight:700; font-size:.78rem; padding:6px 12px; border-radius:20px; border:1px solid var(--jp-line); }
	.jp-chip:hover{ background:var(--jp-bg-soft); color:var(--jp-teal); border-color:var(--jp-teal); }
	.jp-chip button{ border:none; background:none; color:var(--jp-muted); line-height:0; }

	.jp-kicker{ color:var(--jp-teal); font-weight:800; letter-spacing:.06em; text-transform:uppercase; font-size:11.5px; }

	/* Shared logo tile: logos are always shown whole (contain), never cropped */
	.jp-logo-sq{ width:56px; height:56px; border-radius:12px; background:#fff; color:var(--jp-navy); border:1px solid var(--jp-line); display:flex; align-items:center; justify-content:center; font-weight:800; overflow:hidden; flex:0 0 auto; padding:5px; }
	.jp-logo-sq img{ width:100%; height:100%; object-fit:contain; object-position:center; display:block; }

	/* ===== Featured jobs: one per line ===== */
	.jp-featured-stack{ display:flex; flex-direction:column; gap:16px; }
	.jp-featured-card{
		background: linear-gradient(120deg, var(--jp-navy) 0%, var(--jp-navy-2) 45%, var(--jp-teal) 100%);
		border-radius:16px; padding:22px 26px; position:relative; overflow:hidden;
		display:flex; align-items:center; gap:16px 20px; flex-wrap:wrap; min-width:0;
		box-shadow:0 16px 34px rgba(11,28,46,0.18);
	}
	.jp-featured-card::before{
		content:""; position:absolute; inset:0;
		background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
		background-size: 34px 34px; mask-image: linear-gradient(to right, black, transparent 70%); -webkit-mask-image: linear-gradient(to right, black, transparent 70%); pointer-events:none;
	}
	.jp-featured-card::after{ content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--jp-gradient); }
	.jp-featured-card .jp-logo-sq{ border:none; box-shadow:0 4px 12px rgba(0,0,0,0.2); position:relative; z-index:1; }
	.jp-featured-card .title{ color:#fff; font-weight:800; font-size:1.08rem; overflow-wrap:anywhere; }
	.jp-featured-card .title:hover{ color:#5EE29B; }
	.jp-featured-card .sub{ color:#AFC0D2; font-size:.85rem; font-weight:600; overflow-wrap:anywhere; }
	.jp-featured-card .jp-salary{ color:#7CF0C2; font-weight:800; font-size:1.05rem; }
	.jp-featured-card .body{ flex:1 1 220px; min-width:0; position:relative; z-index:1; }
	.jp-featured-card .side{ display:flex; align-items:center; gap:16px; flex:0 1 auto; min-width:0; position:relative; z-index:1; margin-left:auto; }
	.jp-pill-featured{ background:rgba(255,255,255,0.16); color:#fff; border:1px solid rgba(255,255,255,0.3); font-size:11px; font-weight:800; letter-spacing:.03em; text-transform:uppercase; padding:5px 12px; border-radius:20px; }

	/* ===== Regular jobs: two per line ===== */
	.jp-job-grid .jp-job-col{ display:flex; min-width:0; }
	.jp-job-row{ background:linear-gradient(180deg, #F1FAF8 0%, #FFFFFF 60%); border:1px solid var(--jp-line); border-radius:14px; padding:20px; transition:.2s; box-shadow:0 6px 18px rgba(11,28,46,0.06); width:100%; min-width:0; display:flex; flex-direction:column; overflow:hidden; }
	.jp-job-row:hover{ border-color:var(--jp-teal); box-shadow:0 14px 30px rgba(11,28,46,0.1); transform:translateY(-2px); }
	.jp-job-row .card-head{ display:flex; align-items:flex-start; gap:14px; min-width:0; }
	.jp-job-row .card-title-wrap{ flex:1 1 auto; min-width:0; }
	.jp-job-row .title{ font-weight:700; color:var(--jp-ink); line-height:1.3; overflow-wrap:anywhere; word-break:break-word; }
	.jp-job-row .title:hover{ color:var(--jp-teal); }
	.jp-job-row .company{ overflow-wrap:anywhere; }
	.jp-job-row .jp-salary{ display:block; margin-top:6px; overflow-wrap:anywhere; }
	.jp-job-row .meta{ display:flex; flex-wrap:wrap; gap:6px 16px; min-width:0; }
	.jp-job-row .meta > span{ display:inline-flex; align-items:center; min-width:0; max-width:100%; overflow-wrap:anywhere; }
	.jp-job-row .meta i{ color:#94A3B8; margin-right:5px; flex:0 0 auto; }
	.jp-job-row .card-foot{ margin-top:auto; padding-top:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; }
	.jp-salary{ color:var(--jp-teal); font-weight:800; }
	.jp-sort-select{ border-radius:10px; }

	.jp-pill{ background:var(--jp-bg-soft); color:#3B5166; font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; border:1px solid var(--jp-line); }
	.jp-pill-urgent{ background:#FEECEC; color:#C0392B; border-color:rgba(192,57,43,0.15); }
	.jp-pill-legacy{ background:#F1F3F5; color:#8A94A0; }

	.jp-empty-card{ background:#fff; border:1px dashed var(--jp-line); border-radius:16px; }
	.jp-pagination{ flex-wrap:wrap; justify-content:center; row-gap:6px; }

	.jp-filter-toggle{ width:34px; height:34px; border-radius:9px; border:1px solid var(--jp-line); background:var(--jp-bg-soft); color:var(--jp-teal); display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:800; line-height:1; }
	.jp-filter-toggle .icon-minus{ display:none; }
	.jp-filter-toggle[aria-expanded="true"] .icon-plus{ display:none; }
	.jp-filter-toggle[aria-expanded="true"] .icon-minus{ display:inline; }

	/* CTA banner */
	.jp-cta-wrap{ position:relative; z-index:2; margin-top:2.5rem; margin-bottom:-5rem; }
	.jp-cta-banner{ background:linear-gradient(90deg, #20AA3E 0%, #03A588 100%); border-radius:22px; padding:2rem; display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap; box-shadow:0 20px 50px rgba(11,28,46,0.15); }
	.jp-cta-banner .cta-text{ flex:1 1 320px; min-width:0; }
	.jp-cta-banner .cta-actions{ display:flex; gap:12px; flex-wrap:wrap; flex:0 0 auto; }
	@media (min-width: 992px){ .jp-cta-banner{ padding:3rem; } }

	/* ===== Mobile ===== */
	@media (max-width: 575.98px){
		.jp-filter-card{ padding:18px; }
		.jp-featured-card{ padding:18px 18px 18px 22px; }
		.jp-featured-card .side{ width:100%; justify-content:space-between; margin-left:0; }
		.jp-job-row{ padding:16px; }
		.jp-job-row .card-head{ gap:12px; }
		.jp-job-row .jp-logo-sq{ width:48px; height:48px; padding:4px; }
		.jp-job-row .card-foot .btn{ width:100%; }
		.jp-job-row .card-foot .pills{ width:100%; }
		.jp-cta-banner{ padding:1.5rem 1.25rem; border-radius:18px; }
		.jp-cta-banner .cta-actions{ width:100%; flex-direction:column; }
		.jp-cta-banner .cta-actions .btn{ width:100%; }
	}
</style>
@endpush

@section('content')

@php
    $jobList = is_array($jobs) ? ($jobs['data'] ?? []) : [];

    $jobInitials = function ($job) {
        $name = $job['company']['name'] ?? $job['job_title'] ?? 'JM';
        $name = trim($name);
        return $name !== '' ? strtoupper(substr($name, 0, 2)) : 'JM';
    };

    $postedAgo = function ($job) {
        if (empty($job['published_at'])) return '';
        try {
            return \Carbon\Carbon::parse($job['published_at'])->diffForHumans();
        } catch (\Throwable $e) {
            return '';
        }
    };
@endphp

<div class="jp-page">

<!-- ====================== SEARCH BAND ====================== -->
<div class="jp-search-band py-8 py-lg-10">
	<div class="container">
		<h1 class="mb-2">Find your next role</h1>
		<p>{{ number_format($totalJobs ?? 0) }}+ live jobs across {{ country_name() }}, updated daily.</p>

		<form action="{{ route('jobs.index') }}" method="GET" class="jp-search-box d-flex flex-column flex-lg-row align-items-stretch">
			<div class="flex-grow-1 d-flex align-items-center px-4 py-3 py-lg-2">
				<i class="ki-duotone ki-magnifier fs-3 text-muted me-3"><span class="path1"></span><span class="path2"></span></i>
				<input type="text" name="search" class="form-control" placeholder="Job title, keyword or company" value="{{ request('search') }}" />
			</div>
			<div class="divider d-none d-lg-block my-2"></div>
			<div class="flex-grow-1 d-flex align-items-center px-4 py-3 py-lg-2">
				<i class="ki-duotone ki-geolocation fs-3 text-muted me-3"><span class="path1"></span><span class="path2"></span></i>
				<input type="text" name="location" class="form-control" placeholder="City, state or postcode" value="{{ request('location') }}" />
			</div>
			<div class="divider d-none d-lg-block my-2"></div>
			<div class="px-2 py-2 d-flex align-items-center">
				<button type="submit" class="btn jp-btn-primary w-100 px-6 py-3">Search Jobs</button>
			</div>
		</form>

		<div class="d-flex gap-2 flex-wrap mt-4">
			<span class="fs-8 fw-semibold me-1 pt-1" style="color:var(--jp-muted);">Popular:</span>
			@foreach(['Warehouse','Nursing','Hospitality','Retail','Construction','Admin'] as $tag)
			<a href="{{ route('jobs.index') }}?search={{ urlencode($tag) }}" class="jp-chip text-decoration-none">{{ $tag }}</a>
			@endforeach
		</div>
	</div>
</div>

<!-- ====================== LISTINGS ====================== -->
<div class="jp-listing-bg">
	<div class="container py-10 py-lg-12">
		<div class="row gy-6 gx-lg-10">

			<!-- ====================== FILTERS SIDEBAR ====================== -->
			<div class="col-lg-3">
				<div class="jp-filter-card">
					<div class="d-flex align-items-center justify-content-between mb-2">
						<h6 class="mb-0">Filters</h6>
						<div class="d-flex align-items-center gap-3">
							<a href="{{ route('jobs.index') }}" class="fs-8 fw-semibold text-muted">Reset all</a>
							<button type="button" class="jp-filter-toggle d-lg-none" data-bs-toggle="collapse" data-bs-target="#jpFilterBody" aria-expanded="false" aria-controls="jpFilterBody">
								<span class="icon-plus">+</span>
								<span class="icon-minus">&minus;</span>
							</button>
						</div>
					</div>

					<div class="collapse d-lg-block" id="jpFilterBody">
						<form action="{{ route('jobs.index') }}" method="GET" id="filterForm">
							<div class="jp-filter-divider"></div>
							<h6>Job Type</h6>
							@foreach(['Full-time','Part-time','Contract','Casual','Internship'] as $type)
							<div class="form-check form-check-custom">
								<input class="form-check-input" type="checkbox" name="job_type[]" value="{{ $type }}" id="jt-{{ $loop->index }}" {{ in_array($type, (array) request('job_type', [])) ? 'checked' : '' }} />
								<label class="form-check-label" for="jt-{{ $loop->index }}">{{ $type }}</label>
							</div>
							@endforeach

							<div class="jp-filter-divider"></div>
							<h6>Category</h6>
							@if(!empty($categories) && count($categories) > 0)
								@foreach($categories as $category)
								<div class="form-check form-check-custom">
									<input class="form-check-input" type="checkbox" name="category_id[]" value="{{ is_array($category) ? $category['id'] : $category->id }}" id="cat-{{ $loop->index }}" {{ in_array(is_array($category) ? $category['id'] : $category->id, (array) request('category_id', [])) ? 'checked' : '' }} />
									<label class="form-check-label" for="cat-{{ $loop->index }}">{{ is_array($category) ? $category['name'] : $category->name }}</label>
								</div>
								@endforeach
							@else
								<p class="text-muted fs-8">No categories available.</p>
							@endif

							<div class="jp-filter-divider"></div>
							<h6>Salary Range (AUD)</h6>
							<div class="d-flex gap-2 mb-2">
								<input type="number" class="form-control form-control-sm" placeholder="Min" name="min_salary" value="{{ request('min_salary') }}" style="min-width:0;" />
								<input type="number" class="form-control form-control-sm" placeholder="Max" name="max_salary" value="{{ request('max_salary') }}" style="min-width:0;" />
							</div>

							<div class="jp-filter-divider"></div>
							<h6>Work Setting</h6>
							<div class="form-check form-check-custom">
								<input class="form-check-input" type="checkbox" name="setting[]" value="on-site" id="st-1" {{ in_array('on-site', (array) request('setting', [])) ? 'checked' : '' }} />
								<label class="form-check-label" for="st-1">On-site</label>
							</div>
							<div class="form-check form-check-custom">
								<input class="form-check-input" type="checkbox" name="setting[]" value="remote" id="st-2" {{ in_array('remote', (array) request('setting', [])) ? 'checked' : '' }} />
								<label class="form-check-label" for="st-2">Remote</label>
							</div>
							<div class="form-check form-check-custom">
								<input class="form-check-input" type="checkbox" name="setting[]" value="hybrid" id="st-3" {{ in_array('hybrid', (array) request('setting', [])) ? 'checked' : '' }} />
								<label class="form-check-label" for="st-3">Hybrid</label>
							</div>

							<!-- Preserve search, location, and sort parameters -->
							@if(request('search'))
								<input type="hidden" name="search" value="{{ request('search') }}">
							@endif
							@if(request('location'))
								<input type="hidden" name="location" value="{{ request('location') }}">
							@endif
							@if(request('sort'))
								<input type="hidden" name="sort" value="{{ request('sort') }}">
							@endif

							<button type="submit" class="btn jp-btn-primary w-100 mt-6">Apply Filters</button>
						</form>
					</div>
				</div>
			</div>

			<!-- ====================== JOB LISTINGS ====================== -->
			<div class="col-lg-9">

				@php
					// Drop featured jobs whose deadline has passed. Jobs with no real deadline stay.
					$activeFeaturedJobs = collect($featuredJobs ?? [])->filter(function ($j) {
						if (empty($j['has_real_deadline']) || empty($j['deadline'])) {
							return true;
						}
						try {
							return \Carbon\Carbon::parse($j['deadline'])->endOfDay()->greaterThanOrEqualTo(now());
						} catch (\Throwable $e) {
							return true; // unreadable date: keep it rather than hide a valid job
						}
					})->values();
				@endphp

				<!-- Featured jobs: ONE per line -->
				@if($activeFeaturedJobs->isNotEmpty())
				<div class="mb-10">
					<div class="jp-kicker mb-2">Featured</div>
					<div class="jp-featured-stack">
						@foreach($activeFeaturedJobs as $job)
						<div class="jp-featured-card">
							<div class="jp-logo-sq">
								@if(!empty($job['company']['logo']))
									<img src="{{ $job['company']['logo'] }}" alt="{{ $job['company']['name'] ?? '' }}" loading="lazy">
								@else
									{{ $jobInitials($job) }}
								@endif
							</div>
							<div class="body">
								<a href="{{ route('jobs.show', $job['slug'] ?? $job['id']) }}" class="title d-block mb-1 text-decoration-none">
									{{ $job['job_title'] ?? 'Job Title' }}
								</a>
								<div class="sub">
									{{ $job['company']['name'] ?? 'Company' }} · {{ $job['job_location']['name'] ?? $job['duty_station'] ?? 'Location' }}
								</div>
							</div>
							<div class="side">
								<span class="jp-pill-featured d-none d-sm-inline-block">Featured</span>
								<div class="jp-salary">{{ $job['formatted_salary'] ?? 'Negotiable' }}</div>
								<a href="{{ route('jobs.show', $job['slug'] ?? $job['id']) }}" class="btn btn-sm jp-btn-primary flex-shrink-0">View</a>
							</div>
						</div>
						@endforeach
					</div>
				</div>
				@endif

				<!-- Regular listing header -->
				<div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
					<div class="fw-semibold text-gray-700">Showing <span class="fw-bold text-gray-900">{{ count($jobList) }}</span> of {{ number_format($totalJobs ?? 0) }} jobs</div>
					<select class="form-select form-select-sm jp-sort-select w-auto" onchange="window.location.href = updateQueryParam('sort', this.value)">
						<option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
						<option value="salary_high" {{ request('sort') === 'salary_high' ? 'selected' : '' }}>Highest Salary</option>
						<option value="salary_low" {{ request('sort') === 'salary_low' ? 'selected' : '' }}>Lowest Salary</option>
					</select>
				</div>

				<!-- Job Grid -->
				<div class="row g-4 jp-job-grid">
					@forelse($jobList as $job)
						@php
							$isLegacy = (bool) ($job['is_legacy'] ?? false);
							$companyName = $job['company']['name'] ?? 'Company Name';
							$title = $job['job_title'] ?? 'Job Title';
							$slug = $job['slug'] ?? ($job['id'] ?? 1);
							$location = $job['job_location']['name'] ?? ($job['duty_station'] ?: 'Location not specified');
							$jobTypeName = $job['job_type']['name'] ?? ucfirst(str_replace('-', ' ', $job['employment_type'] ?? 'Full-time'));
							$salary = $job['formatted_salary'] ?? 'Negotiable';
							$category = $job['job_category']['name'] ?? 'General';
						@endphp
						<div class="col-md-6 jp-job-col">
							<div class="jp-job-row">

								<!-- Header: logo, title, company, salary -->
								<div class="card-head">
									<div class="jp-logo-sq">
										@if(!empty($job['company']['logo']))
											<img src="{{ $job['company']['logo'] }}" alt="{{ $companyName }}" loading="lazy">
										@else
											{{ $jobInitials($job) }}
										@endif
									</div>
									<div class="card-title-wrap">
										<a href="{{ route('jobs.show', $slug) }}" class="title fs-5 d-block">{{ $title }}</a>
										<div class="company text-muted fs-7 mt-1">{{ $companyName }}</div>
										<span class="jp-salary fs-6">{{ $salary }}</span>
									</div>
								</div>

								<!-- Meta: full card width -->
								<div class="meta mt-3 fs-8 text-muted">
									<span><i class="ki-duotone ki-geolocation fs-6"><span class="path1"></span><span class="path2"></span></i>{{ $location }}</span>
									<span><i class="ki-duotone ki-briefcase fs-6"><span class="path1"></span><span class="path2"></span></i>{{ $jobTypeName }}</span>
									@if($postedAgo($job))
										<span><i class="ki-duotone ki-calendar fs-6"><span class="path1"></span><span class="path2"></span></i>Posted {{ $postedAgo($job) }}</span>
									@endif
									@if(!empty($job['has_real_deadline']) && !empty($job['deadline']))
										<span><i class="ki-duotone ki-timer fs-6"><span class="path1"></span><span class="path2"></span></i>Apply by {{ \Carbon\Carbon::parse($job['deadline'])->format('d M Y') }}</span>
									@endif
								</div>

								<div class="card-foot">
									<div class="pills d-flex gap-2 flex-wrap">
										<span class="jp-pill">{{ $category }}</span>
										@if(!empty($job['is_urgent']))
											<span class="jp-pill jp-pill-urgent">Urgent</span>
										@endif
									</div>
									<a href="{{ route('jobs.show', $slug) }}" class="btn btn-sm btn-outline btn-outline-primary">View &amp; Apply</a>
								</div>
							</div>
						</div>
						@if($loop->iteration === 10)
                            @include('jobs.partials.promo-banners-row')
                        @endif
					@empty
						<div class="col-12">
							<div class="jp-empty-card text-center py-10">
								<i class="ki-duotone ki-file-deleted fs-3x text-muted d-block mb-3"><span class="path1"></span><span class="path2"></span></i>
								<p class="fw-semibold fs-5 mb-1">No jobs found</p>
								<p class="text-muted">Try broadening your search or clearing some filters.</p>
							</div>
						</div>
					@endforelse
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

				<!-- Pagination -->
				@if(!empty($jobs['pagination']) && ($jobs['pagination']['last_page'] ?? 1) > 1)
				@php
					$current = (int) ($jobs['pagination']['current_page'] ?? 1);
					$last = (int) ($jobs['pagination']['last_page'] ?? 1);
					$window = 2;
					$start = max(1, $current - $window);
					$end = min($last, $current + $window);
				@endphp
				<div class="d-flex justify-content-center mt-10">
					<nav>
						<ul class="pagination jp-pagination">
							<li class="page-item {{ $current <= 1 ? 'disabled' : '' }}">
								<a class="page-link" href="{{ url()->current() }}?page={{ $current - 1 }}&{{ http_build_query(request()->except('page')) }}">Prev</a>
							</li>

							@if($start > 1)
								<li class="page-item"><a class="page-link" href="{{ url()->current() }}?page=1&{{ http_build_query(request()->except('page')) }}">1</a></li>
								@if($start > 2)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
							@endif

							@for($i = $start; $i <= $end; $i++)
								<li class="page-item {{ $i == $current ? 'active' : '' }}">
									<a class="page-link" href="{{ url()->current() }}?page={{ $i }}&{{ http_build_query(request()->except('page')) }}">{{ $i }}</a>
								</li>
							@endfor

							@if($end < $last)
								@if($end < $last - 1)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
								<li class="page-item"><a class="page-link" href="{{ url()->current() }}?page={{ $last }}&{{ http_build_query(request()->except('page')) }}">{{ $last }}</a></li>
							@endif

							<li class="page-item {{ $current >= $last ? 'disabled' : '' }}">
								<a class="page-link" href="{{ url()->current() }}?page={{ $current + 1 }}&{{ http_build_query(request()->except('page')) }}">Next</a>
							</li>
						</ul>
					</nav>
				</div>
				@endif

			</div>
		</div>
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

@push('scripts')
<script>
function updateQueryParam(key, value) {
    const url = new URL(window.location.href);
    if (value) {
        url.searchParams.set(key, value);
    } else {
        url.searchParams.delete(key);
    }
    return url.toString();
}
</script>
@endpush