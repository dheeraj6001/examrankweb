// Tool pages are for signed-in users. Visitors without a login see the tool
// page behind a "create your free account" card instead of being redirected
// straight to /signup, so they can see what the tool does first (and search
// engines can index the page instead of following a redirect).
//
// Paid tools also need a pass: a signed-in account without one sees an
// "Unlock" card offering a pass for this tool or Pro (js/billing.js). The
// tool header (ui.tool_header) says which tool this is and whether it's free.
//
// On-demand mode: a page that is useful to browse before signing in (eg. the
// eBooks library) loads this script with data-gate="on-demand". Nothing is
// shown on load; the page calls PsGate.require() before the gated action and
// only goes ahead when it resolves true. In this mode the cards can be closed.
//   <script src=".../module-gate.js" data-gate="on-demand" data-gate-action="read this book"></script>
//   PsGate.require().then(function (ok) { if (ok) openTheBook(); });
(function () {
    var script = document.currentScript;
    var onDemand = !!script && script.getAttribute("data-gate") === "on-demand";
    var actionText = (script && script.getAttribute("data-gate-action")) || "";
    var here = script && script.src;
    var billingSrc = here ? here.replace(/module-gate\.js(\?.*)?$/, "billing.js") : "/static/themes/psofts/js/billing.js";

    var next = encodeURIComponent(window.location.pathname);
    var signupUrl = "/signup?next=" + next;

    function toolInfo() {
        var el = document.querySelector("[data-tool-slug]");
        return el ? { slug: el.getAttribute("data-tool-slug"), free: el.getAttribute("data-tool-free") === "true" } : null;
    }

    function toolName() {
        var h1 = document.querySelector("main h1, h1");
        var text = h1 ? h1.textContent : document.title.split("|")[0];
        // drop a leading emoji / symbol, keep the name
        return text.replace(/^[^A-Za-z0-9]+/, "").trim() || "this tool";
    }

    function open(html, title) {
        var gate = document.createElement("div");
        gate.className = "ps-gate";
        gate.setAttribute("role", "dialog");
        gate.setAttribute("aria-modal", "true");
        gate.setAttribute("aria-labelledby", "psGateTitle");
        gate.innerHTML = '<div class="ps-gate-card">' + html + '</div>';
        gate.querySelector("h2").textContent = title;
        if (onDemand) {
            // The page stays usable behind the card, so let visitors dismiss it.
            var x = document.createElement("button");
            x.type = "button";
            x.className = "ps-gate-close";
            x.setAttribute("aria-label", "Close");
            x.innerHTML = '<i class="fas fa-xmark" aria-hidden="true"></i>';
            x.addEventListener("click", function () { close(gate); });
            gate.querySelector(".ps-gate-card").appendChild(x);
            gate.addEventListener("click", function (e) { if (e.target === gate) close(gate); });
            gate._onKey = function (e) { if (e.key === "Escape") close(gate); };
            document.addEventListener("keydown", gate._onKey);
            gate._opener = document.activeElement;
        }
        document.body.appendChild(gate);
        document.body.classList.add("ps-gated");
        return gate;
    }

    function close(gate) {
        if (gate._onKey) document.removeEventListener("keydown", gate._onKey);
        gate.remove();
        document.body.classList.remove("ps-gated");
        if (gate._opener && gate._opener.focus) gate._opener.focus();
    }

    function showSignup(loginAgain) {
        var gate = open(
            '<div class="ps-gate-icon"><i class="fas fa-lock-open" aria-hidden="true"></i></div>' +
            '<h2 id="psGateTitle"></h2>' +
            '<p></p>' +
            '<ul>' +
            '  <li><i class="fas fa-check" aria-hidden="true"></i>Free account, no credit card</li>' +
            '  <li><i class="fas fa-check" aria-hidden="true"></i>One login for every psofts tool</li>' +
            '  <li><i class="fas fa-check" aria-hidden="true"></i>Your work stays in your browser</li>' +
            '</ul>' +
            '<a class="ps-gate-primary" href="' + signupUrl + (loginAgain ? "&mode=login" : "") + '"></a>' +
            '<a class="ps-gate-secondary" href="' + signupUrl + '&mode=login">I already have an account – log in</a>',
            (loginAgain ? "Log in to " : "Sign in to ") + (actionText || "use " + toolName()));
        gate.querySelector("p").textContent = loginAgain
            ? "Your session has ended. Log in again to keep using it."
            : "Create your free psofts account (or log in) to start using it. It takes less than a minute.";
        gate.querySelector(".ps-gate-primary").textContent = loginAgain ? "Log in" : "Sign up free";
        if (loginAgain) gate.querySelector(".ps-gate-secondary").remove();
        gate.querySelector(".ps-gate-primary").focus();
    }

    function toast(text) {
        var t = document.createElement("div");
        t.className = "ps-toast";
        t.setAttribute("role", "status");
        t.textContent = text;
        document.body.appendChild(t);
        setTimeout(function () { t.remove(); }, 6000);
    }

    function showPaywall(tool, offers) {
        var gate = open(
            '<div class="ps-gate-icon"><i class="fas fa-crown" aria-hidden="true"></i></div>' +
            '<h2 id="psGateTitle"></h2>' +
            '<p>Buy a pass for this tool, or Pro for every paid tool. Passes are prepaid and don\'t renew automatically.</p>' +
            '<div class="ps-offers"></div>' +
            '<div class="ps-gate-msg" role="alert" hidden></div>' +
            '<a class="ps-gate-secondary" href="/pricing">Compare plans</a>',
            "Unlock " + toolName());

        var list = gate.querySelector(".ps-offers"), msg = gate.querySelector(".ps-gate-msg");
        var groups = {};
        offers.forEach(function (o) {
            if (!groups[o.product]) {
                var g = document.createElement("div");
                g.className = "ps-offer-group";
                g.innerHTML = '<div class="ps-offer-name"></div><div class="ps-offer-row"></div>';
                g.querySelector(".ps-offer-name").textContent = o.product === "pro" ? o.name + " – every paid tool" : o.name;
                list.appendChild(g);
                groups[o.product] = g.querySelector(".ps-offer-row");
            }
            var b = document.createElement("button");
            b.type = "button";
            b.className = "ps-offer" + (o.product === "pro" ? " is-pro" : "");
            b.innerHTML = '<span class="amt"></span><span class="len"></span>';
            b.querySelector(".amt").textContent = o.amount_text;
            b.querySelector(".len").textContent = o.label + (o.period === "year" ? " · 2 months free" : "");
            b.addEventListener("click", function () { buy(o, b); });
            groups[o.product].appendChild(b);
        });

        function setBusy(busy) {
            gate.querySelectorAll(".ps-offer").forEach(function (x) { x.disabled = busy; });
        }

        function buy(o, btn) {
            msg.hidden = true;
            setBusy(true);
            btn.classList.add("is-busy");
            window.PsBilling.buy(o.product, o.period).then(function (res) {
                setBusy(false);
                btn.classList.remove("is-busy");
                if (!res) return; // closed the payment window
                var until = res.passes[tool.slug] || res.passes.pro;
                if (until) {
                    close(gate);
                    toast("Unlocked until " + window.PsBilling.formatDate(until) + ". Thank you!");
                }
            }, function (err) {
                setBusy(false);
                btn.classList.remove("is-busy");
                if (err.auth) { close(gate); showSignup(true); return; }
                msg.textContent = err.message;
                msg.hidden = false;
            });
        }
        var first = gate.querySelector(".ps-offer");
        if (first) first.focus();
    }

    function showRetry(tool) {
        var gate = open(
            '<div class="ps-gate-icon"><i class="fas fa-plug-circle-exclamation" aria-hidden="true"></i></div>' +
            '<h2 id="psGateTitle"></h2>' +
            '<p>We couldn\'t check your access to this tool. Check your connection and try again.</p>' +
            '<button type="button" class="ps-gate-primary w-100 border-0">Try again</button>',
            "Something went wrong");
        gate.querySelector("button").addEventListener("click", function () { close(gate); checkPass(tool); });
        gate.querySelector("button").focus();
    }

    function loadBilling() {
        if (window.PsBilling) return Promise.resolve();
        return new Promise(function (resolve, reject) {
            var s = document.createElement("script");
            s.src = billingSrc;
            s.onload = resolve;
            s.onerror = reject;
            document.head.appendChild(s);
        });
    }

    // Resolves true when this account may use the tool; otherwise shows the
    // right card (sign in, unlock or retry) and resolves false.
    function checkPass(tool) {
        return loadBilling()
            .then(function () { return window.PsBilling.status(tool.slug); })
            .then(function (res) {
                if (res.allowed) return true;
                showPaywall(tool, res.offers || []);
                return false;
            }, function (err) {
                if (err && err.auth) showSignup(true); else showRetry(tool);
                return false;
            });
    }

    function require() {
        if (document.querySelector(".ps-gate")) return Promise.resolve(false); // a card is already open
        if (!localStorage.getItem("auth_token")) { showSignup(false); return Promise.resolve(false); }
        var tool = toolInfo();
        return tool && !tool.free ? checkPass(tool) : Promise.resolve(true);
    }

    window.PsGate = { require: require };

    function start() { require(); }

    if (!onDemand) {
        if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", start);
        else start();
    }
})();
