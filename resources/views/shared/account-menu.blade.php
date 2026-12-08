@php
    $accountUser = auth()->user();
    $accountInitial = str($accountUser->name)->trim()->substr(0, 1)->upper();
@endphp
<link rel="stylesheet" href="/css/account-menu.css">
<link rel="stylesheet" href="/css/clickable-hover.css">
<div class="account-menu" data-account-menu>
    <button class="account-menu-toggle {{ $avatarClass ?? '' }}" type="button" data-account-toggle aria-label="Open account menu" aria-expanded="false">{{ $accountInitial }}</button>
    <div class="account-menu-dropdown" data-account-dropdown hidden>
        <div class="account-menu-summary"><strong>{{ $accountUser->name }}</strong><span>{{ ucfirst($accountUser->role) }}</span></div>
        <a href="{{ route('account.profile') }}">Profile</a>
        <a href="{{ route('account.password.edit') }}">Change password</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
    </div>
</div>
<script src="/js/account-menu.js" defer></script>
