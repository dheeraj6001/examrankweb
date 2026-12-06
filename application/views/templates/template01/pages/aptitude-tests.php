<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Aptitude Tests<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-lightbulb"></i> Aptitude Tests</span>
            <h1 class="erp-title">Online aptitude tests that assess the <span>core abilities</span> of your candidates</h1>
            <p class="erp-sub">Screen candidates on logical reasoning, numerical ability and problem-solving before you ever schedule an interview.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#features" class="erp-btn erp-btn-ghost">Explore features</a>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why choose it</span>
                <h2>Hire for potential, not just qualifications</h2>
                <p>Aptitude tests measure a candidate's natural abilities — problem-solving, logical reasoning, numerical and verbal skills — to find people with the right mindset for the job.</p>
            </div>
            <?php $reasons = [['bi-cpu', 'violet', 'Assess cognitive ability', 'Measure logical reasoning, analytical thinking, numerical skills and pattern recognition, and find people who adapt fast.'], ['bi-lightning-charge', 'amber', 'Speed up recruitment', 'Automated testing evaluates a large pool of candidates quickly, with minimal effort and consistent results.'], ['bi-bullseye', 'rose', 'Predict job success', 'See how candidates will perform in real-world scenarios and hire people capable of long-term success.'], ['bi-patch-check', 'blue', 'Fair &amp; objective', 'A level playing field for every candidate — data-driven decisions instead of subjective opinions.']]; ?>
            <div class="row g-4">
                <?php foreach ($reasons as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= $title ?></h3>
                        <p class="mb-0"><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">How it works</span>
                <h2>From test selection to shortlist</h2>
            </div>
            <?php $steps = [['Select the right test', 'Choose pre-built tests for the role — numerical, logical, verbal and abstract reasoning.'], ['Administer the test', 'Candidates take it online on any device, with custom time limits and difficulty for the role.'], ['Review results &amp; reports', 'Scores, performance analytics and strengths and weaknesses, with side-by-side candidate comparison.'], ['Make data-driven decisions', 'Confidently shortlist the applicants with the potential to succeed in the position.']]; ?>
            <div class="row g-4 erp-steps">
                <?php $list1 = $steps; foreach ($list1 as $i1 => [$title, $text]): $loop1 = $this->loop($i1, $list1); ?>
                <div class="col-md-6 col-lg-3">
                    <div class="erp-step">
                        <span class="erp-step-num"><?= e($loop1['index']) ?></span>
                        <h3><?= $title ?></h3>
                        <p><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Key features</span>
                <h2>Everything you need to test aptitude</h2>
            </div>
            <?php $features = [['bi-grid-3x3-gap', 'blue', 'Wide range of test types', 'Verbal and numerical reasoning, abstract thinking, spatial awareness and more.'], ['bi-bar-chart-line', 'cyan', 'Real-time analytics', 'Instant results with visual graphs, overall performance tracking and key strengths and gaps.'], ['bi-sliders', 'amber', 'Customizable assessments', 'Tailor tests to specific roles or industries, with adjustable difficulty and time limits.'], ['bi-shield-lock', 'rose', 'Secure &amp; fair testing', 'Anti-cheating features and secure test environments give every candidate a standardized, unbiased evaluation.'], ['bi-globe2', 'green', 'Global reach', 'Test candidates anywhere in the world, with multilingual support and access from any device.']]; ?>
            <div class="row g-5 justify-content-center">
                <?php foreach ($features as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="erp-feature">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <div>
                            <h3><?= $title ?></h3>
                            <p><?= e($text) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-closing">
                <h2>Streamline your hiring with aptitude testing</h2>
                <p>Hiring the right people starts with assessing their natural abilities. Evaluate candidates with confidence and pick those most likely to thrive — get started today and discover the best talent.</p>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>