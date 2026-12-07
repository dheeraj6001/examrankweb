<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?>
<?php $macros['wa_link'] = function ($wa, $page, $extra = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><?php $where = (($page == 'psofts') ? '' : ((' (I was on your ' . $page) . ' page.)')); ?>https://wa.me/<?= e($wa) ?>?text=<?= e(rawurlencode((string) ((('Hi psofts, I have a question.' . $where) . $extra)))) ?><?php }; ?>


<?php $macros['topbar'] = function () use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><div class="ps-topbar" role="region" aria-label="Announcement">
  <div class="container d-flex align-items-center justify-content-center gap-2">
    <span class="ps-topbar-dot" aria-hidden="true"></span>
    <span><strong>One account for every tool</strong><span class="d-none d-sm-inline"> — sign up free, no credit card needed.</span></span>
    <a href="<?= BASE_PATH ?>/signup" class="ps-topbar-link">Create free account <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
  </div>
</div><?php }; ?>


<?php $macros['enquiry_form'] = function ($prefix, $page, $wa) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><form class="lead-form" novalidate data-kind="enquiry" data-page-name="<?= e($page) ?>">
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
      <label class="form-label" for="<?= e($prefix) ?>Org">Business / organisation</label>
      <input type="text" class="form-control" id="<?= e($prefix) ?>Org" name="institute" autocomplete="organization" required minlength="2" maxlength="120" placeholder="e.g. Sharma Traders">
    </div>
    <div class="col-12">
      <label class="form-label" for="<?= e($prefix) ?>Need">What do you need?</label>
      <select class="form-select" id="<?= e($prefix) ?>Need" name="exam_type" required>
        <option value="" selected disabled>Choose one</option>
        <option value="tools">Online tools / Pro plan</option>
        <option value="idcards">ID cards</option>
        <option value="invoicing">Invoicing &amp; billing</option>
        <option value="exams">Online tests &amp; exams</option>
        <option value="custom">Custom software for my business</option>
        <option value="other">Something else</option>
      </select>
    </div>
    
    <div class="lead-hp" aria-hidden="true">
      <label for="<?= e($prefix) ?>Website">Website</label>
      <input type="text" id="<?= e($prefix) ?>Website" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="col-12 mt-3">
      <button type="submit" class="btn btn-lg w-100 lead-submit">
        <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span><span class="lead-submit-label">Request a call back</span>
      </button>
      <div class="lead-error text-danger small mt-2" role="alert" hidden></div>
      <p class="lead-note small mb-0 mt-2"><i class="fas fa-lock me-1" aria-hidden="true"></i>No spam. We only use your number to reply to you.</p>
    </div>
  </div>
  <div class="lead-success" role="status" hidden>
    <i class="fas fa-circle-check" aria-hidden="true"></i>
    <h3 class="h5 fw-bold mt-2 mb-1">Thanks<span class="lead-success-name"></span>! We've got your message.</h3>
    <p class="small mb-3">Our team will call you back soon. Meanwhile, you can create your free account.</p>
    <div class="d-flex flex-wrap gap-2 justify-content-center">
      <a class="btn btn-success" href="<?php $macros['wa_link']($wa, $page, ' I just sent an enquiry on the website.'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1" aria-hidden="true"></i>Chat on WhatsApp</a>
      <a class="btn btn-outline-secondary" href="<?= BASE_PATH ?>/signup">Create free account</a>
    </div>
  </div>
</form><?php }; ?>


<?php $macros['section'] = function ($page, $wa) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><section class="ps-lead py-5" id="talk-to-us" aria-labelledby="psLeadTitle">
  <div class="container">
    <div class="ps-lead-card">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
          <span class="ps-lead-kicker">Talk to us</span>
          <h2 id="psLeadTitle" class="ps-lead-title">Need a hand, a Pro plan for your team, or a custom tool?</h2>
          <p class="ps-lead-sub">Tell us what you're working on and we'll call you back. Or skip the wait and start with a free account right now.</p>
          <ul class="ps-lead-points list-unstyled">
            <li><i class="fas fa-circle-check" aria-hidden="true"></i>Free account, no credit card</li>
            <li><i class="fas fa-circle-check" aria-hidden="true"></i>Runs in your browser, nothing to install</li>
            <li><i class="fas fa-circle-check" aria-hidden="true"></i>One login for every tool</li>
          </ul>
          <div class="d-flex flex-wrap align-items-center gap-3 mt-2">
            <a href="<?= BASE_PATH ?>/signup" class="ps-lead-cta">Create free account</a>
            <a class="ps-lead-wa" href="<?php $macros['wa_link']($wa, $page); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp" aria-hidden="true"></i> Chat on WhatsApp</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="ps-lead-form-card"><?php $macros['enquiry_form']('psLeadInline', $page, $wa); ?></div>
        </div>
      </div>
    </div>
  </div>
</section><?php }; ?>


<?php $macros['popup'] = function ($page, $wa) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><div class="modal fade ps-lead-modal" id="demoModal" tabindex="-1" aria-labelledby="psLeadModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <span class="ps-lead-kicker">Talk to us</span>
          <h2 class="h4 fw-bold mb-0 mt-1" id="psLeadModalTitle">How can we help?</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-2">
        <p class="small text-muted mb-3">Leave your number and we'll call you back.</p>
        <?php $macros['enquiry_form']('psLeadModal', $page, $wa); ?>

      </div>
    </div>
  </div>
</div>

<a class="wa-float" href="<?php $macros['wa_link']($wa, $page); ?>" target="_blank" rel="noopener" aria-label="Chat with psofts on WhatsApp">
  <i class="fab fa-whatsapp" aria-hidden="true"></i><span class="wa-float-label">Chat with us</span>
</a>

<nav class="ps-mobile-bar" aria-label="Quick actions">
  <a href="<?php $macros['wa_link']($wa, $page); ?>" target="_blank" rel="noopener" class="ps-mobile-wa"><i class="fab fa-whatsapp" aria-hidden="true"></i>WhatsApp</a>
  <a href="<?= BASE_PATH ?>/signup" class="ps-mobile-signup"><i class="fas fa-rocket" aria-hidden="true"></i>Sign up free</a>
</nav><?php }; ?>


<?php return $macros; ?>
