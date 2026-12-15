<?php

namespace Tests\Feature;

use App\Actions\CreateCoachAssignmentRequest;
use App\Models\CoachScheduleUpdateRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CoachDecisionTest extends TestCase
{
    use RefreshDatabase;

    public static function decisions(): array
    {
        return [
            'approve then decline' => ['approve', 'decline', 'approved'],
            'decline then approve' => ['decline', 'approve', 'declined'],
        ];
    }

    #[DataProvider('decisions')]
    public function test_only_the_first_coach_decision_assigns_or_notifies(string $first, string $second, string $outcome): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = User::factory()->create(['coaching_preference' => 'personal']);
        $request = app(CreateCoachAssignmentRequest::class)->handle($member, $coach->id);

        $this->actingAs($member)->get(route('member.coach'))->assertSeeText('Waiting for coach response');
        $this->actingAs($coach)->post(route("coach.approvals.$first", $request))->assertRedirect();
        $this->post(route("coach.approvals.$second", $request))->assertRedirect()
            ->assertSessionHas('status', "Coaching request already $outcome.");

        $this->assertSame($outcome, $request->fresh()->status);
        $this->assertSame($outcome === 'approved' ? $coach->id : null, $member->fresh()->coach_id);
        $this->assertSame("Coach request $outcome", $member->notifications()->sole()->data['title']);
        $response = $this->actingAs($member->fresh())->get(route('member.coach'))->assertOk()
            ->assertDontSeeText('Waiting for coach response');
        if ($outcome === 'declined') {
            $response->assertSeeText('Coach request declined')->assertSeeText('front desk');
        }
    }

    #[DataProvider('decisions')]
    public function test_staff_cannot_reverse_a_schedule_decision_or_duplicate_alerts(string $first, string $second, string $outcome): void
    {
        $coach = User::factory()->create([
            'role' => 'coach',
            'coach_schedule' => ['monday' => ['from' => '08:00', 'until' => '12:00']],
        ]);
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create(['coach_id' => $coach->id, 'coaching_preference' => 'personal']);
        $request = $this->submitSchedule($coach);

        $this->actingAs($staff)->post(route("admin.schedule-updates.$first", $request))->assertRedirect();
        $this->post(route("admin.schedule-updates.$second", $request))->assertRedirect()
            ->assertSessionHas('status', "Coach availability request already $outcome.");

        $this->assertSame($outcome, $request->fresh()->status);
        $this->assertSame("Availability update $outcome", $coach->notifications()->sole()->data['title']);
        $this->assertSame($outcome === 'approved' ? 1 : 0, $member->notifications()->count());
        $this->assertSame($outcome === 'approved' ? $request->proposed_schedule : $coach->coach_schedule, $coach->fresh()->coach_schedule);
    }

    public function test_approval_publishes_the_schedule_to_all_currently_linked_members_once(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $coach = User::factory()->create(['role' => 'coach', 'coach_schedule' => [
            'monday' => ['from' => '08:00', 'until' => '12:00'],
        ]]);
        $client = User::factory()->create(['coach_id' => $coach->id, 'coaching_preference' => 'personal', 'approval_status' => 'approved']);
        $formerClient = User::factory()->create(['coach_id' => $coach->id]);
        $request = $this->submitSchedule($coach);

        $this->actingAs($client)->get(route('member.home'))->assertOk()
            ->assertSeeText('Monday')->assertSeeText('8:00 AM–12:00 PM')->assertDontSeeText('6:30 PM');
        $this->assertSame(0, $client->notifications()->count());

        $formerClient->update(['coach_id' => null]);
        $newClient = User::factory()->create(['coach_id' => $coach->id, 'coaching_preference' => 'group', 'approval_status' => 'pending']);
        $this->actingAs($staff)->post(route('admin.schedule-updates.approve', $request))->assertRedirect();
        $this->post(route('admin.schedule-updates.approve', $request))->assertRedirect();

        foreach ([$client, $newClient] as $member) {
            $alert = $member->notifications()->sole()->data;
            $this->assertSame('Coach schedule updated', $alert['title']);
            $this->assertSame(route('member.home', absolute: false), $alert['url']);
            $this->actingAs($member)->get(route('member.home'))->assertOk()
                ->assertSeeTextInOrder(['Coach schedule', 'Manila', 'Tuesday', '9:00 AM–6:30 PM'])
                ->assertDontSeeText('8:00 AM–12:00 PM');
        }

        $this->assertSame(0, $formerClient->notifications()->count());
        $this->actingAs($formerClient)->get(route('member.home'))->assertDontSeeText('6:30 PM');
    }

    public function test_superseded_schedule_cannot_be_applied(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $coach = User::factory()->create(['role' => 'coach']);
        $request = $this->submitSchedule($coach);
        $this->submitSchedule($coach);

        $this->actingAs($staff)->post(route('admin.schedule-updates.approve', $request))
            ->assertSessionHas('status', 'Coach availability request already superseded.');
        $this->assertSame('superseded', $request->fresh()->status);
        $this->assertNull($coach->fresh()->coach_schedule);
        $this->assertSame(0, $coach->notifications()->count());
    }

    public function test_members_and_coaches_cannot_review_coach_schedules(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = User::factory()->create();
        $request = $this->submitSchedule($coach);
        foreach ([$coach, $member] as $user) {
            $this->actingAs($user)->post(route('admin.schedule-updates.approve', $request))->assertForbidden();
            $this->post(route('admin.schedule-updates.decline', $request))->assertForbidden();
        }
        $this->assertSame('pending', $request->fresh()->status);
    }

    private function submitSchedule(User $coach): CoachScheduleUpdateRequest
    {
        $this->actingAs($coach)->post(route('coach.availability.update'), [
            'schedule' => ['tuesday' => ['enabled' => '1', 'from' => '09:00', 'until' => '18:30']],
        ])->assertSessionHasNoErrors()->assertRedirect();

        return $coach->scheduleUpdateRequests()->where('status', 'pending')->sole();
    }
}
