<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttendanceRetryTest extends TestCase
{
    use RefreshDatabase;

    public function test_replaying_either_scan_never_reverses_a_later_decision(): void
    {
        $this->freezeSecond();
        $member = User::factory()->create([
            'member_id' => 'QA-1', 'approval_status' => 'approved', 'membership_ends_at' => now()->addDay(),
        ]);
        $this->actingAs(User::factory()->create(['role' => 'staff']));
        $scan = fn ($id) => $this->postJson(route('admin.attendance.scan'), ['member_id' => 'QA-1'], ['Idempotency-Key' => $id]);
        $entry = Str::uuid()->toString();
        $exit = Str::uuid()->toString();
        $scan($entry)->assertOk()->assertJsonPath('action', 'checked_in');
        $this->travel(1)->hour();
        $scan($entry)->assertOk()->assertJsonPath('replayed', true);
        $this->assertNull(Attendance::sole()->checked_out_at);
        $scan($exit)->assertOk()->assertJsonPath('action', 'checked_out');
        $out = Attendance::sole()->checked_out_at;
        $this->travel(1)->hour();
        $scan($entry)->assertOk()->assertJsonPath('replayed', true);
        $scan($exit)->assertOk()->assertJsonPath('replayed', true);
        $this->assertTrue($out->equalTo(Attendance::sole()->checked_out_at));
        $this->assertSame(1, $member->notifications()->count());
    }

    public function test_another_scanner_cannot_immediately_reverse_a_visit(): void
    {
        $this->freezeSecond();
        $member = User::factory()->create([
            'member_id' => 'QA-2', 'approval_status' => 'approved', 'membership_ends_at' => now()->addDay(),
        ]);
        $staff = User::factory()->count(2)->create(['role' => 'staff']);
        $scan = fn ($i) => $this->actingAs($staff[$i])->postJson(route('admin.attendance.scan'), ['member_id' => 'QA-2']);
        $scan(0)->assertOk();
        $scan(1)->assertConflict();
        $this->assertNull(Attendance::sole()->checked_out_at);
        $this->travel(5)->seconds();
        $scan(1)->assertOk()->assertJsonPath('action', 'checked_out');
        $scan(0)->assertConflict();
        $this->assertNotNull(Attendance::sole()->checked_out_at);
        $this->assertSame(1, $member->notifications()->count());
    }
}
