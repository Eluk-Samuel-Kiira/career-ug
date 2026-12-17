<script>
(function () {
  'use strict';

  const CSRF     = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const modalEl  = document.getElementById('jpOtpModal');
  const modal    = modalEl ? new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false }) : null;
  const steps    = modalEl ? modalEl.querySelectorAll('[data-otp-step]') : [];
  const emailIn  = modalEl?.querySelector('[data-otp-email]');
  const codeIn   = modalEl?.querySelector('[data-otp-code]');
  const errBox   = modalEl?.querySelector('[data-otp-error]');
  const emailDisp= modalEl?.querySelector('[data-otp-email-display]');

  const regFirst = modalEl?.querySelector('[data-otp-reg-first]');
  const regLast  = modalEl?.querySelector('[data-otp-reg-last]');
  const regTitle = modalEl?.querySelector('[data-otp-reg-title]');
  const regPhone = modalEl?.querySelector('[data-otp-reg-phone]');
  const regTerms = modalEl?.querySelector('[data-otp-reg-terms]');

  const sendBtn  = modalEl?.querySelector('[data-otp-send]');
  const verifyBtn= modalEl?.querySelector('[data-otp-verify]');
  const regBtn   = modalEl?.querySelector('[data-otp-register]');

  let pending   = null;   // { email }
  let onSuccess = null;   // callback after login
  let intent    = null;   // persisted in sessionStorage

  // ── Step / error helpers ─────────────────────────────────────
  function showStep(name) {
    steps.forEach(s => s.classList.toggle('d-none', s.dataset.otpStep !== name));
    if (errBox) errBox.classList.add('d-none');
  }
  function showError(msg) {
    if (!errBox) return;
    errBox.textContent = msg;
    errBox.classList.remove('d-none');
  }

  // ── Busy state on a button (spinner + disable + restore) ────
  function setBusy(btn, busy, busyLabel) {
    if (!btn) return;
    if (busy) {
      btn.dataset.wasDisabled = btn.disabled ? '1' : '0';
      btn.dataset.idleHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML =
        `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>` +
        (busyLabel || 'Please wait...');
    } else {
      btn.disabled = btn.dataset.wasDisabled === '1';
      if (btn.dataset.idleHtml) btn.innerHTML = btn.dataset.idleHtml;
    }
  }

  // ── POST helper ──────────────────────────────────────────────
  async function post(url, body) {
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CSRF,
      },
      body: JSON.stringify(body),
    });
    return res.json().catch(() => ({ success: false, message: 'Invalid response.' }));
  }

  // ── Send OTP ─────────────────────────────────────────────────
  async function sendOtp(email, triggerBtn) {
    pending = { email };
    setBusy(triggerBtn || sendBtn, true, 'Sending code...');
    try {
      const data = await post('{{ route("auth.otp.request") }}', { email });
      if (!data.success) return showError(data.message || 'Could not send code.');
      if (data.is_new) {
        showStep('register');
      } else {
        emailDisp.textContent = email;
        showStep('code');
        setTimeout(() => codeIn?.focus(), 100);
      }
    } catch (e) {
      showError('Network error. Please try again.');
    } finally {
      setBusy(triggerBtn || sendBtn, false);
    }
  }

  // ── Register new seeker, then send OTP ───────────────────────
  async function registerAndSend() {
    const first = regFirst?.value.trim() || '';
    const last  = regLast?.value.trim() || '';
    const title = regTitle?.value.trim() || '';
    const phone = regPhone?.value.trim() || '';
    const terms = regTerms?.checked || false;

    if (!first || !last) {
      return showError('Please enter your first and last name.');
    }
    if (!terms) {
      return showError('Please accept the Terms & Conditions to continue.');
    }

    setBusy(regBtn, true, 'Creating account...');
    try {
      // Use the same POST /register endpoint as the login page
      const reg = await post('{{ route("register") }}', {
        email:        pending.email,
        first_name:   first,
        last_name:    last,
        desired_title: title,
        phone:         phone,
        account_type: 'seeker',
        country_code: '{{ country_code() }}',
        terms:        true,
        skip_magic_link:  true, 
      });

      if (!reg.success) {
        return showError(reg.message || 'Registration failed.');
      }

      // Account exists now — request an OTP so we can verify on this same page
      setBusy(regBtn, false);
      await sendOtp(pending.email, sendBtn);
    } catch (e) {
      showError('Network error. Please try again.');
    } finally {
      setBusy(regBtn, false);
    }
  }

  // ── Verify code ──────────────────────────────────────────────
  async function verifyCode() {
    const code = (codeIn?.value || '').trim();
    if (!/^\d{6}$/.test(code)) return showError('Enter the 6-digit code.');

    setBusy(verifyBtn, true, 'Verifying...');
    try {
      const data = await post('{{ route("auth.otp.verify") }}', {
        email: pending.email,
        code,
      });

      if (!data.success) {
        return showError(data.message || 'Invalid code.');
      }

      // Update the layout's "user-logged-in" meta so subsequent calls know.
      const meta = document.querySelector('meta[name="user-logged-in"]');
      if (meta) meta.content = 'true';

      modal.hide();

      if (typeof onSuccess === 'function') {
        onSuccess(data.user);
      } else if (intent) {
        runIntent(intent);
      }
    } catch (e) {
      showError('Network error. Please try again.');
    } finally {
      setBusy(verifyBtn, false);
    }
  }

  // ── Run a persisted intent after login ───────────────────────
  function runIntent(i) {
    sessionStorage.removeItem('jp_auth_intent');
    if (i.type === 'save') {
      document.querySelector('.jp-save-job-btn')?.click();
    } else if (i.type === 'apply') {
      document.querySelector('.jp-easy-apply-btn')?.click();
    } else if (i.type === 'navigate' && i.url) {
      window.location.href = i.url;
    }
  }

  // ── Button wiring ────────────────────────────────────────────
  sendBtn?.addEventListener('click', () => {
    const email = emailIn.value.trim();
    if (!/^\S+@\S+\.\S+$/.test(email)) return showError('Enter a valid email.');
    sendOtp(email, sendBtn);
  });

  verifyBtn?.addEventListener('click', verifyCode);

  regBtn?.addEventListener('click', registerAndSend);

  modalEl?.querySelectorAll('[data-otp-back]').forEach(b => b.addEventListener('click', () => {
    pending = null;
    showStep('email');
  }));

  // Enter key submits
  emailIn?.addEventListener('keydown', e => { if (e.key === 'Enter') sendBtn?.click(); });
  codeIn?.addEventListener('keydown',  e => { if (e.key === 'Enter') verifyBtn?.click(); });

  // Reset state on close
  modalEl?.addEventListener('hidden.bs.modal', () => {
    pending = null;
    onSuccess = null;
    if (!window.jpIsLoggedIn || !window.jpIsLoggedIn()) {
      sessionStorage.removeItem('jp_auth_intent');
    }
    showStep('email');
    if (emailIn) emailIn.value = '';
    if (codeIn)  codeIn.value  = '';
    if (errBox)  errBox.classList.add('d-none');
  });

  // ── Public API ───────────────────────────────────────────────
  window.jpIsLoggedIn = () =>
    document.querySelector('meta[name="user-logged-in"]')?.content === 'true';

  window.jpRequireLogin = function (callback, intentObj) {
    if (window.jpIsLoggedIn()) {
      if (typeof callback === 'function') callback();
      return;
    }
    if (!modal) {
      window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
      return;
    }
    onSuccess = callback || null;
    intent    = intentObj || null;
    if (intent) sessionStorage.setItem('jp_auth_intent', JSON.stringify(intent));
    showStep('email');
    if (emailIn) emailIn.value = '';
    if (codeIn)  codeIn.value  = '';
    modal.show();
    setTimeout(() => emailIn?.focus(), 300);
  };

  // ── On page load: if a stored intent exists and user is logged in, run it ──
  window.addEventListener('DOMContentLoaded', () => {
    if (!window.jpIsLoggedIn()) return;
    const stored = sessionStorage.getItem('jp_auth_intent');
    if (!stored) return;
    try {
      const i = JSON.parse(stored);
      if (i.type === 'save' && document.querySelector('.jp-save-job-btn')) {
        runIntent(i);
      } else if (i.type === 'apply' && document.querySelector('.jp-easy-apply-btn')) {
        runIntent(i);
      } else if (i.type === 'navigate' && i.url) {
        runIntent(i);
      }
    } catch (e) { /* ignore */ }
  });
})();
</script>