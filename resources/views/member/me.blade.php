@extends('member.layout', ['active' => 'profile'])
@section('title', 'My profile')
@push('styles')
<link rel="stylesheet" href="/css/pages/member-me.css">
@endpush
@section('content')

@php
    $planLabels = ['basic_monthly' => 'Basic Monthly', 'quarterly_standard' => 'Quarterly Standard', 'annual_vip' => 'Annual VIP'];
    $coachingLabels = ['self_guided' => 'Self-Guided / No Coach', 'personal' => 'Personal 1-on-1 Coaching', 'group' => 'Group Class Coaching'];
@endphp

<div class="member-page member-page-me">

        <header class="top"><div><h1>My profile</h1><p>Review your personal, emergency, and training information.</p></div><span class="status status-{{ $member->approval_status }}">{{ $member->approval_status }}</span></header>

        <div class="grid">
            <section class="card">
                <h2>Personal information</h2>
                <dl class="facts">
                    <div><dt>Full name</dt><dd>{{ $member->name }}</dd></div>
                    <div><dt>Member ID</dt><dd>{{ $member->member_id }}</dd></div>
                    <div><dt>Email</dt><dd style="text-transform:none">{{ $member->email }}</dd></div>
                    <div><dt>Phone</dt><dd>{{ $member->phone }}</dd></div>
                    <div><dt>Date of birth</dt><dd>{{ $member->date_of_birth?->format('M j, Y') }}</dd></div>
                    <div><dt>Gender</dt><dd>{{ str($member->gender)->replace('_', ' ') }}</dd></div>
                    <div><dt>Emergency contact</dt><dd>{{ $member->emergency_contact_name }}</dd></div>
                    <div><dt>Emergency phone</dt><dd>{{ $member->emergency_contact_phone }}</dd></div>
                </dl>
            </section>

            <section class="card">
                <h2>Training preferences</h2>
                <dl class="facts">
                    <div><dt>Fitness goal</dt><dd>{{ str($member->fitness_goal)->replace('_', ' ') }}</dd></div>
                    <div><dt>Membership plan</dt><dd>{{ $planLabels[$member->membership_plan] ?? 'Not selected' }}</dd></div>
                    <div><dt>Coaching</dt><dd>{{ $coachingLabels[$member->coaching_preference] ?? 'Not selected' }}</dd></div>
                    <div><dt>Assigned coach</dt><dd>{{ $member->coach?->name ?? 'Not assigned' }}</dd></div>
                    <div class="wide"><dt>Available days</dt><dd>{{ collect($member->available_days ?? [])->map(fn ($day) => ucfirst($day))->join(', ') }}</dd></div>
                    <div><dt>Available from</dt><dd>{{ $member->available_from ? date('g:i A', strtotime($member->available_from)) : 'Not provided' }}</dd></div>
                    <div><dt>Available until</dt><dd>{{ $member->available_until ? date('g:i A', strtotime($member->available_until)) : 'Not provided' }}</dd></div>
                </dl>
                @if ($member->approval_status !== 'approved')<div class="note">Your profile is complete. The QR pass stays locked while the administrator reviews your membership.</div>@endif
            </section>
        </div>



</div>
@endsection
