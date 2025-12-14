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
        Schema::table('vessel_license_app_iv_result', function (Blueprint $table) {
            $table->boolean('check_is_passed')->after('remarks')->nullable();
            $table->string('check_remarks')->after('check_is_passed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_app_iv_result', function (Blueprint $table) {
            $table->dropColumn('check_is_passed');
            $table->dropColumn('check_remarks');
        });
    }
};
