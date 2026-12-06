<?php defined('APP_ROOT') || exit; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Back-to-top button: shown once the page is scrolled down.
  (function () {
    var btn = document.querySelector(".back-to-top");
    if (!btn) return;
    function sync() { btn.style.display = window.scrollY > 300 ? "" : "none"; }
    window.addEventListener("scroll", sync, { passive: true });
    sync();
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  })();
</script>

<script src="<?= e($this->asset('shared/js/lead-capture.js', true)) ?>" defer></script>
