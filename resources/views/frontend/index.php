<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Focusly — Plan Better. Study Smarter. Achieve More.</title>
  <meta name="description" content="Focusly helps students organize their schedule, manage assignments, track study hours, and achieve their academic goals.">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%236366F1'/%3E%3Cpath d='M18 5 8 18h7l-1 9 10-13h-7z' fill='white'/%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #F8FAFC;
      --surface: #FFFFFF;
      --text: #0F172A;
      --muted: #64748B;
      --primary: #6366F1;
      --violet: #8B5CF6;
      --green: #10B981;
      --amber: #F59E0B;
      --red: #EF4444;
      --border: #E2E8F0;
      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 14px;
      --radius-xl: 18px;
    }
    [data-bs-theme="dark"] {
      --bg: #0B1220;
      --surface: #111A2E;
      --text: #E2E8F0;
      --muted: #94A3B8;
      --border: #1F2A44;
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body.landing-page {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif;
      font-size: 16px;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3, h4, h5, h6 { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 700; letter-spacing: -0.02em; color: var(--text); margin: 0; }
    .container { max-width: 1120px; }
    .section { padding: 72px 0; }
    .section + .section { border-top: 1px solid var(--border); }
    .eyebrow { font-size: 13px; font-weight: 600; color: var(--primary); text-transform: none; letter-spacing: 0; }
    .muted { color: var(--muted); }
    .small { font-size: 14px; }

    /* Navbar */
    .landing-nav { position: sticky; top: 0; z-index: 100; background: rgba(255,255,255,.75); backdrop-filter: blur(16px) saturate(150%); border-bottom: 1px solid var(--border); padding: 14px 0; transition: background .2s ease, border-color .2s ease; }
    [data-bs-theme="dark"] .landing-nav { background: rgba(17,26,46,.72); border-bottom-color: rgba(148,163,184,.14); color: #E2E8F0; }
    [data-bs-theme="dark"] .landing-nav .navbar-brand,
    [data-bs-theme="dark"] .landing-nav .nav-link { color: #E2E8F0; }
    [data-bs-theme="dark"] .landing-nav .nav-link:hover { color: #A5B4FC; }
    [data-bs-theme="dark"] .landing-nav .btn-ghost { background: rgba(148,163,184,.08); color: #E2E8F0; border-color: rgba(148,163,184,.2); }
    [data-bs-theme="dark"] #themeToggleBtn { color: #E2E8F0; }
    .landing-nav .navbar-brand { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 20px; color: var(--text); display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
    .landing-nav .brand-mark { width: 32px; height: 32px; border-radius: 8px; background: var(--primary); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; }
    .landing-nav .nav-link { color: var(--text); font-weight: 500; font-size: 15px; padding: 8px 12px !important; }
    .landing-nav .nav-link:hover { color: var(--primary); }
    .landing-nav .btn { font-size: 14px; font-weight: 600; padding: 8px 16px; border-radius: var(--radius-md); }
    .landing-nav .btn-primary { background: var(--primary); border: none; color: #fff; }
    .landing-nav .btn-primary:hover { background: #4F46E5; }
    .landing-nav .btn-ghost { background: transparent; border: 1px solid var(--border); color: var(--text); }
    .landing-nav .btn-ghost:hover { border-color: var(--primary); color: var(--primary); }

    /* Hero */
    .hero { padding: 56px 0 64px; position: relative; }
    .hero h1 { font-size: clamp(40px, 6vw, 64px); line-height: 1.02; margin-bottom: 18px; letter-spacing: -.035em; }
    .hero .gradient-text { background: linear-gradient(135deg, var(--primary), var(--violet)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .hero .lead { font-size: 19px; color: var(--muted); max-width: 620px; margin: 0 auto 30px; line-height: 1.6; }
    .hero .actions { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; justify-content: center; }
    .hero .actions .btn { padding: 14px 24px; font-size: 15px; font-weight: 600; border-radius: var(--radius-md); }
    .hero .actions .btn-primary { background: linear-gradient(135deg, var(--primary), var(--violet)); border: none; color: #fff; box-shadow: 0 10px 28px rgba(99,102,241,.4); }
    .hero .actions .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(99,102,241,.5); }
    .hero .actions .btn-ghost { background: rgba(255,255,255,.7); backdrop-filter: blur(8px); border: 1px solid var(--border); color: var(--text); }
    [data-bs-theme="dark"] .hero .actions .btn-ghost { background: rgba(148,163,184,.1); border-color: rgba(148,163,184,.2); color: #E2E8F0; }
    .hero .sample-note { font-size: 13px; color: var(--muted); }
    .hero-preview { position: relative; margin-top: 24px !important; }
    .hero-preview::before {
      content: ""; position: absolute; inset: -40px; z-index: -1;
      background: radial-gradient(600px 300px at 50% 50%, rgba(99,102,241,.18), transparent 70%);
      filter: blur(20px);
    }
    .hero-preview-card { padding: 16px; text-align: left; }
    .hero-right { position: relative; }

    /* Timetable */
    .timetable { background: linear-gradient(135deg, rgba(255,255,255,.85), rgba(255,255,255,.55)); border: 1px solid rgba(255,255,255,.8); border-radius: 20px; padding: 20px; backdrop-filter: blur(18px) saturate(150%); box-shadow: 0 24px 50px -20px rgba(79,70,229,.35), 0 10px 26px rgba(15,23,42,.07), inset 0 1px 0 rgba(255,255,255,.9); animation: sfFloat 5s ease-in-out infinite; }
    [data-bs-theme="dark"] .timetable { background: linear-gradient(135deg, rgba(30,41,74,.7), rgba(17,26,46,.5)); border-color: rgba(148,163,184,.18); box-shadow: 0 24px 50px -20px rgba(0,0,0,.6), 0 10px 26px rgba(0,0,0,.3), inset 0 1px 0 rgba(255,255,255,.06); }
    .timetable-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .timetable-head h3 { font-size: 16px; }
    .timetable-head .sample { font-size: 12px; color: var(--muted); }
    .tt-grid { display: grid; grid-template-columns: 48px repeat(7, 1fr); gap: 4px; position: relative; }
    .tt-corner { }
    .tt-day { font-size: 12px; font-weight: 600; text-align: center; color: var(--muted); padding: 4px 0; }
    .tt-day.today { color: var(--primary); font-weight: 700; }
    .tt-hour { font-size: 11px; color: var(--muted); text-align: right; padding-right: 6px; height: 44px; display: flex; align-items: flex-start; }
    .tt-cell { height: 44px; border: 1px solid var(--border); border-radius: 4px; position: relative; background: var(--surface); }
    .tt-task { position: absolute; left: 2px; right: 2px; border-radius: 4px; padding: 2px 4px; font-size: 11px; font-weight: 500; color: #fff; cursor: pointer; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; transition: opacity .2s, transform .2s; }
    .tt-task.done { text-decoration: line-through; opacity: .5; }
    .tt-task .subj { font-size: 10px; opacity: .85; }
    .tt-now { position: absolute; left: 0; right: 0; height: 2px; background: var(--primary); z-index: 5; pointer-events: none; }
    .tt-now::before { content: ''; position: absolute; left: -4px; top: -3px; width: 8px; height: 8px; border-radius: 50%; background: var(--primary); }
    .tt-progress { margin-top: 12px; }
    .tt-progress .bar { height: 6px; background: var(--border); border-radius: 999px; overflow: hidden; }
    .tt-progress .fill { height: 100%; background: var(--primary); width: 0%; transition: width .4s ease; }
    .tt-progress .label { font-size: 12px; color: var(--muted); margin-top: 4px; display: flex; justify-content: space-between; }
    .tt-controls { display: flex; gap: 8px; margin-top: 10px; }
    .tt-controls button { font-size: 12px; padding: 4px 10px; border-radius: var(--radius-sm); border: 1px solid var(--border); background: var(--surface); color: var(--text); cursor: pointer; }
    .tt-controls button:hover { border-color: var(--primary); color: var(--primary); }

    /* Features */
    .feature-row { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; padding: 40px 0; }
    .feature-row.reverse { direction: rtl; }
    .feature-row.reverse > * { direction: ltr; }
    .feature-row h2 { font-size: 26px; margin-bottom: 12px; }
    .feature-row p { color: var(--muted); margin-bottom: 12px; max-width: 440px; }
    .feature-row ul { list-style: none; padding: 0; margin: 0; }
    .feature-row li { padding: 4px 0; font-size: 15px; display: flex; gap: 8px; }
    .feature-row li::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--primary); margin-top: 9px; flex-shrink: 0; }
    .feature-visual { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 16px; min-height: 200px; }
    .compact-features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; padding: 24px 0 40px; }
    .compact-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 16px; }
    .compact-card h4 { font-size: 15px; margin-bottom: 4px; }
    .compact-card p { font-size: 13px; color: var(--muted); margin: 0; }
    .compact-card .icon { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 8px; color: #fff; font-size: 15px; }

    /* How it works */
    .steps { display: flex; gap: 24px; align-items: flex-start; }
    .step { flex: 1; }
    .step-num { width: 36px; height: 36px; border-radius: 8px; background: var(--primary); color: #fff; font-weight: 700; font-size: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; }
    .step h4 { font-size: 17px; margin-bottom: 6px; }
    .step p { color: var(--muted); font-size: 14px; margin: 0; }
    .step-arrow { align-self: center; color: var(--muted); font-size: 20px; margin-top: 12px; }

    /* Benefits */
    .benefits { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .benefit-col { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px; min-height: 280px; position: relative; overflow: hidden; }
    .benefit-col h3 { font-size: 18px; margin-bottom: 12px; }
    .benefit-block { position: absolute; border-radius: 6px; padding: 6px 8px; font-size: 12px; font-weight: 500; color: #fff; transition: all .5s ease; }
    .benefit-toggle { display: flex; gap: 8px; margin-bottom: 16px; }
    .benefit-toggle button { padding: 8px 16px; border-radius: var(--radius-md); border: 1px solid var(--border); background: var(--surface); color: var(--text); font-weight: 600; font-size: 14px; cursor: pointer; }
    .benefit-toggle button.active { background: var(--primary); color: #fff; border-color: var(--primary); }

    /* Dashboard preview */
    .dash-preview { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 20px; position: relative; }
    .dash-preview .callout { position: absolute; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md); padding: 8px 12px; font-size: 13px; max-width: 200px; box-shadow: 0 4px 12px rgba(15,23,42,.08); }
    .callout::before { content: ''; position: absolute; width: 8px; height: 8px; background: var(--primary); border-radius: 50%; }
    .callout.c1 { top: -12px; right: 24px; }
    .callout.c2 { bottom: 24px; left: -12px; }
    .callout.c3 { top: 50%; right: -12px; }

    /* CTA */
    .cta { background: var(--primary); color: #fff; border-radius: var(--radius-xl); padding: 48px 32px; text-align: center; }
    .cta h2 { color: #fff; font-size: 30px; margin-bottom: 8px; }
    .cta p { color: rgba(255,255,255,.85); margin-bottom: 24px; }
    .cta .btn { background: #fff; color: var(--primary); border: none; padding: 12px 24px; font-weight: 600; border-radius: var(--radius-md); }
    .cta .btn:hover { background: #F1F5F9; }

    /* Footer */
    .landing-footer { background: var(--surface); border-top: 1px solid var(--border); padding: 40px 0 24px; }
    .landing-footer a { color: var(--muted); font-size: 14px; text-decoration: none; }
    .landing-footer a:hover { color: var(--primary); }
    .landing-footer .fw-bold { font-weight: 700; color: var(--text); }

    /* Pomodoro mini */
    .pomo-mini { display: flex; flex-direction: column; align-items: center; gap: 12px; }
    .pomo-ring { position: relative; width: 140px; height: 140px; }
    .pomo-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
    .pomo-ring .bg { fill: none; stroke: var(--border); stroke-width: 8; }
    .pomo-ring .fg { fill: none; stroke: var(--primary); stroke-width: 8; stroke-linecap: round; transition: stroke-dashoffset .5s linear; }
    .pomo-time { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; font-family: 'Bricolage Grotesque', sans-serif; }
    .pomo-btns { display: flex; gap: 8px; }
    .pomo-btns button { padding: 6px 12px; border-radius: var(--radius-sm); border: 1px solid var(--border); background: var(--surface); color: var(--text); font-size: 13px; font-weight: 600; cursor: pointer; }
    .pomo-btns button:hover { border-color: var(--primary); color: var(--primary); }

    /* Exam countdown */
    .exam-countdown { font-size: 13px; color: var(--muted); }
    .exam-countdown b { color: var(--red); font-weight: 700; }

    /* Responsive */
    @media (max-width: 900px) {
      .feature-row { grid-template-columns: 1fr; gap: 24px; }
      .feature-row.reverse { direction: ltr; }
      .benefits { grid-template-columns: 1fr; }
      .compact-features { grid-template-columns: 1fr; }
      .steps { flex-direction: column; gap: 16px; }
      .step-arrow { display: none; }
      .hero { padding: 32px 0 40px; }
      .hero-right { margin-top: 32px; }
    }
    @media (max-width: 600px) {
      .tt-grid { grid-template-columns: 40px repeat(7, 1fr); }
      .tt-day { font-size: 10px; }
      .tt-task { font-size: 10px; }
      .hero h1 { font-size: 28px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .tt-now, .benefit-block, .pomo-ring .fg { transition: none !important; animation: none !important; }
    }
    /* Focus */
    a:focus, button:focus, input:focus { outline: 2px solid var(--primary); outline-offset: 2px; }

    /* Prevent horizontal overflow on mobile */
    body.landing-page { overflow-x: hidden; }
    .landing-page .container { padding-left: 16px; padding-right: 16px; }
    @media (max-width: 600px) {
      .landing-page .row { margin-left: 0; margin-right: 0; }
      .landing-page .row > [class*="col-"] { padding-left: 8px; padding-right: 8px; }
    }

    /* Hover effects */
    .btn, .tt-controls button, .benefit-toggle button, .landing-nav .nav-link { transition: transform .15s ease, box-shadow .15s ease, color .15s ease, background .15s ease; }
    .btn:hover, .tt-controls button:hover, .benefit-toggle button:hover { transform: translateY(-1px); }
    .btn-primary:hover, .landing-nav .btn-primary:hover { box-shadow: 0 6px 14px rgba(99,102,241,.35); }
    .feature-visual, .compact-card, .benefit-col, .dash-preview, .timetable { transition: transform .2s ease, box-shadow .2s ease; }
    .feature-visual:hover, .compact-card:hover, .benefit-col:hover, .dash-preview:hover, .timetable:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(15,23,42,.08); }
    .tt-task { transition: transform .15s ease, opacity .15s ease, box-shadow .15s ease; }
    .tt-task:hover { transform: scale(1.03); box-shadow: 0 2px 6px rgba(15,23,42,.15); }
    .benefit-block { transition: transform .3s ease, opacity .3s ease, filter .2s ease; cursor: pointer; }
    .benefit-block:hover { transform: scale(1.06); filter: brightness(1.1); }
    .compact-card .icon { transition: transform .2s ease; }
    .compact-card:hover .icon { transform: scale(1.1) rotate(-4deg); }
    .landing-nav .nav-link:hover { color: var(--primary); }
    .landing-footer a { transition: color .15s ease; }

    /* Live pulse on now line */
    @keyframes nowPulse { 0%,100% { opacity: 1; } 50% { opacity: .4; } }
    .tt-now { animation: nowPulse 1.8s ease-in-out infinite; }

    /* Mobile: show only today's column */
    @media (max-width: 600px) {
      .tt-day:not(.today) { display: none; }
      .tt-cell:not(.today-col) { display: none; }
      .tt-grid { grid-template-columns: 40px 1fr; }
      .tt-now { left: 40px !important; width: 100% !important; }
      .hero h1 { font-size: 26px; }
    }
  </style>
  <link href="assets/css/app.css" rel="stylesheet">
</head>
<body class="landing-page">
  <!-- Animated water background (dashboard-style) -->
  <div class="dash-water-bg" aria-hidden="true">
    <span class="dw-blob dw-blob-1"></span>
    <span class="dw-blob dw-blob-2"></span>
    <span class="dw-blob dw-blob-3"></span>
    <span class="dw-blob dw-blob-4"></span>
    <span class="dw-shine"></span>
  </div>
  <!-- Navbar -->
  <nav class="landing-nav">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
      <a class="navbar-brand" href="index">
        <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>Focusly
      </a>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <a class="nav-link" href="#features">Features</a>
        <a class="nav-link" href="#how-it-works">How it works</a>
        <button class="btn btn-icon btn-ghost" type="button" id="themeToggleBtn" title="Toggle light/dark mode" aria-label="Toggle theme" style="width:38px;height:38px;padding:0"><i class="bi bi-moon-stars" id="themeIcon"></i></button>
        <a class="btn btn-ghost" href="login">Login</a>
        <a class="btn btn-primary" href="register">Get Started</a>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="container text-center">
      <div class="reveal" style="max-width:760px;margin:0 auto">
        <span class="sf-badge bg-soft-primary mb-3" style="display:inline-flex"><i class="bi bi-stars me-1"></i> Your study OS</span>
        <h1>Take Control of Your <span class="gradient-text">Study Life.</span></h1>
        <p class="lead mx-auto">Organize your schedule, manage assignments, track study hours, and achieve your academic goals — all in one calm workspace.</p>
        <div class="actions justify-content-center">
          <a href="register" class="btn btn-primary"><i class="bi bi-rocket-takeoff"></i> Get Started Free</a>
          <a href="login" class="btn btn-ghost"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        </div>
        <p class="sample-note">Free for students. No credit card required.</p>
      </div>

      <!-- Product preview -->
      <div class="hero-preview reveal mt-5" style="max-width:960px;margin:0 auto">
        <div class="glass-panel hero-preview-card">
          <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="brand-mark" style="width:30px;height:30px;border-radius:9px;font-size:.9rem"><i class="bi bi-lightning-charge-fill"></i></span>
              <span class="fw-700">Focusly Dashboard</span>
            </div>
            <span class="sf-badge bg-soft-success">Live preview</span>
          </div>
          <div class="row g-3 align-items-stretch">
            <div class="col-lg-7 d-flex">
              <div class="timetable w-100" id="timetable" style="animation:none">
                <div class="timetable-head">
                  <h3>This week</h3>
                  <span class="sample">Sample routine</span>
                </div>
                <div class="tt-grid" id="ttGrid"></div>
                <div class="tt-progress">
                  <div class="bar"><div class="fill" id="ttFill"></div></div>
                  <div class="label"><span id="ttDone">0 of 0 tasks done</span><span id="ttPct">0%</span></div>
                </div>
                <div class="tt-controls">
                  <button type="button" id="ttPause">Pause demo</button>
                  <button type="button" id="ttReset">Reset</button>
                </div>
              </div>
            </div>
            <div class="col-lg-5 d-flex flex-column gap-2 justify-content-between">
              <div class="glass-panel p-3 text-start flex-grow-1 d-flex flex-column justify-content-center"><span class="stat-icon bg-soft-primary mb-1"><i class="bi bi-journal-text"></i></span><div class="fw-800" style="font-size:1.25rem">12</div><div class="text-muted fs-13">Assignments</div></div>
              <div class="glass-panel p-3 text-start flex-grow-1 d-flex flex-column justify-content-center"><span class="stat-icon bg-soft-success mb-1"><i class="bi bi-check2-circle"></i></span><div class="fw-800" style="font-size:1.25rem">8</div><div class="text-muted fs-13">Completed</div></div>
              <div class="glass-panel p-3 text-start flex-grow-1 d-flex flex-column justify-content-center"><span class="stat-icon bg-soft-warning mb-1"><i class="bi bi-hourglass-split"></i></span><div class="fw-800" style="font-size:1.25rem">4</div><div class="text-muted fs-13">Pending</div></div>
              <div class="glass-panel p-3 text-start flex-grow-1 d-flex flex-column justify-content-center"><span class="stat-icon bg-soft-secondary mb-1"><i class="bi bi-fire"></i></span><div class="fw-800" style="font-size:1.25rem">7</div><div class="text-muted fs-13">Day streak</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="section" id="features">
    <div class="container">
      <p class="eyebrow">Features</p>
      <h2 style="font-size:32px;margin-bottom:8px">Everything you need to <span class="gradient-text">study smarter</span></h2>
      <p class="muted" style="max-width:560px;margin-bottom:32px">Focusly brings your classes, deadlines, notes and focus sessions into one place.</p>

      <!-- Row 1: Planner -->
      <div class="feature-row">
        <div>
          <h2>Smart Study Planner</h2>
          <p>Plan your day and week with a calendar view. Get a warning when two study blocks overlap.</p>
          <ul>
            <li>Weekly and daily views</li>
            <li>Overlap warnings</li>
            <li>Color coded by subject</li>
          </ul>
        </div>
        <div class="feature-visual">
          <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px">
            <div style="height:8px;background:var(--primary);border-radius:4px"></div>
            <div style="height:8px;background:var(--violet);border-radius:4px"></div>
            <div style="height:8px;background:var(--green);border-radius:4px"></div>
            <div style="height:8px;background:var(--amber);border-radius:4px"></div>
            <div style="height:8px;background:var(--red);border-radius:4px"></div>
            <div style="height:8px;background:var(--primary);border-radius:4px"></div>
            <div style="height:8px;background:var(--violet);border-radius:4px"></div>
          </div>
          <div style="margin-top:12px;font-size:13px;color:var(--muted)">Mon 8:00 Accounting review, 10:00 Business Law reading, 14:00 study block.</div>
        </div>
      </div>

      <!-- Row 2: Assignments -->
      <div class="feature-row reverse">
        <div>
          <h2>Assignment Tracker</h2>
          <p>Track every assignment with priority, status and deadlines. Overdue work is highlighted at a glance.</p>
          <ul>
            <li>Priority and status labels</li>
            <li>Due date reminders</li>
            <li>Subject linked</li>
          </ul>
        </div>
        <div class="feature-visual">
          <div style="display:flex;flex-direction:column;gap:8px">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px;border:1px solid var(--border);border-radius:6px"><span style="font-size:13px">Accounting problem set</span><span style="font-size:12px;color:var(--red);font-weight:600">Due Sunday</span></div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px;border:1px solid var(--border);border-radius:6px"><span style="font-size:13px">Business Law essay draft</span><span style="font-size:12px;color:var(--amber);font-weight:600">In progress</span></div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px;border:1px solid var(--border);border-radius:6px"><span style="font-size:13px">Statistics quiz prep</span><span style="font-size:12px;color:var(--green);font-weight:600">Done</span></div>
          </div>
        </div>
      </div>

      <!-- Row 3: Pomodoro -->
      <div class="feature-row">
        <div>
          <h2>Pomodoro Timer</h2>
          <p>Focus for 25 minutes, then take a break. Completed sessions are saved and counted as real study time.</p>
          <ul>
            <li>25 minute focus blocks</li>
            <li>Short and long breaks</li>
            <li>Sessions saved to history</li>
          </ul>
        </div>
        <div class="feature-visual pomo-mini">
          <div class="pomo-ring">
            <svg viewBox="0 0 140 140"><circle class="bg" cx="70" cy="70" r="60"></circle><circle class="fg" id="pomoFg" cx="70" cy="70" r="60" stroke-dasharray="377" stroke-dashoffset="0"></circle></svg>
            <div class="pomo-time" id="pomoTime">25:00</div>
          </div>
          <div class="pomo-btns">
            <button type="button" id="pomoStart">Start</button>
            <button type="button" id="pomoPause">Pause</button>
            <button type="button" id="pomoResume">Resume</button>
            <button type="button" id="pomoReset">Reset</button>
          </div>
        </div>
      </div>

      <!-- Compact features -->
      <div class="compact-features">
        <div class="compact-card">
          <span class="icon" style="background:var(--amber)"><i class="bi bi-mortarboard"></i></span>
          <h4>Exam Countdown</h4>
          <p>See days remaining, time, room and a full exam history. Midterm in 6 days.</p>
          <p class="exam-countdown" style="margin-top:6px">Next exam: <b id="examCountdown">-- days</b></p>
        </div>
        <div class="compact-card">
          <span class="icon" style="background:var(--violet)"><i class="bi bi-sticky"></i></span>
          <h4>Subjects and Notes</h4>
          <p>Organise subjects with colors, write rich notes, pin the important ones.</p>
        </div>
        <div class="compact-card">
          <span class="icon" style="background:var(--green)"><i class="bi bi-bar-chart-line"></i></span>
          <h4>Progress Analytics</h4>
          <p>Interactive charts show study hours by day, week and month, plus consistency.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section class="section" id="how-it-works">
    <div class="container">
      <p class="eyebrow">How it works</p>
      <h2 style="font-size:32px;margin-bottom:8px">Three steps to a <span class="gradient-text">better routine</span></h2>
      <p class="muted" style="max-width:560px;margin-bottom:32px">Start in minutes. No setup needed.</p>
      <div class="steps">
        <div class="step">
          <div class="step-num">1</div>
          <h4>Create your account</h4>
          <p>Sign up and add your subjects with name, code and color.</p>
        </div>
        <div class="step-arrow">→</div>
        <div class="step">
          <div class="step-num">2</div>
          <h4>Plan and track</h4>
          <p>Add study plans, assignments and exams. Use the Pomodoro timer while you study.</p>
        </div>
        <div class="step-arrow">→</div>
        <div class="step">
          <div class="step-num">3</div>
          <h4>Review and improve</h4>
          <p>Follow your streak, study hours and completion rate to build better habits.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Benefits -->
  <section class="section" id="benefits">
    <div class="container">
      <p class="eyebrow">Benefits</p>
      <h2 style="font-size:32px;margin-bottom:8px">Less stress. More focus. <span class="gradient-text">Better results.</span></h2>
      <p class="muted" style="max-width:560px;margin-bottom:24px">Students lose hours deciding what to study next. Focusly removes the guesswork.</p>
      <div class="benefit-toggle">
        <button type="button" class="active" data-view="messy">Messy week</button>
        <button type="button" data-view="planned">Planned week</button>
      </div>
      <div class="benefits">
        <div class="benefit-col" id="messyCol">
          <h3>Messy exam week</h3>
          <div class="benefit-block" style="top:40px;left:10px;width:120px;background:var(--red)">Assignment due Sunday</div>
          <div class="benefit-block" style="top:90px;left:60px;width:110px;background:var(--amber)">Midterm Tuesday</div>
          <div class="benefit-block" style="top:150px;left:20px;width:130px;background:var(--violet)">Reading not done</div>
          <div class="benefit-block" style="top:210px;left:80px;width:100px;background:var(--red)">Overdue task</div>
        </div>
        <div class="benefit-col" id="plannedCol">
          <h3>Planned exam week</h3>
          <div class="benefit-block" data-planned="1" style="top:40px;left:10px;width:120px;background:var(--green)">Mon 8:00 review</div>
          <div class="benefit-block" data-planned="2" style="top:40px;left:140px;width:110px;background:var(--primary)">Tue exam prep</div>
          <div class="benefit-block" data-planned="3" style="top:90px;left:10px;width:130px;background:var(--violet)">Wed reading block</div>
          <div class="benefit-block" data-planned="4" style="top:90px;left:150px;width:100px;background:var(--amber)">Thu practice quiz</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Dashboard preview -->
  <section class="section" id="preview">
    <div class="container">
      <p class="eyebrow">Dashboard preview</p>
      <h2 style="font-size:32px;margin-bottom:8px">Your whole study life in <span class="gradient-text">one view</span></h2>
      <p class="muted" style="max-width:560px;margin-bottom:24px">Statistics, schedules, deadlines, exams and charts update from your real records.</p>
      <div class="dash-preview">
        <div class="callout c1">Today's schedule and upcoming deadlines</div>
        <div class="callout c2">Weekly study hours from real sessions</div>
        <div class="callout c3">Streak and goal progress</div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px">
          <div class="glass-panel" style="padding:12px;border-radius:12px"><div style="font-size:11px;color:var(--muted)">Assignments</div><div style="font-size:20px;font-weight:700">12</div></div>
          <div class="glass-panel" style="padding:12px;border-radius:12px"><div style="font-size:11px;color:var(--muted)">Completed</div><div style="font-size:20px;font-weight:700">4</div></div>
          <div class="glass-panel" style="padding:12px;border-radius:12px"><div style="font-size:11px;color:var(--muted)">Pending</div><div style="font-size:20px;font-weight:700">8</div></div>
          <div class="glass-panel" style="padding:12px;border-radius:12px"><div style="font-size:11px;color:var(--muted)">Exams</div><div style="font-size:20px;font-weight:700">4</div></div>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:12px">
          <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:12px;min-height:140px">
            <div style="font-size:12px;font-weight:600;margin-bottom:8px">Weekly Study Activity</div>
            <div style="display:flex;align-items:flex-end;gap:6px;height:90px">
              <div style="flex:1;background:var(--primary);border-radius:4px;height:40%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:65%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:50%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:80%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:60%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:90%"></div>
              <div style="flex:1;background:var(--primary);border-radius:4px;height:70%"></div>
            </div>
          </div>
          <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:12px">
            <div style="font-size:12px;font-weight:600;margin-bottom:8px">Today's Schedule</div>
            <div style="font-size:12px;padding:4px 0;border-bottom:1px solid var(--border)">08:00 Morning calculus review</div>
            <div style="font-size:12px;padding:4px 0;border-bottom:1px solid var(--border)">14:00 Data structures study</div>
            <div style="font-size:12px;padding:4px 0">19:00 Physics lab report</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="section">
    <div class="container">
      <div class="glass-panel cta" style="padding:48px 32px;text-align:center;position:relative;overflow:hidden">
        <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(99,102,241,.12),rgba(139,92,246,.08));pointer-events:none"></div>
        <div style="position:relative">
          <h2 style="font-size:clamp(28px,4vw,40px);margin-bottom:12px">Ready to take control of your <span class="gradient-text">study life?</span></h2>
          <p class="muted" style="max-width:520px;margin:0 auto 24px">Join Focusly today and turn your goals into a plan you can follow.</p>
          <div class="actions justify-content-center" style="margin-bottom:0">
            <a href="register" class="btn btn-primary"><i class="bi bi-rocket-takeoff"></i> Get Started Free</a>
            <a href="login" class="btn btn-ghost">Login</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="landing-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a class="navbar-brand mb-2" href="index" style="display:inline-flex"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>Focusly</a>
          <p class="muted small mt-2 mb-0">Plan Better. Study Smarter. Achieve More.<br>Focusly is a student productivity platform for planning study time, tracking assignments and exams, taking notes and measuring real progress.</p>
        </div>
        <div class="col-6 col-lg-2">
          <div class="fw-bold mb-2 small">Product</div>
          <div class="d-grid gap-2">
            <a href="#features">Features</a>
            <a href="#how-it-works">How it works</a>
            <a href="#preview">Dashboard preview</a>
            <a href="#benefits">Benefits</a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="fw-bold mb-2 small">Account</div>
          <div class="d-grid gap-2">
            <a href="login">Login</a>
            <a href="register">Create account</a>
            <a href="forgot-password">Forgot password</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="fw-bold mb-2 small">Built for students</div>
          <p class="muted small mb-0">Use Focusly on your laptop, tablet or phone. The interface adapts to every screen size.</p>
        </div>
      </div>
      <hr style="border-color:var(--border);margin:24px 0 12px">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 muted small">
        <span>&copy; <span id="footerYear">2026</span> Focusly. All rights reserved.</span>
        <span>Plan Better. Study Smarter. Achieve More.</span>
      </div>
    </div>
  </footer>

  <script>
    // Footer year
    document.getElementById('footerYear').textContent = new Date().getFullYear();

    // Theme toggle
    (function () {
      const btn = document.getElementById('themeToggleBtn');
      const icon = document.getElementById('themeIcon');
      function apply(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('sf_theme', theme);
        if (icon) icon.className = 'bi ' + (theme === 'dark' ? 'bi-sun' : 'bi-moon-stars');
      }
      const current = localStorage.getItem('sf_theme') || 'light';
      apply(current);
      if (btn) btn.addEventListener('click', () => {
        apply((localStorage.getItem('sf_theme') || 'light') === 'dark' ? 'light' : 'dark');
      });
    })();

    // Timetable data (sample)
    const days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
    const hours = [8,9,10,11,12,13,14,15,16,17];
    const tasks = [
      {day:0,hour:8,dur:1,title:'Accounting review',subject:'Accounting',color:'#6366F1'},
      {day:0,hour:10,dur:2,title:'Business Law reading',subject:'Business Law',color:'#8B5CF6'},
      {day:1,hour:9,dur:1,title:'Statistics practice',subject:'Statistics',color:'#10B981'},
      {day:1,hour:14,dur:2,title:'Essay draft',subject:'Business Law',color:'#8B5CF6'},
      {day:2,hour:8,dur:1,title:'Accounting problem set',subject:'Accounting',color:'#6366F1'},
      {day:2,hour:13,dur:1,title:'Quiz prep',subject:'Statistics',color:'#10B981'},
      {day:3,hour:10,dur:2,title:'Law case study',subject:'Business Law',color:'#8B5CF6'},
      {day:4,hour:9,dur:1,title:'Accounting review',subject:'Accounting',color:'#6366F1'},
      {day:4,hour:15,dur:1,title:'Statistics quiz',subject:'Statistics',color:'#10B981'},
    ];
    const todayIdx = (new Date().getDay() + 6) % 7; // Mon=0
    const grid = document.getElementById('ttGrid');
    // header
    const corner = document.createElement('div'); corner.className='tt-corner'; grid.appendChild(corner);
    days.forEach((d,i) => {
      const el = document.createElement('div'); el.className = 'tt-day' + (i===todayIdx?' today':''); el.textContent = d; grid.appendChild(el);
    });
    hours.forEach(h => {
      const hl = document.createElement('div'); hl.className='tt-hour'; hl.textContent = h + ':00'; grid.appendChild(hl);
      for (let d=0; d<7; d++) {
        const cell = document.createElement('div'); cell.className='tt-cell'; cell.dataset.day=d; cell.dataset.hour=h; if (d === todayIdx) cell.classList.add('today-col'); grid.appendChild(cell);
      }
    });
    // place tasks
    const taskEls = [];
    tasks.forEach((t,i) => {
      const cell = grid.querySelector(`.tt-cell[data-day="${t.day}"][data-hour="${t.hour}"]`);
      if (cell) cell.classList.add('today-col');
      if (!cell) return;
      const el = document.createElement('div');
      el.className = 'tt-task';
      el.style.background = t.color;
      el.style.top = '2px';
      el.style.height = (t.dur*44 - 4) + 'px';
      el.textContent = t.title;
      el.title = t.subject;
      el.dataset.index = i;
      cell.appendChild(el);
      taskEls.push(el);
    });
    // progress
    const totalTasks = taskEls.length;
    let doneCount = 0;
    function updateProgress() {
      const pct = totalTasks ? Math.round(doneCount/totalTasks*100) : 0;
      document.getElementById('ttFill').style.width = pct + '%';
      document.getElementById('ttDone').textContent = doneCount + ' of ' + totalTasks + ' tasks done';
      document.getElementById('ttPct').textContent = pct + '%';
    }
    taskEls.forEach(el => {
      el.addEventListener('click', () => {
        el.classList.toggle('done');
        doneCount = document.querySelectorAll('.tt-task.done').length;
        updateProgress();
        stopDemo();
      });
    });

    // Now line
    const nowLine = document.createElement('div'); nowLine.className='tt-now'; grid.appendChild(nowLine);
    function positionNow() {
      const now = new Date();
      const day = (now.getDay() + 6) % 7;
      const hour = now.getHours() + now.getMinutes()/60;
      if (hour < 8 || hour > 18) { nowLine.style.display='none'; return; }
      nowLine.style.display='block';
      const colWidth = grid.clientWidth / 8; // 1 hour label + 7 days
      const left = colWidth + day * colWidth;
      const top = (hour - 8) * 44 + 48; // 48 = header row height approx
      nowLine.style.left = left + 'px';
      nowLine.style.width = colWidth + 'px';
      nowLine.style.top = top + 'px';
    }
    positionNow();
    setInterval(positionNow, 60000);

    // Auto demo tick
    let demoIndex = 0;
    let demoTimer = null;
    let demoPaused = false;
    let demoStopped = false;
    function tickDemo() {
      if (demoStopped || demoPaused) return;
      if (demoIndex >= taskEls.length) { demoIndex = 0; taskEls.forEach(e => e.classList.remove('done')); doneCount = 0; updateProgress(); }
      const el = taskEls[demoIndex];
      if (el && !el.classList.contains('done')) { el.classList.add('done'); doneCount++; updateProgress(); }
      demoIndex++;
    }
    function startDemo() { if (demoStopped) return; demoTimer = setInterval(tickDemo, 2200); }
    function stopDemo() { demoStopped = true; if (demoTimer) clearInterval(demoTimer); }
    document.getElementById('ttPause').addEventListener('click', () => {
      demoPaused = !demoPaused;
      document.getElementById('ttPause').textContent = demoPaused ? 'Resume demo' : 'Pause demo';
      if (!demoPaused && !demoStopped) { if (demoTimer) clearInterval(demoTimer); demoTimer = setInterval(tickDemo, 2200); }
      else if (demoPaused && demoTimer) { clearInterval(demoTimer); }
    });
    document.getElementById('ttReset').addEventListener('click', () => {
      taskEls.forEach(e => e.classList.remove('done')); doneCount = 0; demoIndex = 0; demoStopped = false; demoPaused = false;
      document.getElementById('ttPause').textContent = 'Pause demo';
      updateProgress();
      if (demoTimer) clearInterval(demoTimer);
      demoTimer = setInterval(tickDemo, 2200);
    });
    // pause when tab hidden or off screen
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) { if (demoTimer) { clearInterval(demoTimer); demoTimer = null; } }
      else if (!demoPaused && !demoStopped) { demoTimer = setInterval(tickDemo, 2200); }
    });
    const ttObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (!e.isIntersecting) { if (demoTimer) { clearInterval(demoTimer); demoTimer = null; } }
        else if (!demoPaused && !demoStopped && !demoTimer) { demoTimer = setInterval(tickDemo, 2200); }
      });
    });
    ttObserver.observe(document.getElementById('timetable'));
    startDemo();

    // Pomodoro mini
    const POMO_TOTAL = 25*60;
    let pomoRemaining = POMO_TOTAL;
    let pomoRunning = false;
    let pomoInterval = null;
    let pomoEnd = null;
    const CIRC = 2*Math.PI*60;
    function renderPomo() {
      const m = Math.floor(pomoRemaining/60); const s = pomoRemaining%60;
      document.getElementById('pomoTime').textContent = String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');
      const frac = pomoRemaining/POMO_TOTAL;
      document.getElementById('pomoFg').style.strokeDashoffset = CIRC*(1-frac);
    }
    function pomoTick() {
      if (!pomoRunning) return;
      const msLeft = pomoEnd - Date.now();
      const secs = Math.max(0, Math.ceil(msLeft/1000));
      if (secs !== pomoRemaining) { pomoRemaining = secs; renderPomo(); }
      if (msLeft <= 0) { pomoRunning = false; clearInterval(pomoInterval); pomoRemaining = 0; renderPomo(); }
    }
    document.getElementById('pomoStart').addEventListener('click', () => {
      if (pomoRunning) return;
      if (pomoRemaining <= 0) pomoRemaining = POMO_TOTAL;
      pomoEnd = Date.now() + pomoRemaining*1000;
      pomoRunning = true;
      pomoInterval = setInterval(pomoTick, 250);
    });
    document.getElementById('pomoPause').addEventListener('click', () => {
      if (!pomoRunning) return;
      pomoRunning = false; clearInterval(pomoInterval);
      pomoRemaining = Math.max(0, Math.ceil((pomoEnd-Date.now())/1000));
      renderPomo();
    });
    document.getElementById('pomoResume').addEventListener('click', () => {
      if (pomoRunning || pomoRemaining<=0) return;
      pomoEnd = Date.now() + pomoRemaining*1000;
      pomoRunning = true;
      pomoInterval = setInterval(pomoTick, 250);
    });
    document.getElementById('pomoReset').addEventListener('click', () => {
      pomoRunning = false; clearInterval(pomoInterval); pomoRemaining = POMO_TOTAL; renderPomo();
    });
    renderPomo();

    // Exam countdown: sample exam 6 days from today
    const examDate = new Date(); examDate.setDate(examDate.getDate()+6); examDate.setHours(9,0,0,0);
    function updateExam() {
      const diff = examDate - new Date();
      const days = Math.max(0, Math.ceil(diff/(1000*60*60*24)));
      document.getElementById('examCountdown').textContent = days + (days===1?' day':' days');
    }
    updateExam();
    setInterval(updateExam, 60000);

    // Benefits toggle
    const messyBlocks = document.querySelectorAll('#messyCol .benefit-block');
    const plannedBlocks = document.querySelectorAll('#plannedCol .benefit-block');
    plannedBlocks.forEach(b => { b.style.opacity = '0'; b.style.transform = 'translateX(24px)'; });
    document.querySelectorAll('.benefit-toggle button').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.benefit-toggle button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const view = btn.dataset.view;
        if (view === 'messy') {
          messyBlocks.forEach(b => { b.style.opacity='1'; b.style.transform='translateX(0)'; });
          plannedBlocks.forEach(b => { b.style.opacity='0'; b.style.transform='translateX(24px)'; });
        } else {
          messyBlocks.forEach(b => { b.style.opacity='0'; b.style.transform='translateX(-24px)'; });
          plannedBlocks.forEach(b => { b.style.opacity='1'; b.style.transform='translateX(0)'; });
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
  </script>
</body>
</html>
