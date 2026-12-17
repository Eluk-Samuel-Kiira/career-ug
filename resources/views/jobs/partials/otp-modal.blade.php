<div class="modal fade" id="jpOtpModal" tabindex="-1" aria-labelledby="jpOtpModalLabel" aria-hidden="true"
     data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      {{-- Close (X) button --}}
      <button type="button"
              class="btn-close position-absolute top-0 end-0 m-3"
              style="z-index:10;"
              data-bs-dismiss="modal"
              aria-label="Close"
              data-otp-close></button>

      <div class="modal-body p-4 p-md-5">

        {{-- Step 1: email --}}
        <div data-otp-step="email">
          <h4 class="fw-bold mb-2" id="jpOtpModalLabel">Sign in to continue</h4>
          <p class="text-muted mb-4">We'll email you a 6-digit code. You won't lose what you're doing.</p>
          <label class="form-label fw-semibold">Email address</label>
          <input type="email" class="form-control mb-3" data-otp-email placeholder="you@example.com" autocomplete="email">
          <button type="button" class="btn jp-btn-primary w-100 py-3" data-otp-send
                  data-idle-label="Send code">Send code</button>
          <button type="button" class="btn btn-link w-100 text-muted mt-2" data-bs-dismiss="modal">Cancel</button>
        </div>

        {{-- Step 2: code --}}
        <div data-otp-step="code" class="d-none">
          <h4 class="fw-bold mb-2">Enter your code</h4>
          <p class="text-muted mb-3">
            We sent a 6-digit code to <strong data-otp-email-display></strong>.
          </p>
          <input type="text" class="form-control mb-3 text-center fw-bold"
                 style="font-size:1.6rem;letter-spacing:.6rem;"
                 maxlength="6" inputmode="numeric" pattern="[0-9]*"
                 data-otp-code placeholder="000000" autocomplete="one-time-code">
          <button type="button" class="btn jp-btn-primary w-100 py-3" data-otp-verify
                  data-idle-label="Verify">Verify</button>
          <button type="button" class="btn btn-link w-100 text-muted mt-2" data-otp-back>Use a different email</button>
          <button type="button" class="btn btn-link w-100 text-muted" data-bs-dismiss="modal">Cancel</button>
        </div>

        {{-- Step 3: register new seeker — matches the login page's register form --}}
        <div data-otp-step="register" class="d-none">
          <h4 class="fw-bold mb-2">No account found</h4>
          <p class="text-muted mb-3">
            Create a free job seeker account to continue. We'll email you a code next.
          </p>

          <div class="row g-3 mb-3">
            <div class="col-6">
              <label class="form-label fw-semibold">First name</label>
              <input type="text" class="form-control" data-otp-reg-first placeholder="Jordan">
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Last name</label>
              <input type="text" class="form-control" data-otp-reg-last placeholder="Lee">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Desired job title</label>
            <input type="text" class="form-control" data-otp-reg-title
                   placeholder="e.g. Warehouse Supervisor">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">WhatsApp Number</label>
            <div class="input-group">
              <span class="input-group-text"
                    style="border-radius:10px 0 0 10px; border-color:var(--jp-line); background:#f8f9fa; font-weight:600; color:var(--jp-muted);">
                {{ config('app.country_phone_code', '+256') }}
              </span>
              <input type="tel" class="form-control" data-otp-reg-phone
                     placeholder="7XX XXX XXX"
                     style="border-radius:0 10px 10px 0; border-color:var(--jp-line);">
            </div>
            <div class="text-muted fs-8 mt-1">Include your phone number without the country code</div>
          </div>

          <div class="form-check form-check-custom mb-3">
            <input class="form-check-input" type="checkbox" id="otpTerms" data-otp-reg-terms>
            <label class="form-check-label fs-8 text-muted" for="otpTerms">
              I agree to the <a href="{{ route('home') }}" class="text-hover-primary" target="_blank">Terms &amp; Conditions</a>
              and <a href="{{ route('home') }}" class="text-hover-primary" target="_blank">Privacy Policy</a>.
            </label>
          </div>

          <button type="button" class="btn jp-btn-primary w-100 py-3" data-otp-register
                  data-idle-label="Create account &amp; send code">Create account &amp; send code</button>
          <button type="button" class="btn btn-link w-100 text-muted mt-2" data-otp-back>Use a different email</button>
          <button type="button" class="btn btn-link w-100 text-muted" data-bs-dismiss="modal">Cancel</button>
        </div>

        <div class="alert alert-danger d-none mt-3 mb-0" data-otp-error></div>
      </div>
    </div>
  </div>
</div>