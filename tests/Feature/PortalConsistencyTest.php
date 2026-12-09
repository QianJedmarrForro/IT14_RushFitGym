<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PortalConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_payments_keeps_the_admin_navigation_and_account_menu(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get(route('admin.payments.index'))
            ->assertOk()->assertSee('admin-shell')->assertSee(route('admin.profile.show'), false)
            ->assertSee('class="active" href="'.route('admin.payments.index').'"', false);
    }

    public function test_admin_attendance_displays_real_visits_and_history_redirects(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create(['role' => 'member', 'name' => 'Actual Gym Visitor']);
        Attendance::factory()->create(['user_id' => $member->id, 'checked_in_at' => now(), 'checked_out_at' => null]);

        $this->actingAs($staff)->get('/admin/attendance')->assertOk()
            ->assertSee('admin-shell')->assertSee('Actual Gym Visitor')->assertSee('Currently inside');
        $this->get('/admin/history')->assertRedirect('/admin/attendance');
    }

    public function test_empty_attendance_does_not_show_sample_records(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/admin/attendance')->assertOk()
            ->assertSee('No attendance recorded yet.')->assertDontSee('Rey Magsaysay');
    }

    public function test_account_pages_keep_each_roles_navigation(): void
    {
        foreach (['member' => 'member-shell', 'coach' => 'coach-shell'] as $role => $shell) {
            $user = User::factory()->create(['role' => $role]);
            foreach (['account.profile', 'account.password.edit'] as $route) {
                $this->actingAs($user)->get(route($route))->assertOk()->assertSee($shell);
            }
        }
    }

    public function test_attendance_routes_are_staff_only(): void
    {
        $this->get('/admin/attendance')->assertRedirect(route('login'));
        foreach (['member', 'coach'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get('/admin/attendance')->assertForbidden();
        }
    }

    public function test_attendance_today_uses_philippine_day_boundaries(): void
    {
        $this->travelTo(Carbon::parse('2026-12-09 04:00:00', 'UTC'));
        $staff = User::factory()->create(['role' => 'staff']);
        foreach (['2026-12-08 15:59:59', '2026-12-08 16:00:00', '2026-12-09 15:59:59', '2026-12-09 16:00:00'] as $time) {
            Attendance::factory()->create(['checked_in_at' => $time]);
        }

        $this->actingAs($staff)->get('/admin/attendance')->assertOk()->assertViewHas('todayCheckins', 2);
    }

    public function test_registration_and_onboarding_titles_are_rendered(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('<title>Member Registration · Rush Fitness</title>', false);
        $member = User::factory()->create(['role' => 'member', 'onboarding_completed_at' => null]);
        $this->actingAs($member)->get(route('member.onboarding.show'))->assertOk()
            ->assertSee('<title>Complete Member Onboarding · Rush Fitness</title>', false)
            ->assertSee('member-shell');
    }
}
