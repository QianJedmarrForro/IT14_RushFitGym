@extends('member.layout', ['active' => 'records'])
@section('title', 'Attendance history')
@push('styles')
<link rel="stylesheet" href="/css/pages/member-attendance.css">
@endpush
@section('content')

@php
    $hours = intdiv($totalMinutes, 60);
    $minutes = $totalMinutes % 60;
    $lastCheckIn = $lastVisit?->checked_in_at?->copy()->timezone($timezone);
@endphp

<div class="member-page member-page-attendance">

        <header class="top">
            <div><h1>Attendance history</h1><p>Track your gym visits, check-in times, and completed sessions.</p></div>
            <span class="member-chip">{{ $member->member_id }}</span>
        </header>

        <section class="stats" aria-label="Attendance summary">
            <article class="card stat"><div class="stat-label">Visits this month</div><div class="stat-value">{{ $monthVisits }}</div><div class="stat-note">Recorded QR check-ins</div></article>
            <article class="card stat"><div class="stat-label">Total tracked time</div><div class="stat-value">{{ $hours }}h {{ $minutes }}m</div><div class="stat-note">Completed visits</div></article>
            <article class="card stat"><div class="stat-label">Last visit</div><div class="stat-value">{{ $lastCheckIn?->format('M j') ?? '—' }}</div><div class="stat-note">{{ $lastCheckIn?->format('g:i A') ?? 'No visits recorded yet' }}</div></article>
        </section>

        <section class="card history">
            <div class="history-head"><h2>Your gym visits</h2><span>Times shown in Philippine Time</span></div>
            @if ($visits->isEmpty())
                <div class="empty"><div class="empty-icon" aria-hidden="true">↳</div><h2>No attendance yet</h2><p>Your first visit will appear here after the front desk scans your approved QR pass.</p></div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Time in</th><th>Time out</th><th>Duration</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($visits as $visit)
                            @php
                                $checkIn = $visit->checked_in_at->copy()->timezone($timezone);
                                $checkOut = $visit->checked_out_at?->copy()->timezone($timezone);
                                $duration = $visit->durationInMinutes();
                            @endphp
                            <tr>
                                <td><span class="date-main">{{ $checkIn->format('M j, Y') }}</span><span class="date-day">{{ $checkIn->format('l') }}</span></td>
                                <td>{{ $checkIn->format('g:i A') }}</td>
                                <td>{{ $checkOut?->format('g:i A') ?? 'Currently inside' }}</td>
                                <td>{{ $duration === null ? 'Ongoing' : intdiv($duration, 60).'h '.($duration % 60).'m' }}</td>
                                <td><span class="pill {{ $checkOut ? 'pill-complete' : 'pill-open' }}">{{ $checkOut ? 'Completed' : 'Checked in' }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($visits->hasPages())
                    <nav class="pagination" aria-label="Attendance pages">
                        @if ($visits->onFirstPage())<span>Previous</span>@else<a href="{{ $visits->previousPageUrl() }}">Previous</a>@endif
                        <span>Page {{ $visits->currentPage() }} of {{ $visits->lastPage() }}</span>
                        @if ($visits->hasMorePages())<a href="{{ $visits->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
                    </nav>
                @endif
            @endif
        </section>



</div>
@endsection
