<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'ebooks'; ?>


<?php $this->start('title'); ?>eBooks Pro<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    
    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>" data-gate="on-demand" data-gate-action="read this book"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        /* ---------- Library view ---------- */
        .eb-library{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:30px;min-height:400px}
        .eb-lib-toolbar{display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap}
        .eb-lib-toolbar input{flex:1;min-width:200px;padding:11px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:14px}
        .eb-lib-toolbar input:focus{outline:none;border-color:#667eea}
        .eb-lib-toolbar select{padding:11px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:14px;min-width:170px}
        .eb-lib-toolbar select:focus{outline:none;border-color:#667eea}
        .eb-lib-grid{display:grid;grid-template-columns:repeat(auto-fill, minmax(190px, 1fr));gap:18px}
        .eb-book-card{background:#f8f9fa;border-radius:14px;padding:18px;text-align:center;transition:transform .15s,box-shadow .15s}
        .eb-book-card:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgb(0 0 0 / .1)}
        .eb-book-title{font-weight:500;color:#333;font-size:.9em;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .eb-book-badges{display:flex;gap:6px;justify-content:center;flex-wrap:wrap;margin-bottom:12px}
        .eb-badge{font-size:.7em;font-weight:500;padding:3px 9px;border-radius:20px;background:#eef0ff;color:#5568d3}
        .eb-book-actions{display:flex;gap:6px}
        .eb-view-btn{flex:1;padding:8px;border:none;border-radius:8px;background:#667eea;color:#fff;font-weight:500;cursor:pointer;font-size:.8em}
        .eb-view-btn:hover{background:#5568d3}
        .eb-lib-empty{grid-column:1/-1;text-align:center;color:#adb5bd;padding:60px 0}
        .eb-lib-pagination{display:flex;justify-content:center;align-items:center;gap:6px;margin-top:24px;flex-wrap:wrap}
        .eb-lib-pagination button{width:auto;min-width:38px;padding:8px 13px;border:2px solid #e0e0e0;border-radius:8px;background:#fff;color:#555;font-weight:500;cursor:pointer;font-size:.85em}
        .eb-lib-pagination button:hover:not(:disabled){border-color:#667eea;color:#667eea}
        .eb-lib-pagination button.active{background:#667eea;border-color:#667eea;color:#fff}
        .eb-lib-pagination button:disabled{opacity:.4;cursor:not-allowed}
        .eb-lib-pagination span{color:#adb5bd;padding:0 2px}

        /* ---------- Featured (admin-curated) library ---------- */
        .eb-section-title{display:flex;align-items:center;gap:10px;margin-bottom:18px}
        .eb-section-title h3{margin:0;font-size:1.25em;color:#2b2b2b}
        .eb-section-title p{margin:0;color:#868e96;font-size:.85em}
        .eb-book-cover{width:100%;height:150px;border-radius:10px;object-fit:cover;margin-bottom:10px;background:#eee}
        .eb-book-author{font-size:.78em;color:#868e96;margin-bottom:6px}
        .eb-book-desc{font-size:.78em;color:#868e96;line-height:1.5;margin-bottom:10px;min-height:34px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}

        .description{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);margin-top:20px}
        .features{list-style:none;margin-top:20px}
        .features li{padding:10px 0;color:#555;display:flex;align-items:center;gap:10px}
        .features li:before{content:"✓";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}

        /* ---------- Secure PDF reader ---------- */
        .eb-reader-overlay{display:none;position:fixed;inset:0;background:rgb(20 20 30 / .92);z-index:9999;flex-direction:column;user-select:none}
        .eb-reader-overlay.open{display:flex}
        .eb-reader-bar{display:flex;align-items:center;gap:10px;padding:12px 18px;background:#1b1b26;color:#fff;flex-wrap:wrap}
        .eb-reader-title{font-weight:500;font-size:.95em;flex:1;min-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .eb-reader-bar button{background:#333349;border:none;color:#fff;width:34px;height:34px;border-radius:8px;cursor:pointer;font-size:1em;display:flex;align-items:center;justify-content:center}
        .eb-reader-bar button:hover:not(:disabled){background:#667eea}
        .eb-reader-bar button:disabled{opacity:.35;cursor:not-allowed}
        .eb-reader-page-info{color:#cfd2e6;font-size:.85em;min-width:70px;text-align:center}
        .eb-reader-close{background:#e03131 !important}
        .eb-reader-close:hover{background:#c92a2a !important}
        .eb-reader-body{flex:1;overflow:auto;display:flex;align-items:flex-start;justify-content:center;padding:24px 12px}
        .eb-reader-canvas-wrap{position:relative;box-shadow:0 10px 40px rgb(0 0 0 / .5);background:#fff}
        .eb-reader-canvas-wrap canvas{display:block;-webkit-user-drag:none;pointer-events:none}
        .eb-reader-status{color:#cfd2e6;padding:60px 20px;text-align:center;font-size:.95em}
        .eb-reader-status a{color:#a5b4ff}
    </style>

    <?php $ui['tool_header']('ebooks'); ?>

    <div class="container">

        <!-- ================= FEATURED LIBRARY (admin-uploaded) ================= -->
        <div class="eb-library" id="featuredLibraryView">
            <div class="eb-section-title">
                <div>
                    <h3>📖 Featured Library</h3>
                    <p>Open any book instantly — no upload needed</p>
                </div>
            </div>
            <div class="eb-lib-toolbar">
                <input type="text" id="featuredSearch" placeholder="Search the featured library...">
                <select id="featuredCategoryFilter">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="eb-lib-grid" id="featuredGrid">
                <div class="eb-lib-empty">Loading featured books…</div>
            </div>
            <div class="eb-lib-pagination" id="featuredPagination"></div>
        </div>

        <div class="description">
            <h2 class="section-title" style="margin-bottom:15px;">✨ Features</h2>
            <ul class="features">
                <li>Curated by the psofts team — a growing library of books, ready to read</li>
                <li>Search or filter by category to find what you're looking for</li>
                <li>Read Now opens the book instantly in your browser's own PDF/text viewer</li>
                <li>New titles show up here as soon as they're published</li>
            </ul>
        </div>
    </div>

    <!-- ================= Secure PDF reader (pdf.js, canvas-rendered) ================= -->
    <div class="eb-reader-overlay" id="readerOverlay">
        <div class="eb-reader-bar">
            <div class="eb-reader-title" id="readerTitle"></div>
            <button type="button" id="readerZoomOut" title="Zoom out">−</button>
            <button type="button" id="readerZoomIn" title="Zoom in">+</button>
            <button type="button" id="readerPrev" title="Previous page">&lsaquo;</button>
            <span class="eb-reader-page-info"><span id="readerPageNum">–</span> / <span id="readerPageCount">–</span></span>
            <button type="button" id="readerNext" title="Next page">&rsaquo;</button>
            <button type="button" class="eb-reader-close" id="readerClose" title="Close">&times;</button>
        </div>
        <div class="eb-reader-body" id="readerBody">
            <div class="eb-reader-status" id="readerStatus">Loading book…</div>
            <div class="eb-reader-canvas-wrap" id="readerCanvasWrap" style="display:none;">
                <canvas id="readerCanvas"></canvas>
            </div>
        </div>
    </div>

    <script>
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        // ---------------- Featured library (admin-uploaded, served from the API) ----------------
        const FEATURED_PAGE_SIZE = 8;
        let featuredPage = 1;
        let featuredSearchTimer = null;

        function loadFeaturedCategories() {
            fetch('/api/ebooks/categories')
                .then(res => res.json())
                .then(data => {
                    if (!data.status) return;
                    const select = document.getElementById('featuredCategoryFilter');
                    data.categories.forEach(function (c) {
                        select.insertAdjacentHTML('beforeend', `<option value="${escapeHtml(c.category)}">${escapeHtml(c.category)} (${c.count})</option>`);
                    });
                })
                .catch(function () {});
        }

        function loadFeaturedLibrary(page) {
            featuredPage = page || featuredPage;
            const grid = document.getElementById('featuredGrid');
            const search = document.getElementById('featuredSearch').value.trim();
            const category = document.getElementById('featuredCategoryFilter').value;

            const params = new URLSearchParams({ page: featuredPage, limit: FEATURED_PAGE_SIZE });
            if (search) params.set('search', search);
            if (category) params.set('category', category);

            fetch('/api/ebooks/?' + params.toString())
                .then(res => res.json())
                .then(data => {
                    if (!data.status || !data.results.length) {
                        grid.innerHTML = `<div class="eb-lib-empty">${search || category ? 'No books match your search.' : 'No featured books yet — check back soon.'}</div>`;
                        document.getElementById('featuredPagination').innerHTML = '';
                        return;
                    }

                    grid.innerHTML = data.results.map(function (b) {
                        const cover = b.cover_image
                            ? `<img class="eb-book-cover" src="${b.cover_image}" alt="${escapeHtml(b.title)}">`
                            : `<div class="eb-book-cover d-flex align-items-center justify-content-center" style="font-size:2.4em;">${b.file_type === 'pdf' ? '📕' : '📄'}</div>`;
                        return `
                            <div class="eb-book-card">
                                ${cover}
                                <div class="eb-book-title" title="${escapeHtml(b.title)}">${escapeHtml(b.title)}</div>
                                ${b.author ? `<div class="eb-book-author">by ${escapeHtml(b.author)}</div>` : ''}
                                <div class="eb-book-badges">
                                    <span class="eb-badge">${escapeHtml(b.category || 'Other')}</span>
                                </div>
                                ${b.description ? `<div class="eb-book-desc">${escapeHtml(b.description)}</div>` : ''}
                                <div class="eb-book-actions">
                                    <button type="button" class="eb-view-btn" data-book-id="${b._id}" data-title="${escapeHtml(b.title || 'Untitled')}" data-filetype="${escapeHtml(b.file_type || '')}" onclick="openReader(this.dataset.bookId, this.dataset.title, this.dataset.filetype)">Read Now</button>
                                </div>
                            </div>
                        `;
                    }).join('');

                    renderFeaturedPagination(Math.max(1, Math.ceil((data.total || 0) / FEATURED_PAGE_SIZE)));
                })
                .catch(function () {
                    grid.innerHTML = '<div class="eb-lib-empty">Could not load the featured library right now.</div>';
                });
        }

        function renderFeaturedPagination(totalPages) {
            const pager = document.getElementById('featuredPagination');
            if (totalPages <= 1) {
                pager.innerHTML = '';
                return;
            }
            const windowSize = 5;
            let winStart = Math.max(1, featuredPage - Math.floor(windowSize / 2));
            let winEnd = Math.min(totalPages, winStart + windowSize - 1);
            winStart = Math.max(1, winEnd - windowSize + 1);

            let html = '';
            html += `<button ${featuredPage === 1 ? 'disabled' : ''} onclick="loadFeaturedLibrary(1)">&laquo;</button>`;
            html += `<button ${featuredPage === 1 ? 'disabled' : ''} onclick="loadFeaturedLibrary(${featuredPage - 1})">&lsaquo;</button>`;
            if (winStart > 1) html += `<span>…</span>`;
            for (let p = winStart; p <= winEnd; p++) {
                html += `<button class="${p === featuredPage ? 'active' : ''}" onclick="loadFeaturedLibrary(${p})">${p}</button>`;
            }
            if (winEnd < totalPages) html += `<span>…</span>`;
            html += `<button ${featuredPage === totalPages ? 'disabled' : ''} onclick="loadFeaturedLibrary(${featuredPage + 1})">&rsaquo;</button>`;
            html += `<button ${featuredPage === totalPages ? 'disabled' : ''} onclick="loadFeaturedLibrary(${totalPages})">&raquo;</button>`;
            pager.innerHTML = html;
        }

        document.getElementById('featuredSearch').addEventListener('input', function () {
            clearTimeout(featuredSearchTimer);
            featuredSearchTimer = setTimeout(function () { loadFeaturedLibrary(1); }, 350);
        });
        document.getElementById('featuredCategoryFilter').addEventListener('change', function () { loadFeaturedLibrary(1); });

        loadFeaturedCategories();
        loadFeaturedLibrary(1);

        // ---------------- Secure reader (pdf.js, canvas-rendered, no raw file link) ----------------
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const readerOverlay = document.getElementById('readerOverlay');
        const readerBody = document.getElementById('readerBody');
        const readerStatus = document.getElementById('readerStatus');
        const readerCanvasWrap = document.getElementById('readerCanvasWrap');
        const readerCanvas = document.getElementById('readerCanvas');

        let readerPdf = null;
        let readerPageNum = 1;
        let readerScale = 1.25;
        let readerRendering = false;
        let readerPendingPage = null;

        function openReader(bookId, title, fileType) {
            // Signed in (and a pass for this paid tool)? Otherwise module-gate shows the card.
            if (!window.PsGate) return startReader(bookId, title, fileType);
            window.PsGate.require().then(function (ok) { if (ok) startReader(bookId, title, fileType); });
        }

        function startReader(bookId, title, fileType) {
            document.getElementById('readerTitle').textContent = title;
            readerOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
            readerCanvasWrap.style.display = 'none';
            readerStatus.style.display = 'block';
            readerStatus.innerHTML = 'Loading book…';
            document.getElementById('readerPageNum').textContent = '–';
            document.getElementById('readerPageCount').textContent = '–';

            const streamUrl = '/api/ebooks/' + bookId + '/stream';

            if (fileType !== 'pdf') {
                readerStatus.innerHTML = 'This item isn\'t a PDF. <a href="' + streamUrl + '" target="_blank" rel="noopener">Open it in a new tab</a>.';
                return;
            }

            readerPageNum = 1;
            readerScale = 1.25;
            pdfjsLib.getDocument({ url: streamUrl }).promise.then(function (pdf) {
                readerPdf = pdf;
                document.getElementById('readerPageCount').textContent = pdf.numPages;
                readerStatus.style.display = 'none';
                readerCanvasWrap.style.display = 'block';
                renderReaderPage(readerPageNum);
            }).catch(function () {
                readerStatus.innerHTML = 'Could not load this book right now. Please try again shortly.';
            });
        }

        function renderReaderPage(num) {
            readerRendering = true;
            readerPdf.getPage(num).then(function (page) {
                const viewport = page.getViewport({ scale: readerScale });
                const ctx = readerCanvas.getContext('2d');
                readerCanvas.height = viewport.height;
                readerCanvas.width = viewport.width;

                page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                    drawReaderWatermark(ctx, viewport.width, viewport.height);
                    readerRendering = false;
                    if (readerPendingPage !== null) {
                        const next = readerPendingPage;
                        readerPendingPage = null;
                        renderReaderPage(next);
                    }
                });
            });
            document.getElementById('readerPageNum').textContent = num;
            document.getElementById('readerPrev').disabled = num <= 1;
            document.getElementById('readerNext').disabled = readerPdf && num >= readerPdf.numPages;
        }

        function drawReaderWatermark(ctx, width, height) {
            ctx.save();
            ctx.globalAlpha = 0.08;
            ctx.fillStyle = '#000';
            ctx.font = Math.max(14, width * 0.028) + 'px sans-serif';
            ctx.translate(width / 2, height / 2);
            ctx.rotate(-Math.PI / 6);
            const label = 'psofts • preview only';
            for (let y = -height; y < height; y += 90) {
                for (let x = -width; x < width; x += 260) {
                    ctx.fillText(label, x, y);
                }
            }
            ctx.restore();
        }

        function queueReaderPage(num) {
            if (readerRendering) readerPendingPage = num;
            else renderReaderPage(num);
        }

        function closeReader() {
            readerOverlay.classList.remove('open');
            document.body.style.overflow = '';
            readerPdf = null;
        }

        document.getElementById('readerPrev').addEventListener('click', function () {
            if (!readerPdf || readerPageNum <= 1) return;
            readerPageNum--;
            queueReaderPage(readerPageNum);
        });
        document.getElementById('readerNext').addEventListener('click', function () {
            if (!readerPdf || readerPageNum >= readerPdf.numPages) return;
            readerPageNum++;
            queueReaderPage(readerPageNum);
        });
        document.getElementById('readerZoomIn').addEventListener('click', function () {
            if (!readerPdf) return;
            readerScale = Math.min(readerScale + 0.25, 3);
            queueReaderPage(readerPageNum);
        });
        document.getElementById('readerZoomOut').addEventListener('click', function () {
            if (!readerPdf) return;
            readerScale = Math.max(readerScale - 0.25, 0.5);
            queueReaderPage(readerPageNum);
        });
        document.getElementById('readerClose').addEventListener('click', closeReader);

        // Best-effort deterrents: no right-click "save image as" on the canvas, and block
        // the browser's own save/print shortcuts while the reader is open. Client-side, so
        // it raises the bar rather than being airtight -- pixels rendered in a browser can
        // always be captured some way -- but it stops casual/opportunistic downloading.
        readerOverlay.addEventListener('contextmenu', function (e) { e.preventDefault(); });
        document.addEventListener('keydown', function (e) {
            if (!readerOverlay.classList.contains('open')) return;
            if (e.key === 'Escape') { closeReader(); return; }
            if (e.key === 'ArrowRight') document.getElementById('readerNext').click();
            if (e.key === 'ArrowLeft') document.getElementById('readerPrev').click();
            if ((e.ctrlKey || e.metaKey) && ['s', 'S', 'p', 'P'].includes(e.key)) {
                e.preventDefault();
            }
        });
    </script>
<?php $this->stop(); ?>

