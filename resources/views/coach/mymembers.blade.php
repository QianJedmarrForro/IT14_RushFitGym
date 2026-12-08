<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coach Portal · Rush Gym Fitness</title>
    <style>
        :root { --dark: #062009; --green: #16875f; --mint: #dcf7ea; --bg: #f3f8f5; --card: #fff; --line: #dce8e1; --ink: #15211c; --muted: #68766f; --amber: #925d08; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; color: var(--ink); background: var(--bg); font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        .shell { display: grid; min-height: 100vh; grid-template-columns: 270px 1fr; }
        .sidebar { display: flex; padding: 28px 20px; color: #e7f3e1; background: var(--dark); flex-direction: column; }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 40px; color: #fff; font-weight: 850; }
        .brand-mark { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 13px; background: var(--green); }
        .brand small { display: block; margin-top: 2px; color: #a9c1b1; font-size: 12px; font-weight: 500; }
        .nav { display: grid; gap: 7px; }
        .nav a { padding: 13px 15px; border-radius: 11px; color: #cce0d2; font-weight: 650; }
        .nav a.active { color: #fff; background: rgba(220, 247, 234, .12); box-shadow: inset 3px 0 #52c99a; }
        .sidebar-foot { margin-top: auto; }
        .sidebar-foot p { color: #a9c1b1; font-size: 13px; }
        .signout { padding: 0; border: 0; color: #fff; background: none; font-weight: 700; cursor: pointer; }
        .main { min-width: 0; padding: 46px clamp(24px, 5vw, 68px); }
        .top { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 30px; }
        h1 { margin: 0; font-size: clamp(2rem, 4vw, 3.3rem); letter-spacing: -.05em; }
        .top p { margin: 8px 0 0; color: var(--muted); }
        .coach-chip { padding: 10px 14px; border: 1px solid var(--line); border-radius: 999px; background: #fff; font-size: 12px; font-weight: 800; }
        .summary { display: grid; grid-template-columns: repeat(2, minmax(0, 220px)); gap: 13px; margin-bottom: 24px; }
        .summary-card { padding: 18px; border: 1px solid var(--line); border-radius: 16px; background: #fff; }
        .summary-card strong { display: block; font-size: 28px; }
        .summary-card span { color: var(--muted); font-size: 12px; }
        .layout { display: grid; grid-template-columns: minmax(320px, .85fr) minmax(420px, 1.4fr); gap: 24px; align-items: start; }
        .card { overflow: hidden; border: 1px solid var(--line); border-radius: 20px; background: var(--card); box-shadow: 0 14px 36px rgba(26, 68, 50, .07); }
        .card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 20px; border-bottom: 1px solid var(--line); }
        .card-head h2 { margin: 0; font-size: 18px; }
        .badge { display: inline-grid; min-width: 26px; min-height: 26px; padding: 0 7px; place-items: center; border-radius: 999px; color: #fff; background: var(--green); font-size: 11px; font-weight: 850; }
        .notifications { display: grid; }
        .notification { padding: 18px 20px; border-bottom: 1px solid #edf2ef; }
        .notification:last-child { border-bottom: 0; }
        .notification.unread { background: #f4fcf8; box-shadow: inset 3px 0 var(--green); }
        .notification strong { display: block; margin-bottom: 5px; font-size: 14px; }
        .notification p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.5; }
        .notification time { display: block; margin-top: 8px; color: #8b9790; font-size: 10px; }
        .empty { padding: 36px 20px; color: var(--muted); text-align: center; font-size: 13px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 18px; border-bottom: 1px solid #edf2ef; text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 10px; letter-spacing: .09em; text-transform: uppercase; }
        td { font-size: 13px; }
        .member-name { font-size: 14px; font-weight: 800; }
        .sub { margin-top: 3px; color: var(--muted); font-size: 11px; }
        .days { max-width: 260px; line-height: 1.45; text-transform: capitalize; }
        @media (max-width: 1000px) { .layout { grid-template-columns: 1fr; } }
        @media (max-width: 800px) { .shell { grid-template-columns: 1fr; } .sidebar { min-height: auto; } .nav { grid-template-columns: repeat(3, 1fr); } .sidebar-foot { margin-top: 25px; } }
        @media (max-width: 560px) { .main { padding: 28px 14px; } .top { align-items: flex-start; flex-direction: column; } .summary { grid-template-columns: 1fr 1fr; } .nav a { padding: 10px 5px; font-size: 12px; text-align: center; } }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('coach.home') }}"><span class="brand-mark">RG</span><span>Rush Gym Fitness<small>Coach portal</small></span></a>
        <nav class="nav" aria-label="Coach portal">
            <a class="active" href="{{ route('coach.home') }}">Dashboard</a>
            <a href="/coach/schedule">Schedule</a>
            <a href="/coach/contact">Contact</a>
        </nav>
        <div class="sidebar-foot">
            <p>Availability updates from your assigned members appear here.</p>
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="signout" type="submit">Sign out</button></form>
        </div>
    </aside>

    <main class="main">
        <header class="top">
            <div><h1>Coach Dashboard</h1><p>See assigned members and their latest availability updates.</p></div>
            <div style="display:flex;align-items:center;gap:14px">@include('shared.notifications') @include('shared.account-menu')</div>
        </header>

        <section class="summary" aria-label="Coach summary">
            <div class="summary-card"><strong>{{ $members->count() }}</strong><span>Assigned members</span></div>
            <div class="summary-card"><strong>{{ $availabilityNotifications->whereNull('read_at')->count() }}</strong><span>New availability updates</span></div>
        </section>

        <div class="layout">
            <section class="card">
                <div class="card-head"><h2>Availability notifications</h2><span class="badge">{{ $availabilityNotifications->whereNull('read_at')->count() }}</span></div>
                <div class="notifications">
                    @forelse ($availabilityNotifications as $notification)
                        <article class="notification {{ $notification->read_at ? '' : 'unread' }}">
                            <strong>{{ $notification->data['member_name'] }} updated availability</strong>
                            <p>{{ collect($notification->data['available_days'])->map(fn ($day) => ucfirst($day))->join(', ') }}</p>
                            <p>{{ date('g:i A', strtotime($notification->data['available_from'])) }}–{{ date('g:i A', strtotime($notification->data['available_until'])) }}</p>
                            <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                        </article>
                    @empty
                        <div class="empty">No availability updates yet.</div>
                    @endforelse
                </div>
            </section>

            <section class="card">
                <div class="card-head"><h2>Assigned members</h2></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Member</th><th>Available days</th><th>Available time</th></tr></thead>
                        <tbody>
                        @forelse ($members as $member)
                            <tr>
                                <td><div class="member-name">{{ $member->name }}</div><div class="sub">{{ $member->member_id }}</div></td>
                                <td class="days">{{ collect($member->available_days ?? [])->map(fn ($day) => ucfirst($day))->join(', ') ?: 'Not provided' }}</td>
                                <td>{{ $member->available_from && $member->available_until ? date('g:i A', strtotime($member->available_from)).'–'.date('g:i A', strtotime($member->available_until)) : 'Not provided' }}</td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="3">No approved members are assigned to you.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
