<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, drop the table if it exists and recreate with correct structure
        Schema::dropIfExists('perakuans');
        
        Schema::create('perakuans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->uuid('appeal_id')->nullable();
            $table->boolean('perakuan')->default(false);
            $table->string('type')->nullable(); // kvp07 or kvp08
            $table->string('jenis_pindaan_syarat')->nullable();
            $table->string('jenis_bahan_binaan_vesel')->nullable();
            $table->text('nyatakan')->nullable();
            $table->string('jenis_perolehan')->nullable();
            $table->string('negeri_limbungan_baru')->nullable();
            $table->string('nama_limbungan_baru')->nullable();
            $table->string('daerah_baru')->nullable();
            $table->text('alamat_baru')->nullable();
            $table->string('poskod_baru')->nullable();
            $table->string('pernah_berdaftar')->nullable();
            $table->string('no_pendaftaran_vesel')->nullable();
            $table->string('no_vesel')->nullable();
            $table->string('negeri_asal_vesel')->nullable();
            $table->string('pelabuhan_pangkalan')->nullable();
            $table->string('pangkalan_asal')->nullable();
            $table->string('pangkalan_baru')->nullable();
            $table->text('justifikasi_pindaan')->nullable();
            $table->text('justifikasi_perolehan')->nullable();
            $table->date('tarikh_mula_kelulusan')->nullable();
            $table->date('tarikh_tamat_kelulusan')->nullable();
            $table->text('alamat_limbungan_luar_negara')->nullable();
            $table->string('negara_limbungan')->nullable();
            $table->string('no_permit_peralatan')->nullable();
            $table->string('jenis_peralatan_asal')->nullable();
            $table->string('jenis_peralatan_baru')->nullable();
            $table->text('justifikasi_tukar_peralatan')->nullable();
            $table->string('no_pendaftaran_perniagaan')->nullable();
            $table->date('tarikh_pendaftaran_syarikat')->nullable();
            $table->date('tarikh_luput_pendaftaran')->nullable();
            $table->string('status_perniagaan')->nullable();
            $table->string('nama_syarikat_baru')->nullable();
            $table->text('justifikasi_tukar_nama')->nullable();
            $table->uuid('kelulusan_perolehan_id')->nullable();
            $table->json('selected_permits')->nullable();
            $table->string('status')->default('draft'); // draft, submitted, etc.
            
            // Document paths
            $table->string('surat_jual_beli_terpakai_path')->nullable();
            $table->string('lesen_skl_terpakai_path')->nullable();
            $table->string('kertas_kerja_bina_baru_path')->nullable();
            $table->string('kertas_kerja_bina_baru_luar_negara_path')->nullable();
            $table->string('lesen_skl_bina_baru_path')->nullable();
            $table->string('borang_e_kaedah_13_path')->nullable();
            $table->string('profil_perniagaan_enterprise_path')->nullable();
            $table->string('form_9_path')->nullable();
            $table->string('form_24_path')->nullable();
            $table->string('form_44_path')->nullable();
            $table->string('form_49_path')->nullable();
            $table->string('pendaftaran_persatuan_path')->nullable();
            $table->string('profil_persatuan_path')->nullable();
            $table->string('pendaftaran_koperasi_path')->nullable();
            $table->string('profil_koperasi_path')->nullable();
            
            // Comments fields
            $table->text('kcl_comments')->nullable();
            $table->text('ppl_comments')->nullable();
            $table->text('pk_comments')->nullable();
            
            $table->boolean('perakuan_checkbox')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perakuans');
    }
};
