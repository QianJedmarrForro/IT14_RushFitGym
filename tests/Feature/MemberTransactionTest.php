<?php

namespace Tests\Feature;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_member_can_submit_one_pending_renewal(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($member)->post(route('member.transactions.renew'), [
            'membership_plan' => 'quarterly_standard',
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('membership_transactions', [
            'user_id' => $member->id,
            'type' => 'renewal',
            'membership_plan' => 'quarterly_standard',
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);

        $this->actingAs($member)->post(route('member.transactions.renew'), [
            'membership_plan' => 'annual_vip',
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('renewal');
    }

    public function test_staff_payment_approval_extends_member_access(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'onboarding_completed_at' => now(),
            'membership_ends_at' => now()->addMonth(),
        ]);
        $transaction = MembershipTransaction::factory()->create([
            'user_id' => $member->id,
            'membership_plan' => 'quarterly_standard',
            'duration_days' => 90,
        ]);

        $previousEnd = $member->membership_ends_at;

        $this->actingAs($staff)
            ->post(route('admin.payments.approve', $transaction))
            ->assertRedirect();

        $this->assertSame('paid', $transaction->refresh()->status);
        $this->assertTrue($member->refresh()->membership_ends_at->equalTo($previousEnd->copy()->addDays(90)));
    }

    public function test_member_cannot_submit_a_non_cash_renewal(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($member)->post(route('member.transactions.renew'), [
            'membership_plan' => 'basic_monthly',
            'payment_method' => 'online',
        ])->assertSessionHasErrors('payment_method');

        $this->assertDatabaseEmpty('membership_transactions');
    }
}
