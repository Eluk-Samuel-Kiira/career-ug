{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- CONTACT MODAL — Custom Plan / WhatsApp Support            --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="jpContactModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="static" data-bs-keyboard="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header border-0 pb-0">
        <div>
          <h3 class="fw-bold mb-0" id="jpContactModalTitle">Contact us</h3>
          <div class="text-muted fs-7" id="jpContactModalSubtitle">
            We usually reply within a few hours.
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body pt-4">

        <div class="alert alert-light-primary fs-8 mb-4 d-none" id="jpContactModalSourceBadge"></div>

        <form id="jpContactForm" autocomplete="on">

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Your name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control form-control-lg"
                     placeholder="Jordan Lee" required maxlength="120">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control form-control-lg"
                     placeholder="you@example.com" required maxlength="255">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone (optional)</label>
              <input type="tel" name="phone" class="form-control"
                     placeholder="+256 700 000 000" maxlength="30">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Company (optional)</label>
              <input type="text" name="company" class="form-control"
                     placeholder="Acme Pty Ltd" maxlength="200">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">How can we help? <span class="text-danger">*</span></label>
            <textarea name="message" rows="5" class="form-control"
                      placeholder="Tell us what you need — team size, number of hires, timeline, anything that helps us give you a useful answer."
                      required minlength="10" maxlength="3000"></textarea>
            <div class="text-muted fs-8 mt-1">Min 10 characters.</div>
          </div>

          <input type="hidden" name="source" id="jpContactSource" value="pricing_custom_plan">

          <div class="alert alert-danger d-none" id="jpContactError"></div>

          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn jp-btn-primary" id="jpContactSubmitBtn">
            <span class="indicator-label">…Send message</span>
            <span class="indicator-progress">Sending… <span class="spinner-border …"></span></span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


@push('scripts')
<script>
(function () {
    'use strict';

    const modalEl = document.getElementById('jpContactModal');
    if (!modalEl) return;

    const modal       = new bootstrap.Modal(modalEl);
    const titleEl     = document.getElementById('jpContactModalTitle');
    const subtitleEl  = document.getElementById('jpContactModalSubtitle');
    const sourceEl    = document.getElementById('jpContactSource');
    const sourceBadge = document.getElementById('jpContactModalSourceBadge');
    const form        = document.getElementById('jpContactForm');
    const errorEl     = document.getElementById('jpContactError');
    const submitBtn   = document.getElementById('jpContactSubmitBtn');
    const CSRF        = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.classList.remove('d-none');
    }
    function clearError() {
        errorEl.classList.add('d-none');
    }

    function setBusy(busy) {
        if (!submitBtn) return;
        submitBtn.disabled = busy;

        const label   = submitBtn.querySelector('.indicator-label');
        const prog    = submitBtn.querySelector('.indicator-progress');

        if (busy) {
            // Keep the button width — put the spinner INSIDE the label text
            if (label) {
                label.dataset.originalHtml = label.innerHTML;
                label.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending…';
            }
            if (prog) prog.classList.add('d-none');   // hide the old progress block
        } else {
            if (label) {
                label.innerHTML = label.dataset.originalHtml || label.innerHTML;
                delete label.dataset.originalHtml;
            }
            if (prog) prog.classList.add('d-none');
        }
    }

    // ── Open the modal from any [data-jp-contact] button ──
    document.querySelectorAll('[data-jp-contact]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const source   = this.dataset.source   || 'pricing_custom_plan';
            const title    = this.dataset.title    || 'Contact us';
            const subtitle = this.dataset.subtitle || 'We usually reply within a few hours.';

            titleEl.textContent    = title;
            subtitleEl.textContent = subtitle;
            sourceEl.value         = source;

            // Source badge — shows the visitor which context they're in
            sourceBadge.classList.remove('d-none');
            sourceBadge.textContent = 'Context: ' + title;

            clearError();
            form.reset();
            // Re-set source after reset (form.reset() wipes hidden inputs)
            sourceEl.value = source;

            modal.show();
            setTimeout(() => form.querySelector('[name="name"]')?.focus(), 250);
        });
    });

    // ── Submit ──
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearError();

        const data = Object.fromEntries(new FormData(form).entries());

        if (!data.name?.trim())    return showError('Please enter your name.');
        if (!data.email?.trim())   return showError('Please enter your email address.');
        if (!/^\S+@\S+\.\S+$/.test(data.email)) return showError('Please enter a valid email address.');
        if (!data.message || data.message.trim().length < 10) {
            return showError('Please write a short message (at least 10 characters).');
        }

        setBusy(true);
        try {
            const res = await fetch('{{ route("contact.custom-plan") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data),
            });
            const json = await res.json().catch(() => ({ success: false, message: 'Invalid response.' }));

            if (json.success) {
                modal.hide();
                if (typeof window.showToast === 'function') {
                    window.showToast('success', json.message || 'Message sent — we\'ll be in touch.', 'Sent');
                } else {
                    alert(json.message || 'Message sent.');
                }
            } else {
                showError(json.message || 'Could not send your message.');
            }
        } catch (e) {
            showError('Network error — please try again.');
        } finally {
            setBusy(false);
        }
    });

    // ── Reset on close ──
    modalEl.addEventListener('hidden.bs.modal', function () {
        form.reset();
        clearError();
        sourceBadge.classList.add('d-none');
        setBusy(false);
    });
})();
</script>
@endpush