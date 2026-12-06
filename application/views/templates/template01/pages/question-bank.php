<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $this->start('title'); ?>About Us<?php $this->stop(); ?>
<?php $this->start('content'); ?>
<main>

<style>
:root{--navy:#0b1437;--blue:#1a56db;--green:#16a34a;--orange:#ea580c;--purple:#7c3aed;--teal:#0d9488;}

/* Hero */
.qb-hero{background:linear-gradient(135deg,var(--navy) 0%,#111b47 100%);padding:90px 0 0;overflow:hidden;}
.qb-hero h1{color:#fff;font-weight:800;}
.qb-hero p{color:#94a3b8;}

/* Question bank UI mock */
.qb-mock{background:#fff;border-radius:16px 16px 0 0;box-shadow:0 -10px 60px rgba(0,0,0,.3);overflow:hidden;}
.qb-topbar{background:#f8fafc;border-bottom:1px solid #e2e8f0;padding:12px 18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.qb-search{flex:1;min-width:160px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:7px 12px;font-size:.8rem;display:flex;align-items:center;gap:8px;color:#94a3b8;}
.filter-pill{background:#fff;border:1px solid #e2e8f0;border-radius:20px;padding:5px 12px;font-size:.74rem;font-weight:500;color:#374151;white-space:nowrap;}
.filter-pill.active{background:#eff6ff;border-color:var(--blue);color:var(--blue);}
.qb-table{width:100%;font-size:.8rem;}
.qb-table th{background:#f8fafc;padding:9px 14px;color:#64748b;font-weight:500;font-size:.72rem;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;}
.qb-table td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
.qb-table tr:last-child td{border-bottom:none;}
.qb-table tr:hover td{background:#fafafa;}
.diff-badge{font-size:.66rem;font-weight:700;padding:2px 9px;border-radius:12px;}
.diff-e{background:#dcfce7;color:#166534;}
.diff-m{background:#fef3c7;color:#92400e;}
.diff-h{background:#fee2e2;color:#991b1b;}
.type-tag{font-size:.68rem;padding:2px 8px;border-radius:6px;background:#f1f5f9;color:#475569;font-weight:500;}
.qb-footer-bar{background:#f8fafc;border-top:1px solid #e2e8f0;padding:9px 18px;display:flex;align-items:center;justify-content:space-between;}

/* Feat cards */
.feat-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:26px;height:100%;transition:.18s;}
.feat-card:hover{box-shadow:0 10px 36px rgba(0,0,0,.09);transform:translateY(-4px);}
.feat-icon{width:52px;height:52px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:16px;}

/* Tag system visual */
.tag-demo{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;}
.tag-chip{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:500;margin:3px;}

/* Import steps */
.import-step{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;text-align:center;position:relative;}
.import-arrow{display:flex;align-items:center;justify-content:center;color:#cbd5e1;font-size:1.4rem;}

/* Question type cards */
.qtype-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;height:100%;transition:.18s;}
.qtype-card:hover{border-color:var(--blue);box-shadow:0 6px 24px rgba(26,86,219,.08);}
.qtype-icon{font-size:1.8rem;margin-bottom:10px;}

/* stat strip */
.stat-strip{background:var(--blue);padding:28px 0;}
.stat-strip .num{font-size:2rem;font-weight:800;color:#fff;line-height:1;}
.stat-strip .lbl{font-size:.76rem;color:#bfdbfe;margin-top:4px;}

/* cmp */
.cmp th{background:#f8fafc;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#64748b;padding:12px 18px;}
.cmp td{padding:12px 18px;vertical-align:middle;font-size:.88rem;}
.chk{color:var(--green);}
.crs{color:#cbd5e1;}
</style>

<!-- ═══ HERO ═══ -->
<section class="qb-hero">
  <div class="container">
    <div class="row align-items-end g-5">
      <div class="col-lg-5 pb-5">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(26,86,219,.25);color:#93c5fd;font-size:.78rem;">
          <i class="bi bi-collection-fill me-1"></i>Question Bank
        </span>
        <h1 class="display-5 mb-3">Question bank software: every question type, unlimited exams</h1>
        <p class="lead mb-4">Build, tag, organise, and reuse your question library across unlimited exams. Smart randomisation ensures no two candidates ever see the same paper.</p>
        <div class="d-flex gap-3 flex-wrap mb-4">
          <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Start Free Trial</a>
          <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-light btn-lg px-4">View Pricing</a>
        </div>
        <div class="d-flex gap-4 flex-wrap">
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">10+</div>
            <div style="font-size:.74rem;color:#64748b;">Question types</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">Bulk import</div>
            <div style="font-size:.74rem;color:#64748b;">Excel / CSV / Word</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">Smart tags</div>
            <div style="font-size:.74rem;color:#64748b;">Subject · Chapter · Difficulty</div>
          </div>
                  </div>
      </div>

      <!-- Question bank UI mock -->
      <div class="col-lg-7 d-none d-lg-block">
        <div class="qb-mock">
          <div class="qb-topbar">
            <div class="qb-search"><i class="bi bi-search" style="font-size:.85rem;"></i> Search questions…</div>
            <div class="filter-pill active">All (1,847)</div>
            <div class="filter-pill">Physics (412)</div>
            <div class="filter-pill">Chemistry (386)</div>
            <div class="filter-pill">Maths (521)</div>
            <button class="btn btn-primary btn-sm ms-auto" style="font-size:.75rem;padding:5px 14px;white-space:nowrap;">+ Add Question</button>
          </div>
          <div style="overflow-x:auto;">
            <table class="qb-table">
              <thead>
                <tr>
                  <th style="width:36px;"><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></th>
                  <th>Question</th>
                  <th>Type</th>
                  <th>Subject</th>
                  <th>Chapter</th>
                  <th>Difficulty</th>
                  <th>Used</th>
                </tr>
              </thead>
              <tbody>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">A particle moves in a circle of radius R…</td>
                  <td><span class="type-tag">MCQ</span></td>
                  <td style="color:#64748b;">Physics</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Kinematics</td>
                  <td><span class="diff-badge diff-h">Hard</span></td>
                  <td style="color:#94a3b8;">14×</td>
                </tr>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">The IUPAC name of CH₃COOH is…</td>
                  <td><span class="type-tag">MCQ</span></td>
                  <td style="color:#64748b;">Chemistry</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Organic</td>
                  <td><span class="diff-badge diff-e">Easy</span></td>
                  <td style="color:#94a3b8;">22×</td>
                </tr>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">Evaluate ∫₀^π sin²x dx</td>
                  <td><span class="type-tag">Numerical</span></td>
                  <td style="color:#64748b;">Maths</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Integration</td>
                  <td><span class="diff-badge diff-m">Medium</span></td>
                  <td style="color:#94a3b8;">8×</td>
                </tr>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">State and prove the law of conservation…</td>
                  <td><span class="type-tag">Descriptive</span></td>
                  <td style="color:#64748b;">Physics</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Laws of Motion</td>
                  <td><span class="diff-badge diff-m">Medium</span></td>
                  <td style="color:#94a3b8;">3×</td>
                </tr>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">Match the following oxidation states…</td>
                  <td><span class="type-tag">Match</span></td>
                  <td style="color:#64748b;">Chemistry</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Redox</td>
                  <td><span class="diff-badge diff-h">Hard</span></td>
                  <td style="color:#94a3b8;">11×</td>
                </tr>
                                <tr>
                  <td><input type="checkbox" class="form-check-input" style="width:14px;height:14px;"></td>
                  <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--navy);font-weight:500;">Fill in the blank: The SI unit of force is ___</td>
                  <td><span class="type-tag">Fill Blank</span></td>
                  <td style="color:#64748b;">Physics</td>
                  <td style="color:#94a3b8;font-size:.76rem;">Units</td>
                  <td><span class="diff-badge diff-e">Easy</span></td>
                  <td style="color:#94a3b8;">19×</td>
                </tr>
                              </tbody>
            </table>
          </div>
          <div class="qb-footer-bar">
            <span style="font-size:.74rem;color:#64748b;">Showing 1–6 of 1,847 questions</span>
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;padding:3px 10px;">Import</button>
              <button class="btn btn-sm btn-outline-secondary" style="font-size:.72rem;padding:3px 10px;">Export</button>
              <button class="btn btn-sm btn-primary" style="font-size:.72rem;padding:3px 10px;">Use in Exam</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ STAT STRIP ═══ -->
<div class="stat-strip">
  <div class="container">
    <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
        <div class="num">10+</div>
        <div class="lbl">Question types supported</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">1,000</div>
        <div class="lbl">Max bulk import per file</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">Unlimited</div>
        <div class="lbl">Questions per bank</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">Smart tags</div>
        <div class="lbl">Power intelligent randomisation</div>
      </div>
          </div>
  </div>
</div>

<!-- ═══ QUESTION TYPES ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#eff6ff;color:var(--blue);font-size:.78rem;">Question Types</span>
      <h2 class="fw-800" style="color:var(--navy);">Every question format your exam demands</h2>
      <p class="text-muted" style="max-width:520px;margin:.75rem auto 0;">From single-choice MCQ to full coding challenges — all in one bank, all auto-marked where possible.</p>
    </div>
    <div class="row g-3">
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">☑</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">MCQ — Single Choice</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">One correct answer from 2–6 options. Auto-marked instantly. Supports images, equations, and code snippets in options.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">☑☑</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">MCQ — Multiple Choice</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">One or more correct answers. Configurable partial credit per correct option selected.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">🔢</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Numerical Answer</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Candidate types a number. Set tolerance range for floating-point answers (e.g. 9.8 ± 0.05).</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">✍</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Descriptive / Essay</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Long-form text answer. AI-scored against a rubric or sent to your manual evaluator panel.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">—</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Fill in the Blank</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">One or multiple blanks in a sentence. Exact match or keyword-match scoring.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">↔</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Match the Following</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Two-column matching. All-or-nothing or partial credit per correct pair.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">↕</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Ordering / Sequencing</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Candidates drag to arrange items in the correct order. Common in logic and process questions.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">✓✗</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">True / False</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Simple binary choice. Supports reason-based variants ("True because…").</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">💻</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">Coding Challenge</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Write and run code in 30+ languages. Auto-graded against test cases with time and memory limits.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="qtype-card">
          <div class="qtype-icon">📁</div>
          <div class="fw-700 mb-1" style="font-size:.88rem;color:var(--navy);">File Upload</div>
          <p class="text-muted mb-0" style="font-size:.78rem;line-height:1.5;">Candidate submits a file (PDF, image, spreadsheet). Evaluator downloads and marks manually.</p>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ TAGGING SYSTEM ═══ -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="badge mb-2 px-3 py-2" style="background:#f0fdf4;color:var(--green);font-size:.78rem;">Smart Tagging</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Tag once. Reuse forever.</h2>
        <p class="text-muted mb-3">Every question carries a set of searchable tags. Tags power intelligent randomisation — so each exam pulls the exact mix of subjects, chapters, and difficulties you specify, automatically.</p>
        <ul class="list-unstyled mb-4">
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-bookmark-fill" style="color:var(--blue);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Subject</span>
              <span class="text-muted" style="font-size:.82rem;"> — Physics, Chemistry, Maths, English…</span>
            </div>
          </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-journals" style="color:var(--purple);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Chapter / Topic</span>
              <span class="text-muted" style="font-size:.82rem;"> — Kinematics, Organic Chemistry, Integration…</span>
            </div>
          </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-speedometer2" style="color:var(--orange);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Difficulty</span>
              <span class="text-muted" style="font-size:.82rem;"> — Easy (L1) · Medium (L2) · Hard (L3)</span>
            </div>
          </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-card-list" style="color:var(--green);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Question Type</span>
              <span class="text-muted" style="font-size:.82rem;"> — MCQ · Descriptive · Numerical · Coding…</span>
            </div>
          </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-stopwatch-fill" style="color:var(--teal);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Estimated Time</span>
              <span class="text-muted" style="font-size:.82rem;"> — Target time-per-question for exam design</span>
            </div>
          </li>
                    <li class="d-flex align-items-start gap-2 mb-3">
            <div style="width:32px;height:32px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-calendar3" style="color:var(--navy);font-size:.9rem;"></i>
            </div>
            <div>
              <span class="fw-700" style="font-size:.85rem;color:var(--navy);">Year / Source</span>
              <span class="text-muted" style="font-size:.82rem;"> — Board 2022, JEE 2023, Internal…</span>
            </div>
          </li>
                  </ul>
      </div>
      <div class="col-lg-6">
        <div class="tag-demo shadow-sm">
          <div style="font-size:.72rem;color:#94a3b8;margin-bottom:12px;font-weight:500;text-transform:uppercase;letter-spacing:.5px;">Sample question tags</div>
          <div class="fw-600 mb-3" style="color:var(--navy);font-size:.88rem;line-height:1.5;border-left:3px solid var(--blue);padding-left:12px;">
            "A particle moves in a circle of radius R with constant speed v. The magnitude of the change in velocity when the particle moves through an angle of 60° is:"
          </div>
          <div>
                        <span class="tag-chip" style="background:#eff6ff;color:var(--blue);">Subject: Physics</span>
                        <span class="tag-chip" style="background:#faf5ff;color:var(--purple);">Chapter: Kinematics</span>
                        <span class="tag-chip" style="background:#fee2e2;color:#dc2626;">Difficulty: Hard</span>
                        <span class="tag-chip" style="background:#f0fdf4;color:var(--green);">Type: MCQ</span>
                        <span class="tag-chip" style="background:#fff7ed;color:var(--orange);">Est. Time: 2 min</span>
                        <span class="tag-chip" style="background:#f1f5f9;color:var(--navy);">Source: JEE 2022</span>
                        <span class="tag-chip" style="background:#f0fdfa;color:var(--teal);">Used: 14 times</span>
                        <span class="tag-chip" style="background:#fdf2f8;color:#be185d;">Correct rate: 34%</span>
                      </div>
          <hr style="border-color:#f1f5f9;">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-lightbulb-fill text-warning"></i>
            <span style="font-size:.8rem;color:#374151;">Questions with <strong>correct rate below 20%</strong> are automatically flagged for review.</span>
          </div>
        </div>

        <!-- Randomisation config -->
        <div class="tag-demo shadow-sm mt-3">
          <div style="font-size:.72rem;color:#94a3b8;margin-bottom:12px;font-weight:500;text-transform:uppercase;letter-spacing:.5px;">Randomisation rule — JEE Mock</div>
                    <div class="d-flex align-items-center gap-2 mb-2">
            <span style="width:80px;font-size:.78rem;font-weight:500;color:var(--navy);">Physics</span>
            <span class="tag-chip" style="background:#dcfce7;color:#166534;margin:0;">14 Easy</span>
            <span class="tag-chip" style="background:#fef3c7;color:#92400e;margin:0;">21 Medium</span>
            <span class="tag-chip" style="background:#fee2e2;color:#991b1b;margin:0;">10 Hard</span>
          </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
            <span style="width:80px;font-size:.78rem;font-weight:500;color:var(--navy);">Chemistry</span>
            <span class="tag-chip" style="background:#dcfce7;color:#166534;margin:0;">14 Easy</span>
            <span class="tag-chip" style="background:#fef3c7;color:#92400e;margin:0;">21 Medium</span>
            <span class="tag-chip" style="background:#fee2e2;color:#991b1b;margin:0;">10 Hard</span>
          </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
            <span style="width:80px;font-size:.78rem;font-weight:500;color:var(--navy);">Maths</span>
            <span class="tag-chip" style="background:#dcfce7;color:#166534;margin:0;">12 Easy</span>
            <span class="tag-chip" style="background:#fef3c7;color:#92400e;margin:0;">18 Medium</span>
            <span class="tag-chip" style="background:#fee2e2;color:#991b1b;margin:0;">10 Hard</span>
          </div>
                    <div class="d-flex align-items-center gap-2 mt-3 pt-2 border-top">
            <i class="bi bi-check-circle-fill text-success"></i>
            <span style="font-size:.8rem;color:#374151;">Each candidate gets a <strong>unique paper</strong> — same difficulty balance, different questions.</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FEATURES ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#eff6ff;color:var(--blue);font-size:.78rem;">All Features</span>
      <h2 class="fw-800" style="color:var(--navy);">Everything you need to build a world-class bank</h2>
    </div>
    <div class="row g-4">
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-file-earmark-spreadsheet-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Bulk Import — Excel / CSV</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Download our template, paste in your questions, upload. Up to 1,000 questions per file. Supports images via URL and LaTeX for equations.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-shuffle"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Difficulty-Balanced Randomisation</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Define exactly how many Easy, Medium, and Hard questions per section. Every candidate gets a statistically equivalent paper.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-file-earmark-word-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Word / DOCX Import</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Import questions directly from a Microsoft Word document using our question template. Saves hours of manual re-entry.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fff7ed;color:var(--orange);"><i class="bi bi-image-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Rich Media Questions</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Embed images, audio clips, diagrams, and mathematical equations (LaTeX / MathJax) directly in question stems and options.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdfa;color:var(--teal);"><i class="bi bi-graph-up-arrow"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Question Performance Analytics</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">See correct answer rate, average time taken, and discrimination index for every question. Flag weak questions automatically.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fdf2f8;color:#be185d;"><i class="bi bi-arrow-repeat"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Reuse Across Exams</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Add any question from the bank to multiple exams. Edits to a question in the bank do not affect already-published exams.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f1f5f9;color:var(--navy);"><i class="bi bi-lock-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Question Access Control</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Restrict bank sections to specific faculty or departments. Prevent evaluators from seeing the answer key before marking.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-clock-history"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Version History</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Every edit to a question is tracked. Restore any previous version with one click. Full audit trail for accreditation.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-translate"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Multi-language Questions</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Write questions in English, Hindi, Tamil, or any of 14 supported languages. Candidate sees their preferred language.</p>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ BULK IMPORT ═══ -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <span class="badge mb-2 px-3 py-2" style="background:#f0fdf4;color:var(--green);font-size:.78rem;">Bulk Import</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Migrate your entire question library in minutes</h2>
        <p class="text-muted mb-4">Already have questions in Excel, Word, or a legacy system? Our import tool handles up to 1,000 questions per file — complete with answers, tags, images, and difficulty levels.</p>
        <ul class="list-unstyled">
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>Excel / CSV — download our template and fill it in          </li>
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>Microsoft Word — use our DOCX question template          </li>
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>Images attached via URL or uploaded separately          </li>
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>LaTeX equations rendered automatically          </li>
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>Validation report shows errors before import completes          </li>
                    <li class="d-flex gap-2 mb-2" style="font-size:.88rem;color:#374151;">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink:0" style="color:var(--green);"></i>Duplicate detection prevents repeated questions          </li>
                  </ul>
        <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary mt-3 px-4">Download Sample Template →</a>
      </div>
      <div class="col-lg-7">
        <div class="row g-3 align-items-center">
                    <div class="col-6">
            <div class="import-step h-100">
              <div class="feat-icon mx-auto mb-3" style="background:#eff6ff;color:var(--blue);">
                <i class="bi bi-download"></i>
              </div>
              <div class="fw-700 mb-1" style="font-size:.85rem;color:var(--navy);">1. Download template</div>
              <p class="text-muted mb-0" style="font-size:.78rem;">Get our Excel or Word template with all required columns pre-formatted.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="import-step h-100">
              <div class="feat-icon mx-auto mb-3" style="background:#faf5ff;color:var(--purple);">
                <i class="bi bi-pencil-fill"></i>
              </div>
              <div class="fw-700 mb-1" style="font-size:.85rem;color:var(--navy);">2. Fill in questions</div>
              <p class="text-muted mb-0" style="font-size:.78rem;">Add your questions, options, answers, and tags. Images go in as URLs.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="import-step h-100">
              <div class="feat-icon mx-auto mb-3" style="background:#f0fdf4;color:var(--green);">
                <i class="bi bi-cloud-upload-fill"></i>
              </div>
              <div class="fw-700 mb-1" style="font-size:.85rem;color:var(--navy);">3. Upload the file</div>
              <p class="text-muted mb-0" style="font-size:.78rem;">Drag and drop onto the import screen. We validate and preview before saving.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="import-step h-100">
              <div class="feat-icon mx-auto mb-3" style="background:#fff7ed;color:var(--orange);">
                <i class="bi bi-check2-circle"></i>
              </div>
              <div class="fw-700 mb-1" style="font-size:.85rem;color:var(--navy);">4. Review & confirm</div>
              <p class="text-muted mb-0" style="font-size:.78rem;">Fix any validation errors. Confirm and all questions land in your bank instantly.</p>
            </div>
          </div>
                  </div>

        <!-- Excel preview mock -->
        <div class="mt-3 border rounded-3 overflow-hidden shadow-sm">
          <div style="background:#1d6f42;padding:7px 14px;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-file-earmark-excel-fill text-white"></i>
            <span style="color:#fff;font-size:.78rem;font-weight:500;">question_import_template.xlsx</span>
          </div>
          <div style="overflow-x:auto;background:#fff;">
            <table style="width:100%;font-size:.7rem;border-collapse:collapse;">
              <thead>
                <tr style="background:#e8f5e9;">
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">question_text</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">option_a</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">option_b</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">option_c</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">option_d</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">correct_answer</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">subject</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">chapter</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">difficulty</th>
                                    <th style="padding:5px 8px;border:1px solid #c8e6c9;white-space:nowrap;color:#1d6f42;font-weight:700;">type</th>
                                  </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">A particle moves in a circle…</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">v</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">v√2</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">v√3</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">2v</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;background:#f0fdf4;color:#166534;font-weight:700;">B</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">Physics</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">Kinematics</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">Hard</td>
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;">MCQ</td>
                </tr>
                <tr style="background:#fafafa;">
                  <td style="padding:5px 8px;border:1px solid #e2e8f0;color:#94a3b8;font-style:italic;">← your next question</td>
                  <td colspan="9" style="padding:5px 8px;border:1px solid #e2e8f0;color:#cbd5e1;"></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ QUESTION ANALYTICS ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="badge mb-2 px-3 py-2" style="background:#fff7ed;color:var(--orange);font-size:.78rem;">Question Intelligence</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Your bank gets smarter after every exam</h2>
        <p class="text-muted mb-4">Every time a question is used in a live exam, ExamRankers captures how candidates responded. Over time, each question builds its own performance profile.</p>
        <div class="row g-3">
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#fee2e2;border:1px solid #dc262622;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Correct Answer Rate</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">The % of candidates who got it right. Below 15% flags it for review. Above 92% suggests it is too easy.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#fef3c7;border:1px solid #92400e22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Discrimination Index</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">Measures if high-performing candidates answered correctly more than low-performers. Low index = weak question.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#eff6ff;border:1px solid var(--blue)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Average Time Taken</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">How long candidates spent on this question on average. Outliers reveal confusing wording or unusual difficulty.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#f0fdf4;border:1px solid var(--green)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Usage Count</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">How many exams has this question appeared in. High usage with high correct rate = consider retiring it.</p>
            </div>
          </div>
                  </div>
      </div>
      <div class="col-lg-6">
        <!-- Question detail panel mock -->
        <div class="tag-demo shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span style="font-size:.78rem;font-weight:700;color:var(--navy);">Question Analytics</span>
            <span class="diff-badge diff-h">Hard</span>
          </div>
          <div style="font-size:.82rem;color:var(--navy);font-weight:500;border-left:3px solid var(--orange);padding-left:10px;margin-bottom:16px;line-height:1.5;">
            "A particle moves in a circle of radius R…"
          </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
            <span style="font-size:.78rem;color:#64748b;">Correct Answer Rate</span>
                        <div class="d-flex align-items-center gap-2">
              <div style="width:80px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;">
                <div style="width:34%;height:100%;background:#ef4444;border-radius:3px;"></div>
              </div>
              <span class="fw-700" style="color:#ef4444;font-size:.82rem;">34%</span>
            </div>
                      </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
            <span style="font-size:.78rem;color:#64748b;">Discrimination Index</span>
                        <span class="fw-700" style="color:var(--green);font-size:.82rem;">0.62</span>
                      </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
            <span style="font-size:.78rem;color:#64748b;">Average Time Taken</span>
                        <span class="fw-700" style="color:var(--blue);font-size:.82rem;">3 min 12 sec</span>
                      </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
            <span style="font-size:.78rem;color:#64748b;">Total Usage</span>
                        <span class="fw-700" style="color:var(--purple);font-size:.82rem;">14 exams</span>
                      </div>
                    <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
            <span style="font-size:.78rem;color:#64748b;">Candidate Attempts</span>
                        <span class="fw-700" style="color:var(--navy);font-size:.82rem;">28,400</span>
                      </div>
                    <div class="d-flex align-items-center gap-2 mt-2 p-2 rounded-2" style="background:#fef3c7;">
            <i class="bi bi-exclamation-triangle-fill" style="color:#92400e;font-size:.85rem;"></i>
            <span style="font-size:.75rem;color:#92400e;">Correct rate below 40% — consider reviewing question wording.</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PLAN TABLE ═══ -->
<section class="py-5">
  <div class="container">
    <h2 class="fw-800 text-center mb-2" style="color:var(--navy);">Question bank features by plan</h2>
    <p class="text-center text-muted mb-5">All plans get a full question bank. Advanced analytics and import options on higher tiers.</p>
    <div class="table-responsive rounded-3 border shadow-sm">
      <table class="table cmp mb-0 bg-white">
        <thead>
          <tr>
            <th style="width:44%;">Feature</th>
            <th class="text-center">Starter</th>
            <th class="text-center" style="background:#eff6ff;">Professional</th>
            <th class="text-center">Enterprise</th>
          </tr>
        </thead>
        <tbody>
                    <tr>
            <td class="text-muted">Unlimited questions per bank</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">MCQ, True/False, Fill in blank</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Descriptive / essay questions</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Images & media in questions</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">LaTeX / MathJax equations</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Subject, chapter & difficulty tags</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Difficulty-balanced randomisation</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Excel / CSV bulk import</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Numerical answer type</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Match the following type</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Ordering / sequencing type</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Coding challenge type</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Word / DOCX import</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Question performance analytics</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Discrimination index reporting</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Multi-language questions</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Question version history</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Department-level access control</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">API-based question management</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                  </tbody>
      </table>
    </div>
    <div class="text-center mt-4">
      <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-primary px-4">See full pricing →</a>
    </div>
  </div>
</section>

<!-- ═══ TESTIMONIAL ═══ -->
<section class="py-5 bg-light">
  <div class="container" style="max-width:800px;">
    <div style="border-left:5px solid var(--purple);background:#faf5ff;border-radius:0 14px 14px 0;padding:28px 32px;">
      <i class="bi bi-quote fs-1 mb-3 d-block" style="color:var(--purple);opacity:.35;"></i>
      <p class="fs-5 fst-italic text-muted mb-4">"We imported 4,200 questions from Excel in under 20 minutes. The tagging system is incredibly well thought out — we can now pull a balanced 90-question JEE paper in seconds, with every student getting a unique set. Our faculty haven't had to manually check for repeated questions since."</p>
      <div class="d-flex align-items-center gap-3">
        <div style="width:44px;height:44px;border-radius:50%;background:var(--purple);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">S</div>
        <div>
          <strong style="color:var(--navy);">Sunita Gupta</strong>
          <div class="text-muted small">CEO, TopRanker Coaching</div>
        </div>
        <div class="ms-auto">
          <i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i>        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="py-5 text-center" style="background:linear-gradient(135deg,var(--navy),#111b47);">
  <div class="container">
    <h2 class="fw-800 text-white mb-3">Build your question bank today</h2>
    <p class="mb-4" style="color:#94a3b8;max-width:480px;margin:0 auto 1.5rem;">Start with our free trial — import your existing questions and run your first exam in under 30 minutes. No credit card required.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Start Free Trial</a>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-outline-light btn-lg px-4">Book a Demo</a>
    </div>
  </div>
</section>

<?php $this->stop(); ?>