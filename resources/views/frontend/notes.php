<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Notes · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body class="notes-page">
  <div class="app-shell" data-page="notes">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Hero -->
        <section class="glass-panel planner-hero mb-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative pl-hero-inner">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <span class="pl-hero-icon"><i class="bi bi-sticky"></i></span>
              <div class="min-w-0">
                <h2 class="pl-hero-title mb-1">Capture every <span class="gradient-text">idea</span></h2>
                <p class="pl-hero-sub mb-0">Keep formulas, summaries and key points organized by subject.</p>
              </div>
            </div>
            <button class="btn btn-gradient pl-hero-btn" id="newNoteBtn"><i class="bi bi-plus-lg"></i> New Note</button>
          </div>
        </section>

        <!-- Search + filters -->
        <section class="glass-panel notes-search-panel mb-4">
          <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="sf-search flex-grow-1">
              <i class="bi bi-search"></i>
              <input type="search" class="form-control" id="noteSearch" placeholder="Search notes by title or content…" aria-label="Search notes">
            </div>
            <select class="form-select" id="noteSubjectFilter" style="max-width:200px" aria-label="Filter by subject"><option value="">All subjects</option></select>
            <div class="form-check notes-pinned-check m-0">
              <input class="form-check-input" type="checkbox" id="notePinnedOnly">
              <label class="form-check-label fs-13 fw-600" for="notePinnedOnly"><i class="bi bi-pin-angle me-1"></i>Pinned only</label>
            </div>
            <span class="badge rounded-pill bg-soft-primary fs-13" id="noteCount">0 notes</span>
          </div>
        </section>

        <!-- Notes grid (rendered by notes.js) -->
        <div class="row g-4" id="notesGrid"></div>
        <div id="notesPagination" class="mt-4"></div>

      </main>
    </div>
  </div>

  <!-- Note editor modal -->
  <div class="modal fade" id="noteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <form id="noteForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="noteModalTitle"><i class="bi bi-sticky text-primary me-2"></i>New Note</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label class="form-label" for="noteTitle">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="noteTitle" name="title" maxlength="180" placeholder="e.g. Integration by Parts — Quick Guide" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="noteSubject">Subject</label>
                <select class="form-select" id="noteSubject" name="subject_id"><option value="">No subject</option></select>
              </div>
            </div>
            <div class="mb-1 d-flex justify-content-between align-items-center">
              <label class="form-label mb-0" for="noteContent">Content</label>
              <span class="fs-12 text-muted" id="noteCharCount">0 characters</span>
            </div>
            <textarea class="form-control note-editor" id="noteContent" name="content" maxlength="50000" placeholder="Write your notes here…"></textarea>
            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="notePinned" name="is_pinned">
                <label class="form-check-label" for="notePinned"><i class="bi bi-pin-angle me-1"></i>Pin this note</label>
              </div>
              <span class="fs-12 text-muted" id="noteMetaInfo"></span>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-soft-danger d-none" id="noteDeleteBtn"><i class="bi bi-trash3"></i> Delete</button>
            <div class="d-flex gap-2 ms-auto">
              <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" id="noteSubmitBtn"><i class="bi bi-check-lg"></i> Save Note</button>
            </div>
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
  <script src="assets/js/notes.js"></script>
</body>
</html>
