<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('duration_days');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        DB::table('membership_plans')->insert([
            ['slug' => 'basic_monthly', 'name' => 'Basic Monthly', 'duration_days' => 30, 'price' => 1200, 'description' => 'Full gym access for 30 days.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'quarterly_standard', 'name' => 'Quarterly Standard', 'duration_days' => 90, 'price' => 3200, 'description' => 'Three months of full gym access.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['slug' => 'annual_vip', 'name' => 'Annual VIP', 'duration_days' => 365, 'price' => 10800, 'description' => 'One year of full gym access.', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
