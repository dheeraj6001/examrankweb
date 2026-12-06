// psofts tool passes: check what this account may use and buy a pass with
// Razorpay Checkout. Used by module-gate.js on tool pages and by the pricing
// and home pages. Server side: app/controllers/admin/toolPassesController.py.
//
//   PsBilling.status("qrcode")  -> {allowed, offers, passes}   (rejects {auth: true} if logged out)
//   PsBilling.buy("pro", "year") -> status after paying, or null if the buyer closed checkout
(function () {
    var API = "/api/admin/tool-passes";

    function headers() {
        var token = localStorage.getItem("auth_token");
        var h = { "Content-Type": "application/json" };
        if (token) h.Authorization = "Bearer " + token;
        return h;
    }

    function call(method, url, body) {
        return fetch(url, { method: method, headers: headers(), body: body ? JSON.stringify(body) : undefined })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (data) {
                    if (res.status === 401 || res.status === 403) {
                        // The saved login is expired or not valid here: forget it,
                        // or /signup would see it and bounce straight back.
                        localStorage.removeItem("auth_token");
                        var authErr = new Error("Please log in again.");
                        authErr.auth = true;
                        throw authErr;
                    }
                    if (!res.ok || !data.status) {
                        throw new Error(typeof data.detail === "string" ? data.detail : "Something went wrong. Please try again.");
                    }
                    return data;
                });
            });
    }

    var checkoutScript = null;
    function loadCheckout() {
        if (window.Razorpay) return Promise.resolve();
        if (!checkoutScript) {
            checkoutScript = new Promise(function (resolve, reject) {
                var s = document.createElement("script");
                s.src = "https://checkout.razorpay.com/v1/checkout.js";
                s.onload = resolve;
                s.onerror = function () {
                    checkoutScript = null;
                    reject(new Error("Couldn't load the payment window. Check your connection and try again."));
                };
                document.head.appendChild(s);
            });
        }
        return checkoutScript;
    }

    function status(tool) {
        return call("GET", API + (tool ? "?tool=" + encodeURIComponent(tool) : ""));
    }

    function buy(product, period) {
        return Promise.all([loadCheckout(), call("POST", API + "/order", { product: product, period: period })])
            .then(function (results) {
                var order = results[1].order;
                return new Promise(function (resolve, reject) {
                    var rzp = new window.Razorpay({
                        key: order.key_id,
                        order_id: order.order_id,
                        amount: order.amount,
                        currency: order.currency,
                        name: order.name,
                        description: order.description,
                        prefill: order.prefill,
                        theme: { color: "#5b50e6" },
                        modal: { ondismiss: function () { resolve(null); } },
                        handler: function (response) {
                            call("POST", API + "/verify", {
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            }).then(resolve, function (err) {
                                err.message += " If you were charged, contact us with payment ID " + response.razorpay_payment_id + ".";
                                reject(err);
                            });
                        }
                    });
                    rzp.on("payment.failed", function (resp) {
                        // Razorpay keeps its window open so the buyer can try
                        // another method; just note why this attempt failed.
                        console.warn("Payment failed:", resp && resp.error && resp.error.description);
                    });
                    rzp.open();
                });
            });
    }

    function formatDate(iso) {
        try {
            return new Date(iso).toLocaleDateString(undefined, { day: "numeric", month: "short", year: "numeric" });
        } catch (e) {
            return iso;
        }
    }

    window.PsBilling = { status: status, buy: buy, formatDate: formatDate };

    // Buy buttons on the pricing and home pages:
    //   <a href="/signup?next=/pricing" data-buy="pro" data-period="month">…</a>
    // Logged out, the link (sign up) is followed as usual. Logged in, it opens
    // checkout, and a running Pro pass is shown on the button.
    function wireButtons() {
        var buttons = document.querySelectorAll("[data-buy]");
        if (!buttons.length || !localStorage.getItem("auth_token")) return;

        function note(btn, text) {
            var el = btn.parentNode.querySelector(".ps-buy-note");
            if (!el) {
                el = document.createElement("p");
                el.className = "ps-buy-note";
                el.setAttribute("role", "status");
                btn.insertAdjacentElement("afterend", el);
            }
            el.textContent = text;
        }

        function showPasses(passes) {
            buttons.forEach(function (btn) {
                var until = passes[btn.getAttribute("data-buy")];
                if (until) note(btn, "Active until " + formatDate(until) + ". Buying again adds the time on top.");
            });
        }

        status().then(function (res) { showPasses(res.passes); }, function () {});

        buttons.forEach(function (btn) {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                if (btn.getAttribute("aria-busy") === "true") return;
                btn.setAttribute("aria-busy", "true");
                buy(btn.getAttribute("data-buy"), btn.getAttribute("data-period") || "month").then(function (res) {
                    btn.removeAttribute("aria-busy");
                    if (res) showPasses(res.passes);
                }, function (err) {
                    btn.removeAttribute("aria-busy");
                    if (err.auth) { window.location.href = "/signup?mode=login&next=" + encodeURIComponent(location.pathname); return; }
                    note(btn, err.message);
                });
            });
        });
    }

    if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", wireButtons);
    else wireButtons();
})();
