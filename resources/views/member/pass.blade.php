<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="/images/logo.png">
    <title>My pass · Rush Fitness</title>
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

        /* Member portal */
        .btn[disabled] { opacity: .6; cursor: not-allowed; }
        .pass-grid { display: grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 28px; align-items: start; }
        .pass { padding: 32px; text-align: center; }
        .qr-box { width: 288px; height: 288px; margin: 0 auto 22px; padding: 16px; background: #fff; border: 1px solid var(--line); border-radius: 18px; display: grid; place-items: center; }
        .qr-box img, .qr-box canvas { display: block; width: 256px; height: 256px; }
        .qr-box.is-off { opacity: .25; }
        .qr-error { color: var(--red); font-size: 16px; margin-bottom: 16px; }
        .pass-name { font: 600 26px 'Barlow', sans-serif; }
        .pass-id { font-size: 18px; color: var(--muted); margin: 2px 0 22px; }
        .info { padding: 28px 32px 30px; }
        .info h2 { font: 600 24px 'Barlow', sans-serif; margin-bottom: 18px; }
        .facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px 40px; }
        .facts dt { font-size: 13px; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 4px; }
        .facts dd { font-size: 22px; font-weight: 500; }
        .notice { margin-top: 26px; padding: 14px 18px; border: 1px solid #e3b95a; border-radius: 14px; background: #fff; }
        .notice strong { display: block; font-size: 18px; }
        .notice span { font-size: 16px; color: var(--muted); }
        .tip { margin-top: 20px; font-size: 17px; color: var(--muted); }
        .me-grid { display: grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 28px; align-items: start; }
        .me-card { padding: 28px 32px 30px; }
        .me-card .facts { grid-template-columns: 1fr; gap: 18px; margin-bottom: 26px; }
        .notes h2 { font: 600 13px 'Barlow', sans-serif; letter-spacing: .1em; text-transform: uppercase; margin-bottom: 12px; }
        .note { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 16px 20px; margin-bottom: 12px; border-color: #dde9d5; }
        .note.warn { border-color: #e3b95a; }
        .note strong { display: block; font-size: 19px; }
        .note span { font-size: 16px; color: var(--muted); }
        .coach-card { padding: 28px 32px; max-width: 560px; margin-bottom: 32px; }
        .coach-head { display: flex; align-items: center; gap: 18px; margin-bottom: 22px; }
        .avatar { width: 64px; height: 64px; border-radius: 18px; background: var(--green); color: #fff; display: grid; place-items: center; font: 700 28px 'Barlow Condensed', sans-serif; flex-shrink: 0; }
        .coach-card h2 { font: 600 26px 'Barlow', sans-serif; }
        .coach-focus { font-size: 18px; color: var(--muted); }
        .section-title { font: 600 24px 'Barlow', sans-serif; margin-bottom: 16px; }
        @media (max-width: 1100px) { .pass-grid, .me-grid { grid-template-columns: 1fr; } }
        @media (max-width: 760px) { .qr-box { width: 100%; max-width: 288px; } .facts { grid-template-columns: 1fr; } }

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
    // Temporary sample data. Later, load the signed-in member's own details from your database.
    $user = auth()->user();
    $name = $user?->name ?? 'Mika Santos';
    $memberId = 'RFG-0142';

    $plan = 'Monthly';
    $days = 6; // days until the membership ends (negative = already ended)
    $status = $days < 0 ? 'expired' : ($days <= 7 ? 'expiring' : 'active');
    $time = strtotime(sprintf('%+d days', $days));
    $endsText = date(date('Y', $time) === date('Y') ? 'M j' : 'M j, Y', $time);
    $labels = ['active' => 'Active', 'expiring' => 'Expiring soon', 'expired' => 'Expired'];
    $pills  = ['active' => 'green',  'expiring' => 'amber',         'expired' => 'red'];
@endphp

<aside class="sidebar">
    <div class="brand">
        <img class="brand-logo" src="/images/logo.png" alt="Rush Fitness Gym logo">
        <div>
            <div class="brand-name">Rush Fitness</div>
            <div class="brand-sub">Member portal</div>
        </div>
    </div>

    <nav class="nav">
        <a href="/member/home" class="active">
            <svg viewBox="0 0 24 24"><path d="M3 8V5a2 2 0 0 1 2-2h3M16 3h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3M7 12h10"/></svg>
            My pass
        </a>
        <a href="/member/coach">
            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            Coach
        </a>
        <a href="/member/me">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
            Me
        </a>
    </nav>

    <div class="sidebar-foot">
        <p class="signed">Member view: you only see your own pass and details.</p>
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
            <h1>My pass</h1>
            <p>Show this code at the front desk.</p>
        </div>
        <div class="top-right">
            <span class="date">{{ $name }} · {{ $memberId }}</span>
            <div class="notif">
                <button type="button" class="icon-btn" id="notifBtn" aria-label="Notifications" aria-expanded="false" aria-controls="notifPanel"><svg viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg><span class="notif-dot" id="notifDot"></span></button>
                <div class="notif-panel" id="notifPanel" hidden>
                    <div class="notif-head"><strong>Notifications</strong><button type="button" class="link-btn" id="notifRead">Mark all as read</button></div>
                    <ul class="notif-list">
                    <li class="notif-item unread"><strong>Membership expires Dec 5</strong><span>Renew at the front desk to keep your pass active.</span></li>
                    <li class="notif-item unread"><strong>Session reminder</strong><span>Mon 5:30 PM with Coach Dante.</span></li>
                    <li class="notif-item"><strong>Checked in</strong><span>Fri, Nov 27 · 6:05 PM</span></li>
                    </ul>
                </div>
            </div>
            <a href="#" class="btn"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg> History</a>
        </div>
    </header>

    <section class="pass-grid">
        <div class="card pass" id="pass" data-name="{{ $name }}" data-id="{{ $memberId }}">
            <div class="qr-box {{ $status === 'expired' ? 'is-off' : '' }}" id="qr" role="img" aria-label="QR pass for {{ $name }}"></div>
            <p class="qr-error" id="qrError" hidden>The QR code could not load. Check your internet connection and refresh the page.</p>
            <div class="pass-name">{{ $name }}</div>
            <div class="pass-id">{{ $memberId }}</div>
            <button type="button" class="btn btn-dark" id="saveBtn"><svg viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M4 21h16"/></svg> Save QR</button>
        </div>

        <div class="card info">
            <h2>Pass details</h2>
            <dl class="facts">
                <div><dt>Status</dt><dd><span class="pill pill-{{ $pills[$status] }}">{{ $labels[$status] }}</span></dd></div>
                <div><dt>Plan</dt><dd>{{ $plan }}</dd></div>
                <div><dt>Member</dt><dd>{{ $name }}</dd></div>
                <div><dt>{{ $status === 'expired' ? 'Ended on' : 'Valid until' }}</dt><dd>{{ $endsText }}</dd></div>
            </dl>

            @if ($status === 'expired')
                <div class="notice"><strong>Your pass is switched off</strong><span>Renew at the front desk to turn it back on.</span></div>
            @elseif ($status === 'expiring')
                <div class="notice"><strong>Membership expires {{ $endsText }}</strong><span>Renew at the front desk to keep your pass active.</span></div>
            @endif

            <p class="tip">Staff scan this code before you walk in. Turn your screen brightness up, or save the QR and show it from your photos.</p>
        </div>
    </section>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    (function () {
        var pass = document.getElementById('pass');
        var box = document.getElementById('qr');
        var saveBtn = document.getElementById('saveBtn');
        var error = document.getElementById('qrError');
        var id = pass.dataset.id;
        var name = pass.dataset.name;
        var dark = '#062009';

        if (typeof QRCode === 'undefined') {
            error.hidden = false;
            saveBtn.disabled = true;
            return;
        }

        new QRCode(box, { text: id, width: 256, height: 256, colorDark: dark, colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });

        // Save a PNG with the QR, the member's name and ID.
        saveBtn.addEventListener('click', function () {
            var tmp = document.createElement('div');
            new QRCode(tmp, { text: id, width: 480, height: 480, colorDark: dark, colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
            var qr = tmp.querySelector('canvas');

            var out = document.createElement('canvas');
            out.width = 600;
            out.height = 760;
            var ctx = out.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, out.width, out.height);
            ctx.drawImage(qr, 60, 60, 480, 480);
            ctx.textAlign = 'center';
            ctx.fillStyle = dark;
            ctx.font = '700 40px sans-serif';
            ctx.fillText(name, 300, 610);
            ctx.font = '600 30px sans-serif';
            ctx.fillText(id, 300, 660);
            ctx.fillStyle = '#4a544e';
            ctx.font = '500 24px sans-serif';
            ctx.fillText('Rush Fitness Gym', 300, 710);

            var link = document.createElement('a');
            link.download = 'rush-fitness-pass-' + id + '.png';
            link.href = out.toDataURL('image/png');
            link.click();
        });
    })();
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