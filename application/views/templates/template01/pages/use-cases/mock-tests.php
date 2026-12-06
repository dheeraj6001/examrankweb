<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Mock Test Software<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🏆</div>
          <h1 class="fw-bold mb-3">Mock Test Software for JEE, NEET, SSC &amp; Banking Exams</h1>
          <p class="lead opacity-90">Give your students mock tests that feel like the real exam: the same sections, timers and negative marking, in English or Hindi, with scores, percentiles and ranks published the moment the test ends.</p>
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
      <h2 class="text-center fw-bold mb-3">An online mock test platform built for competitive exams</h2>
      <p class="text-center text-muted mb-5 mx-auto" style="max-width: 720px;">Whether you prepare students for JEE Main, NEET, SSC CGL, IBPS, SBI PO or state exams, ExamRankers runs your mock tests in the exam's own pattern, so students practise under real conditions.</p>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📐</div>
            <h3 class="h5 fw-bold">Real exam pattern</h3>
            <p class="text-muted mb-0">Set sections, section timers, marks per question and negative marking to match the exam your students are preparing for.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">⚡</div>
            <h3 class="h5 fw-bold">Instant ranks &amp; percentiles</h3>
            <p class="text-muted mb-0">Every MCQ and numerical answer is marked automatically. Scores, percentiles and the rank list are ready when the test ends.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🗣️</div>
            <h3 class="h5 fw-bold">English &amp; Hindi</h3>
            <p class="text-muted mb-0">Run the same mock test in English and Hindi, with a language switch on the exam screen.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📥</div>
            <h3 class="h5 fw-bold">Import your questions</h3>
            <p class="text-muted mb-0">Bring questions in from Word, Excel or PDF into a shared <a href="<?= BASE_PATH ?>/question-bank">question bank</a>, tagged by subject, topic and difficulty.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🧠</div>
            <h3 class="h5 fw-bold">Topic-wise analysis</h3>
            <p class="text-muted mb-0">Students see where they lost marks topic by topic, so the next week of revision goes where it matters.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">💳</div>
            <h3 class="h5 fw-bold">Sell your test series</h3>
            <p class="text-muted mb-0">Package mock tests into a <a href="<?= BASE_PATH ?>/features">paid test series</a>. Students pay online and start straight away.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" style="background:#f8f9fa;">
    <div class="container">
      <h2 class="text-center fw-bold mb-5">How to run an online mock test</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">1</div>
          <h3 class="h5 fw-bold">Build the test</h3>
          <p class="text-muted mb-0">Pick questions from your bank by subject and difficulty, then set sections, timers and the marking scheme.</p>
        </div>
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">2</div>
          <h3 class="h5 fw-bold">Schedule it for a batch</h3>
          <p class="text-muted mb-0">Students take it from home or your centre, with tab-switch detection and full-screen mode keeping it fair.</p>
        </div>
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">3</div>
          <h3 class="h5 fw-bold">Publish results</h3>
          <p class="text-muted mb-0">Scores, ranks and solutions go out automatically. No answer-sheet checking, no spreadsheets.</p>
        </div>
      </div>
    </div>
  </section>

  <?php $this->insert('includes/use_case_faq', get_defined_vars()); ?>

  <section class="py-5 text-center" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container">
      <h2 class="fw-bold mb-3">Run your next mock test online</h2>
      <p class="lead opacity-90 mb-4">Free for 30 days. No credit card required. Also see <a href="<?= BASE_PATH ?>/use-cases/coaching" class="text-white text-decoration-underline">test series for coaching institutes</a>.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Start Free Trial</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>