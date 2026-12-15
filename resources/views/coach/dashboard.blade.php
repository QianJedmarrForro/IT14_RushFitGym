@extends('coach.layout',['active'=>'dashboard']) @section('title','Dashboard')
@push('styles')
    <link rel="stylesheet" href="/css/pages/coach-calendar.css">
@endpush
@section('content')
@php($start=now('Asia/Manila')->startOfMonth()) @php($gridStart=$start->copy()->startOfWeek(Carbon\Carbon::SUNDAY))
<header class="coach-head"><div><p class="coach-kicker">COACH WORKSPACE</p><h1>Welcome, {{ $coach->name }}</h1><p>Your clients, availability, and next sessions in one place.</p></div></header>
<section class="coach-grid-3"><article class="coach-card coach-stat"><span>Assigned clients</span><strong>{{ $clients->count() }}</strong></article><article class="coach-card coach-stat"><span>Roster status</span><strong>{{ $coach->available_for_assignments?'Available':'Unavailable' }}</strong></article><article class="coach-card coach-stat"><span>Specialty</span><strong>{{ $coach->specialty?:'Gym Coach' }}</strong></article></section>
<section class="coach-card calendar-card">
    <div class="calendar-head">
        <div>
            <p class="coach-kicker">SCHEDULE CALENDAR</p>
            <h2>{{ $start->format('F Y') }}</h2>
            <p>Select a day for private client notes or Availability to update your working hours.</p>
        </div>
        <div class="calendar-actions">
            <a class="coach-btn" href="{{ route('coach.availability') }}">Availability</a>
            <a class="coach-btn coach-btn-primary" href="{{ route('coach.approvals') }}">{{ $pendingCount }} approvals</a>
        </div>
    </div>
    <div class="calendar">
        @foreach (['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'] as $label)
            <div class="calendar-label">{{ $label }}</div>
        @endforeach
        @for ($i = 0; $i < 42; $i++)
            @php($date = $gridStart->copy()->addDays($i))
            <a class="calendar-day {{ !$date->isSameMonth($start) ? 'outside' : '' }} {{ $date->isToday() ? 'today' : '' }}"
               href="{{ route('coach.calendar.show', $date->toDateString()) }}"
               aria-label="Private notes for {{ $date->format('F j, Y') }}">
                <strong>{{ $date->day }}</strong>
                <span>Notes</span>
            </a>
        @endfor
    </div>
</section>
@endsection
