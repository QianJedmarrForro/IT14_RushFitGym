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

<section class="admin-card admin-form-card" style="max-width:900px">
    <h2>Upload CSV</h2>
    <form method="POST" action="{{ route('admin.member-import.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="admin-field">
            <label for="file">CSV file</label>
            <input class="admin-input" id="file" name="file" type="file" accept=".csv,text/csv" required>
            @error('file')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-form-actions" style="justify-content:flex-start">
            <button class="admin-btn admin-btn-primary" type="submit">Import members</button>
        </div>
    </form>
</section>

@isset($imported)
<section class="admin-section">
    <h2>{{ $imported }} {{ Str::plural('member', $imported) }} imported</h2>
    @if (count($rejected) > 0)
        <div class="admin-card admin-form-card">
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
<div class="admin-section">
    @include('admin.partials.member-credentials')
</div>
@endisset
@endsection
