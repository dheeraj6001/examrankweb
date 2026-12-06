<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>Sign Up<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<div class="ps-auth">
  <div class="ps-auth-side">
    <h1>One account.<br><span class="ps-grad-text">Every tool.</span></h1>
    <p>Sign up free and use the psofts toolkit with a single login: ID cards, invoices, QR codes, notes and more.</p>
    <ul>
      <li><i class="fas fa-check" aria-hidden="true"></i>Free account, no credit card</li>
      <li><i class="fas fa-check" aria-hidden="true"></i>Everything runs in your browser</li>
      <li><i class="fas fa-check" aria-hidden="true"></i>One login works across every tool</li>
      <li><i class="fas fa-check" aria-hidden="true"></i>Upgrade to Pro only when you need it</li>
    </ul>
    <div class="ps-auth-tools" aria-hidden="true"><?php foreach (jlist(($psofts_tools ?? null)) as $t): ?><?php $ui['tool_icon']($t); ?><?php endforeach; ?></div>
  </div>

  <div class="ps-auth-main">
    <div class="ps-auth-box">
      <div class="ps-auth-tabs" role="tablist">
        <button type="button" class="ps-auth-tab active" id="signupTabBtn" role="tab" onclick="switchAuthTab('signup')">Create account</button>
        <button type="button" class="ps-auth-tab" id="loginTabBtn" role="tab" onclick="switchAuthTab('login')">Log in</button>
      </div>

      <div class="ps-auth-error" id="authError" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> <span id="authErrorText"></span></div>

      <form class="ps-auth-form active" id="signupForm" novalidate>
        <div class="ps-field">
          <label for="signupName">Organisation or full name</label>
          <div class="ps-field-wrap"><i class="fas fa-user" aria-hidden="true"></i><input type="text" id="signupName" placeholder="e.g. Sunrise Institute" autocomplete="organization" required></div>
        </div>
        <div class="ps-field">
          <label for="signupEmail">Email</label>
          <div class="ps-field-wrap"><i class="fas fa-envelope" aria-hidden="true"></i><input type="email" id="signupEmail" placeholder="you@example.com" autocomplete="email" required></div>
        </div>
        <div class="ps-field">
          <label for="signupPassword">Password</label>
          <div class="ps-field-wrap">
            <i class="fas fa-lock" aria-hidden="true"></i>
            <input type="password" id="signupPassword" placeholder="At least 6 characters" autocomplete="new-password" required minlength="6">
            <button type="button" class="ps-pw-toggle" onclick="togglePassword('signupPassword', this)" aria-label="Show password"><i class="fas fa-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="ps-btn ps-btn-primary ps-btn-lg w-100 mt-2" id="signupBtn">Create Account</button>
        <div class="ps-auth-divider"><span>or</span></div>
        <a href="<?= BASE_PATH ?>/auth/google/login" data-provider="google" class="ps-btn ps-btn-google ps-btn-lg w-100 js-social-login"><i class="fab fa-google" aria-hidden="true"></i> Sign up with Google</a>
        <a href="<?= BASE_PATH ?>/auth/facebook/login" data-provider="facebook" class="ps-btn ps-btn-facebook ps-btn-lg w-100 mt-2 js-social-login"><i class="fab fa-facebook" aria-hidden="true"></i> Sign up with Facebook</a>
      </form>

      <form class="ps-auth-form" id="loginForm" novalidate>
        <div class="ps-field">
          <label for="loginEmail">Email</label>
          <div class="ps-field-wrap"><i class="fas fa-envelope" aria-hidden="true"></i><input type="email" id="loginEmail" placeholder="you@example.com" autocomplete="email" required></div>
        </div>
        <div class="ps-field">
          <label for="loginPassword">Password</label>
          <div class="ps-field-wrap">
            <i class="fas fa-lock" aria-hidden="true"></i>
            <input type="password" id="loginPassword" placeholder="Your password" autocomplete="current-password" required>
            <button type="button" class="ps-pw-toggle" onclick="togglePassword('loginPassword', this)" aria-label="Show password"><i class="fas fa-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="ps-btn ps-btn-primary ps-btn-lg w-100 mt-2" id="loginBtn">Log In</button>
        <div class="ps-auth-divider"><span>or</span></div>
        <a href="<?= BASE_PATH ?>/auth/google/login" data-provider="google" class="ps-btn ps-btn-google ps-btn-lg w-100 js-social-login"><i class="fab fa-google" aria-hidden="true"></i> Continue with Google</a>
        <a href="<?= BASE_PATH ?>/auth/facebook/login" data-provider="facebook" class="ps-btn ps-btn-facebook ps-btn-lg w-100 mt-2 js-social-login"><i class="fab fa-facebook" aria-hidden="true"></i> Continue with Facebook</a>
      </form>

      <p class="ps-auth-note">By continuing you agree this account is used only to access the tools on this site. <a href="<?= BASE_PATH ?>/">Back to home</a></p>
    </div>
  </div>
</div>

<script>
    // Only same-site paths: "/qrcode" is fine, "https://evil.example" or
    // "//evil.example" would turn the login into an open redirect.
    function getNextUrl() {
        const next = new URLSearchParams(window.location.search).get('next') || '';
        return /^\/(?!\/)/.test(next) && !next.includes('\\') ? next : '/';
    }

    // Same loose check as the server: something@something.tld
    const EMAIL_RE = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;

    function switchAuthTab(tab) {
        const isSignup = tab === 'signup';
        document.getElementById('signupTabBtn').classList.toggle('active', isSignup);
        document.getElementById('loginTabBtn').classList.toggle('active', !isSignup);
        document.getElementById('signupForm').classList.toggle('active', isSignup);
        document.getElementById('loginForm').classList.toggle('active', !isSignup);
        document.getElementById('authError').style.display = 'none';
    }

    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        icon.classList.toggle('fa-eye', showing);
        icon.classList.toggle('fa-eye-slash', !showing);
    }

    function showAuthError(message) {
        const box = document.getElementById('authError');
        document.getElementById('authErrorText').textContent = message;
        box.style.display = 'flex';
    }

    document.getElementById('signupForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('signupName').value.trim();
        const email = document.getElementById('signupEmail').value.trim();
        const password = document.getElementById('signupPassword').value;
        const btn = document.getElementById('signupBtn');

        if (!name || !email || !password) { showAuthError('Please fill in your name, email and password.'); return; }
        if (!EMAIL_RE.test(email)) { showAuthError('Please enter a valid email address.'); return; }
        if (password.length < 6) { showAuthError('Password must be at least 6 characters.'); return; }
        document.getElementById('authError').style.display = 'none';

        btn.disabled = true;
        btn.textContent = 'Creating account...';

        fetch('/auth/admin-register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, password })
        })
            .then(async (res) => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.status) {
                    throw new Error(typeof data.detail === 'string' ? data.detail : 'Could not create account');
                }
                localStorage.setItem('auth_token', data.token);
                window.location.href = getNextUrl();
            })
            .catch((err) => showAuthError(err.message || 'Could not create account'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Create Account';
            });
    });

    document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;
        const btn = document.getElementById('loginBtn');

        if (!email || !password) { showAuthError('Please enter your email and password.'); return; }
        document.getElementById('authError').style.display = 'none';

        btn.disabled = true;
        btn.textContent = 'Signing in...';

        fetch('/auth/admin-login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        })
            .then(async (res) => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.status) {
                    throw new Error(typeof data.detail === 'string' ? data.detail : 'Invalid email or password');
                }
                localStorage.setItem('auth_token', data.token);
                window.location.href = getNextUrl();
            })
            .catch((err) => showAuthError(err.message || 'Invalid email or password'))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Log In';
            });
    });

    // Google / Facebook login keeps the ?next= destination; it comes back here
    // with ?social_error=... when it fails or is cancelled.
    document.querySelectorAll('.js-social-login').forEach(function (a) {
        a.href = '/auth/' + a.dataset.provider + '/login?next=' + encodeURIComponent(getNextUrl());
    });
    const socialError = new URLSearchParams(window.location.search).get('social_error');

    // /signup?mode=login opens the "Log in" tab.
    const wantsLogin = new URLSearchParams(window.location.search).get('mode') === 'login';
    if (wantsLogin) switchAuthTab('login');
    if (socialError) showAuthError(socialError);

    // Already signed in? Skip straight to the destination -- unless the visitor
    // asked to log in: a tool sends them here when their saved login stopped
    // working, and bouncing back would loop between the tool and this page.
    if (localStorage.getItem('auth_token') && !wantsLogin) {
        window.location.href = getNextUrl();
    }
</script>
<?php $this->stop(); ?>


<?php $this->start('lead_section'); ?><?php $this->stop(); ?>

<?php $this->start('topbar'); ?><?php $this->stop(); ?>

