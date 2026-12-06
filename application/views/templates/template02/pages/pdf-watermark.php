<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'pdf-watermark'; ?>


<?php $this->start('title'); ?>Watermark PDF<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
<style>
  .wm-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .wm-drop:hover,.wm-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .wm-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .wm-drop p{margin:0;color:var(--ps-muted)}
  .wm-file{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--ps-line);border-radius:12px}
  .wm-file > i{font-size:1.6rem;color:#7c3aed}
  .wm-file .name{font-weight:500;word-break:break-all}
  .wm-tabs{display:inline-flex;flex-wrap:wrap;border:1px solid var(--ps-line);border-radius:99px;padding:3px;background:var(--ps-soft)}
  .wm-tabs label{margin:0;cursor:pointer}
  .wm-tabs input{position:absolute;opacity:0;pointer-events:none}
  .wm-tabs span{display:block;padding:6px 14px;border-radius:99px;font-size:.9rem;font-weight:500;color:var(--ps-muted)}
  .wm-tabs input:checked + span{background:#fff;color:var(--ps-ink);box-shadow:var(--ps-shadow-sm)}
  .wm-tabs input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:1px}
  .wm-form label.form-label{font-weight:500;font-size:.9rem;color:var(--ps-ink);margin-bottom:4px}
  .wm-form .val{font-weight:400;color:var(--ps-muted)}
  .wm-chips{display:flex;flex-wrap:wrap;gap:6px}
  .wm-chips button{border:1px solid var(--ps-line);background:#fff;border-radius:99px;padding:3px 11px;font-size:.8rem;color:var(--ps-text)}
  .wm-chips button:hover{border-color:var(--ps-primary);color:var(--ps-primary)}
  .wm-pos{display:grid;grid-template-columns:repeat(3,34px);gap:4px}
  .wm-pos label{margin:0;cursor:pointer}
  .wm-pos input{position:absolute;opacity:0;pointer-events:none}
  .wm-pos span{display:block;width:34px;height:28px;border:1px solid var(--ps-line);border-radius:6px;background:var(--ps-soft);position:relative}
  .wm-pos span::after{content:"";position:absolute;inset:9px 12px;border-radius:2px;background:var(--ps-line)}
  .wm-pos input:checked + span{border-color:var(--ps-primary);background:var(--ps-tint)}
  .wm-pos input:checked + span::after{background:var(--ps-primary)}
  .wm-pos input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:1px}
  .wm-pos.is-off{opacity:.4;pointer-events:none}
  .wm-img{display:flex;align-items:center;gap:12px;padding:8px 10px;border:1px solid var(--ps-line);border-radius:12px}
  .wm-img img{width:48px;height:48px;object-fit:contain;background:repeating-conic-gradient(#eee 0 25%,#fff 0 50%) 0 0/12px 12px;border-radius:6px}
  .wm-preview{position:sticky;top:90px}
  .wm-canvas-wrap{background:var(--ps-soft);border-radius:10px;padding:12px;display:flex;justify-content:center;min-height:240px;align-items:center}
  .wm-canvas-wrap canvas{max-width:100%;height:auto;box-shadow:var(--ps-shadow-sm);background:#fff}
  .wm-note{font-size:.85rem;color:var(--ps-muted)}
  .wm-note.is-bad{color:#b91c1c}
  .wm-progress{height:8px;background:var(--ps-line);border-radius:99px;overflow:hidden}
  .wm-progress > div{height:100%;width:0;background:var(--ps-grad, var(--ps-primary));transition:width .2s}
  .wm-done{display:flex;align-items:center;gap:12px;padding:14px;border-radius:12px;background:#ecfdf5;color:#065f46}
  .wm-done i{font-size:1.5rem}
</style>

<?php $ui['tool_header']('pdf-watermark'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card p-4">
        <label class="wm-drop" id="wmDrop" for="wmInput">
          <i class="fas fa-file-pdf" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop a PDF here or click to choose</h2>
          <p>The watermark is added in your browser. Your file is never uploaded.</p>
          <input type="file" id="wmInput" accept="application/pdf,.pdf" hidden>
        </label>

        <div id="wmFileBox" class="wm-form" hidden>
          <div class="wm-file">
            <i class="fas fa-file-pdf" aria-hidden="true"></i>
            <div class="flex-grow-1">
              <div class="name" id="wmName"></div>
              <small class="text-muted" id="wmMeta"></small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="wmClear" aria-label="Remove file"><i class="fas fa-xmark" aria-hidden="true"></i></button>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-3">
            <h3 class="h6 mb-0">Watermark</h3>
            <div class="wm-tabs" role="radiogroup" aria-label="Watermark type">
              <label><input type="radio" name="wmKind" value="text" checked><span><i class="fas fa-font me-1" aria-hidden="true"></i>Text</span></label>
              <label><input type="radio" name="wmKind" value="image"><span><i class="fas fa-image me-1" aria-hidden="true"></i>Image or logo</span></label>
            </div>
          </div>

          <div id="wmTextPanel">
            <label class="form-label" for="wmText">Text</label>
            <input type="text" class="form-control" id="wmText" value="CONFIDENTIAL" maxlength="120" autocomplete="off">
            <div class="wm-chips mt-2" aria-label="Common watermarks">
              <button type="button" data-text="CONFIDENTIAL">CONFIDENTIAL</button>
              <button type="button" data-text="DRAFT">DRAFT</button>
              <button type="button" data-text="SAMPLE">SAMPLE</button>
              <button type="button" data-text="COPY">COPY</button>
              <button type="button" data-text="DO NOT COPY">DO NOT COPY</button>
              <button type="button" data-text="PAID">PAID</button>
            </div>
            <div class="row g-3 mt-1">
              <div class="col-sm-5">
                <label class="form-label" for="wmFont">Font</label>
                <select class="form-select" id="wmFont">
                  <option value="sans">Sans-serif (Helvetica)</option>
                  <option value="serif">Serif (Times)</option>
                  <option value="mono">Monospace (Courier)</option>
                </select>
              </div>
              <div class="col-sm-3 col-6">
                <label class="form-label" for="wmColor">Colour</label>
                <input type="color" class="form-control form-control-color w-100" id="wmColor" value="#dc2626">
              </div>
              <div class="col-sm-4 col-6 d-flex align-items-end">
                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" id="wmBold" checked>
                  <label class="form-check-label" for="wmBold">Bold</label>
                </div>
              </div>
            </div>
            <div class="mt-3">
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label" for="wmSize">Size <span class="val" id="wmSizeVal"></span></label>
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" id="wmAutoSize" checked>
                  <label class="form-check-label small" for="wmAutoSize">Fit to page</label>
                </div>
              </div>
              <input type="range" class="form-range" id="wmSize" min="8" max="200" value="60" disabled>
            </div>
            <p class="small text-muted mb-0" id="wmRasterNote" hidden>This text uses letters the standard PDF fonts don't have, so it's added as a sharp, high-resolution image.</p>
          </div>

          <div id="wmImagePanel" hidden>
            <div id="wmImgEmpty">
              <label class="btn btn-outline-primary w-100" for="wmImgInput"><i class="fas fa-upload me-1" aria-hidden="true"></i> Choose an image (PNG, JPG, WebP or SVG)</label>
              <p class="small text-muted mt-1 mb-0">A PNG with a transparent background looks best for logos.</p>
            </div>
            <div class="wm-img" id="wmImgBox" hidden>
              <img id="wmImgThumb" alt="">
              <div class="flex-grow-1 small"><div class="fw-medium text-break" id="wmImgName"></div><div class="text-muted" id="wmImgMeta"></div></div>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="wmImgClear" aria-label="Remove image"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            </div>
            <input type="file" id="wmImgInput" accept="image/png,image/jpeg,image/webp,image/svg+xml" hidden>
            <div class="mt-3">
              <label class="form-label" for="wmScale">Width <span class="val" id="wmScaleVal"></span></label>
              <input type="range" class="form-range" id="wmScale" min="5" max="100" value="40">
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-sm-6">
              <label class="form-label" for="wmOpacity">Opacity <span class="val" id="wmOpacityVal"></span></label>
              <input type="range" class="form-range" id="wmOpacity" min="5" max="100" value="25">
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="wmRotate">Rotation <span class="val" id="wmRotateVal"></span></label>
              <input type="range" class="form-range" id="wmRotate" min="-90" max="90" step="5" value="45">
              <div class="wm-chips">
                <button type="button" data-rot="45">Diagonal</button>
                <button type="button" data-rot="0">Straight</button>
                <button type="button" data-rot="-45">Other diagonal</button>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-4 mt-3">
            <div>
              <span class="form-label d-block" id="wmPosLabel">Position</span>
              <div class="wm-pos" id="wmPos" role="radiogroup" aria-labelledby="wmPosLabel">
                <label><input type="radio" name="wmPos" value="tl" aria-label="Top left"><span></span></label>
                <label><input type="radio" name="wmPos" value="tc" aria-label="Top centre"><span></span></label>
                <label><input type="radio" name="wmPos" value="tr" aria-label="Top right"><span></span></label>
                <label><input type="radio" name="wmPos" value="ml" aria-label="Middle left"><span></span></label>
                <label><input type="radio" name="wmPos" value="mc" aria-label="Centre" checked><span></span></label>
                <label><input type="radio" name="wmPos" value="mr" aria-label="Middle right"><span></span></label>
                <label><input type="radio" name="wmPos" value="bl" aria-label="Bottom left"><span></span></label>
                <label><input type="radio" name="wmPos" value="bc" aria-label="Bottom centre"><span></span></label>
                <label><input type="radio" name="wmPos" value="br" aria-label="Bottom right"><span></span></label>
              </div>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="wmTile">
                <label class="form-check-label" for="wmTile">Repeat across the page</label>
              </div>
            </div>
            <div class="flex-grow-1" style="min-width:200px">
              <label class="form-label" for="wmPages">Pages</label>
              <select class="form-select" id="wmPages">
                <option value="all">All pages</option>
                <option value="odd">Odd pages</option>
                <option value="even">Even pages</option>
                <option value="custom">Choose pages…</option>
              </select>
              <input type="text" class="form-control mt-2" id="wmRange" placeholder="e.g. 1-3, 5, 8-" autocomplete="off" spellcheck="false" hidden>
              <p class="small text-muted mt-1 mb-0" id="wmPagesNote"></p>
            </div>
          </div>

          <button type="button" class="btn btn-primary btn-lg w-100 mt-4" id="wmGo" disabled>
            <i class="fas fa-stamp" aria-hidden="true"></i> Add watermark
          </button>

          <div id="wmWork" class="mt-3" hidden>
            <div class="d-flex justify-content-between small mb-1"><span id="wmStatus">Working…</span><span id="wmPct">0%</span></div>
            <div class="wm-progress"><div id="wmBar"></div></div>
          </div>

          <div id="wmResult" class="mt-4" hidden>
            <div class="wm-done">
              <i class="fas fa-circle-check" aria-hidden="true"></i>
              <div><strong>Watermark added.</strong> <span id="wmResultMeta"></span></div>
            </div>
            <a class="btn btn-success btn-lg w-100 mt-3" id="wmDownload" download>
              <i class="fas fa-download" aria-hidden="true"></i> Download watermarked PDF
            </a>
          </div>
        </div>

        <div id="wmError" class="alert alert-danger mt-3 mb-0" role="alert" hidden></div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 wm-preview" id="wmPreviewCard" hidden>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h6 mb-0">Preview</h2>
          <div class="d-flex align-items-center gap-1">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="wmPrev" aria-label="Previous page"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
            <span class="small text-muted px-1" id="wmPageLabel" aria-live="polite"></span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="wmNext" aria-label="Next page"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="wm-canvas-wrap"><canvas id="wmCanvas" aria-label="Preview of the watermarked page"></canvas></div>
        <p class="wm-note mt-2 mb-0" id="wmPreviewNote">This is the real output for this page, so what you see is what you download.</p>
      </div>

      <div class="card p-4" id="wmHelp">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose a PDF.</li>
          <li class="mb-2">Type your watermark text, or choose a logo image.</li>
          <li class="mb-2">Set the size, opacity, angle and position, and pick which pages get it.</li>
          <li class="mb-2">Click <strong>Add watermark</strong> and download the result.</li>
        </ol>
        <h2 class="h5 mt-3">Good to know</h2>
        <p class="text-muted mb-2">Text watermarks are added as real text, so they stay sharp at any zoom. The document's own text stays selectable and searchable.</p>
        <p class="text-muted mb-2">Rotated pages are handled, so the watermark looks the same on portrait and landscape pages.</p>
        <p class="text-muted mb-0">Password-protected PDF? Remove the password first with <a href="<?= BASE_PATH ?>/pdf-unlock">Unlock PDF</a>.</p>
        <h2 class="h5 mt-3">Private by design</h2>
        <p class="text-muted mb-0">Everything runs in your browser. Your PDF and logo never leave your device.</p>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  pdfjsLib.GlobalWorkerOptions.workerSrc = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

  var MAX_BYTES = 200 * 1024 * 1024;
  var StandardFonts = PDFLib.StandardFonts;
  var FONTS = {
    sans:  [StandardFonts.Helvetica, StandardFonts.HelveticaBold, "Helvetica, Arial, sans-serif"],
    serif: [StandardFonts.TimesRoman, StandardFonts.TimesRomanBold, "'Times New Roman', Times, serif"],
    mono:  [StandardFonts.Courier, StandardFonts.CourierBold, "'Courier New', Courier, monospace"]
  };
  var RASTER_PX = 160;     // canvas font size for text the standard fonts can't encode
  var RASTER_LINE = 1.3;   // canvas height per font px, leaves room for accents and descenders
  var $ = function (id) { return document.getElementById(id); };

  // bytes: the original PDF; src: it loaded in pdf-lib (only read, never changed);
  // logo: {bytes, type: "png"|"jpg", width, height, name}
  var state = { file: null, bytes: null, src: null, pageCount: 0, previewPage: 0, logo: null, loadId: 0, renderId: 0, outUrl: null };

  function fmt(bytes) {
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }
  function show(id, on) { $(id).hidden = !on; }
  function showError(msg, html) {
    var box = $("wmError");
    if (html) box.innerHTML = msg; else box.textContent = msg;
    show("wmError", !!msg);
  }
  function radio(name) { return document.querySelector('input[name="' + name + '"]:checked').value; }
  function hexToRgb(hex) {
    var n = parseInt(hex.slice(1), 16);
    return PDFLib.rgb(((n >> 16) & 255) / 255, ((n >> 8) & 255) / 255, (n & 255) / 255);
  }

  // ---- Settings ----------------------------------------------------------------

  function settings() {
    return {
      kind: radio("wmKind"),
      text: $("wmText").value.trim(),
      font: $("wmFont").value,
      bold: $("wmBold").checked,
      color: $("wmColor").value,
      autoSize: $("wmAutoSize").checked,
      size: Number($("wmSize").value),
      scale: Number($("wmScale").value) / 100,
      opacity: Number($("wmOpacity").value) / 100,
      rotation: Number($("wmRotate").value),
      position: radio("wmPos"),
      tile: $("wmTile").checked
    };
  }

  function parseRanges(text, n) {
    var pages = [], seen = {};
    var parts = text.split(",").map(function (s) { return s.trim(); }).filter(Boolean);
    if (!parts.length) throw new Error("Type the pages to watermark, for example 1-3, 5.");
    parts.forEach(function (part) {
      var m = /^(\d*)\s*[-–]\s*(\d*)$/.exec(part) || /^(\d+)$/.exec(part);
      if (!m || (m[1] === "" && m[2] === "")) throw new Error("“" + part + "” isn't a page or a range. Use something like 4 or 2-6.");
      var a = m[1] === "" ? 1 : parseInt(m[1], 10);
      var b = m.length === 2 ? a : (m[2] === "" ? n : parseInt(m[2], 10));
      [a, b].forEach(function (p) {
        if (p < 1 || p > n) throw new Error("Page " + p + " doesn't exist. This PDF has " + n + (n === 1 ? " page." : " pages."));
      });
      for (var p = Math.min(a, b); p <= Math.max(a, b); p++) {
        if (!seen[p]) { seen[p] = true; pages.push(p - 1); }
      }
    });
    return pages.sort(function (x, y) { return x - y; });
  }

  // 0-based indexes of the pages that get the watermark.
  function targetPages() {
    var n = state.pageCount, mode = $("wmPages").value, out = [];
    if (mode === "custom") return parseRanges($("wmRange").value, n);
    for (var i = 0; i < n; i++) {
      if (mode === "all" || (mode === "odd" && i % 2 === 0) || (mode === "even" && i % 2 === 1)) out.push(i);
    }
    if (!out.length) throw new Error("This PDF has only 1 page, so there are no even pages.");
    return out;
  }

  // Why the watermark can't be made yet, or "" when it can.
  function problem(s) {
    if (s.kind === "text" && !s.text) return "Type the watermark text.";
    if (s.kind === "image" && !state.logo) return "Choose an image for the watermark.";
    return "";
  }

  // ---- Drawing -----------------------------------------------------------------
  // Everything is worked out in "visual" page space (what a viewer shows, after the
  // page's own /Rotate), then mapped back to the page's user space for drawing.

  function textRaster(s) {
    var canvas = document.createElement("canvas"), ctx = canvas.getContext("2d");
    var font = (s.bold ? "bold " : "") + RASTER_PX + "px " + FONTS[s.font][2];
    ctx.font = font;
    var w = Math.ceil(ctx.measureText(s.text).width) + Math.round(RASTER_PX * 0.2);
    canvas.width = w;
    canvas.height = Math.round(RASTER_PX * RASTER_LINE);
    ctx.font = font;
    ctx.fillStyle = s.color;
    ctx.textBaseline = "middle";
    ctx.textAlign = "center";
    ctx.fillText(s.text, w / 2, canvas.height / 2);
    var b64 = canvas.toDataURL("image/png").split(",")[1];
    return { bytes: Uint8Array.from(atob(b64), function (c) { return c.charCodeAt(0); }), width: w, height: canvas.height };
  }

  // Embeds what the watermark needs into doc. box(size) gives its width and height
  // in points for a font size (text) or a page width (images).
  async function prepare(doc, s) {
    if (s.kind === "image") {
      var img = state.logo.type === "jpg" ? await doc.embedJpg(state.logo.bytes) : await doc.embedPng(state.logo.bytes);
      var ratio = state.logo.width / state.logo.height;
      return { image: img, raster: false, box: function (pageW) { var w = pageW * s.scale; return { w: w, h: w / ratio }; } };
    }
    var font = await doc.embedFont(FONTS[s.font][s.bold ? 1 : 0]);
    try {
      font.encodeText(s.text);
      font.widthOfTextAtSize(s.text, 10);
    } catch (err) {
      // Hindi, Chinese, emoji…: the 14 standard PDF fonts only cover Latin-1, so
      // let the browser draw the text and embed it as a transparent PNG.
      var r = textRaster(s);
      var png = await doc.embedPng(r.bytes);
      return { image: png, raster: true, box: function (size) { return { w: size * r.width / RASTER_PX, h: size * r.height / RASTER_PX }; } };
    }
    return {
      font: font, raster: false,
      box: function (size) { return { w: font.widthOfTextAtSize(s.text, size), h: font.heightAtSize(size, { descender: false }) }; }
    };
  }

  // Size of the axis-aligned box around a w×h box turned by deg.
  function turned(w, h, deg) {
    var r = deg * Math.PI / 180, c = Math.abs(Math.cos(r)), sn = Math.abs(Math.sin(r));
    return { w: w * c + h * sn, h: w * sn + h * c };
  }

  // Text size that keeps the turned text inside a share of the page.
  function fitSize(asset, s, vw, vh) {
    var unit = asset.box(1), share = s.tile ? 0.3 : (s.position === "mc" ? 0.8 : 0.45);
    var t = turned(unit.w, unit.h, s.rotation);
    return Math.max(4, Math.min(vw * share / t.w, vh * share / t.h, 400));
  }

  // Centres (visual space) of every copy of the watermark on one page.
  function centres(vw, vh, bw, bh, s) {
    var t = turned(bw, bh, s.rotation), out = [];
    if (s.tile) {
      var gapX = Math.max(t.w * 0.6, 36), gapY = Math.max(t.h * 0.9, 36);
      var stepX = t.w + gapX, stepY = t.h + gapY, row = 0;
      for (var y = vh / 2 - Math.ceil(vh / stepY) * stepY; y <= vh + stepY; y += stepY, row++) {
        var shift = row % 2 ? stepX / 2 : 0;
        for (var x = vw / 2 - Math.ceil(vw / stepX) * stepX + shift; x <= vw + stepX; x += stepX) {
          if (x + t.w / 2 > 0 && x - t.w / 2 < vw && y + t.h / 2 > 0 && y - t.h / 2 < vh) out.push([x, y]);
        }
      }
      return out;
    }
    var m = Math.min(vw, vh) * 0.05;
    var col = s.position[1], rowPos = s.position[0];
    var cx = col === "l" ? m + t.w / 2 : col === "r" ? vw - m - t.w / 2 : vw / 2;
    var cy = rowPos === "t" ? vh - m - t.h / 2 : rowPos === "b" ? m + t.h / 2 : vh / 2;
    return [[cx, cy]];
  }

  function stampPage(page, asset, s) {
    var crop = page.getCropBox();
    var rot = ((page.getRotation().angle % 360) + 360) % 360;
    var sideways = rot === 90 || rot === 270;
    var vw = sideways ? crop.height : crop.width, vh = sideways ? crop.width : crop.height;

    var size = s.kind === "image" ? vw : (s.autoSize ? fitSize(asset, s, vw, vh) : s.size);
    var b = asset.box(size);
    var deg = s.rotation + rot, r = deg * Math.PI / 180, cos = Math.cos(r), sin = Math.sin(r);

    centres(vw, vh, b.w, b.h, s).forEach(function (c) {
      var vx = c[0], vy = c[1], x, y;
      if (rot === 90) { x = crop.width - vy; y = vx; }
      else if (rot === 180) { x = crop.width - vx; y = crop.height - vy; }
      else if (rot === 270) { x = vy; y = crop.height - vx; }
      else { x = vx; y = vy; }
      // pdf-lib turns text and images about their bottom-left corner, so step back
      // from the centre by half the turned box.
      var ox = crop.x + x - (b.w / 2 * cos - b.h / 2 * sin);
      var oy = crop.y + y - (b.w / 2 * sin + b.h / 2 * cos);
      var opts = { x: ox, y: oy, opacity: s.opacity, rotate: PDFLib.degrees(deg) };
      if (asset.font) {
        opts.size = size; opts.font = asset.font; opts.color = hexToRgb(s.color);
        page.drawText(s.text, opts);
      } else {
        opts.width = b.w; opts.height = b.h;
        page.drawImage(asset.image, opts);
      }
    });
    return size;
  }

  // ---- Preview -------------------------------------------------------------------

  var previewTimer = null;
  function schedulePreview() {
    clearTimeout(previewTimer);
    previewTimer = setTimeout(renderPreview, 150);
  }

  async function renderPreview() {
    if (!state.src) return;
    var id = ++state.renderId, s = settings(), p = state.previewPage, note = $("wmPreviewNote");
    $("wmPageLabel").textContent = "Page " + (p + 1) + " of " + state.pageCount;
    $("wmPrev").disabled = p === 0;
    $("wmNext").disabled = p >= state.pageCount - 1;

    var pages = null, issue = problem(s);
    try { pages = targetPages(); } catch (err) { issue = issue || err.message; }
    var stamped = !issue && pages.indexOf(p) !== -1;

    try {
      var doc = await PDFLib.PDFDocument.create();
      var copied = await doc.copyPages(state.src, [p]);
      doc.addPage(copied[0]);
      if (stamped) stampPage(copied[0], await prepare(doc, s), s);
      var bytes = await doc.save();
      if (id !== state.renderId) return;
      var pdf = await pdfjsLib.getDocument({ data: bytes }).promise;
      var pg = await pdf.getPage(1);
      var base = pg.getViewport({ scale: 1 });
      var wrapW = $("wmCanvas").parentElement.clientWidth - 24;
      var scale = Math.min(2.5, Math.max(0.2, wrapW / base.width)) * (window.devicePixelRatio || 1);
      var vp = pg.getViewport({ scale: scale });
      var off = document.createElement("canvas");
      off.width = Math.round(vp.width); off.height = Math.round(vp.height);
      await pg.render({ canvasContext: off.getContext("2d"), viewport: vp }).promise;
      pdf.destroy();
      if (id !== state.renderId) return;
      var canvas = $("wmCanvas");
      canvas.width = off.width; canvas.height = off.height;
      canvas.style.width = Math.round(vp.width / (window.devicePixelRatio || 1)) + "px";
      canvas.getContext("2d").drawImage(off, 0, 0);
    } catch (err) {
      console.error(err);
      if (id === state.renderId) { note.textContent = "Couldn't draw the preview of this page."; note.classList.add("is-bad"); }
      return;
    }
    note.classList.toggle("is-bad", !!issue);
    note.textContent = issue ? issue
      : stamped ? "This is the real output for this page, so what you see is what you download."
      : "This page won't get the watermark with the pages you've chosen.";
  }

  // Re-check everything after any change.
  function update() {
    clearResult();
    var s = settings();
    $("wmSizeVal").textContent = s.autoSize ? "(fits the page)" : s.size + " pt";
    $("wmSize").disabled = s.autoSize;
    $("wmScaleVal").textContent = Math.round(s.scale * 100) + "% of the page width";
    $("wmOpacityVal").textContent = Math.round(s.opacity * 100) + "%";
    $("wmRotateVal").textContent = s.rotation + "°";
    $("wmPos").classList.toggle("is-off", s.tile);
    show("wmTextPanel", s.kind === "text");
    show("wmImagePanel", s.kind === "image");
    show("wmRange", $("wmPages").value === "custom");

    var pagesNote = $("wmPagesNote"), issue = problem(s);
    try {
      var n = targetPages().length;
      pagesNote.textContent = n + " of " + state.pageCount + (state.pageCount === 1 ? " page" : " pages") + " will get the watermark.";
      pagesNote.classList.remove("text-danger");
    } catch (err) {
      issue = issue || err.message;
      pagesNote.textContent = err.message;
      pagesNote.classList.add("text-danger");
    }
    $("wmGo").disabled = !!issue || !state.src;
    schedulePreview();
  }

  // Shows the "added as an image" note once we know whether the text encodes.
  async function checkRaster() {
    var s = settings();
    if (s.kind !== "text" || !s.text) { show("wmRasterNote", false); return; }
    var doc = await PDFLib.PDFDocument.create();
    var asset = await prepare(doc, s);
    show("wmRasterNote", asset.raster);
  }

  // ---- Files -----------------------------------------------------------------------

  function clearResult() {
    if (state.outUrl) URL.revokeObjectURL(state.outUrl);
    state.outUrl = null;
    show("wmResult", false);
  }

  function reset() {
    state.loadId++;
    state.renderId++;
    clearResult();
    state.file = state.bytes = state.src = null;
    state.pageCount = 0;
    state.previewPage = 0;
    showError("");
    show("wmFileBox", false);
    show("wmPreviewCard", false);
    show("wmDrop", true);
    show("wmHelp", true);
  }

  async function openFile(file) {
    showError("");
    if (!file) return;
    if (!/\.pdf$/i.test(file.name) && file.type !== "application/pdf") { showError("Please choose a PDF file."); return; }
    if (file.size > MAX_BYTES) { showError("This PDF is larger than 200 MB."); return; }
    reset();
    var loadId = state.loadId;
    try {
      var bytes = new Uint8Array(await file.arrayBuffer());
      var src = await PDFLib.PDFDocument.load(bytes);
      if (loadId !== state.loadId) return;
      state.file = file;
      state.bytes = bytes;
      state.src = src;
      state.pageCount = src.getPageCount();
    } catch (err) {
      console.error(err);
      if (/encrypt|password/i.test(String(err && (err.name + " " + err.message)))) {
        showError('This PDF is password-protected. Remove the password with <a href="<?= BASE_PATH ?>/pdf-unlock">Unlock PDF</a>, then try again.', true);
      } else {
        showError("Sorry, we couldn't open this PDF. It may be damaged.");
      }
      return;
    }
    $("wmName").textContent = file.name;
    $("wmMeta").textContent = state.pageCount + (state.pageCount === 1 ? " page" : " pages") + " · " + fmt(file.size);
    show("wmDrop", false);
    show("wmFileBox", true);
    show("wmPreviewCard", true);
    show("wmHelp", false); // the sticky preview would slide under it
    update();
    checkRaster();
  }

  // PNG and JPG go in as they are; anything else the browser can draw becomes a PNG.
  async function openLogo(file) {
    showError("");
    if (!file) return;
    if (!/^image\//.test(file.type)) { showError("Please choose a PNG, JPG, WebP or SVG image."); return; }
    try {
      var url = URL.createObjectURL(file), img = new Image();
      img.src = url;
      await img.decode();
      var w = img.naturalWidth || 600, h = img.naturalHeight || 600, bytes, type;
      if (file.type === "image/png" || file.type === "image/jpeg") {
        bytes = new Uint8Array(await file.arrayBuffer());
        type = file.type === "image/png" ? "png" : "jpg";
      } else {
        var k = Math.max(1, 1200 / Math.max(w, h));
        var canvas = document.createElement("canvas");
        canvas.width = Math.round(w * k); canvas.height = Math.round(h * k);
        canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
        var b64 = canvas.toDataURL("image/png").split(",")[1];
        bytes = Uint8Array.from(atob(b64), function (c) { return c.charCodeAt(0); });
        type = "png"; w = canvas.width; h = canvas.height;
      }
      if (state.logo && state.logo.url) URL.revokeObjectURL(state.logo.url);
      state.logo = { bytes: bytes, type: type, width: w, height: h, name: file.name, url: url };
    } catch (err) {
      console.error(err);
      showError("Sorry, we couldn't read this image. Try a PNG or JPG.");
      return;
    }
    $("wmImgThumb").src = state.logo.url;
    $("wmImgName").textContent = file.name;
    $("wmImgMeta").textContent = state.logo.width + " × " + state.logo.height + " px · " + fmt(file.size);
    show("wmImgEmpty", false);
    show("wmImgBox", true);
    update();
  }

  // ---- Making the file ---------------------------------------------------------------

  $("wmGo").addEventListener("click", async function () {
    var s = settings(), pages;
    try { pages = targetPages(); } catch (err) { return; }
    if (problem(s)) return;
    var btn = this, loadId = state.loadId;
    btn.disabled = true;
    showError("");
    clearResult();
    show("wmWork", true);
    var setProgress = function (text, frac) {
      $("wmStatus").textContent = text;
      var pct = Math.round(frac * 100) + "%";
      $("wmPct").textContent = pct;
      $("wmBar").style.width = pct;
    };
    try {
      setProgress("Opening the PDF…", 0.02);
      var doc = await PDFLib.PDFDocument.load(state.bytes, { updateMetadata: false });
      var asset = await prepare(doc, s), all = doc.getPages();
      for (var i = 0; i < pages.length; i++) {
        stampPage(all[pages[i]], asset, s);
        if (i % 25 === 24) {
          setProgress("Adding the watermark… page " + (i + 1) + " of " + pages.length, 0.05 + 0.75 * (i + 1) / pages.length);
          await new Promise(function (r) { setTimeout(r, 0); });
          if (loadId !== state.loadId) return;
        }
      }
      setProgress("Saving…", 0.85);
      var out = await doc.save({ useObjectStreams: true });
      if (loadId !== state.loadId) return;
      setProgress("Done", 1);
      var blob = new Blob([out], { type: "application/pdf" });
      state.outUrl = URL.createObjectURL(blob);
      var link = $("wmDownload");
      link.href = state.outUrl;
      link.download = (state.file.name.replace(/\.pdf$/i, "") || "document") + "-watermarked.pdf";
      $("wmResultMeta").textContent = pages.length + (pages.length === 1 ? " page" : " pages") + " watermarked · " + fmt(blob.size);
      show("wmResult", true);
      link.focus();
    } catch (err) {
      console.error(err);
      showError("Sorry, something went wrong while adding the watermark. Please try again.");
    } finally {
      show("wmWork", false);
      btn.disabled = false;
    }
  });

  // ---- Wiring --------------------------------------------------------------------------

  var input = $("wmInput"), drop = $("wmDrop");
  input.addEventListener("change", function () { openFile(input.files[0]); input.value = ""; });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) { openFile(e.dataTransfer.files[0]); });
  $("wmClear").addEventListener("click", reset);

  $("wmImgInput").addEventListener("change", function () { openLogo(this.files[0]); this.value = ""; });
  $("wmImgClear").addEventListener("click", function () {
    if (state.logo && state.logo.url) URL.revokeObjectURL(state.logo.url);
    state.logo = null;
    show("wmImgBox", false);
    show("wmImgEmpty", true);
    update();
  });

  document.querySelectorAll("[data-text]").forEach(function (b) {
    b.addEventListener("click", function () { $("wmText").value = b.dataset.text; update(); checkRaster(); });
  });
  document.querySelectorAll("[data-rot]").forEach(function (b) {
    b.addEventListener("click", function () { $("wmRotate").value = b.dataset.rot; update(); });
  });
  $("wmFileBox").addEventListener("input", update);
  $("wmFileBox").addEventListener("change", function (e) {
    if (e.target.type === "file") return;
    update();
    if (e.target.id === "wmFont" || e.target.id === "wmBold" || e.target.name === "wmKind") checkRaster();
  });
  var rasterTimer = null;
  $("wmText").addEventListener("input", function () { clearTimeout(rasterTimer); rasterTimer = setTimeout(checkRaster, 200); });

  $("wmPrev").addEventListener("click", function () { if (state.previewPage > 0) { state.previewPage--; renderPreview(); } });
  $("wmNext").addEventListener("click", function () { if (state.previewPage < state.pageCount - 1) { state.previewPage++; renderPreview(); } });
  var resizeTimer = null;
  window.addEventListener("resize", function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(schedulePreview, 200); });
})();
</script>
<?php $this->stop(); ?>

