@extends('admin.layout')
@section('title', 'Administrator profile')
@section('content')
<header class="admin-page-head"><div><p class="admin-kicker">ACCOUNT SETTINGS</p><h1>Administrator profile</h1><p>Update the contact details used for your staff account.</p></div></header>
<form class="admin-card admin-form-card" method="POST" action="{{ route('admin.profile.update') }}">@csrf @method('PUT')
    <div class="admin-grid-2">
        <div class="admin-field"><label for="profile_name">Full name</label><input class="admin-input" id="profile_name" name="name" value="{{ old('name', auth()->user()->name) }}" required>@error('name')<span class="admin-error">{{ $message }}</span>@enderror</div>
        <div class="admin-field"><label for="profile_email">Email address</label><input class="admin-input" id="profile_email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>@error('email')<span class="admin-error">{{ $message }}</span>@enderror</div>
        <div class="admin-field"><label for="profile_phone">Mobile number</label><input class="admin-input" id="profile_phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="09171234567">@error('phone')<span class="admin-error">{{ $message }}</span>@enderror</div>
        <div class="admin-field"><label>Account role</label><input class="admin-input" value="Administrator" disabled></div>
    </div>
    <div class="admin-form-actions"><a class="admin-btn" href="{{ route('admin.overview') }}">Cancel</a><button class="admin-btn admin-btn-primary" type="submit">Save profile</button></div>
</form>
@endsection
