<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create Account · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <style>
    body.auth-page { font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif; }
    body.auth-page h1, body.auth-page h2, body.auth-page .auth-logo { font-family: 'Bricolage Grotesque', system-ui, sans-serif; letter-spacing: -.02em; }
  </style>
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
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

  <div class="auth-brand-panel sf-fade-up">
      <a href="index" class="auth-logo" style="color:#fff"><span class="brand-mark" style="background:rgba(255,255,255,.18);box-shadow:none"><i class="bi bi-lightning-charge-fill"></i></span>StudyFlow</a>
      <div>
        <h1>Start your best study year today.</h1>
        <p class="mt-3 mb-0" style="opacity:.9;max-width:420px">Create a free student account and bring your schedule, deadlines, notes and focus time into one calm workspace.</p>
        <ul class="auth-feature-list">
          <li><i class="bi bi-check2-circle"></i> Personal dashboard with real statistics</li>
          <li><i class="bi bi-calendar-week"></i> Study planner with conflict detection</li>
          <li><i class="bi bi-bell"></i> Assignment and exam reminders</li>
          <li><i class="bi bi-shield-check"></i> Private workspace for your data</li>
        </ul>
      </div>
      <div class="fs-13" style="opacity:.8">Plan Better. Study Smarter. Achieve More.</div>
    </div>

    <div class="auth-form-panel">
      <div class="auth-form-box glass-panel sf-fade-up d2" style="padding:2rem 2rem 1.75rem;">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <a href="index" class="auth-logo d-lg-none"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>StudyFlow</a>
          <button class="btn btn-icon btn-soft-secondary ms-auto" type="button" data-theme-toggle title="Toggle light/dark mode" aria-label="Toggle theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>
        </div>
        <h2 class="fw-800 mb-1" style="font-size:1.7rem">Create your account</h2>
        <p class="text-muted mb-4">Free for students. Takes less than a minute.</p>

        <form id="registerForm" novalidate>
          <div class="form-alert alert alert-danger d-none" role="alert"></div>
          <div class="mb-3">
            <label class="form-label" for="regName">Full name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" id="regName" name="name" placeholder="Alex Morgan" autocomplete="name" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="regEmail">Email address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control" id="regEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="regPassword">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control" id="regPassword" name="password" placeholder="At least 8 characters" autocomplete="new-password" required>
              <button class="btn btn-soft-secondary" type="button" data-toggle-password="regPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
            <div class="progress mt-2" style="height:5px"><div class="progress-bar" id="pwStrength" style="width:0%;background:#E2E8F0"></div></div>
            <div class="form-text" id="pwStrengthLabel">Use 8+ characters with letters and numbers.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="regPasswordConfirm">Confirm password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
              <input type="password" class="form-control" id="regPasswordConfirm" name="password_confirmation" placeholder="Repeat your password" autocomplete="new-password" required>
              <button class="btn btn-soft-secondary" type="button" data-toggle-password="regPasswordConfirm" aria-label="Show password"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <button type="submit" class="btn btn-gradient w-100 btn-lg mt-2"><i class="bi bi-rocket-takeoff"></i> Create Account</button>
        </form>

        <p class="text-center text-muted mt-4 mb-0">Already have an account? <a href="login" class="fw-700">Sign in</a></p>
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
