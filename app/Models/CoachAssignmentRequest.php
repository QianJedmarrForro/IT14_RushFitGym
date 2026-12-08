<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['member_id', 'coach_id', 'status', 'requested_at', 'responded_at', 'responded_by'])]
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

    protected function casts(): array
    {
        return ['requested_at' => 'datetime', 'responded_at' => 'datetime'];
    }
}
