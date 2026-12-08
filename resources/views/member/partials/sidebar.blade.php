@php
    $active = $active ?? '';
    $initial = str($member->name)->trim()->substr(0, 1)->upper();
@endphp
<aside class="sidebar portal-sidebar">
    <a class="portal-brand" href="{{ route('member.home') }}">
        <img src="/images/logo.svg" alt="Rush Fitness Gym logo">
        <span><strong>RUSH</strong><small>FITNESS GYM</small></span>
    </a>
    <div class="portal-section-label">Member portal</div>
    <nav class="portal-nav" aria-label="Member portal">
        <a class="{{ $active === 'overview' ? 'active' : '' }}" href="{{ route('member.home') }}"><i></i>Dashboard</a>
        <a class="{{ $active === 'records' ? 'active' : '' }}" href="{{ route('member.attendance') }}"><i></i>My records</a>
        <a class="{{ $active === 'transactions' ? 'active' : '' }}" href="{{ route('member.transactions') }}"><i></i>Transactions</a>
        <a class="{{ $active === 'contact' ? 'active' : '' }}" href="{{ route('member.coach') }}"><i></i>Contact</a>
    </nav>
    <div class="portal-sidebar-bottom">
        <a class="portal-profile-link {{ $active === 'profile' ? 'active' : '' }}" href="{{ route('member.profile') }}" aria-label="Open my profile">
            <span class="portal-avatar">{{ $initial }}</span>
            <span><strong>{{ $member->name }}</strong><small>Member</small></span>
            <span class="portal-chevron" aria-hidden="true">›</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="portal-signout" type="submit">Sign out</button></form>
    </div>
</aside>
