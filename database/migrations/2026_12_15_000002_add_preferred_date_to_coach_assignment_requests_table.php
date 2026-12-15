<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_assignment_requests', function (Blueprint $table) {
            $table->date('preferred_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('coach_assignment_requests', function (Blueprint $table) {
            $table->dropColumn('preferred_date');
        });
    }
};
