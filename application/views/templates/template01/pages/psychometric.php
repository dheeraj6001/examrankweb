<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $this->start('title'); ?>About Us<?php $this->stop(); ?>
<?php $this->start('content'); ?>
<main>
<style>
:root{--navy:#0b1437;--blue:#1a56db;--green:#16a34a;--purple:#7c3aed;--orange:#ea580c;--teal:#0d9488;--pink:#be185d;--amber:#d97706;}

/* Hero */
.ps-hero{background:linear-gradient(135deg,#1e0a4f 0%,#0b1437 60%,#111b47 100%);padding:90px 0 0;overflow:hidden;}
.ps-hero h1{color:#fff;font-weight:800;}
.ps-hero p{color:#94a3b8;}

/* Assessment UI mock */
.assess-mock{background:#fff;border-radius:16px 16px 0 0;box-shadow:0 -10px 60px rgba(0,0,0,.35);overflow:hidden;}
.assess-topbar{background:linear-gradient(90deg,#1e0a4f,var(--navy));padding:12px 20px;display:flex;align-items:center;justify-content:space-between;}
.assess-progress{height:5px;background:rgba(255,255,255,.1);}
.assess-progress-fill{height:100%;background:linear-gradient(90deg,#a78bfa,#7c3aed);transition:.4s;}
.ps-q-text{font-size:.95rem;font-weight:500;color:var(--navy);line-height:1.6;margin-bottom:16px;}
.likert-row{display:flex;align-items:center;gap:0;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;margin-bottom:8px;}
.likert-cell{flex:1;text-align:center;padding:10px 4px;font-size:.74rem;cursor:pointer;transition:.12s;border-right:1px solid #e2e8f0;}
.likert-cell:last-child{border-right:none;}
.likert-cell:hover{background:#f5f3ff;}
.likert-cell.sel{background:var(--purple);color:#fff;font-weight:700;}
.likert-label{display:flex;justify-content:space-between;font-size:.68rem;color:#94a3b8;margin-bottom:4px;padding:0 4px;}

/* Trait radar mock */
.radar-wrap{position:relative;width:180px;height:180px;margin:0 auto;}
.radar-bg{fill:none;stroke:#e2e8f0;stroke-width:1;}
.radar-area{fill:rgba(124,58,237,.15);stroke:var(--purple);stroke-width:2;}
.radar-dot{fill:var(--purple);}

/* Score bars */
.score-bar-row{margin-bottom:12px;}
.score-bar-track{height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden;margin-top:4px;}
.score-bar-fill{height:100%;border-radius:4px;transition:.6s;}

/* Trait cards */
.trait-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:24px;height:100%;transition:.18s;position:relative;overflow:hidden;}
.trait-card::after{content:'';position:absolute;top:0;left:0;bottom:0;width:4px;}
.trait-card:hover{box-shadow:0 10px 36px rgba(0,0,0,.09);transform:translateY(-3px);}
.trait-icon{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px;}

/* Feat cards */
.feat-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:24px;height:100%;transition:.18s;}
.feat-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.08);transform:translateY(-3px);}
.feat-icon{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px;}

/* Report card mock */
.report-mock{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,.08);}
.report-header{background:linear-gradient(135deg,#1e0a4f,var(--purple));padding:20px 24px;color:#fff;}

/* Validation badges */
.val-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:30px;font-size:.8rem;font-weight:500;border:1px solid;}

/* Stat strip */
.stat-strip{background:var(--purple);padding:28px 0;}
.stat-strip .num{font-size:2rem;font-weight:800;color:#fff;line-height:1;}
.stat-strip .lbl{font-size:.76rem;color:#ddd6fe;margin-top:4px;}

/* cmp */
.cmp th{background:#f8fafc;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#64748b;padding:12px 18px;}
.cmp td{padding:12px 18px;vertical-align:middle;font-size:.88rem;}
.chk{color:var(--green);}
.crs{color:#cbd5e1;}
</style>

<!-- ═══ HERO ═══ -->
<section class="ps-hero">
  <div class="container">
    <div class="row align-items-end g-5">
      <div class="col-lg-5 pb-5">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(124,58,237,.25);color:#c4b5fd;font-size:.78rem;">
          <i class="bi bi-brain me-1"></i>Psychometric Assessments
        </span>
        <h1 class="display-5 mb-3">Psychometric tests to hire, develop and grow with science</h1>
        <p class="lead mb-4">Scientifically validated personality, cognitive, and behavioural assessments that predict job performance — not just exam scores.</p>
        <div class="d-flex gap-3 flex-wrap mb-4">
          <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Start Free Trial</a>
          <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-light btn-lg px-4">View Pricing</a>
        </div>
        <div class="d-flex gap-4 flex-wrap">
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">6+</div>
            <div style="font-size:.74rem;color:#64748b;">Assessment types</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">500+</div>
            <div style="font-size:.74rem;color:#64748b;">Validated questions</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">ISO 10667</div>
            <div style="font-size:.74rem;color:#64748b;">Compliant</div>
          </div>
                  </div>
      </div>

      <!-- Assessment UI mock -->
      <div class="col-lg-7 d-none d-lg-block">
        <div class="assess-mock">
          <div class="assess-topbar">
            <div>
              <div style="color:#fff;font-size:.82rem;font-weight:700;">Personality Profile Assessment</div>
              <div style="color:#94a3b8;font-size:.7rem;">Big Five Model · Question 14 of 40</div>
            </div>
            <div style="font-family:monospace;font-size:.78rem;color:#a78bfa;">14 / 40</div>
          </div>
          <div class="assess-progress">
            <div class="assess-progress-fill" style="width:35%;"></div>
          </div>
          <div style="padding:24px;">
            <div style="font-size:.72rem;color:#94a3b8;font-weight:500;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">How accurately does this statement describe you?</div>
            <div class="ps-q-text">"I enjoy meeting new people and feel energised after social interactions."</div>
            <div class="likert-label">
              <span>Strongly Disagree</span><span>Strongly Agree</span>
            </div>
            <div class="likert-row">
                            <div class="likert-cell ">1</div>
                            <div class="likert-cell ">2</div>
                            <div class="likert-cell ">3</div>
                            <div class="likert-cell sel">4</div>
                            <div class="likert-cell ">5</div>
                          </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
              <button class="btn btn-sm btn-outline-secondary">← Previous</button>
              <div style="display:flex;gap:4px;">
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:var(--purple);margin-top:0;transition:.2s;"></div>
                                <div style="width:10px;height:10px;border-radius:50%;background:#7c3aed;margin-top:0;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                                <div style="width:7px;height:7px;border-radius:50%;background:#e2e8f0;margin-top:1.5px;transition:.2s;"></div>
                              </div>
              <button class="btn btn-sm btn-primary px-4">Save & Next →</button>
            </div>
          </div>
          <!-- Mini report preview at bottom -->
          <div style="background:#faf5ff;border-top:1px solid #ede9fe;padding:14px 24px;">
            <div style="font-size:.7rem;color:#7c3aed;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">Your emerging profile (partial)</div>
            <div class="row g-2">
                            <div class="col-3">
                <div style="font-size:.66rem;color:#64748b;margin-bottom:3px;">Extraversion</div>
                <div style="height:5px;background:#ede9fe;border-radius:3px;overflow:hidden;">
                  <div style="width:72%;height:100%;background:var(--purple);border-radius:3px;"></div>
                </div>
                <div style="font-size:.66rem;font-weight:700;color:var(--purple);margin-top:2px;">72%</div>
              </div>
                            <div class="col-3">
                <div style="font-size:.66rem;color:#64748b;margin-bottom:3px;">Agreeableness</div>
                <div style="height:5px;background:#ede9fe;border-radius:3px;overflow:hidden;">
                  <div style="width:84%;height:100%;background:var(--green);border-radius:3px;"></div>
                </div>
                <div style="font-size:.66rem;font-weight:700;color:var(--green);margin-top:2px;">84%</div>
              </div>
                            <div class="col-3">
                <div style="font-size:.66rem;color:#64748b;margin-bottom:3px;">Conscientiousness</div>
                <div style="height:5px;background:#ede9fe;border-radius:3px;overflow:hidden;">
                  <div style="width:61%;height:100%;background:var(--blue);border-radius:3px;"></div>
                </div>
                <div style="font-size:.66rem;font-weight:700;color:var(--blue);margin-top:2px;">61%</div>
              </div>
                            <div class="col-3">
                <div style="font-size:.66rem;color:#64748b;margin-bottom:3px;">Openness</div>
                <div style="height:5px;background:#ede9fe;border-radius:3px;overflow:hidden;">
                  <div style="width:78%;height:100%;background:var(--orange);border-radius:3px;"></div>
                </div>
                <div style="font-size:.66rem;font-weight:700;color:var(--orange);margin-top:2px;">78%</div>
              </div>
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
        <div class="num">6+</div>
        <div class="lbl">Assessment frameworks</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">500+</div>
        <div class="lbl">Validated questions</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">3×</div>
        <div class="lbl">Better hiring decisions</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">ISO 10667</div>
        <div class="lbl">International standard</div>
      </div>
          </div>
  </div>
</div>

<!-- ═══ ASSESSMENT TYPES ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#faf5ff;color:var(--purple);font-size:.78rem;">Assessment Types</span>
      <h2 class="fw-800" style="color:var(--navy);">Six scientifically validated frameworks</h2>
      <p class="text-muted" style="max-width:540px;margin:.75rem auto 0;">Each assessment is built on peer-reviewed psychological research and validated across thousands of respondents before deployment.</p>
    </div>
    <div class="row g-4">
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--purple);">
          <div class="trait-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-person-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Big Five Personality (OCEAN)</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">The gold standard of personality science. Measures Openness, Conscientiousness, Extraversion, Agreeableness, and Neuroticism. Predicts job performance, team fit, and leadership potential.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--purple);background:#faf5ff;padding:5px 12px;border-radius:20px;display:inline-block;">40 questions · 15 min · Norm-referenced</div>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--blue);">
          <div class="trait-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-cpu-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Cognitive Ability (Aptitude)</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">Numerical reasoning, verbal reasoning, abstract/logical reasoning, and spatial ability. The single strongest predictor of job performance across roles and industries.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--blue);background:#eff6ff;padding:5px 12px;border-radius:20px;display:inline-block;">60 questions · 25 min · Adaptive difficulty</div>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--green);">
          <div class="trait-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-heart-pulse-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Emotional Intelligence (EQ)</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">Measures self-awareness, self-regulation, empathy, social skills, and motivation. Critical for leadership, customer-facing, and team-based roles.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--green);background:#f0fdf4;padding:5px 12px;border-radius:20px;display:inline-block;">45 questions · 20 min · Situational format</div>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--orange);">
          <div class="trait-icon" style="background:#fff7ed;color:var(--orange);"><i class="bi bi-diagram-3-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Situational Judgement (SJT)</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">Presents realistic workplace scenarios. Candidates choose the most and least effective response. Measures practical judgement without relying on domain knowledge.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--orange);background:#fff7ed;padding:5px 12px;border-radius:20px;display:inline-block;">20 scenarios · 30 min · Role-specific</div>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--teal);">
          <div class="trait-icon" style="background:#f0fdfa;color:var(--teal);"><i class="bi bi-shield-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Integrity & Values</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">Assesses counterproductive work behaviours, rule compliance, and ethical decision-making. Used for roles with fiduciary responsibility or access to sensitive data.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--teal);background:#f0fdfa;padding:5px 12px;border-radius:20px;display:inline-block;">35 questions · 12 min · Validated scale</div>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="trait-card" style="border-top:4px solid var(--pink);">
          <div class="trait-icon" style="background:#fdf2f8;color:var(--pink);"><i class="bi bi-people-fill"></i></div>
          <h5 class="fw-800 mb-2" style="color:var(--navy);font-size:1rem;">Team Role Profiling</h5>
          <p class="text-muted mb-3" style="font-size:.84rem;line-height:1.6;">Based on Belbin's team roles framework. Identifies preferred team roles: Plant, Monitor-Evaluator, Co-ordinator, Implementer, and more. Builds high-performing teams.</p>
          <div style="font-size:.73rem;font-weight:500;color:var(--pink);background:#fdf2f8;padding:5px 12px;border-radius:20px;display:inline-block;">32 questions · 12 min · Team-level reporting</div>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ SAMPLE REPORT ═══ -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <span class="badge mb-2 px-3 py-2" style="background:#faf5ff;color:var(--purple);font-size:.78rem;">Candidate Reports</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Reports that tell you what to do next</h2>
        <p class="text-muted mb-4">Every candidate gets a detailed PDF report. Every recruiter gets a side-by-side comparison. Every L&D manager gets a team-level dashboard.</p>
        <ul class="list-unstyled mb-4">
                    <li class="d-flex gap-3 mb-3 align-items-start">
            <div style="width:34px;height:34px;border-radius:9px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-file-person-fill" style="color:var(--purple);font-size:.95rem;"></i>
            </div>
            <span style="font-size:.88rem;color:#374151;padding-top:6px;">Individual profile report with trait breakdown and narrative interpretation</span>
          </li>
                    <li class="d-flex gap-3 mb-3 align-items-start">
            <div style="width:34px;height:34px;border-radius:9px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-people-fill" style="color:var(--blue);font-size:.95rem;"></i>
            </div>
            <span style="font-size:.88rem;color:#374151;padding-top:6px;">Side-by-side candidate comparison for shortlisting decisions</span>
          </li>
                    <li class="d-flex gap-3 mb-3 align-items-start">
            <div style="width:34px;height:34px;border-radius:9px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-bar-chart-fill" style="color:var(--green);font-size:.95rem;"></i>
            </div>
            <span style="font-size:.88rem;color:#374151;padding-top:6px;">Team composition report showing balance of roles and traits</span>
          </li>
                    <li class="d-flex gap-3 mb-3 align-items-start">
            <div style="width:34px;height:34px;border-radius:9px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-graph-up-arrow" style="color:var(--orange);font-size:.95rem;"></i>
            </div>
            <span style="font-size:.88rem;color:#374151;padding-top:6px;">Development report with suggested coaching focus areas</span>
          </li>
                    <li class="d-flex gap-3 mb-3 align-items-start">
            <div style="width:34px;height:34px;border-radius:9px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-briefcase-fill" style="color:var(--teal);font-size:.95rem;"></i>
            </div>
            <span style="font-size:.88rem;color:#374151;padding-top:6px;">Job-fit score mapped against your role competency framework</span>
          </li>
                  </ul>
        <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary px-4">Request a Sample Report →</a>
      </div>

      <!-- Report mock -->
      <div class="col-lg-7">
        <div class="report-mock">
          <div class="report-header">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <div class="fw-800" style="font-size:1rem;">Personality Profile Report</div>
                <div style="font-size:.75rem;color:#c4b5fd;">Big Five (OCEAN) · Norm: Indian Management Professional</div>
              </div>
              <span class="badge py-2 px-3" style="background:rgba(255,255,255,.15);font-size:.72rem;">Confidential</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <div style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;">AM</div>
              <div>
                <div class="fw-700">Arjun Mehta</div>
                <div style="font-size:.72rem;color:#c4b5fd;">Senior Manager Candidate · GlobalEdge Technologies · 18 Jun 2026</div>
              </div>
            </div>
          </div>

          <div class="p-4">
            <!-- OCEAN bars -->
            <div class="mb-4">
              <div class="fw-700 mb-3" style="font-size:.85rem;color:var(--navy);">Trait Scores (percentile vs. norm group)</div>
                            <div class="score-bar-row">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width:22px;height:22px;border-radius:50%;background:var(--purple);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;">O</span>
                    <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Openness to Experience</span>
                  </div>
                  <span class="fw-800" style="color:var(--purple);font-size:.88rem;">78th</span>
                </div>
                <div class="score-bar-track mt-1">
                  <div class="score-bar-fill" style="width:78%;background:var(--purple);"></div>
                </div>
                <div style="font-size:.72rem;color:#64748b;margin-top:3px;">High openness — creative, curious, open to new ideas. Thrives in ambiguous, innovative environments.</div>
              </div>
                            <div class="score-bar-row">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width:22px;height:22px;border-radius:50%;background:var(--blue);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;">C</span>
                    <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Conscientiousness</span>
                  </div>
                  <span class="fw-800" style="color:var(--blue);font-size:.88rem;">82th</span>
                </div>
                <div class="score-bar-track mt-1">
                  <div class="score-bar-fill" style="width:82%;background:var(--blue);"></div>
                </div>
                <div style="font-size:.72rem;color:#64748b;margin-top:3px;">High conscientiousness — organised, dependable, goal-directed. Strong predictor of performance.</div>
              </div>
                            <div class="score-bar-row">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width:22px;height:22px;border-radius:50%;background:var(--orange);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;">E</span>
                    <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Extraversion</span>
                  </div>
                  <span class="fw-800" style="color:var(--orange);font-size:.88rem;">71th</span>
                </div>
                <div class="score-bar-track mt-1">
                  <div class="score-bar-fill" style="width:71%;background:var(--orange);"></div>
                </div>
                <div style="font-size:.72rem;color:#64748b;margin-top:3px;">Moderately high — enjoys collaboration and leadership but recharges alone. Adaptable.</div>
              </div>
                            <div class="score-bar-row">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width:22px;height:22px;border-radius:50%;background:var(--green);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;">A</span>
                    <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Agreeableness</span>
                  </div>
                  <span class="fw-800" style="color:var(--green);font-size:.88rem;">65th</span>
                </div>
                <div class="score-bar-track mt-1">
                  <div class="score-bar-fill" style="width:65%;background:var(--green);"></div>
                </div>
                <div style="font-size:.72rem;color:#64748b;margin-top:3px;">Moderate — cooperative but will challenge when needed. Good for negotiation roles.</div>
              </div>
                            <div class="score-bar-row">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <span style="width:22px;height:22px;border-radius:50%;background:var(--teal);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;">N</span>
                    <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Neuroticism (Emotional Stability)</span>
                  </div>
                  <span class="fw-800" style="color:var(--teal);font-size:.88rem;">28th</span>
                </div>
                <div class="score-bar-track mt-1">
                  <div class="score-bar-fill" style="width:28%;background:var(--teal);"></div>
                </div>
                <div style="font-size:.72rem;color:#64748b;margin-top:3px;">Low neuroticism = high emotional stability. Handles pressure and criticism well.</div>
              </div>
                          </div>

            <!-- Job fit score -->
            <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
              <div style="width:56px;height:56px;border-radius:50%;background:var(--green);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <span class="fw-800 text-white" style="font-size:1.1rem;">87</span>
              </div>
              <div>
                <div class="fw-700" style="color:#166534;font-size:.88rem;">Strong Role Fit — Senior Manager</div>
                <div style="font-size:.76rem;color:#16a34a;">87th percentile match against GlobalEdge's Senior Manager competency framework</div>
              </div>
            </div>

            <!-- Key narrative -->
            <div class="p-3 rounded-3" style="background:#faf5ff;border:1px solid #ede9fe;">
              <div class="fw-700 mb-1" style="font-size:.8rem;color:var(--purple);">Narrative Summary</div>
              <p class="mb-0" style="font-size:.8rem;color:#374151;line-height:1.6;">Arjun demonstrates the profile of a high-performing, emotionally stable leader with strong drive for achievement (C: 82nd) and creative problem-solving (O: 78th). His moderate agreeableness suggests he will challenge ideas constructively rather than comply uncritically — valuable in strategic roles. Recommended for fast-track leadership development.</p>
            </div>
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
      <span class="badge mb-2 px-3 py-2" style="background:#eff6ff;color:var(--blue);font-size:.78rem;">Platform Features</span>
      <h2 class="fw-800" style="color:var(--navy);">Everything you need for professional-grade assessment</h2>
    </div>
    <div class="row g-4">
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-shield-fill-check"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">ISO 10667 Compliant</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">All assessments meet the international standard for assessment service delivery in work and organisational settings.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-translate"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">14 Languages</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Assessments available in English, Hindi, Tamil, Telugu, Bengali, Marathi, and 8 more. Same psychometric properties across all languages.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-phone-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Mobile-Optimised</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Candidates complete assessments on any device — smartphone, tablet, or desktop — with no drop in reliability or validity.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fff7ed;color:var(--orange);"><i class="bi bi-sliders"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Configurable Norm Groups</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Compare candidates against the right peer group — Indian IT professionals, banking sector, fresh graduates, or your own organisation.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdfa;color:var(--teal);"><i class="bi bi-plug-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">ATS & HRMS Integration</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Push assessment results directly into Zoho Recruit, Darwinbox, SAP SuccessFactors, Workday, or any ATS via API.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fdf2f8;color:var(--pink);"><i class="bi bi-clock-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Adaptive Testing</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Cognitive assessments use adaptive algorithms — harder questions for high performers, easier for others. More precise in less time.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-graph-up-arrow"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Predictive Validity Reporting</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Track how assessment scores correlate with actual on-the-job performance in your organisation over time.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f8fafc;color:var(--navy);"><i class="bi bi-building"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Custom Competency Mapping</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Map any assessment to your organisation's competency framework. Generate role-fit scores automatically.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-person-workspace"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">360-Degree Feedback</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Combine self-assessment with observer ratings from managers, peers, and direct reports for a full development picture.</p>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ USE CASES ═══ -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#f0fdf4;color:var(--green);font-size:.78rem;">Who Uses Psychometrics</span>
      <h2 class="fw-800" style="color:var(--navy);">Three high-impact use cases</h2>
    </div>
    <div class="row g-4">

      <!-- Hiring -->
      <div class="col-lg-4">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;height:100%;">
          <div style="background:linear-gradient(135deg,var(--purple),#5b21b6);padding:28px 28px 20px;">
            <i class="bi bi-person-check-fill text-white fs-2 mb-3 d-block"></i>
            <h4 class="fw-800 text-white mb-2">Recruitment Screening</h4>
            <p style="color:#ddd6fe;font-size:.88rem;">Add a psychometric layer before interviews. Screen for cognitive ability, personality fit, and integrity — before investing interview time.</p>
          </div>
          <div class="p-4">
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--purple);font-size:.8rem;"></i>Reduce unqualified interview invites by 60%            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--purple);font-size:.8rem;"></i>Identify high-potential candidates who may be overlooked on CV alone            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--purple);font-size:.8rem;"></i>Compare candidates objectively against a standardised benchmark            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--purple);font-size:.8rem;"></i>Spot integrity risks before hiring for sensitive roles            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--purple);font-size:.8rem;"></i>Shortlist by job-fit score — not gut feel            </div>
                      </div>
        </div>
      </div>

      <!-- L&D -->
      <div class="col-lg-4">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;height:100%;">
          <div style="background:linear-gradient(135deg,var(--blue),#1e40af);padding:28px 28px 20px;">
            <i class="bi bi-graph-up-arrow text-white fs-2 mb-3 d-block"></i>
            <h4 class="fw-800 text-white mb-2">Leadership Development</h4>
            <p style="color:#bfdbfe;font-size:.88rem;">Understand your leaders' strengths and blind spots. Design targeted development plans grounded in data — not opinion.</p>
          </div>
          <div class="p-4">
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--blue);font-size:.8rem;"></i>Map leadership potential across management cohorts            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--blue);font-size:.8rem;"></i>Identify emotional intelligence gaps before they become problems            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--blue);font-size:.8rem;"></i>Build succession pipelines based on trait data            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--blue);font-size:.8rem;"></i>Personalise coaching programmes for each leader            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--blue);font-size:.8rem;"></i>Track development over time with repeated assessments            </div>
                      </div>
        </div>
      </div>

      <!-- Teams -->
      <div class="col-lg-4">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;height:100%;">
          <div style="background:linear-gradient(135deg,var(--teal),#0f766e);padding:28px 28px 20px;">
            <i class="bi bi-people-fill text-white fs-2 mb-3 d-block"></i>
            <h4 class="fw-800 text-white mb-2">Team Building</h4>
            <p style="color:#99f6e4;font-size:.88rem;">Understand the personality composition of your teams. Spot imbalances before they cause friction — and build stronger groups deliberately.</p>
          </div>
          <div class="p-4">
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--teal);font-size:.8rem;"></i>See the Big Five profile of your entire team at a glance            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--teal);font-size:.8rem;"></i>Identify missing roles (e.g. no "Completer-Finisher" in a delivery team)            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--teal);font-size:.8rem;"></i>Reduce interpersonal conflict by understanding style differences            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--teal);font-size:.8rem;"></i>Use team reports in workshop and off-site settings            </div>
                        <div class="d-flex gap-2 mb-2" style="font-size:.84rem;color:#374151;">
              <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" style="color:var(--teal);font-size:.8rem;"></i>Onboard new hires with awareness of team dynamics            </div>
                      </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══ SCIENTIFIC VALIDITY ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <span class="badge mb-2 px-3 py-2" style="background:#faf5ff;color:var(--purple);font-size:.78rem;">Scientific Foundation</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Not a quiz. A validated instrument.</h2>
        <p class="text-muted mb-4">Every assessment on ExamRankers Psychometric is developed following the Standards for Educational and Psychological Testing (APA/NCME) and validated on Indian populations specifically.</p>
        <div class="row g-3">
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#faf5ff;border:1px solid var(--purple)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Criterion Validity</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">Assessment scores predict actual job performance. We publish validity coefficients for every instrument.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#eff6ff;border:1px solid var(--blue)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Test-Retest Reliability</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">Scores are stable over time (r > 0.80 at 4-week retest). Measures a stable trait, not a mood.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#f0fdf4;border:1px solid var(--green)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Internal Consistency</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">Cronbach's α > 0.85 across all scales. Questions in each scale consistently measure the same construct.</p>
            </div>
          </div>
                    <div class="col-6">
            <div class="p-3 rounded-3 h-100" style="background:#fff7ed;border:1px solid var(--orange)22;">
              <div class="fw-700 mb-1" style="font-size:.82rem;color:var(--navy);">Norm Referencing</div>
              <p class="mb-0" style="font-size:.76rem;color:#374151;">Scores benchmarked against a representative Indian working population sample of 12,000+ respondents.</p>
            </div>
          </div>
                  </div>
      </div>

      <div class="col-lg-7">
        <div class="bg-white border rounded-3 p-4 shadow-sm mb-3">
          <div class="fw-700 mb-3" style="color:var(--navy);font-size:.9rem;">Validation Standards & Certifications</div>
          <div class="d-flex flex-wrap gap-2">
                        <div class="val-badge" style="background:#faf5ff;color:var(--purple);border-color:var(--purple)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">ISO 10667:2020</div>
                <div style="font-size:.66rem;opacity:.8;">Assessment service delivery</div>
              </div>
            </div>
                        <div class="val-badge" style="background:#eff6ff;color:var(--blue);border-color:var(--blue)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">APA Standards</div>
                <div style="font-size:.66rem;opacity:.8;">Psychological testing</div>
              </div>
            </div>
                        <div class="val-badge" style="background:#f0fdf4;color:var(--green);border-color:var(--green)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">EFPA Level B</div>
                <div style="font-size:.66rem;opacity:.8;">European psychometric standard</div>
              </div>
            </div>
                        <div class="val-badge" style="background:#fff7ed;color:var(--orange);border-color:var(--orange)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">NCME Aligned</div>
                <div style="font-size:.66rem;opacity:.8;">Educational measurement</div>
              </div>
            </div>
                        <div class="val-badge" style="background:#f0fdfa;color:var(--teal);border-color:var(--teal)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">Indian Norm Sample</div>
                <div style="font-size:.66rem;opacity:.8;">12,000+ respondents</div>
              </div>
            </div>
                        <div class="val-badge" style="background:#f1f5f9;color:var(--navy);border-color:var(--navy)33;">
              <i class="bi bi-patch-check-fill"></i>
              <div>
                <div class="fw-700" style="font-size:.76rem;">Bias Tested</div>
                <div style="font-size:.66rem;opacity:.8;">Gender · Age · Language neutral</div>
              </div>
            </div>
                      </div>
        </div>

        <!-- Predictive stats -->
        <div class="bg-white border rounded-3 p-4 shadow-sm">
          <div class="fw-700 mb-3" style="color:var(--navy);font-size:.9rem;">Predictive validity — published coefficients</div>
                    <div class="d-flex align-items-center gap-3 mb-2">
            <div style="flex:1;font-size:.78rem;color:#374151;">Cognitive Ability → Job Performance</div>
            <div style="width:100px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex-shrink:0;">
              <div style="width:102%;height:100%;background:var(--blue);border-radius:3px;"></div>
            </div>
            <div style="width:44px;text-align:right;font-weight:700;font-size:.78rem;color:var(--blue);flex-shrink:0;">r = 0.51</div>
          </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
            <div style="flex:1;font-size:.78rem;color:#374151;">Big Five Conscientiousness → Performance</div>
            <div style="width:100px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex-shrink:0;">
              <div style="width:82%;height:100%;background:var(--purple);border-radius:3px;"></div>
            </div>
            <div style="width:44px;text-align:right;font-weight:700;font-size:.78rem;color:var(--purple);flex-shrink:0;">r = 0.41</div>
          </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
            <div style="flex:1;font-size:.78rem;color:#374151;">EQ → Leadership Effectiveness</div>
            <div style="width:100px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex-shrink:0;">
              <div style="width:92%;height:100%;background:var(--green);border-radius:3px;"></div>
            </div>
            <div style="width:44px;text-align:right;font-weight:700;font-size:.78rem;color:var(--green);flex-shrink:0;">r = 0.46</div>
          </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
            <div style="flex:1;font-size:.78rem;color:#374151;">Integrity Test → Counterproductive Behaviour</div>
            <div style="width:100px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex-shrink:0;">
              <div style="width:82%;height:100%;background:var(--orange);border-radius:3px;"></div>
            </div>
            <div style="width:44px;text-align:right;font-weight:700;font-size:.78rem;color:var(--orange);flex-shrink:0;">r = -0.41</div>
          </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
            <div style="flex:1;font-size:.78rem;color:#374151;">SJT → Customer Service Performance</div>
            <div style="width:100px;height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex-shrink:0;">
              <div style="width:76%;height:100%;background:var(--teal);border-radius:3px;"></div>
            </div>
            <div style="width:44px;text-align:right;font-weight:700;font-size:.78rem;color:var(--teal);flex-shrink:0;">r = 0.38</div>
          </div>
                    <p class="mb-0 mt-3" style="font-size:.72rem;color:#94a3b8;">Source: published meta-analyses (Schmidt & Hunter, 1998; Joseph & Newman, 2010). Coefficients corrected for attenuation.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PLAN TABLE ═══ -->
<section class="py-5">
  <div class="container">
    <h2 class="fw-800 text-center mb-2" style="color:var(--navy);">Psychometric features by plan</h2>
    <p class="text-center text-muted mb-5">Core personality and aptitude testing from Professional. Full suite on Enterprise.</p>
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
            <td class="text-muted">Big Five Personality (OCEAN)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Cognitive Ability (Aptitude)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Emotional Intelligence (EQ)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Situational Judgement (SJT)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Integrity & Values Assessment</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Team Role Profiling (Belbin)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Individual PDF report</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Side-by-side candidate comparison</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Team composition report</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Leadership development report</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Job-fit score vs. competency framework</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">14-language delivery</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Adaptive testing algorithm</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Custom norm group configuration</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">360-degree feedback module</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Predictive validity tracking</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">ATS / HRMS integration</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">API access to results</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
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
      <p class="fs-5 fst-italic text-muted mb-4">"We added the Big Five and Cognitive Ability assessments to our management hiring process. In the first six months, early attrition among new hires dropped by 34% and average performance review scores rose by 18%. The data speaks for itself."</p>
      <div class="d-flex align-items-center gap-3">
        <div style="width:44px;height:44px;border-radius:50%;background:var(--purple);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">M</div>
        <div>
          <strong style="color:var(--navy);">Mohit Agarwal</strong>
          <div class="text-muted small">Talent Head, GlobalEdge Technologies</div>
        </div>
        <div class="ms-auto">
          <i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i><i class="bi bi-star-fill" style="color:#f59e0b;font-size:.9rem;"></i>        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="py-5 text-center" style="background:linear-gradient(135deg,#1e0a4f,var(--navy));">
  <div class="container">
    <h2 class="fw-800 text-white mb-3">Start measuring what actually predicts performance</h2>
    <p class="mb-4" style="color:#94a3b8;max-width:480px;margin:0 auto 1.5rem;">Request a free demo with a sample assessment and report tailored to one of your open roles.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Book a Free Demo</a>
      <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-light btn-lg px-4">View Pricing</a>
    </div>
  </div>
</section>

</main>
<?php $this->stop(); ?>

