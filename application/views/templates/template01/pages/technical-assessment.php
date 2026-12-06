<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Technical Assessment<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-code-slash"></i> Technical Assessment</span>
            <h1 class="erp-title">A technical assessment platform for the <span>skills that matter</span></h1>
            <p class="erp-sub">Test candidates on real-world, job-related tasks — so you see what they can actually do and hire the best technical talent.</p>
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
                <h2>A true reflection of a candidate's ability</h2>
                <p>Our assessments simulate the tasks candidates will face on the job, measuring technical skill and problem-solving the way it actually matters.</p>
            </div>
            <?php $reasons = [['bi-tools', 'blue', 'Assess real-world skills', 'Test practical knowledge of programming, development and engineering — coding, system design, debugging and problem-solving.'], ['bi-lightning-charge', 'amber', 'Fast &amp; scalable', 'Assess large numbers of candidates at once, with automated evaluation that stays accurate and thorough.'], ['bi-search', 'cyan', 'Detailed insights', 'Objective reports on code quality, logic and speed, benchmarked against industry standards or your own team.'], ['bi-ui-checks', 'violet', 'Flexible test formats', 'Coding challenges, multiple-choice questions, project tasks and case studies, tailored to each role.']]; ?>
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
                <h2>From test design to shortlist</h2>
            </div>
            <?php $steps = [['Create your assessment', 'Pick a pre-built technical test or customize one for the role, in Python, Java, JavaScript, C++ and many more.'], ['Test candidates', 'Candidates take the assessment on your chosen platform, as a timed challenge or a take-home project.'], ['Review detailed reports', 'Clear, easy-to-read evaluations with coding performance metrics and a skill-by-skill breakdown.'], ['Make data-driven decisions', 'Compare and shortlist candidates on their technical ability, and hire the best fit with confidence.']]; ?>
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

    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Key features</span>
                <h2>Built for technical hiring</h2>
            </div>
            <?php $features = [['bi-terminal', 'blue', 'Real-time coding environment', 'Candidates write, test and submit code in a live environment with instant feedback.'], ['bi-bar-chart-line', 'cyan', 'Advanced analytics', 'A deep dive into accuracy, efficiency, code quality and optimization for every candidate.'], ['bi-sliders', 'amber', 'Adjustable difficulty', 'Match the complexity of each assessment to the experience level the role needs.'], ['bi-shield-lock', 'rose', 'Secure &amp; fair testing', 'Proctoring features prevent cheating and keep every evaluation unbiased.'], ['bi-globe2', 'green', 'Scales to any hiring need', 'Hire across locations and departments, with multilingual support and global reach.']]; ?>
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
                <h2>Empower your hiring with technical assessments</h2>
                <p>Make sure candidates have the skills to succeed. Save time, reduce hiring risk and hire with confidence — start assessing today and build your dream team.</p>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>