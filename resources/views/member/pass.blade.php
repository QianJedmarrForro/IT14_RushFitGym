<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Portal · Rush Gym Fitness</title>
    <link rel="stylesheet" href="/css/member-portal.css">
    <style>
        *{box-sizing:border-box}body{min-height:100vh;margin:0;color:#08101e;background:#f4f4f5;font-family:Inter,ui-sans-serif,system-ui,sans-serif}button,input{font:inherit}.shell{display:grid;min-height:100vh}.main{min-width:0;padding:46px clamp(24px,5vw,68px)}.kicker{margin:0 0 10px;color:#3f7100;font-size:12px;font-weight:900;letter-spacing:.2em;text-transform:uppercase}.hero{margin-bottom:34px}.hero h1{margin:0;font-size:clamp(2.2rem,4vw,3.35rem);letter-spacing:-.055em}.hero p{margin:8px 0 0;color:#6b6470;font-size:18px}.notice{margin-bottom:32px;padding:17px 20px;border:1px solid #b8e46e;border-radius:15px;color:#35520b;background:#f5ffe4;font-weight:750}.summary{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:30px}.card{border:1px solid #dfe1e4;border-radius:20px;background:#fff;box-shadow:0 4px 12px rgba(15,23,42,.05)}.summary-card{padding:27px 25px}.summary-card span{display:block;margin-bottom:13px;color:#6b6470}.summary-card strong{font-size:23px}.status-active{color:#31610b}.status-pending{color:#855400}.qr-panel{display:grid;grid-template-columns:350px 1fr;gap:34px;align-items:center;margin-bottom:30px;padding:34px 40px}.qr-frame{display:grid;min-height:360px;padding:30px 24px 20px;border:1px solid #dfe1e4;border-radius:16px;place-items:center;text-align:center;box-shadow:0 3px 9px rgba(15,23,42,.07)}#qrCode{display:grid;width:250px;height:250px;place-items:center}#qrCode canvas,#qrCode img{width:250px!important;height:250px!important}.qr-person{font-size:12px}.qr-person small{display:block;margin-top:6px;color:#7b7f87}.qr-copy h2{margin:9px 0 15px;font-size:29px}.qr-copy .member-name{font-size:17px;font-weight:800}.qr-copy .validity{margin:8px 0 24px;color:#6b6470}.qr-copy .instruction{margin:0 0 28px;color:#3e3a42;line-height:1.6}.lime-button{display:inline-flex;padding:15px 22px;border:0;border-radius:13px;color:#112000;background:#97f916;font-weight:850;cursor:pointer}.lower-grid{display:grid;grid-template-columns:1fr 1fr;gap:26px}.info-card{min-height:145px;padding:28px 30px}.info-card h2{margin:0 0 24px;font-size:21px}.info-card p{margin:0;color:#6b6470}.coach-name{display:block;margin-bottom:18px;font-size:18px;font-weight:800}.request-note{margin-top:22px!important;padding:18px;border:1px solid #f0c85b;border-radius:14px;color:#9a4a00!important;background:#fff9e7}.request-note strong{display:block;margin-bottom:7px}.availability{grid-column:1/-1}.days{display:grid;grid-template-columns:repeat(7,1fr);gap:8px}.day{position:relative}.day input{position:absolute;width:1px;height:1px;opacity:0}.day span{display:grid;min-height:42px;border:1px solid #dfe1e4;border-radius:10px;place-items:center;font-size:12px;font-weight:800}.day input:checked+span{border-color:#7acc00;background:#f2ffdc}.time-row{display:grid;grid-template-columns:1fr 1fr auto;gap:14px;align-items:end;margin-top:17px}.field label{display:block;margin-bottom:7px;font-size:12px;font-weight:800}.control{width:100%;min-height:45px;padding:0 12px;border:1px solid #cfd3d7;border-radius:10px}.save{min-height:45px;padding:0 17px;border:0;border-radius:10px;background:#97f916;font-weight:850;cursor:pointer}.dialog{width:min(470px,calc(100% - 30px));padding:0;border:0;border-radius:20px}.dialog::backdrop{background:rgba(0,0,0,.6)}.dialog-body{padding:30px;text-align:center}.dialog-body h2{margin:0 0 10px}.dialog-body p{color:#6b6470;line-height:1.6}
        @media(max-width:1050px){.qr-panel{grid-template-columns:1fr}.qr-frame{width:min(100%,350px)}.lower-grid{grid-template-columns:1fr}.availability{grid-column:auto}}
        @media(max-width:750px){.summary{grid-template-columns:1fr}.main{padding:28px 16px}.qr-panel{padding:22px}.days{grid-template-columns:repeat(4,1fr)}.time-row{grid-template-columns:1fr}.hero h1{font-size:2.25rem}}
    </style>
</head>
<body>
@php
    $plans=['basic_monthly'=>'Basic Monthly','quarterly_standard'=>'Quarterly Standard','annual_vip'=>'Annual VIP'];
    $isApproved=$member->approval_status==='approved';
    $hasCoach=$member->coaching_preference!=='self_guided';
    $coachRequest=$member->latestCoachRequest;
@endphp
<div class="shell">
    @include('member.partials.sidebar', ['active' => 'overview'])
    <main class="main">
        @include('member.partials.topbar')
        @if(session('status'))<div class="notice">{{ session('status') }}</div>@elseif(!$isApproved)<div class="notice">Membership application submitted for review.</div>@endif
        <header class="hero"><p class="kicker">Member portal</p><h1>Welcome, {{ $member->name }}</h1><p>Manage your membership, payments, and conversations.</p></header>

        <section class="summary" aria-label="Membership summary">
            <article class="card summary-card"><span>Member ID</span><strong>{{ $member->member_id }}</strong></article>
            <article class="card summary-card"><span>Plan</span><strong>{{ $plans[$member->membership_plan] ?? 'Not selected' }}</strong></article>
            <article class="card summary-card"><span>Status</span><strong class="status-{{ $isApproved ? 'active' : 'pending' }}">{{ $isApproved ? 'Active' : 'Pending' }}</strong></article>
        </section>

        @if($isApproved)
            <section class="card qr-panel" id="memberPass" data-member-id="{{ $member->member_id }}">
                <div class="qr-frame"><div id="qrCode" aria-label="Membership QR code"></div><div class="qr-person">{{ $member->name }}<small>{{ $member->member_id }}</small></div></div>
                <div class="qr-copy"><p class="kicker">Active gym access</p><h2>Your membership QR</h2><div class="member-name">{{ $member->name }}</div><p class="validity">{{ $plans[$member->membership_plan] ?? 'Membership' }} · {{ $member->membership_ends_at ? 'Valid through '.$member->membership_ends_at->format('M j, Y') : 'Active membership' }}</p><p class="instruction">Present this QR at the gym entrance. Click the button below to save a personalized copy.</p><button class="lime-button" id="downloadQr" type="button">Download membership QR</button></div>
            </section>
        @endif

        <section class="lower-grid">
            <article class="card info-card"><h2>Coach</h2>
                @if(!$hasCoach)<span class="coach-name">No coach requested</span><p>Independent gym access.</p>
                @elseif($member->coach)<span class="coach-name">{{ $member->coach->name }}</span><p>Coach request approved {{ $coachRequest?->responded_at?->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p>
                @elseif($coachRequest)<span class="coach-name">{{ $coachRequest->coach->name }}</span><p class="request-note"><strong>Training request {{ $coachRequest->status }}</strong>Submitted {{ $coachRequest->requested_at->timezone('Asia/Manila')->format('M j, Y \a\t g:i A') }}.</p>
                @else<span class="coach-name">Not assigned</span><p>Waiting for coach assignment.</p>@endif
            </article>
            <article class="card info-card"><h2>Upcoming sessions</h2><p>No sessions scheduled.</p></article>

            @if($isApproved && $member->coach)
                <article class="card info-card availability"><h2>Edit schedule availability</h2><form method="POST" action="{{ route('member.availability.update') }}">@csrf
                    <div class="days">@foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day)<label class="day"><input type="checkbox" name="available_days[]" value="{{ $day }}" {{ in_array($day,old('available_days',$member->available_days??[]),true)?'checked':'' }}><span>{{ ucfirst(substr($day,0,3)) }}</span></label>@endforeach</div>
                    <div class="time-row"><div class="field"><label for="available_from">Available from</label><input class="control" id="available_from" name="available_from" type="time" min="07:00" max="20:59" value="{{ old('available_from',substr((string)$member->available_from,0,5)) }}" required></div><div class="field"><label for="available_until">Available until</label><input class="control" id="available_until" name="available_until" type="time" min="07:01" max="21:00" value="{{ old('available_until',substr((string)$member->available_until,0,5)) }}" required></div><button class="save" type="submit">Save &amp; notify coach</button></div>
                </form></article>
            @endif
        </section>
    </main>
</div>

@if(session('onboarding_submitted'))<dialog class="dialog" id="approvalDialog"><div class="dialog-body"><h2>Waiting for admin approval</h2><p>Your membership application was submitted. You can use the portal now, but the QR pass appears only after an administrator approves your account.</p><button class="lime-button" id="closeDialog" type="button">Continue to member portal</button></div></dialog><script>var d=document.getElementById('approvalDialog');if(d.showModal){d.showModal()}else{d.setAttribute('open','')}document.getElementById('closeDialog').onclick=function(){d.close()}</script>@endif

@if($isApproved)
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>(function(){var box=document.getElementById('qrCode');if(typeof QRCode!=='undefined'){new QRCode(box,{text:document.getElementById('memberPass').dataset.memberId,width:250,height:250,colorDark:'#000000',colorLight:'#ffffff'})}document.getElementById('downloadQr').addEventListener('click',function(){var canvas=box.querySelector('canvas'),img=box.querySelector('img'),url=canvas?canvas.toDataURL('image/png'):(img?img.src:null);if(!url)return;var a=document.createElement('a');a.href=url;a.download='rush-membership-{{ $member->member_id }}.png';a.click()})})();</script>
@endif
</body></html>
