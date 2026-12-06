<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Recruitment Assessment<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-briefcase"></i> Recruitment Assessment</span>
            <h1 class="erp-title">Recruitment assessment software for <span>better hiring decisions</span></h1>
            <p class="erp-sub">Hire smarter, faster and more efficiently — filter large applicant pools with role-specific tests before your team spends a single hour interviewing.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#features" class="erp-btn erp-btn-ghost">Explore features</a>
            </div>
        </div>
    </section>

    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why choose it</span>
                <h2>Everything you need to hire the right people</h2>
                <p>From first screening to final decision, every step is structured, measurable and secure.</p>
            </div>
            <?php $reasons = [['bi-clipboard-check', 'blue', 'Skill-based assessments', 'Test candidates on real-world job scenarios with customized assessments covering technical, cognitive and behavioral skills.'], ['bi-stars', 'violet', 'AI-powered screening', 'Automate resume shortlisting and screening, and surface top talent with intelligent scoring and ranking.'], ['bi-bullseye', 'rose', 'Pre-employment testing', 'Run aptitude, psychometric and role-specific tests, with structured evaluations that reduce hiring bias.'], ['bi-camera-video', 'cyan', 'Video interviews &amp; proctoring', 'Live and recorded video interviews for remote hiring, with AI-powered proctoring to protect test integrity.'], ['bi-bar-chart-line', 'green', 'Data-driven decisions', 'Detailed performance reports for every candidate, and real-time dashboards to compare applicants.'], ['bi-shield-lock', 'amber', 'Secure &amp; scalable', 'A secure platform with cheating prevention, built for startups, enterprises and bulk hiring alike.']]; ?>
            <div class="row g-4">
                <?php foreach ($reasons as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-4">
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
            <div class="erp-closing">
                <h2>Optimize your hiring process today</h2>
                <p>Strengthen your recruitment strategy with seamless, tech-driven assessments and build a high-performing team effortlessly.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Get started now <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>