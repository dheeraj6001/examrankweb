<?php defined('APP_ROOT') || exit; ?>
<?php $ui = $this->macros('includes/ui'); ?>

<?php $current_path = jget(jget(($request ?? null), 'url'), 'path'); ?>

<?php $tool_paths = jlist(jmap(($psofts_tools ?? null), 'url')); ?>

<nav class="navbar navbar-expand-lg navbar-light ps-nav sticky-top" aria-label="Main navigation">
  <div class="container">
    <a href="<?= BASE_PATH ?>/" class="ps-brand" aria-label="psofts home">
      <span class="ps-brand-badge">P</span>
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#psNav" aria-controls="psNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="psNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= e(((jin($current_path, $tool_paths) ?: ($current_path == '/products')) ? 'active' : '')) ?>" href="<?= BASE_PATH ?>/products" id="psToolsMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">Tools</a>
          <div class="dropdown-menu ps-mega" aria-labelledby="psToolsMenu">
            <div class="ps-mega-grid">
              <?php foreach (jlist(($psofts_tools ?? null)) as $t): ?>

              <a class="ps-mega-item" href="<?= e($this->url(jget($t, 'url'))) ?>">
                <?php $ui['tool_icon']($t); ?>

                <div><strong><?= e(jget($t, 'name')) ?><?php if (jget($t, 'free')): ?> <span class="ps-badge ps-badge-free ms-1">Free</span><?php endif; ?></strong><span><?= e(jget($t, 'tagline')) ?></span></div>
              </a>
              <?php endforeach; ?>

            </div>
            <div class="ps-mega-foot">
              <span class="text-muted">One login unlocks every tool.</span>
              <a href="<?= BASE_PATH ?>/products" class="ps-link-arrow">Browse all tools <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
          </div>
        </li>
        <li class="nav-item"><a href="<?= BASE_PATH ?>/pricing" class="nav-link <?= e((($current_path == '/pricing') ? 'active' : '')) ?>">Pricing</a></li>
        <?php if (Blog::enabled()): ?><li class="nav-item"><a href="<?= BASE_PATH ?>/blog" class="nav-link <?= e((str_starts_with((string) $current_path, '/blog') ? 'active' : '')) ?>">Blog</a></li><?php endif; ?>
        <li class="nav-item"><a href="<?= BASE_PATH ?>/about" class="nav-link <?= e((($current_path == '/about') ? 'active' : '')) ?>">About</a></li>
        <li class="nav-item"><a href="<?= BASE_PATH ?>/contact-us" class="nav-link <?= e((($current_path == '/contact-us') ? 'active' : '')) ?>">Contact</a></li>
      </ul>

      <div class="ps-nav-actions" id="navAuthLoggedOut">
        <a href="<?= BASE_PATH ?>/signup?mode=login" class="ps-nav-login">Log in</a>
        <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-primary ps-btn-sm">Sign up free</a>
      </div>

      <div class="dropdown d-none ps-account" id="navAccountMenu">
        <button class="ps-account-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="ps-avatar"><i class="fas fa-user" aria-hidden="true"></i></span>
          My account
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= BASE_PATH ?>/products"><i class="fas fa-layer-group me-2" aria-hidden="true"></i>My tools</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="#" id="navLogoutLink"><i class="fas fa-right-from-bracket me-2" aria-hidden="true"></i>Log out</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<script>
  (function () {
    // Tokens expire server-side after 10 hours. Drop an expired (or garbled)
    // one here, before the page's own scripts run, so the navbar, the tool
    // sign-in gate and /signup all treat the visitor as logged out.
    function tokenExpired(token) {
      try {
        var part = token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/');
        var payload = JSON.parse(atob(part + '==='.slice((part.length + 3) % 4)));
        return !payload.exp || payload.exp * 1000 <= Date.now();
      } catch (e) {
        return true;
      }
    }
    var token = localStorage.getItem('auth_token');
    if (token && tokenExpired(token)) {
      localStorage.removeItem('auth_token');
      token = null;
    }

    var loggedIn = !!token;
    document.getElementById('navAuthLoggedOut').classList.toggle('d-none', loggedIn);
    document.getElementById('navAccountMenu').classList.toggle('d-none', !loggedIn);

    var logoutLink = document.getElementById('navLogoutLink');
    if (logoutLink) {
      logoutLink.addEventListener('click', function (e) {
        e.preventDefault();
        localStorage.removeItem('auth_token');
        fetch('/auth/logout', { method: 'POST' }).finally(function () { window.location.href = '/'; });
      });
    }
  })();
</script>
