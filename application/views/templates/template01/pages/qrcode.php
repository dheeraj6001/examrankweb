<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Free QR Code Generator<?php $this->stop(); ?>

<?php $this->start('extra_css'); ?>
<style>
/* Scoped to .qrg-* so nothing leaks into the navbar, footer or popups. */
.er-page .qrg-wrap{margin-top:-60px;position:relative;z-index:2}
.er-page .qrg-panel{background:#fff;border:1px solid var(--border);border-radius:20px;box-shadow:0 20px 50px rgba(11,20,55,.12);padding:clamp(20px,3vw,32px)}
.er-page .qrg-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.er-page .qrg-tab{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--border);background:#fff;color:var(--text);font-size:.88rem;font-weight:500;padding:8px 14px;border-radius:999px;cursor:pointer;transition:all .2s}
.er-page .qrg-tab:hover{border-color:#c7d7fe;color:var(--blue)}
.er-page .qrg-tab.is-active{background:var(--navy);border-color:var(--navy);color:#fff}
.er-page .qrg-label{display:block;font-size:.82rem;font-weight:600;color:var(--navy);margin-bottom:6px}
.er-page .qrg-field{margin-bottom:16px}
.er-page .qrg-input{width:100%;padding:11px 14px;border:1px solid var(--border);border-radius:10px;font-size:.95rem;background:#fff;color:var(--text);transition:border-color .2s,box-shadow .2s}
.er-page .qrg-input:focus{outline:none;border-color:var(--blue-lt);box-shadow:0 0 0 3px rgba(59,130,246,.18)}
.er-page textarea.qrg-input{min-height:96px;resize:vertical}
.er-page .qrg-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.er-page .qrg-color{display:flex;align-items:center;gap:10px;border:1px solid var(--border);border-radius:10px;padding:6px 10px}
.er-page .qrg-color input{width:34px;height:34px;border:0;padding:0;background:none;cursor:pointer}
.er-page .qrg-color code{font-size:.85rem;color:var(--muted)}
.er-page .qrg-preview{background:var(--light);border-radius:16px;padding:24px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;height:100%;min-height:340px}
.er-page .qrg-canvas{background:#fff;border-radius:14px;padding:14px;box-shadow:var(--shadow);display:flex;align-items:center;justify-content:center;min-width:200px;min-height:200px;max-width:100%}
.er-page .qrg-canvas canvas,.er-page .qrg-canvas img{max-width:100%;height:auto!important;display:block}
.er-page .qrg-empty{color:var(--muted);font-size:.9rem;text-align:center;max-width:180px}
.er-page .qrg-empty i{display:block;font-size:2.4rem;color:#c7d7fe;margin-bottom:6px}
.er-page .qrg-error{color:#e11d48;font-size:.85rem;text-align:center;min-height:1.2em;margin:0}
.er-page .qrg-actions{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
.er-page .qrg-btn{display:inline-flex;align-items:center;gap:8px;font-weight:500;font-size:.92rem;padding:11px 20px;border-radius:10px;border:1px solid transparent;cursor:pointer;transition:background .2s,opacity .2s}
.er-page .qrg-btn-primary{background:var(--green);color:#fff}
.er-page .qrg-btn-primary:hover:not(:disabled){background:var(--green-lt)}
.er-page .qrg-btn-ghost{background:#fff;color:var(--navy);border-color:var(--border)}
.er-page .qrg-btn-ghost:hover:not(:disabled){border-color:#c7d7fe;color:var(--blue)}
.er-page .qrg-btn:disabled{opacity:.45;cursor:not-allowed}
.er-page .qrg-hint{font-size:.78rem;color:var(--muted);margin:6px 0 0}
@media(max-width:575px){.er-page .qrg-row{grid-template-columns:1fr}}
</style>
<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main class="er-page">
    <section class="erp-hero erp-hero-plain">
        <div class="container text-center">
            <span class="erp-kicker"><i class="bi bi-qr-code"></i> Free tool</span>
            <h1 class="erp-title">Free <span>QR Code Generator</span></h1>
            <p class="erp-sub">Turn any link, text, Wi-Fi login or contact into a scannable QR code in seconds. No sign-up, no watermark — it runs entirely in your browser.</p>
        </div>
    </section>

    <section class="qrg-wrap">
        <div class="container">
            <div class="qrg-panel">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="qrg-tabs" role="tablist" aria-label="QR code type">
                            <button type="button" class="qrg-tab is-active" data-type="url"><i class="bi bi-link-45deg"></i> Link</button>
                            <button type="button" class="qrg-tab" data-type="text"><i class="bi bi-fonts"></i> Text</button>
                            <button type="button" class="qrg-tab" data-type="wifi"><i class="bi bi-wifi"></i> Wi-Fi</button>
                            <button type="button" class="qrg-tab" data-type="email"><i class="bi bi-envelope"></i> Email</button>
                            <button type="button" class="qrg-tab" data-type="phone"><i class="bi bi-telephone"></i> Phone</button>
                        </div>

                        <div data-pane="url">
                            <div class="qrg-field"><label class="qrg-label" for="qrg-url">Website link</label>
                            <input class="qrg-input" id="qrg-url" type="url" placeholder="https://examrankers.com" autocomplete="off"></div>
                        </div>
                        <div data-pane="text" hidden>
                            <div class="qrg-field"><label class="qrg-label" for="qrg-text">Your text</label>
                            <textarea class="qrg-input" id="qrg-text" placeholder="Type anything to encode"></textarea></div>
                        </div>
                        <div data-pane="wifi" hidden>
                            <div class="qrg-row">
                                <div class="qrg-field"><label class="qrg-label" for="qrg-ssid">Network name (SSID)</label><input class="qrg-input" id="qrg-ssid" type="text" autocomplete="off"></div>
                                <div class="qrg-field"><label class="qrg-label" for="qrg-pass">Password</label><input class="qrg-input" id="qrg-pass" type="text" autocomplete="off"></div>
                            </div>
                            <div class="qrg-field"><label class="qrg-label" for="qrg-sec">Security</label>
                            <select class="qrg-input" id="qrg-sec"><option value="WPA">WPA / WPA2 / WPA3</option><option value="WEP">WEP</option><option value="nopass">None</option></select></div>
                        </div>
                        <div data-pane="email" hidden>
                            <div class="qrg-field"><label class="qrg-label" for="qrg-mail">Email address</label><input class="qrg-input" id="qrg-mail" type="email" autocomplete="off"></div>
                            <div class="qrg-field"><label class="qrg-label" for="qrg-subj">Subject (optional)</label><input class="qrg-input" id="qrg-subj" type="text" autocomplete="off"></div>
                        </div>
                        <div data-pane="phone" hidden>
                            <div class="qrg-field"><label class="qrg-label" for="qrg-tel">Phone number</label><input class="qrg-input" id="qrg-tel" type="tel" placeholder="+91 98765 43210" autocomplete="off"></div>
                        </div>

                        <div class="qrg-row">
                            <div class="qrg-field">
                                <label class="qrg-label" for="qrg-size">Size</label>
                                <select class="qrg-input" id="qrg-size">
                                    <option value="256">Small — 256 px</option>
                                    <option value="512" selected>Medium — 512 px</option>
                                    <option value="1024">Large — 1024 px (print)</option>
                                </select>
                            </div>
                            <div class="qrg-field">
                                <label class="qrg-label" for="qrg-ec">Error correction</label>
                                <select class="qrg-input" id="qrg-ec">
                                    <option value="L">Low (7%)</option>
                                    <option value="M">Medium (15%)</option>
                                    <option value="Q">Quartile (25%)</option>
                                    <option value="H" selected>High (30%)</option>
                                </select>
                            </div>
                        </div>
                        <div class="qrg-row">
                            <div class="qrg-field"><span class="qrg-label">Foreground</span>
                                <label class="qrg-color"><input type="color" id="qrg-fg" value="#0b1437"><code id="qrg-fg-v">#0b1437</code></label></div>
                            <div class="qrg-field"><span class="qrg-label">Background</span>
                                <label class="qrg-color"><input type="color" id="qrg-bg" value="#ffffff"><code id="qrg-bg-v">#ffffff</code></label></div>
                        </div>
                        <p class="qrg-hint">Keep strong contrast between the two colours (dark on light) so every phone can scan it.</p>
                    </div>

                    <div class="col-lg-5">
                        <div class="qrg-preview">
                            <div class="qrg-canvas" id="qrg-canvas" aria-live="polite">
                                <div class="qrg-empty"><i class="bi bi-qr-code"></i>Your QR code appears here as you type</div>
                            </div>
                            <p class="qrg-error" id="qrg-error" role="alert"></p>
                            <div class="qrg-actions">
                                <button type="button" class="qrg-btn qrg-btn-primary" id="qrg-dl" disabled><i class="bi bi-download"></i> Download PNG</button>
                                <button type="button" class="qrg-btn qrg-btn-ghost" id="qrg-copy" disabled><i class="bi bi-clipboard"></i> Copy image</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-head">
                <span class="erp-eyebrow">Why use it</span>
                <h2>Simple, private and print-ready</h2>
                <p>Everything a good QR code generator should do, with nothing in the way.</p>
            </div>
            <?php $perks = [['bi-lightning-charge', 'amber', 'Instant', 'The code updates live as you type — no generate button, no waiting.'], ['bi-shield-lock', 'green', 'Private', 'Generated in your browser. What you enter is never uploaded or stored.'], ['bi-palette', 'violet', 'Customisable', 'Pick colours, size and error correction to fit your poster, paper or screen.'], ['bi-infinity', 'blue', 'Never expires', 'Codes are static, so they work forever — no subscription, no scan limits.']]; ?>
            <div class="row g-4">
                <?php foreach ($perks as [$icon, $color, $title, $text]): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="erp-card erp-card-static">
                        <span class="erp-icon erp-c-<?= e($color) ?>"><i class="bi <?= e($icon) ?>"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p class="mb-0"><?= e($text) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php $faqs = ((!empty($seo) && !empty($seo['faq'])) ? $seo['faq'] : []); ?>
    <?php if (!empty($faqs)): ?>
    <section class="erp-section erp-section-alt" id="faq">
        <div class="container" style="max-width:860px;">
            <div class="erp-head">
                <span class="erp-eyebrow">FAQ</span>
                <h2>Frequently asked questions</h2>
            </div>
            <?php $list1 = $faqs; foreach ($list1 as $i1 => [$question, $answer]): $loop1 = $this->loop($i1, $list1); ?>
            <details class="erp-faq"<?php if (!empty($loop1['first'])): ?> open<?php endif; ?>>
                <summary><?= e($question) ?></summary>
                <div class="erp-faq-body"><?= e($answer) ?></div>
            </details>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="erp-section">
        <div class="container">
            <div class="erp-closing">
                <h2>Need QR codes for exams and certificates?</h2>
                <p>ExamRankers puts a QR code on every question and verifies certificates with a scan — built in, no extra tools.</p>
                <div class="erp-actions">
                    <a href="<?= BASE_PATH ?>/question-qr-codes" class="erp-btn erp-btn-primary">Question QR codes <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    var $ = function (id) { return document.getElementById(id); };
    var type = 'url', timer = null;
    var box = $('qrg-canvas'), err = $('qrg-error'), dl = $('qrg-dl'), cp = $('qrg-copy');
    var EMPTY = box.innerHTML;

    function esc(s) { return String(s).replace(/([\;,":])/g, '\\$1'); }

    function payload() {
        switch (type) {
            case 'url':   return $('qrg-url').value.trim();
            case 'text':  return $('qrg-text').value.trim();
            case 'phone': var t = $('qrg-tel').value.replace(/[^\d+]/g, ''); return t ? 'tel:' + t : '';
            case 'email':
                var m = $('qrg-mail').value.trim(); if (!m) return '';
                var s = $('qrg-subj').value.trim();
                return 'mailto:' + m + (s ? '?subject=' + encodeURIComponent(s) : '');
            case 'wifi':
                var n = $('qrg-ssid').value; if (!n) return '';
                var sec = $('qrg-sec').value;
                return 'WIFI:T:' + sec + ';S:' + esc(n) + ';' + (sec === 'nopass' ? '' : 'P:' + esc($('qrg-pass').value) + ';') + ';';
        }
        return '';
    }

    function reset(msg) {
        box.innerHTML = EMPTY; err.textContent = msg || '';
        dl.disabled = cp.disabled = true;
    }

    function render() {
        var data = payload();
        if (!data) return reset();
        var size = parseInt($('qrg-size').value, 10);
        box.innerHTML = ''; err.textContent = '';
        try {
            new QRCode(box, {
                text: data, width: size, height: size,
                colorDark: $('qrg-fg').value, colorLight: $('qrg-bg').value,
                correctLevel: QRCode.CorrectLevel[$('qrg-ec').value]
            });
            dl.disabled = cp.disabled = false;
        } catch (e) {
            reset('Too much content for this error-correction level. Shorten it or choose a lower level.');
        }
    }

    function queue() { clearTimeout(timer); timer = setTimeout(render, 150); }

    function dataUrl() {
        var c = box.querySelector('canvas');
        return c ? c.toDataURL('image/png') : null;
    }

    document.querySelectorAll('.qrg-tab').forEach(function (b) {
        b.addEventListener('click', function () {
            type = b.dataset.type;
            document.querySelectorAll('.qrg-tab').forEach(function (x) { x.classList.toggle('is-active', x === b); });
            document.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = p.dataset.pane !== type; });
            render();
        });
    });

    document.querySelectorAll('.qrg-input, #qrg-fg, #qrg-bg').forEach(function (el) {
        el.addEventListener('input', queue);
        el.addEventListener('change', queue);
    });
    $('qrg-fg').addEventListener('input', function (e) { $('qrg-fg-v').textContent = e.target.value; });
    $('qrg-bg').addEventListener('input', function (e) { $('qrg-bg-v').textContent = e.target.value; });

    dl.addEventListener('click', function () {
        var u = dataUrl(); if (!u) return;
        var a = document.createElement('a');
        a.download = 'examrankers-qrcode.png'; a.href = u; a.click();
    });

    cp.addEventListener('click', function () {
        var c = box.querySelector('canvas');
        if (!c || !navigator.clipboard || !window.ClipboardItem) { err.textContent = 'Copying is not supported here — use Download instead.'; return; }
        c.toBlob(function (blob) {
            navigator.clipboard.write([new ClipboardItem({'image/png': blob})]).then(function () {
                cp.innerHTML = '<i class="bi bi-check2"></i> Copied';
                setTimeout(function () { cp.innerHTML = '<i class="bi bi-clipboard"></i> Copy image'; }, 1800);
            }, function () { err.textContent = 'Copy was blocked by the browser — use Download instead.'; });
        });
    });
})();
</script>
<?php $this->stop(); ?>
