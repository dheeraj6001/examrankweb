<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>FAQs<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php /* Each question keeps its old id (collapse1 ...) so existing links like /faqs#collapse1 still open it. */ ?>
<?php $categories = [['id' => 'general', 'icon' => 'bi-question-circle', 'color' => 'blue', 'title' => 'General questions', 'items' => [['collapse1', 'What is online exam software?', 'Online exam software is a digital platform that lets institutions, educators and organizations create, distribute, conduct and evaluate exams over the internet. It supports multiple question formats (MCQs, subjective answers, coding, multimedia), automated grading and analytics.'], ['collapse2', 'Who can use online exam software?', '<ul><li>Schools, colleges and universities</li><li>Coaching institutes and training centers</li><li>Corporate organizations for recruitment or internal assessments</li><li>Certification bodies for professional exams</li></ul>'], ['collapse3', 'What types of questions are supported?', '<ul><li>Multiple Choice Questions (MCQs)</li><li>True/False and fill-in-the-blank</li><li>Short answer and essay-type questions</li><li>Coding challenges and problem-solving questions</li><li>Image, audio and video-based questions</li></ul>'], ['collapse4', 'Can results be auto-graded?', 'Yes. Objective questions (MCQs, true/false) are graded automatically. Subjective questions like essays or coding may need manual review, though some software offers AI-assisted evaluation.'], ['collapse5', 'Is online exam software secure?', 'Most platforms include:<ul><li>Secure login and authentication</li><li>Browser lockdown to prevent cheating</li><li>Randomized questions and answer order</li><li>AI or human proctoring to monitor exams</li></ul>Security depends on the software\'s features, so choose a platform that fits your requirements.'], ['collapse6', 'What are the advantages of using online exam software?', '<ul><li>Saves time and reduces administrative work</li><li>Immediate results for objective tests</li><li>Detailed analytics on student performance</li><li>Flexible scheduling and remote access</li><li>Eco-friendly — less paper</li></ul>'], ['collapse7', 'What are the challenges or limitations?', '<ul><li>Needs a stable internet connection and a compatible device</li><li>Long-answer and subjective questions may need manual grading</li><li>Cheating is possible if proctoring is weak</li><li>Students with accessibility needs or low digital literacy may face difficulties</li></ul>'], ['collapse8', 'Can exams be taken remotely?', 'Yes. Exams can be taken from anywhere with internet access and a compatible device. Some platforms also support offline modes or cached exams for low-connectivity areas.'], ['collapse9', 'How does pricing work?', '<ul><li>Pricing varies by features, number of students and institution size</li><li>Options include subscriptions, pay-per-exam and one-time licenses</li><li>Many platforms offer free trials or basic free versions for small groups</li></ul>See our <a href="' . BASE_PATH . '/pricing">pricing page</a> for ExamRankers plans.'], ['collapse10', 'Are online exams legal or recognized?', 'Yes, when they\'re run under proper regulations with verifiable results. Many universities, certification bodies and government organizations officially recognize online exams.'], ['collapse11', 'What devices are supported?', '<ul><li>Desktop and laptop computers (most common)</li><li>Tablets and smartphones (depends on the software)</li><li>A modern browser (Chrome, Firefox, Edge, Safari) and a stable internet connection</li></ul>'], ['collapse12', 'Can analytics and reports be generated?', 'Yes. Most platforms provide:<ul><li>Performance analysis per student</li><li>Question-wise difficulty reports</li><li>Time spent per question</li><li>Comparative performance across classes or batches</li></ul>']]], ['id' => 'billing', 'icon' => 'bi-credit-card', 'color' => 'green', 'title' => 'Pricing &amp; billing', 'items' => [['collapse14', 'What payment methods do you accept?', 'We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and bank transfers for annual subscriptions.'], ['collapse15', 'Can I cancel my subscription anytime?', 'Absolutely. You can cancel at any time from your account settings, and you\'ll keep access until the end of your billing period.'], ['collapse16', 'Do you offer refunds?', 'We offer a 7-day money-back guarantee. If you\'re not satisfied within the first 7 days, contact us for a full refund.']]], ['id' => 'support', 'icon' => 'bi-headset', 'color' => 'violet', 'title' => 'Technical support', 'items' => [['collapse17', 'How can I contact support?', 'Reach our support team by email at <a href="mailto:info@examrankers.com">info@examrankers.com</a>, through live chat on our website, or by phone at <a href="tel:+918874954655">+91-88-7495-4655</a>. We\'re available 24/7.'], ['collapse18', 'What are your system requirements?', 'Our platform works on all modern browsers, including Chrome, Firefox, Safari and Edge. We also have mobile apps for iOS and Android.']]]]; ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-chat-square-text"></i> FAQs</span>
            <h1 class="erp-title">Frequently asked <span>questions</span></h1>
            <p class="erp-sub">Answers to common questions about online exams, pricing and support.</p>
            <div class="erp-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="faqSearch" placeholder="Search questions…" aria-label="Search FAQs" autocomplete="off">
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-faq-layout">
                <nav class="erp-faq-nav" aria-label="FAQ categories">
                    <?php foreach ($categories as $cat): ?>
                    <a href="#<?= e($cat['id']) ?>"><i class="bi <?= e($cat['icon']) ?>"></i><?= $cat['title'] ?><span class="count"><?= e(count($cat['items'])) ?></span></a>
                    <?php endforeach; ?>
                </nav>

                <div>
                    <?php foreach ($categories as $cat): ?>
                    <div class="erp-faq-cat" id="<?= e($cat['id']) ?>">
                        <h2><span class="erp-icon erp-c-<?= e($cat['color']) ?>"><i class="bi <?= e($cat['icon']) ?>"></i></span><?= $cat['title'] ?></h2>
                        <?php $list1 = $cat['items']; foreach ($list1 as $i1 => [$qid, $question, $answer]): $loop1 = $this->loop($i1, $list1); ?>
                        <details class="erp-faq" id="<?= e($qid) ?>"<?php if ((!empty($loop1['first']) && ($cat['id'] == 'general'))): ?> open<?php endif; ?>>
                            <summary><?= e($question) ?></summary>
                            <div class="erp-faq-body"><?= $answer ?></div>
                        </details>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                    <p class="erp-faq-empty" id="faqEmpty" hidden>No questions match your search. Try another word, or <a href="<?= BASE_PATH ?>/contact" data-demo-popup>ask us directly</a>.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-closing">
                <h2>Still have questions?</h2>
                <p>Can't find the answer you're looking for? Our team is happy to help.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Contact us <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    var items = Array.prototype.slice.call(document.querySelectorAll("details.erp-faq"));
    var cats = Array.prototype.slice.call(document.querySelectorAll(".erp-faq-cat"));
    var empty = document.getElementById("faqEmpty");

    // Open the question a link points at (e.g. /faqs#collapse1).
    function openFromHash() {
        var target = location.hash && document.getElementById(location.hash.slice(1));
        if (target && target.tagName === "DETAILS") {
            target.open = true;
            target.scrollIntoView({ block: "start" });
        }
    }
    window.addEventListener("hashchange", openFromHash);
    openFromHash();

    document.getElementById("faqSearch").addEventListener("input", function () {
        var q = this.value.trim().toLowerCase();
        var shown = 0;
        items.forEach(function (d) {
            var match = !q || d.textContent.toLowerCase().indexOf(q) !== -1;
            d.hidden = !match;
            if (q) d.open = match;
            if (match) shown++;
        });
        cats.forEach(function (c) {
            c.hidden = !c.querySelector("details.erp-faq:not([hidden])");
        });
        empty.hidden = shown > 0;
    });
})();
</script>
<?php $this->stop(); ?>