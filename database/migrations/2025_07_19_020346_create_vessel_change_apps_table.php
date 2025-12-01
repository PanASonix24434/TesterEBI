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
        Schema::create('vessel_change_apps', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_permohonan');
            $table->string('no_vesel');
            $table->string('status');
            $table->string('workflow_step')->nullable(); // NEW: workflow step
            $table->date('tarikh_periksa_lpi')->nullable(); // NEW: LPI inspection date
            $table->string('no_rujukan');
            $table->text('justifikasi');
            $table->string('pangkalan');
            $table->string('no_pendaftaran_vesel');
            $table->text('ulasan')->nullable();
            $table->string('nama_pemilik');
            $table->string('no_kp');
            $table->string('nama_permohonan');
            $table->date('tarikh_mohon');
            $table->string('dokumen')->nullable();
            $table->boolean('pengesahan')->default(false);
            $table->boolean('sokongan')->default(false);
            $table->boolean('keputusan')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_change_apps');
    }
};
