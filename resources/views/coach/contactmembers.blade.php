@extends('coach.layout', ['active' => 'contact'])
@section('title', 'Member contacts')
@section('content')
<header class="coach-head">
    <div>
        <p class="coach-kicker">MY CLIENTS</p>
        <h1>Member contacts</h1>
        <p>Contact details are shared only while you are the member’s accepted coach.</p>
    </div>
</header>
<section class="coach-card">
    <div class="portal-table-wrap">
        <table class="portal-table">
            <thead><tr><th>Member</th><th>Email</th><th>Mobile</th></tr></thead>
            <tbody>
            @forelse ($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone ?: 'Not provided' }}</td>
                </tr>
            @empty
                <tr><td colspan="3"><div class="empty">No linked members yet.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($clients->hasPages())
        <nav class="calendar-actions" aria-label="Member contacts">
            @if ($clients->previousPageUrl())
                <a class="coach-btn" href="{{ $clients->previousPageUrl() }}">Previous</a>
            @endif
            <span>Page {{ $clients->currentPage() }} of {{ $clients->lastPage() }}</span>
            @if ($clients->hasMorePages())
                <a class="coach-btn" href="{{ $clients->nextPageUrl() }}">Next</a>
            @endif
        </nav>
    @endif
</section>
@endsection
