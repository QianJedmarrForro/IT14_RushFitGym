<?php

namespace Tests\Feature;

use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberRegistrationApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_failed_registration_payment_rolls_back_the_account(): void
    {
        MembershipTransaction::creating(function (): void {
            throw new \RuntimeException('Simulated payment storage failure');
        });
        try {
            $this->post(route('register.store'), $this->registrationData())->assertStatus(500);
            $this->assertDatabaseMissing('users', ['email' => 'new.member@example.com']);
        } finally {
            MembershipTransaction::flushEventListeners();
        }
    }

    public function test_member_registration_creates_pending_account_and_redirects_to_portal(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);

        $response = $this->post(route('register.store'), $this->registrationData([
            'preferred_coach' => $coach->id,
        ]));

        $member = User::query()->where('email', 'new.member@example.com')->firstOrFail();

        $response->assertRedirect(route('member.home'));
        $this->assertAuthenticatedAs($member);
        $this->assertSame('member', $member->role);
        $this->assertSame('pending', $member->approval_status);
        $this->assertSame('RFG-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT), $member->member_id);
        $this->assertSame('quarterly_standard', $member->membership_plan);
        $this->assertNull($member->coach_id);
        $this->assertDatabaseHas('coach_assignment_requests', [
            'member_id' => $member->id,
            'coach_id' => $coach->id,
            'status' => 'pending',
        ]);
    }

    public function test_requested_coach_sees_the_members_weekly_hours_and_preferred_date(): void
    {
        $this->travelTo(now('UTC')->setDate(2026, 12, 15)->setTime(16, 10));
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);

        $this->post(route('register.store'), $this->registrationData([
            'preferred_coach' => $coach->id,
            'preferred_date' => '2026-12-16',
        ]))->assertSessionHasNoErrors()->assertRedirect(route('member.home'));

        $this->actingAs($coach)->get(route('coach.approvals'))->assertOk()
            ->assertSeeTextInOrder(['Pending requests', 'Monday, Wednesday', '7:00 AM–9:00 AM', 'Preferred date: Dec 16, 2026']);

        $message = $coach->notifications()->sole()->data['message'];
        $this->assertStringContainsString('Monday, Wednesday', $message);
        $this->assertStringContainsString('7:00 AM–9:00 AM', $message);
        $this->assertStringContainsString('Preferred date: Dec 16, 2026', $message);

        $otherCoach = User::factory()->create(['role' => 'coach']);
        $this->actingAs($otherCoach)->get(route('coach.approvals'))
            ->assertOk()->assertDontSeeText('Monday, Wednesday')->assertDontSeeText('Dec 16, 2026');
    }

    public function test_preferred_date_cannot_be_before_today_in_manila(): void
    {
        $this->travelTo(now('UTC')->setDate(2026, 12, 15)->setTime(16, 10));
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $this->get(route('register'))->assertOk()->assertSee('name="preferred_date"', false)
            ->assertSee('min="2026-12-16"', false);
        $this->post(route('register.store'), $this->registrationData([
            'preferred_coach' => $coach->id,
            'preferred_date' => '2026-12-15',
        ]))->assertSessionHasErrors('preferred_date');
        $this->assertDatabaseCount('coach_assignment_requests', 0);
    }

    public function test_pending_member_sees_status_and_can_open_profile(): void
    {
        $member = User::factory()->create([
            'name' => 'Pending Member',
            'role' => 'member',
            'member_id' => 'RFG-000123',
            'membership_plan' => 'basic_monthly',
            'coaching_preference' => 'self_guided',
            'fitness_goal' => 'general_wellness',
            'approval_status' => 'pending',
        ]);

        $this->actingAs($member)
            ->get(route('member.home'))
            ->assertOk()
            ->assertSee('RFG-000123')
            ->assertSee('Basic Monthly')
            ->assertSee('Waiting for administrator approval')
            ->assertSee('No coach requested');

        $this->actingAs($member)
            ->get('/member/me')
            ->assertOk()
            ->assertSee('My profile')
            ->assertSee('RFG-000123');
    }

    public function test_staff_can_approve_pending_member(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);
        $member = User::factory()->create(['role' => 'member', 'approval_status' => 'pending']);

        $this->actingAs($staff)
            ->post(route('admin.members.approve', $member))
            ->assertRedirect();

        $member->refresh();
        $this->assertSame('approved', $member->approval_status);
        $this->assertSame($staff->id, $member->approved_by);
        $this->assertNotNull($member->approved_at);
    }

    public function test_member_cannot_approve_another_member(): void
    {
        $member = User::factory()->create(['role' => 'member', 'approval_status' => 'approved']);
        $otherMember = User::factory()->create(['role' => 'member', 'approval_status' => 'pending']);

        $this->actingAs($member)
            ->post(route('admin.members.approve', $otherMember))
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function registrationData(array $overrides = []): array
    {
        return array_merge([
            'fitness_goal' => 'strength_conditioning',
            'full_name' => 'New Member',
            'email' => 'new.member@example.com',
            'phone' => '09171234567',
            'date_of_birth' => '1999-04-12',
            'gender' => 'prefer_not_to_say',
            'emergency_contact_name' => 'Emergency Person',
            'emergency_contact_phone' => '09171234568',
            'password' => 'member-password',
            'password_confirmation' => 'member-password',
            'available_days' => ['monday', 'wednesday'],
            'available_from' => '07:00',
            'available_until' => '09:00',
            'membership_plan' => 'quarterly_standard',
            'payment_method' => 'cash',
            'coaching_preference' => 'personal',
            'preferred_coach' => null,
        ], $overrides);
    }
}
