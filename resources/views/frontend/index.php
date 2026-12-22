<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyFlow — Plan Better. Study Smarter. Achieve More.</title>
  <meta name="description" content="StudyFlow helps students organize their schedule, manage assignments, track study hours, and achieve their academic goals.">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <style>
    .pd-bars { display: flex; align-items: flex-end; gap: 10px; height: 120px; padding: 8px 4px 0; }
    .pd-bars .pd-bar { flex: 1; border-radius: 6px 6px 2px 2px; background: linear-gradient(180deg, #8B5CF6, #6366F1); opacity: .85; min-height: 8px; transition: height .8s ease; }
    .pd-chart-title { font-size: .68rem; font-weight: 700; color: var(--sf-muted); margin-bottom: 2px; }
    .pd-todo { display: flex; align-items: center; gap: .5rem; font-size: .68rem; padding: .35rem .5rem; border: 1px solid var(--sf-border); border-radius: 8px; background: var(--sf-surface); }
    .pd-todo .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
  </style>
</head>
<body class="landing-page">
  <!-- ============ NAVBAR ============ -->
  <nav class="navbar navbar-expand-lg landing-nav" id="landingNav">
    <div class="container">
      <a class="navbar-brand" href="index">
        <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>StudyFlow
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#landingNavMenu" aria-controls="landingNavMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list fs-2"></i>
      </button>
      <div class="collapse navbar-collapse" id="landingNavMenu">
        <ul class="navbar-nav mx-auto gap-lg-1">
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="#benefits">Benefits</a></li>
          <li class="nav-item"><a class="nav-link" href="#preview">Preview</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0 flex-wrap">
          <button class="btn btn-icon btn-soft-secondary" type="button" data-theme-toggle title="Toggle light/dark mode" aria-label="Toggle theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>
          <a href="login" class="btn btn-soft-secondary" data-auth="guest">Login</a>
          <a href="dashboard" class="btn btn-primary d-none" data-auth="user"><i class="bi bi-grid-1x2"></i> Dashboard</a>
          <a href="register" class="btn btn-gradient" data-auth="guest">Get Started <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ============ HERO ============ -->
  <header class="hero">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="hero-badge"><i class="bi bi-stars"></i> Built for students who want to achieve more</span>
          <h1 class="mt-3">Take Control of Your <span class="gradient-text">Study Life.</span></h1>
          <p class="lead mt-3">Organize your schedule, manage assignments, track study hours, and achieve your academic goals with StudyFlow.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="register" class="btn btn-gradient btn-lg"><i class="bi bi-rocket-takeoff"></i> Get Started</a>
            <a href="login" class="btn btn-soft-secondary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login</a>
          </div>
          <div class="d-flex flex-wrap gap-4 mt-4 small text-muted">
            <span><i class="bi bi-check-circle-fill text-success me-1"></i>Free to use</span>
            <span><i class="bi bi-check-circle-fill text-success me-1"></i>Private student data</span>
            <span><i class="bi bi-check-circle-fill text-success me-1"></i>Works on every device</span>
          </div>
          <div class="hero-stats">
            <div><div class="num gradient-text">10+</div><div class="lbl">Built-in study tools</div></div>
            <div><div class="num gradient-text">24/7</div><div class="lbl">Pomodoro focus timer</div></div>
            <div><div class="num gradient-text">100%</div><div class="lbl">Real progress tracking</div></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-visual">
            <div class="preview-window">
              <div class="pw-bar">
                <span class="pw-dot" style="background:#EF4444"></span>
                <span class="pw-dot" style="background:#F59E0B"></span>
                <span class="pw-dot" style="background:#10B981"></span>
                <span class="ms-2 fs-12 text-muted fw-600">studyflow.app/dashboard</span>
              </div>
              <div class="preview-dash">
                <div class="pd-side">
                  <span class="on"><i class="bi bi-grid-1x2"></i>Dashboard</span>
                  <span><i class="bi bi-calendar3"></i>Planner</span>
                  <span><i class="bi bi-journal-text"></i>Assignments</span>
                  <span><i class="bi bi-mortarboard"></i>Exams</span>
                  <span><i class="bi bi-book"></i>Subjects</span>
                  <span><i class="bi bi-stopwatch"></i>Pomodoro</span>
                  <span><i class="bi bi-bar-chart-line"></i>Analytics</span>
                </div>
                <div class="pd-body">
                  <div class="pd-stats">
                    <div class="pd-stat"><small>Assignments</small><b>12</b></div>
                    <div class="pd-stat"><small>Study Hours</small><b>24.5h</b></div>
                    <div class="pd-stat"><small>Study Streak</small><b>5 days</b></div>
                  </div>
                  <div class="pd-chart">
                    <div class="pd-chart-title">Weekly Study Activity</div>
                    <div class="pd-bars">
                      <div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div>
                      <div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div>
                    </div>
                  </div>
                  <div class="d-grid gap-1">
                    <div class="pd-todo"><span class="dot" style="background:#EF4444"></span> Calculus Problem Set · High priority</div>
                    <div class="pd-todo"><span class="dot" style="background:#6366F1"></span> Binary Search Tree · In progress</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="float-card fc-1">
              <span class="stat-icon bg-soft-success" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-check2-circle"></i></span>
              <div><div class="fw-700 fs-13">Focus session done</div><div class="fs-12 text-muted">25 minutes tracked</div></div>
            </div>
            <div class="float-card fc-2">
              <span class="stat-icon bg-soft-warning" style="width:38px;height:38px;font-size:1rem"><i class="bi bi-fire"></i></span>
              <div><div class="fw-700 fs-13">Study streak</div><div class="fs-12 text-muted">Keep it going!</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ============ FEATURES ============ -->
  <section class="section" id="features">
    <div class="container">
      <div class="text-center">
        <div class="eyebrow">Features</div>
        <h2 class="section-title mt-2">Everything you need to <span class="gradient-text">study smarter</span></h2>
        <p class="section-sub">StudyFlow brings your classes, deadlines, notes and focus sessions into one clean workspace.</p>
      </div>
      <div class="row g-4 mt-4">
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-primary"><i class="bi bi-calendar3"></i></span>
            <h5>Smart Study Planner</h5>
            <p class="text-muted mb-0">Plan your day and week with a calendar view. Get a warning when two study blocks overlap.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-secondary"><i class="bi bi-journal-check"></i></span>
            <h5>Assignment Tracker</h5>
            <p class="text-muted mb-0">Track every assignment with priority, status and deadlines. Overdue work is highlighted at a glance.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-warning"><i class="bi bi-mortarboard"></i></span>
            <h5>Exam Countdown</h5>
            <p class="text-muted mb-0">Never miss an exam. See the days remaining, the time, the room and a full exam history.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-danger"><i class="bi bi-stopwatch"></i></span>
            <h5>Pomodoro Timer</h5>
            <p class="text-muted mb-0">Focus for 25 minutes, then take a break. Completed sessions are saved and counted as real study time.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-success"><i class="bi bi-bar-chart-line"></i></span>
            <h5>Progress Analytics</h5>
            <p class="text-muted mb-0">Interactive charts show study hours by day, week and month, plus consistency and completion rate.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass-panel feature-card">
            <span class="feature-icon bg-soft-info"><i class="bi bi-sticky"></i></span>
            <h5>Subjects &amp; Notes</h5>
            <p class="text-muted mb-0">Organise subjects with colors, write rich notes, and pin the important ones for quick access.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ HOW IT WORKS ============ -->
  <section class="section" id="how-it-works" style="background:var(--sf-surface);border-top:1px solid var(--sf-border);border-bottom:1px solid var(--sf-border)">
    <div class="container">
      <div class="text-center">
        <div class="eyebrow">How It Works</div>
        <h2 class="section-title mt-2">Three simple steps to a better study routine</h2>
        <p class="section-sub">Start in minutes. No setup needed.</p>
      </div>
      <div class="row g-4 mt-4">
        <div class="col-md-4 reveal">
          <div class="text-center px-3">
            <div class="step-num">1</div>
            <h5>Create your account</h5>
            <p class="text-muted mb-0">Sign up as a student and add your subjects with name, code and color.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="text-center px-3">
            <div class="step-num">2</div>
            <h5>Plan and track your work</h5>
            <p class="text-muted mb-0">Add study plans, assignments and exams. Use the Pomodoro timer while you study.</p>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="text-center px-3">
            <div class="step-num">3</div>
            <h5>Review and improve</h5>
            <p class="text-muted mb-0">Follow your streak, study hours and completion rate to build better habits.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ BENEFITS ============ -->
  <section class="section" id="benefits">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="eyebrow">Benefits for Students</div>
          <h2 class="section-title mt-2">Less stress. More focus. Better results.</h2>
          <p class="text-muted mt-3">Students lose hours every week deciding what to study next. StudyFlow removes the guesswork so you can spend your energy on learning.</p>
          <div class="d-grid gap-3 mt-4">
            <div class="benefit-item"><i class="bi bi-check-circle-fill"></i><div><div class="fw-700">Never miss a deadline</div><div class="text-muted fs-14">Deadline and exam reminders keep you ahead of your schedule.</div></div></div>
            <div class="benefit-item"><i class="bi bi-check-circle-fill"></i><div><div class="fw-700">Study with real focus</div><div class="text-muted fs-14">The Pomodoro timer turns study time into short, focused sessions.</div></div></div>
            <div class="benefit-item"><i class="bi bi-check-circle-fill"></i><div><div class="fw-700">See your progress clearly</div><div class="text-muted fs-14">Charts show how many hours you studied and how consistent you are.</div></div></div>
            <div class="benefit-item"><i class="bi bi-check-circle-fill"></i><div><div class="fw-700">Keep your work organised</div><div class="text-muted fs-14">Subjects, notes and assignments stay connected in one place.</div></div></div>
            <div class="benefit-item"><i class="bi bi-check-circle-fill"></i><div><div class="fw-700">Your data stays private</div><div class="text-muted fs-14">Every record belongs to your account only. No other student can see it.</div></div></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="row g-3">
            <div class="col-6 reveal"><div class="glass-panel p-4"><span class="stat-icon bg-soft-primary mb-3"><i class="bi bi-calendar-week"></i></span><div class="fw-700">Weekly Schedule</div><div class="text-muted fs-13">Daily and weekly study views</div></div></div>
            <div class="col-6 reveal"><div class="sf-card p-4 mt-4"><span class="stat-icon bg-soft-warning mb-3"><i class="bi bi-bell"></i></span><div class="fw-700">Smart Reminders</div><div class="text-muted fs-13">Deadlines, exams and goals</div></div></div>
            <div class="col-6 reveal"><div class="glass-panel p-4"><span class="stat-icon bg-soft-success mb-3"><i class="bi bi-fire"></i></span><div class="fw-700">Study Streaks</div><div class="text-muted fs-13">Stay motivated every day</div></div></div>
            <div class="col-6 reveal"><div class="sf-card p-4 mt-4"><span class="stat-icon bg-soft-danger mb-3"><i class="bi bi-pie-chart"></i></span><div class="fw-700">Subject Insights</div><div class="text-muted fs-13">Time spent per subject</div></div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ DASHBOARD PREVIEW ============ -->
  <section class="section" id="preview" style="background:var(--sf-surface);border-top:1px solid var(--sf-border);border-bottom:1px solid var(--sf-border)">
    <div class="container">
      <div class="text-center">
        <div class="eyebrow">Dashboard Preview</div>
        <h2 class="section-title mt-2">Your whole study life in one view</h2>
        <p class="section-sub">Statistics, schedules, deadlines, exams and charts update from your real records.</p>
      </div>
      <div class="row justify-content-center mt-5">
        <div class="col-lg-10">
          <div class="preview-window reveal">
            <div class="pw-bar">
              <span class="pw-dot" style="background:#EF4444"></span>
              <span class="pw-dot" style="background:#F59E0B"></span>
              <span class="pw-dot" style="background:#10B981"></span>
              <span class="ms-2 fs-12 text-muted fw-600">Dashboard overview</span>
            </div>
            <div class="p-3 p-md-4" style="background:var(--sf-bg)">
              <div class="row g-3">
                <div class="col-6 col-md-3"><div class="glass-panel stat-card"><span class="stat-icon bg-soft-primary"><i class="bi bi-journal-text"></i></span><div class="mt-2"><div class="stat-label">Total Assignments</div><div class="stat-value">12</div></div></div></div>
                <div class="col-6 col-md-3"><div class="glass-panel stat-card"><span class="stat-icon bg-soft-success"><i class="bi bi-check2-circle"></i></span><div class="mt-2"><div class="stat-label">Completed</div><div class="stat-value">4</div></div></div></div>
                <div class="col-6 col-md-3"><div class="glass-panel stat-card"><span class="stat-icon bg-soft-warning"><i class="bi bi-hourglass-split"></i></span><div class="mt-2"><div class="stat-label">Pending</div><div class="stat-value">8</div></div></div></div>
                <div class="col-6 col-md-3"><div class="glass-panel stat-card"><span class="stat-icon bg-soft-secondary"><i class="bi bi-mortarboard"></i></span><div class="mt-2"><div class="stat-label">Upcoming Exams</div><div class="stat-value">4</div></div></div></div>
              </div>
              <div class="row g-3 mt-1">
                <div class="col-md-7">
                  <div class="glass-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2"><strong class="fs-14">Weekly Study Activity</strong><span class="sf-badge bg-soft-primary">Last 7 days</span></div>
                    <div class="pd-bars" style="height:150px">
                      <div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div>
                      <div class="pd-bar"></div><div class="pd-bar"></div><div class="pd-bar"></div>
                    </div>
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="sf-card p-3 h-100">
                    <strong class="fs-14 d-block mb-2">Today's Schedule</strong>
                    <div class="d-grid gap-2">
                      <div class="pd-todo"><span class="dot" style="background:#10B981"></span> 08:00 · Morning calculus review</div>
                      <div class="pd-todo"><span class="dot" style="background:#6366F1"></span> 14:00 · Data structures study</div>
                      <div class="pd-todo"><span class="dot" style="background:#F59E0B"></span> 19:00 · Physics lab report</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CTA ============ -->
  <section class="section pb-5">
    <div class="container">
      <div class="cta-band reveal">
        <h2>Ready to take control of your study life?</h2>
        <p>Join StudyFlow today and turn your goals into a plan you can actually follow.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
          <a href="register" class="btn btn-light btn-lg fw-700 text-primary"><i class="bi bi-rocket-takeoff"></i> Get Started</a>
          <a href="login" class="btn btn-outline-light btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FOOTER ============ -->
  <footer class="landing-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a class="auth-logo mb-3" href="index"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>StudyFlow</a>
          <p class="text-muted fs-14 mt-3 mb-0">Plan Better. Study Smarter. Achieve More.<br>StudyFlow is a student productivity platform for planning study time, tracking assignments and exams, taking notes and measuring real progress.</p>
        </div>
        <div class="col-6 col-lg-2">
          <div class="fw-700 mb-2 fs-14">Product</div>
          <div class="d-grid gap-2">
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#preview">Dashboard Preview</a>
            <a href="#benefits">Benefits</a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="fw-700 mb-2 fs-14">Account</div>
          <div class="d-grid gap-2">
            <a href="login">Login</a>
            <a href="register">Create Account</a>
            <a href="forgot-password">Forgot Password</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="fw-700 mb-2 fs-14">Built for students</div>
          <p class="text-muted fs-14 mb-0">Use StudyFlow on your laptop, tablet or phone. The interface adapts to every screen size and supports light and dark mode.</p>
        </div>
      </div>
      <hr class="my-4" style="border-color:var(--sf-border)">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted fs-13">
        <span>&copy; <span id="footerYear">2026</span> StudyFlow. All rights reserved.</span>
        <span>Plan Better. Study Smarter. Achieve More.</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/api.js"></script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/landing.js"></script>
</body>
</html>
