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
        Schema::table('worship_services', function (Blueprint $table) {
            $table->string('qr_code')->unique()->nullable()->after('name');
            $table->text('description')->nullable()->after('qr_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('worship_services', function (Blueprint $table) {
            $table->dropColumn(['qr_code', 'description']);
        });
    }
};
