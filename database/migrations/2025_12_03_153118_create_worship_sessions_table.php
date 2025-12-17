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
        Schema::create('worship_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worship_service_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('time');
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'ongoing', 'completed', 'cancelled'])->default('scheduled');
            $table->integer('expected_attendance')->nullable();
            $table->timestamps();

            $table->index(['worship_service_id', 'date', 'time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worship_sessions');
    }
};
