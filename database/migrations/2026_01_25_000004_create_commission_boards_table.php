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
        Schema::create('commission_boards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('church_official_id')->nullable()->constrained()->nullOnDelete()->comment('Majelis Pendamping');
            $table->year('start_year');
            $table->year('end_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Ensure only one active board per commission
            $table->unique(['commission_id', 'is_active'], 'unique_active_board')
                ->where('is_active', true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_boards');
    }
};
