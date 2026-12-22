/* StudyFlow notes page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;
  const PER_PAGE = 9;

  const state = {
    page: 1,
    search: '',
    subjectId: '',
    pinnedOnly: false,
    items: [],
    subjects: [],
    editing: null,
    modal: null
  };

  const el = (id) => document.getElementById(id);
  const field = (form, name) => form.elements[name];

  async function loadSubjects() {
    try {
      const res = await SF.api.get('/subjects');
      state.subjects = res.data || [];
      const opts = state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
      el('noteSubjectFilter').innerHTML = '<option value="">All subjects</option>' + opts;
      el('noteSubject').innerHTML = '<option value="">No subject</option>' + opts;
    } catch (e) { /* ignore */ }
  }

  async function loadNotes() {
    const grid = el('notesGrid');
    grid.innerHTML = '<div class="col-12"><div class="sf-card">' + ui.loadingState('Loading notes…') + '</div></div>';

    const query = { page: state.page, per_page: PER_PAGE };
    if (state.search) query.search = state.search;
    if (state.subjectId) query.subject_id = state.subjectId;
    if (state.pinnedOnly) query.pinned = 1;

    let res;
    try {
      res = await SF.api.get('/notes', query);
    } catch (err) {
      grid.innerHTML = '<div class="col-12"><div class="sf-card">' + ui.errorState(err.message, 'noteRetry') + '</div></div>';
      const retry = el('noteRetry');
      if (retry) retry.addEventListener('click', loadNotes);
      return;
    }

    state.items = res.data || [];
    const total = res.meta ? res.meta.total : state.items.length;
    el('noteCount').textContent = total + ' note' + (total === 1 ? '' : 's');

    if (!state.items.length) {
      grid.innerHTML = '<div class="col-12"><div class="sf-card">' + ui.emptyState({
        icon: 'bi-sticky',
        title: state.search || state.subjectId || state.pinnedOnly ? 'No notes match your filters' : 'No notes yet',
        text: state.search || state.subjectId || state.pinnedOnly ? 'Try changing the search or filters.' : 'Write your first note to capture key ideas, formulas and summaries.',
        action: '<button class="btn btn-primary btn-sm" id="noteEmptyAdd"><i class="bi bi-plus-lg"></i> New Note</button>'
      }) + '</div></div>';
      const addBtn = el('noteEmptyAdd');
      if (addBtn) addBtn.addEventListener('click', () => openEditor(null));
      el('notesPagination').innerHTML = '';
      return;
    }

    grid.innerHTML = state.items.map((n) => {
      const color = (n.subject && n.subject.color) || '#6366F1';
      return '<div class="col-md-6 col-xl-4">' +
        '<div class="sf-card sf-card-hover note-card" data-id="' + n.id + '">' +
        '<button class="pin-btn ' + (n.is_pinned ? 'pinned' : '') + '" data-pin="' + n.id + '" title="' + (n.is_pinned ? 'Unpin note' : 'Pin note') + '" aria-label="Pin note"><i class="bi ' + (n.is_pinned ? 'bi-pin-angle-fill' : 'bi-pin-angle') + '"></i></button>' +
        '<div class="note-title">' + ui.escapeHtml(n.title) + '</div>' +
        '<div class="mb-2">' + (n.subject ? '<span class="subject-chip"><span class="subject-dot" style="background:' + ui.escapeHtml(color) + '"></span>' + ui.escapeHtml(n.subject.name) + '</span>' : '<span class="fs-12 text-muted">No subject</span>') + '</div>' +
        '<div class="note-excerpt mb-3">' + (n.content ? ui.escapeHtml(n.content) : '<span class="opacity-60">Empty note</span>') + '</div>' +
        '<div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color:var(--sf-border)!important">' +
        '<span class="fs-12 text-muted"><i class="bi bi-clock me-1"></i>Updated ' + ui.relativeTime(n.updated_at) + '</span>' +
        '<div class="d-flex gap-1">' +
        '<button class="btn btn-icon btn-sm btn-soft-primary" data-edit="' + n.id + '" title="Edit note"><i class="bi bi-pencil"></i></button>' +
        '<button class="btn btn-icon btn-sm btn-soft-danger" data-del="' + n.id + '" title="Delete note"><i class="bi bi-trash3"></i></button>' +
        '</div></div></div></div>';
    }).join('');

    bindCardActions();
    ui.renderPagination(el('notesPagination'), res.meta, (p) => { state.page = p; loadNotes(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  function bindCardActions() {
    document.querySelectorAll('#notesGrid .note-card').forEach((card) => {
      const id = parseInt(card.dataset.id, 10);
      const note = state.items.find((n) => n.id === id);
      card.addEventListener('click', (e) => {
        if (e.target.closest('[data-pin]') || e.target.closest('[data-edit]') || e.target.closest('[data-del]')) return;
        if (note) openEditor(note);
      });
    });
    document.querySelectorAll('#notesGrid [data-pin]').forEach((btn) => {
      btn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const note = state.items.find((n) => n.id === parseInt(btn.dataset.pin, 10));
        if (!note) return;
        ui.setButtonLoading(btn, true, '');
        try {
          await SF.api.patch('/notes/' + note.id + '/pin');
          ui.toast(note.is_pinned ? 'Note unpinned.' : 'Note pinned.', 'success');
          await loadNotes();
        } catch (err) { ui.setButtonLoading(btn, false); ui.toast(err.message, 'danger'); }
      });
    });
    document.querySelectorAll('#notesGrid [data-edit]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const note = state.items.find((n) => n.id === parseInt(btn.dataset.edit, 10));
        if (note) openEditor(note);
      });
    });
    document.querySelectorAll('#notesGrid [data-del]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const note = state.items.find((n) => n.id === parseInt(btn.dataset.del, 10));
        if (note) deleteNote(note);
      });
    });
  }

  /* ---------- Editor ---------- */
  const contentEl = el('noteContent');
  const charCount = el('noteCharCount');
  function updateCharCount() {
    charCount.textContent = contentEl.value.length.toLocaleString() + ' characters';
  }
  contentEl.addEventListener('input', updateCharCount);

  function openEditor(note) {
    const form = el('noteForm');
    state.editing = note || null;
    form.reset();
    ui.clearFormErrors(form);
    el('noteModalTitle').innerHTML = '<i class="bi ' + (note ? 'bi-pencil-square' : 'bi-sticky') + ' text-primary me-2"></i>' + (note ? 'Edit Note' : 'New Note');
    el('noteSubmitBtn').innerHTML = '<i class="bi bi-check-lg"></i> ' + (note ? 'Update Note' : 'Save Note');
    el('noteDeleteBtn').classList.toggle('d-none', !note);
    el('noteMetaInfo').textContent = note ? 'Created ' + ui.formatDateTime(note.created_at) + ' · Updated ' + ui.formatDateTime(note.updated_at) : '';

    if (note) {
      field(form, 'title').value = note.title;
      field(form, 'subject_id').value = note.subject_id || '';
      field(form, 'content').value = note.content || '';
      field(form, 'is_pinned').checked = !!note.is_pinned;
    }
    updateCharCount();
    state.modal.show();
    setTimeout(() => field(form, 'title').focus(), 250);
  }

  async function submitNote(e) {
    e.preventDefault();
    const form = el('noteForm');
    ui.clearFormErrors(form);
    if (!validate.validateAndShow(form, { title: 'required|max:180' })) return;

    const payload = {
      title: field(form, 'title').value.trim(),
      subject_id: field(form, 'subject_id').value ? parseInt(field(form, 'subject_id').value, 10) : null,
      content: field(form, 'content').value,
      is_pinned: field(form, 'is_pinned').checked
    };

    const btn = el('noteSubmitBtn');
    ui.setButtonLoading(btn, true, 'Saving…');
    try {
      if (state.editing) await SF.api.put('/notes/' + state.editing.id, payload);
      else await SF.api.post('/notes', payload);
      ui.toast(state.editing ? 'Note updated successfully.' : 'Note created successfully.', 'success');
      state.modal.hide();
      await loadNotes();
    } catch (err) {
      ui.showFormErrors(form, err);
    } finally {
      ui.setButtonLoading(btn, false);
    }
  }

  el('noteDeleteBtn').addEventListener('click', () => {
    const note = state.editing;
    state.modal.hide();
    if (note) setTimeout(() => deleteNote(note), 250);
  });

  async function deleteNote(note) {
    const ok = await ui.confirmDialog({
      title: 'Delete note?',
      text: '"' + note.title + '" will be permanently deleted.',
      confirmText: 'Delete',
      danger: true
    });
    if (!ok) return;
    try {
      await SF.api.del('/notes/' + note.id);
      ui.toast('Note deleted.', 'success');
      if (state.items.length === 1 && state.page > 1) state.page--;
      await loadNotes();
    } catch (err) { ui.toast(err.message, 'danger'); }
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'notes', 'Notes', 'Capture ideas, formulas and summaries');

    state.modal = new bootstrap.Modal(el('noteModal'));
    validate.bindLiveClear(el('noteForm'));
    el('noteForm').addEventListener('submit', submitNote);
    el('newNoteBtn').addEventListener('click', () => openEditor(null));

    let searchTimer = null;
    el('noteSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.search = e.target.value.trim(); state.page = 1; loadNotes(); }, 350);
    });
    el('noteSubjectFilter').addEventListener('change', (e) => { state.subjectId = e.target.value; state.page = 1; loadNotes(); });
    el('notePinnedOnly').addEventListener('change', (e) => { state.pinnedOnly = e.target.checked; state.page = 1; loadNotes(); });

    await loadSubjects();
    await loadNotes();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
