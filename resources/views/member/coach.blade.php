<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Coach · Rush Gym Fitness</title>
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
        .nav { display:grid; gap:7px; } .nav a { padding:13px 15px; border-radius:11px; color:#cce0d2; font-weight:650; }
        .nav a.active { color:#fff; background:rgba(220,247,234,.12); box-shadow:inset 3px 0 #52c99a; }
        .sidebar-foot { margin-top:auto; } .sidebar-foot p { color:#a9c1b1; font-size:13px; line-height:1.5; }
        .signout { padding:0; border:0; color:#fff; background:none; font-weight:700; cursor:pointer; }
        .main { min-width:0; padding:46px clamp(24px,5vw,68px); }
        .top { display:flex; align-items:flex-start; justify-content:space-between; gap:24px; margin-bottom:32px; }
        h1 { margin:0; font-size:clamp(2rem,4vw,3.3rem); letter-spacing:-.05em; } .top p { margin:8px 0 0; color:var(--muted); }
        .member-chip { padding:11px 15px; border:1px solid var(--line); border-radius:999px; background:#fff; font-size:13px; font-weight:750; }
        .card { max-width:760px; padding:30px; border:1px solid var(--line); border-radius:22px; background:var(--card); box-shadow:0 14px 36px rgba(26,68,50,.07); }
        .coach-head { display:flex; align-items:center; gap:18px; margin-bottom:25px; }
        .avatar { display:grid; width:68px; height:68px; place-items:center; border-radius:20px; color:#fff; background:var(--green); font-size:25px; font-weight:850; }
        .coach-head h2 { margin:0; font-size:24px; } .coach-head p { margin:5px 0 0; color:var(--muted); }
        .facts { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; margin:0; }
        .facts div { padding:17px; border-radius:14px; background:#f6faf7; } .facts dt { margin-bottom:5px; color:var(--muted); font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        .facts dd { margin:0; font-size:16px; font-weight:750; overflow-wrap:anywhere; }
        .empty-state { text-align:center; } .empty-icon { display:grid; width:68px; height:68px; margin:0 auto 18px; place-items:center; border-radius:20px; background:var(--mint); font-size:30px; }
        .empty-state h2 { margin:0 0 8px; } .empty-state p { max-width:520px; margin:0 auto; color:var(--muted); line-height:1.6; }
        .pending { display:inline-flex; margin-top:18px; padding:7px 11px; border-radius:999px; color:var(--amber); background:#ffefc7; font-size:11px; font-weight:850; text-transform:uppercase; }
        @media(max-width:800px){.shell{grid-template-columns:1fr}.sidebar{min-height:auto}.nav{grid-template-columns:repeat(4,1fr)}.sidebar-foot{margin-top:25px}}
        @media(max-width:560px){.main{padding:28px 16px}.top{flex-direction:column}.facts{grid-template-columns:1fr}.nav{grid-template-columns:repeat(2,1fr)}.nav a{padding:10px 5px;font-size:12px;text-align:center}}
    </style>
    <link rel="stylesheet" href="/css/member-portal.css">
</head>
<body>
<div class="shell">
    @include('member.partials.sidebar', ['active' => 'contact'])
    <main class="main">
        @include('member.partials.topbar')
        <header class="top"><div><h1>Contact</h1><p>View your coaching contact and support information.</p></div><span class="member-chip">{{ $member->member_id }}</span></header>

        @if ($member->coach)
            <section class="card">
                <div class="coach-head"><div class="avatar">{{ str($member->coach->name)->substr(0, 1)->upper() }}</div><div><h2>{{ $member->coach->name }}</h2><p>Your assigned Rush Gym coach</p></div></div>
                <dl class="facts">
                    <div><dt>Email</dt><dd>{{ $member->coach->email }}</dd></div>
                    <div><dt>Phone</dt><dd>{{ $member->coach->phone ?: 'Not provided' }}</dd></div>
                    <div><dt>Coaching setup</dt><dd>{{ $member->coaching_preference === 'personal' ? 'Personal 1-on-1 Coaching' : 'Group Class Coaching' }}</dd></div>
                    <div><dt>Member availability</dt><dd>{{ collect($member->available_days ?? [])->map(fn ($day) => ucfirst($day))->join(', ') }}</dd></div>
                </dl>
            </section>
        @elseif($member->latestCoachRequest)
            <section class="card empty-state"><div class="empty-icon" aria-hidden="true">⌛</div><h2>Coach request {{ $member->latestCoachRequest->status }}</h2><p>{{ $member->latestCoachRequest->coach->name }} received your request on {{ $member->latestCoachRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p><span class="pending">Waiting for coach response</span></section>
        @else
            <section class="card empty-state">
                <div class="empty-icon" aria-hidden="true">👤</div>
                @if ($member->coaching_preference === 'self_guided')
                    <h2>No coach requested</h2><p>You selected Self-Guided during onboarding. Your profile and membership portal remain available without a coach.</p>
                @else
                    <h2>Waiting for coach assignment</h2><p>Your coaching preference was received. The gym administrator will link an available coach to your account.</p>
                @endif
                @if ($member->approval_status !== 'approved')<span class="pending">Membership pending approval</span>@endif
            </section>
        @endif
    </main>
</div>
</body>
</html>
