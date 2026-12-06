<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Online Exam Software<?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/exam-software.css', true))) ?>">
<?php $this->stop(); ?>

<?php /* The top of a feature card: coloured icon + label, title, text, ticks and an optional link. */ ?>
<?php $macros['feature_text'] = $feature_text = function ($icon, $color, $tag, $title, $text, $checks, $link = null) { ?>
<div class="oes-feature-text">
    <div class="oes-feature-head">
        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
        <span class="erp-eyebrow"><?= $tag ?></span>
    </div>
    <h3><?= e($title) ?></h3>
    <p><?= e($text) ?></p>
    <ul class="erp-checks">
        <?php foreach ($checks as $c): ?>
        <li><i class="bi bi-check-circle-fill"></i><?= e($c) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php if (!empty($link)): ?><a href="<?= e($this->url($link[0])) ?>" class="erp-link"><?= e($link[1]) ?> <i class="bi bi-arrow-right"></i></a><?php endif; ?>
</div>
<?php }; ?>

<?php $this->start('content'); ?>
<main class="er-page">

    <!-- ================= HERO ================= -->
    <section class="erp-hero oes-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="erp-kicker"><i class="bi bi-pc-display"></i> Online Exam Software</span>
                    <h1 class="erp-title">Online exam software &amp; <span>computer-based test platform</span></h1>
                    <p class="erp-sub">Computer-based testing makes exams easier, faster and more secure. Run tests as often as you need on a proven, high-quality platform — without compromising integrity.</p>
                    <div class="erp-actions">
                        <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                        <a href="#features" class="erp-btn erp-btn-ghost">Explore the features</a>
                    </div>
                    <ul class="oes-points">
                        <li><i class="bi bi-check-circle-fill"></i>Nothing to install</li>
                        <li><i class="bi bi-check-circle-fill"></i>English &amp; Hindi</li>
                        <li><i class="bi bi-check-circle-fill"></i>Results on submit</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="oes-hero-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-url">
                                <span class="dots"><i></i><i></i><i></i></span>
                                <span class="addr"><i class="bi bi-lock-fill"></i>tests.yourinstitute.com</span>
                            </div>
                            <div class="oes-exam-bar">
                                <span>Mock Test 4 · Q 12 of 90</span>
                                <span class="oes-lang"><span class="on">EN</span><span>हिं</span></span>
                                <span class="oes-timer"><i class="bi bi-clock"></i> 42:18</span>
                            </div>
                            <div class="erp-mock-body">
                                <div class="oes-q">What is the SI unit of electric current?</div>
                                <?php foreach ([['A', 'Volt', false], ['B', 'Ampere', true], ['C', 'Ohm', false], ['D', 'Watt', false]] as [$key, $text, $chosen]): ?>
                                <div class="oes-opt<?= e((!empty($chosen) ? ' on' : '')) ?>"><b><?= e($key) ?></b><?= e($text) ?></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="oes-float">
                            <span class="erp-icon erp-c-green"><i class="bi bi-trophy"></i></span>
                            <div><small>Result, the moment you submit</small><strong>142 / 180 · Rank #8</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= HEADLINE FEATURES ================= -->
    <section>
        <div class="container">
            <nav class="oes-highlights" aria-label="Headline features">
                <?php foreach ([['#question-bank', 'bi-collection', 'blue', 'Question bank', 'Every question in one place, reused across tests.'], ['#import', 'bi-cloud-arrow-up', 'rose', 'Import from PDF, Word &amp; Excel', 'Turn the papers you already have into questions.'], ['#languages', 'bi-translate', 'violet', 'Multi-language', 'One exam in English and Hindi.'], ['#certificates', 'bi-patch-check', 'green', 'Certificates', 'Issue certificates anyone can verify by QR code.']] as [$href, $icon, $color, $title, $text]): ?>
                <a class="oes-highlight" href="<?= e($this->url($href)) ?>">
                    <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                    <span><strong><?= $title ?></strong><small><?= e($text) ?></small></span>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <!-- ================= AT A GLANCE ================= -->
    <?php /* The page's facts in plain sentences and a list: the form search engines
       and AI assistants quote from. */ ?>
    <section class="erp-section" id="summary">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <div class="erp-split-text">
                        <span class="erp-eyebrow">At a glance</span>
                        <h2>What is ExamRankers online exam software?</h2>
                        <p>ExamRankers is online exam software, also called a computer-based test (CBT) platform, for coaching institutes, schools, universities and recruiters. You build a question bank, create tests from it, and students take them in a web browser on any device. Objective questions are marked automatically, so scores and ranks are ready the moment a test is submitted.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <dl class="oes-facts">
                        <?php foreach ([['Runs on', 'Any web browser on a phone, tablet or computer. Nothing to install.'], ['Question import', 'PDF, Word (.doc, .docx) and Excel (.xlsx) files, plus AI question generation from a PDF.'], ['Question types', 'Single answer, multiple answer, numerical and passage-based questions.'], ['Languages', 'English and Hindi, with a language switch on the exam screen.'], ['Marking', 'Automatic, with negative marking, instant scores, ranks and solutions.'], ['Certificates', 'Designed in the panel and verified by QR code.'], ['Branding', 'Your own address and logo on the student panel.']] as [$term, $detail]): ?>
                        <div><dt><?= e($term) ?></dt><dd><?= e($detail) ?></dd></div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= HOW IT WORKS ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">How it works</span>
                <h2>From question bank to result in four steps</h2>
                <p>Set it up once, then reuse it for every batch and every exam.</p>
            </div>
            <?php $steps = [['Build your question bank', 'Type questions in, import them from Word, Excel or PDF, or let AI draft them from your study material.'], ['Create the test', 'Pick questions by subject and difficulty, then set the duration, marks and negative marking.'], ['Students take it anywhere', 'Candidates sign in to their own panel on a phone, tablet or computer, or open a public test link with no account.'], ['Results on submit', 'Scores and ranks are ready the moment a candidate submits, with solutions to review afterwards.']]; ?>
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

    <!-- ================= FEATURES ================= -->
    <section class="erp-section" id="features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Features</span>
                <h2>Everything an exam needs, in one place</h2>
                <p>From the first question you type to the certificate a student takes home.</p>
            </div>
            <div class="oes-bento">

                <article class="oes-feature oes-span-7 oes-wide" id="question-bank">
                    <?php $feature_text('bi-collection', 'blue', 'Question bank', 'One question bank for every exam you run', 'Keep every question in one place, organised by subject and difficulty, and reuse it across tests instead of typing papers again each year.', ['Single-answer, multiple-answer and numerical questions', 'Passages with a set of questions attached', 'Easy, medium and hard difficulty levels', 'A solution stored with every question'], ['/question-bank', 'More about the question bank']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-ui-radios', 'blue', 'Single answer'], ['bi-ui-checks', 'violet', 'Multiple answer'], ['bi-123', 'amber', 'Numerical'], ['bi-file-text', 'rose', 'Passages']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="import">
                    <?php $feature_text('bi-cloud-arrow-up', 'rose', 'Question import', 'Import questions from PDF, Word and Excel', 'The papers you already have are your question bank. Upload the file and the questions, options and answers are read into the panel, ready to use in a test.', ['Word documents (.doc and .docx)', 'Excel sheets (.xlsx) and PDF question papers', 'Preview every question before it is saved', 'Or let AI write new questions from a PDF']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="oes-files">
                            <div class="oes-file"><i class="bi bi-file-earmark-pdf pdf"></i>PDF</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-word word"></i>Word</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-excel excel"></i>Excel</div>
                            <div class="oes-file"><i class="bi bi-stars ai"></i>AI</div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="languages">
                    <?php $feature_text('bi-translate', 'violet', 'Multi-language', 'Run the same exam in English and Hindi', 'Write each question once in both languages. Candidates choose the language they are comfortable with and can switch at any point during the exam.', ['Questions, options and solutions in both languages', 'A language switch on the exam screen', 'Import and AI generation in either language', 'One test for both groups, no duplicate papers']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="oes-bi">
                            <div><small>English</small><strong>What is the SI unit of electric current?</strong><span>(B) Ampere</span></div>
                            <div lang="hi"><small>हिन्दी</small><strong>विद्युत धारा का SI मात्रक क्या है?</strong><span>(B) ऐम्पियर</span></div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-7 oes-wide" id="results">
                    <?php $feature_text('bi-lightning-charge', 'amber', 'Results &amp; reports', 'Marking that finishes when the exam does', 'Objective questions are checked automatically, negative marking included, so candidates and teachers see the outcome without waiting for anyone to tally papers.', ['Automatic scoring with negative marking', 'Rank among everyone who took the test', 'Question-by-question solutions for students', 'Reports for every attempt in the admin panel'], ['/analytics', 'More about reports']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-mock-head">Result <small><i class="bi bi-check-circle-fill text-success"></i> Just now</small></div>
                            <div class="erp-mock-body">
                                <div class="erp-stat"><span>Score</span><strong>142 / 180</strong></div>
                                <div class="erp-stat"><span>Rank</span><strong>#8 of 320</strong></div>
                                <?php foreach ([['Correct', 78], ['Incorrect', 14], ['Skipped', 8]] as [$label, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($label) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-4" id="student-panel">
                    <?php $feature_text('bi-mortarboard', 'cyan', 'Student panel', 'A panel your students will actually use', 'Every student gets a login with their tests, results and study material in one place, on your own branded address.', ['Tests grouped by package', 'Bookmark questions to revise later', 'Documents and e-books alongside tests', 'Sell test packages with online payment'], ['/online-test-panel', 'More about the test panel']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="certificates">
                    <?php $feature_text('bi-patch-check', 'green', 'Certificates', 'Certificates students can prove are real', 'Design your certificate in the panel, issue it to the students who earned it, and let anyone check it is genuine by scanning its QR code.', ['Design the layout yourself, with your logo', 'A QR code on every certificate', 'A public page that verifies each one', 'Print or save as PDF']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="team">
                    <?php $feature_text('bi-people', 'indigo', 'Team &amp; roles', 'Give every teacher their own login', 'You stay in control of the account while your team does the day-to-day work, each person seeing only the parts of the panel they need.', ['Separate logins for staff and teachers', 'Choose which sections each person can open', 'Limit a teacher to their assigned courses', 'The owner always keeps full access'], ['/features', 'See all features']); ?>
                </article>

            </div>
        </div>
    </section>

    <section class="erp-section pt-0">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>Curious to know more about online exam software?</h2>
                    <p>Take a demo with our experts and see it on your own exams.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= PLATFORM ================= -->
    <section class="erp-section oes-dark" id="platform">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow"><i class="bi bi-grid-1x2 me-1"></i>All-in-one platform</span>
                <h2>Everything you need to run exams online</h2>
                <p>One platform to design, deliver, proctor and grade — on any device.</p>
            </div>
            <?php $pillars = [['bi-camera-video', 'rose', 'Enhanced proctoring', 'Video surveillance keeps an eye on candidates during the exam, so every result is legitimate.'], ['bi-stars', 'violet', 'AI-driven assessments', 'Artificial intelligence automates key exam design and administration tasks.'], ['bi-phone', 'blue', 'Multi-device support', 'Works across mobile and web, and records everything along the way.'], ['bi-collection', 'amber', 'Advanced question pool', 'Group questions and import more than 13 question types from e-books, Word and Excel.']]; ?>
            <div class="row g-4">
                <?php foreach ($pillars as [$icon, $color, $title, $text]): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="oes-pillar">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= WHY ================= -->
    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why ExamRankers</span>
                <h2>Conduct online exams on our platform</h2>
            </div>
            <?php $reasons = [['bi-shield-check', 'rose', 'Exams without cheating', 'A built-in set of proctoring tools keeps every exam fair.'], ['bi-kanban', 'blue', 'Complete exam management', 'One platform to administer, oversee and assess all your tests.'], ['bi-ui-checks', 'violet', 'Every kind of exam', 'All the question types you need are included in the software.'], ['bi-file-earmark-richtext', 'amber', 'Subjective questions', 'Upload long-answer questions as a PDF or an image.'], ['bi-lock', 'green', 'Strong security', 'GDPR-compliant, with local servers and data encryption.'], ['bi-graph-up-arrow', 'cyan', 'Massive scale', 'Over 1,000,000 tests proctored in a single day.']]; ?>
            <div class="row g-4">
                <?php foreach ($reasons as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-4">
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

    <!-- ================= PAPER VS ONLINE ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container" style="max-width: 980px;">
            <div class="erp-head">
                <span class="erp-eyebrow">Paper vs online</span>
                <h2>What changes when exams move online</h2>
                <p>The exam stays the same. The work around it gets much smaller.</p>
            </div>
            <?php $compare = [['Setting the paper', 'Typed, proofread and printed again for every exam', 'Assembled from your question bank in minutes'], ['Conducting the exam', 'A hall, invigilators and a printed copy per candidate', 'Any phone, tablet or computer with a browser'], ['Marking', 'Checked by hand, often over several days', 'Objective questions marked automatically on submit'], ['Results', 'Totals and rank lists compiled manually', 'Score and rank ready for every candidate at once'], ['Reviewing mistakes', 'Answer sheets handed back, if at all', 'Solutions open to each student in their panel'], ['Next exam', 'Start again from a blank page', 'Reuse the same questions and tests']]; ?>
            <div class="oes-compare-wrap">
                <div class="table-responsive">
                    <table class="oes-compare">
                        <thead>
                            <tr>
                                <th scope="col"><span class="visually-hidden">Stage</span></th>
                                <th scope="col"><i class="bi bi-pencil me-1"></i>Pen &amp; paper</th>
                                <th scope="col" class="online"><i class="bi bi-pc-display me-1"></i>Online exam software</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($compare as [$topic, $paper, $online]): ?>
                            <tr>
                                <th scope="row"><?= e($topic) ?></th>
                                <td><?= e($paper) ?></td>
                                <td class="online"><i class="bi bi-check-circle-fill"></i><?= e($online) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= WHO IT'S FOR ================= -->
    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Who it's for</span>
                <h2>Online exam software for every kind of institution</h2>
                <p>The same platform, set up around the way you run exams.</p>
            </div>
            <?php $audiences = [['/use-cases/coaching', 'bi-easel2', 'blue', 'Coaching institutes', 'Test series, mock tests and practice papers for every batch.'], ['/use-cases/universities', 'bi-bank', 'violet', 'Schools &amp; universities', 'Internal exams, entrance tests and semester assessments.'], ['/use-cases/recruitment', 'bi-person-check', 'green', 'Recruitment', 'Screen applicants with aptitude and skill tests before the interview.'], ['/use-cases/corporate', 'bi-briefcase', 'amber', 'Corporate training', 'Check what employees learned after each training programme.'], ['/use-cases/government', 'bi-building', 'rose', 'Government exams', 'Large computer-based tests for public recruitment.'], ['/use-cases/cbt', 'bi-pc-display', 'cyan', 'CBT centres', 'Run computer-based tests for candidates seated at your centre.']]; ?>
            <div class="row g-4">
                <?php foreach ($audiences as [$href, $icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="<?= e($this->url($href)) ?>" class="erp-card">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= $title ?></h3>
                        <p><?= e($text) ?></p>
                        <span class="erp-link">Explore <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= BEYOND EXAMS ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Beyond exams</span>
                <h2>The rest of your institute, in the same panel</h2>
                <p>Exams are the core. These modules sit alongside them, so student records are entered once.</p>
            </div>
            <?php $modules = [['bi-calendar2-check', 'green', 'Attendance', 'Students mark themselves present by scanning a QR code, and you get a report for every session.'], ['bi-journal-check', 'blue', 'Offline exams', 'Enter marks for exams held on paper and keep them next to online results.'], ['bi-person-vcard', 'amber', 'ID cards', 'Design student ID cards in the panel and print them for a whole batch.'], ['bi-cash-coin', 'rose', 'Fees &amp; invoices', 'Record fee payments and raise invoices without a separate accounts tool.'], ['bi-book', 'cyan', 'Books &amp; documents', 'Share e-books and study documents with the students who should have them.'], ['bi-inbox', 'indigo', 'Enquiries', 'Collect admission enquiries from your website in one inbox.'], ['bi-megaphone', 'violet', 'Lead ads', 'Leads from your Facebook and Instagram ads arrive in the panel as they come in.'], ['bi-palette', 'teal', 'Your website', 'Pick a theme for your public site and publish blog posts from the panel.']]; ?>
            <div class="oes-modules">
                <?php foreach ($modules as [$icon, $color, $title, $text]): ?>
                <div class="oes-module">
                    <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                    <div>
                        <h3><?= $title ?></h3>
                        <p><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= FAQ ================= -->
    <?php /* The questions live in app/utils/seo.py (EXAM_SOFTWARE_FAQ), which also
       publishes them as FAQPage structured data for search engines and AI. */ ?>
    <?php $faqs = ((!empty($seo) && !empty($seo['faq'])) ? $seo['faq'] : []); ?>
    <?php if (!empty($faqs)): ?>
    <section class="erp-section" id="faq">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="oes-faq-side">
                        <span class="erp-eyebrow">Questions</span>
                        <h2>Online exam software, explained</h2>
                        <p>Short answers to what institutes ask us most before they move their exams online.</p>
                        <a href="<?= BASE_PATH ?>/faqs" class="erp-link">See all FAQs <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <?php $list2 = $faqs; foreach ($list2 as $i2 => [$question, $answer]): $loop2 = $this->loop($i2, $list2); ?>
                    <details class="erp-faq"<?php if (!empty($loop2['first'])): ?> open<?php endif; ?>>
                        <summary><?= e($question) ?></summary>
                        <div class="erp-faq-body"><?= e($answer) ?></div>
                    </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>
<?php $this->stop(); ?>