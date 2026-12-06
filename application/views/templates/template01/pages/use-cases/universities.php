<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>For Universities<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🏛️</div>
          <h1 class="fw-bold mb-3">Semester Exams &amp; Assessments for Universities</h1>
          <p class="lead opacity-90">Run department-wide semester exams, internal assessments, and viva evaluations online — with the identity verification and audit trail your academic office needs.</p>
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
      <h2 class="text-center fw-bold mb-5">Everything your academic office needs, in one platform</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🆔</div>
            <h5 class="fw-bold">Student Identity Verification</h5>
            <p class="text-muted mb-0">Photo capture and roll-number matching before every exam, so results tie back to a verified identity.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🏫</div>
            <h5 class="fw-bold">Department &amp; Batch Structure</h5>
            <p class="text-muted mb-0">Model your actual department → course → semester → batch hierarchy, not a generic flat list.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📄</div>
            <h5 class="fw-bold">Gradebook-ready Exports</h5>
            <p class="text-muted mb-0">Export scores in the format your existing student information system already expects.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🧾</div>
            <h5 class="fw-bold">Audit Trail for Every Attempt</h5>
            <p class="text-muted mb-0">Full timestamped log of logins, submissions, and grade changes — ready for academic integrity review.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🌐</div>
            <h5 class="fw-bold">Remote &amp; On-campus Modes</h5>
            <p class="text-muted mb-0">Run the same exam in a proctored lab or remotely from students' own devices.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📑</div>
            <h5 class="fw-bold">Question Paper Moderation</h5>
            <p class="text-muted mb-0">Route question papers through a review/approval step before they go live to students.</p>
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
          <div class="text-muted small">Institutions onboarded</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">10M+</div>
          <div class="text-muted small">Exams conducted</div>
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
      <h2 class="fw-bold mb-3">Ready to move your semester exams online?</h2>
      <p class="lead opacity-90 mb-4">Talk to our team about your department's requirements.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Get Started Free</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>