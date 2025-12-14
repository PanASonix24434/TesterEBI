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
        Schema::create('g_k_01__application_inspection_voyages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gk01_applications_inspection_id');
            $table->foreign('gk01_applications_inspection_id','gk01_inspection_voyage')->references('id')->on('g_k_01__application_inspections');
            $table->json('lampu_pelayaran');
            $table->json('mtu');
            $table->json('ais');
            $table->string('gps');
            $table->string('gambar_mtu');
            $table->string('gambar_lampu_pelayaran');
            $table->string('gambar_qr_code');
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
        Schema::dropIfExists('g_k_01__application_inspection_voyages');
    }
};
