<?php
/*
 * ExamRankers brand details and SEO for every page: title, description,
 * FAQ (also used as FAQPage structured data) and sitemap settings.
 * Copied from backend/app/utils/seo.py. Seo (index.php) reads this file.
 */
defined('APP_ROOT') || exit;

return [
    'brand' => [
        'name' => 'ExamRankers',
        'legal_name' => 'ExamRankers Technologies Pvt. Ltd.',
        'founding_year' => '2016',
        'email' => 'info@examrankers.com',
        'telephone' => '+91-8874954655',
        'whatsapp' => '918874954655',
        'logo' => '/static/themes/examrankers/img/logo.png',
        'og_image' => '/static/themes/examrankers/img/og-image.png',
        'description' => 'Online exam software with AI proctoring, auto-marking, question banks and instant rank lists for coaching institutes, universities, recruiters and government exams.',
        'language' => 'en-IN',
        'locale' => 'en_IN',
        'app_category' => 'EducationalApplication',
        'image_alt' => 'ExamRankers – online exam software',
        'blog_topic' => 'running better online exams and assessments',
        'audience' => 'coaching institutes, schools, universities, recruiters, HR and training teams and government exam bodies',
    ],
    'pages' => [
        'home' => [
            'title' => 'Online Exam Software with AI Proctoring | ExamRankers',
            'keywords' => ['online exam software', 'AI proctoring', 'online examination system', 'CBT software', 'online test platform', 'ExamRankers'],
            'description' => 'Run secure online exams with AI proctoring, auto-marking, question banks and instant rank lists. Free 30-day trial, set up in under 30 minutes.',
            'name' => 'Home',
            'priority' => '1.0',
            'changefreq' => 'weekly',
            'product' => true,
        ],
        'online-exam-software' => [
            'title' => 'Online Exam Software & CBT Platform | ExamRankers',
            'keywords' => ['online exam software', 'CBT platform', 'computer based test software', 'online examination system', 'exam software India'],
            'description' => 'Online exam software with a question bank, question import from PDF, Word and Excel, exams in English and Hindi, automatic marking, ranks and certificates.',
            'name' => 'Online Exam Software',
            'priority' => '0.9',
            'product' => true,
            'faq' => [
                [
                    'What is online exam software?',
                    'It is a platform for creating, delivering and marking exams on a computer or phone instead of on paper. You build a question bank, assemble a test from it, candidates take the test in a browser, and objective questions are marked automatically.',
                ],
                [
                    'Do candidates need to install anything?',
                    'No. Students sign in to their panel in an ordinary web browser on a phone, tablet or computer. A test can also be shared as a public link that anyone can open without an account.',
                ],
                [
                    'Can I bring in the questions I already have?',
                    'Yes. Questions can be imported in bulk from Word, Excel and PDF files, typed in one by one, or generated from a PDF with AI and reviewed before you use them.',
                ],
                [
                    'Which languages can an exam be in?',
                    'English and Hindi. A question can carry both versions, and candidates switch between them on the exam screen whenever they like.',
                ],
                [
                    'How are exams marked?',
                    'Objective questions are scored as soon as the candidate submits, including negative marking where you have set it. Candidates then see their score, their rank and the solutions.',
                ],
                [
                    'Can I run it under my own name?',
                    'Yes. The panel runs on your own address with your logo, so students see your institute throughout.',
                ],
                [
                    'Can I charge for tests?',
                    'Yes. Tests can be grouped into packages and sold to students with online payment, or assigned to students directly.',
                ],
                [
                    'Can my teachers have their own logins?',
                    'Yes. Each staff member gets a separate login, and you choose which sections they can open. A teacher can also be limited to the courses assigned to them.',
                ],
                [
                    'What about exams we still hold on paper?',
                    'Marks for paper exams can be entered in the offline exams module, so a student\'s online and offline results are kept together.',
                ],
                [
                    'Can students get a certificate?',
                    'Yes. You design the certificate in the panel and issue it to students. Each one can be verified online by anyone who receives it.',
                ],
            ],
            'features' => [
                'Question bank organised by subject and difficulty',
                'Question import from PDF, Word (.doc, .docx) and Excel (.xlsx)',
                'AI question generation from a PDF',
                'Single-answer, multiple-answer, numerical and passage-based questions',
                'Exams in English and Hindi with a language switch for candidates',
                'Automatic marking with negative marking',
                'Instant scores, ranks and solutions',
                'Student panel on the institute\'s own branded address',
                'Paid test packages with online payment',
                'Certificates with QR code verification',
                'Separate staff and teacher logins with permissions',
            ],
        ],
        'online-test-panel' => [
            'title' => 'Online Test Panel – Create, Run & Grade Exams | ExamRankers',
            'keywords' => ['online test panel', 'create online exam', 'online exam grading', 'test series platform', 'exam panel'],
            'description' => 'One online test panel to build question banks, schedule tests and publish results the moment candidates submit. MCQ, numerical and subjective questions.',
            'name' => 'Online Test Panel',
            'priority' => '0.9',
            'product' => true,
        ],
        'ai-proctoring' => [
            'title' => 'AI Proctoring Software for Online Exams | ExamRankers',
            'keywords' => ['AI proctoring software', 'online exam proctoring', 'remote proctoring', 'cheating prevention online exams', 'webcam proctoring'],
            'description' => 'AI proctoring that monitors 8 signals in real time – face, voice, tab switches and more – and flags genuine malpractice without penalising honest candidates.',
            'name' => 'AI Proctoring',
            'priority' => '0.9',
            'product' => true,
        ],
        'question-bank' => [
            'title' => 'Question Bank Software – Reuse & Randomise | ExamRankers',
            'keywords' => ['question bank software', 'randomise questions', 'question bank management', 'exam question pool', 'reusable questions'],
            'description' => 'Build, tag and reuse a question bank across unlimited exams. Every question type, bulk import from Word and Excel, and smart randomisation per candidate.',
            'name' => 'Question Bank',
            'priority' => '0.8',
            'product' => true,
        ],
        'live-exams' => [
            'title' => 'Live Online Exams at Scale – Zero Downtime | ExamRankers',
            'keywords' => ['live online exams', 'large scale online exams', 'high concurrency exam platform', 'zero downtime exams', 'mass online exam'],
            'description' => 'Run live online exams on auto-scaling infrastructure with real-time candidate monitoring, browser lockdown and instant results, built for high-stakes exam days.',
            'name' => 'Live Exams',
            'priority' => '0.8',
            'product' => true,
        ],
        'analytics' => [
            'title' => 'Exam Analytics & Instant Rank Lists | ExamRankers',
            'keywords' => ['exam analytics', 'instant rank list', 'online exam results', 'test performance analytics', 'rank list generator'],
            'description' => 'Instant rank lists, topic-wise heatmaps, cohort trends and one-click exports. Turn every online exam into actionable insight for students and teachers.',
            'name' => 'Analytics',
            'priority' => '0.8',
            'product' => true,
        ],
        'certificates' => [
            'title' => 'QR-Verified Digital Certificates for Exams | ExamRankers',
            'keywords' => ['digital certificates', 'QR verified certificates', 'exam certificates', 'online certificate generator'],
            'description' => 'Auto-generate branded, tamper-proof digital certificates with QR verification the moment results are published – shareable on LinkedIn, verified in seconds.',
            'name' => 'Certificates',
            'priority' => '0.7',
            'product' => true,
        ],
        'psychometric' => [
            'title' => 'Psychometric Tests for Hiring & Development | ExamRankers',
            'keywords' => ['psychometric tests', 'psychometric assessment', 'hiring psychometric test', 'personality assessment online'],
            'description' => 'Scientifically validated personality, cognitive and behavioural assessments that predict job performance, with reports that tell you what to do next.',
            'name' => 'Psychometric Tests',
            'priority' => '0.8',
            'product' => true,
        ],
        'aptitude-tests' => [
            'title' => 'Online Aptitude Tests for Recruitment | ExamRankers',
            'keywords' => ['online aptitude test', 'aptitude test for recruitment', 'pre-employment aptitude test', 'aptitude assessment'],
            'description' => 'Pre-built numerical, logical, verbal and abstract reasoning aptitude tests to measure candidates\' core abilities and shortlist the right people faster.',
            'name' => 'Aptitude Tests',
            'priority' => '0.7',
            'product' => true,
        ],
        'skill-based-assessments' => [
            'title' => 'Skill-Based Assessments – Test Real Skills | ExamRankers',
            'keywords' => ['skill based assessment', 'skills test online', 'skill assessment platform', 'test real skills'],
            'description' => 'Build skill-based assessments with a section for every skill. Automatic marking, skill-wise scores, ranks and QR-verified certificates for hiring and training.',
            'name' => 'Skill-Based Assessments',
            'priority' => '0.8',
            'product' => true,
            'faq' => [
                [
                    'What is a skill-based assessment?',
                    'It is a test built around the specific skills a job, course or certification needs. Each skill is tested in its own section and scored separately, so the result shows what a person can do rather than only what they have studied.',
                ],
                [
                    'Why do skill-based assessments matter?',
                    'A CV or a degree shows what someone studied, not whether they can do the work. Testing the skill directly lets you confirm a person is ready for the role or task before you hire, promote or certify them, and every candidate is judged on the same questions.',
                ],
                [
                    'Which industries use skill-based assessments?',
                    'Any field where the work depends on a skill you can test. They are common in IT and software, healthcare, manufacturing, banking and finance, retail and BPO, and in colleges and training institutes preparing students for those jobs.',
                ],
                [
                    'Which skills can I assess?',
                    'Any skill you can write questions for: numerical and reasoning ability, language, computer and office skills, technical knowledge, job-specific knowledge and compliance topics. The question bank is your own, so the assessment covers exactly what your role needs.',
                ],
                [
                    'Can a skill-based assessment be customised for my role?',
                    'Yes. You choose the skills, write or import the questions for each one, and set the difficulty, duration and marks, so the test matches a particular job, course or industry.',
                ],
                [
                    'Do I have to write all the questions myself?',
                    'No. Questions can be imported in bulk from Word, Excel and PDF files, or drafted by AI from a PDF of your own material. You review every question before it is saved.',
                ],
                [
                    'Can candidates take the assessment in Hindi?',
                    'Yes. A question can carry both English and Hindi versions, and candidates switch between them on the test screen whenever they like.',
                ],
                [
                    'How are skill-based assessments conducted?',
                    'Usually online: candidates take the test in a web browser on a phone, tablet or computer and are marked automatically. If you prefer pen and paper, the test paper can be printed and the marks entered afterwards, so online and offline results are kept together.',
                ],
                [
                    'Do candidates need an account or an app?',
                    'No app is needed; the test runs in a web browser on a phone, tablet or computer. Candidates can sign in to their own panel, or you can share a public link that opens without an account.',
                ],
                [
                    'How quickly are results ready?',
                    'Objective questions are marked the moment the test is submitted, including negative marking where you have set it, so the ranked list is ready as soon as candidates finish.',
                ],
                [
                    'How do I get a score for each skill?',
                    'Create the test with one section per skill. When a candidate submits, the result shows the overall score and rank together with the marks for every section.',
                ],
                [
                    'Can I issue a certificate for a skill?',
                    'Yes. You design the certificate in the panel and issue it to the people who earned it. Each one carries a QR code that anyone can scan to verify it.',
                ],
            ],
            'faq_groups' => [
                [
                    'basics',
                    'bi-question-circle',
                    'blue',
                    'The basics',
                    [
                        [
                            'What is a skill-based assessment?',
                            'It is a test built around the specific skills a job, course or certification needs. Each skill is tested in its own section and scored separately, so the result shows what a person can do rather than only what they have studied.',
                        ],
                        [
                            'Why do skill-based assessments matter?',
                            'A CV or a degree shows what someone studied, not whether they can do the work. Testing the skill directly lets you confirm a person is ready for the role or task before you hire, promote or certify them, and every candidate is judged on the same questions.',
                        ],
                        [
                            'Which industries use skill-based assessments?',
                            'Any field where the work depends on a skill you can test. They are common in IT and software, healthcare, manufacturing, banking and finance, retail and BPO, and in colleges and training institutes preparing students for those jobs.',
                        ],
                    ],
                ],
                [
                    'building',
                    'bi-pencil-square',
                    'violet',
                    'Building an assessment',
                    [
                        [
                            'Which skills can I assess?',
                            'Any skill you can write questions for: numerical and reasoning ability, language, computer and office skills, technical knowledge, job-specific knowledge and compliance topics. The question bank is your own, so the assessment covers exactly what your role needs.',
                        ],
                        [
                            'Can a skill-based assessment be customised for my role?',
                            'Yes. You choose the skills, write or import the questions for each one, and set the difficulty, duration and marks, so the test matches a particular job, course or industry.',
                        ],
                        [
                            'Do I have to write all the questions myself?',
                            'No. Questions can be imported in bulk from Word, Excel and PDF files, or drafted by AI from a PDF of your own material. You review every question before it is saved.',
                        ],
                        [
                            'Can candidates take the assessment in Hindi?',
                            'Yes. A question can carry both English and Hindi versions, and candidates switch between them on the test screen whenever they like.',
                        ],
                    ],
                ],
                [
                    'running',
                    'bi-play-circle',
                    'green',
                    'Running it and reading results',
                    [
                        [
                            'How are skill-based assessments conducted?',
                            'Usually online: candidates take the test in a web browser on a phone, tablet or computer and are marked automatically. If you prefer pen and paper, the test paper can be printed and the marks entered afterwards, so online and offline results are kept together.',
                        ],
                        [
                            'Do candidates need an account or an app?',
                            'No app is needed; the test runs in a web browser on a phone, tablet or computer. Candidates can sign in to their own panel, or you can share a public link that opens without an account.',
                        ],
                        [
                            'How quickly are results ready?',
                            'Objective questions are marked the moment the test is submitted, including negative marking where you have set it, so the ranked list is ready as soon as candidates finish.',
                        ],
                        [
                            'How do I get a score for each skill?',
                            'Create the test with one section per skill. When a candidate submits, the result shows the overall score and rank together with the marks for every section.',
                        ],
                        [
                            'Can I issue a certificate for a skill?',
                            'Yes. You design the certificate in the panel and issue it to the people who earned it. Each one carries a QR code that anyone can scan to verify it.',
                        ],
                    ],
                ],
            ],
            'features' => [
                'Tests divided into one section per skill',
                'Section-wise scores for every attempt',
                'Question bank organised by subject and difficulty',
                'Question import from PDF, Word and Excel',
                'AI question generation from a PDF',
                'Single-answer, multiple-answer, numerical and passage-based questions',
                'Automatic marking with negative marking, instant scores and ranks',
                'Public test links that open without an account',
                'Assessments in English and Hindi',
                'Certificates with QR code verification',
            ],
        ],
        'remote-work-assessment' => [
            'title' => 'Remote Work Assessment – Hire From Anywhere | ExamRankers',
            'keywords' => ['remote work assessment', 'remote hiring assessment', 'hire remote employees', 'online candidate assessment'],
            'description' => 'Assess remote candidates and distributed teams online. Share one link, test job and remote-work skills in a browser, and get automatic scores and ranks.',
            'name' => 'Remote Work Assessment',
            'priority' => '0.8',
            'product' => true,
            'faq' => [
                [
                    'What is a remote work assessment?',
                    'It is an online test that people take from wherever they are, used to hire for remote roles and to check the skills of a distributed team. It can cover the job itself and the abilities remote work depends on, such as clear writing and managing your own time.',
                ],
                [
                    'Why assess candidates remotely?',
                    'You can consider applicants from any city without arranging travel, a room or a supervisor. Everyone takes the same test and is marked in the same way, so the shortlist is ready sooner and is easier to defend.',
                ],
                [
                    'Who uses remote work assessments?',
                    'Companies hiring for remote, hybrid and work-from-home roles, teams spread across several offices, and colleges and training institutes whose students are tested by employers online.',
                ],
                [
                    'Which skills should a remote work assessment cover?',
                    'The knowledge of the role, plus the skills remote work leans on: written communication, time management, everyday digital tools, problem solving and handling company data safely at home. Each one can be a separate section with its own score.',
                ],
                [
                    'Can I use my own questions?',
                    'Yes. The question bank is your own. Questions can be typed in, imported in bulk from Word, Excel and PDF files, or drafted by AI from a PDF and reviewed before they are saved.',
                ],
                [
                    'Can I set a time limit?',
                    'Yes. Every test has a duration, and candidates see a timer on the test screen. The test is submitted when the time runs out.',
                ],
                [
                    'How do candidates take the assessment?',
                    'You share a test link by email or WhatsApp and they open it in a web browser. A public test needs no account; employees and regular candidates can also sign in to their own panel.',
                ],
                [
                    'Do candidates need a laptop or an app?',
                    'No. The test runs in an ordinary browser on a phone, tablet or computer, and there is nothing to install.',
                ],
                [
                    'How quickly do I get results?',
                    'Objective questions are marked the moment a test is submitted, including negative marking where you have set it. Scores, ranks and section-wise marks are available straight away.',
                ],
                [
                    'Can candidates take it in Hindi?',
                    'Yes. A question can carry both English and Hindi versions, and candidates switch between them on the test screen whenever they like.',
                ],
                [
                    'Can I use it for employees who already work remotely?',
                    'Yes. Assign a test after an online training programme to check what was learned, and issue a certificate with a QR code to the people who passed.',
                ],
            ],
            'faq_groups' => [
                [
                    'basics',
                    'bi-question-circle',
                    'blue',
                    'The basics',
                    [
                        [
                            'What is a remote work assessment?',
                            'It is an online test that people take from wherever they are, used to hire for remote roles and to check the skills of a distributed team. It can cover the job itself and the abilities remote work depends on, such as clear writing and managing your own time.',
                        ],
                        [
                            'Why assess candidates remotely?',
                            'You can consider applicants from any city without arranging travel, a room or a supervisor. Everyone takes the same test and is marked in the same way, so the shortlist is ready sooner and is easier to defend.',
                        ],
                        [
                            'Who uses remote work assessments?',
                            'Companies hiring for remote, hybrid and work-from-home roles, teams spread across several offices, and colleges and training institutes whose students are tested by employers online.',
                        ],
                    ],
                ],
                [
                    'building',
                    'bi-pencil-square',
                    'violet',
                    'Building an assessment',
                    [
                        [
                            'Which skills should a remote work assessment cover?',
                            'The knowledge of the role, plus the skills remote work leans on: written communication, time management, everyday digital tools, problem solving and handling company data safely at home. Each one can be a separate section with its own score.',
                        ],
                        [
                            'Can I use my own questions?',
                            'Yes. The question bank is your own. Questions can be typed in, imported in bulk from Word, Excel and PDF files, or drafted by AI from a PDF and reviewed before they are saved.',
                        ],
                        [
                            'Can I set a time limit?',
                            'Yes. Every test has a duration, and candidates see a timer on the test screen. The test is submitted when the time runs out.',
                        ],
                    ],
                ],
                [
                    'running',
                    'bi-play-circle',
                    'green',
                    'Running it and reading results',
                    [
                        [
                            'How do candidates take the assessment?',
                            'You share a test link by email or WhatsApp and they open it in a web browser. A public test needs no account; employees and regular candidates can also sign in to their own panel.',
                        ],
                        [
                            'Do candidates need a laptop or an app?',
                            'No. The test runs in an ordinary browser on a phone, tablet or computer, and there is nothing to install.',
                        ],
                        [
                            'How quickly do I get results?',
                            'Objective questions are marked the moment a test is submitted, including negative marking where you have set it. Scores, ranks and section-wise marks are available straight away.',
                        ],
                        [
                            'Can candidates take it in Hindi?',
                            'Yes. A question can carry both English and Hindi versions, and candidates switch between them on the test screen whenever they like.',
                        ],
                        [
                            'Can I use it for employees who already work remotely?',
                            'Yes. Assign a test after an online training programme to check what was learned, and issue a certificate with a QR code to the people who passed.',
                        ],
                    ],
                ],
            ],
            'features' => [
                'Public test links that open without an account',
                'Runs in a web browser on a phone, tablet or computer',
                'Timed tests divided into one section per skill',
                'Automatic marking with negative marking, instant scores and ranks',
                'Section-wise scores for every attempt',
                'Question import from PDF, Word and Excel',
                'AI question generation from a PDF',
                'Assessments in English and Hindi',
                'Separate logins and permissions for the hiring team',
                'Certificates with QR code verification',
            ],
        ],
        'talent-assessment-platform' => [
            'title' => 'Talent Assessment Platform for Hiring & L&D | ExamRankers',
            'keywords' => ['talent assessment platform', 'talent assessment software', 'hiring assessment', 'L&D assessment'],
            'description' => 'One talent assessment platform to screen applicants, measure training and certify skills. Your own question bank, automatic marking, ranks and branded tests.',
            'name' => 'Talent Assessment Platform',
            'priority' => '0.8',
            'product' => true,
            'faq' => [
                [
                    'What is a talent assessment platform?',
                    'It is software for testing people at every stage of their working life: screening applicants, checking what new joiners and employees have learned, and certifying a skill. Questions, tests, candidates and results are all kept in one place.',
                ],
                [
                    'Who is a talent assessment platform for?',
                    'Recruiters and HR teams screening applicants, learning and development teams measuring training, managers deciding on promotions, and colleges and training institutes preparing students for employer tests.',
                ],
                [
                    'How is it different from an online form or a spreadsheet?',
                    'A form collects answers for one round. A platform keeps a reusable question bank, marks tests automatically, ranks everyone who took them, gives each team member their own login and issues certificates that can be verified.',
                ],
                [
                    'What kinds of assessment can I build?',
                    'Any test you can write objective questions for: aptitude, communication, job skills, role knowledge and training checks. Each can be a section of one test, with its own score.',
                ],
                [
                    'Can I use the questions I already have?',
                    'Yes. Questions can be imported in bulk from Word, Excel and PDF files, typed in one by one, or drafted by AI from a PDF and reviewed before they are saved.',
                ],
                [
                    'Can it carry our own branding?',
                    'Yes. The candidate panel runs on your own address with your logo, so candidates see your company throughout.',
                ],
                [
                    'Can several people on my team use it?',
                    'Yes. Each recruiter, trainer or manager gets a separate login, and you choose which sections of the panel they can open.',
                ],
                [
                    'How do candidates take an assessment?',
                    'In a web browser on a phone, tablet or computer, with nothing to install. Applicants can open a public link without an account; employees sign in to their own panel.',
                ],
                [
                    'How are assessments marked?',
                    'Objective questions are scored the moment a test is submitted, including negative marking where you have set it. You see the overall score, the rank and the marks for every section.',
                ],
                [
                    'Can I use it for employees as well as applicants?',
                    'Yes. The same question bank and tests serve hiring, induction, training checks and internal promotions, so results for a person can be followed over time.',
                ],
                [
                    'Can I issue certificates?',
                    'Yes. You design the certificate in the panel and issue it to the people who earned it. Each one carries a QR code that anyone can scan to verify it.',
                ],
            ],
            'faq_groups' => [
                [
                    'basics',
                    'bi-question-circle',
                    'blue',
                    'The basics',
                    [
                        [
                            'What is a talent assessment platform?',
                            'It is software for testing people at every stage of their working life: screening applicants, checking what new joiners and employees have learned, and certifying a skill. Questions, tests, candidates and results are all kept in one place.',
                        ],
                        [
                            'Who is a talent assessment platform for?',
                            'Recruiters and HR teams screening applicants, learning and development teams measuring training, managers deciding on promotions, and colleges and training institutes preparing students for employer tests.',
                        ],
                        [
                            'How is it different from an online form or a spreadsheet?',
                            'A form collects answers for one round. A platform keeps a reusable question bank, marks tests automatically, ranks everyone who took them, gives each team member their own login and issues certificates that can be verified.',
                        ],
                    ],
                ],
                [
                    'building',
                    'bi-pencil-square',
                    'violet',
                    'Setting it up',
                    [
                        [
                            'What kinds of assessment can I build?',
                            'Any test you can write objective questions for: aptitude, communication, job skills, role knowledge and training checks. Each can be a section of one test, with its own score.',
                        ],
                        [
                            'Can I use the questions I already have?',
                            'Yes. Questions can be imported in bulk from Word, Excel and PDF files, typed in one by one, or drafted by AI from a PDF and reviewed before they are saved.',
                        ],
                        [
                            'Can it carry our own branding?',
                            'Yes. The candidate panel runs on your own address with your logo, so candidates see your company throughout.',
                        ],
                        [
                            'Can several people on my team use it?',
                            'Yes. Each recruiter, trainer or manager gets a separate login, and you choose which sections of the panel they can open.',
                        ],
                    ],
                ],
                [
                    'running',
                    'bi-play-circle',
                    'green',
                    'Running it and reading results',
                    [
                        [
                            'How do candidates take an assessment?',
                            'In a web browser on a phone, tablet or computer, with nothing to install. Applicants can open a public link without an account; employees sign in to their own panel.',
                        ],
                        [
                            'How are assessments marked?',
                            'Objective questions are scored the moment a test is submitted, including negative marking where you have set it. You see the overall score, the rank and the marks for every section.',
                        ],
                        [
                            'Can I use it for employees as well as applicants?',
                            'Yes. The same question bank and tests serve hiring, induction, training checks and internal promotions, so results for a person can be followed over time.',
                        ],
                        [
                            'Can I issue certificates?',
                            'Yes. You design the certificate in the panel and issue it to the people who earned it. Each one carries a QR code that anyone can scan to verify it.',
                        ],
                    ],
                ],
            ],
            'features' => [
                'One question bank organised by subject and difficulty',
                'Question import from PDF, Word and Excel',
                'AI question generation from a PDF',
                'Timed assessments divided into sections by skill or subject',
                'Public test links that open without an account',
                'Branded candidate panel on the organisation\'s own address',
                'Automatic marking with negative marking, instant scores and ranks',
                'Section-wise scores and reports for every attempt',
                'Separate logins and permissions for recruiters, trainers and managers',
                'Certificates with QR code verification',
            ],
        ],
        'technical-assessment' => [
            'title' => 'Technical & Coding Assessment Platform | ExamRankers',
            'keywords' => ['technical assessment platform', 'coding assessment', 'online coding test', 'developer skill test'],
            'description' => 'Evaluate technical skills with real-world coding tests in Python, Java, JavaScript, C++ and more: auto-graded, proctored and ready for campus or lateral hiring.',
            'name' => 'Technical Assessment',
            'priority' => '0.7',
            'product' => true,
        ],
        'recruitment-assessment' => [
            'title' => 'Recruitment Assessment Software for Hiring | ExamRankers',
            'keywords' => ['recruitment assessment software', 'candidate screening test', 'hiring test platform', 'online recruitment test'],
            'description' => 'Screen candidates with proctored recruitment assessments – aptitude, technical and psychometric tests – and make better hiring decisions with less effort.',
            'name' => 'Recruitment Assessment',
            'priority' => '0.7',
            'product' => true,
        ],
        'employee-training' => [
            'title' => 'Employee Training & Assessment Platform | ExamRankers',
            'keywords' => ['employee training platform', 'employee assessment', 'corporate training software', 'training and assessment'],
            'description' => 'Design tailored employee training programmes, assess learning with online tests and track progress – technical, soft-skill, leadership and compliance training.',
            'name' => 'Employee Training',
            'priority' => '0.6',
        ],
        'lms-software' => [
            'title' => 'Customisable LMS Software with Assessments | ExamRankers',
            'keywords' => ['LMS software', 'learning management system', 'custom LMS', 'LMS with assessments'],
            'description' => 'Flexible LMS with custom learning paths, multi-tenant reports, custom branding and built-in online assessments to track every learner\'s progress.',
            'name' => 'LMS Software',
            'priority' => '0.6',
        ],
        'teaching-app' => [
            'title' => 'Teaching App for Classes, Lessons & Tests | ExamRankers',
            'keywords' => ['teaching app', 'online classes app', 'coaching app', 'lessons and tests app'],
            'description' => 'An all-in-one teaching app to manage classes, share resources, run assignments and online tests, and track student progress from a single dashboard.',
            'name' => 'Teaching App',
            'priority' => '0.6',
        ],
        'online-learning' => [
            'title' => 'Online Learning Platform with Live Classes | ExamRankers',
            'keywords' => ['online learning platform', 'live classes platform', 'e-learning software', 'virtual classroom'],
            'description' => 'Online learning with student management, live classes, study materials and AI-proctored assessments – learning that works anytime, anywhere.',
            'name' => 'Online Learning',
            'priority' => '0.6',
        ],
        'features' => [
            'title' => 'Sell Online Test Series with Payments | ExamRankers',
            'keywords' => ['sell online test series', 'test series with payments', 'online test series platform', 'coaching test series software'],
            'description' => 'Create your own online exam store: package tests into test series, set prices and get paid instantly while candidates start their test right away.',
            'name' => 'Test Series Store',
            'priority' => '0.6',
            'faq' => [
                [
                    'Can I sell my test series online?',
                    'Yes. Group tests into packages, set a price for each, and students pay online. A student can start the tests in a package as soon as the payment goes through.',
                ],
                [
                    'Can I import the questions I already have?',
                    'Yes. Questions can be imported in bulk from Word, Excel and PDF files. Every imported question is shown for review before it is saved to your question bank.',
                ],
                [
                    'Can AI write questions for me?',
                    'Yes. Upload a PDF of your study material and the AI question generator drafts questions from it, in English or Hindi. You review and edit them before they are added.',
                ],
                [
                    'What does a student see during the exam?',
                    'A timer, the questions section by section, a question palette showing what is answered and what is left, and a mark-for-review button. Where a question has both languages, the student can switch.',
                ],
                [
                    'Are results ready immediately?',
                    'Yes. Objective questions are marked the moment the test is submitted, including negative marking. The student sees the score, rank and solutions, and the attempt appears in your reports.',
                ],
                [
                    'Can I print test papers and results?',
                    'Yes. Test papers can be printed for exams held on paper, and certificates, invoices and fee receipts can be printed or saved as PDF.',
                ],
                [
                    'Can my staff have their own logins?',
                    'Yes. Each staff member gets a separate login and you choose which sections they can open. A teacher can also be limited to the courses assigned to them.',
                ],
                [
                    'Does it work on a phone?',
                    'Yes. The student panel and the exam screen run in the web browser on a phone, tablet or computer, with nothing to install.',
                ],
            ],
        ],
        'services' => [
            'title' => 'Online Exam Platform Features | ExamRankers',
            'keywords' => ['online exam platform features', 'exam platform', 'online exam services', 'assessment features'],
            'description' => 'Every feature to create, conduct and analyse exams at scale: 10+ question types, AI question generation, multi-layer proctoring and instant reports.',
            'name' => 'Features',
            'priority' => '0.8',
            'product' => true,
        ],
        'products' => [
            'title' => 'Assessment Products – Exams, Hiring & Training | ExamRankers',
            'keywords' => ['assessment products', 'online exams', 'hiring assessments', 'employee training tests'],
            'description' => 'Online exams, recruitment assessments, psychometric tests, training and more – every ExamRankers product runs on one proven online test panel engine.',
            'name' => 'Products',
            'priority' => '0.7',
        ],
        'test-library' => [
            'title' => 'Test Library – Ready-made Skill Assessments | ExamRankers',
            'keywords' => ['test library', 'ready-made assessments', 'skill test library', 'online assessment tests'],
            'description' => 'Browse a library of ready-made tests and skill assessments to measure knowledge, aptitude and job skills – use as-is or customise for your needs.',
            'name' => 'Test Library',
            'priority' => '0.5',
        ],
        'pricing' => [
            'title' => 'Pricing – Online Exam Software Plans | ExamRankers',
            'keywords' => ['online exam software pricing', 'exam software plans', 'ExamRankers pricing', 'online test platform cost'],
            'description' => 'Simple plans for every organisation. Start free for 30 days with no credit card, then upgrade or cancel anytime. Compare every feature by plan.',
            'name' => 'Pricing',
            'priority' => '0.9',
            'changefreq' => 'monthly',
        ],
        'case-studies' => [
            'title' => 'Customer Success Stories & Case Studies | ExamRankers',
            'keywords' => ['ExamRankers case studies', 'customer success stories', 'online exam case study'],
            'description' => 'See how 3,500+ institutions run faster, fairer online exams with ExamRankers – including 50,000 simultaneous JEE mock tests with zero downtime.',
            'name' => 'Case Studies',
            'priority' => '0.7',
        ],
        'about' => [
            'title' => 'About ExamRankers – Online Assessment Since 2016',
            'keywords' => ['about ExamRankers', 'online assessment company', 'exam software provider since 2016'],
            'description' => 'Founded in 2016 to replace paper exams with a smarter, fairer digital option. 10 million+ exams delivered for coaching, universities, hiring and government.',
            'name' => 'About Us',
            'priority' => '0.6',
        ],
        'contact' => [
            'title' => 'Contact Us & Book a Free Demo | ExamRankers',
            'keywords' => ['contact ExamRankers', 'book a free demo', 'online exam software demo', 'ExamRankers support'],
            'description' => 'Request a free 20-minute demo of ExamRankers online exam software. Our team replies within 30 minutes during business hours.',
            'name' => 'Contact',
            'priority' => '0.8',
            'changefreq' => 'yearly',
        ],
        'faqs' => [
            'title' => 'FAQs – Online Exams, Pricing & Support | ExamRankers',
            'keywords' => ['online exam FAQ', 'exam software questions', 'ExamRankers FAQ', 'online exam pricing FAQ'],
            'description' => 'Answers to common questions about running online exams on ExamRankers – general questions, pricing and billing, and technical support.',
            'name' => 'FAQs',
            'priority' => '0.5',
        ],
        'help' => [
            'title' => 'Help Centre – Guides for Running Online Exams | ExamRankers',
            'keywords' => ['ExamRankers help centre', 'online exam guides', 'exam software help', 'how to run online exams'],
            'description' => 'Step-by-step help for creating exams, inviting candidates, setting up your question bank and importing questions from Excel or Word.',
            'name' => 'Help Centre',
            'priority' => '0.5',
        ],
        'blog' => [
            'title' => 'Blog – Tips for Running Better Online Exams | ExamRankers',
            'keywords' => ['online exam blog', 'exam tips', 'online assessment guides', 'ExamRankers blog'],
            'description' => 'Practical notes on running better online exams and test series for coaching institutes, trainers and hiring teams, from the ExamRankers team.',
            'name' => 'Blog',
            'priority' => '0.6',
            'changefreq' => 'weekly',
        ],
        'gallery' => [
            'title' => 'Screenshots of the Online Exam Panel | ExamRankers',
            'keywords' => ['online exam panel screenshots', 'exam software screenshots', 'ExamRankers gallery'],
            'description' => 'A quick visual tour of the ExamRankers panel – the tools you use to build, secure and grade online exams.',
            'name' => 'Gallery',
            'priority' => '0.4',
        ],
        'question-qr-codes' => [
            'title' => 'QR Codes for Every Question in Your Question Bank | ExamRankers',
            'keywords' => ['question QR codes', 'QR code for questions', 'question bank QR', 'QR code exam questions'],
            'description' => 'Give every question its own QR code. Print it on papers and answer keys, then scan to open the question instantly in your ExamRankers panel.',
            'name' => 'Question QR Codes',
            'priority' => '0.6',
            'product' => true,
        ],
        'qrcode' => [
            'title' => 'Free QR Code Generator | ExamRankers',
            'keywords' => ['free QR code generator', 'QR code maker', 'create QR code online', 'QR code generator'],
            'description' => 'Create custom QR codes for links, text and contact details in seconds with this free online QR code generator – no sign-up needed.',
            'name' => 'QR Code Generator',
            'priority' => '0.3',
            'faq' => [
                ['What can I put in a QR code?', 'Links, plain text, Wi-Fi logins, email addresses and phone numbers. Pick the type above, fill in the details and the code updates as you type.'],
                ['Are the QR codes permanent?', 'Yes. They are static, so the information is stored in the code itself and works forever — no server, subscription or scan limit.'],
                ['Is my data stored anywhere?', 'No. The code is generated in your browser and nothing you enter is sent to a server.'],
                ['Which size and error-correction level should I choose?', 'Use 512 px for most screens and 1024 px for print. High error correction keeps the code scannable even if it is slightly damaged or printed small.'],
                ['Can I change the colours?', 'Yes. Keep a dark foreground on a light background with strong contrast so every phone camera can read it.'],
                ['How do I scan a QR code?', 'Open your phone camera, point it at the code and tap the link that appears. Most phones need no extra app.'],
            ],
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy – How We Protect Your Data | ExamRankers',
            'keywords' => ['ExamRankers privacy policy', 'privacy policy'],
            'description' => 'How ExamRankers Technologies Pvt. Ltd. collects, uses, shares and protects personal data on the ExamRankers online exam platform.',
            'name' => 'Privacy Policy',
            'priority' => '0.2',
            'changefreq' => 'yearly',
        ],
        'terms' => [
            'title' => 'Terms of Service | ExamRankers',
            'keywords' => ['ExamRankers terms of service', 'terms and conditions'],
            'description' => 'The terms that govern use of the ExamRankers online exam platform – account registration, acceptable use, customer content and more.',
            'name' => 'Terms of Service',
            'priority' => '0.2',
            'changefreq' => 'yearly',
        ],
        'use-cases/coaching' => [
            'title' => 'Online Test Series Software for Coaching Institutes',
            'description' => 'Run batch-wise mock tests, publish all-India ranks and share results on WhatsApp – the online test series platform built for coaching institutes.',
            'name' => 'Coaching Institutes',
            'priority' => '0.8',
        ],
        'use-cases/universities' => [
            'title' => 'Online Semester Exam Software for Universities',
            'description' => 'Run semester exams, internal assessments and viva evaluations online with identity verification and the audit trail your academic office needs.',
            'name' => 'Universities',
            'priority' => '0.8',
        ],
        'use-cases/corporate' => [
            'title' => 'Compliance Training & Certification Software',
            'description' => 'Deliver mandatory compliance courses, track certification renewals and prove completion to auditors – without chasing spreadsheets.',
            'name' => 'Corporate L&D',
            'priority' => '0.7',
        ],
        'use-cases/government' => [
            'title' => 'Secure Online Exams for Government Recruitment',
            'description' => 'Conduct large-scale, tamper-proof government recruitment and eligibility exams with multi-layer proctoring and a full audit trail.',
            'name' => 'Government Exams',
            'priority' => '0.7',
        ],
        'use-cases/recruitment' => [
            'title' => 'Pre-Employment Assessment Tests for Recruiters',
            'description' => 'Screen candidates at scale with coding tests, aptitude assessments and fraud detection – before they ever reach an interview panel.',
            'name' => 'Recruitment',
            'priority' => '0.7',
        ],
        'use-cases/mock-tests' => [
            'title' => 'Mock Test Software for JEE, NEET, SSC & Banking | ExamRankers',
            'description' => 'Run online mock tests in the real exam pattern – sections, timers and negative marking, in English or Hindi – with instant scores, percentiles and ranks.',
            'name' => 'Mock Test Software',
            'priority' => '0.8',
            'faq' => [
                [
                    'What is mock test software?',
                    'Mock test software lets a coaching institute run practice tests online in the same pattern as the real exam, with sections, timers and negative marking, and publishes scores and ranks automatically.',
                ],
                [
                    'Can I set up JEE, NEET, SSC and banking exam patterns?',
                    'Yes. You set the sections, section timers, marks per question and negative marking for each test, so it matches the exam your students are preparing for.',
                ],
                [
                    'Can students take mock tests in Hindi?',
                    'Yes. The same test can be run in English and Hindi, and students switch language on the exam screen.',
                ],
                [
                    'How fast are results and ranks published?',
                    'MCQ and numerical answers are marked as soon as students submit, so scores, percentiles and the rank list are ready when the test ends.',
                ],
                [
                    'Can I sell my mock test series online?',
                    'Yes. Group tests into packages, set a price for each, and students pay online and start right away.',
                ],
            ],
        ],
        'use-cases/schools' => [
            'title' => 'Online Exam Software for Schools | ExamRankers',
            'description' => 'Conduct unit tests and term exams online with automatic marking, a shared question bank, English and Hindi papers and same-day results. Free 30-day trial.',
            'name' => 'Schools',
            'priority' => '0.8',
            'faq' => [
                [
                    'How can a school conduct exams online?',
                    'Add your classes and students, create the paper from your question bank, schedule it for a class and share the link. Students take the test on a phone or computer and answers are marked automatically.',
                ],
                [
                    'Do students need to install an app?',
                    'No. Students take tests in a web browser on a phone, tablet or computer.',
                ],
                [
                    'Can we create papers in Hindi?',
                    'Yes. Questions can be written in English, Hindi and other supported languages.',
                ],
                [
                    'How do you stop students cheating in tests at home?',
                    'Questions and options can be shuffled for each student, tab switching is detected, and AI proctoring can watch the camera for higher-stakes exams.',
                ],
                [
                    'Is there a free trial for schools?',
                    'Yes. Every feature is free for 30 days with no credit card required.',
                ],
            ],
        ],
        'use-cases/white-label' => [
            'title' => 'White Label Online Exam Software | ExamRankers',
            'description' => 'Your own exam portal on your domain with your logo and colours. Question bank, auto-marking, AI proctoring and certificates included. Live in 30 minutes.',
            'name' => 'White Label Exam Portal',
            'priority' => '0.8',
            'faq' => [
                [
                    'What is white label online exam software?',
                    'It is an exam platform you run under your own brand: your domain, logo and colours, with the exam engine provided by ExamRankers. Students and candidates see only your brand.',
                ],
                [
                    'Can I use my own domain?',
                    'Yes. Your exam portal can run on your own domain or subdomain, such as exams.yourinstitute.com.',
                ],
                [
                    'Do I need developers to set it up?',
                    'No. You set your branding in the admin panel, add questions and publish tests. Most institutes are live in about 30 minutes.',
                ],
                [
                    'Which features are included in the white label portal?',
                    'The question bank, automatic marking, ranks, AI proctoring, certificates and selling test series online.',
                ],
            ],
        ],
        'use-cases/cbt' => [
            'title' => 'CBT Exam Centre Management Software',
            'description' => 'Run computer-based test centres end-to-end: slot booking, biometric check-in, lab-wise seating and exam-day monitoring in one platform.',
            'name' => 'CBT Centres',
            'priority' => '0.7',
        ],
    ],
    'redirects' => [
        'about-us' => '/about',
        'contact-us' => '/contact',
        'help-support' => '/help',
        'psychometric-test' => '/psychometric',
    ],
    'robots_disallow' => ['/admin', '/superadmin', '/student', '/api/', '/auth/', '/ai/', '/debug-host', '/docs', '/redoc', '/openapi.json'],
    'ai_crawlers' => [
        'GPTBot',
        'OAI-SearchBot',
        'ChatGPT-User',
        'ClaudeBot',
        'Claude-SearchBot',
        'Claude-User',
        'anthropic-ai',
        'Google-Extended',
        'PerplexityBot',
        'Perplexity-User',
        'Applebot-Extended',
        'Amazonbot',
        'meta-externalagent',
        'CCBot',
        'DuckAssistBot',
        'MistralAI-User',
    ],
];
