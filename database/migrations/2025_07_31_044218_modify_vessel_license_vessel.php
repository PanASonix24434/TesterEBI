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
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('accept_remarks');
            $table->integer('status')->after('is_passed')->default(0);
            $table->string('kct_review')->after('is_accepted')->nullable();
            $table->string('kct_remarks')->after('kct_review')->nullable();
            $table->string('spt_appr_letter')->after('kct_remarks')->nullable();
            $table->string('spt_ref_no')->after('spt_appr_letter')->nullable();
            $table->string('spt_remarks')->after('spt_ref_no')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->string('accept_remarks')->after('is_passed');
            $table->dropColumn('status');
            $table->dropColumn('kct_review');
            $table->dropColumn('kct_remarks');
            $table->dropColumn('spt_appr_letter');
            $table->dropColumn('spt_ref_no');
            $table->dropColumn('spt_remarks');
        });
    }
};
