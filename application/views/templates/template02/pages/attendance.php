<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'attendance'; ?>


<?php $this->start('title'); ?>Attendance Register<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        .att-app *,.att-app *::before,.att-app *::after{box-sizing:border-box}
        .att-app{font-family:var(--ps-font);color:var(--ps-text);
            --s-P:#16a34a;--s-P-bg:#dcfce7;
            --s-A:#dc2626;--s-A-bg:#fee2e2;
            --s-L:#d97706;--s-L-bg:#fef3c7;
            --s-E:#2563eb;--s-E-bg:#dbeafe}
        .att-app [hidden]{display:none !important}

        .att-shell,.att-empty{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow);overflow:hidden}
        .att-btn{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;color:var(--ps-ink);font-weight:500;font-size:.86rem;cursor:pointer;display:inline-flex;align-items:center;gap:7px;white-space:nowrap}
        .att-btn:hover{color:var(--ps-primary);border-color:#c4b5fd}
        .att-btn:disabled{opacity:.5;cursor:not-allowed}
        .att-btn.primary{background:var(--ps-grad);color:#fff;border-color:transparent}
        .att-btn.primary:hover{color:#fff;filter:brightness(1.05)}
        .att-btn.danger:hover{color:#dc2626;border-color:#fecaca}
        .att-icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;color:var(--ps-text);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
        .att-icon-btn:hover{color:var(--ps-primary);border-color:#c4b5fd}
        .att-icon-btn:disabled{opacity:.4;cursor:not-allowed}
        .att-input,.att-select,.att-textarea{height:36px;padding:0 11px;border:1px solid var(--ps-line);border-radius:10px;font-size:.88rem;color:var(--ps-ink);background:#fff;min-width:0}
        .att-textarea{height:auto;padding:9px 11px;width:100%;resize:vertical;font-family:inherit}
        .att-input:focus,.att-select:focus,.att-textarea:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .att-label{display:block;font-size:.78rem;font-weight:600;color:var(--ps-muted);margin-bottom:5px}
        .att-hint{font-size:.8rem;color:var(--ps-muted);margin:6px 0 0}

        /* Empty state */
        .att-empty{padding:34px 28px;max-width:640px;margin:0 auto}
        .att-empty h2{font-family:var(--ps-display);font-size:1.4rem;font-weight:700;color:var(--ps-ink);margin:0 0 6px}
        .att-empty p{color:var(--ps-muted);margin:0 0 20px}
        .att-empty .row-gap{display:grid;gap:14px}

        /* Toolbar */
        .att-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:14px 16px;border-bottom:1px solid var(--ps-line);background:var(--ps-soft)}
        .att-toolbar .att-select{font-weight:600;max-width:260px}
        .att-spacer{flex:1}
        .att-seg{display:inline-flex;background:#fff;border:1px solid var(--ps-line);border-radius:10px;padding:3px}
        .att-seg button{border:none;background:none;padding:6px 12px;border-radius:7px;font-size:.84rem;font-weight:500;color:var(--ps-muted);cursor:pointer;display:inline-flex;align-items:center;gap:6px}
        .att-seg button.active{background:var(--ps-grad);color:#fff}
        .att-inline-form{display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:12px 16px;border-bottom:1px solid var(--ps-line);background:#fafaff}
        .att-inline-form .att-input{flex:1;min-width:180px}

        .att-pane{padding:16px}
        .att-bar{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:14px}
        .att-period{font-family:var(--ps-display);font-size:1.15rem;font-weight:700;color:var(--ps-ink);margin:0 4px;white-space:nowrap}
        .att-bar input[type=date]{font-weight:600}
        .att-saving{font-size:.8rem;color:var(--ps-muted);display:inline-flex;align-items:center;gap:6px}
        .att-saving.err{color:#dc2626}

        /* Day summary */
        .att-summary{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
        .att-stat{display:flex;align-items:baseline;gap:6px;padding:8px 12px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;font-size:.82rem;color:var(--ps-muted)}
        .att-stat b{font-size:1.1rem;color:var(--ps-ink);font-family:var(--ps-display)}
        .att-stat .dot{width:8px;height:8px;border-radius:50%;align-self:center}

        /* Marking list */
        .att-list{list-style:none;margin:0;padding:0;border:1px solid var(--ps-line);border-radius:12px;overflow:hidden}
        .att-row{display:flex;align-items:center;gap:12px;padding:9px 12px;border-bottom:1px solid var(--ps-line)}
        .att-row:last-child{border-bottom:none}
        .att-row:hover{background:#fafaff}
        .att-roll{width:56px;flex-shrink:0;font-size:.8rem;color:var(--ps-muted);font-variant-numeric:tabular-nums;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .att-name{flex:1;min-width:0;font-weight:500;color:var(--ps-ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .att-marks{display:inline-flex;gap:5px;flex-shrink:0}
        .att-mark{width:38px;height:34px;border-radius:9px;border:1px solid var(--ps-line);background:#fff;font-weight:700;font-size:.84rem;color:var(--ps-muted);cursor:pointer}
        .att-mark:hover{border-color:var(--c);color:var(--c)}
        .att-mark.on{background:var(--c);border-color:var(--c);color:#fff}
        .st-P{--c:var(--s-P);--bg:var(--s-P-bg)}
        .st-A{--c:var(--s-A);--bg:var(--s-A-bg)}
        .st-L{--c:var(--s-L);--bg:var(--s-L-bg)}
        .st-E{--c:var(--s-E);--bg:var(--s-E-bg)}
        .att-stat .dot{background:var(--c,#cbd5e1)}
        .att-none{padding:28px 16px;text-align:center;color:var(--ps-muted);font-size:.9rem}

        /* Monthly report */
        .att-legend{display:flex;flex-wrap:wrap;gap:12px;font-size:.78rem;color:var(--ps-muted);margin-bottom:10px}
        .att-legend span{display:inline-flex;align-items:center;gap:5px}
        .att-legend i.box{width:18px;height:18px;border-radius:5px;display:inline-flex;align-items:center;justify-content:center;font-style:normal;font-weight:700;font-size:.7rem;background:var(--bg);color:var(--c)}
        .att-table-wrap{overflow:auto;border:1px solid var(--ps-line);border-radius:12px;max-height:70vh}
        .att-table{border-collapse:separate;border-spacing:0;font-size:.78rem;width:max-content;min-width:100%}
        .att-table th,.att-table td{border-bottom:1px solid var(--ps-line);border-right:1px solid #f1f5f9;padding:0;text-align:center;height:32px}
        .att-table thead th{position:sticky;top:0;background:var(--ps-soft);z-index:2;font-weight:600;color:var(--ps-muted);padding:4px 0;min-width:30px}
        .att-table thead th small{display:block;font-weight:500;font-size:.62rem;text-transform:uppercase;opacity:.8}
        .att-table th.wknd,.att-table td.wknd{background:#f8fafc}
        .att-table thead th.wknd{background:#eef2f7}
        .att-table th.today{color:var(--ps-primary)}
        .att-table .sticky{position:sticky;left:0;background:#fff;z-index:1;text-align:left;padding:0 12px;min-width:190px;max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;border-right:1px solid var(--ps-line)}
        .att-table thead .sticky{z-index:3;background:var(--ps-soft)}
        .att-table .sticky small{color:var(--ps-muted);margin-right:6px}
        .att-table td.code{font-weight:700;color:var(--c);background:var(--bg)}
        .att-table td.code.clickable{cursor:pointer}
        .att-table td.tot{padding:0 10px;font-weight:600;color:var(--ps-ink);background:#fcfcfd;font-variant-numeric:tabular-nums}
        .att-table th.tot{padding:4px 10px}
        /* % stays in view while the days scroll sideways */
        .att-table .pct{position:sticky;right:0;z-index:1;min-width:64px;border-left:1px solid var(--ps-line);box-shadow:-6px 0 8px -6px rgb(15 23 42 / .15)}
        .att-table thead .pct{z-index:3;background:var(--ps-soft)}
        .att-table td.pct{font-weight:700;background:#fff}
        .att-table td.pct.low{color:#dc2626;background:#fef2f2}
        .att-table tfoot .pct{background:var(--ps-soft)}
        .att-table tbody tr:hover td:not(.code){background:#fafaff}
        .att-table tfoot td{background:var(--ps-soft);font-weight:600;color:var(--ps-muted);position:sticky;bottom:0}
        .att-table tfoot .sticky{background:var(--ps-soft)}

        /* People */
        .att-people-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px;margin-bottom:18px}
        .att-card{border:1px solid var(--ps-line);border-radius:12px;padding:14px}
        .att-card h3{font-size:.95rem;font-weight:700;color:var(--ps-ink);margin:0 0 10px}
        .att-add-row{display:flex;gap:8px}
        .att-add-row .roll{width:96px}
        .att-add-row .name{flex:1}
        .att-prow{display:flex;align-items:center;gap:8px;padding:7px 10px;border-bottom:1px solid var(--ps-line)}
        .att-prow:last-child{border-bottom:none}
        .att-prow .num{width:28px;font-size:.78rem;color:var(--ps-muted);text-align:right;flex-shrink:0}
        .att-prow .roll{width:96px;height:32px}
        .att-prow .name{flex:1;height:32px}
        .att-prow .att-icon-btn{width:32px;height:32px}

        /* Toasts */
        .att-toasts{position:fixed;right:18px;bottom:18px;z-index:1080;display:flex;flex-direction:column;gap:8px;max-width:340px}
        .att-toast{display:flex;align-items:flex-start;gap:10px;background:#fff;border:1px solid var(--ps-line);border-left:4px solid #10b981;border-radius:10px;padding:10px 12px;box-shadow:var(--ps-shadow);font-size:.86rem;color:var(--ps-ink)}
        .att-toast.err{border-left-color:#ef4444}
        .att-toast i{margin-top:2px;color:#10b981}.att-toast.err i{color:#ef4444}
        .att-toast div{flex:1}
        .att-toast button{border:none;background:none;color:var(--ps-muted);cursor:pointer}
        .att-banner{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;padding:12px 16px;border-radius:12px;background:#fef3c7;border:1px solid #fde68a;color:#92400e;font-size:.9rem}
        .att-banner span{flex:1;min-width:200px}
        .att-loading{padding:40px;text-align:center;color:var(--ps-muted)}

        @media (max-width: 767.98px){
            .att-toolbar .att-select{max-width:none;flex:1 1 100%}
            .att-seg{width:100%}.att-seg button{flex:1;justify-content:center}
            .att-people-grid{grid-template-columns:1fr}
            .att-row{flex-wrap:wrap}
            .att-name{flex-basis:calc(100% - 70px)}
            .att-marks{width:100%;justify-content:flex-end}
            .att-mark{flex:1;max-width:64px}
            .att-hide-sm{display:none}
        }
    </style>

    <?php $ui['tool_header']('attendance'); ?>

    <div class="container mb-5 att-app">
        <div class="att-banner" id="attBanner" role="alert" hidden></div>
        <div class="att-loading" id="attLoading"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Loading your registers…</div>

        <!-- First run: no registers yet -->
        <div class="att-empty" id="attEmpty" hidden>
            <h2>Create your first register</h2>
            <p>A register is one group you take attendance for: a class, a batch, a shift or a team.</p>
            <form class="row-gap" id="attFirstForm">
                <div>
                    <label class="att-label" for="attFirstName">Register name</label>
                    <input class="att-input w-100" id="attFirstName" maxlength="80" placeholder="e.g. Class 10 – A, Morning batch, Sales team" required>
                </div>
                <div>
                    <label class="att-label" for="attFirstPeople">People (optional, one per line)</label>
                    <textarea class="att-textarea" id="attFirstPeople" rows="6" placeholder="Asha Rao&#10;Rahul Verma&#10;12, Priya Singh"></textarea>
                    <p class="att-hint">Add a roll number or ID first with a comma if you like: <code>12, Priya Singh</code>. You can paste a column from Excel too.</p>
                </div>
                <div><button type="submit" class="att-btn primary"><i class="fas fa-plus" aria-hidden="true"></i> Create register</button></div>
            </form>
        </div>

        <div class="att-shell" id="attShell" hidden>
            <div class="att-toolbar">
                <label class="visually-hidden" for="attRegister">Register</label>
                <select class="att-select" id="attRegister"></select>
                <button type="button" class="att-icon-btn" id="attNewBtn" title="New register" aria-label="New register"><i class="fas fa-plus"></i></button>
                <button type="button" class="att-icon-btn" id="attRenameBtn" title="Rename register" aria-label="Rename register"><i class="fas fa-pen"></i></button>
                <button type="button" class="att-icon-btn" id="attDeleteBtn" title="Delete register" aria-label="Delete register"><i class="fas fa-trash-can"></i></button>
                <div class="att-spacer"></div>
                <div class="att-seg" role="tablist" aria-label="View">
                    <button type="button" role="tab" data-tab="mark"><i class="fas fa-user-check" aria-hidden="true"></i> Mark</button>
                    <button type="button" role="tab" data-tab="report"><i class="fas fa-table-cells" aria-hidden="true"></i> Monthly report</button>
                    <button type="button" role="tab" data-tab="people"><i class="fas fa-users" aria-hidden="true"></i> People</button>
                </div>
            </div>

            <form class="att-inline-form" id="attNameForm" hidden>
                <label class="visually-hidden" for="attNameInput">Register name</label>
                <input class="att-input" id="attNameInput" maxlength="80" required>
                <button type="submit" class="att-btn primary" id="attNameSubmit">Create</button>
                <button type="button" class="att-btn" id="attNameCancel">Cancel</button>
            </form>

            <!-- Mark a day -->
            <section class="att-pane" id="paneMark" role="tabpanel">
                <div class="att-bar">
                    <button type="button" class="att-icon-btn" data-day="-1" title="Previous day" aria-label="Previous day"><i class="fas fa-chevron-left"></i></button>
                    <label class="visually-hidden" for="attDate">Date</label>
                    <input type="date" class="att-input" id="attDate">
                    <button type="button" class="att-icon-btn" data-day="1" title="Next day" aria-label="Next day"><i class="fas fa-chevron-right"></i></button>
                    <button type="button" class="att-btn" id="attToday">Today</button>
                    <span class="att-period att-hide-sm" id="attDayName"></span>
                    <div class="att-spacer"></div>
                    <span class="att-saving" id="attSaving" aria-live="polite"></span>
                </div>
                <div class="att-summary" id="attSummary"></div>
                <div class="att-bar">
                    <input type="search" class="att-input" id="attSearch" placeholder="Search name or roll" aria-label="Search people" style="flex:1;min-width:160px">
                    <button type="button" class="att-btn" id="attRestPresent"><i class="fas fa-check-double" aria-hidden="true"></i> Mark remaining present</button>
                    <button type="button" class="att-btn danger" id="attClearDay"><i class="fas fa-eraser" aria-hidden="true"></i> Clear day</button>
                </div>
                <ul class="att-list" id="attList"></ul>
                <p class="att-hint">Tap a letter to mark, tap it again to clear. <b>P</b> present · <b>A</b> absent · <b>L</b> late · <b>E</b> excused leave. Everything saves as you go.</p>
            </section>

            <!-- Month sheet -->
            <section class="att-pane" id="paneReport" role="tabpanel" hidden>
                <div class="att-bar">
                    <button type="button" class="att-icon-btn" data-month="-1" title="Previous month" aria-label="Previous month"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="att-icon-btn" data-month="1" title="Next month" aria-label="Next month"><i class="fas fa-chevron-right"></i></button>
                    <h2 class="att-period" id="attMonthName" aria-live="polite"></h2>
                    <div class="att-spacer"></div>
                    <button type="button" class="att-btn" id="attCsv"><i class="fas fa-file-csv" aria-hidden="true"></i> Export CSV</button>
                    <button type="button" class="att-btn" id="attPrint"><i class="fas fa-print" aria-hidden="true"></i> Print</button>
                </div>
                <div class="att-legend">
                    <span class="st-P"><i class="box">P</i> Present</span>
                    <span class="st-A"><i class="box">A</i> Absent</span>
                    <span class="st-L"><i class="box">L</i> Late</span>
                    <span class="st-E"><i class="box">E</i> Excused leave</span>
                    <span>% = (present + late) ÷ (present + late + absent); leave days don't count against anyone. Below 75% is shown in red. Click a day number to mark that day.</span>
                </div>
                <div class="att-table-wrap"><table class="att-table" id="attTable"></table></div>
            </section>

            <!-- People -->
            <section class="att-pane" id="panePeople" role="tabpanel" hidden>
                <div class="att-people-grid">
                    <form class="att-card" id="attAddForm">
                        <h3>Add a person</h3>
                        <div class="att-add-row">
                            <input class="att-input roll" id="attAddRoll" maxlength="40" placeholder="Roll / ID" aria-label="Roll or ID (optional)">
                            <input class="att-input name" id="attAddName" maxlength="120" placeholder="Full name" aria-label="Full name" required>
                            <button type="submit" class="att-btn primary"><i class="fas fa-plus" aria-hidden="true"></i> Add</button>
                        </div>
                    </form>
                    <form class="att-card" id="attBulkForm">
                        <h3>Add many at once</h3>
                        <textarea class="att-textarea" id="attBulk" rows="3" placeholder="One per line: Asha Rao  or  12, Asha Rao"></textarea>
                        <div class="d-flex justify-content-between align-items-center mt-2 gap-2 flex-wrap">
                            <span class="att-hint m-0">Roll number first with a comma or tab is optional.</span>
                            <button type="submit" class="att-btn"><i class="fas fa-list" aria-hidden="true"></i> Add all</button>
                        </div>
                    </form>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
                    <b id="attPeopleCount" style="color:var(--ps-ink)"></b>
                    <button type="button" class="att-btn" id="attSortBtn"><i class="fas fa-arrow-down-a-z" aria-hidden="true"></i> Sort by roll, then name</button>
                </div>
                <div class="att-list" id="attPeople"></div>
                <p class="att-hint">Changes save when you leave a field. Removing someone keeps their past marks out of the report but doesn't affect anyone else.</p>
            </section>
        </div>
    </div>
    <div class="att-toasts" id="attToasts" aria-live="assertive"></div>

    <script>
        // Registers and marks live on the account (/api/admin/attendance-register,
        // app/services/admin/AttendanceRegisterAdminService.py), so they follow the
        // login across devices and are shared with the account's staff logins.
        // Only view preferences (last register and tab) stay in localStorage.
        (function () {
            const API = '/api/admin/attendance-register';
            const PREFS_KEY = 'psofts_attendance_prefs';
            const STATUS = { P: 'Present', A: 'Absent', L: 'Late', E: 'Leave' };
            const ORDER = ['P', 'A', 'L', 'E'];
            const LOW_PCT = 75;
            const WEEKDAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const $ = (id) => document.getElementById(id);

            let registers = [];
            let currentId = null;
            let tab = 'mark';
            let day = ymd(new Date());            // day shown on the Mark tab
            let month = day.slice(0, 7);          // month shown on the report
            let nameFormMode = null;              // 'new' | 'rename'
            const months = {};                    // "<registerId>|YYYY-MM" -> {date: {memberId: status}}
            const loading = {};                   // same key -> Promise
            let pending = {};                     // date -> {memberId: status | ""}
            let flushTimer = null;
            let inFlight = 0;

            // ---------- helpers ----------
            function ymd(d) {
                return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            }
            function parseYmd(s) { const [y, m, d] = s.split('-').map(Number); return new Date(y, m - 1, d); }
            function addDays(s, n) { const d = parseYmd(s); d.setDate(d.getDate() + n); return ymd(d); }
            function addMonths(m, n) { const [y, mo] = m.split('-').map(Number); const d = new Date(y, mo - 1 + n, 1); return ymd(d).slice(0, 7); }
            function daysIn(m) { const [y, mo] = m.split('-').map(Number); return new Date(y, mo, 0).getDate(); }
            function monthLabel(m) { return parseYmd(m + '-01').toLocaleDateString(undefined, { month: 'long', year: 'numeric' }); }
            function esc(s) {
                return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            }
            function loadPrefs() { try { return JSON.parse(localStorage.getItem(PREFS_KEY)) || {}; } catch (e) { return {}; } }
            function savePrefs() { try { localStorage.setItem(PREFS_KEY, JSON.stringify({ register: currentId, tab })); } catch (e) {} }
            function current() { return registers.find(r => r.id === currentId) || null; }

            function notify(message, isError) {
                const el = document.createElement('div');
                el.className = 'att-toast' + (isError ? ' err' : '');
                el.innerHTML = '<i class="fas ' + (isError ? 'fa-circle-exclamation' : 'fa-circle-check') + '" aria-hidden="true"></i><div></div><button type="button" aria-label="Dismiss"><i class="fas fa-xmark"></i></button>';
                el.querySelector('div').textContent = message;
                el.querySelector('button').onclick = () => el.remove();
                $('attToasts').appendChild(el);
                setTimeout(() => el.remove(), isError ? 8000 : 3500);
            }

            // ---------- server ----------
            class AuthError extends Error {}
            async function api(path, options) {
                let token = null;
                try { token = localStorage.getItem('auth_token'); } catch (e) {}
                if (!token) throw new AuthError('Please log in to use the attendance register.');
                const opts = Object.assign({}, options);
                opts.headers = Object.assign({ Authorization: 'Bearer ' + token }, opts.body ? { 'Content-Type': 'application/json' } : {});
                if (opts.body && typeof opts.body !== 'string') opts.body = JSON.stringify(opts.body);
                let res;
                try { res = await fetch(API + path, opts); }
                catch (e) { throw new Error('Could not reach the server. Check your connection and try again.'); }
                const data = await res.json().catch(() => ({}));
                if (res.status === 401 || res.status === 403) throw new AuthError('Your session has expired. Please log in again.');
                if (!res.ok || data.status === false) {
                    throw new Error(typeof data.detail === 'string' ? data.detail : 'Something went wrong. Please try again.');
                }
                return data;
            }
            function handleError(err) {
                if (err instanceof AuthError) {
                    const b = $('attBanner');
                    b.innerHTML = '<i class="fas fa-lock" aria-hidden="true"></i><span></span><a class="ps-btn ps-btn-primary ps-btn-sm" href="<?= BASE_PATH ?>/signup?mode=login&next=%2Fattendance">Log in</a>';
                    b.querySelector('span').textContent = err.message;
                    b.hidden = false;
                } else {
                    notify(err.message, true);
                }
            }

            function monthKey(rid, m) { return rid + '|' + m; }
            function getMonth(rid, m) {
                const key = monthKey(rid, m);
                if (months[key]) return Promise.resolve(months[key]);
                if (!loading[key]) {
                    loading[key] = api('/' + rid + '/marks?month=' + m)
                        .then(d => (months[key] = d.results || {}))
                        .finally(() => { delete loading[key]; });
                }
                return loading[key];
            }
            function marksFor(rid, date) {
                const mo = months[monthKey(rid, date.slice(0, 7))];
                return (mo && mo[date]) || null;
            }
            function setLocal(rid, date, mid, status) {
                const key = monthKey(rid, date.slice(0, 7));
                const mo = months[key] || (months[key] = {});
                const dm = mo[date] || (mo[date] = {});
                if (status) dm[mid] = status; else delete dm[mid];
            }

            // Marks are applied on screen right away and sent in small batches.
            function queueMark(mid, status) {
                const r = current();
                if (!r) return;
                setLocal(r.id, day, mid, status);
                const key = r.id + '|' + day;
                (pending[key] || (pending[key] = {}))[mid] = status || '';
                setSaving('Saving…');
                clearTimeout(flushTimer);
                flushTimer = setTimeout(flush, 350);
            }
            async function flush() {
                const batch = pending;
                pending = {};
                const jobs = Object.keys(batch).map(async (key) => {
                    const [rid, date] = key.split('|');
                    inFlight++;
                    try {
                        const res = await api('/' + rid + '/marks/' + date, { method: 'PUT', body: { marks: batch[key] } });
                        // The server's copy of the whole day, including other devices' marks.
                        const mo = months[monthKey(rid, date.slice(0, 7))];
                        if (mo) {
                            mo[date] = res.results || {};
                            // Re-apply anything queued for this day while we waited.
                            Object.entries(pending[key] || {}).forEach(([mid, st]) => setLocal(rid, date, mid, st));
                        }
                        return true;
                    } catch (err) {
                        handleError(err);
                        delete months[monthKey(rid, date.slice(0, 7))];  // reload what's really saved
                        return false;
                    } finally {
                        inFlight--;
                    }
                });
                const results = await Promise.all(jobs);
                if (results.includes(false)) {
                    setSaving('Not saved', true);
                    await refresh();
                } else if (!inFlight && !Object.keys(pending).length) {
                    setSaving('<i class="fas fa-check" aria-hidden="true"></i> Saved');
                }
                renderMarkCounts();
            }
            function setSaving(html, isErr) {
                const el = $('attSaving');
                el.innerHTML = html;
                el.classList.toggle('err', !!isErr);
            }
            window.addEventListener('beforeunload', function (e) {
                if (Object.keys(pending).length || inFlight) { e.preventDefault(); e.returnValue = ''; }
            });

            async function saveRegister(changes, okMessage) {
                const r = current();
                try {
                    const res = await api('/' + r.id, { method: 'PUT', body: changes });
                    registers[registers.findIndex(x => x.id === r.id)] = res.results;
                    if (okMessage) notify(okMessage);
                } catch (err) {
                    handleError(err);
                }
                renderAll();
            }

            // ---------- parsing people ----------
            function parsePeople(text) {
                return text.split(/\r?\n/).map(line => line.trim()).filter(Boolean).map(line => {
                    const m = line.match(/^([^,\t]{1,40})[,\t]\s*(.+)$/);
                    return m ? { roll: m[1].trim(), name: m[2].trim() } : { roll: '', name: line };
                }).filter(p => p.name);
            }

            // ---------- rendering ----------
            function renderAll() {
                $('attLoading').hidden = true;
                const has = registers.length > 0;
                $('attEmpty').hidden = has;
                $('attShell').hidden = !has;
                if (!has) return;
                if (!current()) currentId = registers[0].id;
                const sel = $('attRegister');
                sel.innerHTML = registers.map(r => '<option value="' + esc(r.id) + '">' + esc(r.name) + ' (' + r.members.length + ')</option>').join('');
                sel.value = currentId;
                document.querySelectorAll('.att-seg button').forEach(b => {
                    const on = b.dataset.tab === tab;
                    b.classList.toggle('active', on);
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                });
                $('paneMark').hidden = tab !== 'mark';
                $('paneReport').hidden = tab !== 'report';
                $('panePeople').hidden = tab !== 'people';
                savePrefs();
                if (tab === 'mark') renderMark();
                else if (tab === 'report') renderReport();
                else renderPeople();
            }

            function renderMark() {
                const r = current();
                $('attDate').value = day;
                $('attDayName').textContent = parseYmd(day).toLocaleDateString(undefined, { weekday: 'long', day: 'numeric', month: 'short' });
                const list = $('attList');
                if (!r.members.length) {
                    list.innerHTML = '<li class="att-none">No one in this register yet. <a href="#" data-goto="people">Add people</a> to start marking.</li>';
                    $('attSummary').innerHTML = '';
                    return;
                }
                const key = monthKey(r.id, day.slice(0, 7));
                if (!months[key]) {
                    list.innerHTML = '<li class="att-none"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Loading…</li>';
                    getMonth(r.id, day.slice(0, 7)).then(() => { if (tab === 'mark') renderMark(); }).catch(handleError);
                    return;
                }
                const marks = marksFor(r.id, day) || {};
                const q = $('attSearch').value.trim().toLowerCase();
                const shown = r.members.filter(m => !q || m.name.toLowerCase().includes(q) || m.roll.toLowerCase().includes(q));
                list.innerHTML = shown.length ? shown.map(m => {
                    const st = marks[m.id] || '';
                    return '<li class="att-row" data-mid="' + esc(m.id) + '">' +
                        '<span class="att-roll" title="' + esc(m.roll) + '">' + esc(m.roll) + '</span>' +
                        '<span class="att-name" title="' + esc(m.name) + '">' + esc(m.name) + '</span>' +
                        '<span class="att-marks" role="group" aria-label="Attendance for ' + esc(m.name) + '">' +
                        ORDER.map(s => '<button type="button" class="att-mark st-' + s + (st === s ? ' on' : '') + '" data-status="' + s +
                            '" aria-pressed="' + (st === s) + '" title="' + STATUS[s] + '">' + s + '</button>').join('') +
                        '</span></li>';
                }).join('') : '<li class="att-none">No one matches “' + esc(q) + '”.</li>';
                renderMarkCounts();
            }

            function renderMarkCounts() {
                const r = current();
                if (!r || tab !== 'mark' || !r.members.length) return;
                const marks = marksFor(r.id, day) || {};
                const counts = { P: 0, A: 0, L: 0, E: 0 };
                r.members.forEach(m => { if (counts[marks[m.id]] !== undefined) counts[marks[m.id]]++; });
                const unmarked = r.members.length - counts.P - counts.A - counts.L - counts.E;
                $('attSummary').innerHTML = ORDER.map(s =>
                    '<div class="att-stat st-' + s + '"><span class="dot"></span><b>' + counts[s] + '</b> ' + STATUS[s] + '</div>').join('') +
                    '<div class="att-stat"><span class="dot"></span><b>' + unmarked + '</b> Not marked</div>';
                // keep buttons in sync after a save brought in other devices' marks
                document.querySelectorAll('#attList .att-row').forEach(row => {
                    const st = marks[row.dataset.mid] || '';
                    row.querySelectorAll('.att-mark').forEach(b => {
                        const on = b.dataset.status === st;
                        b.classList.toggle('on', on);
                        b.setAttribute('aria-pressed', on);
                    });
                });
            }

            function monthStats(r, data) {
                const n = daysIn(month);
                return r.members.map(m => {
                    const t = { P: 0, A: 0, L: 0, E: 0 }, cells = [];
                    for (let d = 1; d <= n; d++) {
                        const date = month + '-' + String(d).padStart(2, '0');
                        const st = (data[date] || {})[m.id] || '';
                        if (st) t[st]++;
                        cells.push(st);
                    }
                    const base = t.P + t.L + t.A;
                    return { m, t, cells, pct: base ? Math.round((t.P + t.L) * 1000 / base) / 10 : null };
                });
            }

            function renderReport() {
                const r = current();
                $('attMonthName').textContent = monthLabel(month);
                const table = $('attTable');
                if (!r.members.length) {
                    table.innerHTML = '<tbody><tr><td class="att-none">No one in this register yet.</td></tr></tbody>';
                    return;
                }
                const key = monthKey(r.id, month);
                if (!months[key]) {
                    table.innerHTML = '<tbody><tr><td class="att-none"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Loading…</td></tr></tbody>';
                    getMonth(r.id, month).then(() => { if (tab === 'report') renderReport(); }).catch(handleError);
                    return;
                }
                const data = months[key];
                const n = daysIn(month);
                const today = ymd(new Date());
                const dayMeta = [];
                for (let d = 1; d <= n; d++) {
                    const date = month + '-' + String(d).padStart(2, '0');
                    const wd = parseYmd(date).getDay();
                    dayMeta.push({ d, date, wd, wknd: wd === 0 || wd === 6 });
                }
                const rows = monthStats(r, data);
                let html = '<thead><tr><th class="sticky">Name</th>' +
                    dayMeta.map(x => '<th class="' + (x.wknd ? 'wknd ' : '') + (x.date === today ? 'today' : '') + '"><a href="#" data-open-day="' + x.date +
                        '" style="color:inherit;text-decoration:none" title="Mark ' + x.date + '">' + x.d + '</a><small>' + WEEKDAYS[x.wd][0] + '</small></th>').join('') +
                    ORDER.map(s => '<th class="tot st-' + s + '" style="color:var(--c)">' + s + '</th>').join('') +
                    '<th class="tot pct">%</th></tr></thead><tbody>';
                rows.forEach(row => {
                    html += '<tr><td class="sticky" title="' + esc(row.m.name) + '">' + (row.m.roll ? '<small>' + esc(row.m.roll) + '</small>' : '') + esc(row.m.name) + '</td>' +
                        row.cells.map((st, i) => '<td class="' + (st ? 'code st-' + st : '') + (dayMeta[i].wknd && !st ? ' wknd' : '') + '"' +
                            (st ? ' title="' + STATUS[st] + '"' : '') + '>' + st + '</td>').join('') +
                        ORDER.map(s => '<td class="tot">' + row.t[s] + '</td>').join('') +
                        '<td class="tot pct' + (row.pct !== null && row.pct < LOW_PCT ? ' low' : '') + '">' + (row.pct === null ? '–' : row.pct + '%') + '</td></tr>';
                });
                // Per-day present count
                html += '</tbody><tfoot><tr><td class="sticky">Present (P + L)</td>' + dayMeta.map((x, i) => {
                    const c = rows.reduce((a, row) => a + (row.cells[i] === 'P' || row.cells[i] === 'L' ? 1 : 0), 0);
                    const any = rows.some(row => row.cells[i]);
                    return '<td>' + (any ? c : '') + '</td>';
                }).join('') + '<td colspan="4"></td><td class="pct"></td></tr></tfoot>';
                table.innerHTML = html;
            }

            function renderPeople() {
                const r = current();
                $('attPeopleCount').textContent = r.members.length + (r.members.length === 1 ? ' person' : ' people') + ' in ' + r.name;
                const box = $('attPeople');
                if (!r.members.length) {
                    box.innerHTML = '<div class="att-none">No one here yet. Add people above.</div>';
                    return;
                }
                box.innerHTML = r.members.map((m, i) =>
                    '<div class="att-prow" data-mid="' + esc(m.id) + '">' +
                    '<span class="num">' + (i + 1) + '</span>' +
                    '<input class="att-input roll" data-field="roll" maxlength="40" value="' + esc(m.roll) + '" placeholder="Roll" aria-label="Roll or ID">' +
                    '<input class="att-input name" data-field="name" maxlength="120" value="' + esc(m.name) + '" aria-label="Name" required>' +
                    '<button type="button" class="att-icon-btn" data-move="-1" title="Move up" aria-label="Move up"' + (i === 0 ? ' disabled' : '') + '><i class="fas fa-arrow-up"></i></button>' +
                    '<button type="button" class="att-icon-btn" data-move="1" title="Move down" aria-label="Move down"' + (i === r.members.length - 1 ? ' disabled' : '') + '><i class="fas fa-arrow-down"></i></button>' +
                    '<button type="button" class="att-icon-btn" data-remove title="Remove" aria-label="Remove ' + esc(m.name) + '"><i class="fas fa-user-minus"></i></button>' +
                    '</div>').join('');
            }

            // ---------- export ----------
            function csvCell(v) {
                let s = String(v == null ? '' : v);
                if (/^[=+\-@]/.test(s)) s = "'" + s;  // don't let a name run as a spreadsheet formula
                return /[",\r\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
            }
            function exportCsv() {
                const r = current();
                const data = months[monthKey(r.id, month)];
                if (!data) return;
                const n = daysIn(month);
                const head = ['Roll', 'Name'];
                for (let d = 1; d <= n; d++) head.push(String(d));
                head.push('Present', 'Absent', 'Late', 'Leave', 'Attendance %');
                const lines = [head];
                monthStats(r, data).forEach(row => lines.push([row.m.roll, row.m.name, ...row.cells, row.t.P, row.t.A, row.t.L, row.t.E, row.pct === null ? '' : row.pct]));
                const blob = new Blob(['﻿' + lines.map(l => l.map(csvCell).join(',')).join('\r\n')], { type: 'text/csv;charset=utf-8' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                // Keep any language's letters; drop only characters filenames can't hold.
                a.download = (r.name.replace(/[\\/:*?"<>|\u0000-\u001f]+/g, ' ').replace(/\s+/g, ' ').trim() || 'attendance') + ' - ' + month + '.csv';
                a.click();
                setTimeout(() => URL.revokeObjectURL(a.href), 1000);
            }
            function printReport() {
                const r = current();
                if (!months[monthKey(r.id, month)]) return;
                const w = window.open('', '_blank');
                if (!w) { notify('Allow pop-ups for this site to print.', true); return; }
                const css = 'body{font-family:system-ui,Segoe UI,Roboto,sans-serif;margin:18px;color:#0f172a}h1{font-size:18px;margin:0 0 2px}p{margin:0 0 12px;color:#64748b;font-size:12px}' +
                    'table{border-collapse:collapse;font-size:10px;width:100%}th,td{border:1px solid #cbd5e1;padding:3px 2px;text-align:center}' +
                    'td.sticky,th.sticky{text-align:left;padding:3px 6px;white-space:nowrap}th small{display:block;font-weight:400;color:#64748b}' +
                    'th a{color:inherit;text-decoration:none}.code{font-weight:700}.st-A{color:#dc2626}.st-L{color:#d97706}.st-E{color:#2563eb}.st-P{color:#16a34a}' +
                    '.wknd{background:#f1f5f9}.low{color:#dc2626;font-weight:700}tfoot td{background:#f8fafc;font-weight:600}@page{size:landscape;margin:10mm}';
                w.document.write('<!doctype html><html><head><meta charset="utf-8"><title>' + esc(r.name + ' – ' + monthLabel(month)) + '</title><style>' + css + '</style></head><body>' +
                    '<h1>' + esc(r.name) + ' – Attendance</h1><p>' + esc(monthLabel(month)) + ' · P present · A absent · L late · E leave · % = (P + L) ÷ (P + L + A)</p>' +
                    '<table>' + $('attTable').innerHTML + '</table></body></html>');
                w.document.close();
                w.focus();
                setTimeout(() => w.print(), 250);
            }

            // ---------- name form (new / rename) ----------
            function openNameForm(mode) {
                nameFormMode = mode;
                const f = $('attNameForm');
                f.hidden = false;
                $('attNameInput').value = mode === 'rename' ? current().name : '';
                $('attNameInput').placeholder = mode === 'rename' ? 'Register name' : 'New register name, e.g. Class 9 – B';
                $('attNameSubmit').textContent = mode === 'rename' ? 'Rename' : 'Create';
                $('attNameInput').focus();
            }
            function closeNameForm() { $('attNameForm').hidden = true; nameFormMode = null; }

            async function createRegister(name, members) {
                const res = await api('', { method: 'POST', body: { name, members } });
                registers.push(res.results);
                currentId = res.results.id;
                tab = res.results.members.length ? 'mark' : 'people';
                notify('Register “' + res.results.name + '” created.');
                renderAll();
            }

            // ---------- events ----------
            $('attFirstForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const btn = this.querySelector('button[type=submit]');
                btn.disabled = true;
                try { await createRegister($('attFirstName').value, parsePeople($('attFirstPeople').value)); }
                catch (err) { handleError(err); }
                btn.disabled = false;
            });
            $('attRegister').addEventListener('change', function () { currentId = this.value; $('attSearch').value = ''; renderAll(); });
            $('attNewBtn').addEventListener('click', () => openNameForm('new'));
            $('attRenameBtn').addEventListener('click', () => openNameForm('rename'));
            $('attNameCancel').addEventListener('click', closeNameForm);
            $('attNameForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const name = $('attNameInput').value;
                try {
                    if (nameFormMode === 'rename') await saveRegister({ name }, 'Register renamed.');
                    else await createRegister(name, []);
                    closeNameForm();
                } catch (err) { handleError(err); }
            });
            $('attDeleteBtn').addEventListener('click', async function () {
                const r = current();
                if (!confirm('Delete “' + r.name + '” and all of its attendance marks? This cannot be undone.')) return;
                try {
                    await api('/' + r.id, { method: 'DELETE' });
                    registers = registers.filter(x => x.id !== r.id);
                    currentId = registers.length ? registers[0].id : null;
                    notify('Register deleted.');
                } catch (err) { handleError(err); }
                renderAll();
            });
            document.querySelectorAll('.att-seg button').forEach(b => b.addEventListener('click', () => { tab = b.dataset.tab; renderAll(); }));
            document.addEventListener('click', function (e) {
                const go = e.target.closest('[data-goto]');
                if (go) { e.preventDefault(); tab = go.dataset.goto; renderAll(); }
                const open = e.target.closest('[data-open-day]');
                if (open) { e.preventDefault(); day = open.dataset.openDay; tab = 'mark'; renderAll(); }
            });

            // Mark tab
            document.querySelectorAll('[data-day]').forEach(b => b.addEventListener('click', () => { day = addDays(day, Number(b.dataset.day)); renderMark(); }));
            $('attToday').addEventListener('click', () => { day = ymd(new Date()); renderMark(); });
            $('attDate').addEventListener('change', function () { if (this.value) { day = this.value; renderMark(); } });
            $('attSearch').addEventListener('input', renderMark);
            $('attList').addEventListener('click', function (e) {
                const b = e.target.closest('.att-mark');
                if (!b) return;
                const mid = b.closest('.att-row').dataset.mid;
                queueMark(mid, b.classList.contains('on') ? '' : b.dataset.status);
                renderMarkCounts();
            });
            $('attRestPresent').addEventListener('click', function () {
                const r = current();
                const marks = marksFor(r.id, day) || {};
                const todo = r.members.filter(m => !marks[m.id]);
                if (!todo.length) { notify('Everyone is already marked for this day.'); return; }
                todo.forEach(m => queueMark(m.id, 'P'));
                renderMarkCounts();
            });
            $('attClearDay').addEventListener('click', function () {
                const r = current();
                const marks = marksFor(r.id, day) || {};
                const ids = Object.keys(marks).filter(mid => r.members.some(m => m.id === mid));
                if (!ids.length) return;
                if (!confirm('Clear all ' + ids.length + ' marks for ' + day + '?')) return;
                ids.forEach(mid => queueMark(mid, ''));
                renderMarkCounts();
            });

            // Report tab
            document.querySelectorAll('[data-month]').forEach(b => b.addEventListener('click', () => { month = addMonths(month, Number(b.dataset.month)); renderReport(); }));
            $('attCsv').addEventListener('click', exportCsv);
            $('attPrint').addEventListener('click', printReport);

            // People tab
            $('attAddForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const name = $('attAddName').value.trim();
                if (!name) return;
                const r = current();
                await saveRegister({ members: r.members.concat([{ name, roll: $('attAddRoll').value.trim() }]) });
                $('attAddName').value = '';
                $('attAddRoll').value = '';
                $('attAddName').focus();
            });
            $('attBulkForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const people = parsePeople($('attBulk').value);
                if (!people.length) return;
                await saveRegister({ members: current().members.concat(people) }, 'Added ' + people.length + (people.length === 1 ? ' person.' : ' people.'));
                $('attBulk').value = '';
            });
            $('attPeople').addEventListener('change', function (e) {
                const input = e.target.closest('input[data-field]');
                if (!input) return;
                const mid = input.closest('.att-prow').dataset.mid;
                const r = current();
                if (input.dataset.field === 'name' && !input.value.trim()) {
                    notify('Name can’t be empty.', true);
                    input.value = r.members.find(m => m.id === mid).name;
                    return;
                }
                saveRegister({ members: r.members.map(m => m.id === mid ? Object.assign({}, m, { [input.dataset.field]: input.value.trim() }) : m) });
            });
            $('attPeople').addEventListener('click', function (e) {
                const btn = e.target.closest('button');
                if (!btn) return;
                const r = current();
                const mid = btn.closest('.att-prow').dataset.mid;
                const i = r.members.findIndex(m => m.id === mid);
                const list = r.members.slice();
                if (btn.hasAttribute('data-remove')) {
                    if (!confirm('Remove ' + r.members[i].name + ' from this register?')) return;
                    list.splice(i, 1);
                    saveRegister({ members: list });
                } else if (btn.dataset.move) {
                    const j = i + Number(btn.dataset.move);
                    if (j < 0 || j >= list.length) return;
                    [list[i], list[j]] = [list[j], list[i]];
                    saveRegister({ members: list });
                }
            });
            $('attSortBtn').addEventListener('click', function () {
                const coll = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
                const list = current().members.slice().sort((a, b) =>
                    (a.roll ? 0 : 1) - (b.roll ? 0 : 1) || coll.compare(a.roll, b.roll) || coll.compare(a.name, b.name));
                saveRegister({ members: list }, 'Sorted.');
            });

            // ---------- init ----------
            async function refresh() {
                try {
                    registers = (await api('')).results || [];
                    $('attBanner').hidden = true;
                } catch (err) {
                    handleError(err);
                    $('attLoading').hidden = true;
                    return;
                }
                renderAll();
            }
            const prefs = loadPrefs();
            if (['mark', 'report', 'people'].includes(prefs.tab)) tab = prefs.tab;
            currentId = prefs.register || null;
            refresh();
        })();
    </script>
<?php $this->stop(); ?>

