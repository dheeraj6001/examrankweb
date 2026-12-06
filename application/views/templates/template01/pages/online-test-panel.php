<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Online Test Panel<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $features = [['id' => 'question-bank', 'icon' => 'bi-journal-plus', 'tag' => 'Question bank', 'title' => 'Build question banks fast', 'text' => 'Add MCQs, multi-select, fill-in-the-blank, numerical and subjective questions from one editor, then reuse them across as many tests as you like.', 'checks' => ['One editor for every question type', 'Reuse questions across any number of tests', 'Bulk import from Word or PDF papers'], 'tiles' => [['bi-ui-radios', 'blue', 'MCQ'], ['bi-ui-checks', 'violet', 'Multi-select'], ['bi-input-cursor-text', 'green', 'Fill in the blank'], ['bi-123', 'amber', 'Numerical'], ['bi-textarea-t', 'rose', 'Subjective'], ['bi-file-earmark-arrow-up', 'cyan', 'Import Word / PDF']]], ['id' => 'question-types', 'icon' => 'bi-sliders', 'tag' => 'Marks &amp; structure', 'title' => 'Every question type in one test', 'text' => 'Mix single-answer, multi-answer, true/false and numerical questions in the same test, and group them by subject and topic so you can build a fresh paper in a couple of clicks.', 'checks' => ['Marks and negative marking per question', 'Difficulty level on every question', 'Subject and topic grouping'], 'tiles' => [['bi-plus-slash-minus', 'green', '+4 / −1 marking'], ['bi-bar-chart-steps', 'amber', 'Easy · Medium · Hard'], ['bi-folder2', 'blue', 'Subjects'], ['bi-tags', 'violet', 'Topics']]], ['id' => 'integrity', 'icon' => 'bi-shield-check', 'tag' => 'Integrity', 'title' => 'Keep every test honest', 'text' => 'Lock the browser during the exam, shuffle question and option order for each candidate, and flag tab-switching or copy-paste attempts automatically.', 'checks' => ['Browser lock during the exam', 'Randomized question and option order', 'Automatic tab-switch and copy-paste alerts'], 'tiles' => [['bi-lock', 'rose', 'Browser lock'], ['bi-shuffle', 'blue', 'Shuffled order'], ['bi-window-stack', 'amber', 'Tab-switch alerts'], ['bi-clipboard-x', 'violet', 'Copy-paste alerts']]], ['id' => 'results', 'icon' => 'bi-lightning-charge', 'tag' => 'Instant results', 'title' => 'Results the moment the test ends', 'text' => 'As soon as a candidate submits, scoring, ranking and a subject-wise breakdown are ready — no manual checking and no waiting for a batch job.', 'checks' => ['Automatic scoring on submit', 'Instant rank among all candidates', 'Subject-wise performance breakdown'], 'mock' => 'results'], ['id' => 'branding', 'icon' => 'bi-globe2', 'tag' => 'Your brand', 'title' => 'Your own branded test domain', 'text' => 'Run the panel on your own subdomain with your logo and colors, so every candidate sees your institute\'s branding — not ours.', 'checks' => ['Your own subdomain', 'Your logo and brand colors', 'A consistent experience for every candidate'], 'mock' => 'domain']]; ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-ui-checks-grid"></i> Online Test Panel</span>
            <h1 class="erp-title">One online test panel to <span>build, run &amp; grade</span> every exam</h1>
            <p class="erp-sub">The core exam engine behind ExamRankers — create question banks, schedule tests, and get results the moment a candidate submits.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
            <nav class="erp-jump" aria-label="Jump to a capability">
                <?php foreach ($features as $f): ?>
                <a href="#<?= e($f['id']) ?>"><i class="bi <?= e($f['icon']) ?>"></i> <?= $f['tag'] ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <?php $list1 = $features; foreach ($list1 as $i1 => $f): $loop1 = $this->loop($i1, $list1); ?>
    <section class="erp-split" id="<?= e($f['id']) ?>">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 <?= e((($loop1['index'] % 2 == 0) ? 'order-lg-2' : '')) ?>">
                    <div class="erp-visual">
                        <?php if (!empty($f['tiles'])): ?>
                        <div class="erp-tiles">
                            <?php foreach ($f['tiles'] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                        <?php elseif (($f['mock'] == 'results')): ?>
                        <div class="erp-mock" aria-hidden="true">
                            <div class="erp-mock-head">Result <small><i class="bi bi-check-circle-fill text-success"></i> Submitted just now</small></div>
                            <div class="erp-mock-body">
                                <div class="erp-stat"><span>Score</span><strong>168 / 200</strong></div>
                                <div class="erp-stat"><span>Rank</span><strong>#12 of 480</strong></div>
                                <?php foreach ([['Physics', 88], ['Chemistry', 76], ['Mathematics', 92]] as [$subject, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($subject) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php elseif (($f['mock'] == 'domain')): ?>
                        <div class="erp-mock" aria-hidden="true">
                            <div class="erp-url">
                                <span class="dots"><i></i><i></i><i></i></span>
                                <span class="addr"><i class="bi bi-lock-fill"></i>tests.yourinstitute.com</span>
                            </div>
                            <div class="erp-mock-body">
                                <div class="erp-brand">
                                    <span class="logo">YI</span>
                                    <div><strong>Your Institute</strong><small>Online test portal</small></div>
                                </div>
                                <div class="erp-stat"><span>Mock Test 4 · 90 min</span></div>
                                <span class="erp-btn erp-brand-btn">Start test</span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="erp-split-text">
                        <span class="erp-eyebrow"><i class="bi <?= e($f['icon']) ?> me-1"></i><?= $f['tag'] ?></span>
                        <h2><?= e($f['title']) ?></h2>
                        <p><?= e($f['text']) ?></p>
                        <ul class="erp-checks">
                            <?php foreach ($f['checks'] as $c): ?>
                            <li><i class="bi bi-check-circle-fill"></i><?= e($c) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

    <section class="erp-section">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>Ready to run your next test?</h2>
                    <p>Set up your question bank once and reuse it for every batch, every year.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Talk to us <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>