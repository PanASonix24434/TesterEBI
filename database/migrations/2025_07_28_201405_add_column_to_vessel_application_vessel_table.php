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
            $table->string('change_condition_type')->nullable()->after('accept_remarks');
            $table->string('new_acquisition_type')->nullable()->after('change_condition_type');
            $table->string('reason_new_acquisition')->nullable()->after('new_acquisition_type');
            $table->string('new_location')->nullable()->after('reason_new_acquisition');
            $table->string('new_location_reason')->nullable()->after('new_location');
            $table->string('new_equipment')->nullable()->after('new_location_reason');
            $table->string('new_equipment_reason')->nullable()->after('new_equipment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('change_condition_type');
            $table->dropColumn('new_acquisition_type');
            $table->dropColumn('reason_new_acquisition');
            $table->dropColumn('new_location');
            $table->dropColumn('new_location_reason');
            $table->dropColumn('new_equipment');
            $table->dropColumn('new_equipment_reason');
        });
    }
};
