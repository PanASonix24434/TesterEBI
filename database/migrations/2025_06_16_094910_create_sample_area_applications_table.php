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
        Schema::create('sample_area_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sample_area_id');
            $table->foreign('sample_area_id')->references('id')->on('sample_areas');
            $table->string('vessel_no');
            $table->string('shell_type');
            $table->uuid('sample_area_items_id');
            $table->uuid('sample_area_location_id');
            $table->uuid('sample_area_hub_id');
            $table->string('aknowledge')->nullable();
            $table->string('ref_no')->nullable();
            $table->string('receipt_payment')->nullable();
            $table->string('receipt_file')->nullable();
            $table->string('ssd_kpn')->nullable();
            $table->string('pin')->nullable();
            $table->uuid('status_id');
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
        Schema::dropIfExists('sample_area_applications');
    }
};
