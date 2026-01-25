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
        Schema::create('commission_board_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_board_id')->constrained()->cascadeOnDelete();
            $table->foreignId('congregation_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'anggota']);
            $table->timestamps();

            // Prevent duplicate congregation in same board with same role (except anggota)
            $table->unique(['commission_board_id', 'congregation_id', 'role'], 'unique_board_member');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_board_members');
    }
};
