@extends(auth()->user()->role === 'coach' ? 'coach.layout' : 'member.layout', ['active' => 'profile'])
@section('title', 'My profile')
@push('styles')
<link rel="stylesheet" href="/css/account-settings.css">
<link rel="stylesheet" href="/css/password-visibility.css">
@endpush
@section('content')
@php($account = auth()->user())
@php($homeRoute = $account->role === 'coach' ? route('coach.home') : route('member.home'))
<div class="settings-wrap">@if(session('status'))<div class="settings-flash">{{ session('status') }}</div>@endif<p class="settings-kicker">ACCOUNT SETTINGS</p><h1>My profile</h1><p class="settings-lead">Update the personal details connected to your login account.</p>
<form class="settings-card" method="POST" action="{{ route('account.profile.update') }}">@csrf @method('PUT')<div class="settings-grid"><div class="settings-field"><label for="account_name">Full name</label><input class="settings-input" id="account_name" name="name" value="{{ old('name',$account->name) }}" required>@error('name')<span class="settings-error">{{ $message }}</span>@enderror</div><div class="settings-field"><label for="account_email">Email address</label><input class="settings-input" id="account_email" type="email" name="email" value="{{ old('email',$account->email) }}" required>@error('email')<span class="settings-error">{{ $message }}</span>@enderror</div><div class="settings-field"><label for="account_phone">Mobile number</label><input class="settings-input" id="account_phone" name="phone" value="{{ old('phone',$account->phone) }}" placeholder="09171234567">@error('phone')<span class="settings-error">{{ $message }}</span>@enderror</div><div class="settings-field"><label>Account role</label><input class="settings-input" value="{{ ucfirst($account->role) }}" disabled></div></div><div class="settings-actions"><a class="settings-btn" href="{{ $homeRoute }}">Cancel</a><button class="settings-btn primary" type="submit">Save profile</button></div></form></div>
@endsection
@push('scripts')
<script src="/js/password-visibility.js" defer></script>
@endpush
