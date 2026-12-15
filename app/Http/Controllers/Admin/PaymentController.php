<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipTransaction;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $today = now('Asia/Manila')->toImmutable()->startOfDay();

        return view('admin.payments', [
            'today' => $today,
            'transactions' => MembershipTransaction::query()->with('member:id,name,email,member_id')->latest('submitted_at')->paginate(20),
            'collectedToday' => MembershipTransaction::query()->where('status', 'paid')
                ->where('processed_at', '>=', $today->utc())
                ->where('processed_at', '<', $today->addDay()->utc())
                ->sum('amount'),
            'collectedThirtyDays' => MembershipTransaction::query()->where('status', 'paid')->where('processed_at', '>=', now()->subDays(30))->sum('amount'),
            'pendingCount' => MembershipTransaction::query()->where('status', 'pending')->count(),
        ]);
    }

    public function approve(Request $request, MembershipTransaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($request, $transaction): void {
            $member = $transaction->member()->lockForUpdate()->firstOrFail();
            $payment = MembershipTransaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'This payment has already been processed.']);
            }
            if ($member->approval_status !== 'approved') {
                throw ValidationException::withMessages(['payment' => 'Approve the member application before confirming cash payment.']);
            }
            if (! $payment->duration_days) {
                throw ValidationException::withMessages(['payment' => 'This legacy payment has no plan duration. Contact staff to correct the record before approval.']);
            }
            $start = $member->membership_ends_at?->isFuture() ? $member->membership_ends_at->copy() : now();
            $member->update([
                'membership_plan' => $payment->membership_plan,
                'membership_ends_at' => $start->addDays($payment->duration_days),
            ]);
            $payment->update(['status' => 'paid', 'processed_at' => now(), 'processed_by' => $request->user()->id]);
            $member->notify(new PortalAlert('Payment approved', $payment->reference.' was approved. Your membership now ends '.$member->membership_ends_at->copy()->timezone('Asia/Manila')->format('M j, Y g:i A').'.', route('member.transactions', absolute: false)));
        });

        return back()->with('status', $transaction->reference.' was marked paid.');
    }

    public function decline(Request $request, MembershipTransaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($request, $transaction): void {
            $transaction->member()->lockForUpdate()->firstOrFail();
            $payment = MembershipTransaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages(['payment' => 'This payment has already been processed.']);
            }
            $payment->update(['status' => 'declined', 'processed_at' => now(), 'processed_by' => $request->user()->id]);
            $payment->member->notify(new PortalAlert('Payment declined', $payment->reference.' was declined. Please contact the front desk.', route('member.transactions', absolute: false)));
        });

        return back()->with('status', $transaction->reference.' was declined.');
    }
}
