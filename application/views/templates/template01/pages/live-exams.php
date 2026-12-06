<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>
<?php $this->start('title'); ?>About Us<?php $this->stop(); ?>
<?php $this->start('content'); ?>
<main>

<style>
:root{--navy:#0b1437;--blue:#1a56db;--green:#16a34a;--red:#dc2626;--orange:#ea580c;--purple:#7c3aed;}

/* Hero */
.le-hero{background:linear-gradient(135deg,var(--navy) 0%,#111b47 100%);padding:90px 0 0;overflow:hidden;}
.le-hero h1{color:#fff;font-weight:800;}
.le-hero p{color:#94a3b8;}

/* Live badge pulse */
.live-dot{width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;margin-right:6px;animation:pulse-dot 1.4s infinite;}
@keyframes pulse-dot{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,.5);}50%{box-shadow:0 0 0 6px rgba(34,197,94,0);}}

/* Exam interface mock */
.exam-mock{background:#fff;border-radius:16px 16px 0 0;box-shadow:0 -10px 60px rgba(0,0,0,.3);overflow:hidden;}
.exam-topbar{background:var(--navy);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;}
.exam-topbar .timer{background:#dc2626;color:#fff;font-weight:800;font-size:.9rem;padding:5px 14px;border-radius:8px;font-family:monospace;letter-spacing:1px;}
.exam-body{display:grid;grid-template-columns:1fr 200px;min-height:320px;}
.exam-main{padding:20px 24px;border-right:1px solid #f1f5f9;}
.exam-sidebar{padding:16px;background:#f8fafc;}
.q-num{font-size:.72rem;color:#94a3b8;margin-bottom:8px;}
.q-text{font-size:.88rem;font-weight:500;color:var(--navy);margin-bottom:14px;line-height:1.5;}
.opt{display:flex;align-items:center;gap:10px;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:6px;font-size:.82rem;cursor:pointer;transition:.12s;}
.opt.selected{border-color:var(--blue);background:#eff6ff;color:var(--blue);}
.opt-circle{width:20px;height:20px;border-radius:50%;border:2px solid #cbd5e1;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;}
.opt.selected .opt-circle{border-color:var(--blue);background:var(--blue);color:#fff;}
.q-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:4px;}
.q-btn{width:28px;height:28px;border-radius:5px;font-size:.7rem;font-weight:700;display:flex;align-items:center;justify-content:center;border:none;cursor:pointer;}
.q-answered{background:#dcfce7;color:#16a34a;}
.q-current{background:var(--blue);color:#fff;}
.q-flagged{background:#fef3c7;color:#92400e;}
.q-unattempted{background:#f1f5f9;color:#94a3b8;}
.exam-footer{background:#f8fafc;border-top:1px solid #e2e8f0;padding:10px 20px;display:flex;align-items:center;justify-content:space-between;}
.progress-bar-custom{height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden;flex:1;margin:0 16px;}
.progress-fill{height:100%;border-radius:3px;background:var(--blue);transition:.3s;}

/* Monitor panel mock */
.monitor-panel{background:#0f172a;border-radius:14px;padding:20px;overflow:hidden;}
.candidate-row{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);}
.candidate-row:last-child{border-bottom:none;}
.av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0;}
.status-dot-sm{width:7px;height:7px;border-radius:50%;flex-shrink:0;}
.mini-bar{height:4px;border-radius:2px;background:rgba(255,255,255,.1);overflow:hidden;width:60px;}
.mini-fill{height:100%;border-radius:2px;}

/* Feature cards */
.feat-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:26px;height:100%;transition:.18s;}
.feat-card:hover{box-shadow:0 10px 36px rgba(0,0,0,.09);transform:translateY(-4px);}
.feat-icon{width:52px;height:52px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:16px;}

/* Timeline */
.tl-item{display:flex;gap:16px;margin-bottom:28px;position:relative;}
.tl-item::before{content:'';position:absolute;left:19px;top:42px;bottom:-28px;width:2px;background:#e2e8f0;}
.tl-item:last-child::before{display:none;}
.tl-dot{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;position:relative;z-index:1;}

/* Stat strip */
.stat-strip{background:var(--blue);padding:30px 0;}
.stat-strip .num{font-size:2rem;font-weight:800;color:#fff;line-height:1;}
.stat-strip .lbl{font-size:.78rem;color:#bfdbfe;margin-top:4px;}

/* Security cards */
.sec-card{border-left:4px solid transparent;background:#fff;border-radius:0 12px 12px 0;padding:16px 20px;border:1px solid #e2e8f0;height:100%;}

/* cmp table */
.cmp th{background:#f8fafc;font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#64748b;padding:12px 18px;}
.cmp td{padding:12px 18px;vertical-align:middle;font-size:.88rem;}
.chk{color:var(--green);}
.crs{color:#cbd5e1;}
</style>

<!-- ═══ HERO ═══ -->
<section class="le-hero">
  <div class="container">
    <div class="row align-items-end g-5">
      <div class="col-lg-5 pb-5">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="badge px-3 py-2" style="background:rgba(34,197,94,.15);color:#4ade80;font-size:.78rem;">
            <span class="live-dot"></span>Live Exams
          </span>
          <span class="badge px-3 py-2" style="background:rgba(26,86,219,.2);color:#93c5fd;font-size:.78rem;">
            Up to 1 lakh concurrent
          </span>
        </div>
        <h1 class="display-5 mb-3">Live online exams on a platform that never goes down when it matters most</h1>
        <p class="lead mb-4">Auto-scaling infrastructure, real-time candidate monitoring, browser lockdown, and instant results — built for the moments when failure is not an option.</p>
        <div class="d-flex gap-3 flex-wrap mb-4">
          <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Start Free Trial</a>
          <a href="<?= BASE_PATH ?>/pricing" class="btn btn-outline-light btn-lg px-4">View Pricing</a>
        </div>
        <div class="d-flex gap-4 flex-wrap">
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">1 lakh+</div>
            <div style="font-size:.74rem;color:#64748b;">Concurrent candidates</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">99.99%</div>
            <div style="font-size:.74rem;color:#64748b;">Uptime on exam day</div>
          </div>
                    <div>
            <div class="fw-800 text-white" style="font-size:1.05rem;">90 sec</div>
            <div style="font-size:.74rem;color:#64748b;">Result publication</div>
          </div>
                  </div>
      </div>

      <!-- Exam interface mock -->
      <div class="col-lg-7 d-none d-lg-block">
        <div class="exam-mock">
          <div class="exam-topbar">
            <div class="d-flex align-items-center gap-3">
              <span style="color:#fff;font-size:.82rem;font-weight:700;">JEE Main Mock #12</span>
              <span style="background:rgba(255,255,255,.1);color:#94a3b8;font-size:.72rem;padding:3px 10px;border-radius:12px;">Physics · Section A</span>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="color:#94a3b8;font-size:.75rem;">Q 23 of 90</span>
              <div class="timer">01:24:38</div>
            </div>
          </div>
          <div class="exam-body">
            <div class="exam-main">
              <div class="q-num">Question 23 &nbsp;·&nbsp; 4 marks &nbsp;·&nbsp; Negative: −1</div>
              <div class="q-text">A particle moves in a circle of radius R with constant speed v. The magnitude of the change in velocity when the particle moves through an angle of 60° is:</div>
                            <div class="opt ">
                <div class="opt-circle">A</div>
                <span>v</span>
              </div>
                            <div class="opt selected">
                <div class="opt-circle">B</div>
                <span>v√2</span>
              </div>
                            <div class="opt ">
                <div class="opt-circle">C</div>
                <span>v√3</span>
              </div>
                            <div class="opt ">
                <div class="opt-circle">D</div>
                <span>2v</span>
              </div>
                            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-sm btn-outline-secondary px-3">← Previous</button>
                <button class="btn btn-sm" style="background:#fef3c7;color:#92400e;border:none;">🚩 Flag</button>
                <button class="btn btn-sm btn-primary px-3 ms-auto">Save & Next →</button>
              </div>
            </div>
            <div class="exam-sidebar">
              <div style="font-size:.72rem;font-weight:700;color:#64748b;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px;">Questions</div>
              <div class="q-grid mb-3">
                                <div class="q-btn q-answered">1</div>
                                <div class="q-btn q-answered">2</div>
                                <div class="q-btn q-answered">3</div>
                                <div class="q-btn q-flagged">4</div>
                                <div class="q-btn q-answered">5</div>
                                <div class="q-btn q-answered">6</div>
                                <div class="q-btn q-answered">7</div>
                                <div class="q-btn q-answered">8</div>
                                <div class="q-btn q-answered">9</div>
                                <div class="q-btn q-answered">10</div>
                                <div class="q-btn q-answered">11</div>
                                <div class="q-btn q-answered">12</div>
                                <div class="q-btn q-answered">13</div>
                                <div class="q-btn q-answered">14</div>
                                <div class="q-btn q-answered">15</div>
                                <div class="q-btn q-answered">16</div>
                                <div class="q-btn q-answered">17</div>
                                <div class="q-btn q-flagged">18</div>
                                <div class="q-btn q-answered">19</div>
                                <div class="q-btn q-answered">20</div>
                                <div class="q-btn q-answered">21</div>
                                <div class="q-btn q-answered">22</div>
                                <div class="q-btn q-current">23</div>
                                <div class="q-btn q-unattempted">24</div>
                                <div class="q-btn q-unattempted">25</div>
                                <div class="q-btn q-unattempted">26</div>
                                <div class="q-btn q-unattempted">27</div>
                                <div class="q-btn q-unattempted">28</div>
                                <div class="q-btn q-unattempted">29</div>
                                <div class="q-btn q-unattempted">30</div>
                              </div>
              <div style="font-size:.68rem;color:#94a3b8;">
                <div class="d-flex align-items-center gap-1 mb-1"><div style="width:10px;height:10px;border-radius:2px;background:#dcfce7;"></div> Answered (20)</div>
                <div class="d-flex align-items-center gap-1 mb-1"><div style="width:10px;height:10px;border-radius:2px;background:#fef3c7;"></div> Flagged (2)</div>
                <div class="d-flex align-items-center gap-1"><div style="width:10px;height:10px;border-radius:2px;background:#f1f5f9;"></div> Unattempted (68)</div>
              </div>
            </div>
          </div>
          <div class="exam-footer">
            <span style="font-size:.75rem;color:#64748b;"><i class="bi bi-check-circle-fill text-success me-1"></i>Auto-saved 3 sec ago</span>
            <div class="progress-bar-custom"><div class="progress-fill" style="width:25%;"></div></div>
            <span style="font-size:.75rem;color:#64748b;">25% complete</span>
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
        <div class="num">1 lakh+</div>
        <div class="lbl">Concurrent exam-takers</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">99.99%</div>
        <div class="lbl">Uptime guarantee</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">30 sec</div>
        <div class="lbl">Auto-save interval</div>
      </div>
            <div class="col-6 col-md-3">
        <div class="num">0</div>
        <div class="lbl">Data loss incidents</div>
      </div>
          </div>
  </div>
</div>

<!-- ═══ FEATURES ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#eff6ff;color:var(--blue);font-size:.78rem;">Platform Features</span>
      <h2 class="fw-800" style="color:var(--navy);">Built for the toughest exam days</h2>
      <p class="text-muted" style="max-width:520px;margin:.75rem auto 0;">Every feature exists because a real institution ran into a real problem. We solved it so you don't have to.</p>
    </div>
    <div class="row g-4">
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-lightning-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Auto-Scaling Infrastructure</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Spins up additional compute automatically when candidate traffic spikes. 1,000 or 1,00,000 simultaneous logins — same response time.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-wifi-off"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">30-Second Auto-Save</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Answers saved to server every 30 seconds. If a candidate loses connectivity mid-exam, they reconnect and resume — no answers lost.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fdf2f8;color:#be185d;"><i class="bi bi-laptop"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Browser Lockdown</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Full-screen enforcement, tab-switch detection, copy-paste blocking, right-click disable, and keyboard shortcut prevention — all configurable per exam.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fff7ed;color:var(--orange);"><i class="bi bi-stopwatch-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Flexible Timer Modes</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Set a single global countdown, per-section timers, or per-question time limits. Candidates see a live timer throughout.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-shuffle"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Question Randomisation</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Draw from your bank with difficulty-balanced randomisation. Shuffle option order. Every candidate sees a unique paper.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-eye-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Live Candidate Monitoring</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Watch progress, connection status, and proctoring flags for every candidate in real time from the invigilator dashboard.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f0fdf4;color:var(--green);"><i class="bi bi-camera-video-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">AI Proctoring Integration</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">AI monitors webcam feed for tab switches, multiple faces, phone use, and audio anomalies. Flags reviewed post-exam or escalated live.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fdf2f8;color:#be185d;"><i class="bi bi-geo-alt-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Geo-Fencing</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Restrict exam access to specific locations, IP ranges, or registered exam centres. Ideal for CBT hall deployments.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#f8fafc;color:var(--navy);"><i class="bi bi-hdd-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Local LAN / Offline Mode</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Run exams over a local network without internet. Answers sync when connectivity returns. Critical for rural CBT centres.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#faf5ff;color:var(--purple);"><i class="bi bi-people-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Batch & Group Management</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Assign candidates to batches, sections, or exam centres. Each group can have different start times or question sets.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#fff7ed;color:var(--orange);"><i class="bi bi-bell-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Automated Candidate Notifications</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Invite emails, reminder 24h before, 1h before, and start-time alerts sent automatically. No manual follow-up needed.</p>
        </div>
      </div>
            <div class="col-md-6 col-lg-4">
        <div class="feat-card">
          <div class="feat-icon" style="background:#eff6ff;color:var(--blue);"><i class="bi bi-bar-chart-fill"></i></div>
          <h6 class="fw-700 mb-2" style="color:var(--navy);">Instant Results on Close</h6>
          <p class="text-muted mb-0" style="font-size:.87rem;">Rank lists, score cards, and topic reports published within 90 seconds of the last submission or exam window close.</p>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ LIVE MONITORING PANEL ═══ -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <span class="badge mb-2 px-3 py-2" style="background:#f0fdf4;color:var(--green);font-size:.78rem;"><span class="live-dot"></span>Real-Time Monitoring</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">Watch every candidate. Act on every flag.</h2>
        <p class="text-muted mb-4">The invigilator dashboard gives you a live view of every candidate — connection status, questions answered, time remaining, and AI proctoring flags — all updating in real time.</p>
        <ul class="list-unstyled mb-4">
                    <li class="d-flex gap-2 mb-2 align-items-center" style="font-size:.87rem;color:#374151;">
            <i class="bi bi-circle-fill flex-shrink-0" style="color:var(--green);font-size:.65rem;"></i>Green = actively answering          </li>
                    <li class="d-flex gap-2 mb-2 align-items-center" style="font-size:.87rem;color:#374151;">
            <i class="bi bi-circle-fill flex-shrink-0" style="color:#f59e0b;font-size:.65rem;"></i>Amber = connection unstable          </li>
                    <li class="d-flex gap-2 mb-2 align-items-center" style="font-size:.87rem;color:#374151;">
            <i class="bi bi-circle-fill flex-shrink-0" style="color:var(--red);font-size:.65rem;"></i>Red = disconnected / tab switch detected          </li>
                    <li class="d-flex gap-2 mb-2 align-items-center" style="font-size:.87rem;color:#374151;">
            <i class="bi bi-flag-fill flex-shrink-0" style="color:var(--orange);font-size:.65rem;"></i>Flag icon = AI proctoring alert raised          </li>
                    <li class="d-flex gap-2 mb-2 align-items-center" style="font-size:.87rem;color:#374151;">
            <i class="bi bi-check2-all flex-shrink-0" style="color:var(--blue);font-size:.65rem;"></i>Blue tick = exam submitted          </li>
                  </ul>
        <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary px-4">See It in Action →</a>
      </div>
      <div class="col-lg-6">
        <div class="monitor-panel">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span style="color:#fff;font-size:.82rem;font-weight:700;">Invigilator Dashboard</span>
            <span style="font-size:.72rem;color:#4ade80;"><span class="live-dot" style="width:7px;height:7px;"></span>LIVE</span>
          </div>
          <div class="d-flex gap-3 mb-3">
                        <div style="background:rgba(255,255,255,.06);border-radius:8px;padding:8px 14px;text-align:center;">
              <div style="font-size:1.1rem;font-weight:800;color:#4ade80;">2,841</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
                        <div style="background:rgba(255,255,255,.06);border-radius:8px;padding:8px 14px;text-align:center;">
              <div style="font-size:1.1rem;font-weight:800;color:#f87171;">6</div>
              <div style="font-size:.68rem;color:#64748b;">Disconnected</div>
            </div>
                        <div style="background:rgba(255,255,255,.06);border-radius:8px;padding:8px 14px;text-align:center;">
              <div style="font-size:1.1rem;font-weight:800;color:#fbbf24;">4</div>
              <div style="font-size:.68rem;color:#64748b;">Flagged</div>
            </div>
                      </div>
          <!-- candidate rows -->
                    <div class="candidate-row">
            <div class="av" style="background:#3b82f6;font-size:.65rem;">R</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Rahul Sharma</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:37.777777777778%;background:#4ade80;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">34/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:22</div>
                        <div style="width:14px;"></div>
                        <div class="status-dot-sm" style="background:#4ade80;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#8b5cf6;font-size:.65rem;">P</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Priya Nair</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:56.666666666667%;background:#4ade80;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">51/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:19</div>
                        <div style="width:14px;"></div>
                        <div class="status-dot-sm" style="background:#4ade80;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#ec4899;font-size:.65rem;">A</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Ankit Verma</div>
              <div style="font-size:.68rem;color:#64748b;">Unstable connection</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:31.111111111111%;background:#fbbf24;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">28/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:21</div>
                        <i class="bi bi-flag-fill" style="color:#fbbf24;font-size:.75rem;"></i>
                        <div class="status-dot-sm" style="background:#fbbf24;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#f59e0b;font-size:.65rem;">S</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Sneha Gupta</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:46.666666666667%;background:#4ade80;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">42/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:18</div>
                        <div style="width:14px;"></div>
                        <div class="status-dot-sm" style="background:#4ade80;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#10b981;font-size:.65rem;">M</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Mohit Jain</div>
              <div style="font-size:.68rem;color:#64748b;">Disconnected</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:21.111111111111%;background:#f87171;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">19/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">—</div>
                        <div style="width:14px;"></div>
                        <div class="status-dot-sm" style="background:#f87171;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#06b6d4;font-size:.65rem;">K</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Kavya Pillai</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:42.222222222222%;background:#4ade80;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">38/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:20</div>
                        <div style="width:14px;"></div>
                        <div class="status-dot-sm" style="background:#4ade80;"></div>
          </div>
                    <div class="candidate-row">
            <div class="av" style="background:#ef4444;font-size:.65rem;">D</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:.78rem;color:#e2e8f0;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Dev Patel</div>
              <div style="font-size:.68rem;color:#64748b;">Active</div>
            </div>
            <div class="mini-bar">
              <div class="mini-fill" style="width:50%;background:#4ade80;"></div>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;width:36px;text-align:right;">45/90</div>
            <div style="font-size:.68rem;color:#64748b;width:38px;text-align:right;font-family:monospace;">47:17</div>
                        <i class="bi bi-flag-fill" style="color:#fbbf24;font-size:.75rem;"></i>
                        <div class="status-dot-sm" style="background:#4ade80;"></div>
          </div>
                    <div class="text-center mt-3" style="font-size:.72rem;color:#475569;">Showing 7 of 2,851 candidates · Updates every 5 seconds</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ EXAM LIFECYCLE ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <span class="badge mb-2 px-3 py-2" style="background:#eff6ff;color:var(--blue);font-size:.78rem;">Exam Lifecycle</span>
        <h2 class="fw-800 mb-3" style="color:var(--navy);">From setup to results in one platform</h2>
        <p class="text-muted">Every stage of a live exam — configuration, candidate preparation, live session, and results — handled end-to-end with zero third-party tools needed.</p>
      </div>
      <div class="col-lg-7">
                <div class="tl-item">
          <div class="tl-dot" style="background:#eff6ff;color:var(--blue);">
            <i class="bi bi-gear-fill"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Exam Configuration</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Set exam name, duration, sections, marking scheme, negative marking, randomisation rules, and access window. Done in under 10 minutes.</p>
          </div>
        </div>
                <div class="tl-item">
          <div class="tl-dot" style="background:#faf5ff;color:var(--purple);">
            <i class="bi bi-person-plus-fill"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Candidate Onboarding</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Upload candidate list via CSV or add individually. Auto-send personalised invite emails with login credentials and exam instructions.</p>
          </div>
        </div>
                <div class="tl-item">
          <div class="tl-dot" style="background:#fff7ed;color:var(--orange);">
            <i class="bi bi-clock-fill"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Scheduled Start</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Exam auto-opens at the configured date and time. Candidates log in with their unique credentials. Browser lockdown activates instantly on entry.</p>
          </div>
        </div>
                <div class="tl-item">
          <div class="tl-dot" style="background:#f0fdf4;color:var(--green);">
            <i class="bi bi-activity"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Live Session</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Auto-save every 30 seconds. Real-time invigilator dashboard. AI proctoring flags reviewed live or post-exam. Candidates can flag questions for review.</p>
          </div>
        </div>
                <div class="tl-item">
          <div class="tl-dot" style="background:#f0fdfa;color:#0d9488;">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Auto-Close & Submit</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Exam closes at the configured end time. Unsubmitted answers are auto-saved and submitted. No candidate can continue after close.</p>
          </div>
        </div>
                <div class="tl-item">
          <div class="tl-dot" style="background:#f1f5f9;color:var(--navy);">
            <i class="bi bi-bar-chart-fill"></i>
          </div>
          <div>
            <h6 class="fw-700 mb-1" style="color:var(--navy);">Instant Results</h6>
            <p class="text-muted mb-0" style="font-size:.87rem;">Rank lists, score cards, and topic heatmaps published within 90 seconds of exam close. Certificates auto-generated for passing candidates.</p>
          </div>
        </div>
              </div>
    </div>
  </div>
</section>

<!-- ═══ SECURITY ═══ -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <span class="badge mb-2 px-3 py-2" style="background:#fee2e2;color:var(--red);font-size:.78rem;">Security & Anti-Cheating</span>
      <h2 class="fw-800" style="color:var(--navy);">The most secure exam environment available</h2>
      <p class="text-muted" style="max-width:520px;margin:.75rem auto 0;">Multiple overlapping security layers — because no single control is enough on its own.</p>
    </div>
    <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-display" style="color:var(--blue);"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Browser Lockdown</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Full-screen enforcement. Closing the browser pauses the exam. Students cannot minimise or switch windows.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-clipboard-x-fill" style="color:#dc2626;"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Copy-Paste Prevention</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">All keyboard shortcuts disabled within the exam interface. Right-click and drag-select blocked.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-eye" style="color:var(--purple);"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Tab-Switch Detection</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Any focus loss is logged with a timestamp. Configurable auto-submit after N violations.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-camera-video" style="color:var(--green);"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">AI Webcam Proctoring</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Detects multiple faces, absent candidate, phone usage, and audio anomalies using on-device ML.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-shuffle" style="color:var(--orange);"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Per-Candidate Randomisation</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Every candidate receives a unique question order and unique option order. No two papers are identical.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-lock-fill" style="color:var(--navy);"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Encrypted Question Delivery</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Questions delivered encrypted per session. Questions are never stored in the browser or cache.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-geo-alt" style="color:#0d9488;"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">IP & Location Restriction</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Whitelist specific IP ranges or physical locations. Block VPNs and proxy servers automatically.</p>
        </div>
      </div>
            <div class="col-sm-6 col-lg-3">
        <div class="p-3 bg-white border rounded-3 h-100 d-flex flex-column gap-2" style="transition:.15s;">
          <div class="d-flex align-items-center gap-2">
            <div style="width:34px;height:34px;border-radius:8px;background:#f8fafc;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-person-badge" style="color:#be185d;"></i>
            </div>
            <span class="fw-700" style="font-size:.83rem;color:var(--navy);">Identity Verification</span>
          </div>
          <p class="text-muted mb-0" style="font-size:.79rem;">Aadhaar-based e-KYC and photo match at login. Biometric terminal integration for CBT centres.</p>
        </div>
      </div>
          </div>
  </div>
</section>

<!-- ═══ PLAN TABLE ═══ -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-800 text-center mb-2" style="color:var(--navy);">Live exam features by plan</h2>
    <p class="text-center text-muted mb-5">Every plan can run live exams. Advanced controls unlock on higher tiers.</p>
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
            <td class="text-muted">Unlimited simultaneous exams</td>
                        <td class="text-center ">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">5 exams</span>            </td>
                        <td class="text-center bg-light">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Unlimited</span>            </td>
                        <td class="text-center ">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Unlimited</span>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Candidate limit / month</td>
                        <td class="text-center ">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">500</span>            </td>
                        <td class="text-center bg-light">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">5,000</span>            </td>
                        <td class="text-center ">
              <span style="font-size:.82rem;font-weight:500;color:var(--navy);">Unlimited</span>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">30-second auto-save</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Browser lockdown</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Tab-switch detection</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Question randomisation</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Per-section timers</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Negative marking</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Live invigilator dashboard</td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">AI webcam proctoring</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Live video proctoring</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">IP / geo restriction</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Identity verification (e-KYC)</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">LAN / offline mode</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">Biometric terminal integration</td>
                        <td class="text-center ">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center bg-light">
              <i class="bi bi-x-circle-fill crs fs-5"></i>            </td>
                        <td class="text-center ">
              <i class="bi bi-check-circle-fill chk fs-5"></i>            </td>
                      </tr>
                    <tr>
            <td class="text-muted">99.99% uptime SLA</td>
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
<section class="py-5">
  <div class="container" style="max-width:800px;">
    <div style="border-left:5px solid var(--blue);background:#f8faff;border-radius:0 14px 14px 0;padding:28px 32px;">
      <i class="bi bi-quote fs-1 mb-3 d-block" style="color:var(--blue);opacity:.35;"></i>
      <p class="fs-5 fst-italic text-muted mb-4">"We ran JEE mock tests for 50,000 students simultaneously. Not a single crash. Rank lists were live within 90 seconds of exam close. Our previous system used to melt at 8,000 users — ExamRankers handled 6 times that without blinking."</p>
      <div class="d-flex align-items-center gap-3">
        <div style="width:44px;height:44px;border-radius:50%;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">P</div>
        <div>
          <strong style="color:var(--navy);">Priya Nair</strong>
          <div class="text-muted small">Director, EduVision Academy</div>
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
    <h2 class="fw-800 text-white mb-3">Ready to run your first live exam?</h2>
    <p class="mb-4" style="color:#94a3b8;max-width:480px;margin:0 auto 1.5rem;">Set up an exam in under 10 minutes. 30-day free trial — no credit card required.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-primary btn-lg px-5">Start Free Trial</a>
      <a href="<?= BASE_PATH ?>/contact" class="btn btn-outline-light btn-lg px-4">Book a Demo</a>
    </div>
  </div>
</section>
</main>
<?php $this->stop(); ?>