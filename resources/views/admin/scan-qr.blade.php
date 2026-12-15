@extends('admin.layout', ['active' => 'scanner'])
@section('title', 'Scan attendance')
@section('content')
<header class="admin-page-head"><div><p class="admin-kicker">GYM ACCESS</p><h1>Scan attendance</h1><p>Scan once to check in, then scan again when the member leaves. Repeat scans within five seconds are blocked. New visits require approved, paid, unexpired membership.</p></div></header>
<section id="attendanceScanner" class="admin-card admin-scanner-card" data-url="{{ route('admin.attendance.scan') }}" data-csrf="{{ csrf_token() }}">
    <h2>Scan a membership QR</h2>
    <video id="scanVideo" playsinline muted style="display:block;width:100%;max-width:520px;aspect-ratio:4/3;background:#111;border-radius:12px"></video>
    <div class="admin-actions" style="margin:16px 0"><button id="startCamera" type="button" class="admin-btn admin-btn-primary">Start camera</button><button id="stopCamera" type="button" class="admin-btn">Stop camera</button></div>
    <p>The camera works on localhost or HTTPS. No camera? Upload the member's QR image or enter their member ID.</p>
    <label class="admin-label" for="qrImage">QR image</label><input id="qrImage" type="file" accept="image/*" class="admin-input">
    <form id="manualScan" style="margin-top:22px">
        <label class="admin-label" for="memberId">Member ID (or USB scanner input)</label>
        <input id="memberId" class="admin-input" maxlength="50" placeholder="RFG-000123" required autocomplete="off">
        <button class="admin-btn admin-btn-primary" type="submit">Record attendance</button>
    </form>
    <p id="scanResult" role="status" aria-live="polite" style="margin-top:24px;font-weight:700">Ready to scan.</p>
</section>
@vite('resources/js/attendance-scanner.js')
@endsection
