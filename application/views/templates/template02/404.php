<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Page Not Found<?php $this->stop(); ?>

<?php $this->start('meta'); ?><meta name="robots" content="noindex, follow"><?php $this->stop(); ?>

<?php $this->start('content'); ?>

<section class="py-5">
  <div class="container py-5 text-center" style="max-width:640px;">
    <p class="fw-bold mb-2" style="font-size:4rem;line-height:1;background:var(--ps-grad);-webkit-background-clip:text;background-clip:text;color:transparent;">404</p>
    <h1 class="h2 fw-bold mb-3">We couldn't find that page</h1>
    <p class="text-muted mb-4">The page may have moved or the link may be mistyped. Try one of these instead:</p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
      <a href="<?= BASE_PATH ?>/" class="ps-btn ps-btn-primary">Home</a>
      <a href="<?= BASE_PATH ?>/products" class="ps-btn ps-btn-ghost">All tools</a>
      <a href="<?= BASE_PATH ?>/idcard" class="ps-btn ps-btn-ghost">ID Card Maker</a>
      <a href="<?= BASE_PATH ?>/invoice" class="ps-btn ps-btn-ghost">Invoice Generator</a>
    </div>
  </div>
</section>
<?php $this->stop(); ?>

<?php $this->start('lead_section'); ?><?php $this->stop(); ?>

