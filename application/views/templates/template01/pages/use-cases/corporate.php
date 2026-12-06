<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>For Corporate L&amp;D<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🏢</div>
          <h1 class="fw-bold mb-3">Compliance Training &amp; Certification for Corporate L&amp;D</h1>
          <p class="lead opacity-90">Deliver mandatory compliance courses, track certification renewals, and prove completion to auditors — without chasing spreadsheets.</p>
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
      <h2 class="text-center fw-bold mb-5">What Learning &amp; Development teams get</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">✅</div>
            <h5 class="fw-bold">Compliance Completion Tracking</h5>
            <p class="text-muted mb-0">See at a glance who's completed mandatory training and who's overdue, by team or department.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📜</div>
            <h5 class="fw-bold">Auto-issued Certificates</h5>
            <p class="text-muted mb-0">Certificates generate automatically on passing, with expiry dates for annual re-certification cycles.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🔑</div>
            <h5 class="fw-bold">SSO for Employees</h5>
            <p class="text-muted mb-0">Employees sign in with existing company credentials — no separate passwords to manage.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📈</div>
            <h5 class="fw-bold">Skill-gap Analytics</h5>
            <p class="text-muted mb-0">Aggregate assessment results across teams to spot skill gaps before they become project risk.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🗓️</div>
            <h5 class="fw-bold">Scheduled Re-assessments</h5>
            <p class="text-muted mb-0">Recurring assessments trigger automatically ahead of certification renewal deadlines.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📊</div>
            <h5 class="fw-bold">Audit-ready Reporting</h5>
            <p class="text-muted mb-0">Export completion and score records in the format your compliance auditors expect.</p>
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
          <div class="text-muted small">Organisations onboarded</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">10M+</div>
          <div class="text-muted small">Assessments conducted</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">99.9%</div>
          <div class="text-muted small">Platform uptime</div>
        </div>
        <div class="col-md-3 col-6">
          <div class="fw-bold" style="font-size:2rem;color:#3b5bdb;">24/7</div>
          <div class="text-muted small">Support coverage</div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5 text-center" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container">
      <h2 class="fw-bold mb-3">Ready to automate your compliance training?</h2>
      <p class="lead opacity-90 mb-4">Set up your first course and certification track in minutes.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Get Started Free</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>