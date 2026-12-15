@extends('coach.layout', ['active' => 'approvals'])
@section('title', 'Approvals')
@section('content')
<header class="coach-head"><div><p class="coach-kicker">YOUR REVIEW QUEUE</p><h1>Training requests</h1><p>Accept or decline members who requested you as their coach.</p></div></header>
<div class="section-head"><div><h2>Pending requests</h2><p>Review each member’s goal and availability before deciding.</p></div><span class="pending-pill">{{ $requests->count() }} pending</span></div>
<section class="request-list">
    @forelse ($requests as $coachRequest)
        <article class="coach-card request-card">
            <div>
                <div class="meta-label">MEMBER</div>
                <div class="meta-value">{{ $coachRequest->member->name }}</div>
                <div class="sub">{{ $coachRequest->member->member_id }} · {{ ucfirst($coachRequest->member->approval_status) }} membership</div>
                <div class="sub">Requested {{ $coachRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}</div>
            </div>
            <div>
                <div class="meta-label">FITNESS GOAL</div>
                <div class="meta-value">{{ str($coachRequest->member->fitness_goal)->replace('_', ' ')->title() }}</div>
            </div>
            <div>
                <div class="meta-label">AVAILABILITY</div>
                <div class="meta-value">{{ $coachRequest->availabilitySummary() }}</div>
            </div>
            <div class="request-actions">
                <form method="POST" action="{{ route('coach.approvals.decline', $coachRequest) }}">@csrf<button class="coach-btn coach-btn-danger">Decline</button></form>
                <form method="POST" action="{{ route('coach.approvals.approve', $coachRequest) }}">@csrf<button class="coach-btn coach-btn-primary">Approve</button></form>
            </div>
        </article>
    @empty
        <div class="coach-card empty"><strong>No training requests are waiting</strong>New member selections will appear here immediately.</div>
    @endforelse
</section>
@endsection
