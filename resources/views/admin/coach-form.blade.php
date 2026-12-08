@extends('admin.layout', ['active' => 'coaches'])
@section('title', 'Add coach')
@section('content')
<header class="admin-page-head"><div><p class="admin-kicker">COACH ROSTER</p><h1>Add coach</h1><p>Record a specialty and choose working hours from the weekly calendar.</p></div></header>
<form class="admin-card admin-form-card" method="POST" action="{{ route('admin.coaches.store') }}">@csrf
    <div class="admin-grid-2">
        <div class="admin-field"><label for="name">Full name</label><input class="admin-input" id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="admin-error">{{ $message }}</span>@enderror</div>
        <div class="admin-field"><label for="phone">Mobile number</label><input class="admin-input" id="phone" name="phone" value="{{ old('phone') }}" placeholder="09171234567" required></div>
        <div class="admin-field"><label for="email">Email</label><input class="admin-input" id="email" type="email" name="email" value="{{ old('email') }}" required><small>Used by the coach to sign in.</small></div>
        <div class="admin-field"><label for="specialty">Specialty</label><select class="admin-select" id="specialty" name="specialty" required><option value="">Select specialty</option>@foreach(['Gym Coach','Strength & Conditioning','Personal Training','Boxing Coach','Martial Arts Coach','Cardio Coach'] as $specialty)<option @selected(old('specialty')===$specialty)>{{ $specialty }}</option>@endforeach</select></div>
        <div class="admin-field"><label for="password">Password</label><input class="admin-input" id="password" type="password" name="password" minlength="8" required></div>
        <div class="admin-field"><label for="password_confirmation">Confirm password</label><input class="admin-input" id="password_confirmation" type="password" name="password_confirmation" required></div>
    </div>
    <h2 style="margin-top:38px">Weekly schedule calendar</h2><p style="color:var(--admin-muted)">Select each working day, then choose the start and end time.</p>
    <div class="schedule-grid">@foreach(['sunday','monday','tuesday','wednesday','thursday','friday','saturday'] as $day)<article class="schedule-day"><div class="schedule-row"><label><input type="checkbox" name="schedule[{{ $day }}][enabled]" value="1" @checked(old("schedule.$day.enabled", in_array($day,['monday','tuesday','wednesday','thursday','friday'])))> {{ ucfirst($day) }}</label><input class="admin-input" type="time" name="schedule[{{ $day }}][from]" value="{{ old("schedule.$day.from",'08:00') }}" min="07:00" max="21:00"><input class="admin-input" type="time" name="schedule[{{ $day }}][until]" value="{{ old("schedule.$day.until",'17:00') }}" min="07:00" max="21:00"></div></article>@endforeach</div>
    <label class="schedule-day" style="display:block;margin-top:22px"><input type="checkbox" name="available_for_assignments" value="1" @checked(old('available_for_assignments',true))> <strong>Available for new assignments</strong></label>
    <div class="admin-form-actions"><a class="admin-btn" href="{{ route('admin.coaches.index') }}">Cancel</a><button class="admin-btn admin-btn-primary">Save coach</button></div>
</form>
@endsection
