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
        Schema::create('ppv04a_vessel_laporan', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('user_id')->nullable();
            $table->uuid('application_id')->nullable();

            $table->date('date_meeting')->nullable();
            $table->time('time_meeting')->nullable();
            $table->string('location')->nullable();
            $table->string('base')->nullable();
            $table->string('officer_incharge')->nullable();
            $table->string('officer_position')->nullable();
            $table->string('place_incharge')->nullable();

            $table->decimal('udv_length', 8, 2)->nullable();
            $table->decimal('udv_width', 8, 2)->nullable();
            $table->decimal('udv_depth', 8, 2)->nullable();
            $table->decimal('udv_tonnage', 8, 2)->nullable();

            $table->decimal('ugv_a', 8, 2)->nullable();
            $table->decimal('ugv_b', 8, 2)->nullable();
            $table->decimal('ugv_c', 8, 2)->nullable();
            $table->decimal('ugv_d', 8, 2)->nullable();
            $table->decimal('ugv_e', 8, 2)->nullable();
            $table->decimal('ugv_f', 8, 2)->nullable();

            $table->string('GA_no')->nullable();
            $table->date('GA_date')->nullable();

            $table->string('engine_brand')->nullable();
            $table->string('engine_model')->nullable();
            $table->string('horsepower')->nullable();
            $table->string('engine_no')->nullable();
            $table->boolean('has_turbo')->default(0);
            $table->boolean('is_brand_new')->default(0);
            $table->boolean('engine_pev')->default(0);
            $table->string('engine_pev_no')->nullable();
            $table->string('fueltank_unit')->nullable();
            $table->string('fueltank_capacity')->nullable();
            $table->string('generator_hp')->nullable();
            $table->string('generator_power')->nullable();

            $table->string('vessel_picture_right_path')->nullable();
            $table->string('vessel_picture_left_path')->nullable();
            $table->string('vessel_picture_front_path')->nullable();
            $table->string('vessel_picture_back_path')->nullable();
            $table->string('vessel_picture_overall_path')->nullable();

            $table->string('engine_pic_path')->nullable();
            $table->string('engine_no_pic_path')->nullable();
            $table->string('engine_pev_no_pic_path')->nullable();
            $table->string('engine_turbo_pic_path')->nullable();
            $table->string('engine_generator_pic_path')->nullable();


            $table->uuid('created_by')->nullable();
            $table->string('remarks')->nullable();
            $table->boolean('is_confirm')->nullable()->default(false);
            $table->uuid('updated_by')->nullable();
            $table->uuid('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_laporan');
    }
};
