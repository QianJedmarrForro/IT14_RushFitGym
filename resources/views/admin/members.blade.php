@extends('admin.layout', ['active' => 'members'])
@section('title', 'Members')
@section('content')
<header class="admin-page-head">
    <div>
        <p class="admin-kicker">MEMBER DIRECTORY</p>
        <h1>Members</h1>
        <p>Membership records and all system login accounts.</p>
    </div>
    <span class="admin-badge">{{ $members->count() }} {{ Str::plural('member', $members->count()) }}</span>
</header>

<section>
    <div style="display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:18px">
        <div><h2 style="margin:0">Gym members</h2><p style="margin:7px 0 0;color:var(--admin-muted)">Membership, approval, and coaching details.</p></div>
    </div>
    <div class="admin-card admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Member</th><th>Member ID</th><th>Plan</th><th>Status</th><th>Coach</th><th>Contact</th><th>Login access</th></tr></thead>
            <tbody>
            @forelse($members as $member)
                <tr>
                    <td><strong>{{ $member->name }}</strong><div class="sub">{{ $member->email }}</div></td>
                    <td>{{ $member->member_id ?? 'Not assigned' }}</td>
                    <td>{{ data_get($plans, $member->membership_plan.'.label', 'Not selected') }}</td>
                    <td><span class="admin-badge {{ $member->approval_status === 'approved' ? 'active' : 'pending' }}">{{ ucfirst($member->approval_status) }}</span></td>
                    <td>{{ $member->coach?->name ?? 'No coach' }}</td>
                    <td>{{ $member->phone ?? '—' }}</td>
<td><form method="POST" action="{{ route('admin.members.credentials', $member) }}" onsubmit="return confirm('Verify this member’s identity before issuing a new temporary password. Existing sessions will end. Continue?')">@csrf<button class="admin-btn" type="submit">Issue login password</button></form></td>
                </tr>
            @empty
                <tr><td class="admin-empty" colspan="7">No member records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="admin-section">
    <div style="display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:18px">
        <div><p class="admin-kicker">ACCOUNT DIRECTORY</p><h2 style="margin:0">System users</h2><p style="margin:7px 0 0;color:var(--admin-muted)">Administrator, coach, and member login accounts.</p></div>
        <span class="admin-badge">{{ $users->count() }} shown</span>
    </div>
    <form class="admin-toolbar" method="GET">
        <input class="admin-input" name="search" value="{{ request('search') }}" placeholder="Search system users by name or email...">
        <select class="admin-select" name="role"><option value="">All roles</option>@foreach(['member'=>'Members','coach'=>'Coaches','staff'=>'Staff'] as $value=>$label)<option value="{{ $value }}" @selected(request('role')===$value)>{{ $label }}</option>@endforeach</select>
        <button class="admin-btn admin-btn-primary">Search users</button>
    </form>
    <div class="admin-card admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>User</th><th>Role</th><th>Linked record</th><th>Contact</th><th>Login access</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr><td><strong>{{ $user->name }}</strong><div class="sub">{{ $user->email }}</div></td><td><span class="admin-badge">{{ ucfirst($user->role) }}</span></td><td>{{ $user->member_id ?? ($user->specialty ?? '—') }}</td><td>{{ $user->phone ?? '—' }}</td></tr>
            @empty
                <tr><td class="admin-empty" colspan="4">No users match your search.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
