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
    <p>Required columns: full name, contact details, availability, fitness goal, coaching preference, and membership plan.</p>
    <form method="POST" action="{{ route('admin.member-import.store') }}" enctype="multipart/form-data">
        @csrf
        <label class="admin-label" for="file">CSV file</label>
        <input class="admin-input" id="file" name="file" type="file" accept=".csv,text/csv" required>
        @error('file')<p class="admin-error">{{ $message }}</p>@enderror
        <button class="admin-btn admin-btn-primary" type="submit">Import members</button>
    </form>
</section>

@isset($imported)
@include('admin.partials.member-credentials')
<section class="admin-section">
    <h2>{{ $imported }} {{ Str::plural('member', $imported) }} imported</h2>
    @if (count($rejected) > 0)
        <div class="admin-card">
            <h3>Rejected rows</h3>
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
@endisset
@endsection
