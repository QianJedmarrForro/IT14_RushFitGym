@extends('member.layout', ['active' => 'contact'])
@section('title', 'Contact')
@push('styles')
<link rel="stylesheet" href="/css/pages/member-coach.css">
@endpush
@section('content')


<div class="member-page member-page-coach">

        <header class="top"><div><h1>Contact</h1><p>View your coaching contact and support information.</p></div><span class="member-chip">{{ $member->member_id }}</span></header>

        @if ($member->coach)
            <section class="card">
                <div class="coach-head"><div class="avatar">{{ str($member->coach->name)->substr(0, 1)->upper() }}</div><div><h2>{{ $member->coach->name }}</h2><p>Your assigned Rush Gym coach</p></div></div>
                <dl class="facts">
                    @if ($shareContact)
                        <div><dt>Email</dt><dd>{{ $member->coach->email }}</dd></div>
                        <div><dt>Mobile</dt><dd>{{ $member->coach->phone ?: 'Not provided' }}</dd></div>
                    @endif
                    <div><dt>Coaching setup</dt><dd>{{ $member->coaching_preference === 'personal' ? 'Personal 1-on-1 Coaching' : 'Group Class Coaching' }}</dd></div>
                    <div><dt>Member availability</dt><dd>{{ collect($member->available_days ?? [])->map(fn ($day) => ucfirst($day))->join(', ') }}</dd></div>
                </dl>
            </section>
        @elseif($member->latestCoachRequest)
            <section class="card empty-state">
                <h2>Coach request {{ $member->latestCoachRequest->status }}</h2>
                <p>{{ $member->latestCoachRequest->coach->name }} received your request on {{ $member->latestCoachRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p>
                @if ($member->latestCoachRequest->status === 'pending')
                    <span class="pending">Waiting for coach response</span>
                @elseif ($member->latestCoachRequest->status === 'declined')
                    <p>Please contact the front desk for help finding another coach.</p>
                @endif
            </section>
        @else
            <section class="card empty-state">
                <div class="empty-icon" aria-hidden="true">people</div>
                @if ($member->coaching_preference === 'self_guided')
                    <h2>No coach requested</h2><p>You selected Self-Guided during onboarding. Your profile and membership portal remain available without a coach.</p>
                @else
                    <h2>Waiting for coach assignment</h2><p>Your coaching preference was received. The gym administrator will link an available coach to your account.</p>
                @endif
                @if ($member->approval_status !== 'approved')<span class="pending">Membership pending approval</span>@endif
            </section>
        @endif



</div>
@endsection
