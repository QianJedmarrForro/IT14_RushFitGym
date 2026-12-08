<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkedInAt = Carbon::instance(fake()->dateTimeBetween('-30 days', '-2 hours'));

        return [
            'user_id' => User::factory()->state([
                'role' => 'member',
                'approval_status' => 'approved',
                'onboarding_completed_at' => now(),
            ]),
            'checked_in_at' => $checkedInAt,
            'checked_out_at' => $checkedInAt->copy()->addMinutes(fake()->numberBetween(45, 150)),
            'source' => 'qr',
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes): array => [
            'checked_out_at' => null,
        ]);
    }
}
