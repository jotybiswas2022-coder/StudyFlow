/* StudyFlow notifications page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const PER_PAGE = 10;

  const state = { filter: 'all', page: 1, items: [] };
  const el = (id) => document.getElementById(id);

  async function load() {
    const listEl = el('notifPageList');
    listEl.innerHTML = ui.loadingState('Loading notifications…');

    let res;
    try {
      res = await SF.api.get('/notifications', { filter: state.filter === 'unread' ? 'unread' : undefined, page: state.page, per_page: PER_PAGE });
    } catch (err) {
      listEl.innerHTML = ui.errorState(err.message, 'notifRetry');
      const retry = el('notifRetry');
      if (retry) retry.addEventListener('click', load);
      return;
    }

    state.items = res.data || [];
    const unread = res.unread_count || 0;
    el('unreadBadge').textContent = unread;
    SF.layout.renderBadge(unread);

    if (!state.items.length) {
      listEl.innerHTML = ui.emptyState({
        icon: 'bi-bell-slash',
        title: state.filter === 'unread' ? 'No unread notifications' : 'No notifications yet',
        text: state.filter === 'unread' ? 'You are all caught up. Great work!' : 'Reminders about assignment deadlines, exams, study plans and daily goals will appear here.'
      });
      el('notifPagination').innerHTML = '';
      return;
    }

    listEl.innerHTML = state.items.map((n) => {
      const t = ui.notificationType(n.type);
      return '<div class="notification-row ' + (n.is_read ? '' : 'unread') + '">' +
        '<span class="n-icon ' + t.color + '"><i class="' + t.icon + '"></i></span>' +
        '<div class="min-w-0 flex-grow-1">' +
        '<div class="d-flex align-items-center gap-2 flex-wrap"><span class="fw-700 fs-14">' + ui.escapeHtml(n.title) + '</span>' +
        (n.is_read ? '' : '<span class="sf-badge bg-soft-primary">New</span>') + '</div>' +
        '<div class="fs-13 text-muted mt-1">' + ui.escapeHtml(n.message) + '</div>' +
        '<div class="fs-12 text-muted mt-1"><i class="bi bi-clock me-1"></i>' + ui.relativeTime(n.created_at) + ' · ' + ui.formatDateTime(n.created_at) + '</div>' +
        '</div>' +
        '<div class="d-flex gap-1 flex-shrink-0">' +
        (n.is_read ? '' : '<button class="btn btn-icon btn-sm btn-soft-success" data-read="' + n.id + '" title="Mark as read"><i class="bi bi-check2"></i></button>') +
        '<button class="btn btn-icon btn-sm btn-soft-danger" data-del="' + n.id + '" title="Delete notification"><i class="bi bi-trash3"></i></button>' +
        '</div></div>';
    }).join('');

    listEl.querySelectorAll('[data-read]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        ui.setButtonLoading(btn, true, '');
        try {
          const res = await SF.api.post('/notifications/' + btn.dataset.read + '/read');
          SF.layout.renderBadge(res.data.unread_count);
          await load();
          SF.layout.loadNotifications();
        } catch (err) { ui.setButtonLoading(btn, false); ui.toast(err.message, 'danger'); }
      });
    });

    listEl.querySelectorAll('[data-del]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        ui.setButtonLoading(btn, true, '');
        try {
          const res = await SF.api.del('/notifications/' + btn.dataset.del);
          SF.layout.renderBadge(res.data.unread_count);
          ui.toast('Notification deleted.', 'success');
          if (state.items.length === 1 && state.page > 1) state.page--;
          await load();
          SF.layout.loadNotifications();
        } catch (err) { ui.setButtonLoading(btn, false); ui.toast(err.message, 'danger'); }
      });
    });

    ui.renderPagination(el('notifPagination'), res.meta, (p) => { state.page = p; load(); });
  }

  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'notifications', 'Notifications', 'Deadlines, exams, schedules and goal reminders');

    document.querySelectorAll('#notifTabs [data-filter]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.filter = btn.dataset.filter;
        state.page = 1;
        document.querySelectorAll('#notifTabs [data-filter]').forEach((b) => b.classList.toggle('active', b === btn));
        load();
      });
    });

    el('markAllBtn').addEventListener('click', async (e) => {
      const btn = e.currentTarget;
      ui.setButtonLoading(btn, true, 'Marking…');
      try {
        await SF.api.post('/notifications/read-all');
        SF.layout.renderBadge(0);
        ui.toast('All notifications marked as read.', 'success');
        await load();
        SF.layout.loadNotifications();
      } catch (err) { ui.toast(err.message, 'danger'); }
      finally { ui.setButtonLoading(btn, false); }
    });

    el('clearAllBtn').addEventListener('click', async () => {
      const ok = await ui.confirmDialog({
        title: 'Clear all notifications?',
        text: 'All notifications will be permanently deleted. New reminders will appear as deadlines approach.',
        confirmText: 'Clear all',
        danger: true
      });
      if (!ok) return;
      try {
        await SF.api.del('/notifications/clear');
        state.page = 1;
        SF.layout.renderBadge(0);
        ui.toast('All notifications cleared.', 'success');
        await load();
        SF.layout.loadNotifications();
      } catch (err) { ui.toast(err.message, 'danger'); }
    });

    await load();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
