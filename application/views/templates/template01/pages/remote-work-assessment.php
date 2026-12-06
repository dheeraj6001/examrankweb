<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Remote Work Assessment<?php $this->stop(); ?>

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
                    <span class="erp-kicker"><i class="bi bi-house-laptop"></i> Remote Work Assessment</span>
                    <h1 class="erp-title">Remote work assessments for <span>teams that hire from anywhere</span></h1>
                    <p class="erp-sub">Assess candidates and employees wherever they are, and test the skills remote work depends on. Send one link, everyone takes the same test in a browser, and the results are ranked the moment they submit.</p>
                    <div class="erp-actions">
                        <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                        <a href="#features" class="erp-btn erp-btn-ghost">Explore the features</a>
                    </div>
                    <ul class="oes-points">
                        <li><i class="bi bi-check-circle-fill"></i>One link, any location</li>
                        <li><i class="bi bi-check-circle-fill"></i>Nothing to install</li>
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
                            <div class="erp-mock-head">Remote readiness test <small><i class="bi bi-check-circle-fill text-success"></i> 4 submitted</small></div>
                            <div class="erp-mock-body">
                                <?php foreach ([['Ananya S. · Pune', '82%'], ['Rahul M. · Lucknow', '76%'], ['Farah K. · Kochi', '71%'], ['Dev P. · Indore', '64%']] as [$who, $score]): ?>
                                <div class="erp-stat"><span><?= e($who) ?></span><strong><?= e($score) ?></strong></div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="oes-float">
                            <span class="erp-icon erp-c-green"><i class="bi bi-geo-alt"></i></span>
                            <div><small>Four cities, one test</small><strong>Ranked on submit</strong></div>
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
                <?php foreach ([['#delivery', 'bi-link-45deg', 'blue', 'Share one link', 'Candidates open the test without an account.'], ['#devices', 'bi-phone', 'rose', 'Any device', 'A phone, tablet or computer with a browser.'], ['#readiness', 'bi-house-laptop', 'violet', 'Remote-readiness skills', 'A section for each skill remote work needs.'], ['#results', 'bi-lightning-charge', 'green', 'Instant results', 'Scores and ranks without anyone marking.']] as [$href, $icon, $color, $title, $text]): ?>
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
                        <h2>What is a remote work assessment?</h2>
                        <p>A remote work assessment is an online test that people take from wherever they are, used to hire for remote roles and to check the skills of a distributed team. It covers the job itself and the abilities remote work leans on, such as clear writing, working independently and using digital tools. On ExamRankers you build the test from your own question bank, share it as a link, and see every score and rank as soon as each person submits.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <dl class="oes-facts">
                        <?php foreach ([['Used for', 'Remote and hybrid hiring, work-from-home roles, and checking the skills of a distributed team.'], ['Taken from', 'Anywhere, in a web browser on a phone, tablet or computer. Nothing to install.'], ['Access', 'A public link that opens without an account, or a login to the candidate\'s own panel.'], ['Structure', 'One timed test, divided into a section for each skill you want to measure.'], ['Scoring', 'Automatic, with an overall score, a rank and marks for every section.'], ['Languages', 'English and Hindi, with a language switch on the test screen.'], ['Branding', 'Your own address and logo on the candidate\'s screen.']] as [$term, $detail]): ?>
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
                <h2>From job post to shortlist without a test centre</h2>
                <p>Nobody travels, nobody invigilates, and nobody marks a paper.</p>
            </div>
            <?php $steps = [['Decide what to test', 'List the skills of the role and the remote-work abilities that matter for it, such as written communication.'], ['Build the assessment', 'Add questions for each skill to your question bank, then create a timed test with one section per skill.'], ['Send the link', 'Share the test link by email or WhatsApp. Candidates open it in a browser from wherever they are.'], ['Shortlist from the ranks', 'Scores and ranks are ready on submit. Open any attempt to see how the person did in each section.']]; ?>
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
                <h2>Everything a remote assessment needs</h2>
                <p>From the link you send to the shortlist you act on.</p>
            </div>
            <div class="oes-bento">

                <article class="oes-feature oes-span-7 oes-wide" id="readiness">
                    <?php $feature_text('bi-house-laptop', 'violet', 'Remote readiness', 'Test the skills remote work depends on', 'Someone can be good at the job and still struggle without an office around them. Give each remote-work skill its own section, next to the sections for the role itself.', ['One section for every skill you want to measure', 'Passages and cases for written scenarios', 'Easy, medium and hard questions for each skill', 'A separate score for every section'], ['/skill-based-assessments', 'More about skill-based assessments']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-chat-left-text', 'violet', 'Written communication'], ['bi-clock-history', 'amber', 'Time management'], ['bi-laptop', 'blue', 'Digital tools'], ['bi-puzzle', 'rose', 'Problem solving']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="delivery">
                    <?php $feature_text('bi-link-45deg', 'blue', 'Delivery', 'One link reaches every candidate', 'Share a public test link and anyone can open it without creating an account. For your own employees, assign the test in the panel they already sign in to.', ['A public link you can send by email or WhatsApp', 'No account needed to take a public test', 'A personal panel for staff and regular candidates', 'Your own address and logo throughout'], ['/online-test-panel', 'More about the test panel']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="oes-bi">
                            <div><small>Test link</small><strong>tests.yourcompany.com/mock-test/…</strong><span>Opens in any browser, no login</span></div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="devices">
                    <?php $feature_text('bi-phone', 'rose', 'Any device', 'Works on whatever they have at home', 'Not every candidate has a laptop. The test screen runs in an ordinary browser, so a phone is enough to take part.', ['Phone, tablet or computer', 'Nothing to download or install', 'A timer and question palette on every screen', 'English and Hindi on the same test']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-phone', 'rose', 'Phone'], ['bi-tablet', 'violet', 'Tablet'], ['bi-laptop', 'blue', 'Laptop'], ['bi-pc-display', 'cyan', 'Desktop']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-7 oes-wide" id="results">
                    <?php $feature_text('bi-lightning-charge', 'amber', 'Results &amp; reports', 'A ranked list while candidates are still online', 'Objective questions are marked automatically, so there is no waiting for someone in another city to check papers. Everyone is scored on the same questions in the same way.', ['Automatic scoring with negative marking', 'Rank among everyone who took the test', 'Section-wise marks for every attempt', 'Reports for every attempt in the admin panel'], ['/analytics', 'More about reports']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-mock-head">Rahul M. <small>Rank #2 of 64</small></div>
                            <div class="erp-mock-body">
                                <div class="erp-stat"><span>Overall</span><strong>76%</strong></div>
                                <?php foreach ([['Written communication', 84], ['Digital tools', 78], ['Time management', 66]] as [$label, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($label) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-4" id="question-bank">
                    <?php $feature_text('bi-collection', 'cyan', 'Question bank', 'Build the test from what you already have', 'Keep questions for every skill in one bank and reuse them for each hiring round instead of starting again.', ['Import from Word, Excel and PDF', 'Let AI draft questions from a PDF', 'Organised by subject and difficulty', 'A solution stored with every question'], ['/question-bank', 'More about the question bank']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="certificates">
                    <?php $feature_text('bi-patch-check', 'green', 'Certificates', 'Certify remote training, remotely', 'After an online training programme, issue a certificate to everyone who passed. Anyone can check it is genuine.', ['Design the layout yourself, with your logo', 'A QR code on every certificate', 'A public page that verifies each one', 'Print or save as PDF'], ['/certificates', 'More about certificates']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="team">
                    <?php $feature_text('bi-people', 'indigo', 'Team &amp; roles', 'A hiring team that is remote too', 'Recruiters and managers in different places work in the same panel, each with their own login and only the sections they need.', ['Separate logins for every team member', 'Choose which sections each person can open', 'Everyone sees the same results', 'The owner always keeps full access'], ['/features', 'See all features']); ?>
                </article>

            </div>
        </div>
    </section>

    <section class="erp-section pt-0">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>Hiring for a remote role?</h2>
                    <p>Tell us the role and we will show you an assessment built for it.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= IN PERSON VS REMOTE ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container" style="max-width: 980px;">
            <div class="erp-head">
                <span class="erp-eyebrow">In person vs remote</span>
                <h2>What changes when the assessment goes remote</h2>
                <p>The test stays the same. The travel, the room and the waiting go away.</p>
            </div>
            <?php $compare = [['Who can apply', 'People who can travel to your office or test centre', 'Anyone with a phone or computer and a browser'], ['Arranging it', 'A room, a date and someone to supervise', 'A link sent by email or WhatsApp'], ['Cost per candidate', 'Travel, printing and staff time', 'The same whether you test ten people or a thousand'], ['Marking', 'Checked by hand after everyone has left', 'Objective questions marked automatically on submit'], ['Comparing people', 'Notes from different interviewers', 'One ranked list, with marks for each section'], ['Next hiring round', 'Organise it all again', 'Reuse the same questions and tests']]; ?>
            <div class="oes-compare-wrap">
                <div class="table-responsive">
                    <table class="oes-compare">
                        <thead>
                            <tr>
                                <th scope="col"><span class="visually-hidden">Stage</span></th>
                                <th scope="col"><i class="bi bi-building me-1"></i>In-person testing</th>
                                <th scope="col" class="online"><i class="bi bi-house-laptop me-1"></i>Remote assessment</th>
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

    <!-- ================= WHAT TO ASSESS ================= -->
    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">What to assess</span>
                <h2>Skills that make remote work, work</h2>
                <p>Starting points for the sections of your test. The questions are yours, so each one fits your role.</p>
            </div>
            <?php $skills = [['bi-chat-left-text', 'violet', 'Written communication', 'Clear emails and messages, grammar and comprehension, when most conversations happen in writing.'], ['bi-clock-history', 'amber', 'Time management', 'Prioritising tasks, planning a day and meeting deadlines without someone checking in.'], ['bi-laptop', 'blue', 'Digital tools', 'Spreadsheets, documents, email, video calls and the everyday software a remote job runs on.'], ['bi-puzzle', 'rose', 'Problem solving', 'Reasoning through a situation and deciding what to do when nobody is nearby to ask.'], ['bi-shield-lock', 'green', 'Data security at home', 'Passwords, phishing, shared devices and handling company data outside the office.'], ['bi-briefcase', 'cyan', 'Role knowledge', 'The subject knowledge of the job itself, from accounting and sales to support and software.']]; ?>
            <div class="row g-4">
                <?php foreach ($skills as [$icon, $color, $title, $text]): ?>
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

    <!-- ================= WHO IT'S FOR ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Who it's for</span>
                <h2>Remote assessments for hiring and for the team you have</h2>
                <p>The same platform, whether people are joining you or already work with you.</p>
            </div>
            <?php $audiences = [['/use-cases/recruitment', 'bi-person-check', 'green', 'Remote &amp; hybrid hiring', 'Screen applicants from any city before you schedule a single call.'], ['/use-cases/corporate', 'bi-briefcase', 'amber', 'Distributed teams', 'Check what employees learned after online training, wherever they sit.'], ['/use-cases/universities', 'bi-bank', 'violet', 'Campus hiring', 'Test students across several colleges on the same day without visiting each one.'], ['/skill-based-assessments', 'bi-tools', 'blue', 'Skill-based assessments', 'Give every skill its own section and its own score.'], ['/aptitude-tests', 'bi-lightbulb', 'rose', 'Aptitude tests', 'Add reasoning and numerical sections alongside job skills.'], ['/recruitment-assessment', 'bi-clipboard-check', 'cyan', 'Recruitment assessment', 'Filter a large applicant pool before the interview stage.']]; ?>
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
    <?php /* The questions live in app/utils/seo.py (REMOTE_ASSESSMENT_FAQ_GROUPS), which
       also publishes them as FAQPage structured data for search engines and AI. */ ?>
    <?php $groups = ((!empty($seo) && !empty($seo['faq_groups'])) ? $seo['faq_groups'] : []); ?>
    <?php if (!empty($groups)): ?>
    <section class="erp-section" id="faq">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Questions</span>
                <h2>Remote work assessments, explained</h2>
                <p>Short answers to what distributed teams ask us most before they start assessing people remotely.</p>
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