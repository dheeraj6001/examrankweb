<?php defined('APP_ROOT') || exit; ?>
<footer class="ps-footer">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-4">
        <a href="<?= BASE_PATH ?>/" class="ps-brand" aria-label="psofts home">
          <span class="ps-brand-badge">P</span>
          <span class="ps-brand-text">psofts</span>
        </a>
        <p class="ps-footer-about">Online business tools in one account: ID cards, invoices, QR codes, notes, task boards and more, all running right in your browser.</p>
        <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary ps-btn-sm">Create free account</a>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h2>Business</h2>
        <ul>
          <?php foreach (jlist(array_values(array_filter(jlist(($psofts_tools ?? null)), fn($t) => (jget($t, 'category') == 'business')))) as $t): ?><li><a href="<?= e($this->url(jget($t, 'url'))) ?>"><?= e(jget($t, 'name')) ?></a></li><?php endforeach; ?>

        </ul>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h2>More tools</h2>
        <ul>
          <?php foreach (jlist(array_values(array_filter(jlist(($psofts_tools ?? null)), fn($t) => (jget($t, 'category') != 'business')))) as $t): ?><li><a href="<?= e($this->url(jget($t, 'url'))) ?>"><?= e(jget($t, 'name')) ?></a></li><?php endforeach; ?>

        </ul>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h2>Company</h2>
        <ul>
          <li><a href="<?= BASE_PATH ?>/about">About</a></li>
          <li><a href="<?= BASE_PATH ?>/pricing">Pricing</a></li>
          <li><a href="<?= BASE_PATH ?>/blog">Blog</a></li>
          <li><a href="<?= BASE_PATH ?>/contact-us">Contact</a></li>
          <li><a href="<?= BASE_PATH ?>/products">All tools</a></li>
          <li><a href="https://examrankers.com" rel="noopener">ExamRankers – online exams</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h2>Get in touch</h2>
        <ul>
          <li><a href="mailto:<?= e(jget(jget(($brands ?? null), 'psofts'), 'email')) ?>"><i class="fas fa-envelope me-2" aria-hidden="true"></i><?= e(jget(jget(($brands ?? null), 'psofts'), 'email')) ?></a></li>
          <li><a href="https://wa.me/<?= e(jget(jget(($brands ?? null), 'psofts'), 'whatsapp')) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i>WhatsApp us</a></li>
          <li><a href="tel:<?= e(str_replace('-', '', (string) jget(jget(($brands ?? null), 'psofts'), 'telephone'))) ?>"><i class="fas fa-phone me-2" aria-hidden="true"></i><?= e(str_replace('-', ' ', (string) jget(jget(($brands ?? null), 'psofts'), 'telephone'))) ?></a></li>
        </ul>
      </div>
    </div>

    <div class="ps-footer-bottom">
      <span>&copy; <span id="footerYear">2026</span> psofts. All rights reserved.</span>
      <span>Made in India <span aria-hidden="true">🇮🇳</span></span>
    </div>
  </div>
</footer>
<script>document.getElementById('footerYear').textContent = new Date().getFullYear();</script>
