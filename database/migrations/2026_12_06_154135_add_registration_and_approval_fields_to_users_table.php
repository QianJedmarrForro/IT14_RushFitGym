<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('member')->after('password')->index();
            $table->string('member_id')->nullable()->after('role')->unique();
            $table->string('fitness_goal')->nullable()->after('member_id');
            $table->date('date_of_birth')->nullable()->after('fitness_goal');
            $table->string('gender')->nullable()->after('date_of_birth');
            $table->string('emergency_contact_name')->nullable()->after('gender');
            $table->string('emergency_contact_phone', 16)->nullable()->after('emergency_contact_name');
            $table->json('available_days')->nullable()->after('emergency_contact_phone');
            $table->time('available_from')->nullable()->after('available_days');
            $table->time('available_until')->nullable()->after('available_from');
            $table->string('membership_plan')->nullable()->after('available_until');
            $table->string('coaching_preference')->nullable()->after('membership_plan');
            $table->foreignId('coach_id')->nullable()->after('coaching_preference')->constrained('users')->nullOnDelete();
            $table->string('approval_status')->default('pending')->after('coach_id')->index();
            $table->timestamp('approved_at')->nullable()->after('approval_status');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropConstrainedForeignId('coach_id');
            $table->dropColumn([
                'role',
                'member_id',
                'fitness_goal',
                'date_of_birth',
                'gender',
                'emergency_contact_name',
                'emergency_contact_phone',
                'available_days',
                'available_from',
                'available_until',
                'membership_plan',
                'coaching_preference',
                'approval_status',
                'approved_at',
            ]);
        });
    }
};
