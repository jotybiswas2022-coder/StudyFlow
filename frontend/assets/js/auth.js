/* StudyFlow authentication helpers */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const cfg = window.SF_CONFIG;

  function getStoredUser() {
    try { return JSON.parse(localStorage.getItem(cfg.STORAGE_USER) || 'null'); } catch (e) { return null; }
  }

  function setUser(user) {
    if (user) localStorage.setItem(cfg.STORAGE_USER, JSON.stringify(user));
    else localStorage.removeItem(cfg.STORAGE_USER);
  }

  async function login(email, password) {
    const res = await SF.api.post('/login', { email: email, password: password }, { skipAuthRedirect: true });
    SF.api.setToken(res.data.token);
    setUser(res.data.user);
    return res.data.user;
  }

  async function register(payload) {
    const res = await SF.api.post('/register', payload, { skipAuthRedirect: true });
    SF.api.setToken(res.data.token);
    setUser(res.data.user);
    return res.data.user;
  }

  async function logout() {
    try {
      await SF.api.post('/logout', {}, { skipAuthRedirect: true });
    } catch (e) { /* token may already be invalid */ }
    SF.api.setToken(null);
    setUser(null);
    location.href = 'login.html';
  }

  async function fetchUser() {
    const res = await SF.api.get('/user');
    setUser(res.data);
    return res.data;
  }

  function isLoggedIn() {
    return !!SF.api.getToken();
  }

  /* Redirect to dashboard if already logged in (for public auth pages) */
  async function redirectIfLoggedIn() {
    if (!isLoggedIn()) return false;
    try {
      await fetchUser();
      location.href = 'dashboard.html';
      return true;
    } catch (e) {
      return false;
    }
  }

  /* Guard an authenticated page. Returns the current user. */
  async function requireAuth() {
    if (!isLoggedIn()) {
      location.href = 'login.html';
      throw new Error('Not authenticated');
    }
    try {
      return await fetchUser();
    } catch (e) {
      SF.api.setToken(null);
      setUser(null);
      location.href = 'login.html';
      throw e;
    }
  }

  SF.auth = { login, register, logout, fetchUser, isLoggedIn, requireAuth, redirectIfLoggedIn, getStoredUser, setUser };
})();
