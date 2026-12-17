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

        $key = $request->header('Idempotency-Key');
        validator(['scan_key' => $key], ['scan_key' => 'nullable|uuid'])->validate();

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

        $result = DB::transaction(function () use ($member, $request, $key): array {
            $member = User::where('role', 'member')->where('approval_status', 'approved')
                ->where('member_id', $member->member_id)->lockForUpdate()->findOrFail($member->id);

            if ($key) {
                $receipt = DB::table('attendance_scan_receipts')
                    ->where('user_id', $member->id)->where('scan_key', $key)->lockForUpdate()->first();
                if ($receipt) {
                    return [
                        'attendance' => Attendance::findOrFail($receipt->attendance_id),
                        'action' => $receipt->action,
                        'replayed' => true,
                    ];
                }
            }

            $openVisit = Attendance::query()
                ->where('user_id', $member->id)
                ->whereNull('checked_out_at')
                ->lockForUpdate()
                ->latest('checked_in_at')
                ->first();

            if (! $openVisit && ! $member->hasActiveMembership()) {
                throw ValidationException::withMessages(['member_id' => 'Membership is unpaid or expired. Confirm payment before check-in.']);
            }

            // A separate scanner generates a different key. Serialize on the member
            // and reject any second toggle during the five-second rescan window.
            $lastEvent = $openVisit?->checked_in_at ?? Attendance::where('user_id', $member->id)
                ->whereNotNull('checked_out_at')->latest('checked_out_at')->lockForUpdate()->first()?->checked_out_at;
            if ($lastEvent && $lastEvent->gt(now()->subSeconds(5))) {
                abort(409, 'Attendance just changed. Verify the last scan and wait five seconds before scanning again.');
            }

            if ($openVisit) {
                $openVisit->update(['checked_out_at' => now(), 'checked_out_by' => $request->user()->id]);
                $attendance = $openVisit;
                $action = 'checked_out';
            } else {
                $attendance = Attendance::create([
                    'user_id' => $member->id, 'checked_in_at' => now(),
                    'checked_in_by' => $request->user()->id, 'source' => 'qr',
                ]);
                $action = 'checked_in';
                $member->notify(new AttendanceCheckedIn($attendance));
            }

            if ($key) {
                DB::table('attendance_scan_receipts')->insert([
                    'user_id' => $member->id, 'scan_key' => $key,
                    'attendance_id' => $attendance->id, 'action' => $action,
                ]);
            }

            return compact('attendance', 'action') + ['replayed' => false];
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
            'replayed' => $result['replayed'],
            'message' => $result['replayed']
                ? 'Scan already recorded. No change. Verify the latest visit in Attendance.'
                : ($action === 'checked_in'
                ? $member->name.' checked in successfully.'
                : $member->name.' checked out successfully.'),
        ]);
    }
}
