<?php

namespace App\Actions;

use App\Models\CoachAssignmentRequest;
use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Support\Facades\DB;

class CreateCoachAssignmentRequest
{
    public function handle(User $member, ?int $coachId, ?string $preferredDate = null): ?CoachAssignmentRequest
    {
        if ($coachId === null || $member->coaching_preference === 'self_guided') {
            return null;
        }

        return DB::transaction(function () use ($member, $coachId, $preferredDate): CoachAssignmentRequest {
            $coach = User::query()->whereKey($coachId)->where('role', 'coach')->firstOrFail();
            $requestedAt = now();
            $request = CoachAssignmentRequest::create([
                'member_id' => $member->id,
                'coach_id' => $coach->id,
                'status' => 'pending',
                'preferred_date' => $preferredDate,
                'requested_at' => $requestedAt,
            ]);
            $request->setRelation('member', $member);
            $submitted = $requestedAt->timezone('Asia/Manila')->format('M j, Y \a\t g:i A');
            $coach->notify(new PortalAlert('New coaching request', $member->name.' requested you as coach on '.$submitted.'. '.$request->availabilitySummary().'.', route('coach.approvals', absolute: false)));
            return $request;
        });
    }
}
