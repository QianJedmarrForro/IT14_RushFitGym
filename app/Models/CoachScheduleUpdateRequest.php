<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['coach_id', 'proposed_schedule', 'available_for_assignments', 'status', 'requested_at', 'approved_at', 'approved_by', 'declined_at', 'declined_by'])]
class CoachScheduleUpdateRequest extends Model
{
    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    protected function casts(): array
    {
        return [
            'proposed_schedule' => 'array',
            'available_for_assignments' => 'boolean',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
            'declined_at' => 'datetime',
        ];
    }
}
