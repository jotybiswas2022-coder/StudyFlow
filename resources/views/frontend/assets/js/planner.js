/* StudyFlow study planner page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;

  const state = {
    tab: 'day',
    selectedDate: ui.toDateInput(new Date()),
    monthCursor: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
    subjectId: '',
    search: '',
    page: 1,
    plans: [],
    subjects: [],
    editing: null,
    modal: null
  };

  const el = (id) => document.getElementById(id);
  const field = (form, name) => form.elements[name];

  /* ---------- Subjects for selects ---------- */
  async function loadSubjects() {
    try {
      const res = await SF.api.get('/subjects');
      state.subjects = res.data || [];
      const opts = '<option value="">No subject</option>' + state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
      el('planSubject').innerHTML = opts;
      el('planSubjectFilter').innerHTML = '<option value="">All subjects</option>' + state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
      el('planSubjectFilter').value = state.subjectId;
    } catch (e) { /* handled by list load errors */ }
  }

  /* ---------- Calendar ---------- */
  async function loadCalendar() {
    const grid = el('calendarGrid');
    const year = state.monthCursor.getFullYear();
    const month = state.monthCursor.getMonth();
    el('calMonthLabel').textContent = state.monthCursor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

    const first = new Date(year, month, 1);
    const last = new Date(year, month + 1, 0);
    const startOffset = (first.getDay() + 6) % 7; // Monday first
    const gridStart = new Date(year, month, 1 - startOffset);
    const totalCells = Math.ceil((startOffset + last.getDate()) / 7) * 7;

    const cells = [];
    for (let i = 0; i < totalCells; i++) {
      const d = new Date(gridStart.getFullYear(), gridStart.getMonth(), gridStart.getDate() + i);
      cells.push(d);
    }

    const from = ui.toDateInput(cells[0]);
    const to = ui.toDateInput(cells[cells.length - 1]);

    let plans = [];
    try {
      const res = await SF.api.get('/study-plans', { from: from, to: to, per_page: 200 });
      plans = res.data || [];
    } catch (e) {
      grid.innerHTML = '<div class="p-3 text-center text-muted" style="grid-column:1/-1">Could not load calendar.</div>';
      return;
    }

    const byDate = {};
    plans.forEach((p) => {
      (byDate[p.study_date] = byDate[p.study_date] || []).push(p);
    });

    const todayStr = ui.toDateInput(new Date());
    let html = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => '<div class="cal-head">' + d + '</div>').join('');
    cells.forEach((d) => {
      const key = ui.toDateInput(d);
      const inMonth = d.getMonth() === month;
      const dayPlans = byDate[key] || [];
      let inner = '<div class="cal-num">' + d.getDate() + '</div>';
      dayPlans.slice(0, 2).forEach((p) => {
        const color = p.is_completed ? 'var(--sf-success)' : ((p.subject && p.subject.color) || '#6366F1');
        inner += '<span class="cal-event" style="background:' + ui.escapeHtml(color) + '">' + ui.formatTime(p.start_time) + ' ' + ui.escapeHtml(p.title) + '</span>';
      });
      if (dayPlans.length > 2) inner += '<span class="cal-more">+' + (dayPlans.length - 2) + ' more</span>';
      if (dayPlans.length) inner += dayPlans.slice(0, 3).map((p) => {
        const color = p.is_completed ? 'var(--sf-success)' : ((p.subject && p.subject.color) || '#6366F1');
        return '<span class="cal-dot d-sm-none" style="background:' + ui.escapeHtml(color) + '"></span>';
      }).join('');

      const cls = 'cal-day' + (inMonth ? '' : ' out') + (key === todayStr ? ' today' : '') + (key === state.selectedDate ? ' selected' : '');
      html += '<div class="' + cls + '" data-date="' + key + '" role="button" tabindex="0" aria-label="' + key + '">' + inner + '</div>';
    });
    grid.innerHTML = html;

    grid.querySelectorAll('.cal-day').forEach((cell) => {
      const select = () => {
        if (cell.classList.contains('out')) return;
        state.selectedDate = cell.dataset.date;
        state.tab = 'day';
        state.page = 1;
        syncTabs();
        renderCalendarSelection();
        loadPlans();
      };
      cell.addEventListener('click', select);
      cell.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(); } });
    });
  }

  function renderCalendarSelection() {
    document.querySelectorAll('#calendarGrid .cal-day').forEach((c) => {
      c.classList.toggle('selected', c.dataset.date === state.selectedDate);
    });
  }

  /* ---------- Week helpers ---------- */
  function weekRange(dateStr) {
    const d = ui.parseDate(dateStr);
    const offset = (d.getDay() + 6) % 7; // Monday = 0
    const start = new Date(d.getFullYear(), d.getMonth(), d.getDate() - offset);
    const end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 6);
    return { start: ui.toDateInput(start), end: ui.toDateInput(end), startDate: start, endDate: end };
  }

  /* ---------- Tabs ---------- */
  function syncTabs() {
    document.querySelectorAll('#planTabs [data-tab]').forEach((b) => b.classList.toggle('active', b.dataset.tab === state.tab));
    const heading = el('planListHeading');
    const sel = ui.parseDate(state.selectedDate);
    if (state.tab === 'day') heading.textContent = 'Schedule for ' + sel.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' });
    else if (state.tab === 'week') {
      const w = weekRange(state.selectedDate);
      heading.textContent = 'Week of ' + w.startDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) + ' – ' + w.endDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }
    else if (state.tab === 'today') heading.textContent = "Today's Schedule";
    else if (state.tab === 'upcoming') heading.textContent = 'Upcoming Schedules';
    else if (state.tab === 'completed') heading.textContent = 'Completed Schedules';
  }

  /* ---------- Plan list ---------- */
  async function loadPlans() {
    const listEl = el('planList');
    listEl.innerHTML = ui.loadingState('Loading study plans…');

    const query = { page: state.page, per_page: 10 };
    if (state.subjectId) query.subject_id = state.subjectId;
    if (state.search) query.search = state.search;

    if (state.tab === 'day') query.date = state.selectedDate;
    else if (state.tab === 'today') { query.view = 'today'; query.per_page = 50; }
    else if (state.tab === 'upcoming') { query.view = 'upcoming'; query.per_page = 50; }
    else if (state.tab === 'completed') { query.view = 'completed'; query.per_page = 50; }
    else if (state.tab === 'week') {
      const w = weekRange(state.selectedDate);
      query.from = w.start;
      query.to = w.end;
      query.per_page = 100;
    }

    let res;
    try {
      res = await SF.api.get('/study-plans', query);
    } catch (err) {
      listEl.innerHTML = ui.errorState(err.message, 'planRetry');
      const retry = el('planRetry');
      if (retry) retry.addEventListener('click', loadPlans);
      return;
    }

    state.plans = res.data || [];
    el('planCount').textContent = (res.meta ? res.meta.total : state.plans.length) + ' plan' + ((res.meta ? res.meta.total : state.plans.length) === 1 ? '' : 's');

    if (!state.plans.length) {
      listEl.innerHTML = ui.emptyState({
        icon: 'bi-calendar-plus',
        title: 'No study plans found',
        text: state.tab === 'day' ? 'Nothing planned for this day yet. Create a study plan to get started.' : 'No plans match the current view and filters.',
        action: '<button class="btn btn-primary btn-sm" onclick="document.getElementById(\'newPlanBtn\').click()"><i class="bi bi-plus-lg"></i> New Study Plan</button>'
      });
      el('planPagination').innerHTML = '';
      return;
    }

    if (state.tab === 'week') {
      // Group by day
      const byDate = {};
      state.plans.forEach((p) => { (byDate[p.study_date] = byDate[p.study_date] || []).push(p); });
      const w = weekRange(state.selectedDate);
      let html = '';
      for (let i = 0; i < 7; i++) {
        const d = new Date(w.startDate.getFullYear(), w.startDate.getMonth(), w.startDate.getDate() + i);
        const key = ui.toDateInput(d);
        const items = byDate[key] || [];
        const isToday = key === ui.toDateInput(new Date());
        html += '<div class="mb-3"><div class="d-flex align-items-center gap-2 mb-2">' +
          '<span class="fw-700 fs-13' + (isToday ? ' text-primary' : '') + '">' + d.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' }) + '</span>' +
          (isToday ? '<span class="sf-badge bg-soft-primary">Today</span>' : '') +
          '<span class="fs-12 text-muted ms-auto">' + items.length + ' plan' + (items.length === 1 ? '' : 's') + '</span></div>';
        if (!items.length) {
          html += '<div class="fs-13 text-muted ps-2 py-1">No plans</div>';
        } else {
          html += items.map(planRowHtml).join('');
        }
        html += '</div>';
      }
      listEl.innerHTML = html;
    } else {
      listEl.innerHTML = state.plans.map(planRowHtml).join('');
    }

    bindPlanActions();
    ui.renderPagination(el('planPagination'), res.meta, (p) => { state.page = p; loadPlans(); });
  }

  function planRowHtml(p) {
    const color = (p.subject && p.subject.color) || '#6366F1';
    const dur = timeToMinutes(p.end_time) - timeToMinutes(p.start_time);
    return '<div class="list-item" style="align-items:flex-start">' +
      '<span class="li-icon" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '"><i class="bi ' + (p.is_completed ? 'bi-check-circle' : 'bi-clock') + '"></i></span>' +
      '<div class="min-w-0 flex-grow-1">' +
      '<div class="d-flex align-items-center gap-2 flex-wrap"><p class="li-title ' + (p.is_completed ? 'text-decoration-line-through opacity-60' : '') + '">' + ui.escapeHtml(p.title) + '</p>' +
      (p.is_completed ? '<span class="sf-badge badge-status-completed">Completed</span>' : '') + '</div>' +
      '<p class="li-sub mt-1"><i class="bi bi-calendar-event me-1"></i>' + ui.formatDate(p.study_date, { weekday: 'short', month: 'short', day: 'numeric' }) + ' · ' + ui.formatTime(p.start_time) + ' – ' + ui.formatTime(p.end_time) + (dur > 0 ? ' · ' + ui.formatMinutes(dur) : '') + '</p>' +
      (p.subject ? '<div class="mt-1">' + ui.subjectChip(p.subject) + '</div>' : '') +
      (p.description ? '<p class="fs-13 text-muted mt-2 mb-0">' + ui.nl2br(p.description) + '</p>' : '') +
      '</div>' +
      '<div class="d-flex gap-1 flex-shrink-0">' +
      '<button class="btn btn-icon btn-sm ' + (p.is_completed ? 'btn-soft-secondary' : 'btn-soft-success') + '" data-action="toggle" data-id="' + p.id + '" title="' + (p.is_completed ? 'Mark as not completed' : 'Mark as completed') + '"><i class="bi ' + (p.is_completed ? 'bi-arrow-counterclockwise' : 'bi-check2') + '"></i></button>' +
      '<button class="btn btn-icon btn-sm btn-soft-primary" data-action="edit" data-id="' + p.id + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
      '<button class="btn btn-icon btn-sm btn-soft-danger" data-action="delete" data-id="' + p.id + '" title="Delete"><i class="bi bi-trash3"></i></button>' +
      '</div></div>';
  }

  function timeToMinutes(t) {
    if (!t) return 0;
    const [h, m] = t.split(':').map(Number);
    return h * 60 + (m || 0);
  }

  function bindPlanActions() {
    document.querySelectorAll('#planList [data-action]').forEach((btn) => {
      btn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const id = parseInt(btn.dataset.id, 10);
        const plan = state.plans.find((p) => p.id === id);
        if (!plan) return;
        const action = btn.dataset.action;
        if (action === 'toggle') await togglePlan(plan, btn);
        else if (action === 'edit') openModal(plan);
        else if (action === 'delete') deletePlan(plan);
      });
    });
  }

  async function togglePlan(plan, btn) {
    ui.setButtonLoading(btn, true, '');
    try {
      await SF.api.patch('/study-plans/' + plan.id + '/complete', { is_completed: !plan.is_completed });
      ui.toast(!plan.is_completed ? 'Study plan marked as completed.' : 'Study plan reopened.', 'success');
      await Promise.all([loadPlans(), loadCalendar()]);
      SF.layout.loadNotifications();
    } catch (err) {
      ui.setButtonLoading(btn, false);
      ui.toast(err.message, 'danger');
    }
  }

  async function deletePlan(plan) {
    const ok = await ui.confirmDialog({
      title: 'Delete study plan?',
      text: '"' + plan.title + '" will be permanently removed from your schedule.',
      confirmText: 'Delete',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/study-plans/' + plan.id);
      ui.toast('Study plan deleted.', 'success');
      await Promise.all([loadPlans(), loadCalendar()]);
    } catch (err) { ui.toast(err.message, 'danger'); }
  }

  /* ---------- Modal ---------- */
  function openModal(plan) {
    const form = el('planForm');
    ui.clearFormErrors(form);
    state.editing = plan || null;
    el('planModalTitle').innerHTML = '<i class="bi ' + (plan ? 'bi-pencil-square' : 'bi-calendar-plus') + ' text-primary me-2"></i>' + (plan ? 'Edit Study Plan' : 'New Study Plan');
    el('planId').value = plan ? plan.id : '';
    field(form, 'title').value = plan ? plan.title : '';
    field(form, 'subject_id').value = plan && plan.subject_id ? plan.subject_id : '';
    field(form, 'study_date').value = plan ? plan.study_date : state.selectedDate;
    field(form, 'start_time').value = plan ? plan.start_time : '09:00';
    field(form, 'end_time').value = plan ? plan.end_time : '10:00';
    field(form, 'description').value = plan ? (plan.description || '') : '';
    field(form, 'is_completed').checked = plan ? !!plan.is_completed : false;
    el('planCompletedWrap').classList.toggle('d-none', !plan);
    state.modal.show();
    setTimeout(() => field(form, 'title').focus(), 250);
  }

  async function submitPlan(e) {
    e.preventDefault();
    const form = el('planForm');
    ui.clearFormErrors(form);
    if (!validate.validateAndShow(form, {
      title: 'required|max:150',
      study_date: 'required|date',
      start_time: 'required|time',
      end_time: 'required|time'
    })) return;

    if (field(form, 'end_time').value <= field(form, 'start_time').value) {
      validate.showErrors(form, { end_time: 'The end time must be after the start time.' });
      return;
    }

    const payload = {
      title: field(form, 'title').value.trim(),
      subject_id: field(form, 'subject_id').value ? parseInt(field(form, 'subject_id').value, 10) : null,
      study_date: field(form, 'study_date').value,
      start_time: field(form, 'start_time').value,
      end_time: field(form, 'end_time').value,
      description: field(form, 'description').value.trim()
    };
    if (state.editing) payload.is_completed = field(form, 'is_completed').checked;

    const btn = el('planSubmitBtn');
    ui.setButtonLoading(btn, true, 'Saving…');
    try {
      if (state.editing) await SF.api.put('/study-plans/' + state.editing.id, payload);
      else await SF.api.post('/study-plans', payload);
      ui.toast(state.editing ? 'Study plan updated successfully.' : 'Study plan created successfully.', 'success');
      state.modal.hide();
      state.selectedDate = payload.study_date;
      state.page = 1;
      await Promise.all([loadPlans(), loadCalendar()]);
      SF.layout.loadNotifications();
    } catch (err) {
      ui.showFormErrors(form, err);
    } finally {
      ui.setButtonLoading(btn, false);
    }
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'planner', 'Study Planner', 'Plan your study time and never lose track');

    state.modal = new bootstrap.Modal(el('planModal'));
    validate.bindLiveClear(el('planForm'));
    el('planForm').addEventListener('submit', submitPlan);
    el('newPlanBtn').addEventListener('click', () => openModal(null));

    // Tabs
    document.querySelectorAll('#planTabs [data-tab]').forEach((b) => {
      b.addEventListener('click', () => {
        state.tab = b.dataset.tab;
        state.page = 1;
        syncTabs();
        loadPlans();
      });
    });

    // Filters (debounced search)
    let searchTimer = null;
    el('planSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.search = e.target.value.trim(); state.page = 1; loadPlans(); }, 350);
    });
    el('planSubjectFilter').addEventListener('change', (e) => { state.subjectId = e.target.value; state.page = 1; loadPlans(); });

    // Calendar navigation
    el('calPrev').addEventListener('click', () => { state.monthCursor = new Date(state.monthCursor.getFullYear(), state.monthCursor.getMonth() - 1, 1); loadCalendar(); });
    el('calNext').addEventListener('click', () => { state.monthCursor = new Date(state.monthCursor.getFullYear(), state.monthCursor.getMonth() + 1, 1); loadCalendar(); });
    el('calToday').addEventListener('click', () => {
      const now = new Date();
      state.monthCursor = new Date(now.getFullYear(), now.getMonth(), 1);
      state.selectedDate = ui.toDateInput(now);
      state.tab = 'day';
      state.page = 1;
      syncTabs();
      loadCalendar();
      loadPlans();
    });

    syncTabs();
    await loadSubjects();
    await Promise.all([loadCalendar(), loadPlans()]);
  }

  document.addEventListener('DOMContentLoaded', init);
})();
