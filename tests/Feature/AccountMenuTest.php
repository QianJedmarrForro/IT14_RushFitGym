<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_and_coach_portals_show_the_account_dropdown(): void
    {
        $member = User::factory()->create(['role' => 'member', 'onboarding_completed_at' => now()]);
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);

        foreach ([[$member, route('member.home')], [$coach, route('coach.home')]] as [$user, $url]) {
            $this->actingAs($user)->get($url)
                ->assertOk()
                ->assertSee('data-account-toggle', false)
                ->assertSee(route('account.profile'), false)
                ->assertSee(route('account.password.edit'), false)
                ->assertSee('Sign out');
        }
    }

    public function test_member_and_coach_can_open_their_account_pages(): void
    {
        foreach (['member', 'coach'] as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get(route('account.profile'))->assertOk()->assertSee('My profile');
            $this->actingAs($user)->get(route('account.password.edit'))->assertOk()->assertSee('Change password');
        }
    }

    public function test_member_can_change_password_with_their_current_password(): void
    {
        $member = User::factory()->create(['role' => 'member', 'password' => 'old-password']);

        $this->actingAs($member)->put(route('account.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password-123', $member->fresh()->password));
    }
}
