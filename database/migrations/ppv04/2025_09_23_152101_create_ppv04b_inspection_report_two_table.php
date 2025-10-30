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
        Schema::create('ppv04b_inspection_report_two', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('ppv04b_id')->index();

            // Panjang (m)
            $table->decimal('udv_length_two', 8, 2)->nullable();
            // Lebar (m)
            $table->decimal('udv_width_two', 8, 2)->nullable();
            // Dalam (m)
            $table->decimal('udv_depth_two', 8, 2)->nullable();
            // Muatan (GRT)
            $table->decimal('udv_tonnage_two', 10, 2)->nullable();

            // Ukuran UGV - A (m)
            $table->decimal('ugv_a_two', 8, 2)->nullable();
            // Ukuran UGV - B (m)
            $table->decimal('ugv_b_two', 8, 2)->nullable();
            // Ukuran UGV - C (m)
            $table->decimal('ugv_c_two', 8, 2)->nullable();
            // Ukuran UGV - D (m)
            $table->decimal('ugv_d_two', 8, 2)->nullable();
            // Ukuran UGV - E (m)
            $table->decimal('ugv_e_two', 8, 2)->nullable();
            // Ukuran UGV - F (m)
            $table->decimal('ugv_f_two', 8, 2)->nullable();

            // Gambar Sisi Kanan
            $table->string('vessel_picture_right_path_two')->nullable();
            // Gambar Sisi Kiri
            $table->string('vessel_picture_left_path_two')->nullable();
            // Gambar Hadapan
            $table->string('vessel_picture_front_path_two')->nullable();
            // Gambar Belakang
            $table->string('vessel_picture_back_path_two')->nullable();
            // Gambar Keseluruhan
            $table->string('vessel_picture_overall_path_two')->nullable();

            // Jenama Enjin
            $table->string('engine_brand_two', 100)->nullable();
            // Model Enjin
            $table->string('engine_model_two')->nullable();
            // Kuasa Kuda
            $table->decimal('horsepower_two', 8, 2)->nullable();
            // Nombor Enjin
            $table->string('engine_no_two', 100)->nullable();
            // Turbo
            $table->boolean('has_turbo_two')->nullable()->index();
            // Keadaan Enjin (Baru / Terpakai)
            $table->boolean('is_brand_new_two')->nullable()->index();
            // Penandaan Enjin Vesel (PEV)
            $table->boolean('engine_pev_two')->nullable()->index();
            // Nombor PEV
            $table->string('engine_pev_no_two', 100)->nullable();

            // Tangki Minyak - Unit
            $table->unsignedInteger('fueltank_unit_two')->nullable();
            // Tangki Minyak - Liter
            $table->decimal('fueltank_capacity_two', 10, 2)->nullable();

            // Generator - k.k
            $table->decimal('generator_hp_two', 8, 2)->nullable();
            // Generator - kW
            $table->decimal('generator_power_two', 10, 2)->nullable();

            // Gambar Enjin
            $table->string('engine_pic_path_two')->nullable();
            // Gambar No. Enjin
            $table->string('engine_no_pic_path_two')->nullable();
            // Gambar Penanda Enjin Vesel (PEV)
            $table->string('engine_pev_no_pic_path_two')->nullable();
            // Gambar Turbo
            $table->string('engine_turbo_pic_path_two')->nullable();
            // Gambar Generator
            $table->string('engine_generator_pic_path_two')->nullable();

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
        Schema::dropIfExists('ppv04b_inspection_report_two');
    }
};