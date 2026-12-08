<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipTransaction;
use App\Models\CoachScheduleUpdateRequest;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $members = User::query()
            ->where('role', 'member')
            ->with('coach:id,name')
            ->orderBy('name')
            ->get();

        $users = User::query()
            ->when($request->filled('search'), fn ($query) => $query->where(fn ($nested) => $nested->where('name', 'like', '%'.$request->string('search').'%')->orWhere('email', 'like', '%'.$request->string('search').'%')))
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')))
            ->orderBy('name')
            ->get();

        return view('admin.members', [
            'members' => $members,
            'plans' => MembershipTransaction::plans(),
            'users' => $users,
        ]);
    }

    public function reviews(): View
    {
        return view('admin.approval-reviews', [
            'members' => User::query()->where('role', 'member')->where('approval_status', 'pending')->whereNotNull('onboarding_completed_at')->with(['latestCoachRequest.coach:id,name', 'membershipTransactions' => fn ($query) => $query->where('type', 'registration')->latest('submitted_at')])->latest('onboarding_completed_at')->get(),
            'scheduleUpdates' => CoachScheduleUpdateRequest::query()->where('status', 'pending')->with('coach:id,name')->latest('requested_at')->get(),
        ]);
    }

    public function approve(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);

        if ($member->onboarding_completed_at === null) {
            return back()->withErrors(['member' => 'This member must complete the four-step onboarding form before approval.']);
        }

        $member->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
        ]);

        $registration = $member->membershipTransactions()
            ->where('type', 'registration')
            ->where('status', 'pending')
            ->latest('submitted_at')
            ->first();

        if ($registration instanceof MembershipTransaction) {
            $registration->update([
                'status' => 'paid',
                'processed_at' => now(),
                'processed_by' => $request->user()->id,
            ]);
            $months = MembershipTransaction::plans()[$registration->membership_plan]['months'];
            $member->update(['membership_ends_at' => now()->addMonthsNoOverflow($months)]);
        }

        $member->notify(new PortalAlert('Membership approved', 'Your membership is active and your QR pass is ready.', route('member.home', absolute: false)));

        if ($member->coach !== null) {
            $member->coach->notify(new PortalAlert('Approved client is active', $member->name.' is now an active member and appears in your Clients list.', route('coach.clients', absolute: false)));
        }

        return back()->with('status', $member->name.' has been approved.');
    }

    public function decline(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->role === 'member', 404);

        $member->update(['approval_status' => 'declined', 'approved_at' => null, 'approved_by' => $request->user()->id]);
        $member->membershipTransactions()->where('type', 'registration')->where('status', 'pending')->update(['status' => 'declined', 'processed_at' => now(), 'processed_by' => $request->user()->id]);
        $member->notify(new PortalAlert('Membership application declined', 'Please contact the gym front desk for help with your application.', route('member.home', absolute: false)));

        return back()->with('status', $member->name.' application was declined.');
    }
}
