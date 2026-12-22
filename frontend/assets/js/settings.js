/* StudyFlow settings page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;

  const el = (id) => document.getElementById(id);
  let user = null;

  const PREF_KEYS = ['assignment_deadlines', 'overdue_assignments', 'exam_reminders', 'schedule_reminders', 'daily_goals'];

  /* ---------- Appearance ---------- */
  function renderThemeChoice() {
    const current = ui.currentTheme();
    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
      const active = btn.dataset.themeChoice === current;
      btn.style.borderColor = active ? 'var(--sf-primary)' : 'var(--sf-border)';
      btn.style.boxShadow = active ? '0 0 0 3px rgba(99, 102, 241, .16)' : '';
      const check = btn.querySelector('.theme-check');
      if (check) check.classList.toggle('d-none', !active);
    });
  }

  function bindTheme() {
    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const theme = btn.dataset.themeChoice;
        ui.applyTheme(theme);
        renderThemeChoice();
        try {
          const res = await SF.api.put('/settings', { theme: theme });
          user = res.data;
          SF.auth.setUser(user);
          SF.layout.applyUser(user);
          ui.toast(theme === 'dark' ? 'Dark mode enabled.' : 'Light mode enabled.', 'success', 2000);
        } catch (err) {
          ui.toast('Theme applied on this device, but could not be saved: ' + err.message, 'warning');
        }
      });
    });
    document.addEventListener('sf:theme-changed', renderThemeChoice);
  }

  /* ---------- Daily goal ---------- */
  function syncGoalInputs(value) {
    el('goalMinutes').value = value;
    el('goalRange').value = Math.min(300, Math.max(15, value));
  }

  function bindGoal() {
    el('goalMinutes').addEventListener('input', () => {
      const v = parseInt(el('goalMinutes').value, 10);
      if (!isNaN(v)) el('goalRange').value = Math.min(300, Math.max(15, v));
    });
    el('goalRange').addEventListener('input', () => { el('goalMinutes').value = el('goalRange').value; });
    document.querySelectorAll('#goalPresets [data-minutes]').forEach((btn) => {
      btn.addEventListener('click', () => syncGoalInputs(parseInt(btn.dataset.minutes, 10)));
    });

    const form = el('goalForm');
    validate.bindLiveClear(form);
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(form);
      const raw = el('goalMinutes').value;
      if (raw === '' || isNaN(Number(raw))) {
        validate.showErrors(form, { daily_study_goal_minutes: 'Enter a number of minutes.' });
        return;
      }
      const minutes = parseInt(raw, 10);
      if (minutes < 5 || minutes > 720) {
        validate.showErrors(form, { daily_study_goal_minutes: 'The daily goal must be between 5 and 720 minutes.' });
        return;
      }

      const btn = el('goalSaveBtn');
      ui.setButtonLoading(btn, true, 'Saving…');
      try {
        const res = await SF.api.put('/settings', { daily_study_goal_minutes: minutes });
        user = res.data;
        SF.auth.setUser(user);
        SF.layout.applyUser(user);
        SF.layout.setGoalProgress(0, minutes);
        ui.toast('Daily study goal saved: ' + ui.formatMinutes(minutes) + ' per day.', 'success');
      } catch (err) {
        ui.showFormErrors(form, err);
      } finally {
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Notification preferences ---------- */
  function renderPrefs() {
    const prefs = (user && user.notification_preferences) || {};
    PREF_KEYS.forEach((key) => {
      const input = el('notifPrefsForm').elements[key];
      if (input) input.checked = prefs[key] !== false;
    });
  }

  function bindPrefs() {
    const form = el('notifPrefsForm');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(form);
      const payload = {};
      PREF_KEYS.forEach((key) => { payload[key] = !!form.elements[key].checked; });

      const btn = el('prefsSaveBtn');
      ui.setButtonLoading(btn, true, 'Saving…');
      try {
        const res = await SF.api.put('/settings', { notification_preferences: payload });
        user = res.data;
        SF.auth.setUser(user);
        renderPrefs();
        ui.toast('Notification preferences saved.', 'success');
      } catch (err) {
        ui.showFormErrors(form, err);
      } finally {
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Init ---------- */
  async function init() {
    let current;
    try { current = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(current, 'settings', 'Settings', 'Personalise StudyFlow to fit your study habits');
    user = current;

    el('accName').textContent = user.name;
    el('accEmail').textContent = user.email;
    syncGoalInputs(user.daily_study_goal_minutes || 60);
    renderPrefs();
    renderThemeChoice();

    bindTheme();
    bindGoal();
    bindPrefs();

    el('settingsLogoutBtn').addEventListener('click', async () => {
      const ok = await ui.confirmDialog({ title: 'Log out of StudyFlow?', text: 'You will need to sign in again to access your study data.', confirmText: 'Log out', danger: true, icon: 'bi-box-arrow-right' });
      if (ok) SF.auth.logout();
    });

    // Settings nav active state on scroll
    const links = document.querySelectorAll('.settings-nav .nav-link');
    links.forEach((link) => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if (!target) return;
        links.forEach((l) => l.classList.remove('active'));
        link.classList.add('active');
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - 84, behavior: 'smooth' });
      });
    });

    // Refresh from server to get latest values
    try {
      const res = await SF.api.get('/user');
      user = res.data;
      SF.auth.setUser(user);
      el('accName').textContent = user.name;
      el('accEmail').textContent = user.email;
      syncGoalInputs(user.daily_study_goal_minutes || 60);
      renderPrefs();
      renderThemeChoice();
    } catch (e) { /* keep cached */ }
  }

  document.addEventListener('DOMContentLoaded', init);
})();
