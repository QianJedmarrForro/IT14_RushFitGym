<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['member_id', 'coach_id', 'status', 'preferred_date', 'requested_at', 'responded_at', 'responded_by'])]
class CoachAssignmentRequest extends Model
{
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function availabilitySummary(): string
    {
        $member = $this->member;
        $parts = [];

        if ($member->available_days) {
            $parts[] = collect($member->available_days)->map(fn (string $day) => ucfirst($day))->join(', ');
        }
        if ($member->available_from && $member->available_until) {
            $from = Carbon::parse($member->available_from, 'Asia/Manila');
            $until = Carbon::parse($member->available_until, 'Asia/Manila');
            $parts[] = $from->format('g:i A').'–'.$until->format('g:i A').' (Manila)';
        }
        if ($this->preferred_date) {
            $parts[] = 'Preferred date: '.$this->preferred_date->format('M j, Y');
        }

        return $parts ? implode(' · ', $parts) : 'Availability not provided';
    }

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'requested_at' => 'datetime', 'responded_at' => 'datetime'];
    }
}
