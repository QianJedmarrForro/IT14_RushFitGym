<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachScheduleUpdateRequest;
use App\Notifications\PortalAlert;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class CoachScheduleUpdateController extends Controller
{
    public function approve(Request $request, CoachScheduleUpdateRequest $scheduleUpdate): RedirectResponse
    {
        $message = DB::transaction(function () use ($request, $scheduleUpdate): string {
            $locked = CoachScheduleUpdateRequest::query()->lockForUpdate()->findOrFail($scheduleUpdate->id);
            if ($locked->status !== 'pending') {
                return "Coach availability request already {$locked->status}.";
            }

            $approvedAt = now();
            $locked->coach->update(['coach_schedule' => $locked->proposed_schedule, 'available_for_assignments' => $locked->available_for_assignments]);
            $locked->update(['status' => 'approved', 'approved_at' => $approvedAt, 'approved_by' => $request->user()->id]);
            $approved = $approvedAt->timezone('Asia/Manila')->format('M j, Y \a\t g:i A');
            $locked->coach->notify(new PortalAlert('Availability update approved', 'Your new availability was approved on '.$approved.'.', route('coach.availability', absolute: false)));

            $alert = new PortalAlert(
                'Coach schedule updated',
                $locked->coach->name.' has new weekly hours. View the approved schedule on your dashboard.',
                route('member.home', absolute: false),
            );
            $locked->coach->coachedMembers()->where('role', 'member')->select('id')
                ->chunkById(100, function (Collection $members) use ($alert): void {
                    Notification::send($members, $alert);
                });

            return 'Coach availability approved and applied.';
        });

        return back()->with('status', $message);
    }

    public function decline(Request $request, CoachScheduleUpdateRequest $scheduleUpdate): RedirectResponse
    {
        $message = DB::transaction(function () use ($request, $scheduleUpdate): string {
            $locked = CoachScheduleUpdateRequest::query()->lockForUpdate()->findOrFail($scheduleUpdate->id);
            if ($locked->status !== 'pending') {
                return "Coach availability request already {$locked->status}.";
            }

            $locked->update(['status' => 'declined', 'declined_at' => now(), 'declined_by' => $request->user()->id]);
            $locked->coach->notify(new PortalAlert('Availability update declined', 'Your requested availability was not approved. Your current schedule remains active.', route('coach.availability', absolute: false)));

            return 'Coach availability request declined.';
        });

        return back()->with('status', $message);
    }
}
