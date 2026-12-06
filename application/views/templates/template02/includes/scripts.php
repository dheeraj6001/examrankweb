<?php defined('APP_ROOT') || exit; ?>

<?php if (($legacy_assets ?? null)): ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if (($legacy_assets ?? null)): ?>

<script src="<?= e($this->asset('shared/lib/wow/wow.min.js')) ?>"></script>
<script src="<?= e($this->asset('shared/lib/easing/easing.min.js')) ?>"></script>
<script src="<?= e($this->asset('shared/lib/waypoints/waypoints.min.js')) ?>"></script>
<script src="<?= e($this->asset('shared/lib/owlcarousel/owl.carousel.min.js')) ?>"></script>
<script src="<?= e($this->asset('shared/js/main.js')) ?>"></script>
<?php else: ?>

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
<?php endif; ?>

<script src="<?= e($this->asset('shared/js/lead-capture.js', true)) ?>" defer></script>
