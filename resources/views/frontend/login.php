<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · Focusly</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <style>
    body.auth-page { font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif; }
    body.auth-page h1, body.auth-page h2, body.auth-page .auth-logo { font-family: 'Bricolage Grotesque', system-ui, sans-serif; letter-spacing: -.02em; }
  </style>
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');
  // Logged-in users must not see the login page
  if (localStorage.getItem('sf_token')) location.replace('dashboard');
  </script>
</head>
<body class="auth-page dash-page">
  <!-- Animated water background (dashboard-style) -->
  <div class="dash-water-bg" aria-hidden="true">
    <span class="dw-blob dw-blob-1"></span>
    <span class="dw-blob dw-blob-2"></span>
    <span class="dw-blob dw-blob-3"></span>
    <span class="dw-blob dw-blob-4"></span>
    <span class="dw-shine"></span>
  </div>

  <!-- Brand panel -->
  <div class="auth-brand-panel sf-fade-up">
    <a href="index" class="auth-logo" style="color:#fff"><span class="brand-mark" style="background:rgba(255,255,255,.18);box-shadow:none"><i class="bi bi-lightning-charge-fill"></i></span>Focusly</a>
    <div>
      <h1>Welcome back to your study space.</h1>
      <p class="mt-3 mb-0" style="opacity:.9;max-width:420px">Pick up where you left off. Your schedule, assignments, notes and progress are waiting for you.</p>
      <ul class="auth-feature-list">
        <li><i class="bi bi-calendar3"></i> Plan your study week with a calendar</li>
        <li><i class="bi bi-journal-check"></i> Track assignments and deadlines</li>
        <li><i class="bi bi-stopwatch"></i> Focus with the Pomodoro timer</li>
        <li><i class="bi bi-bar-chart-line"></i> See real study progress in charts</li>
      </ul>
    </div>
    <div class="fs-13" style="opacity:.8">Plan Better. Study Smarter. Achieve More.</div>
  </div>

  <!-- Form panel -->
  <div class="auth-form-panel">
    <div class="auth-form-box glass-panel sf-fade-up d2" style="padding:2rem 2rem 1.75rem;">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index" class="auth-logo d-lg-none"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>Focusly</a>
        <button class="btn btn-icon btn-soft-secondary ms-auto" type="button" data-theme-toggle title="Toggle light/dark mode" aria-label="Toggle theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>
      </div>
      <h2 class="fw-800 mb-1" style="font-size:1.7rem">Sign in</h2>
      <p class="text-muted mb-4">Enter your details to open your dashboard.</p>

      <div id="loginAlert" class="alert alert-warning d-none" role="alert"></div>

      <form id="loginForm" novalidate>
        <div class="form-alert alert alert-danger d-none" role="alert"></div>
        <div class="mb-3">
          <label class="form-label" for="loginEmail">Email address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
          </div>
        </div>
        <div class="mb-2">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label" for="loginPassword">Password</label>
            <a href="forgot-password" class="fs-13 fw-600">Forgot password?</a>
          </div>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button class="btn btn-soft-secondary" type="button" data-toggle-password="loginPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="btn btn-gradient w-100 btn-lg mt-3"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
      </form>

      <div class="sf-card mt-4 p-3">
        <div class="d-flex align-items-start gap-3">
          <span class="stat-icon bg-soft-primary" style="width:40px;height:40px;font-size:1.05rem;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;line-height:1;flex-shrink:0"><i class="bi bi-person-badge" style="transform:translate(1px,1px)"></i></span>
          <div class="flex-grow-1 min-w-0">
            <div class="fw-700 fs-14">Try the demo account</div>
            <div class="text-muted fs-12">demo@focusly.test · password123</div>
            <button type="button" class="btn btn-soft-primary btn-sm mt-2" id="useDemoBtn"><i class="bi bi-magic"></i> Fill demo login</button>
          </div>
        </div>
      </div>

      <p class="text-center text-muted mt-4 mb-0">New to Focusly? <a href="register" class="fw-700">Create an account</a></p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/api.js"></script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/auth-pages.js"></script>
</body>
</html>
