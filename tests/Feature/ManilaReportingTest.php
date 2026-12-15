<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ManilaReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_today_starts_at_manila_midnight_and_excludes_the_next_midnight(): void
    {
        $this->travelTo(Carbon::parse('2026-12-14 23:00:00', 'UTC'));
        $staff = User::factory()->create(['role' => 'staff']);
        $visits = [];
        foreach ([
            '2026-12-14 15:59:59' => 1,
            '2026-12-14 16:00:00' => 2,
            '2026-12-14 23:00:00' => 4,
            '2026-12-15 15:59:59' => 8,
            '2026-12-15 16:00:00' => 16,
        ] as $instant => $amount) {
            $visits[] = Attendance::factory()->open()->create(['checked_in_at' => $instant])->id;
            MembershipTransaction::factory()->create([
                'amount' => $amount, 'status' => 'paid', 'processed_at' => $instant, 'submitted_at' => $instant,
            ]);
        }
        MembershipTransaction::factory()->create(['status' => 'declined', 'processed_at' => now()]);

        $this->actingAs($staff)->get(route('admin.overview'))->assertOk()
            ->assertViewHas('attendances', fn ($rows) => $rows->modelKeys() === [$visits[3], $visits[2], $visits[1]])
            ->assertSeeText('Today · Dec 15, 2026')->assertSeeText('12:00 AM')->assertSeeText('7:00 AM');

        $this->get(route('admin.payments.index'))->assertOk()
            ->assertViewHas('collectedToday', fn ($total) => (float) $total === 14.0)
            ->assertSeeText('Dec 15, 2026 7:00 AM');
    }

    public function test_receipt_and_payment_alert_show_manila_expiry_without_changing_utc_storage(): void
    {
        $this->travelTo(Carbon::parse('2026-12-14 23:00:00', 'UTC'));
        $staff = User::factory()->create(['role' => 'staff']);
        $member = User::factory()->create(['approval_status' => 'approved']);
        $payment = MembershipTransaction::factory()->create(['user_id' => $member->id]);

        $this->actingAs($staff)->post(route('admin.payments.approve', $payment))->assertSessionHasNoErrors();
        $this->assertSame('2026-12-14 23:00:00', $payment->fresh()->getRawOriginal('processed_at'));
        $this->assertSame('2027-01-13 23:00:00', $member->refresh()->getRawOriginal('membership_ends_at'));
        $this->assertStringContainsString('Jan 14, 2027 7:00 AM', $member->notifications()->sole()->data['message']);
        $this->actingAs($member)->get(route('member.transactions'))->assertOk()
            ->assertSeeText('Valid until Jan 14, 2027 7:00 AM')->assertSeeText('Dec 15, 2026');
    }

    public function test_exact_expiry_is_neither_active_nor_upcoming(): void
    {
        $this->travelTo(Carbon::parse('2026-12-14 23:00:00', 'UTC'));
        $staff = User::factory()->create(['role' => 'staff']);
        User::factory()->create(['approval_status' => 'approved', 'membership_ends_at' => now()]);
        $future = User::factory()->create(['approval_status' => 'approved', 'membership_ends_at' => now()->addDay()]);

        $this->actingAs($staff)->get(route('admin.overview'))->assertOk()
            ->assertViewHas('activeSubscriptions', 1)
            ->assertViewHas('expiringMembers', fn ($rows) => $rows->modelKeys() === [$future->id])
            ->assertSeeText('Dec 16, 2026');
    }
}
