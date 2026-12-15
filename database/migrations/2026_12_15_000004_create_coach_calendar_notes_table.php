<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coach_calendar_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->text('note');
            $table->timestamps();
            $table->unique(['coach_id', 'date', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coach_calendar_notes');
    }
};
