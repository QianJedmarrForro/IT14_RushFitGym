<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'phone', 'role', 'specialty', 'coach_schedule',
    'available_for_assignments', 'member_id', 'fitness_goal',
    'date_of_birth', 'gender', 'emergency_contact_name', 'emergency_contact_phone',
    'available_days', 'available_from', 'available_until', 'membership_plan', 'payment_method',
    'membership_ends_at', 'coaching_preference', 'coach_id', 'approval_status', 'onboarding_completed_at',
    'approved_at', 'approved_by', 'must_change_password', 'temporary_password_expires_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const FITNESS_GOALS = [
        'weight_loss', 'muscle_gain', 'strength_conditioning', 'endurance_cardio', 'general_wellness', 'flexibility_mobility',
    ];

    public function temporaryPasswordExpired(): bool
    {
        // Legacy temporary credentials with no deadline require reissue.
        return $this->must_change_password && ! $this->temporary_password_expires_at?->isFuture();
    }

    public function passwordChangeRoute(): string
    {
        return $this->role === 'staff' ? 'admin.password.edit' : 'account.password.edit';
    }

    public function hasActiveMembership(): bool
    {
        return $this->role === 'member'
            && $this->approval_status === 'approved'
            && $this->membership_ends_at !== null
            && $this->membership_ends_at->isFuture();
    }

    /** @return BelongsTo<User, $this> */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(self::class, 'coach_id');
    }

    /** @return BelongsTo<User, $this> */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(self::class, 'approved_by');
    }

    /** @return HasMany<User, $this> */
    public function coachedMembers(): HasMany
    {
        return $this->hasMany(self::class, 'coach_id');
    }

    /** @return HasMany<User, $this> */
    public function linkedMembers(): HasMany
    {
        return $this->coachedMembers()
            ->where('role', 'member')
            ->whereHas('coachAssignmentRequests', fn ($requests) => $requests
                ->where('coach_id', $this->getKey())
                ->where('status', 'approved'));
    }

    /** @return HasMany<CoachAssignmentRequest, $this> */
    public function coachAssignmentRequests(): HasMany
    {
        return $this->hasMany(CoachAssignmentRequest::class, 'member_id');
    }

    /** @return HasMany<CoachAssignmentRequest, $this> */
    public function incomingCoachRequests(): HasMany
    {
        return $this->hasMany(CoachAssignmentRequest::class, 'coach_id');
    }

    /** @return HasOne<CoachAssignmentRequest, $this> */
    public function latestCoachRequest(): HasOne
    {
        return $this->hasOne(CoachAssignmentRequest::class, 'member_id')->latestOfMany('requested_at');
    }

    /** @return HasMany<CoachScheduleUpdateRequest, $this> */
    public function scheduleUpdateRequests(): HasMany
    {
        return $this->hasMany(CoachScheduleUpdateRequest::class, 'coach_id');
    }

    /** @return HasMany<Attendance, $this> */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /** @return HasMany<MembershipTransaction, $this> */
    public function membershipTransactions(): HasMany
    {
        return $this->hasMany(MembershipTransaction::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'must_change_password' => 'boolean',
            'temporary_password_expires_at' => 'datetime',
            'approved_at' => 'datetime',
            'available_days' => 'array',
            'available_for_assignments' => 'boolean',
            'coach_schedule' => 'array',
            'date_of_birth' => 'date',
            'email_verified_at' => 'datetime',
            'onboarding_completed_at' => 'datetime',
            'membership_ends_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
