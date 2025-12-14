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
            $table->string('vessel_load_gt')->after('engine_no')->nullable();
            $table->string('shipyard_country')->after('shipyard_postcode')->nullable();
        });

        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->string('fishing_area')->after('vessel_base_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('vessel_load_gt');
        });

        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('fishing_area');
        });
    }
};
