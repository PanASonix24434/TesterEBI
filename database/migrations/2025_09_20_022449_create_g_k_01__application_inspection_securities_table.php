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
        Schema::create('g_k_01__application_inspection_securities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('gk01_applications_inspection_id');
            $table->foreign('gk01_applications_inspection_id','gk01_inspection_security')->references('id')->on('g_k_01__application_inspections');
            $table->json('jaket_keselamatan');
            $table->json('boya_keselamatan');
            $table->json('alat_pemadam_api');
            $table->json('rakit_keselamatan');
            $table->json('radio_wireless');
            $table->string('gambar_jaket_keselamatan');
            $table->string('gambar_alat_pemadam_api');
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
        Schema::dropIfExists('g_k_01__application_inspection_securities');
    }
};
