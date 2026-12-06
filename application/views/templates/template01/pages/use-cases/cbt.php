<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>For CBT Centres<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
  <section class="py-5" style="background: linear-gradient(135deg, #1b2a4e 0%, #3b5bdb 100%); color: #fff;">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="mb-3" style="font-size: 2.5rem;">🖥️</div>
          <h1 class="fw-bold mb-3">Exam Centre Software for CBT Centres</h1>
          <p class="lead opacity-90">Run computer-based test centre operations end-to-end — slot booking, biometric check-in, lab-wise seating, and exam-day monitoring in one platform.</p>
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
      <h2 class="text-center fw-bold mb-5">Everything a test centre needs on exam day</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🗓️</div>
            <h5 class="fw-bold">Slot &amp; Shift Booking</h5>
            <p class="text-muted mb-0">Manage multiple shifts across labs and dates, with automatic capacity limits per slot.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🖐️</div>
            <h5 class="fw-bold">Biometric Check-in</h5>
            <p class="text-muted mb-0">Verify candidate identity at the door before they're assigned a workstation.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🪑</div>
            <h5 class="fw-bold">Lab &amp; Seating Management</h5>
            <p class="text-muted mb-0">Map candidates to specific workstations across multiple labs, avoiding double-booking.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🖥️</div>
            <h5 class="fw-bold">Offline-capable Exam Client</h5>
            <p class="text-muted mb-0">Local exam delivery with periodic sync, so a flaky internet connection doesn't stop an exam.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">📡</div>
            <h5 class="fw-bold">Live Exam-day Monitoring</h5>
            <p class="text-muted mb-0">A real-time dashboard of every lab's progress, so invigilators can spot issues immediately.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 h-100 border rounded-4">
            <div class="fs-2 mb-2">🧾</div>
            <h5 class="fw-bold">Incident &amp; Attendance Logs</h5>
            <p class="text-muted mb-0">Record no-shows, technical issues, and rescheduling — all tied back to the candidate's record.</p>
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
      <h2 class="fw-bold mb-3">Running a test centre? Let's talk operations.</h2>
      <p class="lead opacity-90 mb-4">We'll walk you through slot booking, check-in, and exam-day monitoring.</p>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-light btn-lg fw-semibold">Talk to Sales</a>
    </div>
  </section>
</main>
<?php $this->stop(); ?>