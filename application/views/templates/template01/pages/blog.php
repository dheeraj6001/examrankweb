<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $blog = $this->macros('includes/blog_card'); ?>

<?php $this->start('title'); ?>Blog<?php $this->stop(); ?>

<?php $this->start('meta'); ?>
<?php /* Paginated series hints; each page also has its own canonical (see seo.blog_list_context). */ ?>
<?php if ((!empty($blog_url) && ($page > 1))): ?><link rel="prev" href="<?= e($this->url($blog_url(($page - 1)))) ?>"><?php endif; ?>
<?php if ((!empty($blog_url) && ($page < $total_pages))): ?><link rel="next" href="<?= e($this->url($blog_url(($page + 1)))) ?>"><?php endif; ?>
<?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/blog.css', true))) ?>">
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $posts = ($posts ?: []); ?>
<?php $categories = ($categories ?: []); ?>
<?php $all_count = array_sum(array_column($categories, 'count')); ?>
<main>
  <section class="blog-hero text-center">
    <div class="container">
      <nav aria-label="breadcrumb" class="d-flex justify-content-center">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/">Home</a></li>
          <?php if (!empty($category)): ?>
          <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/blog">Blog</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?= e($category) ?></li>
          <?php else: ?>
          <li class="breadcrumb-item active" aria-current="page">Blog</li>
          <?php endif; ?>
        </ol>
      </nav>
      <span class="hero-badge mt-3">ExamRankers Blog</span>
      <h1><?php if (!empty($category)): ?><?= e($category) ?><?php else: ?>Insights for running better online exams<?php endif; ?></h1>
      <p class="lead-text">
        <?php if (!empty($category)): ?>Articles on <?= e(mb_strtolower($category)) ?> for institutes, trainers and hiring teams.
        <?php else: ?>Practical guides on exam delivery, proctoring, question banks and results — for coaching institutes, universities, trainers and hiring teams.<?php endif; ?>
      </p>

      <?php if (!empty($categories)): ?>
      <nav class="blog-cats" aria-label="Blog categories">
        <a href="<?= BASE_PATH ?>/blog" class="blog-cat <?= e((!!empty($category) ? 'active' : '')) ?>">All <span class="count"><?= e($all_count) ?></span></a>
        <?php foreach ($categories as $c): ?>
        <a href="<?= BASE_PATH ?>/blog?category=<?= e(rawurlencode($c['category'])) ?>" class="blog-cat <?= e((($c['category'] == $category) ? 'active' : '')) ?>">
          <?= e($c['category']) ?> <span class="count"><?= e($c['count']) ?></span>
        </a>
        <?php endforeach; ?>
      </nav>
      <?php endif; ?>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <?php if (!!empty($posts)): ?>
        <div class="blog-empty">
          <i class="bi bi-journal-text d-block mb-3"></i>
          <h2 class="h5 fw-bold text-dark"><?php if (!empty($category)): ?>No articles in this category yet<?php else: ?>Articles are on the way<?php endif; ?></h2>
          <p class="mb-3">We're writing guides on running better online exams. Check back soon.</p>
          <?php if (!empty($category)): ?><a href="<?= BASE_PATH ?>/blog" class="btn btn-outline-primary">See all articles</a><?php endif; ?>
        </div>
      <?php else: ?>
        <?php $show_featured = ((($page == 1) && !!empty($category)) && (count($posts) > 1)); ?>
        <?php if (!empty($show_featured)): ?>
          <div class="mb-4"><?php $blog['featured']($posts[0]); ?></div>
        <?php endif; ?>

        <div class="row g-4">
          <?php foreach ((!empty($show_featured) ? array_slice($posts, 1) : $posts) as $post): ?>
          <div class="col-md-6 col-lg-4"><?php $blog['card']($post); ?></div>
          <?php endforeach; ?>
        </div>

        <?php if (($total_pages > 1)): ?>
        <nav class="mt-5" aria-label="Blog pages">
          <ul class="pagination justify-content-center blog-pagination mb-0">
            <li class="page-item <?= e((($page <= 1) ? 'disabled' : '')) ?>">
              <a class="page-link" href="<?= e($this->url($blog_url((($page > 1) ? ($page - 1) : 1)))) ?>" <?php if (($page <= 1)): ?>tabindex="-1" aria-disabled="true"<?php endif; ?> aria-label="Previous page"><i class="bi bi-chevron-left"></i></a>
            </li>
            <?php foreach (range(1, ($total_pages + 1) - 1) as $p): ?>
            <li class="page-item <?= e((($p == $page) ? 'active' : '')) ?>">
              <a class="page-link" href="<?= e($this->url($blog_url($p))) ?>" <?php if (($p == $page)): ?>aria-current="page"<?php endif; ?>><?= e($p) ?></a>
            </li>
            <?php endforeach; ?>
            <li class="page-item <?= e((($page >= $total_pages) ? 'disabled' : '')) ?>">
              <a class="page-link" href="<?= e($this->url($blog_url((($page < $total_pages) ? ($page + 1) : $total_pages)))) ?>" <?php if (($page >= $total_pages)): ?>tabindex="-1" aria-disabled="true"<?php endif; ?> aria-label="Next page"><i class="bi bi-chevron-right"></i></a>
            </li>
          </ul>
        </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>

  <section class="pb-5">
    <div class="container">
      <div class="blog-cta">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6">
            <span class="section-label">Talk to us</span>
            <h2 class="mb-2">Running your own exams or test series?</h2>
            <p class="text-muted mb-3">Tell us what you're planning — our team replies within 30 minutes during business hours. Or start a free 30-day trial, no credit card required.</p>
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary"><i class="bi bi-calendar-check me-1"></i>Book a free demo</a>
          </div>
          <div class="col-lg-6">
            <form id="blogContactForm" class="row g-2" novalidate>
              <div class="col-sm-6"><input type="text" class="form-control" id="cfName" placeholder="Your name" aria-label="Your name" required></div>
              <div class="col-sm-6"><input type="email" class="form-control" id="cfEmail" placeholder="Email address" aria-label="Email address" required></div>
              <div class="col-12"><input type="tel" class="form-control" id="cfMobile" placeholder="Mobile number (optional)" aria-label="Mobile number"></div>
              <div class="col-12"><textarea class="form-control" id="cfMessage" rows="3" placeholder="How can we help?" aria-label="Message" required></textarea></div>
              <div class="col-12">
                <button type="submit" class="btn btn-dark w-100" id="cfSubmitBtn">Send message</button>
                <div id="cfSuccess" class="text-success small mt-2" style="display:none;" role="status">Thanks! We'll get back to you shortly.</div>
                <div id="cfError" class="text-danger small mt-2" style="display:none;" role="alert">Could not send your message. Please try again.</div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.getElementById("blogContactForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById("cfSubmitBtn");
    const success = document.getElementById("cfSuccess");
    const error = document.getElementById("cfError");
    success.style.display = "none";
    error.style.display = "none";
    if (!form.checkValidity()) { form.reportValidity(); return; }
    btn.disabled = true;

    fetch(window.ER_API + "/auth/enquiry", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            name: document.getElementById("cfName").value.trim(),
            email: document.getElementById("cfEmail").value.trim(),
            mobile: document.getElementById("cfMobile").value.trim(),
            subject: "Blog enquiry",
            message: document.getElementById("cfMessage").value.trim()
        })
    })
        .then(res => {
            if (!res.ok) throw new Error();
            success.style.display = "block";
            form.reset();
        })
        .catch(() => { error.style.display = "block"; })
        .finally(() => { btn.disabled = false; });
});
</script>
<?php $this->stop(); ?>

<?php /* has its own form / not a sales page: no inline demo section */ ?>
<?php $this->start('lead_section'); $this->stop(); ?>