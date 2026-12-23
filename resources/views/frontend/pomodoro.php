<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pomodoro Timer · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css?v=2" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="pomodoro-page">
  <div class="app-shell" data-page="pomodoro">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-stopwatch"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Focus in <span class="gradient-text">short sessions</span></h2>
                <p class="pl-hero-sub mb-0">Run a 25-minute timer and track real study time by subject.</p>
              </div>
            </div>
          </div>
        </section>

        <div class="row g-4">
          <!-- Timer -->
          <div class="col-xl-7">
            <div class="glass-panel dash-panel pomodoro-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-hourglass-split"></i></span>
                  <div>
                    <h3>Pomodoro Timer</h3>
                    <p>Focus, break and track sessions</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body text-center">
                <div class="pomodoro-mode-pill" id="modePill" role="tablist" aria-label="Timer mode">
                  <button type="button" class="active" data-mode="focus">Focus · 25 min</button>
                  <button type="button" data-mode="short">Short Break · 5 min</button>
                  <button type="button" data-mode="long">Long Break · 15 min</button>
                </div>

                <div class="pomodoro-ring">
                  <svg viewBox="0 0 300 300" aria-hidden="true">
                    <defs>
                      <linearGradient id="pomoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#6366F1"></stop>
                        <stop offset="100%" stop-color="#8B5CF6"></stop>
                      </linearGradient>
                    </defs>
                    <circle class="ring-bg" cx="150" cy="150" r="130"></circle>
                    <circle class="ring-fg" id="ringFg" cx="150" cy="150" r="130" stroke-dasharray="816.81" stroke-dashoffset="0"></circle>
                  </svg>
                  <div class="pomodoro-time">
                    <div class="time" id="timeDisplay">25:00</div>
                    <div class="label" id="modeLabel">Focus Session</div>
                  </div>
                </div>

                <div class="pomodoro-controls">
                  <button class="btn btn-gradient btn-lg px-4" id="startBtn"><i class="bi bi-play-fill"></i> Start Focus</button>
                  <button class="btn btn-soft-secondary btn-lg" id="resetBtn"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                </div>
                <p class="text-muted fs-13 mt-4 mb-0" id="timerHint">Pick a subject, then start a 25-minute focus session. Completed focus sessions are saved to your study history.</p>
              </div>
            </div>
          </div>

          <!-- Side column -->
          <div class="col-xl-5">
            <div class="glass-panel dash-panel mb-4">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-gear"></i></span>
                  <div>
                    <h3>Session Settings</h3>
                    <p>Subject, goal and streak</p>
                  </div>
                </div>
                <span class="sf-badge bg-soft-success" id="sessionCountBadge">0 sessions today</span>
              </div>
              <div class="dash-panel-body">
                <label class="form-label" for="pomoSubject">Study subject</label>
                <select class="form-select mb-3" id="pomoSubject"><option value="">General (no subject)</option></select>

                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="fs-13 fw-700"><i class="bi bi-bullseye text-primary me-1"></i>Daily Study Goal</span>
                  <span class="fs-13 fw-700" id="pomoGoalText">0 / 60 min</span>
                </div>
                <div class="progress mb-2" style="height:10px"><div class="progress-bar" id="pomoGoalBar" style="width:0%"></div></div>
                <div class="d-flex justify-content-between fs-12 text-muted mb-3">
                  <span id="pomoGoalPercent">0% complete</span>
                  <span id="pomoStreak"><i class="bi bi-fire me-1"></i>Streak: 0 days</span>
                </div>

                <div class="pomo-tip d-flex align-items-center gap-3">
                  <span class="stat-icon bg-soft-primary" style="width:40px;height:40px;font-size:1.05rem"><i class="bi bi-lightbulb"></i></span>
                  <div class="fs-13 text-muted">After 4 focus sessions, take a long break of 15 minutes. Short breaks are 5 minutes.</div>
                </div>
              </div>
            </div>

            <div class="glass-panel dash-panel">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-success"><i class="bi bi-clock-history"></i></span>
                  <div>
                    <h3>Today's Sessions</h3>
                    <p>Completed focus sessions</p>
                  </div>
                </div>
                <a href="analytics" class="btn btn-soft-primary btn-sm">Analytics</a>
              </div>
              <div class="dash-panel-body py-2" id="todaySessionsList"></div>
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
  <script src="assets/js/pomodoro.js"></script>
</body>
</html>
