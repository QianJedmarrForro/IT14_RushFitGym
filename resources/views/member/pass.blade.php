@extends('member.layout', ['active' => 'overview'])
@section('title', 'Member portal')
@push('styles')
<link rel="stylesheet" href="/css/pages/member-pass.css">
@endpush
@section('content')

@php
    $plans=\App\Models\MembershipPlan::query()->pluck('name','slug')->all();
    $isApproved=$member->approval_status==='approved';
    $isActive = $hasPass;
    $accessStatus=$isActive ? 'Active' : ($isApproved ? ($member->membership_ends_at?->lte(now()) ? 'Expired' : 'Awaiting payment') : ucfirst($member->approval_status));
    $hasCoach=$member->coaching_preference!=='self_guided';
    $coachRequest=$member->latestCoachRequest;
@endphp

<div class="member-page member-page-pass">

        @if(session('status'))<div class="notice">{{ session('status') }}</div>@elseif($member->approval_status === 'pending')<div class="notice">Membership application submitted for review.</div>@endif
        <header class="hero"><p class="kicker">Member portal</p><h1>Welcome, {{ $member->name }}</h1><p>Manage your membership, payments, and conversations.</p></header>

        <section class="summary" aria-label="Membership summary">
            <article class="card summary-card"><span>Member ID</span><strong>{{ $member->member_id }}</strong></article>
            <article class="card summary-card"><span>Plan</span><strong>{{ $plans[$member->membership_plan] ?? 'Not selected' }}</strong></article>
            <article class="card summary-card"><span>Status</span><strong class="status-{{ $isActive ? 'active' : 'pending' }}">{{ $accessStatus }}</strong></article>
        </section>

        @if($isActive)
            <section class="card qr-panel" id="memberPass" data-member-id="{{ $member->member_id }}">
                <div class="qr-frame"><div id="qrCode" aria-label="Membership QR code"></div><div class="qr-person">{{ $member->name }}<small>{{ $member->member_id }}</small></div></div>
                <div class="qr-copy"><p class="kicker">Active gym access</p><h2>Your membership QR</h2><div class="member-name">{{ $member->name }}</div><p class="validity">{{ $plans[$member->membership_plan] ?? 'Membership' }} · {{ $member->membership_ends_at ? 'Valid through '.$member->membership_ends_at->timezone('Asia/Manila')->format('M j, Y g:i A') : 'Active membership' }}</p><p class="instruction">Present this QR at the gym entrance. Click the button below to save a personalized copy.</p><button class="lime-button" id="downloadQr" type="button">Download membership QR</button></div>
            </section>
        @endif

        <section class="lower-grid">
            <article class="card info-card"><h2>Coach</h2>
                @if(!$hasCoach)<span class="coach-name">No coach requested</span><p>Independent gym access.</p>
                @elseif($member->coach)<span class="coach-name">{{ $member->coach->name }}</span><p>Coach request approved {{ $coachRequest?->responded_at?->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p>
                @elseif($coachRequest)<span class="coach-name">{{ $coachRequest->coach->name }}</span><p class="request-note"><strong>Training request {{ $coachRequest->status }}</strong>Submitted {{ $coachRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p>
                @else<span class="coach-name">Not assigned</span><p>Waiting for coach assignment.</p>@endif
            </article>
            @if ($member->coach?->coach_schedule)
                @include('member.partials.coach-schedule', ['schedule' => $member->coach->coach_schedule])
            @else
                <article class="card info-card"><h2>Upcoming sessions</h2><p>No sessions scheduled.</p></article>
            @endif

            @if($isApproved && $member->coach)
                <article class="card info-card availability"><h2>Edit schedule availability</h2><form method="POST" action="{{ route('member.availability.update') }}">@csrf
                    <div class="days">@foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day)<label class="day"><input type="checkbox" name="available_days[]" value="{{ $day }}" {{ in_array($day,old('available_days',$member->available_days??[]),true)?'checked':'' }}><span>{{ ucfirst(substr($day,0,3)) }}</span></label>@endforeach</div>
                    <div class="time-row"><div class="field"><label for="available_from">Available from</label><input class="control" id="available_from" name="available_from" type="time" min="07:00" max="20:59" value="{{ old('available_from',substr((string)$member->available_from,0,5)) }}" required></div><div class="field"><label for="available_until">Available until</label><input class="control" id="available_until" name="available_until" type="time" min="07:01" max="21:00" value="{{ old('available_until',substr((string)$member->available_until,0,5)) }}" required></div><button class="save" type="submit">Save &amp; notify coach</button></div>
                </form></article>
            @endif
        </section>



@if(session('onboarding_submitted') && $member->approval_status === 'pending')<dialog class="dialog" id="approvalDialog"><div class="dialog-body"><h2>Waiting for admin approval</h2><p>Your membership application was submitted. You can use the portal now, but the QR pass appears after staff approve your application and confirm your cash payment.</p><button class="lime-button" id="closeDialog" type="button">Continue to member portal</button></div></dialog><script>var approvalDialog=document.getElementById('approvalDialog');if(approvalDialog.showModal){approvalDialog.showModal()}else{approvalDialog.setAttribute('open','')}document.getElementById('closeDialog').onclick=function(){approvalDialog.close()}</script>@endif

@if($member->approval_status === 'declined')
<section class="card info-card"><h2>Application declined</h2><p>Contact the front desk to review your application.</p></section>
@elseif(!$isApproved)
<section class="card info-card"><h2>Waiting for administrator approval</h2><p>Your membership application is being reviewed. Your QR pass will appear after application approval and cash-payment confirmation.</p></section>
@elseif(!$isActive)
<section class="card info-card">
    @if($accessStatus === 'Expired')
        <h2>Awaiting payment</h2>
        <p>Your pass has expired. <a href="{{ route('member.transactions') }}">Renew your membership</a> to restore access.</p>
    @else
        <h2>Cash confirmation</h2>
        <p>Your QR pass will appear when the front desk confirms payment and issues your member ID.</p>
    @endif
</section>
@else
@vite('resources/js/member-qr.js')
@endif

</div>
@endsection
