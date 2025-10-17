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
        Schema::create('application_change_vessel_tool', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id');
            $table->string('no_pendaftaran_vesel');
            $table->string('peralatan_asal');
            $table->string('peralatan_ditukar');
            $table->integer('jenis_peralatan');
            $table->string('no_rujukan');
            $table->string('alasan_tukar');
            $table->integer('status_permohonan')->nullable();
            $table->integer('perakuan_permohonan');
            $table->integer('perakuan_bersyarat')->nullable();
            $table->integer('pegawai_semakan')->nullable();
            $table->integer('status_semakan_pegawai')->nullable();
            $table->integer('no_pin')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('approval_at')->nullable();
            $table->timestamp('rayuan_at')->nullable();
            $table->string('created_by');
            $table->string('updated_by');
            $table->string('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_change_vessel_tool');
    }
};
