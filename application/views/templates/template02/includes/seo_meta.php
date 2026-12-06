<?php defined('APP_ROOT') || exit; ?>
<?php /* Search + social tags for a marketing page, from data/seo.php (one entry
   per page). Included by includes/head.php when the page has an SEO entry. */ ?>
<meta name="description" content="<?= e($seo['description']) ?>">
<?php if (!empty($seo['keywords'])): ?><meta name="keywords" content="<?= e(implode(', ', $seo['keywords'])) ?>"><?php endif; ?>
<link rel="canonical" href="<?= e($this->url($seo['canonical'])) ?>">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

<meta property="og:type" content="<?= e($seo['type']) ?>">
<meta property="og:site_name" content="<?= e($seo['site_name']) ?>">
<meta property="og:locale" content="<?= e($seo['locale']) ?>">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:url" content="<?= e($seo['canonical']) ?>">
<?php if (($seo['type'] == 'article')): ?>
<?php if (!empty($seo['published'])): ?><meta property="article:published_time" content="<?= e($seo['published']) ?>"><?php endif; ?>
<?php if (!empty($seo['modified'])): ?><meta property="article:modified_time" content="<?= e($seo['modified']) ?>"><?php endif; ?>
<?php if (!empty($seo['section'])): ?><meta property="article:section" content="<?= e($seo['section']) ?>"><?php endif; ?>
<?php foreach ((($seo['keywords'] ?? null) ?: []) as $tag): ?><meta property="article:tag" content="<?= e($tag) ?>">
<?php endforeach; ?>
<?php endif; ?>
<?php if (!empty($seo['image'])): ?>
<meta property="og:image" content="<?= e($seo['image']) ?>">
<?php if (!!empty($seo['image_custom'])): ?>
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php endif; ?>
<meta property="og:image:alt" content="<?= e((($seo['image_alt'] ?? null) ?: $seo['site_name'])) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['title']) ?>">
<meta name="twitter:description" content="<?= e($seo['description']) ?>">
<?php if (!empty($seo['image'])): ?><meta name="twitter:image" content="<?= e($seo['image']) ?>"><?php endif; ?>

<?php foreach ($seo['jsonld'] as $block): ?>
<script type="application/ld+json"><?= $block ?></script>
<?php endforeach; ?>