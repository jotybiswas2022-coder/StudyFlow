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
      --hero-bg: #F8FAFC;
      --hero-muted: #64748B;
      --hero-strong: #0F172A;
      --hero-border: #CBD5E1;
      --hero-ring: rgba(99,102,241,.22);
    }
    [data-bs-theme="dark"] {
      --bg: #0B1220;
      --surface: #111A2E;
      --text: #E2E8F0;
      --muted: #94A3B8;
      --border: #1F2A44;
      --hero-bg: #0B1220;
      --hero-muted: #94A3B8;
      --hero-strong: #E2E8F0;
      --hero-border: #2A3550;
      --hero-ring: rgba(129,140,248,.20);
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
    .landing-nav .nav-link { color: var(--text); font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 600; font-size: 15px; padding: 8px 12px !important; }
    .landing-nav .nav-link:hover { color: var(--primary); }
    .landing-nav .btn { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-size: 14px; font-weight: 600; padding: 8px 16px; border-radius: var(--radius-md); }
    .landing-nav .btn-primary { background: var(--primary); border: none; color: #fff; }
    .landing-nav .btn-primary:hover { background: #4F46E5; }
    .landing-nav .btn-ghost { background: transparent; border: 1px solid var(--border); color: var(--text); }
    .landing-nav .btn-ghost:hover { border-color: var(--primary); color: var(--primary); }
    .landing-nav .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 12px; position: relative; }
    .landing-nav .nav-menu { display: flex; align-items: center; gap: 8px; }
    .landing-nav .nav-toggle { display: none; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-size: 1.4rem; line-height: 1; cursor: pointer; }
    .landing-nav .nav-toggle:hover { border-color: var(--primary); color: var(--primary); }
    .landing-nav .nav-link-icon, .landing-nav .nav-theme-label { display: none; }
    @keyframes navDrop { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
    @media (max-width: 767.98px) {
      .landing-nav .nav-toggle { display: inline-flex; }
      .landing-nav .nav-menu { display: none; position: absolute; top: calc(100% + 12px); left: 0; right: 0; flex-direction: column; align-items: stretch; gap: 6px; background: rgba(255,255,255,.98); -webkit-backdrop-filter: blur(20px) saturate(160%); backdrop-filter: blur(20px) saturate(160%); border: 1px solid var(--border); border-radius: 20px; padding: 14px; box-shadow: 0 24px 60px rgba(15,23,42,.18), 0 2px 8px rgba(15,23,42,.06); z-index: 120; }
      .landing-nav .nav-menu.open { display: flex; animation: navDrop .22s ease; }
      .landing-nav .nav-menu .nav-link { display: flex; align-items: center; gap: 10px; padding: 12px 14px !important; border-radius: 12px; font-weight: 600; font-size: 15px; color: var(--text); transition: background .15s ease, color .15s ease, transform .15s ease; }
      .landing-nav .nav-menu .nav-link:hover { background: rgba(99,102,241,.10); color: var(--primary); transform: translateX(2px); }
      .landing-nav .nav-link-icon { display: inline-flex; font-size: 1.05rem; color: var(--primary); }
      .landing-nav .nav-theme-label { display: inline; font-size: 15px; font-weight: 600; }
      .landing-nav .nav-menu .btn { width: 100%; height: auto !important; justify-content: flex-start; padding: 12px 14px !important; border-radius: 12px; font-size: 15px; }
      .landing-nav .nav-menu .btn-icon { width: 100% !important; background: transparent; border: 1px solid var(--border); color: var(--text); gap: 10px; }
      .landing-nav .nav-menu .btn-icon:hover { border-color: var(--primary); color: var(--primary); }
      .landing-nav .nav-menu .btn-ghost { border: 1px solid var(--border); background: transparent; color: var(--text); }
      .landing-nav .nav-menu .btn-ghost:hover { border-color: var(--primary); color: var(--primary); background: rgba(99,102,241,.06); }
      .landing-nav .nav-menu .btn-primary { background: linear-gradient(135deg, #6366F1, #8B5CF6); border: none; color: #fff; justify-content: center; box-shadow: 0 8px 20px rgba(99,102,241,.34); }
      .landing-nav .nav-menu .btn-primary:hover { box-shadow: 0 10px 26px rgba(99,102,241,.46); }
      [data-bs-theme="dark"] .landing-nav .nav-menu { background: rgba(17,26,46,.97); border-color: var(--border); }
      [data-bs-theme="dark"] .landing-nav .nav-toggle { background: var(--surface); }
      [data-bs-theme="dark"] .landing-nav .nav-menu .nav-link:hover { background: rgba(129,140,248,.14); color: #A5B4FC; }
      [data-bs-theme="dark"] .landing-nav .nav-menu .btn-ghost { background: transparent; color: #E2E8F0; border-color: var(--border); }
    }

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
    /* Hero-06 style */
    .hero-06 { position: relative; overflow: hidden; background: var(--hero-bg); min-height: 680px; display: flex; align-items: center; justify-content: center; padding: 96px 0 110px; }
    .hero-06::before { content: ""; position: absolute; inset: 0; pointer-events: none; background: radial-gradient(700px 380px at 50% 12%, rgba(99,102,241,.14), transparent 70%), radial-gradient(520px 320px at 82% 82%, rgba(139,92,246,.10), transparent 70%), radial-gradient(420px 260px at 14% 78%, rgba(16,185,129,.08), transparent 70%); }
    [data-bs-theme="dark"] .hero-06::before { background: radial-gradient(700px 380px at 50% 12%, rgba(99,102,241,.24), transparent 70%), radial-gradient(520px 320px at 82% 82%, rgba(139,92,246,.16), transparent 70%); }
    .hero-06 .container { position: relative; z-index: 2; }
    .hero-06-content { max-width: 760px; margin: 0 auto; text-align: center; }
    .hero-06-lens { width: 108px; height: 108px; margin: 0 auto 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; background: radial-gradient(circle at 35% 30%, #A5B4FC, #6366F1 55%, #4F46E5 100%); box-shadow: 0 0 0 10px rgba(99,102,241,.10), 0 0 0 22px rgba(99,102,241,.05), 0 18px 40px rgba(79,70,229,.35); }
    .hero-06-lens svg { width: 52px; height: 52px; animation: lensSpin 22s linear infinite; }
    .hero-06 h1 { font-size: clamp(34px, 5.4vw, 60px); line-height: 1.05; font-weight: 800; margin: 0 0 18px; letter-spacing: -.02em; }
    .hero-06-line-muted { display: block; color: var(--hero-muted); font-weight: 600; }
    .hero-06-line-strong { display: block; color: var(--hero-strong); }
    .hero-06-sub { color: var(--hero-muted); font-size: 16px; max-width: 520px; margin: 0 auto 26px; }
    .hero-06-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .hero-06 .hero-06-btn-primary { background: linear-gradient(135deg, #6366F1, #8B5CF6); color: #fff; border-radius: 999px; padding: 12px 26px; font-weight: 600; border: none; box-shadow: 0 10px 26px rgba(99,102,241,.38); transition: transform .2s ease, box-shadow .2s ease; }
    .hero-06 .hero-06-btn-primary:hover, .hero-06 .hero-06-btn-primary:focus { background: linear-gradient(135deg, #6366F1, #8B5CF6); color: #fff; border: none; transform: translateY(-2px); box-shadow: 0 14px 32px rgba(99,102,241,.50); }
    .hero-06 .hero-06-btn-ghost { background-color: transparent; color: var(--hero-strong); border: 1px solid var(--hero-border); border-radius: 999px; padding: 12px 26px; font-weight: 600; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease, background-color .2s ease; }
    .hero-06 .hero-06-btn-ghost:hover, .hero-06 .hero-06-btn-ghost:focus { background-color: var(--surface); color: var(--hero-strong); border-color: var(--primary); transform: translateY(-2px); box-shadow: 0 10px 22px rgba(99,102,241,.12); }
    .hero-06 .spiral-rings { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; }
    .hero-06 .spiral-rings span { position: absolute; border: 1px dashed var(--hero-ring); border-radius: 50%; opacity: .7; animation: spin 60s linear infinite; }
    .hero-06 .spiral-rings span:nth-child(1) { width: 300px; height: 300px; animation-duration: 40s; }
    .hero-06 .spiral-rings span:nth-child(2) { width: 480px; height: 480px; animation-duration: 60s; animation-direction: reverse; }
    .hero-06 .spiral-rings span:nth-child(3) { width: 680px; height: 680px; animation-duration: 80s; }
    .hero-06 .spiral-rings span:nth-child(4) { width: 900px; height: 900px; animation-duration: 100s; animation-direction: reverse; }
    .hero-06 .spiral-rings span:nth-child(5) { width: 1140px; height: 1140px; animation-duration: 120s; }
    .hero-06 .spiral-items { position: absolute; inset: 0; pointer-events: none; }
    .hero-06 .spiral-item { position: absolute; left: 0; top: 0; width: 64px; height: 64px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.7rem; background: var(--surface); border: 1px solid var(--border); box-shadow: 0 12px 30px rgba(15,23,42,.12); pointer-events: auto; will-change: transform, opacity; }
    .hero-06 .spiral-item.small { width: 46px; height: 46px; font-size: 1.2rem; border-radius: 12px; }
    .hero-06 .spiral-item.tiny { width: 34px; height: 34px; font-size: .9rem; border-radius: 9px; }
    @media (max-width: 767.98px) {
      .hero-06 { min-height: 560px; padding: 62px 0 70px; }
      .hero-06-lens { width: 82px; height: 82px; margin-bottom: 18px; }
      .hero-06-lens svg { width: 40px; height: 40px; }
      .hero-06 h1 { font-size: clamp(30px, 9vw, 40px); margin-bottom: 14px; }
      .hero-06-sub { font-size: 15px; margin-bottom: 22px; padding: 0 6px; }
      .hero-06 .hero-06-btn-primary, .hero-06 .hero-06-btn-ghost { padding: 11px 22px; }
      .hero-06 .spiral-item { width: 46px; height: 46px; font-size: 1.25rem; border-radius: 12px; }
      .hero-06 .spiral-item.small { width: 34px; height: 34px; font-size: .95rem; border-radius: 9px; }
      .hero-06 .spiral-item.tiny { display: none; }
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
    @keyframes lensSpin { to { transform: rotate(360deg); } }
    @media (prefers-reduced-motion: reduce) { .hero-06 .spiral-rings span, .hero-06 .spiral-item, .hero-06-lens i { animation: none; } }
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
    .tt-hour { font-size: 11px; color: var(--muted); text-align: right; padding-right: 6px; height: 32px; display: flex; align-items: flex-start; }
    .tt-cell { height: 32px; border: 1px solid var(--border); border-radius: 4px; position: relative; background: var(--surface); }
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

    /* Features (premium bento) */
    .features-head { max-width: 660px; margin: 0 auto 42px; text-align: center; }
    .features-head .eyebrow { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(99,102,241,.10); color: var(--primary); font-weight: 700; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; }
    .features-head h2 { font-size: 36px; line-height: 1.15; margin: 14px 0 10px; }
    .features-head p { color: var(--muted); font-size: 16px; margin: 0; }
    .feat-bento { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .feat-card { position: relative; overflow: hidden; background: var(--surface); border: 1px solid var(--border); border-radius: 22px; padding: 24px; display: flex; flex-direction: column; gap: 14px; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
    .feat-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(120% 80% at 0% 0%, rgba(99,102,241,.12), transparent 55%); opacity: 0; transition: opacity .25s ease; pointer-events: none; }
    .feat-card:hover { transform: translateY(-4px); border-color: rgba(99,102,241,.38); box-shadow: 0 18px 40px rgba(79,70,229,.14); }
    .feat-card:hover::before { opacity: 1; }
    .feat-card.planner { grid-column: span 2; }
    .feat-card.pomodoro { grid-column: span 1; grid-row: span 2; }
    .feat-card.notes { grid-column: span 2; }
    .feat-card-head { display: flex; align-items: flex-start; gap: 12px; position: relative; z-index: 1; }
    .feat-icon { width: 42px; height: 42px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; flex-shrink: 0; box-shadow: 0 6px 14px rgba(15,23,42,.12); }
    .feat-card h3 { font-size: 19px; margin-bottom: 3px; }
    .feat-card .feat-desc { color: var(--muted); font-size: 14px; margin: 0; }
    .feat-list { list-style: none; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 8px; position: relative; z-index: 1; }
    .feat-list li { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; background: rgba(99,102,241,.08); color: var(--primary); font-size: 12.5px; font-weight: 600; }
    .feat-list li i { font-size: 11px; }
    .pv { margin-top: auto; background: var(--bg); border: 1px solid var(--border); border-radius: 16px; padding: 14px; position: relative; z-index: 1; }
    .pv-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; margin-bottom: 12px; }
    .pv-day { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 8px 0; border-radius: 10px; background: var(--surface); border: 1px solid var(--border); font-size: 12px; font-weight: 600; color: var(--muted); }
    .pv-day i { width: 6px; height: 6px; border-radius: 50%; display: block; }
    .pv-day.on { border-color: rgba(99,102,241,.4); color: var(--primary); background: rgba(99,102,241,.08); }
    .pv-blocks { display: flex; flex-direction: column; gap: 6px; }
    .pv-block { display: flex; align-items: center; gap: 10px; padding: 7px 10px; border-radius: 10px; background: var(--surface); border: 1px solid var(--border); font-size: 12.5px; }
    .pv-time { font-weight: 700; color: var(--muted); font-size: 11.5px; flex-shrink: 0; }
    .pv-subj { display: flex; align-items: center; gap: 7px; font-weight: 600; color: var(--text); }
    .pv-subj::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--c, var(--primary)); flex-shrink: 0; }
    .task-list { display: flex; flex-direction: column; gap: 8px; margin-top: auto; position: relative; z-index: 1; }
    .task-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 12px; background: var(--bg); border: 1px solid var(--border); font-size: 13px; }
    .task-name { display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--text); min-width: 0; }
    .task-name i { font-size: 7px; }
    .task-status { font-size: 11.5px; font-weight: 700; color: var(--c, var(--primary)); background: rgba(99,102,241,.10); background: color-mix(in srgb, var(--c, var(--primary)) 12%, transparent); padding: 3px 9px; border-radius: 999px; white-space: nowrap; }
    .exam-box { margin-top: auto; display: flex; flex-direction: column; gap: 2px; padding: 14px; border-radius: 14px; background: linear-gradient(135deg, rgba(239,68,68,.09), rgba(251,113,133,.04)); border: 1px solid rgba(239,68,68,.18); position: relative; z-index: 1; }
    .exam-label { font-size: 11.5px; text-transform: uppercase; letter-spacing: .05em; font-weight: 700; color: var(--muted); }
    .exam-box b { font-family: 'Bricolage Grotesque', sans-serif; font-size: 26px; color: var(--red); line-height: 1.25; }
    .exam-sub { font-size: 12px; color: var(--muted); }
    .notes-visual { margin-top: auto; display: flex; flex-direction: column; gap: 12px; position: relative; z-index: 1; }
    .note-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .note-chip { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 999px; background: var(--bg); border: 1px solid var(--border); font-size: 12.5px; font-weight: 600; color: var(--text); }
    .note-chip::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--c, var(--primary)); }
    .note-lines { display: flex; flex-direction: column; gap: 6px; }
    .note-line { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 10px; background: var(--bg); border: 1px solid var(--border); font-size: 13px; font-weight: 500; color: var(--text); }
    .note-line span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .chart { margin-top: auto; background: var(--bg); border: 1px solid var(--border); border-radius: 14px; padding: 12px; position: relative; z-index: 1; }
    .chart-bars { display: flex; align-items: flex-end; gap: 7px; height: 84px; }
    .chart-bars span { flex: 1; height: var(--h, 40%); border-radius: 6px 6px 3px 3px; background: linear-gradient(180deg, rgba(99,102,241,.45), rgba(99,102,241,.18)); }
    .chart-bars span.hot { background: linear-gradient(180deg, #6366F1, #8B5CF6); }
    .chart-labels { display: flex; gap: 7px; margin-top: 6px; }
    .chart-labels span { flex: 1; text-align: center; font-size: 10.5px; color: var(--muted); font-weight: 600; }
    .feat-card .pomo-btns { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; width: 100%; }
    .feat-card .pomo-btns button { padding: 8px 10px; border-radius: 10px; }
    .feat-card .pomo-btns #pomoStart { background: linear-gradient(135deg, #6366F1, #8B5CF6); border: none; color: #fff; box-shadow: 0 6px 14px rgba(99,102,241,.3); }

    /* How it works */
    .hiw-head { max-width: 660px; margin: 0 auto 44px; text-align: center; }
    .hiw-head .eyebrow { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(99,102,241,.10); color: var(--primary); font-weight: 700; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; }
    .hiw-head h2 { font-size: 36px; line-height: 1.15; margin: 14px 0 10px; }
    .hiw-head p { color: var(--muted); font-size: 16px; margin: 0; }
    .hiw-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 36px; align-items: stretch; }
    .hiw-step { position: relative; display: flex; flex-direction: column; gap: 12px; padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 22px; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
    .hiw-step::before { content: ''; position: absolute; top: 0; left: 24px; right: 24px; height: 3px; border-radius: 0 0 3px 3px; background: linear-gradient(90deg, var(--primary), var(--violet)); opacity: 0; transition: opacity .25s ease; }
    .hiw-step:hover { transform: translateY(-4px); border-color: rgba(99,102,241,.38); box-shadow: 0 18px 40px rgba(79,70,229,.14); }
    .hiw-step:hover::before { opacity: 1; }
    .hiw-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .hiw-num { font-family: 'Bricolage Grotesque', sans-serif; font-size: 13px; font-weight: 700; letter-spacing: .08em; color: var(--primary); padding: 5px 11px; border-radius: 999px; background: rgba(99,102,241,.10); }
    .hiw-icon { width: 46px; height: 46px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; color: #fff; flex-shrink: 0; box-shadow: 0 8px 18px rgba(15,23,42,.14); }
    .hiw-step h3 { font-size: 20px; line-height: 1.25; margin-top: 4px; }
    .hiw-step > p { color: var(--muted); font-size: 14.5px; margin: 0; line-height: 1.6; }
    .hiw-list { list-style: none; padding: 0; margin: auto 0 0; display: flex; flex-wrap: wrap; gap: 8px; padding-top: 6px; }
    .hiw-list li { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; background: var(--bg); border: 1px solid var(--border); color: var(--text); font-size: 12.5px; font-weight: 600; }
    .hiw-list li i { font-size: 11px; color: var(--green); }
    .hiw-link { position: absolute; top: 32px; right: -35px; z-index: 2; width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: var(--surface); border: 1px solid var(--border); color: var(--primary); font-size: 14px; box-shadow: 0 6px 16px rgba(15,23,42,.10); }
    .hiw-step:not(:last-child)::after { content: ''; position: absolute; top: 48px; right: -36px; width: 36px; height: 0; border-top: 2px dashed var(--border); z-index: 1; }

    /* Benefits */
    .benefits-head { max-width: 660px; margin: 0 auto 26px; text-align: center; }
    .benefits-head .eyebrow { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(99,102,241,.10); color: var(--primary); font-weight: 700; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; }
    .benefits-head h2 { font-size: 36px; line-height: 1.15; margin: 14px 0 10px; }
    .benefits-head p { color: var(--muted); font-size: 16px; margin: 0; }
    .benefit-toggle-wrap { text-align: center; margin-bottom: 28px; }
    .benefit-toggle { display: inline-flex; gap: 4px; padding: 5px; border-radius: 999px; background: var(--surface); border: 1px solid var(--border); box-shadow: 0 10px 26px rgba(15,23,42,.06); }
    .benefit-toggle button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 18px; border-radius: 999px; border: none; background: transparent; color: var(--muted); font-weight: 600; font-size: 14px; cursor: pointer; white-space: nowrap; }
    .benefit-toggle button:hover { color: var(--primary); }
    .benefit-toggle button.active { background: linear-gradient(135deg, var(--primary), var(--violet)); color: #fff; box-shadow: 0 8px 18px rgba(99,102,241,.32); }
    .benefit-toggle button.active:hover { color: #fff; }
    .benefits { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; align-items: stretch; }
    .benefit-col { position: relative; overflow: hidden; display: flex; flex-direction: column; gap: 16px; background: var(--surface); border: 1px solid var(--border); border-radius: 22px; padding: 24px; opacity: .55; filter: saturate(.65); transition: opacity .3s ease, filter .3s ease, transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
    .benefit-col.messy { background: linear-gradient(160deg, rgba(239,68,68,.08), transparent 55%), var(--surface); }
    .benefit-col.planned { background: linear-gradient(160deg, rgba(99,102,241,.10), transparent 55%), var(--surface); }
    .benefit-col.is-active { opacity: 1; filter: none; }
    .benefit-col.messy.is-active { border-color: rgba(239,68,68,.35); box-shadow: 0 18px 40px rgba(239,68,68,.10); }
    .benefit-col.planned.is-active { border-color: rgba(99,102,241,.38); box-shadow: 0 18px 40px rgba(79,70,229,.14); }
    .benefit-col-head { display: flex; flex-direction: column; gap: 6px; }
    .benefit-badge { align-self: flex-start; display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .messy .benefit-badge { background: rgba(239,68,68,.12); color: var(--red); }
    .planned .benefit-badge { background: rgba(16,185,129,.12); color: var(--green); }
    .benefit-col h3 { font-size: 20px; line-height: 1.25; margin: 2px 0 0; }
    .benefit-sub { color: var(--muted); font-size: 14px; margin: 0; line-height: 1.6; }
    .benefit-blocks { display: flex; flex-direction: column; gap: 9px; margin-top: auto; }
    .benefit-block { display: flex; align-items: center; gap: 10px; padding: 11px 13px; border-radius: 12px; background: var(--bg); border: 1px solid var(--border); border-left: 3px solid var(--c, var(--primary)); font-size: 13.5px; font-weight: 600; color: var(--text); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
    .benefit-block i { font-size: 8px; color: var(--c, var(--primary)); flex-shrink: 0; }
    .benefit-block:hover { transform: translateX(3px); box-shadow: 0 6px 16px rgba(15,23,42,.08); }
    .benefit-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-top: 14px; border-top: 1px dashed var(--border); font-size: 12.5px; font-weight: 600; color: var(--muted); }
    .benefit-foot span { display: inline-flex; align-items: center; gap: 6px; }
    .benefit-foot b { padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
    .benefit-foot .bad { background: rgba(239,68,68,.12); color: var(--red); }
    .benefit-foot .good { background: rgba(16,185,129,.12); color: var(--green); }

    /* Dashboard preview */
    .preview-head { max-width: 660px; margin: 0 auto 42px; text-align: center; }
    .preview-head .eyebrow { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(99,102,241,.10); color: var(--primary); font-weight: 700; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; }
    .preview-head h2 { font-size: 36px; line-height: 1.15; margin: 14px 0 10px; }
    .preview-head p { color: var(--muted); font-size: 16px; margin: 0; }
    .dp-frame { position: relative; overflow: hidden; background: var(--surface); border: 1px solid var(--border); border-radius: 24px; box-shadow: 0 30px 60px -30px rgba(79,70,229,.35), 0 12px 26px rgba(15,23,42,.06); }
    .dp-frame::before { content: ''; position: absolute; inset: 0; background: radial-gradient(600px 220px at 15% 0%, rgba(99,102,241,.12), transparent 70%); pointer-events: none; }
    .dp-bar { position: relative; display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid var(--border); background: linear-gradient(180deg, rgba(99,102,241,.06), transparent); }
    .dp-dots { display: flex; gap: 6px; flex-shrink: 0; }
    .dp-dots span { width: 10px; height: 10px; border-radius: 50%; background: #F87171; }
    .dp-dots span:nth-child(2) { background: #FBBF24; }
    .dp-dots span:nth-child(3) { background: #34D399; }
    .dp-bar-title { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 700; font-size: 14px; color: var(--text); display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
    .dp-bar-title i { color: var(--primary); }
    .dp-live { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: rgba(16,185,129,.12); color: var(--green); font-size: 11.5px; font-weight: 700; white-space: nowrap; }
    .dp-live i { font-size: 10px; }
    .dp-body { position: relative; display: flex; flex-direction: column; gap: 16px; padding: 20px; }
    .dp-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .dp-stat { display: flex; align-items: center; gap: 12px; padding: 14px; border-radius: 14px; background: var(--bg); border: 1px solid var(--border); min-width: 0; }
    .dp-stat-icon { width: 38px; height: 38px; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; color: #fff; flex-shrink: 0; box-shadow: 0 6px 14px rgba(15,23,42,.12); }
    .dp-stat div { display: flex; flex-direction: column; min-width: 0; }
    .dp-stat-label { font-size: 12px; color: var(--muted); font-weight: 600; }
    .dp-stat b { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-size: 22px; line-height: 1.15; color: var(--text); }
    .dp-grid { display: grid; grid-template-columns: 1.7fr 1fr; gap: 16px; }
    .dp-panel { display: flex; flex-direction: column; gap: 12px; padding: 16px; border-radius: 16px; background: var(--bg); border: 1px solid var(--border); min-width: 0; }
    .dp-panel-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .dp-panel-head h3 { font-size: 15px; }
    .dp-pill { padding: 4px 10px; border-radius: 999px; background: var(--surface); border: 1px solid var(--border); color: var(--muted); font-size: 11px; font-weight: 700; white-space: nowrap; }
    .dp-chart-wrap { display: flex; align-items: stretch; gap: 10px; height: 140px; }
    .dp-col { flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 6px; }
    .dp-col span { width: 100%; max-width: 34px; height: var(--h, 40%); border-radius: 7px 7px 4px 4px; background: linear-gradient(180deg, rgba(99,102,241,.42), rgba(99,102,241,.16)); }
    .dp-col.hot span { background: linear-gradient(180deg, #6366F1, #8B5CF6); box-shadow: 0 6px 14px rgba(99,102,241,.28); }
    .dp-col em { font-style: normal; font-size: 10.5px; font-weight: 600; color: var(--muted); }
    .dp-sched-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
    .dp-sched-list li { display: flex; align-items: center; gap: 9px; padding: 10px 12px; border-radius: 11px; background: var(--surface); border: 1px solid var(--border); font-size: 13px; font-weight: 600; color: var(--text); min-width: 0; }
    .dp-sched-list li span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; }
    .dp-time { font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-size: 12px; font-weight: 700; color: var(--muted); flex-shrink: 0; }
    .dp-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, var(--primary)); flex-shrink: 0; }

    /* CTA */
    .cta-wrap { position: relative; overflow: hidden; isolation: isolate; background: linear-gradient(135deg, #4338CA 0%, #6366F1 48%, #8B5CF6 100%); border-radius: 28px; padding: 58px 28px; text-align: center; color: #fff; box-shadow: 0 30px 60px -25px rgba(79,70,229,.55), 0 12px 26px rgba(15,23,42,.10); }
    .cta-wrap::before { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; background: radial-gradient(420px 240px at 12% 0%, rgba(255,255,255,.22), transparent 70%), radial-gradient(380px 240px at 88% 100%, rgba(255,255,255,.14), transparent 70%); }
    .cta-wrap::after { content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none; opacity: .45; background-image: radial-gradient(rgba(255,255,255,.22) 1px, transparent 1px); background-size: 22px 22px; -webkit-mask-image: linear-gradient(180deg, #000, transparent 75%); mask-image: linear-gradient(180deg, #000, transparent 75%); }
    .cta-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.24); color: #fff; font-size: 12px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
    .cta-wrap h2 { color: #fff; font-size: clamp(28px, 4.2vw, 44px); line-height: 1.1; letter-spacing: -.025em; margin: 16px auto 14px; max-width: 720px; }
    .cta-wrap h2 .cta-highlight { background: linear-gradient(135deg, #FDE68A, #F9A8D4); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .cta-wrap p { color: rgba(255,255,255,.84); font-size: 17px; max-width: 520px; margin: 0 auto 28px; }
    .cta-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; }
    .cta-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 26px; border-radius: 999px; font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-size: 15px; font-weight: 700; text-decoration: none; transition: transform .2s ease, box-shadow .2s ease, background .2s ease, border-color .2s ease; }
    .cta-btn-primary { background: #fff; color: #4338CA; box-shadow: 0 12px 26px rgba(15,23,42,.22); }
    .cta-btn-primary:hover { color: #3730A3; transform: translateY(-2px); box-shadow: 0 16px 34px rgba(15,23,42,.28); }
    .cta-btn-ghost { background: rgba(255,255,255,.10); color: #fff; border: 1px solid rgba(255,255,255,.38); }
    .cta-btn-ghost:hover { background: rgba(255,255,255,.20); color: #fff; border-color: rgba(255,255,255,.65); transform: translateY(-2px); }
    .cta-points { list-style: none; display: flex; justify-content: center; flex-wrap: wrap; gap: 10px 22px; padding: 0; margin: 0; font-size: 13.5px; font-weight: 600; color: rgba(255,255,255,.86); }
    .cta-points li { display: inline-flex; align-items: center; gap: 7px; }
    .cta-points i { color: #A7F3D0; font-size: 13px; }

    /* Footer */
    .landing-page .landing-footer { position: relative; overflow: hidden; background: #0B1220 !important; border-top: none !important; backdrop-filter: none; color: #CBD5E1; padding: 60px 0 26px; }
    .landing-footer::before { content: ''; position: absolute; inset: 0; pointer-events: none; background: radial-gradient(620px 280px at 8% 0%, rgba(99,102,241,.30), transparent 70%), radial-gradient(520px 260px at 92% 100%, rgba(139,92,246,.20), transparent 70%); }
    .landing-footer::after { content: ''; position: absolute; inset: 0; pointer-events: none; opacity: .35; background-image: radial-gradient(rgba(255,255,255,.16) 1px, transparent 1px); background-size: 24px 24px; -webkit-mask-image: linear-gradient(180deg, #000, transparent 70%); mask-image: linear-gradient(180deg, #000, transparent 70%); }
    .footer-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.8fr 1fr 1fr 1.15fr; gap: 36px; padding-bottom: 40px; }
    .footer-brand .f-brand { display: inline-flex; align-items: center; gap: 9px; font-family: 'Bricolage Grotesque', system-ui, sans-serif; font-weight: 800; font-size: 22px; color: #fff; text-decoration: none; }
    .footer-brand .brand-mark { width: 34px; height: 34px; border-radius: 9px; background: linear-gradient(135deg, #6366F1, #8B5CF6); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; box-shadow: 0 8px 20px rgba(99,102,241,.40); }
    .footer-brand p { color: #94A3B8; font-size: 14px; line-height: 1.7; margin: 16px 0 18px; max-width: 340px; }
    .footer-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .footer-chips span { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); font-size: 12px; font-weight: 600; color: #CBD5E1; }
    .footer-chips i { color: #A5B4FC; font-size: 12px; }
    .footer-col h4 { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #fff; margin: 0 0 16px; }
    .footer-links { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 11px; }
    .landing-page .footer-links a { display: inline-flex; align-items: center; gap: 7px; font-size: 14px; font-weight: 500; color: #94A3B8; text-decoration: none; transition: color .15s ease, transform .15s ease; }
    .footer-links a i { font-size: 11px; color: #818CF8; opacity: 0; transition: opacity .15s ease; }
    .landing-page .footer-links a:hover { color: #fff; transform: translateX(2px); }
    .footer-links a:hover i { opacity: 1; }
    .footer-device-list li { display: flex; align-items: center; gap: 10px; font-size: 14px; color: #94A3B8; }
    .footer-device-list li i { width: 30px; height: 30px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; color: #C7D2FE; background: rgba(99,102,241,.18); border: 1px solid rgba(129,140,248,.26); flex-shrink: 0; }
    .footer-devices-note { color: #64748B; font-size: 12.5px; line-height: 1.6; margin: 14px 0 0; }
    .footer-bottom { position: relative; z-index: 1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.10); color: #64748B; font-size: 13px; }
    .footer-bottom .footer-tag { display: inline-flex; align-items: center; gap: 6px; font-weight: 600; color: #94A3B8; }
    .footer-bottom .footer-tag i { color: #818CF8; }
    .landing-page .footer-top-link { display: inline-flex; align-items: center; gap: 6px; color: #94A3B8; font-size: 13px; font-weight: 600; text-decoration: none; padding: 6px 12px; border-radius: 999px; border: 1px solid rgba(255,255,255,.14); background: rgba(255,255,255,.04); transition: color .15s ease, border-color .15s ease, background .15s ease; }
    .landing-page .footer-top-link:hover { color: #fff; border-color: rgba(129,140,248,.6); background: rgba(99,102,241,.16); }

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
      .benefits { grid-template-columns: 1fr; }
      .benefits-head { margin-bottom: 22px; }
      .preview-head { margin-bottom: 30px; }
      .dp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .dp-grid { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
      .footer-brand, .footer-devices { grid-column: 1 / -1; }
      .feat-bento { grid-template-columns: repeat(2, 1fr); }
      .feat-card.planner, .feat-card.notes, .feat-card.pomodoro, .feat-card.analytics { grid-column: span 2; }
      .feat-card.pomodoro { grid-row: auto; }
      .hiw-head { margin-bottom: 30px; }
      .hiw-steps { grid-template-columns: 1fr; gap: 32px; }
      .hiw-step { padding: 22px; }
      .hiw-link { top: auto; right: auto; bottom: -33px; left: 50%; transform: translateX(-50%) rotate(90deg); }
      .hiw-step:not(:last-child)::after { top: auto; right: auto; bottom: -32px; left: 50%; width: 0; height: 32px; border-top: none; border-left: 2px dashed var(--border); }
      .hero { padding: 32px 0 40px; }
      .hero-right { margin-top: 32px; }
    }
    @media (max-width: 640px) {
      .features-head { margin-bottom: 28px; }
      .features-head h2 { font-size: 27px; }
      .hiw-head h2 { font-size: 27px; }
      .hiw-head p { font-size: 15px; }
      .hiw-step { padding: 20px; border-radius: 18px; }
      .hiw-step h3 { font-size: 18px; }
      .benefits-head h2 { font-size: 27px; }
      .benefits-head p { font-size: 15px; }
      .benefit-toggle { display: flex; width: 100%; max-width: 340px; margin: 0 auto; }
      .benefit-toggle button { flex: 1; padding: 9px 12px; }
      .benefit-col { padding: 20px; border-radius: 18px; }
      .benefit-col h3 { font-size: 18px; }
      .preview-head h2 { font-size: 27px; }
      .preview-head p { font-size: 15px; }
      .dp-frame { border-radius: 18px; }
      .dp-bar { padding: 12px 14px; gap: 8px; }
      .dp-body { padding: 14px; gap: 12px; }
      .dp-stat { padding: 12px; gap: 10px; }
      .dp-stat-icon { width: 34px; height: 34px; font-size: 14px; }
      .dp-stat b { font-size: 19px; }
      .dp-chart-wrap { height: 120px; gap: 6px; }
      .dp-panel { padding: 14px; }
      .cta-wrap { padding: 40px 20px; border-radius: 22px; }
      .cta-wrap p { font-size: 15px; margin-bottom: 22px; }
      .cta-actions { flex-direction: column; align-items: stretch; gap: 10px; max-width: 320px; margin: 0 auto 22px; }
      .cta-btn { width: 100%; padding: 13px 20px; }
      .cta-points { gap: 8px 14px; font-size: 12.5px; }
      .feat-bento { grid-template-columns: 1fr; gap: 14px; }
      .feat-card, .feat-card.planner, .feat-card.notes, .feat-card.pomodoro, .feat-card.analytics { grid-column: auto; grid-row: auto; }
      .feat-card { padding: 20px; border-radius: 18px; }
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

    /* Click effect (sniper) */
    .click-fx-layer { position: fixed; inset: 0; z-index: 9999; pointer-events: none; overflow: hidden; }
    .click-fx-sniper { position: absolute; pointer-events: none; overflow: visible; }
    .click-fx-dot { position: absolute; width: 2px; height: 2px; border-radius: 50%; background: #8228EA; pointer-events: none; }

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
    .timetable { transition: transform .2s ease, box-shadow .2s ease; }
    .timetable:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(15,23,42,.08); }
    .tt-task { transition: transform .15s ease, opacity .15s ease, box-shadow .15s ease; }
    .tt-task:hover { transform: scale(1.03); box-shadow: 0 2px 6px rgba(15,23,42,.15); }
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
<body class="landing-page" id="top">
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
    <div class="container nav-inner">
      <a class="navbar-brand" href="index">
        <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>Focusly
      </a>
      <button class="nav-toggle" type="button" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
        <i class="bi bi-list" id="navToggleIcon"></i>
      </button>
      <div class="nav-menu" id="navMenu">
        <a class="nav-link" href="#features"><i class="bi bi-stars nav-link-icon"></i>Features</a>
        <a class="nav-link" href="#how-it-works"><i class="bi bi-lightning-charge nav-link-icon"></i>How it works</a>
        <button class="btn btn-icon btn-ghost" type="button" id="themeToggleBtn" title="Toggle light/dark mode" aria-label="Toggle theme" style="width:38px;height:38px;padding:0"><i class="bi bi-moon-stars" id="themeIcon"></i><span class="nav-theme-label">Theme</span></button>
        <a class="btn btn-ghost" href="login" data-auth="guest">Login</a>
        <a class="btn btn-primary" href="register" data-auth="guest">Get Started</a>
        <a class="btn btn-ghost d-none" href="dashboard" data-auth="user">Dashboard</a>
        <a class="btn btn-ghost d-none" href="admin" data-auth="admin"><i class="bi bi-shield-lock me-1"></i>Admin</a>
        <a class="btn btn-primary d-none" href="#" id="navLogoutBtn" data-auth="user">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Hero (hero-06 style) -->
  <section class="hero-06">
    <div class="spiral-rings" aria-hidden="true">
      <span></span><span></span><span></span><span></span><span></span>
    </div>
    <div class="spiral-items" id="spiralItems"></div>
    <div class="container">
      <div class="hero-06-content reveal">
        <div class="hero-06-lens">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <path d="m14.31 8 5.74 9.94"/>
            <path d="M9.69 8h11.48"/>
            <path d="m7.38 12 5.74-9.94"/>
            <path d="M9.69 16 3.95 6.06"/>
            <path d="M14.31 16H2.83"/>
            <path d="m16.62 12-5.74 9.94"/>
          </svg>
        </div>
        <h1>
          <span class="hero-06-line-muted">Stay Focused Behind</span>
          <span class="hero-06-line-strong">Every Great Idea.</span>
        </h1>
        <p class="hero-06-sub">Connect your classes, assignments and focus sessions in one calm space built for students.</p>
        <div class="hero-06-actions">
          <a href="register" class="btn hero-06-btn-primary">Get Started Free</a>
          <a href="login" class="btn hero-06-btn-ghost">Login</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="section" id="features">
    <div class="container">
      <div class="features-head">
        <p class="eyebrow"><i class="bi bi-stars"></i>Features</p>
        <h2>Everything you need to <span class="gradient-text">study smarter</span></h2>
        <p>Focusly brings your classes, deadlines, notes and focus sessions into one place.</p>
      </div>

      <div class="feat-bento">
        <!-- Planner -->
        <article class="feat-card planner">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#6366F1,#818CF8)"><i class="bi bi-calendar3"></i></span>
            <div>
              <h3>Smart Study Planner</h3>
              <p class="feat-desc">Plan your day and week with a calendar view. Get a warning when two study blocks overlap.</p>
            </div>
          </div>
          <ul class="feat-list">
            <li><i class="bi bi-check-lg"></i>Weekly and daily views</li>
            <li><i class="bi bi-check-lg"></i>Overlap warnings</li>
            <li><i class="bi bi-check-lg"></i>Color coded by subject</li>
          </ul>
          <div class="pv">
            <div class="pv-days">
              <div class="pv-day on"><span>M</span><i style="background:var(--primary)"></i></div>
              <div class="pv-day"><span>T</span><i style="background:var(--violet)"></i></div>
              <div class="pv-day"><span>W</span><i style="background:var(--green)"></i></div>
              <div class="pv-day"><span>T</span><i style="background:var(--amber)"></i></div>
              <div class="pv-day"><span>F</span><i style="background:var(--red)"></i></div>
              <div class="pv-day"><span>S</span><i style="background:var(--primary)"></i></div>
              <div class="pv-day"><span>S</span><i style="background:var(--violet)"></i></div>
            </div>
            <div class="pv-blocks">
              <div class="pv-block"><span class="pv-time">08:00</span><span class="pv-subj" style="--c:var(--primary)">Accounting review</span></div>
              <div class="pv-block"><span class="pv-time">10:00</span><span class="pv-subj" style="--c:var(--violet)">Business Law reading</span></div>
              <div class="pv-block"><span class="pv-time">14:00</span><span class="pv-subj" style="--c:var(--green)">Statistics study block</span></div>
            </div>
          </div>
        </article>

        <!-- Pomodoro -->
        <article class="feat-card pomodoro">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#8B5CF6,#A78BFA)"><i class="bi bi-stopwatch"></i></span>
            <div>
              <h3>Pomodoro Timer</h3>
              <p class="feat-desc">Focus for 25 minutes, then take a break. Sessions are saved as real study time.</p>
            </div>
          </div>
          <div class="pomo-mini" style="margin-top:auto">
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
          <ul class="feat-list">
            <li><i class="bi bi-check-lg"></i>25 min focus blocks</li>
            <li><i class="bi bi-check-lg"></i>Short and long breaks</li>
          </ul>
        </article>

        <!-- Assignments -->
        <article class="feat-card assignments">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#F59E0B,#FBBF24)"><i class="bi bi-check2-square"></i></span>
            <div>
              <h3>Assignment Tracker</h3>
              <p class="feat-desc">Track priority, status and deadlines. Overdue work stands out at a glance.</p>
            </div>
          </div>
          <div class="task-list">
            <div class="task-row"><span class="task-name"><i class="bi bi-circle-fill" style="color:var(--red)"></i>Accounting problem set</span><span class="task-status" style="--c:var(--red)">Due Sun</span></div>
            <div class="task-row"><span class="task-name"><i class="bi bi-circle-fill" style="color:var(--amber)"></i>Business Law essay</span><span class="task-status" style="--c:var(--amber)">In progress</span></div>
            <div class="task-row"><span class="task-name"><i class="bi bi-circle-fill" style="color:var(--green)"></i>Statistics quiz prep</span><span class="task-status" style="--c:var(--green)">Done</span></div>
          </div>
        </article>

        <!-- Exam countdown -->
        <article class="feat-card exam">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#EF4444,#FB7185)"><i class="bi bi-mortarboard"></i></span>
            <div>
              <h3>Exam Countdown</h3>
              <p class="feat-desc">Days remaining, time, room and a full exam history.</p>
            </div>
          </div>
          <div class="exam-box">
            <span class="exam-label">Next exam</span>
            <b id="examCountdown">-- days</b>
            <span class="exam-sub">Midterm · Hall B · 10:00 AM</span>
          </div>
        </article>

        <!-- Notes -->
        <article class="feat-card notes">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#10B981,#34D399)"><i class="bi bi-sticky"></i></span>
            <div>
              <h3>Subjects and Notes</h3>
              <p class="feat-desc">Organise subjects with colors, write rich notes and pin the important ones.</p>
            </div>
          </div>
          <div class="notes-visual">
            <div class="note-chips">
              <span class="note-chip" style="--c:var(--primary)">Accounting</span>
              <span class="note-chip" style="--c:var(--violet)">Business Law</span>
              <span class="note-chip" style="--c:var(--green)">Statistics</span>
            </div>
            <div class="note-lines">
              <div class="note-line"><i class="bi bi-pin-angle-fill" style="color:var(--amber)"></i><span>Chapter 4: depreciation methods</span></div>
              <div class="note-line"><i class="bi bi-pin-angle-fill" style="color:var(--amber)"></i><span>Contract law — key case notes</span></div>
            </div>
          </div>
        </article>

        <!-- Analytics -->
        <article class="feat-card analytics">
          <div class="feat-card-head">
            <span class="feat-icon" style="background:linear-gradient(135deg,#0EA5E9,#38BDF8)"><i class="bi bi-bar-chart-line"></i></span>
            <div>
              <h3>Progress Analytics</h3>
              <p class="feat-desc">Study hours by day, week and month, plus consistency.</p>
            </div>
          </div>
          <div class="chart">
            <div class="chart-bars">
              <span style="--h:42%"></span>
              <span style="--h:64%"></span>
              <span style="--h:50%"></span>
              <span style="--h:82%" class="hot"></span>
              <span style="--h:58%"></span>
              <span style="--h:92%" class="hot"></span>
              <span style="--h:70%"></span>
            </div>
            <div class="chart-labels"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span></div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section class="section" id="how-it-works">
    <div class="container">
      <div class="hiw-head reveal">
        <p class="eyebrow"><i class="bi bi-lightning-charge"></i>How it works</p>
        <h2>Three steps to a <span class="gradient-text">better routine</span></h2>
        <p>Start in minutes. No setup needed. Focusly keeps your classes, tasks and focus sessions in one calm place.</p>
      </div>
      <div class="hiw-steps">
        <article class="hiw-step reveal">
          <div class="hiw-top">
            <span class="hiw-num">STEP 01</span>
            <span class="hiw-icon" style="background:linear-gradient(135deg,#6366F1,#818CF8)"><i class="bi bi-person-plus"></i></span>
          </div>
          <h3>Create your account</h3>
          <p>Sign up and add your subjects with name, code and color.</p>
          <ul class="hiw-list">
            <li><i class="bi bi-check-lg"></i>Free to start</li>
            <li><i class="bi bi-check-lg"></i>Subjects in seconds</li>
          </ul>
          <span class="hiw-link" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
        </article>
        <article class="hiw-step reveal">
          <div class="hiw-top">
            <span class="hiw-num">STEP 02</span>
            <span class="hiw-icon" style="background:linear-gradient(135deg,#8B5CF6,#A78BFA)"><i class="bi bi-calendar2-check"></i></span>
          </div>
          <h3>Plan and track</h3>
          <p>Add study plans, assignments and exams. Use the Pomodoro timer while you study.</p>
          <ul class="hiw-list">
            <li><i class="bi bi-check-lg"></i>Weekly planner</li>
            <li><i class="bi bi-check-lg"></i>Focus timer</li>
          </ul>
          <span class="hiw-link" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
        </article>
        <article class="hiw-step reveal">
          <div class="hiw-top">
            <span class="hiw-num">STEP 03</span>
            <span class="hiw-icon" style="background:linear-gradient(135deg,#10B981,#34D399)"><i class="bi bi-graph-up-arrow"></i></span>
          </div>
          <h3>Review and improve</h3>
          <p>Follow your streak, study hours and completion rate to build better habits.</p>
          <ul class="hiw-list">
            <li><i class="bi bi-check-lg"></i>Study streaks</li>
            <li><i class="bi bi-check-lg"></i>Progress charts</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- Benefits -->
  <section class="section" id="benefits">
    <div class="container">
      <div class="benefits-head reveal">
        <p class="eyebrow"><i class="bi bi-stars"></i>Benefits</p>
        <h2>Less stress. More focus. <span class="gradient-text">Better results.</span></h2>
        <p>Students lose hours deciding what to study next. Focusly removes the guesswork.</p>
      </div>
      <div class="benefit-toggle-wrap reveal">
        <div class="benefit-toggle" role="group" aria-label="Compare exam week views">
          <button type="button" class="active" data-view="messy" aria-pressed="true"><i class="bi bi-lightning-charge-fill"></i>Messy week</button>
          <button type="button" data-view="planned" aria-pressed="false"><i class="bi bi-check2-circle"></i>Planned week</button>
        </div>
      </div>
      <div class="benefits reveal">
        <article class="benefit-col messy is-active" id="messyCol">
          <div class="benefit-col-head">
            <span class="benefit-badge"><i class="bi bi-exclamation-triangle-fill"></i>Before</span>
            <h3>Messy exam week</h3>
            <p class="benefit-sub">Deadlines pile up and nothing is planned.</p>
          </div>
          <div class="benefit-blocks">
            <div class="benefit-block" style="--c:var(--red)"><i class="bi bi-circle-fill"></i><span>Assignment due Sunday</span></div>
            <div class="benefit-block" style="--c:var(--amber)"><i class="bi bi-circle-fill"></i><span>Midterm on Tuesday</span></div>
            <div class="benefit-block" style="--c:var(--violet)"><i class="bi bi-circle-fill"></i><span>Reading not done</span></div>
            <div class="benefit-block" style="--c:var(--red)"><i class="bi bi-circle-fill"></i><span>Overdue task</span></div>
          </div>
          <div class="benefit-foot">
            <span><i class="bi bi-clock"></i>0 planned sessions</span>
            <b class="bad">High stress</b>
          </div>
        </article>
        <article class="benefit-col planned" id="plannedCol">
          <div class="benefit-col-head">
            <span class="benefit-badge"><i class="bi bi-check-circle-fill"></i>After</span>
            <h3>Planned exam week</h3>
            <p class="benefit-sub">Clear blocks in the calendar and calm focus time.</p>
          </div>
          <div class="benefit-blocks">
            <div class="benefit-block" data-planned="1" style="--c:var(--green)"><i class="bi bi-circle-fill"></i><span>Mon 8:00 review</span></div>
            <div class="benefit-block" data-planned="2" style="--c:var(--primary)"><i class="bi bi-circle-fill"></i><span>Tue exam prep</span></div>
            <div class="benefit-block" data-planned="3" style="--c:var(--violet)"><i class="bi bi-circle-fill"></i><span>Wed reading block</span></div>
            <div class="benefit-block" data-planned="4" style="--c:var(--amber)"><i class="bi bi-circle-fill"></i><span>Thu practice quiz</span></div>
          </div>
          <div class="benefit-foot">
            <span><i class="bi bi-clock"></i>4 planned sessions</span>
            <b class="good">Calm and ready</b>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Dashboard preview -->
  <section class="section" id="preview">
    <div class="container">
      <div class="preview-head reveal">
        <p class="eyebrow"><i class="bi bi-window-stack"></i>Dashboard preview</p>
        <h2>Your whole study life in <span class="gradient-text">one view</span></h2>
        <p>Statistics, schedules, deadlines, exams and charts update from your real records.</p>
      </div>
      <div class="dp-frame reveal">
        <div class="dp-bar">
          <span class="dp-dots" aria-hidden="true"><span></span><span></span><span></span></span>
          <span class="dp-bar-title"><i class="bi bi-lightning-charge-fill"></i>Focusly Dashboard</span>
          <span class="dp-live"><i class="bi bi-broadcast"></i>Live preview</span>
        </div>
        <div class="dp-body">
          <div class="dp-stats">
            <div class="dp-stat">
              <span class="dp-stat-icon" style="background:linear-gradient(135deg,#6366F1,#818CF8)"><i class="bi bi-journal-check"></i></span>
              <div><span class="dp-stat-label">Assignments</span><b>12</b></div>
            </div>
            <div class="dp-stat">
              <span class="dp-stat-icon" style="background:linear-gradient(135deg,#10B981,#34D399)"><i class="bi bi-check2-circle"></i></span>
              <div><span class="dp-stat-label">Completed</span><b>4</b></div>
            </div>
            <div class="dp-stat">
              <span class="dp-stat-icon" style="background:linear-gradient(135deg,#F59E0B,#FBBF24)"><i class="bi bi-hourglass-split"></i></span>
              <div><span class="dp-stat-label">Pending</span><b>8</b></div>
            </div>
            <div class="dp-stat">
              <span class="dp-stat-icon" style="background:linear-gradient(135deg,#EF4444,#FB7185)"><i class="bi bi-mortarboard"></i></span>
              <div><span class="dp-stat-label">Exams</span><b>4</b></div>
            </div>
          </div>
          <div class="dp-grid">
            <div class="dp-panel">
              <div class="dp-panel-head">
                <h3>Weekly Study Activity</h3>
                <span class="dp-pill">This week</span>
              </div>
              <div class="dp-chart-wrap" aria-hidden="true">
                <div class="dp-col"><span style="--h:40%"></span><em>M</em></div>
                <div class="dp-col"><span style="--h:65%"></span><em>T</em></div>
                <div class="dp-col"><span style="--h:50%"></span><em>W</em></div>
                <div class="dp-col hot"><span style="--h:80%"></span><em>T</em></div>
                <div class="dp-col"><span style="--h:60%"></span><em>F</em></div>
                <div class="dp-col hot"><span style="--h:90%"></span><em>S</em></div>
                <div class="dp-col"><span style="--h:70%"></span><em>S</em></div>
              </div>
            </div>
            <div class="dp-panel">
              <div class="dp-panel-head">
                <h3>Today's Schedule</h3>
                <span class="dp-pill">3 blocks</span>
              </div>
              <ul class="dp-sched-list">
                <li><span class="dp-time">08:00</span><span class="dp-dot" style="--c:var(--primary)"></span><span>Morning calculus review</span></li>
                <li><span class="dp-time">14:00</span><span class="dp-dot" style="--c:var(--violet)"></span><span>Data structures study</span></li>
                <li><span class="dp-time">19:00</span><span class="dp-dot" style="--c:var(--green)"></span><span>Physics lab report</span></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="section" id="get-started">
    <div class="container">
      <div class="cta-wrap reveal">
        <span class="cta-badge"><i class="bi bi-rocket-takeoff"></i>Get started</span>
        <h2>Ready to take control of your <span class="cta-highlight">study life?</span></h2>
        <p>Join Focusly today and turn your goals into a plan you can follow.</p>
        <div class="cta-actions">
          <a href="register" class="cta-btn cta-btn-primary"><i class="bi bi-rocket-takeoff"></i>Get Started Free</a>
          <a href="login" class="cta-btn cta-btn-ghost">Login</a>
        </div>
        <ul class="cta-points">
          <li><i class="bi bi-check-circle-fill"></i>Free to start</li>
          <li><i class="bi bi-check-circle-fill"></i>No credit card needed</li>
          <li><i class="bi bi-check-circle-fill"></i>Works on every device</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="landing-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="f-brand" href="index"><span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>Focusly</a>
          <p>Plan Better. Study Smarter. Achieve More. Focusly is a student productivity platform for planning study time, tracking assignments and exams, taking notes and measuring real progress.</p>
          <div class="footer-chips">
            <span><i class="bi bi-calendar3"></i>Planner</span>
            <span><i class="bi bi-stopwatch"></i>Pomodoro</span>
            <span><i class="bi bi-journal-text"></i>Notes</span>
            <span><i class="bi bi-bar-chart-line"></i>Analytics</span>
          </div>
        </div>
        <div class="footer-col">
          <h4>Product</h4>
          <ul class="footer-links">
            <li><a href="#features"><i class="bi bi-arrow-right"></i>Features</a></li>
            <li><a href="#how-it-works"><i class="bi bi-arrow-right"></i>How it works</a></li>
            <li><a href="#preview"><i class="bi bi-arrow-right"></i>Dashboard preview</a></li>
            <li><a href="#benefits"><i class="bi bi-arrow-right"></i>Benefits</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Account</h4>
          <ul class="footer-links">
            <li><a href="login"><i class="bi bi-arrow-right"></i>Login</a></li>
            <li><a href="register"><i class="bi bi-arrow-right"></i>Create account</a></li>
            <li><a href="forgot-password"><i class="bi bi-arrow-right"></i>Forgot password</a></li>
          </ul>
        </div>
        <div class="footer-col footer-devices">
          <h4>Built for students</h4>
          <ul class="footer-links footer-device-list">
            <li><i class="bi bi-laptop"></i>Laptop</li>
            <li><i class="bi bi-tablet"></i>Tablet</li>
            <li><i class="bi bi-phone"></i>Phone</li>
          </ul>
          <p class="footer-devices-note">The interface adapts to every screen size.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; <span id="footerYear">2026</span> Focusly. All rights reserved.</span>
        <span class="footer-tag"><i class="bi bi-lightning-charge-fill"></i>Plan Better. Study Smarter. Achieve More.</span>
        <a class="footer-top-link" href="#top"><i class="bi bi-arrow-up"></i>Back to top</a>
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

    // Mobile nav toggle
    (function () {
      const toggle = document.getElementById('navToggle');
      const menu = document.getElementById('navMenu');
      const icon = document.getElementById('navToggleIcon');
      if (!toggle || !menu) return;
      function close() {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        if (icon) icon.className = 'bi bi-list';
      }
      toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = menu.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(isOpen));
        if (icon) icon.className = 'bi ' + (isOpen ? 'bi-x-lg' : 'bi-list');
      });
      menu.querySelectorAll('.nav-link').forEach((a) => a.addEventListener('click', close));
      document.addEventListener('click', (e) => {
        if (!menu.classList.contains('open')) return;
        if (!menu.contains(e.target) && !toggle.contains(e.target)) close();
      });
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
    })();

    // Auth-aware header (show Dashboard + Logout after login)
    (function () {
      let token = null;
      try { token = localStorage.getItem('sf_token'); } catch (e) {}
      if (!token) return;
      document.querySelectorAll('[data-auth="guest"]').forEach((el) => el.classList.add('d-none'));
      document.querySelectorAll('[data-auth="user"]').forEach((el) => el.classList.remove('d-none'));
      let storedUser = null;
      try { storedUser = JSON.parse(localStorage.getItem('sf_user') || 'null'); } catch (err) {}
      if (storedUser && storedUser.is_admin) {
        document.querySelectorAll('[data-auth="admin"]').forEach((el) => el.classList.remove('d-none'));
      }
      const logoutBtn = document.getElementById('navLogoutBtn');
      if (logoutBtn) logoutBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
          const base = localStorage.getItem('sf_api_base') || 'http://127.0.0.1:8000/api';
          await fetch(base + '/logout', { method: 'POST', headers: { Authorization: 'Bearer ' + token, Accept: 'application/json' } });
        } catch (err) {}
        try { localStorage.removeItem('sf_token'); localStorage.removeItem('sf_user'); } catch (err) {}
        const menu = document.getElementById('navMenu');
        if (menu) menu.classList.remove('open');
        window.location.reload();
      });
    })();


    // Hero-06 spiral items (flowing along the spiral)
    (function () {
      const hero = document.querySelector('.hero-06');
      const wrap = document.getElementById('spiralItems');
      if (!hero || !wrap) return;
      const icons = ['bi-journal-text','bi-check2-circle','bi-hourglass-split','bi-fire','bi-lightning-charge-fill','bi-calendar-week','bi-bullseye','bi-graph-up','bi-book','bi-pencil-square','bi-clock-history','bi-trophy'];
      const colors = ['bg-soft-primary','bg-soft-success','bg-soft-warning','bg-soft-secondary','bg-soft-info'];
      const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      let N = 16;
      const turns = 2.4;
      const sizeClasses = ['', 'small', 'tiny'];
      const sizeScale = { '': 1, 'small': 0.68, 'tiny': 0.46 };
      const items = [];
      let w = 0, h = 0, cx = 0, cy = 0, maxR = 0, xf = 1.12;

      function measure() {
        w = hero.clientWidth; h = hero.clientHeight;
        cx = w / 2; cy = h / 2;
        const mobile = w < 768;
        maxR = Math.min(w, h) * (mobile ? 0.72 : 0.66);
        xf = mobile ? 0.86 : 1.12;
        N = mobile ? 9 : 16;
      }
      function make() {
        wrap.innerHTML = ''; items.length = 0;
        for (let i = 0; i < N; i++) {
          const cls = sizeClasses[i % sizeClasses.length];
          const el = document.createElement('div');
          el.className = 'spiral-item ' + colors[i % colors.length] + (cls ? ' ' + cls : '');
          const ic = document.createElement('i');
          ic.className = 'bi ' + icons[i % icons.length];
          el.appendChild(ic);
          wrap.appendChild(el);
          items.push({ el, phase: i / N, scale: sizeScale[cls] });
        }
      }
      function place(it, t, time) {
        const edge = Math.min(1, t / 0.12, (1 - t) / 0.28);
        const opacity = Math.max(0, edge);
        const r = maxR * (1 - t * 0.85);
        const angle = t * turns * 2 * Math.PI;
        const x = cx + Math.cos(angle) * r * xf;
        const y = cy + Math.sin(angle) * r * 0.9;
        const scale = it.scale * (0.55 + 0.45 * (1 - t));
        const rot = (angle * 180 / Math.PI) + 90;
        const drift = reduced ? 0 : Math.sin(time * 1.5 + it.phase * 6.28) * 6;
        it.el.style.transform = 'translate(' + x + 'px,' + (y + drift) + 'px) translate(-50%,-50%) rotate(' + rot + 'deg) scale(' + scale + ')';
        it.el.style.opacity = opacity;
      }
      function frame(now) {
        const time = (now || 0) / 1000;
        for (const it of items) {
          let t = (it.phase + (reduced ? 0 : time * 0.045)) % 1;
          if (t < 0) t += 1;
          place(it, t, time);
        }
        requestAnimationFrame(frame);
      }
      measure(); make();
      requestAnimationFrame(frame);
      window.addEventListener('resize', () => { measure(); if (items.length !== N) make(); });
    })();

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
    (function () {
      const messyCol = document.getElementById('messyCol');
      const plannedCol = document.getElementById('plannedCol');
      const buttons = document.querySelectorAll('.benefit-toggle button');
      if (!messyCol || !plannedCol || !buttons.length) return;
      function setView(view) {
        const planned = view === 'planned';
        messyCol.classList.toggle('is-active', !planned);
        plannedCol.classList.toggle('is-active', planned);
        buttons.forEach((b) => {
          const active = b.dataset.view === view;
          b.classList.toggle('active', active);
          b.setAttribute('aria-pressed', String(active));
        });
      }
      buttons.forEach((btn) => btn.addEventListener('click', () => setView(btn.dataset.view)));
      setView('messy');
    })();

    // Click effect (sniper): crosshair lines + 8 dots on every click
    (function () {
      const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) return;
      const COLOR = '#8228EA';
      const SIZE = 90;
      const DURATION = 300;
      const EASE = 'cubic-bezier(0, 0, 0.2, 1)';
      const SVG_NS = 'http://www.w3.org/2000/svg';
      const layer = document.createElement('div');
      layer.className = 'click-fx-layer';
      layer.setAttribute('aria-hidden', 'true');
      document.body.appendChild(layer);
      const c = SIZE / 2;
      const lineLen = SIZE * 0.2;
      const dotLen = SIZE * 0.4;
      const dotAngles = [Math.PI / 3, 2 * Math.PI / 3, 4 * Math.PI / 3, 5 * Math.PI / 3, Math.PI / 6, 5 * Math.PI / 6, 7 * Math.PI / 6, 11 * Math.PI / 6];
      function spawn(x, y) {
        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('class', 'click-fx-sniper');
        svg.setAttribute('viewBox', '0 0 ' + SIZE + ' ' + SIZE);
        svg.setAttribute('aria-hidden', 'true');
        svg.style.left = (x - SIZE / 2) + 'px';
        svg.style.top = (y - SIZE / 2) + 'px';
        svg.style.width = SIZE + 'px';
        svg.style.height = SIZE + 'px';
        [0, 90, 180, 270].forEach((deg) => {
          const a = deg * Math.PI / 180;
          const line = document.createElementNS(SVG_NS, 'line');
          line.setAttribute('x1', c + 5 * Math.cos(a));
          line.setAttribute('y1', c - 5 * Math.sin(a));
          line.setAttribute('x2', c + (5 + lineLen) * Math.cos(a));
          line.setAttribute('y2', c - (5 + lineLen) * Math.sin(a));
          line.setAttribute('stroke', COLOR);
          line.setAttribute('stroke-width', '2');
          line.setAttribute('stroke-linecap', 'square');
          svg.appendChild(line);
          const tx = (5 + lineLen) * Math.cos(a) + 'px';
          const ty = -(5 + lineLen) * Math.sin(a) + 'px';
          line.animate([
            { transform: 'translate(0px, 0px)', strokeWidth: 2 },
            { transform: 'translate(' + tx + ', ' + ty + ')', strokeWidth: 0 }
          ], { duration: DURATION, easing: EASE, fill: 'forwards' });
        });
        layer.appendChild(svg);
        const dots = [];
        dotAngles.forEach((a) => {
          const dot = document.createElement('span');
          dot.className = 'click-fx-dot';
          dot.style.left = x + 'px';
          dot.style.top = y + 'px';
          layer.appendChild(dot);
          dots.push(dot);
          const tx = Math.cos(a) * dotLen + 'px';
          const ty = Math.sin(a) * dotLen + 'px';
          dot.animate([
            { transform: 'translate(-50%, -50%) translate(0px, 0px) scale(1)', opacity: 1 },
            { transform: 'translate(-50%, -50%) translate(' + tx + ', ' + ty + ') scale(.4)', width: '0px', height: '0px', opacity: 0 }
          ], { duration: DURATION, easing: EASE, fill: 'forwards' });
        });
        setTimeout(() => { svg.remove(); dots.forEach((d) => d.remove()); }, DURATION + 80);
      }
      document.addEventListener('click', (e) => { spawn(e.clientX, e.clientY); });
    })();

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
