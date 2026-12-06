<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>Contact Us<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<?php $ui['page_hero']('Get in touch', 'Questions, feedback, a team plan or a custom tool? Send us a message, or reach us directly on WhatsApp.', crumb: 'Contact', eyebrow: 'Contact'); ?>


<section class="ps-section-sm">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-4">
        <a class="ps-contact-card" href="https://wa.me/<?= e(jget(jget(($brands ?? null), 'psofts'), 'whatsapp')) ?>" target="_blank" rel="noopener">
          <span class="ps-card-icon mb-0" style="background:#dcfce7;color:#15803d"><i class="fab fa-whatsapp" aria-hidden="true"></i></span>
          <div><h2>WhatsApp</h2><p>Chat with us directly, usually the fastest way.</p></div>
        </a>
        <a class="ps-contact-card" href="mailto:<?= e(jget(jget(($brands ?? null), 'psofts'), 'email')) ?>">
          <span class="ps-card-icon mb-0"><i class="fas fa-envelope" aria-hidden="true"></i></span>
          <div><h2>Email</h2><p><?= e(jget(jget(($brands ?? null), 'psofts'), 'email')) ?></p></div>
        </a>
        <a class="ps-contact-card" href="tel:<?= e(str_replace('-', '', (string) jget(jget(($brands ?? null), 'psofts'), 'telephone'))) ?>">
          <span class="ps-card-icon mb-0"><i class="fas fa-phone" aria-hidden="true"></i></span>
          <div><h2>Call</h2><p><?= e(str_replace('-', ' ', (string) jget(jget(($brands ?? null), 'psofts'), 'telephone'))) ?></p></div>
        </a>
        <div class="ps-contact-card">
          <span class="ps-card-icon mb-0"><i class="fas fa-clock" aria-hidden="true"></i></span>
          <div><h2>Working hours</h2><p>Mon&ndash;Sat: 9 AM &ndash; 7 PM IST</p></div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="ps-form-card">
          <h2 class="h3 fw-bold mb-1">Send us a message</h2>
          <p class="text-muted mb-4">Fill in the form and we'll get back to you as soon as we can.</p>

          <div id="form-success" class="alert alert-success d-flex align-items-center gap-2" style="display:none !important;" role="status">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <span>Thank you! Your message has been sent. We'll get back to you soon.</span>
          </div>
          <div id="form-error" class="alert alert-danger d-flex align-items-center gap-2" style="display:none !important;" role="alert">
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
            <span id="form-error-msg">Something went wrong. Please try again.</span>
          </div>

          <form id="contact-form" novalidate>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" required autocomplete="name" placeholder="Your name">
              </div>
              <div class="col-sm-6">
                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control" required autocomplete="email" placeholder="you@example.com">
              </div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label" for="mobile">Mobile <span class="text-danger">*</span></label>
                <input type="tel" name="mobile" id="mobile" class="form-control" required autocomplete="tel" placeholder="+91 98765 43210">
              </div>
              <div class="col-sm-6">
                <label class="form-label" for="subject">Subject</label>
                <input type="text" name="subject" id="subject" class="form-control" placeholder="What's this about?">
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label" for="message">Message <span class="text-danger">*</span></label>
              <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Tell us how we can help..."></textarea>
            </div>
            <button type="submit" id="submit-btn" class="ps-btn ps-btn-primary ps-btn-lg">
              <span id="btn-text"><i class="fas fa-paper-plane me-2" aria-hidden="true"></i>Send message</span>
              <span id="btn-loading" style="display:none;"><span class="spinner-border spinner-border-sm me-2" role="status"></span>Sending&hellip;</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
    let isSubmittingContact = false;

    document.getElementById('contact-form').addEventListener('submit', async function (e) {
        e.preventDefault();
        if (isSubmittingContact) return;
        isSubmittingContact = true;
        const form = this;

        const successEl = document.getElementById('form-success');
        const errorEl = document.getElementById('form-error');
        const errorMsg = document.getElementById('form-error-msg');
        const btnText = document.getElementById('btn-text');
        const btnLoading = document.getElementById('btn-loading');
        const submitBtn = document.getElementById('submit-btn');

        successEl.style.setProperty('display', 'none', 'important');
        errorEl.style.setProperty('display', 'none', 'important');

        const required = ['name', 'email', 'mobile', 'message'];
        for (const id of required) {
            const el = document.getElementById(id);
            if (!el.value.trim()) {
                el.focus();
                el.classList.add('is-invalid');
                isSubmittingContact = false;
                return;
            }
            el.classList.remove('is-invalid');
        }

        btnText.style.display = 'none';
        btnLoading.style.display = '';
        submitBtn.disabled = true;

        const formData = {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            mobile: document.getElementById('mobile').value.trim(),
            subject: document.getElementById('subject').value.trim() || 'Contact form enquiry',
            message: document.getElementById('message').value.trim(),
        };

        try {
            const response = await fetch('/auth/enquiry', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData),
            });

            if (response.ok) {
                successEl.style.removeProperty('display');
                form.reset();
                successEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                const result = await response.json().catch(() => ({}));
                errorMsg.textContent = result.message || 'Submission failed. Please try again.';
                errorEl.style.removeProperty('display');
                errorEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        } catch (error) {
            errorMsg.textContent = 'Network error: ' + error.message;
            errorEl.style.removeProperty('display');
            errorEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } finally {
            btnText.style.display = '';
            btnLoading.style.display = 'none';
            submitBtn.disabled = false;
            isSubmittingContact = false;
        }
    });
</script>
<?php $this->stop(); ?>


<?php $this->start('lead_section'); ?><?php $this->stop(); ?>

