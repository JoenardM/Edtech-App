<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title>Sign in – PUP LearnIQ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/public.css')); ?>">
</head>
<body>
<div class="container-fluid p-0">
  <div class="row g-0 min-vh-100">

    <!-- Brand panel (desktop) -->
    <aside class="col-lg-5 auth-aside d-none d-lg-flex flex-column justify-content-between p-5">
      <a class="brand" href="<?php echo e(route('landing')); ?>">PUP LearnIQ</a>
      <div>
        <div class="rule mb-4"></div>
        <h2 class="mb-3">Catch struggling topics early.</h2>
        <p class="mb-0">Your stream, grades, and AI suggestions are waiting in one place.</p>
      </div>
      <div class="small" style="color:rgba(255,255,255,.75)">PUP LearnIQ</div>
    </aside>

    <!-- Form panel -->
    <main class="col-12 col-lg-7 d-flex flex-column">
      <div class="d-lg-none bg-white border-bottom px-3 d-flex align-items-center" style="min-height:64px">
        <a class="navbar-brand me-0" href="<?php echo e(route('landing')); ?>" style="font-weight:800;font-size:1.25rem;color:var(--pup-maroon);text-decoration:none">PUP LearnIQ</a>
      </div>

      <div class="flex-grow-1 d-flex align-items-center justify-content-center px-3 px-sm-4 py-4 py-lg-5">
        <div class="auth-card">
          <div class="card">
            <div class="card-body p-4 p-sm-5">

              <ul class="nav nav-underline mb-4" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="signin-tab" data-bs-toggle="tab" data-bs-target="#signin" data-hash="#signin" data-title="Sign in" type="button" role="tab" aria-controls="signin" aria-selected="true">Sign in</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" data-hash="#signup" data-title="Create account" type="button" role="tab" aria-controls="signup" aria-selected="false">Create account</button>
                </li>
              </ul>

              <div class="tab-content">

                <!-- Sign in -->
                <div class="tab-pane fade show active" id="signin" role="tabpanel" aria-labelledby="signin-tab" tabindex="-1">
                  <h1 class="h3 mb-1">Welcome back</h1>
                  <p class="text-body-secondary mb-4">Sign in to see your classes.</p>

                  <form class="auth-form" id="signinForm" novalidate>
              
                    <div class="mb-3">
                      <label class="form-label" for="si-email">Email</label>
                      <input class="form-control form-control-pill" id="si-email" name="email" type="email" autocomplete="email" placeholder="name@pup.edu.ph" required>
                      <div class="invalid-feedback" id="si-email-err"></div>
                    </div>
                    <div class="mb-4">
                      <label class="form-label" for="si-password">Password</label>
                      <div class="password-wrap">
                        <input class="form-control form-control-pill" id="si-password" name="password" type="password" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" data-toggle-password="si-password" aria-controls="si-password" aria-pressed="false">Show</button>
                      </div>
                      <div class="invalid-feedback" id="si-password-err"></div>
                    </div>
                    <button class="btn btn-primary rounded-pill w-100" type="submit">Sign in</button>
                  </form>

                  <p class="text-center small text-body-secondary mt-4 mb-0">
                    New to PUP LearnIQ?
                    <button type="button" class="link-pup" data-switch-tab="signup-tab">Create an account</button>
                  </p>
                </div>

                <!-- Create account -->
                <div class="tab-pane fade" id="signup" role="tabpanel" aria-labelledby="signup-tab" tabindex="-1">
                  <h1 class="h3 mb-1">Create your account</h1>
                  <p class="text-body-secondary mb-4">Set up your account to start using PUP LearnIQ.</p>

                  <form class="auth-form" id="signupForm" novalidate>
                    <div class="mb-3">
                      <label class="form-label" for="su-name">Full name</label>
                      <input class="form-control form-control-pill" id="su-name" name="name" type="text" autocomplete="name" required>
                      <div class="invalid-feedback" id="su-name-err"></div>
                    </div>

                    

                    <div class="mb-3">
                      <label class="form-label" for="su-email">Email</label>
                      <input class="form-control form-control-pill" id="su-email" name="email" type="email" autocomplete="email" placeholder="name@pup.edu.ph" required>
                      <div class="invalid-feedback" id="su-email-err"></div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label" for="su-password">Password</label>
                      <div class="password-wrap">
                        <input class="form-control form-control-pill" id="su-password" name="password" type="password" autocomplete="new-password" aria-describedby="su-password-help" required>
                        <button class="password-toggle" type="button" data-toggle-password="su-password" aria-controls="su-password" aria-pressed="false">Show</button>
                      </div>
                      <div class="form-text" id="su-password-help">Use at least 8 characters.</div>
                      <div class="invalid-feedback" id="su-password-err"></div>
                    </div>

                    <div class="mb-4">
                      <label class="form-label" for="su-confirm">Confirm password</label>
                      <input class="form-control form-control-pill" id="su-confirm" name="confirm" type="password" autocomplete="new-password" required>
                      <div class="invalid-feedback" id="su-confirm-err"></div>
                    </div>

                    <button class="btn btn-primary rounded-pill w-100" type="submit">Create account</button>
                  </form>

                  <p class="text-center small text-body-secondary mt-4 mb-0">
                    Already have an account?
                    <button type="button" class="link-pup" data-switch-tab="signin-tab">Sign in</button>
                  </p>
                </div>

              </div>

              <div class="visually-hidden" role="status" aria-live="polite" id="authStatus"></div>
            </div>
          </div>

          <p class="text-center small mt-3 mb-0"><a class="link-pup" href="<?php echo e(route('landing')); ?>">Back to home</a></p>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {

  var statusEl = document.getElementById('authStatus');

  /* ---------- Tabs: open from #signup / #signin, keep hash in sync ---------- */
  function showTab(id) {
    bootstrap.Tab.getOrCreateInstance(document.getElementById(id)).show();
  }
  function tabFromHash() {
    showTab(location.hash === '#signup' ? 'signup-tab' : 'signin-tab');
  }
  document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tab) {
    tab.addEventListener('shown.bs.tab', function (e) {
      document.title = e.target.dataset.title + ' – PUP LearnIQ';
      history.replaceState(null, '', e.target.dataset.hash);
    });
  });
  document.querySelectorAll('[data-switch-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () { showTab(btn.dataset.switchTab); });
  });
  window.addEventListener('hashchange', tabFromHash);
  tabFromHash();

  /* ---------- Show / hide password ---------- */
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.togglePassword);
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Hide' : 'Show';
      btn.setAttribute('aria-pressed', String(show));
    });
  });

  /* ---------- Validation helpers ---------- */
  function setError(input, message) {
    var err = document.getElementById(input.id + '-err');
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true');
    err.textContent = message;
    err.classList.add('d-block');
    var described = (input.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
    if (described.indexOf(err.id) === -1) described.push(err.id);
    input.setAttribute('aria-describedby', described.join(' '));
  }
  function clearError(input) {
    var err = document.getElementById(input.id + '-err');
    input.classList.remove('is-invalid');
    input.removeAttribute('aria-invalid');
    if (err) { err.textContent = ''; err.classList.remove('d-block'); }
  }
  document.querySelectorAll('.auth-form input').forEach(function (input) {
    input.addEventListener('input', function () { clearError(input); });
  });

  function checkEmail(input) {
    var v = input.value.trim();
    if (!v) { setError(input, 'Enter your email address.'); return false; }
    if (!input.validity.valid) { setError(input, 'Enter an email like name@pup.edu.ph.'); return false; }
    return true;
  }

  var FIELD_PREFIX = { signinForm: 'si-', signupForm: 'su-' };
  var FIELD_IDS = { name: 'name', email: 'email', password: 'password', confirm: 'confirm' };
  function submitAuth(form, url, message) {
    var btn = form.querySelector('button[type="submit"]');
    var label = btn.textContent;
    btn.disabled = true; btn.textContent = message; statusEl.textContent = message;
    var fd = new FormData(form);
    fetch(url, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
      body: fd, credentials: 'same-origin'
    }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
      .then(function (res) {
        if (res.ok && res.data.redirect) { window.location.href = res.data.redirect; return; }
        btn.disabled = false; btn.textContent = label;
        var errs = (res.data && res.data.errors) || {};
        var first = null;
        Object.keys(errs).forEach(function (k) {
          var input = document.getElementById(FIELD_PREFIX[form.id] + (FIELD_IDS[k] || k));
          if (input) { setError(input, errs[k][0]); first = first || input; }
        });
        if (first) first.focus();
        else statusEl.textContent = (res.data && res.data.message) || 'Something went wrong. Please try again.';
      })
      .catch(function () { btn.disabled = false; btn.textContent = label; statusEl.textContent = 'Network error. Please try again.'; });
  }

  /* ---------- Sign in ---------- */
  document.getElementById('signinForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var email = document.getElementById('si-email');
    var pass = document.getElementById('si-password');
    var bad = [];

    if (!checkEmail(email)) bad.push(email);
    if (!pass.value) { setError(pass, 'Enter your password.'); bad.push(pass); }

    if (bad.length) { bad[0].focus(); return; }
    submitAuth(this, "<?php echo e(route('login.post')); ?>", 'Signing in…');
  });

  /* ---------- Create account ---------- */
  document.getElementById('signupForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var name = document.getElementById('su-name');
    var email = document.getElementById('su-email');
    var pass = document.getElementById('su-password');
    var confirm = document.getElementById('su-confirm');
    var bad = [];

    if (!name.value.trim()) { setError(name, 'Enter your full name.'); bad.push(name); }
    if (!checkEmail(email)) bad.push(email);
    if (pass.value.length < 8) {
      setError(pass, 'Password must be at least 8 characters.'); bad.push(pass);
    }
    if (!confirm.value) {
      setError(confirm, 'Re-enter your password to confirm it.'); bad.push(confirm);
    } else if (confirm.value !== pass.value) {
      setError(confirm, 'Passwords don\u2019t match. Check both fields and try again.'); bad.push(confirm);
    }

    if (bad.length) { bad[0].focus(); return; }
    submitAuth(this, "<?php echo e(route('register.post')); ?>", 'Creating account…');
  });
})();
</script>
</body>
</html>
<?php /**PATH /home/vol11_4/infinityfree.com/if0_43155051/pup-learniq.ct.ws/htdocs/learniq-app/resources/views/auth/login.blade.php ENDPATH**/ ?>