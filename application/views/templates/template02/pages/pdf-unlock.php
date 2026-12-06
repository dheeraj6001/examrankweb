<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'pdf-unlock'; ?>


<?php $this->start('title'); ?>Unlock PDF<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<style>
  .ul-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:40px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .ul-drop:hover,.ul-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .ul-drop i{font-size:2.4rem;color:var(--ps-primary);margin-bottom:10px}
  .ul-drop p{margin:0;color:var(--ps-muted)}
  .ul-file{display:flex;align-items:center;gap:12px;padding:12px 14px;border:1px solid var(--ps-line);border-radius:12px}
  .ul-file > i{font-size:1.6rem;color:#d97706}
  .ul-file .name{font-weight:500;word-break:break-all}
  .ul-pass{position:relative}
  .ul-pass input{padding-right:46px}
  .ul-pass button{position:absolute;right:4px;top:50%;transform:translateY(-50%);border:0;background:none;color:var(--ps-muted);padding:6px 10px}
  .ul-pass button:focus-visible{outline:2px solid var(--ps-primary);border-radius:6px}
  .ul-done{display:flex;align-items:center;gap:12px;padding:14px;border-radius:12px;background:#ecfdf5;color:#065f46}
  .ul-done i{font-size:1.5rem}
</style>

<?php $ui['tool_header']('pdf-unlock'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-7">
      <form class="card p-4" id="ulForm" novalidate>
        <label class="ul-drop" id="ulDrop" for="ulInput">
          <i class="fas fa-file-shield" aria-hidden="true"></i>
          <h2 class="h5 mb-1">Drop a protected PDF here or click to choose</h2>
          <p>Up to 50&nbsp;MB.</p>
          <input type="file" id="ulInput" accept="application/pdf,.pdf" hidden>
        </label>

        <div id="ulFileBox" hidden>
          <div class="ul-file">
            <i class="fas fa-file-pdf" aria-hidden="true"></i>
            <div class="flex-grow-1">
              <div class="name" id="ulName"></div>
              <small class="text-muted" id="ulMeta"></small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="ulClear" aria-label="Remove file"><i class="fas fa-xmark" aria-hidden="true"></i></button>
          </div>

          <label class="form-label fw-medium mt-4 mb-1" for="ulPassword">PDF password</label>
          <div class="ul-pass">
            <input type="password" class="form-control form-control-lg" id="ulPassword" autocomplete="off" spellcheck="false" placeholder="The password you use to open this PDF">
            <button type="button" id="ulShow" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
          </div>
          <p class="small text-muted mt-1 mb-0">You need to know the password. This tool doesn't guess or crack passwords.</p>

          <button type="submit" class="btn btn-primary btn-lg w-100 mt-4" id="ulGo" disabled>
            <i class="fas fa-unlock-keyhole" aria-hidden="true"></i> <span id="ulGoText">Unlock PDF</span>
          </button>
        </div>

        <div id="ulError" class="alert alert-danger mt-3 mb-0" role="alert" hidden></div>

        <div id="ulResult" class="mt-4" hidden>
          <div class="ul-done">
            <i class="fas fa-circle-check" aria-hidden="true"></i>
            <div><strong>Unlocked.</strong> This copy opens without a password.</div>
          </div>
          <a class="btn btn-success btn-lg w-100 mt-3" id="ulDownload" download>
            <i class="fas fa-download" aria-hidden="true"></i> Download unlocked PDF
          </a>
        </div>
      </form>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 h-100">
        <h2 class="h5">How it works</h2>
        <ol class="text-muted ps-3">
          <li class="mb-2">Choose a password-protected PDF.</li>
          <li class="mb-2">Type the password you use to open it.</li>
          <li class="mb-2">Click <strong>Unlock PDF</strong> and download a copy that opens without a password.</li>
        </ol>
        <h2 class="h5 mt-3">What stays the same</h2>
        <p class="text-muted mb-0">Pages, text, images, links and bookmarks are copied as they are. Only the password is removed, so text stays selectable and searchable.</p>
        <h2 class="h5 mt-3">Your file and password</h2>
        <p class="text-muted mb-0">Unlocking needs our server, so the PDF and password are sent over an encrypted connection. They're processed in memory and never stored or logged, and your original file is not changed.</p>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var MAX_BYTES = 50 * 1024 * 1024;
  var $ = function (id) { return document.getElementById(id); };
  var input = $("ulInput"), drop = $("ulDrop"), pass = $("ulPassword"), goBtn = $("ulGo");
  var file = null, downloadUrl = null;

  function fmt(bytes) {
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + " KB";
    return (bytes / 1048576).toFixed(2) + " MB";
  }
  function show(id, on) { $(id).hidden = !on; }
  function showError(msg) { $("ulError").textContent = msg; show("ulError", !!msg); }
  function clearResult() {
    if (downloadUrl) URL.revokeObjectURL(downloadUrl);
    downloadUrl = null;
    show("ulResult", false);
  }
  function refresh() { goBtn.disabled = !file || !pass.value; }

  function setFile(f) {
    showError("");
    clearResult();
    if (!f) return;
    if (!/\.pdf$/i.test(f.name) && f.type !== "application/pdf") { showError("Please choose a PDF file."); return; }
    if (f.size > MAX_BYTES) { showError("This PDF is larger than 50 MB."); return; }
    file = f;
    $("ulName").textContent = f.name;
    $("ulMeta").textContent = fmt(f.size);
    show("ulDrop", false);
    show("ulFileBox", true);
    pass.value = "";
    refresh();
    pass.focus();
  }

  function reset() {
    file = null;
    pass.value = "";
    clearResult();
    showError("");
    show("ulFileBox", false);
    show("ulDrop", true);
  }

  input.addEventListener("change", function () { setFile(input.files[0]); input.value = ""; });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) { setFile(e.dataTransfer.files[0]); });
  $("ulClear").addEventListener("click", reset);
  pass.addEventListener("input", function () { showError(""); clearResult(); refresh(); });
  $("ulShow").addEventListener("click", function () {
    var showing = pass.type === "text";
    pass.type = showing ? "password" : "text";
    this.setAttribute("aria-pressed", showing ? "false" : "true");
    this.setAttribute("aria-label", showing ? "Show password" : "Hide password");
    this.querySelector("i").className = showing ? "fas fa-eye" : "fas fa-eye-slash";
  });

  $("ulForm").addEventListener("submit", function (e) {
    e.preventDefault();
    if (!file || !pass.value) return;
    showError("");
    clearResult();
    goBtn.disabled = true;
    $("ulGoText").textContent = "Unlocking…";

    var body = new FormData();
    body.append("file", file);
    body.append("password", pass.value);
    var headers = {};
    var token = localStorage.getItem("auth_token");
    if (token) headers.Authorization = "Bearer " + token;

    fetch("/api/admin/pdf-tools/unlock", { method: "POST", headers: headers, body: body })
      .then(function (res) {
        if (res.ok) return res.blob();
        return res.json().catch(function () { return {}; }).then(function (data) {
          var msg = typeof data.detail === "string" ? data.detail : "Sorry, we couldn't unlock this PDF. Please try again.";
          if (res.status === 401 || res.status === 403) msg = "Your session has ended. Log in again and retry.";
          throw new Error(msg);
        });
      })
      .then(function (blob) {
        downloadUrl = URL.createObjectURL(blob);
        var link = $("ulDownload");
        link.href = downloadUrl;
        link.download = file.name.replace(/\.pdf$/i, "") + "-unlocked.pdf";
        show("ulResult", true);
        pass.value = "";
        link.focus();
      })
      .catch(function (err) {
        showError(err.message === "Failed to fetch" ? "Couldn't reach the server. Check your connection and try again." : err.message);
        pass.select();
      })
      .finally(function () {
        $("ulGoText").textContent = "Unlock PDF";
        refresh();
      });
  });
})();
</script>
<?php $this->stop(); ?>

