/* StudyFlow dashboard page */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;

  let weeklyChart = null;
  let statusChart = null;

  function greeting() {
    const h = new Date().getHours();
    if (h >= 5 && h < 12) return 'Good morning';
    if (h >= 12 && h < 17) return 'Good afternoon';
    if (h >= 17 && h < 21) return 'Good evening';
    return 'Good night';
  }

  let greetingUser = null;

  // Keep the greeting and date in sync with the real clock.
  function refreshGreeting(user) {
    if (user) greetingUser = user;
    const now = new Date();
    setText('welcomeDate', greeting().toUpperCase() + ' · ' + ui.formatDateLong(now).toUpperCase());
    if (greetingUser) setText('welcomeName', greetingUser.name.split(' ')[0]);
  }

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  }

  function renderCharts(data) {
    if (!window.Chart) return;
    SF.charts.applyDefaults();
    const c = SF.charts.colors();

    // Weekly activity bar chart
    const weekly = data.weekly_activity || [];
    SF.charts.track('weeklyChart', () => {
      if (weeklyChart) weeklyChart.destroy();
      const ctx = document.getElementById('weeklyChart');
      if (!ctx) return;
      weeklyChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: weekly.map((d) => d.label),
          datasets: [{
            label: 'Minutes studied',
            data: weekly.map((d) => d.minutes),
            backgroundColor: (context) => {
              const chart = context.chart;
              const { ctx: cc, chartArea } = chart;
              if (!chartArea) return c.primary;
              const g = cc.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
              g.addColorStop(0, 'rgba(99, 102, 241, .55)');
              g.addColorStop(1, 'rgba(139, 92, 246, .95)');
              return g;
            },
            hoverBackgroundColor: c.primary,
            borderRadius: 8,
            maxBarThickness: 38
          }]
        },
        options: {
          plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (item) => ' ' + ui.formatMinutes(item.parsed.y) + ' studied' } }
          },
          scales: {
            x: { grid: { display: false }, border: { display: false }, ticks: { color: c.muted } },
            y: { beginAtZero: true, grid: { color: c.grid }, border: { display: false }, ticks: { color: c.muted, precision: 0, callback: (v) => v + 'm' } }
          }
        }
      });
    });

    // Assignment status doughnut
    const st = data.assignment_breakdown.status;
    const total = st.pending + st.in_progress + st.completed;
    SF.charts.track('statusChart', () => {
      if (statusChart) statusChart.destroy();
      const ctx = document.getElementById('statusChart');
      if (!ctx) return;
      statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Completed', 'In Progress', 'Pending'],
          datasets: [{
            data: [st.completed, st.in_progress, st.pending],
            backgroundColor: [c.success, c.info, c.warning],
            borderWidth: 0,
            hoverOffset: 6
          }]
        },
        options: {
          cutout: '68%',
          plugins: {
            legend: { position: 'bottom', labels: { color: c.muted, padding: 14 } },
            tooltip: {
              callbacks: {
                label: (item) => {
                  const pct = total ? Math.round((item.parsed / total) * 100) : 0;
                  return ' ' + item.label + ': ' + item.parsed + ' (' + pct + '%)';
                }
              }
            }
          }
        }
      });
    });
  }

  function renderLists(data) {
    // Today's schedule
    const scheduleEl = document.getElementById('todayScheduleList');
    if (!data.today_schedule.length) {
      scheduleEl.innerHTML = ui.emptyState({
        icon: 'bi-calendar3',
        title: 'No study plans for today',
        text: 'Plan a study block to get the most out of your day.',
        action: '<a href="planner" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Add study plan</a>'
      });
    } else {
      scheduleEl.innerHTML = data.today_schedule.map((p) => {
        const color = (p.subject && p.subject.color) || '#6366F1';
        return '<div class="list-item">' +
          '<span class="li-icon" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '"><i class="bi ' + (p.is_completed ? 'bi-check-circle' : 'bi-clock') + '"></i></span>' +
          '<div class="min-w-0 flex-grow-1"><p class="li-title text-truncate">' + ui.escapeHtml(p.title) + '</p>' +
          '<p class="li-sub">' + ui.formatTime(p.start_time) + ' – ' + ui.formatTime(p.end_time) + (p.subject ? ' · ' + ui.escapeHtml(p.subject.name) : '') + '</p></div>' +
          '<span class="sf-badge ' + (p.is_completed ? 'badge-status-completed' : 'badge-status-in_progress') + '">' + (p.is_completed ? 'Completed' : 'Upcoming') + '</span>' +
          '</div>';
      }).join('');
    }

    // Upcoming exams
    const examsEl = document.getElementById('upcomingExamsList');
    if (!data.upcoming_exams.length) {
      examsEl.innerHTML = ui.emptyState({ icon: 'bi-mortarboard', title: 'No upcoming exams', text: 'Add your exam dates to get a countdown and reminders.' });
    } else {
      examsEl.innerHTML = data.upcoming_exams.map((e) => {
        const d = e.days_remaining;
        const urgent = d <= 3;
        return '<div class="list-item">' +
          '<span class="li-icon ' + (urgent ? 'bg-soft-danger' : 'bg-soft-secondary') + '"><i class="bi bi-mortarboard"></i></span>' +
          '<div class="min-w-0 flex-grow-1"><p class="li-title text-truncate">' + ui.escapeHtml(e.title) + '</p>' +
          '<p class="li-sub">' + ui.formatDate(e.exam_date) + (e.exam_time ? ' · ' + ui.formatTime(e.exam_time) : '') + (e.subject ? ' · ' + ui.escapeHtml(e.subject.name) : '') + '</p></div>' +
          '<span class="sf-badge ' + (urgent ? 'badge-priority-high' : 'bg-soft-primary') + '">' + (d <= 0 ? 'Today' : 'In ' + d + ' day' + (d === 1 ? '' : 's')) + '</span>' +
          '</div>';
      }).join('');
    }

    // Upcoming assignments (+ overdue first)
    const assignEl = document.getElementById('upcomingAssignmentsList');
    const items = [];
    data.overdue_assignments.forEach((a) => items.push({ a, overdue: true }));
    data.upcoming_assignments.forEach((a) => items.push({ a, overdue: false }));
    if (!items.length) {
      assignEl.innerHTML = ui.emptyState({
        icon: 'bi-journal-check',
        title: 'No pending deadlines',
        text: 'You have no upcoming assignments. Add a new assignment to stay organised.',
        action: '<a href="assignments" class="btn btn-soft-primary btn-sm"><i class="bi bi-plus-lg"></i> Add assignment</a>'
      });
    } else {
      assignEl.innerHTML = items.slice(0, 6).map(({ a, overdue }) => {
        return '<div class="list-item">' +
          '<span class="li-icon ' + (overdue ? 'bg-soft-danger' : 'bg-soft-primary') + '"><i class="bi ' + (overdue ? 'bi-exclamation-circle' : 'bi-journal-text') + '"></i></span>' +
          '<div class="min-w-0 flex-grow-1"><p class="li-title text-truncate">' + ui.escapeHtml(a.title) + '</p>' +
          '<p class="li-sub">' + (overdue ? '<span class="overdue-text">Overdue · </span>' : 'Due ') + ui.formatDateTime(a.due_date) + (a.subject ? ' · ' + ui.escapeHtml(a.subject.name) : '') + '</p></div>' +
          ui.priorityBadge(a.priority) +
          '</div>';
      }).join('');
    }

    // Recent activities
    const actEl = document.getElementById('recentActivityList');
    if (!data.recent_activities.length) {
      actEl.innerHTML = ui.emptyState({ icon: 'bi-activity', title: 'No recent activity', text: 'Your assignments, notes and study sessions will appear here.' });
    } else {
      actEl.innerHTML = data.recent_activities.map((a) => {
        return '<div class="list-item">' +
          '<span class="li-icon ' + ui.escapeHtml(a.color) + '"><i class="bi ' + ui.escapeHtml(a.icon) + '"></i></span>' +
          '<div class="min-w-0 flex-grow-1"><p class="li-title text-truncate">' + ui.escapeHtml(a.title) + '</p>' +
          '<p class="li-sub text-truncate">' + ui.escapeHtml(a.description) + '</p></div>' +
          '<span class="fs-12 text-muted text-nowrap">' + ui.relativeTime(a.created_at) + '</span>' +
          '</div>';
      }).join('');
    }
  }

  function render(data, user) {
    const s = data.stats;

    // Welcome
    refreshGreeting(user);
    let sub = "Let's make today a productive study day.";
    if (s.overdue_assignments > 0) sub = 'You have ' + s.overdue_assignments + ' overdue assignment' + (s.overdue_assignments === 1 ? '' : 's') + '. Let\'s catch up!';
    else if (s.upcoming_exams > 0) sub = 'You have ' + s.upcoming_exams + ' upcoming exam' + (s.upcoming_exams === 1 ? '' : 's') + ' to prepare for.';
    else if (s.completed_assignments > 0) sub = 'Great job! You have completed ' + s.completed_assignments + ' assignment' + (s.completed_assignments === 1 ? '' : 's') + '.';
    setText('welcomeSub', sub);

    // Daily goal
    setText('goalText', Math.round(s.today_study_minutes) + ' / ' + s.daily_goal_minutes + ' min');
    const bar = document.getElementById('goalBar');
    if (bar) bar.style.width = s.goal_percent + '%';
    setText('goalPercent', s.goal_percent + '% complete');
    const remaining = Math.max(0, s.daily_goal_minutes - s.today_study_minutes);
    setText('goalRemaining', remaining > 0 ? ui.formatMinutes(remaining) + ' to go' : 'Goal reached!');
    SF.layout.setGoalProgress(s.today_study_minutes, s.daily_goal_minutes);

    // Stats cards
    setText('statTotalAssignments', s.total_assignments);
    setText('statCompletionRate', s.completion_rate + '% completion rate');
    setText('statCompleted', s.completed_assignments);
    setText('statInProgress', s.in_progress_assignments + ' in progress');
    setText('statPending', s.pending_assignments);
    setText('statOverdue', s.overdue_assignments > 0 ? s.overdue_assignments + ' overdue' : 'Nothing overdue');
    setText('statUpcomingExams', s.upcoming_exams);
    setText('statStudyHours', ui.formatHours(s.total_study_minutes));
    setText('statWeekHours', ui.formatMinutes(s.week_study_minutes) + ' this week');
    setText('statStreak', s.current_streak + (s.current_streak === 1 ? ' day' : ' days'));
    setText('statTodayMinutes', ui.formatMinutes(s.today_study_minutes) + ' studied today');

    renderCharts(data);
    renderLists(data);
  }

  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'dashboard', 'Dashboard', 'Your study overview at a glance');

    async function load() {
      const errEl = document.getElementById('dashboardError');
      if (errEl) errEl.innerHTML = '';
      try {
        const res = await SF.api.get('/dashboard');
        render(res.data, user);
        SF.layout.loadNotifications();
      } catch (err) {
        if (errEl) {
          errEl.innerHTML = '<div class="sf-card mb-4">' + ui.errorState(err.message, 'dashRetry') + '</div>';
          const retry = document.getElementById('dashRetry');
          if (retry) retry.addEventListener('click', load);
        }
      }
    }

    // Water ripple when the welcome hero is clicked
    const hero = document.getElementById('welcomeCard');
    if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      hero.addEventListener('click', (e) => {
        const rect = hero.getBoundingClientRect();
        const size = 180;
        const ripple = document.createElement('span');
        ripple.className = 'dash-ripple';
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (e.clientX - rect.left) + 'px';
        ripple.style.top = (e.clientY - rect.top) + 'px';
        hero.appendChild(ripple);
        setTimeout(() => ripple.remove(), 700);
      });
    }

    await load();

    // Update the greeting when the clock moves to another part of the day
    setInterval(() => refreshGreeting(), 30000);

    // Refresh when user comes back to the tab (e.g. after finishing a pomodoro)
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) load();
    });
  }

  document.addEventListener('DOMContentLoaded', init);
})();
