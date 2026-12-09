<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Notifications\AttendanceCheckedIn;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $today = now('Asia/Manila')->startOfDay()->utc();

        return view('admin.attendance', [
            'visits' => Attendance::query()->with('member')->latest('checked_in_at')->paginate(25),
            'todayCheckins' => Attendance::query()->where('checked_in_at', '>=', $today)->where('checked_in_at', '<', $today->copy()->addDay())->count(),
            'currentlyInside' => Attendance::query()->whereNull('checked_out_at')->count(),
            'totalVisits' => Attendance::query()->count(),
        ]);
    }

    public function scanner(): View
    {
        $planLabels = [
            'basic_monthly' => 'Basic Monthly',
            'quarterly_standard' => 'Quarterly Standard',
            'annual_vip' => 'Annual VIP',
        ];

        $members = User::query()
            ->where('role', 'member')
            ->where('approval_status', 'approved')
            ->whereNotNull('member_id')
            ->orderBy('name')
            ->get(['member_id', 'name', 'membership_plan'])
            ->mapWithKeys(fn (User $member): array => [
                $member->member_id => [
                    'name' => $member->name,
                    'plan' => $planLabels[$member->membership_plan] ?? 'Membership',
                ],
            ]);

        return view('admin.scan-qr', ['members' => $members]);
    }

    public function scan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'string', 'max:50'],
        ]);

        $member = User::query()
            ->where('role', 'member')
            ->where('member_id', $data['member_id'])
            ->where('approval_status', 'approved')
            ->first();

        if ($member === null) {
            return response()->json([
                'message' => 'This QR pass is invalid or the membership is not approved.',
            ], 422);
        }

        $result = DB::transaction(function () use ($member, $request): array {
            $member = User::query()->lockForUpdate()->findOrFail($member->id);
            $openVisit = Attendance::query()
                ->where('user_id', $member->id)
                ->whereNull('checked_out_at')
                ->lockForUpdate()
                ->latest('checked_in_at')
                ->first();

            if ($openVisit !== null) {
                $openVisit->update([
                    'checked_out_at' => now(),
                    'checked_out_by' => $request->user()->id,
                ]);

                return ['attendance' => $openVisit->fresh(), 'action' => 'checked_out'];
            }

            if (! $member->hasActiveMembership()) {
                throw ValidationException::withMessages(['member_id' => 'Membership is unpaid or expired. Confirm payment before check-in.']);
            }

            $attendance = Attendance::query()->create([
                'user_id' => $member->id,
                'checked_in_at' => now(),
                'checked_in_by' => $request->user()->id,
                'source' => 'qr',
            ]);
            $member->notify(new AttendanceCheckedIn($attendance));

            return ['attendance' => $attendance, 'action' => 'checked_in'];
        });

        /** @var Attendance $attendance */
        $attendance = $result['attendance'];
        $action = $result['action'];
        $eventTime = $action === 'checked_in' ? $attendance->checked_in_at : $attendance->checked_out_at;

        return response()->json([
            'action' => $action,
            'member' => $member->name,
            'member_id' => $member->member_id,
            'time' => $eventTime?->timezone('Asia/Manila')->format('g:i A'),
            'message' => $action === 'checked_in'
                ? $member->name.' checked in successfully.'
                : $member->name.' checked out successfully.',
        ]);
    }
}
