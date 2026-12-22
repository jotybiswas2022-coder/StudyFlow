<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body>
  <div class="app-shell" data-page="dashboard">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content">

        <!-- Welcome + daily goal -->
        <div class="sf-card sf-card-body mb-4" id="welcomeCard">
          <div class="row align-items-center g-4">
            <div class="col-lg-7">
              <div class="eyebrow mb-1" id="welcomeDate">&nbsp;</div>
              <h2 class="fw-800 mb-1" style="font-size:clamp(1.3rem, 2.4vw, 1.75rem)">Welcome back, <span class="gradient-text" id="welcomeName">Student</span>!</h2>
              <p class="text-muted mb-0" id="welcomeSub">Let's make today a productive study day.</p>
            </div>
            <div class="col-lg-5">
              <div class="p-3 rounded-12" style="background:var(--sf-surface-2)">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="fs-13 fw-700"><i class="bi bi-bullseye text-primary me-1"></i>Daily Study Goal</span>
                  <span class="fs-13 fw-700" id="goalText">0 / 60 min</span>
                </div>
                <div class="progress" style="height:10px"><div class="progress-bar" id="goalBar" style="width:0%"></div></div>
                <div class="d-flex justify-content-between mt-2 fs-12 text-muted">
                  <span id="goalPercent">0% complete</span>
                  <span id="goalRemaining">&nbsp;</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stats cards -->
        <div class="row g-3 mb-4" id="statsRow">
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-primary"><i class="bi bi-journal-text"></i></span>
                <div>
                  <div class="stat-label">Total Assignments</div>
                  <div class="stat-value" id="statTotalAssignments">—</div>
                  <div class="stat-sub" id="statCompletionRate">&nbsp;</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-success"><i class="bi bi-check2-circle"></i></span>
                <div>
                  <div class="stat-label">Completed Assignments</div>
                  <div class="stat-value" id="statCompleted">—</div>
                  <div class="stat-sub" id="statInProgress">&nbsp;</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-warning"><i class="bi bi-hourglass-split"></i></span>
                <div>
                  <div class="stat-label">Pending Assignments</div>
                  <div class="stat-value" id="statPending">—</div>
                  <div class="stat-sub" id="statOverdue">&nbsp;</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-secondary"><i class="bi bi-mortarboard"></i></span>
                <div>
                  <div class="stat-label">Upcoming Exams</div>
                  <div class="stat-value" id="statUpcomingExams">—</div>
                  <div class="stat-sub">Scheduled from today</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-info"><i class="bi bi-clock-history"></i></span>
                <div>
                  <div class="stat-label">Total Study Hours</div>
                  <div class="stat-value" id="statStudyHours">—</div>
                  <div class="stat-sub" id="statWeekHours">&nbsp;</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4">
            <div class="sf-card stat-card">
              <div class="d-flex align-items-center gap-3">
                <span class="stat-icon bg-soft-danger"><i class="bi bi-fire"></i></span>
                <div>
                  <div class="stat-label">Current Study Streak</div>
                  <div class="stat-value" id="statStreak">—</div>
                  <div class="stat-sub" id="statTodayMinutes">&nbsp;</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div id="dashboardError"></div>

        <!-- Charts -->
        <div class="row g-4 mb-4">
          <div class="col-lg-7">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-bar-chart-line text-primary"></i>Weekly Study Activity</h3>
                <span class="sf-badge bg-soft-primary">Last 7 days</span>
              </div>
              <div class="sf-card-body">
                <div class="chart-box"><canvas id="weeklyChart"></canvas></div>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-pie-chart text-secondary"></i>Assignment Completion</h3>
                <a href="assignments.php" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="sf-card-body">
                <div class="chart-box"><canvas id="statusChart"></canvas></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Schedule & exams -->
        <div class="row g-4 mb-4">
          <div class="col-lg-7">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-calendar3 text-primary"></i>Today's Study Schedule</h3>
                <a href="planner.php" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Plan</a>
              </div>
              <div class="sf-card-body py-2" id="todayScheduleList"></div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-mortarboard text-secondary"></i>Upcoming Exams</h3>
                <a href="exams.php" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="sf-card-body py-2" id="upcomingExamsList"></div>
            </div>
          </div>
        </div>

        <!-- Deadlines & activity -->
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-alarm text-warning"></i>Upcoming Assignment Deadlines</h3>
                <a href="assignments.php" class="btn btn-soft-primary btn-sm">View all</a>
              </div>
              <div class="sf-card-body py-2" id="upcomingAssignmentsList"></div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="sf-card h-100">
              <div class="sf-card-header">
                <h3 class="sf-card-title"><i class="bi bi-activity text-success"></i>Recent Activities</h3>
              </div>
              <div class="sf-card-body py-2" id="recentActivityList"></div>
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
