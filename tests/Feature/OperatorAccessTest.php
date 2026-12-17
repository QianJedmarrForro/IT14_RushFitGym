<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperatorAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_staff_is_created_without_seeding_and_must_replace_the_password(): void
    {
        $this->freezeSecond();
        $this->artisan('rushfit:operator')
            ->expectsQuestion('Staff name', 'First Operator')
            ->expectsQuestion('Account email', 'first@example.test')
            ->expectsQuestion('Temporary password', 'OnlyForTesting-123')
            ->expectsQuestion('Confirm temporary password', 'OnlyForTesting-123')
            ->assertSuccessful();
        $staff = User::sole();
        $this->assertSame('staff', $staff->role);
        $this->assertTrue($staff->temporary_password_expires_at->equalTo(now()->addDay()));
        $this->artisan('rushfit:operator')->assertFailed();
        $this->assertDatabaseCount('users', 1);
        $this->post(route('login.store'), [
            'email' => $staff->email, 'role' => 'staff', 'password' => 'OnlyForTesting-123',
        ])->assertRedirect(route('admin.password.edit'));
        $this->get(route('admin.overview'))->assertRedirect(route('admin.password.edit'));
        $this->get(route('admin.password.edit'))->assertOk();
        $this->put(route('admin.password.update'), [
            'current_password' => 'OnlyForTesting-123',
            'password' => 'ReplacedForTesting-456', 'password_confirmation' => 'ReplacedForTesting-456',
        ])->assertSessionHasNoErrors();
        $this->assertFalse($staff->refresh()->must_change_password);
        $this->assertNull($staff->temporary_password_expires_at);
        $this->get(route('admin.overview'))->assertOk();
    }

    public function test_recovery_is_restricted_to_operators_and_revokes_sessions(): void
    {
        $member = User::factory()->create();
        $this->artisan('rushfit:operator --recover')->expectsQuestion('Account email', $member->email)->assertFailed();
        $this->assertFalse($member->refresh()->must_change_password);
        foreach (['coach', 'staff'] as $role) {
            $account = User::factory()->create(['role' => $role]);
            $token = $account->getRememberToken();
            DB::table('sessions')->insert(['id' => $role, 'user_id' => $account->id, 'payload' => '', 'last_activity' => time()]);
            $this->artisan('rushfit:operator --recover')
                ->expectsQuestion('Account email', $account->email)
                ->expectsConfirmation('Reset this '.$role.' account and revoke its sessions?', 'yes')
                ->expectsQuestion('Temporary password', 'OnlyForTesting-123')
                ->expectsQuestion('Confirm temporary password', 'OnlyForTesting-123')
                ->assertSuccessful();
            $this->assertTrue($account->refresh()->must_change_password);
            $this->assertTrue(Hash::check('OnlyForTesting-123', $account->password));
            $this->assertNotSame($token, $account->getRememberToken());
            $this->assertDatabaseMissing('sessions', ['user_id' => $account->id]);
        }
    }

    public function test_expiry_blocks_existing_sessions_and_login_until_a_new_password_is_issued(): void
    {
        $this->freezeSecond();
        $member = User::factory()->create();
        $staff = User::factory()->create(['role' => 'staff']);
        $response = $this->actingAs($staff)->post(route('admin.members.credentials', $member))->assertOk();
        $password = $response->viewData('credentials')[0]['password'];
        $this->assertTrue($member->refresh()->temporary_password_expires_at->equalTo(now()->addDay()));
        $this->actingAs($member)->get(route('account.password.edit'))->assertOk();
        $this->travel(24)->hours();
        $this->get(route('account.password.edit'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.store'), ['role' => 'member', 'email' => $member->email, 'password' => $password])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_legacy_temporary_credentials_need_reissue_and_regular_logins_still_work(): void
    {
        $account = User::factory()->create(['role' => 'coach', 'must_change_password' => true]);
        $data = ['role' => 'coach', 'email' => $account->email, 'password' => 'password'];
        $this->post(route('login.store'), $data)->assertSessionHasErrors('email');
        $this->assertGuest();
        $account->update(['must_change_password' => false]);
        $this->post(route('login.store'), $data)->assertRedirect('/coach/home');
        $this->assertAuthenticatedAs($account);
    }

    public function test_invalid_setup_cannot_create_staff(): void
    {
        $this->artisan('rushfit:operator')
            ->expectsQuestion('Staff name', 'First Operator')
            ->expectsQuestion('Account email', 'first@example.test')
            ->expectsQuestion('Temporary password', 'short')
            ->expectsQuestion('Confirm temporary password', 'different')->assertFailed();
        $this->assertDatabaseCount('users', 0);
    }
}
