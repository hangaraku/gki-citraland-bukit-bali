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
        Schema::table('congregations', function (Blueprint $table) {
            $table->boolean('member_status')->default(1)->after('id')->comment('1: Warga Jemaat, 0: Simpatisan');
            $table->string('name')->nullable()->after('member_status');
            $table->string('phone')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('congregations', function (Blueprint $table) {
            $table->dropColumn(['member_status', 'name', 'phone']);
        });
    }
};
