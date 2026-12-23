<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="dash-page">

  <!-- Animated water background -->
  <div class="dash-water-bg" aria-hidden="true">
    <span class="dw-blob dw-blob-1"></span>
    <span class="dw-blob dw-blob-2"></span>
    <span class="dw-blob dw-blob-3"></span>
    <span class="dw-blob dw-blob-4"></span>
    <span class="dw-shine"></span>
  </div>

  <div class="app-shell" data-page="dashboard">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero: welcome + daily goal -->
        <section class="glass-panel dash-hero mb-4" id="welcomeCard">
          <div class="dash-hero-waves" aria-hidden="true">
            <svg viewBox="0 0 2880 160" preserveAspectRatio="none">
              <path class="dash-wave dash-wave-1" d="M0,80 C240,120 480,40 720,80 C960,120 1200,40 1440,80 C1680,120 1920,40 2160,80 C2400,120 2640,40 2880,80 L2880,160 L0,160 Z"/>
              <path class="dash-wave dash-wave-2" d="M0,100 C240,60 480,140 720,100 C960,60 1200,140 1440,100 C1680,60 1920,140 2160,100 C2400,60 2640,140 2880,100 L2880,160 L0,160 Z"/>
              <path class="dash-wave dash-wave-3" d="M0,118 C240,132 480,104 720,118 C960,132 1200,104 1440,118 C1680,132 1920,104 2160,118 C2400,132 2640,104 2880,118 L2880,160 L0,160 Z"/>
            </svg>
          </div>

          <div class="row align-items-center g-4 position-relative dash-hero-inner">
            <div class="col-lg-7">
              <div class="dash-date-chip mb-3">
                <i class="bi bi-calendar2-week"></i><span id="welcomeDate">&nbsp;</span>
              </div>
              <h2 class="dash-greeting mb-2">Welcome back, <span class="gradient-text" id="welcomeName">Student</span>!</h2>
              <p class="dash-sub mb-0" id="welcomeSub">Let's make today a productive study day.</p>
              <div class="dash-quick-actions">
                <a href="planner" class="btn-glass"><i class="bi bi-calendar-plus"></i> Plan study</a>
                <a href="pomodoro" class="btn-glass"><i class="bi bi-stopwatch"></i> Start focus</a>
                <a href="assignments" class="btn-glass"><i class="bi bi-journal-plus"></i> Add assignment</a>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="dash-goal">
                <div class="dash-goal-head">
                  <span class="dash-goal-icon"><i class="bi bi-bullseye"></i></span>
                  <span class="dash-goal-title">Daily Study Goal</span>
                  <span class="dash-goal-value" id="goalText">0 / 60 min</span>
                </div>
                <div class="dash-goal-track">
                  <div class="dash-goal-fill" id="goalBar" style="width:0%"></div>
                </div>
                <div class="dash-goal-foot">
                  <span id="goalPercent">0% complete</span>
                  <span id="goalRemaining">&nbsp;</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Stats cards -->
        <section class="dash-stats mb-4" id="statsRow">
          <article class="glass-panel dash-stat tone-primary">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-journal-text"></i></span>
            <div class="ds-body">
              <div class="ds-label">Total Assignments</div>
              <div class="ds-value" id="statTotalAssignments">—</div>
              <div class="ds-sub" id="statCompletionRate">&nbsp;</div>
            </div>
          </article>
          <article class="glass-panel dash-stat tone-success">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-check2-circle"></i></span>
            <div class="ds-body">
              <div class="ds-label">Completed</div>
              <div class="ds-value" id="statCompleted">—</div>
              <div class="ds-sub" id="statInProgress">&nbsp;</div>
            </div>
          </article>
          <article class="glass-panel dash-stat tone-warning">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-hourglass-split"></i></span>
            <div class="ds-body">
              <div class="ds-label">Pending</div>
              <div class="ds-value" id="statPending">—</div>
              <div class="ds-sub" id="statOverdue">&nbsp;</div>
            </div>
          </article>
          <article class="glass-panel dash-stat tone-secondary">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-mortarboard"></i></span>
            <div class="ds-body">
              <div class="ds-label">Upcoming Exams</div>
              <div class="ds-value" id="statUpcomingExams">—</div>
              <div class="ds-sub">Scheduled from today</div>
            </div>
          </article>
          <article class="glass-panel dash-stat tone-info">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-clock-history"></i></span>
            <div class="ds-body">
              <div class="ds-label">Total Study Hours</div>
              <div class="ds-value" id="statStudyHours">—</div>
              <div class="ds-sub" id="statWeekHours">&nbsp;</div>
            </div>
          </article>
          <article class="glass-panel dash-stat tone-danger">
            <span class="ds-halo" aria-hidden="true"></span>
            <span class="ds-icon"><i class="bi bi-fire"></i></span>
            <div class="ds-body">
              <div class="ds-label">Study Streak</div>
              <div class="ds-value" id="statStreak">—</div>
              <div class="ds-sub" id="statTodayMinutes">&nbsp;</div>
            </div>
          </article>
        </section>

        <div id="dashboardError"></div>

        <!-- Charts -->
        <div class="row g-4 mb-4">
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-bar-chart-line"></i></span>
                  <div>
                    <h3>Weekly Study Activity</h3>
                    <p>Your focus minutes over the last 7 days</p>
                  </div>
                </div>
                <span class="sf-badge bg-soft-primary">Last 7 days</span>
              </div>
              <div class="dash-panel-body">
                <div class="chart-box"><canvas id="weeklyChart"></canvas></div>
              </div>
            </div>
          </div>
          <div class="col-xl-5">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-pie-chart"></i></span>
                  <div>
                    <h3>Assignment Completion</h3>
                    <p>Status of all your assignments</p>
                  </div>
                </div>
                <a href="assignments" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="dash-panel-body">
                <div class="chart-box"><canvas id="statusChart"></canvas></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Schedule & exams -->
        <div class="row g-4 mb-4">
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-info"><i class="bi bi-calendar3"></i></span>
                  <div>
                    <h3>Today's Study Schedule</h3>
                    <p>Your plan for today</p>
                  </div>
                </div>
                <a href="planner" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Plan</a>
              </div>
              <div class="dash-panel-body dash-list py-2" id="todayScheduleList"></div>
            </div>
          </div>
          <div class="col-xl-5">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-mortarboard"></i></span>
                  <div>
                    <h3>Upcoming Exams</h3>
                    <p>Countdown to your exams</p>
                  </div>
                </div>
                <a href="exams" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="dash-panel-body dash-list py-2" id="upcomingExamsList"></div>
            </div>
          </div>
        </div>

        <!-- Deadlines & activity -->
        <div class="row g-4">
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-warning"><i class="bi bi-alarm"></i></span>
                  <div>
                    <h3>Upcoming Assignment Deadlines</h3>
                    <p>Overdue and next due items</p>
                  </div>
                </div>
                <a href="assignments" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="dash-panel-body dash-list py-2" id="upcomingAssignmentsList"></div>
            </div>
          </div>
          <div class="col-xl-5">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-success"><i class="bi bi-activity"></i></span>
                  <div>
                    <h3>Recent Activities</h3>
                    <p>Latest changes to your study data</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body dash-list py-2" id="recentActivityList"></div>
            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/api.js"></script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/charts.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/layout.js"></script>
  <script src="assets/js/dashboard.js"></script>
</body>
</html>
