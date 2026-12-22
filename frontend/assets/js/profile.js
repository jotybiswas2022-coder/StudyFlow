/* StudyFlow profile page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;

  const el = (id) => document.getElementById(id);
  let currentUser = null;

  function renderUser(user) {
    currentUser = user;
    el('profileAvatarWrap').innerHTML = ui.avatarHtml(user, 'sf-avatar-lg');
    el('profileName').textContent = user.name;
    el('profileEmail').textContent = user.email;
    el('profileJoined').textContent = ui.formatDate(user.created_at, { month: 'long', day: 'numeric', year: 'numeric' });
    el('profileGoal').textContent = ui.formatMinutes(user.daily_study_goal_minutes) + ' per day';
    el('avatarRemoveBtn').classList.toggle('d-none', !user.avatar_url);
    el('profileNameInput').value = user.name;
    el('profileEmailInput').value = user.email;
    SF.layout.applyUser(user);
  }

  /* ---------- Avatar upload ---------- */
  function bindAvatar() {
    el('avatarPickBtn').addEventListener('click', () => el('avatarInput').click());

    el('avatarInput').addEventListener('change', async (e) => {
      const file = e.target.files && e.target.files[0];
      el('avatarError').innerHTML = '';
      if (!file) return;

      const allowed = ['image/jpeg', 'image/png', 'image/webp'];
      if (!allowed.includes(file.type)) {
        el('avatarError').innerHTML = '<div class="alert alert-danger py-2 mb-0 fs-13">Please choose a JPG, PNG or WEBP image.</div>';
        e.target.value = '';
        return;
      }
      if (file.size > 2 * 1024 * 1024) {
        el('avatarError').innerHTML = '<div class="alert alert-danger py-2 mb-0 fs-13">The image must not be larger than 2 MB.</div>';
        e.target.value = '';
        return;
      }

      const btn = el('avatarPickBtn');
      ui.setButtonLoading(btn, true, 'Uploading…');
      try {
        const fd = new FormData();
        fd.append('avatar', file);
        const res = await SF.api.post('/profile/avatar', fd);
        renderUser(res.data);
        ui.toast('Profile image updated.', 'success');
        SF.layout.loadNotifications();
      } catch (err) {
        el('avatarError').innerHTML = '<div class="alert alert-danger py-2 mb-0 fs-13">' + ui.escapeHtml(err.firstError('avatar') || err.message) + '</div>';
      } finally {
        ui.setButtonLoading(btn, false);
        e.target.value = '';
      }
    });

    el('avatarRemoveBtn').addEventListener('click', async () => {
      const ok = await ui.confirmDialog({ title: 'Remove profile photo?', text: 'Your initials will be shown instead.', confirmText: 'Remove', danger: true });
      if (!ok) return;
      try {
        const res = await SF.api.del('/profile/avatar');
        renderUser(res.data);
        ui.toast('Profile image removed.', 'success');
      } catch (err) { ui.toast(err.message, 'danger'); }
    });
  }

  /* ---------- Profile form ---------- */
  function bindProfileForm() {
    const form = el('profileForm');
    validate.bindLiveClear(form);
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(form);
      if (!validate.validateAndShow(form, { name: 'required|max:100', email: 'required|email' })) return;

      const btn = el('profileSaveBtn');
      ui.setButtonLoading(btn, true, 'Saving…');
      try {
        const res = await SF.api.put('/profile', {
          name: form.elements['name'].value.trim(),
          email: form.elements['email'].value.trim()
        });
        renderUser(res.data);
        ui.toast('Profile updated successfully.', 'success');
      } catch (err) {
        ui.showFormErrors(form, err);
      } finally {
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Password form ---------- */
  function bindPasswordForm() {
    const form = el('passwordForm');
    validate.bindLiveClear(form);
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const input = el(btn.dataset.togglePassword);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
      });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(form);
      if (!validate.validateAndShow(form, {
        current_password: 'required',
        password: 'required|min:8',
        password_confirmation: 'required|matches:password'
      })) return;

      if (form.elements['password'].value === form.elements['current_password'].value) {
        validate.showErrors(form, { password: 'The new password must be different from the current password.' });
        return;
      }

      const btn = el('passwordSaveBtn');
      ui.setButtonLoading(btn, true, 'Updating…');
      try {
        await SF.api.put('/profile/password', {
          current_password: form.elements['current_password'].value,
          password: form.elements['password'].value,
          password_confirmation: form.elements['password_confirmation'].value
        });
        ui.toast('Password changed successfully. Other devices were signed out.', 'success', 5000);
        form.reset();
      } catch (err) {
        ui.showFormErrors(form, err);
      } finally {
        ui.setButtonLoading(btn, false);
      }
    });
  }

  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'profile', 'Profile', 'Manage your personal information and password');
    renderUser(user);
    bindAvatar();
    bindProfileForm();
    bindPasswordForm();

    try {
      const res = await SF.api.get('/user');
      renderUser(res.data);
    } catch (e) { /* keep cached user */ }
  }

  document.addEventListener('DOMContentLoaded', init);
})();
