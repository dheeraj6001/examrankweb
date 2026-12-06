<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Employee Training<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-graph-up-arrow"></i> Employee Training</span>
            <h1 class="erp-title">Employee training and assessment <span>that shows what landed</span></h1>
            <p class="erp-sub">Pair training modules with quizzes and assessments to see how well new material is actually landing with your team.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#features" class="erp-btn erp-btn-ghost">Explore features</a>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why invest in training</span>
                <h2>Unlock your team's full potential</h2>
                <p>Tailored, skill-building opportunities help employees grow in their roles, perform better and build a culture of continuous improvement, engagement and innovation.</p>
            </div>
            <?php $benefits = [['bi-bullseye', 'blue', 'Boost productivity &amp; performance', 'Give employees the latest tools, techniques and knowledge, and close the skill gaps that slow your team down.'], ['bi-person-up', 'green', 'Development &amp; retention', 'Offer real opportunities to learn and advance — happier employees stay longer, reducing turnover.'], ['bi-lightbulb', 'amber', 'Higher engagement', 'Employees with the right skills feel confident at work and stay committed to the company\'s goals.'], ['bi-shield-check', 'violet', 'Competitive advantage', 'Upskill with the latest technologies and methods so your organization stays agile, innovative and adaptable.']]; ?>
            <div class="row g-4">
                <?php foreach ($benefits as [$icon, $color, $title, $text]): ?>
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
                <h2>From program design to recognition</h2>
            </div>
            <?php $steps = [['Tailor your programs', 'Build training around your company\'s goals and your team\'s needs — technical, soft skills, leadership or compliance.'], ['Learn the flexible way', 'Online anytime, anywhere; live in-person sessions for hands-on learning; or a blend of both.'], ['Track progress &amp; impact', 'Real-time analytics and performance tracking show that goals are being met and training is paying off.'], ['Certify &amp; recognize', 'Reward completed training with certificates and badges, and showcase achievements to keep people learning.']]; ?>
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
                <h2>Everything you need to train at scale</h2>
            </div>
            <?php $features = [['bi-signpost-split', 'blue', 'Customized learning paths', 'Personalized learning journeys that target each employee\'s specific skill gaps and development goals.'], ['bi-bar-chart-line', 'cyan', 'Real-time analytics', 'Dashboards and performance metrics show training progress, engagement and how effective each program is.'], ['bi-collection', 'amber', 'Wide range of content', 'Courses on leadership, customer service, software tools, compliance, personal development and more — use our library or create your own.'], ['bi-clipboard-check', 'green', 'Skill-based training &amp; assessments', 'Role-specific training plus quizzes, assessments and practical challenges to check what\'s been retained.'], ['bi-globe2', 'violet', 'Accessible anytime, anywhere', 'A cloud-based platform that works on any device, so learning is always at your employees\' fingertips.'], ['bi-lock', 'rose', 'Secure &amp; scalable', 'Restricted access, encryption and custom permissions — scales from startups to large enterprises.']]; ?>
            <div class="row g-5">
                <?php foreach ($features as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6">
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
                <h2>Invest in your team's future</h2>
                <p>Training isn't just an investment in your employees — it's an investment in your company's success. Get started today and build a stronger, smarter workforce.</p>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>