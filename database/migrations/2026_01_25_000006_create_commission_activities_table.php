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
        Schema::create('commission_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_board_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['rapat', 'gladi_kotor', 'gladi_bersih', 'sosialisasi']);
            $table->date('activity_date');
            $table->longText('minutes')->nullable()->comment('Notulen');
            $table->longText('action_plan')->nullable()->comment('Rencana tindak lanjut');
            $table->date('next_meeting_date')->nullable()->comment('Pertemuan berikutnya');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_activities');
    }
};
