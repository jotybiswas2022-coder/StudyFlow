<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Study Planner · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="planner-page">

  <div class="app-shell" data-page="planner">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-calendar2-week"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Shape your <span class="gradient-text">study week</span></h2>
                <p class="pl-hero-sub mb-0">Pick a day on the calendar, then add or update study blocks.</p>
              </div>
            </div>
            <button class="btn btn-gradient pl-hero-btn" id="newPlanBtn"><i class="bi bi-plus-lg"></i> New Study Plan</button>
          </div>
        </section>

        <div class="row g-4">
          <!-- Calendar -->
          <div class="col-xl-5">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-calendar3"></i></span>
                  <div>
                    <h3 id="calMonthLabel">Month</h3>
                    <p>Your monthly study calendar</p>
                  </div>
                </div>
                <div class="cal-nav">
                  <button class="btn btn-icon btn-sm cal-nav-btn" id="calPrev" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button>
                  <button class="btn btn-sm cal-nav-btn cal-today-btn" id="calToday">Today</button>
                  <button class="btn btn-icon btn-sm cal-nav-btn" id="calNext" aria-label="Next month"><i class="bi bi-chevron-right"></i></button>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="sf-calendar" id="calendarGrid"></div>
                <div class="cal-legend">
                  <span><span class="subject-dot me-1" style="background:var(--sf-primary)"></span>Study plan</span>
                  <span><span class="subject-dot me-1" style="background:var(--sf-success)"></span>Completed</span>
                  <span class="cal-legend-hint"><i class="bi bi-cursor"></i> Click a day to see its schedule</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Plans list -->
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-list-check"></i></span>
                  <div>
                    <h3>Study Plans</h3>
                    <p>Browse and manage your schedule</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="plan-tabs-wrap mb-3">
                  <ul class="nav plan-tabs" id="planTabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-tab="day" type="button">Day</button></li>
                    <li class="nav-item"><button class="nav-link" data-tab="week" type="button">Week</button></li>
                    <li class="nav-item"><button class="nav-link" data-tab="today" type="button">Today</button></li>
                    <li class="nav-item"><button class="nav-link" data-tab="upcoming" type="button">Upcoming</button></li>
                    <li class="nav-item"><button class="nav-link" data-tab="completed" type="button">Completed</button></li>
                  </ul>
                </div>

                <div class="sf-toolbar mb-3">
                  <div class="sf-search">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control" id="planSearch" placeholder="Search study plans…" aria-label="Search study plans">
                  </div>
                  <select class="form-select" id="planSubjectFilter" style="max-width:200px" aria-label="Filter by subject">
                    <option value="">All subjects</option>
                  </select>
                  <span class="badge rounded-pill bg-soft-primary ms-auto fs-13" id="planCount">0 plans</span>
                </div>

                <div class="plan-list-heading mb-2" id="planListHeading">Schedule</div>
                <div id="planList"><div id="planLoader"></div></div>
                <div id="planPagination" class="mt-3"></div>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- Plan modal -->
  <div class="modal fade" id="planModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <form id="planForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="planModalTitle"><i class="bi bi-calendar-plus text-primary me-2"></i>New Study Plan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <input type="hidden" name="id" id="planId">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="planTitle">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="planTitle" name="title" placeholder="e.g. Calculus revision" maxlength="150" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="planSubject">Subject</label>
                <select class="form-select" id="planSubject" name="subject_id">
                  <option value="">No subject</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="planDate">Study date <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="planDate" name="study_date" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="planStart">Start time <span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="planStart" name="start_time" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="planEnd">End time <span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="planEnd" name="end_time" required>
              </div>
              <div class="col-12">
                <label class="form-label" for="planDescription">Description</label>
                <textarea class="form-control" id="planDescription" name="description" rows="3" maxlength="2000" placeholder="What will you study in this session?"></textarea>
              </div>
              <div class="col-12 d-none" id="planCompletedWrap">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="planCompleted" name="is_completed">
                  <label class="form-check-label" for="planCompleted">Mark this study plan as completed</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="planSubmitBtn"><i class="bi bi-check-lg"></i> Save Study Plan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/config.js"></script>
  <script src="assets/js/api.js"></script>
  <script src="assets/js/ui.js"></script>
  <script src="assets/js/validation.js"></script>
  <script src="assets/js/auth.js"></script>
  <script src="assets/js/layout.js"></script>
  <script src="assets/js/planner.js"></script>
</body>
</html>
