@forelse($portalNotifications as $notification)
    @php
        $notificationTitle = $notification->data['title'] ?? (isset($notification->data['member_name']) ? $notification->data['member_name'].' updated availability' : 'Rush Gym update');
        $notificationMessage = $notification->data['message'] ?? (isset($notification->data['available_days']) ? collect($notification->data['available_days'])->map(fn ($day) => ucfirst($day))->join(', ') : 'You have a new update.');
    @endphp
    <form method="POST" action="{{ route('notifications.open', $notification->id) }}">@csrf
        <button class="portal-notification-item {{ $notification->read_at ? '' : 'unread' }}" type="submit">
            <strong>{{ $notificationTitle }}</strong>
            <span>{{ $notificationMessage }}</span>
            <time>{{ $notification->created_at->diffForHumans() }}</time>
        </button>
    </form>
@empty
    <div class="portal-notification-empty">You’re all caught up.</div>
@endforelse
