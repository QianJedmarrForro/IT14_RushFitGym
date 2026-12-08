<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="/images/logo.svg">
    <title>History · Rush Fitness</title>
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

        /* History calendar */
        .history-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 28px; align-items: start; }
        .cal { padding: 28px 28px 32px; }
        .cal-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 18px; }
        .cal-head h2 { font: 600 24px 'Barlow', sans-serif; }
        .legend { font-size: 15px; color: var(--muted); }
        .weekdays, .days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; }
        .weekdays span { text-align: center; font-size: 15px; font-weight: 500; color: var(--muted); padding-bottom: 6px; }
        .day { aspect-ratio: 1; border: 2px solid transparent; border-radius: 14px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; font-family: 'Barlow', sans-serif; color: var(--ink); cursor: pointer; }
        .day .d { font-size: 20px; font-weight: 600; line-height: 1; }
        .day .n { font-size: 14px; color: var(--muted); line-height: 1; }
        .lvl0 { background: #ecf3e6; }
        .lvl1 { background: #e0f2cd; }
        .lvl2 { background: #cdecae; }
        .lvl3 { background: #b2e27f; }
        .lvl4 { background: #8dd653; }
        .day:hover { border-color: #6fc22c; }
        .day:focus-visible { outline: 2px solid var(--green); outline-offset: 2px; }
        .day.is-today { border-color: var(--ink); }
        .day[aria-pressed="true"] { background: var(--green); border-color: var(--green); color: #fff; }
        .day[aria-pressed="true"] .n { color: #d9f2bc; }
        .day.future { background: transparent; border-color: transparent; color: #b4b9b2; cursor: default; }
        .day.future:hover { border-color: transparent; }
        .detail { padding: 28px 32px 30px; }
        .detail h2 { font: 600 24px 'Barlow', sans-serif; margin-bottom: 16px; }
        .figs { display: flex; gap: 80px; flex-wrap: wrap; }
        .detail-note { margin-top: 14px; font-size: 16px; color: var(--muted); }
        @media (max-width: 1100px) { .history-grid { grid-template-columns: 1fr; } }
        @media (max-width: 760px) { .cal { padding: 18px; } .weekdays, .days { gap: 4px; } .day .d { font-size: 16px; } .day .n { font-size: 12px; } .figs { gap: 40px; } }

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
    $year = (int) date('Y');
    $month = (int) date('n');
    $daysInMonth = (int) date('t');
    $firstWeekday = (int) date('w', mktime(0, 0, 0, $month, 1, $year)); // 0 = Sunday
    $today = (int) date('j');

    // Temporary sample figures (day of month => number). Later, load real counts from your database.
    $checkinSample = [
        1 => 37, 2 => 63, 3 => 57, 4 => 67, 5 => 58, 6 => 80, 7 => 46, 8 => 32, 9 => 56, 10 => 61,
        11 => 71, 12 => 54, 13 => 75, 14 => 50, 15 => 36, 16 => 62, 17 => 56, 18 => 60, 19 => 58, 20 => 78,
        21 => 45, 22 => 34, 23 => 62, 24 => 58, 25 => 71, 26 => 55, 27 => 80, 28 => 47, 29 => 5,
    ];
    $renewalSample = [
        1 => 4, 2 => 3, 3 => 2, 4 => 5, 5 => 3, 6 => 6, 7 => 1, 8 => 1, 9 => 3, 10 => 4,
        11 => 5, 12 => 2, 13 => 6, 14 => 2, 15 => 1, 16 => 3, 17 => 2, 18 => 4, 19 => 3, 20 => 5,
        21 => 1, 22 => 1, 23 => 4, 24 => 3, 25 => 5, 26 => 2, 27 => 6, 28 => 2, 29 => 1,
    ];

    $days = [];
    for ($d = 1; $d <= $daysInMonth; $d++) {
        $checkins = $checkinSample[$d] ?? (30 + (($d * 17) % 45));
        $level = $checkins >= 75 ? 4 : ($checkins >= 65 ? 3 : ($checkins >= 55 ? 2 : ($checkins >= 40 ? 1 : 0)));
        $days[] = [
            'd'        => $d,
            'future'   => $d > $today,
            'today'    => $d === $today,
            'checkins' => $checkins,
            'renewals' => $renewalSample[$d] ?? (($d % 5) + 1),
            'level'    => $level,
            'label'    => date('D, M j', mktime(0, 0, 0, $month, $d, $year)),
        ];
    }
@endphp

<aside class="sidebar">
    <div class="brand">
        <img class="brand-logo" src="/images/logo.svg" alt="Rush Fitness Gym logo">
        <div>
            <div class="brand-name">Rush Fitness</div>
            <div class="brand-sub">Front desk</div>
        </div>
    </div>

    <nav class="nav">
        <a href="/admin/overview">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            Dashboard
        </a>
        <a href="/admin/scan-qr">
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

<main class="main">
    <header class="top">
        <div>
            <h1>History</h1>
            <p>Browse past days: check-ins and renewals.</p>
        </div>
        <div class="top-right">
            <span class="date">{{ date('l, F j, Y') }}</span>
            @include('shared.notifications')
            <div class="notif" hidden>
                <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications" aria-expanded="false" aria-controls="notifPanel"><svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="notif-dot" id="notifDot"></span></button>
                <div class="notif-panel" id="notifPanel" hidden>
                    <div class="notif-head"><strong>Notifications</strong><button type="button" class="link-btn" id="notifRead">Mark all as read</button></div>
                    <ul class="notif-list">
                    <li class="notif-item unread"><strong>2 memberships expiring this week</strong><span>Rey Magsaysay (Dec 3) and Mika Santos (Dec 5).</span></li>
                    <li class="notif-item unread"><strong>Payment pending</strong><span>Carlo Bautista · ₱2,700 cash payment. Confirm before renewing.</span></li>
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

    <section class="history-grid">
        <div class="card cal">
            <div class="cal-head">
                <h2>{{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}</h2>
                <span class="legend">Number = check-ins</span>
            </div>
            <div class="weekdays">
                <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
            </div>
            <div class="days">
                @for ($i = 0; $i < $firstWeekday; $i++)
                    <span></span>
                @endfor
                @foreach ($days as $day)
                    @if ($day['future'])
                        <span class="day future"><span class="d">{{ $day['d'] }}</span></span>
                    @else
                        <button type="button" class="day lvl{{ $day['level'] }}{{ $day['today'] ? ' is-today' : '' }}"
                                data-label="{{ $day['label'] }}"
                                data-checkins="{{ $day['checkins'] }}"
                                data-renewals="{{ $day['renewals'] }}"
                                aria-pressed="false">
                            <span class="d">{{ $day['d'] }}</span>
                            <span class="n">{{ $day['checkins'] }}</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="card detail" aria-live="polite">
            <h2 id="dLabel">Pick a day</h2>
            <div class="figs">
                <div>
                    <div class="stat-label">Check-ins</div>
                    <div class="stat-num" id="dCheckins">0</div>
                </div>
                <div>
                    <div class="stat-label">Renewals</div>
                    <div class="stat-num" id="dRenewals">0</div>
                </div>
            </div>
            <p class="detail-note">Sample figures for this prototype.</p>
        </div>
    </section>
</main>

<script>
    (function () {
        var days = document.querySelectorAll('button.day');
        var label = document.getElementById('dLabel');
        var checkins = document.getElementById('dCheckins');
        var renewals = document.getElementById('dRenewals');

        function select(btn) {
            days.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
            label.textContent = btn.dataset.label;
            checkins.textContent = btn.dataset.checkins;
            renewals.textContent = btn.dataset.renewals;
        }

        days.forEach(function (b) { b.addEventListener('click', function () { select(b); }); });
        if (days.length) { select(days[0]); }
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
