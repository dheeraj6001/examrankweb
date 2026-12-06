<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>Pricing<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<?php $ui['page_hero']('Simple, transparent pricing', 'Start free. Unlock every paid tool with a Pro pass, or buy only the tools you need. Prepaid in rupees, nothing renews by itself.', crumb: 'Pricing', eyebrow: 'Pricing'); ?>


<section class="ps-section-sm">
  <div class="container">
    <div class="row g-4 justify-content-center align-items-stretch pt-3">
      <div class="col-md-6 col-lg-4">
        <div class="ps-plan">
          <div class="ps-plan-name">Free</div>
          <div class="ps-plan-tag">Get a feel for the toolkit</div>
          <div class="ps-plan-price">₹0 <small>/ forever</small></div>
          <ul class="ps-checks">
            <?php foreach (jlist(array_values(array_filter(jlist(($psofts_tools ?? null)), fn($t) => jget($t, 'free')))) as $t): ?><li><i class="fas fa-check" aria-hidden="true"></i><?= e(jget($t, 'name')) ?></li><?php endforeach; ?>

            <li><i class="fas fa-check" aria-hidden="true"></i>One login for everything</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>No credit card required</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-ghost">Get started free</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="ps-plan featured">
          <span class="ps-plan-badge">Most popular</span>
          <div class="ps-plan-name">Pro</div>
          <div class="ps-plan-tag">Every tool, unlocked</div>
          <div class="ps-plan-price"><?= e(str_replace('/mo', '', (string) jget(($psofts_pro ?? null), 'price'))) ?> <small>/ month</small></div>
          <div class="ps-plan-tag">or <?= e(str_replace('/yr', '', (string) jget(($psofts_pro ?? null), 'price_year'))) ?> for 12 months (2 months free)</div>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Everything in Free</li>
            <?php foreach (jlist(array_values(array_filter(jlist(($psofts_tools ?? null)), fn($t) => !jget($t, 'free')))) as $t): ?><li><i class="fas fa-check" aria-hidden="true"></i><?= e(jget($t, 'name')) ?></li><?php endforeach; ?>

            <li><i class="fas fa-check" aria-hidden="true"></i>Priority support</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup?next=/pricing" class="ps-btn ps-btn-primary" data-buy="pro" data-period="month">Get Pro for 1 month</a>
          <a href="<?= BASE_PATH ?>/signup?next=/pricing" class="ps-btn ps-btn-ghost mt-2" data-buy="pro" data-period="year">Get Pro for 12 months</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="ps-plan">
          <div class="ps-plan-name">Business</div>
          <div class="ps-plan-tag">For teams that need more</div>
          <div class="ps-plan-price custom">Let's talk</div>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Everything in Pro</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Multiple team seats</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Priority onboarding</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Custom integrations</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Dedicated support</li>
          </ul>
          <a href="<?= BASE_PATH ?>/contact-us" class="ps-btn ps-btn-dark" data-demo-popup>Contact sales</a>
        </div>
      </div>
    </div>
    <p class="ps-note">Only need one or two tools? Each paid tool can also be unlocked on its own: open the tool and choose a pass. Prices are below. Payments are handled securely by Razorpay (UPI, cards, net banking and wallets).</p>
  </div>
</section>

<section class="ps-section-sm" aria-labelledby="perToolTitle">
  <div class="container">
    <?php $ui['section_head']('', 'Price per tool', 'Monthly price of a single-tool pass. A 12-month pass costs 10 months.', 'perToolTitle'); ?>

    <div class="table-responsive" style="max-width:820px;margin:0 auto;">
      <table class="table align-middle mb-0" style="border-color:var(--ps-line)">
        <thead><tr><th scope="col">Tool</th><th scope="col" class="d-none d-md-table-cell">What it does</th><th scope="col" class="text-end">Price</th></tr></thead>
        <tbody>
          <?php foreach (jlist(($psofts_tools ?? null)) as $t): ?>

          <tr>
            <td><a href="<?= e($this->url(jget($t, 'url'))) ?>" class="d-flex align-items-center gap-2 text-decoration-none fw-semibold" style="color:var(--ps-ink)"><?php $ui['tool_icon']($t); ?><?= e(jget($t, 'name')) ?></a></td>
            <td class="d-none d-md-table-cell text-muted small"><?= e(jget($t, 'tagline')) ?></td>
            <td class="text-end"><?php $ui['price_badge']($t); ?></td>
          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="ps-section ps-soft" aria-labelledby="pricingFaqTitle">
  <div class="container">
    <?php $ui['section_head']('FAQ', 'Pricing questions', '', 'pricingFaqTitle'); ?>

    <div class="ps-faq">
      <details open><summary>Will I be charged again automatically?</summary><p>No. A pass is paid once for 1 month or 12 months and simply ends. Renew whenever you like; if you buy again while a pass is still running, the new time is added on top.</p></details>
      <details><summary>How can I pay?</summary><p>In Indian rupees through Razorpay, with UPI, debit or credit cards, net banking or wallets. Your tool unlocks as soon as the payment goes through.</p></details>
      <details><summary>What happens to my data when a pass ends?</summary><p>Nothing is deleted. Your notes, boards and files stay put. You just lose access to the paid tools until you buy another pass, and the always-free tools keep working.</p></details>
      <details><summary>Can I pay for individual tools instead of Pro?</summary><p>Yes. Each paid tool can be unlocked on its own if you don't need the full toolkit: open the tool and pick a pass. Prices are in the table above.</p></details>
      <details><summary>Do you offer discounts for teams?</summary><p>Yes. The Business plan covers multiple seats with volume pricing. <a href="<?= BASE_PATH ?>/contact-us" data-demo-popup>Contact us</a> and we'll put together a quote.</p></details>
    </div>
  </div>
</section>
<?php $this->stop(); ?>


<?php $this->start('scripts'); ?>

<script src="<?= e($this->asset('js/billing.js', true)) ?>"></script>
<?php $this->stop(); ?>

