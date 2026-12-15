@extends('coach.layout', ['active' => 'dashboard'])
@section('title', 'Private calendar notes')
@push('styles')
    <link rel="stylesheet" href="/css/pages/coach-calendar.css">
@endpush
@section('content')
    <header class="coach-head">
        <div>
            <p class="coach-kicker">PRIVATE CALENDAR NOTES</p>
            <h1>{{ $day->format('F j, Y') }}</h1>
            <p>Choose a client to view or edit your note. Only you can see it.</p>
        </div>
    </header>
    <section class="coach-card calendar-card">
        <div class="calendar-head">
            <a class="coach-btn" href="{{ route('coach.home') }}">Back to calendar</a>
            <div class="calendar-actions">
                <a class="coach-btn" href="{{ route('coach.calendar.show', [$day->subDay()->toDateString(), $selected]) }}">Previous day</a>
                <a class="coach-btn" href="{{ route('coach.calendar.show', [$day->addDay()->toDateString(), $selected]) }}">Next day</a>
            </div>
        </div>
        <div class="note-workspace">
            <nav class="note-clients" aria-label="Clients">
                @forelse ($clients as $client)
                    <a class="coach-btn {{ $selected?->is($client) ? 'coach-btn-primary' : '' }}"
                       href="{{ route('coach.calendar.show', [$day->toDateString(), $client]) }}">
                        {{ $client->name }} {{ $client->member_id }}
                        @if ($saved->contains($client->id)) &middot; Saved @endif
                    </a>
                @empty
                    <p>No clients with approved coaching requests.</p>
                @endforelse
            </nav>
            @if ($selected)
                <form method="post" action="{{ route('coach.calendar.update', [$day->toDateString(), $selected]) }}">
                    @csrf
                    @method('PUT')
                    <label for="note"><strong>Note for {{ $selected->name }}</strong></label>
                    <textarea id="note" name="note" rows="8" maxlength="5000" required>{{ old('note', $note) }}</textarea>
                    <button class="coach-btn coach-btn-primary" type="submit">Save note</button>
                </form>
            @endif
        </div>
    </section>
@endsection
