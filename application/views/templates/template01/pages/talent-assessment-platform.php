<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Talent Assessment Platform<?php $this->stop(); ?>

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
                    <span class="erp-kicker"><i class="bi bi-people"></i> Talent Assessment Platform</span>
                    <h1 class="erp-title">A talent assessment platform for <span>hiring, training and certifying people</span></h1>
                    <p class="erp-sub">One place to test the people you hire and the people you already have. Build assessments from your own question bank, send them as a link, and get scores and ranks the moment each person submits.</p>
                    <div class="erp-actions">
                        <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                        <a href="#features" class="erp-btn erp-btn-ghost">Explore the platform</a>
                    </div>
                    <ul class="oes-points">
                        <li><i class="bi bi-check-circle-fill"></i>Hire, train and certify</li>
                        <li><i class="bi bi-check-circle-fill"></i>Your own branding</li>
                        <li><i class="bi bi-check-circle-fill"></i>Results on submit</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="oes-hero-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-url">
                                <span class="dots"><i></i><i></i><i></i></span>
                                <span class="addr"><i class="bi bi-lock-fill"></i>tests.yourcompany.com</span>
                            </div>
                            <div class="erp-mock-head">Sales Executive · Hiring test <small><i class="bi bi-check-circle-fill text-success"></i> Live</small></div>
                            <div class="erp-mock-body">
                                <div class="erp-stat"><span>Candidates tested</span><strong>320</strong></div>
                                <div class="erp-stat"><span>Average score</span><strong>61%</strong></div>
                                <?php foreach ([['Aptitude', 72], ['Communication', 64], ['Product knowledge', 49]] as [$label, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($label) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="oes-float">
                            <span class="erp-icon erp-c-green"><i class="bi bi-trophy"></i></span>
                            <div><small>Top of the rank list</small><strong>Ananya S. · 88%</strong></div>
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
                <?php foreach ([['#question-bank', 'bi-collection', 'blue', 'One question bank', 'Every question you own, reused across tests.'], ['#assessments', 'bi-ui-checks-grid', 'rose', 'Any kind of assessment', 'Aptitude, skills and role knowledge in one test.'], ['#reports', 'bi-bar-chart-line', 'violet', 'Ranks and reports', 'Compare everyone on the same scale.'], ['#certificates', 'bi-patch-check', 'green', 'Certificates', 'Issue proof that anyone can verify by QR code.']] as [$href, $icon, $color, $title, $text]): ?>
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
                        <h2>What is a talent assessment platform?</h2>
                        <p>A talent assessment platform is software for testing people at every stage of their working life: screening applicants, checking what new joiners and employees have learned, and certifying a skill. ExamRankers gives you one question bank, a test builder, a branded panel for candidates and automatic marking, so the same tool serves your recruiters, your trainers and your managers.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <dl class="oes-facts">
                        <?php foreach ([['Used for', 'Hiring, campus recruitment, training checks, internal promotions and certification.'], ['Assessments', 'Timed tests built from your own questions, divided into sections by skill or subject.'], ['Question types', 'Single answer, multiple answer, numerical and passage-based questions.'], ['Delivery', 'A public link with no account, or a login to the candidate\'s own panel, in any browser.'], ['Scoring', 'Automatic, with negative marking, an overall score, a rank and section-wise marks.'], ['Team', 'Separate logins for recruiters, trainers and managers, each with their own permissions.'], ['Branding', 'Your own address and logo on everything a candidate sees.']] as [$term, $detail]): ?>
                        <div><dt><?= e($term) ?></dt><dd><?= e($detail) ?></dd></div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= EVERY STAGE ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">One platform, every stage</span>
                <h2>From the first application to the next promotion</h2>
                <p>The questions you write for one stage are ready for the next.</p>
            </div>
            <?php $steps = [['Screen applicants', 'Send every applicant the same test and shortlist from a ranked list instead of a pile of CVs.'], ['Check new joiners', 'Test what people know when they start, so induction covers the gaps and skips the rest.'], ['Measure training', 'Follow each training programme with a test and see what was actually learned.'], ['Certify and promote', 'Issue a certificate for a proven skill and use the scores when you decide who is ready to move up.']]; ?>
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
                <span class="erp-eyebrow">The platform</span>
                <h2>Everything talent assessment needs, in one panel</h2>
                <p>No separate tools for writing questions, running tests and reading results.</p>
            </div>
            <div class="oes-bento">

                <article class="oes-feature oes-span-7 oes-wide" id="question-bank">
                    <?php $feature_text('bi-collection', 'blue', 'Question bank', 'One question bank behind every assessment', 'Keep every question in one place, organised by subject and difficulty. A question written for a hiring test is there again for training and certification.', ['Import questions from Word, Excel and PDF', 'Let AI draft questions from your own material', 'Easy, medium and hard difficulty levels', 'A solution stored with every question'], ['/question-bank', 'More about the question bank']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="oes-files">
                            <div class="oes-file"><i class="bi bi-file-earmark-pdf pdf"></i>PDF</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-word word"></i>Word</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-excel excel"></i>Excel</div>
                            <div class="oes-file"><i class="bi bi-stars ai"></i>AI</div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="assessments">
                    <?php $feature_text('bi-ui-checks-grid', 'rose', 'Assessments', 'Build the test each role needs', 'Combine sections into one assessment, such as aptitude, communication and role knowledge, and set the duration and marks to suit the level.', ['A section for every skill or subject', 'Duration, marks and negative marking per test', 'Four question types to mix', 'Reuse a test for every hiring round'], ['/skill-based-assessments', 'More about skill-based assessments']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-lightbulb', 'amber', 'Aptitude'], ['bi-chat-left-text', 'violet', 'Communication'], ['bi-briefcase', 'green', 'Role knowledge'], ['bi-laptop', 'blue', 'Digital skills']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="delivery">
                    <?php $feature_text('bi-link-45deg', 'cyan', 'Delivery', 'Reach candidates wherever they are', 'Applicants open a public link without an account. Employees sign in to their own panel, where their tests, results and study material sit together.', ['Works on a phone, tablet or computer', 'Nothing to download or install', 'English and Hindi on the same test', 'A timer and question palette on every screen'], ['/remote-work-assessment', 'More about remote assessments']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-phone', 'rose', 'Phone'], ['bi-tablet', 'violet', 'Tablet'], ['bi-laptop', 'blue', 'Laptop'], ['bi-pc-display', 'cyan', 'Desktop']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-7 oes-wide" id="reports">
                    <?php $feature_text('bi-bar-chart-line', 'violet', 'Ranks &amp; reports', 'Decisions you can explain', 'Everyone answers the same questions and is marked the same way. The rank list tells you who to call first, and the section-wise marks tell you why.', ['Automatic scoring with negative marking', 'Rank among everyone who took the test', 'Section-wise marks for every attempt', 'Reports for every attempt in the admin panel'], ['/analytics', 'More about reports']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-mock-head">Rank list <small>320 candidates</small></div>
                            <div class="erp-mock-body">
                                <?php foreach ([['#1 · Ananya S.', '88%'], ['#2 · Rahul M.', '84%'], ['#3 · Farah K.', '81%'], ['#4 · Dev P.', '79%']] as [$who, $score]): ?>
                                <div class="erp-stat"><span><?= e($who) ?></span><strong><?= e($score) ?></strong></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-4" id="certificates">
                    <?php $feature_text('bi-patch-check', 'green', 'Certificates', 'Turn a result into a credential', 'Design a certificate in the panel and issue it to the people who earned it. Anyone they show it to can check it is genuine.', ['Design the layout yourself, with your logo', 'A QR code on every certificate', 'A public page that verifies each one', 'Print or save as PDF'], ['/certificates', 'More about certificates']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="team">
                    <?php $feature_text('bi-people', 'indigo', 'Team &amp; roles', 'One panel for HR, trainers and managers', 'Each person gets their own login and sees only the parts of the panel their job needs. You stay in control of the account.', ['Separate logins for every team member', 'Choose which sections each person can open', 'Limit a trainer to their assigned courses', 'The owner always keeps full access'], ['/features', 'See all features']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="branding">
                    <?php $feature_text('bi-palette', 'amber', 'Branding', 'Candidates see your company, not ours', 'The candidate panel runs on your own address with your logo, so an assessment feels like part of your hiring process.', ['Your own web address', 'Your logo and colours', 'A public site with your own pages', 'Study documents alongside tests'], ['/online-test-panel', 'More about the test panel']); ?>
                </article>

            </div>
        </div>
    </section>

    <section class="erp-section pt-0">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>See the platform on one of your own roles</h2>
                    <p>Tell us who you are hiring or training and we will build the demo around it.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= ASSESSMENT TYPES ================= -->
    <section class="erp-section oes-dark" id="types">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow"><i class="bi bi-grid-1x2 me-1"></i>Assessment types</span>
                <h2>What you can measure on the platform</h2>
                <p>Use one on its own, or combine them as sections of a single test.</p>
            </div>
            <?php $pillars = [['bi-lightbulb', 'amber', 'Aptitude', 'Numerical ability, logical reasoning and data interpretation.'], ['bi-tools', 'blue', 'Job skills', 'The practical knowledge a role needs, one section per skill.'], ['bi-chat-left-text', 'violet', 'Communication', 'Grammar, comprehension and business writing, in English or Hindi.'], ['bi-mortarboard', 'green', 'Training outcomes', 'What employees have learned after a course or programme.']]; ?>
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

    <!-- ================= SEPARATE TOOLS VS ONE PLATFORM ================= -->
    <section class="erp-section">
        <div class="container" style="max-width: 980px;">
            <div class="erp-head">
                <span class="erp-eyebrow">Separate tools vs one platform</span>
                <h2>What changes when assessment lives in one place</h2>
                <p>Forms, spreadsheets and email can run a test. They cannot remember the last one.</p>
            </div>
            <?php $compare = [['Questions', 'Scattered across documents and old papers', 'One question bank, organised by subject and difficulty'], ['Running a test', 'A form for each round, built from scratch', 'A reusable test sent as a link'], ['Marking', 'Answers checked by hand or with formulas', 'Objective questions marked automatically on submit'], ['Comparing people', 'Scores copied between spreadsheets', 'A rank list with section-wise marks'], ['Who sees what', 'Files shared with whoever has the link', 'A login for each person, with permissions'], ['Proof of a skill', 'A PDF anyone could edit', 'A certificate verified by QR code']]; ?>
            <div class="oes-compare-wrap">
                <div class="table-responsive">
                    <table class="oes-compare">
                        <thead>
                            <tr>
                                <th scope="col"><span class="visually-hidden">Stage</span></th>
                                <th scope="col"><i class="bi bi-files me-1"></i>Forms &amp; spreadsheets</th>
                                <th scope="col" class="online"><i class="bi bi-people me-1"></i>Talent assessment platform</th>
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
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Who it's for</span>
                <h2>Built for everyone who has to judge ability</h2>
                <p>Explore the part of the platform that matches what you do.</p>
            </div>
            <?php $audiences = [['/use-cases/recruitment', 'bi-person-check', 'green', 'Recruiters &amp; HR teams', 'Screen applicants at scale before the interview stage.'], ['/use-cases/corporate', 'bi-briefcase', 'amber', 'Learning &amp; development', 'Measure every training programme and track certification.'], ['/use-cases/universities', 'bi-bank', 'violet', 'Colleges &amp; placement cells', 'Prepare students for employer tests and run campus drives.'], ['/skill-based-assessments', 'bi-tools', 'blue', 'Skill-based assessments', 'Give every skill its own section and its own score.'], ['/remote-work-assessment', 'bi-house-laptop', 'rose', 'Remote work assessment', 'Assess candidates and teams from anywhere with one link.'], ['/aptitude-tests', 'bi-lightbulb', 'cyan', 'Aptitude tests', 'Measure reasoning and numerical ability before you interview.']]; ?>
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

    <!-- ================= FAQ ================= -->
    <?php /* The questions live in app/utils/seo.py (TALENT_PLATFORM_FAQ_GROUPS), which
       also publishes them as FAQPage structured data for search engines and AI. */ ?>
    <?php $groups = ((!empty($seo) && !empty($seo['faq_groups'])) ? $seo['faq_groups'] : []); ?>
    <?php if (!empty($groups)): ?>
    <section class="erp-section" id="faq">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Questions</span>
                <h2>The talent assessment platform, explained</h2>
                <p>Short answers to what HR and training teams ask us most before they choose a platform.</p>
            </div>
            <div class="erp-faq-layout">
                <nav class="erp-faq-nav" aria-label="FAQ topics">
                    <?php foreach ($groups as [$id, $icon, $color, $title, $items]): ?>
                    <a href="#faq-<?= e($id) ?>"><i class="bi <?= e($icon) ?>"></i><?= e($title) ?><span class="count"><?= e(count($items)) ?></span></a>
                    <?php endforeach; ?>
                    <a href="<?= BASE_PATH ?>/faqs"><i class="bi bi-arrow-right"></i>See all FAQs</a>
                </nav>
                <div>
                    <?php $list2 = $groups; foreach ($list2 as $i2 => [$id, $icon, $color, $title, $items]): $loop2 = $this->loop($i2, $list2); ?>
                    <div class="erp-faq-cat" id="faq-<?= e($id) ?>">
                        <h3><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($title) ?></h3>
                        <?php $first_group = $loop2['first']; ?>
                        <?php $list3 = $items; foreach ($list3 as $i3 => [$question, $answer]): $loop3 = $this->loop($i3, $list3); ?>
                        <details class="erp-faq"<?php if ((!empty($first_group) && !empty($loop3['first']))): ?> open<?php endif; ?>>
                            <summary><?= e($question) ?></summary>
                            <div class="erp-faq-body"><?= e($answer) ?></div>
                        </details>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>
<?php $this->stop(); ?>