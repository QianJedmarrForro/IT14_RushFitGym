<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use App\Notifications\AttendanceCheckedIn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class MemberAttendanceHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_only_sees_their_own_attendance_history(): void
    {
        $member = User::factory()->create(['role' => 'member', 'approval_status' => 'approved']);
        $otherMember = User::factory()->create(['role' => 'member', 'approval_status' => 'approved']);

        Attendance::factory()->create([
            'user_id' => $member->id,
            'checked_in_at' => Carbon::parse('2026-12-06 08:15:00'),
            'checked_out_at' => Carbon::parse('2026-12-06 09:45:00'),
        ]);
        Attendance::factory()->create([
            'user_id' => $otherMember->id,
            'checked_in_at' => Carbon::parse('2026-12-06 11:25:00'),
            'checked_out_at' => Carbon::parse('2026-12-06 12:10:00'),
        ]);

        $this->actingAs($member)
            ->get(route('member.attendance'))
            ->assertOk()
            ->assertSee('Attendance history')
            ->assertSee('4:15 PM')
            ->assertDontSee('7:25 PM');
    }

    public function test_staff_scan_toggles_member_check_in_and_check_out(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'member_id' => 'RFG-000321',
            'membership_ends_at' => now()->addDays(30),
        ]);

        $this->actingAs($staff)
            ->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])
            ->assertOk()
            ->assertJsonPath('action', 'checked_in');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $member->id,
            'checked_out_at' => null,
        ]);
        $notification = $member->notifications()->firstOrFail();
        $this->assertSame(AttendanceCheckedIn::class, $notification->type);
        $this->assertSame('Check-in successful', $notification->data['title']);

        $this->actingAs($member)
            ->getJson(route('notifications.poll'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertSee('Check-in successful');

        $this->travel(5)->seconds();
        $this->actingAs($staff)
            ->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])
            ->assertOk()
            ->assertJsonPath('action', 'checked_out');

        $this->assertNotNull(Attendance::query()->where('user_id', $member->id)->firstOrFail()->checked_out_at);
        $this->assertSame(1, $member->notifications()->count());
    }

    public function test_attendance_history_is_ordered_by_latest_check_in(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'onboarding_completed_at' => now(),
        ]);
        Attendance::factory()->create(['user_id' => $member->id, 'checked_in_at' => Carbon::parse('2026-12-01 08:00:00')]);
        Attendance::factory()->create(['user_id' => $member->id, 'checked_in_at' => Carbon::parse('2026-12-02 09:00:00')]);

        $this->actingAs($member)
            ->get(route('member.attendance'))
            ->assertOk()
            ->assertSeeInOrder(['Dec 2, 2026', 'Dec 1, 2026']);
    }

    public function test_pending_member_qr_cannot_create_attendance(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'pending',
            'member_id' => 'RFG-000654',
        ]);

        $this->actingAs($staff)
            ->postJson(route('admin.attendance.scan'), ['member_id' => $member->member_id])
            ->assertUnprocessable();

        $this->assertDatabaseEmpty('attendances');
    }

    public function test_unknown_member_id_is_rejected_without_creating_attendance(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'approval_status' => 'approved']);

        $this->actingAs($staff)
            ->postJson(route('admin.attendance.scan'), ['member_id' => 'RFG-NOT-REAL'])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'This QR pass is invalid or the membership is not approved.');

        $this->assertDatabaseEmpty('attendances');
    }
}
