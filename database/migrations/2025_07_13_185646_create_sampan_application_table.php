<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('application_sampans', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Tab "Bina Baru"
            $table->string('resit_pembelian_enjin')->nullable(); // file path
            $table->string('resit_pembelian_bot')->nullable();   // file path
            $table->string('nama_limbungan')->nullable();

            // Tab "Terpakai"
            $table->string('dokumen_jual_beli')->nullable(); // file path
            $table->string('nombor_vesel_terpakai')->nullable();

            // Ukuran Dimensi Vessel (UDV)
            $table->string('panjang')->nullable();
            $table->string('lebar')->nullable();
            $table->string('dalam')->nullable();
            $table->string('tanan')->nullable();

            // Butiran Enjin
            $table->string('jenama')->nullable();
            $table->string('model')->nullable();
            $table->string('kuasa_kuda')->nullable();
            $table->string('no_enjin')->nullable();
            $table->string('turbo')->nullable();           // "Ada" or "Tiada"
            $table->string('keadaan_enjin')->nullable();   // "Baru" or "Terpakai"
            $table->string('penandaan_pev')->nullable();   // "Ada" or "Tiada"
            $table->string('no_pev')->nullable();
            $table->string('tangki_minyak_unit')->nullable();
            $table->string('tangki_minyak_liter')->nullable();
            $table->string('generator_kk')->nullable();
            $table->string('generator_kw')->nullable();

            // optional: who created / updated
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_sampans');
    }
};
