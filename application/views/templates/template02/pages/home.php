<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?><?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>Online Business Tools<?php $this->stop(); ?>


<?php $macros['invoice_mock'] = function ($extra_class = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request, $ui) { ?><div class="ps-mock ps-mock-invoice <?= e($extra_class) ?>" aria-hidden="true">
  <div class="ps-mock-head"><?php $ui['tool_icon'](psofts_tool('invoice')); ?> Invoice #1042</div>
  <div class="inv">
    <div class="inv-row"><span>Website design</span><span>₹18,000</span></div>
    <div class="inv-row"><span>Hosting (1 year)</span><span>₹4,500</span></div>
    <div class="inv-row"><span>GST 18%</span><span>₹4,050</span></div>
    <div class="inv-total"><span>Total</span><span>₹26,550</span></div>
    <span class="inv-paid">Ready to print</span>
  </div>
</div><?php }; ?>


<?php $macros['id_mock'] = function ($extra_class = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request, $ui) { ?><div class="ps-mock ps-mock-id <?= e($extra_class) ?>" aria-hidden="true">
  <div class="idc-top"><div class="idc-photo"><i class="fas fa-user"></i></div></div>
  <div class="idc-body">
    <div class="idc-name">Priya Sharma</div>
    <div class="idc-role">Student · Class 10-B · ID 2026-118</div>
    <div class="idc-bar"></div>
  </div>
</div><?php }; ?>


<?php $macros['qr_mock'] = function ($extra_class = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request, $ui) { ?><div class="ps-mock ps-mock-qr <?= e($extra_class) ?>" aria-hidden="true">
  <div class="ps-mock-head"><?php $ui['tool_icon'](psofts_tool('qrcode')); ?> QR Code</div>
  <?php $this->insert('includes/qr_mock', get_defined_vars()); ?>

  <div class="qr-cap">yourshop.in/menu</div>
</div><?php }; ?>


<?php $this->start('content'); ?>

<!-- ============ HERO ============ -->
<section class="ps-hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="ps-chip"><span class="dot"></span><?= e(jlen(($psofts_tools ?? null))) ?> tools · one login</span>
        <h1>Everyday business tools, <span class="ps-grad-text">done in minutes</span></h1>
        <p class="ps-lead-text">Make ID cards, send invoices, create QR codes and keep your notes and tasks in one place. Everything runs in your browser, with one free account.</p>
        <div class="ps-hero-ctas">
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary ps-btn-lg">Create free account <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
          <a href="#tools" class="ps-btn ps-btn-ghost ps-btn-lg">Explore the tools</a>
        </div>
        <div class="ps-hero-proof">
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>No credit card</span>
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>Nothing to install</span>
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>Your data stays in your browser</span>
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-block">
        <div class="ps-collage">
          <?php $macros['invoice_mock'](); ?>

          <?php $macros['id_mock'](); ?>

          <?php $macros['qr_mock'](); ?>

          <div class="ps-float-chip c1"><i class="fas fa-circle-check" aria-hidden="true"></i> ID card ready to print</div>
          <div class="ps-float-chip c2"><i class="fas fa-bolt" aria-hidden="true" style="color:#f59e0b"></i> Done in seconds</div>
        </div>
      </div>
    </div>

    <div class="ps-stats mt-5">
      <div class="ps-stat"><strong><?= e(jlen(($psofts_tools ?? null))) ?></strong><span>Tools in one account</span></div>
      <div class="ps-stat"><strong><?= e(jlen(jlist(jselectattr(($psofts_tools ?? null), 'free')))) ?></strong><span>Tools free forever</span></div>
      <div class="ps-stat"><strong>0</strong><span>Apps to install</span></div>
      <div class="ps-stat"><strong>1</strong><span>Login for everything</span></div>
    </div>
  </div>
</section>

<!-- ============ TOOLS ============ -->
<section class="ps-section" id="tools" aria-labelledby="toolsTitle">
  <div class="container">
    <?php $ui['section_head']('The toolkit', 'Pick a tool and get it done', 'Every tool opens in your browser. Start with the free ones, unlock the rest with one Pro plan.', 'toolsTitle'); ?>

    <div class="ps-filter" role="group" aria-label="Filter tools by category">
      <button type="button" class="active" data-filter="all">All tools</button>
      <?php foreach (jlist(($psofts_categories ?? null)) as [$key, $label]): ?><button type="button" data-filter="<?= e($key) ?>"><?= e($label) ?></button><?php endforeach; ?>

    </div>
    <div class="row g-3 g-lg-4" id="toolGrid">
      <?php foreach (jlist(($psofts_tools ?? null)) as $t): ?>

      <div class="col-sm-6 col-lg-4" data-category="<?= e(jget($t, 'category')) ?>"><?php $ui['tool_card']($t); ?></div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ============ FEATURE ROWS ============ -->
<section class="ps-section ps-soft" aria-labelledby="featuresTitle">
  <div class="container">
    <?php $ui['section_head']('Built for real work', 'The jobs you do every week, made quick', '', 'featuresTitle'); ?>


    <div class="row align-items-center g-5 ps-feature-row">
      <div class="col-lg-6 order-lg-2">
        <div class="ps-visual"><?php $macros['id_mock'](); ?></div>
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="ps-eyebrow"><i class="fas fa-id-card" aria-hidden="true"></i> ID Card Maker</div>
        <h3>Print ID cards for your whole team or school</h3>
        <p class="ps-lead-text">Add a photo, name and details, pick a layout and see the card update as you type.</p>
        <ul class="ps-checks">
          <li><i class="fas fa-check" aria-hidden="true"></i>Live preview while you edit</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>Staff, student and event cards</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>Download a print-ready card</li>
        </ul>
        <a href="<?= BASE_PATH ?>/idcard" class="ps-btn ps-btn-dark">Make an ID card <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>

    <div class="row align-items-center g-5 ps-feature-row">
      <div class="col-lg-6">
        <div class="ps-visual"><?php $macros['invoice_mock'](); ?></div>
      </div>
      <div class="col-lg-6">
        <div class="ps-eyebrow"><i class="fas fa-file-invoice" aria-hidden="true"></i> Invoice Generator</div>
        <h3>Send a clean, professional invoice in two minutes</h3>
        <p class="ps-lead-text">Add your items, taxes and discounts. The totals work themselves out and the invoice is ready to print or save as PDF.</p>
        <ul class="ps-checks">
          <li><i class="fas fa-check" aria-hidden="true"></i>Items, taxes and discounts calculated for you</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>Instant preview of the final invoice</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>Print or save as PDF</li>
        </ul>
        <a href="<?= BASE_PATH ?>/invoice" class="ps-btn ps-btn-dark">Create an invoice <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>

    <div class="row align-items-center g-5 ps-feature-row">
      <div class="col-lg-6 order-lg-2">
        <div class="ps-visual"><?php $macros['qr_mock'](); ?></div>
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="ps-eyebrow"><i class="fas fa-qrcode" aria-hidden="true"></i> QR Code Generator</div>
        <h3>QR codes for menus, payments, posters and links</h3>
        <p class="ps-lead-text">Paste a link or some text, choose the size and colours and download a sharp QR code image.</p>
        <ul class="ps-checks">
          <li><i class="fas fa-check" aria-hidden="true"></i>Links, text and contact details</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>Your own colours and size</li>
          <li><i class="fas fa-check" aria-hidden="true"></i>High-quality image download</li>
        </ul>
        <a href="<?= BASE_PATH ?>/qrcode" class="ps-btn ps-btn-dark">Create a QR code <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="ps-section" aria-labelledby="howTitle">
  <div class="container">
    <?php $ui['section_head']('How it works', 'Up and running in three steps', '', 'howTitle'); ?>

    <div class="row g-4">
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">1</div><h3>Create your free account</h3><p>Sign up in seconds with your email. One login unlocks every tool on the site.</p></div></div>
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">2</div><h3>Open the tool you need</h3><p>Pick from the toolkit. Every tool opens straight in your browser, on desktop or mobile.</p></div></div>
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">3</div><h3>Print, download or share</h3><p>Export your ID card, invoice, QR code or chart the moment it's ready.</p></div></div>
    </div>
  </div>
</section>

<!-- ============ WHO IT'S FOR ============ -->
<section class="ps-section ps-soft" aria-labelledby="audienceTitle">
  <div class="container">
    <?php $ui['section_head']('Who it\'s for', 'Made for the everyday work of small teams', '', 'audienceTitle'); ?>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-store" aria-hidden="true"></i></div>
          <h3>Shops &amp; small businesses</h3>
          <p>Send invoices, print QR codes for payments and menus, and keep your tasks and notes in one place.</p>
          <div class="ps-links"><a href="<?= BASE_PATH ?>/invoice">Invoices</a><a href="<?= BASE_PATH ?>/qrcode">QR codes</a></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-school" aria-hidden="true"></i></div>
          <h3>Schools, coaching &amp; trainers</h3>
          <p>Take daily attendance, make student ID cards, run quick online tests with auto-grading, and keep class notes organised.</p>
          <div class="ps-links"><a href="<?= BASE_PATH ?>/attendance">Attendance</a><a href="<?= BASE_PATH ?>/question-bank">Question bank</a><a href="<?= BASE_PATH ?>/idcard">ID cards</a><a href="<?= BASE_PATH ?>/online-test-panel">Online tests</a></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-laptop" aria-hidden="true"></i></div>
          <h3>Freelancers &amp; offices</h3>
          <p>Plan work on a task board, keep organised notes, and turn spreadsheet data into charts.</p>
          <div class="ps-links"><a href="<?= BASE_PATH ?>/taskmaster">Task board</a><a href="<?= BASE_PATH ?>/calendar">Calendar</a><a href="<?= BASE_PATH ?>/bizmetrics">Charts</a></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PRICING TEASER ============ -->
<section class="ps-section" aria-labelledby="pricingTitle">
  <div class="container">
    <?php $ui['section_head']('Pricing', 'Start free. Upgrade when you need more.', '', 'pricingTitle'); ?>

    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="ps-plan">
          <div class="ps-plan-name">Free</div>
          <div class="ps-plan-tag">Get a feel for the toolkit</div>
          <div class="ps-plan-price">₹0 <small>/ forever</small></div>
          <ul class="ps-checks">
            <?php foreach (jlist(array_values(array_filter(jlist(($psofts_tools ?? null)), fn($t) => jget($t, 'free')))) as $t): ?><li><i class="fas fa-check" aria-hidden="true"></i><?= e(jget($t, 'name')) ?></li><?php endforeach; ?>

            <li><i class="fas fa-check" aria-hidden="true"></i>No credit card required</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-ghost">Create free account</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-5">
        <div class="ps-plan featured">
          <span class="ps-plan-badge">Most popular</span>
          <div class="ps-plan-name">Pro</div>
          <div class="ps-plan-tag">Every tool, unlocked</div>
          <div class="ps-plan-price"><?= e(str_replace('/mo', '', (string) jget(($psofts_pro ?? null), 'price'))) ?> <small>/ month</small></div>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Everything in Free</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Prepaid, never renews by itself</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>ID cards, invoices and QR codes</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Task board, eBooks and online tests</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Charts and code playground</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Priority support</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup?next=/" class="ps-btn ps-btn-primary" data-buy="pro" data-period="month">Get Pro</a>
        </div>
      </div>
    </div>
    <p class="ps-note">Need seats for a team? <a href="<?= BASE_PATH ?>/pricing">See all plans</a> or <a href="<?= BASE_PATH ?>/contact-us" data-demo-popup>talk to us</a>.</p>
  </div>
</section>

<?php if ((($seo ?? null) && jget(($seo ?? null), 'faq'))): ?>

<!-- ============ FAQ (same questions feed the FAQPage structured data) ============ -->
<section class="ps-section ps-soft" aria-labelledby="faqTitle">
  <div class="container">
    <?php $ui['section_head']('FAQ', 'Questions people ask', '', 'faqTitle'); ?>

    <div class="ps-faq">
      <?php $__l2 = jlist(jget(($seo ?? null), 'faq')); foreach ($__l2 as $__i2 => [$q, $a]): $loop = $this->loop($__i2, $__l2); ?>

      <details <?php if (jget($loop, 'first')): ?>open<?php endif; ?>><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
      <?php endforeach; ?>

    </div>
  </div>
</section>
<?php endif; ?>

<?php $this->stop(); ?>


<?php $this->start('scripts'); ?>

<script src="<?= e($this->asset('js/billing.js', true)) ?>"></script>
<script>
  // Category filter for the tool grid (every card is server-rendered, so it works without JS too).
  (function () {
    var buttons = document.querySelectorAll('.ps-filter [data-filter]');
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var f = btn.getAttribute('data-filter');
        buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
        document.querySelectorAll('#toolGrid > [data-category]').forEach(function (col) {
          col.hidden = f !== 'all' && col.getAttribute('data-category') !== f;
        });
      });
    });
  })();
</script>
<?php $this->stop(); ?>


<?php return $macros; ?>
