<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'codeflow'; ?>


<?php $this->start('title'); ?>CodeFlow IDE<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        .cf-wrap{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:25px;min-height:600px;display:flex;flex-direction:column}
        .cf-toolbar{display:flex;gap:10px;margin-bottom:15px;flex-wrap:wrap}
        .cf-toolbar button{width:auto;padding:10px 20px;border:none;border-radius:8px;font-weight:500;cursor:pointer;font-size:.9em}
        .cf-run{background:linear-gradient(135deg,#42e695 0%,#3bb2b8 100%);color:#fff}
        .cf-download{background:#f1f3f5;color:#333}
        .cf-panes{display:grid;grid-template-columns:1fr 1fr;gap:15px;flex:1}
        .cf-editors{display:flex;flex-direction:column;gap:12px}
        .cf-editor-block{display:flex;flex-direction:column}
        .cf-editor-block label{font-size:.8em;font-weight:700;color:#868e96;margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em}
        .cf-editor-block textarea{flex:1;min-height:110px;font-family:'Courier New',monospace;font-size:13px;padding:12px;border:2px solid #e0e0e0;border-radius:10px;resize:vertical;background:#1e1e24;color:#d4d4d4}
        .cf-editor-block textarea:focus{outline:none;border-color:#667eea}
        .cf-preview-wrap{display:flex;flex-direction:column}
        .cf-preview-wrap label{font-size:.8em;font-weight:700;color:#868e96;margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em}
        #cfFrame{flex:1;width:100%;border:2px solid #e0e0e0;border-radius:10px;background:#fff;min-height:400px}
        .description{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);margin-top:20px}
        .features{list-style:none;margin-top:20px}
        .features li{padding:10px 0;color:#555;display:flex;align-items:center;gap:10px}
        .features li:before{content:"✓";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}
        @media (max-width: 900px){.cf-panes{grid-template-columns:1fr}}
    </style>

    <?php $ui['tool_header']('codeflow'); ?>

    <div class="container">

        <div class="cf-wrap">
            <div class="cf-toolbar">
                <button class="cf-run" onclick="runCode()">▶ Run</button>
                <button class="cf-download" onclick="downloadHtml()">⬇️ Download as .html</button>
            </div>

            <div class="cf-panes">
                <div class="cf-editors">
                    <div class="cf-editor-block">
                        <label>HTML</label>
                        <textarea id="cfHtml">&lt;h1&gt;Hello, CodeFlow!&lt;/h1&gt;
&lt;p&gt;Edit the HTML, CSS, and JS panes, then hit Run.&lt;/p&gt;
&lt;button id="demoBtn"&gt;Click me&lt;/button&gt;</textarea>
                    </div>
                    <div class="cf-editor-block">
                        <label>CSS</label>
                        <textarea id="cfCss">body { font-family: sans-serif; padding: 20px; color: #333; }
button { padding: 8px 16px; border-radius: 6px; border: none; background: #667eea; color: #fff; cursor: pointer; }</textarea>
                    </div>
                    <div class="cf-editor-block">
                        <label>JavaScript</label>
                        <textarea id="cfJs">document.getElementById('demoBtn').addEventListener('click', function () {
  alert('Button clicked!');
});</textarea>
                    </div>
                </div>

                <div class="cf-preview-wrap">
                    <label>Live Preview</label>
                    <iframe id="cfFrame" sandbox="allow-scripts allow-modals"></iframe>
                </div>
            </div>
        </div>

        <div class="description">
            <h2 class="section-title" style="margin-bottom:15px;">✨ Features</h2>
            <ul class="features">
                <li>Separate HTML, CSS and JS editors</li>
                <li>Instant live preview in a sandboxed iframe</li>
                <li>Download your snippet as a single, ready-to-open HTML file</li>
                <li>Runs entirely in your browser — nothing is sent to a server</li>
            </ul>
        </div>
    </div>

    <script>
        function buildDocument() {
            const html = document.getElementById('cfHtml').value;
            const css = document.getElementById('cfCss').value;
            const js = document.getElementById('cfJs').value;
            return `<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><style>${css}</style></head>
<body>
${html}
<script>${js}<\/script>
</body>
</html>`;
        }

        function runCode() {
            const frame = document.getElementById('cfFrame');
            frame.srcdoc = buildDocument();
        }

        function downloadHtml() {
            const blob = new Blob([buildDocument()], { type: 'text/html' });
            const link = document.createElement('a');
            link.download = 'codeflow-snippet.html';
            link.href = URL.createObjectURL(blob);
            link.click();
        }

        runCode();
    </script>
<?php $this->stop(); ?>

