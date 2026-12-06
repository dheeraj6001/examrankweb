<?php defined('APP_ROOT') || exit; ?>
 <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

<script>
  // Hides the loader overlay. Done here, not in a library script, so a script
  // that fails to load (network, blocked mixed content, CDN down) can never
  // leave the overlay covering the page.
  (function () {
    function hide() { var s = document.getElementById("spinner"); if (s) s.classList.remove("show"); }
    // Hide as soon as the HTML is ready: waiting for every image ("load")
    // kept the page blank for longer than needed.
    document.addEventListener("DOMContentLoaded", hide);
    window.addEventListener("load", hide);
    setTimeout(hide, 2500);
  })();
</script>
