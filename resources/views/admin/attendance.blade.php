@extends('admin.layout', ['active' => 'attendance'])
@section('title', 'Attendance')
@section('content')
<header class="admin-page-head">
    <div><p class="admin-kicker">GYM VISITS</p><h1>Attendance</h1><p>Recorded check-ins and check-outs, shown in Philippine Time.</p></div>
    <a class="admin-btn admin-btn-primary" href="{{ route('admin.attendance.scanner') }}">Scan attendance</a>
</header>
<section class="admin-stats" aria-label="Attendance summary">
    <article class="admin-stat"><div class="admin-stat-head">Check-ins today</div><strong>{{ $todayCheckins }}</strong></article>
    <article class="admin-stat"><div class="admin-stat-head">Currently inside</div><strong>{{ $currentlyInside }}</strong></article>
    <article class="admin-stat"><div class="admin-stat-head">Total visits</div><strong>{{ $totalVisits }}</strong></article>
</section>
<section class="admin-card">
    <header class="admin-card-head"><h2>Visit history</h2><span class="admin-badge">{{ $visits->total() }} visits</span></header>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Member</th><th>Date</th><th>Time in</th><th>Time out</th><th>Duration</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($visits as $visit)
                @php
                    $checkIn = $visit->checked_in_at->copy()->timezone('Asia/Manila');
                    $checkOut = $visit->checked_out_at?->copy()->timezone('Asia/Manila');
                    $duration = $visit->durationInMinutes();
                @endphp
                <tr>
                    <td><strong>{{ $visit->member?->name ?? 'Deleted member' }}</strong><div class="sub">{{ $visit->member?->member_id }}</div></td>
                    <td>{{ $checkIn->format('M j, Y') }}</td>
                    <td>{{ $checkIn->format('g:i A') }}</td>
                    <td>{{ $checkOut?->format('M j, g:i A') ?? 'Currently inside' }}</td>
                    <td>{{ $duration === null ? 'Ongoing' : intdiv($duration, 60).'h '.($duration % 60).'m' }}</td>
                    <td><span class="admin-badge {{ $checkOut ? '' : 'active' }}">{{ $checkOut ? 'Completed' : 'Checked in' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="admin-empty">No attendance recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($visits->hasPages())
        <nav class="portal-pagination" aria-label="Attendance pages">
            @if ($visits->onFirstPage())<span>Previous</span>@else<a href="{{ $visits->previousPageUrl() }}">Previous</a>@endif
            <span>Page {{ $visits->currentPage() }} of {{ $visits->lastPage() }}</span>
            @if ($visits->hasMorePages())<a href="{{ $visits->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
        </nav>
    @endif
</section>
@endsection
