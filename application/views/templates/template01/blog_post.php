<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?><?= e($post['title']) ?><?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/blog.css', true))) ?>">
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $share_url = (!empty($seo) ? $seo['canonical'] : ''); ?>
<?php $intro = (($post['seo_description'] ?? '') ?: $post['summary']); ?>
<?php [$latest] = Blog::list(1, '', 20); ?>
<main class="article-page">
  <div class="article-layout">
    <article class="article-main">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/">Home</a></li>
          <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/blog">Blog</a></li>
          <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode($post['category'])) ?>"><?= e($post['category']) ?></a></li>
        </ol>
      </nav>
      <h1><?= e($post['title']) ?></h1>
      <?php if ($intro !== ''): ?><p class="article-intro"><?= e($intro) ?></p><?php endif; ?>
      <div class="post-meta">
        <span class="article-author">ExamRankers Team</span>
        <?php if (!empty($post['date_iso'])): ?><span class="dot"></span><time datetime="<?= e($post['date_iso']) ?>"><?= e($post['date_display']) ?></time><?php endif; ?>
        <span class="dot"></span><span><?= e($post['reading_minutes']) ?> min read</span>
      </div>
      <?php if (!empty($post['image'])): ?>
      <img class="article-image" src="<?= e($this->url($post['image'])) ?>" alt="<?= e($post['title']) ?>" fetchpriority="high" decoding="async">
      <?php endif; ?>

      <div class="article-body">
        <?= $post['content_html'] ?>
      </div>

      <div class="article-share">
        <span class="label">Share this article</span>
        <a class="share-btn" href="https://wa.me/?text=<?= e(rawurlencode(($post['title'] . ' ' . $share_url))) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
        <a class="share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode($share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
        <a class="share-btn" href="https://twitter.com/intent/tweet?text=<?= e(rawurlencode($post['title'])) ?>&url=<?= e(rawurlencode($share_url)) ?>" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
        <button type="button" class="share-btn" id="copyLinkBtn" data-url="<?= e($share_url) ?>" aria-label="Copy link"><i class="bi bi-link-45deg"></i></button>
        <span class="small text-success ms-1" id="copyLinkDone" role="status" style="display:none;">Link copied</span>
      </div>
    </article>

    <?php if ($latest): ?>
    <aside class="article-side" aria-labelledby="latestTitle">
      <h2 id="latestTitle">Latest blogs</h2>
      <ul class="latest-list">
        <?php foreach ($latest as $p): ?>
        <li>
          <a href="<?= BASE_PATH ?>/blog/<?= e($p['slug']) ?>" <?php if ($p['slug'] === $post['slug']): ?>aria-current="page"<?php endif; ?>>
            <span class="latest-thumb cover-<?= e($p['cover']) ?>"><?php if (!empty($p['image'])): ?><img src="<?= e($this->url($p['image'])) ?>" alt="" loading="lazy" decoding="async"><?php else: ?><i class="bi bi-journal-text" aria-hidden="true"></i><?php endif; ?></span>
            <span>
              <span class="latest-title"><?= e($p['title']) ?></span>
              <?php if (!empty($p['date_iso'])): ?><time datetime="<?= e($p['date_iso']) ?>"><?= e($p['date_display']) ?></time><?php endif; ?>
            </span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <a class="latest-all" href="<?= BASE_PATH ?>/blog">See all blogs</a>
    </aside>
    <?php endif; ?>
  </div>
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