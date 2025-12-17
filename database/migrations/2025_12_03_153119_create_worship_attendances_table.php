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
        Schema::create('worship_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('congregation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('worship_session_id')->constrained()->cascadeOnDelete();
            $table->timestamp('scanned_at');
            $table->string('scanned_by')->nullable()->comment('Device/user who scanned');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['congregation_id', 'worship_session_id'], 'unique_attendance');
            $table->index(['worship_session_id', 'scanned_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worship_attendances');
    }
};
