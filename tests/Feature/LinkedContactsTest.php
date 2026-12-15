<?php

namespace Tests\Feature;

use App\Models\CoachAssignmentRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkedContactsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_a_current_accepted_pair_can_see_each_others_contact_fields(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'phone' => '09171111111']);
        $other = User::factory()->create(['role' => 'coach', 'phone' => '09172222222']);
        $member = User::factory()->create([
            'approval_status' => 'approved', 'coach_id' => $coach->id,
            'phone' => '09173333333', 'coaching_preference' => 'personal',
        ]);

        $this->assertPrivatePair($coach, $member);
        $request = CoachAssignmentRequest::create([
            'member_id' => $member->id, 'coach_id' => $coach->id,
            'requested_at' => now(), 'status' => 'pending',
        ]);
        $this->assertPrivatePair($coach, $member);
        $request->update(['status' => 'declined']);
        $this->assertPrivatePair($coach, $member);

        $request->update(['status' => 'approved', 'responded_at' => now()]);
        $this->actingAs($member)->get(route('member.coach'))->assertOk()
            ->assertSee($coach->email)->assertSee($coach->phone)
            ->assertDontSee($other->email)->assertDontSee($other->phone);
        foreach (['coach.clients', 'coach.contact'] as $page) {
            $this->actingAs($coach)->get(route($page))->assertOk()
                ->assertSee($member->email)->assertSee($member->phone);
            $this->actingAs($other)->get(route($page))->assertOk()
                ->assertDontSee($member->email)->assertDontSee($member->phone);
        }

        $member->update(['coach_id' => $other->id]);
        $this->assertPrivatePair($coach, $member);
        $this->assertPrivatePair($other, $member);
    }

    public function test_contact_routes_require_the_correct_role(): void
    {
        foreach (['member', 'coach', 'staff'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            if ($role !== 'coach') {
                $this->get(route('coach.contact'))->assertForbidden();
                $this->get(route('coach.clients'))->assertForbidden();
            }
            if ($role !== 'member') {
                $this->get(route('member.coach'))->assertForbidden();
            }
        }
    }

    private function assertPrivatePair(User $coach, User $member): void
    {
        $this->actingAs($member->fresh())->get(route('member.coach'))->assertOk()
            ->assertDontSee($coach->email)->assertDontSee($coach->phone);
        foreach (['coach.clients', 'coach.contact'] as $page) {
            $this->actingAs($coach)->get(route($page))->assertOk()
                ->assertDontSee($member->email)->assertDontSee($member->phone);
        }
    }
}
