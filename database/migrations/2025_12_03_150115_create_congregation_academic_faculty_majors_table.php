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
        Schema::create('congregation_academic_faculty_majors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_faculty_major_id')
                ->nullable()
                ->constrained('academic_faculty_majors')
                ->nullOnDelete()
                ->name('cong_acad_fac_major_fk');
            $table->date('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('congregation_academic_faculty_majors');
    }
};
