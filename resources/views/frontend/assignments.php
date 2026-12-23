<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assignments · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="assignments-page">
  <div class="app-shell" data-page="assignments">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-journal-text"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Stay on top of every <span class="gradient-text">deadline</span></h2>
                <p class="pl-hero-sub mb-0">Track tasks, due dates and priorities in one clear view.</p>
              </div>
            </div>
            <button class="btn btn-gradient pl-hero-btn" id="newAsgBtn"><i class="bi bi-plus-lg"></i> Add Assignment</button>
          </div>
        </section>

        <!-- Assignments panel -->
        <section class="glass-panel dash-panel">
          <div class="dash-panel-head">
            <div class="dash-panel-title">
              <span class="dp-icon tone-primary"><i class="bi bi-funnel"></i></span>
              <div>
                <h3>All Assignments</h3>
                <p>Filter, sort and manage your tasks</p>
              </div>
            </div>
          </div>
          <div class="dash-panel-body">

            <div class="sf-toolbar asg-toolbar mb-3">
              <div class="sf-search">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="asgSearch" placeholder="Search assignments…" aria-label="Search assignments">
              </div>
              <select class="form-select" id="asgSubject" style="max-width:170px" aria-label="Filter by subject"><option value="">All subjects</option></select>
              <select class="form-select" id="asgPriority" style="max-width:150px" aria-label="Filter by priority">
                <option value="">All priorities</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
              </select>
              <select class="form-select" id="asgStatus" style="max-width:160px" aria-label="Filter by status">
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
              </select>
              <select class="form-select" id="asgSort" style="max-width:200px" aria-label="Sort assignments">
                <option value="due_date_asc">Deadline: soonest first</option>
                <option value="due_date_desc">Deadline: latest first</option>
                <option value="priority">Priority: high first</option>
                <option value="created_at_desc">Newest first</option>
                <option value="title_asc">Title: A–Z</option>
              </select>
              <div class="form-check asg-overdue-check m-0">
                <input class="form-check-input" type="checkbox" id="asgOverdue">
                <label class="form-check-label fs-13 fw-600" for="asgOverdue">Overdue only</label>
              </div>
              <button class="btn btn-soft-secondary btn-sm asg-clear-btn" id="asgClear" type="button" title="Clear filters"><i class="bi bi-x-circle"></i> Clear</button>
            </div>

            <div class="asg-summary-row mb-3">
              <span id="asgSummary">Loading…</span>
            </div>

            <div class="sf-table-wrap asg-table-wrap">
              <table class="table table-hover align-middle asg-table">
                <thead>
                  <tr>
                    <th>Assignment</th>
                    <th>Due date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="asgTableBody">
                  <tr><td colspan="5"></td></tr>
                </tbody>
              </table>
            </div>
            <div id="asgPagination" class="mt-3"></div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <!-- Assignment form modal -->
  <div class="modal fade" id="asgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <form id="asgForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="asgModalTitle"><i class="bi bi-journal-plus text-primary me-2"></i>Add Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="asgTitle">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="asgTitle" name="title" maxlength="180" placeholder="e.g. Calculus Problem Set 4" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="asgFormSubject">Subject</label>
                <select class="form-select" id="asgFormSubject" name="subject_id"><option value="">No subject</option></select>
              </div>
              <div class="col-md-5">
                <label class="form-label" for="asgDue">Due date &amp; time <span class="text-danger">*</span></label>
                <input type="datetime-local" class="form-control" id="asgDue" name="due_date" required>
              </div>
              <div class="col-md-3">
                <label class="form-label" for="asgFormPriority">Priority <span class="text-danger">*</span></label>
                <select class="form-select" id="asgFormPriority" name="priority" required>
                  <option value="low">Low</option>
                  <option value="medium" selected>Medium</option>
                  <option value="high">High</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="asgFormStatus">Status <span class="text-danger">*</span></label>
                <select class="form-select" id="asgFormStatus" name="status" required>
                  <option value="pending">Pending</option>
                  <option value="in_progress">In Progress</option>
                  <option value="completed">Completed</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="asgDescription">Description</label>
                <textarea class="form-control" id="asgDescription" name="description" rows="3" maxlength="5000" placeholder="Details, requirements, page numbers…"></textarea>
              </div>
              <div class="col-12">
                <label class="form-label" for="asgAttachment">Attachment <span class="text-muted fw-400">(optional)</span></label>
                <input type="file" class="form-control" id="asgAttachment" name="attachment" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip,.jpg,.jpeg,.png">
                <div class="form-text">PDF, Word, PowerPoint, TXT, ZIP, JPG or PNG. Maximum 5 MB.</div>
                <div class="mt-2 d-none" id="asgExistingAttachment"></div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="asgSubmitBtn"><i class="bi bi-check-lg"></i> Save Assignment</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Assignment details modal -->
  <div class="modal fade" id="asgViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-journal-text text-primary me-2"></i>Assignment Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="asgViewBody"></div>
        <div class="modal-footer justify-content-between flex-wrap gap-2">
          <div class="d-flex gap-2 flex-wrap" id="asgViewStatusBtns"></div>
          <div class="d-flex gap-2">
            <button class="btn btn-soft-primary" id="asgViewEditBtn"><i class="bi bi-pencil"></i> Edit</button>
            <button class="btn btn-soft-danger" id="asgViewDeleteBtn"><i class="bi bi-trash3"></i> Delete</button>
          </div>
        </div>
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
  <script src="assets/js/assignments.js"></script>
</body>
</html>
