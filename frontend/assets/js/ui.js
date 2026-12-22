/* StudyFlow UI utilities: toasts, formatters, icons, loading and empty states */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};

  const ICONS = {
    assignment: 'bi-journal-text',
    assignment_overdue: 'bi-exclamation-circle',
    exam: 'bi-mortarboard',
    study_plan: 'bi-calendar-check',
    daily_goal: 'bi-bullseye',
    goal_reached: 'bi-trophy',
    general: 'bi-bell'
  };

  const COLORS = {
    assignment: 'bg-soft-primary',
    assignment_overdue: 'bg-soft-danger',
    exam: 'bg-soft-secondary',
    study_plan: 'bg-soft-info',
    daily_goal: 'bg-soft-warning',
    goal_reached: 'bg-soft-success',
    general: 'bg-soft-primary'
  };

  /* ---------- Toast notifications ---------- */
  function toastContainer() {
    let el = document.getElementById('sfToastContainer');
    if (!el) {
      el = document.createElement('div');
      el.id = 'sfToastContainer';
      el.className = 'sf-toast-container';
      document.body.appendChild(el);
    }
    return el;
  }

  function toast(message, type, timeout) {
    type = type || 'info';
    const icons = { success: 'bi-check-circle-fill', danger: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill', info: 'bi-info-circle-fill' };
    const el = document.createElement('div');
    el.className = 'sf-toast ' + type;
    el.setAttribute('role', 'alert');
    el.innerHTML = '<i class="bi ' + (icons[type] || icons.info) + '"></i><div class="flex-grow-1">' + escapeHtml(message) + '</div>' +
      '<button type="button" class="btn-close btn-close-sm ms-1" aria-label="Close"></button>';
    el.querySelector('.btn-close').addEventListener('click', () => remove());
    function remove() {
      el.classList.add('hide');
      setTimeout(() => el.remove(), 200);
    }
    toastContainer().appendChild(el);
    setTimeout(remove, timeout || 4000);
  }

  /* ---------- Escaping ---------- */
  function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function nl2br(value) {
    return escapeHtml(value).replace(/\n/g, '<br>');
  }

  /* ---------- Date & time formatting ---------- */
  function parseDate(value) {
    if (!value) return null;
    if (value instanceof Date) return value;
    // Treat plain date strings (YYYY-MM-DD) as local dates to avoid timezone shift
    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
      const parts = value.split('-').map(Number);
      return new Date(parts[0], parts[1] - 1, parts[2]);
    }
    const d = new Date(value);
    return isNaN(d.getTime()) ? null : d;
  }

  function toDateInput(date) {
    const d = date instanceof Date ? date : parseDate(date);
    if (!d) return '';
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return d.getFullYear() + '-' + m + '-' + day;
  }

  function formatDate(value, options) {
    const d = parseDate(value);
    if (!d) return '—';
    return d.toLocaleDateString('en-US', options || { month: 'short', day: 'numeric', year: 'numeric' });
  }

  function formatDateTime(value) {
    const d = parseDate(value);
    if (!d) return '—';
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ' · ' +
      d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
  }

  function formatTime(value) {
    if (!value) return '—';
    // Accepts "HH:MM" or "HH:MM:SS"
    const parts = String(value).split(':');
    const h = parseInt(parts[0], 10), m = parseInt(parts[1], 10);
    if (isNaN(h) || isNaN(m)) return value;
    const ampm = h >= 12 ? 'PM' : 'AM';
    const hh = h % 12 === 0 ? 12 : h % 12;
    return hh + ':' + String(m).padStart(2, '0') + ' ' + ampm;
  }

  function formatDateLong(value) {
    const d = parseDate(value);
    if (!d) return '';
    return d.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
  }

  function relativeTime(value) {
    const d = parseDate(value);
    if (!d) return '';
    const diff = Date.now() - d.getTime();
    const mins = Math.round(diff / 60000);
    if (mins < 1) return 'just now';
    if (mins < 60) return mins + 'm ago';
    const hours = Math.round(mins / 60);
    if (hours < 24) return hours + 'h ago';
    const days = Math.round(hours / 24);
    if (days < 30) return days + 'd ago';
    return formatDate(d);
  }

  function daysUntil(value) {
    const d = parseDate(value);
    if (!d) return null;
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const target = new Date(d.getFullYear(), d.getMonth(), d.getDate());
    return Math.round((target - today) / 86400000);
  }

  function countdownText(dateValue) {
    const d = parseDate(dateValue);
    if (!d) return '';
    let diff = d.getTime() - Date.now();
    if (diff <= 0) return 'Started';
    const days = Math.floor(diff / 86400000);
    diff -= days * 86400000;
    const hours = Math.floor(diff / 3600000);
    diff -= hours * 3600000;
    const mins = Math.floor(diff / 60000);
    if (days > 0) return days + 'd ' + hours + 'h';
    if (hours > 0) return hours + 'h ' + mins + 'm';
    return mins + 'm';
  }

  function formatMinutes(mins) {
    mins = Math.round(Number(mins) || 0);
    if (mins < 60) return mins + ' min';
    const h = Math.floor(mins / 60);
    const m = mins % 60;
    return m ? h + 'h ' + m + 'm' : h + 'h';
  }

  function formatHours(mins) {
    return (Math.round((Number(mins) || 0) / 6) / 10).toFixed(1) + 'h';
  }

  function initials(name) {
    if (!name) return '?';
    return name.trim().split(/\s+/).slice(0, 2).map((s) => s.charAt(0).toUpperCase()).join('');
  }

  /* ---------- Domain label helpers ---------- */
  function titleCase(str) {
    if (!str) return '';
    return String(str).replace(/[_-]+/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
  }

  function priorityBadge(p) {
    return '<span class="sf-badge badge-priority-' + escapeHtml(p) + '"><i class="bi ' +
      (p === 'high' ? 'bi-arrow-up-circle' : p === 'medium' ? 'bi-dash-circle' : 'bi-arrow-down-circle') +
      '"></i>' + titleCase(p) + '</span>';
  }

  function statusBadge(s) {
    const icons = { pending: 'bi-hourglass-split', in_progress: 'bi-play-circle', completed: 'bi-check-circle' };
    return '<span class="sf-badge badge-status-' + escapeHtml(s) + '"><i class="bi ' + (icons[s] || 'bi-circle') + '"></i>' + titleCase(s) + '</span>';
  }

  function subjectChip(subject) {
    if (!subject) return '<span class="subject-chip">No subject</span>';
    const color = subject.color || '#6366F1';
    return '<span class="subject-chip"><span class="subject-dot" style="background:' + escapeHtml(color) + '"></span>' + escapeHtml(subject.name) + '</span>';
  }

  function notificationType(type) {
    return {
      icon: 'bi ' + (ICONS[type] || ICONS.general),
      color: COLORS[type] || COLORS.general
    };
  }

  /* ---------- HTML state blocks ---------- */
  function emptyState(opts) {
    opts = opts || {};
    return '<div class="sf-state">' +
      '<div class="state-icon"><i class="bi ' + (opts.icon || 'bi-inbox') + '"></i></div>' +
      '<h6>' + escapeHtml(opts.title || 'Nothing here yet') + '</h6>' +
      '<p>' + escapeHtml(opts.text || '') + '</p>' +
      (opts.action ? '<div class="mt-3">' + opts.action + '</div>' : '') +
      '</div>';
  }

  function errorState(message, retryId) {
    return '<div class="sf-state">' +
      '<div class="state-icon text-danger bg-soft-danger"><i class="bi bi-wifi-off"></i></div>' +
      '<h6>Something went wrong</h6>' +
      '<p>' + escapeHtml(message || 'Could not load data. Please try again.') + '</p>' +
      (retryId ? '<div class="mt-3"><button class="btn btn-soft-primary btn-sm" id="' + retryId + '"><i class="bi bi-arrow-clockwise"></i> Retry</button></div>' : '') +
      '</div>';
  }

  function loadingState(text) {
    return '<div class="sf-state"><span class="sf-spinner text-primary" style="width:1.6rem;height:1.6rem;border-width:3px"></span>' +
      '<p class="mt-3">' + escapeHtml(text || 'Loading…') + '</p></div>';
  }

  /* ---------- Buttons loading ---------- */
  function setButtonLoading(btn, loading, loadingText) {
    if (!btn) return;
    if (loading) {
      if (!btn.dataset.originalHtml) btn.dataset.originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="sf-spinner"></span> ' + escapeHtml(loadingText || 'Please wait…');
    } else {
      btn.disabled = false;
      if (btn.dataset.originalHtml) btn.innerHTML = btn.dataset.originalHtml;
    }
  }

  /* ---------- Validation error display ---------- */
  function clearFormErrors(form) {
    if (!form) return;
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback[data-client]').forEach((el) => el.remove());
    const alertEl = form.querySelector('.form-alert');
    if (alertEl) { alertEl.classList.add('d-none'); alertEl.innerHTML = ''; }
  }

  function showFormErrors(form, error) {
    if (!form) return;
    clearFormErrors(form);
    const errors = (error && error.errors) || {};
    const firstKey = Object.keys(errors)[0];
    let shownGeneral = false;
    Object.keys(errors).forEach((field) => {
      const input = form.querySelector('[name="' + field + '"]');
      if (input) {
        input.classList.add('is-invalid');
        const fb = document.createElement('div');
        fb.className = 'invalid-feedback d-block';
        fb.setAttribute('data-client', '1');
        fb.textContent = errors[field][0];
        input.insertAdjacentElement('afterend', fb);
      } else {
        shownGeneral = true;
      }
    });
    const alertEl = form.querySelector('.form-alert');
    if (alertEl && (shownGeneral || !firstKey)) {
      alertEl.classList.remove('d-none');
      alertEl.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>' + escapeHtml(error.message || 'Please check the form.');
    } else if (alertEl && error && error.status === 0) {
      alertEl.classList.remove('d-none');
      alertEl.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>' + escapeHtml(error.message);
    }
  }

  /* ---------- Confirm modal ---------- */
  function confirmDialog(opts) {
    opts = opts || {};
    return new Promise((resolve) => {
      const modalEl = document.createElement('div');
      modalEl.className = 'modal fade';
      modalEl.tabIndex = -1;
      modalEl.innerHTML = '<div class="modal-dialog modal-dialog-centered modal-sm" style="max-width:420px">' +
        '<div class="modal-content">' +
        '<div class="modal-body text-center p-4">' +
        '<div class="state-icon ' + (opts.danger ? 'bg-soft-danger text-danger' : 'bg-soft-primary text-primary') + '" style="width:56px;height:56px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:1rem"><i class="bi ' + (opts.icon || (opts.danger ? 'bi-trash3' : 'bi-question-circle')) + '"></i></div>' +
        '<h5 class="fw-700 mb-2">' + escapeHtml(opts.title || 'Are you sure?') + '</h5>' +
        '<p class="text-muted fs-14 mb-4">' + escapeHtml(opts.text || 'This action cannot be undone.') + '</p>' +
        '<div class="d-flex gap-2 justify-content-center">' +
        '<button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">' + escapeHtml(opts.cancelText || 'Cancel') + '</button>' +
        '<button type="button" class="btn ' + (opts.danger ? 'btn-danger' : 'btn-primary') + '" id="sfConfirmOk">' + escapeHtml(opts.confirmText || 'Confirm') + '</button>' +
        '</div></div></div></div>';
      document.body.appendChild(modalEl);
      const modal = new bootstrap.Modal(modalEl);
      let confirmed = false;
      modalEl.querySelector('#sfConfirmOk').addEventListener('click', () => { confirmed = true; modal.hide(); });
      modalEl.addEventListener('hidden.bs.modal', () => { modal.dispose(); modalEl.remove(); resolve(confirmed); });
      modal.show();
    });
  }

  /* ---------- Pagination ---------- */
  function renderPagination(container, meta, onPage) {
    if (!container) return;
    if (!meta || !meta.last_page || meta.last_page <= 1) { container.innerHTML = ''; return; }
    const cur = meta.current_page, last = meta.last_page;
    const pages = [];
    for (let i = 1; i <= last; i++) {
      if (i === 1 || i === last || Math.abs(i - cur) <= 1) pages.push(i);
      else if (pages[pages.length - 1] !== '…') pages.push('…');
    }
    let html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center mb-0">';
    html += '<li class="page-item ' + (cur <= 1 ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (cur - 1) + '"><i class="bi bi-chevron-left"></i></a></li>';
    pages.forEach((p) => {
      if (p === '…') html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
      else html += '<li class="page-item ' + (p === cur ? 'active' : '') + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
    });
    html += '<li class="page-item ' + (cur >= last ? 'disabled' : '') + '"><a class="page-link" href="#" data-page="' + (cur + 1) + '"><i class="bi bi-chevron-right"></i></a></li></ul></nav>';
    container.innerHTML = html;
    container.querySelectorAll('a[data-page]').forEach((a) => {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        if (a.parentElement.classList.contains('disabled') || a.parentElement.classList.contains('active')) return;
        const p = parseInt(a.dataset.page, 10);
        if (p >= 1 && p <= last) onPage(p);
      });
    });
  }

  /* ---------- Avatar HTML ---------- */
  function avatarHtml(user, sizeClass) {
    const cls = 'sf-avatar ' + (sizeClass || '');
    if (user && user.avatar_url) {
      return '<span class="' + cls + '"><img src="' + escapeHtml(user.avatar_url) + '" alt="' + escapeHtml(user.name || 'Avatar') + '"></span>';
    }
    return '<span class="' + cls + '">' + escapeHtml(initials(user && user.name)) + '</span>';
  }

  /* ---------- Theme ---------- */
  function applyTheme(theme) {
    const t = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-bs-theme', t);
    localStorage.setItem(window.SF_CONFIG.STORAGE_THEME, t);
    document.querySelectorAll('[data-theme-icon]').forEach((el) => {
      el.className = 'bi ' + (t === 'dark' ? 'bi-sun' : 'bi-moon-stars');
    });
    document.dispatchEvent(new CustomEvent('sf:theme-changed', { detail: { theme: t } }));
  }

  function currentTheme() {
    return document.documentElement.getAttribute('data-bs-theme') || localStorage.getItem(window.SF_CONFIG.STORAGE_THEME) || 'light';
  }

  function toggleTheme() {
    applyTheme(currentTheme() === 'dark' ? 'light' : 'dark');
  }

  /* Apply stored theme immediately */
  applyTheme(localStorage.getItem(window.SF_CONFIG.STORAGE_THEME) || 'light');

  SF.ui = {
    toast, escapeHtml, nl2br, parseDate, toDateInput, formatDate, formatDateTime, formatTime, formatDateLong,
    relativeTime, daysUntil, countdownText, formatMinutes, formatHours, initials, titleCase,
    priorityBadge, statusBadge, subjectChip, notificationType, emptyState, errorState, loadingState,
    setButtonLoading, clearFormErrors, showFormErrors, confirmDialog, renderPagination, avatarHtml,
    applyTheme, currentTheme, toggleTheme
  };
})();
