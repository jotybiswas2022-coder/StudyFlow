/* StudyFlow subjects page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;
  const SWATCHES = ['#6366F1', '#8B5CF6', '#EC4899', '#EF4444', '#F59E0B', '#10B981', '#0EA5E9', '#64748B'];

  const state = {
    search: '',
    items: [],
    editing: null,
    viewing: null,
    formModal: null,
    viewModal: null
  };

  const el = (id) => document.getElementById(id);
  const field = (form, name) => form.elements[name];

  async function loadSubjects() {
    const grid = el('subjectGrid');
    grid.innerHTML = '<div class="col-12 sf-card">' + ui.loadingState('Loading subjects…') + '</div>';

    let res;
    try {
      res = await SF.api.get('/subjects', state.search ? { search: state.search } : null);
    } catch (err) {
      grid.innerHTML = '<div class="col-12 sf-card">' + ui.errorState(err.message, 'subjRetry') + '</div>';
      const retry = el('subjRetry');
      if (retry) retry.addEventListener('click', loadSubjects);
      return;
    }

    state.items = res.data || [];
    el('subjectCount').textContent = state.items.length + ' subject' + (state.items.length === 1 ? '' : 's');

    if (!state.items.length) {
      grid.innerHTML = '<div class="col-12 sf-card">' + ui.emptyState({
        icon: 'bi-book',
        title: state.search ? 'No subjects match your search' : 'No subjects yet',
        text: state.search ? 'Try a different name or code.' : 'Create subjects to group your assignments, notes, exams and study plans.',
        action: state.search ? '' : '<button class="btn btn-primary btn-sm" id="subjEmptyAdd"><i class="bi bi-plus-lg"></i> Add Subject</button>'
      }) + '</div>';
      const addBtn = el('subjEmptyAdd');
      if (addBtn) addBtn.addEventListener('click', () => openForm(null));
      return;
    }

    grid.innerHTML = state.items.map((s) => {
      const color = s.color || '#6366F1';
      return '<div class="col-md-6 col-xl-4">' +
        '<div class="sf-card sf-card-hover h-100" style="overflow:hidden">' +
        '<div style="height:6px;background:' + ui.escapeHtml(color) + '"></div>' +
        '<div class="sf-card-body d-flex flex-column h-100">' +
        '<div class="d-flex align-items-start gap-3 mb-3">' +
        '<span class="stat-icon" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '"><i class="bi bi-book"></i></span>' +
        '<div class="min-w-0 flex-grow-1"><h5 class="fw-700 mb-1 text-truncate">' + ui.escapeHtml(s.name) + '</h5>' +
        '<span class="sf-badge" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '">' + ui.escapeHtml(s.code) + '</span></div>' +
        '</div>' +
        '<p class="text-muted fs-13 flex-grow-1 mb-3">' + (s.description ? ui.escapeHtml(s.description) : '<span class="opacity-60">No description</span>') + '</p>' +
        '<div class="row g-2 text-center mb-3">' +
        '<div class="col-3"><div class="p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="fw-700">' + (s.assignments_count || 0) + '</div><div class="fs-12 text-muted">Tasks</div></div></div>' +
        '<div class="col-3"><div class="p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="fw-700">' + (s.study_plans_count || 0) + '</div><div class="fs-12 text-muted">Plans</div></div></div>' +
        '<div class="col-3"><div class="p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="fw-700">' + (s.notes_count || 0) + '</div><div class="fs-12 text-muted">Notes</div></div></div>' +
        '<div class="col-3"><div class="p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="fw-700">' + (s.exams_count || 0) + '</div><div class="fs-12 text-muted">Exams</div></div></div>' +
        '</div>' +
        '<div class="d-flex gap-2">' +
        '<button class="btn btn-soft-primary btn-sm flex-grow-1" data-action="view" data-id="' + s.id + '"><i class="bi bi-eye"></i> Details</button>' +
        '<button class="btn btn-icon btn-sm btn-soft-secondary" data-action="edit" data-id="' + s.id + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
        '<button class="btn btn-icon btn-sm btn-soft-danger" data-action="delete" data-id="' + s.id + '" title="Delete"><i class="bi bi-trash3"></i></button>' +
        '</div></div></div></div>';
    }).join('');

    grid.querySelectorAll('[data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = state.items.find((s) => s.id === parseInt(btn.dataset.id, 10));
        if (!item) return;
        if (btn.dataset.action === 'view') openView(item);
        else if (btn.dataset.action === 'edit') openForm(item);
        else if (btn.dataset.action === 'delete') deleteSubject(item);
      });
    });
  }

  /* ---------- Details ---------- */
  async function openView(subject) {
    state.viewing = subject;
    const body = el('subjectViewBody');
    el('subjectViewTitle').innerHTML = '<i class="bi bi-book me-2" style="color:' + ui.escapeHtml(subject.color) + '"></i>' + ui.escapeHtml(subject.name);
    body.innerHTML = ui.loadingState('Loading subject details…');
    state.viewModal.show();

    let data;
    try {
      const res = await SF.api.get('/subjects/' + subject.id);
      data = res.data;
    } catch (err) {
      body.innerHTML = ui.errorState(err.message);
      return;
    }

    const s = data.subject;
    let html = '<div class="d-flex flex-wrap align-items-center gap-2 mb-3">' +
      '<span class="sf-badge" style="background:' + ui.escapeHtml(s.color) + '1f;color:' + ui.escapeHtml(s.color) + '">' + ui.escapeHtml(s.code) + '</span>' +
      '<span class="fs-12 text-muted">Created ' + ui.formatDate(s.created_at) + '</span></div>' +
      (s.description ? '<p class="text-muted fs-14">' + ui.nl2br(s.description) + '</p>' : '');

    // Assignments
    html += '<h6 class="fw-700 mt-4 mb-2"><i class="bi bi-journal-text text-primary me-1"></i>Assignments (' + data.assignments.length + ')</h6>';
    html += data.assignments.length
      ? '<div class="d-grid gap-2">' + data.assignments.map((a) => '<div class="d-flex align-items-center gap-2 p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="min-w-0 flex-grow-1"><div class="fw-600 fs-14 text-truncate">' + ui.escapeHtml(a.title) + '</div><div class="fs-12 text-muted">Due ' + ui.formatDateTime(a.due_date) + '</div></div>' + ui.statusBadge(a.status) + '</div>').join('') + '</div>'
      : '<p class="fs-13 text-muted">No assignments for this subject.</p>';

    // Study plans
    html += '<h6 class="fw-700 mt-4 mb-2"><i class="bi bi-calendar3 text-info me-1"></i>Study Plans (' + data.study_plans.length + ')</h6>';
    html += data.study_plans.length
      ? '<div class="d-grid gap-2">' + data.study_plans.map((p) => '<div class="d-flex align-items-center gap-2 p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="min-w-0 flex-grow-1"><div class="fw-600 fs-14 text-truncate">' + ui.escapeHtml(p.title) + '</div><div class="fs-12 text-muted">' + ui.formatDate(p.study_date, { weekday: 'short', month: 'short', day: 'numeric' }) + ' · ' + ui.formatTime(p.start_time) + ' – ' + ui.formatTime(p.end_time) + '</div></div><span class="sf-badge ' + (p.is_completed ? 'badge-status-completed' : 'badge-status-in_progress') + '">' + (p.is_completed ? 'Completed' : 'Planned') + '</span></div>').join('') + '</div>'
      : '<p class="fs-13 text-muted">No study plans for this subject.</p>';

    // Notes
    html += '<h6 class="fw-700 mt-4 mb-2"><i class="bi bi-sticky text-warning me-1"></i>Notes (' + data.notes.length + ')</h6>';
    html += data.notes.length
      ? '<div class="d-grid gap-2">' + data.notes.map((n) => '<div class="p-2 rounded-12" style="background:var(--sf-surface-2)"><div class="fw-600 fs-14"><i class="bi bi-pin-angle-fill me-1 ' + (n.is_pinned ? 'text-warning' : 'd-none') + '"></i>' + ui.escapeHtml(n.title) + '</div><div class="fs-12 text-muted">' + ui.escapeHtml(n.excerpt || '') + '</div></div>').join('') + '</div>'
      : '<p class="fs-13 text-muted">No notes for this subject.</p>';

    body.innerHTML = html;
    el('subjectViewMeta').textContent = 'Last updated ' + ui.relativeTime(s.updated_at);
  }

  async function refreshAfterViewChange() {
    if (state.viewing) {
      const stillExists = state.items.some((s) => s.id === state.viewing.id);
      if (stillExists) await openView(state.viewing);
    }
  }

  el('subjectViewEditBtn').addEventListener('click', () => {
    const item = state.viewing;
    state.viewModal.hide();
    if (item) setTimeout(() => openForm(item), 250);
  });
  el('subjectViewDeleteBtn').addEventListener('click', () => {
    const item = state.viewing;
    state.viewModal.hide();
    if (item) setTimeout(() => deleteSubject(item), 250);
  });

  /* ---------- Form ---------- */
  function buildSwatches() {
    el('colorSwatches').innerHTML = SWATCHES.map((c) => '<button type="button" class="btn p-0 border-0 rounded-circle" data-color="' + c + '" title="' + c + '" style="width:28px;height:28px;background:' + c + ';box-shadow:0 0 0 2px var(--sf-surface),0 0 0 3px var(--sf-border)"></button>').join('');
    el('colorSwatches').querySelectorAll('[data-color]').forEach((b) => {
      b.addEventListener('click', () => { el('subjectColor').value = b.dataset.color; });
    });
  }

  function openForm(subject) {
    const form = el('subjectForm');
    state.editing = subject || null;
    form.reset();
    ui.clearFormErrors(form);
    el('subjectModalTitle').innerHTML = '<i class="bi ' + (subject ? 'bi-pencil-square' : 'bi-book') + ' text-primary me-2"></i>' + (subject ? 'Edit Subject' : 'Add Subject');
    el('subjectSubmitBtn').innerHTML = '<i class="bi bi-check-lg"></i> ' + (subject ? 'Update Subject' : 'Save Subject');

    if (subject) {
      field(form, 'name').value = subject.name;
      field(form, 'code').value = subject.code;
      field(form, 'description').value = subject.description || '';
      field(form, 'color').value = subject.color || '#6366F1';
    } else {
      field(form, 'color').value = SWATCHES[Math.floor(Math.random() * SWATCHES.length)];
    }
    state.formModal.show();
    setTimeout(() => field(form, 'name').focus(), 250);
  }

  async function submitForm(e) {
    e.preventDefault();
    const form = el('subjectForm');
    ui.clearFormErrors(form);
    if (!validate.validateAndShow(form, {
      name: 'required|max:100',
      code: 'required|max:30',
      color: 'required'
    })) return;

    const payload = {
      name: field(form, 'name').value.trim(),
      code: field(form, 'code').value.trim().toUpperCase(),
      description: field(form, 'description').value.trim() || null,
      color: field(form, 'color').value
    };

    const btn = el('subjectSubmitBtn');
    ui.setButtonLoading(btn, true, 'Saving…');
    try {
      if (state.editing) await SF.api.put('/subjects/' + state.editing.id, payload);
      else await SF.api.post('/subjects', payload);
      ui.toast(state.editing ? 'Subject updated successfully.' : 'Subject created successfully.', 'success');
      state.formModal.hide();
      await loadSubjects();
    } catch (err) {
      ui.showFormErrors(form, err);
    } finally {
      ui.setButtonLoading(btn, false);
    }
  }

  async function deleteSubject(subject) {
    const ok = await ui.confirmDialog({
      title: 'Delete subject?',
      text: '"' + subject.name + '" can only be deleted when no assignments, plans, exams, notes or sessions use it.',
      confirmText: 'Delete',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/subjects/' + subject.id);
      ui.toast('Subject "' + subject.name + '" deleted.', 'success');
      await loadSubjects();
    } catch (err) {
      ui.toast(err.message, 'danger', 6000);
    }
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'subjects', 'Subjects', 'Organise your courses with colors and codes');

    state.formModal = new bootstrap.Modal(el('subjectModal'));
    state.viewModal = new bootstrap.Modal(el('subjectViewModal'));
    validate.bindLiveClear(el('subjectForm'));
    el('subjectForm').addEventListener('submit', submitForm);
    el('newSubjectBtn').addEventListener('click', () => openForm(null));
    buildSwatches();

    let searchTimer = null;
    el('subjectSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.search = e.target.value.trim(); loadSubjects(); }, 350);
    });

    await loadSubjects();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
