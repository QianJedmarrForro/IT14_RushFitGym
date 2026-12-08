<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MvpReviewRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_plan_displays_exact_price_days_and_name(): void
    {
        MembershipPlan::create(['slug' => 'weekly', 'name' => 'Weekly', 'price' => '99.50', 'duration_days' => 7, 'is_active' => true]);
        $this->get(route('register'))->assertSee('99.50')->assertSee('7 days');
        $member = User::factory()->create(['approval_status' => 'approved', 'membership_plan' => 'weekly', 'membership_ends_at' => now()->addDays(7)]);
        $this->actingAs($member)->get(route('member.home'))->assertSee('Weekly');
        $this->get(route('member.transactions'))->assertSee('99.50')->assertSee('7 days');
    }

    public function test_dashboard_counts_only_members_with_current_paid_access(): void
    {
        $this->freezeTime();
        foreach ([null, now(), now()->subSecond(), now()->addSecond()] as $expiry) {
            User::factory()->create(['approval_status' => 'approved', 'membership_ends_at' => $expiry]);
        }
        $this->actingAs(User::factory()->create(['role' => 'staff']))->get(route('admin.overview'))->assertViewHas('activeSubscriptions', 1);
    }

    public function test_stale_application_decisions_cannot_overwrite_approved_or_declined_members(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create();
        MembershipTransaction::pendingFor($member, 'registration', 'basic_monthly');
        $this->actingAs($staff)->post(route('admin.members.approve', $member))->assertSessionHasNoErrors();
        $this->post(route('admin.members.decline', $member))->assertSessionHasErrors('member');
        $this->assertSame('approved', $member->fresh()->approval_status);
        $declined = User::factory()->create(['approval_status' => 'declined']);
        $this->post(route('admin.members.approve', $declined))->assertSessionHasErrors('member');
        $this->assertSame('declined', $declined->fresh()->approval_status);
    }

    public function test_password_reissue_invalidates_old_session_hash_and_rotates_remember_token(): void
    {
        $member = User::factory()->create();
        $oldHash = $member->password;
        $oldToken = $member->getRememberToken();
        $staff = User::factory()->create(['role' => 'staff']);
        $this->actingAs($staff)->post(route('admin.members.credentials', $member))->assertOk();
        $this->assertNotSame($oldToken, $member->fresh()->getRememberToken());
        $this->actingAs($member->fresh())->withSession(['password_hash_web' => $oldHash])->get(route('member.home'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
