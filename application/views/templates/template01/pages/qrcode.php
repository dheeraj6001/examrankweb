<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>About Us<?php $this->stop(); ?>

<?php $this->start('content'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
       *{margin:0;padding:0;box-sizing:border-box}.section-title{color:#333;margin-bottom:20px;font-size:1.8em;display:flex;align-items:center;gap:10px}.input-group{margin-bottom:25px}label{display:block;margin-bottom:8px;color:#555;font-weight:500;font-size:.9em}input,select{width:100%;padding:12px 15px;border:2px solid #e0e0e0;border-radius:10px;font-size:16px;transition:all 0.3s ease;background:#fff}input:focus,select:focus{outline:none;border-color:#667eea;box-shadow:0 0 0 3px rgb(102 126 234 / .1)}.color-inputs{display:grid;grid-template-columns:1fr 1fr;gap:15px}.color-picker{display:flex;align-items:center;gap:10px}input[type="color"]{width:50px;height:40px;border:none;border-radius:8px;cursor:pointer}button{width:100%;padding:14px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:500;cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;margin-top:10px}button:hover{transform:translateY(-2px);box-shadow:0 5px 20px rgb(102 126 234 / .4)}button:active{transform:translateY(0)}#qrcode{display:flex;justify-content:center;align-items:center;margin:30px 0;min-height:256px;background:#f8f9fa;border-radius:15px;padding:20px}#qrcode canvas,#qrcode img{border-radius:10px;box-shadow:0 5px 15px rgb(0 0 0 / .1)}.download-btn{background:linear-gradient(135deg,#42e695 0%,#3bb2b8 100%);display:none}.download-btn:hover{box-shadow:0 5px 20px rgb(66 230 149 / .4)}.empty-state{text-align:center;color:#999;font-size:.9em}.description{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);animation:slideIn 0.6s ease-out}.description p{color:#555;line-height:1.8;margin-bottom:20px}.features{list-style:none;margin-top:20px}.features li{padding:12px 0;color:#555;display:flex;align-items:center;gap:10px}.features li:before{content:"✓";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0}.faq-section{background:rgb(255 255 255 / .95);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgb(0 0 0 / .3);animation:slideIn 0.7s ease-out}.faq-item{margin-bottom:20px;border-bottom:1px solid #e0e0e0;padding-bottom:20px}.faq-item:last-child{border-bottom:none;margin-bottom:0;padding-bottom:0}.faq-question{color:#333;font-weight:500;margin-bottom:10px;font-size:1.1em;display:flex;align-items:center;gap:10px}.faq-question:before{content:"Q:";background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:4px 10px;border-radius:5px;font-size:.9em;flex-shrink:0}.faq-answer{color:#666;line-height:1.7;padding-left:38px}.footer{text-align:center;color:#fff;margin-top:40px;opacity:.9}
    </style>
    <div class="container">
        <div class="header">
            <h1>🎯 QR Code Generator</h1>
            <p>Create custom QR codes instantly - Fast, Free & Easy</p>
        </div>

        <div class="content-wrapper row">

            <div class="col-sm-6">
                <h2 class="section-title">Generate QR Code</h2>

                <div class="input-group">
                    <label for="text">Text or URL</label>
                    <input type="text" id="text" placeholder="Enter text or URL to encode">
                </div>

                <div class="input-group">
                    <label for="size">QR Code Size</label>
                    <select id="size">
                        <option value="128">Small (128x128)</option>
                        <option value="256" selected>Medium (256x256)</option>
                        <option value="512">Large (512x512)</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Colors</label>
                    <div class="color-inputs">
                        <div>
                            <label for="colorDark" style="font-size: 0.85em;">Foreground</label>
                            <div class="color-picker">
                                <input type="color" id="colorDark" value="#000000">
                                <span id="darkValue">#000000</span>
                            </div>
                        </div>
                        <div>
                            <label for="colorLight" style="font-size: 0.85em;">Background</label>
                            <div class="color-picker">
                                <input type="color" id="colorLight" value="#ffffff">
                                <span id="lightValue">#ffffff</span>
                            </div>
                        </div>
                    </div>
                </div>

                <button onclick="generateQR()">Generate QR Code</button>

                <div id="qrcode">
                    <div class="empty-state">Your QR code will appear here</div>
                </div>

                <button class="download-btn" id="downloadBtn" onclick="downloadQR()">Download QR Code</button>
            </div>

            <div class="description col-sm-6">
                <h2 class="section-title">📖 About QR Codes</h2>
                <p>A QR code (Quick Response code) is a two-dimensional barcode that can store various types of information including URLs, text, contact information, and more. Originally developed in Japan for tracking automotive parts, QR codes have become ubiquitous in marketing, payments, and information sharing.</p>
                
                <p>Our free QR code generator allows you to create custom QR codes in seconds. Whether you need a QR code for your website, business card, menu, or any other purpose, our tool makes it simple and quick.</p>

                <h3 style="color: #333; margin: 25px 0 15px 0; font-size: 1.3em;">✨ Features</h3>
                <ul class="features">
                    <li>Instant QR code generation</li>
                    <li>Customizable colors and sizes</li>
                    <li>High-quality PNG download</li>
                    <li>No registration required</li>
                    <li>100% free to use</li>
                    <li>Works on all devices</li>
                </ul>
            </div>
        </div>

        <div class="faq-section">
            <h2 class="section-title">❓ Frequently Asked Questions</h2>
            
            <div class="faq-item">
                <div class="faq-question">What can I encode in a QR code?</div>
                <div class="faq-answer">You can encode URLs, text, phone numbers, email addresses, WiFi credentials, contact information, and more. Simply enter the information in the text field and generate your code.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Are the QR codes permanent?</div>
                <div class="faq-answer">Yes, the QR codes generated are static and permanent. Once created, they will always contain the same information and will work indefinitely without requiring any server or subscription.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Can I customize the colors?</div>
                <div class="faq-answer">Absolutely! You can customize both the foreground (dark) and background (light) colors of your QR code. However, ensure there's enough contrast between the colors for reliable scanning.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">What size should I choose?</div>
                <div class="faq-answer">Choose based on your use case: Small (128x128) for digital use with limited space, Medium (256x256) for general purposes, and Large (512x512) for printing or high-quality displays.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">How do I scan a QR code?</div>
                <div class="faq-answer">Most modern smartphones can scan QR codes directly using the camera app. Simply point your camera at the QR code and tap the notification that appears. Alternatively, use a dedicated QR code scanner app.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Is my data stored anywhere?</div>
                <div class="faq-answer">No, all QR code generation happens in your browser. Your data is never sent to any server, ensuring complete privacy and security.</div>
            </div>
        </div>

        <div class="footer">
            <p>Made with ❤️ | Free QR Code Generator | © 2024</p>
        </div>
    </div>

    <script>
        let qrcode = null;

        document.getElementById('colorDark').addEventListener('input', (e) => {
            document.getElementById('darkValue').textContent = e.target.value;
        });

        document.getElementById('colorLight').addEventListener('input', (e) => {
            document.getElementById('lightValue').textContent = e.target.value;
        });

        function generateQR() {
            const text = document.getElementById('text').value;
            const size = parseInt(document.getElementById('size').value);
            const colorDark = document.getElementById('colorDark').value;
            const colorLight = document.getElementById('colorLight').value;

            if (!text.trim()) {
                alert('Please enter text or URL');
                return;
            }

            const qrcodeDiv = document.getElementById('qrcode');
            qrcodeDiv.innerHTML = '';

            qrcode = new QRCode(qrcodeDiv, {
                text: text,
                width: size,
                height: size,
                colorDark: colorDark,
                colorLight: colorLight,
                correctLevel: QRCode.CorrectLevel.H
            });

            document.getElementById('downloadBtn').style.display = 'block';
        }

        function downloadQR() {
            const canvas = document.querySelector('#qrcode canvas');
            const img = document.querySelector('#qrcode img');
            
            let dataURL;
            if (canvas) {
                dataURL = canvas.toDataURL('image/png');
            } else if (img) {
                dataURL = img.src;
            } else {
                alert('Please generate a QR code first');
                return;
            }

            const link = document.createElement('a');
            link.download = 'qrcode.png';
            link.href = dataURL;
            link.click();
        }

        document.getElementById('text').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                generateQR();
            }
        });
    </script>
<?php $this->stop(); ?>