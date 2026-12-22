/* StudyFlow frontend configuration */
window.SF_CONFIG = {
  // Base URL of the Laravel backend API
  API_BASE: localStorage.getItem('sf_api_base') || 'http://127.0.0.1:8000/api',
  APP_NAME: 'StudyFlow',
  TAGLINE: 'Plan Better. Study Smarter. Achieve More.',
  STORAGE_TOKEN: 'sf_token',
  STORAGE_USER: 'sf_user',
  STORAGE_THEME: 'sf_theme'
};
