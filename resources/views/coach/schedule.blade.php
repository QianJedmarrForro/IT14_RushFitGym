<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
    <title>Schedule · Rush Fitness</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar: #062009;
            --sidebar-active: #0f3d16;
            --bg: #f2f7ee;
            --card: #ffffff;
            --line: #dde9d5;
            --ink: #08160b;
            --muted: #4a544e;
            --green: #0d5e16;
            --amber: #7a4a0a;
            --red: #a3200f;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Barlow', sans-serif;
            background: var(--bg);
            color: var(--ink);
            display: flex;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--sidebar);
            color: #e7f3e1;
            padding: 28px 18px 24px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            flex-shrink: 0;
        }
        .brand { display: flex; align-items: center; gap: 14px; padding: 0 8px; margin-bottom: 36px; }
        .brand-logo {
            width: 48px; height: 48px; border-radius: 14px; background: var(--green);
            display: grid; place-items: center;
            font: italic 700 28px 'Barlow Condensed', sans-serif; color: #fff;
        }
        .brand-name { font: 700 24px 'Barlow Condensed', sans-serif; letter-spacing: .02em; text-transform: uppercase; color: #fff; line-height: 1; }
        .brand-sub { font-size: 15px; color: #a8c3a3; margin-top: 4px; }

        .nav { display: flex; flex-direction: column; gap: 6px; }
        .nav a {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 20px; border-radius: 12px;
            font-weight: 500; font-size: 18px; color: #d6e8cf;
        }
        .nav a:hover { background: rgba(255,255,255,.05); }
        .nav a.active { background: var(--sidebar-active); color: #fff; }
        .nav a:focus-visible, .btn:focus-visible { outline: 2px solid #97f916; outline-offset: 2px; }
        .badge {
            margin-left: auto; background: var(--green); color: #fff;
            font-size: 15px; font-weight: 600; min-width: 36px; text-align: center;
            padding: 3px 10px; border-radius: 999px;
        }
        .sidebar-foot { margin-top: auto; padding: 0 8px; }
        .signed { font-size: 16px; color: #a8c3a3; line-height: 1.45; margin-bottom: 22px; }
        .signout { display: flex; align-items: center; gap: 14px; font-size: 19px; font-weight: 500; color: #fff; background: none; border: 0; cursor: pointer; font-family: inherit; }

        /* Main */
        .main { flex: 1; padding: 52px 40px 48px; min-width: 0; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap; margin-bottom: 40px; }
        h1 { font: 700 64px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: .01em; }
        .top p { font-size: 20px; margin-top: 8px; }
        .top-right { display: flex; align-items: center; gap: 22px; padding-top: 34px; }
        .date { font-size: 18px; }

        .btn {
            display: inline-flex; align-items: center; gap: 10px;
            font: 600 18px 'Barlow', sans-serif; color: var(--ink);
            background: #fff; border: 1px solid var(--ink); border-radius: 12px;
            padding: 14px 20px; cursor: pointer;
        }
        .btn:hover { background: #e8f1e1; }
        .btn-dark { background: var(--sidebar); color: #fff; border-color: var(--sidebar); }
        .btn-dark:hover { background: #0f3d16; }
        .btn-sm { padding: 14px 24px; }


        /* Shared by the list pages */
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 22px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; margin-bottom: 32px; }
        .stat { padding: 28px 28px 26px; }
        .stat-label { font-size: 17px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; }
        .stat-num { font: 700 64px/1 'Barlow Condensed', sans-serif; margin: 12px 0 8px; }
        .stat-note { font-size: 18px; color: var(--muted); }
        .num-amber { color: var(--amber); }
        .num-red { color: var(--red); }
        .toolbar { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; padding: 24px 32px 20px; border-bottom: 1px solid var(--line); }
        .search { flex: 1; min-width: 220px; max-width: 360px; font: 500 18px 'Barlow', sans-serif; padding: 13px 16px; border: 1px solid var(--line); border-radius: 12px; background: #fff; color: var(--ink); }
        .search:focus-visible, .tab:focus-visible { outline: 2px solid var(--green); outline-offset: 2px; }
        .tabs { display: flex; gap: 8px; margin-left: auto; flex-wrap: wrap; }
        .tab { font: 600 17px 'Barlow', sans-serif; padding: 10px 18px; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); cursor: pointer; }
        .tab[aria-pressed="true"] { background: var(--sidebar); color: #fff; border-color: var(--sidebar); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 15px; font-weight: 600; color: var(--muted); padding: 16px 32px; border-bottom: 1px solid var(--line); white-space: nowrap; }
        td { padding: 16px 32px; border-bottom: 1px solid var(--line); font-size: 19px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: 0; }
        .cell-name { font-weight: 600; font-size: 21px; }
        .cell-sub { font-size: 16px; color: var(--muted); }
        .num { text-align: right; }
        .pill { display: inline-block; font-size: 16px; font-weight: 600; padding: 4px 14px; border-radius: 999px; white-space: nowrap; }
        .pill-green { background: #e1f5c8; color: var(--green); }
        .pill-amber { background: #f6ead3; color: var(--amber); }
        .pill-red { background: #f8dfda; color: var(--red); }
        .btn-xs { padding: 9px 20px; font-size: 17px; }
        .foot { padding: 16px 32px; font-size: 17px; color: var(--muted); border-top: 1px solid var(--line); }
        .empty { text-align: center; color: var(--muted); padding: 40px 32px; }
        @media (max-width: 1100px) { .stats { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 760px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .main { padding: 32px 18px; }
            h1 { font-size: 48px; }
            .top-right { padding-top: 0; }
            .stats { grid-template-columns: 1fr; }
            th, td, .foot { padding-left: 18px; padding-right: 18px; }
            .toolbar { padding: 18px; }
            .tabs { margin-left: 0; }
        }

        /* Coach portal */
        .th-caps th { text-transform: uppercase; letter-spacing: .08em; font-size: 13px; color: var(--ink); }
        .btn svg { width: 18px; height: 18px; }
        .btn-green { background: var(--green); color: #fff; border-color: var(--green); }
        .btn-green:hover { background: var(--green-dark, #084a10); }
        .sched-grid, .contact-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .session { padding: 22px 24px; }
        .session-top { display: flex; justify-content: space-between; align-items: baseline; }
        .session-day { font: 700 32px 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .session-time { font-weight: 600; font-size: 18px; }
        .session-title { font-weight: 600; font-size: 19px; margin: 10px 0 6px; }
        .session-people { font-size: 16px; color: var(--muted); }
        .contact { padding: 24px; }
        .contact h2 { font: 600 22px 'Barlow', sans-serif; }
        .contact-sub { font-size: 16px; color: var(--muted); margin: 2px 0 16px; }
        .contact-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        @media (max-width: 1100px) { .sched-grid, .contact-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 760px) { .sched-grid, .contact-grid { grid-template-columns: 1fr; } }

        /* Schedule: live clock, calendar, edit */
        .section-title { font: 600 24px 'Barlow', sans-serif; margin-bottom: 16px; }
        .live { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 380px); gap: 36px; padding: 28px 32px; margin-bottom: 32px; align-items: center; }
        .live-label { font-size: 14px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
        .live-time { font: 700 76px/1 'Barlow Condensed', sans-serif; margin: 10px 0 6px; font-variant-numeric: tabular-nums; }
        .live-date { font-size: 22px; font-weight: 500; }
        .live-next { margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: #f1fadf; box-shadow: inset 4px 0 0 #97f916; font-size: 18px; }
        .live-next strong { display: block; font-size: 19px; margin-bottom: 2px; }
        .cal-title { font: 600 20px 'Barlow', sans-serif; margin-bottom: 10px; }
        .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
        .cal-head { font-size: 13px; font-weight: 600; color: var(--muted); padding-bottom: 4px; }
        .cal-day { position: relative; padding: 8px 0; border-radius: 10px; font-size: 16px; }
        .cal-day.has::after { content: ''; position: absolute; left: 50%; bottom: 2px; width: 5px; height: 5px; margin-left: -2.5px; border-radius: 50%; background: var(--green); }
        .cal-day.today { background: var(--green); color: #fff; font-weight: 700; }
        .cal-day.today::after { background: #97f916; }
        .cal-legend { margin-top: 10px; font-size: 14px; color: var(--muted); }
        .section-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .section-bar .section-title { margin-bottom: 0; }
        .hint { font-size: 15px; color: var(--muted); }
        .link-btn { background: none; border: 0; padding: 0; font: 600 15px 'Barlow', sans-serif; color: var(--green); text-decoration: underline; cursor: pointer; }
        .session.is-today { border-color: var(--green); box-shadow: 0 0 0 1px var(--green); }
        .session-actions { display: flex; align-items: center; gap: 10px; margin-top: 16px; }
        .dialog { border: 1px solid var(--line); border-radius: 22px; padding: 28px; width: min(460px, calc(100vw - 32px)); margin: auto; color: var(--ink); background: #fff; }
        .dialog::backdrop { background: rgba(6, 32, 9, .55); }
        .dialog h2 { font: 700 32px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin-bottom: 20px; }
        .field { margin-bottom: 16px; }
        .lbl { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        .input { width: 100%; font: 400 16px 'Barlow', sans-serif; padding: 12px 14px; border: 1px solid #86a082; border-radius: 12px; background: #fff; color: var(--ink); }
        .input:focus-visible { outline: 2px solid var(--green); outline-offset: 1px; }
        .dialog-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; }
        @media (max-width: 1100px) { .live { grid-template-columns: 1fr; } }

        /* Logo + notifications */
        .brand-logo { width: 54px; height: 54px; border-radius: 50%; background: none; object-fit: contain; display: block; flex-shrink: 0; }
        .badge { background: #97f916; color: #062009; }
        .nav a.active { box-shadow: inset 3px 0 0 #97f916; }
        .top-right { align-items: center; }
        .notif { position: relative; }
        .icon-btn { position: relative; width: 48px; height: 48px; border-radius: 50%; border: 1px solid var(--ink); background: #fff; color: var(--ink); display: grid; place-items: center; cursor: pointer; }
        .icon-btn:hover { background: #e8f1e1; }
        .icon-btn:focus-visible { outline: 2px solid var(--green); outline-offset: 2px; }
        .notif-dot { position: absolute; top: 9px; right: 10px; width: 11px; height: 11px; border-radius: 50%; background: var(--green); border: 2px solid #fff; }
        .notif-panel { position: absolute; top: 58px; right: 0; width: 360px; max-width: calc(100vw - 32px); background: #fff; border: 1px solid var(--line); border-radius: 18px; box-shadow: 0 14px 40px rgba(6, 32, 9, .18); z-index: 30; overflow: hidden; }
        .notif-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px; border-bottom: 1px solid var(--line); font-size: 18px; }
        .link-btn { background: none; border: 0; padding: 0; font: 600 15px 'Barlow', sans-serif; color: var(--green); text-decoration: underline; cursor: pointer; }
        .notif-list { list-style: none; max-height: 380px; overflow-y: auto; }
        .notif-item { padding: 14px 20px; border-bottom: 1px solid var(--line); }
        .notif-item:last-child { border-bottom: 0; }
        .notif-item strong { display: block; font-size: 17px; }
        .notif-item span { font-size: 15px; color: var(--muted); }
        .notif-item.unread { background: #f1fadf; box-shadow: inset 4px 0 0 #97f916; }
    </style>
</head>
<body>

@php
    $coachName = auth()->user()?->name ?? 'Dante Villanueva';
    $coachFocus = 'Muay Thai';

    // Temporary sample sessions. Later, load and save these in your database.
    // "day" is 1 = Mon ... 7 = Sun. "time" is 24-hour HH:MM.
    $sessions = [
        ['id' => 1, 'day' => 1, 'time' => '17:30', 'title' => 'Muay Thai fundamentals',   'people' => 'Mika Santos, Rey Magsaysay'],
        ['id' => 2, 'day' => 3, 'time' => '17:30', 'title' => 'Pad work and clinch',      'people' => 'Mika Santos, Rey Magsaysay'],
        ['id' => 3, 'day' => 5, 'time' => '17:30', 'title' => 'Conditioning and sparring', 'people' => 'Mika Santos, Rey Magsaysay'],
        ['id' => 4, 'day' => 6, 'time' => '09:00', 'title' => 'Technique session',        'people' => 'Joy Delos Santos'],
    ];
@endphp

<aside class="sidebar">
    <div class="brand">
        <img class="brand-logo" src="/images/logo.svg" alt="Rush Fitness Gym logo">
        <div>
            <div class="brand-name">Rush Fitness</div>
            <div class="brand-sub">Coach portal</div>
        </div>
    </div>

    <nav class="nav">
        <a href="/coach/home">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c2 .7 3.5 2.6 3.5 5.7"/></svg>
            Dashboard
        </a>
        <a href="/coach/schedule" class="active">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
            Schedule
        </a>
        <a href="/coach/contact">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            Contact members
        </a>
    </nav>

    <div class="sidebar-foot">
        <p class="signed">Coach view: you only see members assigned to you.</p>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="signout">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Sign out
            </button>
        </form>
    </div>
</aside>

<main class="main">
    <header class="top">
        <div>
            <h1>Schedule</h1>
            <p>Your training sessions this week.</p>
        </div>
        <div class="top-right">
            <span class="date">Coach {{ $coachName }} · {{ $coachFocus }}</span>
            @include('shared.notifications')
            @include('shared.account-menu')
            <div class="notif" hidden>
                <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications" aria-expanded="false" aria-controls="notifPanel"><svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="notif-dot" id="notifDot"></span></button>
                <div class="notif-panel" id="notifPanel" hidden>
                    <div class="notif-head"><strong>Notifications</strong><button type="button" class="link-btn" id="notifRead">Mark all as read</button></div>
                    <ul class="notif-list">
                    <li class="notif-item unread"><strong>Membership expiring</strong><span>Rey Magsaysay ends Dec 3 and Mika Santos ends Dec 5.</span></li>
                    <li class="notif-item unread"><strong>Session reminder</strong><span>Mon 5:30 PM · Muay Thai fundamentals.</span></li>
                    <li class="notif-item"><strong>Message from the front desk</strong><span>Please confirm your schedule for next week.</span></li>
                    </ul>
                </div>
            </div>
            <a href="#" class="btn"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg> History</a>
        </div>
    </header>

    <section class="card live" id="live" data-sessions="{{ json_encode($sessions) }}">
        <div>
            <div class="live-label">Right now · Tagum City</div>
            <div class="live-time" id="liveTime">--:--:--</div>
            <div class="live-date" id="liveDate">&nbsp;</div>
            <div class="live-next" id="liveNext"></div>
        </div>
        <div id="liveCal" aria-label="Calendar"></div>
    </section>

    <div class="section-bar">
        <h2 class="section-title">Your sessions each week</h2>
        <div class="hint" id="saveHint" hidden>Changes are saved on this device. <button type="button" class="link-btn" id="resetBtn">Reset schedule</button></div>
    </div>
    <section class="sched-grid" id="sessionGrid"></section>

    <dialog class="dialog" id="editDialog" aria-labelledby="editTitle">
        <form id="editForm" method="dialog">
            <h2 id="editTitle">Edit session</h2>
            <div class="field">
                <label class="lbl" for="fDay">Day</label>
                <select class="input" id="fDay">
                    <option value="1">Monday</option><option value="2">Tuesday</option><option value="3">Wednesday</option>
                    <option value="4">Thursday</option><option value="5">Friday</option><option value="6">Saturday</option><option value="7">Sunday</option>
                </select>
            </div>
            <div class="field">
                <label class="lbl" for="fTime">Time</label>
                <input class="input" type="time" id="fTime" required>
            </div>
            <div class="field">
                <label class="lbl" for="fTitle">Session name</label>
                <input class="input" type="text" id="fTitle" maxlength="60" required>
            </div>
            <div class="field">
                <label class="lbl" for="fPeople">Members</label>
                <input class="input" type="text" id="fPeople" maxlength="120" placeholder="Names, separated by commas">
            </div>
            <div class="dialog-actions">
                <button type="button" class="btn" id="cancelEdit">Cancel</button>
                <button type="submit" class="btn btn-green">Save changes</button>
            </div>
        </form>
    </dialog>
</main>

<script>
    (function () {
        var TZ = 'Asia/Manila'; // Tagum City time
        var KEY = 'rush.coach.schedule.v1';
        var DAY_SHORT = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        var live = document.getElementById('live');
        var timeEl = document.getElementById('liveTime');
        var dateEl = document.getElementById('liveDate');
        var nextEl = document.getElementById('liveNext');
        var calEl = document.getElementById('liveCal');
        var grid = document.getElementById('sessionGrid');
        var hint = document.getElementById('saveHint');
        var dialog = document.getElementById('editDialog');
        var form = document.getElementById('editForm');

        var defaults = JSON.parse(live.dataset.sessions);
        var sessions = defaults;
        try {
            var saved = JSON.parse(localStorage.getItem(KEY));
            if (Array.isArray(saved) && saved.length) { sessions = saved; hint.hidden = false; }
        } catch (e) { /* no saved schedule */ }

        var timeFmt = new Intl.DateTimeFormat('en-US', { timeZone: TZ, hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true });
        var dateFmt = new Intl.DateTimeFormat('en-US', { timeZone: TZ, weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
        var partsFmt = new Intl.DateTimeFormat('en-US', { timeZone: TZ, year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric', hour12: false, weekday: 'short' });

        function manilaNow() {
            var o = {};
            partsFmt.formatToParts(new Date()).forEach(function (p) { o[p.type] = p.value; });
            return { y: +o.year, m: +o.month, d: +o.day, h: (+o.hour) % 24, mi: +o.minute, wd: DAY_SHORT.indexOf(o.weekday) }; // wd: 0 = Mon
        }

        function fmtTime(t) {
            var p = t.split(':');
            var h = parseInt(p[0], 10);
            var ap = h >= 12 ? 'PM' : 'AM';
            return (h % 12 || 12) + ':' + p[1] + ' ' + ap;
        }

        function el(tag, cls, text) {
            var n = document.createElement(tag);
            if (cls) { n.className = cls; }
            if (text !== undefined) { n.textContent = text; }
            return n;
        }

        function persist() {
            try { localStorage.setItem(KEY, JSON.stringify(sessions)); } catch (e) { /* storage unavailable */ }
            hint.hidden = false;
        }

        function sortSessions() {
            sessions.sort(function (a, b) { return a.day - b.day || a.time.localeCompare(b.time); });
        }

        // ---- Calendar (real month, today highlighted, session days dotted) ----
        function renderCal(now) {
            var first = new Date(Date.UTC(now.y, now.m - 1, 1));
            var dim = new Date(Date.UTC(now.y, now.m, 0)).getUTCDate();
            var title = new Intl.DateTimeFormat('en-US', { timeZone: 'UTC', month: 'long', year: 'numeric' }).format(first);
            var has = {};
            sessions.forEach(function (s) { has[s.day] = true; });

            calEl.textContent = '';
            calEl.appendChild(el('div', 'cal-title', title));
            var g = el('div', 'cal-grid');
            ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(function (n) { g.appendChild(el('span', 'cal-head', n)); });
            for (var i = 0; i < first.getUTCDay(); i++) { g.appendChild(el('span')); }
            for (var d = 1; d <= dim; d++) {
                var dow = (first.getUTCDay() + d - 1) % 7;      // 0 = Sun
                var monFirst = dow === 0 ? 7 : dow;             // 1 = Mon ... 7 = Sun
                g.appendChild(el('span', 'cal-day' + (has[monFirst] ? ' has' : '') + (d === now.d ? ' today' : ''), String(d)));
            }
            calEl.appendChild(g);
            calEl.appendChild(el('div', 'cal-legend', 'Dot = you have a session that day'));
        }

        // ---- Next session countdown ----
        function renderNext(now) {
            var nowM = now.wd * 1440 + now.h * 60 + now.mi;
            var best = null, bestDiff = Infinity;
            sessions.forEach(function (s) {
                var p = s.time.split(':');
                var sm = (s.day - 1) * 1440 + (+p[0]) * 60 + (+p[1]);
                var diff = (sm - nowM + 10080) % 10080;
                if (diff < bestDiff) { bestDiff = diff; best = s; }
            });
            nextEl.textContent = '';
            if (!best) { nextEl.textContent = 'No sessions yet.'; return; }
            var parts = [];
            var days = Math.floor(bestDiff / 1440), hrs = Math.floor((bestDiff % 1440) / 60), mins = bestDiff % 60;
            if (days) { parts.push(days + ' d'); }
            if (hrs) { parts.push(hrs + ' h'); }
            if (mins || !parts.length) { parts.push(mins + ' min'); }
            var when = bestDiff === 0 ? 'Starting now' : 'In ' + parts.join(' ');
            nextEl.appendChild(el('strong', '', 'Next: ' + DAY_SHORT[best.day - 1] + ' ' + fmtTime(best.time) + ' · ' + best.title));
            nextEl.appendChild(document.createTextNode(when));
        }

        // ---- Session cards with Edit ----
        function renderCards(now) {
            sortSessions();
            grid.textContent = '';
            sessions.forEach(function (s) {
                var card = el('article', 'card session' + (s.day - 1 === now.wd ? ' is-today' : ''));
                var top = el('div', 'session-top');
                top.appendChild(el('span', 'session-day', DAY_SHORT[s.day - 1]));
                top.appendChild(el('span', 'session-time', fmtTime(s.time)));
                card.appendChild(top);
                card.appendChild(el('div', 'session-title', s.title));
                card.appendChild(el('div', 'session-people', s.people || 'No members listed'));

                var actions = el('div', 'session-actions');
                var edit = el('button', 'btn btn-xs', 'Edit');
                edit.type = 'button';
                edit.setAttribute('aria-label', 'Edit ' + DAY_SHORT[s.day - 1] + ' ' + fmtTime(s.time) + ' session');
                edit.addEventListener('click', function () { openEdit(s); });
                actions.appendChild(edit);
                if (s.day - 1 === now.wd) { actions.appendChild(el('span', 'pill pill-green', 'Today')); }
                card.appendChild(actions);
                grid.appendChild(card);
            });
        }

        var editing = null;
        function openEdit(s) {
            editing = s;
            document.getElementById('fDay').value = String(s.day);
            document.getElementById('fTime').value = s.time;
            document.getElementById('fTitle').value = s.title;
            document.getElementById('fPeople').value = s.people || '';
            dialog.showModal();
            document.getElementById('fTitle').focus();
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!editing) { return; }
            editing.day = parseInt(document.getElementById('fDay').value, 10);
            editing.time = document.getElementById('fTime').value;
            editing.title = document.getElementById('fTitle').value.trim();
            editing.people = document.getElementById('fPeople').value.trim();
            persist();
            dialog.close();
            refresh();
        });
        document.getElementById('cancelEdit').addEventListener('click', function () { dialog.close(); });

        document.getElementById('resetBtn').addEventListener('click', function () {
            if (!confirm('Go back to the original schedule?')) { return; }
            try { localStorage.removeItem(KEY); } catch (e) { /* ignore */ }
            sessions = JSON.parse(live.dataset.sessions);
            hint.hidden = true;
            refresh();
        });

        // ---- Live clock ----
        var lastDay = null;
        function refresh() {
            var now = manilaNow();
            lastDay = now.d;
            dateEl.textContent = dateFmt.format(new Date());
            renderCal(now);
            renderCards(now);
            renderNext(now);
        }
        function tick() {
            timeEl.textContent = timeFmt.format(new Date());
            var now = manilaNow();
            if (now.d !== lastDay) { refresh(); } else { renderNext(now); }
        }

        refresh();
        tick();
        setInterval(tick, 1000);
    })();
</script>

<script>
    // Notification bell: open/close the list and mark everything as read.
    (function () {
        var btn = document.getElementById('notifBtn');
        var panel = document.getElementById('notifPanel');
        var dot = document.getElementById('notifDot');
        var readBtn = document.getElementById('notifRead');
        if (!btn || !panel || !dot || !readBtn) { return; }

        function sync() {
            var n = panel.querySelectorAll('.notif-item.unread').length;
            dot.hidden = n === 0;
            btn.setAttribute('aria-label', n ? 'Notifications, ' + n + ' unread' : 'Notifications, none unread');
        }
        function setOpen(open) {
            panel.hidden = !open;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        btn.addEventListener('click', function (e) { e.stopPropagation(); setOpen(panel.hidden); });
        readBtn.addEventListener('click', function () {
            panel.querySelectorAll('.unread').forEach(function (i) { i.classList.remove('unread'); });
            sync();
        });
        document.addEventListener('click', function (e) { if (!panel.hidden && !panel.contains(e.target)) { setOpen(false); } });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { setOpen(false); btn.focus(); } });
        sync();
    })();
</script>
</body>
</html>
