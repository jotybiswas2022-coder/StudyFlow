<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Exams · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="exams-page">
  <div class="app-shell" data-page="exams">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-mortarboard"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Prepare with <span class="gradient-text">confidence</span></h2>
                <p class="pl-hero-sub mb-0">Keep every exam date, countdown and location in one view.</p>
              </div>
            </div>
            <button class="btn btn-gradient pl-hero-btn" id="newExamBtn"><i class="bi bi-plus-lg"></i> Add Exam</button>
          </div>
        </section>

        <div class="row g-4">
          <!-- Exam list -->
          <div class="col-xl-7">
            <div class="glass-panel dash-panel h-100">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-secondary"><i class="bi bi-journal-bookmark"></i></span>
                  <div>
                    <h3>Exams</h3>
                    <p>Upcoming, past and all exam schedules</p>
                  </div>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="plan-tabs-wrap mb-3">
                  <ul class="nav plan-tabs" id="examTabs">
                    <li class="nav-item"><button class="nav-link active" data-scope="upcoming" type="button">Upcoming</button></li>
                    <li class="nav-item"><button class="nav-link" data-scope="past" type="button">Past History</button></li>
                    <li class="nav-item"><button class="nav-link" data-scope="all" type="button">All Exams</button></li>
                  </ul>
                </div>

                <div class="sf-toolbar exam-toolbar mb-3">
                  <div class="sf-search">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control" id="examSearch" placeholder="Search exams…" aria-label="Search exams">
                  </div>
                  <select class="form-select" id="examSubject" style="max-width:190px" aria-label="Filter by subject"><option value="">All subjects</option></select>
                  <button class="btn btn-soft-secondary btn-sm exam-date-clear d-none" id="examDateClear" type="button"><i class="bi bi-x-circle"></i> <span id="examDateLabel">Clear date</span></button>
                  <span class="badge rounded-pill bg-soft-primary ms-auto fs-13" id="examCount">0 exams</span>
                </div>

                <div id="examList"></div>
                <div id="examPagination" class="mt-3"></div>
              </div>
            </div>
          </div>

          <!-- Calendar + countdown -->
          <div class="col-xl-5">
            <div class="glass-panel dash-panel">
              <div class="dash-panel-head">
                <div class="dash-panel-title">
                  <span class="dp-icon tone-primary"><i class="bi bi-calendar2-week"></i></span>
                  <div>
                    <h3 id="examCalLabel">Month</h3>
                    <p>Exam days at a glance</p>
                  </div>
                </div>
                <div class="cal-nav">
                  <button class="btn btn-icon btn-sm cal-nav-btn" id="examCalPrev" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button>
                  <button class="btn btn-sm cal-nav-btn cal-today-btn" id="examCalToday">Today</button>
                  <button class="btn btn-icon btn-sm cal-nav-btn" id="examCalNext" aria-label="Next month"><i class="bi bi-chevron-right"></i></button>
                </div>
              </div>
              <div class="dash-panel-body">
                <div class="sf-calendar" id="examCalendar"></div>
                <div class="cal-legend">
                  <span><span class="subject-dot me-1" style="background:var(--sf-secondary)"></span>Exam day</span>
                  <span class="cal-legend-hint"><i class="bi bi-cursor"></i> Click a day to filter exams</span>
                </div>
              </div>
            </div>

            <!-- Next exam countdown card -->
            <div class="glass-panel dash-panel mt-4" id="nextExamCard"></div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- Exam modal -->
  <div class="modal fade" id="examModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <form id="examForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="examModalTitle"><i class="bi bi-mortarboard text-primary me-2"></i>Add Exam</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="examTitle">Exam title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="examTitle" name="title" maxlength="180" placeholder="e.g. Calculus Midterm Exam" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="examSubjectField">Subject</label>
                <select class="form-select" id="examSubjectField" name="subject_id"><option value="">No subject</option></select>
              </div>
              <div class="col-md-5">
                <label class="form-label" for="examDateField">Exam date <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="examDateField" name="exam_date" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="examTimeField">Exam time</label>
                <input type="time" class="form-control" id="examTimeField" name="exam_time">
              </div>
              <div class="col-md-3">
                <label class="form-label" for="examLocation">Location</label>
                <input type="text" class="form-control" id="examLocation" name="location" maxlength="180" placeholder="e.g. Hall A">
              </div>
              <div class="col-12">
                <label class="form-label" for="examDescription">Description</label>
                <textarea class="form-control" id="examDescription" name="description" rows="3" maxlength="3000" placeholder="Topics covered, rules, things to bring…"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="examSubmitBtn"><i class="bi bi-check-lg"></i> Save Exam</button>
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
  <script src="assets/js/exams.js"></script>
</body>
</html>
