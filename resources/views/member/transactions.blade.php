@extends('member.layout', ['active' => 'transactions'])
@section('title', 'Transactions')
@push('styles')
<link rel="stylesheet" href="/css/pages/member-transactions.css">
@endpush
@section('content')


<div class="member-page member-page-transactions">

        <header class="page-head"><div><h1>Transactions</h1><p>See your payment history and renew your membership.</p></div><span class="expiry">{{ $member->membership_ends_at ? 'Valid until '.$member->membership_ends_at->copy()->timezone('Asia/Manila')->format('M j, Y g:i A') : 'No active end date yet' }}</span></header>

        @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif

        <section class="card history">
            <div class="section-head"><div><h2>Payment history</h2><p>Registration and renewal payments appear here.</p></div></div>
            @if($transactions->isEmpty())
                <div class="empty">No payments have been submitted yet.</div>
            @else
                <div class="table-wrap"><table><thead><tr><th>Reference</th><th>Date</th><th>Plan</th><th>Method</th><th>Amount</th><th>Status</th></tr></thead><tbody>
                    @foreach($transactions as $transaction)
                        <tr><td><span class="ref">{{ $transaction->reference }}</span><span class="sub">{{ ucfirst($transaction->type) }}</span></td><td>{{ $transaction->submitted_at->copy()->timezone('Asia/Manila')->format('M j, Y') }}</td><td>{{ $plans[$transaction->membership_plan]['label'] ?? $transaction->membership_plan }}</td><td>{{ strtoupper($transaction->payment_method) }}</td><td>₱{{ number_format((float)$transaction->amount, 2) }}</td><td><span class="pill pill-{{ $transaction->status }}">{{ $transaction->status }}</span></td></tr>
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



</div>
@endsection
