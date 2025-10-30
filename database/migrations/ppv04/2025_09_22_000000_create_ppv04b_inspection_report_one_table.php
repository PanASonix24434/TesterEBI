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
        Schema::create('ppv04b_inspection_report_one', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('ppv04b_id')->index();

            $table->decimal('udv_length', 8, 2)->nullable();
            $table->decimal('udv_width', 8, 2)->nullable();
            $table->decimal('udv_depth', 8, 2)->nullable();
            $table->decimal('udv_tonnage', 10, 2)->nullable();

            $table->decimal('ugv_a', 8, 2)->nullable();
            $table->decimal('ugv_b', 8, 2)->nullable();
            $table->decimal('ugv_c', 8, 2)->nullable();
            $table->decimal('ugv_d', 8, 2)->nullable();
            $table->decimal('ugv_e', 8, 2)->nullable();
            $table->decimal('ugv_f', 8, 2)->nullable();

            $table->string('vessel_picture_right_path')->nullable();
            $table->string('vessel_picture_left_path')->nullable();
            $table->string('vessel_picture_front_path')->nullable();
            $table->string('vessel_picture_back_path')->nullable();
            $table->string('vessel_picture_overall_path')->nullable();

            $table->string('engine_brand', 100)->nullable();
            $table->string('engine_model')->nullable();
            $table->decimal('horsepower', 8, 2)->nullable();
            $table->string('engine_no', 100)->nullable();
            $table->boolean('has_turbo')->nullable()->index();
            $table->boolean('is_brand_new')->nullable()->index();
            $table->boolean('engine_pev')->nullable()->index();
            $table->string('engine_pev_no', 100)->nullable();

            $table->unsignedInteger('fueltank_unit')->nullable();
            $table->decimal('fueltank_capacity', 10, 2)->nullable();

            $table->decimal('generator_hp', 8, 2)->nullable();
            $table->decimal('generator_power', 10, 2)->nullable();

            $table->string('engine_pic_path')->nullable();
            $table->string('engine_no_pic_path')->nullable();
            $table->string('engine_pev_no_pic_path')->nullable();
            $table->string('engine_turbo_pic_path')->nullable();
            $table->string('engine_generator_pic_path')->nullable();

            $table->uuid('created_by')->nullable()->index();
            $table->uuid('updated_by')->nullable()->index();
            $table->uuid('deleted_by')->nullable()->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique('ppv04b_id');

            $table->foreign('ppv04b_id')->references('id')->on('ppv04bs')->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04b_inspection_report_one');
    }
};
