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
        Schema::create('sample_area_application_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sample_area_application_id');
            $table->foreign('sample_area_application_id','fk_app_hist_id')->references('id')->on('sample_area_applications');
            $table->uuid('status_id');
            $table->text('review')->nullable();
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
        Schema::dropIfExists('sample_area_application_histories');
    }
};
