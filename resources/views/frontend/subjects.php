<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Subjects · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css?v=2" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="subjects-page">
  <div class="app-shell" data-page="subjects">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-book"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Organise your <span class="gradient-text">courses</span></h2>
                <p class="pl-hero-sub mb-0">Group assignments, notes, exams and plans by subject color.</p>
              </div>
            </div>
            <button class="btn btn-gradient pl-hero-btn" id="newSubjectBtn"><i class="bi bi-plus-lg"></i> Add Subject</button>
          </div>
        </section>

        <!-- Search + count -->
        <section class="glass-panel subjects-search-panel mb-4">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="sf-search flex-grow-1">
              <i class="bi bi-search"></i>
              <input type="search" class="form-control" id="subjectSearch" placeholder="Search subjects by name or code…" aria-label="Search subjects">
            </div>
            <span class="badge rounded-pill bg-soft-primary fs-13" id="subjectCount">0 subjects</span>
          </div>
        </section>

        <!-- Subject cards (rendered by subjects.js) -->
        <div class="row g-4" id="subjectGrid"></div>

      </main>
    </div>
  </div>

  <!-- Subject form modal -->
  <div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="subjectForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="subjectModalTitle"><i class="bi bi-book text-primary me-2"></i>Add Subject</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <div class="row g-3">
              <div class="col-md-7">
                <label class="form-label" for="subjectName">Subject name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subjectName" name="name" maxlength="100" placeholder="e.g. Mathematics" required>
              </div>
              <div class="col-md-5">
                <label class="form-label" for="subjectCode">Subject code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subjectCode" name="code" maxlength="30" placeholder="e.g. MATH101" required>
              </div>
              <div class="col-12">
                <label class="form-label" for="subjectDescription">Description</label>
                <textarea class="form-control" id="subjectDescription" name="description" rows="3" maxlength="1000" placeholder="What does this subject cover?"></textarea>
              </div>
              <div class="col-12">
                <label class="form-label" for="subjectColor">Color <span class="text-danger">*</span></label>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <input type="color" class="form-control form-control-color" id="subjectColor" name="color" value="#6366F1" title="Choose subject color">
                  <div class="d-flex gap-2 flex-wrap" id="colorSwatches"></div>
                </div>
                <div class="form-text">This color marks the subject across the planner, charts and badges.</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="subjectSubmitBtn"><i class="bi bi-check-lg"></i> Save Subject</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Subject details modal -->
  <div class="modal fade" id="subjectViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="subjectViewTitle">Subject Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="subjectViewBody"></div>
        <div class="modal-footer justify-content-between">
          <span class="fs-12 text-muted" id="subjectViewMeta"></span>
          <div class="d-flex gap-2">
            <button class="btn btn-soft-primary" id="subjectViewEditBtn"><i class="bi bi-pencil"></i> Edit</button>
            <button class="btn btn-soft-danger" id="subjectViewDeleteBtn"><i class="bi bi-trash3"></i> Delete</button>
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
  <script src="assets/js/subjects.js"></script>
</body>
</html>
