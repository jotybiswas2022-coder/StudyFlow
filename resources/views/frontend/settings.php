<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Settings · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css?v=2" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="settings-page">
  <div class="app-shell" data-page="settings">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-gear-wide-connected"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Your <span class="gradient-text">settings</span></h2>
                <p class="pl-hero-sub mb-0">Personalise StudyFlow to fit your study habits.</p>
              </div>
            </div>
          </div>
        </section>

        <div class="row g-4">
          <!-- Settings nav -->
          <div class="col-lg-3">
            <div class="glass-panel dash-panel p-3">
              <div class="settings-nav nav flex-column gap-1">
                <a class="nav-link active" href="#appearance"><i class="bi bi-palette"></i> Appearance</a>
                <a class="nav-link" href="#goal"><i class="bi bi-bullseye"></i> Daily Study Goal</a>
                <a class="nav-link" href="#notifications"><i class="bi bi-bell"></i> Notifications</a>
                <a class="nav-link" href="#account"><i class="bi bi-person-gear"></i> Account</a>
              </div>
            </div>
          </div>

          <!-- Sections -->
          <div class="col-lg-9">
            <!-- Appearance -->
            <div class="glass-panel dash-panel mb-4" id="appearance">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-palette"></i></span>
                  <div>
                    <h3>Appearance</h3>
                    <p>Saved to your account</p>
                  </div>
                </div>
                <span class="fs-12 text-muted">Saved to your account</span>
              </div>
              <div class="dash-panel-body">
                <p class="text-muted fs-14 mb-3">Choose how StudyFlow looks on this device. Your choice is saved to your student account.</p>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <button type="button" class="theme-option glass-panel w-100 p-3 text-start" data-theme-choice="light">
                      <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-700"><i class="bi bi-sun me-2"></i>Light</span>
                        <i class="bi bi-check-circle-fill theme-check text-primary"></i>
                      </div>
                      <div class="theme-preview" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;height:74px;padding:10px;display:flex;gap:8px">
                        <div style="width:34px;background:#fff;border:1px solid #E2E8F0;border-radius:6px"></div>
                        <div style="flex:1;display:flex;flex-direction:column;gap:6px">
                          <div style="height:12px;width:60%;background:#6366F1;border-radius:4px"></div>
                          <div style="height:12px;width:90%;background:#E2E8F0;border-radius:4px"></div>
                          <div style="height:12px;width:75%;background:#E2E8F0;border-radius:4px"></div>
                        </div>
                      </div>
                      <div class="fs-12 text-muted mt-2">Clean and bright for daytime study.</div>
                    </button>
                  </div>
                  <div class="col-sm-6">
                    <button type="button" class="theme-option glass-panel w-100 p-3 text-start" data-theme-choice="dark">
                      <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-700"><i class="bi bi-moon-stars me-2"></i>Dark</span>
                        <i class="bi bi-check-circle-fill theme-check text-primary"></i>
                      </div>
                      <div class="theme-preview" style="background:#0B1220;border:1px solid #1F2A44;border-radius:10px;height:74px;padding:10px;display:flex;gap:8px">
                        <div style="width:34px;background:#111A2E;border:1px solid #1F2A44;border-radius:6px"></div>
                        <div style="flex:1;display:flex;flex-direction:column;gap:6px">
                          <div style="height:12px;width:60%;background:#6366F1;border-radius:4px"></div>
                          <div style="height:12px;width:90%;background:#1F2A44;border-radius:4px"></div>
                          <div style="height:12px;width:75%;background:#1F2A44;border-radius:4px"></div>
                        </div>
                      </div>
                      <div class="fs-12 text-muted mt-2">Easy on the eyes for late night sessions.</div>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Daily goal -->
            <div class="glass-panel dash-panel mb-4" id="goal">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-success"><i class="bi bi-bullseye"></i></span>
                  <div>
                    <h3>Daily Study Goal</h3>
                    <p>Minutes per day</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <form id="goalForm" novalidate>
                  <div class="form-alert alert alert-danger d-none" role="alert"></div>
                  <label class="form-label" for="goalMinutes">Minutes of focused study per day</label>
                  <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                    <input type="number" class="form-control" id="goalMinutes" name="daily_study_goal_minutes" min="5" max="720" step="5" style="max-width:150px" required>
                    <input type="range" class="form-range flex-grow-1" id="goalRange" min="15" max="300" step="15" style="min-width:180px;max-width:340px" aria-label="Daily goal slider">
                  </div>
                  <div class="d-flex flex-wrap gap-2 mb-3" id="goalPresets">
                    <button type="button" class="btn btn-sm btn-soft-secondary" data-minutes="30">30 min</button>
                    <button type="button" class="btn btn-sm btn-soft-secondary" data-minutes="60">1 hour</button>
                    <button type="button" class="btn btn-sm btn-soft-secondary" data-minutes="90">1.5 hours</button>
                    <button type="button" class="btn btn-sm btn-soft-secondary" data-minutes="120">2 hours</button>
                    <button type="button" class="btn btn-sm btn-soft-secondary" data-minutes="180">3 hours</button>
                  </div>
                  <div class="fs-13 text-muted mb-3"><i class="bi bi-lightbulb me-1"></i>About one 25-minute Pomodoro session is 25 minutes. Choose a goal you can reach most days.</div>
                  <button type="submit" class="btn btn-primary" id="goalSaveBtn"><i class="bi bi-check-lg"></i> Save Goal</button>
                </form>
              </div>
            </div>

            <!-- Notifications -->
            <div class="glass-panel dash-panel mb-4" id="notifications">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-warning"><i class="bi bi-bell"></i></span>
                  <div>
                    <h3>Notification Preferences</h3>
                    <p>Choose what to be reminded about</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <form id="notifPrefsForm" novalidate>
                  <div class="form-alert alert alert-danger d-none" role="alert"></div>
                  <div class="d-grid gap-3">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                      <div><div class="fw-700 fs-14">Assignment deadlines</div><div class="fs-13 text-muted">Remind me when an assignment is due within 3 days.</div></div>
                      <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="assignment_deadlines" id="prefAssignment"></div>
                    </div>
                    <div class="d-flex align-items-start justify-content-between gap-3">
                      <div><div class="fw-700 fs-14">Overdue assignments</div><div class="fs-13 text-muted">Alert me when an assignment passes its deadline.</div></div>
                      <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="overdue_assignments" id="prefOverdue"></div>
                    </div>
                    <div class="d-flex align-items-start justify-content-between gap-3">
                      <div><div class="fw-700 fs-14">Exam reminders</div><div class="fs-13 text-muted">Remind me about exams in the next 7 days.</div></div>
                      <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="exam_reminders" id="prefExam"></div>
                    </div>
                    <div class="d-flex align-items-start justify-content-between gap-3">
                      <div><div class="fw-700 fs-14">Study schedule reminders</div><div class="fs-13 text-muted">Tell me about today's planned study sessions.</div></div>
                      <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="schedule_reminders" id="prefSchedule"></div>
                    </div>
                    <div class="d-flex align-items-start justify-content-between gap-3">
                      <div><div class="fw-700 fs-14">Daily study goals</div><div class="fs-13 text-muted">Celebrate when I reach my daily study goal.</div></div>
                      <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="daily_goals" id="prefGoal"></div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary mt-4" id="prefsSaveBtn"><i class="bi bi-check-lg"></i> Save Preferences</button>
                </form>
              </div>
            </div>

            <!-- Account -->
            <div class="glass-panel dash-panel" id="account">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-person-gear"></i></span>
                  <div>
                    <h3>Account</h3>
                    <p>Your account details</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="list-item py-2">
                  <span class="li-icon bg-soft-primary"><i class="bi bi-person"></i></span>
                  <div class="min-w-0 flex-grow-1"><div class="li-title">Name</div><div class="li-sub" id="accName">—</div></div>
                </div>
                <div class="list-item py-2">
                  <span class="li-icon bg-soft-info"><i class="bi bi-envelope"></i></span>
                  <div class="min-w-0 flex-grow-1"><div class="li-title">Email</div><div class="li-sub" id="accEmail">—</div></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                  <a href="profile" class="btn btn-soft-primary"><i class="bi bi-person-circle"></i> Edit Profile &amp; Password</a>
                  <button class="btn btn-soft-danger" id="settingsLogoutBtn"><i class="bi bi-box-arrow-right"></i> Log out</button>
                </div>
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
  <script src="assets/js/settings.js"></script>
</body>
</html>
