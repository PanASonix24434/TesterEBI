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
            $table->boolean('ppt_change_approved')->nullable()->after('accept_remarks');
            $table->string('ppt_change_remarks')->nullable()->after('ppt_change_approved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('ppt_change_approved');
            $table->dropColumn('ppt_change_remarks');
        });
    }
};
