<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PortalAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_bell_displays_database_notifications_and_marks_all_read(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'approval_status' => 'approved',
            'onboarding_completed_at' => now(),
        ]);
        $member->notify(new PortalAlert('Payment approved', 'Your renewal is active.', '/member/transactions'));

        $this->actingAs($member)
            ->get(route('member.home'))
            ->assertOk()
            ->assertSee('Payment approved')
            ->assertSee('Your renewal is active.');

        $this->actingAs($member)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $member->fresh()->unreadNotifications()->count());
    }

    public function test_opening_notification_marks_it_read_and_redirects(): void
    {
        $coach = User::factory()->create(['role' => 'coach', 'approval_status' => 'approved']);
        $coach->notify(new PortalAlert('Availability updated', 'A member changed their time.', '/coach/home'));
        $notification = $coach->notifications()->firstOrFail();

        $this->actingAs($coach)
            ->post(route('notifications.open', $notification->id))
            ->assertRedirect('/coach/home');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_open_another_users_notification(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $otherStaff = User::factory()->create(['role' => 'staff']);
        $staff->notify(new PortalAlert('New application', 'A member applied.', '/admin/members'));

        $this->actingAs($otherStaff)
            ->post(route('notifications.open', $staff->notifications()->firstOrFail()->id))
            ->assertNotFound();
    }

    public function test_all_three_portals_load_the_sign_out_confirmation(): void
    {
        $member = User::factory()->create([
            'role' => 'member',
            'onboarding_completed_at' => now(),
        ]);
        $coach = User::factory()->create(['role' => 'coach']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($member)->get(route('member.home'))->assertOk()->assertSee('/js/signout-confirmation.js', false);
        $this->actingAs($coach)->get(route('coach.home'))->assertOk()->assertSee('/js/signout-confirmation.js', false);
        $this->actingAs($staff)->get(route('admin.members.index'))->assertOk()->assertSee('/js/signout-confirmation.js', false);
    }
}
