<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'notepad'; ?>


<?php $this->start('title'); ?>NotePad Plus<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        /* Sections run across the top as tabs; below them, pages | editor.
           On a phone that becomes two screens (the lists, then the editor). */
        .np-app *,.np-app *::before,.np-app *::after,.np-dialog *{box-sizing:border-box}
        .np-app{display:grid;grid-template-columns:310px minmax(0,1fr);grid-template-rows:auto minmax(0,1fr);height:clamp(560px,78vh,860px);background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow);overflow:hidden;font-family:var(--ps-font);color:var(--ps-text)}
        .np-app button{font-family:inherit}
        .np-app :focus-visible,.np-dialog :focus-visible{outline:2px solid var(--ps-primary);outline-offset:2px}
        .np-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
        .np-icon-btn{width:32px;height:32px;border:none;border-radius:8px;background:transparent;color:var(--ps-muted);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
        .np-icon-btn:hover{background:var(--ps-tint);color:var(--ps-primary)}
        .np-icon-btn.np-danger:hover{background:#fee2e2;color:#dc2626}

        /* ---- sections bar ---- */
        .np-rail{grid-column:1 / -1;display:flex;align-items:center;min-width:0;background:var(--ps-soft);border-bottom:1px solid var(--ps-line)}
        .np-pane-head{display:flex;align-items:center;gap:8px;padding:16px 16px 10px;flex-shrink:0}
        .np-pane-head h2{font-family:var(--ps-display);font-size:1.05rem;font-weight:700;color:var(--ps-ink);margin:0;flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .np-rail .np-pane-head{padding:0 6px 0 16px}
        .np-rail-list{flex:1;min-width:0;display:flex;align-items:center;gap:6px;overflow-x:auto;overflow-y:hidden;padding:10px 12px 10px 6px;scrollbar-width:thin}
        .np-rail-item{flex-shrink:0;display:flex;align-items:center;background:#fff;border:1px solid var(--ps-line);border-radius:999px}
        .np-rail-item:hover{border-color:#cbd5e1}
        .np-rail-item.active{border-color:var(--ps-primary);box-shadow:var(--ps-shadow-sm)}
        .np-rail-main{display:flex;align-items:center;gap:8px;padding:7px 12px;border:none;background:none;text-align:left;cursor:pointer;color:var(--ps-text);font-size:.9rem;font-weight:500;border-radius:999px}
        .np-rail-item.active .np-rail-main{color:var(--ps-ink);font-weight:500}
        .np-rail-main i{color:var(--ps-muted);font-size:.8rem}
        .np-rail-name{max-width:170px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .np-count{font-size:.74rem;color:var(--ps-muted);font-variant-numeric:tabular-nums}
        .np-rail-edit{width:26px;height:26px;margin:0 4px 0 -6px;border-radius:50%}
        .np-add-chip{display:inline-flex;flex-shrink:0;align-items:center;gap:6px;padding:7px 12px;border-radius:999px;border:1px dashed #cbd5e1;background:none;color:var(--ps-muted);font-weight:500;font-size:.84rem;cursor:pointer;white-space:nowrap}
        .np-add-chip:hover{color:var(--ps-primary);border-color:var(--ps-primary);background:var(--ps-tint)}

        /* ---- page list ---- */
        .np-list{display:flex;flex-direction:column;min-width:0;min-height:0;border-right:1px solid var(--ps-line)}
        .np-new-btn{flex-shrink:0}
        .np-search{position:relative;margin:0 16px 10px;flex-shrink:0}
        .np-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.8rem}
        .np-search input{width:100%;padding:9px 12px 9px 32px;border:1px solid var(--ps-line);border-radius:10px;font-size:.88rem;color:var(--ps-ink);background:var(--ps-soft)}
        .np-search input:focus{outline:none;border-color:var(--ps-primary);background:#fff;box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .np-page-list{flex:1;min-height:0;overflow-y:auto;padding:0 10px 10px}
        .np-page-item{display:block;width:100%;text-align:left;padding:11px 12px;border-radius:12px;cursor:pointer;margin-bottom:4px;border:1px solid transparent;background:none;transition:background .15s,border-color .15s}
        .np-page-item:hover{background:var(--ps-soft)}
        .np-page-item.active{background:var(--ps-tint);border-color:#ddd6fe}
        .np-page-item .np-title{font-weight:500;font-size:.92rem;color:var(--ps-ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .np-page-item .np-snippet{font-size:.8rem;color:var(--ps-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px;min-height:1.2em}
        .np-page-item .np-when{display:flex;align-items:center;gap:6px;font-size:.72rem;color:#94a3b8;margin-top:5px}
        .np-page-item .np-when .np-dot{width:7px;height:7px}
        .np-empty{color:var(--ps-muted);font-size:.88rem;text-align:center;padding:36px 12px}
        .np-empty i{display:block;font-size:1.7rem;color:#c4b5fd;margin-bottom:10px}

        /* ---- editor ---- */
        .np-editor{display:flex;flex-direction:column;min-width:0;min-height:0}
        .np-editor-bar{display:flex;align-items:center;gap:8px;padding:10px 14px;border-bottom:1px solid var(--ps-line);flex-shrink:0}
        .np-back{display:none}
        .np-move{display:inline-flex;align-items:center;gap:8px;min-width:0;border:1px solid var(--ps-line);border-radius:999px;padding:5px 6px 5px 12px;font-size:.82rem;color:var(--ps-muted)}
        .np-move select{border:none;background:none;font-size:.82rem;font-weight:500;color:var(--ps-ink);cursor:pointer;max-width:150px;padding-right:2px}
        .np-move select:focus{outline:none}
        .np-spacer{flex:1}
        .np-status{display:inline-flex;align-items:center;gap:6px;font-size:.8rem;color:var(--ps-muted);border:none;background:none;padding:6px 8px;border-radius:8px;white-space:nowrap;cursor:default}
        .np-status i{color:#10b981}
        .np-status.is-saving i{color:var(--ps-muted)}
        .np-status.is-failed{color:#b91c1c;background:#fee2e2;cursor:pointer;font-weight:500}
        .np-status.is-failed i{color:#dc2626}
        .np-toolbar{display:flex;align-items:center;gap:2px;flex-wrap:wrap;padding:8px 14px;border-bottom:1px solid var(--ps-line);flex-shrink:0}
        .np-toolbar button{min-width:34px;height:34px;padding:0 8px;border:none;border-radius:8px;background:transparent;color:var(--ps-text);cursor:pointer;font-size:.88rem;display:inline-flex;align-items:center;justify-content:center}
        .np-toolbar button:hover{background:var(--ps-tint);color:var(--ps-primary)}
        .np-toolbar .np-sep{width:1px;height:20px;background:var(--ps-line);margin:0 6px}
        .np-toolbar select{height:34px;border:1px solid var(--ps-line);border-radius:8px;padding:0 8px;font-size:.84rem;color:var(--ps-text);background:#fff;cursor:pointer;margin-right:4px}
        .np-scroll{flex:1;min-height:0;overflow-y:auto}
        .np-page{display:flex;flex-direction:column;min-height:100%;padding:30px 44px 24px;max-width:820px;width:100%;margin:0 auto}
        .np-title-input{border:none;font-family:var(--ps-display);font-size:2rem;font-weight:700;letter-spacing:-.02em;padding:4px 0;margin-bottom:10px;width:100%;color:var(--ps-ink);background:none}
        .np-title-input:focus{outline:none}
        .np-title-input::placeholder{color:#cbd5e1}
        #npContent{flex:1;min-height:240px;width:100%;outline:none;font-size:16px;line-height:1.75;color:var(--ps-text);overflow-wrap:anywhere}
        #npContent:empty::before{content:attr(data-placeholder);color:#94a3b8;pointer-events:none}
        #npContent h2{font-family:var(--ps-display);font-size:1.45rem;font-weight:700;color:var(--ps-ink);margin:18px 0 6px}
        #npContent h3{font-family:var(--ps-display);font-size:1.15rem;font-weight:700;color:var(--ps-ink);margin:14px 0 4px}
        #npContent ul,#npContent ol{padding-left:24px;margin:6px 0}
        #npContent li{margin-bottom:4px}
        #npContent img{max-width:100%;height:auto}
        #npContent mark,#npContent [style*="background-color"]{border-radius:3px;padding:0 2px}
        .np-meta{display:flex;justify-content:space-between;align-items:center;gap:12px;color:var(--ps-muted);font-size:.78rem;padding:8px 16px;border-top:1px solid var(--ps-line);background:var(--ps-soft);flex-shrink:0}
        .np-blank{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:30px;text-align:center;color:var(--ps-muted)}
        .np-blank-icon{width:72px;height:72px;border-radius:22px;background:var(--ps-tint);color:var(--ps-violet);display:flex;align-items:center;justify-content:center;font-size:1.7rem;margin-bottom:6px}
        .np-blank h3{font-family:var(--ps-display);font-size:1.2rem;font-weight:700;color:var(--ps-ink);margin:0}
        .np-blank p{margin:0 0 8px;max-width:300px;font-size:.92rem}
        .np-editor[data-empty="true"] .np-has-page{display:none}
        .np-editor[data-empty="false"] .np-blank{display:none}

        /* ---- notice above the app, dialogs ---- */
        .np-sync{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;padding:10px 14px;border:1px solid var(--ps-line);border-radius:12px;background:var(--ps-tint);color:var(--ps-text);font-size:.88rem}
        .np-sync[hidden]{display:none}
        .np-sync span{flex:1;min-width:200px}
        .np-dialog{border:none;border-radius:20px;padding:0;width:min(420px,calc(100vw - 32px));box-shadow:var(--ps-shadow-lg);font-family:var(--ps-font);color:var(--ps-text)}
        .np-dialog::backdrop{background:rgb(11 16 38 / .45)}
        .np-dialog form{padding:24px}
        .np-dialog h3{font-family:var(--ps-display);font-size:1.2rem;font-weight:700;color:var(--ps-ink);margin:0 0 6px}
        .np-dialog p{margin:0 0 16px;font-size:.92rem}
        .np-dialog label{display:block;font-size:.8rem;font-weight:500;color:var(--ps-muted);margin:14px 0 6px}
        .np-dialog input[type=text]{width:100%;padding:10px 12px;border:1px solid var(--ps-line);border-radius:10px;font-size:.95rem;color:var(--ps-ink)}
        .np-dialog input[type=text]:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .np-swatches{display:flex;gap:10px;flex-wrap:wrap}
        .np-swatches input{position:absolute;opacity:0;pointer-events:none}
        .np-swatches span{display:block;width:28px;height:28px;border-radius:50%;cursor:pointer;border:3px solid #fff;box-shadow:0 0 0 1px var(--ps-line)}
        .np-swatches input:checked + span{box-shadow:0 0 0 2px var(--ps-ink)}
        .np-swatches input:focus-visible + span{box-shadow:0 0 0 2px var(--ps-primary)}
        .np-dialog-error{color:#dc2626;font-size:.85rem;margin-top:10px}
        .np-dialog-actions{display:flex;align-items:center;gap:10px;margin-top:22px}
        .np-dialog-actions .np-spacer{flex:1}
        .np-link-danger{border:none;background:none;color:#dc2626;font-weight:500;font-size:.88rem;cursor:pointer;padding:6px 4px}
        .np-btn-danger{background:#dc2626 !important;border-color:#dc2626 !important}

        .np-info{margin-top:28px}

        @media (max-width: 1100px){
            .np-app{grid-template-columns:270px minmax(0,1fr)}
            .np-page{padding:24px 26px 20px}
        }
        @media (max-width: 860px){
            .np-app{grid-template-columns:minmax(0,1fr);height:clamp(520px,82vh,760px)}
            .np-rail .np-pane-head{display:none}
            .np-rail-list{padding-left:12px;scrollbar-width:none}
            .np-list{border-right:none}
            .np-app[data-screen="editor"] .np-rail,.np-app[data-screen="editor"] .np-list{display:none}
            .np-app[data-screen="editor"]{grid-template-rows:minmax(0,1fr)}
            .np-app[data-screen="list"] .np-editor{display:none}
            .np-back{display:inline-flex}
            .np-page{padding:20px 18px}
            .np-title-input{font-size:1.5rem}
            .np-status .np-status-text{display:none}
            .np-status.is-failed .np-status-text{display:inline}
        }
    </style>

    <?php $ui['tool_header']('notepad'); ?>

    <div class="container mb-5">

        <div class="np-sync" id="npSync" role="status" hidden></div>

        <div class="np-app" id="npApp" data-screen="list">
            <div class="np-rail" role="navigation" aria-label="Notebook sections">
                <div class="np-pane-head"><h2>Notebook</h2></div>
                <div class="np-rail-list" id="npRail"></div>
            </div>

            <section class="np-list" aria-label="Pages">
                <div class="np-pane-head">
                    <h2 id="npListTitle">All notes</h2>
                    <button type="button" class="ps-btn ps-btn-primary ps-btn-sm np-new-btn" data-action="new-page"><i class="fas fa-plus" aria-hidden="true"></i> New page</button>
                </div>
                <div class="np-search">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="pageSearch" placeholder="Search pages" aria-label="Search pages">
                </div>
                <div class="np-page-list" id="pageList"></div>
            </section>

            <section class="np-editor" id="npEditor" data-empty="true" aria-label="Editor">
                <div class="np-editor-bar np-has-page">
                    <button type="button" class="np-icon-btn np-back" data-action="back" title="Back to pages" aria-label="Back to pages"><i class="fas fa-arrow-left"></i></button>
                    <label class="np-move" title="Move this page to another section">
                        <span class="np-dot" id="npMoveDot"></span>
                        <select id="npMove" aria-label="Section this page is in"></select>
                    </label>
                    <div class="np-spacer"></div>
                    <button type="button" class="np-status" id="npStatus" aria-live="polite"></button>
                    <button type="button" class="np-icon-btn" data-action="download" title="Download page as .html" aria-label="Download page"><i class="fas fa-download"></i></button>
                    <button type="button" class="np-icon-btn np-danger" data-action="delete-page" title="Delete page" aria-label="Delete page"><i class="far fa-trash-can"></i></button>
                </div>

                <div class="np-toolbar np-has-page" role="toolbar" aria-label="Formatting">
                    <select id="npBlock" title="Text style" aria-label="Text style">
                        <option value="p">Text</option>
                        <option value="h2">Heading</option>
                        <option value="h3">Subheading</option>
                    </select>
                    <button type="button" data-cmd="bold" title="Bold (Ctrl+B)" aria-label="Bold"><i class="fas fa-bold"></i></button>
                    <button type="button" data-cmd="italic" title="Italic (Ctrl+I)" aria-label="Italic"><i class="fas fa-italic"></i></button>
                    <button type="button" data-cmd="underline" title="Underline (Ctrl+U)" aria-label="Underline"><i class="fas fa-underline"></i></button>
                    <button type="button" data-cmd="strikeThrough" title="Strikethrough" aria-label="Strikethrough"><i class="fas fa-strikethrough"></i></button>
                    <button type="button" data-cmd="highlight" title="Highlight" aria-label="Highlight"><i class="fas fa-highlighter"></i></button>
                    <div class="np-sep"></div>
                    <button type="button" data-cmd="insertUnorderedList" title="Bullet list" aria-label="Bullet list"><i class="fas fa-list-ul"></i></button>
                    <button type="button" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list"><i class="fas fa-list-ol"></i></button>
                    <button type="button" data-cmd="checklist" title="Checklist item" aria-label="Checklist item"><i class="far fa-square-check"></i></button>
                    <div class="np-sep"></div>
                    <button type="button" data-cmd="removeFormat" title="Clear formatting" aria-label="Clear formatting"><i class="fas fa-eraser"></i></button>
                </div>

                <div class="np-scroll np-has-page">
                    <div class="np-page">
                        <input type="text" id="npTitle" class="np-title-input" placeholder="Untitled page" aria-label="Page title" maxlength="200">
                        <div id="npContent" contenteditable="true" role="textbox" aria-multiline="true" data-placeholder="Start typing your note..." aria-label="Page content"></div>
                    </div>
                </div>

                <div class="np-meta np-has-page">
                    <span id="npWordCount">0 words</span>
                    <span id="npEdited"></span>
                </div>

                <div class="np-blank">
                    <div class="np-blank-icon"><i class="far fa-note-sticky" aria-hidden="true"></i></div>
                    <h3 id="npBlankTitle">No page open</h3>
                    <p id="npBlankText">Pick a page from the list, or start a new one.</p>
                    <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" data-action="new-page"><i class="fas fa-plus" aria-hidden="true"></i> New page</button>
                </div>
            </section>
        </div>

        <div class="description np-info">
            <h2 class="section-title" style="margin-bottom:15px;"><i class="fas fa-wand-magic-sparkles" style="color:var(--ps-violet)" aria-hidden="true"></i> Features</h2>
            <ul class="features">
                <li>Colour-coded notebook sections, each with as many pages as you need</li>
                <li>All notes in one list, with search across every section</li>
                <li>Headings, bold, italic, lists, checklists and highlight</li>
                <li>Auto-save as you type, kept in your account and ready on any device</li>
                <li>Move a page to another section, or download it as an .html file</li>
            </ul>
        </div>
    </div>

    <dialog class="np-dialog" id="npSectionDialog" aria-labelledby="npSectionDialogTitle">
        <form id="npSectionForm" method="dialog">
            <h3 id="npSectionDialogTitle">New section</h3>
            <label for="npSectionName">Name</label>
            <input type="text" id="npSectionName" maxlength="60" autocomplete="off" required>
            <label id="npSwatchLabel">Colour</label>
            <div class="np-swatches" id="npSwatches" role="radiogroup" aria-labelledby="npSwatchLabel"></div>
            <div class="np-dialog-error" id="npSectionError" hidden></div>
            <div class="np-dialog-actions">
                <button type="button" class="np-link-danger" id="npSectionDelete" hidden>Delete section</button>
                <div class="np-spacer"></div>
                <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" data-close>Cancel</button>
                <button type="submit" class="ps-btn ps-btn-primary ps-btn-sm" id="npSectionSave">Create</button>
            </div>
        </form>
    </dialog>

    <dialog class="np-dialog" id="npConfirmDialog" aria-labelledby="npConfirmTitle">
        <form method="dialog">
            <h3 id="npConfirmTitle"></h3>
            <p id="npConfirmText"></p>
            <div class="np-dialog-actions">
                <div class="np-spacer"></div>
                <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" data-close>Cancel</button>
                <button type="button" class="ps-btn ps-btn-primary ps-btn-sm np-btn-danger" id="npConfirmOk">Delete</button>
            </div>
        </form>
    </dialog>

    <script>
    (function () {
        'use strict';
        // The notebook lives on the vendor's account (/api/admin/notebook: sections
        // in the `category` collection, pages in `posts`), so it follows the login
        // across devices. If the account can't be reached, it falls back to this
        // browser (STORAGE_KEY); those pages move to the account on a later visit.
        const STORAGE_KEY = 'notepad_plus_notebook';
        const VIEW_KEY = 'psofts_notepad_view';
        const API = '/api/admin/notebook';
        const ALL = 'all';
        const COLORS = ['#6366f1', '#10b981', '#f59e0b', '#ec4899', '#0ea5e9', '#7c3aed', '#ef4444', '#14b8a6'];
        const DEFAULT_SECTIONS = [
            { id: 's1', name: 'Personal', color: '#6366f1', pages: [] },
            { id: 's2', name: 'Work', color: '#10b981', pages: [] },
            { id: 's3', name: 'Ideas', color: '#f59e0b', pages: [] }
        ];

        const $ = (id) => document.getElementById(id);
        const state = {
            sections: [],
            account: false,     // true once the notebook came from the account
            view: ALL,          // ALL or a section id: what the page list shows
            pageId: null,       // the page open in the editor
            lastError: ''
        };
        let saveTimer = null;

        // ---------- helpers ----------
        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const plain = (html) => String(html || '').replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim();
        const isNew = (page) => String(page.id).startsWith('tmp');
        const section = (id) => state.sections.find((s) => s.id === id);
        const sectionOf = (page) => state.sections.find((s) => s.pages.includes(page));
        const allPages = () => state.sections.flatMap((s) => s.pages);
        const findPage = (id) => allPages().find((p) => p.id === id);
        const currentPage = () => (state.pageId ? findPage(state.pageId) : null);
        const clock = (ts) => new Date(ts).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        function timeAgo(ts) {
            const mins = Math.round((Date.now() - ts) / 60000);
            if (mins < 1) return 'Just now';
            if (mins < 60) return mins + ' min ago';
            const hours = Math.round(mins / 60);
            if (hours < 24) return hours + ' h ago';
            return new Date(ts).toLocaleDateString(undefined, { day: 'numeric', month: 'short' });
        }

        // ---------- storage ----------
        function loadLocal() {
            try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null'); } catch (e) { return null; }
        }
        // Local mode only; with an account every change goes to the server instead.
        function persistLocal() {
            if (state.account) return;
            const slim = state.sections.map((s) => ({ id: s.id, name: s.name, color: s.color,
                pages: s.pages.map((p) => ({ id: p.id, title: p.title, content: p.content, updatedAt: p.updatedAt })) }));
            try { localStorage.setItem(STORAGE_KEY, JSON.stringify({ sections: slim })); } catch (e) { /* storage full or blocked */ }
        }
        function rememberView() {
            try { localStorage.setItem(VIEW_KEY, state.view); } catch (e) { /* not essential */ }
        }

        class AuthError extends Error {}
        async function api(path, options) {
            const token = localStorage.getItem('auth_token');
            if (!token) throw new AuthError('Log in to keep your notes in your account.');
            const res = await fetch(API + path, Object.assign({}, options, {
                headers: Object.assign({ Authorization: 'Bearer ' + token }, options && options.body ? { 'Content-Type': 'application/json' } : {})
            }));
            const data = await res.json().catch(() => ({}));
            if (res.status === 401 || res.status === 403) throw new AuthError('Your session has expired. Log in again to keep saving to your account.');
            if (!res.ok || data.status === false) {
                throw new Error(typeof data.detail === 'string' ? data.detail : 'Could not save. Check your connection.');
            }
            return data;
        }
        function showBanner(message, withLogin) {
            const banner = $('npSync');
            banner.innerHTML = '<i class="fas ' + (withLogin ? 'fa-cloud-arrow-up' : 'fa-circle-info') + '" aria-hidden="true"></i><span></span>'
                + (withLogin ? '<a class="ps-btn ps-btn-primary ps-btn-sm" href="<?= BASE_PATH ?>/signup?mode=login&next=%2Fnotepad">Log in</a>' : '');
            banner.querySelector('span').textContent = message;
            banner.hidden = false;
        }
        function problem(err) {
            if (err instanceof AuthError) showBanner(err.message, true);
            return err.message;
        }

        // Sends one page to the account. Saves for a page run one after another,
        // so an earlier, slower save can never land on top of a later one, and
        // each sends the page as it is at that moment. A page the server hasn't
        // seen yet (id "tmp...") is created; after that it is updated.
        function pushPage(page) {
            if (!state.account) { persistLocal(); renderStatus(); return; }
            page.dirty = true;
            renderStatus();
            page.queue = (page.queue || Promise.resolve()).then(async function () {
                const home = sectionOf(page);
                if (!page.dirty || page.deleted || !home) return;
                page.dirty = false;
                page.saving = true;
                renderStatus();
                const body = JSON.stringify({ section_id: home.id, title: page.title, content: page.content });
                try {
                    if (isNew(page)) {
                        const old = page.id;
                        page.id = (await api('/pages', { method: 'POST', body })).results.id;
                        if (state.pageId === old) state.pageId = page.id;
                        renderList();
                    } else {
                        await api('/pages/' + page.id, { method: 'PUT', body });
                    }
                    page.failed = false;
                    page.savedAt = Date.now();
                } catch (err) {
                    page.dirty = true;       // kept in this tab until it goes through
                    page.failed = true;
                    state.lastError = problem(err);
                }
                page.saving = false;
                renderStatus();
            });
        }
        function retryFailed() {
            allPages().filter((p) => p.failed).forEach(pushPage);
        }

        // Pages this browser kept before notes were saved to the account: move
        // them over once (the server skips pages it has already taken).
        async function importLocal() {
            const local = loadLocal();
            if (!local || !Array.isArray(local.sections) || !local.sections.some((s) => s.pages && s.pages.length)) return;
            try {
                const res = await api('/import', { method: 'POST', body: JSON.stringify({ sections: local.sections }) });
                try { localStorage.removeItem(STORAGE_KEY); } catch (e) { /* tried again next visit */ }
                if (res.imported) {
                    state.sections = (await api('')).results || [];
                    showBanner('Moved ' + res.imported + ' page' + (res.imported === 1 ? '' : 's') + ' from this browser into your account.', false);
                }
            } catch (err) { /* the local copy is kept and tried again next visit */ }
        }

        // ---------- rendering ----------
        function pagesInView() {
            const pages = state.view === ALL ? allPages() : ((section(state.view) || {}).pages || []);
            const query = $('pageSearch').value.trim().toLowerCase();
            return pages
                .filter((p) => !query || ((p.title || '') + ' ' + plain(p.content)).toLowerCase().includes(query))
                .sort((a, b) => b.updatedAt - a.updatedAt);
        }

        function renderRail() {
            const item = (id, inner, edit) => '<div class="np-rail-item ' + (state.view === id ? 'active' : '') + '">'
                + '<button type="button" class="np-rail-main" data-view="' + esc(id) + '"' + (state.view === id ? ' aria-current="true"' : '') + '>' + inner + '</button>' + edit + '</div>';
            $('npRail').innerHTML =
                item(ALL, '<i class="fas fa-layer-group" aria-hidden="true"></i><span class="np-rail-name">All notes</span><span class="np-count">' + allPages().length + '</span>', '')
                + state.sections.map((s) => item(s.id,
                    '<span class="np-dot" style="background:' + esc(s.color) + '"></span><span class="np-rail-name">' + esc(s.name) + '</span><span class="np-count">' + s.pages.length + '</span>',
                    '<button type="button" class="np-icon-btn np-rail-edit" data-edit-section="' + esc(s.id) + '" title="Rename or delete" aria-label="Rename or delete ' + esc(s.name) + '"><i class="fas fa-ellipsis"></i></button>')).join('')
                + '<button type="button" class="np-add-chip" data-action="new-section"><i class="fas fa-plus" aria-hidden="true"></i> New section</button>';
        }

        function renderList() {
            const current = section(state.view);
            $('npListTitle').textContent = current ? current.name : 'All notes';
            const pages = pagesInView();
            const list = $('pageList');
            if (!pages.length) {
                const searching = $('pageSearch').value.trim();
                list.innerHTML = '<p class="np-empty"><i class="' + (searching ? 'fas fa-magnifying-glass' : 'far fa-file-lines') + '" aria-hidden="true"></i>'
                    + (searching ? 'No pages match your search' : (current ? 'No pages in this section yet' : 'No pages yet')) + '</p>';
                return;
            }
            list.innerHTML = pages.map(function (p) {
                const home = sectionOf(p);
                const where = state.view === ALL && home ? '<span class="np-dot" style="background:' + esc(home.color) + '"></span>' + esc(home.name) + ' · ' : '';
                return '<button type="button" class="np-page-item ' + (p.id === state.pageId ? 'active' : '') + '" data-page="' + esc(p.id) + '">'
                    + '<div class="np-title">' + esc(p.title || 'Untitled page') + '</div>'
                    + '<div class="np-snippet">' + esc(plain(p.content).slice(0, 70)) + '</div>'
                    + '<div class="np-when">' + where + esc(timeAgo(p.updatedAt)) + '</div></button>';
            }).join('');
        }

        function renderStatus() {
            const el = $('npStatus');
            const pages = allPages();
            let cls = '', icon = 'fa-circle-check', text;
            if (!state.account) {
                text = 'Saved in this browser';
            } else if (pages.some((p) => p.failed)) {
                cls = 'is-failed'; icon = 'fa-triangle-exclamation'; text = 'Not saved · Retry';
            } else if (pages.some((p) => p.saving || p.dirty)) {
                cls = 'is-saving'; icon = 'fa-rotate fa-spin'; text = 'Saving…';
            } else {
                const page = currentPage();
                text = page && page.savedAt ? 'Saved ' + clock(page.savedAt) : 'Saved to your account';
            }
            el.className = 'np-status ' + cls;
            el.title = cls === 'is-failed' ? state.lastError : '';
            el.innerHTML = '<i class="fas ' + icon + '" aria-hidden="true"></i><span class="np-status-text">' + esc(text) + '</span>';
        }

        function renderMove() {
            const page = currentPage(), home = page && sectionOf(page);
            $('npMove').innerHTML = state.sections.map((s) => '<option value="' + esc(s.id) + '"' + (home && s.id === home.id ? ' selected' : '') + '>' + esc(s.name) + '</option>').join('');
            $('npMoveDot').style.background = home ? home.color : 'transparent';
        }

        function renderMeta() {
            const text = $('npContent').innerText.trim();
            const words = text ? text.split(/\s+/).length : 0;
            $('npWordCount').textContent = words + (words === 1 ? ' word' : ' words');
            const page = currentPage();
            $('npEdited').textContent = page ? 'Edited ' + timeAgo(page.updatedAt).toLowerCase() : '';
        }

        // Puts a page in the editor (or the "no page open" panel for null).
        function openPage(id, screen) {
            flushSave();
            const page = id ? findPage(id) : null;
            state.pageId = page ? page.id : null;
            $('npEditor').dataset.empty = page ? 'false' : 'true';
            if (page) {
                $('npTitle').value = page.title || '';
                $('npContent').innerHTML = page.content || '';
                $('npBlock').value = 'p';
                document.querySelector('.np-scroll').scrollTop = 0;
            } else {
                const empty = !allPages().length;
                $('npBlankTitle').textContent = empty ? 'Start your first page' : 'No page open';
                $('npBlankText').textContent = empty ? 'Notes save as you type and stay in your account.' : 'Pick a page from the list, or start a new one.';
            }
            if (screen) $('npApp').dataset.screen = page ? 'editor' : 'list';
            renderMove(); renderMeta(); renderStatus(); renderList();
        }

        function setView(view) {
            state.view = view === ALL || section(view) ? view : ALL;
            rememberView();
            $('pageSearch').value = '';
            renderRail();
            const page = currentPage();
            // Keep the open page if it belongs to what is now listed; otherwise show the newest one there.
            if (page && (state.view === ALL || sectionOf(page).id === state.view)) renderList();
            else openPage((pagesInView()[0] || {}).id || null);
        }

        // ---------- pages ----------
        function newPage() {
            // In "All notes" a new page goes to the section of the open page, else the first one.
            const open = currentPage();
            const home = section(state.view) || (open && sectionOf(open)) || state.sections[0];
            if (!home) { openSectionDialog(null); return; }
            const page = { id: (state.account ? 'tmp' : 'p') + Date.now(), title: '', content: '', updatedAt: Date.now() };
            home.pages.push(page);
            pushPage(page);
            renderRail();
            openPage(page.id, true);
            $('npTitle').focus();
        }

        function saveNow() {
            saveTimer = null;
            const page = currentPage();
            if (!page) return;
            page.title = $('npTitle').value;
            page.content = $('npContent').innerHTML;
            page.updatedAt = Date.now();
            pushPage(page);
            renderList(); renderMeta();
        }
        function scheduleSave() {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(saveNow, state.account ? 800 : 400);
        }
        // A save still waiting on its timer: do it now (before switching page or leaving).
        function flushSave() {
            if (saveTimer) { clearTimeout(saveTimer); saveNow(); }
        }

        function removePage(page) {
            const home = sectionOf(page);
            if (!home) return;
            home.pages = home.pages.filter((p) => p !== page);
            if (state.account) {
                page.deleted = true;
                // After any save still on its way, so the page exists to be deleted.
                (page.queue || Promise.resolve()).then(function () {
                    if (!isNew(page)) return api('/pages/' + page.id, { method: 'DELETE' });
                }).catch(function (err) { showBanner('Could not delete "' + (page.title || 'Untitled page') + '": ' + problem(err), false); });
            } else {
                persistLocal();
            }
            renderRail();
            if (state.pageId === page.id) { saveTimer = clearTimeout(saveTimer); openPage((pagesInView()[0] || {}).id || null, true); }
            else renderList();
        }

        function movePage(toId) {
            flushSave();
            const page = currentPage(), from = page && sectionOf(page), to = section(toId);
            if (!page || !to || from === to) return;
            from.pages = from.pages.filter((p) => p !== page);
            to.pages.push(page);
            pushPage(page);          // the save carries the page's new section
            if (state.view !== ALL) { state.view = to.id; rememberView(); }
            renderRail(); renderMove(); renderList();
        }

        function downloadPage() {
            flushSave();
            const page = currentPage();
            if (!page) return;
            const html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + esc(page.title || 'note') + '</title></head><body><h1>'
                + esc(page.title || '') + '</h1>' + (page.content || '') + '</body></html>';
            const link = document.createElement('a');
            link.download = (page.title || 'note').replace(/[^a-z0-9-_]+/gi, '_') + '.html';
            link.href = URL.createObjectURL(new Blob([html], { type: 'text/html' }));
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 1000);
        }

        // ---------- dialogs ----------
        function confirmDelete(title, text, onYes) {
            $('npConfirmTitle').textContent = title;
            $('npConfirmText').textContent = text;
            $('npConfirmOk').onclick = function () { $('npConfirmDialog').close(); onYes(); };
            $('npConfirmDialog').showModal();
        }

        let editingSection = null;    // null while the dialog is creating a section
        function openSectionDialog(sec) {
            editingSection = sec;
            $('npSectionDialogTitle').textContent = sec ? 'Edit section' : 'New section';
            $('npSectionSave').textContent = sec ? 'Save' : 'Create';
            $('npSectionName').value = sec ? sec.name : '';
            $('npSectionDelete').hidden = !sec;
            $('npSectionError').hidden = true;
            const chosen = sec ? sec.color : COLORS[state.sections.length % COLORS.length];
            $('npSwatches').innerHTML = COLORS.concat(COLORS.includes(chosen) ? [] : [chosen]).map((c) =>
                '<label><input type="radio" name="npColor" value="' + esc(c) + '"' + (c === chosen ? ' checked' : '') + ' aria-label="Colour ' + esc(c) + '"><span style="background:' + esc(c) + '"></span></label>').join('');
            $('npSectionDialog').showModal();
            $('npSectionName').focus();
        }

        async function submitSection(e) {
            e.preventDefault();
            const name = $('npSectionName').value.trim();
            const color = (document.querySelector('input[name="npColor"]:checked') || {}).value || COLORS[0];
            if (!name) return;
            const btn = $('npSectionSave');
            btn.disabled = true;
            try {
                if (editingSection) {
                    if (state.account) await api('/sections/' + editingSection.id, { method: 'PUT', body: JSON.stringify({ name, color }) });
                    editingSection.name = name;
                    editingSection.color = color;
                    persistLocal();
                    renderRail(); renderList(); renderMove();
                } else {
                    // With an account the section needs its real id before pages can be saved into it.
                    const sec = state.account
                        ? (await api('/sections', { method: 'POST', body: JSON.stringify({ name, color }) })).results
                        : { id: 's' + Date.now(), name, color, pages: [] };
                    state.sections.push(sec);
                    persistLocal();
                    setView(sec.id);
                }
                $('npSectionDialog').close();
            } catch (err) {
                $('npSectionError').textContent = problem(err);
                $('npSectionError').hidden = false;
            }
            btn.disabled = false;
        }

        function deleteSection(sec) {
            if (state.sections.length <= 1) {
                $('npSectionError').textContent = 'A notebook needs at least one section.';
                $('npSectionError').hidden = false;
                return;
            }
            $('npSectionDialog').close();
            const n = sec.pages.length;
            confirmDelete('Delete "' + sec.name + '"?',
                n ? 'Its ' + n + ' page' + (n === 1 ? '' : 's') + ' will be deleted too. This can\'t be undone.' : 'This section has no pages.',
                async function () {
                    try {
                        if (state.account) await api('/sections/' + sec.id, { method: 'DELETE' });
                    } catch (err) { showBanner('Could not delete "' + sec.name + '": ' + problem(err), false); return; }
                    const hadOpen = sec.pages.some((p) => p.id === state.pageId);
                    sec.pages.forEach((p) => { p.deleted = true; });
                    state.sections = state.sections.filter((s) => s !== sec);
                    persistLocal();
                    if (hadOpen) { saveTimer = clearTimeout(saveTimer); state.pageId = null; }
                    setView(state.view === sec.id ? ALL : state.view);
                    if (hadOpen) openPage((pagesInView()[0] || {}).id || null);
                });
        }

        // ---------- formatting ----------
        function format(command, value) {
            $('npContent').focus();
            if (command === 'highlight') document.execCommand('hiliteColor', false, '#fff59d');
            else if (command === 'checklist') document.execCommand('insertHTML', false, '<div>&#9744; </div>');
            else document.execCommand(command, false, value || null);
            scheduleSave();
        }

        // ---------- events ----------
        $('npApp').addEventListener('click', function (e) {
            const t = e.target.closest('[data-view],[data-edit-section],[data-page],[data-action],[data-cmd]');
            if (!t) return;
            if (t.dataset.view) setView(t.dataset.view);
            else if (t.dataset.editSection) openSectionDialog(section(t.dataset.editSection));
            else if (t.dataset.page) openPage(t.dataset.page, true);
            else if (t.dataset.cmd) format(t.dataset.cmd);
            else if (t.dataset.action === 'new-page') newPage();
            else if (t.dataset.action === 'new-section') openSectionDialog(null);
            else if (t.dataset.action === 'back') { flushSave(); $('npApp').dataset.screen = 'list'; }
            else if (t.dataset.action === 'download') downloadPage();
            else if (t.dataset.action === 'delete-page') {
                const page = currentPage();
                if (page) confirmDelete('Delete this page?', '"' + (page.title || 'Untitled page') + '" will be deleted. This can\'t be undone.', () => removePage(page));
            }
        });
        $('npStatus').addEventListener('click', retryFailed);
        $('npMove').addEventListener('change', (e) => movePage(e.target.value));
        $('npBlock').addEventListener('change', (e) => format('formatBlock', e.target.value));
        $('pageSearch').addEventListener('input', renderList);
        $('npTitle').addEventListener('input', scheduleSave);
        $('npContent').addEventListener('input', function () { renderMeta(); scheduleSave(); });
        $('npTitle').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); $('npContent').focus(); }
        });

        // Toggle a checklist box between empty/checked when clicked
        $('npContent').addEventListener('click', function (e) {
            const range = document.caretRangeFromPoint ? document.caretRangeFromPoint(e.clientX, e.clientY) : null;
            if (!range) return;
            const node = range.startContainer;
            const text = node.textContent || '';
            if (text.trim().startsWith('☐') || text.trim().startsWith('☑')) {
                node.textContent = text.replace('☐', '☑') !== text ? text.replace('☐', '☑') : text.replace('☑', '☐');
                scheduleSave();
            }
        });

        $('npSectionForm').addEventListener('submit', submitSection);
        $('npSectionDelete').addEventListener('click', () => deleteSection(editingSection));
        document.querySelectorAll('.np-dialog [data-close]').forEach((b) => b.addEventListener('click', () => b.closest('dialog').close()));

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's' && state.pageId) { e.preventDefault(); clearTimeout(saveTimer); saveNow(); }
        });
        window.addEventListener('online', retryFailed);
        // Leaving with a save still waiting: send it now rather than lose the last words.
        window.addEventListener('beforeunload', flushSave);

        // ---------- start ----------
        async function init() {
            $('pageList').innerHTML = '<p class="np-empty"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i>Loading your notes…</p>';
            let trouble = null;
            if (localStorage.getItem('auth_token')) {
                try {
                    state.sections = (await api('')).results || [];
                    state.account = true;
                    await importLocal();
                } catch (err) { trouble = err; }
            }
            if (!state.account) {
                state.sections = (loadLocal() || {}).sections || JSON.parse(JSON.stringify(DEFAULT_SECTIONS));
                if (trouble && !(trouble instanceof AuthError)) {
                    showBanner('Could not reach your account, so notes are being saved in this browser for now. They will move to your account next time.', false);
                } else {
                    showBanner(trouble ? trouble.message : 'Notes are saved in this browser only. Log in to keep them in your account and open them on any device.', true);
                }
            }
            let saved = null;
            try { saved = localStorage.getItem(VIEW_KEY); } catch (e) { /* default below */ }
            state.view = saved && section(saved) ? saved : ALL;
            renderRail();
            openPage((pagesInView()[0] || {}).id || null);
        }
        init();
    })();
    </script>
<?php $this->stop(); ?>

