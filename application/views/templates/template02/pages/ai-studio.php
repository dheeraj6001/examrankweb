<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>AI Content Studio for Educators<?php $this->stop(); ?>


<?php $this->start('extra_css'); ?>

<style>
  /* ---------- AI Studio page (layout modelled on a content-to-learning flow) ---------- */
  .as-flow { position: relative; background: #fff; border: 1px solid var(--ps-line); border-radius: 22px; box-shadow: var(--ps-shadow-lg); overflow: hidden; }
  .as-flow-bar { display: flex; align-items: center; gap: 6px; padding: 12px 16px; border-bottom: 1px solid var(--ps-line); background: var(--ps-soft); }
  .as-flow-bar i { width: 10px; height: 10px; border-radius: 50%; background: #e2e8f0; }
  .as-flow-bar span { margin-left: 10px; font-size: .8rem; font-weight: 500; color: var(--ps-muted); }
  .as-flow-body { display: grid; grid-template-columns: 1fr auto 1fr auto 1fr; gap: 10px; align-items: stretch; padding: 22px; }
  .as-col h4 { font-family: var(--ps-font); font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--ps-muted); margin-bottom: 10px; }
  .as-pill { display: flex; align-items: center; gap: 8px; padding: 8px 10px; margin-bottom: 8px; border-radius: 10px; border: 1px solid var(--ps-line); font-size: .8rem; font-weight: 500; color: var(--ps-ink); background: #fff; }
  .as-pill i { width: 16px; text-align: center; color: var(--c, var(--ps-primary)); }
  .as-pill.on { border-color: #c7d2fe; background: var(--ps-tint); }
  .as-arrow { display: flex; align-items: center; color: #c7d2fe; font-size: 1.1rem; }
  .as-flow-foot { display: flex; align-items: center; gap: 10px; padding: 14px 22px; border-top: 1px solid var(--ps-line); font-size: .84rem; color: var(--ps-muted); }
  .as-flow-foot .bar { flex: 1; height: 6px; border-radius: 99px; background: var(--ps-line); overflow: hidden; }
  .as-flow-foot .bar::after { content: ""; display: block; width: 72%; height: 100%; background: var(--ps-grad); border-radius: inherit; animation: as-fill 3s ease-in-out infinite alternate; }
  @keyframes as-fill { from { width: 18%; } to { width: 100%; } }
  @media (prefers-reduced-motion: reduce) { .as-flow-foot .bar::after { animation: none; } }
  @media (max-width: 575.98px) {
    .as-flow-body { grid-template-columns: 1fr; }
    .as-arrow { justify-content: center; transform: rotate(90deg); }
  }

  .as-product { height: 100%; padding: 34px; border-radius: 24px; border: 1px solid var(--ps-line); background: #fff; }
  .as-product.dark { background: var(--ps-dark); border-color: var(--ps-dark); color: rgb(255 255 255 / .78); }
  .as-product.dark h3, .as-product.dark .ps-checks li { color: #fff; }
  .as-product.dark .ps-eyebrow { color: #c4b5fd; }
  .as-product h3 { font-size: 1.6rem; font-weight: 700; margin-bottom: 12px; }
  .as-product .ps-checks { margin: 20px 0 26px; }

  .as-io { display: grid; grid-template-columns: 1fr auto 1fr; gap: 24px; align-items: center; }
  .as-io-box { padding: 26px; border-radius: 20px; background: #fff; border: 1px solid var(--ps-line); }
  .as-io-box h3 { font-family: var(--ps-font); font-size: 1rem; font-weight: 700; margin-bottom: 16px; }
  .as-tags { display: flex; flex-wrap: wrap; gap: 8px; }
  .as-tags span { display: inline-flex; align-items: center; gap: 7px; padding: 7px 12px; border-radius: 999px; background: var(--ps-soft); border: 1px solid var(--ps-line); font-size: .84rem; font-weight: 500; color: var(--ps-ink); }
  .as-tags i { color: var(--ps-primary); }
  .as-core { width: 128px; height: 128px; border-radius: 32px; background: var(--ps-grad); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; font-weight: 700; font-size: .85rem; box-shadow: 0 20px 40px -12px rgb(99 102 241 / .6); text-align: center; }
  .as-core i { font-size: 1.8rem; }
  @media (max-width: 767.98px) { .as-io { grid-template-columns: 1fr; } .as-core { margin: 0 auto; } }

  .as-stage { height: 100%; padding: 30px; border-radius: 24px; background: #fff; border: 1px solid var(--ps-line); display: flex; flex-direction: column; }
  .as-stage-tag { display: inline-flex; align-self: flex-start; padding: 5px 12px; border-radius: 999px; background: var(--ps-tint); color: var(--ps-primary); font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-bottom: 16px; }
  .as-stage h3 { font-size: 1.45rem; font-weight: 700; }
  .as-stage p { color: var(--ps-muted); }
  .as-stage-demo { margin-top: auto; padding-top: 18px; }
  .as-q { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid var(--ps-line); border-radius: 12px; margin-bottom: 8px; font-size: .82rem; color: var(--ps-ink); }
  .as-q b { flex-shrink: 0; padding: 2px 8px; border-radius: 6px; font-size: .7rem; background: var(--c); color: #fff; }
  .as-q span { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .as-q em { font-style: normal; font-size: .72rem; color: #16a34a; font-weight: 500; }

  .as-principle { border-radius: 28px; padding: clamp(32px, 5vw, 60px); background: linear-gradient(135deg, #eef2ff, #faf5ff); border: 1px solid #e0e7ff; }
  .as-principle blockquote { font-family: var(--ps-display); font-size: clamp(1.5rem, 3vw, 2.2rem); font-weight: 700; color: var(--ps-ink); line-height: 1.2; margin: 0 0 14px; }
  .as-modes { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
  .as-mode { padding: 16px; border-radius: 14px; background: #fff; border: 1px solid var(--ps-line); }
  .as-mode.pick { border-color: var(--ps-primary); box-shadow: 0 0 0 3px rgb(91 80 230 / .12); }
  .as-mode strong { display: block; color: var(--ps-ink); font-size: .92rem; margin-bottom: 2px; }
  .as-mode small { color: var(--ps-muted); }
  .as-mode .rec { float: right; font-size: .66rem; font-weight: 700; text-transform: uppercase; color: var(--ps-primary); }
</style>
<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<!-- ============ HERO ============ -->
<section class="ps-hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="ps-chip"><span class="dot"></span>AI Content Studio for educators</span>
        <h1>Turn your content into <span class="ps-grad-text">ready-to-run tests</span></h1>
        <p class="ps-lead-text">Upload your notes, PDFs or chapters. psofts AI turns them into questions, organises them into a question bank and publishes them as online tests your students can take from one link.</p>
        <div class="ps-hero-ctas">
          <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary ps-btn-lg">Start free <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
          <a href="<?= BASE_PATH ?>/contact-us" class="ps-btn ps-btn-ghost ps-btn-lg" data-demo-popup>Book a demo</a>
        </div>
        <div class="ps-hero-proof">
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>No credit card</span>
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>You review every question</span>
          <span><i class="fas fa-circle-check" aria-hidden="true"></i>Maths &amp; formulas supported</span>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="as-flow" aria-hidden="true">
          <div class="as-flow-bar"><i></i><i></i><i></i><span>AI Studio · Chapter 4 – Laws of Motion.pdf</span></div>
          <div class="as-flow-body">
            <div class="as-col">
              <h4>Source</h4>
              <div class="as-pill on" style="--c:#ef4444"><i class="fas fa-file-pdf"></i>PDF</div>
              <div class="as-pill" style="--c:#0ea5e9"><i class="fas fa-image"></i>Images</div>
              <div class="as-pill" style="--c:#f59e0b"><i class="fas fa-align-left"></i>Topic / notes</div>
            </div>
            <div class="as-arrow"><i class="fas fa-arrow-right"></i></div>
            <div class="as-col">
              <h4>Generate</h4>
              <div class="as-pill on"><i class="fas fa-list-ol"></i>MCQs</div>
              <div class="as-pill"><i class="fas fa-lightbulb"></i>Solutions</div>
              <div class="as-pill"><i class="fas fa-layer-group"></i>Difficulty mix</div>
            </div>
            <div class="as-arrow"><i class="fas fa-arrow-right"></i></div>
            <div class="as-col">
              <h4>Publish</h4>
              <div class="as-pill on" style="--c:#8b5cf6"><i class="fas fa-clipboard-question"></i>Online test</div>
              <div class="as-pill" style="--c:#10b981"><i class="fas fa-database"></i>Question bank</div>
              <div class="as-pill" style="--c:#6366f1"><i class="fas fa-link"></i>Share link</div>
            </div>
          </div>
          <div class="as-flow-foot"><i class="fas fa-wand-magic-sparkles" style="color:var(--ps-primary)"></i>Generating 25 questions<div class="bar"></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TWO EXPERIENCES ============ -->
<section class="ps-section" aria-labelledby="productsTitle">
  <div class="container">
    <?php $ui['section_head']('One content engine', 'Two experiences, built on the same content', 'What teachers create becomes what students practise, with no copy-pasting between tools.', 'productsTitle'); ?>

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="as-product">
          <div class="ps-eyebrow"><i class="fas fa-chalkboard-user" aria-hidden="true"></i> For teachers</div>
          <h3>Teachers' Co-Pilot</h3>
          <p>Turn a PDF, a page of notes or a topic name into classroom-ready questions in minutes, then keep them in one searchable bank.</p>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>AI question generation from PDFs and topics</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Edit, approve and tag before anything is saved</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Question bank by subject, chapter and difficulty</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Maths and science formulas rendered properly</li>
          </ul>
          <a href="<?= BASE_PATH ?>/signup" class="ps-link-arrow">Try the Co-Pilot <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="as-product dark">
          <div class="ps-eyebrow"><i class="fas fa-user-graduate" aria-hidden="true"></i> For students</div>
          <h3>Practice &amp; Test Portal</h3>
          <p>Students open one link and take the test on any device. Results are graded automatically so they know exactly what to revise.</p>
          <ul class="ps-checks">
            <li><i class="fas fa-check" aria-hidden="true"></i>Timed online tests from a single link</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Instant, auto-graded results</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>Solutions to review after the test</li>
            <li><i class="fas fa-check" aria-hidden="true"></i>eBooks library for revision</li>
          </ul>
          <a href="<?= BASE_PATH ?>/online-test-panel" class="ps-btn ps-btn-light">See the test maker <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ INPUTS / OUTPUTS ============ -->
<section class="ps-section ps-soft" aria-labelledby="ioTitle">
  <div class="container">
    <?php $ui['section_head']('Fits your workflow', 'Bring the content you already have', '', 'ioTitle'); ?>

    <div class="as-io">
      <div class="as-io-box">
        <h3>What goes in</h3>
        <div class="as-tags">
          <span><i class="fas fa-file-pdf" aria-hidden="true"></i>PDF chapters</span>
          <span><i class="fas fa-image" aria-hidden="true"></i>Scanned pages</span>
          <span><i class="fas fa-note-sticky" aria-hidden="true"></i>Class notes</span>
          <span><i class="fas fa-hashtag" aria-hidden="true"></i>Topic names</span>
          <span><i class="fas fa-keyboard" aria-hidden="true"></i>Your own questions</span>
        </div>
      </div>
      <div class="as-core" aria-hidden="true"><i class="fas fa-brain"></i>psofts AI</div>
      <div class="as-io-box">
        <h3>What comes out</h3>
        <div class="as-tags">
          <span><i class="fas fa-clipboard-question" aria-hidden="true"></i>Online tests</span>
          <span><i class="fas fa-database" aria-hidden="true"></i>Question bank</span>
          <span><i class="fas fa-square-poll-vertical" aria-hidden="true"></i>Auto-graded results</span>
          <span><i class="fas fa-award" aria-hidden="true"></i>Certificates</span>
          <span><i class="fas fa-book-open" aria-hidden="true"></i>eBooks</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CREATE / ORGANIZE / EXECUTE ============ -->
<section class="ps-section" aria-labelledby="stagesTitle">
  <div class="container">
    <?php $ui['section_head']('How it works', 'Create. Organise. Execute.', 'Three steps from a chapter on your desk to a test in your students\' hands.', 'stagesTitle'); ?>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="as-stage">
          <span class="as-stage-tag">01 · Create</span>
          <h3>Generate from your source</h3>
          <p>Upload a PDF or type a topic, pick how many questions and the difficulty, and let the AI draft them with answers and solutions.</p>
          <div class="as-stage-demo" aria-hidden="true">
            <div class="as-pill on"><i class="fas fa-file-pdf" style="color:#ef4444"></i>Thermodynamics.pdf</div>
            <div class="as-pill"><i class="fas fa-sliders"></i>20 questions · Medium</div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="as-stage">
          <span class="as-stage-tag">02 · Organise</span>
          <h3>Review and build your bank</h3>
          <p>Check every question, edit what needs fixing and save the good ones to your question bank, tagged by subject and chapter.</p>
          <div class="as-stage-demo" aria-hidden="true">
            <div class="as-q" style="--c:#6366f1"><b>Physics</b><span>A body of mass 2 kg moves with…</span><em>Approved</em></div>
            <div class="as-q" style="--c:#10b981"><b>Biology</b><span>Which organelle is known as…</span><em>Approved</em></div>
            <div class="as-q" style="--c:#f59e0b"><b>Maths</b><span>If x² − 5x + 6 = 0, then…</span><em>Approved</em></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="as-stage">
          <span class="as-stage-tag">03 · Execute</span>
          <h3>Publish and track results</h3>
          <p>Pick questions from the bank, set the timer and marks, and share the test link. Scores come back graded, ready to review.</p>
          <div class="as-stage-demo" aria-hidden="true">
            <div class="as-pill on" style="--c:#8b5cf6"><i class="fas fa-link"></i>psofts.com/t/weekly-test-7</div>
            <div class="as-pill" style="--c:#16a34a"><i class="fas fa-square-poll-vertical"></i>42 submissions · avg 71%</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PRINCIPLE ============ -->
<section class="ps-section ps-section-sm" aria-labelledby="principleTitle">
  <div class="container">
    <div class="as-principle">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="ps-eyebrow">Our principle</div>
          <h2 class="visually-hidden" id="principleTitle">Our principle</h2>
          <blockquote>The AI drafts. <span class="ps-grad-text">The teacher decides.</span></blockquote>
          <p class="ps-lead-text mb-0">Nothing reaches your students until you have reviewed it. AI saves you the typing; your judgement keeps the quality.</p>
        </div>
        <div class="col-lg-6">
          <div class="as-modes" aria-hidden="true">
            <div class="as-mode pick"><span class="rec">Suggested</span><strong>Easy</strong><small>Recall and definitions</small></div>
            <div class="as-mode"><strong>Medium</strong><small>Apply a concept</small></div>
            <div class="as-mode"><strong>Hard</strong><small>Multi-step problems</small></div>
            <div class="as-mode"><strong>Mixed</strong><small>A balanced paper</small></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHO IT'S FOR ============ -->
<section class="ps-section ps-soft" aria-labelledby="audienceTitle">
  <div class="container">
    <?php $ui['section_head']('Who it\'s for', 'A clearer next step for everyone', '', 'audienceTitle'); ?>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-chalkboard-user" aria-hidden="true"></i></div>
          <h3>Educators</h3>
          <p>Go from a chapter to a finished test in one sitting, and reuse every question you approve next term.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-user-graduate" aria-hidden="true"></i></div>
          <h3>Students</h3>
          <p>Practise with tests built from what was actually taught in class, and see results and solutions right away.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="ps-card">
          <div class="ps-card-icon"><i class="fas fa-building-columns" aria-hidden="true"></i></div>
          <h3>Institutes &amp; coaching</h3>
          <p>One shared question bank for all your faculty, with tests, results, ID cards and certificates under your own brand.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="ps-section" aria-labelledby="faqTitle">
  <div class="container">
    <?php $ui['section_head']('FAQ', 'Questions educators ask', '', 'faqTitle'); ?>

    <div class="ps-faq">
      <details open><summary>What can I upload to generate questions?</summary><p>PDF chapters and notes work best. You can also just type a topic name and the number of questions you want.</p></details>
      <details><summary>Are AI questions saved automatically?</summary><p>No. Every generated question is shown to you first. You edit or discard it, and only the ones you approve are saved to your question bank.</p></details>
      <details><summary>Does it handle maths and science formulas?</summary><p>Yes. Formulas are written in LaTeX and rendered properly in the question bank and in the student's test.</p></details>
      <details><summary>How do students take the test?</summary><p>You share one link. Students open it in any browser, on a phone or a computer, and results are graded automatically.</p></details>
      <details><summary>Can I use it for my whole institute?</summary><p>Yes. <a href="<?= BASE_PATH ?>/contact-us" data-demo-popup>Talk to us</a> about team seats, a shared question bank and your own branding.</p></details>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="ps-section pt-0">
  <div class="container">
    <div class="ps-cta-band">
      <h2>See the teacher and student experience together</h2>
      <p>Create a free account and generate your first test in minutes, or book a short walkthrough with our team.</p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-light ps-btn-lg">Start free <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        <a href="<?= BASE_PATH ?>/contact-us" class="ps-btn ps-btn-outline-light ps-btn-lg" data-demo-popup>Book a demo</a>
      </div>
    </div>
  </div>
</section>
<?php $this->stop(); ?>

