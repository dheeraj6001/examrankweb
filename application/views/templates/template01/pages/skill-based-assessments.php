<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Skill-Based Assessments<?php $this->stop(); ?>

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
                    <span class="erp-kicker"><i class="bi bi-tools"></i> Skill-Based Assessments</span>
                    <h1 class="erp-title">Skill-based assessments that show <span>what people can actually do</span></h1>
                    <p class="erp-sub">Test the skills a role or a course really needs, one section per skill. Every candidate gets a score for each skill, so you can see strengths and gaps at a glance instead of a single total.</p>
                    <div class="erp-actions">
                        <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                        <a href="#features" class="erp-btn erp-btn-ghost">Explore the features</a>
                    </div>
                    <ul class="oes-points">
                        <li><i class="bi bi-check-circle-fill"></i>A score for every skill</li>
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
                            <div class="erp-mock-head">Skill report <small><i class="bi bi-check-circle-fill text-success"></i> Just now</small></div>
                            <div class="erp-mock-body">
                                <?php foreach ([['Spreadsheets', 86], ['Written English', 74], ['Numerical reasoning', 62], ['Accounting basics', 48]] as [$label, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($label) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="oes-float">
                            <span class="erp-icon erp-c-green"><i class="bi bi-trophy"></i></span>
                            <div><small>Overall, the moment they submit</small><strong>68% · Rank #5 of 140</strong></div>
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
                <?php foreach ([['#skill-sections', 'bi-layout-three-columns', 'blue', 'One section per skill', 'Group questions by the skill they measure.'], ['#skill-bank', 'bi-collection', 'rose', 'Your own skill bank', 'Questions sorted by subject and difficulty.'], ['#reports', 'bi-bar-chart-line', 'violet', 'Skill-wise scores', 'See where each person is strong or weak.'], ['#certificates', 'bi-patch-check', 'green', 'Skill certificates', 'Proof of a skill, verified by QR code.']] as [$href, $icon, $color, $title, $text]): ?>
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
                        <h2>What is a skill-based assessment?</h2>
                        <p>A skill-based assessment is a test built around the specific skills a job, course or certification needs, rather than general knowledge or qualifications. Each skill is tested in its own section and scored separately, so the result shows what a person can do and where they need to improve. On ExamRankers you build these tests from your own question bank, candidates take them in a web browser, and the skill-wise scores are ready the moment they submit.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <dl class="oes-facts">
                        <?php foreach ([['Used for', 'Hiring, campus placements, training programmes, skill courses and certification.'], ['Structure', 'One test, divided into a section for each skill you want to measure.'], ['Question types', 'Single answer, multiple answer, numerical and passage-based questions.'], ['Difficulty', 'Easy, medium and hard questions, chosen for the level of the role.'], ['Scoring', 'Automatic, with an overall score, a rank and a score for every section.'], ['Taken on', 'Any web browser on a phone, tablet or computer. Nothing to install.'], ['Languages', 'English and Hindi, with a language switch on the test screen.']] as [$term, $detail]): ?>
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
                <h2>From a list of skills to a ranked shortlist</h2>
                <p>Set up a skill once, then reuse it in every assessment that needs it.</p>
            </div>
            <?php $steps = [['List the skills', 'Write down what the role or course needs, such as spreadsheets, written English or accounting basics.'], ['Build the assessment', 'Add questions for each skill to your question bank, then create a test with one section per skill.'], ['Invite candidates', 'Assign the test to people in their own panel, or share a public link anyone can open without an account.'], ['Compare skill by skill', 'Scores and ranks are ready on submit. Open any attempt to see how the candidate did in each section.']]; ?>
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
                <h2>Everything a skill assessment needs</h2>
                <p>From the first question you write to the certificate a candidate takes away.</p>
            </div>
            <div class="oes-bento">

                <article class="oes-feature oes-span-7 oes-wide" id="skill-sections">
                    <?php $feature_text('bi-layout-three-columns', 'blue', 'Skill sections', 'One assessment, a section for every skill', 'Divide a test into sections and give each one the questions for a single skill. Candidates move through the test section by section, and each section is scored on its own.', ['As many sections as the role needs', 'Marks and negative marking set per test', 'A question palette showing what is answered and what is left', 'Mark-for-review, so candidates can come back to a question'], ['/online-test-panel', 'More about the test panel']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-table', 'green', 'Spreadsheets'], ['bi-chat-left-text', 'violet', 'Written English'], ['bi-calculator', 'amber', 'Numerical reasoning'], ['bi-receipt', 'rose', 'Accounting basics']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="skill-bank">
                    <?php $feature_text('bi-collection', 'rose', 'Skill bank', 'A question bank organised by skill', 'Keep the questions for each skill under their own subject, tagged by difficulty. Build them up once and draw on them for every assessment you run.', ['Import questions from Word, Excel and PDF', 'Let AI draft questions from your own material', 'Easy, medium and hard levels for each skill', 'A solution stored with every question'], ['/question-bank', 'More about the question bank']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="oes-files">
                            <div class="oes-file"><i class="bi bi-file-earmark-pdf pdf"></i>PDF</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-word word"></i>Word</div>
                            <div class="oes-file"><i class="bi bi-file-earmark-excel excel"></i>Excel</div>
                            <div class="oes-file"><i class="bi bi-stars ai"></i>AI</div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-5" id="question-types">
                    <?php $feature_text('bi-ui-checks', 'violet', 'Question types', 'Ask the question the way the job would', 'A skill is rarely just one right option. Mix question types so candidates have to work something out, not only recognise an answer.', ['Single-answer and multiple-answer questions', 'Numerical questions with a typed answer', 'A passage, table or case with a set of questions', 'Images in questions and options']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles">
                            <?php foreach ([['bi-ui-radios', 'blue', 'Single answer'], ['bi-ui-checks', 'violet', 'Multiple answer'], ['bi-123', 'amber', 'Numerical'], ['bi-file-text', 'rose', 'Passages']] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= e($label) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-7 oes-wide" id="reports">
                    <?php $feature_text('bi-bar-chart-line', 'amber', 'Skill-wise reports', 'A score for each skill, not just a total', 'Two candidates with the same total can be very different people. The result breaks the score down by section, so you can see who is strong in the skill you care about most.', ['Overall score and rank among everyone tested', 'Section-wise marks for every attempt', 'Correct, incorrect and skipped counts', 'Question-by-question solutions for the candidate'], ['/analytics', 'More about reports']); ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-mock">
                            <div class="erp-mock-head">Ananya S. <small>Rank #5 of 140</small></div>
                            <div class="erp-mock-body">
                                <div class="erp-stat"><span>Overall</span><strong>68%</strong></div>
                                <?php foreach ([['Spreadsheets', 86], ['Written English', 74], ['Accounting basics', 48]] as [$label, $pct]): ?>
                                <div class="erp-bar">
                                    <div><span><?= e($label) ?></span><span><?= e($pct) ?>%</span></div>
                                    <p class="track"><i style="width: <?= e($pct) ?>%"></i></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="oes-feature oes-span-4" id="delivery">
                    <?php $feature_text('bi-link-45deg', 'cyan', 'Delivery', 'Send it to anyone with a link', 'Candidates you already know take the test in their own panel. For everyone else, share a public link that opens without an account.', ['Works on a phone, tablet or computer', 'A timer on every test', 'English and Hindi on the same test', 'Your own address and logo'], ['/online-exam-software', 'More about the exam software']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="certificates">
                    <?php $feature_text('bi-patch-check', 'green', 'Certificates', 'Certify the skill once it is proven', 'Design a certificate in the panel and issue it to the people who earned it. Anyone they show it to can check it is genuine.', ['Design the layout yourself, with your logo', 'A QR code on every certificate', 'A public page that verifies each one', 'Print or save as PDF'], ['/certificates', 'More about certificates']); ?>
                </article>

                <article class="oes-feature oes-span-4" id="team">
                    <?php $feature_text('bi-people', 'indigo', 'Team &amp; roles', 'Let each expert own their skill', 'The person who knows a skill best should write its questions. Give every trainer or interviewer their own login, limited to what they need.', ['Separate logins for staff and trainers', 'Choose which sections each person can open', 'Limit a trainer to their assigned courses', 'The owner always keeps full access'], ['/features', 'See all features']); ?>
                </article>

            </div>
        </div>
    </section>

    <section class="erp-section pt-0">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>Want to see a skill assessment built for your role?</h2>
                    <p>Tell us the skills you hire or train for and we will walk you through it.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= QUALIFICATIONS VS SKILLS ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container" style="max-width: 980px;">
            <div class="erp-head">
                <span class="erp-eyebrow">Qualifications vs skills</span>
                <h2>What changes when you test the skill itself</h2>
                <p>A degree or a CV tells you what someone studied. An assessment tells you what they can do today.</p>
            </div>
            <?php $compare = [['What you learn', 'Where someone studied and for how long', 'What they can do, skill by skill'], ['Comparing people', 'CVs written in different ways, read one at a time', 'The same test and the same marking for everyone'], ['Time to shortlist', 'Days of reading applications and phone screens', 'A ranked list as soon as candidates submit'], ['Fairness', 'Depends on who reads the application', 'Objective questions marked automatically'], ['After the result', 'A yes or a no', 'A section-wise breakdown that shows what to work on'], ['Next time', 'Start the screening again from scratch', 'Reuse the same questions and tests']]; ?>
            <div class="oes-compare-wrap">
                <div class="table-responsive">
                    <table class="oes-compare">
                        <thead>
                            <tr>
                                <th scope="col"><span class="visually-hidden">Stage</span></th>
                                <th scope="col"><i class="bi bi-file-earmark-person me-1"></i>CVs &amp; qualifications</th>
                                <th scope="col" class="online"><i class="bi bi-tools me-1"></i>Skill-based assessment</th>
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

    <!-- ================= SKILLS YOU CAN ASSESS ================= -->
    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Skills you can assess</span>
                <h2>Any skill you can write questions for</h2>
                <p>The question bank is yours, so the assessment covers exactly what your role or course needs.</p>
            </div>
            <?php $skills = [['bi-calculator', 'amber', 'Numerical &amp; reasoning', 'Arithmetic, data interpretation, logical and analytical reasoning.'], ['bi-chat-left-text', 'violet', 'Language &amp; communication', 'Grammar, comprehension and business writing, in English or Hindi.'], ['bi-laptop', 'blue', 'Computer &amp; office skills', 'Spreadsheets, word processing, email and everyday digital tools.'], ['bi-code-slash', 'cyan', 'Technical knowledge', 'Programming concepts, databases, networking and engineering subjects.'], ['bi-briefcase', 'green', 'Job &amp; domain knowledge', 'Accounting, sales, banking, healthcare, retail and other role-specific topics.'], ['bi-shield-check', 'rose', 'Compliance &amp; safety', 'Workplace policies, safety procedures and process knowledge after training.']]; ?>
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
                <h2>Skill assessments for hiring, training and teaching</h2>
                <p>The same platform, set up around the skills you care about.</p>
            </div>
            <?php $audiences = [['/use-cases/recruitment', 'bi-person-check', 'green', 'Recruiters &amp; HR teams', 'Screen applicants on the skills of the role before the interview.'], ['/use-cases/corporate', 'bi-briefcase', 'amber', 'Corporate training', 'Check what employees can do before and after each programme.'], ['/use-cases/universities', 'bi-bank', 'violet', 'Colleges &amp; placement cells', 'Get students ready for placement tests and find skill gaps early.'], ['/use-cases/coaching', 'bi-easel2', 'blue', 'Skill &amp; coaching institutes', 'Test every batch on what the course taught and certify the result.'], ['/aptitude-tests', 'bi-lightbulb', 'rose', 'Aptitude tests', 'Add reasoning and numerical sections alongside job skills.'], ['/technical-assessment', 'bi-code-slash', 'cyan', 'Technical assessment', 'Assess technical knowledge for engineering and IT roles.']]; ?>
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
    <?php /* The questions live in app/utils/seo.py (SKILL_ASSESSMENT_FAQ_GROUPS), which
       also publishes them as FAQPage structured data for search engines and AI. */ ?>
    <?php $groups = ((!empty($seo) && !empty($seo['faq_groups'])) ? $seo['faq_groups'] : []); ?>
    <?php if (!empty($groups)): ?>
    <section class="erp-section" id="faq">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Questions</span>
                <h2>Skill-based assessments, explained</h2>
                <p>Short answers to what hiring and training teams ask us most before they start testing skills.</p>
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