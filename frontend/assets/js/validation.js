/* StudyFlow client-side form validation helpers */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};

  const rules = {
    required: (v) => (v === undefined || v === null || String(v).trim() === '') ? 'This field is required.' : '',
    email: (v) => !v || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Enter a valid email address.',
    min: (v, len) => !v || String(v).length >= Number(len) ? '' : 'Must be at least ' + len + ' characters.',
    max: (v, len) => !v || String(v).length <= Number(len) ? '' : 'Must not exceed ' + len + ' characters.',
    numeric: (v) => !v || !isNaN(Number(v)) ? '' : 'Enter a valid number.',
    minValue: (v, n) => v === '' || v === null || v === undefined || Number(v) >= Number(n) ? '' : 'Value must be at least ' + n + '.',
    maxValue: (v, n) => v === '' || v === null || v === undefined || Number(v) <= Number(n) ? '' : 'Value must be at most ' + n + '.',
    date: (v) => !v || !isNaN(new Date(v).getTime()) ? '' : 'Enter a valid date.',
    url: (v) => !v || /^https?:\/\/.+/i.test(v) ? '' : 'Enter a valid URL.',
    matches: (v, other) => v === other ? '' : 'Values do not match.',
    time: (v) => !v || /^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/.test(v) ? '' : 'Enter a valid time.'
  };

  /**
   * Validate a form against a rules map.
   * rule format: { field: 'required|email|min:8|matches:password' }
   * Returns { valid, errors: {field: message} }
   */
  function validate(form, ruleMap) {
    const errors = {};
    Object.keys(ruleMap).forEach((field) => {
      const input = form.querySelector('[name="' + field + '"]');
      if (!input) return;
      const value = input.type === 'checkbox' ? input.checked : input.value;
      const fieldRules = ruleMap[field].split('|');
      for (const raw of fieldRules) {
        const [name, arg] = raw.split(':');
        const fn = rules[name];
        if (!fn) continue;
        let val = value;
        if (name === 'matches') {
          const other = form.querySelector('[name="' + arg + '"]');
          val = other ? other.value : '';
          const msg = value === val ? '' : 'Values do not match.';
          if (msg) { errors[field] = msg; break; }
          continue;
        }
        const msg = fn(value, arg);
        if (msg) {
          errors[field] = msg;
          break;
        }
      }
    });
    return { valid: Object.keys(errors).length === 0, errors: errors };
  }

  function showErrors(form, errors) {
    SF.ui.clearFormErrors(form);
    Object.keys(errors).forEach((field) => {
      const input = form.querySelector('[name="' + field + '"]');
      if (!input) return;
      input.classList.add('is-invalid');
      const fb = document.createElement('div');
      fb.className = 'invalid-feedback d-block';
      fb.setAttribute('data-client', '1');
      fb.textContent = errors[field];
      input.insertAdjacentElement('afterend', fb);
    });
  }

  function validateAndShow(form, ruleMap) {
    const res = validate(form, ruleMap);
    if (!res.valid) showErrors(form, res.errors);
    return res.valid;
  }

  /* Live clear of error when user edits a field */
  function bindLiveClear(form) {
    if (!form) return;
    form.querySelectorAll('.form-control, .form-select, .form-check-input').forEach((input) => {
      input.addEventListener('input', () => {
        input.classList.remove('is-invalid');
        const next = input.nextElementSibling;
        if (next && next.getAttribute('data-client')) next.remove();
      });
    });
  }

  /* Password strength meter (0 - 4) */
  function passwordStrength(pw) {
    if (!pw) return 0;
    let score = 0;
    if (pw.length >= 8) score++;
    if (pw.length >= 12) score++;
    if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++;
    if (/\d/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    return Math.min(score, 4);
  }

  SF.validate = { rules, validate, showErrors, validateAndShow, bindLiveClear, passwordStrength };
})();
