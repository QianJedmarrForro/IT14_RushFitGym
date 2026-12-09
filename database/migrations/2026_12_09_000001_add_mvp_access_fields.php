<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('must_change_password')->default(false);
        });
        Schema::table('membership_transactions', function (Blueprint $table): void {
            $table->unsignedSmallInteger('duration_days')->nullable();
        });
        foreach (DB::table('membership_plans')->get() as $plan) {
            DB::table('membership_transactions')->where('membership_plan', $plan->slug)->update(['duration_days' => $plan->duration_days]);
        }
    }

    public function down(): void
    {
        Schema::table('membership_transactions', fn (Blueprint $table) => $table->dropColumn('duration_days'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('must_change_password'));
    }
};
