<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Products<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-grid-3x3-gap-fill"></i> Products</span>
            <h1 class="erp-title">One Platform, <span>Many Ways to Assess</span></h1>
            <p class="erp-sub">Every product below runs on the same Online Test Panel engine — pick the one that matches what you're testing for.</p>
        </div>
    </section>

    <section class="erp-body">
        <div class="container">
            <a href="<?= BASE_PATH ?>/online-test-panel" class="erp-featured">
                <div class="erp-featured-main">
                    <span class="erp-icon erp-icon-lg erp-c-blue"><i class="bi bi-ui-checks-grid"></i></span>
                    <div>
                        <span class="erp-tag">The core engine</span>
                        <h2>Online Test Panel</h2>
                        <p>Build question banks, schedule exams, and grade automatically — the core engine behind every product on this page.</p>
                        <ul class="erp-chips">
                            <li><i class="bi bi-collection"></i> Question bank</li>
                            <li><i class="bi bi-calendar-check"></i> Scheduling</li>
                            <li><i class="bi bi-lightning-charge"></i> Auto-grading</li>
                            <li><i class="bi bi-bar-chart-line"></i> Instant results</li>
                        </ul>
                    </div>
                </div>
                <span class="erp-featured-cta">Explore <i class="bi bi-arrow-right"></i></span>
            </a>

            <h2 class="erp-section-title">Built on the same engine</h2>

            <?php $products = [['/aptitude-tests', 'bi-lightbulb', 'violet', 'Aptitude Tests', 'Screen candidates on logical reasoning, numerical ability, and problem-solving before you ever schedule an interview.'], ['/psychometric', 'bi-bullseye', 'rose', 'Psychometric Test', 'Go beyond right-and-wrong answers to understand personality, aptitude, and behavioural fit.'], ['/recruitment-assessment', 'bi-briefcase', 'amber', 'Recruitment Assessment', 'Filter large applicant pools with role-specific tests before your team spends a single hour interviewing.'], ['/technical-assessment', 'bi-code-slash', 'cyan', 'Technical Assessment', 'Evaluate coding, tools, and role-specific technical skills with structured, scored assessments.'], ['/employee-training', 'bi-graph-up-arrow', 'green', 'Employee Training', 'Pair training modules with quizzes to track how well new material is actually landing with your team.'], ['/teaching-app', 'bi-easel', 'blue', 'Teaching App', 'Give instructors a single place to publish lessons, assign tests, and track class-wide progress.'], ['/lms-software', 'bi-journal-bookmark', 'indigo', 'LMS Software', 'Custom-branded learning paths, gamified progress, and built-in monetization for course creators.'], ['/question-qr-codes', 'bi-qr-code', 'teal', 'Question QR Codes', 'Every question in your bank gets its own QR code — scan it from a printed paper to open the question instantly.']]; ?>
            <div class="row g-4">
                <?php foreach ($products as [$href, $icon, $color, $title, $text]): ?>
                <div class="col-sm-6 col-lg-3">
                    <a href="<?= e($this->url($href)) ?>" class="erp-card">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                        <span class="erp-link">Explore <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>