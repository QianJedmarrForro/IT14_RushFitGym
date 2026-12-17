<?php

namespace Tests\Feature;

use App\Models\MembershipPlan;
use App\Models\MembershipTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonthlyPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_registration_and_renewal_show_and_bill_the_catalog_price(): void
    {
        $plan = MembershipPlan::where('slug', 'basic_monthly')->firstOrFail();
        $this->assertSame('500.00', $plan->price);
        $this->assertSame(30, $plan->duration_days);
        $this->get(route('register'))->assertOk()->assertSee('₱'.$plan->price);

        $member = User::factory()->create(['approval_status' => 'approved']);
        $registration = MembershipTransaction::pendingFor($member, 'registration', $plan->slug);
        $this->assertSame($plan->price, $registration->amount);
        $this->assertSame($plan->duration_days, $registration->duration_days);

        $this->actingAs($member)->get(route('member.transactions'))->assertOk()
            ->assertSee('₱'.$plan->price);
        $this->post(route('member.transactions.renew'), [
            'membership_plan' => $plan->slug, 'payment_method' => 'cash',
        ])->assertSessionHasNoErrors();
        $renewal = $member->membershipTransactions()->where('type', 'renewal')->sole();
        $this->assertSame($plan->price, $renewal->amount);
        $this->assertSame($plan->duration_days, $renewal->duration_days);
    }

    public function test_catalog_change_leaves_paid_and_pending_snapshots_and_quarterly_plan_intact(): void
    {
        $plan = MembershipPlan::where('slug', 'basic_monthly')->firstOrFail();
        $plan->update(['price' => '1200.00']);
        $member = User::factory()->create();
        $paid = MembershipTransaction::pendingFor($member, 'registration', $plan->slug);
        $paid->update(['status' => 'paid', 'processed_at' => now()]);
        $pending = MembershipTransaction::pendingFor($member, 'renewal', $plan->slug);
        $migration = require database_path('migrations/2026_12_15_120000_update_basic_monthly_price.php');
        $migration->up();

        $this->assertSame('500.00', $plan->refresh()->price);
        foreach ([$paid, $pending] as $purchase) {
            $this->assertSame('1200.00', $purchase->refresh()->amount);
            $this->assertSame(30, $purchase->duration_days);
        }
        $quarterly = MembershipTransaction::pendingFor($member, 'registration', 'quarterly_standard');
        $this->assertSame('3200.00', $quarterly->amount);
        $this->assertSame(90, $quarterly->duration_days);
    }
}
