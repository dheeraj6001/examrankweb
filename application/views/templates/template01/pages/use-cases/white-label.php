<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>White Label Online Exam Software<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🏷️</div>
          <h1 class="fw-bold mb-3">White Label Online Exam Software</h1>
          <p class="lead opacity-90">Your own exam portal on your own domain, with your logo and colours. Students and candidates see your brand, never ours. You get the full ExamRankers exam engine behind it.</p>
          <div class="d-flex gap-3 mt-4 flex-wrap">
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Start Free 30-Day Trial</a>
            <a href="<?= BASE_PATH ?>/contact" class="btn btn-outline-light btn-lg" data-demo-popup>Book a Free Demo</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <h2 class="text-center fw-bold mb-3">A branded exam portal without building one</h2>
      <p class="text-center text-muted mb-5 mx-auto" style="max-width: 720px;">Coaching institutes, ed-tech brands, training companies and recruiters use ExamRankers as the engine behind their own online exam platform.</p>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🌐</div>
            <h3 class="h5 fw-bold">Your own domain</h3>
            <p class="text-muted mb-0">Run the portal on your domain, such as exams.yourinstitute.com, so every link students open is yours.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🎨</div>
            <h3 class="h5 fw-bold">Your logo and colours</h3>
            <p class="text-muted mb-0">Your logo and brand colours on the login page, the exam screen, results and certificates.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">⚙️</div>
            <h3 class="h5 fw-bold">The full exam engine</h3>
            <p class="text-muted mb-0">Question bank, automatic marking, ranks, <a href="<?= BASE_PATH ?>/ai-proctoring">AI proctoring</a> and <a href="<?= BASE_PATH ?>/certificates">certificates</a> are all included.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">💳</div>
            <h3 class="h5 fw-bold">Sell tests under your brand</h3>
            <p class="text-muted mb-0">Package tests into a <a href="<?= BASE_PATH ?>/features">test series</a>, set prices and collect payments online.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🚀</div>
            <h3 class="h5 fw-bold">Live in about 30 minutes</h3>
            <p class="text-muted mb-0">No developers and no servers to manage. Set your branding, add questions and publish your first test.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🔐</div>
            <h3 class="h5 fw-bold">Your data stays yours</h3>
            <p class="text-muted mb-0">Your students, questions and results belong to you, and you can export them whenever you need.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php $this->insert('includes/use_case_faq', get_defined_vars()); ?>

  <section class="py-5 text-center" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container">
      <h2 class="fw-bold mb-3">Launch your own branded exam portal</h2>
      <p class="lead opacity-90 mb-4">Free for 30 days. No credit card required.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Start Free Trial</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>