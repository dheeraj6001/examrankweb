<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'calendar'; ?>


<?php $this->start('title'); ?>Calendar Planner<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        .cal-app *,.cal-app *::before,.cal-app *::after{box-sizing:border-box}
        .cal-app{font-family:var(--ps-font);color:var(--ps-text);
            --t-event:#6366f1;--t-event-bg:#eef2ff;
            --t-task:#0ea5e9;--t-task-bg:#e0f2fe;
            --t-reminder:#f59e0b;--t-reminder-bg:#fef3c7;
            --t-note:#10b981;--t-note-bg:#d1fae5}

        .cal-shell{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow);overflow:hidden}

        /* Toolbar */
        .cal-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--ps-line);background:var(--ps-soft)}
        .cal-nav{display:flex;align-items:center;gap:4px}
        .cal-icon-btn{width:36px;height:36px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;color:var(--ps-text);cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
        .cal-icon-btn:hover{color:var(--ps-primary);border-color:#c4b5fd}
        .cal-today-btn{height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;color:var(--ps-ink);font-weight:500;font-size:.86rem;cursor:pointer}
        .cal-today-btn:hover{color:var(--ps-primary);border-color:#c4b5fd}
        .cal-period{font-family:var(--ps-display);font-size:1.3rem;font-weight:700;color:var(--ps-ink);margin:0 6px;white-space:nowrap}
        .cal-seg{display:inline-flex;background:#fff;border:1px solid var(--ps-line);border-radius:10px;padding:3px}
        .cal-seg button{border:none;background:none;padding:6px 12px;border-radius:7px;font-size:.84rem;font-weight:500;color:var(--ps-muted);cursor:pointer}
        .cal-seg button.active{background:var(--ps-grad);color:#fff}
        .cal-spacer{flex:1}
        .cal-search{position:relative;width:200px}
        .cal-search i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.8rem}
        .cal-search input{width:100%;height:36px;padding:0 10px 0 30px;border:1px solid var(--ps-line);border-radius:10px;font-size:.86rem;color:var(--ps-ink);background:#fff}
        .cal-search input:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}

        .cal-filters{display:flex;flex-wrap:wrap;gap:6px;padding:10px 16px;border-bottom:1px solid var(--ps-line)}
        .cal-chip{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:999px;border:1px solid var(--ps-line);background:#fff;font-size:.8rem;font-weight:500;color:var(--ps-text);cursor:pointer;user-select:none}
        .cal-chip .dot{width:8px;height:8px;border-radius:50%}
        .cal-chip.off{opacity:.45;text-decoration:line-through}
        .cal-chip.off .dot{background:#cbd5e1 !important}
        .cal-filters .cal-export{margin-left:auto;border:none;background:none;color:var(--ps-muted);font-size:.8rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:6px}
        .cal-filters .cal-export:hover{color:var(--ps-primary)}

        .cal-body{display:grid;grid-template-columns:1fr 310px;min-height:620px}
        .cal-main{min-width:0;border-right:1px solid var(--ps-line)}

        /* Month view */
        .cal-weekdays{display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid var(--ps-line)}
        .cal-weekdays div{padding:9px 10px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ps-muted)}
        .cal-grid{display:grid;grid-template-columns:repeat(7,1fr);grid-auto-rows:minmax(104px,1fr)}
        .cal-cell{border-right:1px solid var(--ps-line);border-bottom:1px solid var(--ps-line);padding:6px;cursor:pointer;position:relative;min-width:0;transition:background .12s}
        .cal-cell:nth-child(7n){border-right:none}
        .cal-cell:hover{background:#fafaff}
        .cal-cell.other{background:#fcfcfd}
        .cal-cell.other .cal-daynum{color:#cbd5e1}
        .cal-cell.selected{background:var(--ps-tint);box-shadow:inset 0 0 0 2px #c4b5fd}
        .cal-cell.drag-over{background:#ede9fe;box-shadow:inset 0 0 0 2px var(--ps-primary)}
        .cal-cell-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px}
        .cal-daynum{width:26px;height:26px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:500;color:var(--ps-ink)}
        .cal-cell.today .cal-daynum{background:var(--ps-grad);color:#fff}
        .cal-cell-add{width:22px;height:22px;border-radius:6px;border:none;background:none;color:var(--ps-muted);opacity:0;cursor:pointer;font-size:.72rem}
        .cal-cell:hover .cal-cell-add{opacity:1}
        .cal-cell-add:hover{background:#fff;color:var(--ps-primary)}
        .cal-pill{display:flex;align-items:center;gap:5px;font-size:.74rem;line-height:1.2;padding:3px 6px;border-radius:6px;margin-bottom:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;cursor:pointer;border-left:3px solid;font-weight:500}
        .cal-pill .t{font-weight:700;flex-shrink:0}
        .cal-pill span.txt{overflow:hidden;text-overflow:ellipsis}
        .cal-pill.done span.txt{text-decoration:line-through;opacity:.6}
        .cal-pill[draggable="true"]{cursor:grab}
        .cal-more{font-size:.72rem;font-weight:500;color:var(--ps-muted);padding:1px 6px}
        .cal-dots{display:none;gap:3px;flex-wrap:wrap;padding:0 2px}
        .cal-dots span{width:6px;height:6px;border-radius:50%}

        .type-event{--c:var(--t-event);--bg:var(--t-event-bg)}
        .type-task{--c:var(--t-task);--bg:var(--t-task-bg)}
        .type-reminder{--c:var(--t-reminder);--bg:var(--t-reminder-bg)}
        .type-note{--c:var(--t-note);--bg:var(--t-note-bg)}
        .cal-pill{background:var(--bg);border-left-color:var(--c);color:var(--ps-ink)}
        .cal-dots span,.cal-chip .dot{background:var(--c)}

        /* Week view */
        .cal-week{display:grid;grid-template-columns:repeat(7,1fr);min-height:620px}
        .cal-wcol{border-right:1px solid var(--ps-line);padding:10px 8px;min-width:0;cursor:pointer}
        .cal-wcol:last-child{border-right:none}
        .cal-wcol.selected{background:var(--ps-tint)}
        .cal-wcol.drag-over{background:#ede9fe}
        .cal-whead{text-align:center;margin-bottom:10px}
        .cal-whead .wd{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ps-muted)}
        .cal-whead .dn{font-family:var(--ps-display);font-size:1.4rem;font-weight:700;color:var(--ps-ink);width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center}
        .cal-wcol.today .dn{background:var(--ps-grad);color:#fff}
        .cal-wcol .cal-pill{white-space:normal;flex-wrap:wrap;padding:6px 7px}

        /* Agenda view */
        .cal-agenda{padding:8px 20px 20px}
        .cal-agenda-day{display:grid;grid-template-columns:90px 1fr;gap:16px;padding:14px 0;border-bottom:1px solid var(--ps-line)}
        .cal-agenda-date .d{font-family:var(--ps-display);font-size:1.6rem;font-weight:700;color:var(--ps-ink);line-height:1}
        .cal-agenda-date .m{font-size:.76rem;color:var(--ps-muted);text-transform:uppercase;letter-spacing:.05em;margin-top:4px}
        .cal-agenda-date.today .d{color:var(--ps-primary)}

        /* Item rows (side panel + agenda) */
        .cal-item{display:flex;gap:10px;align-items:flex-start;padding:10px 12px;border:1px solid var(--ps-line);border-radius:12px;margin-bottom:8px;background:#fff;cursor:pointer;transition:border-color .15s,box-shadow .15s}
        .cal-item:hover{border-color:#cbd5e1;box-shadow:var(--ps-shadow-sm)}
        .cal-item-icon{width:30px;height:30px;border-radius:9px;background:var(--bg);color:var(--c);display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0}
        .cal-item-main{flex:1;min-width:0}
        .cal-item-title{font-weight:500;font-size:.9rem;color:var(--ps-ink);word-break:break-word}
        .cal-item.done .cal-item-title{text-decoration:line-through;color:var(--ps-muted)}
        .cal-item-meta{font-size:.76rem;color:var(--ps-muted);margin-top:2px;display:flex;flex-wrap:wrap;gap:4px 10px}
        .cal-item-notes{font-size:.8rem;color:var(--ps-text);margin-top:5px;white-space:pre-wrap;word-break:break-word}
        .cal-check{width:20px;height:20px;border-radius:6px;border:2px solid #cbd5e1;background:#fff;flex-shrink:0;margin-top:5px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.65rem}
        .cal-check.on{background:var(--t-task);border-color:var(--t-task)}

        /* Side panel */
        .cal-side{padding:18px;display:flex;flex-direction:column;gap:20px;min-width:0;background:#fff}
        .cal-side h4{font-family:var(--ps-font);font-size:.74rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--ps-muted);margin:0 0 10px}
        .cal-side-date{font-family:var(--ps-display);font-size:1.35rem;font-weight:700;color:var(--ps-ink);margin:0}
        .cal-side-sub{font-size:.82rem;color:var(--ps-muted);margin:2px 0 12px}
        .cal-quick{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:14px}
        .cal-quick button{border:1px solid var(--ps-line);background:#fff;border-radius:10px;padding:8px 4px;font-size:.72rem;font-weight:500;color:var(--ps-text);cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px}
        .cal-quick button i{color:var(--c);font-size:.9rem}
        .cal-quick button:hover{border-color:var(--c);background:var(--bg)}
        .cal-empty{color:var(--ps-muted);font-size:.84rem;text-align:center;padding:22px 8px;border:1px dashed #cbd5e1;border-radius:12px}
        .cal-empty i{display:block;font-size:1.3rem;color:#c4b5fd;margin-bottom:8px}
        .cal-notify{display:flex;gap:10px;align-items:flex-start;padding:12px;border-radius:12px;background:var(--ps-tint);border:1px solid #ddd6fe;font-size:.8rem;color:var(--ps-text)}
        .cal-notify i{color:var(--ps-primary);margin-top:2px}
        .cal-notify button{margin-top:6px;border:none;background:none;padding:0;color:var(--ps-primary);font-weight:700;cursor:pointer;font-size:.8rem}

        /* Modal */
        #calModal .modal-content{border:none;border-radius:var(--ps-radius);box-shadow:var(--ps-shadow-lg);font-family:var(--ps-font)}
        #calModal .modal-header,#calModal .modal-footer{border-color:var(--ps-line);padding:16px 22px}
        #calModal .modal-title{font-family:var(--ps-display);font-weight:700;color:var(--ps-ink)}
        #calModal .modal-body{padding:20px 22px}
        .cal-types{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-bottom:16px}
        .cal-types button{border:1px solid var(--ps-line);background:#fff;border-radius:10px;padding:9px 4px;font-size:.8rem;font-weight:500;color:var(--ps-text);cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px}
        .cal-types button i{color:var(--c)}
        .cal-types button.active{border-color:var(--c);background:var(--bg);color:var(--ps-ink);box-shadow:0 0 0 1px var(--c)}
        .cal-form .row-f{margin-bottom:14px}
        .cal-form .split{display:flex;gap:12px;margin-bottom:14px}
        .cal-form .split>div{flex:1;min-width:0}
        .cal-form label{font-size:.8rem;color:var(--ps-ink);font-weight:500;display:block;margin-bottom:6px}
        .cal-form input,.cal-form select,.cal-form textarea{width:100%;padding:10px 12px;border:1px solid var(--ps-line);border-radius:10px;font-size:.92rem;font-family:inherit;color:var(--ps-ink);background:#fff}
        .cal-form textarea{resize:vertical;min-height:70px}
        .cal-form input:focus,.cal-form select:focus,.cal-form textarea:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .cal-form .allday{display:flex;align-items:center;gap:8px;font-size:.86rem;font-weight:500;color:var(--ps-text);margin:0 0 14px;cursor:pointer}
        .cal-form .allday input{width:auto}
        .cal-form .hint{font-size:.74rem;color:var(--ps-muted);margin-top:5px}
        #calModal .modal-footer .cal-del{margin-right:auto;border:none;background:none;color:#dc2626;font-weight:500;font-size:.86rem;cursor:pointer;display:inline-flex;align-items:center;gap:6px}

        /* Reminder toasts */
        .cal-toasts{position:fixed;right:18px;bottom:18px;z-index:3000;display:flex;flex-direction:column;gap:10px;max-width:340px}
        .cal-toast{background:#fff;border:1px solid var(--ps-line);border-left:4px solid var(--t-reminder);border-radius:12px;box-shadow:var(--ps-shadow-lg);padding:12px 14px;display:flex;gap:10px;align-items:flex-start;animation:psFadeInUp .3s ease both}
        .cal-toast i{color:var(--t-reminder);margin-top:3px}
        .cal-toast b{display:block;color:var(--ps-ink);font-size:.9rem}
        .cal-toast span{font-size:.8rem;color:var(--ps-muted)}
        .cal-toast button{margin-left:auto;border:none;background:none;color:#94a3b8;cursor:pointer}

        .cal-info{margin-top:28px}

        @media (max-width: 991.98px){
            .cal-body{grid-template-columns:1fr}
            .cal-main{border-right:none;border-bottom:1px solid var(--ps-line)}
            .cal-search{width:100%;order:10}
        }
        @media (max-width: 767.98px){
            .cal-period{font-size:1.1rem}
            .cal-grid{grid-auto-rows:minmax(58px,1fr)}
            .cal-cell{padding:4px}
            .cal-cell .cal-pill,.cal-cell .cal-more,.cal-cell-add{display:none}
            .cal-cell .cal-dots{display:flex}
            .cal-weekdays div{padding:8px 4px;text-align:center;font-size:.66rem}
            .cal-cell-head{justify-content:center}
            .cal-week{grid-template-columns:1fr;min-height:0}
            .cal-wcol{border-right:none;border-bottom:1px solid var(--ps-line);display:grid;grid-template-columns:56px 1fr;gap:10px}
            .cal-whead{margin:0}
            .cal-agenda{padding:4px 14px 14px}
            .cal-agenda-day{grid-template-columns:60px 1fr;gap:10px}
            .cal-form .split{flex-direction:column}
        }
    </style>

    <?php $ui['tool_header']('calendar'); ?>

    <div class="container mb-5 cal-app">
        <div class="cal-sync-banner" id="calSyncBanner" role="alert" hidden></div>

        <div class="cal-shell">
            <div class="cal-toolbar">
                <div class="cal-nav">
                    <button type="button" class="cal-icon-btn" onclick="shiftPeriod(-1)" title="Previous" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="cal-icon-btn" onclick="shiftPeriod(1)" title="Next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
                </div>
                <button type="button" class="cal-today-btn" onclick="goToday()">Today</button>
                <h2 class="cal-period" id="calPeriod" aria-live="polite"></h2>
                <div class="cal-spacer"></div>
                <div class="cal-search">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="calSearch" placeholder="Search" aria-label="Search calendar">
                </div>
                <div class="cal-seg" role="tablist" aria-label="Calendar view">
                    <button type="button" data-view="month" onclick="setView('month')">Month</button>
                    <button type="button" data-view="week" onclick="setView('week')">Week</button>
                    <button type="button" data-view="agenda" onclick="setView('agenda')">Agenda</button>
                </div>
                <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" onclick="openModal()"><i class="fas fa-plus" aria-hidden="true"></i> New</button>
            </div>

            <div class="cal-filters" id="calFilters"></div>

            <div class="cal-body">
                <div class="cal-main" id="calMain"></div>
                <aside class="cal-side">
                    <div>
                        <p class="cal-side-date" id="sideDate"></p>
                        <p class="cal-side-sub" id="sideSub"></p>
                        <div class="cal-quick" id="sideQuick"></div>
                        <div id="sideList"></div>
                    </div>
                    <div>
                        <h4>Coming up</h4>
                        <div id="sideUpcoming"></div>
                    </div>
                    <div id="sideNotify"></div>
                </aside>
            </div>
        </div>

        <div class="modal fade" id="calModal" tabindex="-1" aria-labelledby="calModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="calModalTitle">New item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body cal-form">
                        <div class="cal-types" id="calTypes" role="radiogroup" aria-label="Type"></div>
                        <div class="row-f">
                            <label for="fTitle">Title</label>
                            <input type="text" id="fTitle" placeholder="What's happening?">
                        </div>
                        <div class="split">
                            <div>
                                <label for="fDate">Date</label>
                                <input type="date" id="fDate">
                            </div>
                            <div id="fTimeWrap">
                                <label for="fTime">Time</label>
                                <input type="time" id="fTime">
                            </div>
                            <div id="fEndWrap">
                                <label for="fEnd">Ends</label>
                                <input type="time" id="fEnd">
                            </div>
                        </div>
                        <label class="allday" id="fAllDayWrap"><input type="checkbox" id="fAllDay"> All day</label>
                        <div class="split">
                            <div>
                                <label for="fRepeat">Repeat</label>
                                <select id="fRepeat">
                                    <option value="none">Does not repeat</option>
                                    <option value="daily">Every day</option>
                                    <option value="weekly">Every week</option>
                                    <option value="monthly">Every month</option>
                                    <option value="yearly">Every year</option>
                                </select>
                            </div>
                            <div>
                                <label for="fRemind">Alert</label>
                                <select id="fRemind">
                                    <option value="">No alert</option>
                                    <option value="0">At the time</option>
                                    <option value="5">5 minutes before</option>
                                    <option value="15">15 minutes before</option>
                                    <option value="30">30 minutes before</option>
                                    <option value="60">1 hour before</option>
                                    <option value="1440">1 day before</option>
                                </select>
                            </div>
                        </div>
                        <div class="row-f" style="margin-bottom:0">
                            <label for="fNotes" id="fNotesLabel">Notes</label>
                            <textarea id="fNotes" placeholder="Details, links, agenda..."></textarea>
                            <div class="hint" id="fHint"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cal-del" id="fDelete" onclick="deleteItem()"><i class="far fa-trash-can"></i> Delete</button>
                        <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" id="fSave" onclick="saveItem()">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="description cal-info">
            <h2 class="section-title" style="margin-bottom:15px;"><i class="fas fa-wand-magic-sparkles" style="color:var(--ps-violet)" aria-hidden="true"></i> Features</h2>
            <ul class="features">
                <li>Events, to-do tasks, reminders and day notes, each colour-coded</li>
                <li>Month, week and agenda views, with drag-and-drop to reschedule</li>
                <li>Repeat daily, weekly, monthly or yearly, and tick off repeating tasks day by day</li>
                <li>Alerts on the page and as desktop notifications while psofts is open</li>
                <li>Saved to your psofts account, so your calendar follows you to any device and your team shares it</li>
                <li>Export everything as an .ics file for Google Calendar, Outlook or Apple Calendar</li>
            </ul>
        </div>
    </div>

    <div class="cal-toasts" id="calToasts" aria-live="assertive"></div>
    <style>
        .cal-sync-banner{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px;padding:12px 16px;border-radius:12px;background:#fef3c7;border:1px solid #fde68a;color:#92400e;font-size:.9rem}
        .cal-sync-banner[hidden]{display:none}
        .cal-sync-banner span{flex:1;min-width:200px}
        .cal-toast.cal-toast-error{border-left-color:#ef4444}.cal-toast.cal-toast-error i{color:#ef4444}
        .cal-toast.cal-toast-info{border-left-color:#10b981}.cal-toast.cal-toast-info i{color:#10b981}
    </style>

    <script>
        // Items live on the vendor's account (/api/admin/calendar), so they follow
        // the login across devices. STORAGE_KEY is only read once, to move items a
        // browser saved locally before the calendar synced, then cleared.
        // View prefs and "alert already shown" stay per-device in localStorage.
        const STORAGE_KEY = 'psofts_calendar_items';
        const API = '/api/admin/calendar';
        const PREFS_KEY = 'psofts_calendar_prefs';
        const NOTIFIED_KEY = 'psofts_calendar_notified';

        const TYPES = {
            event:    { label: 'Event',    icon: 'fa-calendar-day' },
            task:     { label: 'Task',     icon: 'fa-square-check' },
            reminder: { label: 'Reminder', icon: 'fa-bell' },
            note:     { label: 'Note',     icon: 'fa-note-sticky' }
        };
        const REPEAT_LABEL = { daily: 'Every day', weekly: 'Every week', monthly: 'Every month', yearly: 'Every year' };
        const WEEKDAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        function load(key, fallback) {
            try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch (e) { return fallback; }
        }
        function save(key, value) {
            try { localStorage.setItem(key, JSON.stringify(value)); } catch (e) { /* storage full or blocked */ }
        }

        let items = [];
        let loaded = false;
        let prefs = Object.assign({ view: 'month', hidden: [] }, load(PREFS_KEY, {}));
        let notified = load(NOTIFIED_KEY, {});
        let cursor = new Date();          // anchor date for the visible period
        let selected = ymd(new Date());   // day shown in the side panel
        let editingId = null;
        let formType = 'event';
        let modal = null;

        function persistPrefs() { save(PREFS_KEY, prefs); }

        // ---------- server sync ----------
        class AuthError extends Error {}
        async function api(path, options) {
            const token = localStorage.getItem('auth_token');
            if (!token) throw new AuthError('Please log in to use the calendar.');
            const res = await fetch(API + path, Object.assign({}, options, {
                headers: Object.assign({ Authorization: 'Bearer ' + token }, options && options.body ? { 'Content-Type': 'application/json' } : {})
            }));
            const data = await res.json().catch(() => ({}));
            if (res.status === 401 || res.status === 403) throw new AuthError('Your session has expired. Please log in again.');
            if (!res.ok || data.status === false) {
                throw new Error(typeof data.detail === 'string' ? data.detail : 'Could not save. Check your connection and try again.');
            }
            return data;
        }
        function replaceItem(updated) {
            const i = items.findIndex(x => x.id === updated.id);
            if (i >= 0) items[i] = updated; else items.push(updated);
        }
        function notify(message, isError) {
            const wrap = document.getElementById('calToasts');
            const el = document.createElement('div');
            el.className = 'cal-toast' + (isError ? ' cal-toast-error' : ' cal-toast-info');
            el.innerHTML = '<i class="fas ' + (isError ? 'fa-circle-exclamation' : 'fa-circle-check') + '"></i><div><b></b></div><button type="button" aria-label="Dismiss"><i class="fas fa-xmark"></i></button>';
            el.querySelector('b').textContent = message;
            el.querySelector('button').onclick = () => el.remove();
            wrap.appendChild(el);
            setTimeout(() => el.remove(), isError ? 8000 : 4000);
        }
        function showAuthProblem(message) {
            const banner = document.getElementById('calSyncBanner');
            banner.innerHTML = '<i class="fas fa-lock"></i><span></span><a class="ps-btn ps-btn-primary ps-btn-sm" href="<?= BASE_PATH ?>/signup?mode=login&next=%2Fcalendar">Log in</a>';
            banner.querySelector('span').textContent = message;
            banner.hidden = false;
        }
        function handleError(err) {
            if (err instanceof AuthError) showAuthProblem(err.message);
            else notify(err.message, true);
        }

        async function loadItems() {
            try {
                const data = await api('');
                items = data.results || [];
                loaded = true;
                document.getElementById('calSyncBanner').hidden = true;
                await importLocalItems();
            } catch (err) {
                handleError(err);
            }
            render();
            checkReminders();
        }

        // Items this browser saved before the calendar synced to the account:
        // move them over once (the server ignores ids it has already imported).
        async function importLocalItems() {
            const local = load(STORAGE_KEY, null);
            if (!Array.isArray(local) || !local.length) return;
            try {
                const res = await api('/import', { method: 'POST', body: JSON.stringify({ items: local }) });
                try { localStorage.removeItem(STORAGE_KEY); } catch (e) {}
                if (res.imported) {
                    items = (await api('')).results || [];
                    notify('Moved ' + res.imported + ' item' + (res.imported === 1 ? '' : 's') + ' from this browser into your account.');
                }
            } catch (err) {
                // Keep the local copy so nothing is lost; try again next visit.
                if (!(err instanceof AuthError)) notify('Could not move this browser\'s saved items to your account yet. They are kept and will be retried.', true);
            }
        }

        // ---------- date helpers (all dates are local "YYYY-MM-DD" strings) ----------
        function ymd(d) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }
        function parseYmd(s) {
            const [y, m, d] = s.split('-').map(Number);
            return new Date(y, m - 1, d);
        }
        function addDays(d, n) {
            const r = new Date(d); r.setDate(r.getDate() + n); return r;
        }
        function startOfWeek(d) {
            return addDays(d, -d.getDay());
        }
        function fmtTime(t) {
            if (!t) return '';
            const [h, m] = t.split(':').map(Number);
            return new Date(2000, 0, 1, h, m).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        }
        function fmtDate(s, opts) {
            return parseYmd(s).toLocaleDateString([], opts || { weekday: 'long', day: 'numeric', month: 'long' });
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        // ---------- recurrence ----------
        function occursOn(item, ds) {
            if (ds < item.date) return false;
            if (item.repeat === 'none' || !item.repeat) return ds === item.date;
            if (item.repeat === 'daily') return true;
            const a = parseYmd(item.date), b = parseYmd(ds);
            if (item.repeat === 'weekly') return a.getDay() === b.getDay();
            if (item.repeat === 'monthly') return a.getDate() === b.getDate();
            if (item.repeat === 'yearly') return a.getDate() === b.getDate() && a.getMonth() === b.getMonth();
            return false;
        }

        function isDone(item, ds) {
            if (item.type !== 'task') return false;
            return item.repeat && item.repeat !== 'none' ? (item.doneOn || []).includes(ds) : Boolean(item.done);
        }

        function matchesFilters(item) {
            if (prefs.hidden.includes(item.type)) return false;
            const q = document.getElementById('calSearch').value.trim().toLowerCase();
            return !q || (item.title + ' ' + (item.notes || '')).toLowerCase().includes(q);
        }

        function itemsOn(ds) {
            return items
                .filter(it => matchesFilters(it) && occursOn(it, ds))
                .sort(function (a, b) {
                    // notes and all-day first, then by time
                    const ta = a.time || '', tb = b.time || '';
                    return ta.localeCompare(tb) || a.title.localeCompare(b.title);
                });
        }

        // ---------- rendering ----------
        function pillHtml(it, ds, draggable) {
            const done = isDone(it, ds);
            const drag = draggable && (!it.repeat || it.repeat === 'none');
            return `<div class="cal-pill type-${it.type} ${done ? 'done' : ''}" ${drag ? 'draggable="true"' : ''} data-id="${it.id}" data-date="${ds}" title="${escapeHtml(it.title)}">`
                + (it.time ? `<span class="t">${escapeHtml(fmtTime(it.time))}</span>` : `<i class="fas ${TYPES[it.type].icon}" style="color:var(--c);font-size:.7em"></i>`)
                + `<span class="txt">${escapeHtml(it.title)}</span></div>`;
        }

        function itemRowHtml(it, ds, showDate) {
            const done = isDone(it, ds);
            const bits = [];
            if (showDate) bits.push(fmtDate(ds, { weekday: 'short', day: 'numeric', month: 'short' }));
            if (it.time) bits.push(fmtTime(it.time) + (it.end ? ' – ' + fmtTime(it.end) : ''));
            else if (it.type !== 'note') bits.push('All day');
            if (it.repeat && it.repeat !== 'none') bits.push('<i class="fas fa-repeat"></i> ' + REPEAT_LABEL[it.repeat]);
            if (it.remind !== '' && it.remind != null) bits.push('<i class="far fa-bell"></i>');
            const lead = it.type === 'task'
                ? `<button type="button" class="cal-check ${done ? 'on' : ''}" onclick="event.stopPropagation(); toggleDone('${it.id}', '${ds}')" aria-label="${done ? 'Mark not done' : 'Mark done'}">${done ? '<i class="fas fa-check"></i>' : ''}</button>`
                : `<div class="cal-item-icon"><i class="fas ${TYPES[it.type].icon}"></i></div>`;
            return `<div class="cal-item type-${it.type} ${done ? 'done' : ''}" onclick="openModal(null, '${it.id}')">
                ${lead}
                <div class="cal-item-main">
                    <div class="cal-item-title">${escapeHtml(it.title)}</div>
                    <div class="cal-item-meta"><span>${TYPES[it.type].label}</span>${bits.map(b => `<span>${b.startsWith('<') ? b : escapeHtml(b)}</span>`).join('')}</div>
                    ${it.notes && it.type === 'note' ? `<div class="cal-item-notes">${escapeHtml(it.notes)}</div>` : ''}
                </div>
            </div>`;
        }

        function renderMonth() {
            const first = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
            const start = startOfWeek(first);
            const today = ymd(new Date());
            let html = '<div class="cal-weekdays">' + WEEKDAYS.map(d => `<div>${d}</div>`).join('') + '</div><div class="cal-grid">';
            for (let i = 0; i < 42; i++) {
                const d = addDays(start, i);
                const ds = ymd(d);
                const list = itemsOn(ds);
                const cls = ['cal-cell'];
                if (d.getMonth() !== cursor.getMonth()) cls.push('other');
                if (ds === today) cls.push('today');
                if (ds === selected) cls.push('selected');
                html += `<div class="${cls.join(' ')}" data-date="${ds}" onclick="selectDay('${ds}')" ondblclick="openModal('${ds}')">
                    <div class="cal-cell-head"><span class="cal-daynum">${d.getDate()}</span>
                    <button type="button" class="cal-cell-add" onclick="event.stopPropagation(); openModal('${ds}')" aria-label="Add on ${ds}"><i class="fas fa-plus"></i></button></div>
                    ${list.slice(0, 3).map(it => pillHtml(it, ds, true)).join('')}
                    ${list.length > 3 ? `<div class="cal-more">+${list.length - 3} more</div>` : ''}
                    <div class="cal-dots">${list.slice(0, 5).map(it => `<span class="type-${it.type}"></span>`).join('')}</div>
                </div>`;
            }
            return html + '</div>';
        }

        function renderWeek() {
            const start = startOfWeek(cursor);
            const today = ymd(new Date());
            let html = '<div class="cal-week">';
            for (let i = 0; i < 7; i++) {
                const d = addDays(start, i);
                const ds = ymd(d);
                const list = itemsOn(ds);
                html += `<div class="cal-wcol ${ds === today ? 'today' : ''} ${ds === selected ? 'selected' : ''}" data-date="${ds}" onclick="selectDay('${ds}')" ondblclick="openModal('${ds}')">
                    <div class="cal-whead"><div class="wd">${WEEKDAYS[d.getDay()]}</div><div class="dn">${d.getDate()}</div></div>
                    <div>${list.map(it => pillHtml(it, ds, true)).join('')}</div>
                </div>`;
            }
            return html + '</div>';
        }

        function renderAgenda() {
            const start = parseYmd(ymd(cursor));
            const today = ymd(new Date());
            let html = '<div class="cal-agenda">';
            let any = false;
            for (let i = 0; i < 60; i++) {
                const ds = ymd(addDays(start, i));
                const list = itemsOn(ds);
                if (!list.length) continue;
                any = true;
                const d = parseYmd(ds);
                html += `<div class="cal-agenda-day">
                    <div class="cal-agenda-date ${ds === today ? 'today' : ''}"><div class="d">${d.getDate()}</div><div class="m">${d.toLocaleDateString([], { weekday: 'short', month: 'short' })}</div></div>
                    <div>${list.map(it => itemRowHtml(it, ds, false)).join('')}</div>
                </div>`;
            }
            if (!any) html += '<div class="cal-empty" style="margin-top:16px"><i class="far fa-calendar"></i>Nothing scheduled in the next 60 days</div>';
            return html + '</div>';
        }

        function renderPeriodLabel() {
            let label;
            if (prefs.view === 'month') {
                label = cursor.toLocaleDateString([], { month: 'long', year: 'numeric' });
            } else if (prefs.view === 'week') {
                const s = startOfWeek(cursor), e = addDays(s, 6);
                label = s.toLocaleDateString([], { day: 'numeric', month: 'short' }) + ' – ' + e.toLocaleDateString([], { day: 'numeric', month: 'short', year: 'numeric' });
            } else {
                label = 'From ' + cursor.toLocaleDateString([], { day: 'numeric', month: 'short', year: 'numeric' });
            }
            document.getElementById('calPeriod').textContent = label;
            document.querySelectorAll('.cal-seg button').forEach(b => b.classList.toggle('active', b.dataset.view === prefs.view));
        }

        function renderFilters() {
            document.getElementById('calFilters').innerHTML = Object.keys(TYPES).map(function (t) {
                const off = prefs.hidden.includes(t);
                return `<span class="cal-chip type-${t} ${off ? 'off' : ''}" role="switch" aria-checked="${!off}" tabindex="0" onclick="toggleType('${t}')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleType('${t}')}"><span class="dot"></span>${TYPES[t].label}s</span>`;
            }).join('') + '<button type="button" class="cal-export" onclick="exportIcs()"><i class="fas fa-file-export"></i> Export .ics</button>';
        }

        function renderSide() {
            const today = ymd(new Date());
            const list = itemsOn(selected);
            const rel = selected === today ? 'Today' : selected === ymd(addDays(new Date(), 1)) ? 'Tomorrow' : selected === ymd(addDays(new Date(), -1)) ? 'Yesterday' : '';
            document.getElementById('sideDate').textContent = fmtDate(selected);
            document.getElementById('sideSub').textContent = (rel ? rel + ' · ' : '') + (list.length ? list.length + (list.length === 1 ? ' item' : ' items') : 'Nothing planned');
            document.getElementById('sideQuick').innerHTML = Object.keys(TYPES).map(t =>
                `<button type="button" class="type-${t}" onclick="openModal('${selected}', null, '${t}')"><i class="fas ${TYPES[t].icon}"></i>${TYPES[t].label}</button>`).join('');
            document.getElementById('sideList').innerHTML = list.length
                ? list.map(it => itemRowHtml(it, selected, false)).join('')
                : '<div class="cal-empty"><i class="far fa-calendar-plus"></i>Double-click a day or use the buttons above to add something</div>';

            // Next 5 occurrences after now across the next 30 days
            const now = new Date();
            const upcoming = [];
            for (let i = 0; i < 30 && upcoming.length < 5; i++) {
                const ds = ymd(addDays(now, i));
                itemsOn(ds).forEach(function (it) {
                    if (upcoming.length >= 5 || it.type === 'note' || isDone(it, ds)) return;
                    if (ds === today && it.time && occurrenceTime(it, ds) < now) return;
                    upcoming.push([it, ds]);
                });
            }
            document.getElementById('sideUpcoming').innerHTML = upcoming.length
                ? upcoming.map(([it, ds]) => itemRowHtml(it, ds, true)).join('')
                : '<div class="cal-empty" style="padding:14px">All clear for the next 30 days</div>';

            renderNotifyPrompt();
        }

        function render() {
            renderPeriodLabel();
            const main = document.getElementById('calMain');
            main.innerHTML = prefs.view === 'week' ? renderWeek() : prefs.view === 'agenda' ? renderAgenda() : renderMonth();
            renderSide();
        }

        // ---------- navigation ----------
        function setView(v) {
            prefs.view = v; persistPrefs(); render();
        }
        function shiftPeriod(dir) {
            if (prefs.view === 'month') cursor = new Date(cursor.getFullYear(), cursor.getMonth() + dir, 1);
            else if (prefs.view === 'week') cursor = addDays(cursor, 7 * dir);
            else cursor = addDays(cursor, 30 * dir);
            render();
        }
        function goToday() {
            cursor = new Date(); selected = ymd(cursor); render();
        }
        function selectDay(ds) {
            selected = ds;
            const d = parseYmd(ds);
            if (prefs.view === 'month' && d.getMonth() !== cursor.getMonth()) cursor = new Date(d.getFullYear(), d.getMonth(), 1);
            render();
        }
        function toggleType(t) {
            prefs.hidden = prefs.hidden.includes(t) ? prefs.hidden.filter(x => x !== t) : prefs.hidden.concat(t);
            persistPrefs(); renderFilters(); render();
        }

        // ---------- modal ----------
        function getModal() {
            if (!modal) {
                const el = document.getElementById('calModal');
                modal = new bootstrap.Modal(el);
                el.addEventListener('shown.bs.modal', () => document.getElementById('fTitle').focus());
                el.addEventListener('hidden.bs.modal', () => { editingId = null; });
            }
            return modal;
        }

        function renderTypePicker() {
            document.getElementById('calTypes').innerHTML = Object.keys(TYPES).map(t =>
                `<button type="button" role="radio" aria-checked="${t === formType}" class="type-${t} ${t === formType ? 'active' : ''}" onclick="setFormType('${t}')"><i class="fas ${TYPES[t].icon}"></i>${TYPES[t].label}</button>`).join('');
        }

        function setFormType(t) {
            formType = t;
            renderTypePicker();
            const isNote = t === 'note';
            const allDay = document.getElementById('fAllDay').checked;
            document.getElementById('fAllDayWrap').style.display = isNote ? 'none' : '';
            document.getElementById('fTimeWrap').style.display = isNote || allDay ? 'none' : '';
            document.getElementById('fEndWrap').style.display = t === 'event' && !allDay ? '' : 'none';
            document.getElementById('fNotesLabel').textContent = isNote ? 'Note' : 'Notes';
            document.getElementById('fNotes').placeholder = isNote ? 'Write your note for this day...' : 'Details, links, agenda...';
            document.getElementById('fTitle').placeholder = { event: "What's happening?", task: 'What needs doing?', reminder: 'Remind me to...', note: 'Note title' }[t];
            const remind = document.getElementById('fRemind');
            remind.disabled = isNote;
            if (isNote) remind.value = '';
            else if (t === 'reminder' && remind.value === '' && !editingId) remind.value = '0';
            updateHint();
        }

        function updateHint() {
            const hint = document.getElementById('fHint');
            const remind = document.getElementById('fRemind').value;
            if (remind !== '' && (document.getElementById('fAllDay').checked || !document.getElementById('fTime').value)) {
                hint.textContent = 'All-day alerts go off at 9:00 AM. Alerts only fire while a psofts tab is open.';
            } else if (remind !== '') {
                hint.textContent = 'Alerts only fire while a psofts tab is open.';
            } else {
                hint.textContent = '';
            }
        }

        function openModal(ds, id, type) {
            const it = id ? items.find(x => x.id === id) : null;
            editingId = it ? it.id : null;
            document.getElementById('calModalTitle').textContent = it ? 'Edit ' + TYPES[it.type].label.toLowerCase() : 'New item';
            document.getElementById('fDelete').style.display = it ? '' : 'none';
            document.getElementById('fTitle').value = it ? it.title : '';
            document.getElementById('fDate').value = it ? it.date : (ds || selected);
            document.getElementById('fTime').value = it ? (it.time || '') : '';
            document.getElementById('fEnd').value = it ? (it.end || '') : '';
            document.getElementById('fAllDay').checked = it ? !it.time : false;
            document.getElementById('fRepeat').value = it ? (it.repeat || 'none') : 'none';
            document.getElementById('fRemind').value = it && it.remind != null ? String(it.remind) : '';
            document.getElementById('fNotes').value = it ? (it.notes || '') : '';
            setFormType(it ? it.type : (type || 'event'));
            getModal().show();
        }

        let savingItem = false;
        async function saveItem() {
            if (savingItem) return;
            const title = document.getElementById('fTitle').value.trim();
            const date = document.getElementById('fDate').value;
            if (!title || !date) {
                const el = document.getElementById(!title ? 'fTitle' : 'fDate');
                el.focus(); el.style.borderColor = '#ef4444';
                setTimeout(() => { el.style.borderColor = ''; }, 1500);
                return;
            }
            const allDay = formType === 'note' || document.getElementById('fAllDay').checked;
            const data = {
                type: formType,
                title: title,
                date: date,
                time: allDay ? '' : document.getElementById('fTime').value,
                end: formType === 'event' && !allDay ? document.getElementById('fEnd').value : '',
                repeat: document.getElementById('fRepeat').value,
                remind: formType === 'note' ? '' : document.getElementById('fRemind').value,
                notes: document.getElementById('fNotes').value.trim()
            };
            const saveBtn = document.getElementById('fSave');
            savingItem = true;
            saveBtn.disabled = true;
            try {
                if (editingId) {
                    const it = items.find(x => x.id === editingId);
                    // Timing changed: let the alert fire again for the new time
                    if (it && (it.date !== data.date || it.time !== data.time || String(it.remind) !== data.remind || it.repeat !== data.repeat)) clearNotified(it.id);
                    replaceItem((await api('/' + encodeURIComponent(editingId), { method: 'PUT', body: JSON.stringify(data) })).results);
                } else {
                    replaceItem((await api('', { method: 'POST', body: JSON.stringify(data) })).results);
                }
            } catch (err) {
                handleError(err);
                return;
            } finally {
                savingItem = false;
                saveBtn.disabled = false;
            }
            selected = date;
            getModal().hide();
            render();
            if (data.remind !== '') maybeAskNotifications();
        }

        async function deleteItem() {
            const it = items.find(x => x.id === editingId);
            if (!it) return;
            const msg = it.repeat && it.repeat !== 'none' ? 'Delete every occurrence of "' + it.title + '"?' : 'Delete "' + it.title + '"?';
            if (!confirm(msg)) return;
            try {
                await api('/' + encodeURIComponent(it.id), { method: 'DELETE' });
            } catch (err) {
                handleError(err);
                return;
            }
            items = items.filter(x => x.id !== it.id);
            clearNotified(it.id);
            getModal().hide();
            render();
        }

        // Ticks show instantly and are rolled back if the save fails.
        async function toggleDone(id, ds) {
            const it = items.find(x => x.id === id);
            if (!it) return;
            const before = { done: it.done, doneOn: (it.doneOn || []).slice() };
            const nowDone = !isDone(it, ds);
            if (it.repeat && it.repeat !== 'none') {
                it.doneOn = nowDone ? (it.doneOn || []).concat(ds) : (it.doneOn || []).filter(x => x !== ds);
            } else {
                it.done = nowDone;
            }
            render();
            try {
                replaceItem((await api('/' + encodeURIComponent(id) + '/done', { method: 'POST', body: JSON.stringify({ done: nowDone, date: ds }) })).results);
            } catch (err) {
                Object.assign(it, before);
                handleError(err);
            }
            render();
        }

        ['fAllDay', 'fTime', 'fRemind'].forEach(id => document.getElementById(id).addEventListener('change', function () { setFormType(formType); }));
        document.getElementById('fTitle').addEventListener('keydown', e => { if (e.key === 'Enter') saveItem(); });

        // ---------- drag to reschedule (single, non-repeating items) ----------
        let dragId = null;
        const main = document.getElementById('calMain');
        main.addEventListener('dragstart', function (e) {
            const pill = e.target.closest('.cal-pill[draggable="true"]');
            if (!pill) return;
            dragId = pill.dataset.id;
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', dragId);
        });
        main.addEventListener('dragover', function (e) {
            const target = e.target.closest('[data-date].cal-cell, [data-date].cal-wcol');
            if (!dragId || !target) return;
            e.preventDefault();
            main.querySelectorAll('.drag-over').forEach(el => el !== target && el.classList.remove('drag-over'));
            target.classList.add('drag-over');
        });
        main.addEventListener('dragleave', function (e) {
            const target = e.target.closest('.drag-over');
            if (target && !target.contains(e.relatedTarget)) target.classList.remove('drag-over');
        });
        main.addEventListener('drop', function (e) {
            const target = e.target.closest('[data-date].cal-cell, [data-date].cal-wcol');
            if (!dragId || !target) return;
            e.preventDefault();
            const it = items.find(x => x.id === dragId);
            dragId = null;
            if (it && it.date !== target.dataset.date) {
                const oldDate = it.date;
                it.date = target.dataset.date;
                clearNotified(it.id);
                selected = it.date;
                render();
                api('/' + encodeURIComponent(it.id) + '/move', { method: 'POST', body: JSON.stringify({ date: it.date }) })
                    .then(res => { replaceItem(res.results); render(); })
                    .catch(err => { it.date = oldDate; selected = oldDate; render(); handleError(err); });
                return;
            }
            render();
        });
        main.addEventListener('dragend', function () {
            dragId = null;
            main.querySelectorAll('.drag-over').forEach(el => el.classList.remove('drag-over'));
        });
        // Clicking a pill opens it instead of just selecting the day
        main.addEventListener('click', function (e) {
            const pill = e.target.closest('.cal-pill');
            if (!pill) return;
            e.stopPropagation();
            selected = pill.dataset.date;
            openModal(null, pill.dataset.id);
        }, true);

        // ---------- alerts ----------
        function occurrenceTime(it, ds) {
            const [h, m] = (it.time || '09:00').split(':').map(Number);
            const d = parseYmd(ds); d.setHours(h, m, 0, 0);
            return d;
        }

        function clearNotified(id) {
            Object.keys(notified).forEach(k => { if (k.startsWith(id + '@')) delete notified[k]; });
            save(NOTIFIED_KEY, notified);
        }

        function checkReminders() {
            const now = new Date();
            // Occurrences from yesterday to 2 days out cover every alert offset (max 1 day before)
            for (let i = -1; i <= 2; i++) {
                const ds = ymd(addDays(now, i));
                items.forEach(function (it) {
                    if (it.remind === '' || it.remind == null || it.type === 'note' || !occursOn(it, ds) || isDone(it, ds)) return;
                    const at = occurrenceTime(it, ds);
                    const fireAt = new Date(at.getTime() - Number(it.remind) * 60000);
                    const key = it.id + '@' + ds;
                    // Only fire within an hour of the alert time, so reopening the page later doesn't replay old alerts
                    if (now >= fireAt && now - fireAt < 3600000 && !notified[key]) {
                        notified[key] = Date.now();
                        fireAlert(it, ds, at);
                    }
                });
            }
            // Keep the "already notified" map small
            const cutoff = Date.now() - 3 * 86400000;
            Object.keys(notified).forEach(k => { if (notified[k] < cutoff) delete notified[k]; });
            save(NOTIFIED_KEY, notified);
        }

        function fireAlert(it, ds, at) {
            const when = it.time
                ? (ds === ymd(new Date()) ? 'Today' : fmtDate(ds, { weekday: 'short', day: 'numeric', month: 'short' })) + ' at ' + fmtTime(it.time)
                : fmtDate(ds, { weekday: 'short', day: 'numeric', month: 'short' });
            showToast(it.title, TYPES[it.type].label + ' · ' + when);
            if ('Notification' in window && Notification.permission === 'granted') {
                try { new Notification(it.title, { body: TYPES[it.type].label + ' · ' + when, tag: it.id + '@' + ds }); } catch (e) { /* some mobile browsers only allow service-worker notifications */ }
            }
        }

        function showToast(title, sub) {
            const wrap = document.getElementById('calToasts');
            const el = document.createElement('div');
            el.className = 'cal-toast';
            el.innerHTML = '<i class="fas fa-bell"></i><div><b></b><span></span></div><button type="button" aria-label="Dismiss"><i class="fas fa-xmark"></i></button>';
            el.querySelector('b').textContent = title;
            el.querySelector('span').textContent = sub;
            el.querySelector('button').onclick = () => el.remove();
            wrap.appendChild(el);
            setTimeout(() => el.remove(), 30000);
        }

        function renderNotifyPrompt() {
            const box = document.getElementById('sideNotify');
            const hasAlerts = items.some(it => it.remind !== '' && it.remind != null);
            if (!('Notification' in window) || Notification.permission !== 'default' || !hasAlerts) { box.innerHTML = ''; return; }
            box.innerHTML = '<div class="cal-notify"><i class="fas fa-bell"></i><div>Get desktop notifications for your alerts, even when this tab is in the background.<br><button type="button" onclick="maybeAskNotifications()">Turn on notifications</button></div></div>';
        }

        function maybeAskNotifications() {
            if (!('Notification' in window) || Notification.permission !== 'default') return;
            Notification.requestPermission().then(renderNotifyPrompt).catch(() => {});
        }

        // ---------- .ics export ----------
        function icsText(s) {
            return String(s || '').replace(/\\/g, '\\\\').replace(/;/g, '\\;').replace(/,/g, '\\,').replace(/\r?\n/g, '\\n');
        }
        function exportIcs() {
            const pad = n => String(n).padStart(2, '0');
            const now = new Date();
            const stamp = now.getUTCFullYear() + pad(now.getUTCMonth() + 1) + pad(now.getUTCDate()) + 'T' + pad(now.getUTCHours()) + pad(now.getUTCMinutes()) + pad(now.getUTCSeconds()) + 'Z';
            const lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//psofts//Calendar Planner//EN', 'CALSCALE:GREGORIAN'];
            items.forEach(function (it) {
                const d = it.date.replace(/-/g, '');
                lines.push('BEGIN:VEVENT', 'UID:' + it.id + '@psofts', 'DTSTAMP:' + stamp);
                if (it.time) {
                    lines.push('DTSTART:' + d + 'T' + it.time.replace(':', '') + '00');
                    if (it.end && it.end > it.time) lines.push('DTEND:' + d + 'T' + it.end.replace(':', '') + '00');
                } else {
                    lines.push('DTSTART;VALUE=DATE:' + d, 'DTEND;VALUE=DATE:' + ymd(addDays(parseYmd(it.date), 1)).replace(/-/g, ''));
                }
                lines.push('SUMMARY:' + icsText((it.type === 'event' ? '' : '[' + TYPES[it.type].label + '] ') + it.title));
                if (it.notes) lines.push('DESCRIPTION:' + icsText(it.notes));
                if (it.repeat && it.repeat !== 'none') lines.push('RRULE:FREQ=' + it.repeat.toUpperCase());
                if (it.type === 'task' && (!it.repeat || it.repeat === 'none') && it.done) lines.push('STATUS:CANCELLED');
                if (it.remind !== '' && it.remind != null) {
                    lines.push('BEGIN:VALARM', 'ACTION:DISPLAY', 'DESCRIPTION:' + icsText(it.title), 'TRIGGER:-PT' + Number(it.remind) + 'M', 'END:VALARM');
                }
                lines.push('END:VEVENT');
            });
            lines.push('END:VCALENDAR');
            const blob = new Blob([lines.join('\r\n')], { type: 'text/calendar' });
            const link = document.createElement('a');
            link.download = 'psofts-calendar.ics';
            link.href = URL.createObjectURL(blob);
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        }

        // ---------- keyboard ----------
        document.addEventListener('keydown', function (e) {
            const tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable) return;
            if (document.querySelector('.modal.show') || e.ctrlKey || e.metaKey || e.altKey) return;
            if (e.key === 'ArrowLeft') shiftPeriod(-1);
            else if (e.key === 'ArrowRight') shiftPeriod(1);
            else if (e.key === 't' || e.key === 'T') goToday();
            else if (e.key === 'n' || e.key === 'N') { e.preventDefault(); openModal(selected); }
            else if (e.key === 'm') setView('month');
            else if (e.key === 'w') setView('week');
            else if (e.key === 'a') setView('agenda');
        });

        document.getElementById('calSearch').addEventListener('input', render);

        // ---------- init ----------
        if (!['month', 'week', 'agenda'].includes(prefs.view)) prefs.view = 'month';
        renderFilters();
        render();
        loadItems();
        setInterval(function () {
            checkReminders();
            // Roll the "today" highlight over at midnight
            if (document.querySelector('.cal-cell.today, .cal-wcol.today') && !document.querySelector(`[data-date="${ymd(new Date())}"].today`)) render();
        }, 30000);
    </script>
<?php $this->stop(); ?>

