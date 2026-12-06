<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'online-test-panel'; ?>

<?php $this->start('title'); ?>Online Test Maker<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<?php $t = psofts_tool('online-test-panel'); ?>

<section class="ps-hero" style="padding-bottom:72px">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="ps-crumbs justify-content-lg-start"><li><a href="<?= BASE_PATH ?>/">Home</a></li><li><a href="<?= BASE_PATH ?>/products">Tools</a></li><li aria-current="page"><?= e(jget($t, 'name')) ?></li></ol></nav>
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="ps-chip"><span class="dot"></span>Part of the psofts toolkit</span>
        <h1>Create a test, share a link, <span class="ps-grad-text">get results</span></h1>
        <p class="ps-lead-text">Put a quiz or test in front of people and get auto-graded results back, for a classroom, a hiring round or a quick team quiz. No exam software to install or configure.</p>
        <div class="ps-hero-ctas">
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary ps-btn-lg">Create your first test <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
          <a href="#how" class="ps-btn ps-btn-ghost ps-btn-lg">How it works</a>
        </div>
        <div class="ps-hero-proof">
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>No sign-up for test-takers</span>
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>Instant auto-grading</span>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="ps-visual" style="min-height:360px">
          <div class="ps-mock" style="position:relative;width:100%;max-width:380px" aria-hidden="true">
            <div class="ps-mock-head"><?php $ui['tool_icon']($t); ?> Chapter 4 · Weekly test <span class="ms-auto ps-badge ps-badge-muted"><i class="fas fa-clock"></i> 12:40</span></div>
            <div class="p-3">
              <div class="otp-qtype-example mt-0">
                <div class="q">Q3. Which planet is closest to the Sun?</div>
                <div class="opt">○ Venus</div>
                <div class="opt correct">● Mercury</div>
                <div class="opt">○ Earth</div>
              </div>
              <div class="d-flex justify-content-between align-items-center mt-3 small">
                <span class="text-muted">Question 3 of 10</span>
                <span class="ps-badge ps-badge-free"><i class="fas fa-check"></i> Auto-graded</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="ps-stats mt-5">
      <div class="ps-stat"><strong>3</strong><span>Question types</span></div>
      <div class="ps-stat"><strong>1</strong><span>Link to share</span></div>
      <div class="ps-stat"><strong>0</strong><span>Sign-ups for test-takers</span></div>
      <div class="ps-stat"><strong>Instant</strong><span>Auto-grading</span></div>
    </div>
  </div>
</section>

<section class="ps-section" aria-labelledby="otpFeatures">
  <div class="container">
    <?php $ui['section_head']('A test panel, not an exam suite', 'Everything a quick test needs', 'Build the question set once, share one link, and every response is graded and tallied automatically under your account.', 'otpFeatures'); ?>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-list-ul" aria-hidden="true"></i></div><h3>Multiple question types</h3><p class="mb-0">Mix MCQ, true/false and short-answer questions in a single test.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-stopwatch" aria-hidden="true"></i></div><h3>Timed sessions</h3><p class="mb-0">Set an overall time limit or per-question timing; the panel auto-submits when time's up.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-link" aria-hidden="true"></i></div><h3>One shareable link</h3><p class="mb-0">No invites to manage: send one link and anyone with it can take the test.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-chart-simple" aria-hidden="true"></i></div><h3>Instant results</h3><p class="mb-0">Auto-graded scores and a per-question breakdown land in your dashboard as responses come in.</p></div></div>
    </div>
  </div>
</section>

<section class="ps-section ps-soft" aria-labelledby="otpTypes">
  <div class="container">
    <?php $ui['section_head']('Question types', 'Three question types, no configuration needed', '', 'otpTypes'); ?>

    <div class="row g-4">
      <div class="col-md-4"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-circle-dot" aria-hidden="true"></i></div><h3>Multiple choice</h3><p>Give 2–6 options and mark the correct one. Graded the moment it's submitted.</p>
        <div class="otp-qtype-example"><div class="q">Which planet is closest to the Sun?</div><div class="opt">○ Venus</div><div class="opt correct">● Mercury</div><div class="opt">○ Earth</div></div></div></div>
      <div class="col-md-4"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-square-check" aria-hidden="true"></i></div><h3>True / false</h3><p>The fastest question type to write and take, ideal for quick knowledge checks.</p>
        <div class="otp-qtype-example"><div class="q">The Great Wall of China is visible from space.</div><div class="opt">○ True</div><div class="opt correct">● False</div></div></div></div>
      <div class="col-md-4"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-pen" aria-hidden="true"></i></div><h3>Short answer</h3><p>Free-text answers for anything MCQ can't capture, saved next to the auto-graded score for you to review.</p>
        <div class="otp-qtype-example"><div class="q">Explain the water cycle in one sentence.</div><div class="opt">Reviewed manually by you</div></div></div></div>
    </div>
  </div>
</section>

<section class="ps-section" id="how" aria-labelledby="otpHow">
  <div class="container">
    <?php $ui['section_head']('How it works', 'Three steps from questions to results', '', 'otpHow'); ?>

    <div class="row g-4">
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">1</div><h3>Build the test</h3><p>Add your questions and correct answers from your account dashboard.</p></div></div>
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">2</div><h3>Share the link</h3><p>Send the link to anyone who needs to take the test. They don't need to sign up.</p></div></div>
      <div class="col-md-4"><div class="ps-step"><div class="ps-step-num">3</div><h3>Review results</h3><p>Scores are graded automatically and land in your dashboard as they come in.</p></div></div>
    </div>
  </div>
</section>

<section class="ps-section ps-soft" aria-labelledby="otpWho">
  <div class="container">
    <?php $ui['section_head']('Who it\'s for', 'Quick tests for classrooms, hiring and teams', '', 'otpWho'); ?>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-chalkboard-user" aria-hidden="true"></i></div><h3>Teachers</h3><p class="mb-0">Quick chapter tests and pop quizzes without setting up a full classroom exam system.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-user-tie" aria-hidden="true"></i></div><h3>Recruiters</h3><p class="mb-0">A skills check before the interview, with a score you can compare across applicants.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-person-chalkboard" aria-hidden="true"></i></div><h3>Trainers</h3><p class="mb-0">Check understanding after a workshop or course module with a short, auto-graded test.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-people-group" aria-hidden="true"></i></div><h3>Teams</h3><p class="mb-0">A quick internal quiz for onboarding, product training or a team trivia round.</p></div></div>
    </div>
  </div>
</section>

<section class="ps-section" aria-labelledby="otpCompare">
  <div class="container">
    <?php $ui['section_head']('Compared', 'Why not just use a form tool?', '', 'otpCompare'); ?>

    <div class="table-responsive" style="max-width:820px;margin:0 auto;">
      <table class="table align-middle mb-0">
        <thead><tr><th scope="col"></th><th scope="col">Online Test Maker</th><th scope="col">Plain form / survey tool</th></tr></thead>
        <tbody>
          <tr><td class="fw-semibold">Auto-graded scoring</td><td><i class="fas fa-check text-success me-1"></i>Built in</td><td class="text-muted">Manual</td></tr>
          <tr><td class="fw-semibold">Time limit &amp; auto-submit</td><td><i class="fas fa-check text-success me-1"></i>Yes</td><td class="text-muted">No</td></tr>
          <tr><td class="fw-semibold">Per-question correct answers</td><td><i class="fas fa-check text-success me-1"></i>Yes</td><td class="text-muted">No</td></tr>
          <tr><td class="fw-semibold">Results dashboard</td><td><i class="fas fa-check text-success me-1"></i>Yes</td><td class="text-muted">Spreadsheet export only</td></tr>
          <tr><td class="fw-semibold">Setup time</td><td>Minutes</td><td>Minutes</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="ps-section ps-soft" aria-labelledby="otpPlans">
  <div class="container">
    <?php $ui['section_head']('Plans', 'Start free, upgrade for regular use', '', 'otpPlans'); ?>

    <div class="row g-4 justify-content-center">
      <div class="col-md-6 col-lg-4">
        <div class="ps-plan">
          <div class="ps-plan-name">Free</div>
          <div class="ps-plan-tag">Try it out</div>
          <div class="ps-plan-price">₹0 <small>/ forever</small></div>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Up to 3 active tests</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Up to 50 responses per test</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>MCQ &amp; true/false questions</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Basic results dashboard</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-ghost">Start free</a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="ps-plan featured">
          <span class="ps-plan-badge">Most popular</span>
          <div class="ps-plan-name">Pro</div>
          <div class="ps-plan-tag">For regular use</div>
          <div class="ps-plan-price">₹299 <small>/ month</small></div>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Unlimited active tests</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Unlimited responses</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>All question types incl. short answer</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Per-question result breakdown</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>CSV export of results</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary">Start Pro</a>
        </div>
      </div>
    </div>
    <p class="ps-note">Part of the psofts toolkit; see <a href="<?= BASE_PATH ?>/pricing">Pricing</a> for how it bundles with every other tool.</p>
  </div>
</section>

<section class="ps-section" aria-labelledby="otpFaq">
  <div class="container">
    <?php $ui['section_head']('FAQ', 'Common questions', '', 'otpFaq'); ?>

    <div class="ps-faq">
      <details open><summary>Do test-takers need a psofts account?</summary><p>No. Only you need an account to build and manage tests. Anyone with the shared link can take the test directly.</p></details>
      <details><summary>Is grading really automatic?</summary><p>MCQ and true/false questions are scored the moment they're submitted. Short-answer responses are saved next to the auto-graded score so you can review them yourself.</p></details>
      <details><summary>Can I reuse the same test for multiple groups?</summary><p>Yes. The same test link can be shared as many times as you like, and every attempt is tracked separately in your results dashboard.</p></details>
      <details><summary>How many people can take the same test?</summary><p>Share the link with as many people as you need; every attempt shows up as its own row in your results dashboard. The Free plan counts up to 50 responses per test.</p></details>
      <details><summary>Can I edit a test after publishing it?</summary><p>Yes, though we'd recommend only fixing typos or correct-answer mistakes once people have started responding. Changing questions midway makes it harder to compare scores fairly.</p></details>
    </div>
  </div>
</section>
<?php $this->stop(); ?>

