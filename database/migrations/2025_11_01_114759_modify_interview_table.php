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
            $table->string('interview_result_ppw')->nullable()->after('interview_remarks_fa');
            $table->string('interview_result_ppw_remarks')->nullable()->after('interview_result_ppw');
            $table->string('interview_result_ppl')->nullable()->after('interview_result_ppw_remarks');
            $table->string('interview_result_ppl_remarks')->nullable()->after('interview_result_ppl');
            $table->boolean('is_ppw_result_completed')->nullable()->after('interview_result_ppl_remarks');
            $table->boolean('is_ppl_result_completed')->nullable()->after('is_ppw_result_completed');
            $table->boolean('is_ppn_result_completed')->nullable()->after('is_ppl_result_completed');
            $table->boolean('is_fa_result_completed')->nullable()->after('is_ppn_result_completed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn('interview_result_ppw');
            $table->dropColumn('interview_result_ppw_remarks');
            $table->dropColumn('interview_result_ppl');
            $table->dropColumn('interview_result_ppl_remarks');
            $table->dropColumn('is_ppw_result_completed');
            $table->dropColumn('is_ppl_result_completed');
            $table->dropColumn('is_ppn_result_completed');
            $table->dropColumn('is_fa_result_completed');
        });
    }
};
