<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $blog = $this->macros('includes/blog_card'); ?>

<?php $this->start('title'); ?><?= e($post['title']) ?><?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/blog.css', true))) ?>">
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $share_url = (!empty($seo) ? $seo['canonical'] : ''); ?>
<main>
  <article>
    <header class="blog-hero article-hero text-center">
      <div class="container">
        <nav aria-label="breadcrumb" class="d-flex justify-content-center">
          <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/blog">Blog</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode($post['category'])) ?>"><?= e($post['category']) ?></a></li>
          </ol>
        </nav>
        <a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode($post['category'])) ?>" class="post-cat-badge d-inline-block mt-3"><?= e($post['category']) ?></a>
        <h1><?= e($post['title']) ?></h1>
        <div class="post-meta mt-3">
          <span><i class="bi bi-person-circle me-1"></i>ExamRankers Team</span>
          <?php if (!empty($post['date_iso'])): ?><span class="dot"></span><time datetime="<?= e($post['date_iso']) ?>"><?= e($post['date_display']) ?></time><?php endif; ?>
          <span class="dot"></span><span><?= e($post['reading_minutes']) ?> min read</span>
        </div>
      </div>
    </header>

    <div class="container">
      <div class="article-wrap">
        <div class="article-cover mb-5"><?php $blog['cover']($post, true); ?></div>

        <div class="article-body">
          <?= $post['content_html'] ?>
        </div>

        <div class="article-share mt-5">
          <span class="label">Share this article</span>
          <a class="share-btn" href="https://wa.me/?text=<?= e(rawurlencode(($post['title'] . ' ' . $share_url))) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a class="share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode($share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a class="share-btn" href="https://twitter.com/intent/tweet?text=<?= e(rawurlencode($post['title'])) ?>&url=<?= e(rawurlencode($share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
          <button type="button" class="share-btn" id="copyLinkBtn" data-url="<?= e($share_url) ?>" aria-label="Copy link"><i class="bi bi-link-45deg"></i></button>
          <span class="small text-success ms-1" id="copyLinkDone" style="display:none;">Link copied</span>
        </div>

        <aside class="article-cta my-5">
          <div>
            <h2>Run your next exam on ExamRankers</h2>
            <p>AI proctoring, auto-marking and instant rank lists. Free 30-day trial — no credit card.</p>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-demo">Book a free demo</a>
            <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-light">See pricing</a>
          </div>
        </aside>
      </div>
    </div>
  </article>

  <?php if (!empty($related)): ?>
  <section class="pb-5">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-2">
        <div>
          <span class="section-label">Keep reading</span>
          <h2 class="fw-bold mb-0" style="color:var(--navy);">Related articles</h2>
        </div>
        <a href="<?= BASE_PATH ?>/blog" class="fw-semibold text-decoration-none">All articles <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-4">
        <?php foreach ($related as $r): ?>
        <div class="col-md-6 col-lg-4"><?php $blog['card']($r, 'h3'); ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
(function () {
    const btn = document.getElementById("copyLinkBtn");
    if (!btn || !navigator.clipboard) return;
    btn.addEventListener("click", function () {
        navigator.clipboard.writeText(btn.dataset.url || location.href).then(function () {
            const done = document.getElementById("copyLinkDone");
            done.style.display = "inline";
            setTimeout(function () { done.style.display = "none"; }, 1800);
        });
    });
})();
</script>
<?php $this->stop(); ?>