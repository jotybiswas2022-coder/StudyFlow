/* Focusly admin panel: overview, users and contact messages */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const PER_PAGE = 10;

  const state = {
    userSearch: '',
    userRole: '',
    userPage: 1,
    contactSearch: '',
    contactPage: 1,
    users: [],
    currentUser: null
  };

  const el = (id) => document.getElementById(id);

  /* ---------- Overview stats ---------- */
  function statCard(icon, tone, label, value, sub) {
    return '<div class="adm-stat">' +
      '<span class="adm-stat-ico" style="background:' + tone + '"><i class="bi ' + icon + '"></i></span>' +
      '<div class="min-w-0"><div class="adm-stat-label">' + ui.escapeHtml(label) + '</div>' +
      '<div class="adm-stat-value">' + ui.escapeHtml(String(value)) + '</div>' +
      (sub ? '<div class="adm-stat-sub">' + ui.escapeHtml(sub) + '</div>' : '') + '</div></div>';
  }

  function renderStats(stats) {
    el('admStats').innerHTML =
      statCard('bi-people-fill', 'linear-gradient(135deg,#6366F1,#818CF8)', 'Total Users', stats.users, stats.new_users_7d + ' new in 7 days') +
      statCard('bi-shield-lock-fill', 'linear-gradient(135deg,#8B5CF6,#A78BFA)', 'Admins', stats.admins, 'is_admin = 1') +
      statCard('bi-journal-text', 'linear-gradient(135deg,#F59E0B,#FBBF24)', 'Assignments', stats.assignments, stats.subjects + ' subjects') +
      statCard('bi-mortarboard-fill', 'linear-gradient(135deg,#EF4444,#FB7185)', 'Exams', stats.exams, stats.study_plans + ' study plans') +
      statCard('bi-sticky-fill', 'linear-gradient(135deg,#10B981,#34D399)', 'Notes', stats.notes, 'across all users') +
      statCard('bi-stopwatch-fill', 'linear-gradient(135deg,#0EA5E9,#38BDF8)', 'Study Time', ui.formatHours(stats.study_minutes), stats.study_sessions + ' sessions') +
      statCard('bi-chat-dots-fill', 'linear-gradient(135deg,#EC4899,#F472B6)', 'Messages', stats.contacts, 'contact form inbox');
  }

  function renderTopStudents(list) {
    const wrap = el('admTopStudents');
    if (!list || !list.length) {
      wrap.innerHTML = ui.emptyState({ icon: 'bi-trophy', title: 'No study data yet', text: 'Completed focus sessions will show up here.' });
      return;
    }
    wrap.innerHTML = list.map((u, i) =>
      '<div class="adm-list-item">' +
      '<span class="adm-rank">' + (i + 1) + '</span>' +
      '<div class="adm-list-body"><div class="adm-list-title">' + ui.escapeHtml(u.name) + '</div>' +
      '<div class="adm-list-meta">' + ui.escapeHtml(u.email) + '</div></div>' +
      '<span class="badge bg-soft-primary text-primary align-self-center">' + ui.escapeHtml(ui.formatMinutes(u.study_minutes || 0)) + '</span>' +
      '</div>'
    ).join('');
  }

  async function loadOverview() {
    try {
      const res = await SF.api.get('/admin/overview');
      const d = res.data;
      renderStats(d.stats);
      renderTopStudents(d.top_students);
    } catch (e) {
      el('admStats').innerHTML = '<div class="glass-panel p-3">' + ui.errorState(e.message, 'admOverviewRetry') + '</div>';
      const retry = el('admOverviewRetry');
      if (retry) retry.addEventListener('click', loadOverview);
    }
  }

  /* ---------- Users ---------- */
  function renderUsers(data, meta) {
    state.users = data;
    const tbody = el('admUsersBody');
    if (!data.length) {
      tbody.innerHTML = '<tr><td colspan="6">' + ui.emptyState({ icon: 'bi-people', title: 'No users found', text: 'Try a different search or role filter.' }) + '</td></tr>';
      ui.renderPagination(el('admUsersPagination'), null, () => {});
      return;
    }

    tbody.innerHTML = data.map((u) => {
      const isSelf = state.currentUser && Number(u.id) === Number(state.currentUser.id);
      const role = u.is_admin
        ? '<span class="adm-role admin"><i class="bi bi-shield-lock-fill"></i>Admin</span>'
        : '<span class="adm-role student"><i class="bi bi-person"></i>Student</span>';
      const toggleLabel = u.is_admin ? 'Remove admin' : 'Make admin';
      const toggleIcon = u.is_admin ? 'bi-shield-x' : 'bi-shield-check';
      return '<tr data-user-id="' + u.id + '">' +
        '<td><div class="adm-user-cell">' + ui.avatarHtml(u, 'sf-avatar-sm') +
        '<div class="min-w-0"><div class="adm-user-name">' + ui.escapeHtml(u.name) + (isSelf ? ' <span class="text-muted fw-500">(you)</span>' : '') + '</div>' +
        '<div class="adm-user-mail">' + ui.escapeHtml(u.email) + '</div></div></div></td>' +
        '<td>' + role + '</td>' +
        '<td><div class="adm-mini-stats">' +
          '<span title="Subjects"><i class="bi bi-book"></i>' + u.subjects_count + '</span>' +
          '<span title="Assignments"><i class="bi bi-journal-text"></i>' + u.assignments_count + '</span>' +
          '<span title="Exams"><i class="bi bi-mortarboard"></i>' + u.exams_count + '</span>' +
          '<span title="Notes"><i class="bi bi-sticky"></i>' + u.notes_count + '</span>' +
        '</div></td>' +
        '<td class="text-nowrap fw-600">' + ui.escapeHtml(ui.formatMinutes(u.study_minutes || 0)) + '</td>' +
        '<td class="text-nowrap text-muted fs-13">' + ui.escapeHtml(ui.formatDate(u.created_at, { year: 'numeric', month: 'short', day: 'numeric' })) + '</td>' +
        '<td class="text-end"><div class="adm-actions">' +
          (isSelf ? '<span class="text-muted fs-12 align-self-center">—</span>' :
            '<button type="button" class="btn btn-soft-primary btn-sm adm-toggle-admin" data-id="' + u.id + '" title="' + toggleLabel + '"><i class="bi ' + toggleIcon + '"></i><span class="d-none d-xl-inline ms-1">' + toggleLabel + '</span></button>' +
            '<button type="button" class="btn btn-soft-danger btn-sm adm-delete-user" data-id="' + u.id + '" data-name="' + ui.escapeHtml(u.name) + '" title="Delete user"><i class="bi bi-trash3"></i></button>') +
        '</div></td></tr>';
    }).join('');

    ui.renderPagination(el('admUsersPagination'), meta, (p) => { state.userPage = p; loadUsers(); });
  }

  async function loadUsers() {
    const tbody = el('admUsersBody');
    tbody.innerHTML = '<tr><td colspan="6">' + ui.loadingState('Loading users…') + '</td></tr>';
    try {
      const res = await SF.api.get('/admin/users', {
        page: state.userPage,
        per_page: PER_PAGE,
        search: state.userSearch,
        role: state.userRole
      });
      renderUsers(res.data || [], res.meta);
    } catch (e) {
      tbody.innerHTML = '<tr><td colspan="6">' + ui.errorState(e.message, 'admUsersRetry') + '</td></tr>';
      const retry = el('admUsersRetry');
      if (retry) retry.addEventListener('click', loadUsers);
    }
  }

  async function onToggleAdmin(id) {
    const target = state.users.find((u) => Number(u.id) === Number(id));
    if (!target) return;
    const makeAdmin = !target.is_admin;
    const ok = await ui.confirmDialog({
      title: makeAdmin ? 'Make this user an admin?' : 'Remove admin access?',
      text: makeAdmin
        ? target.name + ' will be able to open the admin panel and manage users.'
        : target.name + ' will lose access to the admin panel.',
      confirmText: makeAdmin ? 'Make admin' : 'Remove admin',
      icon: makeAdmin ? 'bi-shield-check' : 'bi-shield-x'
    });
    if (!ok) return;
    try {
      await SF.api.patch('/admin/users/' + id + '/admin', { is_admin: makeAdmin });
      ui.toast(makeAdmin ? 'Admin access granted.' : 'Admin access removed.', 'success');
      await Promise.all([loadUsers(), loadOverview()]);
    } catch (e) {
      ui.toast(e.message, 'danger');
    }
  }

  async function onDeleteUser(id, name) {
    const ok = await ui.confirmDialog({
      title: 'Delete this user?',
      text: name + ' and all subjects, plans, assignments, exams, notes and study sessions will be permanently deleted.',
      confirmText: 'Delete user',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/admin/users/' + id);
      ui.toast('User deleted.', 'success');
      await Promise.all([loadUsers(), loadOverview()]);
    } catch (e) {
      ui.toast(e.message, 'danger');
    }
  }

  /* ---------- Contact messages ---------- */
  function renderContacts(data, meta) {
    const wrap = el('admContacts');
    if (!data.length) {
      wrap.innerHTML = ui.emptyState({ icon: 'bi-chat-dots', title: 'No messages', text: 'Messages from the contact form will appear here.' });
      ui.renderPagination(el('admContactsPagination'), null, () => {});
      return;
    }
    wrap.innerHTML = '<div class="adm-list">' + data.map((m) =>
      '<div class="adm-list-item" data-contact-id="' + m.id + '">' +
      '<div class="adm-list-body">' +
      '<div class="d-flex flex-wrap align-items-center gap-2 mb-1">' +
      '<span class="adm-list-title">' + ui.escapeHtml(m.name) + '</span>' +
      '<span class="text-muted fs-12">' + ui.escapeHtml(m.email) + '</span>' +
      '</div>' +
      '<div class="adm-list-text">' + ui.escapeHtml(m.message) + '</div>' +
      '<div class="adm-list-meta"><i class="bi bi-clock me-1"></i>' + ui.escapeHtml(ui.formatDateTime(m.created_at)) + '</div>' +
      '</div>' +
      '<button type="button" class="btn btn-soft-danger btn-sm adm-delete-contact" data-id="' + m.id + '" title="Delete message"><i class="bi bi-trash3"></i></button>' +
      '</div>'
    ).join('') + '</div>';
    ui.renderPagination(el('admContactsPagination'), meta, (p) => { state.contactPage = p; loadContacts(); });
  }

  async function loadContacts() {
    const wrap = el('admContacts');
    wrap.innerHTML = '<span class="sf-spinner text-primary" style="width:1.4rem;height:1.4rem;border-width:3px"></span>';
    try {
      const res = await SF.api.get('/admin/contacts', {
        page: state.contactPage,
        per_page: 8,
        search: state.contactSearch
      });
      renderContacts(res.data || [], res.meta);
    } catch (e) {
      wrap.innerHTML = ui.errorState(e.message, 'admContactsRetry');
      const retry = el('admContactsRetry');
      if (retry) retry.addEventListener('click', loadContacts);
    }
  }

  async function onDeleteContact(id) {
    const ok = await ui.confirmDialog({
      title: 'Delete this message?',
      text: 'This contact message will be permanently removed.',
      confirmText: 'Delete message',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/admin/contacts/' + id);
      ui.toast('Message deleted.', 'success');
      await Promise.all([loadContacts(), loadOverview()]);
    } catch (e) {
      ui.toast(e.message, 'danger');
    }
  }

  /* ---------- Events ---------- */
  function bindEvents() {
    let userTimer = null;
    el('admUserSearch').addEventListener('input', (e) => {
      clearTimeout(userTimer);
      const value = e.target.value.trim();
      userTimer = setTimeout(() => { state.userSearch = value; state.userPage = 1; loadUsers(); }, 300);
    });
    el('admUserRole').addEventListener('change', (e) => {
      state.userRole = e.target.value;
      state.userPage = 1;
      loadUsers();
    });
    el('admUserClear').addEventListener('click', () => {
      el('admUserSearch').value = '';
      el('admUserRole').value = '';
      state.userSearch = '';
      state.userRole = '';
      state.userPage = 1;
      loadUsers();
    });

    let contactTimer = null;
    el('admContactSearch').addEventListener('input', (e) => {
      clearTimeout(contactTimer);
      const value = e.target.value.trim();
      contactTimer = setTimeout(() => { state.contactSearch = value; state.contactPage = 1; loadContacts(); }, 300);
    });

    el('admRefresh').addEventListener('click', () => {
      loadOverview();
      loadUsers();
      loadContacts();
    });

    el('admUsersBody').addEventListener('click', (e) => {
      const toggle = e.target.closest('.adm-toggle-admin');
      if (toggle) { onToggleAdmin(toggle.dataset.id); return; }
      const del = e.target.closest('.adm-delete-user');
      if (del) { onDeleteUser(del.dataset.id, del.dataset.name); }
    });

    el('admContacts').addEventListener('click', (e) => {
      const del = e.target.closest('.adm-delete-contact');
      if (del) onDeleteContact(del.dataset.id);
    });
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'admin', 'Admin Panel', 'Manage users and site content');

    if (!user.is_admin) {
      el('adminRoot').classList.add('d-none');
      el('adminDenied').classList.remove('d-none');
      return;
    }

    state.currentUser = user;
    bindEvents();
    loadOverview();
    loadUsers();
    loadContacts();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
