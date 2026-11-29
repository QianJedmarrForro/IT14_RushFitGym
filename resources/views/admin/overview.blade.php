<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Overview · Rush Fitness</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar: #13201a;
            --sidebar-active: #1d2f26;
            --bg: #f3f4ef;
            --card: #ffffff;
            --line: #e6e8e1;
            --ink: #0f1a14;
            --muted: #4a544e;
            --green: #1e7a3c;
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
            color: #e8efe9;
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
        .brand-sub { font-size: 15px; color: #a9b7ae; margin-top: 4px; }

        .nav { display: flex; flex-direction: column; gap: 6px; }
        .nav a {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 20px; border-radius: 12px;
            font-weight: 500; font-size: 18px; color: #dbe5de;
        }
        .nav a:hover { background: rgba(255,255,255,.05); }
        .nav a.active { background: var(--sidebar-active); color: #fff; }
        .nav a:focus-visible, .btn:focus-visible { outline: 2px solid #5fd08a; outline-offset: 2px; }
        .badge {
            margin-left: auto; background: var(--green); color: #fff;
            font-size: 15px; font-weight: 600; min-width: 36px; text-align: center;
            padding: 3px 10px; border-radius: 999px;
        }
        .sidebar-foot { margin-top: auto; padding: 0 8px; }
        .signed { font-size: 16px; color: #a9b7ae; line-height: 1.45; margin-bottom: 22px; }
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
        .btn:hover { background: #f0f2ec; }
        .btn-dark { background: var(--sidebar); color: #fff; border-color: var(--sidebar); }
        .btn-dark:hover { background: #1d2f26; }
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
    </style>
</head>
<body>

@php
    // Temporary sample data. Later, pass these from your controller instead.
    $stats = [
        'checked_in' => 5,
        'active'     => 8,
        'total'      => 10,
        'expiring'   => 2,
        'expired'    => 2,
    ];

    $needsAttention = [
        ['name' => 'Miguel Torres',  'note' => 'Expired 20 days ago'],
        ['name' => 'Carlo Bautista', 'note' => 'Expired 9 days ago'],
        ['name' => 'Rey Magsaysay',  'note' => 'Expires in 4 days · Dec 3, 2026'],
        ['name' => 'Mika Santos',    'note' => 'Expires in 6 days · Dec 5, 2026'],
    ];

    $checkins = [
        ['name' => 'Paolo Dela Cruz', 'time' => '6:12 PM'],
        ['name' => 'Jessa Mae Ramos', 'time' => '6:05 PM'],
        ['name' => 'Noel Garcia',     'time' => '5:48 PM'],
        ['name' => 'Liza Fernandez',  'time' => '5:40 PM'],
        ['name' => 'Joy Delos Santos','time' => '5:31 PM'],
    ];
@endphp

<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">R</div>
        <div>
            <div class="brand-name">Rush Fitness</div>
            <div class="brand-sub">Front desk</div>
        </div>
    </div>

    <nav class="nav">
        <a href="/admin/overview" class="active">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
            Overview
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
            <h1>Overview</h1>
            <p>Who is in, who is expiring, what needs doing.</p>
        </div>
        <div class="top-right">
            <span class="date">{{ date('l, F j, Y') }}</span>
            <a href="/admin/history" class="btn">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/></svg>
                History
            </a>
        </div>
    </header>

    <section class="stats">
        <div class="card stat">
            <div class="stat-label">Checked in today</div>
            <div class="stat-num">{{ $stats['checked_in'] }}</div>
            <div class="stat-note">Successful scans so far</div>
        </div>
        <div class="card stat">
            <div class="stat-label">Active memberships</div>
            <div class="stat-num">{{ $stats['active'] }}</div>
            <div class="stat-note">of {{ $stats['total'] }} members</div>
        </div>
        <div class="card stat">
            <div class="stat-label">Expiring in 7 days</div>
            <div class="stat-num num-amber">{{ $stats['expiring'] }}</div>
            <div class="stat-note">Remind at the desk</div>
        </div>
        <div class="card stat">
            <div class="stat-label">Expired</div>
            <div class="stat-num num-red">{{ $stats['expired'] }}</div>
            <div class="stat-note">Denied at the door</div>
        </div>
    </section>

    <section class="panels">
        <div class="card panel">
            <div class="panel-head">
                <h2>Needs attention</h2>
            </div>
            @foreach ($needsAttention as $member)
                <div class="row">
                    <div>
                        <div class="row-name">{{ $member['name'] }}</div>
                        <div class="row-sub">{{ $member['note'] }}</div>
                    </div>
                    <a href="#" class="btn btn-sm">Renew</a>
                </div>
            @endforeach
        </div>

        <div class="card panel">
            <div class="panel-head">
                <h2>Latest check-ins</h2>
                <a href="/admin/scan-qr" class="btn btn-dark btn-sm">Open scanner</a>
            </div>
            @foreach ($checkins as $checkin)
                <div class="row checkin-row">
                    <div class="row-name">{{ $checkin['name'] }}</div>
                    <div class="row-time">{{ $checkin['time'] }}</div>
                </div>
            @endforeach
        </div>
    </section>
</main>

</body>
</html>