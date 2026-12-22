/* StudyFlow API client: wraps fetch, auth headers and consistent errors */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const cfg = window.SF_CONFIG;

  function getToken() {
    return localStorage.getItem(cfg.STORAGE_TOKEN);
  }

  function setToken(token) {
    if (token) localStorage.setItem(cfg.STORAGE_TOKEN, token);
    else localStorage.removeItem(cfg.STORAGE_TOKEN);
  }

  function buildQuery(params) {
    if (!params) return '';
    const q = new URLSearchParams();
    Object.keys(params).forEach((key) => {
      const value = params[key];
      if (value === undefined || value === null || value === '') return;
      q.append(key, value);
    });
    const str = q.toString();
    return str ? '?' + str : '';
  }

  class ApiError extends Error {
    constructor(message, status, errors, payload) {
      super(message);
      this.name = 'ApiError';
      this.status = status || 0;
      this.errors = errors || {};
      this.payload = payload || null;
    }
    firstError(field) {
      if (field && this.errors[field] && this.errors[field].length) return this.errors[field][0];
      const keys = Object.keys(this.errors);
      return keys.length ? this.errors[keys[0]][0] : this.message;
    }
  }

  async function request(method, path, data, options) {
    options = options || {};
    const url = cfg.API_BASE.replace(/\/$/, '') + '/' + String(path).replace(/^\//, '');
    const headers = { Accept: 'application/json' };
    const token = getToken();
    if (token) headers.Authorization = 'Bearer ' + token;

    let body = null;
    if (data instanceof FormData) {
      body = data;
    } else if (data !== undefined && data !== null && method !== 'GET') {
      headers['Content-Type'] = 'application/json';
      body = JSON.stringify(data);
    }

    let response;
    try {
      response = await fetch(url + buildQuery(options.query), {
        method: method,
        headers: headers,
        body: body
      });
    } catch (networkError) {
      throw new ApiError('Cannot reach the server. Check your connection and that the backend is running.', 0);
    }

    let payload = null;
    const text = await response.text();
    try { payload = text ? JSON.parse(text) : null; } catch (e) { payload = null; }

    if (!response.ok) {
      const message = (payload && (payload.message || payload.error)) || ('Request failed (' + response.status + ')');
      const errors = (payload && payload.errors) || {};
      if (response.status === 401 && !options.skipAuthRedirect) {
        setToken(null);
        localStorage.removeItem(cfg.STORAGE_USER);
        if (!/login\.html|register\.html|index\.html|forgot-password\.html|reset-password\.html/.test(location.pathname)) {
          location.href = 'login.html?expired=1';
        }
      }
      throw new ApiError(message, response.status, errors, payload);
    }

    return payload || {};
  }

  SF.api = {
    get(path, query, options) { return request('GET', path, null, Object.assign({ query: query }, options)); },
    post(path, data, options) { return request('POST', path, data || {}, options); },
    put(path, data, options) { return request('PUT', path, data || {}, options); },
    patch(path, data, options) { return request('PATCH', path, data || {}, options); },
    del(path, data, options) { return request('DELETE', path, data || null, options); },
    getToken, setToken, ApiError
  };
})();
