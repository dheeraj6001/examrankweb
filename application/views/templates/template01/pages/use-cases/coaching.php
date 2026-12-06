<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>For Coaching Institutes<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🎓</div>
          <h1 class="fw-bold mb-3">Online Test Series for Coaching Institutes</h1>
          <p class="lead opacity-90">Run batch-wise mock tests, publish all-India ranks, and share results on WhatsApp — everything your students expect from a modern test series, without building any of it yourself.</p>
          <div class="d-flex gap-3 mt-4 flex-wrap">
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Get Started Free</a>
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-outline-light btn-lg">Talk to Sales</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <h2 class="text-center fw-bold mb-5">Built for how coaching institutes actually run test series</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📊</div>
            <h5 class="fw-bold">All-India Rank &amp; Percentile</h5>
            <p class="text-muted mb-0">Every attempt is auto-ranked against the full batch, with percentile and topper comparisons students can see instantly.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🗂️</div>
            <h5 class="fw-bold">Batch &amp; Series Management</h5>
            <p class="text-muted mb-0">Organize tests by batch, subject, and test series — schedule a whole term's worth of tests in one sitting.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">💬</div>
            <h5 class="fw-bold">WhatsApp Result Sharing</h5>
            <p class="text-muted mb-0">Auto-send scorecards and rank sheets to students and parents the moment a test is evaluated.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🧠</div>
            <h5 class="fw-bold">Topic-wise Weakness Analysis</h5>
            <p class="text-muted mb-0">Every wrong answer is tagged by topic, so students (and you) know exactly where to focus next.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📝</div>
            <h5 class="fw-bold">Large Question Bank</h5>
            <p class="text-muted mb-0">Build or import a shared question bank once, then reuse it across every batch and test series.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🔒</div>
            <h5 class="fw-bold">Basic Proctoring</h5>
            <p class="text-muted mb-0">Tab-switch detection and full-screen enforcement keep home-based mock tests honest.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" style="background:#f8f9fa;">
    <div class="container">
      <div class="row text-center g-4">
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">3,500+</div>
          <div class="text-muted small">Institutes onboarded</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">10M+</div>
          <div class="text-muted small">Tests conducted</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">99.9%</div>
          <div class="text-muted small">Uptime on exam day</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">24/7</div>
          <div class="text-muted small">Support during exams</div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 text-center" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container">
      <h2 class="fw-bold mb-3">Ready to run your next test series online?</h2>
      <p class="lead opacity-90 mb-4">Set up your first batch in minutes — no credit card required.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Get Started Free</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>