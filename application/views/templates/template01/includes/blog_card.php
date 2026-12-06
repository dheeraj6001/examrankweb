<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?><?php /* Shared blog post pieces for /blog and /blog/<slug>. */ ?>
<?php $COVER_ICONS = ['bi-journal-text', 'bi-lightbulb', 'bi-graph-up-arrow', 'bi-shield-check', 'bi-mortarboard', 'bi-clipboard-check']; ?>

<?php $macros['cover'] = $cover = function ($post, $eager = false) use (&$COVER_ICONS) { ?><div class="post-cover cover-<?= e($post['cover']) ?>">
  <?php if (!empty($post['image'])): ?>
  <img src="<?= e($this->url($post['image'])) ?>" alt="<?= e($post['title']) ?>" <?php if (!empty($eager)): ?>fetchpriority="high"<?php else: ?>loading="lazy"<?php endif; ?> decoding="async">
  <?php else: ?>
  <i class="bi <?= e($COVER_ICONS[$post['cover']]) ?> cover-icon" aria-hidden="true"></i>
  <?php endif; ?>
  <span class="cover-label"><?= e($post['category']) ?></span>
</div><?php }; ?>

<?php $macros['meta'] = $meta = function ($post) { ?><div class="post-meta">
  <?php if (!empty($post['date_iso'])): ?><time datetime="<?= e($post['date_iso']) ?>"><?= e($post['date_display']) ?></time><span class="dot"></span><?php endif; ?>
  <span><?= e($post['reading_minutes']) ?> min read</span>
</div><?php }; ?>

<?php $macros['card'] = $card = function ($post, $heading = 'h2') use (&$cover, &$meta) { ?><article class="post-card">
  <?php $cover($post); ?>
  <div class="post-body">
    <?php $meta($post); ?>
    <<?= e($heading) ?>><a href="<?= BASE_PATH ?>/blog/<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></<?= e($heading) ?>>
    <p class="post-summary"><?= e($post['summary']) ?></p>
    <span class="read-more">Read article <i class="bi bi-arrow-right"></i></span>
  </div>
</article><?php }; ?>

<?php $macros['featured'] = $featured = function ($post) use (&$cover, &$meta) { ?><article class="post-card post-featured">
  <?php $cover($post, true); ?>
  <div class="post-body">
    <span class="featured-tag"><i class="bi bi-stars me-1"></i>Latest article</span>
    <h2><a href="<?= BASE_PATH ?>/blog/<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h2>
    <p class="post-summary"><?= e($post['summary']) ?></p>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <?php $meta($post); ?>
      <span class="read-more">Read article <i class="bi bi-arrow-right"></i></span>
    </div>
  </div>
</article><?php }; return $macros; ?>