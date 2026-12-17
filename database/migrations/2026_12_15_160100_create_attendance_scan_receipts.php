<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_scan_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('scan_key');
            $table->foreignId('attendance_id')->constrained()->cascadeOnDelete();
            $table->string('action', 16);
            $table->unique(['user_id', 'scan_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_scan_receipts');
    }
};
