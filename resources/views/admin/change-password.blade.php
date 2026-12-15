@extends('admin.layout')
@section('title', 'Change password')
@section('content')
@if(auth()->user()->must_change_password)
    <p class="admin-flash">Replace your temporary password before continuing. It expires 24 hours after issue.</p>
@endif
<link rel="stylesheet" href="/css/password-visibility.css">
<header class="admin-page-head"><div><p class="admin-kicker">ACCOUNT SECURITY</p><h1>Change password</h1><p>Confirm your current password before setting a new one.</p></div></header>
<form class="admin-card admin-form-card" method="POST" action="{{ route('admin.password.update') }}" style="max-width:800px">@csrf @method('PUT')
    <div class="admin-field"><label for="current_password">Current password</label><div class="password-control"><input class="admin-input" id="current_password" type="password" name="current_password" autocomplete="current-password" required><button class="password-visibility" type="button" data-password-visibility="current_password" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg></button></div>@error('current_password')<span class="admin-error">{{ $message }}</span>@enderror</div>
    <div class="admin-grid-2" style="margin-top:24px">
        <div class="admin-field"><label for="password">New password</label><div class="password-control"><input class="admin-input" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required><button class="password-visibility" type="button" data-password-visibility="password" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg></button></div>@error('password')<span class="admin-error">{{ $message }}</span>@enderror</div>
        <div class="admin-field"><label for="password_confirmation">Confirm new password</label><div class="password-control"><input class="admin-input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required><button class="password-visibility" type="button" data-password-visibility="password_confirmation" aria-label="Show password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg></button></div></div>
    </div>
    <p style="color:var(--admin-muted)">Use at least 8 characters and choose a password different from your current password.</p>
    <div class="admin-form-actions"><a class="admin-btn" href="{{ route('admin.overview') }}">Cancel</a><button class="admin-btn admin-btn-primary" type="submit">Update password</button></div>
</form>
<script src="/js/password-visibility.js" defer></script>
@endsection
