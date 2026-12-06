<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'pdf-compress'; ?>


<?php $this->start('title'); ?>PDF Compressor<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
<style>
  .pc-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s}
  .pc-drop:hover,.pc-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .pc-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .pc-drop p{margin:0;color:var(--ps-muted)}
  .pc-levels{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px}
  .pc-level{border:2px solid var(--ps-line);border-radius:12px;padding:14px;cursor:pointer;margin:0}
  .pc-level input{display:none}
  .pc-level strong{display:block;color:var(--ps-ink)}
  .pc-level span{font-size:.85rem;color:var(--ps-muted)}
  .pc-level:has(input:checked){border-color:var(--ps-primary);background:var(--ps-tint)}
  .pc-file{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--ps-line);border-radius:12px}
  .pc-file i{font-size:1.6rem;color:#dc2626}
  .pc-file .name{font-weight:500;word-break:break-all}
  .pc-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;text-align:center}
  .pc-stats div{background:var(--ps-soft);border-radius:12px;padding:14px 8px}
  .pc-stats b{display:block;font-size:1.3rem;color:var(--ps-ink)}
  .pc-stats small{color:var(--ps-muted)}
  .pc-progress{height:8px;background:var(--ps-line);border-radius:99px;overflow:hidden}
  .pc-progress > div{height:100%;width:0;background:var(--ps-grad, var(--ps-primary));transition:width .2s}
</style>

<?php $ui['tool_header']('pdf-compress'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card p-4">
        <label class="pc-drop" id="pcDrop" for="pcInput">
          <i class="fas fa-file-pdf" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop a PDF here or click to choose</h2>
          <p>Your file is compressed in your browser and is never uploaded.</p>
          <input type="file" id="pcInput" accept="application/pdf,.pdf" hidden>
        </label>

        <div id="pcFileBox" class="mt-3" hidden>
          <div class="pc-file">
            <i class="fas fa-file-pdf" aria-hidden="true"></i>
            <div class="flex-grow-1">
              <div class="name" id="pcName"></div>
              <small class="text-muted" id="pcMeta"></small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="pcClear" aria-label="Remove file"><i class="fas fa-xmark"></i></button>
          </div>
        </div>

        <h3 class="h6 mt-4 mb-2">Compression level</h3>
        <div class="pc-levels" role="radiogroup">
          <label class="pc-level">
            <input type="radio" name="pcLevel" value="light">
            <strong>Light</strong>
            <span>Keeps text selectable. Removes unused data.</span>
          </label>
          <label class="pc-level">
            <input type="radio" name="pcLevel" value="recommended" checked>
            <strong>Recommended</strong>
            <span>Good quality, much smaller file.</span>
          </label>
          <label class="pc-level">
            <input type="radio" name="pcLevel" value="strong">
            <strong>Strong</strong>
            <span>Smallest file, lower image quality.</span>
          </label>
        </div>
        <p class="small text-muted mt-2 mb-0">Recommended and Strong turn every page into an image, so text in the result can't be selected or searched.</p>

        <button type="button" class="btn btn-primary btn-lg w-100 mt-4" id="pcGo" disabled>
          <i class="fas fa-compress" aria-hidden="true"></i> Compress PDF
        </button>

        <div id="pcWork" class="mt-3" hidden>
          <div class="d-flex justify-content-between small mb-1"><span id="pcStatus">Working…</span><span id="pcPct">0%</span></div>
          <div class="pc-progress"><div id="pcBar"></div></div>
        </div>

        <div id="pcError" class="alert alert-danger mt-3 mb-0" hidden></div>

        <div id="pcResult" class="mt-4" hidden>
          <div class="pc-stats">
            <div><b id="pcBefore">–</b><small>Original</small></div>
            <div><b id="pcAfter">–</b><small>Compressed</small></div>
            <div><b id="pcSaved">–</b><small>Saved</small></div>
          </div>
          <p class="small text-muted mt-2 mb-0" id="pcNote"></p>
          <a class="btn btn-success btn-lg w-100 mt-3" id="pcDownload" download>
            <i class="fas fa-download" aria-hidden="true"></i> Download compressed PDF
          </a>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose a PDF (up to about 100&nbsp;MB, depending on your device).</li>
          <li class="mb-2">Pick a compression level.</li>
          <li class="mb-2">Click <strong>Compress PDF</strong> and download the smaller file.</li>
        </ol>
        <h2 class="h5 mt-3">Which level should I pick?</h2>
        <p class="text-muted mb-2"><strong>Light</strong> is best for text documents like contracts and reports: the text stays selectable, but the size only drops if the file has wasted space.</p>
        <p class="text-muted mb-2"><strong>Recommended</strong> works well for scanned documents and image-heavy PDFs you want to email or upload to a form.</p>
        <p class="text-muted mb-0"><strong>Strong</strong> gives the smallest file when you need to get under a strict size limit.</p>
        <h2 class="h5 mt-3">Private by design</h2>
        <p class="text-muted mb-0">Compression runs entirely in your browser with JavaScript. Your PDF never leaves your device.</p>
      </div>
    </div>
  </div>
</div>


<script>
(function () {
  pdfjsLib.GlobalWorkerOptions.workerSrc = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

  // scale: render resolution relative to 72 dpi; quality: JPEG quality.
  var LEVELS = {
    recommended: { scale: 1.5, quality: 0.7 },
    strong: { scale: 1.0, quality: 0.45 }
  };

  var $ = function (id) { return document.getElementById(id); };
  var input = $("pcInput"), drop = $("pcDrop"), goBtn = $("pcGo");
  var file = null, downloadUrl = null;

  function fmt(bytes) {
    if (bytes < 1024) return bytes + " B";
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }

  function show(id, on) { $(id).hidden = !on; }

  function setProgress(text, frac) {
    $("pcStatus").textContent = text;
    var pct = Math.round(frac * 100) + "%";
    $("pcPct").textContent = pct;
    $("pcBar").style.width = pct;
  }

  function resetResult() {
    show("pcResult", false);
    show("pcError", false);
    if (downloadUrl) { URL.revokeObjectURL(downloadUrl); downloadUrl = null; }
  }

  function setFile(f) {
    resetResult();
    if (f && !(f.type === "application/pdf" || /\.pdf$/i.test(f.name))) {
      $("pcError").textContent = "That doesn't look like a PDF. Please choose a .pdf file.";
      show("pcError", true);
      f = null;
    }
    file = f || null;
    input.value = "";
    show("pcFileBox", !!file);
    goBtn.disabled = !file;
    if (file) {
      $("pcName").textContent = file.name;
      $("pcMeta").textContent = fmt(file.size);
    }
  }

  input.addEventListener("change", function () { setFile(input.files[0]); });
  $("pcClear").addEventListener("click", function () { setFile(null); });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) {
    if (e.dataTransfer.files.length) setFile(e.dataTransfer.files[0]);
  });

  // Light: re-save with pdf-lib (object streams, drops unreferenced objects and metadata).
  async function compressLight(bytes) {
    setProgress("Optimising PDF structure…", 0.3);
    var doc = await PDFLib.PDFDocument.load(bytes, { ignoreEncryption: true, updateMetadata: false });
    doc.setProducer("psofts PDF Compressor");
    doc.setCreator("psofts PDF Compressor");
    setProgress("Saving…", 0.8);
    return doc.save({ useObjectStreams: true });
  }

  // Recommended / Strong: render each page with pdf.js and rebuild the PDF from JPEGs.
  async function compressRaster(bytes, opts) {
    var src = await pdfjsLib.getDocument({ data: bytes }).promise;
    var out = await PDFLib.PDFDocument.create();
    var canvas = document.createElement("canvas");
    var ctx = canvas.getContext("2d");

    for (var i = 1; i <= src.numPages; i++) {
      setProgress("Compressing page " + i + " of " + src.numPages + "…", (i - 1) / src.numPages);
      var page = await src.getPage(i);
      var size = page.getViewport({ scale: 1 }); // page size in PDF points
      var vp = page.getViewport({ scale: opts.scale });
      canvas.width = Math.ceil(vp.width);
      canvas.height = Math.ceil(vp.height);
      ctx.fillStyle = "#fff";
      ctx.fillRect(0, 0, canvas.width, canvas.height);
      await page.render({ canvasContext: ctx, viewport: vp }).promise;

      var blob = await new Promise(function (res) { canvas.toBlob(res, "image/jpeg", opts.quality); });
      var img = await out.embedJpg(await blob.arrayBuffer());
      var p = out.addPage([size.width, size.height]);
      p.drawImage(img, { x: 0, y: 0, width: size.width, height: size.height });
      page.cleanup();
    }
    await src.destroy();
    canvas.width = canvas.height = 0;
    setProgress("Saving…", 1);
    return out.save({ useObjectStreams: true });
  }

  goBtn.addEventListener("click", async function () {
    if (!file) return;
    resetResult();
    var level = document.querySelector('input[name="pcLevel"]:checked').value;
    goBtn.disabled = true;
    show("pcWork", true);
    setProgress("Reading file…", 0);

    try {
      var original = new Uint8Array(await file.arrayBuffer());
      // pdf.js transfers the buffer it is given to its worker, so pass a copy.
      var result = level === "light"
        ? await compressLight(original.slice())
        : await compressRaster(original.slice(), LEVELS[level]);

      var note = "";
      if (result.byteLength >= original.byteLength) {
        result = original;
        note = "This PDF is already well optimised, so we kept the original. Try a stronger level for a smaller file.";
      }

      var saved = original.byteLength - result.byteLength;
      $("pcBefore").textContent = fmt(original.byteLength);
      $("pcAfter").textContent = fmt(result.byteLength);
      $("pcSaved").textContent = Math.round(saved / original.byteLength * 100) + "%";
      $("pcNote").textContent = note;

      downloadUrl = URL.createObjectURL(new Blob([result], { type: "application/pdf" }));
      var link = $("pcDownload");
      link.href = downloadUrl;
      link.download = file.name.replace(/\.pdf$/i, "") + "-compressed.pdf";
      show("pcResult", true);
    } catch (err) {
      console.error(err);
      $("pcError").textContent = /password/i.test(String(err && err.message))
        ? "This PDF is password-protected. Remove the password and try again."
        : "Sorry, we couldn't compress this PDF. It may be damaged or use features we don't support.";
      show("pcError", true);
    } finally {
      show("pcWork", false);
      goBtn.disabled = false;
    }
  });
})();
</script>
<?php $this->stop(); ?>

