<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $amounts = ['basic_monthly' => 1200, 'quarterly_standard' => 3200, 'annual_vip' => 10800];
        $months = ['basic_monthly' => 1, 'quarterly_standard' => 3, 'annual_vip' => 12];

        DB::table('users')
            ->where('role', 'member')
            ->whereNotNull('onboarding_completed_at')
            ->whereNotNull('membership_plan')
            ->orderBy('id')
            ->each(function (object $member) use ($amounts, $months): void {
                if (DB::table('membership_transactions')->where('user_id', $member->id)->where('type', 'registration')->exists()) {
                    return;
                }

                $paid = $member->approval_status === 'approved';
                DB::table('membership_transactions')->insert([
                    'user_id' => $member->id,
                    'reference' => 'RFG-LEGACY-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT),
                    'type' => 'registration',
                    'membership_plan' => $member->membership_plan,
                    'amount' => $amounts[$member->membership_plan] ?? 0,
                    'payment_method' => 'cash',
                    'status' => $paid ? 'paid' : 'pending',
                    'submitted_at' => $member->onboarding_completed_at,
                    'processed_at' => $paid ? $member->approved_at : null,
                    'processed_by' => $paid ? $member->approved_by : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($paid && $member->membership_ends_at === null) {
                    $startsAt = Carbon::parse($member->approved_at ?? $member->onboarding_completed_at);
                    DB::table('users')->where('id', $member->id)->update([
                        'membership_ends_at' => $startsAt->addMonthsNoOverflow($months[$member->membership_plan] ?? 1),
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('membership_transactions')->where('reference', 'like', 'RFG-LEGACY-%')->delete();
    }
};
