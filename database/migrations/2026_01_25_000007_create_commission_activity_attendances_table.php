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
        Schema::create('commission_activity_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_activity_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('commission_board_member_id')
                ->nullable()
                ->constrained('commission_board_members', 'id', 'caa_board_member_fk')
                ->nullOnDelete();
            $table->string('other_attendee_name')->nullable()->comment('For non-member attendees');
            $table->boolean('is_present')->default(true);
            $table->timestamps();

            // Ensure unique attendance per activity
            $table->unique(['commission_activity_id', 'commission_board_member_id'], 'unique_member_attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_activity_attendances');
    }
};
