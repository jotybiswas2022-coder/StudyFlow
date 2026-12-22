/* StudyFlow Pomodoro timer & study session tracking */
(function () {
  'use strict';

  const SF = window.SF = window.SF || {};
  const ui = SF.ui;

  const MODES = {
    focus: { label: 'Focus Session', short: 'Focus', minutes: 25, button: 'Start Focus' },
    short: { label: 'Short Break', short: 'Short Break', minutes: 5, button: 'Start Break' },
    long: { label: 'Long Break', short: 'Long Break', minutes: 15, button: 'Start Break' }
  };
  const CIRCUMFERENCE = 2 * Math.PI * 130;

  const timer = {
    mode: 'focus',
    totalSeconds: MODES.focus.minutes * 60,
    remainingSeconds: MODES.focus.minutes * 60,
    running: false,
    startedAt: null,     // Date when the current run started
    endAt: null,         // Date when the timer will reach zero
    intervalId: null
  };

  const state = { subjects: [], sessions: [], completedFocusCount: 0, summary: null };

  const el = (id) => document.getElementById(id);

  /* ---------- Rendering ---------- */
  function pad(n) { return String(n).padStart(2, '0'); }

  function renderTimer() {
    const m = Math.floor(timer.remainingSeconds / 60);
    const s = timer.remainingSeconds % 60;
    el('timeDisplay').textContent = pad(m) + ':' + pad(s);
    el('modeLabel').textContent = MODES[timer.mode].label;

    const fractionRemaining = timer.remainingSeconds / timer.totalSeconds;
    el('ringFg').style.strokeDashoffset = String(CIRCUMFERENCE * (1 - fractionRemaining));
    el('ringFg').style.strokeDasharray = String(CIRCUMFERENCE);

    const startBtn = el('startBtn');
    if (timer.running) {
      startBtn.innerHTML = '<i class="bi bi-pause-fill"></i> Pause';
      startBtn.classList.remove('btn-gradient');
      startBtn.classList.add('btn-soft-primary', 'btn-lg');
    } else {
      const resume = timer.remainingSeconds < timer.totalSeconds && timer.remainingSeconds > 0;
      startBtn.innerHTML = '<i class="bi bi-' + (resume ? 'play-fill' : 'play-fill') + '"></i> ' + (resume ? 'Resume ' : '') + MODES[timer.mode].button;
      startBtn.classList.add('btn-gradient');
      startBtn.classList.remove('btn-soft-primary');
    }

    document.title = timer.running
      ? pad(m) + ':' + pad(s) + ' · ' + MODES[timer.mode].short + ' · StudyFlow'
      : 'Pomodoro Timer · StudyFlow';
  }

  function setMode(mode, keepRunning) {
    stopTicking();
    timer.mode = mode;
    timer.totalSeconds = MODES[mode].minutes * 60;
    timer.remainingSeconds = timer.totalSeconds;
    timer.running = false;
    timer.startedAt = null;
    timer.endAt = null;
    document.querySelectorAll('#modePill [data-mode]').forEach((b) => {
      const active = b.dataset.mode === mode;
      b.classList.toggle('active', active);
      b.classList.toggle('break-active', active && mode !== 'focus');
    });
    el('timerHint').textContent = mode === 'focus'
      ? 'Focus for ' + MODES.focus.minutes + ' minutes. The session is saved when the timer reaches zero.'
      : 'Relax and recharge. The break ends automatically when the timer reaches zero.';
    renderTimer();
  }

  /* ---------- Timer engine ---------- */
  function stopTicking() {
    if (timer.intervalId) {
      clearInterval(timer.intervalId);
      timer.intervalId = null;
    }
  }

  function tick() {
    if (!timer.running) return;
    const msLeft = timer.endAt.getTime() - Date.now();
    const secsLeft = Math.max(0, Math.ceil(msLeft / 1000));
    if (secsLeft !== timer.remainingSeconds) {
      timer.remainingSeconds = secsLeft;
      renderTimer();
    }
    if (msLeft <= 0) {
      completeSession();
    }
  }

  function startOrResume() {
    if (timer.running) {
      // Pause
      timer.running = false;
      stopTicking();
      const msLeft = timer.endAt.getTime() - Date.now();
      timer.remainingSeconds = Math.max(0, Math.ceil(msLeft / 1000));
      el('timerHint').textContent = 'Paused. Resume when you are ready to continue.';
      renderTimer();
      return;
    }

    if (timer.remainingSeconds <= 0) setMode(timer.mode);
    if (!timer.startedAt) timer.startedAt = new Date();
    timer.endAt = new Date(Date.now() + timer.remainingSeconds * 1000);
    timer.running = true;
    timer.intervalId = setInterval(tick, 250);
    el('timerHint').textContent = timer.mode === 'focus'
      ? 'Focus mode is on. Stay with your task until the timer ends.'
      : 'Take a real break — stretch, drink water, rest your eyes.';
    renderTimer();
  }

  function resetTimer() {
    const wasFocusAndRunning = timer.mode === 'focus' && timer.running && timer.startedAt;
    stopTicking();
    timer.running = false;
    timer.startedAt = null;
    timer.endAt = null;
    timer.remainingSeconds = timer.totalSeconds;
    renderTimer();
    el('timerHint').textContent = wasFocusAndRunning
      ? 'Session reset. Incomplete sessions are not counted as study time.'
      : 'Timer reset. Pick a subject and start when you are ready.';
  }

  /* ---------- Completion ---------- */
  function beep() {
    try {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return;
      const ctx = new Ctx();
      const playTone = (freq, start, duration) => {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.value = freq;
        gain.gain.setValueAtTime(0.0001, ctx.currentTime + start);
        gain.gain.exponentialRampToValueAtTime(0.25, ctx.currentTime + start + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + start + duration);
        osc.connect(gain).connect(ctx.destination);
        osc.start(ctx.currentTime + start);
        osc.stop(ctx.currentTime + start + duration + 0.05);
      };
      playTone(660, 0, 0.25);
      playTone(880, 0.3, 0.35);
      setTimeout(() => ctx.close && ctx.close(), 1500);
    } catch (e) { /* audio not available */ }
  }

  async function completeSession() {
    stopTicking();
    const finishedMode = timer.mode;
    timer.running = false;
    timer.remainingSeconds = 0;
    renderTimer();
    beep();

    if (finishedMode === 'focus') {
      const endedAt = new Date();
      const startedAt = timer.startedAt || new Date(endedAt.getTime() - timer.totalSeconds * 1000);
      const subjectId = el('pomoSubject').value ? parseInt(el('pomoSubject').value, 10) : null;

      try {
        const res = await SF.api.post('/study-sessions', {
          subject_id: subjectId,
          duration_minutes: Math.round(timer.totalSeconds / 60),
          started_at: startedAt.toISOString(),
          ended_at: endedAt.toISOString(),
          session_type: 'focus',
          completed: true
        });
        state.completedFocusCount++;
        ui.toast('Focus session complete! ' + Math.round(timer.totalSeconds / 60) + ' minutes saved to your study history.', 'success', 5000);
        if (res.data) applySummary(res.data.today_minutes, res.data.current_streak, res.data.daily_goal_minutes);
        await loadTodaySessions();
        SF.layout.loadNotifications();
      } catch (err) {
        ui.toast('Could not save the study session: ' + err.message, 'danger', 6000);
      }

      const nextMode = state.completedFocusCount > 0 && state.completedFocusCount % 4 === 0 ? 'long' : 'short';
      setMode(nextMode);
      el('timerHint').textContent = 'Great job! Take a ' + MODES[nextMode].minutes + '-minute break, then start your next focus session.';
    } else {
      ui.toast('Break finished. Time to focus again!', 'info');
      setMode('focus');
      el('timerHint').textContent = 'Break over. Start your next 25-minute focus session.';
    }
  }

  /* ---------- Stats & today's sessions ---------- */
  function applySummary(todayMinutes, streak, goal) {
    goal = goal || 60;
    const pct = Math.min(100, Math.round((todayMinutes / goal) * 100));
    el('pomoGoalText').textContent = Math.round(todayMinutes) + ' / ' + goal + ' min';
    el('pomoGoalBar').style.width = pct + '%';
    el('pomoGoalPercent').textContent = pct + '% complete' + (todayMinutes >= goal ? ' · Goal reached!' : '');
    el('pomoStreak').innerHTML = '<i class="bi bi-fire me-1"></i>Streak: ' + streak + ' day' + (streak === 1 ? '' : 's');
    SF.layout.setGoalProgress(todayMinutes, goal);
  }

  async function loadSubjects() {
    try {
      const res = await SF.api.get('/subjects');
      state.subjects = res.data || [];
      el('pomoSubject').innerHTML = '<option value="">General (no subject)</option>' + state.subjects.map((s) => '<option value="' + s.id + '">' + ui.escapeHtml(s.name) + '</option>').join('');
    } catch (e) { /* ignore */ }
  }

  async function loadTodaySessions() {
    const listEl = el('todaySessionsList');
    listEl.innerHTML = ui.loadingState('Loading sessions…');
    const today = ui.toDateInput(new Date());
    try {
      const res = await SF.api.get('/study-sessions', { from: today, to: today, per_page: 50 });
      if (res.summary) applySummary(res.summary.today_minutes, res.summary.current_streak, res.summary.daily_goal_minutes);
      const items = (res.data || []).filter((s) => s.session_type === 'focus' && s.completed);
      state.sessions = items;
      el('sessionCountBadge').textContent = items.length + ' session' + (items.length === 1 ? '' : 's') + ' today';

      if (!items.length) {
        listEl.innerHTML = ui.emptyState({ icon: 'bi-stopwatch', title: 'No focus sessions today', text: 'Complete a 25-minute focus session to see it here.' });
        return;
      }
      listEl.innerHTML = items.map((s) => {
        const color = (s.subject && s.subject.color) || '#6366F1';
        return '<div class="list-item">' +
          '<span class="li-icon" style="background:' + ui.escapeHtml(color) + '1f;color:' + ui.escapeHtml(color) + '"><i class="bi bi-stopwatch"></i></span>' +
          '<div class="min-w-0 flex-grow-1"><p class="li-title">' + ui.formatMinutes(s.duration_minutes) + ' focus session</p>' +
          '<p class="li-sub">' + ui.formatTime(new Date(s.started_at).toTimeString().slice(0, 5)) + ' – ' + ui.formatTime(new Date(s.ended_at).toTimeString().slice(0, 5)) + (s.subject ? ' · ' + ui.escapeHtml(s.subject.name) : ' · General') + '</p></div>' +
          '<button class="btn btn-icon btn-sm btn-soft-danger" data-del-session="' + s.id + '" title="Delete session"><i class="bi bi-trash3"></i></button>' +
          '</div>';
      }).join('');

      listEl.querySelectorAll('[data-del-session]').forEach((btn) => {
        btn.addEventListener('click', async () => {
          const ok = await ui.confirmDialog({ title: 'Delete study session?', text: 'This session will be removed from your study history and stats.', confirmText: 'Delete', danger: true });
          if (!ok) return;
          try {
            await SF.api.del('/study-sessions/' + btn.dataset.delSession);
            ui.toast('Study session deleted.', 'success');
            await loadTodaySessions();
          } catch (err) { ui.toast(err.message, 'danger'); }
        });
      });
    } catch (err) {
      listEl.innerHTML = ui.errorState(err.message, 'pomoRetry');
      const retry = el('pomoRetry');
      if (retry) retry.addEventListener('click', loadTodaySessions);
    }
  }

  /* ---------- Init ---------- */
  async function init() {
    let user;
    try { user = await SF.auth.requireAuth(); } catch (e) { return; }

    SF.layout.init(user, 'pomodoro', 'Pomodoro Timer', 'Focus in short sessions and track real study time');

    document.querySelectorAll('#modePill [data-mode]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (btn.dataset.mode === timer.mode) return;
        if (timer.running) {
          ui.confirmDialog({ title: 'Switch timer mode?', text: 'Your current session is in progress. Switching will reset it and the session will not be saved.', confirmText: 'Switch mode', cancelText: 'Keep going', icon: 'bi-arrow-repeat' })
            .then((ok) => { if (ok) setMode(btn.dataset.mode); });
          return;
        }
        setMode(btn.dataset.mode);
      });
    });

    el('startBtn').addEventListener('click', startOrResume);
    el('resetBtn').addEventListener('click', resetTimer);

    // Warn before leaving with a running focus session
    window.addEventListener('beforeunload', (e) => {
      if (timer.running) { e.preventDefault(); e.returnValue = ''; }
    });

    setMode('focus');
    await loadSubjects();
    await loadTodaySessions();
  }

  document.addEventListener('DOMContentLoaded', init);
})();
