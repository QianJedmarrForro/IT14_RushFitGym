<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachScheduleUpdateRequest;
use App\Notifications\PortalAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoachScheduleUpdateController extends Controller
{
    public function approve(Request $request, CoachScheduleUpdateRequest $scheduleUpdate): RedirectResponse
    {
        DB::transaction(function () use ($request, $scheduleUpdate): void {
            $locked = CoachScheduleUpdateRequest::query()->lockForUpdate()->findOrFail($scheduleUpdate->id);
            if ($locked->status !== 'pending') return;
            $approvedAt = now();
            $locked->coach->update(['coach_schedule' => $locked->proposed_schedule, 'available_for_assignments' => $locked->available_for_assignments]);
            $locked->update(['status' => 'approved', 'approved_at' => $approvedAt, 'approved_by' => $request->user()->id]);
            $approved = $approvedAt->timezone('Asia/Manila')->format('M j, Y \a\t g:i A');
            $locked->coach->notify(new PortalAlert('Availability update approved', 'Your new availability was approved on '.$approved.'.', route('coach.availability', absolute: false)));
        });
        return back()->with('status', 'Coach availability approved and applied.');
    }

    public function decline(Request $request, CoachScheduleUpdateRequest $scheduleUpdate): RedirectResponse
    {
        DB::transaction(function () use ($request, $scheduleUpdate): void {
            $locked = CoachScheduleUpdateRequest::query()->lockForUpdate()->findOrFail($scheduleUpdate->id);
            if ($locked->status !== 'pending') return;
            $locked->update(['status' => 'declined', 'declined_at' => now(), 'declined_by' => $request->user()->id]);
            $locked->coach->notify(new PortalAlert('Availability update declined', 'Your requested availability was not approved. Your current schedule remains active.', route('coach.availability', absolute: false)));
        });
        return back()->with('status', 'Coach availability request declined.');
    }
}
