<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'api-tester'; ?>


<?php $this->start('title'); ?>API Tester<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<style>
  .at-bar{display:flex;gap:8px;flex-wrap:wrap}
  .at-bar select{flex:0 0 120px;font-weight:600}
  .at-bar input{flex:1 1 280px;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
  .at-bar .btn{flex:0 0 auto}
  .m-GET{color:#16a34a}.m-POST{color:#d97706}.m-PUT{color:#2563eb}.m-PATCH{color:#7c3aed}.m-DELETE{color:#dc2626}.m-HEAD,.m-OPTIONS{color:#475569}
  .at-tabs{display:flex;gap:2px;border-bottom:1px solid var(--ps-line);margin:16px 0 12px;overflow-x:auto}
  .at-tabs button{border:0;background:none;padding:8px 14px;color:var(--ps-muted);font-weight:500;border-bottom:2px solid transparent;white-space:nowrap}
  .at-tabs button[aria-selected="true"]{color:var(--ps-ink);border-bottom-color:var(--ps-primary)}
  .at-tabs button .cnt{font-size:.75rem;color:var(--ps-primary);margin-left:4px}
  .at-kv{width:100%;border-collapse:collapse}
  .at-kv td{padding:3px}
  .at-kv td:first-child{width:28px;text-align:center}
  .at-kv td:last-child{width:36px}
  .at-kv input[type=text]{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.875rem}
  .at-code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.85rem;min-height:200px;tab-size:2}
  .at-status{display:flex;flex-wrap:wrap;gap:16px;align-items:center;font-size:.9rem}
  .at-status b{font-weight:600}
  .at-ok{color:#16a34a}.at-warn{color:#d97706}.at-err{color:#dc2626}
  .at-out{background:var(--ps-soft);border:1px solid var(--ps-line);border-radius:12px;padding:14px;max-height:560px;overflow:auto;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.84rem;white-space:pre-wrap;word-break:break-word;margin:0}
  .at-out .k{color:#7c3aed}.at-out .s{color:#16a34a}.at-out .n{color:#2563eb}.at-out .b{color:#d97706}.at-out .z{color:#94a3b8}
  .at-hdrs td{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.84rem;padding:4px 8px;border-bottom:1px solid var(--ps-line);word-break:break-all;vertical-align:top}
  .at-hdrs td:first-child{font-weight:600;white-space:nowrap;color:var(--ps-ink)}
  .at-empty{text-align:center;color:var(--ps-muted);padding:48px 12px}
  .at-empty i{font-size:2rem;margin-bottom:8px;color:var(--ps-primary);opacity:.6}
  .at-hist{list-style:none;padding:0;margin:0;max-height:420px;overflow:auto}
  .at-hist li button{display:flex;gap:8px;width:100%;text-align:left;border:0;background:none;padding:7px 6px;border-radius:8px;font-size:.84rem;align-items:baseline}
  .at-hist li button:hover{background:var(--ps-soft)}
  .at-hist .m{font-weight:700;font-size:.72rem;flex:0 0 52px}
  .at-hist .u{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
  .at-preview{width:100%;height:480px;border:1px solid var(--ps-line);border-radius:12px;background:#fff}
</style>

<?php $ui['tool_header']('api-tester'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-9">
      <form class="card p-3 p-md-4" id="atForm" novalidate>
        <div class="at-bar">
          <label class="visually-hidden" for="atMethod">Method</label>
          <select class="form-select m-GET" id="atMethod">
            <option>GET</option><option>POST</option><option>PUT</option><option>PATCH</option>
            <option>DELETE</option><option>HEAD</option><option>OPTIONS</option>
          </select>
          <label class="visually-hidden" for="atUrl">Request URL</label>
          <input type="text" class="form-control" id="atUrl" placeholder="https://jsonplaceholder.typicode.com/todos/1" autocomplete="off" spellcheck="false">
          <button type="submit" class="btn btn-primary px-4" id="atSend"><i class="fas fa-paper-plane" aria-hidden="true"></i> <span id="atSendText">Send</span></button>
        </div>
        <div class="d-flex flex-wrap gap-3 align-items-center mt-2 small text-muted">
          <span>Send via:</span>
          <div class="form-check form-check-inline m-0">
            <input class="form-check-input" type="radio" name="atVia" id="atViaServer" value="server" checked>
            <label class="form-check-label" for="atViaServer">psofts server <span class="text-muted">(no CORS limits)</span></label>
          </div>
          <div class="form-check form-check-inline m-0">
            <input class="form-check-input" type="radio" name="atVia" id="atViaBrowser" value="browser">
            <label class="form-check-label" for="atViaBrowser">My browser <span class="text-muted">(for localhost; API must allow CORS)</span></label>
          </div>
        </div>

        <div class="at-tabs" role="tablist" id="atReqTabs">
          <button type="button" role="tab" aria-selected="true" data-tab="params">Params<span class="cnt" id="cntParams"></span></button>
          <button type="button" role="tab" aria-selected="false" data-tab="auth">Auth</button>
          <button type="button" role="tab" aria-selected="false" data-tab="headers">Headers<span class="cnt" id="cntHeaders"></span></button>
          <button type="button" role="tab" aria-selected="false" data-tab="body">Body</button>
        </div>

        <div data-pane="params">
          <table class="at-kv"><tbody id="atParams"></tbody></table>
          <p class="small text-muted mb-0 mt-1">Query parameters are kept in sync with the URL.</p>
        </div>

        <div data-pane="auth" hidden>
          <div class="row g-2 align-items-center">
            <div class="col-sm-4">
              <label class="form-label small mb-1" for="atAuthType">Type</label>
              <select class="form-select" id="atAuthType">
                <option value="none">No auth</option>
                <option value="bearer">Bearer token</option>
                <option value="basic">Basic auth</option>
                <option value="apikey">API key header</option>
              </select>
            </div>
          </div>
          <div class="mt-3" id="atAuthBearer" hidden>
            <label class="form-label small mb-1" for="atBearer">Token</label>
            <input type="text" class="form-control at-code" style="min-height:0" id="atBearer" autocomplete="off" spellcheck="false" placeholder="eyJhbGciOi…">
          </div>
          <div class="row g-2 mt-1" id="atAuthBasic" hidden>
            <div class="col-sm-6"><label class="form-label small mb-1" for="atUser">Username</label><input type="text" class="form-control" id="atUser" autocomplete="off"></div>
            <div class="col-sm-6"><label class="form-label small mb-1" for="atPass">Password</label><input type="password" class="form-control" id="atPass" autocomplete="off"></div>
          </div>
          <div class="row g-2 mt-1" id="atAuthKey" hidden>
            <div class="col-sm-5"><label class="form-label small mb-1" for="atKeyName">Header name</label><input type="text" class="form-control" id="atKeyName" value="X-API-Key" autocomplete="off"></div>
            <div class="col-sm-7"><label class="form-label small mb-1" for="atKeyVal">Value</label><input type="text" class="form-control" id="atKeyVal" autocomplete="off" spellcheck="false"></div>
          </div>
          <p class="small text-muted mt-3 mb-0">Auth values are not saved in your history.</p>
        </div>

        <div data-pane="headers" hidden>
          <table class="at-kv"><tbody id="atHeaders"></tbody></table>
        </div>

        <div data-pane="body" hidden>
          <div class="d-flex flex-wrap gap-3 mb-2 small">
            <div class="form-check form-check-inline m-0"><input class="form-check-input" type="radio" name="atBodyType" id="btNone" value="none" checked><label class="form-check-label" for="btNone">none</label></div>
            <div class="form-check form-check-inline m-0"><input class="form-check-input" type="radio" name="atBodyType" id="btJson" value="json"><label class="form-check-label" for="btJson">JSON</label></div>
            <div class="form-check form-check-inline m-0"><input class="form-check-input" type="radio" name="atBodyType" id="btForm" value="form"><label class="form-check-label" for="btForm">x-www-form-urlencoded</label></div>
            <div class="form-check form-check-inline m-0"><input class="form-check-input" type="radio" name="atBodyType" id="btRaw" value="raw"><label class="form-check-label" for="btRaw">raw text</label></div>
          </div>
          <div id="atBodyText" hidden>
            <label class="visually-hidden" for="atBody">Request body</label>
            <textarea class="form-control at-code" id="atBody" spellcheck="false" placeholder='{"title": "Hello", "done": false}'></textarea>
            <div class="d-flex justify-content-between mt-1 small">
              <span class="text-muted" id="atBodyHint"></span>
              <button type="button" class="btn btn-link btn-sm p-0" id="atBeautify">Beautify JSON</button>
            </div>
          </div>
          <div id="atBodyForm" hidden><table class="at-kv"><tbody id="atFormRows"></tbody></table></div>
          <p class="small text-muted mb-0" id="atBodyNone">This request has no body.</p>
        </div>

        <div id="atError" class="alert alert-danger mt-3 mb-0" role="alert" hidden></div>
      </form>

      <section class="card p-3 p-md-4 mt-4" aria-labelledby="atRespTitle">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <h2 class="h5 mb-0" id="atRespTitle">Response</h2>
          <div class="at-status" id="atStatus" aria-live="polite"></div>
        </div>
        <div id="atRespEmpty" class="at-empty">
          <div><i class="fas fa-satellite-dish" aria-hidden="true"></i></div>
          Enter a URL and click <strong>Send</strong> to see the response here.
        </div>
        <div id="atResp" hidden>
          <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
            <div class="at-tabs mb-0 flex-grow-1" role="tablist" id="atResTabs">
              <button type="button" role="tab" aria-selected="true" data-rtab="pretty">Pretty</button>
              <button type="button" role="tab" aria-selected="false" data-rtab="raw">Raw</button>
              <button type="button" role="tab" aria-selected="false" data-rtab="preview">Preview</button>
              <button type="button" role="tab" aria-selected="false" data-rtab="rheaders">Headers<span class="cnt" id="cntResHeaders"></span></button>
            </div>
            <div class="d-flex gap-1 pb-1">
              <button type="button" class="btn btn-sm btn-outline-secondary" id="atCopyResp"><i class="fas fa-copy" aria-hidden="true"></i> Copy</button>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="atSaveResp"><i class="fas fa-download" aria-hidden="true"></i> Save</button>
            </div>
          </div>
          <div class="mt-3">
            <pre class="at-out" data-rpane="pretty" id="atPretty"></pre>
            <pre class="at-out" data-rpane="raw" id="atRaw" hidden></pre>
            <div data-rpane="preview" hidden><iframe class="at-preview" id="atPreview" sandbox="" title="Response preview"></iframe></div>
            <div data-rpane="rheaders" hidden><table class="w-100 at-hdrs"><tbody id="atResHeaders"></tbody></table></div>
          </div>
          <p class="small text-muted mt-2 mb-0" id="atRespNote" hidden></p>
        </div>
      </section>
    </div>

    <div class="col-lg-3">
      <div class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h6 mb-0">History</h2>
          <button type="button" class="btn btn-link btn-sm p-0 text-muted" id="atClearHist">Clear</button>
        </div>
        <ul class="at-hist" id="atHist"></ul>
        <p class="small text-muted mb-0" id="atHistEmpty">Requests you send appear here.</p>
      </div>
      <div class="card p-3 mb-4">
        <h2 class="h6">Share or reuse</h2>
        <button type="button" class="btn btn-sm btn-outline-secondary w-100 mb-2" id="atCurl"><i class="fas fa-terminal" aria-hidden="true"></i> Copy as cURL</button>
        <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="atReset"><i class="fas fa-rotate-left" aria-hidden="true"></i> New request</button>
      </div>
      <div class="card p-3">
        <h2 class="h6">Good to know</h2>
        <ul class="small text-muted ps-3 mb-0">
          <li class="mb-1">Press <kbd>Ctrl</kbd>+<kbd>Enter</kbd> to send.</li>
          <li class="mb-1">Via the psofts server, requests time out after 30&nbsp;s and responses over 5&nbsp;MB are cut off.</li>
          <li class="mb-1">The server can't reach private addresses (localhost, 192.168.x.x), so those are sent from your browser automatically. The API must allow CORS.</li>
          <li>Requests and responses are never stored on our server. History stays in this browser.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var HIST_KEY = "psofts_api_tester_history", HIST_MAX = 30;
  var last = null;          // last response: {text, bytes, contentType, ...}
  var syncing = false;

  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); }
  function store(get, val) {
    try { if (get) return JSON.parse(localStorage.getItem(HIST_KEY) || "[]"); localStorage.setItem(HIST_KEY, JSON.stringify(val)); }
    catch (e) { return []; }
  }
  function fmtSize(n) { return n < 1024 ? n + " B" : n < 1048576 ? (n / 1024).toFixed(1) + " KB" : (n / 1048576).toFixed(2) + " MB"; }

  // ---- key/value tables (params, headers, form body)
  function kvRow(tbody, k, v, on, onChange) {
    var tr = document.createElement("tr");
    tr.innerHTML = '<td><input class="form-check-input" type="checkbox" aria-label="Enabled"' + (on === false ? "" : " checked") + '></td>' +
      '<td><input type="text" class="form-control form-control-sm" placeholder="Key" aria-label="Key" spellcheck="false"></td>' +
      '<td><input type="text" class="form-control form-control-sm" placeholder="Value" aria-label="Value" spellcheck="false"></td>' +
      '<td><button type="button" class="btn btn-sm btn-link text-muted p-1" aria-label="Remove row"><i class="fas fa-xmark" aria-hidden="true"></i></button></td>';
    var ins = tr.querySelectorAll("input");
    ins[1].value = k || ""; ins[2].value = v || "";
    tr.addEventListener("input", function () { ensureBlank(tbody, onChange); onChange && onChange(); });
    tr.addEventListener("change", function () { onChange && onChange(); });
    tr.querySelector("button").addEventListener("click", function () { tr.remove(); ensureBlank(tbody, onChange); onChange && onChange(); });
    tbody.appendChild(tr);
  }
  function ensureBlank(tbody, onChange) {
    var rows = tbody.rows, lastRow = rows[rows.length - 1];
    if (!lastRow || lastRow.querySelectorAll("input")[1].value || lastRow.querySelectorAll("input")[2].value) kvRow(tbody, "", "", true, onChange);
  }
  function kvRead(tbody, all) {
    var out = [];
    Array.prototype.forEach.call(tbody.rows, function (tr) {
      var i = tr.querySelectorAll("input");
      if (!i[1].value && !i[2].value) return;
      if (all || i[0].checked) out.push({ name: i[1].value, value: i[2].value, on: i[0].checked });
    });
    return out;
  }
  function kvFill(tbody, list, onChange) {
    tbody.innerHTML = "";
    (list || []).forEach(function (p) { kvRow(tbody, p.name, p.value, p.on, onChange); });
    ensureBlank(tbody, onChange);
  }

  // ---- params <-> URL
  function splitUrl(u) { var i = u.indexOf("?"); return i < 0 ? [u, ""] : [u.slice(0, i), u.slice(i + 1)]; }
  function dec(s) { try { return decodeURIComponent(s.replace(/\+/g, " ")); } catch (e) { return s; } }
  function urlToParams() {
    if (syncing) return;
    var q = splitUrl($("atUrl").value)[1].split("#")[0];
    var list = q ? q.split("&").filter(Boolean).map(function (p) { var i = p.indexOf("="); return { name: dec(i < 0 ? p : p.slice(0, i)), value: i < 0 ? "" : dec(p.slice(i + 1)), on: true }; }) : [];
    syncing = true; kvFill($("atParams"), list, paramsToUrl); syncing = false;
    counts();
  }
  function paramsToUrl() {
    if (syncing) return;
    var base = splitUrl($("atUrl").value)[0];
    var q = kvRead($("atParams")).map(function (p) { return encodeURIComponent(p.name) + (p.value !== "" ? "=" + encodeURIComponent(p.value) : ""); }).join("&");
    syncing = true; $("atUrl").value = base + (q ? "?" + q : ""); syncing = false;
    counts();
  }
  function counts() {
    var p = kvRead($("atParams")).length, h = kvRead($("atHeaders")).length;
    $("cntParams").textContent = p ? "(" + p + ")" : "";
    $("cntHeaders").textContent = h ? "(" + h + ")" : "";
  }

  // ---- tabs
  function tabs(bar, attr, paneAttr, root) {
    bar.addEventListener("click", function (e) {
      var b = e.target.closest("button[" + attr + "]"); if (!b) return;
      bar.querySelectorAll("button").forEach(function (x) { x.setAttribute("aria-selected", x === b ? "true" : "false"); });
      root.querySelectorAll("[" + paneAttr + "]").forEach(function (p) { p.hidden = p.getAttribute(paneAttr) !== b.getAttribute(attr); });
    });
  }
  tabs($("atReqTabs"), "data-tab", "data-pane", $("atForm"));
  tabs($("atResTabs"), "data-rtab", "data-rpane", $("atResp"));

  // ---- auth & body
  function authUi() {
    var t = $("atAuthType").value;
    $("atAuthBearer").hidden = t !== "bearer"; $("atAuthBasic").hidden = t !== "basic"; $("atAuthKey").hidden = t !== "apikey";
  }
  function bodyType() { return document.querySelector("input[name=atBodyType]:checked").value; }
  function bodyUi() {
    var t = bodyType();
    $("atBodyText").hidden = !(t === "json" || t === "raw");
    $("atBodyForm").hidden = t !== "form";
    $("atBodyNone").hidden = t !== "none";
    $("atBeautify").hidden = t !== "json";
    validateJson();
  }
  function validateJson() {
    var hint = $("atBodyHint");
    if (bodyType() !== "json" || !$("atBody").value.trim()) { hint.textContent = ""; return true; }
    try { JSON.parse($("atBody").value); hint.textContent = "Valid JSON"; hint.className = "at-ok"; return true; }
    catch (e) { hint.textContent = "Invalid JSON: " + e.message; hint.className = "at-err"; return false; }
  }
  $("atAuthType").addEventListener("change", authUi);
  document.querySelectorAll("input[name=atBodyType]").forEach(function (r) { r.addEventListener("change", bodyUi); });
  $("atBody").addEventListener("input", validateJson);
  $("atBody").addEventListener("keydown", function (e) {
    if (e.key === "Tab" && !e.shiftKey) { e.preventDefault(); var t = this, s = t.selectionStart; t.setRangeText("  ", s, t.selectionEnd, "end"); }
  });
  $("atBeautify").addEventListener("click", function () {
    try { $("atBody").value = JSON.stringify(JSON.parse($("atBody").value), null, 2); validateJson(); } catch (e) { validateJson(); }
  });
  $("atMethod").addEventListener("change", function () { this.className = "form-select m-" + this.value; });
  $("atUrl").addEventListener("input", urlToParams);

  // ---- build the request
  function build() {
    var method = $("atMethod").value, url = $("atUrl").value.trim();
    if (url && !/^https?:\/\//i.test(url)) url = "https://" + url;
    var headers = kvRead($("atHeaders")).map(function (h) { return { name: h.name, value: h.value }; });
    var has = function (n) { return headers.some(function (h) { return h.name.toLowerCase() === n; }); };
    var t = $("atAuthType").value;
    if (t === "bearer" && $("atBearer").value) headers.push({ name: "Authorization", value: "Bearer " + $("atBearer").value.trim() });
    if (t === "basic") headers.push({ name: "Authorization", value: "Basic " + btoa(unescape(encodeURIComponent($("atUser").value + ":" + $("atPass").value))) });
    if (t === "apikey" && $("atKeyName").value) headers.push({ name: $("atKeyName").value, value: $("atKeyVal").value });
    var body = "", bt = bodyType();
    if (bt === "json" || bt === "raw") {
      body = $("atBody").value;
      if (body && !has("content-type")) headers.push({ name: "Content-Type", value: bt === "json" ? "application/json" : "text/plain" });
    } else if (bt === "form") {
      body = kvRead($("atFormRows")).map(function (p) { return encodeURIComponent(p.name) + "=" + encodeURIComponent(p.value); }).join("&");
      if (!has("content-type")) headers.push({ name: "Content-Type", value: "application/x-www-form-urlencoded" });
    }
    if (method === "GET" || method === "HEAD") body = "";
    return { method: method, url: url, headers: headers, body: body };
  }

  // ---- response rendering
  function b64ToBytes(b64) { var s = atob(b64), a = new Uint8Array(s.length); for (var i = 0; i < s.length; i++) a[i] = s.charCodeAt(i); return a; }
  function highlight(json) {
    return esc(json).replace(/("(\\u[a-fA-F0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false)\b|\bnull\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function (m) {
      var c = "n";
      if (/^"/.test(m)) c = /:$/.test(m) ? "k" : "s";
      else if (/true|false/.test(m)) c = "b";
      else if (/null/.test(m)) c = "z";
      return '<span class="' + c + '">' + m + "</span>";
    });
  }
  function headerVal(list, name) { for (var i = 0; i < list.length; i++) if (list[i][0].toLowerCase() === name) return list[i][1]; return ""; }

  function showResponse(r) {
    var ct = headerVal(r.headers, "content-type");
    var isText = !ct || /json|text|xml|javascript|html|csv|yaml|x-www-form-urlencoded/i.test(ct);
    var text = isText ? new TextDecoder("utf-8").decode(r.bytes) : "";
    last = { bytes: r.bytes, text: text, contentType: ct, url: r.url };

    var cls = r.status < 300 ? "at-ok" : r.status < 400 ? "at-warn" : "at-err";
    $("atStatus").innerHTML = '<span>Status: <b class="' + cls + '">' + r.status + " " + esc(r.reason || "") + "</b></span>" +
      "<span>Time: <b>" + r.time_ms + " ms</b></span><span>Size: <b>" + fmtSize(r.size) + "</b></span>";

    var pretty;
    if (!isText) pretty = esc("Binary response (" + (ct || "unknown type") + ", " + fmtSize(r.size) + "). Use Save to download it.");
    else if (!text) pretty = '<span class="z">(empty body)</span>';
    else {
      try { pretty = highlight(JSON.stringify(JSON.parse(text), null, 2)); }
      catch (e) { pretty = esc(text); }
    }
    $("atPretty").innerHTML = pretty;
    $("atRaw").textContent = isText ? text : "(binary)";
    $("atPreview").srcdoc = /html/i.test(ct) ? text : "<pre style='font:13px monospace;white-space:pre-wrap'>" + esc(text) + "</pre>";

    $("atResHeaders").innerHTML = r.headers.map(function (h) { return "<tr><td>" + esc(h[0]) + "</td><td>" + esc(h[1]) + "</td></tr>"; }).join("") ||
      '<tr><td colspan="2" class="text-muted">No headers' + (r.via === "browser" ? " visible (the API must list them in Access-Control-Expose-Headers)" : "") + "</td></tr>";
    $("cntResHeaders").textContent = r.headers.length ? "(" + r.headers.length + ")" : "";

    var notes = [];
    if (r.redirects && r.redirects.length) notes.push("Followed " + r.redirects.length + " redirect(s) to " + r.url + ".");
    if (r.note) notes.push(r.note);
    if (r.truncated) notes.push("The response was larger than 5 MB, so only the first 5 MB is shown.");
    $("atRespNote").textContent = notes.join(" "); $("atRespNote").hidden = !notes.length;
    $("atRespEmpty").hidden = true; $("atResp").hidden = false;
  }

  function showError(msg) { $("atError").innerHTML = msg; $("atError").hidden = !msg; }

  // ---- sending
  function viaServer(req) {
    var headers = { "Content-Type": "application/json" };
    var token = localStorage.getItem("auth_token");
    if (token) headers.Authorization = "Bearer " + token;
    return fetch("/api/admin/api-tester/send", { method: "POST", headers: headers, body: JSON.stringify(req) })
      .then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) {
          if (res.ok) { data.bytes = b64ToBytes(data.body_base64 || ""); data.via = "server"; return data; }
          if (res.headers.get("X-Api-Tester") === "private-address") {
            // The server can't reach localhost / LAN addresses; the browser can.
            var viaBrowserRadio = $("atViaBrowser");
            viaBrowserRadio.checked = true;
            return viaBrowser(req).then(function (r) {
              r.note = "Sent from your browser, because the psofts server can't reach private addresses like localhost.";
              return r;
            });
          }
          var msg = typeof data.detail === "string" ? data.detail : "The request couldn't be sent. Please try again.";
          if (res.status === 401 || res.status === 403) msg = "Your session has ended. Log in again and retry.";
          throw new Error(msg);
        });
      });
  }
  function viaBrowser(req) {
    var started = performance.now(), h = new Headers();
    req.headers.forEach(function (x) { try { h.append(x.name, x.value); } catch (e) {} });
    var opts = { method: req.method, headers: h, redirect: "follow" };
    if (req.body) opts.body = req.body;
    return fetch(req.url, opts).then(function (res) {
      return res.arrayBuffer().then(function (buf) {
        var list = []; res.headers.forEach(function (v, k) { list.push([k, v]); });
        return { status: res.status, reason: res.statusText, url: res.url, headers: list, bytes: new Uint8Array(buf),
                 size: buf.byteLength, time_ms: Math.round(performance.now() - started), redirects: res.redirected ? [1] : [], via: "browser" };
      });
    }, function () {
      throw new Error("The browser blocked or couldn't complete this request. The API probably doesn't allow CORS from this site, " +
                      "or the server isn't reachable. For public APIs, switch \"Send via\" to <em>psofts server</em>.");
    });
  }

  function send() {
    var req = build();
    showError("");
    if (!req.url) { showError("Enter a URL to send the request to."); $("atUrl").focus(); return; }
    if (bodyType() === "json" && req.body && !validateJson()) { showError("The JSON body isn't valid. Fix it or switch the body type to raw text."); return; }
    var via = document.querySelector("input[name=atVia]:checked").value;
    $("atSend").disabled = true; $("atSendText").textContent = "Sending…";
    $("atStatus").innerHTML = '<span class="text-muted"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Waiting for response…</span>';
    (via === "browser" ? viaBrowser(req) : viaServer(req))
      .then(function (r) { showResponse(r); saveHistory(r.status); })
      .catch(function (err) {
        $("atStatus").innerHTML = "";
        showError(err.message === "Failed to fetch" ? "Couldn't reach the psofts server. Check your connection and try again." : err.message);
      })
      .finally(function () { $("atSend").disabled = false; $("atSendText").textContent = "Send"; });
  }
  $("atForm").addEventListener("submit", function (e) { e.preventDefault(); send(); });
  document.addEventListener("keydown", function (e) { if ((e.ctrlKey || e.metaKey) && e.key === "Enter") { e.preventDefault(); send(); } });

  // ---- history (auth values are left out on purpose)
  function snapshot() {
    return { method: $("atMethod").value, url: $("atUrl").value.trim(), headers: kvRead($("atHeaders"), true),
             bodyType: bodyType(), body: $("atBody").value, form: kvRead($("atFormRows"), true), authType: $("atAuthType").value,
             via: document.querySelector("input[name=atVia]:checked").value };
  }
  function restore(s) {
    $("atMethod").value = s.method || "GET"; $("atMethod").className = "form-select m-" + $("atMethod").value;
    $("atUrl").value = s.url || ""; urlToParams();
    kvFill($("atHeaders"), s.headers, counts);
    kvFill($("atFormRows"), s.form);
    $("atBody").value = s.body || "";
    var bt = document.querySelector("input[name=atBodyType][value='" + (s.bodyType || "none") + "']"); if (bt) bt.checked = true;
    $("atAuthType").value = s.authType || "none"; authUi();
    var v = document.querySelector("input[name=atVia][value='" + (s.via || "server") + "']"); if (v) v.checked = true;
    bodyUi(); counts();
  }
  function saveHistory(status) {
    var s = snapshot(); s.status = status; s.at = Date.now();
    var list = store(true).filter(function (x) { return !(x.method === s.method && x.url === s.url); });
    list.unshift(s); store(false, list.slice(0, HIST_MAX)); renderHistory();
  }
  function renderHistory() {
    var list = store(true);
    $("atHistEmpty").hidden = list.length > 0;
    $("atHist").innerHTML = list.map(function (s, i) {
      return '<li><button type="button" data-i="' + i + '" title="' + esc(s.url) + '"><span class="m m-' + esc(s.method) + '">' + esc(s.method) +
        '</span><span class="u">' + esc(s.url.replace(/^https?:\/\//, "")) + "</span></button></li>";
    }).join("");
  }
  $("atHist").addEventListener("click", function (e) {
    var b = e.target.closest("button[data-i]"); if (!b) return;
    restore(store(true)[+b.getAttribute("data-i")]); $("atUrl").focus();
  });
  $("atClearHist").addEventListener("click", function () { store(false, []); renderHistory(); });

  // ---- copy / save / cURL / reset
  function copy(text, btn) {
    var done = function () { var o = btn.innerHTML; btn.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i> Copied'; setTimeout(function () { btn.innerHTML = o; }, 1400); };
    if (navigator.clipboard) navigator.clipboard.writeText(text).then(done, function () {});
  }
  $("atCopyResp").addEventListener("click", function () { if (last) copy(last.text, this); });
  $("atSaveResp").addEventListener("click", function () {
    if (!last) return;
    var ext = /json/i.test(last.contentType) ? "json" : /html/i.test(last.contentType) ? "html" : /xml/i.test(last.contentType) ? "xml" : /text/i.test(last.contentType) ? "txt" : "bin";
    var a = document.createElement("a");
    a.href = URL.createObjectURL(new Blob([last.bytes], { type: last.contentType || "application/octet-stream" }));
    a.download = "response." + ext; a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
  });
  $("atCurl").addEventListener("click", function () {
    var r = build(); if (!r.url) { showError("Enter a URL first."); return; }
    var q = function (s) { return "'" + String(s).replace(/'/g, "'\\''") + "'"; };
    var parts = ["curl", "-X", r.method, q(r.url)];
    r.headers.forEach(function (h) { parts.push("\\\n  -H " + q(h.name + ": " + h.value)); });
    if (r.body) parts.push("\\\n  --data-raw " + q(r.body));
    copy(parts.join(" "), this);
  });
  $("atReset").addEventListener("click", function () {
    restore({}); $("atBearer").value = $("atUser").value = $("atPass").value = $("atKeyVal").value = "";
    showError(""); last = null; $("atStatus").innerHTML = ""; $("atResp").hidden = true; $("atRespEmpty").hidden = false; $("atUrl").focus();
  });

  // ---- start
  kvFill($("atParams"), [], paramsToUrl);
  kvFill($("atHeaders"), [{ name: "Accept", value: "application/json", on: true }], counts);
  kvFill($("atFormRows"), []);
  authUi(); bodyUi(); counts(); renderHistory();
})();
</script>
<?php $this->stop(); ?>

