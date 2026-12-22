/* StudyFlow exams page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;

  const state = {
    scope: 'upcoming',
    search: '',
    subjectId: '',
    dateFilter: '',
    page: 1,
    items: [],
    subjects: [],
    editing: null,
    modal: null,
    monthCursor: new Date(new Date().getFullYear(), new Date().getMonth(), 1)
  };

  const el = (id) => document.getElementById(id);
  const field = (form, name) => form.elements[name];

  async function loadSubjects() {
    try {
      const res = await SF.api.get('/subjects');
      state.subjects = res.data || [];
      const opts = state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
      el('examSubject').innerHTML = '<option value="">All subjects</option>' + opts;
      el('examSubjectField').innerHTML = '<option value="">No subject</option>' + opts;
    } catch (e) { /* ignore */ }
  }

  async function loadExams() {
    const listEl = el('examList');
    listEl.innerHTML = ui.loadingState('Loading exams…');

    const query = { scope: state.scope, page: state.page, per_page: 100 };
    if (state.search) query.search = state.search;
    if (state.subjectId) query.subject_id = state.subjectId;
    if (state.dateFilter) { query.scope = 'all'; query.from = state.dateFilter; query.to = state.dateFilter; }

    let res;
    try {
      res = await SF.api.get('/exams', query);
    } catch (err) {
      listEl.innerHTML = ui.errorState(err.message, 'examRetry');
      const retry = el('examRetry');
      if (retry) retry.addEventListener('click', loadExams);
      return;
    }

    state.items = res.data || [];
    const total = res.meta ? res.meta.total : state.items.length;
    el('examCount').textContent = total + ' exam' + (total === 1 ? '' : 's');

    el('examDateClear').classList.toggle('d-none', !state.dateFilter);
    if (state.dateFilter) el('examDateLabel').textContent = 'Exams on ' + ui.formatDate(state.dateFilter);

    if (!state.items.length) {
      listEl.innerHTML = ui.emptyState({
        icon: 'bi-mortarboard',
        title: state.scope === 'past' ? 'No past exams yet' : 'No exams found',
        text: state.dateFilter ? 'No exams on this day.' : 'Add your exams to see countdowns and reminders.',
        action: state.dateFilter ? '' : '<button class="btn btn-primary btn-sm" id="examEmptyAdd"><i class="bi bi-plus-lg"></i> Add Exam</button>'
      });
      const addBtn = el('examEmptyAdd');
      if (addBtn) addBtn.addEventListener('click', () => openForm(null));
      return;
    }

    listEl.innerHTML = state.items.map(examCardHtml).join('');
    bindActions();
  }

  function examCardHtml(e) {
    const color = (e.subject && e.subject.color) || '#8B5CF6';
    const d = e.days_remaining;
    let badge;
    if (!e.is_upcoming) {
      badge = '<span class="sf-badge badge-status-pending"><i class="bi bi-check2-all"></i>' + (d === 0 ? 'Today' : Math.abs(d) + ' day' + (Math.abs(d) === 1 ? '' : 's') + ' ago') + '</span>';
    } else if (d === 0) {
      badge = '<span class="sf-badge badge-priority-high"><i class="bi bi-broadcast"></i>Today</span>';
    } else if (d === 1) {
      badge = '<span class="sf-badge badge-priority-high"><i class="bi bi-hourglass"></i>Tomorrow</span>';
    } else if (d <= 7) {
      badge = '<span class="sf-badge badge-priority-medium"><i class="bi bi-hourglass-split"></i>In ' + d + ' days</span>';
    } else {
      badge = '<span class="sf-badge bg-soft-primary"><i class="bi bi-calendar-event"></i>In ' + d + ' days</span>';
    }

    return '<div class="list-item" style="align-items:flex-start">' +
      '<span class="li-icon" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '"><i class="bi bi-mortarboard"></i></span>' +
      '<div class="min-w-0 flex-grow-1">' +
      '<div class="d-flex align-items-center gap-2 flex-wrap"><p class="li-title">' + ui.escapeHtml(e.title) + '</p>' + badge + '</div>' +
      '<p class="li-sub mt-1"><i class="bi bi-calendar-event me-1"></i>' + ui.formatDate(e.exam_date, { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' }) +
      (e.exam_time ? ' · <i class="bi bi-clock me-1"></i>' + ui.formatTime(e.exam_time) : '') +
      (e.location ? ' · <i class="bi bi-geo-alt me-1"></i>' + ui.escapeHtml(e.location) : '') + '</p>' +
      (e.subject ? '<div class="mt-1">' + ui.subjectChip(e.subject) + '</div>' : '') +
      (e.description ? '<p class="fs-13 text-muted mt-2 mb-0">' + ui.nl2br(e.description) + '</p>' : '') +
      '</div>' +
      '<div class="d-flex gap-1 flex-shrink-0">' +
      '<button class="btn btn-icon btn-sm btn-soft-primary" data-action="edit" data-id="' + e.id + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
      '<button class="btn btn-icon btn-sm btn-soft-danger" data-action="delete" data-id="' + e.id + '" title="Delete"><i class="bi bi-trash3"></i></button>' +
      '</div></div>';
  }

  function bindActions() {
    document.querySelectorAll('#examList [data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = state.items.find((e) => e.id === parseInt(btn.dataset.id, 10));
        if (!item) return;
        if (btn.dataset.action === 'edit') openForm(item);
        else if (btn.dataset.action === 'delete') deleteExam(item);
      });
    });
  }

  /* ---------- Calendar ---------- */
  async function loadCalendar() {
    const grid = el('examCalendar');
    const year = state.monthCursor.getFullYear();
    const month = state.monthCursor.getMonth();
    el('examCalLabel').textContent = state.monthCursor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

    const first = new Date(year, month, 1);
    const last = new Date(year, month + 1, 0);
    const startOffset = (first.getDay() + 6) % 7;
    const gridStart = new Date(year, month, 1 - startOffset);
    const totalCells = Math.ceil((startOffset + last.getDate()) / 7) * 7;
    const cells = [];
    for (let i = 0; i < totalCells; i++) cells.push(new Date(gridStart.getFullYear(), gridStart.getMonth(), gridStart.getDate() + i));

    let exams = [];
    try {
      const res = await SF.api.get('/exams', {
        scope: 'all',
        from: ui.toDateInput(cells[0]),
        to: ui.toDateInput(cells[cells.length - 1]),
        per_page: 100
      });
      exams = res.data || [];
    } catch (e) {
      grid.innerHTML = '<div class="p-3 text-center text-muted" style="grid-column:1/-1">Could not load calendar.</div>';
      return;
    }

    const byDate = {};
    exams.forEach((ex) => { (byDate[ex.exam_date] = byDate[ex.exam_date] || []).push(ex); });

    const todayStr = ui.toDateInput(new Date());
    let html = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map((d) => '<div class="cal-head">' + d + '</div>').join('');
    cells.forEach((d) => {
      const key = ui.toDateInput(d);
      const inMonth = d.getMonth() === month;
      const dayExams = byDate[key] || [];
      let inner = '<div class="cal-num">' + d.getDate() + '</div>';
      dayExams.slice(0, 2).forEach((ex) => {
        const color = (ex.subject && ex.subject.color) || '#8B5CF6';
        inner += '<span class="cal-event" style="background:' + ui.escapeHtml(color) + '">' + ui.escapeHtml(ex.title) + '</span>';
      });
      if (dayExams.length > 2) inner += '<span class="cal-more">+' + (dayExams.length - 2) + ' more</span>';
      inner += dayExams.slice(0, 3).map((ex) => '<span class="cal-dot d-sm-none" style="background:' + ui.escapeHtml((ex.subject && ex.subject.color) || '#8B5CF6') + '"></span>').join('');
      const cls = 'cal-day' + (inMonth ? '' : ' out') + (key === todayStr ? ' today' : '') + (key === state.dateFilter ? ' selected' : '');
      html += '<div class="' + cls + '" data-date="' + key + '" role="button" tabindex="0">' + inner + '</div>';
    });
    grid.innerHTML = html;

    grid.querySelectorAll('.cal-day').forEach((cell) => {
      const select = () => {
        if (cell.classList.contains('out')) return;
        state.dateFilter = cell.dataset.date;
        state.page = 1;
        grid.querySelectorAll('.cal-day').forEach((c) => c.classList.toggle('selected', c.dataset.date === state.dateFilter));
        loadExams();
      };
      cell.addEventListener('click', select);
      cell.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(); } });
    });
  }

  /* ---------- Next exam countdown ---------- */
  async function loadNextExam() {
    const card = el('nextExamCard');
    let next = null;
    try {
      const res = await SF.api.get('/exams', { scope: 'upcoming', per_page: 1 });
      next = res.data && res.data[0];
    } catch (e) { card.innerHTML = ''; return; }

    if (!next) {
      card.innerHTML = '<div class="sf-card-body">' + ui.emptyState({ icon: 'bi-calendar-check', title: 'No upcoming exam', text: 'Enjoy the break — or add your next exam to start a countdown.' }) + '</div>';
      return;
    }

    const d = next.days_remaining;
    card.innerHTML = '<div class="sf-card-body">' +
      '<div class="d-flex align-items-center gap-2 mb-3"><span class="eyebrow mb-0">Next Exam Countdown</span><span class="ms-auto sf-badge bg-soft-primary">' + ui.formatDate(next.exam_date) + '</span></div>' +
      '<div class="d-flex align-items-center gap-3">' +
      '<div class="text-center px-3 py-2 rounded-12" style="background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;min-width:92px">' +
      '<div class="fw-800" style="font-size:2rem;line-height:1">' + (d <= 0 ? 0 : d) + '</div>' +
      '<div class="fs-12 fw-600" style="opacity:.9">' + (d === 1 ? 'day left' : 'days left') + '</div></div>' +
      '<div class="min-w-0"><div class="fw-700 fs-14 text-truncate">' + ui.escapeHtml(next.title) + '</div>' +
      '<div class="fs-13 text-muted">' + (next.exam_time ? ui.formatTime(next.exam_time) + ' · ' : '') + (next.location ? ui.escapeHtml(next.location) : 'Location not set') + '</div>' +
      '<div class="fs-12 text-muted mt-1">Starts in ' + ui.countdownText(next.starts_at) + '</div>' +
      '</div></div></div>';
  }

  /* ---------- Modal ---------- */
  function openForm(exam) {
    const form = el('examForm');
    state.editing = exam || null;
    form.reset();
    ui.clearFormErrors(form);
    el('examModalTitle').innerHTML = '<i class="bi ' + (exam ? 'bi-pencil-square' : 'bi-mortarboard') + ' text-primary me-2"></i>' + (exam ? 'Edit Exam' : 'Add Exam');
    el('examSubmitBtn').innerHTML = '<i class="bi bi-check-lg"></i> ' + (exam ? 'Update Exam' : 'Save Exam');

    if (exam) {
      field(form, 'title').value = exam.title;
      field(form, 'subject_id').value = exam.subject_id || '';
      field(form, 'exam_date').value = exam.exam_date;
      field(form, 'exam_time').value = exam.exam_time || '';
      field(form, 'location').value = exam.location || '';
      field(form, 'description').value = exam.description || '';
    } else {
      const d = new Date();
      d.setDate(d.getDate() + 7);
      field(form, 'exam_date').value = ui.toDateInput(d);
    }
    state.modal.show();
    setTimeout(() => field(form, 'title').focus(), 250);
  }

  async function submitForm(e) {
    e.preventDefault();
    const form = el('examForm');
    ui.clearFormErrors(form);
    if (!validate.validateAndShow(form, { title: 'required|max:180', exam_date: 'required|date' })) return;

    const payload = {
      title: field(form, 'title').value.trim(),
      subject_id: field(form, 'subject_id').value ? parseInt(field(form, 'subject_id').value, 10) : null,
      exam_date: field(form, 'exam_date').value,
      exam_time: field(form, 'exam_time').value || null,
      location: field(form, 'location').value.trim() || null,
      description: field(form, 'description').value.trim() || null
    };

    const btn = el('examSubmitBtn');
    ui.setButtonLoading(btn, true, 'Saving…');
    try {
      if (state.editing) await SF.api.put('/exams/' + state.editing.id, payload);
      else await SF.api.post('/exams', payload);
      ui.toast(state.editing ? 'Exam updated successfully.' : 'Exam added successfully.', 'success');
      state.modal.hide();
      await Promise.all([loadExams(), loadCalendar(), loadNextExam()]);
      SF.layout.loadNotifications();
    } catch (err) {
      ui.showFormErrors(form, err);
    } finally {
      ui.setButtonLoading(btn, false);
    }
  }

  async function deleteExam(exam) {
    const ok = await ui.confirmDialog({
      title: 'Delete exam?',
      text: '"' + exam.title + '" will be permanently removed from your exam list.',
      confirmText: 'Delete',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/exams/' + exam.id);
      ui.toast('Exam deleted.', 'success');
      await Promise.all([loadExams(), loadCalendar(), loadNextExam()]);
      SF.layout.loadNotifications();
    } catch (err) { ui.toast(err.message, 'danger'); }
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'exams', 'Exams', 'Every exam date, countdown and location');

    state.modal = new bootstrap.Modal(el('examModal'));
    validate.bindLiveClear(el('examForm'));
    el('examForm').addEventListener('submit', submitForm);
    el('newExamBtn').addEventListener('click', () => openForm(null));
    el('examDateClear').addEventListener('click', () => {
      state.dateFilter = '';
      document.querySelectorAll('#examCalendar .cal-day.selected').forEach((c) => c.classList.remove('selected'));
      loadExams();
    });

    document.querySelectorAll('#examTabs [data-scope]').forEach((b) => {
      b.addEventListener('click', () => {
        state.scope = b.dataset.scope;
        state.dateFilter = '';
        state.page = 1;
        document.querySelectorAll('#examTabs [data-scope]').forEach((x) => x.classList.toggle('active', x === b));
        loadExams();
      });
    });

    let searchTimer = null;
    el('examSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.search = e.target.value.trim(); state.page = 1; loadExams(); }, 350);
    });
    el('examSubject').addEventListener('change', (e) => { state.subjectId = e.target.value; state.page = 1; loadExams(); });

    el('examCalPrev').addEventListener('click', () => { state.monthCursor = new Date(state.monthCursor.getFullYear(), state.monthCursor.getMonth() - 1, 1); loadCalendar(); });
    el('examCalNext').addEventListener('click', () => { state.monthCursor = new Date(state.monthCursor.getFullYear(), state.monthCursor.getMonth() + 1, 1); loadCalendar(); });
    el('examCalToday').addEventListener('click', () => {
      const now = new Date();
      state.monthCursor = new Date(now.getFullYear(), now.getMonth(), 1);
      state.dateFilter = ui.toDateInput(now);
      state.scope = 'all';
      state.page = 1;
      document.querySelectorAll('#examTabs [data-scope]').forEach((x) => x.classList.toggle('active', x.dataset.scope === 'all'));
      loadCalendar();
      loadExams();
    });

    await loadSubjects();
    await Promise.all([loadExams(), loadCalendar(), loadNextExam()]);
  }

  document.addEventListener('DOMContentLoaded', init);
})();
