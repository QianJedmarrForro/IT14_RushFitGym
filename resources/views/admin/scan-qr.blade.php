<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo.png">
    <title>Scan QR · Rush Fitness</title>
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

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; margin-bottom: 32px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 22px; }
        .stat { padding: 28px 28px 26px; }
        .stat-label { font-size: 17px; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; }
        .stat-num { font: 700 80px/1 'Barlow Condensed', sans-serif; margin: 12px 0 8px; }
        .stat-note { font-size: 18px; color: var(--muted); }
        .num-amber { color: var(--amber); }
        .num-red { color: var(--red); }

        /* Panels */
        .panels { display: grid; grid-template-columns: 1fr 1fr; gap: 34px; align-items: start; }
        .panel { padding: 28px 32px 30px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; min-height: 52px; padding-bottom: 18px; border-bottom: 1px solid var(--line); }
        .panel h2 { font: 600 28px 'Barlow', sans-serif; }
        .row { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--line); }
        .row:last-child { border-bottom: 0; padding-bottom: 0; }
        .row-name { font-size: 22px; font-weight: 600; }
        .row-sub { font-size: 18px; color: var(--muted); margin-top: 2px; }
        .row-time { font-size: 19px; }
        .checkin-row { padding: 16px 0; }


        /* Scan QR */
        .scan-grid { display: grid; grid-template-columns: 340px 1fr; gap: 22px; align-items: start; }
        .left { display: flex; flex-direction: column; gap: 16px; }
        .camera { background: var(--sidebar); border-radius: 22px; aspect-ratio: 1 / .85; position: relative; display: grid; place-items: center; }
        .frame { position: relative; width: 56%; aspect-ratio: 1; }
        .c { position: absolute; width: 30px; height: 30px; border: 0 solid #97f916; }
        .tl { top: 0; left: 0; border-top-width: 4px; border-left-width: 4px; border-top-left-radius: 6px; }
        .tr { top: 0; right: 0; border-top-width: 4px; border-right-width: 4px; border-top-right-radius: 6px; }
        .bl { bottom: 0; left: 0; border-bottom-width: 4px; border-left-width: 4px; border-bottom-left-radius: 6px; }
        .br { bottom: 0; right: 0; border-bottom-width: 4px; border-right-width: 4px; border-bottom-right-radius: 6px; }
        .beam { position: absolute; left: 6%; right: 6%; top: 50%; height: 2px; background: #97f916; }
        .camera.scanning .beam { animation: sweep .9s ease-in-out infinite alternate; }
        @keyframes sweep { from { top: 8%; } to { top: 92%; } }
        @media (prefers-reduced-motion: reduce) { .camera.scanning .beam { animation: none; } }
        .cam-label { position: absolute; bottom: 14px; left: 0; right: 0; text-align: center; font-size: 14px; color: #a8c3a3; }
        .try { padding: 22px; }
        .try h3 { font: 600 20px 'Barlow', sans-serif; margin-bottom: 6px; }
        .try p { font-size: 16px; color: var(--muted); margin-bottom: 16px; }
        .btn-block { width: 100%; justify-content: center; }
        .btn[disabled] { opacity: .6; cursor: wait; }
        .result { padding: 56px 48px; min-height: 280px; border-left: 6px solid transparent; }
        .result h2 { font: 700 56px/1 'Barlow Condensed', sans-serif; text-transform: uppercase; margin-bottom: 14px; }
        .result p { font-size: 20px; max-width: 60ch; }
        .meta { margin-top: 28px; display: grid; grid-template-columns: repeat(3, auto); gap: 6px 48px; justify-content: start; }
        .meta dt { font-size: 15px; color: var(--muted); }
        .meta dd { font-size: 22px; font-weight: 600; }
        .result.granted { border-left-color: var(--green); }
        .result.granted h2 { color: var(--green); }
        .result.expired { border-left-color: var(--red); }
        .result.expired h2 { color: var(--red); }
        .result.invalid { border-left-color: var(--amber); }
        .result.invalid h2 { color: var(--amber); }
        @media (max-width: 1100px) { .scan-grid { grid-template-columns: 1fr; } .meta { grid-template-columns: 1fr 1fr; } }

        @media (max-width: 1100px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .panels { grid-template-columns: 1fr; }
        }
        @media (max-width: 760px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .main { padding: 32px 18px; }
            h1 { font-size: 48px; }
            .top-right { padding-top: 0; }
        }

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
    // Temporary sample members, keyed by the code inside their QR.
    // Later, replace this with a database lookup.
    $members = [
        'RF-0001' => ['name' => 'Paolo Dela Cruz', 'plan' => 'Monthly',   'expires' => '2027-01-15'],
        'RF-0002' => ['name' => 'Rey Magsaysay',   'plan' => 'Monthly',   'expires' => '2026-12-03'],
        'RF-0003' => ['name' => 'Miguel Torres',   'plan' => 'Monthly',   'expires' => '2026-11-09'],
        'RF-0004' => ['name' => 'Carlo Bautista',  'plan' => 'Quarterly', 'expires' => '2026-11-20'],
    ];
@endphp

<aside class="sidebar">
    <div class="brand">
        <img class="brand-logo" src="/images/logo.png" alt="Rush Fitness Gym logo">
        <div>
            <div class="brand-name">Rush Fitness</div>
            <div class="brand-sub">Front desk</div>
        </div>
    </div>

    <nav class="nav">
        <a href="/admin/overview">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            Overview
        </a>
        <a href="/admin/scan-qr" class="active">
            <svg viewBox="0 0 24 24"><path d="M3 8V5a2 2 0 0 1 2-2h3M16 3h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3M7 12h10"/></svg>
            Scan QR
        </a>
        <a href="/admin/members">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c2 .7 3.5 2.6 3.5 5.7"/></svg>
            Members
        </a>
        <a href="/admin/payments">
            <svg viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19"/></svg>
            Payments
        </a>
        <a href="/admin/coaches">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6 1.6 0 3 .4 4.1 1.2"/><path d="m16 18 2 2 4-4"/></svg>
            Coaches
            <span class="badge">2</span>
        </a>
        <a href="/admin/attendance">
            <svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 17v-5M13 17V8M18 17v-8"/></svg>
            Attendance
        </a>
    </nav>

    <div class="sidebar-foot">
        <p class="signed">Signed in as gym staff (administrator).</p>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="signout">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Sign out
            </button>
        </form>
    </div>
</aside>

<main class="main" id="page" data-members="{{ json_encode($members) }}" data-today="{{ date('Y-m-d') }}">
    <header class="top">
        <div>
            <h1>Scan QR</h1>
            <p>Check the subscription before anyone walks in.</p>
        </div>
        <div class="top-right">
            <span class="date">{{ date('l, F j, Y') }}</span>
            <div class="notif">
                <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications" aria-expanded="false" aria-controls="notifPanel"><svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="notif-dot" id="notifDot"></span></button>
                <div class="notif-panel" id="notifPanel" hidden>
                    <div class="notif-head"><strong>Notifications</strong><button type="button" class="link-btn" id="notifRead">Mark all as read</button></div>
                    <ul class="notif-list">
                    <li class="notif-item unread"><strong>2 memberships expiring this week</strong><span>Rey Magsaysay (Dec 3) and Mika Santos (Dec 5).</span></li>
                    <li class="notif-item unread"><strong>Payment pending</strong><span>Carlo Bautista · ₱2,700 via GCash. Confirm before renewing.</span></li>
                    <li class="notif-item"><strong>New sign-up</strong><span>Andrea Villanueva is waiting for payment confirmation.</span></li>
                    <li class="notif-item"><strong>2 scans denied today</strong><span>Expired passes were turned away at the door.</span></li>
                    </ul>
                </div>
            </div>
            <a href="/admin/history" class="btn">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
                History
            </a>
        </div>
    </header>

    <section class="scan-grid">
        <div class="left">
            <div class="camera" id="camera">
                <div class="frame">
                    <span class="c tl"></span><span class="c tr"></span><span class="c bl"></span><span class="c br"></span>
                    <span class="beam"></span>
                </div>
                <p class="cam-label">Camera preview (mock)</p>
            </div>
            <div class="card try">
                <h3>Try a scan</h3>
                <p>No camera in this prototype. Press Scan QR to read a code.</p>
                <button type="button" class="btn btn-dark btn-block" id="scanBtn">Scan QR</button>
            </div>
        </div>

        <div class="card result" id="result" aria-live="polite">
            <h2 id="resTitle">Ready to scan</h2>
            <p id="resText">Point the camera at a member’s QR code. Entry is only granted to active memberships.</p>
            <dl class="meta" id="resMeta" hidden>
                <div><dt>Member</dt><dd id="mName"></dd></div>
                <div><dt>Plan</dt><dd id="mPlan"></dd></div>
                <div><dt id="mDateLabel">Valid until</dt><dd id="mDate"></dd></div>
            </dl>
        </div>
    </section>
</main>

<script>
    const page = document.getElementById('page');
    const members = JSON.parse(page.dataset.members);
    const today = new Date(page.dataset.today + 'T00:00:00');

    // Mock "camera": picks a code at random, including some that don't exist.
    // With a real scanner, call handleScan(theCodeItReads) instead.
    const samplePool = Object.keys(members).concat(['RF-OLD-2025', 'NOT-A-RUSH-CODE']);

    const camera = document.getElementById('camera');
    const scanBtn = document.getElementById('scanBtn');
    const result = document.getElementById('result');
    const meta = document.getElementById('resMeta');

    function formatDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function handleScan(code) {
        const member = members[code];
        result.className = 'card result';

        if (!member) {
            result.classList.add('invalid');
            document.getElementById('resTitle').textContent = 'Invalid QR code';
            document.getElementById('resText').textContent = 'This code isn’t registered with Rush Fitness, or it is out of date. Do not let them in. Ask the member to show their current QR code.';
            meta.hidden = true;
            return;
        }

        const expires = new Date(member.expires + 'T00:00:00');
        const daysAgo = Math.round((today - expires) / 86400000);
        const isExpired = expires < today;

        document.getElementById('mName').textContent = member.name;
        document.getElementById('mPlan').textContent = member.plan;
        document.getElementById('mDate').textContent = formatDate(expires);
        meta.hidden = false;

        if (isExpired) {
            result.classList.add('expired');
            document.getElementById('resTitle').textContent = 'Membership expired';
            document.getElementById('resText').textContent = member.name + '’s membership expired ' + daysAgo + ' day' + (daysAgo === 1 ? '' : 's') + ' ago. Entry denied. Offer to renew at the desk.';
            document.getElementById('mDateLabel').textContent = 'Expired on';
        } else {
            result.classList.add('granted');
            document.getElementById('resTitle').textContent = 'Access granted';
            document.getElementById('resText').textContent = member.name + ' is an active member. They can walk in.';
            document.getElementById('mDateLabel').textContent = 'Valid until';
        }
    }

    scanBtn.addEventListener('click', function () {
        scanBtn.disabled = true;
        scanBtn.textContent = 'Scanning QR…';
        camera.classList.add('scanning');

        setTimeout(function () {
            const code = samplePool[Math.floor(Math.random() * samplePool.length)];
            handleScan(code);
            camera.classList.remove('scanning');
            scanBtn.disabled = false;
            scanBtn.textContent = 'Scan QR';
        }, 900);
    });
</script>

<script>
    // Notification bell: open/close the list and mark everything as read.
    (function () {
        var btn = document.getElementById('notifBtn');
        var panel = document.getElementById('notifPanel');
        var dot = document.getElementById('notifDot');
        var readBtn = document.getElementById('notifRead');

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