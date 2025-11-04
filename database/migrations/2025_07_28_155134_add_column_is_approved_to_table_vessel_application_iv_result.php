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
             $table->boolean('is_approved')->after('check_is_passed')->nullable();
             $table->string('approved_remarks')->after('is_approved')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_app_iv_result', function (Blueprint $table) {
            $table->dropColumn('is_approved');
            $table->dropColumn('approved_remarks');
        });
    }
};
