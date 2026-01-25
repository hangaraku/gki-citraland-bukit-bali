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
        Schema::table('commission_boards', function (Blueprint $table) {
            $table->dropColumn(['start_year', 'end_year']);
        });

        Schema::table('commission_boards', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('church_official_id');
            $table->date('end_date')->nullable()->after('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commission_boards', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date']);
        });

        Schema::table('commission_boards', function (Blueprint $table) {
            $table->integer('start_year')->nullable()->after('church_official_id');
            $table->integer('end_year')->nullable()->after('start_year');
        });
    }
};
