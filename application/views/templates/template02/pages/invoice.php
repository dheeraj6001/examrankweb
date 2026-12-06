<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $tool_slug = 'invoice'; ?>


<?php $this->start('title'); ?>InvoiceHub<?php $this->stop(); ?>


<?php $this->start('content'); ?>

    <script src="<?= e($this->asset('js/module-gate.js', true)) ?>"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        .input-group{margin-bottom:16px}
        label{display:block;margin-bottom:6px;color:#555;font-weight:500;font-size:.85em}
        input,textarea{width:100%;padding:10px 13px;border:2px solid #e0e0e0;border-radius:8px;font-size:14px;font-family:inherit}
        textarea{resize:vertical;min-height:60px}
        input:focus,textarea:focus{outline:none;border-color:#667eea}
        .two-col{display:grid;grid-template-columns:1fr 1fr;gap:15px}
        .inv-form{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:30px;margin-bottom:25px}
        .items-table{width:100%;border-collapse:collapse;margin:15px 0}
        .items-table th{text-align:left;font-size:.8em;color:#868e96;padding:6px 8px;border-bottom:2px solid #eee}
        .items-table td{padding:6px 8px}
        .items-table input{padding:8px 10px;font-size:13px}
        .items-table .qty,.items-table .price{width:90px}
        .items-table .amount{width:100px;text-align:right;font-weight:500;color:#333;padding-right:10px}
        .row-remove{width:auto;padding:6px 10px;border:none;background:#fff0f0;color:#c0392b;border-radius:6px;cursor:pointer;font-weight:700}
        button.primary{width:auto;padding:12px 24px;border:none;border-radius:10px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;font-weight:500;cursor:pointer;margin-top:5px}
        button.secondary{width:auto;padding:10px 18px;border:2px solid #e0e0e0;border-radius:8px;background:#fff;color:#555;font-weight:500;cursor:pointer;font-size:.85em}
        .btn-row{display:flex;gap:12px;margin-top:15px;flex-wrap:wrap}
        #invoicePreview{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgb(0 0 0 / .15);padding:50px;max-width:800px;margin:0 auto}
        .inv-header{display:flex;justify-content:space-between;margin-bottom:30px;flex-wrap:wrap;gap:20px}
        .inv-header h1,.inv-header .inv-title{font-size:1.8em;color:#333;font-weight:700;line-height:1.2;margin-bottom:.5rem}
        .inv-header .inv-meta{text-align:right;color:#555;font-size:.9em}
        .inv-parties{display:flex;justify-content:space-between;margin-bottom:30px;gap:20px;flex-wrap:wrap}
        .inv-parties div{flex:1;min-width:220px}
        .inv-parties h4{font-size:.8em;text-transform:uppercase;color:#adb5bd;margin-bottom:6px;letter-spacing:.05em}
        .inv-parties p{color:#333;white-space:pre-line;line-height:1.5}
        table.preview-items{width:100%;border-collapse:collapse;margin-bottom:20px}
        table.preview-items th{background:#f8f9fa;text-align:left;padding:10px 12px;font-size:.8em;color:#868e96;text-transform:uppercase}
        table.preview-items td{padding:10px 12px;border-bottom:1px solid #f1f3f5;color:#333}
        table.preview-items td.num{text-align:right}
        .inv-totals{margin-left:auto;width:280px}
        .inv-totals div{display:flex;justify-content:space-between;padding:6px 0;color:#555}
        .inv-totals .grand{font-weight:700;font-size:1.2em;color:#333;border-top:2px solid #eee;padding-top:10px;margin-top:5px}
        .inv-notes{margin-top:30px;color:#868e96;font-size:.9em;white-space:pre-line}
        @media print {
            body * { visibility: hidden; }
            #invoicePreview, #invoicePreview * { visibility: visible; }
            #invoicePreview { position: absolute; left: 0; top: 0; box-shadow: none; }
        }
    </style>

    <?php $ui['tool_header']('invoice'); ?>

    <div class="container">

        <div class="inv-form">
            <h2 class="section-title" style="font-size:1.3em;">Invoice Details</h2>

            <div class="two-col">
                <div class="input-group">
                    <label for="invNumber">Invoice #</label>
                    <input type="text" id="invNumber" value="INV-1001">
                </div>
                <div class="input-group">
                    <label for="invDate">Date</label>
                    <input type="date" id="invDate">
                </div>
            </div>

            <div class="two-col">
                <div class="input-group">
                    <label for="fromDetails">From</label>
                    <textarea id="fromDetails" placeholder="Your business name&#10;Address&#10;Email / phone">CloudApp Institute
221B Baker Street, New Delhi
billing@cloudapp.example</textarea>
                </div>
                <div class="input-group">
                    <label for="toDetails">Bill To</label>
                    <textarea id="toDetails" placeholder="Client name&#10;Address&#10;Email / phone"></textarea>
                </div>
            </div>

            <h3 style="font-size:1em;color:#333;margin:15px 0 5px;">Line Items</h3>
            <table class="items-table" id="itemsTable">
                <thead>
                    <tr><th>Description</th><th class="qty">Qty</th><th class="price">Price</th><th></th></tr>
                </thead>
                <tbody id="itemsBody"></tbody>
            </table>
            <button type="button" class="secondary" onclick="addItemRow()">+ Add Line Item</button>

            <div class="two-col" style="margin-top:20px;">
                <div class="input-group">
                    <label for="taxPercent">Tax (%)</label>
                    <input type="number" id="taxPercent" value="0" min="0" step="0.1">
                </div>
                <div class="input-group">
                    <label for="invNotes">Notes</label>
                    <input type="text" id="invNotes" placeholder="e.g. Payment due within 15 days">
                </div>
            </div>

            <div class="btn-row">
                <button class="primary" onclick="renderInvoice()">🔄 Update Preview</button>
                <button class="secondary" onclick="window.print()">🖨️ Print / Save as PDF</button>
            </div>
        </div>

        <div id="invoicePreview">
            <div class="inv-header">
                <div class="inv-title">INVOICE</div>
                <div class="inv-meta">
                    <div><b>#</b> <span id="pvNumber"></span></div>
                    <div><b>Date:</b> <span id="pvDate"></span></div>
                </div>
            </div>

            <div class="inv-parties">
                <div>
                    <h4>From</h4>
                    <p id="pvFrom"></p>
                </div>
                <div>
                    <h4>Bill To</h4>
                    <p id="pvTo"></p>
                </div>
            </div>

            <table class="preview-items">
                <thead>
                    <tr><th>Description</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Amount</th></tr>
                </thead>
                <tbody id="pvItems"></tbody>
            </table>

            <div class="inv-totals">
                <div><span>Subtotal</span><span id="pvSubtotal">₹0.00</span></div>
                <div><span id="pvTaxLabel">Tax</span><span id="pvTax">₹0.00</span></div>
                <div class="grand"><span>Total</span><span id="pvTotal">₹0.00</span></div>
            </div>

            <div class="inv-notes" id="pvNotes"></div>
        </div>
    </div>

    <script>
        function addItemRow(desc, qty, price) {
            const tbody = document.getElementById('itemsBody');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><input type="text" class="item-desc" value="${desc || ''}" placeholder="Item / service"></td>
                <td class="qty"><input type="number" class="item-qty" value="${qty ?? 1}" min="0" step="1"></td>
                <td class="price"><input type="number" class="item-price" value="${price ?? 0}" min="0" step="0.01"></td>
                <td><button type="button" class="row-remove" onclick="this.closest('tr').remove()">✕</button></td>
            `;
            tbody.appendChild(row);
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function money(n) {
            return '₹' + (isFinite(n) ? n : 0).toFixed(2);
        }

        function renderInvoice() {
            document.getElementById('pvNumber').textContent = document.getElementById('invNumber').value;
            document.getElementById('pvDate').textContent = document.getElementById('invDate').value || '—';
            document.getElementById('pvFrom').textContent = document.getElementById('fromDetails').value;
            document.getElementById('pvTo').textContent = document.getElementById('toDetails').value;

            const rows = Array.from(document.querySelectorAll('#itemsBody tr'));
            let subtotal = 0;
            const itemsHtml = rows.map(function (row) {
                const desc = row.querySelector('.item-desc').value;
                const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
                const price = parseFloat(row.querySelector('.item-price').value) || 0;
                const amount = qty * price;
                subtotal += amount;
                return `<tr><td>${escapeHtml(desc)}</td><td class="num">${qty}</td><td class="num">${money(price)}</td><td class="num">${money(amount)}</td></tr>`;
            }).join('');

            document.getElementById('pvItems').innerHTML = itemsHtml || '<tr><td colspan="4" style="text-align:center;color:#999;">No line items</td></tr>';

            const taxPercent = parseFloat(document.getElementById('taxPercent').value) || 0;
            const taxAmount = subtotal * (taxPercent / 100);
            const total = subtotal + taxAmount;

            document.getElementById('pvSubtotal').textContent = money(subtotal);
            document.getElementById('pvTaxLabel').textContent = `Tax (${taxPercent}%)`;
            document.getElementById('pvTax').textContent = money(taxAmount);
            document.getElementById('pvTotal').textContent = money(total);
            document.getElementById('pvNotes').textContent = document.getElementById('invNotes').value;
        }

        // Seed with a couple of example rows and today's date
        document.getElementById('invDate').value = new Date().toISOString().slice(0, 10);
        addItemRow('Consulting services', 5, 100);
        addItemRow('Software license', 1, 250);
        renderInvoice();
    </script>
<?php $this->stop(); ?>

