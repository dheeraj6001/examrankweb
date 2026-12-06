<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Online Exam Software for Schools<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🏫</div>
          <h1 class="fw-bold mb-3">Online Exam Software for Schools</h1>
          <p class="lead opacity-90">Run unit tests, class tests and term exams online. Questions are marked automatically, results reach students and parents the same day, and teachers get their weekends back.</p>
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
      <h2 class="text-center fw-bold mb-3">Everything a school needs to conduct exams online</h2>
      <p class="text-center text-muted mb-5 mx-auto" style="max-width: 720px;">From a Class 6 weekly quiz to a Class 12 pre-board, ExamRankers handles question papers, test-taking, marking and report cards in one place.</p>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">✅</div>
            <h3 class="h5 fw-bold">Automatic marking</h3>
            <p class="text-muted mb-0">MCQs, fill-in-the-blanks and numerical answers are marked the moment a student submits. Teachers only review written answers.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📚</div>
            <h3 class="h5 fw-bold">One question bank for every class</h3>
            <p class="text-muted mb-0">Teachers build a shared <a href="<?= BASE_PATH ?>/question-bank">question bank</a> by class, subject and chapter, or import existing papers from Word and Excel.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🗣️</div>
            <h3 class="h5 fw-bold">English &amp; Hindi medium</h3>
            <p class="text-muted mb-0">Write questions in English, Hindi and other supported languages, so every medium can test on the same platform.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📊</div>
            <h3 class="h5 fw-bold">Class-wise results</h3>
            <p class="text-muted mb-0">See every class and section's results, topic-wise weak areas and toppers with <a href="<?= BASE_PATH ?>/analytics">exam analytics</a>.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🔒</div>
            <h3 class="h5 fw-bold">Fair tests at home</h3>
            <p class="text-muted mb-0">Shuffled questions, tab-switch detection and optional <a href="<?= BASE_PATH ?>/ai-proctoring">AI proctoring</a> keep home tests honest.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🎓</div>
            <h3 class="h5 fw-bold">Certificates</h3>
            <p class="text-muted mb-0">Issue QR-verified <a href="<?= BASE_PATH ?>/certificates">certificates</a> for olympiads, quizzes and competitions automatically.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" style="background:#f8f9fa;">
    <div class="container">
      <h2 class="text-center fw-bold mb-5">How schools run exams online with ExamRankers</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">1</div>
          <h3 class="h5 fw-bold">Add classes and students</h3>
          <p class="text-muted mb-0">Upload your student list once and group students by class and section.</p>
        </div>
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">2</div>
          <h3 class="h5 fw-bold">Create the paper</h3>
          <p class="text-muted mb-0">Pick questions from the bank, set the duration and marks, and schedule the test for a class.</p>
        </div>
        <div class="col-md-4">
          <div class="fw-bold mb-2" style="font-size:2rem;color:#3b5bdb;">3</div>
          <h3 class="h5 fw-bold">Share results</h3>
          <p class="text-muted mb-0">Students see their scores and solutions right away, and teachers download class reports in one click.</p>
        </div>
      </div>
    </div>
  </section>

  <?php $this->insert('includes/use_case_faq', get_defined_vars()); ?>

  <section class="py-5 text-center" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container">
      <h2 class="fw-bold mb-3">Conduct your school's next exam online</h2>
      <p class="lead opacity-90 mb-4">Free for 30 days. No credit card required.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Start Free Trial</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>