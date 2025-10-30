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
        Schema::create('ppv04a_vessel_pemantauan', function (Blueprint $table) {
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
            $table->text('remarks')->nullable();

            // Extended engine/fuel/generator details
            $table->boolean('is_brand_new')->default(false);
            $table->integer('fueltank_unit')->nullable();
            $table->decimal('fueltank_capacity', 10, 2)->nullable();
            $table->decimal('generator_hp', 10, 2)->nullable();
            $table->decimal('generator_power', 10, 2)->nullable();

            // Hull measurements (UDV/UGV)
            $table->decimal('udv_length', 10, 2)->nullable();
            $table->decimal('udv_width', 10, 2)->nullable();
            $table->decimal('udv_depth', 10, 2)->nullable();
            $table->decimal('udv_tonnage', 10, 2)->nullable();
            $table->decimal('ugv_a', 10, 2)->nullable();
            $table->decimal('ugv_b', 10, 2)->nullable();
            $table->decimal('ugv_c', 10, 2)->nullable();
            $table->decimal('ugv_d', 10, 2)->nullable();
            $table->decimal('ugv_e', 10, 2)->nullable();
            $table->decimal('ugv_f', 10, 2)->nullable();

            // Inspection meta
            $table->date('inspection_date')->nullable();
            $table->time('inspection_time')->nullable();
            $table->string('inspection_place')->nullable();
            $table->string('base_id')->nullable();
            $table->string('inspector_name')->nullable();
            $table->string('inspector_workplace')->nullable();
            $table->string('inspector_position')->nullable();

            $table->string('vessel_picture_1_path')->nullable();
            $table->string('vessel_picture_2_path')->nullable();
            $table->string('vessel_picture_3_path')->nullable();
            $table->string('vessel_picture_front_path')->nullable();
            $table->string('vessel_picture_back_path')->nullable();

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
            $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_pemantauan');
    }
};
