<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AvailabilityUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberAvailabilityNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_with_coach_can_update_availability_and_notify_coach(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'name' => 'Alex Member',
            'role' => 'member',
            'member_id' => 'RFG-000777',
            'coach_id' => $coach->id,
            'approval_status' => 'approved',
            'available_days' => ['monday'],
            'available_from' => '08:00',
            'available_until' => '10:00',
        ]);

        $response = $this->actingAs($member)->post(route('member.availability.update'), [
            'available_days' => ['tuesday', 'thursday'],
            'available_from' => '17:00',
            'available_until' => '20:00',
        ]);

        $response->assertRedirect(route('member.home'));
        $response->assertSessionHas('status', 'Availability updated. Your coach has been notified.');

        $member->refresh();
        $this->assertSame(['tuesday', 'thursday'], $member->available_days);
        $this->assertContains($member->available_from, ['17:00', '17:00:00']);
        $this->assertContains($member->available_until, ['20:00', '20:00:00']);

        $notification = $coach->notifications()->firstOrFail();
        $this->assertSame(AvailabilityUpdated::class, $notification->type);
        $this->assertSame('Alex Member', $notification->data['member_name']);
        $this->assertSame(['tuesday', 'thursday'], $notification->data['available_days']);

        $this->actingAs($coach)
            ->get(route('coach.home'))
            ->assertOk()
            ->assertSee('Alex Member updated availability')
            ->assertSee('Tuesday, Thursday')
            ->assertSee('5:00 PM–8:00 PM');
    }

    public function test_member_without_coach_cannot_submit_availability_update(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'coach_id' => null,
            'approval_status' => 'approved',
        ]);

        $this->actingAs($member)
            ->post(route('member.availability.update'), [
                'available_days' => ['monday'],
                'available_from' => '08:00',
                'available_until' => '10:00',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_availability_must_stay_within_gym_hours(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'coach_id' => $coach->id,
            'approval_status' => 'approved',
        ]);

        $this->actingAs($member)
            ->post(route('member.availability.update'), [
                'available_days' => ['monday'],
                'available_from' => '06:00',
                'available_until' => '22:00',
            ])
            ->assertSessionHasErrors(['available_from', 'available_until']);

        $this->assertDatabaseCount('notifications', 0);
    }
}
