<?php

namespace Tests\Feature;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberDashboardPassTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_an_approved_paid_member_receives_an_id_only_pass_before_expiry(): void
    {
        $this->freezeTime();
        $member = User::factory()->create([
            'member_id' => 'RFG-009933',
            'membership_ends_at' => now()->addSecond(),
        ]);
        $payment = MembershipTransaction::pendingFor($member, 'registration', 'basic_monthly');

        $this->actingAs($member)->get(route('member.home'))->assertOk()
            ->assertSee('Waiting for administrator approval')->assertDontSee('id="memberPass"', false);

        $member->update(['approval_status' => 'approved']);
        $this->get(route('member.home'))->assertOk()
            ->assertSee('Awaiting payment')->assertDontSee('id="memberPass"', false);

        $payment->update(['status' => 'paid', 'processed_at' => now()]);
        $this->get(route('member.home'))->assertOk()
            ->assertSee('id="memberPass" data-member-id="RFG-009933"', false)
            ->assertDontSee('Awaiting payment');

        $this->travel(1)->second();
        $this->get(route('member.home'))->assertOk()
            ->assertSee('Expired')->assertSee('Awaiting payment')
            ->assertDontSee('id="memberPass"', false);
    }

    public function test_a_declined_application_does_not_claim_to_be_under_review(): void
    {
        $member = User::factory()->create(['approval_status' => 'declined']);
        $this->actingAs($member)->get(route('member.home'))->assertOk()
            ->assertSee('Application declined')->assertDontSee('Waiting for administrator approval')
            ->assertDontSee('id="memberPass"', false);
    }
}
