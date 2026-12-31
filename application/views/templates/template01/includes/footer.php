<?php defined('APP_ROOT') || exit; ?>
<footer class="site-footer pt-5 pb-3">
  <div class="container">
    <div class="row g-4 mb-4">

      <div class="col-lg-4">
        <a class="footer-logo fw-bold fs-4 text-white text-decoration-none" href="<?= BASE_PATH ?>/">
          Exam<span>Rankers</span>
        </a>
        <p class="mt-3 small lh-lg" style="color:#94a3b8;">
          India's most trusted online exam & marking platform. Auto-marking, AI proctoring, and instant rank lists — powering 10M+ exams across education, enterprise, and government.
        </p>
        <div class="d-flex gap-2 mt-3">
          <a href="#" class="btn btn-sm btn-outline-secondary" aria-label="ExamRankers on X (Twitter)"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
          <a href="#" class="btn btn-sm btn-outline-secondary" aria-label="ExamRankers on LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
          <a href="#" class="btn btn-sm btn-outline-secondary" aria-label="ExamRankers on YouTube"><i class="bi bi-youtube" aria-hidden="true"></i></a>
          <a href="#" class="btn btn-sm btn-outline-secondary" aria-label="ExamRankers on Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
        </div>
        <div class="mt-3 d-flex flex-wrap gap-2">
          <span class="badge py-2 px-2" style="background:rgba(255,255,255,.07);color:#94a3b8;font-size:.72rem;">ISO 27001</span>
          <span class="badge py-2 px-2" style="background:rgba(255,255,255,.07);color:#94a3b8;font-size:.72rem;">SOC 2 Type II</span>
          <span class="badge py-2 px-2" style="background:rgba(255,255,255,.07);color:#94a3b8;font-size:.72rem;">99.9% Uptime</span>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="row g-4">

          <div class="col-6 col-md-3">
            <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing:1px;">Product</h6>
            <ul class="list-unstyled">
              <li class="mb-2"><a href="<?= BASE_PATH ?>/online-exam-software">Online Exam Software</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/online-test-panel">Online Test Panel</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/ai-proctoring">AI Proctoring</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/question-bank">Question Bank</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/live-exams">Live Exams</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/analytics">Analytics</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/certificates">Certificates</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/services">All Features</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-3">
            <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing:1px;">Solutions</h6>
            <ul class="list-unstyled">
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/coaching">Coaching Institutes</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/mock-tests">Mock Test Software</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/schools">Schools</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/universities">Universities</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/corporate">Corporate L&amp;D</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/government">Government Exams</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/recruitment">Recruitment</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/cbt">CBT Centres</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/use-cases/white-label">White Label Exam Portal</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/employee-training">Employee Training</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-3">
            <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing:1px;">Assessments</h6>
            <ul class="list-unstyled">
              <li class="mb-2"><a href="<?= BASE_PATH ?>/talent-assessment-platform">Talent Assessment Platform</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/skill-based-assessments">Skill-Based Assessments</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/remote-work-assessment">Remote Work Assessment</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/psychometric">Psychometric Tests</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/aptitude-tests">Aptitude Tests</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/technical-assessment">Technical Assessment</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/recruitment-assessment">Recruitment Assessment</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/test-library">Test Library</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/features">Sell Test Series</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/lms-software">LMS Software</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/teaching-app">Teaching App</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/online-learning">Online Learning</a></li>
            </ul>
          </div>

          <div class="col-6 col-md-3">
            <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing:1px;">Company</h6>
            <ul class="list-unstyled">
              <li class="mb-2"><a href="<?= BASE_PATH ?>/about">About Us</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/pricing">Pricing</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/case-studies">Case Studies</a></li>
              <?php if (Blog::enabled()): ?><li class="mb-2"><a href="<?= BASE_PATH ?>/blog">Blog</a></li><?php endif; ?>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/gallery">Gallery</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/help">Help Centre</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/faqs">FAQs</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/contact">Contact</a></li>
              <li class="mb-2"><a href="<?= BASE_PATH ?>/qrcode">Free QR Code Generator</a></li>
            </ul>
          </div>

        </div>
      </div>

    </div>

    <hr style="border-color:#1e293b;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <p class="small mb-0" style="color:#475569;">&copy; 2026 ExamRankers Technologies Pvt. Ltd. All rights reserved.
        · <a href="<?= BASE_PATH ?>/privacy-policy">Privacy Policy</a> · <a href="<?= BASE_PATH ?>/terms">Terms of Service</a></p>
      <p class="small mb-0" style="color:#475569;">Made in India 🇮🇳</p>
    </div>
  </div>
</footer>