<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Question QR Codes<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-qr-code"></i> Question QR Codes</span>
            <h1 class="erp-title">A QR code for <span>every question</span></h1>
            <p class="erp-sub">Every question in your question bank gets its own QR code. Print it on a paper, scan it with a phone, and the question opens straight in your panel — ready to review or fix.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#how-it-works" class="erp-btn erp-btn-ghost">See how it works</a>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why it helps</span>
                <h2>Connect paper and screen in one scan</h2>
                <p>No more searching a bank of thousands of questions for the one a student asked about.</p>
            </div>
            <?php $reasons = [['bi-phone', 'blue', 'Scan to open instantly', 'Point a phone camera at the code and the exact question opens in your ExamRankers panel — no searching or scrolling.'], ['bi-printer', 'amber', 'Made for printed papers', 'Add the code next to questions on printed tests, worksheets or answer keys to link every sheet back to its source.'], ['bi-pencil-square', 'green', 'Fix mistakes faster', 'Spotted a typo or a wrong answer key on paper? Scan it and you\'re already on the question\'s edit page.'], ['bi-shield-lock', 'rose', 'Private to your team', 'The code opens the question in your admin panel, so only your signed-in staff can see it — not students.']]; ?>
            <div class="row g-4">
                <?php foreach ($reasons as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-3">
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

    <section class="erp-section erp-section-alt" id="how-it-works">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">How it works</span>
                <h2>From question bank to QR code in seconds</h2>
            </div>
            <?php $steps = [['Open your question bank', 'Every question in the list has a QR code button next to Edit and Delete.'], ['Generate the code', 'Click it to see that question\'s QR code, along with the question text so you know you\'ve got the right one.'], ['Download or copy', 'Save the code as a PNG named after the question number, or copy its link to share with a colleague.'], ['Scan to open', 'Anyone on your team scans the code with a phone and lands on that question in the panel.']]; ?>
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
            <div class="erp-head">
                <span class="erp-eyebrow">Where teams use it</span>
                <h2>Built for how institutes actually work</h2>
            </div>
            <?php $uses = [['bi-file-earmark-text', 'blue', 'Offline &amp; printed exams', 'Put a code beside each question so any printed paper can be traced back to its question in seconds.'], ['bi-journal-check', 'green', 'Answer keys &amp; solutions', 'Teachers checking papers scan a code to pull up the question, its options and the correct answer.'], ['bi-chat-left-dots', 'amber', 'Student doubts', 'When a student asks about a question on paper, scan it and discuss it with the full question on screen.'], ['bi-people', 'violet', 'Review with your team', 'Share a question\'s link or code with a colleague so they can review or correct it right away.']]; ?>
            <div class="row g-5">
                <?php foreach ($uses as [$icon, $color, $title, $text]): ?>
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
                <h2>Every question, one scan away</h2>
                <p>Question QR codes come built into the ExamRankers question bank — no extra tools or setup needed.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Get started now <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>