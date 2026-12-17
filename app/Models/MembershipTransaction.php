<?php

namespace App\Models;

use Database\Factories\MembershipTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

#[Fillable([
    'user_id', 'reference', 'type', 'membership_plan', 'amount', 'payment_method',
    'status', 'submitted_at', 'processed_at', 'processed_by', 'duration_days',
])]
class MembershipTransaction extends Model
{
    /** @use HasFactory<MembershipTransactionFactory> */
    use HasFactory;

    /** @return array<string, array{label: string, amount: string, duration_days: int, image: string}> */
    public static function plans(): array
    {
        if (Schema::hasTable('membership_plans')) {
            return MembershipPlan::query()
                ->where('is_active', true)
                ->orderBy('duration_days')
                ->get()
                ->mapWithKeys(fn (MembershipPlan $plan): array => [
                    $plan->slug => [
                        'label' => $plan->name,
                        'amount' => $plan->price,
                        'duration_days' => $plan->duration_days,
                        'image' => $plan->imagePath(),
                    ],
                ])->all();
        }

        return [
            'basic_monthly' => ['label' => 'Basic Monthly', 'amount' => '500.00', 'duration_days' => 30, 'image' => '/images/membership-plans/basic-monthly.png'],
            'quarterly_standard' => ['label' => 'Quarterly Standard', 'amount' => 3200, 'duration_days' => 90, 'image' => '/images/membership-plans/quarterly-standard.png'],
            'annual_vip' => ['label' => 'Annual VIP', 'amount' => 10800, 'duration_days' => 365, 'image' => '/images/membership-plans/annual-vip.png'],
        ];
    }

    public static function pendingFor(User $member, string $type, string $plan): self
    {
        $selectedPlan = MembershipPlan::query()->where('slug', $plan)->where('is_active', true)->firstOrFail();

        return self::create([
            'user_id' => $member->id,
            'reference' => 'RFG-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'type' => $type,
            'membership_plan' => $plan,
            'amount' => $selectedPlan->price,
            'duration_days' => $selectedPlan->duration_days,
            'payment_method' => 'cash',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);
    }

    /** @return BelongsTo<User, $this> */
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'processed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }
}
