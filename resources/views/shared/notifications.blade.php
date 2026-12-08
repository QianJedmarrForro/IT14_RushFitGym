@php
    $notificationUser = auth()->user();
    $portalNotifications = $notificationUser->notifications()->latest()->limit(10)->get();
    $portalUnreadCount = $notificationUser->unreadNotifications()->count();
@endphp
<link rel="stylesheet" href="/css/portal-notifications.css">
<link rel="stylesheet" href="/css/clickable-hover.css">
<link rel="stylesheet" href="/css/notification-poll.css">
<link rel="stylesheet" href="/css/signout-confirmation.css">
<div class="portal-notifications" data-notification-menu data-poll-url="{{ route('notifications.poll') }}" data-unread-count="{{ $portalUnreadCount }}">
    <button class="portal-notification-button" type="button" data-notification-toggle aria-label="Notifications, {{ $portalUnreadCount }} unread" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10 20h4"/></svg>
        <span class="portal-notification-count" data-notification-count {{ $portalUnreadCount ? '' : 'hidden' }}>{{ $portalUnreadCount > 99 ? '99+' : $portalUnreadCount }}</span>
    </button>
    <div class="portal-notification-panel" data-notification-panel hidden>
        <div class="portal-notification-head"><strong>Notifications</strong><form data-mark-all method="POST" action="{{ route('notifications.read-all') }}" {{ $portalUnreadCount ? '' : 'hidden' }}>@csrf<button type="submit">Mark all as read</button></form></div>
        <div class="portal-notification-list" data-notification-list>@include('shared.notification-items', ['portalNotifications' => $portalNotifications])</div>
    </div>
</div>
<script src="/js/portal-notifications.js" defer></script>
<script src="/js/signout-confirmation.js" defer></script>
