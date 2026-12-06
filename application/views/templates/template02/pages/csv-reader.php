<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'csv-reader'; ?>


<?php $this->start('title'); ?>CSV Viewer<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<style>
  .cv-drop{border:2px dashed var(--ps-line);border-radius:var(--ps-radius);padding:44px 20px;text-align:center;cursor:pointer;background:var(--ps-soft);transition:border-color .2s,background .2s;display:block}
  .cv-drop:hover,.cv-drop.is-over{border-color:var(--ps-primary);background:var(--ps-tint)}
  .cv-drop i{font-size:2.4rem;color:#14b8a6;margin-bottom:10px}
  .cv-drop p{margin:0;color:var(--ps-muted)}
  .cv-or{display:flex;align-items:center;gap:12px;color:var(--ps-muted);font-size:.85rem;margin:18px 0}
  .cv-or::before,.cv-or::after{content:"";flex:1;height:1px;background:var(--ps-line)}
  .cv-paste{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.85rem}

  .cv-filebar{display:flex;flex-wrap:wrap;align-items:center;gap:12px 16px}
  .cv-filebar .icon{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:#ccfbf1;color:#0f766e;font-size:1.2rem;flex:none}
  .cv-filebar .name{font-weight:600;color:var(--ps-ink);word-break:break-all;line-height:1.25}
  .cv-stats{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}
  .cv-stat{font-size:.78rem;padding:2px 9px;border-radius:99px;background:var(--ps-soft);border:1px solid var(--ps-line);color:var(--ps-text);white-space:nowrap}
  .cv-opts{display:flex;flex-wrap:wrap;align-items:center;gap:10px}
  .cv-opts .form-select{width:auto}

  .cv-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
  .cv-search{position:relative;flex:1 1 240px;max-width:420px}
  .cv-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--ps-muted);font-size:.85rem}
  .cv-search input{padding-left:34px}
  .cv-colmenu{max-height:340px;overflow:auto;min-width:240px}
  .cv-colmenu label{display:flex;align-items:center;gap:8px;padding:4px 14px;margin:0;cursor:pointer;font-size:.9rem}
  .cv-colmenu label:hover{background:var(--ps-soft)}

  .cv-card{border:1px solid var(--ps-line);border-radius:var(--ps-radius);background:#fff;overflow:hidden}
  .cv-scroll{overflow:auto;max-height:70vh}
  .cv-card.is-full{position:fixed;inset:12px;z-index:1080;display:flex;flex-direction:column;box-shadow:var(--ps-shadow-lg)}
  .cv-card.is-full .cv-scroll{max-height:none;flex:1}
  .cv-table{border-collapse:separate;border-spacing:0;width:max-content;min-width:100%;font-size:.88rem}
  .cv-table th,.cv-table td{padding:7px 12px;border-bottom:1px solid var(--ps-line);border-right:1px solid #f1f5f9;max-width:340px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;vertical-align:top}
  .cv-wrap .cv-table td{white-space:pre-wrap;word-break:break-word}
  .cv-table thead th{position:sticky;top:0;z-index:2;background:#f8fafc;font-weight:600;color:var(--ps-ink);text-align:left;padding:0;border-bottom:1px solid #cbd5e1}
  .cv-table thead th .h{display:flex;align-items:center;gap:6px;padding:8px 8px 8px 12px}
  .cv-table thead th .sort{all:unset;cursor:pointer;display:flex;align-items:center;gap:6px;flex:1;min-width:0}
  .cv-table thead th .sort span{overflow:hidden;text-overflow:ellipsis}
  .cv-table thead th .sort:focus-visible,.cv-table thead th .info:focus-visible{outline:2px solid var(--ps-primary);border-radius:4px}
  .cv-table thead th .arrow{color:#cbd5e1;font-size:.7rem}
  .cv-table thead th[aria-sort] .arrow{color:var(--ps-primary)}
  .cv-table thead th .type{font-size:.65rem;font-weight:600;text-transform:uppercase;letter-spacing:.03em;color:var(--ps-muted);background:#e2e8f0;border-radius:4px;padding:1px 5px;flex:none}
  .cv-table thead th .info{all:unset;cursor:pointer;color:var(--ps-muted);padding:2px 4px;font-size:.8rem}
  .cv-table thead th .info:hover{color:var(--ps-primary)}
  .cv-table .rn{position:sticky;left:0;z-index:1;background:#f8fafc;color:var(--ps-muted);text-align:right;font-variant-numeric:tabular-nums;font-size:.78rem;min-width:52px;border-right:1px solid #cbd5e1}
  .cv-table thead .rn{z-index:3;padding:8px 12px}
  .cv-table td.num{text-align:right;font-variant-numeric:tabular-nums}
  .cv-table td.empty{background:repeating-linear-gradient(135deg,transparent 0 6px,#f8fafc 6px 12px)}
  .cv-table tbody tr:hover td{background:#f5f3ff}
  .cv-table tbody tr:hover td.rn{background:#ede9fe}
  .cv-table mark{background:#fef08a;padding:0;border-radius:2px}
  .cv-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding:10px 14px;border-top:1px solid var(--ps-line);background:var(--ps-soft);font-size:.88rem}
  .cv-foot .form-select{width:auto}
  .cv-pager{display:flex;align-items:center;gap:4px}
  .cv-pager input{width:64px;text-align:center}
  .cv-empty{padding:48px 20px;text-align:center;color:var(--ps-muted)}

  .cv-panel{position:fixed;top:0;right:0;bottom:0;width:min(380px,100%);background:#fff;z-index:1090;box-shadow:var(--ps-shadow-lg);transform:translateX(100%);transition:transform .2s;display:flex;flex-direction:column}
  .cv-panel.is-open{transform:none}
  .cv-panel header{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:16px 18px;border-bottom:1px solid var(--ps-line)}
  .cv-panel .body{padding:16px 18px;overflow:auto}
  .cv-kv{display:grid;grid-template-columns:1fr auto;gap:6px 12px;font-size:.9rem;margin-bottom:18px}
  .cv-kv dt{font-weight:400;color:var(--ps-muted)}
  .cv-kv dd{margin:0;text-align:right;font-weight:500;color:var(--ps-ink);font-variant-numeric:tabular-nums;word-break:break-word}
  .cv-top{list-style:none;padding:0;margin:0;font-size:.88rem}
  .cv-top li{position:relative;display:flex;justify-content:space-between;gap:10px;padding:5px 8px;border-radius:6px;margin-bottom:3px;overflow:hidden}
  .cv-top li .bar{position:absolute;inset:0 auto 0 0;background:#ccfbf1;z-index:0}
  .cv-top li span{position:relative;z-index:1}
  .cv-top li .v{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .cv-backdrop{position:fixed;inset:0;background:rgb(15 23 42 / .3);z-index:1085}
</style>

<?php $ui['tool_header']('csv-reader'); ?>


<div class="container pb-5">

  
  <section class="card p-4" id="cvStart" aria-labelledby="cvStartTitle">
    <div class="row g-4">
      <div class="col-lg-7">
        <h2 class="visually-hidden" id="cvStartTitle">Open a CSV</h2>
        <label class="cv-drop" id="cvDrop" for="cvInput">
          <i class="fas fa-file-csv" aria-hidden="true"></i>
          <h3 class="h5 mb-1">Drop a CSV file here or click to choose</h3>
          <p>CSV, TSV or TXT. It opens in your browser and is never uploaded.</p>
          <input type="file" id="cvInput" accept=".csv,.tsv,.txt,text/csv,text/tab-separated-values,text/plain" hidden>
        </label>
        <div class="cv-or">or</div>
        <label class="form-label fw-medium" for="cvPaste">Paste CSV text</label>
        <textarea class="form-control cv-paste" id="cvPaste" rows="4" placeholder="name,email,city&#10;Asha,asha@example.com,Pune"></textarea>
        <div class="d-flex flex-wrap gap-2 mt-2">
          <button type="button" class="btn btn-primary" id="cvPasteGo" disabled><i class="fas fa-table me-1" aria-hidden="true"></i> View pasted text</button>
          <button type="button" class="btn btn-outline-secondary" id="cvSample"><i class="fas fa-wand-magic-sparkles me-1" aria-hidden="true"></i> Try a sample</button>
        </div>
        <div id="cvError" class="alert alert-danger mt-3 mb-0" role="alert" hidden></div>
      </div>
      <div class="col-lg-5">
        <h2 class="h5">What you can do</h2>
        <ul class="text-muted ps-3 mb-3">
          <li class="mb-1">Read any CSV as a tidy table, even files with quoted commas and line breaks inside cells</li>
          <li class="mb-1">Search every cell and sort any column, numbers and dates included</li>
          <li class="mb-1">See a summary of each column: empty cells, unique values, min, max and average</li>
          <li class="mb-1">Hide columns you don't need</li>
          <li class="mb-1">Download what you see as CSV or JSON, or copy it into Excel</li>
        </ul>
        <h2 class="h5">Private by design</h2>
        <p class="text-muted mb-0">Your file is read by JavaScript in this tab. Nothing is uploaded, so it's safe for customer lists and reports.</p>
      </div>
    </div>
  </section>

  
  <section class="card p-3 p-md-4 mb-3" id="cvFile" hidden aria-label="File">
    <div class="cv-filebar">
      <span class="icon" aria-hidden="true"><i class="fas fa-file-csv"></i></span>
      <div class="flex-grow-1" style="min-width:200px">
        <div class="name" id="cvName"></div>
        <div class="cv-stats" id="cvStats"></div>
      </div>
      <div class="cv-opts">
        <label class="visually-hidden" for="cvDelim">Separator</label>
        <select class="form-select form-select-sm" id="cvDelim" title="Separator">
          <option value="auto">Separator: auto</option>
          <option value=",">Comma ,</option>
          <option value=";">Semicolon ;</option>
          <option value="&#9;">Tab</option>
          <option value="|">Pipe |</option>
        </select>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" id="cvHeader" checked>
          <label class="form-check-label small" for="cvHeader">First row is headers</label>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="cvClose"><i class="fas fa-arrow-rotate-left me-1" aria-hidden="true"></i> Open another</button>
      </div>
    </div>
    <div id="cvWarn" class="alert alert-warning small mt-3 mb-0" hidden></div>
  </section>

  
  <section id="cvView" hidden aria-label="Table">
    <div class="cv-toolbar mb-2">
      <div class="cv-search">
        <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
        <label class="visually-hidden" for="cvSearch">Search all cells</label>
        <input type="search" class="form-control" id="cvSearch" placeholder="Search all cells" autocomplete="off">
      </div>
      <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="cvColsBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
          <i class="fas fa-table-columns me-1" aria-hidden="true"></i> Columns <span id="cvColsCount"></span>
        </button>
        <div class="dropdown-menu cv-colmenu" aria-labelledby="cvColsBtn">
          <div class="d-flex gap-2 px-3 pb-2 border-bottom mb-1">
            <button type="button" class="btn btn-link btn-sm p-0" id="cvColsAll">Show all</button>
            <button type="button" class="btn btn-link btn-sm p-0" id="cvColsNone">Hide all</button>
          </div>
          <div id="cvColsList"></div>
        </div>
      </div>
      <button type="button" class="btn btn-outline-secondary" id="cvWrapBtn" aria-pressed="false" title="Show long text on several lines"><i class="fas fa-align-left me-1" aria-hidden="true"></i> Wrap text</button>
      <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="cvExportBtn" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fas fa-download me-1" aria-hidden="true"></i> Export
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="cvExportBtn">
          <li><h6 class="dropdown-header" id="cvExportNote">Rows and columns you can see</h6></li>
          <li><button class="dropdown-item" type="button" data-export="csv"><i class="fas fa-file-csv fa-fw me-2" aria-hidden="true"></i>Download CSV</button></li>
          <li><button class="dropdown-item" type="button" data-export="json"><i class="fas fa-code fa-fw me-2" aria-hidden="true"></i>Download JSON</button></li>
          <li><button class="dropdown-item" type="button" data-export="copy"><i class="fas fa-copy fa-fw me-2" aria-hidden="true"></i>Copy for Excel / Sheets</button></li>
        </ul>
      </div>
      <button type="button" class="btn btn-outline-secondary ms-auto" id="cvFullBtn" aria-pressed="false" title="Full screen"><i class="fas fa-expand" aria-hidden="true"></i><span class="visually-hidden">Full screen</span></button>
    </div>

    <div class="cv-card" id="cvCard">
      <div class="cv-scroll" id="cvScroll">
        <table class="cv-table" id="cvTable">
          <thead><tr id="cvHead"></tr></thead>
          <tbody id="cvBody"></tbody>
        </table>
        <div class="cv-empty" id="cvNoMatch" hidden><i class="fas fa-magnifying-glass mb-2 d-block fs-4" aria-hidden="true"></i>No rows match your search.</div>
      </div>
      <div class="cv-foot">
        <span id="cvShowing" aria-live="polite"></span>
        <div class="d-flex flex-wrap align-items-center gap-3">
          <label class="d-flex align-items-center gap-2 mb-0">Rows per page
            <select class="form-select form-select-sm" id="cvPageSize">
              <option>50</option><option selected>100</option><option>250</option><option>500</option>
            </select>
          </label>
          <nav class="cv-pager" aria-label="Pages">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cvFirst" aria-label="First page"><i class="fas fa-angles-left" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cvPrev" aria-label="Previous page"><i class="fas fa-angle-left" aria-hidden="true"></i></button>
            <label class="visually-hidden" for="cvPageNo">Page</label>
            <input type="number" class="form-control form-control-sm" id="cvPageNo" min="1" value="1">
            <span class="text-muted" id="cvPageOf"></span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cvNext" aria-label="Next page"><i class="fas fa-angle-right" aria-hidden="true"></i></button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cvLast" aria-label="Last page"><i class="fas fa-angles-right" aria-hidden="true"></i></button>
          </nav>
        </div>
      </div>
    </div>
  </section>
</div>


<div class="cv-backdrop" id="cvBackdrop" hidden></div>
<aside class="cv-panel" id="cvPanel" role="dialog" aria-modal="true" aria-labelledby="cvPanelTitle" hidden>
  <header>
    <div style="min-width:0">
      <div class="small text-muted" id="cvPanelType"></div>
      <h2 class="h5 mb-0 text-break" id="cvPanelTitle"></h2>
    </div>
    <button type="button" class="btn-close" id="cvPanelClose" aria-label="Close"></button>
  </header>
  <div class="body" id="cvPanelBody"></div>
</aside>

<script src="<?= e($this->asset('js/csv-reader.js', true)) ?>"></script>
<?php $this->stop(); ?>

