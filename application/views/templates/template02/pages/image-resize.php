<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'image-resize'; ?>


<?php $this->start('title'); ?>Image Resizer<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<style>
  .ir-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .ir-drop:hover,.ir-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .ir-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .ir-drop p{margin:0;color:var(--ps-muted)}
  .ir-tabs{display:inline-flex;border:1px solid var(--ps-line);border-radius:99px;padding:3px;background:var(--ps-soft)}
  .ir-tabs label{margin:0;cursor:pointer}
  .ir-tabs input{position:absolute;opacity:0;pointer-events:none}
  .ir-tabs span{display:block;padding:6px 16px;border-radius:99px;font-size:.9rem;font-weight:500;color:var(--ps-muted)}
  .ir-tabs input:checked + span{background:#fff;color:var(--ps-ink);box-shadow:var(--ps-shadow-sm)}
  .ir-tabs input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:1px}
  .ir-opts{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px}
  .ir-opts label,.ir-field label{font-weight:500;font-size:.9rem;color:var(--ps-ink);margin-bottom:4px;display:flex;justify-content:space-between}
  .ir-dims{display:grid;grid-template-columns:1fr auto 1fr;gap:8px;align-items:end}
  .ir-dims .x{padding-bottom:9px;color:var(--ps-muted)}
  .ir-list{display:flex;flex-direction:column;gap:10px}
  .ir-file{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--ps-line);border-radius:12px}
  .ir-file img{width:52px;height:52px;object-fit:cover;border-radius:8px;background:var(--ps-soft);flex:none}
  .ir-file .name{font-weight:500;word-break:break-all;line-height:1.3}
  .ir-file .meta{font-size:.85rem;color:var(--ps-muted)}
  .ir-file .meta b{color:#059669}
  .ir-file .meta .warn{color:#b45309}
  .ir-file .meta .err{color:#dc2626}
  .ir-progress{height:8px;background:var(--ps-line);border-radius:99px;overflow:hidden}
  .ir-progress > div{height:100%;width:0;background:var(--ps-grad, var(--ps-primary));transition:width .2s}
</style>

<?php $ui['tool_header']('image-resize'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card p-4">
        <label class="ir-drop" id="irDrop" for="irInput">
          <i class="fas fa-images" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop images here or click to choose</h2>
          <p>JPG, PNG or WebP. Your images are resized in your browser and are never uploaded.</p>
          <input type="file" id="irInput" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" multiple hidden>
        </label>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-3">
          <h3 class="h6 mb-0">Resize by</h3>
          <div class="ir-tabs" role="radiogroup" aria-label="Resize by">
            <label><input type="radio" name="irMode" value="px" checked><span>Pixels</span></label>
            <label><input type="radio" name="irMode" value="pct"><span>Percentage</span></label>
          </div>
        </div>

        <div id="irPx">
          <div class="ir-field mb-3">
            <label for="irPreset">Preset</label>
            <select class="form-select" id="irPreset">
              <option value="" selected>Custom size</option>
              <option value="413x531">Passport photo – 35 × 45 mm at 300 dpi (413 × 531)</option>
              <option value="600x600">Square profile photo (600 × 600)</option>
              <option value="1080x1080">Instagram post (1080 × 1080)</option>
              <option value="1080x1350">Instagram portrait (1080 × 1350)</option>
              <option value="1080x1920">Instagram / WhatsApp story (1080 × 1920)</option>
              <option value="1200x630">Facebook / LinkedIn link image (1200 × 630)</option>
              <option value="820x312">Facebook cover (820 × 312)</option>
              <option value="1500x500">X (Twitter) header (1500 × 500)</option>
              <option value="1280x720">YouTube thumbnail (1280 × 720)</option>
              <option value="1920x1080">Full HD (1920 × 1080)</option>
            </select>
          </div>
          <div class="ir-dims mb-3">
            <div class="ir-field">
              <label for="irW">Width (px)</label>
              <input type="number" class="form-control" id="irW" min="1" max="8000" placeholder="Auto" inputmode="numeric">
            </div>
            <span class="x" aria-hidden="true">×</span>
            <div class="ir-field">
              <label for="irH">Height (px)</label>
              <input type="number" class="form-control" id="irH" min="1" max="8000" placeholder="Auto" inputmode="numeric">
            </div>
          </div>
          <div class="ir-field">
            <label for="irFit">When both are set</label>
            <select class="form-select" id="irFit">
              <option value="contain" selected>Fit inside – keep proportions</option>
              <option value="cover">Crop to exact size – fill and trim edges</option>
              <option value="stretch">Stretch to exact size</option>
            </select>
          </div>
          <p class="small text-muted mt-2 mb-0">Leave width or height empty to scale the other side in proportion.</p>
        </div>

        <div id="irPct" hidden>
          <div class="ir-field">
            <label for="irScale"><span>Scale</span><span id="irScaleVal">50%</span></label>
            <input type="range" class="form-range" id="irScale" min="5" max="200" step="5" value="50">
          </div>
        </div>

        <h3 class="h6 mt-4 mb-2">Output</h3>
        <div class="ir-opts">
          <div>
            <label for="irFormat">Save as</label>
            <select class="form-select" id="irFormat">
              <option value="same" selected>Same as original</option>
              <option value="image/jpeg">JPG</option>
              <option value="image/webp">WebP</option>
              <option value="image/png">PNG</option>
            </select>
          </div>
          <div>
            <label for="irMaxKb">Max file size (KB)</label>
            <input type="number" class="form-control" id="irMaxKb" min="5" max="20000" placeholder="No limit" inputmode="numeric">
          </div>
        </div>
        <p class="small text-muted mt-2 mb-0">Use a max file size for upload forms that say things like “under 50 KB”. It works with JPG and WebP; PNG files can't be squeezed to a size.</p>

        <div id="irFilesBox" class="mt-4" hidden>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="h6 mb-0" id="irCount"></h3>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="irClear"><i class="fas fa-xmark" aria-hidden="true"></i> Clear all</button>
          </div>
          <div class="ir-list" id="irList"></div>
        </div>

        <button type="button" class="btn btn-primary btn-lg w-100 mt-4" id="irGo" disabled>
          <i class="fas fa-crop-simple" aria-hidden="true"></i> Resize images
        </button>

        <div id="irWork" class="mt-3" hidden>
          <div class="d-flex justify-content-between small mb-1"><span id="irStatus">Working…</span><span id="irPctDone">0%</span></div>
          <div class="ir-progress"><div id="irBar"></div></div>
        </div>

        <div id="irError" class="alert alert-danger mt-3 mb-0" hidden></div>

        <div id="irResult" class="mt-4" hidden>
          <button type="button" class="btn btn-success btn-lg w-100" id="irDownloadAll">
            <i class="fas fa-download" aria-hidden="true"></i> <span id="irDownloadAllText">Download</span>
          </button>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose one or more images (up to 30 at a time).</li>
          <li class="mb-2">Pick a preset, type a width and height, or scale by a percentage.</li>
          <li class="mb-2">Click <strong>Resize images</strong> and download them one by one or all together as a ZIP.</li>
        </ol>
        <h2 class="h5 mt-3">Fit, crop or stretch?</h2>
        <p class="text-muted mb-2"><strong>Fit inside</strong> keeps the whole picture and its proportions. The result is at most the size you typed, so one side may come out smaller.</p>
        <p class="text-muted mb-2"><strong>Crop to exact size</strong> gives exactly the size you typed by trimming the edges. Use it for profile photos, thumbnails and social posts.</p>
        <p class="text-muted mb-0"><strong>Stretch</strong> gives the exact size without trimming, but the picture may look squashed.</p>
        <h2 class="h5 mt-3">Private by design</h2>
        <p class="text-muted mb-0">Resizing runs entirely in your browser with JavaScript. Your images never leave your device.</p>
      </div>
    </div>
  </div>
</div>


<script>
(function () {
  var MAX_FILES = 30, MAX_SIDE = 8000;
  var TYPES = { "image/jpeg": "jpg", "image/png": "png", "image/webp": "webp" };

  var $ = function (id) { return document.getElementById(id); };
  var input = $("irInput"), drop = $("irDrop"), goBtn = $("irGo"), list = $("irList");
  // items: { file, url, w, h, row, meta, dl, blob, outName, outUrl }
  var items = [];

  function fmt(bytes) {
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }

  function show(id, on) { $(id).hidden = !on; }

  function showError(msg) {
    $("irError").textContent = msg;
    show("irError", !!msg);
  }

  function setProgress(text, frac) {
    $("irStatus").textContent = text;
    var pct = Math.round(frac * 100) + "%";
    $("irPctDone").textContent = pct;
    $("irBar").style.width = pct;
  }

  function typeOf(f) {
    if (TYPES[f.type]) return f.type;
    if (/\.jpe?g$/i.test(f.name)) return "image/jpeg";
    if (/\.png$/i.test(f.name)) return "image/png";
    if (/\.webp$/i.test(f.name)) return "image/webp";
    return null;
  }

  function loadImage(url) {
    return new Promise(function (resolve, reject) {
      var img = new Image();
      img.onload = function () { resolve(img); };
      img.onerror = function () { reject(new Error("decode failed")); };
      img.src = url;
    });
  }

  function toBlob(canvas, type, quality) {
    return new Promise(function (resolve) { canvas.toBlob(resolve, type, quality); });
  }

  function baseMeta(it) {
    return (it.w ? it.w + " × " + it.h + " · " : "") + fmt(it.file.size);
  }

  // ---- File list ------------------------------------------------------------

  function clearOutput(it) {
    if (it.outUrl) URL.revokeObjectURL(it.outUrl);
    it.blob = it.outUrl = it.outName = null;
    it.dl.hidden = true;
    it.meta.textContent = baseMeta(it);
  }

  // Settings or files changed: earlier results no longer match.
  function resetResults() {
    items.forEach(clearOutput);
    show("irResult", false);
  }

  function refresh() {
    show("irFilesBox", items.length > 0);
    $("irCount").textContent = items.length + (items.length === 1 ? " image" : " images");
    goBtn.disabled = items.length === 0;
  }

  function removeItem(it) {
    URL.revokeObjectURL(it.url);
    if (it.outUrl) URL.revokeObjectURL(it.outUrl);
    it.row.remove();
    items.splice(items.indexOf(it), 1);
    show("irResult", false);
    refresh();
  }

  function addFiles(files) {
    showError("");
    var skipped = 0, over = false;
    Array.prototype.forEach.call(files, function (f) {
      if (!typeOf(f)) { skipped++; return; }
      if (items.length >= MAX_FILES) { over = true; return; }

      var it = { file: f, url: URL.createObjectURL(f), w: 0, h: 0 };
      var row = document.createElement("div");
      row.className = "ir-file";
      row.innerHTML =
        '<img alt="">' +
        '<div class="flex-grow-1"><div class="name"></div><div class="meta"></div></div>' +
        '<a class="btn btn-sm btn-success" hidden aria-label="Download"><i class="fas fa-download" aria-hidden="true"></i></a>' +
        '<button type="button" class="btn btn-sm btn-outline-secondary" aria-label="Remove image"><i class="fas fa-xmark" aria-hidden="true"></i></button>';
      row.querySelector("img").src = it.url;
      row.querySelector(".name").textContent = f.name;
      it.row = row;
      it.meta = row.querySelector(".meta");
      it.dl = row.querySelector("a");
      it.meta.textContent = baseMeta(it);
      row.querySelector("button").addEventListener("click", function () { removeItem(it); });
      list.appendChild(row);
      items.push(it);
      // Show the original dimensions once the browser has read them.
      loadImage(it.url).then(function (img) {
        it.w = img.naturalWidth; it.h = img.naturalHeight;
        if (!it.blob) it.meta.textContent = baseMeta(it);
      }, function () {});
    });

    if (over) showError("You can resize up to " + MAX_FILES + " images at a time. The extra files were skipped.");
    else if (skipped) showError(skipped === 1 ? "One file was skipped because it isn't a JPG, PNG or WebP image." : skipped + " files were skipped because they aren't JPG, PNG or WebP images.");
    show("irResult", false);
    refresh();
  }

  input.addEventListener("change", function () { addFiles(input.files); input.value = ""; });
  $("irClear").addEventListener("click", function () {
    items.slice().forEach(removeItem);
    showError("");
  });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) {
    if (e.dataTransfer.files.length) addFiles(e.dataTransfer.files);
  });

  // ---- Settings -------------------------------------------------------------

  function mode() { return document.querySelector('input[name="irMode"]:checked').value; }

  document.querySelectorAll('input[name="irMode"]').forEach(function (r) {
    r.addEventListener("change", function () {
      show("irPx", mode() === "px");
      show("irPct", mode() === "pct");
      resetResults();
    });
  });

  // A preset fills in both sides and crops to them; typing a size goes back to Custom.
  $("irPreset").addEventListener("change", function () {
    if (this.value) {
      var wh = this.value.split("x");
      $("irW").value = wh[0];
      $("irH").value = wh[1];
      $("irFit").value = "cover";
    }
    resetResults();
  });
  ["irW", "irH"].forEach(function (id) {
    $(id).addEventListener("input", function () { $("irPreset").value = ""; resetResults(); });
  });
  $("irScale").addEventListener("input", function () {
    $("irScaleVal").textContent = this.value + "%";
    resetResults();
  });
  ["irFit", "irFormat", "irMaxKb"].forEach(function (id) {
    $(id).addEventListener("input", resetResults);
    $(id).addEventListener("change", resetResults);
  });

  function readOpts() {
    function num(id) { var v = parseInt($(id).value, 10); return v > 0 ? v : 0; }
    return {
      mode: mode(),
      w: Math.min(num("irW"), MAX_SIDE),
      h: Math.min(num("irH"), MAX_SIDE),
      fit: $("irFit").value,
      scale: Number($("irScale").value) / 100,
      format: $("irFormat").value,
      maxBytes: num("irMaxKb") * 1024
    };
  }

  // ---- Resizing ---------------------------------------------------------------

  // Output size and the part of the source to draw: {tw, th, sx, sy, sw, sh}.
  function plan(iw, ih, o) {
    var tw, th, sx = 0, sy = 0, sw = iw, sh = ih;
    if (o.mode === "pct") {
      tw = iw * o.scale; th = ih * o.scale;
    } else if (o.w && o.h) {
      if (o.fit === "stretch") {
        tw = o.w; th = o.h;
      } else if (o.fit === "cover") {
        tw = o.w; th = o.h;
        var k = Math.max(tw / iw, th / ih);
        sw = tw / k; sh = th / k;
        sx = (iw - sw) / 2; sy = (ih - sh) / 2;
      } else {
        var c = Math.min(o.w / iw, o.h / ih);
        tw = iw * c; th = ih * c;
      }
    } else if (o.w) {
      tw = o.w; th = ih * o.w / iw;
    } else if (o.h) {
      th = o.h; tw = iw * o.h / ih;
    } else {
      tw = iw; th = ih;
    }
    // Keep within what a browser canvas can safely hold.
    var cap = Math.min(1, MAX_SIDE / Math.max(tw, th));
    return { tw: Math.max(1, Math.round(tw * cap)), th: Math.max(1, Math.round(th * cap)),
             sx: sx, sy: sy, sw: sw, sh: sh };
  }

  // Large reductions are done in halving steps, which looks much smoother
  // than a single jump in most browsers.
  function draw(img, p) {
    var src = img, sx = p.sx, sy = p.sy, sw = p.sw, sh = p.sh, tmp = null;
    while (sw / 2 >= p.tw && sh / 2 >= p.th) {
      var step = document.createElement("canvas");
      step.width = Math.round(sw / 2); step.height = Math.round(sh / 2);
      var sctx = step.getContext("2d");
      sctx.imageSmoothingQuality = "high";
      sctx.drawImage(src, sx, sy, sw, sh, 0, 0, step.width, step.height);
      if (tmp) tmp.width = tmp.height = 0;
      src = tmp = step; sx = 0; sy = 0; sw = step.width; sh = step.height;
    }
    var out = document.createElement("canvas");
    out.width = p.tw; out.height = p.th;
    var ctx = out.getContext("2d");
    ctx.imageSmoothingQuality = "high";
    ctx.drawImage(src, sx, sy, sw, sh, 0, 0, p.tw, p.th);
    if (tmp) tmp.width = tmp.height = 0;
    return out;
  }

  function flatten(canvas) { // JPG has no transparency: put it on white
    var flat = document.createElement("canvas");
    flat.width = canvas.width; flat.height = canvas.height;
    var ctx = flat.getContext("2d");
    ctx.fillStyle = "#fff";
    ctx.fillRect(0, 0, flat.width, flat.height);
    ctx.drawImage(canvas, 0, 0);
    return flat;
  }

  // The best quality that comes in under maxBytes, found by halving the range.
  async function encodeUnder(canvas, type, maxBytes) {
    var best = null, lo = 0.05, hi = 0.95;
    var first = await toBlob(canvas, type, hi);
    if (!first || first.size <= maxBytes) return { blob: first, fits: true };
    for (var i = 0; i < 7; i++) {
      var q = (lo + hi) / 2;
      var b = await toBlob(canvas, type, q);
      if (b.size <= maxBytes) { best = b; lo = q; } else { hi = q; }
    }
    if (best) return { blob: best, fits: true };
    return { blob: await toBlob(canvas, type, 0.05), fits: false };
  }

  async function resizeOne(it, o) {
    var srcType = typeOf(it.file);
    var outType = o.format === "same" ? srcType : o.format;
    var img = await loadImage(it.url);
    var p = plan(img.naturalWidth, img.naturalHeight, o);
    var canvas = draw(img, p);
    if (outType === "image/jpeg") canvas = flatten(canvas);

    var res;
    if (o.maxBytes && outType !== "image/png") {
      res = await encodeUnder(canvas, outType, o.maxBytes);
    } else {
      res = { blob: await toBlob(canvas, outType, 0.92), fits: true };
    }
    // Browsers that can't encode WebP hand back a PNG instead; use JPG there.
    if (res.blob && outType === "image/webp" && res.blob.type !== "image/webp") {
      outType = "image/jpeg";
      canvas = flatten(canvas);
      res = o.maxBytes ? await encodeUnder(canvas, outType, o.maxBytes)
                       : { blob: await toBlob(canvas, outType, 0.92), fits: true };
    }
    canvas.width = canvas.height = 0;
    if (!res.blob) throw new Error("encode failed");
    if (o.maxBytes && outType === "image/png") res.fits = res.blob.size <= o.maxBytes;

    var base = it.file.name.replace(/\.[^.]+$/, "");
    return { blob: res.blob, fits: res.fits, w: p.tw, h: p.th,
             name: base + "-" + p.tw + "x" + p.th + "." + TYPES[outType] };
  }

  function uniqueName(name, used) {
    var out = name, n = 1;
    while (used[out.toLowerCase()]) out = name.replace(/(\.[^.]+)$/, "-" + (++n) + "$1");
    used[out.toLowerCase()] = true;
    return out;
  }

  function save(blob, name) {
    var url = URL.createObjectURL(blob);
    var a = document.createElement("a");
    a.href = url;
    a.download = name;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  goBtn.addEventListener("click", async function () {
    if (!items.length) return;
    showError("");
    resetResults();
    var o = readOpts();
    goBtn.disabled = true;
    show("irWork", true);

    var failed = 0, overSize = 0, overPng = false, used = {};
    for (var i = 0; i < items.length; i++) {
      var it = items[i];
      setProgress("Resizing image " + (i + 1) + " of " + items.length + "…", i / items.length);
      try {
        var res = await resizeOne(it, o);
        it.blob = res.blob;
        it.outName = uniqueName(res.name, used);
        it.outUrl = URL.createObjectURL(res.blob);
        it.dl.href = it.outUrl;
        it.dl.download = it.outName;
        it.dl.hidden = false;

        it.meta.textContent = baseMeta(it) + " → ";
        var tag = document.createElement("b");
        tag.textContent = res.w + " × " + res.h + " · " + fmt(res.blob.size);
        it.meta.appendChild(tag);
        if (res.fits === false) {
          overSize++;
          if (res.blob.type === "image/png") overPng = true;
          var warn = document.createElement("span");
          warn.className = "warn";
          warn.textContent = " (over the size limit)";
          it.meta.appendChild(warn);
        }
      } catch (err) {
        console.error(err);
        failed++;
        it.meta.textContent = baseMeta(it) + " ";
        var bad = document.createElement("span");
        bad.className = "err";
        bad.textContent = "couldn't be read";
        it.meta.appendChild(bad);
      }
    }

    show("irWork", false);
    goBtn.disabled = false;

    var done = items.length - failed, msgs = [];
    if (failed) msgs.push(failed === 1 ? "One image couldn't be resized. It may be damaged or too large for your device." : failed + " images couldn't be resized. They may be damaged or too large for your device.");
    if (overSize) msgs.push((overSize === 1 ? "One image is" : overSize + " images are") + " still over the size limit. Choose smaller dimensions" + (overPng ? ", or save as JPG or WebP." : "."));
    showError(msgs.join(" "));
    if (!done) return;

    $("irDownloadAllText").textContent = done === 1 ? "Download resized image" : "Download all " + done + " images (ZIP)";
    show("irResult", true);
  });

  $("irDownloadAll").addEventListener("click", async function () {
    var ready = items.filter(function (it) { return it.blob; });
    if (!ready.length) return;
    if (ready.length === 1) { save(ready[0].blob, ready[0].outName); return; }

    var btn = this;
    btn.disabled = true;
    try {
      var zip = new JSZip();
      ready.forEach(function (it) { zip.file(it.outName, it.blob); });
      // Images are already compressed, so just store them.
      save(await zip.generateAsync({ type: "blob", compression: "STORE" }), "resized-images.zip");
    } catch (err) {
      console.error(err);
      showError("Sorry, we couldn't build the ZIP. Download the images one by one instead.");
    } finally {
      btn.disabled = false;
    }
  });
})();
</script>
<?php $this->stop(); ?>

