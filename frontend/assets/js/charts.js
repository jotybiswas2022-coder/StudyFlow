/* StudyFlow Chart.js helpers (theme aware) */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};

  function isDark() {
    return document.documentElement.getAttribute('data-bs-theme') === 'dark';
  }

  function colors() {
    return {
      dark: isDark(),
      text: isDark() ? '#E2E8F0' : '#0F172A',
      muted: isDark() ? '#94A3B8' : '#64748B',
      grid: isDark() ? 'rgba(148, 163, 184, .14)' : 'rgba(15, 23, 42, .07)',
      primary: '#6366F1',
      secondary: '#8B5CF6',
      success: '#10B981',
      warning: '#F59E0B',
      danger: '#EF4444',
      info: '#0EA5E9'
    };
  }

  function applyDefaults() {
    if (!window.Chart) return;
    const c = colors();
    Chart.defaults.font.family = "'Inter', -apple-system, 'Segoe UI', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = c.muted;
    Chart.defaults.borderColor = c.grid;
    Chart.defaults.plugins.tooltip.backgroundColor = c.dark ? '#1E293B' : '#0F172A';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    Chart.defaults.plugins.tooltip.titleFont = { weight: '700' };
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.legend.labels.boxHeight = 8;
    Chart.defaults.maintainAspectRatio = false;
  }

  function gradient(ctx, from, to) {
    const chart = ctx.chart;
    const area = chart.chartArea;
    if (!area) return from;
    const g = chart.ctx.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0, from);
    g.addColorStop(1, to);
    return g;
  }

  /* Re-render charts when theme changes */
  const registry = new Map();
  function track(canvasId, factory) {
    registry.set(canvasId, factory);
    try { factory(); } catch (e) { /* chart will retry on theme change */ }
  }
  function redrawAll() {
    applyDefaults();
    registry.forEach((factory) => {
      try { factory(); } catch (e) { /* ignore */ }
    });
  }
  document.addEventListener('sf:theme-changed', redrawAll);

  SF.charts = { colors, applyDefaults, gradient, track, redrawAll, isDark };
})();
