<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'pdf-split'; ?>


<?php $this->start('title'); ?>Split PDF<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<style>
  .sp-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .sp-drop:hover,.sp-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .sp-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .sp-drop p{margin:0;color:var(--ps-muted)}
  .sp-file{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--ps-line);border-radius:12px}
  .sp-file > i{font-size:1.6rem;color:#be123c}
  .sp-file .name{font-weight:500;word-break:break-all}
  .sp-tabs{display:inline-flex;flex-wrap:wrap;border:1px solid var(--ps-line);border-radius:99px;padding:3px;background:var(--ps-soft)}
  .sp-tabs label{margin:0;cursor:pointer}
  .sp-tabs input{position:absolute;opacity:0;pointer-events:none}
  .sp-tabs span{display:block;padding:6px 14px;border-radius:99px;font-size:.9rem;font-weight:500;color:var(--ps-muted)}
  .sp-tabs input:checked + span{background:#fff;color:var(--ps-ink);box-shadow:var(--ps-shadow-sm)}
  .sp-tabs input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:1px}
  .sp-panel label.form-label{font-weight:500;font-size:.9rem;color:var(--ps-ink);margin-bottom:4px}
  .sp-plan{font-size:.9rem;border-radius:10px;padding:10px 12px;background:var(--ps-soft);color:var(--ps-text)}
  .sp-plan.is-bad{background:#fef2f2;color:#b91c1c}
  .sp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(92px,1fr));gap:12px;max-height:560px;overflow:auto;padding:4px}
  .sp-thumb{position:relative;border:2px solid var(--ps-line);border-radius:10px;background:#fff;padding:6px 6px 4px;text-align:center;cursor:default;transition:opacity .15s,border-color .15s}
  .sp-thumb .pg{display:block;aspect-ratio:var(--ar,0.707);background:var(--ps-soft);border-radius:4px;overflow:hidden}
  .sp-thumb canvas{display:block;width:100%;height:100%}
  .sp-thumb .num{display:block;font-size:.78rem;color:var(--ps-muted);margin-top:3px}
  .sp-thumb .tag{position:absolute;top:-8px;right:-6px;background:var(--c);color:#fff;font-size:.7rem;font-weight:600;border-radius:99px;padding:1px 7px;box-shadow:var(--ps-shadow-sm)}
  .sp-thumb.in{border-color:var(--c)}
  .sp-thumb.out{opacity:.4}
  .sp-picking .sp-thumb{cursor:pointer}
  .sp-picking .sp-thumb:hover{border-color:var(--ps-primary)}
  .sp-thumb:focus-visible{outline:2px solid var(--ps-primary);outline-offset:2px}
  .sp-results{display:flex;flex-direction:column;gap:8px}
  .sp-result{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--ps-line);border-radius:12px}
  .sp-result > i{color:#be123c;font-size:1.3rem}
  .sp-result .name{font-weight:500;word-break:break-all;line-height:1.3}
  .sp-result .meta{font-size:.85rem;color:var(--ps-muted)}
  .sp-progress{height:8px;background:var(--ps-line);border-radius:99px;overflow:hidden}
  .sp-progress > div{height:100%;width:0;background:var(--ps-grad, var(--ps-primary));transition:width .2s}
</style>

<?php $ui['tool_header']('pdf-split'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card p-4">
        <label class="sp-drop" id="spDrop" for="spInput">
          <i class="fas fa-file-pdf" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop a PDF here or click to choose</h2>
          <p>Your file is split in your browser and is never uploaded.</p>
          <input type="file" id="spInput" accept="application/pdf,.pdf" hidden>
        </label>

        <div id="spFileBox" hidden>
          <div class="sp-file">
            <i class="fas fa-file-pdf" aria-hidden="true"></i>
            <div class="flex-grow-1">
              <div class="name" id="spName"></div>
              <small class="text-muted" id="spMeta"></small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="spClear" aria-label="Remove file"><i class="fas fa-xmark" aria-hidden="true"></i></button>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-3">
            <h3 class="h6 mb-0">How to split</h3>
            <div class="sp-tabs" role="radiogroup" aria-label="How to split">
              <label><input type="radio" name="spMode" value="ranges" checked><span>Page ranges</span></label>
              <label><input type="radio" name="spMode" value="every"><span>Every N pages</span></label>
              <label><input type="radio" name="spMode" value="pick"><span>Pick pages</span></label>
            </div>
          </div>

          <div class="sp-panel" id="spPanelRanges">
            <label class="form-label" for="spRanges">Page ranges</label>
            <input type="text" class="form-control" id="spRanges" placeholder="e.g. 1-3, 5, 8-" autocomplete="off" spellcheck="false">
            <p class="small text-muted mt-1 mb-2">Separate ranges with commas. Each range becomes its own PDF. <code>8-</code> means page 8 to the end.</p>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="spMergeRanges">
              <label class="form-check-label" for="spMergeRanges">Put all ranges into one PDF</label>
            </div>
          </div>

          <div class="sp-panel" id="spPanelEvery" hidden>
            <label class="form-label" for="spEvery">Pages per file</label>
            <input type="number" class="form-control" id="spEvery" min="1" value="1" inputmode="numeric" style="max-width:160px">
            <p class="small text-muted mt-1 mb-0">Use 1 to save every page as its own PDF.</p>
          </div>

          <div class="sp-panel" id="spPanelPick" hidden>
            <p class="small text-muted mb-2">Click pages below to select them.</p>
            <div class="d-flex flex-wrap gap-2 mb-2">
              <button type="button" class="btn btn-sm btn-outline-secondary" data-pick="all">Select all</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" data-pick="odd">Odd pages</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" data-pick="even">Even pages</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" data-pick="none">Clear</button>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="spPickSeparate">
              <label class="form-check-label" for="spPickSeparate">Save each selected page as its own PDF</label>
            </div>
          </div>

          <div class="sp-plan mt-3" id="spPlan" aria-live="polite"></div>

          <button type="button" class="btn btn-primary btn-lg w-100 mt-3" id="spGo" disabled>
            <i class="fas fa-scissors" aria-hidden="true"></i> Split PDF
          </button>

          <div id="spWork" class="mt-3" hidden>
            <div class="d-flex justify-content-between small mb-1"><span id="spStatus">Working…</span><span id="spPct">0%</span></div>
            <div class="sp-progress"><div id="spBar"></div></div>
          </div>
        </div>

        <div id="spError" class="alert alert-danger mt-3 mb-0" hidden></div>

        <div id="spResult" class="mt-4" hidden>
          <h3 class="h6 mb-2" id="spResultTitle"></h3>
          <div class="sp-results" id="spResults"></div>
          <button type="button" class="btn btn-success btn-lg w-100 mt-3" id="spZip">
            <i class="fas fa-file-zipper" aria-hidden="true"></i> <span id="spZipText">Download all (ZIP)</span>
          </button>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose a PDF.</li>
          <li class="mb-2">Type page ranges, split every few pages, or click the pages you want.</li>
          <li class="mb-2">Click <strong>Split PDF</strong> and download each file, or all of them as a ZIP.</li>
        </ol>
        <h2 class="h5 mt-3">Examples</h2>
        <p class="text-muted mb-2"><code>1-3, 4-10</code> makes two PDFs: pages 1–3 and pages 4–10.</p>
        <p class="text-muted mb-2"><code>2, 5, 9</code> with <em>Put all ranges into one PDF</em> pulls out just those three pages.</p>
        <p class="text-muted mb-2"><code>10-1</code> keeps pages 1–10 in reverse order.</p>
        <p class="text-muted mb-0"><strong>Every N pages</strong> with 1 saves every page as a separate file.</p>
        <h2 class="h5 mt-3">Private by design</h2>
        <p class="text-muted mb-0">Splitting runs entirely in your browser with JavaScript. Your PDF never leaves your device, and the pages are copied as they are, with no loss of quality.</p>
      </div>
    </div>
  </div>

  <div class="card p-4 mt-4" id="spPagesCard" hidden>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 class="h5 mb-0">Pages</h2>
      <small class="text-muted">Numbers in the corner show which file each page goes into.</small>
    </div>
    <div class="sp-grid" id="spGrid"></div>
  </div>
</div>


<script>
(function () {
  pdfjsLib.GlobalWorkerOptions.workerSrc = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

  var COLORS = ["#5b50e6", "#0d9488", "#ea580c", "#be123c", "#0284c7", "#65a30d", "#9333ea", "#ca8a04"];
  var $ = function (id) { return document.getElementById(id); };

  // file: the chosen File; bytes: its contents; pageCount; thumbs: one element per page;
  // picked: page indexes selected in "Pick pages" mode; outputs: [{name, blob, url, pages}]
  var state = { file: null, bytes: null, pageCount: 0, pdfjs: null, thumbs: [], picked: new Set(), outputs: [], loadId: 0 };

  function fmt(bytes) {
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }
  function show(id, on) { $(id).hidden = !on; }
  function showError(msg) { $("spError").textContent = msg; show("spError", !!msg); }
  function setProgress(text, frac) {
    $("spStatus").textContent = text;
    var pct = Math.round(frac * 100) + "%";
    $("spPct").textContent = pct;
    $("spBar").style.width = pct;
  }
  function mode() { return document.querySelector('input[name="spMode"]:checked').value; }
  function baseName() { return state.file.name.replace(/\.pdf$/i, "") || "document"; }

  // ---- Turning the settings into output files -------------------------------
  // A plan is a list of groups; each group is the 0-based pages of one PDF, in order.

  function parseRanges(text, n) {
    var groups = [];
    var parts = text.split(",").map(function (s) { return s.trim(); }).filter(Boolean);
    if (!parts.length) throw new Error("Type the pages you want, for example 1-3, 5.");
    parts.forEach(function (part) {
      var m = /^(\d*)\s*[-–]\s*(\d*)$/.exec(part) || /^(\d+)$/.exec(part);
      if (!m || (m[1] === "" && m[2] === "")) throw new Error("“" + part + "” isn't a page or a range. Use something like 4 or 2-6.");
      var single = m.length === 2;
      var a = m[1] === "" ? 1 : parseInt(m[1], 10);
      var b = single ? a : (m[2] === "" ? n : parseInt(m[2], 10));
      [a, b].forEach(function (p) {
        if (p < 1 || p > n) throw new Error("Page " + p + " doesn't exist. This PDF has " + n + (n === 1 ? " page." : " pages."));
      });
      var g = [], step = a <= b ? 1 : -1;
      for (var p = a; p !== b + step; p += step) g.push(p - 1);
      groups.push(g);
    });
    return groups;
  }

  function buildPlan() {
    var n = state.pageCount, m = mode();
    if (m === "ranges") {
      var groups = parseRanges($("spRanges").value, n);
      return $("spMergeRanges").checked ? [[].concat.apply([], groups)] : groups;
    }
    if (m === "every") {
      var size = parseInt($("spEvery").value, 10);
      if (!(size >= 1)) throw new Error("Enter how many pages each file should have.");
      var out = [];
      for (var i = 0; i < n; i += size) {
        var g = [];
        for (var j = i; j < Math.min(n, i + size); j++) g.push(j);
        out.push(g);
      }
      return out;
    }
    var picked = Array.from(state.picked).sort(function (x, y) { return x - y; });
    if (!picked.length) throw new Error("Click the pages you want to keep.");
    return $("spPickSeparate").checked ? picked.map(function (p) { return [p]; }) : [picked];
  }

  function describe(g) {
    if (g.length === 1) return "page " + (g[0] + 1);
    var asc = g.every(function (p, i) { return i === 0 || p === g[i - 1] + 1; });
    var desc = g.every(function (p, i) { return i === 0 || p === g[i - 1] - 1; });
    if (asc || desc) return "pages " + (g[0] + 1) + "–" + (g[g.length - 1] + 1);
    return g.length + " pages";
  }

  // Re-check the plan after any change: summary text, button state, page badges.
  var plan = null;
  function update() {
    clearOutputs();
    if (!state.pageCount) return;
    var box = $("spPlan");
    try {
      plan = buildPlan();
      var files = plan.length, pages = plan.reduce(function (s, g) { return s + g.length; }, 0);
      box.textContent = files === 1
        ? "Will create 1 PDF with " + pages + (pages === 1 ? " page." : " pages.")
        : "Will create " + files + " PDFs (" + pages + " pages in total).";
      box.classList.remove("is-bad");
    } catch (err) {
      plan = null;
      box.textContent = err.message;
      box.classList.add("is-bad");
    }
    $("spGo").disabled = !plan;
    paintThumbs();
  }

  function paintThumbs() {
    var where = {};
    (plan || []).forEach(function (g, gi) {
      g.forEach(function (p) { if (!(p in where)) where[p] = gi; });
    });
    var multi = plan && plan.length > 1;
    $("spGrid").classList.toggle("sp-picking", mode() === "pick");
    state.thumbs.forEach(function (t, p) {
      var gi = where[p], inPlan = gi !== undefined;
      t.classList.toggle("in", inPlan);
      t.classList.toggle("out", !!plan && !inPlan);
      t.style.setProperty("--c", inPlan ? COLORS[gi % COLORS.length] : "var(--ps-line)");
      t.querySelector(".tag").hidden = !(inPlan && multi);
      t.querySelector(".tag").textContent = inPlan ? String(gi + 1) : "";
      if (mode() === "pick") t.setAttribute("aria-pressed", state.picked.has(p) ? "true" : "false");
      else t.removeAttribute("aria-pressed");
    });
  }

  // ---- Loading a PDF and its thumbnails --------------------------------------

  var observer = null, renderQueue = [], rendering = false;

  function queueRender(p) {
    renderQueue.push(p);
    if (!rendering) drainQueue();
  }

  // One page at a time, so a long PDF doesn't eat the device's memory.
  async function drainQueue() {
    rendering = true;
    var loadId = state.loadId;
    while (renderQueue.length && loadId === state.loadId) {
      var p = renderQueue.shift(), t = state.thumbs[p];
      try {
        var page = await state.pdfjs.getPage(p + 1);
        if (loadId !== state.loadId) break;
        var vp = page.getViewport({ scale: 1 });
        var scale = 180 / vp.width;
        var view = page.getViewport({ scale: scale });
        var canvas = document.createElement("canvas");
        canvas.width = Math.round(view.width); canvas.height = Math.round(view.height);
        await page.render({ canvasContext: canvas.getContext("2d"), viewport: view }).promise;
        if (loadId !== state.loadId) break;
        t.style.setProperty("--ar", (vp.width / vp.height).toFixed(4));
        t.querySelector(".pg").appendChild(canvas);
        page.cleanup();
      } catch (err) {
        console.error(err);
      }
    }
    rendering = false;
  }

  function buildGrid(n) {
    var grid = $("spGrid");
    grid.textContent = "";
    state.thumbs = [];
    if (observer) observer.disconnect();
    renderQueue = [];
    observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        observer.unobserve(e.target);
        queueRender(Number(e.target.dataset.page));
      });
    }, { root: grid, rootMargin: "200px" });

    for (var p = 0; p < n; p++) {
      var t = document.createElement("button");
      t.type = "button";
      t.className = "sp-thumb";
      t.dataset.page = p;
      t.setAttribute("aria-label", "Page " + (p + 1));
      t.innerHTML = '<span class="pg"></span><span class="num"></span><span class="tag" hidden></span>';
      t.querySelector(".num").textContent = p + 1;
      grid.appendChild(t);
      state.thumbs.push(t);
      observer.observe(t);
    }
  }

  function reset() {
    state.loadId++;
    if (state.pdfjs) { state.pdfjs.destroy(); state.pdfjs = null; }
    if (observer) observer.disconnect();
    clearOutputs();
    state.file = state.bytes = null;
    state.pageCount = 0;
    state.picked = new Set();
    state.thumbs = [];
    plan = null;
    $("spGrid").textContent = "";
    show("spFileBox", false);
    show("spPagesCard", false);
    show("spDrop", true);
  }

  async function openFile(file) {
    showError("");
    if (!file) return;
    if (!/\.pdf$/i.test(file.name) && file.type !== "application/pdf") {
      showError("Please choose a PDF file.");
      return;
    }
    reset();
    var loadId = state.loadId;
    try {
      var bytes = new Uint8Array(await file.arrayBuffer());
      // Loading with pdf-lib first catches encrypted and broken files early.
      var doc = await PDFLib.PDFDocument.load(bytes);
      // pdf.js transfers the buffer it is given to its worker, so pass a copy.
      var pdfjs = await pdfjsLib.getDocument({ data: bytes.slice() }).promise;
      if (loadId !== state.loadId) { pdfjs.destroy(); return; }
      state.file = file;
      state.bytes = bytes;
      state.pageCount = doc.getPageCount();
      state.pdfjs = pdfjs;
    } catch (err) {
      console.error(err);
      showError(/encrypt|password/i.test(String(err && (err.name + " " + err.message)))
        ? "This PDF is password-protected. Remove the password and try again."
        : "Sorry, we couldn't open this PDF. It may be damaged.");
      return;
    }

    $("spName").textContent = file.name;
    $("spMeta").textContent = state.pageCount + (state.pageCount === 1 ? " page" : " pages") + " · " + fmt(file.size);
    show("spDrop", false);
    show("spFileBox", true);
    show("spPagesCard", true);
    buildGrid(state.pageCount);
    update();
  }

  // ---- Splitting ---------------------------------------------------------------

  function clearOutputs() {
    state.outputs.forEach(function (o) { URL.revokeObjectURL(o.url); });
    state.outputs = [];
    $("spResults").textContent = "";
    show("spResult", false);
  }

  // report-p03.pdf, report-p01-05.pdf; zero-padded so the files sort in page order.
  function fileNameFor(g, i, total) {
    var pad = String(state.pageCount).length;
    function num(p) { return String(p + 1).padStart(pad, "0"); }
    var run = /^pages? /.test(describe(g)); // one page or consecutive pages
    var label = !run ? null : g.length === 1 ? "p" + num(g[0]) : "p" + num(g[0]) + "-" + num(g[g.length - 1]);
    return baseName() + "-" + (label || (total === 1 ? "selected" : "part" + (i + 1))) + ".pdf";
  }

  $("spGo").addEventListener("click", async function () {
    if (!plan) return;
    showError("");
    clearOutputs();
    var btn = this, groups = plan.slice();
    btn.disabled = true;
    show("spWork", true);
    try {
      var src = await PDFLib.PDFDocument.load(state.bytes);
      for (var i = 0; i < groups.length; i++) {
        setProgress("Creating file " + (i + 1) + " of " + groups.length + "…", i / groups.length);
        var out = await PDFLib.PDFDocument.create();
        var pages = await out.copyPages(src, groups[i]);
        pages.forEach(function (pg) { out.addPage(pg); });
        var blob = new Blob([await out.save()], { type: "application/pdf" });
        state.outputs.push({ name: fileNameFor(groups[i], i, groups.length), blob: blob,
                             url: URL.createObjectURL(blob), pages: groups[i] });
        // Let the progress bar paint between files.
        await new Promise(function (r) { setTimeout(r, 0); });
      }
      renderOutputs();
    } catch (err) {
      console.error(err);
      clearOutputs();
      showError("Sorry, we couldn't split this PDF. It may use features we don't support.");
    } finally {
      show("spWork", false);
      btn.disabled = !plan;
    }
  });

  function renderOutputs() {
    var list = $("spResults"), used = {};
    state.outputs.forEach(function (o) {
      var name = o.name, n = 1;
      while (used[name.toLowerCase()]) name = o.name.replace(/\.pdf$/, "-" + (++n) + ".pdf");
      used[name.toLowerCase()] = true;
      o.name = name;

      var row = document.createElement("div");
      row.className = "sp-result";
      row.innerHTML = '<i class="fas fa-file-pdf" aria-hidden="true"></i>' +
        '<div class="flex-grow-1"><div class="name"></div><div class="meta"></div></div>' +
        '<a class="btn btn-sm btn-success"><i class="fas fa-download" aria-hidden="true"></i> Download</a>';
      row.querySelector(".name").textContent = name;
      row.querySelector(".meta").textContent = describe(o.pages).replace(/^./, function (c) { return c.toUpperCase(); }) + " · " + fmt(o.blob.size);
      var a = row.querySelector("a");
      a.href = o.url;
      a.download = name;
      a.setAttribute("aria-label", "Download " + name);
      list.appendChild(row);
    });
    var n = state.outputs.length;
    $("spResultTitle").textContent = n === 1 ? "Your PDF is ready" : "Your " + n + " PDFs are ready";
    show("spZip", n > 1);
    show("spResult", true);
  }

  $("spZip").addEventListener("click", async function () {
    if (state.outputs.length < 2) return;
    var btn = this;
    btn.disabled = true;
    try {
      var zip = new JSZip();
      state.outputs.forEach(function (o) { zip.file(o.name, o.blob); });
      var blob = await zip.generateAsync({ type: "blob", compression: "STORE" });
      var url = URL.createObjectURL(blob), a = document.createElement("a");
      a.href = url;
      a.download = baseName() + "-split.zip";
      document.body.appendChild(a);
      a.click();
      a.remove();
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
    } catch (err) {
      console.error(err);
      showError("Sorry, we couldn't build the ZIP. Download the files one by one instead.");
    } finally {
      btn.disabled = false;
    }
  });

  // ---- Wiring ----------------------------------------------------------------

  var input = $("spInput"), drop = $("spDrop");
  input.addEventListener("change", function () { openFile(input.files[0]); input.value = ""; });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) { openFile(e.dataTransfer.files[0]); });
  $("spClear").addEventListener("click", function () { reset(); showError(""); });

  document.querySelectorAll('input[name="spMode"]').forEach(function (r) {
    r.addEventListener("change", function () {
      show("spPanelRanges", mode() === "ranges");
      show("spPanelEvery", mode() === "every");
      show("spPanelPick", mode() === "pick");
      update();
    });
  });
  ["spRanges", "spMergeRanges", "spEvery", "spPickSeparate"].forEach(function (id) {
    $(id).addEventListener("input", update);
    $(id).addEventListener("change", update);
  });

  $("spGrid").addEventListener("click", function (e) {
    var t = e.target.closest(".sp-thumb");
    if (!t || mode() !== "pick") return;
    var p = Number(t.dataset.page);
    if (state.picked.has(p)) state.picked.delete(p); else state.picked.add(p);
    update();
  });
  document.querySelectorAll("[data-pick]").forEach(function (b) {
    b.addEventListener("click", function () {
      var how = b.dataset.pick;
      state.picked = new Set();
      for (var p = 0; p < state.pageCount; p++) {
        if (how === "all" || (how === "odd" && p % 2 === 0) || (how === "even" && p % 2 === 1)) state.picked.add(p);
      }
      update();
    });
  });
})();
</script>
<?php $this->stop(); ?>

