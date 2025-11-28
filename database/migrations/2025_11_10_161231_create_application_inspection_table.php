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
        Schema::create('application_inspection', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('application_id')->index();

            $table->string('inspection_type')->nullable();
            $table->string('inspection_date')->nullable();
            $table->string('inspection_time')->nullable();
            $table->string('inspection_location')->nullable();
            $table->string('inspection_result')->nullable();
            $table->string('inspection_officer')->nullable();
            $table->string('inspection_officer_position')->nullable();
            $table->string('inspection_officer_location')->nullable();

            $table->string('engine_brand')->nullable();
            $table->string('engine_module')->nullable();
            $table->string('engine_horsepower')->nullable();
            $table->string('engine_number')->nullable();
            $table->boolean('engine_has_turbo')->nullable();
            $table->boolean('engine_condition')->nullable();
            $table->boolean('engine_has_pev')->nullable();
            $table->string('engine_pev_number')->nullable();
            $table->integer('engine_oil_tanks')->nullable();
            $table->integer('engine_oil_capacity')->nullable();
            $table->integer('generator_horsepower')->nullable();
            $table->integer('generator_power')->nullable();

            $table->string('engine_picture_path')->nullable();
            $table->string('engine_no_picture_path')->nullable();
            $table->string('pev_no_picture_path')->nullable();
            $table->string('turbo_picture_path')->nullable();
            $table->string('generator_picture_path')->nullable();

            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_inspection');
    }
};
