<?php

namespace App\Http\Controllers;

use App\Actions\CreateCoachAssignmentRequest;
use App\Http\Requests\CompleteMemberOnboardingRequest;
use App\Models\MembershipTransaction;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class MemberOnboardingController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at !== null) {
            return redirect()->route('member.home');
        }

        $coaches = User::query()
            ->where('role', 'coach')
            ->where('approval_status', 'approved')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('auth.register-multistep', [
            'coaches' => $coaches,
            'formAction' => route('member.onboarding.store'),
            'isOnboarding' => true,
            'member' => $request->user(),
            'plans' => MembershipTransaction::plans(),
        ]);
    }

    public function store(CompleteMemberOnboardingRequest $request, CreateCoachAssignmentRequest $createCoachRequest): RedirectResponse
    {
        $data = $request->validated();

        return DB::transaction(function () use ($request, $data, $createCoachRequest): RedirectResponse {
            $member = User::query()->lockForUpdate()->findOrFail($request->user()->id);
            if ($member->onboarding_completed_at !== null) {
                return redirect()->route('member.home');
            }

            $alreadyApproved = $member->approval_status === 'approved';
            $member->update([
                'name' => trim($data['full_name']),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'fitness_goal' => $data['fitness_goal'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'emergency_contact_name' => $data['emergency_contact_name'],
                'emergency_contact_phone' => $data['emergency_contact_phone'],
                'available_days' => $data['available_days'],
                'available_from' => $data['available_from'],
                'available_until' => $data['available_until'],
                'membership_plan' => $data['membership_plan'],
                'payment_method' => $data['payment_method'],
                'coaching_preference' => $data['coaching_preference'],
                'coach_id' => null,
                'approval_status' => $alreadyApproved ? 'approved' : 'pending',
                'approved_at' => $alreadyApproved ? $member->approved_at : null,
                'approved_by' => $alreadyApproved ? $member->approved_by : null,
                'onboarding_completed_at' => now(),
            ]);

            if ($member->member_id === null) {
                $member->update(['member_id' => 'RFG-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT)]);
            }

            $createCoachRequest->handle($member, isset($data['preferred_coach']) ? (int) $data['preferred_coach'] : null, $data['preferred_date'] ?? null);

            MembershipTransaction::pendingFor($member, 'registration', $data['membership_plan']);
            Notification::send(
                User::query()->where('role', 'staff')->get(),
                new PortalAlert('Member application completed', $member->name.' completed onboarding.', route($alreadyApproved ? 'admin.payments.index' : 'admin.reviews.index', absolute: false)),
            );

            if ($alreadyApproved) {
                return redirect()->route('member.home')->with('status', 'Profile completed. Your membership is awaiting cash payment confirmation.');
            }

            return redirect()->route('member.home')
                ->with('onboarding_submitted', true)
                ->with('status', 'Membership application submitted for review.');
        });
    }
}
