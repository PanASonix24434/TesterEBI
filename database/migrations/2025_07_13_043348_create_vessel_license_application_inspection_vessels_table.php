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
        Schema::create('kpv03_vessel_license_application_inspection_vessels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_applications_inspections_id');
            $table->foreign('vessel_license_applications_inspections_id','vla_inspection_vessel_vla_id_fk')->references('id')->on('kpv03_vessel_license_application_inspections');
            $table->json('paku_penanda');
            $table->json('rumah_kemudi');
            $table->json('tanda_penukul_besi');
            $table->json('no_pendaftaran_vesel');
            $table->json('qr_code');
            $table->json('tinplate');
            $table->json('tunda_berlesen');
            $table->json('ukuran_dimensi_vesel');
            $table->json('ukuran_geometri_vesel');
            $table->json('gambar_vesel');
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
        Schema::dropIfExists('vessel_license_application_inspection_vessels');
    }
};
