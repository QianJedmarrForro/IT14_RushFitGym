<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_limit_ignores_email_case_role_and_untrusted_headers_and_expires(): void
    {
        $member = User::factory()->create();
        $credentials = ['role' => 'member', 'email' => $member->email, 'password' => 'password'];
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'role' => 'staff', 'email' => strtoupper($member->email), 'password' => 'wrong',
            ])->assertSessionHasErrors('email');
        }

        $this->withHeaders(['X-Forwarded-For' => '192.0.2.1', 'X-Real-IP' => '192.0.2.1'])
            ->post(route('login.store'), $credentials)->assertTooManyRequests()->assertHeader('Retry-After');
        $this->assertGuest();
        $this->get(route('login'))->assertOk();
        $this->post(route('login.store'), ['email' => 'other@example.test'])->assertSessionHasErrors('password');

        $this->travel(61)->seconds();
        $this->post(route('login.store'), $credentials)->assertRedirect();
        $this->assertAuthenticatedAs($member);
    }

    public function test_login_has_an_overall_client_limit_across_different_accounts(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->postJson(route('login.store'), ['email' => "member$i@example.test"])->assertUnprocessable();
        }
        $this->postJson(route('login.store'), ['email' => []])->assertTooManyRequests();
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.2'])
            ->postJson(route('login.store'), ['email' => []])->assertUnprocessable();
    }

    public function test_trusted_edge_clients_have_separate_limits(): void
    {
        config(['trustedproxy.proxies' => 'REMOTE_ADDR']);
        for ($i = 0; $i < 5; $i++) {
            $this->withHeader('X-Real-IP', '192.0.2.5')->postJson(route('login.store'))->assertUnprocessable();
        }
        $this->postJson(route('login.store'))->assertTooManyRequests();
        $this->withHeader('X-Real-IP', '192.0.2.6')->postJson(route('login.store'))->assertUnprocessable();
    }

    public function test_registration_has_an_independent_limit_and_other_clients_can_still_submit(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson(route('register.store'))->assertUnprocessable();
        }
        $this->postJson(route('register.store'))->assertTooManyRequests()->assertHeader('Retry-After');
        $this->get(route('register'))->assertOk();
        $this->postJson(route('login.store'))->assertUnprocessable();
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.3'])
            ->postJson(route('register.store'))->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
    }
}
