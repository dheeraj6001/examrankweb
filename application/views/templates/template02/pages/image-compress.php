<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'image-compress'; ?>


<?php $this->start('title'); ?>Image Compressor<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<style>
  .ic-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .ic-drop:hover,.ic-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .ic-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .ic-drop p{margin:0;color:var(--ps-muted)}
  .ic-opts{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px}
  .ic-opts label{font-weight:500;font-size:.9rem;color:var(--ps-ink);margin-bottom:4px;display:flex;justify-content:space-between}
  .ic-list{display:flex;flex-direction:column;gap:10px}
  .ic-file{display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--ps-line);border-radius:12px}
  .ic-file img{width:52px;height:52px;object-fit:cover;border-radius:8px;background:var(--ps-soft);flex:none}
  .ic-file .name{font-weight:500;word-break:break-all;line-height:1.3}
  .ic-file .meta{font-size:.85rem;color:var(--ps-muted)}
  .ic-file .meta b{color:#059669}
  .ic-file .meta .err{color:#dc2626}
  .ic-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;text-align:center}
  .ic-stats div{background:var(--ps-soft);border-radius:12px;padding:14px 8px}
  .ic-stats b{display:block;font-size:1.3rem;color:var(--ps-ink)}
  .ic-stats small{color:var(--ps-muted)}
  .ic-progress{height:8px;background:var(--ps-line);border-radius:99px;overflow:hidden}
  .ic-progress > div{height:100%;width:0;background:var(--ps-grad, var(--ps-primary));transition:width .2s}
</style>

<?php $ui['tool_header']('image-compress'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card p-4">
        <label class="ic-drop" id="icDrop" for="icInput">
          <i class="fas fa-images" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop images here or click to choose</h2>
          <p>JPG, PNG or WebP. Your images are compressed in your browser and are never uploaded.</p>
          <input type="file" id="icInput" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" multiple hidden>
        </label>

        <h3 class="h6 mt-4 mb-2">Settings</h3>
        <div class="ic-opts">
          <div>
            <label for="icQuality"><span>Quality</span><span id="icQualityVal">75%</span></label>
            <input type="range" class="form-range" id="icQuality" min="10" max="100" step="5" value="75">
          </div>
          <div>
            <label for="icMax">Resize</label>
            <select class="form-select" id="icMax">
              <option value="0" selected>Keep original size</option>
              <option value="3840">Max 3840 px (4K)</option>
              <option value="2560">Max 2560 px</option>
              <option value="1920">Max 1920 px (Full HD)</option>
              <option value="1280">Max 1280 px</option>
              <option value="800">Max 800 px</option>
            </select>
          </div>
          <div>
            <label for="icFormat">Save as</label>
            <select class="form-select" id="icFormat">
              <option value="same" selected>Same as original</option>
              <option value="image/jpeg">JPG</option>
              <option value="image/webp">WebP</option>
              <option value="image/png">PNG</option>
            </select>
          </div>
        </div>
        <p class="small text-muted mt-2 mb-0">Quality applies to JPG and WebP. PNG is lossless, so a PNG only gets smaller when you resize it or save it as JPG or WebP.</p>

        <div id="icFilesBox" class="mt-4" hidden>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="h6 mb-0" id="icCount"></h3>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="icClear"><i class="fas fa-xmark" aria-hidden="true"></i> Clear all</button>
          </div>
          <div class="ic-list" id="icList"></div>
        </div>

        <button type="button" class="btn btn-primary btn-lg w-100 mt-4" id="icGo" disabled>
          <i class="fas fa-compress" aria-hidden="true"></i> Compress images
        </button>

        <div id="icWork" class="mt-3" hidden>
          <div class="d-flex justify-content-between small mb-1"><span id="icStatus">Working…</span><span id="icPct">0%</span></div>
          <div class="ic-progress"><div id="icBar"></div></div>
        </div>

        <div id="icError" class="alert alert-danger mt-3 mb-0" hidden></div>

        <div id="icResult" class="mt-4" hidden>
          <div class="ic-stats">
            <div><b id="icBefore">–</b><small>Original</small></div>
            <div><b id="icAfter">–</b><small>Compressed</small></div>
            <div><b id="icSaved">–</b><small>Saved</small></div>
          </div>
          <button type="button" class="btn btn-success btn-lg w-100 mt-3" id="icDownloadAll">
            <i class="fas fa-download" aria-hidden="true"></i> <span id="icDownloadAllText">Download</span>
          </button>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose one or more images (up to 30 at a time).</li>
          <li class="mb-2">Set the quality, and optionally a smaller size or a different format.</li>
          <li class="mb-2">Click <strong>Compress images</strong> and download them one by one or all together as a ZIP.</li>
        </ol>
        <h2 class="h5 mt-3">Which settings should I pick?</h2>
        <p class="text-muted mb-2"><strong>Quality 70–80%</strong> is the sweet spot for photos: a much smaller file with no visible difference on screen.</p>
        <p class="text-muted mb-2"><strong>Resize</strong> makes the biggest difference for phone and camera photos. Max 1920&nbsp;px is plenty for websites, email and upload forms.</p>
        <p class="text-muted mb-0"><strong>WebP</strong> gives the smallest files and keeps transparency. Pick <strong>JPG</strong> when the image has to open everywhere; transparent areas turn white.</p>
        <h2 class="h5 mt-3">Private by design</h2>
        <p class="text-muted mb-0">Compression runs entirely in your browser with JavaScript. Your images never leave your device.</p>
      </div>
    </div>
  </div>
</div>


<script>
(function () {
  var MAX_FILES = 30;
  var TYPES = { "image/jpeg": "jpg", "image/png": "png", "image/webp": "webp" };

  var $ = function (id) { return document.getElementById(id); };
  var input = $("icInput"), drop = $("icDrop"), goBtn = $("icGo"), list = $("icList");
  // items: { file, thumbUrl, row, meta, dl, blob, outName, outUrl }
  var items = [];

  function fmt(bytes) {
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }

  function show(id, on) { $(id).hidden = !on; }

  function showError(msg) {
    $("icError").textContent = msg;
    show("icError", !!msg);
  }

  function setProgress(text, frac) {
    $("icStatus").textContent = text;
    var pct = Math.round(frac * 100) + "%";
    $("icPct").textContent = pct;
    $("icBar").style.width = pct;
  }

  function typeOf(f) {
    if (TYPES[f.type]) return f.type;
    if (/\.jpe?g$/i.test(f.name)) return "image/jpeg";
    if (/\.png$/i.test(f.name)) return "image/png";
    if (/\.webp$/i.test(f.name)) return "image/webp";
    return null;
  }

  function clearOutput(it) {
    if (it.outUrl) URL.revokeObjectURL(it.outUrl);
    it.blob = it.outUrl = it.outName = null;
    it.dl.hidden = true;
    it.meta.textContent = fmt(it.file.size);
  }

  // Settings changed or files changed: earlier results no longer match.
  function resetResults() {
    items.forEach(clearOutput);
    show("icResult", false);
  }

  function refresh() {
    show("icFilesBox", items.length > 0);
    $("icCount").textContent = items.length + (items.length === 1 ? " image" : " images");
    goBtn.disabled = items.length === 0;
  }

  function removeItem(it) {
    URL.revokeObjectURL(it.thumbUrl);
    if (it.outUrl) URL.revokeObjectURL(it.outUrl);
    it.row.remove();
    items.splice(items.indexOf(it), 1);
    show("icResult", false);
    refresh();
  }

  function addFiles(files) {
    showError("");
    var skipped = 0, over = false;
    Array.prototype.forEach.call(files, function (f) {
      if (!typeOf(f)) { skipped++; return; }
      if (items.length >= MAX_FILES) { over = true; return; }

      var it = { file: f, thumbUrl: URL.createObjectURL(f) };
      var row = document.createElement("div");
      row.className = "ic-file";
      row.innerHTML =
        '<img alt="">' +
        '<div class="flex-grow-1"><div class="name"></div><div class="meta"></div></div>' +
        '<a class="btn btn-sm btn-success" hidden aria-label="Download"><i class="fas fa-download" aria-hidden="true"></i></a>' +
        '<button type="button" class="btn btn-sm btn-outline-secondary" aria-label="Remove image"><i class="fas fa-xmark" aria-hidden="true"></i></button>';
      row.querySelector("img").src = it.thumbUrl;
      row.querySelector(".name").textContent = f.name;
      it.row = row;
      it.meta = row.querySelector(".meta");
      it.dl = row.querySelector("a");
      it.meta.textContent = fmt(f.size);
      row.querySelector("button").addEventListener("click", function () { removeItem(it); });
      list.appendChild(row);
      items.push(it);
    });

    if (over) showError("You can compress up to " + MAX_FILES + " images at a time. The extra files were skipped.");
    else if (skipped) showError(skipped === 1 ? "One file was skipped because it isn't a JPG, PNG or WebP image." : skipped + " files were skipped because they aren't JPG, PNG or WebP images.");
    show("icResult", false);
    refresh();
  }

  input.addEventListener("change", function () { addFiles(input.files); input.value = ""; });
  $("icClear").addEventListener("click", function () {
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

  $("icQuality").addEventListener("input", function () {
    $("icQualityVal").textContent = this.value + "%";
    resetResults();
  });
  $("icMax").addEventListener("change", resetResults);
  $("icFormat").addEventListener("change", resetResults);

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

  async function compressOne(it, opts) {
    var srcType = typeOf(it.file);
    var outType = opts.format === "same" ? srcType : opts.format;
    var img = await loadImage(it.thumbUrl);

    var w = img.naturalWidth, h = img.naturalHeight;
    var resized = false;
    if (opts.max && Math.max(w, h) > opts.max) {
      var k = opts.max / Math.max(w, h);
      w = Math.max(1, Math.round(w * k));
      h = Math.max(1, Math.round(h * k));
      resized = true;
    }

    var canvas = document.createElement("canvas");
    canvas.width = w;
    canvas.height = h;
    var ctx = canvas.getContext("2d");
    if (outType === "image/jpeg") { // JPG has no transparency
      ctx.fillStyle = "#fff";
      ctx.fillRect(0, 0, w, h);
    }
    ctx.imageSmoothingQuality = "high";
    ctx.drawImage(img, 0, 0, w, h);

    var blob = await toBlob(canvas, outType, opts.quality);
    // Browsers that can't encode WebP hand back a PNG instead; use JPG there.
    if (blob && outType === "image/webp" && blob.type !== "image/webp") {
      outType = "image/jpeg";
      var flat = document.createElement("canvas");
      flat.width = w; flat.height = h;
      var fctx = flat.getContext("2d");
      fctx.fillStyle = "#fff";
      fctx.fillRect(0, 0, w, h);
      fctx.drawImage(canvas, 0, 0);
      blob = await toBlob(flat, outType, opts.quality);
      flat.width = flat.height = 0;
    }
    canvas.width = canvas.height = 0;
    if (!blob) throw new Error("encode failed");

    // Re-encoding made it bigger and nothing else was asked for: keep the original.
    var kept = false;
    if (blob.size >= it.file.size && outType === srcType && !resized) {
      blob = it.file;
      kept = true;
    }

    var base = it.file.name.replace(/\.[^.]+$/, "");
    return { blob: blob, kept: kept, name: base + "-compressed." + TYPES[outType] };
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
    var opts = {
      quality: Number($("icQuality").value) / 100,
      max: Number($("icMax").value),
      format: $("icFormat").value
    };
    goBtn.disabled = true;
    show("icWork", true);

    var before = 0, after = 0, failed = 0, used = {};
    for (var i = 0; i < items.length; i++) {
      var it = items[i];
      setProgress("Compressing image " + (i + 1) + " of " + items.length + "…", i / items.length);
      try {
        var res = await compressOne(it, opts);
        it.blob = res.blob;
        it.outName = uniqueName(res.name, used);
        it.outUrl = URL.createObjectURL(res.blob);
        it.dl.href = it.outUrl;
        it.dl.download = it.outName;
        it.dl.hidden = false;
        before += it.file.size;
        after += res.blob.size;

        var pct = Math.round((it.file.size - res.blob.size) / it.file.size * 100);
        it.meta.textContent = fmt(it.file.size) + " → " + fmt(res.blob.size) + " ";
        var tag = document.createElement("b");
        tag.textContent = res.kept ? "already optimised" : (pct >= 0 ? "−" + pct + "%" : "+" + (-pct) + "%");
        it.meta.appendChild(tag);
      } catch (err) {
        console.error(err);
        failed++;
        it.meta.textContent = fmt(it.file.size) + " ";
        var bad = document.createElement("span");
        bad.className = "err";
        bad.textContent = "couldn't be read";
        it.meta.appendChild(bad);
      }
    }

    show("icWork", false);
    goBtn.disabled = false;

    var done = items.length - failed;
    if (failed) showError(failed === 1 ? "One image couldn't be compressed. It may be damaged or too large for your device." : failed + " images couldn't be compressed. They may be damaged or too large for your device.");
    if (!done) return;

    $("icBefore").textContent = fmt(before);
    $("icAfter").textContent = fmt(after);
    $("icSaved").textContent = Math.round((before - after) / before * 100) + "%";
    $("icDownloadAllText").textContent = done === 1 ? "Download compressed image" : "Download all " + done + " images (ZIP)";
    show("icResult", true);
  });

  $("icDownloadAll").addEventListener("click", async function () {
    var ready = items.filter(function (it) { return it.blob; });
    if (!ready.length) return;
    if (ready.length === 1) { save(ready[0].blob, ready[0].outName); return; }

    var btn = this;
    btn.disabled = true;
    try {
      var zip = new JSZip();
      ready.forEach(function (it) { zip.file(it.outName, it.blob); });
      // Images are already compressed, so just store them.
      save(await zip.generateAsync({ type: "blob", compression: "STORE" }), "compressed-images.zip");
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

