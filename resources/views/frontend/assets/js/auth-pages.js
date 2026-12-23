/* Focusly authentication pages: login, register, forgot password, reset password */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const validate = SF.validate;

  /* Theme toggles on auth pages */
  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => ui.toggleTheme());
  });

  /* Redirect logged-in users back to dashboard if login page is restored from cache */
  window.addEventListener('pageshow', (e) => {
    if (e.persisted && document.getElementById('loginForm') && SF.auth.isLoggedIn()) {
      location.replace('dashboard');
    }
  });

  /* Show/hide password buttons */
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
    });
  });

  /* ---------- Login ---------- */
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    SF.auth.redirectIfLoggedIn();

    const params = new URLSearchParams(location.search);
    const alertBox = document.getElementById('loginAlert');
    if (params.get('expired') === '1' && alertBox) {
      alertBox.classList.remove('d-none');
      alertBox.innerHTML = '<i class="bi bi-clock-history me-1"></i>Your session expired. Please log in again.';
    }
    if (params.get('reset') === '1' && alertBox) {
      alertBox.classList.remove('d-none');
      alertBox.className = 'alert alert-success mb-3';
      alertBox.innerHTML = '<i class="bi bi-check-circle me-1"></i>Your password was reset. Log in with your new password.';
    }
    if (params.get('registered') === '1' && alertBox) {
      alertBox.classList.remove('d-none');
      alertBox.className = 'alert alert-success mb-3';
      alertBox.innerHTML = '<i class="bi bi-check-circle me-1"></i>Account created. Log in to continue.';
    }

    validate.bindLiveClear(loginForm);

    const demoBtn = document.getElementById('useDemoBtn');
    if (demoBtn) {
      demoBtn.addEventListener('click', () => {
        loginForm.querySelector('[name="email"]').value = 'demo@focusly.test';
        loginForm.querySelector('[name="password"]').value = 'password123';
        ui.toast('Demo account filled in. Click Sign In to continue.', 'info');
      });
    }

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(loginForm);
      if (!validate.validateAndShow(loginForm, {
        email: 'required|email',
        password: 'required|min:8'
      })) return;

      const btn = loginForm.querySelector('button[type="submit"]');
      ui.setButtonLoading(btn, true, 'Signing in…');
      try {
        const user = await SF.auth.login(
          loginForm.querySelector('[name="email"]').value.trim(),
          loginForm.querySelector('[name="password"]').value
        );
        ui.toast('Welcome back, ' + user.name + '!', 'success', 1500);
        setTimeout(() => { location.href = 'dashboard'; }, 350);
      } catch (err) {
        ui.showFormErrors(loginForm, err);
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Register ---------- */
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    SF.auth.redirectIfLoggedIn();
    validate.bindLiveClear(registerForm);

    const pw = registerForm.querySelector('[name="password"]');
    const meter = document.getElementById('pwStrength');
    const meterLabel = document.getElementById('pwStrengthLabel');
    if (pw && meter) {
      pw.addEventListener('input', () => {
        const score = validate.passwordStrength(pw.value);
        const pct = [0, 25, 50, 75, 100][score];
        const colors = ['#E2E8F0', '#EF4444', '#F59E0B', '#0EA5E9', '#10B981'];
        const labels = ['', 'Weak password', 'Fair password', 'Good password', 'Strong password'];
        meter.style.width = pct + '%';
        meter.style.background = colors[score];
        meterLabel.textContent = labels[score];
      });
    }

    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(registerForm);
      if (!validate.validateAndShow(registerForm, {
        name: 'required|max:100',
        email: 'required|email',
        password: 'required|min:8',
        password_confirmation: 'required|matches:password'
      })) return;

      const btn = registerForm.querySelector('button[type="submit"]');
      ui.setButtonLoading(btn, true, 'Creating account…');
      try {
        const user = await SF.auth.register({
          name: registerForm.querySelector('[name="name"]').value.trim(),
          email: registerForm.querySelector('[name="email"]').value.trim(),
          password: pw.value,
          password_confirmation: registerForm.querySelector('[name="password_confirmation"]').value
        });
        ui.toast('Welcome to Focusly, ' + user.name + '!', 'success', 1500);
        setTimeout(() => { location.href = 'dashboard'; }, 350);
      } catch (err) {
        ui.showFormErrors(registerForm, err);
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Forgot password ---------- */
  const forgotForm = document.getElementById('forgotForm');
  if (forgotForm) {
    validate.bindLiveClear(forgotForm);
    const successBox = document.getElementById('forgotSuccess');

    forgotForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      ui.clearFormErrors(forgotForm);
      if (!validate.validateAndShow(forgotForm, { email: 'required|email' })) return;

      const btn = forgotForm.querySelector('button[type="submit"]');
      ui.setButtonLoading(btn, true, 'Sending…');
      try {
        const res = await SF.api.post('/forgot-password', {
          email: forgotForm.querySelector('[name="email"]').value.trim()
        }, { skipAuthRedirect: true });
        forgotForm.classList.add('d-none');
        if (successBox) {
          successBox.classList.remove('d-none');
          let extra = '';
          if (res.data && res.data.reset_url) {
            extra = '<div class="alert alert-info mt-3 mb-0 text-start">' +
              '<div class="fw-700 mb-1"><i class="bi bi-tools me-1"></i>Local development mode</div>' +
              '<div class="fs-13 mb-2">Email delivery is logged locally. Use this secure link to reset your password:</div>' +
              '<a href="' + ui.escapeHtml(res.data.reset_url) + '" class="btn btn-soft-primary btn-sm w-100" id="devResetLink">Open reset link</a>' +
              '</div>';
          }
          successBox.innerHTML = '<div class="text-center py-3">' +
            '<div class="state-icon bg-soft-success text-success mx-auto mb-3" style="width:60px;height:60px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-envelope-check"></i></div>' +
            '<h5 class="fw-700">Check your inbox</h5>' +
            '<p class="text-muted fs-14">If an account exists for <strong>' + ui.escapeHtml(forgotForm.querySelector('[name="email"]').value.trim()) + '</strong>, we sent a password reset link.</p>' +
            extra +
            '<a href="login" class="btn btn-soft-secondary mt-3"><i class="bi bi-arrow-left"></i> Back to login</a></div>';
          const devLink = document.getElementById('devResetLink');
          if (devLink) {
            devLink.addEventListener('click', (ev) => {
              // keep navigation working even if served from a different host name
              ev.preventDefault();
              const url = new URL(res.data.reset_url);
              location.href = url.pathname.split('/').pop() + url.search;
            });
          }
        }
      } catch (err) {
        ui.showFormErrors(forgotForm, err);
        ui.setButtonLoading(btn, false);
      }
    });
  }

  /* ---------- Reset password ---------- */
  const resetForm = document.getElementById('resetForm');
  if (resetForm) {
    const params = new URLSearchParams(location.search);
    const token = params.get('token') || '';
    const email = params.get('email') || '';
    const invalidBox = document.getElementById('resetInvalid');

    if (!token || !email) {
      resetForm.classList.add('d-none');
      if (invalidBox) {
        invalidBox.classList.remove('d-none');
        invalidBox.innerHTML = '<div class="text-center py-3"><div class="state-icon bg-soft-danger text-danger mx-auto mb-3" style="width:60px;height:60px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem"><i class="bi bi-link-45deg"></i></div>' +
          '<h5 class="fw-700">Invalid reset link</h5><p class="text-muted fs-14">This password reset link is missing or incomplete.</p>' +
          '<a href="forgot-password" class="btn btn-primary">Request a new link</a></div>';
      }
    } else {
      validate.bindLiveClear(resetForm);
      resetForm.querySelector('[name="email"]').value = email;

      resetForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        ui.clearFormErrors(resetForm);
        if (!validate.validateAndShow(resetForm, {
          password: 'required|min:8',
          password_confirmation: 'required|matches:password'
        })) return;

        const btn = resetForm.querySelector('button[type="submit"]');
        ui.setButtonLoading(btn, true, 'Saving…');
        try {
          await SF.api.post('/reset-password', {
            token: token,
            email: email,
            password: resetForm.querySelector('[name="password"]').value,
            password_confirmation: resetForm.querySelector('[name="password_confirmation"]').value
          }, { skipAuthRedirect: true });
          ui.toast('Password reset successfully. You can now log in.', 'success');
          setTimeout(() => { location.href = 'login?reset=1'; }, 900);
        } catch (err) {
          ui.showFormErrors(resetForm, err);
          ui.setButtonLoading(btn, false);
        }
      });
    }
  }
})();
