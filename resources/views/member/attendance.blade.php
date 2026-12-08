<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Attendance History · Rush Gym Fitness</title>
    <style>
        :root { --dark:#062009; --green:#16875f; --mint:#dcf7ea; --bg:#f3f8f5; --card:#fff; --line:#dce8e1; --ink:#15211c; --muted:#68766f; --amber:#925d08; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; color:var(--ink); background:var(--bg); font-family:Inter,ui-sans-serif,system-ui,sans-serif; }
        a { color:inherit; text-decoration:none; } button { font:inherit; }
        .shell { display:grid; min-height:100vh; grid-template-columns:270px 1fr; }
        .sidebar { display:flex; padding:28px 20px; color:#e7f3e1; background:var(--dark); flex-direction:column; }
        .brand { display:flex; align-items:center; gap:12px; margin-bottom:42px; font-weight:800; }
        .brand-mark { display:grid; width:42px; height:42px; place-items:center; border-radius:13px; color:#fff; background:var(--green); }
        .brand small { display:block; margin-top:2px; color:#a9c1b1; font-size:12px; font-weight:500; }
        .nav { display:grid; gap:7px; }
        .nav a { padding:13px 15px; border-radius:11px; color:#cce0d2; font-weight:650; }
        .nav a.active { color:#fff; background:rgba(220,247,234,.12); box-shadow:inset 3px 0 #52c99a; }
        .sidebar-foot { margin-top:auto; }
        .sidebar-foot p { color:#a9c1b1; font-size:13px; line-height:1.5; }
        .signout { padding:0; border:0; color:#fff; background:none; font-weight:700; cursor:pointer; }
        .main { min-width:0; padding:46px clamp(24px,5vw,68px); }
        .top { display:flex; align-items:flex-start; justify-content:space-between; gap:24px; margin-bottom:32px; }
        h1 { margin:0; font-size:clamp(2rem,4vw,3.3rem); letter-spacing:-.05em; }
        .top p { margin:8px 0 0; color:var(--muted); }
        .member-chip { padding:10px 14px; border:1px solid var(--line); border-radius:999px; background:#fff; font-size:12px; font-weight:800; white-space:nowrap; }
        .stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; margin-bottom:24px; }
        .card { border:1px solid var(--line); border-radius:20px; background:var(--card); box-shadow:0 14px 36px rgba(26,68,50,.06); }
        .stat { padding:22px; }
        .stat-label { color:var(--muted); font-size:11px; font-weight:800; letter-spacing:.09em; text-transform:uppercase; }
        .stat-value { margin-top:9px; font-size:clamp(1.5rem,3vw,2.2rem); font-weight:850; letter-spacing:-.04em; }
        .stat-note { margin-top:5px; color:var(--muted); font-size:12px; }
        .history { overflow:hidden; }
        .history-head { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:22px 24px; border-bottom:1px solid var(--line); }
        .history-head h2 { margin:0; font-size:20px; }
        .history-head span { color:var(--muted); font-size:12px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { padding:13px 24px; color:var(--muted); background:#f8fbf9; font-size:10px; font-weight:850; letter-spacing:.08em; text-align:left; text-transform:uppercase; white-space:nowrap; }
        td { padding:17px 24px; border-top:1px solid #edf2ef; font-size:14px; white-space:nowrap; }
        .date-main { display:block; font-weight:800; }
        .date-day { display:block; margin-top:3px; color:var(--muted); font-size:11px; }
        .pill { display:inline-flex; padding:5px 9px; border-radius:999px; font-size:10px; font-weight:850; letter-spacing:.06em; text-transform:uppercase; }
        .pill-complete { color:#0f6648; background:var(--mint); }
        .pill-open { color:var(--amber); background:#ffefc7; }
        .empty { padding:60px 24px; text-align:center; }
        .empty-icon { display:grid; width:58px; height:58px; margin:0 auto 16px; place-items:center; border-radius:18px; color:var(--green); background:var(--mint); font-size:25px; }
        .empty h2 { margin:0 0 8px; font-size:20px; }
        .empty p { max-width:440px; margin:0 auto; color:var(--muted); font-size:14px; line-height:1.55; }
        .pagination { display:flex; align-items:center; justify-content:space-between; gap:14px; padding:18px 24px; border-top:1px solid var(--line); }
        .pagination a,.pagination span { padding:9px 13px; border:1px solid var(--line); border-radius:10px; font-size:12px; font-weight:750; }
        .pagination span { color:#9ba6a0; background:#f7faf8; }
        @media(max-width:900px){.stats{grid-template-columns:1fr}.shell{grid-template-columns:1fr}.sidebar{min-height:auto}.nav{grid-template-columns:repeat(4,1fr)}.sidebar-foot{margin-top:25px}}
        @media(max-width:560px){.main{padding:28px 16px}.top{align-items:flex-start;flex-direction:column}.nav{grid-template-columns:repeat(2,1fr)}.nav a{padding:10px 5px;font-size:11px;text-align:center}.history-head{align-items:flex-start;flex-direction:column}th,td{padding-left:16px;padding-right:16px}}
    </style>
    <link rel="stylesheet" href="/css/member-portal.css">
</head>
<body>
@php
    $hours = intdiv($totalMinutes, 60);
    $minutes = $totalMinutes % 60;
    $lastCheckIn = $lastVisit?->checked_in_at?->copy()->timezone($timezone);
@endphp
<div class="shell">
    @include('member.partials.sidebar', ['active' => 'records'])

    <main class="main">
        @include('member.partials.topbar')
        <header class="top">
            <div><h1>Attendance history</h1><p>Track your gym visits, check-in times, and completed sessions.</p></div>
            <span class="member-chip">{{ $member->member_id }}</span>
        </header>

        <section class="stats" aria-label="Attendance summary">
            <article class="card stat"><div class="stat-label">Visits this month</div><div class="stat-value">{{ $monthVisits }}</div><div class="stat-note">Recorded QR check-ins</div></article>
            <article class="card stat"><div class="stat-label">Total tracked time</div><div class="stat-value">{{ $hours }}h {{ $minutes }}m</div><div class="stat-note">Completed visits</div></article>
            <article class="card stat"><div class="stat-label">Last visit</div><div class="stat-value">{{ $lastCheckIn?->format('M j') ?? '—' }}</div><div class="stat-note">{{ $lastCheckIn?->format('g:i A') ?? 'No visits recorded yet' }}</div></article>
        </section>

        <section class="card history">
            <div class="history-head"><h2>Your gym visits</h2><span>Times shown in Philippine Time</span></div>
            @if ($visits->isEmpty())
                <div class="empty"><div class="empty-icon" aria-hidden="true">↳</div><h2>No attendance yet</h2><p>Your first visit will appear here after the front desk scans your approved QR pass.</p></div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Time in</th><th>Time out</th><th>Duration</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($visits as $visit)
                            @php
                                $checkIn = $visit->checked_in_at->copy()->timezone($timezone);
                                $checkOut = $visit->checked_out_at?->copy()->timezone($timezone);
                                $duration = $visit->durationInMinutes();
                            @endphp
                            <tr>
                                <td><span class="date-main">{{ $checkIn->format('M j, Y') }}</span><span class="date-day">{{ $checkIn->format('l') }}</span></td>
                                <td>{{ $checkIn->format('g:i A') }}</td>
                                <td>{{ $checkOut?->format('g:i A') ?? 'Currently inside' }}</td>
                                <td>{{ $duration === null ? 'Ongoing' : intdiv($duration, 60).'h '.($duration % 60).'m' }}</td>
                                <td><span class="pill {{ $checkOut ? 'pill-complete' : 'pill-open' }}">{{ $checkOut ? 'Completed' : 'Checked in' }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($visits->hasPages())
                    <nav class="pagination" aria-label="Attendance pages">
                        @if ($visits->onFirstPage())<span>Previous</span>@else<a href="{{ $visits->previousPageUrl() }}">Previous</a>@endif
                        <span>Page {{ $visits->currentPage() }} of {{ $visits->lastPage() }}</span>
                        @if ($visits->hasMorePages())<a href="{{ $visits->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
                    </nav>
                @endif
            @endif
        </section>
    </main>
</div>
</body>
</html>
