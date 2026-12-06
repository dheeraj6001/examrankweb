<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Features<?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<link rel="stylesheet" href="<?= e($this->url($this->asset('themes/examrankers/css/exam-software.css', true))) ?>">
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<?php $img = $this->asset('themes/examrankers/img/'); ?>
<?php /* The features, in the order an exam happens. Each group has three cards: the
  first is the tall one on the left and may carry a picture (`image`, or a grid
  of `tiles`); the other two sit beside it and may end with a row of `chips`. */ ?>
<?php $groups = [['id' => 'create', 'icon' => 'bi-pencil-square', 'color' => 'blue', 'name' => 'Create', 'title' => 'Build your question bank and your tests', 'text' => 'Everything that happens before exam day: getting questions in, organising them, and turning them into a paper.', 'features' => [['id' => 'question-types', 'icon' => 'bi-ui-checks', 'color' => 'cyan', 'tag' => 'Question types', 'title' => 'Advanced question types', 'text' => 'Assessments keep evolving, so we give you ten question types to choose from. Mark questions by difficulty, add answer explanations, and tag questions privately — candidates never see the tags.', 'checks' => ['Marks by difficulty level', 'Answer explanations for every question', 'Private tags to organise your bank', 'Maths and science formulas shown properly'], 'tiles' => [['bi-ui-radios', 'blue', 'Multiple choice'], ['bi-ui-checks', 'violet', 'Multiple correct'], ['bi-input-cursor-text', 'green', 'Fill in the blank'], ['bi-arrow-left-right', 'amber', 'Matching'], ['bi-hand-index', 'cyan', 'Drag and match'], ['bi-toggles', 'rose', 'Yes / No'], ['bi-check2-square', 'indigo', 'True / False'], ['bi-textarea-t', 'teal', 'Essay'], ['bi-diagram-3', 'blue', 'Scenario-based'], ['bi-play-btn', 'violet', 'Audio &amp; video']]], ['id' => 'question-bank', 'icon' => 'bi-cloud-arrow-up', 'color' => 'rose', 'tag' => 'Question bank &amp; import', 'title' => 'Bring in the papers you already have', 'text' => 'Upload a Word, Excel or PDF file and its questions, options and answers are read into your question bank. You check each one before it is saved.', 'checks' => ['Import from Word, Excel and PDF', 'Passages with their own set of questions', 'Organised by subject and difficulty'], 'chips' => [['bi-file-earmark-pdf', 'PDF'], ['bi-file-earmark-word', 'Word'], ['bi-file-earmark-excel', 'Excel']]], ['id' => 'ai-questions', 'icon' => 'bi-stars', 'color' => 'violet', 'tag' => 'AI question generator', 'title' => 'Let AI draft questions from your notes', 'text' => 'Upload a PDF of your study material and get a set of questions drafted from it. Edit what you like, drop what you don\'t, and add the rest to your bank.', 'checks' => ['Questions drafted from your own PDF', 'In English or Hindi', 'Nothing is saved until you approve it']]]], ['id' => 'conduct', 'icon' => 'bi-play-circle', 'color' => 'violet', 'name' => 'Conduct', 'title' => 'Run the exam, for every candidate, on any device', 'text' => 'What your students see on exam day, and what keeps the exam fair while they take it.', 'features' => [['id' => 'multilingual', 'icon' => 'bi-translate', 'color' => 'blue', 'tag' => 'Multilingual', 'title' => 'Assess in the languages your candidates speak', 'text' => 'The whole interface is available in the world\'s most widely used languages, so you can run exams in many languages and reach more candidates. We keep adding new ones.', 'checks' => ['Run the same exam in several languages', 'Your own layout, colors and logo', 'New languages added regularly', 'Candidates switch language during the exam'], 'image' => 'feature02.png', 'alt' => 'Multilingual online assessment software'], ['id' => 'proctoring', 'icon' => 'bi-shield-check', 'color' => 'rose', 'tag' => 'Proctoring', 'title' => 'Well-equipped proctoring tools', 'text' => 'Candidates confirm their identity in three authentication steps and take the exam in a secure browser, with human, automated and live proctoring options to choose from.', 'checks' => ['Three-step identity verification', 'Secure exam browser', 'Human, automated and live proctoring']], ['id' => 'exam-screen', 'icon' => 'bi-window-sidebar', 'color' => 'amber', 'tag' => 'Exam screen', 'title' => 'An exam screen candidates already understand', 'text' => 'The layout follows the computer-based tests students know: a timer, sections, and a palette that shows what is answered and what is left.', 'checks' => ['Timer and section-wise questions', 'Question palette and mark for review', 'Works in the browser on phone or computer'], 'chips' => [['bi-clock', 'Timer'], ['bi-grid-3x3-gap', 'Palette'], ['bi-flag', 'Mark for review']]]]], ['id' => 'evaluate', 'icon' => 'bi-clipboard-data', 'color' => 'amber', 'name' => 'Evaluate', 'title' => 'Results, reports and certificates', 'text' => 'What happens the moment a candidate presses submit, and what you can hand them afterwards.', 'features' => [['id' => 'results', 'icon' => 'bi-clipboard-data', 'color' => 'violet', 'tag' => 'Results', 'title' => 'Detailed, automatic results', 'text' => 'As soon as students finish, answer sheets are evaluated automatically — no invigilator needed — and the system produces thorough results broken down across topics.', 'checks' => ['Automatic evaluation the moment a test ends', 'Topic-wise breakdown of every result', 'Consistent grading for every candidate', 'Negative marking applied for you', 'Rank among everyone who took the test'], 'image' => 'feature03.webp', 'alt' => 'Detailed comprehensive exam results report'], ['id' => 'print', 'icon' => 'bi-printer', 'color' => 'amber', 'tag' => 'Print', 'title' => 'Print reports, scores and tests', 'text' => 'Print well-designed reports, test papers and score sheets in a click — with clear content, charts and all the detail exam managers and candidates need.', 'checks' => ['Printable reports with charts', 'Score sheets and result cards', 'Test papers ready for offline exams'], 'chips' => [['bi-file-earmark-bar-graph', 'Reports'], ['bi-award', 'Scores'], ['bi-file-earmark-text', 'Test papers']]], ['id' => 'certificates', 'icon' => 'bi-patch-check', 'color' => 'green', 'tag' => 'Certificates', 'title' => 'Certificates anyone can verify', 'text' => 'Design a certificate in the panel and issue it to the students who earned it. Each carries a QR code that opens a public page confirming it is genuine.', 'checks' => ['Your own design and logo', 'QR code on every certificate', 'Print or save as PDF']]]], ['id' => 'sell', 'icon' => 'bi-shop', 'color' => 'green', 'name' => 'Sell &amp; manage', 'title' => 'Sell your exams and run your team', 'text' => 'Turn your tests into a product students can buy, on your own address, with your staff working alongside you.', 'features' => [['id' => 'sell-exams', 'icon' => 'bi-shop', 'color' => 'green', 'tag' => 'Online exam store', 'title' => 'Sell your exams online', 'text' => 'Set up your own online store: pick your exams, bundle them into packages or test series and set the price. Each time a payment is approved, the money goes straight to your account and the candidate can start the test right away.', 'checks' => ['Bundle tests into packages and test series', 'Set your own price for every package', 'Candidates start as soon as payment is approved', 'Add e-books and documents to a package'], 'image' => 'feature01.png', 'alt' => 'Online exam store to sell test series'], ['id' => 'branding', 'icon' => 'bi-globe2', 'color' => 'cyan', 'tag' => 'Your brand', 'title' => 'Your name on every screen', 'text' => 'The panel runs on your own address with your logo, so students deal with your institute from sign-in to certificate.', 'checks' => ['Your own address', 'Your logo and site title', 'A website theme and blog for your institute']], ['id' => 'team', 'icon' => 'bi-people', 'color' => 'indigo', 'tag' => 'Team &amp; roles', 'title' => 'A login for every teacher', 'text' => 'Give staff their own logins and decide which parts of the panel each one can open. You keep full access.', 'checks' => ['Separate staff and teacher logins', 'Permissions by section', 'Teachers limited to their own courses']]]]]; ?>

<?php /* One feature card's text: coloured icon + label, title, text and ticks. */ ?>
<?php $macros['feature_text'] = $feature_text = function ($f) { ?>
<div class="oes-feature-text">
    <div class="oes-feature-head">
        <span class="erp-icon erp-c-<?= e($f['color']) ?>"><i class="bi <?= e($f['icon']) ?>"></i></span>
        <span class="erp-eyebrow"><?= $f['tag'] ?></span>
    </div>
    <h3><?= e($f['title']) ?></h3>
    <p><?= e($f['text']) ?></p>
    <ul class="erp-checks">
        <?php foreach ($f['checks'] as $c): ?>
        <li><i class="bi bi-check-circle-fill"></i><?= e($c) ?></li>
        <?php endforeach; ?>
    </ul>
    <?php if (!empty($f['chips'])): ?>
    <div class="oes-chips">
        <?php foreach ($f['chips'] as [$icon, $label]): ?>
        <span><i class="bi <?= e($icon) ?>"></i><?= e($label) ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php }; ?>

<main class="er-page">

    <!-- ================= HERO ================= -->
    <section class="erp-hero oes-hero-center">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-stars"></i> Features</span>
            <h1 class="erp-title">Everything you need to <span>create, sell and secure</span> online exams</h1>
            <p class="erp-sub">From selling test series to multilingual exams, automatic results and proctoring — all in one online test platform.</p>
            <div class="erp-actions">
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
                <a href="#all-features" class="erp-btn erp-btn-ghost">See the full list</a>
            </div>
        </div>
    </section>

    <!-- ================= THE FOUR GROUPS ================= -->
    <section>
        <div class="container">
            <nav class="oes-highlights" aria-label="Feature groups">
                <?php foreach ($groups as $g): ?>
                <a class="oes-highlight" href="#<?= e($g['id']) ?>">
                    <span class="erp-icon erp-c-<?= e($g['color']) ?>"><i class="bi <?= e($g['icon']) ?>"></i></span>
                    <span>
                        <strong><?= $g['name'] ?></strong>
                        <small><?php $list1 = $g['features']; foreach ($list1 as $i1 => $f): $loop1 = $this->loop($i1, $list1); ?><?= $f['tag'] ?><?= e((!!empty($loop1['last']) ? ', ' : '')) ?><?php endforeach; ?></small>
                    </span>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <!-- ================= FEATURES, GROUP BY GROUP ================= -->
    <?php $list2 = $groups; foreach ($list2 as $i2 => $g): $loop2 = $this->loop($i2, $list2); ?>
    <section class="oes-group<?= e((($loop2['index'] % 2 == 0) ? ' oes-group-alt' : '')) ?>" id="<?= e($g['id']) ?>">
        <div class="container">
            <div class="oes-group-head">
                <span class="oes-group-num" aria-hidden="true">0<?= e($loop2['index']) ?></span>
                <div>
                    <span class="erp-eyebrow"><?= $g['name'] ?></span>
                    <h2><?= e($g['title']) ?></h2>
                    <p><?= e($g['text']) ?></p>
                </div>
            </div>
            <div class="oes-bento">
                <?php $list3 = $g['features']; foreach ($list3 as $i3 => $f): $loop3 = $this->loop($i3, $list3); ?>
                <article class="oes-feature <?= e((!empty($loop3['first']) ? 'oes-span-7 oes-tall' : 'oes-span-5')) ?>" id="<?= e($f['id']) ?>">
                    <?php $feature_text($f); ?>
                    <?php if (!empty($f['image'])): ?>
                    <div class="oes-visual">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($img)) ?><?= e($f['image']) ?>" alt="<?= e($f['alt']) ?>">
                    </div>
                    <?php elseif (!empty($f['tiles'])): ?>
                    <div class="oes-visual" aria-hidden="true">
                        <div class="erp-tiles oes-tiles-3">
                            <?php foreach ($f['tiles'] as [$icon, $color, $label]): ?>
                            <div class="erp-tile"><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= $label ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if (($loop2['index'] == 2)): ?>
    <section class="erp-section">
        <div class="container">
            <div class="erp-band">
                <div>
                    <h2>See these features on your own exam</h2>
                    <p>Bring a paper you already use and we will set it up with you in a free demo.</p>
                </div>
                <a href="<?= BASE_PATH ?>/contact" class="erp-btn erp-btn-primary" data-demo-popup>Book a free demo <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php endforeach; ?>

    <!-- ================= THE FULL LIST ================= -->
    <section class="erp-section" id="all-features">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">The full list</span>
                <h2>Every feature, at a glance</h2>
                <p>The same features as above, in a list you can scan in a minute.</p>
            </div>
            <?php $index = [['bi-pencil-square', 'blue', 'Create', ['Question bank by subject and difficulty', 'Import from Word, Excel and PDF', 'AI questions from a PDF', 'Passage-based questions', 'Solutions stored with questions', 'Maths and science formulas', 'Tests split into sections']], ['bi-play-circle', 'violet', 'Conduct', ['Runs in any web browser', 'Timer and question palette', 'Mark for review', 'Language switch during the exam', 'Public test links, no account needed', 'Student panel with all their tests', 'Bookmarks for revision']], ['bi-clipboard-data', 'amber', 'Evaluate', ['Automatic marking on submit', 'Negative marking', 'Rank among all candidates', 'Solutions after the test', 'Reports for every attempt', 'Marks entry for paper exams', 'Certificates with QR verification']], ['bi-shop', 'green', 'Sell &amp; manage', ['Paid test packages', 'Online payment', 'E-books and documents in packages', 'Your own address and logo', 'Staff logins with permissions', 'Student ID cards', 'Fees, invoices and attendance']]]; ?>
            <div class="oes-index">
                <?php foreach ($index as [$icon, $color, $name, $items]): ?>
                <div>
                    <h3><span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span><?= $name ?></h3>
                    <ul class="erp-checks">
                        <?php foreach ($items as $item): ?>
                        <li><i class="bi bi-check-lg"></i><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================= OTHER MODULES ================= -->
    <section class="erp-section erp-section-alt">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">More than exams</span>
                <h2>Modules that run the rest of your institute</h2>
                <p>They share the same student records, so nothing is entered twice.</p>
            </div>
            <?php $modules = [['bi-calendar2-check', 'green', 'Attendance', 'Students check in by scanning a QR code; you get a report for every session.'], ['bi-journal-check', 'blue', 'Offline exams', 'Enter marks for exams held on paper and keep them beside online results.'], ['bi-person-vcard', 'amber', 'ID cards', 'Design student ID cards and print them for a whole batch.'], ['bi-cash-coin', 'rose', 'Fees &amp; invoices', 'Record fee payments and raise invoices from the panel.'], ['bi-book', 'cyan', 'Books &amp; documents', 'Share e-books and study documents with the right students.'], ['bi-inbox', 'indigo', 'Enquiries', 'Admission enquiries from your website arrive in one inbox.'], ['bi-megaphone', 'violet', 'Lead ads', 'Leads from Facebook and Instagram ads land in the panel.'], ['bi-palette', 'teal', 'Website &amp; blog', 'Choose a theme for your public site and publish posts.']]; ?>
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
            <p class="text-center mt-4 mb-0"><a href="<?= BASE_PATH ?>/online-exam-software" class="erp-link" style="text-decoration: none;">How the online exam software works <i class="bi bi-arrow-right"></i></a></p>
        </div>
    </section>

    <!-- ================= FAQ ================= -->
    <?php /* The questions live in app/utils/seo.py (FEATURES_FAQ), which also
       publishes them as FAQPage structured data for search engines and AI. */ ?>
    <?php $faqs = ((!empty($seo) && !empty($seo['faq'])) ? $seo['faq'] : []); ?>
    <?php if (!empty($faqs)): ?>
    <section class="erp-section" id="faq">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="oes-faq-side">
                        <span class="erp-eyebrow">Questions</span>
                        <h2>About these features</h2>
                        <p>What institutes usually ask before they start using them.</p>
                        <a href="<?= BASE_PATH ?>/faqs" class="erp-link">See all FAQs <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <?php $list4 = $faqs; foreach ($list4 as $i4 => [$question, $answer]): $loop4 = $this->loop($i4, $list4); ?>
                    <details class="erp-faq"<?php if (!empty($loop4['first'])): ?> open<?php endif; ?>>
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