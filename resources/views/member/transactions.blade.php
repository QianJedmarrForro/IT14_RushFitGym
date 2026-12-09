<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transactions · Rush Gym Fitness</title>
    <link rel="stylesheet" href="/css/member-portal.css">
    <style>
        *{box-sizing:border-box}body{min-height:100vh;margin:0;color:#111827;background:#f4f4f5;font-family:Inter,ui-sans-serif,system-ui,sans-serif}button,input{font:inherit}.shell{display:grid;min-height:100vh}.main{min-width:0;padding:46px clamp(24px,5vw,68px)}h1{margin:0;font-size:clamp(2rem,4vw,3.3rem);letter-spacing:-.05em}.page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:24px;margin-bottom:28px}.page-head p,.section-head p{margin:7px 0 0;color:#6b7280}.expiry{padding:12px 15px;border:1px solid #e1e3e6;border-radius:999px;background:#fff;font-size:13px;font-weight:800}.flash,.errors{margin-bottom:20px;padding:14px 17px;border-radius:13px;font-weight:700}.flash{border:1px solid #b8e46e;color:#35520b;background:#f3ffdc}.errors{border:1px solid #f0b4ad;color:#8d2118;background:#fff1ef}.card{border:1px solid #e1e3e6;border-radius:20px;background:#fff;overflow:hidden}.history{margin-bottom:28px}.section-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:25px 28px;border-bottom:1px solid #e1e3e6}.section-head h2{margin:0;font-size:22px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse}th,td{padding:16px 22px;border-bottom:1px solid #eef0f2;text-align:left;white-space:nowrap}th{color:#6b7280;font-size:11px;letter-spacing:.08em;text-transform:uppercase}td{font-size:14px}.ref{font-weight:850}.sub{display:block;margin-top:3px;color:#6b7280;font-size:12px}.pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:11px;font-weight:850;text-transform:uppercase}.pill-paid{color:#31610b;background:#eaffbd}.pill-pending{color:#8a5800;background:#fff0c7}.pill-declined{color:#a5281e;background:#ffe2df}.empty{padding:45px 24px;color:#6b7280;text-align:center}.renew{padding:28px}.renew h2{margin:0 0 7px}.renew>p{margin:0 0 22px;color:#6b7280}.plans{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.plan{position:relative;cursor:pointer}.plan input,.method input{position:absolute;width:1px;height:1px;opacity:0}.plan span{display:flex;min-height:160px;padding:20px;border:1px solid #dfe1e5;border-radius:16px;flex-direction:column}.plan strong{font-size:17px}.plan b{margin:14px 0 5px;font-size:25px}.plan small{color:#6b7280}.plan input:checked+span,.method input:checked+span{border-color:#7acc00;background:#f4ffe2;box-shadow:0 0 0 2px rgba(151,249,22,.25)}.methods-title{margin:24px 0 12px;font-size:15px}.methods{display:flex;gap:10px}.method{position:relative;cursor:pointer}.method span{display:block;min-width:110px;padding:13px 16px;border:1px solid #dfe1e5;border-radius:12px;text-align:center;font-weight:800}.renew-actions{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:24px}.renew-note{color:#6b7280;font-size:12px}.submit{padding:14px 20px;border:0;border-radius:12px;color:#0c1800;background:#97f916;font-weight:850;cursor:pointer}.submit:disabled{cursor:not-allowed;opacity:.55}.pagination{display:flex;justify-content:space-between;padding:16px 22px}.pagination a{color:#35520b;font-weight:800;text-decoration:none}
        @media(max-width:850px){.plans{grid-template-columns:1fr}.page-head,.section-head,.renew-actions{flex-direction:column}.portal-topbar{margin:-46px calc(clamp(24px,5vw,68px)*-1) 30px}}
    </style>
    <style>
        .plan > span { min-height: 260px; padding: 0 20px 20px; overflow: hidden; }
        .plan .renew-plan-image { display: block; min-height: 112px; height: 112px; margin: 0 -20px 18px; padding: 0; border: 0; border-radius: 15px 15px 0 0; background-position: center; background-size: cover; box-shadow: inset 0 -34px 34px rgba(5, 20, 12, .18); flex: none; }
    </style>
</head>
<body>
<div class="shell">
    @include('member.partials.sidebar', ['active' => 'transactions'])
    <main class="main">
        @include('member.partials.topbar')
        <header class="page-head"><div><h1>Transactions</h1><p>See your payment history and renew your membership.</p></div><span class="expiry">{{ $member->membership_ends_at ? 'Valid until '.$member->membership_ends_at->format('M j, Y') : 'No active end date yet' }}</span></header>

        @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif

        <section class="card history">
            <div class="section-head"><div><h2>Payment history</h2><p>Registration and renewal payments appear here.</p></div></div>
            @if($transactions->isEmpty())
                <div class="empty">No payments have been submitted yet.</div>
            @else
                <div class="table-wrap"><table><thead><tr><th>Reference</th><th>Date</th><th>Plan</th><th>Method</th><th>Amount</th><th>Status</th></tr></thead><tbody>
                    @foreach($transactions as $transaction)
                        <tr><td><span class="ref">{{ $transaction->reference }}</span><span class="sub">{{ ucfirst($transaction->type) }}</span></td><td>{{ $transaction->submitted_at->format('M j, Y') }}</td><td>{{ $plans[$transaction->membership_plan]['label'] ?? $transaction->membership_plan }}</td><td>{{ strtoupper($transaction->payment_method) }}</td><td>₱{{ number_format((float)$transaction->amount, 2) }}</td><td><span class="pill pill-{{ $transaction->status }}">{{ $transaction->status }}</span></td></tr>
                    @endforeach
                </tbody></table></div>
                @if($transactions->hasPages())<nav class="pagination">@if($transactions->onFirstPage())<span></span>@else<a href="{{ $transactions->previousPageUrl() }}">← Previous</a>@endif @if($transactions->hasMorePages())<a href="{{ $transactions->nextPageUrl() }}">Next →</a>@endif</nav>@endif
            @endif
        </section>

        <section class="card renew" id="renew-membership">
            <h2>Renew membership</h2><p>Choose a plan and payment method. The renewal becomes active after administrator payment approval.</p>
            <form method="POST" action="{{ route('member.transactions.renew') }}">@csrf
                <div class="plans">
                    @foreach($plans as $key => $plan)
                        <label class="plan"><input type="radio" name="membership_plan" value="{{ $key }}" required><span><span class="renew-plan-image" style="background-image:url('{{ $plan['image'] }}')"></span><strong>{{ $plan['label'] }}</strong><b>₱{{ number_format((float)$plan['amount'], 2) }}</b><small>{{ $plan['duration_days'] }} {{ $plan['duration_days'] === 1 ? 'day' : 'days' }} of gym access</small></span></label>
                    @endforeach
                </div>
                <h3 class="methods-title">Payment method</h3>
                <div class="methods"><label class="method"><input type="radio" name="payment_method" value="cash" checked required><span>Cash at front desk</span></label></div>
                <div class="renew-actions"><span class="renew-note">One pending renewal is allowed at a time.</span><button class="submit" type="submit" {{ $member->approval_status !== 'approved' ? 'disabled' : '' }}>Submit renewal</button></div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
