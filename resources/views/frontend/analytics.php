<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Analytics · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css?v=2" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="analytics-page">
  <div class="app-shell" data-page="analytics">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-graph-up-arrow"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Your <span class="gradient-text">study analytics</span></h2>
                <p class="pl-hero-sub mb-0">Understand your study habits with real data.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Period toolbar -->
        <div class="glass-panel dash-panel mb-4">
          <div class="dash-panel-body d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <ul class="nav nav-tabs border-0" id="periodTabs">
              <li class="nav-item"><button class="nav-link active" data-period="week" type="button"><i class="bi bi-calendar-week me-1"></i>Weekly view</button></li>
              <li class="nav-item"><button class="nav-link" data-period="month" type="button"><i class="bi bi-calendar-month me-1"></i>Monthly view</button></li>
              <li class="nav-item"><button class="nav-link" data-period="custom" type="button"><i class="bi bi-calendar-range me-1"></i>Custom range</button></li>
            </ul>
            <div class="sf-toolbar">
              <div id="anchorWeekWrap" class="d-flex align-items-center gap-2">
                <label class="fs-13 fw-600 text-muted text-nowrap" for="anchorDate">Week ending</label>
                <input type="date" class="form-control" id="anchorDate" style="width:170px">
              </div>
              <div id="anchorMonthWrap" class="d-none d-flex align-items-center gap-2">
                <label class="fs-13 fw-600 text-muted text-nowrap" for="anchorMonth">Month</label>
                <input type="month" class="form-control" id="anchorMonth" style="width:170px">
              </div>
              <div id="customWrap" class="d-none d-flex align-items-center gap-2 flex-wrap">
                <label class="fs-13 fw-600 text-muted" for="customFrom">From</label>
                <input type="date" class="form-control" id="customFrom" style="width:160px">
                <label class="fs-13 fw-600 text-muted" for="customTo">To</label>
                <input type="date" class="form-control" id="customTo" style="width:160px">
              </div>
              <button class="btn btn-primary" id="applyFilterBtn"><i class="bi bi-funnel"></i> Apply</button>
            </div>
          </div>
        </div>

        <div id="analyticsError"></div>

        <!-- Range label -->
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="eyebrow mb-0">Report period</span>
          <span class="sf-badge bg-soft-primary" id="rangeLabel">—</span>
        </div>

        <!-- Summary cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-primary mb-2"><i class="bi bi-sun"></i></span>
              <div class="stat-label">Daily Study</div>
              <div class="stat-value" id="sumToday">—</div>
              <div class="stat-sub" id="sumGoal">&nbsp;</div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-info mb-2"><i class="bi bi-calendar-week"></i></span>
              <div class="stat-label">Weekly Study</div>
              <div class="stat-value" id="sumWeek">—</div>
              <div class="stat-sub">Last 7 days</div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-secondary mb-2"><i class="bi bi-calendar-month"></i></span>
              <div class="stat-label">Monthly Study</div>
              <div class="stat-value" id="sumMonth">—</div>
              <div class="stat-sub">Last 30 days</div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-success mb-2"><i class="bi bi-check2-circle"></i></span>
              <div class="stat-label">Completion Rate</div>
              <div class="stat-value" id="sumCompletion">—</div>
              <div class="stat-sub" id="sumCompletionSub">&nbsp;</div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-warning mb-2"><i class="bi bi-graph-up-arrow"></i></span>
              <div class="stat-label">Consistency</div>
              <div class="stat-value" id="sumConsistency">—</div>
              <div class="stat-sub" id="sumConsistencySub">&nbsp;</div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-4 col-xxl-2">
            <div class="glass-panel an-stat h-100">
              <span class="stat-icon bg-soft-danger mb-2"><i class="bi bi-fire"></i></span>
              <div class="stat-label">Study Streak</div>
              <div class="stat-value" id="sumStreak">—</div>
              <div class="stat-sub">Consecutive days</div>
            </div>
          </div>
        </div>

        <!-- Period insights -->
        <div class="row g-3 mb-4">
          <div class="col-md-3"><div class="glass-panel an-mini p-3 d-flex align-items-center gap-3"><span class="li-icon bg-soft-primary"><i class="bi bi-hourglass"></i></span><div><div class="fs-12 text-muted fw-600">Period Study Time</div><div class="fw-800 fs-5" id="sumPeriodMinutes">—</div></div></div></div>
          <div class="col-md-3"><div class="glass-panel an-mini p-3 d-flex align-items-center gap-3"><span class="li-icon bg-soft-success"><i class="bi bi-stopwatch"></i></span><div><div class="fs-12 text-muted fw-600">Sessions Completed</div><div class="fw-800 fs-5" id="sumSessions">—</div></div></div></div>
          <div class="col-md-3"><div class="glass-panel an-mini p-3 d-flex align-items-center gap-3"><span class="li-icon bg-soft-info"><i class="bi bi-bar-chart"></i></span><div><div class="fs-12 text-muted fw-600">Average Per Day</div><div class="fw-800 fs-5" id="sumAverage">—</div></div></div></div>
          <div class="col-md-3"><div class="glass-panel an-mini p-3 d-flex align-items-center gap-3"><span class="li-icon bg-soft-warning"><i class="bi bi-trophy"></i></span><div><div class="fs-12 text-muted fw-600">Best Day</div><div class="fw-800 fs-5" id="sumBestDay">—</div><div class="fs-12 text-muted" id="sumBestDaySub">&nbsp;</div></div></div></div>
        </div>

        <!-- Charts -->
        <div class="row g-4 mb-4">
          <div class="col-xl-8">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-graph-up"></i></span>
                  <div>
                    <h3>Productivity Trend</h3>
                    <p>Study minutes and assignments completed per day</p>
                  </div>
                </div>
                <span class="fs-12 text-muted">Study minutes and assignments completed per day</span>
              </div>
              <div class="dash-panel-body">
                <div class="chart-box"><canvas id="trendChart"></canvas></div>
              </div>
            </div>
          </div>
          <div class="col-xl-4">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-pie-chart"></i></span>
                  <div>
                    <h3>Assignment Status</h3>
                    <p>Completed, in progress, pending</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="chart-box"><canvas id="assignmentChart"></canvas></div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-xl-5">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-book"></i></span>
                  <div>
                    <h3>Subject-wise Study Time</h3>
                    <p>Where your time went</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="chart-box chart-sm"><canvas id="subjectChart"></canvas></div>
              </div>
            </div>
          </div>
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-success"><i class="bi bi-list-check"></i></span>
                  <div>
                    <h3>Study Time Breakdown</h3>
                    <p>By subject and priority</p>
                  </div>
                </div>
                <span class="fs-12 text-muted" id="subjectTotalLabel">&nbsp;</span>
              </div>
              <div class="dash-panel-body">
                <div id="subjectBreakdown"></div>
                <hr style="border-color:var(--sf-border)">
                <h6 class="fw-700 fs-14 mb-3"><i class="bi bi-flag me-1"></i>Assignments by Priority</h6>
                <div id="priorityBreakdown"></div>
              </div>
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
  <script src="assets/js/analytics.js"></script>
</body>
</html>
