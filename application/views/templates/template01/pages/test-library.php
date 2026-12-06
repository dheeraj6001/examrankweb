<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Test Library<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-collection"></i> Test Library</span>
            <h1 class="erp-title">A test library of <span>ready-made skill assessments</span></h1>
            <p class="erp-sub">Explore a collection of tests and assessments designed to help you measure skills, knowledge and performance.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#categories" class="erp-btn erp-btn-ghost">Browse categories</a>
            </div>
        </div>
    </section>

    <section class="erp-section" id="categories">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Categories of tests</span>
                <h2>A test for every goal</h2>
                <p>From hiring and skill checks to exam preparation — pick the kind of assessment you need.</p>
            </div>
            <?php $categories = [['bi-tools', 'blue', 'Skill assessments', 'Evaluate proficiency in a wide range of professional and technical skills.', '/skill-based-assessments'], ['bi-lightbulb', 'violet', 'Aptitude tests', 'Measure cognitive abilities and problem-solving skills.', '/aptitude-tests'], ['bi-person-bounding-box', 'rose', 'Personality tests', 'Gain insights into personality traits and work style.', '/psychometric'], ['bi-patch-check', 'amber', 'Certification exams', 'Prepare for industry-recognized certifications.', ''], ['bi-journal-text', 'green', 'Practice tests', 'Take mock exams to sharpen your preparation.', '']]; ?>
            <div class="row g-4 justify-content-center">
                <?php foreach ($categories as [$icon, $color, $title, $text, $href]): ?>
                <div class="col-md-6 col-lg-4">
                    <?php if (!empty($href)): ?>
                    <a href="<?= e($this->url($href)) ?>" class="erp-card">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                        <span class="erp-link">Learn more <i class="bi bi-arrow-right"></i></span>
                    </a>
                    <?php else: ?>
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p class="mb-0"><?= e($text) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">How it works</span>
                <h2>From first test to better skills</h2>
            </div>
            <?php $steps = [['Browse tests', 'Choose from a variety of available assessments.'], ['Take a test', 'Follow the instructions and complete the test online.'], ['Review results', 'Get instant feedback and detailed reports.'], ['Improve skills', 'Use the insights to build your knowledge and abilities.']]; ?>
            <div class="row g-4 erp-steps">
                <?php $list1 = $steps; foreach ($list1 as $i1 => [$title, $text]): $loop1 = $this->loop($i1, $list1); ?>
                <div class="col-md-6 col-lg-3">
                    <div class="erp-step">
                        <span class="erp-step-num"><?= e($loop1['index']) ?></span>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-closing">
                <h2>Start testing today</h2>
                <p>Sign up and begin your testing journey. Need help? Contact our support team at <a href="mailto:<?= e($er_brand['email']) ?>"><?= e($er_brand['email']) ?></a>.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Get started <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>