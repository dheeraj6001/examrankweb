<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'designstudio'; ?>


<?php $this->start('title'); ?>DesignStudio<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        .ds-wrap{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:25px;min-height:600px}
        .ds-toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid #eee}
        .ds-tool{width:auto;padding:9px 14px;border:2px solid #e0e0e0;border-radius:8px;background:#fff;color:#555;font-weight:500;cursor:pointer;font-size:.85em}
        .ds-tool.active{background:#667eea;color:#fff;border-color:#667eea}
        .ds-toolbar label{font-size:.8em;color:#555;font-weight:500;margin-right:4px}
        .ds-toolbar input[type=color]{width:38px;height:34px;border:none;border-radius:6px;cursor:pointer;padding:0}
        .ds-toolbar input[type=range]{width:100px}
        .ds-toolbar button.action{width:auto;padding:9px 16px;border:none;border-radius:8px;background:#f1f3f5;color:#333;font-weight:500;cursor:pointer;font-size:.85em}
        .ds-canvas-wrap{display:flex;justify-content:center;background:#f8f9fa;border-radius:14px;padding:20px;overflow:auto}
        .ds-toolbar button.ds-fs-btn{margin-left:auto;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;display:inline-flex;align-items:center;gap:7px}
        /* Fullscreen: the whole studio (toolbar + canvas) fills the viewport. Also used as a
           fallback where the Fullscreen API isn't available on elements (iPhone Safari). */
        .ds-wrap.is-fullscreen{position:fixed;inset:0;z-index:2000;border-radius:0;min-height:0;display:flex;flex-direction:column;padding:16px;box-shadow:none}
        .ds-wrap.is-fullscreen .ds-toolbar{margin-bottom:12px;padding-bottom:12px}
        .ds-wrap.is-fullscreen .ds-canvas-wrap{flex:1;min-height:0;align-items:center;overflow:hidden;padding:12px}
        #dsCanvas{background:#fff;border:1px solid #dee2e6;border-radius:6px;cursor:crosshair;box-shadow:0 4px 15px rgb(0 0 0 / .08)}
        .description{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);margin-top:20px}
        .features{list-style:none;margin-top:20px}
        .features li{padding:10px 0;color:#555;display:flex;align-items:center;gap:10px}
        .features li:before{content:"✓";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}
    </style>

    <?php $ui['tool_header']('designstudio'); ?>

    <div class="container">

        <div class="ds-wrap">
            <div class="ds-toolbar">
                <button class="ds-tool active" data-tool="pen" onclick="selectTool('pen')">✏️ Pen</button>
                <button class="ds-tool" data-tool="rect" onclick="selectTool('rect')">▭ Rectangle</button>
                <button class="ds-tool" data-tool="circle" onclick="selectTool('circle')">◯ Circle</button>
                <button class="ds-tool" data-tool="line" onclick="selectTool('line')">／ Line</button>
                <button class="ds-tool" data-tool="text" onclick="selectTool('text')">🔤 Text</button>
                <button class="ds-tool" data-tool="eraser" onclick="selectTool('eraser')">🧽 Eraser</button>

                <label>Color</label>
                <input type="color" id="dsColor" value="#3b5bdb">

                <label>Width</label>
                <input type="range" id="dsWidth" min="1" max="30" value="3">

                <label style="display:flex;align-items:center;gap:5px;"><input type="checkbox" id="dsFill" style="width:auto;"> Fill shapes</label>

                <button class="action" onclick="undo()">↩️ Undo</button>
                <button class="action" onclick="clearCanvas()">🗑️ Clear</button>
                <button class="action" onclick="document.getElementById('bgUpload').click()">🖼️ Background</button>
                <input type="file" id="bgUpload" accept="image/*" style="display:none;">
                <button class="action" onclick="downloadCanvas()">⬇️ Download PNG</button>
                <button type="button" class="action ds-fs-btn" id="dsFullscreenBtn" onclick="toggleFullscreen()" title="Fullscreen (F)" aria-pressed="false"><i class="fas fa-expand" aria-hidden="true"></i><span>Fullscreen</span></button>
            </div>

            <div class="ds-canvas-wrap">
                <canvas id="dsCanvas" width="900" height="520"></canvas>
            </div>
        </div>

        <div class="description">
            <h2 class="section-title" style="margin-bottom:15px;">✨ Features</h2>
            <ul class="features">
                <li>Freehand pen, rectangles, circles, lines, text and an eraser</li>
                <li>Adjustable color, stroke width, and optional fill</li>
                <li>Drop in a background image to sketch over</li>
                <li>Undo your last stroke and export the result as a PNG</li>
            </ul>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('dsCanvas');
        const ctx = canvas.getContext('2d');
        let tool = 'pen';
        let drawing = false;
        let startX = 0, startY = 0;
        let snapshot = null;
        let history = [];

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        pushHistory();

        function pushHistory() {
            history.push(canvas.toDataURL());
            if (history.length > 25) history.shift();
        }

        function undo() {
            if (history.length < 2) return;
            history.pop();
            const img = new Image();
            img.onload = () => ctx.drawImage(img, 0, 0);
            img.src = history[history.length - 1];
        }

        function selectTool(t) {
            tool = t;
            document.querySelectorAll('.ds-tool').forEach(btn => btn.classList.toggle('active', btn.dataset.tool === t));
        }

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (clientX - rect.left) * (canvas.width / rect.width),
                y: (clientY - rect.top) * (canvas.height / rect.height)
            };
        }

        function applyStyle() {
            ctx.strokeStyle = document.getElementById('dsColor').value;
            ctx.fillStyle = document.getElementById('dsColor').value;
            ctx.lineWidth = parseInt(document.getElementById('dsWidth').value, 10);
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
        }

        function startDraw(e) {
            e.preventDefault();
            const pos = getPos(e);
            startX = pos.x;
            startY = pos.y;
            applyStyle();

            if (tool === 'text') {
                const text = prompt('Enter text:');
                if (text) {
                    ctx.font = `${Math.max(14, ctx.lineWidth * 6)}px sans-serif`;
                    ctx.fillText(text, pos.x, pos.y);
                    pushHistory();
                }
                return;
            }

            drawing = true;
            snapshot = canvas.toDataURL();

            if (tool === 'pen' || tool === 'eraser') {
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
            }
        }

        function moveDraw(e) {
            if (!drawing) return;
            e.preventDefault();
            const pos = getPos(e);

            if (tool === 'pen') {
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
            } else if (tool === 'eraser') {
                const prevColor = ctx.strokeStyle;
                ctx.strokeStyle = '#ffffff';
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                ctx.strokeStyle = prevColor;
            } else {
                // shape preview: restore snapshot then draw current shape
                const img = new Image();
                img.onload = function () {
                    ctx.drawImage(img, 0, 0);
                    drawShape(startX, startY, pos.x, pos.y);
                };
                img.src = snapshot;
            }
        }

        function drawShape(x1, y1, x2, y2) {
            applyStyle();
            const fill = document.getElementById('dsFill').checked;
            if (tool === 'rect') {
                const w = x2 - x1, h = y2 - y1;
                fill ? ctx.fillRect(x1, y1, w, h) : ctx.strokeRect(x1, y1, w, h);
            } else if (tool === 'circle') {
                const r = Math.hypot(x2 - x1, y2 - y1);
                ctx.beginPath();
                ctx.arc(x1, y1, r, 0, Math.PI * 2);
                fill ? ctx.fill() : ctx.stroke();
            } else if (tool === 'line') {
                ctx.beginPath();
                ctx.moveTo(x1, y1);
                ctx.lineTo(x2, y2);
                ctx.stroke();
            }
        }

        function endDraw() {
            if (!drawing) return;
            drawing = false;
            pushHistory();
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', moveDraw);
        canvas.addEventListener('mouseup', endDraw);
        canvas.addEventListener('mouseleave', endDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', moveDraw, { passive: false });
        canvas.addEventListener('touchend', endDraw);

        function clearCanvas() {
            if (!confirm('Clear the whole canvas?')) return;
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            pushHistory();
        }

        document.getElementById('bgUpload').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = new Image();
                img.onload = function () {
                    const scale = Math.min(canvas.width / img.width, canvas.height / img.height);
                    const w = img.width * scale, h = img.height * scale;
                    ctx.drawImage(img, (canvas.width - w) / 2, (canvas.height - h) / 2, w, h);
                    pushHistory();
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });

        // ---- Fullscreen ----
        // The canvas keeps its 900x520 bitmap; in fullscreen it's only scaled with CSS.
        // getPos() already maps pointer coords through getBoundingClientRect, so drawing
        // stays accurate at any display size and the exported PNG is unchanged.
        const dsWrap = document.querySelector('.ds-wrap');
        const canvasWrap = document.querySelector('.ds-canvas-wrap');
        const fsBtn = document.getElementById('dsFullscreenBtn');
        let usingNativeFs = false;

        function isFullscreen() {
            return dsWrap.classList.contains('is-fullscreen');
        }

        function fitCanvas() {
            if (!isFullscreen()) {
                canvas.style.width = '';
                canvas.style.height = '';
                return;
            }
            const style = getComputedStyle(canvasWrap);
            const availW = canvasWrap.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight);
            const availH = canvasWrap.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom);
            const scale = Math.min(availW / canvas.width, availH / canvas.height);
            canvas.style.width = Math.floor(canvas.width * scale) + 'px';
            canvas.style.height = Math.floor(canvas.height * scale) + 'px';
        }

        function setFullscreenUi(on) {
            dsWrap.classList.toggle('is-fullscreen', on);
            document.body.style.overflow = on ? 'hidden' : '';
            fsBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
            fsBtn.title = on ? 'Exit fullscreen (Esc)' : 'Fullscreen (F)';
            fsBtn.innerHTML = on
                ? '<i class="fas fa-compress" aria-hidden="true"></i><span>Exit fullscreen</span>'
                : '<i class="fas fa-expand" aria-hidden="true"></i><span>Fullscreen</span>';
            fitCanvas();
        }

        function toggleFullscreen() {
            if (isFullscreen()) {
                if (usingNativeFs && (document.fullscreenElement || document.webkitFullscreenElement)) {
                    (document.exitFullscreen || document.webkitExitFullscreen).call(document);
                } else {
                    setFullscreenUi(false);
                }
                return;
            }
            setFullscreenUi(true);
            const request = dsWrap.requestFullscreen || dsWrap.webkitRequestFullscreen;
            if (request) {
                Promise.resolve(request.call(dsWrap)).then(function () {
                    usingNativeFs = true;
                }).catch(function () {
                    usingNativeFs = false;
                });
            }
        }

        function onNativeFullscreenChange() {
            const active = document.fullscreenElement || document.webkitFullscreenElement;
            if (active) {
                usingNativeFs = true;
                fitCanvas();
            } else if (usingNativeFs) {
                usingNativeFs = false;
                setFullscreenUi(false);
            }
        }

        document.addEventListener('fullscreenchange', onNativeFullscreenChange);
        document.addEventListener('webkitfullscreenchange', onNativeFullscreenChange);
        window.addEventListener('resize', fitCanvas);

        document.addEventListener('keydown', function (e) {
            const tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || e.target.isContentEditable) return;
            if (e.key === 'Escape' && isFullscreen() && !usingNativeFs) {
                setFullscreenUi(false);
            } else if ((e.key === 'f' || e.key === 'F') && !e.ctrlKey && !e.metaKey && !e.altKey) {
                toggleFullscreen();
            }
        });

        function downloadCanvas() {
            const link = document.createElement('a');
            link.download = 'design.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }
    </script>
<?php $this->stop(); ?>

