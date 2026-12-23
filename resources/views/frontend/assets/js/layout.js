/* Focusly app layout: sidebar, topbar, theme, notification dropdown, logout */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;

  const NAV = [
    { group: 'Main' },
    { id: 'dashboard', label: 'Dashboard', icon: 'bi-grid-1x2', href: 'dashboard' },
    { id: 'planner', label: 'Study Planner', icon: 'bi-calendar3', href: 'planner' },
    { id: 'assignments', label: 'Assignments', icon: 'bi-journal-text', href: 'assignments' },
    { id: 'exams', label: 'Exams', icon: 'bi-mortarboard', href: 'exams' },
    { id: 'subjects', label: 'Subjects', icon: 'bi-book', href: 'subjects' },
    { id: 'notes', label: 'Notes', icon: 'bi-sticky', href: 'notes' },
    { group: 'Focus & Insights' },
    { id: 'pomodoro', label: 'Pomodoro Timer', icon: 'bi-stopwatch', href: 'pomodoro' },
    { id: 'analytics', label: 'Analytics', icon: 'bi-bar-chart-line', href: 'analytics' },
    { id: 'notifications', label: 'Notifications', icon: 'bi-bell', href: 'notifications', badge: 'notif' },
    { group: 'Account' },
    { id: 'profile', label: 'Profile', icon: 'bi-person-circle', href: 'profile' },
    { id: 'settings', label: 'Settings', icon: 'bi-gear', href: 'settings' },
    { group: 'Admin', adminOnly: true },
    { id: 'admin', label: 'Admin Panel', icon: 'bi-shield-lock', href: 'admin', adminOnly: true }
  ];

  let currentUser = null;

  function buildSidebar(active, user) {
    let links = '';
    const isAdmin = !!(user && user.is_admin);
    NAV.forEach((item) => {
      if (item.adminOnly && !isAdmin) return;
      if (item.group) { links += '<div class="sf-nav-label">' + item.group + '</div>'; return; }
      links += '<a class="sf-nav-link ' + (item.id === active ? 'active' : '') + '" href="' + item.href + '">' +
        '<span class="nav-ico"><i class="bi ' + item.icon + '"></i></span><span class="nav-text text-truncate">' + item.label + '</span>' +
        (item.badge ? '<span class="nav-badge d-none" id="navNotifBadge">0</span>' : '') + '</a>';
    });

    const goal = (user && user.daily_study_goal_minutes) || 60;
    return '<div class="sf-sidebar-brand">' +
      '<a class="sf-brand-link" href="/" title="Go to home page" aria-label="Focusly home">' +
      '<span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>' +
      '<span class="sf-brand-copy"><span class="brand-text">Focusly</span><span class="brand-tag">Plan. Study. Achieve.</span></span>' +
      '</a>' +
      '<button class="btn btn-icon btn-sm btn-soft-secondary ms-auto d-lg-none" id="sidebarClose" aria-label="Close menu"><i class="bi bi-x-lg"></i></button>' +
      '</div>' +
      '<nav class="sf-nav" aria-label="Main navigation">' + links + '</nav>' +
      '<div class="sf-sidebar-footer">' +
      '<div class="goal-mini">' +
      '<div class="goal-mini-head"><span class="goal-mini-icon"><i class="bi bi-bullseye"></i></span>' +
      '<span class="goal-mini-title">Daily Goal</span>' +
      '<span class="goal-mini-value" id="sidebarGoalText">0 / ' + goal + 'm</span></div>' +
      '<div class="goal-mini-track"><div class="goal-mini-fill" id="sidebarGoalBar" style="width:0%"></div></div>' +
      '</div></div>';
  }

  function buildTopbar(title, subtitle, icon, user) {
    const isAdmin = !!(user && user.is_admin);
    return '<div class="d-flex align-items-center gap-2 min-w-0">' +
      '<button class="btn btn-icon topbar-btn d-lg-none" id="sidebarToggle" aria-label="Open menu"><i class="bi bi-list"></i></button>' +
      '<span class="topbar-icon d-none d-sm-inline-flex"><i class="bi ' + (icon || 'bi-grid-1x2') + '"></i></span>' +
      '<div class="min-w-0"><h1 class="page-title text-truncate-1">' + ui.escapeHtml(title) + '</h1>' +
      (subtitle ? '<p class="page-subtitle text-truncate-1">' + ui.escapeHtml(subtitle) + '</p>' : '') + '</div>' +
      '</div>' +
      '<div class="d-flex align-items-center gap-2">' +
      '<button class="btn btn-icon topbar-btn" id="themeToggle" title="Toggle light/dark mode" aria-label="Toggle theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>' +
      '<div class="dropdown">' +
      '<button class="btn btn-icon topbar-btn notif-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifications" id="notifBell">' +
      '<i class="bi bi-bell"></i><span class="notif-count d-none" id="notifCount">0</span></button>' +
      '<div class="dropdown-menu dropdown-menu-end notif-dropdown">' +
      '<div class="notif-head"><strong class="fs-14">Notifications</strong>' +
      '<button class="btn btn-link btn-sm p-0 text-decoration-none fs-12 fw-600" id="markAllReadTop">Mark all read</button></div>' +
      '<div class="notif-list" id="notifDropdownList">' + ui.loadingState('Loading…') + '</div>' +
      '<div class="p-2 border-top text-center"><a href="notifications" class="btn btn-soft-primary btn-sm w-100">View all notifications</a></div>' +
      '</div></div>' +
      '<div class="dropdown">' +
      '<button class="btn topbar-btn topbar-user d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu" id="userMenuBtn">' +
      '<span id="topbarAvatar"></span><span class="d-none d-md-inline fs-13 fw-600 text-truncate" style="max-width:130px" id="topbarUserName">Student</span>' +
      '<i class="bi bi-chevron-down fs-12 text-muted"></i></button>' +
      '<ul class="dropdown-menu dropdown-menu-end" style="min-width:220px">' +
      '<li class="px-3 py-2"><div class="fw-700 fs-14 text-truncate" id="menuUserName">Student</div><div class="fs-12 text-muted text-truncate" id="menuUserEmail"></div></li>' +
      '<li><hr class="dropdown-divider"></li>' +
      '<li><a class="dropdown-item" href="profile"><i class="bi bi-person me-2"></i>My Profile</a></li>' +
      '<li><a class="dropdown-item" href="settings"><i class="bi bi-gear me-2"></i>Settings</a></li>' +
      '<li><a class="dropdown-item" href="analytics"><i class="bi bi-bar-chart-line me-2"></i>Analytics</a></li>' +
      (isAdmin ? '<li><a class="dropdown-item" href="admin"><i class="bi bi-shield-lock me-2"></i>Admin Panel</a></li>' : '') +
      '<li><hr class="dropdown-divider"></li>' +
      '<li><a class="dropdown-item text-danger" href="#" id="logoutBtn"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>' +
      '</ul></div></div>';
  }

  function closeSidebar() {
    const sb = document.getElementById('sfSidebar');
    const bd = document.getElementById('sfSidebarBackdrop');
    if (sb) sb.classList.remove('show');
    if (bd) bd.classList.remove('show');
  }

  function renderBadge(count) {
    const bellCount = document.getElementById('notifCount');
    const navBadge = document.getElementById('navNotifBadge');
    if (bellCount) {
      bellCount.textContent = count > 99 ? '99+' : count;
      bellCount.classList.toggle('d-none', !count);
    }
    if (navBadge) {
      navBadge.textContent = count > 99 ? '99+' : count;
      navBadge.classList.toggle('d-none', !count);
    }
  }

  function renderNotifList(items) {
    const listEl = document.getElementById('notifDropdownList');
    if (!listEl) return;
    if (!items || !items.length) {
      listEl.innerHTML = '<div class="p-4 text-center text-muted fs-13"><i class="bi bi-bell-slash fs-4 d-block mb-2"></i>No notifications yet</div>';
      return;
    }
    listEl.innerHTML = items.slice(0, 8).map((n) => {
      const t = ui.notificationType(n.type);
      return '<div class="notif-item ' + (n.is_read ? '' : 'unread') + '" data-id="' + n.id + '">' +
        '<span class="notif-icon ' + t.color + '"><i class="' + t.icon + '"></i></span>' +
        '<div class="min-w-0 flex-grow-1"><div class="notif-text fw-600">' + ui.escapeHtml(n.title) + '</div>' +
        '<div class="notif-text text-muted">' + ui.escapeHtml(n.message) + '</div>' +
        '<div class="notif-time mt-1">' + ui.relativeTime(n.created_at) + '</div></div></div>';
    }).join('');
    listEl.querySelectorAll('.notif-item').forEach((el) => {
      el.addEventListener('click', async () => {
        try {
          await SF.api.post('/notifications/' + el.dataset.id + '/read');
          location.href = 'notifications';
        } catch (e) { ui.toast(e.message, 'danger'); }
      });
    });
  }

  async function loadNotifications() {
    try {
      const res = await SF.api.get('/notifications/unread-count');
      renderBadge(res.data.unread_count || 0);
    } catch (e) { /* silent */ }
    try {
      const res = await SF.api.get('/notifications', { per_page: 8 });
      const items = Array.isArray(res.data) ? res.data : ((res.data && res.data.items) || []);
      renderNotifList(items);
    } catch (e) {
      const listEl = document.getElementById('notifDropdownList');
      if (listEl) listEl.innerHTML = '<div class="p-4 text-center text-muted fs-13">Could not load notifications.</div>';
    }
  }

  async function refreshProfile() {
    try {
      const res = await SF.api.get('/user');
      currentUser = res.data;
      SF.auth.setUser(currentUser);
      applyUser(currentUser);
    } catch (e) { /* silent */ }
  }

  function applyUser(user) {
    currentUser = user;
    const topbarAvatar = document.getElementById('topbarAvatar');
    if (topbarAvatar) topbarAvatar.innerHTML = ui.avatarHtml(user, 'sf-avatar-sm');
    const nameEls = ['topbarUserName', 'menuUserName'];
    nameEls.forEach((id) => { const el = document.getElementById(id); if (el) el.textContent = user.name || 'Student'; });
    const emailEl = document.getElementById('menuUserEmail');
    if (emailEl) emailEl.textContent = user.email || '';
    ui.applyTheme(localStorage.getItem(window.SF_CONFIG.STORAGE_THEME) || 'light');
  }

  /* Sidebar daily goal progress (from dashboard stats when available) */
  function setGoalProgress(minutes, goal) {
    const bar = document.getElementById('sidebarGoalBar');
    const text = document.getElementById('sidebarGoalText');
    if (!bar || !text) return;
    goal = goal || (currentUser && currentUser.daily_study_goal_minutes) || 60;
    const pct = Math.min(100, Math.round((minutes / goal) * 100));
    bar.style.width = pct + '%';
    text.textContent = Math.round(minutes) + ' / ' + goal + 'm';
  }

  function init(user, activeId, title, subtitle) {
    currentUser = user;

    const sidebar = document.getElementById('sfSidebar');
    const topbar = document.getElementById('sfTopbar');
    if (sidebar) sidebar.innerHTML = buildSidebar(activeId, user);
    const activeItem = NAV.find((item) => item.id === activeId);
    if (topbar) topbar.innerHTML = buildTopbar(title, subtitle, activeItem && activeItem.icon, user);

    // Backdrop for mobile
    let backdrop = document.getElementById('sfSidebarBackdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.id = 'sfSidebarBackdrop';
      backdrop.className = 'sf-sidebar-backdrop';
      document.body.appendChild(backdrop);
      backdrop.addEventListener('click', closeSidebar);
    }
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) {
      toggle.addEventListener('click', () => {
        document.getElementById('sfSidebar').classList.add('show');
        backdrop.classList.add('show');
      });
    }
    const closeBtn = document.getElementById('sidebarClose');
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);

    // Theme
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) themeToggle.addEventListener('click', ui.toggleTheme);
    document.querySelectorAll('[data-theme-icon]').forEach((el) => {
      el.className = 'bi ' + (ui.currentTheme() === 'dark' ? 'bi-sun' : 'bi-moon-stars');
    });

    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) logoutBtn.addEventListener('click', (e) => { e.preventDefault(); SF.auth.logout(); });

    // Mark all read from topbar dropdown
    const markAll = document.getElementById('markAllReadTop');
    if (markAll) {
      markAll.addEventListener('click', async () => {
        try {
          await SF.api.post('/notifications/read-all');
          renderBadge(0);
          loadNotifications();
          document.dispatchEvent(new CustomEvent('sf:notifications-changed'));
          ui.toast('All notifications marked as read.', 'success');
        } catch (e) { ui.toast(e.message, 'danger'); }
      });
    }

    applyUser(user);
    loadNotifications();

    // Auto refresh notification counter every 60s
    setInterval(loadNotifications, 60000);
  }

  SF.layout = { init, refreshProfile, applyUser, loadNotifications, renderBadge, setGoalProgress, getUser: () => currentUser };
})();
