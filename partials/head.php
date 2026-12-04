<?php defined('APP_ROOT') || exit; ?>
<?php /* SEO + social tags come from data/seo.php (one entry per page). */ ?>
<?php if (!empty($seo)): ?>
<?php $this->insert('partials/seo_meta', get_defined_vars()); ?>
<?php else: ?>
<meta name="description" content="ExamRankers — conduct secure online exams with AI proctoring, instant analytics, and white-label branding. Trusted by 3,500+ organisations.">
<?php endif; ?>

<?php /* Plain-Markdown summary of the site for AI assistants (app/utils/seo.py: llms_txt). */ ?>
<link rel="alternate" type="text/markdown" href="<?= BASE_PATH ?>/llms.txt" title="ExamRankers for AI assistants">
<meta name="theme-color" content="#0b1437">
<meta name="format-detection" content="telephone=no">
<link rel="icon" href="<?= e($this->url($this->asset('themes/examrankers/img/favicon.ico'))) ?>" sizes="any">
<link rel="apple-touch-icon" href="<?= e($this->url($this->asset('themes/examrankers/img/logo.png'))) ?>">

<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/style.css', true))) ?>">
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/lead.css', true))) ?>">
<?php /* The demo and enquiry forms post to the API server (API_URL in index.php). */ ?>
<script>window.ER_API = <?= json_encode(API_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
