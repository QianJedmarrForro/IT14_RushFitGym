<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'duration_days', 'price', 'description', 'is_active'])]
class MembershipPlan extends Model
{
    /** @use HasFactory<\Database\Factories\MembershipPlanFactory> */
    use HasFactory;

    /** @return HasMany<MembershipTransaction, $this> */
    public function transactions(): HasMany
    {
        return $this->hasMany(MembershipTransaction::class, 'membership_plan', 'slug');
    }

    public function imagePath(): string
    {
        if ($this->duration_days <= 31) {
            return '/images/membership-plans/basic-monthly.png';
        }

        if ($this->duration_days <= 180) {
            return '/images/membership-plans/quarterly-standard.png';
        }

        return '/images/membership-plans/annual-vip.png';
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }
}
