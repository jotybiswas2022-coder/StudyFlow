<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css?v=2" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="profile-page">
  <div class="app-shell" data-page="profile">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-person-circle"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Your <span class="gradient-text">profile</span></h2>
                <p class="pl-hero-sub mb-0">Manage your personal information and password.</p>
              </div>
            </div>
          </div>
        </section>

        <div class="row g-4">
          <!-- Profile summary card -->
          <div class="col-lg-4">
            <div class="glass-panel dash-panel">
              <div class="dash-panel-body text-center">
                <div class="d-inline-block position-relative mb-3" id="profileAvatarWrap"></div>
                <h4 class="fw-800 mb-1" id="profileName">Student</h4>
                <p class="text-muted fs-14 mb-3" id="profileEmail"></p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                  <button class="btn btn-soft-primary btn-sm" id="avatarPickBtn"><i class="bi bi-camera"></i> Change photo</button>
                  <button class="btn btn-soft-danger btn-sm d-none" id="avatarRemoveBtn"><i class="bi bi-trash3"></i> Remove</button>
                </div>
                <input type="file" id="avatarInput" accept="image/jpeg,image/png,image/webp" class="d-none">
                <div class="form-text mt-2">JPG, PNG or WEBP. Maximum 2 MB.</div>
                <div id="avatarError" class="mt-2"></div>
              </div>
              <div class="dash-panel-body border-top pt-3" style="border-color:var(--sf-border)!important">
                <div class="list-item py-2"><span class="li-icon bg-soft-primary"><i class="bi bi-calendar-check"></i></span><div><div class="li-title">Member since</div><div class="li-sub" id="profileJoined">—</div></div></div>
                <div class="list-item py-2"><span class="li-icon bg-soft-success"><i class="bi bi-bullseye"></i></span><div><div class="li-title">Daily study goal</div><div class="li-sub" id="profileGoal">—</div></div></div>
                <a href="settings" class="btn btn-soft-secondary w-100 mt-3"><i class="bi bi-gear"></i> Open Settings</a>
              </div>
            </div>
          </div>

          <!-- Forms -->
          <div class="col-lg-8">
            <div class="glass-panel dash-panel mb-4">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-person"></i></span>
                  <div>
                    <h3>Edit Profile</h3>
                    <p>Update your name and email</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <form id="profileForm" novalidate>
                  <div class="form-alert alert alert-danger d-none" role="alert"></div>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="profileNameInput">Full name <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" id="profileNameInput" name="name" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="profileEmailInput">Email address <span class="text-danger">*</span></label>
                      <input type="email" class="form-control" id="profileEmailInput" name="email" maxlength="255" required>
                    </div>
                  </div>
                  <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary" id="profileSaveBtn"><i class="bi bi-check-lg"></i> Save Changes</button>
                  </div>
                </form>
              </div>
            </div>

            <div class="glass-panel dash-panel">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-shield-lock"></i></span>
                  <div>
                    <h3>Change Password</h3>
                    <p>Keep your account secure</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <form id="passwordForm" novalidate>
                  <div class="form-alert alert alert-danger d-none" role="alert"></div>
                  <div class="row g-3">
                    <div class="col-12">
                      <label class="form-label" for="currentPassword">Current password <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="currentPassword" name="current_password" autocomplete="current-password" required>
                        <button class="btn btn-soft-secondary" type="button" data-toggle-password="currentPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="newPassword">New password <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="newPassword" name="password" autocomplete="new-password" required>
                        <button class="btn btn-soft-secondary" type="button" data-toggle-password="newPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                      </div>
                      <div class="form-text">At least 8 characters. Use a password you do not use elsewhere.</div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="confirmPassword">Confirm new password <span class="text-danger">*</span></label>
                      <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                        <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" autocomplete="new-password" required>
                        <button class="btn btn-soft-secondary" type="button" data-toggle-password="confirmPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                      </div>
                    </div>
                  </div>
                  <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary" id="passwordSaveBtn"><i class="bi bi-shield-check"></i> Update Password</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/api.js"></script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/layout.js"></script>
  <script src="assets/js/profile.js"></script>
</body>
</html>
