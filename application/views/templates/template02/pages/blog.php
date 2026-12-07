<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?><?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Blog<?php $this->stop(); ?>

<?php $this->start('meta'); ?>

<?php if ((($blog_url ?? null) && (($page ?? null) > 1))): ?><link rel="prev" href="<?= e($this->url((($blog_url ?? null))((($page ?? null) - 1)))) ?>"><?php endif; ?>

<?php if ((($blog_url ?? null) && (($page ?? null) < ($total_pages ?? null)))): ?><link rel="next" href="<?= e($this->url((($blog_url ?? null))((($page ?? null) + 1)))) ?>"><?php endif; ?>

<?php $this->stop(); ?>


<?php $macros['post_card'] = function ($p, $heading = 'h2') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><article class="ps-post">
  <div class="ps-post-cover c<?= e(jget($p, 'cover')) ?>">
    <?php if (jget($p, 'image')): ?><img src="<?= e(jget($p, 'image')) ?>" alt="<?= e(jget($p, 'title')) ?>" loading="lazy" decoding="async"><?php endif; ?>

    <span><?= e(jget($p, 'category')) ?></span>
  </div>
  <div class="ps-post-body">
    <div class="ps-post-meta"><?php if (jget($p, 'date_iso')): ?><time datetime="<?= e(jget($p, 'date_iso')) ?>"><?= e(jget($p, 'date_display')) ?></time> · <?php endif; ?><?= e(jget($p, 'reading_minutes')) ?> min read</div>
    <<?= e($heading) ?>><a href="<?= BASE_PATH ?>/blog/<?= e(jget($p, 'slug')) ?>"><?= e(jget($p, 'title')) ?></a></<?= e($heading) ?>>
    <p><?= e(jget($p, 'summary')) ?></p>
    <span class="more">Read article <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
  </div>
</article><?php }; ?>


<?php $this->start('content'); ?>

<?php $posts = (($posts ?? null) ?: []); ?>

<?php $categories = (($categories ?? null) ?: []); ?>

<section class="ps-page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="ps-crumbs">
        <li><a href="<?= BASE_PATH ?>/">Home</a></li>
        <?php if (($category ?? null)): ?><li><a href="<?= BASE_PATH ?>/blog">Blog</a></li><li aria-current="page"><?= e(($category ?? null)) ?></li><?php else: ?><li aria-current="page">Blog</li><?php endif; ?>

      </ol>
    </nav>
    <div class="ps-eyebrow">The psofts blog</div>
    <h1><?php if (($category ?? null)): ?><?= e(($category ?? null)) ?><?php else: ?>Tips, guides &amp; product updates<?php endif; ?></h1>
    <p class="ps-lead-text"><?php if (($category ?? null)): ?>Articles on <?= e(mb_strtolower((string) ($category ?? null))) ?> from the psofts team.<?php else: ?>Practical guides on getting more done with ID cards, invoices, QR codes, notes and the rest of the toolkit.<?php endif; ?></p>
    <?php if ($categories): ?>

    <nav class="ps-cats" aria-label="Blog categories">
      <a href="<?= BASE_PATH ?>/blog" class="ps-cat <?= e((!($category ?? null) ? 'active' : '')) ?>">All<span class="count"><?= e(jsum($categories, 'count')) ?></span></a>
      <?php foreach (jlist($categories) as $c): ?>

      <a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode((string) jget($c, 'category'))) ?>" class="ps-cat <?= e(((jget($c, 'category') == ($category ?? null)) ? 'active' : '')) ?>"><?= e(jget($c, 'category')) ?><span class="count"><?= e(jget($c, 'count')) ?></span></a>
      <?php endforeach; ?>

    </nav>
    <?php endif; ?>

  </div>
</section>

<section class="py-5">
  <div class="container">
    <?php if (!$posts): ?>

    <div class="ps-empty">
      <i class="fas fa-newspaper fa-2x mb-3 d-block" aria-hidden="true"></i>
      <h2 class="h5 fw-bold text-dark"><?php if (($category ?? null)): ?>No articles in this category yet<?php else: ?>Articles are on the way<?php endif; ?></h2>
      <p class="mb-3">Meanwhile, every psofts tool is free to try.</p>
      <a href="<?= BASE_PATH ?>/products" class="ps-btn ps-btn-primary">Explore the tools</a>
    </div>
    <?php else: ?>

    <div class="row g-4">
      <?php foreach (jlist($posts) as $p): ?>

      <div class="col-md-6 col-lg-4"><?php $macros['post_card']($p); ?></div>
      <?php endforeach; ?>

    </div>
    <?php if ((($total_pages ?? null) > 1)): ?>

    <nav class="mt-5" aria-label="Blog pages">
      <ul class="pagination justify-content-center ps-pagination mb-0">
        <li class="page-item <?= e(((($page ?? null) <= 1) ? 'disabled' : '')) ?>"><a class="page-link" href="<?= e($this->url((($blog_url ?? null))(((($page ?? null) > 1) ? (($page ?? null) - 1) : 1)))) ?>" aria-label="Previous page"><i class="fas fa-chevron-left" aria-hidden="true"></i></a></li>
        <?php foreach (jlist(jrange(1, (($total_pages ?? null) + 1))) as $n): ?>

        <li class="page-item <?= e((($n == ($page ?? null)) ? 'active' : '')) ?>"><a class="page-link" href="<?= e($this->url((($blog_url ?? null))($n))) ?>" <?php if (($n == ($page ?? null))): ?>aria-current="page"<?php endif; ?>><?= e($n) ?></a></li>
        <?php endforeach; ?>

        <li class="page-item <?= e(((($page ?? null) >= ($total_pages ?? null)) ? 'disabled' : '')) ?>"><a class="page-link" href="<?= e($this->url((($blog_url ?? null))(((($page ?? null) < ($total_pages ?? null)) ? (($page ?? null) + 1) : ($total_pages ?? null))))) ?>" aria-label="Next page"><i class="fas fa-chevron-right" aria-hidden="true"></i></a></li>
      </ul>
    </nav>
    <?php endif; ?>

    <?php endif; ?>

  </div>
</section>
<?php $this->stop(); ?>


<?php return $macros; ?>
