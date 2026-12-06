<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Teaching App<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-easel"></i> Teaching App</span>
            <h1 class="erp-title">A teaching app for classes, lessons <span>and online tests</span></h1>
            <p class="erp-sub">An all-in-one platform to run your classroom, share lessons, assign tests and track every student's progress — for educators and learners alike.</p>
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
                <h2>Everything a classroom needs, in one place</h2>
                <p>Whether you're managing a class or learning in one, the Teaching App streamlines the whole process.</p>
            </div>
            <?php $reasons = [['bi-kanban', 'blue', 'Seamless classroom management', 'Organise your virtual or in-person classroom, assign lessons, track progress and keep students engaged — all in one place.'], ['bi-play-btn', 'violet', 'Interactive learning tools', 'Share videos, quizzes and assignments, with real-time feedback and collaboration built in.'], ['bi-signpost-split', 'amber', 'Personalised learning paths', 'Tailor lessons to each student\'s needs, give personalised recommendations and spot areas to improve.'], ['bi-chat-dots', 'cyan', 'Real-time communication', 'Live chats, discussion boards and messaging, plus shared spaces for group projects and assignments.'], ['bi-bar-chart-line', 'green', 'Performance tracking', 'Detailed analytics and easy-to-read reports show trends, strengths and where each student needs help.'], ['bi-shield-check', 'rose', 'Secure &amp; easy to use', 'A safe environment for teachers and students, with an interface anyone can use regardless of tech skills.']]; ?>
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
            <div class="erp-head">
                <span class="erp-eyebrow">How it works</span>
                <h2>From setup to results in four steps</h2>
            </div>
            <?php $steps = [['Create your class', 'Add students, upload resources and organise lessons and assignments into sections or subjects.'], ['Engage your students', 'Keep them involved with live streaming, quizzes, discussions and polls, and assign homework with automatic grading.'], ['Monitor progress', 'Detailed reports and analytics show who needs extra support and who\'s ready for more.'], ['Give feedback &amp; collaborate', 'Instant feedback on assignments and quizzes, plus shared documents, forums and chat for group work.']]; ?>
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
                <h2>Built for how teachers actually teach</h2>
            </div>
            <?php $features = [['bi-camera-video', 'blue', 'Virtual classroom', 'Host live lessons with video conferencing, screen sharing and interactive whiteboards, and manage schedules, attendance and participation.'], ['bi-folder2-open', 'amber', 'Resource sharing', 'Upload documents, videos and presentations that students can open any time, on any device.'], ['bi-clipboard-check', 'green', 'Assignments &amp; assessments', 'Set homework, quizzes and projects with custom deadlines — tests are graded automatically with instant feedback.'], ['bi-chat-square-text', 'violet', 'Communication tools', 'Integrated messaging and discussion forums, Q&amp;A sessions, virtual office hours and group chats.'], ['bi-graph-up-arrow', 'cyan', 'Analytics &amp; reports', 'Interactive graphs and reports to measure progress, spot trends and improve learning with data.'], ['bi-phone', 'rose', 'Multi-device access', 'Works on phones, tablets and computers, so teachers and students stay connected anywhere.']]; ?>
            <div class="row g-5">
                <?php foreach ($features as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6">
                    <div class="erp-feature">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <div>
                            <h3><?= $title ?></h3>
                            <p><?= $text ?></p>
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
                <h2>Transform the way you teach</h2>
                <p>Boost engagement, encourage collaboration and improve outcomes — all from a single, easy-to-use platform. Start your teaching journey today.</p>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>