<header class="portal-topbar">
    <a href="{{ route('member.home') }}"><img src="/images/logo.svg" alt=""><span><strong>RUSH</strong><small>Member portal</small></span></a>
    <div class="portal-top-actions">
        @include('shared.notifications')
        @include('shared.account-menu', ['avatarClass' => 'portal-top-avatar'])
    </div>
</header>
