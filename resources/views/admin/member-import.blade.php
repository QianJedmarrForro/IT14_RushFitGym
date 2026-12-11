@extends('admin.layout', ['active' => 'member-import'])
@section('title', 'Import members')
@section('content')
<header class="admin-page-head">
    <div>
        <p class="admin-kicker">DATA IMPORT</p>
        <h1>Import members</h1>
        <p>Load member records from the clean sample or a client CSV file.</p>
    </div>
</header>

<section class="admin-card" style="max-width:900px">
    <h2>Upload CSV</h2>
    <p>Upload a comma-separated CSV with one of these header rows. Keep the columns in the order shown.</p>
    <details open>
        <summary>Six-column member roster</summary>
        <code>Name,Email,Member_id,Fitness_goal,Membership_plan,Status</code>
        <p>Members complete their profile at first login. Approved status still requires a separate cash payment for gym access.</p>
    </details>
    <details>
        <summary>Full registration template</summary>
        <code style="overflow-wrap:anywhere">full_name,email,phone,date_of_birth,gender,fitness_goal,membership_plan,payment_method,coaching_preference,available_days,available_from,available_until,emergency_contact_name,emergency_contact_phone</code>
    </details>
    <form method="POST" action="{{ route('admin.member-import.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="admin-label" for="file">CSV file</label>
        <input class="admin-input" id="file" name="file" type="file" accept=".csv,text/csv" required>
        @error('file')<p class="admin-error">{{ $message }}</p>@enderror
        <button class="admin-btn admin-btn-primary" type="submit">Import members</button>
    </form>
</section>

@isset($imported)
<section class="admin-section">
    <h2>{{ $imported }} {{ Str::plural('member', $imported) }} imported</h2>
    @if (count($rejected) > 0)
        <div class="admin-card">
            <h3>{{ count($rejected) }} {{ Str::plural('row', count($rejected)) }} rejected</h3>
            <ul>
                @foreach ($rejected as $rejection)
                    <li>Row {{ $rejection['row'] }}: {{ $rejection['reason'] }}</li>
                @endforeach
            </ul>
        </div>
    @else
        <p>All rows were imported successfully.</p>
    @endif
</section>
@include('admin.partials.member-credentials')
@endisset
@endsection
