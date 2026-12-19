@extends('layouts.admin')

@section('title', 'Auto Apply Agent')
@section('page_title', 'Auto Apply Agent')

@section('content')
@php
    $pagination  = $pagination ?? [
        'current_page' => 1, 'last_page' => 1, 'per_page' => 10,
        'total' => count($runs ?? []),
    ];
    $currentPage = $pagination['current_page'];
    $lastPage    = $pagination['last_page'];
    $totalRuns   = $pagination['total'];
@endphp

<div class="container py-6">

    {{-- ── Header ──────────────────────────────────────── --}}
    <div class="card card-flush mb-6 bg-light-primary">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div class="d-flex align-items-center gap-4">
                <div class="symbol symbol-60px">
                    <div class="symbol-label bg-white">
                        <i class="ki-duotone ki-abstract-26 fs-2x text-primary">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                    </div>
                </div>
                <div>
                    <h2 class="fw-bold mb-1">Job Application Agent - Apply Jobs On My Behalf</h2>
                    <div class="text-muted fs-7">
                        Every day, we find jobs that match your preferences, tailor your CV and cover letter,
                        and apply on your behalf.
                    </div>
                </div>
            </div>
            @if(!empty($stats))
                <div class="d-flex gap-4 text-end">
                    <div>
                        <div class="fs-2 fw-bold text-primary">{{ $stats['total_applied'] ?? 0 }}</div>
                        <div class="text-muted fs-8">Total applied</div>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-warning">{{ $stats['total_relayed'] ?? 0 }}</div>
                        <div class="text-muted fs-8">Sent to you</div>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-success">{{ $stats['this_month'] ?? 0 }}</div>
                        <div class="text-muted fs-8">This month</div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         STATE 1: LOCKED (No active subscription)
         ═══════════════════════════════════════════════════════════ --}}
    @if(!$feature_enabled)
        <div class="card card-flush overflow-hidden" style="background: linear-gradient(135deg, #0B1C2E 0%, #13273D 55%, #03A588 100%);">
            <div class="card-body p-8 p-lg-12 position-relative">

                {{-- Eyebrow --}}
                <div class="text-center mb-6">
                    <span class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill"
                        style="background: rgba(94,226,155,0.15); border: 1px solid rgba(94,226,155,0.35); color: #BFF7D2; font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase;">
                        <i class="ki-duotone ki-rocket fs-5">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                        Your Personal Job Application Agent
                    </span>
                </div>

                {{-- Headline --}}
                <h2 class="fw-bolder text-white text-center mb-4" style="font-size: clamp(1.6rem, 4vw, 2.4rem); line-height: 1.2;">
                    We apply to <span style="color: #5EE29B;">20 jobs</span> for you every month —<br>
                    tailored CV, cover letter, everything.
                </h2>
                <p class="text-center mb-8 mx-auto" style="max-width: 640px; color: #B9C6D6; font-size: 1.05rem; line-height: 1.6;">
                    Stop hunting for jobs. Our AI Agent finds roles that match your preferences, rewrites your CV and cover letter for each one, and submits them on your behalf. <strong class="text-white">You only show up for the interviews.</strong>
                </p>

                {{-- What you get — 4 concrete deliverables --}}
                <div class="row g-4 mb-10 justify-content-center">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="p-5 rounded-3 h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);">
                            <div class="symbol symbol-45px mb-4">
                                <span class="symbol-label" style="background: rgba(32,170,62,0.18); color: #5EE29B;">
                                    <i class="ki-duotone ki-send fs-2x">
                                        <span class="path1"></span><span class="path2"></span>
                                    </i>
                                </span>
                            </div>
                            <div class="fw-bolder text-white fs-5 mb-1">20 Applications</div>
                            <div class="fs-7" style="color: #AFC0D2;">
                                We apply to 20 jobs that match your saved preferences — no cap on your effort, we do it all.
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="p-5 rounded-3 h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);">
                            <div class="symbol symbol-45px mb-4">
                                <span class="symbol-label" style="background: rgba(3,165,136,0.18); color: #5EE0C0;">
                                    <i class="ki-duotone ki-document fs-2x">
                                        <span class="path1"></span><span class="path2"></span>
                                    </i>
                                </span>
                            </div>
                            <div class="fw-bolder text-white fs-5 mb-1">ATS-Standard CV</div>
                            <div class="fs-7" style="color: #AFC0D2;">
                                Rewritten for each job. Passes the ATS scans that reject 75% of applications.
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="p-5 rounded-3 h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);">
                            <div class="symbol symbol-45px mb-4">
                                <span class="symbol-label" style="background: rgba(184,134,11,0.18); color: #FFD166;">
                                    <i class="ki-duotone ki-message-text-2 fs-2x">
                                        <span class="path1"></span><span class="path2"></span><span class="path3"></span>
                                    </i>
                                </span>
                            </div>
                            <div class="fw-bolder text-white fs-5 mb-1">Tailored Cover Letter</div>
                            <div class="fs-7" style="color: #AFC0D2;">
                                Written for the exact job, in the exact tone. No blank page, no template look.
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="p-5 rounded-3 h-100" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.10);">
                            <div class="symbol symbol-45px mb-4">
                                <span class="symbol-label" style="background: rgba(29,111,204,0.18); color: #7CB7FF;">
                                    <i class="ki-duotone ki-award fs-2x">
                                        <span class="path1"></span><span class="path2"></span><span class="path3"></span>
                                    </i>
                                </span>
                            </div>
                            <div class="fw-bolder text-white fs-5 mb-1">Academic Docs Attached</div>
                            <div class="fs-7" style="color: #AFC0D2;">
                                Your certificates, IDs and appointment letters bundled and sent with every application.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pricing anchor — the "cheap per application" math --}}
                <div class="rounded-4 p-6 p-lg-8 mb-8 mx-auto" style="max-width: 720px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);">
                    <div class="row align-items-center g-4">
                        <div class="col-12 col-md-7 text-center text-md-start">
                            <div class="text-uppercase fw-bold mb-2" style="color: #5EE29B; font-size: 12px; letter-spacing: .08em;">
                                The math is simple
                            </div>
                            <div class="fw-bolder text-white" style="font-size: clamp(1.4rem, 3vw, 1.75rem); line-height: 1.3;">
                                20 applications for UGX 37,000
                            </div>
                            <div class="fs-7 mt-2" style="color: #B9C6D6;">
                                That's <strong class="text-white">UGX 1,850 per tailored application</strong> — less than a cup of coffee at a café in Kampala. And every one of them includes a custom CV, a custom cover letter, and your academic documents.
                            </div>
                        </div>
                        <div class="col-12 col-md-5 text-center">
                            @if($subscriptionPrice)
                                <div class="text-uppercase fw-bold mb-2" style="color: #5EE29B; font-size: 11px; letter-spacing: .08em;">
                                    Your investment
                                </div>
                                <div class="fw-bolder" style="color: #fff; font-size: clamp(2rem, 5vw, 2.6rem); line-height: 1;">
                                    {{ $subscriptionPrice['formatted'] }}
                                </div>
                                <div class="fs-7 mt-2" style="color: #B9C6D6;">per month</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Guarantee — the "no loss" promise --}}
                <div class="d-flex align-items-start gap-3 rounded-3 p-5 mb-8 mx-auto" style="max-width: 720px; background: rgba(94,226,155,0.10); border: 1px solid rgba(94,226,155,0.30);">
                    <i class="ki-duotone ki-shield-tick fs-2x flex-shrink-0" style="color: #5EE29B;">
                        <span class="path1"></span><span class="path2"></span>
                    </i>
                    <div>
                        <div class="fw-bolder text-white fs-6 mb-1">You get all 20 — even if the month runs out.</div>
                        <div class="fs-7" style="color: #B9C6D6;">
                            If we don't complete all 20 applications within your 30-day period, we keep your subscription active — at no extra cost — until the 20th application is submitted. <strong class="text-white">Then we stop.</strong> No surprise renewals, no chasing. You only pay again if you want another 20.
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="text-center">
                    @if($subscriptionPrice)
                        <button class="btn btn-lg fw-bold px-10 py-4 shadow-lg" id="upgradeAutoApplyBtn"
                                style="background: linear-gradient(135deg, #20AA3E 0%, #03A588 100%); border: none; color: #fff; font-size: 1.05rem;">
                            <i class="ki-duotone ki-rocket fs-2 me-2">
                                <span class="path1"></span><span class="path2"></span>
                            </i>
                            Activate My Agent — {{ $subscriptionPrice['formatted'] }}/month
                        </button>
                        <div class="fs-8 mt-4" style="color: #B9C6D6;">
                            <i class="ki-duotone ki-check-circle fs-6 me-1" style="color: #5EE29B;">
                                <span class="path1"></span><span class="path2"></span>
                            </i>
                            Instant activation · Mobile Money · Cancel anytime
                        </div>
                    @else
                        <div class="alert alert-warning" style="max-width: 480px; margin: 0 auto;">
                            Pricing is not available in your region yet.
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Payment Modal --}}
        @if($subscriptionPrice)
            <div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 pb-0">
                            <h3 class="fw-bold mb-0">Activate Auto Apply Agent</h3>
                            <button type="button" class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" id="paymentModalClose">
                                <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="bg-light-primary rounded p-4 mb-5 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted fs-8">Premium Subscription</div>
                                    <div class="fw-bold fs-5">Auto Apply Agent</div>
                                </div>
                                <div class="text-end">
                                    <div class="text-muted fs-8">Amount</div>
                                    <div class="fw-bold fs-4 text-primary" id="pm_amount">{{ $subscriptionPrice['formatted'] }}</div>
                                </div>
                            </div>

                            <label class="fw-semibold fs-7 mb-2">Pay with</label>
                            <div class="d-flex flex-column gap-2 mb-5">
                                <label class="d-flex align-items-center gap-3 p-3 border rounded cursor-pointer pm-method-option">
                                    <input type="radio" name="pm_method" value="mobile_money" class="form-check-input mt-0" checked>
                                    <i class="ki-duotone ki-phone fs-2 text-primary"><span class="path1"></span><span class="path2"></span></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold fs-7">Mobile Money</div>
                                        <div class="text-muted fs-8">MTN or Airtel — prompt on your phone</div>
                                    </div>
                                </label>
                                {{--
                                <label class="d-flex align-items-center gap-3 p-3 border rounded cursor-pointer pm-method-option">
                                    <input type="radio" name="pm_method" value="card" class="form-check-input mt-0">
                                    <i class="ki-duotone ki-credit-cart fs-2 text-success"><span class="path1"></span><span class="path2"></span></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold fs-7">Card</div>
                                        <div class="text-muted fs-8">Visa or Mastercard</div>
                                    </div>
                                </label>
                                --}}
                            </div>

                            <div id="pm_phone_wrap" class="mb-4">
                                <label class="fw-semibold fs-7 mb-2">Mobile Money Number</label>
                                <input type="tel" id="pm_phone" class="form-control form-control-lg" placeholder="+256 754 428 612">
                            </div>

                            <div id="pm_error" class="alert alert-light-danger mt-4 mb-0 d-none"></div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="pm_submit_btn" data-kt-indicator="off">
                                <span class="indicator-label">
                                    <i class="ki-duotone ki-lock fs-3 me-2"><span class="path1"></span><span class="path2"></span></i>
                                    Pay Now
                                </span>
                                <span class="indicator-progress">
                                    Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    {{-- ═══════════════════════════════════════════════════════════
         STATE 2: ACTIVE but no runs yet
         ═══════════════════════════════════════════════════════════ --}}
    @elseif(empty($runs))
        <div class="card card-flush">
            <div class="card-body py-15 text-center">
                <i class="ki-duotone ki-rocket fs-5tx text-muted mb-5 d-block">
                    <span class="path1"></span><span class="path2"></span>
                </i>
                <h3 class="fw-bold text-gray-800 mb-3">Your agent is warming up</h3>
                <p class="text-muted fs-6" style="max-width:560px; margin:0 auto;">
                    Make sure your CV is uploaded and your job preferences are set.
                    Your first auto-apply run will happen overnight.
                </p>
                <div class="d-flex justify-content-center gap-3 mt-6">
                    <a href="{{ route('cv.edit') }}" class="btn btn-light-primary">Manage CV</a>
                    <a href="{{ route('alert.preferences') }}" class="btn btn-light-primary">Job Preferences</a>
                </div>
            </div>
        </div>

    {{-- ═══════════════════════════════════════════════════════════
         STATE 3: ACTIVE and has runs
         ═══════════════════════════════════════════════════════════ --}}
    @else
        <div class="d-flex flex-column gap-5">
            @foreach($runs as $run)
                <div class="card card-flush">
                    <div class="card-header align-items-center py-5 border-0">
                        <div class="d-flex align-items-center gap-4">
                            <div class="d-flex flex-column text-center" style="min-width:70px;">
                                <div class="fs-2 fw-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($run['run_date'])->format('d') }}
                                </div>
                                <div class="text-muted fs-8 text-uppercase">
                                    {{ \Carbon\Carbon::parse($run['run_date'])->format('M Y') }}
                                </div>
                            </div>
                            <div class="border-start border-2 border-gray-300 ps-4">
                                <div class="fw-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($run['run_date'])->format('l') }}
                                </div>
                                <div class="text-muted fs-7">
                                    @if(($run['applied_count'] ?? 0) > 0)
                                        We applied to <strong>{{ $run['applied_count'] }}</strong>
                                        {{ \Illuminate\Support\Str::plural('job', $run['applied_count']) }} for you
                                    @else
                                        No automatic applications on this day
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-toolbar gap-2">
                            @if(($run['applied_count'] ?? 0) > 0)
                                <span class="badge badge-light-success">
                                    {{ $run['applied_count'] }} applied
                                </span>
                            @endif
                            @if(($run['relayed_count'] ?? 0) > 0)
                                <span class="badge badge-light-warning">
                                    {{ $run['relayed_count'] }} to apply
                                </span>
                            @endif
                            <span class="badge badge-light-secondary">{{ $run['status_label'] ?? 'Done' }}</span>
                        </div>
                    </div>

                    @if(!empty($run['relays']))
                        <div class="card-body pt-0">
                            <div class="separator my-4"></div>

                            @foreach($run['relays'] as $relay)
                                <div class="d-flex flex-wrap justify-content-between align-items-center p-4 bg-light-warning rounded mb-3">
                                    <div>
                                        <div class="fw-bold">{{ $relay['job_title'] }}</div>
                                        <div class="text-muted fs-7">{{ $relay['company'] }}</div>
                                    </div>
                                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                                        @if(!empty($relay['cv_html']) || !empty($relay['cover_html']))
                                            <button class="btn btn-sm btn-light-primary" onclick='openSeekerDrawer(@json($relay))'>
                                                <i class="ki-duotone ki-eye fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                                View Documents
                                            </button>
                                        @endif

                                        @if($relay['status'] === 'applied')
                                            <span class="badge badge-success py-3 px-4">Applied ✓</span>
                                        @else
                                            <a href="{{ url('/job/' . $relay['job_slug']) }}" class="btn btn-sm btn-primary">Apply Now</a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- ── Pagination ──────────────────────────────── --}}
        @if($lastPage > 1)
            <div class="d-flex justify-content-between align-items-center mt-6 flex-wrap gap-2">
                <div class="text-muted fs-7">
                    Page <span class="fw-bold">{{ $currentPage }}</span>
                    of <span class="fw-bold">{{ $lastPage }}</span>
                    — {{ $totalRuns }} {{ \Illuminate\Support\Str::plural('run', $totalRuns) }}
                </div>
                <nav>
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => max(1, $currentPage - 1)]) }}">
                                ‹ Prev
                            </a>
                        </li>

                        @php
                            $start = max(1, $currentPage - 2);
                            $end   = min($lastPage, $currentPage + 2);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => 1]) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled"><span class="page-link">…</span></li>
                            @endif
                        @endif

                        @for($i = $start; $i <= $end; $i++)
                            <li class="page-item {{ $i === $currentPage ? 'active' : '' }}">
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                            </li>
                        @endfor

                        @if($end < $lastPage)
                            @if($end < $lastPage - 1)
                                <li class="page-item disabled"><span class="page-link">…</span></li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $lastPage]) }}">
                                    {{ $lastPage }}
                                </a>
                            </li>
                        @endif

                        <li class="page-item {{ $currentPage >= $lastPage ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => min($lastPage, $currentPage + 1)]) }}">
                                Next ›
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        @endif
    @endif
</div>

{{-- ══════════════════ SEEKER DOCUMENTS DRAWER ══════════════════ --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="seekerDrawer" style="width: 800px;">
    <div class="offcanvas-header border-bottom">
        <div>
            <h5 class="offcanvas-title mb-0" id="sdTitle">Application Documents</h5>
            <div class="text-muted fs-8" id="sdCompany"></div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x border-0 fs-6 fw-semibold mb-4" id="sdTabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#sd_cv">CV Used</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#sd_cover">Cover Letter Used</a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="sd_cv">
                <div id="sdCvContent" class="bg-white p-4 rounded shadow-sm border" style="font-family: Georgia, serif; font-size: 13px; line-height: 1.6; color: #0F1B2D; min-height: 200px;">
                    <p class="text-muted text-center py-10">Loading...</p>
                </div>
            </div>
            <div class="tab-pane fade" id="sd_cover">
                <div id="sdCoverContent" class="bg-white p-4 rounded shadow-sm border" style="font-family: Georgia, serif; font-size: 13px; line-height: 1.6; color: #0F1B2D; min-height: 200px;">
                    <p class="text-muted text-center py-10">Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Seeker documents drawer ──
    const seekerDrawer = new bootstrap.Offcanvas(document.getElementById('seekerDrawer'));

    window.openSeekerDrawer = function(relay) {
        document.getElementById('sdTitle').textContent = relay.job_title || 'Application Documents';
        document.getElementById('sdCompany').textContent = relay.company || '';

        document.getElementById('sdCvContent').innerHTML = relay.cv_html || '<p class="text-muted">No CV generated.</p>';
        document.getElementById('sdCoverContent').innerHTML = relay.cover_html || '<p class="text-muted">No cover letter generated.</p>';

        new bootstrap.Tab(document.querySelector('#sdTabs a[href="#sd_cv"]')).show();
        seekerDrawer.show();
    };

    // ── Payment modal (only mounted if $subscriptionPrice is set) ──
    document.addEventListener('DOMContentLoaded', function () {
        const upgradeBtn = document.getElementById('upgradeAutoApplyBtn');
        const modalEl    = document.getElementById('paymentModal');
        if (!upgradeBtn || !modalEl) return;

        const modal      = new bootstrap.Modal(modalEl);
        const submitBtn  = document.getElementById('pm_submit_btn');
        const phoneWrap  = document.getElementById('pm_phone_wrap');
        const phoneInput = document.getElementById('pm_phone');
        const errorEl    = document.getElementById('pm_error');
        const csrf       = document.querySelector('meta[name="csrf-token"]')?.content;

        upgradeBtn.addEventListener('click', () => modal.show());

        // Toggle phone input based on method
        modalEl.querySelectorAll('input[name="pm_method"]').forEach(radio => {
            radio.addEventListener('change', function () {
                phoneWrap.classList.toggle('d-none', this.value === 'card');
                errorEl.classList.add('d-none');
            });
        });

        submitBtn.addEventListener('click', async function () {
            const method = modalEl.querySelector('input[name="pm_method"]:checked')?.value || 'mobile_money';
            const phone  = (phoneInput?.value || '').trim();

            if (method === 'mobile_money' && !phone) {
                errorEl.textContent = 'Please enter your mobile money number.';
                errorEl.classList.remove('d-none');
                return;
            }

            this.disabled = true;
            this.setAttribute('data-kt-indicator', 'on');
            errorEl.classList.add('d-none');

            try {
                const res = await fetch('{{ route("auto-apply.subscribe") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({ phone: method === 'mobile_money' ? phone : null, method }),
                });
                const data = await res.json();

                if (data.success) {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }

                    // ✅ PROMPT SENT: Start polling for success
                    this.setAttribute('data-kt-indicator', 'off');
                    this.disabled = false;
                    
                    // Change modal content to show "Waiting for PIN"
                    document.getElementById('pm_amount').textContent = "Check your phone";
                    errorEl.className = 'alert alert-light-primary mt-4 mb-0';
                    errorEl.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Please enter your PIN on your phone. Waiting for confirmation...';
                    errorEl.classList.remove('d-none');

                    // Hide the form fields
                    modalEl.querySelector('.modal-body').querySelectorAll('.mb-4, .mb-5').forEach(el => el.classList.add('d-none'));
                    submitBtn.classList.add('d-none'); // Hide the Pay button
                    modalEl.querySelector('.modal-footer .btn-light').classList.add('d-none'); // Hide Cancel

                    // Poll every 3 seconds
                    let attempts = 0;
                    const maxAttempts = 40; // 2 minutes max
                    
                    const poll = setInterval(async () => {
                        attempts++;
                        
                        try {
                            const statusRes = await fetch('{{ route("auto-apply.check-status") }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                                body: JSON.stringify({ reference: data.deposit_ref })
                            });
                            const statusData = await statusRes.json();

                            if (statusData.success && statusData.status === 'completed') {
                                clearInterval(poll);
                                errorEl.className = 'alert alert-success mt-4 mb-0';
                                errorEl.innerHTML = '✅ Payment confirmed! Activating your agent...';
                                setTimeout(() => window.location.reload(), 1500);
                                return;
                            }

                            if (statusData.status === 'failed') {
                                clearInterval(poll);
                                errorEl.className = 'alert alert-danger mt-4 mb-0';
                                errorEl.innerHTML = '❌ Payment failed or was cancelled. Please try again.';
                                setTimeout(() => window.location.reload(), 3000);
                                return;
                            }

                            // Update text with attempt count
                            errorEl.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Waiting for confirmation... (${attempts * 3}s)`;

                        } catch (e) {
                            // Network blip, keep trying
                        }

                        if (attempts >= maxAttempts) {
                            clearInterval(poll);
                            errorEl.className = 'alert alert-warning mt-4 mb-0';
                            errorEl.innerHTML = '⏱️ Timed out. If you paid, please refresh the page.';
                            setTimeout(() => window.location.reload(), 3000);
                        }
                    }, 3000);
                } else {
                    errorEl.textContent = data.message || 'Payment failed. Please try again.';
                    errorEl.classList.remove('d-none');
                    this.disabled = false;
                    this.setAttribute('data-kt-indicator', 'off');
                }
            } catch (e) {
                errorEl.textContent = 'Network error. Please check your connection.';
                errorEl.classList.remove('d-none');
                this.disabled = false;
                this.setAttribute('data-kt-indicator', 'off');
            }
        });
        
    });
</script>
@endpush