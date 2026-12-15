<?php

namespace Tests\Feature;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberOnboardingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_roster_member_completes_profile_before_registration_payment(): void
    {
        $member = User::factory()->create([
            'member_id' => 'RFG-0001', 'onboarding_completed_at' => null,
            'approval_status' => 'approved', 'fitness_goal' => 'flexibility_mobility',
        ]);
        $this->actingAs($member)->get(route('member.onboarding.show'))->assertSee('value="flexibility_mobility" checked', false);
        $this->post(route('member.transactions.renew'), $this->onboardingData())->assertForbidden();
        $this->post(route('member.onboarding.store'), $this->onboardingData(['fitness_goal' => 'flexibility_mobility']))
            ->assertSessionHasNoErrors()->assertRedirect(route('member.home'));
        $member->refresh();
        $this->assertSame('approved', $member->approval_status);
        $this->assertSame('RFG-0001', $member->member_id);
        $this->assertFalse($member->hasActiveMembership());
        $this->assertSame('pending', $member->membershipTransactions()->sole()->status);
    }

    public function test_failed_onboarding_payment_leaves_member_able_to_retry(): void
    {
        $member = User::factory()->create(['onboarding_completed_at' => null]);
        MembershipTransaction::creating(function (): void {
            throw new \RuntimeException('Simulated payment storage failure');
        });
        try {
            $this->actingAs($member)->post(route('member.onboarding.store'), $this->onboardingData())->assertStatus(500);
            $this->assertNull($member->fresh()->onboarding_completed_at);
        } finally {
            MembershipTransaction::flushEventListeners();
        }
    }

    public function test_incomplete_member_login_redirects_to_multistep_onboarding(): void
    {
        $member = User::factory()->create([
            'email' => 'member@rushgym.test',
            'password' => 'RushMember123!',
            'role' => 'member',
            'onboarding_completed_at' => null,
        ]);

        $this->post(route('login.store'), [
            'role' => 'member',
            'email' => $member->email,
            'password' => 'RushMember123!',
        ])->assertRedirect(route('member.onboarding.show'));

        $this->get(route('member.onboarding.show'))
            ->assertOk()
            ->assertSee('What is your main fitness goal?')
            ->assertSee('Submit for Admin Approval')
            ->assertDontSee('Confirm Password');
    }

    public function test_completing_onboarding_creates_pending_profile_and_locks_qr(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'pending',
            'onboarding_completed_at' => null,
        ]);

        $response = $this->actingAs($member)->post(route('member.onboarding.store'), $this->onboardingData([
            'preferred_coach' => $coach->id,
        ]));

        $response->assertRedirect(route('member.home'));
        $response->assertSessionHas('onboarding_submitted', true);
        $member->refresh();
        $this->assertNotNull($member->onboarding_completed_at);
        $this->assertSame('pending', $member->approval_status);
        $this->assertSame('annual_vip', $member->membership_plan);
        $this->assertNull($member->coach_id);
        $this->assertDatabaseHas('coach_assignment_requests', [
            'member_id' => $member->id,
            'coach_id' => $coach->id,
            'status' => 'pending',
        ]);

        $this->get(route('member.home'))
            ->assertOk()
            ->assertSee('Waiting for admin approval')
            ->assertSee('Continue to member portal')
            ->assertSee('Waiting for administrator approval')
            ->assertSee('Membership application submitted for review.')
            ->assertDontSee('Your membership QR')
            ->assertSee('approvalDialog.showModal()', false)
            ->assertDontSee('id="approvalDialog" open', false)
            ->assertDontSee('qrcode.min.js');
    }

    public function test_onboarding_shares_weekly_availability_with_or_without_a_preferred_date(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);

        foreach ([null, '2035-01-03'] as $date) {
            $member = User::factory()->create(['onboarding_completed_at' => null]);
            $this->actingAs($member)->post(route('member.onboarding.store'), $this->onboardingData([
                'email' => $member->email,
                'preferred_coach' => $coach->id,
                'preferred_date' => $date,
            ]))->assertSessionHasNoErrors()->assertRedirect(route('member.home'));

            $response = $this->actingAs($coach)->get(route('coach.approvals'))->assertOk()
                ->assertSeeText('Monday, Wednesday, Friday')
                ->assertSeeText('5:00 PM–8:00 PM');

            if ($date === null) {
                $response->assertDontSeeText('Preferred date:');
            } else {
                $response->assertSeeText('Preferred date: Jan 3, 2035');
            }
        }
    }

    public function test_admin_cannot_approve_member_before_onboarding_is_complete(): void
    {
        $admin = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'pending',
            'onboarding_completed_at' => null,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.members.approve', $member))
            ->assertSessionHasErrors('member');

        $this->assertSame('pending', $member->fresh()->approval_status);
    }

    public function test_member_cannot_complete_onboarding_with_missing_required_information(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'pending',
            'onboarding_completed_at' => null,
        ]);

        $this->actingAs($member)
            ->post(route('member.onboarding.store'), [])
            ->assertSessionHasErrors([
                'fitness_goal',
                'full_name',
                'email',
                'phone',
                'date_of_birth',
                'gender',
                'emergency_contact_name',
                'emergency_contact_phone',
                'available_days',
                'available_from',
                'available_until',
                'membership_plan',
                'payment_method',
                'coaching_preference',
            ]);

        $member->refresh();
        $this->assertNull($member->onboarding_completed_at);
        $this->assertSame('pending', $member->approval_status);
    }

    public function test_pending_member_can_open_real_profile_and_coach_pages_after_onboarding(): void
    {
        $coach = User::factory()->create([
            'name' => 'Coach Maya Santos',
            'role' => 'coach',
            'approval_status' => 'approved',
        ]);
        $member = User::factory()->create([
            'name' => 'Portal Member',
            'role' => 'member',
            'member_id' => 'RFG-000888',
            'phone' => '09171234567',
            'date_of_birth' => '1998-06-15',
            'gender' => 'prefer_not_to_say',
            'emergency_contact_name' => 'Emergency Contact',
            'emergency_contact_phone' => '09171234568',
            'fitness_goal' => 'general_wellness',
            'membership_plan' => 'annual_vip',
            'payment_method' => 'cash',
            'coaching_preference' => 'personal',
            'coach_id' => $coach->id,
            'available_days' => ['monday', 'friday'],
            'available_from' => '17:00',
            'available_until' => '20:00',
            'approval_status' => 'pending',
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($member)
            ->get(route('member.profile'))
            ->assertOk()
            ->assertSee('Portal Member')
            ->assertSee('RFG-000888')
            ->assertSee('Annual VIP')
            ->assertSee('Emergency Contact');

        $this->actingAs($member)
            ->get(route('member.coach'))
            ->assertOk()
            ->assertSee('Coach Maya Santos')
            ->assertSee('Personal 1-on-1 Coaching');
    }

    public function test_completed_member_without_coach_sees_assignment_status(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'coaching_preference' => 'personal',
            'coach_id' => null,
            'approval_status' => 'pending',
            'onboarding_completed_at' => now(),
        ]);

        $this->actingAs($member)
            ->get(route('member.coach'))
            ->assertOk()
            ->assertSee('Waiting for coach assignment');
    }

    public function test_incomplete_member_cannot_bypass_onboarding_through_profile_pages(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'onboarding_completed_at' => null,
        ]);

        $this->actingAs($member)
            ->get(route('member.profile'))
            ->assertRedirect(route('member.onboarding.show'));

        $this->actingAs($member)
            ->get(route('member.coach'))
            ->assertRedirect(route('member.onboarding.show'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function onboardingData(array $overrides = []): array
    {
        return array_merge([
            'fitness_goal' => 'general_wellness',
            'full_name' => 'Demo Member',
            'email' => 'member@rushgym.test',
            'phone' => '09171234567',
            'date_of_birth' => '1998-06-15',
            'gender' => 'prefer_not_to_say',
            'emergency_contact_name' => 'Demo Contact',
            'emergency_contact_phone' => '09171234569',
            'available_days' => ['monday', 'wednesday', 'friday'],
            'available_from' => '17:00',
            'available_until' => '20:00',
            'membership_plan' => 'annual_vip',
            'payment_method' => 'cash',
            'coaching_preference' => 'personal',
            'preferred_coach' => null,
        ], $overrides);
    }
}
