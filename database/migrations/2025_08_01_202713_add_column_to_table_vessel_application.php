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
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->string('appr_letter_kp')->after('accept_remarks')->nullable();
            $table->string('appr_letter_ref_no')->after('appr_letter_kp')->nullable();
            $table->string('appr_kp_remarks')->after('appr_letter_ref_no')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('appr_letter_kp');
            $table->dropColumn('appr_letter_ref_no');
            $table->dropColumn('appr_kp_remarks');
        });
    }
};
