<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberPortalController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        $member = $request->user()->load(['coach', 'latestCoachRequest.coach']);

        $hasPass = $member->hasActiveMembership()
            && filled($member->member_id)
            && $member->membershipTransactions()->where('status', 'paid')->exists();

        return view('member.pass', ['member' => $member, 'hasPass' => $hasPass]);
    }

    public function coach(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        $member = $request->user()->load(['coach', 'latestCoachRequest.coach']);
        $shareContact = $member->coach?->role === 'coach'
            && $member->coach->linkedMembers()->whereKey($member->id)->exists();

        return view('member.coach', compact('member', 'shareContact'));
    }

    public function profile(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        return view('member.me', ['member' => $request->user()->load('coach')]);
    }

    public function attendance(Request $request): View|RedirectResponse
    {
        if ($request->user()->onboarding_completed_at === null) {
            return redirect()->route('member.onboarding.show');
        }

        $member = $request->user();
        $timezone = 'Asia/Manila';
        $monthStart = now($timezone)->startOfMonth()->utc();
        $monthEnd = now($timezone)->endOfMonth()->utc();

        $visits = $member->attendanceRecords()
            ->latest('checked_in_at')
            ->paginate(15);
        $monthVisits = $member->attendanceRecords()
            ->whereBetween('checked_in_at', [$monthStart, $monthEnd])
            ->count();
        $totalMinutes = $member->attendanceRecords()
            ->whereNotNull('checked_out_at')
            ->get(['checked_in_at', 'checked_out_at'])
            ->sum(fn ($visit): int => $visit->durationInMinutes() ?? 0);
        $lastVisit = $member->attendanceRecords()->latest('checked_in_at')->first();

        return view('member.attendance', [
            'member' => $member,
            'visits' => $visits,
            'monthVisits' => $monthVisits,
            'totalMinutes' => $totalMinutes,
            'lastVisit' => $lastVisit,
            'timezone' => $timezone,
        ]);
    }
}
