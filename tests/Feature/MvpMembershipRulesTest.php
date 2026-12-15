<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\MembershipPlan;
use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MvpMembershipRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_approval_does_not_confirm_cash_or_unlock_pass(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create();
        $payment = MembershipTransaction::pendingFor($member, 'registration', 'basic_monthly');
        $this->actingAs($staff)->post(route('admin.members.approve', $member))->assertRedirect();
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertNull($member->fresh()->membership_ends_at);
        $this->actingAs($member->fresh())->get(route('member.home'))->assertDontSee('Your membership QR')->assertSee('Awaiting payment');
    }

    public function test_payment_preserves_decimal_price_and_exact_days_after_catalog_changes(): void
    {
        $this->travelTo(now()->setDate(2026, 1, 31)->setTime(8, 0));
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create(['approval_status' => 'approved']);
        $plan = MembershipPlan::create(['slug' => 'weekly', 'name' => 'Weekly', 'duration_days' => 7, 'price' => '350.50', 'is_active' => true]);
        $payment = MembershipTransaction::pendingFor($member, 'registration', 'weekly');
        $this->assertSame('350.50', $payment->amount);
        $plan->update(['duration_days' => 99, 'price' => '999.00', 'is_active' => false]);
        $this->actingAs($staff)->post(route('admin.payments.approve', $payment))->assertSessionHasNoErrors();
        $this->assertSame('2026-02-07 08:00:00', $member->fresh()->membership_ends_at->format('Y-m-d H:i:s'));
        $this->post(route('admin.payments.approve', $payment))->assertSessionHasErrors('payment');
        $this->assertSame('2026-02-07 08:00:00', $member->fresh()->membership_ends_at->format('Y-m-d H:i:s'));
    }

    public function test_payment_requires_application_approval(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create();
        $payment = MembershipTransaction::pendingFor($member, 'registration', 'basic_monthly');
        $this->actingAs($staff)->post(route('admin.payments.approve', $payment))->assertSessionHasErrors('payment');
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertNull($member->fresh()->membership_ends_at);
    }

    public function test_expiry_is_exclusive_and_unpaid_members_cannot_check_in(): void
    {
        $this->freezeTime();
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create(['approval_status' => 'approved', 'member_id' => 'RFG-BOUNDARY', 'membership_ends_at' => now()]);
        foreach ([null, now()->subSecond(), now()] as $expiry) {
            $member->update(['membership_ends_at' => $expiry]);
            $this->actingAs($staff)->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertUnprocessable();
        }
        $this->assertDatabaseEmpty('attendances');
        $member->update(['membership_ends_at' => now()->addSecond()]);
        $this->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertOk()->assertJsonPath('action', 'checked_in');
        $this->travel(2)->seconds();
        $this->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertOk()->assertJsonPath('action', 'checked_out');
        $this->assertNotNull(Attendance::first()->checked_out_at);
        $this->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])->assertUnprocessable();
    }

    public function test_exact_opening_and_closing_availability_boundaries(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = User::factory()->create(['approval_status' => 'approved', 'coach_id' => $coach->id]);
        foreach ([['07:00', '07:01'], ['20:59', '21:00']] as [$from, $until]) {
            $this->actingAs($member)->post(route('member.availability.update'), ['available_days' => ['monday'], 'available_from' => $from, 'available_until' => $until])->assertSessionHasNoErrors();
            $this->assertContains($member->fresh()->available_until, [$until, $until.':00']);
        }
    }
}
