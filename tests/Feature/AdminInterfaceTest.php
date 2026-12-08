<?php

namespace Tests\Feature;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminInterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_open_the_rebuilt_admin_pages(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get(route('admin.overview'))->assertOk()->assertSee('OPERATIONS DASHBOARD');
        $this->actingAs($staff)->get(route('admin.members.index'))->assertOk()->assertSee('System users');
        $this->actingAs($staff)->get(route('admin.coaches.index'))->assertOk()->assertSee('Add coach');
        $this->actingAs($staff)->get(route('admin.plans.index'))->assertOk()->assertSee('Membership plans');
    }

    public function test_approval_reviews_are_cash_only_and_contain_no_gcash_controls(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'pending',
            'onboarding_completed_at' => now(),
            'membership_plan' => 'basic_monthly',
        ]);
        MembershipTransaction::pendingFor($member, 'registration', 'basic_monthly');

        $this->actingAs($staff)
            ->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('CASH')
            ->assertSee('Cash payment')
            ->assertSee('SUBMITTED')
            ->assertDontSee('GCash')
            ->assertDontSee('Gcash');
    }

    public function test_members_are_listed_before_the_system_user_directory(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        User::factory()->create([
            'name' => 'Directory Member',
            'role' => 'member',
            'member_id' => 'RFG-000321',
            'membership_plan' => 'basic_monthly',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($staff)->get(route('admin.members.index'));

        $response->assertOk()
            ->assertSee('Gym members')
            ->assertSee('RFG-000321')
            ->assertSeeInOrder(['Gym members', 'System users']);
    }

    public function test_admin_account_menu_links_to_profile_password_and_logout(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get(route('admin.overview'))
            ->assertOk()
            ->assertSee(route('admin.profile.show'), false)
            ->assertSee(route('admin.password.edit'), false)
            ->assertSee(route('logout'), false)
            ->assertSee('/js/admin-account-menu.js', false);
    }

    public function test_staff_can_change_password_with_their_current_password(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'password' => 'old-password']);

        $this->actingAs($staff)->put(route('admin.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password-123', $staff->fresh()->password));
    }

    public function test_membership_plan_catalog_uses_gym_background_images(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get(route('admin.plans.index'))
            ->assertOk()
            ->assertSee('/images/membership-plans/basic-monthly.png', false)
            ->assertSee('/images/membership-plans/quarterly-standard.png', false)
            ->assertSee('/images/membership-plans/annual-vip.png', false);
    }
}
