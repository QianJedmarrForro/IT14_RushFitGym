<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('membership_plans')->where('slug', 'basic_monthly')
            ->update(['price' => '500.00', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('membership_plans')->where('slug', 'basic_monthly')
            ->where('price', '500.00')
            ->update(['price' => '1200.00', 'updated_at' => now()]);
    }
};
