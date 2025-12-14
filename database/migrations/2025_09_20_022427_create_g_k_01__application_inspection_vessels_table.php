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
        Schema::create('g_k_01__application_inspection_vessels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gk01_applications_inspection_id');
            $table->foreign('gk01_applications_inspection_id','gk01_inspection_vessel')->references('id')->on('g_k_01__application_inspections');
            $table->json('paku_penanda');
            $table->json('rumah_kemudi');
            $table->json('tanda_penukul_besi');
            $table->json('no_pendaftaran_vesel');
            $table->json('qr_code');
            $table->json('tunda_berlesen');
            $table->json('ukuran_dimensi_vesel');
            $table->json('ukuran_geometri_vesel');
            $table->json('gambar_vesel');
            $table->json('tinplate');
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
        Schema::dropIfExists('g_k_01__application_inspection_vessels');
    }
};
