<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $blog = $this->macros('includes/blog_card'); ?>

<?php $this->start('title'); ?><?= e($post['title']) ?><?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/blog.css', true))) ?>">
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $share_url = (!empty($seo) ? $seo['canonical'] : ''); ?>
<?php [$body, $toc] = Blog::contents($post['content_html']); ?>
<?php $intro = (($post['seo_description'] ?? '') ?: $post['summary']); ?>
<main>
  <header class="article-head">
    <div class="container">
      <div class="article-head-grid <?= empty($post['image']) ? 'no-image' : '' ?>">
        <div>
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
        </div>
        <?php if (!empty($post['image'])): ?>
        <a class="article-image" href="<?= e($this->url($post['image'])) ?>" target="_blank" rel="noopener" title="Open the full-size picture">
          <img src="<?= e($this->url($post['image'])) ?>" alt="<?= e($post['title']) ?>" fetchpriority="high" decoding="async">
        </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="article-layout">
      <article class="article-main">
        <div class="article-body">
          <?= $body ?>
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

      <aside class="article-side">
        <?php if (count($toc) > 2): ?>
        <details class="article-toc" id="articleToc" open>
          <summary>In this article</summary>
          <nav aria-label="In this article">
            <ol>
              <?php foreach ($toc as $id => $heading): ?>
              <li><a href="#<?= e($id) ?>"><?= e($heading) ?></a></li>
              <?php endforeach; ?>
            </ol>
          </nav>
        </details>
        <?php endif; ?>
        <div class="article-cta">
          <h2>Run your next exam on ExamRankers</h2>
          <p>AI proctoring, auto-marking and instant rank lists. Free for 30 days, no credit card.</p>
          <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary w-100">Book a free demo</a>
          <a href="<?= BASE_PATH ?>/pricing" class="article-cta-link">See pricing</a>
        </div>
      </aside>
    </div>
  </div>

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
// Contents list: folded on small screens, marks the section being read.
(function () {
    const toc = document.getElementById("articleToc");
    if (!toc) return;
    const wide = window.matchMedia("(min-width: 992px)");
    const fit = function () { toc.open = wide.matches; };
    fit();
    wide.addEventListener("change", fit);

    const links = Array.from(toc.querySelectorAll("a"));
    const heads = links.map(function (a) { return document.getElementById(decodeURIComponent(a.hash.slice(1))); });
    links.forEach(function (a) { a.addEventListener("click", function () { if (!wide.matches) toc.open = false; }); });
    let queued = false;
    const mark = function () {
        queued = false;
        let now = -1;
        heads.forEach(function (h, i) { if (h && h.getBoundingClientRect().top < 140) now = i; });
        links.forEach(function (a, i) {
            if (i === now) a.setAttribute("aria-current", "true"); else a.removeAttribute("aria-current");
        });
    };
    window.addEventListener("scroll", function () {
        if (!queued) { queued = true; requestAnimationFrame(mark); }
    }, { passive: true });
    mark();
})();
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