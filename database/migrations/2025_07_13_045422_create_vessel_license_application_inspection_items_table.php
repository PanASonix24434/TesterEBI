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
        Schema::create('kpv03_vessel_license_application_inspection_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_applications_inspections_id');
            $table->foreign('vessel_license_applications_inspections_id','vessel_inspections_items')->references('id')->on('kpv03_vessel_license_application_inspections');
            $table->string('main_item');
            $table->string('extra_item')->nullable();
            $table->boolean('has_other_item');
            $table->json('other_item')->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_license_application_items');
    }
};
