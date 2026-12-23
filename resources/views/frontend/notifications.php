<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Notifications · StudyFlow</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
</head>
<body>
  <div class="app-shell" data-page="notifications">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content">

        <div class="sf-card">
          <div class="sf-card-header">
            <ul class="nav nav-tabs border-0" id="notifTabs">
              <li class="nav-item"><button class="nav-link active" data-filter="all" type="button">All Notifications</button></li>
              <li class="nav-item"><button class="nav-link" data-filter="unread" type="button">Unread <span class="sf-badge bg-soft-danger ms-1" id="unreadBadge">0</span></button></li>
            </ul>
            <div class="d-flex gap-2 flex-wrap">
              <button class="btn btn-soft-primary btn-sm" id="markAllBtn"><i class="bi bi-check2-all"></i> Mark all as read</button>
              <button class="btn btn-soft-danger btn-sm" id="clearAllBtn"><i class="bi bi-trash3"></i> Clear all</button>
            </div>
          </div>
          <div id="notifPageList"></div>
        </div>
        <div id="notifPagination" class="mt-4"></div>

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
  <script src="assets/js/notifications.js"></script>
</body>
</html>
