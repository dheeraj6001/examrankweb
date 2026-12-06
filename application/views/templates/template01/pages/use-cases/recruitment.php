<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>For Recruitment<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">💼</div>
          <h1 class="fw-bold mb-3">Pre-employment Assessments for Recruitment Teams</h1>
          <p class="lead opacity-90">Screen candidates at scale with coding tests, aptitude assessments, and fraud detection — before they ever reach an interview panel.</p>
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
      <h2 class="text-center fw-bold mb-5">Screen faster, hire with confidence</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">💻</div>
            <h5 class="fw-bold">Coding &amp; Technical Tests</h5>
            <p class="text-muted mb-0">Auto-graded coding challenges and technical MCQs to filter candidates on real skill, not just resumes.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🧩</div>
            <h5 class="fw-bold">Aptitude &amp; Psychometric Tests</h5>
            <p class="text-muted mb-0">Standardised reasoning, numerical, and personality assessments alongside your role-specific tests.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🔗</div>
            <h5 class="fw-bold">ATS Integration</h5>
            <p class="text-muted mb-0">Push scores and pass/fail status straight back into your existing applicant tracking system.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🚨</div>
            <h5 class="fw-bold">Fraud &amp; Impersonation Detection</h5>
            <p class="text-muted mb-0">Webcam proctoring and identity checks flag suspicious attempts before you shortlist them.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">⚡</div>
            <h5 class="fw-bold">Bulk Candidate Invites</h5>
            <p class="text-muted mb-0">Upload a CSV of applicants and send assessment invites to hundreds of candidates in one go.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📊</div>
            <h5 class="fw-bold">Shortlisting Dashboards</h5>
            <p class="text-muted mb-0">Rank and filter candidates by score, section performance, or time taken — right in the dashboard.</p>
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
      <h2 class="fw-bold mb-3">Ready to screen candidates at scale?</h2>
      <p class="lead opacity-90 mb-4">Set up your first assessment and start inviting candidates today.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Get Started Free</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>