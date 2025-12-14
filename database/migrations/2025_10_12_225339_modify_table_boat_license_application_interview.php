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
            $table->string('approval_letter')->nullable()->after('interview_remarks_ppn');
            $table->string('final_result')->nullable()->after('approval_letter');
            $table->string('final_remarks')->nullable()->after('final_result');
            $table->string('application_list')->nullable()->after('final_remarks');
            $table->string('app_ref_no')->nullable()->after('application_list');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn(['approval_letter', 'final_result', 'final_remarks', 'application_list', 'app_ref_no']);
        });
    }
};
