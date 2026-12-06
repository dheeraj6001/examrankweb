<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'idcard'; ?>


<?php $this->start('title'); ?>ID Card Generator<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        .idc-app *,.idc-app *::before,.idc-app *::after{box-sizing:border-box}
        .idc-app{font-family:var(--ps-font);color:var(--ps-text)}

        .idc-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:24px;align-items:start}
        .idc-panel{background:#fff;border:1px solid var(--ps-line);border-radius:var(--ps-radius);box-shadow:var(--ps-shadow-sm)}

        /* Editor */
        .idc-sec{padding:20px 22px;border-bottom:1px solid var(--ps-line)}
        .idc-sec:last-child{border-bottom:none}
        .idc-sec h3{font-family:var(--ps-font);font-size:.76rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--ps-muted);margin:0 0 14px;display:flex;align-items:center;gap:8px}
        .idc-sec h3 i{color:var(--ps-primary);font-size:.85rem}
        .idc-field{margin-bottom:14px}
        .idc-field:last-child{margin-bottom:0}
        .idc-field label:not(.idc-drop),.idc-label{display:block;font-size:.8rem;font-weight:500;color:var(--ps-ink);margin-bottom:6px}
        .idc-field input,.idc-field select,.idc-field textarea{width:100%;padding:10px 12px;border:1px solid var(--ps-line);border-radius:10px;font-size:.92rem;font-family:inherit;color:var(--ps-ink);background:#fff;transition:border-color .15s,box-shadow .15s}
        .idc-field textarea{resize:vertical;min-height:64px}
        .idc-field input:focus,.idc-field select:focus,.idc-field textarea:focus{outline:none;border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .idc-row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .idc-row2 .idc-field{margin-bottom:14px}

        .idc-seg{display:grid;grid-template-columns:1fr 1fr;gap:4px;background:var(--ps-soft);border:1px solid var(--ps-line);border-radius:12px;padding:4px}
        .idc-seg button{border:none;background:none;border-radius:9px;padding:9px 10px;font-size:.86rem;font-weight:500;color:var(--ps-muted);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px}
        .idc-seg button.active{background:#fff;color:var(--ps-ink);box-shadow:var(--ps-shadow-sm)}
        .idc-seg button.active i{color:var(--ps-primary)}

        .idc-swatches{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
        .idc-swatch{width:30px;height:30px;border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 1px var(--ps-line);cursor:pointer;padding:0;transition:transform .12s}
        .idc-swatch:hover{transform:scale(1.08)}
        .idc-swatch.active{box-shadow:0 0 0 2px var(--ps-ink)}
        .idc-swatch-custom{position:relative;overflow:hidden;background:conic-gradient(#ef4444,#f59e0b,#10b981,#0ea5e9,#6366f1,#ec4899,#ef4444)}
        .idc-swatch-custom input{position:absolute;inset:-8px;opacity:0;cursor:pointer;width:auto;height:auto}
        .idc-hex{font-size:.8rem;color:var(--ps-muted);font-family:ui-monospace,SFMono-Regular,Menlo,monospace;margin-left:4px}

        .idc-drop{display:flex;align-items:center;gap:14px;padding:12px;border:1.5px dashed #cbd5e1;border-radius:12px;background:var(--ps-soft);cursor:pointer;transition:border-color .15s,background .15s;position:relative}
        .idc-drop:hover,.idc-drop.drag{border-color:var(--ps-primary);background:var(--ps-tint)}
        .idc-drop input[type=file]{position:absolute;width:1px;height:1px;padding:0;margin:-1px;border:0;overflow:hidden;clip:rect(0 0 0 0);clip-path:inset(50%);white-space:nowrap}
        .idc-drop:focus-within{border-color:var(--ps-primary);box-shadow:0 0 0 3px rgb(99 102 241 / .15)}
        .idc-thumb{width:52px;height:52px;border-radius:12px;background:#fff;border:1px solid var(--ps-line);display:flex;align-items:center;justify-content:center;color:#a5b4fc;font-size:1.2rem;overflow:hidden;flex-shrink:0}
        .idc-thumb img{width:100%;height:100%;object-fit:cover}
        .idc-thumb.contain img{object-fit:contain;padding:4px}
        .idc-drop-text{flex:1;min-width:0}
        .idc-drop-text b{display:block;font-size:.88rem;color:var(--ps-ink);font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .idc-drop-text span{font-size:.76rem;color:var(--ps-muted)}
        .idc-remove{border:none;background:#fff;border:1px solid var(--ps-line);width:30px;height:30px;border-radius:8px;color:var(--ps-muted);cursor:pointer;flex-shrink:0}
        .idc-remove:hover{color:#dc2626;border-color:#fecaca;background:#fef2f2}

        .idc-reset{border:none;background:none;color:var(--ps-muted);font-size:.82rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:6px;padding:0}
        .idc-reset:hover{color:#dc2626}

        /* Preview */
        .idc-preview{position:sticky;top:20px;overflow:hidden}
        .idc-preview-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 20px;border-bottom:1px solid var(--ps-line)}
        .idc-preview-head h2{font-family:var(--ps-font);font-size:1rem;font-weight:700;color:var(--ps-ink);margin:0;display:flex;align-items:center;gap:8px}
        .idc-live{display:inline-flex;align-items:center;gap:6px;font-size:.74rem;font-weight:500;color:#059669;background:#ecfdf5;border-radius:999px;padding:3px 10px}
        .idc-live::before{content:"";width:6px;height:6px;border-radius:50%;background:#10b981}
        .idc-stage{display:grid;grid-template-columns:minmax(0,1fr);gap:20px;justify-items:center;padding:26px 22px;background-color:var(--ps-soft);background-image:radial-gradient(#e2e8f0 1px,transparent 1px);background-size:16px 16px}
        .idc-stage.portrait{grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:start}
        .idc-face{width:100%;display:flex;flex-direction:column;align-items:center;gap:8px}
        .idc-face-label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--ps-muted)}
        .idc-face canvas{display:block;width:100%;max-width:440px;height:auto;filter:drop-shadow(0 12px 22px rgb(15 23 42 / .18))}
        .idc-stage.portrait .idc-face canvas{max-width:230px}
        .idc-actions{display:flex;flex-wrap:wrap;gap:8px;padding:14px 20px;border-top:1px solid var(--ps-line)}
        .idc-actions .ps-btn{flex:1 1 auto}
        .idc-foot-note{font-size:.76rem;color:var(--ps-muted);padding:0 20px 14px;display:flex;gap:6px;align-items:center}

        /* Bulk */
        .idc-bulk{margin-top:28px;padding:28px}
        .idc-bulk-head{display:flex;gap:14px;align-items:flex-start;margin-bottom:22px}
        .idc-bulk-head .ps-card-icon{margin:0;flex-shrink:0}
        .idc-bulk-head h2{font-size:1.35rem;font-weight:700;margin:0 0 4px}
        .idc-bulk-head p{color:var(--ps-muted);margin:0;font-size:.94rem}
        .idc-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
        .idc-step{border:1px solid var(--ps-line);border-radius:14px;padding:16px;display:flex;flex-direction:column;gap:10px;background:#fff}
        .idc-step-top{display:flex;align-items:center;gap:10px}
        .idc-step-num{width:26px;height:26px;border-radius:50%;background:var(--ps-grad);color:#fff;font-size:.8rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .idc-step-top b{color:var(--ps-ink);font-size:.92rem}
        .idc-step p{font-size:.8rem;color:var(--ps-muted);margin:0}
        .idc-step p code{font-size:.76rem;background:var(--ps-soft);border-radius:4px;padding:1px 4px;color:var(--ps-ink)}
        .idc-step .ps-btn{margin-top:auto}
        .idc-sheet{margin-top:22px;display:none;grid-template-columns:minmax(0,420px) 1fr;gap:24px;align-items:start}
        .idc-sheet.show{display:grid}
        .idc-sheet canvas{width:100%;height:auto;border:1px solid var(--ps-line);border-radius:6px;box-shadow:var(--ps-shadow);background:#fff}
        .idc-sheet-side{display:flex;flex-direction:column;gap:14px}
        .idc-summary{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
        .idc-summary div{border:1px solid var(--ps-line);border-radius:12px;padding:12px;text-align:center}
        .idc-summary b{display:block;font-family:var(--ps-display);font-size:1.4rem;color:var(--ps-ink);line-height:1.1}
        .idc-summary span{font-size:.74rem;color:var(--ps-muted)}
        .idc-pager{display:flex;align-items:center;gap:10px}
        .idc-pager span{font-weight:500;font-size:.88rem;color:var(--ps-ink);flex:1;text-align:center}
        .idc-pager button{width:36px;height:36px;border-radius:10px;border:1px solid var(--ps-line);background:#fff;cursor:pointer;color:var(--ps-text)}
        .idc-pager button:disabled{opacity:.4;cursor:default}
        .idc-warn{font-size:.8rem;color:#b45309;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:10px 12px;display:none}

        /* About + FAQ */
        .idc-about{margin-top:48px}
        .idc-features{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:24px}
        .idc-feature{display:flex;gap:12px;align-items:flex-start;padding:16px;border:1px solid var(--ps-line);border-radius:14px;background:#fff}
        .idc-feature i{width:36px;height:36px;border-radius:10px;background:var(--ps-tint);color:var(--ps-primary);display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .idc-feature b{display:block;color:var(--ps-ink);font-size:.92rem;margin-bottom:2px}
        .idc-feature span{font-size:.84rem;color:var(--ps-muted);line-height:1.5}
        .idc-faq{margin-top:48px}

        .idc-qr-host{position:absolute;left:-9999px;top:0}

        @media (max-width: 991.98px){
            .idc-grid{grid-template-columns:minmax(0,1fr)}
            .idc-preview{position:static;order:-1}
            .idc-features{grid-template-columns:1fr 1fr}
            .idc-sheet{grid-template-columns:1fr}
            .idc-sheet canvas{max-width:420px;margin:0 auto}
        }
        @media (max-width: 767.98px){
            .idc-steps,.idc-features{grid-template-columns:1fr}
            .idc-bulk{padding:20px}
            .idc-stage{padding:20px 14px}
        }
    </style>

    <?php $ui['tool_header']('idcard'); ?>

    <div class="container mb-5 idc-app">

        <div class="idc-grid">
            <!-- ================= Editor ================= -->
            <form class="idc-panel" id="idcForm" autocomplete="off" onsubmit="return false">
                <div class="idc-sec">
                    <h3><i class="fas fa-palette"></i> Design</h3>
                    <div class="idc-field">
                        <span class="idc-label">Layout</span>
                        <div class="idc-seg" role="radiogroup" aria-label="Card layout">
                            <button type="button" data-layout="landscape" role="radio" onclick="setLayout('landscape')"><i class="fas fa-rectangle-list"></i> Landscape</button>
                            <button type="button" data-layout="portrait" role="radio" onclick="setLayout('portrait')"><i class="fas fa-id-badge"></i> Portrait</button>
                        </div>
                    </div>
                    <div class="idc-field">
                        <span class="idc-label">Card colour</span>
                        <div class="idc-swatches" id="swatches">
                            <label class="idc-swatch idc-swatch-custom" title="Custom colour"><input type="color" id="cardColor" value="#4f46e5" aria-label="Custom card colour"></label>
                            <span class="idc-hex" id="colorValue">#4f46e5</span>
                        </div>
                    </div>
                    <div class="idc-field">
                        <label for="cardTitle">Card title</label>
                        <input type="text" id="cardTitle" list="cardTitleList" value="IDENTITY CARD" maxlength="30">
                        <datalist id="cardTitleList">
                            <option value="IDENTITY CARD"><option value="EMPLOYEE ID"><option value="STUDENT ID"><option value="STAFF ID"><option value="VISITOR PASS"><option value="MEMBER CARD">
                        </datalist>
                    </div>
                </div>

                <div class="idc-sec">
                    <h3><i class="fas fa-building"></i> Organization</h3>
                    <div class="idc-field">
                        <label for="orgName">Organization name</label>
                        <input type="text" id="orgName" placeholder="e.g. Sunrise Public School">
                    </div>
                    <div class="idc-field">
                        <span class="idc-label">Logo <span style="font-weight:400;color:var(--ps-muted)">(optional)</span></span>
                        <label class="idc-drop" id="logoDrop">
                            <input type="file" id="logoInput" accept="image/*">
                            <div class="idc-thumb contain" id="logoThumb"><i class="fas fa-shapes"></i></div>
                            <div class="idc-drop-text"><b id="logoName">Upload logo</b><span>PNG with a transparent background works best</span></div>
                            <button type="button" class="idc-remove" id="logoRemove" style="display:none" aria-label="Remove logo"><i class="fas fa-xmark"></i></button>
                        </label>
                    </div>
                </div>

                <div class="idc-sec">
                    <h3><i class="fas fa-user"></i> Cardholder</h3>
                    <div class="idc-field">
                        <span class="idc-label">Photo</span>
                        <label class="idc-drop" id="photoDrop">
                            <input type="file" id="photoInput" accept="image/*">
                            <div class="idc-thumb" id="photoThumb"><i class="fas fa-user"></i></div>
                            <div class="idc-drop-text"><b id="photoName">Upload or drop a photo</b><span>Passport-style photos crop best</span></div>
                            <button type="button" class="idc-remove" id="photoRemove" style="display:none" aria-label="Remove photo"><i class="fas fa-xmark"></i></button>
                        </label>
                    </div>
                    <div class="idc-field">
                        <label for="fullName">Full name</label>
                        <input type="text" id="fullName" placeholder="e.g. Priya Sharma">
                    </div>
                    <div class="idc-row2">
                        <div class="idc-field">
                            <label for="idNumber">ID number</label>
                            <input type="text" id="idNumber" placeholder="e.g. EMP-1042">
                        </div>
                        <div class="idc-field">
                            <label for="designation">Designation / class</label>
                            <input type="text" id="designation" placeholder="e.g. Faculty">
                        </div>
                        <div class="idc-field">
                            <label for="validTill">Valid till</label>
                            <input type="date" id="validTill">
                        </div>
                        <div class="idc-field">
                            <label for="bloodGroup">Blood group</label>
                            <select id="bloodGroup">
                                <option value="">—</option>
                                <option>A+</option><option>A-</option>
                                <option>B+</option><option>B-</option>
                                <option>AB+</option><option>AB-</option>
                                <option>O+</option><option>O-</option>
                            </select>
                        </div>
                    </div>
                    <div class="idc-field">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" placeholder="e.g. +91 98765 43210">
                    </div>
                </div>

                <div class="idc-sec">
                    <h3><i class="fas fa-rotate"></i> Back of card</h3>
                    <div class="idc-field">
                        <label for="address">Address</label>
                        <textarea id="address" placeholder="e.g. 221B Baker Street, New Delhi"></textarea>
                    </div>
                    <div class="idc-field">
                        <label for="signatory">Signatory title</label>
                        <input type="text" id="signatory" placeholder="Authorized Signatory">
                    </div>
                    <div class="idc-field">
                        <label for="backNote">Return note</label>
                        <input type="text" id="backNote" value="If found, please return this card to the issuing organization." maxlength="140">
                    </div>
                </div>

                <div class="idc-sec" style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:.78rem;color:var(--ps-muted)"><i class="fas fa-lock" style="margin-right:5px"></i>Saved in this browser only</span>
                    <button type="button" class="idc-reset" onclick="resetForm()"><i class="fas fa-rotate-left"></i> Reset</button>
                </div>
            </form>

            <!-- ================= Preview ================= -->
            <div class="idc-panel idc-preview">
                <div class="idc-preview-head">
                    <h2><i class="fas fa-eye" style="color:var(--ps-primary)"></i> Preview</h2>
                    <span class="idc-live">Live</span>
                </div>
                <div class="idc-stage" id="stage">
                    <div class="idc-face"><span class="idc-face-label">Front</span><canvas id="idcardCanvasFront" width="1280" height="800" aria-label="ID card front preview"></canvas></div>
                    <div class="idc-face"><span class="idc-face-label">Back</span><canvas id="idcardCanvasBack" width="1280" height="800" aria-label="ID card back preview"></canvas></div>
                </div>
                <div class="idc-actions">
                    <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" onclick="downloadFace('front')"><i class="fas fa-download"></i> Front PNG</button>
                    <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" onclick="downloadFace('back')"><i class="fas fa-download"></i> Back PNG</button>
                    <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" onclick="printSingleCard()"><i class="fas fa-print"></i> Print card</button>
                </div>
                <div class="idc-foot-note"><i class="fas fa-ruler-combined"></i> Prints at standard ID card size (85.6 × 54 mm).</div>
            </div>
        </div>

        <!-- ================= Bulk ================= -->
        <section class="idc-panel idc-bulk" aria-labelledby="bulkTitle">
            <div class="idc-bulk-head">
                <div class="ps-card-icon"><i class="fas fa-layer-group"></i></div>
                <div>
                    <h2 id="bulkTitle">Bulk generate &amp; print sheets</h2>
                    <p>Make a whole batch from a CSV. Cards use the design, organization and logo from above, laid out at real size on A4 sheets with cut guides.</p>
                </div>
            </div>

            <div class="idc-steps">
                <div class="idc-step">
                    <div class="idc-step-top"><span class="idc-step-num">1</span><b>Get the template</b></div>
                    <p>Columns: <code>name</code>, <code>id_number</code>, <code>designation</code>, <code>blood_group</code>, <code>phone</code>, <code>valid_till</code>, <code>photo</code></p>
                    <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" onclick="downloadSampleCSV()"><i class="fas fa-file-csv"></i> Sample CSV</button>
                </div>
                <div class="idc-step">
                    <div class="idc-step-top"><span class="idc-step-num">2</span><b>Upload your data</b></div>
                    <label class="idc-drop" id="csvDrop" style="padding:10px">
                        <input type="file" id="csvInput" accept=".csv,text/csv">
                        <div class="idc-thumb" style="width:40px;height:40px;font-size:1rem"><i class="fas fa-file-csv"></i></div>
                        <div class="idc-drop-text"><b id="csvName">Choose CSV file</b></div>
                    </label>
                    <label class="idc-drop" id="bulkPhotoDrop" style="padding:10px">
                        <input type="file" id="bulkPhotos" accept="image/*" multiple>
                        <div class="idc-thumb" style="width:40px;height:40px;font-size:1rem"><i class="fas fa-images"></i></div>
                        <div class="idc-drop-text"><b id="bulkPhotoName">Photos (optional)</b><span>Matched by the <code>photo</code> column or ID number</span></div>
                    </label>
                </div>
                <div class="idc-step">
                    <div class="idc-step-top"><span class="idc-step-num">3</span><b>Generate</b></div>
                    <p>Landscape: 10 cards per A4 page. Portrait: 9 per page. Pages are 300 dpi.</p>
                    <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" id="bulkBtn" onclick="generatePrintSheet()"><i class="fas fa-wand-magic-sparkles"></i> Generate sheets</button>
                </div>
            </div>

            <div class="idc-sheet" id="sheetArea">
                <canvas id="sheetCanvas" width="2480" height="3508" aria-label="Print sheet preview"></canvas>
                <div class="idc-sheet-side">
                    <div class="idc-summary">
                        <div><b id="sumCards">0</b><span>cards</span></div>
                        <div><b id="sumPages">0</b><span>pages</span></div>
                        <div><b id="sumPhotos">0</b><span>photos matched</span></div>
                    </div>
                    <div class="idc-warn" id="sheetWarn"></div>
                    <div class="idc-pager">
                        <button type="button" id="prevPage" onclick="changeSheetPage(-1)" aria-label="Previous page"><i class="fas fa-chevron-left"></i></button>
                        <span id="pageIndicator">Page 1 of 1</span>
                        <button type="button" id="nextPage" onclick="changeSheetPage(1)" aria-label="Next page"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <button type="button" class="ps-btn ps-btn-primary ps-btn-sm" onclick="printAllSheets()"><i class="fas fa-print"></i> Print all pages</button>
                    <button type="button" class="ps-btn ps-btn-ghost ps-btn-sm" onclick="downloadCurrentSheetPage()"><i class="fas fa-download"></i> Download this page (PNG)</button>
                    <p style="font-size:.78rem;color:var(--ps-muted);margin:0">When printing, set scale to <b>100%</b> / "Actual size" so cards come out at 85.6 × 54 mm.</p>
                </div>
            </div>
        </section>

        <!-- ================= About ================= -->
        <section class="idc-about" aria-labelledby="aboutTitle">
            <?php $ui['section_head']('About this tool', 'Print-ready ID cards in minutes', 'Design a clean identification card in your browser: no design software, and nothing uploaded to a server.', 'aboutTitle'); ?>

            <div class="idc-features">
                <div class="idc-feature"><i class="fas fa-eye"></i><div><b>Live front &amp; back</b><span>See both sides update as you type, in landscape or portrait.</span></div></div>
                <div class="idc-feature"><i class="fas fa-qrcode"></i><div><b>Scannable QR code</b><span>Encodes the cardholder's name, ID and organization.</span></div></div>
                <div class="idc-feature"><i class="fas fa-image"></i><div><b>Your logo &amp; colours</b><span>Add a logo, pick a brand colour and set the card title.</span></div></div>
                <div class="idc-feature"><i class="fas fa-layer-group"></i><div><b>Bulk from CSV</b><span>Generate a whole class or team at once, photos included.</span></div></div>
                <div class="idc-feature"><i class="fas fa-print"></i><div><b>True-size printing</b><span>Standard 85.6 × 54 mm cards on A4 with cut guides, at 300 dpi.</span></div></div>
                <div class="idc-feature"><i class="fas fa-lock"></i><div><b>Private by design</b><span>Photos and data never leave your browser.</span></div></div>
            </div>
        </section>

        <section class="idc-faq" aria-labelledby="faqTitle">
            <?php $ui['section_head']('FAQ', 'Frequently asked questions', '', 'faqTitle'); ?>

            <div class="ps-faq">
                <details open><summary>Is my photo or CSV data uploaded anywhere?</summary><p>No. The photo, CSV parsing, QR generation and card rendering all happen in your browser. Nothing is sent to a server.</p></details>
                <details><summary>What does the QR code contain?</summary><p>The cardholder's name, ID number, designation, organization and validity date as plain text, so any QR scanner can show who the card belongs to.</p></details>
                <details><summary>What columns should my CSV have?</summary><p><code>name</code>, <code>id_number</code>, <code>designation</code>, <code>blood_group</code>, <code>phone</code>, <code>valid_till</code> and optionally <code>photo</code>. Download the sample CSV for the exact format. Values that contain commas should be wrapped in double quotes.</p></details>
                <details><summary>How do bulk photos get matched to people?</summary><p>Upload the photos alongside the CSV. Each row uses the file named in its <code>photo</code> column (e.g. <code>priya.jpg</code>); if that column is empty, a file named after the ID number (e.g. <code>EMP-1042.jpg</code>) is used. Rows without a match get a placeholder.</p></details>
                <details><summary>How many cards fit on one sheet?</summary><p>10 landscape or 9 portrait cards per A4 page, at the standard 85.6 × 54 mm ID card size. Print at 100% scale ("Actual size") for correct dimensions.</p></details>
                <details><summary>Can I use this for students or employees?</summary><p>Yes. Use "Designation / class" for a job title or class and section, "ID number" for an employee code or roll number, and change the card title to Student ID, Employee ID and so on.</p></details>
            </div>
        </section>
    </div>

    <div class="idc-qr-host" id="qrHost" aria-hidden="true"></div>

    <script>
        const FORM_KEY = 'psofts_idcard_form';
        const FIELDS = ['orgName', 'cardTitle', 'fullName', 'idNumber', 'designation', 'validTill', 'bloodGroup', 'phone', 'address', 'signatory', 'backNote', 'cardColor'];
        const PRESET_COLORS = ['#4f46e5', '#7c3aed', '#0ea5e9', '#059669', '#dc2626', '#ea580c', '#be185d', '#0f172a'];
        const FONT = '"Inter", system-ui, -apple-system, "Segoe UI", sans-serif';
        const DISPLAY = '"Jost", "Inter", system-ui, sans-serif';
        const PREVIEW_SCALE = 2; // card canvases are 2x the 640x400 layout (~375 dpi at 85.6 mm)

        const idcardCanvasFront = document.getElementById('idcardCanvasFront');
        const idcardCanvasBack = document.getElementById('idcardCanvasBack');
        const qrHost = document.getElementById('qrHost');

        let layout = 'landscape';
        let photoImage = null;
        let logoImage = null;

        // ---------------- colour helpers ----------------
        function hexToRgb(hex) {
            const h = hex.replace('#', '');
            const n = parseInt(h.length === 3 ? h.split('').map(c => c + c).join('') : h, 16);
            return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
        }
        function rgbToHex(rgb) {
            return '#' + rgb.map(v => Math.max(0, Math.min(255, Math.round(v))).toString(16).padStart(2, '0')).join('');
        }
        // amount > 0 mixes toward white, < 0 toward black
        function shade(hex, amount) {
            const target = amount > 0 ? 255 : 0;
            const a = Math.abs(amount);
            return rgbToHex(hexToRgb(hex).map(v => v + (target - v) * a));
        }
        function luminance(hex) {
            const [r, g, b] = hexToRgb(hex).map(v => {
                v /= 255;
                return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
            });
            return 0.2126 * r + 0.7152 * g + 0.0722 * b;
        }
        function onColor(hex) {
            return luminance(hex) > 0.45 ? '#0f172a' : '#ffffff';
        }

        // ---------------- canvas helpers ----------------
        function roundedRect(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.arcTo(x + w, y, x + w, y + h, r);
            ctx.arcTo(x + w, y + h, x, y + h, r);
            ctx.arcTo(x, y + h, x, y, r);
            ctx.arcTo(x, y, x + w, y, r);
            ctx.closePath();
        }
        function setFont(ctx, weight, size, family) {
            ctx.font = `${weight} ${size}px ${family || FONT}`;
        }
        function setSpacing(ctx, px) {
            if ('letterSpacing' in ctx) ctx.letterSpacing = px + 'px';
        }
        function ellipsize(ctx, text, maxW) {
            text = String(text);
            if (ctx.measureText(text).width <= maxW) return text;
            while (text.length > 1 && ctx.measureText(text + '…').width > maxW) text = text.slice(0, -1);
            return text + '…';
        }
        // Shrink the font until the text fits, then ellipsize as a last resort
        function fitText(ctx, text, maxW, weight, size, minSize, family) {
            let s = size;
            setFont(ctx, weight, s, family);
            while (s > minSize && ctx.measureText(text).width > maxW) {
                s -= 1;
                setFont(ctx, weight, s, family);
            }
            return ellipsize(ctx, text, maxW);
        }
        function wrapLines(ctx, text, maxW, maxLines) {
            const words = String(text).split(/\s+/).filter(Boolean);
            const lines = [];
            let line = '';
            for (const w of words) {
                const test = line ? line + ' ' + w : w;
                if (ctx.measureText(test).width > maxW && line) {
                    lines.push(line);
                    line = w;
                    if (lines.length === maxLines) break;
                } else {
                    line = test;
                }
            }
            if (lines.length < maxLines && line) lines.push(line);
            if (lines.length === maxLines && words.join(' ') !== lines.join(' ')) {
                lines[maxLines - 1] = ellipsize(ctx, lines[maxLines - 1] + '…', maxW);
            }
            return lines;
        }

        function drawImageCover(ctx, img, x, y, w, h) {
            const scale = Math.max(w / img.width, h / img.height);
            const sw = w / scale, sh = h / scale;
            // bias the crop slightly upward so faces aren't cut off
            ctx.drawImage(img, (img.width - sw) / 2, Math.max(0, (img.height - sh) * 0.3), sw, sh, x, y, w, h);
        }
        function drawImageContain(ctx, img, x, y, w, h) {
            const scale = Math.min(w / img.width, h / img.height);
            const dw = img.width * scale, dh = img.height * scale;
            ctx.drawImage(img, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
        }

        function drawPhoto(ctx, img, x, y, w, h, color) {
            ctx.save();
            ctx.shadowColor = 'rgba(15, 23, 42, 0.22)';
            ctx.shadowBlur = 14;
            ctx.shadowOffsetY = 4;
            roundedRect(ctx, x - 4, y - 4, w + 8, h + 8, 16);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.restore();

            ctx.save();
            roundedRect(ctx, x, y, w, h, 12);
            ctx.clip();
            if (img) {
                drawImageCover(ctx, img, x, y, w, h);
            } else {
                ctx.fillStyle = shade(color, 0.86);
                ctx.fillRect(x, y, w, h);
                ctx.fillStyle = shade(color, 0.55);
                ctx.beginPath();
                ctx.arc(x + w / 2, y + h * 0.4, w * 0.2, 0, Math.PI * 2);
                ctx.fill();
                ctx.beginPath();
                ctx.ellipse(x + w / 2, y + h * 1.02, w * 0.42, h * 0.36, 0, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.restore();
        }

        function drawLogo(ctx, img, x, y, size) {
            ctx.save();
            roundedRect(ctx, x, y, size, size, size * 0.24);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.clip();
            drawImageContain(ctx, img, x + size * 0.12, y + size * 0.12, size * 0.76, size * 0.76);
            ctx.restore();
        }

        function drawField(ctx, label, value, x, y, maxW, valueColor) {
            ctx.textAlign = 'left';
            ctx.textBaseline = 'alphabetic';
            setFont(ctx, 600, 10.5);
            setSpacing(ctx, 1);
            ctx.fillStyle = '#64748b';
            ctx.fillText(label.toUpperCase(), x, y);
            setSpacing(ctx, 0);
            setFont(ctx, 700, 15);
            ctx.fillStyle = valueColor || '#0f172a';
            ctx.fillText(ellipsize(ctx, value, maxW), x, y + 20);
        }

        function drawPill(ctx, text, x, y, color, align) {
            setFont(ctx, 600, 13);
            const label = ellipsize(ctx, text, 260);
            const w = ctx.measureText(label).width + 24, h = 26;
            const left = align === 'center' ? x - w / 2 : x;
            roundedRect(ctx, left, y, w, h, 13);
            ctx.fillStyle = shade(color, 0.86);
            ctx.fill();
            ctx.fillStyle = luminance(color) > 0.45 ? shade(color, -0.55) : shade(color, -0.15);
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, left + w / 2, y + h / 2 + 1);
        }

        function drawCardShell(ctx, W, H, color, headH) {
            ctx.clearRect(0, 0, W, H);
            ctx.save();
            roundedRect(ctx, 0, 0, W, H, 18);
            ctx.clip();
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, W, H);

            const grad = ctx.createLinearGradient(0, 0, W, headH);
            grad.addColorStop(0, color);
            grad.addColorStop(1, shade(color, -0.28));
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, W, headH);

            // soft decorative circles in the header
            ctx.fillStyle = luminance(color) > 0.45 ? 'rgba(255,255,255,0.22)' : 'rgba(255,255,255,0.08)';
            ctx.beginPath(); ctx.arc(W - 40, -10, headH * 1.05, 0, Math.PI * 2); ctx.fill();
            ctx.restore();

            // re-clip for the rest of the drawing, and keep the body white below the header
            ctx.save();
            roundedRect(ctx, 0, 0, W, H, 18);
            ctx.clip();
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, headH, W, H - headH);
            const stripe = ctx.createLinearGradient(0, 0, W, 0);
            stripe.addColorStop(0, color);
            stripe.addColorStop(1, shade(color, -0.28));
            ctx.fillStyle = stripe;
            ctx.fillRect(0, H - 12, W, 12);
        }
        function endCardShell(ctx) {
            ctx.restore();
        }

        function qrImage(text) {
            qrHost.innerHTML = '';
            new QRCode(qrHost, { text: text || ' ', width: 256, height: 256, correctLevel: QRCode.CorrectLevel.M });
            return qrHost.querySelector('canvas') || qrHost.querySelector('img');
        }
        function qrText(d) {
            return [
                'Name: ' + (d.fullName || ''),
                d.idNumber ? 'ID: ' + d.idNumber : '',
                d.designation ? 'Role: ' + d.designation : '',
                'Org: ' + d.orgName,
                d.validTill ? 'Valid till: ' + d.validTill : ''
            ].filter(Boolean).join('\n');
        }
        function drawQR(ctx, d, x, y, size) {
            roundedRect(ctx, x - 6, y - 6, size + 12, size + 12, 10);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 1;
            ctx.stroke();
            const img = qrImage(qrText(d));
            if (img) ctx.drawImage(img, x, y, size, size);
        }

        function formatDate(v) {
            if (!v) return '';
            const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v);
            if (!m) return v;
            return new Date(+m[1], +m[2] - 1, +m[3]).toLocaleDateString(undefined, { day: '2-digit', month: 'short', year: 'numeric' });
        }

        function frontFields(d) {
            return [
                ['ID No.', d.idNumber],
                ['Valid till', formatDate(d.validTill)],
                ['Blood group', d.bloodGroup, '#dc2626'],
                ['Phone', d.phone]
            ].filter(f => f[1]);
        }

        // ---------------- card faces (drawn in 640x400 / 400x640 layout units) ----------------
        function drawFrontFace(ctx, d) {
            const color = d.color, ink = onColor(color);
            const name = d.fullName || 'Full Name';
            if (d.layout === 'portrait') {
                const W = 400, H = 640, headH = 150;
                drawCardShell(ctx, W, H, color, headH);
                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
                let ty = 60;
                if (d.logo) { drawLogo(ctx, d.logo, W / 2 - 22, 16, 44); ty = 86; }
                ctx.fillStyle = ink;
                ctx.fillText(fitText(ctx, d.orgName, W - 48, 700, 22, 13, DISPLAY), W / 2, ty);
                setFont(ctx, 600, 11); setSpacing(ctx, 2.5);
                ctx.globalAlpha = 0.85;
                ctx.fillText(ellipsize(ctx, d.cardTitle, W - 60), W / 2, ty + 22);
                ctx.globalAlpha = 1; setSpacing(ctx, 0);

                drawPhoto(ctx, d.photo, (W - 146) / 2, 124, 146, 174, color);

                ctx.textAlign = 'center';
                ctx.fillStyle = '#0f172a';
                ctx.fillText(fitText(ctx, name, W - 50, 700, 25, 14, DISPLAY), W / 2, 336);
                if (d.designation) drawPill(ctx, d.designation, W / 2, 348, color, 'center');

                const fields = frontFields(d);
                fields.forEach((f, i) => drawField(ctx, f[0], f[1], 44 + (i % 2) * 172, 404 + Math.floor(i / 2) * 46, 150, f[2]));
                drawQR(ctx, d, (W - 84) / 2, fields.length > 2 ? 506 : 470, 84);
                endCardShell(ctx);
            } else {
                const W = 640, H = 400, headH = 92;
                drawCardShell(ctx, W, H, color, headH);
                let tx = 30;
                if (d.logo) { drawLogo(ctx, d.logo, 26, 18, 56); tx = 96; }
                ctx.textAlign = 'left';
                ctx.textBaseline = 'alphabetic';
                ctx.fillStyle = ink;
                ctx.fillText(fitText(ctx, d.orgName, W - tx - 30, 700, 25, 14, DISPLAY), tx, 50);
                setFont(ctx, 600, 11); setSpacing(ctx, 2.5);
                ctx.globalAlpha = 0.85;
                ctx.fillText(ellipsize(ctx, d.cardTitle, W - tx - 30), tx, 72);
                ctx.globalAlpha = 1; setSpacing(ctx, 0);

                drawPhoto(ctx, d.photo, 30, 114, 128, 156, color);

                const x = 186;
                ctx.textAlign = 'left';
                ctx.fillStyle = '#0f172a';
                ctx.fillText(fitText(ctx, name, W - x - 30, 700, 27, 15, DISPLAY), x, 140);
                let fy = 186;
                if (d.designation) { drawPill(ctx, d.designation, x, 152, color); fy = 212; }
                frontFields(d).forEach((f, i) => drawField(ctx, f[0], f[1], x + (i % 2) * 160, fy + Math.floor(i / 2) * 48, 145, f[2]));
                drawQR(ctx, d, W - 30 - 86, H - 30 - 86, 86);
                endCardShell(ctx);
            }
        }

        function drawBackFace(ctx, d) {
            const color = d.color, ink = onColor(color);
            const portrait = d.layout === 'portrait';
            const W = portrait ? 400 : 640, H = portrait ? 640 : 400, headH = portrait ? 66 : 56;
            drawCardShell(ctx, W, H, color, headH);

            ctx.textAlign = 'center';
            ctx.textBaseline = 'alphabetic';
            ctx.fillStyle = ink;
            ctx.fillText(fitText(ctx, d.orgName, W - 60, 700, 19, 12, DISPLAY), W / 2, headH / 2 + 7);

            const x = portrait ? 36 : 32;
            const colW = portrait ? W - 72 : 330;
            let y = headH + 38;

            // Cardholder box
            const boxX = portrait ? x : 400, boxY = portrait ? y - 16 : y - 16, boxW = portrait ? colW : W - 400 - 32, boxH = 70;
            roundedRect(ctx, boxX, boxY, boxW, boxH, 12);
            ctx.fillStyle = shade(color, 0.92);
            ctx.fill();
            ctx.textAlign = 'left';
            setFont(ctx, 600, 10); setSpacing(ctx, 1);
            ctx.fillStyle = '#64748b';
            ctx.fillText('CARDHOLDER', boxX + 14, boxY + 22);
            setSpacing(ctx, 0);
            ctx.fillStyle = '#0f172a';
            ctx.fillText(fitText(ctx, d.fullName || 'Full Name', boxW - 28, 700, 16, 11, DISPLAY), boxX + 14, boxY + 43);
            setFont(ctx, 500, 12);
            ctx.fillStyle = '#475569';
            ctx.fillText(ellipsize(ctx, [d.idNumber, d.designation].filter(Boolean).join(' · ') || ' ', boxW - 28), boxX + 14, boxY + 60);
            if (portrait) y += boxH + 18;

            const fields = [['Blood group', d.bloodGroup, '#dc2626'], ['Phone', d.phone], ['Valid till', formatDate(d.validTill)]].filter(f => f[1]);
            fields.forEach(f => { drawField(ctx, f[0], f[1], x, y, colW, f[2]); y += 46; });

            if (d.address) {
                setFont(ctx, 600, 10.5); setSpacing(ctx, 1);
                ctx.fillStyle = '#64748b';
                ctx.textAlign = 'left';
                ctx.fillText('ADDRESS', x, y);
                setSpacing(ctx, 0);
                setFont(ctx, 500, 13.5);
                ctx.fillStyle = '#0f172a';
                const maxLines = portrait ? 4 : Math.max(1, Math.floor((H - 112 - (y + 6)) / 18));
                wrapLines(ctx, d.address, colW, maxLines).forEach((ln, i) => ctx.fillText(ln, x, y + 20 + i * 18));
            }

            // Return note + signature
            setFont(ctx, 'italic 400', 11);
            ctx.fillStyle = '#64748b';
            ctx.textAlign = 'left';
            const noteW = portrait ? colW : 330;
            const noteY = portrait ? H - 150 : H - 70;
            wrapLines(ctx, d.backNote, noteW, 3).forEach((ln, i) => ctx.fillText(ln, x, noteY + i * 15));

            const sx1 = portrait ? W / 2 - 100 : 400, sx2 = portrait ? W / 2 + 100 : W - 32, sy = portrait ? H - 62 : H - 54;
            ctx.strokeStyle = '#cbd5e1';
            ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(sx1, sy); ctx.lineTo(sx2, sy); ctx.stroke();
            setFont(ctx, 600, 11);
            ctx.fillStyle = '#475569';
            ctx.textAlign = 'center';
            ctx.fillText(ellipsize(ctx, d.signatory || 'Authorized Signatory', sx2 - sx1), (sx1 + sx2) / 2, sy + 18);
            endCardShell(ctx);
        }

        function layoutSize(l) {
            return l === 'portrait' ? [400, 640] : [640, 400];
        }

        // ---------------- form ----------------
        function val(id) { return document.getElementById(id).value.trim(); }

        function collectFormData() {
            return {
                layout: layout,
                orgName: val('orgName') || 'Your Organization',
                cardTitle: (val('cardTitle') || 'IDENTITY CARD').toUpperCase(),
                fullName: val('fullName'),
                idNumber: val('idNumber'),
                designation: val('designation'),
                validTill: document.getElementById('validTill').value,
                bloodGroup: document.getElementById('bloodGroup').value,
                phone: val('phone'),
                address: val('address'),
                signatory: val('signatory'),
                backNote: val('backNote'),
                color: document.getElementById('cardColor').value,
                photo: photoImage,
                logo: logoImage
            };
        }

        function renderFace(canvas, drawFn, d) {
            const [W, H] = layoutSize(d.layout);
            canvas.width = W * PREVIEW_SCALE;
            canvas.height = H * PREVIEW_SCALE;
            const ctx = canvas.getContext('2d');
            ctx.setTransform(PREVIEW_SCALE, 0, 0, PREVIEW_SCALE, 0, 0);
            drawFn(ctx, d);
        }

        function render() {
            const d = collectFormData();
            renderFace(idcardCanvasFront, drawFrontFace, d);
            renderFace(idcardCanvasBack, drawBackFace, d);
            document.getElementById('stage').classList.toggle('portrait', layout === 'portrait');
        }

        let renderTimer = null;
        function scheduleRender() {
            clearTimeout(renderTimer);
            renderTimer = setTimeout(function () { render(); saveForm(); }, 120);
        }

        function setLayout(l) {
            layout = l === 'portrait' ? 'portrait' : 'landscape';
            document.querySelectorAll('.idc-seg button').forEach(b => {
                const on = b.dataset.layout === layout;
                b.classList.toggle('active', on);
                b.setAttribute('aria-checked', on);
            });
            scheduleRender();
        }

        function setColor(hex) {
            document.getElementById('cardColor').value = hex;
            syncSwatches();
            scheduleRender();
        }
        function syncSwatches() {
            const current = document.getElementById('cardColor').value.toLowerCase();
            document.getElementById('colorValue').textContent = current;
            document.querySelectorAll('.idc-swatch[data-color]').forEach(s => s.classList.toggle('active', s.dataset.color === current));
            document.querySelector('.idc-swatch-custom').classList.toggle('active', !PRESET_COLORS.includes(current));
        }
        (function buildSwatches() {
            const wrap = document.getElementById('swatches');
            const custom = wrap.querySelector('.idc-swatch-custom');
            PRESET_COLORS.forEach(function (c) {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'idc-swatch';
                b.dataset.color = c;
                b.style.background = c;
                b.title = c;
                b.setAttribute('aria-label', 'Card colour ' + c);
                b.onclick = () => setColor(c);
                wrap.insertBefore(b, custom);
            });
        })();

        function saveForm() {
            const data = { layout: layout };
            FIELDS.forEach(id => { data[id] = document.getElementById(id).value; });
            try { localStorage.setItem(FORM_KEY, JSON.stringify(data)); } catch (e) { /* storage blocked */ }
        }
        function loadForm() {
            let data = null;
            try { data = JSON.parse(localStorage.getItem(FORM_KEY)); } catch (e) { data = null; }
            if (!data) return;
            FIELDS.forEach(id => { if (typeof data[id] === 'string') document.getElementById(id).value = data[id]; });
            if (data.layout) layout = data.layout;
        }
        function resetForm() {
            if (!confirm('Clear all card details?')) return;
            try { localStorage.removeItem(FORM_KEY); } catch (e) { /* ignore */ }
            document.getElementById('idcForm').reset();
            document.getElementById('cardColor').value = PRESET_COLORS[0];
            clearImage('photo');
            clearImage('logo');
            setLayout('landscape');
            syncSwatches();
        }

        document.getElementById('idcForm').addEventListener('input', function (e) {
            if (e.target.type === 'file') return;
            if (e.target.id === 'cardColor') syncSwatches();
            scheduleRender();
        });
        document.getElementById('idcForm').addEventListener('change', function (e) {
            if (e.target.type !== 'file') scheduleRender();
        });

        // ---------------- image inputs (photo + logo) ----------------
        function loadImageFile(file) {
            return new Promise(function (resolve, reject) {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => { URL.revokeObjectURL(url); reject(new Error('bad image')); };
                img.src = url;
            });
        }

        const IMAGE_SLOTS = {
            photo: { input: 'photoInput', thumb: 'photoThumb', name: 'photoName', remove: 'photoRemove', drop: 'photoDrop', icon: 'fa-user', empty: 'Upload or drop a photo' },
            logo:  { input: 'logoInput',  thumb: 'logoThumb',  name: 'logoName',  remove: 'logoRemove',  drop: 'logoDrop',  icon: 'fa-shapes', empty: 'Upload logo' }
        };

        function setImage(slot, file) {
            const s = IMAGE_SLOTS[slot];
            if (!file || !file.type.startsWith('image/')) return;
            loadImageFile(file).then(function (img) {
                if (slot === 'photo') photoImage = img; else logoImage = img;
                const thumb = document.getElementById(s.thumb);
                thumb.innerHTML = '';
                const t = document.createElement('img');
                t.src = img.src;
                t.alt = '';
                thumb.appendChild(t);
                document.getElementById(s.name).textContent = file.name;
                document.getElementById(s.remove).style.display = '';
                render();
            }).catch(() => alert('That file could not be read as an image.'));
        }

        function clearImage(slot) {
            const s = IMAGE_SLOTS[slot];
            if (slot === 'photo') photoImage = null; else logoImage = null;
            document.getElementById(s.input).value = '';
            document.getElementById(s.thumb).innerHTML = `<i class="fas ${s.icon}"></i>`;
            document.getElementById(s.name).textContent = s.empty;
            document.getElementById(s.remove).style.display = 'none';
            render();
        }

        function wireDrop(dropId, onFiles) {
            const drop = document.getElementById(dropId);
            ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.add('drag'); }));
            ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, e => { e.preventDefault(); drop.classList.remove('drag'); }));
            drop.addEventListener('drop', e => { if (e.dataTransfer.files.length) onFiles(e.dataTransfer.files); });
        }

        Object.keys(IMAGE_SLOTS).forEach(function (slot) {
            const s = IMAGE_SLOTS[slot];
            document.getElementById(s.input).addEventListener('change', e => setImage(slot, e.target.files[0]));
            document.getElementById(s.remove).addEventListener('click', e => { e.preventDefault(); e.stopPropagation(); clearImage(slot); });
            wireDrop(s.drop, files => setImage(slot, files[0]));
        });

        // ---------------- downloads & printing ----------------
        function fileSlug(d, suffix) {
            const base = (d.fullName || 'id-card').replace(/[^a-z0-9]+/gi, '-').replace(/^-|-$/g, '').toLowerCase() || 'id-card';
            return base + '-' + suffix + '.png';
        }
        function downloadDataUrl(url, filename) {
            const link = document.createElement('a');
            link.download = filename;
            link.href = url;
            link.click();
        }
        function downloadFace(face) {
            render();
            const d = collectFormData();
            downloadDataUrl((face === 'back' ? idcardCanvasBack : idcardCanvasFront).toDataURL('image/png'), fileSlug(d, face));
        }

        // A4 at 300 dpi, and CR80 card size (85.6 x 53.98 mm) in those pixels
        const DPI_MM = 300 / 25.4;
        const A4 = [Math.round(210 * DPI_MM), Math.round(297 * DPI_MM)]; // 2480 x 3508
        const CARD_LONG = 85.6 * DPI_MM, CARD_SHORT = 53.98 * DPI_MM, GAP = 3 * DPI_MM;

        function cardPixelSize(l) {
            return l === 'portrait' ? [CARD_SHORT, CARD_LONG] : [CARD_LONG, CARD_SHORT];
        }

        // Draws one card face at real size at (x, y) on an A4 canvas, with a dashed cut guide
        function placeCard(pctx, drawFn, d, x, y) {
            const [cw, ch] = cardPixelSize(d.layout);
            const [W, H] = layoutSize(d.layout);
            pctx.save();
            pctx.translate(x, y);
            pctx.scale(cw / W, ch / H);
            drawFn(pctx, d);
            pctx.restore();
            pctx.save();
            pctx.strokeStyle = '#94a3b8';
            pctx.lineWidth = 2;
            pctx.setLineDash([16, 10]);
            roundedRect(pctx, x, y, cw, ch, 18 * cw / W);
            pctx.stroke();
            pctx.restore();
        }

        function newA4Canvas() {
            const c = document.createElement('canvas');
            c.width = A4[0];
            c.height = A4[1];
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, c.width, c.height);
            return c;
        }

        function printImages(win, urls, title) {
            win.document.open();
            win.document.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + title + '</title><style>@page{size:A4;margin:0}html,body{margin:0}img{width:210mm;height:297mm;display:block;page-break-after:always;break-after:page}img:last-child{page-break-after:auto;break-after:auto}</style></head><body>'
                + urls.map(u => '<img src="' + u + '" alt="">').join('') + '</body></html>');
            win.document.close();
            win.onload = function () { win.focus(); win.print(); };
        }

        function openPrintWindow() {
            const win = window.open('', '_blank');
            if (!win) alert('Please allow pop-ups for psofts to print.');
            return win;
        }

        function printSingleCard() {
            const win = openPrintWindow();
            if (!win) return;
            const d = collectFormData();
            const page = newA4Canvas();
            const pctx = page.getContext('2d');
            const [cw, ch] = cardPixelSize(d.layout);
            const topY = 25 * DPI_MM;
            if (d.layout === 'portrait') {
                const x0 = (A4[0] - (cw * 2 + GAP * 3)) / 2;
                placeCard(pctx, drawFrontFace, d, x0, topY);
                placeCard(pctx, drawBackFace, d, x0 + cw + GAP * 3, topY);
            } else {
                const x0 = (A4[0] - cw) / 2;
                placeCard(pctx, drawFrontFace, d, x0, topY);
                placeCard(pctx, drawBackFace, d, x0, topY + ch + GAP * 3);
            }
            pctx.fillStyle = '#94a3b8';
            pctx.font = `500 30px ${FONT}`;
            pctx.textAlign = 'center';
            pctx.fillText('Cut along the dashed lines. Print at 100% scale for 85.6 × 54 mm cards.', A4[0] / 2, 14 * DPI_MM);
            printImages(win, [page.toDataURL('image/png')], 'ID card');
        }

        // ---------------- bulk CSV ----------------
        // RFC 4180-style parser: handles quoted fields with commas, quotes and newlines
        function parseCSVRows(text) {
            const rows = [];
            let row = [], field = '', inQuotes = false;
            text = text.replace(/^﻿/, '');
            for (let i = 0; i < text.length; i++) {
                const c = text[i];
                if (inQuotes) {
                    if (c === '"' && text[i + 1] === '"') { field += '"'; i++; }
                    else if (c === '"') inQuotes = false;
                    else field += c;
                } else if (c === '"') {
                    inQuotes = true;
                } else if (c === ',') {
                    row.push(field); field = '';
                } else if (c === '\n' || c === '\r') {
                    if (c === '\r' && text[i + 1] === '\n') i++;
                    row.push(field); field = '';
                    rows.push(row); row = [];
                } else {
                    field += c;
                }
            }
            if (field || row.length) { row.push(field); rows.push(row); }
            return rows.filter(r => r.some(cell => cell.trim()));
        }

        const HEADER_ALIASES = {
            name: 'name', full_name: 'name', fullname: 'name',
            id_number: 'id_number', id: 'id_number', id_no: 'id_number', roll_no: 'id_number', employee_id: 'id_number',
            designation: 'designation', class: 'designation', role: 'designation', title: 'designation',
            blood_group: 'blood_group', blood: 'blood_group',
            phone: 'phone', mobile: 'phone', contact: 'phone',
            valid_till: 'valid_till', valid: 'valid_till', expiry: 'valid_till', valid_until: 'valid_till',
            photo: 'photo', image: 'photo', photo_file: 'photo'
        };

        function parseCSV(text) {
            const rows = parseCSVRows(text);
            if (rows.length < 2) return [];
            const headers = rows[0].map(h => {
                const key = h.trim().toLowerCase().replace(/[\s.-]+/g, '_');
                return HEADER_ALIASES[key] || key;
            });
            return rows.slice(1).map(cells => {
                const obj = {};
                headers.forEach((h, i) => { obj[h] = (cells[i] || '').trim(); });
                return obj;
            });
        }

        function downloadSampleCSV() {
            const sample = [
                'name,id_number,designation,blood_group,phone,valid_till,photo',
                'Priya Sharma,EMP-1042,Faculty,O+,+91 98765 43210,2027-03-31,priya.jpg',
                'Rahul Verma,STU-2201,"Class 10, Section B",B+,+91 91234 56789,2027-03-31,'
            ].join('\n');
            const blob = new Blob([sample], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            downloadDataUrl(url, 'idcard-sample.csv');
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        document.getElementById('csvInput').addEventListener('change', e => {
            const f = e.target.files[0];
            document.getElementById('csvName').textContent = f ? f.name : 'Choose CSV file';
        });
        document.getElementById('bulkPhotos').addEventListener('change', e => {
            const n = e.target.files.length;
            document.getElementById('bulkPhotoName').textContent = n ? n + (n === 1 ? ' photo selected' : ' photos selected') : 'Photos (optional)';
        });
        wireDrop('csvDrop', files => {
            const dt = new DataTransfer(); dt.items.add(files[0]);
            const input = document.getElementById('csvInput'); input.files = dt.files; input.dispatchEvent(new Event('change'));
        });
        wireDrop('bulkPhotoDrop', files => {
            const dt = new DataTransfer(); Array.from(files).filter(f => f.type.startsWith('image/')).forEach(f => dt.items.add(f));
            const input = document.getElementById('bulkPhotos'); input.files = dt.files; input.dispatchEvent(new Event('change'));
        });

        let sheetPages = [];   // arrays of card data per page (rendered on demand to keep memory low)
        let currentSheetPage = 0;

        function stem(filename) {
            return String(filename).toLowerCase().replace(/\.[a-z0-9]+$/, '').trim();
        }

        async function generatePrintSheet() {
            const file = document.getElementById('csvInput').files[0];
            if (!file) { alert('Please choose a CSV file first.'); return; }
            const btn = document.getElementById('bulkBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating…';
            try {
                const rows = parseCSV(await file.text());
                if (!rows.length) { alert('No rows found in that CSV. Check it has a header row and at least one person.'); return; }

                const photoFiles = {};
                Array.from(document.getElementById('bulkPhotos').files).forEach(f => { photoFiles[stem(f.name)] = f; });
                const images = {};
                let matched = 0;
                const missing = [];
                for (const r of rows) {
                    const key = r.photo ? stem(r.photo) : stem(r.id_number || '');
                    if (!key) continue;
                    if (photoFiles[key]) {
                        if (!images[key]) {
                            try { images[key] = await loadImageFile(photoFiles[key]); } catch (e) { images[key] = null; }
                        }
                        if (images[key]) matched++;
                    } else if (r.photo) {
                        missing.push(r.photo);
                    }
                }

                const base = collectFormData();
                const cards = rows.map(r => Object.assign({}, base, {
                    fullName: r.name || '',
                    idNumber: r.id_number || '',
                    designation: r.designation || '',
                    bloodGroup: r.blood_group || '',
                    phone: r.phone || '',
                    validTill: r.valid_till || '',
                    photo: images[r.photo ? stem(r.photo) : stem(r.id_number || '')] || null
                }));

                const perPage = base.layout === 'portrait' ? 9 : 10;
                sheetPages = [];
                for (let i = 0; i < cards.length; i += perPage) sheetPages.push(cards.slice(i, i + perPage));
                currentSheetPage = 0;

                document.getElementById('sumCards').textContent = cards.length;
                document.getElementById('sumPages').textContent = sheetPages.length;
                document.getElementById('sumPhotos').textContent = matched;
                const warn = document.getElementById('sheetWarn');
                if (missing.length) {
                    warn.textContent = 'No uploaded photo found for: ' + missing.slice(0, 5).join(', ') + (missing.length > 5 ? ' and ' + (missing.length - 5) + ' more' : '') + '. Those cards use a placeholder.';
                    warn.style.display = 'block';
                } else {
                    warn.style.display = 'none';
                }
                document.getElementById('sheetArea').classList.add('show');
                renderSheetPage();
                document.getElementById('sheetArea').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-wand-magic-sparkles"></i> Generate sheets';
            }
        }

        function drawSheet(canvas, cards, pageIndex, pageCount) {
            const ctx = canvas.getContext('2d');
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            const l = cards[0] ? cards[0].layout : layout;
            const [cw, ch] = cardPixelSize(l);
            const cols = l === 'portrait' ? 3 : 2, rows = l === 'portrait' ? 3 : 5;
            const x0 = (A4[0] - (cols * cw + (cols - 1) * GAP)) / 2;
            const y0 = (A4[1] - (rows * ch + (rows - 1) * GAP)) / 2;
            cards.forEach((d, i) => placeCard(ctx, drawFrontFace, d, x0 + (i % cols) * (cw + GAP), y0 + Math.floor(i / cols) * (ch + GAP)));
            ctx.fillStyle = '#94a3b8';
            ctx.font = `500 26px ${FONT}`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'alphabetic';
            ctx.fillText((cards[0] ? cards[0].orgName : '') + '  ·  Page ' + (pageIndex + 1) + ' of ' + pageCount, A4[0] / 2, A4[1] - 30);
        }

        function renderSheetPage() {
            if (!sheetPages.length) return;
            drawSheet(document.getElementById('sheetCanvas'), sheetPages[currentSheetPage], currentSheetPage, sheetPages.length);
            document.getElementById('pageIndicator').textContent = `Page ${currentSheetPage + 1} of ${sheetPages.length}`;
            document.getElementById('prevPage').disabled = currentSheetPage === 0;
            document.getElementById('nextPage').disabled = currentSheetPage === sheetPages.length - 1;
        }

        function changeSheetPage(delta) {
            const next = currentSheetPage + delta;
            if (next < 0 || next >= sheetPages.length) return;
            currentSheetPage = next;
            renderSheetPage();
        }

        function downloadCurrentSheetPage() {
            if (!sheetPages.length) return;
            downloadDataUrl(document.getElementById('sheetCanvas').toDataURL('image/png'), `id-cards-page-${currentSheetPage + 1}.png`);
        }

        function printAllSheets() {
            if (!sheetPages.length) return;
            const win = openPrintWindow();
            if (!win) return;
            const scratch = newA4Canvas();
            const urls = sheetPages.map((cards, i) => {
                drawSheet(scratch, cards, i, sheetPages.length);
                return scratch.toDataURL('image/png');
            });
            printImages(win, urls, 'ID cards');
        }

        // ---------------- init ----------------
        loadForm();
        syncSwatches();
        setLayout(layout);
        render();
        // Canvas text needs the webfonts loaded explicitly before it can use them
        if (document.fonts && document.fonts.load) {
            Promise.all([
                document.fonts.load(`700 20px ${DISPLAY}`),
                document.fonts.load(`600 12px ${FONT}`),
                document.fonts.load(`700 12px ${FONT}`),
                document.fonts.load(`500 12px ${FONT}`)
            ]).then(render).catch(() => {});
        }
    </script>
<?php $this->stop(); ?>

