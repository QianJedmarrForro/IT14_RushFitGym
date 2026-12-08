<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipTransaction;
use App\Notifications\PortalAlert;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments', [
            'transactions' => MembershipTransaction::query()->with('member:id,name,email,member_id')->latest('submitted_at')->paginate(20),
            'collectedToday' => MembershipTransaction::query()->where('status', 'paid')->whereDate('processed_at', today())->sum('amount'),
            'collectedThirtyDays' => MembershipTransaction::query()->where('status', 'paid')->where('processed_at', '>=', now()->subDays(30))->sum('amount'),
            'pendingCount' => MembershipTransaction::query()->where('status', 'pending')->count(),
        ]);
    }

    public function approve(Request $request, MembershipTransaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return back()->withErrors(['payment' => 'This payment has already been processed.']);
        }

        $transaction->update(['status' => 'paid', 'processed_at' => now(), 'processed_by' => $request->user()->id]);

        $member = $transaction->member;
        $start = $member->membership_ends_at !== null && $member->membership_ends_at->isFuture()
            ? Carbon::instance($member->membership_ends_at)
            : now();
        $months = MembershipTransaction::plans()[$transaction->membership_plan]['months'];
        $member->update([
            'membership_plan' => $transaction->membership_plan,
            'membership_ends_at' => $start->copy()->addMonthsNoOverflow($months),
        ]);
        $member->notify(new PortalAlert('Payment approved', $transaction->reference.' was approved. Your membership now ends '.$member->membership_ends_at->format('M j, Y').'.', route('member.transactions', absolute: false)));

        return back()->with('status', $transaction->reference.' was marked paid.');
    }

    public function decline(Request $request, MembershipTransaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return back()->withErrors(['payment' => 'This payment has already been processed.']);
        }

        $transaction->update(['status' => 'declined', 'processed_at' => now(), 'processed_by' => $request->user()->id]);
        $transaction->member->notify(new PortalAlert('Payment declined', $transaction->reference.' was declined. Please contact the front desk.', route('member.transactions', absolute: false)));

        return back()->with('status', $transaction->reference.' was declined.');
    }
}
