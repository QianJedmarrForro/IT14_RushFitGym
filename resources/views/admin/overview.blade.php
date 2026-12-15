@extends('admin.layout', ['active' => 'overview'])
@section('title', 'Dashboard')
@section('content')
<header class="admin-page-head"><div><p class="admin-kicker">OPERATIONS DASHBOARD</p><h1>Good day, {{ str(auth()->user()->name)->afterLast(' ') }}</h1><p>Everything requiring attention at the front desk.</p></div></header>
<section class="admin-stats">
    <article class="admin-stat"><div class="admin-stat-head">Total members</div><strong>{{ $totalMembers }}</strong></article>
    <article class="admin-stat"><div class="admin-stat-head">Active subscriptions</div><strong>{{ $activeSubscriptions }}</strong></article>
    <article class="admin-stat"><div class="admin-stat-head">Available coaches</div><strong>{{ $availableCoaches }}</strong></article>
</section>
<section class="admin-card">
    <header class="admin-card-head"><div><p class="admin-kicker">SCAN HISTORY</p><h2>Attendance</h2></div><span class="admin-badge active">Today · {{ $today->format('M j, Y') }}</span></header>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Name</th><th>Date</th><th>Time</th></tr></thead><tbody>
    @forelse($attendances as $attendance)<tr><td><strong>{{ $attendance->member->name }}</strong></td><td>{{ $attendance->checked_in_at->copy()->timezone('Asia/Manila')->format('M j, Y') }}</td><td>{{ $attendance->checked_in_at->copy()->timezone('Asia/Manila')->format('g:i A') }}</td></tr>@empty<tr><td class="admin-empty" colspan="3">No members scanned their QR today.</td></tr>@endforelse
    </tbody></table></div>
</section>
<section class="admin-card admin-section">
    <header class="admin-card-head"><div><p class="admin-kicker" style="color:#d46d00">NEXT 3 DAYS</p><h2>Expiring subscriptions</h2></div><span class="admin-badge pending">{{ $expiringMembers->count() }}</span></header>
    <div class="admin-table-wrap"><table class="admin-table"><tbody>@forelse($expiringMembers as $member)<tr><td><strong>{{ $member->name }}</strong><div class="sub">{{ $member->member_id }}</div></td><td>{{ $member->membership_ends_at->copy()->timezone('Asia/Manila')->format('M j, Y') }}</td></tr>@empty<tr><td class="admin-empty">No subscriptions expire in the next three days.</td></tr>@endforelse</tbody></table></div>
</section>
@endsection
