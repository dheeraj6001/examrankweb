<?php defined('APP_ROOT') || exit; ?>
<?php /* defer: downloaded in parallel, run after the HTML is parsed, so they never block first paint. */ ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="<?= e($this->url($this->asset('themes/examrankers/js/main.js', true))) ?>" defer></script>
<script src="<?= e($this->url($this->asset('js/lead-capture.js', true))) ?>" defer></script>