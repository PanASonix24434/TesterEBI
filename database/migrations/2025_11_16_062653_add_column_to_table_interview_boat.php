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
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->string('is_kcl_result_completed')->nullable()->after('is_fa_result_completed');
            $table->string('interview_result_kcl')->nullable()->after('interview_result_ppl');
            $table->string('interview_result_kcl_remarks')->nullable()->after('interview_result_kcl');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn('is_kcl_result_completed');
            $table->dropColumn('interview_result_kcl');
            $table->dropColumn('interview_result_kcl_remarks');
        });
    }
};
