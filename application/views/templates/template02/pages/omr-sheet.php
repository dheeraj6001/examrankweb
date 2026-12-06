<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'omr-sheet'; ?>


<?php $this->start('title'); ?>OMR Sheet Generator<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<style>
  .omr-form h3{font-size:.8rem;text-transform:uppercase;letter-spacing:.06em;color:var(--ps-muted);margin:22px 0 10px}
  .omr-form h3:first-child{margin-top:0}
  .omr-form label{font-size:.88rem;font-weight:500;color:var(--ps-text);margin-bottom:4px}
  .omr-colors{display:flex;gap:8px;flex-wrap:wrap}
  .omr-color{margin:0;cursor:pointer}
  .omr-color input{position:absolute;opacity:0;pointer-events:none}
  .omr-color span{display:flex;align-items:center;gap:6px;border:2px solid var(--ps-line);border-radius:99px;padding:5px 12px 5px 6px;font-size:.85rem}
  .omr-color span::before{content:"";width:16px;height:16px;border-radius:50%;background:var(--c)}
  .omr-color input:checked + span{border-color:var(--ps-primary);background:var(--ps-tint)}
  .omr-color input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:2px}
  .omr-summary{display:flex;gap:8px;flex-wrap:wrap}
  .omr-summary span{background:var(--ps-soft);border:1px solid var(--ps-line);border-radius:99px;padding:4px 12px;font-size:.85rem;color:var(--ps-text)}
  .omr-preview{background:var(--ps-soft);border-radius:var(--ps-radius);padding:16px;max-height:1100px;overflow:auto}
  .omr-page{background:#fff;box-shadow:var(--ps-shadow);margin:0 auto 16px;max-width:720px}
  .omr-page:last-child{margin-bottom:0}
  .omr-page svg{display:block;width:100%;height:auto}
  @media (min-width:992px){.omr-sticky{position:sticky;top:90px}}
</style>

<?php $ui['tool_header']('omr-sheet'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-4">
      <form class="card p-4 omr-form" id="omrForm" novalidate onsubmit="return false">
        <h3>Exam details</h3>
        <div class="mb-3">
          <label for="omrInstitute">Institute / school name</label>
          <input type="text" class="form-control" id="omrInstitute" name="institute" maxlength="70" placeholder="e.g. Bright Future Academy">
        </div>
        <div class="mb-3">
          <label for="omrTitle">Exam title</label>
          <input type="text" class="form-control" id="omrTitle" name="title" maxlength="70" value="OMR Answer Sheet">
        </div>

        <h3>Questions</h3>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label for="omrQuestions">Number of questions</label>
            <input type="number" class="form-control" id="omrQuestions" name="questions" min="1" max="200" value="100">
          </div>
          <div class="col-6">
            <label for="omrOptions">Options per question</label>
            <select class="form-select" id="omrOptions" name="options">
              <option value="2">2</option><option value="3">3</option>
              <option value="4" selected>4</option><option value="5">5</option><option value="6">6</option>
            </select>
          </div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label for="omrLabels">Option labels</label>
            <select class="form-select" id="omrLabels" name="labels">
              <option value="alpha" selected>A B C D</option>
              <option value="num">1 2 3 4</option>
            </select>
          </div>
          <div class="col-6">
            <label for="omrSize">Bubble size</label>
            <select class="form-select" id="omrSize" name="size">
              <option value="auto" selected>Auto (fit to page)</option>
              <option value="normal">Normal</option>
              <option value="compact">Compact</option>
            </select>
          </div>
        </div>

        <h3>Candidate section</h3>
        <div class="row g-2 mb-3">
          <div class="col-6">
            <label for="omrRoll">Roll number digits</label>
            <select class="form-select" id="omrRoll" name="roll">
              <option value="0">No bubbles</option>
              <option value="4">4</option><option value="5">5</option>
              <option value="6" selected>6</option><option value="7">7</option><option value="8">8</option>
              <option value="10">10</option><option value="12">12</option>
            </select>
          </div>
          <div class="col-6">
            <label for="omrBooklet">Booklet / set code</label>
            <select class="form-select" id="omrBooklet" name="booklet">
              <option value="0">None</option>
              <option value="2">A – B</option><option value="3">A – C</option>
              <option value="4" selected>A – D</option>
            </select>
          </div>
        </div>
        <div class="form-check mb-1">
          <input class="form-check-input" type="checkbox" id="omrInstructions" name="instructions" checked>
          <label class="form-check-label" for="omrInstructions">Print marking instructions</label>
        </div>

        <h3>Paper and colour</h3>
        <div class="mb-3">
          <label for="omrPaper">Paper size</label>
          <select class="form-select" id="omrPaper" name="paper">
            <option value="a4" selected>A4 (210 × 297 mm)</option>
            <option value="letter">US Letter (8.5 × 11 in)</option>
          </select>
        </div>
        <div class="omr-colors" role="radiogroup" aria-label="Bubble colour">
          <label class="omr-color"><input type="radio" name="color" value="#111827" checked><span style="--c:#111827">Black</span></label>
          <label class="omr-color"><input type="radio" name="color" value="#1d4ed8"><span style="--c:#1d4ed8">Blue</span></label>
          <label class="omr-color"><input type="radio" name="color" value="#dc2626"><span style="--c:#dc2626">Red</span></label>
          <label class="omr-color"><input type="radio" name="color" value="#047857"><span style="--c:#047857">Green</span></label>
        </div>

        <div class="d-grid gap-2 mt-4">
          <button type="button" class="btn btn-primary btn-lg" id="omrPdf"><i class="fas fa-download" aria-hidden="true"></i> Download PDF</button>
          <button type="button" class="btn btn-outline-secondary" id="omrPrint"><i class="fas fa-print" aria-hidden="true"></i> Print</button>
        </div>
        <p class="small text-muted mt-2 mb-0">The PDF uses a standard font for English text. For names in other scripts, use <strong>Print → Save as PDF</strong>.</p>
      </form>
    </div>

    <div class="col-lg-8">
      <div class="omr-sticky">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <h2 class="h5 mb-0">Preview</h2>
          <div class="omr-summary" id="omrSummary" aria-live="polite"></div>
        </div>
        <div class="omr-preview" id="omrPreview"></div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">
    <div class="col-lg-6">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3 mb-0">
          <li class="mb-2">Enter your institute name and exam title.</li>
          <li class="mb-2">Choose how many questions and options each question has (up to 200 questions, 2–6 options).</li>
          <li class="mb-2">Add roll number bubbles and a booklet code if your exam uses them.</li>
          <li class="mb-0">Download the PDF or print the sheet, then photocopy as many as you need.</li>
        </ol>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card p-4 h-100">
        <h2 class="h5">Questions</h2>
        <p class="text-muted mb-2"><strong>Will it work with my OMR scanner?</strong> Every page has four black corner marks for alignment, and the bubbles sit on a fixed grid. Print one test sheet and check it with your scanning software before printing in bulk.</p>
        <p class="text-muted mb-2"><strong>What if my questions don't fit on one page?</strong> With <em>Auto</em> bubble size, the sheet switches to smaller bubbles to fit one page. If that's still not enough, it continues on a second page with a name and roll number line.</p>
        <p class="text-muted mb-0"><strong>Is my data uploaded?</strong> No. The sheet is drawn in your browser, and nothing you type leaves your device.</p>
      </div>
    </div>
  </div>
</div>


<script>
(function () {
  "use strict";

  // ---- Settings -----------------------------------------------------------

  var PAPER = { a4: { w: 210, h: 297 }, letter: { w: 215.9, h: 279.4 } };
  // d: bubble diameter, gap: distance between option bubbles, row: row pitch (mm)
  var BUBBLE = {
    normal: { d: 4.8, gap: 6.4, row: 6.6, font: 6 },
    compact: { d: 4.0, gap: 5.3, row: 5.4, font: 5 }
  };
  var INK = "#111827";
  var STORE_KEY = "psofts_omr_v1";
  var form = document.getElementById("omrForm");

  function clamp(v, lo, hi, fallback) {
    v = parseInt(v, 10);
    return isNaN(v) ? fallback : Math.min(hi, Math.max(lo, v));
  }

  function readSettings() {
    var f = form.elements;
    return {
      institute: f.institute.value.trim(),
      title: f.title.value.trim(),
      questions: clamp(f.questions.value, 1, 200, 100),
      options: clamp(f.options.value, 2, 6, 4),
      labels: f.labels.value,
      size: f.size.value,
      roll: clamp(f.roll.value, 0, 12, 6),
      booklet: clamp(f.booklet.value, 0, 4, 4),
      instructions: f.instructions.checked,
      paper: PAPER[f.paper.value] ? f.paper.value : "a4",
      color: form.querySelector('input[name="color"]:checked').value
    };
  }

  function saveSettings(s) {
    try { localStorage.setItem(STORE_KEY, JSON.stringify(s)); } catch (e) {}
  }

  function restoreSettings() {
    var s;
    try { s = JSON.parse(localStorage.getItem(STORE_KEY) || "null"); } catch (e) { s = null; }
    if (!s) return;
    var f = form.elements;
    ["institute", "title", "questions", "options", "labels", "size", "roll", "booklet", "paper"].forEach(function (k) {
      if (s[k] !== undefined && f[k]) f[k].value = s[k];
    });
    if (typeof s.instructions === "boolean") f.instructions.checked = s.instructions;
    var c = form.querySelector('input[name="color"][value="' + s.color + '"]');
    if (c) c.checked = true;
  }

  // ---- Layout: settings -> pages of shapes, all in millimetres --------------
  // Shapes: rect {x,y,w,h,r,fill,stroke,lw}, circle {cx,cy,r,fill,stroke,lw},
  // line {x1,y1,x2,y2,stroke,lw}, text {x,y,s,size(pt),bold,align,color}.
  // The same list is drawn as SVG (preview, print) and with jsPDF (download).

  var PT = 0.3528; // 1pt in mm

  function tint(hex, amount) {
    var n = parseInt(hex.slice(1), 16), out = "#";
    [16, 8, 0].forEach(function (shift) {
      var c = (n >> shift) & 255;
      c = Math.round(c + (255 - c) * amount);
      out += ("0" + c.toString(16)).slice(-2);
    });
    return out;
  }

  function optionLabel(s, i) {
    return s.labels === "num" ? String(i + 1) : String.fromCharCode(65 + i);
  }

  // How many answer rows fit in `height`, with a small gap after every 5 rows.
  function rowsThatFit(height, b) {
    var r = 0;
    while ((r + 1) * b.row + Math.floor(r / 5) * 2.5 <= height) r++;
    return r;
  }

  function Page() { this.items = []; }
  Page.prototype.rect = function (o) { o.t = "rect"; this.items.push(o); };
  Page.prototype.circle = function (o) { o.t = "circle"; this.items.push(o); };
  Page.prototype.line = function (o) { o.t = "line"; this.items.push(o); };
  Page.prototype.text = function (x, y, s, size, opts) {
    opts = opts || {};
    this.items.push({ t: "text", x: x, y: y, s: s, size: size, bold: !!opts.bold,
                      align: opts.align || "left", color: opts.color || INK });
  };
  // Text centred vertically on y (used inside bubbles).
  Page.prototype.centerText = function (x, y, s, size, opts) {
    this.text(x, y + size * PT * 0.35, s, size, Object.assign({ align: "center" }, opts));
  };

  function layout(s) {
    var paper = PAPER[s.paper], W = paper.w, H = paper.h;
    var M = 10, MARK = 5;                // page margin, corner mark size
    var X0 = M + 8, X1 = W - M - 8;      // content edges, clear of the corner marks
    var BOTTOM = H - M - 7;              // answer area ends here; footer below
    var accent = s.color, shade = tint(accent, 0.9);
    var numW = s.questions >= 100 ? 8 : 7, colGap = 4;

    function newPage() {
      var p = new Page();
      [[M, M], [W - M - MARK, M], [M, H - M - MARK], [W - M - MARK, H - M - MARK]].forEach(function (xy) {
        p.rect({ x: xy[0], y: xy[1], w: MARK, h: MARK, fill: "#000000" });
      });
      return p;
    }

    function header(p, compact) {
      var y = M + 5, title = s.title || "OMR Answer Sheet";
      var mid = (X0 + X1) / 2;
      if (compact) {
        p.text(mid, y, [s.institute, title].filter(Boolean).join(" · "), 10, { bold: true, align: "center" });
        y += 7;
        // Name and roll number again, in case the pages get separated.
        p.text(X0, y, "Name", 7.5, { bold: true });
        p.line({ x1: X0 + 10, y1: y + 0.8, x2: mid + 20, y2: y + 0.8, stroke: INK, lw: 0.25 });
        p.text(mid + 25, y, "Roll No.", 7.5, { bold: true });
        p.line({ x1: mid + 38, y1: y + 0.8, x2: X1, y2: y + 0.8, stroke: INK, lw: 0.25 });
        return y + 5;
      }
      if (s.institute) {
        p.text(mid, y, s.institute, 14, { bold: true, align: "center" });
        y += 6.5;
        p.text(mid, y, title, 11, { align: "center" });
      } else {
        p.text(mid, y, title, 14, { bold: true, align: "center" });
      }
      y += 3;
      p.line({ x1: X0, y1: y, x2: X1, y2: y, stroke: INK, lw: 0.4 });
      return y + 4;
    }

    // Candidate details on the left, roll number + booklet bubbles on the right.
    function candidateBox(p, top) {
      var cell = 5.2, pitch = 4.3, br = 1.75;
      var gridCols = s.roll + (s.booklet ? 1 : 0);
      var gridW = gridCols ? s.roll * cell + (s.booklet ? cell + (s.roll ? 4 : 0) : 0) : 0;
      var gridH = gridCols ? 13 + 9 * pitch + 3 : 0;

      var fields = ["Candidate name", s.roll ? null : "Roll number", "Exam / subject", "Date",
                    "Candidate's signature", "Invigilator's signature"].filter(Boolean);
      var fcols = gridCols ? 1 : 2, fpitch = 10.5;
      var frows = Math.ceil(fields.length / fcols);
      var fieldsH = frows * fpitch;
      var boxH = Math.max(fieldsH, gridH) + 6;

      p.rect({ x: X0, y: top, w: X1 - X0, h: boxH, r: 2, stroke: INK, lw: 0.3 });

      var gx = X1 - 4 - gridW, gy = top + 3;
      var fx0 = X0 + 4, fx1 = gridCols ? gx - 8 : X1 - 4;
      var fw = (fx1 - fx0 - (fcols - 1) * 8) / fcols;
      fields.forEach(function (label, i) {
        var col = Math.floor(i / frows), row = i % frows;
        var x = fx0 + col * (fw + 8), y = top + 7 + row * fpitch;
        p.text(x, y, label, 7.5, { bold: true });
        p.line({ x1: x, y1: y + 5.5, x2: x + fw, y2: y + 5.5, stroke: INK, lw: 0.25 });
      });

      function bubbleColumn(x, values) {
        p.rect({ x: x, y: gy + 4.5, w: cell, h: 5.5, stroke: INK, lw: 0.25 });
        values.forEach(function (v, i) {
          var cx = x + cell / 2, cy = gy + 13 + i * pitch;
          p.circle({ cx: cx, cy: cy, r: br, stroke: accent, lw: 0.25 });
          p.centerText(cx, cy, v, 5, { color: accent });
        });
      }

      if (s.roll) {
        p.rect({ x: gx - 1, y: gy + 10.6, w: s.roll * cell + 2, h: gridH - 11, fill: shade });
        p.text(gx + s.roll * cell / 2, gy + 3, "ROLL NUMBER", 7, { bold: true, align: "center", color: accent });
        for (var d = 0; d < s.roll; d++) bubbleColumn(gx + d * cell, ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"]);
      }
      if (s.booklet) {
        var bx = gx + (s.roll ? s.roll * cell + 4 : 0);
        p.text(bx + cell / 2, gy + 3, "SET", 7, { bold: true, align: "center", color: accent });
        bubbleColumn(bx, ["A", "B", "C", "D"].slice(0, s.booklet));
      }
      return top + boxH;
    }

    function instructions(p, top) {
      var h = 21, x = X0 + 4;
      p.rect({ x: X0, y: top, w: X1 - X0, h: h, r: 2, stroke: INK, lw: 0.3 });
      p.text(x, top + 5, "INSTRUCTIONS", 7.5, { bold: true, color: accent });
      ["Use a black or blue ball-point pen only.",
       "Darken the bubble completely. Do not tick, cross or half-fill it.",
       "Do not fold, staple or make stray marks on this sheet."].forEach(function (line, i) {
        p.text(x, top + 9.5 + i * 3.8, "•  " + line, 7);
      });

      // Correct and wrong ways to mark, drawn on the right.
      var r = 2.1, cy = top + 13, ex = X1 - 4 - r;
      function bubble(cx) { p.circle({ cx: cx, cy: cy, r: r, stroke: accent, lw: 0.3 }); }
      var wrong = [ex - 3 * 6.5, ex - 2 * 6.5, ex - 6.5, ex];
      bubble(wrong[0]); p.line({ x1: wrong[0] - 1.2, y1: cy, x2: wrong[0] - 0.2, y2: cy + 1.1, stroke: INK, lw: 0.4 });
      p.line({ x1: wrong[0] - 0.2, y1: cy + 1.1, x2: wrong[0] + 1.4, y2: cy - 1.3, stroke: INK, lw: 0.4 });
      bubble(wrong[1]); p.line({ x1: wrong[1] - 1.2, y1: cy - 1.2, x2: wrong[1] + 1.2, y2: cy + 1.2, stroke: INK, lw: 0.4 });
      p.line({ x1: wrong[1] - 1.2, y1: cy + 1.2, x2: wrong[1] + 1.2, y2: cy - 1.2, stroke: INK, lw: 0.4 });
      bubble(wrong[2]); p.circle({ cx: wrong[2], cy: cy, r: 0.8, fill: INK });
      bubble(wrong[3]); p.line({ x1: wrong[3] - 1.4, y1: cy + 0.4, x2: wrong[3] + 1.4, y2: cy + 0.4, stroke: INK, lw: 0.5 });
      p.text((wrong[0] + wrong[3]) / 2, top + 7.5, "Wrong", 7, { bold: true, align: "center" });
      var okX = wrong[0] - 12;
      p.circle({ cx: okX, cy: cy, r: r, fill: INK, stroke: INK, lw: 0.3 });
      p.text(okX, top + 7.5, "Correct", 7, { bold: true, align: "center" });
      return top + h;
    }

    // Answer columns, filled top-to-bottom then left-to-right.
    function answers(p, top, first, count, b) {
      var areaTop = top + 3, areaH = BOTTOM - areaTop - 3;
      var colW = numW + s.options * b.gap + colGap;
      var cols = Math.max(1, Math.floor((X1 - X0 - 6 + colGap) / colW));
      var pitch = (X1 - X0 - 6) / cols;
      var fit = rowsThatFit(areaH, b);
      var rows = Math.min(fit, Math.ceil(Math.ceil(count / cols) / 5) * 5);
      var placed = Math.min(count, rows * cols);
      // Spread short sheets over the free height (up to 35% taller rows).
      var groups = Math.ceil(rows / 5);
      var rowH = Math.max(b.row, Math.min(b.row * 1.35, (areaH - (groups - 1) * 2.5) / rows));

      p.rect({ x: X0, y: top, w: X1 - X0, h: BOTTOM - top, r: 2, stroke: INK, lw: 0.3 });
      for (var i = 0; i < placed; i++) {
        var col = Math.floor(i / rows), row = i % rows;
        var x = X0 + 3 + col * pitch + (pitch - colW + colGap) / 2;
        var cy = areaTop + row * rowH + Math.floor(row / 5) * 2.5 + rowH / 2;
        if (Math.floor(row / 5) % 2 === 0) {
          p.rect({ x: x - 1, y: cy - rowH / 2, w: colW - colGap + 1, h: rowH, fill: shade });
        }
        p.text(x + numW - 1.5, cy + 8 * PT * 0.35, String(first + i), 8, { bold: true, align: "right" });
        for (var o = 0; o < s.options; o++) {
          var cx = x + numW + b.gap / 2 + o * b.gap;
          p.circle({ cx: cx, cy: cy, r: b.d / 2, fill: "#ffffff", stroke: accent, lw: 0.3 });
          p.centerText(cx, cy, optionLabel(s, o), b.font, { color: accent });
        }
      }
      return placed;
    }

    function build(b) {
      var pages = [], next = 1, left = s.questions;
      var p = newPage(), y = header(p, false);
      y = candidateBox(p, y) + 4;
      if (s.instructions) y = instructions(p, y) + 4;
      var placed = answers(p, y, next, left, b);
      pages.push(p); next += placed; left -= placed;
      while (left > 0) {
        p = newPage();
        placed = answers(p, header(p, true) + 2, next, left, b) || 1;
        pages.push(p); next += placed; left -= placed;
      }
      pages.forEach(function (pg, i) {
        pg.text((X0 + X1) / 2, H - M - 1.5,
                "Page " + (i + 1) + " of " + pages.length + "   ·   Do not fold, staple or tear this sheet", 6.5,
                { align: "center", color: "#6b7280" });
      });
      return pages;
    }

    var pages, used;
    if (s.size === "auto") {
      pages = build(BUBBLE.normal); used = "normal";
      if (pages.length > 1) {
        var small = build(BUBBLE.compact);
        if (small.length < pages.length) { pages = small; used = "compact"; }
      }
    } else {
      pages = build(BUBBLE[s.size] || BUBBLE.normal); used = s.size;
    }
    return { W: W, H: H, pages: pages, bubble: used };
  }

  // ---- Renderers ------------------------------------------------------------

  var SVG_NS = "http://www.w3.org/2000/svg";
  var ANCHOR = { left: "start", center: "middle", right: "end" };

  function toSvg(page, W, H) {
    var svg = document.createElementNS(SVG_NS, "svg");
    svg.setAttribute("xmlns", SVG_NS);
    svg.setAttribute("viewBox", "0 0 " + W + " " + H);
    svg.setAttribute("width", W + "mm");
    svg.setAttribute("height", H + "mm");
    svg.setAttribute("font-family", "Helvetica, Arial, sans-serif");
    function el(name, attrs) {
      var e = document.createElementNS(SVG_NS, name);
      for (var k in attrs) if (attrs[k] !== undefined) e.setAttribute(k, attrs[k]);
      svg.appendChild(e);
      return e;
    }
    el("rect", { x: 0, y: 0, width: W, height: H, fill: "#ffffff" });
    page.items.forEach(function (it) {
      var paint = { fill: it.fill || "none", stroke: it.stroke || "none", "stroke-width": it.lw };
      if (it.t === "rect") {
        el("rect", Object.assign({ x: it.x, y: it.y, width: it.w, height: it.h, rx: it.r }, paint));
      } else if (it.t === "circle") {
        el("circle", Object.assign({ cx: it.cx, cy: it.cy, r: it.r }, paint));
      } else if (it.t === "line") {
        el("line", { x1: it.x1, y1: it.y1, x2: it.x2, y2: it.y2, stroke: it.stroke, "stroke-width": it.lw });
      } else if (it.t === "text") {
        var t = el("text", { x: it.x, y: it.y, fill: it.color, "font-size": (it.size * PT).toFixed(3),
                             "font-weight": it.bold ? "bold" : undefined, "text-anchor": ANCHOR[it.align] });
        t.textContent = it.s;
      }
    });
    return svg;
  }

  function toPdf(result) {
    var jsPDF = window.jspdf && window.jspdf.jsPDF;
    if (!jsPDF) { alert("The PDF library didn't load. Check your connection, or use Print instead."); return null; }
    var doc = new jsPDF({ unit: "mm", format: [result.W, result.H], orientation: "portrait", compress: true });
    result.pages.forEach(function (page, i) {
      if (i) doc.addPage([result.W, result.H], "portrait");
      page.items.forEach(function (it) {
        var style = it.fill && it.stroke ? "FD" : it.fill ? "F" : "S";
        if (it.fill) doc.setFillColor(it.fill);
        if (it.stroke) { doc.setDrawColor(it.stroke); doc.setLineWidth(it.lw); }
        if (it.t === "rect") {
          if (it.r) doc.roundedRect(it.x, it.y, it.w, it.h, it.r, it.r, style);
          else doc.rect(it.x, it.y, it.w, it.h, style);
        } else if (it.t === "circle") {
          doc.circle(it.cx, it.cy, it.r, style);
        } else if (it.t === "line") {
          doc.line(it.x1, it.y1, it.x2, it.y2);
        } else if (it.t === "text") {
          doc.setFont("helvetica", it.bold ? "bold" : "normal");
          doc.setFontSize(it.size);
          doc.setTextColor(it.color);
          doc.text(it.s, it.x, it.y, { align: it.align });
        }
      });
    });
    return doc;
  }

  // ---- Page wiring ----------------------------------------------------------

  var preview = document.getElementById("omrPreview");
  var summary = document.getElementById("omrSummary");
  var current = null, timer = null;

  function fileName(s) {
    var base = (s.title || "omr-sheet").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "");
    return (base || "omr-sheet") + ".pdf";
  }

  function render() {
    var s = readSettings();
    current = { settings: s, result: layout(s) };
    saveSettings(s);
    preview.textContent = "";
    current.result.pages.forEach(function (page, i) {
      var wrap = document.createElement("div");
      wrap.className = "omr-page";
      var svg = toSvg(page, current.result.W, current.result.H);
      svg.setAttribute("role", "img");
      svg.setAttribute("aria-label", "OMR sheet page " + (i + 1));
      wrap.appendChild(svg);
      preview.appendChild(wrap);
    });
    var n = current.result.pages.length;
    summary.textContent = "";
    [s.questions + " question" + (s.questions > 1 ? "s" : ""),
     n + " page" + (n > 1 ? "s" : ""),
     (current.result.bubble === "compact" ? "Compact" : "Normal") + " bubbles"].forEach(function (txt) {
      var chip = document.createElement("span");
      chip.textContent = txt;
      summary.appendChild(chip);
    });
  }

  function schedule() {
    clearTimeout(timer);
    timer = setTimeout(render, 120);
  }

  document.getElementById("omrPdf").addEventListener("click", function () {
    render();
    var doc = toPdf(current.result);
    if (doc) doc.save(fileName(current.settings));
  });

  // Prints through a hidden frame holding only the sheet, sized to the paper.
  document.getElementById("omrPrint").addEventListener("click", function () {
    render();
    var r = current.result;
    var svgs = Array.prototype.map.call(preview.querySelectorAll("svg"), function (svg) { return svg.outerHTML; });
    var frame = document.createElement("iframe");
    frame.style.cssText = "position:fixed;right:0;bottom:0;width:0;height:0;border:0";
    frame.setAttribute("aria-hidden", "true");
    frame.srcdoc = "<!doctype html><html><head><meta charset='utf-8'><title>OMR sheet</title><style>" +
      "@page{size:" + r.W + "mm " + r.H + "mm;margin:0}html,body{margin:0}" +
      "svg{display:block;width:" + r.W + "mm;height:" + r.H + "mm;break-after:page}svg:last-child{break-after:auto}" +
      "</style></head><body>" + svgs.join("") + "</body></html>";
    frame.onload = function () {
      frame.contentWindow.focus();
      frame.contentWindow.print();
      setTimeout(function () { frame.remove(); }, 60000);
    };
    document.body.appendChild(frame);
  });

  form.addEventListener("input", schedule);
  form.addEventListener("change", schedule);
  restoreSettings();
  render();
})();
</script>
<?php $this->stop(); ?>

