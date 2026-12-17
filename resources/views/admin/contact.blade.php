@extends('admin.layout', ['active' => 'contact'])
@section('title', 'Contact')
@section('content')
    <header class="admin-page-head">
        <div>
            <p class="admin-kicker">DIRECTORY</p>
            <h1>Contact</h1>
            <p>Find registration details for coaches and members.</p>
        </div>
    </header>
    <form class="admin-toolbar" method="post" action="{{ route('admin.contact') }}" role="search">
        @csrf
        <input class="admin-input" type="search" name="search" value="{{ $search }}" maxlength="255"
               aria-label="Search by name, email or mobile" placeholder="Search by name, email or mobile" autocomplete="off">
        <button class="admin-btn admin-btn-primary" type="submit">Search</button>
        <a class="admin-btn" href="{{ route('admin.contact') }}">Clear</a>
    </form>
    <section class="admin-card">
        <header class="admin-card-head">
            <h2>Coaches and members</h2>
            <span class="admin-badge">{{ $contacts->total() }} {{ Str::plural('contact', $contacts->total()) }}</span>
        </header>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Mobile</th></tr></thead>
                <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td><strong>{{ $contact->name }}</strong></td>
                        <td>{{ ucfirst($contact->role) }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone ?: 'Not provided' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">No contacts found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($contacts->hasPages())
            <form class="portal-pagination" method="post" action="{{ route('admin.contact') }}" aria-label="Contact pages">
                @csrf
                <input type="hidden" name="search" value="{{ $search }}">
                <button class="admin-btn" type="submit" name="page" value="{{ $contacts->currentPage() - 1 }}" @disabled($contacts->onFirstPage())>Previous</button>
                <span>Page {{ $contacts->currentPage() }} of {{ $contacts->lastPage() }}</span>
                <button class="admin-btn" type="submit" name="page" value="{{ $contacts->currentPage() + 1 }}" @disabled(!$contacts->hasMorePages())>Next</button>
            </form>
        @endif
    </section>
@endsection
