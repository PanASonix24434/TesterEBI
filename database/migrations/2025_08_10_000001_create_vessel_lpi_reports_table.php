<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vessel_lpi_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vessel_change_app_id')->constrained('vessel_change_apps')->onDelete('cascade');
            // Maklumat Pemilik
            $table->string('no_pendaftaran_vesel')->nullable();
            $table->string('pangkalan')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->string('no_kp')->nullable();
            // Maklumat Vesel (sample fields, expand as needed)
            $table->string('paku_penanda_lebar')->nullable();
            $table->text('paku_penanda_lebar_ulasan')->nullable();
            $table->string('rumah_kemudi_dicat_betul')->nullable();
            $table->string('rumah_kemudi_dicat_terang')->nullable();
            $table->string('rumah_kemudi_kod_zon')->nullable();
            $table->string('rumah_kemudi_di_atas_bumbung')->nullable();
            $table->text('rumah_kemudi_ulasan')->nullable();
            $table->string('tanda_penukul_besi_laluan')->nullable();
            $table->string('tanda_penukul_besi_huruf_kod')->nullable();
            $table->text('tanda_penukul_besi_ulasan')->nullable();
            $table->string('no_pendaftaran_ditebuk')->nullable();
            $table->string('no_pendaftaran_dicat_terang')->nullable();
            $table->text('no_pendaftaran_ulasan')->nullable();
            $table->string('qr_code_dipasang')->nullable();
            $table->string('qr_code_imbasan')->nullable();
            $table->text('qr_code_ulasan')->nullable();
            $table->string('jalur_putih_rumah_kemudi')->nullable();
            $table->string('jalur_putih_dicat_terang')->nullable();
            $table->string('jalur_putih_petak_ikan')->nullable();
            $table->text('jalur_putih_ulasan')->nullable();
            $table->float('ukuran_panjang', 8, 2)->nullable();
            $table->float('ukuran_lebar', 8, 2)->nullable();
            $table->float('ukuran_dalam', 8, 2)->nullable();
            $table->float('ukuran_muatan', 8, 2)->nullable();
            $table->float('ugv_a', 8, 2)->nullable();
            $table->float('ugv_b', 8, 2)->nullable();
            $table->float('ugv_c', 8, 2)->nullable();
            $table->float('ugv_d', 8, 2)->nullable();
            $table->float('ugv_e', 8, 2)->nullable();
            $table->float('ugv_f', 8, 2)->nullable();
            // Maklumat Enjin
            $table->string('enjin_jenama')->nullable();
            $table->string('enjin_model')->nullable();
            $table->string('enjin_turbo')->nullable();
            $table->string('enjin_kuasa_kuda')->nullable();
            $table->string('enjin_no')->nullable();
            $table->string('enjin_pev')->nullable();
            // Peralatan (sample fields)
            $table->string('lampu_pelayaran_status')->nullable();
            $table->integer('lampu_pelayaran_kuantiti')->nullable();
            $table->string('lampu_pelayaran_keadaan')->nullable();
            // Add more peralatan fields as needed
            // Butiran Pemeriksaan (sample fields)
            $table->string('keadaan_vesel')->nullable();
            $table->string('asal_vesel')->nullable();
            $table->string('jenis_kulit')->nullable();
            $table->date('tarikh_pemeriksaan')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('borang_kehadiran')->nullable(); // file path
            // Gambar Pemeriksaan (file paths)
            $table->string('gambar_sisi_kiri')->nullable();
            $table->string('gambar_keseluruhan')->nullable();
            $table->string('gambar_sisi_kanan')->nullable();
            $table->string('gambar_hadapan')->nullable();
            $table->string('gambar_belakang')->nullable();
            $table->string('gambar_enjin')->nullable();
            $table->string('gambar_no_enjin')->nullable();
            $table->string('gambar_pev')->nullable();
            $table->string('gambar_turbo')->nullable();
            $table->string('gambar_generator')->nullable();
            $table->string('gambar_alat_keselamatan')->nullable();
            $table->string('gambar_mtu')->nullable();
            $table->string('gambar_ais')->nullable();
            $table->string('gambar_qr_code')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vessel_lpi_reports');
    }
}; 