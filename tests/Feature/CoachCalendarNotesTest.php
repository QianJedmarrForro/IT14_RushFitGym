<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CoachCalendarNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_calendar_opens_a_manila_date_and_edits_one_private_note_per_client_per_day(): void
    {
        $this->travelTo(Carbon::parse('2026-12-31 16:15:00', 'UTC'));
        $coach = User::factory()->create(['role' => 'coach']);
        $member = $this->clientOf($coach);
        $other = $this->clientOf($coach);
        $day = '/coach/calendar/2027-01-01';
        $url = "$day/$member->id";

        $this->actingAs($coach)->get('/coach/home')->assertOk()->assertSee('January 2027')->assertSee($day);
        $this->get($day)->assertOk()->assertSee($member->name)->assertSee($other->name)->assertSee($url);
        $this->put($url, ['note' => 'First session', 'coach_id' => $other->id])->assertRedirect($url);
        $this->get($url)->assertOk()->assertSee('First session');

        $this->put($url, ['note' => 'Rest <today>'])->assertRedirect($url);
        $this->get($url)->assertSee('Rest <today>')->assertDontSee('First session');
        $this->get("$day/$other->id")->assertOk()->assertDontSee('Rest <today>');
        $this->get("/coach/calendar/2027-01-02/$member->id")->assertOk()->assertDontSee('Rest <today>');
        $this->assertDatabaseCount('coach_calendar_notes', 1);
        $this->assertDatabaseHas('coach_calendar_notes', [
            'coach_id' => $coach->id, 'member_id' => $member->id, 'date' => '2027-01-01', 'note' => 'Rest <today>',
        ]);
    }

    public function test_guests_staff_and_members_cannot_read_or_write_notes(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = $this->clientOf($coach);
        $day = '/coach/calendar/2026-12-20';
        $url = "$day/$member->id";
        $this->get($url)->assertRedirect(route('login'));
        $this->put($url, ['note' => 'Forbidden'])->assertRedirect(route('login'));

        foreach ([$member, User::factory()->create(['role' => 'staff'])] as $user) {
            $this->actingAs($user)->get($day)->assertForbidden();
            $this->get($url)->assertForbidden();
            $this->put($url, ['note' => 'Forbidden'])->assertForbidden();
        }
        $this->assertDatabaseCount('coach_calendar_notes', 0);
    }

    public function test_reassignment_revokes_access_and_keeps_the_previous_coachs_note_private(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $next = User::factory()->create(['role' => 'coach']);
        $member = $this->clientOf($coach);
        $day = '/coach/calendar/2026-12-20';
        $url = "$day/$member->id";
        $this->actingAs($coach)->put($url, ['note' => 'Original'])->assertRedirect($url);
        $member->update(['coach_id' => $next->id]);
        $member->coachAssignmentRequests()->create(['coach_id' => $next->id, 'status' => 'approved', 'requested_at' => now()]);

        $this->get($day)->assertOk()->assertDontSee($member->name);
        $this->get($url)->assertNotFound();
        $this->put($url, ['note' => 'Overwrite'])->assertNotFound();
        $this->actingAs($next)->get($url)->assertOk()->assertDontSee('Original');
        $this->put($url, ['note' => 'New session'])->assertRedirect($url);
        $this->assertDatabaseHas('coach_calendar_notes', ['coach_id' => $coach->id, 'note' => 'Original']);
        $this->assertDatabaseHas('coach_calendar_notes', ['coach_id' => $next->id, 'note' => 'New session']);
    }

    public function test_unapproved_request_does_not_grant_access_even_with_a_matching_coach_id(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = $this->clientOf($coach);
        $member->coachAssignmentRequests()->update(['status' => 'pending']);
        $day = '/coach/calendar/2026-12-20';
        $this->actingAs($coach)->get($day)->assertOk()->assertDontSee($member->name);
        $this->get("$day/$member->id")->assertNotFound();
        $this->put("$day/$member->id", ['note' => 'Forbidden'])->assertNotFound();
    }

    public function test_invalid_dates_and_empty_notes_cannot_be_saved(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $member = $this->clientOf($coach);
        $this->actingAs($coach)->get('/coach/calendar/2026-02-29')->assertNotFound();
        $this->put("/coach/calendar/2026-02-29/$member->id", ['note' => 'Invalid'])->assertNotFound();
        $this->put("/coach/calendar/2026-02-28/$member->id", ['note' => ' '])->assertSessionHasErrors('note');
        $this->assertDatabaseCount('coach_calendar_notes', 0);
    }

    private function clientOf(User $coach): User
    {
        $member = User::factory()->create(['coach_id' => $coach->id, 'approval_status' => 'approved']);
        $member->coachAssignmentRequests()->create(['coach_id' => $coach->id, 'status' => 'approved', 'requested_at' => now()]);

        return $member;
    }
}
