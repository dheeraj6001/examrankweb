<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>LMS Software<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-journal-bookmark"></i> LMS Software</span>
            <h1 class="erp-title">Customisable LMS software <span>with built-in assessments</span></h1>
            <p class="erp-sub">Custom-branded learning paths, gamified progress and built-in monetization — an LMS shaped around the way you teach and sell courses.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#features" class="erp-btn erp-btn-ghost">Explore features</a>
            </div>
        </div>
    </section>

    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Customizable learning paths</span>
                <h2>Make the LMS your own</h2>
                <p>Your brand, your reports and a learning path designed for every student.</p>
            </div>
            <?php $custom = [['bi-palette', 'violet', 'Custom branding', 'Personalize your LMS with your own logo, colors and branding for a unique experience.'], ['bi-signpost-split', 'amber', 'Tailored learning paths', 'Empower educators to design individualized learning pathways for each student.'], ['bi-file-earmark-bar-graph', 'blue', 'Customizable reports', 'Generate reports for a single tenant, multiple tenants, or all tenants with ease.']]; ?>
            <div class="row g-4">
                <?php foreach ($custom as [$icon, $color, $title, $text]): ?>
                <div class="col-md-4">
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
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
                <span class="erp-eyebrow">Integrations</span>
                <h2>Unlock success through integration</h2>
                <p>Keep learners motivated, earn from your courses and see exactly how both are going.</p>
            </div>
            <?php $integrations = [['bi-trophy', 'amber', 'Gamification', 'Boost engagement with progress bars, leaderboards and achievement badges.'], ['bi-credit-card', 'green', 'Monetization', 'Integrate payment systems, paid certifications, discounts, subscriptions and coupons.'], ['bi-graph-up-arrow', 'cyan', 'Analytics &amp; insights', 'Track learning progress with detailed reports, graphs, charts and financial insights.']]; ?>
            <div class="row g-4">
                <?php foreach ($integrations as [$icon, $color, $title, $text]): ?>
                <div class="col-md-4">
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-icon-lg erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= $title ?></h3>
                        <p class="mb-0"><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>