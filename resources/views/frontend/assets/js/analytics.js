/* StudyFlow analytics page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;

  const state = {
    period: 'week',
    anchorDate: ui.toDateInput(new Date()),
    anchorMonth: ui.toDateInput(new Date()).slice(0, 7),
    customFrom: '',
    customTo: ''
  };

  const el = (id) => document.getElementById(id);
  let lastData = null;
  const charts = { trend: null, assignment: null, subject: null };

  function buildQuery() {
    if (state.period === 'custom' && state.customFrom && state.customTo) {
      return { from: state.customFrom, to: state.customTo };
    }
    if (state.period === 'month') {
      return { period: 'month', date: state.anchorMonth + '-01' };
    }
    return { period: 'week', date: state.anchorDate };
  }

  function syncPeriodControls() {
    document.querySelectorAll('#periodTabs [data-period]').forEach((b) => b.classList.toggle('active', b.dataset.period === state.period));
    el('anchorWeekWrap').classList.toggle('d-none', state.period !== 'week');
    el('anchorMonthWrap').classList.toggle('d-none', state.period !== 'month');
    el('customWrap').classList.toggle('d-none', state.period !== 'custom');
  }

  async function load() {
    const errEl = el('analyticsError');
    errEl.innerHTML = '';
    try {
      const res = await SF.api.get('/analytics', buildQuery());
      lastData = res.data;
      render(res.data);
    } catch (err) {
      errEl.innerHTML = '<div class="sf-card mb-4">' + ui.errorState(err.message, 'analyticsRetry') + '</div>';
      const retry = el('analyticsRetry');
      if (retry) retry.addEventListener('click', load);
    }
  }

  function render(data) {
    const s = data.summary;

    // Range label
    const fromD = ui.parseDate(data.from), toD = ui.parseDate(data.to);
    el('rangeLabel').textContent = fromD.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ' – ' + toD.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

    // Summary cards
    el('sumToday').textContent = ui.formatHours(s.today_minutes);
    el('sumGoal').textContent = s.today_minutes >= s.daily_goal_minutes ? 'Daily goal reached' : 'Goal: ' + s.daily_goal_minutes + ' min';
    el('sumWeek').textContent = ui.formatHours(s.week_minutes);
    el('sumMonth').textContent = ui.formatHours(s.month_minutes);
    el('sumCompletion').textContent = s.completion_rate + '%';
    el('sumCompletionSub').textContent = s.completed_assignments + ' of ' + s.total_assignments + ' assignments';
    el('sumConsistency').textContent = s.consistency_percent + '%';
    el('sumConsistencySub').textContent = s.days_studied + ' of ' + s.days_in_period + ' days studied';
    el('sumStreak').textContent = s.current_streak + ' day' + (s.current_streak === 1 ? '' : 's');
    SF.layout.setGoalProgress(s.today_minutes, s.daily_goal_minutes);

    el('sumPeriodMinutes').textContent = ui.formatMinutes(s.period_minutes);
    el('sumSessions').textContent = s.sessions_count;
    el('sumAverage').textContent = ui.formatMinutes(s.average_daily_minutes);
    if (s.best_day) {
      el('sumBestDay').textContent = ui.formatMinutes(s.best_day.minutes);
      el('sumBestDaySub').textContent = ui.formatDate(s.best_day.date, { weekday: 'short', month: 'short', day: 'numeric' });
    } else {
      el('sumBestDay').textContent = '—';
      el('sumBestDaySub').textContent = 'No sessions in this period';
    }

    renderTrendChart(data);
    renderAssignmentChart(data);
    renderSubjectChart(data);
    renderBreakdowns(data);
  }

  const emptyPlugin = {
    id: 'sfEmpty',
    afterDraw(chart, args, opts) {
      const dataPoints = chart.data.datasets.reduce((sum, d) => sum + (d.data || []).filter((v) => v > 0).length, 0);
      if (dataPoints > 0) return;
      const { ctx, width, height } = chart;
      ctx.save();
      ctx.textAlign = 'center';
      ctx.fillStyle = SF.charts.colors().muted;
      ctx.font = "600 13px 'Inter', sans-serif";
      ctx.fillText(opts && opts.text ? opts.text : 'No data for this period yet', width / 2, height / 2);
      ctx.restore();
    }
  };

  function renderTrendChart(data) {
    SF.charts.applyDefaults();
    const c = SF.charts.colors();
    SF.charts.track('trendChart', () => {
      if (charts.trend) charts.trend.destroy();
      const ctx = el('trendChart');
      if (!ctx) return;
      const labels = data.trend.map((d) => d.date === data.trend[0].date ? ui.formatDate(d.date, { month: 'short', day: 'numeric' }) : (data.trend.length > 14 ? ui.formatDate(d.date, { month: 'short', day: 'numeric' }) : ui.parseDate(d.date).toLocaleDateString('en-US', { weekday: 'short' })));
      charts.trend = new Chart(ctx, {
        data: {
          labels: labels,
          datasets: [
            {
              type: 'bar',
              label: 'Study minutes',
              data: data.trend.map((d) => d.minutes),
              backgroundColor: 'rgba(99, 102, 241, .75)',
              hoverBackgroundColor: '#6366F1',
              borderRadius: 6,
              maxBarThickness: 34,
              yAxisID: 'y'
            },
            {
              type: 'line',
              label: 'Assignments completed',
              data: data.trend.map((d) => d.assignments_completed),
              borderColor: '#10B981',
              backgroundColor: '#10B981',
              borderWidth: 2.5,
              tension: .35,
              pointRadius: data.trend.length > 20 ? 2 : 4,
              pointHoverRadius: 6,
              yAxisID: 'y1'
            }
          ]
        },
        options: {
          plugins: {
            legend: { position: 'top', align: 'end', labels: { color: c.muted } },
            tooltip: {
              callbacks: {
                label: (item) => item.dataset.label === 'Study minutes'
                  ? ' Studied: ' + ui.formatMinutes(item.parsed.y)
                  : ' Assignments completed: ' + item.parsed.y
              }
            },
            sfEmpty: { text: 'No study sessions in this period yet' }
          },
          scales: {
            x: { grid: { display: false }, border: { display: false }, ticks: { color: c.muted, maxRotation: 0, autoSkip: true, maxTicksLimit: 14 } },
            y: { beginAtZero: true, position: 'left', grid: { color: c.grid }, border: { display: false }, ticks: { color: c.muted, precision: 0, callback: (v) => v + 'm' }, title: { display: true, text: 'Minutes', color: c.muted } },
            y1: { beginAtZero: true, position: 'right', grid: { display: false }, border: { display: false }, ticks: { color: c.muted, precision: 0 }, title: { display: true, text: 'Assignments', color: c.muted } }
          }
        },
        plugins: [emptyPlugin]
      });
    });
  }

  function renderAssignmentChart(data) {
    SF.charts.applyDefaults();
    const c = SF.charts.colors();
    SF.charts.track('assignmentChart', () => {
      if (charts.assignment) charts.assignment.destroy();
      const ctx = el('assignmentChart');
      if (!ctx) return;
      const st = data.assignment_status;
      const total = st.pending + st.in_progress + st.completed;
      charts.assignment = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Completed', 'In Progress', 'Pending'],
          datasets: [{ data: [st.completed, st.in_progress, st.pending], backgroundColor: [c.success, c.info, c.warning], borderWidth: 0, hoverOffset: 6 }]
        },
        options: {
          cutout: '66%',
          plugins: {
            legend: { position: 'bottom', labels: { color: c.muted, padding: 14 } },
            tooltip: { callbacks: { label: (item) => ' ' + item.label + ': ' + item.parsed + ' (' + (total ? Math.round((item.parsed / total) * 100) : 0) + '%)' } },
            sfEmpty: { text: 'No assignments yet' }
          }
        },
        plugins: [emptyPlugin]
      });
    });
  }

  function renderSubjectChart(data) {
    SF.charts.applyDefaults();
    const c = SF.charts.colors();
    SF.charts.track('subjectChart', () => {
      if (charts.subject) charts.subject.destroy();
      const ctx = el('subjectChart');
      if (!ctx) return;
      const items = data.subject_time || [];
      charts.subject = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: items.length ? items.map((i) => i.name) : ['No data'],
          datasets: [{
            data: items.length ? items.map((i) => i.minutes) : [1],
            backgroundColor: items.length ? items.map((i) => i.color) : [c.grid],
            borderWidth: 0,
            hoverOffset: 6
          }]
        },
        options: {
          cutout: '62%',
          plugins: {
            legend: { position: 'bottom', labels: { color: c.muted, padding: 12 } },
            tooltip: {
              enabled: items.length > 0,
              callbacks: { label: (item) => ' ' + item.label + ': ' + ui.formatMinutes(item.parsed) + ' (' + (items[item.dataIndex] ? items[item.dataIndex].percentage : 0) + '%)' }
            },
            sfEmpty: { text: 'No study time recorded in this period' }
          }
        },
        plugins: [emptyPlugin]
      });
    });
  }

  function renderBreakdowns(data) {
    const items = data.subject_time || [];
    el('subjectTotalLabel').textContent = items.length ? ui.formatMinutes(data.summary.period_minutes) + ' total in this period' : '';
    if (!items.length) {
      el('subjectBreakdown').innerHTML = '<p class="fs-13 text-muted mb-0">Complete Pomodoro focus sessions to see your subject-wise study time.</p>';
    } else {
      el('subjectBreakdown').innerHTML = items.map((i) => {
        return '<div class="mb-3">' +
          '<div class="d-flex justify-content-between align-items-center mb-1">' +
          '<span class="fw-600 fs-14"><span class="subject-dot me-2" style="background:' + ui.escapeHtml(i.color) + '"></span>' + ui.escapeHtml(i.name) + '</span>' +
          '<span class="fs-13 text-muted">' + ui.formatMinutes(i.minutes) + ' · ' + i.sessions + ' session' + (i.sessions === 1 ? '' : 's') + ' · ' + i.percentage + '%</span>' +
          '</div>' +
          '<div class="progress" style="height:8px"><div class="progress-bar" style="width:' + i.percentage + '%;background:' + ui.escapeHtml(i.color) + '"></div></div>' +
          '</div>';
      }).join('');
    }

    const pr = data.priority_breakdown;
    const rows = [['high', 'High', '#EF4444'], ['medium', 'Medium', '#F59E0B'], ['low', 'Low', '#10B981']];
    el('priorityBreakdown').innerHTML = rows.map(([key, label, color]) => {
      const row = pr[key] || { total: 0, completed: 0 };
      const pct = row.total ? Math.round((row.completed / row.total) * 100) : 0;
      return '<div class="mb-3">' +
        '<div class="d-flex justify-content-between align-items-center mb-1">' +
        '<span class="fw-600 fs-14">' + label + ' priority</span>' +
        '<span class="fs-13 text-muted">' + row.completed + ' / ' + row.total + ' completed (' + pct + '%)</span>' +
        '</div>' +
        '<div class="progress" style="height:8px"><div class="progress-bar" style="width:' + pct + '%;background:' + color + '"></div></div>' +
        '</div>';
    }).join('');
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'analytics', 'Analytics', 'Understand your study habits with real data');

    el('anchorDate').value = state.anchorDate;
    el('anchorMonth').value = state.anchorMonth;

    document.querySelectorAll('#periodTabs [data-period]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.period = btn.dataset.period;
        syncPeriodControls();
        if (state.period !== 'custom') load();
      });
    });

    el('applyFilterBtn').addEventListener('click', () => {
      if (state.period === 'week') {
        state.anchorDate = el('anchorDate').value || ui.toDateInput(new Date());
      } else if (state.period === 'month') {
        state.anchorMonth = el('anchorMonth').value || ui.toDateInput(new Date()).slice(0, 7);
      } else {
        const from = el('customFrom').value, to = el('customTo').value;
        if (!from || !to) { ui.toast('Choose both a start date and an end date.', 'warning'); return; }
        if (from > to) { ui.toast('The start date must be before the end date.', 'warning'); return; }
        state.customFrom = from; state.customTo = to;
      }
      load();
    });

    syncPeriodControls();
    await load();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
