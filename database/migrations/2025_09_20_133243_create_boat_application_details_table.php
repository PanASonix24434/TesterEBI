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
        Schema::create('boat_license_application_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('boat_app_id');
            $table->foreign('boat_app_id')->references('id')->on('boat_license_applications')->onDelete('cascade');
            $table->string('equipment_type');
            $table->string('skin_type');
            $table->string('length');
            $table->string('width');
            $table->string('depth');
            $table->string('load');
            $table->string('engine_brand');
            $table->string('engine_type');
            $table->string('engine_model');
            $table->string('engine_power');
            $table->string('engine_no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boat_license_application_details');
    }
};
