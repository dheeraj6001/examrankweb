<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'question-bank'; ?>


<?php $this->start('title'); ?>Question Bank<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    
    <script>
        // MathJax loads async, so the first page of questions can render before
        // it's ready; once it is, typeset whatever is already on the page.
        window.MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] }, options: { skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'] },
            startup: { typeset: false, ready: function () { MathJax.startup.defaultReady(); MathJax.startup.promise.then(function () { if (window.__qbTypesetAll) window.__qbTypesetAll(); }); } } };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.1.6/purify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.2/es5/tex-mml-chtml.js" async></script>
    <style>
        .qb *,.qb *::before,.qb *::after{box-sizing:border-box}
        .qb{font-family:var(--ps-font);color:var(--ps-text);--ok:#16a34a;--ok-bg:#dcfce7}
        .qb [hidden]{display:none !important}
        .qb-shell{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow);overflow:hidden}
        .qb-btn{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;color:var(--ps-ink);font-weight:500;font-size:.86rem;cursor:pointer;display:inline-flex;align-items:center;gap:7px;white-space:nowrap;text-decoration:none}
        .qb-btn:hover{color:var(--ps-primary);border-color:#c4b5fd}
        .qb-btn:disabled{opacity:.5;cursor:not-allowed}
        .qb-btn.primary{background:var(--ps-grad);color:#fff;border-color:transparent}
        .qb-btn.primary:hover{color:#fff;filter:brightness(1.05)}
        .qb-btn.danger:hover{color:#dc2626;border-color:#fecaca}
        .qb-btn.sm{height:30px;padding:0 10px;font-size:.8rem;border-radius:8px}
        .qb-input,.qb-textarea{height:36px;padding:0 11px;border:1px solid var(--ps-line);border-radius:10px;font-size:.88rem;color:var(--ps-ink);background:#fff;width:100%;min-width:0}
        .qb-textarea{height:auto;padding:9px 11px;resize:vertical;font-family:inherit;line-height:1.5}
        .qb-input:focus,.qb-textarea:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .qb-label{display:block;font-size:.78rem;font-weight:600;color:var(--ps-muted);margin-bottom:5px}
        .qb-hint{font-size:.8rem;color:var(--ps-muted);margin:6px 0 0}

        .qb-tabs{display:flex;gap:4px;padding:12px 16px 0;border-bottom:1px solid var(--ps-line);background:var(--ps-soft);overflow-x:auto}
        .qb-tab{border:none;background:none;padding:10px 14px;font-size:.9rem;font-weight:600;color:var(--ps-muted);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;display:inline-flex;align-items:center;gap:7px;white-space:nowrap}
        .qb-tab.active{color:var(--ps-primary);border-bottom-color:var(--ps-primary)}
        .qb-tab .n{background:var(--ps-tint);color:var(--ps-primary);border-radius:999px;padding:1px 8px;font-size:.74rem}

        /* Questions tab */
        .qb-layout{display:grid;grid-template-columns:250px minmax(0,1fr);min-height:560px}
        .qb-side{border-right:1px solid var(--ps-line);padding:14px;background:#fcfcfe}
        .qb-side h3{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:16px 0 6px}
        .qb-side > :first-child h3,.qb-side > h3:first-child{margin-top:0}
        .qb-facet{display:flex;justify-content:space-between;gap:8px;width:100%;border:none;background:none;text-align:left;padding:6px 8px;border-radius:8px;font-size:.86rem;color:var(--ps-text);cursor:pointer}
        .qb-facet:hover{background:#f1f5f9}
        .qb-facet.active{background:var(--ps-tint);color:var(--ps-primary);font-weight:600}
        .qb-facet span:first-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .qb-facet small{color:#94a3b8;font-variant-numeric:tabular-nums}
        .qb-subjects{max-height:300px;overflow:auto}
        .qb-subj-search{height:30px;font-size:.8rem;margin-bottom:6px}
        .qb-chips{display:flex;flex-wrap:wrap;gap:5px}
        .qb-chip{border:1px solid var(--ps-line);background:#fff;border-radius:999px;padding:3px 10px;font-size:.78rem;color:var(--ps-text);cursor:pointer}
        .qb-chip small{color:#94a3b8;margin-left:4px}
        .qb-chip.active{background:var(--ps-primary);border-color:var(--ps-primary);color:#fff}
        .qb-chip.active small{color:#c7d2fe}
        .qb-main{padding:14px 16px;min-width:0}
        .qb-bar{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:12px}
        .qb-bar .grow{flex:1 1 220px;position:relative}
        .qb-bar .grow i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.8rem}
        .qb-bar .grow input{padding-left:30px}
        .qb-count{font-size:.84rem;color:var(--ps-muted);white-space:nowrap}
        .qb-selbar{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:8px 12px;border-radius:10px;background:var(--ps-tint);margin-bottom:12px;font-size:.86rem;color:var(--ps-ink)}
        .qb-active-filters{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
        .qb-active-filters:empty{display:none}
        .qb-active-filters button{border:1px solid #c7d2fe;background:#eef2ff;color:#4338ca;border-radius:999px;padding:2px 10px;font-size:.76rem;cursor:pointer}

        .qb-q{border:1px solid var(--ps-line);border-radius:12px;padding:12px 14px;margin-bottom:10px;background:#fff;display:flex;gap:12px}
        .qb-q.selected{border-color:#a5b4fc;box-shadow:0 0 0 3px rgb(99 102 241 / .1)}
        .qb-q > input[type=checkbox]{margin-top:4px;width:16px;height:16px;flex-shrink:0;accent-color:var(--ps-primary)}
        .qb-q-body{flex:1;min-width:0}
        .qb-meta{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:8px}
        .qb-badge{font-size:.7rem;font-weight:600;border-radius:999px;padding:2px 8px;background:#f1f5f9;color:#475569;white-space:nowrap}
        .qb-badge.d-easy{background:#dcfce7;color:#15803d}.qb-badge.d-medium{background:#fef3c7;color:#b45309}.qb-badge.d-hard{background:#fee2e2;color:#b91c1c}
        .qb-badge.subj{background:#eef2ff;color:#4338ca}
        .qb-badge.src-qbank{background:#f5f3ff;color:#6d28d9}
        .qb-badge.src-mine{background:#ecfeff;color:#0e7490}
        .qb-badge.nokey{background:#fee2e2;color:#b91c1c}
        .qb-badge.src-library{background:#fdf4ff;color:#a21caf}
        /* stored question HTML */
        .qb-html{color:var(--ps-ink);font-size:.93rem;line-height:1.55;overflow-wrap:anywhere}
        .qb-html p{margin:0 0 .4em}.qb-html p:last-child{margin-bottom:0}
        .qb-html img{max-width:100%;height:auto;vertical-align:middle}
        .qb-html table{border-collapse:collapse;max-width:100%;display:block;overflow-x:auto}
        .qb-html td,.qb-html th{border:1px solid var(--ps-line);padding:3px 6px}
        .qb-html mjx-container{max-width:100%;overflow-x:auto;overflow-y:hidden}
        .qb-text{margin:0 0 8px}
        .qb-q:not(.expanded) .qb-text{max-height:260px;overflow:hidden;position:relative}
        .qb-q:not(.expanded) .qb-text.clipped::after{content:"";position:absolute;left:0;right:0;bottom:0;height:46px;background:linear-gradient(transparent,#fff)}
        .qb-passage{background:#f8fafc;border-left:3px solid #c7d2fe;border-radius:8px;padding:8px 10px;margin:0 0 8px;font-size:.86rem}
        .qb-opts{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:6px 14px}
        .qb-opts li{display:flex;gap:6px;align-items:flex-start;min-width:0;padding:4px 6px;border-radius:8px;font-size:.88rem}
        .qb-opts li > b{color:var(--ps-muted);flex-shrink:0}
        .qb-opts li .qb-html{font-size:.88rem;min-width:0}
        .qb-opts li.ok{background:var(--ok-bg)}
        .qb-opts li.ok > b{color:var(--ok)}
        .qb-ans{font-size:.88rem;background:var(--ok-bg);border-radius:8px;padding:6px 10px;display:flex;gap:6px;align-items:flex-start}
        .qb-ans > b{color:var(--ok);flex-shrink:0}
        .qb-links{display:flex;gap:14px;margin-top:8px;font-size:.8rem}
        .qb-links:empty{display:none}
        .qb-links button{border:none;background:none;padding:0;color:var(--ps-primary);cursor:pointer;font-weight:500}
        .qb-sol{margin-top:8px;padding:8px 10px;border-radius:8px;background:#fffbeb;border:1px solid #fde68a;font-size:.86rem}
        .qb-actions{display:flex;flex-direction:column;gap:4px;flex-shrink:0}
        .qb-icon{width:32px;height:32px;border-radius:8px;border:1px solid transparent;background:none;color:var(--ps-muted);cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
        .qb-icon:hover{background:#f1f5f9;color:var(--ps-primary)}
        .qb-icon.on{color:var(--ps-primary);background:var(--ps-tint)}
        .qb-icon.del:hover{color:#dc2626;background:#fef2f2}
        .qb-icon:disabled{opacity:.35;cursor:not-allowed}
        .qb-pager{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:12px;font-size:.84rem;color:var(--ps-muted);flex-wrap:wrap}
        .qb-none{padding:40px 16px;text-align:center;color:var(--ps-muted)}
        .qb-none i{font-size:1.8rem;color:#c7d2fe;display:block;margin-bottom:8px}

        /* Paper */
        .qb-paper{display:grid;grid-template-columns:minmax(0,1fr) 300px;min-height:520px}
        .qb-paper-main{padding:16px;min-width:0}
        .qb-paper-side{border-left:1px solid var(--ps-line);padding:16px;background:#fcfcfe}
        .qb-paper-side .qb-card{border:1px solid var(--ps-line);border-radius:12px;padding:14px;background:#fff;margin-bottom:14px}
        .qb-paper-side h3{font-size:.95rem;font-weight:700;color:var(--ps-ink);margin:0 0 10px}
        .qb-paper-side .stack{display:grid;gap:8px}
        .qb-totals{display:flex;gap:16px;flex-wrap:wrap;font-size:.86rem;color:var(--ps-muted);margin-bottom:10px}
        .qb-totals b{color:var(--ps-ink);font-size:1.05rem}
        .qb-pq{display:flex;gap:10px;align-items:flex-start;border:1px solid var(--ps-line);border-radius:10px;padding:8px 10px;margin-bottom:6px;background:#fff}
        .qb-pq .num{font-weight:700;color:var(--ps-muted);width:26px;flex-shrink:0;padding-top:2px}
        .qb-pq .txt{flex:1;min-width:0;font-size:.88rem;color:var(--ps-ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .qb-pq .txt small{display:block;color:var(--ps-muted);font-size:.74rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

        .qb-toasts{position:fixed;right:18px;bottom:18px;z-index:1090;display:flex;flex-direction:column;gap:8px;max-width:340px}
        .qb-toast{display:flex;align-items:flex-start;gap:10px;background:#fff;border:1px solid var(--ps-line);border-left:4px solid #10b981;border-radius:10px;padding:10px 12px;box-shadow:var(--ps-shadow);font-size:.86rem;color:var(--ps-ink)}
        .qb-toast.err{border-left-color:#ef4444}
        .qb-toast i{margin-top:2px;color:#10b981}.qb-toast.err i{color:#ef4444}
        .qb-toast div{flex:1}.qb-toast button{border:none;background:none;color:var(--ps-muted);cursor:pointer}
        .qb-banner{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;padding:12px 16px;border-radius:12px;background:#fef3c7;border:1px solid #fde68a;color:#92400e;font-size:.9rem}
        .qb-banner span{flex:1;min-width:200px}

        @media (max-width: 991.98px){
            .qb-layout,.qb-paper{grid-template-columns:1fr}
            .qb-side{border-right:none;border-bottom:1px solid var(--ps-line)}
            .qb-subjects{max-height:170px}
            .qb-paper-side{border-left:none;border-top:1px solid var(--ps-line)}
        }
        @media (max-width: 575.98px){
            .qb-q{flex-wrap:wrap}
            .qb-actions{flex-direction:row;width:100%;justify-content:flex-end}
            .qb-opts{grid-template-columns:1fr}
        }
    </style>

    <?php $ui['tool_header']('question-bank'); ?>

    <div class="container mb-5 qb">
        <div class="qb-banner" id="qbBanner" role="alert" hidden></div>

        <div class="qb-shell">
            <div class="qb-tabs" role="tablist" aria-label="Question bank">
                <button type="button" class="qb-tab" role="tab" data-tab="bank"><i class="fas fa-layer-group" aria-hidden="true"></i> Questions <span class="n" id="qbTotal">0</span></button>
                <button type="button" class="qb-tab" role="tab" data-tab="paper"><i class="fas fa-file-lines" aria-hidden="true"></i> Paper <span class="n" id="qbPaperCount">0</span></button>
            </div>

            <!-- ===== Questions ===== -->
            <div class="qb-layout" id="paneBank" role="tabpanel">
                <aside class="qb-side" aria-label="Filters">
                    <div id="qbSourceWrap">
                        <h3>Source</h3>
                        <div id="qbSource"></div>
                    </div>
                    <h3>Language</h3>
                    <div class="qb-chips" id="qbLang"></div>
                    <h3>Type</h3>
                    <div class="qb-chips" id="qbType"></div>
                    <div id="qbKeyWrap">
                        <h3>Answer key</h3>
                        <div class="qb-chips" id="qbKey"></div>
                    </div>
                    <div id="qbDiffWrap">
                        <h3>Difficulty</h3>
                        <div class="qb-chips" id="qbDiff"></div>
                    </div>
                    <h3>Subject</h3>
                    <input type="search" class="qb-input qb-subj-search" id="qbSubjSearch" placeholder="Find a subject" aria-label="Find a subject">
                    <div class="qb-subjects" id="qbSubjects"></div>
                </aside>
                <div class="qb-main">
                    <div class="qb-bar">
                        <div class="grow">
                            <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                            <input type="search" class="qb-input" id="qbSearch" placeholder="Search question text" aria-label="Search questions">
                        </div>
                        <span class="qb-count" id="qbCount" aria-live="polite"></span>
                    </div>
                    <div class="qb-active-filters" id="qbActive"></div>
                    <div class="qb-selbar" id="qbSelBar" hidden>
                        <b id="qbSelCount"></b>
                        <button type="button" class="qb-btn sm" id="qbSelPaper"><i class="fas fa-file-circle-plus" aria-hidden="true"></i> Add to paper</button>
                        <button type="button" class="qb-btn sm" id="qbSelClear">Clear selection</button>
                    </div>
                    <div id="qbList"><div class="qb-none"><i class="fas fa-spinner fa-spin"></i>Loading questions…</div></div>
                    <div class="qb-pager" id="qbPager" hidden>
                        <label class="d-inline-flex align-items-center gap-2" style="cursor:pointer"><input type="checkbox" id="qbSelAll" style="accent-color:var(--ps-primary)"> Select all on this page</label>
                        <span id="qbPageInfo"></span>
                        <span class="d-inline-flex gap-2">
                            <button type="button" class="qb-btn sm" id="qbPrev" aria-label="Previous page"><i class="fas fa-chevron-left"></i></button>
                            <button type="button" class="qb-btn sm" id="qbNext" aria-label="Next page"><i class="fas fa-chevron-right"></i></button>
                        </span>
                    </div>
                </div>
            </div>

            <!-- ===== Paper ===== -->
            <div class="qb-paper" id="panePaper" role="tabpanel" hidden>
                <div class="qb-paper-main">
                    <div class="qb-totals">
                        <span><b id="qbPaperQ">0</b> questions</span>
                        <span><b id="qbPaperMarks">0</b> marks</span>
                    </div>
                    <div id="qbPaperList"></div>
                    <p class="qb-hint">Add questions from the <a href="#" data-goto="bank">Questions</a> tab (<i class="fas fa-file-circle-plus"></i>) or pick some at random on the right. The paper is a draft kept in this browser.</p>
                </div>
                <aside class="qb-paper-side">
                    <div class="qb-card">
                        <h3>Paper details</h3>
                        <div class="stack">
                            <div><label class="qb-label" for="pTitle">Title</label><input class="qb-input" id="pTitle" maxlength="120" placeholder="Unit Test 1 – Science"></div>
                            <div><label class="qb-label" for="pSub">Subtitle</label><input class="qb-input" id="pSub" maxlength="160" placeholder="Class 8 · Green Valley School"></div>
                            <div><label class="qb-label" for="pTime">Time allowed</label><input class="qb-input" id="pTime" maxlength="40" placeholder="1 hour"></div>
                            <div><label class="qb-label" for="pInst">Instructions</label><textarea class="qb-textarea" id="pInst" rows="3" maxlength="1500" placeholder="Answer all questions."></textarea></div>
                            <label class="d-flex align-items-center gap-2" style="font-size:.86rem"><input type="checkbox" id="pMarks" checked style="accent-color:var(--ps-primary)"> Show marks on each question</label>
                            <label class="d-flex align-items-center gap-2" style="font-size:.86rem"><input type="checkbox" id="pNameLine" checked style="accent-color:var(--ps-primary)"> Name / roll number line</label>
                        </div>
                    </div>
                    <div class="qb-card">
                        <h3>Pick at random</h3>
                        <p class="qb-hint mt-0 mb-2">Uses the filters on the Questions tab: <b id="pkScope">all questions</b>. Questions without an answer key are skipped unless you filter for them.</p>
                        <div class="d-flex gap-2">
                            <input type="number" class="qb-input" id="pkCount" min="1" max="200" value="10" aria-label="How many" style="width:90px">
                            <button type="button" class="qb-btn" id="pkGo" style="flex:1"><i class="fas fa-shuffle" aria-hidden="true"></i> Add random</button>
                        </div>
                    </div>
                    <div class="stack" style="display:grid;gap:8px">
                        <button type="button" class="qb-btn primary" id="pPdf"><i class="fas fa-file-pdf" aria-hidden="true"></i> Download PDF</button>
                        <button type="button" class="qb-btn" id="pKeyPdf"><i class="fas fa-file-pdf" aria-hidden="true"></i> Answer key PDF</button>
                        <div class="d-flex gap-2">
                            <button type="button" class="qb-btn" id="pPrint" style="flex:1;justify-content:center"><i class="fas fa-print" aria-hidden="true"></i> Print paper</button>
                            <button type="button" class="qb-btn" id="pKey" style="flex:1;justify-content:center"><i class="fas fa-key" aria-hidden="true"></i> Print key</button>
                        </div>
                        <button type="button" class="qb-btn danger" id="pClear"><i class="fas fa-eraser" aria-hidden="true"></i> Start a new paper</button>
                    </div>
                </aside>
            </div>
        </div>
    </div>
    <div class="qb-toasts" id="qbToasts" aria-live="assertive"></div>

    <script>
        // A read-only view of the questions already in the database
        // (/api/admin/question-bank, app/services/admin/QuestionBankToolAdminService.py):
        // the account's own questions, plus the shared QBank on plans with
        // online tests. The paper being built is a draft in localStorage.
        (function () {
            const API = '/api/admin/question-bank';
            const PAPER_KEY = 'psofts_qbank_paper2';
            const PREFS_KEY = 'psofts_qbank_prefs';
            const LETTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            const TYPE_LABEL = { mcq: 'Single correct', maq: 'Multiple correct', vmaq: 'Multiple correct (partial)', truefalse: 'True / False', nat: 'Numerical', subjective: 'Subjective' };
            const LANG_LABEL = { en: 'English', hi: 'हिन्दी' };
            const SOURCE_LABEL = { mine: 'My questions', library: 'psofts Library', qbank: 'QBank library' };
            const SOURCE_BADGE = { mine: 'Mine', library: 'Library', qbank: 'QBank' };
            const PAGE_SIZE = 20;
            const MAX_PAPER = 500;
            const $ = (id) => document.getElementById(id);

            let meta = null;
            const prefs = read(PREFS_KEY, {});
            const filters = { q: '', source: 'all', subject: '', type: '', difficulty: '', key: '', lang: prefs.lang === 'hi' ? 'hi' : 'en' };
            let page = 1, total = 0, rows = [];
            const selected = new Set();
            let tab = prefs.tab === 'paper' ? 'paper' : 'bank';
            let paper = loadPaper();
            let paperQs = [];
            const solOpen = new Set();

            // ---------- helpers ----------
            function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }
            function plural(n, w) { return Number(n).toLocaleString() + ' ' + w + (n === 1 ? '' : 's'); }
            function read(key, fallback) { try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch (e) { return fallback; } }
            function store(key, value) { try { localStorage.setItem(key, JSON.stringify(value)); } catch (e) {} }
            function savePrefs() { store(PREFS_KEY, { tab, lang: filters.lang }); }
            function loadPaper() {
                const p = read(PAPER_KEY, {});
                return Object.assign({ title: '', subtitle: '', time: '', instructions: '', showMarks: true, nameLine: true, ids: [] }, p, { ids: Array.isArray(p.ids) ? p.ids : [] });
            }
            function savePaper() { store(PAPER_KEY, paper); $('qbPaperCount').textContent = paper.ids.length; }
            function notify(message, isError) {
                const el = document.createElement('div');
                el.className = 'qb-toast' + (isError ? ' err' : '');
                el.innerHTML = '<i class="fas ' + (isError ? 'fa-circle-exclamation' : 'fa-circle-check') + '" aria-hidden="true"></i><div></div><button type="button" aria-label="Dismiss"><i class="fas fa-xmark"></i></button>';
                el.querySelector('div').textContent = message;
                el.querySelector('button').onclick = () => el.remove();
                $('qbToasts').appendChild(el);
                setTimeout(() => el.remove(), isError ? 8000 : 3500);
            }

            // Stored HTML -> safe HTML. Without DOMPurify (eg. a blocked CDN) fall
            // back to plain text rather than ever inserting unsanitised markup.
            if (window.DOMPurify) {
                DOMPurify.addHook('afterSanitizeAttributes', node => {
                    if (node.tagName === 'IMG') { node.setAttribute('loading', 'lazy'); if (!node.hasAttribute('alt')) node.setAttribute('alt', ''); }
                    if (node.tagName === 'A') { node.setAttribute('target', '_blank'); node.setAttribute('rel', 'noopener noreferrer'); }
                });
            }
            function plain(html) { return (new DOMParser().parseFromString(String(html || ''), 'text/html').body.textContent || '').replace(/\s+/g, ' ').trim(); }
            function safe(html) {
                html = String(html || '');
                if (window.DOMPurify) return DOMPurify.sanitize(html, { FORBID_TAGS: ['style', 'form', 'input', 'button', 'iframe', 'object', 'embed', 'textarea', 'select'], FORBID_ATTR: ['style'] });
                return esc(plain(html));
            }
            function typeset(el) { if (window.MathJax && MathJax.typesetPromise) MathJax.typesetPromise([el]).catch(() => {}); }
            window.__qbTypesetAll = () => typeset($('qbList'));

            // ---------- server ----------
            class AuthError extends Error {}
            async function api(path, options) {
                let token = null;
                try { token = localStorage.getItem('auth_token'); } catch (e) {}
                if (!token) throw new AuthError('Please log in to use the question bank.');
                const opts = Object.assign({}, options);
                opts.headers = Object.assign({ Authorization: 'Bearer ' + token }, opts.body ? { 'Content-Type': 'application/json' } : {});
                if (opts.body && typeof opts.body !== 'string') opts.body = JSON.stringify(opts.body);
                let res;
                try { res = await fetch(API + path, opts); }
                catch (e) { throw new Error('Could not reach the server. Check your connection and try again.'); }
                const data = await res.json().catch(() => ({}));
                if (res.status === 401 || res.status === 403) throw new AuthError('Your session has expired. Please log in again.');
                if (!res.ok || data.status === false) {
                    let msg = data.detail;
                    if (Array.isArray(msg)) msg = msg.map(d => d.msg).join(', ');
                    throw new Error(typeof msg === 'string' ? msg : 'Something went wrong. Please try again.');
                }
                return data;
            }
            function handleError(err) {
                if (err instanceof AuthError) {
                    const b = $('qbBanner');
                    b.innerHTML = '<i class="fas fa-lock" aria-hidden="true"></i><span></span><a class="ps-btn ps-btn-primary ps-btn-sm" href="<?= BASE_PATH ?>/signup?mode=login&next=%2Fquestion-bank">Log in</a>';
                    b.querySelector('span').textContent = err.message;
                    b.hidden = false;
                } else {
                    notify(err.message, true);
                }
            }
            function queryString(extra) {
                const p = new URLSearchParams();
                Object.entries(Object.assign({}, filters, extra)).forEach(([k, v]) => { if (v !== '' && v != null) p.set(k, v); });
                return p.toString();
            }
            async function loadMeta() {
                meta = (await api('/meta')).results;
                $('qbTotal').textContent = meta.total.toLocaleString();
                renderSide();
            }
            let listSeq = 0;
            async function loadList() {
                const seq = ++listSeq;
                $('qbCount').textContent = 'Searching…';
                const data = await api('?' + queryString({ page, size: PAGE_SIZE }));
                if (seq !== listSeq) return;   // a newer search already started
                rows = data.results; total = data.total;
                renderList();
            }
            async function refresh() {
                try { await Promise.all([loadMeta(), loadList()]); $('qbBanner').hidden = true; }
                catch (err) { handleError(err); $('qbList').innerHTML = '<div class="qb-none">Questions will appear here once you\'re logged in.</div>'; $('qbCount').textContent = ''; }
            }

            // ---------- render: sidebar ----------
            function chip(label, count, active, attrs) {
                return '<button type="button" class="qb-chip' + (active ? ' active' : '') + '" aria-pressed="' + !!active + '" ' + attrs + '>' + esc(label) + (count != null ? '<small>' + count.toLocaleString() + '</small>' : '') + '</button>';
            }
            function facet(label, count, active, attrs) {
                return '<button type="button" class="qb-facet' + (active ? ' active' : '') + '" aria-pressed="' + !!active + '" ' + attrs + '><span>' + esc(label) + '</span><small>' + count.toLocaleString() + '</small></button>';
            }
            function subjectName(id) {
                if (id === '-') return 'No subject';
                const s = meta && meta.subjects.find(x => x.id === id);
                return s ? s.name : 'Subject';
            }
            function renderSide() {
                if (!meta) return;
                const src = meta.source || {};
                // "My questions" always; the libraries only when they have questions for this account
                $('qbSource').innerHTML = facet('All questions', meta.total, filters.source === 'all', 'data-source="all"') +
                    Object.keys(SOURCE_LABEL).filter(k => k === 'mine' || src[k] || filters.source === k)
                        .map(k => facet(SOURCE_LABEL[k], src[k] || 0, filters.source === k, 'data-source="' + k + '"')).join('');
                $('qbLang').innerHTML = Object.keys(LANG_LABEL).map(l =>
                    chip(LANG_LABEL[l], meta.lang[l] || 0, filters.lang === l, 'data-lang="' + l + '"')).join('');
                $('qbType').innerHTML = Object.keys(TYPE_LABEL).filter(t => meta.type[t]).map(t =>
                    chip(TYPE_LABEL[t], meta.type[t], filters.type === t, 'data-qtype="' + t + '"')).join('') || '<span class="qb-hint m-0">—</span>';
                const diffs = ['easy', 'medium', 'hard'].filter(d => meta.difficulty[d]);
                $('qbDiffWrap').hidden = diffs.length < 2;   // all the same difficulty: nothing to filter on
                $('qbDiff').innerHTML = diffs.map(d => chip(d[0].toUpperCase() + d.slice(1), meta.difficulty[d], filters.difficulty === d, 'data-diff="' + d + '"')).join('');
                $('qbKeyWrap').hidden = !meta.key.missing;   // every question complete: nothing to filter on
                $('qbKey').innerHTML = chip('Complete', meta.key.complete, filters.key === 'complete', 'data-key="complete"') +
                    chip('No answer key', meta.key.missing, filters.key === 'missing', 'data-key="missing"');
                renderSubjects();
                const act = [];
                if (filters.source !== 'all') act.push(['source', SOURCE_LABEL[filters.source] || filters.source]);
                if (filters.subject) act.push(['subject', subjectName(filters.subject)]);
                if (filters.type) act.push(['type', TYPE_LABEL[filters.type]]);
                if (filters.difficulty) act.push(['difficulty', filters.difficulty]);
                if (filters.key) act.push(['key', filters.key === 'missing' ? 'No answer key' : 'Complete']);
                if (filters.lang === 'hi') act.push(['lang', 'हिन्दी']);
                if (filters.q) act.push(['q', '“' + filters.q + '”']);
                $('qbActive').innerHTML = act.map(([k, l]) => '<button type="button" data-clear="' + k + '">' + esc(l) + ' <i class="fas fa-xmark"></i></button>').join('') +
                    (act.length > 1 ? '<button type="button" data-clear="all">Clear all</button>' : '');
                $('pkScope').textContent = act.length ? act.map(a => a[1]).join(', ') : 'all questions';
            }
            function renderSubjects() {
                const q = $('qbSubjSearch').value.trim().toLowerCase();
                let html = facet('All subjects', meta.total, !filters.subject, 'data-subject=""');
                meta.subjects.filter(s => !q || s.name.toLowerCase().includes(q)).forEach(s => {
                    html += facet(s.name, s.count, filters.subject === s.id, 'data-subject="' + esc(s.id) + '"');
                });
                if (meta.no_subject && (!q || 'no subject'.includes(q))) html += facet('No subject', meta.no_subject, filters.subject === '-', 'data-subject="-"');
                $('qbSubjects').innerHTML = html;
            }

            // ---------- render: list ----------
            function answerHtml(q) {
                if (q.type === 'nat') return q.answer !== '' ? '<div class="qb-ans"><b><i class="fas fa-check"></i> Answer:</b><span>' + esc(q.answer) + '</span></div>' : '';
                if (q.type === 'subjective') return q.answer ? '<div class="qb-ans"><b><i class="fas fa-check"></i></b><div class="qb-html">' + safe(q.answer) + '</div></div>' : '';
                return '<ul class="qb-opts">' + q.options.map((o, i) =>
                    '<li class="' + (q.correct.includes(i) ? 'ok' : '') + '"><b>' + LETTERS[i] + '.</b><div class="qb-html">' + safe(o) + '</div>' +
                    (q.correct.includes(i) ? '<i class="fas fa-check" style="color:var(--ok);margin-left:auto" aria-label="correct"></i>' : '') + '</li>').join('') + '</ul>';
            }
            function cardHtml(q) {
                const inPaper = paper.ids.includes(q.id);
                return '<article class="qb-q' + (selected.has(q.id) ? ' selected' : '') + '" data-id="' + esc(q.id) + '">' +
                    '<input type="checkbox" data-select' + (selected.has(q.id) ? ' checked' : '') + ' aria-label="Select question">' +
                    '<div class="qb-q-body">' +
                    '<div class="qb-meta">' +
                    (q.complete ? '' : '<span class="qb-badge nokey" title="Unapproved in the admin panel: the correct answer is missing">No answer key</span>') +
                    '<span class="qb-badge src-' + esc(q.source) + '">' + esc(SOURCE_BADGE[q.source] || q.source) + '</span>' +
                    (q.subject ? '<span class="qb-badge subj">' + esc(q.subject) + '</span>' : '') +
                    '<span class="qb-badge">' + esc(TYPE_LABEL[q.type] || q.type) + '</span>' +
                    '<span class="qb-badge d-' + esc(q.difficulty) + '">' + esc(q.difficulty) + '</span>' +
                    '<span class="qb-badge">' + plural(q.marks, 'mark') + '</span>' +
                    (q.langs.length > 1 ? '<span class="qb-badge">' + q.langs.map(l => esc(LANG_LABEL[l] || l)).join(' · ') + '</span>' : '') +
                    '</div>' +
                    (q.passage ? '<div class="qb-passage qb-html">' + safe(q.passage) + '</div>' : '') +
                    '<div class="qb-text qb-html">' + safe(q.text) + '</div>' +
                    answerHtml(q) +
                    '<div class="qb-links">' +
                    (q.explanation ? '<button type="button" data-sol>' + (solOpen.has(q.id) ? 'Hide solution' : 'Show solution') + '</button>' : '') +
                    '<button type="button" data-expand hidden>Show full question</button>' +
                    '</div>' +
                    (q.explanation && solOpen.has(q.id) ? '<div class="qb-sol qb-html">' + safe(q.explanation) + '</div>' : '') +
                    '</div>' +
                    '<div class="qb-actions">' +
                    '<button type="button" class="qb-icon' + (inPaper ? ' on' : '') + '" data-paper title="' + (inPaper ? 'Remove from paper' : 'Add to paper') + '" aria-label="' + (inPaper ? 'Remove from paper' : 'Add to paper') + '"><i class="fas ' + (inPaper ? 'fa-file-circle-check' : 'fa-file-circle-plus') + '"></i></button>' +
                    '</div></article>';
            }
            // "Show full question" only where the text is really cut off (re-checked as images load)
            function clipCard(card) {
                const t = card.querySelector('.qb-text');
                const btn = card.querySelector('[data-expand]');
                const check = () => {
                    const open = card.classList.contains('expanded');
                    const clipped = !open && t.scrollHeight > t.clientHeight + 4;
                    t.classList.toggle('clipped', clipped);
                    btn.hidden = !clipped && !open;
                    btn.textContent = open ? 'Show less' : 'Show full question';
                };
                check();
                t.querySelectorAll('img').forEach(img => { if (!img.complete) img.addEventListener('load', check, { once: true }); });
            }
            function renderList() {
                const list = $('qbList');
                $('qbCount').textContent = total ? plural(total, 'question') : '';
                if (!rows.length) {
                    const filtered = filters.q || filters.subject || filters.type || filters.difficulty || filters.key || filters.source !== 'all' || filters.lang === 'hi';
                    list.innerHTML = filtered
                        ? '<div class="qb-none"><i class="fas fa-filter-circle-xmark"></i>No questions match these filters.</div>'
                        : '<div class="qb-none"><i class="fas fa-circle-question"></i><b style="color:var(--ps-ink)">No questions yet</b><br>Questions you add in your admin panel (Questions) show up here.</div>';
                    $('qbPager').hidden = true;
                    renderSelBar();
                    return;
                }
                list.innerHTML = rows.map(cardHtml).join('');
                list.querySelectorAll('.qb-q').forEach(clipCard);
                typeset(list);
                const pages = Math.max(1, Math.ceil(total / PAGE_SIZE));
                $('qbPager').hidden = false;
                $('qbPageInfo').textContent = ((page - 1) * PAGE_SIZE + 1).toLocaleString() + '–' + Math.min(page * PAGE_SIZE, total).toLocaleString() + ' of ' + total.toLocaleString();
                $('qbPrev').disabled = page <= 1;
                $('qbNext').disabled = page >= pages;
                $('qbSelAll').checked = rows.every(q => selected.has(q.id));
                renderSelBar();
            }
            function rerenderCard(id) {
                const q = rows.find(x => x.id === id);
                const old = $('qbList').querySelector('.qb-q[data-id="' + CSS.escape(id) + '"]');
                if (!q || !old) return;
                const expanded = old.classList.contains('expanded');
                const holder = document.createElement('div');
                holder.innerHTML = cardHtml(q);
                const card = holder.firstElementChild;
                if (expanded) card.classList.add('expanded');
                old.replaceWith(card);
                clipCard(card);
                typeset(card);
            }
            function renderSelBar() {
                $('qbSelBar').hidden = !selected.size;
                $('qbSelCount').textContent = plural(selected.size, 'question') + ' selected';
            }

            // ---------- paper ----------
            async function loadPaperQs() {
                if (!paper.ids.length) { paperQs = []; renderPaper(); return; }
                try {
                    paperQs = (await api('/by-ids', { method: 'POST', body: { ids: paper.ids, lang: filters.lang } })).results;
                    if (paperQs.length !== paper.ids.length) {
                        const gone = paper.ids.length - paperQs.length;
                        paper.ids = paperQs.map(q => q.id); savePaper();
                        notify(plural(gone, 'question') + ' on the paper ' + (gone === 1 ? 'is' : 'are') + ' no longer available, so ' + (gone === 1 ? 'it was' : 'they were') + ' removed.', true);
                    }
                } catch (err) { handleError(err); }
                renderPaper();
            }
            function renderPaper() {
                $('pTitle').value = paper.title; $('pSub').value = paper.subtitle; $('pTime').value = paper.time;
                $('pInst').value = paper.instructions; $('pMarks').checked = paper.showMarks; $('pNameLine').checked = paper.nameLine;
                $('qbPaperQ').textContent = paperQs.length;
                $('qbPaperMarks').textContent = Math.round(paperQs.reduce((a, q) => a + q.marks, 0) * 100) / 100;
                $('qbPaperList').innerHTML = paperQs.length ? paperQs.map((q, i) =>
                    '<div class="qb-pq" data-id="' + esc(q.id) + '"><span class="num">' + (i + 1) + '.</span>' +
                    '<div class="txt">' + esc(plain(q.text) || '(picture question)') + '<small>' + esc([q.complete ? '' : 'No answer key', q.subject, TYPE_LABEL[q.type], plural(q.marks, 'mark'), q.source !== 'mine' ? SOURCE_BADGE[q.source] : ''].filter(Boolean).join(' · ')) + '</small></div>' +
                    '<button type="button" class="qb-icon" data-pmove="-1" aria-label="Move up"' + (i ? '' : ' disabled') + '><i class="fas fa-arrow-up"></i></button>' +
                    '<button type="button" class="qb-icon" data-pmove="1" aria-label="Move down"' + (i < paperQs.length - 1 ? '' : ' disabled') + '><i class="fas fa-arrow-down"></i></button>' +
                    '<button type="button" class="qb-icon del" data-prm aria-label="Remove from paper"><i class="fas fa-xmark"></i></button></div>').join('')
                    : '<div class="qb-none"><i class="fas fa-file-lines"></i>No questions on the paper yet.</div>';
            }
            function togglePaper(ids, add) {
                let full = false;
                ids.forEach(id => {
                    const i = paper.ids.indexOf(id);
                    if (add && i < 0) { if (paper.ids.length < MAX_PAPER) paper.ids.push(id); else full = true; }
                    if (!add && i >= 0) paper.ids.splice(i, 1);
                });
                if (full) notify('A paper can hold up to ' + MAX_PAPER + ' questions.', true);
                savePaper();
            }
            function paperFileName(withKey) {
                const base = (paper.title || 'Question Paper').replace(/[\\/:*?"<>|\u0000-\u001f]+/g, ' ').replace(/\s+/g, ' ').trim() || 'Question Paper';
                return base + (withKey ? ' - Answer Key' : '') + '.pdf';
            }

            // Runs inside the hidden PDF frame (serialised with toString). Once the
            // maths, fonts and pictures are ready, every block of the paper (title,
            // instructions, each question) is drawn on its own and placed on A4 pages
            // in order: a question is never cut between pages (one taller than a page
            // is scaled down to fit it), and nothing is lost on long papers -- which
            // happens when the whole paper is drawn as one giant image and sliced.
            function pdfBoot(o) {
                var started = false;
                function done(ok, info) { try { parent.__qbPdfDone(ok, info); } catch (e) {} }
                function progress(i, n) { try { if (parent.__qbPdfProgress) parent.__qbPdfProgress(i, n); } catch (e) {} }
                window.__ready = function () {
                    if (started) return;
                    started = true;
                    var imgs = [].slice.call(document.images), blocked = 0;
                    // every picture loaded (or failed), but never wait more than 15 s for one
                    var loaded = Promise.all(imgs.map(function (i) { return i.complete ? 0 : new Promise(function (r) { i.onload = i.onerror = r; setTimeout(r, 15000); }); }));
                    // A picture can only go into the PDF if its site allows it (CORS). For the
                    // ones that don't, fetch them through our server instead; count any still missing.
                    function viaServer(img) {
                        var token = '';
                        try { token = localStorage.getItem('auth_token') || ''; } catch (e) {}
                        return fetch(o.proxy + '?url=' + encodeURIComponent(img.src), { headers: { Authorization: 'Bearer ' + token } })
                            .then(function (res) { if (!res.ok) throw new Error(res.status); return res.blob(); })
                            .then(function (blob) {
                                return new Promise(function (ok, fail) { img.onload = ok; img.onerror = fail; img.src = URL.createObjectURL(blob); setTimeout(fail, 15000); });
                            });
                    }
                    var allowed = Promise.all(imgs.map(function (i) {
                        return new Promise(function (r) {
                            if (!i.src || /^(data|blob):/.test(i.src) || new URL(i.src).origin === location.origin) return r();
                            var t = new Image(); t.crossOrigin = 'anonymous';
                            t.onload = function () { r(); };
                            t.onerror = function () { viaServer(i).then(function () { r(); }, function () { blocked++; console.warn('[pdf] picture not included:', i.src); r(); }); };
                            t.src = i.src;
                        });
                    }));
                    Promise.all([loaded, allowed, document.fonts ? document.fonts.ready : 0]).then(build, function (e) { done(false, String(e)); });

                    function build() {
                        if (!window.html2canvas || !window.jspdf) return done(false, 'The PDF maker didn\'t load. Check your connection, or use Print instead.');
                        var pdf = new window.jspdf.jsPDF({ unit: 'mm', format: 'a4', orientation: 'portrait', compress: true });
                        var PAGE_H = 297, TOP = 12, LEFT = 12, BOTTOM = 16;
                        var usableW = 210 - 2 * LEFT, usableH = PAGE_H - TOP - BOTTOM;
                        var bodyRect = document.body.getBoundingClientRect();
                        var mm = usableW / bodyRect.width;          // millimetres per CSS pixel
                        var blocks = [];
                        [].forEach.call(document.body.children, function (el) {
                            if (/^(SCRIPT|STYLE)$/.test(el.tagName)) return;
                            if (el.tagName === 'OL') [].push.apply(blocks, el.children); else blocks.push(el);
                        });
                        var y = TOP, i = 0, prevBottom = null;
                        (function next() {
                            if (i >= blocks.length) return finish();
                            var el = blocks[i], rect = el.getBoundingClientRect();
                            if (rect.height < 1) { i++; return next(); }
                            var gap = prevBottom === null ? 0 : Math.max(0, rect.top - prevBottom) * mm;
                            prevBottom = rect.bottom;
                            progress(i + 1, blocks.length);
                            html2canvas(el, { scale: 2, useCORS: true, logging: false, backgroundColor: '#ffffff' }).then(function (canvas) {
                                var w = rect.width * mm, h = rect.height * mm, x = LEFT + (rect.left - bodyRect.left) * mm;
                                if (h > usableH) { w *= usableH / h; h = usableH; }   // taller than a page: fit it on one
                                if (y > TOP && y + gap + h > PAGE_H - BOTTOM) { pdf.addPage(); y = TOP; gap = 0; }
                                y += gap;
                                pdf.addImage(canvas.toDataURL('image/jpeg', 0.92), 'JPEG', x, y, w, h, undefined, 'FAST');
                                y += h;
                                i++;
                                setTimeout(next, 0);
                            }, function (e) { done(false, 'Could not draw part ' + (i + 1) + ' of the paper: ' + e); });
                        })();
                        function finish() {
                            var n = pdf.internal.getNumberOfPages();
                            for (var p = 1; p <= n; p++) {
                                pdf.setPage(p); pdf.setFontSize(9); pdf.setTextColor(120);
                                pdf.text('Page ' + p + ' of ' + n, 105, 290, { align: 'center' });
                            }
                            pdf.save(o.filename);
                            done(true, { blocked: blocked });
                        }
                    }
                };
                window.MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] },
                    startup: { pageReady: function () { return MathJax.startup.defaultPageReady().then(window.__ready); } } };
            }

            function paperHtml(withKey, forPdf) {
                const qs = paperQs;
                const totalMarks = Math.round(qs.reduce((a, q) => a + q.marks, 0) * 100) / 100;
                const css = 'body{font-family:Georgia,"Times New Roman","Noto Serif Devanagari",serif;color:#111;margin:0;padding:24px 34px;font-size:14px;line-height:1.45}' +
                    'h1{font-size:20px;text-align:center;margin:0}.sub{text-align:center;color:#333;margin:4px 0 0}' +
                    '.info{display:flex;justify-content:space-between;border-top:1.5px solid #111;border-bottom:1.5px solid #111;padding:6px 0;margin:12px 0;font-weight:bold;font-size:13px}' +
                    '.name{display:flex;gap:24px;margin:0 0 12px;font-size:13px}.name span{flex:1;border-bottom:1px solid #555;padding-bottom:2px}' +
                    '.inst{font-size:13px;margin:0 0 14px;white-space:pre-wrap}.inst b{display:block}' +
                    'ol{padding-left:0;margin:0;list-style:none}li.q{margin:0 0 16px;page-break-inside:avoid;display:flex;gap:8px}li.q>.n{font-weight:bold;min-width:26px}' +
                    '.qt{flex:1;min-width:0}.qt p{margin:0 0 4px}.mk{white-space:nowrap;font-size:12px;color:#333;padding-left:10px}' +
                    'img{max-width:100%;height:auto;vertical-align:middle}table{border-collapse:collapse}td,th{border:1px solid #999;padding:2px 5px}' +
                    '.opts{display:grid;grid-template-columns:1fr 1fr;gap:4px 24px;margin:6px 0 0}.opts.long{grid-template-columns:1fr}.opt{display:flex;gap:6px}.opt p{margin:0}' +
                    '.passage{border-left:3px solid #999;padding-left:8px;margin:0 0 6px;font-size:13px}' +
                    '.lines{margin-top:8px}.lines div{border-bottom:1px solid #bbb;height:22px}.box{margin-top:8px;border:1px solid #999;width:160px;height:26px}' +
                    '.key li{margin:0 0 10px;display:flex;gap:8px;page-break-inside:avoid}.key .a{font-weight:bold}.key .ex{color:#444;font-size:12.5px;margin-top:2px}.key p{margin:0}' +
                    '.multi{font-size:12px;font-style:italic;color:#444}@page{margin:14mm}' +
                    // PDF: jsPDF supplies the margins; a fixed width lays the page out like A4
                    (forPdf ? 'html,body{background:#fff}body{padding:0;width:700px}' : '');
                const head = '<h1>' + esc(paper.title || 'Question Paper') + (withKey ? ' – Answer Key' : '') + '</h1>' +
                    (paper.subtitle ? '<p class="sub">' + esc(paper.subtitle) + '</p>' : '') +
                    '<div class="info"><span>' + (paper.time ? 'Time: ' + esc(paper.time) : '') + '</span><span>Questions: ' + qs.length + '</span><span>Maximum marks: ' + totalMarks + '</span></div>';
                let body;
                if (withKey) {
                    body = '<ol class="key">' + qs.map((q, i) => {
                        let ans;
                        if (q.type === 'nat') ans = esc(q.answer || '—');
                        else if (q.type === 'subjective') ans = q.answer ? safe(q.answer) : '—';
                        else ans = q.correct.map(c => '(' + LETTERS[c].toLowerCase() + ')').join(', ') || '—';
                        return '<li><span class="a">' + (i + 1) + '.</span><div><div class="a">' + ans + '</div>' + (q.explanation ? '<div class="ex">' + safe(q.explanation) + '</div>' : '') + '</div></li>';
                    }).join('') + '</ol>';
                } else {
                    body = (paper.nameLine ? '<div class="name"><span>Name:</span><span>Roll no.:</span><span>Date:</span></div>' : '') +
                        (paper.instructions ? '<div class="inst"><b>Instructions</b>' + esc(paper.instructions) + '</div>' : '') +
                        '<ol>' + qs.map((q, i) => {
                            let extra = '';
                            if (q.type === 'subjective') extra = '<div class="lines">' + '<div></div>'.repeat(Math.min(10, 3 + Math.round(q.marks))) + '</div>';
                            else if (q.type === 'nat') extra = '<div class="box"></div>';
                            else {
                                const long = q.options.some(o => plain(o).length > 40 || /<img|<table/i.test(o));
                                extra = (q.type === 'maq' || q.type === 'vmaq' ? '<div class="multi">(One or more answers are correct)</div>' : '') +
                                    '<div class="opts' + (long ? ' long' : '') + '">' + q.options.map((o, j) => '<div class="opt"><span>(' + LETTERS[j].toLowerCase() + ')</span><div>' + safe(o) + '</div></div>').join('') + '</div>';
                            }
                            return '<li class="q"><span class="n">' + (i + 1) + '.</span><div class="qt">' + (q.passage ? '<div class="passage">' + safe(q.passage) + '</div>' : '') + safe(q.text) + extra + '</div>' +
                                (paper.showMarks ? '<span class="mk">[' + q.marks + ']</span>' : '') + '</li>';
                        }).join('') + '</ol>';
                }
                // MathJax in the print window; print once maths and pictures are ready
                // (or after 8 s, so a slow CDN never blocks printing).
                // The list lazy-loads pictures; a paper needs every one loaded before
                // it prints or becomes a PDF (lazy images in an off-screen frame never load).
                body = body.replace(/ loading="lazy"/g, '');
                if (forPdf) {
                    const opts = JSON.stringify({ filename: paperFileName(withKey), proxy: location.origin + API + '/image' }).replace(/</g, '\\u003c');
                    const pdfScripts = '<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"><\/script>' +
                        '<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"><\/script>' +
                        '<script>(' + pdfBoot.toString() + ')(' + opts + ');<\/script>' +
                        '<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.2/es5/tex-mml-chtml.js" async onerror="window.__ready()"><\/script>';
                    return '<!doctype html><html><head><meta charset="utf-8"><base href="' + esc(location.origin) + '/"><title>PDF</title><style>' + css + '</style>' + pdfScripts + '</head><body>' + head + body + '</body></html>';
                }
                const boot = '<script>window.__go=function(){if(window.__printed)return;window.__printed=1;setTimeout(function(){window.print()},150)};' +
                    'window.__ready=function(){var imgs=[].slice.call(document.images);return Promise.all(imgs.map(function(i){return i.complete?0:new Promise(function(r){i.onload=i.onerror=r})})).then(window.__go)};' +
                    'window.MathJax={tex:{inlineMath:[["\\\\(","\\\\)"],["$","$"]]},startup:{pageReady:function(){return MathJax.startup.defaultPageReady().then(window.__ready)}}};' +
                    'setTimeout(window.__go,8000);<\/script>' +
                    '<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.2/es5/tex-mml-chtml.js" async onerror="window.__ready()"><\/script>';
                return '<!doctype html><html><head><meta charset="utf-8"><base href="' + esc(location.origin) + '/"><title>' + esc((paper.title || 'Question Paper') + (withKey ? ' – Answer Key' : '')) + '</title><style>' + css + '</style>' + boot + '</head><body>' + head + body + '</body></html>';
            }
            let pdfBusy = false;
            function downloadPdf(withKey) {
                if (!paperQs.length) { notify('Add some questions to the paper first.', true); return; }
                if (pdfBusy) return;
                pdfBusy = true;
                const btn = withKey ? $('pKeyPdf') : $('pPdf');
                const label = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Preparing PDF…';
                // Rendered off-screen (not hidden: a hidden frame captures as blank).
                const frame = document.createElement('iframe');
                frame.setAttribute('aria-hidden', 'true');
                frame.tabIndex = -1;
                frame.style.cssText = 'position:fixed;left:-12000px;top:0;width:760px;height:1100px;border:0';
                document.body.appendChild(frame);
                let timer = null;
                const finish = (ok, info) => {
                    if (!pdfBusy) return;
                    pdfBusy = false;
                    clearTimeout(timer);
                    window.__qbPdfDone = window.__qbPdfProgress = null;
                    setTimeout(() => frame.remove(), 1500);   // let the download start first
                    btn.disabled = false;
                    btn.innerHTML = label;
                    if (!ok) { notify(info || 'Could not make the PDF. Try again, or use Print.', true); return; }
                    const blocked = info && info.blocked;
                    notify(blocked
                        ? 'PDF downloaded. ' + plural(blocked, 'picture') + ' couldn\'t be loaded from ' + (blocked === 1 ? 'its' : 'their') + ' website and ' + (blocked === 1 ? 'is' : 'are') + ' missing.'
                        : 'PDF downloaded: ' + paperFileName(withKey), !!blocked);
                };
                window.__qbPdfDone = finish;
                window.__qbPdfProgress = (i, n) => { if (pdfBusy && n > 3) btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Preparing PDF… ' + i + '/' + n; };
                timer = setTimeout(() => finish(false, 'Making the PDF took too long. Try again, or use Print.'), 120000);
                const d = frame.contentDocument;
                d.open();
                d.write(paperHtml(withKey, true));
                d.close();
            }
            function printPaper(withKey) {
                if (!paperQs.length) { notify('Add some questions to the paper first.', true); return; }
                const w = window.open('', '_blank');
                if (!w) { notify('Allow pop-ups for this site to print.', true); return; }
                w.document.write(paperHtml(withKey));
                w.document.close();
                w.focus();
            }

            // ---------- tabs ----------
            function setTab(t) {
                tab = t; savePrefs();
                document.querySelectorAll('.qb-tab').forEach(b => { const on = b.dataset.tab === t; b.classList.toggle('active', on); b.setAttribute('aria-selected', on); });
                $('paneBank').hidden = t !== 'bank';
                $('panePaper').hidden = t !== 'paper';
                if (t === 'paper') loadPaperQs();
            }

            // ---------- events ----------
            document.querySelectorAll('.qb-tab').forEach(b => b.addEventListener('click', () => setTab(b.dataset.tab)));
            document.addEventListener('click', e => {
                const g = e.target.closest('[data-goto]');
                if (g) { e.preventDefault(); setTab(g.dataset.goto); }
            });
            function applyFilters() { page = 1; selected.clear(); renderSide(); loadList().catch(handleError); }
            document.querySelector('.qb-side').addEventListener('click', e => {
                const s = e.target.closest('[data-source]');
                const f = e.target.closest('[data-subject]');
                const d = e.target.closest('[data-diff]');
                const t = e.target.closest('[data-qtype]');
                const l = e.target.closest('[data-lang]');
                const k = e.target.closest('[data-key]');
                if (s) filters.source = s.dataset.source;
                else if (f) filters.subject = f.dataset.subject;
                else if (d) filters.difficulty = filters.difficulty === d.dataset.diff ? '' : d.dataset.diff;
                else if (t) filters.type = filters.type === t.dataset.qtype ? '' : t.dataset.qtype;
                else if (l) { filters.lang = l.dataset.lang; savePrefs(); }
                else if (k) filters.key = filters.key === k.dataset.key ? '' : k.dataset.key;
                else return;
                applyFilters();
            });
            $('qbSubjSearch').addEventListener('input', () => meta && renderSubjects());
            $('qbActive').addEventListener('click', e => {
                const b = e.target.closest('[data-clear]');
                if (!b) return;
                const reset = { q: '', source: 'all', subject: '', type: '', difficulty: '', key: '', lang: 'en' };
                if (b.dataset.clear === 'all') Object.assign(filters, reset);
                else filters[b.dataset.clear] = reset[b.dataset.clear];
                if (!filters.q) $('qbSearch').value = '';
                savePrefs();
                applyFilters();
            });
            let st = null;
            $('qbSearch').addEventListener('input', () => { clearTimeout(st); st = setTimeout(() => { filters.q = $('qbSearch').value.trim(); applyFilters(); }, 300); });
            function goPage(delta) { page += delta; loadList().catch(handleError); window.scrollTo({ top: $('paneBank').getBoundingClientRect().top + scrollY - 80, behavior: 'smooth' }); }
            $('qbPrev').addEventListener('click', () => goPage(-1));
            $('qbNext').addEventListener('click', () => goPage(1));
            $('qbSelAll').addEventListener('change', function () { rows.forEach(q => this.checked ? selected.add(q.id) : selected.delete(q.id)); renderList(); });
            $('qbSelClear').addEventListener('click', () => { selected.clear(); renderList(); });
            $('qbSelPaper').addEventListener('click', () => { const n = selected.size; togglePaper([...selected], true); selected.clear(); renderList(); notify(plural(n, 'question') + ' on the paper.'); });
            $('qbList').addEventListener('click', e => {
                const card = e.target.closest('.qb-q');
                if (!card) return;
                const id = card.dataset.id;
                if (e.target.closest('[data-select]')) { e.target.checked ? selected.add(id) : selected.delete(id); card.classList.toggle('selected', e.target.checked); renderSelBar(); return; }
                if (e.target.closest('[data-expand]')) { card.classList.toggle('expanded'); clipCard(card); return; }
                if (e.target.closest('[data-sol]')) { solOpen.has(id) ? solOpen.delete(id) : solOpen.add(id); rerenderCard(id); return; }
                if (e.target.closest('[data-paper]')) { const add = !paper.ids.includes(id); togglePaper([id], add); rerenderCard(id); notify(add ? 'Added to the paper.' : 'Removed from the paper.'); }
            });

            // paper events
            [['pTitle', 'title'], ['pSub', 'subtitle'], ['pTime', 'time'], ['pInst', 'instructions']].forEach(([id, key]) =>
                $(id).addEventListener('input', () => { paper[key] = $(id).value; savePaper(); }));
            $('pMarks').addEventListener('change', () => { paper.showMarks = $('pMarks').checked; savePaper(); });
            $('pNameLine').addEventListener('change', () => { paper.nameLine = $('pNameLine').checked; savePaper(); });
            $('qbPaperList').addEventListener('click', e => {
                const row = e.target.closest('.qb-pq');
                if (!row) return;
                const i = paper.ids.indexOf(row.dataset.id);
                const mv = e.target.closest('[data-pmove]');
                if (mv) {
                    const j = i + Number(mv.dataset.pmove);
                    [paper.ids[i], paper.ids[j]] = [paper.ids[j], paper.ids[i]];
                    [paperQs[i], paperQs[j]] = [paperQs[j], paperQs[i]];
                } else if (e.target.closest('[data-prm]')) {
                    paper.ids.splice(i, 1); paperQs.splice(i, 1);
                } else return;
                savePaper(); renderPaper();
            });
            $('pkGo').addEventListener('click', async () => {
                const count = Math.max(1, Math.min(200, parseInt($('pkCount').value, 10) || 10));
                const btn = $('pkGo'); btn.disabled = true;
                try {
                    const res = await api('/pick', { method: 'POST', body: Object.assign({}, filters, { count, exclude: paper.ids }) });
                    if (!res.results.length) { notify('No more questions match these filters.', true); return; }
                    let added = 0;
                    res.results.forEach(q => { if (paper.ids.length < MAX_PAPER) { paper.ids.push(q.id); paperQs.push(q); added++; } });
                    savePaper(); renderPaper();
                    notify('Added ' + plural(added, 'question') + (res.results.length < count ? ' (all that matched)' : '') + '.');
                } catch (err) { handleError(err); }
                finally { btn.disabled = false; }
            });
            $('pPdf').addEventListener('click', () => downloadPdf(false));
            $('pKeyPdf').addEventListener('click', () => downloadPdf(true));
            $('pPrint').addEventListener('click', () => printPaper(false));
            $('pKey').addEventListener('click', () => printPaper(true));
            $('pClear').addEventListener('click', () => {
                if (paper.ids.length && !confirm('Start a new paper? The current one is cleared.')) return;
                paper = Object.assign(loadPaper(), { ids: [], title: '', subtitle: '', time: '', instructions: '' });
                paperQs = [];
                savePaper(); renderPaper();
            });

            // ---------- init ----------
            savePaper();
            setTab(tab);
            refresh();
        })();
    </script>
<?php $this->stop(); ?>

