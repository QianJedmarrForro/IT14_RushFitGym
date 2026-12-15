<?php

namespace Tests\Feature;

use App\Actions\CreateCoachAssignmentRequest;
use App\Models\CoachAssignmentRequest;
use App\Models\CoachScheduleUpdateRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CoachApprovalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_selection_reaches_coach_and_approval_assigns_client_with_timestamps(): void
    {
        Carbon::setTestNow('2026-12-08 08:45:00');
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'coaching_preference' => 'personal',
            'coach_id' => null,
            'onboarding_completed_at' => now(),
        ]);

        $coachRequest = app(CreateCoachAssignmentRequest::class)->handle($member, $coach->id);

        $this->assertNotNull($coachRequest);
        $this->assertDatabaseHas('coach_assignment_requests', ['member_id' => $member->id, 'coach_id' => $coach->id, 'status' => 'pending']);
        $this->actingAs($coach)->get(route('coach.approvals'))->assertOk()->assertSee($member->name)->assertSee('Dec 8, 2026')->assertSee('4:45 PM');

        Carbon::setTestNow('2026-12-08 09:05:00');
        $this->actingAs($coach)->post(route('coach.approvals.approve', $coachRequest))->assertRedirect();

        $this->assertSame($coach->id, $member->fresh()->coach_id);
        $this->assertNotNull($coachRequest->fresh()->responded_at);
        $this->actingAs($coach)->get(route('coach.clients'))->assertOk()->assertSee($member->name);
        $this->assertSame('Coach request approved', $member->notifications()->latest()->first()->data['title']);
    }

    public function test_coach_can_review_an_older_request_without_saved_availability(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = User::factory()->create(['coaching_preference' => 'personal']);
        app(CreateCoachAssignmentRequest::class)->handle($member, $coach->id);

        $this->actingAs($coach)->get(route('coach.approvals'))->assertOk()
            ->assertSeeTextInOrder(['Pending requests', $member->name, 'Availability not provided'])
            ->assertDontSeeText('12:00 AM–12:00 AM');
    }

    public function test_schedule_update_waits_for_admin_then_applies_and_notifies_coach(): void
    {
        Carbon::setTestNow('2026-12-08 10:15:00');
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved', 'coach_schedule' => ['monday' => ['from' => '08:00', 'until' => '17:00']]]);
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);

        $payload = ['available_for_assignments' => '1', 'schedule' => ['tuesday' => ['enabled' => '1', 'from' => '09:00', 'until' => '18:00']]];
        $this->actingAs($coach)->post(route('coach.availability.update'), $payload)->assertRedirect();

        $scheduleRequest = CoachScheduleUpdateRequest::firstOrFail();
        $this->assertSame('pending', $scheduleRequest->status);
        $this->assertSame(['monday' => ['from' => '08:00', 'until' => '17:00']], $coach->fresh()->coach_schedule);
        $this->assertSame('Coach availability update', $staff->notifications()->first()->data['title']);
        $this->actingAs($staff)->get(route('admin.reviews.index'))->assertOk()->assertSee($coach->name)->assertSee('Dec 8, 2026')->assertSee('6:15 PM');

        Carbon::setTestNow('2026-12-08 10:30:00');
        $this->actingAs($staff)->post(route('admin.schedule-updates.approve', $scheduleRequest))->assertRedirect();

        $this->assertSame(['tuesday' => ['from' => '09:00', 'until' => '18:00']], $coach->fresh()->coach_schedule);
        $this->assertSame('approved', $scheduleRequest->fresh()->status);
        $this->assertNotNull($scheduleRequest->fresh()->approved_at);
        $this->assertSame('Availability update approved', $coach->notifications()->latest()->first()->data['title']);
    }
}
