<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Online Learning<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-laptop"></i> Online Learning</span>
            <h1 class="erp-title">An online learning platform with <span>live classes and tests</span></h1>
            <p class="erp-sub">Empowering connections, courses and certifications — live classes, study materials and AI-proctored assessments in one platform.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#features" class="erp-btn erp-btn-ghost">Explore features</a>
            </div>
        </div>
    </section>

    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why learners love it</span>
                <h2>Learning that fits around life</h2>
            </div>
            <?php $basics = [['bi-phone', 'blue', 'Learning at your fingertips', 'On-demand resources for an optimised learning experience — anytime, anywhere.'], ['bi-people', 'violet', 'Seamless engagement', 'Social walls and peer discussions — like, share, discuss and interact effortlessly.'], ['bi-calendar2-week', 'amber', 'Flexible learning', 'Study at your own convenience, on your own schedule.'], ['bi-award', 'green', 'Analytics &amp; certification', 'Track performance and follow leaderboard rankings on the way to certification.']]; ?>
            <div class="row g-4">
                <?php foreach ($basics as [$icon, $color, $title, $text]): ?>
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

    <section class="erp-split erp-section-alt">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="erp-visual" style="background:#fff;">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>crscreate.webp" alt="Creating an online course on ExamRankers">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="erp-split-text">
                        <span class="erp-eyebrow"><i class="bi bi-collection-play me-1"></i>Course creation</span>
                        <h2>Effortless course creation</h2>
                        <p>Build structured courses from ready-made blocks and guide learners through them at the right pace.</p>
                        <ul class="erp-checks">
                            <li><i class="bi bi-check-circle-fill"></i><span><strong>Modular content blocks</strong> — organise lessons, quizzes, videos and assignments into modules.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span><strong>Scheduling &amp; drip content</strong> — release lessons on a timed learning path.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span><strong>Built-in assessments</strong> — quizzes and tests with auto-grading, feedback and analytics.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span><strong>Mobile-optimised</strong> — learners can access content on any device.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-split">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="erp-visual">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-person-lines-fill', 'blue', 'Student management'], ['bi-broadcast', 'rose', 'Live streaming'], ['bi-folder2-open', 'amber', 'Study materials'], ['bi-clipboard-check', 'green', 'Assessments &amp; tests'], ['bi-chat-square-heart', 'violet', 'Feedback system'], ['bi-shield-lock', 'cyan', 'Screenshot protection']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= $label ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="erp-split-text">
                        <span class="erp-eyebrow"><i class="bi bi-trophy me-1"></i>Best-in-class</span>
                        <h2>Engaging virtual classrooms</h2>
                        <p>Everything a class needs to learn together online — with the tools to manage learners, stream live and keep them motivated.</p>
                        <ul class="erp-checks">
                            <li><i class="bi bi-check-circle-fill"></i>Share topic-based quizzes and study materials</li>
                            <li><i class="bi bi-check-circle-fill"></i>Motivate learners with rewards and certifications</li>
                            <li><i class="bi bi-check-circle-fill"></i>Secure access on web, Android and iOS</li>
                            <li><i class="bi bi-check-circle-fill"></i>Built-in protection against screenshots and screen recording</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Elite learning</span>
                <h2>Live classes &amp; AI-proctored assessments</h2>
            </div>
            <?php $elite = [['bi-camera-video', 'blue', 'Two-way teacher-student interaction', 'Live classes through Zoom, interactive whiteboards, and recorded sessions learners can revisit any time.'], ['bi-shield-check', 'rose', 'Holistic assessments with AI proctoring', 'AI-powered cheating prevention, auto and remote proctoring, and AI analysis that flags at-risk students.'], ['bi-controller', 'amber', 'Gamification &amp; engagement', 'Badges, points, leaderboards and rewards that make learning fun.'], ['bi-cloud-arrow-up', 'green', 'Unlimited content hosting', 'Store videos, audio, PDFs and lecture notes, and embed third-party content like YouTube.']]; ?>
            <div class="row g-5">
                <?php foreach ($elite as [$icon, $color, $title, $text]): ?>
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

    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Reports</span>
                <h2>Comprehensive reports &amp; tracking</h2>
                <p>The right numbers for everyone — learners see how they're doing, admins see the whole picture.</p>
            </div>
            <?php $reports = [['bi-mortarboard', 'blue', 'For students', ['Solution reports', 'Question reports', 'Candidate performance reports']], ['bi-speedometer2', 'violet', 'For admins', ['Test and attendance reports', 'Event summaries and admit card logs', 'Subjective evaluation reports']]]; ?>
            <div class="row g-4 justify-content-center">
                <?php foreach ($reports as [$icon, $color, $title, $items]): ?>
                <div class="col-md-6 col-lg-5">
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <ul class="erp-checks mt-1">
                            <?php foreach ($items as $item): ?>
                            <li><i class="bi bi-check-circle-fill"></i><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-closing">
                <h2>Start teaching online with ExamRankers</h2>
                <p>Courses, live classes, assessments and reports — everything you need to run online learning, in one place.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Get started with ExamRankers <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>