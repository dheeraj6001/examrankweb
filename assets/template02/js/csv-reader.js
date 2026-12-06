/* psofts CSV Viewer (themes/psofts/pages/csv-reader.html).
 *
 * Flow: a file or pasted text -> decode() -> parse() -> buildTable() sets up
 * `table` (headers, rows, column types) -> refreshView() filters and sorts row
 * indexes into `view` -> render() draws one page of it. Everything runs in the
 * browser; nothing is uploaded.
 */
(function () {
  "use strict";

  var PREVIEW_CHARS = 40;          // longer cells get a tooltip with the full text
  var SLOW_BYTES = 50 * 1024 * 1024;
  var MAX_BYTES = 300 * 1024 * 1024;
  var DELIMS = [",", ";", "\t", "|"];
  var DELIM_NAMES = { ",": "Comma", ";": "Semicolon", "\t": "Tab", "|": "Pipe" };

  var $ = function (id) { return document.getElementById(id); };

  // source: {name, size, text, encoding}; table: {headers, rows, types, hidden, ragged};
  // view: row indexes after search and sort.
  var state = { source: null, delim: ",", table: null, view: [], page: 0, pageSize: 100, sort: null, query: "" };

  // ---- Small helpers ---------------------------------------------------------

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function fmtBytes(b) {
    if (b < 1024) return b + " B";
    if (b < 1048576) return (b / 1024).toFixed(1) + " KB";
    return (b / 1048576).toFixed(1) + " MB";
  }
  var nf = new Intl.NumberFormat("en-IN", { maximumFractionDigits: 4 });
  function fmtNum(n) { return nf.format(n); }
  function plural(n, one, many) { return fmtNum(n) + " " + (n === 1 ? one : many); }
  function show(id, on) { $(id).hidden = !on; }
  function showError(msg) { $("cvError").textContent = msg; show("cvError", !!msg); }
  function toast(text) {
    var t = document.createElement("div");
    t.className = "ps-toast";
    t.setAttribute("role", "status");
    t.textContent = text;
    document.body.appendChild(t);
    setTimeout(function () { t.remove(); }, 2600);
  }
  function download(name, text, type) {
    var url = URL.createObjectURL(new Blob([text], { type: type }));
    var a = document.createElement("a");
    a.href = url; a.download = name;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  // ---- Reading the file --------------------------------------------------------

  // Text from raw bytes: honours a UTF-8/UTF-16 byte-order mark, otherwise tries
  // UTF-8 and falls back to Windows-1252 (what Excel on Windows usually saves).
  function decode(buf) {
    var b = new Uint8Array(buf, 0, Math.min(3, buf.byteLength));
    if (b[0] === 0xEF && b[1] === 0xBB && b[2] === 0xBF) return { text: new TextDecoder("utf-8").decode(buf.slice(3)), encoding: "UTF-8" };
    if (b[0] === 0xFF && b[1] === 0xFE) return { text: new TextDecoder("utf-16le").decode(buf.slice(2)), encoding: "UTF-16" };
    if (b[0] === 0xFE && b[1] === 0xFF) return { text: new TextDecoder("utf-16be").decode(buf.slice(2)), encoding: "UTF-16" };
    try {
      return { text: new TextDecoder("utf-8", { fatal: true }).decode(buf), encoding: "UTF-8" };
    } catch (err) {
      return { text: new TextDecoder("windows-1252").decode(buf), encoding: "Windows-1252" };
    }
  }

  // RFC 4180 parser: quoted cells may hold the separator, "" for a quote, and line
  // breaks. Returns {rows, unclosed}; stops after maxRows when given.
  function parse(text, delim, maxRows) {
    var rows = [], row = [], cell = "", i = 0, n = text.length, quoted = false;
    var D = delim.charCodeAt(0), Q = 34, CR = 13, LF = 10;
    var limit = maxRows || Infinity;
    while (i < n) {
      var c = text.charCodeAt(i);
      if (quoted) {
        if (c === Q) {
          if (text.charCodeAt(i + 1) === Q) { cell += '"'; i += 2; continue; }
          quoted = false; i++; continue;
        }
        var next = text.indexOf('"', i);
        if (next === -1) { cell += text.slice(i); i = n; break; }
        cell += text.slice(i, next); i = next; continue;
      }
      if (c === Q && cell === "") { quoted = true; i++; continue; }
      if (c === D) { row.push(cell); cell = ""; i++; continue; }
      if (c === CR || c === LF) {
        row.push(cell); cell = "";
        rows.push(row); row = [];
        if (rows.length >= limit) return { rows: rows, unclosed: false };
        i += (c === CR && text.charCodeAt(i + 1) === LF) ? 2 : 1;
        continue;
      }
      cell += text[i]; i++;
    }
    if (cell !== "" || row.length) { row.push(cell); rows.push(row); }
    // Blank lines (e.g. at the end of the file) aren't rows.
    rows = rows.filter(function (r) { return r.length > 1 || r[0] !== ""; });
    return { rows: rows, unclosed: quoted };
  }

  // The separator that splits the first lines into the same number of cells most often.
  function detectDelim(text) {
    var sample = text.slice(0, 64 * 1024), best = ",", bestScore = -1;
    DELIMS.forEach(function (d) {
      var rows = parse(sample, d, 30).rows;
      if (!rows.length) return;
      var counts = {};
      rows.forEach(function (r) { counts[r.length] = (counts[r.length] || 0) + 1; });
      var width = 1, agree = 0;
      Object.keys(counts).forEach(function (k) {
        if (counts[k] > agree || (counts[k] === agree && +k > width)) { agree = counts[k]; width = +k; }
      });
      var score = width > 1 ? agree * 1000 + width : 0;
      if (score > bestScore) { bestScore = score; best = d; }
    });
    return best;
  }

  // ---- Values: numbers and dates ---------------------------------------------------

  var NUM_RE = /^[-+]?[₹$€£]?\s?[-+]?(\d{1,3}(,\d{2,3})+|\d+)?(\.\d+)?%?$/;
  function toNum(v) {
    var s = v.trim();
    if (!s || !NUM_RE.test(s) || !/\d/.test(s)) return NaN;
    var neg = /^-|^[₹$€£]\s?-/.test(s);
    var n = parseFloat(s.replace(/[^\d.]/g, ""));
    return neg ? -n : n;
  }
  // ISO dates, and dd/mm/yyyy (day first unless the second part can't be a month).
  function toDate(v) {
    var s = v.trim(), m;
    if ((m = /^(\d{4})-(\d{1,2})-(\d{1,2})(?:[ T](\d{1,2}):(\d{2})(?::(\d{2}))?)?/.exec(s))) {
      return Date.UTC(+m[1], m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0), +(m[6] || 0));
    }
    if ((m = /^(\d{1,2})[\/.\-](\d{1,2})[\/.\-](\d{4})$/.exec(s))) {
      var a = +m[1], b = +m[2], day = a, mon = b;
      if (b > 12 && a <= 12) { day = b; mon = a; }
      if (mon < 1 || mon > 12 || day < 1 || day > 31) return NaN;
      return Date.UTC(+m[3], mon - 1, day);
    }
    if ((m = /^(\d{1,2})[ \-]([A-Za-z]{3,9})[ \-,]+(\d{4})$/.exec(s))) {
      var t = Date.parse(m[1] + " " + m[2] + " " + m[3]);
      return isNaN(t) ? NaN : t;
    }
    return NaN;
  }
  function fmtDate(t) {
    return new Date(t).toLocaleDateString("en-IN", { day: "numeric", month: "short", year: "numeric", timeZone: "UTC" });
  }

  // "number", "date" or "text", from up to 2,000 filled cells.
  function columnType(rows, c) {
    var seen = 0, nums = 0, dates = 0;
    for (var r = 0; r < rows.length && seen < 2000; r++) {
      var v = rows[r][c];
      if (!v || !v.trim()) continue;
      seen++;
      if (!isNaN(toNum(v))) nums++;
      else if (!isNaN(toDate(v))) dates++;
    }
    if (!seen) return "text";
    if (nums === seen) return "number";
    if (dates === seen) return "date";
    return "text";
  }

  // ---- Building the table ---------------------------------------------------------------

  function buildTable() {
    var src = state.source;
    var delim = $("cvDelim").value === "auto" ? detectDelim(src.text) : $("cvDelim").value;
    state.delim = delim;
    var parsed = parse(src.text, delim);
    var rows = parsed.rows;
    if (!rows.length) throw new Error("This file is empty.");

    var useHeader = $("cvHeader").checked && rows.length > 0;
    var head = useHeader ? rows.shift() : [];
    var width = head.length, ragged = 0;
    rows.forEach(function (r) { if (r.length > width) width = r.length; });
    var expected = useHeader ? head.length : (rows[0] || []).length;
    rows.forEach(function (r) {
      if (r.length !== expected) ragged++;
      while (r.length < width) r.push("");
    });

    var used = {};
    var headers = [];
    for (var c = 0; c < width; c++) {
      var h = (head[c] || "").trim() || "Column " + (c + 1);
      var name = h, k = 2;
      while (used[name]) name = h + " (" + k++ + ")";
      used[name] = true;
      headers.push(name);
    }

    state.table = {
      headers: headers, rows: rows, ragged: ragged, unclosed: parsed.unclosed,
      types: headers.map(function (_, c) { return columnType(rows, c); }),
      hidden: headers.map(function () { return false; })
    };
    state.sort = null;
    state.page = 0;
    sortKeys = {};
  }

  function visibleCols() {
    var t = state.table, out = [];
    t.headers.forEach(function (_, c) { if (!t.hidden[c]) out.push(c); });
    return out;
  }

  // ---- Search and sort --------------------------------------------------------------

  var sortKeys = {};   // column -> values to compare (numbers, dates or lower-case text)
  function keysFor(c) {
    if (sortKeys[c]) return sortKeys[c];
    var t = state.table, type = t.types[c];
    var conv = type === "number" ? toNum : type === "date" ? toDate : null;
    return (sortKeys[c] = t.rows.map(function (r) {
      var v = r[c];
      if (!v || !v.trim()) return null;
      return conv ? conv(v) : v.toLowerCase();
    }));
  }
  var collator = new Intl.Collator(undefined, { numeric: true, sensitivity: "base" });

  function refreshView() {
    var t = state.table, q = state.query.toLowerCase(), cols = visibleCols();
    var view = [];
    for (var r = 0; r < t.rows.length; r++) {
      if (!q) { view.push(r); continue; }
      var row = t.rows[r];
      for (var i = 0; i < cols.length; i++) {
        if (row[cols[i]].toLowerCase().indexOf(q) !== -1) { view.push(r); break; }
      }
    }
    if (state.sort) {
      var keys = keysFor(state.sort.col), dir = state.sort.dir, text = t.types[state.sort.col] === "text";
      view.sort(function (a, b) {
        var x = keys[a], y = keys[b];
        if (x === null || y === null) return x === y ? a - b : x === null ? 1 : -1; // empty cells last
        var d = text ? collator.compare(x, y) : x - y;
        return d ? d * dir : a - b;
      });
    }
    state.view = view;
    var pages = Math.max(1, Math.ceil(view.length / state.pageSize));
    if (state.page >= pages) state.page = pages - 1;
  }

  // ---- Drawing -------------------------------------------------------------------------

  var TYPE_LABEL = { number: "123", date: "date", text: "abc" };

  function renderHead() {
    var t = state.table, html = '<th class="rn" scope="col"><span class="visually-hidden">Row</span>#</th>';
    visibleCols().forEach(function (c) {
      var sorted = state.sort && state.sort.col === c;
      var arrow = !sorted ? "fa-sort" : state.sort.dir === 1 ? "fa-arrow-up" : "fa-arrow-down";
      html += '<th scope="col"' + (sorted ? ' aria-sort="' + (state.sort.dir === 1 ? "ascending" : "descending") + '"' : "") + '>' +
        '<div class="h">' +
        '<button type="button" class="sort" data-sort="' + c + '" title="Sort by ' + esc(t.headers[c]) + '">' +
        '<span>' + esc(t.headers[c]) + '</span><i class="fas ' + arrow + ' arrow" aria-hidden="true"></i></button>' +
        '<span class="type" title="Looks like ' + t.types[c] + 's">' + TYPE_LABEL[t.types[c]] + '</span>' +
        '<button type="button" class="info" data-info="' + c + '" aria-label="Summary of ' + esc(t.headers[c]) + '"><i class="fas fa-circle-info" aria-hidden="true"></i></button>' +
        '</div></th>';
    });
    $("cvHead").innerHTML = html;
  }

  function highlight(v, q) {
    if (!q) return esc(v);
    var lower = v.toLowerCase(), out = "", from = 0, at;
    while ((at = lower.indexOf(q, from)) !== -1) {
      out += esc(v.slice(from, at)) + "<mark>" + esc(v.slice(at, at + q.length)) + "</mark>";
      from = at + q.length;
    }
    return out + esc(v.slice(from));
  }

  function renderBody() {
    var t = state.table, cols = visibleCols(), q = state.query.toLowerCase();
    var start = state.page * state.pageSize, end = Math.min(state.view.length, start + state.pageSize);
    var html = "";
    for (var i = start; i < end; i++) {
      var r = state.view[i], row = t.rows[r];
      html += '<tr><td class="rn">' + (r + 1) + "</td>";
      for (var k = 0; k < cols.length; k++) {
        var c = cols[k], v = row[c];
        var cls = !v.trim() ? "empty" : t.types[c] === "number" ? "num" : "";
        html += "<td" + (cls ? ' class="' + cls + '"' : "") + (v.length > PREVIEW_CHARS ? ' title="' + esc(v) + '"' : "") + ">" + highlight(v, q) + "</td>";
      }
      html += "</tr>";
    }
    $("cvBody").innerHTML = html;
    show("cvNoMatch", state.view.length === 0);

    var total = t.rows.length, n = state.view.length;
    var pages = Math.max(1, Math.ceil(n / state.pageSize));
    $("cvShowing").textContent = n === 0 ? "No matching rows"
      : "Showing " + fmtNum(start + 1) + "–" + fmtNum(end) + " of " + plural(n, "row", "rows") + (n !== total ? " (filtered from " + fmtNum(total) + ")" : "");
    $("cvPageNo").value = state.page + 1;
    $("cvPageNo").max = pages;
    $("cvPageOf").textContent = "of " + fmtNum(pages);
    $("cvFirst").disabled = $("cvPrev").disabled = state.page === 0;
    $("cvNext").disabled = $("cvLast").disabled = state.page >= pages - 1;
  }

  function renderColumnsMenu() {
    var t = state.table, html = "";
    t.headers.forEach(function (h, c) {
      html += '<label><input type="checkbox" class="form-check-input mt-0" data-col="' + c + '"' + (t.hidden[c] ? "" : " checked") + "> " + esc(h) + "</label>";
    });
    $("cvColsList").innerHTML = html;
    var hiddenCount = t.hidden.filter(Boolean).length;
    $("cvColsCount").textContent = hiddenCount ? "(" + (t.headers.length - hiddenCount) + "/" + t.headers.length + ")" : "";
  }

  function renderFileBar() {
    var src = state.source, t = state.table;
    $("cvName").textContent = src.name;
    var stats = [
      plural(t.rows.length, "row", "rows"),
      plural(t.headers.length, "column", "columns"),
      DELIM_NAMES[state.delim] + " separated",
      src.encoding
    ];
    if (src.size !== null) stats.push(fmtBytes(src.size));
    $("cvStats").innerHTML = stats.map(function (s) { return '<span class="cv-stat">' + esc(s) + "</span>"; }).join("");

    var warn = [];
    if (t.unclosed) warn.push("A quote mark isn't closed, so the end of the file may have been read as one cell.");
    if (t.ragged) warn.push(plural(t.ragged, "row has", "rows have") + " a different number of cells from the header. Missing cells are shown empty. If the table looks wrong, try another separator.");
    if (src.encoding === "Windows-1252") warn.push("This file isn't UTF-8, so it was read as Windows-1252. If letters look wrong, re-save it as \"CSV UTF-8\".");
    $("cvWarn").textContent = warn.join(" ");
    show("cvWarn", warn.length > 0);
  }

  function renderAll() {
    renderFileBar();
    renderColumnsMenu();
    refreshView();
    renderHead();
    renderBody();
  }

  // Search, sort and column changes only need these.
  function rerender(resetPage) {
    if (resetPage) state.page = 0;
    refreshView();
    renderHead();
    renderBody();
  }

  // ---- Column summary -------------------------------------------------------------------

  function openPanel(c) {
    var t = state.table, type = t.types[c], counts = new Map(), filled = 0;
    var vals = [], minLen = Infinity, maxLen = 0;
    t.rows.forEach(function (r) {
      var v = r[c];
      if (!v.trim()) return;
      filled++;
      counts.set(v, (counts.get(v) || 0) + 1);
      if (type === "number") vals.push(toNum(v));
      else if (type === "date") vals.push(toDate(v));
      else { minLen = Math.min(minLen, v.length); maxLen = Math.max(maxLen, v.length); }
    });
    var total = t.rows.length;
    var kv = [
      ["Filled cells", fmtNum(filled) + " (" + (total ? Math.round(filled / total * 100) : 0) + "%)"],
      ["Empty cells", fmtNum(total - filled)],
      ["Different values", fmtNum(counts.size)]
    ];
    if (vals.length) {
      vals.sort(function (a, b) { return a - b; });
      if (type === "number") {
        var sum = vals.reduce(function (s, x) { return s + x; }, 0);
        var mid = vals.length >> 1, median = vals.length % 2 ? vals[mid] : (vals[mid - 1] + vals[mid]) / 2;
        kv.push(["Smallest", fmtNum(vals[0])], ["Largest", fmtNum(vals[vals.length - 1])], ["Sum", fmtNum(sum)],
          ["Average", fmtNum(sum / vals.length)], ["Median", fmtNum(median)]);
      } else {
        kv.push(["Earliest", fmtDate(vals[0])], ["Latest", fmtDate(vals[vals.length - 1])]);
      }
    } else if (filled) {
      kv.push(["Shortest text", plural(minLen, "character", "characters")], ["Longest text", plural(maxLen, "character", "characters")]);
    }

    var top = Array.from(counts.entries()).sort(function (a, b) { return b[1] - a[1]; }).slice(0, 10);
    var html = '<dl class="cv-kv">' + kv.map(function (p) { return "<dt>" + p[0] + "</dt><dd>" + esc(p[1]) + "</dd>"; }).join("") + "</dl>";
    if (top.length) {
      html += '<h3 class="h6">' + (counts.size > 10 ? "Most common values" : "Values") + "</h3><ul class=\"cv-top\">";
      top.forEach(function (e) {
        html += '<li><span class="bar" style="width:' + (e[1] / top[0][1] * 100).toFixed(1) + '%"></span>' +
          '<span class="v" title="' + esc(e[0]) + '">' + esc(e[0]) + '</span><span class="text-muted">' + fmtNum(e[1]) + "</span></li>";
      });
      html += "</ul>";
      if (counts.size === filled && filled > 1) html += '<p class="small text-muted mt-2 mb-0">Every value is different, so this column could be an ID.</p>';
    }
    $("cvPanelType").textContent = { number: "Number column", date: "Date column", text: "Text column" }[type] + " · all " + plural(total, "row", "rows");
    $("cvPanelTitle").textContent = t.headers[c];
    $("cvPanelBody").innerHTML = html;
    panelReturn = document.activeElement;
    show("cvPanel", true);
    show("cvBackdrop", true);
    requestAnimationFrame(function () { $("cvPanel").classList.add("is-open"); $("cvPanelClose").focus(); });
  }
  var panelReturn = null;
  function closePanel() {
    if ($("cvPanel").hidden) return;
    $("cvPanel").classList.remove("is-open");
    show("cvBackdrop", false);
    setTimeout(function () { show("cvPanel", false); }, 200);
    if (panelReturn) panelReturn.focus();
  }

  // ---- Export ------------------------------------------------------------------------------

  function exportRows() {
    var t = state.table, cols = visibleCols();
    return { cols: cols, headers: cols.map(function (c) { return t.headers[c]; }), rows: state.view.map(function (r) { return cols.map(function (c) { return t.rows[r][c]; }); }) };
  }
  function csvCell(v, delim) {
    return /[",\r\n]/.test(v) || v.indexOf(delim) !== -1 || /^\s|\s$/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v;
  }
  function baseName() { return state.source.name.replace(/\.(csv|tsv|txt)$/i, "") || "data"; }

  function doExport(kind) {
    var data = exportRows();
    if (!data.cols.length) { toast("Show at least one column to export."); return; }
    if (kind === "csv") {
      var lines = [data.headers].concat(data.rows).map(function (r) { return r.map(function (v) { return csvCell(v, ","); }).join(","); });
      download(baseName() + "-view.csv", "﻿" + lines.join("\r\n"), "text/csv;charset=utf-8");
      toast("Downloaded " + plural(data.rows.length, "row", "rows") + " as CSV.");
    } else if (kind === "json") {
      var t = state.table;
      var objs = data.rows.map(function (r) {
        var o = {};
        r.forEach(function (v, i) {
          var type = t.types[data.cols[i]];
          // Only plain numbers become JSON numbers: "007", "₹1,200" and "12%" stay text.
          var plain = type === "number" && /^-?(0|[1-9]\d*)(\.\d+)?$/.test(v.trim());
          o[data.headers[i]] = !v.trim() ? null : plain ? Number(v) : v;
        });
        return o;
      });
      download(baseName() + ".json", JSON.stringify(objs, null, 2), "application/json");
      toast("Downloaded " + plural(data.rows.length, "row", "rows") + " as JSON.");
    } else {
      // Tabs and new lines inside cells would break the paste, so flatten them.
      var tsv = [data.headers].concat(data.rows).map(function (r) {
        return r.map(function (v) { return v.replace(/[\t\r\n]+/g, " "); }).join("\t");
      }).join("\n");
      copyText(tsv).then(function () {
        toast("Copied " + plural(data.rows.length, "row", "rows") + ". Paste into Excel or Google Sheets.");
      }, function () { toast("Couldn't copy. Use Download CSV instead."); });
    }
  }
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
    return new Promise(function (ok, fail) {
      var ta = document.createElement("textarea");
      ta.value = text; ta.style.position = "fixed"; ta.style.opacity = "0";
      document.body.appendChild(ta); ta.select();
      var done = document.execCommand("copy");
      ta.remove();
      (done ? ok : fail)();
    });
  }

  // ---- Opening and closing -------------------------------------------------------------------

  function load(source) {
    showError("");
    state.source = source;
    state.query = "";
    $("cvSearch").value = "";
    $("cvDelim").value = "auto";
    $("cvHeader").checked = true;
    try {
      buildTable();
    } catch (err) {
      state.source = null;
      showError(err.message);
      return;
    }
    show("cvStart", false);
    show("cvFile", true);
    show("cvView", true);
    renderAll();
  }

  // Re-read with a different separator or header setting.
  function reload() {
    try {
      buildTable();
    } catch (err) {
      toast(err.message);
      return;
    }
    renderAll();
  }

  function closeFile() {
    setFull(false);
    state.source = state.table = null;
    state.view = [];
    $("cvHead").innerHTML = $("cvBody").innerHTML = "";
    show("cvFile", false);
    show("cvView", false);
    show("cvStart", true);
    $("cvPaste").value = "";
    $("cvPasteGo").disabled = true;
  }

  function openFile(file) {
    showError("");
    if (!file) return;
    if (file.size > MAX_BYTES) { showError("This file is larger than 300 MB, which is too big to open in a browser tab."); return; }
    if (/\.(xlsx?|ods|numbers)$/i.test(file.name)) { showError("This is a spreadsheet, not a CSV. In Excel, use File → Save As → CSV UTF-8, then open that file here."); return; }
    var label = $("cvDrop").querySelector("h3"), was = label.textContent;
    if (file.size > SLOW_BYTES) label.textContent = "Reading a large file…";
    file.arrayBuffer().then(function (buf) {
      var d = decode(buf);
      if (d.text.indexOf("\u0000") !== -1 && d.encoding === "UTF-8") throw new Error("This doesn't look like a text file. Choose a .csv file.");
      load({ name: file.name, size: file.size, text: d.text, encoding: d.encoding });
    }).catch(function (err) {
      console.error(err);
      showError(err.message && /text file/.test(err.message) ? err.message : "Sorry, we couldn't read this file.");
    }).finally(function () { label.textContent = was; });
  }

  function sample() {
    var cities = ["Mumbai", "Pune", "Delhi", "Bengaluru", "Jaipur", "Kolkata", "Chennai", "Lucknow"];
    var names = ["Asha Patel", "Rohan Mehta", "Priya Nair", "Arjun Singh", "Neha Gupta", "Vikram Rao", "Sana Khan", "Kabir Das", "Meera Iyer", "Dev Sharma"];
    var products = ["ID Card Maker", "Invoice Generator", "QR Code Generator", "psofts Pro", "BizMetrics Charts"];
    var prices = [999, 999, 499, 1499, 2499];
    var status = ["Paid", "Paid", "Paid", "Pending", "Refunded"];
    var lines = ["Order ID,Date,Customer,City,Product,Qty,Amount (₹),Status,Notes"];
    for (var i = 0; i < 64; i++) {
      var p = (i * 7) % products.length, qty = 1 + (i * 5) % 4;
      var day = 1 + (i * 3) % 28, mon = 1 + Math.floor(i / 8) % 12;
      var note = i % 9 === 0 ? '"Asked for GST invoice, sent by email"' : i % 13 === 0 ? '"Renewal\nsecond year"' : i % 11 === 0 ? '"Said ""great tool"""' : "";
      lines.push(["PS-" + (1040 + i), "2026-" + String(mon).padStart(2, "0") + "-" + String(day).padStart(2, "0"),
        names[(i * 3) % names.length], cities[(i * 5) % cities.length], products[p], qty,
        (prices[p] * qty).toFixed(2), status[(i * 7) % status.length], note].join(","));
    }
    load({ name: "sample-orders.csv", size: null, text: lines.join("\n"), encoding: "UTF-8" });
  }

  // ---- Full screen --------------------------------------------------------------------------

  function setFull(on) {
    var card = $("cvCard"), btn = $("cvFullBtn");
    card.classList.toggle("is-full", on);
    document.body.style.overflow = on ? "hidden" : "";
    btn.setAttribute("aria-pressed", on ? "true" : "false");
    btn.querySelector("i").className = on ? "fas fa-compress" : "fas fa-expand";
    // In full screen the button lives inside the card so it stays reachable.
    if (on) card.prepend(btn); else $("cvView").querySelector(".cv-toolbar").appendChild(btn);
    btn.classList.toggle("m-2", on);
    btn.classList.toggle("align-self-end", on);
  }

  // ---- Wiring ---------------------------------------------------------------------------------

  var input = $("cvInput"), drop = $("cvDrop");
  input.addEventListener("change", function () { openFile(input.files[0]); input.value = ""; });
  ["dragenter", "dragover"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("is-over"); });
  });
  ["dragleave", "drop"].forEach(function (ev) {
    drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("is-over"); });
  });
  drop.addEventListener("drop", function (e) { openFile(e.dataTransfer.files[0]); });

  $("cvPaste").addEventListener("input", function () { $("cvPasteGo").disabled = !this.value.trim(); });
  $("cvPasteGo").addEventListener("click", function () {
    var text = $("cvPaste").value;
    if (text.trim()) load({ name: "Pasted text", size: null, text: text, encoding: "UTF-8" });
  });
  $("cvSample").addEventListener("click", sample);
  $("cvClose").addEventListener("click", closeFile);
  $("cvDelim").addEventListener("change", reload);
  $("cvHeader").addEventListener("change", reload);

  var searchTimer = null;
  $("cvSearch").addEventListener("input", function () {
    var v = this.value;
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () { state.query = v.trim(); rerender(true); }, 150);
  });

  $("cvHead").addEventListener("click", function (e) {
    var info = e.target.closest("[data-info]");
    if (info) { openPanel(+info.dataset.info); return; }
    var btn = e.target.closest("[data-sort]");
    if (!btn) return;
    var c = +btn.dataset.sort, s = state.sort;
    // ascending -> descending -> original order
    state.sort = !s || s.col !== c ? { col: c, dir: 1 } : s.dir === 1 ? { col: c, dir: -1 } : null;
    rerender(true);
    var again = $("cvHead").querySelector('[data-sort="' + c + '"]');
    if (again) again.focus();
  });

  $("cvColsList").addEventListener("change", function (e) {
    var c = e.target.dataset.col;
    if (c === undefined) return;
    state.table.hidden[+c] = !e.target.checked;
    renderColumnsMenu();
    rerender(false);
  });
  function setAllCols(hidden) {
    state.table.hidden = state.table.hidden.map(function () { return hidden; });
    renderColumnsMenu();
    rerender(false);
  }
  $("cvColsAll").addEventListener("click", function () { setAllCols(false); });
  $("cvColsNone").addEventListener("click", function () { setAllCols(true); });

  $("cvWrapBtn").addEventListener("click", function () {
    var on = !$("cvCard").classList.contains("cv-wrap");
    $("cvCard").classList.toggle("cv-wrap", on);
    this.setAttribute("aria-pressed", on ? "true" : "false");
    this.classList.toggle("active", on);
  });
  $("cvFullBtn").addEventListener("click", function () { setFull(!$("cvCard").classList.contains("is-full")); });

  document.querySelectorAll("[data-export]").forEach(function (b) {
    b.addEventListener("click", function () { doExport(b.dataset.export); });
  });

  function goTo(p) {
    var pages = Math.max(1, Math.ceil(state.view.length / state.pageSize));
    state.page = Math.min(Math.max(0, p), pages - 1);
    renderBody();
    $("cvScroll").scrollTop = 0;
  }
  $("cvFirst").addEventListener("click", function () { goTo(0); });
  $("cvPrev").addEventListener("click", function () { goTo(state.page - 1); });
  $("cvNext").addEventListener("click", function () { goTo(state.page + 1); });
  $("cvLast").addEventListener("click", function () { goTo(Infinity); });
  $("cvPageNo").addEventListener("change", function () { goTo((parseInt(this.value, 10) || 1) - 1); });
  $("cvPageSize").addEventListener("change", function () {
    var first = state.page * state.pageSize;
    state.pageSize = +this.value;
    goTo(Math.floor(first / state.pageSize));
  });

  $("cvPanelClose").addEventListener("click", closePanel);
  $("cvBackdrop").addEventListener("click", closePanel);
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    if (!$("cvPanel").hidden) closePanel();
    else if ($("cvCard").classList.contains("is-full")) setFull(false);
  });
})();
