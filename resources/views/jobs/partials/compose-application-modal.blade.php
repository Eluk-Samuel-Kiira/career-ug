<div class="modal fade" id="composeApplicationModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="static" data-bs-keyboard="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center gap-3">
          <div class="symbol symbol-40px">
            <span class="symbol-label bg-light-primary">
              <i class="ki-duotone ki-sms fs-2x text-primary">
                <span class="path1"></span><span class="path2"></span>
              </i>
            </span>
          </div>
          <div>
            <h5 class="modal-title fw-bold mb-0">Apply by email</h5>
            <div class="text-muted fs-8" data-compose-subject-line></div>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body pt-4">

        <div class="alert alert-light-primary fs-8 mb-4">
          We'll send this from <strong>{{ config('app.name') }}</strong> on your behalf.
          The employer sees your name and email; replies go straight to you.
          <br><strong>You're CC'd automatically.</strong> No files are stored on our servers.
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">To</label>
          <input type="text" class="form-control" data-compose-to readonly>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Your name</label>
            <input type="text" class="form-control" data-compose-name placeholder="Jordan Lee">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Your email (CC + Reply-To)</label>
            <input type="email" class="form-control" data-compose-email placeholder="you@example.com">
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Job title</label>
            <input type="text" class="form-control" data-compose-job-title readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Company</label>
            <input type="text" class="form-control" data-compose-company readonly>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Subject</label>
          <input type="text" class="form-control" data-compose-subject>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Cover / application letter</label>
          <textarea class="form-control" rows="10" data-compose-body></textarea>
          <div class="text-muted fs-8 mt-1">
            We'll pre-fill a standard letter for you — edit it to fit.
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Attach CV, cover letter, certificates</label>
          <input type="file" class="form-control" data-compose-files multiple
                 accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
          <div class="text-muted fs-8 mt-1">
            At least 1 file · Max 10 MB each · 20 MB total · Not stored on our servers
          </div>
          <div class="d-flex flex-wrap gap-2 mt-2" data-compose-attachments></div>
        </div>

        <div class="alert alert-danger d-none mt-3 mb-0" data-compose-error></div>
      </div>

      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn jp-btn-primary" data-compose-send
                data-idle-label="Send application">
          <span class="spinner-border spinner-border-sm me-2 d-none" data-compose-spinner
                role="status" aria-hidden="true"></span>
          <span data-compose-btn-label>Send application</span>
        </button>
      </div>

    </div>
  </div>
</div>

@push('scripts')
<script>
(function () {
    'use strict';

    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const composeEl = document.getElementById('composeApplicationModal');
    if (!composeEl) return;

    const composeModal = new bootstrap.Modal(composeEl, { backdrop: 'static', keyboard: true });

    const toInput       = composeEl.querySelector('[data-compose-to]');
    const nameInput     = composeEl.querySelector('[data-compose-name]');
    const emailInput    = composeEl.querySelector('[data-compose-email]');
    const jobTitleIn    = composeEl.querySelector('[data-compose-job-title]');
    const companyIn     = composeEl.querySelector('[data-compose-company]');
    const subjectIn     = composeEl.querySelector('[data-compose-subject]');
    const bodyIn        = composeEl.querySelector('[data-compose-body]');
    const filesIn       = composeEl.querySelector('[data-compose-files]');
    const attachmentsEl = composeEl.querySelector('[data-compose-attachments]');
    const errorBox      = composeEl.querySelector('[data-compose-error]');
    const sendBtn       = composeEl.querySelector('[data-compose-send]');
    const sendLabel     = composeEl.querySelector('[data-compose-btn-label]');
    const spinner       = composeEl.querySelector('[data-compose-spinner]');
    const subjectLine   = composeEl.querySelector('[data-compose-subject-line]');

    let attachedFiles = [];

    function escapeHtml(t) {
        if (t === null || t === undefined) return '';
        const d = document.createElement('div');
        d.textContent = String(t);
        return d.innerHTML;
    }

    function buildDefaults(jobTitle, companyName, userName) {
        const subj = `Application for ${jobTitle || 'the role'}${companyName ? ' at ' + companyName : ''}`;
        const body =
`Dear Hiring Manager,

Please find attached my application for the ${jobTitle || '[Job Title]'} position${companyName ? ' at ' + companyName : ''}.

My CV${attachedFiles.length > 1 ? ' and supporting documents are' : ' is'} attached and outline the experience, qualifications and skills I would bring to the role.

I would welcome the opportunity to discuss my application with you at your earliest convenience.

Thank you for your time and consideration.

Yours faithfully,
${userName || '[Your name]'}`;
        return { subj, body };
    }

    function fillComposeModal(btn) {
        const to        = btn.dataset.employerEmail || '';
        const jobTitle  = btn.dataset.jobTitle || '';
        const company   = btn.dataset.companyName || '';
        const userName  = document.querySelector('meta[name="user-name"]')?.content || '';
        const userEmail = document.querySelector('meta[name="user-email"]')?.content || '';

        toInput.value    = to;
        jobTitleIn.value = jobTitle;
        companyIn.value  = company;
        nameInput.value  = userName;
        emailInput.value = userEmail;

        attachedFiles = [];
        filesIn.value = '';
        renderAttachments();

        const { subj, body } = buildDefaults(jobTitle, company, userName);
        subjectIn.value = subj;
        bodyIn.value    = body;
        subjectLine.textContent = `To: ${to}`;

        clearError();
        setBusy(false);
    }

    // Bind compose buttons
    document.querySelectorAll('.jp-compose-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const isLoggedIn = document.querySelector('meta[name="user-logged-in"]')?.content === 'true';
            if (!isLoggedIn) {
                window.showLoginGate(
                    () => { fillComposeModal(btn); composeModal.show(); },
                    { type: 'compose', jobId: btn.dataset.jobId || null }
                );
                return;
            }
            fillComposeModal(btn);
            composeModal.show();
        });
    });

    // File picker
    filesIn?.addEventListener('change', function () {
        const list = Array.from(this.files || []);
        attachedFiles = attachedFiles.concat(list);
        renderAttachments();
        this.value = '';
    });

    function renderAttachments() {
        if (!attachmentsEl) return;
        attachmentsEl.innerHTML = attachedFiles.map((f, i) => `
            <span class="badge badge-light-info fs-8 py-2 px-3 d-inline-flex align-items-center gap-2">
                <i class="ki-duotone ki-file fs-6"><span class="path1"></span><span class="path2"></span></i>
                ${escapeHtml(f.name)}
                <span class="text-muted">${Math.round(f.size / 1024)} KB</span>
                <i class="ki-duotone ki-cross fs-6" style="cursor:pointer;" data-remove-file="${i}">
                    <span class="path1"></span><span class="path2"></span>
                </i>
            </span>
        `).join('');
        attachmentsEl.querySelectorAll('[data-remove-file]').forEach(el => {
            el.addEventListener('click', () => {
                attachedFiles.splice(parseInt(el.dataset.removeFile), 1);
                renderAttachments();
            });
        });
    }

    function showError(msg) {
        if (!errorBox) return;
        errorBox.textContent = msg;
        errorBox.classList.remove('d-none');
    }
    function clearError() { errorBox?.classList.add('d-none'); }

    function setBusy(busy) {
        if (!sendBtn) return;
        sendBtn.disabled = busy;
        spinner.classList.toggle('d-none', !busy);
        sendLabel.textContent = busy ? 'Sending...' : (sendBtn.dataset.idleLabel || 'Send application');
    }

    // Send
    sendBtn?.addEventListener('click', async function () {
        clearError();
        const to = toInput.value.trim();
        if (!to) return showError('No employer email set.');
        if (!nameInput.value.trim()) return showError('Enter your name.');
        if (!emailInput.value.trim() || !/^\S+@\S+\.\S+$/.test(emailInput.value)) {
            return showError('Enter a valid email.');
        }
        if (!subjectIn.value.trim()) return showError('Enter a subject.');
        if (!bodyIn.value.trim()) return showError('Write a message.');
        if (!attachedFiles.length) return showError('Attach at least one file (CV / cover letter).');

        const totalSize = attachedFiles.reduce((s, f) => s + f.size, 0);
        if (totalSize > 20 * 1024 * 1024) return showError('Attachments exceed 20 MB in total.');

        setBusy(true);
        try {
            const fd = new FormData();
            fd.append('to', to);
            fd.append('subject', subjectIn.value.trim());
            fd.append('body', bodyIn.value);
            fd.append('job_title', jobTitleIn.value);
            fd.append('company_name', companyIn.value);
            fd.append('country_code', '{{ country_code() }}');
            attachedFiles.forEach((f, i) => fd.append(`files[${i}]`, f));

            const res = await fetch('{{ route("application.send") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await res.json();

            if (data.success) {
                composeModal.hide();
                if (typeof window.showToast === 'function') {
                    window.showToast('success', data.message || 'Application sent.', 'Sent');
                }
                if (typeof window.jpMarkPageAsApplied === 'function') {
                    window.jpMarkPageAsApplied();
                }
            } else if (data.requires_login) {
                composeModal.hide();
                window.showLoginGate(
                    () => { fillComposeModal(document.querySelector('.jp-compose-btn')); composeModal.show(); },
                    { type: 'compose' }
                );
            } else {
                showError(data.message || 'Could not send application.');
            }
        } catch (e) {
            showError('Network error. Please try again.');
        } finally {
            setBusy(false);
        }
    });

    // Reset state on close
    composeEl.addEventListener('hidden.bs.modal', () => {
        attachedFiles = [];
        renderAttachments();
        clearError();
        setBusy(false);
    });
})();
</script>
@endpush