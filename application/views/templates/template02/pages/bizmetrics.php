<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'bizmetrics'; ?>


<?php $this->start('title'); ?>BizMetrics<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        .bm-wrap{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:30px;min-height:560px}
        .bm-toolbar{display:flex;flex-wrap:wrap;gap:15px;align-items:center;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #eee}
        .bm-toolbar button{width:auto;padding:9px 18px;border-radius:8px;border:2px solid #e0e0e0;background:#fff;color:#555;font-weight:500;cursor:pointer;font-size:.85em}
        .bm-toolbar button.active{background:#667eea;color:#fff;border-color:#667eea}
        .bm-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:25px}
        .bm-stat{background:#f8f9fa;border-radius:12px;padding:18px;text-align:center}
        .bm-stat .label{font-size:.78em;color:#868e96;text-transform:uppercase;letter-spacing:.04em;margin-bottom:6px}
        .bm-stat .value{font-size:1.4em;font-weight:700;color:#333}
        #bmCanvas{width:100%;height:380px;background:#fdfdfd;border-radius:14px;border:1px solid #eee}
        .bm-empty{text-align:center;color:#999;padding:100px 0}
        .description{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);margin-top:20px}
        .features{list-style:none;margin-top:20px}
        .features li{padding:10px 0;color:#555;display:flex;align-items:center;gap:10px}
        .features li:before{content:"✓";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}
        @media (max-width: 700px){.bm-stats{grid-template-columns:1fr 1fr}}
    </style>

    <?php $ui['tool_header']('bizmetrics'); ?>

    <div class="container">

        <div class="bm-wrap">
            <div class="bm-toolbar">
                <div>
                    <input type="file" id="bmFile" accept=".csv">
                </div>
                <button type="button" onclick="downloadSampleCSV()">Download Sample CSV</button>
                <button type="button" class="active" id="barBtn" onclick="setChartType('bar')">📊 Bar</button>
                <button type="button" id="lineBtn" onclick="setChartType('line')">📈 Line</button>
            </div>

            <div class="bm-stats">
                <div class="bm-stat"><div class="label">Total</div><div class="value" id="statSum">–</div></div>
                <div class="bm-stat"><div class="label">Average</div><div class="value" id="statAvg">–</div></div>
                <div class="bm-stat"><div class="label">Max</div><div class="value" id="statMax">–</div></div>
                <div class="bm-stat"><div class="label">Min</div><div class="value" id="statMin">–</div></div>
            </div>

            <canvas id="bmCanvas" width="1000" height="380"></canvas>
            <div class="bm-empty" id="bmEmpty">Upload a CSV file to see your chart</div>
        </div>

        <div class="description">
            <h2 class="section-title" style="margin-bottom:15px;">✨ Features</h2>
            <ul class="features">
                <li>Reads a simple two-column CSV: a label and a number</li>
                <li>Instant total, average, max, and min</li>
                <li>Switch between bar and line chart views</li>
                <li>All parsing and rendering happens locally — nothing is uploaded</li>
            </ul>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('bmCanvas');
        const ctx = canvas.getContext('2d');
        let rows = [];
        let chartType = 'bar';

        function parseCSV(text) {
            const lines = text.split(/\r?\n/).filter(l => l.trim().length);
            if (!lines.length) return [];
            const startIdx = /[a-zA-Z]/.test(lines[0].split(',')[1] || '') ? 1 : (isNaN(parseFloat(lines[0].split(',')[1])) ? 1 : 0);
            return lines.slice(startIdx).map(function (line) {
                const cells = line.split(',');
                return { label: (cells[0] || '').trim(), value: parseFloat(cells[1]) || 0 };
            });
        }

        document.getElementById('bmFile').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                rows = parseCSV(ev.target.result);
                if (!rows.length) {
                    alert('No data rows found in that CSV');
                    return;
                }
                document.getElementById('bmEmpty').style.display = 'none';
                canvas.style.display = 'block';
                renderStats();
                renderChart();
            };
            reader.readAsText(file);
        });

        function renderStats() {
            const values = rows.map(r => r.value);
            const sum = values.reduce((a, b) => a + b, 0);
            const avg = sum / values.length;
            document.getElementById('statSum').textContent = sum.toLocaleString();
            document.getElementById('statAvg').textContent = avg.toFixed(2);
            document.getElementById('statMax').textContent = Math.max(...values).toLocaleString();
            document.getElementById('statMin').textContent = Math.min(...values).toLocaleString();
        }

        function setChartType(type) {
            chartType = type;
            document.getElementById('barBtn').classList.toggle('active', type === 'bar');
            document.getElementById('lineBtn').classList.toggle('active', type === 'line');
            if (rows.length) renderChart();
        }

        function renderChart() {
            const W = canvas.width, H = canvas.height;
            const paddingLeft = 60, paddingBottom = 60, paddingTop = 20, paddingRight = 20;
            ctx.clearRect(0, 0, W, H);

            const values = rows.map(r => r.value);
            const maxVal = Math.max(...values, 1);
            const chartW = W - paddingLeft - paddingRight;
            const chartH = H - paddingTop - paddingBottom;

            // Axes
            ctx.strokeStyle = '#dee2e6';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(paddingLeft, paddingTop);
            ctx.lineTo(paddingLeft, H - paddingBottom);
            ctx.lineTo(W - paddingRight, H - paddingBottom);
            ctx.stroke();

            // Y-axis grid + labels
            ctx.fillStyle = '#868e96';
            ctx.font = '11px sans-serif';
            ctx.textAlign = 'right';
            const gridLines = 5;
            for (let i = 0; i <= gridLines; i++) {
                const y = H - paddingBottom - (chartH / gridLines) * i;
                const val = (maxVal / gridLines) * i;
                ctx.fillText(Math.round(val).toLocaleString(), paddingLeft - 10, y + 4);
                ctx.strokeStyle = '#f1f3f5';
                ctx.beginPath();
                ctx.moveTo(paddingLeft, y);
                ctx.lineTo(W - paddingRight, y);
                ctx.stroke();
            }

            const slotW = chartW / rows.length;

            if (chartType === 'bar') {
                rows.forEach(function (row, i) {
                    const barW = slotW * 0.6;
                    const barH = (row.value / maxVal) * chartH;
                    const x = paddingLeft + i * slotW + (slotW - barW) / 2;
                    const y = H - paddingBottom - barH;
                    ctx.fillStyle = '#667eea';
                    ctx.fillRect(x, y, barW, barH);
                });
            } else {
                ctx.strokeStyle = '#667eea';
                ctx.lineWidth = 2;
                ctx.beginPath();
                rows.forEach(function (row, i) {
                    const x = paddingLeft + i * slotW + slotW / 2;
                    const y = H - paddingBottom - (row.value / maxVal) * chartH;
                    if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
                });
                ctx.stroke();

                ctx.fillStyle = '#667eea';
                rows.forEach(function (row, i) {
                    const x = paddingLeft + i * slotW + slotW / 2;
                    const y = H - paddingBottom - (row.value / maxVal) * chartH;
                    ctx.beginPath();
                    ctx.arc(x, y, 4, 0, Math.PI * 2);
                    ctx.fill();
                });
            }

            // X labels
            ctx.fillStyle = '#495057';
            ctx.textAlign = 'center';
            ctx.font = '11px sans-serif';
            rows.forEach(function (row, i) {
                const x = paddingLeft + i * slotW + slotW / 2;
                const label = row.label.length > 10 ? row.label.slice(0, 9) + '…' : row.label;
                ctx.fillText(label, x, H - paddingBottom + 18);
            });
        }

        function downloadSampleCSV() {
            const sample = [
                'month,revenue',
                'Jan,42000',
                'Feb,38500',
                'Mar,51200',
                'Apr,47800',
                'May,60300',
                'Jun,55100'
            ].join('\n');
            const blob = new Blob([sample], { type: 'text/csv' });
            const link = document.createElement('a');
            link.download = 'bizmetrics-sample.csv';
            link.href = URL.createObjectURL(blob);
            link.click();
        }

        canvas.style.display = 'none';
    </script>
<?php $this->stop(); ?>

