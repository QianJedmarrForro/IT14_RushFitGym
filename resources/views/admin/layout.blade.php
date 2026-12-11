<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/logo.svg">
    <title>@yield('title', 'Administration') · Rush Fitness</title>
    <link rel="stylesheet" href="/css/admin-portal.css">
    <link rel="stylesheet" href="/css/admin-account-menu.css">
    @stack('styles')
    <link rel="stylesheet" href="/css/portal-theme.css">
</head>
<body>
@php
    $active = $active ?? '';
    $initial = strtoupper(substr(auth()->user()->name, 0, 1));
@endphp
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin.overview') }}">
            <img src="/images/logo.svg" alt="Rush Fitness Gym">
            <div><strong>RUSH</strong><span>FITNESS GYM</span></div>
        </a>
        <nav class="admin-nav" aria-label="Administration">
            <p class="admin-nav-label">ADMINISTRATION</p>
            <a class="{{ $active === 'overview' ? 'active' : '' }}" href="{{ route('admin.overview') }}">Dashboard</a>
            <a class="{{ $active === 'payments' ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">Payments</a>
            <a class="{{ $active === 'scanner' ? 'active' : '' }}" href="{{ route('admin.attendance.scanner') }}">Scan attendance</a>
            <a class="{{ $active === 'attendance' ? 'active' : '' }}" href="{{ route('admin.attendance.index') }}">Attendance</a>
            <a class="{{ $active === 'members' ? 'active' : '' }}" href="{{ route('admin.members.index') }}">Members</a>
            <a class="{{ $active === 'member-import' ? 'active' : '' }}" href="{{ route('admin.member-import.create') }}">Import members</a>
            <a class="{{ $active === 'coaches' ? 'active' : '' }}" href="{{ route('admin.coaches.index') }}">Coaches</a>
            <a class="{{ $active === 'plans' ? 'active' : '' }}" href="{{ route('admin.plans.index') }}">Plans</a>
            <a class="{{ $active === 'reviews' ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Approval reviews</a>
            <a class="{{ $active === 'contact' ? 'active' : '' }}" href="{{ route('admin.contact') }}">Contact</a>
        </nav>
        <div class="admin-profile">
            <div class="admin-avatar">{{ $initial }}</div>
            <div><strong>{{ auth()->user()->name }}</strong><span>Admin</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-signout" type="submit">Sign out</button></form></div>
        </div>
    </aside>
    <div class="admin-content-shell">
        <header class="admin-topbar">
            <a class="admin-top-brand" href="{{ route('admin.overview') }}"><img src="/images/logo.svg" alt=""><div><b>RUSH</b><span>Administration</span></div></a>
            <div class="admin-top-actions">
                @include('shared.notifications')
                <div class="admin-account-menu" data-admin-account-menu>
                    <button class="admin-avatar admin-avatar-button" type="button" data-admin-account-toggle aria-label="Open administrator account menu" aria-expanded="false" aria-controls="adminAccountDropdown">{{ $initial }}</button>
                    <div class="admin-account-dropdown" id="adminAccountDropdown" data-admin-account-dropdown hidden>
                        <div class="admin-account-summary"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div>
                        <a href="{{ route('admin.profile.show') }}"><span aria-hidden="true">○</span> Profile</a>
                        <a href="{{ route('admin.password.edit') }}"><span aria-hidden="true">◇</span> Change password</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><span aria-hidden="true">↪</span> Sign out</button></form>
                    </div>
                </div>
            </div>
        </header>
        <main class="admin-main">
            @if (session('status'))<div class="admin-flash">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="admin-flash error">{{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
<a class="admin-qr-fab" href="{{ route('admin.attendance.scanner') }}" aria-label="Open QR scanner">⌗</a>
<script src="/js/admin-account-menu.js" defer></script>
@stack('scripts')
</body>
</html>
