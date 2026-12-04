<?php defined('APP_ROOT') || exit; ?>
 <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="sr-only">Loading...</span>
    </div>
</div>

<script>
  // Fail-safe: main.js normally hides the spinner, but if any script fails to
  // load (network, blocked mixed content, CDN down) the overlay would cover the
  // page forever. "load" fires even when resources fail; 4s is the upper bound.
  (function () {
    function hide() { var s = document.getElementById("spinner"); if (s) s.classList.remove("show"); }
    window.addEventListener("load", hide);
    setTimeout(hide, 4000);
  })();
</script>