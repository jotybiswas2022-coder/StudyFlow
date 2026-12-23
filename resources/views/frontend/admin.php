<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel · Focusly</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sf_theme') || 'light');</script>
  <style>
    .adm-hero { padding: 1.5rem 1.65rem; background: linear-gradient(135deg, rgba(99,102,241,.16), rgba(139,92,246,.06) 60%, transparent), var(--sf-surface); }
    .adm-pill { display: inline-flex; align-items: center; gap: .4rem; padding: .32rem .75rem; border-radius: 999px; background: rgba(99,102,241,.12); color: var(--sf-primary); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .adm-hero-title { font-size: clamp(1.5rem, 2.6vw, 2rem); margin: .65rem 0 .3rem; }
    .adm-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; }
    .adm-stat { display: flex; align-items: center; gap: .85rem; padding: 1.05rem 1.15rem; border-radius: 18px; background: var(--sf-surface); border: 1px solid var(--sf-border); box-shadow: var(--sf-shadow-sm); min-width: 0; transition: transform .2s ease, box-shadow .2s ease; }
    .adm-stat:hover { transform: translateY(-2px); box-shadow: var(--sf-shadow); }
    .adm-stat-ico { width: 44px; height: 44px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; color: #fff; flex-shrink: 0; box-shadow: 0 8px 18px rgba(15,23,42,.14); }
    .adm-stat-label { font-size: .74rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--sf-muted); }
    .adm-stat-value { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.5rem; font-weight: 700; line-height: 1.2; color: var(--sf-text); }
    .adm-stat-sub { font-size: .76rem; color: var(--sf-muted); }
    .adm-user-cell { display: flex; align-items: center; gap: .7rem; min-width: 0; }
    .adm-user-name { font-weight: 600; color: var(--sf-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .adm-user-mail { font-size: .78rem; color: var(--sf-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .adm-role { display: inline-flex; align-items: center; gap: .32rem; padding: .28rem .65rem; border-radius: 999px; font-size: .72rem; font-weight: 700; white-space: nowrap; }
    .adm-role.admin { background: rgba(99,102,241,.14); color: var(--sf-primary); }
    .adm-role.student { background: rgba(148,163,184,.16); color: var(--sf-muted); }
    .adm-mini-stats { display: flex; flex-wrap: wrap; gap: .35rem; }
    .adm-mini-stats span { display: inline-flex; align-items: center; gap: .28rem; padding: .2rem .5rem; border-radius: 8px; background: var(--sf-bg); border: 1px solid var(--sf-border); font-size: .72rem; font-weight: 600; color: var(--sf-muted); }
    .adm-actions { display: inline-flex; gap: .35rem; justify-content: flex-end; }
    .adm-list { display: flex; flex-direction: column; gap: .6rem; }
    .adm-list-item { display: flex; align-items: flex-start; gap: .7rem; padding: .75rem .85rem; border-radius: 13px; background: var(--sf-bg); border: 1px solid var(--sf-border); }
    .adm-list-item .adm-list-body { min-width: 0; flex-grow: 1; }
    .adm-list-title { font-weight: 600; font-size: .86rem; color: var(--sf-text); }
    .adm-list-text { font-size: .82rem; color: var(--sf-muted); overflow-wrap: anywhere; }
    .adm-list-meta { font-size: .72rem; color: var(--sf-muted); margin-top: .15rem; }
    .adm-rank { width: 26px; height: 26px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: .78rem; background: rgba(99,102,241,.12); color: var(--sf-primary); flex-shrink: 0; }
    .adm-denied { padding: 2.5rem 1.5rem; text-align: center; }
    .adm-denied .state-icon { width: 64px; height: 64px; border-radius: 18px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; background: rgba(239,68,68,.12); color: var(--sf-danger); margin-bottom: 1rem; }
    .action-btns { display: inline-flex; gap: .4rem; flex-wrap: wrap; }
    @media (max-width: 575.98px) {
      .adm-hero { padding: 1.15rem; }
      .adm-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .7rem; }
      .adm-stat { padding: .85rem; gap: .6rem; border-radius: 15px; }
      .adm-stat-ico { width: 36px; height: 36px; font-size: .95rem; border-radius: 10px; }
      .adm-stat-value { font-size: 1.2rem; }
      .adm-stat-label { font-size: .66rem; }
    }
  </style>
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

  <div class="app-shell" data-page="admin">
    <aside class="sf-sidebar" id="sfSidebar"></aside>
    <div class="sf-main">
      <header class="sf-topbar" id="sfTopbar"></header>
      <main class="sf-content dash-content">

        <!-- Admin content -->
        <div id="adminRoot">
          <section class="glass-panel adm-hero mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
              <div>
                <span class="adm-pill"><i class="bi bi-shield-lock-fill"></i>Admin Panel</span>
                <h2 class="adm-hero-title">Site Control Center</h2>
                <p class="text-muted mb-0">Manage users, admin roles and contact messages across Focusly.</p>
              </div>
              <button class="btn btn-soft-primary" id="admRefresh" type="button"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
            </div>
          </section>

          <section class="adm-stats mb-4" id="admStats" aria-label="Site statistics"></section>

          <!-- Users -->
          <section class="glass-panel dash-panel mb-4">
            <div class="dash-panel-head">
              <div class="dash-panel-title">
                <span class="dp-icon tone-primary"><i class="bi bi-people"></i></span>
                <div>
                  <h3>Users</h3>
                  <p>Promote admins, remove roles or delete accounts</p>
                </div>
              </div>
            </div>
            <div class="dash-panel-body">
              <div class="sf-toolbar mb-3">
                <div class="sf-search">
                  <i class="bi bi-search"></i>
                  <input type="search" class="form-control" id="admUserSearch" placeholder="Search by name or email…" aria-label="Search users">
                </div>
                <select class="form-select" id="admUserRole" style="max-width:170px" aria-label="Filter by role">
                  <option value="">All roles</option>
                  <option value="admin">Admins only</option>
                  <option value="student">Students only</option>
                </select>
                <button class="btn btn-soft-secondary btn-sm" id="admUserClear" type="button"><i class="bi bi-x-circle"></i> Clear</button>
              </div>
              <div class="sf-table-wrap">
                <table class="table table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th>User</th>
                      <th>Role</th>
                      <th>Activity</th>
                      <th>Study time</th>
                      <th>Joined</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="admUsersBody">
                    <tr><td colspan="6"></td></tr>
                  </tbody>
                </table>
              </div>
              <div id="admUsersPagination" class="mt-3"></div>
            </div>
          </section>

          <!-- Contacts + side lists -->
          <div class="row g-4">
            <div class="col-xl-7">
              <div class="glass-panel dash-panel h-100">
                <div class="dash-panel-head">
                  <div class="dash-panel-title">
                    <span class="dp-icon tone-info"><i class="bi bi-chat-dots"></i></span>
                    <div>
                      <h3>Contact Messages</h3>
                      <p>Messages sent from the public contact form</p>
                    </div>
                  </div>
                </div>
                <div class="dash-panel-body">
                  <div class="sf-toolbar mb-3">
                    <div class="sf-search">
                      <i class="bi bi-search"></i>
                      <input type="search" class="form-control" id="admContactSearch" placeholder="Search messages…" aria-label="Search messages">
                    </div>
                  </div>
                  <div id="admContacts"><span class="sf-spinner text-primary" style="width:1.4rem;height:1.4rem;border-width:3px"></span></div>
                  <div id="admContactsPagination" class="mt-3"></div>
                </div>
              </div>
            </div>
            <div class="col-xl-5">
              <div class="glass-panel dash-panel h-100">
                <div class="dash-panel-head">
                  <div class="dash-panel-title">
                    <span class="dp-icon tone-success"><i class="bi bi-trophy"></i></span>
                    <div>
                      <h3>Most Active Students</h3>
                      <p>Ranked by completed focus time</p>
                    </div>
                  </div>
                </div>
                <div class="dash-panel-body">
                  <div class="adm-list" id="admTopStudents"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Access denied for is_admin = 0 -->
        <div id="adminDenied" class="glass-panel adm-denied d-none">
          <div class="state-icon"><i class="bi bi-shield-x"></i></div>
          <h3 class="mb-2">Admin access only</h3>
          <p class="text-muted mb-4">Your account does not have admin permission (<code>is_admin = 0</code>). Ask an existing admin to give you access.</p>
          <a href="dashboard" class="btn btn-primary"><i class="bi bi-grid-1x2"></i> Back to Dashboard</a>
        </div>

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
  <script src="assets/js/admin.js"></script>
</body>
</html>
