/* StudyFlow landing page interactions */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;
  const auth = SF.auth;

  /* Theme toggle */
  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => ui.toggleTheme());
  });

  /* Navbar scroll style */
  const nav = document.getElementById('landingNav');
  const onScroll = () => {
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 24);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Mobile nav close on link click */
  document.querySelectorAll('#landingNav .navbar-collapse .nav-link').forEach((link) => {
    link.addEventListener('click', () => {
      const el = document.getElementById('landingNavMenu');
      if (el && el.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(el).hide();
      }
    });
  });

  /* Reveal on scroll */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('visible'));
  }

  /* Auth-aware header buttons */
  (async () => {
    if (!auth.isLoggedIn()) return;
    try {
      await auth.fetchUser();
      document.querySelectorAll('[data-auth="guest"]').forEach((el) => el.classList.add('d-none'));
      document.querySelectorAll('[data-auth="user"]').forEach((el) => el.classList.remove('d-none'));
    } catch (e) { /* stay as guest */ }
  })();

  /* Smooth scroll offset for fixed navbar */
  document.querySelectorAll('a[href^="#"]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const id = a.getAttribute('href');
      if (!id || id === '#') return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - 76;
      window.scrollTo({ top: top, behavior: 'smooth' });
    });
  });

  /* Year in footer */
  const yearEl = document.getElementById('footerYear');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* Animated study bars in hero preview */
  const bars = document.querySelectorAll('.pd-bar');
  if (bars.length) {
    const heights = [42, 68, 50, 82, 60, 92, 74];
    bars.forEach((bar, i) => { bar.style.height = heights[i % heights.length] + '%'; });
  }
})();
