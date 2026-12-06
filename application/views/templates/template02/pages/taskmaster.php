<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'taskmaster'; ?>


<?php $this->start('title'); ?>TaskMaster Pro<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        .tm-app *,.tm-app *::before,.tm-app *::after{box-sizing:border-box}
        .tm-app{font-family:var(--ps-font);color:var(--ps-text)}

        /* Stats */
        .tm-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
        .tm-stat{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);padding:16px 18px;display:flex;align-items:center;gap:14px;box-shadow:var(--ps-shadow-sm)}
        .tm-stat-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
        .tm-stat-num{font-family:var(--ps-display);font-size:1.5rem;font-weight:700;color:var(--ps-ink);line-height:1}
        .tm-stat-label{font-size:.8rem;color:var(--ps-muted);margin-top:4px}
        .tm-stat.total .tm-stat-icon{background:var(--ps-tint);color:var(--ps-primary)}
        .tm-stat.progress .tm-stat-icon{background:#e0f2fe;color:#0284c7}
        .tm-stat.done .tm-stat-icon{background:#dcfce7;color:#16a34a}
        .tm-stat.overdue .tm-stat-icon{background:#fee2e2;color:#dc2626}

        /* Board shell */
        .tm-board-wrap{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow);overflow:hidden}
        .tm-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--ps-line);background:var(--ps-soft)}
        .tm-search{position:relative;flex:1;min-width:200px;max-width:340px}
        .tm-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.8rem}
        .tm-search input{width:100%;padding:9px 12px 9px 32px;border:1px solid var(--ps-line);border-radius:10px;font-size:.88rem;color:var(--ps-ink);background:#fff}
        .tm-search input:focus,.tm-filter:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .tm-filter{height:38px;padding:0 10px;border:1px solid var(--ps-line);border-radius:10px;font-size:.86rem;color:var(--ps-text);background:#fff;cursor:pointer}
        .tm-toolbar .tm-spacer{flex:1}

        .tm-board{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;padding:16px}
        .tm-col{background:var(--ps-soft);border:1px solid var(--ps-line);border-radius:14px;padding:12px;min-height:420px;display:flex;flex-direction:column;transition:background .15s,border-color .15s}
        .tm-col.drag-over{background:var(--ps-tint);border-color:#c4b5fd;border-style:dashed}
        .tm-col-head{display:flex;align-items:center;justify-content:space-between;padding:4px 4px 12px}
        .tm-col-head h3{font-family:var(--ps-font);font-size:.92rem;font-weight:700;color:var(--ps-ink);margin:0;display:flex;align-items:center;gap:8px}
        .tm-col-head .tm-dot{width:9px;height:9px;border-radius:50%}
        .tm-col[data-stage="todo"] .tm-dot{background:#94a3b8}
        .tm-col[data-stage="progress"] .tm-dot{background:#0ea5e9}
        .tm-col[data-stage="done"] .tm-dot{background:#10b981}
        .tm-count{background:#fff;border:1px solid var(--ps-line);color:var(--ps-muted);border-radius:999px;padding:1px 9px;font-size:.76rem;font-weight:500}
        .tm-col-add{width:28px;height:28px;border-radius:8px;border:none;background:none;color:var(--ps-muted);cursor:pointer}
        .tm-col-add:hover{background:#fff;color:var(--ps-primary)}
        .tm-list{flex:1;display:flex;flex-direction:column;gap:10px}

        /* Cards */
        .tm-card{background:#fff;border:1px solid var(--ps-line);border-radius:12px;padding:12px 14px;box-shadow:var(--ps-shadow-sm);position:relative;cursor:grab;transition:box-shadow .15s,transform .15s,border-color .15s}
        .tm-card:hover{box-shadow:var(--ps-shadow);border-color:#cbd5e1}
        .tm-card.dragging{opacity:.5;cursor:grabbing}
        .tm-card::before{content:"";position:absolute;left:0;top:12px;bottom:12px;width:3px;border-radius:0 3px 3px 0;background:#cbd5e1}
        .tm-card.priority-medium::before{background:#0ea5e9}
        .tm-card.priority-high::before{background:#f59e0b}
        .tm-card.priority-urgent::before{background:#ef4444}
        .tm-card.is-done .tm-title{text-decoration:line-through;color:var(--ps-muted)}
        .tm-top{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:6px}
        .tm-title{font-weight:500;color:var(--ps-ink);font-size:.93rem;line-height:1.35;word-break:break-word}
        .tm-badge{font-size:.68rem;font-weight:700;padding:3px 8px;border-radius:999px;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
        .tm-badge.priority-low{background:#f1f5f9;color:#64748b}
        .tm-badge.priority-medium{background:#e0f2fe;color:#0369a1}
        .tm-badge.priority-high{background:#fef3c7;color:#b45309}
        .tm-badge.priority-urgent{background:#fee2e2;color:#b91c1c}
        .tm-summary{font-size:.84rem;color:var(--ps-text);margin-bottom:8px;line-height:1.45;word-break:break-word}
        .tm-remarks{font-size:.8rem;color:var(--ps-muted);background:var(--ps-soft);border-radius:8px;padding:7px 9px;margin-bottom:8px;display:flex;gap:7px;word-break:break-word}
        .tm-remarks i{margin-top:3px;color:#94a3b8}
        .tm-meta-row{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px}
        .tm-chip{display:inline-flex;align-items:center;gap:5px;font-size:.74rem;color:var(--ps-muted);background:var(--ps-soft);border:1px solid var(--ps-line);border-radius:999px;padding:2px 8px}
        .tm-chip.overdue{background:#fef2f2;border-color:#fecaca;color:#dc2626;font-weight:500}
        .tm-actions{display:flex;align-items:center;gap:4px;border-top:1px solid var(--ps-line);padding-top:8px;margin-top:4px}
        .tm-actions button{height:28px;min-width:28px;padding:0 8px;font-size:.76rem;border-radius:7px;border:none;background:none;color:var(--ps-muted);cursor:pointer;font-weight:500;display:inline-flex;align-items:center;gap:5px}
        .tm-actions button:hover{background:var(--ps-tint);color:var(--ps-primary)}
        .tm-actions button.tm-del:hover{background:#fee2e2;color:#dc2626}
        .tm-actions .tm-spacer{flex:1}
        .tm-empty{color:var(--ps-muted);font-size:.84rem;text-align:center;padding:36px 10px;border:1px dashed #cbd5e1;border-radius:12px}
        .tm-empty i{display:block;font-size:1.4rem;color:#c4b5fd;margin-bottom:8px}

        /* Modal */
        #taskModal .modal-content{border:none;border-radius:var(--ps-radius);box-shadow:var(--ps-shadow-lg);font-family:var(--ps-font)}
        #taskModal .modal-header,#taskModal .modal-footer{border-color:var(--ps-line);padding:16px 22px}
        #taskModal .modal-title{font-family:var(--ps-display);font-weight:700;color:var(--ps-ink)}
        #taskModal .modal-body{padding:20px 22px}
        .tm-modal-body .tm-row{margin-bottom:14px}
        .tm-modal-body label{font-size:.8rem;color:var(--ps-ink);font-weight:500;display:block;margin-bottom:6px}
        .tm-modal-body input,.tm-modal-body select,.tm-modal-body textarea{width:100%;padding:10px 12px;border:1px solid var(--ps-line);border-radius:10px;font-size:.92rem;font-family:inherit;color:var(--ps-ink);background:#fff}
        .tm-modal-body textarea{resize:vertical;min-height:64px}
        .tm-modal-body input:focus,.tm-modal-body select:focus,.tm-modal-body textarea:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .tm-modal-body .tm-row-split{display:flex;gap:12px;margin-bottom:14px}
        .tm-modal-body .tm-row-split>div{flex:1;min-width:0}

        .tm-info{margin-top:28px}

        @media (max-width: 991.98px){.tm-stats{grid-template-columns:repeat(2,1fr)}}
        @media (max-width: 767.98px){
            .tm-board{grid-template-columns:1fr}
            .tm-col{min-height:0}
            .tm-search{max-width:none}
            .tm-modal-body .tm-row-split{flex-direction:column}
            .tm-modal-body .tm-row-split>div{flex:1 1 auto !important}
        }
    </style>

    <?php $ui['tool_header']('taskmaster'); ?>

    <div class="container mb-5 tm-app">

        <div class="tm-stats" aria-live="polite">
            <div class="tm-stat total"><div class="tm-stat-icon"><i class="fas fa-list-check" aria-hidden="true"></i></div><div><div class="tm-stat-num" id="statTotal">0</div><div class="tm-stat-label">Total tasks</div></div></div>
            <div class="tm-stat progress"><div class="tm-stat-icon"><i class="fas fa-spinner" aria-hidden="true"></i></div><div><div class="tm-stat-num" id="statProgress">0</div><div class="tm-stat-label">In progress</div></div></div>
            <div class="tm-stat done"><div class="tm-stat-icon"><i class="fas fa-circle-check" aria-hidden="true"></i></div><div><div class="tm-stat-num" id="statDone">0%</div><div class="tm-stat-label">Completed</div></div></div>
            <div class="tm-stat overdue"><div class="tm-stat-icon"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i></div><div><div class="tm-stat-num" id="statOverdue">0</div><div class="tm-stat-label">Overdue</div></div></div>
        </div>

        <div class="tm-board-wrap">
            <div class="tm-toolbar">
                <div class="tm-search">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" id="tmSearch" placeholder="Search tasks" aria-label="Search tasks">
                </div>
                <select id="tmPriorityFilter" class="tm-filter" aria-label="Filter by priority">
                    <option value="">All priorities</option>
                    <option value="urgent">Urgent</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
                <div class="tm-spacer"></div>
                <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" onclick="openAddModal()"><i class="fas fa-plus" aria-hidden="true"></i> Add task</button>
            </div>

            <div class="tm-board">
                <div class="tm-col" data-stage="todo">
                    <div class="tm-col-head">
                        <h3><span class="tm-dot"></span>To Do <span class="tm-count" id="countTodo">0</span></h3>
                        <button type="button" class="tm-col-add" onclick="openAddModal('todo')" title="Add to To Do" aria-label="Add task to To Do"><i class="fas fa-plus"></i></button>
                    </div>
                    <div class="tm-list" id="colTodo"></div>
                </div>
                <div class="tm-col" data-stage="progress">
                    <div class="tm-col-head">
                        <h3><span class="tm-dot"></span>In Progress <span class="tm-count" id="countProgress">0</span></h3>
                        <button type="button" class="tm-col-add" onclick="openAddModal('progress')" title="Add to In Progress" aria-label="Add task to In Progress"><i class="fas fa-plus"></i></button>
                    </div>
                    <div class="tm-list" id="colProgress"></div>
                </div>
                <div class="tm-col" data-stage="done">
                    <div class="tm-col-head">
                        <h3><span class="tm-dot"></span>Done <span class="tm-count" id="countDone">0</span></h3>
                        <button type="button" class="tm-col-add" onclick="openAddModal('done')" title="Add to Done" aria-label="Add task to Done"><i class="fas fa-plus"></i></button>
                    </div>
                    <div class="tm-list" id="colDone"></div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="taskModalTitle">Add task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body tm-modal-body">
                        <div class="tm-row-split">
                            <div>
                                <label for="tmTitle">Title</label>
                                <input type="text" id="tmTitle" placeholder="What needs to be done?">
                            </div>
                            <div style="flex:0 0 150px;">
                                <label for="tmPriority">Priority</label>
                                <select id="tmPriority">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                        </div>
                        <div class="tm-row">
                            <label for="tmSummary">Summary</label>
                            <textarea id="tmSummary" placeholder="Short description of the task"></textarea>
                        </div>
                        <div class="tm-row">
                            <label for="tmRemarks">Remarks</label>
                            <textarea id="tmRemarks" placeholder="Notes / remarks"></textarea>
                        </div>
                        <div class="tm-row-split" style="margin-bottom:0">
                            <div>
                                <label for="tmDue">Due date</label>
                                <input type="date" id="tmDue">
                            </div>
                            <div>
                                <label for="tmReminder">Reminder</label>
                                <input type="datetime-local" id="tmReminder">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" id="tmSubmitBtn" onclick="addTask()">Add task</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="description tm-info">
            <h2 class="section-title" style="margin-bottom:15px;"><i class="fas fa-wand-magic-sparkles" style="color:var(--ps-violet)" aria-hidden="true"></i> Features</h2>
            <ul class="features">
                <li>Three-column board: To Do, In Progress, Done — drag cards between columns</li>
                <li>Priority levels (Low/Medium/High/Urgent) with color-coded cards</li>
                <li>Summary, remarks, due date, and a reminder with overdue highlighting</li>
                <li>Search and filter by priority, with live progress stats</li>
                <li>Everything saves automatically to your browser — no account data leaves your device</li>
            </ul>
        </div>
    </div>

    <script>
        const STORAGE_KEY = 'taskmaster_pro_tasks';
        let tasks = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const STAGES = ['todo', 'progress', 'done'];
        const STAGE_LABEL = { todo: 'To Do', progress: 'In Progress', done: 'Done' };
        const PRIORITY_LABEL = { low: 'Low', medium: 'Medium', high: 'High', urgent: 'Urgent' };
        const PRIORITY_RANK = { urgent: 0, high: 1, medium: 2, low: 3 };

        function persist() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function stageKey(stage) {
            return stage.charAt(0).toUpperCase() + stage.slice(1);
        }

        let editingTaskId = null;
        let newTaskStage = 'todo';
        let taskModalInstance = null;

        function setModalMode(editing) {
            document.getElementById('taskModalTitle').textContent = editing ? 'Edit task' : 'Add task';
            document.getElementById('tmSubmitBtn').textContent = editing ? 'Save changes' : 'Add task';
        }

        function getTaskModal() {
            if (!taskModalInstance) {
                const el = document.getElementById('taskModal');
                taskModalInstance = new bootstrap.Modal(el);
                el.addEventListener('shown.bs.modal', function () {
                    document.getElementById('tmTitle').focus();
                });
                el.addEventListener('hidden.bs.modal', function () {
                    editingTaskId = null;
                    clearForm();
                    setModalMode(false);
                });
            }
            return taskModalInstance;
        }

        function openAddModal(stage) {
            editingTaskId = null;
            newTaskStage = STAGES.includes(stage) ? stage : 'todo';
            clearForm();
            setModalMode(false);
            getTaskModal().show();
        }

        function readForm() {
            return {
                title: document.getElementById('tmTitle').value.trim(),
                priority: document.getElementById('tmPriority').value,
                summary: document.getElementById('tmSummary').value.trim(),
                remarks: document.getElementById('tmRemarks').value.trim(),
                due: document.getElementById('tmDue').value,
                reminder: document.getElementById('tmReminder').value,
            };
        }

        function clearForm() {
            document.getElementById('tmTitle').value = '';
            document.getElementById('tmPriority').value = 'medium';
            document.getElementById('tmSummary').value = '';
            document.getElementById('tmRemarks').value = '';
            document.getElementById('tmDue').value = '';
            document.getElementById('tmReminder').value = '';
        }

        function addTask() {
            const data = readForm();
            if (!data.title) {
                const input = document.getElementById('tmTitle');
                input.focus();
                input.style.borderColor = '#ef4444';
                setTimeout(function () { input.style.borderColor = ''; }, 1500);
                return;
            }

            if (editingTaskId) {
                const task = tasks.find(t => t.id === editingTaskId);
                Object.assign(task, data);
            } else {
                tasks.push({ id: 't' + Date.now(), stage: newTaskStage, ...data });
            }

            editingTaskId = null;
            persist();
            render();
            getTaskModal().hide();
        }

        function editTask(id) {
            const task = tasks.find(t => t.id === id);
            if (!task) return;
            editingTaskId = id;
            document.getElementById('tmTitle').value = task.title || '';
            document.getElementById('tmPriority').value = task.priority || 'medium';
            document.getElementById('tmSummary').value = task.summary || '';
            document.getElementById('tmRemarks').value = task.remarks || '';
            document.getElementById('tmDue').value = task.due || '';
            document.getElementById('tmReminder').value = task.reminder || '';
            setModalMode(true);
            getTaskModal().show();
        }

        function setStage(id, stage) {
            const task = tasks.find(t => t.id === id);
            if (!task || !STAGES.includes(stage) || task.stage === stage) return;
            task.stage = stage;
            persist();
            render();
        }

        function moveTask(id, delta) {
            const task = tasks.find(t => t.id === id);
            if (!task) return;
            const idx = STAGES.indexOf(task.stage) + delta;
            if (idx < 0 || idx >= STAGES.length) return;
            setStage(id, STAGES[idx]);
        }

        function deleteTask(id) {
            const task = tasks.find(t => t.id === id);
            if (!task || !confirm('Delete "' + task.title + '"?')) return;
            tasks = tasks.filter(t => t.id !== id);
            persist();
            render();
        }

        function todayStr() {
            const d = new Date();
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }

        function isOverdue(task) {
            if (task.stage === 'done') return false;
            const dueLate = task.due && task.due < todayStr();
            const reminderLate = task.reminder && new Date(task.reminder) < new Date();
            return Boolean(dueLate || reminderLate);
        }

        function formatDue(due) {
            const d = new Date(due + 'T00:00:00');
            return isNaN(d) ? due : d.toLocaleDateString([], { day: 'numeric', month: 'short', year: 'numeric' });
        }

        function matchesFilters(task) {
            const query = document.getElementById('tmSearch').value.trim().toLowerCase();
            const priority = document.getElementById('tmPriorityFilter').value;
            if (priority && (task.priority || 'medium') !== priority) return false;
            if (!query) return true;
            return [task.title, task.summary, task.remarks].join(' ').toLowerCase().includes(query);
        }

        function renderStats() {
            const total = tasks.length;
            const done = tasks.filter(t => t.stage === 'done').length;
            document.getElementById('statTotal').textContent = total;
            document.getElementById('statProgress').textContent = tasks.filter(t => t.stage === 'progress').length;
            document.getElementById('statDone').textContent = (total ? Math.round(done / total * 100) : 0) + '%';
            document.getElementById('statOverdue').textContent = tasks.filter(isOverdue).length;
        }

        function renderCard(task) {
            const idx = STAGES.indexOf(task.stage);
            const priority = task.priority || 'medium';
            const dueLate = task.stage !== 'done' && task.due && task.due < todayStr();
            const reminderLate = task.stage !== 'done' && task.reminder && new Date(task.reminder) < new Date();
            const reminderText = task.reminder ? new Date(task.reminder).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }) : '';
            const backBtn = idx > 0 ? `<button type="button" onclick="moveTask('${task.id}', -1)" title="Move to ${STAGE_LABEL[STAGES[idx - 1]]}"><i class="fas fa-arrow-left"></i></button>` : '';
            const nextBtn = idx < STAGES.length - 1 ? `<button type="button" onclick="moveTask('${task.id}', 1)" title="Move to ${STAGE_LABEL[STAGES[idx + 1]]}">${STAGE_LABEL[STAGES[idx + 1]]} <i class="fas fa-arrow-right"></i></button>` : '';

            return `
                <div class="tm-card priority-${priority} ${task.stage === 'done' ? 'is-done' : ''}" draggable="true" data-id="${task.id}">
                    <div class="tm-top">
                        <div class="tm-title">${escapeHtml(task.title)}</div>
                        <span class="tm-badge priority-${priority}">${PRIORITY_LABEL[priority] || escapeHtml(priority)}</span>
                    </div>
                    ${task.summary ? `<div class="tm-summary">${escapeHtml(task.summary)}</div>` : ''}
                    ${task.due || task.reminder ? `<div class="tm-meta-row">
                        ${task.due ? `<span class="tm-chip ${dueLate ? 'overdue' : ''}"><i class="far fa-calendar"></i>${escapeHtml(formatDue(task.due))}${dueLate ? ' · overdue' : ''}</span>` : ''}
                        ${task.reminder ? `<span class="tm-chip ${reminderLate ? 'overdue' : ''}"><i class="far fa-bell"></i>${escapeHtml(reminderText)}</span>` : ''}
                    </div>` : ''}
                    ${task.remarks ? `<div class="tm-remarks"><i class="far fa-note-sticky"></i><span>${escapeHtml(task.remarks)}</span></div>` : ''}
                    <div class="tm-actions">
                        ${backBtn}
                        ${nextBtn}
                        <span class="tm-spacer"></span>
                        <button type="button" onclick="editTask('${task.id}')" title="Edit" aria-label="Edit task"><i class="far fa-pen-to-square"></i></button>
                        <button type="button" class="tm-del" onclick="deleteTask('${task.id}')" title="Delete" aria-label="Delete task"><i class="far fa-trash-can"></i></button>
                    </div>
                </div>
            `;
        }

        function render() {
            const filtering = document.getElementById('tmSearch').value.trim() || document.getElementById('tmPriorityFilter').value;
            STAGES.forEach(function (stage) {
                const container = document.getElementById('col' + stageKey(stage));
                const stageTasks = tasks
                    .filter(t => t.stage === stage && matchesFilters(t))
                    .sort((a, b) => (PRIORITY_RANK[a.priority] ?? 2) - (PRIORITY_RANK[b.priority] ?? 2));
                document.getElementById('count' + stageKey(stage)).textContent = stageTasks.length;

                if (!stageTasks.length) {
                    container.innerHTML = filtering
                        ? '<div class="tm-empty"><i class="fas fa-magnifying-glass"></i>No matching tasks</div>'
                        : '<div class="tm-empty"><i class="far fa-clipboard"></i>Drop tasks here</div>';
                    return;
                }
                container.innerHTML = stageTasks.map(renderCard).join('');
            });
            renderStats();
        }

        // ---- Drag and drop between columns ----
        let draggingId = null;
        document.querySelector('.tm-board').addEventListener('dragstart', function (e) {
            const card = e.target.closest('.tm-card');
            if (!card) return;
            draggingId = card.dataset.id;
            card.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', draggingId);
        });
        document.querySelector('.tm-board').addEventListener('dragend', function (e) {
            const card = e.target.closest('.tm-card');
            if (card) card.classList.remove('dragging');
            document.querySelectorAll('.tm-col.drag-over').forEach(c => c.classList.remove('drag-over'));
            draggingId = null;
        });
        document.querySelectorAll('.tm-col').forEach(function (col) {
            col.addEventListener('dragover', function (e) {
                if (!draggingId) return;
                e.preventDefault();
                col.classList.add('drag-over');
            });
            col.addEventListener('dragleave', function (e) {
                if (!col.contains(e.relatedTarget)) col.classList.remove('drag-over');
            });
            col.addEventListener('drop', function (e) {
                e.preventDefault();
                col.classList.remove('drag-over');
                if (draggingId) setStage(draggingId, col.dataset.stage);
            });
        });

        document.getElementById('tmTitle').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') addTask();
        });
        document.getElementById('tmSearch').addEventListener('input', render);
        document.getElementById('tmPriorityFilter').addEventListener('change', render);

        render();
    </script>
<?php $this->stop(); ?>

