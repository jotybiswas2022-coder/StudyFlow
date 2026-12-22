/* StudyFlow assignments page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;
  const PER_PAGE = 8;

  const state = {
    page: 1,
    search: '',
    subjectId: '',
    priority: '',
    status: '',
    sort: 'due_date_asc',
    overdue: false,
    items: [],
    subjects: [],
    editing: null,
    viewing: null,
    formModal: null,
    viewModal: null
  };

  const el = (id) => document.getElementById(id);
  const field = (form, name) => form.elements[name];

  async function loadSubjects() {
    try {
      const res = await SF.api.get('/subjects');
      state.subjects = res.data || [];
      const opts = state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
      el('asgSubject').innerHTML = '<option value="">All subjects</option>' + opts;
      el('asgFormSubject').innerHTML = '<option value="">No subject</option>' + opts;
    } catch (e) { ui.toast('Could not load subjects for the filter.', 'danger'); }
  }

  async function loadAssignments() {
    const tbody = el('asgTableBody');
    tbody.innerHTML = '<tr><td colspan="5">' + ui.loadingState('Loading assignments…') + '</td></tr>';
    const query = {
      page: state.page,
      per_page: PER_PAGE,
      search: state.search,
      subject_id: state.subjectId,
      priority: state.priority,
      status: state.status,
      sort: state.sort
    };
    if (state.overdue) query.overdue = 1;

    let res;
    try {
      res = await SF.api.get('/assignments', query);
    } catch (err) {
      tbody.innerHTML = '<tr><td colspan="5">' + ui.errorState(err.message, 'asgRetry') + '</td></tr>';
      const retry = el('asgRetry');
      if (retry) retry.addEventListener('click', loadAssignments);
      return;
    }

    state.items = res.data || [];
    const total = res.meta ? res.meta.total : state.items.length;
    const overdueCount = state.items.filter((a) => a.is_overdue).length;
    el('asgSummary').innerHTML = '<i class="bi bi-info-circle me-1"></i>' + total + ' assignment' + (total === 1 ? '' : 's') + ' found' +
      (overdueCount ? ' · <span class="overdue-text">' + overdueCount + ' overdue on this page</span>' : '');

    if (!state.items.length) {
      tbody.innerHTML = '<tr><td colspan="5">' + ui.emptyState({
        icon: 'bi-journal-check',
        title: 'No assignments found',
        text: 'Add your first assignment or change the filters to see more results.',
        action: '<button class="btn btn-primary btn-sm" id="asgEmptyAdd"><i class="bi bi-plus-lg"></i> Add Assignment</button>'
      }) + '</td></tr>';
      el('asgPagination').innerHTML = '';
      const addBtn = el('asgEmptyAdd');
      if (addBtn) addBtn.addEventListener('click', () => openForm(null));
      return;
    }

    tbody.innerHTML = state.items.map((a) => {
      const subj = a.subject ? '<span class="subject-chip mt-1"><span class="subject-dot" style="background:' + ui.escapeHtml(a.subject.color) + '"></span>' + ui.escapeHtml(a.subject.name) + '</span>' : '';
      const overdueBadge = a.is_overdue ? ' <span class="sf-badge badge-priority-high ms-1"><i class="bi bi-exclamation-triangle"></i>Overdue</span>' : '';
      const attachment = a.has_attachment ? ' <i class="bi bi-paperclip text-muted" title="' + ui.escapeHtml(a.attachment_name || 'Attachment') + '"></i>' : '';
      return '<tr class="' + (a.is_overdue ? 'overdue-row' : '') + '">' +
        '<td data-label="Assignment"><div class="fw-600">' + ui.escapeHtml(a.title) + overdueBadge + attachment + '</div>' +
        '<div class="fs-12 text-muted">' + (a.subject ? '' : '<span class="fs-12 text-muted">No subject</span>') + '</div>' + subj + '</td>' +
        '<td data-label="Due date"><div class="fw-600 ' + (a.is_overdue ? 'overdue-text' : '') + '">' + ui.formatDateTime(a.due_date) + '</div>' +
        '<div class="fs-12 ' + (a.is_overdue ? 'overdue-text' : 'text-muted') + '">' + dueText(a) + '</div></td>' +
        '<td data-label="Priority">' + ui.priorityBadge(a.priority) + '</td>' +
        '<td data-label="Status">' + ui.statusBadge(a.status) + '</td>' +
        '<td class="text-end" data-label="Actions"><div class="d-inline-flex gap-1">' +
        (a.status !== 'completed'
          ? '<button class="btn btn-icon btn-sm btn-soft-success" data-action="complete" data-id="' + a.id + '" title="Mark as completed"><i class="bi bi-check2"></i></button>'
          : '<button class="btn btn-icon btn-sm btn-soft-secondary" data-action="reopen" data-id="' + a.id + '" title="Reopen assignment"><i class="bi bi-arrow-counterclockwise"></i></button>') +
        '<button class="btn btn-icon btn-sm btn-soft-primary" data-action="view" data-id="' + a.id + '" title="View details"><i class="bi bi-eye"></i></button>' +
        '<button class="btn btn-icon btn-sm btn-soft-primary" data-action="edit" data-id="' + a.id + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
        '<button class="btn btn-icon btn-sm btn-soft-danger" data-action="delete" data-id="' + a.id + '" title="Delete"><i class="bi bi-trash3"></i></button>' +
        '</div></td></tr>';
    }).join('');

    bindRowActions();
    ui.renderPagination(el('asgPagination'), res.meta, (p) => { state.page = p; loadAssignments(); });
  }

  function dueText(a) {
    if (a.status === 'completed') return 'Completed ' + (a.completed_at ? ui.relativeTime(a.completed_at) : '');
    if (a.is_overdue) return 'Overdue by ' + Math.abs(a.days_until_due) + ' day' + (Math.abs(a.days_until_due) === 1 ? '' : 's');
    if (a.days_until_due === 0) return 'Due today';
    if (a.days_until_due === 1) return 'Due tomorrow';
    return 'Due in ' + a.days_until_due + ' days';
  }

  function findItem(id) {
    return state.items.find((a) => a.id === id);
  }

  async function updateStatus(item, status, btn) {
    if (btn) ui.setButtonLoading(btn, true, '');
    try {
      await SF.api.patch('/assignments/' + item.id + '/status', { status: status });
      ui.toast('Status changed to ' + status.replace('_', ' ') + '.', 'success');
      await loadAssignments();
      SF.layout.loadNotifications();
    } catch (err) {
      if (btn) ui.setButtonLoading(btn, false);
      ui.toast(err.message, 'danger');
    }
  }

  function bindRowActions() {
    document.querySelectorAll('#asgTableBody [data-action]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const item = findItem(parseInt(btn.dataset.id, 10));
        if (!item) return;
        const action = btn.dataset.action;
        if (action === 'complete') updateStatus(item, 'completed', btn);
        else if (action === 'reopen') updateStatus(item, 'pending', btn);
        else if (action === 'view') openView(item);
        else if (action === 'edit') openForm(item);
        else if (action === 'delete') deleteItem(item);
      });
    });
  }

  /* ---------- View details ---------- */
  function openView(item) {
    state.viewing = item;
    const overdueBadge = item.is_overdue ? '<span class="sf-badge badge-priority-high"><i class="bi bi-exclamation-triangle"></i>Overdue</span>' : '';
    let html = '<div class="d-flex flex-wrap align-items-center gap-2 mb-3">' + ui.priorityBadge(item.priority) + ui.statusBadge(item.status) + overdueBadge + (item.subject ? ui.subjectChip(item.subject) : '') + '</div>' +
      '<h4 class="fw-800 mb-3">' + ui.escapeHtml(item.title) + '</h4>' +
      '<div class="row g-3 mb-3">' +
      '<div class="col-sm-6"><div class="p-3 rounded-12" style="background:var(--sf-surface-2)"><div class="fs-12 text-muted fw-700 text-uppercase">Due date</div><div class="fw-600 ' + (item.is_overdue ? 'overdue-text' : '') + '">' + ui.formatDateTime(item.due_date) + '</div><div class="fs-12 ' + (item.is_overdue ? 'overdue-text' : 'text-muted') + '">' + dueText(item) + '</div></div></div>' +
      '<div class="col-sm-6"><div class="p-3 rounded-12" style="background:var(--sf-surface-2)"><div class="fs-12 text-muted fw-700 text-uppercase">Created</div><div class="fw-600">' + ui.formatDateTime(item.created_at) + '</div><div class="fs-12 text-muted">Last updated ' + ui.relativeTime(item.updated_at) + '</div></div></div>' +
      '</div>' +
      '<div class="mb-3"><div class="fs-12 text-muted fw-700 text-uppercase mb-1">Description</div>' +
      (item.description ? '<div class="fs-14" style="line-height:1.6">' + ui.nl2br(item.description) + '</div>' : '<div class="text-muted fs-14">No description provided.</div>') + '</div>';

    if (item.has_attachment) {
      html += '<div class="p-3 rounded-12 d-flex align-items-center gap-3" style="background:var(--sf-surface-2)">' +
        '<span class="stat-icon bg-soft-primary" style="width:40px;height:40px;font-size:1.05rem"><i class="bi bi-paperclip"></i></span>' +
        '<div class="min-w-0 flex-grow-1"><div class="fw-600 fs-14 text-truncate">' + ui.escapeHtml(item.attachment_name || 'Attachment') + '</div><div class="fs-12 text-muted">Attached file</div></div>' +
        '<a href="' + ui.escapeHtml(item.attachment_url) + '" target="_blank" rel="noopener" class="btn btn-soft-primary btn-sm"><i class="bi bi-download"></i> Download</a></div>';
    }

    el('asgViewBody').innerHTML = html;

    const statuses = [['pending', 'Pending'], ['in_progress', 'In Progress'], ['completed', 'Completed']];
    el('asgViewStatusBtns').innerHTML = statuses.map(([value, label]) =>
      '<button class="btn btn-sm ' + (item.status === value ? 'btn-primary' : 'btn-soft-secondary') + '" data-status="' + value + '">' + label + '</button>'
    ).join('');
    el('asgViewStatusBtns').querySelectorAll('[data-status]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        if (btn.dataset.status === state.viewing.status) return;
        await updateStatus(state.viewing, btn.dataset.status, btn);
        state.viewModal.hide();
      });
    });

    state.viewModal.show();
  }

  el('asgViewEditBtn').addEventListener('click', () => {
    const item = state.viewing;
    state.viewModal.hide();
    if (item) setTimeout(() => openForm(item), 250);
  });
  el('asgViewDeleteBtn').addEventListener('click', () => {
    const item = state.viewing;
    state.viewModal.hide();
    if (item) setTimeout(() => deleteItem(item), 250);
  });

  /* ---------- Create / edit ---------- */
  function openForm(item) {
    const form = el('asgForm');
    state.editing = item || null;
    form.reset();
    ui.clearFormErrors(form);
    el('asgModalTitle').innerHTML = '<i class="bi ' + (item ? 'bi-pencil-square' : 'bi-journal-plus') + ' text-primary me-2"></i>' + (item ? 'Edit Assignment' : 'Add Assignment');
    el('asgSubmitBtn').innerHTML = '<i class="bi bi-check-lg"></i> ' + (item ? 'Update Assignment' : 'Save Assignment');

    if (item) {
      field(form, 'title').value = item.title;
      field(form, 'subject_id').value = item.subject_id || '';
      field(form, 'due_date').value = toLocalInput(item.due_date);
      field(form, 'priority').value = item.priority;
      field(form, 'status').value = item.status;
      field(form, 'description').value = item.description || '';
      const exist = el('asgExistingAttachment');
      if (item.has_attachment) {
        exist.classList.remove('d-none');
        exist.innerHTML = '<div class="d-flex align-items-center gap-2 fs-13"><i class="bi bi-paperclip text-muted"></i><span class="text-truncate">' + ui.escapeHtml(item.attachment_name || 'Current attachment') + '</span>' +
          '<a href="' + ui.escapeHtml(item.attachment_url) + '" target="_blank" rel="noopener" class="fw-600">View</a>' +
          '<span class="text-muted">· choose a new file to replace it</span></div>';
      } else {
        exist.classList.add('d-none');
        exist.innerHTML = '';
      }
    } else {
      field(form, 'due_date').value = defaultDue();
      field(form, 'priority').value = 'medium';
      field(form, 'status').value = 'pending';
      el('asgExistingAttachment').classList.add('d-none');
    }

    state.formModal.show();
    setTimeout(() => field(form, 'title').focus(), 250);
  }

  function toLocalInput(iso) {
    if (!iso) return '';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return '';
    const pad = (n) => String(n).padStart(2, '0');
    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
  }

  function defaultDue() {
    const d = new Date();
    d.setDate(d.getDate() + 3);
    d.setHours(23, 59, 0, 0);
    return toLocalInput(d.toISOString());
  }

  async function submitForm(e) {
    e.preventDefault();
    const form = el('asgForm');
    ui.clearFormErrors(form);

    if (!validate.validateAndShow(form, {
      title: 'required|max:180',
      due_date: 'required',
      priority: 'required',
      status: 'required'
    })) return;

    const fileInput = field(form, 'attachment');
    const file = fileInput.files && fileInput.files[0];
    if (file) {
      if (file.size > 5 * 1024 * 1024) {
        validate.showErrors(form, { attachment: 'The attachment must not be larger than 5 MB.' });
        return;
      }
      const allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt', 'zip', 'jpg', 'jpeg', 'png'];
      const ext = (file.name.split('.').pop() || '').toLowerCase();
      if (!allowedExt.includes(ext)) {
        validate.showErrors(form, { attachment: 'The attachment must be a PDF, Word, PowerPoint, TXT, ZIP, JPG or PNG file.' });
        return;
      }
    }

    const payload = {
      title: field(form, 'title').value.trim(),
      subject_id: field(form, 'subject_id').value ? parseInt(field(form, 'subject_id').value, 10) : null,
      due_date: field(form, 'due_date').value,
      priority: field(form, 'priority').value,
      status: field(form, 'status').value,
      description: field(form, 'description').value.trim()
    };

    const btn = el('asgSubmitBtn');
    ui.setButtonLoading(btn, true, 'Saving…');
    try {
      if (state.editing) {
        if (file) {
          const fd = new FormData();
          Object.keys(payload).forEach((k) => fd.append(k, payload[k] === null ? '' : payload[k]));
          fd.append('_method', 'PUT');
          fd.append('attachment', file);
          await SF.api.post('/assignments/' + state.editing.id, fd);
        } else {
          await SF.api.put('/assignments/' + state.editing.id, payload);
        }
      } else if (file) {
        const fd = new FormData();
        Object.keys(payload).forEach((k) => fd.append(k, payload[k] === null ? '' : payload[k]));
        fd.append('attachment', file);
        await SF.api.post('/assignments', fd);
      } else {
        await SF.api.post('/assignments', payload);
      }
      ui.toast(state.editing ? 'Assignment updated successfully.' : 'Assignment created successfully.', 'success');
      state.formModal.hide();
      await loadAssignments();
      SF.layout.loadNotifications();
    } catch (err) {
      ui.showFormErrors(form, err);
    } finally {
      ui.setButtonLoading(btn, false);
    }
  }

  async function deleteItem(item) {
    const ok = await ui.confirmDialog({
      title: 'Delete assignment?',
      text: '"' + item.title + '" and its attachment will be permanently removed.',
      confirmText: 'Delete',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/assignments/' + item.id);
      ui.toast('Assignment deleted.', 'success');
      if (state.items.length === 1 && state.page > 1) state.page--;
      await loadAssignments();
      SF.layout.loadNotifications();
    } catch (err) { ui.toast(err.message, 'danger'); }
  }

  /* ---------- Filters ---------- */
  function bindFilters() {
    let searchTimer = null;
    el('asgSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.search = e.target.value.trim(); state.page = 1; loadAssignments(); }, 350);
    });
    el('asgSubject').addEventListener('change', (e) => { state.subjectId = e.target.value; state.page = 1; loadAssignments(); });
    el('asgPriority').addEventListener('change', (e) => { state.priority = e.target.value; state.page = 1; loadAssignments(); });
    el('asgStatus').addEventListener('change', (e) => { state.status = e.target.value; state.page = 1; loadAssignments(); });
    el('asgSort').addEventListener('change', (e) => { state.sort = e.target.value; state.page = 1; loadAssignments(); });
    el('asgOverdue').addEventListener('change', (e) => { state.overdue = e.target.checked; state.page = 1; loadAssignments(); });
    el('asgClear').addEventListener('click', () => {
      state.search = ''; state.subjectId = ''; state.priority = ''; state.status = ''; state.sort = 'due_date_asc'; state.overdue = false; state.page = 1;
      el('asgSearch').value = ''; el('asgSubject').value = ''; el('asgPriority').value = ''; el('asgStatus').value = ''; el('asgSort').value = 'due_date_asc'; el('asgOverdue').checked = false;
      loadAssignments();
    });
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'assignments', 'Assignments', 'Track every task, deadline and priority in one place');

    state.formModal = new bootstrap.Modal(el('asgModal'));
    state.viewModal = new bootstrap.Modal(el('asgViewModal'));
    validate.bindLiveClear(el('asgForm'));
    el('asgForm').addEventListener('submit', submitForm);
    el('newAsgBtn').addEventListener('click', () => openForm(null));

    window.SF_ASG = { openForm };

    bindFilters();
    await loadSubjects();
    await loadAssignments();
  }

  // Expose for inline "add" buttons inside empty state
  window.SF_ASG = { openForm: () => {} };

  document.addEventListener('DOMContentLoaded', init);
})();
