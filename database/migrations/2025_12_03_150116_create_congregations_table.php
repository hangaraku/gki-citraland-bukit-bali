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
        Schema::create('congregations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ethnic_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('birthplace_id')->nullable()->constrained('cities')->cascadeOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('congregation_academic_faculty_major_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('deceased_place_id')->nullable()->constrained('cities')->cascadeOnDelete();
            $table->string('birth_certificate_name')->nullable();
            $table->string('id_card_name')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('telephone_number')->nullable();
            $table->enum('gender', ['Male', 'Female'])->nullable();
            $table->date('birthdate')->nullable();
            $table->string('interest')->nullable();
            $table->enum('blood_type', ['A', 'B', 'AB', 'O'])->nullable();
            $table->date('deceased_date')->nullable();
            $table->string('district')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('congregations');
    }
};
