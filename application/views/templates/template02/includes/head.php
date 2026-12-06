<?php defined('APP_ROOT') || exit; ?>

<?php if (($seo ?? null)): ?>

<?php $this->insert('includes/seo_meta', get_defined_vars()); ?>

<?php else: ?>

<meta name="description" content="psofts – free online business tools in one account: QR codes, ID cards, invoices, notes, task boards and more, running right in your browser.">
<?php endif; ?>



<?php if (!($legacy_assets ?? null)): ?><link rel="alternate" type="text/markdown" href="<?= BASE_PATH ?>/llms.txt" title="psofts for AI assistants"><?php endif; ?>


<meta name="theme-color" content="#3d2f6b">
<meta name="format-detection" content="telephone=no">
<link rel="icon" href="<?= e($this->asset('img/favicon.ico')) ?>" sizes="any">
<link rel="apple-touch-icon" href="<?= e($this->asset('img/logo.png')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..800&family=Jost:wght@400..800&display=swap" rel="stylesheet">

<!-- Icon font (Font Awesome 6 also understands the older v5 icon names used in some pages) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">


<?php if (($legacy_assets ?? null)): ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= e($this->asset('shared/lib/animate/animate.min.css')) ?>"/>
<link href="<?= e($this->asset('shared/lib/owlcarousel/assets/owl.carousel.min.css')) ?>" rel="stylesheet">
<?php endif; ?>


<!-- Customized Bootstrap Stylesheet -->
<link href="<?= e($this->asset('shared/css/bootstrap.min.css')) ?>" rel="stylesheet">

<!-- Template Stylesheet (shared; the psofts navbar, loader and back-to-top still use it) -->
<link href="<?= e($this->asset('shared/css/style.css')) ?>" rel="stylesheet">
<link href="<?= e($this->asset('css/style.css', true)) ?>" rel="stylesheet">
<link href="<?= e($this->asset('css/psofts.css', true)) ?>" rel="stylesheet">
