<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $this->start('title'); ?>Page Not Found<?php $this->stop(); ?>
<?php $this->start('meta'); ?><meta name="robots" content="noindex, follow"><?php $this->stop(); ?>
<?php $this->start('content'); ?>
<main>
  <section class="py-5">
    <div class="container py-5 text-center" style="max-width:640px;">
      <p class="text-primary fw-bold mb-2" style="font-size:3.5rem;line-height:1;">404</p>
      <h1 class="h2 fw-bold mb-3">We couldn't find that page</h1>
      <p class="text-muted mb-4">The page may have moved or the link may be mistyped. These are good places to continue:</p>
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <a href="<?= BASE_PATH ?>/" class="btn btn-primary">Home</a>
        <a href="<?= BASE_PATH ?>/online-exam-software" class="btn btn-outline-primary">Online Exam Software</a>
        <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-primary">Pricing</a>
        <a href="<?= BASE_PATH ?>/contact" class="btn btn-outline-primary">Book a Demo</a>
      </div>
    </div>
  </section>
</main>
<?php $this->stop(); ?>

<?php /* has its own form / not a sales page: no inline demo section */ ?>
<?php $this->start('lead_section'); $this->stop(); ?>