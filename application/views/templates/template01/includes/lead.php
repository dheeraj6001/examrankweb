<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?><?php /* "Book a free demo" lead capture, imported by base.html:
     section(page, wa)  inline form above the footer (pages can drop it via {% block lead_section %})
     popup(page, wa)    the same form in #demoModal (opened by every demo/contact button),
                        the floating WhatsApp button and the mobile action bar
     topbar()           announcement strip above the navbar
   `page` is the page name used in the WhatsApp text and the lead; `wa` the WhatsApp
   number. Forms post to /auth/demo-request (static/js/lead-capture.js). */ ?>
<?php $macros['wa_link'] = $wa_link = function ($wa, $page, $extra = '') { $where = (($page == 'ExamRankers') ? '' : (' (I was on your ' . $page . ' page.)')); ?>https://wa.me/<?= e($wa) ?>?text=<?= e(rawurlencode(('Hi ExamRankers, I\'d like a free demo.' . $where . $extra))) ?><?php }; ?>

<?php $macros['topbar'] = $topbar = function () { ?><div class="er-topbar" role="region" aria-label="Announcement">
  <div class="container d-flex align-items-center justify-content-center gap-2">
    <i class="bi bi-stars" aria-hidden="true"></i>
    <span><strong>Free 30-day trial</strong><span class="d-none d-sm-inline"> · No credit card required</span></span>
    <a href="<?= BASE_PATH ?>/contact" class="er-topbar-link" data-demo-popup>Book a free demo <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
  </div>
</div><?php }; ?>

<?php $macros['demo_form'] = $demo_form = function ($prefix, $page, $wa) use (&$wa_link) { ?><form class="lead-form" novalidate data-page-name="<?= e($page) ?>">
  <div class="row g-2">
    <div class="col-sm-6">
      <label class="form-label" for="<?= e($prefix) ?>Name">Your name</label>
      <input type="text" class="form-control" id="<?= e($prefix) ?>Name" name="name" autocomplete="name" required minlength="2" maxlength="80" placeholder="Full name">
    </div>
    <div class="col-sm-6">
      <label class="form-label" for="<?= e($prefix) ?>Phone">Mobile number</label>
      <div class="input-group">
        <span class="input-group-text">+91</span>
        <input type="tel" class="form-control" id="<?= e($prefix) ?>Phone" name="phone" autocomplete="tel-national" inputmode="tel" required maxlength="16" placeholder="98765 43210">
      </div>
    </div>
    <div class="col-12">
      <label class="form-label" for="<?= e($prefix) ?>Institute">Institute / organisation</label>
      <input type="text" class="form-control" id="<?= e($prefix) ?>Institute" name="institute" autocomplete="organization" required minlength="2" maxlength="120" placeholder="e.g. Sunrise Coaching Centre">
    </div>
    <div class="col-12">
      <label class="form-label" for="<?= e($prefix) ?>Exam">What exams do you run?</label>
      <select class="form-select" id="<?= e($prefix) ?>Exam" name="exam_type" required>
        <option value="" selected disabled>Choose one</option>
        <option value="coaching">Coaching / test series</option>
        <option value="school">School exams</option>
        <option value="college">College / university</option>
        <option value="recruitment">Recruitment / hiring</option>
        <option value="corporate">Corporate training</option>
        <option value="government">Government / public exams</option>
        <option value="other">Other</option>
      </select>
    </div>
    <?php /* honeypot: hidden from people, bots fill it in */ ?>
    <div class="lead-hp" aria-hidden="true">
      <label for="<?= e($prefix) ?>Website">Website</label>
      <input type="text" id="<?= e($prefix) ?>Website" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="col-12 mt-3">
      <button type="submit" class="btn btn-primary btn-lg w-100 lead-submit">
        <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span><span class="lead-submit-label">Book my free demo</span>
      </button>
      <div class="lead-error text-danger small mt-2" role="alert" hidden></div>
      <p class="lead-note small mb-0 mt-2"><i class="bi bi-lock me-1" aria-hidden="true"></i>No spam. We'll call you within 30 minutes during business hours.</p>
    </div>
  </div>
  <div class="lead-success" role="status" hidden>
    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
    <h3 class="h5 fw-bold mt-2 mb-1">Thanks<span class="lead-success-name"></span>! Your demo request is in.</h3>
    <p class="small mb-3">Our team will call you within 30 minutes during business hours.</p>
    <a class="btn btn-success" href="<?php $wa_link($wa, $page, ' I just booked a demo on the website.'); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Can't wait? Chat on WhatsApp</a>
  </div>
</form><?php }; ?>

<?php $macros['section'] = $section = function ($page, $wa) use (&$demo_form, &$wa_link) { ?><section class="lead-section py-5" id="book-demo" aria-labelledby="leadTitle">
  <div class="container">
    <div class="lead-card">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
          <span class="lead-kicker">Free 30-minute demo</span>
          <h2 id="leadTitle" class="lead-title">See ExamRankers in action with your own exams</h2>
          <p class="lead-sub">Tell us a little about your exams. An expert will show you the platform with your own use case, live, and set up your free 30-day trial.</p>
          <ul class="lead-points list-unstyled">
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i>Live walkthrough tailored to your institute</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i>Free 30-day trial, no credit card</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i>Your first test live within 24 hours</li>
          </ul>
          <a class="lead-wa-link" href="<?php $wa_link($wa, $page); ?>" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> Prefer WhatsApp? Message us directly
          </a>
        </div>
        <div class="col-lg-6">
          <div class="lead-form-card"><?php $demo_form('leadInline', $page, $wa); ?></div>
        </div>
      </div>
    </div>
  </div>
</section><?php }; ?>

<?php $macros['popup'] = $popup = function ($page, $wa) use (&$demo_form, &$er_brand, &$wa_link) { ?><div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content lead-modal">
      <div class="modal-header border-0 pb-0">
        <div>
          <span class="lead-kicker">Free 30-minute demo</span>
          <h2 class="h4 fw-bold mb-0 mt-1" id="demoModalTitle">Book your free demo</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-2">
        <p class="small text-muted mb-3">Takes 20 seconds. We'll call you to fix a time that suits you.</p>
        <?php $demo_form('leadModal', $page, $wa); ?>
      </div>
    </div>
  </div>
</div>

<a class="wa-float" href="<?php $wa_link($wa, $page); ?>" target="_blank" rel="noopener" aria-label="Chat with ExamRankers on WhatsApp">
  <i class="bi bi-whatsapp" aria-hidden="true"></i><span class="wa-float-label">Chat with us</span>
</a>

<nav class="er-mobile-bar" aria-label="Quick actions">
  <a href="tel:<?= e(str_replace('-', '', $er_brand['telephone'])) ?>" class="er-mb-call"><i class="bi bi-telephone-fill" aria-hidden="true"></i>Call</a>
  <a href="<?php $wa_link($wa, $page); ?>" target="_blank" rel="noopener" class="er-mb-wa"><i class="bi bi-whatsapp" aria-hidden="true"></i>WhatsApp</a>
  <a href="<?= BASE_PATH ?>/contact" class="er-mb-demo" data-demo-popup><i class="bi bi-calendar-check" aria-hidden="true"></i>Free demo</a>
</nav><?php }; return $macros; ?>