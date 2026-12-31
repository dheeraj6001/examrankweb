<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?><?= e(jget(($post ?? null), 'title')) ?><?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $related = Blog::related($post); ?>

<?php $share_url = (($seo ?? null) ? jget(($seo ?? null), 'canonical') : ''); ?>

<article>
  <header class="ps-page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="ps-crumbs">
          <li><a href="<?= BASE_PATH ?>/">Home</a></li>
          <li><a href="<?= BASE_PATH ?>/blog">Blog</a></li>
          <li><a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode((string) jget(($post ?? null), 'category'))) ?>"><?= e(jget(($post ?? null), 'category')) ?></a></li>
        </ol>
      </nav>
      <h1 style="max-width:820px;margin-left:auto;margin-right:auto;"><?= e(jget(($post ?? null), 'title')) ?></h1>
      <p class="ps-lead-text">
        psofts team<?php if (jget(($post ?? null), 'date_iso')): ?> · <time datetime="<?= e(jget(($post ?? null), 'date_iso')) ?>"><?= e(jget(($post ?? null), 'date_display')) ?></time><?php endif; ?> · <?= e(jget(($post ?? null), 'reading_minutes')) ?> min read
      </p>
    </div>
  </header>

  <div class="container py-5">
    <?php if (jget(($post ?? null), 'image')): ?>

    <img src="<?= e(jget(($post ?? null), 'image')) ?>" alt="<?= e(jget(($post ?? null), 'title')) ?>" class="d-block mx-auto mb-5 rounded-4" style="max-width:760px;width:100%;height:auto;" fetchpriority="high">
    <?php endif; ?>

    <div class="ps-article">
      <?= jget(($post ?? null), 'content_html') ?>


      <div class="ps-share mt-5">
        <span class="small fw-semibold text-muted me-1">Share this article</span>
        <a href="https://wa.me/?text=<?= e(rawurlencode((string) (((jget(($post ?? null), 'title') . ' ') . $share_url)))) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode((string) $share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
        <a href="https://twitter.com/intent/tweet?text=<?= e(rawurlencode((string) jget(($post ?? null), 'title'))) ?>&url=<?= e(rawurlencode((string) $share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on X"><i class="fab fa-x-twitter" aria-hidden="true"></i></a>
      </div>
    </div>
  </div>
</article>

<?php if (($related ?? null)): ?>

<section class="pb-5">
  <div class="container">
    <h2 class="ps-h2 mb-4" style="font-size:1.6rem">Related articles</h2>
    <div class="row g-4">
      <?php foreach (jlist(($related ?? null)) as $r): ?>

      <div class="col-md-6 col-lg-4">
        <article class="ps-post">
          <div class="ps-post-cover c<?= e(jget($r, 'cover')) ?>"><span><?= e(jget($r, 'category')) ?></span></div>
          <div class="ps-post-body">
            <div class="ps-post-meta"><?= e(jget($r, 'reading_minutes')) ?> min read</div>
            <h3><a href="<?= BASE_PATH ?>/blog/<?= e(jget($r, 'slug')) ?>"><?= e(jget($r, 'title')) ?></a></h3>
            <p><?= e(jget($r, 'summary')) ?></p>
          </div>
        </article>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>
<?php endif; ?>

<?php $this->stop(); ?>

