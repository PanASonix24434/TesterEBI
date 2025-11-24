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
        Schema::create('g_k_01__application_inspection_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gk01_applications_inspection_id');
            $table->foreign('gk01_applications_inspection_id','gk01_inspection_detail')->references('id')->on('g_k_01__application_inspections');
            $table->string('keadaan_vesel');
            $table->string('jenis_kulit');
            $table->string('jenis_vesel');
            $table->date('tarikh_pemeriksaan');
            $table->string('lokasi');
            $table->string('borang_kehadiran');
            $table->string('gambar_vesel');
            $table->string('gambar_pemeriksa');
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
        Schema::dropIfExists('g_k_01__application_inspection_details');
    }
};
