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
            $table->string('vessel_base_name')->nullable()->after('new_equipment_reason');
            $table->string('vessel_base_district')->nullable()->after('vessel_base_name');
            $table->string('vessel_base_city')->nullable()->after('vessel_base_district');
            $table->string('fishing_area')->nullable()->after('vessel_base_city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('vessel_base_name');
            $table->dropColumn('vessel_base_district');
            $table->dropColumn('vessel_base_city');
            $table->dropColumn('fishing_area');
        });
    }
};
