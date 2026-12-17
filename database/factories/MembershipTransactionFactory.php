<?php

namespace Database\Factories;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipTransaction>
 */
class MembershipTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'reference' => 'RFG-'.$this->faker->unique()->numerify('##########'),
            'type' => 'renewal',
            'membership_plan' => 'basic_monthly',
            'amount' => fn () => MembershipTransaction::plans()['basic_monthly']['amount'],
            'duration_days' => 30,
            'payment_method' => 'cash',
            'status' => 'pending',
            'submitted_at' => now(),
        ];
    }
}
