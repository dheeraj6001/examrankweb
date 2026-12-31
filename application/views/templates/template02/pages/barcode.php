<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'barcode'; ?>


<?php $this->start('title'); ?>Barcode Generator<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.6/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<style>
  .bc-tabs{display:inline-flex;border:1px solid var(--ps-line);border-radius:99px;padding:3px;background:var(--ps-soft)}
  .bc-tabs label{margin:0;cursor:pointer}
  .bc-tabs input{position:absolute;opacity:0;pointer-events:none}
  .bc-tabs span{display:block;padding:6px 16px;border-radius:99px;font-size:.9rem;font-weight:500;color:var(--ps-muted)}
  .bc-tabs input:checked + span{background:#fff;color:var(--ps-ink);box-shadow:var(--ps-shadow-sm)}
  .bc-tabs input:focus-visible + span{outline:2px solid var(--ps-primary);outline-offset:1px}
  .bc-form label.form-label{font-weight:500;font-size:.9rem;color:var(--ps-ink);margin-bottom:4px;display:flex;justify-content:space-between}
  .bc-hint{font-size:.85rem;color:var(--ps-muted);margin-top:4px}
  .bc-opts{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px}
  .bc-color{display:flex;align-items:center;gap:8px}
  .bc-color input[type=color]{width:44px;height:38px;padding:2px;border:1px solid var(--ps-line);border-radius:8px;background:#fff}
  .bc-preview{background:var(--ps-soft);border-radius:var(--ps-radius);padding:24px;min-height:220px;display:flex;align-items:center;justify-content:center}
  .bc-preview svg{max-width:100%;height:auto;background:#fff;box-shadow:var(--ps-shadow-sm);border-radius:6px}
  .bc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;width:100%;max-height:560px;overflow:auto}
  .bc-cell{background:#fff;border:1px solid var(--ps-line);border-radius:10px;padding:10px;text-align:center}
  .bc-cell svg{max-width:100%;height:auto;box-shadow:none}
  .bc-cell.bad{border-color:#fca5a5;background:#fef2f2;color:#b91c1c;font-size:.85rem;display:flex;align-items:center;justify-content:center;min-height:90px;word-break:break-all}
  .bc-msg{border-radius:10px;padding:10px 12px;font-size:.9rem}
  .bc-msg.bad{background:#fef2f2;color:#b91c1c}
  .bc-msg.ok{background:var(--ps-soft);color:var(--ps-text)}
</style>

<?php $ui['tool_header']('barcode'); ?>


<div class="container pb-5">
  <div class="row g-4">
    <div class="col-lg-5">
      <form class="card p-4 bc-form" id="bcForm" novalidate onsubmit="return false">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 mb-0">Make</h2>
          <div class="bc-tabs" role="radiogroup" aria-label="How many barcodes">
            <label><input type="radio" name="bcMode" value="single" checked><span>One barcode</span></label>
            <label><input type="radio" name="bcMode" value="bulk"><span>Many (bulk)</span></label>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="bcFormat">Barcode type</label>
          <select class="form-select" id="bcFormat">
            <option value="CODE128" selected>Code 128 – any text (most common)</option>
            <option value="EAN13">EAN-13 – retail products (worldwide)</option>
            <option value="EAN8">EAN-8 – small retail packs</option>
            <option value="UPC">UPC-A – retail products (US / Canada)</option>
            <option value="UPCE">UPC-E – small US packs</option>
            <option value="CODE39">Code 39 – inventory, ID badges</option>
            <option value="ITF14">ITF-14 – shipping cartons</option>
            <option value="ITF">Interleaved 2 of 5 – warehouses</option>
            <option value="codabar">Codabar – libraries, blood banks</option>
            <option value="MSI">MSI – shelf labels</option>
            <option value="pharmacode">Pharmacode – pharmaceutical packaging</option>
          </select>
          <div class="bc-hint" id="bcFormatHint"></div>
        </div>

        <div class="mb-3" id="bcSingleBox">
          <label class="form-label" for="bcValue">Value</label>
          <input type="text" class="form-control form-control-lg" id="bcValue" value="PSOFTS-2026" autocomplete="off" spellcheck="false">
        </div>
        <div class="mb-3" id="bcBulkBox" hidden>
          <label class="form-label" for="bcBulk"><span>Values</span><span class="text-muted fw-normal" id="bcBulkCount"></span></label>
          <textarea class="form-control" id="bcBulk" rows="7" spellcheck="false" placeholder="One value per line (up to 300)">ITEM-0001
ITEM-0002
ITEM-0003
ITEM-0004</textarea>
        </div>

        <h3 class="h6 mt-2 mb-2">Look</h3>
        <div class="bc-opts">
          <div>
            <label class="form-label" for="bcWidth"><span>Bar width</span><span id="bcWidthVal">2</span></label>
            <input type="range" class="form-range" id="bcWidth" min="1" max="4" step="1" value="2">
          </div>
          <div>
            <label class="form-label" for="bcHeight"><span>Height</span><span id="bcHeightVal">80 px</span></label>
            <input type="range" class="form-range" id="bcHeight" min="30" max="160" step="5" value="80">
          </div>
          <div>
            <label class="form-label" for="bcFont"><span>Text size</span><span id="bcFontVal">18</span></label>
            <input type="range" class="form-range" id="bcFont" min="10" max="32" step="1" value="18">
          </div>
          <div>
            <label class="form-label" for="bcMargin"><span>Margin</span><span id="bcMarginVal">10 px</span></label>
            <input type="range" class="form-range" id="bcMargin" min="0" max="40" step="2" value="10">
          </div>
          <div>
            <label class="form-label" for="bcColor">Bars</label>
            <div class="bc-color"><input type="color" id="bcColor" value="#000000"><span id="bcColorVal" class="small text-muted">#000000</span></div>
          </div>
          <div>
            <label class="form-label" for="bcBg">Background</label>
            <div class="bc-color"><input type="color" id="bcBg" value="#ffffff"><span id="bcBgVal" class="small text-muted">#ffffff</span></div>
          </div>
        </div>
        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="bcShowText" checked>
          <label class="form-check-label" for="bcShowText">Show the value under the bars</label>
        </div>
        <p class="small text-muted mt-2 mb-0">Scanners need dark bars on a light background. Keep enough contrast and a margin around the code.</p>
      </form>
    </div>

    <div class="col-lg-7">
      <div class="card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h5 mb-0">Preview</h2>
          <span class="small text-muted" id="bcSummary"></span>
        </div>
        <div class="bc-preview" id="bcPreview" aria-live="polite"></div>
        <div class="bc-msg mt-3" id="bcMsg" hidden></div>
        <div class="d-flex flex-wrap gap-2 mt-3" id="bcSingleActions">
          <button type="button" class="btn btn-primary" id="bcPng"><i class="fas fa-download" aria-hidden="true"></i> Download PNG</button>
          <button type="button" class="btn btn-outline-secondary" id="bcSvg"><i class="fas fa-bezier-curve" aria-hidden="true"></i> Download SVG</button>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3 d-none" id="bcBulkActions">
          <button type="button" class="btn btn-primary" id="bcZip"><i class="fas fa-file-zipper" aria-hidden="true"></i> Download all (ZIP of PNGs)</button>
          <button type="button" class="btn btn-outline-secondary" id="bcPrint"><i class="fas fa-print" aria-hidden="true"></i> Print label sheet</button>
        </div>
        <p class="small text-muted mt-2 mb-0">PNG files are saved at 3× size so they stay sharp when printed. SVG scales to any size.</p>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">
    <div class="col-lg-6">
      <div class="card p-4 h-100">
        <h2 class="h5">Which barcode should I use?</h2>
        <p class="text-muted mb-2"><strong>Selling in shops?</strong> Use <strong>EAN-13</strong> (or <strong>UPC-A</strong> in the US and Canada). The number must come from GS1 for products sold in retail stores.</p>
        <p class="text-muted mb-2"><strong>Inside your business</strong> (stock, assets, tickets, ID cards)? <strong>Code 128</strong> takes any text and is read by every scanner.</p>
        <p class="text-muted mb-0"><strong>Shipping cartons?</strong> <strong>ITF-14</strong> is the standard for outer boxes.</p>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card p-4 h-100">
        <h2 class="h5">Good to know</h2>
        <p class="text-muted mb-2"><strong>Check digits are added for you.</strong> Type 12 digits for EAN-13 (7 for EAN-8, 11 for UPC-A) and the last digit is calculated. If you type the full number, it's checked.</p>
        <p class="text-muted mb-2"><strong>Printing labels?</strong> Use bulk mode, then <em>Print label sheet</em>, or download the ZIP for your label software.</p>
        <p class="text-muted mb-0"><strong>Private:</strong> barcodes are made in your browser. Nothing you type is uploaded.</p>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  "use strict";
  var MAX_BULK = 300, PNG_SCALE = 3;
  var $ = function (id) { return document.getElementById(id); };

  // What each type accepts, in words, plus a quick check so the message can
  // say what's wrong before JsBarcode just refuses.
  var FORMATS = {
    CODE128: { hint: "Letters, numbers and symbols (any standard keyboard text).", test: /^[\x20-\x7E]+$/, example: "PSOFTS-2026" },
    EAN13: { hint: "12 digits (the 13th, a check digit, is added) or all 13 digits.", test: /^\d{12,13}$/, example: "590123412345" },
    EAN8: { hint: "7 digits (the 8th, a check digit, is added) or all 8 digits.", test: /^\d{7,8}$/, example: "9638507" },
    UPC: { hint: "11 digits (the 12th, a check digit, is added) or all 12 digits.", test: /^\d{11,12}$/, example: "03600029145" },
    UPCE: { hint: "6 digits, or 8 digits starting with 0 or 1.", test: /^(\d{6}|[01]\d{7})$/, example: "123456" },
    CODE39: { hint: "Capital letters A–Z, digits, spaces and - . $ / + %", test: /^[0-9A-Z \-.$/+%]+$/, example: "ABC-123" },
    ITF14: { hint: "13 digits (the check digit is added) or all 14 digits.", test: /^\d{13,14}$/, example: "1540014128876" },
    ITF: { hint: "Digits only, an even number of them.", test: /^(\d\d)+$/, example: "123456" },
    codabar: { hint: "Digits and - $ : / . + — may start and end with A, B, C or D.", test: /^[A-Da-d]?[0-9\-$:/.+]+[A-Da-d]?$/, example: "A40156B" },
    MSI: { hint: "Digits only.", test: /^\d+$/, example: "1234567" },
    pharmacode: { hint: "A whole number from 3 to 131070.", test: /^\d+$/, range: [3, 131070], example: "1234" }
  };

  // GS1 check digit (EAN, UPC, ITF-14): from the right, digits are weighted 3, 1, 3, 1…
  var FULL_LENGTH = { EAN13: 13, EAN8: 8, UPC: 12, ITF14: 14 };
  function withCheckDigit(format, value) {
    var len = FULL_LENGTH[format];
    if (!len || value.length !== len - 1) return value;
    var sum = 0;
    for (var i = value.length - 1, w = 3; i >= 0; i--, w = 4 - w) sum += Number(value[i]) * w;
    return value + String((10 - sum % 10) % 10);
  }

  function mode() { return document.querySelector('input[name="bcMode"]:checked').value; }

  function options(scale) {
    scale = scale || 1;
    return {
      format: $("bcFormat").value,
      width: Number($("bcWidth").value) * scale,
      height: Number($("bcHeight").value) * scale,
      fontSize: Number($("bcFont").value) * scale,
      margin: Number($("bcMargin").value) * scale,
      lineColor: $("bcColor").value,
      background: $("bcBg").value,
      displayValue: $("bcShowText").checked,
      font: "Helvetica, Arial, sans-serif",
      textMargin: 4 * scale
    };
  }

  function precheck(format, value) {
    var f = FORMATS[format];
    if (!value) return "Type a value to encode.";
    if (format === "CODE39") value = value.toUpperCase();
    if (!f.test.test(value)) return "This value doesn't fit " + $("bcFormat").selectedOptions[0].text.split(" – ")[0] + ": " + f.hint;
    if (f.range) {
      var n = Number(value);
      if (n < f.range[0] || n > f.range[1]) return "Pharmacode must be a number from 3 to 131070.";
    }
    return null;
  }

  // Draws one barcode into `target` (svg or canvas). Returns null, or why it
  // couldn't be drawn (a wrong check digit, for example).
  function draw(target, value, opts) {
    var format = opts.format;
    if (format === "CODE39") value = value.toUpperCase();
    var problem = precheck(format, value);
    if (problem) return problem;
    var ok = true;
    try {
      JsBarcode(target, value, Object.assign({}, opts, { valid: function (v) { ok = v; } }));
    } catch (e) {
      ok = false;
    }
    if (!ok) {
      return /^(EAN13|EAN8|UPC|ITF14)$/.test(format)
        ? "The last digit isn't a valid check digit. Leave it off and it will be calculated."
        : "This value can't be encoded as " + $("bcFormat").selectedOptions[0].text.split(" – ")[0] + ".";
    }
    return null;
  }

  function newSvg() { return document.createElementNS("http://www.w3.org/2000/svg", "svg"); }

  function showMsg(text, bad) {
    var m = $("bcMsg");
    m.textContent = text || "";
    m.className = "bc-msg mt-3 " + (bad ? "bad" : "ok");
    m.hidden = !text;
  }

  function bulkValues() {
    return $("bcBulk").value.split(/\r?\n/).map(function (s) { return s.trim(); }).filter(Boolean);
  }

  var current = []; // [{value, svg}] that drew successfully

  function render() {
    var opts = options(1), preview = $("bcPreview");
    preview.textContent = "";
    current = [];
    $("bcFormatHint").textContent = FORMATS[opts.format].hint;

    if (mode() === "single") {
      var value = $("bcValue").value.trim();
      var svg = newSvg();
      var problem = draw(svg, value, opts);
      if (problem) {
        showMsg(problem, true);
        $("bcSummary").textContent = "";
      } else {
        preview.appendChild(svg);
        current.push({ value: value, svg: svg });
        showMsg("", false);
        var full = withCheckDigit(opts.format, value);
        $("bcSummary").textContent = full !== value ? "Check digit " + full.slice(-1) + " added: " + full : "";
      }
      $("bcPng").disabled = $("bcSvg").disabled = !!problem;
      return;
    }

    var values = bulkValues(), over = values.length > MAX_BULK;
    values = values.slice(0, MAX_BULK);
    $("bcBulkCount").textContent = values.length + (values.length === 1 ? " value" : " values");
    var grid = document.createElement("div");
    grid.className = "bc-grid";
    var bad = 0;
    values.forEach(function (v) {
      var cell = document.createElement("div");
      cell.className = "bc-cell";
      var svg = newSvg();
      var problem = draw(svg, v, opts);
      if (problem) {
        bad++;
        cell.classList.add("bad");
        cell.textContent = v + " – " + problem.split(":")[0];
        cell.title = problem;
      } else {
        cell.appendChild(svg);
        current.push({ value: v, svg: svg });
      }
      grid.appendChild(cell);
    });
    preview.appendChild(grid);
    var notes = [];
    if (!values.length) notes.push("Type one value per line.");
    if (bad) notes.push(bad + (bad === 1 ? " value doesn't" : " values don't") + " fit this barcode type and will be skipped. " + FORMATS[opts.format].hint);
    if (over) notes.push("Only the first " + MAX_BULK + " lines are used.");
    showMsg(notes.join(" "), bad > 0 || !values.length);
    $("bcSummary").textContent = current.length + " ready";
    $("bcZip").disabled = $("bcPrint").disabled = !current.length;
  }

  var timer = null;
  function schedule() { clearTimeout(timer); timer = setTimeout(render, 120); }

  // ---- Downloads -----------------------------------------------------------

  function safeName(value) {
    return (value.replace(/[^A-Za-z0-9._-]+/g, "_").replace(/^_+|_+$/g, "").slice(0, 60) || "barcode");
  }

  function pngBlob(value) {
    var canvas = document.createElement("canvas");
    if (draw(canvas, value, options(PNG_SCALE))) return Promise.resolve(null);
    return new Promise(function (resolve) { canvas.toBlob(resolve, "image/png"); });
  }

  function save(blob, name) {
    var url = URL.createObjectURL(blob), a = document.createElement("a");
    a.href = url; a.download = name;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  function svgText(svg) {
    var copy = svg.cloneNode(true);
    copy.setAttribute("xmlns", "http://www.w3.org/2000/svg");
    return '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n' + new XMLSerializer().serializeToString(copy);
  }

  $("bcPng").addEventListener("click", function () {
    if (!current.length) return;
    var v = current[0].value;
    pngBlob(v).then(function (b) { if (b) save(b, "barcode-" + safeName(v) + ".png"); });
  });

  $("bcSvg").addEventListener("click", function () {
    if (!current.length) return;
    save(new Blob([svgText(current[0].svg)], { type: "image/svg+xml" }), "barcode-" + safeName(current[0].value) + ".svg");
  });

  $("bcZip").addEventListener("click", function () {
    if (!current.length) return;
    var btn = this, zip = new JSZip(), used = {};
    btn.disabled = true;
    var jobs = current.map(function (item) {
      return pngBlob(item.value).then(function (b) {
        if (!b) return;
        var base = safeName(item.value), name = base + ".png", n = 1;
        while (used[name.toLowerCase()]) name = base + "-" + (++n) + ".png";
        used[name.toLowerCase()] = true;
        zip.file(name, b);
      });
    });
    Promise.all(jobs)
      .then(function () { return zip.generateAsync({ type: "blob", compression: "STORE" }); })
      .then(function (blob) { save(blob, "barcodes.zip"); })
      .catch(function () { showMsg("Sorry, we couldn't build the ZIP. Please try again.", true); })
      .finally(function () { btn.disabled = false; });
  });

  // Prints through a hidden frame holding only the labels.
  $("bcPrint").addEventListener("click", function () {
    if (!current.length) return;
    var cells = current.map(function (item) {
      var copy = item.svg.cloneNode(true);
      copy.setAttribute("xmlns", "http://www.w3.org/2000/svg");
      return '<div class="cell">' + new XMLSerializer().serializeToString(copy) + "</div>";
    }).join("");
    var frame = document.createElement("iframe");
    frame.style.cssText = "position:fixed;right:0;bottom:0;width:0;height:0;border:0";
    frame.setAttribute("aria-hidden", "true");
    frame.srcdoc = "<!doctype html><html><head><meta charset='utf-8'><title>Barcodes</title><style>" +
      "@page{margin:10mm}body{margin:0;font-family:Helvetica,Arial,sans-serif}" +
      ".grid{display:grid;grid-template-columns:repeat(3,1fr);gap:6mm}" +
      ".cell{border:1px dashed #ccc;padding:3mm;text-align:center;break-inside:avoid}.cell svg{max-width:100%;height:auto}" +
      "</style></head><body><div class='grid'>" + cells + "</div></body></html>";
    frame.onload = function () {
      frame.contentWindow.focus();
      frame.contentWindow.print();
      setTimeout(function () { frame.remove(); }, 60000);
    };
    document.body.appendChild(frame);
  });

  // ---- Wiring --------------------------------------------------------------

  document.querySelectorAll('input[name="bcMode"]').forEach(function (r) {
    r.addEventListener("change", function () {
      var single = mode() === "single";
      $("bcSingleBox").hidden = !single;
      $("bcBulkBox").hidden = single;
      // d-none, not `hidden`: Bootstrap's d-flex would override the attribute.
      $("bcSingleActions").classList.toggle("d-none", !single);
      $("bcBulkActions").classList.toggle("d-none", single);
      render();
    });
  });

  // Switching type: offer a value that fits, unless the current one already does.
  $("bcFormat").addEventListener("change", function () {
    var f = FORMATS[this.value], input = $("bcValue");
    if (precheck(this.value, input.value.trim())) input.value = f.example;
    render();
  });

  [["bcWidth", ""], ["bcHeight", " px"], ["bcFont", ""], ["bcMargin", " px"]].forEach(function (pair) {
    $(pair[0]).addEventListener("input", function () { $(pair[0] + "Val").textContent = this.value + pair[1]; schedule(); });
  });
  ["bcColor", "bcBg"].forEach(function (id) {
    $(id).addEventListener("input", function () { $(id + "Val").textContent = this.value; schedule(); });
  });
  ["bcValue", "bcBulk"].forEach(function (id) { $(id).addEventListener("input", schedule); });
  $("bcShowText").addEventListener("change", render);

  render();
})();
</script>
<?php $this->stop(); ?>

