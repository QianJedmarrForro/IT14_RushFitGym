<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile · Rush Gym Fitness</title>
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
        .status { padding:9px 13px; border-radius:999px; font-size:11px; font-weight:850; letter-spacing:.07em; text-transform:uppercase; }
        .status-approved { color:#0f6648; background:var(--mint); } .status-pending { color:var(--amber); background:#ffefc7; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:24px; align-items:start; }
        .card { padding:28px; border:1px solid var(--line); border-radius:22px; background:var(--card); box-shadow:0 14px 36px rgba(26,68,50,.07); }
        .card h2 { margin:0 0 22px; font-size:20px; }
        .facts { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; margin:0; }
        .facts div { min-width:0; padding-bottom:16px; border-bottom:1px solid #edf2ef; }
        .facts dt { margin-bottom:5px; color:var(--muted); font-size:10px; font-weight:800; letter-spacing:.09em; text-transform:uppercase; }
        .facts dd { margin:0; overflow-wrap:anywhere; font-size:15px; font-weight:750; text-transform:capitalize; }
        .wide { grid-column:1/-1; } .note { margin-top:22px; padding:15px; border-radius:13px; color:var(--muted); background:#f6faf7; font-size:13px; line-height:1.5; }
        @media(max-width:950px){.grid{grid-template-columns:1fr}}
        @media(max-width:800px){.shell{grid-template-columns:1fr}.sidebar{min-height:auto}.nav{grid-template-columns:repeat(4,1fr)}.sidebar-foot{margin-top:25px}}
        @media(max-width:560px){.main{padding:28px 16px}.top{flex-direction:column}.facts{grid-template-columns:1fr}.nav{grid-template-columns:repeat(2,1fr)}.nav a{padding:10px 5px;font-size:12px;text-align:center}}
    </style>
    <link rel="stylesheet" href="/css/member-portal.css">
</head>
<body>
@php
    $planLabels = ['basic_monthly' => 'Basic Monthly', 'quarterly_standard' => 'Quarterly Standard', 'annual_vip' => 'Annual VIP'];
    $coachingLabels = ['self_guided' => 'Self-Guided / No Coach', 'personal' => 'Personal 1-on-1 Coaching', 'group' => 'Group Class Coaching'];
@endphp
<div class="shell">
    @include('member.partials.sidebar', ['active' => 'profile'])
    <main class="main">
        @include('member.partials.topbar')
        <header class="top"><div><h1>My profile</h1><p>Review your personal, emergency, and training information.</p></div><span class="status status-{{ $member->approval_status }}">{{ $member->approval_status }}</span></header>

        <div class="grid">
            <section class="card">
                <h2>Personal information</h2>
                <dl class="facts">
                    <div><dt>Full name</dt><dd>{{ $member->name }}</dd></div>
                    <div><dt>Member ID</dt><dd>{{ $member->member_id }}</dd></div>
                    <div><dt>Email</dt><dd style="text-transform:none">{{ $member->email }}</dd></div>
                    <div><dt>Phone</dt><dd>{{ $member->phone }}</dd></div>
                    <div><dt>Date of birth</dt><dd>{{ $member->date_of_birth?->format('M j, Y') }}</dd></div>
                    <div><dt>Gender</dt><dd>{{ str($member->gender)->replace('_', ' ') }}</dd></div>
                    <div><dt>Emergency contact</dt><dd>{{ $member->emergency_contact_name }}</dd></div>
                    <div><dt>Emergency phone</dt><dd>{{ $member->emergency_contact_phone }}</dd></div>
                </dl>
            </section>

            <section class="card">
                <h2>Training preferences</h2>
                <dl class="facts">
                    <div><dt>Fitness goal</dt><dd>{{ str($member->fitness_goal)->replace('_', ' ') }}</dd></div>
                    <div><dt>Membership plan</dt><dd>{{ $planLabels[$member->membership_plan] ?? 'Not selected' }}</dd></div>
                    <div><dt>Coaching</dt><dd>{{ $coachingLabels[$member->coaching_preference] ?? 'Not selected' }}</dd></div>
                    <div><dt>Assigned coach</dt><dd>{{ $member->coach?->name ?? 'Not assigned' }}</dd></div>
                    <div class="wide"><dt>Available days</dt><dd>{{ collect($member->available_days ?? [])->map(fn ($day) => ucfirst($day))->join(', ') }}</dd></div>
                    <div><dt>Available from</dt><dd>{{ $member->available_from ? date('g:i A', strtotime($member->available_from)) : 'Not provided' }}</dd></div>
                    <div><dt>Available until</dt><dd>{{ $member->available_until ? date('g:i A', strtotime($member->available_until)) : 'Not provided' }}</dd></div>
                </dl>
                @if ($member->approval_status !== 'approved')<div class="note">Your profile is complete. The QR pass stays locked while the administrator reviews your membership.</div>@endif
            </section>
        </div>
    </main>
</div>
</body>
</html>
