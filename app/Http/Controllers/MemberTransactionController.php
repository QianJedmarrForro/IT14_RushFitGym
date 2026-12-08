<?php

namespace App\Http\Controllers;

use App\Http\Requests\RenewMembershipRequest;
use App\Models\MembershipTransaction;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class MemberTransactionController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        $member = $request->user();

        return view('member.transactions', [
            'member' => $member,
            'transactions' => $member->membershipTransactions()->latest('submitted_at')->paginate(10),
            'plans' => MembershipTransaction::plans(),
        ]);
    }

    public function renew(RenewMembershipRequest $request): RedirectResponse
    {
        return DB::transaction(function () use ($request): RedirectResponse {
            $member = User::query()->lockForUpdate()->findOrFail($request->user()->id);

            if ($member->membershipTransactions()->where('type', 'renewal')->where('status', 'pending')->exists()) {
                return back()->withErrors(['renewal' => 'You already have a renewal waiting for administrator payment approval.']);
            }

            $data = $request->validated();
            MembershipTransaction::pendingFor($member, 'renewal', $data['membership_plan']);
            Notification::send(
                User::query()->where('role', 'staff')->get(),
                new PortalAlert('Renewal payment submitted', $member->name.' submitted a cash renewal.', route('admin.payments.index', absolute: false)),
            );

            return back()->with('status', 'Renewal submitted. It now appears in your payment history as pending.');
        });
    }
}
