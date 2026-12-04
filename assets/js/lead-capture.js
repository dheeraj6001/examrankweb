// Lead forms for the marketing themes (themes/<theme>/partials/lead.html):
// the inline form above the footer and the same form in the #demoModal pop-up.
// - Every button-style link to the contact page, and anything with
//   data-demo-popup, opens the pop-up instead (text links still navigate).
// - Forms post to /auth/demo-request with the page they were sent from and any
//   utm_* tags from the landing URL. The form's data-kind ("demo"/"enquiry")
//   decides how the lead is labelled in admin.
(function () {
  "use strict";

  const UTM_KEY = "er_utm";
  // Keep the campaign tags from the landing page for the rest of the visit.
  function utm() {
    const fromUrl = {};
    new URLSearchParams(location.search).forEach((v, k) => { if (k.startsWith("utm_")) fromUrl[k] = v.slice(0, 100); });
    try {
      if (Object.keys(fromUrl).length) sessionStorage.setItem(UTM_KEY, JSON.stringify(fromUrl));
      return JSON.parse(sessionStorage.getItem(UTM_KEY) || "null") || fromUrl;
    } catch (e) {
      return fromUrl;
    }
  }

  let modal = null;
  function openPopup() {
    const el = document.getElementById("demoModal");
    if (!el || !window.bootstrap || !bootstrap.Modal) return false;
    // getOrCreateInstance only exists from Bootstrap 5.0.1 on.
    modal = modal || (bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(el) : new bootstrap.Modal(el));
    modal.show();
    return true;
  }

  document.addEventListener("click", function (e) {
    const a = e.target.closest("[data-demo-popup], a.btn[href='/contact'], a.btn[href='/contact-us'], a.btn[href^='/contact#'], a.btn[href^='/contact?']");
    if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
    if (a.closest("#demoModal")) return;
    if (openPopup()) e.preventDefault();
  });

  document.getElementById("demoModal")?.addEventListener("shown.bs.modal", function () {
    const first = this.querySelector(".lead-form:not(.is-done) input[name='name']");
    if (first) first.focus();
  });

  function setBusy(form, busy) {
    const btn = form.querySelector(".lead-submit");
    btn.disabled = busy;
    btn.querySelector(".spinner-border").classList.toggle("d-none", !busy);
    const label = btn.querySelector(".lead-submit-label");
    if (!label.dataset.text) label.dataset.text = label.textContent;
    label.textContent = busy ? "Sending…" : label.dataset.text;
  }

  function showError(form, msg) {
    const box = form.querySelector(".lead-error");
    box.textContent = msg || "";
    box.hidden = !msg;
  }

  document.querySelectorAll(".lead-form").forEach(function (form) {
    const phone = form.querySelector("input[name='phone']");
    phone.addEventListener("input", function () {
      const digits = phone.value.replace(/\D/g, "").replace(/^(91|0)(?=\d{10}$)/, "");
      phone.setCustomValidity(/^[6-9]\d{9}$/.test(digits) ? "" : "Enter a valid 10-digit mobile number");
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      showError(form, "");
      phone.dispatchEvent(new Event("input"));
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        form.reportValidity();
        return;
      }
      const data = Object.fromEntries(new FormData(form).entries());
      const payload = {
        name: (data.name || "").trim(),
        phone: (data.phone || "").trim(),
        institute: (data.institute || "").trim(),
        exam_type: data.exam_type || "other",
        website: data.website || "",
        page: location.pathname,
        page_name: form.dataset.pageName || document.title,
        kind: form.dataset.kind || "demo",
        utm: utm(),
      };
      setBusy(form, true);
      fetch((window.ER_API || "") + "/auth/demo-request", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      })
        .then(function (res) {
          return res.json().catch(function () { return {}; }).then(function (body) {
            if (!res.ok) {
              const detail = Array.isArray(body.detail) ? "Please check the details and try again." : body.detail;
              throw new Error(detail || "Could not send your request. Please try again.");
            }
          });
        })
        .then(function () {
          form.querySelector(".lead-success-name").textContent = payload.name ? ", " + payload.name.split(" ")[0] : "";
          form.classList.add("is-done");
          form.querySelector(".lead-success").hidden = false;
          form.reset();
          form.classList.remove("was-validated");
          if (typeof window.gtag === "function") window.gtag("event", "generate_lead", { form: "demo", page: payload.page });
        })
        .catch(function (err) {
          showError(form, err.message || "Could not send your request. Please try again, or message us on WhatsApp.");
        })
        .finally(function () { setBusy(form, false); });
    });
  });
})();
