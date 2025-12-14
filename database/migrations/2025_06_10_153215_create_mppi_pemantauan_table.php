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
        Schema::create('mppi_vessel_pemantauan', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('user_id')->nullable();
            $table->uuid('application_id')->nullable();

            $table->string('engine_brand')->nullable();
            $table->string('engine_model')->nullable();
            $table->string('horsepower')->nullable();
            $table->string('engine_no')->nullable();
            $table->boolean('has_turbo')->default(false);
            $table->boolean('engine_pev')->default(false);
            $table->string('engine_pev_no')->nullable();

            $table->string('vessel_picture_1_path')->nullable();
            $table->string('vessel_picture_2_path')->nullable();
            $table->string('vessel_picture_3_path')->nullable();

            $table->string('engine_pic_path')->nullable();
            $table->string('engine_no_pic_path')->nullable();
            $table->string('engine_pev_no_pic_path')->nullable();
            $table->string('engine_turbo_pic_path')->nullable();
            $table->string('engine_generator_pic_path')->nullable();

            $table->uuid('created_by')->nullable();
            $table->boolean('is_confirm')->nullable()->default(false);
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('application_id')->references('id')->on('mppi_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mppi_vessel_pemantauan');
    }
};
